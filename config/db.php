<?php
// Ligação à base de dados (XAMPP por omissão)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "eadox";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset('utf8mb4');
    // Mantém as horas da base de dados alinhadas com as do PHP
    $conn->query("SET time_zone = '" . date('P') . "'");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    error_log('EADOX DB: ' . $e->getMessage());
    die('Erro na ligação à base de dados / Database connection error');
}
