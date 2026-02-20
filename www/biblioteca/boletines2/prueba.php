<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link href="../interno/anexo/css/base.css" rel="stylesheet">
	<link href="../interno/anexo/css/estilos.css" rel="stylesheet">
	<!--<link href="../interno/anexo/css/prestamos.css" rel="stylesheet">-->
	<script language="javascript" type="text/javascript" src="../interno/anexo/funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="../interno/anexo/funciones/inicio.js"></script><!--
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
#menuV.sidebar a{display:block; text-align:center; font-size:17px;padding:10px;  }
#menuV.sidebar a.active{color:#FFFFFF; background-color:#34495e; font-weight:bold;  }

.item{padding:10px 0; border-bottom:1px dotted #000; }

.contador{margin:0; padding:0 10px; text-align:right; color:#2980b9; font-weight:normal; font-size:12px; }

.linea, .caratula{text-align:justify; }
.caratula{font-size:18px; font-weight:bold; text-align:justify; padding:10px 0; }
.enlace{text-align:right; padding:0 10px; }
.voces{padding:10px 0; text-align:justify; }
html body#esbody div#content.content div.row div#Der.c80 div.container{background-color:#FFFFFF !important; }

.dia{color:#FF9900; font-size:26px; font-weight:bold; padding:0 5px 10px 20px ; }

.item div.voces div.sum{margin:10px 0 15px 0; }
.item div.voces div.sum div.text{}


#myBtn {
  display:none;
  position:fixed;
  bottom:20px;
 /* right: 30px;*/
  right:10px;
  z-index: 99;
  font-size: 12px;
  border: none;
  outline: none;
	  /*background-color: red;
  background-color:rgba(2, 62, 104, 0.6);*/
  color: white;
  cursor: pointer;
  padding: 0px 3px;
  border-radius: 2px;
  background-color:#e6f4fe;
}

#myBtn:hover {
  background-color: #555; background-color:#666666;
}
</style>
	
</head>

<body id="esbody">
<button title="Go to top" onclick="topFunction()" id="myBtn"><img src="images/top.png" height="20"></button>
<a  id="arriba"></a>	
<div class="header row" >
	<a href="#"><img class="imagen" src="../interno/anexo/images/logo_biblio.png"></a>
</div>

<div id="navbar"><a title="Inicio" href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php"><i class="fas fa-home"></i> Biblioteca</a><a title="Boletines Diarios" href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Boletines Diarios</a></div>
<!--<div id="menuD" class="fixed"></div>-->

<div id="content" class="content">			  
	<ul class="breadcrumb">
		<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>	 
		<li><a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Biblioteca</a></li>
		<li>Mendoza: Destacados</li>
	</ul>
	
	<div class="row">
		<div id="Izq" class="c20">				
			<div class="sidebar" id="menuV"></div>
		</div><!--Izq -->
		
		
		
		<div id="Der" class="c80">
				<div class="dia">DESTACADOS DE MENDOZA: <span id="dia"></span></div>
			<div class="container">
				<div id="esBol"></div>
			</div><!--container-->
		
		</div><!--Derecha -->
	
	</div>
	
	
		</div><!--sonDatos-->
	
	

<a id="abajo"></a>
</div><!--content-->

<script type="text/javascript">





//menuBib();

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
window.onscroll = function() {menufijo();};
	 
	


//destacados(f);

//diaHoy();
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
	var fe= dd + "/" + mm + "/" + aa;	
	$('dia').innerHTML = fe;
	return;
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
		var url = "funciones/prueba2.php";
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
        	if(ajax.readyState==4 && ajax.status==200){
            	var resp = ajax.responseText;
				$('esBol').innerHTML = resp;
				//return;
				
			//	if(accion=="menuD"){
					var R = resp.split("@@");
					if(R[0]!=""){$('menuV').innerHTML = R[0]; }
					if(R[1]!=""){$('esBol').innerHTML = R[1]; }
		//		}
				
            }//(ajax.readyState==4 && ajax.status==200)
        }//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
    }else{alert("No se pudo crear la instancia"); }    
}

function buscaBoletin(id_mza,fecha,accion){
	if(fecha!=""){
		$('dia').innerText = $(fecha).innerText; 
		sonDestacados("",fecha,"","","","","","","",accion);
	}
}


// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
  /*  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        document.getElementById("myBtn").style.display = "block";
    } else {
        document.getElementById("myBtn").style.display = "none";
    }*/
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}
</script>

</body>
</html>
