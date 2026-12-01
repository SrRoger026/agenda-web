# AgendaWeb

Aplicación web de gestión personal de eventos y actividades desarrollada como proyecto integrador de la asignatura **Desarrollo de Aplicaciones Web (IFC-1021)**. Permite a cada usuario administrar su propia agenda de forma segura desde cualquier navegador, combinando renderizado en servidor (PHP) con consultas asíncronas en tiempo real (AJAX / JSON).

## Funcionalidades principales

- **Autenticación y aislamiento por usuario:** Registro de cuentas nuevas con contraseñas cifradas (`password_hash`), inicio y cierre de sesión con variables de sesión en PHP y aislamiento estricto de datos por `usuario_id`.
- **Gestión completa de eventos (CRUD):** Creación, visualización en tarjetas, edición y eliminación de eventos con validación de datos, consultas preparadas (`mysqli` con `bind_param`) y protección contra XSS.
- **Categorización y resumen:** Clasificación de eventos por categoría (*Estudio*, *Trabajo*, *Personal*, *Ocio / Deporte*) con contadores dinámicos.
- **Búsqueda y filtrado (Servidor y AJAX):**
  - Filtrado tradicional por texto y categoría en `index.php`.
  - Búsqueda en vivo sin recargar la página en `explorar.php` mediante `fetch`, *debounce* de 300 ms y manejo de estados de error (`401`, `500` y sin conexión).
- **API REST en JSON:** Endpoint `api.php` que expone los eventos del usuario autenticado en formato JSON estructurado.

## Tecnologías

- **Backend:** PHP 8+
- **Base de datos:** MySQL / MariaDB (`mysqli` con sentencias preparadas)
- **Frontend:** HTML5, CSS3, JavaScript (ES6+, `fetch` API, manipulación segura del DOM)
- **Despliegue y control de versiones:** DomCloud y Git / GitHub

## Estructura del proyecto

```text
AgendaWeb/
├── index.php               # Vista principal (CRUD y búsqueda en servidor)
├── explorar.php            # Vista AJAX con filtrado en vivo sin recarga
├── api.php                 # Endpoint JSON de eventos por usuario
├── registrar.php           # Formulario y alta de nuevos eventos
├── editar.php              # Edición de eventos existentes
├── borrar.php              # Eliminación de eventos
├── registro.php            # Registro de nuevos usuarios
├── login.php               # Inicio de sesión
├── logout.php              # Cierre de sesión
├── conexion.ejemplo.php    # Plantilla de conexión a la base de datos
├── db.sql                  # Script inicial de estructura de tablas
├── migracion_p5.sql        # Migración de categorías
├── migracion_p8.sql        # Migración de usuarios y relación con eventos
├── styles.css              # Hoja de estilos principal
├── js/
│   └── explorar.js         # Lógica AJAX (fetch, debounce y renderizado DOM)
└── partes/
    └── sesion.php          # Guardia de autenticación de sesión