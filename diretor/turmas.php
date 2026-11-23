<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_director.php';
require ROOT . '/includes/panel_ui.php';

$user    = require_role('diretor');
director_ctx($user);
$classes = director_classes();

app_head($user, t('nav_all_classes'), 'classes', 'page-classes');
?>
<h1><?= th('all_classes_title') ?></h1>
<?php if (!$classes): ?><p class="muted"><?= th('no_classes_school') ?></p><?php endif; ?>
<ul class="card-grid">
    <?php foreach ($classes as $c): ?>
        <li class="card class-card">
            <div class="cc-head">
                <span class="avatar-sq"><?= h($c['nome']) ?></span>
                <div><strong><?= h($c['nome']) ?></strong><small><?= h(($c['curso'] ?: '-') . ' · ' . $c['ano_letivo']) ?></small></div>
            </div>
            <div class="stat-pair">
                <div><small><?= th('students_label') ?></small><strong><?= (int) $c['alunos'] ?></strong></div>
                <div><small><?= th('avg_attendance') ?></small><strong class="st-text st-<?= att_state($c['rate']) ?>"><?= $c['rate'] === null ? '-' : h(pct($c['rate'], 0)) ?></strong></div>
            </div>
            <div class="mini-progress"><span><?= th('class_director') ?></span><b><?= h($c['diretor'] ?: '-') ?></b></div>
            <div class="tags">
                <?php if ($c['risk']): ?><span class="tag st-risk"><?= th('at_risk_n', $c['risk']) ?></span><?php endif; ?>
                <?php if ($c['watch']): ?><span class="tag st-watch"><?= th('watch_n', $c['watch']) ?></span><?php endif; ?>
                <?php if (!$c['risk'] && !$c['watch']): ?><span class="tag st-excellent"><?= th('all_ok') ?></span><?php endif; ?>
            </div>
            <a class="card-link" href="<?= h(url('diretor/turma.php?id=' . $c['id'])) ?>"><?= th('see_details') ?> <?= icon('chevron', 14) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
<?php app_foot();
