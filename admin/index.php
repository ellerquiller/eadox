<?php
require __DIR__ . '/../includes/bootstrap.php';
$user = require_role('administrador', 'funcionario');
$unread = (int) db_val('SELECT COUNT(*) FROM contactos WHERE lido = 0', [], 0);
app_head($user, t('nav_home'), 'home', 'page-admin');
?>
<h1><?= th('welcome_back_name', $user['nome']) ?></h1>
<section class="panel empty-state">
    <h2><?= th('admin_soon_title') ?></h2>
    <p><?= th('admin_soon_text') ?></p>
    <p><?= th('admin_contacts', $unread) ?></p>
</section>
<?php app_foot();
