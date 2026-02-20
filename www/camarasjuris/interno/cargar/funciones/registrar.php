<?php 
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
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

if($funcion=="validarUser"){
	$sale = "";	
	$duracion = 18000; // 5 horas = 1 minuto * 60 segundos - 1 hora = 60 minutos por 60 segundos * 5 horas
	$id_uuario = $tribunal = "";
	$Ip = "";	
	$Ip = getRealIpAddr();
	if($Ip === ""){
		$sale.= "#Error: IP: ".$Ip." inválida. ";
		echo utf8_encode($sale); exit;
	}else{
		$_SESSION['ip'] = $Ip; 
		setcookie('Cam[ip]',$Ip,0,'/cam/');
	}		
	$sql = "SELECT uu.id_usuario AS id_user, uu.apellido, uu.nombre
			FROM uni_users AS uu 
			WHERE uu.usuario LIKE '".$uname."' 
			AND AES_DECRYPT(pass,'genesis2022') LIKE '".$psw."' "; //echo $sql;	exit;	
			
	$sql = "SELECT * FROM cam_usuarios WHERE usuario LIKE '".$uname."' 
			AND clave LIKE '".$psw."' ";  		
			
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();				
	if($can==1){
		if(isset($res->fields['id_usuario'])){$id_usuario = $res->fields['id_usuario']; }
		if(isset($res->fields['tribunal'])){$tribunal = $res->fields['tribunal']; }		
		//if(isset($res->fields['nombre'])){$nombre = $res->fields['nombre']; }		
//		$user = strtoupper($apellido).", ".strtoupper($nombre);	
		$_SESSION['id_usuario'] = $id_usuario;
		$_SESSION['tribunal'] = $tribunal;
		//$_SESSION['uname'] = $uname;
		// Crear Cookie
		setcookie('Cam[id_usuario]',$id_usuario,0,'/cam/'); //echo "<br>id_user". $_COOKIE['id_user'];
		setcookie('Cam[tribunal]',$tribunal,0,'/cam/'); //echo "<br>user". $_COOKIE['user'];
		//setcookie('Cam[uname]',$uname,0,'/cam/'); //echo "<br>uname". $_COOKIE['uname'];			
	}else{$uname=0;}
	echo utf8_encode($uname);	
}


if($funcion=="logout"){
	session_destroy(); 
	setcookie('Cam','',0,'/cam/');
	setcookie('Cam[id_usuario]','0',0,'/cam/');
	setcookie('Cam[tribunal]','','0','/cam/');
	//setcookie('Cam[uname]','0',0,'/cam/');
	//setcookie('Cam[ip]','0',0,'/cam/');
//	setcookie('Cam[biblioteca]','1',0,'/cam/');	
//	setcookie('Cam[id_pagina]','0',0,'/cam/');
//	setcookie('Cam[nivel]','0',0,'/cam/');
//	setcookie('Cam[debenhoy]','0',0,'/cam/');
}

	
function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
	
	return $ip; exit;
}	






if($funcion == "datosUser"){
	// $id_usuario, $accion;
	
	if($accion=="verUser"){
		$sql = "SELECT * FROM uni_users WHERE id_usuario LIKE '".$id_usuario."' ";
		echo $sql; exit;
	}
	
		
}



if($funcion == "esNeoPass"){
	// $id_usuario, $clave;	
	$sql1 = "DELETE FROM uni_users_temp WHERE id_usuario LIKE '".$id_usuario."' ";
	$res1 = $db->Execute($sql1) or die("ERROR en: $sql1." . $db->ErrorMsg());
	$afe1 = $db->Affected_Rows();
	
	if($afe1==1){
		$sql = "UPDATE uni_users SET pass = AES_ENCRYPT('".$clave."','genesis2022')
				WHERE id_usuario LIKE '".$id_usuario."' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows(); //echo $afe;
	
		if($afe == 0){$salida = "ERROR: No se actualizó la clave"; }
		if($afe > 1){$salida = "ERROR: Acualización mayor a 1"; }
		if($afe == 1){$salida = "SE GRABÓ LA NUEVA CLAVE"; }
	}else{
		$salida = "ERROR inténtelo más tarde"; 
	
	}		
	echo $salida;
}


if($funcion == "verificaTemporal"){	
	$mensaje = "<h2>Invalid Link</h2>
<p>The link is invalid/expired. Either you did not copy the correct link from the email, 
or you have already used the key in which case it is deactivated.</p>
<p><a href=\"https://www.allphptricks.com/forgot-password/index.php\"<br>Click here</a> to reset password.</p>";
	$curDate = date("Y-m-d H:i:s");
	$salida = 0;
	$sql = "SELECT c.id_usuario, c.apellido, c.nombre, c.usuario, c.email, t.expDate 
		    FROM uni_users AS c 
			LEFT JOIN uni_users_temp AS t ON c.id_usuario = t.id_usuario 
			WHERE c.id_usuario LIKE '".$id_usuario."' 
			AND c.email LIKE '".$email."' 
			AND t.clave LIKE '".$key."'  ";
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit; 
	if($can == 0){$salida = "Todo mal. No esta el link temporal"; }
	if($can > 1){$salida = "Todo mal. Más de un link temporal"; }
	if($can == 1){
		$apellido = $nombre = $usuario = $expDate = "";
		if(isset($res->fields['apellido'])){$apellido = $res->fields['apellido']; }		
		if(isset($res->fields['nombre'])){$nombre = $res->fields['nombre']; }
		if(isset($res->fields['usuario'])){$usuario = $res->fields['usuario']; }
		if(isset($res->fields['expDate'])){
			$expDate = $res->fields['expDate']; 
			if($expDate >= $curDate){
				$salida = '<div class="row">
								<div class="c20">&nbsp;</div>
								<div class="c40">'.$nombre." ".$apellido.'</div>
								<div class="c20">&nbsp;</div>
						   </div>
						   <div class="row">
								<div class="c20"><label>Usuario: </label></div>
								<div class="c40">'.$usuario.'</div>
								<div class="c20">&nbsp;</div>
						   </div>
						   <div class="row">
								<div class="c20"><label for="pass1">Ingresar nueva clave</label></div>
								<div class="c40"><input type="password" id="pass1" maxlength="15" required></div>
								<div class="c20">&nbsp;</div>
						   </div>
						   <div class="row">
							   <div class="c20"><label for="pass2">Reingresar nueva clave</label></div>
							   <div class="c40"><input type="password" id="pass2" maxlength="15" required></div>
							   <div class="c20">&nbsp;</div>
						   </div>
						   <div class="row">
							   <div class="c20">&nbsp;</div>
							   <div class="c40"><button onclick="esNeoPass(\''.$id_usuario.'\')">Reset Password</button></div>
							   <div class="c20">&nbsp;</div>
						   </div>'; 
			}else{$salida = $mensaje; }
		} // isset($res->fields['expDate']
		
	} // $can == 1
	echo $salida;
}




