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
<link rel="stylesheet" href="../../fuentes/awesome/css/all.css">
<link rel="stylesheet" href="css/modelo.css">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/modelo3.js"></script>

<style>
</style>

</head>
<body id="esBody">


<!--<div id="contenedor">-->

<div class="top">
	<a class="biblio-logo notranslate" href="http://www.jus.mendoza.gov.ar/"><img class="w3-image" src="images/logo_biblio.png"></a>
	
  	<div class="mas" style="font-family:'Segoe UI',Arial,sans-serif">THE WORLD'S LARGEST WEB LAW SITE</div>  	
</div>

<div id="topnav"> 
      <a href="#" title="Home"><i class="fas fa-home"></i>&nbsp; Biblioteca</a>
      <a href="#" title="Boletines">Boletines</a>
      <a href="#" title="Doctrina">Doctrina</a>
      <a href="#" title="Servicios">Servicios</a>
      <a href="#" title="Más">Más</a>		  
</div>

<div class="content">
	
	<div class="sidenav" id="sidenav">
		<div id="leftmenuinner">
		 <div id="leftmenuinnerinner"> 
			<h2>BOLETINES</h2>
		 </div>	
		</div>			  
	</div>
	
	
	<div id="belowtopnav" style="background-color:#CCFFFF;">
	   <div id="main">
			
			<h1 id="esFecha"></h1>
			<div id="esListado" class="w3-container" style="overflow-y:auto; height:auto;" ></div>
			<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
		</div><!--main-->
	</div><!--belowtopnav-->

  </div><!--content-->
<!--</div>contenedor-->

<!--[if lt IE 9]>
<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>  
<![endif]-->

<script type="text/javascript">


window.onscroll = function() {fijamenu()};

var navbar = document.getElementById("topnav");
var sticky = navbar.offsetTop;

function fijamenu() {
  if(window.pageYOffset >= sticky){navbar.classList.add("sticky") }  
  else{navbar.classList.remove("sticky"); }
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



function scrolltop(){
	var top = 0;
	if(typeof(window.pageYOffset) == "number") {
		top = window.pageYOffset;
	} else if (document.body && document.body.scrollTop) {
		top = document.body.scrollTop;
	} else if (document.documentElement && document.documentElement.scrollTop) {
		top = document.documentElement.scrollTop;
	}
	return top;
}
</script>
<!--
<script src="funciones/biblio_footer.js" ></script>-->
</body>

</html>
