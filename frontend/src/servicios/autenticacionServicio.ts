// Ruta: frontend/src/servicios/autenticacionServicio.ts

import { clienteApi } from './clienteApi';
import type { Usuario, RespuestaRegistro, RespuestaInicioSesion } from '../tipos/usuario';

const API_URL = import.meta.env.VITE_API_URL ?? 'http://localhost:8000/api';
const BASE_URL = API_URL.replace('/api', '');

/**
 * Obtiene la cookie CSRF de Sanctum.
 * Debe llamarse antes de cualquier petición POST/PUT/DELETE.
 */
async function obtenerCsrf(): Promise<void> {
  await fetch(`${BASE_URL}/sanctum/csrf-cookie`, {
    method: 'GET',
    credentials: 'include',
  });
}

export async function registrar(datos: {
  nombre: string;
  correo: string;
  contrasena: string;
  contrasena_confirmation: string;
}): Promise<RespuestaRegistro> {
  await obtenerCsrf();
  return clienteApi<RespuestaRegistro>('/registro', {
    method: 'POST',
    body: datos,
    credenciales: true,
  });
}

export async function iniciarSesion(datos: {
  correo: string;
  contrasena: string;
}): Promise<RespuestaInicioSesion> {
  await obtenerCsrf();
  return clienteApi<RespuestaInicioSesion>('/iniciar-sesion', {
    method: 'POST',
    body: datos,
    credenciales: true,
  });
}

export async function obtenerUsuario(): Promise<Usuario> {
  const respuesta = await clienteApi<{ usuario: Usuario }>('/usuario', {
    credenciales: true,
  });
  return respuesta.usuario;
}

export async function cerrarSesion(): Promise<void> {
  await obtenerCsrf();
  await clienteApi<{ mensaje: string }>('/cerrar-sesion', {
    method: 'POST',
    credenciales: true,
  });
}
