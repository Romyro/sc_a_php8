<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>ACRODADAS Y RESOLUCIONES</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/acordadas.js"></script>
	<!--	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>

	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
-->
    
</head>
<body>
<div id="cuerpo">	<div id="header">ACORDADAS Y RESOLUCIONES</div>
	<div id="contenedor">
		<div id="izquierda">
		
			<div class="mbuttons"><p class="te">ACORDADAS</p><a href="acordadas.php?accion=consultar">Consultar</a><a href="acordadas.php?accion=verTo">Ver Todas</a>
			<p class="esHoy"><br><br>Jueves 05 de Abril de 2018<br><label id="hora">10:22:11 hs.</label><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br></p></div>
		
		</div><!--izquierda-->		
		<div id="derecha">	
			<form action="loguin.php" method="get" name="loguin" id="loguin"></form>			
			<input name="id_acordada" type="hidden" id="id_acordada" disabled readonly="" />
			<div id="esTitulo"></div>
			<div id="esProceso" align="center">
				<br><br><img src="images/ajax-loader.gif" /><br>Procesando...
			</div><!--esProceso-->
						
			<div id="esConsulta">
			
				<div id="sonDatos"><label>Tipo</label><br>
					<select name="tipo" id="tipo">
					  <option value="0">Todo</option>
					  <option value="acordada">Acordada</option>
					  <option value="gcivil">Gesti&oacute;n Civil</option>
					  <option value="gpenal">Gesti&oacute;n Penal</option>
					  <option value="mpd">Ministerio P&uacute;blico Defensa</option>
					  <option value="mpf">Ministerio P&uacute;blico Fiscal</option>
					  <option value="rpresidencia">Resoluci&oacute;n de Presidencia</option>
					</select>
					<input name="numero" type="text" id="numero" class="txtmenor" onKeyPress="return acceptNum(event)"/>
					<select name="sNum" class="txtbis" id="sNum">
							  <option value="0" selected="selected">&nbsp;</option>
							  <option value="bis">bis</option>
							  <option value="ter">ter</option>
							  <option value="cuar">cuar</option>
					</select><br>
					<label>Tema</label><br>
					<input name="tema" type="text" id="tema" />
					<label>A&ntilde;o</label><br><input name="aaaa" type="text" id="aaaa" onKeyPress="return acceptNum(event)"/>
				
				</div><!--sonDatos-->

				<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla" >
					<tr>
						<td align="center">
                          <input name="bConsultar" type="button" class="boton" value="Consultar" onclick="validaConsulta()" />							
                          <input name="bBorrar" type="button" class="boton" value="Limpiar" onclick="limpiaConsulta()" />
					  </td>
					</tr>
				</table>
			</div><!--esConsulta-->
			
			<div id="resCantidad">resCantidad</div><!--resCantidad-->
			<div id="resConsulta">resConsulta</div><!--resConsulta-->
			<!--<div id="esVerTo">esVerTo</div>esVerTo-->
		

			<div id="esBorrar"></div><!--esBorrar-->						
			<div id="esModificar"></div><!--esModificar-->		
			<div id="resBorra"></div><!--resBorra-->
			<div id="esEditar"></div><!--esEditar-->
			<div id="resEditar"></div><!--resEditar-->
			<div id="resModificado"></div><!--resModificado-->
			<form action="" method="get" name="f1" id="f1"></form>
		
		<!--
<input name="nombre" type="file" />-->
		
		
		</div><!--derecha-->
	</div><!--contenedor-->
	<div id="footer"></div>
</div><!--cuerpo-->

<script language="javascript" type="text/javascript">

mueveReloj();
//estado = leerCookie();//alert(estado); 
var estado = true;
if(estado==true){
	//menu();
	var accion = '<? echo $_GET[accion]; ?>'
	ocultaDivs();
	
	switch(accion){
		case "consultar":
			document.getElementById('esTitulo').innerHTML = "ACORDADAS - CONSULTAR";
			document.getElementById('esConsulta').style.display = "block";
			document.getElementById('esConsulta').style.visibility = "visible";		
			document.getElementById('numero').focus();	
			break;			
		case "verTo":
			document.getElementById('esTitulo').innerHTML = "ACORDADAS - VER TODAS";		
			setTimeout("buscarAco(accion)",500);//buscarAco('verTo')
			break;	
	}

	
}
function boNu1(){
	document.getElementById('numero').value = "";
	document.getElementById('sNum').value = "0";
	document.getElementById('numero').focus();
	return;
}

function boNu2(){
	document.getElementById('tema').value = "";
	document.getElementById('tema').focus();
	return;
}

function boNu3(){
	document.getElementById('ano1').value = "";
	document.getElementById('ano1').focus();
	return;
}

function boNu4(){
	document.getElementById('ano2').value = "";
	document.getElementById('ano2').focus();
	return;
}

function limpiaConsulta(){	 
	 boNu2();
  	 boNu3();
	 boNu4();	
	 boNu1();	 
}


function mueveReloj(){
	var momentoActual = new Date();
    var hora = momentoActual.getHours(); //alert(hora);
    var minuto = momentoActual.getMinutes();
    var segundo = momentoActual.getSeconds();

    var str_segundo = new String (segundo)
    if (str_segundo.length == 1)
       segundo = "0" + segundo
	   str_minuto = new String (minuto)
    if (str_minuto.length == 1)
       minuto = "0" + minuto
       str_hora = new String (hora)
    if (str_hora.length == 1)
       hora = "0" + hora

   	var esHora = hora + ":" + minuto + ":" + segundo + " hs.";
	document.getElementById('hora').innerHTML = esHora; //alert(esHora);
 
   setTimeout("mueveReloj()",1000);
	
} 
</script>
<?php


/*
$dir = "../interno/ac/textos/";
$dir = "../interno/ac/textos/ac08544.pdf";
foreach (glob($dir) as $pdf) {
    echo $pdf." - Tamaño: " . filesize($pdf) . "<br>";
}
*/
?>
</body>
</html>