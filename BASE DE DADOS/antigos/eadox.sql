-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 22-Out-2026 às 10:54
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `eadox`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `alunos`
--

CREATE TABLE `alunos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `utilizador_id` bigint(20) UNSIGNED NOT NULL,
  `numero_aluno` varchar(50) NOT NULL,
  `data_nascimento` date DEFAULT NULL,
  `turma_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `alunos`
--

INSERT INTO `alunos` (`id`, `utilizador_id`, `numero_aluno`, `data_nascimento`, `turma_id`) VALUES
(1, 5, 'A2026001', '2010-03-14', 1),
(2, 6, 'A2026002', '2010-07-02', 1),
(3, 7, 'A2026003', '2010-11-21', 1),
(4, 8, 'A2026004', '2009-05-09', 2),
(5, 9, 'A2026005', '2009-09-30', 2),
(6, 10, 'A2026006', '2009-12-17', 2);

-- --------------------------------------------------------

--
-- Estrutura da tabela `disciplinas`
--

CREATE TABLE `disciplinas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(150) NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `turma_id` bigint(20) UNSIGNED NOT NULL,
  `docente_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `disciplinas`
--

INSERT INTO `disciplinas` (`id`, `nome`, `codigo`, `turma_id`, `docente_id`, `created_at`) VALUES
(1, 'Matemática A', 'MAT-10A', 1, 1, '2026-10-22 08:50:26'),
(2, 'Português', 'PORT-10A', 1, 2, '2026-10-22 08:50:26'),
(3, 'Programação', 'PROG-11B', 2, 3, '2026-10-22 08:50:26'),
(4, 'Matemática B', 'MAT-11B', 2, 1, '2026-10-22 08:50:26');

-- --------------------------------------------------------

--
-- Estrutura da tabela `docentes`
--

CREATE TABLE `docentes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `utilizador_id` bigint(20) UNSIGNED NOT NULL,
  `numero_mecanografico` varchar(50) NOT NULL,
  `especialidade` varchar(150) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `docentes`
--

INSERT INTO `docentes` (`id`, `utilizador_id`, `numero_mecanografico`, `especialidade`, `ativo`) VALUES
(1, 2, 'D001', 'Matemática', 1),
(2, 3, 'D002', 'Português', 1),
(3, 4, 'D003', 'Informática', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `faltas`
--

CREATE TABLE `faltas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `aluno_id` bigint(20) UNSIGNED NOT NULL,
  `disciplina_id` bigint(20) UNSIGNED NOT NULL,
  `registado_por_id` bigint(20) UNSIGNED NOT NULL,
  `data_falta` date NOT NULL,
  `tipo` varchar(30) NOT NULL DEFAULT 'injustificada',
  `estado` varchar(30) NOT NULL DEFAULT 'pendente',
  `observacoes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Extraindo dados da tabela `faltas`
--

INSERT INTO `faltas` (`id`, `aluno_id`, `disciplina_id`, `registado_por_id`, `data_falta`, `tipo`, `estado`, `observacoes`, `created_at`) VALUES
(1, 1, 1, 1, '2026-10-05', 'injustificada', 'pendente', 'Não compareceu à aula.', '2026-10-22 08:51:37'),
(2, 1, 2, 2, '2026-10-07', 'justificada', 'justificada', 'Consulta médica.', '2026-10-22 08:51:37'),
(3, 2, 1, 1, '2026-10-12', 'atraso', 'pendente', 'Chegou 15 minutos atrasado.', '2026-10-22 08:51:37'),
(4, 3, 2, 2, '2026-10-14', 'injustificada', 'rejeitada', 'Justificação sem documento válido.', '2026-10-22 08:51:37'),
(5, 4, 3, 3, '2026-10-08', 'justificada', 'justificada', 'Doença com atestado.', '2026-10-22 08:51:37'),
(6, 5, 4, 1, '2026-10-15', 'injustificada', 'pendente', NULL, '2026-10-22 08:51:37'),
(7, 6, 3, 3, '2026-10-19', 'atraso', 'pendente', 'Atraso de 10 minutos.', '2026-10-22 08:51:37'),
(8, 2, 2, 2, '2026-10-20', 'injustificada', 'pendente', NULL, '2026-10-22 08:51:37');

-- --------------------------------------------------------

--
-- Estrutura da tabela `justificacoes`
--

CREATE TABLE `justificacoes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `falta_id` bigint(20) UNSIGNED NOT NULL,
  `aluno_id` bigint(20) UNSIGNED NOT NULL,
  `documento_url` text DEFAULT NULL,
  `motivo` text NOT NULL,
  `estado` varchar(30) NOT NULL DEFAULT 'pendente',
  `avaliado_por` bigint(20) UNSIGNED DEFAULT NULL,
  `avaliado_em` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Extraindo dados da tabela `justificacoes`
