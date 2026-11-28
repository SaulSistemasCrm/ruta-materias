// Ruta: frontend/src/servicios/kardexServicio.ts
import { clienteApi } from './clienteApi';
import type { DocumentoKardex, RegistroKardex, RevisionKardex } from '../tipos/kardex';
export async function cargarKardex(archivo: File): Promise<RevisionKardex> {
  const formulario = new FormData();
  formulario.append('archivo', archivo);
  return clienteApi('/kardex', { method: 'POST', body: formulario });
}
export async function listarDocumentos(): Promise<DocumentoKardex[]> {
  return (await clienteApi<{ datos: DocumentoKardex[] }>('/kardex')).datos;
}
export function obtenerKardex(id: number): Promise<RevisionKardex> {
  return clienteApi(`/kardex/${id}`);
}
export function revisarKardex(id: number, registros: RegistroKardex[]): Promise<RevisionKardex> {
  return clienteApi(`/kardex/${id}/registros`, { method: 'PUT', body: { registros } });
}
export function confirmarKardex(id: number): Promise<{ resultado: { historial_id: number; total_aprobadas: number } }> {
  return clienteApi(`/kardex/${id}/confirmar`, { method: 'POST' });
}
