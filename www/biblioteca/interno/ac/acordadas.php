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
	<title>ACORDADAS</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/acordadas.js"></script>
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
			
			<input name="id_acordada" type="hidden" id="id_acordada" disabled readonly="" />
			<div id="esTitulo">esTitulo</div>
			<div id="esProceso" align="center">
				<br /><br /><img src="images/ajax-loader.gif" /><br />Procesando...
			</div><!--esProceso-->
			
			<div id="esConsulta">
				<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla">
				  <tr>
				    <td class="eti" width="22%">&nbsp;</td>
				    <td width="71%">&nbsp;</td>					
					<td width="7%">&nbsp;</td>
			      </tr>
				  <tr>
					<td width="22%" class="eti">Acordada Número:</td>
					<td width="71%">
						<input name="numero" type="text" id="numero" class="txtmenor" onkeypress="return acceptNum(event)"/>
						<select name="sNum" class="txtbis" id="sNum">
							  <option value="0" selected="selected">&nbsp;</option>
							  <option value="bis">bis</option>
							  <option value="ter">ter</option>
							  <option value="cuar">cuar</option>
							  <option value="rp">Res.Presidencia</option> 
							  <option value="rf">M.P.Fiscal</option>
							  <option value="rd">M.P.Defensa</option>
							  <option value="gf">Gestion Familia</option>				  
							  <option value="gp">Gestion Penal</option>
							  <option value="ug">UGYC - CIVIL</option>			
						</select>
					</td>
					<td width="7%"><input name="borraNum1" type="button" class="botonimagen" onclick="boNu1()" /></td>
				  </tr>
				  <tr>
					<td class="eti" >Tema:</td>
					<td><input name="tema" type="text" id="tema" /></td>					
					<td><input name="borraNum2" type="button" class="botonimagen" onclick="boNu2()" /></td>
				  </tr>
				  <tr>
					<td class="eti" >A&ntilde;o Promulgaci&oacute;n:</td>
					<td><input name="ano" type="text" id="ano1" onkeypress="return acceptNum(event)"/></td>
					<td><input name="borraNum3" type="button" class="botonimagen" onclick="boNu3()" /></td>
				  </tr>
				  <tr>
					<td class="eti" >A&ntilde;o de Publicaci&oacute;n:</td>
					<td><input name="ano" type="text" id="ano2" onkeypress="return acceptNum(event)"/></td>
					<td><input name="borraNum4" type="button" class="botonimagen" onclick="boNu4() "/></td>
				  </tr>
				  <tr>
				  	<td colspan="3">&nbsp;</td>
				  </tr>
				</table>
				
				<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla" >
					<tr>
						<td align="center">
                          <input name="bConsultar" type="button" class="boton" value="Consultar" onclick="validaConsulta()" />							
                          <input name="bBorrar" type="button" class="boton" value="Limpiar" onclick="limpiaConsulta()" />
					  </td>
					</tr>
				</table>
			</div><!--esConsulta-->
			
			<div id="resCantidad">resCantidad</div><!--resCantidad-->
			<div id="resConsulta">resConsulta</div><!--resConsulta-->
			<!--<div id="esVerTo">esVerTo</div>esVerTo-->
		    <div id="esCargar">				
				<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla">
				  <tr>
				    <td class="eti" width="22%">&nbsp;</td>
				    <td width="71%">&nbsp;</td>					
					<td width="7%">&nbsp;</td>
			      </tr>
				  <tr>				  
					<td width="22%" class="eti">Acordada Número:</td>
					<td width="71%">
						<input name="carNumero" type="text" id="carNumero" class="txtmenor" onkeypress="return acceptNum(event)"/>
						<select name="sNum" class="txtbis" id="carSNum">
							  <option value="0" selected="selected">&nbsp;</option>
							  <option value="bis">bis</option>
							  <option value="ter">ter</option>
							  <option value="cuar">cuar</option>
							  <option value="rp">Res.Presidencia</option> 							  
							  <option value="rf">M.P.Fiscal</option>
							  <option value="rd">M.P.Defensa</option>	
							  <option value="gf">Gestion Familia</option>				  
							  <option value="gp">Gestion Penal</option>
							  <option value="ug">UGYC - Civil</option>
						</select>
					</td>
					<td width="7%"><input name="borraNum5" type="button" class="botonimagen" onclick="boNu5()"/></td>
				  </tr>
				  <tr>
				    <td class="eti" align="center" >Fecha Publaci&oacute;n: </td>
				    <td>
						<input name="fecha2" type="text" class="fecha" id="fecha2" />
						<input type="button" id="lanzador2" class="botoncalendar" value=""  /></td>
				    <td><input name="borraNum6" type="button" class="botonimagen" onclick="boNu8()" /></td>
			      </tr>
				  <tr>
					<td class="eti" >Tema:</td>
					<td>
						<!--<input name="carTema" type="text" id="carTema"  />-->
						<textarea name="carTema" cols="" rows="" id="carTema" class="area"></textarea>
					</td>					
					<td><input name="borraNum7" type="button" class="botonimagen" onclick="boNu6()" /></td>
				  </tr>
				  <tr>
				    <td class="eti" align="center" >Fecha Promulgaci&oacute;n:</td>
				    <td>
						<input name="fecha1" type="text" class="fecha" id="fecha1" />
						<input type="button" id="lanzador1" class="botoncalendar" value=""  />
					</td>
				    <td><input name="borraNum8" type="button" class="botonimagen" onclick="boNu7()" /></td>
			      </tr>				
				   <tr>
				  	<td colspan="3">&nbsp;</td>
				  </tr>		  
				</table>
				
				<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla" >
					<tr>
					  <td align="center">
							<input name="bGrabar" type="button" class="boton" value="Grabar" onclick="validaGrabar();" />
                            <input name="bBorrar" type="button" class="boton" value="Limpiar" onclick="limpiaGrabar()" />
