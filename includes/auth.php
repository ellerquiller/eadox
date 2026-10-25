<?php
// Funções de apoio à recuperação de palavra-passe

// Cria a tabela dos pedidos de recuperação se ainda não existir
// (a mesma definição está em "BASE DE DADOS/password_resets.sql")
function ensure_password_resets_table(mysqli $conn): void
{
    $conn->query(
        "CREATE TABLE IF NOT EXISTS password_resets (
            id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            utilizador_id BIGINT UNSIGNED NOT NULL,
            token_hash    CHAR(64) NOT NULL,
            expires_at    DATETIME NOT NULL,
            used_at       DATETIME DEFAULT NULL,
            created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uq_password_resets_token (token_hash),
            KEY idx_password_resets_user (utilizador_id),
            CONSTRAINT fk_password_resets_user FOREIGN KEY (utilizador_id)
                REFERENCES utilizadores (id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
}

// URL base do site (SITE_URL se estiver definido, senão deduzido do pedido)
function site_base_url(): string
{
    if (SITE_URL !== '') {
        return rtrim(SITE_URL, '/');
    }
    $https  = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $folder = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    return ($https ? 'https' : 'http') . '://' . $host . $folder;
}
