<?php
/**
 * Consultas e ações do lado do docente.
 */
declare(strict_types=1);
if (defined('EADOX_DATA_TEACHER')) { return; }
define('EADOX_DATA_TEACHER', true);

require_once ROOT . '/includes/notifications.php';
require_once ROOT . '/includes/uploads.php';   // delete_justification_file()

/** Turmas em que o docente leciona, com disciplinas, nº de alunos e presença média. */
function teacher_classes(int $docenteId): array
{
    $classes = db_all(
        'SELECT DISTINCT t.id, t.nome, t.curso, t.ano_letivo
           FROM disciplinas d JOIN turmas t ON t.id = d.turma_id
          WHERE d.docente_id = ?
          ORDER BY t.nome', [$docenteId]);

    foreach ($classes as &$c) {
        $c['id'] = (int) $c['id'];
        $c['disciplinas'] = array_column(db_all(
            'SELECT nome FROM disciplinas WHERE docente_id = ? AND turma_id = ? ORDER BY nome',
            [$docenteId, $c['id']]), 'nome');
        $c['alunos'] = (int) db_val('SELECT COUNT(*) FROM alunos WHERE turma_id = ?', [$c['id']], 0);

        $lessons = (int) db_val(
            'SELECT COUNT(*) FROM aulas_registadas ar
               JOIN horarios h ON h.id = ar.horario_id JOIN disciplinas d ON d.id = h.disciplina_id
              WHERE d.docente_id = ? AND d.turma_id = ?', [$docenteId, $c['id']], 0);
        $absences = (int) db_val(
            "SELECT COUNT(*) FROM faltas f JOIN disciplinas d ON d.id = f.disciplina_id
              WHERE d.docente_id = ? AND d.turma_id = ? AND f.tipo <> 'atraso'", [$docenteId, $c['id']], 0);
        $slots = $lessons * $c['alunos'];
        $c['rate'] = $slots > 0 ? ratio($slots - $absences, $slots) : null;
    }
    unset($c);
    return $classes;
}

/** Horário semanal do docente. */
function teacher_timetable(int $docenteId): array
{
    return db_all(
        'SELECT h.id, h.dia_semana, h.hora_inicio, h.hora_fim, h.sala,
                d.id AS disciplina_id, d.nome AS disciplina, t.nome AS turma
           FROM horarios h
           JOIN disciplinas d ON d.id = h.disciplina_id
           JOIN turmas t ON t.id = d.turma_id
          WHERE d.docente_id = ?
          ORDER BY h.dia_semana, h.hora_inicio', [$docenteId]);
}

/** Aulas já dadas (ou a decorrer) e ainda sem presenças registadas. */
function lessons_due(int $docenteId, DateTimeImmutable $now): array
{
    $first = max(
        new DateTimeImmutable(TERM_START),
        $now->setTime(0, 0)->modify('-' . LESSON_LOOKBACK_DAYS . ' day')
    );
    $today = $now->setTime(0, 0);
    $tt    = teacher_timetable($docenteId);

    $done = [];
    foreach (db_all(
        'SELECT ar.horario_id, ar.data_aula FROM aulas_registadas ar
           JOIN horarios h ON h.id = ar.horario_id JOIN disciplinas d ON d.id = h.disciplina_id
          WHERE d.docente_id = ? AND ar.data_aula >= ?', [$docenteId, $first->format('Y-m-d')]) as $r) {
        $done[$r['horario_id'] . '|' . $r['data_aula']] = true;
    }

    $out = [];
    for ($d = $today; $d >= $first; $d = $d->modify('-1 day')) {
        foreach ($tt as $h) {
            if ((int) $h['dia_semana'] !== (int) $d->format('N')) continue;
            if ($d == $today && $h['hora_inicio'] > $now->format('H:i:s')) continue;   // ainda não começou
            if (isset($done[$h['id'] . '|' . $d->format('Y-m-d')])) continue;
            $h['data'] = $d->format('Y-m-d');
            $out[] = $h;
        }
    }
    // mais recentes primeiro; no mesmo dia, por hora
    usort($out, fn ($a, $b) => [$b['data'], $a['hora_inicio']] <=> [$a['data'], $b['hora_inicio']]);
    return $out;
}

/** Aulas com presenças registadas (histórico). */
function lessons_recorded(int $docenteId, int $limit = 60): array
{
    return db_all(
        "SELECT ar.horario_id, ar.data_aula AS data, h.hora_inicio, h.hora_fim, h.sala, h.dia_semana,
                d.nome AS disciplina, t.nome AS turma,
                (SELECT COUNT(*) FROM alunos a WHERE a.turma_id = d.turma_id) AS total,
                (SELECT COUNT(*) FROM faltas f WHERE f.horario_id = h.id AND f.data_falta = ar.data_aula AND f.tipo <> 'atraso') AS ausentes,
                (SELECT COUNT(*) FROM faltas f WHERE f.horario_id = h.id AND f.data_falta = ar.data_aula AND f.tipo = 'atraso') AS atrasos
           FROM aulas_registadas ar
           JOIN horarios h ON h.id = ar.horario_id
           JOIN disciplinas d ON d.id = h.disciplina_id
           JOIN turmas t ON t.id = d.turma_id
          WHERE d.docente_id = ?
          ORDER BY ar.data_aula DESC, h.hora_inicio DESC
          LIMIT ?", [$docenteId, $limit]);
}

/** Uma aula concreta (horário do docente + data), validada. null se não for válida. */
function lesson_for_teacher(int $docenteId, int $horarioId, string $date, DateTimeImmutable $now): ?array
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return null;
    $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if (!$dt || $dt->format('Y-m-d') !== $date) return null;

    $h = db_row(
        'SELECT h.id, h.dia_semana, h.hora_inicio, h.hora_fim, h.sala,
                d.id AS disciplina_id, d.nome AS disciplina, d.turma_id, t.nome AS turma
           FROM horarios h
           JOIN disciplinas d ON d.id = h.disciplina_id
           JOIN turmas t ON t.id = d.turma_id
          WHERE h.id = ? AND d.docente_id = ?', [$horarioId, $docenteId]);
    if (!$h) return null;
    if ((int) $h['dia_semana'] !== (int) $dt->format('N')) return null;      // data tem de ser desse dia da semana
    if ($date < TERM_START) return null;
    if ($date > $now->format('Y-m-d')) return null;                           // não se registam aulas futuras
    if ($date === $now->format('Y-m-d') && $h['hora_inicio'] > $now->format('H:i:s')) return null;

    $h['data'] = $date;
    $h['registada'] = (bool) db_val(
        'SELECT 1 FROM aulas_registadas WHERE horario_id = ? AND data_aula = ?', [$horarioId, $date], 0);
    return $h;
}

/** Alunos da turma da aula, com o estado atual (present | absent | late). */
function lesson_roster(array $lesson): array
{
    $rows = db_all(
        "SELECT a.id, a.numero_aluno, u.nome, u.foto,
                f.tipo AS falta_tipo
           FROM alunos a
           JOIN utilizadores u ON u.id = a.utilizador_id
           LEFT JOIN faltas f ON f.aluno_id = a.id AND f.horario_id = ? AND f.data_falta = ?
          WHERE a.turma_id = ?
          ORDER BY u.nome", [$lesson['id'], $lesson['data'], $lesson['turma_id']]);
    foreach ($rows as &$r) {
        $r['status'] = $r['falta_tipo'] === null ? 'present' : ($r['falta_tipo'] === 'atraso' ? 'late' : 'absent');
    }
    unset($r);
    return $rows;
}

/**
 * Guarda as presenças de uma aula.
 * @param array<int,string> $status  aluno_id => present|absent|late
 */
function save_attendance(int $docenteId, array $lesson, array $status): void
{
    $roster = lesson_roster($lesson);
    db_transaction(function () use ($docenteId, $lesson, $status, $roster) {
        db_run(
            'INSERT INTO aulas_registadas (horario_id, data_aula, registado_por_id) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE registado_por_id = VALUES(registado_por_id)',
            [$lesson['id'], $lesson['data'], $docenteId]
        );

        foreach ($roster as $r) {
            $alunoId = (int) $r['id'];
            $new = $status[$alunoId] ?? 'present';
            if (!in_array($new, ['present', 'absent', 'late'], true)) $new = 'present';
            if ($new === $r['status']) continue;                                   // nada mudou

            $existing = db_row(
                'SELECT id FROM faltas WHERE aluno_id = ? AND horario_id = ? AND data_falta = ?',
                [$alunoId, $lesson['id'], $lesson['data']]);

            if ($new === 'present') {
                if ($existing) db_run('DELETE FROM faltas WHERE id = ?', [$existing['id']]);
                continue;
            }

            $tipo = $new === 'late' ? 'atraso' : 'injustificada';
            if ($existing) {
                // passou de falta para atraso (ou vice-versa): recomeça o ciclo de justificação
                db_run("UPDATE faltas SET tipo = ?, estado = 'pendente', registado_por_id = ? WHERE id = ?",
                       [$tipo, $docenteId, $existing['id']]);
                db_run('DELETE FROM justificacoes WHERE falta_id = ?', [$existing['id']]);
                $faltaId = (int) $existing['id'];
            } else {
                db_run(
                    "INSERT INTO faltas (aluno_id, disciplina_id, registado_por_id, data_falta, tipo, estado, horario_id)
                     VALUES (?, ?, ?, ?, ?, 'pendente', ?)",
                    [$alunoId, $lesson['disciplina_id'], $docenteId, $lesson['data'], $tipo, $lesson['id']]);
                $faltaId = db_last_id();
            }
            $uid = (int) db_val('SELECT utilizador_id FROM alunos WHERE id = ?', [$alunoId]);
            notify($uid, $faltaId, 'nova_falta', 'Foi-te registada uma falta.');
        }
    });
}

/** Contagens para o ecrã inicial do docente. */
function teacher_counts(int $docenteId, DateTimeImmutable $now): array
{
    return [
        'classes'  => (int) db_val('SELECT COUNT(DISTINCT turma_id) FROM disciplinas WHERE docente_id = ?', [$docenteId], 0),
        'students' => (int) db_val(
            'SELECT COUNT(*) FROM alunos WHERE turma_id IN (SELECT turma_id FROM disciplinas WHERE docente_id = ?)',
            [$docenteId], 0),
        'to_record' => count(lessons_due($docenteId, $now)),
        'pending'  => (int) db_val(
            "SELECT COUNT(*) FROM justificacoes j JOIN faltas f ON f.id = j.falta_id
               JOIN disciplinas d ON d.id = f.disciplina_id
              WHERE d.docente_id = ? AND j.estado = 'pendente'", [$docenteId], 0),
    ];
}

/** Pedidos de justificação das disciplinas do docente. */
function teacher_requests(int $docenteId, string $filter = 'all'): array
{
    $map = ['pending' => 'pendente', 'approved' => 'aprovada', 'rejected' => 'rejeitada'];
    $sql = "SELECT j.id, j.motivo, j.motivo_rejeicao, j.documento_url, j.estado, j.created_at, j.avaliado_em,
                   f.id AS falta_id, f.data_falta, d.id AS disciplina_id, d.nome AS disciplina,
                   ua.nome AS aluno, t.nome AS turma, uv.nome AS avaliador
              FROM justificacoes j
              JOIN faltas f ON f.id = j.falta_id
              JOIN disciplinas d ON d.id = f.disciplina_id
              JOIN alunos a ON a.id = j.aluno_id
              JOIN utilizadores ua ON ua.id = a.utilizador_id
              LEFT JOIN turmas t ON t.id = a.turma_id
              LEFT JOIN utilizadores uv ON uv.id = j.avaliado_por
             WHERE d.docente_id = ?";
    $params = [$docenteId];
    if (isset($map[$filter])) {
        $sql .= ' AND j.estado = ?';
        $params[] = $map[$filter];
    }
    $sql .= " ORDER BY (j.estado = 'pendente') DESC, j.created_at DESC, j.id DESC";
    return db_all($sql, $params);
}

/**
 * Aprova ou rejeita uma justificação (só se for de uma disciplina do docente).
 * Ao rejeitar pode guardar a razão, que o aluno e a direção conseguem ler.
 */
function decide_justification(array $user, int $docenteId, int $justId, bool $approve, ?string $rejectionReason = null): bool
{
    $j = db_row(
        "SELECT j.id, j.falta_id, a.utilizador_id AS aluno_user
           FROM justificacoes j
           JOIN faltas f ON f.id = j.falta_id
           JOIN disciplinas d ON d.id = f.disciplina_id
           JOIN alunos a ON a.id = j.aluno_id
          WHERE j.id = ? AND d.docente_id = ? AND j.estado = 'pendente'", [$justId, $docenteId]);
    if (!$j) return false;

    $reason = $approve ? null : (trim((string) $rejectionReason) ?: null);
    db_transaction(function () use ($user, $j, $approve, $reason) {
        db_run('UPDATE justificacoes SET estado = ?, avaliado_por = ?, avaliado_em = ?, motivo_rejeicao = ? WHERE id = ?',
               [$approve ? 'aprovada' : 'rejeitada', $user['id'], date('Y-m-d H:i:s'), $reason, $j['id']]);
        db_run('UPDATE faltas SET tipo = ?, estado = ? WHERE id = ?',
               [$approve ? 'justificada' : 'injustificada', $approve ? 'justificada' : 'rejeitada', $j['falta_id']]);
        notify((int) $j['aluno_user'], (int) $j['falta_id'],
               $approve ? 'justificacao_aprovada' : 'justificacao_rejeitada',
               $approve ? 'A tua justificação foi aprovada.' : 'A tua justificação foi rejeitada.');
    });
    return true;
}

/**
 * Edita o texto e, opcionalmente, o PDF de uma justificação.
 * A direção pode editar qualquer uma; um docente só as das suas disciplinas.
 * Devolve null ou a chave de erro.
 */
function update_justification(array $user, int $justId, bool $isDirector, int $docenteId, string $motivo, ?string $newDoc): ?string
{
    if (mb_strlen($motivo) < 5 || mb_strlen($motivo) > 1000) {
        return 'err_reason';
    }

    $sql = "SELECT j.id, j.documento_url
              FROM justificacoes j
              JOIN faltas f ON f.id = j.falta_id
              JOIN disciplinas d ON d.id = f.disciplina_id
             WHERE j.id = ?";
    $params = [$justId];
    if (!$isDirector) {
        $sql .= ' AND d.docente_id = ?';
        $params[] = $docenteId;
    }
    $j = db_row($sql . ' LIMIT 1', $params);
    if (!$j) {
        return 'err_just_invalid';
    }

    if ($newDoc) {
        db_run('UPDATE justificacoes SET motivo = ?, documento_url = ? WHERE id = ?', [$motivo, $newDoc, $justId]);
        delete_justification_file($j['documento_url']);
    } else {
        db_run('UPDATE justificacoes SET motivo = ? WHERE id = ?', [$motivo, $justId]);
    }
    return null;
}

/* ---------------------------------------------------------------
   Avisos de faltas enviados pela direção
   --------------------------------------------------------------- */

/** N.º de faltas (sem contar atrasos) de um aluno. */
function student_absence_count(int $alunoId): int
{
    return (int) db_val("SELECT COUNT(*) FROM faltas WHERE aluno_id = ? AND tipo <> 'atraso'", [$alunoId], 0);
}

/** Mensagem pré-definida: 3+ faltas, mais de 5, mais de 10. */
function absence_notice_key(int $absences): ?string
{
    if ($absences > 10) return 'absence_note_11';
    if ($absences > 5)  return 'absence_note_6';
    if ($absences >= 3) return 'absence_note_3';
    return null;
}

/** Envia ao aluno o aviso correspondente ao n.º de faltas. Devolve null ou a chave de erro. */
function notify_student_absences(int $alunoId): ?string
{
    $uid = (int) db_val('SELECT utilizador_id FROM alunos WHERE id = ? LIMIT 1', [$alunoId], 0);
    if (!$uid) return 'err_not_found';

    $key = absence_notice_key(student_absence_count($alunoId));
    if (!$key) return 'err_notify_min';

    notify($uid, null, 'aviso_faltas', t($key));
    return null;
}

/** Alunos das turmas do docente, com presença nas disciplinas dele. */
function teacher_students(int $docenteId, string $sort = 'recommended', ?int $turmaId = null): array
{
    $sql = "SELECT a.id, a.numero_aluno, u.nome, u.foto, t.id AS turma_id, t.nome AS turma,
                   (SELECT COUNT(*) FROM aulas_registadas ar
                      JOIN horarios h ON h.id = ar.horario_id JOIN disciplinas d ON d.id = h.disciplina_id
                     WHERE d.docente_id = ? AND d.turma_id = a.turma_id) AS aulas,
                   (SELECT COUNT(*) FROM faltas f JOIN disciplinas d ON d.id = f.disciplina_id
                     WHERE f.aluno_id = a.id AND d.docente_id = ? AND f.tipo <> 'atraso') AS faltas,
                   (SELECT COUNT(*) FROM faltas f JOIN disciplinas d ON d.id = f.disciplina_id
                     WHERE f.aluno_id = a.id AND d.docente_id = ? AND f.tipo = 'justificada') AS justificadas,
                   (SELECT COUNT(*) FROM justificacoes j JOIN faltas f ON f.id = j.falta_id
                      JOIN disciplinas d ON d.id = f.disciplina_id
                     WHERE j.aluno_id = a.id AND d.docente_id = ? AND j.estado = 'pendente') AS pendentes
              FROM alunos a
              JOIN utilizadores u ON u.id = a.utilizador_id
              JOIN turmas t ON t.id = a.turma_id
             WHERE a.turma_id IN (SELECT turma_id FROM disciplinas WHERE docente_id = ?)";
    $params = [$docenteId, $docenteId, $docenteId, $docenteId, $docenteId];
    if ($turmaId) {
        $sql .= ' AND a.turma_id = ?';
        $params[] = $turmaId;
    }
    $rows = db_all($sql, $params);
    foreach ($rows as &$r) {
        $r['aulas'] = (int) $r['aulas'];
        $r['faltas'] = (int) $r['faltas'];
        $r['justificadas'] = (int) $r['justificadas'];
        $r['pendentes'] = (int) $r['pendentes'];
        $r['rate'] = $r['aulas'] > 0 ? ratio($r['aulas'] - $r['faltas'], $r['aulas']) : null;
    }
    unset($r);

    $cmp = match ($sort) {
        'best'  => fn ($a, $b) => [$b['rate'] ?? -1, $a['nome']] <=> [$a['rate'] ?? -1, $b['nome']],
        'name'  => fn ($a, $b) => strcasecmp($a['nome'], $b['nome']),
        'class' => fn ($a, $b) => [$a['turma'], $a['nome']] <=> [$b['turma'], $b['nome']],
        // "recomendado": quem precisa de mais atenção (menor presença) primeiro
        default => fn ($a, $b) => [$a['rate'] ?? 101, $a['nome']] <=> [$b['rate'] ?? 101, $b['nome']],
    };
    usort($rows, $cmp);
    return $rows;
}

/* ---------------------------------------------------------------
   Painel / relatórios
   --------------------------------------------------------------- */

/** Estado de assiduidade: excellent | good | watch | risk | none */
function att_state(?float $rate): string
{
    if ($rate === null) return 'none';
    if ($rate >= 95) return 'excellent';
    if ($rate >= 85) return 'good';
    if ($rate >= 75) return 'watch';
    return 'risk';
}

/** Turmas do docente + alunos em risco / a acompanhar + progresso do registo de aulas. */
function teacher_class_cards(int $docenteId, DateTimeImmutable $now): array
{
    $classes = teacher_classes($docenteId);
    $due = [];
    foreach (lessons_due($docenteId, $now) as $l) $due[$l['turma']] = ($due[$l['turma']] ?? 0) + 1;
    $rec = [];
    foreach (lessons_recorded($docenteId, 5000) as $l) $rec[$l['turma']] = ($rec[$l['turma']] ?? 0) + 1;

    foreach ($classes as &$c) {
        $c['risk'] = $c['watch'] = 0;
        foreach (teacher_students($docenteId, 'name', $c['id']) as $s) {
            $st = att_state($s['rate']);
            if ($st === 'risk') $c['risk']++;
            elseif ($st === 'watch') $c['watch']++;
        }
        $r = $rec[$c['nome']] ?? 0;
        $d = $due[$c['nome']] ?? 0;
        $c['record_pct'] = ($r + $d) > 0 ? ratio($r, $r + $d) : null;
    }
    unset($c);
    return $classes;
}

/** Últimos acontecimentos do docente (aulas registadas e pedidos de justificação). */
function teacher_activity(int $docenteId, int $limit = 5): array
{
    $items = [];
    foreach (lessons_recorded($docenteId, 6) as $l) {
        $items[] = ['ts' => $l['data'] . ' ' . $l['hora_fim'], 'dot' => 'ok',
            'text' => t('act_recorded', $l['turma'], $l['disciplina']) . ((int) $l['ausentes'] ? ' · ' . t('act_absent_n', (int) $l['ausentes']) : ''),
            'href' => 'docente/presencas.php?h=' . (int) $l['horario_id'] . '&d=' . urlencode($l['data'])];
    }
    foreach (teacher_requests($docenteId) as $r) {
        $filter = $r['estado'] === 'pendente' ? 'pending' : ($r['estado'] === 'aprovada' ? 'approved' : 'rejected');
        $href = 'docente/pedidos.php?f=' . $filter . '#req-' . (int) $r['id'];
        if ($r['estado'] === 'pendente') {
            $items[] = ['ts' => $r['created_at'], 'dot' => 'warn', 'href' => $href,
                'text' => t('act_request', $r['aluno'], $r['turma'] ?? '')];
        } else {
            $ap = $r['estado'] === 'aprovada';
            $items[] = ['ts' => $r['avaliado_em'] ?: $r['created_at'], 'dot' => $ap ? 'ok' : 'bad', 'href' => $href,
                'text' => t('act_decided', t($ap ? 'act_decided_approved' : 'act_decided_rejected'), $r['aluno'])];
        }
    }
    usort($items, fn ($a, $b) => strcmp($b['ts'], $a['ts']));
    return array_slice($items, 0, $limit);
}

/** Resumo completo de uma turma para o relatório (totais, disciplinas e justificações). */
function teacher_class_report(int $docenteId, int $classId): array
{
    $students = teacher_students($docenteId, 'name', $classId);
    $total    = count($students);

    $lessons = (int) db_val(
        'SELECT COUNT(*) FROM aulas_registadas ar
           JOIN horarios h ON h.id = ar.horario_id
           JOIN disciplinas d ON d.id = h.disciplina_id
          WHERE d.docente_id = ? AND d.turma_id = ?', [$docenteId, $classId], 0);
    $absences = (int) db_val(
        "SELECT COUNT(*) FROM faltas f JOIN disciplinas d ON d.id = f.disciplina_id
          WHERE d.docente_id = ? AND d.turma_id = ? AND f.tipo <> 'atraso'", [$docenteId, $classId], 0);
    $justified = (int) db_val(
        "SELECT COUNT(*) FROM faltas f JOIN disciplinas d ON d.id = f.disciplina_id
          WHERE d.docente_id = ? AND d.turma_id = ? AND f.tipo = 'justificada'", [$docenteId, $classId], 0);

    $just = ['pendente' => 0, 'aprovada' => 0, 'rejeitada' => 0];
    foreach (db_all(
        "SELECT j.estado, COUNT(*) AS total
           FROM justificacoes j
           JOIN faltas f ON f.id = j.falta_id
           JOIN disciplinas d ON d.id = f.disciplina_id
          WHERE d.docente_id = ? AND d.turma_id = ?
          GROUP BY j.estado", [$docenteId, $classId]) as $r) {
        if (isset($just[$r['estado']])) $just[$r['estado']] = (int) $r['total'];
    }

    $subjects = [];
    foreach (db_all(
        "SELECT d.id, d.nome,
                (SELECT COUNT(*) FROM aulas_registadas ar JOIN horarios h ON h.id = ar.horario_id
                  WHERE h.disciplina_id = d.id) AS aulas,
                (SELECT COUNT(*) FROM faltas f WHERE f.disciplina_id = d.id AND f.tipo <> 'atraso') AS faltas
           FROM disciplinas d
          WHERE d.docente_id = ? AND d.turma_id = ?
          ORDER BY d.nome", [$docenteId, $classId]) as $s) {
        $s['aulas']  = (int) $s['aulas'];
        $s['faltas'] = (int) $s['faltas'];
        $slots = $s['aulas'] * $total;
        $s['rate'] = $slots > 0 ? ratio($slots - $s['faltas'], $slots) : null;
        $subjects[] = $s;
    }

    $risk = $watch = 0;
    foreach ($students as $s) {
        $st = att_state($s['rate']);
        if ($st === 'risk') $risk++;
        elseif ($st === 'watch') $watch++;
    }

    $slots = $lessons * $total;
    return [
        'students'  => $students,
        'total'     => $total,
        'lessons'   => $lessons,
        'absences'  => $absences,
        'justified' => $justified,
        'rate'      => $slots > 0 ? ratio($slots - $absences, $slots) : null,
        'just'      => $just,
        'subjects'  => $subjects,
        'risk'      => $risk,
        'watch'     => $watch,
    ];
}

/* ---------------------------------------------------------------
   Aprovação de novos alunos (pedidos de registo)
   --------------------------------------------------------------- */

/** Pedidos de registo de alunos para as turmas do docente. */
function teacher_registration_requests(int $docenteId): array
{
    return db_all(
        "SELECT p.id, p.nome, p.email, p.created_at, t.id AS turma_id, t.nome AS turma
           FROM pedidos_registo p
           JOIN turmas t ON t.id = p.turma_id
          WHERE p.turma_id IN (SELECT turma_id FROM disciplinas WHERE docente_id = ?)
          ORDER BY p.created_at, p.id",
        [$docenteId]
    );
}

/**
 * Aceita ou recusa um pedido de registo de um aluno de uma turma do docente.
 * Ao aceitar, a conta só nesse momento é criada em `utilizadores`/`alunos`.
 */
function decide_registration(int $docenteId, int $requestId, bool $approve): bool
{
    $p = db_row(
        'SELECT p.id, p.nome, p.email, p.password_hash, p.turma_id
           FROM pedidos_registo p
          WHERE p.id = ? AND p.turma_id IN (SELECT turma_id FROM disciplinas WHERE docente_id = ?)',
        [$requestId, $docenteId]
    );
    if (!$p) {
        return false;
    }
    if (!$approve) {
        db_run('DELETE FROM pedidos_registo WHERE id = ?', [$p['id']]);
        return true;
    }
    if (db_val('SELECT 1 FROM utilizadores WHERE email = ? LIMIT 1', [$p['email']])) {
        return false;                                        // o email entretanto já foi usado
    }

    db_transaction(function () use ($p) {
        db_run("INSERT INTO utilizadores (nome, email, password_hash, perfil, estado) VALUES (?, ?, ?, 'aluno', 'ativo')",
               [$p['nome'], $p['email'], $p['password_hash']]);
        $uid = db_last_id();
        db_run('INSERT INTO alunos (utilizador_id, numero_aluno, turma_id) VALUES (?, ?, ?)',
               [$uid, 'A' . date('Y') . str_pad((string) $uid, 4, '0', STR_PAD_LEFT), $p['turma_id']]);
        db_run('DELETE FROM pedidos_registo WHERE id = ?', [$p['id']]);
        notify($uid, null, 'registo_aprovado', 'A tua conta foi aprovada. Já podes entrar.');
    });
    return true;
}
