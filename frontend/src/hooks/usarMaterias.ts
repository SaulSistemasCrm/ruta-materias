// Ruta: frontend/src/hooks/usarMaterias.ts

import { useEffect, useState } from 'react';
import { obtenerMaterias } from '../servicios/materiasServicio';
import type { Materia, MateriaConEstado, EstadoMateria } from '../tipos/materia';

function calcularEstados(materias: Materia[], aprobadas: string[]): MateriaConEstado[] {
  const aprobadosSet = new Set(aprobadas);

  return materias.map((materia) => {
    if (aprobadosSet.has(materia.codigo)) {
      return { ...materia, estado: 'aprobada' as EstadoMateria, requisitosPendientes: [] };
    }

    const pendientes = materia.prerrequisitos.filter((r) => !aprobadosSet.has(r));
    if (pendientes.length === 0) {
      return { ...materia, estado: 'habilitada' as EstadoMateria, requisitosPendientes: [] };
    }

    return { ...materia, estado: 'bloqueada' as EstadoMateria, requisitosPendientes: pendientes };
  });
}

export function useMaterias() {
  const [materias, setMaterias] = useState<Materia[]>([]);
  const [cargando, setCargando] = useState(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    obtenerMaterias()
      .then(setMaterias)
      .catch(() => setError('No se pudieron cargar las materias.'))
      .finally(() => setCargando(false));
  }, []);

  return { materias, cargando, error, calcularEstados };
}
