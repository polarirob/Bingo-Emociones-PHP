# API

Formato: éxito `{"ok":true,"data":...}`; error `{"ok":false,"error":{"code":"...","message":"..."}}`.
Los POST privados llevan la cabecera `X-CSRF-Token` (se obtiene en `login.php` o `session.php`) y la cookie de sesión.

| Método y ruta | Descripción | Códigos |
|---|---|---|
| GET `/api/catalogo.php` | Canciones activas (Supabase) | 200, 405, 503 |
| POST `/api/disponibilidad.php` | Valida `{"emotion","themes"}`; no escribe | 200, 422 |
| POST `/api/register.php` | `{"email","nombre","password"}` | 201, 422 |
| POST `/api/login.php` | `{"email","password"}` | 200, 401 |
| GET `/api/session.php` | Usuario y token CSRF | 200, 401 |
| POST `/api/logout.php` | Cierra sesión | 200, 401 |
| POST `/api/partidas/crear.php` | `{"mode","emotions","themes","request_id"}` | 201 (200 si el `request_id` ya existía), 401, 422, 503 |
| GET `/api/partidas/listar.php` | Historial de la cuenta | 200, 401 |
| GET `/api/partidas/leer.php?id=` | Partida propia | 200, 401, 404 |
| POST `/api/partidas/avanzar.php` | `{"id","version"}` | 200, 401, 404, 409, 422 |
| POST `/api/partidas/marcar.php` | `{"id","version","position"}` | 200, 401, 404, 409, 422 |

## Ejemplo
```
curl -c /tmp/c.txt -X POST localhost:8093/api/login.php -d '{"email":"a@a.com","password":"12345678"}'
curl -b /tmp/c.txt -X POST localhost:8093/api/partidas/crear.php -H "X-CSRF-Token: <token>" \
  -d '{"mode":"simple","emotions":["calma"],"themes":[],"request_id":"prueba-0001"}'
```
Respuesta de partida: `id, modo, emociones, estado (active|finished), ronda, version, linea, bingo, total_sorteo, carton[9], canciones_salidas[]`.
