<?php
/*if($_SERVER['REQUEST_TIME'] > strtotime('2012-10-29 13:35') AND $_SERVER['REQUEST_TIME'] < strtotime('2012-10-30 00:01') ){header("Location: http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar/sinservicio.php");
exit;
}*/
?>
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
	<div id="boton" style="padding-right:2%; text-align:right; "><input value="CERRAR" onclick="cierraVer()" type="button"><hr></div>
    <div id="soloTexto"></div>	
</div><!--esPrint-->

<div id="esWeb">
	<div id="container">
	<div id="top">
		<div id="topnav"><a title="Instructivo de Uso" target="_blank" href="ayuda/ayuda.php">Ayuda</a> | <a href="mailto:aeluani@jus.mendoza.gov.ar">Contacto</a>&nbsp;&nbsp;</div>
		<h1>PODER JUDICIAL DE LA PROVINCIA DE MENDOZA</h1>
		<span>SERVICIO DE INFORMACI&Oacute;N JUR&Iacute;DICA</span>	
		<div id="aviso">
		<!--P&aacute;gina optimizada para: Internet Explorer 6.0 o superior y para Firefox 3.0 o superior.<br>Si tiene problemas actualice su navegador.
		Si tiene problemas con esta p&aacute;gina haga click en&nbsp;&nbsp;<a title="Version 2.1" target="_self" href="/documental/jurisprudencia/consulta/index.php">Versi&oacute;n Anterior</a>-->
		</div>
	</div><!--top-->
		
	<div id="menuHorizontal" class="indentmenu"> </div>
		
	<div id="izq">
		<div id="menu">
			<ul>
				<li class="titM ini">JURISPRUDENCIA</li>
				<li><a onclick="sMenu(&quot;SC&quot;); return false" id="SC" href="#">Suprema Corte</a></li>
				<li><a onclick="sMenu(&quot;CCI&quot;); return false" id="CCI" href="index.php">C&aacute;maras Civiles</a></li>
				<li><a onclick="sMenu(&quot;CAF&quot;); return false" id="CAF" href="index.php">C&aacute;mara de Apela. de Familia</a></li>
				<li><a onclick="sMenu(&quot;CCR&quot;); return false" id="CCR" href="index.php">C&aacute;maras Penales</a></li>
				<li><a onclick="sMenu(&quot;CAC&quot;); return false" id="CAC" href="index.php">Apelaci&oacute;n en lo Criminal</a></li>
				<li><a onclick="sMenu(&quot;TPM&quot;); return false" id="TPM" href="index.php">Trib. Penales Menores</a></li>
				<li><a onclick="sMenu(&quot;LAB&quot;); return false" id="LAB" href="index.php">C&aacute;maras Laborales</a></li>
				<li><a onclick="sMenu(&quot;JCO&quot;); return false" id="JCO" href="index.php">Jdos. Correccionales</a></li>
				<li class="titM" style="display:block; ">FALLOS DE PRIMERA INSTANCIA</li>
                <li><a onclick="sMenu(&quot;GCI&quot;); return false" id="GCI" href="index.php?">Tribunal de Gesti&oacute; Asociada - GEJUAS</a></li>
				<li><a onclick="sMenu(&quot;JCI&quot;); return false" id="JCI" href="index.php?">Juzgados Civiles</a></li>
				<li><a onclick="sMenu(&quot;TTR&quot;); return false" id="TTR" href="index.php?">Tribunales Tributarios</a></li>
				
