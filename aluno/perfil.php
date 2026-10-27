<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_student.php';
require ROOT . '/includes/uploads.php';

$user = require_role('aluno');
handle_profile_post($user, 'aluno/perfil.php');
$ctx = student_ctx($user);

app_head($user, t('nav_profile'), 'profile', 'page-profile');
?>
<div class="profile-layout profile-student">
    <div class="profile-main">
        <h1><?= th('my_profile') ?></h1>
        <?php require ROOT . '/includes/avatar_editor.php'; ?>
        <dl class="profile-info">
            <div><dt><?= th('f_name') ?>:</dt><dd><?= h($user['nome']) ?></dd></div>
            <div><dt><?= th('id_number') ?>:</dt><dd><?= h($ctx['numero_aluno']) ?></dd></div>
            <div><dt><?= th('f_email') ?>:</dt><dd><?= h($user['email']) ?></dd></div>
            <div><dt><?= th('class') ?>:</dt><dd><?= h($ctx['turma'] ?? '-') ?></dd></div>
            <div><dt><?= th('course') ?>:</dt><dd><?= h($ctx['curso'] ?? '-') ?></dd></div>
            <div><dt><?= th('school_year') ?>:</dt><dd><?= h($ctx['ano_letivo'] ?? '-') ?></dd></div>
        </dl>
    </div>
    <div class="profile-photo" style="background-image: url('<?= h(asset('img/profile-student.jpg')) ?>')">
        <span><?= th('profile_label_student') ?></span>
    </div>
</div>
<?php app_foot();
