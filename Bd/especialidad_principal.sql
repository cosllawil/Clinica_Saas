CREATE TABLE IF NOT EXISTS `especialidad_principal` (
  `id_especialidad` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(60) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_especialidad`),
  UNIQUE KEY `uq_especialidad_principal_codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `especialidad_principal` (`codigo`, `nombre`) VALUES
('odontologia', 'Odontología'),
('ginecologia', 'Ginecología y Obstetricia'),
('oftalmologia', 'Oftalmología'),
('medicina_general', 'Medicina General (Estándar)')
ON DUPLICATE KEY UPDATE `nombre` = VALUES(`nombre`), `activo` = 1;
