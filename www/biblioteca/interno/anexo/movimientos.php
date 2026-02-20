<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link href="css/base.css" rel="stylesheet">
	<link href="css/estilos.css" rel="stylesheet">
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/inicio.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/movimientos.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/w3.js"></script>
	<title>MOVIMIENTOS</title>
	
	
	
<style>

.tab {
  overflow: hidden;
  /*border: 1px solid #ccc;*/
  background-color: #f1f1f1;
}

/* Style the buttons inside the tab */
.tab button {
  background-color: inherit;
  float: left;
  border: none;
  outline: none;
  cursor: pointer;
  padding: 7px 16px;
  transition: 0.3s;
  font-size: 15px;
  width: 20%;
  color:#2980b9;
}

/* Change background color of buttons on hover */
.tab button:hover {
  background-color: #ddd;
}

/* Create an active/current tablink class */
.tab button.active {
  background-color: #ccc;
}

/* Style the tab content */
.tabcontent {
  display: none;
  padding: 6px 12px;
  -webkit-animation: fadeEffect 1s;
  animation: fadeEffect 1s;
  border:1px solid #DDD;
  border-top:5px solid #CCC;
}


/* Tablas */
#tabla_porTodos{width:100%; margin:5px auto; border-spacing: 0;}

#tabla_porTodos tbody tr th{background-color:#99FF33; padding:16px 5px; font-size:14px; font-weight:bold; color:#828282; }

#tabla_porTodos > tbody:nth-child(1) > tr:nth-child(1) > th:nth-child(1), 
#tabla_porTodos > tbody:nth-child(1) > tr:nth-child(1) > th:nth-child(4), 
#tabla_porTodos > tbody:nth-child(1) > tr:nth-child(1) > th:nth-child(5){width:10%; }
#tabla_porTodos > tbody:nth-child(1) > tr:nth-child(1) > th:nth-child(2){width:35%; }

html body#esbody div#content.content div#porTodos.tabcontent table#tabla_porTodos tbody tr th

tr, td{text-align: justify;
border-bottom: 1px solid
    #ddd;
    padding: 10px 10px;
    vertical-align:middle;
}

tr:nth-child(2n) {
   /* background-color: #f1f1f1;*/
}

/* Fade in tabs */
@-webkit-keyframes fadeEffect {
  from {opacity: 0;}
  to {opacity: 1;}
}

@keyframes fadeEffect {
  from {opacity: 0;}
  to {opacity: 1;}
}
	
</style>
</head>

<body id="esbody">

<a  id="arriba"></a>	
<div class="header row" ><a href="#"><img class="imagen" src="images/logo_biblio.png"></a></div>
<div id="navbar"></div>
<div id="menuD" class="fixed"></div>

<div id="content" class="content">			  
	<ul id="caminoMigas" class="breadcrumb">
		<li><a href="#">Inicio</a></li>	 
		<li><a href="#">Biblioteca</a></li>
		<li><a href="#">Doctrina Laboral</a></li>
		<li>Consultas</li>
	</ul>
	
<h3>Movimientos</h3>

<div class="tab">
  <button class="tablinks" onclick="openMovimiento(event, 'porUsuario')">Por Usuario</button>
  <button class="tablinks" onclick="openMovimiento(event, 'porFecha')">Por Fecha</button>
  <button class="tablinks" onclick="openMovimiento(event, 'porRango')">Por Rango</button>
  <button class="tablinks" onclick="openMovimiento('porTodos')">Todos</button>
  <button class="tablinks" onclick="openMovimiento(event, 'porHistorial')">Historial</button>
</div>


<div id="porUsuario" class="tabcontent">
  <h3>Por Usuario</h3>
  <p>London is the capital city of England.</p>
</div>

<div id="porFecha" class="tabcontent">
  <h3>Por Fecha</h3>
  <p>Paris is the capital of France.</p> 
</div>

<div id="porRango" class="tabcontent">
  <h3>Por Rango</h3>
  <p>Tokyo is the capital of Japan.</p>
</div>


<div id="porTodos" class="tabcontent">
	<h3>Todos</h3>
	<table id="tabla_porTodos">
		<tr><th onclick="w3.sortHTML('#tabla_porTodos', '.item', 'td:nth-child(1)')" style="cursor:pointer">Inventario</th>
			<th onclick="w3.sortHTML('#tabla_porTodos', '.item', 'td:nth-child(2)')" style="cursor:pointer">Título</th>
			<th onclick="w3.sortHTML('#tabla_porTodos', '.item', 'td:nth-child(3)')" style="cursor:pointer;">Usuario</th>
			<th onclick="w3.sortHTML('#tabla_porTodos', '.item', 'td:nth-child(4)')" style="cursor:pointer">Prestado</th>
			<th onclick="w3.sortHTML('#tabla_porTodos', '.item', 'td:nth-child(5)')" style="cursor:pointer">Vencimiento</th>
		</tr>		
		<tr class="item">
			<td><p>12</p></td>
			<td><p>Título</p></td>
			<td><p>Usuario</p></td>
			<td><p>fECHA 1 </p></td>
			<td><p>Fecha2</p></td>
		</tr>	
		<tr class="item">
			<td><p>13</p></td>
			<td><p>Título</p></td>
			<td><p>Usuario</p></td>
			<td><p>fECHA 5 </p></td>
			<td><p>Fecha 6</p></td>
		</tr>
	</table>
</div>

<div id="porHistorial" class="tabcontent">
  <h3>Historial</h3>
  <p>Santiago está en Chile.</p>
</div>

	
	<div id="esRespuesta"></div><!--esRespuesta-->

<a id="abajo"></a>
</div><!--content-->

<script>


var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
window.onscroll = function() {menufijo()};

</script>


<script type="text/javascript">

function openMovimiento( id_aux) {
	var i, tabcontent, tablinks;
	tabcontent = document.getElementsByClassName("tabcontent");
	for (i = 0; i < tabcontent.length; i++) {
		tabcontent[i].style.display = "none";
	}
	tablinks = document.getElementsByClassName("tablinks");
	for (i = 0; i < tablinks.length; i++) {
		tablinks[i].className = tablinks[i].className.replace(" active", "");
	}
	document.getElementById(id_aux).style.display = "block";
	//evt.currentTarget.className += " active";
	
	if(id_aux=="porTodos"){
		var accion = id_aux;
		movimientos("","","","","",accion);
		
	}
	
}

/*
function openMovimiento(evt, id_aux) {
	alert(id_aux);

  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(id_aux).style.display = "block";
  evt.currentTarget.className += " active";
}

*/
</script>

<script type="text/javascript">
/*function openPage(pageName,elmnt,color) {
	
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablink");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].style.backgroundColor = "";
  }
  document.getElementById(pageName).style.display = "block";
  elmnt.style.backgroundColor = color;
  //elmnt.style.backgroundColor = "silver";
}

// Get the element with id="defaultOpen" and click on it
document.getElementById("defaultOpen").click();*/
</script>

</body>
</html>
