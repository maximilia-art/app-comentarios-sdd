<?php
// Prueba de seguridad · RNF-SEG-001 y RNF-SEG-002 (specs/001-publicar-comentarios/requirements.md)
// Convención del proyecto: PHP sin librerías, una línea por caso con OK / FALLA / PENDIENTE,
// resumen "N de M casos OK" y código de salida 1 si hay alguna FALLA.
// Se corre desde la raíz del repositorio: php pruebas/seguridad_test.php

$raiz = dirname(__DIR__);
$resultados = [];

function registrar(array &$resultados, string $estado, string $caso, string $detalle = ''): void
{
    $resultados[] = $estado;
    echo $estado . ': ' . $caso . ($detalle !== '' ? ' — ' . $detalle : '') . PHP_EOL;
}

function archivosCon(string $carpeta, string $extension): array
{
    if (!is_dir($carpeta)) {
        return [];
    }
    $lista = [];
    $iterador = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($carpeta, FilesystemIterator::SKIP_DOTS));
    foreach ($iterador as $archivo) {
        if ($archivo->isFile() && strtolower($archivo->getExtension()) === $extension) {
            $lista[] = $archivo->getPathname();
        }
    }
    sort($lista);
    return $lista;
}

// Devuelve los problemas de un archivo PHP: llamadas a prepare/query/exec cuyo primer
// argumento no es un texto fijo (tiene variables, concatenación o llamadas).
function consultasInseguras(string $ruta): array
{
    $tokens = token_get_all(file_get_contents($ruta));
    $problemas = [];
    $total = count($tokens);
    for ($i = 0; $i < $total; $i++) {
        $t = $tokens[$i];
        if (!is_array($t) || $t[0] !== T_OBJECT_OPERATOR) {
            continue;
        }
        $j = $i + 1;
        while ($j < $total && is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) {
            $j++;
        }
        if ($j >= $total || !is_array($tokens[$j]) || $tokens[$j][0] !== T_STRING) {
            continue;
        }
        $metodo = strtolower($tokens[$j][1]);
        if (!in_array($metodo, ['prepare', 'query', 'exec'], true)) {
            continue;
        }
        $linea = $tokens[$j][2];
        $k = $j + 1;
        while ($k < $total && is_array($tokens[$k]) && $tokens[$k][0] === T_WHITESPACE) {
            $k++;
        }
        if ($k >= $total || $tokens[$k] !== '(') {
            continue;
        }
        // Recorrer el primer argumento hasta la coma o el paréntesis que lo cierra.
        $nivel = 0;
        $seguro = true;
        for ($m = $k + 1; $m < $total; $m++) {
            $tok = $tokens[$m];
            if ($tok === '(' || $tok === '[') { $nivel++; continue; }
            if ($tok === ')' || $tok === ']') { if ($nivel === 0) { break; } $nivel--; continue; }
            if ($tok === ',' && $nivel === 0) { break; }
            if (is_array($tok)) {
                if (in_array($tok[0], [T_WHITESPACE, T_COMMENT, T_CONSTANT_ENCAPSED_STRING], true)) {
                    continue;
                }
                $seguro = false; // variable, función, heredoc con variables, etc.
            } elseif ($tok === '.' || $tok === '"') {
                $seguro = false; // concatenación o texto con variables interpoladas
            }
        }
        if (!$seguro) {
            $problemas[] = basename($ruta) . ':' . $linea . ' ' . $metodo . '()';
        }
    }
    return $problemas;
}

// ---------- RNF-SEG-001 · CA-1: consultas con texto fijo ----------
$archivosPhp = array_merge(archivosCon($raiz . '/servidor', 'php'), archivosCon($raiz . '/configuracion', 'php'));
if (count($archivosPhp) === 0) {
    registrar($resultados, 'FALLA', 'RNF-SEG-001 · CA-1 consultas con texto fijo', 'no se encontraron archivos PHP en servidor/ ni configuracion/');
} else {
    $problemas = [];
    foreach ($archivosPhp as $archivo) {
        $problemas = array_merge($problemas, consultasInseguras($archivo));
    }
    if ($problemas === []) {
        registrar($resultados, 'OK', 'RNF-SEG-001 · CA-1 consultas con texto fijo', count($archivosPhp) . ' archivos PHP revisados');
    } else {
        registrar($resultados, 'FALLA', 'RNF-SEG-001 · CA-1 consultas con texto fijo', 'SQL armado con datos en ' . implode(', ', $problemas));
    }
}

// ---------- RNF-SEG-002 · CA-2: la página no inserta datos como HTML ----------
$archivosJs = archivosCon($raiz . '/web/js', 'js');
if (count($archivosJs) === 0) {
    registrar($resultados, 'FALLA', 'RNF-SEG-002 · CA-2 sin HTML a partir de datos', 'no se encontraron archivos en web/js/');
} else {
    $problemas = [];
    foreach ($archivosJs as $archivo) {
        $codigo = file_get_contents($archivo);
        // Quitar comentarios para no contar menciones en texto explicativo.
        $codigo = preg_replace('#/\*.*?\*/#s', '', $codigo);
        $codigo = preg_replace('#(^|[^:])//[^\n]*#', '$1', $codigo);
        foreach (preg_split('/\R/', $codigo) as $n => $linea) {
            $vaciar = '/\.innerHTML\s*=\s*([\'"])\1\s*;?\s*$/';
            if (preg_match('/\.(innerHTML|outerHTML)\s*\+?=/', $linea) && !preg_match($vaciar, trim($linea))) {
                $problemas[] = basename($archivo) . ':' . ($n + 1) . ' innerHTML/outerHTML';
            }
            if (preg_match('/insertAdjacentHTML\s*\(|document\.write(ln)?\s*\(/', $linea)) {
                $problemas[] = basename($archivo) . ':' . ($n + 1) . ' inserción de HTML';
            }
        }
    }
    if ($problemas === []) {
        registrar($resultados, 'OK', 'RNF-SEG-002 · CA-2 sin HTML a partir de datos', count($archivosJs) . ' archivos JavaScript revisados');
    } else {
        registrar($resultados, 'FALLA', 'RNF-SEG-002 · CA-2 sin HTML a partir de datos', implode(', ', $problemas));
    }
}

// ---------- RNF-SEG-002 · CA-1: se ve en el navegador ----------
registrar($resultados, 'PENDIENTE', 'RNF-SEG-002 · CA-1 "<script>" se muestra como texto', 'se verifica a mano en el navegador; esta prueba no ejecuta la página');

$ok = count(array_filter($resultados, fn($r) => $r === 'OK'));
$fallas = count(array_filter($resultados, fn($r) => $r === 'FALLA'));
echo $ok . ' de ' . count($resultados) . ' casos OK' . PHP_EOL;
exit($fallas > 0 ? 1 : 0);
