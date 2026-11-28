// Ruta: frontend/src/componentes/CampoContrasena/CampoContrasena.tsx
import { useState, type InputHTMLAttributes } from 'react';
import './CampoContrasena.css';

interface Propiedades extends Omit<InputHTMLAttributes<HTMLInputElement>, 'type' | 'id'> {
  id: string;
  nombreCampo?: string;
}

export function CampoContrasena({ id, nombreCampo = 'contraseña', className, disabled, ...atributos }: Propiedades) {
  const [visible, establecerVisible] = useState(false);
  const accion = `${visible ? 'Ocultar' : 'Mostrar'} ${nombreCampo}`;

  return (
    <div className="campo-contrasena">
      <input
        {...atributos}
        id={id}
        type={visible ? 'text' : 'password'}
        className={`${className ?? ''} campo-contrasena__entrada`}
        disabled={disabled}
      />
      <button
        type="button"
        className="campo-contrasena__alternar"
        aria-label={accion}
        title={accion}
        aria-pressed={visible}
        aria-controls={id}
        disabled={disabled}
        onClick={() => establecerVisible(!visible)}
      >
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
          {visible ? (
            <>
              <path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8" />
              <path d="M9.4 5.3A10.5 10.5 0 0 1 12 5c6 0 10 7 10 7a19 19 0 0 1-3.1 3.8M6.2 6.2A21.6 21.6 0 0 0 2 12s4 7 10 7a10.3 10.3 0 0 0 5.8-1.8" />
            </>
          ) : (
            <>
              <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z" />
              <circle cx="12" cy="12" r="3" />
            </>
          )}
        </svg>
      </button>
    </div>
  );
}
