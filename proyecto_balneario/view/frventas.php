<?php
function old_value($key, $array_filtros, $default = '') {
    return isset($array_filtros[$key]) ? htmlspecialchars($array_filtros[$key], ENT_QUOTES, 'UTF-8') : $default;
}
$filtros = [];
if (isset($_GET['clear_filters']) && $_GET['clear_filters']  == 'true') {
    header("Location: index.php?c=frventas&a=IndexPage");
    exit(); 
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        $filtros[$key] = trim($value);
    }
} else {
    foreach ($_GET as $key => $value) {
        if (!in_array($key, ['c', 'a', 'clear_filters'])) {
            $filtros[$key] = trim($value);
        }
    }
}
try {
    $conex = new PDO("mysql:host=localhost;dbname=ventamvc", "root", "");
    $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . htmlspecialchars($e->getMessage()));
}
$sql = "
    SELECT 
      
        usr.id_usuario,
        usr.login,
        v.fecha_venta,
        v.monto_total,
        v.forma_pago,
        v.fecha_registro AS venta_fecha_registro,
        v.fecha_edicion AS venta_fecha_edicion,
        c.nombre AS cliente_nombre,
        c.appaterno AS cliente_appaterno,
        c.apmaterno AS cliente_apmaterno,
        p.nombre_producto,
        dv.cantidad,
        v.estado AS estado_venta 
    FROM
        ventas AS v
    INNER JOIN
        usuario AS usr ON v.id_usuario = usr.id_usuario
    INNER JOIN
        cliente AS c ON v.id_cliente = c.id_cliente
    INNER JOIN
        detalle_venta AS dv ON v.id_venta = dv.id_venta
    INNER JOIN
        producto AS p ON dv.id_producto = p.id_producto
    INNER JOIN
        categoria AS cat ON p.id_categoria = cat.id_categoria
    WHERE
        v.estado = '1'
";


$parametros = [];
if (!empty($filtros['login_filtro'])) {
    $sql .= " AND usr.login LIKE :login_filtro"; 
    $parametros[':login_filtro'] = '%' . $filtros['login_filtro'] . '%'; 
}
if (!empty($filtros['fecha_desde'])) {
    $sql .= " AND c.fecha_compra >= :fecha_desde";
    $parametros[':fecha_desde'] = $filtros['fecha_desde'];
}
if (!empty($filtros['fecha_hasta'])) {
    $sql .= " AND c.fecha_compra <= :fecha_hasta";
    $parametros[':fecha_hasta'] = $filtros['fecha_hasta'];
}
if (!empty($filtros['nombre_cliente'])) {
    $palabras_cliente = explode(' ', $filtros['nombre_cliente']);
    $condiciones_cliente = [];
    $contador_cliente = 0;

    foreach ($palabras_cliente as $palabra) {
        if (!empty(trim($palabra))) {
            $param_nombre = ':nombre_cliente_p' . $contador_cliente;
            $condiciones_cliente[] = " (c.nombre LIKE $param_nombre OR c.appaterno LIKE $param_nombre OR c.apmaterno LIKE $param_nombre) ";
            $parametros[$param_nombre] = '%' . trim($palabra) . '%';
            $contador_cliente++;
        }
    }

    if (!empty($condiciones_cliente)) {
        $sql .= " AND (" . implode(' AND ', $condiciones_cliente) . ")";
    }
}
if (!empty($filtros['nombre_producto_filtro'])) {
    $sql .= " AND p.nombre_producto LIKE :nombre_producto_filtro";
    $parametros[':nombre_producto_filtro'] = '%' . $filtros['nombre_producto_filtro'] . '%';
}
if (!empty($filtros['forma_pago'])) {
    $sql .= " AND v.forma_pago = :forma_pago";
    $parametros[':forma_pago'] = $filtros['forma_pago'];
}
if (!empty($filtros['total_min'])) {
    $sql .= " AND v.monto_total >= :total_min";
    $parametros[':total_min'] = $filtros['total_min'];
}
if (!empty($filtros['total_max'])) {
    $sql .= " AND v.monto_total <= :total_max";
    $parametros[':total_max'] = $filtros['total_max'];
}

