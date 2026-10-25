<?php
require __DIR__ . '/config/site.php';
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: perfil.php');
    exit;
}

$errors  = [];
$email   = '';
$sent    = false;
$devLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(post_str('email'));

    if (!csrf_valid(post_str('csrf'))) {
        $errors['form'] = t('err.session');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = t('forgot.err_email');
    } else {
        try {
            ensure_password_resets_table($conn);

            $stmt = $conn->prepare("SELECT id FROM utilizadores WHERE email = ? AND estado = 'ativo' LIMIT 1");
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($user) {
                $token = bin2hex(random_bytes(32));          // só o hash fica na base de dados
                $hash  = hash('sha256', $token);

                $del = $conn->prepare('DELETE FROM password_resets WHERE utilizador_id = ?');
                $del->bind_param('i', $user['id']);
                $del->execute();
                $del->close();

                $ins = $conn->prepare('INSERT INTO password_resets (utilizador_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))');
                $ins->bind_param('is', $user['id'], $hash);
                $ins->execute();
                $ins->close();

                $link    = site_base_url() . '/reset_password.php?token=' . $token . '&lang=' . current_lang();
                $subject = t('mail.reset_subject');
                if (function_exists('mb_encode_mimeheader')) {
                    $subject = mb_encode_mimeheader($subject, 'UTF-8');
                }
                $mailed = @mail($email, $subject, t('mail.reset_body', $link), [
                    'From'         => CONTACT_FROM,
                    'Content-Type' => 'text/plain; charset=UTF-8',
                ]);

                if (!$mailed) {
                    error_log('EADOX: could not send password reset email.');
                    if (DEV_MODE) {
                        $devLink = $link;
                    }
                }
            }

            // Resposta igual exista o email ou não (não revela que contas existem)
            $sent = true;
        } catch (Throwable $e) {
            error_log('EADOX forgot_password: ' . $e->getMessage());
            $errors['form'] = t('forgot.err_unavailable');
        }
    }
}

$pageTitle = 'EADOX | ' . t('meta.forgot');
$navRight  = 'brand';
$bodyClass = 'page-auth';
include __DIR__ . '/includes/header.php';
?>

<main class="auth photo" style="background-image: url('assets/img/login-bg.jpg')">
    <div class="form-card auth-card">
        <h1 class="auth-title-sm"><?= t_h('forgot.title') ?></h1>

        <?php if ($sent): ?>
            <p class="notice" role="status"><?= t_h('forgot.sent') ?></p>
            <?php if ($devLink !== ''): ?>
                <p class="notice notice-dev"><?= t_h('forgot.dev') ?><br><a href="<?= h($devLink) ?>"><?= h($devLink) ?></a></p>
            <?php endif; ?>
        <?php else: ?>
            <p class="auth-intro"><?= t_h('forgot.intro') ?></p>

            <?php if (isset($errors['form'])): ?>
                <p class="notice notice-error" role="alert"><?= h($errors['form']) ?></p>
            <?php endif; ?>

            <form method="post" action="forgot_password.php">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="f-email"><?= t_h('login.email') ?></label>
                    <input id="f-email" name="email" type="email" autocomplete="email" required maxlength="255"
                           placeholder="<?= t_h('login.email_ph') ?>" value="<?= h($email) ?>"
                           <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="f-email-err"' : '' ?>>
                    <?php if (isset($errors['email'])): ?><p class="field-error" id="f-email-err"><?= h($errors['email']) ?></p><?php endif; ?>
                </div>
                <button class="btn-primary" type="submit"><?= t_h('forgot.submit') ?></button>
            </form>
        <?php endif; ?>

        <p class="auth-switch"><a href="login.php"><?= t_h('forgot.back') ?></a></p>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
