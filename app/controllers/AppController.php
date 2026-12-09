<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Validator.php';
require_once __DIR__ . '/../core/Helpers.php';
require_once __DIR__ . '/../core/LoginThrottle.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Categoria.php';
require_once __DIR__ . '/../models/Proveedor.php';
require_once __DIR__ . '/../models/Producto.php';

class AppController
{
    private User $userModel;
    private Categoria $catModel;
    private Proveedor $provModel;
    private Producto $prodModel;
    private LoginThrottle $throttle;

    public function __construct(PDO $db)
    {
        $this->userModel = new User($db);
        $this->catModel  = new Categoria($db);
        $this->provModel = new Proveedor($db);
        $this->prodModel = new Producto($db);
        $this->throttle  = new LoginThrottle($db);
    }

    // ------------------------------------------------------------------
    // Utilidades internas
    // ------------------------------------------------------------------

    /** Lee un campo POST siempre como string (si llega como arreglo o no existe, devuelve ''). */
    private function in(string $key): string
    {
        $v = $_POST[$key] ?? '';
        return is_string($v) ? $v : '';
    }

    /** Estado enviado por el formulario: 0 o 1; null si es cualquier otro valor. */
    private function estadoPost(): ?int
    {
        $v = $this->in('estado');
        return ($v === '0' || $v === '1') ? (int) $v : null;
    }

    private function redirect(string $ruta): void
    {
        header('Location: ' . BASE_URL . '?r=' . $ruta);
        exit;
    }

    private function codigoMysql(PDOException $e): int
    {
        return (int) ($e->errorInfo[1] ?? 0);
    }

    /** Mensaje para errores al guardar: 1062 = duplicado, 1452 = llave foránea inexistente. */
    private function errorGuardado(PDOException $e, string $msgDuplicado, string $msgFk = 'La categoría o el proveedor seleccionado no existe.'): string
    {
        $codigo = $this->codigoMysql($e);
        if ($codigo === 1062) {
            return $msgDuplicado;
        }
        if ($codigo === 1452) {
            return $msgFk;
        }
        error_log('[sistema_abarrotes] ' . $e->getMessage());
        return 'No se pudo guardar por un error interno. Inténtalo de nuevo.';
    }

    /** Mensaje para errores al eliminar: 1451 = tiene registros asociados. */
    private function errorEliminado(PDOException $e, string $msgAsociados): string
    {
        if ($this->codigoMysql($e) === 1451) {
            return $msgAsociados;
        }
        error_log('[sistema_abarrotes] ' . $e->getMessage());
        return 'No se pudo eliminar por un error interno. Inténtalo de nuevo.';
    }

