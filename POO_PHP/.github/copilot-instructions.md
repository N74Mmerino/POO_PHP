# POO_PHP - Instrucciones para Agentes de IA

## Descripción General del Proyecto

**POO_PHP** es un sistema de gestión de usuarios basado en Programación Orientada a Objetos (POO) que demuestra arquitectura orientada a clases con integración de base de datos. La aplicación implementa autenticación de usuarios, operaciones CRUD y gestión de sesiones usando PHP 7.4+ con MySQL.

## Arquitectura

### Componentes Principales

1. **`clases/database.php`** - Capa de Abstracción de Base de Datos Estática
   - Patrón Singleton para conexión MySQL
   - `Database::ejecutar()` - Ejecuta sentencias preparadas (INSERT, UPDATE, DELETE)
   - `Database::obtenerRegistro()` - Obtiene una fila como array asociativo
   - `Database::obtenerRegistros()` - Obtiene múltiples filas como array de arrays asociativos
   - **Patrón crítico**: Todas las consultas a DB usan sentencias preparadas de MySQLi con placeholders `?`; parámetros pasados como array separado
   - **Detalles de conexión**: localhost, usuario root (sin contraseña), base de datos `isei2025`

2. **`clases/usuario.php`** - Modelo de Dominio de Usuario
   - Propiedades públicas: `$nombre`, `$apellido`, `$email`, `$password` (texto plano antes de encriptarse)
   - **Flujo de autenticación**: `login()` valida formato de email, consulta DB, verifica contraseña con `password_verify()`, dispara `Session::iniciarSesion()`
   - **Patrón de validación**: Métodos de validación separados llamados ANTES de operaciones DB; `validarUserForm()` para registro, `validarUserFormParaEdicion()` para actualizaciones
   - **Unicidad de email**: `emailExisteParaOtroUsuario()` maneja registro (sin duplicados) vs. modo edición (permite mantener email actual del usuario)
   - **Manejo de contraseña**: Nunca se almacena en plano; siempre se encripta con `PASSWORD_DEFAULT` antes de INSERT/UPDATE
   - **Métodos estáticos**: `obtenerUsuarios()`, `obtenerUsuarioPorId()`, `eliminarUsuario()` para consultas comunes

3. **`clases/session.php`** - Gestión de Sesiones
   - **Restricción crítica**: El constructor debe ejecutarse ANTES de cualquier salida HTML (requisito de session_start())
   - `estaLogueado()` verifica `$_SESSION['status'] === true`
   - Sesiones almacenan: `nombre`, `apellido`, `email`, `status`
   - Actualmente no hay verificación de sesión en vistas—**agregar protección a páginas protegidas**

4. **`vistas/`** - Capa de Vista (MVC sin controlador explícito)
   - `login.php`: Manejador POST para autenticación; almacena errores en array `$errores` para mostrar
   - `panel.php`: Panel de control después del login; muestra cantidad de usuarios y enlaces de navegación
   - `formulario.php`, `editar.php`, `eliminar.php`, `lista.php`: Vistas CRUD (no mostradas, siguen mismo patrón)

## Flujo de Datos

```
Solicitud del Usuario
  ├─ vistas/login.php (POST) 
  │   ├─ Crea instancia de Usuario
  │   ├─ Llama a $usuario->login($email, $password)
  │   ├─ Usuario::login() valida entrada y consulta Database
  │   ├─ Si es exitoso: Session::iniciarSesion() configura $_SESSION
  │   └─ Redirige a panel.php o retorna array $errores
  └─ Database::obtenerRegistro() con sentencia preparada
```

## Convenciones y Patrones Clave

### Consultas a Base de Datos
- **Siempre usar sentencias preparadas**: `Database::ejecutar("INSERT INTO usuarios ... VALUES (?, ?, ?, ?)", [$a, $b, $c, $d])`
- Todos los parámetros de string se marcan automáticamente como tipo `'s'` en bind_param
- Valores de retorno: `ejecutar()` retorna bool, `obtenerRegistro()` retorna null o array asociativo, `obtenerRegistros()` retorna array vacío o array de arrays

### Validación
- Los métodos de validación son **privados** y se llaman ANTES de la lógica de negocio (separación de responsabilidades)
- Patrón: Retornar `'esValido' => bool, 'errores' => array` desde validación
- String vacío `''` en array de errores = sin error para ese campo
- Toda entrada de usuario se valida por longitud, formato y unicidad ANTES de escribir en DB

### Seguridad de Contraseñas
- Nunca encriptar contraseñas en la etapa de validación de entrada; solo en `agregar()` y `actualizarUsuario()` después de que la validación es exitosa
- Usar `password_verify()` para comparaciones de login
- Si la contraseña está vacía durante edición, saltar UPDATE para la columna de contraseña

### Patrón de Respuesta en Array
```php
return [
    'success' => bool,        // login() usa 'success'
    'exito' => bool,          // agregar(), actualizarUsuario() usan 'exito'
    'esValido' => bool,       // métodos de validación usan 'esValido'
    'errores' => array,       // mensajes de error por campo
    'mensaje' => string       // mensaje visible para el usuario
];
```

## Flujo de Trabajo de Desarrollo

### Configuración del Entorno
- **Servidor**: XAMPP (Apache + PHP + MySQL)
- **Base de Datos**: Configuración manual usando `bd/tabla_usuarios.sql` (ejecutar en cliente MySQL)
- **Punto de entrada**: `index.php` redirige a `vistas/panel.php`

### Pruebas de Cambios en Base de Datos
```sql
-- Cargar esquema
mysql -u root -D isei2025 < bd/tabla_usuarios.sql

-- Consultar usuarios
SELECT * FROM usuarios;

-- Probar unicidad de email
SELECT COUNT(*) FROM usuarios WHERE email = 'test@test.com';
```

## Detalles Críticos de Implementación

1. **Inicialización de Sesión**: Siempre instanciar `Session` al inicio de la vista, antes de cualquier salida
2. **No se Requieren Instancias de Modelo para Métodos Estáticos**: Llamar `Usuario::obtenerUsuarios()` directamente sin `new Usuario()`
3. **Validación de Email Dependiente del Contexto**: `validarEmail()` acepta parámetro opcional `$idActual`; pasar `null` para registro, `$id` para ediciones
4. **Retornos NULL**: Cuando SELECT no retorna filas, los métodos retornan `null` (única) o `[]` (múltiples); verificar con `if ($resultado === null)` o `if (empty($resultado))`
5. **Escapado HTML**: Toda entrada de usuario mostrada usa `htmlspecialchars()` para prevenir XSS (ver ejemplo en login.php)

## Archivos a Entender Primero

1. `clases/database.php` - Entender patrón de sentencias preparadas
2. `clases/usuario.php` - Revisar flujo de login y separación de validación
3. `vistas/login.php` - Ver cómo vistas llaman métodos de clase y muestran errores
4. `bd/tabla_usuarios.sql` - Conocer exactamente el esquema y restricciones de campos
