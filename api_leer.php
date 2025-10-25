<?php
include 'api_db.php'; // <-- ESTE ES EL CAMBIO

try {
    $stmt = $pdo->query("SELECT id, nombre, telefono, email, perfil FROM Usuarios");
    $usuarios = $stmt->fetchAll();
    echo json_encode($usuarios);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener usuarios: ' . $e->getMessage()]);
}
?>