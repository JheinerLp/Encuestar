# INFORME DE ENTREGA 1 — PROYECTO DESARROLLO DE SOFTWARE II
## SISTEMA INTEGRADO DE RADICACIÓN, RUTEO Y CONTROL DE CALIDAD DE ENCUESTAS (SIRCE CALI)

**Asignatura:** Desarrollo de Software II  
**Docente:** John Robert Causimanse  
**Institución:** Universidad del Valle  
**Fecha de Entrega 1:** 10 de noviembre de 2026  
**Alcance Funcional:** Requerimientos 1, 2, 3 y 4  

---

## 1. CONTEXTO OPERATIVO Y ALCANCE DE LA ENTREGA 1

La empresa encuestadora opera en la ciudad de Santiago de Cali (zonas urbanas y rurales) bajo una política institucional estricta que obliga a dar respuesta a las solicitudes de los ciudadanos en un **plazo máximo de 15 días calendario**. La radicación manual en hojas de cálculo compartidas y la acumulación semanal de solicitudes venían generando un **30% de incumplimiento en los tiempos de respuesta**, además de errores frecuentes de asignación territorial (barrios asignados a comunas erróneas o municipios vecinos).

En esta **Entrega 1 (Sprint 1)** se construyó la base arquitectónica, la base de datos relacional y los módulos correspondientes a los **puntos 1, 2, 3 y 4**:
1. Login de usuarios con control de acceso para los 5 perfiles (`administrador`, `ventanilla`, `encuestador`, `calidad`, `enrutador`).
2. Módulo de Ventanilla para radicación presencial con división sectorial oficial de Cali (barrios, comunas 1–22 y 15 corregimientos).
3. Georreferenciación interactiva en mapa de cada solicitud radicada.
4. Bitácora diaria consolidada para el perfil Enrutador con control de plazos (SLA 15 días).

---

## 2. METODOLOGÍA SCRUM Y SUS FASES EN LA ENTREGA 1

El desarrollo se ejecutó bajo el marco ágil **Scrum**, organizando el trabajo en iteraciones cortas (*Sprints*) con entregables funcionales verificables:

1. **Inicio y Product Backlog:**
   - Levantamiento de requerimientos a partir del documento operativo del cliente.
   - Priorización de los 4 primeros requerimientos críticos (autenticación, radicación territorial, georreferenciación y bitácora diaria) para el Sprint 1.
2. **Sprint Planning (Planificación del Sprint 1):**
   - Definición de la meta del Sprint (*Sprint Goal*): *"Permitir que los puntos de atención radiquen solicitudes georreferenciadas con división sectorial válida de Cali y que el enrutador las visualice en tiempo real en una bitácora diaria"*.
   - Estimación de esfuerzo en Story Points (SP) mediante *Planning Poker* y desglose en tareas técnicas (BD, Backend PHP, Frontend/Leaflet).
3. **Daily Scrum (Sincronización Diaria):**
   - Reuniones diarias de 15 minutos revisando: avance del día anterior, objetivo del día y bloqueos (por ejemplo, estructuración del catálogo oficial de comunas y barrios de Cali en `config/cali_geodata.php`).
4. **Sprint Review (Revisión del Incremento):**
   - Demostración funcional en entorno local XAMPP (`http://localhost/Encuesta/`) validando los 5 perfiles de acceso, la radicación con validaciones estrictas de celular (10 dígitos) y la captura de coordenadas GPS en el mapa.
5. **Sprint Retrospective (Retrospectiva):**
   - Lecciones aprendidas: se identificó la necesidad de validar en frontend y backend el formato exacto de celular colombiano (10 dígitos iniciando en 3) y separar el selector urbano (Comuna/Barrio) del rural (Corregimiento/Vereda).

---

## 3. HISTORIAS DE USUARIO (REQUERIMIENTOS FUNCIONALES Y NO FUNCIONALES)

### Requerimientos Funcionales (Sprint 1)

