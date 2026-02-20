<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!");
?>
<?php
/*foreach($_POST AS $clave => $valor) {	
	${$clave} =utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
} //exit;*/
?>
<?php

$_SESSION['loggedin'] = false;
$username = $_POST['uname']; 
$password = $_POST['psw'];
$ip = getRealIpAddr();// echo $ip; exit;

if($ip!=""){
	$pos = strpos($ip, ".");
	if($pos !== false){
		$Ip = explode(".",$ip);
		if($Ip[0]=="10"){
			$sql = "SELECT * FROM bib_usuarios WHERE usuario LIKE '".$username."' ";
			$sql.= "AND clave LIKE '".$password."' ";
			$sql.= "AND ip LIKE '".$ip."' ";
		}else{
			$sql = "SELECT * FROM bib_externo WHERE usuario LIKE '".$username."' ";
			$sql.= "AND pass LIKE '".$password."' ";
		} 
		//echo $sql; exit;
	}else{header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/acordadas/error.php');} //($pos !== false){
	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();

	if($can==1){
		$_SESSION['loggedin'] = true;
		$_SESSION['user'] = strtoupper($res->fields['apellido']).", ".strtoupper($res->fields['nombre']);
		$_SESSION['ip'] = $ip;
    	$_SESSION['start'] = time();
    	$_SESSION['expire'] = $_SESSION['start'] + (5 * 60);
		//if(isset($res->fields['acceso'])){$_SESSION['acceso'] = $res->fields['acceso']; }
	}else{ $_SESSION['loggedin'] = false; }	
	header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/acordadas/acordadas.php');
}else{header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/acordadas/error.php');} // $ip!=""


/*

if($ip=="" AND  $username="" AND $password=""){
	$_SESSION['loggedin'] = false;
	header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/acordadas/error.php');
}
 
if($ip!="" AND $username!="" AND $password!=""){
	$sql = "SELECT * FROM bib_usuarios WHERE usuario LIKE '".$username."' ";
	$sql.= "AND clave LIKE '".$password."' ";
	$sql.= "AND ip LIKE '".$ip."' ";
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can."<br>".$password."<br>".$username; //exit;	
	if($can==1){
		$_SESSION['loggedin'] = true;
    	$_SESSION['user'] = strtoupper($res->fields['apellido']).", ".strtoupper($res->fields['nombre']);
		$_SESSION['ip'] = $ip;
    	$_SESSION['start'] = time();
    	$_SESSION['expire'] = $_SESSION['start'] + (5 * 60);
	}else{ $_SESSION['loggedin'] = false; }	
	header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/acordadas/acordadas.php');
}//($ip!="")

*/

function getRealIpAddr(){
	$ip = "";  
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
		
 /* 	
 	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }
	
*/
	return $ip;
}



?>