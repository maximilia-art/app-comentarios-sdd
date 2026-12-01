# design.md — App de Comentarios

- **Alumno:** Maximiliano Alexis Ruiz Diaz
- **requirements.md de referencia:** specs/001-publicar-comentarios/requirements.md (v0.2-draft)

## 1. Arquitectura general

El sistema es una aplicación cliente-servidor simple. Una página web muestra el listado de comentarios con sus respuestas y los formularios para publicar. Un servidor expone tres operaciones (crear comentario, listar comentarios con sus respuestas y crear respuesta), valida todo lo que recibe, asigna la fecha de creación y guarda la información en una base de datos relacional local. La página nunca escribe directamente en la base: todo pasa por el servidor, que es la única fuente de verdad sobre qué es un comentario válido. Las operaciones responden siempre en un formato de datos estructurado con dos variantes: éxito (con el comentario o respuesta guardado) o error (con el mensaje que la página debe mostrar tal cual).


## 2. Decisiones técnicas (ADR)

### D-01 — La validación de contenido y autor es obligatoria en el servidor y opcional en el cliente
- Contexto: los requisitos exigen rechazar contenidos vacíos, de menos de 3 o de más de 500 caracteres, y nombres de autor vacíos o de más de 50, mostrando mensajes exactos. Cualquier persona puede enviar datos sin pasar por el formulario, porque no hay login.
- Decisión: el servidor valida siempre, antes de guardar, y devuelve el mensaje de error exacto del requirements.md. Antes de medir, recorta los espacios al inicio y al final (RN-008). Las reglas se revisan en este orden: autor vacío, autor demasiado largo, contenido vacío, contenido demasiado corto, contenido demasiado largo; se devuelve el primer error encontrado. El cliente puede repetir las mismas reglas para avisar antes de enviar, pero si no coinciden, manda el servidor.
- Alternativas consideradas: validar solo en el cliente (más simple, pero cualquiera puede saltear el formulario y guardar datos inválidos); validar solo en el servidor (correcto, pero el usuario descubre el error recién después de enviar).
- Justificación: sin autenticación, el servidor es la única barrera confiable. Duplicar en el cliente mejora la experiencia sin cambiar la regla.
- Requisito relacionado: F-COM-001 · CA-2 a CA-6, F-RES-001 · CA-2 a CA-4 y CA-7, RN-001, RN-002, RN-006, RN-007, RN-008.

### D-02 — El orden del listado se calcula en cada consulta a partir de la fecha de creación que asigna el servidor
- Contexto: los comentarios se muestran del más nuevo al más viejo y las respuestas en orden de creación, de la más vieja a la más nueva, debajo de su comentario padre.
- Decisión: la fecha y hora de creación la asigna el servidor al guardar (nunca la envía el cliente). El orden no se guarda: se calcula al consultar, ordenando comentarios por fecha descendente y respuestas por fecha ascendente. Si dos registros tienen la misma fecha, se desempata por el identificador, que es creciente.
- Alternativas consideradas: guardar una posición precalculada en cada registro (obliga a recalcular posiciones al insertar y no aporta nada sin paginación); usar la hora que envía el navegador (depende del reloj de cada usuario y se puede falsear).
- Justificación: con el volumen esperado (app educativa, sin paginación en v1) ordenar al consultar es suficiente y no hay estado extra que mantener coherente. Que el servidor asigne la fecha cumple la regla de registro automático.
- Requisito relacionado: F-COM-002 · CA-1, F-RES-001 · CA-5, RN-003.

### D-03 — Comentario y Respuesta son entidades separadas; la respuesta solo puede referenciar a un comentario
- Contexto: las respuestas tienen un solo nivel de profundidad, un comentario puede tener muchas respuestas y no se puede responder a un comentario inexistente.
- Decisión: se guardan como dos entidades distintas. Cada respuesta guarda una referencia obligatoria a su comentario padre, y esa referencia solo puede apuntar a un Comentario, nunca a otra Respuesta. Así el límite de un nivel queda garantizado por la estructura de los datos. Al crear una respuesta, el servidor verifica que el comentario padre exista; si no existe, rechaza el envío con el mensaje de F-RES-001 · CA-6.
- Alternativas consideradas: una sola entidad "mensaje" con un padre opcional (más flexible, pero permite respuestas a respuestas y obliga a validar la profundidad a mano).
- Justificación: el modelo de dominio del requirements.md ya separa ambas entidades, y la estructura hace imposible violar RN-004 por error.
- Requisito relacionado: F-RES-001 · CA-1, F-RES-001 · CA-6, RN-004, RN-005.

