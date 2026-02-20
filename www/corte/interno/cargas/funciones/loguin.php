<?php error_reporting(E_ALL);
session_start();
$_SESSION["sala"] = "0";
$_SESSION["estado"] = 0; // 0: no autorizado - 1: sí autorizado
include("../../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;
?>
<?php
if($funcion=="verifica"){	//print_r($_COOKIE);
	$ip = ""; $can=0; $judi=0; //$judi si 0 no es; si 1 es judicial
	$creada=0; // si se crea la cookie toma el valor 1; si ya existía toma el valor=2
	$cookie_name = "cargasSC"; 
	//$cookie_value=0; 
	$msg = date('YmdHis');
	$msg = date('d/m/Y H:i:s');
	$apenom = "";
	$tri = "";
  	
	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }	
//	$ip = '10.20.7.102';
	$msg.= "<br>IP: ".$ip;
	if($ip!=""){
  		$Ip = explode('.', $ip);
		
  		if($Ip[0]==10){
			$judi = 1;
			$msg.= "<br>Usuario Poder Judicial";				
			$sql = "SELECT * FROM ips WHERE ip LIKE '".$ip."' "; 
			$sql.= "AND tribunal LIKE '1SC%' ";	//echo $sql; exit;			
			$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());
			$can = $res->RecordCount(); //echo $can; exit;
			if($can>0){	
				$apellido = $res->fields['apellido']; //$r.= $apenom."@@";
				$nombre = $res->fields['nombre'];
				$tribunal = $res->fields['tribunal']; //$r.= $tribunal; 
				//echo $tribunal; exit;
				$ip = $res->fields['ip'];
				$msg.= "<br>Autorizado";
				
				
				
				if(isset($_COOKIE[$cookie_name])){
					$creada = 2;
					$msg.= "<br>Cookie existente";
					$cookie_value = $_COOKIE[$cookie_name]; 
					$C = explode("|", $cookie_value);
					$apenom = trim($C[0]);
					$tri = trim($C[1]); //echo $tri; //exit;
					$ipa = trim($C[2]);
					if($apellido.', '.$nombre.' | '.$tribunal.' | '.$ip===$_COOKIE[$cookie_name]){
						$msg.=  "<br>coincidente";
						if($tri=="1SC1"){$_SESSION["sala"] = "1"; }
						if($tri=="1SC2"){$_SESSION["sala"] = "2"; }
						if($tri!="1SC1" AND $tri!="1SC2"){$_SESSION["sala"] = "0"; }
						
					}else{$msg.= "<br>NO COINCIDENTE"; }
					//echo $_SESSION["sala"]; exit;
				}else{
					$creada = 0;
					$msg.= "<br>Cookie Inexistente. ";
					$apenom = trim($apellido.', '.$nombre);
					$cookie_value = $apellido.', '.$nombre.' | '.$tribunal.' | '.$ip;
					
					if($tribunal=="1SC1"){$_SESSION["sala"] = "1"; }
					if($tribunal=="1SC2"){$_SESSION["sala"] = "2"; }
					if($tribunal!="1SC1" AND $tribunal!="1SC2"){$_SESSION["sala"] = "0"; }
					
					
					setcookie($cookie_name, $cookie_value, time() + (3600 * 2), "/"); //expira en 2 hs
					$msg.= "<br>Cookie creada con Exito";
					$creada = 1;
					//print_r($_COOKIE);
				}//(isset($_COOKIE[$cookie_name])
			}//($can>0)
			
			if($can==0){			
				setcookie($cookie_name, $cookie_value, time() + (-3600 * 2), '/');		
				$msg.= "<br>NO Autorizado - no Xisti";
			} //borra cookie
	
		}else{$msg.= "<br>USUARIO EXTERNO";
		}//($Ip[0]==10)
	}//($ip!="")
	
	$correo = logico($ip,$apenom,$tri,$msg,$db);	
	$db->Close();	
	echo utf8_encode($can."@@".$cookie_value."@@".$msg."@@".$judi."@@".$ip."@@".$creada);
}




function logico($ip,$apenom,$tri,$ms,$db){
	$saleMail = 0;
	$afe=0;
	$fecha = date('YmdHis');
	$ms = str_replace("<br>", " ", $ms);
	$sq = "INSERT INTO cor_logico (ip, apenom, tribunal, fecha) ";
	$sq.= "VALUES ('$ip', '$apenom', '$tri', '$fecha') ";
	$re = $db->Execute($sq) or die("Error in sq: $sq" . $db->ErrorMsg());
	if(!$re){print $db->ErrorMsg(); $ms.= " | ERROR al grabar tabla cor_logico"; }
	$afe = $db->Affected_Rows();
		
	//*************************************************************************
	// CORREO
	//*************************************************************************
	require("class.phpmailer.php"); //Importamos la función PHP class.phpmailer 
	$mail = new PHPMailer(); 
	//Luego tenemos que iniciar la validación por SMTP: 
	$mail->IsSMTP(); 
	$mail->SMTPAuth = true; // True para que verifique autentificación de la cuenta 
	$mail->Host = 'mail.jus.mendoza.gov.ar'; 
	$mail->Subject = "Accesos SC - ".date('d/m/Y H:i:s');
	// Prueba con mi correo 
	$mail->Username = "aeluani@jus.mendoza.gov.ar"; // Cuenta de e-mail 
	$mail->Password = "romynext"; // Password 
	$mail->From = "aeluani@jus.mendoza.gov.ar"; 
	$mail->FromName = "Amira Eluani"; 
	$mail->AddAddress("aeluani@jus.mendoza.gov.ar","Amira Eluani"); 
	//////////////////////////////////////////////////////////////////////////////////////	 
	$mail->WordWrap = 50; 
	$mail->IsHTML(true);   // Activamos el formato HTML	
	$body = $ms;
	$mail->Body = $body; 	
	// Notificamos al usuario del estado del mensaje 
	$enviado = 0;
	//if(!$mail->Send()){  $enviado = 0;}
	//else{$enviado = 1; } 
	//*************************************************************************
	// FIN CORREO
	//*************************************************************************
	//echo $enviado;
	return $enviado;
}

?>
