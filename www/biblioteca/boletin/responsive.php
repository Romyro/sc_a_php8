<?php header ('Content-type: text/html; charset=utf-8'); ?>
<!DOCTYPE html>
<html>
<head>
<title>RESPONSIVE</title>

<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>

<link rel="stylesheet" href="../../fuentes/awesome/css/all.css">
<link rel="stylesheet" href="../../ejemplos/responsive/css/base.css">

<style>
</style>

</head>
<body id="esBody">

<div class="header">
  
	<a class="biblio-logo" href="http://www.jus.mendoza.gov.ar/"><img src="images/logo_biblio.png"></a>
	
  	<div class="mas" style="font-family:'Segoe UI',Arial,sans-serif">THE WORLD'S LARGEST WEB LAW SITE</div>  	

</div>

<div id="navbar">
      <a href="#" title="Home"><i class="fas fa-home"></i>&nbsp; Biblioteca</a>
      <a href="#" title="Boletines">Boletines</a>
      <a href="#" title="Doctrina">Doctrina</a>
      <a href="#" title="Servicios">Servicios</a>
      <a href="#" title="Más">Más</a>	
</div>

<div  class="cuerpo">
	<div id="izq">
		<!--<div ">
			<h2>BOLETINES</h2>
		</div>-->
		
		<div id="sidenav" class="sidenav">
			<div id="leftmenuinner" >
				<div id="leftmenuinnerinner">
				  <a class="active" href="#home">Home</a>
				  <a href="#news">News</a>
				  <a href="#contact">Contact</a>
				  <a href="#about">About</a>
				</div>
			</div>
		</div>
	</div><!--id="izq"-->
	
	
	
	<div id="der">
		<div id="main">
			
			<h1 id="esFecha"></h1>
			<div id="esListado" class="w3-container" style="overflow-y:auto; height:auto;" ></div>
			<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
 	 	</div><!--id="main"-->
		

	</div><!--id=der-->
	
</div><!--cuerpo-->

<p>&nbsp;</p>

<!--<div class="footer" style="height:30px;">
  <p>Resize the browser window to see how the content respond to the resizing.</p>
</div>-->


<script type="text/javascript">

if(window.addEventListener){
	window.addEventListener("load", inicio); 
	 window.addEventListener("load", function(){fix_sidemenu(); });
	window.addEventListener("scroll", function(){fix_sidemenu(); });
	window.addEventListener("resize", function(){fix_sidemenu(); });  
	window.addEventListener("touchmove", function(){fix_sidemenu(); }); 
	
}else if(window.attachEvent){
	window.attachEvent("onload", inicio); 
	
}

function inicio(){

	var hoy = esHoy(); //ajax
	//alert(hoy); //return;
	$('esFecha').innerHTML = "BOLET&Iacute;N DEL:" + hoy;	
	buscaBol("",hoy,"visibles"); //modelo3.js
		
}  


window.onscroll = function() {fijamenu()};

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

function fijamenu() {
  if (window.pageYOffset >= sticky) {
    navbar.classList.add("sticky")
  } else {
    navbar.classList.remove("sticky");
  }
}



