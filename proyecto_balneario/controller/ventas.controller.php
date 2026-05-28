<?php 
require_once 'model/ventas.php';
class ventascontroller {
    private $model;
    public function __construct() { $this->model = new ventas(); }
    
    public function IndexPage() {
        require_once 'view/header.php';
        require_once 'view/vventas.php';
        require_once 'view/footer.php';
    }

    public function InsEditar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar'])) {
            try {
                if (empty($_POST['id_venta'])) throw new Exception("ID de venta no proporcionado");

                $v = new ventas();
                $v->id_venta = (int)$_POST['id_venta'];
                $v->fecha_venta = $_POST['fecha_venta']; // Es string/date, no (int)
                $v->forma_pago = $_POST['forma_pago'];   // Es string/varchar, no (int)

                if($this->model->Editar($v)) {
                    $_SESSION['mensaje'] = "Venta actualizada exitosamente";
                } else {
                    throw new Exception("Error al actualizar la venta");
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
            }
        }
        header('Location: ?c=ventas&a=IndexPage');
        exit;
    }

    public function Eliminar() {
        if (isset($_GET['id_venta'])) {
            $id = (int)$_GET['id_venta'];
            if($this->model->Eliminar($id)) {
                $_SESSION['mensaje'] = "Venta eliminada correctamente";
            } else {
                $_SESSION['mensaje'] = "Error al eliminar";
            }
        }
        header('Location: ?c=ventas&a=IndexPage');
        exit;
    }

    public function Imprimir() {
        if (isset($_GET['id'])) {
            $id_venta = intval($_GET['id']);
            try {
                // Usamos el nombre de DB de tu script SQL: proyecto_grado
                $conex = new PDO("mysql:host=localhost;dbname=proyecto_grado", "root", "");
                $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $sql = "SELECT v.id_venta, v.fecha_venta, v.monto_total, v.forma_pago,
                               CONCAT(c.nombre, ' ', c.appaterno, ' ', c.apmaterno) AS nombre_cliente,
                               c.ci, usr.login AS nombre_usuario, p.nombre_producto,
                               dv.cantidad, dv.precio_unitario
                        FROM ventas AS v
                        INNER JOIN cliente AS c ON v.id_cliente = c.id_cliente
                        INNER JOIN usuario AS usr ON v.id_usuario = usr.id_usuario
                        INNER JOIN detalle_venta AS dv ON v.id_venta = dv.id_venta
                        INNER JOIN producto AS p ON dv.id_producto = p.id_producto
                        WHERE v.id_venta = :id_venta";
                $stmt = $conex->prepare($sql);
                $stmt->execute([':id_venta' => $id_venta]);
                $venta_detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (!$venta_detalles) die("Venta no encontrada.");
                
                // Pasar los datos a la vista de impresión
                require_once 'view/ventas/imprimir.php';
            } catch (PDOException $e) { die("Error: " . $e->getMessage()); }
        }
        exit();
    }
}