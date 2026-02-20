<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
/*require '../../../bib/interno/funciones/pie.php';
require '../../../bib/interno/funciones/sesion.php';
setcookie('Bib[id_pagina]','0',0,'/bib/');*/
$duracion = 18000;	
$_SESSION['duracion'] = $duracion;	
if(!isset($_SESSION['id_usuario'])){$_SESSION['id_usuario'] = ""; }		
if(!isset($_SESSION['tribunal'])){$_SESSION['tribunal'] = ""; }
//if(!isset($_SESSION['uname'])){$_SESSION['uname'] = ""; }
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="../../../fuentes/awesome/css/all.min.css" rel="stylesheet">	
<link href="../../../bib/interno/css/base.css" rel="stylesheet"> 
<link href="../../../bib/interno/css/grilla.css" rel="stylesheet"> 
<link href="../../../bib/interno/css/modal.css" rel="stylesheet"> 

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="funciones/registrar.js"></script>
<!--<script language="javascript" type="text/javascript" src="../../../bib/interno/funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="../../../bib/interno/funciones/basicas.js"></script>
<script language="javascript" type="text/javascript" src="../../../bib/interno/usuario/funciones/usuario.js"></script>-->
<title>Inicio</title>


<style>

</style>
</head>

<body id="esbody">
<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>
	
<div class="header row" ><a href="#"><img class="imagen" src="../../../bib/interno/consulta/images/logo_biblio.png"></a></div>

<div id="navbar">
	<div id="menuH"></div>     
    <div class="dropdown derecha">
        <button id="lUser" class="dropbtn" ><i class="fas fa-user"></i> Registrarse</button>  		
        <div class="dropdown-content" id="elUser"></div>
    </div>       
</div><!-- id="navbar"-->

<div id="content" class="content">			  
    
    <ul class="breadcrumb">
        <li><a href="http://www2.jus.mendoza.gov.ar/bib/interno/index.php">Biblioteca</a></li>
        <li>Inicio</li>
    </ul>


    
<div id="id01" class="modal">  
	<div class="modal-content">
        <div class="imgcontainer">
          <span onclick="document.getElementById('id01').style.display='none'" class="close" title="Cerrar">&times;</span>     
        </div>
        
        <div class="container">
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
                <div class="input-container"><label><input type="checkbox" onclick="verPass()"> Ver Clave</label></div>
                <button type="button" class="btn" onclick="validarUser()">Ingresar</button>                
                <div class="row"  style="background-color:#f1f1f1; padding:20px 16px;">
      				<div class="c50" id="userMsg"></div>
        			<div class="c50 der"><span class="psw">Olvidó su <a href="#" onClick="resetPass()">clave?</a></span></div>
    			</div>            
            </div><!-- id="datosUser"-->
                        
            <div id="esReset">            	
            	<h2>Ingresar Correo Electrónico</h2>
            	<div class="input-container">
          			<i class="fa fa-envelope icon"></i>
          			<input class="input-field" type="text" placeholder="usuario@email.com" name="email" id="email">
        		</div>                         		
                <button class="btn" onclick='esUsuario("veMail")'>Reset Password</button>                
                <div class="row"  style="background-color:#f1f1f1; padding:20px 16px;">
               		<div id="correoClave"></div>	
                </div>        		
    		</div><!-- id="esReset"-->
        
        </div><!-- class="container"-->
    
    </div><!--class="modal-content"-->

</div><!--id="id01"-->

	<div id="esRespuesta">    	
		<?php			 
			if(isset($_COOKIE['Cam']['id_usuario']) && $_COOKIE['Cam']['tribunal'] != "" ){
				echo "Hola: ".$_COOKIE['Cam']['tribunal']; 
			}
		?>
    </div>
    
<div id="pie"> </div>			
<a id="abajo" name="abajo"></a>    

</div><!-- id="content" class="content"-->
<script type="text/javascript" language="javascript">
	var tribunal = '<?php 
					if(!isset($_COOKIE['Cam']['tribunal'])){echo 0; }
					else{echo $_COOKIE['Cam']['tribunal']; } 
				 ?>';
	if(tribunal == 0 || tribunal == ""){document.getElementById('id01').style.display = "block"; }		
	//else{armarMenuH(); 	}			
</script>
<?php
print_r($_SESSION);
//if(isset($_COOKIE['uname'])){echo "<br>uname: ".$_COOKIE['uname']; }
//print_r($_COOKIE);
?>

<script type="text/javascript" language="javascript">

window.onscroll = function(){menufijo(); };

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
// BOTON IR ARRIBA
var mybutton = document.getElementById("irArriba");

function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}


function menufijo(){
	if(window.pageYOffset >= sticky){navbar.classList.add("sticky"); }
	else{navbar.classList.remove("sticky"); }	
	//BOTON IR ARRIBA
	if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){mybutton.style.display = "block"; } 
    else{mybutton.style.display = "none"; }
}

// Get the modal
var modal = document.getElementById('id01');
// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}



</script>

</html>