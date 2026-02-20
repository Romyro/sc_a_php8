<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>JURISPRUDENCIA: MEN&Uacute; DE CARGA</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fuero.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tribunal.js"></script>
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
        	<div id="menu"> </div><!--menu-->
        </div><!--izquierda-->			
		<div id="derecha">			
			<div id="esFuero">B&Uacute;SQUEDA LIBRE</div>
			<!--esFuero-->
			<div id="sonDatos">		    
			  <table width="100%"  border="0" cellspacing="0" cellpadding="0" class="tabla">
                <tr>
                  <td width="79" class="celTit">Libre:</td>
                  <td colspan="3"><input name="tLibre" type="text" id="tLibre" />
                  </td>
                  <td><input type="button" class="botonimagen" value="" onclick="borraLib()" />  
				  </td>
                </tr>
                <tr>
                  <td class="celTit">Tesauro:</td>
                  <td colspan="3"><textarea name="tTesauro" cols="" rows="2" id="tTesauro" class="area"></textarea></td>
                  <td><input type="button" class="botonimagen" value="" onclick="borraTes()" /></td>
                </tr>
                <tr>
                  <td class="celTit">Materia:</td>
                  <td colspan="3" id="sonMaterias">&nbsp;</td>
                  <td><input type="button" class="botonimagen" value="" onclick="borraMat()" /></td>
                </tr>
				
				<div id="elTribunal">
				<tr>
					<td class="celTit" id="sala">Tribunal:</td>
					<td colspan="3" id="sonJuzgados">&nbsp;</td>
					<td><input type="button" id="bBorraTri" class="botonimagen" value="" onclick="borraTri()" style="visibility:hidden; " /></td>
				</tr>
				</div><!--elTribunal"-->
                <tr>
                  <td class="celTit">Fecha:</td>
                  <td width="167"><select name="cota" id="cota" onchange="cbiaC()"; class="cota">
                      <option value="0" selected>Seleccionar...</option>
                      <option value="=">Igual</option>
                      <option value="<=">Anterior</option>
                      <option value=">=">Posterior</option>
                    </select>
                  </td>
                  <td width="273"><input name="tFecha" type="text" id="tFecha" readonly="" /></td>
                  <td width="21">
				  	<input type="button" id="lanzador" class="botoncalendar" value=""  />
				  	<!--<img id="lanzador" style="vertical-align: middle;" alt="Seleccionar Fecha" src="images/calendar.png"/>-->
				  
				  
                  </td><td width="24"><input type="button" class="botonimagen" value="" onclick="borraFec()" /></td>
                </tr>
                <tr>
                  <td colspan="5">&nbsp;</td>
                </tr>
              </table>
			  <div align="center">
                <input name="bBusca" type="button" id="bBusca" value="Buscar" class="boton" onclick="comenzar()" />				
                <input name="bBorra" type="button" id="bBorra" value="Borrar" class="boton" onclick="borraTodo()" />
			  </div><!--center-->			  
			</div><!--sonDatos-->
			<input name="m" type="text" id="m" />
			<input name="total" type="text" id="total" />
			
			<div id="procesando">
				<br /><br />
				<img src="images/ajax-loader.gif" />
				<br />Buscando...
			</div><!--procesando-->
			
			<div id="esSql" style="visibility:hidden; "></div>
			<div id="sqlFal" style="visibility:hidden; "></div>
			<div id="sqlSum" style="visibility:hidden; "></div>
			<div id="sqlRef" style="visibility:hidden; "></div>
			<div id="esRespuesta">
				
				<table width="100%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
					<td width="40%" >&nbsp;</td>
					<td width="60%" >&nbsp;</td>
				  </tr>
				  <tr>
					<td id="esCantidad" style="padding-left:10px; text-align:left; ">&nbsp;</td>
					<td id="linkVolver" style="padding-right:0px; text-align:right; ">
						<input class="nvaConsulta" type="button" value="Nueva Consulta" onclick="nuevaConsulta()" />
						<!--<a href= "#" onClick="nuevaConsulta()">Nueva Consulta</a>-->
					</td>
				  </tr>
				</table>
				<br /><hr /><br />

				
				<!--<div id="esCantidad"></div>-->
				<div id="esFila"></div>
				<div id="esNavega"></div>
			</div><!--esRespuesta-->
		</div><!--derecha-->
	</div><!--contenedor-->
	<div id="footer"></div>