<!--BLOQUE INVISIBLE-->
				<li class="ult"  style="display:none"><a onclick="sMenu(&quot;SIMPLE&quot;); return false" id="SIMPLE" href="index.php">B&uacute;squeda Simple</a></li>			
				
				<li style="display:none; "><a onclick="sMenu(&quot;JQU&quot;); return false" id="JQU" href="index.php?">Juzgados Concursales</a></li>
				<!--FIN Bloque Invisible-->					

			</ul>
		</div><!--menu-->
        <br>&nbsp;<br>
	</div><!--izq-->
		
	<div id="content">
		<h3 id="esFuero"></h3><!--esFuero-->
		<div id="sonDatos">
			<div id="dTes" class="subcolumns">
				<div class="c15l"><div class="subcr"><label for="tes">Tesauro:</label></div></div>
				<div class="c75l"><div class="subc"><input type="text" id="tes"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('tesauro')"></div></div>
			</div>
			
			<div id="dElTe" class="subcolumns">
				<div class="c15l"><div class="subcr">&nbsp;&nbsp;</div></div>
				<div class="c75l"><div id="elTe" class="subc" ></div></div>
				<div class="c10r"><div class="subl"></div></div>
			</div>
			
			<div id="dLib" class="subcolumns">
				<div class="c15l"><div class="subcr"><label for="libre">Libre:</label></div></div>
				<div class="c75l"><div class="subc"><input type="text" id="libre"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('libre')"></div></div>
			</div>
			
			<div id="dMat" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Materia:</label></div></div>
				<div class="c75l"><div class="subc"><select id="materia"><option value="0">Seleccionar...</option></select></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('materia')"></div></div>
			</div>
			
			<div id="dTri" class="subcolumns">
				<div class="c15l"><div class="subcr"><label for="tribunal" >Tribunal:</label></div></div>
				<div class="c75l"><div class="subc"><select id="tribunal"><option value="0">Seleccionar...</option></select></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('tribunal')"></div></div>
			</div>
			
			<div id="dExp" class="subcolumns">
				<div class="c15l"><div class="subcr"><label for="expediente">N&deg; Expte.:</label></div></div>
				<div class="c75l"><div class="subc"><input type="text" id="expediente"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('expediente')"></div></div>
			</div>
			
			<div id="dPar" class="subcolumns">
				<div class="c15l"><div class="subcr"><label for="partes">Partes:</label></div></div>
				<div class="c75l"><div class="subc"><input type="text" id="partes"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('partes')"></div></div>
			</div>
			
			<div id="dPre" class="subcolumns">
				<div class="c15l"><div class="subcr"><label for="preopinante">Preopinante:</label></div></div>
				<div class="c75l"><div class="subc"><input type="text" id="preopinante"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('preopinante')"></div></div>
			</div>
			
			<div id="dFec" class="subcolumns">
				<div class="c15l"><div class="subcr"><label for="cota">Fecha:</label></div></div>
				<div class="c20l"><div class="subc"><select id="cota"><option value="0">Seleccionar...</option><option value="=">Igual</option><option value="&lt;=">Anterior</option><option value="&gt;=">Posterior</option></select></div></div>
				<div class="c55l"><div class="subc"><input type="text" id="fecha" class="minimo" ><input type="button" class="x" id="lanzador" value="..."></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('fecha')"></div></div>
			</div>
			
			<div id="dUbi" class="subcolumns">
				<div class="c15l"><div class="subcr"><label for="ubica">Ubicaci&oacute;n:</label></div></div>
				<div class="c20l"><div class="subc"><select id="ubica"><option value="0">Seleccionar...</option><option value="A">Libro de Autos</option><option value="S">Libro de Sentencias</option></select></div></div>
				<div class="c05l"><div class="subc"><label for="libro">Lib.</label></div></div>
				<div class="c22l"><div class="subc"><input type="text" maxlength="4" id="libro" class="minimo" ></div></div>
				<div class="c05l"><div class="subc"><label for="fojas">Fs.:</label></div></div>
				<div class="c22l"><div class="subc"><input type="text" maxlength="3" id="fojas" class="minimo"></div></div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('u')"></div></div>
			</div>		
			
			<div id="dNor" class="subcolumns">
				<div class="c15l"><div class="subcr"><label for="norma">Normativa:</label></div></div>
				<div class="c42l"><div class="subc"><select id="norma" ><option value="0">Seleccionar...</option></select></div></div>
				<div class="c05l"><div class="subc"><label for="numero">N&deg;.</label></div></div>
				<div class="c11l"><div class="subc"><input type="text" maxlength="6" class="minimo" id="numero"></div></div>
				<div class="c05l"><div class="subc"><label for="articulo">Art.:</label></div></div>
				<div class="c11l">
				  <div class="subc">
					<input type="text" maxlength="5" class="minimo" id="articulo">
				  </div>
				</div>
				<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('n')"></div></div>
			</div>
			
			<div id="dBot" class="subcolumns">
				<div class="c15l"><div class="subcr"><label for="mostrar">Resultados<br>&nbsp;&nbsp;&nbsp;a Mostrar:</label></div></div>
				<div class="c20l"><div class="subcl"><select id="mostrar"><option value="1">1</option><option selected="selected" value="5">5</option><option value="10">10</option></select></div></div>
				<div class="c65r"><div class="subcl">
                  <input id="bBusca" type="button" value="Buscar">				  
                  <input id="bBorra" type="button" value="Limpiar" ></div></div>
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
			Webmaster:&nbsp;<a href="mailto:aeluani@jus.mendoza.gov.ar">Ingeniera Amira Eluani</a><!--&nbsp;-&nbsp;Tel.:&nbsp;0261449584-->&nbsp;&nbsp; <a href="http://validator.w3.org/check?uri=referer"><img src="/jurisprudencia/n/images/valid_html401_blue.png" alt="Valid HTML 4.01 Transitional" style="border:0;width:80px;height:15px" ></a>
			<a href="http://jigsaw.w3.org/css-validator/check/referer"><img style="border:0;width:80px;height:15px" src="/jurisprudencia/n/images/valid_css_blue.png" alt="¡CSS V&aacute;lido!" ></a>&nbsp;&nbsp;
		 	<label class="version">Versi&oacute;n 2.1, agosto 2011</label>			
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

