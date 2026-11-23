<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_director.php';
require ROOT . '/includes/uploads.php';

$user = require_role('diretor');
$ctx  = director_ctx($user);
handle_profile_post($user, 'diretor/perfil.php');

app_head($user, t('nav_profile'), 'profile', 'page-profile');
?>
<div class="profile-layout profile-director">
    <div class="profile-main">
        <h1><?= th('my_profile') ?></h1>
        <?php require ROOT . '/includes/avatar_editor.php'; ?>
        <dl class="profile-info">
            <div><dt><?= th('f_name') ?>:</dt><dd><?= h($user['nome']) ?></dd></div>
            <div><dt><?= th('f_email') ?>:</dt><dd><?= h($user['email']) ?></dd></div>
            <div><dt><?= th('staff_id') ?>:</dt><dd><?= h($ctx['numero_funcionario']) ?></dd></div>
            <?php if ($ctx['escola']): ?><div><dt><?= th('school') ?>:</dt><dd><?= h($ctx['escola']) ?></dd></div><?php endif; ?>
        </dl>
    </div>
    <div class="profile-photo" style="background-image: url('<?= h(asset('img/profile-teacher.jpg')) ?>')">
        <span><?= th('profile_label_director') ?></span>
    </div>
</div>
<?php app_foot();
