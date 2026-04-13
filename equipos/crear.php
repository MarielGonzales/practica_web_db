<?php 
include '../config/db.php';

if(isset($_POST['crear'])){
    $serie = $_POST['numero_serie'];
    $nombre = $_POST['nombre_equipo'];
    $tipo = $_POST['tipo'];
    $fecha = $_POST['fecha_adquisicion'];
    $estado = $_POST['estado_operativo'];

    $sql = "INSERT INTO equipos_laboratorio 
    (numero_serie, nombre_equipo, tipo, fecha_adquisicion, estado_operativo)
    VALUES ('$serie','$nombre','$tipo','$fecha','$estado')";

    $conn->query($sql);

    header("Location: index.php");
}
?>

<h2>Crear Equipo</h2>

<form method="POST">
    <label for="">Serie:</label>
    <input type="text" name="numero_serie"><br>
    <label for="">Nombre: </label>
    <input type="text" name="nombre_equipo"><br>
    <label for="">Tipo: </label>
    <select name="tipo">
        <option value="Computadora">Computadora</option>
        <option value="Proyector">Proyector</option>
        <option value="Servidor">Servidor</option>
        <option value="Redes">Redes</option>
    </select><br>
    <label for="">Fecha: </label>
    <input type="date" name="fecha_adquisicion"><br>
    <label for="">Estado: </label>
    <select name="estado_operativo">
        <option value="1">Activo</option>
        <option value="0">En reparación</option>
    </select><br>

    <button type="submit" name="crear">GUARDAR</button>
</form>