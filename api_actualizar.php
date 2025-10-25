<?php
include 'api_db.php'; 
// Obtenemos el ID de la URL (ej: actualizar.php?id=5)
$id = $_GET['id'] ?? null;
$data = json_decode(file_get_contents("php://input"));

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de usuario no proporcionado']);
    exit;
}

try {
    // Nota: Esta lógica solo actualiza el usuario principal.
    // Actualizar direcciones/pagos requeriría una lógica más compleja
    // (borrar las antiguas y añadir las nuevas, o compararlas).
    
    $stmt = $pdo->prepare(
        "UPDATE Usuarios SET 
            nombre = ?, 
            telefono = ?, 
            email = ?, 
            perfil = ?
         WHERE id = ?"
    );
    $stmt->execute([
        $data->nombre ?? null,
        $data->telefono ?? null,
        $data->email,
        $data->perfil ?? 'cliente',
        $id
    ]);

    // Opcional: Actualizar contraseña SOLO si se proporciona una nueva
    if (isset($data->password) && !empty($data->password)) {
        $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
        $stmt_pass = $pdo->prepare("UPDATE Usuarios SET password_hash = ? WHERE id = ?");
        $stmt_pass->execute([$password_hash, $id]);
    }
    
    echo json_encode(['mensaje' => 'Usuario actualizado']);

} catch (PDOException $e) {
    http_response_code(500);
     if ($e->getCode() == 23000) {
         echo json_encode(['error' => 'El email ya existe.']);
    } else {
         echo json_encode(['error' => 'Error al actualizar usuario: ' . $e->getMessage()]);
    }
}
?>