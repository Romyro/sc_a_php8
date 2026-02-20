<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
	"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en"><!-- Source is http://webhost.bridgew.edu/etribou/layouts/skidoo/demos/two_left_right.html -->
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<link rel="stylesheet" href="css/v4.css" type="text/css" media="screen" />		
	<link rel="stylesheet" href="css/screen.css" type="text/css" media="screen" />
	<link rel="stylesheet" href="css/print.css" type="text/css" media="print" />
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>	
	<script language="javascript" type="text/javascript" src="funciones/eventos.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/base.js"></script>
	
	
	<!----CALENDARIO---->
	 <script src="/jurisprudencia/interno/ot/jscalendar/src/js/jscal2.js"></script>
    <script src="/jurisprudencia/interno/ot/jscalendar/src/js/lang/es.js"></script>
    <link rel="stylesheet" type="text/css" href="/jurisprudencia/interno/ot/jscalendar/src/css/jscal2.css" />
    <link rel="stylesheet" type="text/css" href="/jurisprudencia/interno/ot/jscalendar/src/css/border-radius.css" />

    <link rel="stylesheet" type="text/css" href="/jurisprudencia/interno/ot/jscalendar/src/css/matrix/matrix.css" />
	<link rel="stylesheet" type="text/css" href="/jurisprudencia/interno/ot/jscalendar/src/css/reduce-spacing.css" />

  
	<!--FIN CALENDARIO-->
	
	
	
	
	
		
	<title>JURISPRUDENCIA</title>
</head>
<body>
<div id="oldBrowserNotice" class="hide">
	<p>
		This site will look much better in a browser that supports 
		<a href="http://www.webstandards.org/upgrade/" 
		title="Download a browser that complies with Web standards.">web 
		standards</a>, but it is accessible to any browser or Internet 
		device.
	</p>
</div><!--oldBrowserNotice-->

<div id="pageWrapper">
	<hr class="hide" />
	<div id="masthead" class="inside">
		<h1>Jurisprudencia</h1>
	</div><!--masthead-->
	<hr class="hide" />
	<div id="esMenu" class="hnav"></div><!--hnav-->
	
	<div id="outerColumnContainer">
	  <div id="innerColumnContainer">
	  	
		<div id="esTitulo" class="titulo">TITULO</div>
				<div id="datosFallo">		
			<div class="subcolumns">
				<div class="c20l"><div class="subcr">&nbsp;</div></div> 			 
				<div class="c80r"><div class="subcl">&nbsp;</div></div>
			</div><!--subcolumns-->			
			
			<div id="divExp" class="subcolumns">
				<div class="c20l"><div class="subcr">
				  <h6>N&ordm; de Expte.:</h6>
				</div></div>			 
				<div class="c80r">
					<div class="subcl"><input name="expediente" type="text" id="expediente" /></div>
				</div><!--c80r-->
			</div><!--subcolumns-->		
				 
			<div id="divCar" class="subcolumns" >
				<div class="c20l"><div class="subcr">
				  <h6>Car&aacute;tula:</h6>
				</div></div>			 
				<div class="c80r">
					<div class="subcl"><input name="caratula" type="text" id="caratula" /></div>
				</div>
			</div><!--subcolumns-->
				 
			<div id="divTip" class="subcolumns" >
				<div class="c20l"><div class="subcr">
				  <h6>Tipo Resoluci&oacute;n:</h6>
				</div></div>			 
				<div class="c80r">
					<div class="subcl"><select id="tipo" name="tipo">					  
					  <option value="S">Sentencia</option>
					  <option value="A">Auto</option>
					</select></div>
				</div>
			</div><!--subcolumns-->
			
			<div id="divFec" class="subcolumns">
				<div class="c20l"><div class="subcr">
				  <h6>Fecha:</h6>
				</div></div>			 
				<div class="c73"  >
					<div class="subcl"><input name="fecha" type="text" id="fecha" style="width:100%; " readonly="readonly" /></div><!--subcl-->
				</div><!--c75-->
				<div class="c07r"><div class="subcl">
					<!--<img id="lanzador" src="/jurisprudencia/interno/ot/images/calendar.jpg" />-->
					<input id="lanzador" name="lanzador" type="button"/>
				</div>
				</div>
			</div><!--subcolumns-->
				 
			<div id="divMag" class="subcolumns" >
				<div class="c20l"><div class="subcr">
				  <h6>Juez / Jueces:</h6>
				</div></div>			 
				<div class="c80r">
					<div class="subcl"><input name="magistrados" type="text" id="magistrados" /></div>
				</div>
			</div><!--subcolumns-->	
			
			<div id="divOri" class="subcolumns" >
				<div class="c20l"><div class="subcr">
				  <h6>Tribunal Origen:</h6>
				</div></div>			 
				<div class="c80r">
					<div class="subcl"><input name="origen" type="text" id="origen" /></div>
				</div>
			</div><!--subcolumns-->			
			
			<div id="divObs" class="subcolumns" >
				<div class="c20l"><div class="subcr">
				  <h6>Observaciones:</h6>
				</div></div>			 
				<div class="c80r">
					<div class="subcl"><textarea name="observaciones" cols="" rows="6" id="observaciones"></textarea>
					</div>
				</div>
			</div><!--subcolumns-->	
			
			<div id="divIdF" class="subcolumns" >
				<div class="c20l"><div class="subcr">
				  <h6>Id fallo:</h6>
				</div></div>			 
				<div class="c80r"><div class="subcl"><input name="id_fallo" type="text" id="id_fallo" readonly="readonly"  /></div>
				</div>
			</div><!--subcolumns-->			
				
			<div id="divBotF" class="botones">
				
				<input name="bLimpiarF" type="button" id="bLimpiarF" value="Borrar" class="boton" onclick="limpiarTodo();" />
			</div>
							 
			<div class="subcolumns">
				<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l-->			 
				<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
			</div><!--subcolumns-->
		
		
		</div><!--datosFallo-->
		
