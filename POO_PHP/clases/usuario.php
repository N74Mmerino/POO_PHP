<?php
require_once 'database.php';
require_once 'session.php';

class Usuario {
    #Atributos
    public string $nombre; 
    public string $apellido;
    public string $email;
    public string $password;

    #Metodos

     public function getUsuario(){
        $this->nombre;
        $this->apellido;
        $this->email;
        $this->password;
    }

    public function setUsuario(string $nombre, $apellido, $email, $password){
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->email = $email;
        $this->password = $password;
    }

    // Método de login
    public function login($email, $password) {
        $errores = [];
        
        // Validar formato del email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = "El formato del email no es válido";
        }
        
        // Validar que el password no esté vacío
        if (empty($password)) {
            $errores['password'] = "La contraseña es requerida";
        }
        
        // Si hay errores de validación, retornar
        if (!empty($errores)) {
            return [
                'success' => false,
                'errores' => $errores
            ];
        }
        
        // Buscar usuario en la base de datos
        $query = "SELECT * FROM usuarios WHERE email = ?";
        $usuario = Database::obtenerRegistro($query, [$email]);
        
        // Verificar si el usuario existe y la contraseña es correcta
        if ($usuario && password_verify($password, $usuario['password'])) {
            // Crear instancia de Session e iniciar sesión
            $session = new Session();
            $session->iniciarSesion($email);
            
            return [
                'success' => true,
                'mensaje' => "Inicio de sesión exitoso"
            ];
        } else {
            return [
                'success' => false,
                'errores' => ['general' => "Email o contraseña incorrectos"]
            ];
        }
    }

    // Método principal de validación para registro de nuevos usuarios
    // Valida todos los campos del formulario y retorna array con resultado
    public function validarUserForm(){
        $errores = [];

        // Validar cada campo con sus respectivos límites de caracteres
        $errores['nombre'] = $this->validarCampo('nombre', 2, 50);
        $errores['apellido'] = $this->validarCampo('apellido', 2, 50);
        $errores['email'] = $this->validarEmail('email'); // Sin ID actual = validación para registro
        $errores['password'] = $this->validarCampo('password', 6, 20);

        // Determinar si todas las validaciones fueron exitosas
        $esValido = true;
        foreach($errores as $error) {
            if (!empty($error)) {
                $esValido = false;
                break;
            }
        }

        return [
            'esValido' => $esValido,
            'errores' => $errores
        ];
    }

    // Método reutilizable para validar campos de texto
    // $campo: nombre del campo en $_POST
    // $minimo: cantidad mínima de caracteres
    // $maximo: cantidad máxima de caracteres
    // $opcional: si es true, permite campos vacíos (útil para password en edición)
    private function validarCampo($campo, $minimo, $maximo, $opcional = false){
        // Verificar si el campo existe en el POST
        if (!isset($_POST[$campo])) {
            return $opcional ? '' : 'Por favor ingrese el ' . $campo;
        }

        // Verificar si el campo está vacío (después de quitar espacios)
        if (empty(trim($_POST[$campo]))) {
            return $opcional ? '' : 'El campo ' . $campo . ' no puede estar vacío';
        }

        // Validar longitud del campo
        $longitud = strlen(trim($_POST[$campo]));
        if ($longitud < $minimo) {
            return 'El campo ' . $campo . ' debe tener al menos ' . $minimo . ' caracteres';
        }

        if ($longitud > $maximo) {
            return 'El campo ' . $campo . ' no puede tener más de ' . $maximo . ' caracteres';
        }

        return ''; // Sin errores
    }

    // Método reutilizable para validar emails
    // $campo: nombre del campo email en $_POST
    // $idActual: ID del usuario actual (para edición), null para registro nuevo
    // Cuando $idActual es null = registro nuevo (no puede existir el email)
    // Cuando $idActual tiene valor = edición (puede mantener su propio email)
    private function validarEmail($campo, $idActual = null) {
        // Verificaciones básicas
        if (!isset($_POST[$campo])) {
            return 'Por favor ingrese el email';
        }

        if (empty(trim($_POST[$campo]))) {
            return 'El campo email no puede estar vacío';
        }

        // Validar formato de email usando función PHP
        if (!filter_var($_POST[$campo], FILTER_VALIDATE_EMAIL)) {
            return 'Por favor ingrese un email válido';
        }

        // Validar longitud máxima
        $longitud = strlen(trim($_POST[$campo]));
        if ($longitud > 100) {
            return 'El email no puede tener más de 100 caracteres';
        }

        // Verificar duplicados en base de datos
        // Si $idActual es null = registro nuevo, no puede existir
        // Si $idActual tiene valor = edición, puede ser el mismo email del usuario actual
        if ($this->emailExisteParaOtroUsuario($_POST[$campo], $idActual)) {
            return 'Este email ya está registrado';
        }

        return ''; // Sin errores
    }

    // Método para verificar si un email ya existe en la base de datos
    // $email: email a verificar
    // $idActual: ID del usuario actual (opcional)
    // Si $idActual es null = busca si existe el email (para registro)
    // Si $idActual tiene valor = busca si existe en OTRO usuario (para edición)
    private function emailExisteParaOtroUsuario($email, $idActual = null) {
        if ($idActual) {
            // Para edición: buscar email en otros usuarios (excluir el actual)
            $sql = "SELECT id FROM usuarios WHERE email = ? AND id != ?";
            $resultado = Database::obtenerRegistro($sql, [$email, $idActual]);
        } else {
            // Para registro: buscar si existe el email en cualquier usuario
            $sql = "SELECT id FROM usuarios WHERE email = ?";
            $resultado = Database::obtenerRegistro($sql, [$email]);
        }

        // Retorna true si encontró un registro (email existe)
        return $resultado !== null;
    }

    public function agregar() {
        $validacion = $this->validarUserForm();

        if (!$validacion['esValido']) {
            return $validacion;
        }

        $this->setUsuario($_POST['nombre'], $_POST['apellido'], $_POST['email'], $_POST['password']);

        $passwordHash = password_hash($this->password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nombre, apellido, email, password) VALUES (?, ?, ?, ?)";
        $resultado = Database::ejecutar($sql, [$this->nombre, $this->apellido, $this->email, $passwordHash]);

        return [
            'exito' => $resultado,
            'esValido' => $resultado,
            'mensaje' => $resultado ? 'Usuario registrado correctamente' : 'Error al registrar usuario',
            'errores' => []
        ];
    }

    public static function obtenerUsuarios() {
        $sql = "SELECT id, nombre, apellido, email, fecha_creacion FROM usuarios ORDER BY fecha_creacion DESC";
        return Database::obtenerRegistros($sql);
    }

    public static function eliminarUsuario($id) {
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $resultado = Database::ejecutar($sql, [$id]);

        return [
            'exito' => $resultado,
            'mensaje' => $resultado ? 'Usuario eliminado correctamente' : 'Error al eliminar usuario'
        ];
    }

    // Método de validación específico para edición de usuarios
    // $idActual: ID del usuario que se está editando
    // Diferencia principal: la contraseña es opcional y el email puede mantenerse igual
    public function validarUserFormParaEdicion($idActual) {
        $errores = [];

        // Validar campos obligatorios (mismas reglas que registro)
        $errores['nombre'] = $this->validarCampo('nombre', 2, 50);
        $errores['apellido'] = $this->validarCampo('apellido', 2, 50);

        // Email: pasar $idActual para permitir mantener el email actual
        $errores['email'] = $this->validarEmail('email', $idActual);

        // Password: campo opcional (true) - permite dejarlo vacío para no cambiar
        $errores['password'] = $this->validarCampo('password', 6, 20, true);

        // Determinar si todas las validaciones fueron exitosas
        $esValido = true;
        foreach($errores as $error) {
            if (!empty($error)) {
                $esValido = false;
                break;
            }
        }

        return [
            'esValido' => $esValido,
            'errores' => $errores
        ];
    }

    public function actualizarUsuario($id) {
        $validacion = $this->validarUserFormParaEdicion($id);

        if (!$validacion['esValido']) {
            return $validacion;
        }

        $this->setUsuario($_POST['nombre'], $_POST['apellido'], $_POST['email'], $_POST['password']);

        if (!empty($this->password)) {
            $passwordHash = password_hash($this->password, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nombre = ?, apellido = ?, email = ?, password = ? WHERE id = ?";
            $resultado = Database::ejecutar($sql, [$this->nombre, $this->apellido, $this->email, $passwordHash, $id]);
        } else {
            $sql = "UPDATE usuarios SET nombre = ?, apellido = ?, email = ? WHERE id = ?";
            $resultado = Database::ejecutar($sql, [$this->nombre, $this->apellido, $this->email, $id]);
        }

        return [
            'exito' => $resultado,
            'esValido' => $resultado,
            'mensaje' => $resultado ? 'Usuario actualizado correctamente' : 'Error al actualizar usuario',
            'errores' => []
        ];
    }

    public static function obtenerUsuarioPorId($id) {
        $sql = "SELECT id, nombre, apellido, email FROM usuarios WHERE id = ?";
        return Database::obtenerRegistro($sql, [$id]);
    }
}