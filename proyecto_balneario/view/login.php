<?php
session_start();

// Si el usuario YA tiene sesión, lo devolvemos al index (la raíz)
if (isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php'); 
    exit;
}

// Validar estado de bloqueo temporal
$bloqueado = false;
$segundos_restantes = 0;

if (isset($_SESSION['bloqueo_tiempo'])) {
    $segundos_restantes = $_SESSION['bloqueo_tiempo'] - time();
    if ($segundos_restantes > 0) {
        $bloqueado = true;
    } else {
        // Si el tiempo ya pasó, liberamos las variables
        unset($_SESSION['bloqueo_tiempo']);
        unset($_SESSION['login_intentos']);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Balneario las Parabas</title>
    <!-- Incluir Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Incluir Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
    body { 
        background-image: url('img/imagen7.jpg'); 
        background-size: cover; 
        background-position: center; 
        background-repeat: no-repeat; 
        background-attachment: fixed; 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        height: 100vh;
        margin: 0;
    }
    
    .login-card { 
        width: 100%; 
        max-width: 400px; 
        padding: 40px; 
        border-radius: 20px; 
        background: rgba(255, 255, 255, 0.85); 
        backdrop-filter: blur(10px); 
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        position: relative;
    }

    .login-title {
        font-weight: 800;
        background: linear-gradient(45deg, #0d6efd, #0099ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 25px;
        text-align: center;
    }

    .logo-container {
        display: flex;
        justify-content: center; 
        align-items: center;     
        margin-bottom: 20px;
    }

    .logo-container img {
        width: 130px;            
        height: 130px;           
        object-fit: cover;      
        border-radius: 50%;      
        border: 4px solid #fff;  
        box-shadow: 0 10px 20px rgba(0,0,0,0.25); 
        transition: transform 0.3s ease;
    }

    .logo-container img:hover {
        transform: scale(1.05);  
    }

    /* Alerta de error estilizada y moderna */
    .custom-alert {
        background: rgba(255, 235, 235, 0.9);
        border: 1px solid rgba(220, 53, 69, 0.2);
        color: #b02a37;
        border-radius: 12px;
        backdrop-filter: blur(5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Estilo moderno del bloqueo encima de los inputs (Overlay) */
    .lockout-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        z-index: 10;
        border-radius: 15px;
        border: 2px dashed #dc3545;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.15);
        animation: fadeInLock 0.4s ease-in-out;
    }

    @keyframes fadeInLock {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    .lockout-icon-box {
        background: rgba(220, 53, 69, 0.1);
        padding: 15px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #dc3545;
    }

    .input-group-text {
        background-color: #fff;
        border: 1px solid #ced4da;
        color: #0d6efd;
    }

    .form-control {
        border-left: 0;
        border: 1px solid #ced4da;
    }

    #togglePassword {
        background-color: #fff;
        border-left: none;
        color: #6c757d;
    }
    .btn-primary {
        border-radius: 12px; 
        padding: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    .form-check-label {
        cursor: pointer;
        user-select: none;
    }
    
    #rememberMeContainer {
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.3s ease;
        height: 0; 
        margin-bottom: 0 !important;
    }
    </style>
</head>
<body>
<div class="login-card">
    <div class="logo-container">
        <img src="img/logo_balneario1.jpg" alt="Logo"> 
    </div>
    <h2 class="login-title">Iniciar Sesión</h2>
    
    <!-- Alertas estándares (Intentos fallidos / Campos vacíos sin el botón "X" de cierre manual) -->
    <?php if(isset($_GET['error']) && $_GET['error'] != 3 && !$bloqueado): ?>
        <div id="alert-error" class="custom-alert alert fade show text-center mb-3" role="alert">
            <small>
                <?php 
                if ($_GET['error'] == 1) {
                    echo "Usuario o contraseña incorrectos.";
                    if (isset($_SESSION['login_intentos'])) {
                        $restantes = 4 - $_SESSION['login_intentos'];
                        if ($restantes > 0) {
                            echo "<br><strong>Intentos restantes: " . $restantes . "</strong>";
                        }
                    }
                } else if ($_GET['error'] == 2) {
                    echo "Por favor, llene todos los campos.";
                }
                ?>
            </small>
        </div>
    <?php endif; ?>

    <?php if(isset($_GET['registrado'])): ?>
        <div class="alert alert-success alert-dismissible fade show text-center mb-3" role="alert">
            <small>¡Usuario registrado con éxito! Ya puede ingresar.</small>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form action="auth.php" method="POST">
        
        <!-- Bloque relativo que contiene los campos y el bloqueo de seguridad superpuesto -->
        <div class="position-relative">
            
            <?php if ($bloqueado): ?>
                <!-- CAPA SUPERPUESTA (OVERLAY) MODERNA SOBRE LOS CAMPOS -->
                <div class="lockout-overlay text-center">
                    <div class="lockout-icon-box mb-3">
                        <i class="bi bi-shield-slash-fill fs-2"></i>
                    </div>
                    <span class="fw-bold text-dark d-block mb-1 fs-6">ACCESO BLOQUEADO...</span>
                    <p class="text-muted small px-3 mb-3">Has excedido el número de intentos permitidos.</p>
                    <div class="bg-danger text-white px-3 py-2 rounded-pill fw-bold" style="font-size: 0.9rem;">
                        INTENTE DE NUEVO EN: <span id="timer-countdown"></span>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Nombre Usuario -->
            <div class="mb-3">
                <label class="form-label visually-hidden">Usuario</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" name="usuario" required placeholder="Nombre de Usuario" autocomplete="off" <?php echo $bloqueado ? 'disabled' : ''; ?>>
                </div>
            </div>
            
            <!-- Contraseña -->
            <div class="mb-3">
                <label class="form-label visually-hidden">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" name="password" id="passwordField" required placeholder="Ingresa la Contraseña" autocomplete="off" <?php echo $bloqueado ? 'disabled' : ''; ?>>
                    <span class="input-group-text" style="cursor: pointer;" id="togglePassword">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Cuadro de Recordatorio -->
        <div id="rememberMeContainer" class="mb-3 d-flex justify-content-between align-items-center">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="recordarme" id="rememberMe" <?php echo $bloqueado ? 'disabled' : ''; ?>>
                <label class="form-check-label text-muted" for="rememberMe" style="font-size: 0.9rem;">
                    Recordarme?
                </label>
            </div>
        </div>
        
        <!-- Botón Ingresar -->
        <div class="d-grid gap-2 mt-4">
            <button type="submit" class="btn btn-primary btn-lg" <?php echo $bloqueado ? 'disabled' : ''; ?>>Ingresar</button>
        </div>
    </form>
</div>

<!-- Modal para Cierre de Sesión -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="successModalLabel">¡Éxito!</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <i class="bi bi-check-circle-fill text-success fs-1"></i>
        <p class="mt-3">Sesión cerrada correctamente.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Aceptar</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 

<script>
    <?php if (isset($_SESSION['show_logout_modal']) && $_SESSION['show_logout_modal']): ?>
        var myModal = new bootstrap.Modal(document.getElementById('successModal'));
        myModal.show();
    <?php endif; ?>
</script>

<?php unset($_SESSION['show_logout_modal']); ?>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordField = document.getElementById('passwordField');
    const toggleIcon = document.getElementById('toggleIcon');
    const rememberMeContainer = document.getElementById('rememberMeContainer');

    passwordField.addEventListener('focus', function() {
        rememberMeContainer.style.visibility = 'visible';
        rememberMeContainer.style.opacity = '1';
        rememberMeContainer.style.height = 'auto';
        rememberMeContainer.style.marginBottom = '1rem';
    });

    togglePassword.addEventListener('click', function () {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        toggleIcon.classList.toggle('bi-eye');
        toggleIcon.classList.toggle('bi-eye-slash');
    });

    // Desaparecer la alerta de error e intentos después de 5 segundos de forma suave
    const alertError = document.getElementById('alert-error');
    if (alertError) {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alertError);
            bsAlert.close();
        }, 3000); 
    }

    // Temporizador para el Bloqueo de 5 minutos
    <?php if ($bloqueado): ?>
    (function() {
        let segundosRestantes = <?php echo $segundos_restantes; ?>;
        const timerCountdown = document.getElementById('timer-countdown');

        const cuentaAtras = setInterval(() => {
            segundosRestantes--;
            if (segundosRestantes <= 0) {
                clearInterval(cuentaAtras);
                if (timerCountdown) {
                    timerCountdown.innerHTML = "00:00";
                }
                window.location.href = "login.php"; 
            } else {
                const minutos = Math.floor(segundosRestantes / 60);
                const segundos = segundosRestantes % 60;
                if (timerCountdown) {
                    timerCountdown.innerHTML = `${minutos}:${segundos < 10 ? '0' : ''}${segundos}`;
                }
            }
        }, 1000);
    })();
    <?php endif; ?>
</script>
</body>
</html>