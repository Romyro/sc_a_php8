<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../../../Connections/bibli.php");
$encripta = "genesis_de_claves";
$db = mysqli_connect("$hostname", "$username", "$password", "$database"); 
if (mysqli_connect_errno()) {exit('ERROR al conectar MySQL: ' . mysqli_connect_error()); }
if (!$db) {
    printf("Falló la conexión: %s\n", mysqli_connect_error());
    exit();
}
?>
<?php
/********************************************************************
	
	Esta página necesita nivel = 1 o nivel = 100 para poder acceder
	$sale = -1 Usuario o clave inválido
	$sale = 0 Usuario no tiene permiso
	$sale = 1 Usuario válido con nivel adecuado
	
*********************************************************************/

 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
if($funcion=="validarUser"){	
	$sale = -1; // 
	$msg = 'ERROR: usuario y/o clave incorrecto!';
	
	$Ip = "";	
	$Ip = getRealIpAddr();
	$_SESSION['SC[cargar]'] = 0;
	
	if ( $Ip === "" ){
		$sale.= "#Error: IP: ".$Ip." inválida. ";
		echo utf8_encode($sale); exit;
	} else {
		$_SESSION['SC[ip]'] = $Ip; 		
	} 
	
	$sql = 'SELECT id_usuario, tribunal, apellido, nombre, usuario, nivel, clave, 
			email, AES_DECRYPT(pass, "'.$encripta.'"), admin 
			FROM jurisp_users 
			WHERE usuario = ?'; 
			//echo $sql."<br>"; exit;
			
	if ($stmt = $db->prepare($sql)) {	
		// Bind parameters (s = string, i = int, b = blob, etc), in our case the username is a string so we use "s"
		$stmt->bind_param('s', $_POST['username']);
		$stmt->execute();
		// echo $stmt->num_rows; exit;
		// Store the result so we can check if the account exists in the database.
		$stmt->store_result();
		if ($stmt->num_rows > 0) { 
	 
			$stmt->bind_result($id_usuario, $tribunal, $apellido, $nombre, $usuario, $nivel, $clave, $email, $pass, $admin);
			
			$stmt->fetch();
			// Account exists, now we verify the password.
			// Note: remember to use password_hash in your registration file to store the hashed passwords.
			//printf("%s %s\n %s\n %s\n %s\n %s\n %s\n %s\n %s\n %s\n", $id_usuario, $tribunal, $apellido, $nombre, $usuario, $nivel, $clave, $email, $pass, $admin);
			//exit;
			//echo $_POST['pass']; exit;
			//echo $nivel; exit;
			if ($_POST['pass'] === $pass) { 
			 	if ( $nivel === 100 || $nivel === 1 ) {
					$sale = 1;
					$msg = 1;
					$_SESSION['SC[cargar]'] = 1; 				
					$_SESSION['SC[idU]'] = $id_usuario;
					$_SESSION['SC[tribunal]'] = $tribunal;	
					$_SESSION['SC[apellido]'] = $apellido;	
					$_SESSION['SC[nombre]'] = $nombre;	
					$_SESSION['SC[usuario]'] = $usuario;	
					$_SESSION['SC[nivel]'] = $nivel;	
					$_SESSION['SC[email]'] = $email;	
					$_SESSION['SC[admin]'] = $admin;
				} else {
					$sale = 0;
					$msg = 'Usted no tiene los permisos necesarios';
				}
			} else {
				$sale = -1;
				$_SESSION['SC[cargar]'] = 0;
				unset($_SESSION['SC[ip]']);
			}
		} else {
			$_SESSION['SC[cargar]'] = 0;
			unset($_SESSION['SC[ip]']);
			//session_destroy();
		}
		$stmt->close();
	}
	
	//echo $_SESSION['SC[cargar]']; 
	//echo $sale;
	echo $msg;
	
}


if($funcion=="logout"){ session_destroy(); }
	
function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
	
	return $ip; exit;
  	//if($ip!=""){
//  		$Ip = explode('.', $ip);
//  		if($Ip[0]==10){return $ip; }
//		else{return ""; }
//	}else{return ""; }
}	

?>