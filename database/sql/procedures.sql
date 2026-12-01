-- =====================================================================
-- 03_ProcedimientosAlmacenados.sql  |  Ejecutar TERCERO
-- En phpMyAdmin: pestaña SQL, pegar todo y pulsar "Continuar".
-- (phpMyAdmin respeta DELIMITER // en la pestaña SQL; si te da error,
--  escribe // en el campo "Delimitador" bajo el cuadro de texto.)
-- =====================================================================
USE panaderia_db;

DROP PROCEDURE IF EXISTS sp_registrar_usuario;
DROP PROCEDURE IF EXISTS sp_consultar_usuario;
DROP PROCEDURE IF EXISTS sp_asignar_rol;
DROP PROCEDURE IF EXISTS sp_historial_pedidos_cliente;
DROP PROCEDURE IF EXISTS sp_detalle_pedido;
DROP PROCEDURE IF EXISTS sp_actualizar_estado_pedido;
DROP PROCEDURE IF EXISTS sp_ajustar_stock;
DROP PROCEDURE IF EXISTS sp_crear_reservacion;
DROP PROCEDURE IF EXISTS sp_cambiar_estado_reservacion;
DROP PROCEDURE IF EXISTS sp_producto_crear;
DROP PROCEDURE IF EXISTS sp_producto_actualizar;
DROP PROCEDURE IF EXISTS sp_producto_eliminar;
DROP PROCEDURE IF EXISTS sp_producto_listar;

DELIMITER //

-- ---------------------------------------------------------------------
-- 1) Registrar usuario (rol 'cliente' por defecto)
-- OJO: p_password_hash debe venir ya hasheado (bcrypt de Laravel).
-- Prueba:
--   CALL sp_registrar_usuario('Ana Pérez','ana@correo.com','$2y$12$hashDePrueba','3001112233');
-- ---------------------------------------------------------------------
CREATE PROCEDURE sp_registrar_usuario(
  IN p_nombre VARCHAR(120),
  IN p_email VARCHAR(190),
  IN p_password_hash VARCHAR(255),
  IN p_telefono VARCHAR(20)
)
BEGIN
  DECLARE v_rol BIGINT UNSIGNED;

  IF EXISTS (SELECT 1 FROM usuarios WHERE email = p_email) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El correo ya está registrado';
  END IF;

  SELECT id INTO v_rol FROM roles WHERE nombre = 'cliente' LIMIT 1;
  IF v_rol IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Falta el rol cliente: ejecuta 02_DatosIniciales.sql';
  END IF;

  INSERT INTO usuarios (rol_id, nombre, email, password, telefono)
  VALUES (v_rol, p_nombre, p_email, p_password_hash, p_telefono);

  SELECT LAST_INSERT_ID() AS usuario_id;
END //

-- ---------------------------------------------------------------------
-- 2) Consultar usuario por correo
-- Prueba: CALL sp_consultar_usuario('ana@correo.com');
-- ---------------------------------------------------------------------
CREATE PROCEDURE sp_consultar_usuario(IN p_email VARCHAR(190))
BEGIN
  SELECT u.id, u.nombre, u.email, u.telefono, r.nombre AS rol, u.activo, u.created_at
  FROM usuarios u
  JOIN roles r ON r.id = u.rol_id
  WHERE u.email = p_email;
END //

-- ---------------------------------------------------------------------
-- 3) Asignar rol (para convertirte en admin después de registrarte)
-- Prueba: CALL sp_asignar_rol('ana@correo.com','admin');
-- ---------------------------------------------------------------------
CREATE PROCEDURE sp_asignar_rol(IN p_email VARCHAR(190), IN p_rol VARCHAR(50))
BEGIN
  DECLARE v_rol BIGINT UNSIGNED;

  SELECT id INTO v_rol FROM roles WHERE nombre = p_rol LIMIT 1;
  IF v_rol IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Rol inexistente';
  END IF;

  UPDATE usuarios SET rol_id = v_rol WHERE email = p_email;
  IF ROW_COUNT() = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Usuario no encontrado o ya tenía ese rol';
  END IF;
END //

