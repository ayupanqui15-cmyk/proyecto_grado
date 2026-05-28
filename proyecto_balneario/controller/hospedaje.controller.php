<?php 
require_once 'model/hospedaje.php';
class hospedajecontroller
{
    private $model;
    public function __construct()
    {
        $this->model=new hospedaje();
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
        require_once 'view/vhospedaje.php';
        require_once 'view/footer.php';
    }
    //FLUTTER
    public function ListarJson()
    {
        header('Content-Type: application/json; charset=utf-8');
        $hospedaje = $this->model->f_ListarJson();
        if ($hospedaje) {
            echo json_encode([
                "success" => true,
                "hospedaje" => $hospedaje
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "No se encontraron hospedaje"
            ]);
        }
    }

    public function InsEditar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validar campos requeridos (excluyendo imagen ya que se maneja por separado)
                $campos_requeridos = ['login', 'nombre_cliente', 'telefono','direccion','tipo_habitacion', 'numero_habitacion','cantidad_personas', 'monto_total'];

                
                foreach ($campos_requeridos as $campo) {
                    if (empty($_POST[$campo])) {
                        throw new Exception("El campo {$campo} es requerido");
                    }
                }

                // Validar que el ID sea numérico
                if (!is_numeric($_POST['telefono'])|| !is_numeric($_POST['numero_habitacion'])|| !is_numeric($_POST['cantidad_personas'])|| !is_numeric($_POST['monto_total'])) {
                    throw new Exception("Los campos telefono, numero_habitacion, cantidad_personas, monto_total deben ser numéricos");
                }

                $h = new hospedaje();
                $h->login = trim($_POST['nombre_cliente']);
                $h->nombre_cliente = trim($_POST['nombre_cliente']);
                $h->telefono = (int)$_POST['telefono'];
                $h->direccion = trim($_POST['direccion']);
                $h->tipo_habitacion = trim($_POST['tipo_habitacion']);
                $h->numero_habitacion = (int)$_POST['numero_habitacion'];
                $h->cantidad_personas = (int)$_POST['cantidad_personas'];
                $h->monto_total = (int)$_POST['monto_total'];


