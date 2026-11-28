// Ruta: frontend/src/componentes/RevisarKardex/RevisarKardex.tsx
import type { Materia } from '../../tipos/materia';
import type { RegistroKardex, RevisionKardex } from '../../tipos/kardex';
import './RevisarKardex.css';
interface Propiedades { revision: RevisionKardex; materias: Pick<Materia, 'id' | 'codigo' | 'nombre'>[]; ocupado: boolean;
  alCambiar: (registros: RegistroKardex[]) => void; alConfirmar: () => Promise<void>; alVolver: () => void }
export function RevisarKardex({ revision, materias, ocupado, alCambiar, alConfirmar, alVolver }: Propiedades) {
  const filas = revision.registros;
  const aprobadas = new Set(filas.filter((fila) => !fila.excluida && fila.estado_importacion === 'aprobada' && fila.materia_id).map((fila) => fila.materia_id)).size;
  const distintas = new Set(filas.map((fila) => fila.clave_detectada).filter(Boolean)).size;
  const pendientes = filas.filter((fila) => !fila.excluida && (!fila.materia_id || fila.estado_importacion === 'pendiente')).length;
  function cambiar(id: number, cambios: Partial<RegistroKardex>) {
    alCambiar(filas.map((fila) => fila.id === id ? { ...fila, ...cambios } : fila));
  }
  function etiqueta(fila: RegistroKardex) {
    return `${fila.clave_detectada}${fila.nrc_detectado ? ` (${fila.nrc_detectado})` : ''}`;
  }
  return <section className="superficie revisar-kardex" aria-labelledby="titulo-revision">
    <p className="etiqueta-seccion">02 / Revisa tu información</p>
    <h2 id="titulo-revision">Todo en su lugar.</h2>
    <p className="texto-secundario">{revision.documento.nombre_original} · {filas.length} registros de intentos y {distintas} materias distintas. El historial permanece intacto hasta confirmar.</p>
    <div className="resumen-revision"><span><strong>{aprobadas}</strong> aprobadas</span><span><strong>{pendientes}</strong> por resolver</span>
      <span><strong>{filas.filter((fila) => fila.excluida).length}</strong> excluidas</span></div>
    <div className="revisar-kardex__tabla"><table><caption>Intentos extraídos del kardex</caption><thead><tr>
      <th>Importar</th><th>Dato original</th><th>Materia del catálogo</th><th>Calificación</th><th>Estado a guardar</th>
    </tr></thead><tbody>{filas.map((fila) => <tr key={fila.id} className={fila.excluida ? 'fila-excluida' : ''}>
      <td><input type="checkbox" checked={!fila.excluida} disabled={ocupado} aria-label={`Incluir ${etiqueta(fila)}`}
        onChange={(evento) => cambiar(fila.id, { excluida: !evento.target.checked })} /></td>
      <td><strong>{fila.clave_detectada} · {fila.nombre_detectado}</strong><small>{fila.estado_detectado ?? 'Sin estado'} · {fila.periodo_detectado ?? 'Periodo por revisar'} {fila.recursamiento_detectado && `· ${fila.recursamiento_detectado}` }</small>
        {fila.nrc_detectado && <small>NRC: {fila.nrc_detectado}</small>}
        <details><summary>Ver origen</summary><small>{fila.texto_origen ?? 'Sin texto de origen'}</small></details></td>
      <td><select aria-label={`Materia de ${etiqueta(fila)}`} value={fila.materia_id ?? ''} disabled={ocupado || fila.excluida}
        onChange={(evento) => cambiar(fila.id, { materia_id: evento.target.value ? Number(evento.target.value) : null })}>
        <option value="">Seleccionar materia</option>{materias.map((materia) => <option key={materia.id} value={materia.id}>{materia.codigo} · {materia.nombre}</option>)}</select></td>
      <td><input className="revisar-kardex__nota" aria-label={`Calificación de ${etiqueta(fila)}`}
        value={fila.calificacion_corregida ?? fila.calificacion_detectada ?? ''} placeholder="Sin dato" disabled={ocupado || fila.excluida}
        onChange={(evento) => cambiar(fila.id, { calificacion_corregida: evento.target.value || null })} /></td>
      <td><select aria-label={`Estado de ${etiqueta(fila)}`} value={fila.estado_importacion} disabled={ocupado || fila.excluida}
        onChange={(evento) => cambiar(fila.id, { estado_importacion: evento.target.value as RegistroKardex['estado_importacion'] })}>
        <option value="pendiente">Por revisar</option><option value="aprobada">Aprobada</option><option value="no_acreditada">Sin acreditar</option></select></td>
    </tr>)}</tbody></table></div>
    <p className="nota">Formato {revision.documento.formato}. Aprobación desde {revision.mapa.minima_aprobatoria} y máximo de {revision.mapa.escala_maxima}.
      {revision.documento.formato === 'BUAP-LCC' ? ' AC acredita sin nota numérica. Los intentos anteriores se conservan; una aprobación posterior acredita la materia. La carga en progreso no se considera aprobada.' : ' NP, en curso y no cursada no acreditan materias.'}</p>
    {pendientes > 0 && <p className="aviso-error" role="status">Resuelve o excluye las {pendientes} filas pendientes.</p>}
    <div className="acciones-fila"><button className="boton-principal" disabled={ocupado || pendientes > 0} onClick={() => void alConfirmar()}>
      {ocupado ? 'Guardando historial…' : `Confirmar ${aprobadas} materias aprobadas`}</button>
      <button className="enlace-boton" disabled={ocupado} onClick={alVolver}>Volver</button></div>
  </section>;
}
