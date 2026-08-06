<?php

require 'includes/conexion.php';

if(!isset($_GET['id'])){
    header("Location: autores.php");
    exit;
}

$sql="SELECT * FROM autores WHERE id_autor=:id";

$stmt=$conexion->prepare($sql);

$stmt->execute([
':id'=>$_GET['id']
]);

$autor=$stmt->fetch();

if(!$autor){
    die("Autor no encontrado");
}

$sqlLibros="SELECT t.titulo,t.id_titulo
FROM titulos t
INNER JOIN titulo_autor ta
ON t.id_titulo=ta.id_titulo
WHERE ta.id_autor=:id";

$stmtLibros=$conexion->prepare($sqlLibros);

$stmtLibros->execute([
':id'=>$autor['id_autor']
]);

$libros=$stmtLibros->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';

?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h2>

<?= htmlspecialchars($autor['nombre']) ?>

<?= htmlspecialchars($autor['apellido']) ?>

</h2>

</div>

<div class="card-body">

<p><strong>Teléfono:</strong>

<?= htmlspecialchars($autor['telefono']) ?>

</p>

<p><strong>Ciudad:</strong>

<?= htmlspecialchars($autor['ciudad']) ?>

</p>

<p><strong>Estado:</strong>

<?= htmlspecialchars($autor['estado']) ?>

</p>

<p><strong>País:</strong>

<?= htmlspecialchars($autor['pais']) ?>

</p>

<hr>

<h4>

Libros publicados

</h4>

<ul class="list-group">

<?php foreach($libros as $libro): ?>

<li class="list-group-item">

<a href="detalle_libro.php?id=<?= urlencode($libro['id_titulo']) ?>">

<?= htmlspecialchars($libro['titulo']) ?>

</a>

</li>

<?php endforeach; ?>

</ul>

<br>

<a href="autores.php" class="btn btn-secondary">

Volver

</a>

</div>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>