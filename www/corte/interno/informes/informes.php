<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<meta http-equiv="Window-target" content="_blank" >

	<link rel="stylesheet" type="text/css" href="css/sortableTable.css" media="screen"/>
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/informes.js"></script>
	
	<title>JURISPRUDENCIA - SUPREMA CORTE - INFORMES</title>
</head>

<body>
	<div id="container">		
		<div id="main">			
			<div id="sonInformes" class="capa">
				<form action="index.php" method="get" name="f1">
					<!--<input name="bFallos" type="button" id="bFallos" value="Fallos" class="boton" onClick="listaFal('sala','ASC')">
					<input name="bVoces" type="button" class="boton" id="bVoces" value="Voces" onClick="listaSum('id','ASC')">-->
				
				</form><!--f1-->				
			</div><!--sonInformes-->
			
			<div id="espera">Buscando..<img src="images/ajax-loader.gif"></div>
			
			<!--<div id="filtro" class="inf"></div>-->
			
			<div id="sonFallos" class="inf">
				<form id="tablaOrden" >
					Filtrar Por: 
					<select id="filtroFal">
						<option value="sala">Sala</option>		
						<option value="fecha">Fecha</option>			
						<option value="expediente">Número</option>			
						<option value="actor">Carátula</option>	
					</select>
					<input type="text" name="txtFiltro" id="txtFiltro" onBlur="validaFal()"  />
					<input type="button" name="bFiltrar" id="bFiltrar" value="Filtrar" class="boton" onclick="filtraFal()" />
					<input type="button" name="bLimpiar" id="bLimpiar" value="Limpiar" class="boton" onclick="limpiaFal()" />
				</form>
			</div><!--sonFallos-->
			
			<!--<div id="sonSumarios" class="inf">
				<form id="tablaOrden" >
					Filtrar Por: 
					<select id="filtroSum">
						<option value="fecha">Fecha</option>
						<option value="actor">Carátula</option>
						<option value="materia">Materia</option>
						<option value="voces">Voz</option>		
					</select>
					<input type="text" name="txtFiltroS" id="txtFiltroS" onBlur="validaFal()"  />
					<input type="button" name="bFiltrarS" id="bFiltrarS" value="Filtrar" class="boton" onclick="filtraSum()" />
					<input type="button" name="bLimpiarS" id="bLimpiarS" value="Limpiar" class="boton" onclick="limpiaSum()" />
				</form>				
			</div><!--sonSumarios-->
			
			
			<div id="miTablaFal" class="inf">table</div>



			
			
		</div><!--main-->
		
		
		
		
	</div><!--container-->
</body>
</html>
<script language="javascript" type="text/javascript">
listaFal('sala','ASC');

</script>

