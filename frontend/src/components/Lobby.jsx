import { useEffect, useState } from 'react'
import { crearPartida, listarPartidas } from '../lib/api.js'

const EMOCIONES = ['alegria','calma','energia','nostalgia','tristeza','romance','motivacion','misterio','melancolia','esperanza','rabia','diversion']

export default function Lobby({ onAbrir }) {
  const [modo, setModo] = useState('simple')
  const [e1, setE1] = useState('calma')
  const [e2, setE2] = useState('energia')
  const [temas, setTemas] = useState('')
  const [partidas, setPartidas] = useState([])
  const [error, setError] = useState(null)

  useEffect(() => { listarPartidas().then(setPartidas).catch((e) => setError(e.message)) }, [])

  async function crear(ev) {
    ev.preventDefault()
    setError(null)
    try {
      const lista = temas.split(',').map((t) => t.trim()).filter(Boolean)
      const p = await crearPartida(modo, modo === 'mix' ? [e1, e2] : [e1], lista)
      onAbrir(p.id)
    } catch (e) { setError(e.message) }
  }

  const opciones = EMOCIONES.map((n) => <option key={n} value={n}>{n}</option>)
  return (
    <>
      <form onSubmit={crear}>
        <h2>Nueva partida</h2>
        <p><label>Modo <select value={modo} onChange={(e) => setModo(e.target.value)}>
          <option value="simple">Simple (1 emoción)</option>
          <option value="mix">Mix (2 emociones)</option></select></label></p>
        <p><label>Emoción {modo === 'mix' ? '1 (5 casillas)' : ''} <select value={e1} onChange={(e) => setE1(e.target.value)}>{opciones}</select></label></p>
        {modo === 'mix' && <p><label>Emoción 2 (4 casillas) <select value={e2} onChange={(e) => setE2(e.target.value)}>{opciones}</select></label></p>}
        <p><label>Temas (opcional, separados por comas) <input value={temas} onChange={(e) => setTemas(e.target.value)} placeholder="pop, folk" /></label></p>
        <button type="submit">Crear partida</button>
        {error && <p role="alert">❌ {error}</p>}
      </form>
      <h2>Mis partidas</h2>
      {partidas.length === 0 && <p>Aún no tienes partidas.</p>}
      <ul>
        {partidas.map((p) => (
          <li key={p.id}>
            <button onClick={() => onAbrir(p.id)}>#{p.id}</button> {p.modo} · {p.emocion_1}{p.emocion_2 ? ' + ' + p.emocion_2 : ''} · {p.estado === 'finished' ? 'terminada' : 'en juego'} · ronda {p.ronda}
          </li>
        ))}
      </ul>
    </>
  )
}
