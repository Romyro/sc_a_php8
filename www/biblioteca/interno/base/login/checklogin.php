<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!");
?>

<?php
$_SESSION['loggedin'] = false;
$username = $_POST['username'];
$password = $_POST['password'];
$ip = getRealIpAddr(); //echo $ip; exit;
 
$sql = "SELECT * FROM bib_externo WHERE usuario LIKE '".$username."' ";
$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); //echo $sql."<br>".$can."<br>".$password."<br>".$username; /**/exit;	
if($can == 1){
	if($password == $res->fields['pass']){ 
		$_SESSION['loggedin'] = true;
		$_SESSION['username'] = $username;
		$_SESSION['start'] = time();
		$_SESSION['expire'] = $_SESSION['start'] + (5 * 60);
  		$_SESSION['ip'] = $ip;
		echo "Bienvenido! " . $_SESSION['username'];
		echo "<br><br><a href=panel-control.php>Panel de Control</a>"; 
			header('Location: ../../index.php');//redirecciona a la pagina del usuario
	  
	 
	}else{ // $password == $res->fields['pass']
		echo "Password incorrecto.";
   		echo "<br><a href='login.php'>Volver a Intentarlo</a>";
 	}// $password == $res->fields['pass']
	
}else{
	echo "Username incorrecto.";
}// $can == 1









function getRealIpAddr(){
	$ip = "";  
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
	
	return $ip;
	
 /* 	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }*/
}
 
 
 ?>
 
