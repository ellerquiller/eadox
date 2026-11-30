<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_teacher.php';
require_once ROOT . '/includes/data_director.php';
require_once ROOT . '/includes/panel_ui.php';

$user       = require_staff();
$isDirector = is_director($user);

if ($isDirector) {
    director_ctx($user);
    $classes = director_classes();
} else {
    $ctx     = teacher_ctx($user);
    $classes = teacher_class_cards((int) $ctx['docente_id'], new DateTimeImmutable('now'));
}

app_head($user, $isDirector ? t('nav_all_classes') : t('nav_classes'), 'classes', 'page-classes');
?>
<h1><?= th($isDirector ? 'all_classes_title' : 'my_classes_title') ?></h1>
<?php if (!$classes): ?><p class="muted"><?= th($isDirector ? 'no_classes_school' : 'no_classes_teacher') ?></p><?php endif; ?>
<ul class="card-grid">
    <?php foreach ($classes as $c): ?>
        <li class="card class-card">
            <div class="cc-head">
                <span class="avatar-sq"><?= h($c['nome']) ?></span>
                <div>
                    <strong><?= h($c['nome']) ?></strong>
                    <small><?= h($isDirector
                        ? ($c['curso'] ?: '-') . ' · ' . $c['ano_letivo']
                        : implode(', ', $c['disciplinas'])) ?></small>
                </div>
            </div>
            <div class="stat-pair">
                <div><small><?= th('students_label') ?></small><strong><?= (int) $c['alunos'] ?></strong></div>
                <div><small><?= th('avg_attendance') ?></small><strong class="st-text st-<?= att_state($c['rate']) ?>"><?= $c['rate'] === null ? '-' : h(pct($c['rate'], 0)) ?></strong></div>
            </div>
            <?php if ($isDirector): ?>
                <div class="mini-progress"><span><?= th('class_director') ?></span><b><?= h($c['diretor'] ?: '-') ?></b></div>
            <?php else: ?>
                <div class="mini-progress"><span><?= th('recorded_lessons') ?></span><b><?= $c['record_pct'] === null ? '-' : h(pct($c['record_pct'], 0)) ?></b></div>
                <?= ui_bar($c['record_pct']) ?>
            <?php endif; ?>
            <div class="tags">
                <?php if ($c['risk']): ?><span class="tag st-risk"><?= th('at_risk_n', $c['risk']) ?></span><?php endif; ?>
                <?php if ($c['watch']): ?><span class="tag st-watch"><?= th('watch_n', $c['watch']) ?></span><?php endif; ?>
                <?php if (!$c['risk'] && !$c['watch']): ?><span class="tag st-excellent"><?= th('all_ok') ?></span><?php endif; ?>
            </div>
            <a class="card-link" href="<?= h(url(($isDirector ? 'docente/turma.php?id=' : 'docente/relatorios.php?turma=') . $c['id'])) ?>"><?= th('see_details') ?> <?= icon('chevron', 14) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
<?php app_foot();
