<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	<title>JURISPRUDENCIA: MEN&Uacute; DE CARGA</title>
	
	<link href="css/v4.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/print.css" rel="stylesheet" type="text/css" media="print" />
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/funciones.js"></script>	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tesauro.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/listados.js"></script>
	<!--<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tribunal.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallosPI.js"></script>-->
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
    
</head>
<body>
<div id="cuerpo">
	<div id="arriba">&nbsp;&nbsp;Jurisprudencia</div>
	<div id="contenedor">
		<div id="izquierda">
			<div id="menu" class="vnav">			 
			</div><!--menu-->
			<div id="tabla" style="color:#6699CC; "></div>
		</div><!--izquierda-->
		
		<div id="derecha">
		<!--sonDatos INICIO-->
    	  <div id="sonDatos">		  	 
			<div class="subcolumns">
			  <div class="c15l"><div class="subcr">&nbsp;</div></div> 			 
			  <div class="c85r"><div class="subcl">&nbsp;</div></div>
			</div><!--subcolumns-->								
					  	 
			<div id="dsFec" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Fecha:</label></div></div> 			 
			  <div class="c80l"><div class="subcl"><input name="sFecha" type="text" id="sFecha" disabled /></div></div>
			  <div class="c05r"><div class="subcl"><a href="#" id="lanzador"><img src="/jurisprudencia/interno/c/images/calendar.gif" class="lanzador" /></a></div></div>
			</div>
			  	 
			<div id="dFec" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Fecha:</label></div></div> 			 
			  <div class="c85r"><div class="subcl"><input name="fecha" type="text" id="fecha" /></div></div>
			</div>			
					  	 
			<div id="dTri" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Expte.:</label></div></div> 			 
			  <div class="c85r"><div class="subcl"><input name="expediente" type="text" id="expediente" /></div></div>
			</div>			
					  	 
			<div id="dNum" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label id="nInstancia">Instancia:</label></div></div> 			 
			  <div class="c85r"><div class="subcl" id="dTribunal"></div></div>
			</div>				
					  	 
			<div id="dTip" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Tipo:</label></div></div> 			 
			  <div class="c85r"><div class="subcl" id="dsTipo"></div></div>
			</div>
					  	 
			<div id="dAct" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Actor:</label></div></div> 			 
			  <div class="c85r"><div class="subcl"><input name="actor" type="text" id="actor" /></div></div>
			</div>		
					  	 
			<div id="dDem" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Demandado:</label></div></div> 			 
			  <div class="c85r"><div class="subcl"><input name="demandado" type="text" id="demandado" /></div></div>
			</div>		
					  	 
			<div id="dObj" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Objeto:</label></div></div> 			 
			  <div class="c85r"><div class="subcl"><input name="objeto" type="text" id="objeto" /></div></div>
			</div>		
					  	 
			<div id="dMag" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Magistrados:</label></div></div> 			 
			  <div class="c85r"><div class="subcl" ><input name="magistrados" type="text" id="magistrados" /></div></div>
			</div>	
			
			<div id="dLib" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Libro:</label></div></div> 			 
			  <div class="c42l"><div class="subcl"><input name="li" type="text" id="li" maxlength="3" /></div></div>
			  <div class="c42l"><div class="subcl"><input name="libro" type="text" id="libro" disabled /></div></div>
			</div>
			
			<div id="dFoj" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Fojas:</label></div></div> 			 
			  <div class="c42l"><div class="subcl"><input name="fo" type="text" id="fo" maxlength="3" /></div></div>
			  <div class="c42l"><div class="subcl"><input name="fojas" type="text" id="fojas" disabled /></div></div>
			</div>			
			<div id="dBDatos" class="botones"></div>			
		</div><!--sonDatos FIN-->
		
		
		
		<!--esFallo INICIO-->
		<div id="esFallo"></div><!--esFallo FIN-->
		
		<div id="botoneraS">Espere...</div>
		<div id="sonSumarios"></div>
		<!--sonDatosS INICIO-->
		<div id="sonDatosS">			  	 
			<div class="subcolumns">
			  <div class="c15l"><div class="subcr">&nbsp;</div></div> 			 
			  <div class="c85r"><div class="subcl">&nbsp;</div></div>
			</div><!--subcolumns-->			
					  	 
			<div id="dMat" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Materia:</label></div></div> 			 
			  <div class="c85r"><div class="subcl" id="dMateria" >m</div></div>
			</div>				
					  	 
			<div id="dTes" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Tesauro:</label></div></div> 			 
			  <div class="c85r"><div class="subcl"><input type="text" id="tes" name="tes"></div></div>
			</div>						
					  	 
			<div id="dElTe" class="subcolumns">
			  <div class="c15l"><div class="subcr">&nbsp;</div></div> 
			  <div class="c85r"><div class="subcl" id="elTe"></div></div> 			 			 
			</div>		
			
			<div id="dVoc" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Voces:</label></div></div> 
			  <div class="c85r"><div class="subcl"><input type="text" id="voces" name="voces"></div></div> 			 			 
			</div>	
			
			<div id="dTex" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Texto:</label></div></div> 
			  <div class="c85r"><div class="subcl"><textarea name="texto" cols="" rows="" id="texto"></textarea></div></div> 			 			 
			</div>
			
			<div id="dSum" class="subcolumns">
			  <div class="c15l"><div class="subcr"><label>Sumario:</label></div></div> 
			  <div class="c85r"><div class="subcl"><input type="text" id="sumario" name="sumario" disabled></div></div> 			 			 
			</div>			
			
						
				
			<div id="dNor" class="subcolumns">
				<div class="c15l"><div class="subcr">&nbsp;</div></div> 
		   		<div class="c85r"><div class="subcl" id="lasNormas"></div></div>
			</div>
			
			
			<div id="dBDatosS" class="botones">
				<input name="bGrabarS" type="button" id="bGrabarS" value="Grabar" class="boton" onclick="actualizaS()" />
				<!--<input name="bAgregarN" type="button" id="bAgregarN" value="Agregar Normas" class="boton" onclick="agregarN();" />-->
				<input name="bCancelarS" type="button" id="bCancelarS" value="Cancelar" class="boton" onclick="cancelaGrabS()" />
			</div>				
			<div id="sTe"></div>					
		</div><!--sonDatosS FIN-->
		
					
		<div id="sonDatosN">
			<div id="dListN" class="subcolumns">
		  		<div class="c15l"><div class="subcr">&nbsp;</div></div> 
		  		<div class="c85r"><div class="subcl">&nbsp;</div></div>
			</div>	
				
			<div id="dListN" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Norma:</label></div></div> 
			  	<div class="c85r"><div class="subcl" id="listNormas"></div></div>
			</div>	
				
			<div id="dLey" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Ley N&uacute;m:</label></div></div> 
			  	<div class="c85r"><div class="subcl"><input name="numero" type="text" id="numero" /></div></div>
			</div>	
				
			<div id="dLey" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Art&iacute;culo:</label></div></div> 
			  	<div class="c85r"><div class="subcl"><input name="articulo" type="text" id="articulo" /></div></div>
			</div>			
				
			<div id="dSumN" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Sumario:</label></div></div> 
			  	<div class="c85r"><div class="subcl"><input name="sumN" type="text" id="sumN" disabled /></div></div>
			</div>			
				
		  <div id="dBDatosS" class="botones">
				<input name="bGrabarN" type="button" id="bGrabarN" value="Grabar" class="boton" onclick="grabaN()" />					
                <input name="bCerrarN" type="button" id="bCerrarN" value="Cerrar" class="boton" onclick="bCerrarNeoN()" />
