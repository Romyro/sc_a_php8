<?php header("Location: http://www.jus.mendoza.gov.ar/inicio"); exit; 
////////////////////////////////
include('funciones/ip.php');
$ip="";
$ip = getRealIpAddr();
echo '<span style="font-size:11px; margin-left:11px; "> Su Ip: '.$ip.'</span>';
if($ip==""){header("Location: index.php"); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">	
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	<meta http-equiv="Window-target" content="_blank" >
	
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<script language="javascript" type="text/javascript" src="funciones/inicio.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallo.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
	<title>JURISPRUDENCIA - SUPREMA CORTE - CARGA</title>
</head>

<body>
	<div id="container">
		
		<div id="main">
			<div id="sonDatos" class="capa">
				<form action="" method="get" name="f1">
				<br>
				<h2>Datos de la Causa</h2>
				<br><br>
				<table width="100%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
					<td width="17%" class="celTit">Fecha:</td>
					<td width="83%">
						<input name="fecha" type="text" id="fecha" readonly="" />
				    	<img src="images/calendar.gif" id="lanzador" alt="Seleccionar Fecha" style="border:3px solid #A4CDEF; vertical-align:middle; ">					
					</td>
				  </tr>
				  <tr>
					<td class="celTit">N&ordm; de Expte.:</td>
					<!--<td><input name="numero" type="text" class="" id="numero" onKeyPress="return acceptNum(event)"></td>-->
					<td><input name="numero" type="text" class="" id="numero" ></td>
				  </tr>
				  <tr>
					<td class="celTit">Tipo:</td>
					<td>
						<select name="tipo" id="tipo">
						  <option value="0" selected>Seleccionar</option>
						  <option value="S">Sentencia</option>
						  <option value="P">Plenario</option>
						  <option value="CP">Corte en Pleno</option>
						  <option value="A">Auto</option>							
						</select>
					</td>
				  </tr>
				  <tr>
					<td colspan="2">&nbsp;</td>
				  </tr>
				</table>		
				<hr>
				<div align="center">
					<input name="bAceptar" type="button" class="boton" id="bAceptar" value="Aceptar" onClick="validaInicio();">						
                    <input name="bBorrar" type="button" class="boton" id="bBorrar" value="Borrar" onClick="borraInicio();">
				</div>
				</form><!--f1-->
				<form action="" method="get" name="f2" id="f2">
					<input name="id" type="hidden" id="id">					
				</form><!--f2-->
				
			</div><!--sonDatos-->
		</div><!--main-->
		
		<div id="footer">&nbsp;</div>
	</div><!--container-->
</body>
</html>
<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

var estado = leerCookie();
//alert(estado);
if(estado==false){
	document.f2.action="loguin.php";
	document.f2.submit();
}

</script>