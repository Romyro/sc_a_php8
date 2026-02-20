<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd" >
<head>

<title>JURISPRUDENCIA | Consulta</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" >
<meta http-equiv="Expires" content="0" >
<meta http-equiv="Pragma" content="no-cache" >
<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" >
<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" >

<link href="css/layout_styling_content.css" rel="stylesheet" type="text/css" >
<!--[if lte IE 7]>
<link href="css/patches/patch_styling_content.css" rel="stylesheet" type="text/css" />
<![endif]-->
<!--CALENDARIO-->
<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" >
<script type="text/javascript" src="../calendario/calendar.js"></script>
<script type="text/javascript" src="../calendario/calendar-es.js"></script>
<script type="text/javascript" src="../calendario/calendar-setup.js"></script>
<!--FIN CALENDARIO-->  
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
<script language="javascript" type="text/javascript" src="funciones/inicio.js"></script>
<script language="javascript" type="text/javascript" src="funciones/tribunal.js"></script>
<script language="javascript" type="text/javascript" src="funciones/normativa.js"></script>
<script language="javascript" type="text/javascript" src="funciones/valida.js"></script>
<script language="javascript" type="text/javascript" src="funciones/consulta.js"></script>
<script language="javascript" type="text/javascript" src="funciones/seleccion.js"></script>
<script language="javascript" type="text/javascript" src="funciones/tesauro.js"></script>

</head>
<body style="z-index:1; ">
<div class="page_margins">
  <!-- Hoja de impresión, fuera del estilo general -->
  <div id="cuerpo2" style="display:none;">
 	<div id="boton" align="right" style="padding-right:2%; ">
   		 <input name="bcierraS" type="button" value="CERRAR" onClick="cierraVer()" >
         <hr>
    </div>
    <div id="soloTexto"></div>
  </div><!--cuerpo2-->
   <!-- Fin Hoja de impresión, fuera del estilo general -->
  
  <div class="page" id="cuerpo">
    <div id="header">
      <div id="topnav">
       <!-- start: skip link navigation -->
        <a class="skip" href="#navigation" title="skip link">skip to navigation</a><span class="hideme">.</span>
        <a class="skip" href="#content" title="skip link">Skip to the content</a><span class="hideme">.</span>
        <!-- end: skip link navigation -->
        <span><a href="ayuda/ayuda.php" target="_blank" title="Ayuda">Ayuda</a> | <a href="mailto:aeluani@jus.mendoza.gov.ar">Contacto</a> | <a href="#"></a></span> 
      </div>	  
      <h1>PODER JUDICIAL DE LA PROVINCIA DE MENDOZA</h1>
      <span>SERVICIO DE INFORMACI&Oacute;N JUR&Iacute;DICA</span></div>
	  
    <!-- begin: main navigation #nav -->
    <div id="nav">
      <!-- skiplink anchor: navigation -->
      <a id="navigation" name="navigation"></a>
      <div class="hlist">
        <ul>
          <li><a href="http://www.jus.mendoza.gov.ar" target="_self">Inicio</a></li>
          <li><a href="http://www.jus.mendoza.gov.ar/organismos/biblioteca/index.php">Biblioteca</a></li>
          <li><a href="http://www.jus.mendoza.gov.ar/guia/oficina.php?param_oficina=11470000">Inform&aacute;tica Documental</a></li>
        </ul>
      </div>
    </div>
    <!-- end: main navigation -->
	
    <!-- begin: main content area #main -->
    <div id="main">
	<!-- begin: #col1 - first float column -->
      <div id="col1">
        <div id="col1_content" class="clearfix">
          <div class="info">
            <ul class="vlist" id="menu">
              <li>
                <h6 class="vlist">JURISPRUDENCIA</h6>
              </li>
              <li><a href='index.php' id='SC' onClick='sMenu("SC"); return false'>Suprema Corte</a></li>
              <li><a href='index.php' id='CCI' onClick='sMenu("CCI"); return false' >C&aacute;maras Civiles</a></li>
              <li><a href='index.php' id='CCR' onClick='sMenu("CCR"); return false' >C&aacute;maras Penales</a></li>
              <li><a href='index.php' id='CAC' onClick='sMenu("CAC"); return false' >Apelaci&oacute;n en lo Criminal</a></li>
              <li><a href='index.php' id='TPM' onClick='sMenu("TPM"); return false' >Trib. Penales Menores</a></li>
              <li><a href='index.php' id='LAB' onClick='sMenu("LAB"); return false' >C&aacute;maras Laborales</a></li>
              <li><a href='index.php' id='JCO' onClick='sMenu("JCO"); return false' >Jdos. Correccionales</a></li>
              <li><a href='index.php' id='SIMPLE' onClick='sMenu("SIMPLE"); return false' >B&uacute;squeda Simple</a></li>
              <li>
                <h6 class="vlist">FALLOS DE PRIMERA INSTANCIA</h6>
              </li>
              <li><a href='index.php?' id='JCI' onClick='sMenu("JCI"); return false'>Juzgados Civiles</a></li>
              <li><a href='index.php?' id='JQU' onClick='sMenu("JQU"); return false' >Juzgados Concursales</a></li>
            </ul>
          </div>
        </div>
      </div>
      <!-- end: #col1 -->	 
	  <!-- begin: #col3 static column -->
      <div id="col3">
        <div id="col3_content" class="clearfix">
          <!-- skiplink anchor: Content -->

            
          <div id="invisible" style="display:none; ">
			<form action="" method="get" name="f1" id="f1" target="_blank">
				<label>tabla</label><input name="tabla" type="text" id="tabla" >
				<label>mostrar</label>
				<input name="mostrar" type="text" id="mostrar" disabled value="1" >
				<label>desde</label>
				<input name="desde" type="text" id="desde" disabled value="0" >
				<label>total</label>
				<input name="total" type="text" id="total" disabled value="0" />
				<label>encontrados</label>
				<input name="encontrados" type="text" id="encontrados" disabled value="0" >
				
				<label>selecc</label><input name="sel" type="text" id="sel" >
			</form>
		  </div><!--invisible-->
          
          <div id="esInicio"></div><!--esInicio-->	
            
          <h2 id="esFuero"></h2>
          
          <div id="procesando" style="display:none; ">
            <br>
            <img src="images/ajax-loader.gif" alt="gif">
            <br><label>Buscando...</label>
		  </div><!--procesando-->
          
