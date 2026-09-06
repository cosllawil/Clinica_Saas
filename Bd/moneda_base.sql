CREATE TABLE IF NOT EXISTS `moneda_base` (
  `id_moneda` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `codigo` varchar(10) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_moneda`),
  UNIQUE KEY `uq_moneda_base_codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `moneda_base` (`codigo`, `nombre`) VALUES
('PEN', 'Soles (S/)'),
('USD', 'Dólares ($)'),
('EUR', 'Euros (€)')
ON DUPLICATE KEY UPDATE `nombre` = VALUES(`nombre`), `activo` = 1;
