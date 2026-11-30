<?php
/**
 * Envio de ficheiros: justificações (PDF obrigatório) e fotografias de perfil.
 * Os ficheiros ficam em uploads/ com nomes aleatórios; o conteúdo é verificado
 * pelo tipo real (finfo), não pela extensão enviada.
 */
declare(strict_types=1);
if (defined('EADOX_UPLOADS')) { return; }
define('EADOX_UPLOADS', true);

/**
 * Guarda o documento de uma justificação (PDF).
 * Com $required = false, a ausência de ficheiro é aceite (usado na edição).
 * @return array{0: ?string, 1: ?string}  [caminho relativo | null, chave de erro | null]
 */
function save_justification_document(array $file, bool $required = true): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, $required ? 'err_file_required' : null];  // o documento é obrigatório no pedido
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return [null, in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) ? 'err_file_big' : 'err_file_upload'];
    }
    if ($file['size'] > MAX_DOC_BYTES) {
        return [null, 'err_file_big'];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if ($mime !== 'application/pdf') {
        return [null, 'err_file_type'];
    }
    $name = bin2hex(random_bytes(16)) . '.pdf';
    $dest = ROOT . '/uploads/justificacoes/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return [null, 'err_file_upload'];
    }
    return ['uploads/justificacoes/' . $name, null];
}

/** Apaga um documento de justificação dentro de uploads/justificacoes. */
function delete_justification_file(?string $path): void
{
    if (!$path) return;
    $base = realpath(ROOT . '/uploads/justificacoes');
    $file = realpath(ROOT . '/' . $path);
    if ($base && $file && strncmp($file, $base . DIRECTORY_SEPARATOR, strlen($base) + 1) === 0 && is_file($file)) {
        @unlink($file);
    }
}

/**
 * Guarda a fotografia de perfil (recorta em quadrado e reduz, se o GD existir).
 * @return array{0: ?string, 1: ?string}  [nome do ficheiro | null, chave de erro | null]
 */
function save_avatar(array $file, int $userId): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, 'err_file_upload'];
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return [null, in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) ? 'err_file_big' : 'err_file_upload'];
    }
    if ($file['size'] > MAX_AVATAR_BYTES) {
        return [null, 'err_file_big'];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true) || !@getimagesize($file['tmp_name'])) {
        return [null, 'err_avatar_type'];
    }

    $name = 'u' . $userId . '-' . bin2hex(random_bytes(6)) . '.jpg';
    $dest = ROOT . '/uploads/avatars/' . $name;

    if (function_exists('imagecreatefromstring')) {
        $src = @imagecreatefromstring((string) file_get_contents($file['tmp_name']));
        if (!$src) {
            return [null, 'err_avatar_type'];
        }
        $w = imagesx($src); $h = imagesy($src); $side = min($w, $h);
        $dst = imagecreatetruecolor(400, 400);
        imagecopyresampled($dst, $src, 0, 0, intdiv($w - $side, 2), intdiv($h - $side, 2), 400, 400, $side, $side);
        $ok = imagejpeg($dst, $dest, 86);
        imagedestroy($src); imagedestroy($dst);
        if (!$ok) {
            return [null, 'err_file_upload'];
        }
    } else {
        // sem GD: guarda o original com a extensão correta
        $name = preg_replace('/\.jpg$/', ['image/jpeg' => '.jpg', 'image/png' => '.png', 'image/webp' => '.webp'][$mime], $name);
        $dest = ROOT . '/uploads/avatars/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return [null, 'err_file_upload'];
        }
    }
    return [$name, null];
}

function delete_avatar_file(?string $name): void
{
    if ($name && preg_match('/^[A-Za-z0-9._-]+$/', $name)) {
        @unlink(ROOT . '/uploads/avatars/' . $name);
    }
}

/** Trata o formulário de fotografia da página de perfil (aluno e docente). */
function handle_profile_post(array $user, string $backPage): void
{
    if (!is_post()) return;
    if (!csrf_ok()) {
        flash('error', t('err_session_expired'));
        redirect($backPage);
    }
    $action = input('action');
    if ($action === 'avatar') {
        [$name, $err] = save_avatar($_FILES['foto'] ?? [], (int) $user['id']);
        if ($err) {
            flash('error', t($err));
        } else {
            delete_avatar_file($user['foto']);
            db_run('UPDATE utilizadores SET foto = ? WHERE id = ?', [$name, $user['id']]);
            flash('success', t('flash_avatar_saved'));
        }
    } elseif ($action === 'avatar_remove') {
        delete_avatar_file($user['foto']);
        db_run('UPDATE utilizadores SET foto = NULL WHERE id = ?', [$user['id']]);
        flash('success', t('flash_avatar_removed'));
    }
    redirect($backPage);
}