--

INSERT INTO `justificacoes` (`id`, `falta_id`, `aluno_id`, `documento_url`, `motivo`, `estado`, `avaliado_por`, `avaliado_em`, `created_at`) VALUES
(1, 2, 1, 'uploads/atestado_joao.pdf', 'Consulta médica de rotina.', 'aprovada', 3, '2026-10-08 09:30:00', '2026-10-22 08:51:52'),
(2, 4, 3, NULL, 'Problemas de transporte.', 'rejeitada', 3, '2026-10-15 08:15:00', '2026-10-22 08:51:52'),
(3, 5, 4, 'uploads/atestado_inês.pdf', 'Gripe com atestado médico.', 'aprovada', 4, '2026-10-09 10:00:00', '2026-10-22 08:51:52'),
(4, 1, 1, NULL, 'Problema familiar urgente.', 'pendente', NULL, NULL, '2026-10-22 08:51:52'),
(5, 6, 5, 'uploads/declaracao_miguel.pdf', 'Participação em competição desportiva.', 'pendente', NULL, NULL, '2026-10-22 08:51:52');

-- --------------------------------------------------------

--
-- Estrutura da tabela `notificacoes`
--

CREATE TABLE `notificacoes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `utilizador_id` bigint(20) UNSIGNED NOT NULL,
  `falta_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipo` varchar(50) NOT NULL,
  `mensagem` text NOT NULL,
  `lida` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `notificacoes`
--

INSERT INTO `notificacoes` (`id`, `utilizador_id`, `falta_id`, `tipo`, `mensagem`, `lida`, `created_at`) VALUES
(1, 5, 1, 'nova_falta', 'Foi-te registada uma falta a Matemática A em 05/10/2026.', 0, '2026-10-22 08:52:07'),
(2, 5, 2, 'justificacao_aprovada', 'A tua justificação foi aprovada.', 1, '2026-10-22 08:52:07'),
(3, 7, 4, 'justificacao_rejeitada', 'A tua justificação foi rejeitada.', 0, '2026-10-22 08:52:07'),
(4, 8, 5, 'justificacao_aprovada', 'A tua justificação foi aprovada.', 1, '2026-10-22 08:52:07'),
(5, 2, 1, 'justificacao_pendente', 'Há uma nova justificação para avaliar.', 0, '2026-10-22 08:52:07'),
(6, 4, 7, 'nova_falta', 'Registaste um atraso na turma 11.º B.', 1, '2026-10-22 08:52:07');

-- --------------------------------------------------------

--
-- Estrutura da tabela `turmas`
--

CREATE TABLE `turmas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `ano_letivo` varchar(20) NOT NULL,
  `diretor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `turmas`
--

INSERT INTO `turmas` (`id`, `nome`, `ano_letivo`, `diretor_id`, `created_at`) VALUES
(1, '10.º A', '2026/2027', 1, '2026-10-22 08:49:50'),
(2, '11.º B', '2026/2027', 3, '2026-10-22 08:49:50');

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizadores`
--

