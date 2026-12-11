USE `sistema_citas_medicas`;

ALTER TABLE `especialidades`
  MODIFY COLUMN `descripcion` varchar(500) DEFAULT NULL,
  ADD COLUMN `duracion` int(11) NOT NULL DEFAULT 30 AFTER `descripcion`,
  ADD COLUMN `estado` enum('Activa','Inactiva') NOT NULL DEFAULT 'Activa' AFTER `duracion`;
