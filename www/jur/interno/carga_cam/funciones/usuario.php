<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
require('class.phpmailer.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>

<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
}  //exit;
?>

<?php


if($funcion=="emailResetear"){
	// $email; $accion
	$salida = "";

	
	$email = filter_var($email, FILTER_SANITIZE_EMAIL);
	$email = filter_var($email, FILTER_VALIDATE_EMAIL);
	$sql = "SELECT id_usuario FROM cam_usuarios WHERE email LIKE '".$email."' "; 
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); 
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
		
		$sql1 = "DELETE FROM cam_usuarios_temp WHERE email LIKE '".$email."' ";
		$res1 = $db->Execute($sql1) or die("ERROR en: $sql1." . $db->ErrorMsg());
					
		$sql2 = "INSERT INTO cam_usuarios_temp (id_usuario, email, clave, expDate) ";
		$sql2.= "VALUES ('$idUser', '$email', '$key', '$expDate')"; //echo $sql2; exit;
		$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
		$afe2 = $db->Affected_Rows(); //echo $afe2;	
		
		if($afe2 == 1){
			$host = 'mail.jus.mendoza.gov.ar';
			$subject = 'Nueva Clave de acceso';
			$mensaje = '<p>Estimado Usuario: </p>';
			$mensaje.= '<p>Por favor haga click en el siguiente enlace para renovar su Clave.</p>';
			$mensaje.= '<p>-------------------------------------------------------------</p>';
			$mensaje.= '<p><a href="https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_cam/reset-password.php?id_usuario='.$idUser.'&key='.$key.'&email='.$email.'&action=reset" target="_blank">https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_cam/reset-password.php?id_usuario='.$idUser.'&key='.$key.'&email='.$email.'&action=reset</a></p>';		
			$mensaje.= '<p>-------------------------------------------------------------</p>';
			$mensaje.= '<p>Puede copiar el enlace y pegarlo en su navegador.
			Este link expira, por razones de seguiridad, después de 24 hs.</p>';
			$mensaje.= '<p>Si usted no solicitó renovar la contraseña no es necesario efectuar ninguna acción. 
			Su clave no será modificada.</p>';   	
			$mensaje.= '<p>Gracias,</p>';
			//$mensaje.= '<p>Biblioteca Martin Zapata</p>';
			$mensaje.= '<p>&nbsp;</p>';
			$mensaje = utf8_encode($mensaje);
									
			$mail = new PHPMailer();
			$mail->IsSMTP(); // iniciar validación por SMTP: 
			$mail->SMTPAuth = true; // True para que verifique autentificación de la cuenta 
			$mail->Host = $host; 
			$mail->Subject = $subject;
					
			$mail->Username = "jurisprudencia@jus.mendoza.gov.ar"; // Cuenta de e-mail 
			$mail->Password = "Libros1980"; // Password 
			$mail->From = "jurisprudencia@jus.mendoza.gov.ar"; 
			$mail->FromName = "Jurisprudencia"; 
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
			echo $enviado; exit;
			$salida.= $enviado;	
		} // $afe2 == 1				
	} // $can == 1		


	echo utf8_encode($salida); exit;
}

/*
if($funcion == "datosUser"){
// $id_usuario, $accion;

if($accion=="verUser"){
	$sql = "SELECT * FROM uni_users WHERE id_usuario LIKE '".$id_usuario."' ";
	echo $sql; exit;
}		
}
*/

if($funcion == "esNeoPass"){
	// $id_usuario, $clave;	
	$sql1 = "DELETE FROM cam_usuarios_temp WHERE id_usuario LIKE '".$id_usuario."' ";
	$res1 = $db->Execute($sql1) or die("ERROR en: $sql1." . $db->ErrorMsg());
	$afe1 = $db->Affected_Rows();
	
	$salida = '<div class="grilla">';
	
		if($afe1==1){
			$sql = "UPDATE cam_usuarios SET pass = AES_ENCRYPT('".$clave."','genesis_de_claves')
					WHERE id_usuario LIKE '".$id_usuario."' ";
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$afe = $db->Affected_Rows(); //echo $afe;
			
			if($afe == 0){$salida.= "<p>ERROR: No se actualizó la clave</p>"; }
			if($afe > 1){$salida.= "<p>ERROR: Acualización mayor a 1</p>"; }
			if($afe == 1){
				$salida.= "<p>SE GRABÓ LA NUEVA CLAVE</p>"; 
			}
		} else{
			$salida.= "<p>ERROR inténtelo más tarde</p>"; 	
		}		
		
		$salida.= ' &nbsp; ';
  		//$salida.= '<button onclick="manejarVentanas()">Salir</button>';
  		$salida.= '<a href="https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_cam/index_cam.php" target="_self">Salir</a>';
	
	$salida.= '</div>';	
	echo utf8_encode($salida);
}


