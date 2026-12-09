# Cambios v5 -> v6 (seguridad y robustez)

1. **password_hash fuera del HTML**: `User::getAll/findById` ya no seleccionan `password_hash` (columnas explícitas).
2. **XSS en `onclick`**: nuevo helper `json_attr()` (`app/core/Helpers.php`) que escapa `< > & ' "`; reemplaza a `json_encode` en las 4 vistas.
3. **CSRF**: token por sesión (`Csrf`), `csrf_field()` en los 9 formularios POST y verificación global en `routers/web.php`. El logout ahora es un POST (botón "Salir").
4. **Sesión siempre vigente**: `AuthMiddleware::requireAuth()` recarga el usuario desde la BD en cada petición; si fue desactivado/eliminado se cierra la sesión, y los cambios de rol aplican al instante.
5. **Errores de BD correctos**: se distingue 1062 (duplicado), 1452 (referencia inexistente) y 1451 (tiene registros asociados); el resto se guarda en el log y se muestra un mensaje genérico.
6. **Validación en servidor**: `estado`, `id_rol`, categoría/proveedor, longitudes (descripción/dirección), `precio_venta >= precio_compra`, campos tipo arreglo (ya no dan error 500), `try/catch` en usuarios, y protecciones: el admin #1 no puede perder su rol ni desactivarse, y nadie puede cambiar su propio rol/estado.
7. **Validador menos agresivo**: se permiten letras dobles legítimas (ee, oo, dd, tt, mm, pp...) y los caracteres `( ) , % & +` en nombres de producto (PHP y JS actualizados).
8. **Seguridad básica**: límite de intentos de login (5 por usuario+IP / 20 por IP cada 15 min, tabla `tbl_login_intento`), cookie de sesión `HttpOnly` + `SameSite=Lax` (+`Secure` en HTTPS), cabeceras básicas, `.htaccess` que bloquea `app/ config/ database/ routers/`, credenciales/URL configurables por variables de entorno, y el error de conexión ya no muestra detalles en pantalla. Contraseña inicial de ejemplo nueva: `Abarrotes2026` (cámbiala al entrar).
9. **SQL no destructivo**: `bd_abarrotes.sql` usa `CREATE TABLE IF NOT EXISTS` e `INSERT IGNORE` (sin `DROP TABLE`).

## Si ya tienes datos
Ejecuta `database/agregar_seguridad.sql` en phpMyAdmin (crea `tbl_login_intento`). Sin esa tabla el sistema funciona, pero sin límite de intentos.
