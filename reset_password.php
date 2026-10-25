<?php
require __DIR__ . '/config/site.php';
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: perfil.php');
    exit;
}

// O token vem no link (GET) e é reenviado num campo escondido (POST)
$token = is_string($_POST['token'] ?? null) ? $_POST['token'] : (is_string($_GET['token'] ?? null) ? $_GET['token'] : '');
$reset = null;   // linha de password_resets, se o link for válido

if (preg_match('/^[a-f0-9]{64}$/', $token)) {
    try {
        $hash = hash('sha256', $token);
        $stmt = $conn->prepare('SELECT id, utilizador_id FROM password_resets WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() LIMIT 1');
        $stmt->bind_param('s', $hash);
        $stmt->execute();
        $reset = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();
    } catch (Throwable $e) {
        $reset = null;   // tabela ainda não existe ou erro: tratar como link inválido
    }
}

$errors = [];

if ($reset && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = post_str('password');
    $confirm  = post_str('confirm_password');

    if (!csrf_valid(post_str('csrf'))) {
        $errors['form'] = t('err.session');
    } elseif (mb_strlen($password) < PASSWORD_MIN_LENGTH) {
        $errors['password'] = t('register.err_password', PASSWORD_MIN_LENGTH);
    } elseif ($password !== $confirm) {
        $errors['confirm'] = t('register.err_match');
    } else {
        try {
            $newHash = password_hash($password, PASSWORD_DEFAULT);

            $conn->begin_transaction();
            $up = $conn->prepare('UPDATE utilizadores SET password_hash = ? WHERE id = ?');
            $up->bind_param('si', $newHash, $reset['utilizador_id']);
            $up->execute();
            $up->close();

            // Invalida este e quaisquer outros pedidos pendentes do utilizador
            $used = $conn->prepare('UPDATE password_resets SET used_at = NOW() WHERE utilizador_id = ? AND used_at IS NULL');
            $used->bind_param('i', $reset['utilizador_id']);
            $used->execute();
            $used->close();
            $conn->commit();

            header('Location: login.php?reset=1');
            exit;
        } catch (Throwable $e) {
            $conn->rollback();
            error_log('EADOX reset_password: ' . $e->getMessage());
            $errors['form'] = t('err.generic');
        }
    }
}

$pageTitle = 'EADOX | ' . t('meta.reset');
$navRight  = 'brand';
$bodyClass = 'page-auth';
include __DIR__ . '/includes/header.php';
?>

<main class="auth photo" style="background-image: url('assets/img/login-bg.jpg')">
    <div class="form-card auth-card">
        <?php if (!$reset): ?>
            <h1 class="auth-title-sm"><?= t_h('reset.title') ?></h1>
            <p class="notice notice-error" role="alert"><?= t_h('reset.invalid') ?></p>
            <p class="auth-switch"><a href="forgot_password.php"><?= t_h('reset.request_new') ?></a></p>
        <?php else: ?>
            <h1 class="auth-title-sm"><?= t_h('reset.title') ?></h1>

            <?php if (isset($errors['form'])): ?>
                <p class="notice notice-error" role="alert"><?= h($errors['form']) ?></p>
            <?php endif; ?>

            <form method="post" action="reset_password.php" data-password-form>
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= h($token) ?>">

                <div class="field">
                    <label for="p-pass"><?= t_h('reset.password') ?></label>
                    <input id="p-pass" name="password" type="password" autocomplete="new-password" required
                           minlength="<?= PASSWORD_MIN_LENGTH ?>"
                           placeholder="<?= t_h('register.password_ph') ?>"
                           data-msg-short="<?= h(t('register.err_password', PASSWORD_MIN_LENGTH)) ?>"
                           <?= isset($errors['password']) ? 'aria-invalid="true" aria-describedby="p-pass-err"' : '' ?>>
                    <?php if (isset($errors['password'])): ?><p class="field-error" id="p-pass-err"><?= h($errors['password']) ?></p><?php endif; ?>
                </div>

                <div class="field">
                    <label for="p-confirm"><?= t_h('reset.confirm') ?></label>
                    <input id="p-confirm" name="confirm_password" type="password" autocomplete="new-password" required
                           minlength="<?= PASSWORD_MIN_LENGTH ?>"
                           placeholder="<?= t_h('register.password_ph') ?>"
                           data-match="p-pass" data-msg-match="<?= t_h('register.err_match') ?>"
                           <?= isset($errors['confirm']) ? 'aria-invalid="true" aria-describedby="p-confirm-err"' : '' ?>>
                    <?php if (isset($errors['confirm'])): ?><p class="field-error" id="p-confirm-err"><?= h($errors['confirm']) ?></p><?php endif; ?>
                </div>

                <button class="btn-primary" type="submit"><?= t_h('reset.submit') ?></button>
            </form>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
