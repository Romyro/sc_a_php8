<?php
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
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>FALLO: MODIFICAR</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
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
<div id="titulo">FALLO: MODIFICAR</div>
<div id="contenedor">	
<form action="" method="get" name="f1" id="f1">
	<input name="accionF" type="hidden" id="accionF" value="editarF"  />
    <input name="fallo" type="hidden" id="fallo" />		
	
	<div id="tabla">
	<table width=""  border="0" cellspacing="0" cellpadding="0">
		<tr>
			<td width="12%" class="celTit">Fecha:</td>
			<td width="85%">
				<input name="fecha" type="text" id="fecha" class="texto" readonly="readonly"/>								
			</td>
			<td width="3%">
				<img src="images/calendar.gif" id="lanzador" alt="Fecha"  class="calendario" />
			</td>
		</tr>
		<tr>
			<td class="celTit">Tribunal:</td>
			<td>
				<input name="nomTri" type="text" id="nomTri" readonly="" />				
			</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			 <td class="celTit">Instancia : </td>
			 <td id="sonInstancias"><input name="sInstancia" type="hidden" id="sInstancia"  readonly="true" /><input name="nomtipo" type="text" id="nomtipo" readonly="true" /></td>
			 <td>&nbsp;</td>
	    </tr>
		<tr>
			<td class="celTit" id="celSala"></td>
			<td id="sonTribunales">
				<input name="sTribunal" type="text" id="sTribunal" readonly="" />						
			</td>
			<td>&nbsp;</td>
		</tr>		
		<tr>
			<td class="celTit">Expte. N&ordm; :</td>
			<td>
				<input name="expediente" type="text" id="expediente" onpaste="return false" />
			</td>
			<td>&nbsp;</td>
		</tr>		
		<tr>
			<td class="celTit" >Actor:</td>
			<td><input name="actor" type="text" id="actor" /></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td class="celTit" >Demandado:</td>
			<td><input name="demandado" type="text" id="demandado" /></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td class="celTit" >Objeto:</td>
			<td><input name="objeto" type="text" id="objeto" /></td>
			<td>&nbsp;</td>
		 </tr>
		 <tr>
			<td class="celTit" >Magistrados:</td>
			<td><input name="magistrados" type="text" id="magistrados" /></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td class="celTit">Tipo:</td>					
			<td id="esTipo">Cargando...</td>
			<td>&nbsp;</td>
	    </tr>
		<tr>
		    <td class="celTit">Libro:</td>
			<td><input name="li" type="text" class="txt_mitad" id="li" onBlur="normalizaLi()" maxlength="3"/>
				<input name="libro" type="text" id="libro" class="txt_mitad" readonly="" value="L000" disabled="disabled"/>
			</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td class="celTit">Fojas:</td>
			<td><input name="fo" type="text" class="txt_mitad" id="fo" onBlur="normalizaFs()" maxlength="3" onpaste="return false" />
				<input name="fojas" type="text" id="fojas" class="txt_mitad" readonly=""  value="000" disabled="disabled"/>
			</td>
			<td>&nbsp;</td>
		</tr>		
	</table>
	<hr />
	<input name="bAceptar" type="button" class="boton" id="bAceptar" value="Aceptar" onClick="valeIni()" />			
    <input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" onClick="cancel()" />	
    </div>
	<!--tabla-->
</form><!--f1-->	      		
</div><!--contenedor-->
<!--<div id="footer">- Inform&aacute;tica Documental -	</div>-->

</div><!--cuerpo-->

<script language="javascript" type="text/javascript">
var expIni;
var fecIni;
var taIni;
var modificacion;


window.onload = function(){	
	$('expediente').onkeypress = soloNumeros;
}	

Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

var estado = leerCookie(); //alert(estado);

if(estado==false){
	$('f1').action="index.php";
	$('f1').submit();
}else{	
	var sT = '<?php echo $_GET["sTribunal"]; ?>';
	document.getElementById('sTribunal').value = sT;
	var fallo = '<?php echo $_GET["fallo"]; ?>';
	document.getElementById('fallo').value = fallo;
	esTipo();
	buscaF();
	if(sT!='SC2@@1@@sc'){
		setTimeout('eligeInst(sT)',1000);//tribunal.js
		setTimeout('tribuName(sT)',500);
	}else{		
		document.getElementById('nomTri').value = "Suprema Corte de Justicia Sala 2";	
		document.getElementById('sInstancia').value = "SC";	
		document.getElementById('nomtipo').value = "SUPREMA CORTE DE JUSTICIA";
		document.getElementById('sonTribunales').innerHTML = '<select onchange="cbiaTribunal()" id="sTribunal" name="sTribunal"><option value="SC2@@1@@sc">Suprema Corte de Justicia Sala 2 - Primera Circunscripción</option></select>';		
	}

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

function vF(){
	if(modificacion==true){
		if(true==masDatos()){
			var sTribunal = document.getElementById('sTribunal').value;
			sTri = sTribunal.split("@@");
			var ta = sTri[2];
			if(ta==taIni){
				setTimeout('actualizaF()',500);
			}else{
				var msg = "\nSe ha cambiado de base de datos.\n";
				msg+= "Deberá borrar el presente fallo\n";
				msg+= "y cargarlo correctamente.\n";			
				alert(msg);			
			}
		}		
	}
}

function valeIni(){	
	if($('bAceptar')){$('bAceptar').disabled=true; }
	var vI;
	if(true==valeFal()){actualizaF(); }
}

function comparaFal(){
/*	var sTribunal = document.getElementById('sTribunal').value;
	var expediente = document.getElementById('expediente').value;
	var fecha = document.getElementById('fecha').value;
	if(sT==sTribunal){
		if(expIni==expediente){
			if(fecIni==fecha){
				return true; //iguales
			}else{return false;}
		}else{return false;}
	}else{return false;}
	*/
}

function cancela(){
	instancias(); //tribunal.js
	setTimeout('esTipo()',500);
	setTimeout('tribuName(sT)',1500)
	setTimeout('eligeInst(sT)',2500);//tribunal.js
	setTimeout('buscaF()',3500); //fallos.js
	setTimeout('cancel()',4500);
	
}

function cancel(){
	$('f1').action="estaFal.php";
	$('f1').submit();
}
</script>
</body>
</html>