<!--datosSumario-->		
		<div id="datosSumario">		
			<div class="subcolumns">
				<div class="c20l"><div class="subcr">&nbsp;</div></div> 			 
				<div class="c80r"><div class="subcl">&nbsp;</div></div>
			</div><!--subcolumns-->								
				 
			<div id="divMat" class="subcolumns" >
				<div class="c20l"><div class="subcr">
				  <h6>Materia:</h6>
				</div></div>			 
				<div class="c80r">
					<div class="subcl"><select id="materia" name="materia">					  
					  <option value="DERECHO PENAL">DERECHO PENAL</option>
					  <option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option>		  
					  <option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option>	  
					  <option value="DERECHO CIVIL">DERECHO CIVIL</option>	  
					  <option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option>	  
					  <option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option>
					</select></div>
				</div>
			</div><!--subcolumns-->
			
			
			<div id="divVoz" class="subcolumns">
				<div class="c20l"><div class="subcr">
				  <h6>Voces:</h6>
				</div></div>			 
				<div class="c80r">
					<div class="subcl"><textarea name="voces" cols="" rows="2" id="voces"></textarea></div>
				</div><!--c80r-->
			</div><!--subcolumns-->
				 
			<div id="divTex" class="subcolumns" >
				<div class="c20l"><div class="subcr">
				  <h6>Texto:</h6>
				</div></div>			 
				<div class="c80r">
					<div class="subcl"><textarea name="texto" cols="" rows="5" id="texto"></textarea></div>
				</div>
			</div><!--subcolumns-->
			
			<div id="divIdS" class="subcolumns" >
				<div class="c20l"><div class="subcr">
				  <h6>Id Sumario:</h6>
				</div></div>			 
				<div class="c80r"><div class="subcl"><input name="sumario" type="text" id="sumario" readonly="readonly" /></div>
				</div>
			</div><!--subcolumns-->			
				
			<div id="divBotS" class="botones">
				<input name="bBuscar" type="button" id="bBuscar" value="Buscar" class="boton" onclick="validaBus()" />
				<input name="bLimpiarS" type="button" id="bLimpiarS" value="Borrar" class="boton" onclick='limpiarDatosSumario()' />
			</div>
							 
			<div class="subcolumns">
				<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l-->			 
				<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
			</div><!--subcolumns-->
		
		
		</div><!--datosSumario-->
		
		<div id="sonFallos">F</div><!--sonFallos-->
		
		<div id="sonSumarios">S</div><!--sonSumarios-->
		
		
	  </div><!--innerColumnContainer-->			
	</div><!--outerColumnContainer-->
					
	<div class="clear mozclear"></div>
</div><!--pageWrapper-->

<div class="hide" id="nsFooterClear"><!-- for NS4's sake --></div>
<hr class="hide" />
<div id="footer" class="inside">
	<p style="margin:0;">
	&copy; Nobody. All CSS/HTML is released into the public domain.<br />
	<span style="color:#cc9;">Last updated on July 21, 2004</span>
	</p>
</div>
<hr class="hide" />



<script type="text/javascript">
//<![CDATA[	
	armaMenu();
	limpiarTodo();
	ocultarTodo();
	
	var cal = Calendar.setup({
	onSelect: function(cal) { cal.hide() },
	showTime: false,
	fdow:	   0  });
	cal.manageFields("lanzador", "fecha", "%d/%m/%Y");
	
	var expediente = document.getElementById('expediente');
	expediente.onkeypress = soloNumeros;	
	expediente.onfocus = noHabilBotonF
	//expediente.onfocus = limpiarSonFallos;
	
	/*
	var caratula = document.getElementById('caratula');
	caratula.onkeypress = vaTipo;
	var tipo = document.getElementById('tipo');
	tipo.onchange = function(){document.getElementById('lanzador').focus(); }
	tipo.onkeypress = vaLanzador;
	//var lanzador = document.getElementById('lanzador');
	//lanzador.onclick = function(){document.getElementById('magistrados').focus(); }

	var magistrados = document.getElementById('magistrados');
	magistrados.onkeypress = vaOrigen;
	var origen = document.getElementById('origen');
	origen.onkeypress = vaObservaciones;
	var observaciones = document.getElementById('observaciones');
	observaciones.onkeypress = vaBotonF;
	
	*/
	//for(i in cajasTexto){
		//cajasTexto[i].onkeypress = entrar;		
	//}
	
	
	/*window.onload = function{
		var expediente = document.getElementById('expediente');
		expediente.onkeyup = soloNumeros;
		expediente.onfocus = limpiarSonFallos;
	}*/
	

		
//]]>
</script>
</body>
</html>