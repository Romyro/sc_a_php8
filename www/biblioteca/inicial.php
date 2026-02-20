<?php header ('Content-type: text/html; charset=utf-8');
$Ip="yo";
?>

<!DOCTYPE html>
<html>
<head>
<title>BIBLIOTECA</title>
	<meta charset="UTF-8">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<!--<script language="javascript" type="text/javascript" src="funciones/diario.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventos.js"></script>-->




	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../fuentes/awesome/css/all.css" rel="stylesheet">

<link rel="stylesheet" href="css/base2.css" type="text/css" media="all">
<style>

.sidebar{
  overflow: auto;
/*  height:100%; min-height:100%;*/
  background-color:#777;
  position:fixed;
  height:75%;
  margin:0;
  width:250px;
  
}

.sidebar a {
  display: block;
  color: #FFFFFF;
  padding: 15px 15px;
  text-decoration: none;
  font-size:15px;
  background-color:#777777;

/*padding: 5px 12px 5px 12px;

font-size: 14px;*/
border-left: 20px solid #777777;
}
 
.sidebar a.active {
background-color:#2c8bc5;
color: white;
margin:0px 0px 10px 0; 
padding: 15px;
}

.sidebar a:hover:not(.active) {

/*background-color:#F1F1F1; color: white;
border-bottom:1px solid #115c7b; border-top:1px solid #115c7b;
background-color:#FFFFFF; color:#000000; font-weight:bold;*/
background-color:#555555;
border-left: 20px solid #FF9900;
}


#contenido{background-color:#00CCCC; padding:0 20px; height:75%; display:block; margin-left:250px; }
</style>

<title>BIBLIOTECA</title>

</head>
<body id="esBody">

<div class="header row" >
	<a href="#"><img class="imagen" src="interno/anexo/images/logo_biblio2.png"></a>
</div>

<div id="navbar"><a title="Inicio" href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php"><i class="fas fa-home"></i> Biblioteca</a><a title="Boletines Diarios" href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Boletines Diarios</a></div>

<div id="main" class="main">			  
	
	<ul class="breadcrumb">
		<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>	 
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Biblioteca</a></li>
		<li>Mendoza: Destacados</li>
	</ul>

	<div class="row">
		
	
	
		<div id="sidebar" class="sidebar" >
			<a class="active" href="">BOLETIONES DIARIOS</a>
			<a href="#">Tercera Cámara en lo Civil</a>
			<a href="http://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6592381448" target="frm" onClick="return changeIframeSrc('frm', this.href)">Tribunal de Gestión Asociada</a>
			<a href="http://wwwjuri.jus.mendoza.gov.ar/fallos/01CC03/53718_CFJ.php" target="frm" onClick="return changeIframeSrc('frm', this.href)">Microjuris</a>
		
		</div><!--sidebar-->
		
		<div id="contenido">
		 <p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p> <p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>
		</div><!--contenido-->
	
	
	
	
	
	
	</div><!--row-->
</div><!-- id="main -->		

<script language="javascript">
/*
var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
window.onscroll = function() {menufijo()};


function menufijo(){
	if(window.pageYOffset >= sticky){navbar.classList.add("sticky"); }
	else{navbar.classList.remove("sticky"); }
}


var vv = tamVentana();
//alert(vv[1]);
$('esBody').style.height = (vv[1]*1) +"px";
//$('sidebar').style.height = (75*vv[1]/100) +"px";
*/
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
</script>
</body>
</html>
