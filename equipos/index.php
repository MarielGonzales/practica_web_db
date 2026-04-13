<?php 
include '../config/db.php';
include '../includes/header.php';
?>

<h2>Equipos de Laboratorio</h2>

<h3>
    Crear nuevo equipo 
    <a href="crear.php" class="btn btn-success">CREAR</a>
</h3>

<br>

<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>ID</th>
            <th>N° Serie</th>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php 
        $resultado = $conn->query("SELECT * FROM equipos_laboratorio");

        while($fila = $resultado->fetch_assoc()){
        ?>
        <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['numero_serie']; ?></td>
            <td><?php echo $fila['nombre_equipo']; ?></td>
            <td><?php echo $fila['tipo']; ?></td>
            <td><?php echo $fila['fecha_adquisicion']; ?></td>

            <td>
                <?php echo ($fila['estado_operativo'] == 1) ? 'Activo' : 'En reparación'; ?>
            </td>

            <td>
                <a href="leer.php?id=<?php echo $fila['id']; ?>" class="btn btn-info btn-sm">Ver</a>

                <a href="editar.php?idEditar=<?php echo $fila['id']; ?>" class="btn btn-primary btn-sm">Editar</a>

                <a href="eliminar.php?idEliminar=<?php echo $fila['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>