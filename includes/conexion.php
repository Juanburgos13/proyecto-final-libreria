<?php

$host = "sql103.infinityfree.com";
$baseDatos = "if0_42594150_libreria";
$usuario = "if0_42594150";
$contrasena = "ksXlhbYyOiFU";

try {

    $conexion = new PDO(
        "mysql:host=$host;dbname=$baseDatos;charset=utf8",
        $usuario,
        $contrasena
    );

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Error de conexión: " . $e->getMessage());

}