<?php
include 'api_db.php'; // <-- ESTE ES EL CAMBIO

// Obtenemos el ID de la URL (ej: leer_detalle.php?id=5)
$id = $_GET['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de usuario no proporcionado']);
    exit;
}

try {
    $resultado = [];

    // 1. Obtener datos del usuario
    $stmt_user = $pdo->prepare("SELECT id, nombre, telefono, email, perfil FROM Usuarios WHERE id = ?");
    $stmt_user->execute([$id]);
    $resultado = $stmt_user->fetch();

    if (!$resultado) {
        http_response_code(404); // Not Found
        echo json_encode(['error' => 'Usuario no encontrado']);
        exit;
    }

    // 2. Obtener direcciones
    $stmt_dir = $pdo->prepare("SELECT id, direccion_completa, etiqueta FROM Direcciones WHERE usuario_id = ?");
    $stmt_dir->execute([$id]);
    $resultado['direcciones'] = $stmt_dir->fetchAll();

    // 3. Obtener métodos de pago
    $stmt_mp = $pdo->prepare("SELECT id, tipo_metodo, detalles FROM MetodosPago WHERE usuario_id = ?");
    $stmt_mp->execute([$id]);
    $resultado['metodos_pago'] = $stmt_mp->fetchAll();

    echo json_encode($resultado);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener detalles: ' . $e->getMessage()]);
}
?>