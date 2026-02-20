<?php
header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/carga_sc.php"); exit; 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>JURISPRUDENCIA: DATOS INICIALES</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tribunal.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
    
</head>
<body>
<div id="cuerpo">
	<div id="titulo">JURISPRUDENCIA: CARGAR DATOS INICIALES</div>
	<div id="contenedor">
	<form action="" method="get" name="f1" id="f1">
      <input name="accionF" type="hidden" id="accionF" value="buscarF" />        
      <input name="fallo" type="hidden" id="fallo"/>		
	  <div id="tabla">	
		<table width=""  border="0" cellspacing="0" cellpadding="0">
			<tr>
				<td width="12%" class="celTit">Fecha:</td>
				<td width="85%">
					<input name="fecha" type="text" id="fecha" readonly="" class="texto" onchange="salta()"/>
				</td>
				<td width="3%">
					<img src="images/calendar.gif" id="lanzador" alt="Seleccionar Fecha"  class="calendario" />					
				</td>
			</tr>
			<tr>
				<td class="celTit">Expte. N&ordm; :</td>
				<td>
					<input name="expediente" type="text" id="expediente" onkeypress="return acceptNum(event)" onpaste="return false" />
				</td>
				<td></td>
			</tr>
			<tr>
				<td class="celTit">Instancia:</td>
				<td id="sonInstancias">
					<select onchange="cbiaInst()" id="sInstancia" name="sInstancia"><option value="0">Seleccionar...</option><option value="SC">SUPREMA CORTE DE JUSTICIA</option><option value="LAB">CAMARAS LABORALES</option><option value="CCR">CAMARAS EN LO CRIMINAL</option><option value="CAC">CAMARAS DE APELACIONES EN LO CRIMINAL</option></select>
				</td>
			</tr>
			<tr>
				<td class="celTit" id="celSala"></td>
				<td id="sonTribunales">
					<!--<select name="sTribunal" id="sTribunal" disabled>
					  <option value="0">Seleccionar...</option>
					</select>-->
				</td>
				<td></td>
			</tr>
		</table>  
		<hr />
		<input name="bAceptar" type="button" class="boton" id="bAceptar" value="Aceptar" onclick="valeIni()" />
        <input name="bCancel" type="button" class="boton" id="bCancel" value="Cancelar" onclick="cancela()" />			
	</div><!--tabla--> 
	</form><!--f1-->	      		
		
	</div><!--contenedor-->
	
	<!--<div id="footer">- Inform&aacute;tica Documental -	</div>-->

</div><!--cuerpo-->
</body>
</html>

<script language="javascript" type="text/javascript">

var vF; //valeFal
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});
//instancias();
var estado = leerCookie(); //alert(estado);

if(estado==false){
//	document.f1.action="../index.php";
//	document.f1.submit();
}//else{instancias(); }//tribunal.js

function cbiaInst(){
	var inst = document.getElementById('sInstancia').value;
	if(inst=="SC"){
		document.getElementById('celSala').innerHTML = "Sala";
		var sel = '<select id="sTribunal" onchange="cbiaTribunal()" name="sTribunal">';
		sel+= '<option value="SC2@@1@@sc">Suprema Corte de Justicia Sala 2 - Primera Circunscripci&oacute;n</option></select>';
		document.getElementById('sonTribunales').innerHTML = sel;
	}else{cbiaInstancia(); }
	
	
}


function salta(){document.getElementById('expediente').focus();}

function borra(){
	document.getElementById('fecha').value = "";
	document.getElementById('expediente').value = "";
	document.getElementById('sInstancia').value = "0";	
	document.getElementById('sonTribunales').innerHTML = "";		
	document.getElementById('celSala').innerHTML = "";
}

function valeIni(){	
	if(true==valeFal()){//fallos.js
		buscaF();  //fallos.js		
	}
}

function cancela(){
	document.f1.action="menu.php";
	document.f1.submit();		
}

</script>
