<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');

$vft = $voz = $fallo = $tabla = "";
// fst: fallo sumario tabla
if( isset($_GET["vft"]) ){ 
	$vft = base64_decode($_GET["vft"]);
	$pos = strpos($vft, "&"); 
	if ( $pos !== false ) {
		$VFT = explode ("&",$vft);
		if ( count($VFT) == 3 ){
			$voz = utf8_encode($VFT[0]);
			$fallo = $VFT[1];
			$tabla = $VFT[2];
		}
	}
}
?>


<script>
	//var Corte = ["Adaro","Day","Garay Cueli","Gomez","Kemelmajer de Carlucci","Llorente","Palermo","Salvini","Valerio"];
	
	var voz = '<?php echo $voz; ?>';
	var fallo = '<?php echo $fallo; ?>';
	var tabla = '<?php echo $tabla; ?>';
	if ( tabla == "" ) { tabla = "sc"; }
	
	var Corte = [
				 "Adaro",
				 "Day",
				 "Garay Cueli",
				 "Gomez",
				 "Llorente",
				 "Palermo",
				 "Valerio"				 
				 ];	

</script>   		

<?php // exit; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/voces.css" rel="stylesheet">
    <link href="css/voces_sidebar.css" rel="stylesheet">
    <link href="css/voces_accordion.css" rel="stylesheet">
    
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>  
	<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    	
 	<script src="funciones/voces.js"></script>
    <script src="funciones/filtros.js"></script>
    <script src="funciones/buscador.js"></script>
    
	<title>VOCES</title>

<style>

ul, #myUL {
  list-style-type: none;
}

#myUL {
  /*margin: 0;
  padding: 0;*/
}

.panel div li { 
	list-style-type: none;
	display:block;
	padding-top: 3px;
	padding-bottom: 3px;
	font-size: 15px;
	color:#444444;
	text-transform:capitalize;
}

.caret {
  cursor: pointer;
  -webkit-user-select: none; /* Safari 3.1+ */
  -moz-user-select: none; /* Firefox 2+ */
  -ms-user-select: none; /* IE 10+ */
  user-select: none;
  display:block;
}

.caret:hover, .caret-down{
	color: #0f63ab;
	text-transform:uppercase;
}

.caret::before {
  content: "\25B6";
  color: black;
  color:inherit;
  display: inline-block;
  margin-right: 6px;
}

.caret-down {
	font-weight:bold; 
}

.caret-down::before {
  -ms-transform: rotate(90deg); /* IE 9 */
  -webkit-transform: rotate(90deg); /* Safari */'
  transform: rotate(90deg);  
}

.nested {
 	display: none; /**/
  margin-left:7px;
}

.active {
  display: block;
}

</style>

</head>

<body id="esbody">

<!-- The Modal -->

<div id="esModal" class="modal">
  <div class="modal-content">
    <div id="listarVoces"></div>
  </div>

</div>

    
<div id="esSidebar" class="sidebar">
   
    <span id="b_open" onclick="openNav()"><i class="fa-solid fa-square-caret-right"></i></span>	
    <span id="b_close" onclick="closeNav()"><i class="fa-solid fa-square-caret-left"></i></span>      
       
    <div id="side_main">
    
    	<div id="side_causa">        
            <div id="acord_precedentes">
                <button class="accordion">Este fallo cita a<span id="can_precedentes"></span></button>
                <div id="panel_precedentes" class="panel">
                    <div id="losPrecedentes"></div>                 	
                </div>
            </div><!--id="acord_precedentes"-->
        
            <div id="acord_sucesores">
                <button class="accordion">Este fallo es citado por<span id="can_sucesores"></span></button>
                <div id="panel_sucesores" class="panel">
                    <div id="losSucesores"></div>                 	
                </div>
            </div><!--id="acord_precedentes"-->            
        </div><!-- id="side_causa"-->       
       
    	<div id="side_voces">  
                 
        	<div id="acord_juez_causa">            
                <button class="accordion">JUECES CAUSAS HOY: <span id="can_juez_causa" class="cant"></span></button>
                <div id="panel_juez_causa" class="panel">
                    <div id="juezCausa"></div> 	
                </div>
            </div>      
                 
        	<div id="acord_corte">            
                <button class="accordion">JUECES HOY: <span id="can_corte" class="cant"></span></button>
                <div id="panel_corte" class="panel">
                    <div id="laCorte"></div> 	
                </div>
            </div>     
                       
        	<div id="acord_materias">            
                <button class="accordion">Materia/s: <span id="can_materias" class="cant"></span></button>
                <div id="panel_materias" class="panel">
                    <div id="lasMaterias"></div> 	
                </div>
            </div>  
            
        	<div id="acord_asociadas">
                <button class="accordion">Voces Asociadas: <span id="can_asociadas" class="cant"></span></button>
                <div id="panel_asociadas" class="panel">
                    <div id="lasAsociadas"></div>                 	
                </div>
            </div>    
          <!-- 
        	<div id="acord_votos">
                <button class="accordion">Votos: <span id="can_votos" class="cant"></span></button>
                <div id="panel_votos" class="panel">
                    <div id="losVotos"></div>                 	
                </div>
            </div>
         
            
        	<div id="acord_preopinantes">   
                <button class="accordion">Preopinantes/s: <span id="can_preopinantes" class="cant"></span></button>
                <div id="panel_jueces" class="panel">
                    <div id="losPreopinantes"></div> 	
                </div> 
            </div>    
            
        	<div id="acord_adhieren">
                <button class="accordion">ADHIEREN AL PREOPINANTE: <span id="can_adhiere" class="cant"></span></button>
                <div id="panel_adhieren" class="panel">
                    <div id="lasAdhesiones"></div>                 	
                </div>
            </div>              
            
        	<div id="acord_disidentes">            
                <button class="accordion">DISIDENCIA/S: <span id="can_disidentes" class="cant"></span></button>
                <div id="panel_disidentes" class="panel">
                    <div id="losDisidentes"></div> 	
                </div>
            </div>             
            
        	<div id="acord_ampliatorio">            
                <button class="accordion">AMPLIATORIO/S: <span id="can_ampliatorio" class="cant"></span></button>
                <div id="panel_ampliatorio" class="panel">
                    <div id="losAmpliatorios"></div> 	
                </div>
            </div>              
            -->
            
        	<div id="acord_aaaa">                  
                <button class="accordion">Año/s: <span id="can_aaaa" class="cant"></span></button>
                <div id="panel_aaaa" class="panel">
                    <div id="losAaaa"></div> 	
                </div>
            </div>            
            
        	<div id="acord_causas">            
                <button class="accordion">Causa/s <span id="can_causas" class="cant"></span></button>
                <div id="panel_causas" class="panel">
                    <div id="lasCausas"></div> 	
                </div>
            </div>
        </div> <!--id="side_voces" -->                                       
    	
        
    </div><!--id="side_main"-->
   
