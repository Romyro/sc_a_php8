<?php
session_start();
$_SESSION = array();// Limpia las variables de sesión
session_destroy();
// COOKIE - si existe la borra
if (isset($_COOKIE["sc_usuario"])) {
	 // Borrar la cookie estableciendo su expiración en el pasado
	setcookie("sc_usuario", "", time() - 3600, "/jur/interno/", "wwwjuri.jus.mendoza.gov.ar", true, true);
	unset($_COOKIE['sc_usuario']); // Opcional, limpia la variable de la sesión PHP
}
echo json_encode(array("status" => "success"));	
?>