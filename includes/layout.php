<?php
/**
 * Estrutura HTML comum:
 *   - páginas públicas (início, planos, login, registo): public_head() / public_foot()
 *   - área autenticada (aluno, docente, admin):          app_head()    / app_foot()
 */
declare(strict_types=1);

/* ---------------------------------------------------------------
   Ícones (SVG inline, herdam a cor do texto)
   --------------------------------------------------------------- */
function icon(string $name, int $size = 24): string
{
    $paths = [
        'menu'    => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'bell'    => '<path d="M12 2.5a1.6 1.6 0 0 0-1.6 1.6v.5C7.7 5.3 6 7.6 6 10.4V15l-1.8 2.2a.9.9 0 0 0 .7 1.5h14.2a.9.9 0 0 0 .7-1.5L18 15v-4.6c0-2.8-1.7-5.1-4.4-5.8v-.5A1.6 1.6 0 0 0 12 2.5Zm0 19.5a2.5 2.5 0 0 0 2.4-1.8H9.6A2.5 2.5 0 0 0 12 22Z" fill="currentColor" stroke="none"/>',
        'logout'  => '<path d="M10 3H5.5A1.5 1.5 0 0 0 4 4.5v15A1.5 1.5 0 0 0 5.5 21H10M8 3.4 14 2v19.6L8 20.6zM17 8.5 20.5 12 17 15.5M20.5 12H11.5" />',
        'pencil'  => '<path d="M4 20h4L19 9a2.1 2.1 0 0 0-3-3L5 17zM14 8l3 3"/>',
        'filter'  => '<path d="M3 4h18l-7 8.5V20l-4-2v-5.5z" fill="currentColor" stroke="none"/>',
        'chevron' => '<path d="M9 5l7 7-7 7" />',
        'arrow-r' => '<path d="M4 12h15M13 6l6 6-6 6"/>',
        'arrow-d' => '<path d="M12 4v15M6 13l6 6 6-6"/>',
        'left'    => '<path d="M15 5l-7 7 7 7" fill="currentColor"/>',
        'right'   => '<path d="M9 5l7 7-7 7" fill="currentColor"/>',
        'check'   => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
        'x'       => '<path d="M6 6l12 12M18 6 6 18"/>',
        'file'    => '<path d="M7 3h7l5 5v13H7zM14 3v5h5"/>',
        'nav-home' => '<path d="M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10"/>',
        'nav-classes' => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c.5-3.4 3-5.4 6-5.4s5.5 2 6 5.4M16 5a3.2 3.2 0 0 1 0 6M18 15c1.8.7 2.8 2.4 3 5"/>',
        'nav-subjects' => '<path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2zM4 19V5M9 7h6"/>',
        'nav-schedule' => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
        'nav-justifications' => '<path d="M7 3h7l5 5v13H7zM14 3v5h5M10 13h6M10 17h4"/>',
        'nav-attendance' => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/>',
        'nav-requests' => '<path d="M3 13l2.5-8h13L21 13v6H3zM3 13h5l1 2h6l1-2h5"/>',
        'nav-students' => '<circle cx="12" cy="8" r="3.5"/><path d="M5 20c.7-4 3.5-6 7-6s6.3 2 7 6"/>',
        'nav-teachers' => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M12 16v4M8 21h8M8 9h4M8 12h7"/>',
        'nav-directors' => '<path d="M12 3l7 3v6c0 4-3 7-7 9-4-2-7-5-7-9V6z"/><path d="M9 12l2 2 4-4"/>',
        'nav-reports' => '<path d="M5 20V10M12 20V4M19 20v-7"/>',
        'nav-profile' => '<circle cx="12" cy="12" r="9.5"/><circle cx="12" cy="10" r="3"/><path d="M6.5 18.5c1.3-2.3 3.1-3.3 5.5-3.3s4.2 1 5.5 3.3"/>',
        'warn'    => '<path d="M12 3.5 2.8 19.5h18.4zM12 10v4.5M12 17.2v.1"/>',
        'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'user'    => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="9.5" r="3.2"/><path d="M5.8 18.4c1.5-2.6 3.7-3.9 6.2-3.9s4.7 1.3 6.2 3.9"/>',
    ];
    $p = $paths[$name] ?? '';
    return '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" aria-hidden="true" focusable="false" '
         . 'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $p . '</svg>';
}

