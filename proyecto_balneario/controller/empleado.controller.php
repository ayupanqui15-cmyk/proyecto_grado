<?php 
require_once 'model/empleado.php';

class empleadoController {
    private $model;

    public function __construct() {
        $this->model = new empleado();
    }    

    public function IndexPage() {
        require_once 'view/header.php';
        require_once 'view/vempleado.php';
        require_once 'view/footer.php';
    }

    public function Insertar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if (empty($_POST['ci']) || empty($_POST['nombre'])) {
                    throw new Exception("CI y Nombre son obligatorios");
                }

                if ($this->model->ExisteCI($_POST['ci'])) {
                    throw new Exception("Este CI ya está registrado");
                }

                $em = new empleado();
                $em->ci = (int)$_POST['ci'];
                $em->nombre = trim($_POST['nombre']);
                $em->appaterno = trim($_POST['appaterno']);
                $em->apmaterno = trim($_POST['apmaterno']);
                $em->fecha_nac = $_POST['fecha_nac'];
                $em->genero = $_POST['genero'];
                $em->estado_civil = trim($_POST['estado_civil']);
                $em->nacionalidad = trim($_POST['nacionalidad']);
                $em->cargo = $_POST['cargo'];
                $em->telefono = trim($_POST['telefono']);
                $em->direccion = trim($_POST['direccion']);
                $em->correo = trim($_POST['correo']);
                $em->observaciones = trim($_POST['observaciones']);

                // Manejo seguro de imagen
                if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                    $nombre_img = time() . "_" . basename($_FILES['imagen']['name']);
                    $ruta = "view/img/" . $nombre_img;
                    move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
                    $em->imagen = $ruta;
                } else {
                    $em->imagen = "view/img/default.jpg";
                }

                if ($this->model->Insertar($em)) {
                    $_SESSION['mensaje'] = "Empleado registrado con éxito";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    throw new Exception("Error al guardar en la base de datos");
                }

            } catch (Exception $e) {
                $_SESSION['mensaje'] = $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
            header('Location: ?c=empleado&a=IndexPage');
            exit;
        }
    }

    public function InsEditar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $em = new empleado();
            $em->id_empleado = (int)$_POST['id_empleado'];
            $em->ci = (int)$_POST['ci'];
            $em->nombre = $_POST['nombre'];
            $em->appaterno = $_POST['appaterno'];
            $em->apmaterno = $_POST['apmaterno'];
            $em->fecha_nac = $_POST['fecha_nac'];
            $em->genero = $_POST['genero'];
            $em->estado_civil = $_POST['estado_civil'];
            $em->nacionalidad = $_POST['nacionalidad'];
            $em->cargo = $_POST['cargo'];
            $em->telefono = $_POST['telefono'];
            $em->direccion = $_POST['direccion'];
            $em->correo = $_POST['correo'];
            $em->observaciones = $_POST['observaciones'];

            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $ruta = "view/img/" . time() . "_" . $_FILES['imagen']['name'];
                move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
                $em->imagen = $ruta;
            } else {
                $em->imagen = $_POST['imagen_actual'];
            }

            $this->model->Editar($em);
            header('Location: ?c=empleado&a=IndexPage');
        }
    }

    public function Eliminar() {
        if (isset($_GET['id_empleado'])) {
            $this->model->Eliminar($_GET['id_empleado']);
        }
        header('Location: ?c=empleado&a=IndexPage');
    }
}