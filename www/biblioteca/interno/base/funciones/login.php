<?php error_reporting(E_ALL);
session_start();
//header('Content-Type: text/html; charset=UTF-8');
include("../../adodb/adodb.inc.php"); 
include("../../../../Connections/conex.php");
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!");
?>
<?php
/*
foreach($_POST AS $clave => $valor) {	
	${$clave} =utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
} //exit;
*/
?>
<?php



// Crear Cookie y almacenarla en un array
/*
setcookie("user[usuario]", "aeluani");
setcookie("user[apellido]", "Eluani");
setcookie("user[nombre]", "Amira");
setcookie("user[email]", "aeluani@jus.mendoza.gov.ar");
if(isset($user)){
	while(list($elemento,$valor) = each($user)){
		echo "El elemento: $elemento tiene el valor $valor <br>";
	}
	echo "Su nombre es: ".$HTTP_COOKIE_VARS[$user]."<br>";
}
*/

if(isset($_SESSION['permiso']) && $_SESSION['permiso'] == "si") {return;
	//print_r($_SESSION);
}else{
	
	$username = $password = "";
	$_SESSION['permiso'] = "";
	if(isset($_POST['uname'])){$username = $_POST['uname']; }
	if(isset($_POST['psw'])){$password = $_POST['psw']; }

	if($username=="" AND $password==""){header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/login.php'); }

	if($username!="" AND $password!=""){
		$sql = "SELECT * FROM bib_externo WHERE usuario LIKE '".$username."' ";
		$sql.= "AND pass LIKE '".$password."' ";//echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can."<br>".$password."<br>".$username; exit;	
		if($can==1){
			$_SESSION['permiso'] = "si";
			$_SESSION['user'] =  strtolower($res->fields['usuario']);
			$_SESSION['ip'] = getRealIpAddr();
			$_SESSION['start'] = time();
			$_SESSION['expire'] = $_SESSION['start'] + (5 * 60);
			if(isset($res->fields['acceso'])){$_SESSION['acceso'] = $res->fields['acceso'];}
			//$_SESSION['permiso'] = "SI|".date("Ymd");
			//setcookie(name, value, expire, path, domain, secure, httponly);
			//setcookie('bmz', strtolower($res->fields['apellido']), time()+3600,'/');
			
			header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/index.php');
		}else{
			 $_SESSION['permiso'] = "no"; 	
			 header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/login.php');
		}
	}//($ip!="")


}







 




function getRealIpAddr(){
	$ip = "";  
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
	return $ip;
	/*	
  	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }
	*/
}



?>