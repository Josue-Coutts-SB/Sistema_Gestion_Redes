# Sistema de Gestión y Monitoreo de Redes en Dispositivos

**Instituto de Educación Superior Simón Bolívar**
**Documentación técnica del proyecto — Evaluación**

| Campo | Detalle |
|---|---|
| Versión del documento | 1.0 (versión final estandarizada) |
| Fecha | 30 de noviembre de 2026 |
| Arquitectura | MVC + API RESTful por capas |
| Base de datos | MySQL 8.0+ / MariaDB 10.4+ (XAMPP) |
| Control de versiones | Git y GitHub, flujo por ramas de funcionalidad |
| Alcance | 4 historias de usuario (HU-01 a HU-04) en 6 incrementos (INCR-01 a INCR-06) |

---

## Tabla de contenido

1. [Contextualización](#1-contextualización)
2. [Problemática](#2-problemática)
3. [Objetivo general](#3-objetivo-general)
4. [Selección y revisión del Product Backlog](#4-selección-y-revisión-del-product-backlog)
5. [Arquitectura y flujos de usuario](#5-arquitectura-y-flujos-de-usuario)
6. [Diccionario de datos y script SQL](#6-diccionario-de-datos-y-script-sql)
7. [Especificación de la API REST](#7-especificación-de-la-api-rest)
8. [Exclusión de alcance](#8-exclusión-de-alcance)
9. [Planificación por incrementos](#9-planificación-por-incrementos)
10. [Matriz de responsables y gestión de ramas en GitHub](#10-matriz-de-responsables-y-gestión-de-ramas-en-github)
11. [Bitácora de incidencias técnicas del desarrollo](#11-bitácora-de-incidencias-técnicas-del-desarrollo)
- [Apéndice A. Registro de auditoría y correcciones aplicadas](#apéndice-a-registro-de-auditoría-y-correcciones-aplicadas)

---

## 1. Contextualización

Este documento describe el desarrollo de las cuatro historias de usuario con prioridad *Must Have* que conforman el alcance del sistema. Cada historia se desglosa en incrementos pequeños, y cada incremento está asignado a un responsable. El sistema se implementa con una arquitectura MVC con API RESTful, separando el código en capas. Las versiones y los cambios del código se gestionan con Git y GitHub.

## 2. Problemática

En los laboratorios del Instituto de Educación Superior Simón Bolívar se presentan problemas de conectividad en los equipos informáticos, principalmente computadoras, que dificultan el desarrollo de las actividades académicas de los estudiantes.

## 3. Objetivo general

Desarrollar un sistema de monitoreo de conectividad de los equipos informáticos de los laboratorios del Instituto de Educación Superior Simón Bolívar, que permita detectar fallas de conexión, identificar cambios en las direcciones IP y generar incidencias automáticamente, facilitando el seguimiento de los problemas de red y contribuyendo a mejorar el funcionamiento de los equipos durante las actividades académicas.

> **Nota de alcance (ver Apéndice A, hallazgo A-18).** En este desarrollo la generación automática de incidencias se activa cuando un dispositivo queda **desconectado** (regla RN-09). La *identificación de cambios en las direcciones IP* no está cubierta por ninguna historia de usuario del alcance actual y se registra como exclusión (sección 8).

---

## 4. Selección y revisión del Product Backlog

### 4.1 Product Backlog

Del Product Backlog se seleccionan las cuatro historias de prioridad *Must Have* (HU-01 a HU-04).

| ID | Historia de usuario | Prioridad | Estado |
|---|---|---|---|
| HU-01 | Registrar dispositivos | Must Have | En proceso |
| HU-02 | Actualizar dispositivos | Must Have | En proceso |
| HU-03 | Monitoreo en tiempo real | Must Have | En proceso |
| HU-04 | Registro de incidencias | Must Have | En proceso |
| HU-05 | Consultar historial | Should Have | Pendiente |
| HU-06 | Generar reportes | Could Have | Pendiente |

### 4.2 Historias de usuario seleccionadas

**HU-01: Registrar dispositivos**
Como técnico de TI, quiero registrar los dispositivos de la red con sus datos técnicos, para mantener un inventario centralizado y actualizado.

**HU-02: Actualizar dispositivos**
Como técnico de TI, quiero actualizar los datos de los dispositivos registrados, para mantener la información del inventario actualizada.

**HU-03: Monitoreo en tiempo real**
Como administrador de red, quiero visualizar el estado operativo de cada dispositivo (activo, inactivo o en falla), para identificar oportunamente problemas de conectividad.

**HU-04: Registro de incidencias**
Como técnico de TI, quiero registrar las fallas detectadas en la red, para mantener un seguimiento de las incidencias hasta su solución.

Estas historias se integrarán como funcionalidades del sistema para dar cumplimiento a cada una de ellas.

### 4.3 Criterios de aceptación

#### HU-01: Registrar dispositivos

- **CA-01:** El sistema debe permitir registrar un dispositivo ingresando como mínimo: nombre, dirección IP, tipo de dispositivo, ubicación y función. La función se registra en el campo de descripción (`dis_obs`).
- **CA-02:** El sistema debe validar que los campos obligatorios estén completos antes de guardar el dispositivo.
- **CA-03:** El sistema debe validar que la dirección IP tenga un formato válido.
- **CA-04:** El sistema debe impedir registrar dos dispositivos con la misma dirección IP.
- **CA-05:** Al registrar correctamente un dispositivo, el sistema debe mostrar un mensaje de confirmación y almacenarlo en la base de datos.
- **CA-06:** El dispositivo registrado debe quedar disponible para las funciones de monitoreo, incidencias, mantenimientos e historial.

#### HU-02: Actualizar dispositivos

- **CA-01:** El sistema debe permitir seleccionar un dispositivo existente y visualizar sus datos registrados.
- **CA-02:** El sistema debe permitir modificar los datos del dispositivo, excepto los campos de solo lectura: `dis_id`, `dis_feing` y `dis_tipo` (regla RN-04).
- **CA-03:** El sistema debe validar los campos obligatorios y el formato de la dirección IP antes de guardar los cambios.
- **CA-04:** El sistema debe impedir actualizar la dirección IP a una que ya pertenezca a otro dispositivo.
- **CA-05:** Al guardar correctamente los cambios, el sistema debe mostrar un mensaje de confirmación.
- **CA-06:** La información actualizada debe reflejarse en el registro y en las demás funciones relacionadas con el dispositivo.

#### HU-03: Monitoreo en tiempo real

- **CA-01:** El sistema debe permitir registrar un monitoreo de forma automática.
- **CA-02:** El registro debe asociarse a un dispositivo e incluir como mínimo: estado de conexión, latencia exacta al momento del registro y fecha.
- **CA-03:** El registro automático del monitoreo debe ejecutarse cada 5 minutos.
- **CA-04:** El estado de conexión debe mostrarse según la calidad de la conexión, clasificada por los umbrales de latencia de la sección 6.5.

#### HU-04: Registro de incidencias

- **CA-01:** El sistema debe permitir registrar una incidencia asociándola a un dispositivo existente.
- **CA-02:** El registro debe incluir como mínimo: dispositivo afectado, fecha, descripción de la falla, tipo o categoría y estado de la incidencia.
- **CA-03:** El sistema debe permitir establecer los estados de la incidencia: **Pendiente** (`P`), **En atención** (`T`) y **Cerrada / Solucionada** (`C`).
- **CA-04:** El sistema debe permitir actualizar el estado y la información de una incidencia.
- **CA-05:** El sistema debe conservar las incidencias registradas para su posterior consulta.
- **CA-06:** Al registrar o actualizar una incidencia, el sistema debe mostrar una confirmación de la operación.

---

## 5. Arquitectura y flujos de usuario

### 5.1 Arquitectura del sistema y estructura del repositorio

El sistema sigue el patrón **MVC** (Modelo – Vista – Controlador) y expone sus funcionalidades mediante una **API RESTful** que intercambia datos en formato JSON. El código se separa en capas con responsabilidades definidas:

| Capa | Ubicación de referencia | Responsabilidad |
|---|---|---|
| Vistas | `resources/views/` | Interfaz de usuario (dashboard, tablas, formularios). Consume la API con `fetch` y datos en JSON. |
| Rutas API | Archivo de rutas de la API | Asocia cada verbo HTTP y URL (`/api/...`) con su controlador. |
| Controladores | Carpeta de controladores | Reciben la petición, validan los datos, invocan al modelo y construyen la respuesta JSON con el código HTTP correcto. |
| Modelos | Carpeta de modelos | Acceso a datos: consultas a las tablas `Dispositivos`, `Monitoreo` e `Incidencias`. |
| Base de datos | MySQL / MariaDB | Persistencia, integridad referencial y restricciones. |

```mermaid
flowchart LR
    A["Navegador<br/>Vistas + JavaScript fetch"] -->|"JSON / HTTP"| B["Rutas API<br/>/api/..."]
    B --> C["Controladores<br/>validación y respuesta"]
    C --> D["Modelos<br/>acceso a datos"]
    D --> E[("MySQL<br/>Dispositivos · Monitoreo · Incidencias")]
    C -->|"ping ICMP"| F["Dispositivos de red"]
```

**Estructura de referencia del repositorio** (los nombres exactos de las carpetas de controladores, modelos y rutas dependen de la organización del proyecto):

```text
Sistema-Gestion-Redes/
├── resources/
│   └── views/            # Vistas: dashboard, dispositivos, formularios, monitoreo, incidencias
├── controllers/          # Lógica de cada recurso (dispositivos, monitoreo, incidencias)
├── models/               # Acceso a datos por tabla
├── routes/               # Definición de rutas de la API (/api/...)
├── database/             # Script SQL (DDL) y datos de prueba
└── docs/                 # Documentación y capturas de Figma
```

**Flujo de trabajo en GitHub.** Cada incremento se desarrolla en su propia rama `feature/...` (sección 10.2). El avance se sube a la rama con commits descriptivos, y el trabajo terminado se integra a la rama principal mediante *pull request* con revisión de otro integrante del equipo.

### 5.2 Flujos de usuario

Los cuatro flujos se presentan con una notación uniforme: óvalos para inicio y fin, rectángulos para acciones y rombos para decisiones. Se corrigieron respecto de los diagramas originales: el flujo de HU-01 ahora incluye las validaciones de formato y duplicidad de la IP (CA-03 y CA-04), el de HU-03 incorpora la ejecución del ping y la clasificación del estado, y el de HU-04 valida la existencia del dispositivo.

#### HU-01: Registrar dispositivos

```mermaid
flowchart TD
    classDef term fill:#1e3a5f,stroke:#1e3a5f,color:#ffffff
    classDef proc fill:#eef4fb,stroke:#1e3a5f,color:#0f172a
    classDef dec fill:#fff4d6,stroke:#b7791f,color:#0f172a
    classDef ok fill:#e6f6ec,stroke:#2f855a,color:#0f172a
    classDef err fill:#fdeaea,stroke:#c53030,color:#0f172a

    A(["INICIO"]):::term --> B["Ingresar al menú de dispositivos"]:::proc
    B --> C["Seleccionar Registrar dispositivo"]:::proc
    C --> D["Llenar los datos del dispositivo"]:::proc
    D --> E["Guardar"]:::proc
    E --> F{"¿Campos obligatorios completos?"}:::dec
    F -->|"No"| X["Mostrar datos incorrectos o incompletos"]:::err
    X --> D
    F -->|"Sí"| G{"¿Formato de IP válido?"}:::dec
    G -->|"No"| X
    G -->|"Sí"| H{"¿IP asignada a otro dispositivo?"}:::dec
    H -->|"Sí"| Y["Mostrar mensaje de IP duplicada"]:::err
    Y --> D
    H -->|"No"| I["Almacenar el dispositivo en la base de datos"]:::proc
    I --> J["Crear registro inicial de monitoreo (05 Sin comprobar)"]:::proc
    J --> K["Mostrar mensaje de éxito"]:::ok
    K --> Z(["FIN"]):::term
```

#### HU-02: Actualizar dispositivos

```mermaid
flowchart TD
    classDef term fill:#1e3a5f,stroke:#1e3a5f,color:#ffffff
    classDef proc fill:#eef4fb,stroke:#1e3a5f,color:#0f172a
    classDef dec fill:#fff4d6,stroke:#b7791f,color:#0f172a
    classDef ok fill:#e6f6ec,stroke:#2f855a,color:#0f172a
    classDef err fill:#fdeaea,stroke:#c53030,color:#0f172a

    A(["INICIO"]):::term --> B["Ingresar al menú de dispositivos"]:::proc
    B --> C["Seleccionar un dispositivo existente"]:::proc
    C --> D["Visualizar los datos registrados"]:::proc
    D --> E["Seleccionar Editar dispositivo"]:::proc
    E --> F["Modificar los datos permitidos (ID, fecha de ingreso y tipo bloqueados)"]:::proc
    F --> G["Guardar cambios"]:::proc
    G --> H{"¿Campos obligatorios e IP válidos?"}:::dec
    H -->|"No"| X["Mostrar datos incorrectos"]:::err
    X --> F
    H -->|"Sí"| I{"¿IP asignada a otro dispositivo?"}:::dec
    I -->|"Sí"| Y["Mostrar mensaje de IP duplicada"]:::err
    Y --> F
    I -->|"No"| J["Actualizar la información"]:::proc
    J --> K["Reflejar los cambios en el inventario y en todo el sistema"]:::proc
    K --> L["Mostrar mensaje de éxito"]:::ok
    L --> Z(["FIN"]):::term
```

#### HU-03: Monitoreo en tiempo real

```mermaid
flowchart TD
    classDef term fill:#1e3a5f,stroke:#1e3a5f,color:#ffffff
    classDef proc fill:#eef4fb,stroke:#1e3a5f,color:#0f172a
    classDef dec fill:#fff4d6,stroke:#b7791f,color:#0f172a
    classDef ok fill:#e6f6ec,stroke:#2f855a,color:#0f172a
    classDef err fill:#fdeaea,stroke:#c53030,color:#0f172a

    A(["INICIO"]):::term --> B["Ingresar a la opción Monitoreo"]:::proc
    B --> C{"¿Tipo de comprobación?"}:::dec
    C -->|"Un dispositivo (botón Comprobar Ping)"| D["Indicar el código del dispositivo"]:::proc
    C -->|"Toda la red (botón Escanear toda la red o ejecución automática cada 5 minutos)"| M["Obtener todos los dispositivos registrados"]:::proc
    D --> E{"¿Existe el dispositivo?"}:::dec
    E -->|"No"| X["Mostrar mensaje: dispositivo no existe"]:::err
    X --> B
    E -->|"Sí"| F["Ejecutar ping a la IP del dispositivo"]:::proc
    M --> F
    F --> G["Clasificar el estado según latencia (01 a 04)"]:::proc
    G --> H["Registrar el monitoreo: estado, latencia y fecha"]:::proc
    H --> I{"¿Estado 04 Desconectado?"}:::dec
    I -->|"Sí"| J["Generar incidencia automática si no existe una abierta de conectividad"]:::proc
    I -->|"No"| K["Mostrar resultado"]:::ok
    J --> K
    K --> Z(["FIN"]):::term
```

#### HU-04: Registro de incidencias

```mermaid
flowchart TD
    classDef term fill:#1e3a5f,stroke:#1e3a5f,color:#ffffff
    classDef proc fill:#eef4fb,stroke:#1e3a5f,color:#0f172a
    classDef dec fill:#fff4d6,stroke:#b7791f,color:#0f172a
    classDef ok fill:#e6f6ec,stroke:#2f855a,color:#0f172a
    classDef err fill:#fdeaea,stroke:#c53030,color:#0f172a

    A(["INICIO"]):::term --> B["Ingresar al menú de incidencias"]:::proc
    B --> C["Seleccionar Registrar una incidencia"]:::proc
    C --> D["Llenar los datos (dispositivo, título, descripción, tipo, prioridad)"]:::proc
    D --> E["Guardar"]:::proc
    E --> F{"¿Los campos son válidos y el dispositivo existe?"}:::dec
    F -->|"No"| X["Mostrar datos incompletos o incorrectos"]:::err
    X --> D
    F -->|"Sí"| G["Guardar la incidencia con estado Pendiente"]:::proc
    G --> H["Mostrar mensaje de éxito"]:::ok
    H --> I["Actualizar el estado según avance: Pendiente, En atención, Cerrada"]:::proc
    I --> Z(["FIN"]):::term
```

### 5.3 Interfaces de referencia (Figma)

Estas interfaces, desarrolladas en Figma, sirven de base para construir el front-end, al que luego se le aplica dinamismo y funcionalidad. El diseño respeta el trabajo previo de la actividad de UX/UI.

> **Espacio para capturas.** Exportar las pantallas desde Figma (o desde el Word original) a la carpeta `docs/figma/` con los nombres indicados, y las imágenes se mostrarán en esta sección.

| N.º | Pantalla | Archivo sugerido |
|---|---|---|
| 1 | Dashboard (resumen, dispositivos y accesos rápidos) | `docs/figma/01-dashboard.png` |
| 2 | Listado de dispositivos (tarjetas con acciones Editar y Eliminar) | `docs/figma/02-listado-dispositivos.png` |
| 3 | Actualizar dispositivo (modal de confirmación "¿Descartar los cambios?") | `docs/figma/03-actualizar-dispositivo.png` |
| 4 | Agregar dispositivo (formulario vacío) | `docs/figma/04-agregar-dispositivo.png` |
| 5 | Agregar dispositivo (validaciones y mensajes de error) | `docs/figma/05-agregar-dispositivo-errores.png` |
| 6 | Monitoreo (tabla de estados) | `docs/figma/06-monitoreo.png` |

![Figura 1. Dashboard](docs/figma/01-dashboard.png)

![Figura 2. Listado de dispositivos](docs/figma/02-listado-dispositivos.png)

![Figura 3. Actualizar dispositivo](docs/figma/03-actualizar-dispositivo.png)

![Figura 4. Agregar dispositivo](docs/figma/04-agregar-dispositivo.png)

![Figura 5. Agregar dispositivo con validaciones](docs/figma/05-agregar-dispositivo-errores.png)

![Figura 6. Monitoreo](docs/figma/06-monitoreo.png)

**Ajustes pendientes entre el diseño de Figma y este documento** (ver Apéndice A): agregar al formulario el campo **Ubicación** (obligatorio por CA-01 de HU-01) y evaluar si se incorpora la opción **Laptop (`LA`)** al selector de tipo, que en Figma muestra solo Router, Switch, Punto de acceso y Computadora.

---

## 6. Diccionario de datos y script SQL

### 6.1 Datos necesarios

Se definen los datos necesarios para construir la base de datos y cumplir los flujos de usuario. Convenciones generales:

- **Motor y codificación:** InnoDB, `utf8mb4`.
- **Fechas:** `DATETIME`, en la zona horaria del servidor (America/Lima).
- **Identificadores:** son `CHAR` con prefijo y se autogeneran por *trigger* cuando el backend envía `NULL` (regla RN-01).

### 6.2 Tabla `Dispositivos`

Datos contemplados para el registro de dispositivos.

| Columna | Tipo | Longitud | Nulable | Valor por defecto | Descripción |
|---|---|---|---|---|---|
| `dis_id` (PK) | CHAR | 6 | No | Autogenerado | Identificador único. Formato `D` + 5 dígitos. Ejemplo: `D00001`. |
| `dis_nombre` | VARCHAR | 100 | No | — | Nombre del dispositivo (recomendado: el mismo nombre del equipo). |
| `dis_tipo` | CHAR | 2 | No | — | Tipo de dispositivo según el catálogo 6.2.1. **Solo lectura** tras el registro. |
| `dis_ip` | VARCHAR | 50 | No | — | Dirección IP en la red. Valor **único**. Campo base para el monitoreo. |
| `dis_mac` | VARCHAR | 20 | Sí | NULL | Dirección MAC del dispositivo. |
| `dis_sisop` | VARCHAR | 100 | Sí | NULL | Sistema operativo del dispositivo. |
| `dis_obs` | VARCHAR | 250 | Sí | NULL | Descripción: función, características u observaciones. |
| `dis_stat` | CHAR | 1 | No | `1` | Estado operativo: `1` Operativo, `0` Inoperativo. |
| `dis_img` | VARCHAR | 350 | Sí | NULL | Ruta de la imagen del dispositivo (solo se guarda la ruta del archivo). |
| `dis_ubi` | VARCHAR | 100 | No | — | Ubicación o área donde se encuentra el dispositivo. |
| `dis_feing` | DATETIME | — | No | `CURRENT_TIMESTAMP` | Fecha de ingreso. Se asigna al registrar. **Solo lectura.** |
| `dis_femod` | DATETIME | — | Sí | NULL (se actualiza al modificar) | Fecha de la última modificación. |

#### 6.2.1 Catálogo de tipos de dispositivo (`dis_tipo`)

Este catálogo es único para la base de datos, la API y las interfaces. La API recibe y devuelve el **código**; las interfaces muestran el **nombre**.

| Código | Nombre en interfaz |
|---|---|
| `PC` | Computadora |
| `SW` | Switch |
| `LA` | Laptop |
| `RO` | Router |
| `AP` | Punto de acceso |

### 6.3 Tabla `Monitoreo`

Datos contemplados para el registro de monitoreo.

| Columna | Tipo | Longitud | Nulable | Valor por defecto | Descripción |
|---|---|---|---|---|---|
| `mon_id` (PK) | CHAR | 8 | No | Autogenerado | Identificador del registro. Formato `M` + 7 dígitos. Ejemplo: `M0000001`. |
| `dis_id` (FK) | CHAR | 6 | No | — | Dispositivo monitoreado (`Dispositivos.dis_id`). |
| `mon_conexion` | CHAR | 2 | No | `05` | Estado de la conexión (catálogo 6.3.1). |
| `mon_latencia` | DECIMAL | 10,2 | Sí | NULL | Latencia en milisegundos. `NULL` cuando el estado es `04` o `05`, porque no hay respuesta que medir. |
| `mon_ucpu` | DECIMAL | 5,2 | Sí | NULL | Uso de CPU (%). Contemplado para el futuro; no se registra en este desarrollo. |
| `mon_umem` | DECIMAL | 5,2 | Sí | NULL | Uso de memoria (%). Contemplado para el futuro; no se registra en este desarrollo. |
| `mon_fec` | DATETIME | — | No | `CURRENT_TIMESTAMP` | Fecha y hora del monitoreo. |

#### 6.3.1 Catálogo de estados de conexión (`mon_conexion`)

| Código | Estado | Estado en HU-03 |
|---|---|---|
| `01` | Excelente | Activo |
| `02` | Buena | Activo |
| `03` | Mala | En falla |
| `04` | Desconectado | Inactivo |
| `05` | Sin comprobar | Sin datos |

### 6.4 Tabla `Incidencias`

Datos contemplados para el registro de una incidencia.

| Columna | Tipo | Longitud | Nulable | Valor por defecto | Descripción |
|---|---|---|---|---|---|
| `incid_id` (PK) | CHAR | 10 | No | Autogenerado | Identificador de la incidencia. Formato `INC` + 7 dígitos. Ejemplo: `INC0000001`. |
| `dis_id` (FK) | CHAR | 6 | No | — | Dispositivo afectado (`Dispositivos.dis_id`). |
| `incid_titulo` | VARCHAR | 150 | No | — | Título de la incidencia. |
| `incid_desc` | VARCHAR | 250 | No | — | Descripción de la falla (requerida por CA-02 de HU-04). |
| `incid_tipo` | CHAR | 2 | No | — | Tipo de incidencia (catálogo 6.4.1). |
| `incid_prioridad` | CHAR | 2 | No | `ME` | Prioridad (catálogo 6.4.2). |
| `incid_stat` | CHAR | 1 | No | `P` | Estado de la incidencia (catálogo 6.4.3). |
| `incid_origen` | CHAR | 1 | No | `M` | Origen: `A` Automática (detectada por el sistema), `M` Manual (registrada por una persona). |
| `incid_feing` | DATETIME | — | No | `CURRENT_TIMESTAMP` | Fecha de registro de la incidencia. |
| `incid_fesol` | DATETIME | — | **Sí** | NULL | Fecha de solución. Es `NULL` mientras la incidencia no esté cerrada. |

#### 6.4.1 Tipo de incidencia (`incid_tipo`)

| Código | Tipo |
|---|---|
| `01` | Conectividad |
| `02` | Rendimiento |
| `03` | Hardware |
| `04` | Configuración |
| `05` | Seguridad |
| `06` | Otro |

#### 6.4.2 Prioridad (`incid_prioridad`)

| Código | Prioridad |
|---|---|
| `UR` | Urgente |
| `AL` | Alta |
| `ME` | Media |
| `BA` | Baja |

#### 6.4.3 Estado de la incidencia (`incid_stat`)

| Código | Estado | Significado |
|---|---|---|
| `P` | Pendiente | Registrada y sin atención iniciada. |
| `T` | En atención | Un técnico está trabajando en la solución. |
| `C` | Cerrada (solucionada) | Resuelta. Se registra `incid_fesol`. |

Transiciones permitidas: `P → T`, `T → C` y `P → C` (cierre directo). No se permite retroceder de estado.

### 6.5 Umbrales de latencia para clasificar el estado de conexión

El ping ICMP envía **4 paquetes** con un tiempo de espera de **1 000 ms por paquete**. El estado se calcula con la **latencia promedio** de las respuestas recibidas y la **pérdida de paquetes**. Se evalúa en el orden de la tabla y se aplica la primera regla que se cumpla.

| Orden | Condición | `mon_conexion` | Estado | `mon_latencia` |
|---|---|---|---|---|
| 1 | Ningún paquete respondió (pérdida del 100 %) | `04` | Desconectado | `NULL` |
| 2 | Pérdida de paquetes ≥ 50 % **o** latencia promedio > 150 ms | `03` | Mala | Promedio en ms |
| 3 | Latencia promedio > 50 ms y ≤ 150 ms | `02` | Buena | Promedio en ms |
| 4 | Latencia promedio ≥ 0 ms y ≤ 50 ms, con pérdida < 50 % | `01` | Excelente | Promedio en ms |
| — | Dispositivo registrado que aún no fue comprobado | `05` | Sin comprobar | `NULL` |

> Los umbrales (50 ms, 150 ms y 50 % de pérdida) son valores de partida propuestos. Se mantienen como constantes configurables en el backend para ajustarlos tras las pruebas en los laboratorios.

### 6.6 Reglas de negocio

| ID | Regla |
|---|---|
| RN-01 | Los identificadores (`dis_id`, `mon_id`, `incid_id`) se autogeneran en la base de datos; el backend envía `NULL`. Si dos registros concurrentes generan el mismo ID, el backend reintenta la inserción una vez. |
| RN-02 | `dis_ip` es único en todo el sistema y debe tener formato IPv4 válido (cuatro octetos de 0 a 255). |
| RN-03 | Los campos obligatorios no admiten valores vacíos ni compuestos solo por espacios en blanco. El backend aplica `trim` antes de validar. |
| RN-04 | Al editar un dispositivo (HU-02, INCR-04), los campos `dis_id`, `dis_feing` y `dis_tipo` son de **solo lectura**: se muestran bloqueados en el formulario y el backend rechaza (422) cualquier intento de cambiarlos. |
| RN-05 | Al registrar un dispositivo, el sistema crea automáticamente su primer registro de `Monitoreo` con estado `05` (Sin comprobar), en la misma transacción. |
| RN-06 | Eliminar un dispositivo elimina en cascada su historial de `Monitoreo`. Si el dispositivo tiene incidencias, la eliminación se **bloquea** (409) para conservarlas (CA-05 de HU-04); en ese caso se recomienda marcarlo como Inoperativo (`dis_stat = 0`). |
| RN-07 | `mon_latencia` es `NULL` cuando `mon_conexion` es `04` o `05`, y obligatoria con valor ≥ 0 cuando es `01`, `02` o `03`. |
| RN-08 | `incid_fesol` es `NULL` mientras la incidencia esté en `P` o `T`, y obligatoria cuando pasa a `C`. |
| RN-09 | Cuando un monitoreo resulta `04` Desconectado y el dispositivo no tiene una incidencia abierta (`P` o `T`) de tipo `01` Conectividad, el sistema crea una incidencia automática (`incid_origen = A`, tipo `01`, prioridad `AL`, estado `P`). |
| RN-10 | El monitoreo automático ejecuta la comprobación de todos los dispositivos cada 5 minutos (CA-03 de HU-03). |
| RN-11 | Las incidencias creadas por la API (`POST /api/incidencias`) tienen origen `M`. El origen `A` lo asigna únicamente el sistema (RN-09). |

### 6.7 Script SQL (DDL) completo

Compatible con MySQL 8.0+ y MariaDB 10.4+ (la versión incluida en XAMPP). Se ejecutó completo en MariaDB 10.11 y se probaron las restricciones: IP duplicada, tipo inválido, latencia inconsistente con el estado, FK inexistente, cierre sin fecha de solución, bloqueo de eliminación con incidencias y cascada hacia `Monitoreo`.

**Justificación de las llaves foráneas:**

- `Monitoreo.dis_id → Dispositivos.dis_id` usa **`ON DELETE CASCADE`**: el historial de comprobaciones no tiene sentido sin el dispositivo.
- `Incidencias.dis_id → Dispositivos.dis_id` usa **`ON DELETE RESTRICT`**: las incidencias deben conservarse para consulta posterior (CA-05 de HU-04), por lo que no se puede eliminar un dispositivo que las tenga.
- Ambas usan `ON UPDATE CASCADE`.

```sql
-- =====================================================================
--  Sistema de Gestión y Monitoreo de Redes en Dispositivos
--  IESTP Simón Bolívar  |  Compatible con MySQL 8.0+ y MariaDB 10.4+ (XAMPP)
-- =====================================================================
CREATE DATABASE IF NOT EXISTS gestion_redes
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gestion_redes;

-- ---------------------------------------------------------------------
-- Tabla 1: Dispositivos
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS Dispositivos (
  dis_id     CHAR(6)      NOT NULL                          COMMENT 'PK. Formato D + 5 dígitos (D00001). Autogenerado por trigger',
  dis_nombre VARCHAR(100) NOT NULL                          COMMENT 'Nombre del equipo (idealmente el hostname real)',
  dis_tipo   CHAR(2)      NOT NULL                          COMMENT 'Catálogo: PC, SW, LA, RO, AP. Solo lectura tras el registro',
  dis_ip     VARCHAR(50)  NOT NULL                          COMMENT 'Dirección IP (IPv4). Única en todo el sistema',
  dis_mac    VARCHAR(20)  NULL                              COMMENT 'Dirección MAC (AA:BB:CC:DD:EE:FF)',
  dis_sisop  VARCHAR(100) NULL                              COMMENT 'Sistema operativo del dispositivo',
  dis_obs    VARCHAR(250) NULL                              COMMENT 'Descripción: función, características u observaciones',
  dis_stat   CHAR(1)      NOT NULL DEFAULT '1'              COMMENT 'Estado operativo: 1 Operativo, 0 Inoperativo',
  dis_img    VARCHAR(350) NULL                              COMMENT 'Ruta relativa de la imagen (solo la ruta, no el archivo)',
  dis_ubi    VARCHAR(100) NOT NULL                          COMMENT 'Ubicación / área del dispositivo',
  dis_feing  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha de ingreso. Solo lectura',
  dis_femod  DATETIME     NULL     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP COMMENT 'Fecha de última modificación',
  PRIMARY KEY (dis_id),
  UNIQUE KEY uq_dispositivos_ip (dis_ip),
  CONSTRAINT chk_dis_id   CHECK (dis_id REGEXP '^D[0-9]{5}$'),
  CONSTRAINT chk_dis_tipo CHECK (dis_tipo IN ('PC','SW','LA','RO','AP')),
  CONSTRAINT chk_dis_stat CHECK (dis_stat IN ('0','1'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Inventario de dispositivos de red';

-- ---------------------------------------------------------------------
-- Tabla 2: Monitoreo
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS Monitoreo (
  mon_id       CHAR(8)       NOT NULL                          COMMENT 'PK. Formato M + 7 dígitos (M0000001). Autogenerado por trigger',
  dis_id       CHAR(6)       NOT NULL                          COMMENT 'FK a Dispositivos.dis_id',
  mon_conexion CHAR(2)       NOT NULL DEFAULT '05'             COMMENT '01 Excelente, 02 Buena, 03 Mala, 04 Desconectado, 05 Sin comprobar',
  mon_latencia DECIMAL(10,2) NULL                              COMMENT 'Latencia en ms. NULL cuando el estado es 04 o 05',
  mon_ucpu     DECIMAL(5,2)  NULL                              COMMENT 'Uso de CPU (%). Reservado para el futuro',
  mon_umem     DECIMAL(5,2)  NULL                              COMMENT 'Uso de memoria (%). Reservado para el futuro',
  mon_fec      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha y hora del monitoreo',
  PRIMARY KEY (mon_id),
  KEY idx_monitoreo_dis_fec (dis_id, mon_fec),
  CONSTRAINT fk_monitoreo_dispositivo FOREIGN KEY (dis_id)
    REFERENCES Dispositivos (dis_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT chk_mon_conexion CHECK (mon_conexion IN ('01','02','03','04','05')),
  CONSTRAINT chk_mon_latencia CHECK (
    (mon_conexion IN ('01','02','03') AND mon_latencia IS NOT NULL AND mon_latencia >= 0)
    OR (mon_conexion IN ('04','05')   AND mon_latencia IS NULL)),
  CONSTRAINT chk_mon_ucpu CHECK (mon_ucpu IS NULL OR mon_ucpu BETWEEN 0 AND 100),
  CONSTRAINT chk_mon_umem CHECK (mon_umem IS NULL OR mon_umem BETWEEN 0 AND 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Historial de comprobaciones de conectividad';

-- ---------------------------------------------------------------------
-- Tabla 3: Incidencias
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS Incidencias (
  incid_id        CHAR(10)     NOT NULL                          COMMENT 'PK. Formato INC + 7 dígitos (INC0000001). Autogenerado por trigger',
  dis_id          CHAR(6)      NOT NULL                          COMMENT 'FK a Dispositivos.dis_id',
  incid_titulo    VARCHAR(150) NOT NULL                          COMMENT 'Título de la incidencia',
  incid_desc      VARCHAR(250) NOT NULL                          COMMENT 'Descripción de la falla',
  incid_tipo      CHAR(2)      NOT NULL                          COMMENT '01 Conectividad, 02 Rendimiento, 03 Hardware, 04 Configuración, 05 Seguridad, 06 Otro',
  incid_prioridad CHAR(2)      NOT NULL DEFAULT 'ME'             COMMENT 'UR Urgente, AL Alta, ME Media, BA Baja',
  incid_stat      CHAR(1)      NOT NULL DEFAULT 'P'              COMMENT 'P Pendiente, T En atención, C Cerrada (solucionada)',
  incid_origen    CHAR(1)      NOT NULL DEFAULT 'M'              COMMENT 'A Automática (sistema), M Manual (persona)',
  incid_feing     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha de registro',
  incid_fesol     DATETIME     NULL     DEFAULT NULL             COMMENT 'Fecha de solución. NULL mientras no esté cerrada',
  PRIMARY KEY (incid_id),
  KEY idx_incidencias_dis (dis_id),
  KEY idx_incidencias_stat (incid_stat),
  CONSTRAINT fk_incidencias_dispositivo FOREIGN KEY (dis_id)
    REFERENCES Dispositivos (dis_id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_incid_tipo      CHECK (incid_tipo IN ('01','02','03','04','05','06')),
  CONSTRAINT chk_incid_prioridad CHECK (incid_prioridad IN ('UR','AL','ME','BA')),
  CONSTRAINT chk_incid_stat      CHECK (incid_stat IN ('P','T','C')),
  CONSTRAINT chk_incid_origen    CHECK (incid_origen IN ('A','M')),
  CONSTRAINT chk_incid_fesol     CHECK (
    (incid_stat = 'C' AND incid_fesol IS NOT NULL) OR (incid_stat <> 'C' AND incid_fesol IS NULL))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Incidencias de red asociadas a dispositivos';

-- ---------------------------------------------------------------------
-- Triggers de autogeneración de identificadores (el backend envía NULL)
-- ---------------------------------------------------------------------
DELIMITER $$

CREATE TRIGGER trg_dispositivos_bi BEFORE INSERT ON Dispositivos
FOR EACH ROW
BEGIN
  IF NEW.dis_id IS NULL OR NEW.dis_id = '' THEN
    SET NEW.dis_id = CONCAT('D', LPAD(
      (SELECT IFNULL(MAX(CAST(SUBSTRING(dis_id, 2) AS UNSIGNED)), 0) + 1 FROM Dispositivos), 5, '0'));
  END IF;
END$$

CREATE TRIGGER trg_monitoreo_bi BEFORE INSERT ON Monitoreo
FOR EACH ROW
BEGIN
  IF NEW.mon_id IS NULL OR NEW.mon_id = '' THEN
    SET NEW.mon_id = CONCAT('M', LPAD(
      (SELECT IFNULL(MAX(CAST(SUBSTRING(mon_id, 2) AS UNSIGNED)), 0) + 1 FROM Monitoreo), 7, '0'));
  END IF;
END$$

CREATE TRIGGER trg_incidencias_bi BEFORE INSERT ON Incidencias
FOR EACH ROW
BEGIN
  IF NEW.incid_id IS NULL OR NEW.incid_id = '' THEN
    SET NEW.incid_id = CONCAT('INC', LPAD(
      (SELECT IFNULL(MAX(CAST(SUBSTRING(incid_id, 4) AS UNSIGNED)), 0) + 1 FROM Incidencias), 7, '0'));
  END IF;
END$$

DELIMITER ;

-- ---------------------------------------------------------------------
-- Datos de prueba (INCR-02): 2 dispositivos
-- ---------------------------------------------------------------------
INSERT INTO Dispositivos (dis_id, dis_nombre, dis_tipo, dis_ip, dis_ubi, dis_obs)
VALUES (NULL, 'Router principal', 'RO', '192.168.1.1', 'Sala de servidores', 'Router central de la red principal');
INSERT INTO Dispositivos (dis_id, dis_nombre, dis_tipo, dis_ip, dis_ubi, dis_obs)
VALUES (NULL, 'Switch planta baja', 'SW', '192.168.1.12', 'Rack planta baja', 'Switch de distribución de la planta baja');
```

---

## 7. Especificación de la API REST

### 7.1 Convenciones generales

- **Prefijo:** todas las rutas cuelgan de `/api` (por ejemplo, `{BASE_URL}/api/dispositivos`).
- **Formato:** peticiones y respuestas en JSON con codificación UTF-8 (`Content-Type: application/json`).
- **Nombres de campos JSON:** coinciden con los usados en las interfaces (`nombre`, `ip`, `tipo`, `ubicacion`, etc.), no con los nombres de columna de la base de datos.
- **Tipo de dispositivo:** la API recibe y devuelve el **código** (`PC`, `SW`, `LA`, `RO`, `AP`). Las respuestas incluyen además `tipo_descripcion` para mostrar en la interfaz.
- **Fechas:** `AAAA-MM-DD HH:MM:SS` (zona horaria America/Lima).
- **Estructura de la respuesta:**

```json
{ "success": true, "message": "Texto legible para el usuario", "data": { } }
```

```json
{ "success": false, "message": "Texto legible para el usuario", "errors": { "campo": ["Detalle del error"] } }
```

### 7.2 Códigos de estado HTTP utilizados

| Código | Significado | Uso |
|---|---|---|
| `200 OK` | Operación correcta | Consultas, actualizaciones, eliminación, ping. |
| `201 Created` | Recurso creado | `POST /api/dispositivos` y `POST /api/incidencias`. |
| `400 Bad Request` | Petición mal formada | JSON inválido, cuerpo vacío o `Content-Type` incorrecto. |
| `404 Not Found` | Recurso inexistente | El `{id}` no corresponde a ningún registro. |
| `409 Conflict` | Conflicto de estado | Eliminar un dispositivo que tiene incidencias (RN-06). |
| `422 Unprocessable Entity` | Error de validación | Campos vacíos, IP inválida o duplicada, tipo fuera del catálogo, campo de solo lectura, transición de estado no permitida. |
| `500 Internal Server Error` | Error del servidor | Fallo inesperado. |

### 7.3 Resumen de endpoints

| Incremento | Método | Endpoint | Descripción | Respuestas |
|---|---|---|---|---|
| INCR-02 | `GET` | `/api/dispositivos` | Lista los dispositivos. | 200 |
| INCR-03 | `POST` | `/api/dispositivos` | Registra un dispositivo. | 201, 400, 422 |
| INCR-04 | `PUT` | `/api/dispositivos/{id}` | Actualiza un dispositivo. | 200, 400, 404, 422 |
| INCR-04 | `DELETE` | `/api/dispositivos/{id}` | Elimina un dispositivo. | 200, 404, 409 |
| INCR-05 | `POST` | `/api/monitoreo/ping/{id}` | Ping a un dispositivo. | 200, 404 |
| INCR-05 | `POST` | `/api/monitoreo/ping-all` | Ping a todos los dispositivos. | 200 |
| INCR-06 | `GET` | `/api/incidencias` | Lista las incidencias. | 200 |
| INCR-06 | `POST` | `/api/incidencias` | Registra una incidencia. | 201, 400, 422 |
| INCR-06 | `PATCH` | `/api/incidencias/{id}/estado` | Cambia el estado de una incidencia. | 200, 400, 404, 422 |

### 7.4 Dispositivos

#### `GET /api/dispositivos`

Lista todos los dispositivos con su último estado de monitoreo. Parámetros opcionales: `tipo` (código), `estado` (`0` o `1`) y `q` (búsqueda por nombre o IP).

**Response `200 OK`**

```json
{
  "success": true,
  "message": "Dispositivos obtenidos correctamente.",
  "data": [
    {
      "id": "D00001",
      "nombre": "Router principal",
      "tipo": "RO",
      "tipo_descripcion": "Router",
      "ip": "192.168.1.1",
      "mac": null,
      "sistema_operativo": null,
      "descripcion": "Router central de la red principal",
      "estado": "1",
      "imagen": null,
      "ubicacion": "Sala de servidores",
      "fecha_ingreso": "2026-11-30 09:15:00",
      "fecha_modificacion": null,
      "ultimo_monitoreo": { "conexion": "05", "conexion_descripcion": "Sin comprobar", "latencia_ms": null, "fecha": null }
    },
    {
      "id": "D00002",
      "nombre": "Switch planta baja",
      "tipo": "SW",
      "tipo_descripcion": "Switch",
      "ip": "192.168.1.12",
      "mac": null,
      "sistema_operativo": null,
      "descripcion": "Switch de distribución de la planta baja",
      "estado": "1",
      "imagen": null,
      "ubicacion": "Rack planta baja",
      "fecha_ingreso": "2026-11-30 09:15:00",
      "fecha_modificacion": null,
      "ultimo_monitoreo": { "conexion": "05", "conexion_descripcion": "Sin comprobar", "latencia_ms": null, "fecha": null }
    }
  ]
}
```

Si no hay dispositivos registrados, `data` es un arreglo vacío `[]` y el código sigue siendo `200`.

#### `POST /api/dispositivos`

Registra un nuevo dispositivo. Campos obligatorios: `nombre`, `tipo`, `ip` y `ubicacion`. Opcionales: `mac`, `sistema_operativo`, `descripcion` e `imagen` (ruta). El `id` y la fecha de ingreso los genera el sistema.

**Request**

```json
{
  "nombre": "Router 1",
  "tipo": "RO",
  "ip": "192.168.1.1",
  "ubicacion": "Sala de servidores",
  "descripcion": "Router central de la red principal"
}
```

**Response `201 Created`**

```json
{
  "success": true,
  "message": "Dispositivo registrado correctamente.",
  "data": {
    "id": "D00003",
    "nombre": "Router 1",
    "tipo": "RO",
    "tipo_descripcion": "Router",
    "ip": "192.168.1.1",
    "ubicacion": "Sala de servidores",
    "descripcion": "Router central de la red principal",
    "estado": "1",
    "fecha_ingreso": "2026-11-30 10:02:11",
    "ultimo_monitoreo": { "conexion": "05", "conexion_descripcion": "Sin comprobar", "latencia_ms": null, "fecha": null }
  }
}
```

**Response `400 Bad Request`** (JSON mal formado o cuerpo vacío)

```json
{
  "success": false,
  "message": "La petición no contiene un JSON válido."
}
```

**Response `422 Unprocessable Entity`** (IP con formato inválido)

```json
{
  "success": false,
  "message": "Error de validación.",
  "errors": {
    "ip": ["La dirección IP no tiene un formato IPv4 válido."]
  }
}
```

**Response `422 Unprocessable Entity`** (IP duplicada, campos vacíos y tipo fuera del catálogo)

```json
{
  "success": false,
  "message": "Error de validación.",
  "errors": {
    "ip": ["La dirección IP ya está asignada a otro dispositivo."],
    "nombre": ["El nombre es obligatorio."],
    "tipo": ["El tipo debe ser uno de: PC, SW, LA, RO, AP."]
  }
}
```

#### `PUT /api/dispositivos/{id}`

Actualiza un dispositivo existente. Se envía el objeto con los campos editables: `nombre`, `ip`, `ubicacion`, `mac`, `sistema_operativo`, `descripcion`, `imagen` y `estado`. Los campos `id`, `tipo` y `fecha_ingreso` son de solo lectura (RN-04): si se envían con un valor distinto al almacenado, la API responde `422`.

**Request** — `PUT /api/dispositivos/D00002`

```json
{
  "nombre": "Switch planta baja - recepción",
  "ip": "192.168.1.12",
  "ubicacion": "Rack de recepción",
  "descripcion": "Switch de distribución. Reubicado en el rack de recepción.",
  "estado": "1"
}
```

**Response `200 OK`**

```json
{
  "success": true,
  "message": "Dispositivo actualizado correctamente.",
  "data": {
    "id": "D00002",
    "nombre": "Switch planta baja - recepción",
    "tipo": "SW",
    "tipo_descripcion": "Switch",
    "ip": "192.168.1.12",
    "ubicacion": "Rack de recepción",
    "descripcion": "Switch de distribución. Reubicado en el rack de recepción.",
    "estado": "1",
    "fecha_ingreso": "2026-11-30 09:15:00",
    "fecha_modificacion": "2026-11-30 11:40:25"
  }
}
```

**Response `404 Not Found`**

```json
{ "success": false, "message": "El dispositivo D00099 no existe." }
```

**Response `422 Unprocessable Entity`** (IP de otro dispositivo o campo de solo lectura)

```json
{
  "success": false,
  "message": "Error de validación.",
  "errors": {
    "ip": ["La dirección IP ya pertenece a otro dispositivo."],
    "tipo": ["El tipo de dispositivo no se puede modificar."]
  }
}
```

#### `DELETE /api/dispositivos/{id}`

Elimina el dispositivo y, en cascada, su historial de monitoreo. Si el dispositivo tiene incidencias, la operación se rechaza (RN-06).

**Response `200 OK`**

```json
{ "success": true, "message": "Dispositivo eliminado correctamente." }
```

**Response `404 Not Found`**

```json
{ "success": false, "message": "El dispositivo D00099 no existe." }
```

**Response `409 Conflict`**

```json
{
  "success": false,
  "message": "No se puede eliminar el dispositivo porque tiene incidencias registradas. Márquelo como inoperativo (estado 0) en su lugar."
}
```

### 7.5 Monitoreo

#### `POST /api/monitoreo/ping/{id}`

Ejecuta un ping a la IP del dispositivo, clasifica el estado según los umbrales de la sección 6.5 y registra el resultado en `Monitoreo`. No requiere cuerpo en la petición. Un dispositivo que no responde **no es un error de la API**: devuelve `200` con estado `04`.

**Response `200 OK`** — dispositivo con respuesta

```json
{
  "success": true,
  "message": "Comprobación realizada correctamente.",
  "data": {
    "monitoreo_id": "M0000015",
    "dispositivo_id": "D00001",
    "ip": "192.168.1.1",
    "conexion": "01",
    "conexion_descripcion": "Excelente",
    "latencia_ms": 12.5,
    "fecha": "2026-11-30 11:45:03",
    "incidencia_generada": null
  }
}
```

**Response `200 OK`** — dispositivo sin respuesta (genera incidencia automática por RN-09)

```json
{
  "success": true,
  "message": "Comprobación realizada correctamente.",
  "data": {
    "monitoreo_id": "M0000016",
    "dispositivo_id": "D00002",
    "ip": "192.168.1.12",
    "conexion": "04",
    "conexion_descripcion": "Desconectado",
    "latencia_ms": null,
    "fecha": "2026-11-30 11:45:08",
    "incidencia_generada": "INC0000003"
  }
}
```

**Response `404 Not Found`**

```json
{ "success": false, "message": "El dispositivo D00099 no existe." }
```

#### `POST /api/monitoreo/ping-all`

Comprueba en lote todos los dispositivos registrados. Es la misma operación que ejecuta la tarea automática cada 5 minutos (RN-10). No requiere cuerpo en la petición.

**Response `200 OK`**

```json
{
  "success": true,
  "message": "Escaneo de red completado.",
  "data": {
    "total": 3,
    "resumen": { "01": 1, "02": 1, "03": 0, "04": 1, "05": 0 },
    "fecha": "2026-11-30 11:50:00",
    "resultados": [
      { "dispositivo_id": "D00001", "ip": "192.168.1.1",  "conexion": "01", "conexion_descripcion": "Excelente",    "latencia_ms": 12.5,  "incidencia_generada": null },
      { "dispositivo_id": "D00002", "ip": "192.168.1.12", "conexion": "04", "conexion_descripcion": "Desconectado", "latencia_ms": null,  "incidencia_generada": "INC0000004" },
      { "dispositivo_id": "D00003", "ip": "192.168.1.25", "conexion": "02", "conexion_descripcion": "Buena",        "latencia_ms": 87.3,  "incidencia_generada": null }
    ]
  }
}
```

### 7.6 Incidencias

#### `GET /api/incidencias`

Lista las incidencias, de la más reciente a la más antigua. Parámetros opcionales: `dispositivo_id`, `estado` (`P`, `T`, `C`) y `tipo` (`01` a `06`).

**Response `200 OK`**

```json
{
  "success": true,
  "message": "Incidencias obtenidas correctamente.",
  "data": [
    {
      "id": "INC0000003",
      "dispositivo_id": "D00002",
      "dispositivo_nombre": "Switch planta baja",
      "titulo": "Dispositivo sin conexión",
      "descripcion": "El dispositivo Switch planta baja (192.168.1.12) no respondió al ping.",
      "tipo": "01",
      "tipo_descripcion": "Conectividad",
      "prioridad": "AL",
      "prioridad_descripcion": "Alta",
      "estado": "P",
      "estado_descripcion": "Pendiente",
      "origen": "A",
      "origen_descripcion": "Automática",
      "fecha_registro": "2026-11-30 11:45:08",
      "fecha_solucion": null
    }
  ]
}
```

#### `POST /api/incidencias`

Registra una incidencia manual (origen `M`) asociada a un dispositivo existente. Campos obligatorios: `dispositivo_id`, `titulo`, `descripcion` y `tipo`. Opcional: `prioridad` (por defecto `ME`). El estado inicial es siempre `P`.

**Request**

```json
{
  "dispositivo_id": "D00001",
  "titulo": "Intermitencia en el laboratorio 2",
  "descripcion": "Las computadoras pierden conexión de forma intermitente durante la clase.",
  "tipo": "01",
  "prioridad": "AL"
}
```

**Response `201 Created`**

```json
{
  "success": true,
  "message": "Incidencia registrada correctamente.",
  "data": {
    "id": "INC0000005",
    "dispositivo_id": "D00001",
    "titulo": "Intermitencia en el laboratorio 2",
    "descripcion": "Las computadoras pierden conexión de forma intermitente durante la clase.",
    "tipo": "01",
    "prioridad": "AL",
    "estado": "P",
    "origen": "M",
    "fecha_registro": "2026-11-30 12:10:44",
    "fecha_solucion": null
  }
}
```

**Response `400 Bad Request`**

```json
{ "success": false, "message": "La petición no contiene un JSON válido." }
```

**Response `422 Unprocessable Entity`**

```json
{
  "success": false,
  "message": "Error de validación.",
  "errors": {
    "dispositivo_id": ["El dispositivo indicado no existe."],
    "descripcion": ["La descripción es obligatoria."],
    "tipo": ["El tipo debe ser uno de: 01, 02, 03, 04, 05, 06."]
  }
}
```

#### `PATCH /api/incidencias/{id}/estado`

Cambia el estado de una incidencia. Transiciones permitidas: `P → T`, `T → C` y `P → C`. Al pasar a `C`, el sistema registra automáticamente la fecha de solución.

**Request** — `PATCH /api/incidencias/INC0000005/estado`

```json
{ "estado": "C" }
```

**Response `200 OK`**

```json
{
  "success": true,
  "message": "Estado de la incidencia actualizado correctamente.",
  "data": {
    "id": "INC0000005",
    "estado": "C",
    "estado_descripcion": "Cerrada",
    "fecha_solucion": "2026-11-30 13:25:10"
  }
}
```

**Response `404 Not Found`**

```json
{ "success": false, "message": "La incidencia INC0000099 no existe." }
```

**Response `422 Unprocessable Entity`**

```json
{
  "success": false,
  "message": "Error de validación.",
  "errors": {
    "estado": ["Transición no permitida: de C a P. Una incidencia cerrada no puede reabrirse."]
  }
}
```

---

## 8. Exclusión de alcance

Quedan fuera de este desarrollo las siguientes funcionalidades. Cada punto especifica qué queda excluido.

- **HU-05 – Consultar historial:** consultar el historial según un rango de fechas o una hora exacta.
- **HU-06 – Generar reportes:** generar reportes del historial o del monitoreo de un dispositivo según un rango o parámetros específicos.
- **Más de una red:** controlar más de una red en una misma base de datos.
- **Datos de hardware:** los campos de la tabla `Monitoreo` relacionados con el hardware (`mon_ucpu`, `mon_umem`) no serán funcionales ni se mostrarán o usarán sus datos.
- **Dashboard funcional:** habrá un dashboard, pero solo como estructura visual, sin datos que aporten información avanzada como KPI o métricas.
- **Roles y login:** en esta etapa no se incluyen roles de usuario ni inicio de sesión; la interfaz usa datos estáticos.
- **Detección de cambios de IP:** identificar automáticamente cuándo un dispositivo cambia de dirección IP (mencionado en el objetivo general) no está cubierto por ninguna historia del alcance actual.
- **Carga de imágenes:** el contrato de la API solo maneja la ruta de la imagen (`dis_img`); el mecanismo para subir el archivo desde el formulario (JPG o PNG, máximo 5 MB según Figma) queda pendiente de definir.

---

## 9. Planificación por incrementos

El desarrollo se desglosa en incrementos pequeños para completar cada historia de usuario de forma ordenada. Se organiza en front-end y back-end para asignar mejor a los responsables y aprovechar sus habilidades.

### Incremento 1 (INCR-01): Construir las vistas — Diseño en Figma

**Rama:** `feature/vistas`

**Objetivo:** consolidar las vistas para tener el diseño definitivo y evitar cambios de diseño posteriores.

**Front-End:**

- Crear las vistas de las tablas, los formularios y el index (dashboard) en `resources/views/`, solo como estructura, sin enlazar datos.
- Las vistas de tablas deben mostrar sus columnas más informativas o, si son tarjetas, sus datos más importantes. Ejemplo para Dispositivos: id, nombre, tipo, IP, imagen, ubicación y estado.
- Agregar animaciones y dinamismo a la navegación.
- Verificar que la navegación entre las vistas del sistema sea correcta.

### Incremento 2 (INCR-02): Listar dispositivos en pantalla (HU-01)

**Rama:** `feature/Listar-Dispositivos` · **Endpoint:** `GET /api/dispositivos`

**Objetivo:** ver la información de los dispositivos en la interfaz gráfica y comprobar el funcionamiento de los endpoints.

**Back-End:**

- Insertar manualmente 2 dispositivos de prueba en MySQL (incluidos en el script de la sección 6.7).
- Probar `GET /api/dispositivos` en Thunder Client o RapidAPI Client y verificar que devuelva el arreglo con los dos registros en JSON.
- En JavaScript, usar o crear una función que recorra el arreglo e inserte cada dato en su campo correspondiente de la estructura.

### Incremento 3 (INCR-03): Registrar un nuevo dispositivo (HU-01)

**Rama:** `feature/registrar-dispositivos` · **Endpoint:** `POST /api/dispositivos`

**Objetivo:** agregar un dispositivo a la base de datos y poder verlo en la vista de dispositivos.

**Back-End:**

- Probar `POST /api/dispositivos` en Postman enviando `{ "nombre": "Router 1", "tipo": "RO", "ip": "192.168.1.1", "ubicacion": "Sala de servidores" }` y verificar que devuelva `201 Created`.
- Probar el envío de una IP inválida o duplicada y confirmar que devuelva `422`.
- Validar datos vacíos o compuestos solo por espacios en blanco.
- Verificar qué campos se asignan por defecto (`dis_id`, `dis_stat`, `dis_feing`) e implementar esa lógica al registrar.
- Crear el registro inicial de monitoreo con estado `05` al registrar el dispositivo (RN-05).
- Manejar los mensajes de la API: éxito (`201`), JSON inválido (`400`) y error de validación (`422`).

**Front-End:**

- El formulario será un archivo distinto de la vista de dispositivos.
- Enlazar el formulario para enviar los datos y registrar con éxito. Los datos se envían en formato JSON.
- Mostrar los mensajes de la API en una interfaz comprensible (modal) para éxito y error.
- Verificar que los campos estén validados no solo con controles HTML, sino también en el envío de datos.

### Incremento 4 (INCR-04): Actualizar y eliminar dispositivos (HU-02)

**Rama:** `feature/Actualizar-Eliminar-Dispositivos` · **Endpoints:** `PUT` y `DELETE /api/dispositivos/{id}`

**Objetivo:** permitir modificar o visualizar los datos ya registrados y dar de baja a un dispositivo.

**Back-End:**

- Probar `PUT /api/dispositivos/{id}` y `DELETE /api/dispositivos/{id}` en Thunder Client o RapidAPI Client.
- Manejar los mensajes de retorno de la API (`200`, `404`, `409`, `422`).
- Validar que los datos enviados cumplan el formato y rechazar cambios en los campos de solo lectura (RN-04).
- Bloquear la eliminación de dispositivos con incidencias (RN-06).

**Front-End:**

- Agregar botones de acción en la vista de dispositivos: Editar y Eliminar.
- Al editar, cargar los datos del dispositivo en el formulario.
- Bloquear en el formulario de edición los campos de solo lectura: **ID (`dis_id`), fecha de ingreso (`dis_feing`) y tipo (`dis_tipo`)**.
- Al eliminar, mostrar un modal de confirmación y, si se confirma, un modal de éxito.
- Enviar los datos en formato JSON.

### Incremento 5 (INCR-05): Monitoreo en tiempo real — Ping (HU-03)

**Rama:** `feature/Monitoreo-Dispositivos` · **Endpoints:** `POST /api/monitoreo/ping/{id}` y `POST /api/monitoreo/ping-all`

**Objetivo:** permitir ver si un dispositivo está encendido o apagado y conocer su latencia en la red.

**Back-End:**

- Probar `POST /api/monitoreo/ping/{id}` en Postman hacia una IP real (por ejemplo `127.0.0.1` o `8.8.8.8`) y verificar que devuelva la latencia y el estado (`01`, `02`, `03`, `04` o `05`) según los umbrales de la sección 6.5.
- Probar `POST /api/monitoreo/ping-all` para verificar todos los dispositivos en lote.
- Validar campos vacíos y espacios en blanco cuando un dispositivo se agrega automáticamente al monitoreo.
- Programar la ejecución automática del ping en lote cada 5 minutos (CA-03 de HU-03).
- Generar la incidencia automática cuando un dispositivo queda desconectado (RN-09).
- Manejar los mensajes de retorno de la API.

**Front-End:**

- Al registrar un dispositivo, este debe agregarse automáticamente al monitoreo.
- Agregar un botón **Comprobar Ping** en cada fila: al pulsarlo, mostrar un indicador de carga (spinner), ejecutar `POST /api/monitoreo/ping/{id}` con `fetch`, actualizar el color del badge y mostrar la latencia en milisegundos (ms).
- En la tabla de monitoreo, agregar una insignia (badge) visual para el estado de conexión.
- Agregar un botón superior **Escanear toda la red** que ejecute `POST /api/monitoreo/ping-all` y actualice toda la tabla.

### Incremento 6 (INCR-06): Registro y gestión de incidencias (HU-04)

**Rama:** `feature/Incidencia-Dispositivos` · **Endpoints:** `GET`, `POST /api/incidencias` y `PATCH /api/incidencias/{id}/estado`

**Objetivo:** registrar una incidencia de un dispositivo y darle seguimiento hasta su solución.

**Back-End:**

- Probar en Postman `POST /api/incidencias` vinculando un `dispositivo_id`, y `PATCH /api/incidencias/{id}/estado` para pasar la incidencia de Pendiente (`P`) a En atención (`T`) y a Cerrada (`C`).
- Manejar los mensajes de retorno de la API.
- Verificar la integridad de los datos y que se envíen en el formato establecido.

**Front-End:**

- Listar los registros de incidencias en una tabla con las columnas más importantes.
- Enlazar el formulario para enviar los datos en JSON y registrar en la base de datos.
- Mostrar un mensaje de éxito al registrar.
- Agregar botones de acción para actualizar el estado con rapidez.

---

## 10. Matriz de responsables y gestión de ramas en GitHub

### 10.1 Responsables por incremento

Asignar responsables por incremento permite organizar y delegar mejor las actividades. El equipo usa Git y GitHub para trabajar de forma colaborativa.

| ID | Incremento | Historia | Responsables | Prioridad | Antecedentes | Rama |
|---|---|---|---|---|---|---|
| INCR-01 | Construir las vistas | — | Danna Vinces, Stacy Baluarte | Alta | Ninguno | `feature/vistas` |
| INCR-02 | Listar dispositivos | HU-01 | Leandro Sanchez, Anjali Wiener | Alta | INCR-01 | `feature/Listar-Dispositivos` |
| INCR-03 | Registrar dispositivos | HU-01 | Anjali Wiener, Josue Coutts | Alta | INCR-01 | `feature/registrar-dispositivos` |
| INCR-04 | Actualizar y eliminar dispositivos | HU-02 | Zahir Flores, Stacy Baluarte | Media | INCR-02, INCR-03 | `feature/Actualizar-Eliminar-Dispositivos` |
| INCR-05 | Monitoreo en tiempo real | HU-03 | Zahir Flores, Leandro Sanchez | Media | INCR-01, INCR-03 | `feature/Monitoreo-Dispositivos` |
| INCR-06 | Registro y gestión de incidencias | HU-04 | Josue Coutts, Danna Vinces | Media | INCR-01, INCR-03 | `feature/Incidencia-Dispositivos` |

### 10.2 Gestión de ramas en GitHub

El repositorio de GitHub tiene una rama por cada incremento, donde el equipo colabora y desarrolla las funcionalidades:

- `feature/vistas`
- `feature/Listar-Dispositivos`
- `feature/registrar-dispositivos`
- `feature/Actualizar-Eliminar-Dispositivos`
- `feature/Monitoreo-Dispositivos`
- `feature/Incidencia-Dispositivos`

**Flujo de trabajo:**

1. Cada responsable sube su avance a la rama de su incremento con un commit descriptivo del cambio (por ejemplo: `feat(dispositivos): validar IP duplicada en el registro`).
2. Al completar el incremento, se abre un *pull request* hacia la rama principal.
3. Otro integrante del equipo revisa el cambio antes de integrarlo.
4. Se respeta el orden de antecedentes de la matriz 10.1: un incremento se integra cuando sus antecedentes ya están integrados.

---

## 11. Bitácora de incidencias técnicas del desarrollo

Plantilla para completar al cierre de cada incremento. Registra los hallazgos técnicos ocurridos durante el desarrollo (errores, decisiones, bloqueos y cambios de diseño) y las lecciones aprendidas. No debe confundirse con la tabla `Incidencias` del sistema, que registra fallas de red.

### 11.1 Registro de incidencias técnicas

| ID | Fecha | Incremento | Rama | Descripción del hallazgo | Causa raíz | Solución aplicada | Responsable | Estado |
|---|---|---|---|---|---|---|---|---|
| BIT-01 | | INCR-01 | `feature/vistas` | | | | | |
| BIT-02 | | INCR-02 | `feature/Listar-Dispositivos` | | | | | |
| BIT-03 | | INCR-03 | `feature/registrar-dispositivos` | | | | | |
| BIT-04 | | INCR-04 | `feature/Actualizar-Eliminar-Dispositivos` | | | | | |
| BIT-05 | | INCR-05 | `feature/Monitoreo-Dispositivos` | | | | | |
| BIT-06 | | INCR-06 | `feature/Incidencia-Dispositivos` | | | | | |

*Estados sugeridos: Abierto · En revisión · Resuelto · Descartado. Se pueden agregar tantas filas como hallazgos haya por incremento.*

### 11.2 Lecciones aprendidas

| Incremento | Qué funcionó bien | Qué no funcionó | Lección aprendida | Acción de mejora |
|---|---|---|---|---|
| INCR-01 | | | | |
| INCR-02 | | | | |
| INCR-03 | | | | |
| INCR-04 | | | | |
| INCR-05 | | | | |
| INCR-06 | | | | |

---

## Apéndice A. Registro de auditoría y correcciones aplicadas

### A.1 Hallazgos corregidos

| ID | Hallazgo en el borrador | Corrección aplicada | Sección |
|---|---|---|---|
| A-01 | `dis_id` con longitud 5 y ejemplo `D0001` (4 dígitos) en el texto; el formato real del ejemplo era `D00001`. | `CHAR(6)` con formato `D` + 5 dígitos. Se aplicó la misma lógica a las llaves foráneas `dis_id` de `Monitoreo` e `Incidencias`. | 6.2, 6.3, 6.4 |
| A-02 | `dis_tipo` solo con `PC`, `SW`, `LA`, `RO`; el JSON de ejemplo enviaba `"router"` y Figma muestra "Punto de acceso". | Catálogo único `PC`, `SW`, `LA`, `RO`, `AP`. La API usa el código y devuelve también la descripción. Se agregó `CHECK`. | 6.2.1, 7 |
| A-03 | `incid_fesol` marcada como no nulable. | `NULL` hasta que la incidencia se cierre; `CHECK` que exige fecha cuando el estado es `C`. | 6.4, 6.7 |
| A-04 | `dis_feing`, `mon_fec` e `incid_feing` sin valor por defecto, y `dis_feing` marcada como nulable. | `NOT NULL DEFAULT CURRENT_TIMESTAMP` en las tres columnas. | 6.7 |
| A-05 | `mon_conexion` con 4 estados en el diccionario y 5 códigos en INCR-05 (`01` a `05`); sin criterio de clasificación ("dentro de un rango"). | Catálogo de 5 estados y tabla de umbrales en ms (con pérdida de paquetes). Correspondencia con "activo, inactivo o en falla" de HU-03. | 6.3.1, 6.5 |
| A-06 | `mon_latencia` obligatoria, pero un dispositivo desconectado o sin comprobar no tiene latencia. | `NULL` para los estados `04` y `05`, validado con `CHECK`. | 6.3, 6.7 |
| A-07 | `incid_stat`: `P` "En proceso", `T` "Terminada", `C` "Cerrada" (T y C se solapaban); HU-04 usa pendiente, en atención y solucionada; INCR-06 habla de "abierta a resuelta". | `P` Pendiente, `T` En atención, `C` Cerrada/Solucionada, con transiciones definidas. Alineado con CA-03 de HU-04 y con el `PATCH` de INCR-06. | 4.3, 6.4.3, 7.6 |
| A-08 | HU-02 decía "excepto aquellos que no deban modificarse" sin indicar cuáles. | Campos de solo lectura: `dis_id`, `dis_feing`, `dis_tipo` (RN-04). | 4.3, 6.6, 9 |
| A-09 | Nombre de columna `dis_nombre` en la tabla y `dis_nom` en la descripción; `dis_femod` sin descripción. | Se unificó `dis_nombre` y se describió `dis_femod`. | 6.2 |
| A-10 | Códigos de éxito inconsistentes: "éxito (200)" en un lugar y `201 Created` en otro. | `201` al crear, `200` en el resto de operaciones correctas; `400`, `404`, `409`, `422` definidos. | 7.2 |
| A-11 | Errores de ortografía y estilo: "codgio", "nuleable", "K'Pis", "Automatica", "Descripcion", "Titulo", "quedara", "ayudara", "sera", "Mas", "grafica", "StackerClie" y tildes faltantes, además de IDs con distintos formatos (`HU01`, `HU-01`, `HU2`). | Se corrigieron: "código", "nulable", "KPI", "Automática", etc.; formato `HU-0X` en todo el documento. | General |
| A-12 | `dispositivo_id` en INCR-06 frente a `dis_id` en la base de datos. | La API usa `dispositivo_id`; el mapeo a `dis_id` se documenta en 7.1. | 7.1 |
| A-13 | El campo "función" exigido por CA-01 de HU-01 no tenía columna. | Se registra en `dis_obs` (descripción: función y características). | 4.3 |
| A-14 | `dis_ubi` y `incid_desc` nulables, pero exigidos como mínimos en CA-01 de HU-01 y CA-02 de HU-04. | Ambos `NOT NULL`. | 6.2, 6.4 |
| A-15 | CA-03 de HU-03 exigía monitoreo cada 5 minutos, pero INCR-05 solo contemplaba el ping manual. | Se agregó la tarea programada a INCR-05 (RN-10). | 6.6, 9 |
| A-16 | Los diagramas de flujo de HU-01 y HU-03 no cubrían las validaciones de IP ni el ping; HU-04 no validaba el dispositivo. | Los cuatro flujos se rehicieron en Mermaid con una notación uniforme. | 5.2 |
| A-17 | INCR-04 incluye `DELETE`, que no figura en los criterios de HU-02; faltaba definir qué pasa con las incidencias del dispositivo. | Se documentó el `DELETE`, `ON DELETE RESTRICT` en `Incidencias` y el código `409`. | 6.6, 7.4 |
| A-18 | El objetivo general habla de "generar incidencias automáticamente" e "identificar cambios en las direcciones IP", sin respaldo en las historias. | Se definió la incidencia automática por desconexión (RN-09); la detección de cambios de IP se declaró como exclusión. | 3, 6.6, 8 |

### A.2 Decisiones propuestas que el equipo debe confirmar

1. **Umbrales de latencia (6.5):** 50 ms, 150 ms y 50 % de pérdida son valores de partida; conviene ajustarlos con mediciones reales de la red de los laboratorios.
2. **Significado del código `T`:** se mantiene la letra del borrador, pero con el significado "En atención" para alinearla con HU-04.
3. **`dis_ubi` e `incid_desc` obligatorios (A-14):** cambian la nulabilidad del borrador para coincidir con los criterios de aceptación.
4. **Figma:** falta el campo Ubicación en el formulario y la opción Laptop (`LA`) en el selector de tipo.
5. **Carga de imágenes:** definir cómo se sube el archivo, ya que la API solo guarda la ruta.
6. **Herramienta de pruebas de API:** el borrador mencionaba "StackerClie o RapidApiClie"; se interpretó como Thunder Client o RapidAPI Client. Confirmar.
