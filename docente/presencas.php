<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_teacher.php';

$user = require_role('docente');
$ctx  = teacher_ctx($user);
$did  = (int) $ctx['docente_id'];
$now  = new DateTimeImmutable('now');

$hid  = (int) input('h', '0', is_post() ? 'post' : 'get');
$date = input('d', '', is_post() ? 'post' : 'get');
$lesson = $hid ? lesson_for_teacher($did, $hid, $date, $now) : null;

/* ---- guardar ---- */
if (is_post()) {
    if (!csrf_ok()) {
        flash('error', t('err_session_expired'));
        redirect('docente/presencas.php');
    }
    if (!$lesson) {
        flash('error', t('err_lesson_invalid'));
        redirect('docente/presencas.php');
    }
    $status = [];
    foreach ((array) ($_POST['status'] ?? []) as $aid => $v) {
        if (is_string($v)) $status[(int) $aid] = $v;
    }
    save_attendance($did, $lesson, $status);
    flash('success', t('flash_attendance_saved'));
    redirect('docente/presencas.php' . (input('back') === 'history' ? '?v=history' : ''));
}

app_head($user, t('nav_attendance'), 'attendance', 'page-take-attendance');

/* ---- formulário de uma aula ---- */
if ($hid && !$lesson): ?>
    <h1><?= th('nav_attendance') ?></h1>
    <p class="flash flash-error" role="alert"><?= th('err_lesson_invalid') ?></p>
    <p><a class="btn" href="<?= h(url('docente/presencas.php')) ?>"><?= th('back') ?></a></p>
<?php elseif ($lesson):
    $roster = lesson_roster($lesson); ?>
    <h1><?= th('nav_attendance') ?></h1>
    <p class="subtitle"><?= h($lesson['disciplina']) ?> · <?= h($lesson['turma']) ?> · <?= h(date_long($lesson['data'])) ?>, <?= h(time_hm($lesson['hora_inicio'])) ?>-<?= h(time_hm($lesson['hora_fim'])) ?> · <?= h($lesson['sala']) ?></p>

    <form method="post" class="roster-form" action="<?= h(url('docente/presencas.php')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="h" value="<?= (int) $lesson['id'] ?>">
        <input type="hidden" name="d" value="<?= h($lesson['data']) ?>">
        <input type="hidden" name="back" value="<?= $lesson['registada'] ? 'history' : '' ?>">

        <div class="roster-tools">
            <button type="button" class="btn btn-ghost" data-all-present><?= th('mark_all_present') ?></button>
            <?= $lesson['registada'] ? '<span class="badge badge-approved">' . th('already_recorded') . '</span>' : '' ?>
        </div>

        <?php if (!$roster): ?>
            <p class="muted"><?= th('no_students_class') ?></p>
        <?php else: ?>
        <ul class="roster">
            <?php foreach ($roster as $r): ?>
                <li>
                    <?= avatar($r['foto'], 'avatar avatar-sm', '') ?>
                    <span class="r-name"><?= h($r['nome']) ?> <small><?= h($r['numero_aluno']) ?></small></span>
                    <fieldset class="seg">
                        <legend class="sr-only"><?= h($r['nome']) ?></legend>
                        <?php foreach (['present', 'late', 'absent'] as $opt): ?>
                            <label class="seg-<?= $opt ?>">
                                <input type="radio" name="status[<?= (int) $r['id'] ?>]" value="<?= $opt ?>"<?= $r['status'] === $opt ? ' checked' : '' ?>>
                                <span><?= th('status_' . $opt) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <div class="form-actions">
            <a class="btn btn-ghost" href="<?= h(url('docente/presencas.php')) ?>"><?= th('cancel') ?></a>
            <button class="btn" type="submit"><?= th('save_attendance') ?></button>
        </div>
    </form>
<?php else:
    /* ---- listas ---- */
    $view = input('v', 'pending', 'get') === 'history' ? 'history' : 'pending';
    $due = lessons_due($did, $now);
    $hist = lessons_recorded($did); ?>
    <h1><?= th('nav_attendance') ?></h1>
    <nav class="tabs" aria-label="<?= th('nav_attendance') ?>">
        <a href="?v=pending"<?= $view === 'pending' ? ' aria-current="page"' : '' ?>><?= th('to_record') ?> (<?= count($due) ?>)</a>
        <a href="?v=history"<?= $view === 'history' ? ' aria-current="page"' : '' ?>><?= th('previous_records') ?></a>
    </nav>

    <?php if ($view === 'pending'): ?>
        <?php if (!$due): ?><p class="muted"><?= th('all_recorded') ?></p><?php endif; ?>
        <ul class="lesson-rows">
            <?php foreach ($due as $l): ?>
                <li>
                    <div><strong><?= h($l['disciplina']) ?> · <?= h($l['turma']) ?></strong>
                        <span><?= h(date_long($l['data'])) ?>, <?= h(time_hm($l['hora_inicio'])) ?>-<?= h(time_hm($l['hora_fim'])) ?> · <?= h($l['sala']) ?></span></div>
                    <a class="btn btn-small" href="<?= h(url('docente/presencas.php?h=' . (int) $l['id'] . '&d=' . $l['data'])) ?>"><?= th('record') ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <?php if (!$hist): ?><p class="muted"><?= th('no_records') ?></p><?php endif; ?>
        <ul class="lesson-rows">
            <?php foreach ($hist as $l): ?>
                <li>
                    <div><strong><?= h($l['disciplina']) ?> · <?= h($l['turma']) ?></strong>
                        <span><?= h(date_long($l['data'])) ?>, <?= h(time_hm($l['hora_inicio'])) ?>-<?= h(time_hm($l['hora_fim'])) ?></span>
                        <span class="counts"><?= th('count_present', max(0, (int) $l['total'] - (int) $l['ausentes'])) ?> · <?= th('count_absent', (int) $l['ausentes']) ?> · <?= th('count_late', (int) $l['atrasos']) ?></span></div>
                    <a class="btn btn-small btn-ghost" href="<?= h(url('docente/presencas.php?h=' . (int) $l['horario_id'] . '&d=' . $l['data'])) ?>"><?= th('edit') ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php endif;
app_foot();
