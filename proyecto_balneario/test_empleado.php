<?php
// Archivo de prueba para verificar la funcionalidad de empleados
require_once 'model/conexion.php';
require_once 'model/empleado.php';

echo "<h2>Prueba de Conexión y Funcionalidad de Empleados</h2>";

try {
    // Probar conexión
    $conex = conexion::Conectar();
    echo "<p style='color: green;'>✓ Conexión a la base de datos exitosa</p>";
    
    // Probar modelo de empleado
    $empleadoModel = new empleado();
    echo "<p style='color: green;'>✓ Modelo empleado creado correctamente</p>";
    
    // Probar método Listar
    $empleados = $empleadoModel->Listar();
    echo "<p style='color: green;'>✓ Método Listar() ejecutado correctamente</p>";
    echo "<p>Total de empleados activos: " . count($empleados) . "</p>";
    
    // Mostrar algunos empleados si existen
    if (count($empleados) > 0) {
        echo "<h3>Empleados encontrados:</h3>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>CI</th><th>Nombre</th><th>Apellido Paterno</th><th>Apellido Materno</th><th>Cargo</th></tr>";
        
        foreach ($empleados as $emp) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($emp->id_empleado) . "</td>";
            echo "<td>" . htmlspecialchars($emp->ci) . "</td>";
            echo "<td>" . htmlspecialchars($emp->nombre) . "</td>";
            echo "<td>" . htmlspecialchars($emp->appaterno) . "</td>";
            echo "<td>" . htmlspecialchars($emp->apmaterno) . "</td>";
            echo "<td>" . htmlspecialchars($emp->cargo) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>⚠ No se encontraron empleados en la base de datos</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

echo "<br><a href='index.php?c=empleado'>← Volver al sistema de empleados</a>";
?>



