<?php

require 'includes/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $asunto = trim($_POST["asunto"]);
    $comentario = trim($_POST["comentario"]);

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
}

header("Location: contacto.php");
exit;