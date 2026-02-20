<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>CONSULTA DE JURISPRUDENCIA</title>
    
    <link href="css/forma.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/tabla.css" rel="stylesheet" type="text/css" media="screen" />
    
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/materias.js"></script>	
    <script language="javascript" type="text/javascript" src="funciones/tribunal.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/normativa.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/valida.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/consulta.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/seleccion.js"></script>
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>
	<!--FIN CALENDARIO-->  
</head>
<body>
<div id="cuerpo">
	<div id="header"></div>
	<div id="contenedor">
		<div id="izquierda">
        	<div id="menu">...Cargando... </div><!--menu-->
        </div><!--izquierda-->		
        
		<div id="derecha">
        	<div id="invisible" style="display:none; ">
			<form action="" method="get" name="f1" id="f1" target="_blank">
				<label>tabla</label><input name="tabla" type="text" id="tabla" />
				<label>mostrar</label>
				<input name="mostrar" type="text" id="mostrar" disabled readonly="" value="1" />
				<label>desde</label>
				<input name="desde" type="text" id="desde" disabled readonly="" value="0" />
				<label>total</label>
				<input name="total" type="text" id="total" disabled readonly="" value="0" />
				<label>encontrados</label>
				<input name="encontrados" type="text" id="encontrados" disabled readonly="" value="0" />
				
				<label>selecc</label><input name="sel" type="text" id="sel" />
			</form>
			</div><!--invisible-->	
            
			<div id="esInicio">
            	<img src="images/inicio.gif" class="imgIni" />
            </div><!--esInicio-->
			
            <div id="esFuero"></div><!--esFuero-->
            
			<div id="procesando" style="display:none; ">
				<br />
				<img src="images/ajax-loader.gif" />
				<br /><label>Buscando...</label>
			</div><!--procesando-->
			
			<div id="sonDatos" >	
            
                <div id="esSimple" class="tabla" style="display:none;">
                    <div class="fila">
                        <div class="leyenda">Libre:</div>
                        <div class="col1"><input name="sLibre" type="text" id="sLibre" /></div>
                        <div class="col2"><input type="button" value="X" onclick="sb1()" /></div>
                    </div><!--fila-->
                    
                    <div class="fila">
                        <div class="leyenda">Tesauro:</div>
                        <div class="col1"><textarea name="sTesauro" cols="" rows="2" id="sTesauro"></textarea></div>
                        <div class="col2"><input type="button" value="X" onclick="sb2()" /></div>
                    </div><!--fila-->
                    
                    <div class="fila" id="sElTribunal">
                        <div class="leyenda">Tribunal</div>
                        <div id="todosJuzgados" class="col1"></div>
                        <div class="col2">
                            <input type="button" value="X" onclick="sb3()" style="visibility:hidden; " />
                        </div>	
                    </div><!--fila-->
                    
                    <div class="fila">
                        <div class="leyenda">Fecha:</div>
                        <div id="sFilafecha">
                            <select name="scota" id="scota" onchange="scbiaC()">
                              <option value="0" selected>Seleccionar...</option>
                              <option value="=">Igual</option>
                              <option value="<=">Anterior</option>
                              <option value=">=">Posterior</option>
                            </select>
                            <input name="sFecha" type="text" id="sFecha" readonly=""/>
                            <input type="button" id="slanzador" class="imag"  />
                        </div>		
                        <div class="col2"><input type="button" value="X" onclick="sb4()" /></div>
                    </div><!--fila-->
                    
                    <div id="botoneraSimple" class="botonera">
                  		<input name="bBuscaSim" type="button" id="bBuscaSim" value="Buscar" onclick="iniciar()" />				
                 		<input name="bBorraSim" type="button" id="bBorraSim" value="Limpiar" onclick="limpiaTodo()" />
                	</div><!--botonera-->	
                </div><!--esSimple-->
                
                    
                <div id="tabla1" class="tabla" style="display:none;" >
                    <div class="fila">
                        <div class="leyenda">Libre:</div>
                        <div class="col1"><input name="libre" type="text" id="libre" /></div>
                        <div class="col2"><input type="button" value="X" onclick="b1()" /></div>
                    </div><!--fila-->
                    
                    <div class="fila">
                        <div class="leyenda">Tesauro:</div>
                        <div class="col1"><textarea name="tesauro" cols="" rows="2" id="tesauro"></textarea></div>
                        <div class="col2"><input type="button" value="X" onclick="b2()" /></div>
                    </div><!--fila-->
                    
                    <div class="fila">
                        <div class="leyenda">Materia:</div>
                        <div id="sonMaterias" class="col1"> <label>...Cargando..</label> </div>
                        <div class="col2"><input type="button" value="X" onclick="b3()" /></div>
                    </div><!--fila-->
                    
                    <div class="fila" id="elTribunal">
                        <div id="sala" class="leyenda">Tribunal</div>
                        <div id="sonJuzgados" class="col1"></div>
                        <div class="col2"><input type="button" id="bB4" value="X" onclick="b4()" style="visibility:hidden; " /></div>	
                    </div><!--fila-->
                    
                    <div class="fila">
                        <div class="leyenda">N&ordm; de Expte.:</div>
                        <div class="col1"><input name="expediente" type="text" id="expediente" onkeydown="return acceptNum(event)" onpaste="return false" /></div>
                        <div class="col2"><input type="button" value="X" onclick="b5()" /></div>
                    </div><!--fila-->
                    
                    <div class="fila">
                        <div class="leyenda">Partes:</div>
                        <div class="col1"><input name="partes" type="text" id="partes" /></div>
                        <div class="col2"><input type="button" value="X" onclick="b6()" /></div>
                    </div><!--fila-->
                    
                    <div class="fila">
                        <div class="leyenda">Preopinante:</div>
                        <div class="col1"><input name="preopinante" type="text" id="preopinante" /></div>
                        <div class="col2"><input type="button" value="X" onclick="b7();" /></div>
                    </div><!--fila-->
                    
                    <div class="fila">
                        <div class="leyenda">Fecha:</div>
                        <div id="filafecha">
                            <select name="cota" id="cota" onchange="cbiaC()">
                              <option value="0" selected>Seleccionar...</option>
                              <option value="=">Igual</option>
                              <option value="<=">Anterior</option>
                              <option value=">=">Posterior</option>
                            </select>
                            <input name="fecha" type="text" id="fecha" readonly=""/>
                            <input type="button" id="lanzador" class="imag"  />
                        </div>		
                        <div class="col2"><input type="button" value="X" onclick="b8()" /></div>
                    </div><!--fila-->
                    
                    <div class="fila" id="trUbi">
                        <div class="leyenda">Ubicaci&oacute;n:</div>
                        <div id="filaubica" class="col1">
                            <select name="ubica" id="ubica" class="cota" onchange="cbiaU()">
                                <option value="0" selected>Seleccionar...</option>
                                <option value="A">Libro de Autos</option>
                                <option value="S">Libro de Sentencias</option>
                            </select>
                            <label>Libro</label>
                            <input name="libro" type="text" id="libro" onkeypress="return acceptNum(event)" disabled maxlength="4" />
                            <label>Fs.</label>
                            <input name="fojas" type="text" id="fojas" onkeypress="return acceptNum(event)" disabled maxlength="3" />
                        </div>
                        <div class="col2"><input type="button" value="X" onclick="b9()" /></div>
                    </div><!--fila-->
                    
                    <div class="fila" id="trNor">
                        <div class="leyenda">Normativa:</div>
                        <div id="filaNorma" class="col1">
                            <div id="esNormativa"></div>
                            <label>&nbsp;&nbsp;N&ordm;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                            <input name="numero" type="text" id="numero" onkeypress="return acceptNum(event)"  maxlength="6" />
                            <label>Art</label>
                            <input name="articulo" type="text" id="articulo" disabled maxlength="5" />
                        </div><!--filaNorma-->
                        
                        <div class="col2"><input type="button" value="X" onclick="b10()" /></div>
                    </div><!--fila-->
                    
                    <div id="botonera1" class="botonera">
                        <input name="bBusca" type="button" id="bBusca" value="Buscar" onclick="comenzar()" />				
                        <input name="bBorra" type="button" id="bBorra" value="Limpiar" onclick="borraTodo()" />
                    </div><!--botonera-->	
                    
                </div><!--tabla1-->
            </div><!--sonDatos-->
            
			<div id="esSql" style="display:none " >esSql</div>
			<div id="sqlFal" style="display:none " >sqlFal</div>
			<div id="sqlSum" style="display:none " >sqlSum</div>
			<div id="sqlRef" style="display:none " >sqlRef</div>
			
			<div id="esRespuesta" style="display:none;">	
            	<div id="linkVolver">
                	<input class="nvaConsulta" type="button" value="Nueva Consulta" onclick="nuevaConsulta()" />
                </div><!--linkVolver-->
            
            	<div align="center">
                  <table width="66%"  border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td id="botNavega">
                          <input name="bPri" id="bPri" type="button" class="boton_nav" value="<<   Primero" onclick="irPri();" />
                          <input name="bAnt" id="bAnt" type="button" class="boton_nav" value="<  Anterior" onclick="irAnt();" />
                          <input name="bSig" id="bSig" type="button" class="boton_nav" value="Siguiente   >" onclick="irSig();" />					
                          <input name="bUlt" id="bUlt" type="button" class="boton_nav" value="Último   >>" onclick="irUlt();" />
                      </td>
                    </tr>
                  </table>
				</div>
               
                <div id="esCantidad"></div><!--esCantidad-->
                
				<div id="esFila">esFila</div>
			</div><!--esRespuesta-->
            
		</div><!--derecha-->
        
	</div><!--contenedor-->
    
    <div id="sonElegidos" style="display:none;" >
    	<input name="bEle" type="button" onclick="elegidos()" value="Ver" />
		<input name="bLim" type="button" onclick="limpEle()" value="Limpiar" />
    	<div id="elige"></div>
    </div><!--sonElegidos-->
    
	<div id="footer"></div>
