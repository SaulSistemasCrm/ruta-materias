// Ruta: frontend/src/servicios/historialesServicio.ts

import { clienteApi } from './clienteApi';
import type { Historial } from '../tipos/historial';

export async function obtenerHistorial(id: number): Promise<Historial> {
  const respuesta = await clienteApi<{ datos: Historial }>(`/historiales/${id}`);
  return respuesta.datos;
}

export async function guardarHistorial(id: number, aprobadas: string[]): Promise<Historial> {
  const respuesta = await clienteApi<{ datos: Historial }>(`/historiales/${id}`, {
    method: 'PUT',
    body: { aprobadas },
  });
  return respuesta.datos;
}