<!-- FORMULARIOS DE CONSULTAS -->         
        <div id="sonDatos" >
          	
        <!-- CONSULTA TESAURO --> 
		 <div id="esTesauro" style="display:none; z-index:3; ">
		  <table border="1" cellpadding="0" cellspacing="0" style="z-index:3" >			
		    <tr>
				<td class="c1">&nbsp;</td>
				<td class="c2">&nbsp;</td>
				<td class="c3">&nbsp;</td>
				<td class="c4">&nbsp;</td>
				<td class="c5">&nbsp;</td>
			</tr>
			<tr>
				<td class="c1">Tesauro</td>
				<td class="c234" colspan="3" >
					<input name="tes" type="text" id="tes" onKeyUp="busT()" style="z-index:3" >
				</td>
				<td class="c5"><input type="button" value="X" onClick="bT()" ></td>
			</tr>
		</table>
		
		<div id="contieneT" style="max-height:100px; overflow:auto; background-color:#CCCCCC; ">
		<div id="elTe" style="float:left; width:50%; background-color:#CCCCFF; font-size:85%; max-height:70px; overflow:auto; z-index:3;">&nbsp;</div>
		<div id="sTe" style="float:right; width:49%; background-color:#99CCFF; font-size:85%; max-height:70px; font-weight:bold; overflow:auto; z-index:3;">&nbsp;</div>
		</div>
	
		
		
         </div><!--esTesauro-->   
<!--Tesauro Seleccionado común a consulta NORMAL y SIMPLE-->		       
<!-- FIN CONSULTA TESAURO --> 

