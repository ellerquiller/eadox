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
$report   = $turma ? teacher_class_report($did, $turma) : null;
$students = $report['students'] ?? [];
$shown = array_values(array_filter($students, function ($s) use ($filter) {
    $st = att_state($s['rate']);
    return match ($filter) {
        'risk' => $st === 'risk', 'watch' => $st === 'watch',
        'good' => in_array($st, ['good', 'excellent'], true), default => true };
}));

$tone = match (att_state($report['rate'] ?? null)) {
    'excellent', 'good' => 'green',
    'watch'             => 'amber',
    'risk'              => 'red',
    default             => 'blue',
};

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

<?php if (!$current || !$report): ?><p class="muted"><?= th('no_classes_teacher') ?></p><?php else: ?>

<section class="card report-head">
    <div>
        <strong><?= h($current['nome']) ?></strong>
        <small><?= th('report_class_line', implode(', ', $current['disciplinas']), $report['total'], $report['rate'] === null ? '-' : pct($report['rate'], 0)) ?></small>
    </div>
    <button class="btn btn-round" type="button" onclick="window.print()"><?= th('report_print') ?></button>
    <?= ui_bar($report['rate']) ?>
</section>

<section class="kpi-row report-kpis" aria-label="<?= th('summary') ?>">
    <?= ui_kpi('nav-attendance', $report['rate'] === null ? '-' : pct($report['rate'], 0), t('kpi_attendance_rate'), t('report_lessons_n', $report['lessons']), $tone) ?>
    <?= ui_kpi('warn', $report['absences'], t('report_absences'), t('report_absences_sub'), 'amber') ?>
    <?= ui_kpi('check', $report['justified'], t('report_justified'), t('report_justified_sub'), 'green') ?>
    <?= ui_kpi('clock', $report['just']['pendente'], t('report_pending'), t('report_pending_sub'), 'blue', 'docente/pedidos.php?f=pending') ?>
</section>

<div class="report-grid">
    <section class="card">
        <div class="sec-head"><h2><?= th('report_subjects') ?></h2></div>
        <?php if (!$report['subjects']): ?><p class="muted"><?= th('report_no_subjects') ?></p><?php else: ?>
            <div class="table-scroll">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th><?= th('nav_subjects') ?></th>
                            <th class="num"><?= th('report_lessons') ?></th>
                            <th class="num"><?= th('report_absences') ?></th>
                            <th><?= th('report_rate') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($report['subjects'] as $s): ?>
                            <tr>
                                <td><strong><?= h($s['nome']) ?></strong></td>
                                <td class="num"><?= (int) $s['aulas'] ?></td>
                                <td class="num"><?= (int) $s['faltas'] ?></td>
                                <td class="rate-cell"><?= ui_bar($s['rate']) ?><span><?= $s['rate'] === null ? '-' : h(pct($s['rate'], 0)) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <aside>
        <section class="card">
            <h2 class="card-title"><?= th('report_justifications') ?></h2>
            <dl class="stat-list">
                <div><dt><?= th('report_approved') ?></dt><dd><?= (int) $report['just']['aprovada'] ?></dd></div>
                <div><dt><?= th('report_pending') ?></dt><dd><?= (int) $report['just']['pendente'] ?></dd></div>
                <div><dt><?= th('report_rejected') ?></dt><dd><?= (int) $report['just']['rejeitada'] ?></dd></div>
            </dl>
            <a class="btn btn-small block-gap-sm" href="<?= h(url('docente/pedidos.php?f=pending')) ?>"><?= th('report_see_requests') ?></a>
        </section>

        <section class="card">
            <h2 class="card-title"><?= th('report_attention') ?></h2>
            <div class="stat-pair">
                <div><small><?= th('report_filter_risk') ?></small><strong><?= (int) $report['risk'] ?></strong></div>
                <div><small><?= th('report_filter_watch') ?></small><strong><?= (int) $report['watch'] ?></strong></div>
            </div>
        </section>
    </aside>
</div>

<section class="card report-students">
    <div class="sec-head">
        <h2><?= th('report_student_detail') ?></h2>
        <span class="muted"><?= th('report_shown', count($shown), $report['total']) ?></span>
    </div>

    <?php if (!$shown): ?><p class="muted"><?= th('no_students') ?></p><?php else: ?>
        <div class="table-scroll">
            <table class="report-table">
                <thead>
                    <tr>
                        <th><?= th('report_student') ?></th>
                        <th class="num"><?= th('report_absences') ?></th>
                        <th class="num"><?= th('report_justified') ?></th>
                        <th class="num"><?= th('report_pending') ?></th>
                        <th><?= th('report_rate') ?></th>
                        <th><?= th('report_status') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($shown as $s): ?>
                        <tr>
                            <td><a href="<?= h(url('docente/aluno.php?id=' . (int) $s['id'])) ?>"><?= h($s['nome']) ?></a></td>
                            <td class="num"><?= (int) $s['faltas'] ?></td>
                            <td class="num"><?= (int) $s['justificadas'] ?></td>
                            <td class="num"><?= (int) $s['pendentes'] ?></td>
                            <td class="rate-cell"><?= ui_bar($s['rate']) ?><span><?= $s['rate'] === null ? '-' : h(pct($s['rate'], 0)) ?></span></td>
                            <td><?= ui_state($s['rate']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php endif; ?>
<?php app_foot();
