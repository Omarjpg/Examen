<?php

define('DB_DRIVER', 'mysql');

define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_USER', 'frosales');
define('DB_PASS', '200204');
define('DB_NAME', 'frosales_db');

try {

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        DB_HOST,
        DB_PORT,
        DB_NAME
    );

    $pdo = new PDO($dsn, DB_USER, DB_PASS);

    echo "Conexion PDO correcta";

} catch (PDOException $e) {

    echo $e->getMessage();
}