<!-- FORMULARIO DE CONSULTA SIMPLE -->           
          <div id="esSimple" style="display:none; clear:both; z-index:1;  " >
          
		   <table border="1" cellpadding="0" cellspacing="0" >
			<tr>
				<td class="c1">&nbsp;</td>
				<td class="c2">&nbsp;</td>
				<td class="c3">&nbsp;</td>
				<td class="c4">&nbsp;</td>
				<td class="c5">&nbsp;</td>
			</tr>
		  	<tr>
				<td class="c1">Libre</td>
				<td colspan="3" class="c234"><input name="sLibre" type="text" id="sLibre" ></td>
				<td class="c5"><input type="button" value="X" onClick="sb1()" ></td>
			</tr>
						
			<tr id="sElTribunal">			
				<td class="c1">Tribunal</td>
				<td id="todosJuzgados" colspan="3" class="c234" ></td>
				<td>&nbsp;</td>			
			</tr>
				         
			<tr>
				<td class="c1">Fecha</td>
				<td class="c2">
					<select name="scota" id="scota" onChange="scbiaC()">
                        <option value="0">Seleccionar...</option>
                        <option value="=">Igual</option>
                        <option value="<=">Anterior</option>
                        <option value=">=">Posterior</option>
                    </select>
				</td>
				<td colspan="2" class="c34"> 
					<input name="sFecha" type="text" id="sFecha" readonly="readonly"/>
					<img src="images/calendar.png" name="Imagen4" width="18" height="18" border="0" id="slanzador" alt="calendario" />
			    </td>
				<td class="c5"><input type="button" value="X" onClick="sb4()" /></td>
			</tr>

			<tr id="botoneraSimple">			
				<td colspan="5" class="c12345">
					<input name="bBuscaSim" type="button" id="bBuscaSim" value="Buscar" onClick="iniciar()" />				
                  	<input name="bBorraSim" type="button" id="bBorraSim" value="Limpiar" onClick="limpiaTodo()" />
				</td>				
			</tr>			
		</table>
		</div>
        <!--FIN FORMULARIO DE CONSULTA SIMPLE-->         

        <!-- FORMULARIO DE CONSULTA NORMAL -->    
          <div id="tabla1" style="display:none; clear:both; z-index:1" >       
          <table border="1" cellpadding="0" cellspacing="0" >
		  	<tr>
				<td class="c1">&nbsp;</td>
				<td class="c2">&nbsp;</td>
				<td class="c3">&nbsp;</td>
				<td class="c4">&nbsp;</td>
				<td class="c5">&nbsp;</td>
			</tr>
		  	<tr>
				<td class="c1">Libre</td>
				<td class="c234" colspan="3"><input name="libre" type="text" id="libre" /></td>
				<td class="c5"><input type="button" value="X" onClick="b1()" /></td>
			</tr>
			
			<tr>
				<td class="c1">Materia</td>
				<td class="c234" id="sonMaterias" colspan="3">...Cargando...</td>
				<td class="c5"><input type="button" value="X" onClick="b3()" /></td>
			</tr>
			
			<tr id="elTribunal">
				<td id="sala" class="c1">Tribunal</td>
				<td id="sonJuzgados" colspan="3" class="c234"></td>
				<td class="c5"><input type="button" id="bB4" value="X" onClick="b4()" style="visibility:hidden; " /></td>				
			</tr>
			
			<tr>
				<td class="c1">N&ordm; de Expte.</td>
				<td class="c234" colspan="3"><input name="expediente" type="text" id="expediente" onKeyUp='return acceptNum("expediente")' onpaste="return false" /></td>
				<td class="c5"><input type="button" value="X" onClick="b5()" /></td>
			</tr>
			
			<tr>
				<td class="c1">Partes</td>
				<td class="c234" colspan="3"><input name="partes" type="text" id="partes" /></td>
				<td class="c5"><input type="button" value="X" onClick="b6()" /></td>
			</tr>			
			              
			<tr>
				<td class="c1">Preopinante</td>
				<td class="c234" colspan="3"><input name="preopinante" type="text" id="preopinante" /></td>
				<td class="c5"><input type="button" value="X" onClick="b7();" /></td>				
			</tr>			

			<tr>
				<td class="c1">Fecha</td>
				<td class="c2">
					<select name="cota" id="cota" onChange="cbiaC()">
                        <option value="0" selected>Seleccionar...</option>
                        <option value="=">Igual</option>
                        <option value="<=">Anterior</option>
                        <option value=">=">Posterior</option>
                    </select>
				</td>                      
				<td class="c34" colspan="2">
					<input name="fecha" type="text" id="fecha" readonly="readonly"/>
					<img src="images/calendar.png" alt="calendario" name="Imagen3" width="18" height="18" border="0" id="lanzador" />
				</td>
				<td class="c5"><input type="button" value="X" onClick="b8()" /></td>
			</tr>	
			
			<div id="trUbi">
			<tr>
				<td class="c1">Ubicaci&oacute;n</td>
				<td class="c2">
					 <select name="ubica" id="ubica" class="cota" onChange="cbiaU()">
                          <option value="0" selected>Seleccionar...</option>
                          <option value="A">Libro de Autos</option>
                          <option value="S">Libro de Sentencias</option>
                     </select>
				</td>
				<td class="c3"><label>Libro:</label>
                      <input name='libro' type='text' id='libro' onKeyUp='return acceptNum("libro")' disabled maxlength="4" />
				</td>
				<td class="c4"><label>Fs.:</label>
					 <input name="fojas" type="text" id="fojas" onKeyUp='return acceptNum("fojas")' disabled maxlength="3" />
				</td>
				<td class="c5"><input type="button" value="X" onClick="b9()" /></td>
			</tr>
			</div>
			
			<div id="trNor">
			<tr>
				<td class="c1">Normativa</td>
				<td id="esNormativa" class="c23" colspan="2"></td>
				<td class="c4n"><label>Nº</label>
					<input name='numero' type='text' id='numero' onKeyUp='return acceptNum("numero")'  maxlength="6" />
					<label>Art.</label> 
					<input name="articulo" type="text" id="articulo" disabled maxlength="5" />
				</td>
				<td class="c5"><input type="button" value="X" onClick="b10()" /></td>
			</tr>
			</div>
			
			<tr id="botonera1">
				<td colspan="5" class="c12345">
					 <input name="bBusca" type="button" id="bBusca" value="Buscar" onClick="comenzar()" />
					 <input name="bBorra" type="button" id="bBorra" value="Limpiar" onClick="borraTodo()" />
				</td>
			</tr>
		  </table>
              
          </div><!--tabla1-->
          <!-- FIN FORMULARIO DE CONSULTA NORMAL --> 

	  <div id="capaFondo" style=" visibility:hidden; position:absolute; padding:0px; left:0px; top:0px; bottom:0px; background-image:url(images/trans02.gif); background-repeat:repeat; width:100%; height:596px; z-index:2; "></div>
	
      </div><!--sonDatos-->
