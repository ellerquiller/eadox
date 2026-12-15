<?php
/**
 * Consultas e ações da direção: visão de toda a escola (turmas, alunos,
 * docentes e justificações), sem as restrições de um docente.
 */
declare(strict_types=1);
if (defined('EADOX_DATA_DIRECTOR')) { return; }
define('EADOX_DATA_DIRECTOR', true);

require_once ROOT . '/includes/data_teacher.php';   // att_state()
require_once ROOT . '/includes/data_student.php';   // student_subjects(), falta_status()

/** Dados do diretor ligado (a conta tem de ter linha em `diretores`). */
function director_ctx(array $user): array
{
    $row = db_row(
        'SELECT d.id AS diretor_id, d.numero_funcionario, d.escola
           FROM diretores d
          WHERE d.utilizador_id = ? AND d.ativo = 1 LIMIT 1',
        [$user['id']]
    );
    if (!$row) {
        http_response_code(403);
        exit(t('err_no_director'));
    }
    return $row;
}

/** Todas as turmas da escola, com alunos, aulas, faltas e alunos em risco. */
function director_classes(): array
{
    $rows = db_all(
        "SELECT t.id, t.nome, t.curso, t.ano_letivo, ud.nome AS diretor,
                (SELECT COUNT(*) FROM alunos a WHERE a.turma_id = t.id) AS alunos,
                (SELECT COUNT(*) FROM aulas_registadas ar
                   JOIN horarios h ON h.id = ar.horario_id
                   JOIN disciplinas d ON d.id = h.disciplina_id
                  WHERE d.turma_id = t.id) AS aulas,
                (SELECT COUNT(*) FROM faltas f
                   JOIN disciplinas d ON d.id = f.disciplina_id
                  WHERE d.turma_id = t.id AND f.tipo <> 'atraso') AS faltas
           FROM turmas t
           LEFT JOIN docentes dc ON dc.id = t.diretor_id
           LEFT JOIN utilizadores ud ON ud.id = dc.utilizador_id
          ORDER BY t.ano_letivo DESC, t.nome"
    );

    foreach ($rows as &$c) {
        $c['id']     = (int) $c['id'];
        $c['alunos'] = (int) $c['alunos'];
        $c['aulas']  = (int) $c['aulas'];
        $c['faltas'] = (int) $c['faltas'];

        $slots    = $c['aulas'] * $c['alunos'];
        $c['rate'] = $slots > 0 ? ratio($slots - $c['faltas'], $slots) : null;

        $c['risk'] = $c['watch'] = 0;
        foreach (director_students($c['id']) as $s) {
            $st = att_state($s['rate']);
            if ($st === 'risk')       $c['risk']++;
            elseif ($st === 'watch')  $c['watch']++;
        }
    }
    unset($c);
    return $rows;
}

/** Uma turma (ou null). */
function director_class(int $turmaId): ?array
{
    foreach (director_classes() as $c) {
        if ($c['id'] === $turmaId) {
            return $c;
        }
    }
    return null;
}

/** Alunos da escola (opcionalmente de uma turma), com presença por turma. */
function director_students(?int $turmaId = null, string $sort = 'recommended'): array
{
    $sql = "SELECT a.id, a.numero_aluno, a.turma_id, u.nome, u.foto, u.id AS utilizador_id,
                   t.nome AS turma, t.curso,
                   (SELECT COUNT(*) FROM aulas_registadas ar
                      JOIN horarios h ON h.id = ar.horario_id
                      JOIN disciplinas d ON d.id = h.disciplina_id
                     WHERE d.turma_id = a.turma_id) AS aulas,
                   (SELECT COUNT(*) FROM faltas f
                      JOIN disciplinas d ON d.id = f.disciplina_id
                     WHERE f.aluno_id = a.id AND d.turma_id = a.turma_id
                       AND f.tipo <> 'atraso') AS faltas
              FROM alunos a
              JOIN utilizadores u ON u.id = a.utilizador_id
              LEFT JOIN turmas t ON t.id = a.turma_id";
    $params = [];
    if ($turmaId !== null) {
        $sql .= ' WHERE a.turma_id = ?';
        $params[] = $turmaId;
    }

    $rows = db_all($sql, $params);
    foreach ($rows as &$r) {
        $r['id']     = (int) $r['id'];
        $r['aulas']  = (int) $r['aulas'];
        $r['faltas'] = (int) $r['faltas'];
        $r['rate']   = $r['aulas'] > 0 ? ratio($r['aulas'] - $r['faltas'], $r['aulas']) : null;
    }
    unset($r);

    $cmp = match ($sort) {
        'best'  => fn ($a, $b) => [$b['rate'] ?? -1, $a['nome']] <=> [$a['rate'] ?? -1, $b['nome']],
        'name'  => fn ($a, $b) => strcasecmp($a['nome'], $b['nome']),
        'class' => fn ($a, $b) => [$a['turma'] ?? '', $a['nome']] <=> [$b['turma'] ?? '', $b['nome']],
        // "recomendado": quem precisa de mais atenção (menor presença) primeiro
        default => fn ($a, $b) => [$a['rate'] ?? 101, $a['nome']] <=> [$b['rate'] ?? 101, $b['nome']],
    };
    usort($rows, $cmp);
    return $rows;
}

