-- Migração: motivo da rejeição de uma justificação.
-- O aluno (e a direção) passam a ver por que motivo o pedido foi recusado.
-- Executar uma única vez numa base já criada com `eadox_v2.sql`:
--   phpMyAdmin → base eadox → SQL → colar e executar.
ALTER TABLE `justificacoes`
    ADD COLUMN `motivo_rejeicao` VARCHAR(500) NULL AFTER `avaliado_em`;
