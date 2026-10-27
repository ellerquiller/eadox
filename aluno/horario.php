<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_student.php';
require ROOT . '/includes/timetable.php';

$user = require_role('aluno');
$ctx  = student_ctx($user);
$tt   = class_timetable($ctx['turma_id'] ? (int) $ctx['turma_id'] : null);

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
        '<strong>' . h($b['disciplina']) . ' ' . h($b['sala']) . '</strong>'
        . '<span class="tt-sub">' . h($b['docente']) . '</span>',
        (int) date('N'));
endif;
app_foot();
