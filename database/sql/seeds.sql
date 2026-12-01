-- Datos iniciales de productos para el esquema PANIA.
-- Este archivo NO selecciona ni crea una base de datos. Antes de ejecutarlo,
-- el operador debe seleccionar explícitamente una base de pruebas preparada.
-- Requiere las categorías "Panadería" y la unidad "Unidad".
-- Las rutas de imagen son relativas a public/.

SET NAMES utf8mb4;

-- Catálogos de referencia que ya formaban parte de este archivo.
INSERT IGNORE INTO roles (nombre, descripcion) VALUES
  ('admin', 'Administrador del sistema'),
  ('empleado', 'Personal de la panadería'),
  ('cliente', 'Cliente registrado');

INSERT IGNORE INTO categorias (nombre, descripcion) VALUES
  ('Panadería', 'Panes frescos del día'),
  ('Pasteles', 'Pasteles y tortas'),
  ('Galletas', 'Galletas artesanales'),
  ('Bebidas', 'Café, té y bebidas frías'),
  ('Salados', 'Empanadas y pasabocas');

INSERT IGNORE INTO unidades_medida (nombre, abreviatura) VALUES
  ('Unidad', 'und'),
  ('Kilogramo', 'kg'),
  ('Gramo', 'g');

INSERT INTO productos (
  nombre, descripcion, imagen, categoria_id, origen, unidad_id,
  precio_venta, stock_actual, stock_minimo, disponible, activo
) VALUES
  ('Pan Queso Grande', 'Pan grande relleno de queso fresco.', 'assets/images/products/pan-queso-grande.jpg', (SELECT id FROM categorias WHERE nombre = 'Panadería'), 'ELABORADO', (SELECT id FROM unidades_medida WHERE nombre = 'Unidad'), 8000.00, 30.000, 5.000, 1, 1),
  ('Pan Grande de Coco Miel', 'Pan grande dulce con coco y miel.', 'assets/images/products/pan-grande-coco-miel.jpg', (SELECT id FROM categorias WHERE nombre = 'Panadería'), 'ELABORADO', (SELECT id FROM unidades_medida WHERE nombre = 'Unidad'), 8500.00, 30.000, 5.000, 1, 1),
  ('Pan Hawaiano Grande', 'Pan grande especial con piña y queso.', 'assets/images/products/pan-hawaiano-grande.jpg', (SELECT id FROM categorias WHERE nombre = 'Panadería'), 'ELABORADO', (SELECT id FROM unidades_medida WHERE nombre = 'Unidad'), 8500.00, 30.000, 5.000, 1, 1),
  ('Pan de Coco Pequeño', 'Pan tradicional pequeño con coco rallado.', 'assets/images/products/pan-coco-pequeno.jpg', (SELECT id FROM categorias WHERE nombre = 'Panadería'), 'ELABORADO', (SELECT id FROM unidades_medida WHERE nombre = 'Unidad'), 1000.00, 50.000, 10.000, 1, 1),
  ('Pan Rollo', 'Pan rollo tradicional suave y dorado.', 'assets/images/products/pan-rollo.jpg', (SELECT id FROM categorias WHERE nombre = 'Panadería'), 'ELABORADO', (SELECT id FROM unidades_medida WHERE nombre = 'Unidad'), 800.00, 60.000, 10.000, 1, 1),
  ('Pan Blandito', 'Pan blandito fresco de consumo diario.', 'assets/images/products/pan-blandito.jpg', (SELECT id FROM categorias WHERE nombre = 'Panadería'), 'ELABORADO', (SELECT id FROM unidades_medida WHERE nombre = 'Unidad'), 800.00, 60.000, 10.000, 1, 1),
  ('Pan Hojaldrado', 'Pan de masa hojaldrada crocante.', 'assets/images/products/pan-hojaldrado.jpg', (SELECT id FROM categorias WHERE nombre = 'Panadería'), 'ELABORADO', (SELECT id FROM unidades_medida WHERE nombre = 'Unidad'), 1200.00, 50.000, 10.000, 1, 1),
  ('Pan Calentano', 'Pan calentano tradicional.', 'assets/images/products/pan-calentano.jpg', (SELECT id FROM categorias WHERE nombre = 'Panadería'), 'ELABORADO', (SELECT id FROM unidades_medida WHERE nombre = 'Unidad'), 1000.00, 50.000, 10.000, 1, 1),
  ('Roscón', 'Roscón tradicional relleno.', 'assets/images/products/roscon.jpg', (SELECT id FROM categorias WHERE nombre = 'Panadería'), 'ELABORADO', (SELECT id FROM unidades_medida WHERE nombre = 'Unidad'), 1500.00, 40.000, 8.000, 1, 1),
  ('Pera', 'Pan dulce tradicional tipo pera.', 'assets/images/products/pera.jpg', (SELECT id FROM categorias WHERE nombre = 'Panadería'), 'ELABORADO', (SELECT id FROM unidades_medida WHERE nombre = 'Unidad'), 1500.00, 40.000, 8.000, 1, 1)
ON DUPLICATE KEY UPDATE
  descripcion = VALUES(descripcion),
  imagen = VALUES(imagen),
  categoria_id = VALUES(categoria_id),
  origen = VALUES(origen),
  unidad_id = VALUES(unidad_id),
  precio_venta = VALUES(precio_venta),
  stock_minimo = VALUES(stock_minimo),
  disponible = VALUES(disponible),
  activo = VALUES(activo);

