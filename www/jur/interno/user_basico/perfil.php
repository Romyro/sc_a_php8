<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
if ( !isset($_SESSION['Base[cargar]']) || !isset($_SESSION['Base[usuario]']) || !isset($_SESSION['Base[idU]']) ) {
	// Redirigir a la página de inicio de sesión
	header("Location: http://wwwjuri.jus.mendoza.gov.ar/jur/interno/user_basico/index.php");
	exit; // Asegura que el script se detenga después de la redirección
}
header('Content-Type: text/html; charset=UTF-8');
//include("../user_basico/funciones/sessions.php");
//print_r($_SESSION); //exit;
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" > 
  	<link href="css/grilla.css" rel="stylesheet">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
   
 	
	<title>Perfil</title>
	
<style>
/*	.row::after{content: ""; display: table; clear: both; }
	.cen {text-align:center; }
	.der {text-align:right; }
	.navtop { background-color: #00008b; }
	
*/	


* {
	margin: 0;
	padding: 0;
	box-sizing: border-box;
	font-family: Arial, Helvetica, sans-serif;
	/*font-size:16px;*/
}

body {
  margin: 0;
  font-family: Arial, Helvetica, sans-serif;
}


/* Style the header with a grey background and some padding */
.header {
  overflow: hidden;
  background-color: #f1f1f1;
  padding: 20px 10px;
}

/* Style the header links */
.header a {
  float: left;
  color: black;
  text-align: center;
  padding: 12px;
  text-decoration: none;
  font-size: 18px;
  line-height: 25px;
  border-radius: 4px;
}

/* Style the logo link (notice that we set the same value of line-height and font-size to prevent the header to increase when the font gets bigger */
.header a.logo {
  font-size: 25px;
  font-weight: bold;
}

/* Change the background color on mouse-over */
.header a:hover {
  background-color: #ddd;
  color: black;
}

.header a.logo:hover {
	background-color: inherit !important;
	color: inherit !important;
	cursor: default !important; 
}

/* Style the active/current link*/
.header a.active {
  background-color: dodgerblue;
  color: white;
}

/* Float the link section to the right */
.header-right {
  float: right;
}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}


.der { text-align:right; }
.cen { text-align:center; }
.izq { text-align:left; }


/* Add media queries for responsiveness - when the screen is 500px wide or less, stack the links on top of each other */
@media screen and (max-width: 500px) {
  .header a {
    float: none;
    display: block;
    text-align: left;
  }
  .header-right {
    float: none;
  }
}
	
.content { 
	width: 90%;
	margin: 20px auto;
	padding: 30px;
	box-shadow: 0 5px 8px 0 rgba(0, 0, 0, 0.2), 0 9px 26px 0 rgba(0, 0, 0, 0.19);
	border-radius: 5px;
}

h1 {
	display:block;
	text-align:center;
	padding: 20px 30px;
	margin: 5px 0 20px 0;
	border-bottom: 1px solid #000000;
}

p { margin:10px 20px; }

.datos {
	padding:10px 20px;
}
	
.linea {
	padding:5px 0;
	margin: 5px 0;
	border-bottom: 1px solid #CCC; 
}

.eti { 
	padding-right: 10px;
	font-weight: bold;
	color: #666; 
	font-size: 14px;
}
</style>
	
</head>


<body id="esbody">

    <div class="header">
        <a href="#default" class="logo">USUARIO</a>
        <div class="header-right">        
            <a href="https://wwwjuri.jus.mendoza.gov.ar/jur/interno/basico/nuevo.php">Cargar</a>
            <a class="active" href="#about"><i class="fa-solid fa-user"></i> <?php echo $_SESSION['Base[usuario]']; ?></a>
            <a href="#" id="logoutBtn" onClick="logout_fuera()"><i class="fa-solid fa-right-from-bracket"></i> Salir</a>
        </div>
    </div> 
   
    
   
    <div class="content">
    	<h1><?php echo utf8_encode($_SESSION['Base[nombre]'])." ". utf8_encode($_SESSION['Base[apellido]']); ?></h1>
       
        <p>Información registrada en tu cuenta</p>
        
        <div class="datos">
            <div class="row linea">
                <div class="c10 der"><span class="eti">Usuario:</span></div>
                <div class="c90"><?php echo $_SESSION['Base[usuario]']; ?></div>     	
            </div>
            
            <div class="row linea">
                <div class="c10 der"><span class="eti">Email:</span></div>
                <div class="c90"><a href='<?php echo $_SESSION["Base[email]"]; ?>'><?php echo $_SESSION['Base[email]']; ?></a></div>     	
            </div>
        </div>
   </div>
   
<script>

function logout_fuera(){
	 $.ajax({
			data: 'funcion=logout',
            //url: '../../interno/user_basico/funciones/logout.php',
			url: 'funciones/logout.php',
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('Sesión cerrada correctamente.');
                    // Redireccionar a la página de inicio, por ejemplo
                    window.location.href = 'https://wwwjuri.jus.mendoza.gov.ar/jur/interno/basico/nuevo.php';
                } else {
                    alert('Hubo un problema al cerrar la sesión.');
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
   
}
</script>

</body>

</html>