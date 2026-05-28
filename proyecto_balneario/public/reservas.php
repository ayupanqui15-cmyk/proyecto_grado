<?php
require_once "../admin/model/conexion.php";

// Obtener habitaciones disponibles
$habitaciones = mysqli_query($conn, "SELECT * FROM habitaciones WHERE estado='disponible'");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reservar - Las Parabas</title>
<link rel="stylesheet" href="css/reservas.css">
</head>

<body>

<!-- HERO tipo Cotoca -->
<section class="hero">
    <div class="overlay">
        <h1>Reserva tu Experiencia</h1>
        <p>Disfruta del mejor balneario en Cotoca</p>
    </div>
</section>

<div class="container">

    <!-- FORMULARIO -->
    <div class="card">
        <h2>Reservar Ahora</h2>

        <form action="procesar_reserva.php" method="POST">

            <input type="text" name="nombre" placeholder="Nombre completo" required>

            <input type="email" name="correo" placeholder="Correo electrónico" required>

            <input type="text" name="telefono" placeholder="Teléfono" required>

            <select name="habitacion_id" required>
                <option value="">Seleccionar Habitación</option>
                <?php while($h = mysqli_fetch_assoc($habitaciones)): ?>
                    <option value="<?= $h['id'] ?>">
                        Habitación <?= $h['numero'] ?> - <?= $h['tipo'] ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="date" name="fecha_ingreso" required>
            <input type="date" name="fecha_salida" required>

            <button type="submit">Confirmar Reserva</button>
        </form>
    </div>

</div>

</body>
</html>