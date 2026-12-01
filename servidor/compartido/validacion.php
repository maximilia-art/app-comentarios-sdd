<?php

function validarAutorYContenido($autor, $contenido, string $tipo): array
{
    if ($tipo !== 'comentario' && $tipo !== 'respuesta') {
        throw new InvalidArgumentException('El tipo de registro no es válido.');
    }

    $autor = is_string($autor) ? trim($autor) : '';
    $contenido = is_string($contenido) ? trim($contenido) : '';
    $mensajes = $tipo === 'comentario'
        ? [
            'vacio' => 'El comentario no puede estar vacío',
            'corto' => 'El comentario debe tener al menos 3 caracteres',
            'largo' => 'El comentario no puede superar los 500 caracteres',
        ]
        : [
            'vacio' => 'La respuesta no puede estar vacía',
            'corto' => 'La respuesta debe tener al menos 3 caracteres',
            'largo' => 'La respuesta no puede superar los 500 caracteres',
        ];
    $mensaje = null;

    if ($autor === '') {
        $mensaje = 'El nombre es obligatorio';
    } elseif (mb_strlen($autor, 'UTF-8') > 50) {
        $mensaje = 'El nombre no puede superar los 50 caracteres';
    } elseif ($contenido === '') {
        $mensaje = $mensajes['vacio'];
    } elseif (mb_strlen($contenido, 'UTF-8') < 3) {
        $mensaje = $mensajes['corto'];
    } elseif (mb_strlen($contenido, 'UTF-8') > 500) {
        $mensaje = $mensajes['largo'];
    }

    return [
        'autor' => $autor,
        'contenido' => $contenido,
        'mensaje' => $mensaje,
    ];
}
