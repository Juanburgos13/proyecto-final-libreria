<?php

require 'includes/conexion.php';

$sql = "SELECT * FROM titulos ORDER BY titulo";
$libros = $conexion->query($sql)->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';

?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>
            <i class="bi bi-book-fill text-primary"></i>
            Catálogo de Libros
        </h2>

        <span class="badge bg-primary rounded-pill fs-6">
            <?= count($libros) ?> Libros
        </span>

    </div>

    <div class="row mb-4">

        <div class="col-md-6">

            <input
                type="text"
                id="buscarLibro"
                class="form-control"
                placeholder="Buscar por título o categoría...">

        </div>

    </div>

    <div class="row" id="contenedorLibros">

        <?php foreach($libros as $libro): ?>

            <div
                class="col-lg-4 col-md-6 mb-4 libro-card"
                data-titulo="<?= strtolower(htmlspecialchars($libro['titulo'])) ?>"
                data-tipo="<?= strtolower(htmlspecialchars($libro['tipo'])) ?>">

                <div class="card h-100 shadow-sm">

                    <div class="card-body">

                        <div class="text-center mb-3">

                            <i class="bi bi-book-half display-1 text-primary"></i>

                        </div>

                        <h5 class="card-title">

                            <?= htmlspecialchars($libro['titulo']) ?>

                        </h5>

                        <hr>

                        <p>

                            <strong>Categoría:</strong>

                            <?= htmlspecialchars($libro['tipo']) ?>

                        </p>

                        <p>

                            <strong>Precio:</strong>

                            $<?= number_format($libro['precio'],2) ?>

                        </p>

                        <p>

                            <strong>Ventas:</strong>

                            <?= number_format($libro['total_ventas']) ?>

                        </p>

                    </div>

                    <div class="card-footer bg-white border-0">

                        <a
                            href="detalle_libro.php?id=<?= urlencode($libro['id_titulo']) ?>"
                            class="btn btn-primary w-100">

                            <i class="bi bi-eye"></i>

                            Ver detalles

                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <div
        id="sinResultados"
        class="alert alert-warning text-center mt-3"
        style="display:none;">

        No se encontraron libros.

    </div>

</div>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const buscador = document.getElementById("buscarLibro");
    const tarjetas = document.querySelectorAll(".libro-card");
    const mensaje = document.getElementById("sinResultados");

    buscador.addEventListener("keyup", function () {

        const texto = this.value.toLowerCase().trim();

        let encontrados = 0;

        tarjetas.forEach(function (tarjeta) {

            const titulo = tarjeta.dataset.titulo;
            const tipo = tarjeta.dataset.tipo;

            if (titulo.includes(texto) || tipo.includes(texto)) {

                tarjeta.style.display = "";

                encontrados++;

            } else {

                tarjeta.style.display = "none";

            }

        });

        mensaje.style.display = encontrados === 0 ? "block" : "none";

    });

});

</script>

<?php include 'includes/footer.php'; ?>