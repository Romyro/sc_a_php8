<?php
header ('Content-type: text/html; charset=utf-8');
?>

<!DOCTYPE html>
<html lang="es">
<head>	
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	
	<link href="../fuentes/awesome/css/all.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="base/css/base.css">
	<!--<link rel="stylesheet" type="text/css" href="base/css/ini.css">-->
    
	<script language="javascript" type="text/javascript" src="base/funciones/ajax.js"></script>	
	<script language="javascript" type="text/javascript" src="base/funciones/base.js"></script>
	
    <title>Mendoza</title>	

	<style>
    	
#vmenu a{
	background-color:#FFF;
	color: #2980B9;
	text-align: center;
	font-size: 17px;
	padding: 10px;
	cursor: pointer;
}
	
#vmenu a:hover{color: #3997D3; }
	
.encabeza {
    font-size: 22px;
    font-weight: bold;
    padding: 10px 5px 10px 0px;
    color: #344A5E;
    margin: 0;
    border-bottom: 3px double #344A5E;
}

.item {
    padding: 10px 0;
    border-bottom: 1px dotted #344A5E;
}

.caratula {
    font-size: 18px;
    font-weight: bold;
    text-align: justify;
    padding: 10px 0;
}
.linea {
    text-align: justify;
}

.voces {
    padding: 15px 0 5px 0;
    text-align: justify;
}

.enlace {
    text-align: right;
    padding: 0 10px;
}

#esBol{padding: 10px 30px !important; }
    </style>
</head>


<body id="esbody">

<a id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="base/images/logo_biblio.png"></a></div>

<div id="navbar" class="navbar"></div>

<div id="content" class="content">		

	<ul class="breadcrumb">
		<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>	 
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/ini.php">Biblioteca</a></li>
		<li id="breadFinal">Mendoza: Destacados</li>
	</ul>


	<div class="row">
	
		<div id="side">  
        	<div id="vmenu" class="vmenu"></div>
		</div><!--id="side"-->
	  
		<div id="main">
           <h2 id="esTitulo">DESTACADOS <span id="esEspecial"></span> MENDOZA: <span id="dia"></span></h2> 
           
				<div id="esBol"></div>
		</div><!--id="main"-->
	  
	</div><!--class="row"-->
		
		
	<div id="pie" class="row">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: </p><a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>
	</div>

</div><!--id=content-->

<script type="text/javascript">

esNavbar("nb_mza");

window.onscroll = function(){menufijo(); };

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
// Botón ir arriba
var mybutton = document.getElementById("irArriba");

var Esp = ["20191220|MATERIA LABORAL"];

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
	var fe = aa+""+mm+""+dd;
	//$('dia').innerHTML = fe;
	verEspecial(fe)
}

sonDestacados("","","","","","","","","","menuD");


function sonDestacados(id_mza,boletin,fecha,caratula,voces,enlace,circ,trib,sede,accion){

	var parametros = "funcion=sonDestacados";
	parametros+= "&id_mza=" + encodeURIComponent(id_mza);
	parametros+= "&boletin=" + encodeURIComponent(boletin);
	parametros+= "&fecha=" + encodeURIComponent(fecha);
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
		var url = "base/funciones/mza.php";
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
        	if(ajax.readyState==4 && ajax.status==200){
            	var resp = ajax.responseText;
				$('esBol').innerHTML = resp;
				
				var R = resp.split("@@");
				if(R[0]!=""){$('vmenu').innerHTML = R[0]; }
				if(R[1]!=""){$('esBol').innerHTML = R[1]; }
				if(R[2]!=""){$('dia').innerHTML = R[2]; }
				
            }//(ajax.readyState==4 && ajax.status==200)
        }//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
    }else{alert("No se pudo crear la instancia"); }    
}

function buscaBoletin(id_mza,boletin,accion){
	if(boletin!=""){
		var bo =  boletin.replace(/\//g, "");
		verEspecial(bo);
		$('dia').innerText = $(boletin).innerText; 
		sonDestacados("",boletin,"","","","","","","",accion);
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