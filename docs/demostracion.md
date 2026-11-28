# Demostración — Ruta de Materias

## Recorrido completo

### Requisitos para la demo
- Backend corriendo en `http://localhost:8000`
- Frontend corriendo en `http://localhost:5173`
- Base de datos `ruta_de_materias` con datos sembrados

### Paso 1 — Revisar el estado inicial

Abrir `http://localhost:5173`.

El historial de demostración tiene **P1, M1 y COM** aprobadas (marcadas en verde).

Estados esperados en el mapa:
- ✓ Aprobadas (verde): P1, M1, COM
- ◉ Habilitadas por prerrequisitos (azul): P2, MD, EST
- ✕ Bloqueadas (gris): ED, BD, IS, IA, PW, PF

### Paso 2 — Marcar/desmarcar manualmente

- Hacer clic en el botón `+` de una materia habilitada → queda aprobada.
- El cambio se guarda automáticamente en MySQL.
- Hacer clic en `✓` de una materia aprobada → la desmarca.
- Verificar que las materias dependientes se reajustan.

### Paso 3 — Modo simulación: P2

1. Hacer clic en **"Modo simulación"** (barra superior).
2. En el mapa aparece el botón **"Simular"** en cada materia habilitada.
3. Seleccionar **P2** → el botón cambia a "✓ Seleccionada".
4. En el panel lateral, hacer clic en **"Simular aprobación"**.

Resultado esperado:
- **2 materias nuevas habilitadas**: BD, IS
- ED sigue bloqueada (falta MD)

### Paso 4 — Modo simulación: P2 + MD

1. Limpiar simulación.
2. Seleccionar **P2** y **MD**.
3. Simular aprobación.

Resultado esperado:
- **3 materias nuevas habilitadas**: ED, BD, IS
- IA sigue bloqueada (ED recién habilitada ≠ aprobada)

### Paso 5 — Verificar separación simulación/historial

Salir del modo simulación. El mapa vuelve al estado del historial real
(sin las materias simuladas aprobadas).

### Paso 6 — Restaurar demo

Hacer clic en **"Cargar demo"** para restablecer P1, M1, COM como aprobadas.

---

## Validaciones de la API

Probadas con `curl` o PowerShell:

```powershell
# Selección inválida (materia bloqueada ED)
Invoke-RestMethod -Uri "http://localhost:8000/api/historiales/1/simulaciones" `
  -Method POST -ContentType "application/json" `
  -Body '{"seleccionadas":["ED"]}'
# → 422 Unprocessable Content

# IDs repetidos
Invoke-RestMethod -Uri "http://localhost:8000/api/historiales/1/simulaciones" `
  -Method POST -ContentType "application/json" `
  -Body '{"seleccionadas":["P2","P2"]}'
# → 422 Unprocessable Content
```

---

## Resultados de pruebas de aceptación

| Escenario | Resultado esperado | Estado |
|-----------|-------------------|--------|
| Historial demo (P1, M1, COM) | P2, MD, EST habilitadas | ✅ PASS |
| Simular P2 | BD, IS nuevas (2 total) | ✅ PASS |
| Simular P2 + MD | ED, BD, IS nuevas (3 total) | ✅ PASS |
| Historial vacío | 0 aprobadas | ✅ PASS |
| Selección bloqueada | Error 422 | ✅ PASS |
| IDs repetidos | Error 422 | ✅ PASS |
| Guardar y recuperar historial | Persistencia MySQL | ✅ PASS |
| Simulación no modifica historial | Separación correcta | ✅ PASS |
