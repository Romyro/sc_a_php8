<?php
header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/carga_sc.php"); exit; 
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
	<title>JURISPRUDENCIA: DATOS NUEVO FALLO</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tribunal.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>    
</head>
<body>
<div id="cuerpo">
	<div id="titulo">CARGA NUEVO FALLO</div>
	<div id="contenedor">
	<form action="" method="get" id="f1">
	  <input type="hidden" id="accionF" value="" name="accionF" />
      <input type="hidden" id="fallo" name="fallo" />	
	  <input type="hidden" id="sTribunal" readonly="" name="sTribunal"/>
	  <div id="tabla">
      <table width="90%" border="0" cellspacing="0" cellpadding="0">
	  	<tr>
			<td width="15%" class="celTit">Fecha:</td>
			<td width="85%"><input type="text" readonly="readonly" id="fecha"  class="texto" name="fecha" /></td>
		</tr>
		<tr>
			<td class="celTit">Expte. N&ordm; :</td>
			<td><input type="text" id="expediente" readonly="" name="expediente" /></td>
		</tr>
		<tr>
			<td class="celTit" id="celSala"></td>
			<td id="sonTribunales"><input type="text" id="nomTri" readonly="" name="nomTri" /></td>
		</tr>
		<tr>
			<td class="celTit" >Actor:</td>
			<td><input type="text" id="actor" name="actor" /></td>
		</tr>
		<tr>
			<td class="celTit" >Demandado:</td>
			<td><input type="text" id="demandado"  name="demandado"/></td>
		</tr>
		<tr>
			<td class="celTit" >Objeto:</td>
			<td><input type="text" id="objeto" name="objeto" /></td>
		</tr>
		<tr>
			<td class="celTit" >Magistrados:</td>
			<td><input type="text" id="magistrados" name="magistrados" /></td>
		</tr>
		<tr>
			<td class="celTit">Tipo:</td>					
			<td id="esTipo">Cargando...</td>
	    </tr>
		<tr>
			<td class="celTit">Libro:</td>
			<td><input type="text" class="txt_mitad" id="li" onBlur="normalizaLi()" maxlength="3" onpaste="return false" name="li" />
				<input type="text" id="libro" class="txt_mitad" readonly="" value="L000" disabled="disabled" name="libro"/></td>
		</tr>
		<tr>
			<td class="celTit">Fojas:</td>
			<td><input type="text" class="txt_mitad" id="fo" name="fo" onBlur="normalizaFs()" maxlength="3" onpaste="return false" />
				<input name="fojas" type="text" id="fojas" class="txt_mitad" readonly="" value="000" disabled="disabled"/></td>
		</tr>
	  </table> 
	  <hr />
      <input type="button" class="boton" id="bAceptar" value="Aceptar" onClick="valeIni()" />      
      <input type="button" class="boton" id="bCancel" value="Cancelar" onClick="cancela()" />
	</div><!--tabla-->  
	</form><!--f1-->	      		
		
	</div><!--contenedor-->

	<!-- <div id="footer">- Inform&aacute;tica Documental -	</div>-->

</div><!--cuerpo-->

<script language="javascript" type="text/javascript">


window.onload = function(){
	if($('expediente')){$('expediente').onkeypress = soloNumeros; }
}

var estado = leerCookie();//alert(estado);
if(estado==false){
	$('f1').action="index.php";
	$('f1').submit();
}else{
	var accionF = '<?php echo $_GET["accionF"]; ?>';
	$('accionF').value = accionF;
	var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
	$('sTribunal').value = sTribunal;

	if(accionF=="cargarF"){
		var expediente = '<?php echo $_GET["expediente"]; ?>';
		$('expediente').value = expediente;
		var fecha = '<?php echo $_GET["fecha"]; ?>';
		$('fecha').value = fecha;
		//var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
		//$('sTribunal').value = sTribunal;
		if(sTribunal!="0" && sTribunal!=""){
			esTipo();
			$('actor').focus();
			tribuName(sTribunal);			
		}	
	}//(accionF=="cargarF")
}

function esTipo(){
	var sT = $('sTribunal').value;
	tribunal = sT.split("@@");
	var instancia = tribunal[0];
	var circunscripcion = tribunal[1];
	var ta = tribunal[2]; //alert(ta);
	var sele = '<select name="tipo" id="tipo" onchange="normalizaLi()">';
	switch(ta){
		case "sc": 			
			sele+= '<option value="0" selected="selected">Seleccionar</option>';
			sele+= '<option value="S">Sentencia</option>';
			sele+= '<option value="A">Auto</option>';
			sele+= '<option value="P">Plenario</option>';
			sele+= '<option value="CP">Corte en Pleno</option>';
		break;
		default:
			sele+= '<option value="0" selected="selected">Seleccionar</option>';
			sele+= '<option value="S">Sentencia</option>';
			sele+= '<option value="A">Auto</option>';	
		break;
	}
	sele+= '</select>'
	$('esTipo').innerHTML = sele;
}

function normalizaFs(){
	var fo = $('fo').value;
	var fojas = completaCeros(fo,3);
	$('fojas').value = fojas;
}

function normalizaLi(){
	var li = $('li').value;
	var libro = completaCeros(li,3);
	var tipo = $('tipo').value;
	if(tipo=="0"){
		alert("\nERROR: Seleccionar Tipo De Resolución.\n");
		$('tipo').focus();
		return;
	}else{
		switch(tipo){
			case "S": var ti="S"; break;
			case "P": var ti="S"; break;
			case "CP": var ti="S"; break;
			case "A": var ti="A"; break;
		}		
		$('libro').value = ti+libro;
	}	
}

function valeIni(){	
	$('bAceptar').disabled = true;
	$('bCancel').disabled = true;
	//return;	
	if(true==valeFal()){ //fallos.js
		buscaF();  //fallos.js		
		if(true==masDatos()){
			actualizaF(); //fallos.js
		}
	}
}

function cancela(){
	$('f1').action="datosIni.php";
	$('f1').submit();		
}

</script>
</body>
</html>
