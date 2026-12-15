-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
<<<<<<< Updated upstream
-- Generation Time: Dec 10, 2026 at 10:47 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6
=======
-- Tempo de geração: 15-Dez-2026 às 10:28
-- Versão do servidor: 10.4.24-MariaDB
-- versão do PHP: 8.1.6
>>>>>>> Stashed changes

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `eadox`
--

-- --------------------------------------------------------

--
-- Table structure for table `alunos`
--

CREATE TABLE `alunos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `utilizador_id` bigint(20) UNSIGNED NOT NULL,
  `numero_aluno` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_nascimento` date DEFAULT NULL,
  `turma_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `alunos`
--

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

-- --------------------------------------------------------

--
-- Table structure for table `aulas_registadas`
--

CREATE TABLE `aulas_registadas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `horario_id` bigint(20) UNSIGNED NOT NULL,
  `data_aula` date NOT NULL,
  `registado_por_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aulas_registadas`
--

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

-- --------------------------------------------------------

--
-- Table structure for table `contactos`
--

CREATE TABLE `contactos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plano` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mensagem` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lido` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `diretores`
--

CREATE TABLE `diretores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `utilizador_id` bigint(20) UNSIGNED NOT NULL,
  `numero_funcionario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `escola` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `diretores`
--

INSERT INTO `diretores` (`id`, `utilizador_id`, `numero_funcionario`, `escola`, `ativo`) VALUES
(1, 11, '10001', 'Escola Secundária de Namur', 1);

-- --------------------------------------------------------

--
-- Table structure for table `disciplinas`
--

CREATE TABLE `disciplinas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `turma_id` bigint(20) UNSIGNED NOT NULL,
  `docente_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `disciplinas`
--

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

-- --------------------------------------------------------

--
-- Table structure for table `docentes`
--

CREATE TABLE `docentes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `utilizador_id` bigint(20) UNSIGNED NOT NULL,
  `numero_mecanografico` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `especialidade` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `docentes`
--

INSERT INTO `docentes` (`id`, `utilizador_id`, `numero_mecanografico`, `especialidade`, `ativo`) VALUES
(1, 2, 'D001', 'Matemática', 1),
(2, 3, 'D002', 'Português e Inglês', 1),
(3, 4, 'D003', 'Informática', 1),
(4, 11, 'D004', 'Direção e TIC', 1),
(5, 12, 'D005', 'Ciências e Biologia', 1),
(6, 13, 'D006', 'Economia e Contabilidade', 1);

-- --------------------------------------------------------

--
-- Table structure for table `horarios`
--

CREATE TABLE `horarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `disciplina_id` bigint(20) UNSIGNED NOT NULL,
<<<<<<< Updated upstream
  `dia_semana` tinyint(3) UNSIGNED NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fim` time NOT NULL,
  `sala` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL
) ;
=======
  `registado_por_id` bigint(20) UNSIGNED NOT NULL,
  `data_falta` date NOT NULL,
  `tipo` varchar(30) NOT NULL DEFAULT 'injustificada',
  `estado` varchar(30) NOT NULL DEFAULT 'pendente',
  `observacoes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
>>>>>>> Stashed changes

--
-- Dumping data for table `horarios`
--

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

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `utilizador_id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
<<<<<<< Updated upstream
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
=======
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `justificacoes`
--

INSERT INTO `justificacoes` (`id`, `falta_id`, `aluno_id`, `documento_url`, `motivo`, `estado`, `avaliado_por`, `avaliado_em`, `created_at`) VALUES
(1, 2, 1, 'uploads/atestado_joao.pdf', 'Consulta médica de rotina.', 'aprovada', 3, '2026-10-08 09:30:00', '2026-10-22 08:51:52'),
(2, 4, 3, NULL, 'Problemas de transporte.', 'rejeitada', 3, '2026-10-15 08:15:00', '2026-10-22 08:51:52'),
(3, 5, 4, 'uploads/atestado_inês.pdf', 'Gripe com atestado médico.', 'aprovada', 4, '2026-10-09 10:00:00', '2026-10-22 08:51:52'),
(4, 1, 1, NULL, 'Problema familiar urgente.', 'pendente', NULL, NULL, '2026-10-22 08:51:52'),
(5, 6, 5, 'uploads/declaracao_miguel.pdf', 'Participação em competição desportiva.', 'pendente', NULL, NULL, '2026-10-22 08:51:52');
>>>>>>> Stashed changes

-- --------------------------------------------------------

--
-- Table structure for table `pedidos_registo`
--

CREATE TABLE `pedidos_registo` (
  `id` bigint(20) UNSIGNED NOT NULL,
<<<<<<< Updated upstream
  `nome` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `turma_id` bigint(20) UNSIGNED NOT NULL,
=======
  `utilizador_id` bigint(20) UNSIGNED NOT NULL,
  `falta_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mensagem` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lida` tinyint(1) NOT NULL DEFAULT 0,
