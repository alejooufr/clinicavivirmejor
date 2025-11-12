<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_documento = $_POST['tipo_documento'];
    $documento = $_POST['documento'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $genero = $_POST['genero'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];

    $sql = "INSERT INTO pacientes (tipo_documento, documento, nombre, apellido, telefono, direccion, genero, fecha_nacimiento)
            VALUES ('$tipo_documento', '$documento', '$nombre', '$apellido', '$telefono', '$direccion', '$genero', '$fecha_nacimiento')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>✅ Paciente registrado correctamente.</p>";
    } else {
        echo "<p style='color:red;'>❌ Error al registrar paciente: " . mysqli_error($conn) . "</p>";
    }
}
?>

<link rel="stylesheet" href="estilos.css">

<div style="width:100%;background-color:#0097a7;color:white;padding:10px;text-align:center;">
  <h1>Clínica Vivir</h1>
</div>

<h2>Registrar Paciente</h2>

<form method="post">
  <label>Tipo de documento:</label><br>
  <select name="tipo_documento" required>
    <option value="">Seleccione...</option>
    <option value="Cédula de Ciudadanía">Cédula de Ciudadanía</option>
    <option value="Tarjeta de Identidad">Tarjeta de Identidad</option>
    <option value="Cédula de Extranjería">Cédula de Extranjería</option>
  </select><br><br>

  <label>Número de documento:</label><br>
  <input type="text" name="documento" required><br><br>

  <label>Nombre:</label><br>
  <input type="text" name="nombre" required><br><br>

  <label>Apellido:</label><br>
  <input type="text" name="apellido" required><br><br>

  <label>Teléfono:</label><br>
  <input type="text" name="telefono"><br><br>

  <label>Dirección:</label><br>
  <input type="text" name="direccion"><br><br>

  <label>Género:</label><br>
  <select name="genero" required>
    <option value="">Seleccione...</option>
    <option value="Masculino">Masculino</option>
    <option value="Femenino">Femenino</option>
  </select><br><br>

  <label>Fecha de nacimiento:</label><br>
  <input type="date" name="fecha_nacimiento" required><br><br>

  <input type="submit" value="Registrar Paciente">
</form>

<p><a href="menu.php">Volver al menú</a></p>
