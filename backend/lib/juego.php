<?php
declare(strict_types=1);

/** Canciones de una emoción y, si se pasan temas, solo de esos temas. */
function filtrarCanciones(array $canciones, string $emocion, array $temas = []): array
{
    return array_values(array_filter($canciones, function ($c) use ($emocion, $temas) {
        if ($c['emotion_slug'] !== $emocion) return false;
        return $temas === [] || in_array($c['theme_slug'], $temas, true);
    }));
}

/** Cartón de 9 canciones. Simple: 1 emoción (9). Mix: 2 emociones distintas (5 + 4). */
function construirCarton(array $canciones, string $modo, array $emociones, array $temas = []): array
{
    if ($modo === 'simple') {
        if (count($emociones) !== 1) {
            throw new InvalidArgumentException('El modo simple necesita 1 emoción.');
        }
        $pool = filtrarCanciones($canciones, $emociones[0], $temas);
        if (count($pool) < 9) {
            throw new InvalidArgumentException('No hay canciones suficientes (mínimo 9).');
        }
        shuffle($pool);
        return array_slice($pool, 0, 9);
    }

    if ($modo === 'mix') {
        if (count($emociones) !== 2 || $emociones[0] === $emociones[1]) {
            throw new InvalidArgumentException('El modo mix necesita 2 emociones distintas.');
        }
        $a = filtrarCanciones($canciones, $emociones[0], $temas);
        $b = filtrarCanciones($canciones, $emociones[1], $temas);
        if (count($a) < 5) {
            throw new InvalidArgumentException("Faltan canciones de {$emociones[0]} (mínimo 5).");
        }
        if (count($b) < 4) {
            throw new InvalidArgumentException("Faltan canciones de {$emociones[1]} (mínimo 4).");
        }
        shuffle($a);
        shuffle($b);
        $carton = array_merge(array_slice($a, 0, 5), array_slice($b, 0, 4));
        shuffle($carton);
        return $carton;
    }

    throw new InvalidArgumentException('Modo no válido.');
}

/** Sorteo de 9 a 15 canciones distintas: las 9 del cartón + algunas extra. */
function construirSorteo(array $carton, array $elegibles): array
{
    $ids = array_column($carton, 'id');
    $extras = array_values(array_filter($elegibles, fn($c) => !in_array($c['id'], $ids, true)));
    shuffle($extras);
    $total = random_int(9, 15);
    $cuantasExtra = min($total - 9, count($extras));
    $sorteo = array_merge($carton, array_slice($extras, 0, $cuantasExtra));
    shuffle($sorteo);
    return $sorteo;
}

/** ¿Se puede marcar esa casilla? Debe existir, no estar marcada y su canción ya haber salido. */
function puedeMarcar(int $posicion, array $carton, array $sorteo, int $ronda, array $marcas): bool
{
    if ($posicion < 0 || $posicion > 8 || !isset($carton[$posicion])) return false;
    if (in_array($posicion, $marcas, true)) return false;
    $salidas = array_column(array_slice($sorteo, 0, $ronda), 'id');
    return in_array($carton[$posicion]['id'], $salidas, true);
}

/** Línea: una fila horizontal completa. */
function hayLinea(array $marcas): bool
{
    foreach ([[0, 1, 2], [3, 4, 5], [6, 7, 8]] as $fila) {
        if (array_diff($fila, $marcas) === []) return true;
    }
    return false;
}

/** Bingo: las 9 casillas marcadas. */
function hayBingo(array $marcas): bool
{
    return array_diff(range(0, 8), $marcas) === [];
}