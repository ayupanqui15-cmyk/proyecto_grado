<?php 
require_once 'model/producto.php';
class productocontroller
{
    private $model;
    public function __construct()
    {
        $this->model=new producto();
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
        require_once 'view/vproducto.php';
        require_once 'view/footer.php';
    }
    //FLUTTER
    public function ListarJson()
    {
        header('Content-Type: application/json; charset=utf-8');
        $producto = $this->model->f_ListarJson();
        if ($producto) {
            echo json_encode([
                "success" => true,
                "producto" => $producto
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "No se encontraron producto"
            ]);
        }
    }
    
    public function InsEditar()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $pr = new producto();
            $pr->id_producto = (int)$_POST['id_producto'];
            $pr->id_categoria = (int)$_POST['id_categoria'];
            $pr->nombre_producto = trim($_POST['nombre_producto']);
            $pr->descripcion = trim($_POST['descripcion']);
            $pr->precio_venta = $_POST['precio_venta'];
            $pr->precio_compra = $_POST['precio_compra'];
            $pr->fecha_vencimiento = $_POST['fecha_vencimiento'];
            $pr->marca = trim($_POST['marca']);
            $pr->stock_actual = $_POST['stock_actual'];

            // Gestión segura de imagen
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $nombreArchivo = time() . "_" . basename($_FILES['imagen']['name']);
                $ruta = "view/img/" . $nombreArchivo;
                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
                    $pr->imagen = $ruta;
                } else {
                    $pr->imagen = $_POST['imagen_actual'];
                }
            } else {
                $pr->imagen = $_POST['imagen_actual'];
            }
            
            if($this->model->Editar($pr)) {
                $_SESSION['mensaje'] = "Producto actualizado correctamente";
            } else {
                throw new Exception("No se pudo actualizar en la base de datos");
            }
        } catch (Exception $e) {
            $_SESSION['mensaje'] = "Error: " . $e->getMessage();
        }
    }
    header('Location: ?c=producto&a=IndexPage');
    exit;
}

public function Insertar()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if ($this->model->ExisteProducto($_POST['id_producto'])) {
                throw new Exception("El ID de producto ya existe");
            }

            $pr = new producto();
            $pr->id_producto = (int)$_POST['id_producto'];
            $pr->id_categoria = (int)$_POST['id_categoria'];
            $pr->nombre_producto = trim($_POST['nombre_producto']);
            $pr->descripcion = trim($_POST['descripcion']);
            $pr->precio_venta = $_POST['precio_venta'];
            $pr->precio_compra = $_POST['precio_compra'];
            $pr->fecha_vencimiento = $_POST['fecha_vencimiento'];
            $pr->marca = trim($_POST['marca']);
            $pr->stock_actual = $_POST['stock_actual'];

            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $nombreArchivo = time() . "_" . basename($_FILES['imagen']['name']);
                $ruta = "view/img/" . $nombreArchivo;
                move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
                $pr->imagen = $ruta;
            } else {
                $pr->imagen = "view/img/default.jpg";
            }
           
            $this->model->Insertar($pr);
            $_SESSION['mensaje'] = "Producto guardado con éxito";
        } catch (Exception $e) {
            $_SESSION['mensaje'] = "Error: " . $e->getMessage();
        }
        header('Location: ?c=producto&a=IndexPage');
        exit;
    }
}
    public function Eliminar()
    {
        if (isset($_GET['id_producto'])) {
            try {
                $id_producto = (int)$_GET['id_producto'];
                
                // Validar que el ID sea válido
                if ($id_producto <= 0) {
                    throw new Exception("ID de producto inválido");
                }
                
                if($this->model->Eliminar($id_producto)) {
                    $_SESSION['mensaje'] = "Producto eliminado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    $_SESSION['mensaje'] = "Error al eliminar el producto";
                    $_SESSION['tipo_mensaje'] = "danger";
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
        } else {
            $_SESSION['mensaje'] = "ID de producto no proporcionado";
            $_SESSION['tipo_mensaje'] = "danger";
        }
        header('Location: ?c=producto&a=IndexPage');
        exit;
    }

}