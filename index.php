<?php

require 'includes/conexion.php';

$totalLibros = $conexion->query("SELECT COUNT(*) FROM titulos")->fetchColumn();

$totalAutores = $conexion->query("SELECT COUNT(*) FROM autores")->fetchColumn();

$totalComentarios = $conexion->query("SELECT COUNT(*) FROM contacto")->fetchColumn();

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

<div class="row text-center mb-5">

    <!-- Libros -->

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card shadow-sm border-0 p-4 h-100 text-center">

            <i class="bi bi-book display-3 text-primary"></i>

            <h4 class="mt-3">

                Libros

            </h4>

            <h2 class="text-primary fw-bold">

                <?= $totalLibros ?>

            </h2>

            <p class="text-muted">

                Libros registrados en la biblioteca.

            </p>

            <a href="libros.php" class="btn btn-primary mt-auto">

                Ver catálogo

            </a>

        </div>

    </div>

    <!-- Autores -->

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card shadow-sm border-0 p-4 h-100 text-center">

            <i class="bi bi-people display-3 text-success"></i>

            <h4 class="mt-3">

                Autores

            </h4>

            <h2 class="text-success fw-bold">

                <?= $totalAutores ?>

            </h2>

            <p class="text-muted">

                Autores registrados en la biblioteca.

            </p>

            <a href="autores.php" class="btn btn-success mt-auto">

                Ver autores

            </a>

        </div>

    </div>

    <!-- Comentarios -->

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card shadow-sm border-0 p-4 h-100 text-center">

            <i class="bi bi-chat-left-text display-3 text-info"></i>

            <h4 class="mt-3">

                Comentarios

            </h4>

            <h2 class="text-info fw-bold">

                <?= $totalComentarios ?>

            </h2>

            <p class="text-muted">

                Comentarios recibidos por los usuarios.

            </p>

            <a href="comentarios.php" class="btn btn-info text-white mt-auto">

                Ver comentarios

            </a>

        </div>

    </div>

    <!-- Contacto -->

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="card shadow-sm border-0 p-4 h-100 text-center">

            <i class="bi bi-envelope-paper display-3 text-danger"></i>

            <h4 class="mt-3">

                Contacto

            </h4>

            <h2 class="text-danger fw-bold">

                <i class="bi bi-send-fill"></i>

            </h2>

            <p class="text-muted">

                Envíanos tus dudas, comentarios o sugerencias.

            </p>

            <a href="contacto.php" class="btn btn-danger mt-auto">

                Contactar

            </a>

        </div>

    </div>

</div>

<div class="card p-5 text-center shadow">

    <h2>

        <i class="bi bi-stars text-warning"></i>

        Bienvenido a mi portal

    </h2>

    <p class="lead mb-0">

        Este proyecto utiliza <strong>PHP, MySQL y PDO</strong> para el sistema,
        junto con <strong>HTML, CSS, JavaScript y Bootstrap</strong> para la interfaz.
        Las pruebas automatizadas usan una base temporal SQLite.
        Desarrollado por <strong>Juan Burgos</strong> (Matrícula <strong>2024-1079</strong>).

    </p>

</div>

<?php include 'includes/footer.php'; ?>
