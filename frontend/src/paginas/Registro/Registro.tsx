// Ruta: frontend/src/paginas/Registro/Registro.tsx
import { useState, type FormEvent } from 'react';
import '../IniciarSesion/IniciarSesion.css';
import './Registro.css';
import { CampoContrasena } from '../../componentes/CampoContrasena/CampoContrasena';
import { useAutenticacion } from '../../hooks/usarAutenticacion';

interface Props {
  onIrAIniciarSesion: () => void;
}

const beneficios = [
  { titulo: 'Tu avance, en un solo lugar.', descripcion: 'Carga tu kardex y revisa lo que ya acreditaste.', trazos: ['M7 3h7l4 4v14H7V3Z', 'M14 3v5h4', 'M10 12h5M10 16h5'] },
  { titulo: 'Tus metas, como punto de referencia.', descripcion: 'Explora el área profesional que te interesa.', trazos: ['M12 3a9 9 0 1 0 9 9', 'M12 7a5 5 0 1 0 5 5', 'm12 12 9-9M16 3h5v5'] },
  { titulo: 'Tus opciones, con más contexto.', descripcion: 'Entiende cómo se conectan tus siguientes pasos.', trazos: ['M6 19h9a4 4 0 0 0 0-8H9a4 4 0 0 1 0-8h9', 'm15 1 3 2-3 2', 'M6 17v4'] },
];

