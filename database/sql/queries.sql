-- =====================================================================
-- 05_ConsultasPersonalizadas.sql  |  Consultas de verificación y pruebas
-- Ejecutar de a una (selecciona la consulta y pulsa "Continuar").
-- =====================================================================
USE panaderia_db;

-- ---------- A) Verificar que todo se creó ----------
SHOW TABLES;                          -- deben salir 17 tablas
SHOW PROCEDURE STATUS WHERE Db = 'panaderia_db';
SHOW TRIGGERS;

-- Conteo rápido de datos iniciales
SELECT 'roles' AS tabla, COUNT(*) AS filas FROM roles
UNION ALL SELECT 'categorias', COUNT(*) FROM categorias
UNION ALL SELECT 'productos',  COUNT(*) FROM productos
UNION ALL SELECT 'sedes',      COUNT(*) FROM sedes
UNION ALL SELECT 'mesas',      COUNT(*) FROM mesas
UNION ALL SELECT 'cupones',    COUNT(*) FROM cupones;

-- Relaciones (llaves foráneas) existentes
SELECT TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'panaderia_db' AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY TABLE_NAME;

-- ---------- B) Usuarios y sesiones (login / logout) ----------
-- Después de registrarte en la app:
SELECT u.id, u.nombre, u.email, r.nombre AS rol, u.activo, u.created_at
FROM usuarios u JOIN roles r ON r.id = u.rol_id;

-- Después de iniciar sesión: debe aparecer una fila con tu user_id
SELECT s.id, s.user_id, u.email, s.ip_address, FROM_UNIXTIME(s.last_activity) AS ultima_actividad
FROM sessions s LEFT JOIN usuarios u ON u.id = s.user_id
ORDER BY s.last_activity DESC;

-- Sesiones de usuarios autenticados (tras cerrar sesión, user_id pasa a NULL / se regenera)
SELECT COUNT(*) AS sesiones_con_login FROM sessions WHERE user_id IS NOT NULL;

-- Volverte admin (reemplaza el correo)
-- CALL sp_asignar_rol('tu@correo.com', 'admin');

-- ---------- C) CRUD de productos ----------
CALL sp_producto_listar(NULL);                                  -- READ
CALL sp_producto_crear(1, 'Dona glaseada', 'Dona con glaseado', 1.40, 40);   -- CREATE
CALL sp_producto_actualizar(1, 'Pan francés', 1.60, 95);        -- UPDATE
-- CALL sp_producto_eliminar(9);                                -- DELETE (lógico; usa el id real)

-- ---------- D) Prueba de pedido con stock (requiere un usuario registrado, id 1) ----------
INSERT INTO pedidos (usuario_id, sede_id, subtotal, total)
VALUES (1, 1, 3.00, 3.00);
SET @pedido := LAST_INSERT_ID();

INSERT INTO detalles_pedido (pedido_id, producto_id, cantidad, precio_unitario, subtotal)
VALUES (@pedido, 1, 2, 1.50, 3.00);          -- el trigger descuenta stock

SELECT id, nombre, stock FROM productos WHERE id = 1;           -- stock bajó en 2
SELECT * FROM movimientos_inventario ORDER BY id DESC LIMIT 5;

CALL sp_historial_pedidos_cliente(1);
CALL sp_detalle_pedido(@pedido);
CALL sp_actualizar_estado_pedido(@pedido, 'preparando');
CALL sp_actualizar_estado_pedido(@pedido, 'cancelado');         -- devuelve el stock

-- ---------- E) Reservaciones ----------
CALL sp_crear_reservacion(1, 1, '2026-12-05', '10:00:00', 2, 'Prueba');
CALL sp_cambiar_estado_reservacion(1, 'confirmada');

SELECT r.id, u.nombre AS cliente, s.nombre AS sede, m.numero AS mesa, r.fecha, r.hora, r.personas, r.estado
FROM reservaciones r
JOIN usuarios u ON u.id = r.usuario_id
JOIN mesas m ON m.id = r.mesa_id
JOIN sedes s ON s.id = m.sede_id
ORDER BY r.fecha, r.hora;

-- ---------- F) Reportes útiles ----------
-- Productos con poco stock
SELECT id, nombre, stock FROM productos WHERE activo = 1 AND stock <= 10 ORDER BY stock;

-- Ventas por estado
SELECT estado, COUNT(*) AS pedidos, SUM(total) AS total FROM pedidos GROUP BY estado;

-- Favoritos de un usuario
SELECT p.nombre, p.precio FROM favoritos f JOIN productos p ON p.id = f.producto_id WHERE f.usuario_id = 1;