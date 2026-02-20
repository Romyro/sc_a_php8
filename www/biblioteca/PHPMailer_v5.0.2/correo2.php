<?php 
require("class.phpmailer.php"); //Importamos la función PHP class.phpmailer 
 
$mail = new PHPMailer(); 
 
Luego tenemos que iniciar la validación por SMTP: 
$mail->IsSMTP(); 
$mail->SMTPAuth = true; // True para que verifique autentificación de la cuenta 
$mail->Username = "aeluani@jus.mendoza.gov.ar"; // Cuenta de e-mail 
$mail->Password = "romynext"; // Password 
 
 
$mail->Host = "localhost"; 
$mail->From = "aeluani@jus.mendoza.gov.ar"; 
$mail->FromName = "Amira Eluani"; 
$mail->Subject = "Asunto"; 
$mail->AddAddress("roeluani@gmail.com","Romy Eluani"); 
 
$mail->WordWrap = 50; 
 
$body  = "Hola, este es un…"; 
$body .= "<font color='red'> mensaje de prueba</font>"; 
 
$mail->Body = $body; 
 //  $mail->AddAttachment('images/phpmailer.gif');      // attachment
  $mail->AddAttachment('/ejemplos/afiche.png'); 
  //$mail->AddAttachment('images/phpmailer_mini.gif'); // attachment
$mail->Send(); 
 
 
// Notificamos al usuario del estado del mensaje 
 
if(!$mail->Send()){ 
   echo "No se pudo enviar el Mensaje."; 
}else{ 
   echo "Mensaje enviado"; 
} 
 
?> 