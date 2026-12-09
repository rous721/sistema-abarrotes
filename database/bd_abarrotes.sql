-- Base de Datos: bd_abarrotes (Sistema de Control para Tienda de Abarrotes)
CREATE DATABASE IF NOT EXISTS bd_abarrotes
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE bd_abarrotes;

-- Este script es NO destructivo: crea lo que falte y no borra ni sobrescribe datos existentes.
-- Si de verdad quieres reinstalar desde cero (BORRA TODOS LOS DATOS), ejecuta antes, a mano:
--   DROP TABLE IF EXISTS tbl_login_intento, tbl_producto, tbl_proveedor, tbl_categoria, tbl_usuario, tbl_rol;

CREATE TABLE IF NOT EXISTS tbl_rol (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(150) NULL,
    estado TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS tbl_usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL DEFAULT 2,
    nombres VARCHAR(100) NOT NULL,
    apellido_paterno VARCHAR(20) NOT NULL,
    apellido_materno VARCHAR(20) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    estado TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_acceso DATETIME NULL,
    fecha_actualizacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_usuario_rol FOREIGN KEY (id_rol) REFERENCES tbl_rol(id_rol)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS tbl_categoria (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria VARCHAR(100) NOT NULL UNIQUE,
    descripcion VARCHAR(200) NULL,
    estado TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS tbl_proveedor (
    id_proveedor INT AUTO_INCREMENT PRIMARY KEY,
    razon_social VARCHAR(150) NOT NULL,
    nit VARCHAR(20) NOT NULL UNIQUE,
    telefono VARCHAR(20) NOT NULL,
    direccion VARCHAR(200) NULL,
    estado TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS tbl_producto (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT NOT NULL,
    id_proveedor INT NOT NULL,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    nombre_producto VARCHAR(150) NOT NULL,
    descripcion VARCHAR(255) NULL,
    precio_compra DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    precio_venta DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock INT NOT NULL DEFAULT 0,
    stock_minimo INT NOT NULL DEFAULT 5,
    estado TINYINT(1) NOT NULL DEFAULT 1,
    fecha_actualizacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_producto_categoria FOREIGN KEY (id_categoria) REFERENCES tbl_categoria(id_categoria)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_producto_proveedor FOREIGN KEY (id_proveedor) REFERENCES tbl_proveedor(id_proveedor)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Intentos fallidos de inicio de sesión (límite contra fuerza bruta)
CREATE TABLE IF NOT EXISTS tbl_login_intento (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    identificador VARCHAR(100) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_intento_ip_fecha (ip, fecha),
    INDEX idx_intento_ident (identificador, ip, fecha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Roles iniciales
INSERT IGNORE INTO tbl_rol (id_rol, nombre_rol, descripcion, estado) VALUES
(1, 'admin', 'Administrador con acceso completo a todos los módulos y usuarios', 1),
(2, 'empleado', 'Gestión operativa de productos, categorías y proveedores', 1),
(3, 'vendedor', 'Consulta de productos, precios y existencias (solo lectura)', 1),
(4, 'almacenero', 'Control de inventario, stock mínimo, categorías y proveedores', 1);

-- Usuarios iniciales (contraseña inicial: Abarrotes2026 -> cámbiala apenas inicies sesión, desde el módulo Usuarios)
INSERT IGNORE INTO tbl_usuario (id_usuario, id_rol, nombres, apellido_paterno, apellido_materno, usuario, correo, password_hash, estado) VALUES
(1, 1, 'Rosmery', 'Administradora', 'Principal', 'admin', 'admin@abarrotes.local', '$2y$12$oHz/vQu54lJ1hGD9Js7gwO4nqEtO9PLe4RLdrOtEbZrliyobaQB5e', 1),
(2, 2, 'Carlos', 'Lopez', 'Mamani', 'empleado', 'empleado@abarrotes.local', '$2y$12$oHz/vQu54lJ1hGD9Js7gwO4nqEtO9PLe4RLdrOtEbZrliyobaQB5e', 1);

-- Categorías de ejemplo
INSERT IGNORE INTO tbl_categoria (id_categoria, nombre_categoria, descripcion, estado) VALUES
(1, 'Abarrotes', 'Arroz, azúcar, fideos, harinas y granos', 1),
(2, 'Bebidas', 'Gaseosas, jugos, aguas y refrescos', 1),
(3, 'Lácteos', 'Leche, yogur, quesos y mantequilla', 1),
(4, 'Limpieza', 'Detergentes, jabones y desinfectantes', 1);

-- Proveedores de ejemplo
INSERT IGNORE INTO tbl_proveedor (id_proveedor, razon_social, nit, telefono, direccion, estado) VALUES
(1, 'Distribuidora Andina S.R.L.', '1020304050', '71234567', 'Av. Buenos Aires N° 450, La Paz', 1),
(2, 'Lácteos del Altiplano S.A.', '2030405060', '76543210', 'Zona El Alto, Av. 6 de Marzo', 1);

-- Productos de ejemplo (incluye productos con stock bajo para ver alertas en Dashboard)
INSERT IGNORE INTO tbl_producto (id_producto, id_categoria, id_proveedor, codigo, nombre_producto, descripcion, precio_compra, precio_venta, stock, stock_minimo, estado) VALUES
(1, 1, 1, 'AB-001', 'Arroz Grano de Oro 1kg', 'Bolsa de arroz seleccionado 1kg', 7.50, 9.50, 40, 10, 1),
(2, 1, 1, 'AB-002', 'Azúcar Blanca Guabirá 1kg', 'Azúcar refinada bolsa 1kg', 6.00, 8.00, 6, 10, 1),
(3, 2, 1, 'BE-001', 'Agua Vital 2L', 'Botella de agua sin gas 2 litros', 4.50, 6.50, 25, 8, 1),
(4, 3, 2, 'LA-001', 'Leche Pil Entera 946ml', 'Leche pasteurizada en bolsa', 5.80, 7.20, 4, 12, 1);
