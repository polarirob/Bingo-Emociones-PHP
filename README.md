# Bingo musical por temas y emociones

Práctica RA4 · Desenvolupament Web en Entorn Servidor.
Bingo musical donde cada usuario elige temas y emociones, recibe un cartón 3×3
de canciones, el servidor sortea y el usuario marca buscando línea o bingo.
Dos interfaces (PHP/HTML y React) sobre las mismas reglas del servidor PHP.

## Stack
- PHP 8.5 + Apache (Docker) · puerto 8093
- MariaDB 11.4 (usuarios y partidas)
- Supabase (catálogo de canciones, HTTPS)
- React + Vite (frontend)

## Arranque
1. Copia `.env.example` a `.env` y define las contraseñas.
2. `docker compose up -d --build`
3. Abre http://localhost:8093

## Estructura
- `backend/public/` — código publicado por Apache (index, api, php, audio)
- `backend/lib/` — conexiones y reglas privadas (fuera de la web)
- `sql/` — esquema MariaDB y datos del catálogo
- `frontend/` — aplicación React (Vite)
- `docs/` — arquitectura, API y pruebas