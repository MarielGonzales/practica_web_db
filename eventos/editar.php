<?php 
include '../config/db.php';

if(isset($_GET['idEditar'])){
    $id = $_GET['idEditar'];

    $sql = "SELECT * FROM eventos_academicos WHERE id=$id";
    $resultado = $conn->query($sql);
    $evento = $resultado->fetch_assoc();
}

if(isset($_POST['actualizar'])){
    $id = $_POST['id'];
    $titulo = $_POST['titulo_evento'];
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha_evento'];
    $modalidad = $_POST['modalidad'];
    $cupo = $_POST['cupo_maximo'];

    $sql = "UPDATE eventos_academicos SET 
    titulo_evento='$titulo',
    descripcion='$descripcion',
    fecha_evento='$fecha',
    modalidad='$modalidad',
    cupo_maximo='$cupo'
    WHERE id='$id'";

    $conn->query($sql);

    header("Location: index.php");
}
?>

<h2>Editar Evento</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $evento['id']; ?>">

    Título: <input type="text" name="titulo_evento" value="<?php echo $evento['titulo_evento']; ?>"><br>

    Descripción: <textarea name="descripcion"><?php echo $evento['descripcion']; ?></textarea><br>

    Fecha: <input type="datetime-local" name="fecha_evento" value="<?php echo $evento['fecha_evento']; ?>"><br>

    <select name="modalidad">
        <option value="Presencial" <?php echo($evento['modalidad']=='Presencial')?'selected':''; ?>>Presencial</option>
        <option value="Virtual" <?php echo($evento['modalidad']=='Virtual')?'selected':''; ?>>Virtual</option>
        <option value="Híbrido" <?php echo($evento['modalidad']=='Híbrido')?'selected':''; ?>>Híbrido</option>
    </select><br>

    Cupo: <input type="number" name="cupo_maximo" value="<?php echo $evento['cupo_maximo']; ?>"><br>

    <button type="submit" name="actualizar">ACTUALIZAR</button>
</form>