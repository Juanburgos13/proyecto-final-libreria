<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contacto.php");
    exit;
}

$nombre = $_POST["nombre"] ?? "";
$correo = $_POST["correo"] ?? "";
$asunto = $_POST["asunto"] ?? "";
$comentario = $_POST["comentario"] ?? "";

if (
    !is_string($nombre) ||
    !is_string($correo) ||
    !is_string($asunto) ||
    !is_string($comentario)
) {
    header("Location: contacto.php?mensaje=error&tipo=validacion");
    exit;
}

$nombre = trim($nombre);
$correo = trim($correo);
$asunto = trim($asunto);
$comentario = trim($comentario);

if (
    $nombre === "" ||
    $correo === "" ||
    $asunto === "" ||
    $comentario === "" ||
    filter_var($correo, FILTER_VALIDATE_EMAIL) === false
) {
    header("Location: contacto.php?mensaje=error&tipo=validacion");
    exit;
}

require 'includes/conexion.php';

try {
    $sql = "INSERT INTO contacto
            (correo, nombre, asunto, comentario)
            VALUES
            (:correo, :nombre, :asunto, :comentario)";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        ':correo' => $correo,
        ':nombre' => $nombre,
        ':asunto' => $asunto,
        ':comentario' => $comentario
    ]);

    header("Location: contacto.php?mensaje=ok");
    exit;
} catch (PDOException $e) {
    error_log("Error al guardar mensaje de contacto: " . $e->getMessage());
    header("Location: contacto.php?mensaje=error&tipo=envio");
    exit;
}