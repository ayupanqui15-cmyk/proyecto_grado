<?php
require_once "../admin/model/conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $correo = mysqli_real_escape_string($conn, $_POST['correo']);
    $telefono = mysqli_real_escape_string($conn, $_POST['telefono']);
    $habitacion_id = intval($_POST['habitacion_id']);
    $ingreso = $_POST['fecha_ingreso'];
    $salida = $_POST['fecha_salida'];

    // Validaciones
    if (empty($nombre) || empty($correo) || empty($habitacion_id)) {
        die("Datos incompletos");
    }

    // Insertar cliente (opcional si no existe)
    $queryCliente = "INSERT INTO clientes (nombre, correo, telefono)
                     VALUES ('$nombre', '$correo', '$telefono')";
    mysqli_query($conn, $queryCliente);

    $cliente_id = mysqli_insert_id($conn);

    // Insertar reserva
    $queryReserva = "INSERT INTO reservas 
        (cliente_id, habitacion_id, fecha_ingreso, fecha_salida, estado)
        VALUES ($cliente_id, $habitacion_id, '$ingreso', '$salida', 'pendiente')";

    mysqli_query($conn, $queryReserva);

    // Cambiar estado habitación
    mysqli_query($conn, "UPDATE habitaciones SET estado='ocupada' WHERE id=$habitacion_id");

    header("Location: gracias.php");
}