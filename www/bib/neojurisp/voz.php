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

//echo "voz= ".$voz." - fallo= ".$fallo." - tabla= ".$tabla; //exit;

?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/voz.css" rel="stylesheet">
    
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    	
 	<script src="funciones/voz.js"></script>
    
    
	<title>TODO</title>

<style>
#losAaaa table{width:100%; margin:0 auto; }

#losAaaa table tr td { 
	
	width:33.33%;
	
	text-align:center;
}

#losAaaa table tr td a {
	display:block;
	text-decoration: none;
	padding:10px 0;
}

#losAaaa table tr td a:hover {
	background-color:#FCF;
	
}
</style>

</head>

<body id="esbody">
    
<div id="esSidebar" class="sidebar">
   
    <span id="b_open" onclick="openNav()"><i class="fa-solid fa-square-caret-right"></i></span>	
    <span id="b_close" onclick="closeNav()"><i class="fa-solid fa-square-caret-left"></i></span>      
       
    <div id="side_main">
        <button class="accordion">VOCES ASOCIADAS</button>
        <div id="panel_asociadas" class="panel">
    		<div id="lasAsociadas"><i class="fa-solid fa-rotate-right fa-spin"></i></div> 	
    	</div>
        <br>
    	<button class="accordion">MATERIAS</button>
        <div id="panel_materias" class="panel">
    		<div id="lasMaterias"></div> 	
    	</div>
        <br>
        <button class="accordion">PREOPINANTE</button>
        <div id="panel_jueces" class="panel">
    		<div id="losPreopinantes"><i class="fa-solid fa-rotate-right fa-spin"></i></div> 	
    	</div>   
        <br>
        <button class="accordion">AÑO</button>
        <div id="panel_aaaa" class="panel">
    		<div id="losAaaa">
            	
            </div> 	
    	</div>   
    </div><!--id="side_main"-->
   
</div>


<div id="main">

    <div id="fijo">
    	<h1 id="laVoz"></h1>
        <h2 id="cantV"></h2>
        
        <div id="losFiltros">
            <span>Filtros: </span>
            <div id="filtroJuez"></div>
            <div id="filtroMateria"></div>
            <div id="filtroAsociada"></div>
        </div>         
    </div> <!--id="fijo"-->
    
    
    <div id="losSumarios"><i class="fa-solid fa-rotate-right fa-spin"></i></div>            
</div>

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
	var voz = '<?php echo $voz; ?>';
	var fallo = '<?php echo $fallo; ?>';
	var tabla = '<?php echo $tabla; ?>'; 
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
			//panel.style.maxHeight = panel.scrollHeight + "px";
			panel.style.maxHeight =  "200px";
		} 
	});
}

</script>
         
</body>
</html>