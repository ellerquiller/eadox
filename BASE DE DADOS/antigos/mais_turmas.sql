-- Dados de demonstração adicionais: 10.º B, 11.º A e 12.º A.
-- Cada disciplina tem um único docente. Inclui aulas e faltas para testar
-- os avisos de faltas (3, 6 e 11 faltas).
--
-- Executar depois de `justificacoes_edicao.sql`, numa base já criada:
--   phpMyAdmin → base eadox → SQL → colar e executar.
-- Usa INSERT IGNORE para poder ser executado sem duplicar linhas.

INSERT IGNORE INTO `utilizadores` (`id`, `nome`, `email`, `password_hash`, `perfil`, `estado`) VALUES
(12, 'Helena Duarte', 'helena.duarte@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'docente', 'ativo'),
(13, 'Pedro Nunes', 'pedro.nunes@escola.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'docente', 'ativo'),
(14, 'Lara Pinto', 'lara.pinto@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo'),
(15, 'Duarte Matos', 'duarte.matos@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo'),
(16, 'Eva Carvalho', 'eva.carvalho@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo'),
(17, 'Nuno Barbosa', 'nuno.barbosa@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo'),
(18, 'Alice Teixeira', 'alice.teixeira@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo'),
(19, 'Bruno Azevedo', 'bruno.azevedo@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo'),
(20, 'Clara Moreira', 'clara.moreira@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo'),
(21, 'Daniel Rocha', 'daniel.rocha@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo'),
(22, 'Ema Farias', 'ema.farias@aluno.pt', '$2y$10$mFUHvW774UnCm/Xcc9KALOZvdRD1wGXtMGfvPViYmWtdcZHGX5x/C', 'aluno', 'ativo');

INSERT IGNORE INTO `docentes` (`id`, `utilizador_id`, `numero_mecanografico`, `especialidade`, `ativo`) VALUES
(4, 11, 'D004', 'Direção e TIC', 1),
(5, 12, 'D005', 'Ciências e Biologia', 1),
(6, 13, 'D006', 'Economia e Contabilidade', 1);

INSERT IGNORE INTO `turmas` (`id`, `nome`, `ano_letivo`, `diretor_id`, `curso`) VALUES
(3, '10.º B', '2026/2027', 4, 'Ciências e Tecnologias'),
(4, '11.º A', '2026/2027', 5, 'Gestão e Economia'),
(5, '12.º A', '2026/2027', 6, 'Artes Visuais');

INSERT IGNORE INTO `alunos` (`id`, `utilizador_id`, `numero_aluno`, `data_nascimento`, `turma_id`) VALUES
(7, 14, 'A2026007', '2010-01-19', 3),
(8, 15, 'A2026008', '2010-04-27', 3),
(9, 16, 'A2026009', '2010-08-03', 3),
(10, 17, 'A2026010', '2009-02-11', 4),
(11, 18, 'A2026011', '2009-06-25', 4),
(12, 19, 'A2026012', '2009-10-08', 4),
(13, 20, 'A2026013', '2008-03-30', 5),
(14, 21, 'A2026014', '2008-07-14', 5),
(15, 22, 'A2026015', '2008-11-05', 5);

INSERT IGNORE INTO `disciplinas` (`id`, `nome`, `codigo`, `turma_id`, `docente_id`) VALUES
(8, 'Ciências Naturais', 'CN-10B', 3, 5),
(9, 'Física e Química', 'FQ-10B', 3, 5),
(10, 'TIC', 'TIC-10B', 3, 4),
(11, 'Economia', 'ECO-11A', 4, 6),
(12, 'Contabilidade', 'CONT-11A', 4, 5),
(13, 'Matemática A', 'MAT-11A', 4, 1),
(14, 'História da Arte', 'HART-12A', 5, 6),
(15, 'Desenho', 'DES-12A', 5, 3),
(16, 'Português', 'PORT-12A', 5, 2);

INSERT IGNORE INTO `horarios` (`id`, `disciplina_id`, `dia_semana`, `hora_inicio`, `hora_fim`, `sala`) VALUES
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

INSERT IGNORE INTO `aulas_registadas` (`horario_id`, `data_aula`, `registado_por_id`, `created_at`) VALUES
(21, '2026-09-14', 5, '2026-09-14 18:05:00'),
(25, '2026-09-14', 4, '2026-09-14 18:05:00'),
(31, '2026-09-14', 1, '2026-09-14 18:05:00'),
(37, '2026-09-14', 2, '2026-09-14 18:05:00'),
(23, '2026-09-15', 5, '2026-09-15 18:05:00'),
(27, '2026-09-15', 6, '2026-09-15 18:05:00'),
(28, '2026-09-15', 6, '2026-09-15 18:05:00'),
(33, '2026-09-15', 6, '2026-09-15 18:05:00'),
(22, '2026-09-16', 5, '2026-09-16 18:05:00'),
(29, '2026-09-16', 5, '2026-09-16 18:05:00'),
(32, '2026-09-16', 1, '2026-09-16 18:05:00'),
(35, '2026-09-16', 3, '2026-09-16 18:05:00'),
(24, '2026-09-17', 5, '2026-09-17 18:05:00'),
(34, '2026-09-17', 6, '2026-09-17 18:05:00'),
(38, '2026-09-17', 2, '2026-09-17 18:05:00'),
(26, '2026-09-18', 4, '2026-09-18 18:05:00'),
(30, '2026-09-18', 5, '2026-09-18 18:05:00'),
(36, '2026-09-18', 3, '2026-09-18 18:05:00'),
(21, '2026-09-21', 5, '2026-09-21 18:05:00'),
(25, '2026-09-21', 4, '2026-09-21 18:05:00'),
(31, '2026-09-21', 1, '2026-09-21 18:05:00'),
(37, '2026-09-21', 2, '2026-09-21 18:05:00'),
(23, '2026-09-22', 5, '2026-09-22 18:05:00'),
(27, '2026-09-22', 6, '2026-09-22 18:05:00'),
(28, '2026-09-22', 6, '2026-09-22 18:05:00'),
(33, '2026-09-22', 6, '2026-09-22 18:05:00'),
(22, '2026-09-23', 5, '2026-09-23 18:05:00'),
(29, '2026-09-23', 5, '2026-09-23 18:05:00'),
(32, '2026-09-23', 1, '2026-09-23 18:05:00'),
(35, '2026-09-23', 3, '2026-09-23 18:05:00'),
(24, '2026-09-24', 5, '2026-09-24 18:05:00'),
(34, '2026-09-24', 6, '2026-09-24 18:05:00'),
(38, '2026-09-24', 2, '2026-09-24 18:05:00'),
(26, '2026-09-25', 4, '2026-09-25 18:05:00'),
(30, '2026-09-25', 5, '2026-09-25 18:05:00'),
(36, '2026-09-25', 3, '2026-09-25 18:05:00');

INSERT IGNORE INTO `faltas` (`aluno_id`, `disciplina_id`, `registado_por_id`, `data_falta`, `tipo`, `estado`, `observacoes`, `created_at`, `horario_id`) VALUES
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

UPDATE `justificacoes` SET `motivo_rejeicao` = 'O documento não comprova a falta indicada.' WHERE `id` = 8;
UPDATE `justificacoes` SET `motivo_rejeicao` = 'Justificação enviada fora do prazo.' WHERE `id` = 18;
