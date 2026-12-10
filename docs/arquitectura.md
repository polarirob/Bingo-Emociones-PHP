# Arquitectura

```
Navegador ──► React (Vite, :5174) ──proxy /api──┐
Navegador ──► Vista PHP/HTML (:8093) ───────────┤
                                                ▼
                                   Apache + PHP 8.5 (:8093)
                                   public/api/*  (endpoints JSON)
                                   lib/ (privada): reglas, BD, catálogo
                                      │                    │
                                      ▼                    ▼
                                  MariaDB 11.4          Supabase (HTTPS)
                       (usuarios, partidas, canciones)  (catálogo de canciones activas)
```

- **El servidor decide.** Cartón, sorteo, marcas, línea y bingo se calculan en `lib/juego.php`. React y la vista PHP solo muestran lo que PHP confirma.
- **`backend/lib` no es pública:** se monta en `/var/www/lib`, fuera de `/var/www/html`.
- **React nunca habla con MariaDB ni con Supabase:** solo con `/api/*` (centralizado en `frontend/src/lib/api.js`).
- **Persistencia:** `partidas` guarda estado, `ronda` y `version`; `partida_canciones` guarda una copia de los metadatos de cada canción, su orden de sorteo y su posición en el cartón. El sorteo futuro nunca se envía al cliente.
- **Concurrencia:** cada cambio comprueba `version`; si no coincide responde 409 y el cliente vuelve a leer la partida.
- **Seguridad:** `password_hash`/`password_verify`, sesión con cookie HttpOnly + SameSite, token CSRF en las peticiones POST, consultas PDO preparadas, `htmlspecialchars` en la vista PHP, secretos solo en `.env` (fuera de Git).

## Decisión de PHP que se puede explicar
`puedeMarcar()` solo permite marcar una casilla si su canción está entre las `ronda` primeras del sorteo y no estaba marcada. Así el cliente no puede hacer trampas aunque modifique el JavaScript.

## Cómo se conserva la partida
Al crearla, una transacción guarda la partida y las canciones del sorteo en MariaDB. Cada acción (avanzar, marcar) actualiza la base y sube `version`. Al volver a entrar, `listar.php` y `leer.php` reconstruyen el estado desde la base.
