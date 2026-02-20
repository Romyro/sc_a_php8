<?php
session_start();
error_reporting(E_ALL);
include("../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
$tribunal = "B";
?>
<?php
function verificaIp2($db){
	$ip = ""; $msg=""; 
	$vale=0; //si vale=0 la ip no tiene permiso, si vale=1 sí tiene permiso
	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
		$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
	}elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
		$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
	}else{$ip=$_SERVER['REMOTE_ADDR']; }
	//$ip = '255.255.255.255';
	if($ip!=""){
		$Ip = explode('.', $ip);
		if($Ip[0]==10){// para ips internas submascara					
			//Buscar si es ip autorizada
			$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
			$sql = "SELECT * FROM ips WHERE ips.ip LIKE '".$ip."' ";
			$sql.= "AND (ips.tribunal LIKE 'B' OR ips.tribunal LIKE '0') ";
			$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg()); 
			$can = $res->RecordCount(); //echo "can: ".$can."<br>"; //exit;
			if($can==0){$msg= "Ud. no tiene permisos de acceso."; }
			if($can==1){
				$vale = 1;
				$apellido = $res->fields['apellido']; 
				$nombre = $res->fields['nombre']; 
				$msg =  $apellido.", ".$nombre." | ";				
			}			
				//return $ip; 
		}else{ $msg = "Ud. no tiene permisos de acceso."; }
	}//else{return ""; }
	$msg = $msg." Ip: ".$ip;
	return array($msg,$vale);
}
?>

<?php
//echo $_SERVER['SERVER_NAME'];
function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
	
	//return $ip; exit;
  	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){		
			return $ip; 
		}else{return ""; }
	}else{return ""; }
}

function getRealIpAddr2(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
	
	return $ip; exit;
  	/*if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }*/
}
?>
<?php
function verificaIp($db){
	$ip = ""; $msg=""; 
	$vale=0; //si vale=0 la ip no tiene permiso, si vale=1 sí tiene permiso
	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
		$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
	}elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
		$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
	}else{$ip=$_SERVER['REMOTE_ADDR']; }
	//$ip = '255.255.255.255';
	if($ip!=""){
		$Ip = explode('.', $ip);
		if($Ip[0]==10){// para ips internas submascara					
			//Buscar si es ip autorizada
			$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
			$sql = "SELECT * FROM ips WHERE ips.ip LIKE '".$ip."' ";
			$sql.= "AND (ips.tribunal LIKE 'B' OR ips.tribunal LIKE '0') ";
			$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg()); 
			$can = $res->RecordCount(); //echo "can: ".$can."<br>"; //exit;
			if($can==0){$msg= "Ud. no tiene permisos de acceso."; }
			if($can==1){
				$vale = 1;
				$apellido = $res->fields['apellido']; 
				$nombre = $res->fields['nombre']; 
				$msg =  $apellido.", ".$nombre." | ";				
			}			
				//return $ip; 
		}else{ //$msg = "Ud. no tiene permisos de acceso."; 
			if(isset($_SESSION['permiso']) && $_SESSION['permiso']=="si"){
				$usuario = $_SESSION['user'];
				$ip = $_SESSION['ip']; //echo $ip."<hr>";
				$msg = $usuario;
				$vale = 1;
			}else{header('Location: http://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/login.php'); exit; }
		
		}
	}//else{return ""; }
	$msg = $msg." Ip: ".$ip;
	return array($msg,$vale);
}
?>