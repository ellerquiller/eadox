<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_teacher.php';
require_once ROOT . '/includes/timetable.php';

$user = require_staff();
$ctx  = teacher_ctx($user);
$tt   = teacher_timetable((int) $ctx['docente_id']);

app_head($user, t('nav_schedule'), 'schedule', 'page-timetable');
?>
<h1 class="sr-only"><?= th('nav_schedule') ?></h1>
<?php if (!$tt): ?>
    <section class="panel empty-state">
        <h2><?= th('no_schedule_title') ?></h2>
        <p><?= th('no_class_text') ?></p>
    </section>
<?php else:
    echo render_timetable($tt, fn ($b) =>
        '<strong>' . h($b['disciplina']) . '</strong>'
        . '<span class="tt-sub">' . h($b['turma']) . ' · ' . h($b['sala']) . '</span>',
        (int) date('N'));
endif;
app_foot();
