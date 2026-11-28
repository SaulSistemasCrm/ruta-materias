// Ruta: frontend/src/Aplicacion.tsx

import { useState } from 'react';
import { ProveedorAuth } from './componentes/Compartidos/ProveedorAuth';
import { useAutenticacion } from './hooks/usarAutenticacion';
import { IniciarSesion } from './paginas/IniciarSesion/IniciarSesion';
import { Registro } from './paginas/Registro/Registro';
import { Panel } from './paginas/Panel/Panel';

type Pantalla = 'iniciar-sesion' | 'registro';

function ContenidoApp() {
  const { usuario, cargando } = useAutenticacion();
  const [pantalla, setPantalla] = useState<Pantalla>('iniciar-sesion');

  if (cargando) {
    return (
      <div
        style={{
          minHeight: '100vh',
          display: 'flex',
          alignItems: 'center',
          justifyContent: 'center',
          background: 'var(--color-studio-mist)',
          fontFamily: 'var(--font-text)',
          color: 'var(--color-slate)',
          fontSize: '14px',
          letterSpacing: '-0.224px',
        }}
        role="status"
        aria-label="Cargando"
      >
        Cargando…
      </div>
    );
  }

  if (usuario) {
    return <Panel />;
  }

  if (pantalla === 'registro') {
    return <Registro onIrAIniciarSesion={() => setPantalla('iniciar-sesion')} />;
  }

  return <IniciarSesion onIrARegistro={() => setPantalla('registro')} />;
}

function Aplicacion() {
  return (
    <ProveedorAuth>
      <ContenidoApp />
    </ProveedorAuth>
  );
}

export default Aplicacion;
