<?php // leer.php
declare(strict_types=1);
$lib = __DIR__ . '/../../../lib/';
require $lib . 'http.php'; require $lib . 'partidas.php';
exigirMetodo('GET');
$u = exigirLogin();
$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) fallo(422, 'id_invalido', 'id debe ser un número.');
try {
    $p = cargarPartida(conexionDb(), (int)$id, $u['id']);
} catch (RuntimeException $e) { fallo(503, 'bd_no_disponible', $e->getMessage()); }
if ($p === null) fallo(404, 'no_encontrada', 'Partida no encontrada.');
ok(estadoPublico($p));