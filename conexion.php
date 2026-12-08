<?php
// Datos de la conexión a MariaDB para el proyecto Cámara de Comercio de Casanare.
$servidor = 'localhost';$base     = 'camara_comercio';
$usuario  = 'camara_app';$clave    = 'prueba77';

try {
    $pdo = new PDO(
        "mysql:host=$servidor;dbname=$base;charset=utf8mb4",
        $usuario,$clave,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}