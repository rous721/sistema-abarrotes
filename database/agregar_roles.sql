-- Ejecuta esto en phpMyAdmin -> bd_abarrotes -> SQL si ya tienes datos y no quieres borrar nada
USE bd_abarrotes;

INSERT IGNORE INTO tbl_rol (id_rol, nombre_rol, descripcion, estado) VALUES
(1, 'admin', 'Administrador con acceso completo a todos los módulos y usuarios', 1),
(2, 'empleado', 'Gestión operativa de productos, categorías y proveedores', 1),
(3, 'vendedor', 'Consulta de productos, precios y existencias (solo lectura)', 1),
(4, 'almacenero', 'Control de inventario, stock mínimo, categorías y proveedores', 1);
