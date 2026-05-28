<?php 
require_once 'model/reserva.php';
class reservaController
{
    private $model;
    public function __construct()
    {
        $this->model=new reserva();
    }    
    public function Index()
    {
        require_once 'view/header.php';
        require_once 'view/dashboard.php';
        require_once 'view/footer.php';
    }
    public function IndexPage()
    {
        require_once 'view/header.php';
        require_once 'view/vreserva.php';
        require_once 'view/footer.php';
    }
    //FLUTTER
    public function ListarJson()
    {
        header('Content-Type: application/json; charset=utf-8');
        $reserva = $this->model->f_ListarJson();
        if ($reserva) {
            echo json_encode([
                "success" => true,
                "reserva" => $reserva
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "No se encontraron reserva"
            ]);
        }
    }
    public function InsEditar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = new reserva();
            $res->id_reserva = $_POST['id_reserva'];
            $res->id_pago = $_POST['id_pago'];
            $res->id_habitacion = $_POST['id_habitacion'];
            $res->id_cliente = $_POST['id_cliente'];
            $res->fecha_llegada = $_POST['fecha_llegada'];
            $res->fecha_salida = $_POST['fecha_salida'];
            $res->fecha_reserva = $_POST['fecha_reserva'];
           
            if($this->model->Editar($res)) {
                $_SESSION['mensaje'] = "Reserva actualizada exitosamente";
                $_SESSION['tipo_mensaje'] = "success";
            } else {
                $_SESSION['mensaje'] = "Error al actualizar la reserva";
                $_SESSION['tipo_mensaje'] = "danger";
            }
        }
        header('Location: ?c=reserva&a=IndexPage');
        exit;
    }

    public function Eliminar()
    {
        if (isset($_GET['id_reserva'])) {
            try {
                $id_reserva = $_GET['id_reserva'];
                if($this->model->Eliminar($id_reserva)) {
                    $_SESSION['mensaje'] = "reserva eliminada exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    $_SESSION['mensaje'] = "Error al eliminar la reserva";
                    $_SESSION['tipo_mensaje'] = "danger";
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
        }
        header('Location: ?c=reserva&a=IndexPage');
        exit;
    }


    // Método nuevo para insertar reserva
    public function Insertar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validar campos requeridos
                $campos_requeridos = ['id_reserva', 'id_pago', 'id_habitacion', 'id_cliente', 'fecha_llegada', 
                                    'fecha_salida', 'fecha_reserva'];
                
                foreach ($campos_requeridos as $campo) {
                    if (empty($_POST[$campo])) {
                        throw new Exception("El campo {$campo} es requerido");
                    }
                }


                $res = new reserva();
                $res->id_reserva = $_POST['id_reserva'];
                $res->id_pago = $_POST['id_pago'];
                $res->id_habitacion = $_POST['id_habitacion'];
                $res->id_cliente = $_POST['id_cliente'];
                $res->fecha_llegada = $_POST['fecha_llegada'];
                $res->fecha_salida = $_POST['fecha_salida'];
                $res->fecha_reserva = $_POST['fecha_reserva'];
                
                    
                if($this->model->Insertar($res)) {
                    $_SESSION['mensaje'] = "reserva registrado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    throw new Exception("Error al insertar el reserva");
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
            header('Location: ?c=reserva&a=IndexPage');
            exit;
        }
    }
}