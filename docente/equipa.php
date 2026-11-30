<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_director.php';

$user = require_role('diretor');
director_ctx($user);

$errors = [];
$old = ['nome' => '', 'email' => '', 'numero' => '', 'especialidade' => ''];
$editId = (int) input('id', '0', 'get');

if (is_post()) {
    if (!csrf_ok()) {
        flash('error', t('err_session_expired'));
        redirect('docente/equipa.php');
    }
    $action = input('action');

    if ($action === 'create_teacher') {
        $old['nome']          = trim(preg_replace('/\s+/', ' ', input('nome')));
        $old['email']         = strtolower(input('email'));
        $old['numero']        = input('numero_mecanografico');
        $old['especialidade'] = input('especialidade');
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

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
                redirect('docente/equipa.php');
            }
        }
    }

    if ($action === 'update_director') {
        $targetId = (int) input('id');
        $nome     = trim(preg_replace('/\s+/', ' ', input('nome')));
        $email    = strtolower(input('email'));
        $numero   = input('numero_funcionario');
        $escola   = input('escola');
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        $err = null;
        if ($nome === '' || mb_strlen($nome) > 150) {
            $err = 'err_name';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
            $err = 'err_email';
        } elseif ($numero === '' || mb_strlen($numero) > 50) {
            $err = 'err_director_number';
        } elseif (mb_strlen($escola) > 150) {
            $err = 'err_specialty';
        } elseif ($password !== '' && mb_strlen($password) < PASSWORD_MIN) {
            $err = 'err_password_short';
        } elseif (strlen($password) > 72) {
            $err = 'err_password_long';
        } else {
            $err = director_update_director($targetId, $nome, $email, $numero, $escola !== '' ? $escola : null, $password);
        }

        if ($err) {
            flash('error', $err === 'err_password_short' ? t($err, PASSWORD_MIN) : t($err));
        } else {
            flash('success', t('flash_account_updated'));
        }
        redirect('docente/equipa.php?id=' . $targetId);
    }

    if ($action === 'delete_director') {
        $targetId = (int) input('id');
        $err = director_delete_director($user, $targetId);
        if ($err) {
            flash('error', t($err));
            redirect('docente/equipa.php?id=' . $targetId);
        }
        flash('success', t('flash_account_deleted'));
        redirect('docente/equipa.php');
    }

    redirect('docente/equipa.php');
}

$teachers = director_teachers();
$team     = director_team();
$editing  = $editId ? director_account($editId) : null;
if ($editId && !$editing) {
    flash('error', t('err_not_found'));
    redirect('docente/equipa.php');
}

app_head($user, t('nav_team'), 'teachers', 'page-teachers');
?>
<h1><?= th('nav_team') ?></h1>
<p class="subtitle"><?= th('school_teachers_line', count($teachers)) ?> · <?= th('director_team_line', count($team)) ?></p>

<section class="card block-gap" aria-labelledby="new-teacher-title">
    <h2 class="card-title" id="new-teacher-title"><?= th('new_teacher') ?></h2>
    <p class="muted"><?= th('new_teacher_hint') ?></p>

    <?php if (isset($errors['form'])): ?><p class="form-error" role="alert"><?= h($errors['form']) ?></p><?php endif; ?>

    <form method="post" action="<?= h(url('docente/equipa.php')) ?>" class="form-grid block-gap-sm" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create_teacher">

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

