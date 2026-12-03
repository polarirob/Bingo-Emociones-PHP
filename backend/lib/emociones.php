<?php
declare(strict_types=1);

/** Las 12 emociones que admite el juego. El servidor es quien decide qué vale. */
function emocionesValidas(): array
{
    return [
        'alegria', 'calma', 'energia', 'nostalgia', 'tristeza', 'romance',
        'motivacion', 'misterio', 'melancolia', 'esperanza', 'rabia', 'diversion',
    ];
}