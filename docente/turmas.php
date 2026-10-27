<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_teacher.php';

$user = require_role('docente');
$ctx  = teacher_ctx($user);
$classes = teacher_classes((int) $ctx['docente_id']);

app_head($user, t('nav_classes'), 'classes', 'page-classes');
?>
<h1><?= th('my_classes_title') ?></h1>
<?php if (!$classes): ?><p class="muted"><?= th('no_classes_teacher') ?></p><?php endif; ?>
<ul class="class-list">
    <?php foreach ($classes as $c): ?>
        <li>
            <a href="<?= h(url('docente/alunos.php?turma=' . $c['id'])) ?>">
                <span class="class-name"><?= h($c['nome']) ?></span>
                <span class="class-meta"><?= h(implode(', ', $c['disciplinas'])) ?> · <?= th('n_students', $c['alunos']) ?>
                    <?php if ($c['rate'] !== null): ?> · <?= th('attendance_n', pct($c['rate'])) ?><?php endif; ?></span>
                <?= icon('chevron', 28) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
<?php app_foot();
