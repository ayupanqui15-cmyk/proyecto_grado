<?php 
require_once 'model/usuario.php';

class usuariocontroller
{
    private $model;
    public function __construct() {
        // Inicializar inicio de sesión de forma segura si no se ha iniciado aún
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->model = new usuario();
    }    

    public function IndexPage() {
        require_once 'view/header.php';
        require_once 'view/vusuario.php';
        require_once 'view/footer.php';
    }

    public function Insertar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $usr = new usuario();
                
                // Sanitización y verificación segura de id_empleado
                $usr->id_empleado = isset($_POST['id_empleado']) && !empty($_POST['id_empleado']) ? (int)$_POST['id_empleado'] : null;
                $usr->login = trim($_POST['login']);
                $usr->password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $usr->id_rol = (int)$_POST['id_rol'];

                if($this->model->Insertar($usr)) {
                    $_SESSION['mensaje'] = "Usuario registrado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    throw new Exception("Error interno al intentar registrar el usuario.");
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
            header('Location: ?c=usuario&a=IndexPage');
            exit;
        }
    }

    public function InsEditar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $usr = new usuario();
                $usr->id_usuario = (int)$_POST['id_usuario']; 
                $usr->id_empleado = isset($_POST['id_empleado']) && !empty($_POST['id_empleado']) ? (int)$_POST['id_empleado'] : null;
                $usr->login = trim($_POST['login']);
                
                // Encriptar sólo si el usuario ingresó un nuevo password
                if (!empty($_POST['password'])) {
                    $usr->password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                } else {
                    $usr->password = $_POST['password_actual']; 
                }
                
                $usr->id_rol = (int)$_POST['id_rol'];

                if($this->model->Editar($usr)) {
                    $_SESSION['mensaje'] = "Usuario actualizado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    throw new Exception("Error al actualizar el usuario en la base de datos.");
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
        }
        header('Location: ?c=usuario&a=IndexPage');
        exit;
    }

    public function Eliminar() {
        if (isset($_GET['id_usuario'])) {
            if($this->model->Eliminar((int)$_GET['id_usuario'])) {
                $_SESSION['mensaje'] = "Usuario eliminado correctamente";
                $_SESSION['tipo_mensaje'] = "success";
            }
        }
        header('Location: ?c=usuario&a=IndexPage');
        exit;
    }
}