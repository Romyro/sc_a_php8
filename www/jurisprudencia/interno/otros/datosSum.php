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
	<script language="javascript" type="text/javascript" src="funciones/materia.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/valida.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/fallo.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumario.js"></script>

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
        <input name="accionS" type="text" id="accionS" value="cargar"  />		
      	<input name="id_fallo" type="text" id="id_fallo" />
		<input name="sumario" type="text" id="sumario" />		
	</form>
	</div>
    <div id="esError">ERROR</div>
	
	<div id="esTribunal"></div><!--esTribunal-->
	<div id="esMenu"></div><!--esMenu-->
	<div id="esUsuario" class="derecha"></div>
	<div id="esFallo"></div>
	<div id="sonDatosS">
	  <div id="tabla1" class="tabla">
			<div class="leyenda">Materia:</div>
			<div id="sonMaterias">
				<select name="sMateria" id="sMateria">
				  <option value="0">Seleccionar...</option>				
				</select>
			</div>	
			<div class="leyenda">Voces:</div>
			<input name="voces" type="text" id="voces" />
            <div class="leyenda">Sumario:</div>
		    <textarea name="texto" cols="" rows="8" id="texto"></textarea>
</div>
		<!--tabla1-->
		<div id="botoneraG" class="botonera">
		  <input name="bGrabar" type="button" id="bGrabar" value="Aceptar" onclick="vale()" />
          <input name="bLimpiar" type="button" id="bLimpiar" value="Limpiar" onclick="limpiar()" />
          <input name="bCancelar" type="button" id="bCancelar" value="Cancelar" onclick="cancela()" />
		</div><!--botoneraG-->
	</div><!--SonDatosS-->
	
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
	var accionF = "";
	var id_fallo = "";
	accionF = '<?php  echo $_GET["accionF"]; ?>';
	accionS = '<?php  echo $_GET["accionS"]; ?>';
	id_fallo = '<?php  echo $_GET["id_fallo"]; ?>';
	sumario = '<?php  echo $_GET["sumario"]; ?>';
	document.getElementById('accionF').value = accionF;
	document.getElementById('accionS').value = accionS;
	document.getElementById('id_fallo').value = id_fallo;
	document.getElementById('sumario').value = sumario;
	
	if(accionF!="" || accionS!=""){document.getElementById('esError').innerHTML = "";}
	menu();
	setTimeout('materia()',200);
	if(accionF=="buscar"){
		setTimeout('buscaF()',500);
		
		setTimeout('edita(id_fallo)',2500);
	}
//	if(accionS=="editar"){
//			setTimeout('buscaS(id_fallo)',1500);
//		}//(accionS=="modificar")
//	}//(accionF=="modificar")
//	document.getElementById('sMateria').focus();
	
}else{
	document.getElementById('f1').action = "loguin.php";
	document.getElementById('f1').submit();
}


function limpiar(){
	document.getElementById('sMateria').value = "0";
	document.getElementById('voces').value = "";
	document.getElementById('texto').value = "";
	document.getElementById('sMateria').focus();	
}

function vale(){
	esValido = validaS(); //valida.js
	if(esValido==true){
		actualizaS(); //sumario.js
	}else{//(esValido==true)
	
	}//(esValido==true)*/
}

function cancela(){
	document.getElementById('f1').action="datosFS.php";
	document.getElementById('f1').submit();
}

</script>