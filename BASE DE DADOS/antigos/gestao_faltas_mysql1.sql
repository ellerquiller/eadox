-- =========================================================
-- BASE DE DADOS DE GESTÃO DE FALTAS ESCOLARES
-- MySQL 8 / MariaDB 10.2+ (phpMyAdmin)
-- =========================================================

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS notificacoes;
DROP TABLE IF EXISTS justificacoes;
DROP TABLE IF EXISTS faltas;
DROP TABLE IF EXISTS disciplinas;
DROP TABLE IF EXISTS alunos;
DROP TABLE IF EXISTS turmas;
DROP TABLE IF EXISTS docentes;
DROP TABLE IF EXISTS utilizadores;

SET FOREIGN_KEY_CHECKS = 1;

-- =========================================================
-- UTILIZADORES
-- =========================================================
CREATE TABLE utilizadores (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome            VARCHAR(150) NOT NULL,
    email           VARCHAR(255) NOT NULL,
    password_hash   VARCHAR(255) NOT NULL,
    perfil          VARCHAR(30) NOT NULL DEFAULT 'aluno',
    estado          VARCHAR(20) NOT NULL DEFAULT 'ativo',
    CONSTRAINT pk_utilizadores PRIMARY KEY (id),
    CONSTRAINT uq_utilizadores_email UNIQUE (email),
    CONSTRAINT ck_utilizadores_perfil
        CHECK (perfil IN ('administrador', 'docente', 'aluno', 'funcionario')),
    CONSTRAINT ck_utilizadores_estado
        CHECK (estado IN ('ativo', 'inativo', 'bloqueado'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- DOCENTES
-- =========================================================
CREATE TABLE docentes (
    id                    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    utilizador_id         BIGINT UNSIGNED NOT NULL,
    numero_mecanografico  VARCHAR(50) NOT NULL,
    especialidade         VARCHAR(150) NULL,
    ativo                 BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT pk_docentes PRIMARY KEY (id),
    CONSTRAINT uq_docentes_utilizador UNIQUE (utilizador_id),
    CONSTRAINT uq_docentes_numero UNIQUE (numero_mecanografico),
    CONSTRAINT fk_docentes_utilizador
        FOREIGN KEY (utilizador_id)
        REFERENCES utilizadores (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- TURMAS
-- =========================================================
CREATE TABLE turmas (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(100) NOT NULL,
    ano_letivo  VARCHAR(20) NOT NULL,
    diretor_id  BIGINT UNSIGNED NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_turmas PRIMARY KEY (id),
    CONSTRAINT uq_turmas_nome_ano UNIQUE (nome, ano_letivo),
    CONSTRAINT fk_turmas_diretor
        FOREIGN KEY (diretor_id)
        REFERENCES docentes (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- ALUNOS
-- =========================================================
CREATE TABLE alunos (
    id                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    utilizador_id     BIGINT UNSIGNED NOT NULL,
    numero_aluno      VARCHAR(50) NOT NULL,
    data_nascimento   DATE NULL,
    turma_id          BIGINT UNSIGNED NOT NULL,
    CONSTRAINT pk_alunos PRIMARY KEY (id),
    CONSTRAINT uq_alunos_utilizador UNIQUE (utilizador_id),
    CONSTRAINT uq_alunos_numero UNIQUE (numero_aluno),
    CONSTRAINT fk_alunos_utilizador
        FOREIGN KEY (utilizador_id)
        REFERENCES utilizadores (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_alunos_turma
        FOREIGN KEY (turma_id)
        REFERENCES turmas (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- DISCIPLINAS
-- =========================================================
CREATE TABLE disciplinas (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(150) NOT NULL,
    codigo      VARCHAR(30) NOT NULL,
    turma_id    BIGINT UNSIGNED NOT NULL,
    docente_id  BIGINT UNSIGNED NOT NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_disciplinas PRIMARY KEY (id),
    CONSTRAINT uq_disciplinas_codigo UNIQUE (codigo),
    CONSTRAINT fk_disciplinas_turma
        FOREIGN KEY (turma_id)
        REFERENCES turmas (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_disciplinas_docente
        FOREIGN KEY (docente_id)
        REFERENCES docentes (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- FALTAS
-- =========================================================
CREATE TABLE faltas (
    id                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    aluno_id          BIGINT UNSIGNED NOT NULL,
    disciplina_id     BIGINT UNSIGNED NOT NULL,
    registado_por_id  BIGINT UNSIGNED NOT NULL,
    data_falta        DATE NOT NULL,
    tipo              VARCHAR(30) NOT NULL DEFAULT 'injustificada',
    estado            VARCHAR(30) NOT NULL DEFAULT 'pendente',
    observacoes       TEXT NULL,
    created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_faltas PRIMARY KEY (id),
    CONSTRAINT fk_faltas_aluno
        FOREIGN KEY (aluno_id)
        REFERENCES alunos (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_faltas_disciplina
        FOREIGN KEY (disciplina_id)
        REFERENCES disciplinas (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_faltas_registado_por
        FOREIGN KEY (registado_por_id)
        REFERENCES docentes (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT ck_faltas_tipo
        CHECK (tipo IN ('justificada', 'injustificada', 'atraso')),
    CONSTRAINT ck_faltas_estado
        CHECK (estado IN ('pendente', 'justificada', 'rejeitada'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- JUSTIFICAÇÕES
-- =========================================================
CREATE TABLE justificacoes (
    id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    falta_id       BIGINT UNSIGNED NOT NULL,
    aluno_id       BIGINT UNSIGNED NOT NULL,
    documento_url  TEXT NULL,
    motivo         TEXT NOT NULL,
    estado         VARCHAR(30) NOT NULL DEFAULT 'pendente',
    avaliado_por   BIGINT UNSIGNED NULL,
    avaliado_em    TIMESTAMP NULL DEFAULT NULL,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_justificacoes PRIMARY KEY (id),
    CONSTRAINT fk_justificacoes_falta
        FOREIGN KEY (falta_id)
        REFERENCES faltas (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_justificacoes_aluno
        FOREIGN KEY (aluno_id)
        REFERENCES alunos (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_justificacoes_avaliado_por
        FOREIGN KEY (avaliado_por)
        REFERENCES utilizadores (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,
    CONSTRAINT ck_justificacoes_estado
        CHECK (estado IN ('pendente', 'aprovada', 'rejeitada'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- NOTIFICAÇÕES
-- =========================================================
CREATE TABLE notificacoes (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    utilizador_id   BIGINT UNSIGNED NOT NULL,
    falta_id        BIGINT UNSIGNED NULL,
    tipo            VARCHAR(50) NOT NULL,
    mensagem        TEXT NOT NULL,
    lida            BOOLEAN NOT NULL DEFAULT FALSE,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_notificacoes PRIMARY KEY (id),
    CONSTRAINT fk_notificacoes_utilizador
        FOREIGN KEY (utilizador_id)
        REFERENCES utilizadores (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_notificacoes_falta
        FOREIGN KEY (falta_id)
        REFERENCES faltas (id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- ÍNDICES
-- No MySQL/InnoDB as chaves estrangeiras já criam índice automaticamente,
-- por isso só ficam aqui os índices extra para consultas frequentes.
-- =========================================================
CREATE INDEX idx_faltas_data
    ON faltas (data_falta);

CREATE INDEX idx_faltas_estado
    ON faltas (estado);

CREATE INDEX idx_notificacoes_utilizador_lida
    ON notificacoes (utilizador_id, lida);
