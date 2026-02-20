<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	
<title>JURISPRUDENCIA</title>
<script language="javascript" type="text/javascript" src="funciones/axaj.js"></script>
<script language="javascript" type="text/javascript" src="funciones/sumarios.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cache.js"></script>
</head>

<body>
	<div id="buscaSum">
		<form action="" method="get" name="f1">
			<input name="hFallo" type="text" id="hFallo">
			<input name="hId" type="text" id="hId">
			<input name="hTabla" type="text" id="hTabla">
			<input name="query" type="text" id="query">
			<!--<input name="botNeoSum" type="button" onClick="nuevoSumario()" value="Nuevo Sumario">-->
		</form>
	</div>
	<br>
	<div id="datoSumario">
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
		  <tr>
			<td width="10%">Sumario N&ordm; </td>
			<td width="57%"><input name="txtIdem" type="text" class="texto" id="txtIdem"></td>
			<td width="33%">
				<input name="botBusSum" type="button" class="boton" id="botBusSum" value="Buscar" onClick="buscaIdem()">
			</td>
		  </tr>
		  <tr>
			<td colspan="3"><hr></td>
		  </tr>
		</table>
	</div><!--datoSumario-->
	
	<div id="esSumario"></div>

	
</body>
</html>
<script language="javascript" type="text/javascript">
estado = leerCookie();
alert(estado);
if(estado==true){
	//sumarioNuevo.php?hId=9268&
	//query=SELECT+*+FROM+jc_fallos+WHERE+fecha+%3D+%2220081001%22+AND+expediente+LIKE+%22333%22+AND+instancia+LIKE+%22JC1%22+AND+circunscripcion+LIKE+%221%22&
	//hFallo=20000000014&
	//txtTabla=jc
	var id = '<? echo $_GET[hId]; ?>';
	document.getElementById('hId').value = id;
	var fallo = '<? echo $_GET[hFallo]; ?>';
	document.getElementById('hFallo').value = fallo;
	var tabla = '<? echo $_GET[hTabla]; ?>';
	document.getElementById('hTabla').value = tabla;
	var query = '<? echo $_GET[query]; ?>';
	document.getElementById('query').value = query;
	borraCache();
	
}else{}
cargaMaterias();
</script>
