<?php
declare(strict_types=1);

function abortar(PDO $pdo, int $codigo, string $clave, string $msg): never {
    if ($pdo->inTransaction()) $pdo->rollBack();
    fallo($codigo, $clave, $msg);
}

/** Lee una partida SOLO si es del usuario. $bloquear=true usa FOR UPDATE (dentro de transacción). */
function cargarPartida(PDO $pdo, int $id, int $usuarioId, bool $bloquear = false): ?array {
    $st = $pdo->prepare('SELECT * FROM partidas WHERE id = ? AND usuario_id = ?' . ($bloquear ? ' FOR UPDATE' : ''));
    $st->execute([$id, $usuarioId]);
    $p = $st->fetch();
    if (!$p) return null;
    $st = $pdo->prepare('SELECT * FROM partida_canciones WHERE partida_id = ? ORDER BY orden_sorteo');
    $st->execute([$id]);
    $p['filas'] = $st->fetchAll();
    return $p;
}

function cartonDe(array $filas): array {
    $carton = [];
    foreach ($filas as $f) {
        if ($f['posicion_carton'] !== null) $carton[(int)$f['posicion_carton']] = ['id' => (int)$f['cancion_id']];
    }
    ksort($carton);
    return $carton;
}
function sorteoDe(array $filas): array {
    return array_map(fn($f) => ['id' => (int)$f['cancion_id']], $filas);
}
function marcasDe(array $filas): array {
    $m = [];
    foreach ($filas as $f) if ($f['posicion_carton'] !== null && (int)$f['marcada'] === 1) $m[] = (int)$f['posicion_carton'];
    return $m;
}

/** Lo que ve el cliente: solo canciones ya salidas, nunca el sorteo futuro. */
function estadoPublico(array $p): array {
    $ronda = (int)$p['ronda'];
    $carton = [];
    $salidas = [];
    foreach ($p['filas'] as $f) {
        $salida = (int)$f['orden_sorteo'] <= $ronda;
        if ($salida) $salidas[] = ['orden' => (int)$f['orden_sorteo'], 'title' => $f['title'], 'artist' => $f['artist'], 'audio_path' => $f['audio_path']];
        if ($f['posicion_carton'] !== null) {
            $carton[(int)$f['posicion_carton']] = [
                'posicion' => (int)$f['posicion_carton'], 'title' => $f['title'], 'artist' => $f['artist'],
                'audio_path' => $f['audio_path'], 'theme_slug' => $f['theme_slug'], 'emotion_slug' => $f['emotion_slug'],
                'marcada' => (int)$f['marcada'] === 1, 'salida' => $salida,
            ];
        }
    }
    ksort($carton);
    return [
        'id' => (int)$p['id'], 'modo' => $p['modo'], 'emociones' => array_values(array_filter([$p['emocion_1'], $p['emocion_2']])),
        'estado' => $p['estado'], 'ronda' => $ronda, 'version' => (int)$p['version'],
        'linea' => (int)$p['linea'] === 1, 'bingo' => $p['estado'] === 'finished',
        'total_sorteo' => count($p['filas']), 'carton' => array_values($carton), 'canciones_salidas' => $salidas,
    ];
}