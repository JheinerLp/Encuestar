# INFORME DE ENTREGA 2 — PROYECTO DESARROLLO DE SOFTWARE II
## SISTEMA INTEGRADO DE RADICACIÓN, RUTEO Y CONTROL DE CALIDAD DE ENCUESTAS (SIRCE CALI)

**Asignatura:** Desarrollo de Software II  
**Docente:** John Robert Causimanse  
**Institución:** Universidad del Valle  
**Fecha de Entrega 2:** 1 de diciembre de 2026  
**Alcance Funcional:** Requerimientos 5, 6, 7, 8 y 9 (y consolidación integral del sistema)  

---

## 1. OBJETIVO DE LA ENTREGA 2

En la **Entrega 2 (Sprint 2)** se completaron los requerimientos operativos, logísticos, de aseguramiento de calidad, reportería oficial en PDF y analítica gerencial del sistema **SIRCE Cali**, cerrando el ciclo completo de la operación descrita en el caso de estudio:
- **Requerimiento 5 (0.44 pts):** Visualización estática en toda la ciudad de los 8 puntos de atención (Comunas 1, 6, 7, 13, 14, 20, 21 y Comuna 17 como oficina principal).
- **Requerimiento 6 (0.44 pts):** Generación de Hoja de Ruta con carga de hasta 20 encuestas para cada encuestador y datos de control del proceso (vehículo van, punto de encuentro, horario de 7:00 a.m. a 12:30 p.m.).
- **Requerimiento 7 (0.44 pts):** Entrega matutina de la hoja de ruta por parte del usuario de ventanilla al encuestador, registro obligatorio de llamada previa (1 día antes) y diligenciamiento digital en campo eliminando los errores del formato impreso.
- **Requerimiento 8 (0.44 pts):** Módulo de generación de informes en PDF desde el Administrador (Informe Gerencial de SLA y Hojas de Ruta imprimibles).
- **Requerimiento 9 (0.44 pts):** Dashboard gerencial analítico con KPIs, gráficos interactivos y alertas tempranas del plazo institucional de 15 días.

---

## 2. METODOLOGÍA SCRUM Y SUS FASES EN LA ENTREGA 2

1. **Refinamiento del Product Backlog:**
   - Se incorporaron las observaciones de la Entrega 1: eliminación total de accesos rápidos o ayudas de prueba en producción, fortalecimiento de validaciones de entrada (celulares de 10 dígitos exactos, cédulas numéricas) y corrección de captura de veredas en zona rural.
2. **Sprint Planning (Planificación del Sprint 2):**
   - Meta del Sprint 2: *"Automatizar la programación de rutas de hasta 20 encuestas, la entrega en ventanilla, la captura digital libre de errores en campo, la auditoría de calidad (Apto/No Apto), la reportería PDF y el Dashboard gerencial"*.
3. **Daily Scrum (Sincronización Diaria):**
   - Seguimiento diario a la integración de la librería `FPDF 1.86`, la implementación de `Chart.js` en el dashboard y las validaciones cruzadas de edad de menores vs. fecha de nacimiento en el formulario de campo.
4. **Sprint Review (Revisión del Incremento Final):**
   - Demostración integral extremo a extremo (*end-to-end*): desde la radicación georreferenciada en Ventanilla, pasando por el Enrutador (hoja de ruta), entrega matutina, llamada previa y encuesta digital del Encuestador, dictamen oficial del equipo de Calidad, hasta la visualización en Dashboard y descarga de PDFs.
5. **Sprint Retrospective (Retrospectiva Final):**
   - Se comprobó que la automatización digital elimina la acumulación manual de 5 días y los 4 errores críticos del papel (barrios erróneos, edades inconsistentes de menores, preguntas en blanco y encuestas sin nombre de encuestador).

---

## 3. HISTORIAS DE USUARIO (SPRINT 2 — PUNTOS 5 AL 9)

### Requerimientos Funcionales

