# Ruta de Materias

Aplicación para visualizar un mapa curricular ficticio y simular qué materias
se habilitan al aprobar otras.

> **Mapa ficticio** — Los datos académicos son demostrativos y no representan
> ningún plan de estudios real.

---

## Stack

| Capa | Tecnología |
|------|-----------|
| Backend | Laravel 11, PHP 8.3 |
| Frontend | React 19, TypeScript, Vite 8 |
| Gestor paquetes frontend | pnpm 11 |
| Base de datos | MySQL 9 (WAMP) |

---

## Requisitos previos

- PHP 8.3 + Composer
- Node.js 22 + pnpm
- MySQL (usuario `root` sin contraseña, o ajustar `.env`)

---

## Instalación

### 1. Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Edita `backend/.env` si necesitas cambiar credenciales de MySQL:

```
DB_DATABASE=ruta_de_materias
DB_USERNAME=root
DB_PASSWORD=
```

Crea la base de datos y ejecuta migraciones y sembrador:

```bash
# Crear la base de datos (una sola vez)
mysql -u root -e "CREATE DATABASE IF NOT EXISTS ruta_de_materias CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Migraciones y datos de ejemplo
php artisan migrate --force
php artisan db:seed --force
```

### 2. Frontend

```bash
cd frontend
pnpm install
cp .env.example .env   # o crea manualmente con VITE_API_URL=http://localhost:8000/api
```

---

## Iniciar el proyecto

### Backend (en una terminal)

```bash
cd backend
php artisan serve --port=8000
```

API disponible en: `http://localhost:8000/api`

### Frontend (en otra terminal)

```bash
cd frontend
pnpm dev
```

Interfaz disponible en: `http://localhost:5173`

---

## Compilar para producción

```bash
# Backend: no requiere compilación (PHP)
# Frontend:
cd frontend
pnpm build
# Los archivos generados quedan en frontend/dist/
```

---

## Contrato de la API

| Método | Ruta | Descripción |
|--------|------|-------------|
| `GET` | `/api/materias` | Todas las materias con prerrequisitos |
| `GET` | `/api/historiales/{id}` | Historial con materias aprobadas |
| `PUT` | `/api/historiales/{id}` | Actualizar materias aprobadas |
| `POST` | `/api/historiales/{id}/simulaciones` | Simular aprobación de materias |

### Ejemplo — Simular

```http
POST /api/historiales/1/simulaciones
Content-Type: application/json

{
  "seleccionadas": ["P2", "MD"]
}
```

Respuesta:
```json
{
  "datos": {
    "seleccionadas": ["P2", "MD"],
    "nuevasHabilitadas": [...],
    "totalNuevas": 3,
    "explicaciones": [...],
    "estadosDespues": [...]
  }
}
```

---

## Mapa curricular ficticio

| ID | Materia | Semestre | Prerrequisitos |
|----|---------|----------|----------------|
| P1 | Programación I | 1 | — |
| M1 | Matemáticas I | 1 | — |
| COM | Comunicación | 1 | — |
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

## Recorrido de demostración

1. Abre `http://localhost:5173`
2. El historial de demostración ya tiene **P1, M1 y COM** aprobadas.
3. Verifica que P2, MD y EST aparecen como **habilitadas**.
4. Haz clic en **"Modo simulación"**.
5. Selecciona **P2** en el mapa → pulsa **"Simular aprobación"**.
   - Resultado esperado: BD e IS se habilitan (**2 materias nuevas**).
6. Limpia la simulación → selecciona **P2** y **MD** → vuelve a simular.
   - Resultado esperado: ED, BD e IS se habilitan (**3 materias nuevas**).
7. Sal del modo simulación → marca o desmarca materias con el botón `+` / `✓`.
8. Usa **"Cargar demo"** para restaurar el historial de demostración.

---

## Estructura del proyecto

```
backend/
  app/Modulos/
    Materias/         ← Controlador, Modelo, Servicio
    Simulaciones/     ← Controlador, Solicitud, Servicio
    Historiales/      ← Controlador, Modelo, Solicitud, Servicio
  routes/api.php
  database/migrations/
  database/seeders/MapaCurricularSembrador.php

frontend/src/
  componentes/        ← TarjetaMateria, Materias, Simulador, ResumenAvance
  paginas/            ← RutaMaterias (orquestador principal)
  servicios/          ← clienteApi, materiasServicio, historialesServicio, simulacionesServicio
  hooks/              ← usarMaterias, usarSimulacion
  tipos/              ← materia.ts, simulacion.ts, historial.ts
  estilos/            ← variables.css, global.css

.bob/rules/proyecto.md
.bob/skills/validar-ruta-academica/SKILL.md
docs/especificacion.md
DESIGN.md
```
