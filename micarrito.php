<?php
session_start();

// Si no está logueado, lo mandamos a login
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
    exit();
}

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Agregar producto (cuando viene por GET desde JavaScript)
if (isset($_GET['producto']) && isset($_GET['precio'])) {
    $producto = $_GET['producto'];
    $precio = floatval($_GET['precio']);
    $encontrado = false;

    // Si el producto ya está en el carrito, aumenta la cantidad
    foreach ($_SESSION['carrito'] as &$item) {
        if ($item['producto'] === $producto) {
            $item['cantidad']++;
            $encontrado = true;
            break;
        }
    }

    // Si no estaba en el carrito, se agrega nuevo
    if (!$encontrado) {
        $_SESSION['carrito'][] = [
            "producto" => $producto,
            "precio" => $precio,
            "cantidad" => 1
        ];
    }
    // Redirigir para evitar recarga duplicada
    header("Location: micarrito.php");
    exit();
}

// Eliminar producto
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    unset($_SESSION['carrito'][$id]);
    $_SESSION['carrito'] = array_values($_SESSION['carrito']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dulce Capricho - Carrito</title>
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
      max-width: 900px;
      margin: 30px auto;
      background:#ffe6eb;
      border-radius:20px;
      padding:30px;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }
    .carrito h2 {
      color:#c44d61;
      font-size:36px;
      text-align:center;
      margin-bottom:30px;
    }
    .item {
      display:flex;
      justify-content:space-between;
      align-items:center;
      background:#fff0f4;
      border-radius:15px;
      padding:15px 20px;
      margin-bottom:20px;
    }
    .item strong {
      color:#c44d61;
      font-size:20px;
    }
    .item p {
      margin:5px 0;
    }
    .item button {
      background:#c44d61;
      color:white;
      border:none;
      padding:8px 15px;
      border-radius:15px;
      cursor:pointer;
    }
    .total {
      text-align:right;
      font-size:22px;
      font-weight:bold;
      margin-top:20px;
      color:#c44d61;
    }
    .pago {
      text-align:right;
      margin-top:20px;
    }
    .pago button {
      background:#c44d61;
      color:white;
      border:none;
      padding:12px 25px;
      border-radius:25px;
      cursor:pointer;
      font-size:18px;
    }
  </style>
  <script>
    // Función para agregar producto desde cualquier botón "Agregar al carrito"
    function agregarCarrito(nombre, precio) {
      window.location.href = "micarrito.php?producto=" + encodeURIComponent(nombre) + "&precio=" + precio;
    }
  </script>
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
  <h2>🛒 MI CARRITO</h2>
  <?php if (empty($_SESSION['carrito'])): ?>
    <p style="text-align:center; color:#c44d61;">Tu carrito está vacío</p>
  <?php else: ?>
    <?php $total = 0; ?>
    <?php foreach ($_SESSION['carrito'] as $i => $item): ?>
      <div class="item">
        <div>
          <p><strong><?= htmlspecialchars($item['producto']) ?></strong></p>
          <p>$<?= number_format($item['precio'], 0, ',', '.') ?></p>
          <p>Cantidad: <?= $item['cantidad'] ?></p>
        </div>
        <a href="micarrito.php?eliminar=<?= $i ?>"><button>Eliminar</button></a>
      </div>
      <?php $total += $item['precio'] * $item['cantidad']; ?>
    <?php endforeach; ?>

    <div class="total">Total: $<?= number_format($total, 0, ',', '.') ?></div>
    <div class="pago">
      <a href="pago.php"><button>Comprar carrito</button></a>
    </div>
  <?php endif; ?>
</section>
</body>
</html>
