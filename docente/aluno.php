<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_teacher.php';
require ROOT . '/includes/data_student.php';

$user = require_role('docente');
$ctx  = teacher_ctx($user);
$did  = (int) $ctx['docente_id'];

$id = (int) input('id', '0', 'get');
$stu = db_row(
    'SELECT a.id, a.numero_aluno, a.turma_id, u.nome, u.email, u.foto, t.nome AS turma
       FROM alunos a JOIN utilizadores u ON u.id = a.utilizador_id JOIN turmas t ON t.id = a.turma_id
      WHERE a.id = ? AND a.turma_id IN (SELECT turma_id FROM disciplinas WHERE docente_id = ?)', [$id, $did]);
if (!$stu) {
    http_response_code(404);
    flash('error', t('err_not_found'));
    redirect('docente/alunos.php');
}

// só as disciplinas deste docente
$subjects = array_values(array_filter(
    student_subjects((int) $stu['id'], (int) $stu['turma_id']),
    fn ($s) => (int) db_val('SELECT docente_id FROM disciplinas WHERE id = ?', [$s['id']]) === $did));

app_head($user, t('nav_students'), 'students', 'page-student-detail');
?>
<p><a href="<?= h(url('docente/alunos.php')) ?>">&larr; <?= th('back') ?></a></p>
<div class="student-head">
    <?= avatar($stu['foto'], 'avatar avatar-lg', $stu['nome']) ?>
    <div><h1><?= h($stu['nome']) ?></h1>
        <p class="subtitle"><?= h($stu['turma']) ?> · <?= h($stu['numero_aluno']) ?> · <?= h($stu['email']) ?></p></div>
</div>

<?php foreach ($subjects as $s): ?>
    <section class="panel student-subject">
        <h2 class="panel-title"><?= h($s['nome']) ?> <small><?= h(pct($s['rate'])) ?></small></h2>
        <p><?= th('attended') ?>: <?= $s['presencas'] ?> · <?= th('missed') ?>: <?= $s['faltas'] ?> · <?= th('justified') ?>: <?= $s['justificadas'] ?> · <?= th('not_justified') ?>: <?= $s['nao_just'] ?></p>
        <?php if ($s['historial']): ?>
            <ul class="history-list">
                <?php foreach ($s['historial'] as $f): ?>
                    <li><time datetime="<?= h($f['data_falta']) ?>"><?= h(date_dmy($f['data_falta'])) ?></time> <?= status_badge(falta_status($f)) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?><p class="muted"><?= th('no_absences') ?></p><?php endif; ?>
    </section>
<?php endforeach;
app_foot();
