# Bingo musical por temas y emociones

Práctica RA4 · Desenvolupament Web en Entorn Servidor. Bingo musical: cuenta de usuario, cartón 3×3 por emoción (simple o mix 5+4), sorteo de 9 a 15 canciones, marcas, línea y bingo, e historial recuperable. Dos interfaces (PHP/HTML y React) sobre las mismas reglas PHP.

## Stack
PHP 8.5 + Apache (Docker, :8093) · MariaDB 11.4 · Supabase (catálogo, HTTPS) · React + Vite (:5174)

## Arranque
1. `cp .env.example .env` y define `DB_PASSWORD`, `DB_ROOT_PASSWORD`, `SUPABASE_URL`, `SUPABASE_PUBLISHABLE_KEY`.
2. `docker compose up -d --build`
3. Cargar el esquema (solo la primera vez, si el volumen ya existía):
   `docker compose exec -T mariadb sh -c 'mariadb -ubingo_app -p"$MARIADB_PASSWORD" bingo' < sql/mariadb/01-esquema.sql`
4. Frontend: `cd frontend && npm install && npm run dev -- --port 5174`
5. Abrir http://localhost:5174 (React) o http://localhost:8093/php/carton.php (PHP).

## Pruebas de reglas
`docker run --rm -v "$PWD/backend:/app" php:8.5-cli php /app/test/juego_test.php`

## Estructura
`backend/public` (index, api, php) · `backend/lib` (reglas y conexiones privadas) · `sql/` · `frontend/` · `docs/` (arquitectura, API, pruebas)

Nunca se suben `.env`, credenciales, cookies, tokens ni audio sin autorización.