/** Aluno + turma (ou null). */
function director_student(int $alunoId): ?array
{
    $row = db_row(
        'SELECT a.id, a.numero_aluno, a.turma_id, u.nome, u.email, u.foto,
                t.nome AS turma, t.curso
           FROM alunos a
           JOIN utilizadores u ON u.id = a.utilizador_id
           LEFT JOIN turmas t ON t.id = a.turma_id
          WHERE a.id = ? LIMIT 1',
        [$alunoId]
    );
    if ($row) {
        $row['id'] = (int) $row['id'];
        $row['turma_id'] = $row['turma_id'] !== null ? (int) $row['turma_id'] : null;
    }
    return $row;
}

/** Disciplinas de uma turma com docente, aulas registadas e faltas. */
function director_class_subjects(int $turmaId): array
{
    $rows = db_all(
        "SELECT d.id, d.nome, d.codigo, u.nome AS docente,
                (SELECT COUNT(*) FROM aulas_registadas ar
                   JOIN horarios h ON h.id = ar.horario_id
                  WHERE h.disciplina_id = d.id) AS aulas,
                (SELECT COUNT(*) FROM faltas f
                  WHERE f.disciplina_id = d.id AND f.tipo <> 'atraso') AS faltas
           FROM disciplinas d
           JOIN docentes dc ON dc.id = d.docente_id
           JOIN utilizadores u ON u.id = dc.utilizador_id
          WHERE d.turma_id = ?
          ORDER BY d.nome",
        [$turmaId]
    );
    $alunos = (int) db_val('SELECT COUNT(*) FROM alunos WHERE turma_id = ?', [$turmaId], 0);

    foreach ($rows as &$s) {
        $s['id']    = (int) $s['id'];
        $s['aulas'] = (int) $s['aulas'];
        $s['faltas'] = (int) $s['faltas'];
        $slots      = $s['aulas'] * $alunos;
        $s['rate']  = $slots > 0 ? ratio($slots - $s['faltas'], $slots) : null;
    }
    unset($s);
    return $rows;
}

/** Docentes ativos com turmas, alunos e pedidos pendentes. */
function director_teachers(): array
{
    $rows = db_all(
        "SELECT dc.id, dc.numero_mecanografico, dc.especialidade,
                u.nome, u.email, u.foto,
                EXISTS (SELECT 1 FROM diretores dr
                         WHERE dr.utilizador_id = dc.utilizador_id AND dr.ativo = 1) AS is_diretor,
                (SELECT COUNT(DISTINCT d.turma_id) FROM disciplinas d
                  WHERE d.docente_id = dc.id) AS turmas,
                (SELECT COUNT(*) FROM alunos a
                  WHERE a.turma_id IN (SELECT d.turma_id FROM disciplinas d
                                        WHERE d.docente_id = dc.id)) AS alunos,
                (SELECT COUNT(*) FROM justificacoes j
                   JOIN faltas f ON f.id = j.falta_id
                   JOIN disciplinas d ON d.id = f.disciplina_id
                  WHERE d.docente_id = dc.id AND j.estado = 'pendente') AS pendentes
           FROM docentes dc
           JOIN utilizadores u ON u.id = dc.utilizador_id
          WHERE dc.ativo = 1
          ORDER BY u.nome"
    );
    foreach ($rows as &$t) {
        $t['turmas']    = (int) $t['turmas'];
        $t['alunos']    = (int) $t['alunos'];
        $t['pendentes'] = (int) $t['pendentes'];
    }
    unset($t);
    return $rows;
}