/** Fotografia de perfil, ou o avatar cinzento do design. */
function avatar(?string $foto, string $class = 'avatar', string $alt = ''): string
{
    if ($foto) {
        return '<img class="' . h($class) . '" src="' . h(url('uploads/avatars/' . $foto)) . '" alt="' . h($alt) . '" width="160" height="160">';
    }
    return '<svg class="' . h($class) . ' avatar-default" viewBox="0 0 100 100" role="img" aria-label="' . h($alt ?: t('avatar_default')) . '">'
         . '<circle cx="50" cy="50" r="50" fill="#b3b3b3"/>'
         . '<ellipse cx="50" cy="40" rx="15" ry="19" fill="#f1f1f1"/>'
         . '<path d="M17 100c2-19 15-30 33-30s31 11 33 30z" fill="#f1f1f1"/></svg>';
}

function html_head(string $title, string $css, string $bodyClass = '', string $description = ''): void
{
    $desc = $description ?: t('meta_description');
    ?>
<!DOCTYPE html>
<html lang="<?= h(lang()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> | <?= h(SITE_NAME) ?></title>
    <meta name="description" content="<?= h($desc) ?>">
    <meta name="theme-color" content="#00357a">
    <link rel="icon" href="<?= h(asset('img/favicon.svg')) ?>" type="image/svg+xml">
    <script>document.documentElement.classList.add('js');</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500;1,700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= h(asset('css/base.css')) ?>">
    <link rel="stylesheet" href="<?= h(asset('css/' . $css)) ?>">
</head>
<body class="<?= h($bodyClass) ?>" data-csrf="<?= h(csrf_token()) ?>" data-base="<?= h(BASE) ?>">
<?php
}

/* ===============================================================
   PÁGINAS PÚBLICAS
   =============================================================== */

/**
 * @param string $page   home | plans | login | register   (para marcar o menu)
 * @param bool   $brand  mostra "EADOX" à direita em vez do botão Login (login/registo)
 */
