<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_teacher.php';
require ROOT . '/includes/panel_ui.php';

$user = require_role('docente');
$ctx  = teacher_ctx($user);
$classes = teacher_class_cards((int) $ctx['docente_id'], new DateTimeImmutable('now'));

app_head($user, t('nav_classes'), 'classes', 'page-classes');
?>
<h1><?= th('my_classes_title') ?></h1>
<?php if (!$classes): ?><p class="muted"><?= th('no_classes_teacher') ?></p><?php endif; ?>
<ul class="card-grid">
    <?php foreach ($classes as $c): ?>
        <li class="card class-card">
            <div class="cc-head">
                <span class="avatar-sq"><?= h($c['nome']) ?></span>
                <div><strong><?= h($c['nome']) ?></strong><small><?= h(implode(', ', $c['disciplinas'])) ?></small></div>
            </div>
            <div class="stat-pair">
                <div><small><?= th('students_label') ?></small><strong><?= (int) $c['alunos'] ?></strong></div>
                <div><small><?= th('avg_attendance') ?></small><strong class="st-text st-<?= att_state($c['rate']) ?>"><?= $c['rate'] === null ? '-' : h(pct($c['rate'], 0)) ?></strong></div>
            </div>
            <div class="mini-progress"><span><?= th('recorded_lessons') ?></span><b><?= $c['record_pct'] === null ? '-' : h(pct($c['record_pct'], 0)) ?></b></div>
            <?= ui_bar($c['record_pct']) ?>
            <div class="tags">
                <?php if ($c['risk']): ?><span class="tag st-risk"><?= th('at_risk_n', $c['risk']) ?></span><?php endif; ?>
                <?php if ($c['watch']): ?><span class="tag st-watch"><?= th('watch_n', $c['watch']) ?></span><?php endif; ?>
                <?php if (!$c['risk'] && !$c['watch']): ?><span class="tag st-excellent"><?= th('all_ok') ?></span><?php endif; ?>
            </div>
            <a class="card-link" href="<?= h(url('docente/relatorios.php?turma=' . $c['id'])) ?>"><?= th('see_details') ?> <?= icon('chevron', 14) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
<?php app_foot();
