-- =====================================================================
-- 04_Disparadores.sql  |  Ejecutar CUARTO
-- Al insertar un detalle de pedido: valida y descuenta stock y deja
-- registro en movimientos_inventario.
-- =====================================================================
USE panaderia_db;

DROP TRIGGER IF EXISTS trg_detalles_pedido_bi;
DROP TRIGGER IF EXISTS trg_detalles_pedido_ai;

DELIMITER //

CREATE TRIGGER trg_detalles_pedido_bi
BEFORE INSERT ON detalles_pedido
FOR EACH ROW
BEGIN
  DECLARE v_stock INT;
  SELECT stock INTO v_stock FROM productos WHERE id = NEW.producto_id;
  IF v_stock IS NULL OR v_stock < NEW.cantidad THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock insuficiente para el producto';
  END IF;
END //

CREATE TRIGGER trg_detalles_pedido_ai
AFTER INSERT ON detalles_pedido
FOR EACH ROW
BEGIN
  UPDATE productos SET stock = stock - NEW.cantidad WHERE id = NEW.producto_id;
  INSERT INTO movimientos_inventario (producto_id, tipo, cantidad, motivo)
  VALUES (NEW.producto_id, 'salida', NEW.cantidad, CONCAT('Pedido #', NEW.pedido_id));
END //

DELIMITER ;