<?php
declare(strict_types=1);

require __DIR__ . '/../../lib/canciones_prueba.php';

// Toda respuesta de esta ruta es JSON.
header('Content-Type: application/json; charset=utf-8');

// Esta ruta SOLO responde a GET. Cualquier otro método → 405.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode([
        'ok'    => false,
        'error' => ['code' => 'metodo_no_permitido', 'message' => 'Usa GET.'],
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Caso correcto: devolvemos la lista con el contrato {ok:true, data:[...]}.
$canciones = cancionesDePrueba();

http_response_code(200);
echo json_encode([
    'ok'   => true,
    'data' => $canciones,
], JSON_UNESCAPED_UNICODE);