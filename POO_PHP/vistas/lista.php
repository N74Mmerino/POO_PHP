<?php
require_once '../clases/session.php';

$session = new Session();

// Verificar si el usuario está logueado
if (!$session->estaLogueado()) {
    header('Location: login.php');
    exit();
}

// Si llega aquí, el usuario está logueado y puede ver la página

require_once '../clases/database.php';
require_once '../clases/usuario.php';

$usuarios = Usuario::obtenerUsuarios();

$mensaje = '';
if (isset($_GET['mensaje'])) {
    if ($_GET['mensaje'] === 'eliminado') {
        $mensaje = '<div class="alert alert-success">Usuario eliminado correctamente</div>';
    } elseif ($_GET['mensaje'] === 'actualizado') {
        $mensaje = '<div class="alert alert-success">Usuario actualizado correctamente</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Lista de Usuarios</h3>
                        <a href="formulario.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Nuevo Usuario
                        </a>
                    </div>
                    <div class="card-body">
                        <?php echo $mensaje; ?>

                        <?php if (empty($usuarios)): ?>
                            <div class="alert alert-info text-center">
                                <h5>No hay usuarios registrados</h5>
                                <p>Comienza agregando tu primer usuario.</p>
                                <a href="formulario.php" class="btn btn-primary">Registrar Usuario</a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Apellido</th>
                                            <th>Email</th>
                                            <th>Fecha Registro</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($usuarios as $usuario): ?>
                                            <tr>
                                                <td><?php echo $usuario['id']; ?></td>
                                                <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                                                <td><?php echo htmlspecialchars($usuario['apellido']); ?></td>
                                                <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($usuario['fecha_creacion'])); ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button type="button" class="btn btn-outline-info btn-sm" title="Ver" disabled>
                                                            👁️
                                                        </button>
                                                        <a href="editar.php?id=<?php echo $usuario['id']; ?>"
                                                           class="btn btn-outline-warning btn-sm" title="Editar">
                                                            ✏️
                                                        </a>
                                                        <a href="eliminar.php?id=<?php echo $usuario['id']; ?>"
                                                           class="btn btn-outline-danger btn-sm" title="Eliminar">
                                                            🗑️
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="alert alert-light">
                                        <strong>Total de usuarios:</strong> <?php echo count($usuarios); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>