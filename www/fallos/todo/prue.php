<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta charset="UTF-8"> 
	<link href="../../fuentes/minionpro/minion.css" rel="stylesheet">
	<title>Gobierno</title>

	<style>
	
	*{box-sizing:border-box; margin:0; padding:0;  /*font-family:Arial, Helvetica, sans-serif*/}

	body{width:95%; margin:0 auto; padding:0 0px; border-top:4px solid #5480B9;}

	#top{padding:10px 0;}
	#top h1{color:#000000; display:inline; border-bottom:3px solid #e1e6f0; font-size:1.5em !important; font-family:inherit; margin:10px 0 0 15px; }
	#top h2{color:#1B60AD; font-size:1em !important; font-weight:bold; margin-top:1px; margin-left:15px; font-family:inherit; }


	h1{font-size:2em; font-weight:bold;  /*margin:.67em 0;*/ }
	h2{font-size:1.5em; font-weight:bold; /*margin:.75em 0 */}
	h3{font-size:1.17em; font-weight:bold; /*margin:.83em 0*/ }
	h4{font-size:1em; font-weight:bold;/*margin:1.12em; 0*/ }
	h5{font-size:.83em; font-weight:bold; /*margin:1.5em 0*/ }
	h6{font-size:.75em; font-weight:bold;/* margin:1.67em 0 */}
	
	
	#pie p{font-size:12px; text-align:right; padding:3px 20px; line-height:100%; background-color:#3e3e3e; color:#CCCCCC;  }
	#pie p a{color:inherit; text-decoration:none; }
	#pie p a:hover{color:#FFFFFF; }


	
	
	#myBtn {display:none; position:fixed; bottom:20px; right:3px; z-index: 99; font-size: 12px; border: none; outline: none; color: white; cursor: pointer; padding: 0px 3px; border-radius: 2px; background-color:#e6f4fe; }

	#myBtn:hover {background-color: #555; background-color:#666666; }
    
	.menuh{overflow: hidden; background-color:#34495E; }
	.menuh a{font-family:Arial, Helvetica, sans-serif; float:left; display: block; color:#FFFFFF; 
		text-align:center; padding:8px 16px; text-decoration:none; font-size:14px; line-height:24px;  }
	.menuh a:hover{background-color:#2d3e50; color:#FFFFFF; }

	.menuh a.active{background-color:#b83e22; color:white; }
/*
.menuh .icon {display:none; }
.menuh a img{height:auto; border:0; vertical-align: middle; max-height:22px; min-width:22px; }
*/

.c40, .c60 {float:left; margin-top:3px;}

.c40{width:40%; }
.c60{width:60%; }

.izq{text-align:left; }
.cen{text-align:center; }
.der{text-align:right; }

/* Clear floats after the columns */
.row:after {content:""; display:table; clear:both; }

.content{padding:16px 30px;}

.sticky {position: fixed; top: 0; width:95%; } /*mismo ancho que body*/
.sticky + .content{padding-top: 60px; }

#caratula{padding: 15px 20px 15px 20px; text-align:left; color:#000000; font-weight:bold; line-height:120%;
background-color:#FFFFFF; border-bottom:2px solid #DDDDDD; font-size: 15px; }

.sentencia{padding:0px 30px 0px 30px; border-bottom:1px solid #ddd; }

.origen{text-align:center; font-weight:bold; font-size:117.8%; font-weight:700; line-height:23px; }



.info{background-color:#E0E6EF; margin:30px 0 10px 0; padding:7px; border-radius:7px;}
.info .descripcion{margin:10px 0; display:none; padding:5px 10px; }
.info .barra{font-weight:normal; color:#0000FF; cursor:pointer; }



@media screen and (max-width:600px) {
	.menuh{display:none; }
}

</style>
</head>


<body id="esbody">

<!--<button title="Subir" onclick="topFunction()" id="myBtn"><img src="../images/top.png" height="19"></button>-->

<div id="top" class="row">	
	<div class="c60 nover"><img src="../images/logo_biblio.png"></div>	
	<div class="c40 nover"> </div>
	
</div><!--top-->	
<div id="fijo">
	<div id="menuh" class="menuh">
		<a href="#rfecha03" id="JC">fecha03 - Octavo Juzgado Civil</a><!-- http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=5255021736 -->
		<a href="#rfecha02" id="CC">fecha02 - Tercera C&aacute;mara Civil</a><!-- http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6088816157 -->
		<a href="#rfecha01" id="SC">fecha01 - Suprema Corte Sala Primera</a><!-- http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6609399057 -->
	</div><!--menuh-->
	
	<div id="caratula">CARATULA<BR>CARATULA<BR></div>
</div><!--fijo-->

<div class="content">

	<a id="rfecha01" class="ancla"></a>	
	<div id="fecha01">
		<div class="origen">SUPREMA CORTE DE JUSTICIA - SALA PRIMERA</div>
		
		<div class="info">
			<a id="afecha01" class="barra" onClick="cbiaVer(this.id)">[+] <span style="color:#999999; font-size:75%; ">&nbsp;&nbsp;&nbsp;Informaci&oacute;n</span></a>
			<div id="dfecha01" class="descripcion">				
				<p><b>RESPONSABILIDAD CIVIL - ACCIDENTE DE TRANSITO - GUARDIAN DE LA COSA - CONDUCTOR - FACTORES ATRIBUTIVOS DE RESPONSABILIDAD - PRINCIPIO DE CONGRUENCIA</b></p>
				<p>En un proceso por da&ntilde;os y perjuicios derivados de un accidente de tr&aacute;nsito, no es arbitraria y no viola el principio de congruencia, la sentencia que analiza la responsabilidad del demandado a la luz del art. 1109C.C., si no surge de los t&eacute;rminos de la demanda ni de su contestaci&oacute;n que el actor lo haya demandado en calidad de guardi&aacute;n de la cosa riesgosa (en lugar de conductor), y su actividad probatoria tampoco estuvo dirigida a acreditar que debe responder en virtud de un factor objetivo de atribuci&oacute;n.</p>					
			</div>
		</div><!--info-->
		
		<div class="texto">TEXTO</div>
	</div><!--fecha01-->
	
	<!----------------------------------------------------------------------------------------------------------------------------------->
	
	<a id="rfecha02" class="ancla"></a>	
	<div id="fecha02">
		<div class="origen">SEGUNDA CAMARA EN LO CIVIL</div>
		<div class="info">INFO</div>
		<div class="texto">TEXTO</div>
	</div><!--fecha02-->
	
	<!----------------------------------------------------------------------------------------------------------------------------------->
	
	<a id="rfecha03" class="ancla"></a>	
	<div id="fecha03">
		<div class="origen">PRIMER JUZGADO EN LO CIVIL</div>
		<div class="info">INFO</div>
		<div class="texto">TEXTO</div>
	</div><!--fecha02-->
	
	

</div><!--content-->



<div id="pie">PIE</div>
<script>
function $(element) {
	var element = document.getElementById(element);
 	return element;
}

window.onscroll = function(){menuFijo()};
var navbar = document.getElementById("fijo");
var sticky = navbar.offsetTop;

function menuFijo(){
	if(window.pageYOffset >= sticky){navbar.classList.add("sticky"); }
	else{navbar.classList.remove("sticky"); }
}

window.onload = function(){
	selecciona(""); //cuando entra por primera vez
	
	$('SC').onclick = function(){
		$('caratula').innerHTML = 'MORALES ALICIA BEATRIZ EN J&deg; 87.223/52.492 MORALES ALICIA BEATRIZ C/ OSEP P/ D. Y P. P/ RECURSO EXTRAORDINARIO PROVINCIAL';
		//document.getElementsByTagName("TITLE")[0].text = 'MORALES'
		selecciona("SC");
		
	}
	$('CC').onclick = function(){
		$('caratula').innerHTML = 'MORALES, ALICIA BEATRIZ C/ OBRA SOCIAL DE EMPLEADOS PÚBLICOS (OSEP) P/ DAÑOS Y PERJUICIOS';
		//document.getElementsByTagName("TITLE")[0].text = 'BARRERA'
		selecciona("CC");
	}
	$('JC').onclick = function(){
		$('caratula').innerHTML = 'MORALES ALICIA BEATRIZ C/ OBRA SOCIAL DE EMPLEADOS PUBLICOS (OSEP) Y OTS P/ D Y P';
		//document.getElementsByTagName("TITLE")[0].text = 'BARRERA'	
		selecciona("JC");	
	}
	
}

function cbiaVer(id){
	if(id.charAt(0)=="a"){
		var d = id.replace("a", "d"); 		
		var enlace = $(id).innerHTML; 
		var actual = enlace.substr(0, 3);
		if(actual=="[+]"){			//alert("si"); //return;	
			$(d).style.display = "block";
			$(id).innerHTML = enlace.replace("[+]", "[-]")
		}else{
			$(d).style.display = "none";
			$(id).innerHTML = enlace.replace("[-]", "[+]")
		}		
	}
	return;
}

function selecciona(id){
	var A = $('menuh').getElementsByTagName("A");
	var i;
	if(id==""){
		var www = location.href; 
		if(www!=""){
			var posicion = www.search("#");
			if(posicion>0){
				var fecha = www.substr(posicion);
				for(i=0; i < A.length; i++){
					if(A[i].href.search(fecha)>0){id = A[i].id; }
				}//for				
			}else{id="SC";}//(posicion>0)
		}//(www!="")
	}//id==""
	//alert(id);
	for(i=0; i < A.length; i++){
		if(A[i].className){A[i].classList.remove(A[i].className); }
		//else{}
	}//for
	$(id).classList.add("active");
}

</script>
</body>
</html>
