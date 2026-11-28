# AGEND.md — Ruta de Materias

Guía de desarrollo del proyecto **Ruta de Materias**.
Léela completa antes de escribir código.

---

## Propósito

Crear una aplicación donde el estudiante:

1. Cree una cuenta e inicie sesión.
2. Cargue su kardex en PDF.
3. Revise y confirme las materias detectadas.
4. Seleccione el área profesional a la que quiere dedicarse.
5. Obtenga una ruta de materias personalizada según su avance,
   los prerrequisitos y el objetivo elegido.

El prototipo usa un mapa curricular ficticio de 12 materias
y datos de demostración identificados explícitamente.

---

## Stack

| Capa | Tecnología |
|------|-----------|
| Backend | Laravel (API REST) |
| Frontend | React, TypeScript, archivos `.tsx`, Vite |
| Gestor de paquetes frontend | pnpm |
| Base de datos | MySQL |

- Aplicaciones separadas en `backend/` y `frontend/`.
- Configuración de direcciones y credenciales mediante variables de entorno.
- La lógica académica vive en el backend; el frontend presenta resultados.

---

## Arquitectura modular

### Backend

```
backend/app/Modulos/
  Autenticacion/
    Controladores/AutenticacionControlador.php
    Solicitudes/RegistroSolicitud.php
    Solicitudes/InicioSesionSolicitud.php
  Kardex/
    Controladores/KardexControlador.php
    Modelos/DocumentoKardex.php
    Modelos/RegistroKardex.php
    Solicitudes/CargarKardexSolicitud.php
    Solicitudes/ConfirmarKardexSolicitud.php
    Servicios/LectorKardexServicio.php
    Servicios/ConciliadorKardexServicio.php
  Materias/
    Controladores/MateriaControlador.php
    Modelos/Materia.php
    Modelos/MapaCurricular.php
    Servicios/MateriaServicio.php
  Historiales/
    Controladores/HistorialControlador.php
    Modelos/Historial.php
    Solicitudes/GuardarHistorialSolicitud.php
    Servicios/HistorialServicio.php
  ObjetivosProfesionales/
    Controladores/ObjetivoControlador.php
    Modelos/ObjetivoProfesional.php
    Servicios/ObjetivoServicio.php
  Planes/
    Controladores/PlanControlador.php
    Modelos/PlanAcademico.php
    Modelos/EtapaPlan.php
    Solicitudes/GenerarPlanSolicitud.php
    Servicios/GeneradorPlanServicio.php
  Simulaciones/
    Controladores/SimulacionControlador.php
    Solicitudes/CrearSimulacionSolicitud.php
    Servicios/SimulacionServicio.php
backend/routes/api.php
backend/database/migrations/
backend/database/seeders/
  DatosDemostracionSembrador.php
```

Responsabilidades:
- **Controladores** — coordinan solicitudes HTTP y respuestas JSON.
- **Solicitudes** — validan y autorizan entradas.
- **Servicios** — implementan las reglas del dominio.
- **Modelos** — representan datos y relaciones con Eloquent.

La extracción del documento, la conciliación de materias y
la generación del plan son responsabilidades de servicios separados.

### Frontend

```
frontend/src/
  paginas/
    IniciarSesion/IniciarSesion.tsx + IniciarSesion.css
    Registro/Registro.tsx + Registro.css
    Panel/Panel.tsx + Panel.css
  componentes/
    CargarKardex/CargarKardex.tsx + CargarKardex.css
    RevisarKardex/RevisarKardex.tsx + RevisarKardex.css
    ObjetivoProfesional/ObjetivoProfesional.tsx + ObjetivoProfesional.css
    PlanAcademico/PlanAcademico.tsx + PlanAcademico.css
    Materias/Materias.tsx + Materias.css
    TarjetaMateria/TarjetaMateria.tsx + TarjetaMateria.css
    DetalleMateria/DetalleMateria.tsx + DetalleMateria.css
    Simulador/Simulador.tsx + Simulador.css
    ResumenAvance/ResumenAvance.tsx + ResumenAvance.css
    Compartidos/
  servicios/
    clienteApi.ts
    autenticacionServicio.ts
    kardexServicio.ts
    materiasServicio.ts
    historialesServicio.ts
    objetivosServicio.ts
    planesServicio.ts
    simulacionesServicio.ts
  hooks/
    usarAutenticacion.ts
    usarKardex.ts
    usarMaterias.ts
    usarPlan.ts
    usarSimulacion.ts
  tipos/
    usuario.ts
    kardex.ts
    materia.ts
    historial.ts
    objetivo.ts
    plan.ts
    simulacion.ts
  utilidades/
  pruebas/
  Aplicacion.tsx
  principal.tsx
```