</div><!--cuerpo-->

<div id="cuerpo2" style="display:none; ">
	<div align="right" style="padding-right:2%; ">
   		 <input name="bcierraS" type="button" value="CERRAR" onclick="cierraVer()" />
         <hr />
    </div>
    
    <div id="soloTexto"></div>
</div>

</body>
</html>

<script language="javascript" type="text/javascript">

buscaMat();
setTimeout('normativa()',500);
setTimeout('tribunales()',1000);
setTimeout('menu()',1500);


Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

Calendar.setup({
	inputField     :    "sFecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "slanzador"   // el id del botón que lanzará el calendario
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


function comenzar(){
	var mat = false;
	mat = verificaMateria();
	
	var tri = false;
	tri = verificaTribunal();
	
	if(mat==true && tri==true){
		var vale=false;
		vale = valeDatos();//alert(vale); valida.js
		if(vale==true){
			document.getElementById('procesando').style.display = 'block';
			document.getElementById('sonDatos').style.display = 'none';
			consultar(); //consulta.js		
		}else{//(vale=='true')
			document.getElementById('procesando').style.display = 'none';
		}
	}else{//(mat==true && tri==true)
		comenzar();
	}//(mat==true && tri==true)
}

function iniciar(){
	var vale = false;
	var libre = document.getElementById('sLibre').value;	
	libre = libre.trim();
	document.getElementById('sLibre').value = libre;
	var tesauro = document.getElementById('sTesauro').value;
	tesauro = tesauro.trim();
	document.getElementById('sTesauro').value = tesauro;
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
		//document.getElementById('sonDatos').style.display = 'none';
		//document.getElementById('procesando').style.display = 'block';		
		busca();//consulta.js
	}else{//(vale=='true')
		//document.getElementById('sonDatos').style.display = 'block';
//		document.getElementById('procesando').style.display = 'none';
//		document.getElementById('esRespuesta').style.visibility = 'hidden';
	}
}

function verificaMateria(){
	if(!document.getElementById('sMateria')){
		var m = '<select name="sMateria" id="sMateria" >';
		m+= '<option value="0">Seleccionar...</option>';
		m+= '</select>';
		document.getElementById('sonMaterias').innerHTML = m;
	}
	return true;	
}

function verificaTribunal(){
	if(!document.getElementById('sTribunal')){
		var t = '<select name="sTribunal" id="sTribunal" >';
		t+= '<option value="0">Seleccionar</option>';
		t+= '</select>';	
		document.getElementById('sonJuzgados').innerHTML = t;
	}
	return true;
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

</script>