#### HU-01: Autenticación y Validación de Perfiles (Requerimiento 1 — 0.44 pts)
- **Fase Scrum:** Sprint 1 — *Done*
- **Como:** Colaborador de la empresa encuestadora.
- **Quiero:** Iniciar sesión mediante usuario y contraseña institucionales validados contra la base de datos.
- **Para:** Acceder exclusivamente a las vistas y funciones autorizadas para mi perfil (`administrador`, `ventanilla`, `encuestador`, `calidad` o `enrutador`).
- **Criterios de Aceptación:**
  - Las contraseñas se almacenan cifradas con `BCRYPT`.
  - Cada módulo verifica el rol activo en sesión mediante `requireRole()` en `includes/auth.php`.
  - Cada inicio y cierre de sesión queda registrado en `bitacora_eventos`.

> **[ESPACIO PARA FOTO 1]**  
> **Qué foto pegar aquí:** Captura de pantalla de la interfaz de inicio de sesión (`http://localhost/Encuesta/modules/auth/login.php`) mostrando el formulario limpio de usuario y contraseña institucional.

---

#### HU-02: Atención en Ventanilla y División Sectorial de Cali (Requerimiento 2 — 0.44 pts)
- **Fase Scrum:** Sprint 1 — *Done*
- **Como:** Usuario con perfil de Ventanilla.
- **Quiero:** Registrar los datos del ciudadano solicitante (nombres, apellidos, documento, número de celular de 10 dígitos, dirección, comuna/barrio o corregimiento).
- **Para:** Garantizar que todas las solicitudes queden radicadas con la división sectorial oficial de Santiago de Cali y comience el conteo del plazo máximo de 15 días calendario.
- **Criterios de Aceptación:**
  - Selector dinámico de Comunas (1 a 22) que carga únicamente los barrios oficiales pertenecientes a esa comuna, evitando errores con municipios vecinos.
  - Opción de Zona Rural con los 15 corregimientos oficiales de Cali.
  - Validación estricta de celular de exactamente 10 dígitos numéricos iniciando en `3` (`^3[0-9]{9}$`).
  - Generación automática de número de radicado (`SOL-YYYY-XXXX`) y cálculo de `fecha_limite_15dias`.

> **[ESPACIO PARA FOTO 2]**  
> **Qué foto pegar aquí:** Captura de pantalla del formulario de radicación en Ventanilla (`modules/ventanilla/radicar.php`) diligenciado con los datos del solicitante, comuna y barrio oficial de Cali.

---

#### HU-03: Georreferenciación de Solicitudes (Requerimiento 3 — 1.00 pts)
- **Fase Scrum:** Sprint 1 — *Done*
- **Como:** Usuario de Ventanilla.
- **Quiero:** Georreferenciar cada solicitud de encuesta ubicando un marcador sobre el mapa de Santiago de Cali.
- **Para:** Almacenar las coordenadas exactas (`latitud`, `longitud` WGS84) del domicilio y facilitar la ubicación precisa del encuestador.
- **Criterios de Aceptación:**
  - Mapa interactivo centrado en Cali con Leaflet.js y OpenStreetMap.
  - Al seleccionar una comuna o corregimiento, el mapa se centra automáticamente en el sector.
  - El usuario puede hacer clic o arrastrar el marcador rojo para fijar el punto exacto y actualizar los campos de latitud y longitud.

> **[ESPACIO PARA FOTO 3]**  
> **Qué foto pegar aquí:** Captura de pantalla del mapa interactivo de georreferenciación en `modules/ventanilla/radicar.php` mostrando el marcador rojo fijado en el predio, los puntos azules de las sedes y las coordenadas GPS capturadas.

---

#### HU-04: Bitácora Diaria para el Perfil Enrutador (Requerimiento 4 — 0.44 pts)
- **Fase Scrum:** Sprint 1 — *Done*
- **Como:** Usuario con perfil Enrutador.
- **Quiero:** Consultar una bitácora consolidada con todas las solicitudes generadas en el día desde todos los puntos de atención.
- **Para:** Monitorear la demanda diaria, el estado del plazo de 15 días (semáforo SLA) y preparar la asignación de rutas sin esperas innecesarias.
- **Criterios de Aceptación:**
  - Filtros por fecha de radicación, punto de atención emisor y estado operativo.
  - Tarjetas resumen con total del día, pendientes de ruteo, enrutadas y distribución urbana/rural.
  - Visualización de coordenadas geográficas y semáforo de días restantes del SLA.

