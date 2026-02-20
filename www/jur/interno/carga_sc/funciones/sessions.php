<?php
header('Content-Type: text/html; charset=UTF-8');
session_regenerate_id(true); // 🔄 Genera un nuevo ID y elimina el anterior para mayor seguridad
$_SESSION['ultimo_acceso'] = time(); // Guarda el nuevo tiempo de referencia
//print_r($_SESSION);
if ( !isset($_SESSION['SC[cargar]']) || !isset($_SESSION['SC[usuario]']) || !isset($_SESSION['SC[idU]'])  || !isset($_SESSION['SC[nivel]'])) {
	// Redirigir a la p�gina de inicio de sesi�n
	header("Location: https://juriscorte.jus.mendoza.gov.ar/jur/interno/carga_sc/index_sc.php");
	exit; // Asegura que el script se detenga despu�s de la redirecci�n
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

// P�gina: funciones/index_validar.php
// Si existe la borra en l�nea 34 
// Creada en l�nea 70 

// P�gina: funciones/buscar.php - Actualiza la cookie en l�nea 18
// P�gina: funciones/notas.php - Actualiza la cookie en l�nea 18

// P�gina: funciones/fallos.php - Consultada en l�nea 57
// Página: funciones/sumarios.php - Consultada en l�nea 43
// Página: funciones/logico.php - Consultada en l�nea 16
// Página: funciones/logout.php - Borrada en l�nea 8
?>
