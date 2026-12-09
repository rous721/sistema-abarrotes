<?php
$error = $_SESSION['flash_error'] ?? null;
$success = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_success']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php require __DIR__ . '/../layouts/navbar.php'; ?>
<div class="container py-4">
    <h3 class="mb-3">Usuarios y Roles</h3>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold" id="usuTitle">Registrar usuario</div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>?r=usuario_guardar" id="usuForm" data-js-validate="usuario" novalidate><?= csrf_field() ?>
                <input type="hidden" name="id_usuario" id="id_usuario" value="0">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label small fw-semibold">Nombres</label><input type="text" class="form-control" name="nombres" id="nombres"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Apellido paterno (máx. 20)</label><input type="text" class="form-control" name="apellido_paterno" id="apellido_paterno" maxlength="20"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Apellido materno (máx. 20)</label><input type="text" class="form-control" name="apellido_materno" id="apellido_materno" maxlength="20"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Usuario</label><input type="text" class="form-control" name="usuario" id="usuario"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Correo</label><input type="email" class="form-control" name="correo" id="correo"></div>
                    <div class="col-md-2"><label class="form-label small fw-semibold">Contraseña</label><input type="password" class="form-control" name="password" id="password" placeholder="Mín. 8, Mayús/Minús/Núm"></div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Rol</label>
                        <select class="form-select" name="id_rol" id="id_rol">
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= (int) $r['id_rol'] ?>"><?= htmlspecialchars($r['nombre_rol'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Estado</label>
                        <select class="form-select" name="estado" id="usu_estado"><option value="1">Activo</option><option value="0">Inactivo</option></select>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary btn-sm">Guardar usuario</button>
                    <button type="button" class="btn btn-secondary btn-sm d-none" id="btnCancelUsu" onclick="resetUsu()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>ID</th><th>Nombre completo</th><th>Usuario</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Actualizado</th><th>Acciones</th></tr></thead>
                <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= (int) $u['id_usuario'] ?></td>
                        <td><?= htmlspecialchars(trim($u['nombres'] . ' ' . $u['apellido_paterno'] . ' ' . $u['apellido_materno']), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['usuario'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['correo'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="badge <?= ($u['id_rol'] == 1) ? 'bg-danger' : 'bg-dark' ?>"><?= htmlspecialchars($u['nombre_rol'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td><span class="badge <?= $u['estado'] ? 'bg-success' : 'bg-secondary' ?>"><?= $u['estado'] ? 'Activo' : 'Inactivo' ?></span></td>
                        <td class="small text-muted"><?= htmlspecialchars($u['fecha_actualizacion'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="d-flex gap-1">
                            <?php if ((int) $u['id_usuario'] === 1 && (int) $user['id_usuario'] !== 1): ?>
                                <span class="badge bg-secondary">Protegido</span>
                            <?php else: ?>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick='editUsu(<?= json_attr($u) ?>)'>Editar</button>
                                <?php if ((int) $u['id_usuario'] !== 1 && (int) $u['id_usuario'] !== (int) $user['id_usuario']): ?>
                                <form method="POST" action="<?= BASE_URL ?>?r=usuario_eliminar" onsubmit="return confirm('¿Eliminar usuario?');"><?= csrf_field() ?>
                                    <input type="hidden" name="id_usuario" value="<?= (int) $u['id_usuario'] ?>">
                                    <button class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                                <?php endif; ?>
                            <?php endif; ?>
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
function editUsu(u) {
    document.getElementById('usuTitle').textContent = 'Editar usuario #' + u.id_usuario;
    document.getElementById('id_usuario').value = u.id_usuario;
    document.getElementById('nombres').value = u.nombres;
    document.getElementById('apellido_paterno').value = u.apellido_paterno;
    document.getElementById('apellido_materno').value = u.apellido_materno;
    document.getElementById('usuario').value = u.usuario;
    document.getElementById('correo').value = u.correo;
    document.getElementById('id_rol').value = u.id_rol;
    document.getElementById('usu_estado').value = u.estado;
    document.getElementById('password').value = '';
    document.getElementById('btnCancelUsu').classList.remove('d-none');
}
function resetUsu() {
    document.getElementById('usuForm').reset();
    document.getElementById('id_usuario').value = 0;
    document.getElementById('usuTitle').textContent = 'Registrar usuario';
    document.getElementById('btnCancelUsu').classList.add('d-none');
}
</script>
</body>
</html>
