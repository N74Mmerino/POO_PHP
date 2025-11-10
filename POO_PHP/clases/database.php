
<?php
// Clase estática para la conexión y operaciones con la base de datos
class Database {
    private static $host = 'localhost';
    private static $user = 'root';
    private static $password = '';
    private static $dbname = 'isei2025';
    private static $conn = null;

    // Conexión a la base de datos
    private static function connect() {
        if (self::$conn === null) {
            self::$conn = new mysqli(self::$host, self::$user, self::$password, self::$dbname);
            if (self::$conn->connect_error) {
                die('Error de conexión: ' . self::$conn->connect_error);
            }
        }
        return self::$conn;
    }

    // Ejecutar una consulta preparada (INSERT, UPDATE, DELETE)
    public static function ejecutar($sql, $params = []) {
        $conn = self::connect();
        $stmt = $conn->prepare($sql);
        if ($stmt === false) return false;
        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
        }
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Obtener un solo registro con consulta preparada
    public static function obtenerRegistro($sql, $params = []) {
        $conn = self::connect();
        $stmt = $conn->prepare($sql);
        if ($stmt === false) return null;
        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $stmt->close();
        return $row;
    }

    // Obtener varios registros con consulta preparada
    public static function obtenerRegistros($sql, $params = []) {
        $conn = self::connect();
        $stmt = $conn->prepare($sql);
        if ($stmt === false) return [];
        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $registros = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $registros[] = $row;
            }
        }
        $stmt->close();
        return $registros;
    }
}
