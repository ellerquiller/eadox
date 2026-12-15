<?php
/**
 * Cabeçalho comum.
 * Variáveis esperadas (definidas pela página antes do include):
 *   string $pageTitle   título da página
 *   string $navRight    'account' (Login + avatar, por omissão) ou 'brand' (wordmark EADOX)
 *   string $bodyClass   classe extra para o <body>
 */
$navRight   = $navRight  ?? 'account';
$bodyClass  = $bodyClass ?? '';
$loggedIn   = is_logged_in();
$accountUrl = $loggedIn ? 'perfil.php' : 'login.php';
$lang       = current_lang();

// Na landing page os links são âncoras; nas outras páginas apontam para index.php
$isHome = basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php';
$home   = $isHome ? '' : 'index.php';
?>
<!DOCTYPE html>
<html lang="<?= h($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?></title>
    <meta name="description" content="<?= t_h('meta.description') ?>">
    <meta name="theme-color" content="#00357a">
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <script>document.documentElement.classList.add('js');</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,400;0,500;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?= h($bodyClass) ?>">

<header class="site-header" id="top">
    <div class="nav">
        <div class="nav-left">
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-drawer"
                    aria-label="<?= t_h('nav.menu_open') ?>"
                    data-label-open="<?= t_h('nav.menu_open') ?>" data-label-close="<?= t_h('nav.menu_close') ?>">
                <svg viewBox="0 0 24 24" width="30" height="30" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M3 6h18M3 12h18M3 18h18"/>
                </svg>
            </button>

            <div class="lang" role="group" aria-label="<?= t_h('nav.language') ?>">
                <a href="<?= h(lang_url('pt')) ?>" lang="pt" hreflang="pt" <?= $lang === 'pt' ? 'aria-current="true"' : '' ?>>PT</a>
                <span aria-hidden="true">|</span>
                <a href="<?= h(lang_url('en')) ?>" lang="en" hreflang="en" <?= $lang === 'en' ? 'aria-current="true"' : '' ?>>ENG</a>
            </div>
        </div>

        <nav class="nav-links" aria-label="<?= t_h('nav.main') ?>">
            <ul>
                <li><a href="<?= $home ?>#home"><?= t_h('nav.home') ?></a></li>
                <li><a href="<?= $home ?>#about"><?= t_h('nav.about') ?></a></li>
                <li><a href="<?= $home ?>#plans"><?= t_h('nav.plans') ?></a></li>
                <li><a href="<?= $home ?>#contact"><?= t_h('nav.contact') ?></a></li>
            </ul>
        </nav>

        <?php if ($navRight === 'brand'): ?>
            <a class="nav-brand" href="index.php"><img src="assets/img/logo.svg" alt="EADOX" width="120" height="80"></a>
        <?php else: ?>
            <a class="nav-account" href="<?= $accountUrl ?>"
               aria-label="<?= $loggedIn ? t_h('nav.go_profile') : t_h('nav.go_login') ?>">
                <span><?= $loggedIn ? t_h('nav.profile') : t_h('nav.login') ?></span>
                <svg class="avatar" viewBox="0 0 40 40" width="36" height="36" aria-hidden="true">
                    <circle cx="20" cy="20" r="20" fill="#d3d9e3"/>
                    <circle cx="20" cy="15.5" r="6.5" fill="#fff"/>
                    <path d="M6.5 33.5c2.2-6 7.2-9 13.5-9s11.3 3 13.5 9A20 20 0 0 1 20 40a20 20 0 0 1-13.5-6.5Z" fill="#fff"/>
                </svg>
            </a>
        <?php endif; ?>
    </div>
</header>

<!-- Menu lateral (hambúrguer) -->
<div class="scrim" data-drawer-close></div>
<aside class="drawer" id="site-drawer" aria-label="<?= t_h('nav.main') ?>">
    <button class="drawer-close" type="button" aria-label="<?= t_h('nav.menu_close') ?>" data-drawer-close>
        <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M5 5l14 14M19 5L5 19"/>
        </svg>
    </button>

    <ul class="drawer-list drawer-anchors">
        <li><a href="<?= $home ?>#home"><?= t_h('nav.home') ?></a></li>
        <li><a href="<?= $home ?>#about"><?= t_h('nav.about') ?></a></li>
        <li><a href="<?= $home ?>#plans"><?= t_h('nav.plans') ?></a></li>
        <li><a href="<?= $home ?>#contact"><?= t_h('nav.contact') ?></a></li>
    </ul>

    <ul class="drawer-list">
        <li><a href="plans.php"><?= t_h('drawer.plans') ?></a></li>
    </ul>

    <ul class="drawer-list drawer-account">
        <?php if ($loggedIn): ?>
            <li><a href="perfil.php"><?= t_h('profile.title') ?></a></li>
            <li><a href="logout.php"><?= t_h('drawer.logout') ?></a></li>
        <?php else: ?>
            <li><a href="login.php"><?= t_h('nav.go_login') ?></a></li>
            <li><a href="register.php"><?= t_h('drawer.register') ?></a></li>
        <?php endif; ?>
    </ul>
</aside>
