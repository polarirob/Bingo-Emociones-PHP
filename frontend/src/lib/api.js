// Único punto de contacto con la API PHP. Los componentes nunca llaman a fetch directamente.
async function pedir(url, opciones = {}) {
  const respuesta = await fetch(url, opciones)
  const contenido = await respuesta.json()

  if (!respuesta.ok || !contenido.ok) {
    throw new Error(contenido?.error?.message ?? 'Error de comunicación con el servidor')
  }
  return contenido.data
}

export function obtenerCatalogo() {
  return pedir('/api/catalogo.php')
}
export function comprobarDisponibilidad(emotion, themes = []) {
  return pedir('/api/disponibilidad.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ emotion, themes }),
  })
}