if($funcion=="esUsuario"){
	// $email; $accion
	$salida = "";
	if($accion == "veMail"){	
		$email = filter_var($email, FILTER_SANITIZE_EMAIL);
		$email = filter_var($email, FILTER_VALIDATE_EMAIL);
		$sql = "SELECT id_usuario FROM uni_users WHERE email LIKE '".$email."' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit; 
		if($can == 0){$salida = '<p class="msg">Usuario NO registrado con esa dirección de correo!</p>'; }
		if($can > 1){$salida = '<p class="msg">Email duplicado.</p>'; }
		if($can == 1){
			$idUser = ""; 
			if(isset($res->fields['id_usuario'])){$idUser = $res->fields['id_usuario']; }
			
			
			$expFormat = mktime(date("H"), date("i"), date("s"), date("m")  , date("d")+1, date("Y"));
			$expDate = date("Y-m-d H:i:s",$expFormat);
			$key = md5(2418*2+$email);
			$addKey = substr(md5(uniqid(rand(),1)),3,10);
			$key = $key . $addKey;
			
			$sql1 = "DELETE FROM uni_users_temp WHERE email LIKE '".$email."' ";
			$res1 = $db->Execute($sql1) or die("ERROR en: $sql1." . $db->ErrorMsg());
						
			$sql2 = "INSERT INTO uni_users_temp (id_usuario, email, clave, expDate) ";
			$sql2.= "VALUES ('$idUser', '$email', '$key', '$expDate')"; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
			$afe2 = $db->Affected_Rows(); //echo $afe2;	
			
			if($afe2 == 1){
				$host = 'mail.jus.mendoza.gov.ar';
				$subject = 'Nueva Clave de acceso';
				$mensaje = '<p>Estimado Usuario: </p>';
				$mensaje.= '<p>Por favor haga click en el siguiente enlace para renovar su Clave.</p>';
				$mensaje.= '<p>-------------------------------------------------------------</p>';
				$mensaje.= '<p><a href="http://www2.jus.mendoza.gov.ar/bib/interno/usuario/reset-password.php?id_usuario='.$idUser.'&key='.$key.'&email='.$email.'&action=reset" target="_blank">http://www2.jus.mendoza.gov.ar/bib/interno/usuario/reset-password.php?id_usuario='.$idUser.'&key='.$key.'&email='.$email.'&action=reset</a></p>';		
				$mensaje.= '<p>-------------------------------------------------------------</p>';
				$mensaje.= '<p>Puede copiar el enlace y pegarlo en su navegador.
				Este link expira, por razones de seguiridad, después de 24 hs.</p>';
				$mensaje.= '<p>Si usted no solicitó renovar la contraseña no es necesario efectuar ninguna acción. 
				Su clave no será modificada.</p>';   	
				$mensaje.= '<p>Gracias,</p>';
				$mensaje.= '<p>Biblioteca Martin Zapata</p>';
				$mensaje.= '<p>&nbsp;</p>';
				$mensaje = utf8_encode($mensaje);
										
				$mail = new PHPMailer();
				$mail->IsSMTP(); // iniciar validaciÃ³n por SMTP: 
				$mail->SMTPAuth = true; // True para que verifique autentificaciÃ³n de la cuenta 
				$mail->Host = $host; 
				$mail->Subject = $subject;
						
				$mail->Username = "biblioteca@jus.mendoza.gov.ar"; // Cuenta de e-mail 
				$mail->Password = "libros2015"; // Password 
				$mail->From = "biblioteca@jus.mendoza.gov.ar"; 
				$mail->FromName = "Biblioteca Martín Zapata"; 
				$mail->AddAddress($email); 

				$mail->WordWrap = 50; 
				$mail->IsHTML(true);   // Activar formato HTML
		
				$body = $mensaje;				
				$mail->Body = $body;
				 
				// Notificar al usuario estado del mensaje
				if(!$mail->Send()){ 
   					$enviado = '<p class="msg">ERROR al enviar correo</p>';
				}else{ 
					$enviado = '<p class="msg">Se ha enviado un correo a: <a href="mailto:'.$email.'"> '.$email.'</p>';
				}
				
				$salida.= $enviado;	
			} // $afe2 == 1				
		} // $can == 1		
	} // $accion == "veMail"

	echo utf8_encode($salida); exit;
}

?>
 