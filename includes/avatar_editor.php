<?php /** Avatar com lápis para trocar a fotografia (usado nos perfis). Espera $user. */ ?>
<div class="avatar-editor">
    <?= avatar($user['foto'], 'avatar avatar-xl', $user['nome']) ?>
    <button type="button" class="avatar-edit" data-dialog-open="avatar-dialog" aria-label="<?= th('change_photo') ?>">
        <?= icon('pencil', 22) ?>
    </button>
</div>
<dialog id="avatar-dialog" aria-labelledby="avatar-title">
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="avatar">
        <h2 id="avatar-title"><?= th('change_photo') ?></h2>
        <div class="field">
            <label for="a-foto"><?= th('choose_image') ?></label>
            <input id="a-foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" required>
            <small><?= th('avatar_hint') ?></small>
        </div>
        <div class="dialog-actions">
            <button type="button" class="btn btn-ghost" data-dialog-close><?= th('cancel') ?></button>
            <button type="submit" class="btn"><?= th('save') ?></button>
        </div>
    </form>
    <?php if ($user['foto']): ?>
        <form method="post" class="dialog-remove">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="avatar_remove">
            <button type="submit" class="link-btn"><?= th('remove_photo') ?></button>
        </form>
    <?php endif; ?>
</dialog>
