// Ruta: frontend/src/tipos/usuario.ts

export interface Usuario {
  id: number;
  nombre: string;
  correo: string;
}

export interface RespuestaRegistro {
  mensaje: string;
  usuario: Usuario;
}

export interface RespuestaInicioSesion {
  mensaje: string;
  usuario: Usuario;
}
