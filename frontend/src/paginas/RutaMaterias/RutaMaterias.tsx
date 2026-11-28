// Ruta: frontend/src/paginas/RutaMaterias/RutaMaterias.tsx

import { useEffect, useState, useCallback } from 'react';
import './RutaMaterias.css';
import { Materias } from '../../componentes/Materias/Materias';
import { Simulador } from '../../componentes/Simulador/Simulador';
import { ResumenAvance } from '../../componentes/ResumenAvance/ResumenAvance';
import { useMaterias } from '../../hooks/usarMaterias';
import { useSimulacion } from '../../hooks/usarSimulacion';
import { obtenerHistorial, guardarHistorial } from '../../servicios/historialesServicio';

const HISTORIAL_DEMO_ID = 1;

export function RutaMaterias() {
  const { materias, cargando, error, calcularEstados } = useMaterias();
  const [, setHistorial] = useState<unknown>(null);
  const [aprobadas, setAprobadas] = useState<string[]>([]);
  const [guardando, setGuardando] = useState(false);
  const [modoSimulacion, setModoSimulacion] = useState(false);
  const materiasConEstado = calcularEstados(materias, aprobadas);

  const {
    seleccionadas,
    resultado,
    ejecutando,
    error: errorSimulacion,
    toggleSeleccion,
    ejecutarSimulacion,
    limpiarSimulacion,
  } = useSimulacion(HISTORIAL_DEMO_ID);

  // Cargar historial de demostración al iniciar
  useEffect(() => {
    obtenerHistorial(HISTORIAL_DEMO_ID).then((h) => {
      setHistorial(h);
      setAprobadas(h.aprobadas);
    });
  }, []);

  // Cuando hay resultado de simulación, mostrar estados del escenario
  const materiasVista = resultado
    ? resultado.estadosDespues
    : materiasConEstado;

  const handleToggleAprobar = useCallback(
    async (codigo: string) => {
      const nuevasAprobadas = aprobadas.includes(codigo)
        ? aprobadas.filter((c) => c !== codigo)
        : [...aprobadas, codigo];

      setAprobadas(nuevasAprobadas);
      setGuardando(true);

      try {
        const historialActualizado = await guardarHistorial(HISTORIAL_DEMO_ID, nuevasAprobadas);
        setHistorial(historialActualizado);
        setAprobadas(historialActualizado.aprobadas);
      } catch {
        // Revertir en caso de error
        setAprobadas(aprobadas);
      } finally {
        setGuardando(false);
      }
    },
    [aprobadas]
  );

  const handleCargarDemo = useCallback(async () => {
    setGuardando(true);
    try {
      const historialActualizado = await guardarHistorial(HISTORIAL_DEMO_ID, ['P1', 'M1', 'COM']);
      setHistorial(historialActualizado);
      setAprobadas(historialActualizado.aprobadas);
      limpiarSimulacion();
    } finally {
      setGuardando(false);
    }
  }, [limpiarSimulacion]);

  const handleToggleModoSimulacion = () => {
    if (modoSimulacion) {
      limpiarSimulacion();
    }
    setModoSimulacion((prev) => !prev);
  };

  return (
    <div className="ruta-materias">
      {/* Barra de navegación */}
      <nav className="ruta-materias__nav" aria-label="Navegación principal">
        <span className="ruta-materias__nav-titulo">Ruta de Materias</span>
        <div className="ruta-materias__nav-acciones">
          {guardando && (
            <span className="ruta-materias__guardando">Guardando…</span>
          )}
          <button
            className="ruta-materias__nav-boton ruta-materias__nav-boton--demo"
            onClick={handleCargarDemo}
            disabled={guardando}
          >
            Cargar demo
          </button>
          <button
            className={`ruta-materias__nav-boton ${
              modoSimulacion
                ? 'ruta-materias__nav-boton--simular-activo'
                : 'ruta-materias__nav-boton--simular'
            }`}
            onClick={handleToggleModoSimulacion}
            aria-pressed={modoSimulacion}
          >
            {modoSimulacion ? '✕ Salir de simulación' : 'Modo simulación'}
          </button>
        </div>
      </nav>

      {/* Hero */}
      <header className="ruta-materias__hero">
        <p className="ruta-materias__hero-kicker">Mapa curricular ficticio</p>
        <h1 className="ruta-materias__hero-titulo">Ruta de Materias</h1>
        <p className="ruta-materias__hero-subtitulo">
          Visualiza tu avance académico y simula qué materias se habilitarían
          al aprobar otras.
        </p>
        {modoSimulacion && (
          <div className="ruta-materias__hero-modo-simulacion" role="status">
            ◉ Modo simulación activo — selecciona materias habilitadas en el mapa
          </div>
        )}
      </header>

      {/* Contenido principal */}
      <main className="ruta-materias__contenido">
        <Materias
          materias={materiasVista}
          cargando={cargando}
          error={error}
          seleccionadasParaSimular={seleccionadas}
          modoSimulacion={modoSimulacion}
          guardando={guardando}
          onToggleAprobar={handleToggleAprobar}
          onToggleSimular={toggleSeleccion}
        />

        <div className="ruta-materias__panel-lateral">
          <ResumenAvance materias={materiasConEstado} />

          {modoSimulacion && (
            <>
              {seleccionadas.length > 0 && (
                <p className="ruta-materias__aviso-simulacion">
                  Las materias del mapa muestran los estados de la simulación.
                  El historial real no se modifica.
                </p>
              )}
              <Simulador
                seleccionadas={seleccionadas}
                resultado={resultado}
                ejecutando={ejecutando}
                error={errorSimulacion}
                onEjecutar={ejecutarSimulacion}
                onLimpiar={limpiarSimulacion}
              />
            </>
          )}
        </div>
      </main>

      <footer className="ruta-materias__disclaimer">
        Este mapa curricular es ficticio y se usa únicamente con fines demostrativos.
        No representa un plan de estudios real.
      </footer>
    </div>
  );
}
