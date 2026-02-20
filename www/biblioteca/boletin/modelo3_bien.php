<?php
header ('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8" />

<title>PRUEBA</title>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<!--<link rel="stylesheet" href="../../fuentes/fontaw/fontawt.css">
<link rel="stylesheet" href="../../fuentes/FontAwesome/fontawesome.css">-->

<link rel="stylesheet" href="css/w3.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="css/biblio.css" />
<link rel="stylesheet" href="css/menuh.css" />
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/modelo3.js"></script>

<style>
body{width:100%; background-color:#FFFFFF; margin:0 auto; padding:0px;  border-left:1px solid #CCC; border-right:1px solid #CCC;	}

#contenedor{margin:0; padding:0px 30px; background-color:#FFFFFF; height:auto; border-top:5px solid #5480b9; border-bottom:5px solid #5480b9;   }
</style>

</head>
<body id="esBody">

<div id="contenedor">

<div class="w3-container top">
	<a class="biblio-logo notranslate" href="http://www.jus.mendoza.gov.ar/"><img class="w3-image" src="images/logo_biblio.png"></a>
  	<div class="w3-right w3-hide-small w3-wide toptext" style="font-family:'Segoe UI',Arial,sans-serif">THE WORLD'S LARGEST WEB LAW SITE</div>  	
</div>

<div class="w3-card-2 topnav notranslate" id="topnav" style="position: relative; top: 0px; width:100%"> 
  <div style="overflow:auto;">  
	<div class="w3-bar w3-left" style="width:100%; overflow:hidden;height:auto">	  
      <a class="w3-bar-item w3-button" href="#" title="Home"><i class="fa fa-home" style="line-height:194%;"></i>&nbsp; Biblioteca</a>
      <a class="w3-bar-item w3-button" href="#" title="Boletines">Boletines</a>
      <a class="w3-bar-item w3-button" href="#" title="Doctrina">Doctrina</a>
      <a class="w3-bar-item w3-button" href="#" title="Servicios">Servicios</a>
      <a class="w3-bar-item w3-button" href="#" title="Más">Más</a>		  
	</div>  
  </div>
</div>

<div class="w3-sidebar w3-collapse" id="sidenav" style="top:200px; width:20%; display: none; background-color:transparent;">
  <div id="leftmenuinner" style="padding-top:200px; width:20%; ">
    <div id="leftmenuinnerinner" class="w3-center">
		<h2>BOLETINES</h2>		
	</div>
  </div>
</div>	 


<div class="w3-main w3-light-grey" id="belowtopnav" style="margin-left:22%; padding-top: 0px;">
  <div class="w3-row w3-white">
    <div class="w3-col l12 m12" id="main">
		
		<h1 id="esFecha"></h1>
		<div id="esListado" class="w3-container" style="overflow-y:auto; height:auto;" ></div>
		<div id="footer" class="footer w3-container w3-white"><p>pie</p></div>	
    </div><!--main-->
  </div><!--class="w3-row w3-white"-->
  
 
</div><!--belowtopnav-->
  
</div><!--contenedor-->

<!--[if lt IE 9]>
<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>  
<![endif]-->

<script type="text/javascript">
if(window.addEventListener){
	window.addEventListener("load", inicio); 
}else if(window.attachEvent){
	window.attachEvent("onload", inicio); 
}

function inicio(){
	var p = tamVentana();
	var h = p[1] -10;
	$('sidenav').style.maxHeight = h + "px";
	$('leftmenuinner').style.maxHeight = h + "px";
	$('leftmenuinnerinner').style.maxHeight = h + "px";
	//$('esListado').style.maxHeight = (h-140) +  "px";
	$('esBody').style.width = p[0] +  "px";
	var pp = p[0]*2/100
	$('esBody').style.borderLeftWidth = pp +"px";
	//$('esBody').style.borderLeftColor = "#CCC";
	//$('esBody').style.borderLeftStyle = "solid";
	$('esBody').style.borderRightWidth = pp +"px";
	//$('esBody').style.borderRightColor = "#CCC";
	//$('esBody').style.borderRightStyle = "solid";
	$('contenedor').style.paddingRight = pp +"px";
	$('contenedor').style.paddingLeft = pp +"px";
	var hoy = esHoy(); //ajax
	//alert(hoy); //return;
	$('esFecha').innerHTML = "BOLET&Iacute;N DEL:" + hoy;	
	buscaBol("",hoy,"visibles"); //modelo3.js
		
}  



function tamVentana() {
  var tam = [0, 0];
  if (typeof window.innerWidth != 'undefined')
  {
    tam = [window.innerWidth,window.innerHeight];
  }
  else if (typeof document.documentElement != 'undefined'
      && typeof document.documentElement.clientWidth !=
      'undefined' && document.documentElement.clientWidth != 0)
  {
    tam = [
        document.documentElement.clientWidth,
        document.documentElement.clientHeight
    ];
  }
  else   {
    tam = [
        document.getElementsByTagName('body')[0].clientWidth,
        document.getElementsByTagName('body')[0].clientHeight
    ];
  }
  return tam;
}


</script><script src="funciones/biblio_footer.js" ></script>
</body>

</html>
