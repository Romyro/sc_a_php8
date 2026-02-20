<?php header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/acordadas/acordadas.php'); exit; ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	<title>JURISPRUDENCIA: MEN&Uacute; DE CARGA</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/decretos.js"></script>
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
		<div id="izquierda">IZQUIERDA</div><!--izquierda-->		
		<div id="derecha">	
			<form action="loguin.php" method="get" name="loguin" id="loguin"></form>			
			<input name="id_decreto" type="hidden" id="id_decreto" disabled readonly="" />
			<input name="accion" type="hidden" id="accion" disabled readonly="" />
			<input name="mostrar" type="hidden" id="mostrar" disabled readonly="" value="5" />
			<input name="desde" type="hidden" id="desde" disabled readonly="" value="0" />
			<input name="total" type="hidden" id="total" disabled readonly="" value="0" />
			<input name="encontrados" type="hidden" id="encontrados" disabled readonly="" value="0" />
			
			<div id="esTitulo">esTitulo</div>
			<div id="esProceso" align="center">
				<br /><br /><img src="images/ajax-loader.gif" /><br />Procesando...
			</div><!--esProceso-->
			
			<div id="sonDatos">			
				
				<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla">
				  <tr>
				    <td class="eti" width="22%">&nbsp;</td>
				    <td width="71%">&nbsp;</td>					
					<td width="7%">&nbsp;</td>
			      </tr>				 
				  <tr id="nu">
					<td width="22%" class="eti">Decreto Número:</td>
					<td width="71%">
						<input name="numero" type="text" id="numero" class="txtmenor" onkeypress="return acceptNum(event)"/>
						<select name="sOrden" class="txtbis" id="sOrden">
							  <option value="0" selected="selected">&nbsp;</option>
							  <option value="bis">bis</option>
							  <option value="ter">ter</option>
							  <option value="cuar">cuar</option>
						</select>
					</td>
					<td width="7%"><input name="bBo" type="button" class="botonimagen" onclick="bo1()" /></td>
				  </tr>
				
				  <tr id="te">
					<td class="eti" >Tema:</td>
					<td><input name="tema" type="text" id="tema" /></td>					
					<td><input name="bBo" type="button" class="botonimagen" onclick="bo2()" /></td>
				  </tr>
				  
				  <tr id="mi">
					<td class="eti" >Ministerio: </td>
					<td>
						<select name="sMinisterio" id="sMinisterio" class="cbx">
						  <option value="0" selected="selected">Seleccionar...</option>
						  <option value="Ministerio de Gobierno">Ministerio de Gobierno</option>
						  <option value="Ministerio de Medio Ambiente y Obras Publicas">Ministerio de Medio Ambiente y Obras Publicas</option>
						  <option value="Ministerio de Economia">Ministerio de Economia</option>
						  <option value="Ministerio de Hacienda">Ministerio de Hacienda</option>
						  <option value="Ministerio de Desarrollo Social">Ministerio de Desarrollo Social</option>
						  <option value="Ministerio de Justicia y Seguridad">Ministerio de Justicia y Seguridad</option>
						  <option value="Ministerio de Salud">Ministerio de Salud</option>
						  <option value="Ministerio de Turismo">Ministerio de Turismo</option>
						
						</select>
					</td>
					<td><input name="bBo" type="button" class="botonimagen" onclick="bo3()" /></td>
				  </tr>
				
				  <tr id="fe">
					<td class="eti" >Fecha:</td>
					<td>
						<input name="fecha" type="text" class="fecha" id="fecha" />
						<input type="button" id="lanzador" class="botoncalendar" value=""  />
					</td>
					<td><input name="bBo" type="button" class="botonimagen" onclick="bo4() "/></td>
				  </tr>
				  
				  <tr id="pa">
				  	<td class="eti" >P&aacute;gina:</td>
					<td>
						<input name="pagina" type="text" id="pagina" onkeypress="return acceptNum(event)"/>
					</td>
					<td><input name="bBo" type="button" class="botonimagen" onclick="bo5() "/></td>
				  </tr>

				  <tr>
				  	<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
				  </tr>
				  
				  <tr align="center" id="bo">				  	
				  	<td colspan="3" align="center">
						<input name="bBuscar" id="bBuscar" type="button" class="boton" value="Buscar" onclick="valeBusca();" />
						<input name="bGrabar" id="bGrabar" type="button" class="boton" value="Grabar" onclick="valeBusca();" />
						<input name="bModificar" id="bModificar" type="button" class="boton" value="Modificar" onclick="valeBusca();" />
						<input name="bEliminar" id="bEliminar" type="button" class="boton" value="Eliminar" onclick="valeBusca();" />
						<input name="bLimpiar" id="bLimpiar" type="button" class="boton" value="Limpiar" onclick="limpia();" />
					</td>					 	
				  </tr>	
				  					  
				  <tr>
				  	<td colspan="3">&nbsp;</td>
				  </tr>	  
				</table>
				
			</div><!--sonDatos-->
			
			<div id="botNavega" align="center">
					<input name="bPri" id="bPri" type="button" class="boton_nav" value="Primero" onclick="irPri();" />
					<input name="bAnt" id="bAnt" type="button" class="boton_nav" value="Anterior" onclick="irAnt();" />
                    <input name="bSig" id="bSig" type="button" class="boton_nav" value="Siguiente" onclick="irSig();" />					
                  <input name="bUlt" id="bUlt" type="button" class="boton_nav" value="Último" onclick="irUlt();" />		
				 
			</div><!--botNavega-->
			
			<div id="esCantidad">esCantidad</div><!--esCantidad-->
			
			<div id="esRespuesta">esRespuesta</div><!--esRespuesta-->		
			
			<form action="" method="get" name="f1" id="f1"></form>
		
		</div><!--derecha-->
	</div><!--contenedor-->
	<div id="footer"></div>
