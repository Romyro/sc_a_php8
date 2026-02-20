<?php
header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/carga_sc.php"); exit; 
/*header("Location: https://partners.lejister.com/index.php"); exit; 
echo "<H1>DISCULPE LAS MOLESTIAS<BR>La p&aacute;gina se encuentra fuera de servicio debido a la actualizaci&oacute;n de Servidores</H1>";
exit;*/
include("funciones/ip.php");
$ip = getRealIpAddr();
if($ip==""){header('Location: usuario.php'); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>JURISPRUDENCIA: DATOS INICIALES</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<!--<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>-->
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
	<div id="titulo">JURISPRUDENCIA: CARGAR DATOS INICIALES
		<span style="text-align:right; display:block; margin-right:10px; "><a style="color:#FFFFFF; font-size:14px; " href="http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar2/" target="_blank">Consultar</a></span></div>
	<div id="contenedor">
	<form action="" method="get" id="f1">
      <input type="hidden" id="accionF" value="buscarF" name="accionF"  />        
      <input type="hidden" id="fallo" name="fallo"/>		
	  <div id="tabla">	
		<table width=""  border="0" cellspacing="0" cellpadding="0">
			<tr>
				<td width="12%" class="celTit">Fecha:</td>
				<td width="85%">
					<input type="text" id="fecha" name="fecha" readonly  class="texto" onchange="salta()"/></td>
				<td width="3%">
					<img src="images/calendar.gif" id="lanzador" alt="Seleccionar Fecha"  class="calendario" /></td>
			</tr>
			<tr>
				<td class="celTit">Expte. N&ordm; :</td>
				<td><input type="text" id="expediente" name="expediente" /></td>
				<td></td>
			</tr>
			<tr>
				<td class="celTit">Instancia:</td>
				<td id="sonInstancias">
					<select onchange="cbiaInst()" id="sInstancia"><option value="0">Seleccionar...</option><option value="SC">SUPREMA CORTE DE JUSTICIA</option><option value="LAB">CAMARAS LABORALES</option><option value="CCR">CAMARAS EN LO CRIMINAL</option><option value="CAC">CAMARAS DE APELACIONES EN LO CRIMINAL</option></select></td>				
			</tr>
			<tr>
				<td class="celTit" id="celSala"></td>
				<td id="sonTribunales"></td>
				<td></td>
			</tr>
		</table>  
		<hr />
		<input type="button" class="boton" id="bAceptar" value="Aceptar" onclick="valeIni()" />
		<input type="button" class="boton" id="bBorrar" value="Borrar" onclick="borra()" />
        <input type="button" class="boton" id="bCancel" value="Cancelar" onclick="cancela()" />			
	</div><!--tabla--> 
  </form><!--f1-->	      				
  </div><!--contenedor-->
  <!--<div id="footer">- Inform&aacute;tica Documental -	</div>-->
</div><!--cuerpo-->
</body>
</html>

<script language="javascript" type="text/javascript">


window.onload = function(){
	$('expediente').onkeypress = soloNumeros;	
}

var vF; //valeFal
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});
//instancias();
var estado = leerCookie(); //alert(estado);

if(estado==false){
	$('f1').action="index.php";
	$('f1').submit();
}//else{instancias(); }//tribunal.js

function cbiaInst(){
	var inst = document.getElementById('sInstancia').value;
	if(inst=="SC"){
		document.getElementById('celSala').innerHTML = "Sala";
		var sel = '<select id="sTribunal" onchange="cbiaTribunal()" name="sTribunal">';
		sel+= '<option value="SC2@@1@@sc">Suprema Corte de Justicia Sala 2 - Primera Circunscripci&oacute;n</option>';
		sel+= '<option value="ORI@@1@@sc">Suprema Corte de Justicia Competencia Originaria - Primera Circunscripci&oacute;n</option></select>';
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
	var fecha = $('fecha').value;	
	if(fecha==""){alert("\nERROR: Ingresar Fecha.\n"); return; }

	var expediente = $('expediente').value;
	expediente = expediente.trim();	
	if(expediente==""){
		alert("\nERROR: Ingresar Número de Expte.\n");
		$('expediente').focus();
		return;			
	}

	var sInstancia = $('sInstancia').value;
	if(sInstancia=="0" || sInstancia==""){
		alert("\nERROR: Seleccionar Instancia.\n");
		$('sInstancia').focus();
		return;
	}				

	var sTribunal = $('sTribunal').value;
	if(sTribunal=="0" || sTribunal==""){
		alert("\nERROR: Seleccionar Tribunal.\n");
		$('sTribunal').focus();
		return false;
	}
	
	//if(true==valeFal()){//fallos.js
		buscaF();  //fallos.js		
	//}
	
}

function cancela(){
	$('f1').action="index.php";
	$('f1').submit();		
}
</script>
