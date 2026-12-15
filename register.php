<?php
require __DIR__ . '/includes/bootstrap.php';

if ($u = auth_user()) {
    redirect(home_for($u['perfil']));
}

$sent = input('enviado', '', 'get') === '1';
$errors = [];
$old = ['name' => '', 'email' => '', 'class' => ''];

// Turmas disponíveis para o aluno escolher no registo
$classes = db_all('SELECT id, nome, curso, ano_letivo FROM turmas ORDER BY ano_letivo DESC, nome');
$classIds = array_map(fn ($c) => (int) $c['id'], $classes);

if (is_post()) {
    $old['name']  = trim(preg_replace('/\s+/', ' ', input('name')));
    $old['email'] = strtolower(input('email'));
    $old['class'] = input('class');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirm  = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';

    if (!csrf_ok()) {
        $errors['form'] = t('err_session_expired');
    }
    if ($old['name'] === '' || mb_strlen($old['name']) > 150) {
        $errors['name'] = t('err_name');
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 255) {
        $errors['email'] = t('err_email');
    }
    // A turma é obrigatória: são os docentes dessa turma que aprovam a entrada.
    if (!$classes) {
        $errors['form'] = t('err_no_classes');
    } elseif (!in_array((int) $old['class'], $classIds, true)) {
        $errors['class'] = t('err_class');
    }
    if (mb_strlen($password) < PASSWORD_MIN) {
        $errors['password'] = t('err_password_short', PASSWORD_MIN);
    } elseif (strlen($password) > 72) {
        $errors['password'] = t('err_password_long');
    } elseif ($password !== $confirm) {
        $errors['confirm'] = t('err_password_match');
    }

    if (input('accept_terms') !== '1') {
        $errors['terms'] = t('err_terms');
    }

    if (!$errors && db_val('SELECT 1 FROM utilizadores WHERE email = ? LIMIT 1', [$old['email']])) {
        $errors['email'] = t('err_email_taken');
    }
    if (!$errors && db_val('SELECT 1 FROM pedidos_registo WHERE email = ? LIMIT 1', [$old['email']])) {
        $errors['email'] = t('err_email_pending');
    }

    if (!$errors) {
        // O pedido fica pendente: só é criada a conta quando um docente da turma aceitar.
        db_run('INSERT INTO pedidos_registo (nome, email, password_hash, turma_id) VALUES (?, ?, ?, ?)',
               [$old['name'], $old['email'], password_hash($password, PASSWORD_DEFAULT), (int) $old['class']]);
        redirect('register.php?enviado=1');
    }
}

public_head(t('register_title'), 'register', true, 'page-auth page-register');
?>
<main id="main" class="auth-stage" tabindex="-1">
    <?php if ($sent): ?>
    <div class="form-card auth-card">
        <h1><?= th('reg_sent_title') ?></h1>
        <p><?= th('reg_sent_text') ?></p>
        <a class="btn btn-solid" href="<?= h(url('login.php')) ?>"><?= th('sign_in_link') ?></a>
    </div>
    <?php else: ?>
    <form class="form-card auth-card" method="post" action="<?= h(url('register.php')) ?>" novalidate>
        <h1 class="sr-only"><?= th('register_title') ?></h1>
        <?= csrf_field() ?>

        <?php if (isset($errors['form'])): ?>
            <p class="form-error" role="alert"><?= h($errors['form']) ?></p>
        <?php endif; ?>

        <div class="field">
            <label for="r-name"><?= th('f_name') ?></label>
            <input id="r-name" name="name" type="text" autocomplete="name" required maxlength="150"
                   placeholder="John Smith" value="<?= h($old['name']) ?>"
                   <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="r-name-err"' : 'autofocus' ?>>
            <?php if (isset($errors['name'])): ?><p class="field-error" id="r-name-err"><?= h($errors['name']) ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="r-email"><?= th('f_email') ?></label>
            <input id="r-email" name="email" type="email" autocomplete="email" required maxlength="255"
                   placeholder="example@edu.co" value="<?= h($old['email']) ?>"
                   <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="r-email-err"' : '' ?>>
            <?php if (isset($errors['email'])): ?><p class="field-error" id="r-email-err"><?= h($errors['email']) ?></p><?php endif; ?>
        </div>

        <?php if ($classes): ?>
        <div class="field">
            <label for="r-class"><?= th('f_class') ?></label>
            <select id="r-class" name="class" required
                    <?= isset($errors['class']) ? 'aria-invalid="true" aria-describedby="r-class-err"' : '' ?>>
                <option value=""><?= th('class_choose') ?></option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= (int) $c['id'] ?>"<?= (string) $c['id'] === $old['class'] ? ' selected' : '' ?>>
                        <?= h($c['nome'] . ($c['curso'] ? ' · ' . $c['curso'] : '') . ' (' . $c['ano_letivo'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['class'])): ?><p class="field-error" id="r-class-err"><?= h($errors['class']) ?></p><?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="field">
            <label for="r-pass"><?= th('f_create_password') ?></label>
            <input id="r-pass" name="password" type="password" autocomplete="new-password" required minlength="<?= PASSWORD_MIN ?>"
                   placeholder="<?= h(t('password_placeholder', PASSWORD_MIN)) ?>"
                   <?= isset($errors['password']) ? 'aria-invalid="true" aria-describedby="r-pass-err"' : '' ?>>
            <?php if (isset($errors['password'])): ?><p class="field-error" id="r-pass-err"><?= h($errors['password']) ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="r-pass2"><?= th('f_retype_password') ?></label>
            <input id="r-pass2" name="confirm_password" type="password" autocomplete="new-password" required minlength="<?= PASSWORD_MIN ?>"
                   placeholder="<?= h(t('password_placeholder', PASSWORD_MIN)) ?>"
                   <?= isset($errors['confirm']) ? 'aria-invalid="true" aria-describedby="r-pass2-err"' : '' ?>>
            <?php if (isset($errors['confirm'])): ?><p class="field-error" id="r-pass2-err"><?= h($errors['confirm']) ?></p><?php endif; ?>
        </div>

        <div class="field check">
            <input id="r-terms" name="accept_terms" type="checkbox" value="1" required
                   <?= isset($errors['terms']) ? 'aria-invalid="true" aria-describedby="r-terms-err"' : '' ?>>
            <div>
                <label for="r-terms"><?= t('consent_register', h(url('rgpd.php'))) ?></label>
                <?php if (isset($errors['terms'])): ?><p class="field-error" id="r-terms-err"><?= h($errors['terms']) ?></p><?php endif; ?>
            </div>
        </div>

        <button class="btn btn-solid" type="submit"<?= $classes ? '' : ' disabled' ?>><?= th('create_account') ?></button>

        <p class="form-alt"><?= th('have_account') ?> <a href="<?= h(url('login.php')) ?>"><?= th('sign_in_link') ?></a></p>
    </form>
    <?php endif; ?>
</main>
<?php public_foot(false); ?>
