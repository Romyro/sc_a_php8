<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<meta http-equiv="Window-target" content="_blank" >
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<link rel="stylesheet" type="text/css" href="css/imprimir.css" media="print"/>
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/materia.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/busqueda.js"></script>
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
	<title>JURISPRUDENCIA - SUPREMA CORTE - CONSULTA</title>
</head>

<body>
	<div id="container">		
		<div id="main">			
			<div id="sonDatos" class="capa">
				<form action="index.php" method="get" name="f1">
				<br>
				<br>
				<table width="100%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
					<td width="10%" class="celTit">Voces:</td>
					<td width="90%"><input name="voces" type="text" class="texto" id="voces"></td>
				  </tr>
				  <tr>
					<td class="celTit">Texto:</td>
					<td><input name="texto" type="text" class="texto" id="texto"></td>
				  </tr>
			      <tr>
					<td class="celTit">Materia:</td>
					<td id="sonMaterias">&nbsp;</td>
				  </tr>
				  <tr>
					<td class="celTit">N&uacute;mero:</td>
					<!--<td><input name="numero" type="text" class="texto" id="numero" onKeyPress="return acceptNum(event)"></td>-->
					<td><input name="numero" type="text" class="texto" id="numero" ></td>
				  </tr>
				  <tr>
					<td class="celTit">Carátula:</td>
					<td><input name="caratula" type="text" class="texto" id="caratula"></td>
				  </tr>
				  <tr>
					<td class="celTit">Fecha:</td>
					<td>
                      <select name="cota" id="cota">
                        <option value="0" selected>Seleccionar...</option>
                        <option value="=">Igual</option>
                        <option value="<=">Anterior</option>
                        <option value=">=">Posterior</option>
                      </select>                      
                      <input name="fecha" type="text" id="fecha" readonly="" class="" />
				    	<!--<input type="button"  value="..." style="height:auto; width:auto" />-->
						<img src="images/calendar.gif" id="lanzador" alt="Seleccionar Fecha" style="border:3px solid #A4CDEF; vertical-align:middle; ">
					</td>
				  </tr>
				  <tr>
					<td class="celTit">Ubicaci&oacute;n:</td>
					<td>
						<select name="sLibro" id="sLibro" onChange="cambiaFs()">
						  <option value="0">Seleccionar...</option>
						  <option value="S">Sentencias</option>
						  <option value="A">Autos</option>
						</select>						
					  	<span class="eti">Libro</span>
                        <input name="libro" type="text" id="libro" readonly="" onKeyPress="return acceptNum(event)" onBlur="formaLi()" maxlength="3" class="tcorto">					
                   	  <span class="eti">Fs:</span>
						<input name="fojas" type="text" id="fojas" readonly="" onKeyPress="return acceptNum(event)" maxlength="3" class="tcorto">
					</td>
				  </tr>
				  <tr>
					<td class="celTit">Preopinante:</td>
					<td><input name="preopinante" type="text" class="texto" id="preopinante"></td>
				  </tr>
				  <tr>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
				  </tr>
				</table>
				<div align="center">
					<hr>
                  <input name="bBusca" type="button" class="boton" id="bBusca" value="Buscar" onClick="valeBusq()">					
                  <input name="bBorra" type="reset" class="boton" id="bBorra" value="Borrar" >
				</div>
				
				<input name="sql" type="hidden" class="texto" id="sql">			
				<input name="total" type="hidden" class="texto" id="total">
				<input name="m" type="hidden" class="texto" id="m">
				<input name="registro" type="hidden" class="texto" id="registro">
				
				</form><!--f1-->				
			</div><!--sonDatos-->
			
			<div id="espera">Buscando..<img src="images/ajax-loader.gif"></div>
					
			<div id="respuesta" class="capa">
				<div id="esNavega"></div>												
				<div id="esResultado"></div><!--esResultado-->
			</div><!--capa-->
			
		</div><!--main-->
		
		
		
		
	</div><!--container-->
</body>
</html>
<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

buscaMat();

function cambiaFs(){
	var libro = document.getElementById('sLibro').value;	
	if(libro=="0"){
		document.getElementById('libro').readOnly = true;
		document.getElementById('libro').value="";
		document.getElementById('fojas').readOnly = true;
		document.getElementById('fojas').value="";
	}else{	
		document.getElementById('libro').readOnly = false;
		document.getElementById('libro').focus();
		document.getElementById('fojas').readOnly = false;
	}
}

function formaLi(){
	var libro = document.getElementById('libro').value;
	var tipo = document.getElementById('sLibro').value;
	
	switch(tipo){
		case "A": var t = "A"; break;
		case "S": var t = "S"; break;
	}
		
	if(libro!=""){
		libro = libro.trim();
		libro = completaCeros(libro,'3');
		libro = t+libro;
		var long = libro.length;
		//alert(long);
		if(long < 5){document.getElementById('libro').value = libro;}
		document.getElementById('fojas').readOnly = false;
		document.getElementById('fojas').focus();
	}else{
		//document.getElementById('fojas').readOnly = true;
		document.getElementById('fojas').value = "";
	}
}


</script>

