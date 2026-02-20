<?php error_reporting(E_ALL);
session_start();
include("../../../biblioteca/adodb/adodb.inc.php");
include("../../../Connections/bibli.php");
header('Content-Type: text/html; charset=UTF-8');
$db = NewADOConnection("mysql");
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!");
?>

<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
if($funcion=="login"){
	
	$sale = 0;	
	//$duracion = 18000; // 5 horas = 1 minuto * 60 segundos - 1 hora = 60 minutos por 60 segundos * 5 horas
	
	$Ip = "";	
	$Ip = getRealIpAddr();
	if($Ip === ""){
		$sale.= "#Error: IP: ".$Ip." inválida. ";
		echo utf8_encode($sale); exit;
	}else{$_SESSION['ip'] = $Ip; }	
	
	
	$sql = "SELECT uu.id_usuario AS id_user, uu.apellido, uu.nombre, uu.usuario, uu.clave 
			FROM uni_users AS uu 
			WHERE uu.usuario LIKE '".$uname."' 
			AND uu.clave LIKE '".$psw."' "; //echo $sql;	//exit;
	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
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
	echo utf8_encode($sale);
	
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