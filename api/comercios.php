<?php
session_start();
require_once __DIR__ . '/../conexion.php';

header('Content-Type: application/json; charset=utf-8');

// 1. EL GUARDIÁN: Si no hay sesión activa, devuelve 401 en JSON (NUNCA redirige a HTML)
if (empty($_SESSION['usuario']) && empty($_SESSION['admin'])) {
    http_response_code(401);
    echo json_encode(
        ['error' => 'Debe iniciar sesión para consultar el directorio.'],
        JSON_UNESCAPED_UNICODE
    );
    exit;
}

// 2. CONSULTAR MARIADB CON FILTRO SEGURO (Consultas preparadas)
$filtro = trim($_GET['q'] ?? '');

if ($filtro === '') {
    $stmt = $pdo->query("SELECT id, nombre, municipio, sector, estado FROM comercios ORDER BY id DESC");
} else {
    $like = '%' . $filtro . '%';
    $stmt = $pdo->prepare(
        "SELECT id, nombre, municipio, sector, estado 
         FROM comercios 
         WHERE nombre LIKE ? OR municipio LIKE ? OR sector LIKE ? 
         ORDER BY id DESC"
    );
    $stmt->execute([$like, $like, $like]);
}

$filas = $stmt->fetchAll();

// 3. CONVERSIÓN EXPLÍCITA DE TIPOS NUMÉRICOS (Evita concatenaciones en JS)
$respuesta = [];
foreach ($filas as $c) {
    $respuesta[] = [
        'id'        => (int) $c['id'],
        'nombre'    => $c['nombre'],
        'municipio' => $c['municipio'],
        'sector'    => $c['sector'],
        'estado'    => $c['estado'],
    ];
}

// 4. SALIDA EN JSON CON TILDES LEGIBLES
echo json_encode(
    [
        'total'     => count($respuesta),
        'comercios' => $respuesta
    ],
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);