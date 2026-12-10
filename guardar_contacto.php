<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contacto.php");
    exit;
}

$campos = ["nombre", "correo", "asunto", "comentario"];

foreach ($campos as $campo) {
    if (!isset($_POST[$campo]) || !is_string($_POST[$campo]) || trim($_POST[$campo]) === "") {
        header("Location: contacto.php?mensaje=error");
        exit;
    }
}

$nombre = trim($_POST["nombre"]);
$correo = trim($_POST["correo"]);
$asunto = trim($_POST["asunto"]);
$comentario = trim($_POST["comentario"]);

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    header("Location: contacto.php?mensaje=error");
    exit;
}

require 'includes/conexion.php';

try {
    $sql = "INSERT INTO contacto (correo, nombre, asunto, comentario)
            VALUES (:correo, :nombre, :asunto, :comentario)";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ":correo" => $correo,
        ":nombre" => $nombre,
        ":asunto" => $asunto,
        ":comentario" => $comentario
    ]);

    header("Location: contacto.php?mensaje=ok");
} catch (PDOException $e) {
    error_log($e->getMessage());
    header("Location: contacto.php?mensaje=error");
}

exit;
