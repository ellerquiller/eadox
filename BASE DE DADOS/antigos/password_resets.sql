-- =========================================================
-- Recuperação de palavra-passe ("Forgot your password?")
-- O site cria esta tabela sozinho se não existir; este ficheiro
-- serve para a criares à mão no phpMyAdmin, se preferires.
-- Só guarda o hash (SHA-256) do token, nunca o token em si.
-- =========================================================
CREATE TABLE IF NOT EXISTS password_resets (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
