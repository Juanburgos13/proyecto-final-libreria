<?php

$raiz = dirname(__DIR__);
$baseDatosPruebas = tempnam(sys_get_temp_dir(), "libreria-pruebas-");
$pdo = new PDO("sqlite:" . $baseDatosPruebas);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("
    CREATE TABLE titulos (
        id_titulo TEXT PRIMARY KEY,
        titulo TEXT NOT NULL,
        tipo TEXT,
        precio REAL,
        total_ventas INTEGER,
        fecha_pub TEXT,
        notas TEXT
    );
    CREATE TABLE autores (
        id_autor INTEGER PRIMARY KEY,
        nombre TEXT,
        apellido TEXT,
        ciudad TEXT,
        estado TEXT,
        pais TEXT,
        telefono TEXT
    );
    CREATE TABLE titulo_autor (id_titulo TEXT, id_autor INTEGER);
    CREATE TABLE contacto (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        correo TEXT,
        nombre TEXT,
        asunto TEXT,
        comentario TEXT,
        fecha TEXT DEFAULT CURRENT_TIMESTAMP
    );
");

$pdo->exec("
    INSERT INTO titulos VALUES
        ('LIB001', 'Libro de prueba', 'Novela', 12.50, 3, '2020-01-01', 'Descripción de prueba');
    INSERT INTO autores VALUES
        (1, 'Ana', 'Prueba', 'Ciudad', 'Estado', 'País', '555-0100');
    INSERT INTO titulo_autor VALUES ('LIB001', 1);
");

putenv("APP_ENV=testing");
putenv("TEST_DATABASE_DSN=sqlite:" . $baseDatosPruebas);

register_shutdown_function(static function () use ($baseDatosPruebas): void {
    unlink($baseDatosPruebas);
});

$GLOBALS["testContext"] = [
    "raiz" => $raiz,
    "dbPath" => $baseDatosPruebas,
    "pdo" => $pdo
];
