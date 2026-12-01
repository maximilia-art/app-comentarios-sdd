const MENSAJE_ERROR_INTERNO = 'No se pudo completar la operación. Intentá de nuevo.';

const listadoComentarios = document.getElementById('listado-comentarios');
const listaVacia = document.getElementById('lista-vacia');
const mensajeListado = document.getElementById('mensaje-listado');
const plantillaComentario = document.getElementById('plantilla-comentario');

async function leerDatos(respuesta) {
    let resultado;

    try {
        resultado = await respuesta.json();
    } catch {
        throw new Error(MENSAJE_ERROR_INTERNO);
    }

    if (!respuesta.ok || resultado?.ok !== true) {
        const mensaje = typeof resultado?.mensaje === 'string'
            ? resultado.mensaje
            : MENSAJE_ERROR_INTERNO;
        throw new Error(mensaje);
    }

    return resultado.datos;
}

function formatearFecha(fechaCreacion) {
    const fecha = new Date(`${fechaCreacion.replace(' ', 'T')}Z`);

    if (Number.isNaN(fecha.getTime())) {
        throw new Error(MENSAJE_ERROR_INTERNO);
    }

    const dosDigitos = (numero) => String(numero).padStart(2, '0');

    return `${dosDigitos(fecha.getDate())}/${dosDigitos(fecha.getMonth() + 1)}/${fecha.getFullYear()} ${dosDigitos(fecha.getHours())}:${dosDigitos(fecha.getMinutes())}`;
}

function completarFecha(elemento, fechaCreacion) {
    elemento.dateTime = `${fechaCreacion.replace(' ', 'T')}Z`;
    elemento.textContent = formatearFecha(fechaCreacion);
}

function crearElementoComentario(comentario) {
    const fragmento = plantillaComentario.content.cloneNode(true);
    const articulo = fragmento.querySelector('article');

    articulo.dataset.id = comentario.id;
    articulo.querySelector('[data-campo="autor"]').textContent = comentario.autor;
    articulo.querySelector('[data-campo="contenido"]').textContent = comentario.contenido;
    completarFecha(
        articulo.querySelector('[data-campo="fechaCreacion"]'),
        comentario.fechaCreacion
    );

    const contenedorRespuestas = articulo.querySelector('[data-campo="respuestas"]');
    const plantillaRespuesta = contenedorRespuestas.querySelector(
        'template[data-plantilla="respuesta"]'
    );

    for (const respuesta of comentario.respuestas) {
        const fragmentoRespuesta = plantillaRespuesta.content.cloneNode(true);
        const articuloRespuesta = fragmentoRespuesta.querySelector('article');

        articuloRespuesta.querySelector('[data-campo="autor"]').textContent = respuesta.autor;
        articuloRespuesta.querySelector('[data-campo="contenido"]').textContent = respuesta.contenido;
        completarFecha(
            articuloRespuesta.querySelector('[data-campo="fechaCreacion"]'),
            respuesta.fechaCreacion
        );
        contenedorRespuestas.append(fragmentoRespuesta);
    }

    return fragmento;
}

async function cargarComentarios() {
    mensajeListado.hidden = true;
    mensajeListado.textContent = '';

    try {
        const respuesta = await fetch('../servidor/consulta/listar.php');
        const comentarios = await leerDatos(respuesta);

        listadoComentarios.textContent = '';
        listaVacia.hidden = comentarios.length > 0;

        for (const comentario of comentarios) {
            listadoComentarios.append(crearElementoComentario(comentario));
        }
    } catch (error) {
        listaVacia.hidden = true;
        mensajeListado.textContent = error instanceof Error
            ? error.message
            : MENSAJE_ERROR_INTERNO;
        mensajeListado.hidden = false;
    }
}

listadoComentarios.addEventListener('submit', async (evento) => {
    const formulario = evento.target.closest('form[data-formulario="respuesta"]');
    if (!formulario) {
        return;
    }

    evento.preventDefault();

    const articulo = formulario.closest('article[data-id]');
    const mensaje = formulario.querySelector('[data-campo="mensaje"]');
    const boton = formulario.querySelector('button[type="submit"]');
    const datos = new FormData(formulario);

    mensaje.hidden = true;
    mensaje.textContent = '';
    boton.disabled = true;

    try {
        const respuesta = await fetch('../servidor/respuestas/crear.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                comentarioPadre: Number(articulo.dataset.id),
                autor: datos.get('autor'),
                contenido: datos.get('contenido'),
            }),
        });

        await leerDatos(respuesta);
        formulario.reset();
        await cargarComentarios();
    } catch (error) {
        mensaje.textContent = error instanceof Error
            ? error.message
            : MENSAJE_ERROR_INTERNO;
        mensaje.hidden = false;
    } finally {
        boton.disabled = false;
    }
});

cargarComentarios();
