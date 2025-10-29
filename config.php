<?php

$isMAMP = strpos(__DIR__, 'MAMP') !== false;

// la base de datos 
define('DB_HOST', 'localhost');
define('DB_NAME', 'sistema_alumnos');
define('DB_USER', 'root');
define('DB_PASS', $isMAMP ? 'root' : ''); 
define('DB_CHARSET', 'utf8');



try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    if (defined('DB_PORT')) {
        $dsn .= ";port=" . DB_PORT;
    }
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

?>
