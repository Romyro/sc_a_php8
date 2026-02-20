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

//include("../../../../biblioteca/adodb/adodb.inc.php");
//$db = NewADOConnection("mysql");
//$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!");
?>

<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
if($funcion=="validarUser"){	
	$sale = 0;
	$Ip = "";	
	$Ip = getRealIpAddr();
	$_SESSION['Jur[cargar]'] = 0;
	
	if ( $Ip === "" ){
		$sale.= "#Error: IP: ".$Ip." inválida. ";
		echo utf8_encode($sale); exit;
	} else {
		$_SESSION['Jur[ip]'] = $Ip; 		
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
			if ($_POST['pass'] === $pass) { 
			 	$_SESSION['Jur[cargar]'] = 1; 				
			 	$_SESSION['Jur[idU]'] = $id_usuario;
			 	$_SESSION['Jur[tribunal]'] = $tribunal;	
			 	$_SESSION['Jur[apellido]'] = $apellido;	
			 	$_SESSION['Jur[nombre]'] = $nombre;	
			 	$_SESSION['Jur[usuario]'] = $usuario;	
			 	$_SESSION['Jur[nivel]'] = $nivel;	
			 	$_SESSION['Jur[email]'] = $email;	
			 	$_SESSION['Jur[admin]'] = $admin;	
				//header("Location: https://wwwjuri.jus.mendoza.gov.ar/corte/interno/neo/cargar.php");
				//crearCookies();			
			} else {
				$_SESSION['Jur[cargar]'] = 0;
				unset($_SESSION['Jur[ip]']);
			}
		} else {
			$_SESSION['Jur[cargar]'] = 0;
			unset($_SESSION['Jur[ip]']);
		}
		$stmt->close();
	}
	
	echo $_SESSION['Jur[cargar]']; 
	/*$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();			
		
	if($can==1){
		//ini_set('session.name','newname');
		$_SESSION['duracion'] = 18000;
		$_SESSION['biblioteca'] = 1;	
		$_SESSION['id_user'] = $res->fields['id_user'];
		$_SESSION['user'] = strtoupper($res->fields['apellido']).", ".strtoupper($res->fields['nombre']);
		$_SESSION['uname'] = $res->fields['usuario'];
		//$_SESSION['nivel'] = $res->fields['nivel'];
		//$_SESSION['start'] = time();
		//$_SESSION['tiempo'] = time();
		//$_SESSION['expire'] = $_SESSION['start'] + (5 * 60 * 60);	
		$_SESSION['expira'] = time() + $duracion;
		// 5 horas a minutos = 5 * 60 = 300 minutos
		// 1 minuto -> 60 segundos: 300 minutos = 18000 segundos
		// 
		
		// Cdo. cierre el navegador: setcookie("Autor", "Israel García", 0);
		// 1 minuto: setcookie("Autor", "Israel García", time()+60);
		// 2 horas: setcookie("Slogan", "Orange is Love", strtotime("+2 hours"));
		// 1 día completo: 60 seg x 60 min x 24 horas = 86400. setcookie("Color", "Orange", time()+86400);
		
		
	}//else{$_SESSION['biblioteca'] = false; }	
	$sale = $_SESSION['uname'];
	echo utf8_encode($sale);*/
	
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