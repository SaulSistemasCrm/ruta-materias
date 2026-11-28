// Ruta: frontend/src/componentes/Materias/Materias.tsx

import './Materias.css';
import { TarjetaMateria } from '../TarjetaMateria/TarjetaMateria';
import type { MateriaConEstado } from '../../tipos/materia';

interface PropsMaterias {
  materias: MateriaConEstado[];
  cargando: boolean;
  error: string | null;
  seleccionadasParaSimular: string[];
  modoSimulacion: boolean;
  guardando: boolean;
  onToggleAprobar: (codigo: string) => void;
  onToggleSimular: (codigo: string) => void;
}

export function Materias({
  materias,
  cargando,
  error,
  seleccionadasParaSimular,
  modoSimulacion,
  guardando,
  onToggleAprobar,
  onToggleSimular,
}: PropsMaterias) {
  if (cargando) {
    return <div className="materias__cargando">Cargando materias…</div>;
  }

  if (error) {
    return <div className="materias__error">{error}</div>;
  }

  if (materias.length === 0) {
    return <div className="materias__vacio">No hay materias disponibles.</div>;
  }

  // Agrupar por semestre
  const porSemestre = materias.reduce<Record<number, MateriaConEstado[]>>((acc, m) => {
    if (!acc[m.semestre]) acc[m.semestre] = [];
    acc[m.semestre].push(m);
    return acc;
  }, {});

  const semestres = Object.keys(porSemestre)
    .map(Number)
    .sort((a, b) => a - b);

  return (
    <section className="materias">
      {semestres.map((sem) => (
        <div key={sem} className="materias__semestre-bloque">
          <h2 className="materias__semestre-titulo">{sem > 0 ? `Semestre ${sem}` : 'Materias registradas en el kardex'}</h2>
          <div className="materias__grid">
            {porSemestre[sem].map((materia) => (
              <TarjetaMateria
                key={materia.codigo}
                materia={materia}
                seleccionadaParaSimular={seleccionadasParaSimular.includes(materia.codigo)}
                modoSimulacion={modoSimulacion}
                guardando={guardando}
                onToggleAprobar={onToggleAprobar}
                onToggleSimular={onToggleSimular}
              />
            ))}
          </div>
        </div>
      ))}
    </section>
  );
}
