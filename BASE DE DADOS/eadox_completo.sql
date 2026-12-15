-- =========================================================
-- EADOX | Base de dados completa (esquema + dados atuais)
-- MySQL 8 / MariaDB 10.4+ (XAMPP + phpMyAdmin)
--
-- Ficheiro único para importar numa base de dados chamada `eadox`.
-- ATENÇÃO: este ficheiro APAGA e volta a criar todas as tabelas.
--
-- Inclui todas as tabelas da aplicação (incluindo password_resets)
-- e os dados de demonstração atuais. Todas as contas de demonstração
-- usam a palavra-passe eadox1234 (admin@escola.pt incluído).
-- =========================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS pedidos_registo;
DROP TABLE IF EXISTS diretores;
DROP TABLE IF EXISTS contactos;
DROP TABLE IF EXISTS notificacoes;
DROP TABLE IF EXISTS justificacoes;
DROP TABLE IF EXISTS faltas;
DROP TABLE IF EXISTS aulas_registadas;
DROP TABLE IF EXISTS horarios;
DROP TABLE IF EXISTS disciplinas;
DROP TABLE IF EXISTS alunos;
DROP TABLE IF EXISTS turmas;
DROP TABLE IF EXISTS docentes;
DROP TABLE IF EXISTS utilizadores;

SET FOREIGN_KEY_CHECKS = 1;

START TRANSACTION;

