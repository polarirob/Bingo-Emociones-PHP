<?php
declare(strict_types=1);

/**
 * Devuelve la conexión PDO a MariaDB (una sola por petición).
 * Lee los datos de las variables de entorno. Si falla, lanza una
 * RuntimeException con un mensaje SEGURO: sin host, usuario ni contraseña.
 */
function conexionDb(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host    = getenv('DB_HOST') ?: 'mariadb';
    $nombre  = getenv('DB_NAME') ?: 'bingo';
    $usuario = getenv('DB_USER') ?: 'bingo_app';
    $clave   = getenv('DB_PASSWORD');

    if ($clave === false || $clave === '') {
        throw new RuntimeException('La base de datos no está configurada.');
    }

    try {
        $pdo = new PDO(
            "mysql:host={$host};dbname={$nombre};charset=utf8mb4",
            $usuario,
            $clave,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    } catch (PDOException) {
        // No se relanza la excepción original: su mensaje puede incluir datos de conexión.
        throw new RuntimeException('No se pudo conectar con la base de datos.');
    }

    return $pdo;
}