<?php 
include('../carga/funciones/ip.php');
$ip="";
$ip = getRealIpAddr();
echo '<div style="font-size:12px; width:90%; margin:5px auto; text-align:right; color:#235A8F; "> Su Ip: '.$ip.'</div>';
if($ip==""){header("Location: index.php"); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

	<!--<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>-->
	<link rel="stylesheet" type="text/css" href="/corte/interno/carga/css/tablas.css" media="screen" >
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
	
<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; }
body{width:90%; margin:10px auto; }
.subcolumns input{width:96%; font-size:14px; margin:0; }
.subcolumns textarea{width:96%; font-size:14px;  }
.subcolumns select{width:96%; font-size:14px;  }
.subcolumns input.textito{width:48%; }
.subcolumns input.boton{width:20%; color:#235A8F; }
.subcolumns label{font-size:12px; font-weight:normal; color:#235A8F; }
.subcolumns label.celTit{font-size:12px; font-weight:bold; color:#235A8F; }
.subcolumns hr{margin:20px 0; }
.subcolumns input#fecha{width:84%; }
.subcolumns select#cota, .subcolumns select#sLibro {width:99%; }
.subcolumns input#libro, .subcolumns input#fojas{width:35.5%; }
</style>	
</head>

<body>
	<div id="container">		
		<div id="main">			
			<div id="sonDatos" class="capa">
				<form action="index.php" method="get" name="f1">
				<br>				
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Voces:</label></div></div>
					<div class="c80r"><div class="subcl"><input name="voces" type="text" id="voces"></div></div>				
				</div>			
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Texto:</label></div></div>
					<div class="c80r"><div class="subcl"><input name="texto" type="text" id="texto"></div></div>				
				</div>	
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Materia:</label></div></div>
					<div class="c80r"><div class="subcl"><select name="materia" id="materia"><option value="0">&nbsp;</option><option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option><option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option><option value="DERECHO CIVIL">DERECHO CIVIL</option><option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option><option value="DERECHO PENAL">DERECHO PENAL</option><option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option><option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option><option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option><option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option><option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option><option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option><option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option><option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option><option value="DERECHO PROCESAL DEL TRABAJO">DERECHO PROCESAL DEL TRABAJO</option><option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option><option value="DERECHO MINERO">DERECHO MINERO</option><option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option><option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option><option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option><option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option></select></div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">N&uacute;mero:</label></div></div>
					<div class="c80r"><div class="subcl"><input name="numero" type="text" id="numero"></div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Car&aacute;tula:</label></div></div>
					<div class="c80r"><div class="subcl"><input name="caratula" type="text" id="caratula"></div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Fecha:</label></div></div>
					<div class="c40l"><div class="subcl"> <select name="cota" id="cota">
                        <option value="0" selected>Seleccionar...</option>
                        <option value="=">Igual</option>
                        <option value="<=">Anterior</option>
                        <option value=">=">Posterior</option>
                      </select>                      
					</div></div>
					<div class="c40r"><div class="subcl">
                      <input name="fecha" type="text" id="fecha" readonly="" >
					  <img src="images/calendar.gif" id="lanzador" alt="Seleccionar Fecha" style="padding:0; margin:0;">
					</div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Ubicaci&oacute;n:</label></div></div>
					<div class="c40l"><div class="subcl">						
						<select name="sLibro" id="sLibro" onChange="cambiaFs()">
						  <option value="0">Seleccionar...</option>
						  <option value="S">Sentencias</option>
						  <option value="A">Autos</option>
						</select>	
					</div></div>	
					<div class="c40r"><div class="subcl">		
					  	<label>Libro </label>
                        <input name="libro" type="text" id="libro" readonly="" onKeyPress="return acceptNum(event)" onBlur="formaLi()" maxlength="3">
						<label>Fs. </label>
						<input name="fojas" type="text" id="fojas" readonly="" onKeyPress="return acceptNum(event)" maxlength="3">
					</div></div>				
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Preopinante:</label></div></div>
					<div class="c80r"><div class="subcl"><input name="preopinante" type="text" id="preopinante"></div></div>	
				</div>
				
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><label class="celTit">Sala:</label></div></div>
					<div class="c80r"><div class="subcl">
						<select name="sala" id="sala">
                         <option value="0" selected>Seleccionar...</option>
                       	 <option value="1">1</option>
                       	 <option value="2">2</option>
                      </select>                     
				 	</div></div>	
				</div>
				
				
				
				<div class="subcolumns">
					<!--<div class="c20l">&nbsp;</div>-->
					<div class="c100l"><div class="subc">			
						<hr>			
						 <input name="bBusca" type="button" class="boton" id="bBusca" value="Buscar" onClick="valeBusq()">
						 <input name="bBorra" type="reset" class="boton" id="bBorra" value="Borrar" >
					</div></div>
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

//buscaMat();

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

