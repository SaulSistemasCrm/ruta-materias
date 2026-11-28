// Ruta: frontend/src/componentes/PlanAcademico/PlanAcademico.tsx
import type { PlanAcademicoDatos } from '../../tipos/plan';
import './PlanAcademico.css';
export function PlanAcademico({ plan, cambios }: { plan: PlanAcademicoDatos; cambios: string }) {
  return <section className="plan-academico" aria-labelledby="titulo-plan">
    <div className="plan-academico__encabezado"><div><p className="etiqueta-seccion">04 / Tu ruta personal</p>
      <h2 id="titulo-plan">{plan.parcial ? 'Orientación hacia ' : 'De aquí, hacia '}{plan.objetivo.nombre.toLowerCase()}.</h2></div>
      <div className="plan-academico__cifras"><strong>{plan.parcial ? plan.pendientes_historial?.length ?? 0 : plan.total_materias}</strong><span>materias pendientes</span></div></div>
    {cambios && <p className="aviso-exito" role="status">{cambios}</p>}
    {plan.parcial ? <div className="aviso-exito"><strong>Orientación parcial: prerrequisitos pendientes de verificar.</strong>
      <p>Las materias relacionadas con el objetivo se muestran con base en tu kardex. Para ordenar una ruta completa necesitamos confirmar tu plan de estudios y sus requisitos.</p>
      {(plan.pendientes_historial?.length ?? 0) > 0 && <><p>Materias registradas sin acreditar:</p><ul>{plan.pendientes_historial?.map((materia) => <li key={materia.codigo}>{materia.codigo} · {materia.nombre}</li>)}</ul></>}
    </div> : plan.etapas.length === 0 ? <p className="aviso-exito">Ya acreditaste las materias vinculadas con este objetivo.</p>
      : <ol className="plan-academico__etapas">{plan.etapas.map((etapa) => <li key={etapa.numero}>
        <div className="plan-academico__etiqueta"><span>{String(etapa.numero).padStart(2, '0')}</span><h3>Etapa {etapa.numero}</h3>
          <p>{etapa.numero === 1 ? 'Puedes empezar con tus prerrequisitos actuales.' : 'Después de aprobar las etapas anteriores.'}</p></div>
        <div className="plan-academico__materias">{etapa.materias.map((materia) => <article key={materia.codigo}>
          <p className="plan-academico__codigo">{materia.codigo} · {materia.relacion === 'objetivo' ? 'Conecta con tu objetivo' : 'Base necesaria'}</p>
          <h4>{materia.nombre}</h4><p>{materia.explicacion}</p>
          <small>{materia.prerrequisitos.length ? `Requiere: ${materia.prerrequisitos.join(', ')}` : 'Sin prerrequisitos'}</small>
        </article>)}</div>
      </li>)}</ol>}
    {plan.objetivas_aprobadas.length > 0 && <p className="nota">Ya llevas acreditadas para este objetivo: {plan.objetivas_aprobadas.join(', ')}.</p>}
    <p className="nota plan-academico__condiciones">{plan.condiciones}</p>
  </section>;
}
