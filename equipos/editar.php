<?php 
include '../config/db.php';

if(isset($_GET['idEditar'])){
    $id = $_GET['idEditar'];

    $sql = "SELECT * FROM equipos_laboratorio WHERE id=$id";
    $resultado = $conn->query($sql);
    $equipo = $resultado->fetch_assoc();
}

if(isset($_POST['actualizar'])){
    $id = $_POST['id'];
    $serie = $_POST['numero_serie'];
    $nombre = $_POST['nombre_equipo'];
    $tipo = $_POST['tipo'];
    $fecha = $_POST['fecha_adquisicion'];
    $estado = $_POST['estado_operativo'];

    $sql = "UPDATE equipos_laboratorio SET 
    numero_serie='$serie',
    nombre_equipo='$nombre',
    tipo='$tipo',
    fecha_adquisicion='$fecha',
    estado_operativo='$estado'
    WHERE id='$id'";

    $conn->query($sql);

    header("Location: index.php");
}
?>

<h2>Editar Equipo</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $equipo['id']; ?>">

    Serie: <input type="text" name="numero_serie" value="<?php echo $equipo['numero_serie']; ?>"><br>

    Nombre: <input type="text" name="nombre_equipo" value="<?php echo $equipo['nombre_equipo']; ?>"><br>

    <select name="tipo">
        <option value="Computadora" <?php echo($equipo['tipo']=='Computadora')?'selected':''; ?>>Computadora</option>
        <option value="Proyector" <?php echo($equipo['tipo']=='Proyector')?'selected':''; ?>>Proyector</option>
        <option value="Servidor" <?php echo($equipo['tipo']=='Servidor')?'selected':''; ?>>Servidor</option>
        <option value="Redes" <?php echo($equipo['tipo']=='Redes')?'selected':''; ?>>Redes</option>
    </select><br>

    Fecha: <input type="date" name="fecha_adquisicion" value="<?php echo $equipo['fecha_adquisicion']; ?>"><br>

    <select name="estado_operativo">
        <option value="1" <?php echo($equipo['estado_operativo']==1)?'selected':''; ?>>Activo</option>
        <option value="0" <?php echo($equipo['estado_operativo']==0)?'selected':''; ?>>En reparación</option>
    </select><br>

    <button type="submit" name="actualizar">ACTUALIZAR</button>
</form>