<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_student.php';

$user = require_role('aluno');
$ctx  = student_ctx($user);
$subjects = student_subjects((int) $ctx['aluno_id'], $ctx['turma_id'] ? (int) $ctx['turma_id'] : null);

app_head($user, t('nav_subjects'), 'subjects', 'page-subjects');
?>
<h1><?= th('my_classes') ?></h1>

<?php if (!$subjects): ?>
    <section class="panel empty-state"><h2><?= th('no_class_title') ?></h2><p><?= th('no_class_text') ?></p></section>
<?php endif; ?>

<?php foreach ($subjects as $s):
    $max = max(5, (int) (ceil(max($s['presencas'], $s['faltas'], $s['justificadas'], $s['nao_just']) / 10) * 10));
    $bars = [
        ['attended', $s['presencas']], ['missed', $s['faltas']],
        ['justified', $s['justificadas']], ['not_justified', $s['nao_just']],
    ]; ?>
    <article class="subject-card" aria-labelledby="s<?= $s['id'] ?>">
        <section class="panel subject-chart">
            <h2 id="s<?= $s['id'] ?>" class="panel-title"><?= h($s['nome']) ?></h2>
            <ul class="hbars" style="--max: <?= $max ?>">
                <?php foreach ($bars as [$k, $v]): ?>
                    <li>
                        <span class="hb-label"><?= th($k) ?></span>
                        <span class="hb-track"><span class="hb-fill" style="width: <?= h(round($v / $max * 100, 1)) ?>%"></span></span>
                        <span class="hb-val"><?= (int) $v ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <section class="panel subject-details">
            <h3 class="panel-title"><?= th('class_details') ?></h3>
            <p><?= th('teacher') ?>: <?= h($s['docente']) ?></p>
            <p><?= th('classroom') ?>: <?= h(implode(', ', $s['salas'])) ?></p>
            <ul class="mini-schedule">
                <?php foreach ($s['horarios'] as $h): ?>
                    <li><?= h(weekday_name((int) $h['dia_semana'])) ?> - <?= h(time_short($h['hora_inicio'])) ?>-<?= h(time_short($h['hora_fim'])) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
        <section class="panel subject-history">
            <h3 class="panel-title"><?= th('absences_history') ?></h3>
            <?php if (!$s['historial']): ?>
                <p class="muted"><?= th('no_absences') ?></p>
            <?php else: ?>
                <ul class="history-list">
                    <?php foreach ($s['historial'] as $f): ?>
                        <li><time datetime="<?= h($f['data_falta']) ?>"><?= h(date_dmy($f['data_falta'])) ?></time> <?= status_badge(falta_status($f)) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </article>
<?php endforeach;
app_foot();
