<?php
declare(strict_types=1);

/**
 * Pide a Supabase las canciones activas por HTTPS (REST).
 * Devuelve una lista de canciones. Si algo falla, lanza RuntimeException
 * con un mensaje SEGURO: nunca incluye la URL ni la clave.
 */
function leerCatalogoSupabase(): array
{
    $url   = getenv('SUPABASE_URL');
    $clave = getenv('SUPABASE_PUBLISHABLE_KEY');

    if ($url === false || $url === '' || $clave === false || $clave === '') {
        throw new RuntimeException('El catálogo no está configurado.');
    }

    $consulta = '/rest/v1/canciones'
        . '?select=id,title,artist,audio_path,theme_slug,emotion_slug'
        . '&active=eq.true'
        . '&order=id.asc';

    $curl = curl_init(rtrim($url, '/') . $consulta);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 5,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_HTTPHEADER     => ['apikey: ' . $clave, 'Accept: application/json'],
    ]);

    $cuerpo = curl_exec($curl);
    $estado = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

    if ($cuerpo === false || $estado !== 200) {
        throw new RuntimeException('El catálogo no está disponible ahora mismo.');
    }

    try {
        $filas = json_decode($cuerpo, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        throw new RuntimeException('El catálogo devolvió datos no válidos.');
    }

    if (!is_array($filas)) {
        throw new RuntimeException('El catálogo devolvió datos no válidos.');
    }

    return $filas;
}