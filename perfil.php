<?php
require __DIR__ . '/config/site.php';
require __DIR__ . '/config/db.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Dados do utilizador
$stmt = $conn->prepare('SELECT nome, email, perfil FROM utilizadores WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Conta apagada entretanto: termina a sessão
if (!$user) {
    header('Location: logout.php');
    exit;
}

$role      = strtolower($user['perfil']);
$roleLabel = isset(lang_strings()['role.' . $role]) ? t('role.' . $role) : $user['perfil'];

$pageTitle = 'EADOX | ' . t('meta.profile');
$bodyClass = 'page-profile';
include __DIR__ . '/includes/header.php';
?>

<main class="auth photo" style="background-image: url('assets/img/login-bg.jpg')">
    <section class="form-card auth-card profile" aria-labelledby="profile-title">
        <h1 class="auth-title-sm" id="profile-title"><?= t_h('profile.title') ?></h1>

        <svg class="profile-avatar" viewBox="0 0 40 40" width="96" height="96" role="img" aria-label="<?= t_h('profile.title') ?>">
            <circle cx="20" cy="20" r="20" fill="#d3d9e3"/>
            <circle cx="20" cy="15.5" r="6.5" fill="#fff"/>
            <path d="M6.5 33.5c2.2-6 7.2-9 13.5-9s11.3 3 13.5 9A20 20 0 0 1 20 40a20 20 0 0 1-13.5-6.5Z" fill="#fff"/>
        </svg>

        <p class="profile-name"><?= h($user['nome']) ?></p>
        <p class="profile-email"><?= h($user['email']) ?></p>
        <p class="profile-role"><?= t_h('profile.role') ?>: <?= h($roleLabel) ?></p>

        <a class="btn-primary" href="logout.php"><?= t_h('profile.logout') ?></a>
        <p class="auth-switch"><a href="index.php"><?= t_h('profile.home') ?></a></p>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
