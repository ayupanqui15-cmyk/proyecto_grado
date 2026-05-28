<!-- Importamos las fuentes exactas: Cursiva elegante y Poppins moderna -->
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<!-- Font Awesome para los iconos de redes sociales -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    :root {
        --primary-green: #2d5a27;
        --accent-gold: #f39c12;
        --light-bg: #fdfdfd;
        --dark-footer: #1a1a1a;
        --text-gray: #555;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--light-bg);
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }

    .font-cursive {
        font-family: 'Dancing Script', cursive !important;
    }

    /* 1. CUADRO DE VIDEO GIGANTE (HERO SECTION) */
    .hero-section {
        position: relative;
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        text-align: center;
        overflow: hidden;
    }

    .hero-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.4); 
        z-index: 1;
    }

    .hero-video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 0;
    }

    .hero-section h1, .hero-section h2,.hero-section h3, .hero-section p, .btn-whatsapp-hero {
        z-index: 2;
    }

    .hero-section h1 {
        font-family: 'Dancing Script', cursive;
        font-size: 8rem;
        margin-bottom: 0;
        line-height: 1;
        text-shadow: 3px 3px 10px rgba(0,0,0,0.5);
    }

    .hero-section h2 {
        font-family: 'Dancing Script', cursive;
        font-size: 5rem;
        margin-bottom: 0;
        line-height: 1;
        text-shadow: 3px 3px 10px rgba(0,0,0,0.5);
    }
     .hero-section h3 {
        font-size: 2.5rem;
        font-weight: 600;
        color: var(--accent-gold);
        margin-top: 1;
        text-transform: uppercase;
    }

    .hero-section p {
        font-size: 1.3rem;
        max-width: 700px;
        font-weight: 300;
    }

    /* BOTÓN DE RESERVAS FLOTANTE */
    .whatsapp-float {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background-color: #25D366;
        color: white !important;
        width: auto;
        height: 50px;
        padding: 0 25px;
        border-radius: 50px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 18px;
        font-weight: 600;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        z-index: 1000;
        transition: 0.3s;
        text-decoration: none;
        gap: 10px;
    }

    .whatsapp-float:hover {
        transform: scale(1.1);
        background-color: #128C7E;
        color: white !important;
    }

    .btn-whatsapp-hero {
        background-color: #25D366;
        color: white;
        padding: 15px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: 0.3s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .btn-whatsapp-hero:hover {
        transform: scale(1.1);
        color: white;
        background-color: #128C7E;
    }

    /* 2. TEXTO DE BIENVENIDA */
    .welcome-section {
        padding: 100px 20px;
        text-align: center;
        background: white;
    }

    .welcome-section img.logo-center {
        width: 250px;
        margin-bottom: 20px;
    }

    .welcome-section h3 {
        font-size: 2rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 30px;
    }

    .welcome-section p {
        max-width: 800px;
        margin: 0 auto;
        color: var(--text-gray);
        font-size: 1.1rem;
        line-height: 1.8;
    }

    /* 3. GALERÍA DE IMÁGENES (CORREGIDO EL EFECTO DE SOBRESALIR) */
    .gallery-title {
        text-align: center;
        font-family: 'Dancing Script', cursive;
        font-size: 4rem;
        color: white;
        margin-bottom: 30px;
        text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
    }

    .gallery-container {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('view/img/galeria5.jpg');
        background-size: cover;
        padding: 60px 20px;
    }

    .grid-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .grid-gallery img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 15px;
        transition: 0.4s ease-in-out; /* Transición suave */
        cursor: pointer;
        border: 3px solid white;
        position: relative; /* Necesario para que el z-index funcione */
        z-index: 1;
    }

    .grid-gallery img:hover {
        transform: scale(1.1); /* Aumenta el tamaño para que sobresalga */
        z-index: 10; /* Lo pone por encima de las otras imágenes */
        box-shadow: 0 15px 30px rgba(0,0,0,0.7); /* Sombra profunda para efecto 3D */
        filter: brightness(1.1);
    }

    /* 4. GALERÍA DE VIDEOS (CORREGIDO AUTOPLAY Y MUTE) */
    .video-section {
        padding: 80px 20px;
        text-align: center;
        background: white;
    }

    .video-container {
        max-width: 900px;
        margin: 0 auto;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        background: black;
    }

    .video-container video {
        width: 100%;
        height: 500px;
        object-fit: cover;
        display: block;
    }

    /* 5. UBICACIÓN */
    .location-section {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('view/img/galeria2.jpg');
        background-size: cover;
        padding: 80px 20px;
        text-align: center;
        color: white;
    }

    .map-box {
        max-width: 800px;
        margin: 30px auto;
        border-radius: 30px;
        overflow: hidden;
        border: 5px solid white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        background: white;
    }

    /* 6. REDES SOCIALES Y CONTACTO */
    .contact-section {
        padding: 80px 20px;
        text-align: center;
        background: white;
    }

    .social-icons {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin: 40px 0;
    }

    .social-icons a {
        font-size: 3rem;
        color: var(--text-gray);
        transition: 0.3s;
    }

    .social-icons a:hover {
        color: var(--primary-green);
        transform: translateY(-10px);
    }

    /* FOOTER */
    footer {
        background-color: var(--dark-footer);
        color: white;
        padding: 60px 20px;
        text-align: center;
        background-image: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('view/img/galeria3.jpg');
        background-size: cover;
    }

    .footer-content {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
        max-width: 1200px;
        margin: 0 auto;
        text-align: left;
    }

    .footer-col {
        flex: 1;
        min-width: 250px;
        margin: 20px;
    }

    .footer-col h4 {
        color: var(--accent-gold);
        margin-bottom: 20px;
        font-weight: 600;
    }

    .footer-col p {
        font-size: 0.9rem;
        opacity: 0.8;
    }