>>>>>>> Stashed changes
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pedidos_registo`
--

INSERT INTO `pedidos_registo` (`id`, `nome`, `email`, `password_hash`, `turma_id`, `created_at`) VALUES
(1, 'Leonor Gomes', 'leonor.gomes@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 1, '2026-12-10 09:46:28');

-- --------------------------------------------------------

--
<<<<<<< Updated upstream
-- Table structure for table `turmas`
=======
-- Estrutura da tabela `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `utilizador_id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `turmas`
>>>>>>> Stashed changes
--

CREATE TABLE `turmas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ano_letivo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `diretor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `curso` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `turmas`
--

INSERT INTO `turmas` (`id`, `nome`, `ano_letivo`, `diretor_id`, `curso`, `created_at`) VALUES
(1, '10.º A', '2026/2027', 1, 'Informática', '2026-12-10 09:46:28'),
(2, '11.º B', '2026/2027', 3, 'Informática', '2026-12-10 09:46:28'),
(3, '10.º B', '2026/2027', 4, 'Ciências e Tecnologias', '2026-12-10 09:46:28'),
(4, '11.º A', '2026/2027', 5, 'Gestão e Economia', '2026-12-10 09:46:28'),
(5, '12.º A', '2026/2027', 6, 'Artes Visuais', '2026-12-10 09:46:28');

-- --------------------------------------------------------

--
-- Table structure for table `utilizadores`
--

CREATE TABLE `utilizadores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nome` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `perfil` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aluno',
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ativo',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `utilizadores`
--

INSERT INTO `utilizadores` (`id`, `nome`, `email`, `password_hash`, `perfil`, `estado`, `foto`, `created_at`) VALUES
<<<<<<< Updated upstream
(1, 'Ana Ferreira', 'admin@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'administrador', 'ativo', NULL, '2026-12-10 09:46:28'),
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
(22, 'Ema Farias', 'ema.farias@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-12-10 09:46:28');
=======
(1, 'Ana Ferreira', 'admin@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'administrador', 'ativo', NULL, '2026-10-27 09:55:07'),
(2, 'Carlos Mendes', 'carlos.mendes@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'docente', 'ativo', NULL, '2026-10-27 09:55:07'),
(3, 'Marta Silva', 'marta.silva@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'docente', 'ativo', NULL, '2026-10-27 09:55:07'),
(4, 'Rui Costa', 'rui.costa@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'docente', 'ativo', NULL, '2026-10-27 09:55:07'),
(5, 'João Santos', 'joao.santos@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-10-27 09:55:07'),
(6, 'Beatriz Lopes', 'beatriz.lopes@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-10-27 09:55:07'),
(7, 'Tiago Pereira', 'tiago.pereira@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-10-27 09:55:07'),
(8, 'Inês Rodrigues', 'ines.rodrigues@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-10-27 09:55:07'),
(9, 'Miguel Alves', 'miguel.alves@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-10-27 09:55:07'),
(10, 'Sofia Martins', 'sofia.martins@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo', NULL, '2026-10-27 09:55:07'),
(11, 'Eric Souza', 'ericsouza@ua.pt', '$2y$10$w4r4L0oDmlc94Op6nsmSoeRrZXlPEIQooDcfU/oEODBsjdnbf1TrC', 'docente', 'ativo', 'u11-9b3d29f2dfc4.jpg', '2026-10-27 09:55:42');
>>>>>>> Stashed changes

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alunos`
--
ALTER TABLE `alunos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_alunos_utilizador` (`utilizador_id`),
  ADD UNIQUE KEY `uq_alunos_numero` (`numero_aluno`),
  ADD KEY `fk_alunos_turma` (`turma_id`);

--
-- Indexes for table `aulas_registadas`
--
ALTER TABLE `aulas_registadas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_aulas_horario_data` (`horario_id`,`data_aula`),
  ADD KEY `fk_aulas_docente` (`registado_por_id`),
  ADD KEY `idx_aulas_data` (`data_aula`);

