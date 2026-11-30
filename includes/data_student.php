<?php
/**
 * Consultas do lado do aluno.
 *
 * Definições (iguais em todo o site):
 *   aulas       = aulas da turma cuja presença o docente já registou
 *   faltas      = faltas que NÃO são atrasos
 *   presenças   = aulas - faltas   (um atraso conta como presença)
 *   "por justificar" = falta sem justificação pendente e ainda não justificada
 *                      (inclui as rejeitadas, que o aluno pode voltar a justificar)
 */
declare(strict_types=1);
if (defined('EADOX_DATA_STUDENT')) { return; }
define('EADOX_DATA_STUDENT', true);

/** Condição SQL: falta que ainda precisa de justificação do aluno. */
const SQL_NEEDS_JUST = "f.tipo <> 'atraso' AND f.estado IN ('pendente','rejeitada')
    AND NOT EXISTS (SELECT 1 FROM justificacoes jp WHERE jp.falta_id = f.id AND jp.estado = 'pendente')";

/** Resumo para o ecrã inicial. */
function student_summary(int $alunoId, ?int $turmaId): array
{
    $lessons = $turmaId ? (int) db_val(
        'SELECT COUNT(*) FROM aulas_registadas ar
           JOIN horarios h ON h.id = ar.horario_id
           JOIN disciplinas d ON d.id = h.disciplina_id
          WHERE d.turma_id = ?', [$turmaId], 0) : 0;

    $row = db_row(
        "SELECT SUM(f.tipo <> 'atraso') AS faltas,
                SUM(f.tipo = 'atraso')  AS atrasos,
                SUM(f.estado = 'justificada' AND f.tipo <> 'atraso') AS justificadas
           FROM faltas f WHERE f.aluno_id = ?", [$alunoId]) ?: [];
    $absences = (int) ($row['faltas'] ?? 0);

    $pending = (int) db_val(
        "SELECT COUNT(*) FROM justificacoes WHERE aluno_id = ? AND estado = 'pendente'", [$alunoId], 0);
    $need = (int) db_val(
        'SELECT COUNT(*) FROM faltas f WHERE f.aluno_id = ? AND ' . SQL_NEEDS_JUST, [$alunoId], 0);

    $attended = max(0, $lessons - $absences);
    return [
        'lessons'      => $lessons,
        'attended'     => $attended,
        'absences'     => $absences,
        'late'         => (int) ($row['atrasos'] ?? 0),
        'justified'    => (int) ($row['justificadas'] ?? 0),
        'pending'      => $pending,
        'unjustified'  => $need,
        'rate'         => ratio($attended, $lessons),
        'missed_rate'  => $lessons ? round(100 - ratio($attended, $lessons), 1) : 0.0,
    ];
}

/** Disciplinas da turma com estatísticas, horário e historial de faltas. */
function student_subjects(int $alunoId, ?int $turmaId): array
{
    if (!$turmaId) {
        return [];
    }
    $subjects = db_all(
        "SELECT d.id, d.nome, d.codigo, u.nome AS docente,
                (SELECT COUNT(*) FROM aulas_registadas ar JOIN horarios h ON h.id = ar.horario_id
                  WHERE h.disciplina_id = d.id) AS aulas,
                (SELECT COUNT(*) FROM faltas f WHERE f.aluno_id = ? AND f.disciplina_id = d.id AND f.tipo <> 'atraso') AS faltas,
                (SELECT COUNT(*) FROM faltas f WHERE f.aluno_id = ? AND f.disciplina_id = d.id AND f.tipo <> 'atraso' AND f.estado = 'justificada') AS justificadas
           FROM disciplinas d
           JOIN docentes dc ON dc.id = d.docente_id
           JOIN utilizadores u ON u.id = dc.utilizador_id
          WHERE d.turma_id = ?
          ORDER BY d.nome",
        [$alunoId, $alunoId, $turmaId]
    );

    foreach ($subjects as &$s) {
        $s['id']          = (int) $s['id'];
        $s['aulas']       = (int) $s['aulas'];
        $s['faltas']      = (int) $s['faltas'];
        $s['justificadas']= (int) $s['justificadas'];
        $s['presencas']   = max(0, $s['aulas'] - $s['faltas']);
        $s['nao_just']    = max(0, $s['faltas'] - $s['justificadas']);
        $s['rate']        = ratio($s['presencas'], $s['aulas']);
        $s['horarios']    = db_all(
            'SELECT dia_semana, hora_inicio, hora_fim, sala FROM horarios
              WHERE disciplina_id = ? ORDER BY dia_semana, hora_inicio', [$s['id']]);
        $s['salas']       = array_values(array_unique(array_column($s['horarios'], 'sala')));
        $s['historial']   = db_all(
            "SELECT f.id, f.data_falta, f.tipo, f.estado,
                    EXISTS (SELECT 1 FROM justificacoes jp WHERE jp.falta_id = f.id AND jp.estado = 'pendente') AS tem_pendente
               FROM faltas f
              WHERE f.aluno_id = ? AND f.disciplina_id = ?
              ORDER BY f.data_falta DESC, f.id DESC", [$alunoId, $s['id']]);
    }
    unset($s);
    return $subjects;
}

/** Estado "para mostrar" de uma falta: late | justified | pending | rejected | unjustified */
function falta_status(array $f): string
{
    if (($f['tipo'] ?? '') === 'atraso')        return 'late';
    if (($f['estado'] ?? '') === 'justificada') return 'justified';
    if (!empty($f['tem_pendente']))             return 'pending';
    if (($f['estado'] ?? '') === 'rejeitada')   return 'rejected';
    return 'unjustified';
}

/** Todos os blocos do horário da turma (com docente). */
function class_timetable(?int $turmaId): array
{
    if (!$turmaId) {
        return [];
    }
    return db_all(
        'SELECT h.id, h.dia_semana, h.hora_inicio, h.hora_fim, h.sala,
                d.id AS disciplina_id, d.nome AS disciplina, u.nome AS docente
           FROM horarios h
           JOIN disciplinas d ON d.id = h.disciplina_id
           JOIN docentes dc ON dc.id = d.docente_id
           JOIN utilizadores u ON u.id = dc.utilizador_id
          WHERE d.turma_id = ?
          ORDER BY h.dia_semana, h.hora_inicio', [$turmaId]);
}

/** Aulas de hoje que ainda não terminaram. */
function upcoming_classes(?int $turmaId, DateTimeImmutable $now): array
{
    return array_values(array_filter(
        class_timetable($turmaId),
        fn ($h) => (int) $h['dia_semana'] === (int) $now->format('N') && $h['hora_fim'] > $now->format('H:i:s')
    ));
}

/** Próxima aula futura (para quando já não há mais hoje). */
function next_class(?int $turmaId, DateTimeImmutable $now): ?array
{
    $all = class_timetable($turmaId);
    for ($i = 1; $i <= 7; $i++) {
        $day = (int) $now->modify("+$i day")->format('N');
        foreach ($all as $h) {
            if ((int) $h['dia_semana'] === $day) {
                $h['quando'] = $now->modify("+$i day");
                return $h;
            }
        }
    }
    return null;
}

/** As três colunas da página de justificações. */
function student_justifications(int $alunoId): array
{
    $need = db_all(
        'SELECT f.id, f.data_falta, f.estado, d.nome AS disciplina,
                h.hora_inicio, h.hora_fim,
                (SELECT j.motivo FROM justificacoes j WHERE j.falta_id = f.id AND j.estado = \'rejeitada\' ORDER BY j.id DESC LIMIT 1) AS ultimo_motivo,
                (SELECT j.motivo_rejeicao FROM justificacoes j WHERE j.falta_id = f.id AND j.estado = \'rejeitada\' ORDER BY j.id DESC LIMIT 1) AS ultimo_parecer
           FROM faltas f
           JOIN disciplinas d ON d.id = f.disciplina_id
           LEFT JOIN horarios h ON h.id = f.horario_id
          WHERE f.aluno_id = ? AND ' . SQL_NEEDS_JUST . '
          ORDER BY f.data_falta DESC, f.id DESC', [$alunoId]);

    $pending = db_all(
        "SELECT j.id, j.motivo, j.documento_url, j.created_at, f.data_falta, d.nome AS disciplina
           FROM justificacoes j
           JOIN faltas f ON f.id = j.falta_id
           JOIN disciplinas d ON d.id = f.disciplina_id
          WHERE j.aluno_id = ? AND j.estado = 'pendente'
          ORDER BY j.created_at DESC", [$alunoId]);

    $history = db_all(
        "SELECT j.id, j.motivo, j.motivo_rejeicao, j.documento_url, j.estado, j.avaliado_em, f.data_falta, d.nome AS disciplina
           FROM justificacoes j
           JOIN faltas f ON f.id = j.falta_id
           JOIN disciplinas d ON d.id = f.disciplina_id
          WHERE j.aluno_id = ? AND j.estado IN ('aprovada','rejeitada')
          ORDER BY j.avaliado_em DESC, j.id DESC", [$alunoId]);

    return compact('need', 'pending', 'history');
}

/**
 * Calendário mensal: por dia, as aulas registadas e o estado do aluno em cada uma.
 * @return array<string, list<array>>  chave 'YYYY-MM-DD'
 */
function student_month(int $alunoId, ?int $turmaId, int $year, int $month): array
{
    if (!$turmaId) {
        return [];
    }
    $from = sprintf('%04d-%02d-01', $year, $month);
    $to   = (new DateTimeImmutable($from))->modify('last day of this month')->format('Y-m-d');

    $rows = db_all(
        "SELECT ar.data_aula, h.hora_inicio, h.hora_fim, h.sala, d.nome AS disciplina,
                f.id AS falta_id, f.tipo, f.estado,
                EXISTS (SELECT 1 FROM justificacoes jp WHERE jp.falta_id = f.id AND jp.estado = 'pendente') AS tem_pendente
           FROM aulas_registadas ar
           JOIN horarios h ON h.id = ar.horario_id
           JOIN disciplinas d ON d.id = h.disciplina_id
           LEFT JOIN faltas f ON f.horario_id = h.id AND f.data_falta = ar.data_aula AND f.aluno_id = ?
          WHERE d.turma_id = ? AND ar.data_aula BETWEEN ? AND ?
          ORDER BY ar.data_aula, h.hora_inicio",
        [$alunoId, $turmaId, $from, $to]
    );
    $days = [];
    foreach ($rows as $r) {
        $r['status'] = $r['falta_id'] ? falta_status($r) : 'present';
        $days[$r['data_aula']][] = $r;
    }
    return $days;
}

/** Últimos acontecimentos do aluno (faltas, atrasos e decisões de justificação). */
function student_activity(int $alunoId, int $limit = 5): array
{
    $items = [];
    foreach (db_all(
        "SELECT f.data_falta, f.tipo, d.nome AS disciplina FROM faltas f
           JOIN disciplinas d ON d.id = f.disciplina_id
          WHERE f.aluno_id = ? ORDER BY f.data_falta DESC, f.id DESC LIMIT 6", [$alunoId]) as $f) {
        $late = $f['tipo'] === 'atraso';
        $items[] = ['ts' => $f['data_falta'] . ' 23:00', 'dot' => $late ? 'warn' : 'bad',
            'text' => t($late ? 'act_late' : 'act_absence', $f['disciplina']),
            'href' => 'aluno/presencas.php'];
    }
    foreach (db_all(
        "SELECT j.id, j.estado, j.avaliado_em, d.nome AS disciplina FROM justificacoes j
           JOIN faltas f ON f.id = j.falta_id JOIN disciplinas d ON d.id = f.disciplina_id
          WHERE j.aluno_id = ? AND j.estado IN ('aprovada','rejeitada') AND j.avaliado_em IS NOT NULL
          ORDER BY j.avaliado_em DESC LIMIT 4", [$alunoId]) as $j) {
        $ap = $j['estado'] === 'aprovada';
        $items[] = ['ts' => $j['avaliado_em'], 'dot' => $ap ? 'ok' : 'bad',
            'text' => t('act_decided', t($ap ? 'act_decided_approved' : 'act_decided_rejected'), $j['disciplina']),
            'href' => 'aluno/justificacoes.php#just-' . (int) $j['id']];
    }
    usort($items, fn ($a, $b) => strcmp($b['ts'], $a['ts']));
    return array_slice($items, 0, $limit);
}
