USE `sistema_citas_medicas`;

ALTER TABLE `horarios`
  ADD COLUMN `fecha_atencion` date DEFAULT NULL AFTER `dia_semana`;
