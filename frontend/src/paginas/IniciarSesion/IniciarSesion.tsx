// Ruta: frontend/src/paginas/IniciarSesion/IniciarSesion.tsx
import { useState, type FormEvent } from 'react';
import './IniciarSesion.css';
import { CampoContrasena } from '../../componentes/CampoContrasena/CampoContrasena';
import { useAutenticacion } from '../../hooks/usarAutenticacion';

interface Props {
  onIrARegistro: () => void;
}

const pasos = [
  { titulo: 'Tu kardex', descripcion: 'Todo lo que ya avanzaste.', trazos: ['M7 3h7l4 4v14H7V3Z', 'M14 3v5h4', 'M10 12h5M10 16h5'] },
  { titulo: 'Tu objetivo', descripcion: 'Lo que quieres construir.', trazos: ['M12 3a9 9 0 1 0 9 9', 'M12 7a5 5 0 1 0 5 5', 'm12 12 9-9M16 3h5v5'] },
  { titulo: 'Tu ruta', descripcion: 'Un siguiente paso más claro.', trazos: ['M6 19h9a4 4 0 0 0 0-8H9a4 4 0 0 1 0-8h9', 'm15 1 3 2-3 2', 'M6 17v4'] },
];

export function IniciarSesion({ onIrARegistro }: Props) {
  const { iniciarSesion } = useAutenticacion();
  const [correo, establecerCorreo] = useState('');
  const [contrasena, establecerContrasena] = useState('');
  const [errores, establecerErrores] = useState<Record<string, string[]>>({});
  const [errorGeneral, establecerErrorGeneral] = useState('');
  const [cargando, establecerCargando] = useState(false);

  async function enviarFormulario(evento: FormEvent) {
    evento.preventDefault();
    if (cargando) return;
    establecerErrores({});
    establecerErrorGeneral('');
    establecerCargando(true);
    try {
      await iniciarSesion({ correo, contrasena });
    } catch (fallo: unknown) {
      const error = fallo as { errors?: Record<string, string[]>; message?: string };
      if (error?.errors) establecerErrores(error.errors);
      else establecerErrorGeneral(error?.message ?? 'Ocurrió un error al iniciar sesión.');
    } finally {
      establecerCargando(false);
    }
  }

  return (
    <div className="iniciar-sesion">
      <header className="iniciar-sesion__navegacion">
        <div className="iniciar-sesion__marca">
          <span className="iniciar-sesion__simbolo" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round">
              <circle cx="6" cy="18" r="2" /><circle cx="18" cy="6" r="2" /><path d="M6 16v-5a5 5 0 0 1 5-5h5m-4 5 4-5-4-4" />
            </svg>
          </span>
          <span>Ruta de Materias</span>
        </div>
        <div className="iniciar-sesion__acceso-registro"><span>¿Primera vez aquí?</span>
          <button type="button" onClick={onIrARegistro} disabled={cargando}>Crear cuenta <span aria-hidden="true">↗</span></button>
        </div>
      </header>

      <main className="iniciar-sesion__contenido">
        <section className="iniciar-sesion__presentacion" aria-labelledby="titulo-presentacion">
          <p className="iniciar-sesion__antetitulo">TU TRAYECTORIA, CON DIRECCIÓN</p>
          <h1 id="titulo-presentacion">Tu siguiente paso.<br /><span>Empieza aquí.</span></h1>
          <p className="iniciar-sesion__introduccion">Conecta lo que ya aprendiste<br className="iniciar-sesion__salto" /> con lo que quieres hacer.</p>

          <div className="iniciar-sesion__vista-ruta">
            <div className="iniciar-sesion__vista-cabecera"><strong>Una ruta que parte de ti.</strong><span>Así funciona</span></div>
            <ol className="iniciar-sesion__pasos">{pasos.map((paso, indice) => (
              <li key={paso.titulo}>
                <div className="iniciar-sesion__paso-icono" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.35" strokeLinecap="round" strokeLinejoin="round">
                    {paso.trazos.map((trazo) => <path key={trazo} d={trazo} />)}
                  </svg>
                </div>
                <span className="iniciar-sesion__paso-numero">0{indice + 1}</span>
                <h2>{paso.titulo}</h2><p>{paso.descripcion}</p>
              </li>
            ))}</ol>
          </div>
          <p className="iniciar-sesion__cierre-presentacion"><span aria-hidden="true">↗</span> Una perspectiva distinta de tu avance académico.</p>
        </section>

        <section className="iniciar-sesion__tarjeta" aria-labelledby="titulo-acceso">
          <div className="iniciar-sesion__encabezado">
            <span className="iniciar-sesion__icono-acceso" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round"><path d="M14 4h5v16h-5M3 12h12m-4-4 4 4-4 4" /></svg>
            </span>
            <h2 id="titulo-acceso">Bienvenido de nuevo.</h2>
            <p>Inicia sesión para continuar tu ruta académica.</p>
          </div>

          <form className="iniciar-sesion__formulario" onSubmit={enviarFormulario} noValidate>
            <div className="iniciar-sesion__campo">
              <label htmlFor="correo">Correo electrónico</label>
              <input id="correo" type="email" value={correo} onChange={(evento) => establecerCorreo(evento.target.value)}
                className={`iniciar-sesion__input${errores.correo ? ' iniciar-sesion__input--error' : ''}`}
                placeholder="tu.correo@ejemplo.com" autoComplete="email" inputMode="email" autoCapitalize="none" spellCheck={false}
                aria-invalid={Boolean(errores.correo)} aria-describedby={errores.correo ? 'error-correo' : undefined} disabled={cargando} required />
              {errores.correo && <span id="error-correo" className="iniciar-sesion__error-campo" role="alert">{errores.correo[0]}</span>}
            </div>
            <div className="iniciar-sesion__campo">
              <label htmlFor="contrasena">Contraseña</label>
              <CampoContrasena id="contrasena" value={contrasena} onChange={(evento) => establecerContrasena(evento.target.value)}
                className={`iniciar-sesion__input${errores.contrasena ? ' iniciar-sesion__input--error' : ''}`}
                placeholder="Escribe tu contraseña" autoComplete="current-password" disabled={cargando} required
                aria-invalid={Boolean(errores.contrasena)} aria-describedby={errores.contrasena ? 'error-contrasena' : undefined} />
              {errores.contrasena && <span id="error-contrasena" className="iniciar-sesion__error-campo" role="alert">{errores.contrasena[0]}</span>}
            </div>
            {errorGeneral && <p className="iniciar-sesion__error-general" role="alert">{errorGeneral}</p>}
            <button type="submit" className="iniciar-sesion__boton" disabled={cargando || !correo || !contrasena} aria-busy={cargando}>
              {cargando ? 'Iniciando sesión…' : 'Iniciar sesión'}
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true"><path d="M4 12h16m-6-6 6 6-6 6" /></svg>
            </button>
          </form>

          <p className="iniciar-sesion__pie">¿Aún no tienes cuenta? <button onClick={onIrARegistro} type="button" disabled={cargando}>Regístrate</button></p>
          <div className="iniciar-sesion__nota"><span aria-hidden="true">○</span> Tu historial. Tus metas. Tu siguiente etapa.</div>
        </section>
      </main>
      <footer className="iniciar-sesion__footer"><span>Ruta de Materias</span><span>Avanza con intención.</span></footer>
    </div>
  );
}