export function Registro({ onIrAIniciarSesion }: Props) {
  const { registrar } = useAutenticacion();
  const [nombre, establecerNombre] = useState('');
  const [correo, establecerCorreo] = useState('');
  const [contrasena, establecerContrasena] = useState('');
  const [confirmacion, establecerConfirmacion] = useState('');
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
      await registrar({ nombre, correo, contrasena, contrasena_confirmation: confirmacion });
    } catch (fallo: unknown) {
      const error = fallo as { errors?: Record<string, string[]>; message?: string };
      if (error?.errors) establecerErrores(error.errors);
      else establecerErrorGeneral(error?.message ?? 'Ocurrió un error al crear la cuenta.');
    } finally {
      establecerCargando(false);
    }
  }

  return (
    <div className="iniciar-sesion registro">
      <header className="iniciar-sesion__navegacion">
        <div className="iniciar-sesion__marca">
          <span className="iniciar-sesion__simbolo" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round">
              <circle cx="6" cy="18" r="2" /><circle cx="18" cy="6" r="2" /><path d="M6 16v-5a5 5 0 0 1 5-5h5m-4 5 4-5-4-4" />
            </svg>
          </span><span>Ruta de Materias</span>
        </div>
        <div className="iniciar-sesion__acceso-registro"><span>¿Ya tienes cuenta?</span>
          <button type="button" onClick={onIrAIniciarSesion} disabled={cargando}>Iniciar sesión <span aria-hidden="true">↗</span></button>
        </div>
      </header>

      <main className="iniciar-sesion__contenido registro__contenido">
        <section className="iniciar-sesion__presentacion" aria-labelledby="titulo-presentacion-registro">
          <p className="iniciar-sesion__antetitulo">EMPIEZA CON LO QUE YA LOGRASTE</p>
          <h1 id="titulo-presentacion-registro">Tu próxima etapa.<br /><span>Empieza contigo.</span></h1>
          <p className="iniciar-sesion__introduccion">Dale un lugar a lo que ya aprendiste.<br className="iniciar-sesion__salto" /> Y una dirección a lo que viene.</p>
          <div className="iniciar-sesion__vista-ruta registro__vista">
            <div className="iniciar-sesion__vista-cabecera"><strong>Un espacio para tu trayectoria.</strong><span>Hecho para avanzar</span></div>
            <ul className="registro__beneficios">{beneficios.map((beneficio, indice) => <li key={beneficio.titulo}>
              <span className="registro__beneficio-icono" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.35" strokeLinecap="round" strokeLinejoin="round">
                {beneficio.trazos.map((trazo) => <path key={trazo} d={trazo} />)}
              </svg></span>
              <div><h2>{beneficio.titulo}</h2><p>{beneficio.descripcion}</p></div>
              <span className="registro__beneficio-numero" aria-hidden="true">0{indice + 1}</span>
            </li>)}</ul>
          </div>
          <p className="iniciar-sesion__cierre-presentacion"><span aria-hidden="true">↗</span> Lo que ya sabes también cuenta para lo que viene.</p>
        </section>

        <section className="iniciar-sesion__tarjeta registro__tarjeta" aria-labelledby="titulo-registro">
          <div className="iniciar-sesion__encabezado">
            <p className="registro__antetitulo">TU CUENTA, TU PUNTO DE PARTIDA</p>
            <h2 id="titulo-registro">Crea tu cuenta</h2>
            <p>Empieza a conectar tu avance académico con tus metas.</p>
          </div>

          <form className="iniciar-sesion__formulario registro__formulario" onSubmit={enviarFormulario} noValidate>
            <div className="iniciar-sesion__campo">
              <label htmlFor="nombre">Nombre</label>
              <input id="nombre" type="text" value={nombre} onChange={(evento) => establecerNombre(evento.target.value)}
                className={`iniciar-sesion__input${errores.nombre ? ' iniciar-sesion__input--error' : ''}`}
                placeholder="Tu nombre" autoComplete="name" disabled={cargando} required
                aria-invalid={Boolean(errores.nombre)} aria-describedby={errores.nombre ? 'error-nombre-reg' : undefined} />
              {errores.nombre && <span id="error-nombre-reg" className="iniciar-sesion__error-campo" role="alert">{errores.nombre[0]}</span>}
            </div>
            <div className="iniciar-sesion__campo">
              <label htmlFor="correo-reg">Correo electrónico</label>
              <input id="correo-reg" type="email" value={correo} onChange={(evento) => establecerCorreo(evento.target.value)}
                className={`iniciar-sesion__input${errores.correo ? ' iniciar-sesion__input--error' : ''}`}
                placeholder="tu.correo@ejemplo.com" autoComplete="email" inputMode="email" autoCapitalize="none" spellCheck={false}
                disabled={cargando} required aria-invalid={Boolean(errores.correo)} aria-describedby={errores.correo ? 'error-correo-reg' : undefined} />
              {errores.correo && <span id="error-correo-reg" className="iniciar-sesion__error-campo" role="alert">{errores.correo[0]}</span>}
            </div>
            <div className="iniciar-sesion__campo">
              <label htmlFor="contrasena-reg">Contraseña</label>
              <CampoContrasena id="contrasena-reg" value={contrasena} onChange={(evento) => establecerContrasena(evento.target.value)}
                className={`iniciar-sesion__input${errores.contrasena ? ' iniciar-sesion__input--error' : ''}`}
                placeholder="Crea tu contraseña" autoComplete="new-password" disabled={cargando} required
                aria-invalid={Boolean(errores.contrasena)} aria-describedby={errores.contrasena ? 'error-clave-reg' : 'ayuda-clave-reg'} />
              {errores.contrasena ? <span id="error-clave-reg" className="iniciar-sesion__error-campo" role="alert">{errores.contrasena[0]}</span>
                : <span id="ayuda-clave-reg" className="registro__ayuda">Usa al menos 8 caracteres.</span>}
            </div>
            <div className="iniciar-sesion__campo">
              <label htmlFor="confirmacion">Confirmar contraseña</label>
              <CampoContrasena id="confirmacion" nombreCampo="confirmación de contraseña" value={confirmacion}
                onChange={(evento) => establecerConfirmacion(evento.target.value)} className="iniciar-sesion__input"
                placeholder="Escribe de nuevo tu contraseña" autoComplete="new-password" disabled={cargando} required />
            </div>
            {errorGeneral && <p className="iniciar-sesion__error-general" role="alert">{errorGeneral}</p>}
            <button type="submit" className="iniciar-sesion__boton" disabled={cargando || !nombre || !correo || !contrasena || !confirmacion} aria-busy={cargando}>
              {cargando ? 'Creando cuenta…' : 'Crear cuenta'}
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true"><path d="M4 12h16m-6-6 6 6-6 6" /></svg>
            </button>
          </form>
          <p className="iniciar-sesion__pie">¿Ya tienes cuenta? <button onClick={onIrAIniciarSesion} type="button" disabled={cargando}>Inicia sesión</button></p>
          <div className="iniciar-sesion__nota"><span aria-hidden="true">○</span> Después podrás cargar y revisar tu kardex.</div>
        </section>
      </main>
      <footer className="iniciar-sesion__footer"><span>Ruta de Materias</span><span>Avanza con intención.</span></footer>
    </div>
  );
}
