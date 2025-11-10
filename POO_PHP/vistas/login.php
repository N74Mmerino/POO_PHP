<?php
require_once '../clases/usuario.php';

// Procesar el formulario si se envió
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $usuario = new Usuario();
    $resultado = $usuario->login($email, $password);
    
    if ($resultado['success']) {
        // Redirigir al panel si el login fue exitoso
        header('Location: panel.php');
        exit();
    } else {
        // Guardar los errores para mostrarlos
        $errores = $resultado['errores'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Iniciar Sesión</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        if (isset($errores['general'])) {
                            echo '<div class="alert alert-danger" role="alert">';
                            echo htmlspecialchars($errores['general']);
                            echo '</div>';
                        }
                        ?>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                <?php
                                if (isset($errores['email'])) {
                                    echo '<div class="text-danger">' . htmlspecialchars($errores['email']) . '</div>';
                                }
                                ?>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <?php
                                if (isset($errores['password'])) {
                                    echo '<div class="text-danger">' . htmlspecialchars($errores['password']) . '</div>';
                                }
                                ?>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>