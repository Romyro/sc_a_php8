<?php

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
?>
