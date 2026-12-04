# requirements.md - App de Comentarios

- **Nombre del proyecto:** App de Comentarios
- **Versión del documento:** 0.2-draft
- **Estado:** EN CONSTRUCCIÓN
- **Semana:** 3 - SDD I (Spec First)
- **Autor:** Maximiliano Alexis Ruiz Diaz

> **Nota:** este es el documento de especificación (el QUÉ).

## 1. Contexto y objetivos

App web educativa para demostración de conceptos de ingeniería de software, específicamente para entender los efectos del vibe coding y el uso de especificación. La usan los alumnos y docentes del trayecto, que escriben comentarios y respuestas sin autenticación para debatir y analizar alternativas de diseño e implementación de la propia app.

---

## 2. Glosario

- **Comentario:** Texto publicado por un usuario sin login, que contiene una opinión o análisis sobre la app de comentarios.
- **Respuesta:** Devolución textual vinculada a un comentario padre, que continúa la conversación iniciada por el comentario.
- **Autor:** Persona que escribe un comentario o respuesta. No requiere login y se identifica con el nombre ingresado en el formulario.

---

## 3. Entidades del dominio

### Comentario

- id - identificador único
- autor - nombre ingresado en el formulario, texto de 1 a 50 caracteres
- contenido - texto de 3 a 500 caracteres
- fechaCreacion - fecha y hora, asignada automáticamente al guardar

### Respuesta

- id - identificador único
- comentarioPadre - referencia al comentario al que responde
- autor - nombre ingresado en el formulario, texto de 1 a 50 caracteres
- contenido - texto de 3 a 500 caracteres
- fechaCreacion - fecha y hora, asignada automáticamente al guardar

### Relaciones

- Un Comentario puede tener cero o más respuestas.
- Una Respuesta pertenece a exactamente un Comentario.

---

## 4. Reglas de negocio (RN-xxx)

- RN-001: El contenido de un comentario o respuesta nunca puede estar vacío ni ser solo espacios en blanco.
- RN-002: El contenido de un comentario o respuesta no puede superar los 500 caracteres.
- RN-003: Todo comentario o respuesta debe registrar automáticamente la fecha y hora de creación en el momento en que se guarda.
- RN-004: Las respuestas se pueden hacer solo a comentarios, no a otras respuestas (máximo 1 nivel de profundidad).
- RN-005: Un comentario puede recibir más de una respuesta.
<!-- corregido por: revisión propia — las entidades decían "de 3 a 500 caracteres" pero ninguna regla exigía el mínimo -->
- RN-006: El contenido de un comentario o respuesta debe tener al menos 3 caracteres.
<!-- corregido por: revisión propia — el autor no tenía reglas (obligatoriedad ni largo máximo) -->
- RN-007: El nombre del autor es obligatorio (no puede estar vacío ni ser solo espacios) y no puede superar los 50 caracteres.
- RN-008: Los largos de contenido y autor se miden en caracteres, después de quitar los espacios al inicio y al final del texto.

---

## 5. Features (F-xxx-000)

### F-COM-001: Crear un comentario

**Historia de usuario:** Como usuario visitante, quiero escribir un comentario sin necesidad de login, para participar en el debate sobre la app.

**Criterios de aceptación:**

- CA-1: Dado que el formulario está visible y el usuario ingresa un nombre válido y un texto válido (entre 3 y 500 caracteres), cuando envía el formulario, entonces el comentario se guarda y aparece en la lista.
- CA-2: Dado que el usuario ingresa un texto de más de 500 caracteres, cuando intenta enviar, entonces el sistema rechaza el envío y muestra el mensaje "El comentario no puede superar los 500 caracteres".
- CA-3: Dado que el usuario intenta enviar un formulario sin texto o solo con espacios, cuando envía, entonces el sistema rechaza el envío y muestra el mensaje "El comentario no puede estar vacío".
- CA-4: Dado que el usuario ingresa un texto de 1 o 2 caracteres, cuando envía, entonces el sistema rechaza el envío y muestra el mensaje "El comentario debe tener al menos 3 caracteres".
- CA-5: Dado que el usuario deja el nombre vacío o solo con espacios, cuando envía, entonces el sistema rechaza el envío y muestra el mensaje "El nombre es obligatorio".
- CA-6: Dado que el usuario ingresa un nombre de más de 50 caracteres, cuando envía, entonces el sistema rechaza el envío y muestra el mensaje "El nombre no puede superar los 50 caracteres".

**Fuera de alcance de esta feature:** edición y borrado de los comentarios, like y reacciones.

### F-COM-002: Listar comentarios

**Historia de usuario:** Como visitante, quiero ver todos los comentarios existentes, para enterarme de qué opinan otros sobre la app.

**Criterios de aceptación:**

- CA-1: Dado que existen comentarios guardados, cuando se carga la página, entonces se muestran todos ordenados del más nuevo al más viejo por fecha de creación.
- CA-2: Dado que no hay comentarios, cuando se carga la página, entonces se muestra el mensaje "Aún no hay comentarios. ¡Sé el primero!".
- CA-3: Dado que un comentario está guardado, cuando se muestra en la lista, entonces se ve el nombre del autor, el contenido y la fecha de creación.
- CA-4: Dado que una respuesta está guardada, cuando se muestra debajo de su comentario, entonces se ve el nombre del autor, el contenido y la fecha de creación.

**Fuera de alcance de esta feature:** paginación, búsqueda y filtrado.

