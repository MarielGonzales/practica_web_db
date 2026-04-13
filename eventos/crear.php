<?php 
include '../config/db.php';

if(isset($_POST['crear'])){
    $titulo = $_POST['titulo_evento'];
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha_evento'];
    $modalidad = $_POST['modalidad'];
    $cupo = $_POST['cupo_maximo'];

    $sql = "INSERT INTO eventos_academicos 
    (titulo_evento, descripcion, fecha_evento, modalidad, cupo_maximo)
    VALUES ('$titulo','$descripcion','$fecha','$modalidad','$cupo')";

    $conn->query($sql);

    header("Location: index.php");
}
?>

<h2>Crear Evento</h2>
<form method="POST">
    <label for="">Título:</label>
    <input type="text" name="titulo_evento"><br>
    <label for="">Descripción:</label>
    <textarea name="descripcion"></textarea><br>
    <label for="">Fecha:</label>
    <input type="datetime-local" name="fecha_evento"><br>
    <label for="">Modalidad:</label>
    <select name="modalidad">
        <option value="Presencial">Presencial</option>
        <option value="Virtual">Virtual</option>
        <option value="Híbrido">Híbrido</option>
    </select><br>
    <label for="">Cupo:</label>
    <input type="number" name="cupo_maximo"><br>
    <button type="submit" name="crear">GUARDAR</button>
</form>