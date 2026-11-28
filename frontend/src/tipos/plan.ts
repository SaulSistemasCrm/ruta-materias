// Ruta: frontend/src/tipos/plan.ts
export interface ObjetivoProfesional {
  id: number;
  clave: string;
  nombre: string;
  descripcion: string;
}
export interface MateriaPlan {
  id: number;
  codigo: string;
  nombre: string;
  prerrequisitos: string[];
  relacion: 'objetivo' | 'prerrequisito';
  explicacion: string;
}
export interface PlanAcademicoDatos {
  id: number;
  historial_id: number;
  parcial?: boolean;
  pendientes_historial?: { codigo: string; nombre: string }[];
  objetivo: ObjetivoProfesional;
  limite: number;
  etapas: { numero: number; materias: MateriaPlan[] }[];
  total_materias: number;
  aprobadas: string[];
  objetivas_aprobadas: string[];
  condiciones: string;
}
