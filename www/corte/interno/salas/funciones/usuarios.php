<?php
ob_start(); //at the begining of the php script
//your code goes here
//add these two lines at the end of the script
$stuff = ob_get_clean(); 
//echo $stuff;
?>
<?php
//session_start();
//echo $_SERVER['SERVER_NAME'];
function UsuarioSala($db){
	$V = array();
	//$ip = getRealIpAddr();
	$ip='10.20.3.101';
	$sala = 0;	
	$name = ""; $value = ""; $expire = ""; $path = ""; $domain = "";
	
	if($ip!=""){
		$sql = "SELECT * FROM ips WHERE ip LIKE '".$ip."' "; 
		$sql.= "AND tribunal LIKE '%SC%' ";// echo $sql; exit;
		$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		if($can==1){
			$idU = $res->fields['id_usuario'];
			$ape = $res->fields['apellido'];
			$nom = $res->fields['nombre'];
			$tri = $res->fields['tribunal'];
			if($tri=="1SC1"){$sala = 1; }
			if($tri=="1SC2"){$sala = 2; }
			
			//
			//$_SESSION["sala"] = $sala;
			//	
				
			$name = "usuarioSC";
			$value = $ape.", ".$nom." | Ip: ".$ip." | ".$tri;
			$expire = time()+3600;		// Una hora	
			$path = "/corte/interno/salas/";	
			$domain =  $_SERVER['SERVER_NAME'];	
			//setcookie($name, $value, $expire, $path, $domain);
			//if(!isset($_COOKIE[$name])){setcookie($name, $value, $expire, $path, "", 0, 0); }				
			//else{echo "Value is: " . $_COOKIE[$name]; }
			//setcookie(name, value, expire, path, domain, secure, httponly)
			//echo $sala; exit;
			
			//return ($ip."@@".$sala);


			//$_SESSION['u']=$_POST['username'];
			//$_SESSION['p']=md5($_POST['password']);		
		}//$can>0
	}
	
			setcookie($name, $value, $expire, $path, $domain);	
	array_push($V,$ip,$sala,$name,$value,$expire,$path,$domain);
	return $V;
}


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
?>