<?php
require_once '../clases/database.php';
require_once '../clases/usuario.php';

$usuarios = Usuario::obtenerUsuarios();
$totalUsuarios = count($usuarios);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="mb-4">Panel de Control de Usuarios</h1>

                <div class="card mb-4">
                    <div class="card-body">
                        <h3>Total de Usuarios: <?php echo $totalUsuarios; ?></h3>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <a href="formulario.php" class="btn btn-primary btn-lg w-100">
                            Registrar Nuevo Usuario
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="lista.php" class="btn btn-success btn-lg w-100">
                            Ver Lista de Usuarios
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>