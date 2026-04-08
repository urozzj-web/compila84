<?php
// --- Funciones básicas de seguridad ---
function limpiar($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function limpiar_header($str) {
    return str_replace(array("\r", "\n"), '', $str);
}

// --- Recoger datos del formulario ---
$to = limpiar_header($_POST['to'] ?? '');
$from = limpiar_header($_POST['from'] ?? '');
$subject = limpiar_header($_POST['subject'] ?? '');
$message = limpiar($_POST['message'] ?? '');

// --- Validar campos ---
if (!$to || !$from || !$subject || !$message) {
    die("❌ Faltan campos obligatorios.");
}

// --- Plantilla HTML ---
$html = '
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
body { font-family: Arial, sans-serif; background-color: #f2f2f2; padding: 20px; }
.container { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
h2 { color: #007bff; }
</style>
</head>
<body>
  <div class="container">
    <h2>' . $subject . '</h2>
    <p>' . nl2br($message) . '</p>
    <hr>
    <small>Enviado desde: ' . $from . '</small>
  </div>
</body>
</html>';

// --- Cabeceras del correo ---
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: $from\r\n";
$headers .= "Reply-To: $from\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// --- Envío ---
if (mail($to, $subject, $html, $headers)) {
    echo "<h3>✅ Correo enviado correctamente a $to</h3>";
} else {
    echo "<h3>❌ Error al enviar el correo.</h3>";
}
?>
