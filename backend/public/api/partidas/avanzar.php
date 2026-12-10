<?php
declare(strict_types=1);
$lib = __DIR__ . '/../../../lib/';
require $lib . 'http.php'; require $lib . 'partidas.php';

exigirMetodo('POST');
$u = exigirLogin();
exigirCsrf();
$d = cuerpoJson();
$id = $d['id'] ?? null; $version = $d['version'] ?? null;
if (!is_int($id) || !is_int($version)) fallo(422, 'datos_invalidos', 'id y version deben ser enteros.');

try {
    $pdo = conexionDb();
    $pdo->beginTransaction();
    $p = cargarPartida($pdo, $id, $u['id'], true);
    if ($p === null) abortar($pdo, 404, 'no_encontrada', 'Partida no encontrada.');
    if ($p['estado'] !== 'active') abortar($pdo, 409, 'partida_terminada', 'La partida ya terminó.');
    if ((int)$p['version'] !== $version) abortar($pdo, 409, 'version_obsoleta', 'La partida ha cambiado, vuelve a cargarla.');
    if ((int)$p['ronda'] >= count($p['filas'])) abortar($pdo, 409, 'sorteo_completo', 'No quedan canciones por sortear.');
    $pdo->prepare('UPDATE partidas SET ronda = ronda + 1, version = version + 1 WHERE id = ?')->execute([$id]);
    $pdo->commit();
    ok(estadoPublico(cargarPartida($pdo, $id, $u['id'])));
} catch (PDOException) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    fallo(500, 'error_interno', 'No se pudo avanzar.');
} catch (RuntimeException $e) { fallo(503, 'bd_no_disponible', $e->getMessage()); }