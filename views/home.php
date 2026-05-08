<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assetes/css/style_home.css">
    <link rel="icon" href="../imagenes/icono.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Pastelería Evylian - Inicio</title>
</head>
<body>

    <!-- Header Superior -->
    <header class="main-header">
        <div class="logo-area">
            <img src="../imagenes/logo1.png" alt="Logo">
            <h1>Pasteleria <span>PASTVY</span></h1>
        </div>
        <div class="header-nav">
            <div class="search-bar">
                <input type="text" placeholder="¿Qué postre buscas hoy?">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <div class="user-info">
                <span>Bienvenida, <?php echo $_SESSION['usuario'] ?? 'Invitada'; ?></span>
            </div>
        </div>
    </header>

    <div class="layout-wrapper">
        <!-- Sidebar Izquierdo -->
        <aside class="sidebar">
            <nav class="side-nav">
                <ul>
                    <li><a href="home.php" class="active"><i class="fa-solid fa-house"></i> Inicio</a></li>
                    <li><a href="productos.php"><i class="fa-solid fa-cake-candles"></i> Nuestros Productos</a></li>
                    <li><a href="cita.php"><i class="fa-solid fa-calendar-check"></i> Agendar Cita</a></li>
                    <li><a href="cliente.php"><i class="fa-solid fa-users"></i> Clientes</a></li>
                    <li><a href="reportes.php"><i class="fa-solid fa-chart-line"></i> Reportes</a></li>
                    <li class="separator"></li>
                    <li><a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Contenido Principal -->
        <main class="main-content">
            <section class="hero-banner">
                <div class="hero-text">
                    <h2>Arte hecho dulzura</h2>
                    <p>Gestiona tus pedidos y agenda citas personalizadas para eventos especiales.</p>
                    <button class="btn-cta">Nueva Cita</button>
                </div>
            </section>

            <section class="product-grid-section">
                <h3>Productos Destacados</h3>
                <div class="product-grid">
                    <!-- Ejemplo de producto -->
                    <div class="product-card">
                        <div class="product-img">
                            <img src="../imagenes/torta1.jpg" alt="Torta">
                        </div>
                        <div class="product-info">
                            <h4>Torta de Bodas Velvet</h4>
                            <p>Elegancia en cada bocado.</p>
                            <span class="price">S/ 120.00</span>
                        </div>
                    </div>
                    <!-- Repetir cards para más productos -->
                </div>
            </section>
        </main>
    </div>

    <footer class="main-footer">
        <p>&copy; 2024 Pastelería Evylian. Todos los derechos reservados.</p>
        <div class="socials">
            <a href="#"><i class="fa-brands fa-facebook"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
    </footer>

</body>
</html>