- Cada componente tiene su propia carpeta con `.tsx` y `.css`.
- Las llamadas HTTP se centralizan en `servicios/`.
- Rutas privadas verifican la sesión antes de renderizar.

---

## Idioma y nombres

| Ámbito | Convención |
|--------|-----------|
| Código propio | Español sin tildes ni ñ |
| PascalCase | Clases y componentes: `MateriaServicio`, `PlanAcademico` |
| camelCase | Funciones y variables: `calcularEstados`, `aprobadas` |
| snake_case | Tablas y columnas: `materias_aprobadas`, `creado_en` |
| Conservar | Nombres de frameworks, herramientas y dependencias externas |

Ejemplos de identificadores: `simulacion`, `aprobadas`, `requisitosPendientes`,
`historialConfirmado`, `usarPlan`, `generarEtapas`.

---

## Comentario de ruta en cada archivo

Cada archivo de código propio incluye al inicio un comentario con su ruta
relativa desde la raíz del proyecto.

```tsx
// Ruta: frontend/src/componentes/PlanAcademico/PlanAcademico.tsx
```

```php
<?php
// Ruta: backend/app/Modulos/Planes/Servicios/GeneradorPlanServicio.php
```

```css
/* Ruta: frontend/src/componentes/PlanAcademico/PlanAcademico.css */
```

En PHP el comentario va después de `<?php`.
En `SKILL.md` el frontmatter YAML comienza en la primera línea;
el comentario de ruta va después del cierre del frontmatter.
En JSON y formatos sin comentarios, documenta la ubicación en el README.

---

## Diseño

`DESIGN.md` es la referencia visual del proyecto.
Léelo antes de construir o modificar cualquier interfaz.

- Respeta sus colores, tipografías, espaciado y comportamiento adaptable.
- Incluye estados de carga, vacío, éxito y error.
- Comunica estados con texto o iconos además del color.
- Usa la etiqueta **"Habilitada por prerrequisitos"** para ese estado.
- Identifica todos los datos ficticios en la interfaz.

---

## Base de datos

Nombre: `ruta_de_materias`.

### Tablas previstas

| Tabla | Propósito |
|-------|-----------|
| `usuarios` | Cuentas registradas |
| `mapas_curriculares` | Planes de estudio |
| `materias` | Catálogo de materias por mapa |
| `prerrequisitos` | Relación materia → materias requeridas |
| `documentos_kardex` | Archivos PDF cargados por el usuario |
| `registros_kardex` | Filas extraídas de un documento |
| `historiales` | Conjunto confirmado de materias aprobadas por usuario |
| `materias_aprobadas` | Materias dentro de un historial |
| `objetivos_profesionales` | Áreas profesionales disponibles |
| `materias_por_objetivo` | Relación objetivo → materias relevantes |
| `planes_academicos` | Planes generados por usuario |
| `etapas_plan` | Etapas ordenadas dentro de un plan |
| `materias_por_etapa` | Materias asignadas a cada etapa |

- Cada documento, historial y plan pertenece a un usuario.
- Las materias pertenecen a un mapa curricular.
- Usa claves foráneas y restricciones de unicidad.
- Timestamps `creado_en` y `actualizado_en` en las tablas propias.
- Adapta los modelos a los nombres en español conservando las interfaces
  requeridas por Eloquent (`timestamps`, `fillable`, `casts`, etc.).
- Gestiona la estructura con migraciones y datos de ejemplo con sembradores.
- Mantén credenciales en `.env` y ejemplos en `.env.example`.

