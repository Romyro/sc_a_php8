<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>BOLET&Iacute;N</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">

<script language="javascript" type="text/javascript" src="funciones/ajax.js" ></script>
<script language="javascript" type="text/javascript" src="funciones/richtext.js" ></script>
<style>

#tipo{background-color:#099ad9; color:#FFFFFF; font-size:16px; text-align:right; padding:10px 20px; font-weight:bold; }


.vertical-menu{width:99.9%; }

.vertical-menu a { margin:5px 0;
  background-color: #eee;
  color: black;
  display: block;
  padding: 12px;
  text-decoration: none;
  border:1px solid #FFCC00;
}

.vertical-menu a:hover {
  background-color: #ccc;
}

.vertical-menu a.active {
  background-color: #4CAF50;
  color: white;
}

</style>
</head>
<body>

<!-- Header -->
<div class="header">
   <span class="ti1">PODER JUDICIAL MENDOZA</span>
   <span class="ti2">SUPREMA CORTE DE JUSTICIA</span>
   <span class="ti3">BIBLIOTECA MART&Iacute;N ZAPATA</span>
</div>

<div id="tipo">TIPO</div>
<!-- Navigation Bar -->
<div class="navbar">
  <a href="/biblioteca/boletines2/index.php" target="_blank">Bolet&iacute;n Diario</a>
  <a id="lDoctrinas" href="#">Doctrina</a>
  <a id="lFallos" href="#">Fallos</a>
  <a id="lVer" href="#">Ver Bolet&iacute;n</a>  
</div>

<div id="esPrincipal">

  <div class="side">   
	<div class="vertical-menu">
	  <a href="#" class="active" id="tipoenmenu">Home</a>
	  <a id="lCargar" href="#">Cargar</a>
	  <a id="lModificar" href="#">Modificar</a>
	  <a id="lEliminar" href="#">Eliminar</a>
	  <a id="lConsultar" href="#">Consultar</a>
	</div><!--vertical-menu-->
  </div><!--side-->
  
  
  <div class="main">
  	<h2 id="esTit">DOCTRINA / FALLOS</h2>
	
  	<div id="sonDatos">
		<div class="row">
			<div class="c15"><label> </label></div>
			<div class="c75"> </div>
			<div class="c10"> </div>
		</div>
		
		
		<div class="row">
			<div class="c15"><label for="fecha">Bolet&iacute;n Fecha</label></div>
			<div class="c75"><input type="text" id="fecha" readonly="" ></div>
			<div class="c10"><input type="image" id="lanzador" value=".."></div>
		</div>
		
		<!--DOCTRINA-->
		<div class="row">
			<div class="c15"><label for="titulo">T&iacute;tulo</label></div>
			<div class="c75"><textarea id="titulo" style="height: 100px;"></textarea></div>
			<div class="c10"> <input type="image" src="images/borrar.png" alt="Borrar" onclick="borra('titulo')"></div>
		</div>	
		
		<div class="row">
			<div class="c15"><label for="autor">Autor</label></div>
			<div class="c75"><input type="text" id="autor"></div>
			<div class="c10"> <input type="image" src="images/borrar.png" alt="Borrar" onclick="borra('autor')"></div>
		</div>
		<!--FIN DOCTRINA-->
			
		<!--FALLOS-->
		<div class="row">
			<div class="c15"><label for="numero">N&uacute;mero</label></div>
			<div class="c75"><input type="text" id="numero"></div>
			<div class="c10"> <input type="image" src="images/borrar.png" alt="Borrar" onclick="borra('numero')"></div>
		</div>
		
		<div class="row">
			<div class="c15"><label for="caratula">Car&aacute;tula</label></div>
			<div class="c75"><textarea id="caratula" style="height: 100px;"></textarea></div>
			<div class="c10"> <input type="image" src="images/borrar.png" alt="Borrar" onclick="borra('caratula')"></div>
		</div>	
		
		<div class="row">
			<div class="c15"><label for="voces">Voces</label></div>
			<div class="c75"><textarea id="voces" style="height: 100px;"></textarea></div>
			<div class="c10"> <input type="image" src="images/borrar.png" alt="Borrar" onclick="borra('voces')"></div>
		</div>
		
		<div class="row">
			<div class="c15"><label for="voces">Resumen / Sumario</label></div>
			<div class="c75"><textarea id="sumario" style="height: 100px;"></textarea></div>
			<div class="c10"> <input type="image" src="images/borrar.png" alt="Borrar" onclick="borra('sumario')"></div>
		</div>
		
		<div class="row">
			<div class="c15"><label for="origen">Origen</label></div>
			<div class="c75"><input type="text" id="origen"></div>
			<div class="c10"> <input type="image" src="images/borrar.png" alt="Borrar" onclick="borra('origen')"></div>
		</div>				
		<!--FIN FALLOS-->
		
		<div class="row">
			<div class="c15"><label for="editorial">Editorial</label></div>
			<div class="c75"><input type="text" id="editorial"></div>
			<div class="c10"> <input type="image" src="images/borrar.png" alt="Borrar" onclick="borra('editorial')"></div>
		</div>			
		
		
		<div class="row">
			<div class="c15"><label for="enlace">Enlace</label></div>
			<div class="c75"><input type="text" id="enlace"></div>
			<div class="c10"><input type="image" src="images/borrar.png" alt="Borrar" onclick="borra('enlace')"></div>
		</div>				
		
	</div><!--sonDatos-->
  
  
  
  
  
  
   <p>&nbsp;</p>
   <p>&nbsp;</p>
   <p>&nbsp;</p>
   <p>&nbsp;</p>
   <p>&nbsp;</p>
   <p>&nbsp;</p>
   <p>&nbsp;</p>
   <p>&nbsp;</p>
   <p>&nbsp;</p>
   <p>&nbsp;</p>
  
  
  
    
    <h5>Title description, Dec 7, 2017</h5>
    <p>Some text..</p>
    <p>Sunt in culpa qui officia deserunt mollit anim id est laborum consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.</p>    
  </div><!--main-->
  
  
