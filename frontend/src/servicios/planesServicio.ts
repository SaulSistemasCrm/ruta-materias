// Ruta: frontend/src/servicios/planesServicio.ts
import { clienteApi } from './clienteApi';
import type { Historial } from '../tipos/historial';
import type { ObjetivoProfesional, PlanAcademicoDatos } from '../tipos/plan';
export async function obtenerHistorialActual(): Promise<Historial> {
  return (await clienteApi<{ datos: Historial }>('/historial')).datos;
}
export async function obtenerObjetivos(): Promise<ObjetivoProfesional[]> {
  return (await clienteApi<{ datos: ObjetivoProfesional[] }>('/objetivos-profesionales')).datos;
}
export async function generarPlan(historialId: number, objetivoId: number, limite: number): Promise<PlanAcademicoDatos> {
  return (await clienteApi<{ datos: PlanAcademicoDatos }>('/planes', { method: 'POST', body: {
    historial_id: historialId, objetivo_id: objetivoId, limite,
  } })).datos;
}
export async function obtenerUltimoPlan(historialId: number): Promise<PlanAcademicoDatos | null> {
  return (await clienteApi<{ datos: PlanAcademicoDatos | null }>(`/planes?historial_id=${historialId}`)).datos;
}
