<?php
include 'api_db.php'; // <-- ESTE ES EL CAMBIO

// Obtenemos los datos JSON enviados desde el frontend
$data = json_decode(file_get_contents("php://input"));

// Validación simple
if (!isset($data->email) || !isset($data->password)) {
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'Email y password son requeridos']);
    exit;
}

// Hashear la contraseña
$password_hash = password_hash($data->password, PASSWORD_BCRYPT);

try {
    // Iniciar transacción
    $pdo->beginTransaction();

    // 1. Insertar el usuario principal
    $stmt = $pdo->prepare(
        "INSERT INTO Usuarios (nombre, telefono, email, password_hash, perfil) 
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $data->nombre ?? null,
        $data->telefono ?? null,
        $data->email,
        $password_hash,
        $data->perfil ?? 'cliente'
    ]);

    // Obtener el ID del usuario que acabamos de crear
    $usuario_id = $pdo->lastInsertId();

    // 2. (Opcional) Insertar direcciones si se proporcionaron
    if (isset($data->direcciones) && is_array($data->direcciones)) {
        $stmt_dir = $pdo->prepare(
            "INSERT INTO Direcciones (usuario_id, direccion_completa, etiqueta) VALUES (?, ?, ?)"
        );
        foreach ($data->direcciones as $dir) {
            $stmt_dir->execute([$usuario_id, $dir->direccion_completa, $dir->etiqueta ?? null]);
        }
    }
    
    // 3. (Opcional) Insertar métodos de pago si se proporcionaron
    if (isset($data->metodos_pago) && is_array($data->metodos_pago)) {
        $stmt_mp = $pdo->prepare(
            "INSERT INTO MetodosPago (usuario_id, tipo_metodo, detalles) VALUES (?, ?, ?)"
        );
        foreach ($data->metodos_pago as $mp) {
            $stmt_mp->execute([$usuario_id, $mp->tipo_metodo, $mp->detalles]);
        }
    }

    // Si todo salió bien, confirmar la transacción
    $pdo->commit();
    
    http_response_code(201); // Created
    echo json_encode(['mensaje' => 'Usuario creado exitosamente', 'id' => $usuario_id]);

} catch (PDOException $e) {
    // Si algo falló, revertir la transacción
    $pdo->rollBack();
    http_response_code(500); // Internal Server Error
    if ($e->getCode() == 23000) { // Código de error para 'duplicate entry'
         echo json_encode(['error' => 'El email ya existe.']);
    } else {
         echo json_encode(['error' => 'Error al crear usuario: ' . $e->getMessage()]);
    }
}
?>