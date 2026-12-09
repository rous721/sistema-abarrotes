<?php
$error = $_SESSION['flash_error'] ?? null;
$success = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_success']);
$canInventario = in_array((int) ($user['id_rol'] ?? 0), [1, 2, 4], true);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../layouts/navbar.php'; ?>
<div class="container py-4">
    <h3 class="mb-3">Productos</h3>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

    <?php if ($canInventario): ?>
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold" id="prodFormTitle">Registrar producto</div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>?r=producto_guardar" id="prodForm" data-js-validate="producto" novalidate><?= csrf_field() ?>
                <input type="hidden" name="id_producto" id="id_producto" value="0">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Código</label>
                        <input type="text" class="form-control" name="codigo" id="codigo" placeholder="Ej. AB-001">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Nombre del producto</label>
                        <input type="text" class="form-control" name="nombre_producto" id="nombre_producto" placeholder="Ej. Arroz 1kg">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Categoría</label>
                        <select class="form-select" name="id_categoria" id="id_categoria">
                            <?php foreach ($categorias as $c): ?>
                                <option value="<?= (int) $c['id_categoria'] ?>"><?= htmlspecialchars($c['nombre_categoria'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Proveedor</label>
                        <select class="form-select" name="id_proveedor" id="id_proveedor">
                            <?php foreach ($proveedores as $pr): ?>
                                <option value="<?= (int) $pr['id_proveedor'] ?>"><?= htmlspecialchars($pr['razon_social'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Descripción</label>
                        <input type="text" class="form-control" name="descripcion" id="descripcion" maxlength="255" placeholder="Opcional">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Precio compra</label>
                        <input type="text" class="form-control" name="precio_compra" id="precio_compra" placeholder="0.00">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Precio venta</label>
                        <input type="text" class="form-control" name="precio_venta" id="precio_venta" placeholder="0.00">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label small fw-semibold">Stock</label>
                        <input type="text" class="form-control" name="stock" id="stock" placeholder="0">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label small fw-semibold">Stock mín.</label>
                        <input type="text" class="form-control" name="stock_minimo" id="stock_minimo" value="5">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Estado</label>
                        <select class="form-select" name="estado" id="estado">
                            <option value="1">Activo</option><option value="0">Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary btn-sm">Guardar producto</button>
                    <button type="button" class="btn btn-secondary btn-sm d-none" id="btnCancelProd" onclick="resetProd()">Cancelar edición</button>
                </div>
            </form>
        </div>
    </div>

    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="GET" action="<?= BASE_URL ?>" class="row g-2 mb-3">
                <input type="hidden" name="r" value="productos">
                <div class="col-md-4"><input type="text" class="form-control" name="q" value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>" placeholder="Buscar por código, nombre, categoría..."></div>
                <div class="col-auto"><button class="btn btn-outline-secondary">Buscar</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Código</th><th>Producto</th><th>Categoría</th><th>Proveedor</th><th>P. Compra</th><th>P. Venta</th><th>Stock</th><th>Estado</th><?php if ($canInventario): ?><th>Acciones</th><?php endif; ?></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($productos as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['codigo'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($p['nombre_producto'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($p['nombre_categoria'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($p['razon_social'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>Bs <?= number_format((float) $p['precio_compra'], 2) ?></td>
                            <td>Bs <?= number_format((float) $p['precio_venta'], 2) ?></td>
                            <td><span class="badge <?= ($p['stock'] <= $p['stock_minimo']) ? 'bg-danger' : 'bg-success' ?>"><?= (int) $p['stock'] ?></span></td>
                            <td><span class="badge <?= $p['estado'] ? 'bg-success' : 'bg-secondary' ?>"><?= $p['estado'] ? 'Activo' : 'Inactivo' ?></span></td>
                            <?php if ($canInventario): ?><td class="d-flex gap-1">
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick='editProd(<?= json_attr($p) ?>)'>Editar</button>
                                <form method="POST" action="<?= BASE_URL ?>?r=producto_eliminar" onsubmit="return confirm('¿Eliminar producto?');"><?= csrf_field() ?>
                                    <input type="hidden" name="id_producto" value="<?= (int) $p['id_producto'] ?>">
                                    <button class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                            </td><?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="<?= BASE_URL ?>public/assets/js/validations.js"></script>
<script>
function editProd(p) {
    document.getElementById('prodFormTitle').textContent = 'Editar producto #' + p.id_producto;
    document.getElementById('id_producto').value = p.id_producto;
    document.getElementById('codigo').value = p.codigo;
    document.getElementById('nombre_producto').value = p.nombre_producto;
    document.getElementById('id_categoria').value = p.id_categoria;
    document.getElementById('id_proveedor').value = p.id_proveedor;
    document.getElementById('descripcion').value = p.descripcion || '';
    document.getElementById('precio_compra').value = p.precio_compra;
    document.getElementById('precio_venta').value = p.precio_venta;
    document.getElementById('stock').value = p.stock;
    document.getElementById('stock_minimo').value = p.stock_minimo;
    document.getElementById('estado').value = p.estado;
    document.getElementById('btnCancelProd').classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
function resetProd() {
    document.getElementById('prodForm').reset();
    document.getElementById('id_producto').value = 0;
    document.getElementById('prodFormTitle').textContent = 'Registrar producto';
    document.getElementById('btnCancelProd').classList.add('d-none');
}
</script>
</body>
</html>