    // ------------------------------------------------------------------
    // Autenticación
    // ------------------------------------------------------------------

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require __DIR__ . '/../views/auth/login.php';
            return;
        }

        $identificador = trim($this->in('correo'));

        if ($this->throttle->bloqueado($identificador)) {
            $_SESSION['flash_error'] = 'Demasiados intentos fallidos. Espera 15 minutos e inténtalo de nuevo.';
            $this->redirect('login');
        }

        $user = $this->userModel->verifyCredentials($identificador, $this->in('password'));
        if (!$user) {
            $this->throttle->registrarFallo($identificador);
            $_SESSION['flash_error'] = 'Usuario/correo o contraseña incorrectos.';
            $this->redirect('login');
        }

        $this->throttle->limpiar($identificador);
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        $this->redirect('dashboard');
    }

    /** El cierre de sesión solo se acepta por POST (con token CSRF), no por un simple enlace. */
    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(empty($_SESSION['user']) ? 'login' : 'dashboard');
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $p['path'],
                'domain'   => $p['domain'],
                'secure'   => $p['secure'],
                'httponly' => $p['httponly'],
                'samesite' => $p['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
        $this->redirect('login');
    }

    public function dashboard(): void
    {
        $user = $_SESSION['user'];
        $stats = $this->prodModel->getDashboardStats();
        require __DIR__ . '/../views/dashboard/index.php';
    }

    // ------------------------------------------------------------------
    // PRODUCTOS
    // ------------------------------------------------------------------

    public function productos(): void
    {
        $user = $_SESSION['user'];
        $q = trim((string) ($_GET['q'] ?? ''));
        $productos = $this->prodModel->getAll($q);
        $categorias = $this->catModel->getActivas();
        $proveedores = $this->provModel->getActivos();
        require __DIR__ . '/../views/productos/index.php';
    }

    private function validarProducto(array $d, ?int $estado): ?string
    {
        if (!Validator::validarCodigo($d['codigo'])) {
            return 'El código debe tener entre 2 y 50 caracteres alfanuméricos (se permiten - y _).';
        }
        if (!Validator::validarNombreProducto($d['nombre_producto'])) {
            return 'El nombre del producto es inválido (2 a 150 caracteres: letras, números, espacios y . - / ( ) , % & +; sin 3+ letras iguales seguidas).';
        }
        if (!Validator::validarDecimalPositivo($d['precio_compra'], true) || !Validator::validarDecimalPositivo($d['precio_venta'], false)) {
            return 'Los precios deben ser números válidos (precio de venta mayor a 0).';
        }
        if ((float) $d['precio_venta'] < (float) $d['precio_compra']) {
            return 'El precio de venta no puede ser menor al precio de compra.';
        }
        if (!Validator::validarEnteroNoNegativo($d['stock']) || !Validator::validarEnteroNoNegativo($d['stock_minimo'])) {
            return 'El stock y stock mínimo deben ser enteros no negativos.';
        }
        if (mb_strlen($d['descripcion']) > 255) {
            return 'La descripción no puede superar los 255 caracteres.';
        }
        if ($d['id_categoria'] <= 0 || $d['id_proveedor'] <= 0) {
            return 'Selecciona una categoría y un proveedor válidos.';
        }
        if ($estado === null) {
            return 'El estado seleccionado no es válido.';
        }
        return null;
    }

    public function productoGuardar(): void
    {
        $id = (int) $this->in('id_producto');
        $estado = $this->estadoPost();
        $d = [
            'id_categoria'    => (int) $this->in('id_categoria'),
            'id_proveedor'    => (int) $this->in('id_proveedor'),
            'codigo'          => trim($this->in('codigo')),
            'nombre_producto' => trim($this->in('nombre_producto')),
            'descripcion'     => trim($this->in('descripcion')),
            'precio_compra'   => trim($this->in('precio_compra')),
            'precio_venta'    => trim($this->in('precio_venta')),
            'stock'           => trim($this->in('stock')),
            'stock_minimo'    => trim($this->in('stock_minimo')),
        ];

        $error = $this->validarProducto($d, $estado);
        if ($error === null && $id > 0 && $this->prodModel->findById($id) === null) {
            $error = 'El producto que intentas editar ya no existe.';
        }
        if ($error !== null) {
            $_SESSION['flash_error'] = $error;
            $this->redirect('productos');
        }

        $d['estado'] = $estado;
        try {
            if ($id > 0) {
                $this->prodModel->update($id, $d);
                $_SESSION['flash_success'] = 'Producto actualizado correctamente.';
            } else {
                $this->prodModel->create($d);
                $_SESSION['flash_success'] = 'Producto registrado correctamente.';
            }
        } catch (PDOException $e) {
            $_SESSION['flash_error'] = $this->errorGuardado($e, 'Error: el código de producto ya existe.');
        }
        $this->redirect('productos');
    }

    public function productoEliminar(): void
    {
        $id = (int) $this->in('id_producto');
        if ($id > 0) {
            try {
                $this->prodModel->delete($id);
                $_SESSION['flash_success'] = 'Producto eliminado.';
            } catch (PDOException $e) {
                $_SESSION['flash_error'] = $this->errorEliminado($e, 'No se puede eliminar: el producto tiene registros asociados.');
            }
        }
        $this->redirect('productos');
    }

    // ------------------------------------------------------------------
    // CATEGORÍAS
    // ------------------------------------------------------------------

    public function categorias(): void
    {
        $user = $_SESSION['user'];
        $q = trim((string) ($_GET['q'] ?? ''));
        $categorias = $this->catModel->getAll($q);
        require __DIR__ . '/../views/categorias/index.php';
    }

    public function categoriaGuardar(): void
    {
        $id = (int) $this->in('id_categoria');
        $nombre = trim($this->in('nombre_categoria'));
        $descripcion = trim($this->in('descripcion'));
        $estado = $this->estadoPost();

        $error = null;
        if (!Validator::validarTextoSoloLetras($nombre, 2, 100)) {
            $error = 'El nombre de categoría solo debe contener letras (sin 3+ letras iguales seguidas).';
        } elseif (mb_strlen($descripcion) > 200) {
            $error = 'La descripción no puede superar los 200 caracteres.';
        } elseif ($estado === null) {
            $error = 'El estado seleccionado no es válido.';
        } elseif ($id > 0 && $this->catModel->findById($id) === null) {
            $error = 'La categoría que intentas editar ya no existe.';
        }

        if ($error !== null) {
            $_SESSION['flash_error'] = $error;
            $this->redirect('categorias');
        }

        try {
            if ($id > 0) {
                $this->catModel->update($id, $nombre, $descripcion, $estado);
                $_SESSION['flash_success'] = 'Categoría actualizada.';
            } else {
                $this->catModel->create($nombre, $descripcion, $estado);
                $_SESSION['flash_success'] = 'Categoría registrada.';
            }
        } catch (PDOException $e) {
            $_SESSION['flash_error'] = $this->errorGuardado($e, 'Esa categoría ya existe.');
        }
        $this->redirect('categorias');
    }

    public function categoriaEliminar(): void
    {
        $id = (int) $this->in('id_categoria');
        try {
            $this->catModel->delete($id);
            $_SESSION['flash_success'] = 'Categoría eliminada.';
        } catch (PDOException $e) {
            $_SESSION['flash_error'] = $this->errorEliminado($e, 'No se puede eliminar: tiene productos asociados.');
        }
        $this->redirect('categorias');
    }

    // ------------------------------------------------------------------
    // PROVEEDORES
    // ------------------------------------------------------------------

    public function proveedores(): void
    {
        $user = $_SESSION['user'];
        $q = trim((string) ($_GET['q'] ?? ''));
        $proveedores = $this->provModel->getAll($q);
        require __DIR__ . '/../views/proveedores/index.php';
    }

    public function proveedorGuardar(): void
    {
        $id = (int) $this->in('id_proveedor');
        $estado = $this->estadoPost();
        $d = [
            'razon_social' => trim($this->in('razon_social')),
            'nit'          => trim($this->in('nit')),
            'telefono'     => trim($this->in('telefono')),
            'direccion'    => trim($this->in('direccion')),
        ];

        $error = null;
        if (!Validator::validarRazonSocial($d['razon_social'])) {
            $error = 'La razón social es inválida (mínimo 2 caracteres).';
        } elseif (!Validator::validarNit($d['nit'])) {
            $error = 'El NIT debe tener entre 5 y 20 dígitos/guiones.';
        } elseif (!Validator::validarTelefono($d['telefono'])) {
            $error = 'El teléfono debe tener entre 6 y 20 dígitos.';
        } elseif (mb_strlen($d['direccion']) > 200) {
            $error = 'La dirección no puede superar los 200 caracteres.';
        } elseif ($estado === null) {
            $error = 'El estado seleccionado no es válido.';
        } elseif ($id > 0 && $this->provModel->findById($id) === null) {
            $error = 'El proveedor que intentas editar ya no existe.';
        }

        if ($error !== null) {
            $_SESSION['flash_error'] = $error;
            $this->redirect('proveedores');
        }

        $d['estado'] = $estado;
        try {
            if ($id > 0) {
                $this->provModel->update($id, $d);
                $_SESSION['flash_success'] = 'Proveedor actualizado.';
            } else {
                $this->provModel->create($d);
                $_SESSION['flash_success'] = 'Proveedor registrado.';
            }
        } catch (PDOException $e) {
            $_SESSION['flash_error'] = $this->errorGuardado($e, 'Ya existe un proveedor con ese NIT.');
        }
        $this->redirect('proveedores');
    }

    public function proveedorEliminar(): void
    {
        $id = (int) $this->in('id_proveedor');
        try {
            $this->provModel->delete($id);
            $_SESSION['flash_success'] = 'Proveedor eliminado.';
        } catch (PDOException $e) {
            $_SESSION['flash_error'] = $this->errorEliminado($e, 'No se puede eliminar: tiene productos asociados.');
        }
        $this->redirect('proveedores');
    }

    // ------------------------------------------------------------------
    // USUARIOS (SOLO ADMIN)
    // ------------------------------------------------------------------

    public function usuarios(): void
    {
        $user = $_SESSION['user'];
        $q = trim((string) ($_GET['q'] ?? ''));
        $usuarios = $this->userModel->getAll($q);
        $roles = $this->userModel->getRoles();
        require __DIR__ . '/../views/usuarios/index.php';
    }

    public function usuarioGuardar(): void
    {
        $id = (int) $this->in('id_usuario');
        $miId = (int) $_SESSION['user']['id_usuario'];
        $miRol = (int) $_SESSION['user']['id_rol'];

        if ($id === 1 && $miId !== 1) {
            $_SESSION['flash_error'] = 'No tienes permiso para editar al administrador principal (#1).';
            $this->redirect('usuarios');
        }

        $nom = trim($this->in('nombres'));
        $app = trim($this->in('apellido_paterno'));
        $apm = trim($this->in('apellido_materno'));
        $usu = trim($this->in('usuario'));
        $cor = trim($this->in('correo'));
        $pas = $this->in('password');
        $idRol = (int) $this->in('id_rol');
        $estado = $this->estadoPost();

        $rolesValidos = array_map(
            static fn(array $r): int => (int) $r['id_rol'],
            $this->userModel->getRoles()
        );

        $error = null;
        if (!Validator::validarNombres($nom)) {
            $error = 'Ingresa entre 1 y 3 nombres (solo letras, sin números ni 3+ letras iguales seguidas).';
        } elseif (!Validator::validarTextoSoloLetras($app, 2, 20)) {
            $error = 'El apellido paterno solo debe contener letras (máx. 20 caracteres, sin 3+ letras iguales seguidas).';
        } elseif (!Validator::validarTextoSoloLetras($apm, 2, 20)) {
            $error = 'El apellido materno solo debe contener letras (máx. 20 caracteres, sin 3+ letras iguales seguidas).';
        } elseif (!Validator::validarUsuario($usu)) {
            $error = 'Usuario inválido (3 a 50 caracteres alfanuméricos o _).';
        } elseif (!Validator::validarCorreo($cor)) {
            $error = 'Correo electrónico inválido.';
        } elseif (($id === 0 || $pas !== '') && ($pe = Validator::validarPassword($pas)) !== null) {
            $error = $pe;
        } elseif (!in_array($idRol, $rolesValidos, true)) {
            $error = 'Selecciona un rol válido.';
        } elseif ($estado === null) {
            $error = 'El estado seleccionado no es válido.';
        } elseif ($id > 0 && $this->userModel->findById($id) === null) {
            $error = 'El usuario que intentas editar ya no existe.';
        } elseif ($id === 1 && ($idRol !== 1 || $estado !== 1)) {
            $error = 'El administrador principal (#1) debe conservar el rol admin y permanecer activo.';
        } elseif ($id > 0 && $id === $miId && ($estado !== 1 || $idRol !== $miRol)) {
            $error = 'No puedes cambiar tu propio rol ni desactivar tu propia cuenta.';
        } elseif (($dup = $this->userModel->existsDuplicate($cor, $usu, $id > 0 ? $id : null)) !== null) {
            $error = $dup;
        }

        if ($error !== null) {
            $_SESSION['flash_error'] = $error;
            $this->redirect('usuarios');
        }

        $d = [
            'id_rol'           => $idRol,
            'nombres'          => $nom,
            'apellido_paterno' => $app,
            'apellido_materno' => $apm,
            'usuario'          => $usu,
            'correo'           => $cor,
            'password'         => $pas,
            'estado'           => $estado,
        ];

        try {
            if ($id > 0) {
                $this->userModel->update($id, $d);
                $_SESSION['flash_success'] = 'Usuario actualizado.';
            } else {
                $this->userModel->create($d);
                $_SESSION['flash_success'] = 'Usuario registrado.';
            }
        } catch (PDOException $e) {
            $_SESSION['flash_error'] = $this->errorGuardado($e, 'Ese correo o nombre de usuario ya está registrado.', 'El rol seleccionado no existe.');
        }
        $this->redirect('usuarios');
    }

    public function usuarioEliminar(): void
    {
        $id = (int) $this->in('id_usuario');
        if ($id === 1) {
            $_SESSION['flash_error'] = 'No se puede eliminar al administrador principal (#1).';
        } elseif ($id === (int) $_SESSION['user']['id_usuario']) {
            $_SESSION['flash_error'] = 'No puedes eliminar tu propia cuenta activa.';
        } elseif ($id > 0) {
            try {
                $this->userModel->delete($id);
                $_SESSION['flash_success'] = 'Usuario eliminado.';
            } catch (PDOException $e) {
                $_SESSION['flash_error'] = $this->errorEliminado($e, 'No se puede eliminar: el usuario tiene registros asociados.');
            }
        }
        $this->redirect('usuarios');
    }
}
