<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';

class AuthMiddleware
{
    private static ?PDO $db = null;

    public static function setDb(PDO $db): void
    {
        self::$db = $db;
    }

    public static function requireAuth(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '?r=login');
            exit;
        }

        // Revalida contra la BD en cada petición: si el usuario fue desactivado, eliminado
        // o cambió de rol, el cambio se aplica de inmediato sin esperar a que cierre sesión.
        if (self::$db !== null) {
            $fresco = (new User(self::$db))->findActiveById((int) ($_SESSION['user']['id_usuario'] ?? 0));
            if ($fresco === null) {
                unset($_SESSION['user']);
                session_regenerate_id(true);
                $_SESSION['flash_error'] = 'Tu sesión ya no es válida. Inicia sesión nuevamente.';
                header('Location: ' . BASE_URL . '?r=login');
                exit;
            }
            $_SESSION['user'] = $fresco;
        }
    }

    public static function requireGuest(): void
    {
        if (!empty($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '?r=dashboard');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireRoles([1], 'Acceso denegado: módulo exclusivo para el Administrador.');
    }

    public static function requireInventario(): void
    {
        // Roles: 1=admin, 2=empleado, 4=almacenero (vendedor=3 solo puede consultar productos)
        self::requireRoles([1, 2, 4], 'Acceso denegado: tu rol no tiene permiso para modificar inventario.');
    }

    public static function requireRoles(array $allowedRoles, string $mensaje = 'Acceso denegado para tu rol.'): void
    {
        self::requireAuth();
        $idRol = (int) ($_SESSION['user']['id_rol'] ?? 0);
        if (!in_array($idRol, $allowedRoles, true)) {
            $_SESSION['flash_error'] = $mensaje;
            header('Location: ' . BASE_URL . '?r=dashboard');
            exit;
        }
    }
}
