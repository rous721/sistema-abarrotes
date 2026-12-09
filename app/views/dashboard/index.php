<?php
$error = $_SESSION['flash_error'] ?? null;
$success = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_success']);
$idRol = (int) ($user['id_rol'] ?? 0);
$isAdmin = ($idRol === 1);
$canInventario = in_array($idRol, [1, 2, 4], true);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../layouts/navbar.php'; ?>
<div class="container py-4">
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-muted small">Productos activos</div>
                <div class="fs-3 fw-bold text-primary"><?= $stats['total_productos'] ?></div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-muted small">Categorías</div>
                <div class="fs-3 fw-bold text-success"><?= $stats['total_categorias'] ?></div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-muted small">Proveedores</div>
                <div class="fs-3 fw-bold text-info"><?= $stats['total_proveedores'] ?></div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-muted small">Valor del inventario</div>
                <div class="fs-3 fw-bold text-dark">Bs <?= number_format($stats['valor_inventario'], 2) ?></div>
            </div></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                    <span>Alertas de stock mínimo</span>
                    <span class="badge bg-danger"><?= $stats['total_stock_bajo'] ?> por reponer</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Código</th><th>Producto</th><th>Categoría</th><th>Stock</th><th>Mínimo</th></tr>
                        </thead>
                        <tbody>
                        <?php if (empty($stats['alertas_stock'])): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">Sin alertas de stock bajo.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($stats['alertas_stock'] as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars($p['codigo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($p['nombre_producto'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($p['nombre_categoria'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="badge bg-danger"><?= (int) $p['stock'] ?></span></td>
                                <td><?= (int) $p['stock_minimo'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold">Privilegios de tu rol (<?= htmlspecialchars($user['nombre_rol'], ENT_QUOTES, 'UTF-8') ?>)</div>
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between"><span>Dashboard e inventario</span><span class="badge bg-success">Permitido</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Consultar Productos</span><span class="badge bg-success">Permitido</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>CRUD Productos / Stock</span><span class="badge <?= $canInventario ? 'bg-success' : 'bg-secondary' ?>"><?= $canInventario ? 'Permitido' : 'Solo lectura' ?></span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>CRUD Categorías y Proveedores</span><span class="badge <?= $canInventario ? 'bg-success' : 'bg-secondary' ?>"><?= $canInventario ? 'Permitido' : 'Restringido' ?></span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>CRUD Usuarios y Roles</span><span class="badge <?= $isAdmin ? 'bg-success' : 'bg-secondary' ?>"><?= $isAdmin ? 'Permitido' : 'Restringido' ?></span></li>
                </ul>
            </div>
        </div>
    </div>
</div>
</body>
</html>