</td>
					</tr>
				</table>		
			</div><!--esCargar-->

			<div id="esBorrar">				
				<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla">			 
				  <tr>
				  	<td colspan="3">&nbsp;</td>
				  </tr>
				  <tr>
					<td width="22%" class="eti">Acordada Número:</td>
					<td width="71%">
						<input name="borNumero" type="text" id="borNumero" class="txtmenor" onkeypress="return acceptNum(event)"/>
						<select name="borSNum" class="txtbis" id="borSNum">
							  <option value="0" selected="selected">&nbsp;</option>
							  <option value="bis">bis</option>
							  <option value="ter">ter</option>
							  <option value="cuar">cuar</option>
							  <option value="rp">Res.Presidencia</option> 
							  <option value="rf">M.P.Fiscal</option>
							  <option value="rd">M.P.Defensa</option>	
							  <option value="gf">Gestion Familia</option>				  
							  <option value="gp">Gestion Penal</option>
							  <option value="ug">UGYC - Civil</option>
						</select>
					</td>
					<td width="7%"><input name="borraNum9" type="button" class="botonimagen" onclick="limpiaBorrar()" /></td>
				  </tr>
				   <tr>
				  	<td colspan="3">&nbsp;</td>
				  </tr>		
				</table>	
					
				<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla" >
					<tr>
					  <td align="center">
							<input name="bBuscar" type="button" class="boton" value="Aceptar" onclick="validarBorra()" />
					  </td>
					</tr>
				</table>			
			</div><!--esBorrar-->
						
			<div id="esModificar">			
				<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla">			 
				  <tr>
				  	<td colspan="3">&nbsp;</td>
				  </tr>
				  <tr>
					<td width="22%" class="eti">Acordada Número:</td>
					<td width="71%">
						<input name="modNumero" type="text" id="modNumero" class="txtmenor" onkeypress="return acceptNum(event)"/>
						<select name="modSNum" class="txtbis" id="modSNum">
							  <option value="0" selected="selected">&nbsp;</option>
							  <option value="bis">bis</option>
							  <option value="ter">ter</option>
							  <option value="cuar">cuar</option>
							  <option value="rp">Res.Presidencia</option> 
							  <option value="rf">M.P.Fiscal</option>
							  <option value="rd">M.P.Defensa</option>		
							  <option value="gf">Gestion Familia</option>			  
							  <option value="gp">Gestion Penal</option>
							  <option value="ug">UGYC - Civil</option>
						</select>
					</td>
					<td width="7%"><input name="borraNum11" type="button" class="botonimagen" onclick="limpiaModificar()" /></td>
				  </tr>
				   <tr>
				  	<td colspan="3">&nbsp;</td>
				  </tr>		
				</table>		
					
				<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla" >
					<tr>
					  <td align="center">
							<input name="bBuscar" type="button" class="boton" value="Buscar para Modificar" onclick="validarModifica()" />
