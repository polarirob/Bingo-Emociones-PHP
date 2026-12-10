<?php
declare(strict_types=1);
require __DIR__ . '/../../lib/http.php';
exigirMetodo('POST');
$d = cuerpoJson();
$email = strtolower(trim((string)($d['email'] ?? '')));
$pass = (string)($d['password'] ?? '');
try {
    $st = conexionDb()->prepare('SELECT id, nombre, email, password_hash FROM usuarios WHERE email = ?');
    $st->execute([$email]);
    $u = $st->fetch();
} catch (RuntimeException $e) { fallo(503, 'bd_no_disponible', $e->getMessage()); }
if (!$u || !password_verify($pass, $u['password_hash'])) fallo(401, 'credenciales', 'Email o contraseña incorrectos.');
iniciarSesion();
session_regenerate_id(true);
$_SESSION['usuario_id'] = (int)$u['id'];
$_SESSION['nombre'] = $u['nombre'];
$_SESSION['email'] = $u['email'];
ok(['nombre' => $u['nombre'], 'email' => $u['email'], 'csrf' => tokenCsrf()]);