<?php
session_start();
$logueado = isset($_SESSION['nombre']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dulce Capricho - Inicio</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- AOS Animations -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <style>
    :root {
      --rosita: #f8c6d8;
      --rosa-claro: #fde2eb;
      --blanco: #fff;
      --dorado: #a12270ff;
      --gris: #555;
    }
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: var(--rosa-claro);
      color: var(--gris);
      scroll-behavior: smooth;
    }
    header {
      background: var(--blanco);
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #f3c0ce;
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    .logo img { width: 120px; height: 60px; }
    nav a {
      margin: 0 1rem;
      text-decoration: none;
      color: #e66ba0;
      font-weight: bold;
      transition: color 0.3s ease;
    }
    nav a:hover { color: #d94d8c; }
    .btn-login {
      background-color: #e66ba0;
      color: white;
      padding: 8px 16px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-weight: bold;
      text-decoration: none;
      transition: background 0.3s ease;
    }
    .btn-login:hover { background: #d94d8c; }
    .hero {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 4rem 2rem;
      background: linear-gradient(to bottom, #fde1ec, #fbc2d9);
      gap: 2rem;
      flex-wrap: wrap;
    }
    .hero img {
      max-width: 650px; width: 100%; height: auto;
      order: 2;
    }
    .hero-text { max-width: 500px; order: 1; }
    .hero-text h1 {
      font-size: 2.5rem;
      font-weight: bold;
      margin-bottom: 1rem;
      color: #e66ba0;
    }
    .hero-text h1 span {
      background: linear-gradient(90deg, #a12270ff, #9a6720ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .btn-catalogo {
      margin-top: 1.5rem;
      background: #e66ba0;
      color: white;
      padding: 12px 24px;
      border-radius: 25px;
      border: none;
      font-size: 1rem;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }
    .btn-catalogo:hover { background: #d94d8c; }
    .catalogo {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
      padding: 2rem;
    }
    .producto {
      background: var(--blanco);
      border-radius: 20px;
      padding: 1.5rem;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s ease;
    }
    .producto:hover { transform: scale(1.05); }
    .producto img {
      width: 100%; height: 200px;
      object-fit: cover;
      border-radius: 15px;
      margin-bottom: 1rem;
    }
    .precio { color: var(--dorado); font-weight: bold; margin: 0.5rem 0; }
    button {
      background: var(--rosita);
      border: none;
      padding: 0.7rem 1.2rem;
      border-radius: 30px;
      cursor: pointer;
      font-weight: bold;
      color: var(--gris);
      transition: all 0.3s ease;
    }
    button:hover { background: var(--dorado); color: var(--blanco); }
    footer {
      background: var(--rosita);
      text-align: center;
      padding: 1rem;
      margin-top: 3rem;
      color: var(--gris);
    }
  </style>
  
</head>
<body>

<header>
  <div class="logo">
    <img src="DC.jpg" alt="Dulce Capricho">
  </div>
  <nav>
    <a href="inicio.php">Inicio</a>
    <a href="#catalogo">Catálogo</a>
    <a href="micarrito.php">Mi Carrito</a>
    <a href="sobrenos.php">Sobre Nosotros</a>
  </nav>
  <?php if (!$logueado): ?>
    <a href="login.php" class="btn-login">Iniciar Sesión</a>
  <?php else: ?>
    <a href="logout.php" class="btn-login">Cerrar Sesión</a>
  <?php endif; ?>
</header>

<section class="hero" id="inicio">
  <div class="hero-text" data-aos="fade-right">
    <h1>🧁<span>ENDULZAMOS TUS MOMENTOS ESPECIALES</span></h1>
    <p>
      En <b>Dulce Capricho</b> elaboramos postres y pasteles artesanales 
      con ingredientes frescos y naturales. Queremos acompañarte en cada 
      momento especial con el sabor y la calidad que merecés.
    </p>
  </div>
  <img src="cupcakes.png" alt="Cupcakes Dulce Capricho" data-aos="fade-left">
</section>

<!-- 🧁 CATÁLOGO -->
<section id="catalogo">
  <h3 style="text-align:center; color: var(--dorado); font-size:2rem;">Nuestro Catálogo</h3>
  <div class="catalogo">
    <div class="producto">
      <img src="assets/muffins.jpg" alt="Muffins de Chocolate">
      <h4>Muffins de Chocolate</h4>
      <p>Esponjosos y llenos de cacao, perfectos para un momento dulce.</p>
      <p class="precio">$12.000 (6 unidades)</p>
      <button onclick="agregarCarrito('Muffins de Chocolate',12000)">Agregar al carrito</button>
    </div>

    <div class="producto">
      <img src="assets/cookies.jpg" alt="Cookies con Chispitas">
      <h4>Cookies con Chispitas</h4>
      <p>Crujientes por fuera, suaves por dentro. El clásico favorito.</p>
      <p class="precio">$10.000 (12 unidades)</p>
      <button onclick="agregarCarrito('Cookies con Chispitas',10000)">Agregar al carrito</button>
    </div>

    <div class="producto">
      <img src="assets/redvelvet.jpg" alt="Red Velvet">
      <h4>Red Velvet</h4>
      <p>Bizcochuelo rojo aterciopelado con crema de queso. Elegancia en cada bocado.</p>
      <p class="precio">$35.000 (2 kilos)</p>
      <button onclick="agregarCarrito('Red Velvet',35000)">Agregar al carrito</button>
    </div>

    <div class="producto">
      <img src="assets/chesee.jpg" alt="Cheesecake de Frutilla">
      <h4>Cheesecake de Frutilla</h4>
      <p>Base crocante y cubierta de frutillas frescas. Refrescante y delicioso.</p>
      <p class="precio">$28.000 (1.5 kilos)</p>
      <button onclick="agregarCarrito('Cheesecake de Frutilla',28000)">Agregar al carrito</button>
    </div>

    <div class="producto">
      <img src="assets/brownies.jpg" alt="Brownies Tentación">
      <h4>Brownies Tentación</h4>
      <p>Intensos en chocolate con nueces tostadas. Un vicio irresistible.</p>
      <p class="precio">$15.000 (12 unidades)</p>
      <button onclick="agregarCarrito('Brownies Tentación',15000)">Agregar al carrito</button>
    </div>
  </div>
</section>

<footer style="background:#f8c6d8; text-align:center; padding:20px; margin-top:30px; color:#555;">
  <p style="font-weight:bold; margin:5px 0;">🧁 Dulce Capricho - Endulzamos tus momentos especiales</p>
  <div style="margin:10px 0;">
    <a href="inicio.php" style="text-decoration:none; color:#a12270ff; font-weight:bold; margin:0 8px;">Inicio</a> |
    <a href="inicio.php#catalogo" style="text-decoration:none; color:#a12270ff; font-weight:bold; margin:0 8px;">Catálogo</a> |
    <a href="sobrenos.php" style="text-decoration:none; color:#a12270ff; font-weight:bold; margin:0 8px;">Sobre Nosotros</a> 
  </div>
  <p style="font-size:0.9rem; margin-top:10px;">© <?php echo date("Y"); ?> Dulce Capricho. Todos los derechos reservados.</p>
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({ duration: 1000, once: true });

function agregarCarrito(nombreProducto, precio) {
  const logueado = <?php echo $logueado ? 'true' : 'false'; ?>;
  if (!logueado) {
    alert("Debes iniciar sesión para agregar productos al carrito.");
    window.location.href = "login.php";
  } else {
    window.location.href = "micarrito.php?producto=" + encodeURIComponent(nombreProducto) + "&precio=" + precio;
  }
}
</script>

</body>
<?php if (isset($_GET["msg"])): ?>
<script>
alert("✅ <?php echo htmlspecialchars($_GET["msg"]); ?>");
</script>
<?php endif; ?>

</html>
