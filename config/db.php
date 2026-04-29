<?php
// Configuración de la base de datos
define('DB_HOST', '127.0.0.1:3307');
define('DB_NAME', 'agenda_contactos');
define('DB_USER', 'root');  
define('DB_PASS', '');      
define('DB_CHARSET', 'utf8');

function conectar() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);
        } catch (PDOException $e) {
            // No mostrar errores SQL al usuario
            error_log("Error de conexión: " . $e->getMessage());
            die("Error al conectar con la base de datos. Intenta más tarde.");
        }
    }
    return $pdo;
}
?>
