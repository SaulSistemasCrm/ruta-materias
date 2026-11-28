// Ruta: frontend/src/servicios/simulacionesServicio.ts

import { clienteApi } from './clienteApi';
import type { ResultadoSimulacion } from '../tipos/simulacion';

export async function simular(
  historialId: number,
  seleccionadas: string[]
): Promise<ResultadoSimulacion> {
  const respuesta = await clienteApi<{ datos: ResultadoSimulacion }>(
    `/historiales/${historialId}/simulaciones`,
    { method: 'POST', body: { seleccionadas } }
  );
  return respuesta.datos;
}
