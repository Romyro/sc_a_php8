<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
 	<!--<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>-->

	<title>EDITORIALES</title>
	
	
	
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

#pie{text-align:right; padding:10px 15px 5px 15px; font-size:12px; line-height:normal; }
#pie p, #pie p br{color:#939eb4; }
#pie p a{font-size:inherit; line-height:inherit; }

html body#esbody{padding-bottom:5px; }

a{color:#2980B9; font-size:inherit; }
a:hover{color:#3997D3; }


@media screen and (max-width: 600px) {

*{padding:0; margin:0; /*line-height:normal;*/}

.imagen{height:40px; }
.header, .breadcrumb, #pie{display:none; }
#navbar a:not(:first-child) {display: none; }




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


}

#cuerpo{padding:0 25px; }


div.gallery{border: 1px solid #ccc; }

div.gallery:hover{border: 1px solid #777; }

div.gallery img{width: 100%; height: auto; }

div.desc{padding: 15px; text-align: center; }


.responsive{padding: 0 6px; float: left; width: 24.99999%; } /* 4 columnas */

@media only screen and (max-width: 700px) {
  .responsive {
    width: 49.99999%;
    margin: 6px 0;
  }
}

@media only screen and (max-width: 500px) {
  .responsive {
    width: 100%;
  }
}

.clearfix:after {
  content: "";
  display: table;
  clear: both;
}

.rubinzal{background-color:#0033CC; }
.thomson{background-color:#FE7E00; }
.pcivil{background-color:#1e5eb4; }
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
	
    <div id="cuerpo">
    
      <h1>EDITORIALES ONLINE</h1>
      <h2>Suscripciones Vigentes</h2>
      
      <div class="responsive"><div class="gallery">
      	<a href="https://ar.lejister.com/" target="_blank" title="lejister.com"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/lejister/lejister250x50.gif" width="250" height="50"  name="Lejister"></a>
       </div></div>
       
       <div class="responsive"><div class="gallery">
       	<a href="https://ar.microjuris.com/" target="_blank" title="Microjuris"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/microjuris/microjuris799x160.gif" width="799" height="160" name="Microjuris"></a>
       </div></div>
       
       <div class="responsive"><div class="gallery rubinzal">
       	<a href="https://www.rubinzalonline.com.ar/index.php" target="_blank" title="Rubinzal Online"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/rubinzal/rubinzal257x50.gif" width="257" height="50" title="Rubinzal"></a>
       </div></div>
       
       <div class="responsive"><div class="gallery thomson">
       	<a href="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1" target="_blank" title="Thomson Reuters - La Ley"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/thomson/thomson250x50.gif" width="250" height="50" name="La Ley"></a>
       </div>
       
       </div><div class="clearfix"></div>
      
      
     
      <h2>Acceso Gratuito</h2>
      
      <div class="responsive"><div class="gallery">
      	<a href="http://www.saij.gob.ar/" title="Servicio Argentino de Información Jurídica" target="_blank"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/saij/saij250x50.gif" width="250" height="50"></a>
      </div></div>
       
      <div class="responsive"><div class="gallery">
      	<a href="https://www.pensamientocivil.com.ar/" title="Pensamiento Civil" target="_blank"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/pcivil/pcivil400x80.gif" width="400" height="80"></a>
      </div></div>
      
      <div class="responsive"><div class="gallery">
      	<a href="http://www.pensamientopenal.com.ar/" title="Revista Pensamiento Penal" target="_blank"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/ppenal/ppenal300x60.gif" width="300" height="60"></a>
      </div></div>
      
      <div class="responsive"></div>
      <div class="clearfix"></div>
      
      
    
    </div><!--cuerpo-->
	
	
<div id="pie">
<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>
Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
</div>	
		
	
	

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


//var Esp = ["20191220|MATERIA LABORAL"];


//menuBib();

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
window.onscroll = function() {menufijo2()};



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

</script>

</body>
</html>
