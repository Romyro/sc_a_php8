<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/acordadas.js"></script>
<!----CALENDARIO---->
<script type="text/javascript" src="../calendario/calendar.js"></script>
<script type="text/javascript" src="../calendario/calendar-es.js"></script>
<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" />
<!--FIN CALENDARIO-->
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<!--
<link rel='stylesheet' href='https://use.fontawesome.com/releases/v5.7.0/css/all.css' integrity='sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ' crossorigin='anonymous'>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->
<style>

html body div.row div.main div.container div.row div.c15{text-align:right; }


</style>
</head>
<body>

<!-- Header -->
<div class="header">
  <h1>Arreglar tabla bib_acordadas</h1>
  
</div>

<!-- Navigation Bar -->
<div class="navbar">
	<a href='#' onClick='hacer("a")'>Cargar</a>
	<a href='#' onClick='hacer("m")'>Modificar</a>
	<a href='#' onClick='hacer("b")'>Borrar</a>
	<a href='#' onClick='hacer("c")'>Consultar</a>
	<a href="#" onClick="verTodo()">Ver Todas</a>
</div>

<!-- The flexible grid (content) -->
<div class="row">
   <div class="main">
    <h2>TITLE HEADING</h2>
    <h5>Title description, Dec 7, 2017</h5>

	<p>&nbsp;</p>
	
	<div class="container">
			
		<div id="esTip" class="row">
		  <div class="c15"><label for="tipo">Tipo de Resoluci&oacute;n</label></div>
		  <div class="c80">
			<select id="tipo">			 
			  <option value="0" >Seleccionar </option>
			  <option value="ACO">Acordada</option>
			  <option value="RES">Resoluci&oacute;n de Presidencia</option>
			  <option value="MPF">Ministerio P&uacute;blico Fiscal</option>
			  <option value="MPD">Ministerio P&uacute;blico Defensa</option>
			  <option value="GCI">Civil: Unidad de Gesti&oacute;n y Control</option>
			  <option value="GPE">Penal: Unidad de Gesti&oacute;n y Control</option>		
			</select>
		  </div>
		  <div class="c05"><input type="image" src="images/borrar.png" alt="Borrar" onClick='borra("tipo")' ></div>
		</div>
		
		
		<div id="esNum" class="row">
			<div class="c15"><label for="numero">N&uacute;mero</label></div>
			<div class="c40"><input type="text" id="numero"></div>
			<div class="c40"><select id="subnum">
			      <option value="0">&nbsp;</option>
			      <option value="bis">bis</option>
			      <option value="ter">ter</option>
			      <option value="cuar">cuar</option>
		        </select></div>
			<div class="c05"><input type="image" src="images/borrar.png" alt="Borrar" onClick='borra("numero")'></div>
		</div>
		
		<div id="esFec" class="row">
			<div class="c15"><label for="fecha">Fecha</label></div>
			<div class="c75"><input id="fecha" type="text" disabled></div>
			<div class="c05" style="text-align:center;"><input type="image" src="images/calendar.png" alt="calendario" id="lanzador"></a></div>
			<div class="c05"><input type="image" src="images/borrar.png" alt="Borrar" onClick='borra("fecha")'></div>
		</div>
		
		<div id="esTem" class="row">
			<div class="c15"><label for="tema">Tema</label></div>
			<div class="c80"><textarea id="tema" style="height:200px"></textarea></div>
			<div class="c05"><input type="image" src="images/borrar.png" alt="Borrar" onClick='borra("tema")'></div>			
		</div>
		
		<div id="esBot" class="row">
			<div class="c15">&nbsp;</div>
			<div class="c80 cen">
				<input id="bAbm" value="Grabar" type="button">
				<input value="Limpiar" onclick="limpiar()" type="button"></div>
			<div class="c05">&nbsp;</div>			
		</div>	
		
	</div><!--container-->
		
	<div id="Respuesta" class="row"></div>
	
  </div><!--main-->
</div><!--row-->

<!-- Footer -->
<div class="footer">
  <h2>Footer</h2>
</div>
<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

if(window.addEventListener){
	window.addEventListener("load", limpiar); 
	window.addEventListener("load", inicio); 
}else if(window.attachEvent){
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
	return;
}

function inicio(){
	$('esTip').style.display = "none";
	$('esNum').style.display = "none";
	$('esFec').style.display = "none";
	$('esTem').style.display = "none";
	$('esBot').style.display = "none";
	return;
}

</script>

</body>
</html>
