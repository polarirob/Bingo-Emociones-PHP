let csrf = null

async function pedir(url, opciones = {}) {
  const headers = {}
  if (opciones.body) headers['Content-Type'] = 'application/json'
  if (opciones.method && opciones.method !== 'GET' && csrf) headers['X-CSRF-Token'] = csrf
  const respuesta = await fetch(url, { ...opciones, headers })
  const contenido = await respuesta.json()
  if (!respuesta.ok || !contenido.ok) {
    const error = new Error(contenido?.error?.message ?? 'Error de comunicación con el servidor')
    error.status = respuesta.status
    throw error
  }
  return contenido.data
}
const post = (url, cuerpo = {}) => pedir(url, { method: 'POST', body: JSON.stringify(cuerpo) })

export const obtenerCatalogo = () => pedir('/api/catalogo.php')
export const comprobarDisponibilidad = (emotion, themes = []) => post('/api/disponibilidad.php', { emotion, themes })
export async function sesion() { const d = await pedir('/api/session.php'); csrf = d.csrf; return d.usuario }
export async function login(email, password) { const d = await post('/api/login.php', { email, password }); csrf = d.csrf; return d }
export const registrar = (nombre, email, password) => post('/api/register.php', { nombre, email, password })
export async function logout() { await post('/api/logout.php'); csrf = null }
export const crearPartida = (mode, emotions, themes = []) =>
  post('/api/partidas/crear.php', { mode, emotions, themes, request_id: crypto.randomUUID() })
export const listarPartidas = () => pedir('/api/partidas/listar.php')
export const leerPartida = (id) => pedir('/api/partidas/leer.php?id=' + id)
export const avanzar = (id, version) => post('/api/partidas/avanzar.php', { id, version })
export const marcar = (id, version, position) => post('/api/partidas/marcar.php', { id, version, position })