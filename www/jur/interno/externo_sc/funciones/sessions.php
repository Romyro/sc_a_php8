<?php
header('Content-Type: text/html; charset=UTF-8');
session_regenerate_id(true); // ðŸ”„ Genera un nuevo ID y elimina el anterior para mayor seguridad
$_SESSION['ultimo_acceso'] = time(); // Guarda el nuevo tiempo de referencia
//print_r($_SESSION);
if ( !isset($_SESSION['SC[cargar]']) || !isset($_SESSION['SC[usuario]']) || !isset($_SESSION['SC[idU]'])  || !isset($_SESSION['SC[nivel]'])) {
	// Redirigir a la página de inicio de sesión
	header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/index_sc.php");
	exit; // Asegura que el script se detenga después de la redirección
} else {	
    // Decodificar la cookie existente
    $datos = base64_decode($_COOKIE['sc_usuario']);
    list($usuario, $nivel) = explode("|", $datos);
    // Modificar los datos si es necesario
    $_SESSION['SC[usuario]'] = $usuario;
    $_SESSION['SC[nivel]'] = $nivel;
    // Volver a codificar y actualizar la cookie sin perder datos
    setcookie("sc_usuario", base64_encode($usuario . "|" . $nivel), time() + (4 * 60 * 60), "/jur/interno/", "wwwjuri.jus.mendoza.gov.ar", false, false);
}

//setcookie("sc_usuario", base64_encode($_SESSION['SC[usuario]'] . "|" . $_SESSION['SC[nivel]']), time() + (4 * 60 * 60), "/jur/interno/carga_sc", "wwwjuri.jus.mendoza.gov.ar", false, false); 

// Página: funciones/index_validar.php
// Si existe la borra en línea 34 
// Creada en línea 70 

// Página: funciones/buscar.php - Actualiza la cookie en línea 18
// Página: funciones/notas.php - Actualiza la cookie en línea 18

// Página: funciones/fallos.php - Consultada en línea 57
// PÃ¡gina: funciones/sumarios.php - Consultada en línea 43
// PÃ¡gina: funciones/logico.php - Consultada en línea 16
// PÃ¡gina: funciones/logout.php - Borrada en línea 8
?>
