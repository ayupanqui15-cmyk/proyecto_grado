<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo de Venta #<?php echo htmlspecialchars($venta_data[0]['id_venta']); ?></title>
    <style>
        /* --- ESTOS SON LOS ESTILOS DEL CUADRO DEL RECIVO DE VENTAS --- */
        body { font-family: sans-serif; margin: 20px; }
        .recibo { width: 80%; max-width: 700px; margin: auto; border: 1px solid #56a1e7ff; padding: 20px; }
        h1, h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #e7e8ecd8; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total { text-align: right; font-size: 1.2em; font-weight: bold; margin-top: 20px; }
        .no-print { text-align: center; margin-top: 20px; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
            .recibo { width: 100%; border: none; box-shadow: none; }
        }

        /* --- ESTOS SON LOS ESTILOS DEL BOTON IMPRIMIR --- */
        .btn-imprimir {
            background-color: #1724b8ff; 
            color: white;             
            border: none;             
            padding: 12px 25px;       
            font-size: 16px;          
            font-weight: bold;        
            border-radius: 5px;       
            cursor: pointer;          
            transition: background-color 0.3s; 
        }
        /* --- FIN DE LOS ESTILOS AÑADIDOS --- */
        @media print {
            .no-print { display: none; }
            body { margin: 0; background-color: #407fd8ff; }
            .recibo { width: 100%; border: none; box-shadow: none; margin: 0; }
        }
    </style>
</head>
<body>

<?php if (!empty($venta_data)): $venta_info = $venta_data[0]; ?>
    <div class="recibo">
        <h1>Recibo de la Venta</h1>
        <h2>Venta N°: <?php echo htmlspecialchars($venta_info['id_venta']); ?></h2>
        
        <table>
            <tr><th>Fecha Venta:</th><td><?php echo htmlspecialchars($venta_info['fecha_venta']); ?></td></tr>
            <tr><th>Nombre Cliente:</th><td><?php echo htmlspecialchars($venta_info['nombre_cliente']); ?></td></tr>
            <tr><th>CI/NIT:</th><td><?php echo htmlspecialchars($venta_info['ci']); ?></td></tr>
            <tr><th>Atendido por:</th><td><?php echo htmlspecialchars($venta_info['nombre_usuario']); ?></td></tr>
            <tr><th>Forma de Pago:</th><td><?php echo htmlspecialchars($venta_info['forma_pago']); ?></td></tr>
        </table>
        
        <h2>Detalle</h2>
        <table>
            <thead>
                <tr><th>Nombre Producto</th><th>Cantidad</th><th>Precio Unitario</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
            <?php 
                $total_calculado = 0; 
            
                foreach ($venta_data as $item): 
                $subtotal_item = $item['cantidad'] * $item['precio_unitario'];
                $total_calculado += $subtotal_item;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['nombre_producto']); ?></td>
                    <td><?php echo htmlspecialchars($item['cantidad']); ?></td>
                    <td><?php echo number_format($item['precio_unitario'], 2); ?> Bs.</td>
                    <td><?php echo number_format($subtotal_item, 2); ?> Bs.</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="total">
            TOTAL: <?php echo number_format($total_calculado, 2); ?> Bs.
        </div>
    </div>
    <div class="no-print">
        <button class="btn-imprimir" onclick="window.print()">Imprimir Recibo</button>
    </div>
<?php else: ?>
    <p>No se encontraron detalles para esta venta.</p>
<?php endif; ?>

</body>
</html>