<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_student.php';

$user = require_role('aluno');
$ctx  = student_ctx($user);
$now  = new DateTimeImmutable('now');

$sum      = student_summary((int) $ctx['aluno_id'], $ctx['turma_id'] ? (int) $ctx['turma_id'] : null);
$subjects = student_subjects((int) $ctx['aluno_id'], $ctx['turma_id'] ? (int) $ctx['turma_id'] : null);
$today    = upcoming_classes($ctx['turma_id'] ? (int) $ctx['turma_id'] : null, $now);
$next     = $today ? null : next_class($ctx['turma_id'] ? (int) $ctx['turma_id'] : null, $now);

// donut: circunferência de um círculo com r = 40
$C = 2 * M_PI * 38;

app_head($user, t('nav_home'), 'home', 'page-student-home');
?>
<h1><?= th('welcome_back_name', $user['nome']) ?></h1>

<?php if (!$ctx['turma_id']): ?>
    <section class="panel empty-state">
        <h2><?= th('no_class_title') ?></h2>
        <p><?= th('no_class_text') ?></p>
    </section>
<?php else: ?>

<section class="kpis" aria-label="<?= th('summary') ?>">
    <div class="kpi"><h2><?= th('kpi_attendance_rate') ?></h2><p><?= h(pct($sum['rate'])) ?></p></div>
    <div class="kpi"><h2><?= th('kpi_total_absences') ?></h2><p><?= (int) $sum['absences'] ?></p></div>
    <div class="kpi"><h2><?= th('kpi_pending_justifications') ?></h2><p><?= (int) $sum['pending'] ?></p></div>
    <div class="kpi"><h2><?= th('kpi_unjustified') ?></h2><p><?= (int) $sum['unjustified'] ?></p></div>
</section>

<div class="home-grid">
    <section class="panel overall" aria-labelledby="overall-title">
        <h2 id="overall-title" class="panel-title"><?= th('overall_attendance') ?></h2>

        <div class="overall-body">
            <figure class="donut" role="img"
                    aria-label="<?= th('donut_alt', $sum['attended'], $sum['lessons'], pct($sum['rate'])) ?>">
                <svg viewBox="0 0 100 100" aria-hidden="true">
                    <circle cx="50" cy="50" r="38" class="donut-missed"/>
                    <circle cx="50" cy="50" r="38" class="donut-attended"
                            stroke-dasharray="<?= h(round($C * $sum['rate'] / 100, 2)) ?> <?= h(round($C, 2)) ?>"
                            transform="rotate(-90 50 50)"/>
                </svg>
                <figcaption><?= (int) $sum['attended'] ?>/<?= (int) $sum['lessons'] ?></figcaption>
                <span class="donut-label donut-label-missed"><?= th('missed') ?><br><?= h(pct($sum['missed_rate'])) ?></span>
                <span class="donut-label donut-label-attended"><?= th('attended') ?><br><?= h(pct($sum['rate'])) ?></span>
            </figure>

            <ul class="subject-bars">
                <?php foreach ($subjects as $s): ?>
                    <li>
                        <span class="sb-name"><?= h($s['nome']) ?></span>
                        <span class="sb-track" role="img"
                              aria-label="<?= th('subject_bar_alt', $s['nome'], pct($s['rate'])) ?>">
                            <span class="sb-fill" style="width: <?= h($s['rate']) ?>%"></span>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <section class="panel upcoming" aria-labelledby="upcoming-title">
        <h2 id="upcoming-title" class="panel-title">
            <?= th('upcoming_classes') ?> <time datetime="<?= h($now->format('Y-m-d')) ?>"><?= h(date_dmy($now)) ?></time>
        </h2>
        <?php if ($today): ?>
            <ul class="lesson-list">
                <?php foreach ($today as $h): ?>
                    <li>
                        <?= h(time_hm($h['hora_inicio'])) ?>-<?= h(time_hm($h['hora_fim'])) ?>
                        <?= h($h['disciplina']) ?>, <?= h($h['sala']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php elseif ($next): ?>
            <p class="muted"><?= th('no_more_today') ?></p>
            <p><?= th('next_class_is', weekday_name((int) $next['dia_semana']), time_hm($next['hora_inicio']), $next['disciplina'], $next['sala']) ?></p>
        <?php else: ?>
            <p class="muted"><?= th('no_classes') ?></p>
        <?php endif; ?>
    </section>
</div>

<?php endif; ?>
<?php app_foot(); ?>
