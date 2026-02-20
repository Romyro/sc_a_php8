<?php
if ( !isset($_SESSION['Jur[cargar]']) || !isset($_SESSION['Jur[usuario]']) || !isset($_SESSION['Jur[idU]']) ) {
	// Redirigir a la página de inicio de sesión
	header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_cam/index_cam.php");
	exit; // Asegura que el script se detenga después de la redirección
}
setcookie("Jur_usuario", base64_encode($_SESSION['Jur[usuario]']), time() + (4 * 60 * 60), "/");

?>
