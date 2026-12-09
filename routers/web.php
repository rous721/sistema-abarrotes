<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/controllers/AppController.php';

$ruta = $_GET['r'] ?? 'login';

// CSRF: todo POST debe traer el token de la sesión (los formularios lo incluyen con csrf_field()).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Csrf::verify()) {
    $_SESSION['flash_error'] = 'El formulario expiró o no es válido. Inténtalo de nuevo.';
    header('Location: ' . BASE_URL . '?r=' . (empty($_SESSION['user']) ? 'login' : 'dashboard'));
    exit;
}

try {
    $db = (new Database())->getConnection();
} catch (PDOException $e) {
    // El detalle (host, usuario, etc.) va al log del servidor, no a la pantalla.
    error_log('[sistema_abarrotes] Error de conexión: ' . $e->getMessage());
    http_response_code(500);
    echo 'No se pudo conectar a la base de datos. Revisa la configuración en config/database.php.';
    exit;
}

AuthMiddleware::setDb($db);
$ctrl = new AppController($db);

switch ($ruta) {
    case 'login':       AuthMiddleware::requireGuest(); $ctrl->login(); break;
    case 'logout':      $ctrl->logout(); break;
    case 'dashboard':   AuthMiddleware::requireAuth();  $ctrl->dashboard(); break;

    case 'productos':           AuthMiddleware::requireAuth();       $ctrl->productos(); break;
    case 'producto_guardar':    AuthMiddleware::requireInventario(); $ctrl->productoGuardar(); break;
    case 'producto_eliminar':   AuthMiddleware::requireInventario(); $ctrl->productoEliminar(); break;

    case 'categorias':          AuthMiddleware::requireInventario(); $ctrl->categorias(); break;
    case 'categoria_guardar':   AuthMiddleware::requireInventario(); $ctrl->categoriaGuardar(); break;
    case 'categoria_eliminar':  AuthMiddleware::requireInventario(); $ctrl->categoriaEliminar(); break;

    case 'proveedores':         AuthMiddleware::requireInventario(); $ctrl->proveedores(); break;
    case 'proveedor_guardar':   AuthMiddleware::requireInventario(); $ctrl->proveedorGuardar(); break;
    case 'proveedor_eliminar':  AuthMiddleware::requireInventario(); $ctrl->proveedorEliminar(); break;

    case 'usuarios':            AuthMiddleware::requireAdmin(); $ctrl->usuarios(); break;
    case 'usuario_guardar':     AuthMiddleware::requireAdmin(); $ctrl->usuarioGuardar(); break;
    case 'usuario_eliminar':    AuthMiddleware::requireAdmin(); $ctrl->usuarioEliminar(); break;

    default:
        http_response_code(404);
        echo 'Ruta no encontrada';
        break;
}
