<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
?>
<link rel="stylesheet" href="estilos.css">
<h2>Bienvenido a Clínica Vivir</h2>
<p>Usuario: <b><?php echo $_SESSION['usuario']; ?></b></p>

<ul>
  <li><a href="registrar_paciente.php">Registrar Paciente</a></li>
  <li><a href="crear_cita.php">Crear Cita</a></li>
  <li><a href="listar_citas.php">Listar Citas</a></li>
  <li><a href="index.php">Cerrar Sesión</a></li>
</ul>

