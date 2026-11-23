<?php
/**
 * Abre o documento anexado a uma justificação.
 * Só o aluno que o enviou, o docente da disciplina, a direção e a administração podem vê-lo.
 */
require __DIR__ . '/includes/bootstrap.php';

$user = auth_user();
if (!$user) {
    redirect('login.php');
}

$id = filter_input(INPUT_GET, 'j', FILTER_VALIDATE_INT);
$j = $id ? db_row(
    'SELECT j.documento_url, a.utilizador_id AS aluno_user, dc.utilizador_id AS docente_user
       FROM justificacoes j
       JOIN faltas f ON f.id = j.falta_id
       JOIN disciplinas d ON d.id = f.disciplina_id
       JOIN docentes dc ON dc.id = d.docente_id
       JOIN alunos a ON a.id = j.aluno_id
      WHERE j.id = ?', [$id]) : null;

$allowed = $j && (
    in_array($user['perfil'], ['administrador', 'funcionario', 'diretor'], true)
    || (int) $j['aluno_user'] === (int) $user['id']
    || (int) $j['docente_user'] === (int) $user['id']
);

if (!$allowed || !$j['documento_url']) {
    http_response_code(404);
    exit(t('err_not_found'));
}

$base = realpath(ROOT . '/uploads/justificacoes');
$path = realpath(ROOT . '/' . $j['documento_url']);
if (!$base || !$path || strncmp($path, $base . DIRECTORY_SEPARATOR, strlen($base) + 1) !== 0 || !is_file($path)) {
    http_response_code(404);
    exit(t('err_not_found'));
}

$types = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
if (!isset($types[$ext])) {
    http_response_code(404);
    exit(t('err_not_found'));
}

header('Content-Type: ' . $types[$ext]);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: inline; filename="justificacao-' . (int) $id . '.' . $ext . '"');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; img-src 'self' data:");
header('Cache-Control: private, max-age=0');
readfile($path);
