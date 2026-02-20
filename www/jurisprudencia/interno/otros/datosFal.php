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
    <!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->

	<title>JURISPRUDENCIA</title>
</head>
<body>
<div id="cuerpo">
<div id="contenedor">
	<div style="display:none ">
	<form action="" method="get" name="f1" id="f1">
		<input name="usuario" id="usuario" type="text" />
		<input name="tribunal" type="text" id="tribunal" />
		<input name="circ" type="text" id="circ" />
		<input name="breve" type="text" id="breve" />
		<input name="rol" type="text" id="rol" />
		<input name="accionF" type="text" id="accionF"  /> 		
        <input name="accionS" type="text" id="accionS"  />		
        <input name="id_fallo" type="text" id="id_fallo" />
        <input name="sumario" type="text" id="sumario" />
	</form>
	</div>
    <div id="esError">ERROR</div>	
	<div id="esTribunal"></div><!--esTribunal-->
	<div id="esMenu"></div><!--esMenu-->
	<div id="esUsuario" class="derecha"></div>
	<div id="sonDatosF" >
		<div id="tabla1">
			<div class="leyenda">Fecha</div>
			<input name="fecha" type="text" id="fecha" readonly="readonly" />
            <img src="images/c2.jpg" width="18" height="17" alt="Calendario" id="lanzador" />
          <div class="leyenda">N&ordm; de Expte.:</div>
			<input name="numero" type="text" id="numero" onkeypress="return acceptNum(event)" />
			<div class="leyenda">Caratula:</div>
			<input name="caratula" type="text" id="caratula" />
			<div class="leyenda">Juez/Jueces:</div>
			<input name="magistrados" type="text" id="magistrados" />
			<div class="leyenda">Tipo de Resoluci&oacute;n</div>
			<select name="sTipo" id="sTipo">
			  <option value="0" selected="selected">Seleccionar</option>
			  <option value="S">Sentencia</option>
			  <option value="A">Auto</option>
			  <option value="P">Plenario</option>
			  <option value="CP">Corte en Pleno</option>
			</select>
			<div class="leyenda">Tribunal de Origen:</div>
			<input name="origen" type="text" id="origen" />		
            <div class="leyenda">Observaciones:</div>
			<textarea name="observaF" cols="" rows="" id="observaF"></textarea>	
		</div><!--tabla1-->
		<div id="botoneraG" class="botonera">
		  <input name="bGrabar" type="button" id="bGrabar" value="Aceptar" onclick="vale()" />
          <input name="bLimpiar" type="button" id="bLimpiar" value="Limpiar" onclick="limpiar()" />
		  <input name="bCancelar" type="button" id="bCancelar" value="Cancelar" onclick="cancelar()" />
		</div><!--botoneraG-->
	</div><!--SonDatosF-->
	
</div><!--contenedor-->
</div><!--cuerpo-->
</body>
</html>

<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});
var estado = getCookie();
//alert(estado);
if(estado==true){
	document.getElementById('esTribunal').innerHTML = document.getElementById('tribunal').value;
	document.getElementById('esUsuario').innerHTML = "usuario: ";
	document.getElementById('esUsuario').innerHTML+=document.getElementById('usuario').value;
	var accionF = "";
	var id_fallo = "";
	accionF = '<?php  echo $_GET["accionF"]; ?>';
	if(accionF=="cargar"){
		document.getElementById('bCancelar').disabled = true;
	}
	id_fallo = '<?php  echo $_GET["id_fallo"]; ?>';
	document.getElementById('accionF').value = accionF;
	document.getElementById('id_fallo').value = id_fallo;
	if(accionF!=""){document.getElementById('esError').innerHTML = "";}
	menu();
	if(accionF=="modificar" || accionF=="eliminar"){
		setTimeout('buscaF()',1000);
	}//(accionF=="modificar")
	
}else{
	document.getElementById('f1').action = "loguin.php";
	document.getElementById('f1').submit();
}


function limpiar(){
	document.getElementById('fecha').value = "";
	document.getElementById('numero').value = "";
	document.getElementById('caratula').value = "";
	document.getElementById('magistrados').value = "";
	document.getElementById('sTipo').value = "0";
	document.getElementById('origen').value = "";
	document.getElementById('fecha').focus();	
}

function vale(){
	esValido = valida();
	if(esValido==true){
		actualizaF();
	}
}

function cancelar(){
	document.getElementById('f1').action = "buscaFal.php";
	document.getElementById('f1').submit();
}

</script>