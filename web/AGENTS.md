# AGENTS.md — web/ (aplica solo a web/**)

Reglas acotadas a la interfaz. Complementan el AGENTS.md de la raíz.

- La validación en `web/js/` es solo de comodidad: nunca reemplaza la del servidor. (origen: D-01)
- Mostrá los mensajes de error tal como los devuelve el servidor, sin reescribirlos. (origen: design.md §1)
- La página nunca accede a la base: todo pasa por los endpoints de `servidor/`. (origen: design.md §1)
- Mostrá autor, contenido y fecha de cada comentario y de cada respuesta. (origen: F-COM-002 CA-3 y CA-4)
