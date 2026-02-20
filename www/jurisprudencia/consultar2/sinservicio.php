<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>JURISPRUDENCIA</title>

<link href="css/estilos.css" type="text/css" rel="stylesheet" >
<!--<link href="calendario/calendar-blue.css" type="text/css" rel="stylesheet" >

<script language="javascript" src="funciones/prototype.js" type="text/javascript"></script>
<script language="javascript" src="funciones/ajax.js" type="text/javascript"></script>
<script language="javascript" src="funciones/listados.js" type="text/javascript"></script>
<script language="javascript" src="funciones/menu.js" type="text/javascript"></script>
<script language="javascript" src="funciones/formulario.js" type="text/javascript"></script>
<script language="javascript" src="funciones/eventos.js" type="text/javascript"></script>
<script language="javascript" src="funciones/tesauro.js" type="text/javascript"></script>
<script language="javascript" src="funciones/validar.js" type="text/javascript"></script>
<script language="javascript" src="funciones/buscar.js" type="text/javascript"></script>
<script language="javascript" src="funciones/elegidos.js" type="text/javascript"></script>
<script language="javascript" src="calendario/calendar.js" type="text/javascript"></script>
<script language="javascript" src="calendario/calendar-es.js" type="text/javascript"></script>
<script language="javascript" src="calendario/calendar-setup.js" type="text/javascript"></script>
-->
</head>

<body>

<div id="esPrint">
	<div id="boton" style="padding-right:2%; " align="right"><input value="CERRAR" onclick="cierraVer()" type="button"><hr></div>
    <div id="soloTexto"></div>	
</div><!--esPrint-->

<div id="esWeb">
	<div id="container">
	<div id="top">
		<div id="topnav"><a title="Ayuda" target="_blank" href="ayuda/ayuda.php">Ayuda</a> | <a href="mailto:aeluani@jus.mendoza.gov.ar">Contacto</a>&nbsp;&nbsp;</div>
		<h1>PODER JUDICIAL DE LA PROVINCIA DE MENDOZA</h1>
		<span>SERVICIO DE INFORMACI&Oacute;N JUR&Iacute;DICA </span>	
		<div id="aviso"> </div>
	</div><!--top-->
		
	
	<div class="indentmenu" id="menuHorizontal"> <ul><li><a class="vacio_ini">&nbsp;</a></li><li><a target="_self" href="http://www.jus.mendoza.gov.ar">Inicio</a></li><li><a target="_self" href="http://www.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Biblioteca</a></li><li><a target="_self" href="http://www.jus.mendoza.gov.ar/guia/oficina.php?param_oficina=11470000">Informática Documental</a></li><li><a class="vacio_fin">&nbsp;</a></li></ul></div>
	<div style="margin:10px 30px; padding:10px 30px; text-align:center; "> <br>
		<h1 style="display:block; font-size:36px; ">Debido a la toma de exámenes para jueces, el Servicio de Jurisprudencia será interrumpido el 29 de Octubre de 2012 desde las 13:35 hs. hasta el 30 de Octubre de 2012 a las 00:05 hs.<br><br>
	Disculpe las molestias</h1>
	</div>	
	<div id="izq" style="display:none; ">
		<div id="menu">
			<ul>
				<li class="titM ini">JURISPRUDENCIA</li>
				<li><a href="sinservicio.php">Suprema Corte</a></li>
				<li><a href="sinservicio.php">Cámaras Civiles</a></li>
				<li><a href="sinservicio.php">Cámaras Penales</a></li>
				<li><a href="sinservicio.php">Apelación en lo Criminal</a></li>
				<li><a href="sinservicio.php">Trib. Penales Menores</a></li>
				<li><a href="sinservicio.php">Cámaras Laborales</a></li>
				<li><a href="sinservicio.php">Jdos. Correccionales</a></li>
				<li class="ult"><a href="sinservicio.php">Búsqueda Simple</a></li>
				<li class="titM">FALLOS DE PRIMERA INSTANCIA</li>
				<li><a href="sinservicio.php?">Juzgados Civiles</a></li>
				<li><a href="sinservicio.php?">Juzgados Concursales</a></li>
				<li class="ult"><a href="sinservicio.php?">Tribunales Tributarios</a></li>
			</ul>
		</div><!--menu-->
	</div><!--izq-->
		
	<div id="content">
		<h3 id="esFuero"> </h3><!--esFuero-->
		<div id="sonDatos"> </div><!--sonDatos-->
		
		<div id="esRespuesta">	</div><!--esRespuesta-->
		
		<div id="esGif">Buscando&nbsp;&nbsp;<img src="/jurisprudencia/n/images/103.gif" alt="Buscando..."></div>
		
		<div id="sonElegidos">	</div><!--sonElegidos-->
		
		<div id="esSql"></div>
		<div id="encontrados"></div>
		
		
	</div><!--content-->
	
	<div id="footer">		
		 <p>
			Webmaster:&nbsp;<a href="mailto:aeluani@jus.mendoza.gov.ar">Ingeniera Amira Eluani</a>&nbsp;-&nbsp;Tel.:&nbsp;02614493202&nbsp;&nbsp; <a href="http://validator.w3.org/check?uri=referer"><img src="/jurisprudencia/n/images/valid_html401_blue.png" alt="Valid HTML 4.01 Transitional" style="border:0;width:80px;height:15px" ></a>
			<a href="http://jigsaw.w3.org/css-validator/check/referer"><img style="border:0;width:80px;height:15px" src="/jurisprudencia/n/images/valid_css_blue.png" alt="¡CSS Válido!" ></a>&nbsp;&nbsp;
		 	<label class="version">Versi&oacute;n 2.1, agosto 2011</label>			
		</p>
	</div><!--footer-->
	</div><!--container-->
</div><!--esWeb-->
<script type="text/javascript">
/*Calendar.setup({
	inputField: "fecha",      
    ifFormat: "%d/%m/%Y",      
    button: "lanzador"   
});
creaMenuH(); //menu.js
listMaterias(); //listados.js
listNormas(); //listados.js
inicio(); //formulario.js
// *** EVENTOS *** //
$('tes').onkeypress = soloLetras;
$('libre').onkeypress = soloLetYNum;
$('expediente').onkeypress= soloNumeros;
$('partes').onkeypress = soloLetras;
$('preopinante').onkeypress = soloLetras;
$('libro').onkeypress = soloNumeros;
$('fojas').onkeypress = soloNumeros;
$('numero').onkeypress = soloNumeros;
$('articulo').onkeypress = soloNumeros;
$('cota').onchange = cbiaCota;
$('lanzador').onblur = veLanzador;
$('ubica').onchange = cbiaUbica;
$('libro').onblur = dejaLibro;
$('norma').onchange = cbiaNorma;
$('tes').onkeyup = veVtanaTe; // tesauro.js
$('bBorra').observe('click',borraTodo); //formulario.js
*/
</script>


</body>
</html>