CREATE TABLE `utilizadores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `perfil` varchar(30) NOT NULL DEFAULT 'aluno',
  `estado` varchar(20) NOT NULL DEFAULT 'ativo'
) ;

--
-- Extraindo dados da tabela `utilizadores`
--

INSERT INTO `utilizadores` (`id`, `nome`, `email`, `password_hash`, `perfil`, `estado`) VALUES
(1, 'Ana Ferreira', 'admin@escola.pt', '$2y$10$hashdemo000000000000000000000000000000000000000000001', 'administrador', 'ativo'),
(2, 'Carlos Mendes', 'carlos.mendes@escola.pt', '$2y$10$hashdemo000000000000000000000000000000000000000000002', 'docente', 'ativo'),
(3, 'Marta Silva', 'marta.silva@escola.pt', '$2y$10$hashdemo000000000000000000000000000000000000000000003', 'docente', 'ativo'),
(4, 'Rui Costa', 'rui.costa@escola.pt', '$2y$10$hashdemo000000000000000000000000000000000000000000004', 'docente', 'ativo'),
(5, 'João Santos', 'joao.santos@aluno.pt', '$2y$10$hashdemo000000000000000000000000000000000000000000005', 'aluno', 'ativo'),
(6, 'Beatriz Lopes', 'beatriz.lopes@aluno.pt', '$2y$10$hashdemo000000000000000000000000000000000000000000006', 'aluno', 'ativo'),
(7, 'Tiago Pereira', 'tiago.pereira@aluno.pt', '$2y$10$hashdemo000000000000000000000000000000000000000000007', 'aluno', 'ativo'),
(8, 'Inês Rodrigues', 'ines.rodrigues@aluno.pt', '$2y$10$hashdemo000000000000000000000000000000000000000000008', 'aluno', 'ativo'),
(9, 'Miguel Alves', 'miguel.alves@aluno.pt', '$2y$10$hashdemo000000000000000000000000000000000000000000009', 'aluno', 'ativo'),
(10, 'Sofia Martins', 'sofia.martins@aluno.pt', '$2y$10$hashdemo000000000000000000000000000000000000000000010', 'aluno', 'ativo');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `alunos`
--
ALTER TABLE `alunos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_alunos_utilizador` (`utilizador_id`),
  ADD UNIQUE KEY `uq_alunos_numero` (`numero_aluno`),
  ADD KEY `fk_alunos_turma` (`turma_id`);

--
-- Índices para tabela `disciplinas`
--
ALTER TABLE `disciplinas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_disciplinas_codigo` (`codigo`),
  ADD KEY `fk_disciplinas_turma` (`turma_id`),
  ADD KEY `fk_disciplinas_docente` (`docente_id`);

--
-- Índices para tabela `docentes`
--
ALTER TABLE `docentes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_docentes_utilizador` (`utilizador_id`),
  ADD UNIQUE KEY `uq_docentes_numero` (`numero_mecanografico`);

--
-- Índices para tabela `faltas`
--
ALTER TABLE `faltas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_faltas_aluno` (`aluno_id`),
  ADD KEY `fk_faltas_disciplina` (`disciplina_id`),
  ADD KEY `fk_faltas_registado_por` (`registado_por_id`),
  ADD KEY `idx_faltas_data` (`data_falta`),
  ADD KEY `idx_faltas_estado` (`estado`);

--
-- Índices para tabela `justificacoes`
--
ALTER TABLE `justificacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_justificacoes_falta` (`falta_id`),
  ADD KEY `fk_justificacoes_aluno` (`aluno_id`),
  ADD KEY `fk_justificacoes_avaliado_por` (`avaliado_por`);

--
-- Índices para tabela `notificacoes`
--
ALTER TABLE `notificacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notificacoes_falta` (`falta_id`),
  ADD KEY `idx_notificacoes_utilizador_lida` (`utilizador_id`,`lida`);

--
-- Índices para tabela `turmas`
--
ALTER TABLE `turmas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_turmas_nome_ano` (`nome`,`ano_letivo`),
  ADD KEY `fk_turmas_diretor` (`diretor_id`);

--
-- Índices para tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_utilizadores_email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `alunos`
--
ALTER TABLE `alunos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `disciplinas`
--
ALTER TABLE `disciplinas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `docentes`
--
ALTER TABLE `docentes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `faltas`
--
ALTER TABLE `faltas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `justificacoes`
--
ALTER TABLE `justificacoes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `notificacoes`
--
ALTER TABLE `notificacoes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `turmas`
--
ALTER TABLE `turmas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `alunos`
--
ALTER TABLE `alunos`
  ADD CONSTRAINT `fk_alunos_turma` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_alunos_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`) ON UPDATE CASCADE;

--
-- Limitadores para a tabela `disciplinas`
--
ALTER TABLE `disciplinas`
  ADD CONSTRAINT `fk_disciplinas_docente` FOREIGN KEY (`docente_id`) REFERENCES `docentes` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_disciplinas_turma` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON UPDATE CASCADE;

--
-- Limitadores para a tabela `docentes`
--
ALTER TABLE `docentes`
  ADD CONSTRAINT `fk_docentes_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`) ON UPDATE CASCADE;

--
-- Limitadores para a tabela `faltas`
--
ALTER TABLE `faltas`
  ADD CONSTRAINT `fk_faltas_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_faltas_disciplina` FOREIGN KEY (`disciplina_id`) REFERENCES `disciplinas` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_faltas_registado_por` FOREIGN KEY (`registado_por_id`) REFERENCES `docentes` (`id`) ON UPDATE CASCADE;

--
-- Limitadores para a tabela `justificacoes`
--
ALTER TABLE `justificacoes`
  ADD CONSTRAINT `fk_justificacoes_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_justificacoes_avaliado_por` FOREIGN KEY (`avaliado_por`) REFERENCES `utilizadores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_justificacoes_falta` FOREIGN KEY (`falta_id`) REFERENCES `faltas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `notificacoes`
--
ALTER TABLE `notificacoes`
  ADD CONSTRAINT `fk_notificacoes_falta` FOREIGN KEY (`falta_id`) REFERENCES `faltas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_notificacoes_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `turmas`
--
ALTER TABLE `turmas`
  ADD CONSTRAINT `fk_turmas_diretor` FOREIGN KEY (`diretor_id`) REFERENCES `docentes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
