<?php

const MENSAJE_ERROR_INTERNO = 'No se pudo completar la operación. Intentá de nuevo.';

function responderExito(array $datos, int $codigo = 200): void
{
    responderJson([
        'ok' => true,
        'datos' => $datos,
    ], $codigo);
}

function responderError(string $mensaje, int $codigo): void
{
    responderJson([
        'ok' => false,
        'mensaje' => $mensaje,
    ], $codigo);
}

function responderErrorInterno(): void
{
    responderError(MENSAJE_ERROR_INTERNO, 500);
}

function responderJson(array $respuesta, int $codigo): void
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');

    $json = json_encode($respuesta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        http_response_code(500);
        echo '{"ok":false,"mensaje":"No se pudo completar la operación. Intentá de nuevo."}';
        return;
    }

    echo $json;
}
