import { useEffect, useState } from 'react'
import Auth from './components/Auth.jsx'
import Lobby from './components/Lobby.jsx'
import Partida from './components/Partida.jsx'
import { logout, sesion } from './lib/api.js'
import './App.css'

export default function App() {
  const [usuario, setUsuario] = useState(null)
  const [cargando, setCargando] = useState(true)
  const [partidaId, setPartidaId] = useState(null)

  useEffect(() => { sesion().then(setUsuario).catch(() => {}).finally(() => setCargando(false)) }, [])

  async function salir() { await logout(); setUsuario(null); setPartidaId(null) }

  if (cargando) return <p>Cargando…</p>
  return (
    <main>
      <h1>🎲 Bingo musical</h1>
      {!usuario ? <Auth onEntrar={setUsuario} /> : (
        <>
          <p>Hola, {usuario.nombre} <button onClick={salir}>Cerrar sesión</button></p>
          {partidaId ? <Partida id={partidaId} onVolver={() => setPartidaId(null)} /> : <Lobby onAbrir={setPartidaId} />}
        </>
      )}
    </main>
  )
}