</div><!--cuerpo-->

</body>
</html>
<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});


estado = leerCookie();//alert(estado); 
//var estado = true;
if(estado==true){
	menu();
	var accion = '<? echo $_GET[accion]; ?>'
	if(accion!=""){
		document.getElementById('accion').value = accion;
		ocultaCeldas();
		ocultaDivs();		
		ocultaBotones();
		titulo();
		ocultaNavega();
	}
}else{//(estado==true)
	document.f1.action="loguin.php";
	document.f1.submit();	
}

function ve(nombre,v,ti){//ti="b"; display div b= block; i=inline;
	var objeto = document.getElementById(nombre);
	var dis=""; var vis=""; 
	switch(v){
		case "s": 
			if(ti=="b"){dis="block";}
			if(ti=="i"){dis="inline";}
			//if(ti=="tt"){dis="inherit";}
			vis="visible"; 
		break;
		case "n": dis="none"; vis="hidden"; break;
	}
	objeto.style.display = dis;
	objeto.style.visibility = vis;
	return;
}

function reseteo(nombre,ti){ //ti="c"; comboBox
	var objeto = document.getElementById(nombre);
	if(ti=="c"){objeto.value = "0";}
	else{objeto.value = "";}
}

function ocultaDivs(){
	ve('sonDatos','n','0');		
	ve('esCantidad','n','0');
	ve('esRespuesta','n','0');	
	return;
}

function ocultaCeldas(){
	ve('nu','n','0');
	ve('te','n','0');
	ve('mi','n','0');
	ve('fe','n','0');
	ve('pa','n','0');
	ve('bo','n','0');
	return;
}

function ocultaBotones(){
	ve('bBuscar','n','i');
	ve('bGrabar','n','i');
	ve('bModificar','n','i');
	ve('bEliminar','n','i');
	ve('bLimpiar','n','i');
	return;
}

function titulo(){
	var objeto = document.getElementById('esTitulo');
	var accion = document.getElementById('accion').value;
	if(accion!=""){
		switch(accion){
			case "consultar": 
				objeto.innerHTML = "DECRETOS - BUSCAR"; 
				ve('sonDatos','s','b');
				ve('nu','s','tt');
				ve('te','s','tt');
				ve('mi','s','tt');
				ve('fe','s','tt');
				ve('pa','s','tt');
				ve('bo','s','tt');
				ve('bBuscar','s','i');
				ve('bLimpiar','s','i');
				document.getElementById('numero').focus();
			break;
			case "verTo": 
				objeto.innerHTML = "DECRETOS - VER TODOS"; 
				setTimeout('busca()',800);
			break;
			case "cargar": 
				objeto.innerHTML = "DECRETOS - CARGAR NUEVO"; 
				ve('sonDatos','s','b');
				ve('nu','s','tt');
				ve('te','s','tt');
				ve('mi','s','tt');
				ve('fe','s','tt');
				ve('pa','s','tt');
				ve('bo','s','tt');
				ve('bGrabar','s','i');
				ve('bLimpiar','s','i');
				document.getElementById('numero').focus();
			break;
			case "editar": 
				objeto.innerHTML = "DECRETOS - MODIFICAR"; 
			break;
			case "borrar": 
				objeto.innerHTML = "DECRETOS - ELIMINAR"; 
				ve('sonDatos','s','b');
				ve('nu','s','tt');
				ve('bo','s','tt');
				ve('bBuscar','s','i');
				ve('bLimpiar','n','0');
				document.getElementById('numero').focus();			
			break;
			case "modificar": 
				objeto.innerHTML = "DECRETOS - MODIFICAR"; 
				ve('sonDatos','s','b');
				ve('nu','s','tt');
				ve('bo','s','tt');
				ve('bBuscar','s','i');
				ve('bLimpiar','n','0');
				document.getElementById('numero').focus();				
			break;		
			
		}
	}//(accion!="")
}

function bo1(){
	document.getElementById('numero').value = "";
	document.getElementById('sOrden').value = "0";
	var objeto = document.getElementById('numero');
	if(objeto.style.visibility = "visible"){
		objeto.focus();
	}
	return;
}

function bo2(){
	var objeto = document.getElementById('tema');
	objeto.value = "";
	if(objeto.style.visibility = "visible"){
		objeto.focus();
	}	
	return;
}

function bo3(){
	var objeto = document.getElementById('sMinisterio');
	objeto.value = "0";
	if(objeto.style.visibility = "visible"){
		objeto.focus();
	}	
	return;
}

function bo4(){
	var objeto = document.getElementById('lanzador');
	document.getElementById('fecha').value = "";
	if(objeto.style.visibility = "visible"){
		objeto.focus();
	}	
	return;
}

function bo5(){
	var objeto = document.getElementById('pagina');
	objeto('pagina').value = "";
	if(objeto.style.visibility = "visible"){
		objeto.focus();
	}		
	return;
}

function limpia(){
	bo5(); bo2(); bo3(); bo4(); bo1();
	document.getElementById('desde').value="0";
	document.getElementById('total').value="0";
	document.getElementById('encontrados').value="0";
	document.getElementById('esRespuesta').innerHTML="";
	document.getElementById('esCantidad').innerHTML="";
	ocultaNavega();
	return;
}

</script>