---

## Autenticación

Usa Laravel Sanctum para una SPA con sesiones, cookies y protección CSRF.

### Endpoints previstos

```
POST /api/registro
POST /api/iniciar-sesion
GET  /api/usuario
POST /api/cerrar-sesion
```

### Reglas

- Registro con nombre, correo y contraseña.
- Contraseñas gestionadas con el mecanismo de hash del framework.
- Configura CORS y `supports_credentials` para el frontend local.
- Cada usuario accede y modifica únicamente sus propios recursos.
- Verifica la propiedad de los recursos en el backend, independientemente
  de lo que muestre el frontend.
- Protege las rutas privadas en el frontend verificando la sesión.

---

## Importación del kardex

### Alcance inicial

PDF con texto seleccionable de un formato escolar identificado.
Límite inicial: 5 MB por archivo.

Antes de implementar el lector, inspecciona un ejemplo del formato
que se utilizará. Si no está disponible, prepara las interfaces del
lector y una muestra ficticia claramente identificada.

### Flujo

1. Validar el archivo (tipo, tamaño, integridad).
2. Guardarlo en almacenamiento privado vinculado al usuario.
3. Extraer texto con una biblioteca local compatible.
4. Detectar filas de materias según el formato soportado.
5. Presentar una vista previa editable.
6. Guardar únicamente tras la confirmación del usuario.

No dependas de APIs de pago ni de servicios externos de terceros
para la extracción.

### Casos no soportados

Si el PDF es una imagen, está protegido, tiene un formato no soportado
o su lectura es incompleta, muestra una explicación y permite
capturar o corregir los datos manualmente.

Una captura manual debe identificarse como tal. No la presentes
como una extracción automática exitosa.

### Datos detectados

Cuando estén presentes en el documento:

| Campo | Descripción |
|-------|-------------|
| `clave_materia` | Código de la materia |
| `nombre` | Nombre de la materia |
| `calificacion` | Calificación obtenida |
| `estado_academico` | Estado reportado (aprobada, reprobada, etc.) |
| `periodo` | Periodo en que se cursó |
| `creditos` | Créditos de la materia |

Conserva la relación entre cada dato y su origen para facilitar la revisión.

### Correspondencia con el catálogo

- Materias **reconocidas**: coincidencia exacta por clave y plan de estudios.
- Materias que **requieren revisión**: coincidencia por nombre normalizado
  (propuestas revisables, no automáticas).
- Materias **sin correspondencia**: no hay coincidencia suficiente.

No hagas equivalencias automáticas basadas solo en nombres parecidos.
Un kardex no es la fuente de los prerrequisitos; éstos provienen del catálogo.

### Reglas de aprobación

La regla de aprobación depende de la institución y la escala configuradas.
Si la regla o un estado son ambiguos, solicita revisión; no supongas
un umbral universal de calificación.

Conserva los intentos repetidos como evidencia.
Una aprobación válida puede acreditar la materia aunque existan
intentos reprobados anteriores; contradicciones y equivalencias
quedan sujetas a revisión.

No inventes materias, calificaciones, créditos ni requisitos.
La ausencia de una materia en el documento no significa que esté reprobada.

---

## Confirmación del historial

El usuario podrá:
- Corregir datos detectados.
- Resolver correspondencias pendientes.
- Excluir filas incorrectas.
- Confirmar las materias que se incorporarán al historial.

La confirmación debe ser transaccional y evitar duplicados.
Una nueva carga no sobrescribe silenciosamente el historial existente.

---

## Objetivos profesionales

Para el prototipo, tres objetivos:

| Clave | Nombre |
|-------|--------|
| `desarrollo-web` | Desarrollo web |
| `datos-ia` | Datos e inteligencia artificial |
| `desarrollo-software` | Desarrollo de software |

Cada objetivo tiene una relación explícita con materias del catálogo
y una explicación de su relevancia.

Estas relaciones son ejemplos configurados y revisables.
No las presentes como requisitos laborales oficiales.

