<?php
include 'api_db.php'; // <-- ESTE ES EL CAMBIO

// Obtenemos el ID de la URL (ej: borrar.php?id=5)
$id = $_GET['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de usuario no proporcionado']);
    exit;
}

try {
    // Gracias a "ON DELETE CASCADE" en el SQL,
    // al borrar el usuario, MySQL borrará automáticamente
    // sus direcciones y métodos de pago asociados.
    
    $stmt = $pdo->prepare("DELETE FROM Usuarios WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['mensaje' => 'Usuario eliminado exitosamente']);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Usuario no encontrado']);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al eliminar usuario: ' . $e->getMessage()]);
}
?>