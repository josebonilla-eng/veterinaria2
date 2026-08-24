<?php
// =========================================================
//  Configuración de conexión a la base de datos
//  Ajusta estos datos según tu entorno (XAMPP, servidor, etc.)
// =========================================================

$host    = 'localhost';
$dbname  = 'veterinaria_san_roque';
$usuario = 'root';
$clave   = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $usuario, $clave, $opciones);
} catch (PDOException $e) {
    http_response_code(500);
    die('Error de conexión a la base de datos. Verifique que el servicio MySQL esté activo y que "database.sql" haya sido importado.');
}
