<?php 
header('content-type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Bingo musical · Entorno</title>
</head>
<body>
  <h1>🎵 Bingo musical · el entorno funciona</h1>
  <p>PHP versión: <?= PHP_VERSION ?></p>
  <p>Extensiones cargadas:
    <?= extension_loaded('pdo_mysql') ? 'pdo_mysql ✅' : 'pdo_mysql ❌' ?> ·
    <?= extension_loaded('curl') ? 'curl ✅' : 'curl ❌' ?>
  </p>
</body>
</html>