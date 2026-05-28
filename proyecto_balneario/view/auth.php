<?php
session_start();

// Configuración de intentos y tiempo de bloqueo (5 minutos = 150 segundos)
define('LIMITE_INTENTOS', 3);
define('TIEMPO_BLOQUEO', 150);

// 1. Verificar si el usuario ya se encuentra bloqueado
if (isset($_SESSION['bloqueo_tiempo'])) {
    $tiempo_restante = $_SESSION['bloqueo_tiempo'] - time();
    if ($tiempo_restante > 0) {
        // Redirigir de inmediato al login si sigue bloqueado
        header("Location: login.php?error=3");
        exit;
    } else {
        // El tiempo de bloqueo ya expiró, restablecemos los intentos
        unset($_SESSION['bloqueo_tiempo']);
        unset($_SESSION['login_intentos']);
    }
}

// RUTAS: Ajuste automático para encontrar conexion.php
if (file_exists('../model/conexion.php')) {
    require_once '../model/conexion.php';
} elseif (file_exists('conexion.php')) {
    require_once 'conexion.php';
} else {
    die("Error Crítico: No se encuentra 'model/conexion.php'. Verifica la estructura de carpetas.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = $_POST['password'];

    if(empty($usuario) || empty($password)) {
        header("Location: login.php?error=2"); 
        exit;
    }

    try {
        $pdo = Database::Conectar();
        
        // Consulta Segura
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1");
        $stmt->execute([':usuario' => $usuario]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user->password)) {
            session_regenerate_id(true); 

            // Inicio de sesión exitoso: Restablecemos intentos y bloqueos
            unset($_SESSION['login_intentos']);
            unset($_SESSION['bloqueo_tiempo']);

            $_SESSION['usuario_id'] = $user->id;
            $_SESSION['usuario'] = $user->usuario;
            $_SESSION['usuario_rol'] = $user->rol;
            header("Location: ../index.php"); 
            exit;

        } else {
            // Incrementar contador de intentos fallidos
            if (!isset($_SESSION['login_intentos'])) {
                $_SESSION['login_intentos'] = 0;
            }
            $_SESSION['login_intentos']++;

            // Verificar si se alcanzó el límite para bloquear
            if ($_SESSION['login_intentos'] >= LIMITE_INTENTOS) {
                $_SESSION['bloqueo_tiempo'] = time() + TIEMPO_BLOQUEO;
                header("Location: login.php?error=3");
            } else {
                header("Location: login.php?error=1");
            }
            exit;
        }

    } catch (Exception $e) {
        die("Error en el sistema: " . $e->getMessage());
    }
} else {
    header("Location: login.php");
    exit;
}
?>