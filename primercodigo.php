<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['nombre'])) {
    // Redirigir a login.php si no está logueado
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dulce Capricho - Carrito y Pago</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #fddde6;
      color: #333;
    }
    header {
      background: #f8c6d4;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 {
      color: #b82d5e;
      margin: 0;
      font-size: 24px;
    }
    nav a {
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
      color: #b82d5e;
    }
    nav a:hover { text-decoration: underline; }
    .container {
      max-width: 1000px;
      margin: 30px auto;
      background: #ffe6ee;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #d93674;
      margin-bottom: 20px;
      font-size: 28px;
    }
    .producto {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 20px;
    }
    .producto img {
      width: 120px;
      border-radius: 10px;
    }
    .producto-info { flex: 1; }
    .producto-info h3 { margin: 0; color: #b82d5e; }
    .cantidad {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    input[type="number"], input[type="text"] {
      padding: 8px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      background: #d93674;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      font-weight: bold;
    }
    button:hover { background: #b82d5e; }
    .btn-secundario {
      background: #ccc; color: #333;
    }
    .btn-secundario:hover { background: #aaa; }
    .pago { display: none; }
    .metodo-pago {
      background: #f8c6d4;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 20px;
    }
    .metodo-pago label { font-weight: bold; color: #b82d5e; display: block; margin-top: 10px; }
    .medios { display: flex; gap: 15px; margin-top: 10px; }
    .medios img { width: 50px; }
    #mensaje {
      text-align: center;
      margin-top: 20px;
      font-size: 18px;
      font-weight: bold;
    }
    footer {
      text-align: center;
      padding: 15px;
      background: #f8c6d4;
      margin-top: 30px;
      border-radius: 0 0 15px 15px;
    }
  </style>
</head>
<body>
  <!-- HEADER -->
 <header>
  <h1>Dulce Capricho</h1>
  <nav>
    <a href="inicio.php">Inicio</a>
    <a href="inicio.php#catalogo">Catálogo</a>
    <a href="micarrito.php">Mi Carrito</a>
    <a href="sobrenos.php">Sobre Nosotros</a>
  </nav>
  <a href="login.php"><button>Iniciar Sesión</button></a>
</header>
z

  <!-- CARRITO -->
  <section id="carrito" class="container">
    <h2>🛒 MI CARRITO</h2>
    <div class="producto">
      <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=200&q=60" alt="Red Velvet">
      <div class="producto-info">
        <h3>Red Velvet</h3>
        <p>Precio unitario: $35.000</p>
        <div class="cantidad">
          <label for="cantidad">Cantidad:</label>
          <input type="number" id="cantidad" value="1" min="1">
        </div>
      </div>
    </div>
    <div style="text-align: right;">
      <button class="btn-secundario">Eliminar</button>
      <button onclick="mostrarPago()">Comprar producto</button>
    </div>
  </section>

  <!-- PAGO -->
  <section id="pago" class="container pago">
    <h2>💳 TERMINA TU COMPRA AQUÍ</h2>
    <div class="producto">
      <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=200&q=60" alt="Red Velvet">
      <div class="producto-info">
        <h3>Red Velvet</h3>
        <p>Precio unitario: $35.000</p>
        <p>Cantidad: <span id="cantidadResumen">1</span></p>
        <p>Envío: $2.000</p>
        <p><strong>Total a pagar: <span id="totalPagar">$37.000</span></strong></p>
      </div>
    </div>

    <div class="metodo-pago">
      <label for="tarjeta">Número de tarjeta</label>
      <input type="text" id="tarjeta" placeholder="0000 0000 0000 0000">
      <label for="cvv">Código CVV</label>
      <input type="text" id="cvv" placeholder="123">
    </div>

    <div>
      <p><strong>Medios de pago:</strong></p>
      <div class="medios">
        <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" alt="Visa">
        <img src="https://upload.wikimedia.org/wikipedia/commons/0/0e/Mastercard-logo.png" alt="Mastercard">
        <img src="https://upload.wikimedia.org/wikipedia/commons/f/f0/American_Express_logo_%282018%29.svg" alt="Amex">
        <img src="https://upload.wikimedia.org/wikipedia/commons/3/39/PayPal_logo.svg" alt="Paypal">
      </div>
    </div>

    <div style="margin-top: 20px; text-align: right;">
      <button class="btn-secundario" onclick="mostrarCarrito()">Cancelar compra</button>
      <button onclick="procesarPago()">Confirmar compra</button>
    </div>

    <div id="mensaje"></div>
  </section>

  <footer>
    <p>¿Necesitas ayuda? Contáctanos</p>
  </footer>

  <script>
    function mostrarPago() {
      const cantidad = parseInt(document.getElementById('cantidad').value);
      const subtotal = cantidad * 35000;
      const envio = 2000;
      const total = subtotal + envio;

      document.getElementById('carrito').style.display = 'none';
      document.getElementById('pago').style.display = 'block';
      document.getElementById('cantidadResumen').innerText = cantidad;
      document.getElementById('totalPagar').innerText = "$" + total.toLocaleString();
    }

    function mostrarCarrito() {
      document.getElementById('carrito').style.display = 'block';
      document.getElementById('pago').style.display = 'none';
      document.getElementById('mensaje').innerText = "";
    }

    function procesarPago() {
      const tarjeta = document.getElementById('tarjeta').value.trim();
      const cvv = document.getElementById('cvv').value.trim();
      const mensaje = document.getElementById('mensaje');

      if (tarjeta.length >= 13 && tarjeta.length <= 19 && cvv.length === 3) {
        mensaje.style.color = "green";
        mensaje.innerText = "✅ ¡Pago exitoso! Gracias por tu compra 🎉";
      } else {
        mensaje.style.color = "red";
        mensaje.innerText = "❌ Error: revisa los datos de tu tarjeta";
      }
    }
  </script>
</body>
</html>
