<?php
require_once 'database.php';

/**
 * Clase Session
 *
 * Gestiona las sesiones de usuario en la aplicación.
 *
 * IMPORTANTE: Esta clase debe instanciarse ANTES de enviar cualquier output HTML
 * o headers al navegador, ya que session_start() requiere que no se hayan enviado
 * headers previamente.
 *
 * Ejemplo de uso correcto:
 * - Instanciar al inicio del script PHP, antes de cualquier HTML
 * - Asegurarse de que no haya espacios en blanco o output antes de la apertura <?php
 */
class Session {
    /**
     * Constructor
     *
     * Inicia la sesión PHP de forma segura verificando primero si ya existe una sesión activa.
     *
     * session_status() devuelve el estado actual de las sesiones en PHP:
     * - PHP_SESSION_DISABLED (0): Sesiones deshabilitadas completamente
     * - PHP_SESSION_NONE (1): Sesiones habilitadas pero ninguna iniciada aún
     * - PHP_SESSION_ACTIVE (2): Ya hay una sesión activa
     *
     * Si session_status() devuelve PHP_SESSION_NONE (valor 1), significa que no hay
     * ninguna sesión iniciada, por lo que es seguro llamar a session_start().
     *
     * Esto evita el error "Warning: session_start(): A session had already been started"
     * cuando se instancia la clase múltiples veces en la misma ejecución.
     */
    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Inicia la sesión de un usuario
     *
     * Busca al usuario en la base de datos por su email y, si existe,
     * guarda sus datos en variables de sesión para mantenerlo autenticado.
     *
     * @param string $email El correo electrónico del usuario
     * @return bool True si el usuario existe y se creó la sesión exitosamente,
     *              False si el usuario no existe en la base de datos
     */
    public function iniciarSesion($email) {
        // Consulta para obtener los datos del usuario por email
        $query = "SELECT nombre, apellido, email FROM usuarios WHERE email = ?";
        $usuario = Database::obtenerRegistro($query, [$email]);

        if ($usuario) {

            // Guardar datos del usuario en variables de sesión
            // Estos datos estarán disponibles en todas las páginas mientras la sesión esté activa
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['apellido'] = $usuario['apellido'];
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['status'] = true;  // Marca que el usuario está autenticado

            return true;
        }
        // Si no se encontró el usuario, retornar false
        return false;
    }

    /**
     * Cierra la sesión del usuario
     *
     * Elimina todas las variables de sesión y destruye completamente la sesión activa.
     * Después de llamar a este método, el usuario quedará deslogueado.
     *
     * @return bool Siempre retorna true indicando que la operación se completó
     */
    public function cerrarSesion() {
        session_unset();    // Limpia todas las variables de sesión ($_SESSION)
        session_destroy();  // Destruye completamente la sesión
        return true;
    }

    /**
     * Verifica si hay un usuario autenticado
     *
     * Comprueba si existe una sesión activa con un usuario logueado.
     * Útil para proteger páginas que requieren autenticación.
     *
     * @return bool True si el usuario está logueado (sesión activa),
     *              False si no hay sesión o el usuario no está autenticado
     */
    public function estaLogueado() {
        // Verifica que exista la variable 'status' y que su valor sea exactamente true
        return isset($_SESSION['status']) && $_SESSION['status'] === true;
    }
}
?>