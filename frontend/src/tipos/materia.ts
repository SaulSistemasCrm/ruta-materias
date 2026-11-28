// Ruta: frontend/src/tipos/materia.ts

export type EstadoMateria = 'aprobada' | 'habilitada' | 'bloqueada' | 'por_verificar';

export interface Materia {
  id: number;
  codigo: string;
  nombre: string;
  semestre: number;
  prerrequisitos: string[];
}

export interface MateriaConEstado extends Materia {
  estado: EstadoMateria;
  requisitosPendientes: string[];
}