-- ---------------------------------------------------------
-- Tabela: utilizadores
-- ---------------------------------------------------------
CREATE TABLE utilizadores (
    id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome           VARCHAR(150) NOT NULL,
    email          VARCHAR(255) NOT NULL,
    password_hash  VARCHAR(255) NOT NULL,
    perfil         VARCHAR(30)  NOT NULL DEFAULT 'aluno',
    estado         VARCHAR(20)  NOT NULL DEFAULT 'ativo',
    foto           VARCHAR(255) NULL,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_utilizadores PRIMARY KEY (id),
    CONSTRAINT uq_utilizadores_email UNIQUE (email),
    CONSTRAINT ck_utilizadores_perfil CHECK (perfil IN ('administrador', 'diretor', 'docente', 'aluno', 'funcionario')),
    CONSTRAINT ck_utilizadores_estado CHECK (estado IN ('ativo', 'inativo', 'bloqueado'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Tabela: docentes
-- ---------------------------------------------------------
CREATE TABLE docentes (
    id                    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    utilizador_id         BIGINT UNSIGNED NOT NULL,
    numero_mecanografico  VARCHAR(50) NOT NULL,
    especialidade         VARCHAR(150) NULL,
    ativo                 BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT pk_docentes PRIMARY KEY (id),
    CONSTRAINT uq_docentes_utilizador UNIQUE (utilizador_id),
    CONSTRAINT uq_docentes_numero UNIQUE (numero_mecanografico),
    CONSTRAINT fk_docentes_utilizador FOREIGN KEY (utilizador_id) REFERENCES utilizadores (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Tabela: diretores
-- ---------------------------------------------------------
CREATE TABLE diretores (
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

-- ---------------------------------------------------------
-- Tabela: turmas
-- ---------------------------------------------------------
CREATE TABLE turmas (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(100) NOT NULL,
    ano_letivo  VARCHAR(20)  NOT NULL,
    diretor_id  BIGINT UNSIGNED NULL,
    curso       VARCHAR(100) NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_turmas PRIMARY KEY (id),
    CONSTRAINT uq_turmas_nome_ano UNIQUE (nome, ano_letivo),
    CONSTRAINT fk_turmas_diretor FOREIGN KEY (diretor_id) REFERENCES docentes (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Tabela: pedidos_registo
-- ---------------------------------------------------------
CREATE TABLE pedidos_registo (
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

-- ---------------------------------------------------------
-- Tabela: alunos
-- ---------------------------------------------------------
CREATE TABLE alunos (
    id               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    utilizador_id    BIGINT UNSIGNED NOT NULL,
    numero_aluno     VARCHAR(50) NOT NULL,
    data_nascimento  DATE NULL,
    turma_id         BIGINT UNSIGNED NULL,
    CONSTRAINT pk_alunos PRIMARY KEY (id),
    CONSTRAINT uq_alunos_utilizador UNIQUE (utilizador_id),
    CONSTRAINT uq_alunos_numero UNIQUE (numero_aluno),
    CONSTRAINT fk_alunos_utilizador FOREIGN KEY (utilizador_id) REFERENCES utilizadores (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_alunos_turma FOREIGN KEY (turma_id) REFERENCES turmas (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Tabela: disciplinas
-- ---------------------------------------------------------
CREATE TABLE disciplinas (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(150) NOT NULL,
    codigo      VARCHAR(30)  NOT NULL,
    turma_id    BIGINT UNSIGNED NOT NULL,
    docente_id  BIGINT UNSIGNED NOT NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_disciplinas PRIMARY KEY (id),
    CONSTRAINT uq_disciplinas_codigo UNIQUE (codigo),
    CONSTRAINT fk_disciplinas_turma FOREIGN KEY (turma_id) REFERENCES turmas (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_disciplinas_docente FOREIGN KEY (docente_id) REFERENCES docentes (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Tabela: horarios
-- ---------------------------------------------------------
CREATE TABLE horarios (
    id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    disciplina_id BIGINT UNSIGNED NOT NULL,
    dia_semana    TINYINT UNSIGNED NOT NULL,
    hora_inicio   TIME NOT NULL,
    hora_fim      TIME NOT NULL,
    sala          VARCHAR(30) NOT NULL,
    CONSTRAINT pk_horarios PRIMARY KEY (id),
    CONSTRAINT fk_horarios_disciplina FOREIGN KEY (disciplina_id) REFERENCES disciplinas (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT ck_horarios_dia CHECK (dia_semana BETWEEN 1 AND 7),
    CONSTRAINT ck_horarios_horas CHECK (hora_fim > hora_inicio),
    INDEX idx_horarios_dia (dia_semana, hora_inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Tabela: aulas_registadas
-- ---------------------------------------------------------
CREATE TABLE aulas_registadas (
    id                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    horario_id        BIGINT UNSIGNED NOT NULL,
    data_aula         DATE NOT NULL,
    registado_por_id  BIGINT UNSIGNED NOT NULL,
    created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_aulas_registadas PRIMARY KEY (id),
    CONSTRAINT uq_aulas_horario_data UNIQUE (horario_id, data_aula),
    CONSTRAINT fk_aulas_horario FOREIGN KEY (horario_id) REFERENCES horarios (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_aulas_docente FOREIGN KEY (registado_por_id) REFERENCES docentes (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_aulas_data (data_aula)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Tabela: faltas
-- ---------------------------------------------------------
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
    horario_id        BIGINT UNSIGNED NULL,
    CONSTRAINT pk_faltas PRIMARY KEY (id),
    CONSTRAINT uq_faltas_aula UNIQUE (aluno_id, horario_id, data_falta),
    CONSTRAINT fk_faltas_aluno FOREIGN KEY (aluno_id) REFERENCES alunos (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_faltas_disciplina FOREIGN KEY (disciplina_id) REFERENCES disciplinas (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_faltas_registado_por FOREIGN KEY (registado_por_id) REFERENCES docentes (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_faltas_horario FOREIGN KEY (horario_id) REFERENCES horarios (id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT ck_faltas_tipo CHECK (tipo IN ('justificada', 'injustificada', 'atraso')),
    CONSTRAINT ck_faltas_estado CHECK (estado IN ('pendente', 'justificada', 'rejeitada')),
    INDEX idx_faltas_data (data_falta),
    INDEX idx_faltas_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Tabela: justificacoes
-- ---------------------------------------------------------
CREATE TABLE justificacoes (
    id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    falta_id       BIGINT UNSIGNED NOT NULL,
    aluno_id       BIGINT UNSIGNED NOT NULL,
    documento_url  TEXT NULL,
    motivo         TEXT NOT NULL,
    estado         VARCHAR(30) NOT NULL DEFAULT 'pendente',
    avaliado_por   BIGINT UNSIGNED NULL,
    avaliado_em    TIMESTAMP NULL DEFAULT NULL,
    motivo_rejeicao VARCHAR(500) NULL,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_justificacoes PRIMARY KEY (id),
    CONSTRAINT fk_justificacoes_falta FOREIGN KEY (falta_id) REFERENCES faltas (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_justificacoes_aluno FOREIGN KEY (aluno_id) REFERENCES alunos (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_justificacoes_avaliado_por FOREIGN KEY (avaliado_por) REFERENCES utilizadores (id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT ck_justificacoes_estado CHECK (estado IN ('pendente', 'aprovada', 'rejeitada')),
    INDEX idx_justificacoes_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Tabela: notificacoes
-- ---------------------------------------------------------
CREATE TABLE notificacoes (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    utilizador_id   BIGINT UNSIGNED NOT NULL,
    falta_id        BIGINT UNSIGNED NULL,
    tipo            VARCHAR(50) NOT NULL,
    mensagem        TEXT NOT NULL,
    lida            BOOLEAN NOT NULL DEFAULT FALSE,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_notificacoes PRIMARY KEY (id),
    CONSTRAINT fk_notificacoes_utilizador FOREIGN KEY (utilizador_id) REFERENCES utilizadores (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_notificacoes_falta FOREIGN KEY (falta_id) REFERENCES faltas (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_notificacoes_utilizador_lida (utilizador_id, lida)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Tabela: contactos
-- ---------------------------------------------------------
CREATE TABLE contactos (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(150) NOT NULL,
    email       VARCHAR(255) NOT NULL,
    plano       VARCHAR(30)  NULL,
    mensagem    TEXT NOT NULL,
    lido        BOOLEAN NOT NULL DEFAULT FALSE,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_contactos PRIMARY KEY (id),
    CONSTRAINT ck_contactos_plano CHECK (plano IS NULL OR plano IN ('classroom', 'school'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Tabela: password_resets
-- ---------------------------------------------------------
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

-- =========================================================
-- DADOS ATUAIS  (palavra-passe de todas as contas: eadox1234)
-- =========================================================

INSERT INTO `utilizadores` (`id`, `nome`, `email`, `password_hash`, `perfil`, `estado`, `foto`, `created_at`) VALUES
(1, 'Ana Ferreira', 'admin@escola.pt', '$2y$10$Uz/xZwu7OHOhlvPodBnFUu79iBmasD3i6wXEGI.o0dqSFTWkfP03m', 'administrador', 'ativo', NULL, '2026-12-10 09:46:28'),
(2, 'Carlos Mendes', 'carlos.mendes@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'docente', 'ativo', NULL, '2026-12-10 09:46:28'),
(3, 'Marta Silva', 'marta.silva@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'docente', 'ativo', NULL, '2026-12-10 09:46:28'),
(4, 'Rui Costa', 'rui.costa@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'docente', 'ativo', NULL, '2026-12-10 09:46:28'),
(5, 'João Santos', 'joao.santos@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(6, 'Beatriz Lopes', 'beatriz.lopes@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(7, 'Tiago Pereira', 'tiago.pereira@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(8, 'Inês Rodrigues', 'ines.rodrigues@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(9, 'Miguel Alves', 'miguel.alves@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(10, 'Sofia Martins', 'sofia.martins@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(11, 'Jane Patterson', 'jane.patterson@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'diretor', 'ativo', NULL, '2026-12-10 09:46:28'),
(12, 'Helena Duarte', 'helena.duarte@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'docente', 'ativo', NULL, '2026-12-10 09:46:28'),
(13, 'Pedro Nunes', 'pedro.nunes@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'docente', 'ativo', NULL, '2026-12-10 09:46:28'),
(14, 'Lara Pinto', 'lara.pinto@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(15, 'Duarte Matos', 'duarte.matos@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(16, 'Eva Carvalho', 'eva.carvalho@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(17, 'Nuno Barbosa', 'nuno.barbosa@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(18, 'Alice Teixeira', 'alice.teixeira@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(19, 'Bruno Azevedo', 'bruno.azevedo@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(20, 'Clara Moreira', 'clara.moreira@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(21, 'Daniel Rocha', 'daniel.rocha@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(22, 'Ema Farias', 'ema.farias@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28'),
(23, 'Secretaria', 'secretaria@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'funcionario', 'ativo', NULL, '2026-12-10 09:46:28');

INSERT INTO `docentes` (`id`, `utilizador_id`, `numero_mecanografico`, `especialidade`, `ativo`) VALUES
(1, 2, 'D001', 'Matemática', 1),
(2, 3, 'D002', 'Português e Inglês', 1),
(3, 4, 'D003', 'Informática', 1),
(4, 11, 'D004', 'Direção e TIC', 1),
(5, 12, 'D005', 'Ciências e Biologia', 1),
(6, 13, 'D006', 'Economia e Contabilidade', 1);

INSERT INTO `diretores` (`id`, `utilizador_id`, `numero_funcionario`, `escola`, `ativo`) VALUES
(1, 11, '10001', 'Escola Secundária de Namur', 1);

INSERT INTO `turmas` (`id`, `nome`, `ano_letivo`, `diretor_id`, `curso`, `created_at`) VALUES
(1, '10.º A', '2026/2027', 1, 'Informática', '2026-12-10 09:46:28'),
(2, '11.º B', '2026/2027', 3, 'Informática', '2026-12-10 09:46:28'),
(3, '10.º B', '2026/2027', 4, 'Ciências e Tecnologias', '2026-12-10 09:46:28'),
(4, '11.º A', '2026/2027', 5, 'Gestão e Economia', '2026-12-10 09:46:28'),
(5, '12.º A', '2026/2027', 6, 'Artes Visuais', '2026-12-10 09:46:28');

INSERT INTO `pedidos_registo` (`id`, `nome`, `email`, `password_hash`, `turma_id`, `created_at`) VALUES
(1, 'Leonor Gomes', 'leonor.gomes@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 1, '2026-12-10 09:46:28');

INSERT INTO `alunos` (`id`, `utilizador_id`, `numero_aluno`, `data_nascimento`, `turma_id`) VALUES
(1, 5, 'A2026001', '2010-03-14', 1),
(2, 6, 'A2026002', '2010-07-02', 1),
(3, 7, 'A2026003', '2010-11-21', 1),
(4, 8, 'A2026004', '2009-05-09', 2),
(5, 9, 'A2026005', '2009-09-30', 2),
(6, 10, 'A2026006', '2009-12-17', 2),
(7, 14, 'A2026007', '2010-01-19', 3),
(8, 15, 'A2026008', '2010-04-27', 3),
(9, 16, 'A2026009', '2010-08-03', 3),
(10, 17, 'A2026010', '2009-02-11', 4),
(11, 18, 'A2026011', '2009-06-25', 4),
(12, 19, 'A2026012', '2009-10-08', 4),
(13, 20, 'A2026013', '2008-03-30', 5),
(14, 21, 'A2026014', '2008-07-14', 5),
(15, 22, 'A2026015', '2008-11-05', 5);

INSERT INTO `disciplinas` (`id`, `nome`, `codigo`, `turma_id`, `docente_id`, `created_at`) VALUES
(1, 'Matemática A', 'MAT-10A', 1, 1, '2026-12-10 09:46:28'),
(2, 'Português', 'PORT-10A', 1, 2, '2026-12-10 09:46:28'),
(3, 'Programação', 'PROG-11B', 2, 3, '2026-12-10 09:46:28'),
(4, 'Matemática B', 'MAT-11B', 2, 1, '2026-12-10 09:46:28'),
(5, 'Inglês', 'ING-10A', 1, 2, '2026-12-10 09:46:28'),
(6, 'Informática', 'INF-10A', 1, 3, '2026-12-10 09:46:28'),
(7, 'Inglês', 'ING-11B', 2, 2, '2026-12-10 09:46:28'),
(8, 'Ciências Naturais', 'CN-10B', 3, 5, '2026-12-10 09:46:28'),
(9, 'Física e Química', 'FQ-10B', 3, 5, '2026-12-10 09:46:28'),
(10, 'TIC', 'TIC-10B', 3, 4, '2026-12-10 09:46:28'),
(11, 'Economia', 'ECO-11A', 4, 6, '2026-12-10 09:46:28'),
(12, 'Contabilidade', 'CONT-11A', 4, 5, '2026-12-10 09:46:28'),
(13, 'Matemática A', 'MAT-11A', 4, 1, '2026-12-10 09:46:28'),
(14, 'História da Arte', 'HART-12A', 5, 6, '2026-12-10 09:46:28'),
(15, 'Desenho', 'DES-12A', 5, 3, '2026-12-10 09:46:28'),
(16, 'Português', 'PORT-12A', 5, 2, '2026-12-10 09:46:28');

INSERT INTO `horarios` (`id`, `disciplina_id`, `dia_semana`, `hora_inicio`, `hora_fim`, `sala`) VALUES
(1, 1, 1, '10:30:00', '11:50:00', 'A11'),
(2, 1, 2, '09:00:00', '11:50:00', 'A11'),
(3, 1, 3, '09:00:00', '10:20:00', 'A11'),
(4, 2, 1, '09:00:00', '10:20:00', 'A23'),
(5, 2, 3, '10:30:00', '11:50:00', 'A23'),
(6, 2, 5, '09:00:00', '10:20:00', 'A23'),
(7, 5, 3, '13:30:00', '14:50:00', 'A12'),
(8, 5, 4, '09:00:00', '10:20:00', 'A12'),
(9, 5, 5, '10:30:00', '11:50:00', 'A12'),
(10, 6, 1, '13:30:00', '16:20:00', 'C04'),
(11, 6, 2, '13:30:00', '16:20:00', 'C04'),
(12, 6, 4, '13:30:00', '16:20:00', 'C04'),
(13, 3, 1, '09:00:00', '11:50:00', 'C07'),
(14, 3, 3, '13:30:00', '16:20:00', 'C07'),
(15, 3, 5, '13:30:00', '14:50:00', 'C07'),
(16, 4, 1, '13:30:00', '14:50:00', 'A11'),
(17, 4, 2, '13:30:00', '14:50:00', 'A11'),
(18, 4, 4, '09:00:00', '11:50:00', 'A11'),
(19, 7, 2, '09:00:00', '10:20:00', 'A14'),
(20, 7, 4, '15:00:00', '16:20:00', 'A14'),
(21, 8, 1, '09:00:00', '10:20:00', 'B12'),
(22, 8, 3, '10:30:00', '11:50:00', 'B12'),
(23, 9, 2, '09:00:00', '10:20:00', 'B13'),
(24, 9, 4, '13:30:00', '14:50:00', 'B13'),
(25, 10, 1, '13:30:00', '15:00:00', 'C05'),
(26, 10, 5, '10:30:00', '11:50:00', 'C05'),
(27, 11, 2, '10:30:00', '11:50:00', 'D01'),
(28, 11, 4, '09:00:00', '10:20:00', 'D01'),
(29, 12, 3, '09:00:00', '10:20:00', 'D02'),
(30, 12, 5, '13:30:00', '14:50:00', 'D02'),
(31, 13, 1, '10:30:00', '11:50:00', 'A11'),
(32, 13, 3, '13:30:00', '14:50:00', 'A11'),
(33, 14, 2, '13:30:00', '14:50:00', 'E01'),
(34, 14, 4, '10:30:00', '11:50:00', 'E01'),
(35, 15, 3, '15:00:00', '16:20:00', 'E02'),
(36, 15, 5, '09:00:00', '10:20:00', 'E02'),
(37, 16, 1, '09:00:00', '10:20:00', 'A23'),
(38, 16, 4, '13:30:00', '14:50:00', 'A23');

INSERT INTO `aulas_registadas` (`id`, `horario_id`, `data_aula`, `registado_por_id`, `created_at`) VALUES
(1, 1, '2026-09-14', 1, '2026-09-14 17:05:00'),
(2, 4, '2026-09-14', 2, '2026-09-14 17:05:00'),
(3, 10, '2026-09-14', 3, '2026-09-14 17:05:00'),
(4, 13, '2026-09-14', 3, '2026-09-14 17:05:00'),
(5, 16, '2026-09-14', 1, '2026-09-14 17:05:00'),
(6, 2, '2026-09-15', 1, '2026-09-15 17:05:00'),
(7, 11, '2026-09-15', 3, '2026-09-15 17:05:00'),
(8, 17, '2026-09-15', 1, '2026-09-15 17:05:00'),
(9, 19, '2026-09-15', 2, '2026-09-15 17:05:00'),
(10, 3, '2026-09-16', 1, '2026-09-16 17:05:00'),
(11, 5, '2026-09-16', 2, '2026-09-16 17:05:00'),
(12, 7, '2026-09-16', 2, '2026-09-16 17:05:00'),
(13, 14, '2026-09-16', 3, '2026-09-16 17:05:00'),
(14, 8, '2026-09-17', 2, '2026-09-17 17:05:00'),
(15, 12, '2026-09-17', 3, '2026-09-17 17:05:00'),
(16, 18, '2026-09-17', 1, '2026-09-17 17:05:00'),
(17, 20, '2026-09-17', 2, '2026-09-17 17:05:00'),
(18, 6, '2026-09-18', 2, '2026-09-18 17:05:00'),
(19, 9, '2026-09-18', 2, '2026-09-18 17:05:00'),
(20, 15, '2026-09-18', 3, '2026-09-18 17:05:00'),
(21, 1, '2026-09-21', 1, '2026-09-21 17:05:00'),
(22, 4, '2026-09-21', 2, '2026-09-21 17:05:00'),
(23, 10, '2026-09-21', 3, '2026-09-21 17:05:00'),
(24, 13, '2026-09-21', 3, '2026-09-21 17:05:00'),
(25, 16, '2026-09-21', 1, '2026-09-21 17:05:00'),
(26, 2, '2026-09-22', 1, '2026-09-22 17:05:00'),
(27, 11, '2026-09-22', 3, '2026-09-22 17:05:00'),
(28, 17, '2026-09-22', 1, '2026-09-22 17:05:00'),
(29, 19, '2026-09-22', 2, '2026-09-22 17:05:00'),
(30, 3, '2026-09-23', 1, '2026-09-23 17:05:00'),
(31, 5, '2026-09-23', 2, '2026-09-23 17:05:00'),
(32, 7, '2026-09-23', 2, '2026-09-23 17:05:00'),
(33, 14, '2026-09-23', 3, '2026-09-23 17:05:00'),
(34, 8, '2026-09-24', 2, '2026-09-24 17:05:00'),
(35, 12, '2026-09-24', 3, '2026-09-24 17:05:00'),
(36, 18, '2026-09-24', 1, '2026-09-24 17:05:00'),
(37, 20, '2026-09-24', 2, '2026-09-24 17:05:00'),
(38, 6, '2026-09-25', 2, '2026-09-25 17:05:00'),
(39, 9, '2026-09-25', 2, '2026-09-25 17:05:00'),
(40, 15, '2026-09-25', 3, '2026-09-25 17:05:00'),
(41, 1, '2026-09-28', 1, '2026-09-28 17:05:00'),
(42, 4, '2026-09-28', 2, '2026-09-28 17:05:00'),
(43, 10, '2026-09-28', 3, '2026-09-28 17:05:00'),
(44, 13, '2026-09-28', 3, '2026-09-28 17:05:00'),
(45, 16, '2026-09-28', 1, '2026-09-28 17:05:00'),
(46, 2, '2026-09-29', 1, '2026-09-29 17:05:00'),
(47, 11, '2026-09-29', 3, '2026-09-29 17:05:00'),
(48, 17, '2026-09-29', 1, '2026-09-29 17:05:00'),
(49, 19, '2026-09-29', 2, '2026-09-29 17:05:00'),
(50, 3, '2026-09-30', 1, '2026-09-30 17:05:00'),
(51, 5, '2026-09-30', 2, '2026-09-30 17:05:00'),
(52, 7, '2026-09-30', 2, '2026-09-30 17:05:00'),
(53, 14, '2026-09-30', 3, '2026-09-30 17:05:00'),
(54, 8, '2026-10-01', 2, '2026-10-01 17:05:00'),
(55, 12, '2026-10-01', 3, '2026-10-01 17:05:00'),
(56, 18, '2026-10-01', 1, '2026-10-01 17:05:00'),
(57, 20, '2026-10-01', 2, '2026-10-01 17:05:00'),
(58, 6, '2026-10-02', 2, '2026-10-02 17:05:00'),
(59, 9, '2026-10-02', 2, '2026-10-02 17:05:00'),
(60, 15, '2026-10-02', 3, '2026-10-02 17:05:00'),
(61, 1, '2026-10-05', 1, '2026-10-05 17:05:00'),
(62, 4, '2026-10-05', 2, '2026-10-05 17:05:00'),
(63, 10, '2026-10-05', 3, '2026-10-05 17:05:00'),
(64, 13, '2026-10-05', 3, '2026-10-05 17:05:00'),
(65, 16, '2026-10-05', 1, '2026-10-05 17:05:00'),
(66, 2, '2026-10-06', 1, '2026-10-06 17:05:00'),
(67, 11, '2026-10-06', 3, '2026-10-06 17:05:00'),
(68, 17, '2026-10-06', 1, '2026-10-06 17:05:00'),
(69, 19, '2026-10-06', 2, '2026-10-06 17:05:00'),
(70, 3, '2026-10-07', 1, '2026-10-07 17:05:00'),
(71, 5, '2026-10-07', 2, '2026-10-07 17:05:00'),
(72, 7, '2026-10-07', 2, '2026-10-07 17:05:00'),
(73, 14, '2026-10-07', 3, '2026-10-07 17:05:00'),
(74, 8, '2026-10-08', 2, '2026-10-08 17:05:00'),
(75, 12, '2026-10-08', 3, '2026-10-08 17:05:00'),
(76, 18, '2026-10-08', 1, '2026-10-08 17:05:00'),
(77, 20, '2026-10-08', 2, '2026-10-08 17:05:00'),
(78, 6, '2026-10-09', 2, '2026-10-09 17:05:00'),
(79, 9, '2026-10-09', 2, '2026-10-09 17:05:00'),
(80, 15, '2026-10-09', 3, '2026-10-09 17:05:00'),
(81, 1, '2026-10-12', 1, '2026-10-12 17:05:00'),
(82, 4, '2026-10-12', 2, '2026-10-12 17:05:00'),
(83, 10, '2026-10-12', 3, '2026-10-12 17:05:00'),
(84, 13, '2026-10-12', 3, '2026-10-12 17:05:00'),
(85, 16, '2026-10-12', 1, '2026-10-12 17:05:00'),
(86, 2, '2026-10-13', 1, '2026-10-13 17:05:00'),
(87, 11, '2026-10-13', 3, '2026-10-13 17:05:00'),
(88, 17, '2026-10-13', 1, '2026-10-13 17:05:00'),
(89, 19, '2026-10-13', 2, '2026-10-13 17:05:00'),
(90, 3, '2026-10-14', 1, '2026-10-14 17:05:00'),
(91, 5, '2026-10-14', 2, '2026-10-14 17:05:00'),
(92, 7, '2026-10-14', 2, '2026-10-14 17:05:00'),
(93, 14, '2026-10-14', 3, '2026-10-14 17:05:00'),
(94, 8, '2026-10-15', 2, '2026-10-15 17:05:00'),
(95, 12, '2026-10-15', 3, '2026-10-15 17:05:00'),
(96, 18, '2026-10-15', 1, '2026-10-15 17:05:00'),
(97, 20, '2026-10-15', 2, '2026-10-15 17:05:00'),
(98, 6, '2026-10-16', 2, '2026-10-16 17:05:00'),
(99, 9, '2026-10-16', 2, '2026-10-16 17:05:00'),
(100, 15, '2026-10-16', 3, '2026-10-16 17:05:00'),
(101, 1, '2026-10-19', 1, '2026-10-19 17:05:00'),
(102, 4, '2026-10-19', 2, '2026-10-19 17:05:00'),
(103, 10, '2026-10-19', 3, '2026-10-19 17:05:00'),
(104, 13, '2026-10-19', 3, '2026-10-19 17:05:00'),
(105, 16, '2026-10-19', 1, '2026-10-19 17:05:00'),
(106, 2, '2026-10-20', 1, '2026-10-20 17:05:00'),
(107, 11, '2026-10-20', 3, '2026-10-20 17:05:00'),
(108, 17, '2026-10-20', 1, '2026-10-20 17:05:00'),
(109, 19, '2026-10-20', 2, '2026-10-20 17:05:00'),
(110, 3, '2026-10-21', 1, '2026-10-21 17:05:00'),
(111, 5, '2026-10-21', 2, '2026-10-21 17:05:00'),
(112, 7, '2026-10-21', 2, '2026-10-21 17:05:00'),
(113, 14, '2026-10-21', 3, '2026-10-21 17:05:00'),
(114, 21, '2026-09-14', 5, '2026-09-14 17:05:00'),
(115, 25, '2026-09-14', 4, '2026-09-14 17:05:00'),
(116, 31, '2026-09-14', 1, '2026-09-14 17:05:00'),
(117, 37, '2026-09-14', 2, '2026-09-14 17:05:00'),
(118, 23, '2026-09-15', 5, '2026-09-15 17:05:00'),
(119, 27, '2026-09-15', 6, '2026-09-15 17:05:00'),
(120, 28, '2026-09-15', 6, '2026-09-15 17:05:00'),
(121, 33, '2026-09-15', 6, '2026-09-15 17:05:00'),
(122, 22, '2026-09-16', 5, '2026-09-16 17:05:00'),
(123, 29, '2026-09-16', 5, '2026-09-16 17:05:00'),
(124, 32, '2026-09-16', 1, '2026-09-16 17:05:00'),
(125, 35, '2026-09-16', 3, '2026-09-16 17:05:00'),
(126, 24, '2026-09-17', 5, '2026-09-17 17:05:00'),
(127, 34, '2026-09-17', 6, '2026-09-17 17:05:00'),
(128, 38, '2026-09-17', 2, '2026-09-17 17:05:00'),
(129, 26, '2026-09-18', 4, '2026-09-18 17:05:00'),
(130, 30, '2026-09-18', 5, '2026-09-18 17:05:00'),
(131, 36, '2026-09-18', 3, '2026-09-18 17:05:00'),
(132, 21, '2026-09-21', 5, '2026-09-21 17:05:00'),
(133, 25, '2026-09-21', 4, '2026-09-21 17:05:00'),
(134, 31, '2026-09-21', 1, '2026-09-21 17:05:00'),
(135, 37, '2026-09-21', 2, '2026-09-21 17:05:00'),
(136, 23, '2026-09-22', 5, '2026-09-22 17:05:00'),
(137, 27, '2026-09-22', 6, '2026-09-22 17:05:00'),
(138, 28, '2026-09-22', 6, '2026-09-22 17:05:00'),
(139, 33, '2026-09-22', 6, '2026-09-22 17:05:00'),
(140, 22, '2026-09-23', 5, '2026-09-23 17:05:00'),
(141, 29, '2026-09-23', 5, '2026-09-23 17:05:00'),
(142, 32, '2026-09-23', 1, '2026-09-23 17:05:00'),
(143, 35, '2026-09-23', 3, '2026-09-23 17:05:00'),
(144, 24, '2026-09-24', 5, '2026-09-24 17:05:00'),
(145, 34, '2026-09-24', 6, '2026-09-24 17:05:00'),
(146, 38, '2026-09-24', 2, '2026-09-24 17:05:00'),
(147, 26, '2026-09-25', 4, '2026-09-25 17:05:00'),
(148, 30, '2026-09-25', 5, '2026-09-25 17:05:00'),
(149, 36, '2026-09-25', 3, '2026-09-25 17:05:00');

INSERT INTO `faltas` (`id`, `aluno_id`, `disciplina_id`, `registado_por_id`, `data_falta`, `tipo`, `estado`, `observacoes`, `created_at`, `horario_id`) VALUES
(1, 1, 1, 1, '2026-09-14', 'justificada', 'justificada', NULL, '2026-09-14 18:05:00', 1),
(2, 4, 4, 1, '2026-09-14', 'atraso', 'pendente', 'Chegou atrasado à aula.', '2026-09-14 18:05:00', 16),
(3, 1, 6, 3, '2026-09-15', 'injustificada', 'pendente', NULL, '2026-09-15 18:05:00', 11),
(4, 5, 7, 2, '2026-09-15', 'injustificada', 'pendente', NULL, '2026-09-15 18:05:00', 19),
(5, 5, 3, 3, '2026-09-16', 'justificada', 'justificada', NULL, '2026-09-16 18:05:00', 14),
(6, 5, 4, 1, '2026-09-17', 'injustificada', 'pendente', NULL, '2026-09-17 18:05:00', 18),
(7, 6, 4, 1, '2026-09-17', 'justificada', 'justificada', NULL, '2026-09-17 18:05:00', 18),
(8, 5, 7, 2, '2026-09-17', 'injustificada', 'pendente', NULL, '2026-09-17 18:05:00', 20),
(9, 2, 1, 1, '2026-09-22', 'justificada', 'justificada', NULL, '2026-09-22 18:05:00', 2),
(10, 3, 1, 1, '2026-09-22', 'injustificada', 'pendente', 'Não compareceu à aula.', '2026-09-22 18:05:00', 2),
(11, 1, 6, 3, '2026-09-22', 'injustificada', 'rejeitada', NULL, '2026-09-22 18:05:00', 11),
(12, 3, 2, 2, '2026-09-23', 'atraso', 'pendente', 'Chegou atrasado à aula.', '2026-09-23 18:05:00', 5),
(13, 3, 2, 2, '2026-09-25', 'injustificada', 'pendente', NULL, '2026-09-25 18:05:00', 6),
(14, 1, 1, 1, '2026-09-30', 'justificada', 'justificada', NULL, '2026-09-30 18:05:00', 3),
(15, 4, 3, 3, '2026-09-30', 'injustificada', 'pendente', NULL, '2026-09-30 18:05:00', 14),
(16, 6, 3, 3, '2026-09-30', 'justificada', 'justificada', NULL, '2026-09-30 18:05:00', 14),
(17, 2, 5, 2, '2026-10-01', 'atraso', 'pendente', 'Chegou atrasado à aula.', '2026-10-01 18:05:00', 8),
(18, 1, 2, 2, '2026-10-05', 'injustificada', 'pendente', 'Não compareceu à aula.', '2026-10-05 18:05:00', 4),
(19, 3, 2, 2, '2026-10-05', 'atraso', 'pendente', 'Chegou atrasado à aula.', '2026-10-05 18:05:00', 4),
(20, 2, 1, 1, '2026-10-07', 'injustificada', 'pendente', 'Não compareceu à aula.', '2026-10-07 18:05:00', 3),
(21, 3, 1, 1, '2026-10-07', 'justificada', 'justificada', NULL, '2026-10-07 18:05:00', 3),
(22, 4, 3, 3, '2026-10-07', 'injustificada', 'pendente', 'Não compareceu à aula.', '2026-10-07 18:05:00', 14),
(23, 1, 5, 2, '2026-10-08', 'injustificada', 'pendente', NULL, '2026-10-08 18:05:00', 8),
(24, 2, 5, 2, '2026-10-08', 'atraso', 'pendente', 'Chegou atrasado à aula.', '2026-10-08 18:05:00', 8),
(25, 5, 7, 2, '2026-10-08', 'injustificada', 'pendente', NULL, '2026-10-08 18:05:00', 20),
(26, 2, 1, 1, '2026-10-12', 'injustificada', 'pendente', 'Não compareceu à aula.', '2026-10-12 18:05:00', 1),
(27, 2, 2, 2, '2026-10-12', 'justificada', 'justificada', NULL, '2026-10-12 18:05:00', 4),
(28, 2, 6, 3, '2026-10-13', 'atraso', 'pendente', 'Chegou atrasado à aula.', '2026-10-13 18:05:00', 11),
(29, 5, 7, 2, '2026-10-13', 'injustificada', 'pendente', 'Não compareceu à aula.', '2026-10-13 18:05:00', 19),
(30, 1, 5, 2, '2026-10-14', 'justificada', 'justificada', NULL, '2026-10-14 18:05:00', 7),
(31, 1, 6, 3, '2026-10-15', 'injustificada', 'rejeitada', NULL, '2026-10-15 18:05:00', 12),
(32, 6, 4, 1, '2026-10-15', 'justificada', 'justificada', NULL, '2026-10-15 18:05:00', 18),
(33, 1, 2, 2, '2026-10-16', 'injustificada', 'pendente', 'Não compareceu à aula.', '2026-10-16 18:05:00', 6),
(34, 3, 5, 2, '2026-10-16', 'atraso', 'pendente', 'Chegou atrasado à aula.', '2026-10-16 18:05:00', 9),
(35, 1, 2, 2, '2026-10-19', 'injustificada', 'pendente', 'Não compareceu à aula.', '2026-10-19 18:05:00', 4),
(36, 4, 7, 2, '2026-10-20', 'injustificada', 'pendente', 'Não compareceu à aula.', '2026-10-20 18:05:00', 19),
(37, 5, 7, 2, '2026-10-20', 'injustificada', 'pendente', 'Não compareceu à aula.', '2026-10-20 18:05:00', 19);

INSERT INTO `faltas` (`aluno_id`, `disciplina_id`, `registado_por_id`, `data_falta`, `tipo`, `estado`, `observacoes`, `created_at`, `horario_id`) VALUES
(7, 8, 5, '2026-09-14', 'injustificada', 'pendente', NULL, '2026-09-14 18:05:00', 21),
(7, 9, 5, '2026-09-15', 'injustificada', 'pendente', NULL, '2026-09-15 18:05:00', 23),
(7, 10, 4, '2026-09-14', 'injustificada', 'pendente', NULL, '2026-09-14 18:05:00', 25),
(10, 11, 6, '2026-09-15', 'injustificada', 'pendente', NULL, '2026-09-15 18:05:00', 27),
(10, 13, 1, '2026-09-14', 'injustificada', 'pendente', NULL, '2026-09-14 18:05:00', 31),
(10, 12, 5, '2026-09-16', 'injustificada', 'pendente', NULL, '2026-09-16 18:05:00', 29),
(10, 13, 1, '2026-09-16', 'injustificada', 'pendente', NULL, '2026-09-16 18:05:00', 32),
(10, 11, 6, '2026-09-22', 'injustificada', 'pendente', NULL, '2026-09-22 18:05:00', 27),
(10, 12, 5, '2026-09-23', 'injustificada', 'pendente', NULL, '2026-09-23 18:05:00', 29),
(13, 14, 6, '2026-09-15', 'injustificada', 'pendente', NULL, '2026-09-15 18:05:00', 33),
(13, 14, 6, '2026-09-17', 'injustificada', 'pendente', NULL, '2026-09-17 18:05:00', 34),
(13, 15, 3, '2026-09-16', 'injustificada', 'pendente', NULL, '2026-09-16 18:05:00', 35),
(13, 15, 3, '2026-09-18', 'injustificada', 'pendente', NULL, '2026-09-18 18:05:00', 36),
(13, 16, 2, '2026-09-14', 'injustificada', 'pendente', NULL, '2026-09-14 18:05:00', 37),
(13, 16, 2, '2026-09-17', 'injustificada', 'pendente', NULL, '2026-09-17 18:05:00', 38),
(13, 14, 6, '2026-09-22', 'injustificada', 'pendente', NULL, '2026-09-22 18:05:00', 33),
(13, 14, 6, '2026-09-24', 'injustificada', 'pendente', NULL, '2026-09-24 18:05:00', 34),
(13, 15, 3, '2026-09-23', 'injustificada', 'pendente', NULL, '2026-09-23 18:05:00', 35),
(13, 15, 3, '2026-09-25', 'injustificada', 'pendente', NULL, '2026-09-25 18:05:00', 36),
(13, 16, 2, '2026-09-21', 'injustificada', 'pendente', NULL, '2026-09-21 18:05:00', 37);

INSERT INTO `justificacoes` (`id`, `falta_id`, `aluno_id`, `documento_url`, `motivo`, `estado`, `avaliado_por`, `avaliado_em`, `created_at`) VALUES
(1, 1, 1, 'uploads/justificacoes/demo-documento.pdf', 'Gripe com atestado médico.', 'aprovada', 2, '2026-09-16 09:40:00', '2026-09-15 10:15:00'),
(2, 3, 1, 'uploads/justificacoes/demo-documento.pdf', 'Problemas de transporte.', 'pendente', NULL, NULL, '2026-09-16 10:15:00'),
(3, 5, 5, 'uploads/justificacoes/demo-documento.pdf', 'Consulta médica de rotina.', 'aprovada', 4, '2026-09-18 09:40:00', '2026-09-17 10:15:00'),
(4, 7, 6, 'uploads/justificacoes/demo-documento.pdf', 'Problemas de transporte.', 'aprovada', 2, '2026-09-19 09:40:00', '2026-09-18 10:15:00'),
(5, 8, 5, 'uploads/justificacoes/demo-documento.pdf', 'Consulta de especialidade.', 'pendente', NULL, NULL, '2026-09-18 10:15:00'),
(6, 9, 2, NULL, 'Problema familiar urgente.', 'aprovada', 2, '2026-09-24 09:40:00', '2026-09-23 10:15:00'),
(7, 10, 3, NULL, 'Problema familiar urgente.', 'pendente', NULL, NULL, '2026-09-23 10:15:00'),
(8, 11, 1, NULL, 'Problemas de transporte.', 'rejeitada', 4, '2026-09-24 09:40:00', '2026-09-23 10:15:00'),
(9, 14, 1, 'uploads/justificacoes/demo-documento.pdf', 'Problemas de transporte.', 'aprovada', 2, '2026-10-02 09:40:00', '2026-10-01 10:15:00'),
(10, 15, 4, 'uploads/justificacoes/demo-documento.pdf', 'Participação em competição desportiva.', 'pendente', NULL, NULL, '2026-10-01 10:15:00'),
(11, 16, 6, 'uploads/justificacoes/demo-documento.pdf', 'Problemas de transporte.', 'aprovada', 4, '2026-10-02 09:40:00', '2026-10-01 10:15:00'),
(12, 18, 1, NULL, 'Problema familiar urgente.', 'pendente', NULL, NULL, '2026-10-06 10:15:00'),
(13, 20, 2, NULL, 'Consulta médica de rotina.', 'pendente', NULL, NULL, '2026-10-08 10:15:00'),
(14, 21, 3, NULL, 'Luto familiar.', 'aprovada', 2, '2026-10-09 09:40:00', '2026-10-08 10:15:00'),
(15, 25, 5, NULL, 'Problema familiar urgente.', 'pendente', NULL, NULL, '2026-10-09 10:15:00'),
(16, 27, 2, 'uploads/justificacoes/demo-documento.pdf', 'Acompanhamento de familiar ao hospital.', 'aprovada', 3, '2026-10-14 09:40:00', '2026-10-13 10:15:00'),
(17, 30, 1, 'uploads/justificacoes/demo-documento.pdf', 'Gripe com atestado médico.', 'aprovada', 3, '2026-10-16 09:40:00', '2026-10-15 10:15:00'),
(18, 31, 1, NULL, 'Problemas de transporte.', 'rejeitada', 4, '2026-10-17 09:40:00', '2026-10-16 10:15:00'),
(19, 32, 6, 'uploads/justificacoes/demo-documento.pdf', 'Acompanhamento de familiar ao hospital.', 'aprovada', 2, '2026-10-17 09:40:00', '2026-10-16 10:15:00'),
(20, 33, 1, 'uploads/justificacoes/demo-documento.pdf', 'Problema familiar urgente.', 'pendente', NULL, NULL, '2026-10-17 10:15:00');

INSERT INTO `notificacoes` (`id`, `utilizador_id`, `falta_id`, `tipo`, `mensagem`, `lida`, `created_at`) VALUES
(1, 5, 1, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-14 18:05:00'),
(2, 8, 2, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-14 18:05:00'),
(3, 5, 3, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-15 18:05:00'),
(4, 9, 4, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-15 18:05:00'),
(5, 5, 1, 'justificacao_aprovada', 'A tua justificação foi aprovada.', 1, '2026-09-16 09:40:00'),
(6, 4, 3, 'justificacao_pendente', 'Há uma nova justificação para avaliar.', 0, '2026-09-16 10:15:00'),
(7, 9, 5, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-16 18:05:00'),
(8, 9, 6, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-17 18:05:00'),
(9, 10, 7, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-17 18:05:00'),
(10, 9, 8, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-17 18:05:00'),
(11, 9, 5, 'justificacao_aprovada', 'A tua justificação foi aprovada.', 1, '2026-09-18 09:40:00'),
(12, 3, 8, 'justificacao_pendente', 'Há uma nova justificação para avaliar.', 0, '2026-09-18 10:15:00'),
(13, 10, 7, 'justificacao_aprovada', 'A tua justificação foi aprovada.', 1, '2026-09-19 09:40:00'),
(14, 6, 9, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-22 18:05:00'),
(15, 7, 10, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-22 18:05:00'),
(16, 5, 11, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-22 18:05:00'),
(17, 2, 10, 'justificacao_pendente', 'Há uma nova justificação para avaliar.', 0, '2026-09-23 10:15:00'),
(18, 7, 12, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-23 18:05:00'),
(19, 6, 9, 'justificacao_aprovada', 'A tua justificação foi aprovada.', 1, '2026-09-24 09:40:00'),
(20, 5, 11, 'justificacao_rejeitada', 'A tua justificação foi rejeitada.', 1, '2026-09-24 09:40:00'),
(21, 7, 13, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-25 18:05:00'),
(22, 5, 14, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-30 18:05:00'),
(23, 8, 15, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-30 18:05:00'),
(24, 10, 16, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-09-30 18:05:00'),
(25, 4, 15, 'justificacao_pendente', 'Há uma nova justificação para avaliar.', 0, '2026-10-01 10:15:00'),
(26, 6, 17, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-01 18:05:00'),
(27, 5, 14, 'justificacao_aprovada', 'A tua justificação foi aprovada.', 1, '2026-10-02 09:40:00'),
(28, 10, 16, 'justificacao_aprovada', 'A tua justificação foi aprovada.', 1, '2026-10-02 09:40:00'),
(29, 5, 18, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-05 18:05:00'),
(30, 7, 19, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-05 18:05:00'),
(31, 3, 18, 'justificacao_pendente', 'Há uma nova justificação para avaliar.', 0, '2026-10-06 10:15:00'),
(32, 6, 20, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-07 18:05:00'),
(33, 7, 21, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-07 18:05:00'),
(34, 8, 22, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-07 18:05:00'),
(35, 2, 20, 'justificacao_pendente', 'Há uma nova justificação para avaliar.', 0, '2026-10-08 10:15:00'),
(36, 5, 23, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-08 18:05:00'),
(37, 6, 24, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-08 18:05:00'),
(38, 9, 25, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-08 18:05:00'),
(39, 7, 21, 'justificacao_aprovada', 'A tua justificação foi aprovada.', 1, '2026-10-09 09:40:00'),
(40, 3, 25, 'justificacao_pendente', 'Há uma nova justificação para avaliar.', 0, '2026-10-09 10:15:00'),
(41, 6, 26, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-12 18:05:00'),
(42, 6, 27, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-12 18:05:00'),
(43, 6, 28, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-13 18:05:00'),
(44, 9, 29, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-13 18:05:00'),
(45, 6, 27, 'justificacao_aprovada', 'A tua justificação foi aprovada.', 1, '2026-10-14 09:40:00'),
(46, 5, 30, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-14 18:05:00'),
(47, 5, 31, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-15 18:05:00'),
(48, 10, 32, 'nova_falta', 'Foi-te registada uma falta.', 1, '2026-10-15 18:05:00'),
(49, 5, 30, 'justificacao_aprovada', 'A tua justificação foi aprovada.', 1, '2026-10-16 09:40:00'),
(50, 5, 33, 'nova_falta', 'Foi-te registada uma falta.', 0, '2026-10-16 18:05:00'),
(51, 7, 34, 'nova_falta', 'Foi-te registada uma falta.', 0, '2026-10-16 18:05:00'),
(52, 5, 31, 'justificacao_rejeitada', 'A tua justificação foi rejeitada.', 0, '2026-10-17 09:40:00'),
(53, 10, 32, 'justificacao_aprovada', 'A tua justificação foi aprovada.', 0, '2026-10-17 09:40:00'),
(54, 3, 33, 'justificacao_pendente', 'Há uma nova justificação para avaliar.', 0, '2026-10-17 10:15:00'),
(55, 5, 35, 'nova_falta', 'Foi-te registada uma falta.', 0, '2026-10-19 18:05:00'),
(56, 8, 36, 'nova_falta', 'Foi-te registada uma falta.', 0, '2026-10-20 18:05:00'),
(57, 9, 37, 'nova_falta', 'Foi-te registada uma falta.', 0, '2026-10-20 18:05:00');

COMMIT;
