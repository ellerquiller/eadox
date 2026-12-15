<?php
require __DIR__ . '/includes/bootstrap.php';

if ($u = auth_user()) {
    redirect(home_for($u['perfil']));
}

$error = '';
$email = '';

if (is_post()) {
    $email    = input('email');
    $password = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';

    // Proteção simples contra tentativas em massa: 5 falhas → espera de 60 s
    $lockedUntil = (int) ($_SESSION['login_lock'] ?? 0);

    if (!csrf_ok()) {
        $error = t('err_session_expired');
    } elseif ($lockedUntil > time()) {
        $error = t('err_login_locked', $lockedUntil - time());
    } elseif ($email === '' || $password === '') {
        $error = t('err_fill_all');
    } else {
        $user = db_row('SELECT id, password_hash, estado FROM utilizadores WHERE email = ? LIMIT 1', [$email]);

        // verifica sempre um hash, mesmo sem utilizador (tempo de resposta idêntico)
        $hash = $user['password_hash'] ?? '$2y$10$abcdefghijklmnopqrstuuAbCdEfGhIjKlMnOpQrStUvWxYz01234';
        $ok = password_verify($password, $hash) && $user !== null;

        if ($ok && $user['estado'] !== 'ativo') {
            $error = t('err_account_inactive');
        } elseif ($ok) {
            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                db_run('UPDATE utilizadores SET password_hash = ? WHERE id = ?',
                       [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
            }
            login_user($user);
            $row = db_row('SELECT perfil FROM utilizadores WHERE id = ?', [$user['id']]);
            redirect(home_for($row['perfil']));
        } else {
            // Registo ainda à espera de aprovação de um docente
            $pending = db_row('SELECT password_hash FROM pedidos_registo WHERE email = ? LIMIT 1', [$email]);
            if ($pending && password_verify($password, $pending['password_hash'])) {
                $error = t('err_registration_pending');
            } else {
                $_SESSION['login_fails'] = (int) ($_SESSION['login_fails'] ?? 0) + 1;
                if ($_SESSION['login_fails'] >= 5) {
                    $_SESSION['login_lock']  = time() + 60;
                    $_SESSION['login_fails'] = 0;
                }
                $error = t('err_login');
            }
        }
    }
}

public_head(t('login_title'), 'login', true, 'page-auth page-login');
?>
<main id="main" class="auth-stage" tabindex="-1">
    <form class="form-card auth-card" method="post" action="<?= h(url('login.php')) ?>" novalidate>
        <h1><?= th('login_heading') ?></h1>
        <?= csrf_field() ?>

        <?php if ($error): ?>
            <p class="form-error" role="alert"><?= h($error) ?></p>
        <?php endif; ?>

        <div class="field">
            <label for="l-email"><?= th('f_email') ?></label>
            <input id="l-email" name="email" type="email" autocomplete="email" required
                   placeholder="example@edu.co" value="<?= h($email) ?>" <?= $error ? '' : 'autofocus' ?>>
        </div>

        <div class="field">
            <label for="l-pass"><?= th('f_password') ?></label>
            <input id="l-pass" name="senha" type="password" autocomplete="current-password" required placeholder="********">
            <details class="forgot">
                <summary><?= th('forgot_password') ?></summary>
                <p><?= th('forgot_hint') ?></p>
            </details>
        </div>

        <button class="btn btn-solid" type="submit"><?= th('sign_in') ?></button>

        <p class="form-alt"><?= th('no_account') ?> <a href="<?= h(url('register.php')) ?>"><?= th('create_one') ?></a></p>
    </form>
</main>
<?php public_foot(false); ?>
