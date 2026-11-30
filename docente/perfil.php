<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_teacher.php';
require_once ROOT . '/includes/data_director.php';
require_once ROOT . '/includes/uploads.php';

$user = require_staff();
$ctx  = teacher_ctx($user);
handle_profile_post($user, 'docente/perfil.php');

$isDirector = is_director($user);
$dctx       = $isDirector ? director_ctx($user) : null;

app_head($user, t('nav_profile'), 'profile', 'page-profile');
?>
<div class="profile-layout <?= $isDirector ? 'profile-director' : 'profile-teacher' ?>">
    <div class="profile-main">
        <h1><?= th('my_profile') ?></h1>
        <?php require_once ROOT . '/includes/avatar_editor.php'; ?>
        <dl class="profile-info">
            <div><dt><?= th('f_name') ?>:</dt><dd><?= h($user['nome']) ?></dd></div>
            <div><dt><?= th('f_email') ?>:</dt><dd><?= h($user['email']) ?></dd></div>
            <div><dt><?= th('staff_id') ?>:</dt><dd><?= h($ctx['numero_mecanografico']) ?></dd></div>
            <?php if ($isDirector): ?>
                <div><dt><?= th('director_number') ?>:</dt><dd><?= h($dctx['numero_funcionario']) ?></dd></div>
                <?php if ($dctx['escola']): ?><div><dt><?= th('school') ?>:</dt><dd><?= h($dctx['escola']) ?></dd></div><?php endif; ?>
            <?php endif; ?>
        </dl>
    </div>
    <div class="profile-photo" style="background-image: url('<?= h(asset('img/profile-teacher.jpg')) ?>')">
        <span><?= th($isDirector ? 'profile_label_director' : 'profile_label_teacher') ?></span>
    </div>
</div>
<?php app_foot();