### F-RES-001: Responder a un comentario

**Historia de usuario:** Como visitante, quiero responder a un comentario existente, para aportar información específica sobre lo que otro usuario dijo.

**Criterios de aceptación:**

- CA-1: Dado que existe un comentario padre, cuando el usuario escribe una respuesta válida y la envía, entonces la respuesta se guarda y se muestra debajo de su comentario padre.
<!-- corregido por: revisión propia — el CA original decía "el mensaje de error correspondiente" sin definir el texto exacto -->
- CA-2: Dado que el usuario intenta enviar una respuesta sin texto o solo con espacios, cuando envía, entonces el sistema rechaza el envío y muestra el mensaje "La respuesta no puede estar vacía".
- CA-3: Dado que el usuario intenta enviar una respuesta de más de 500 caracteres, cuando envía, entonces el sistema rechaza el envío y muestra el mensaje "La respuesta no puede superar los 500 caracteres".
- CA-4: Dado que el usuario intenta enviar una respuesta de 1 o 2 caracteres, cuando envía, entonces el sistema rechaza el envío y muestra el mensaje "La respuesta debe tener al menos 3 caracteres".
- CA-5: Dado que un comentario tiene respuestas, cuando se muestra en la página, entonces todas sus respuestas se muestran anidadas debajo de él, en orden de creación (de la más vieja a la más nueva).
- CA-6: Dado que el comentario padre no existe, cuando el usuario intenta enviar una respuesta, entonces el sistema rechaza el envío y muestra el mensaje "El comentario al que querés responder no existe".
- CA-7: Las reglas del nombre del autor son las mismas que en F-COM-001 · CA-5 y CA-6.

**Fuera de alcance de esta feature:** edición y borrado de las respuestas, respuestas a respuestas, like y reacciones.

---

## 6. Alcance del proyecto

<!-- corregido por: revisión propia — un bloque "FUERA del alcance" listaba ítems que son de la v1; se unificaron en DENTRO -->
### DENTRO del alcance (v1)

- Creación de comentarios sin login (F-COM-001)
- Listado de comentarios ordenados cronológicamente, con sus respuestas (F-COM-002)
- Respuestas de 1 nivel de profundidad (F-RES-001)
- Validaciones de contenido y autor según RN-001, RN-002, RN-006, RN-007 y RN-008
- Almacenamiento en base de datos local

### FUERA del alcance de la v1 (futuras versiones)

- Autenticación y login de usuarios
- Edición de comentarios existentes
- Borrado de comentarios
- Moderación de contenido
- Sistema de likes o reacciones
- Búsqueda y filtrado de comentarios
- Paginación

---

## 7. Pendientes para Semana 4 (design.md)

> Estos puntos se tratan en el design.md. Los que son de implementación concreta (motor, rutas exactas, framework) quedan para la Semana 5.

- Definir estructura de datos (Comentarios y Respuestas)
- Decidir motor de base de datos (propuesta: MySQL con XAMPP)
- Definir operaciones del servidor para crear, listar y responder
- Decidir si usar PHP procedural o framework
- Definir estrategia de validación en el servidor
- Determinar formato de respuesta del servidor


---

## 8. Requisitos de seguridad (RNF-SEG-xxx)

> Agregados en la Semana 11. Cada uno tiene una prueba en `pruebas/seguridad_test.php`, que corre como quality gate obligatorio en cada Pull Request.

### RNF-SEG-001: Consultas preparadas

Toda consulta a la base de datos se hace con un texto de consulta fijo; los datos que llegan del usuario viajan siempre como parámetros y nunca se concatenan dentro del SQL. (Riesgo que cubre: inyección SQL.)

**Criterios de aceptación:**

- **CA-1:** Dado cualquier archivo PHP de `servidor/` o `configuracion/`, cuando llama a `prepare()`, `query()` o `exec()`, entonces el primer argumento es un texto fijo, sin variables, sin interpolación y sin concatenación.

### RNF-SEG-002: Lo que escribe el usuario se muestra como texto

El autor y el contenido de comentarios y respuestas se muestran siempre como texto: el navegador nunca los interpreta como HTML ni como código. (Riesgo que cubre: XSS.)

**Criterios de aceptación:**

- **CA-1:** Dado un comentario cuyo contenido es `<script>alert(1)</script>`, cuando se muestra en la página, entonces se ve como texto literal y no se ejecuta.
- **CA-2:** Dado el código de `web/js/`, cuando se revisa, entonces no usa `innerHTML`, `outerHTML`, `insertAdjacentHTML` ni `document.write` para mostrar datos; la única excepción es vaciar un elemento asignando una cadena vacía.

---

### Historial de cambios

- **0.3 (Semana 11):** se agregó la sección 8 con los requisitos de seguridad RNF-SEG-001 (consultas preparadas) y RNF-SEG-002 (mostrar lo que escribe el usuario como texto), con sus criterios de aceptación y su prueba automática.
- **0.2-draft (Semana 4):** se corrigió el alcance contradictorio de la sección 6; se agregaron RN-006 (mínimo de 3 caracteres), RN-007 (reglas del autor) y RN-008 (cómo se miden los largos); se definieron los mensajes de error de las respuestas; se agregaron criterios para respuesta a comentario inexistente y para lo que se muestra de cada respuesta; se unificó el glosario con el contexto; se corrigió la redacción de RN-005, la codificación de caracteres y el nombre del documento de diseño.
- **0.1-draft (Semana 3):** versión inicial.
