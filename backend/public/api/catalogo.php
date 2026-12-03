<?php
declare(strict_types=1);

require __DIR__ . '/../../lib/catalogo.php';

header('Content-Type: application/json; charset=utf-8');

function responder(int $codigo, array $cuerpo): never
{
    http_response_code($codigo);
    echo json_encode($cuerpo, JSON_UNESCAPED_UNICODE);
    exit;
}

// Solo GET.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    responder(405, [
        'ok'    => false,
        'error' => ['code' => 'metodo_no_permitido', 'message' => 'Usa GET.'],
    ]);
}

try {
    $canciones = leerCatalogoSupabase();
} catch (RuntimeException $e) {
    // El mensaje de la excepción ya es seguro (sin URL ni clave).
    responder(503, [
        'ok'    => false,
        'error' => ['code' => 'catalogo_no_disponible', 'message' => $e->getMessage()],
    ]);
}

responder(200, ['ok' => true, 'data' => $canciones]);