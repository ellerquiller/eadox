-- =========================================================
-- EADOX  |  Área de direção (migração)
-- Para bases de dados já criadas com eadox_v2.sql.
-- Corre este ficheiro UMA vez no phpMyAdmin. Não apaga dados.
--
-- Cria o perfil `diretor`, a tabela `diretores` e a conta de
-- demonstração jane.patterson@escola.pt (palavra-passe: eadox1234).
-- =========================================================

SET NAMES utf8mb4;

-- 1) Permitir o perfil 'diretor'
-- (MySQL anterior a 8.0.19: usar DROP CHECK em vez de DROP CONSTRAINT)
ALTER TABLE utilizadores DROP CONSTRAINT ck_utilizadores_perfil;
ALTER TABLE utilizadores ADD CONSTRAINT ck_utilizadores_perfil
    CHECK (perfil IN ('administrador', 'diretor', 'docente', 'aluno', 'funcionario'));

-- 2) Tabela da direção
CREATE TABLE IF NOT EXISTS diretores (
    id                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    utilizador_id       BIGINT UNSIGNED NOT NULL,
    numero_funcionario  VARCHAR(50) NOT NULL,
    escola              VARCHAR(150) NULL,
    ativo               BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT pk_diretores PRIMARY KEY (id),
    CONSTRAINT uq_diretores_utilizador UNIQUE (utilizador_id),
    CONSTRAINT uq_diretores_numero UNIQUE (numero_funcionario),
    CONSTRAINT fk_diretores_utilizador FOREIGN KEY (utilizador_id) REFERENCES utilizadores (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) Conta de demonstração
INSERT INTO utilizadores (nome, email, password_hash, perfil, estado)
SELECT 'Jane Patterson', 'jane.patterson@escola.pt',
       '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'diretor', 'ativo'
 WHERE NOT EXISTS (SELECT 1 FROM utilizadores WHERE email = 'jane.patterson@escola.pt');

INSERT INTO diretores (utilizador_id, numero_funcionario, escola, ativo)
SELECT u.id, '10001', 'Escola Secundária de Namur', 1
  FROM utilizadores u
 WHERE u.email = 'jane.patterson@escola.pt'
   AND NOT EXISTS (SELECT 1 FROM diretores d WHERE d.utilizador_id = u.id);
