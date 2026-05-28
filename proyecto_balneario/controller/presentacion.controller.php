<?php
require_once 'model/presentacion.model.php';

class presentacioncontroller {
    
    // Página principal de reservaciones
    public function IndexPage() {
        $model = new presentacionmodel();
        $reservas = $model->listarReservaciones();
        require_once 'view/presentacion.php';
    }

    // Acción para guardar la reserva
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = new presentacionmodel();
            $datos = [
                ':nombre'    => $_POST['nombre'],
                ':email'     => $_POST['email'],
                ':telefono'   => $_POST['telefono'],
                ':habitacion' => $_POST['habitacion'],
                ':entrada'    => $_POST['fecha_entrada'],
                ':salida'     => $_POST['fecha_salida'],
            ];

            if ($model->crearReservacion($datos)) {
                header("Location: index.php?c=reservacion&a=IndexPage&msg=success");
            } else {
                header("Location: index.php?c=reservacion&a=IndexPage&msg=error");
            }
        }
    }
}
?>