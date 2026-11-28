# Ruta de Materias — Reglas del Proyecto

## Propósito
Aplicación para visualizar un mapa curricular ficticio y simular qué materias
se habilitan al aprobar otras. Prototipo sin autenticación; historial de demostración.

## Stack
- Backend: Laravel (PHP 8.3), API REST
- Frontend: React + TypeScript, Vite, pnpm
- Base de datos: MySQL (WAMP)
- Dos aplicaciones separadas: `backend/` y `frontend/`

## Idioma
- Código propio, tablas, rutas, mensajes: **español sin tildes ni ñ**
- Identificadores: `simulacion`, `aprobadas`, `requisitosPendientes`
- Mantener nombres exigidos por frameworks: `app`, `routes`, `src`, `package.json`, etc.

## Estructura de módulos
```
backend/app/Modulos/
  Materias/     Simulaciones/     Historiales/
frontend/src/
  componentes/  paginas/  servicios/  hooks/  tipos/  utilidades/  pruebas/
```

## Comentario de ruta en cada archivo
Cada archivo de código propio incluye al inicio:
- TSX/TS/CSS: `// Ruta: frontend/src/...`  o  `/* Ruta: ... */`
- PHP: después de `<?php` → `// Ruta: backend/app/...`

## Reglas académicas
1. Habilitada = no aprobada + todos sus prerrequisitos aprobados.
2. Sin prerrequisitos → habilitada mientras no esté aprobada.
3. Aprobada conserva ese estado.
4. El semestre es referencia visual, no condiciona habilitación.
5. La simulación parte del historial real (copia), añade materias seleccionadas
   y calcula nuevas habilitadas (excluye ya habilitadas antes de simular).
6. Solo se seleccionan materias habilitadas al inicio del escenario.
7. Cada materia nueva cuenta una sola vez.
8. La simulación no modifica el historial real.
9. El backend valida: ids repetidos, prerrequisitos inexistentes,
   autorreferencias y ciclos.

## Contrato de la API
```
GET  /api/materias
GET  /api/historiales/{historial}
PUT  /api/historiales/{historial}
POST /api/historiales/{historial}/simulaciones
```

## Base de datos
- Nombre: `ruta_de_materias`
- Tablas: `materias`, `prerrequisitos`, `historiales`, `materias_aprobadas`
- Timestamps: `creado_en` / `actualizado_en`
- Gestión vía migraciones; datos de ejemplo vía sembrador

## Pruebas de aceptación (historial demo: P1, M1, COM aprobadas)
- Estado inicial: P2, MD, EST habilitadas
- Simular P2 → BD e IS nuevas (2 total); ED bloqueada
- Simular P2 + MD → ED, BD e IS nuevas (3 total); IA bloqueada