<!-- FIN FORMULARIOS DE CONSULTA -->       
      
      <div id="esSql" style="display:none " >esSql</div>
      <div id="sqlFal" style="display:none " >sqlFal</div>
      <div id="sqlSum" style="display:none " >sqlSum</div>
      <div id="sqlRef" style="display:none " >sqlRef</div>
      
      <div id="esRespuesta" style="display:none;">
          <div id="botNavega">
            <input name="bPri" id="bPri" type="button" class="boton_nav" value="&lt;&lt; Primero" onClick="irPri();" />
            <input name="bAnt" id="bAnt" type="button" class="boton_nav" value="&lt; Anterior" onClick="irAnt();" />
            <input name="bSig" id="bSig" type="button" class="boton_nav" value="Siguiente &gt" onClick="irSig();" />					
            <input name="bUlt" id="bUlt" type="button" class="boton_nav" value="Último  &gt;&gt;" onClick="irUlt();" />
          </div> 
          <div id="linkVolver">
              <input class="nvaConsulta" type="button" value="Nueva Consulta" onClick="nuevaConsulta()" />
          </div>
         
          <div id="esCantidad"></div><!--esCantidad-->
          
          <div id="esFila">esFila</div>
      </div><!--esRespuesta-->
      
      <div id="sonElegidos" style="display:none;" >
    	<input name="bEle" type="button" onClick="elegidos()" value="Ver" />
		<input name="bLim" type="button" onClick="limpEle()" value="Limpiar" />
    	<div id="elige"></div>
      </div><!--sonElegidos-->
        
        </div>
      </div>
      <!-- end: #col3 -->
    </div>
    <!-- end: #main -->
    <!-- begin: #footer -->
    <div id="footer">Webmaster:&nbsp;<a href="mailto:aeluani@jus.mendoza.gov.ar">Ingeniera Amira Eluani</a>&nbsp;-&nbsp;Tel.:&nbsp;02614493202</div>
    <!-- end: #footer -->
  </div>
</div>

</body>
</html>

<script language="javascript" type="text/javascript">
inicio(); //inicio.js

Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

Calendar.setup({
	inputField     :    "sFecha",     
	ifFormat       :    "%d/%m/%Y",  
	button         :    "slanzador" 
});

function cbiaC(){
	var valor = document.getElementById('cota').value;
	if(valor=="0"){document.getElementById('fecha').value = "";}	
	else{document.getElementById('lanzador').focus();}	
}

function scbiaC(){
	var valor = document.getElementById('scota').value;
	if(valor=="0"){document.getElementById('sFecha').value = "";}	
	else{document.getElementById('slanzador').focus();}	
}

