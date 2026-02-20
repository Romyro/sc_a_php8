<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
if ( isset($_SESSION['Base[cargar]']) && $_SESSION['Base[cargar]'] == 1 && isset($_SESSION['Base[usuario]']) && $_SESSION['Base[usuario]'] != "" ){
	header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/basico/nuevo.php");
	exit;
}
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" > 
  	<link href="css/modal.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.0.0/crypto-js.min.js"></script> -->
    <script src="funciones/validar.js"></script>
 	
	<title>Acceso</title>
	
<style>
	.row::after{content: ""; display: table; clear: both; }
	.cen {text-align:center; }
	.der {text-align:right; }
</style>
	
</head>


<body id="esbody">

<div id="modal_acceso" class="modal">  
	
    <!-- Modal content -->
    <div class="modal-content">
    	<div class="modal-top"><span class="modal-close" onClick="cierraReset()">&times;</span></div>
    	
        <div id="datosUser">
            <h2>Datos de Usuario</h2>                
            <div class="input-container">
            	<i class="fa fa-user icon"></i>
            	<input class="input-field" type="text" placeholder="Usuario" name="uname" id="uname" required>
            </div>                
            <div class="input-container">
            	<i class="fa fa-key icon"></i>
           		<input class="input-field" type="password" placeholder="Clave" name="psw" id="psw" required>
            </div>                
            <div class="input-container">
            	<label><input type="checkbox" onclick="verPass()"> Ver Clave</label>
            </div>
            <div class="row">
            	<div class="c100 cen"><button type="button" onclick="validarUser()">Ingresar</button></div>
            </div>                                  
            <div class="row"  style="background-color:#f1f1f1; padding:20px 16px;">
            	<div class="c50" id="userMsg"></div>
            	<div class="c50 der">
                	<span class="psw">Olvidó su <a href="#" onClick="resetPass()">clave?</a></span>
                </div>
            </div>            
    	</div><!-- id="datosUser"-->
        
        
        <div id="esReset">            	
            <h2>Ingresar Correo Electrónico</h2>
            <div class="input-container">
            	<i class="fa fa-envelope icon"></i>
           		<input class="input-field" type="text" placeholder="usuario@email.com" name="email" id="email">
            </div>                         		
            <button onclick='resetearPassword()'>Reset Password</button>                
            <div class="row"  style="background-color:#f1f1f1; padding:20px 16px;">
            	<div id="correoClave"></div>	
            </div>        		
        </div><!-- id="esReset"-->
                
    </div><!--class="modal-content"-->

</div><!--id="modal_acceso"-->

 


<?php
?>








</body>
</html>
