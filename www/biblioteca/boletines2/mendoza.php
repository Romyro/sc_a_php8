<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
 	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>

	<title>BOLETIN MENDOZA</title>
	
	
	
<style>@charset "utf-8";

*{margin:0; padding:0; box-sizing:border-box; font-family: 'Font Awesome 5 Free', Arial, Helvetica, sans-serif;  line-height:1.5; }

body{width:100%; margin:0 auto; border-top:5px solid #5480B9; border-bottom:5px solid #5480B9; background-color:#FFFFFF; }

::before, ::after {box-sizing:inherit;}

.header{padding:5px 0; }

#navbar{overflow:hidden; background-color:#34495E; color: #f1f1f1; }

#navbar a{float:left; display:block; color:#f2f2f2; text-align:center; text-decoration:none; padding: 6px 15px 6px 15px !important;
font-size: 15px; font-weight: normal; font-family: "Font Awesome 5 Free", Arial, Helvetica, sans-serif;  }

#navbar a:hover{background-color:#ddd; color:black; }

#navbar a.active{background-color:#4CAF50; color:white; }

.content{padding:16px 30px; }

.sticky{position:fixed; top:0;
  width:100%; /* Igual al ancho del body menos los padding laterales ->94-6=88 */
}

.sticky + .content{padding-top:60px; }    

.row::after {
    content: "";
    display: table;
    clear: both;
}

.imagen{height:auto; vertical-align:middle; border:0; }


ul.breadcrumb{background-image:url(../images/arrow_breadcrumb.png); background-color:#F1F1F1;
background-repeat:no-repeat; background-position: 7px 12px; background-size: 12px 12px; margin:5px 0;
padding: 5px 5px 5px 25px; font-size:15px; line-height:25.2px; font-weight:500; }

ul.breadcrumb li {
  display: inline-block;
  font-size: 15px;
  color:#939eb4;
  line-height:180%;
}

ul.breadcrumb li+li:before {
  padding: 5px;
  color: #939eb4;
  content: "/\00a0";
}

ul.breadcrumb li a {  
  color: #2980b9;
  line-height:25.2px;
  font-size:15px;
  text-decoration:none;
}
ul.breadcrumb li a:hover {
  color: #01447e;
  text-decoration: underline;
}

/* FORMULARIOS */
.container{
    border-radius: 5px;
    background-color: #f4f4f4;
    padding: 20px 25px;
    border: 1px solid #f1f1f1;
}


input[type=text], select, textarea {
  width:100%;
  padding:8px 10px;
  border:1px solid #ccc;
  border-radius:4px;
  resize:vertical;
  font-size:14px;
}

label, .eti {
  display:inline-block; color:#2980b9; font-weight:normal; font-size:14px; padding:0 5px 0 0; 
}



.boton{width:20%; }
input[type=submit], input[type=button] {
  background-color:#4CAF50;
  color:white;
  padding:10px 20px;
  border:none;
  border-radius:4px;
  cursor:pointer;
}

input[type=button]{/*width:100%;*/}

