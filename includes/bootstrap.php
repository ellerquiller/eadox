<?php
/**
 * Bootstrap comum a todas as páginas.
 * Uso:  require __DIR__ . '/includes/bootstrap.php';        (páginas na raiz)
 *       require __DIR__ . '/../includes/bootstrap.php';     (aluno/, docente/, admin/, api/)
 */
declare(strict_types=1);

if (defined('EADOX_BOOT')) { return; }
define('EADOX_BOOT', true);

date_default_timezone_set('Europe/Lisbon');
define('ROOT', dirname(__DIR__));

require ROOT . '/config/site.php';

/* ---------------------------------------------------------------
   URL base do projeto (funciona em /eadox/, na raiz, em subpastas…)
   --------------------------------------------------------------- */
(function () {
    $entry = str_replace('\\', '/', dirname(get_included_files()[0]));
    $root  = str_replace('\\', '/', ROOT);
    $depth = 0;
    if (strncasecmp($entry, $root, strlen($root)) === 0) {
        $depth = substr_count(substr($entry, strlen($root)), '/');
    }
    $parts = explode('/', str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    array_splice($parts, -($depth + 1));
    define('BASE', rtrim(implode('/', $parts), '/'));
})();

/* ---------------------------------------------------------------
   Sessão segura
   --------------------------------------------------------------- */
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_name('eadox_sid');
session_start();

require ROOT . '/config/db.php';        // cria $conn
require ROOT . '/includes/lang.php';

/* ---------------------------------------------------------------
   Helpers gerais
   --------------------------------------------------------------- */
function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** URL de uma página do projeto:  url('aluno/index.php') */
function url(string $path = ''): string
{
    return BASE . '/' . ltrim($path, '/');
}

/** URL de um ficheiro em assets/ */
function asset(string $path): string
{
    $file = ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? '?v=' . filemtime($file) : '';
    return BASE . '/assets/' . ltrim($path, '/') . $v;
}

function redirect(string $path): never
{
    // só aceita caminhos internos (evita "open redirect")
    $target = preg_match('#^/(?!/)#', $path) ? $path : url($path);
    header('Location: ' . $target);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Lê um campo de texto de $_POST/$_GET sem avisos nem arrays. */
function input(string $key, string $default = '', string $source = 'post'): string
{
    $arr = $source === 'get' ? $_GET : $_POST;
    return is_string($arr[$key] ?? null) ? trim($arr[$key]) : $default;
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}

function csrf_ok(): bool
{
    $sent = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($sent) && $sent !== '' && hash_equals(csrf_token(), $sent);
}

/** Termina o pedido se o token CSRF não for válido. */
function csrf_require(): void
{
    if (!csrf_ok()) {
        http_response_code(400);
        exit(t('err_csrf'));
    }
}

/* ---------- Mensagens flash (mostradas uma vez) ---------- */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $message];
}

function flash_pull(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

/* ---------------------------------------------------------------
   Base de dados: helpers com prepared statements
   --------------------------------------------------------------- */
function db_stmt(string $sql, array $params = []): mysqli_stmt
{
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($params) {
        $types = '';
        foreach ($params as $p) {
            $types .= is_int($p) ? 'i' : (is_float($p) ? 'd' : 's');
        }
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt;
}

/** Todas as linhas */
function db_all(string $sql, array $params = []): array
{
    $stmt = db_stmt($sql, $params);
    $res  = $stmt->get_result();
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rows;
}

/** Uma linha (ou null) */
function db_row(string $sql, array $params = []): ?array
{
    $rows = db_all($sql, $params);
    return $rows[0] ?? null;
}

/** Um valor (primeira coluna da primeira linha) */
function db_val(string $sql, array $params = [], $default = null)
{
    $row = db_row($sql, $params);
    return $row ? reset($row) : $default;
}

/** INSERT/UPDATE/DELETE → linhas afetadas */
function db_run(string $sql, array $params = []): int
{
    $stmt = db_stmt($sql, $params);
    $n = $stmt->affected_rows;
    $stmt->close();
    return (int) $n;
}

function db_last_id(): int
{
    global $conn;
    return (int) $conn->insert_id;
}

/** Executa $fn dentro de uma transação. */
function db_transaction(callable $fn)
{
    global $conn;
    $conn->begin_transaction();
    try {
        $r = $fn();
        $conn->commit();
        return $r;
    } catch (Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}

/* ---------------------------------------------------------------
   Restantes módulos (só definem funções)
   --------------------------------------------------------------- */
require ROOT . '/includes/auth.php';
require ROOT . '/includes/notifications.php';
require ROOT . '/includes/layout.php';
