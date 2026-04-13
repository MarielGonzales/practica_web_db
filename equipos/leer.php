<?php 
include '../config/db.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "SELECT * FROM equipos_laboratorio WHERE id=$id";
    $resultado = $conn->query($sql);
    $equipo = $resultado->fetch_assoc();
}
?>

<h2>Detalle del Equipo</h2>

<p><b>Serie:</b> <?php echo $equipo['numero_serie']; ?></p>
<p><b>Nombre:</b> <?php echo $equipo['nombre_equipo']; ?></p>
<p><b>Tipo:</b> <?php echo $equipo['tipo']; ?></p>
<p><b>Fecha:</b> <?php echo $equipo['fecha_adquisicion']; ?></p>
<p><b>Estado:</b> <?php echo ($equipo['estado_operativo']==1) ? 'Activo' : 'En reparación'; ?></p>

<a href="index.php">Volver</a>