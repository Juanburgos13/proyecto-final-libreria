<?php

require 'includes/conexion.php';

$sql = "SELECT * FROM autores ORDER BY apellido ASC";

$autores = $conexion->query($sql)->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';

?>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>
            <i class="bi bi-people-fill text-success"></i>
            Nuestros Autores
        </h2>

        <span class="badge bg-success fs-6">
            Total:
            <?php echo sizeOf($autores); ?>
        </span>

    </div>

    <div class="row">

        <?php foreach($autores as $autor): ?>

        <div class="col-md-6 col-lg-4 mb-4">

            <div class="card h-100 shadow">

                <div class="card-body">

                    <h4 class="card-title">

                        <i class="bi bi-person-circle text-success"></i>

                        <?= htmlspecialchars($autor['nombre']) ?>
                        <?= htmlspecialchars($autor['apellido']) ?>

                    </h4>

                    <hr>

                    <p>

                        <strong>Ciudad:</strong>

                        <?= htmlspecialchars($autor['ciudad']) ?>

                    </p>

                    <p>

                        <strong>Estado:</strong>

                        <?= htmlspecialchars($autor['estado']) ?>

                    </p>

                    <p>

                        <strong>País:</strong>

                        <?= htmlspecialchars($autor['pais']) ?>

                    </p>

                    <p>

                        <strong>Teléfono:</strong>

                        <?= htmlspecialchars($autor['telefono']) ?>

                    </p>



<hr>

<a href="detalle_autor.php?id=<?= urlencode($autor['id_autor']) ?>"
   class="btn btn-success w-100">

    <i class="bi bi-person"></i>

    Ver perfil

</a>

                </div>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>