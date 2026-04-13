<?php 
include '../config/db.php';

if(isset($_GET['idEliminar'])){
    $id = $_GET['idEliminar'];

    $sql = "DELETE FROM equipos_laboratorio WHERE id='$id'";
    $conn->query($sql);

    header("Location: index.php");
}
?>