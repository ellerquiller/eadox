<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_director.php';
require ROOT . '/includes/panel_ui.php';

$user = require_role('diretor');
director_ctx($user);

$id  = (int) input('id', '0', 'get');
$stu = director_student($id);
if (!$stu) {
    flash('error', t('err_not_found'));
    redirect('diretor/alunos.php');
}
$classes = director_classes();

// Editar ou apagar a conta do aluno (só a direção)
if (is_post()) {
    if (!csrf_ok()) {
        flash('error', t('err_session_expired'));
        redirect('diretor/aluno.php?id=' . $id);
    }
    $action = input('action');

    if ($action === 'update') {
        $nome    = trim(preg_replace('/\s+/', ' ', input('nome')));
        $email   = strtolower(input('email'));
        $numero  = input('numero_aluno');
        $turmaId = (int) input('turma_id') ?: null;

        $err = null;
        if ($nome === '' || mb_strlen($nome) > 150) {
            $err = 'err_name';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
            $err = 'err_email';
        } elseif ($numero === '' || mb_strlen($numero) > 50) {
            $err = 'err_student_number';
        } elseif ($turmaId !== null && !director_class($turmaId)) {
            $err = 'err_class';
        } else {
            $err = director_update_student($id, $nome, $email, $numero, $turmaId);
        }

        if ($err) {
            flash('error', t($err));
        } else {
            flash('success', t('flash_account_updated'));
        }
        redirect('diretor/aluno.php?id=' . $id);
    }

    if ($action === 'delete') {
        $err = director_delete_student($id);
        if ($err) {
            flash('error', t($err));
            redirect('diretor/aluno.php?id=' . $id);
        }
        flash('success', t('flash_account_deleted'));
        redirect('diretor/alunos.php');
    }
}

$turmaId  = $stu['turma_id'];
$summary  = student_summary($id, $turmaId);
$subjects = student_subjects($id, $turmaId);

$line = ($stu['turma'] ?: t('no_class_title')) . ' · ' . $stu['numero_aluno'] . ' · ' . $stu['email'];

app_head($user, t('nav_students'), 'students', 'page-student-detail');
?>
<p><a href="<?= h(url('diretor/alunos.php')) ?>">&larr; <?= th('back') ?></a></p>
<div class="student-head">
    <?= avatar($stu['foto'], 'avatar avatar-lg', $stu['nome']) ?>
    <div>
        <h1><?= h($stu['nome']) ?></h1>
        <p class="subtitle"><?= h($line) ?></p>
    </div>
</div>

<section class="kpi-row" aria-label="<?= th('summary') ?>">
    <?= ui_kpi('nav-attendance', $summary['lessons'], t('kpi_lessons_recorded')) ?>
    <?= ui_kpi('check', $summary['attended'], t('attended')) ?>
    <?= ui_kpi('warn', $summary['absences'], t('kpi_absences'), $summary['late'] ? t('sub_late_n', $summary['late']) : '', $summary['absences'] ? 'amber' : 'green') ?>
    <?= ui_kpi('nav-reports', pct($summary['rate'], 0), t('kpi_attendance_rate')) ?>
</section>

<div class="two-col block-gap">
    <details class="card">
        <summary><?= th('account_edit_title') ?></summary>
        <form method="post" action="<?= h(url('diretor/aluno.php?id=' . $id)) ?>" class="form-grid" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update">

            <div class="field">
                <label for="s-name"><?= th('f_name') ?></label>
                <input id="s-name" name="nome" type="text" required maxlength="150" value="<?= h($stu['nome']) ?>">
            </div>

            <div class="field">
                <label for="s-email"><?= th('f_email') ?></label>
                <input id="s-email" name="email" type="email" required maxlength="255" value="<?= h($stu['email']) ?>">
            </div>

            <div class="field">
                <label for="s-number"><?= th('id_number') ?></label>
                <input id="s-number" name="numero_aluno" type="text" required maxlength="50" value="<?= h($stu['numero_aluno']) ?>">
            </div>

            <div class="field">
                <label for="s-class"><?= th('class') ?></label>
                <select id="s-class" name="turma_id">
                    <option value=""><?= th('no_class_option') ?></option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= (int) $c['id'] ?>"<?= $c['id'] === $stu['turma_id'] ? ' selected' : '' ?>><?= h($c['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field field-full">
                <button class="btn" type="submit"><?= th('save_changes') ?></button>
            </div>
        </form>
    </details>

    <section class="card">
        <h2 class="card-title"><?= th('account_delete') ?></h2>
        <p class="muted"><?= th('account_delete_text') ?></p>
        <p class="block-gap-sm">
            <button class="btn btn-alt" type="button" data-dialog-open="del-account"><?= th('account_delete') ?></button>
        </p>
    </section>
</div>

<dialog id="del-account" aria-labelledby="del-account-title">
    <h2 id="del-account-title"><?= th('account_delete') ?></h2>
    <p><?= th('account_delete_text') ?></p>
    <form method="post" action="<?= h(url('diretor/aluno.php?id=' . $id)) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="delete">
        <div class="dialog-actions">
            <button type="button" class="btn btn-ghost" data-dialog-close><?= th('cancel') ?></button>
            <button type="submit" class="btn btn-alt"><?= th('confirm_delete_account') ?></button>
        </div>
    </form>
</dialog>

<?php if (!$turmaId): ?><p class="muted"><?= th('no_class_text') ?></p><?php endif; ?>

<?php foreach ($subjects as $s): ?>
    <section class="card student-subject">
        <h2 class="card-title"><?= h($s['nome']) ?> <small class="muted"><?= h(pct($s['rate'])) ?></small></h2>
        <p class="school-line">
            <?= th('attended') ?>: <?= (int) $s['presencas'] ?> ·
            <?= th('missed') ?>: <?= (int) $s['faltas'] ?> ·
            <?= th('justified') ?>: <?= (int) $s['justificadas'] ?> ·
            <?= th('not_justified') ?>: <?= (int) $s['nao_just'] ?>
        </p>
        <?= ui_bar($s['rate']) ?>
        <?php if ($s['historial']): ?>
            <ul class="history-list">
                <?php foreach ($s['historial'] as $f): ?>
                    <li>
                        <time datetime="<?= h($f['data_falta']) ?>"><?= h(date_dmy($f['data_falta'])) ?></time>
                        <?= status_badge(falta_status($f)) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?><p class="muted"><?= th('no_absences') ?></p><?php endif; ?>
    </section>
<?php endforeach; ?>
<?php app_foot(); ?>
