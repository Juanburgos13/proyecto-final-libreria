<?php

require 'includes/conexion.php';

$totalLibros = $conexion->query("SELECT COUNT(*) FROM titulos")->fetchColumn();

$totalAutores = $conexion->query("SELECT COUNT(*) FROM autores")->fetchColumn();

include 'includes/header.php';
include 'includes/navbar.php';

?>

<section class="hero">
    <div class="container text-center">
        <h1 class="display-3 fw-bold">Librería Online</h1>
        <p class="lead">
            Explora nuestro catálogo de libros y conoce a los autores disponibles.
        </p>
        <a href="libros.php" class="btn btn-light btn-lg mt-3 px-4">
            <i class="bi bi-book"></i>
            Explorar Libros
        </a>
    </div>
</section>

<div class="container mt-5">

    <div class="row text-center mb-5">

        <div class="col-md-4">

    <div class="card p-4 text-center">

        <i class="bi bi-book display-3 text-primary"></i>

        <h4 class="mt-3">Libros</h4>

        <h2 class="text-primary">
            <?= $totalLibros ?>
        </h2>

        <p class="text-muted">
            Libros registrados en la biblioteca.
        </p>

        <a href="libros.php" class="btn btn-primary">
            Ver catálogo
        </a>

    </div>

</div>

        <div class="col-md-4 mb-4">

    <div class="card p-4 h-100 text-center">

        <i class="bi bi-people display-3 text-success"></i>

        <h4 class="mt-3">Autores</h4>

        <h2 class="text-success">
            <?= $totalAutores ?>
        </h2>

        <p class="text-muted">
            Autores registrados en la biblioteca.
        </p>

        <a href="autores.php" class="btn btn-success">
            Ver autores
        </a>

    </div>

</div>

        <div class="col-md-4 mb-4">

    <div class="card p-4 h-100 text-center">

        <i class="bi bi-envelope-paper display-3 text-danger"></i>

        <h4 class="mt-3">Contacto</h4>

        <h2 class="text-danger">
            24/7
        </h2>

        <p class="text-muted">
            Envíanos tus dudas, comentarios o sugerencias.
        </p>

        <a href="contacto.php" class="btn btn-danger">
            Contactar
        </a>

    </div>

</div>

    </div>

    <div class="card p-5 text-center">
        <h2>
            <i class="bi bi-stars text-warning"></i>
            Bienvenido a mi portal
        </h2>
        <p class="lead mb-0">
            Este sistema fue desarrollado utilizando <strong>PHP, MySQL, PDO, HTML, CSS, JavaScript y Bootstrap</strong> por <strong>Juan Burgos de matricula 2024-1079</strong>.
        </p>
    </div>

</div>

<?php include 'includes/footer.php'; ?>