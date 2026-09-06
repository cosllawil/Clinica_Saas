CREATE TABLE IF NOT EXISTS `zona_horaria` (
  `id_zona_horaria` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(60) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_zona_horaria`),
  UNIQUE KEY `uq_zona_horaria_codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `zona_horaria` (`codigo`, `nombre`) VALUES
('America/Lima', '(GMT-05:00) Lima'),
('America/Bogota', '(GMT-05:00) Bogotá'),
('America/Santiago', '(GMT-04:00) Santiago'),
('America/Buenos_Aires', '(GMT-03:00) Buenos Aires')
ON DUPLICATE KEY UPDATE `nombre` = VALUES(`nombre`), `activo` = 1;