#### HU-05: Puntos de Atención Estáticos en Cali (Requerimiento 5 — 0.44 pts)
- **Fase Scrum:** Sprint 2 — *Done*
- **Como:** Administrador y Enrutador.
- **Quiero:** Visualizar de forma estática en el mapa de Cali los 8 puntos de atención oficiales ubicados en las comunas 1, 6, 7, 13, 14, 20, 21 y la comuna 17 (Oficina Principal).
- **Para:** Tener visibilidad permanente de la cobertura urbana de atención y las cargas operativas de cada sede.
- **Criterios de Aceptación:**
  - Los 8 puntos aparecen fijos tanto en el mapa de `modules/admin/puntos_atencion.php` como en el mapa de radicación en ventanilla.
  - La sede de la Comuna 17 se distingue visualmente como Oficina Principal y Punto de Atención.

> **[ESPACIO PARA FOTO 1]**  
> **Qué foto pegar aquí:** Captura de pantalla del módulo Puntos de Atención Estáticos (`modules/admin/puntos_atencion.php`) mostrando el mapa de Cali con los 8 marcadores fijos y el directorio lateral de sedes.

---

#### HU-06: Generación de Hoja de Ruta con Carga de hasta 20 Encuestas (Requerimiento 6 — 0.44 pts)
- **Fase Scrum:** Sprint 2 — *Done*
- **Como:** Usuario con perfil Enrutador.
- **Quiero:** Armar y generar hojas de ruta asignando hasta 20 encuestas a un encuestador específico, definiendo camioneta (Van 1 o Van 2), punto de encuentro, sede de entrega matutina y horario de salida (7:00 a.m.) y recogida obligatoria (12:30 p.m.).
- **Para:** Optimizar el desplazamiento en territorio, cumplir los horarios de seguridad y controlar la carga diaria de trabajo.
- **Criterios de Aceptación:**
  - El sistema impide generar hojas de ruta con 0 o más de 20 solicitudes seleccionadas.
  - Al guardar, las solicitudes seleccionadas cambian automáticamente de estado `radicada` a `enrutada`.

> **[ESPACIO PARA FOTO 2]**  
> **Qué foto pegar aquí:** Captura de pantalla del módulo Armar Hoja de Ruta (`modules/enrutador/crear_hoja_ruta.php`) mostrando los parámetros de control del proceso y la selección de solicitudes.

---

#### HU-07: Entrega en Ventanilla, Llamada Previa y Encuesta Digital (Requerimiento 7 — 0.44 pts)
- **Fase Scrum:** Sprint 2 — *Done*
- **Como:** Usuario de Ventanilla, Encuestador y Revisor de Calidad.
- **Quiero:** Formalizar la entrega de la hoja de ruta a la mañana siguiente en el punto de atención, registrar la llamada previa indispensable un día antes y diligenciar la encuesta digitalmente sin errores.
- **Para:** Evitar ausencias de los usuarios, erradicar errores de papel y permitir que el equipo de calidad emita el dictamen oficial (`Apto` / `No Apto`).
- **Criterios de Aceptación:**
  - En `modules/ventanilla/entrega_hojas.php`, ventanilla registra la entrega de la hoja y las solicitudes pasan a `en_campo`.
  - En `modules/encuestador/mi_hoja_ruta.php`, el encuestador registra la llamada telefónica de confirmación y accede a `diligenciar.php`.
  - `diligenciar.php` calcula automáticamente la edad del menor a partir de su fecha de nacimiento (rechazando fechas futuras o >= 18 años), exige todas las preguntas y vincula automáticamente el nombre del encuestador autenticado.
  - En `modules/calidad/revision.php` y `evaluar.php`, el equipo de calidad verifica los 4 criterios y publica el resultado oficial `Apto` o `No Apto`.

> **[ESPACIO PARA FOTO 3]**  
> **Qué foto pegar aquí:** Captura de pantalla de la Entrega Matutina de Hojas de Ruta en Ventanilla (`modules/ventanilla/entrega_hojas.php`).