<script language="javascript" type="text/javascript">
	var aux = false;
	var e = '<? echo $_GET[expediente]; ?>';
	var t = '<? echo $_GET[t]; ?>';
	var u = '<? echo $_GET[ubica]; ?>';
	var l = '<? echo $_GET[libro]; ?>';
	var f = '<? echo $_GET[fojas]; ?>';
	var fa = '<? echo $_GET[fallo]; ?>';
	var su = '<? echo $_GET[sumario]; ?>';
	
	if(t!=""){
	
		if(e!=""){
			$('expediente').value = decodeURIComponent(e);
			aux = true; 
		}
		if(u!="" && l!="" && f!=""){
			$('ubica').value = decodeURIComponent(u);
			$('libro').value = decodeURIComponent(l);
			$('fojas').value = decodeURIComponent(f);
			aux = true;
		}
		
		if(fa!=""){
			aux = false;
			switch(t){
				case "SC": instancia = "SC"; break;
				case "CCI": instancia = "CC"; break;
				case "CCR": instancia = "CR"; break;
				case "CAC": instancia = "CA"; break;
				case "TPM": instancia = "CM"; break;
				case "LAB": instancia = "CT"; break;
				case "JCO": instancia = "CO"; break;
				case "JCI": instancia = "JC"; break;
				case "GCI": instancia = "GC"; break; // GEJUAS CIVIL
				case "JQU": instancia = "JQ"; break;
				case "TTR": instancia = "TR"; break;		
				case "CAF": instancia = "CF"; break;
				//default: return;
			}//switch(t)
			
			buscaporFallo(instancia,fa,su); //buscar.js
		}
				
		if(aux==true){
			sMenu(t);
			valida(t);
		}
			
	}//(t!="")
	/*if(e!="" && t!=""){
		$('expediente').value = decodeURIComponent(e);
		sMenu(t);
		valida(t);
	}*/
</script>
</body>
</html>
