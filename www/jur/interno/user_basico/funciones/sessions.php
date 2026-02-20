<?php
if ( !isset($_SESSION['Base[cargar]']) || !isset($_SESSION['Base[usuario]']) || !isset($_SESSION['Base[idU]']) ) {
	// Redirigir a la página de inicio de sesión
	header("Location: http://wwwjuri.jus.mendoza.gov.ar/jur/interno/user_basico/index.php");
	exit; // Asegura que el script se detenga después de la redirección
}
setcookie("base_usuario", base64_encode($_SESSION['Base[usuario]']), time() + (4 * 60 * 60), "/");

/*// Obtener los valores de $_SESSION
$cargar = $_SESSION['SC[cargar]'];
$idU = $_SESSION['SC[idU]'];
$usuario = $_SESSION['SC[usuario]'];
$tribunal = $_SESSION['SC[tribunal]'];
$apellido = $_SESSION['SC[apellido]'];
$nombre = $_SESSION['SC[nombre]'];
$nivel = $_SESSION['SC[nivel]'];
$email = $_SESSION['SC[email]'];
$admin = $_SESSION['SC[admin]'];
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
/*setcookie("SC[usuario]", $_SESSION['SC[usuario]'], time() + (4 * 60 * 60), "/");

/*crearCookies();
function crearCookies(){
	// Función para crear una cookie con un valor y tiempo de expiración
	function crearCookie($nombre, $valor, $expiracionHoras){
        $fecha = time() + ($expiracionHoras * 60 * 60);
		setcookie($nombre, $valor, $fecha, "/");
        //$valor_encriptado = encriptarValor($valor);
       // setcookie($nombre, $valor_encriptado, $fecha, "/");
	}
	crearCookie("Jur_usuario", $_SESSION['SC[usuario]'], 4);
}


    // Llamada a la función para crear las cookies
   // crearCookie("Jur_cargar", $cargar, 4);
    
    //crearCookie("Jur_idU", $idU, 4);

// Llamar a la función para crear las cookies

/*



// Obtener los valores de $_SESSION
$cargar = $_SESSION['SC[cargar]'];
$idU = $_SESSION['SC[idU]'];
$usuario = $_SESSION['SC[usuario]'];
$tribunal = $_SESSION['SC[tribunal]'];
$apellido = $_SESSION['SC[apellido]'];
$nombre = $_SESSION['SC[nombre]'];
$nivel = $_SESSION['SC[nivel]'];
$email = $_SESSION['SC[email]'];
$admin = $_SESSION['SC[admin]'];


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
