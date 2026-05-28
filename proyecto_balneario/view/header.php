<?php
// Esto inicia la sesión una sola vez de forma segura
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si no está logueado, redirige al login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Resort Management - Panel de Control</title>
  
  <!-- Material Design Icons -->
  <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
  <!-- Vendor CSS -->
  <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
  <!-- Main CSS -->
  <link rel="stylesheet" href="assets/css/demo/style.css">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Table CSS -->
  <link rel="stylesheet" href="https://unpkg.com/bootstrap-table@1.21.4/dist/bootstrap-table.min.css">
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="view/style.css">
  <link rel="stylesheet" href="view/empleado-styles.css">
  <link rel="stylesheet" href="view/producto-styles.css">
  
  <style>
    /* PERSONALIDAD DE BALNEARIO */
    :root {
      --resort-primary: #2d5a27; 
      --resort-secondary: #4caf50; 
      --resort-accent: #FFD700; /* CAMBIADO A DORADO PERMANENTE */
      --resort-bg: #f4f7f6;
      --resort-dark: #1b3a18;
    }

    /* AJUSTE DE ANCHO Y VISIBILIDAD */
    .mdc-drawer {
      background: linear-gradient(180deg, var(--resort-primary) 0%, var(--resort-dark) 100%) !important;
      color: white !important;
      width: 280px !important; 
      transition: width 0.3s ease;
    }

    .mdc-drawer__content {
      width: 280px !important; 
    }

    .user-info {
      text-align: center;
      padding: 20px 0;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .user-info .name {
      color: #fff !important;
      font-weight: 600;
      font-size: 1.1rem;
    }

    .user-info .email {
      color: var(--resort-accent) !important; /* El email también será dorado */
      font-size: 0.8rem;
    }

    .mdc-drawer-link {
      color: rgba(255,255,255,0.8) !important;
      transition: all 0.3s ease;
      border-radius: 8px;
      margin: 4px 10px !important;
      display: flex !important; 
      align-items: center !important;
      justify-content: space-between !important; 
      white-space: nowrap !important; 
      overflow: visible !important; 
      padding: 12px 15px !important;
      font-size: 14px !important;
      cursor: pointer;
      text-decoration: none !important;
    }

    .mdc-drawer-link:hover, .mdc-drawer-link.active {
      background: rgba(255,255,255,0.2) !important;
      color: #fff !important;
      padding-left: 20px !important;
    }

    /* REGLA PARA ICONOS DORADOS PERMANENTES */
    .mdc-drawer-item-icon {
      color: var(--resort-accent) !important; /* Fuerza el color dorado */
      margin-right: 15px !important;
      min-width: 24px !important;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .dropdown-container {
      display: none; 
      background: rgba(0, 0, 0, 0.2); 
      border-radius: 0 0 12px 12px;
      margin-bottom: 8px;
    }

    .dropdown-container.show {
      display: block; 
    }

    .submenu-link {
      padding-left: 45px !important; 
      font-size: 13px !important;
      opacity: 0.85;
    }

    .submenu-link:hover {
      opacity: 1;
      background: rgba(255,255,255,0.1) !important;
    }

    .arrow-icon {
      transition: transform 0.3s ease;
      font-size: 20px !important;
      margin-left: 10px;
      color: rgba(255,255,255,0.6) !important;
    }

    .rotate-arrow {
      transform: rotate(180deg);
    }

    .profile-actions {
      background: rgba(0,0,0,0.2);
      border-radius: 15px;
      margin: 15px 10px;
      padding: 12px;
    }

    .profile-actions a {
      color: white !important;
      font-size: 0.85rem;
      text-decoration: none;
      display: block;
      margin-bottom: 8px;
    }

    .premium-card {
      background: linear-gradient(135deg, #ffffff 0%, #e8f5e9 100%) !important;
      color: var(--resort-dark) !important;
      border: none !important;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
      margin: 15px !important;
      width: calc(100% - 30px) !important;
    }
    

    .premium-card .mdc-button--white {
      background-color: var(--resort-primary) !important;
      color: white !important;
      border-radius: 20px !important;
      width: 100%;
    }
    /* SOLUCIÓN FINAL: ELIMINA EL FONDO CELESTE DE LA PLANTILLA */
    .body-wrapper, 
    .main-wrapper, 
    .page-wrapper, 
    .mdc-drawer-app-content {
        background-color: #f4f7f6 !important; 
        background: #f4f7f6 !important;
    }
    /* Ajuste para el logo del Balneario en el Sidebar */
    .user-info .figure {
        display: block;
        margin-bottom: 15px;
    }

    .user-info .figure img.user {
        width: 100px !important;    /* Tamaño controlado */
        height: 100px !important;   /* Mismo alto que ancho para que sea un círculo perfecto */
        object-fit: cover;          /* Recorta la imagen para que llene el círculo sin estirarse */
        border-radius: 50%;         /* Forma circular */
        border: 4px solid rgba(255, 255, 255, 0.2); /* Borde elegante */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);  /* Sombra para profundidad */
    }
    /* Estilo Moderno para el Sidebar (Fondo Oscuro) */
    .user-pill {
        background: rgba(255, 255, 255, 0.1); /* Transparencia sobre el verde */
        padding: 10px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 15px;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .user-pill span {
        color: rgba(255, 255, 255, 0.7) !important;
        font-size: 0.7rem !important;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .user-pill strong {
        color: #ffffff !important;
        font-size: 0.9rem !important;
        display: block;
    }
    .user-pill img { 
        width: 40px; 
        height: 40px; 
        border-radius: 50%; 
        border: 2px solid var(--resort-accent);
        object-fit: cover;
    }
  </style>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="view/header.js"></script>
  <link rel="shortcut icon" href="assets/images/favicon.png" />
</head>
<body>
  <script src="assets/js/preloader.js"></script>
  
  <div class="body-wrapper">
    <aside class="mdc-drawer mdc-drawer--dismissible mdc-drawer--open">
      <div class="mdc-drawer__content">
        <div class="user-info">
          <div class="figure">
            <img src="view/img/logo_balneario1.jpg" alt="Logo" class="user">
          </div>
          <p class="name">Balneario las Parabas</p>
            <!-- Reemplaza el bloque actual en tu sidebar por este -->
            <div class="user-pill">
                <div style="line-height: 1.2;">
                    <span>Bienvenido</span>
                    <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>
                </div>
                <img src="../assets/images/faces/face1.jpg" alt="user">
            </div>
        </div>
        
        <div class="mdc-list-group">
          <nav class="mdc-list mdc-drawer-menu">
            
            <div class="mdc-list-item mdc-drawer-item">
              <a class="mdc-drawer-link" href="index.php">
                <div class="d-flex align-items-center">
                  <i class="material-icons mdc-drawer-item-icon" aria-hidden="true">dashboard</i>
                  <span>Panel Principal</span>
                </div>
              </a>
            </div>

            <div class="mdc-list-item mdc-drawer-item">
              <a class="mdc-drawer-link" href="?c=presentacion&a=IndexPage">
                <div class="d-flex align-items-center">
                  <i class="material-icons mdc-drawer-item-icon" aria-hidden="true">event_available</i>
                  <span>Presentacion cliente</span>
                </div>
              </a>
            </div>

            <div class="mdc-list-item mdc-drawer-item">
              <a class="mdc-drawer-link" href="?c=reservacion&a=IndexPage">
                <div class="d-flex align-items-center">
                  <i class="material-icons mdc-drawer-item-icon" aria-hidden="true">event_available</i>
                  <span>Reservaciones</span>
                </div>
              </a>
            </div>

            <div class="mdc-list-item mdc-drawer-item">
              <a class="mdc-drawer-link dropdown-btn" href="javascript:void(0);" onclick="toggleDropdown('serviciosMenu', this)">
                <div class="d-flex align-items-center">
                  <i class="material-icons mdc-drawer-item-icon" aria-hidden="true">pool</i>
                  <span>Lista Servicio Balneario</span>
                </div>
                <i class="material-icons arrow-icon">expand_more</i>
              </a>
              <div id="serviciosMenu" class="dropdown-container">
                <a class="mdc-drawer-link submenu-link" href="?c=proveedor">
                  <div class="d-flex align-items-center">
                    <i class="material-icons mdc-drawer-item-icon">local_shipping</i>
                    <span>Proveedores</span>
                  </div>
                </a>
                <a class="mdc-drawer-link submenu-link" href="?c=producto">
                  <div class="d-flex align-items-center">
                    <i class="material-icons mdc-drawer-item-icon">shopping_basket</i>
                    <span>Servicios / Productos</span>
                  </div>
                </a>
              </div>
            </div>

            <div class="mdc-list-item mdc-drawer-item">
              <a class="mdc-drawer-link dropdown-btn" href="javascript:void(0);" onclick="toggleDropdown('registroMenu', this)">
                <div class="d-flex align-items-center">
                  <i class="material-icons mdc-drawer-item-icon" aria-hidden="true">assignment</i>
                  <span>Registro del Balneario</span>
                </div>
                <i class="material-icons arrow-icon">expand_more</i>
              </a>
              <div id="registroMenu" class="dropdown-container">
                <a class="mdc-drawer-link submenu-link" href="?c=usuario">
                  <div class="d-flex align-items-center">
                    <i class="material-icons mdc-drawer-item-icon">person</i>
                    <span>Usuarios</span>
                  </div>
                </a>
                <a class="mdc-drawer-link submenu-link" href="?c=empleado">
                  <div class="d-flex align-items-center">
                    <i class="material-icons mdc-drawer-item-icon">people</i>
                    <span>Staff / Empleados</span>
                  </div>
                </a>
                <a class="mdc-drawer-link submenu-link" href="?c=cliente">
                  <div class="d-flex align-items-center">
                    <i class="material-icons mdc-drawer-item-icon">group</i>
                    <span>Clientes</span>
                  </div>
                </a>
                <a class="mdc-drawer-link submenu-link" href="?c=habitacion">
                  <div class="d-flex align-items-center">
                    <i class="material-icons mdc-drawer-item-icon">home</i>
                    <span>Habitaciones</span>
                  </div>
                </a>
              </div>
            </div>

          </nav>
        </div>
        
        <div class="profile-actions">
          <a href="javascript:void(0);" onclick="showSettings()">⚙️ Configuración</a>
          <span class="divider"></span>
          <a href="javascript:void(0);" onclick="logout()">🚪 Cerrar Sesión</a>
        </div>
        
        <div class="mdc-card premium-card">
          <div class="d-flex align-items-center">
            <div class="mdc-card icon-card box-shadow-0">
              <i class="mdi mdi-pool"></i>
            </div>
            <div>
              <p class="mt-0 mb-1 ml-2 font-weight-bold tx-20">Balneario Las Parabas</p>
              <p class="mt-0 mb-0 ml-2 tx-10">Sistema de Gestión v2.0</p>
            </div>
          </div>
          <p class="tx-9 mt-3 mb-1">Optimiza la experiencia de tus huéspedes.</p>
          <a href="/view/logout.php">
           <span class="mdc-button mdc-button--raised mdc-button--white">
             Cerrar Sesión
            </span>
          </a>
        </div>
      </div>
    </aside>
    <div class="main-wrapper mdc-drawer-app-content">
      <div class="page-wrapper mdc-toolbar-fixed-adjust">
        <main class="content-wrapper">

  <!-- SCRIPT DE CONTROL -->
  <script>
    function toggleDropdown(menuId, btn) {
      var menu = document.getElementById(menuId);
      var arrow = btn.querySelector('.arrow-icon');
      if (menu.classList.contains('show')) {
        menu.classList.remove('show');
        arrow.classList.remove('rotate-arrow');
      } else {
        menu.classList.add('show');
        arrow.classList.add('rotate-arrow');
      }
    }

    window.onload = function() {
      const currentUrl = window.location.search; 
      const links = document.querySelectorAll('.mdc-drawer-link');
      links.forEach(link => {
        const href = link.getAttribute('href');
        if (href && currentUrl.includes(href)) {
          link.classList.add('active');
          const parentContainer = link.closest('.dropdown-container');
          if (parentContainer) {
            parentContainer.classList.add('show');
            const btn = parentContainer.previousElementSibling;
            const arrow = btn.querySelector('.arrow-icon');
            if(arrow) arrow.classList.add('rotate-arrow');
          }
        }
      });
    };
  </script>