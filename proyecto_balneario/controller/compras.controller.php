<?php 
require_once 'model/compras.php';
class comprascontroller
{
    private $model;
    public function __construct()
    {
        $this->model=new compras();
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
        require_once 'view/vcompras.php';
        require_once 'view/footer.php';
    }
    //FLUTTER
    public function ListarJson()
    {
        header('Content-Type: application/json; charset=utf-8');
        $compras = $this->model->f_ListarJson();
        if ($compras) {
            echo json_encode([
                "success" => true,
                "compras" => $compras
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "No se encontraron compras"
            ]);
        }
    }

    public function InsEditar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validar campos requeridos (excluyendo imagen ya que se maneja por separado)
                $campos_requeridos = ['login', 'fecha_compra', 'forma_pago', 'nombre_proveedor', 'nombre_producto'];
                
                foreach ($campos_requeridos as $campo) {
                    if (empty($_POST[$campo])) {
                        throw new Exception("El campo {$campo} es requerido");
                    }
                }

                // Validar que el ID sea numérico
                if (!is_numeric($_POST['fecha_compra'])) {
                    throw new Exception("Los campos fecha_compra deben ser numéricos");
                }

                $c = new compras();
                $c->login = trim($_POST['login']);
                $c->fecha_compra = (int)$_POST['fecha_compra'];
                $c->forma_pago = (int)$_POST['fecha_compra'];
                $c->nombre_proveedor = trim($_POST['nombre_proveedor']);
                $c->nombre_producto = trim($_POST['nombre_producto']);


