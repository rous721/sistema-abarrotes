-- Ejecuta esto en phpMyAdmin -> bd_abarrotes -> SQL si YA tienes datos (no borra nada).
-- Crea la tabla que usa el límite de intentos de inicio de sesión.
USE bd_abarrotes;

CREATE TABLE IF NOT EXISTS tbl_login_intento (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    identificador VARCHAR(100) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_intento_ip_fecha (ip, fecha),
    INDEX idx_intento_ident (identificador, ip, fecha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- CONTRASEÑAS: si tu base ya tiene los usuarios 'admin' y 'empleado' con la contraseña antigua ("password"),
-- cámbialas desde el módulo Usuarios (inicia sesión como admin -> Editar -> nueva contraseña).
-- O, si prefieres por SQL, ejecuta esto para dejar la contraseña "Abarrotes2026" (cámbiala después):
-- UPDATE tbl_usuario SET password_hash = '$2y$12$oHz/vQu54lJ1hGD9Js7gwO4nqEtO9PLe4RLdrOtEbZrliyobaQB5e' WHERE usuario IN ('admin', 'empleado');
