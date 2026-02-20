<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<!--<link rel="stylesheet" type="text/css" href="print.css" media="print" />-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/valida.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/fallo.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumario.js"></script>

	<title>JURISPRUDENCIA</title>
</head>
<body>
<div id="cuerpo">
<div id="contenedor">
	<div style="display:none; ">
	<form action="" method="get" name="f1" id="f1">
		<input name="usuario" id="usuario" type="text" />
		<input name="tribunal" type="text" id="tribunal" />
		<input name="circ" type="text" id="circ" />
		<input name="breve" type="text" id="breve" />
		<input name="rol" type="text" id="rol" />
		<input name="accionF" type="text" id="accionF" value="buscar" /> 		
		<input name="accionS" type="text" id="accionS" value="buscar" /> 		
		<input name="id_fallo" type="text" id="id_fallo" />
		<input name="sumario" type="text" id="sumario" />
	</form>
	</div>
	
    <div id="esError">ERROR</div>
	
	<div id="esTribunal"></div><!--esTribunal-->
	<div id="esMenu"></div><!--esMenu-->
	<div id="esUsuario" class="derecha"></div>
	<div id="esFallo"></div><!--esFallo-->
	<div id="botoneraG" class="botonera">
		  <input name="bNeoS" type="button" id="bNeoS" value="Agregar Sumario" onclick="neoS()" />
		  <input name="bSupS" type="button" id="bSupS" onclick="eliminarS()" value="Eliminar Sumario" />     
          <input name="bModS" type="button" id="bModS" onclick="modificarS()" value="Modificar Sumario" />     
	</div><!--botoneraG-->
	<div id="cantS"></div>
    <div id="sonSumarios"></div><!--sonSumarios-->
	
</div><!--contenedor-->
</div><!--cuerpo-->
</body>
</html>

<script language="javascript" type="text/javascript">

var estado = getCookie();
//alert(estado);
if(estado==true){
	document.getElementById('esTribunal').innerHTML = document.getElementById('tribunal').value;
	document.getElementById('esUsuario').innerHTML = "usuario: ";
	document.getElementById('esUsuario').innerHTML+=document.getElementById('usuario').value;
	var id_fallo = "";
	id_fallo = '<?php  echo $_GET["id_fallo"]; ?>';
	document.getElementById('id_fallo').value = id_fallo;
	if(id_fallo!=""){document.getElementById('esError').innerHTML = "";}
	menu();
	setTimeout('buscaF()',1000); //fallo.js
	//setTimeout('buscaS()',1000); //sumario.js
}else{
	//document.getElementById('f1').action = "loguin.php";
	//document.getElementById('f1').submit();
}

function neoS(){
	document.getElementById('accionS').value = "cargar";
	document.getElementById('f1').action = "datosSum.php";
	document.getElementById('f1').submit();
}

function eliminarS(){
	document.getElementById('accionS').value = "borrar";
	var id_fallo = document.getElementById('id_fallo').value; 
	buscaS(id_fallo);
}

function modificarS(){
	document.getElementById('accionS').value = "modificar";
	var id_fallo = document.getElementById('id_fallo').value; 
	buscaS(id_fallo);
}
/*function vale(){
	esValido = valida();
	if(esValido==true){
		actualizaF();
	}else{//(esValido==true)
	
	}//(esValido==true)
}*/

</script>