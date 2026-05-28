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
                            <h1>Listado de Hospedajes</h1>
                        </div>
                    </div>
                    <div class="sparkline8-graph">
                        <div class="static-table-list">
                            <table class="table table-striped table-hover">
                                <thead>
                                <tr>
                                    <th style="width:50px">ID Hospedaje</th>
                                    <th>Nombre Cliente</th>
                                    <th>Numero Habitacion</th>
                                    <th>Capacidad</th>
                                    <th>Tipo Habitacion</th>
                                    <th style="width:100px">Fecha Registro Hospedaje</th>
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
                                        echo "Error de conexión a la base de datos: " . $e->getMessage();
                                        exit();
                                    }

                                    $stmt = $conex->prepare("
                                            SELECT
                                                h.id_hospedaje,
                                                h.fecha_registro AS venta_fecha_registro,
                                                h.fecha_edicion AS venta_fecha_edicion,
                                                c.nombre AS cliente_nombre,         
                                                c.appaterno AS cliente_appaterno,   
                                                c.apmaterno AS cliente_apmaterno, 
                                                hab.numero_habitacion,
                                                hab.capacidad,
                                                hab.tipo_habitacion,     
                                                hab.estado AS estado  
                                            FROM
                                                hospedaje AS h
                                            INNER JOIN
                                                cliente AS c ON h.id_cliente = h.id_cliente
                                            INNER JOIN
                                                detalle_hospedaje AS dh ON h.id_habitacion = hab.id_habitacion
                                            INNER JOIN
                                                habitacion AS hab ON th.id_habitacion = hab.id_habitacion
                                            INNER JOIN
                                                tipo_habitacion AS th ON hab.id_habitacion = th.id_habitacion
                                            WHERE
                                                h.estado = '1'
                                            ORDER BY
                                                h.fecha_registro DESC, c.appaterno ASC
                                        ");

                                    $stmt->execute();
                                    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                    if ($rows) {
                                        foreach ($rows as $r) {
                                            $nombre_completo = htmlspecialchars($r['cliente_nombre']) . ' ' .
                                                            htmlspecialchars($r['cliente_appaterno']) . ' ' .
                                                            htmlspecialchars($r['cliente_apmaterno']);
                                            ?>
                                            <tr>
                                                <td><?php echo (int)$r['id_hospedaje']; ?></td>
                                                <td><?php echo $nombre_completo; ?></td>
                                                <td><?php echo (int)$r['numero_habitacion']; ?></td>
                                                <td><?php echo (int)$r['capacidad']; ?></td>
                                                <td><?php echo htmlspecialchars($r['tipo_habitacion']); ?></td>
                                                <td><?php echo htmlspecialchars($r['hospedaje_fecha_registro']); ?></td>
                                               <td><?php echo '1'; ?></td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="21" class="small text-center">No hay hospedajes registrados para mostrar.</td></tr>';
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