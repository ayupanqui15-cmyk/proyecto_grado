<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservaciones - Balneario Las Parabas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
        .card-reserva { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-primary-custom { background-color: #4CAF50; border: none; color: white; transition: 0.3s; }
        .btn-primary-custom:hover { background-color: #388E3C; transform: translateY(-2px); }
        .header-section { 
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('view/img/perfil_imagen.jpg'); 
            background-size: cover; background-position: center; height: 300px; color: white; 
            display: flex; align-items: center; justify-content: center; text-align: center; border-radius: 0 0 50px 50px;
        }
        .room-preview { text-align: center; margin-bottom: 20px; display: none; animation: fadeIn 0.5s; }
        .room-preview img { width: 100%; max-height: 200px; object-fit: cover; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); border: 3px solid #fff; }
        .price-tag { font-size: 1.5rem; font-weight: 600; color: #2d5a27; margin-top: 10px; display: block; }
        .room-description { font-size: 0.95rem; color: #666; margin: 10px 0; font-style: italic; display: block; line-height: 1.4; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        /* Estilo para el mensaje de éxito */
        .msg-exito {
            background-color: #d4edda; /* Fondo verde suave */
            color: #155724;            /* Texto verde oscuro */
            border: 1px solid #c3e6cb; /* Borde verde un poco más marcado */
            border-radius: 8px;        /* Bordes redondeados */
            font-weight: 600;          /* Texto en negrita para que resalte */
        }
    </style>
</head>
<body>

    <div class="header-section">
        <div>
            <h1 class="display-4 fw-bold">Reserva tu Experiencia</h1>
            <p class="lead">Desconéctate del mundo en Balneario Las Parabas</p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-5">
                <div class="card card-reserva p-4">
                     <?php if(isset($_GET['msj']) && $_GET['msj'] == 'exito'): ?>
                        <div id="msg-box" class="msg-exito p-3 text-center mb-3">
                            ¡Confirmación Realizada Correctamente!
                        </div>
                        <script>
                            // Desaparecer después de 5 segundos
                            setTimeout(function() {
                                var msg = document.getElementById('msg-box');
                                if(msg) msg.style.display = 'none';
                            }, 5000);
                            
                            // Limpiar URL
                            window.history.replaceState({}, document.title, window.location.pathname);
                        </script>
                    <?php endif; ?>
                    <!-- FIN DEL MENSAJE -->
                    <h3 class="text-center mb-4" style="color: #2d5a27;">Nueva Reservación</h3>
                    <form action="index.php?c=reservacion&a=guardar" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej. Juan Pérez" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="telefono" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipo de Habitación</label>
                            <select name="habitacion" id="habitacion" class="form-select" onchange="actualizarHabitacion()">
                                <option value="" selected disabled>Seleccione una opción...</option>
                                <?php foreach(($habitaciones ?? []) as $h): ?>
                                    <option value="<?= $h['id_habitacion'] ?>"><?= htmlspecialchars($h['tipo_habitacion']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div id="preview-container" class="room-preview">
                            <img id="room-image" src="" alt="Habitación">
                            <span id="room-description" class="room-description"></span>
                            <span id="room-price" class="price-tag"></span>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha Entrada</label>
                                <input type="date" name="fecha_entrada" id="fecha_entrada" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha Salida</label>
                                <input type="date" name="fecha_salida" id="fecha_salida" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100 py-2 fw-bold">CONFIRMAR RESERVA</button>
                    </form>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card card-reserva p-4">
                    <h3 class="text-center mb-4" style="color: #2d5a27;">Próximas Llegadas</h3>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Huésped</th>
                                    <th>Habitación</th>
                                    <th>Entrada</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($reservas)): ?>
                                    <?php foreach(($reservas ?? []) as $r): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($r['cliente_nombre']) ?></strong></td>
                                        <td><?= htmlspecialchars($r['numero_habitacion'] . " - " . $r['tipo_habitacion']) ?></td>
                                        <td><?= $r['fecha_entrada'] ?></td>
                                        <td><span class="badge bg-warning text-dark">Confirmada</span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center">No hay reservaciones pendientes.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.onload = function() {
            const fEntrada = document.getElementById('fecha_entrada');
            const fSalida = document.getElementById('fecha_salida');
            const hoy = new Date().toISOString().split('T')[0];
            fEntrada.min = hoy; fSalida.min = hoy;
        };

        function actualizarHabitacion() {
            const select = document.getElementById('habitacion');
            const preview = document.getElementById('preview-container');
            const image = document.getElementById('room-image');
            const price = document.getElementById('room-price');
            const description = document.getElementById('room-description');
            const seleccion = select.options[select.selectedIndex].text;

            // DATOS ACTUALIZADOS SEGÚN LOS NOMBRES DE TU DB
            const datosHabitaciones = {
                "Individual": { img: "view/img/familiar.jpg", precio: "Bs. 300", desc: "Habitación individual estándar con vista al patio." },
                "Double": { img: "view/img/familiar2.jpg", precio: "Bs. 500", desc: "Habitación doble con dos camas y vista a la calle." },
                "Matrimonial": { img: "view/img/matrimonial.jpg", precio: "Bs. 500", desc: "Suite junior con cama king y balcón privado." },
                "Suite": { img: "view/img/familiar.jpg", precio: "Bs. 850", desc: "Lujo y comodidad absoluta. Incluye jacuzzi privado." },
                "Familiar": { img: "view/img/familiar1.jpg", precio: "Bs. 700", desc: "Habitación familiar con tres camas individuales." },
                "Double Superior": { img: "view/img/familiar.jpg", precio: "Bs. 550", desc: "Habitación doble de lujo con jacuzzi." },
            };

            if (datosHabitaciones[seleccion]) {
                image.src = datosHabitaciones[seleccion].img;
                description.innerText = datosHabitaciones[seleccion].desc;
                price.innerText = "Precio: " + datosHabitaciones[seleccion].precio + " / noche";
                preview.style.display = "block";
            } else {
                preview.style.display = "none";
            }
        }
    </script>
</body>
</html>