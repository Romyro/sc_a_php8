<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');

$fst = $fallo = $sumario = $tabla = "";

// fst: fallo sumario tabla
if( isset($_GET["fst"]) ){ 
	$fst = base64_decode($_GET["fst"]);
	$pos = strpos($fst, "&"); 
	if ( $pos !== false ) {
		$FST = explode ("&",$fst);
		if ( count($FST) == 3 ){
			$fallo = $FST[0];
			$sumario = $FST[1];
			$tabla = $FST[2];
		}
	}
}

//echo "fallo= ".$fallo;

?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    <!--<link href="css/base.css" rel="stylesheet">  -->
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/docu.css" rel="stylesheet">
    
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
 <!--  
     Accordion
    <link href="css/kv-jsaccordions.src.css" rel="stylesheet">
    <script src="funciones/kv-jsaccordions.src.js"></script>
 -->
 	<script src="funciones/docu.js"></script>
    
    
	<title>TODO</title>

<style>
</style>

</head>

<body id="esbody">

	<div id="esSidebar" class="sidebar">
    	<span id="b_open" onclick="openNav()"><i class="fa-solid fa-square-caret-right"></i></span>	
    	<span id="b_close" onclick="closeNav()"><i class="fa-solid fa-square-caret-left"></i></span>      
       
    	<div id="side_main">
            <div id="aco_voces">
                <button class="accordion">Voces</button>
                <div id="panel_voces" class="panel">
                    <div id="lasVoces"><i class="fa-solid fa-rotate-right fa-spin"></i></div> 	
                </div>    
			</div>
        	
            <div id="aco_precedentes">
                <button class="accordion">Fallos Citados</button>
                <div id="panel_precedentes" class="panel">
                    <div id="losPrecedentes"></div> 	
                </div>
            </div>
            <div id="aco_sucesores">
                <button class="accordion">Es citado por</button>
                <div id="panel_sucesores" class="panel">
                    <div id="losSucesores"></div> 	
                </div>
            </div>           
        </div><!--"side_main"-->
    </div><!--id="esSidebar" -->

    <div id="main">
    
        <div id="fijo">
        	
            <div class="datos">
                <div class="row">
                    <div class="c100">
                        <div id="caratula"></div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="c15"><span class="eti">Tribunal</span></div>
                    <div class="c85">
                        <div id="tribunal"></div>                
                    </div>
                </div>
                
                <div class="row">
                    <div class="c15"><span class="eti">Firmantes:</span></div>
                    <div class="c85">
                        <div id="jueces"></div>                
                    </div>
                </div>
                
                <div class="row">
                    <div class="c15"><span class="eti">Fecha:</span></div>
                    <div class="c18"><div id="fecha">13/09/2023</div></div>
                    <div class="c15 der"><span class="eti">Causa:</span></div>                
                    <div class="c19"><div id="causa">13-12345678-9/12</div></div>
                    <div class="c15 der"><span id="eti_ubi" class="eti">Ubicacion:</span></div>
                    <div class="c18"><div id="ubi">LS 000-000</div></div>
                </div>
        	</div>          
        </div> <!--id="fijo"-->
        
       
        <div id="aco_sumarios">
            <button id="botSumarios">Sumarios</button>
            <div id="panel_sumarios">
                <div id="losSumarios"><i class="fa-solid fa-rotate-right fa-spin"></i></div> 	
            </div>
        </div>   
        
              
    </div> <!--id="main"-->







 
        <!--

	<div id="contenedor">
   		
      
        <table id="laCausa" width="100%">
            <tr>
            	<td width="80%" colspan="6" id="cel_caratula">&nbsp;</td>
            	<td width="20%" rowspan="4"><div id="qrcode"></div></td>
            </tr>
            <tr>
            	<td><span class="eti">Tribunal:</span></td>
           	 	<td colspan="5" id="cel_tri"></td>
            </tr>
            <tr>
            	<td><span class="eti">Jueces:</span></td>
           		<td colspan="5" id="cel_juez"></td>
            </tr>
            <tr>
            	<td><span class="eti">Fecha</span></td>
            	<td id="cel_fec"></td>/
            	<td><span class="eti">Causa:</span></td>
            	<td id="cel_expte"></td>
           		<td><span class="eti">Ubicación</span></td>
            	<td id="cel_ubi"></td>
            </tr>
        </table>-->
        
        
        <!--
        <div class="acord ini_no">
       		<div class="accordion-item" data-panel-id="nesting-precedentes">Precedentes</div>
        	<div class="accordion-panel" id="nesting-precedentes"></div>
        </div>
        
        <div class="acord ini_no">
       		<div class="accordion-item" data-panel-id="nesting-sucesores">Este Fallo es citado por:</div>
        	<div class="accordion-panel" id="nesting-sucesores"></div>
        </div>
        
        
        <div class="caja">Voces</div>
        <div class="subcaja" id="nesting-voces"><i class="fa-solid fa-rotate-right fa-spin"></i></div>
        
        
        
        <div id="otrosSumarios"></div>
       
       
        
        <div id="losSumarios">
        	<div class="caja">Sumarios</div>
        	<div class="subcaja" id="nesting-sumarios"><i class="fa-solid fa-rotate-right fa-spin"></i></div>
        </div>
        -->
       
        
        
      <!--  

        <div id="lasEtiquetas"></div>
        
             
        
        <div class="topnav">
            <a id="b_F2Pdf" href="javascript:void(0)" onClick="aPdfFal()"><i class="fa-solid fa-file-pdf"></i> Fallo</a>
            <div class="topnav-right">
                <a href="javascript:void(0)" onclick="aPdfSum()"><i class="fa-solid fa-file-pdf"></i> Sumarios</a>
            </div>
        </div>
       
      	<div class="row"><div class="c100" id="elFallo"></div></div>
        <div class="cont_ifrm">
        	<iframe id="ifrm"></iframe>
        </div>-->
 
 
<!--</div> -->

<!-- Trigger/Open The Modal 
<button id="myBtn">Open Modal</button>-->

<!-- The Modal
<div id="myModal" class="modal">
    
    <div class="modal-content"  id="modal_main">
        <div class="modal-header">
        	<span class="close">&times;</span>
        	<h2>Modal Header</h2>
        </div>
        <div class="modal-body">
        </div>
        <div class="modal-footer">
        	<h3>Modal Footer</h3>
        </div>
    </div>

</div>
 -->    
<div id="esPrueba"></div> 
      
<script>

var fallo = '<?php echo $fallo; ?>';
var sumario = '<?php echo $sumario; ?>';
var tabla = '<?php echo $tabla; ?>'; //alert(ta);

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
var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
	acc[i].addEventListener("click", function() {
		this.classList.toggle("active");
		var panel = this.nextElementSibling;
		if (panel.style.maxHeight) {
			panel.style.maxHeight = null;
		} else {
			panel.style.maxHeight = panel.scrollHeight + "px";
			//panel.style.maxHeight =  "200px";
		} 
	});
}

</script>

<script>
/*
var modal = document.getElementById("myModal");
var btn = document.getElementById("myBtn");
var span = document.getElementsByClassName("close")[0];
btn.onclick = function() {
  modal.style.display = "block";
}
span.onclick = function() {
  modal.style.display = "none";
}
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
*/

//
</script>
</body>
</html>