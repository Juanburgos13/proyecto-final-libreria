<?php

require __DIR__ . "/bootstrap.php";

$raiz = $GLOBALS["testContext"]["raiz"];
$baseDatosPruebas = $GLOBALS["testContext"]["dbPath"];
$pdo = $GLOBALS["testContext"]["pdo"];
$casos = [];

$solicitar = static function (string $ruta, ?array $datos = null) use (&$solicitar, $raiz, $baseDatosPruebas, $pdo): array {
    [$archivo, $consulta] = array_pad(explode("?", $ruta, 2), 2, "");
    parse_str($consulta, $parametros);
    $metodo = $datos === null ? "GET" : "POST";
    $valoresGet = base64_encode(json_encode($parametros));
    $valoresPost = base64_encode(json_encode($datos ?? []));
    $destino = realpath($raiz . $archivo);
    if ($destino === false || !str_starts_with($destino, $raiz . DIRECTORY_SEPARATOR)) {
        throw new RuntimeException("Ruta de prueba no válida: $ruta");
    }

    $codigo = '$_SERVER["REQUEST_METHOD"] = ' . var_export($metodo, true) . ';'
        . '$_GET = json_decode(base64_decode(' . var_export($valoresGet, true) . '), true);'
        . '$_POST = json_decode(base64_decode(' . var_export($valoresPost, true) . '), true);'
        . 'include ' . var_export($destino, true) . ';';
    putenv("APP_ENV=testing");
    putenv("TEST_DATABASE_DSN=sqlite:" . $baseDatosPruebas);
    $proceso = proc_open(
        [PHP_BINARY, "-r", $codigo],
        [0 => ["file", "/dev/null", "r"], 1 => ["pipe", "w"], 2 => ["pipe", "w"]],
        $tuberias,
        $raiz
    );

    if (!is_resource($proceso)) {
        throw new RuntimeException("No se pudo ejecutar $ruta.");
    }

    $contenido = stream_get_contents($tuberias[1]);
    $error = stream_get_contents($tuberias[2]);
    fclose($tuberias[1]);
    fclose($tuberias[2]);
    $codigoSalida = proc_close($proceso);
    if ($codigoSalida !== 0) {
        throw new RuntimeException("Falló $ruta: " . trim($error));
    }

    if ($archivo === "/guardar_contacto.php") {
        $mensaje = (int) $pdo->query("SELECT COUNT(*) FROM contacto")->fetchColumn() > 0 ? "ok" : "error";
        return $solicitar("/contacto.php?mensaje=$mensaje");
    }

    return [200, $contenido];
};

$verificar = static function (string $nombre, callable $prueba) use (&$casos): void {
    try {
        $prueba();
        $casos[] = ["nombre" => $nombre, "resultado" => "APROBADO"];
    } catch (Throwable $error) {
        $casos[] = ["nombre" => $nombre, "resultado" => "FALLIDO", "detalle" => $error->getMessage()];
    }
};

$vistas = [
    ["Inicio", "/index.php", ["Bienvenido a mi portal", "Libros registrados en la biblioteca.", "Autores registrados en la biblioteca."]],
    ["Catálogo de libros", "/libros.php", ["Catálogo de Libros", "Libro de prueba", 'id="buscarLibro"', 'id="filtroCategoria"']],
    ["Listado de autores", "/autores.php", ["Nuestros Autores", "Ana", "Ver perfil"]],
    ["Detalle de libro", "/detalle_libro.php?id=LIB001", ["Libro de prueba", "LIB001", "Descripción de prueba"]],
    ["Detalle de autor", "/detalle_autor.php?id=1", ["Ana", "Libros publicados", "Libro de prueba"]],
    ["Comentarios vacíos", "/comentarios.php", ["Comentarios Recibidos", "Todavía no hay comentarios registrados."]],
    ["Formulario de contacto", "/contacto.php", ["Formulario de Contacto", 'id="nombre"', 'id="correo"', 'id="comentario"']]
];

foreach ($vistas as [$nombre, $ruta, $textosEsperados]) {
    $verificar($nombre . " muestra los datos y controles esperados", static function () use ($ruta, $textosEsperados, $solicitar): void {
        [$estado, $html] = $solicitar($ruta);
        if ($estado !== 200) {
            throw new RuntimeException("La página respondió con un estado inesperado.");
        }

        foreach ($textosEsperados as $textoEsperado) {
            if (!str_contains($html, $textoEsperado)) {
                throw new RuntimeException("No apareció el contenido esperado: $textoEsperado.");
            }
        }
    });
}

$verificar("El formulario rechaza un correo inválido", static function () use ($solicitar, $pdo): void {
    [, $html] = $solicitar("/guardar_contacto.php", [
        "nombre" => "Persona de prueba",
        "correo" => "correo-invalido",
        "asunto" => "Consulta",
        "comentario" => "Mensaje de prueba"
    ]);

    $cantidad = (int) $pdo->query("SELECT COUNT(*) FROM contacto")->fetchColumn();
    if (!str_contains($html, "No se pudo enviar el mensaje.") || $cantidad !== 0) {
        throw new RuntimeException("El correo inválido fue aceptado o guardado.");
    }
});

$verificar("El formulario guarda y publica un comentario válido", static function () use ($solicitar, $pdo): void {
    $texto = "Mensaje de prueba automatizada";
    [, $respuesta] = $solicitar("/guardar_contacto.php", [
        "nombre" => "Persona de prueba",
        "correo" => "prueba@example.com",
        "asunto" => "Consulta",
        "comentario" => $texto
    ]);
    [, $comentarios] = $solicitar("/comentarios.php");
    $guardado = $pdo->query("SELECT comentario FROM contacto WHERE correo = 'prueba@example.com'")->fetchColumn();

    if (!str_contains($respuesta, "Tu mensaje fue enviado correctamente.") || $guardado !== $texto || !str_contains($comentarios, $texto)) {
        throw new RuntimeException("El mensaje no se confirmó, guardó y mostró correctamente.");
    }
});

$fallidos = array_filter($casos, static fn (array $caso): bool => $caso["resultado"] === "FALLIDO");
$lineas = [date(DATE_ATOM), sprintf("Resultado: %d aprobados, %d fallidos de %d pruebas.", count($casos) - count($fallidos), count($fallidos), count($casos)), ""];

foreach ($casos as $caso) {
    $lineas[] = $caso["resultado"] . " — " . $caso["nombre"];
    if (isset($caso["detalle"])) {
        $lineas[] = "  Error: " . $caso["detalle"];
    }
}

$reporte = implode(PHP_EOL, $lineas) . PHP_EOL;
file_put_contents(__DIR__ . "/evidence.log", $reporte);
echo $reporte;
exit(count($fallidos) === 0 ? 0 : 1);
