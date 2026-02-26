<?php
$producto_id = isset($_GET['producto']) ? (int)$_GET['producto'] : 0;
$productos = [
    1 => ['nombre' => 'Croissant', 'precio' => 2.50, 'icono' => '&#129360;', 'descripcion' => 'Hojaldrado, suave y con un toque de mantequilla.'],
    2 => ['nombre' => 'Cupcake', 'precio' => 3.00, 'icono' => '&#129473;', 'descripcion' => 'Vainilla con frosting de frambuesa, chispas de colores.'],
    3 => ['nombre' => 'Galleta', 'precio' => 2.00, 'icono' => '&#127850;', 'descripcion' => 'Chocolate blanco y arándanos, recién horneadas.'],
];
if (!array_key_exists($producto_id, $productos)) {
    header('Location: index.php');
    exit;
}
$producto = $productos[$producto_id];

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cantidad = (int)$_POST['cantidad'];
    $total = $cantidad * $producto['precio'];
    $mensaje = "¡Gracias por tu compra! Has adquirido $cantidad {$producto['nombre']}(s) por $$total. Te contactaremos pronto.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprar <?php echo $producto['nombre']; ?> · Bites</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
    <div class="container header-content">
        <div class="logo">
            <i class="fas fa-cake-candles"></i>
            <span>Bites</span>
        </div>
    </div>
</header>

<main class="container">
    <div class="compra-container">
        <?php if ($mensaje): ?>
            <div class="mensaje-exito">
                <i class="fas fa-check-circle" style="margin-right: 10px;"></i> <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <div class="producto-detalle">
            <div class="producto-icono-grande">
                <?php echo $producto['icono']; ?>
            </div>
            <div class="producto-info">
                <h2><?php echo $producto['nombre']; ?></h2>
                <p style="font-size: 1.3rem; color: #8f7a86;"><?php echo $producto['descripcion']; ?></p>
                <div class="producto-precio">$<?php echo number_format($producto['precio'], 2); ?></div>
            </div>
        </div>

        <div class="form-compra">
            <h3 style="font-size: 2rem; margin-bottom: 20px; color: #b28782;">¿Cuántos quieres?</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="cantidad">Cantidad:</label>
                    <input type="number" id="cantidad" name="cantidad" min="1" value="1" required>
                </div>
                <button type="submit" class="btn-comprar">Comprar ahora</button>
            </form>
            <a href="index.php" class="volver"><i class="fas fa-arrow-left"></i> Seguir comprando</a>
        </div>
    </div>
</main>

<footer>
    <div class="container">
        <div class="footer-content">
            <div class="contact-info">
                <p><i class="fas fa-map-pin"></i> Centro Comercial Bambú City Center, San Benito, San Salvador.</p>
                <p><i class="fas fa-phone-alt"></i> 2264-5877</p>
                <p><i class="fas fa-envelope"></i> bites.pastel@gmail.com</p>
            </div>
        </div>
        <div class="copyright">
            &copy; 2026 Bites · Panadería Pastel
        </div>
    </div>
</footer>

</body>
</html>