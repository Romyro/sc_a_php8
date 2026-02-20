<?php //header("Location: http://www2.jus.mendoza.gov.ar/camarasjuris/index5.php"); exit; ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<?php 
//include('funciones/ip.php');
//$ip = getRealIpAddr();
?>
<title>JURISPRUDENCIA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" cuerpo="-1" >
<meta http-equiv= "pragma" cuerpo="no-cache" >
<meta name="language" cuerpo="ES">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/visualiza.css" type="text/css" media="all" >
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all" >

<script type="text/javascript" src="funciones/ajax.js"></script>>
<script type="text/javascript" src="funciones/rechazados.js"></script>

</head>

<body>
<div id="contenedor">
<div id="top">
	<!--<img src="images/escu_bco_negro.gif" class="escudo">-->
	<div id="nombreTri">Suprema Corte</div>
	<div id="datosTop"><span id="tribunal">Tribunal</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip">10.20.3.41</span>&nbsp;&nbsp;</div></div><!--top-->



<div id="menuh"><a id="top" name="top"></a>
	<ul><li><a href='listado.php' title="Administrar" id="focus" target="_self">Administrar</a>
	</li>
	<li><a href='/corte2/externo/index.php' title="Consultas" target="_blank">Consulta Interna</a></li>
	<li><a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php" title="Consultas" target="_blank">Consulta Externa</a></li>
	<li><a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php" title="Tesauro" target="_blank">Tesauro</a></li>
	<li><a href="/corte2/interno/pautas.php" title="Pautas" target="_blank">Pautas para Sumariar</a></li>		
	<li><a href='rechazados.php' title="Pautas" target="_blank">Rechazados</a></li>
	</ul>
</div><!--menuh-->

<div id="cuerpo">

	<div id="esRechazado" class="subcolumns" style="">
		<div id="sonMotivos" class="c30l"><div class="motEstilo">
			<h6>MOTIVOS DEL RECHAZO</h6><br>
			<input type="checkbox" id="NO HAY JURISPRUDENCIA" value="NO HAY JURISPRUDENCIA"> <label>No Hay Jurisprudencia</label><br>
			<input type="checkbox" id="DOCTRINA UNICA" value="DOCTRINA UNICA"> <label>Doctrina &Uacute;nica</label><br>
			<input type="checkbox" id="AUTONOMIA O AUTOSUFICIENCIA" value="AUTONOMIA O AUTOSUFICIENCIA">  <label>Autonom&iacute;a o Autosuficiencia</label><br>
			<input type="checkbox" id="GENERALIDAD" value="GENERALIDAD"> <label>Generalidad</label><br>
			<input type="checkbox" id="ABSTRACCION" value="ABSTRACCION"> <label>Abstraci&oacute;n</label><br>
			<input type="checkbox" id="HECHOS RELEVANTES" value="HECHOS RELEVANTES"> <label>Hechos Relevantes</label><br>
			<input type="checkbox" id="BREVEDAD Y CONCISION" value="BREVEDAD Y CONCISION"> <label>Brevedad y Concisi&oacute;n</label><br>
			<input type="checkbox" id="FIDELIDAD" value="FIDELIDAD"> <label>Fidelidad</label><br>
			<input type="checkbox" id="SUMARIO TEXTUAL" value="SUMARIO TEXTUAL"> <label>Sumario Textual</label><br>
			<input type="checkbox" id="TITULOS" value="TITULOS"> <label>T&iacute;tulos</label><br><br>
			
			<input type="button" id="bAceptarC" value="Grabar" class="boton" onclick="modificaCri()">
			<input type="button" id="bCancelarC" value="Cancelar" class="boton" onclick="limpiarCheck()">
			</div><!--motEstilo-->
			</div><!--sonMotivos-->
		
			<div class="c70r" id="lista"></div>
	
	</div><!--esRechazado-->
	<div id="esGif">Procesando&nbsp;&nbsp;<img alt="Procesando..." src="images/espere.gif"></div>


	<div id="esRespuesta">
		<div id="coincidencias"></div><hr>
		<div id="esLista"></div>
	</div>
</div><!--cuerpo-->
</div><!--contenedor-->
<script language="javascript" type="text/javascript">


// EVENTOS
window.onload = function(){
	mostrarSolo('');
	mostrarSolo($('esRespuesta'));
	listarRechazados(); //rechazados.js
}

</script>

</body>
</html>
