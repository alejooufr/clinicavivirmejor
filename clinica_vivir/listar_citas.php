<?php

include("conexion.php");
$result = mysqli_query($conn, "SELECT * FROM citas");
?>
<link rel="stylesheet" href="estilos.css">
<h2>Listado de Citas</h2>
<table border="1" cellpadding="5">
<tr>
  <th>ID</th><th>Médico</th><th>Paciente</th><th>Fecha</th><th>Hora</th><th>Acción</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['medico'] ?></td>
  <td><?= $row['paciente'] ?></td>
  <td><?= $row['fecha'] ?></td>
  <td><?= $row['hora'] ?></td>
  <td><a href="eliminar_cita.php?id=<?= $row['id'] ?>">Eliminar</a></td>
</tr>
<?php } ?>
</table>

<p><a href="menu.php">Volver al menú</a></p>
