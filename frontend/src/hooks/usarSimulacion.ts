// Ruta: frontend/src/hooks/usarSimulacion.ts

import { useState } from 'react';
import { simular } from '../servicios/simulacionesServicio';
import type { ResultadoSimulacion } from '../tipos/simulacion';

export function useSimulacion(historialId: number) {
  const [seleccionadas, setSeleccionadas] = useState<string[]>([]);
  const [resultado, setResultado] = useState<ResultadoSimulacion | null>(null);
  const [ejecutando, setEjecutando] = useState(false);
  const [error, setError] = useState<string | null>(null);

  function toggleSeleccion(codigo: string) {
    setSeleccionadas((prev) =>
      prev.includes(codigo) ? prev.filter((c) => c !== codigo) : [...prev, codigo]
    );
    // Limpiar resultado anterior al cambiar selección
    setResultado(null);
    setError(null);
  }

  async function ejecutarSimulacion() {
    if (seleccionadas.length === 0) return;
    setEjecutando(true);
    setError(null);
    try {
      const res = await simular(historialId, seleccionadas);
      setResultado(res);
    } catch (err: unknown) {
      const e = err as { errores?: Record<string, string[]> };
      const mensaje = e?.errores
        ? Object.values(e.errores).flat().join(' ')
        : 'Error al ejecutar la simulación.';
      setError(mensaje);
    } finally {
      setEjecutando(false);
    }
  }

  function limpiarSimulacion() {
    setSeleccionadas([]);
    setResultado(null);
    setError(null);
  }

  return {
    seleccionadas,
    resultado,
    ejecutando,
    error,
    toggleSeleccion,
    ejecutarSimulacion,
    limpiarSimulacion,
  };
}
