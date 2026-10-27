<?php
/** POST: marca todas as notificações do utilizador como lidas. */
require __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
$user = auth_user();

if (!is_post() || !$user || !csrf_ok()) {
    http_response_code(403);
    echo json_encode(['ok' => false]);
    exit;
}
notifications_mark_read((int) $user['id']);
echo json_encode(['ok' => true]);
