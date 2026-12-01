<?php

require_once __DIR__ . '/base_datos.php';

function obtenerConexion(): PDO
{
    $dsn = 'mysql:host=' . HOST_BASE_DATOS . ';dbname=' . NOMBRE_BASE_DATOS . ';charset=utf8mb4';

    return new PDO($dsn, USUARIO_BASE_DATOS, CONTRASENA_BASE_DATOS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
