<?php error_reporting(E_ALL);
session_start();
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php'); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
/*foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);//echo $clave." = ".$valor."\n";
	
}//exit;*/
?>
<?php
if(isset($_SESSION['permiso']) && $_SESSION['permiso'] == "si") {return;

}else{
	
	$username = $password = "";
	$_SESSION['permiso'] = "";
	if(isset($_POST['uname'])){$username = $_POST['uname']; }
	if(isset($_POST['psw'])){$password = $_POST['psw']; }

	if($username=="" AND $password==""){header('Location: http://www2.jus.mendoza.gov.ar/corte/interno/salaunoe/login.php'); }

	if($username!="" AND $password!=""){
		$sql = "SELECT * FROM bib_externo WHERE usuario LIKE '".$username."' ";
		$sql.= "AND pass LIKE '".$password."' "; //echo $sql; exit;
		$sql.= "AND acceso LIKE 'ALL' ";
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
			
			header('Location: http://www2.jus.mendoza.gov.ar/corte/interno/salaunoe/carga.php');
		}else{
			 $_SESSION['permiso'] = "no"; 	
			 header('Location: http://www2.jus.mendoza.gov.ar/corte/interno/salaunoe/login.php');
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
	
	return $ip; //exit;
  	/*if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }*/
}



if($funcion=="verifica"){
	$can=0; $r=""; //respuesta
	$sql = "SELECT * FROM bib_externo WHERE usuario LIKE '".$uname."' ";
	$sql.= "AND pass LIKE '".$psw."' "; // echo $query; exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();
	$r.= $can."@@";
	if($can>0){	
		$apenom = $res->fields['apenom']; $r.= $apenom."@@";
		$tribunal = $res->fields['tribunal']; $r.= $tribunal;
	}
	$db->Close();
	echo utf8_encode($r);
}

?>
