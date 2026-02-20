<?php error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
header("Content-Type: text/event-stream; charset=UTF-8"); // Forzar UTF-8
header("Cache-Control: no-cache");
header("Connection: keep-alive");

// Asegurar que los datos se envíen en UTF-8
mb_internal_encoding("UTF-8");
ini_set("default_charset", "UTF-8");


ob_start(); // Activar buffer de salida (necesario para ob_flush en algunos servidores)

// Simulación de datos dinámicos desde sesión
$usuario = isset($_SESSION["usuario"]) ? $_SESSION["usuario"] : "Invitado";

while (true) {
    $hora = date("H:i:s");
    $mensaje = "Hola $usuario, esta es una actualización automática";

    // JSON manual para evitar problemas con versiones antiguas de PHP
    $data = '{ "hora": "' . $hora . '", "mensaje": "' .$mensaje . '" }';

    echo "data: {$data}\n\n";

    // Asegurar que los datos se envían correctamente
    ob_flush();
    flush();

    sleep(5); // Envía datos cada 5 segundos
}
?>


