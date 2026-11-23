<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_director.php';

$user = require_role('diretor');
director_ctx($user);

if (is_post()) {
    if (!csrf_ok()) {
        flash('error', t('err_session_expired'));
    } else {
        $decision = input('decision');
        $approve  = $decision === 'accept';
        if (in_array($decision, ['accept', 'reject'], true)
            && director_decide_justification($user, (int) input('id'), $approve)) {
            flash('success', t($approve ? 'flash_request_accepted' : 'flash_request_rejected'));
        } else {
            flash('error', t('err_request_invalid'));
        }
    }
    redirect('diretor/justificacoes.php' . (input('f') ? '?f=' . urlencode(input('f')) : ''));
}

$filter = input('f', 'all', 'get');
if (!in_array($filter, ['all', 'pending', 'approved', 'rejected'], true)) $filter = 'all';
$reqs = director_requests($filter);
$map  = ['pendente' => 'pending', 'aprovada' => 'approved', 'rejeitada' => 'rejected'];

app_head($user, t('director_requests_title'), 'justifications', 'page-requests');
?>
<h1><?= th('director_requests_title') ?></h1>
<nav class="tabs" aria-label="<?= th('filter') ?>">
    <?php foreach (['all', 'pending', 'approved', 'rejected'] as $f): ?>
        <a href="?f=<?= $f ?>"<?= $filter === $f ? ' aria-current="page"' : '' ?>><?= th('filter_' . $f) ?></a>
    <?php endforeach; ?>
</nav>

<?php if (!$reqs): ?><p class="muted"><?= th('no_requests') ?></p><?php endif; ?>
<ul class="request-grid">
    <?php foreach ($reqs as $r): $st = $map[$r['estado']]; ?>
        <li class="request-card">
            <?= status_badge($st) ?>
            <p class="rq-name"><?= h($r['aluno']) ?></p>
            <p><?= h($r['turma'] ?? '-') ?> · <?= h($r['disciplina']) ?></p>
            <p class="school-line"><?= th('teacher_of', $r['docente']) ?></p>
            <p><?= th('day_missed') ?>: <time datetime="<?= h($r['data_falta']) ?>"><?= h(date_dmy($r['data_falta'])) ?></time></p>
            <p class="rq-reason"><?= h($r['motivo']) ?></p>
            <p>
                <?php if ($r['documento_url']): ?>
                    <a class="doc-link" href="<?= h(url('documento.php?j=' . (int) $r['id'])) ?>" target="_blank" rel="noopener"><?= icon('file', 16) ?> <?= th('pdf_attached') ?></a>
                <?php else: ?><span class="muted"><?= th('no_document') ?></span><?php endif; ?>
            </p>
            <?php if ($st === 'pending'): ?>
                <form method="post" class="rq-actions">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <input type="hidden" name="f" value="<?= h($filter) ?>">
                    <button class="btn" name="decision" value="accept"><?= th('accept') ?></button>
                    <button class="btn btn-alt" name="decision" value="reject"><?= th('reject') ?></button>
                </form>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
<?php app_foot();
