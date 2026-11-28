// Ruta: frontend/src/componentes/ResumenAvance/ResumenAvance.tsx

import './ResumenAvance.css';
import type { MateriaConEstado } from '../../tipos/materia';

interface PropsResumenAvance {
  materias: MateriaConEstado[];
}

export function ResumenAvance({ materias }: PropsResumenAvance) {
  const total = materias.length;
  const aprobadas = materias.filter((m) => m.estado === 'aprobada').length;
  const habilitadas = materias.filter((m) => m.estado === 'habilitada').length;
  const bloqueadas = materias.filter((m) => m.estado === 'bloqueada').length;
  const porcentaje = total > 0 ? Math.round((aprobadas / total) * 100) : 0;

  return (
    <section className="resumen-avance" aria-label="Resumen de avance">
      <h2 className="resumen-avance__titulo">Avance académico</h2>

      <div className="resumen-avance__metricas">
        <div className="resumen-avance__metrica">
          <span className="resumen-avance__numero resumen-avance__numero--aprobadas">
            {aprobadas}
          </span>
          <span className="resumen-avance__label">Aprobadas</span>
        </div>

        <div className="resumen-avance__metrica">
          <span className="resumen-avance__numero resumen-avance__numero--habilitadas">
            {habilitadas}
          </span>
          <span className="resumen-avance__label">Habilitadas</span>
        </div>

        <div className="resumen-avance__metrica">
          <span className="resumen-avance__numero resumen-avance__numero--bloqueadas">
            {bloqueadas}
          </span>
          <span className="resumen-avance__label">Bloqueadas</span>
        </div>

        <div className="resumen-avance__metrica">
          <span className="resumen-avance__numero" style={{ color: 'var(--color-ink)' }}>
            {total}
          </span>
          <span className="resumen-avance__label">Total</span>
        </div>
      </div>

      <div className="resumen-avance__barra-contenedor">
        <span className="resumen-avance__barra-etiqueta">{porcentaje}% completado</span>
        <div
          className="resumen-avance__barra"
          role="progressbar"
          aria-valuenow={porcentaje}
          aria-valuemin={0}
          aria-valuemax={100}
          aria-label={`${porcentaje}% de materias aprobadas`}
        >
          <div
            className="resumen-avance__barra-progreso"
            style={{ width: `${porcentaje}%` }}
          />
        </div>
      </div>
    </section>
  );
}
