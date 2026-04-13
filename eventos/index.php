<?php 
include '../config/db.php';
include '../includes/header.php';
?>

<h2>Eventos Académicos</h2>

<h3>
    Crear un nuevo evento 
    <a href="crear.php" class="btn btn-success">CREAR</a>
</h3>

<br>

<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Fecha</th>
            <th>Modalidad</th>
            <th>Cupo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php 
        $resultado = $conn->query("SELECT * FROM eventos_academicos");

        while($fila = $resultado->fetch_assoc()){
        ?>
        <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['titulo_evento']; ?></td>
            <td><?php echo $fila['descripcion']; ?></td>
            <td><?php echo $fila['fecha_evento']; ?></td>
            <td><?php echo $fila['modalidad']; ?></td>
            <td><?php echo $fila['cupo_maximo']; ?></td>
            <td>
                <a href="editar.php?idEditar=<?php echo $fila['id']; ?>" class="btn btn-primary btn-sm">Editar</a>

                <a href="eliminar.php?idEliminar=<?php echo $fila['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>