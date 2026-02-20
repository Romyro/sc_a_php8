<?php session_start(); ?>
<?php //if(!$usuario){header("Location: indice.php");} ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>CARGAR JURISPRUDENCIA</title>
	<link rel="stylesheet" type="text/css" href="css/cargar.css" media="screen" />	
	<script type="text/javascript" src="funciones/js_carga.js"></script>

</head>
<body>
<div id="maincontainer">

<!--<div id="topsection"><div class="innertube"></div></div> -->
	
	
	<div id="contentwrapper">
		<div id="contentcolumn">
			<div class="innertube">				
				<div id="tribunal"></div>
				<div id="datos">
				
				
					<table width="98%" border="0" cellspacing="0" cellpadding="0" id="taCargar">
					  <tr>
					    <td class="izq" width="16%" >Tribunal:</td>
					    <td width="84%">
						
							<input name="tTribunal" type="text" class="texto" id="tTribunal" readonly="true" />
							<input name="hInstancia" type="text" id="hInstancia" />
							<input name="hSala" type="text" id="hSala" />
							<input name="hCircunscripcion" type="text" id="hCircunscripcion" />
							<form action="falloExiste.php" method="get" name="fDatos" id="fDatos">
								<input name="hBd" type="text" id="hBd" />
								<input name="hId" type="text" id="hId" />
							</form>
						</td>
				      </tr>
					  <tr>
					    <td class="izq">Fecha:</td>
					    <td><input name="tFecha" type="text" class="texto" id="tFecha" readonly="true" /></td>
				      </tr>
					  <tr>
						<td class="izq">Expediente:</td>
						<td><input name="tExpediente" type="text" class="texto" id="tExpediente" readonly="true" /></td>
					  </tr>
					  <tr>
						<td class="izq">Actor:</td>
						<td><input name="tActor" type="text" class="texto" id="tActor" /></td>
					  </tr>
					  <tr>
						<td class="izq">Demandado:</td>
						<td><input name="tDemandado" type="text" class="texto" id="tDemandado" /></td>
					  </tr>
					  <tr>
						<td class="izq">Objeto:</td>
						<td><input name="tObjeto" type="text" class="texto" id="tObjeto" /></td>
					  </tr>
					  <tr>
						<td class="izq">Magistrados:</td>
						<td><input name="tMagistrados" type="text" class="texto" id="tMagistrados" /></td>
					  </tr>
					  <tr>
						<td class="izq">Tipo:</td>
						<td id="tdTipo">
							<select name="sTipo" id="sTipo" class="seleccion" onchange="tipoLibro()">
							  <option value="0" selected="selected">Seleccionar</option>							  							  <option value="1">Auto</option>
							  <option value="2">Sentencia</option>
							  <option value="3">Plenario</option>
							  <option value="4">Corte en Pleno</option>
							</select>
						</td>
					  </tr>
					  <tr>
						<td class="izq">Ubicaci&oacute;n:</td>
						<td>
							<label id="lLibro">Libro</label>
							<input name="tLibro" type="text" class="fec" id="tLibro" />
							<label>Fojas</label>
							<input name="tFojas" type="text" class="fec" id="tFojas" />
						</td>
					  </tr>
					  <tr>
						<td colspan="2" class="izq"><hr /></td>
					  </tr>
					  <tr>
						<td colspan="2" align="center">
                          <input name="bGrabar" type="button" class="boton" id="bGrabar" value="Grabar" onclick="validarFallo('agregar');" />                          
                          <input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" onclick="funCancelar()" />
</td>
					  </tr>
					  <tr>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					  </tr>
					</table>

				
				
				</div><!--datos-->				
			</div><!--innertube-->
		</div><!--contentcolumn-->
	</div><!--contentwrapper-->
	

	

</div><!--maincontainer-->
</body>
</html>

<script language="javascript" type="text/javascript">

var fecha = '<? echo $_GET[tFecha]; ?>';
var id = '<? echo $_GET[sTribunal]; ?>';
var expediente = '<? echo $_GET[tExpediente]; ?>';
document.getElementById('tFecha').value = fecha;
document.getElementById('tTribunal').value = id;
document.getElementById('tExpediente').value = expediente;
document.getElementById('tActor').focus();

nombreTribunal(id);

function funCancelar(){
	document.getElementById('fDatos').action="falloNuevo.php";
	document.getElementById('fDatos').submit();
}

</script>