                if($this->model->Editar($c)) {
                    $_SESSION['mensaje'] = "Compras actualizado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    throw new Exception("Error al actualizar el compras");
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
        }
        header('Location: ?c=compras&a=IndexPage');
        exit;
    }
    public function ExportarCSV() {
        try {
            $conex = new PDO("mysql:host=localhost;dbname=ventamvc", "root", "");
            $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $filtros = [];
            foreach ($_GET as $key => $value) {
                if (!in_array($key, ['c', 'a', 'clear', 'clear_filters'])) {
                    $filtros[$key] = trim($value);
                }
            }

            // Construir la consulta SQL para exportar
            $sql = "
                SELECT
                    c.id_compra,
                    usr.login AS nombre_usuario,
                    c.fecha_compra,
                    c.monto_total,
                    c.forma_pago,
                    pv.nombre_proveedor AS nombre_empresa_proveedor,
                    GROUP_CONCAT(DISTINCT pr.nombre_producto SEPARATOR ', ') AS nombres_productos
                FROM
                    compras AS c
                INNER JOIN
                    usuario AS usr ON c.id_usuario = usr.id_usuario
                INNER JOIN
                    proveedor AS pv ON c.id_proveedor = pv.id_proveedor
                INNER JOIN
                    detalle_compra AS dc ON c.id_compra = dc.id_compra
                INNER JOIN
                    producto AS pr ON dc.id_producto = pr.id_producto
                WHERE
                    c.estado = '1'
            ";

            $parametros = [];
            if (!empty($filtros)) {
                if (!empty($filtros['login_filtro'])) { $sql .= " AND usr.login = :login_filtro"; $parametros[':login_filtro'] = $filtros['login_filtro']; }
                if (!empty($filtros['fecha_desde'])) { $sql .= " AND c.fecha_compra >= :fecha_desde"; $parametros[':fecha_desde'] = $filtros['fecha_desde']; }
                if (!empty($filtros['fecha_hasta'])) { $sql .= " AND c.fecha_compra <= :fecha_hasta"; $parametros[':fecha_hasta'] = $filtros['fecha_hasta']; }
                if (!empty($filtros['nombre_proveedor'])) {
                    $palabras_proveedor = explode(' ', $filtros['nombre_proveedor']);
                    $condiciones_proveedor = [];
                    $contador_proveedor = 0;
                    foreach ($palabras_proveedor as $palabra) {
                        if (!empty(trim($palabra))) {
                            $param_nombre = ':nombre_proveedor_p' . $contador_proveedor++;
                            $condiciones_proveedor[] = " pv.nombre_proveedor LIKE $param_nombre ";
                            $parametros[$param_nombre] = '%' . trim($palabra) . '%';
                        }
                    }
                    if (!empty($condiciones_proveedor)) { $sql .= " AND (" . implode(' AND ', $condiciones_proveedor) . ")"; }
                }
                if (!empty($filtros['nombre_producto_filtro'])) { $sql .= " AND pr.nombre_producto LIKE :nombre_producto_filtro"; $parametros[':nombre_producto_filtro'] = '%' . $filtros['nombre_producto_filtro'] . '%'; }
                if (!empty($filtros['forma_pago'])) { $sql .= " AND c.forma_pago = :forma_pago"; $parametros[':forma_pago'] = $filtros['forma_pago']; }
            }

            $sql .= " GROUP BY c.id_compra, usr.login, c.fecha_compra, c.monto_total, c.forma_pago, pv.nombre_proveedor";
            $sql .= " ORDER BY c.fecha_compra DESC, pv.nombre_proveedor ASC";

            $stmt = $conex->prepare($sql);
            foreach ($parametros as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            $compras = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Preparar el nombre del archivo CSV
            $filename = "compras_export_" . date('Ymd_His') . ".csv";

            // Cabeceras para forzar la descarga del archivo CSV
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Pragma: no-cache');
            header('Expires: 0');

            $output = fopen('php://output', 'w');

            // Escribir la cabecera del CSV
            fputcsv($output, [
                'ID Compra',
                'Usuario',
                'Fecha Compra',
                'Monto Total', // Asegúrate de que 'monto_total' esté en tu SELECT si lo quieres aquí
                'Forma de Pago',
                'Proveedor',
                'Productos Comprados'
            ]);

            // Escribir los datos de las compras
            foreach ($compras as $compra) {
                fputcsv($output, [
                    $compra['id_compra'],
                    $compra['nombre_usuario'],
                    $compra['fecha_compra'],
                    $compra['monto_total'] ?? 'N/A', // Asegúrate de manejar si no existe
                    $compra['forma_pago'],
                    $compra['nombre_empresa_proveedor'],
                    $compra['nombres_productos']
                ]);
            }

            fclose($output);
            exit(); // Es crucial salir después de generar el CSV
        } catch (PDOException $e) {
            // Manejar el error de la base de datos
            echo "Error al exportar CSV: " . htmlspecialchars($e->getMessage());
            // Considera loggear el error y/o redirigir a una página de error amigable.
        }
    }

    public function Imprimir() {
        if (isset($_GET['id'])) {
            $id_compra = $_GET['id'];

            try {
                $conex = new PDO("mysql:host=localhost;dbname=ventamvc", "root", "");
                $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Consulta para obtener los detalles de la compra específica
                $sql = "
                    SELECT
                        c.id_compra,
                        usr.login AS nombre_usuario,
                        c.fecha_compra,
                        c.monto_total,
                        c.forma_pago,
                        pv.nombre_proveedor AS nombre_proveedor,
                        pv.direccion AS direccion_proveedor,
                        pv.telefono AS telefono_proveedor,
                        dc.cantidad,
                        dc.precio_unitario,
                        pr.nombre_producto,
                        pr.descripcion AS descripcion_producto
                    FROM
                        compras AS c
                    INNER JOIN
                        usuario AS usr ON c.id_usuario = usr.id_usuario
                    INNER JOIN
                        proveedor AS pv ON c.id_proveedor = pv.id_proveedor
                    INNER JOIN
                        detalle_compra AS dc ON c.id_compra = dc.id_compra
                    INNER JOIN
                        producto AS pr ON dc.id_producto = pr.id_producto
                    WHERE
                        c.id_compra = :id_compra AND c.estado = '1'
                ";

                $stmt = $conex->prepare($sql);
                $stmt->bindValue(':id_compra', $id_compra, PDO::PARAM_INT);
                $stmt->execute();
                $detalles_compra = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (!empty($detalles_compra)) {
                    $primer_registro = $detalles_compra[0]; // Para datos generales de la compra

                    ob_start();
                    ?>
                    <!DOCTYPE html>
                    <html lang="es">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Recibo de Compra N° <?php echo htmlspecialchars($primer_registro['id_compra'] ?? 'N/A'); ?></title>
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                        <style>
                            body {
                                background-color: #f8f9fa; /* Color de fondo ligero */
                                padding: 20px;
                            }
                            .recibo-container {
                                max-width: 600px;
                                margin: 30px auto;
                                background-color: #fff;
                                border: 1px solid #dee2e6;
                                border-radius: 8px;
                                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                                padding: 30px;
                            }
                            .recibo-header {
                                text-align: center;
                                margin-bottom: 25px;
                            }
                            .recibo-header h4 {
                                font-weight: bold;
                                color: #343a40;
                            }
                            .info-table {
                                width: 100%;
                                margin-bottom: 25px;
                                border: 1px solid #dee2e6;
                                border-collapse: collapse;
                            }
                            .info-table tr td {
                                padding: 8px 12px;
                                border: 1px solid #dee2e6;
                            }
                            .info-table tr td:first-child {
                                font-weight: bold;
                                width: 40%; /* Ajusta el ancho para las etiquetas */
                                background-color: #f2f2f2;
                            }
                            .detalle-productos-table {
                                width: 100%;
                                border-collapse: collapse;
                                margin-top: 20px;
                            }
                            .detalle-productos-table th, .detalle-productos-table td {
                                border: 1px solid #dee2e6;
                                padding: 8px 12px;
                                text-align: left;
                            }
                            .detalle-productos-table th {
                                background-color: #e9ecef;
                                font-weight: bold;
                                text-align: center;
                            }
                            .detalle-productos-table td {
                                text-align: center;
                            }
                            .detalle-productos-table td:first-child {
                                text-align: left;
                            }
                            .total-container {
                                text-align: right;
                                margin-top: 20px;
                                font-size: 1.1rem;
                                font-weight: bold;
                                color: #343a40;
                            }
                            .print-button-container {
                                text-align: center;
                                margin-top: 30px;
                            }
                            @media print {
                                body {
                                    background-color: #fff;
                                }
                                .recibo-container {
                                    border: none;
                                    box-shadow: none;
                                }
                                .print-button-container {
                                    display: none;
                                }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="recibo-container">
                            <div class="recibo-header">
                                <h4>Recibo de Compra</h4>
                                <h5>Compra N°: <?php echo htmlspecialchars($primer_registro['id_compra'] ?? 'N/A'); ?></h5>
                            </div>

                            <table class="info-table">
                                <tr>
                                    <td>Fecha Compra:</td>
                                    <td><?php echo htmlspecialchars($primer_registro['fecha_compra'] ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td>Usuario:</td>
                                    <td><?php echo htmlspecialchars($primer_registro['nombre_usuario'] ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td>Proveedor:</td>
                                    <td><?php echo htmlspecialchars($primer_registro['nombre_proveedor'] ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td>Dirección Proveedor:</td>
                                    <td><?php echo htmlspecialchars($primer_registro['direccion_proveedor'] ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td>Teléfono Proveedor:</td>
                                    <td><?php echo htmlspecialchars($primer_registro['telefono_proveedor'] ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td>Forma de Pago:</td>
                                    <td><?php echo htmlspecialchars($primer_registro['forma_pago'] ?? 'N/A'); ?></td>
                                </tr>
                            </table>

                            <h5 class="text-center mt-4 mb-3">Detalle</h5>
                            <table class="detalle-productos-table">
                                <thead>
                                    <tr>
                                        <th>Nombre Producto</th>
                                        <th>Cantidad</th>
                                        <th>Precio Unitario</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $total_general = 0;
                                    foreach ($detalles_compra as $item) {
                                        $subtotal = ($item['cantidad'] ?? 0) * ($item['precio_unitario'] ?? 0);
                                        $total_general += $subtotal;
                                        ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['nombre_producto'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($item['cantidad'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars(number_format($item['precio_unitario'] ?? 0, 2)); ?> Bs.</td>
                                            <td><?php echo htmlspecialchars(number_format($subtotal, 2)); ?> Bs.</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                            <div class="total-container">
                                TOTAL: <?php echo htmlspecialchars(number_format($total_general, 2)); ?> Bs.
                            </div>

                            <div class="print-button-container">
                                <button type="button" class="btn btn-primary btn-lg" onclick="window.print()">Imprimir Recibo</button>
                            </div>
                        </div>
                        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                    </body>
                    </html>
                    <?php
                    ob_end_flush();
                    exit();
                } else {
                    echo "No se encontraron detalles para la compra con ID: " . htmlspecialchars($id_compra);
                }
            } catch (PDOException $e) {
                echo "Error al obtener detalles de la compra: " . htmlspecialchars($e->getMessage());
            }
        } else {
            echo "ID de compra no especificado.";
        }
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
                    $_SESSION['mensaje'] = "Compras eliminado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    $_SESSION['mensaje'] = "Error al eliminar el compras";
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
        header('Location: ?c=compras&a=IndexPage');
        exit;
    }

    // Método nuevo para insertar usuario
    public function Insertar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validar campos requeridos (excluyendo imagen ya que se maneja por separado)
                $campos_requeridos = ['login', 'fecha_compra', 'forma_pago', 'nombre_proveedor', 'nombre_producto'];
                
                foreach ($campos_requeridos as $campo) {
                    if (empty($_POST[$campo])) {
                        throw new Exception("El campo {$campo} es requerido");
                    }
                }

                // Validar que el ID sea numérico
                if (!is_numeric($_POST['fecha_compra'])) {
                    throw new Exception("Los campos fecha_compra deben ser numéricos");
                }

                // Validar que el ventas no exista ya
                if ($this->model->ExisteCompras($_POST['login'])) {
                    throw new Exception("Ya existe un usuario con ese id");
                }

                $c = new compras();
                $c->login = trim($_POST['login']);
                $c->fecha_compra = (int)$_POST['fecha_compra'];
                $c->forma_pago = trim($_POST['forma_pago']);
                $c->nombre_proveedor = trim($_POST['nombre_proveedor']);
                $c->nombre_producto = trim($_POST['nombre_producto']);
               
                if($this->model->Insertar($c)) {
                    $_SESSION['mensaje'] = "Compras registrado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    throw new Exception("Error al insertar el compras");
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
            header('Location: ?c=compras&a=IndexPage');
            exit;
        }
    }
}