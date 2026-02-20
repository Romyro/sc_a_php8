<?php 
error_reporting(E_ALL);

include "../../../Connections/bibli.php";
//echo $_GET['ruta']; exit;
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Register</title>
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
        <link rel="stylesheet" href="style.css">
	</head>
	<body>
		<div class="register">
			<h1>Registro</h1>
			<form action="register.php" method="post" autocomplete="off">
            
                <div class="input-container">
                  <i class="fa fa-user icon"></i>
                  <input type="text" name="username" placeholder="Usuario" id="username"  class="input-field" required>
                </div>
                
                <div class="input-container">
                	<i class="fas fa-lock icon"></i>
                    <input type="password" name="password" placeholder="Password" id="password" class="input-field" required>
                </div>
                
                <div class="input-container">
                	<i class="fas fa-envelope icon"></i>
                    <input type="email" name="email" placeholder="Email" id="email" class="input-field" required>
                </div>
             
             
				
                <button type="submit" class="btn">Registrar</button>
				<input type="hidden" name="ruta" value="<?php echo $_GET["ruta"]?>">
			</form>
		</div>
        
<?php

$con = mysqli_connect("$hostname", "$username", "$password", "$database"); 
if (mysqli_connect_errno()) {exit('ERROR al conectar MySQL: ' . mysqli_connect_error()); }

// Now we check if the data was submitted, isset() function will check if the data exists.
if (!isset($_POST['username'], $_POST['password'], $_POST['email'])) {
	// Could not get the data that should have been sent.
	exit('Completar datos de registro!');
}
// Make sure the submitted registration values are not empty.
if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['email'])) {
	// One or more values are empty.
	exit('Completar datos de registro');
}

if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
	exit('Email invalido!');
}

if (preg_match('/^[a-zA-Z0-9]+$/', $_POST['username']) == 0) {
    exit('Username is not valid!');
}

if (strlen($_POST['password']) > 20 || strlen($_POST['password']) < 5) {
	exit('Password must be between 5 and 20 characters long!');
}

// We need to check if the account with that username exists.
if ($stmt = $con->prepare('SELECT id_usuario, clave FROM jur_users WHERE usuario = ?')) {
	
	// Bind parameters (s = string, i = int, b = blob, etc), hash the password using the PHP password_hash function.
	$stmt->bind_param('s', $_POST['username']);
	$stmt->execute();
	$stmt->store_result();
	// Store the result so we can check if the account exists in the database.
	if ($stmt->num_rows > 0) {
		// Username already exists
		echo 'Usuario existente, por favor elija otro!';
	} else {
		// Username doesnt exists, insert new account
		if ($stmt = $con->prepare('INSERT INTO jur_users (usuario, clave, email, activa) VALUES (?, ?, ?, ?)')) {
			// We do not want to expose passwords in our database, so hash the password and use password_verify when a user logs in.
			//$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
			$uniqid = uniqid();
			$stmt->bind_param('ssss', $_POST['username'], $_POST['password'], $_POST['email'], $uniqid);

			$stmt->execute();
			//echo 'You have successfully registered, you can now login!';
			$activate_link = $_POST['ruta'] . 'activate.php?email=' . $_POST['email'] . '&code=' . $uniqid;
			//echo $activate_link; exit;
			$message = '<p>Please click the following link to activate your account: <a href="' . $activate_link . '">' . $activate_link . '</a></p>';
			
			
			require('class.phpmailer.php');
			
				$host = 'mail.jus.mendoza.gov.ar';
				$subject = 'Nueva Clave de acceso';
				/*$mensaje = '<p>Estimado Usuario: </p>';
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
				$mensaje.= '<p>&nbsp;</p>';*/
				$mensaje = utf8_encode($message);
										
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
   					exit('<p class="msg">ERROR al enviar correo</p>');
				}else{ 
					exit('<p class="msg">Se ha enviado un correo a: <a href="mailto:'.$email.'"> '.$email.'</p>');
				}
				
			/*$from = 'noreply@jus.mendoza.gov.ar';
			$subject = 'Requerimiento de activación de cuenta';
			$mail = new PHPMailer();
			$mail->IsSMTP(); // iniciar validaciÃ³n por SMTP: 
			$mail->SMTPAuth = true; // True para que verifique autentificaciÃ³n de la cuenta 
			$mail->Host = $from; 
			$mail->Subject = $subject;
			$mail->Body = $message;
			$mail->Username = "biblioteca@jus.mendoza.gov.ar"; // Cuenta de e-mail 
			$mail->Password = "libros2015"; // Password 
			$mail->From = "biblioteca@jus.mendoza.gov.ar"; 
			$mail->FromName = "Biblioteca Martín Zapata"; 
			$mail->AddAddress($_POST['email']); 
			
			$mail->WordWrap = 50; 
			$mail->IsHTML(true);   // Activar formato HTML
			
			if(!$mail->Send()){ 
   					exit('<p class="msg">ERROR al enviar correo</p>');
				}else{ 
					exit('<p class="msg">Se ha enviado un correo a: <a href="mailto:'.$_POST['email'].'"> '.$_POST['email'].'</p>');
				}
			*/
			//$headers = 'From: ' . $from . "\r\n" . 'Reply-To: ' . $from . "\r\n" . 'X-Mailer: PHP/' . phpversion() . 
				//		"\r\n" . 'MIME-Version: 1.0' . "\r\n" . 'Content-Type: text/html; charset=UTF-8' . "\r\n";
			// Update the activation variable below
			//$activate_link = $_POST['ruta'] . 'activate.php?email=' . $_POST['email'] . '&code=' . $uniqid;
			//echo $activate_link; exit;
			//$message = '<p>Please click the following link to activate your account: <a href="' . $activate_link . '">' . $activate_link . '</a></p>';
			
			
			//mail($_POST['email'], $subject, $message, $headers);
			//echo 'Please check your email to activate your account!';
			
			
		} else {
			// Something is wrong with the sql statement, check to make sure accounts table exists with all 3 fields.
			echo 'Could not prepare statement!';
		}
	}
	$stmt->close();
} else {
	// Something is wrong with the sql statement, check to make sure accounts table exists with all 3 fields.
	echo 'Could not prepare statement!';
}
$con->close();
?>
	</body>
</html>