$sql .= " ORDER BY v.fecha_venta DESC, c.appaterno ASC";

$stmt = $conex->prepare($sql);

foreach ($parametros as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="card bg-light shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="mb-0"><i class="fa fa-list"></i> <b>Listado de Ventas</b></h4>
    <a href="index.php?c=ventas&a=IndexNuevo" class="btn btn-success">
      <i class="fa fa-plus"></i>Nueva Venta
    </a>
  </div>
  <div class="card-body">
    <div class="row mb-3">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0"><i class="fa fa-filter"></i> Filtros de Búsqueda</h5>
          </div>
          <div class="card-body">
            <form action="index.php?c=ventas&a=IndexPage" method="POST" class="row g-3">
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
                <select class="form-control" id="login_filtro" name="login_filtro">
                  <option value="">Nombre Usuario</option>
                  <option value="administrador01" <?= old_value('login', $filtros) == 'administrador01' ? 'selected' : '' ?>>Administrador01</option>
                  <option value="encargado02" <?= old_value('login', $filtros) == 'encargado02' ? 'selected' : '' ?>>Encargado02</option>
                  <option value="propietario03" <?= old_value('login', $filtros) == 'propietario03' ? 'selected' : '' ?>>Propietario03</option>
                  <option value="recepcionista04" <?= old_value('login', $filtros) == 'recepcionista04' ? 'selected' : '' ?>>Recepcionista04</option>
                  <option value="gerente05" <?= old_value('login', $filtros) == 'gerente05' ? 'selected' : '' ?>>Gerente05</option>
                  <option value="empleado06" <?= old_value('login', $filtros) == 'empleado06' ? 'selected' : '' ?>>Empleado06</option>
                  <option value="cliente07" <?= old_value('login', $filtros) == 'cliente07' ? 'selected' : '' ?>>Cliente07</option>
                </select>
              </div>
              <div class="col-md-3">
                <label for="nombre_cliente" class="form-label">Nombre Cliente:</label>
                <input type="text" class="form-control" id="nombre_cliente" name="nombre_cliente" placeholder="Nombre del cliente" value="<?= old_value('nombre_cliente', $filtros) ?>">
              </div>
              <div class="col-md-3">
                <label for="nombre_producto_filtro" class="form-label">Nombre Producto:</label>
                <input type="text" class="form-control" id="nombre_producto_filtro" name="nombre_producto_filtro" placeholder="Nombre del producto" value="<?= old_value('nombre_producto_filtro', $filtros) ?>">
              </div>
              
              <div class="col-md-3">
                <label for="forma_pago" class="form-label">Forma de Pago:</label>
                <select class="form-control" id="forma_pago" name="forma_pago">
                  <option value="">Tipo Pago</option>
                  <option value="Efectivo" <?= old_value('forma_pago', $filtros) == 'Efectivo' ? 'selected' : '' ?>>Efectivo</option>
                  <option value="Q.R." <?= old_value('forma_pago', $filtros) == 'Q.R.' ? 'selected' : '' ?>>Q.R.</option>
                  <option value="Tarjeta" <?= old_value('forma_pago', $filtros) == 'Tarjeta' ? 'selected' : '' ?>>Tarjeta</option>
                  <option value="BISA" <?= old_value('forma_pago', $filtros) == 'BISA' ? 'selected' : '' ?>>Tarjeta BISA</option>
                  <option value="Banco Ganadero" <?= old_value('forma_pago', $filtros) == 'Banco Ganadero' ? 'selected' : '' ?>>Banco Ganadero</option>
                  <option value="dólares" <?= old_value('forma_pago', $filtros) == 'dólares' ? 'selected' : '' ?>>Dólares</option>
                </select>
              </div>
              <div class="col-md-12 text-center mt-3">
                <div class="btn-group" role="group" aria-label="Botones de filtro">
                  <button type="submit" class="btn btn-primary btn-lg px-4">
                    <i class="fa fa-search me-2"></i>Buscar Ventas
                  </button>
                  <a href="index.php?c=ventas&a=IndexPage&clear=true" class="btn btn-outline-secondary px-4">
                    <i class="fa fa-refresh me-2"></i>Limpiar Filtros
                  </a>
                  
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div id="mensajeEstado" class="alert alert-info text-center" style="display: none;">
      <i class="fa fa-info-circle"></i> <span id="textoMensaje">Utilice los filtros para buscar ventas</span>
    </div>
    <div class="table-responsive">
      <table id="tablaVentas" class="table table-striped table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th style="width:80px">Nombre Usuario</th>
            <th>Fecha Venta</th>
            <th>Forma Pago</th>
            <th>Nombre Cliente</th>
            <th>Nombre Producto</th>
            <th>Estado</th>
             
          </tr>
        </thead>
        <tbody>
          <?php
          if ($rows) {
              foreach ($rows as $r) {
                  $nombre_completo = htmlspecialchars($r['cliente_nombre']) . ' ' .
                                     htmlspecialchars($r['cliente_appaterno']) . ' ' .
                                     htmlspecialchars($r['cliente_apmaterno']);
                  ?>
                  <tr>
                      <td><?php echo htmlspecialchars($r['login']); ?></td>
                      <td><?php echo htmlspecialchars($r['fecha_venta']); ?></td>
                      <td><?php echo htmlspecialchars($r['forma_pago']); ?></td>
                      <td><?php echo $nombre_completo; ?></td>
                      <td><?php echo htmlspecialchars($r['nombre_producto']); ?></td>
                      <td>
                        <?php
                            $estado_venta = (int)$r['estado_venta']; 
                            $badgeClass = $estado_venta === 1 ? 'bg-success' : 'bg-secondary';
                            $badgeText  = $estado_venta === 1 ? 'Activo' : 'Inactivo';
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $badgeText ?></span>
                      </td>
                      
                  </tr>
                  <?php
              }
          } else {
              echo '<tr><td colspan="9" class="small text-center">No hay ventas registradas para mostrar con los filtros aplicados.</td></tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fechaDesde = document.getElementById('fecha_desde');
    const fechaHasta = document.getElementById('fecha_hasta');
    function validarFechas() {
        if (fechaDesde.value && fechaHasta.value && fechaDesde.value > fechaHasta.value) {
            alert('La fecha "desde" no puede ser mayor que la fecha "hasta".');
            fechaDesde.value = fechaHasta.value;
        }
    }
    if (fechaDesde) fechaDesde.addEventListener('change', validarFechas);
    if (fechaHasta) fechaHasta.addEventListener('change', validarFechas);
    window.exportarCSV = function() {
        const form = document.querySelector('.card-body form');
        const formData = new FormData(form);
        const params = new URLSearchParams();
        for (const pair of formData.entries()) {
            if (pair[1] !== '') { 
                params.append(pair[0], pair[1]);
            }
        }
    };
    const mensajeEstado = document.getElementById('mensajeEstado');
    const textoMensaje = document.getElementById('textoMensaje');
    const form = document.querySelector('.card-body form');
    let hasFilters = false;
    const filterInputs = form.querySelectorAll('input[type="date"], input[type="text"], input[type="number"], select');
    filterInputs.forEach(input => {
        if (input.value && input.value !== "" && input.value !== "Tipo Pago") {
            hasFilters = true;
        }
    });
    if (!hasFilters && <?php echo empty($rows) ? 'true' : 'false'; ?>) {
        mensajeEstado.style.display = 'block';
        textoMensaje.textContent = 'No hay ventas para mostrar. Utilice los filtros para buscar o registre nuevas ventas.';
    } else if (hasFilters && <?php echo empty($rows) ? 'true' : 'false'; ?>) {
        mensajeEstado.style.display = 'block';
        textoMensaje.textContent = 'No se encontraron ventas con los filtros aplicados.';
    }
    else {
         mensajeEstado.style.display = 'none';
    }
});
</script>