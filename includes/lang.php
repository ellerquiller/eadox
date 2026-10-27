<?php
/**
 * Idioma (PT | ENG) + formatação de datas e números.
 * O idioma escolhido fica guardado num cookie (1 ano).
 * Sem escolha, usa o idioma do navegador (EN se o navegador estiver em inglês, senão PT).
 */
declare(strict_types=1);

const LANGS = ['pt', 'en'];

/* ---------- trocar de idioma:  qualquer_página.php?lang=en ---------- */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET'
    && isset($_GET['lang']) && is_string($_GET['lang']) && in_array($_GET['lang'], LANGS, true)) {

    setcookie('eadox_lang', $_GET['lang'], [
        'expires'  => time() + 365 * 24 * 3600,
        'path'     => '/',
        'samesite' => 'Lax',
        'httponly' => true,
    ]);
    $query = $_GET;
    unset($query['lang']);
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    header('Location: ' . $path . ($query ? '?' . http_build_query($query) : ''));
    exit;
}

function lang(): string
{
    static $lang = null;
    if ($lang !== null) {
        return $lang;
    }
    $c = $_COOKIE['eadox_lang'] ?? '';
    if (is_string($c) && in_array($c, LANGS, true)) {
        return $lang = $c;
    }
    $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''));
    return $lang = (str_starts_with($accept, 'en') ? 'en' : 'pt');
}

/** Tradução: t('chave') ou t('chave', $a, $b) com %s / %1$s no texto. */
function t(string $key, ...$args): string
{
    static $dict = null, $fallback = null;
    if ($dict === null) {
        $dict     = require ROOT . '/includes/lang/' . lang() . '.php';
        $fallback = lang() === 'en' ? [] : require ROOT . '/includes/lang/en.php';
    }
    $s = $dict[$key] ?? $fallback[$key] ?? $key;
    return $args ? vsprintf($s, $args) : $s;
}

/** Escapa e traduz de uma vez, para usar nos templates:  <?= th('chave') ?> */
function th(string $key, ...$args): string
{
    return h(t($key, ...$args));
}

/** URL da página atual com ?lang=xx */
function lang_url(string $code): string
{
    $query = $_GET;
    $query['lang'] = $code;
    return strtok($_SERVER['REQUEST_URI'] ?? '/', '?') . '?' . http_build_query($query);
}

/** O seletor "PT | ENG" */
function lang_switch(): string
{
    $cur = lang();
    $mk = function (string $code, string $label) use ($cur) {
        $active = $code === $cur;
        return '<a href="' . h(lang_url($code)) . '" hreflang="' . $code . '" lang="' . $code . '"'
             . ($active ? ' aria-current="true" class="is-active"' : '') . '>' . $label . '</a>';
    };
    return '<div class="lang-switch" role="group" aria-label="' . th('lang_label') . '">'
         . $mk('pt', 'PT') . '<span aria-hidden="true">|</span>' . $mk('en', 'ENG') . '</div>';
}

/* ---------------------------------------------------------------
   Datas e números
   --------------------------------------------------------------- */
function to_dt($d): DateTimeImmutable
{
    if ($d instanceof DateTimeInterface) {
        return DateTimeImmutable::createFromInterface($d);
    }
    if (is_int($d)) {
        return (new DateTimeImmutable('@' . $d))->setTimezone(new DateTimeZone(date_default_timezone_get()));
    }
    return new DateTimeImmutable((string) $d);
}

function weekday_name(int $n): string       // 1 = segunda … 7 = domingo
{
    static $pt = ['', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado', 'domingo'];
    static $en = ['', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    return lang() === 'en' ? $en[$n] : mb_strtoupper(mb_substr($pt[$n], 0, 1)) . mb_substr($pt[$n], 1);
}

function weekday_short(int $n): string      // 1 = segunda … 7 = domingo
{
    static $pt = ['', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'];
    static $en = ['', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    return lang() === 'en' ? $en[$n] : $pt[$n];
}

function month_name(int $m): string
{
    static $pt = ['', 'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
    static $en = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    return lang() === 'en' ? $en[$m] : $pt[$m];
}

function ordinal_en(int $n): string
{
    if ($n % 100 >= 11 && $n % 100 <= 13) return $n . 'th';
    return $n . match ($n % 10) { 1 => 'st', 2 => 'nd', 3 => 'rd', default => 'th' };
}

/** "Thursday 22nd October 2026"  /  "Quinta-feira, 22 de outubro de 2026" */
function date_long($d): string
{
    $d = to_dt($d);
    $w = (int) $d->format('N'); $day = (int) $d->format('j'); $m = (int) $d->format('n'); $y = $d->format('Y');
    return lang() === 'en'
        ? weekday_name($w) . ' ' . ordinal_en($day) . ' ' . month_name($m) . ' ' . $y
        : weekday_name($w) . ', ' . $day . ' de ' . month_name($m) . ' de ' . $y;
}

/** Versão com <sup> para o cabeçalho (22<sup>nd</sup>) – já escapada. */
function date_long_html($d): string
{
    $d = to_dt($d);
    if (lang() !== 'en') {
        return h(date_long($d));
    }
    $day = (int) $d->format('j');
    $ord = substr(ordinal_en($day), -2);
    return h(weekday_name((int) $d->format('N'))) . ' ' . $day . '<sup>' . $ord . '</sup> '
         . h(month_name((int) $d->format('n'))) . ' ' . h($d->format('Y'));
}

/** 22/10/2026 */
function date_dmy($d): string
{
    return to_dt($d)->format('d/m/Y');
}

/** 22/10 */
function date_dm($d): string
{
    return to_dt($d)->format('d/m');
}

/** "13:30" a partir de "13:30:00" */
function time_hm(string $t): string
{
    return substr($t, 0, 5);
}

/** "9:00" (sem zero à esquerda) a partir de "09:00:00" */
function time_short(string $t): string
{
    return ltrim(substr($t, 0, 5), '0') ?: '0:00';
}

/** 85.3 → "85.3%"  /  "85,3%" */
function pct(float $v, int $dec = 1): string
{
    return number_format($v, $dec, lang() === 'en' ? '.' : ',', '') . '%';
}

/** Percentagem de $part em $whole (0 se $whole == 0) */
function ratio(int|float $part, int|float $whole): float
{
    return $whole > 0 ? round($part / $whole * 100, 1) : 0.0;
}
