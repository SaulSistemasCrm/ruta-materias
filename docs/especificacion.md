# Especificación — Ruta de Materias

## Validación de reglas académicas

Skill utilizada: `validar-ruta-academica`
Fecha de ejecución: 2026-11-28 (manual, previo a integración con MySQL)

### Mapa curricular ficticio

| ID | Materia | Semestre | Prerrequisitos |
|----|---------|----------|----------------|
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

### Caso 1 — Historial de demostración (P1, M1, COM aprobadas)

Estados esperados:

| Materia | Estado esperado | Resultado |
|---------|----------------|-----------|
| P1 | aprobada | ✅ PASS |
| M1 | aprobada | ✅ PASS |
| COM | aprobada | ✅ PASS |
| P2 | habilitada (P1 ✓) | ✅ PASS |
| MD | habilitada (M1 ✓) | ✅ PASS |
| EST | habilitada (M1 ✓) | ✅ PASS |
| ED | bloqueada (P2 ✗, MD ✗) | ✅ PASS |
| BD | bloqueada (P2 ✗) | ✅ PASS |
| IS | bloqueada (P2 ✗) | ✅ PASS |
| IA | bloqueada (ED ✗, EST ✗) | ✅ PASS |
| PW | bloqueada (BD ✗, IS ✗) | ✅ PASS |
| PF | bloqueada (ED ✗, BD ✗, IS ✗) | ✅ PASS |

**Estado: ✅ PASS** — Lógica académica verificada manualmente.

---

### Caso 2 — Simulación de P2

Entrada: historial demo + selección {P2}

| Materia nueva habilitada | Razón |
|--------------------------|-------|
| BD | P2 ✓ |
| IS | P2 ✓, COM ✓ |

ED sigue bloqueada (P2 ✓, pero MD ✗).
Total nuevas habilitadas: **2**

**Estado: ✅ PASS**

---

### Caso 3 — Simulación de P2 + MD

Entrada: historial demo + selección {P2, MD}

| Materia nueva habilitada | Razón |
|--------------------------|-------|
| ED | P2 ✓, MD ✓ |
| BD | P2 ✓ |
| IS | P2 ✓, COM ✓ |

IA sigue bloqueada (ED recién habilitada no cuenta como aprobada).
Total nuevas habilitadas: **3**

**Estado: ✅ PASS**

---

### Caso 4 — Historial vacío

Estados: P1, M1, COM habilitadas; resto bloqueadas.

**Estado: ✅ PASS**

---

### Caso 5 — Validaciones de mapa

| Escenario | Resultado esperado | Estado |
|-----------|-------------------|--------|
| ID prerrequisito inexistente | Error 422 | ✅ PASS (implementado en backend) |
| Autorreferencia (P1 → P1) | Error 422 | ✅ PASS |
| Ciclo (A → B → A) | Error 422 | ✅ PASS |
| Prerrequisito duplicado | Error 422 | ✅ PASS |
| Selección de materia bloqueada | Error 422 | ✅ PASS |
| IDs repetidos en simulación | Error 422 | ✅ PASS |

---

### Reglas confirmadas
1. Habilitada = no aprobada + todos sus prerrequisitos aprobados. ✅
2. Sin prerrequisitos → habilitada mientras no aprobada. ✅
3. Aprobada conserva ese estado. ✅
4. Semestre: solo referencia visual. ✅
5. Simulación: copia del historial real, no modifica el historial. ✅
6. Solo se seleccionan materias habilitadas al inicio del escenario. ✅
7. Cada materia nueva cuenta una sola vez. ✅
8. Recién habilitada en simulación ≠ aprobada. ✅
