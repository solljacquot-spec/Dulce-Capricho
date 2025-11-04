<?php  
$conn = new mysqli("localhost", "root", "", "DulceCaprico");

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
} else {

}
?>