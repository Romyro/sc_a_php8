<?php
//echo $_SERVER['SERVER_NAME'];
function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
  	
	//return $ip; 
	
	if($ip!="10.20.3.41" AND $ip!="10.20.3.95"){
		return "";
	}else{return $ip; };
	
  	/*if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }*/
}
?>