</div><!--esPrincipal-->

<!-- Footer -->
<div class="footer">
  <h2>Footer</h2>
</div>

<script language="javascript" type="text/javascript">
$('sonDatos').style.display = "none";
// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function(){scrollFunction()};

function scrollFunction(){
	if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){$('bTop').style.display = "block"; }
	else{$('bTop').style.display = "none"; }
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}


Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});



if(window.addEventListener){
	window.addEventListener("load", losAa); //los años para el select
	window.addEventListener("load", limpiar); 
	window.addEventListener("load", inicio); 
}else if(window.attachEvent){
	window.attachEvent("onclick", losAa); 
	window.attachEvent("onclick", limpiar); 
	window.attachEvent("onclick", inicio); 
}




function borra(o){
	var t = $(o).type; //alert(t);	
	if(t=="select-one"){$(o).value = "0"; }
	if(t=="text" || t=="textarea"){$(o).value = ""; }
	if(o=="numero"){$('subnum').value = "0"; }
	if(o!="fecha"){$(o).focus();}
}


function limpiar(){
	var T = document.getElementsByTagName("INPUT");
	for (i = 0; i < T.length; i++) {if (T[i].type == "text"){T[i].value = "";}}
	var S = document.getElementsByTagName("SELECT");
	for (i = 0; i <S.length; i++) {if (S[i].type == "select-one"){S[i].value = "0";}}
	var Ta = document.getElementsByTagName("TEXTAREA");
	for (i = 0; i < Ta.length; i++) {if (Ta[i].type == "textarea"){Ta[i].value = "";}} 
	borraHijos($('Respuesta'));
	return;
}

function inicio(){
	
	$('esTip').style.display = "none";
	$('esNum').style.display = "none";
	$('esAaa').style.display = "none";
	$('esFec').style.display = "none";
	$('esTem').style.display = "none";
	$('esBot').style.display = "none";
	return;
}

</script>
</body>
</html>
