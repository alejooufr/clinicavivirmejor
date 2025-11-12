<?php

include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medico = $_POST['medico'];
    $paciente = $_POST['paciente'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $sql = "INSERT INTO citas (medico, paciente, fecha, hora) 
            VALUES ('$medico', '$paciente', '$fecha', '$hora')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>✅ Cita creada correctamente.</p>";
    } else {
        echo "<p style='color:red;'>❌ Error al crear la cita.</p>";
    }
}
?>
<link rel="stylesheet" href="estilos.css">
<h2>Crear Cita</h2>
<form method="post">
  Médico: <input type="text" name="medico" required><br><br>
  Paciente: <input type="text" name="paciente" required><br><br>
  Fecha: <input type="date" name="fecha" required><br><br>
  Hora: <input type="time" name="hora" required><br><br>
  <input type="submit" value="Guardar">
</form>

<p><a href="menu.php">Volver al menú</a></p>
