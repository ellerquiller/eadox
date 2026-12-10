<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_teacher.php';
require_once ROOT . '/includes/data_director.php';
require_once ROOT . '/includes/uploads.php';

$user       = require_staff();
$isDirector = is_director($user);
$did        = 0;
if (!$isDirector) {
    $ctx = teacher_ctx($user);
    $did = (int) $ctx['docente_id'];
}

$filter = input('f', 'all', 'get');
if (!in_array($filter, ['all', 'pending', 'approved', 'rejected'], true)) $filter = 'all';

if (is_post()) {
    if (!csrf_ok()) {
        flash('error', t('err_session_expired'));
        redirect('docente/pedidos.php?f=' . $filter);
    }
    $justId = (int) input('id');
    $action = input('action', 'decision');

    if ($action === 'edit') {
        $motivo = input('motivo');
        if (mb_strlen($motivo) < 5 || mb_strlen($motivo) > 1000) {
            flash('error', t('err_reason'));
        } else {
            [$doc, $err] = save_justification_document($_FILES['documento'] ?? [], false);
            if ($err) {
                flash('error', t($err));
            } else {
                $err = update_justification($user, $justId, $isDirector, $did, $motivo, $doc);
                $err ? flash('error', t($err)) : flash('success', t('flash_just_updated'));
            }
        }
    } else {
        $decision = input('decision');
        $approve  = $decision === 'accept';
        $reason   = input('motivo_rejeicao');

        if (!in_array($decision, ['accept', 'reject'], true)) {
            flash('error', t('err_request_invalid'));
        } elseif (!$approve && (mb_strlen($reason) < 5 || mb_strlen($reason) > 500)) {
            flash('error', t('err_rejection_reason'));
        } else {
            $ok = $isDirector
                ? director_decide_justification($user, $justId, $approve, $reason)
                : decide_justification($user, $did, $justId, $approve, $reason);
            $ok ? flash('success', t($approve ? 'flash_request_accepted' : 'flash_request_rejected'))
                : flash('error', t('err_request_invalid'));
        }
    }
    redirect('docente/pedidos.php?f=' . $filter . ($justId ? '#req-' . $justId : ''));
}

$reqs = $isDirector ? director_requests($filter) : teacher_requests($did, $filter);
$map  = ['pendente' => 'pending', 'aprovada' => 'approved', 'rejeitada' => 'rejected'];

app_head($user, t('nav_requests'), 'requests', 'page-requests');
?>
<h1><?= th($isDirector ? 'director_requests_title' : 'nav_requests') ?></h1>

<nav class="tabs" aria-label="<?= th('filter') ?>">
    <?php foreach (['all', 'pending', 'approved', 'rejected'] as $f): ?>
        <a href="?f=<?= $f ?>"<?= $filter === $f ? ' aria-current="page"' : '' ?>><?= th('filter_' . $f) ?></a>
    <?php endforeach; ?>
</nav>

<?php if (!$reqs): ?><p class="muted"><?= th('no_requests') ?></p><?php endif; ?>
<ul class="request-grid">
    <?php foreach ($reqs as $r): $st = $map[$r['estado']]; ?>
        <li class="request-card" id="req-<?= (int) $r['id'] ?>">
            <?= status_badge($st) ?>
            <p class="rq-name"><?= h($r['aluno']) ?></p>
            <p><?= h($r['turma'] ?? '-') ?> · <?= h($r['disciplina']) ?></p>
            <?php if ($isDirector): ?><p class="school-line"><?= th('teacher_of', $r['docente']) ?></p><?php endif; ?>
            <p><?= th('day_missed') ?>: <time datetime="<?= h($r['data_falta']) ?>"><?= h(date_dmy($r['data_falta'])) ?></time></p>
            <p class="rq-reason"><?= h($r['motivo']) ?></p>
            <?php if ($st === 'rejected' && $r['motivo_rejeicao']): ?>
                <p class="rq-rejection"><strong><?= th('rejection_reason') ?>:</strong> <?= h($r['motivo_rejeicao']) ?></p>
            <?php endif; ?>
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
                    <div class="field field-full">
                        <label for="rr-<?= (int) $r['id'] ?>"><?= th('rejection_reason') ?></label>
                        <textarea id="rr-<?= (int) $r['id'] ?>" name="motivo_rejeicao" rows="2" maxlength="500"
                                  placeholder="<?= h(t('rejection_reason_hint')) ?>"></textarea>
                    </div>
                    <div class="rq-buttons">
                        <button class="btn" name="decision" value="accept"><?= th('accept') ?></button>
                        <button class="btn btn-alt" name="decision" value="reject"><?= th('reject') ?></button>
                    </div>
                </form>
            <?php endif; ?>

            <details class="rq-edit">
                <summary><?= th('edit_justification') ?></summary>
                <form method="post" enctype="multipart/form-data" class="form-grid"
                      action="<?= h(url('docente/pedidos.php')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <input type="hidden" name="f" value="<?= h($filter) ?>">

                    <div class="field field-full">
                        <label for="jm-<?= (int) $r['id'] ?>"><?= th('reason') ?></label>
                        <textarea id="jm-<?= (int) $r['id'] ?>" name="motivo" rows="3" required minlength="5" maxlength="1000"><?= h($r['motivo']) ?></textarea>
                    </div>

                    <div class="field field-full">
                        <label for="jd-<?= (int) $r['id'] ?>"><?= th('replace_document') ?></label>
                        <input id="jd-<?= (int) $r['id'] ?>" name="documento" type="file" accept="application/pdf">
                        <small><?= th('attach_hint') ?></small>
                    </div>

                    <div class="field field-full">
                        <button class="btn btn-small" type="submit"><?= th('save_changes') ?></button>
                    </div>
                </form>
            </details>
        </li>
    <?php endforeach; ?>
</ul>
<?php app_foot();
