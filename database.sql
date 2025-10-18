-- Base de datos para Dotaciones Toronto Store
-- Sistema de tienda en línea con arquitectura MVC

CREATE DATABASE IF NOT EXISTS dotacionesTorontoBD;
USE dotacionesTorontoBD;

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(200) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    direccion VARCHAR(200),
    telefono VARCHAR(20),
    role ENUM('cliente', 'administrador') DEFAULT 'cliente',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de productos
CREATE TABLE producto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    imagen VARCHAR(255) DEFAULT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT(11) NOT NULL,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de ventas
CREATE TABLE venta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Tabla de detalles de venta
CREATE TABLE detalle_venta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venta_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT(11) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (venta_id) REFERENCES venta(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES producto(id) ON DELETE CASCADE
);

-- Tabla de mensajes de contacto
CREATE TABLE mensajes_contacto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100),
    direccion VARCHAR(200),
    telefono VARCHAR(20),
    mensaje VARCHAR(500),
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Usuarios de ejemplo
-- Contraseñas en texto plano (SIN CIFRAR)
INSERT INTO usuarios (nombre, email, clave, role) VALUES
('Administrador', 'admin@dotacionestoronto.com', 'admin123', 'administrador'),
('Juan Pérez', 'juan.perez@email.com', 'password123', 'cliente'),
('María García', 'maria.garcia@email.com', 'password123', 'cliente'),
('Carlos López', 'carlos.lopez@email.com', 'password123', 'cliente');

