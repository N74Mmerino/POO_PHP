<?php
require_once '../clases/database.php';
require_once '../clases/usuario.php';

$mensaje = '';
$usuario = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT id, nombre, apellido, email FROM usuarios WHERE id = ?";
    $usuario = Database::obtenerRegistro($sql, [$id]);

    if (!$usuario) {
        $mensaje = '<div class="alert alert-danger">Usuario no encontrado</div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    $id = $_POST['id'];
    $resultado = Usuario::eliminarUsuario($id);

    if ($resultado['exito']) {
        header('Location: lista.php?mensaje=eliminado');
        exit;
    } else {
        $mensaje = '<div class="alert alert-danger">' . $resultado['mensaje'] . '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h3 class="text-center mb-0">Eliminar Usuario</h3>
                    </div>
                    <div class="card-body">
                        <?php echo $mensaje; ?>

                        <?php if ($usuario): ?>
                            <div class="alert alert-warning">
                                <h5>¿Estás seguro?</h5>
                                <p>Vas a eliminar al siguiente usuario:</p>

                                <div class="card bg-light">
                                    <div class="card-body">
                                        <p><strong>ID:</strong> <?php echo $usuario['id']; ?></p>
                                        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($usuario['nombre']); ?></p>
                                        <p><strong>Apellido:</strong> <?php echo htmlspecialchars($usuario['apellido']); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
                                    </div>
                                </div>

                                <p class="text-danger mt-3">
                                    <strong>¡Esta acción no se puede deshacer!</strong>
                                </p>
                            </div>

                            <form method="POST" action="">
                                <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

                                <div class="d-grid gap-2">
                                    <button type="submit" name="confirmar" class="btn btn-danger btn-lg">
                                        Sí, Eliminar Usuario
                                    </button>
                                    <a href="lista.php" class="btn btn-secondary btn-lg">
                                        Cancelar
                                    </a>
                                </div>
                            </form>

                        <?php else: ?>
                            <div class="text-center">
                                <p>No se puede eliminar el usuario.</p>
                                <a href="lista.php" class="btn btn-primary">Volver a la Lista</a>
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