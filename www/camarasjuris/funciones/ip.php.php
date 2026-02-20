<?php
//echo $_SERVER['SERVER_NAME'];
function getRealIpAddr() {
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
  
  	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }

 
}


$ip = getRealIpAddr(); // Get the visitor's IP

 echo $ip.'<br>'; 
//$ip =  $_SERVER['REMOTE_ADDR']; // Simple version
// echo $ip.'<br>'; 
?>