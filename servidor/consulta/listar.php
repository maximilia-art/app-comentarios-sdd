<?php

require_once __DIR__ . '/../compartido/respuesta.php';
require_once __DIR__ . '/../../configuracion/conexion.php';

try {
    $conexion = obtenerConexion();

    $consultaComentarios = $conexion->query(
        'SELECT id, autor, contenido, fechaCreacion
         FROM comentarios
         ORDER BY fechaCreacion DESC, id DESC'
    );
    $comentarios = $consultaComentarios->fetchAll();

    $consultaRespuestas = $conexion->query(
        'SELECT id, comentarioPadre, autor, contenido, fechaCreacion
         FROM respuestas
         ORDER BY comentarioPadre ASC, fechaCreacion ASC, id ASC'
    );
    $respuestasPorComentario = [];

    foreach ($consultaRespuestas->fetchAll() as $respuesta) {
        $comentarioPadre = (int) $respuesta['comentarioPadre'];
        $respuesta['comentarioPadre'] = $comentarioPadre;
        $respuesta['id'] = (int) $respuesta['id'];
        $respuestasPorComentario[$comentarioPadre][] = $respuesta;
    }

    foreach ($comentarios as &$comentario) {
        $comentario['id'] = (int) $comentario['id'];
        $comentario['respuestas'] = $respuestasPorComentario[$comentario['id']] ?? [];
    }
    unset($comentario);

    responderExito($comentarios);
} catch (Throwable $error) {
    responderErrorInterno();
}
