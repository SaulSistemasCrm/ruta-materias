// Ruta: frontend/src/hooks/usarAutenticacion.ts

import { createContext, useContext } from 'react';
import type { Usuario } from '../tipos/usuario';

export interface ContextoAutenticacion {
  usuario: Usuario | null;
  cargando: boolean;
  iniciarSesion: (datos: { correo: string; contrasena: string }) => Promise<void>;
  registrar: (datos: {
    nombre: string;
    correo: string;
    contrasena: string;
    contrasena_confirmation: string;
  }) => Promise<void>;
  cerrarSesion: () => Promise<void>;
}

export const ContextoAuth = createContext<ContextoAutenticacion | null>(null);

export function useAutenticacion(): ContextoAutenticacion {
  const contexto = useContext(ContextoAuth);
  if (!contexto) {
    throw new Error('useAutenticacion debe usarse dentro de ProveedorAuth');
  }
  return contexto;
}
