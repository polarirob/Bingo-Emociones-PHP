# Pruebas

## Reglas (`php backend/test/juego_test.php`)
| Caso | Resultado |
|---|---|
| Solo 8 canciones elegibles | OK: no se puede crear |
| Mix: 4 calma + 10 energía | OK: rechazado |
| Marcar antes del sorteo | OK: no permitido |
| Marcar tras salir | OK: permitido |
| Marcas 0, 1, 2 | OK: línea |
| Marcas 0, 4, 8 | OK: no es línea |
| 9 marcas | OK: bingo |

## HTTP (curl)
| Caso | Resultado |
|---|---|
| Registro válido | 201 |
| Login válido | 200 + cookie de sesión + token CSRF |
| `session.php` con cookie | 200 |
| POST sin token CSRF | 403 `csrf_invalido` |
| `crear.php` simple/calma | 201 con cartón de 9 canciones |
| `avanzar.php` | 200, `ronda` 0→1, `version` 1→2 |
| `listar.php` | 200 con la partida creada |

## Rechazos y seguridad (curl)
| Caso | Esperado | Resultado |
|---|---|---|
| Marcar antes de que salga la canción | 409 | 409 OK |
| Marcar una que ya salió | 200 | 200 OK |
| Repetir la marca | 409 | 409 OK |
| Versión antigua | 409 | 409 OK |
| POST sin token CSRF | 403 | 403 OK |
| Otro usuario lee mi partida | 404 | 404 OK |
| Ruta privada tras logout | 401 | 401 OK |
