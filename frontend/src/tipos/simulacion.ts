// Ruta: frontend/src/tipos/simulacion.ts

import type { MateriaConEstado } from './materia';

export interface ResultadoSimulacion {
  seleccionadas: string[];
  nuevasHabilitadas: MateriaConEstado[];
  totalNuevas: number;
  explicaciones: ExplicacionSimulacion[];
  estadosDespues: MateriaConEstado[];
}

export interface ExplicacionSimulacion {
  codigo: string;
  nombre: string;
  mensaje: string;
}
