<?php

$host = "sql102.infinityfree.com";
$baseDatos = "if0_43667338_Proyecto_Final_P3";
$usuario = "if0_43667338";
$contrasena = "6TtEscvTSZw1OIW";

try {

    if (getenv("APP_ENV") === "testing") {
        $dsnPruebas = getenv("TEST_DATABASE_DSN");

        if (!$dsnPruebas) {
            throw new RuntimeException("Falta configurar la base de datos de pruebas.");
        }

        $conexion = new PDO($dsnPruebas);
    } else {
        $conexion = new PDO(
            "mysql:host=$host;dbname=$baseDatos;charset=utf8",
            $usuario,
            $contrasena
        );
    }

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Error de conexión: " . $e->getMessage());

}
