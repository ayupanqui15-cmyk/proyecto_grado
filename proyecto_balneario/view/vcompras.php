<!-- Breadcome Start-->
<div class="breadcome-area mg-b-30 small-dn">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcome-list shadow-reset">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="modal-area-button">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newcompras">
                                    Nueva Compra
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <ul class="breadcome-menu">
                                <li><a href="#">Inicio</a> <span class="bread-slash">/</span>
                                </li>
                                <li><span class="bread-blod">Compras</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcome End-->

<div class="welcome-adminpro-area">
    <div class="static-table-area mg-b-15">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Lista de Compras</h4>
                        </div>
<?php
function old_value($key, $array_filtros, $default = '') {
    return isset($array_filtros[$key]) ? htmlspecialchars($array_filtros[$key], ENT_QUOTES, 'UTF-8') : $default;
}
$filtros = [];
$mostrar_listado = false;
if (isset($_GET['c']) && $_GET['c'] === 'compras' && isset($_GET['a']) && $_GET['a'] === 'IndexPage' && !isset($_GET['clear'])) {

    $hay_filtros_aplicados = false;
    foreach ($_GET as $key => $value) {
        if (!in_array($key, ['c', 'a', 'clear', 'clear_filters']) && !empty(trim($value))) {
            $hay_filtros_aplicados = true;
            break;
        }
    }
    if (isset($_GET['fecha_desde']) || isset($_GET['fecha_hasta']) || isset($_GET['login_filtro']) || isset($_GET['nombre_proveedor']) || isset($_GET['nombre_producto_filtro']) || isset($_GET['forma_pago']) || $hay_filtros_aplicados) {
        $mostrar_listado = true;
    }
}
if (isset($_GET['clear']) && $_GET['clear'] === 'true') {
    $mostrar_listado = false;
}
$input_method = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
foreach ($input_method as $key => $value) {
    if (!in_array($key, ['c', 'a', 'clear', 'clear_filters'])) {
        $filtros[$key] = trim($value);
    }
}

try {
    $conex = new PDO("mysql:host=localhost;dbname=proyecto_grado", "root", "");
    $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . htmlspecialchars($e->getMessage()));
}

