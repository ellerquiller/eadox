<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_director.php';

$user = require_role('diretor');
director_ctx($user);

$editId = (int) input('id', '0', 'get');

if (is_post()) {
    if (!csrf_ok()) {
        flash('error', t('err_session_expired'));
        redirect('diretor/diretores.php');
    }
    $action   = input('action');
    $targetId = (int) input('id');

    if ($action === 'update') {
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
        redirect('diretor/diretores.php?id=' . $targetId);
    }

    if ($action === 'delete') {
        $err = director_delete_director($user, $targetId);
        if ($err) {
            flash('error', t($err));
            redirect('diretor/diretores.php?id=' . $targetId);
        }
        flash('success', t('flash_account_deleted'));
        redirect('diretor/diretores.php');
    }

    redirect('diretor/diretores.php');
}

$team = director_team();
$editing = $editId ? director_account($editId) : null;
if ($editId && !$editing) {
    flash('error', t('err_not_found'));
    redirect('diretor/diretores.php');
}

app_head($user, t('nav_directors'), 'directors', 'page-directors');
?>
<h1><?= th('director_team_title') ?></h1>
<p class="subtitle"><?= th('director_team_line', count($team)) ?></p>

<?php if ($editing): ?>
<section class="card block-gap" aria-labelledby="edit-director-title">
    <div class="sec-head">
        <h2 id="edit-director-title"><?= th('account_edit_title') ?> · <?= h($editing['nome']) ?></h2>
        <a href="<?= h(url('diretor/diretores.php')) ?>"><?= th('back') ?></a>
    </div>

    <form method="post" action="<?= h(url('diretor/diretores.php?id=' . (int) $editing['diretor_id'])) ?>" class="form-grid" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update">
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
        <form method="post" action="<?= h(url('diretor/diretores.php?id=' . (int) $editing['diretor_id'])) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int) $editing['diretor_id'] ?>">
            <div class="dialog-actions">
                <button type="button" class="btn btn-ghost" data-dialog-close><?= th('cancel') ?></button>
                <button type="submit" class="btn btn-alt"><?= th('confirm_delete_account') ?></button>
            </div>
        </form>
    </dialog>
</section>
<?php endif; ?>

<ul class="row-cards block-gap">
    <?php foreach ($team as $d): ?>
        <li>
            <a class="card row-card" href="<?= h(url('diretor/diretores.php?id=' . (int) $d['diretor_id'])) ?>">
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
<?php app_foot(); ?>
