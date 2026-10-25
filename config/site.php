<?php
// =========================================================
// EADOX - configuração partilhada por todas as páginas
// (inclui sempre este ficheiro ANTES de qualquer output HTML)
// =========================================================
define('SITE_NAME', 'EADOX');

// Para onde chegam as mensagens do formulário de contacto
define('CONTACT_TO',   'contacto@eadox.local');   // <-- altera para o teu email
define('CONTACT_FROM', 'no-reply@eadox.local');

// URL público do site, sem barra final (ex.: 'https://eadox.pt').
// Usado nos links dos emails de recuperação de palavra-passe.
// Se ficar vazio, é deduzido do pedido atual.
define('SITE_URL', '');

// Tamanho mínimo da palavra-passe (o design pede 8)
define('PASSWORD_MIN_LENGTH', 8);

// Modo de desenvolvimento: só ativo em localhost.
// Se o mail() falhar, mostra o link de recuperação no ecrã para poderes testar.
define('DEV_MODE', in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1', '::1'], true));

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------------------------------------------------------
   Utilitários
   --------------------------------------------------------- */

// Escapa texto para HTML
function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/* ---------------------------------------------------------
   Idioma (PT | ENG)
   Escolha guardada num cookie; por omissão: inglês (como no design)
   --------------------------------------------------------- */

const SUPPORTED_LANGS = ['pt', 'en'];

function current_lang(): string
{
    static $lang = null;
    if ($lang !== null) {
        return $lang;
    }

    $requested = $_GET['lang'] ?? null;
    if (is_string($requested) && in_array($requested, SUPPORTED_LANGS, true)) {
        if (!headers_sent()) {
            setcookie('lang', $requested, [
                'expires'  => time() + 31536000,
                'path'     => '/',
                'samesite' => 'Lax',
            ]);
        }
        return $lang = $requested;
    }

    $saved = $_COOKIE['lang'] ?? null;
    if (is_string($saved) && in_array($saved, SUPPORTED_LANGS, true)) {
        return $lang = $saved;
    }

    return $lang = 'en';
}

// Carrega o dicionário do idioma atual (com inglês como reserva)
function lang_strings(): array
{
    static $strings = null;
    if ($strings === null) {
        $en = require __DIR__ . '/../includes/lang/en.php';
        $strings = current_lang() === 'en'
            ? $en
            : array_merge($en, require __DIR__ . '/../includes/lang/' . current_lang() . '.php');
    }
    return $strings;
}

// Texto traduzido (aceita argumentos para sprintf)
function t(string $key, ...$args): string
{
    $value = lang_strings()[$key] ?? $key;
    if (is_array($value)) {
        return $key;
    }
    return $args ? vsprintf($value, $args) : $value;
}

// Texto traduzido já escapado para HTML
function t_h(string $key, ...$args): string
{
    return h(t($key, ...$args));
}

// Lista de textos traduzidos
function tl(string $key): array
{
    $value = lang_strings()[$key] ?? [];
    return is_array($value) ? $value : [];
}

// URL da página atual com outro idioma (mantém os restantes parâmetros)
function lang_url(string $lang): string
{
    $path  = strtok($_SERVER['REQUEST_URI'] ?? '', '?') ?: '';
    $query = $_GET;
    $query['lang'] = $lang;
    return $path . '?' . http_build_query($query);
}

/* ---------------------------------------------------------
   Planos (mostrados na landing page e na página de planos)
   --------------------------------------------------------- */

function plans(): array
{
    return [
        'classroom' => [
            'name'     => t('plan.classroom.name'),
            'for'      => t('plan.classroom.for'),
            'features' => tl('plan.classroom.features'),
            'long'     => t('plan.classroom.long'),
            'photo'    => 'assets/img/plan-classroom.jpg',
            'photo_alt'=> t('alt.plan_classroom'),
            'bg'       => 'assets/img/plans-classroom.jpg',
        ],
        'school' => [
            'name'     => t('plan.school.name'),
            'for'      => t('plan.school.for'),
            'features' => tl('plan.school.features'),
            'long'     => t('plan.school.long'),
            'photo'    => 'assets/img/plan-school.jpg',
            'photo_alt'=> t('alt.plan_school'),
            'bg'       => 'assets/img/plans-school.jpg',
        ],
    ];
}

/* ---------------------------------------------------------
   CSRF
   --------------------------------------------------------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_valid($token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $token);
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}

// Lê um campo POST como texto (ignora arrays)
function post_str(string $key): string
{
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}
