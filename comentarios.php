<?php

require 'includes/conexion.php';

$sql = "SELECT * FROM contacto ORDER BY fecha DESC";
$comentarios = $conexion->query($sql)->fetchAll();

$totalComentarios = count($comentarios);

include 'includes/header.php';
include 'includes/navbar.php';

?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>
            <i class="bi bi-chat-left-text-fill text-primary"></i>
            Comentarios Recibidos
        </h2>

        <span class="badge bg-primary rounded-pill fs-6">

            <?= $totalComentarios ?> Comentarios

        </span>

    </div>

    <div class="row mb-4">

        <div class="col-md-5">

            <input
                type="text"
                id="buscarComentario"
                class="form-control"
                placeholder="Buscar comentario...">

        </div>

    </div>

    <?php if ($totalComentarios > 0): ?>

        <div class="table-responsive">

            <table class="table table-hover table-bordered align-middle" id="tablaComentarios">

                <thead class="table-dark">

                    <tr>

                        <th>Fecha</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Asunto</th>
                        <th>Comentario</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($comentarios as $comentario): ?>

                        <tr>

                            <td>

                                <?= date('d/m/Y H:i', strtotime($comentario['fecha'])) ?>

                            </td>

                            <td>

                                <?= htmlspecialchars($comentario['nombre']) ?>

                            </td>

                            <td>

                                <a href="mailto:<?= htmlspecialchars($comentario['correo']) ?>">

                                    <?= htmlspecialchars($comentario['correo']) ?>

                                </a>

                            </td>

                            <td>

                                <?= htmlspecialchars($comentario['asunto']) ?>

                            </td>

                            <td>

                                <?= nl2br(htmlspecialchars($comentario['comentario'] ?? '')) ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="alert alert-info text-center">

            <i class="bi bi-info-circle-fill"></i>

            Todavía no hay comentarios registrados.

        </div>

    <?php endif; ?>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const buscador = document.getElementById("buscarComentario");

        if (!buscador) return;

        buscador.addEventListener("keyup", function() {

            const texto = this.value.toLowerCase();

            const filas = document.querySelectorAll("#tablaComentarios tbody tr");

            filas.forEach(fila => {

                const contenido = fila.innerText.toLowerCase();

                fila.style.display = contenido.includes(texto) ? "" : "none";

            });

        });

    });
</script>

<?php include 'includes/footer.php'; ?>