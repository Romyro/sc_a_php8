<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
if ( !isset($_SESSION['Jur[cargar]']) || !isset($_SESSION['Jur[usuario]']) || !isset($_SESSION['Jur[idU]']) ) {
	header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/usuarios/index.php");
	exit; // Asegura que el script se detenga después de la redirección
}
setcookie("Jur_usuario", base64_encode($_SESSION['Jur[usuario]']), time() + (4 * 60 * 60), "/");
header('Content-Type: text/html; charset=UTF-8');
//include('funciones/login.php');
//$_SESSION['jur_ip'] = '10.20.3.176';
print_r($_SESSION); //exit;


?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    <link href="css/base.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/formulario.css" rel="stylesheet">
    <link href="css/respuesta.css" rel="stylesheet">  
    
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <script src="funciones/eventos.js"></script>
    <script src="funciones/consultar.js"></script>
    
	<title>JUR ADMINISTRAR</title>

<style>
nav {
  overflow: hidden;
  background-color: #333;
}

nav a {
  float: left;
  color: #f2f2f2;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 17px;
}

nav a:hover {
  background-color: #ddd;
  color: black;
}

nav a.active {
  background-color: #04AA6D;
  color: white;
}


#b_Top {
  display: none;
  position: fixed;
  bottom: 20px;
  left: 30px;
  z-index: 99;
  font-size: 18px;
  border: none;
  outline: none;
  background-color: red;
  color: white;
  cursor: pointer;
  padding: 15px;
  border-radius: 4px;
}

#b_Top:hover {
  background-color: #555;
}

</style>

</head>

<body id="esbody">
	<button onclick="topFunction()" id="b_Top" title="Ir a arriba">Top</button>	
    <header>
    	<div class="row">
        	<div class="c20"></div>
            <div class="c80">
            	<!--<h1 id="nombreTri"><?php echo $nom_Tri; ?></h1>-->
                <div>
                	<span id="instancia"><?php echo $_SESSION['Jur[tribunal]']; ?></span> | <span id="ip"><?php echo $_SESSION['Jur[ip]']; ?></span>
                </div>
            </div>
        </div>
    </header>
    
    <nav>
      <a href="#" class="active">Inicio</a>
      <a href="#">Cargar</a>
      <a href="#">Consultar</a>
      <a href="#">Pautas</a>    
    </nav>

	<div class="fomulario">
    
    	<div class="row">
        	<div class="c30">
                <select id="sFuero">
                    <!--<option value="0">Seleccionar</option>-->
                    <option value="SC">Suprema Corte</option>
                    <option value="CC">Cámaras Civiles</option>
                    <option value="CF">Cámara de Familia</option>
                    <option value="CT">Cámaras del Trabajo</option>            
                </select>
            </div>
            <div class="c30">
                <select id="sSC">
                    <option value="SC">Sala...</option>
                    <option value="SC1">Sala Primera</option>
                    <option value="SC2">Sala Segunda</option>
                </select>
                
                <select id="sCC">
                    <option value="CC">Civil</option>
                    <option value="1CC1">Primera - Circ. 1</option>
                    <option value="1CC2">Segunda - Circ. 1</option>
                    <option value="1CC3">Tercera - Circ. 1</option>
                    <option value="1CC4">Cuarta - Circ. 1</option>
                    <option value="1CC5">Quinta - Circ. 1</option>
                    <option value="2CC1">Primera - Circ. 2</option>
                    <option value="2CC2">Segunda - Circ. 2</option>
                </select>
                
                <select id="sCF">
                    <option value="1CF1">Primera Cámara de Familia - Circ. 1</option>
                </select>
                
                 <select id="sCT">
                    <option value="CT">Laboral</option>
                    <option value="1CT1">Primera - Circ. 1</option>
                    <option value="1CT2">Segunda - Circ. 1</option>
                    <option value="1CT3">Tercera - Circ. 1</option>
                    <option value="1CT4">Cuarta - Circ. 1</option>
                    <option value="1CT5">Quinta - Circ. 1</option>
                    <option value="1CT6">Sexta - Circ. 1</option>
                    <option value="1CT7">Séptima - Circ. 1</option>
                </select>            
            </div>
            <div class="c30">
            	<select id="sEstado">
                    <option value="0">Todas</option>
                    <option value="SiS">Subida a Base Externa</option>
                    <option value="NoS">Sin Subir a Base Externa</option>
                </select>	
            </div>
            <div class="c10"></div>
        </div>
        
        <div class="row">
        	<div class="c30"><input type="text" id="expediente" placeholder="Expediente"></div>
            <div class="c30">
            	<select id="sMes">
                	<option value="0">Mes</option><option value="01">Ene</option><option value="02">Feb</option>
                    <option value="03">Mar</option><option value="04">Abr</option><option value="05">May</option>
                    <option value="06">Jun</option><option value="07">Jul</option><option value="08">Ago</option>
                    <option value="09">Sep</option><option value="10">Oct</option><option value="11">Nov</option>
                    <option value="12">Dic</option>
                </select>
            </div>
            <div class="c30"><input type="text" id="aaaa" max="4" placeholder="Año"></div>
           
            <div class="c10">
            	
            </div>
        </div>
        
        
        <div class="row">
        	<div class="c90">
            	<button id="b_BuscarFS">Buscar</button>
                <button id="b_LimpiarFS">Limpiar</button>
            </div>
            <div class="c10"></div>
        </div>
    </div><!--class="fomulario"-->
  
	<!--
    <div class="row encabezado">
    	<div class="c10">Fecha</div>
        <div class="c10">Expte.</div>
        <div class="c30">Caratula</div>
        <div class="c50">Sumario</div>
    </div>-->
     
	<div id="abm"></div> 
    <div id="esRespuesta"></div>
   
<script>
var botonT = document.getElementById("b_Top");

// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
    botonT.style.display = "block";
  } else {
    botonT.style.display = "none";
  }
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}
</script>
</body>
</html>