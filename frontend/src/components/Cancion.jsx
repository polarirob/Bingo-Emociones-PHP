// Una casilla del cartón. Recibe una canción por props y solo se encarga de mostrarla.
export default function Cancion({ cancion }) {
  return (
    <div className="casilla">
      <div className="titulo">{cancion.title}</div>
      <div className="artista">{cancion.artist}</div>
      <div className="meta">
        {cancion.theme_slug} · {cancion.emotion_slug}
      </div>
    </div>
  )
}