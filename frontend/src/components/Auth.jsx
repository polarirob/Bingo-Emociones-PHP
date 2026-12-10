import { useState } from 'react'
import { login, registrar } from '../lib/api.js'

export default function Auth({ onEntrar }) {
  const [registro, setRegistro] = useState(false)
  const [nombre, setNombre] = useState('')
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState(null)

  async function enviar(e) {
    e.preventDefault()
    setError(null)
    try {
      if (registro) await registrar(nombre, email, password)
      const d = await login(email, password)
      onEntrar({ nombre: d.nombre, email: d.email })
    } catch (err) { setError(err.message) }
  }

  return (
    <form onSubmit={enviar}>
      <h2>{registro ? 'Crear cuenta' : 'Entrar'}</h2>
      {registro && <p><label>Nombre <input value={nombre} onChange={(e) => setNombre(e.target.value)} required /></label></p>}
      <p><label>Email <input type="email" value={email} onChange={(e) => setEmail(e.target.value)} required /></label></p>
      <p><label>Contraseña <input type="password" value={password} onChange={(e) => setPassword(e.target.value)} required minLength={8} /></label></p>
      <button type="submit">{registro ? 'Registrarme' : 'Entrar'}</button>{' '}
      <button type="button" onClick={() => setRegistro(!registro)}>{registro ? 'Ya tengo cuenta' : 'Crear cuenta'}</button>
      {error && <p role="alert">❌ {error}</p>}
    </form>
  )
}
