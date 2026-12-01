SET NAMES utf8mb4;

INSERT IGNORE INTO `roles` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Administrador', 'Acceso total al sistema'),
(2, 'Cliente', 'Usuario registrado desde la web');

INSERT IGNORE INTO `categorias` (`id`, `nombre`, `descripcion`, `activo`) VALUES
(1, 'Panadería', 'Panes frescos del día', 1),
(2, 'Pastelería', 'Postres y tortas', 1),
(3, 'Bebidas', 'Café y bebidas calientes', 1);

INSERT INTO `productos` (
    `nombre`,
    `descripcion`,
    `categoria_id`,
    `unidad_id`,
    `precio_venta`,
    `stock_actual`,
    `stock_minimo`,
    `disponible`,
    `activo`
) VALUES
('Pan Queso Grande', 'Pan grande relleno de queso fresco.', 1, 1, 8000.00, 30.000, 5.000, 1, 1),
('Pan Grande de Coco Miel', 'Pan grande dulce con coco y miel.', 1, 1, 8500.00, 30.000, 5.000, 1, 1),
('Pan Hawaiano Grande', 'Pan grande especial con piña y queso.', 1, 1, 8500.00, 30.000, 5.000, 1, 1),
('Pan de Coco Pequeño', 'Pan tradicional pequeño con coco rallado.', 1, 1, 1000.00, 50.000, 10.000, 1, 1),
('Pan Rollo', 'Pan rollo tradicional suave y dorado.', 1, 1, 800.00, 60.000, 10.000, 1, 1),
('Pan Blandito', 'Pan blandito fresco de consumo diario.', 1, 1, 800.00, 60.000, 10.000, 1, 1),
('Pan Hojaldrado', 'Pan de masa hojaldrada crocante.', 1, 1, 1200.00, 50.000, 10.000, 1, 1),
('Pan Calentano', 'Pan calentano tradicional.', 1, 1, 1000.00, 50.000, 10.000, 1, 1),
('Roscón', 'Roscón tradicional relleno.', 1, 1, 1500.00, 40.000, 8.000, 1, 1),
('Pera', 'Pan dulce tradicional tipo pera.', 1, 1, 1500.00, 40.000, 8.000, 1, 1)
ON DUPLICATE KEY UPDATE
    `descripcion` = VALUES(`descripcion`),
    `categoria_id` = VALUES(`categoria_id`),
    `unidad_id` = VALUES(`unidad_id`),
    `precio_venta` = VALUES(`precio_venta`),
    `stock_minimo` = VALUES(`stock_minimo`),
    `disponible` = VALUES(`disponible`),
    `activo` = VALUES(`activo`);
