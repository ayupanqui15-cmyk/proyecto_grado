<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Panel Principal - Resort Premium</title>
  <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../assets/vendors/flag-icon-css/css/flag-icon.min.css">
  <link rel="stylesheet" href="../assets/vendors/jvectormap/jquery-jvectormap.css">
  <link rel="stylesheet" href="../assets/css/demo/style.css">
  
  <style>
    /* PALETA DE COLORES COORDINADA CON EL SIDEBAR VERDE */
    :root {
      --resort-dark-green: #2d5a27;
      --resort-leaf-green: #4caf50;
      --resort-water-blue: #00acc1;
      --resort-light-bg: #f8faf9;
      --resort-accent: #ffd700; 
    }

    body { background-color: var(--resort-light-bg) !important; }

    .mdc-top-app-bar {
      background-color: #ffffff !important;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05) !important;
    }
    .mdc-top-app-bar__title {
      color: var(--resort-dark-green) !important;
      font-weight: 800 !important;
      letter-spacing: 1px;
    }
    
    /* ESTILO DE LA CÁPSULA DE BIENVENIDA (ESTILO DE LA IMAGEN DE EJEMPLO) */
    .welcome-pill {
      display: inline-flex;
      align-items: center;
      background-color: rgba(76, 175, 80, 0.12); /* Verde suave translúcido a tono con el resort */
      border: 1px solid rgba(76, 175, 80, 0.3);
      padding: 6px 16px;
      border-radius: 50px;
      margin-right: 15px;
      color: var(--resort-dark-green);
      font-size: 0.85rem;
      font-weight: 500;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
    }
    .welcome-pill i {
      font-size: 1.15rem;
      margin-right: 6px;
      color: var(--resort-leaf-green);
    }
    .welcome-pill strong {
      font-weight: 700;
      margin-left: 3px;
    }
    
    /* TARJETAS DE INDICADORES SUPERIORES */
    .info-card {
      border-radius: 20px !important;
      border: none !important;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    .info-card:hover { transform: translateY(-8px); box-shadow: 0 12px 20px rgba(0,0,0,0.1) !important; }
    
    .info-card--success { background: linear-gradient(135deg, #4caf50 0%, #2d5a27 100%) !important; color: white !important; }
    .info-card--danger { background: linear-gradient(135deg, #ff7043 0%, #d84315 100%) !important; color: white !important; }
    .info-card--primary { background: linear-gradient(135deg, #00acc1 0%, #007c91 100%) !important; color: white !important; }
    .info-card--info { background: linear-gradient(135deg, #81c784 0%, #4caf50 100%) !important; color: white !important; }
    
    .card-inner h5.card-title { color: rgba(255,255,255,0.8) !important; font-size: 0.85rem !important; text-transform: uppercase; }
    .card-inner h5 { color: #fff !important; font-weight: 700 !important; font-size: 1.8rem !important; }

    /* ESTILOS PARA LOS BOTONES DE REDES SOCIALES EN LA BARRA SUPERIOR */
    .social-header-container {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-right: 15px;
      padding-right: 15px;
      border-right: 1px solid #e0e0e0;
    }
    .social-btn {
      width: 36px;
      height: 36px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      background-color: #f1f3f4;
      color: #5f6368;
      font-size: 18px;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    .social-btn:hover {
      color: #ffffff;
      transform: translateY(-3px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }
    /* Colores corporativos al pasar el cursor (Hover) */
    .social-btn.facebook:hover { background-color: #1877f2; }
    .social-btn.instagram:hover { background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); }
    .social-btn.whatsapp:hover { background-color: #25d366; }
    .social-btn.tiktok:hover { background-color: #010101; }

    /* ============================================================ */
    /* MODIFICACIÓN PERFIL DEL ESTABLECIMIENTO (CARRUSEL) */
    /* ============================================================ */
    .gallery-wrapper {
      position: relative;
      width: 100%;
      height: 350px;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      background-color: #333;
    }

    .gallery-container {
      width: 100%;
      height: 100%;
      position: relative;
    }

    .gallery-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      position: absolute;
      top: 0;
      left: 0;
      opacity: 0;
      transition: opacity 0.8s ease-in-out;
    }

    .gallery-img.active {
      opacity: 1;
    }

    .nav-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(255, 255, 255, 0.4);
      backdrop-filter: blur(5px);
      color: #333;
      border: none;
      width: 45px;
      height: 45px;
      border-radius: 50%;
      cursor: pointer;
      z-index: 10;
      transition: all 0.3s;
      font-size: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    .nav-btn:hover { background: rgba(255, 255, 255, 0.8); transform: translateY(-50%) scale(1.1); }
    .btn-prev { left: 20px; }
    .btn-next { right: 20px; }

    .gallery-counter {
      position: absolute;
      top: 15px;
      right: 15px;
      background: rgba(0, 0, 0, 0.5);
      color: white;
      padding: 4px 12px;
      border-radius: 15px;
      font-size: 12px;
      z-index: 10;
      backdrop-filter: blur(5px);
    }

    .image-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(transparent, rgba(0,0,0,0.85));
      padding: 40px 20px 20px;
      color: white;
      z-index: 5;
      border-bottom-left-radius: 20px;
      border-bottom-right-radius: 20px;
    }
    /* ============================================================ */

    /* LISTADO DE HABITACIONES */
    .room-badge {
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: bold;
      text-transform: uppercase;
    }
    .badge-available { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
    .badge-occupied { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }

    /* MAPA GOOGLE INTEGRADO */
    .map-wrapper {
      width: 100%;
      height: 350px;
      border-radius: 15px;
      overflow: hidden;
      border: 1px solid #ddd;
    }

    .mdc-card { border-radius: 20px !important; box-shadow: 0 8px 24px rgba(0,0,0,0.06) !important; }
    .bg-resort-green { background: linear-gradient(135deg, #4caf50 0%, #2d5a27 100%) !important; color: white !important; }
  </style>
  <link rel="shortcut icon" href="../assets/images/favicon.png" />
</head>

<body>
    <div class="main-wrapper mdc-drawer-app-content">
      <header class="mdc-top-app-bar">
        <div class="mdc-top-app-bar__row">
          <div class="mdc-top-app-bar__section mdc-top-app-bar__section--align-start">
            <button class="material-icons mdc-top-app-bar__navigation-icon mdc-icon-button sidebar-toggler">menu</button>
            <span class="mdc-top-app-bar__title">Panel Principal de Balneario & Hospedaje</span>
            <div class="mdc-text-field mdc-text-field--outlined mdc-text-field--with-leading-icon search-text-field d-none d-md-flex">
              <i class="material-icons mdc-text-field__icon">search</i>
              <input class="mdc-text-field__input" id="text-field-hero-input">
              <div class="mdc-notched-outline">
                <div class="mdc-notched-outline__leading"></div>
                <div class="mdc-notched-outline__notch">
                  <label for="text-field-hero-input" class="mdc-floating-label">Buscar reserva, huésped...</label>
                </div>
                <div class="mdc-notched-outline__trailing"></div>
              </div>
            </div>
          </div>
          
          <div class="mdc-top-app-bar__section mdc-top-app-bar__section--align-end mdc-top-app-bar__section-right">

            <!-- CONTENEDOR DE REDES SOCIALES (Alineado y responsivo) -->
            <div class="social-header-container d-none d-sm-flex">
              <!-- Facebook -->
              <a href="https://www.facebook.com/TuPerfil" target="_blank" rel="noopener noreferrer" class="social-btn facebook" title="Facebook">
                <i class="mdi mdi-facebook"></i>
              </a>
              <!-- Instagram -->
              <a href="https://www.instagram.com/TuPerfil" target="_blank" rel="noopener noreferrer" class="social-btn instagram" title="Instagram">
                <i class="mdi mdi-instagram"></i>
              </a>
              <!-- WhatsApp -->
              <a href="https://wa.me/591XXXXXXXX" target="_blank" rel="noopener noreferrer" class="social-btn whatsapp" title="WhatsApp">
                <i class="mdi mdi-whatsapp"></i>
              </a>
              <!-- TikTok -->
              <a href="https://www.tiktok.com/@TuPerfil" target="_blank" rel="noopener noreferrer" class="social-btn tiktok" title="TikTok">
                <i class="mdi mdi-tiktok"></i>
              </a>
            </div>
            <!-- PILLA DE BIENVENIDA -->
          </div>
        </div>
      </header>

      <div class="page-wrapper mdc-toolbar-fixed-adjust">
        <main class="content-wrapper">
          <div class="mdc-layout-grid">
            <div class="mdc-layout-grid__inner">
              
              <!-- METRICAS RAPIDAS -->
              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-3-desktop mdc-layout-grid__cell--span-4-tablet">
                <div class="mdc-card info-card info-card--success">
                  <div class="card-inner">
                    <h5 class="card-title">Ocupación Total</h5>
                    <h5 class="font-weight-light pb-2 mb-1 border-bottom">85%</h5>
                    <p class="tx-12 text-muted" style="color: rgba(255,255,255,0.7) !important;">12 habitaciones libres</p>
                    <div class="card-icon-wrapper"><i class="material-icons">hotel</i></div>
                  </div>
                </div>
              </div>
              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-3-desktop mdc-layout-grid__cell--span-4-tablet">
                <div class="mdc-card info-card info-card--danger">
                  <div class="card-inner">
                    <h5 class="card-title">Ingresos Hoy</h5>
                    <h5 class="font-weight-light pb-2 mb-1 border-bottom">$4,250.00</h5>
                    <p class="tx-12 text-muted" style="color: rgba(255,255,255,0.7) !important;">+5% que ayer</p>
                    <div class="card-icon-wrapper"><i class="material-icons">payments</i></div>
                  </div>
                </div>
              </div>
              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-3-desktop mdc-layout-grid__cell--span-4-tablet">
                <div class="mdc-card info-card info-card--primary">
                  <div class="card-inner">
                    <h5 class="card-title">Visitas al Spa</h5>
                    <h5 class="font-weight-light pb-2 mb-1 border-bottom">42</h5>
                    <p class="tx-12 text-muted" style="color: rgba(255,255,255,0.7) !important;">Alta demanda hoy</p>
                    <div class="card-icon-wrapper"><i class="material-icons">spa</i></div>
                  </div>
                </div>
              </div>
              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-3-desktop mdc-layout-grid__cell--span-4-tablet">
                <div class="mdc-card info-card info-card--info">
                  <div class="card-inner">
                    <h5 class="card-title">Check-ins Pendientes</h5>
                    <h5 class="font-weight-light pb-2 mb-1 border-bottom">08</h5>
                    <p class="tx-12 text-muted" style="color: rgba(255,255,255,0.7) !important;">Llegadas programadas</p>
                    <div class="card-icon-wrapper"><i class="material-icons">event_available</i></div>
                  </div>
                </div>
              </div>

              <!-- SECCION: PERFIL DEL ESTABLECIMIENTO (CARRUSEL MODIFICADO) -->
              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-5-desktop mdc-layout-grid__cell--span-8-tablet">
                <div class="mdc-card">
                  <h4 class="card-title mb-4">Perfil del Establecimiento</h4>
                  
                  <div class="gallery-wrapper">
                    <div class="gallery-counter" id="gallery-counter">1 / 1</div>
                    
                    <!-- Botones Navegación -->
                    <button class="nav-btn btn-prev" onclick="moveSlide(-1)">&#10094;</button>
                    <button class="nav-btn btn-next" onclick="moveSlide(1)">&#10095;</button>

                    <div class="gallery-container" id="gallery-container">
                      <!-- Imágenes de muestra -->
                      <img src="view/img/imagen2.jpg" class="gallery-img active" alt="Foto 1">
                      <img src="view/img/imagen3.jpg" class="gallery-img" alt="Foto 2">
                      <img src="view/img/imagen4.jpg" class="gallery-img" alt="Foto 3">
                      <img src="view/img/imagen5.jpg" class="gallery-img" alt="Foto 4">
                      <img src="view/img/imagen6.jpg" class="gallery-img" alt="Foto 5">
                      <img src="view/img/imagen7.jpg" class="gallery-img" alt="Foto 6">
                      <img src="view/img/imagen8.jpg" class="gallery-img" alt="Foto 7">
                    </div>
                    
                    <div class="image-overlay">
                      <h5 class="mb-0 font-weight-bold">Quinta Balneario Hospedaje las "PARABAS"..</h5>
                      <small>Area Principal - Municipio de Cotoca..</small>
                    </div>
                  </div>
                </div>
              </div>

              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-7-desktop mdc-layout-grid__cell--span-4-tablet">
                <div class="mdc-card">
                  <h4 class="card-title mb-4">Estado de Habitaciones</h4>
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead class="bg-light">
                        <tr>
                          <th>Habitación</th>
                          <th>Tipo</th>
                          <th>Estado</th>
                          <th>Huésped</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr><td>101</td><td>Matrimonial</td><td><span class="room-badge badge-occupied">Ocupada</span></td><td>Juan Pérez</td></tr>
                        <tr><td>102</td><td>Doble Cama</td><td><span class="room-badge badge-available">Disponible</span></td><td>-</td></tr>
                        <tr><td>103</td><td>Familiar</td><td><span class="room-badge badge-occupied">Ocupada</span></td><td>Ana García</td></tr>
                        <tr><td>201</td><td>Habitacion Vista piscina</td><td><span class="room-badge badge-available">Disponible</span></td><td>-</td></tr>
                        <tr><td>202</td><td>Habitacion Pareja</td><td><span class="room-badge badge-occupied">Ocupada</span></td><td>Carlos Ruiz</td></tr>
                      </tbody>
                    </table> 
                  </div>
                </div>
              </div>

              <!-- SECCION: UBICACION REAL Y VISITAS -->
              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-8-tablet">
                <div class="mdc-card">
                   <div class="card-header-flex">
                  <h4 class="card-title mb-4">Ubicación del Balneario</h4>
                  <button id="btn-share-location" class="share-location-btn" title="Compartir la ubicación del Balneario">
                      <i class="mdi mdi-share-variant"></i> Compartir Ubicación
                    </button>
                    </div>
                  <div class="map-wrapper">
                    <iframe 
                      src="https://www.google.com/maps?q=Balneario+Las+Parabas+Cotoca&output=embed" 
                      width="100%" 
                      height="100%" 
                      style="border:0;" 
                      allowfullscreen="" 
                      loading="lazy">
                    </iframe>
                  </div>
                </div>
              </div>

              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop mdc-layout-grid__cell--span-4-tablet">
                <div class="mdc-card bg-resort-green text-white">
                  <div class="d-flex justify-content-between">
                    <h3 class="font-weight-normal">Tráfico de Clientes</h3>
                    <i class="material-icons options-icon text-white">more_vert</i>
                  </div>
                  <div class="mdc-layout-grid__inner align-items-center">
                    <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-4-desktop">
                      <div>
                        <h5 class="font-weight-normal mt-2">Total Mensual</h5>
                        <h2 class="font-weight-normal mt-3 mb-0">3,400</h2>
                      </div>
                    </div>
                    <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-8-desktop">
                      <canvas id="visits-chart" height="120"></canvas>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </main>
        <footer>
          <div class="mdc-layout-grid">
            <div class="mdc-layout-grid__inner">
              <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop">
                <span class="tx-14">Copyright © 2026 <a href="#" target="_blank">Resort Management System</a>. Todos los derechos reservados.</span>
              </div>
            </div>
          </div>
        </footer>
    </div>

  <script src="../assets/vendors/js/vendor.bundle.base.js"></script>
  <script src="../assets/vendors/chartjs/Chart.min.js"></script>
  <script src="../assets/vendors/jvectormap/jquery-jvectormap.min.js"></script>
  <script src="../assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
  <script src="../assets/js/material.js"></script>
  <script src="../assets/js/misc.js"></script>
  
  <script>
    /* SCRIPT PARA EL CARRUSEL DE IMÁGENES */
    let currentSlide = 0;
    const slides = document.querySelectorAll('.gallery-img');
    const counter = document.getElementById('gallery-counter');

    function updateCounter() {
      counter.innerText = `${currentSlide + 1} / ${slides.length}`;
    }

    function moveSlide(step) {
      slides[currentSlide].classList.remove('active');
      currentSlide += step;
      if (currentSlide >= slides.length) currentSlide = 0;
      if (currentSlide < 0) currentSlide = slides.length - 1;
      slides[currentSlide].classList.add('active');
      updateCounter();
    }

    updateCounter();

    /* GRÁFICA DE VISITAS */
    const ctx = document.getElementById('visits-chart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab', 'Dom'],
        datasets: [{
          label: 'Visitas',
          data: [400, 600, 800, 500, 900, 1500, 1800],
          borderColor: '#ffffff',
          backgroundColor: 'rgba(255,255,255,0.2)',
          fill: true,
          tension: 0.4
        }]
      },
      options: {
        plugins: { legend: { display: false } },
        scales: { 
          y: { display: false }, 
          x: { ticks: { color: '#fff' }, grid: { display: false } } 
        }
      }
      
    });
    /* LÓGICA DE COMPARTIR UBICACIÓN */
    document.getElementById('btn-share-location').addEventListener('click', async () => {
      const shareData = {
        title: 'Quinta Balneario Hospedaje las Parabas',
        text: '¡Mira la ubicación de Quinta Balneario Hospedaje las Parabas en Cotoca!',
        url: 'https://maps.google.com/?q=Quinta+Balneario+Las+Parabas+Cotoca'
      };
      if (navigator.share) {
        try {
          await navigator.share(shareData);
        } catch (err) {
          console.log('Error o cancelación al compartir:', err);
        }
      } else {
        try {
          await navigator.clipboard.writeText(shareData.url);
          const btn = document.getElementById('btn-share-location');
          const originalContent = btn.innerHTML;
          
          btn.innerHTML = '<i class="mdi mdi-check"></i> ¡Enlace Copiado!';
          btn.style.backgroundColor = '#1b5e20';
          
          setTimeout(() => {
            btn.innerHTML = originalContent;
            btn.style.backgroundColor = '';
          }, 2500);
        } catch (copyErr) {
          alert('Ubicación: ' + shareData.url);
        }
      }
      });
  </script>
</body>
</html>