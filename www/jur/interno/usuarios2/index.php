<?php
session_start();
// Verificar si ya hay una sesión activa
if (isset($_SESSION['jur_usuario'])) {
    // Redirigir al usuario a la página de inicio
   // header("Location: https://www2.jus.mendoza.gov.ar/jur/interno/cargar/cargar.php");
   // exit();
}
include('../cargar/funciones/ip.php');
$ip = getRealIpAddr();
if ( $ip === "" ) {
	echo 'ERROR: usuario no autorizado!'; 
	exit;
}
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Login</title>
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
        <link rel="stylesheet" href="style.css">
	</head>
	<body>
		<div class="login">
			<h1>Login</h1>
			<form action="authenticate.php" method="post">
            	<label for="ip">
					<i class="fas fa-user"></i>
				</label>
                
				<input type="text" name="ip" id="ip" readonly required value="<?php echo $ip; ?>">
				<label for="username">
					<i class="fas fa-user"></i>
				</label>
				<input type="text" name="username" placeholder="Usuario" id="username" required>
				<label for="password">
					<i class="fas fa-lock"></i>
				</label>
				<input type="password" name="password" placeholder="Password" id="password" required>
				<input type="submit" value="Login">
                <!--<input type="button" value="Registrar" onClick="irRegistro();">-->
			</form>
		</div>
	</body>
</html>