</style>

<!-- CONTENIDO DE LA PÁGINA -->
<div class="reservacion-body">

    <!-- 1. HERO SECTION -->
    <section class="hero-section">
        <video autoplay muted loop playsinline class="hero-video">
            <source src="view/img/WhatsApp Video 2026-04-11 at 2.44.40 AM.mp4" type="video/mp4">
            Tu navegador no soporta videos.
        </video>

        <h1>Quinta Balneario</h1>
        <h2>Hospedaje</h2>
        <h3>Las Parabas</h3>
        <p>El lugar perfecto para desconectar y vivir experiencias inolvidables en plena naturaleza.</p>
        <br>
        
    </section>

    <!-- 2. BIENVENIDA -->
    <section class="welcome-section">
        <img src="view/img/logo_balneario1.jpg" alt="Logo Las Parabas" class="logo-center">
        <h3>Tu Santuario de Descanso y Aventura en Plena Naturaleza</h3>
        <p>Te damos la bienvenida al Balneario Las Parabas, un oasis de paz y entretenimiento diseñado para que desconectes por completo del día a día. Inmerso en una exuberante vegetación, nuestro complejo es el destino ideal para crear recuerdos inolvidables junto a tu familia, amigos o en pareja.</p>
    </section>

    <!-- 3. GALERÍA DE IMÁGENES -->
    <section class="gallery-container">
        <h2 class="gallery-title font-cursive">Galería de Imágenes</h2>
        <div class="grid-gallery">
            <img src="view/img/galeria1.jpg" alt="Foto 1">
            <img src="view/img/galeria2.jpg" alt="Foto 2">
            <img src="view/img/galeria3.jpg" alt="Foto 3">
            <img src="view/img/galeria4.jpg" alt="Foto 4">
            <img src="view/img/galeria5.jpg" alt="Foto 5">
            <img src="view/img/galeria6.jpg" alt="Foto 6">
            <img src="view/img/galeria7.jpg" alt="Foto 7">
            <img src="view/img/galeria8.jpg" alt="Foto 8">
            <img src="view/img/galeria9.jpg" alt="Foto 9">
            <img src="view/img/galeria10.jpg" alt="Foto 10">
            <img src="view/img/galeria11.jpg" alt="Foto 11">
            <img src="view/img/galeria12.jpg" alt="Foto 12">
            <img src="view/img/galeria13.jpg" alt="Foto 13">
            <img src="view/img/galeria14.jpg" alt="Foto 14">
            <img src="view/img/galeria15.jpg" alt="Foto 15">
            <img src="view/img/galeria16.jpg" alt="Foto 16">
            <img src="view/img/galeria17.jpg" alt="Foto 17">
            <img src="view/img/galeria18.jpg" alt="Foto 18">
            <img src="view/img/imagen5.jpg" alt="Foto 19">
            <img src="view/img/imagen3.jpg" alt="Foto 20">
            <img src="view/img/imagen4.jpg" alt="Foto 21">
            <img src="view/img/imagen6.jpg" alt="Foto 21">
            <img src="view/img/imagen7.jpg" alt="Foto 21">
            <img src="view/img/imagen8.jpg" alt="Foto 21">
        </div>
    </section>

    <!-- 4. GALERÍA DE VIDEOS (CAMBIADO A VIDEO TAG PARA AUTOPLAY) -->
    <section class="video-section">
        <h2 class="font-cursive" style="font-size: 4rem; color: var(--primary-green);">Galería de Videos</h2>
        <div class="video-container">
            <video autoplay muted loop playsinline controls>
                <source src="view/img/WhatsApp Video 2026-04-11 at 2.44.40 AM.mp4" type="video/mp4">
                Tu navegador no soporta videos.
            </video>
        </div>
    </section>

    <!-- 5. UBICACIÓN -->
    <section class="location-section">
        <h2 class="font-cursive" style="font-size: 4rem;">Nuestra Ubicación</h2>
        <div class="map-box">
            <iframe 
                src="https://www.google.com/maps?q=Balneario+Las+Parabas+Cotoca&output=embed" 
                width="100%" 
                height="400" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
        <p class="lead">Tus mejores vacaciones te esperan</p>
    </section>

    <!-- 6. REDES SOCIALES Y CONTACTO -->
    <section class="contact-section">
        <h2 class="font-cursive" style="font-size: 4rem; color: var(--primary-green);">Redes Sociales</h2>
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-tiktok"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
        </div>

        <h2 class="font-cursive" style="font-size: 4rem; color: var(--primary-green); margin-top: 50px;">Contáctanos</h2>
        <div class="social-icons">
            <a href="mailto:correo@parabas.com"><i class="fas fa-envelope"></i></a>
            <a href="https://wa.me/tu_numero"><i class="fab fa-whatsapp"></i></a>
            <a href="tel:tu_numero"><i class="fas fa-phone"></i></a>
            <a href="#"><i class="fab fa-telegram"></i></a>
        </div>
    </section>

    <!-- FOOTER FINAL -->
    <footer>
        <div class="footer-content">
            <div class="footer-col">
                <img src="view/img/logo_balneario1.jpg" alt="Logo" style="width: 150px; margin-bottom: 20px;">
                <p>Balneario Las Parabas. <br> El destino ideal para tu descanso.</p>
                <div class="social-icons" style="justify-content: flex-start; gap: 15px;">
                    <a href="#" style="font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
                    <a href="#" style="font-size: 1.5rem;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="font-size: 1.5rem;"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Secciones</h4>
                <p><a href="index.php" style="color: white; text-decoration: none;">Inicio</a></p>
                <p><a href="#" style="color: white; text-decoration: none;">Descripción</a></p>
                <p><a href="#" style="color: white; text-decoration: none;">Galería</a></p>
                <p><a href="?c=reservacion&a=IndexPage" style="color: white; text-decoration: none;">Reservaciones</a></p>
                <p><a href="#" style="color: white; text-decoration: none;">Ubicación</a></p>
            </div>
            <div class="footer-col">
                <h4>Horarios de Atención</h4>
                <p><i class="far fa-clock"></i>Balneario de: Lunes - Domingo: 08:00 - 19:00</p>
                <p><i class="far fa-clock"></i>Hospedaje: 24 horas del dia</p>
                <p><i class="fas fa-map-marker-alt"></i> Santa Cruz - Cotoca</p>
                <p><i class="far fa-envelope"></i> contacto@lasparabas.com</p>
            </div>
        </div>
        <hr style="border-color: rgba(255,255,255,0.1); margin: 40px 0;">
        <p style="font-size: 0.8rem; opacity: 0.6;">Copyright 2026 - Balneario Las Parabas. Todos los derechos reservados.</p>
    </footer>

    <!-- Busca el botón de Reservas al final de tu página principal y ponle este link -->
        <a href="index.php?c=reservacion&a=IndexPage" class="whatsapp-float" target="_self">
            <i class="fas fa-calendar-alt"></i> Reservaciones
        </a>
</div>