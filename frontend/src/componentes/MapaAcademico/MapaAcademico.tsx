// Ruta: frontend/src/componentes/MapaAcademico/MapaAcademico.tsx
import { useState } from 'react';
import type { Historial } from '../../tipos/historial';
import { Materias } from '../Materias/Materias';
import { Simulador } from '../Simulador/Simulador';
import { useSimulacion } from '../../hooks/usarSimulacion';
import './MapaAcademico.css';
export function MapaAcademico({ historial, ocupado, alCambiar }: {
  historial: Historial; ocupado: boolean; alCambiar: (aprobadas: string[]) => Promise<void>;
}) {
  const [simulando, establecerSimulando] = useState(false);
  const simulacion = useSimulacion(historial.id);
  return <section className="mapa-academico">
    <p className="etiqueta-seccion">Tu avance académico</p><h2>Una materia abre el camino.</h2>
    <p className="texto-secundario">{historial.mapa.es_demostracion ? 'Mapa curricular ficticio. Consulta los requisitos de cada materia y explora tus próximas opciones.' : 'Materias de tu kardex. Falta verificar el mapa curricular para calcular prerrequisitos y simulaciones.'}</p>
    <div className="acciones-fila"><button className="boton-secundario" aria-pressed={simulando} disabled={ocupado || !historial.mapa.prerrequisitos_verificados}
      onClick={() => { simulacion.limpiarSimulacion(); establecerSimulando(!simulando); }}>
      {simulando ? 'Salir de simulación' : 'Simular materias'}</button>
      <span className="nota">{simulando ? 'Elige materias habilitadas. El historial real se conserva.' : 'Captura manual: usa + o ✓ para editar tu historial.'}</span></div>
    <Materias materias={historial.estados} cargando={false} error={null} seleccionadasParaSimular={simulacion.seleccionadas}
      modoSimulacion={simulando} guardando={ocupado}
      onToggleAprobar={(codigo) => { simulacion.limpiarSimulacion(); void alCambiar(historial.aprobadas.includes(codigo)
        ? historial.aprobadas.filter((actual) => actual !== codigo) : [...historial.aprobadas, codigo]); }}
      onToggleSimular={simulacion.toggleSeleccion} />
    {simulando && <Simulador seleccionadas={simulacion.seleccionadas} resultado={simulacion.resultado} ejecutando={simulacion.ejecutando}
      error={simulacion.error} onEjecutar={simulacion.ejecutarSimulacion} onLimpiar={simulacion.limpiarSimulacion} />}
  </section>;
}
