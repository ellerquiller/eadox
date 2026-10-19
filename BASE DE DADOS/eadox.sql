-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 19-Out-2026 às 15:54
-- Versão do servidor: 10.4.24-MariaDB
-- versão do PHP: 8.1.6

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
  `id` bigint(20) NOT NULL,
  `utilizador_id` bigint(20) NOT NULL,
  `numero_aluno` varchar(50) NOT NULL,
  `data_nascimento` date DEFAULT NULL,
  `turma_id` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `disciplinas`
--

CREATE TABLE `disciplinas` (
  `id` bigint(20) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `turma_id` bigint(20) NOT NULL,
  `docente_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `docentes`
--

CREATE TABLE `docentes` (
  `id` bigint(20) NOT NULL,
  `utilizador_id` bigint(20) NOT NULL,
  `numero_mecanografico` varchar(50) DEFAULT NULL,
  `especialidade` varchar(150) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `diretor_id` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `faltas`
--

CREATE TABLE `faltas` (
  `id` bigint(20) NOT NULL,
  `aluno_id` bigint(20) NOT NULL,
  `disciplina_id` bigint(20) NOT NULL,
  `registado_por_id` bigint(20) NOT NULL,
  `data_falta` date NOT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `estado` varchar(30) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `justificacoes`
--

CREATE TABLE `justificacoes` (
  `id` bigint(20) NOT NULL,
  `falta_id` bigint(20) NOT NULL,
  `aluno_id` bigint(20) NOT NULL,
  `documento_url` varchar(500) DEFAULT NULL,
  `motivo` text DEFAULT NULL,
  `estado` varchar(30) DEFAULT NULL,
  `avaliado_por` bigint(20) DEFAULT NULL,
  `avaliado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `notificacoes`
--

CREATE TABLE `notificacoes` (
  `id` bigint(20) NOT NULL,
  `utilizador_id` bigint(20) NOT NULL,
  `falta_id` bigint(20) NOT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `mensagem` text DEFAULT NULL,
  `lida` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `turmas`
--

CREATE TABLE `turmas` (
  `id` bigint(20) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `ano_letivo` varchar(20) NOT NULL,
  `diretor_id` bigint(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizadores`
--

CREATE TABLE `utilizadores` (
  `id` bigint(20) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `perfil` varchar(50) NOT NULL DEFAULT 'ALUNO',
  `estado` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `utilizadores`
--

INSERT INTO `utilizadores` (`id`, `nome`, `email`, `password_hash`, `perfil`, `estado`) VALUES
(1, 'eric', 'ericsouza@ua.pt', 'eric250803', '', ''),
(2, 'Eric Faustino de Souza', 'sdasd@gmail.com', '$2y$10$M2nq3NRMZGKvh1dq696qWeWnqoaKaw9XYgEarN0cQ2RqvxRdr9FmO', 'ALUNO', 'ATIVO');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `alunos`
--
ALTER TABLE `alunos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_alunos_turma_id` (`turma_id`),
  ADD KEY `fk_alunos_utilizador` (`utilizador_id`);

--
-- Índices para tabela `disciplinas`
--
ALTER TABLE `disciplinas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_disciplinas_turma` (`turma_id`),
  ADD KEY `fk_disciplinas_docente` (`docente_id`);

--
-- Índices para tabela `docentes`
--
ALTER TABLE `docentes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_docentes_diretor` (`diretor_id`),
  ADD KEY `fk_docentes_utilizador` (`utilizador_id`);

--
-- Índices para tabela `faltas`
--
ALTER TABLE `faltas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_faltas_aluno_id` (`aluno_id`),
  ADD KEY `idx_faltas_disciplina_id` (`disciplina_id`),
  ADD KEY `fk_faltas_registado_por` (`registado_por_id`);

--
-- Índices para tabela `justificacoes`
--
ALTER TABLE `justificacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_justificacoes_aluno` (`aluno_id`),
  ADD KEY `idx_justificacoes_falta_id` (`falta_id`),
  ADD KEY `fk_justificacoes_avaliado_por` (`avaliado_por`);

--
-- Índices para tabela `notificacoes`
--
ALTER TABLE `notificacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notificacoes_falta` (`falta_id`),
  ADD KEY `idx_notificacoes_utilizador_id` (`utilizador_id`);

--
-- Índices para tabela `turmas`
--
ALTER TABLE `turmas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_turmas_diretor` (`diretor_id`);

--
-- Índices para tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `alunos`
--
ALTER TABLE `alunos`
  ADD CONSTRAINT `fk_alunos_turma` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`),
  ADD CONSTRAINT `fk_alunos_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`);

--
-- Limitadores para a tabela `disciplinas`
--
ALTER TABLE `disciplinas`
  ADD CONSTRAINT `fk_disciplinas_docente` FOREIGN KEY (`docente_id`) REFERENCES `docentes` (`id`),
  ADD CONSTRAINT `fk_disciplinas_turma` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`);

--
-- Limitadores para a tabela `docentes`
--
ALTER TABLE `docentes`
  ADD CONSTRAINT `fk_docentes_diretor` FOREIGN KEY (`diretor_id`) REFERENCES `docentes` (`id`),
  ADD CONSTRAINT `fk_docentes_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`);

--
-- Limitadores para a tabela `faltas`
--
ALTER TABLE `faltas`
  ADD CONSTRAINT `fk_faltas_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`),
  ADD CONSTRAINT `fk_faltas_disciplina` FOREIGN KEY (`disciplina_id`) REFERENCES `disciplinas` (`id`),
  ADD CONSTRAINT `fk_faltas_registado_por` FOREIGN KEY (`registado_por_id`) REFERENCES `utilizadores` (`id`);

--
-- Limitadores para a tabela `justificacoes`
--
ALTER TABLE `justificacoes`
  ADD CONSTRAINT `fk_justificacoes_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`),
  ADD CONSTRAINT `fk_justificacoes_avaliado_por` FOREIGN KEY (`avaliado_por`) REFERENCES `utilizadores` (`id`),
  ADD CONSTRAINT `fk_justificacoes_falta` FOREIGN KEY (`falta_id`) REFERENCES `faltas` (`id`);

--
-- Limitadores para a tabela `notificacoes`
--
ALTER TABLE `notificacoes`
  ADD CONSTRAINT `fk_notificacoes_falta` FOREIGN KEY (`falta_id`) REFERENCES `faltas` (`id`),
  ADD CONSTRAINT `fk_notificacoes_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`);

--
-- Limitadores para a tabela `turmas`
--
ALTER TABLE `turmas`
  ADD CONSTRAINT `fk_turmas_diretor` FOREIGN KEY (`diretor_id`) REFERENCES `docentes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
