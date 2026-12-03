import { useEffect, useState } from 'react'
import Cancion from './Cancion.jsx'
import { obtenerCatalogo } from '../lib/api.js'

export default function Carton() {
  const [canciones, setCanciones] = useState([])
  const [cargando, setCargando] = useState(true)
  const [error, setError] = useState(null)

  useEffect(() => {
    let activo = true

    obtenerCatalogo()
      .then((datos) => {
        if (activo) setCanciones(datos)
      })
      .catch((e) => {
        if (activo) setError(e.message)
      })
      .finally(() => {
        if (activo) setCargando(false)
      })

    return () => {
      activo = false
    }
  }, [])

  if (cargando) return <p>Cargando canciones…</p>
  if (error) return <p role="alert">Error: {error}</p>

  return (
    <div className="carton">
      {canciones.map((cancion) => (
        <Cancion key={cancion.id} cancion={cancion} />
      ))}
    </div>
  )
}