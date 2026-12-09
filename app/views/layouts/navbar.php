<?php
$ruta = $_GET['r'] ?? 'dashboard';
$idRol = (int) ($user['id_rol'] ?? 0);
$isAdmin = ($idRol === 1);
$canInventario = in_array($idRol, [1, 2, 4], true);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= htmlspecialchars(BASE_URL . '?r=dashboard', ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
        </a>
        <div class="collapse navbar-collapse show">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link <?= $ruta === 'dashboard' ? 'active fw-bold' : '' ?>" href="<?= BASE_URL ?>?r=dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link <?= $ruta === 'productos' ? 'active fw-bold' : '' ?>" href="<?= BASE_URL ?>?r=productos">Productos</a></li>
                <?php if ($canInventario): ?>
                <li class="nav-item"><a class="nav-link <?= $ruta === 'categorias' ? 'active fw-bold' : '' ?>" href="<?= BASE_URL ?>?r=categorias">Categorías</a></li>
                <li class="nav-item"><a class="nav-link <?= $ruta === 'proveedores' ? 'active fw-bold' : '' ?>" href="<?= BASE_URL ?>?r=proveedores">Proveedores</a></li>
                <?php endif; ?>
                <?php if ($isAdmin): ?>
                <li class="nav-item"><a class="nav-link <?= $ruta === 'usuarios' ? 'active fw-bold' : '' ?>" href="<?= BASE_URL ?>?r=usuarios">Usuarios</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white small">
                    <?= htmlspecialchars(trim($user['nombres'] . ' ' . $user['apellido_paterno'] . ' ' . $user['apellido_materno']), ENT_QUOTES, 'UTF-8') ?>
                    <span class="badge <?= $isAdmin ? 'bg-danger' : 'bg-dark' ?> ms-1"><?= htmlspecialchars($user['nombre_rol'], ENT_QUOTES, 'UTF-8') ?></span>
                </span>
                <form method="POST" action="<?= BASE_URL ?>?r=logout" class="m-0"><?= csrf_field() ?><button type="submit" class="btn btn-outline-light btn-sm">Salir</button></form>
            </div>
        </div>
    </div>
</nav>
