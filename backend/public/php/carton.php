<?php
declare(strict_types=1);

// Traemos las canciones de prueba desde la carpeta privada lib/.
require __DIR__ . '/../../lib/canciones_prueba.php';

/** Escapa texto para que el HTML se muestre como TEXTO (protección XSS). */
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$canciones = cancionesDePrueba();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Cartón de prueba · Bingo musical</title>
  <style>
    body   { font-family: system-ui, sans-serif; margin: 2rem; }
    .carton {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.75rem;
      max-width: 540px;
    }
    .casilla {
      border: 2px solid #4b5563;
      border-radius: 10px;
      padding: 0.75rem;
      min-height: 90px;
    }
    .titulo  { font-weight: bold; }
    .artista { color: #6b7280; font-size: 0.9rem; }
    .meta    { margin-top: 0.4rem; font-size: 0.8rem; color: #2563eb; }
  </style>
</head>
<body>
  <h1>🎲 Cartón de prueba (3 × 3)</h1>

  <div class="carton">
    <?php foreach ($canciones as $cancion): ?>
      <div class="casilla">
        <div class="titulo"><?= e($cancion['title']) ?></div>
        <div class="artista"><?= e($cancion['artist']) ?></div>
        <div class="meta"><?= e($cancion['theme_slug']) ?> · <?= e($cancion['emotion_slug']) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</body>
</html>