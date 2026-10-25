<?php
require __DIR__ . '/config/site.php';
require __DIR__ . '/config/db.php';

if (is_logged_in()) {
    header('Location: perfil.php');
    exit;
}

$errors = [];
$old    = ['name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']      = trim(preg_replace('/[\r\n]+/', ' ', post_str('name')));
    $old['email']     = trim(post_str('email'));
    $password         = post_str('password');
    $confirm_password = post_str('confirm_password');

    if (!csrf_valid(post_str('csrf'))) {
        $errors['form'] = t('err.session');
    }
    if ($old['name'] === '' || mb_strlen($old['name']) > 150) {
        $errors['name'] = t('register.err_name');
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 255) {
        $errors['email'] = t('register.err_email');
    }
    if (mb_strlen($password) < PASSWORD_MIN_LENGTH) {
        $errors['password'] = t('register.err_password', PASSWORD_MIN_LENGTH);
    } elseif ($password !== $confirm_password) {
        $errors['confirm'] = t('register.err_match');
    }

    if (!$errors) {
        // Verifica se o email já existe (Prepared Statement)
        $stmt = $conn->prepare('SELECT id FROM utilizadores WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $old['email']);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        if ($exists) {
            $errors['email'] = t('register.err_exists');
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $perfil = 'aluno';   // perfil por omissão (minúsculas, como na base de dados)
            $estado = 'ativo';

            try {
                $insert = $conn->prepare('INSERT INTO utilizadores (nome, email, password_hash, perfil, estado) VALUES (?, ?, ?, ?, ?)');
                $insert->bind_param('sssss', $old['name'], $old['email'], $password_hash, $perfil, $estado);
                $insert->execute();
                $insert->close();

                header('Location: login.php?registered=1');
                exit;
            } catch (mysqli_sql_exception $e) {
                if ((int) $e->getCode() === 1062) {      // email duplicado (corrida entre pedidos)
                    $errors['email'] = t('register.err_exists');
                } else {
                    error_log('EADOX register: ' . $e->getMessage());
                    $errors['form'] = t('err.generic');
                }
            }
        }
    }
}

$pageTitle = 'EADOX | ' . t('meta.register');
$navRight  = 'brand';
$bodyClass = 'page-auth';
include __DIR__ . '/includes/header.php';
?>

<main class="auth photo" style="background-image: url('assets/img/register-bg.jpg')">
    <div class="form-card auth-card">
        <h1 class="sr-only"><?= t_h('register.title') ?></h1>

        <?php if (isset($errors['form'])): ?>
            <p class="notice notice-error" role="alert"><?= h($errors['form']) ?></p>
        <?php endif; ?>

        <form method="post" action="register.php" data-password-form>
            <?= csrf_field() ?>

            <div class="field">
                <label for="r-name"><?= t_h('register.name') ?></label>
                <input id="r-name" name="name" type="text" autocomplete="name" required maxlength="150"
                       placeholder="<?= t_h('register.name_ph') ?>" value="<?= h($old['name']) ?>"
                       <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="r-name-err"' : '' ?>>
                <?php if (isset($errors['name'])): ?><p class="field-error" id="r-name-err"><?= h($errors['name']) ?></p><?php endif; ?>
            </div>

            <div class="field">
                <label for="r-email"><?= t_h('register.email') ?></label>
                <input id="r-email" name="email" type="email" autocomplete="email" required maxlength="255"
                       placeholder="<?= t_h('register.email_ph') ?>" value="<?= h($old['email']) ?>"
                       <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="r-email-err"' : '' ?>>
                <?php if (isset($errors['email'])): ?><p class="field-error" id="r-email-err"><?= h($errors['email']) ?></p><?php endif; ?>
            </div>

            <div class="field">
                <label for="r-pass"><?= t_h('register.password') ?></label>
                <input id="r-pass" name="password" type="password" autocomplete="new-password" required
                       minlength="<?= PASSWORD_MIN_LENGTH ?>"
                       placeholder="<?= t_h('register.password_ph') ?>"
                       data-msg-short="<?= h(t('register.err_password', PASSWORD_MIN_LENGTH)) ?>"
                       <?= isset($errors['password']) ? 'aria-invalid="true" aria-describedby="r-pass-err"' : '' ?>>
                <?php if (isset($errors['password'])): ?><p class="field-error" id="r-pass-err"><?= h($errors['password']) ?></p><?php endif; ?>
            </div>

            <div class="field">
                <label for="r-confirm"><?= t_h('register.confirm') ?></label>
                <input id="r-confirm" name="confirm_password" type="password" autocomplete="new-password" required
                       minlength="<?= PASSWORD_MIN_LENGTH ?>"
                       placeholder="<?= t_h('register.password_ph') ?>"
                       data-match="r-pass" data-msg-match="<?= t_h('register.err_match') ?>"
                       <?= isset($errors['confirm']) ? 'aria-invalid="true" aria-describedby="r-confirm-err"' : '' ?>>
                <?php if (isset($errors['confirm'])): ?><p class="field-error" id="r-confirm-err"><?= h($errors['confirm']) ?></p><?php endif; ?>
            </div>

            <button class="btn-primary" type="submit"><?= t_h('register.submit') ?></button>
        </form>

        <p class="auth-switch"><?= t_h('register.have') ?> <a href="login.php"><?= t_h('register.signin') ?></a></p>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
