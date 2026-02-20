<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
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
	<form action="" method="get" name="f1" id="f1">
	  <input name="accionF" type="hidden" id="accionF" value=""  />
      <input name="fallo" type="hidden" id="fallo" />	
	  <input name="sTribunal" type="hidden" id="sTribunal" readonly="" />
	  <div id="tabla">
      <table width=""  border="0" cellspacing="0" cellpadding="0">
	  	<tr>
			<td width="15%" class="celTit">Fecha:</td>
			<td width="85%">
				<input name="fecha" type="text" id="fecha" readonly="" class="texto" />					
			</td>
		  </tr>
			<tr>
				<td class="celTit">Expte. N&ordm; :</td>
				<td>
					<input name="expediente" type="text" id="expediente" readonly="" />
				</td>
			</tr>
			<tr>
				<td class="celTit" id="celSala"></td>
				<td id="sonTribunales">
					<input name="nomTri" type="text" id="nomTri" readonly="" />
				</td>
			</tr>
			<tr>
			  <td class="celTit" >Actor:</td>
			  <td>
			  	<input name="actor" type="text" id="actor" />
			  </td>
		    </tr>
			<tr>
			  <td class="celTit" >Demandado:</td>
			  <td><input name="demandado" type="text" id="demandado" /></td>
		  </tr>
			<tr>
			  <td class="celTit" >Objeto:</td>
			  <td><input name="objeto" type="text" id="objeto" /></td>
		  </tr>
			<tr>
				<td class="celTit" >Magistrados:</td>
				<td><input name="magistrados" type="text" id="magistrados" /></td>
			</tr>
			<tr>
				<td class="celTit">Tipo:</td>					
				<td id="esTipo">Cargando...</td>
	        </tr>
				<tr>
				    <td class="celTit">Libro:</td>
				    <td><input name="li" type="text" class="txt_mitad" id="li" onblur="normalizaLi()" onkeypress="return acceptNum(event)" maxlength="3" onpaste="return false" />
					<input name="libro" type="text" id="libro" class="txt_mitad" readonly="" value="L000" disabled="disabled"/></td>
			    </tr>
				<tr>
					<td class="celTit">Fojas:</td>
				    <td>
						<input name="fo" type="text" class="txt_mitad" id="fo" onblur="normalizaFs()" onkeypress="return acceptNum(event)" maxlength="3" onpaste="return false" />
						<input name="fojas" type="text" id="fojas" class="txt_mitad" readonly=""  value="000" disabled="disabled"/>
					</td>
		   </tr>
	  </table> 
	  <hr />
	  <input name="bAceptar" type="button" class="boton" id="bAceptar" value="Aceptar" onclick="valeIni()" />
      <input name="bCancel" type="button" class="boton" id="bCancel" value="Cancelar" onclick="cancela()" />
	  </div><!--tabla-->  
	</form><!--f1-->	      		
		
	</div><!--contenedor-->

	<!-- <div id="footer">- Inform&aacute;tica Documental -	</div>-->

</div><!--cuerpo-->
</body>
</html>

<script language="javascript" type="text/javascript">

var estado = leerCookie();//alert(estado);
if(estado==false){
//	document.f1.action="../index.php";
//	document.f1.submit();
}else{
	var accionF = '<?php echo $_GET["accionF"]; ?>';
	document.getElementById('accionF').value = accionF;
	var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
	document.getElementById('sTribunal').value = sTribunal;

	if(accionF=="cargarF"){
		var expediente = '<?php echo $_GET["expediente"]; ?>';
		document.getElementById('expediente').value = expediente;
		var fecha = '<?php echo $_GET["fecha"]; ?>';
		document.getElementById('fecha').value = fecha;
		//var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
		//document.getElementById('sTribunal').value = sTribunal;
		if(sTribunal!="0" && sTribunal!=""){
			esTipo();
			setTimeout('tribuName(sTribunal)',500);
			document.getElementById('actor').focus();
		}	
	}//(accionF=="cargarF")
}

function esTipo(){
	var sT = document.getElementById('sTribunal').value;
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
	document.getElementById('esTipo').innerHTML = sele;
}

function normalizaFs(){
	var fo = document.getElementById('fo').value;
	var fojas = completaCeros(fo,3);
	document.getElementById('fojas').value = fojas;
}

function normalizaLi(){
	var li = document.getElementById('li').value;
	var libro = completaCeros(li,3);
	var tipo = document.getElementById('tipo').value;
	if(tipo=="0"){
		alert("\nERROR: Seleccionar Tipo De Resolución.\n");
		document.getElementById('tipo').focus();
		return;
	}else{
		switch(tipo){
			case "S": var ti="S"; break;
			case "P": var ti="S"; break;
			case "CP": var ti="S"; break;
			case "A": var ti="A"; break;
		}		
		document.getElementById('libro').value = ti+libro;
	}	
}

function valeIni(){	
	if(true==valeFal()){ //fallos.js
		buscaF();  //fallos.js		
		if(true==masDatos()){
			actualizaF(); //fallos.js
		}
	}
}

function cancela(){
	document.f1.action="datosIni.php";
	document.f1.submit();		
}

</script>
