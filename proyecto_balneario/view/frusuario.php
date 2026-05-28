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
                            <h1>Listado de Ventas</h1>
                        </div>
                    </div>
                    <div class="sparkline8-graph">
                        <div class="static-table-list">
                            <table class="table table-striped table-hover">
                                <thead>
                                <tr>
                                    <th style="width:50px">ID Usuario</th>
                                    <th>Fecha Venta</th>
                                    <th>Monto Total</th>
                                    <th>Forma Pago </th>
                                    <th>Nombre Completo Cliente</th>
                                    <th>Nombre producto</th>
                                    <th>Cantidad</th>         
                                    <th style="width:100px">Fecha Registro Venta</th>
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
                                       
                                        echo "<tr><td colspan='21'>Error de conexión a la base de datos. Por favor, inténtelo de nuevo más tarde.</td></tr>"; // Ajusta colspan aquí también si lo usas
                                        
                                        exit(); 
                                    }

                                    $stmt = $conex->prepare("
                                            SELECT
                                                usr.id_usuario,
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
                                                cat.estado AS estado  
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
                                            ORDER BY
                                                v.fecha_venta DESC, c.appaterno ASC
                                        ");

                                    $stmt->execute();
                                    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                    

                                    if ($rows) {
                                        foreach ($rows as $r) {
                                            
                                            // Usar los alias definidos en la consulta SQL
                                            $nombre_completo = htmlspecialchars($r['cliente_nombre']) . ' ' . 
                                                               htmlspecialchars($r['cliente_appaterno']) . ' ' . 
                                                               htmlspecialchars($r['cliente_apmaterno']);
                                            ?>
                                            <tr>
                                                <td><?php echo (int)$r['id_usuario']; ?></td>
                                                <td><?php echo htmlspecialchars($r['fecha_venta']); ?></td>
                                                <td><?php echo htmlspecialchars($r['monto_total']); ?></td>
                                                <td><?php echo htmlspecialchars($r['forma_pago']); ?></td>
                                                <td><?php echo $nombre_completo; ?></td>
                                                <td><?php echo htmlspecialchars($r['nombre_producto']); ?></td>
                                                <td><?php echo (int)$r['cantidad']; ?></td>
                                                <td><?php echo htmlspecialchars($r['venta_fecha_registro']); ?></td>
                                                <td><?php echo '1'; ?></td> 
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        
                                        echo '<tr><td colspan="9" class="small">No hay ventas registradas para mostrar.</td></tr>'; 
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