<?php
declare(strict_types=1);

/**
 * Catálogo de PRUEBA: 9 canciones ficticias para montar el cartón 3×3.
 * Más adelante (Fase 4) estas canciones vendrán de Supabase con estos
 * mismos campos, así el cambio será sencillo.
 */
function cancionesDePrueba(): array
{
    return [
        ['id' => 1, 'title' => 'Amanecer',       'artist' => 'Lúa',       'audio_path' => 'audio/01.mp3', 'theme_slug' => 'pop',       'emotion_slug' => 'calma'],
        ['id' => 2, 'title' => 'Tormenta',        'artist' => 'Kes',       'audio_path' => 'audio/02.mp3', 'theme_slug' => 'rock',      'emotion_slug' => 'energia'],
        ['id' => 3, 'title' => 'Olas',            'artist' => 'Mar Azul',  'audio_path' => 'audio/03.mp3', 'theme_slug' => 'ambient',   'emotion_slug' => 'calma'],
        ['id' => 4, 'title' => 'Chispa',          'artist' => 'Nova',      'audio_path' => 'audio/04.mp3', 'theme_slug' => 'electro',   'emotion_slug' => 'energia'],
        ['id' => 5, 'title' => 'Bosque',          'artist' => 'Raíces',    'audio_path' => 'audio/05.mp3', 'theme_slug' => 'folk',      'emotion_slug' => 'calma'],
        ['id' => 6, 'title' => 'Latido',          'artist' => 'Pulso',     'audio_path' => 'audio/06.mp3', 'theme_slug' => 'pop',       'emotion_slug' => 'energia'],
        ['id' => 7, 'title' => 'Niebla',          'artist' => 'Gris',      'audio_path' => 'audio/07.mp3', 'theme_slug' => 'ambient',   'emotion_slug' => 'calma'],
        ['id' => 8, 'title' => 'Fuego',           'artist' => 'Brasa',     'audio_path' => 'audio/08.mp3', 'theme_slug' => 'rock',      'emotion_slug' => 'energia'],
        ['id' => 9, 'title' => 'Calma',           'artist' => 'Sereno',    'audio_path' => 'audio/09.mp3', 'theme_slug' => 'folk',      'emotion_slug' => 'calma'],
    ];
}