$sql = "
    SELECT
        c.id_compra,
        usr.login,
        c.fecha_compra,
        c.monto_total,
        c.forma_pago,
        pv.nombre_proveedor AS nombre_proveedor,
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
if (!empty($filtros) && $mostrar_listado) {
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
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

class CompraModel {
    private $data;
    public function __construct($data) { $this->data = $data; }
    public function Listar() { return array_map(function($item) { return (object) $item; }, $this->data); }
}
$this->model = new CompraModel($rows);
?>
                        <div class="card bg-light shadow-sm">
                             <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="mb-0"><i class="fa fa-filter"></i> Filtros de Búsqueda</h5>
                                            </div>
                                            <div class="card-body">
                                                <form action="index.php" method="GET" class="row g-3" id="filtros-form">
                                                    <input type="hidden" name="c" value="compras">
                                                    <input type="hidden" name="a" value="IndexPage">
                                                    <div class="col-md-3">
                                                        <label for="fecha_desde" class="form-label">Fecha Desde:</label>
                                                        <input type="date" class="form-control" id="fecha_desde" name="fecha_desde" value="<?= old_value('fecha_desde', $filtros) ?>">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="fecha_hasta" class="form-label">Fecha Hasta:</label>
                                                        <input type="date" class="form-control" id="fecha_hasta" name="fecha_hasta" value="<?= old_value('fecha_hasta', $filtros) ?>">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="login_filtro" class="form-label">Nombre Usuario:</label>
                                                        <select class="form-control select2" id="login_filtro" name="login_filtro">
                                                            <option value="">Nombre Usuario</option>
                                                            <option value="administrador01" <?= old_value('login_filtro', $filtros) == 'administrador01' ? 'selected' : '' ?>>Administrador01</option>
                                                            <option value="encargado02" <?= old_value('login_filtro', $filtros) == 'encargado02' ? 'selected' : '' ?>>Encargado02</option>
                                                            <option value="propietario03" <?= old_value('login_filtro', $filtros) == 'propietario03' ? 'selected' : '' ?>>Propietario03</option>
                                                            <option value="recepcionista04" <?= old_value('login_filtro', $filtros) == 'recepcionista04' ? 'selected' : '' ?>>Recepcionista04</option>
                                                            <option value="gerente05" <?= old_value('login_filtro', $filtros) == 'gerente05' ? 'selected' : '' ?>>Gerente05</option>
                                                            <option value="empleado06" <?= old_value('login_filtro', $filtros) == 'empleado06' ? 'selected' : '' ?>>Empleado06</option>
                                                            <option value="cliente07" <?= old_value('login_filtro', $filtros) == 'cliente07' ? 'selected' : '' ?>>Cliente07</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="nombre_proveedor" class="form-label">Nombre Empresa Proveedor:</label>
                                                        <input type="text" class="form-control" id="nombre_proveedor" name="nombre_proveedor" placeholder="Nombre de Empresa Proveedor" value="<?= old_value('nombre_proveedor', $filtros) ?>">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="nombre_producto_filtro" class="form-label">Nombre Producto:</label>
                                                        <input type="text" class="form-control" id="nombre_producto_filtro" name="nombre_producto_filtro" placeholder="Nombre del producto" value="<?= old_value('nombre_producto_filtro', $filtros) ?>">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="forma_pago" class="form-label">Forma de Pago:</label>
                                                        <select class="form-control select2" id="forma_pago" name="forma_pago">
                                                            <option value="">Tipo Pago</option>
                                                            <option value="Efectivo" <?= old_value('forma_pago', $filtros) == 'Efectivo' ? 'selected' : '' ?>>Efectivo</option>
                                                            <option value="Q.R." <?= old_value('forma_pago', $filtros) == 'Q.R.' ? 'selected' : '' ?>>Q.R.</option>
                                                            <option value="Tarjeta" <?= old_value('forma_pago', $filtros) == 'Tarjeta' ? 'selected' : '' ?>>Tarjeta</option>
                                                            <option value="BISA" <?= old_value('forma_pago', $filtros) == 'BISA' ? 'selected' : '' ?>>Tarjeta BISA</option>
                                                            <option value="Banco Ganadero" <?= old_value('forma_pago', $filtros) == 'Banco Ganadero' ? 'selected' : '' ?>>Banco Ganadero</option>
                                                            <option value="Transferencia" <?= old_value('forma_pago', $filtros) == 'Transferencia' ? 'selected' : '' ?>>Transferencia</option>
                                                            <option value="dólares" <?= old_value('forma_pago', $filtros) == 'dólares' ? 'selected' : '' ?>>Dólares</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 text-center mt-3">
                                                        <div class="btn-group" role="group" aria-label="Botones de filtro">
                                                            <button type="submit" class="btn btn-primary btn-lg px-4"><i class="fa fa-search me-2"></i>Buscar Compras</button>
                                                            <a href="index.php?c=compras&a=IndexPage&clear=true" class="btn btn-outline-secondary px-4"><i class="fa fa-refresh me-2"></i>Limpiar Filtros</a>
                                                            <button type="button" id="exportar-csv" class="btn btn-success px-4"><i class="fa fa-file-excel-o me-2"></i>Exportar CSV</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="sparkline8-graph">
                            <div class="static-table-list">
                                <table id="table" class="table-striped" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true" data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar" data-unique-id="id_compra">
                                    <thead>
                                        <tr>
                                            <th>Nombre Usuario</th>
                                            <th>Fecha Compra</th>
                                            <th>Forma Pago</th>
                                            <th>Nombre Empresa Proveedor</th>
                                            <th>Nombre Productos </th>
                                            <th style="width: 220px;">Accion</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($mostrar_listado && isset($this->model) && method_exists($this->model, 'Listar')) {
                                            $resultados = $this->model->Listar();
                                            if (!empty($resultados)) {
                                                foreach($resultados as $r): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($r->login ?? 'N/A'); ?></td>
                                                        <td><?php echo htmlspecialchars($r->fecha_compra ?? 'N/A'); ?></td>
                                                        <td><?php echo htmlspecialchars($r->forma_pago ?? 'N/A'); ?></td>
                                                        <td><?php echo htmlspecialchars($r->nombre_proveedor ?? 'N/A'); ?></td>
                                                        <td><?php echo htmlspecialchars($r->nombres_productos ?? 'N/A'); ?></td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <a href="index.php?c=compras&a=Imprimir&id=<?php echo $r->id_compra; ?>" target="_blank" class="btn btn-warning btn-sm"><i class="fa fa-print"></i> Imprimir</a>
                                                                <a href="#edit_<?php echo $r->id_compra; ?>" class="btn btn-primary btn-sm" data-bs-toggle="modal"><i class="fa fa-pencil"></i> Editar</a>
                                                                <a href="#delete_<?php echo $r->id_compra; ?>" class="btn btn-danger btn-sm" data-bs-toggle="modal"><i class="fa fa-trash"></i> Eliminar</a>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <!-- INICIO MODAL EDITAR -->
                                                    <div class="modal fade" id="edit_<?php echo $r->id_compra; ?>" tabindex="-1" role="dialog" aria-labelledby="editLabel_<?php echo $r->id_compra; ?>" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header bg-primary text-white">
                                                                    <h4 class="modal-title">Editar Compra</h4>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <form action="?c=compras&a=InsEditar" method="post">
                                                                        <input type="hidden" name="id_compra" value="<?php echo $r->id_compra; ?>">

                                                                        <div class="row mb-3">
                                                                            <div class="col-sm-3">
                                                                                <label class="label-control">Nombre Usuario</label>
                                                                            </div>
                                                                            <div class="col-sm-9">
                                                                                <select name="login" class="form-control select2">
                                                                                    <option value="">Seleccione el nombre usuario</option>
                                                                                    <option value="administrador01" <?php echo (($r->login ?? '') == 'administrador01') ? 'selected' : ''; ?>>Administrador01</option>
                                                                                    <option value="encargado02" <?php echo (($r->login ?? '') == 'encargado02') ? 'selected' : ''; ?>>Encargado02</option>
                                                                                    <option value="propietario03" <?php echo (($r->login ?? '') == 'propietario03') ? 'selected' : ''; ?>>Propietario03</option>
                                                                                    <option value="recepcionista04" <?php echo (($r->login ?? '') == 'recepcionista04') ? 'selected' : ''; ?>>Recepcionista04</option>
                                                                                    <option value="gerente05" <?php echo (($r->login ?? '') == 'gerente05') ? 'selected' : ''; ?>>Gerente05</option>
                                                                                    <option value="empleado06" <?php echo (($r->login ?? '') == 'empleado06') ? 'selected' : ''; ?>>Empleado06</option>
                                                                                    <option value="cliente07" <?php echo (($r->login ?? '') == 'cliente07') ? 'selected' : ''; ?>>Cliente07</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <div class="col-sm-3">
                                                                                <label class="label-control">Fecha Compra</label>
                                                                            </div>
                                                                            <div class="col-sm-9">
                                                                                <input type="date" name="fecha_compra" class="form-control" value="<?php echo htmlspecialchars($r->fecha_compra ?? ''); ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <div class="col-sm-3">
                                                                                <label class="label-control">Forma Pago</label>
                                                                            </div>
                                                                            <div class="col-sm-9">
                                                                                <select name="forma_pago" class="form-control select2">
                                                                                    <option value="">Seleccione el Pago</option>
                                                                                    <option value="Efectivo" <?php echo (($r->forma_pago ?? '') == 'Efectivo') ? 'selected' : ''; ?>>Efectivo</option>
                                                                                    <option value="Q.R." <?php echo (($r->forma_pago ?? '') == 'Q.R.') ? 'selected' : ''; ?>>Q.R.</option>
                                                                                    <option value="Tarjeta" <?php echo (($r->forma_pago ?? '') == 'Tarjeta') ? 'selected' : ''; ?>>Tarjeta</option>
                                                                                    <option value="BISA" <?php echo (($r->forma_pago ?? '') == 'BISA') ? 'selected' : ''; ?>>BISA</option>
                                                                                    <option value="Banco Ganadero" <?php echo (($r->forma_pago ?? '') == 'Banco Ganadero') ? 'selected' : ''; ?>>Banco Ganadero</option>
                                                                                    <option value="Transferencia" <?php echo (($r->forma_pago ?? '') == 'Transferencia') ? 'selected' : ''; ?>>Transferencia</option>
                                                                                    <option value="dólares" <?php echo (($r->forma_pago ?? '') == 'dólares') ? 'selected' : ''; ?>>Dólares</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3">
                                                                            <div class="col-sm-3">
                                                                                <label class="label-control">Nombre Empresa Proveedor</label>
                                                                            </div>
                                                                            <div class="col-sm-9">
                                                                                
                                                                                <input type="text" name="nombre_proveedor_edit" class="form-control" value="<?php echo htmlspecialchars($r->nombre_proveedor ?? ''); ?>">
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="submit" name="actualizar" class="btn btn-primary">
                                                                                <i class="bi bi-pencil-square"></i>&nbsp;&nbsp;Guardar Cambios
                                                                            </button>
                                                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                                                                                <i class="bi bi-x-circle-fill"></i>&nbsp;&nbsp;Cancelar
                                                                            </button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- FIN MODAL EDITAR -->

                                                    <!-- INICIO MODAL ELIMINAR -->
                                                    <div class="modal fade" id="delete_<?php echo $r->id_compra; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header bg-primary text-white">
                                                                    <h4 class="modal-title">Eliminar Compra</h4>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p class="text-center">¿Está seguro de ELIMINAR esta compra?</p>
                                                                    <h3 class="text-center"><?php echo htmlspecialchars($r->nombre_proveedor ?? 'N/A'); ?><br><small><?php echo htmlspecialchars($r->fecha_compra ?? 'N/A'); ?></small></h3>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
                                                                    <a href="?c=compras&a=Eliminar&id_compra=<?php echo $r->id_compra; ?>" class="btn btn-danger"><i class="fa fa-trash"></i> Eliminar</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- FIN MODAL ELIMINAR -->

                                                <?php endforeach;
                                            } else {
                                                echo '<tr><td colspan="6" class="text-center">No se encontraron compras con los filtros seleccionados.</td></tr>';
                                            }
                                        } else if (isset($_GET['clear'])) {
                                            echo '<tr><td colspan="6" class="text-center">Los filtros han sido limpiados. Realice una nueva búsqueda.</td></tr>';
                                        } else {
                                            echo '<tr><td colspan="6" class="text-center">Ingrese los filtros de búsqueda y haga clic en "Buscar Compras" para ver el listado.</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="newcompras" tabindex="-1" role="dialog" aria-labelledby="newcomprasLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newcomprasLabel">Nueva Compra</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Formulario para registrar una nueva compra...</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary">Guardar Compra</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const exportarBtn = document.getElementById('exportar-csv');
    if (exportarBtn) {
        exportarBtn.addEventListener('click', function() {
            const form = document.getElementById('filtros-form');
            const params = new URLSearchParams(new FormData(form));
            params.delete('c');
            params.delete('a');
            window.location.href = 'index.php?c=compras&a=ExportarCSV&' + params.toString();
        });
    }
});
</script>