> **[ESPACIO PARA FOTO 4]**  
> **Qué foto pegar aquí:** Captura de pantalla de la Bitácora Diaria del Enrutador (`modules/enrutador/bitacora.php`) mostrando los indicadores diarios y la tabla consolidada de solicitudes con sus etiquetas SLA.

---

### Requerimientos No Funcionales (Sprint 1)
- **RNF-01 (Seguridad):** Uso obligatorio de PDO con sentencias preparadas contra inyección SQL, escape de salidas HTML (`htmlspecialchars`), y hashing `BCRYPT` para contraseñas.
- **RNF-02 (Usabilidad e Interfaz RIA):** Interfaz web responsiva, sobria e institucional (HTML5, CSS3, Bootstrap 5, Leaflet.js) adaptable a pantallas de escritorio y tabletas.
- **RNF-03 (Integridad Referencial):** Base de datos en Tercera Forma Normal (3FN) con llaves foráneas y codificación `utf8mb4_unicode_ci`.

---

## 4. DEFINICIÓN DE TECNOLOGÍAS UTILIZADAS (¿EN QUÉ?, ¿CÓMO?, ¿POR QUÉ? Y RESULTADOS)

| Tecnología | ¿En qué se utilizó? | ¿Cómo se utilizó? | ¿Por qué se eligió? | Resultados de su uso |
|---|---|---|---|---|
| **PHP 8.2** | Lógica de negocio, control de sesiones, autenticación y endpoints web. | Estructurado de forma modular (`config/`, `includes/`, `modules/`) con tipado estricto y PDO. | Requisito explícito de la empresa; alta compatibilidad con servidores Apache/XAMPP y rápido despliegue. | Sistema estable, modular y libre de errores de sintaxis en los 24 archivos PHP. |
| **MySQL / MariaDB 10.4** | Persistencia relacional de usuarios, sedes, solicitudes, rutas, encuestas y auditoría. | Esquema DDL en `database/schema.sql` con motor InnoDB y relaciones 1:N / 1:1. | Manejador requerido por el proyecto; garantiza transacciones ACID e integridad referencial. | Consultas rápidas, cero duplicidad de radicados y trazabilidad completa. |
| **HTML5 / CSS3 / Bootstrap 5** | Maquetación, formularios, tablas responsivas y diseño visual institucional. | Hojas de estilo propias (`assets/css/styles.css`) combinadas con componentes Bootstrap 5.3.3. | Permite construir una interfaz limpia, profesional y sobria orientada a gestión municipal. | Reducción de errores de digitación gracias a controles claros y retroalimentación visual. |
| **Leaflet.js + OpenStreetMap** | Georreferenciación de solicitudes y visualización cartográfica de Cali. | Integración JavaScript en `radicar.php` y `solicitudes.php` con pines interactivos. | Alternativa abierta, liviana, sin costos de licencia y con excelente precisión urbana en Cali. | Captura exacta de latitud/longitud en cada solicitud radicada. |

---

## 5. DISEÑO Y MODELO DE BASE DE DATOS (ENTREGA 1)

El modelo relacional se diseñó en **Tercera Forma Normal (3FN)** en `database/schema.sql`.

### Diagrama Entidad-Relación (Núcleo Entrega 1 y Proyección)

```
+-------------------+       1:N       +-------------------+       1:N       +---------------------+
|  puntos_atencion  | ─────────────── |     usuarios      | ─────────────── |     solicitudes     |
| (8 Sedes Cali)    |                 | (5 Perfiles RBAC) |                 | (SLA 15 Días + GPS) |
+-------------------+                 +-------------------+                 +---------------------+
          │                                                                          │
          │ 1:N                                                                      │ 1:N
          ▼                                                                          ▼
+-------------------+       1:N       +-------------------+                 +---------------------+
|    hojas_ruta     | ─────────────── |  hoja_ruta_items  |                 |  bitacora_eventos   |
+-------------------+                 +-------------------+                 +---------------------+
```