</div>	
				
		</div><!--sonDatosN FIN -->
		
		
		
		<!--sonSumarios INICIO -->
		<div id="sonSumarios">
			
		</div><!--sonSumarios FIN -->
		
		</div><!--derecha-->
	</div><!--contenedor-->

	<div id="pie">- Inform&aacute;tica Documental-	</div>
	

</div><!--cuerpo-->

</body>
</html>
<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "sFecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzar&aacute; el calendario
});

menu(); //menu.js
inicio(); //funciones.js
materias(); //listados.js
posi(); //tesauro.js
fNormas(); //listados.js
/************/
/* EVENTOS  */
/************/

$('expediente').onkeydown = soloNumeros;
$('sFecha').onchange = saltaExpediente;
$('actor').onkeydown = saltaDemandado;
$('demandado').onkeydown = saltaObjeto;
$('objeto').onkeydown = saltaMagistrados;
$('magistrados').onkeydown = saltaLi;
$('li').onkeyup = soloNumeros;
$('fo').onkeyup = soloNumeros;
$('tes').onkeyup = busT; //tesauro.js
//$('texto').onkeydown = maxCaracteres;


//$('sTribunal').onkeydown = saltaAceptar;



//var estado = leerCookie();
//alert(estado);
/*
if(estado==false){
	document.f1.action="../index.php";
	document.f1.submit();
}

function esNombre(){	
	var t = document.getElementById('sTribunal').selectedIndex;
	var tribunal = document.getElementById('sTribunal').options[t].text;
	document.getElementById('tribunal').value = tribunal;
}*/
</script>
