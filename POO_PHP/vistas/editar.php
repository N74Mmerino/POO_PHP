<?php
require_once '../clases/database.php';
require_once '../clases/usuario.php';

$errores = [];
$mensaje = '';
$usuarioData = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $usuarioData = Usuario::obtenerUsuarioPorId($id);

    if (!$usuarioData) {
        header('Location: lista.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $usuario = new Usuario();
    $resultado = $usuario->actualizarUsuario($id);

    if ($resultado['esValido']) {
        header('Location: lista.php?mensaje=actualizado');
        exit;
    } else {
        $errores = $resultado['errores'];
        if (isset($resultado['mensaje'])) {
            $mensaje = '<div class="alert alert-danger">' . $resultado['mensaje'] . '</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Editar Usuario</h3>
                    </div>
                    <div class="card-body">
                        <?php echo $mensaje; ?>

                        <?php if ($usuarioData): ?>
                            <form method="POST" action="">
                                <input type="hidden" name="id" value="<?php echo $usuarioData['id']; ?>">

                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre</label>
                                    <input type="text"
                                           class="form-control <?php echo !empty($errores['nombre']) ? 'is-invalid' : ''; ?>"
                                           id="nombre"
                                           name="nombre"
                                           value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : htmlspecialchars($usuarioData['nombre']); ?>">
                                    <?php if (!empty($errores['nombre'])): ?>
                                        <div class="invalid-feedback">
                                            <?php echo $errores['nombre']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="apellido" class="form-label">Apellido</label>
                                    <input type="text"
                                           class="form-control <?php echo !empty($errores['apellido']) ? 'is-invalid' : ''; ?>"
                                           id="apellido"
                                           name="apellido"
                                           value="<?php echo isset($_POST['apellido']) ? htmlspecialchars($_POST['apellido']) : htmlspecialchars($usuarioData['apellido']); ?>">
                                    <?php if (!empty($errores['apellido'])): ?>
                                        <div class="invalid-feedback">
                                            <?php echo $errores['apellido']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email"
                                           class="form-control <?php echo !empty($errores['email']) ? 'is-invalid' : ''; ?>"
                                           id="email"
                                           name="email"
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : htmlspecialchars($usuarioData['email']); ?>">
                                    <?php if (!empty($errores['email'])): ?>
                                        <div class="invalid-feedback">
                                            <?php echo $errores['email']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Nueva Contraseña</label>
                                    <input type="password"
                                           class="form-control <?php echo !empty($errores['password']) ? 'is-invalid' : ''; ?>"
                                           id="password"
                                           name="password">
                                    <div class="form-text">Deja en blanco para mantener la contraseña actual. Si ingresas una nueva, debe tener entre 6 y 20 caracteres.</div>
                                    <?php if (!empty($errores['password'])): ?>
                                        <div class="invalid-feedback">
                                            <?php echo $errores['password']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
                                    <a href="lista.php" class="btn btn-secondary">Cancelar</a>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>