> **[ESPACIO PARA FOTO 5]**  
> **Qué foto pegar aquí:** Captura de pantalla del Diagrama Entidad-Relación generado desde phpMyAdmin (Diseñador) o MySQL Workbench mostrando las tablas de `encuesta_db` y sus relaciones.

### Explicación de Tablas Definidas (Núcleo Entrega 1)
1. **`puntos_atencion`:** Almacena las sedes físicas estáticas ubicadas en Cali (Comunas 1, 6, 7, 13, 14, 20, 21 y Oficina Principal en Comuna 17) con código, dirección, teléfono y coordenadas GPS.
2. **`usuarios`:** Gestiona los colaboradores del sistema, su cédula, credenciales (`username`, `password_hash`), rol (`administrador`, `ventanilla`, `encuestador`, `calidad`, `enrutador`), sede asignada y antigüedad.
3. **`solicitudes`:** Registra cada solicitud presencial con su `numero_radicado` único, datos personales, celular de 10 dígitos, división territorial (`zona_tipo`, `comuna`, `corregimiento`, `barrio`, `direccion`), georreferenciación (`latitud`, `longitud`), `fecha_radicacion`, `fecha_limite_15dias` y `estado`.
4. **`bitacora_eventos`:** Registra la auditoría de acciones críticas (inicios de sesión, radicaciones, etc.) con usuario, rol, módulo, detalle, IP y marca de tiempo.

---

## 6. INFORME DE HERRAMIENTAS DEVOPS (IC, EC Y DESPLIEGUES)

| Herramienta | ¿En qué se utilizó? | ¿Cómo se utilizó? | ¿Por qué se utilizó? | Resultados obtenidos |
|---|---|---|---|---|
| **Git** | Control de versiones del código fuente y documentación. | Repositorio local con estrategia de ramas (`main`, `develop`, `feature/*`) y commits semánticos. | Permite trazabilidad de cambios, trabajo en equipo (2–3 estudiantes) y rollback seguro. | Historial limpio de avances por cada historia de usuario del Sprint 1. |
| **GitHub Actions** | Integración Continua (IC) automatizada. | Archivo `.github/workflows/ci.yml` que ejecuta `php -l`, levanta MySQL 8.0, carga `schema.sql`/`seed.sql` y valida conexión PDO. | Detecta errores de sintaxis o fallos de migración SQL automáticamente en cada `push` o `pull request`. | Validación continua del 100% de los archivos PHP y scripts SQL. |
| **Docker** | Contenedorización y estandarización del despliegue. | Archivo `docs/Dockerfile` basado en `php:8.2-apache` con extensiones `pdo_mysql`, `mysqli` y `gd`. | Garantiza que la aplicación corra de manera idéntica en cualquier máquina o servidor sin depender de configuraciones manuales. | Imagen `sirce-cali:latest` lista para construcción y despliegue. |
| **Jira** | Gestión ágil del tablero Scrum y seguimiento de Sprints. | Creación del Backlog, estimación de HU-01 a HU-04 en Story Points y seguimiento en tablero (*To Do*, *In Progress*, *Done*). | Visibiliza el avance real del equipo y el cumplimiento de la meta del Sprint 1. | Control ordenado del progreso y cierre oportuno del Sprint 1. |

> **[ESPACIO PARA FOTO 6]**  
> **Qué foto pegar aquí:** Captura de pantalla del tablero Scrum en Jira mostrando las Historias de Usuario del Sprint 1 (HU-01 a HU-04) en estado *Done*.

> **[ESPACIO PARA FOTO 7]**  
> **Qué foto pegar aquí:** Captura de pantalla de la ejecución del pipeline en GitHub Actions (`.github/workflows/ci.yml`) o de la construcción de la imagen en Docker.

