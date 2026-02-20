<?php
function esPodJud($edi){
	$web="www.jus.mendoza.gov.ar";
	$mas="inicio";
	$Ip=getRealIpAddr();
	if($Ip==""){	
		switch($edi){
			case "microjuris": $web = "ar.microjuris.com"; $mas="login.jsp"; break;
			case "actualidad": $web="www.actualidadjuridica.com.ar"; $mas="inicio_viewlist.php"; break;
			case "eldial": $web="www.eldial.com/nuevo"; $mas="index.asp"; break;
			case "rubinzal": $web="suscriptores.rubinzal.com.ar"; $mas="login"; break;
			case "laley": $web="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1"; $mas=""; break;
			case "ij": $web="ar.ijeditores.com"; $mas=""; break;
			case "erreius": $web="www.erreius.com"; $mas="Login";
		}//end switch
		header("Location: http://$web/$mas"); exit;
	}//end if	
	return $Ip;
}

function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }//return $ip; 
	//$ip="478.235";
  	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }
}
?>