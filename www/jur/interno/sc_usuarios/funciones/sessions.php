<?php
if ( !isset($_SESSION['SC[cargar]']) || !isset($_SESSION['SC[usuario]']) || !isset($_SESSION['SC[idU]']) ) {
	// Redirigir a la página de inicio de sesión
	header("Location: http://wwwjuri.jus.mendoza.gov.ar/jur/interno/sc_usuarios/index.php");
	exit; // Asegura que el script se detenga después de la redirección
}
setcookie("sc_usuario", base64_encode($_SESSION['SC[usuario]']), time() + (4 * 60 * 60), "/");


?>
