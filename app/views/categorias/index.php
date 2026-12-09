<?php
$error = $_SESSION['flash_error'] ?? null;
$success = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_success']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías - <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../layouts/navbar.php'; ?>
<div class="container py-4">
    <h3 class="mb-3">Categorías</h3>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold" id="catTitle">Registrar categoría</div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>?r=categoria_guardar" id="catForm" data-js-validate="categoria" novalidate><?= csrf_field() ?>
                <input type="hidden" name="id_categoria" id="id_categoria" value="0">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label small fw-semibold">Nombre categoría</label><input type="text" class="form-control" name="nombre_categoria" id="nombre_categoria"></div>
                    <div class="col-md-5"><label class="form-label small fw-semibold">Descripción</label><input type="text" class="form-control" name="descripcion" id="cat_desc" maxlength="200"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Estado</label><select class="form-select" name="estado" id="cat_estado"><option value="1">Activo</option><option value="0">Inactivo</option></select></div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary btn-sm">Guardar categoría</button>
                    <button type="button" class="btn btn-secondary btn-sm d-none" id="btnCancelCat" onclick="resetCat()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                <?php foreach ($categorias as $c): ?>
                    <tr>
                        <td><?= (int) $c['id_categoria'] ?></td>
                        <td><?= htmlspecialchars($c['nombre_categoria'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($c['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="badge <?= $c['estado'] ? 'bg-success' : 'bg-secondary' ?>"><?= $c['estado'] ? 'Activo' : 'Inactivo' ?></span></td>
                        <td class="d-flex gap-1">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick='editCat(<?= json_attr($c) ?>)'>Editar</button>
                            <form method="POST" action="<?= BASE_URL ?>?r=categoria_eliminar" onsubmit="return confirm('¿Eliminar categoría?');"><?= csrf_field() ?>
                                <input type="hidden" name="id_categoria" value="<?= (int) $c['id_categoria'] ?>">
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
function editCat(c) {
    document.getElementById('catTitle').textContent = 'Editar categoría #' + c.id_categoria;
    document.getElementById('id_categoria').value = c.id_categoria;
    document.getElementById('nombre_categoria').value = c.nombre_categoria;
    document.getElementById('cat_desc').value = c.descripcion || '';
    document.getElementById('cat_estado').value = c.estado;
    document.getElementById('btnCancelCat').classList.remove('d-none');
}
function resetCat() {
    document.getElementById('catForm').reset();
    document.getElementById('id_categoria').value = 0;
    document.getElementById('catTitle').textContent = 'Registrar categoría';
    document.getElementById('btnCancelCat').classList.add('d-none');
}
</script>
</body>
</html>