El usuario elige su objetivo y el máximo de materias por etapa.
Valor por defecto: tres materias por etapa.

---

## Generación del plan

El plan combina: historial confirmado, materias vinculadas al objetivo,
prerrequisitos necesarios y el límite de materias por etapa.

### Procedimiento

1. Obtener las materias del objetivo pendientes (no aprobadas).
2. Incluir sus prerrequisitos pendientes, también los indirectos.
3. Excluir materias ya aprobadas.
4. Detectar referencias inválidas y ciclos; detener si se encuentran.
5. Ordenar las materias respetando sus dependencias (topológico).
6. Dentro de las habilitadas, priorizar las que abran más materias
   pendientes del objetivo; desempatar por semestre sugerido y clave.
7. Formar etapas con el límite elegido por el usuario.
8. Explicar la inclusión y el orden de cada materia.

### Reglas de etapas

- Una materia que depende de otra de la misma ruta aparece en una
  etapa posterior.
- Calcula cada etapa usando las aprobaciones existentes al inicio
  de esa etapa (las anteriores se consideran superadas).
- Las etapas son propuestas condicionadas a aprobar las anteriores;
  no son inscripciones ni aprobaciones reales.

### Distinciones obligatorias

Distingue en la respuesta:
- Materia relacionada directamente con el objetivo.
- Materia incluida porque es un prerrequisito.
- Materia ya aprobada.

### Límites del plan

El plan orienta prioridades dentro del mapa curricular.
Las demás obligaciones de titulación siguen vigentes.
No prometas fechas de graduación ni disponibilidad de cupos.
Muestra las condiciones consideradas y las que no se comprobaron.

### Cambio de objetivo

Al cambiar el objetivo profesional:
- Recalcula prioridades y etapas.
- Conserva el historial confirmado.
- Explica qué cambió en la ruta.

Si no hay materias pendientes para el objetivo, indícalo claramente.
Si faltan datos curriculares, muestra un plan parcial identificado
como tal y explica qué información falta.

---

## Mapa interactivo y simulaciones

Conserva el mapa con estados por materia:

| Estado | Condición |
|--------|-----------|
| `aprobada` | En el historial confirmado |
| `habilitada` | No aprobada y todos sus prerrequisitos aprobados |
| `bloqueada` | No aprobada y al menos un prerrequisito pendiente |

Una materia sin prerrequisitos está habilitada mientras no esté aprobada.
El semestre sugerido es una referencia visual, no condiciona la habilitación.
Cada materia bloqueada explica sus requisitos pendientes.
Usa la etiqueta **"Habilitada por prerrequisitos"**.

### Simulación

- Parte del historial real obtenido del backend.
- Solo se seleccionan materias con estado `habilitada` al inicio.
- Conjunto temporal = aprobadas reales + seleccionadas.
- Devuelve solo las materias nuevas habilitadas (diferencia respecto
  del estado inicial). Cuenta cada una una sola vez.
- Una materia recién habilitada no cuenta como aprobada.
- No modifica el historial real persistido.

---

## Contrato de la API

```
POST /api/registro
POST /api/iniciar-sesion
GET  /api/usuario
POST /api/cerrar-sesion

GET  /api/materias
GET  /api/mapas-curriculares/{mapa}

POST /api/kardex
GET  /api/kardex/{documento}
POST /api/kardex/{documento}/confirmar

GET  /api/historiales/{historial}
PUT  /api/historiales/{historial}

GET  /api/objetivos-profesionales
POST /api/planes
GET  /api/planes/{plan}

POST /api/historiales/{historial}/simulaciones
```

Configura CORS y `supports_credentials` para la dirección local del frontend.

---

## Mapa curricular ficticio

| ID | Materia | Semestre sugerido | Prerrequisitos |
|----|---------|-------------------|----------------|
| P1 | Programación I | 1 | ninguno |
| M1 | Matemáticas I | 1 | ninguno |
| COM | Comunicación | 1 | ninguno |
| P2 | Programación II | 2 | P1 |
| MD | Matemáticas Discretas | 2 | M1 |
| EST | Estadística | 2 | M1 |
| ED | Estructuras de Datos | 3 | P2, MD |
| BD | Bases de Datos | 3 | P2 |
| IS | Ingeniería de Software | 3 | P2, COM |
| IA | Inteligencia Artificial | 4 | ED, EST |
| PW | Proyecto Web | 4 | BD, IS |
| PF | Proyecto Final | 4 | ED, BD, IS |

