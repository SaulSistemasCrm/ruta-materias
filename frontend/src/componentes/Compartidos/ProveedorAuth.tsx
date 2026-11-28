// Ruta: frontend/src/componentes/Compartidos/ProveedorAuth.tsx

import { useState, useEffect, useCallback, type ReactNode } from 'react';
import { ContextoAuth } from '../../hooks/usarAutenticacion';
import {
  obtenerUsuario,
  iniciarSesion as apiIniciarSesion,
  registrar as apiRegistrar,
  cerrarSesion as apiCerrarSesion,
} from '../../servicios/autenticacionServicio';
import type { Usuario } from '../../tipos/usuario';

interface Props {
  children: ReactNode;
}

export function ProveedorAuth({ children }: Props) {
  const [usuario, setUsuario] = useState<Usuario | null>(null);
  const [cargando, setCargando] = useState(true);

  // Recuperar sesión al cargar la app
  useEffect(() => {
    obtenerUsuario()
      .then(setUsuario)
      .catch(() => setUsuario(null))
      .finally(() => setCargando(false));
  }, []);

  useEffect(() => {
    const expirar = () => setUsuario(null);
    window.addEventListener('sesion-expirada', expirar);
    return () => window.removeEventListener('sesion-expirada', expirar);
  }, []);

  const iniciarSesion = useCallback(
    async (datos: { correo: string; contrasena: string }) => {
      const respuesta = await apiIniciarSesion(datos);
      setUsuario(respuesta.usuario);
    },
    []
  );

  const registrar = useCallback(
    async (datos: {
      nombre: string;
      correo: string;
      contrasena: string;
      contrasena_confirmation: string;
    }) => {
      const respuesta = await apiRegistrar(datos);
      setUsuario(respuesta.usuario);
    },
    []
  );

  const cerrarSesion = useCallback(async () => {
    await apiCerrarSesion();
    setUsuario(null);
  }, []);

  return (
    <ContextoAuth.Provider value={{ usuario, cargando, iniciarSesion, registrar, cerrarSesion }}>
      {children}
    </ContextoAuth.Provider>
  );
}
