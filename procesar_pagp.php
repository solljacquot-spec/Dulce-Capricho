<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tarjeta = trim($_POST['tarjeta']);
    $cvv     = trim($_POST['cvv']);

    if (strlen($tarjeta) >= 13 && strlen($tarjeta) <= 19 && strlen($cvv) == 3) {
        echo "<h2>✅ Pago exitoso</h2>";
        echo "<p>Gracias por tu compra, " . $_SESSION['nombre'] . " 🎉</p>";
        $_SESSION['carrito'] = []; // Vaciar carrito
    } else {
        echo "<h2>❌ Error en los datos de pago</h2>";
        echo "<a href='pago.php'>Volver al pago</a>";
    }
}
?>