</div><!--esSidebar-->


<div id="main">

    <div id="fijo">
    
        <div class="topnav">          
            <div class="search-container">
            	<i class="fa fa-search"></i>
            	<input type="text" placeholder="Voces - Tesauro" id="da_voz">
            	<button id="borraTes"><i class="fa fa-close"></i></button>             
            </div>
                
            <a href="#mas">Más</a>
            <a href="https://wwwjuri.jus.mendoza.gov.ar/tesauro/index.php" target="_blank">Tesauro</a>
            <a class="active" href="#home">Home</a>
        </div>
        
 	
        <div id="fijo_causa" class="fi_caja">
        	<div id="esCausa"></div>
        </div>
    
    	<div id="fijo_voces" class="fi_caja">
            <h1 id="laVoz"></h1>
            <h2 id="cantS"></h2>      
            
            <div id="losFiltros">
                <div id="filtroPreopinante"></div>
                <div id="filtroMinoria"></div>
                <div id="filtroDisidente"></div>
                <div id="filtroAdhiereD"></div>
                <div id="filtroAmpliatorio"></div>
                <div id="filtroAdhiereA"></div>
                <div id="filtroOtroVoto"></div>
                <div id="filtroAdhiereP"></div>
                <div id="filtroMateria"></div>
                <div id="filtroAsociada"></div>
                <div id="filtroAaaa"></div>
                <div id="filtroCausa"></div>
            </div>  
        </div><!--id="fijo_voces"-->   
                
    </div> <!--id="fijo"-->
      
    <div id="losSumarios" class="respuesta"></div>
    
</div><!-- id="main" -->

<script>
function openNav() {
	document.getElementById("esSidebar").style.width = "30%";
	document.getElementById("main").style.marginLeft = "30%";
	document.getElementById("b_open").style.display = "none";
	document.getElementById("b_close").style.display = "block";
	document.getElementById("side_main").style.display= "block";
}

function closeNav() {
	document.getElementById("esSidebar").style.width = "3%";
	document.getElementById("main").style.marginLeft= "3%";
	document.getElementById("b_open").style.display = "block";
	document.getElementById("b_close").style.display = "none";
	document.getElementById("side_main").style.display= "none";
}
</script>

   
<script>
var modal = document.getElementById("esModal");
window.onclick = function(event) {
	if ( event.target == modal) { modal.style.display = "none"; }
}
</script>
 

<script>
var acc = document.getElementsByClassName("accordion");
var i;
for (i = 0; i < acc.length; i++) {
	acc[i].addEventListener("click", function() {
		this.classList.toggle("active");
		var panel = this.nextElementSibling;
		if ( panel.style.display == "block" ) { 
			panel.style.display = "none"; }
		else { 
			panel.style.display = "block"; }
		//return;
		//if (panel.style.maxHeight) {
//			panel.style.maxHeight = null;
//		} else {
//			panel.style.maxHeight = panel.scrollHeight + "px";
//			//panel.style.maxHeight =  "200px";
//		} 
	});
}

</script>
 
<script>

function elArbol(){
	
	
	var toggler = document.getElementsByClassName("caret");
	var i;
	for (i = 0; i < toggler.length; i++) {
  		toggler[i].addEventListener("click", function() {
    		this.parentElement.querySelector(".nested").classList.toggle("active");
    		this.classList.toggle("caret-down");
  		});
	}

}
/*var toggler = document.getElementsByClassName("caret");
var i;

for (i = 0; i < toggler.length; i++) {
  toggler[i].addEventListener("click", function() {
    this.parentElement.querySelector(".nested").classList.toggle("active");
    this.classList.toggle("caret-down");
  });
}*/
</script>        
</body>
</html>