import { useCallback, useEffect, useState } from 'react'
import { avanzar, leerPartida, marcar } from '../lib/api.js'

export default function Partida({ id, onVolver }) {
  const [p, setP] = useState(null)
  const [error, setError] = useState(null)
  const [ocupado, setOcupado] = useState(false)

  const cargar = useCallback(() => leerPartida(id).then(setP).catch((e) => setError(e.message)), [id])
  useEffect(() => { cargar() }, [cargar])

  async function accion(fn) {
    setOcupado(true)
    setError(null)
    try { setP(await fn()) }
    catch (e) { setError(e.message); if (e.status === 409) await cargar() } // 409: volver a pedir el estado real
    finally { setOcupado(false) }
  }

  if (!p) return error ? <p role="alert">❌ {error}</p> : <p>Cargando…</p>
  const fin = p.estado === 'finished'
  const ultima = p.canciones_salidas.at(-1)

  return (
    <section>
      <button onClick={onVolver}>← Mis partidas</button>
      <h2>Partida #{p.id} · {p.modo} · {p.emociones.join(' + ')}</h2>
      <p>Ronda {p.ronda}/{p.total_sorteo} · {p.linea ? '✅ Línea conseguida' : 'Sin línea'} · {fin ? '🎉 ¡BINGO! Partida terminada' : 'En juego'}</p>
      <button disabled={ocupado || fin || p.ronda >= p.total_sorteo} onClick={() => accion(() => avanzar(p.id, p.version))}>
        Sortear siguiente canción
      </button>
      {ultima && <p>🔔 Última: <b>{ultima.title}</b> — {ultima.artist}</p>}
      {error && <p role="alert">❌ {error}</p>}
      <div className="carton">
        {p.carton.map((c) => (
          <button key={c.posicion} className={'casilla' + (c.marcada ? ' marcada' : '')}
            disabled={ocupado || fin || c.marcada || !c.salida}
            onClick={() => accion(() => marcar(p.id, p.version, c.posicion))}>
            <div className="titulo">{c.title}</div>
            <div className="artista">{c.artist}</div>
            <div className="meta">{c.theme_slug} · {c.emotion_slug}</div>
            <div>{c.marcada ? '✔ marcada' : c.salida ? '🔔 ha salido: márcala' : '⏳ aún no ha salido'}</div>
          </button>
        ))}
      </div>
    </section>
  )
}
