<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bites · panadería pastel</title>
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
    <section class="hero">
        <div class="hero-text">
            <h1>Mordiscos de felicidad ✨</h1>
            <p>Dulzura horneada con amor y un toque pastel. <br> Panadería artesanal Bites.</p>
        </div>
        <div class="hero-icon">
            <i class="fas fa-cookie-bite"></i> 
        </div>
    </section>

    <h2 class="section-title">Nuestros favoritos</h2>
    <div class="product-grid">
        <a href="compra.php?producto=1" class="product-link">
            <div class="product-card">
                <div class="product-icon"><span>&#129360;</span></div>
                <h3>Croissant</h3>
                <p>Hojaldrado, suave y con un toque de mantequilla.</p>
                <span class="price">$2.50</span>
            </div>
        </a>
        <a href="compra.php?producto=2" class="product-link">
            <div class="product-card">
                <div class="product-icon"><span>&#129473;</span></div>
                <h3>Cupcake</h3>
                <p>Vainilla con frosting de frambuesa, chispas de colores.</p>
                <span class="price">$3.00</span>
            </div>
        </a>
        <a href="compra.php?producto=3" class="product-link">
            <div class="product-card">
                <div class="product-icon"><span>&#127850;</span></div>
                <h3>Galleta</h3>
                <p>Chocolate blanco y arándanos, recién horneadas.</p>
                <span class="price">$2.00</span>
            </div>
        </a>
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

<div style="position: fixed; bottom: 20px; right: 20px; opacity: 0.5; font-size: 3rem; pointer-events: none;">🧁</div>

</body>
</html>