<?php
function enviarEspecial($e_body,$e_titulo){


//$body ='<meta charset="UTF-8">';
$body ='<meta http-equiv="content-type" content="text/html; charset=UTF-8">';
$body.= '<style>
*{padding:0; margin:0; background-color:#FFFFFF; }
body{background-color:#F9F9F9; }
#esBol .encabeza{font-size:22px; font-weight:bold; padding:10px 20px 10px 20px; color:#FF9900; margin:0; background-color:#f8f8f8; border-bottom:0px double #344A5E; }
.item{padding:10px 20px; border-bottom:1px dotted #344A5E; }
.item:last-child{border-bottom:0; }
.linea, .caratula{text-align:justify; }
.caratula{font-size:18px; font-weight:bold; text-align:justify; padding:10px 0; }
.enlace{text-align:right; padding:0px 0px; }
.voces{padding:10px 0; text-align:justify; }
.item div.voces div.sum{margin:10px 0 15px 0; }
.item div.eslink{text-align:right; padding-right:0px; }
a{color:#2980b9;}
a:hover{font-weight:bold; }
</style>';

$body.= '<div id="principal" style="width:90%; margin:5px auto; padding:0 30px;">
<div style="font-size:14px; text-align:center; padding:5px; display:block;">Si no puede ver correctamente este correo haga click <a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/mendoza.php" target="_blank" title="Boletin">aqu&iacute;</a></div>
<h1 style="padding:10px 20px 0px 20px; display:block; background-color:#34495e; color:#FFFFFF; ">BIBLIOTECA MART&Iacute;N ZAPATA</h1>
<h2 style="padding:5px 20px 10px 20px; display:block; background-color:#34495e; color:#FFFFFF; text-align:right;">'.$e_titulo.'</h2>';

$body.= '<div id="esBol" style="padding:5px 0px;">';
$body.= $e_body;
$body.= '</div><!--esBol-->';
$body.= '</div><!--principal-->';


require("class.phpmailer.php"); //Importamos la funci�n PHP class.phpmailer 
$mail = new PHPMailer(); 
//Luego tenemos que iniciar la validaci�n por SMTP: 
$mail->IsSMTP(); 
$mail->SMTPAuth = true; // True para que verifique autentificaci�n de la cuenta 
$mail->Host = 'mail.jus.mendoza.gov.ar'; 
//$mail->Subject = "BOLET�N ESPECIAL LABORAL  - ".date("d/m/Y",strtotime($fecha));
$mail->Subject = $e_titulo;
/* Prueba con mi correo */
$mail->Username = "aeluani@jus.mendoza.gov.ar"; // Cuenta de e-mail 
$mail->Password = "romynext"; // Password 
$mail->From = "aeluani@jus.mendoza.gov.ar"; 
$mail->FromName = "Amira Eluani"; 
$mail->AddAddress("aeluani@jus.mendoza.gov.ar","Amira Eluani"); 
//$mail->AddAddress("scarniello@jus.mendoza.gov.ar","Susana Carniello"); 
/* Correo Biblioteca */
/*
$mail->Username = "biblioteca@jus.mendoza.gov.ar"; // Cuenta de e-mail 
$mail->Password = "libros2015"; // Password 
$mail->From = "biblioteca@jus.mendoza.gov.ar"; 
$mail->FromName = "Biblioteca Mart�n Zapata"; 
$mail->AddAddress("biblioteca@jus.mendoza.gov.ar","Biblioteca Mart�n Zapata"); 
*/
//////////////////////////////////////////////////////////////////////////////////////

$mail->WordWrap = 50; 
$mail->IsHTML(true);   // Activamos el formato HTML

$mail->Body = $body; 
// Notificamos al usuario del estado del mensaje 

if(!$mail->Send()){return 0; } 
else{return 1; } 


}

?>