# AGENTS.md — App de Comentarios

## Propósito

App web educativa, cliente-servidor simple, para publicar comentarios sin login, responderlos (un solo nivel) y listarlos. La especificación manda: antes de proponer o escribir nada, leé `specs/001-publicar-comentarios/requirements.md` (qué hacer) y `specs/001-publicar-comentarios/design.md` (cómo organizarlo). Si algo de este archivo contradice la spec, gana la spec y avisás.

## Stack

- Usá PHP en el servidor, MySQL como base de datos (entorno local XAMPP) y HTML, CSS y JavaScript mínimos en el cliente. (origen: requirements.md §7, pendiente "motor de base de datos" y "PHP procedural o framework")
- No agregues frameworks, librerías ni gestores de dependencias sin pedirlo primero. (origen: requirements.md §7, decisión de framework todavía abierta)

## Reglas que no se negocian

1. Validá siempre en el servidor, antes de guardar; la validación del cliente es solo de comodidad y nunca es la única barrera. (origen: D-01)
2. Recortá los espacios al inicio y al final antes de medir cualquier largo. (origen: RN-008 + D-01)
3. Rechazá contenido vacío, de menos de 3 o de más de 500 caracteres, y autor vacío o de más de 50, usando exactamente los mensajes del requirements.md. (origen: RN-001, RN-002, RN-006, RN-007 + F-COM-001 CA-2 a CA-6 + F-RES-001 CA-2 a CA-4)
4. Validá en este orden y devolvé el primer error: autor vacío, autor largo, contenido vacío, contenido corto, contenido largo. (origen: D-01)
5. Asigná la fecha de creación en el servidor al guardar; nunca la tomes del cliente. (origen: RN-003 + D-02)
6. Guardá siempre `fechaCreacion` en UTC y mostrá la fecha en la página en horario local con formato `dd/mm/aaaa hh:mm`. (origen: RN-003 + D-02 + F-COM-002 CA-3)
7. No guardes el orden: calculalo al consultar. Comentarios del más nuevo al más viejo, respuestas de la más vieja a la más nueva, desempate por id. (origen: D-02 + F-COM-002 CA-1 + F-RES-001 CA-5)
8. Mantené Comentario y Respuesta como entidades separadas; una respuesta solo referencia a un comentario, nunca a otra respuesta. (origen: RN-004 + D-03)
9. Antes de guardar una respuesta, verificá que el comentario padre exista; si no, rechazá con el mensaje de F-RES-001 CA-6. (origen: D-03 + F-RES-001 CA-6)
10. Cada alta se guarda completa o no se guarda: nada de guardados parciales. (origen: D-04)
11. Respondé siempre con un formato estructurado de éxito (registro guardado) o error (mensaje para mostrar tal cual). (origen: design.md §1 Arquitectura)

## Convenciones

- Usá los nombres de campo del requirements.md: `id`, `autor`, `contenido`, `fechaCreacion`, `comentarioPadre`. Sin sinónimos ni traducciones. (origen: requirements.md §3 Entidades)
- Nombres de archivos, funciones y variables en español, siguiendo el glosario. (origen: requirements.md §2 Glosario)

## Arquitectura

- Respetá los módulos del design.md: comentarios (recibe, valida, persiste), respuestas (recibe, valida, verifica padre, persiste), consulta y orden (lista), e interfaz web (muestra). No los mezcles en un solo archivo. (origen: design.md §3)
- La página nunca accede a la base: todo pasa por el servidor. (origen: design.md §1)
- No cambies nombres ni ubicación de archivos o carpetas existentes sin preguntarme antes. (origen: design.md §3, la estructura de módulos ya está acordada)
<!-- Agregada en la Semana 6: en la Semana 5 el agente renombró web/index.php a web/index.html sin avisar. -->

## Qué no hacer

- No implementes login, edición, borrado, moderación, likes, búsqueda ni paginación. (origen: requirements.md §6 Fuera del alcance v1)
- No agregues caché ni actualización en tiempo real. (origen: design.md §4)
- No resuelvas por tu cuenta las dudas abiertas del design.md §5 (emojis, envíos duplicados, HTML en el contenido): preguntá. (origen: design.md §5)
- Si algo no está en la spec, preguntá antes de decidir. (origen: principio SDD, requirements.md + design.md mandan)

## Cómo verificar

- Antes de dar una tarea por terminada, decí qué requisito (RN, CA o D) cumple cada cambio.
- Si un caso no tiene prueba, señalalo en vez de asumir que está cubierto.

## Seguridad de datos (servidor MCP de MySQL)

<!-- Agregado en la Semana 7: conexión del agente a la base por MCP. -->
- Usá el servidor MCP `mysql-comentarios` solo para leer el esquema y consultar datos; nunca para modificar la base. (origen: plan de conexión Semana 7, permiso mínimo)
- El servidor se conecta con el usuario `agente_lectura`, que solo tiene permiso SELECT sobre `app_comentarios_sdd`. No pidas ni uses el usuario `root`. (origen: plan de conexión Semana 7)
- Si un cambio necesita tocar la base (crear o alterar tablas, insertar o borrar datos), proponé la sentencia SQL y esperá a que una persona la ejecute en phpMyAdmin. (origen: plan de conexión Semana 7, escrituras con aprobación humana; Semana 6, corrección de datos)
- Nunca escribas contraseñas, tokens ni credenciales en archivos del proyecto ni en el chat. La contraseña del servidor MCP vive en la variable de entorno de Windows `MYSQL_PASS`; los archivos de configuración (`.mcp.json`, `opencode.json`) solo la referencian. (origen: plan de conexión Semana 7)
- Las longitudes de VARCHAR se miden en caracteres internos (code points), no en caracteres visibles: un emoji compuesto puede contar 5 o más. No asumas que la base garantiza un máximo "visible". (origen: plan de conexión Semana 7, prueba por MCP; RN-008; design.md §5)
- No muestres en el chat datos personales reales de la base; para analizar, alcanza con la estructura y conteos. (origen: plan de conexión Semana 7)

## Protocolo de memoria (Engram)

<!-- Agregado en la Semana 10: en la prueba del martes, sin este bloque, el agente no buscó en la memoria y propuso un formato de pruebas distinto al decidido. -->
- Proyecto: app-comentarios-sdd
- AL INICIAR una sesión: buscar memorias del proyecto relacionadas con la tarea antes de proponer nada.
- AL DECIDIR algo de diseño: guardar tipo "decision" con qué, por qué y dónde.
- AL RESOLVER un bug: guardar tipo "bugfix" con causa raíz y cómo se detectó.
- AL TERMINAR una sesión: guardar un resumen (hecho, pendiente, próximos pasos).
- NUNCA guardar secretos, credenciales ni datos personales.
- Si una memoria contradice la spec, gana la spec: avisar y proponer corregir la memoria.
- Si una herramienta de memoria falla, mostrar el error y no cambiar de alcance (proyecto o personal) ni de proyecto sin preguntar. (origen: laboratorio Semana 10, el agente pasó solo a memoria personal)
