<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_teacher.php';
require_once ROOT . '/includes/data_director.php';

$user       = require_staff();
$isDirector = is_director($user);
$ctx        = teacher_ctx($user);          // a direção também tem linha de docente
$did        = (int) $ctx['docente_id'];

// Aviso de faltas (só a direção) e aprovação/recusa de novos alunos
if (is_post()) {
    if (!csrf_ok()) {
        flash('error', t('err_session_expired'));
    } else {
        $action = input('action', 'decision');
        if ($action === 'notify') {
            $alunoId = (int) input('id');
            $nome    = (string) db_val('SELECT u.nome FROM alunos a JOIN utilizadores u ON u.id = a.utilizador_id WHERE a.id = ?', [$alunoId], '');
            if (!$isDirector) {
                flash('error', t('err_not_found'));
            } else {
                $err = notify_student_absences($alunoId);
                $err ? flash('error', t($err)) : flash('success', t('notify_sent', $nome));
            }
        } else {
            $decision = input('decision');
            if (in_array($decision, ['accept', 'reject'], true)
                && decide_registration($did, (int) input('id'), $decision === 'accept')) {
                flash('success', t($decision === 'accept' ? 'flash_registration_accepted' : 'flash_registration_rejected'));
            } else {
                flash('error', t('err_registration_invalid'));
            }
        }
    }
    $back = 'docente/alunos.php';
    $keep = [];
    if ((int) input('turma', '', 'post')) $keep['turma'] = (int) input('turma', '', 'post');
    if (in_array(input('sort', '', 'post'), ['recommended', 'best', 'name', 'class'], true)) {
        $keep['sort'] = input('sort', '', 'post');
    }
    redirect($back . ($keep ? '?' . http_build_query($keep) : ''));
}

$sort = input('sort', 'recommended', 'get');
if (!in_array($sort, ['recommended', 'best', 'name', 'class'], true)) $sort = 'recommended';
$turma    = (int) input('turma', '0', 'get') ?: null;
$students = $isDirector ? director_students($turma, $sort) : teacher_students($did, $sort, $turma);
$classes  = $isDirector ? director_classes() : teacher_classes($did);
$regs     = teacher_registration_requests($did);

app_head($user, t('nav_students'), 'students', 'page-students');
?>
<h1><?= th($isDirector ? 'all_students_title' : 'my_students') ?></h1>

<?php if ($regs): ?>
<section class="card block-gap" aria-labelledby="reg-title">
    <div class="sec-head">
        <h2 id="reg-title"><?= th('reg_requests_title') ?> (<?= count($regs) ?>)</h2>
    </div>
    <p class="muted"><?= th('reg_requests_sub') ?></p>
    <ul class="row-cards block-gap-sm">
        <?php foreach ($regs as $r): ?>
            <li class="row-card">
                <span class="user-chip" aria-hidden="true"><?= h(initials($r['nome'])) ?></span>
                <span class="rc-main">
                    <strong><?= h($r['nome']) ?></strong>
                    <small><?= h($r['email']) ?> · <?= h($r['turma']) ?> · <?= h(date_dmy($r['created_at'])) ?></small>
                </span>
                <form method="post" class="inline-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <button class="btn btn-small" name="decision" value="accept"><?= th('accept') ?></button>
                    <button class="btn btn-small btn-alt" name="decision" value="reject"><?= th('reject') ?></button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>

<nav class="chips" aria-label="<?= th('class') ?>">
    <a class="chip<?= $turma === null ? ' is-on' : '' ?>" href="<?= h(url('docente/alunos.php')) ?>"><?= th('filter_all') ?></a>
    <?php foreach ($classes as $c): ?>
        <a class="chip<?= $c['id'] === $turma ? ' is-on' : '' ?>" href="<?= h(url('docente/alunos.php?turma=' . $c['id'])) ?>"><?= h($c['nome']) ?></a>
    <?php endforeach; ?>
</nav>

<form class="sort-bar" method="get">
    <?php if ($turma): ?><input type="hidden" name="turma" value="<?= (int) $turma ?>"><?php endif; ?>
    <label for="sort"><?= th('sort_by') ?>:</label>
    <select id="sort" name="sort" data-autosubmit>
        <?php foreach (['recommended', 'best', 'name', 'class'] as $o): ?>
            <option value="<?= $o ?>"<?= $sort === $o ? ' selected' : '' ?>><?= th('sort_' . $o) ?></option>
        <?php endforeach; ?>
    </select>
    <?= icon('filter', 20) ?>
    <noscript><button class="btn btn-small" type="submit"><?= th('apply') ?></button></noscript>
</form>

<?php if (!$students): ?><p class="muted"><?= th('no_students') ?></p><?php endif; ?>
<ul class="student-list">
    <?php foreach ($students as $s): ?>
        <li<?= $isDirector ? ' class="student-row"' : '' ?>>
            <a href="<?= h(url('docente/aluno.php?id=' . (int) $s['id'])) ?>">
                <?= avatar($s['foto'], 'avatar avatar-md', '') ?>
                <span class="st-name"><?= h($s['nome']) ?></span>
                <span class="st-class"><?= h($s['turma'] ?? '-') ?></span>
                <span class="st-bar" role="img" aria-label="<?= $s['rate'] === null ? th('no_data') : th('attendance_n', pct($s['rate'], 0)) ?>">
                    <span style="width: <?= h($s['rate'] ?? 0) ?>%"></span></span>
                <span class="st-pct"><?= $s['rate'] === null ? '-' : h(pct($s['rate'], 0)) ?></span>
                <?= icon('chevron', 26) ?>
            </a>
            <?php if ($isDirector): $notice = absence_notice_key((int) $s['faltas']); ?>
                <form method="post" class="notify-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="notify">
                    <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                    <?php if ($turma): ?><input type="hidden" name="turma" value="<?= (int) $turma ?>"><?php endif; ?>
                    <input type="hidden" name="sort" value="<?= h($sort) ?>">
                    <button class="btn btn-small" type="submit"<?= $notice ? '' : ' disabled' ?>
                            title="<?= h($notice ? t($notice) : t('notify_min')) ?>"
                            aria-label="<?= h(t('notify_absences') . ' · ' . $s['nome']) ?>">
                        <?= icon('bell', 16) ?> <?= th('notify_absences') ?>
                    </button>
                </form>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
<?php app_foot();
