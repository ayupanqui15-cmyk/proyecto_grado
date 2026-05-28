<!-- Breadcome Start-->
<div class="breadcome-area mg-b-30 small-dn">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcome-list shadow-reset">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="modal-area-button">
                                <a href="index.php?c=hospedaje&a=Nuevo" class="btn btn-primary">
                                    Nuevo Hospedaje
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <ul class="breadcome-menu">
                                <li><a href="#">Inicio</a> <span class="bread-slash">/</span></li>
                                <li><span class="bread-blod">Hospedajes</span></li>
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
                            <h4 class="card-title">Lista de Hospedajes</h4>
                        </div>
<?php
function old_value($key, $default = '') {
    return isset($_GET[$key]) ? htmlspecialchars($_GET[$key], ENT_QUOTES, 'UTF-8') : $default;
}
$filtros = [];
$mostrar_resultados = false;
if (isset($_GET['buscar_hospedaje'])) {
    $mostrar_resultados = true; 
    foreach ($_GET as $key => $value) {
        if (!in_array($key, ['c', 'a', 'buscar_hospedaje', 'clear_filters']) && !empty(trim($value))) {
            $filtros[$key] = trim($value);
        }
    }
}
if (isset($_GET['clear_filters'])) {
    $mostrar_resultados = false;
    $filtros = []; 
}
try {
    $conex = new PDO("mysql:host=localhost;dbname=ventamvc", "root", "");
    $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . htmlspecialchars($e->getMessage()));
}
$resultados = [];
if ($mostrar_resultados) {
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
        WHERE
            h.estado = '1'
    ";

    $parametros = [];

    if (!empty($filtros)) {
        if (!empty($filtros['fecha_desde'])) { $sql .= " AND h.fecha_ingreso >= :fecha_desde"; $parametros[':fecha_desde'] = $filtros['fecha_desde']; }
        if (!empty($filtros['fecha_hasta'])) { $sql .= " AND h.fecha_salida <= :fecha_hasta"; $parametros[':fecha_hasta'] = $filtros['fecha_hasta']; }
        if (!empty($filtros['login_filtro'])) { $sql .= " AND u.login = :login_filtro"; $parametros[':login_filtro'] = $filtros['login_filtro']; }
        if (!empty($filtros['nombre_cliente'])) {
            $sql .= " AND CONCAT_WS(' ', c.nombre, c.appaterno, c.apmaterno) LIKE :nombre_cliente";
            $parametros[':nombre_cliente'] = '%' . $filtros['nombre_cliente'] . '%';
        }
        if (!empty($filtros['numero_habitacion_filtro'])) {
            $sql .= " AND h.id_hospedaje IN (SELECT dh_inner.id_hospedaje FROM detalles_hospedaje dh_inner JOIN habitacion hab_inner ON dh_inner.id_habitacion = hab_inner.id_habitacion WHERE hab_inner.numero_habitacion = :numero_habitacion_filtro)";
            $parametros[':numero_habitacion_filtro'] = $filtros['numero_habitacion_filtro'];
        }
        if (!empty($filtros['tipo_habitacion_filtro'])) {
            $sql .= " AND h.id_hospedaje IN (SELECT dh_inner.id_hospedaje FROM detalles_hospedaje dh_inner JOIN habitacion hab_inner ON dh_inner.id_habitacion = hab_inner.id_habitacion WHERE hab_inner.tipo_habitacion = :tipo_habitacion_filtro)";
            $parametros[':tipo_habitacion_filtro'] = $filtros['tipo_habitacion_filtro'];
        }
    }

    $sql .= " GROUP BY h.id_hospedaje ORDER BY h.fecha_ingreso DESC";

    $stmt = $conex->prepare($sql);
    foreach ($parametros as $key => &$value) {
        $stmt->bindParam($key, $value);
    }
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_OBJ);
}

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
                                                    <input type="hidden" name="c" value="hospedaje">
                                                    <input type="hidden" name="a" value="IndexPage">

                                                    <div class="col-md-3">
                                                        <label class="form-label">Fecha Ingreso (Desde):</label>
                                                        <input type="date" class="form-control" name="fecha_desde" value="<?= old_value('fecha_desde') ?>">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Fecha Salida (Hasta):</label>
                                                        <input type="date" class="form-control" name="fecha_hasta" value="<?= old_value('fecha_hasta') ?>">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="login_filtro" class="form-label">Nombre Usuario:</label>
                                                        <select class="form-control select2" id="login_filtro" name="login_filtro">
                                                            <option value="">Nombre Usuario</option>
                                                            <?php
                                                            try {
                                                                $stmt_users = $conex->query("SELECT login FROM usuario WHERE estado=1 ORDER BY login");
                                                                while ($row_user = $stmt_users->fetch(PDO::FETCH_ASSOC)) {
                                                                    $login = htmlspecialchars($row_user['login']);
                                                                    $selected = (old_value('login_filtro') == $login) ? 'selected' : '';
                                                                    echo "<option value=\"$login\" $selected>$login</option>";
                                                                }
                                                            } catch (PDOException $e) {}
                                                            ?>
                                                        </select>
                                                    </div>
                                                     <div class="col-md-3">
                                                        <label class="form-label">Nombre Cliente:</label>
                                                        <input type="text" class="form-control" name="nombre_cliente" placeholder="Buscar por nombre de cliente" value="<?= old_value('nombre_cliente') ?>">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="numero_habitacion_filtro" class="form-label">Numero Habitacion:</label>
                                                        <select class="form-control select2" id="numero_habitacion_filtro" name="numero_habitacion_filtro">
                                                            <option value="">Numero Habitacion</option>
                                                            <?php
                                                            try {
                                                                $stmt_hab = $conex->query("SELECT DISTINCT numero_habitacion FROM habitacion ORDER BY numero_habitacion");
                                                                while ($row_hab = $stmt_hab->fetch(PDO::FETCH_ASSOC)) {
                                                                    $num = htmlspecialchars($row_hab['numero_habitacion']);
                                                                    $selected = (old_value('numero_habitacion_filtro') == $num) ? 'selected' : '';
                                                                    echo "<option value=\"$num\" $selected>$num</option>";
                                                                }
                                                            } catch (PDOException $e) { }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="tipo_habitacion_filtro" class="form-label">Tipo Habitacion:</label>
                                                        <select class="form-control select2" id="tipo_habitacion_filtro" name="tipo_habitacion_filtro">
                                                            <option value="">Tipo Habitacion</option>
                                                            <?php
                                                            try {
                                                                $stmt_hab_tipo = $conex->query("SELECT DISTINCT tipo_habitacion FROM habitacion ORDER BY tipo_habitacion");
                                                                while ($row_hab_tipo = $stmt_hab_tipo->fetch(PDO::FETCH_ASSOC)) {
                                                                    $tipo = htmlspecialchars($row_hab_tipo['tipo_habitacion']);
                                                                    $selected = (old_value('tipo_habitacion_filtro') == $tipo) ? 'selected' : '';
                                                                    echo "<option value=\"$tipo\" $selected>$tipo</option>";
                                                                }
                                                            } catch (PDOException $e) {}
                                                            ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-12 text-center mt-3">
                                                        <div class="btn-group" role="group" aria-label="Botones de filtro">
                                                            <button type="submit" name="buscar_hospedaje" class="btn btn-primary"><i class="fa fa-search"></i> Buscar Hospedaje</button>
                                                            <a href="index.php?c=hospedaje&a=IndexPage&clear_filters=true" class="btn btn-secondary"><i class="fa fa-eraser"></i> Limpiar Filtros</a>
                                                            <button type="button" id="exportar-csv" class="btn btn-success"><i class="fa fa-file-excel-o"></i> Exportar CSV</button>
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
                                <table id="table" class="table table-striped" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true" data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar" data-unique-id="id_hospedaje">
                                    <thead>
                                        <tr>
                                            <th>Nombre Usuario</th>
                                            <th>Nombre Cliente</th>
                                            <th>Numero Habitación</th>
                                            <th>Tipo Habitación</th>
                                            <th>Fecha Ingreso</th>
                                            <th>Fecha Salida</th>
                                            <th>Monto Total</th>
                                            <th style="width: 220px;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($mostrar_resultados && !empty($resultados)) {
                                            foreach($resultados as $r): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($r->nombre_usuario ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($r->nombre_cliente ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($r->numeros_habitacion ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($r->tipo_habitacion ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($r->fecha_ingreso ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($r->fecha_salida ?? 'N/A'); ?></td>
                                                    <td><?php echo number_format($r->monto_total ?? 0, 2); ?> Bs.</td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a href="index.php?c=hospedaje&a=Imprimir&id=<?php echo $r->id_hospedaje; ?>" target="_blank" class="btn btn-warning btn-sm"><i class="fa fa-print"></i> Imprimir</a>
                                                            <a href="#edit_<?php echo $r->id_hospedaje; ?>" class="btn btn-primary btn-sm" data-bs-toggle="modal"><i class="fa fa-pencil"></i> Editar</a>
                                                            <a href="#delete_<?php echo $r->id_hospedaje; ?>" class="btn btn-danger btn-sm" data-bs-toggle="modal"><i class="fa fa-trash"></i> Eliminar</a>
                                                        </div>
                                                    </td>
                                                 </tr>
                                                 <!-- INICIO MODAL EDITAR -->
                                                <div class="modal fade" id="edit_<?php echo $r->id_hospedaje; ?>" tabindex="-1" role="dialog" aria-labelledby="editLabel_<?php echo $r->id_hospedaje; ?>" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-primary text-white">
                                                                <h4 class="modal-title">Editar Hospedaje</h4>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form action="?c=ventas&a=InsEditar" method="post">
                                                                    <input type="hidden" name="id_venta" value="<?php echo $r->id_venta; ?>">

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
                                                                            <label class="label-control">Nombre Cliente</label>
                                                                        </div>
                                                                        <div class="col-sm-9">
                                                                            <input type="text" name="nombre_cliente" class="form-control" value="<?php echo htmlspecialchars($r->nombre_cliente ?? ''); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <div class="col-sm-3">
                                                                            <label class="label-control">Numero habitacion</label>
                                                                        </div>
                                                                        <div class="col-sm-9">
                                                                            <select name="numero_habitacion" class="form-control select2">
                                                                                <option value="">Seleccione el Numero habitacion</option>
                                                                                <?php
                                                                                
                                                                                $stmt_all_hab_num = $conex->query("SELECT DISTINCT numero_habitacion FROM habitacion ORDER BY numero_habitacion");
                                                                                while ($row_all_hab_num = $stmt_all_hab_num->fetch(PDO::FETCH_ASSOC)) {
                                                                                    $num_edit = htmlspecialchars($row_all_hab_num['numero_habitacion']);
                                                                                    $selected_edit = (strpos(($r->numeros_habitacion ?? ''), $num_edit) !== false) ? 'selected' : '';
                                                                                    echo "<option value=\"$num_edit\" $selected_edit>Habitacion $num_edit</option>";
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <div class="col-sm-3">
                                                                            <label class="label-control">Tipo habitacion</label>
                                                                        </div>
                                                                        <div class="col-sm-9">
                                                                            <select name="tipo_habitacion" class="form-control select2">
                                                                                <option value="">Seleccione el Tipo habitacion</option>
                                                                                <?php
                                                                                
                                                                                $stmt_all_hab_tipo = $conex->query("SELECT DISTINCT tipo_habitacion FROM habitacion ORDER BY tipo_habitacion");
                                                                                while ($row_all_hab_tipo = $stmt_all_hab_tipo->fetch(PDO::FETCH_ASSOC)) {
                                                                                    $tipo_edit = htmlspecialchars($row_all_hab_tipo['tipo_habitacion']);
                                                                                    $selected_edit = (strpos(($r->tipo_habitacion ?? ''), $tipo_edit) !== false) ? 'selected' : '';
                                                                                    echo "<option value=\"$tipo_edit\" $selected_edit>$tipo_edit</option>";
                                                                                }
                                                                                ?>
                                                                            </select>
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
                                            <div class="modal fade" id="delete_<?php echo $r->id_hospedaje; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-primary text-white">
                                                            <h4 class="modal-title">Eliminar Hospedaje</h4>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p class="text-center">¿Está seguro de eliminar este registro de hospedaje?</p>
                                                            <h4 class="text-center"><?php echo htmlspecialchars($r->nombre_cliente ?? 'N/A'); ?><br><small>Habitación: <?php echo htmlspecialchars($r->numeros_habitacion ?? 'N/A'); ?></small></h4>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <a href="?c=hospedaje&a=Eliminar&id_hospedaje=<?php echo $r->id_hospedaje; ?>" class="btn btn-danger"><i class="fa fa-trash"></i> Eliminar</a>
                                                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal"><i class="fa fa-times"></i> Cancelar</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- FIN MODAL ELIMINAR -->

                                            <?php endforeach;
                                        } else {
                                            
                                            echo '<tr><td colspan="8" class="text-center">Ingresa los filtros y haz clic en "Buscar Hospedaje" para ver el listado.</td></tr>';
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const exportarBtn = document.getElementById('exportar-csv');
    if (exportarBtn) {
        exportarBtn.addEventListener('click', function() {
            const form = document.getElementById('filtros-form');
            const params = new URLSearchParams(new FormData(form));
            params.delete('c');
            params.delete('a');
            params.delete('buscar_hospedaje'); 
            window.location.href = 'index.php?c=hospedaje&a=ExportarCSV&' + params.toString();
        });
    }
});
</script>