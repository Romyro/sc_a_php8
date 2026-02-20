<?php
require_once("src/PHPMailer.php");
/*require_once("src/SMTP.php");
require_once("src/Exception.php");*/
// Activar o desactivar excepciones mediante variable
echo "hola"; exit;
/*$debug = true;

try {
    // Crear instancia de la clase PHPMailer
    $mail = new PHPMailer($debug);
    if ($debug) {
        // Genera un registro detallado
        $mail->SMTPDebug = SMTP::DEBUG_SERVER; 
    }
    // Autentificación con SMTP
    $mail->isSMTP();
    $mail->SMTPAuth = true;
    // Login
    $mail->Host = "smtp.jus.mendoza.gov.ar";
    $mail->Port = 587;
    $mail->Username = "biblioteca@jus.mendoza.gov.ar";
    $mail->Password = "Libros2015";
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->setFrom('biblioteca@jus.mendoza.gov.ar', 'name');
    $mail->addAddress('aeluani@jus.mendoza.gov.ar', 'Yo');
    //$mail->addAttachment("/home/user/Escritorio/imagendeejemplo.png", "imagendeejemplo.png");
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';
    $mail->isHTML(true);
    $mail->Subject = 'Asunto de tu correo';
    $mail->Body = 'El contenido de tu correo en HTML. Los elementos en <b>negrita</b> también están permitidos.';
    $mail->AltBody = 'Texto como elemento de texto simple';
    $mail->send();
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: ".$e->getMessage();
}*/
?>
<?php
/*
  require_once ("class.phpmailer.php");
  $Correo = new PHPMailer();
  $Correo->SMTPDebug = 3;    
  $Correo->IsSMTP();
  $Correo->SMTPAuth = true;
  $Correo->SMTPSecure = "tsl";
  $Correo->Host = "smtp.jus.mendoza.gov.ar";
  $Correo->Port = 587;
  
  //$Correo->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
  $Correo->Username = "biblioteca@jus.mendoza.gov.ar";
  $Correo->Password = "Libros2015";
  $Correo->SetFrom('biblioteca@jus.mendoza.gov.ar','De Yo');
  $Correo->FromName = "From";
  $Correo->AddAddress("aeluani@jus.mendoza.gov.ar");
  $Correo->Subject = "Prueba con PHPMailer";
  $Correo->Body = "<H3>Bienvenido! Esto Funciona!</H3>";
  $Correo->IsHTML (true);
  if (!$Correo->Send())
  {
    echo "Error: $Correo->ErrorInfo";
  }
  else
  {
    echo "¡Mensaje enviado!";
  }
  */
?>
