-- =========================================================
-- EADOX | Migração: aprovação de registos de alunos pelos docentes
-- MySQL 8 / MariaDB 10.4+ (XAMPP + phpMyAdmin)
--
-- Aplica-se a bases de dados já criadas com eadox_v2.sql.
-- Não apaga dados. Em bases novas, importa apenas eadox_v2.sql.
-- =========================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS pedidos_registo (
    id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome           VARCHAR(150) NOT NULL,
    email          VARCHAR(255) NOT NULL,
    password_hash  VARCHAR(255) NOT NULL,
    turma_id       BIGINT UNSIGNED NOT NULL,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_pedidos_registo PRIMARY KEY (id),
    CONSTRAINT uq_pedidos_registo_email UNIQUE (email),
    CONSTRAINT fk_pedidos_registo_turma FOREIGN KEY (turma_id) REFERENCES turmas (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_pedidos_registo_turma (turma_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