> **[ESPACIO PARA FOTO 4]**  
> **Qué foto pegar aquí:** Captura de pantalla de Mi Hoja de Ruta del Encuestador (`modules/encuestador/mi_hoja_ruta.php`) y del formulario digital (`modules/encuestador/diligenciar.php`) mostrando el cálculo automático de edad del menor.

> **[ESPACIO PARA FOTO 5]**  
> **Qué foto pegar aquí:** Captura de pantalla de la Mesa de Control de Calidad (`modules/calidad/revision.php` o `evaluar.php`) mostrando la verificación de criterios y emisión de dictamen `APTO` / `NO APTO`.

---

#### HU-08: Módulo de Generación de Informes en PDF (Requerimiento 8 — 0.44 pts)
- **Fase Scrum:** Sprint 2 — *Done*
- **Como:** Administrador del sistema.
- **Quiero:** Generar y descargar informes oficiales en formato PDF desde el módulo de administración.
- **Para:** Contar con reportes formales de cumplimiento de la política de 15 días y hojas de ruta imprimibles para auditoría y operación.
- **Criterios de Aceptación:**
  - Generación de PDF vectorizado con librería `FPDF 1.86` desde `modules/admin/reportes_pdf.php`.
  - Incluye Informe Gerencial de Cumplimiento SLA (15 días) y formato oficial de Hoja de Ruta para campo.

> **[ESPACIO PARA FOTO 6]**  
> **Qué foto pegar aquí:** Captura de pantalla del Informe Gerencial de SLA en PDF generado y abierto en el navegador (`modules/admin/reportes_pdf.php?tipo=sla_gerencial`).

---

#### HU-09: Dashboard Gerencial Analítico (Requerimiento 9 — 0.44 pts)
- **Fase Scrum:** Sprint 2 — *Done*
- **Como:** Administrador / Gerencia.
- **Quiero:** Visualizar un Dashboard con indicadores clave (KPIs), gráficos estadísticos y alertas tempranas de vencimiento.
- **Para:** Tomar decisiones oportunas sobre la operación, evitar demandas por vencimiento de los 15 días y balancear la carga entre puntos de atención.
- **Criterios de Aceptación:**
  - KPIs de Total Solicitudes, % de Cumplimiento SLA (15 días), Solicitudes en Proceso y Dictámenes Oficiales (`Apto` / `No Apto`).
  - Gráficos interactivos con `Chart.js` (Embudo del Proceso, Demanda por Comuna, Carga en Sedes Estáticas).
  - Tabla de alertas críticas para solicitudes con 10 o más días transcurridos sin dictamen final.

> **[ESPACIO PARA FOTO 7]**  
> **Qué foto pegar aquí:** Captura de pantalla completa del Dashboard Gerencial (`modules/admin/dashboard.php`) mostrando los KPIs, los 3 gráficos de Chart.js, el semáforo SLA y la tabla de alertas críticas.

---

### Requerimientos No Funcionales (Sprint 2)
- **RNF-04 (Portabilidad de Documentos):** Generación de PDFs 100% en PHP nativo (`FPDF`) sin requerir programas externos instalados en el servidor.
- **RNF-05 (Validación Estricta de Datos):** Bloqueo de entradas fuera de rango (celulares restringidos estrictamente a 10 dígitos numéricos iniciando en `3`, cédulas de 6 a 12 dígitos, carga máxima de 20 visitas por ruta).
- **RNF-06 (Seguridad en Producción):** Eliminación de accesos directos o botones de inicio rápido de pruebas; autenticación obligatoria por credenciales cifradas.

---

## 4. DEFINICIÓN DE TECNOLOGÍAS UTILIZADAS (CONSOLIDADO)

