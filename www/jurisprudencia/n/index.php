<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>JURISPRUDENCIA</title>

<link href="css/estilos.css" type="text/css" rel="stylesheet" >
<link href="calendario/calendar-blue.css" type="text/css" rel="stylesheet" >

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

</head>

<body>

<div id="esPrint">
	<div id="boton" style="padding-right:2%; " align="right"><input value="CERRAR" onclick="cierraVer()" type="button"><hr></div>
    <div id="soloTexto"></div>	
</div><!--esPrint-->

<div id="esWeb">
	<div id="container">
	<div id="top">
		<h1>PODER JUDICIAL DE LA PROVINCIA DE MENDOZA</h1>
		<span>SERVICIO DE INFORMACI&Oacute;N JUR&Iacute;DICA </span>	
	</div><!--top-->
		
	<div id="menuHorizontal" class="indentmenu"> </div>
		
	<div id="izq">
		<div id="menu">
			<ul>
				<li class="titM ini">JURISPRUDENCIA</li>
				<li><a onclick="sMenu(&quot;SC&quot;); return false" id="SC" href="index.php">Suprema Corte</a></li>
				<li><a onclick="sMenu(&quot;CCI&quot;); return false" id="CCI" href="index.php">Cámaras Civiles</a></li>
				<li><a onclick="sMenu(&quot;CCR&quot;); return false" id="CCR" href="index.php">Cámaras Penales</a></li>
				<li><a onclick="sMenu(&quot;CAC&quot;); return false" id="CAC" href="index.php">Apelación en lo Criminal</a></li>
				<li><a onclick="sMenu(&quot;TPM&quot;); return false" id="TPM" href="index.php">Trib. Penales Menores</a></li>
				<li><a onclick="sMenu(&quot;LAB&quot;); return false" id="LAB" href="index.php">Cámaras Laborales</a></li>
				<li><a onclick="sMenu(&quot;JCO&quot;); return false" id="JCO" href="index.php">Jdos. Correccionales</a></li>
				<li class="ult"><a onclick="sMenu(&quot;SIMPLE&quot;); return false" id="SIMPLE" href="index.php">Búsqueda Simple</a></li>
				<li class="titM">FALLOS DE PRIMERA INSTANCIA</li>
				<li><a onclick="sMenu(&quot;JCI&quot;); return false" id="JCI" href="index.php?">Juzgados Civiles</a></li>
				<li><a onclick="sMenu(&quot;JQU&quot;); return false" id="JQU" href="index.php?">Juzgados Concursales</a></li>
				<li class="ult"><a onclick="sMenu(&quot;JTR&quot;); return false" id="JTR" href="index.php?">Tribunales Tributarios</a></li>
			</ul>
		</div><!--menu-->
	</div><!--izq-->
		
	<div id="content">
		<h3 id="esFuero"></h3><!--esFuero-->
		<div id="sonDatos">
			<div id="dTes" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Tesauro:</label></div></div>
				<div class="c75l"><div class="subc"><input type="text" id="tes"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('tesauro')"></div></div>
			</div>
			
			<div id="dElTe" class="subcolumns">
				<div class="c15l"><div class="subcr">&nbsp;&nbsp;</div></div>
				<div class="c75l"><div id="elTe" class="subc" ></div></div>
				<div class="c10r"><div class="subl"></div></div>
			</div>
			
			<div id="dLib" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Libre:</label></div></div>
				<div class="c75l"><div class="subc"><input type="text" id="libre"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('libre')"></div></div>
			</div>
			
			<div id="dMat" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Materia:</label></div></div>
				<div class="c75l"><div class="subc"><select id="materia"><option value="0">Seleccionar...</option></select></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('materia')"></div></div>
			</div>
			
			<div id="dTri" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Tribunal:</label></div></div>
				<div class="c75l"><div class="subc"><select id="tribunal"><option value="0">Seleccionar...</option></select></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('tribunal')"></div></div>
			</div>
			
			<div id="dExp" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>N&deg; Expte.:</label></div></div>
				<div class="c75l"><div class="subc"><input type="text" id="expediente"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('expediente')"></div></div>
			</div>
			
			<div id="dPar" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Partes:</label></div></div>
				<div class="c75l"><div class="subc"><input type="text" id="partes"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('partes')"></div></div>
			</div>
			
			<div id="dPre" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Preopinante:</label></div></div>
				<div class="c75l"><div class="subc"><input type="text" id="preopinante"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('preopinante')"></div></div>
			</div>
			
			<div id="dFec" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Fecha:</label></div></div>
				<div class="c20l"><div class="subc"><select id="cota"><option value="0">Seleccionar...</option><option value="=">Igual</option><option value="&lt;=">Anterior</option><option value="&gt;=">Posterior</option></select></div></div>
				<div class="c55l"><div class="subc"><input type="text" id="fecha" class="minimo" ><input type="button" class="x" id="lanzador" value="..."></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('fecha')"></div></div>
			</div>
			
			<div id="dUbi" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Ubicaci&oacute;n:</label></div></div>
				<div class="c20l"><div class="subc"><select id="ubica"><option value="0">Seleccionar...</option><option value="A">Libro de Autos</option><option value="S">Libro de Sentencias</option></select></div></div>
				<div class="c05l"><div class="subc"><label>Lib.</label></div></div>
				<div class="c22l"><div class="subc"><input type="text" maxlength="4" id="libro" class="minimo" ></div></div>
				<div class="c05l"><div class="subc"><label>Fs.:</label></div></div>
				<div class="c22l"><div class="subc"><input type="text" maxlength="3" id="fojas" class="minimo"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('u')"></div></div>
			</div>		
			
			<div id="dNor" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Normativa:</label></div></div>
				<div class="c42l"><div class="subc"><select id="norma" ><option value="0">Seleccionar...</option></select></div></div>
				<div class="c05l"><div class="subc"><label>N&deg;.</label></div></div>
				<div class="c11l"><div class="subc"><input type="text" maxlength="6" class="minimo" id="numero"></div></div>
				<div class="c05l"><div class="subc"><label>Art.:</label></div></div>
				<div class="c11l">
				  <div class="subc">
					<input type="text" maxlength="5" class="minimo" id="articulo">
				  </div>
				</div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('n')"></div></div>
			</div>
			
			<div id="dBot" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Resultados<br>&nbsp;&nbsp;&nbsp;a Mostrar:</label></div></div>
				<div class="c20l"><div class="subcl"><select id="mostrar"><option value="1">1</option><option selected="selected" value="5">5</option><option value="10">10</option></select></div></div>
				<div class="c65r"><div class="subcl"><input id="bBusca" type="button" value="Buscar"><input id="bBorra" type="button" value="Limpiar" ></div></div>
			</div>
					
		</div><!--sonDatos-->
		
		<div id="esRespuesta">		
			<div id="navega1" class="navega">
				<div class="subcolumns">
					<div class="c70l"><div id="botNav1" class="subc"></div></div>
					<div class="c30r"><div id="botNeo1" class="subc"></div></div>
				</div>
				<div id="info1"></div>
			</div><!-- class="navega"-->	
			
			<div id="sonFichas"></div>
			
			<div id="navega2" class="navega">
				<div class="subcolumns">
					<div class="c70l"><div id="botNav2" class="subc"></div></div>
					<div class="c30r"><div id="botNeo2" class="subc"></div></div>
				</div>
				<div id="info2"></div>
			</div><!-- class="navega"-->		
		</div><!--esRespuesta-->
		
		<div id="esGif">Buscando&nbsp;&nbsp;<img src="/jurisprudencia/n/images/103.gif" alt="Buscando..."></div>
		
		<div id="sonElegidos">
			<a href="index.php" onclick="elegidos(); return false">Ver</a>
			&nbsp;&nbsp;|&nbsp;&nbsp;
			<a href="index.php" onclick="limpEle(); return false">Limpiar</a>
			&nbsp;&nbsp;|&nbsp;&nbsp;
			<div id="elige"></div>	  
		</div><!--sonElegidos-->
		
		<div id="esSql"></div>
		<div id="encontrados"></div>
		
		<div id="ventanaTe">
			<div id="cierraTe">
				Cerrar&nbsp;&nbsp;<span class="rojo"><a onclick="cierraT()" href="#">|X|</a></span>
			</div><!--cierraTe-->
			<div id="listaTe"></div><!--listaTe-->
		</div><!--listaTe-->		
		
	</div><!--content-->
	
	<div id="footer">
		 <p>
			Webmaster:&nbsp;<a href="mailto:aeluani@jus.mendoza.gov.ar">Ingeniera Amira Eluani</a>&nbsp;-&nbsp;Tel.:&nbsp;02614493202&nbsp;&nbsp; <a href="http://validator.w3.org/check?uri=referer"><img src="/jurisprudencia/n/images/valid_html401_blue.png" alt="Valid HTML 4.01 Transitional" style="border:0;width:80px;height:15px" ></a>
			<a href="http://jigsaw.w3.org/css-validator/check/referer"><img style="border:0;width:80px;height:15px" src="/jurisprudencia/n/images/valid_css_blue.png" alt="¡CSS Válido!" ></a>&nbsp;&nbsp;			
		</p>
	</div><!--footer-->
	</div><!--container-->
</div><!--esWeb-->
<script type="text/javascript">
Calendar.setup({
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

</script>


</body>
</html>
