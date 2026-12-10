<?php
declare(strict_types=1);
require __DIR__ . '/../../lib/http.php';
exigirMetodo('POST');
$d = cuerpoJson();
$email = strtolower(trim((string)($d['email'] ?? '')));
$nombre = trim((string)($d['nombre'] ?? ''));
$pass = (string)($d['password'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) fallo(422, 'email_invalido', 'Email no válido.');
if ($nombre === '' || mb_strlen($nombre) > 60) fallo(422, 'nombre_invalido', 'Nombre obligatorio (máx. 60).');
if (strlen($pass) < 8) fallo(422, 'password_corta', 'La contraseña necesita 8 caracteres o más.');
try {
    $st = conexionDb()->prepare('INSERT INTO usuarios (email, nombre, password_hash) VALUES (?, ?, ?)');
    $st->execute([$email, $nombre, password_hash($pass, PASSWORD_DEFAULT)]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') fallo(422, 'email_repetido', 'Ese email ya está registrado.');
    fallo(500, 'error_interno', 'No se pudo registrar.');
} catch (RuntimeException $e) { fallo(503, 'bd_no_disponible', $e->getMessage()); }
ok(['nombre' => $nombre, 'email' => $email], 201);