function public_head(string $title, string $page, bool $brand = false, string $bodyClass = ''): void
{
    html_head($title, 'public.css', 'public ' . $bodyClass);
    $user = auth_user();
    $onHome = $page === 'home';
    $links = [
        ['home',    $onHome ? '#home'    : url('index.php') . '#home',    t('nav_home')],
        ['about',   $onHome ? '#about'   : url('index.php') . '#about',   t('nav_about')],
        ['plans',   $onHome ? '#plans'   : url('planos.php'),             t('nav_plans')],
        ['contact', $onHome ? '#contact' : url('index.php') . '#contact', t('nav_contact')],
    ];
    ?>
<a class="skip-link" href="#main"><?= th('skip_to_content') ?></a>
<header class="site-header">
    <div class="nav">
        <div class="nav-left">
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-menu" aria-label="<?= th('menu_open') ?>">
                <?= icon('menu', 30) ?>
            </button>
            <?= lang_switch() ?>
        </div>

        <nav id="site-menu" class="nav-links" aria-label="<?= th('nav_main') ?>">
            <ul>
                <?php foreach ($links as [$key, $href, $label]): ?>
                    <?php $current = ($page === 'plans' && $key === 'plans'); ?>
                    <li><a href="<?= h($href) ?>"<?= $current ? ' aria-current="page"' : '' ?>><?= h($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="nav-right">
            <?php if ($brand): ?>
                <a class="wordmark" href="<?= h(url('index.php')) ?>" aria-label="<?= th('nav_home') ?>">
                    <img src="<?= h(asset('img/logo.svg')) ?>" alt="<?= h(SITE_NAME) ?>" width="1200" height="800">
                </a>
            <?php elseif ($user): ?>
                <a class="nav-account" href="<?= h(url(home_for($user['perfil']))) ?>">
                    <span><?= th('nav_dashboard') ?></span>
                    <?= avatar($user['foto'], 'avatar avatar-sm', $user['nome']) ?>
                </a>
            <?php else: ?>
                <a class="nav-account" href="<?= h(url('login.php')) ?>">
                    <span><?= th('nav_login') ?></span>
                    <?= icon('user', 32) ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>
<?php
}

function public_foot(bool $withFooter = true): void
{
    if ($withFooter): ?>
<footer class="site-footer">
    <nav class="footer-links" aria-label="<?= th('footer_privacy') ?>">
        <a href="<?= h(url('rgpd.php')) ?>"><?= th('footer_privacy') ?></a>
        <a href="<?= h(url('rgpd.php')) ?>#cookies"><?= th('footer_cookies') ?></a>
    </nav>
    <p>&copy; <?= date('Y') ?> <?= h(SITE_NAME) ?></p>
</footer>
<?php endif; ?>
<script src="<?= h(asset('js/main.js')) ?>"></script>
</body>
</html>
<?php
}

/* ===============================================================
   ÁREA AUTENTICADA (aluno / docente)
   =============================================================== */

/** [chave, ficheiro, texto] do menu lateral por perfil. */
function app_nav(string $perfil): array
{
    if ($perfil === 'docente' || $perfil === 'diretor') {
        if ($perfil === 'diretor') {
            // A direção trabalha dentro da área dos docentes, com a visão da escola.
            return [
                ['home',       'docente/index.php',      t('nav_home')],
                ['classes',    'docente/turmas.php',     t('nav_all_classes')],
                ['students',   'docente/alunos.php',     t('nav_students')],
                ['teachers',   'docente/equipa.php',     t('nav_team')],
                ['requests',   'docente/pedidos.php',    t('nav_requests')],
                ['attendance', 'docente/presencas.php',  t('nav_attendance')],
                ['reports',    'docente/relatorios.php', t('nav_reports')],
                ['profile',    'docente/perfil.php',     t('nav_profile')],
            ];
        }
        return [
            ['home',       'docente/index.php',      t('nav_home')],
            ['classes',    'docente/turmas.php',     t('nav_classes')],
            ['attendance', 'docente/presencas.php',  t('nav_attendance')],
            ['requests',   'docente/pedidos.php',    t('nav_requests')],
            ['students',   'docente/alunos.php',     t('nav_students')],
            ['reports',    'docente/relatorios.php', t('nav_reports')],
            ['profile',    'docente/perfil.php',     t('nav_profile')],
        ];
    }
    if ($perfil === 'aluno') {
        return [
            ['home',           'aluno/index.php',          t('nav_home')],
            ['subjects',       'aluno/disciplinas.php',    t('nav_subjects')],
            ['schedule',       'aluno/horario.php',        t('nav_schedule')],
            ['justifications', 'aluno/justificacoes.php',  t('nav_justifications')],
            ['attendance',     'aluno/presencas.php',      t('nav_attendance')],
            ['profile',        'aluno/perfil.php',         t('nav_profile')],
        ];
    }
    if ($perfil === 'funcionario') {
        // A secretaria só gere alunos: sem docentes, direção ou área letiva.
        return [
            ['home',     'secretaria/index.php',  t('nav_home')],
            ['students', 'secretaria/alunos.php', t('nav_students')],
        ];
    }
    return [['home', 'admin/index.php', t('nav_home')]];
}

/** Iniciais do nome (ex.: "Rui Costa" → "RC"). */
function initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    $first = mb_substr($parts[0] ?? '', 0, 1);
    $last  = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';
    return mb_strtoupper($first . $last);
}

