<?php

$conn = mysqli_connect("localhost", "root", "", "clinica");
if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
<link rel="stylesheet" href="estilos.css">