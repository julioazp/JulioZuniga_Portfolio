<?php
// ============================================================================
// PORTFOLIO 3D - Procesamiento del formulario de contacto (AJAX)
// ============================================================================
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

$respuesta = ['ok' => false, 'error' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
    exit;
}

$nombre   = trim($_POST['nombre'] ?? '');
$email    = trim($_POST['email'] ?? '');
$asunto   = trim($_POST['asunto'] ?? '');
$mensaje  = trim($_POST['mensaje'] ?? '');

if (!$nombre || !$email || !$asunto || !$mensaje) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Todos los campos son obligatorios.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Correo electrónico inválido.']);
    exit;
}

try {
    $stmt = db()->prepare("
        INSERT INTO mensajes_contacto (nombre, email, asunto, mensaje) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$nombre, $email, $asunto, $mensaje]);

    echo json_encode(['ok' => true, 'mensaje' => 'Mensaje enviado correctamente.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error al guardar el mensaje.']);
}