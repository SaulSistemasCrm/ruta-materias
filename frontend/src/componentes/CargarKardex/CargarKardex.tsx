// Ruta: frontend/src/componentes/CargarKardex/CargarKardex.tsx
import { useRef, useState } from 'react';
import './CargarKardex.css';
interface Propiedades { ocupado: boolean; alCargar: (archivo: File) => Promise<void>; alCapturar: () => void }
export function CargarKardex({ ocupado, alCargar, alCapturar }: Propiedades) {
  const entrada = useRef<HTMLInputElement>(null);
  const [archivo, establecerArchivo] = useState<File | null>(null);
  const [error, establecerError] = useState('');
  function seleccionar(nuevo?: File) {
    if (!nuevo) return;
    if (!nuevo.name.toLowerCase().endsWith('.pdf') || nuevo.size > 5 * 1024 * 1024) {
      establecerError('Selecciona un PDF de hasta 5 MB.');
      establecerArchivo(null);
      return;
    }
    establecerArchivo(nuevo);
    establecerError('');
  }
  return <section className="cargar-kardex superficie" aria-labelledby="titulo-carga">
    <p className="etiqueta-seccion">01 / Tu punto de partida</p>
    <h2 id="titulo-carga">Tu avance empieza aquí.</h2>
    <p className="texto-secundario">Carga tu kardex y revisa las materias detectadas antes de incorporarlas a tu historial.</p>
    <div className="cargar-kardex__zona" onDragOver={(evento) => evento.preventDefault()} onDrop={(evento) => {
      evento.preventDefault(); if (!ocupado) seleccionar(evento.dataTransfer.files[0]);
    }}>
      <span className="cargar-kardex__icono" aria-hidden="true">↑</span>
      <strong>{archivo?.name ?? 'Arrastra tu kardex en PDF'}</strong>
      <span className="texto-secundario">Texto seleccionable · Hasta 5 MB</span>
      <input ref={entrada} type="file" accept=".pdf,application/pdf" aria-label="Seleccionar kardex PDF" disabled={ocupado}
        onChange={(evento) => seleccionar(evento.target.files?.[0])} />
      <button className="boton-secundario" disabled={ocupado} onClick={() => entrada.current?.click()}>Seleccionar archivo</button>
    </div>
    {error && <p className="aviso-error" role="alert">{error}</p>}
    <div className="acciones-fila"><button className="boton-principal" disabled={!archivo || ocupado}
      onClick={() => archivo && void alCargar(archivo)}>{ocupado ? 'Leyendo documento…' : 'Leer kardex'}</button>
      <button className="enlace-boton" disabled={ocupado} onClick={alCapturar}>Capturar historial manualmente</button></div>
    <p className="nota">Admite kardex simple BUAP de Ciencias de la Computación y KARDEX-DEMO-01. Los documentos escaneados aún no están soportados.</p>
    <a className="descarga-demo" href="/kardex_demostracion.pdf" download>Descargar kardex ficticio para probar ↗</a>
  </section>;
}
