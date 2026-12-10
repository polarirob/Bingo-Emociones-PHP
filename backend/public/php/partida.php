<?php
declare(strict_types=1);
// Vista PHP/HTML de una partida (la misma que muestra React). Solo lectura.
$lib = __DIR__ . '/../../lib/';
require $lib . 'http.php';
require $lib . 'partidas.php';
header('Content-Type: text/html; charset=utf-8');

function e(string $t): string { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }

$u = usuarioActual();
$p = null;
if ($u !== null && ctype_digit((string)($_GET['id'] ?? ''))) {
    $partida = cargarPartida(conexionDb(), (int)$_GET['id'], $u['id']);
    $p = $partida ? estadoPublico($partida) : null;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Partida · Bingo musical</title>
  <style>
    body { font-family: system-ui, sans-serif; margin: 2rem; }
    .carton { display: grid; grid-template-columns: repeat(3, 1fr); gap: .75rem; max-width: 600px; }
    .casilla { border: 2px solid #4b5563; border-radius: 10px; padding: .75rem; }
    .marcada { background: #d1fae5; border-color: #059669; }
  </style>
</head>
<body>
<?php if ($u === null): ?>
  <p>Debes iniciar sesión (entra primero desde la app React).</p>
<?php elseif ($p === null): ?>
  <p>Partida no encontrada (usa <code>?id=1</code>).</p>
<?php else: ?>
  <h1>Partida #<?= $p['id'] ?> · <?= e($p['modo']) ?> · <?= e(implode(' + ', $p['emociones'])) ?></h1>
  <p>Ronda <?= $p['ronda'] ?>/<?= $p['total_sorteo'] ?> · <?= $p['linea'] ? '✅ Línea' : 'Sin línea' ?> · <?= $p['bingo'] ? '🎉 BINGO' : 'En juego' ?></p>
  <div class="carton">
    <?php foreach ($p['carton'] as $c): ?>
      <div class="casilla <?= $c['marcada'] ? 'marcada' : '' ?>">
        <b><?= e($c['title']) ?></b><br><?= e($c['artist']) ?><br>
        <small><?= e($c['theme_slug']) ?> · <?= e($c['emotion_slug']) ?></small><br>
        <?= $c['marcada'] ? '✔ marcada' : ($c['salida'] ? '🔔 ha salido' : '⏳ aún no') ?>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
</body>
</html>
