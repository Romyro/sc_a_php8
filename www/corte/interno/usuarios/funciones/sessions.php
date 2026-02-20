<?php
if ( !isset($_SESSION['Jur[cargar]']) || !isset($_SESSION['Jur[usuario]']) || !isset($_SESSION['Jur[idU]']) ) {
	// Redirigir a la página de inicio de sesión
	header("Location: https://wwwjuri.jus.mendoza.gov.ar/corte/interno/usuarios/index.php");
	exit; // Asegura que el script se detenga después de la redirección
}
setcookie("Jur_usuario", base64_encode($_SESSION['Jur[usuario]']), time() + (4 * 60 * 60), "/");

/*// Obtener los valores de $_SESSION
$cargar = $_SESSION['Jur[cargar]'];
$idU = $_SESSION['Jur[idU]'];
$usuario = $_SESSION['Jur[usuario]'];
$tribunal = $_SESSION['Jur[tribunal]'];
$apellido = $_SESSION['Jur[apellido]'];
$nombre = $_SESSION['Jur[nombre]'];
$nivel = $_SESSION['Jur[nivel]'];
$email = $_SESSION['Jur[email]'];
$admin = $_SESSION['Jur[admin]'];
// Función para encriptar un valor
function encriptarValor($valor) {
    // Codificar el valor en base64
    return base64_encode($valor);
}
// Llamar a la función para crear las cookies
/*crearCookies();
// Función para crear las cookies
function crearCookies() {
    // Función para crear una cookie con un valor y tiempo de expiración
    function crearCookie($nombre, $valor, $expiracionHoras) {
        //$valor_encriptado = encriptarValor($valor);
        $fecha = time() + ($expiracionHoras * 60 * 60);
        setcookie($nombre, $valor, $fecha, "/");
    }
    // Llamada a la función para crear las cookies
    //crearCookie("Jur_cargar", $valor_cargar_encriptado, 4);
    crearCookie("Jur_usuario", $usuario_encriptado, 4);
    //crearCookie("Jur_idU", $valor_idU_encriptado, 4);
}


////
/*setcookie("Jur[usuario]", $_SESSION['Jur[usuario]'], time() + (4 * 60 * 60), "/");

/*crearCookies();
function crearCookies(){
	// Función para crear una cookie con un valor y tiempo de expiración
	function crearCookie($nombre, $valor, $expiracionHoras){
        $fecha = time() + ($expiracionHoras * 60 * 60);
		setcookie($nombre, $valor, $fecha, "/");
        //$valor_encriptado = encriptarValor($valor);
       // setcookie($nombre, $valor_encriptado, $fecha, "/");
	}
	crearCookie("Jur_usuario", $_SESSION['Jur[usuario]'], 4);
}


    // Llamada a la función para crear las cookies
   // crearCookie("Jur_cargar", $cargar, 4);
    
    //crearCookie("Jur_idU", $idU, 4);

// Llamar a la función para crear las cookies

/*



// Obtener los valores de $_SESSION
$cargar = $_SESSION['Jur[cargar]'];
$idU = $_SESSION['Jur[idU]'];
$usuario = $_SESSION['Jur[usuario]'];
$tribunal = $_SESSION['Jur[tribunal]'];
$apellido = $_SESSION['Jur[apellido]'];
$nombre = $_SESSION['Jur[nombre]'];
$nivel = $_SESSION['Jur[nivel]'];
$email = $_SESSION['Jur[email]'];
$admin = $_SESSION['Jur[admin]'];


// Función para encriptar un valor
function encriptarValor($valor) {
    // Aquí puedes usar cualquier método de encriptación que desees
    // Por ejemplo, cifrado AES con una clave secreta
    //$clave = 'mi_clave_secreta';
   // $valorEncriptado = openssl_encrypt($valor, 'AES-128-ECB', $clave);
   // return $valorEncriptado;
   return base64_encode($valor);
}

// Encriptar los valores de $_SESSION
//$cargar_encriptado = encriptarValor($cargar);
$cargar_encriptado = $cargar;
$idU_encriptado = encriptarValor($idU);
$usuario_encriptado = encriptarValor($usuario);
$tribunal_encriptado = encriptarValor($tribunal);
$apellido = encriptarValor($apellido);
$nombre = encriptarValor($nombre);
$nivel = encriptarValor($nivel);
$email = encriptarValor($email);
$admin = encriptarValor($admin);

*/
?>

<?php
/* error_reporting(E_ALL);
$tiempo = 4 * 60 * 60; // 14400 = 4 horas
if ( !isset($_SESSION['Jur[cargar]']) ) {
		header("Location: https://wwwjuri.jus.mendoza.gov.ar/corte/interno/usuarios/index.php");
		exit;
} else {
	if( isset($_COOKIE['Jur[apellido]']) ) {
    		setcookie('Jur[apellido]', $_COOKIE['Jur[apellido]'], time() + 14400, '/');
    		// Si existe la cookie, se actualiza su tiempo de caducidad
	} else {setcookie('Jur[cargar]', $_SESSION['Jur[apellido]'], time() + 14400, '/');
			// Si no existe la cookie, se crea una nueva
	}
}
	
	

	
	
/*	
	if( isset($_SESSION['Jur[cargar]']) ){
		setcookie("Jur[idU]", $_SESSION['Jur[cargar]'], time() + 4 * 60 * 60, "/"); // Caduca en 4 horas
	} 
	if( isset($_SESSION['Jur[idU]']) ){
		setcookie("Jur[idU]", $_SESSION['Jur[idU]'], time() + 4 * 60 * 60, "/"); // Caduca en 4 horas
	} 
			 	/*$_SESSION['Jur[tribunal]'] = $tribunal;	
			 	$_SESSION['Jur[apellido]'] = $apellido;	
			 	$_SESSION['Jur[nombre]'] = $nombre;	
			 	$_SESSION['Jur[usuario]'] = $usuario;	
			 	$_SESSION['Jur[nivel]'] = $nivel;	
			 	$_SESSION['Jur[email]'] = $email;	
			 	$_SESSION['Jur[admin]'] = $admin;	
	
	
	
	return;*/

	
?>