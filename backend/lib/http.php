<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

function responder(int $codigo, array $cuerpo): never {
    http_response_code($codigo);
    echo json_encode($cuerpo, JSON_UNESCAPED_UNICODE);
    exit;
}
function ok(mixed $data, int $codigo = 200): never { responder($codigo, ['ok' => true, 'data' => $data]); }
function fallo(int $codigo, string $clave, string $msg): never {
    responder($codigo, ['ok' => false, 'error' => ['code' => $clave, 'message' => $msg]]);
}
function exigirMetodo(string $metodo): void {
    if ($_SERVER['REQUEST_METHOD'] !== $metodo) { header("Allow: $metodo"); fallo(405, 'metodo_no_permitido', "Usa $metodo."); }
}
function cuerpoJson(): array {
    try { $d = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR); }
    catch (JsonException) { fallo(422, 'json_invalido', 'El cuerpo no es un JSON válido.'); }
    if (!is_array($d)) fallo(422, 'json_invalido', 'El cuerpo debe ser un objeto JSON.');
    return $d;
}
function iniciarSesion(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => '/']);
        session_start();
    }
}
function usuarioActual(): ?array {
    iniciarSesion();
    return isset($_SESSION['usuario_id'])
        ? ['id' => $_SESSION['usuario_id'], 'nombre' => $_SESSION['nombre'], 'email' => $_SESSION['email']] : null;
}
function exigirLogin(): array {
    $u = usuarioActual();
    if ($u === null) fallo(401, 'no_autenticado', 'Debes iniciar sesión.');
    return $u;
}
function tokenCsrf(): string {
    iniciarSesion();
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function exigirCsrf(): void {
    iniciarSesion();
    $t = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $t)) fallo(403, 'csrf_invalido', 'Token CSRF inválido.');
}