-- ---------------------------------------------------------------------
-- 4) Historial de pedidos de un cliente
-- Prueba: CALL sp_historial_pedidos_cliente(1);
-- ---------------------------------------------------------------------
CREATE PROCEDURE sp_historial_pedidos_cliente(IN p_usuario_id BIGINT UNSIGNED)
BEGIN
  SELECT p.id AS pedido_id, p.created_at AS fecha, p.estado, p.metodo_pago,
         p.subtotal, p.descuento, p.total,
         (SELECT COUNT(*) FROM detalles_pedido d WHERE d.pedido_id = p.id) AS items
  FROM pedidos p
  WHERE p.usuario_id = p_usuario_id
  ORDER BY p.created_at DESC;
END //

-- ---------------------------------------------------------------------
-- 5) Detalle de un pedido
-- Prueba: CALL sp_detalle_pedido(1);
-- ---------------------------------------------------------------------
CREATE PROCEDURE sp_detalle_pedido(IN p_pedido_id BIGINT UNSIGNED)
BEGIN
  SELECT d.id, pr.nombre AS producto, d.cantidad, d.precio_unitario, d.subtotal
  FROM detalles_pedido d
  JOIN productos pr ON pr.id = d.producto_id
  WHERE d.pedido_id = p_pedido_id;
END //

-- ---------------------------------------------------------------------
-- 6) Actualizar estado de pedido (si se cancela, devuelve el stock)
-- Prueba: CALL sp_actualizar_estado_pedido(1,'preparando');
-- ---------------------------------------------------------------------
CREATE PROCEDURE sp_actualizar_estado_pedido(
  IN p_pedido_id BIGINT UNSIGNED,
  IN p_estado VARCHAR(20)
)
BEGIN
  DECLARE v_actual VARCHAR(20);

  IF p_estado NOT IN ('pendiente','preparando','listo','entregado','cancelado') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Estado no válido';
  END IF;

  SELECT estado INTO v_actual FROM pedidos WHERE id = p_pedido_id;
  IF v_actual IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Pedido no encontrado';
  END IF;

  IF p_estado = 'cancelado' AND v_actual <> 'cancelado' THEN
    INSERT INTO movimientos_inventario (producto_id, tipo, cantidad, motivo)
    SELECT producto_id, 'entrada', cantidad, CONCAT('Cancelación pedido #', p_pedido_id)
    FROM detalles_pedido WHERE pedido_id = p_pedido_id;

    UPDATE productos pr
    JOIN detalles_pedido d ON d.producto_id = pr.id
    SET pr.stock = pr.stock + d.cantidad
    WHERE d.pedido_id = p_pedido_id;
  END IF;

  UPDATE pedidos SET estado = p_estado WHERE id = p_pedido_id;
  SELECT id, estado, total FROM pedidos WHERE id = p_pedido_id;
END //

-- ---------------------------------------------------------------------
-- 7) Ajustar stock (cantidad positiva = entrada, negativa = salida)
-- Prueba: CALL sp_ajustar_stock(1, 20, 'Producción del día', NULL);
-- ---------------------------------------------------------------------
CREATE PROCEDURE sp_ajustar_stock(
  IN p_producto_id BIGINT UNSIGNED,
  IN p_cantidad INT,
  IN p_motivo VARCHAR(255),
  IN p_usuario_id BIGINT UNSIGNED
)
BEGIN
  DECLARE v_stock INT;

  SELECT stock INTO v_stock FROM productos WHERE id = p_producto_id FOR UPDATE;
  IF v_stock IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Producto no encontrado';
  END IF;
  IF v_stock + p_cantidad < 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock insuficiente para el ajuste';
  END IF;

  UPDATE productos SET stock = stock + p_cantidad WHERE id = p_producto_id;

  INSERT INTO movimientos_inventario (producto_id, usuario_id, tipo, cantidad, motivo)
  VALUES (p_producto_id, p_usuario_id,
          IF(p_cantidad >= 0, 'entrada', 'salida'), ABS(p_cantidad), p_motivo);

  SELECT id, nombre, stock FROM productos WHERE id = p_producto_id;
END //

