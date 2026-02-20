<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');

if(isset($_GET["id_usuario"])){$id_usuario = $_GET["id_usuario"]; }
else{$id_usuario = ""; }

if(isset($_GET["key"])){$key = $_GET["key"]; } 
else{$key = ""; }
	
if(isset($_GET["email"])){$email = $_GET["email"]; }
else{$email = ""; }

if(isset($_GET["action"]) && !isset($_POST["action"])){
	$action = $_GET["action"]; 
}else{$action = ""; }

?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">    
    <link href="../css/base.css" rel="stylesheet">   
    <link href="../css/grilla.css" rel="stylesheet">
    <link href="css/usuario.css" rel="stylesheet">
    
 	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <!--<script language="javascript" type="text/javascript" src="../funciones/basicas.js"></script> 
    <script language="javascript" type="text/javascript" src="funciones/usuario.js"></script>  -->
	<title>USUARIO</title>
	
<style>

#esUser{
}

</style>
	
</head>

<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Subir"><i class="fas fa-caret-square-up"></i></button>

<div class="header row" ><a href="#"><img class="imagen" src="../consulta/images/logo_biblio.png"></a></div>

<div id="navbar">
	<div id="menuH"></div>     
    <div class="dropdown derecha">
        <button id="lUser" class="dropbtn">
        	<!--<i class="fas fa-user"></i>&nbsp;-->
        </button>  		
        <div class="dropdown-content" id="elUser"></div>
    </div>       
</div><!-- id="navbar"-->


<div id="content" class="content">			  
	
    <ul class="breadcrumb">
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php">Biblioteca</a></li>
		<li>Usuario</li>
	</ul>
    <!--
   <h2>Gestión de Usuario</h2> -->
	
    <div id="esUser">
    	<div class="row">        	
        	<div class="c100"><b></b></div>
        </div>
    </div><!--id="esUser"-->
  
  	<div id="neoPass"></div>
  
  	
  
    <h2>Popup Form</h2>


<button class="open-button" onclick="openForm()">Open Form</button>



			
	<a id="abajo" name="abajo"></a> 
</div><!--content-->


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
</script>


<script type="text/javascript" language="javascript">
function openForm(){
  $("esUser").style.display = "block";
}

function closeForm(){
  $("esUser").style.display = "none";
}
</script>


<script type="text/javascript" language="javascript">
var id_usuario = '<?php echo $id_usuario; ?>';
var key = '<?php echo $key; ?>'; //alert(key);
var email = '<?php echo $email; ?>'; // alert(email);
var accion = '<?php echo $action; ?>';	

if(accion!=""){hacer(); }


function hacer(){
	
	var parametros = "";
	
	if(accion == "reset"){
		parametros = "funcion=verificaTemporal";
		if(key != ""){parametros+= "&key=" + encodeURIComponent(key);	}
		else{alert("Error key vacio"); return; }		
		if( email != ""){parametros+= "&email=" + encodeURIComponent(email); }
		else{alert("Error email vacio"); return; };	
	}
	
	if(accion == "verUser"){
		parametros = "funcion=datosUser"; 
		parametros+= "&accion=" + encodeURIComponent(accion);
	}
		
	if(parametros != ""){
		if(id_usuario > 0){parametros+= "&id_usuario=" + encodeURIComponent(id_usuario); }
		else{alert("Error id_usuario vacio"); return; };
		
		abortarAjax();
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/usuario.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText;	
				
				if(accion == "reset"){$('neoPass').innerHTML = resp.trim(); }
				
				if(accion == "verUser"){
					$('esUser').innerHTML = resp.trim();					
					
				}
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}//else{alert("No se pudo crear la instancia");}		
			
	} // parametros != ""

}

</script>
</body>
</html>
