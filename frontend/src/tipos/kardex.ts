// Ruta: frontend/src/tipos/kardex.ts
import type { MapaCurricular } from './historial';
export interface DocumentoKardex {
  id: number;
  nombre_original: string;
  formato: string;
  estado: 'procesando' | 'extraido' | 'confirmado' | 'error';
  error_mensaje: string | null;
}
export interface RegistroKardex {
  id: number;
  materia_id: number | null;
  clave_detectada: string | null;
  nombre_detectado: string | null;
  calificacion_detectada: string | null;
  calificacion_corregida: string | null;
  estado_detectado: string | null;
  periodo_detectado: string | null;
  creditos_detectados: string | null;
  estado_conciliacion: string;
  estado_importacion: 'aprobada' | 'no_acreditada' | 'pendiente';
  excluida: boolean;
  texto_origen: string | null;
  nrc_detectado?: string | null;
  recursamiento_detectado?: string | null;
}
export interface RevisionKardex {
  documento: DocumentoKardex;
  mapa: MapaCurricular;
  catalogo: { id: number; codigo: string; nombre: string }[];
  registros: RegistroKardex[];
}
