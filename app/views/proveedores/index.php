<?php
$error = $_SESSION['flash_error'] ?? null;
$success = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_success']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proveedores - <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../layouts/navbar.php'; ?>
<div class="container py-4">
    <h3 class="mb-3">Proveedores</h3>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold" id="provTitle">Registrar proveedor</div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>?r=proveedor_guardar" id="provForm" data-js-validate="proveedor" novalidate><?= csrf_field() ?>
                <input type="hidden" name="id_proveedor" id="id_proveedor" value="0">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label small fw-semibold">Razón social</label><input type="text" class="form-control" name="razon_social" id="razon_social"></div>
                    <div class="col-md-2"><label class="form-label small fw-semibold">NIT</label><input type="text" class="form-control" name="nit" id="nit"></div>
                    <div class="col-md-2"><label class="form-label small fw-semibold">Teléfono</label><input type="text" class="form-control" name="telefono" id="telefono"></div>
                    <div class="col-md-2"><label class="form-label small fw-semibold">Dirección</label><input type="text" class="form-control" name="direccion" id="direccion" maxlength="200"></div>
                    <div class="col-md-2"><label class="form-label small fw-semibold">Estado</label><select class="form-select" name="estado" id="prov_estado"><option value="1">Activo</option><option value="0">Inactivo</option></select></div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary btn-sm">Guardar proveedor</button>
                    <button type="button" class="btn btn-secondary btn-sm d-none" id="btnCancelProv" onclick="resetProv()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>ID</th><th>Razón social</th><th>NIT</th><th>Teléfono</th><th>Dirección</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                <?php foreach ($proveedores as $pr): ?>
                    <tr>
                        <td><?= (int) $pr['id_proveedor'] ?></td>
                        <td><?= htmlspecialchars($pr['razon_social'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($pr['nit'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($pr['telefono'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($pr['direccion'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="badge <?= $pr['estado'] ? 'bg-success' : 'bg-secondary' ?>"><?= $pr['estado'] ? 'Activo' : 'Inactivo' ?></span></td>
                        <td class="d-flex gap-1">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick='editProv(<?= json_attr($pr) ?>)'>Editar</button>
                            <form method="POST" action="<?= BASE_URL ?>?r=proveedor_eliminar" onsubmit="return confirm('¿Eliminar proveedor?');"><?= csrf_field() ?>
                                <input type="hidden" name="id_proveedor" value="<?= (int) $pr['id_proveedor'] ?>">
                                <button class="btn btn-outline-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="<?= BASE_URL ?>public/assets/js/validations.js"></script>
<script>
function editProv(p) {
    document.getElementById('provTitle').textContent = 'Editar proveedor #' + p.id_proveedor;
    document.getElementById('id_proveedor').value = p.id_proveedor;
    document.getElementById('razon_social').value = p.razon_social;
    document.getElementById('nit').value = p.nit;
    document.getElementById('telefono').value = p.telefono;
    document.getElementById('direccion').value = p.direccion || '';
    document.getElementById('prov_estado').value = p.estado;
    document.getElementById('btnCancelProv').classList.remove('d-none');
}
function resetProv() {
    document.getElementById('provForm').reset();
    document.getElementById('id_proveedor').value = 0;
    document.getElementById('provTitle').textContent = 'Registrar proveedor';
    document.getElementById('btnCancelProv').classList.add('d-none');
}
</script>
</body>
</html>
