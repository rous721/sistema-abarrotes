-- Ejecuta esto en phpMyAdmin -> bd_abarrotes -> SQL para separar apellidos sin perder tus usuarios actuales
USE bd_abarrotes;

ALTER TABLE tbl_usuario
  ADD COLUMN apellido_paterno VARCHAR(20) NOT NULL DEFAULT '' AFTER nombres,
  ADD COLUMN apellido_materno VARCHAR(20) NOT NULL DEFAULT '' AFTER apellido_paterno;

UPDATE tbl_usuario
SET apellido_paterno = LEFT(TRIM(SUBSTRING_INDEX(apellidos, ' ', 1)), 20),
    apellido_materno = LEFT(TRIM(IF(LOCATE(' ', apellidos) > 0, SUBSTRING(apellidos, LOCATE(' ', apellidos) + 1), 'Sistema')), 20)
WHERE apellido_paterno = '';

ALTER TABLE tbl_usuario DROP COLUMN apellidos;