/** Indicadores gerais da escola. */
function director_counts(): array
{
    return [
        'students' => (int) db_val('SELECT COUNT(*) FROM alunos', [], 0),
        'teachers' => (int) db_val('SELECT COUNT(*) FROM docentes WHERE ativo = 1', [], 0),
        'classes'  => (int) db_val('SELECT COUNT(*) FROM turmas', [], 0),
        'pending'  => (int) db_val("SELECT COUNT(*) FROM justificacoes WHERE estado = 'pendente'", [], 0),
    ];
}

/** Presença geral da escola (todas as turmas). */
function director_overall(): array
{
    $slots = 0;
    $absences = 0;
    foreach (director_classes() as $c) {
        $slots    += $c['aulas'] * $c['alunos'];
        $absences += $c['faltas'];
    }
    $attended = max(0, $slots - $absences);

    return [
        'lessons'  => $slots,
        'attended' => $attended,
        'absences' => $absences,
        'late'     => (int) db_val("SELECT COUNT(*) FROM faltas WHERE tipo = 'atraso'", [], 0),
        'rate'     => $slots > 0 ? ratio($attended, $slots) : null,
    ];
}

/** Pedidos de justificação de toda a escola. */
function director_requests(string $filter = 'all'): array
{
    $map = ['pending' => 'pendente', 'approved' => 'aprovada', 'rejected' => 'rejeitada'];
    $sql = "SELECT j.id, j.motivo, j.motivo_rejeicao, j.documento_url, j.estado, j.created_at, j.avaliado_em,
                   f.id AS falta_id, f.data_falta, d.id AS disciplina_id, d.nome AS disciplina,
                   ua.nome AS aluno, t.id AS turma_id, t.nome AS turma, ud.nome AS docente
              FROM justificacoes j
              JOIN faltas f ON f.id = j.falta_id
              JOIN disciplinas d ON d.id = f.disciplina_id
              JOIN alunos a ON a.id = j.aluno_id
              JOIN utilizadores ua ON ua.id = a.utilizador_id
              JOIN docentes dc ON dc.id = d.docente_id
              JOIN utilizadores ud ON ud.id = dc.utilizador_id
              LEFT JOIN turmas t ON t.id = a.turma_id
             WHERE 1 = 1";
    $params = [];
    if (isset($map[$filter])) {
        $sql .= ' AND j.estado = ?';
        $params[] = $map[$filter];
    }
    $sql .= " ORDER BY (j.estado = 'pendente') DESC, j.created_at DESC, j.id DESC";
    return db_all($sql, $params);
}

