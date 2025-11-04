<?php
include "conexion.php";

$result = $conn->query("SELECT * FROM usuario");

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr>
            <th>ID Usuario</th>
            <th>Nombre</th>
            <th>Email</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id_Usuario'] . "</td>";
        echo "<td>" . $row['Nombre'] . "</td>";
        echo "<td>" . $row['Email'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "No hay usuarios registrados.";
}
?>
