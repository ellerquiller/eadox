<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_teacher.php';

$user = require_role('docente');
$ctx  = teacher_ctx($user);
$did  = (int) $ctx['docente_id'];

// Aprovação/recusa de novos alunos que pediram para entrar numa turma do docente
if (is_post()) {
    if (!csrf_ok()) {
        flash('error', t('err_session_expired'));
    } else {
        $decision = input('decision');
        if (in_array($decision, ['accept', 'reject'], true)
            && decide_registration($did, (int) input('id'), $decision === 'accept')) {
            flash('success', t($decision === 'accept' ? 'flash_registration_accepted' : 'flash_registration_rejected'));
        } else {
            flash('error', t('err_registration_invalid'));
        }
    }
    redirect('docente/alunos.php');
}

$sort = input('sort', 'recommended', 'get');
if (!in_array($sort, ['recommended', 'best', 'name', 'class'], true)) $sort = 'recommended';
$turma = (int) input('turma', '0', 'get') ?: null;
$students = teacher_students($did, $sort, $turma);
$classes = teacher_classes($did);
$regs = teacher_registration_requests($did);

app_head($user, t('nav_students'), 'students', 'page-students');
?>
<h1><?= th('my_students') ?></h1>

<?php if ($regs): ?>
<section class="card block-gap" aria-labelledby="reg-title">
    <div class="sec-head">
        <h2 id="reg-title"><?= th('reg_requests_title') ?> (<?= count($regs) ?>)</h2>
    </div>
    <p class="muted"><?= th('reg_requests_sub') ?></p>
    <ul class="row-cards block-gap-sm">
        <?php foreach ($regs as $r): ?>
            <li class="row-card">
                <span class="user-chip" aria-hidden="true"><?= h(initials($r['nome'])) ?></span>
                <span class="rc-main">
                    <strong><?= h($r['nome']) ?></strong>
                    <small><?= h($r['email']) ?> · <?= h($r['turma']) ?> · <?= h(date_dmy($r['created_at'])) ?></small>
                </span>
                <form method="post" class="inline-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <button class="btn btn-small" name="decision" value="accept"><?= th('accept') ?></button>
                    <button class="btn btn-small btn-alt" name="decision" value="reject"><?= th('reject') ?></button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>

<form class="sort-bar" method="get">
    <?php if ($turma): ?><input type="hidden" name="turma" value="<?= (int) $turma ?>"><?php endif; ?>
    <label for="sort"><?= th('sort_by') ?>:</label>
    <select id="sort" name="sort" data-autosubmit>
        <?php foreach (['recommended', 'best', 'name', 'class'] as $o): ?>
            <option value="<?= $o ?>"<?= $sort === $o ? ' selected' : '' ?>><?= th('sort_' . $o) ?></option>
        <?php endforeach; ?>
    </select>
    <?= icon('filter', 20) ?>
    <noscript><button class="btn btn-small" type="submit"><?= th('apply') ?></button></noscript>
</form>
<?php if ($turma && count($classes) > 1): ?>
    <p><a href="<?= h(url('docente/alunos.php')) ?>"><?= th('show_all_classes') ?></a></p>
<?php endif; ?>

<?php if (!$students): ?><p class="muted"><?= th('no_students') ?></p><?php endif; ?>
<ul class="student-list">
    <?php foreach ($students as $s): ?>
        <li>
            <a href="<?= h(url('docente/aluno.php?id=' . (int) $s['id'])) ?>">
                <?= avatar($s['foto'], 'avatar avatar-md', '') ?>
                <span class="st-name"><?= h($s['nome']) ?></span>
                <span class="st-class"><?= h($s['turma']) ?></span>
                <span class="st-bar" role="img" aria-label="<?= $s['rate'] === null ? th('no_data') : th('attendance_n', pct($s['rate'], 0)) ?>">
                    <span style="width: <?= h($s['rate'] ?? 0) ?>%"></span></span>
                <span class="st-pct"><?= $s['rate'] === null ? '-' : h(pct($s['rate'], 0)) ?></span>
                <?= icon('chevron', 26) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
<?php app_foot();
