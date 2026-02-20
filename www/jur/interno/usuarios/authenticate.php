<?php error_reporting(E_ALL);
session_start();
include "../../../Connections/bibli.php";
$encripta = "genesis_de_claves";
$db = mysqli_connect("$hostname", "$username", "$password", "$database"); 
if (mysqli_connect_errno()) {exit('ERROR al conectar MySQL: ' . mysqli_connect_error()); }
if (!$db) {
    printf("Falló la conexión: %s\n", mysqli_connect_error());
    exit();
}
// Now we check if the data from the login form was submitted, isset() will check if the data exists.
// ENCRIPTAR CLAVES
//$sql = 'SELECT id_usuario, tribunal, apellido, nombre, usuario, nivel, clave, email, pass FROM jurisp_users'; 
//if ($stmt = $db->prepare($sql)) {	
//
//	$stmt->execute(); 
//	$stmt->store_result();
//
//	if ($stmt->num_rows > 0) { //  //exit;
// 		
//		$stmt->bind_result($id_usuario, $tribunal, $apellido, $nombre, $usuario, $nivel, $clave, $email, $pass);
//		
//		 while ($stmt->fetch()) {
//			 printf("%s %s\n %s\n %s\n %s\n %s\n %s\n %s\n %s\n", $id_usuario, $tribunal, $apellido, $nombre, $usuario, $nivel, $clave, $email, $pass);
//    	
//    		 echo "<br>";
//			
//			/* $sql2 = "UPDATE jurisp_users SET pass = AES_ENCRYPT('".$clave."','".$encripta."') WHERE id_usuario LIKE '".$id_usuario."' ";
//			 echo $sql2."<br><br>";			
//			 $stmt2= $db->prepare($sql2);
//			 $stmt2->execute();*/
//    	}
//		
//		
//	}
//	$stmt->close();
//}
//exit;
if ( !isset($_POST['username'], $_POST['password'], $_POST['ip']) ) { exit('Please fill both the username and password fields!'); }

session_set_cookie_params(21600); // 6 horas en segundos

$sql = 'SELECT id_usuario, tribunal, apellido, nombre, usuario, nivel, clave, 
		email, AES_DECRYPT(pass, "'.$encripta.'"), admin FROM jurisp_users WHERE usuario = ?'; //echo $sql."<br>"; //exit;
if ($stmt = $db->prepare($sql)) {	
	// Bind parameters (s = string, i = int, b = blob, etc), in our case the username is a string so we use "s"
	$stmt->bind_param('s', $_POST['username']);
	$stmt->execute();
	// echo $stmt->num_rows; exit;
	// Store the result so we can check if the account exists in the database.
	$stmt->store_result();
	if ($stmt->num_rows > 0) { 
 
		$stmt->bind_result($id_usuario, $tribunal, $apellido, $nombre, $usuario, $nivel, $clave, $email, $pass, $admin);
		
		$stmt->fetch();
		// Account exists, now we verify the password.
		// Note: remember to use password_hash in your registration file to store the hashed passwords.
		//printf("%s %s\n %s\n %s\n %s\n %s\n %s\n %s\n %s\n %s\n", $id_usuario, $tribunal, $apellido, $nombre, $usuario, $nivel, $clave, $email, $pass, $admin);
    	//exit;
		if ($_POST['password'] === $pass) { 
		
			if (!isset($_SESSION['jur_cargar'])) { $_SESSION['jur_cargar'] = true;	}
			else{$_SESSION['jur_cargar'] = true;}				
			
			if ( $id_usuario > 0 ) { $_SESSION['jur_idU'] = $id_usuario; }
			else { /// error grave
			}									
			if ( $tribunal != "" ) { $_SESSION['jur_tribunal'] = $tribunal; }
			else { /// error grave
			}			
			if ( $apellido != "" ) { $_SESSION['jur_apellido'] = $apellido; }
			else { /// error leve
			}			
			if ( $nombre != "" ) { $_SESSION['jur_nombre'] = $nombre; }
			else { /// error leve
			}			
			if ( $usuario != "" ) { $_SESSION['jur_usuario'] = $usuario; }
			else { /// error grave
			}			
			if ( $email != "" ) { $_SESSION['jur_email'] = $email; }
			else { /// error leve
			}
			if ( $admin != "" ) { $_SESSION['jur_admin'] = $admin; }
			else { /// error leve
			}
			$_SESSION['jur_ip'] = $_POST['ip'];
			
			//print_r($_SESSION); exit;//print_r($_SESSION); exit;
			//echo $admin.' '. gettype($admin);// exit;
			if($admin == 0 ){header("Location: https://www2.jus.mendoza.gov.ar/jur/interno/cargar/cargar.php"); }
			if($admin == 1 ){header("Location: https://www2.jus.mendoza.gov.ar/jur/interno/administrar/subir.php");}
			
		} else {
			// Incorrect password
			echo 'ERROR: usuario y/o clave incorrecto!';
		}
	} else {
		// Incorrect username
		echo 'ERROR: usuario y/o clave incorrecto!';
	}
	$stmt->close();
}
?>