--
-- Indexes for table `contactos`
--
ALTER TABLE `contactos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `diretores`
--
ALTER TABLE `diretores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_diretores_utilizador` (`utilizador_id`),
  ADD UNIQUE KEY `uq_diretores_numero` (`numero_funcionario`);

--
-- Indexes for table `disciplinas`
--
ALTER TABLE `disciplinas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_disciplinas_codigo` (`codigo`),
  ADD KEY `fk_disciplinas_turma` (`turma_id`),
  ADD KEY `fk_disciplinas_docente` (`docente_id`);

--
-- Indexes for table `docentes`
--
ALTER TABLE `docentes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_docentes_utilizador` (`utilizador_id`),
  ADD UNIQUE KEY `uq_docentes_numero` (`numero_mecanografico`);

--
-- Indexes for table `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_horarios_disciplina` (`disciplina_id`),
  ADD KEY `idx_horarios_dia` (`dia_semana`,`hora_inicio`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_password_resets_token` (`token_hash`),
  ADD KEY `idx_password_resets_user` (`utilizador_id`);

--
-- Indexes for table `pedidos_registo`
--
ALTER TABLE `pedidos_registo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_pedidos_registo_email` (`email`),
  ADD KEY `idx_pedidos_registo_turma` (`turma_id`);

--
<<<<<<< Updated upstream
-- Indexes for table `turmas`
=======
-- Índices para tabela `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_password_resets_token` (`token_hash`),
  ADD KEY `idx_password_resets_user` (`utilizador_id`);

--
-- Índices para tabela `turmas`
>>>>>>> Stashed changes
--
ALTER TABLE `turmas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_turmas_nome_ano` (`nome`,`ano_letivo`),
  ADD KEY `fk_turmas_diretor` (`diretor_id`);

--
-- Indexes for table `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_utilizadores_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alunos`
--
ALTER TABLE `alunos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `aulas_registadas`
--
ALTER TABLE `aulas_registadas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=186;

--
-- AUTO_INCREMENT for table `contactos`
--
ALTER TABLE `contactos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `diretores`
--
ALTER TABLE `diretores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `disciplinas`
--
ALTER TABLE `disciplinas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `docentes`
--
ALTER TABLE `docentes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `horarios`
--
<<<<<<< Updated upstream
ALTER TABLE `horarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
=======
ALTER TABLE `faltas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
>>>>>>> Stashed changes

--
-- AUTO_INCREMENT for table `password_resets`
--
<<<<<<< Updated upstream
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
=======
ALTER TABLE `justificacoes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
>>>>>>> Stashed changes

--
-- AUTO_INCREMENT for table `pedidos_registo`
--
ALTER TABLE `pedidos_registo`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
<<<<<<< Updated upstream
-- AUTO_INCREMENT for table `turmas`
=======
-- AUTO_INCREMENT de tabela `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `turmas`
>>>>>>> Stashed changes
--
ALTER TABLE `turmas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `utilizadores`
--
ALTER TABLE `utilizadores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alunos`
--
ALTER TABLE `alunos`
  ADD CONSTRAINT `fk_alunos_turma` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_alunos_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `aulas_registadas`
--
ALTER TABLE `aulas_registadas`
  ADD CONSTRAINT `fk_aulas_docente` FOREIGN KEY (`registado_por_id`) REFERENCES `docentes` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_aulas_horario` FOREIGN KEY (`horario_id`) REFERENCES `horarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `diretores`
--
ALTER TABLE `diretores`
  ADD CONSTRAINT `fk_diretores_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `disciplinas`
--
ALTER TABLE `disciplinas`
  ADD CONSTRAINT `fk_disciplinas_docente` FOREIGN KEY (`docente_id`) REFERENCES `docentes` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_disciplinas_turma` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `docentes`
--
ALTER TABLE `docentes`
  ADD CONSTRAINT `fk_docentes_utilizador` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `horarios`
--
ALTER TABLE `horarios`
  ADD CONSTRAINT `fk_horarios_disciplina` FOREIGN KEY (`disciplina_id`) REFERENCES `disciplinas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_password_resets_user` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pedidos_registo`
--
ALTER TABLE `pedidos_registo`
  ADD CONSTRAINT `fk_pedidos_registo_turma` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
<<<<<<< Updated upstream
-- Constraints for table `turmas`
=======
-- Limitadores para a tabela `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_password_resets_user` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `turmas`
>>>>>>> Stashed changes
--
ALTER TABLE `turmas`
  ADD CONSTRAINT `fk_turmas_diretor` FOREIGN KEY (`diretor_id`) REFERENCES `docentes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
