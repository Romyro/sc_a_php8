<?php
//echo $_SERVER['SERVER_NAME'];
function getRealIpAddr(){

include("../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

$can=0;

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
			//
			$sql = "SELECT * FROM ips WHERE ip LIKE '".$ip."' ";
			//return $sql; 
			$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg()); //return $res;
			$can = $res->RecordCount();		//return $can;		
			if($can>0){ 
				return $ip; 
			}else{return ""; }//$can>0
			
			$db->Close();			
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