</td>
					</tr>
				</table>			
			
			</div><!--esModificar-->		
			<div id="resBorra"></div><!--resBorra-->
			<div id="esEditar">				
				<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla">
				  <tr>
				    <td class="eti" width="22%">&nbsp;</td>
				    <td width="71%">&nbsp;</td>					
					<td width="7%">&nbsp;</td>
			      </tr>
				  <tr>				  
					<td width="22%" class="eti">Acordada Número:</td>
					<td width="71%">
						<input name="ediNumero" type="text" id="ediNumero" class="txtmenor" onkeypress="return acceptNum(event)"/>
						<select name="ediSNum" class="txtbis" id="ediSNum">
							  <option value="0" selected="selected">&nbsp;</option>
							  <option value="bis">bis</option>
							  <option value="ter">ter</option>
							  <option value="cuar">cuar</option>
							  <option value="rp">Res.Presidencia</option> 
							  <option value="rf">M.P.Fiscal</option>
							  <option value="rd">M.P.Defensa</option>	
							  <option value="gf">Gestion Familia</option>				  
							  <option value="gp">Gestion Penal</option>
							  <option value="ug">UGYC - Civil</option>
						</select>
					</td>
					<td width="7%"><input name="borraNum12" type="button" class="botonimagen" /></td>
				  </tr>
				  <tr>
				    <td class="eti" align="center" >Fecha Publaci&oacute;n: </td>
				    <td>
						<input name="ediFecha2" type="text" class="fecha" id="ediFecha2" />					    <input type="button" id="ediLanzador2" class="botoncalendar" value=""  /></td>
				    <td><input name="borraNum13" type="button" class="botonimagen" />;</td>
			      </tr>
				  <tr>
					<td class="eti" >Tema:</td>
					<td>
						<textarea name="ediTema" cols="" rows="" id="ediTema" class="area"></textarea>
					</td>					
					<td><input name="borraNum14" type="button" class="botonimagen" /></td>
				  </tr>
				  <tr>
				    <td class="eti" align="center" >Fecha Promulgaci&oacute;n:</td>
				    <td>
						<input name="ediFecha1" type="text" class="fecha" id="ediFecha1" />
						<input type="button" id="ediLanzador1" class="botoncalendar" value=""  />
					</td>
				    <td><input name="borraNum15" type="button" class="botonimagen" /></td>
			      </tr>		
				  <tr>
				  	<td colspan="3">&nbsp;</td>
				  </tr>		  
				</table>
				
				<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla" >
					<tr>
						<td align="center">
                          <input name="bGrabar" type="button" class="boton" value="Modificar" onclick="validaModifi();" />							
					  </td>
					</tr>
				</table>		
			</div><!--esEditar-->
			<div id="resEditar"></div><!--resEditar-->
			<div id="resModificado"></div><!--resModificado-->
			<form action="" method="get" name="f1" id="f1"></form>
		
		</div><!--derecha-->
	</div><!--contenedor-->
	<div id="footer"></div>