function app_head(array $user, string $title, string $active, string $bodyClass = ''): void
{
    $roleClass = match ($user['perfil']) {
        'docente' => 'role-docente ',
        'diretor' => 'role-director ',
        default   => '',
    };
    html_head($title, 'app.css', 'app ' . $roleClass . $bodyClass);
    echo '<link rel="stylesheet" href="' . h(asset('css/panel.css')) . '">';
    $notif = notifications_for((int) $user['id'], 10);
    $now = new DateTimeImmutable('now');
    $roleKey = 'role_' . $user['perfil'];
    ?>
<a class="skip-link" href="#main"><?= th('skip_to_content') ?></a>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="<?= h(url(home_for($user['perfil']))) ?>">
            <img src="<?= h(asset('img/logo.svg')) ?>" alt="<?= h(SITE_NAME) ?>" width="1200" height="800">
        </a>
        <div class="role-card">
            <small><?= th($roleKey) ?></small>
            <strong><?= h($user['nome']) ?></strong>
        </div>

        <nav class="side-nav" aria-label="<?= th('nav_main') ?>">
            <ul>
                <?php foreach (app_nav($user['perfil']) as [$key, $file, $label]): ?>
                    <li><a href="<?= h(url($file)) ?>"<?= $key === $active ? ' class="is-active" aria-current="page"' : '' ?>>
                        <?= icon('nav-' . $key, 20) ?><span><?= h($label) ?></span></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <?= lang_switch() ?>

        <div class="side-user">
            <span class="user-chip" aria-hidden="true"><?= h(initials($user['nome'])) ?></span>
            <span class="user-meta"><strong><?= h($user['nome']) ?></strong><small><?= th($roleKey) ?></small></span>
            <form class="logout-form" method="post" action="<?= h(url('logout.php')) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="icon-btn" aria-label="<?= th('nav_logout') ?>" title="<?= th('nav_logout') ?>">
                    <?= icon('logout', 22) ?>
                </button>
            </form>
        </div>
    </aside>
    <div class="sidebar-scrim" data-scrim hidden></div>

    <div class="app-content">
        <button class="icon-btn nav-fab" type="button" aria-label="<?= th('menu_open') ?>" aria-controls="sidebar" hidden>
            <?= icon('menu', 30) ?>
        </button>
        <div class="topbar">
            <p class="top-title"><?= h($title) ?></p>
            <p class="clock">
                <time id="clock-time" datetime="<?= h($now->format('c')) ?>"><?= h($now->format('H:i')) ?></time>
                <span class="clock-date"><?= date_long_html($now) ?></span>
            </p>
            <div class="bell-wrap">
                <button class="icon-btn bell" type="button" aria-haspopup="true" aria-expanded="false" aria-controls="notif-panel"
                        aria-label="<?= th('notif_title') ?><?= $notif['unread'] ? ' (' . th('notif_unread_n', $notif['unread']) . ')' : '' ?>">
                    <?= icon('bell', 24) ?>
                    <span class="bell-badge" data-count="<?= (int) $notif['unread'] ?>"<?= $notif['unread'] ? '' : ' hidden' ?>><?= (int) $notif['unread'] ?></span>
                </button>

                <div class="notif-panel" id="notif-panel" role="region" aria-label="<?= th('notif_title') ?>" hidden>
                    <div class="notif-head">
                        <strong><?= th('notif_title') ?></strong>
                        <button type="button" class="link-btn" data-mark-read<?= $notif['unread'] ? '' : ' hidden' ?>><?= th('notif_mark_read') ?></button>
                    </div>
                    <?php if (!$notif['items']): ?>
                        <p class="notif-empty"><?= th('notif_empty') ?></p>
                    <?php else: ?>
                        <ul>
                            <?php foreach ($notif['items'] as $n): ?>
                                <li class="<?= $n['lida'] ? '' : 'is-unread' ?>">
                                    <p><?= h($n['text']) ?></p>
                                    <time datetime="<?= h($n['created_at']) ?>"><?= h(time_ago($n['created_at'])) ?></time>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <main id="main" class="page" tabindex="-1">
<?php
    foreach (flash_pull() as $f) {
        echo '<p class="flash flash-' . h($f['type']) . '" role="' . ($f['type'] === 'error' ? 'alert' : 'status') . '">' . h($f['msg']) . '</p>';
    }
}

function app_foot(): void
{
    ?>
        </main>
    </div>
</div>
<script src="<?= h(asset('js/main.js')) ?>"></script>
</body>
</html>
<?php
}

/** Etiqueta de estado (Pendente / Aprovada / Rejeitada …) */
function status_badge(string $status): string
{
    $label = [
        'pending'     => 'status_pending',
        'approved'    => 'status_approved',
        'justified'   => 'status_justified',
        'rejected'    => 'status_rejected',
        'unjustified' => 'status_unjustified',
        'late'        => 'status_late',
        'present'     => 'status_present',
        'absent'      => 'status_absent',
    ][$status] ?? 'status_pending';
    return '<span class="badge badge-' . h($status) . '">' . th($label) . '</span>';
}