</div><!--cuerpo-->

</body>
</html>
<script language="javascript" type="text/javascript">

var tabla = "<? echo $_GET['tabla']; ?>";
document.getElementById('tabla').value = tabla;
document.getElementById('tLibre').focus();
if(tabla=="SC"){document.getElementById('bBorraTri').style.visibility = "hidden";
}else{document.getElementById('bBorraTri').style.visibility = "visible"; }
menu();
setTimeout('fuero()',100);
setTimeout('buscaMat()',200);
setTimeout('tribunal()',400);

Calendar.setup({
	inputField     :    "tFecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

function cbiaC(){
	var valor = document.getElementById('cota').value;
	if(valor=="0"){document.getElementById('tFecha').value = "";}	
	else{document.getElementById('lanzador').focus();}	
}

function cbiaU(){
	var valor = document.getElementById('ubica').value;
	if(valor=="0"){
		document.getElementById('tLibro').value = "";
		document.getElementById('tLibro').disabled = true;
		document.getElementById('tFojas').value = "";
		document.getElementById('tFojas').disabled = true;
	}else{		
		document.getElementById('tLibro').disabled = false;
		document.getElementById('tFojas').disabled = false;
		document.getElementById('tLibro').focus();
	}
}

function comenzar(){
	var vale;
	vale = valeDatos();//	alert(vale);//valida.js
	if(vale==true){
		document.getElementById('sonDatos').style.display = 'none';
		document.getElementById('sonDatos').style.visibility = 'hidden';
		document.getElementById('procesando').style.display = 'block';
		document.getElementById('procesando').style.visibility = 'visible';
		//document.getElementById('esRespuesta').style.display = 'block';
		//document.getElementById('esRespuesta').style.visibility = 'visible';
		armaSql();//sql.js
		var sql = document.getElementById('esSql').innerHTML;//alert(sql);
		setTimeout('busqueda()',600);//consulta.js
	}else{//(vale=='true')
		document.getElementById('sonDatos').style.display = 'block';
		document.getElementById('sonDatos').style.visibility = 'visible';
		document.getElementById('procesando').style.display = 'none';
		document.getElementById('procesando').style.visibility = 'hidden';
		document.getElementById('esRespuesta').style.display = 'none';
		document.getElementById('esRespuesta').style.visibility = 'hidden';
	}
}

function borraLib(){
	document.getElementById('tLibre').value=""; 
	document.getElementById('tLibre').focus();
	return; 
}
function borraTes(){
	document.getElementById('tTesauro').value="";
	document.getElementById('tTesauro').focus();
	return; 
}
function borraMat(){document.getElementById('tMateria').value="0"; return; }

function borraTri(){
	var tabla = document.getElementById('tabla').value;
	if(tabla!="SC"){
		document.getElementById('sTribunal').value = "0";
	}
}

function borraExp(){
	document.getElementById('tExpediente').value=""; 
	document.getElementById('tExpediente').focus();
	return; 
}
function borraPar(){
	document.getElementById('tPartes').value=""; 
	document.getElementById('tPartes').focus();
	return; 
}
function borraPre(){
	document.getElementById('tPreopinante').value=""; 
	document.getElementById('tPreopinante').focus();
	return; 
}
function borraFec(){
	document.getElementById('cota').value="0";
	document.getElementById('tFecha').value="";		
	return; 
}
function borraUbi(){
	document.getElementById('ubica').value="0";
	document.getElementById('tLibro').value="";
	document.getElementById('tFojas').value="";
	return; 
}

function borraTodo(){
	borraLib();
	borraTes();
	borraMat();
	borraTri();
	borraExp();
	borraPar();
	borraPre();
	borraFec();
	borraUbi();
	document.getElementById('tLibre').focus();
	return;
}

</script>

