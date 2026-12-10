<?php

include 'includes/header.php';
include 'includes/navbar.php';

?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h3 class="mb-0">
                        <i class="bi bi-envelope-fill"></i>
                        Formulario de Contacto
                    </h3>

                </div>

                <div class="card-body">

                    <?php if(isset($_GET['mensaje']) && $_GET['mensaje'] == 'ok'): ?>

<div class="alert alert-success">

    <i class="bi bi-check-circle-fill"></i>

    ¡Gracias! Tu mensaje fue enviado correctamente.

</div>

<?php endif; ?>

                    <?php if(isset($_GET['mensaje']) && $_GET['mensaje'] === 'error'): ?>

<div class="alert alert-danger" role="alert">

    <i class="bi bi-exclamation-triangle-fill"></i>

    <?= isset($_GET['tipo']) && $_GET['tipo'] === 'validacion'
        ? 'Completa todos los campos y verifica que el correo tenga un formato válido.'
        : 'No fue posible enviar el mensaje. Inténtalo nuevamente.' ?>

</div>

<?php endif; ?>

                    <form action="guardar_contacto.php" method="POST">

                        <div class="mb-3">

                            <label for="nombre" class="form-label">Nombre</label>

                            <input
                                type="text"
                                id="nombre"
                                name="nombre"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label for="correo" class="form-label">Correo</label>

                            <input
                                type="email"
                                id="correo"
                                name="correo"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label for="asunto" class="form-label">Asunto</label>

                            <input
                                type="text"
                                id="asunto"
                                name="asunto"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label for="comentario" class="form-label">Comentario</label>

                            <textarea
                                name="comentario"
                                id="comentario"
                                rows="5"
                                class="form-control"
                                required></textarea>

                        </div>
                        
    <div class="d-flex gap-2">

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-send"></i>
        Enviar mensaje
    </button> 
    

    <button type="reset" class="btn btn-outline-secondary">
        <i class="bi bi-eraser"></i>
        Limpiar
    </button>

    </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>