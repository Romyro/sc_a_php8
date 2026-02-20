<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link href="../../biblioteca/interno/anexo/css/base.css" rel="stylesheet">
	<link href="../../biblioteca/interno/anexo/css/estilos.css" rel="stylesheet">
	<!--<link href="../interno/anexo/css/prestamos.css" rel="stylesheet">-->
	<script language="javascript" type="text/javascript" src="../../biblioteca/interno/anexo/funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="../../biblioteca/interno/anexo/funciones/inicio.js"></script><!--
	<script language="javascript" type="text/javascript" src="../interno/anexo/funciones/prestamos.js"></script>
	<script language="javascript" type="text/javascript" src="../interno/anexo/funciones/events.js"></script>
	
		
	<link rel="stylesheet" href="/biblioteca/interno/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1">
	<script type="text/javascript" src="/biblioteca/interno/calendario/calendar.js"></script>
	<script type="text/javascript" src="/biblioteca/interno/calendario/calendar-es.js"></script>
	<script type="text/javascript" src="/biblioteca/interno/calendario/calendar-setup.js"></script>

	-->
	<title>MENDOZA</title>
	
	
	
<style>
/*html, body{height:100% !important; }
#Izquierda{width:20% !important; height:100% !important; }
#Derecha{width:80% !important; height:100% !important;}*/
.container{padding:10px 25px !important; }
#Izq{height:100%; }
#Der{padding-left:10px;}
#menuV{ }
#menuV.sidebar a{display:block; text-align:center; font-size:17px;padding:10px; cursor:pointer;  }
#menuV.sidebar a.active{color:#FFFFFF; background-color:#34495e; font-weight:bold;  }