-- ---------------------------------------------------------------------
-- 8) Crear reservación (valida capacidad y choque de horario)
-- Prueba: CALL sp_crear_reservacion(1, 1, '2026-12-05', '10:00:00', 2, 'Cumpleaños');
-- (el usuario 1 debe existir: regístrate primero)
-- ---------------------------------------------------------------------
CREATE PROCEDURE sp_crear_reservacion(
  IN p_usuario_id BIGINT UNSIGNED,
  IN p_mesa_id BIGINT UNSIGNED,
  IN p_fecha DATE,
  IN p_hora TIME,
  IN p_personas INT,
  IN p_notas VARCHAR(255)
)
BEGIN
  DECLARE v_capacidad INT;

  SELECT capacidad INTO v_capacidad FROM mesas WHERE id = p_mesa_id AND activa = 1;
  IF v_capacidad IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Mesa inexistente o inactiva';
  END IF;
  IF p_personas > v_capacidad THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La mesa no tiene capacidad suficiente';
  END IF;
  IF EXISTS (SELECT 1 FROM reservaciones
             WHERE mesa_id = p_mesa_id AND fecha = p_fecha AND hora = p_hora
               AND estado IN ('pendiente','confirmada')) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La mesa ya está reservada en ese horario';
  END IF;

  INSERT INTO reservaciones (usuario_id, mesa_id, fecha, hora, personas, notas)
  VALUES (p_usuario_id, p_mesa_id, p_fecha, p_hora, p_personas, p_notas);

  SELECT LAST_INSERT_ID() AS reservacion_id;
END //

-- ---------------------------------------------------------------------
-- 9) Cambiar estado de reservación
-- Prueba: CALL sp_cambiar_estado_reservacion(1,'confirmada');
-- ---------------------------------------------------------------------
CREATE PROCEDURE sp_cambiar_estado_reservacion(
  IN p_id BIGINT UNSIGNED,
  IN p_estado VARCHAR(20)
)
BEGIN
  IF p_estado NOT IN ('pendiente','confirmada','cancelada','completada') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Estado no válido';
  END IF;

  UPDATE reservaciones SET estado = p_estado WHERE id = p_id;
  IF ROW_COUNT() = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Reservación no encontrada o sin cambios';
  END IF;

  SELECT id, estado, fecha, hora FROM reservaciones WHERE id = p_id;
END //

-- ---------------------------------------------------------------------
-- 10-13) CRUD de productos
-- Pruebas:
--   CALL sp_producto_crear('Dona glaseada','Panes'... ver abajo);
-- ---------------------------------------------------------------------
-- CREATE. Prueba: CALL sp_producto_crear(1,'Dona glaseada','Dona con glaseado',1.40,40);
CREATE PROCEDURE sp_producto_crear(
  IN p_categoria_id BIGINT UNSIGNED,
  IN p_nombre VARCHAR(120),
  IN p_descripcion TEXT,
  IN p_precio DECIMAL(10,2),
  IN p_stock INT
)
BEGIN
  INSERT INTO productos (categoria_id, nombre, descripcion, precio, stock)
  VALUES (p_categoria_id, p_nombre, p_descripcion, p_precio, p_stock);
  SELECT LAST_INSERT_ID() AS producto_id;
END //

-- READ. Prueba: CALL sp_producto_listar(NULL);   o   CALL sp_producto_listar(1);
CREATE PROCEDURE sp_producto_listar(IN p_categoria_id BIGINT UNSIGNED)
BEGIN
  SELECT p.id, c.nombre AS categoria, p.nombre, p.precio, p.stock, p.en_oferta, p.precio_oferta, p.activo
  FROM productos p
  JOIN categorias c ON c.id = p.categoria_id
  WHERE p.activo = 1 AND (p_categoria_id IS NULL OR p.categoria_id = p_categoria_id)
  ORDER BY c.nombre, p.nombre;
END //

-- UPDATE. Prueba: CALL sp_producto_actualizar(1,'Pan francés',1.60,95);
CREATE PROCEDURE sp_producto_actualizar(
  IN p_id BIGINT UNSIGNED,
  IN p_nombre VARCHAR(120),
  IN p_precio DECIMAL(10,2),
  IN p_stock INT
)
BEGIN
  UPDATE productos SET nombre = p_nombre, precio = p_precio, stock = p_stock WHERE id = p_id;
  SELECT id, nombre, precio, stock FROM productos WHERE id = p_id;
END //

-- DELETE (lógico, para no romper pedidos antiguos). Prueba: CALL sp_producto_eliminar(9);
CREATE PROCEDURE sp_producto_eliminar(IN p_id BIGINT UNSIGNED)
BEGIN
  UPDATE productos SET activo = 0 WHERE id = p_id;
  SELECT id, nombre, activo FROM productos WHERE id = p_id;
END //

DELIMITER ;