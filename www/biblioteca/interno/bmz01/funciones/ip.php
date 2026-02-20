<?php
error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
$tribunal = "B";
?>
<?php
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

function verificaIp($db,$clave){
//echo $clave; exit;
	$ip = ""; $msg=""; $nivel="";
	$vale=0; //si vale=0 la ip no tiene permiso, si vale=1 sí tiene permiso
	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
		$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
	}elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
		$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
	}else{$ip=$_SERVER['REMOTE_ADDR']; }
	//$ip = '255.255.255.255';
	//$ip='10.20.3.52';
	if($ip!=""){
		$Ip = explode('.', $ip);
		if($Ip[0]==10){// para ips internas submascara					
			//Buscar si es ip autorizada
			$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
			$sql = "SELECT * FROM ips WHERE ips.ip LIKE '".$ip."' ";
			$sql.= "AND (ips.tribunal LIKE 'B' OR ips.tribunal LIKE '0') ";			//echo "<BR>".$sql; 
			//if($ip!="10.20.3.52"){$sql.= "AND ips.clave LIKE '".$clave."' "; }
			$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg()); 
			$can = $res->RecordCount(); // echo "can: ".$can."<br>"; exit;
			if($can==0){$msg= "Ud. no tiene permisos de acceso."; }
			if($can==1){
				$vale = 1;
				$apellido = $res->fields['apellido']; 
				$nombre = $res->fields['nombre']; 
				$nivel = $res->fields['nivel']; 				
				$msg =  $apellido.", ".$nombre." | ";				
				
			}							
		}else{ $msg = "Ud. no tiene permisos de acceso."; }
	}//else{return ""; }
	$msg = $msg." Ip: ".$ip;
	$res->Close();
	return array($vale,$nivel,$msg);
}
?>
<?php
//echo $_SERVER['SERVER_NAME'];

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