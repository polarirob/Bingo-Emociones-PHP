<?php
declare(strict_types=1);
$lib = __DIR__ . '/../../../lib/';
require $lib . 'http.php'; require $lib . 'juego.php'; require $lib . 'partidas.php';

exigirMetodo('POST');
$u = exigirLogin();
exigirCsrf();
$d = cuerpoJson();
$id = $d['id'] ?? null; $version = $d['version'] ?? null; $pos = $d['position'] ?? null;
if (!is_int($id) || !is_int($version) || !is_int($pos) || $pos < 0 || $pos > 8) fallo(422, 'datos_invalidos', 'id, version y position (0-8) deben ser enteros.');

try {
    $pdo = conexionDb();
    $pdo->beginTransaction();
    $p = cargarPartida($pdo, $id, $u['id'], true);
    if ($p === null) abortar($pdo, 404, 'no_encontrada', 'Partida no encontrada.');
    if ($p['estado'] !== 'active') abortar($pdo, 409, 'partida_terminada', 'La partida ya terminó.');
    if ((int)$p['version'] !== $version) abortar($pdo, 409, 'version_obsoleta', 'La partida ha cambiado, vuelve a cargarla.');
    $f = $p['filas'];
    if (!puedeMarcar($pos, cartonDe($f), sorteoDe($f), (int)$p['ronda'], marcasDe($f))) {
        abortar($pdo, 409, 'marca_no_permitida', 'Esa canción aún no ha salido o ya está marcada.');
    }
    $pdo->prepare('UPDATE partida_canciones SET marcada = 1 WHERE partida_id = ? AND posicion_carton = ?')->execute([$id, $pos]);
    $marcas = array_merge(marcasDe($f), [$pos]);
    $linea = hayLinea($marcas) || (int)$p['linea'] === 1;
    $estado = hayBingo($marcas) ? 'finished' : 'active';
    $pdo->prepare('UPDATE partidas SET version = version + 1, linea = ?, estado = ? WHERE id = ?')->execute([(int)$linea, $estado, $id]);
    $pdo->commit();
    ok(estadoPublico(cargarPartida($pdo, $id, $u['id'])));
} catch (PDOException) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    fallo(500, 'error_interno', 'No se pudo marcar.');
} catch (RuntimeException $e) { fallo(503, 'bd_no_disponible', $e->getMessage()); }