### D-04 — Cada alta se guarda completa o no se guarda
- Contexto: crear un comentario o una respuesta implica validar, asignar fecha y persistir.
- Decisión: cada alta es una única operación de guardado: o queda el registro completo, o no queda nada y se devuelve un error. No hay guardados parciales ni registros "en borrador".
- Alternativas consideradas: guardar primero y validar después, marcando los inválidos (deja basura en la base y complica el listado).
- Justificación: el listado debe mostrar solo comentarios y respuestas válidos y completos (autor, contenido y fecha).
- Requisito relacionado: F-COM-001 · CA-1, F-COM-002 · CA-3, F-COM-002 · CA-4.


## 3. Estructura de módulos

- Módulo de comentarios — recibe, valida y persiste: recibe el envío del formulario de comentario, normaliza el texto, aplica las reglas de contenido y autor (D-01), asigna la fecha de creación y guarda el comentario en una sola operación (D-02, D-04). Zona del requirements: F-COM-001, RN-001, RN-002, RN-003, RN-006, RN-007, RN-008.
- Módulo de respuestas — recibe, valida y persiste: recibe el envío del formulario de respuesta, aplica las mismas reglas de contenido y autor que los comentarios (D-01), verifica que el comentario padre exista (D-03), asigna la fecha y guarda la respuesta en una sola operación (D-04). Zona del requirements: F-RES-001, RN-004, RN-005.
- Módulo de consulta y orden — lista: obtiene todos los comentarios con sus respuestas, aplica el orden de D-02 y entrega los datos que la página necesita (autor, contenido, fecha) o la indicación de que no hay comentarios. Zona del requirements: F-COM-002, F-RES-001 · CA-5.
- Interfaz web — muestra: dibuja el listado, los formularios y los mensajes de error o de lista vacía tal como los devuelve el servidor.


## 4. Fuera de alcance técnico

- Cachear el listado de comentarios — se descartó porque obliga a invalidar el caché en cada alta y el volumen de una app educativa no lo justifica.
- Actualización en tiempo real del listado (que los comentarios ajenos aparezcan sin recargar) — se descartó porque ningún criterio de aceptación lo pide y suma la complejidad de una conexión permanente; el listado se actualiza al cargar la página y después de publicar.
- Paginación o carga incremental — se descartó porque el requirements.md la deja fuera del alcance de la v1; D-02 asume que se traen todos los comentarios.
- Un modelo genérico de "mensajes" anidados a cualquier profundidad — se descartó por las razones de D-03.


## 5. Dudas técnicas pendientes

- Caracteres especiales y emojis: RN-008 dice que el largo se mide en caracteres, pero algunos emojis se componen de varios caracteres internos. ¿Un emoji compuesto cuenta como 1 o como varios? Además, la base tiene que guardar tildes y emojis sin romperlos (la v0.1 del requirements.md ya mostraba caracteres mal codificados).
- Envíos duplicados: ¿qué pasa si el mismo usuario presiona dos veces "enviar" o envía dos comentarios iguales al mismo tiempo? Hoy se guardarían los dos.
- Contenido con etiquetas o enlaces: si alguien escribe texto con formato de página web, ¿se muestra como texto literal o se interpreta? Lo seguro es mostrarlo siempre como texto, pero el requirements.md no lo dice.
- Fecha de creación (resuelto): `fechaCreacion` se guarda siempre en UTC, asignada por el servidor, y la página la muestra en horario local con el formato `dd/mm/aaaa hh:mm`. Esta convención evita que comentarios y respuestas se guarden o interpreten con zonas horarias distintas, y mantiene coherentes su visualización y orden.

---

### Correcciones al requirements.md detectadas al trazar este diseño (aplicadas en la v0.2)

<!-- corregido por: revisión propia del requirements.md al trazar el design.md (no proviene de la puesta en común) -->
- Mínimo de 3 caracteres sin regla ni criterio: las entidades decían "de 3 a 500" pero ninguna regla lo exigía y no había mensaje de error. Se agregó RN-006 y los criterios F-COM-001 · CA-4 y F-RES-001 · CA-4. D-01 ahora los cita.

<!-- corregido por: revisión propia del requirements.md al trazar el design.md (no proviene de la puesta en común) -->
- Alcance contradictorio en la sección 6: un bloque "FUERA del alcance" listaba ítems de la v1 (crear sin login, listar, responder, validar, guardar). Se unificaron bajo "DENTRO del alcance".

<!-- corregido por: revisión propia del requirements.md al trazar el design.md (no proviene de la puesta en común) -->
- Autor y mensajes de respuestas sin definir: se agregó RN-007 (autor obligatorio, máximo 50 caracteres) con sus criterios, los mensajes exactos de error de las respuestas y el caso de responder a un comentario inexistente (F-RES-001 · CA-6), que D-03 resuelve.
