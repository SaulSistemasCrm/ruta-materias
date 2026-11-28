// Ruta: frontend/src/servicios/clienteApi.ts
const DIRECCION_API = (import.meta.env.VITE_API_URL ?? 'http://localhost:8000/api').replace(/\/$/, '');
interface OpcionesApi { method?: string; body?: unknown; credenciales?: boolean }
function obtenerToken(): string | null {
  const cookie = document.cookie.split('; ').find((fila) => fila.startsWith('XSRF-TOKEN='));
  return cookie ? decodeURIComponent(cookie.slice('XSRF-TOKEN='.length)) : null;
}
export async function clienteApi<T>(ruta: string, opciones: OpcionesApi = {}): Promise<T> {
  const { method = 'GET', body, credenciales = true } = opciones;
  const formulario = body instanceof FormData;
  const cabeceras: Record<string, string> = { Accept: 'application/json' };
  if (body !== undefined && !formulario) cabeceras['Content-Type'] = 'application/json';
  if (credenciales && !['GET', 'HEAD'].includes(method)) {
    if (!obtenerToken()) {
      await fetch(`${DIRECCION_API.replace(/\/api$/, '')}/sanctum/csrf-cookie`, { credentials: 'include' });
    }
    const token = obtenerToken();
    if (token) cabeceras['X-XSRF-TOKEN'] = token;
  }
  let respuesta: Response;
  try {
    respuesta = await fetch(`${DIRECCION_API}${ruta}`, { method, headers: cabeceras,
      credentials: credenciales ? 'include' : 'same-origin',
      body: body === undefined ? undefined : formulario ? body : JSON.stringify(body) });
  } catch {
    throw new Error('No se pudo conectar con el servidor. Comprueba que el backend esté iniciado.');
  }
  if (!respuesta.ok) {
    const datos = await respuesta.json().catch(() => ({}));
    if (respuesta.status === 401 || respuesta.status === 419) window.dispatchEvent(new Event('sesion-expirada'));
    const errores = datos.errores ?? datos.errors;
    const detalle = errores ? Object.values(errores).flat().join(' ') : null;
    const error = new Error(detalle || datos.mensaje || datos.message || 'No se pudo completar la operación.');
    throw Object.assign(error, { status: respuesta.status, errors: errores, mensaje: error.message });
  }
  return respuesta.status === 204 ? undefined as T : respuesta.json() as Promise<T>;
}
export function mensajeError(error: unknown): string {
  return error instanceof Error ? error.message : 'No se pudo completar la operación. Intenta nuevamente.';
}
