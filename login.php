<?php
require __DIR__ . '/config/site.php';
require __DIR__ . '/config/db.php';

if (is_logged_in()) {
    header('Location: perfil.php');
    exit;
}

$login_error = '';
$email       = '';
$notice      = '';

if (($_GET['registered'] ?? '') === '1') {
    $notice = t('login.notice_registered');
} elseif (($_GET['reset'] ?? '') === '1') {
    $notice = t('login.notice_reset');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email        = trim(post_str('email'));
    $raw_password = post_str('senha'); // name="senha" no formulário

    if (!csrf_valid(post_str('csrf'))) {
        $login_error = t('err.session');
    } elseif ($email === '' || $raw_password === '') {
        $login_error = t('login.err_fill');
    } else {
        // Consulta segura com Prepared Statement
        $stmt = $conn->prepare('SELECT id, nome, email, password_hash, perfil, estado FROM utilizadores WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $ok = false;
        if ($user) {
            $hash = $user['password_hash'];
            if (@password_verify($raw_password, $hash)) {
                $ok = true;
            } elseif (hash_equals($hash, $raw_password) || hash_equals($hash, md5($raw_password))) {
                // Contas antigas com palavra-passe em texto simples ou md5
                $ok = true;
            }
        }

        if ($ok && strtolower($user['estado']) !== 'ativo') {
            $login_error = t('login.err_inactive');
        } elseif ($ok) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user']      = $user['email'];
            $_SESSION['user_name'] = $user['nome'];

            header('Location: perfil.php');
            exit;
        } else {
            $login_error = t('login.err_invalid');
        }
    }
}

$pageTitle = 'EADOX | ' . t('meta.login');
$navRight  = 'brand';
$bodyClass = 'page-auth';
include __DIR__ . '/includes/header.php';
?>

<main class="auth photo" style="background-image: url('assets/img/login-bg.jpg')">
    <div class="form-card auth-card">
        <h1><?= t_h('login.title') ?></h1>

        <?php if ($notice !== ''): ?>
            <p class="notice" role="status"><?= h($notice) ?></p>
        <?php endif; ?>
        <?php if ($login_error !== ''): ?>
            <p class="notice notice-error" role="alert"><?= h($login_error) ?></p>
        <?php endif; ?>

        <form method="post" action="login.php">
            <?= csrf_field() ?>

            <div class="field">
                <label for="l-email"><?= t_h('login.email') ?></label>
                <input id="l-email" name="email" type="email" autocomplete="email" required maxlength="255"
                       placeholder="<?= t_h('login.email_ph') ?>" value="<?= h($email) ?>">
            </div>

            <div class="field">
                <label for="l-pass"><?= t_h('login.password') ?></label>
                <input id="l-pass" name="senha" type="password" autocomplete="current-password" required
                       placeholder="********">
                <a class="field-link" href="forgot_password.php"><?= t_h('login.forgot') ?></a>
            </div>

            <button class="btn-primary" type="submit"><?= t_h('login.submit') ?></button>
        </form>

        <p class="auth-switch"><?= t_h('login.no_account') ?> <a href="register.php"><?= t_h('login.create') ?></a></p>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
