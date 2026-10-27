<?php
/**
 * Notificações. O texto mostrado é gerado a partir de `tipo` + dados da falta,
 * por isso muda de idioma quando o utilizador troca PT | ENG.
 */
declare(strict_types=1);

function notify(int $userId, ?int $faltaId, string $tipo, string $fallbackMsg): void
{
    db_run(
        'INSERT INTO notificacoes (utilizador_id, falta_id, tipo, mensagem) VALUES (?, ?, ?, ?)',
        [$userId, $faltaId, $tipo, $fallbackMsg]
    );
}

/** Notificações mais recentes + número de por ler. */
function notifications_for(int $userId, int $limit = 10): array
{
    $rows = db_all(
        'SELECT n.id, n.tipo, n.mensagem, n.lida, n.created_at, n.falta_id,
                f.data_falta, f.tipo AS falta_tipo, d.nome AS disciplina, ua.nome AS aluno_nome
           FROM notificacoes n
           LEFT JOIN faltas f ON f.id = n.falta_id
           LEFT JOIN disciplinas d ON d.id = f.disciplina_id
           LEFT JOIN alunos a ON a.id = f.aluno_id
           LEFT JOIN utilizadores ua ON ua.id = a.utilizador_id
          WHERE n.utilizador_id = ?
          ORDER BY n.created_at DESC, n.id DESC
          LIMIT ?',
        [$userId, $limit]
    );
    foreach ($rows as &$n) {
        $n['text'] = notification_text($n);
    }
    unset($n);

    return [
        'items'  => $rows,
        'unread' => (int) db_val('SELECT COUNT(*) FROM notificacoes WHERE utilizador_id = ? AND lida = 0', [$userId], 0),
    ];
}

function notification_text(array $n): string
{
    if (!$n['falta_id'] || !$n['disciplina']) {
        return (string) $n['mensagem'];
    }
    $date = date_dmy($n['data_falta']);
    return match ($n['tipo']) {
        'nova_falta' => $n['falta_tipo'] === 'atraso'
            ? t('notif_late', $n['disciplina'], $date)
            : t('notif_absence', $n['disciplina'], $date),
        'justificacao_aprovada'  => t('notif_approved', $n['disciplina'], $date),
        'justificacao_rejeitada' => t('notif_rejected', $n['disciplina'], $date),
        'justificacao_pendente'  => t('notif_pending', (string) $n['aluno_nome'], $n['disciplina'], $date),
        default                  => (string) $n['mensagem'],
    };
}

function notifications_mark_read(int $userId): void
{
    db_run('UPDATE notificacoes SET lida = 1 WHERE utilizador_id = ? AND lida = 0', [$userId]);
}

/** "há 5 min" / "5 min ago" */
function time_ago($ts): string
{
    $diff = max(0, time() - to_dt($ts)->getTimestamp());
    if ($diff < 3600)  return t('ago_min', max(1, intdiv($diff, 60)));
    if ($diff < 86400) return t('ago_hours', intdiv($diff, 3600));
    if ($diff < 86400 * 7) return t('ago_days', intdiv($diff, 86400));
    return date_dmy($ts);
}
