<?php 
require_once 'model/categoria.php';
class categoriacontroller
{
    private $model;
    public function __construct()
    {
        $this->model=new categoria();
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
        require_once 'view/vcategoria.php';
        require_once 'view/footer.php';
    }
    //FLUTTER
    public function ListarJson()
    {
        header('Content-Type: application/json; charset=utf-8');
        $categoria = $this->model->f_ListarJson();
        if ($categoria) {
            echo json_encode([
                "success" => true,
                "categoria" => $categoria
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "No se encontraron categoria"
            ]);
        }
    }
    public function InsEditar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validar campos requeridos (excluyendo imagen ya que se maneja por separado)
                $campos_requeridos = ['id_categoria', 'nombre', 'categoria'];
                
                foreach ($campos_requeridos as $campo) {
                    if (empty($_POST[$campo])) {
                        throw new Exception("El campo {$campo} es requerido");
                    }
                }

                // Validar que el ID sea numérico
                if (!is_numeric($_POST['id_categoria'])) {
                    throw new Exception("El ID del categoria debe ser numérico");
                }

                $cat = new categoria();
                $cat->id_categoria = (int)$_POST['id_categoria'];
                $cat->nombre = trim($_POST['nombre']);
                $cat->categoria = trim($_POST['categoria']);


                if($this->model->Editar($cat)) {
                    $_SESSION['mensaje'] = "Categoria actualizado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    throw new Exception("Error al actualizar el categoria");
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
        }
        header('Location: ?c=categoria&a=IndexPage');
        exit;
    }

    public function Eliminar()
    {
        if (isset($_GET['id_categoria'])) {
            try {
                $id_categoria = (int)$_GET['id_categoria'];
                
                // Validar que el ID sea válido
                if ($id_categoria <= 0) {
                    throw new Exception("ID de categoria inválido");
                }
                
                if($this->model->Eliminar($id_categoria)) {
                    $_SESSION['mensaje'] = "Categoria eliminado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    $_SESSION['mensaje'] = "Error al eliminar el categoria";
                    $_SESSION['tipo_mensaje'] = "danger";
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
        } else {
            $_SESSION['mensaje'] = "ID de categoria no proporcionado";
            $_SESSION['tipo_mensaje'] = "danger";
        }
        header('Location: ?c=categoria&a=IndexPage');
        exit;
    }

    // Método nuevo para insertar categoria
    public function Insertar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validar campos requeridos (excluyendo imagen ya que se maneja por separado)
                $campos_requeridos = ['id_categoria', 'nombre', 'categoria'];
                
                foreach ($campos_requeridos as $campo) {
                    if (empty($_POST[$campo])) {
                        throw new Exception("El campo {$campo} es requerido");
                    }
                }

                // Validar que los IDs sean numéricos
                if (!is_numeric($_POST['id_categoria'])) {
                    throw new Exception("Los campos id_categoria deben ser numéricos");
                }

                // Validar que el hospedaje no exista ya
                if ($this->model->ExisteCategoria($_POST['id_categoria'])) {
                    throw new Exception("Ya existe un categoria con ese id");
                }

                $cat = new categoria();
                $cat->id_categoria = (int)$_POST['id_categoria'];
                $cat->nombre = trim($_POST['nombre']);
                $cat->categoria = trim($_POST['categoria']);

               
                if($this->model->Insertar($cat)) {
                    $_SESSION['mensaje'] = "Categoria registrado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    throw new Exception("Error al insertar el categoria");
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
            header('Location: ?c=categoria&a=IndexPage');
            exit;
        }
    }
}