function cbiaU(){
	var valor = document.getElementById('ubica').value;
	if(valor=="0"){
		document.getElementById('libro').value = "";
		document.getElementById('libro').disabled = true;
		document.getElementById('fojas').value = "";
		document.getElementById('fojas').disabled = true;
	}else{		
		document.getElementById('libro').disabled = false;
		document.getElementById('fojas').disabled = false;
		document.getElementById('libro').focus();
	}
}


function comenzar(){//Búsqueda NORMAL, NO Simple
	var vale=false;
	vale = valeDatos();//alert(vale); valida.js
	if(vale==true){
		document.getElementById('procesando').style.display = 'block';
		document.getElementById('sonDatos').style.display = 'none';
		consultar(); //consulta.js		
	}else{//(vale=='true')
		document.getElementById('procesando').style.display = 'none';
	}
}

function iniciar(){//Búsqueda SIMPLE
	//var vale = false;
	var validar = false;
	var libre = document.getElementById('sLibre').value;	
	libre = libre.trim();
	document.getElementById('sLibre').value = libre;
	var tesauro = elegidosT(); //tesauro.js
//	var tesauro = document.getElementById('sTesauro').value;
//	tesauro = tesauro.trim();
//	document.getElementById('sTesauro').value = tesauro;
	var tribunal = document.getElementById('sTribunales').value;	//alert(tribunal);
	var cota = document.getElementById('scota').value; //alert(cota);
	if(cota!="0"){
		var fecha = document.getElementById('sFecha').value;
		if(fecha==""){alert("\nIngresar Fecha.\n");}
	}else{//if(cota!="0")
		var fecha = "";
		document.getElementById('sFecha').value = fecha;		
	}//if(cota!="0")
	
	if(libre=="" && tesauro=="" && tribunal=="0" && fecha==""){
		alert("\nERROR: Ingresar Algún Dato.\n");
		document.getElementById('sLibre').focus();
	}else{validar = true;}		
	
	if(validar==true){	
		document.getElementById('sonDatos').style.display = 'none';	
		busca();//consulta.js
	}else{//(vale=='true')
//		document.getElementById('sonDatos').style.display = 'block';
//		document.getElementById('esRespuesta').style.visibility = 'hidden';
	}
}

function nuevaConsulta(){
	document.getElementById('esSql').innerHTML = '';
	document.getElementById('sqlFal').innerHTML = '';
	document.getElementById('sqlSum').innerHTML = '';
	document.getElementById('sqlRef').innerHTML = '';
	document.getElementById('esCantidad').innerHTML = "";
	document.getElementById('esFila').innerHTML = '';
	document.getElementById('esRespuesta').style.display = "none";
	document.getElementById('sonDatos').style.display = 'block';
	document.getElementById('desde').value = '0';
	document.getElementById('total').value = '0';
	document.getElementById('encontrados').value = '0';
}

function cierraVer(){
	document.getElementById('soloTexto').innerHTML = "";
	document.getElementById('cuerpo').style.display = "block";
	document.getElementById('cuerpo2').style.display = "none";
}

//***************************************
// EVENTOS
//***************************************

document.getElementById('tabla1').onkeyup = keyEnter;
document.getElementById('tabla1').onclick = ocultaT;
document.getElementById('esSimple').onkeyup = keyEnter;
document.getElementById('esSimple').onclick = ocultaT;
document.getElementById('esTesauro').onkeyup = keyEnter;
document.getElementById('esTesauro').onclick = muestraT;

function keyEnter(elEvento) {
  var evento = elEvento || window.event;
   var caracter = evento.keyCode;
   if(caracter==13){comenzar();}
	 else{ return;  }
}

function ocultaT(elEvento){
	document.getElementById('sTe').style.display = "none";
	document.getElementById('tes').value = "";
	document.getElementById('capaFondo').style.visibility = "hidden";
	document.getElementById('tes').style.visibility = "hidden";
	document.getElementById('sTe').style.visibility = "hidden";
}

function muestraT(elEvento){
	document.getElementById('sTe').style.display = "block";
	document.getElementById('capaFondo').style.visibility = "visible";
	
	document.getElementById('esTesauro').style.visibility = "visible";
	document.getElementById('tes').style.visibility = "visible";
	document.getElementById('sTe').style.visibility = "visible";
	
	
}

//***************************************
// FIN DE EVENTOS
//***************************************

</script>
