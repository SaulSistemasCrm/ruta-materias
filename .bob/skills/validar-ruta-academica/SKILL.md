---
name: validar-ruta-academica
description: Validar importaciones de kardex, prerrequisitos y planes orientados a objetivos profesionales al modificar lectores, datos curriculares o reglas académicas de Ruta de materias.
---

<!-- Ruta: .bob/skills/validar-ruta-academica/SKILL.md -->

## Procedimiento

### 1. Leer la fuente de verdad
Consulta `AGEND.md` para conocer el mapa curricular, las reglas del
dominio, los objetivos profesionales, las reglas de importación y
los casos de aceptación. Úsalo como referencia durante toda la
validación; no dupliques su contenido aquí.

### 2. Identificar el caso afectado
Determina qué cambió: lector de PDF, conciliación, cálculo de estados,
generación de plan u otro. Localiza los servicios del backend, modelos
y pruebas relacionados antes de ejecutar cualquier validación.

### 3. Verificar la extracción y los datos ambiguos
Al revisar una importación de kardex:
- Comprueba que los campos detectados tienen un origen trazable
  en el documento fuente.
- Verifica que las correspondencias por nombre normalizado son
  propuestas revisables, no aprobaciones automáticas.
- Confirma que los datos ambiguos o sin correspondencia quedan
  en estado de revisión pendiente, no resueltos en silencio.
- Comprueba que una captura manual se identifica como tal.

### 4. Validar la integridad del catálogo
Antes de calcular estados o planes:
- Todos los identificadores de prerrequisitos existen en el catálogo.
- Ninguna materia referencia a sí misma como prerrequisito.
- No hay ciclos en el grafo de prerrequisitos.
- No hay prerrequisitos duplicados para una misma materia.

Si el catálogo es inválido, detén el cálculo, reporta una explicación
comprensible y conserva los datos originales.

### 5. Calcular el estado inicial del historial
A partir del historial confirmado del usuario, determina el estado
(`aprobada`, `habilitada`, `bloqueada`) de cada materia.
Una materia se habilita solo cuando **todos** sus prerrequisitos
están aprobados.

### 6. Validar las materias seleccionadas para simulación
Cada materia en la selección debe:
- Existir en el catálogo.
- Tener estado `habilitada` en el estado inicial.
- No estar duplicada en la selección.

Rechaza con mensaje descriptivo si alguna condición falla.

### 7. Ejecutar la simulación correctamente
Conjunto temporal = aprobadas reales + seleccionadas.
Devuelve solo las nuevas habilitadas respecto del estado inicial.
Las materias recién habilitadas no forman parte del conjunto aprobado;
no desencadenan habilitaciones encadenadas adicionales.
No modifiques el historial persistido.

### 8. Validar el plan académico
Al revisar un plan generado:
- Las materias del objetivo están presentes si no están aprobadas.
- Sus prerrequisitos indirectos también están incluidos.
- El orden topológico es correcto: ninguna materia depende de otra
  de la misma etapa o de una etapa posterior.
- Las etapas respetan el límite configurado por el usuario.
- Cada etapa se calcula asumiendo que las anteriores fueron aprobadas.
- El historial no fue modificado al generar el plan.

### 9. Verificar que las explicaciones estén basadas en datos
Cada materia incluida en la simulación o el plan debe tener una
explicación derivada de los datos reales: qué prerrequisitos faltan,
qué relación tiene con el objetivo o por qué ocupa ese lugar en la etapa.

### 10. Ejecutar los casos de aceptación de AGEND.md
Revisa los casos de simulación, plan e importación definidos en
`AGEND.md`. Para el mapa ficticio, verifica al menos:

| Escenario | Resultado esperado |
|-----------|-------------------|
| Simular {P2} con historial demo | BD, IS habilitadas (2 nuevas) |
| Simular {P2, MD} con historial demo | ED, BD, IS habilitadas (3 nuevas) |

Ejecuta también los escenarios de autenticación, kardex, plan y
cambio de objetivo descritos en AGEND.md.

### 11. Confirmar las respuestas de la API
Verifica campos, valores, códigos HTTP y mensajes de error.
Los errores de validación deben devolver 422 con mensaje descriptivo.

### 12. Informar hallazgos
Para cada escenario ejecutado, reporta:
- Escenario y entradas usadas.
- Resultado esperado según `AGEND.md`.
- Resultado observado.
- Verificaciones efectivamente ejecutadas (no solo planificadas).
- Estado: ✅ PASS o ❌ FAIL con explicación.
