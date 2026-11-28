// Ruta: frontend/src/servicios/materiasServicio.ts

import { clienteApi } from './clienteApi';
import type { Materia } from '../tipos/materia';

export async function obtenerMaterias(): Promise<Materia[]> {
  const respuesta = await clienteApi<{ datos: Materia[] }>('/materias');
  return respuesta.datos;
}
