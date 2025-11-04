<?php
include "conexion.php";

if ($_POST) {
    $nombre = $_POST['Nombre'];
    $email = $_POST['Email'];
    $contrasena = $_POST['Contrasena'];
    $telefono = $_POST['Telefono'];

    $conn->query("INSERT INTO usuarios (Nombre, Email, Contraseña, Telefono) 
                  VALUES ('$nombre', '$email', '$contrasena', '$telefono')");

    header("Location: listado.php");
}
?>

<form method="POST">
    <input type="text" name="Nombre" placeholder="Nombre">
    <input type="email" name="Email" placeholder="Email">
    <input type="password" name="Contrasena" placeholder="Contraseña">
    <input type="number" name="Telefono" placeholder="Teléfono">
    <input type="submit" name="agregar" value="Agregar">
</form>
