<?php
session_start();
include "conexion.php";

// Si no está logueado → login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

// Si carrito vacío → redirigir
if (empty($_SESSION['carrito'])) {
    header("Location: micarrito.php");
    exit();
}

// Calcular total
$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

// Confirmar compra
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION['carrito'] = []; // vaciar carrito

    echo "<script>
        alert('✅ Compra realizada con éxito. Gracias por tu pedido!');
        window.location='index.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dulce Capricho - Pago</title>
  <style>
    body {
      margin:0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to bottom, #fde2eb, #f9b7c8);
    }
    header {
      display:flex;
      justify-content:space-between;
      align-items:center;
      padding:15px 40px;
      background:#ffe6eb;
      border-bottom:2px solid #f5a8c5;
    }
    header h1 {
      font-family: 'Brush Script MT', cursive;
      color:#c44d61;
    }
    nav a {
      margin:0 15px;
      text-decoration:none;
      color:#c44d61;
      font-weight:bold;
    }
    header button {
      background:#c44d61;
      color:white;
      border:none;
      padding:8px 18px;
      border-radius:20px;
      cursor:pointer;
    }
    .carrito {
      max-width: 700px;
      margin: 40px auto;
      background:#ffe6eb;
      border-radius:20px;
      padding:30px;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }
    .carrito h2 {
      color:#c44d61;
      font-size:32px;
      text-align:center;
      margin-bottom:20px;
    }
    .item {
      display:flex;
      justify-content:space-between;
      align-items:center;
      background:#fff0f4;
      border-radius:15px;
      padding:12px 18px;
      margin-bottom:15px;
    }
    .item strong {
      color:#c44d61;
    }
    .total {
      font-size:20px;
      font-weight:bold;
      margin:20px 0;
      text-align:right;
      color:#c44d61;
    }
    form input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 2px solid #c44d61;
      border-radius: 20px;
      outline: none;
    }
    form button {
      background:#c44d61;
      color:white;
      border:none;
      padding:12px 25px;
      border-radius:25px;
      cursor:pointer;
      font-size:18px;
      margin-top:15px;
    }
    .metodos {
      text-align:center;
      margin-top:15px;
    }
    .metodos img {
      width:50px;
      margin:5px;
    }
  </style>
</head>
<body>
<header>
  <h1>Dulce Capricho</h1>
  <nav>
    <a href="inicio.php">Inicio</a>
    <a href="inicio.php#catalogo">Catálogo</a>
    <a href="micarrito.php">Mi Carrito</a>
    <a href="sobrenos.php">Sobre Nosotros</a>
  </nav>
  <a href="logout.php"><button>Cerrar Sesión</button></a>
</header>

<section class="carrito">
  <h2>💳 Confirmar Compra</h2>

  <!-- Resumen de productos -->
  <?php foreach ($_SESSION['carrito'] as $item): ?>
    <div class="item">
      <div>
        <p><strong><?= htmlspecialchars($item['producto']) ?></strong></p>
        <p>$<?= number_format($item['precio'], 0, ',', '.') ?> x <?= $item['cantidad'] ?></p>
      </div>
      <p>Total: $<?= number_format($item['precio'] * $item['cantidad'], 0, ',', '.') ?></p>
    </div>
  <?php endforeach; ?>

  <div class="total">Total a pagar: $<?= number_format($total, 0, ',', '.') ?></div>

  <!-- Formulario de pago -->
  <form method="POST">
    <input type="text" name="nombre" placeholder="Nombre en la tarjeta" required>
    <input type="text" name="tarjeta" placeholder="Número de tarjeta" required>
    <input type="text" name="expira" placeholder="vencimiento" required>
    <input type="text" name="cvv" placeholder="CVV" required>
    <button type="submit">Confirmar Pago</button>
  </form>

  <!-- Métodos de pago -->
  <div class="metodos">
    <p>Métodos de pago simulados:</p>
    <img src="assets/visa.png" alt="Visa">
    <img src="assets/mastercard.png" alt="Mastercard">
    <img src="assets/amex.png" alt="Amex">
    <img src="assets/mercadopago.png" alt="MercadoPago">
    <img src="assets/pagofacil.png" alt="Pago Fácil">
    <img src="assets/rapipago.png" alt="RapiPago">
  </div>
</section>
</body>
</html>