| Tecnología | ¿En qué se utilizó? | ¿Cómo se utilizó? | ¿Por qué se eligió? | Resultados obtenidos |
|---|---|---|---|---|
| **PHP 8.2 + PDO** | Backend completo y APIs internas de los 5 perfiles. | Programación modular con consultas preparadas y transacciones SQL (`beginTransaction`/`commit`). | Estándar solicitado por la entidad, seguro frente a SQL Injection y de alto desempeño. | Cero inconsistencias entre tablas relacionadas al crear rutas o emitir dictámenes. |
| **MySQL / MariaDB** | Almacenamiento relacional de toda la operación. | 8 tablas normalizadas en 3FN con llaves foráneas y vistas agregadas. | Cumple especificación del proyecto (MySQL/PostgreSQL/Oracle). | Integridad total de la trazabilidad desde radicación hasta calidad. |
| **HTML5 / CSS3 / Bootstrap 5** | Interfaz web RIA institucional y responsiva. | Estilos corporativos sobrios en `assets/css/styles.css` y componentes Bootstrap. | Ofrece experiencia clara y profesional sin apariencia genérica ni sobrecargada. | Navegación intuitiva para los 5 roles operativos. |
| **Leaflet.js + OpenStreetMap** | Georreferenciación de predios y sedes estáticas. | Mapas interactivos en Ventanilla y Administración. | Solución cartográfica libre, ligera y precisa para Santiago de Cali. | Ubicación exacta de las 8 sedes y de cada domicilio solicitado. |
| **Chart.js 4.4** | Analítica visual en el Dashboard Gerencial. | Renderizado en Canvas HTML5 de gráficos tipo *doughnut* y barras. | Ligero, reactivo y compatible con todos los navegadores modernos. | Lectura inmediata de cuellos de botella por comuna y sede. |
| **FPDF 1.86** | Generación de informes oficiales en PDF. | Clase extendida `PDFInstitucional` con encabezados, tablas y firmas. | Librería madura en PHP puro sin dependencias externas. | Informes SLA y hojas de ruta listos para impresión y archivo jurídico. |

---

## 5. DISEÑO Y MODELO DE LA BASE DE DATOS (COMPLETO 3FN)

### Diagrama Entidad-Relación Completo

```
+-------------------+       1:N       +-------------------+       1:N       +---------------------+
|  puntos_atencion  | ─────────────── |     usuarios      | ─────────────── |     solicitudes     |
| (8 Sedes Cali)    |                 | (5 Perfiles RBAC) |                 | (SLA 15 Días + GPS) |
+-------------------+                 +-------------------+                 +---------------------+
          │                                     │                                      │
          │ 1:N                                 │ 1:N                                  │ 1:N
          ▼                                     ▼                                      ▼
+-------------------+       1:N       +-------------------+       1:1       +---------------------+
|    hojas_ruta     | ─────────────── |  hoja_ruta_items  | ◄────────────── |      encuestas      |
| (Carga 20 + Vans) |                 | (Orden + Llamada) |                 | (Validación Menores)|
+-------------------+                 +-------------------+                 +---------------------+
                                                                                       │
                                                                                       │ 1:1
                                                                                       ▼
                                                                            +---------------------+
                                                                            | revisiones_calidad  |
                                                                            | (Apto / No Apto)    |
                                                                            +---------------------+
```

### Explicación de las 8 Tablas Definidas
1. **`puntos_atencion`:** Sedes estáticas en las comunas 1, 6, 7, 13, 14, 20, 21 y 17 (Principal).
2. **`usuarios`:** Personal del sistema con los 5 perfiles (`administrador`, `ventanilla`, `enrutador`, `encuestador`, `calidad`), cédula, teléfono de 10 dígitos y sede asignada.
3. **`solicitudes`:** Solicitudes ciudadanas radicadas con barrio oficial, comuna/corregimiento, dirección, celular de 10 dígitos, coordenadas GPS, fecha límite de 15 días y estado del ciclo de vida.
4. **`hojas_ruta`:** Programación logística de campo (código, encuestador, sede de entrega, vehículo van, punto de encuentro, horario 7:00 a.m.–12:30 p.m., total de encuestas hasta 20).
5. **`hoja_ruta_items`:** Detalle ordenado de visitas dentro de una hoja de ruta, incluyendo confirmación de la llamada previa (1 día antes) y resultado de visita.
6. **`encuestas`:** Registro digital diligenciado en campo con composición del hogar, verificación matemática de edad de menores, ingresos, vivienda, servicios, firma y vinculación del encuestador.
7. **`revisiones_calidad`:** Evaluación del equipo de 5 revisores sobre los 4 criterios de consistencia y dictamen oficial (`apto` / `no_apto`) con justificación técnica.
8. **`bitacora_eventos`:** Trazabilidad forense de todas las operaciones realizadas por los usuarios.

