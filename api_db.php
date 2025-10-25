<?php
// Configuración de la base de datos
$host = 'localhost';
$db   = 'usuarios_db'; // El nombre que le dimos en phpMyAdmin
$user = 'root';         // Usuario por defecto en XAMPP
$pass = '';             // Password por defecto en XAMPP (vacía)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// Esto es para asegurarnos de que el output sea JSON
header('Content-Type: application/json');
?>