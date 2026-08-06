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

                    <form action="guardar_contacto.php" method="POST">

                        <div class="mb-3">

                            <label class="form-label">Nombre</label>

                            <input
                                type="text"
                                name="nombre"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Correo</label>

                            <input
                                type="email"
                                name="correo"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Asunto</label>

                            <input
                                type="text"
                                name="asunto"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Comentario</label>

                            <textarea
                                name="comentario"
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