> **[ESPACIO PARA FOTO 8]**  
> **Qué foto pegar aquí:** Captura de pantalla de phpMyAdmin mostrando las 8 tablas creadas en la base de datos `encuesta_db` con sus respectivos conteos de registros.

---

## 6. INFORME DE HERRAMIENTAS DEVOPS (IC, EC Y DC)

El flujo DevOps del proyecto cubre **Integración Continua (IC)**, **Entrega Continua (EC)** y **Despliegue Continuo (DC)**:

| Herramienta | ¿En qué se utilizó? | ¿Cómo se utilizó? | ¿Por qué se utilizó? | Resultados obtenidos |
|---|---|---|---|---|
| **Git** | Control de versiones distribuido. | Flujo **GitFlow** con ramas `main`, `develop` y `feature/*`; fusión final verificada sin conflictos. | Garantiza historial auditable y colaboración segura entre integrantes. | Código versionado y limpio (`working tree clean`). |
| **GitHub Actions** | Pipeline automatizado de **IC / EC**. | Workflow `.github/workflows/ci.yml` activado en `push`/`pull_request` a `main` y `develop`. | Automatiza pruebas de sintaxis (`php -l`), migración SQL y validación de conexión a BD. | Detección temprana de fallos antes de integrar cambios a `main`. |
| **Docker** | Empaquetamiento y **DC (Despliegue Continuo)**. | `docs/Dockerfile` con imagen `php:8.2-apache` y configuración lista para despliegue en contenedor. | Elimina inconsistencias entre entorno de desarrollo (XAMPP) y producción. | Imagen `sirce-cali:latest` compilada en el job `docker-build` del pipeline. |
| **Jira** | Gestión de proyectos ágiles Scrum. | Tablero Kanban/Scrum con Backlog completo (HU-01 a HU-09), asignación de responsables y seguimiento de velocidad del Sprint 2. | Centraliza la planificación de tareas y el cumplimiento de fechas de entrega. | Trazabilidad del 100% de las historias de usuario cerradas. |

---

## 7. BITÁCORAS DE HERRAMIENTAS DEVOPS (ENTREGA 2)

### Bitácora 1: Control de Versiones con Git (Sprint 2 y Cierre)
| Etapa | Comando / Acción | Detalle |
|---|---|---|
| Desarrollo HU-05/06 | `git commit` sobre `develop` | Implementación de sedes estáticas y módulo de creación de hojas de ruta (carga 20). |
| Desarrollo HU-07 | `git commit` sobre `develop` | Entrega matutina en ventanilla, llamada previa, captura digital y mesa de calidad. |
| Desarrollo HU-08/09 | `git commit` sobre `develop` | Generación de reportes PDF con FPDF y Dashboard gerencial con Chart.js. |
| Endurecimiento | `git commit` sobre `main` | Eliminación de accesos demo, validación estricta de celular (10 dígitos) y resolución de merges. |

### Bitácora 2: Pipeline CI/CD en GitHub Actions y Docker
| Job / Paso | Herramienta | Acción Verificada | Estado |
|---|---|---|---|
| `build-and-test` / Lint | PHP 8.2 CLI | Verificación de sintaxis (`php -l`) en todos los módulos PHP. | **Exitoso** |
| `build-and-test` / BD | MySQL 8.0 Service | Importación limpia de `database/schema.sql` y `database/seed.sql`. | **Exitoso** |
| `build-and-test` / PDO | Script PHP CLI | Prueba de conexión PDO contra `encuesta_db` y conteo de tablas. | **Exitoso** |
| `docker-build` | Docker Buildx | Construcción de imagen `sirce-cali:latest` usando `docs/Dockerfile`. | **Exitoso** |