---

## 7. BITÁCORAS DE HERRAMIENTAS DEVOPS (ENTREGA 1)

### Bitácora 1: Control de Versiones con Git
| Fecha | Rama / Comando | Descripción de Actividad | Resultado |
|---|---|---|---|
| Inicio Sprint 1 | `git init` / `git checkout -b develop` | Inicialización del repositorio y creación de rama de integración. | Repositorio estructurado. |
| Sprint 1 | `git checkout -b feature/HU-01-auth` | Implementación de login y control RBAC para 5 perfiles. | Autenticación validada. |
| Sprint 1 | `git checkout -b feature/HU-02-03-radicacion` | Formulario sectorial de Cali, validaciones y mapa Leaflet. | Radicación con GPS operativa. |
| Sprint 1 | `git checkout -b feature/HU-04-bitacora` | Bitácora diaria consolidada del enrutador y cálculo de SLA. | Bitácora funcional. |
| 10/11/2026 | `git merge develop` -> `main` | Consolidación y etiquetado de Entrega 1 (`v1.0.0`). | Release estable de Entrega 1. |

### Bitácora 2: Integración Continua (GitHub Actions + Docker)
| Etapa del Pipeline | Acción Ejecutada | Resultado Observado |
|---|---|---|
| Checkout | Descarga del código fuente del repositorio. | Exitoso. |
| Setup PHP 8.2 | Instalación de PHP con extensiones `pdo`, `pdo_mysql`, `mbstring`. | Exitoso. |
| PHP Lint | Ejecución de `php -l` sobre todos los archivos del proyecto. | 0 errores de sintaxis. |
| Migración BD | Carga de `database/schema.sql` y `database/seed.sql` en MySQL 8.0. | 8 tablas creadas y pobladas. |
| Docker Build | `docker build -t sirce-cali:latest -f docs/Dockerfile .` | Imagen compilada sin errores. |

> **[ESPACIO PARA FOTO 8]**  
> **Qué foto pegar aquí:** Captura de pantalla de la consola ejecutando `git log --oneline` o el estado del repositorio Git local.

---

## 8. INFORME DE PRUEBAS REALIZADAS (ENTREGA 1)

| ID Prueba | Caso de Prueba | Datos de Entrada | Resultado Esperado | Resultado Obtenido |
|---|---|---|---|---|
| **CP-01** | Autenticación de los 5 perfiles | Credenciales válidas de `admin`, `ventanilla1`, `enrutador1`, `encuestador1`, `calidad1`. | Acceso permitido y redirección al módulo correspondiente. | **Aprobado (HTTP 302 -> 200)**. |
| **CP-02** | Restricción de acceso por rol | Usuario `ventanilla1` intentando acceder a ruta exclusiva de administrador. | Acceso denegado y redirección con mensaje de alerta. | **Aprobado**. |
| **CP-03** | Validación de número celular | Ingreso de celular de 12 dígitos (`315789123456`) en `radicar.php`. | Rechazo en formulario y backend exigiendo exactamente 10 dígitos iniciando en 3. | **Aprobado**. |
| **CP-04** | Consistencia Comuna–Barrio | Selección de Comuna 17 en `radicar.php`. | El selector carga únicamente barrios oficiales de la Comuna 17 (El Caney, Ciudad Capri, etc.). | **Aprobado**. |
| **CP-05** | Georreferenciación en mapa | Clic y arrastre del marcador en mapa Leaflet de Cali. | Actualización automática de `latitud` y `longitud` y persistencia en MySQL. | **Aprobado**. |
| **CP-06** | Bitácora diaria de Enrutador | Consulta en `bitacora.php` de solicitudes radicadas en el día. | Listado de solicitudes de todos los puntos de atención con estado SLA. | **Aprobado**. |

> **[ESPACIO PARA FOTO 9]**  
> **Qué foto pegar aquí:** Captura de pantalla de la prueba de validación (por ejemplo, rechazo de celular inválido o solicitud radicada apareciendo en el listado de `solicitudes.php` con su semáforo SLA).
