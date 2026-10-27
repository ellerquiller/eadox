<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_teacher.php';
require ROOT . '/includes/uploads.php';

$user = require_role('docente');
$ctx  = teacher_ctx($user);
handle_profile_post($user, 'docente/perfil.php');

app_head($user, t('nav_profile'), 'profile', 'page-profile');
?>
<div class="profile-layout profile-teacher">
    <div class="profile-main">
        <h1><?= th('my_profile') ?></h1>
        <?php require ROOT . '/includes/avatar_editor.php'; ?>
        <dl class="profile-info">
            <div><dt><?= th('f_name') ?>:</dt><dd><?= h($user['nome']) ?></dd></div>
            <div><dt><?= th('f_email') ?>:</dt><dd><?= h($user['email']) ?></dd></div>
            <div><dt><?= th('staff_id') ?>:</dt><dd><?= h($ctx['numero_mecanografico']) ?></dd></div>
        </dl>
    </div>
    <div class="profile-photo" style="background-image: url('<?= h(asset('img/profile-teacher.jpg')) ?>')">
        <span><?= th('profile_label_teacher') ?></span>
    </div>
</div>
<?php app_foot();
