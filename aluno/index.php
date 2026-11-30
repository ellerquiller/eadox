<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_student.php';
require_once ROOT . '/includes/data_teacher.php';
require_once ROOT . '/includes/panel_ui.php';

$user = require_role('aluno');
$ctx  = student_ctx($user);
$now  = new DateTimeImmutable('now');

$sum      = student_summary((int) $ctx['aluno_id'], $ctx['turma_id'] ? (int) $ctx['turma_id'] : null);
$subjects = student_subjects((int) $ctx['aluno_id'], $ctx['turma_id'] ? (int) $ctx['turma_id'] : null);
$today    = upcoming_classes($ctx['turma_id'] ? (int) $ctx['turma_id'] : null, $now);
$next     = $today ? null : next_class($ctx['turma_id'] ? (int) $ctx['turma_id'] : null, $now);

$activity = student_activity((int) $ctx['aluno_id'], 5);

app_head($user, t('nav_home'), 'home', 'page-student-home');
?>
<h1><?= th('greet', explode(' ', $user['nome'])[0]) ?></h1>
<p class="subtitle"><?= h(date_long($now)) ?><?= $ctx['turma'] ? ' · ' . h($ctx['turma']) : '' ?></p>

<?php if (!$ctx['turma_id']): ?>
    <section class="card empty-state">
        <h2><?= th('no_class_title') ?></h2>
        <p><?= th('no_class_text') ?></p>
    </section>
<?php else: ?>

<section class="kpi-row" aria-label="<?= th('summary') ?>">
    <?= ui_kpi('nav-attendance', pct($sum['rate'], 0), t('kpi_attendance_rate'), t('sub_taught_n', $sum['lessons']), $sum['lessons'] ? (att_state($sum['rate']) === 'risk' ? 'red' : 'green') : 'blue', 'aluno/presencas.php') ?>
    <?= ui_kpi('warn', $sum['absences'], t('kpi_absences'), t('sub_late_n', $sum['late']), $sum['absences'] ? 'amber' : 'green', 'aluno/presencas.php') ?>
    <?= ui_kpi('nav-justifications', $sum['unjustified'], t('kpi_to_justify'), $sum['unjustified'] ? t('cta_student_btn') : t('sub_all_good'), $sum['unjustified'] ? 'red' : 'green', 'aluno/justificacoes.php') ?>
    <?= ui_kpi('clock', $sum['pending'], t('kpi_awaiting'), t('sub_approved_n', $sum['justified']), 'navy', 'aluno/justificacoes.php') ?>
</section>

<div class="two-col">
    <section>
        <div class="sec-head"><h2><?= th('my_subjects_h') ?></h2><a href="<?= h(url('aluno/disciplinas.php')) ?>"><?= th('see_all') ?> ›</a></div>
        <ul class="row-cards">
            <?php foreach ($subjects as $sb): $r = $sb['aulas'] ? $sb['rate'] : null; ?>
                <li><a class="card row-card" href="<?= h(url('aluno/disciplinas.php')) ?>">
                    <span class="avatar-sq"><?= h(mb_strtoupper(mb_substr($sb['nome'], 0, 2))) ?></span>
                    <span class="rc-main">
                        <strong><?= h($sb['nome']) ?></strong>
                        <small><?= h($sb['docente']) ?> · <?= th('attendance_n', pct($sb['rate'], 0)) ?></small>
                        <?= ui_bar($r) ?>
                    </span>
                    <span class="rc-side">
                        <?php if ($sb['nao_just']): ?><span class="tag st-risk"><?= th('kpi_to_justify') ?>: <?= (int) $sb['nao_just'] ?></span><?php endif; ?>
                        <?= ui_pill($r) ?>
                    </span>
                </a></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <aside>
        <section class="card">
            <h2 class="card-title"><?= th('upcoming_classes') ?> · <?= h(date_dmy($now)) ?></h2>
            <?php if ($today): ?>
                <ul class="lesson-list">
                    <?php foreach ($today as $h): ?>
                        <li><?= h(time_hm($h['hora_inicio'])) ?>-<?= h(time_hm($h['hora_fim'])) ?> · <?= h($h['disciplina']) ?>, <?= h($h['sala']) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php elseif ($next): ?>
                <p class="muted"><?= th('no_more_today') ?></p>
                <p><?= th('next_class_is', weekday_name((int) $next['dia_semana']), time_hm($next['hora_inicio']), $next['disciplina'], $next['sala']) ?></p>
            <?php else: ?>
                <p class="muted"><?= th('no_classes') ?></p>
            <?php endif; ?>
        </section>
        <section class="card">
            <h2 class="card-title"><?= th('recent_activity') ?></h2>
            <?= ui_activity($activity) ?>
        </section>
        <?= ui_cta((int) $sum['unjustified'], 'student', 'aluno/justificacoes.php') ?>
    </aside>
</div>

<?php endif; ?>
<?php app_foot(); ?>
