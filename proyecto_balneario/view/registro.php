<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit;
}

// 1. Conexión a la Base de Datos
if (file_exists('../model/conexion.php')) {
    require_once '../model/conexion.php';
} else {
    die("Error: No se encuentra 'model/conexion.php'.");
}

$mensaje = "";

// 2. Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);
    $usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = $_POST['password'];
    
    // Validar campos vacíos
    if (empty($nombre) || empty($usuario) || empty($password)) {
        $mensaje = "Por favor completa todos los campos.";
    } else {
        try {
            $pdo = Database::Conectar();

            // 3. Verificar si el usuario ya existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE usuario = :usuario");
            $stmt->execute([':usuario' => $usuario]);
            
            if ($stmt->rowCount() > 0) {
                $mensaje = "El nombre de usuario ya existe. Intenta con otro.";
            } else {
                // 4. ENCRIPTAR CONTRASEÑA (Clave para que funcione el login)
                $pass_hash = password_hash($password, PASSWORD_DEFAULT);
                $rol_default = 'usuario'; // O 'admin' si prefieres

                // 5. Insertar en la BD
                $sql = "INSERT INTO usuarios (nombre_completo, usuario, password, rol) VALUES (:nom, :user, :pass, :rol)";
                $insert = $pdo->prepare($sql);
                
                if ($insert->execute([
                    ':nom' => $nombre,
                    ':user' => $usuario,
                    ':pass' => $pass_hash,
                    ':rol' => $rol_default
                ])) {
                    // Éxito: Redirigir al login
                    header("Location: login.php?registrado=1");
                    exit;
                } else {
                    $mensaje = "Error al registrar.";
                }
            }
        } catch (Exception $e) {
            $mensaje = "Error del sistema: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - SENASAG</title>
    <!-- Incluir Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Estilos Base con Imagen de Fondo (Copiado de login.php) */
        body { 
            /* RUTA DEL FONDO: Asumimos que la imagen está en img/senasag.jpg */
            background-image: url('img/ministeriosanta.jpg');
            
            background-size: contain; 
            background-color: #1a1a1a; 
            background-position: center center; 
            background-repeat: no-repeat; 
            background-attachment: fixed; 
            
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh;
        }
        
        /* Fondo Oscuro Semi-Transparente para el contraste */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.05); /* 5% de opacidad */
            z-index: -1; 
        }
        
        /* Tarjeta de Registro (Modernizado, similar a Login) */
        .login-card { 
            width: 100%; 
            max-width: 450px; /* Un poco más ancha ya que tiene más campos */
            padding: 30px; 
            border-radius: 15px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.4); 
            background: rgba(255, 255, 255, 0.98); 
            transition: transform 0.3s ease;
            z-index: 1; 
        }
        .login-card:hover {
            transform: translateY(-2px);
        }
        
        /* Estilos específicos para los botones del registro */
        .btn-success {
            /* Usamos el color primario de Bootstrap (azul) en lugar del verde de 'success' para el botón principal */
            background-color: #0d6efd; 
            border-color: #0d6efd;
        }
        .btn-outline-primary {
             /* Usamos el color verde de 'success' para el botón secundario (Volver) */
            color: #198754; 
            border-color: #198754;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="text-center mb-4">Registro de Sistema</h3>
    
    <?php if(!empty($mensaje)): ?>
        <div class="alert alert-danger text-center"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label">Nombre Completo</label>
            <input type="text" class="form-control" name="nombre" required placeholder="Nombre Completo">
        </div>
        <div class="mb-3">
            <label class="form-label">Usuario</label>
            <input type="text" class="form-control" name="usuario" required placeholder="Usuario">
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" class="form-control" name="password" required placeholder="Crear Contraseña">
        </div>
        <div class="d-grid gap-2 mt-4">
            <button type="submit" class="btn btn-primary btn-lg">Guardar Registro</button>
            <a href="login.php" class="btn btn-outline-success">Volver al Acceso del Sistema</a>
        </div>
    </form>
</div>

<!-- Incluir Bootstrap 5 JS (por si acaso) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 

</body>
</html>