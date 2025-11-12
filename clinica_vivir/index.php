<?php
include("conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND clave='$clave'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['usuario'] = $usuario;
        header("Location: menu.php");
        exit;
    } else {
        echo "<script>alert('Usuario o contraseña incorrecta');</script>";
    }
}
?>
<link rel="stylesheet" href="estilos.css">

<h2>Inicio de Sesión - Clínica Vivir</h2>
<form method="post">
  Usuario: <input type="text" name="usuario" required><br><br>
  Contraseña: <input type="password" name="clave" required><br><br>
  <input type="submit" value="Entrar">
</form>
