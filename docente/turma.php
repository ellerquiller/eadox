<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_director.php';
require_once ROOT . '/includes/panel_ui.php';

$user = require_staff();
if (!is_director($user)) {
    redirect('docente/turmas.php');
}
director_ctx($user);

$id    = (int) input('id', '0', 'get');
$turma = director_class($id);
if (!$turma) {
    flash('error', t('err_not_found'));
    redirect('docente/turmas.php');
}
$subjects = director_class_subjects($id);
$students = director_students($id);

$line = ($turma['curso'] ?: '-') . ' · ' . $turma['ano_letivo'] . ' · '
      . ($turma['diretor'] ? t('class_director_of', $turma['diretor']) : t('no_class_director')) . ' · '
      . t('n_students', $turma['alunos']);

app_head($user, t('nav_all_classes'), 'classes', 'page-class-detail');
?>
<p><a href="<?= h(url('docente/turmas.php')) ?>">&larr; <?= th('back') ?></a></p>
<h1><?= h($turma['nome']) ?></h1>
<p class="subtitle"><?= h($line) ?></p>

<section class="card report-head">
    <div>
        <strong><?= th('avg_attendance') ?></strong>
        <small><?= th('class_lessons_line', $turma['aulas'], $turma['faltas']) ?></small>
    </div>
    <button class="btn btn-round" type="button" onclick="window.print()"><?= th('report_print') ?></button>
    <?= ui_bar($turma['rate']) ?>
</section>

<section>
    <div class="sec-head block-gap"><h2><?= th('subjects_label') ?></h2></div>
    <?php if (!$subjects): ?><p class="muted"><?= th('no_subjects_class') ?></p><?php endif; ?>
    <ul class="lesson-rows">
        <?php foreach ($subjects as $s): ?>
            <li>
                <div>
                    <strong><?= h($s['nome']) ?></strong>
                    <span><?= h($s['docente']) ?> · <?= h($s['codigo']) ?> · <?= th('n_lessons', $s['aulas']) ?></span>
                </div>
                <div class="rc-side"><?= ui_pill($s['rate']) ?> <?= ui_state($s['rate']) ?></div>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<section>
    <div class="sec-head block-gap"><h2><?= th('students_label') ?></h2></div>
    <?php if (!$students): ?><p class="muted"><?= th('no_students') ?></p><?php endif; ?>
    <ul class="card report-list">
        <?php foreach ($students as $s): ?>
            <li><a href="<?= h(url('docente/aluno.php?id=' . (int) $s['id'])) ?>">
                <span class="avatar-sq sm"><?= h(initials($s['nome'])) ?></span>
                <span class="rc-main"><strong><?= h($s['nome']) ?></strong><small><?= h($s['numero_aluno']) ?></small></span>
                <?= ui_pill($s['rate']) ?>
                <?= ui_state($s['rate']) ?>
                <?= icon('chevron', 16) ?>
            </a></li>
        <?php endforeach; ?>
    </ul>
</section>
<?php app_foot();