---

## Datos de demostración

Prepara un sembrador que incluya:

- **Usuario ficticio:** `demo@ejemplo.com` / contraseña conocida,
  identificado como dato ficticio.
- **Kardex ficticio:** archivo PDF del formato soportado con materias
  coherentes con el mapa, identificado como ficticio.
- **Relaciones objetivo ↔ materias:** para los tres objetivos del prototipo.
- **Resultado esperado verificable:** estado inicial, plan generado
  y cambio de objetivo con explicación.

La demostración debe recorrer:
1. Iniciar sesión.
2. Cargar el PDF de kardex.
3. Revisar los datos extraídos.
4. Confirmar el historial.
5. Elegir objetivo profesional.
6. Generar el plan académico.
7. Cambiar de objetivo y revisar el nuevo plan.

Identifica todos los datos ficticios en la interfaz y en el sembrador.

---

## Caso de aceptación del mapa y la simulación

**Historial demo:** P1, M1 y COM aprobadas.

**Estado inicial esperado:**

| Materia | Estado |
|---------|--------|
| P1, M1, COM | aprobada |
| P2, MD, EST | habilitada |
| ED, BD, IS, IA, PW, PF | bloqueada |

**Simular P2:**
- Nuevas habilitadas: BD, IS. Total: 2.
- ED sigue bloqueada (falta MD).

**Simular P2 y MD:**
- Nuevas habilitadas: ED, BD, IS. Total: 3.
- IA permanece bloqueada (ED recién habilitada ≠ aprobada).

---

## Pruebas de aceptación

### Autenticación
- Registro, inicio y cierre de sesión correctos.
- Bloqueo del acceso a documentos, historiales y planes de otro usuario.

### Kardex
- Lectura del PDF de ejemplo: campos detectados correctamente.
- PDF no soportado: explicación y captura manual disponible.
- Correspondencias ambiguas quedan pendientes de confirmación.
- Una nueva carga no sobrescribe silenciosamente el historial.
- No hay duplicados al confirmar una importación.

### Plan académico
- Todos los prerrequisitos se respetan.
- El orden de las etapas es correcto; ninguna materia depende de otra
  de la misma etapa o de una posterior.
- Los prerrequisitos indirectos se incluyen.
- El historial no se modifica al generar o cambiar un plan.
- El cambio de objetivo produce resultados explicables.
- Plan parcial identificado cuando faltan datos curriculares.

### Validaciones del dominio
- Rechazo de mapas con ciclos o referencias inexistentes.
- Rechazo de selecciones inválidas en simulaciones (422 con mensaje).
- Ausencia de conteos duplicados.
- Separación entre simulación e historial persistido.

---

## Prioridades de implementación

### Primera entrega — recorrido funcional

1. Autenticación (registro, sesión, rutas protegidas).
2. Carga y extracción de un formato de kardex.
3. Revisión y confirmación del historial.
4. Selección del objetivo profesional.
5. Generación del plan con etapas y explicaciones.

### Segunda entrega — mapa y simulaciones

6. Mapa visual con estados por materia.
7. Simulaciones interactivas temporales.

### Etapa posterior

- OCR para PDFs escaneados.
- Múltiples formatos escolares.
- Edición administrativa del catálogo.

---

## Forma de trabajo

- Implementa por etapas y verifica antes de continuar.
- Reutiliza las herramientas instaladas; elige versiones compatibles.
- Mantén `pnpm-lock.yaml` como lockfile del frontend.
- Escribe pruebas para los cálculos académicos.
- Informa qué verificaste realmente y qué quedó pendiente.
- Activa la skill `validar-ruta-academica` al crear o modificar
  el kardex, el catálogo, los prerrequisitos, la lógica de planes
  o el cálculo de simulaciones.
