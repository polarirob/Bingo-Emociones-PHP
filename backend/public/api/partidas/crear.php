<?php
declare(strict_types=1);
$lib = __DIR__ . '/../../../lib/';
require $lib . 'http.php'; require $lib . 'catalogo.php'; require $lib . 'emociones.php';
require $lib . 'juego.php'; require $lib . 'partidas.php';

exigirMetodo('POST');
$u = exigirLogin();
exigirCsrf();
$d = cuerpoJson();
$modo = $d['mode'] ?? ''; $emociones = $d['emotions'] ?? []; $temas = $d['themes'] ?? []; $rid = $d['request_id'] ?? '';

if (!in_array($modo, ['simple', 'mix'], true)) fallo(422, 'modo_invalido', 'mode debe ser simple o mix.');
if (!is_array($emociones) || !array_is_list($emociones)) fallo(422, 'emocion_invalida', 'emotions debe ser una lista.');
foreach ($emociones as $em) {
    if (!is_string($em) || !in_array($em, emocionesValidas(), true)) fallo(422, 'emocion_invalida', 'Emoción no permitida.');
}
if (!is_array($temas) || !array_is_list($temas) || count($temas) > 10) fallo(422, 'temas_invalidos', 'themes inválido.');
foreach ($temas as $t) {
    if (!is_string($t) || preg_match('/^[a-z0-9-]{1,40}$/', $t) !== 1) fallo(422, 'temas_invalidos', 'Tema inválido.');
}
if (!is_string($rid) || preg_match('/^[A-Za-z0-9_-]{8,64}$/', $rid) !== 1) fallo(422, 'request_id_invalido', 'request_id inválido (8-64 caracteres).');

try {
    $pdo = conexionDb();
    $buscar = $pdo->prepare('SELECT id FROM partidas WHERE usuario_id = ? AND request_id = ?');
    $buscar->execute([$u['id'], $rid]);
    if ($existente = $buscar->fetchColumn()) ok(estadoPublico(cargarPartida($pdo, (int)$existente, $u['id'])), 200);

    try { $catalogo = leerCatalogoSupabase(); }
    catch (RuntimeException $e) { fallo(503, 'catalogo_no_disponible', $e->getMessage()); }
    try { $carton = construirCarton($catalogo, $modo, $emociones, $temas); }
    catch (InvalidArgumentException $e) { fallo(422, 'no_se_puede_crear', $e->getMessage()); }

    $elegibles = [];
    foreach ($emociones as $em) $elegibles = array_merge($elegibles, filtrarCanciones($catalogo, $em, $temas));
    $sorteo = construirSorteo($carton, $elegibles);
    $pos = [];
    foreach ($carton as $i => $c) $pos[$c['id']] = $i;

    $pdo->beginTransaction();
    $pdo->prepare("INSERT INTO partidas (usuario_id, request_id, modo, emocion_1, emocion_2, estado, ronda, version) VALUES (?,?,?,?,?,'active',0,1)")
        ->execute([$u['id'], $rid, $modo, $emociones[0], $emociones[1] ?? null]);
    $id = (int)$pdo->lastInsertId();
    $ins = $pdo->prepare('INSERT INTO partida_canciones (partida_id, cancion_id, title, artist, audio_path, theme_slug, emotion_slug, orden_sorteo, posicion_carton) VALUES (?,?,?,?,?,?,?,?,?)');
    foreach ($sorteo as $i => $c) {
        $ins->execute([$id, $c['id'], $c['title'], $c['artist'], $c['audio_path'], $c['theme_slug'], $c['emotion_slug'], $i + 1, $pos[$c['id']] ?? null]);
    }
    $pdo->commit();
} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    if ($e->getCode() === '23000') { // request_id repetido por carrera: devolver la existente
        $buscar->execute([$u['id'], $rid]);
        ok(estadoPublico(cargarPartida($pdo, (int)$buscar->fetchColumn(), $u['id'])), 200);
    }
    fallo(500, 'error_interno', 'No se pudo crear la partida.');
} catch (RuntimeException $e) { fallo(503, 'bd_no_disponible', $e->getMessage()); }

ok(estadoPublico(cargarPartida($pdo, $id, $u['id'])), 201);