</div><!--cuerpo-->

</body>
</html>
<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "fecha1",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador1"   // el id del botón que lanzará el calendario
});

Calendar.setup({
	inputField     :    "fecha2",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador2"   // el id del botón que lanzará el calendario
});
Calendar.setup({
	inputField     :    "ediFecha1",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "ediLanzador1"   // el id del botón que lanzará el calendario
});

Calendar.setup({
	inputField     :    "ediFecha2",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "ediLanzador2"   // el id del botón que lanzará el calendario
});

estado = leerCookie();//alert(estado); 
//var estado = true;
if(estado==true){
	menu();
	var accion = '<? echo $_GET[accion]; ?>'
	ocultaDivs();
	
	switch(accion){
		case "consultar":
			document.getElementById('esTitulo').innerHTML = "ACORDADAS - CONSULTAR";
			document.getElementById('esConsulta').style.display = "block";
			document.getElementById('esConsulta').style.visibility = "visible";		
			document.getElementById('numero').focus();	
			break;			
		case "verTo":
			document.getElementById('esTitulo').innerHTML = "ACORDADAS - VER TODAS";		
			setTimeout("buscarAco(accion)",500);//buscarAco('verTo')
			break;	
		case "cargar":
			document.getElementById('esTitulo').innerHTML = "ACORDADAS - CARGAR";		
			document.getElementById('esCargar').style.display = "block";
			document.getElementById('esCargar').style.visibility = "visible";		
			document.getElementById('carNumero').focus();	
			break;
		case "borrar":
			document.getElementById('esTitulo').innerHTML = "ACORDADAS - BORRAR";
			document.getElementById('esBorrar').style.display = "block";
			document.getElementById('esBorrar').style.visibility = "visible";
			document.getElementById('borNumero').focus();
			break;
		case "modificar":
			document.getElementById('esTitulo').innerHTML = "ACORDADAS - MODIFICAR";
			document.getElementById('esModificar').style.display = "block";
			document.getElementById('esModificar').style.visibility = "visible";	
			document.getElementById('modNumero').focus();
			break;
	}

	
}else{
	document.f1.action="loguin.php";
	document.f1.submit();	
}

function boNu1(){
	document.getElementById('numero').value = "";
	document.getElementById('sNum').value = "0";
	document.getElementById('numero').focus();
	return;
}

function boNu2(){
	document.getElementById('tema').value = "";
	document.getElementById('tema').focus();
	return;
}

function boNu3(){
	document.getElementById('ano1').value = "";
	document.getElementById('ano1').focus();
	return;
}

function boNu4(){
	document.getElementById('ano2').value = "";
	document.getElementById('ano2').focus();
	return;
}

function limpiaConsulta(){	 
	 boNu2();
  	 boNu3();
	 boNu4();	
	 boNu1();	 
}

function boNu5(){
	document.getElementById('carNumero').value = "";
	document.getElementById('carSNum').value = "0";
	document.getElementById('carNumero').focus();
	return;
}

function boNu6(){
	document.getElementById('carTema').value = "";
	document.getElementById('carTema').focus();
	return;
}

function boNu7(){
	document.getElementById('fecha1').value = "";
	document.getElementById('fecha1').focus();
	return;
}

function boNu8(){
	document.getElementById('fecha2').value = "";
	document.getElementById('fecha2').focus();
	return;
}

function limpiaGrabar(){
	boNu6();
	boNu7();
	boNu8();
	boNu5();
}

function limpiaBorrar(){
	document.getElementById('borNumero').value = "";
	document.getElementById('borSNum').value = "0";
	document.getElementById('borNumero').focus();
	return;
}

function limpiaModificar(){
	document.getElementById('modNumero').value = "";
	document.getElementById('modSNum').value = "0";
	document.getElementById('modNumero').focus();
	return;
}
</script>
