<?php

include("conexion.php");
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM citas WHERE id='$id'");
header("Location: listar_citas.php");
?>
<link rel="stylesheet" href="estilos.css">