<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_director.php';
require_once ROOT . '/includes/data_teacher.php';
require_once ROOT . '/includes/timetable.php';

$user = require_role('diretor');
director_ctx($user);

$classes  = director_classes();
$teachers = director_teachers();

$view    = input('view', 'students', 'get');
$turma   = (int) input('turma', '0', 'get');
$docente = (int) input('docente', '0', 'get');

$tt = [];
$cell = null;
if ($view === 'teachers' && $docente > 0) {
    $tt = teacher_timetable($docente);
    $cell = fn ($b) =>
        '<strong>' . h($b['disciplina']) . '</strong>'
        . '<span class="tt-sub">' . h($b['turma']) . ' · ' . h($b['sala']) . '</span>';
} elseif ($turma > 0) {
    $tt = class_timetable($turma);
    $cell = fn ($b) =>
        '<strong>' . h($b['disciplina']) . ' ' . h($b['sala']) . '</strong>'
        . '<span class="tt-sub">' . h($b['docente']) . '</span>';
}

app_head($user, t('nav_all_schedules'), 'schedule', 'page-timetable');
?>
<h1><?= th('nav_all_schedules') ?></h1>

<section class="card block-gap">
    <form method="get" class="inline-form">
        <input type="hidden" name="view" value="students">
        <label for="turma"><?= th('class') ?>:</label>
        <select id="turma" name="turma">
            <option value=""><?= th('no_class_option') ?></option>
            <?php foreach ($classes as $c): ?>
                <option value="<?= (int) $c['id'] ?>"<?= $c['id'] === $turma && $view !== 'teachers' ? ' selected' : '' ?>>
                    <?= h($c['nome'] . ($c['curso'] ? ' · ' . $c['curso'] : '')) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-small" type="submit"><?= th('apply') ?></button>
    </form>
</section>

<section class="card block-gap">
    <form method="get" class="inline-form">
        <input type="hidden" name="view" value="teachers">
        <label for="docente"><?= th('teacher') ?>:</label>
        <select id="docente" name="docente">
            <option value=""><?= th('all_teachers_title') ?></option>
            <?php foreach ($teachers as $t): ?>
                <option value="<?= (int) $t['id'] ?>"<?= $t['id'] === $docente && $view === 'teachers' ? ' selected' : '' ?>>
                    <?= h($t['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-small" type="submit"><?= th('apply') ?></button>
    </form>
</section>

<?php if ($tt && $cell): ?>
    <?php echo render_timetable($tt, $cell, (int) date('N')); ?>
<?php else: ?>
    <section class="panel empty-state">
        <h2><?= th('no_schedule_title') ?></h2>
        <p><?= th('no_class_text') ?></p>
    </section>
<?php endif; ?>

<?php app_foot(); ?>