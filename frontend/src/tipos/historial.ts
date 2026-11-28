// Ruta: frontend/src/tipos/historial.ts

import type { MateriaConEstado } from './materia';

export interface MapaCurricular {
  id: number;
  nombre: string;
  institucion: string;
  version: string;
  es_demostracion: boolean;
  prerrequisitos_verificados: boolean;
  escala_maxima: number;
  minima_aprobatoria: number;
}

export interface Historial {
  mapa: MapaCurricular;
  creditos_aprobados: number;
  id: number;
  nombre: string;
  descripcion: string | null;
  aprobadas: string[];
  estados: MateriaConEstado[];
  creado_en: string;
  actualizado_en: string;
}
