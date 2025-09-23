<?php

// Incluir archivos de configuración y conexión a la base de datos
require_once 'includes/db.php'; 
require_once 'includes/config.php';

// Usar las constantes definidas en config.php para la conexión
$host = DB_HOST;
$db   = DB_NAME;
$user = DB_USER;
$pass = DB_PASS;

// Datos del nuevo usuario
$nombre = 'Administrador45';  // Nombre del nuevo usuario
$usuario = 'admin3';          // Nombre de usuario
$password = 'admin123456';    // La contraseña que queremos cifrar
$rol = 'admin';               // Rol del usuario
$estado = 'activo';           // Estado del usuario

// Generar el hash de la contraseña
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    // Conexión a la base de datos
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta SQL para insertar el usuario admin
    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, usuario, clave, rol, estado) 
                           VALUES (?, ?, ?, ?, ?)");

    // Ejecutar la consulta con los datos del nuevo usuario
    $stmt->execute([$nombre, $usuario, $hashed_password, $rol, $estado]);

    echo "¡Usuario $usuario creado exitosamente con la contraseña cifrada BB!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

