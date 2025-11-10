<?php
require_once '../clases/database.php';
require_once '../clases/usuario.php';

$errores = [];
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = new Usuario();
    $resultado = $usuario->agregar();

    if ($resultado['esValido']) {
        $mensaje = '<div class="alert alert-success">' . $resultado['mensaje'] . '</div>';
        $_POST = [];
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
    <title>Registro de Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Registro de Usuario</h3>
                    </div>
                    <div class="card-body">
                        <?php echo $mensaje; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text"
                                       class="form-control <?php echo !empty($errores['nombre']) ? 'is-invalid' : ''; ?>"
                                       id="nombre"
                                       name="nombre"
                                       value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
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
                                       value="<?php echo isset($_POST['apellido']) ? htmlspecialchars($_POST['apellido']) : ''; ?>">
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
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                <?php if (!empty($errores['email'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errores['email']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="contraseña" class="form-label">password</label>
                                <input type="password"
                                       class="form-control <?php echo !empty($errores['password']) ? 'is-invalid' : ''; ?>"
                                       id="password"
                                       name="password">
                                <div class="form-text">La contraseñaa debe tener entre 6 y 20 caracteres.</div>
                                <?php if (!empty($errores['password'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo $errores['password']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Registrar Usuario</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>