                if($this->model->Editar($h)) {
                    $_SESSION['mensaje'] = "Ventas actualizado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    throw new Exception("Error al actualizar el hospedaje");
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
        }
        header('Location: ?c=hospedaje&a=IndexPage');
        exit;
    }

    public function Eliminar()
    {
        if (isset($_GET['login'])) {
            try {
                $id_usuario = (int)$_GET['login'];
                
                // Validar que el ID sea válido
                if ($id_usuario <= 0) {
                    throw new Exception(" login inválido");
                }
                
                if($this->model->Eliminar($id_usuario)) {
                    $_SESSION['mensaje'] = "Hospedaje eliminado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    $_SESSION['mensaje'] = "Error al eliminar el hospedaje";
                    $_SESSION['tipo_mensaje'] = "danger";
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
        } else {
            $_SESSION['mensaje'] = "login no proporcionado";
            $_SESSION['tipo_mensaje'] = "danger";
        }
        header('Location: ?c=hospedaje&a=IndexPage');
        exit;
    }

    // Método nuevo para insertar Hospedaje
    public function Insertar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validar campos requeridos (excluyendo imagen ya que se maneja por separado)
                $campos_requeridos = ['login', 'nombre_cliente', 'telefono','direccion','tipo_habitacion', 'numero_habitacion','cantidad_personas', 'monto_total'];
                
                foreach ($campos_requeridos as $campo) {
                    if (empty($_POST[$campo])) {
                        throw new Exception("El campo {$campo} es requerido");
                    }
                }

                // Validar que el ID sea numérico
                if (!is_numeric($_POST['telefono'])|| !is_numeric($_POST['numero_habitacion'])|| !is_numeric($_POST['cantidad_personas'])|| !is_numeric($_POST['monto_total'])) {
                    throw new Exception("Los campos telefono, numero_habitacion, cantidad_personas, monto_total deben ser numéricos");
                }

                // Validar que el hospedaje no exista ya
                if ($this->model->ExisteVentas($_POST['login'])) {
                    throw new Exception("Ya existe un usuario con ese id");
                }

                $h = new hospedaje();
                $h->login = trim($_POST['nombre_cliente']);
                $h->nombre_cliente = trim($_POST['nombre_cliente']);
                $h->telefono = (int)$_POST['telefono'];
                $h->direccion = trim($_POST['direccion']);
                $h->tipo_habitacion = trim($_POST['tipo_habitacion']);
                $h->numero_habitacion = (int)$_POST['numero_habitacion'];
                $h->cantidad_personas = (int)$_POST['cantidad_personas'];
                $h->monto_total = (int)$_POST['monto_total'];
               
                if($this->model->Insertar($h)) {
                    $_SESSION['mensaje'] = "Hospedaje registrado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    throw new Exception("Error al insertar el hospedaje");
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
            header('Location: ?c=hospedaje&a=IndexPage');
            exit;
        }
    }
    public function ExportarCSV() {
        error_reporting(0);
        ob_clean(); 
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=reporte_hospedaje_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['login', 'nombre_cliente', 'telefono','direccion','tipo_habitacion', 'numero_habitacion','cantidad_personas', 'monto_total']);
        $filtros = $_GET; 

        try {
            $conex = new PDO("mysql:host=localhost;dbname=ventamvc", "root", "");
            $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $sql = "
    SELECT
        h.id_hospedaje,
        h.fecha_ingreso,
        h.fecha_salida,
        h.monto_total,
        CONCAT_WS(' ', c.nombre, c.appaterno, c.apmaterno) AS nombre_cliente,
        u.login AS nombre_usuario,
        GROUP_CONCAT(DISTINCT hab.numero_habitacion ORDER BY hab.numero_habitacion SEPARATOR ', ') AS numeros_habitacion,
        hab.tipo_habitacion 

    FROM
        hospedaje AS h
    LEFT JOIN
        cliente AS c ON h.id_cliente = c.id_cliente
    LEFT JOIN
        usuario AS u ON h.id_usuario = u.id_usuario
    LEFT JOIN
        detalles_hospedaje AS dh ON h.id_hospedaje = dh.id_hospedaje
    LEFT JOIN
        habitacion AS hab ON dh.id_habitacion = hab.id_habitacion
    LEFT JOIN
        tipo_habitacion AS th ON hab.tipo_habitacion = th.id_habitacion
    WHERE
        h.estado = '1'
";

            $parametros = [];

// --- APLICACIÓN DE FILTROS ---
if (!empty($filtros['login_filtro'])) {
    $sql .= " AND u.login = :login_filtro";
    $parametros[':login_filtro'] = $filtros['login_filtro'];
}
if (!empty($filtros['fecha_desde'])) {
    $sql .= " AND h.fecha_ingreso >= :fecha_desde";
    $parametros[':fecha_desde'] = $filtros['fecha_desde'];
}
if (!empty($filtros['fecha_hasta'])) {
    $sql .= " AND h.fecha_salida <= :fecha_hasta";
    $parametros[':fecha_hasta'] = $filtros['fecha_hasta'];
}
if (!empty($filtros['nombre_cliente'])) {
    $sql .= " AND LOWER(CONCAT_WS(' ', c.nombre, c.appaterno, c.apmaterno)) LIKE :nombre_cliente";
    $parametros[':nombre_cliente'] = '%' . strtolower($filtros['nombre_cliente']) . '%';
}
if (!empty($filtros['numero_habitacion'])) {
    $sql .= " AND h.id_hospedaje IN (
        SELECT dh_inner.id_hospedaje 
        FROM detalles_hospedaje AS dh_inner
        JOIN habitacion AS hab_inner ON dh_inner.id_habitacion = hab_inner.id_habitacion
        WHERE hab_inner.numero_habitacion = :numero_habitacion
    )";
    $parametros[':numero_habitacion'] = $filtros['numero_habitacion'];
}
if (!empty($filtros['tipo_habitacion'])) {
    $sql .= " AND h.id_hospedaje IN (
        SELECT dh_inner.id_hospedaje 
        FROM detalles_hospedaje AS dh_inner
        JOIN habitacion AS hab_inner ON dh_inner.id_habitacion = hab_inner.id_habitacion
        WHERE hab_inner.tipo_habitacion = :tipo_habitacion
    )";
    $parametros[':tipo_habitacion'] = $filtros['tipo_habitacion'];
}


$sql .= " GROUP BY h.id_hospedaje ORDER BY h.fecha_ingreso DESC";

            $stmt = $conex->prepare($sql);
            $stmt->execute($parametros);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                fputcsv($output, $row);
            }

        } catch (PDOException $e) {
        }

        fclose($output);
        exit(); 
    }
    public function Imprimir() {
        ob_clean();
        
        if (isset($_GET['id'])) {
            $id_venta = intval($_GET['id']);
            $venta_data = null;

            try {
                $conex = new PDO("mysql:host=localhost;dbname=ventamvc", "root", "");
                $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $sql = "
                    SELECT v.id_venta, v.fecha_venta, v.monto_total, v.forma_pago,
                           CONCAT(c.nombre, ' ', c.appaterno, ' ', c.apmaterno) AS nombre_cliente,
                           c.ci, usr.login AS nombre_usuario, p.nombre_producto,
                           dv.cantidad, dv.precio_unitario
                    FROM ventas AS v
                    INNER JOIN cliente AS c ON v.id_cliente = c.id_cliente
                    INNER JOIN usuario AS usr ON v.id_usuario = usr.id_usuario
                    INNER JOIN detalle_venta AS dv ON v.id_venta = dv.id_venta
                    INNER JOIN producto AS p ON dv.id_producto = p.id_producto
                    WHERE v.id_venta = :id_venta
                ";
                $stmt = $conex->prepare($sql);
                $stmt->bindParam(':id_venta', $id_venta, PDO::PARAM_INT);
                $stmt->execute();
                $venta_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die("Error de base de datos: " . $e->getMessage());
            }

            // Cargar una vista simple para la impresión
            require_once 'view/ventas/imprimir.php';
        } else {
            die('ID de venta no proporcionado.');
        }
        exit(); 
    }
}