.item{padding:10px 0; border-bottom:1px dotted #344A5E; }
.item:last-child{border-bottom:0; }

.contador{margin:0; padding:0 10px; text-align:right; color:#2980b9; font-weight:normal; font-size:12px; }

.linea, .caratula{text-align:justify; }
.caratula{font-size:18px; font-weight:bold; text-align:justify; padding:10px 0; }
.enlace{text-align:right; padding:0 10px; }
.voces{padding:10px 0; text-align:justify; }
html body#esbody div#content.content div.row div#Der.c80 div.container{background-color:#FFFFFF !important; }

.dia{color:#FF9900; font-size:26px; font-weight:bold; padding:0 5px 10px 20px ; }

.item div.voces div.sum{margin:10px 0 15px 0; }
.item div.eslink{text-align:right; padding-right:10px; }

#esBol .encabeza{font-size:22px; font-weight:bold; padding:10px 5px 10px 0px; color:#344A5E; margin:0; border-bottom:3px double #344A5E; }

.sidebar {
  height: 100%;
  height:90%;
  width: 0;
  position: fixed;
  z-index: 1;
  /*top: 0;*/
  left: 0;
  bottom:0;
  background-color: #111;
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 60px;
}

.sidebar a {
  padding: 8px 8px 8px 32px;
  text-decoration: none;
  font-size: 25px;
  color: #818181;
  display: block;
  transition: 0.3s;
}

.sidebar a:hover {
  color: #f1f1f1;
}

.sidebar .closebtn {
  position: absolute;
  top: 0;
  right: 25px;
  font-size: 36px;
  margin-left: 50px;
}

#main {
  transition: margin-left .5s;
  padding: 16px;
}
</style>
	
</head>

<body id="esbody">


<div class="header row" >
	<a href="#"><img class="imagen" src="../../biblioteca/interno/anexo/images/logo_biblio.png"></a>
</div>

<div id="navbar"><a  onclick="openNav()">&#9776; Open Sidebar</a><a title="Inicio" href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php"><i class="fas fa-home"></i> Biblioteca</a><a title="Boletines Diarios" href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Boletines Diarios</a></div>
<!--<div id="menuD" class="fixed"></div>-->

<div id="content" class="content">			  
	<ul class="breadcrumb">
		<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>	 
		<li><a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Biblioteca</a></li>
		<li>Mendoza: Destacados</li>
	</ul>
	
<div id="mySidebar" class="sidebar">
<a href="javascript:void(0)" class="closebtn" onclick="closeNav()">X</a>
<a href="#">About</a>
<a href="#">Services</a>
<a href="#">Clients</a>
<a href="#">Contact</a>
</div><!--mySidebar-->


<div id="main">
  <button class="openbtn" onclick="openNav()">&#9776; Open Sidebar</button>  
  
  <h2>Collapsed Sidebar</h2>
  <p>Click on the hamburger menu/bar icon to open the sidebar, and push this content to the right.</p>
</div><!--main-->



</div><!--content-->

<script type="text/javascript">


var Esp = ["20191220|MATERIA LABORAL"];

function openNav() {
  document.getElementById("mySidebar").style.width = "250px";
  document.getElementById("main").style.marginLeft = "250px";
}

function closeNav() {
  document.getElementById("mySidebar").style.width = "0";
  document.getElementById("main").style.marginLeft= "0";
}

//menuBib();

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
window.onscroll = function() {menufijo()};

//destacados(f);

diaHoy();
function diaHoy(){
	//Poner Fecha Automáticamente
	hoy = new Date();
	var dd = hoy.getDate();
	var mm = hoy.getMonth();
	var mm = mm + 1;
	//alert(mm);
	var aa = hoy.getYear();
	if(aa < 2000){aa += 1900;}
	
	if(dd<10){dd="0"+dd;}
	if(mm<10){mm="0"+mm;}	
	//var fe= dd + "/" + mm + "/" + aa;	
	//var fe = dd+""+mm+""+aa;
	var fe = aa+""+mm+""+dd;
	//$('dia').innerHTML = fe;
	verEspecial(fe)
	/*for(var i=0; i<Esp.length; i++){
		var E = Esp[i].split("|");
		if(E[0]==fe){$('esEspecial').innerHTML = E[1]; }
		else{$('esEspecial').innerHTML = ""; }
	}
	return;*/
}

sonDestacados("","","","","","","","","","menuD");


function sonDestacados(id_mza,fecha,numero,caratula,voces,enlace,circ,trib,sede,accion){

	var parametros = "funcion=sonDestacados";
	parametros+= "&id_mza=" + encodeURIComponent(id_mza);
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&numero=" + encodeURIComponent(numero);
	parametros+= "&caratula=" + encodeURIComponent(caratula);
	parametros+= "&voces=" + encodeURIComponent(voces);
	parametros+= "&enlace=" + encodeURIComponent(enlace);
	parametros+= "&circ=" + encodeURIComponent(circ);
	parametros+= "&trib=" + encodeURIComponent(trib);
	parametros+= "&sede=" + encodeURIComponent(sede);
	parametros+= "&accion=" + encodeURIComponent(accion);
	
	ajax = crearInstancia();   
    if(ajax){
		ajax.abort();
		var url = "funciones/mendoza.php";
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
        	if(ajax.readyState==4 && ajax.status==200){
            	var resp = ajax.responseText;
				$('esBol').innerHTML = resp;
				
				var R = resp.split("@@");
				if(R[0]!=""){$('menuV').innerHTML = R[0]; }
				if(R[1]!=""){$('esBol').innerHTML = R[1]; }
				if(R[2]!=""){$('dia').innerHTML = R[2]; }
				
            }//(ajax.readyState==4 && ajax.status==200)
        }//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
    }else{alert("No se pudo crear la instancia"); }    
}

function buscaBoletin(id_mza,fecha,accion){
	if(fecha!=""){
		//var F = fecha.split("/"):
		var fe =  fecha.replace(/\//g, "");
		verEspecial(fe);
		$('dia').innerText = $(fecha).innerText; 
		sonDestacados("",fecha,"","","","","","","",accion);
	}
}

function verEspecial(fe){
	for(var i=0; i<Esp.length; i++){
		var E = Esp[i].split("|");
		if(E[0]==fe){$('esEspecial').innerHTML = E[1]; }
		else{$('esEspecial').innerHTML = ""; }
	}
	return;
}

</script>

</body>
</html>
