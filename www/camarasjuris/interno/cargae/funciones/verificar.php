<?php error_reporting(E_ALL);
session_start();
//header('Content-Type: text/html; charset=UTF-8');
//include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
//include("../../../../Connections/conex.php");
//$db = NewADOConnection("mysql"); 
//$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!");
?>
<?php
function elUsuario(){
	if(isset($_SESSION['permiso']) && $_SESSION['permiso'] == "si"){
		if(isset($_SESSION['user']) && $_SESSION['user'] != ""){return $_SESSION['user']; }
	}else{header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/login.php'); exit;}
	
}



elUsuario();

/*if(isset($_SESSION['permiso']) && $_SESSION['permiso'] == "si") {
	//return;
	//print_r($_SESSION);
}else{
	
	/*$username = $password = "";
	$_SESSION['permiso'] = "";
	if(isset($_POST['uname'])){$username = $_POST['uname']; }
	if(isset($_POST['psw'])){$password = $_POST['psw']; }
	$ip = getRealIpAddr();
 
	if($username=="" AND $password==""){header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/login.php'); }

	if($ip!="" AND $username!="" AND $password!=""){
		$sql = "SELECT * FROM bib_usuarios WHERE usuario LIKE '".$username."' ";
		$sql.= "AND clave LIKE '".$password."' ";
		$sql.= "AND ip LIKE '".$ip."' ";
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can."<br>".$password."<br>".$username; exit;	
		if($can==1){
			$_SESSION['permiso'] = "si";
			$_SESSION['user'] = strtoupper($res->fields['apellido']).", ".strtoupper($res->fields['nombre']);
			$_SESSION['ip'] = $ip;
			$_SESSION['start'] = time();
			$_SESSION['expire'] = $_SESSION['start'] + (5 * 60);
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
*/




 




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