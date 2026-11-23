<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_director.php';

$user = require_role('diretor');
director_ctx($user);

$errors = [];
$old = ['nome' => '', 'email' => '', 'numero' => '', 'especialidade' => ''];

// Só a direção pode criar contas de docente
if (is_post()) {
    $old['nome']          = trim(preg_replace('/\s+/', ' ', input('nome')));
    $old['email']         = strtolower(input('email'));
    $old['numero']        = input('numero_mecanografico');
    $old['especialidade'] = input('especialidade');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (!csrf_ok()) {
        $errors['form'] = t('err_session_expired');
    }
    if ($old['nome'] === '' || mb_strlen($old['nome']) > 150) {
        $errors['nome'] = t('err_name');
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 255) {
        $errors['email'] = t('err_email');
    }
    if ($old['numero'] === '' || mb_strlen($old['numero']) > 50) {
        $errors['numero'] = t('err_teacher_number');
    }
    if (mb_strlen($old['especialidade']) > 150) {
        $errors['especialidade'] = t('err_specialty');
    }
    if (mb_strlen($password) < PASSWORD_MIN) {
        $errors['password'] = t('err_password_short', PASSWORD_MIN);
    } elseif (strlen($password) > 72) {
        $errors['password'] = t('err_password_long');
    }

    if (!$errors) {
        $err = director_create_teacher(
            $old['nome'],
            $old['email'],
            $password,
            $old['numero'],
            $old['especialidade'] !== '' ? $old['especialidade'] : null
        );
        if ($err) {
            $errors['form'] = t($err);
        } else {
            flash('success', t('flash_teacher_created'));
            redirect('diretor/docentes.php');
        }
    }
}

$teachers = director_teachers();

app_head($user, t('nav_teachers'), 'teachers', 'page-teachers');
?>
<h1><?= th('all_teachers_title') ?></h1>
<p class="subtitle"><?= th('school_teachers_line', count($teachers)) ?></p>

<section class="card block-gap" aria-labelledby="new-teacher-title">
    <h2 class="card-title" id="new-teacher-title"><?= th('new_teacher') ?></h2>
    <p class="muted"><?= th('new_teacher_hint') ?></p>

    <?php if (isset($errors['form'])): ?><p class="form-error" role="alert"><?= h($errors['form']) ?></p><?php endif; ?>

    <form method="post" action="<?= h(url('diretor/docentes.php')) ?>" class="form-grid block-gap-sm" novalidate>
        <?= csrf_field() ?>

        <div class="field">
            <label for="t-name"><?= th('f_name') ?></label>
            <input id="t-name" name="nome" type="text" required maxlength="150" value="<?= h($old['nome']) ?>"
                   <?= isset($errors['nome']) ? 'aria-invalid="true" aria-describedby="t-name-err"' : '' ?>>
            <?php if (isset($errors['nome'])): ?><p class="field-error" id="t-name-err"><?= h($errors['nome']) ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="t-email"><?= th('f_email') ?></label>
            <input id="t-email" name="email" type="email" required maxlength="255" value="<?= h($old['email']) ?>"
                   <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="t-email-err"' : '' ?>>
            <?php if (isset($errors['email'])): ?><p class="field-error" id="t-email-err"><?= h($errors['email']) ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="t-number"><?= th('teacher_number') ?></label>
            <input id="t-number" name="numero_mecanografico" type="text" required maxlength="50" value="<?= h($old['numero']) ?>"
                   <?= isset($errors['numero']) ? 'aria-invalid="true" aria-describedby="t-number-err"' : '' ?>>
            <?php if (isset($errors['numero'])): ?><p class="field-error" id="t-number-err"><?= h($errors['numero']) ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="t-specialty"><?= th('specialty') ?></label>
            <input id="t-specialty" name="especialidade" type="text" maxlength="150" value="<?= h($old['especialidade']) ?>"
                   <?= isset($errors['especialidade']) ? 'aria-invalid="true" aria-describedby="t-specialty-err"' : '' ?>>
            <?php if (isset($errors['especialidade'])): ?><p class="field-error" id="t-specialty-err"><?= h($errors['especialidade']) ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="t-pass"><?= th('f_create_password') ?></label>
            <input id="t-pass" name="password" type="password" autocomplete="new-password" required minlength="<?= PASSWORD_MIN ?>"
                   placeholder="<?= h(t('password_placeholder', PASSWORD_MIN)) ?>"
                   <?= isset($errors['password']) ? 'aria-invalid="true" aria-describedby="t-pass-err"' : '' ?>>
            <?php if (isset($errors['password'])): ?><p class="field-error" id="t-pass-err"><?= h($errors['password']) ?></p><?php endif; ?>
        </div>

        <div class="field field-full">
            <button class="btn" type="submit"><?= th('create_teacher') ?></button>
        </div>
    </form>
</section>

<?php if (!$teachers): ?><p class="muted block-gap"><?= th('no_teachers') ?></p><?php endif; ?>
<ul class="row-cards block-gap">
    <?php foreach ($teachers as $t): ?>
        <?php $meta = ($t['especialidade'] ?: '-') . ' · ' . $t['numero_mecanografico'] . ' · ' . $t['email']; ?>
        <li>
            <div class="card row-card">
                <?= avatar($t['foto'], 'avatar', $t['nome']) ?>
                <span class="rc-main">
                    <strong><?= h($t['nome']) ?></strong>
                    <small><?= h($meta) ?></small>
                </span>
                <span class="rc-side">
                    <span class="tag st-none"><?= th('n_classes', $t['turmas']) ?></span>
                    <span class="tag st-none"><?= th('n_students', $t['alunos']) ?></span>
                    <?php if ($t['pendentes']): ?><span class="tag st-watch"><?= th('n_pending', $t['pendentes']) ?></span><?php endif; ?>
                </span>
            </div>
        </li>
    <?php endforeach; ?>
</ul>
<?php app_foot(); ?>
