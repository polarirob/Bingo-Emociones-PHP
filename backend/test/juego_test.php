<?php
require __DIR__ . '/../lib/juego.php';

function prueba(string $nombre, bool $ok): void { echo ($ok ? 'OK    ' : 'FALLO ') . $nombre . "\n"; }
function cancion(int $i, string $e): array { return ['id' => $i, 'emotion_slug' => $e, 'theme_slug' => 'pop']; }
function lanza(callable $f): bool { try { $f(); return false; } catch (InvalidArgumentException) { return true; } }

$ocho = array_map(fn($i) => cancion($i, 'calma'), range(1, 8));
prueba('8 canciones: no se puede crear', lanza(fn() => construirCarton($ocho, 'simple', ['calma'])));

$mix = array_merge(
    array_map(fn($i) => cancion($i, 'calma'), range(1, 4)),
    array_map(fn($i) => cancion($i, 'energia'), range(5, 14))
);
prueba('Mix 4 calma + 10 energía: rechazado', lanza(fn() => construirCarton($mix, 'mix', ['calma', 'energia'])));

$carton = array_map(fn($i) => cancion($i, 'calma'), range(1, 9));
$sorteo = $carton;
prueba('Marcar antes del sorteo no se permite', !puedeMarcar(0, $carton, $sorteo, 0, []));
prueba('Marcar tras salir sí se permite', puedeMarcar(0, $carton, $sorteo, 1, []));
prueba('Marcas 0,1,2 = línea', hayLinea([0, 1, 2]));
prueba('Marcas 0,4,8 no es línea', !hayLinea([0, 4, 8]));
prueba('9 marcas = bingo', hayBingo(range(0, 8)));