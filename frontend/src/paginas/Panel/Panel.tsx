// Ruta: frontend/src/paginas/Panel/Panel.tsx
import { useEffect, useRef, useState } from 'react';
import { useAutenticacion } from '../../hooks/usarAutenticacion';
import { clienteApi, mensajeError } from '../../servicios/clienteApi';
import { cargarKardex, confirmarKardex, listarDocumentos, obtenerKardex, revisarKardex } from '../../servicios/kardexServicio';
import { generarPlan, obtenerHistorialActual, obtenerObjetivos, obtenerUltimoPlan } from '../../servicios/planesServicio';
import { CargarKardex } from '../../componentes/CargarKardex/CargarKardex';
import { RevisarKardex } from '../../componentes/RevisarKardex/RevisarKardex';
import { ObjetivoProfesional } from '../../componentes/ObjetivoProfesional/ObjetivoProfesional';
import { PlanAcademico } from '../../componentes/PlanAcademico/PlanAcademico';
import { MapaAcademico } from '../../componentes/MapaAcademico/MapaAcademico';
import type { Historial } from '../../tipos/historial';
import type { Materia } from '../../tipos/materia';
import type { DocumentoKardex, RevisionKardex } from '../../tipos/kardex';
import type { ObjetivoProfesional as Objetivo, PlanAcademicoDatos } from '../../tipos/plan';
import './Panel.css';
type Vista = 'cargar' | 'revisar' | 'plan' | 'mapa';
export function Panel() {
  const { usuario, cerrarSesion } = useAutenticacion();
  const [historial, establecerHistorial] = useState<Historial | null>(null);
  const [materias, establecerMaterias] = useState<Materia[]>([]);
  const [objetivos, establecerObjetivos] = useState<Objetivo[]>([]);
  const [documentos, establecerDocumentos] = useState<DocumentoKardex[]>([]);
  const [revision, establecerRevision] = useState<RevisionKardex | null>(null);
  const [plan, establecerPlan] = useState<PlanAcademicoDatos | null>(null);
  const [objetivo, establecerObjetivo] = useState(0);
  const [limite, establecerLimite] = useState(3);
  const [vista, establecerVista] = useState<Vista>('cargar');
  const [ocupado, establecerOcupado] = useState(false);
  const [iniciando, establecerIniciando] = useState(true);
  const [error, establecerError] = useState('');
  const [aviso, establecerAviso] = useState('');
  const [cambios, establecerCambios] = useState('');
  const versionCarga = useRef(0);
  async function cargarDatos() {
    const version = ++versionCarga.current;
    try {
      const avance = await obtenerHistorialActual();
      const [catalogo, opciones, archivos, anterior] = await Promise.all([
        clienteApi<{ datos: Materia[] }>(`/materias?mapa_curricular_id=${avance.mapa.id}`), obtenerObjetivos(), listarDocumentos(), obtenerUltimoPlan(avance.id),
      ]);
      if (version !== versionCarga.current) return;
      establecerHistorial(avance); establecerMaterias(catalogo.datos); establecerObjetivos(opciones); establecerDocumentos(archivos);
      establecerObjetivo(anterior?.objetivo.id ?? opciones[0]?.id ?? 0); establecerPlan(anterior);
      if (anterior) establecerLimite(anterior.limite);
      establecerVista(avance.aprobadas.length > 0 ? 'plan' : 'cargar');
    } catch (fallo) { if (version === versionCarga.current) establecerError(mensajeError(fallo)); }
    finally { if (version === versionCarga.current) establecerIniciando(false); }
  }
  useEffect(() => { void cargarDatos(); }, []);
  async function ejecutar(accion: () => Promise<void>) {
    establecerOcupado(true); establecerError(''); establecerAviso('');
    try { await accion(); } catch (fallo) { establecerError(mensajeError(fallo)); }
    finally { establecerOcupado(false); }
  }
  async function importar(archivo: File) {
    await ejecutar(async () => { const resultado = await cargarKardex(archivo); establecerRevision(resultado); establecerVista('revisar'); });
  }
  async function confirmar() {
    if (!revision) return;
    await ejecutar(async () => {
      const guardada = await revisarKardex(revision.documento.id, revision.registros);
      establecerRevision(guardada);
      await confirmarKardex(revision.documento.id);
      const avance = await obtenerHistorialActual();
      establecerHistorial(avance);
      establecerMaterias((await clienteApi<{ datos: Materia[] }>(`/materias?mapa_curricular_id=${avance.mapa.id}`)).datos);
      establecerPlan(null); establecerCambios('');
      establecerRevision(null); establecerDocumentos(await listarDocumentos()); establecerVista('plan');
      establecerAviso('Historial confirmado. Ahora elige la dirección de tu ruta.');
    });
  }
  async function construirPlan() {
    if (!historial) return;
    await ejecutar(async () => {
      const nuevo = await generarPlan(historial.id, objetivo, limite);
      if (plan) {
        const anteriores = plan.etapas.flatMap((etapa) => etapa.materias.map((materia) => materia.codigo));
        const actuales = nuevo.etapas.flatMap((etapa) => etapa.materias.map((materia) => materia.codigo));
        const agregadas = actuales.filter((codigo) => !anteriores.includes(codigo));
        const retiradas = anteriores.filter((codigo) => !actuales.includes(codigo));
        establecerCambios(`Ruta actualizada. Nuevas en esta ruta: ${agregadas.join(', ') || 'ninguna'}. Fuera de esta ruta: ${retiradas.join(', ') || 'ninguna'}. Tu historial se conserva.`);
      } else establecerCambios('');
      establecerPlan(nuevo);
      requestAnimationFrame(() => document.getElementById('titulo-plan')?.scrollIntoView({ behavior: 'smooth', block: 'start' }));
    });
  }
  async function actualizarHistorial(aprobadas: string[]) {
    if (!historial) return;
    await ejecutar(async () => {
      const respuesta = await clienteApi<{ datos: Historial }>(`/historiales/${historial.id}`, { method: 'PUT', body: { aprobadas } });
      establecerHistorial(respuesta.datos); establecerPlan(null); establecerCambios('');
      establecerAviso('Historial actualizado mediante captura manual.');
    });
  }
  const pendiente = documentos.find((documento) => documento.estado === 'extraido');
  return <div className="panel">
    <nav className="panel__nav" aria-label="Navegación principal"><button className="panel__marca" onClick={() => establecerVista('cargar')}>Ruta de Materias<span>Tu avance, con dirección.</span></button>
      <div className="panel__nav-acciones"><span className="panel__usuario">{usuario?.nombre}</span>
        <button className="boton-secundario" disabled={ocupado} onClick={() => void ejecutar(cerrarSesion)}>Cerrar sesión</button></div></nav>
    <main className="panel__contenido">
      <header className="panel__hero"><p className="etiqueta-seccion">Hola, {usuario?.nombre.split(' ')[0]} · {historial?.mapa.es_demostracion ? 'Mapa curricular ficticio' : historial?.mapa.institucion ?? 'Tu espacio académico'}</p>
        <h1>Tu carrera.<br /><span>Tu dirección.</span></h1><p>Parte de lo que ya lograste.<br />Traza el camino hacia lo que quieres hacer.</p></header>
      {historial && <div className="panel__avance"><div><strong>{historial.aprobadas.length}<span> / {materias.length}</span></strong><span>materias acreditadas</span></div>
        <div><strong>{Math.round(historial.aprobadas.length / Math.max(1, materias.length) * 100)}<span>%</span></strong><span>{historial.mapa.es_demostracion ? 'del mapa de demostración' : 'de las materias registradas'}</span></div>
        <div><strong>3</strong><span>direcciones para explorar</span></div></div>}
      <nav className="panel__pestanas" aria-label="Secciones del proyecto">{([
        ['cargar', '01', 'Kardex'], ['plan', '02', 'Mi ruta'], ['mapa', '03', 'Mapa y simulación'],
      ] as const).map(([destino, numero, etiqueta]) => <button key={destino} disabled={ocupado || iniciando || !historial}
        aria-current={vista === destino || (destino === 'cargar' && vista === 'revisar') ? 'page' : undefined}
        onClick={() => establecerVista(destino)}><span>{numero}</span>{etiqueta}</button>)}</nav>
      <div aria-live="polite">{error && <div className="aviso-error" role="alert">{error}{!historial && <button className="enlace-boton" onClick={() => { establecerIniciando(true); establecerError(''); void cargarDatos(); }}>Reintentar</button>}</div>}
        {aviso && <p className="aviso-exito">{aviso}</p>}</div>
      {iniciando ? <p role="status" className="panel__cargando">Preparando tu espacio…</p> : historial && <>
        {vista === 'cargar' && <>{pendiente && <div className="panel__pendiente"><p>Tienes una revisión pendiente: {pendiente.nombre_original}</p>
          <button className="enlace-boton" disabled={ocupado} onClick={() => void ejecutar(async () => {
            establecerRevision(await obtenerKardex(pendiente.id)); establecerVista('revisar');
          })}>Continuar revisión →</button></div>}
          <CargarKardex ocupado={ocupado} alCargar={importar} alCapturar={() => establecerVista('mapa')} /></>}
        {vista === 'revisar' && revision && <RevisarKardex revision={revision} materias={revision.catalogo ?? materias} ocupado={ocupado}
          alCambiar={(registros) => establecerRevision({ ...revision, registros })} alConfirmar={confirmar} alVolver={() => establecerVista('cargar')} />}
        {vista === 'plan' && <><ObjetivoProfesional objetivos={objetivos} seleccionado={objetivo} limite={limite} ocupado={ocupado}
          alElegir={establecerObjetivo} alCambiarLimite={establecerLimite} alGenerar={construirPlan} />
          {plan && <PlanAcademico plan={plan} cambios={cambios} />}</>}
        {vista === 'mapa' && <MapaAcademico historial={historial} ocupado={ocupado} alCambiar={actualizarHistorial} />}
      </>}
    </main><footer className="panel__pie"><strong>Ruta de Materias</strong><p>Prototipo académico. Los ejemplos ficticios se identifican como demostración. Las recomendaciones orientan tu avance; no representan requisitos laborales oficiales.</p></footer>
  </div>;
}
