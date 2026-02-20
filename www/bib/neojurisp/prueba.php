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

//echo "voz= ".$voz." - fallo= ".$fallo." - tabla= ".$tabla; // exit;

?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    
   <!-- <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">-->
  	
    
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/voces.css" rel="stylesheet">
    <link href="css/voces_sidebar.css" rel="stylesheet">
    <!--<link href="css/voces_accordion.css" rel="stylesheet">-->
    
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>  
	<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    	
 	<script src="funciones/prueba.js"></script>
    
    
	<title>PRUEBA</title>

<style>

.accordion {
  background-color: #EEE;
  background-color: #f6f8f5;
  color: #444;
  cursor: pointer;
  padding: 10px 18px;
  width: 100%;
  border: none;
  text-align: left;
  outline: none;
  font-size: 15px;
  transition: 0.4s;
  border: 1px solid #EEE;
  border:1p solid #f6f8f5;
  border-radius: 5px;
margin-top:10px; 
}

.active, .accordion:hover {
  /*background-color: #ccc;*/
}

.accordion:after {
  content: '\002B';
  color: #777;
  font-weight: bold;
  float: right;
  margin-left: 5px;
}

.accordion.active:after {
  content: "\2212";
}

.panel {
  padding: 0 18px;
  background-color: white;
  display:none;
 
  transition: max-height 0.2s ease-out;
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
            
        	<div id="acord_causas">            
                <button class="accordion">CAUSA/S: <span id="can_causas"></span></button>
                <div id="panel_causas" class="panel">
                    <div id="lasCausas">esto es una pruebita</div> 	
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
                <div id="filtroJuez"></div>
                <div id="filtroMateria"></div>
                <div id="filtroAsociada"></div>
                <div id="filtroAaaa"></div>
                <div id="filtroCausa"></div>
                <div id="filtroDisidente"></div>
            </div>  
        </div><!--id="fijo_voces"-->   
        
        
        
    
                
    </div> <!--id="fijo"-->
    
    
   
    
   <!-- <div id="listarVoces"></div>-->
      
    <div id="losSumarios" class="respuesta"></div>
    <div id="esPrueba"></div>          
</div><!-- id="main" -->

<script>
	var voz = '<?php echo $voz; ?>';
	var fallo = '<?php echo $fallo; ?>';
	var tabla = '<?php echo $tabla; ?>';
	if ( tabla == "" ) { tabla = "sc"; }
</script>   		
 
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

// Get the button that opens the modal
//var btn = document.getElementById("myBtn");

// Get the <span> element that closes the modal
//var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal 
//btn.onclick = function() { modal.style.display = "block"; }

// When the user clicks on <span> (x), close the modal
//span.onclick = function() { modal.style.display = "none"; }

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>
 

<script>

var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
	acc[i].addEventListener("click", function() {
		this.classList.toggle("active");
		var panel = this.nextElementSibling;
		var estado = panel.style.display; 
		
		if ( panel.style.display == "block" ) { 
			panel.style.display = "none"; }
		else { 
			panel.style.display = "block"; }
		return;
		
		if ( estado == "" || estado == "none" ) { }
		else {
			if ( estado == "block" ) { panel.style.display = "none"; }
		}
		alert(estado); return;		
		if (panel.style.maxHeight) {
			panel.style.maxHeight = null;
		} else {
			//panel.style.maxHeight = panel.scrollHeight + "px";
			//panel.style.maxHeight =  "200px";
			
		} 
	});
}

</script>
         
</body>
</html>