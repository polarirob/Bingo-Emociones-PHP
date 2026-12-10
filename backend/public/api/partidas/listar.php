<?php // listar.php
declare(strict_types=1);
require __DIR__ . '/../../../lib/http.php';
exigirMetodo('GET');
$u = exigirLogin();
try {
    $st = conexionDb()->prepare('SELECT id, modo, emocion_1, emocion_2, estado, ronda, linea, creado_en FROM partidas WHERE usuario_id = ? ORDER BY id DESC');
    $st->execute([$u['id']]);
    ok($st->fetchAll());
} catch (RuntimeException $e) { fallo(503, 'bd_no_disponible', $e->getMessage()); }