CREATE TABLE IF NOT EXISTS `tamano_equipo` (
  `id_tamano_equipo` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_tamano_equipo`),
  UNIQUE KEY `uq_tamano_equipo_codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tamano_equipo` (`codigo`, `nombre`) VALUES
('1', 'Solo yo'),
('2-5', 'De 2 a 5 profesionales'),
('6-20', 'De 6 a 20 profesionales'),
('21+', 'Más de 20 profesionales')
ON DUPLICATE KEY UPDATE `nombre` = VALUES(`nombre`), `activo` = 1;
