# AGENTS.md — servidor/ (aplica solo a servidor/**)

Reglas acotadas al servidor. Complementan el AGENTS.md de la raíz y no compiten con él.

- Usá siempre las reglas de `servidor/compartido/validacion.php`; no copies validaciones dentro de cada endpoint. (origen: D-01)
- Devolvé toda respuesta a través de `servidor/compartido/respuesta.php`, con el formato de éxito o error. (origen: design.md §1)
- Asigná y guardá `fechaCreacion` en UTC en el servidor al momento de guardar; no uses `NOW()` de MySQL porque guarda la hora local. Para datos cargados manualmente, usá `UTC_TIMESTAMP()`. (origen: RN-003, D-02)
- En `servidor/respuestas/`, verificá que el comentario padre exista antes de guardar. (origen: D-03)
- Usá consultas preparadas para todo acceso a la base; nunca concatenes datos del usuario en una consulta. (origen: D-01, el servidor es la única barrera confiable)
