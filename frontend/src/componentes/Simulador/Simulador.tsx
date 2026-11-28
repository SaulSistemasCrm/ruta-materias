// Ruta: frontend/src/componentes/Simulador/Simulador.tsx

import './Simulador.css';
import type { ResultadoSimulacion } from '../../tipos/simulacion';

interface PropsSimulador {
  seleccionadas: string[];
  resultado: ResultadoSimulacion | null;
  ejecutando: boolean;
  error: string | null;
  onEjecutar: () => void;
  onLimpiar: () => void;
}

export function Simulador({
  seleccionadas,
  resultado,
  ejecutando,
  error,
  onEjecutar,
  onLimpiar,
}: PropsSimulador) {
  return (
    <aside className="simulador" aria-label="Panel de simulación">
      <h2 className="simulador__titulo">Simulador</h2>
      <p className="simulador__descripcion">
        Selecciona materias habilitadas en el mapa para simular su aprobación y ver cuántas
        materias nuevas se habilitarían.
      </p>

      <div className="simulador__acciones">
        <button
          className="simulador__boton-ejecutar"
          onClick={onEjecutar}
          disabled={seleccionadas.length === 0 || ejecutando}
          aria-busy={ejecutando}
        >
          {ejecutando ? 'Calculando…' : 'Simular aprobación'}
        </button>

        <button
          className="simulador__boton-limpiar"
          onClick={onLimpiar}
          disabled={seleccionadas.length === 0 && resultado === null}
        >
          Limpiar simulación
        </button>

        {seleccionadas.length > 0 && (
          <span className="simulador__conteo">
            {seleccionadas.length} materia{seleccionadas.length !== 1 ? 's' : ''} seleccionada
            {seleccionadas.length !== 1 ? 's' : ''}: {seleccionadas.join(', ')}
          </span>
        )}
      </div>

      {error && <p className="simulador__error" role="alert">{error}</p>}

      {resultado && (
        <div className="simulador__resultado">
          <h3 className="simulador__resultado-titulo">Resultado de la simulación</h3>

          <div className="simulador__resultado-total" aria-live="polite">
            {resultado.totalNuevas}
            <span>materia{resultado.totalNuevas !== 1 ? 's' : ''} nueva{resultado.totalNuevas !== 1 ? 's' : ''} habilitada{resultado.totalNuevas !== 1 ? 's' : ''}</span>
          </div>

          {resultado.nuevasHabilitadas.length > 0 ? (
            <ul className="simulador__nuevas-lista" aria-label="Materias nuevas habilitadas">
              {resultado.explicaciones.map((exp) => (
                <li key={exp.codigo} className="simulador__nueva-item">
                  <strong>{exp.codigo} — {exp.nombre}:</strong> {exp.mensaje}
                </li>
              ))}
            </ul>
          ) : (
            <p className="simulador__vacio">
              Ninguna materia nueva se habilitaría con esta selección.
            </p>
          )}
        </div>
      )}
    </aside>
  );
}
