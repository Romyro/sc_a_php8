<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("funciones/sessions.php");
////print_r($_SESSION);
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    <link href="css/base.css" rel="stylesheet">
    <link href="css/header.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    
	<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="funciones/header.js"></script>
   
 	
	<title>Perfil</title>
	
<style>

.content { 
	width: 90%;
	margin: 20px auto;
	padding: 30px;
	box-shadow: 0 5px 8px 0 rgba(0, 0, 0, 0.2), 0 9px 26px 0 rgba(0, 0, 0, 0.19);
	border-radius: 5px;
	background-color: #FFFFFF;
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
   
    
   
    <div class="content">
    	<h1><?php echo $_SESSION['SC[nombre]']." ". $_SESSION['SC[apellido]']; ?></h1>
       
        <p>Información registrada en tu cuenta</p>
        
        <div class="datos">
            <div class="row linea">
                <div class="c10 der"><span class="eti">Usuario:</span></div>
                <div class="c90"><?php echo $_SESSION['SC[usuario]']; ?></div>     	
            </div>
            
            <div class="row linea">
                <div class="c10 der"><span class="eti">Email:</span></div>
                <div class="c90"><a href='<?php echo $_SESSION["SC[email]"]; ?>'><?php echo $_SESSION['SC[email]']; ?></a></div>     	
            </div>
        </div>
   </div>
   
<script>
	
	
$(window).on('load', function() {
    $('#menu_perfil').addClass('active');
});


</script>

</body>

</html>