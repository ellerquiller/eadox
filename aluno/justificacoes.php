<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_student.php';
require_once ROOT . '/includes/uploads.php';

$user = require_role('aluno');
$ctx  = student_ctx($user);
$aid  = (int) $ctx['aluno_id'];

if (is_post()) {
    if (!csrf_ok()) {
        flash('error', t('err_session_expired'));
        redirect('aluno/justificacoes.php');
    }
    $faltaId = (int) input('falta_id');
    $motivo  = input('motivo');
    $falta = db_row(
        'SELECT f.id, d.docente_id, dc.utilizador_id AS docente_user
           FROM faltas f JOIN disciplinas d ON d.id = f.disciplina_id JOIN docentes dc ON dc.id = d.docente_id
          WHERE f.id = ? AND f.aluno_id = ? AND ' . SQL_NEEDS_JUST, [$faltaId, $aid]);

    if (!$falta) {
        flash('error', t('err_just_invalid'));
    } elseif (mb_strlen($motivo) < 5 || mb_strlen($motivo) > 1000) {
        flash('error', t('err_reason'));
    } else {
        [$doc, $err] = save_justification_document($_FILES['documento'] ?? []);
        if ($err) {
            flash('error', t($err));
        } else {
            db_transaction(function () use ($aid, $falta, $faltaId, $motivo, $doc) {
                db_run('INSERT INTO justificacoes (falta_id, aluno_id, documento_url, motivo) VALUES (?, ?, ?, ?)',
                       [$faltaId, $aid, $doc, $motivo]);
                notify((int) $falta['docente_user'], $faltaId, 'justificacao_pendente', 'Há uma nova justificação para avaliar.');
            });
            flash('success', t('flash_just_sent'));
        }
    }
    redirect('aluno/justificacoes.php');
}

$j = student_justifications($aid);
app_head($user, t('nav_justifications'), 'justifications', 'page-justifications');
?>
<h1><?= th('my_justifications') ?></h1>

<div class="just-board">
    <section class="just-col" aria-labelledby="jc-need">
        <h2 id="jc-need"><?= th('need_justifying') ?></h2>
        <ul class="just-list">
            <?php foreach ($j['need'] as $f): ?>
                <li class="just-card">
                    <div>
                        <strong><?= h($f['disciplina']) ?></strong>
                        <span><time datetime="<?= h($f['data_falta']) ?>"><?= h(date_dmy($f['data_falta'])) ?></time><?= $f['hora_inicio'] ? ', ' . h(time_hm($f['hora_inicio'])) : '' ?></span>
                        <?php if ($f['estado'] === 'rejeitada'): ?><?= status_badge('rejected') ?><?php endif; ?>
                        <?php if ($f['estado'] === 'rejeitada' && $f['ultimo_parecer']): ?>
                            <span class="reason"><?= th('rejection_reason') ?>: <?= h($f['ultimo_parecer']) ?></span>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-small" data-just-open
                            data-falta="<?= (int) $f['id'] ?>"
                            data-title="<?= h($f['disciplina'] . ' - ' . date_dmy($f['data_falta'])) ?>"><?= th('justify') ?></button>
                </li>
            <?php endforeach; ?>
            <?php if (!$j['need']): ?><li class="muted"><?= th('nothing_to_justify') ?></li><?php endif; ?>
        </ul>
        <p class="just-total"><?= th('total') ?>: <?= count($j['need']) ?></p>
    </section>

    <section class="just-col" aria-labelledby="jc-pend">
        <h2 id="jc-pend"><?= th('pending_approval') ?></h2>
        <ul class="just-list">
            <?php foreach ($j['pending'] as $p): ?>
                <li class="just-card just-card-static">
                    <div>
                        <strong><?= h($p['disciplina']) ?></strong>
                        <span><time datetime="<?= h($p['data_falta']) ?>"><?= h(date_dmy($p['data_falta'])) ?></time></span>
                        <span class="reason"><?= h($p['motivo']) ?></span>
                        <?php if ($p['documento_url']): ?>
                            <a class="doc-link" href="<?= h(url('documento.php?j=' . (int) $p['id'])) ?>" target="_blank" rel="noopener"><?= icon('file', 16) ?> <?= th('document') ?></a>
                        <?php endif; ?>
                    </div>
                    <?= status_badge('pending') ?>
                </li>
            <?php endforeach; ?>
            <?php if (!$j['pending']): ?><li class="muted"><?= th('nothing_pending') ?></li><?php endif; ?>
        </ul>
        <p class="just-total"><?= th('total') ?>: <?= count($j['pending']) ?></p>
    </section>

    <section class="just-col" aria-labelledby="jc-hist">
        <h2 id="jc-hist"><?= th('justification_history') ?></h2>
        <ul class="just-list">
            <?php foreach ($j['history'] as $p): ?>
                <li class="just-card just-card-static" id="just-<?= (int) $p['id'] ?>">
                    <div>
                        <strong><?= h($p['disciplina']) ?></strong>
                        <span><time datetime="<?= h($p['data_falta']) ?>"><?= h(date_dmy($p['data_falta'])) ?></time></span>
                        <?php if ($p['estado'] === 'rejeitada' && $p['motivo_rejeicao']): ?>
                            <span class="reason"><?= th('rejection_reason') ?>: <?= h($p['motivo_rejeicao']) ?></span>
                        <?php endif; ?>
                        <?php if ($p['documento_url']): ?>
                            <a class="doc-link" href="<?= h(url('documento.php?j=' . (int) $p['id'])) ?>" target="_blank" rel="noopener"><?= icon('file', 16) ?> <?= th('document') ?></a>
                        <?php endif; ?>
                    </div>
                    <?= status_badge($p['estado'] === 'aprovada' ? 'approved' : 'rejected') ?>
                </li>
            <?php endforeach; ?>
            <?php if (!$j['history']): ?><li class="muted"><?= th('nothing_history') ?></li><?php endif; ?>
        </ul>
    </section>
</div>

<dialog id="just-dialog" aria-labelledby="just-title">
    <form method="post" enctype="multipart/form-data" action="<?= h(url('aluno/justificacoes.php')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="falta_id" value="">
        <h2 id="just-title"><?= th('justify_absence') ?></h2>
        <p class="dialog-sub" data-just-subtitle></p>
        <div class="field">
            <label for="j-motivo"><?= th('reason') ?></label>
            <textarea id="j-motivo" name="motivo" rows="4" required minlength="5" maxlength="1000"></textarea>
        </div>
        <div class="field">
            <label for="j-doc"><?= th('attach_document') ?></label>
            <input id="j-doc" name="documento" type="file" accept="application/pdf" required>
            <small><?= th('attach_hint') ?></small>
        </div>
        <div class="dialog-actions">
            <button type="button" class="btn btn-ghost" data-dialog-close><?= th('cancel') ?></button>
            <button type="submit" class="btn"><?= th('send_justification') ?></button>
        </div>
    </form>
</dialog>
<?php app_foot();