/** Aprova ou rejeita uma justificação de qualquer turma da escola. */
function director_decide_justification(array $user, int $justId, bool $approve, ?string $rejectionReason = null): bool
{
    $j = db_row(
        "SELECT j.id, j.falta_id, a.utilizador_id AS aluno_user
           FROM justificacoes j
           JOIN faltas f ON f.id = j.falta_id
           JOIN alunos a ON a.id = j.aluno_id
          WHERE j.id = ? AND j.estado = 'pendente'",
        [$justId]
    );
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

/** Últimos acontecimentos da escola (aulas registadas e justificações). */
function director_activity(int $limit = 5): array
{
    $items = [];
    foreach (db_all(
        "SELECT ar.data_aula AS data, h.hora_fim, h.id AS horario_id, d.nome AS disciplina,
                t.id AS turma_id, t.nome AS turma,
                (SELECT COUNT(*) FROM faltas f
                  WHERE f.horario_id = h.id AND f.data_falta = ar.data_aula
                    AND f.tipo <> 'atraso') AS ausentes
           FROM aulas_registadas ar
           JOIN horarios h ON h.id = ar.horario_id
           JOIN disciplinas d ON d.id = h.disciplina_id
           JOIN turmas t ON t.id = d.turma_id
          ORDER BY ar.data_aula DESC, h.hora_inicio DESC
          LIMIT 6"
    ) as $l) {
        $items[] = ['ts' => $l['data'] . ' ' . $l['hora_fim'], 'dot' => 'ok',
            'text' => t('act_recorded', $l['turma'], $l['disciplina'])
                    . ((int) $l['ausentes'] ? ' · ' . t('act_absent_n', (int) $l['ausentes']) : ''),
            'href' => 'docente/turma.php?id=' . (int) $l['turma_id']];
    }
    foreach (director_requests() as $r) {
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

/* ---------------------------------------------------------------
   Gestão de contas (docentes, alunos e diretores) — só a direção
   --------------------------------------------------------------- */

/** Contas com perfil de direção. */
function director_team(): array
{
    return db_all(
        'SELECT d.id AS diretor_id, d.numero_funcionario, d.escola,
                u.id AS utilizador_id, u.nome, u.email, u.foto
           FROM diretores d
           JOIN utilizadores u ON u.id = d.utilizador_id
          WHERE d.ativo = 1
          ORDER BY u.nome'
    );
}

/** Uma conta de direção (ou null). */
function director_account(int $diretorId): ?array
{
    $row = db_row(
        'SELECT d.id AS diretor_id, d.utilizador_id, d.numero_funcionario, d.escola,
                u.nome, u.email, u.foto
           FROM diretores d
           JOIN utilizadores u ON u.id = d.utilizador_id
          WHERE d.id = ? AND d.ativo = 1 LIMIT 1',
        [$diretorId]
    );
    return $row ?: null;
}

/** Cria um docente (só a direção pode fazê-lo). Devolve null ou a chave de erro. */
function director_create_teacher(string $nome, string $email, string $password, string $numero, ?string $especialidade): ?string
{
    if (db_val('SELECT 1 FROM utilizadores WHERE email = ? LIMIT 1', [$email])) return 'err_email_taken';
    if (db_val('SELECT 1 FROM docentes WHERE numero_mecanografico = ? LIMIT 1', [$numero])) return 'err_teacher_number_taken';

    db_transaction(function () use ($nome, $email, $password, $numero, $especialidade) {
        db_run("INSERT INTO utilizadores (nome, email, password_hash, perfil, estado) VALUES (?, ?, ?, 'docente', 'ativo')",
               [$nome, $email, password_hash($password, PASSWORD_DEFAULT)]);
        $uid = db_last_id();
        db_run('INSERT INTO docentes (utilizador_id, numero_mecanografico, especialidade, ativo) VALUES (?, ?, ?, 1)',
               [$uid, $numero, $especialidade]);
    });
    return null;
}

/** Cria um aluno (só a direção pode fazê-lo). Devolve null ou a chave de erro. */
/** Um docente ativo (ou null). */
function director_teacher(int $docenteId): ?array
{
    $row = db_row(
        'SELECT dc.id, dc.utilizador_id, dc.numero_mecanografico, dc.especialidade,
                u.nome, u.email, u.foto,
                EXISTS (SELECT 1 FROM diretores dr
                         WHERE dr.utilizador_id = dc.utilizador_id AND dr.ativo = 1) AS is_diretor
           FROM docentes dc
           JOIN utilizadores u ON u.id = dc.utilizador_id
          WHERE dc.id = ? AND dc.ativo = 1 LIMIT 1',
        [$docenteId]
    );
    return $row ?: null;
}

/** Atualiza os dados de um docente (palavra-passe vazia = manter). Devolve null ou a chave de erro. */
function director_update_teacher(int $docenteId, string $nome, string $email, string $numero, ?string $especialidade, string $password = ''): ?string
{
    $row = director_teacher($docenteId);
    if (!$row) return 'err_not_found';
    $uid = (int) $row['utilizador_id'];

    if (db_val('SELECT 1 FROM utilizadores WHERE email = ? AND id <> ? LIMIT 1', [$email, $uid])) {
        return 'err_email_taken';
    }
    if (db_val('SELECT 1 FROM docentes WHERE numero_mecanografico = ? AND id <> ? LIMIT 1', [$numero, $docenteId])) {
        return 'err_teacher_number_taken';
    }

    db_transaction(function () use ($docenteId, $uid, $nome, $email, $numero, $especialidade, $password) {
        db_run('UPDATE utilizadores SET nome = ?, email = ? WHERE id = ?', [$nome, $email, $uid]);
        if ($password !== '') {
            db_run('UPDATE utilizadores SET password_hash = ? WHERE id = ?',
                   [password_hash($password, PASSWORD_DEFAULT), $uid]);
        }
        db_run('UPDATE docentes SET numero_mecanografico = ?, especialidade = ? WHERE id = ?',
               [$numero, $especialidade, $docenteId]);
    });
    return null;
}

function director_create_student(string $nome, string $email, string $password, string $numero, ?int $turmaId): ?string
{
    if (db_val('SELECT 1 FROM utilizadores WHERE email = ? LIMIT 1', [$email])) return 'err_email_taken';
    if (db_val('SELECT 1 FROM alunos WHERE numero_aluno = ? LIMIT 1', [$numero])) return 'err_student_number_taken';

    db_transaction(function () use ($nome, $email, $password, $numero, $turmaId) {
        db_run("INSERT INTO utilizadores (nome, email, password_hash, perfil, estado) VALUES (?, ?, ?, 'aluno', 'ativo')",
               [$nome, $email, password_hash($password, PASSWORD_DEFAULT)]);
        $uid = db_last_id();
        db_run('INSERT INTO alunos (utilizador_id, numero_aluno, turma_id) VALUES (?, ?, ?)',
               [$uid, $numero, $turmaId]);
    });
    return null;
}

/** Atualiza a conta de um aluno (palavra-passe vazia = manter). Devolve null ou a chave de erro. */
function director_update_student(int $alunoId, string $nome, string $email, string $numero, ?int $turmaId, string $password = ''): ?string
{
    $row = db_row('SELECT utilizador_id FROM alunos WHERE id = ? LIMIT 1', [$alunoId]);
    if (!$row) return 'err_not_found';
    $uid = (int) $row['utilizador_id'];

    if (db_val('SELECT 1 FROM utilizadores WHERE email = ? AND id <> ? LIMIT 1', [$email, $uid])) {
        return 'err_email_taken';
    }
    if (db_val('SELECT 1 FROM alunos WHERE numero_aluno = ? AND id <> ? LIMIT 1', [$numero, $alunoId])) {
        return 'err_student_number_taken';
    }

    db_transaction(function () use ($alunoId, $uid, $nome, $email, $numero, $turmaId, $password) {
        db_run('UPDATE utilizadores SET nome = ?, email = ? WHERE id = ?', [$nome, $email, $uid]);
        if ($password !== '') {
            db_run('UPDATE utilizadores SET password_hash = ? WHERE id = ?',
                   [password_hash($password, PASSWORD_DEFAULT), $uid]);
        }
        db_run('UPDATE alunos SET numero_aluno = ?, turma_id = ? WHERE id = ?', [$numero, $turmaId, $alunoId]);
    });
    return null;
}

/** Apaga a conta de um aluno e os dados associados. Devolve null ou a chave de erro. */
function director_delete_student(int $alunoId): ?string
{
    $row = db_row(
        'SELECT a.utilizador_id, u.foto
           FROM alunos a JOIN utilizadores u ON u.id = a.utilizador_id
          WHERE a.id = ? LIMIT 1',
        [$alunoId]
    );
    if (!$row) return 'err_not_found';

    $docs = array_column(db_all(
        'SELECT documento_url FROM justificacoes WHERE aluno_id = ? AND documento_url IS NOT NULL',
        [$alunoId]
    ), 'documento_url');

    db_transaction(function () use ($alunoId, $row) {
        db_run('DELETE FROM justificacoes WHERE aluno_id = ?', [$alunoId]);
        db_run('DELETE FROM faltas WHERE aluno_id = ?', [$alunoId]);
        db_run('DELETE FROM notificacoes WHERE utilizador_id = ?', [$row['utilizador_id']]);
        db_run('DELETE FROM alunos WHERE id = ?', [$alunoId]);
        db_run('DELETE FROM utilizadores WHERE id = ?', [$row['utilizador_id']]);
    });

    director_unlink_uploads($docs, 'uploads/justificacoes');
    director_unlink_avatar($row['foto']);
    return null;
}

/** Atualiza a conta de um diretor (palavra-passe vazia = manter). */
function director_update_director(int $diretorId, string $nome, string $email, string $numero, ?string $escola, string $password = ''): ?string
{
    $row = db_row('SELECT utilizador_id FROM diretores WHERE id = ? AND ativo = 1 LIMIT 1', [$diretorId]);
    if (!$row) return 'err_not_found';
    $uid = (int) $row['utilizador_id'];

    if (db_val('SELECT 1 FROM utilizadores WHERE email = ? AND id <> ? LIMIT 1', [$email, $uid])) {
        return 'err_email_taken';
    }
    if (db_val('SELECT 1 FROM diretores WHERE numero_funcionario = ? AND id <> ? LIMIT 1', [$numero, $diretorId])) {
        return 'err_director_number_taken';
    }

    db_transaction(function () use ($diretorId, $uid, $nome, $email, $numero, $escola, $password) {
        db_run('UPDATE utilizadores SET nome = ?, email = ? WHERE id = ?', [$nome, $email, $uid]);
        if ($password !== '') {
            db_run('UPDATE utilizadores SET password_hash = ? WHERE id = ?',
                   [password_hash($password, PASSWORD_DEFAULT), $uid]);
        }
        db_run('UPDATE diretores SET numero_funcionario = ?, escola = ? WHERE id = ?', [$numero, $escola, $diretorId]);
    });
    return null;
}

/** Apaga a conta de um diretor (nunca a própria nem a última). */
function director_delete_director(array $user, int $diretorId): ?string
{
    $row = director_account($diretorId);
    if (!$row) return 'err_not_found';
    if ((int) $row['utilizador_id'] === (int) $user['id']) return 'err_cannot_delete_self';

    $others = (int) db_val('SELECT COUNT(*) FROM diretores WHERE ativo = 1 AND id <> ?', [$diretorId], 0);
    if ($others < 1) return 'err_last_director';

    // A direção também é docente: limpa a linha de docente, mas nunca apaga
    // alguém que ainda tenha turmas, disciplinas ou presenças registadas.
    $teacher = db_row('SELECT id FROM docentes WHERE utilizador_id = ? LIMIT 1', [$row['utilizador_id']]);
    if ($teacher) {
        $used = (int) db_val(
            'SELECT (SELECT COUNT(*) FROM disciplinas WHERE docente_id = ?)
                  + (SELECT COUNT(*) FROM aulas_registadas WHERE registado_por_id = ?)
                  + (SELECT COUNT(*) FROM faltas WHERE registado_por_id = ?)
                  + (SELECT COUNT(*) FROM turmas WHERE diretor_id = ?)',
            [$teacher['id'], $teacher['id'], $teacher['id'], $teacher['id']], 0);
        if ($used > 0) {
            return 'err_teacher_in_use';
        }
    }

    db_transaction(function () use ($diretorId, $row, $teacher) {
        if ($teacher) {
            db_run('DELETE FROM docentes WHERE id = ?', [$teacher['id']]);
        }
        db_run('DELETE FROM diretores WHERE id = ?', [$diretorId]);
        db_run('DELETE FROM notificacoes WHERE utilizador_id = ?', [$row['utilizador_id']]);
        db_run('DELETE FROM utilizadores WHERE id = ?', [$row['utilizador_id']]);
    });
    director_unlink_avatar($row['foto']);
    return null;
}

/** Apaga ficheiros de uploads/ validando que estão dentro da pasta indicada. */
function director_unlink_uploads(array $paths, string $folder): void
{
    $base = realpath(ROOT . '/' . $folder);
    if (!$base) return;
    foreach ($paths as $p) {
        $path = realpath(ROOT . '/' . $p);
        if ($path && strncmp($path, $base . DIRECTORY_SEPARATOR, strlen($base) + 1) === 0 && is_file($path)) {
            @unlink($path);
        }
    }
}

function director_unlink_avatar(?string $name): void
{
    if ($name && preg_match('/^[A-Za-z0-9._-]+$/', $name)) {
        @unlink(ROOT . '/uploads/avatars/' . $name);
    }
}
