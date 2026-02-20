<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	<title>ACORDADAS | CONSULTAR</title>
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />

<style>
*{margin:0; padding:0; font-family: Arial, sans-serif;}
body{background-color:#FFFFFF;}
#esConsulta table.tabla{border-bottom-width:0; }	
</style>
</head>
<body>
<div id="contenedor">
	<div id="esTitulo">CONSULTAR ACORDADAS</div>
	<div id="esConsulta">
		<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tabla">
			<tr><td class="eti" width="22%">&nbsp;</td>
				<td width="71%">&nbsp;</td>					
				<td width="7%">&nbsp;</td>
			</tr>
			<tr><td width="22%" class="eti">Acordada Número:</td>
				<td width="71%"><input id="numero"  type="text" class="txtmenor" />
					<select class="txtbis" id="orden">
						<option value="" selected="selected">&nbsp;</option>
						<option value="bis">bis</option>
						<option value="ter">ter</option>
						<option value="cuar">cuar</option>
					</select>
				</td>
				<td width="7%"><input type='button' class='botonimagen' onclick='borrar("numero")'/></td>
			</tr>
			<tr><td class="eti" >Tema:</td>
				<td><input type="text" id="voces" /></td>					
				<td><input type="button" class="botonimagen" onclick='borrar("voces")'/></td>
			</tr>
			<!--
			<tr><td class="eti" >A&ntilde;o Promulgaci&oacute;n:</td>
				<td><input type="text" id="aa1" ></td>
				<td><input type="button" class="botonimagen" onclick="boNu3()" /></td>
			</tr>
			-->
			<tr><td class="eti" >A&ntilde;o:</td>
				<td><input type="text" id="aaaa" ></td>
				<td><input type="button" class="botonimagen" onclick='borrar("aaaa")'/></td>
			</tr>			
			<tr><td colspan="3">&nbsp;</td></tr>
			<tr><td colspan="3" align="center">
				<input id="bBuscar" type='button' class='boton' value='Buscar' onclick='validaConsulta("0","")' />
				<input id="bLimpiar" type="button" class="boton" value="Limpiar" /></td></tr>				
		</table>
	</div><!--esConsulta-->
	<!--<div id="r"></div>-->

	<iframe name="ifrm" id="ifrm" scrolling="no" width="100%" height="1000px" src="funciones/acordadas2.php" frameborder="1" >Sorry, your browser doesn't support iframes.</iframe>
	
	
	
</div><!--contenedor-->

<script language="javascript" type="text/javascript">
document.getElementById('numero').focus();
var num = ""; 
var orde = "";

window.onload=function(){
	document.getElementById("bLimpiar").onclick = limpiar;
	document.getElementById("numero").onkeypress= soloNumeros;
	document.getElementById("voces").onkeypress= saltar;
	document.getElementById("aaaa").onkeypress= soloNumeros;
}

function saltar(elEvento){
	var evento = elEvento || window.event;
	var src = evento.target || evento.srcElement;
	var origen = src.id;	
    var tecla = evento.charCode || evento.keyCode;	
	if(tecla===13|| tecla===40){		
		if(origen=="voces"){document.getElementById("aaaa").focus(); }
	}else{
		if(tecla===38){
			if(origen=="voces"){document.getElementById("numero").focus(); }
		}
	}
}

function soloNumeros(elEvento){
	var evento = elEvento || window.event;
	var src = evento.target || evento.srcElement;
	var origen = src.id;	
    var tecla = evento.charCode || evento.keyCode;	//alert(tecla);
	if(tecla===13 || tecla===40){
		if(origen=="numero"){document.getElementById("voces").focus(); }
		if(origen=="aaaa"){
			document.getElementById("bBuscar").focus();
			validaConsulta("0",""); }		
	}else{//if(tecla===13)
		if(tecla===8 || tecla===37 || tecla===39 || tecla===32){return true; }
		else{
			if(tecla===38){
				if(origen=="numero"){return true; }
				if(origen=="aaaa"){document.getElementById("voces").focus(); }
			}else{
				patron = /\d/; // Solo acepta números
				te = String.fromCharCode(tecla);
				var a = patron.test(te);
				if(a==false){alert("\nError: Ingresar Solo Números.\n"); }
				return patron.test(te); 			
			}
		}		
	}//if(tecla===13)    
}


function limpiar(elEvento) {
  var evento = elEvento || window.event;
  document.getElementById("numero").value = "";
  document.getElementById("voces").value = "";
  document.getElementById("aaaa").value = "";
  document.getElementById("orden").value = "";
  changeIframeSrc('ifrm','funciones/acordadas2.php');
  document.getElementById("numero").focus();
  return;
  
}

function validaConsulta(num,ord){
	var numero = num;
	//alert("num= " + num);
	if(num>0){		
		if(ord!=""){var orden = ord; }	
	}else{
		var url = "";
		var numero = document.getElementById('numero').value;
		document.getElementById('numero').value = numero.trim();
		var orden = document.getElementById('orden').value;
		var voces = document.getElementById('voces').value; 
		voces = voces.trim();
		document.getElementById('voces').value = voces;
		if(voces!=""){
			var vocess = voces.split(" ");
			document.getElementById('voces').value = vocess.join(" ");
		}
		var aaaa = document.getElementById('aaaa').value;
	
		if((numero=="" || numero==0) && voces=="" && aaaa=="" ){
			alert("\nERROR: Ingresar Algún Dato.\n");
			document.getElementById('numero').focus();
			url = "";
		}else{
			url = "funciones/acordadas2.php"		
			url+= "?numero=" + numero.trim();
			url+= "&orden=" + orden;
			url+= "&voces=" + voces;
			url+= "&aaaa=" + aaaa;
			url+= "&fun=buscar";		
		}			
		//alert(url); //return;
		changeIframeSrc('ifrm',url);
	}
}
function changeIframeSrc(id, url) {
	//CAMBIAR CONTENIDO DE IFRAME
    var el = document.getElementById(id);
    if (el && el.src) {
        el.src = url;
        return false;
    }
    return true;
}

function borrar(campo){
	//alert(campo);
	document.getElementById(campo).value = "";
	if(campo=="numero"){document.getElementById("orden").value = ""; }
	document.getElementById(campo).focus();
	return;
}

String.prototype.trim = function(){
	var s = this.replace(/^\s+|\s+$/g,"");
	s = s.replace(/\s{2,}/g," ");	
	return s;
}

/*
if('<?php echo $_GET["numero"] ?>'){
	num = '<?php echo $_GET["numero"] ?>'; 
	if('<?php echo $_GET["orden"] ?>'){orde = '<?php echo $_GET["orden"] ?>'; }
	if(num>0){
		validaConsulta(num,orde)
	}
} 
*/

</script>

</body>
</html>



