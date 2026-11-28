// Ruta: frontend/src/componentes/ObjetivoProfesional/ObjetivoProfesional.tsx
import type { ObjetivoProfesional as Objetivo } from '../../tipos/plan';
import './ObjetivoProfesional.css';
interface Propiedades { objetivos: Objetivo[]; seleccionado: number; limite: number; ocupado: boolean;
  alElegir: (id: number) => void; alCambiarLimite: (limite: number) => void; alGenerar: () => Promise<void> }
export function ObjetivoProfesional({ objetivos, seleccionado, limite, ocupado, alElegir, alCambiarLimite, alGenerar }: Propiedades) {
  return <section className="objetivo-profesional" aria-labelledby="titulo-objetivo">
    <p className="etiqueta-seccion">03 / Elige tu dirección</p><h2 id="titulo-objetivo">¿Hacia dónde quieres ir?</h2>
    <p className="texto-secundario">Conectamos tus materias pendientes con lo que quieres construir.</p>
    <fieldset className="objetivo-profesional__opciones"><legend className="solo-lectores">Objetivo profesional</legend>
      {objetivos.map((objetivo, indice) => <label key={objetivo.id} className={`objetivo-profesional__opcion ${seleccionado === objetivo.id ? 'objetivo-profesional__opcion--activa' : ''}`}>
        <input type="radio" name="objetivo" value={objetivo.id} checked={seleccionado === objetivo.id} disabled={ocupado} onChange={() => alElegir(objetivo.id)} />
        <span className="objetivo-profesional__numero">0{indice + 1}</span><strong>{objetivo.nombre}</strong><span>{objetivo.descripcion}</span>
        <span className="objetivo-profesional__eleccion">{seleccionado === objetivo.id ? 'Seleccionado ✓' : 'Elegir dirección →'}</span>
      </label>)}
    </fieldset>
    <div className="acciones-fila"><label className="limite-etapa">Materias por etapa <select value={limite} disabled={ocupado} onChange={(evento) => alCambiarLimite(Number(evento.target.value))}>
      {[1, 2, 3, 4, 5, 6].map((numero) => <option value={numero} key={numero}>{numero}</option>)}</select></label>
      <button className="boton-principal" disabled={!seleccionado || ocupado} onClick={() => void alGenerar()}>{ocupado ? 'Construyendo ruta…' : 'Construir mi ruta'}</button></div>
    <p className="nota">Relaciones académicas de ejemplo. Puedes cambiar de objetivo conservando tu historial.</p>
  </section>;
}
