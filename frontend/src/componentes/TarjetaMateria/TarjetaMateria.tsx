// Ruta: frontend/src/componentes/TarjetaMateria/TarjetaMateria.tsx

import './TarjetaMateria.css';
import type { MateriaConEstado } from '../../tipos/materia';

const ETIQUETAS_ESTADO = {
  aprobada: 'Aprobada',
  habilitada: 'Habilitada por prerrequisitos',
  bloqueada: 'Bloqueada',
  por_verificar: 'Prerrequisitos por verificar',
};

const ICONOS_ESTADO = {
  aprobada: '✓',
  habilitada: '◉',
  bloqueada: '✕',
  por_verificar: '?',
};

interface PropsTarjetaMateria {
  materia: MateriaConEstado;
  seleccionadaParaSimular: boolean;
  modoSimulacion: boolean;
  guardando: boolean;
  onToggleAprobar: (codigo: string) => void;
  onToggleSimular: (codigo: string) => void;
}

export function TarjetaMateria({
  materia,
  seleccionadaParaSimular,
  modoSimulacion,
  guardando,
  onToggleAprobar,
  onToggleSimular,
}: PropsTarjetaMateria) {
  const { codigo, nombre, semestre, estado, prerrequisitos, requisitosPendientes } = materia;

  const clasesTarjeta = [
    'tarjeta-materia',
    `tarjeta-materia--${estado}`,
    seleccionadaParaSimular ? 'tarjeta-materia--seleccionada' : '',
  ]
    .filter(Boolean)
    .join(' ');

  return (
    <article className={clasesTarjeta} aria-label={`Materia ${nombre}`}>
      <div className="tarjeta-materia__cabecera">
        <span className="tarjeta-materia__codigo">{codigo}</span>
        <span className="tarjeta-materia__semestre">{semestre > 0 ? `Sem. ${semestre}` : 'Kardex'}</span>
      </div>

      <h3 className="tarjeta-materia__nombre">{nombre}</h3>

      <p className={`tarjeta-materia__estado tarjeta-materia__estado--${estado}`}>
        <span className="tarjeta-materia__estado-icono" aria-hidden="true">
          {ICONOS_ESTADO[estado]}
        </span>
        {ETIQUETAS_ESTADO[estado]}
      </p>

      {estado === 'bloqueada' && requisitosPendientes.length > 0 && (
        <p className="tarjeta-materia__pendientes">
          Falta: {requisitosPendientes.join(', ')}
        </p>
      )}

      {prerrequisitos.length > 0 && estado !== 'bloqueada' && (
        <p className="tarjeta-materia__pendientes" style={{ color: 'var(--color-steel)' }}>
          Prerreq.: {prerrequisitos.join(', ')}
        </p>
      )}

      {/* Botón para simulación: solo materias habilitadas en modo simulación */}
      {modoSimulacion && estado === 'habilitada' && (
        <button
          className={`tarjeta-materia__boton-simular ${
            seleccionadaParaSimular
              ? 'tarjeta-materia__boton-simular--activo'
              : 'tarjeta-materia__boton-simular--inactivo'
          }`}
          onClick={() => onToggleSimular(codigo)}
          aria-pressed={seleccionadaParaSimular}
        >
          {seleccionadaParaSimular ? '✓ Seleccionada' : 'Simular'}
        </button>
      )}

      {/* Botón para marcar/desmarcar aprobada: fuera de modo simulación */}
      {!modoSimulacion && estado !== 'bloqueada' && (
        <button
          className={`tarjeta-materia__boton-aprobar ${
            estado === 'aprobada'
              ? 'tarjeta-materia__boton-aprobar--desaprobar'
              : 'tarjeta-materia__boton-aprobar--aprobar'
          }`}
          onClick={() => onToggleAprobar(codigo)}
          disabled={guardando}
          aria-label={estado === 'aprobada' ? `Desmarcar ${nombre}` : `Marcar ${nombre} como aprobada`}
          title={estado === 'aprobada' ? 'Desmarcar como aprobada' : 'Marcar como aprobada'}
        >
          {estado === 'aprobada' ? '✓' : '+'}
        </button>
      )}
    </article>
  );
}
