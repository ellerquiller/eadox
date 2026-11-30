<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_teacher.php';
require_once ROOT . '/includes/panel_ui.php';

$user = require_staff();
$ctx  = teacher_ctx($user);
$did  = (int) $ctx['docente_id'];
$classes = teacher_classes($did);

$turma = (int) input('turma', '0', 'get');
if (!in_array($turma, array_column($classes, 'id'), true)) $turma = $classes ? $classes[0]['id'] : 0;
$filter = input('f', 'all', 'get');
if (!in_array($filter, ['all', 'risk', 'watch', 'good'], true)) $filter = 'all';

$current = null;
foreach ($classes as $c) if ($c['id'] === $turma) $current = $c;
$students = $turma ? teacher_students($did, 'recommended', $turma) : [];
$shown = array_values(array_filter($students, function ($s) use ($filter) {
    $st = att_state($s['rate']);
    return match ($filter) {
        'risk' => $st === 'risk', 'watch' => $st === 'watch',
        'good' => in_array($st, ['good', 'excellent'], true), default => true };
}));

app_head($user, t('nav_reports'), 'reports', 'page-reports');
?>
<h1><?= th('report_title') ?></h1>

<nav class="chips" aria-label="<?= th('nav_classes') ?>">
    <?php foreach ($classes as $c): ?>
        <a class="chip<?= $c['id'] === $turma ? ' is-on' : '' ?>" href="<?= h(url('docente/relatorios.php?turma=' . $c['id'] . '&f=' . $filter)) ?>"><?= h($c['nome']) ?></a>
    <?php endforeach; ?>
    <span class="chip-sep"></span>
    <?php foreach (['all', 'risk', 'watch', 'good'] as $f): ?>
        <a class="chip<?= $f === $filter ? ' is-on' : '' ?>" href="<?= h(url('docente/relatorios.php?turma=' . $turma . '&f=' . $f)) ?>"><?= th('report_filter_' . $f) ?></a>
    <?php endforeach; ?>
</nav>

<?php if (!$current): ?><p class="muted"><?= th('no_classes_teacher') ?></p><?php else: ?>
<section class="card report-head">
    <div>
        <strong><?= h($current['nome']) ?></strong>
        <small><?= th('report_class_line', implode(', ', $current['disciplinas']), $current['alunos'], $current['rate'] === null ? '-' : pct($current['rate'], 0)) ?></small>
    </div>
    <button class="btn btn-round" type="button" onclick="window.print()"><?= th('report_print') ?></button>
    <?= ui_bar($current['rate']) ?>
</section>

<?php if (!$shown): ?><p class="muted"><?= th('no_students') ?></p><?php endif; ?>
<ul class="card report-list">
    <?php foreach ($shown as $s): ?>
        <li><a href="<?= h(url('docente/aluno.php?id=' . (int) $s['id'])) ?>">
            <span class="avatar-sq sm"><?= h(initials($s['nome'])) ?></span>
            <span class="rc-main"><strong><?= h($s['nome']) ?></strong><small><?= th('cm_' . att_state($s['rate'])) ?></small></span>
            <?= ui_pill($s['rate']) ?>
            <?= ui_state($s['rate']) ?>
            <?= icon('chevron', 16) ?>
        </a></li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>
<?php app_foot();