-- Productos de ejemplo
INSERT INTO producto (nombre, descripcion, imagen, precio, stock) VALUES
('Laptop Gaming HP Pavilion', 'Laptop de alto rendimiento para gaming y trabajo profesional con procesador Intel i7, 16GB RAM y tarjeta gráfica dedicada', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400', 899.99, 15),
('Smartphone Samsung Galaxy S24', 'Smartphone premium con cámara de 108MP, pantalla AMOLED de 6.2 pulgadas y procesador Snapdragon 8 Gen 3', 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400', 749.99, 25),
('Auriculares Sony WH-1000XM4', 'Auriculares inalámbricos con cancelación de ruido líder en la industria y batería de 30 horas', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400', 349.99, 30),
('Monitor Gaming ASUS ROG', 'Monitor gaming de 27 pulgadas con resolución 4K, frecuencia de actualización de 144Hz y tecnología G-Sync', 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=400', 599.99, 12),
('Teclado Mecánico Logitech', 'Teclado mecánico gaming con switches Cherry MX Blue, retroiluminación RGB y construcción de aluminio', 'https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=400', 129.99, 40),
('Mouse Gaming Razer DeathAdder', 'Mouse gaming ergonómico con sensor óptico de 20,000 DPI y switches ópticos', 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400', 79.99, 50),
('Tablet iPad Pro 12.9"', 'Tablet profesional con pantalla Liquid Retina XDR de 12.9 pulgadas y chip M2 para máximo rendimiento', 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=400', 1099.99, 8),
('Smartwatch Apple Watch Series 9', 'Reloj inteligente con GPS, monitor de frecuencia cardíaca, resistencia al agua y pantalla Always-On', 'https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?w=400', 399.99, 20),
('Cámara Canon EOS R5', 'Cámara mirrorless profesional con sensor de 45MP, grabación de video 8K y estabilización de imagen', 'https://images.unsplash.com/photo-1502920917128-1aa500764c74?w=400', 3899.99, 5),
('Impresora 3D Creality Ender 3', 'Impresora 3D FDM con área de impresión de 220x220x250mm, perfecta para principiantes y profesionales', 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=400', 199.99, 15);

-- Ventas de ejemplo
INSERT INTO venta (usuario_id, total, fecha) VALUES
(2, 1649.98, '2024-01-15 10:30:00'),
(3, 429.98, '2024-01-16 14:20:00'),
(2, 899.99, '2024-01-17 09:15:00'),
(4, 129.99, '2024-01-18 16:45:00'),
(3, 209.98, '2024-01-19 11:30:00');

-- Detalles de ventas de ejemplo
INSERT INTO detalle_venta (venta_id, producto_id, cantidad, precio) VALUES
(1, 1, 1, 899.99),
(1, 2, 1, 749.99),
(2, 3, 1, 349.99),
(2, 5, 1, 79.99),
(3, 1, 1, 899.99),
(4, 5, 1, 129.99),
(5, 5, 1, 79.99),
(5, 6, 1, 129.99);

-- Mensajes de contacto de ejemplo
INSERT INTO mensajes_contacto (nombre, email, telefono, mensaje) VALUES
('Ana Rodríguez', 'ana.rodriguez@email.com', '+1-555-0123', 'Hola, me interesa saber si tienen disponibilidad del iPhone 15 Pro Max en color azul. ¿Podrían contactarme?'),
('Roberto Silva', 'roberto.silva@email.com', '+1-555-0456', 'Buenos días, necesito información sobre garantías y políticas de devolución. Gracias.'),
('Laura Martínez', 'laura.martinez@email.com', '+1-555-0789', '¿Tienen planes de financiamiento disponibles? Estoy interesada en una laptop para trabajo.'),
('Miguel Torres', 'miguel.torres@email.com', '+1-555-0321', 'Hola, quisiera saber si hacen envíos a domicilio y cuáles son los costos. Saludos.'),
('Carmen López', 'carmen.lopez@email.com', '+1-555-0654', 'Buenas tardes, me gustaría recibir información sobre los productos gaming que tienen disponibles.');

-- Índices para optimizar consultas
CREATE INDEX idx_usuarios_email ON usuarios(email);
CREATE INDEX idx_usuarios_role ON usuarios(role);
CREATE INDEX idx_producto_nombre ON producto(nombre);
CREATE INDEX idx_venta_usuario ON venta(usuario_id);
CREATE INDEX idx_venta_fecha ON venta(fecha);
CREATE INDEX idx_detalle_venta_producto ON detalle_venta(producto_id);
CREATE INDEX idx_mensajes_fecha ON mensajes_contacto(fecha);

-- Vista para estadísticas de ventas
CREATE VIEW vista_estadisticas_ventas AS
SELECT 
    DATE(v.fecha) as fecha_venta,
    COUNT(v.id) as total_ventas,
    SUM(v.total) as ingresos_totales,
    AVG(v.total) as promedio_venta
FROM venta v
GROUP BY DATE(v.fecha)
ORDER BY fecha_venta DESC;

-- Vista para productos más vendidos
CREATE VIEW vista_productos_mas_vendidos AS
SELECT 
    p.id,
    p.nombre,
    p.precio,
    SUM(dv.cantidad) as total_vendido,
    SUM(dv.cantidad * dv.precio) as ingresos_generados
FROM producto p
JOIN detalle_venta dv ON p.id = dv.producto_id
GROUP BY p.id, p.nombre, p.precio
ORDER BY total_vendido DESC;

-- Procedimiento almacenado para actualizar stock después de una venta
DELIMITER //
CREATE PROCEDURE ActualizarStockDespuesVenta(
    IN p_producto_id INT,
    IN p_cantidad_vendida INT
)
BEGIN
    UPDATE producto 
    SET stock = stock - p_cantidad_vendida 
    WHERE id = p_producto_id AND stock >= p_cantidad_vendida;
    
    SELECT ROW_COUNT() as filas_actualizadas;
END //
DELIMITER ;

-- Trigger para validar stock antes de insertar detalle de venta
DELIMITER //
CREATE TRIGGER validar_stock_antes_venta
BEFORE INSERT ON detalle_venta
FOR EACH ROW
BEGIN
    DECLARE stock_disponible INT;
    
    SELECT stock INTO stock_disponible 
    FROM producto 
    WHERE id = NEW.producto_id;
    
    IF stock_disponible < NEW.cantidad THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Stock insuficiente para realizar la venta';
    END IF;
END //
DELIMITER ;

-- Función para calcular el total de una venta
DELIMITER //
CREATE FUNCTION CalcularTotalVenta(p_venta_id INT) 
RETURNS DECIMAL(10,2)
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE total DECIMAL(10,2) DEFAULT 0;
    
    SELECT SUM(cantidad * precio) INTO total
    FROM detalle_venta
    WHERE venta_id = p_venta_id;
    
    RETURN COALESCE(total, 0);
END //
DELIMITER ;

-- Comentarios sobre la estructura
-- Esta base de datos está diseñada para una tienda en línea con:
-- 1. Sistema de usuarios con roles (cliente/administrador)
-- 2. Catálogo de productos con control de stock
-- 3. Sistema de ventas con detalles
-- 4. Mensajes de contacto
-- 5. Optimizaciones con índices y vistas
-- 6. Procedimientos y funciones para lógica de negocio
-- 7. Triggers para validaciones automáticas
