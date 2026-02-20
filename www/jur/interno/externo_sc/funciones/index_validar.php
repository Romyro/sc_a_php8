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
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
if ( $funcion=="validarUser" ){	
	$sale = 0;
	$Ip = "";	
	$Ip = getRealIpAddr();
	$_SESSION['SC[cargar]'] = 0;
	
	if ( $Ip === "" ){
		$sale.= "#Error: IP: ".$Ip." inválida. ";
		echo utf8_encode($sale); exit;
	} else {
		$_SESSION['SC[ip]'] = $Ip; 		
	} 
// COOKIE - si existe la borra
	if (isset($_COOKIE['sc_usuario'])) {
   		 // Borrar la cookie estableciendo su expiración en el pasado
		setcookie("sc_usuario", "", time() - 3600, "/jur/interno/", "wwwjuri.jus.mendoza.gov.ar");
		unset($_COOKIE['sc_usuario']); // Opcional, limpia la variable de la sesión PHP
	}
	

	$sql = 'SELECT id_usuario, tribunal, apellido, nombre, usuario, nivel, clave, 
			email, AES_DECRYPT(pass, "'.$encripta.'"), admin FROM jurisp_users WHERE usuario = ?'; //echo $sql."<br>"; exit;
	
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
			//echo $pass; exit;
			if ($_POST['pass'] === $pass) { 
			 	$_SESSION['SC[cargar]'] = 1; 				
			 	$_SESSION['SC[idU]'] = $id_usuario;
			 	$_SESSION['SC[tribunal]'] = $tribunal;	
			 	$_SESSION['SC[apellido]'] = $apellido;	
			 	$_SESSION['SC[nombre]'] = $nombre;	
			 	$_SESSION['SC[usuario]'] = $usuario;	
			 	$_SESSION['SC[nivel]'] = $nivel;	//echo $nivel; exit;
			 	$_SESSION['SC[email]'] = $email;	
			 	$_SESSION['SC[admin]'] = $admin;
				
				// CREAR  COOKIE				
				setcookie("sc_usuario", base64_encode($_SESSION['SC[usuario]'] . "|" . $_SESSION['SC[nivel]']), time() + (4 * 60 * 60), "/jur/interno/", "wwwjuri.jus.mendoza.gov.ar", false, false);

			} else {
				$_SESSION['SC[cargar]'] = 0;
				unset($_SESSION['SC[ip]']);
			}
		} else {
			$_SESSION['SC[cargar]'] = 0;
			unset($_SESSION['SC[ip]']);
		}
		$stmt->close();
	}
	
	echo $_SESSION['SC[cargar]']; 
		
}

	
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