function fix_sidemenu() {
	var w, top;
	w = window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth;	
	
	top = scrolltop();   //alert(top); 
	
	if(w < 993 && w > 600){
		if (top == 0) {
			// 5px del border-top de body + 100px height de header + 38px del #navbar 
			document.getElementById("sidenav").style.top = "143px";
		}
		if (top > 0 && top < 100) {
			document.getElementById("sidenav").style.top = (143 - top) + "px";      
		}
		
		if (top > 100) {
			document.getElementById("sidenav").style.top = document.getElementById("navbar").offsetHeight + "px";
			document.getElementById("der").style.paddingTop = "38px";
			document.getElementById("navbar").style.position = "fixed"; 
			document.getElementById("navbar").style.top = "0";
			/*el body tiene de ancho 94% y padding izquiero 3% y padding derecho 3% -> 94-6=88*/
			document.getElementById("navbar").style.width = "88%";
		} else {
	  		document.getElementById("der").style.paddingTop = "0";
	  		document.getElementById("navbar").style.position = "relative";
		}
	
		document.getElementById("leftmenuinner").style.paddingTop = "0"; //SCROLLNYTT
		
	}else {
		if (top == 0) {
	  		document.getElementById("sidenav").style.top = "143px";      
		}
		if (top > 0 && top < 66) {
	  		document.getElementById("sidenav").style.top = (143 - top) + "px";      
		}
		if (top > 66) {
	  		document.getElementById("sidenav").style.top = "38px";
	  		if (w > 992) {document.getElementById("leftmenuinner").style.paddingTop = "38px";} //SCROLLNYTT
	  		document.getElementById("der").style.paddingTop = "100px";    // entre 38 y 143
	  		document.getElementById("navbar").style.position = "fixed";
	  		document.getElementById("navbar").style.top = "0";
		} else {
	  		if (w > 992) { document.getElementById("leftmenuinner").style.paddingTop = (143 - top) + "px";} //SCROLLNYTT
	  		document.getElementById("der").style.paddingTop = "0";
			document.getElementById("navbar").style.position = "relative";
		}
	}
	//calcular altura del body según pantalla
	//altoBody()
}

function altoBody(){

	var wh = tamVentana(); // wh: [width, height]
	var w = wh[0];
	var h = wh[1]; //alert(h); 
	var alto = parseInt($('leftmenuinner').style.paddingTop);
	//alto+= 
	//alert(alto);
	var altofin = (h);
	$("sidenav").style.maxHeight = (altofin - 30) + "px";
	$('leftmenuinner').style.maxHeight = (altofin -30) + "px";
	//alert(altofin);
	
	
	
	return;
	
	var uc = (w - 11)/12; //width de cada una de las 12 columnas; 11 es el border interior de 1px de cada grid 
	var p = 0; //número del porcentaje
	p=(w - 2*uc)*100/w //ancho de la pantalla menos dos columnas, una para cada margen lateral
	$('esBody').style.maxWidth = p + "%";
	$('esBody').style.width = p + "%";
	p = (uc/2)*100/w; // mitad de una columna
	$('esBody').style.paddingRight =  p + "%";
	$('esBody').style.paddingLeft =  p + "%";
	p = (2*uc)*100/w //dos columnas
	$('sidenav').style.width = p + "%";
	$('leftmenuinner').style.width = p + "%";
	p = (2*uc*100/w) + (uc/2)*100/w
	$('belowtopnav').style.marginLeft = p + "%";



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
///////
function buscaBol(id,fecha,accion){//alert(dia)

	if(accion=="muestra"){
		var A = $('leftmenuinnerinner').getElementsByTagName("A");
		for(var i=0; i < A.length; i++){
			var f = A[i].innerText;
			var clase = A[i].className;
			A[i].className =  A[i].className.replace(" active", "");
			if(f==fecha){A[i].className += " active"; }				
		}//for
	
	}//accion==muestra


	var parametros = "funcion=buscaBol"
	parametros+= "&id=" + encodeURIComponent(id);
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&accion=" + encodeURIComponent(accion); 
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/modelo3.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){		
			//$('esListado').innerHTML = "";
			var resp = ajax.responseText; 
			if(resp==""){
				//$('esFecha').innerHTML = "No existen boletines disponibles"; 
				return;
			}
			var r = resp.split("@@");	
			$('leftmenuinnerinner').innerHTML+= r[0];
			$('esListado').innerHTML = r[1];
			$('esFecha').innerHTML = "BOLET&Iacute;N DEL: " + r[2];
			//alert(accion);
			if(accion=="visibles"){
				var A = $('leftmenuinnerinner').getElementsByTagName("A");
				for(var i=0; i < A.length; i++){
					var f = A[i].innerText;
					var clase = A[i].className;
					A[i].className =  A[i].className.replace(" active", "");
					if(f==r[2]){A[i].className += " active"; }				
				}//for
			}
			
		}//(ajax.readyState==4 && ajax.]status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
}


</script>


</body>
</html>
