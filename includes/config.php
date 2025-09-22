<?php
// Función para cargar las variables del archivo .env
function cargarEnv() {
    $envFile = __DIR__ . '/../.env';  // Ruta al archivo .env
    if (file_exists($envFile)) {
        $lines = file($envFile);  // Lee todas las líneas del archivo .env
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line) && $line[0] !== '#') {  // Ignorar líneas vacías y comentarios
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                putenv("$key=$value");  // Carga la variable de entorno
            }
        }
    }
}

// Llamar a la función para cargar el archivo .env
cargarEnv();

// Configuración de la base de datos desde las variables de entorno
define('DB_HOST', getenv('DB_HOST'));   // Obtiene el valor de DB_HOST desde .env
define('DB_NAME', getenv('DB_NAME'));   // Obtiene el valor de DB_NAME
define('DB_USER', getenv('DB_USER'));   // Obtiene el valor de DB_USER
define('DB_PASS', getenv('DB_PASS'));   // Obtiene el valor de DB_PASS
define('BASE_URL', getenv('BASE_URL')); // Obtiene el valor de BASE_URL
define('CHARSET', getenv('CHARSET'));   // Obtiene el valor de CHARSET
define('DB_PORT', getenv('DB_PORT'));   // Obtiene el valor de DB_PORT
?>
