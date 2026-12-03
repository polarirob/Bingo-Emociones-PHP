import { useState } from 'react'
import { comprobarDisponibilidad } from '../lib/api.js'

const EMOCIONES = [
  'alegria', 'calma', 'energia', 'nostalgia', 'tristeza', 'romance',
  'motivacion', 'misterio', 'melancolia', 'esperanza', 'rabia', 'diversion',
]

export default function SelectorEmocion() {
  const [emocion, setEmocion] = useState('')
  const [enviando, setEnviando] = useState(false)
  const [resultado, setResultado] = useState(null)
  const [error, setError] = useState(null)

  async function enviar(evento) {
    evento.preventDefault()
    setEnviando(true)
    setResultado(null)
    setError(null)
    try {
      // Si no hay emoción elegida se envía undefined: la clave no viaja en el JSON.
      const datos = await comprobarDisponibilidad(emocion || undefined, [])
      setResultado(datos)
    } catch (e) {
      setError(e.message)
    } finally {
      setEnviando(false)
    }
  }

  return (
    <form onSubmit={enviar}>
      <label htmlFor="emocion">Emoción: </label>
      <select id="emocion" value={emocion} onChange={(e) => setEmocion(e.target.value)}>
        <option value="">— Elige una —</option>
        {EMOCIONES.map((nombre) => (
          <option key={nombre} value={nombre}>{nombre}</option>
        ))}
        <option value="hambre">hambre (solo para probar el error)</option>
      </select>
      <button type="submit" disabled={enviando}>
        {enviando ? 'Enviando…' : 'Comprobar'}
      </button>

      {resultado && <p>✅ PHP aceptó la emoción: <b>{resultado.emotion}</b></p>}
      {error && <p role="alert">❌ {error}</p>}
    </form>
  )
}