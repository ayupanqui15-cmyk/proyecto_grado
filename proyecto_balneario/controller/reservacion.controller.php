<?php
require_once 'model/reservacion.model.php';

class reservacionController {
    
    public function IndexPage() {
        $model = new reservacionModel();
        $reservas = $model->listar(); 
        $habitaciones = $model->listarHabitaciones();
        require_once 'view/reservacion.php'; 
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = new reservacionModel();
            
            $datos = [
                'nombre' => htmlspecialchars($_POST['nombre']),
                'email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
                'telefono' => htmlspecialchars($_POST['telefono']),
                'habitacion' => (int)$_POST['habitacion'],
                'fecha_entrada' => $_POST['fecha_entrada'],
                'fecha_salida' => $_POST['fecha_salida'],
                'estado' => $_POST['estado'] ?? 'Confirmada'
            ];

            if ($model->insertar($datos)) {
                // 1. OBTENER NOMBRE DE LA HABITACIÓN
                // Buscamos el nombre en la lista de habitaciones cargada en el modelo
                $todasHabitaciones = $model->listarHabitaciones();
                $nombreHabitacion = "No especificada";
                foreach ($todasHabitaciones as $h) {
                    if ($h['id_habitacion'] == $datos['habitacion']) {
                        $nombreHabitacion = $h['tipo_habitacion'];
                        break;
                    }
                }
                // --- CÓDIGO DE NOTIFICACIÓN AUTOMÁTICA ---
                $apiToken = "8981424370:AAGssFxqr57Bx2N9BKwoKEu-kOXLXmDwfYc";
                $chatId = "8911890120"; // Tu ID real

                 // URL DE TU LOGO (Súbelo a ImgBB para obtener este link)
                $photoUrl = "https://ibb.co/wNTbKPD2"; 


                $mensaje = "🔔 *Nueva Reserva - Balneario Las Parabas*\n\n" .
                           "👤 Cliente: " . $datos['nombre'] . "\n" .
                           "📱 Tel: " . $datos['telefono'] . "\n" .
                            "🛏️ *Habitación:* " . $nombreHabitacion . "\n" .
                           "✉️ Email: " . $datos['email'] . "\n" .
                           "📅 Entrada: " . $datos['fecha_entrada'] . "\n" .
                           "📅 Salida: " . $datos['fecha_salida'] . "\n" .
                           "✅ *Estado:* " . $datos['estado'];

                           // 3. ENVIAR CON FOTO (sendPhoto)
                $url = "https://api.telegram.org/bot$apiToken/sendPhoto?" . http_build_query([
                    'chat_id' => $chatId,
                    'photo' => $photoUrl,
                    'caption' => $mensaje,
                    'parse_mode' => 'Markdown'
                ]);
                // ESTA ES LA CLAVE PARA QUE NO TARDE:
                // Usamos cURL con un tiempo de espera (timeout) muy corto (1 segundo)
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 1); 
                curl_setopt($ch, CURLOPT_NOSIGNAL, 1);
                curl_exec($ch);
                curl_close($ch);
                // ------------------------------------------
        
                header("Location: index.php?c=reservacion&a=IndexPage&msj=exito");
                exit();
            } else {
                echo "Error al guardar la reservación.";
            }
        }
    }
    
}
?>