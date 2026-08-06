<?php

require 'includes/conexion.php';

if(!isset($_GET['id'])){
    header("Location: libros.php");
    exit;
}

$sql="SELECT * FROM titulos WHERE id_titulo=:id";

$stmt=$conexion->prepare($sql);

$stmt->execute([
    ':id'=>$_GET['id']
]);

$libro=$stmt->fetch();

if(!$libro){
    die("Libro no encontrado");
}

include 'includes/header.php';
include 'includes/navbar.php';

?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h2><?= htmlspecialchars($libro['titulo']) ?></h2>

</div>

<div class="card-body">

<p><strong>Código:</strong> <?= htmlspecialchars($libro['id_titulo']) ?></p>

<p><strong>Categoría:</strong> <?= htmlspecialchars($libro['tipo']) ?></p>

<p><strong>Precio:</strong> $<?= number_format($libro['precio'],2) ?></p>

<p><strong>Ventas:</strong> <?= number_format($libro['total_ventas']) ?></p>

<p><strong>Fecha publicación:</strong> <?= date("d/m/Y",strtotime($libro['fecha_pub'])) ?></p>

<hr>

<h5>Descripción</h5>

<p>

<?= nl2br(htmlspecialchars($libro['notas'])) ?>

</p>

<a href="libros.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Volver

</a>

</div>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>