if($funcion == "verificaTemporal"){	
	
	$mensaje = '<h2>Enlace erróneo</h2>';
	$mensaje.= '<p>El enlace es inválido o ha expirado o no copió el enlace correcto del correo electrónico,
o ya ha utilizado la clave en cuyo caso está desactivada.</p>';
	$mensaje.= '<a href="https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_cam/index_cam.php" target="_self">Salir</a>';	

	
	$curDate = date("Y-m-d H:i:s");
	$salida = 0;
	$sql = "SELECT o.id_usuario, o.tribunal, o.apellido, o.nombre, o.usuario, o.nivel,  
			o.email, o.admin, t.clave, t.expDate   
		    FROM cam_usuarios AS o
			LEFT JOIN cam_usuarios_temp AS t ON o.id_usuario = t.id_usuario 
			WHERE o.id_usuario LIKE '".$id_usuario."' 
			AND o.email LIKE '".$email."' 
			AND t.clave LIKE '".$key."'  "; 
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $sql."<br>".$can; exit; 
	
	if($can == 1){
		$apellido = $nombre = $usuario = $expDate = "";
		if(isset($res->fields['apellido'])){$apellido = $res->fields['apellido']; }		
		if(isset($res->fields['nombre'])){$nombre = $res->fields['nombre']; }
		if(isset($res->fields['usuario'])){$usuario = $res->fields['usuario']; }
		if(isset($res->fields['expDate'])){$expDate = $res->fields['expDate']; } //echo $curDate."<br>".$expDate; exit;
			//$expDate = $res->fields['expDate']; 
		if( strtotime($expDate) >= strtotime($curDate) ) {
			$salida = '<div class="grilla">';
			$salida.= '<h2>'.$nombre." ".$apellido.'</h2>';
			$salida.= '<div class="row">
							<div class="c20 der"><span class="eti">Usuario</span></div>
							<div class="c70">'.$usuario.'</div>
							<div class="c10">&nbsp;</div>
						</div>';
							   
			$salida.= '<div class="row">								
							<div class="c20 der"><label for="pass1" class="eti">Ingresar nueva clave</label></div>
							<div class="c70"><input type="password" id="pass1" maxlength="15" required><input type="checkbox" onclick="ver_clave(\'pass1\')">Ver Clave</div>
							<div class="c10"></div>
					   </div>';
							   
			$salida.= '<div class="row">
							<div class="c20 der"><label for="pass2" class="eti">Reingresar nueva clave</label></div>
							<div class="c70"><input type="password" id="pass2" maxlength="15" required"><input type="checkbox" onclick="ver_clave(\'pass2\')">Ver Clave</div>
							<div class="c10">&nbsp;</div>
					   </div>';
							   
			$salida.= '<div class="row">
							<div class="c20">&nbsp;</div>
							<div class="c70"><a href="#" onclick="esNeoPass(\''.$id_usuario.'\')">Cambiar Clave</a></div>
							<div class="c10">&nbsp;</div>
					   </div>'; 
							   
			$salida.= '<div class="row">
							<div class="c20">&nbsp;</div>
							<div class="c70"><a href="https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_cam/index_cam.php" target="_self">Salir</a></div>
							<div class="c10">&nbsp;</div>
					   </div>';
			
			$salida.= '</div>';
			
		} else { //strtotime($expDate) >= strtotime($curDate)
				$salida = $mensaje; 
				
		} // strtotime($expDate) >= strtotime($curDate)
		
		
	} else { $salida = '<div class="grilla">'.$mensaje.'</div>'; }// $can == 1
	
	echo utf8_encode($salida);
}





?>
