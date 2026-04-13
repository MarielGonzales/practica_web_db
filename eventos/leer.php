<?php 
include '../config/db.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "SELECT * FROM eventos_academicos WHERE id=$id";
    $resultado = $conn->query($sql);
    $evento = $resultado->fetch_assoc();
}
?>

<h2>Detalle del Evento</h2>

<p><b>Título:</b> <?php echo $evento['titulo_evento']; ?></p>
<p><b>Descripción:</b> <?php echo $evento['descripcion']; ?></p>
<p><b>Fecha:</b> <?php echo $evento['fecha_evento']; ?></p>
<p><b>Modalidad:</b> <?php echo $evento['modalidad']; ?></p>
<p><b>Cupo:</b> <?php echo $evento['cupo_maximo']; ?></p>

<a href="index.php">Volver</a>