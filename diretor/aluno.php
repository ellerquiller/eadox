<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_director.php';
require ROOT . '/includes/panel_ui.php';

$user = require_role('diretor');
director_ctx($user);

$id  = (int) input('id', '0', 'get');
$stu = director_student($id);
if (!$stu) {
    flash('error', t('err_not_found'));
    redirect('diretor/alunos.php');
}

$turmaId  = $stu['turma_id'];
$summary  = student_summary($id, $turmaId);
$subjects = student_subjects($id, $turmaId);

$line = ($stu['turma'] ?: t('no_class_title')) . ' · ' . $stu['numero_aluno'] . ' · ' . $stu['email'];

app_head($user, t('nav_students'), 'students', 'page-student-detail');
?>
<p><a href="<?= h(url('diretor/alunos.php')) ?>">&larr; <?= th('back') ?></a></p>
<div class="student-head">
    <?= avatar($stu['foto'], 'avatar avatar-lg', $stu['nome']) ?>
    <div>
        <h1><?= h($stu['nome']) ?></h1>
        <p class="subtitle"><?= h($line) ?></p>
    </div>
</div>

<section class="kpi-row" aria-label="<?= th('summary') ?>">
    <?= ui_kpi('nav-attendance', $summary['lessons'], t('kpi_lessons_recorded')) ?>
    <?= ui_kpi('check', $summary['attended'], t('attended')) ?>
    <?= ui_kpi('warn', $summary['absences'], t('kpi_absences'), $summary['late'] ? t('sub_late_n', $summary['late']) : '', $summary['absences'] ? 'amber' : 'green') ?>
    <?= ui_kpi('nav-reports', pct($summary['rate'], 0), t('kpi_attendance_rate')) ?>
</section>

<?php if (!$turmaId): ?><p class="muted"><?= th('no_class_text') ?></p><?php endif; ?>

<?php foreach ($subjects as $s): ?>
    <section class="card student-subject">
        <h2 class="card-title"><?= h($s['nome']) ?> <small class="muted"><?= h(pct($s['rate'])) ?></small></h2>
        <p class="school-line">
            <?= th('attended') ?>: <?= (int) $s['presencas'] ?> ·
            <?= th('missed') ?>: <?= (int) $s['faltas'] ?> ·
            <?= th('justified') ?>: <?= (int) $s['justificadas'] ?> ·
            <?= th('not_justified') ?>: <?= (int) $s['nao_just'] ?>
        </p>
        <?= ui_bar($s['rate']) ?>
        <?php if ($s['historial']): ?>
            <ul class="history-list">
                <?php foreach ($s['historial'] as $f): ?>
                    <li>
                        <time datetime="<?= h($f['data_falta']) ?>"><?= h(date_dmy($f['data_falta'])) ?></time>
                        <?= status_badge(falta_status($f)) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?><p class="muted"><?= th('no_absences') ?></p><?php endif; ?>
    </section>
<?php endforeach; ?>
<?php app_foot();
