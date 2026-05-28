<!-- Breadcome start-->
<div class="breadcome-area mg-b-30 small-dn">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                
            </div>
        </div>
    </div>
</div>
<!-- Breadcome End-->
<div class="welcome-adminpro-area">
    <div class="static-table-area mg-b-15">
        <div class="container-fluid">
            <div class="card-body">
                <div class="sparkline8-list shadow-reset">
                    <div class="sparkline8-hd">
                        <div class="main-sparkline8-hd">
                            <h1>Listado de Compra</h1>
                        </div>
                    </div>
                    <div class="sparkline8-graph">
                        <div class="static-table-list">
                            <table class="table table-striped table-hover">
                                <thead>
                                <tr>
                                    <th style="width:50px">ID Compra</th>
                                    <th>Fecha Compra</th>
                                    <th>Monto Total</th>
                                    <th>Nombre Empresa Proveedor</th>
                                    <th>Nombre Producto</th>
                                    <th>Cantidad</th>         
                                    <th style="width:100px">Fecha Registro Compra</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                                <tbody>
                                    <?php
                                    // 1) Conexión PDO - Debe ir antes de preparar la consulta
                                    try {
                                        $conex = new PDO("mysql:host=localhost;dbname=ventamvc", "root", "");
                                        $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                                    } catch (PDOException $e) {
                                        echo "Error de conexión a la base de datos. Por favor, inténtelo de nuevo más tarde.";
                                        exit(); 
                                    }

                                    $stmt = $conex->prepare("
                                            SELECT
                                                c.id_compra,
                                                c.fecha_compra,
                                                c.monto_total,
                                                c.forma_pago,
                                                c.fecha_registro AS compra_fecha_registro,
                                                c.fecha_edicion AS compra_fecha_edicion,
                                                pr.nombre_producto,
                                                pv.nombre AS nombre_proveedor,
                                                dc.cantidad,           
                                                cat.estado AS estado_categoria   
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
                                            INNER JOIN
                                                categoria AS cat ON pr.id_categoria = cat.id_categoria
                                            WHERE
                                                c.estado = '1'
                                            ORDER BY
                                                c.fecha_compra DESC, pv.nombre ASC
                                        ");

                                    $stmt->execute();
                                    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                    if ($rows) {
                                        foreach ($rows as $r) {
                                            ?>
                                            <tr>
                                                
                                                <td><?php echo (int)$r['id_compra']; ?></td>
                                                <td><?php echo htmlspecialchars($r['fecha_compra']); ?></td> 
                                                <td><?php echo htmlspecialchars($r['monto_total']); ?></td>
                                                <td><?php echo htmlspecialchars($r['nombre_proveedor']); ?></td>
                                                <td><?php echo htmlspecialchars($r['nombre_producto']); ?></td>
                                                <td><?php echo (int)$r['cantidad']; ?></td>
                                                <td><?php echo htmlspecialchars($r['compra_fecha_registro']); ?></td>
                                                <td><?php echo '1'; ?></td> 
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="21" class="small text-center">No hay compras registradas para mostrar.</td></tr>'; 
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
<?php
?>