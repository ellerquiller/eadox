<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_teacher.php';
require ROOT . '/includes/timetable.php';

$user = require_role('docente');
$ctx  = teacher_ctx($user);
$did  = (int) $ctx['docente_id'];
$now  = new DateTimeImmutable('now');
$counts = teacher_counts($did, $now);
$due = array_slice(lessons_due($did, $now), 0, 4);

app_head($user, t('nav_home'), 'home', 'page-teacher-home');
?>
<h1><?= th('welcome_back_name', $user['nome']) ?></h1>
<p class="subtitle"><?= th('teacher_of', $ctx['especialidade'] ?? '') ?></p>

<div class="teacher-grid">
    <section class="kpi-stack" aria-label="<?= th('summary') ?>">
        <div class="kpi"><h2><?= th('my_classes_short') ?></h2><p><?= $counts['classes'] ?></p></div>
        <div class="kpi"><h2><?= th('my_students') ?></h2><p><?= $counts['students'] ?></p></div>
        <div class="kpi"><h2><?= th('attendance_to_record') ?></h2><p><?= $counts['to_record'] ?></p></div>
        <div class="kpi"><h2><?= th('pending_requests') ?></h2><p><?= $counts['pending'] ?></p></div>
    </section>

    <section class="teacher-tt">
        <?= render_timetable(teacher_timetable($did), fn ($b) =>
            '<strong>' . h($b['disciplina']) . ' ' . h($b['sala']) . '</strong><span class="tt-sub">' . h($b['turma']) . '</span>',
            (int) $now->format('N')) ?>
    </section>

    <aside class="teacher-actions">
        <section class="panel">
            <h2 class="panel-title"><?= th('what_to_do') ?></h2>
            <a class="btn btn-block" href="<?= h(url('docente/presencas.php')) ?>"><?= th('take_attendance') ?></a>
            <a class="btn btn-block" href="<?= h(url('docente/presencas.php?v=history')) ?>"><?= th('view_previous') ?></a>
        </section>
        <section class="panel">
            <h2 class="panel-title"><?= th('quick_action') ?></h2>
            <?php if (!$due): ?>
                <p class="muted"><?= th('all_recorded') ?></p>
            <?php else: ?>
                <ul class="quick-list">
                    <?php foreach ($due as $l): ?>
                        <li><a href="<?= h(url('docente/presencas.php?h=' . (int) $l['id'] . '&d=' . $l['data'])) ?>">
                            <strong><?= h($l['disciplina']) ?> <?= h($l['turma']) ?></strong>
                            <span><?= h(date_dm($l['data'])) ?> <?= h(time_hm($l['hora_inicio'])) ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </aside>
</div>
<?php app_foot();