> **[ESPACIO PARA FOTO 9]**  
> **Qué foto pegar aquí:** Captura de pantalla del tablero Jira del Sprint 2 (HU-05 a HU-09 completadas) o gráfico *Burndown Chart*.

> **[ESPACIO PARA FOTO 10]**  
> **Qué foto pegar aquí:** Captura de pantalla de `git log --oneline` o del pipeline CI/CD ejecutado exitosamente.

---

## 8. INFORME DE PRUEBAS REALIZADAS (ENTREGA 2 Y SISTEMA INTEGRAL)

Se ejecutaron pruebas funcionales, de validación de datos, de seguridad y de generación de reportes sobre el entorno real en Apache + MariaDB:

| ID Prueba | Módulo / Escenario | Acción Realizada | Resultado Esperado | Resultado Obtenido |
|---|---|---|---|---|
| **CP-07** | Seguridad y Login limpio | Acceso a `modules/auth/login.php` y verificación de eliminación de `switch_role.php`. | Solo permite ingreso mediante usuario y contraseña válidos; sin botones demo. | **Aprobado**. |
| **CP-08** | Validación estricta de celular | Envío de celular con 12 dígitos (`315789123456`) en `radicar.php`. | Rechazo inmediato con mensaje exigiendo exactamente 10 dígitos iniciando en 3. | **Aprobado**. |
| **CP-09** | Carga máxima Hoja de Ruta | Selección de solicitudes en `crear_hoja_ruta.php` (límite 20). | Permite hasta 20 encuestas y bloquea el envío si es 0 o mayor a 20. | **Aprobado**. |
| **CP-10** | Entrega matutina en sede | Registro de entrega en `entrega_hojas.php`. | Hoja pasa a `entregada_a_encuestador` y sus solicitudes a `en_campo`. | **Aprobado**. |
| **CP-11** | Consistencia de menores | Ingreso de fecha de nacimiento en `diligenciar.php`. | Calcula edad exacta y bloquea fechas futuras o >= 18 años. | **Aprobado**. |
| **CP-12** | Dictamen de Calidad | Evaluación de los 4 criterios en `evaluar.php` y emisión de `APTO`. | Solicitud pasa a `aprobada_apto` con registro de auditor y fecha. | **Aprobado**. |
| **CP-13** | Generación de PDFs | Descarga de `reportes_pdf.php?tipo=sla_gerencial` y `tipo=hoja_ruta&id=1`. | Respuesta HTTP 200 con `Content-Type: application/pdf` válido y legible. | **Aprobado (3.5 KB / 3.0 KB)**. |
| **CP-14** | Dashboard Gerencial | Carga de `modules/admin/dashboard.php` tras iniciar sesión como `admin`. | Renderizado de KPIs, 3 gráficos Chart.js y tabla de alertas SLA. | **Aprobado (HTTP 200)**. |

---

## 9. CONCLUSIONES

1. **Cumplimiento Normativo (SLA 15 Días):** La digitalización completa desde la ventanilla hasta la mesa de calidad elimina la acumulación semanal manual y reduce los tiempos de asignación a menos de 24 horas, atacando directamente la causa del 30% histórico de encuestas vencidas.
2. **Calidad de Datos y Cero Errores de Papel:** El catálogo cerrado de comunas/barrios de Cali, la georreferenciación obligatoria, la validación estricta de teléfonos celulares de 10 dígitos, el cálculo automático de edad de menores y la vinculación automática del encuestador erradican los errores humanos documentados.
3. **Sistema Listo para Producción:** Se removieron todos los atajos de prueba y accesos rápidos, quedando el sistema asegurado bajo autenticación real, control de acceso por roles (RBAC) y trazabilidad completa en bitácora.
