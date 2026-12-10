<?php
declare(strict_types=1);
require __DIR__ . '/../../lib/http.php';
exigirMetodo('POST');
exigirLogin();
exigirCsrf();
$_SESSION = [];
$p = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
session_destroy();
ok(['cerrada' => true]);