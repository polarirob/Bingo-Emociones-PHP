<?php
declare(strict_types=1);

require __DIR__ . '/../../lib/emociones.php';

header('Content-Type: application/json; charset=utf-8');

/** Envía una respuesta JSON con su código HTTP y termina. */
function responder(int $codigo, array $cuerpo): never
{
    http_response_code($codigo);
    echo json_encode($cuerpo, JSON_UNESCAPED_UNICODE);
    exit;
}

function fallo(int $codigo, string $clave, string $mensaje): never
{
    responder($codigo, ['ok' => false, 'error' => ['code' => $clave, 'message' => $mensaje]]);
}

// 1. Solo POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    fallo(405, 'metodo_no_permitido', 'Usa POST.');
}

// 2. Leer y decodificar el cuerpo JSON.
try {
    $datos = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException) {
    fallo(422, 'json_invalido', 'El cuerpo no es un JSON válido.');
}
if (!is_array($datos)) {
    fallo(422, 'json_invalido', 'El cuerpo debe ser un objeto JSON.');
}

// 3. Validar la emoción.
$emocion = $datos['emotion'] ?? null;
if (!is_string($emocion) || !in_array($emocion, emocionesValidas(), true)) {
    fallo(422, 'emocion_invalida', 'Falta la emoción o no es una de las permitidas.');
}

// 4. Validar los temas (lista de textos tipo slug, opcional).
$temas = $datos['themes'] ?? [];
if (!is_array($temas) || !array_is_list($temas) || count($temas) > 10) {
    fallo(422, 'temas_invalidos', 'themes debe ser una lista de hasta 10 temas.');
}
foreach ($temas as $tema) {
    if (!is_string($tema) || preg_match('/^[a-z0-9-]{1,40}$/', $tema) !== 1) {
        fallo(422, 'temas_invalidos', 'Cada tema debe ser un texto en minúsculas, números y guiones.');
    }
}

// 5. Todo correcto. No se guarda nada.
responder(200, ['ok' => true, 'data' => ['emotion' => $emocion, 'themes' => $temas]]);