<section class="block-gap" aria-labelledby="teachers-title">
    <div class="sec-head"><h2 id="teachers-title"><?= th('all_teachers_title') ?></h2></div>
    <?php if (!$teachers): ?><p class="muted"><?= th('no_teachers') ?></p><?php endif; ?>
    <ul class="row-cards">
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
                        <?php if ($t['is_diretor']): ?><span class="tag st-excellent"><?= th('role_diretor') ?></span><?php endif; ?>
                        <span class="tag st-none"><?= th('n_classes', $t['turmas']) ?></span>
                        <span class="tag st-none"><?= th('n_students', $t['alunos']) ?></span>
                        <?php if ($t['pendentes']): ?><span class="tag st-watch"><?= th('n_pending', $t['pendentes']) ?></span><?php endif; ?>
                    </span>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="block-gap" aria-labelledby="team-title">
    <div class="sec-head"><h2 id="team-title"><?= th('director_team_title') ?></h2></div>
    <p class="muted"><?= th('director_team_hint') ?></p>

    <?php if ($editing): ?>
    <section class="card block-gap-sm" aria-labelledby="edit-director-title">
        <div class="sec-head">
            <h2 id="edit-director-title"><?= th('account_edit_title') ?> · <?= h($editing['nome']) ?></h2>
            <a href="<?= h(url('docente/equipa.php')) ?>"><?= th('back') ?></a>
        </div>

        <form method="post" action="<?= h(url('docente/equipa.php?id=' . (int) $editing['diretor_id'])) ?>" class="form-grid" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_director">
            <input type="hidden" name="id" value="<?= (int) $editing['diretor_id'] ?>">

            <div class="field">
                <label for="d-name"><?= th('f_name') ?></label>
                <input id="d-name" name="nome" type="text" required maxlength="150" value="<?= h($editing['nome']) ?>">
            </div>

            <div class="field">
                <label for="d-email"><?= th('f_email') ?></label>
                <input id="d-email" name="email" type="email" required maxlength="255" value="<?= h($editing['email']) ?>">
            </div>

            <div class="field">
                <label for="d-number"><?= th('staff_id') ?></label>
                <input id="d-number" name="numero_funcionario" type="text" required maxlength="50" value="<?= h($editing['numero_funcionario']) ?>">
            </div>

            <div class="field">
                <label for="d-school"><?= th('school') ?></label>
                <input id="d-school" name="escola" type="text" maxlength="150" value="<?= h($editing['escola'] ?? '') ?>">
            </div>

            <div class="field">
                <label for="d-pass"><?= th('new_password_optional') ?></label>
                <input id="d-pass" name="password" type="password" autocomplete="new-password" minlength="<?= PASSWORD_MIN ?>"
                       placeholder="<?= h(t('password_placeholder', PASSWORD_MIN)) ?>">
            </div>

            <div class="field field-full">
                <button class="btn" type="submit"><?= th('save_changes') ?></button>
            </div>
        </form>

        <p class="block-gap-sm">
            <button class="btn btn-alt" type="button" data-dialog-open="del-director"><?= th('account_delete') ?></button>
        </p>

        <dialog id="del-director" aria-labelledby="del-director-title">
            <h2 id="del-director-title"><?= th('account_delete') ?></h2>
            <p><?= th('account_delete_text') ?></p>
            <form method="post" action="<?= h(url('docente/equipa.php?id=' . (int) $editing['diretor_id'])) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete_director">
                <input type="hidden" name="id" value="<?= (int) $editing['diretor_id'] ?>">
                <div class="dialog-actions">
                    <button type="button" class="btn btn-ghost" data-dialog-close><?= th('cancel') ?></button>
                    <button type="submit" class="btn btn-alt"><?= th('confirm_delete_account') ?></button>
                </div>
            </form>
        </dialog>
    </section>
    <?php endif; ?>

    <ul class="row-cards">
        <?php foreach ($team as $d): ?>
            <li>
                <a class="card row-card" href="<?= h(url('docente/equipa.php?id=' . (int) $d['diretor_id'])) ?>">
                    <?= avatar($d['foto'], 'avatar avatar-md', $d['nome']) ?>
                    <span class="rc-main">
                        <strong><?= h($d['nome']) ?><?= (int) $d['utilizador_id'] === (int) $user['id'] ? ' · ' . th('my_profile') : '' ?></strong>
                        <small><?= h($d['email'] . ' · ' . $d['numero_funcionario'] . ($d['escola'] ? ' · ' . $d['escola'] : '')) ?></small>
                    </span>
                    <span class="rc-side"><?= icon('chevron', 26) ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php app_foot();
