<?php

require_once __DIR__ . '/../compartido/respuesta.php';
require_once __DIR__ . '/../compartido/validacion.php';
require_once __DIR__ . '/../../configuracion/conexion.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responderError('La solicitud no es válida.', 400);
        exit;
    }

    $cuerpo = file_get_contents('php://input');
    if ($cuerpo === false) {
        responderError('La solicitud no es válida.', 400);
        exit;
    }

    $solicitud = json_decode($cuerpo);
    if (json_last_error() !== JSON_ERROR_NONE || !is_object($solicitud)) {
        responderError('La solicitud no es válida.', 400);
        exit;
    }

    if (
        !property_exists($solicitud, 'comentarioPadre')
        || !is_int($solicitud->comentarioPadre)
        || $solicitud->comentarioPadre <= 0
    ) {
        responderError('El comentario al que querés responder no existe', 404);
        exit;
    }

    $resultadoValidacion = validarAutorYContenido(
        $solicitud->autor ?? null,
        $solicitud->contenido ?? null,
        'respuesta'
    );

    if ($resultadoValidacion['mensaje'] !== null) {
        responderError($resultadoValidacion['mensaje'], 400);
        exit;
    }

    $conexion = obtenerConexion();
    $consultaPadre = $conexion->prepare('SELECT id FROM comentarios WHERE id = :id');
    $consultaPadre->execute(['id' => $solicitud->comentarioPadre]);

    if ($consultaPadre->fetch() === false) {
        responderError('El comentario al que querés responder no existe', 404);
        exit;
    }

    $fechaCreacion = gmdate('Y-m-d H:i:s');
    $consulta = $conexion->prepare(
        'INSERT INTO respuestas (comentarioPadre, autor, contenido, fechaCreacion)
         VALUES (:comentarioPadre, :autor, :contenido, :fechaCreacion)'
    );
    $consulta->execute([
        'comentarioPadre' => $solicitud->comentarioPadre,
        'autor' => $resultadoValidacion['autor'],
        'contenido' => $resultadoValidacion['contenido'],
        'fechaCreacion' => $fechaCreacion,
    ]);

    responderExito([
        'id' => (int) $conexion->lastInsertId(),
        'comentarioPadre' => $solicitud->comentarioPadre,
        'autor' => $resultadoValidacion['autor'],
        'contenido' => $resultadoValidacion['contenido'],
        'fechaCreacion' => $fechaCreacion,
    ], 201);
} catch (Throwable $error) {
    responderErrorInterno();
}