input[type=submit]:hover, input[type=button]:hover{ background-color:#45a049; }


.c01, .c05, .c10, .c15, .c18, .c20, .c22, .c23, .c25, .c30, .c33, .c34, .c35, .c40, .c45, .c50, .c55,
.c60, .c65, .c70, .c75, .c80, .c84, .c85, .c90, .c95 {float:left; margin-top:3px;}

.c01{width:1%; }  
.c05{width:5%; } 
.c10{width:10%; } 
.c15{width:15%; }
.c18{width:18%; }
.c20{width:20%; }
.c22{width:22%; }
.c23{width:23%; }
.c25{width:25%; }
.c30{width:30%; }
.c33{width:33%; }
.c34{width:34%; }
.c35{width:35%; }
.c40{width:40%; }
.c45{width:45%; }
.c50{width:50%; }
.c55{width:55%; }
.c60{width:60%; }
.c65{width:65%; }
.c70{width:70%; }
.c75{width:75%; }
.c80{width:80%; }
.c84{width:84%; }
.c85{width:85%; }
.c90{width:90%; }
.c95{width:95%; }

.izq{text-align:left; }
.cen{text-align:center; }
.der{text-align:right; }

/* esRespuesta */

#esRespuesta{padding:30px 0; }

.coincidencias{padding: 5px 0 8px 5px; border-bottom: 1px solid #2980B9; }

.trabajo {
	color:#2980B9;
	font-size:13px;
    background-attachment: scroll;
    background-clip: border-box;
    background-image: none;
    background-origin: padding-box;
    background-position: 0 0;
    background-repeat: repeat;
    background-size: auto auto;
	background-color:#EEE;
	text-align: right;    
	padding:3px 13px 3px 1px;
}

.ejemplar {
    text-align: justify;
   	padding: 20px 5px;
    border: 1px solid #E7F2FA;
	margin-top:2px;
	margin-bottom:10px;
	border-radius: 5px;
}

.renglon {
    border-bottom: 0px dotted #F1F1F1;
	padding-left:20px;
}

.titulo {
    font-weight: bold;
    line-height: 150%;
    font-size: 17px;
    border-bottom: 1px dotted #F1F1F1;
	padding-left:20px;
}


.eti{color:#2980b9; font-weight:normal; font-size:14px; padding:0 5px 0 0;  display:inline-block; }


.pag{text-align:right; padding-right:5px; }

.observa{font-size:14px; line-height:normal; padding-top:5px; padding-bottom:5px;}

.indice{padding:10px 20px 15px 20px; border-top:1px dotted #C4E0F2; text-align:justify }


.indice .row div.c90{font-size:16px; }
.tit{text-align:justify; padding-right:5px; font-size:16px!important }
.unidad{margin:15px 0 20px 0; }
a, .trabajo{color:#2980B9; font-size:inherit; }
a:hover{color:#3997D3; }

.conteo{font-size:12px; text-align:left; color:#999999; padding:2px 0px; }


#Derecha, #Izquierda{float:left; margin-top:3px; width:50%; }

/* BOTON IR ARRIBA  */




#irArriba{display: none; position: fixed; bottom: 20px; right:5px; z-index: 99; font-size:24px; border: none; outline: none; color:#2980B9; cursor:pointer; 
line-height:normal; margin:0; padding:0; background-color:transparent; }

#irArriba:hover{color:#555; }

.container{padding:10px 30px !important; }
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
.voces{padding:15px 0 5px 0; text-align:justify; }
html body#esbody div#content.content div.row div#Der.c80 div.container{background-color:#FFFFFF !important; }

.dia{color:#FF9900; font-size:26px; font-weight:bold; padding:0 5px 10px 20px ; }

.item div.voces div.sum{margin:10px 0 15px 0; }
.item div.eslink{text-align:right; padding-right:10px; }

#esBol .encabeza{font-size:22px; font-weight:bold; padding:10px 5px 10px 0px; color:#344A5E; margin:0; border-bottom:3px double #344A5E; }

#pie{text-align:right; padding:10px 15px 5px 15px; font-size:12px; line-height:normal; }
#pie p, #pie p br{color:#939eb4; }
#pie p a{font-size:inherit; line-height:inherit; }

html body#esbody div#content.content{padding-bottom:5px; }
html body#esbody{padding-bottom:5px; }



@media screen and (max-width: 600px) {

*{padding:0; margin:0; /*line-height:normal;*/}

.imagen{height:40px; }
.header, .breadcrumb, #pie{display:none; }
#navbar a:not(:first-child) {display: none; }
#Izq.c20{display:none; }

#content.content{padding:25px 0 !important; }

#Der.c80{width:100%; }

#Der.c80, .container, .dia{padding:5px !important; }

.dia, .encabeza{font-size:15px !important; }

.caratula{padding:10px 0 15px 0; }
.linea{padding:5px 0; }
.voces{padding:10px 0 5px 0; }
 
.caratula, .linea, .voces{font-size:14px; font-weight:normal; text-align:left; }
#irArriba{  display: none;
  position: fixed;
  bottom: 20px;
  right: 30px;
  z-index: 99;
  font-size: 18px;
  border: none;
  outline: none;
  background-color: red;
  color: white;
  cursor: pointer;
  padding: 15px;
  border-radius: 4px;}

div.linea.enlace{padding:5px; }
}


</style>
	
</head>

<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>	
<div class="header row" >
	<a href="#"><img class="imagen" src="../interno/anexo/images/logo_biblio.png"></a>
</div>

<div id="navbar"><a title="Inicio" href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php"><i class="fas fa-home"></i> Biblioteca</a><a title="Boletines Diarios" href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Boletines Diarios</a></div>
<!--<div id="menuD" class="fixed"></div>-->

<div id="content" class="content">			  
	<ul class="breadcrumb">
		<!--<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>	 -->
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Biblioteca</a></li>
		<li>Mendoza: Destacados</li>
	</ul>
	
	<div class="row">
		<div id="Izq" class="c20">				
			<div class="sidebar" id="menuV"></div>
		</div><!--Izq -->
		
		
		
		<div id="Der" class="c80">
				<div class="dia">DESTACADOS <span id="esEspecial"></span> MENDOZA: <span id="dia"></span></div>
			<div class="container">
				<div id="esBol"></div>
			</div><!--container-->
		
		</div><!--Derecha -->
	
	</div>
	
<div id="pie">
<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>
Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
</div>	
		</div><!--sonDatos-->
	
	

<a id="abajo"></a>
</div><!--content-->

<script type="text/javascript">
//Get the button
var mybutton = document.getElementById("irArriba");

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}


function menufijo2() {
  
  if(window.pageYOffset >= sticky){navbar.classList.add("sticky"); } 
  else{navbar.classList.remove("sticky"); }
  
  if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){mybutton.style.display = "block"; } 
  else{mybutton.style.display = "none"; }
  
}


var Esp = ["20191220|MATERIA LABORAL"];


//menuBib();

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
window.onscroll = function() {menufijo2()};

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
