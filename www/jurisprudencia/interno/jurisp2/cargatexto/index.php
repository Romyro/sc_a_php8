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
	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="../funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="richtext.js"></script> 
    
</head>
<body id="body">
	<div id="titulo">JURISPRUDENCIA: CARGAR FALLOS COMPLETOS</div>
	<div id="sonDatos">
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
		  <tr>
			<td width="12%">Instancia:</td>
			<td width="88%">
				<select name="sTabla" id="sTabla">
				  <option value="0">Seleccionar...</option>
				  <option value="sc">Suprema Corte </option>
				  <option value="cc">C&aacute;maras</option>				
				</select>
			</td>
		  </tr>
		  <tr>
		  	<td>Año</td>
			<td><select name="sAno" id="sAno">
				  <option value="0">Seleccionar...</option>
				  <option value="2009">2009</option>
				  <option value="2008">2008</option>
				  <option value="2007">2007</option>
				  <option value="2006">2006</option>
				  <option value="2005">2005</option>
				  <option value="2004">2004</option>
				  <option value="2003">2003</option>
				  <option value="2002">2002</option>
				  <option value="2001">2001</option>
				  <option value="2000">2000</option>			 
				</select>
			</td>
		  </tr>
		  
		  <tr>
		  	<td>Mes</td>
			<td><select name="sMes" id="sMes">
				  <option value="0">Seleccionar...</option>
				  <option value="01">Enero</option>
				  <option value="02">Febrero</option>
				  <option value="03">Marzo</option>
				  <option value="04">Abril</option>
				  <option value="05">Mayo</option>
				  <option value="06">Junio</option>
				  <option value="07">Julio</option>
				  <option value="08">Agosto</option>
				  <option value="09">Septiembre</option>
				  <option value="10">Octubre</option>
				  <option value="11">Noviembre</option>
				  <option value="12">Diciembre</option>
				</select>
			</td>
		  </tr>
		  <tr>
			<td>N&uacute;mero:</td>
			<td><input name="expediente" type="text" id="expediente" /></td>
		  </tr>
		  <tr>
		  	<td>Fallo</td>
			<td><input name="fallo" type="text" id="fallo" /></td>
		  </tr>
		  <tr>
			<td colspan="2" align="center"><input name="bBuscar" type="button" id="bBuscar" value="Buscar" onclick="fvalida()" /></td>
		  </tr>
		</table>

	</div><!--sonDatos-->
	<hr />
	<div id="esCantidad"></div>
	<div id="sonLinks"></div>
	<div id="esFallo"></div>
	<div id="elTexto" style="display:none; ">
		<p id="opcion" class="capa">
			<input type="radio"  name="opResolucion" value="1" onclick="esOpcion('op')" id="opT" />
			<label>Texto Completo</label><br />
			<input type="radio" name="opResolucion" value="2" onclick="esOpcion('op')" id="opW" />
			<label>Fallo en Lista</label>
	</p>
		<!--opcion-->
		
		<div id="textWeb" class="capa" >			
		<table width="98%"  border="0" cellspacing="0" cellpadding="0">
			<tr>
				<td width="10%" class="celTit">Web:</td>
				<td width="90%">
					<input name="web" type="text" id="web" style="width:96%; padding-left:1%; padding-right:1%;"  />
				</td>
			</tr>
		</table>
		<br />
		
		<div align="center">
			<input name="bgrabaW" type="button" id="bgrabaW" value="Grabar Web" class="boton" onclick="grabaWFal()" />
			<input name="bCancel" type="button" class="boton" id="bCancel" value="Cancelar" onclick="cancela()" />
		</div><!--center-->
		
		</div><!--textWeb-->
			
		<div id="textCompleto" align="center" style="display:none; ">
		<form action="RTEDemo" method="get" name="f2" id="f2">		
			
			<p class="capa">			
				<input type="radio" name="opLee" value="3" id="opM" /><label>Causa con menores</label><br />
				<input type="radio" name="opLee" value="4" id="opP" /><label>Causa Penal</label><br />
				<input type="radio" name="opLee" value="5" id="opC" /><label>Causa de Visualización Total</label>			
			</p>
			
			<script language="JavaScript" type="text/javascript">
				//Usage: initRTE(imagesPath, includesPath, cssFile)
				initRTE("images/", "", "");
			</script>
				 
			<script language="JavaScript" type="text/javascript">
			<!--
			//Usage: writeRichText(fieldname, html, width, height, buttons, readOnly)
			//document.writeln('<br><br>');
				document.writeln('<br>');
				writeRichText('rte1', '',700, 250, true, false);
			//-->
			</script>
				
			<div align="center">
				<input class="boton" type="button" onclick="valeTexto()" name="submit" value="Grabar" class="boton" />					
				<input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" onclick="cancela()" />					
			</div>									
		  </form>	
		</div><!--textCompleto-->				
	</div><!--elTexto-->
	
</body>
</html>

<script language="javascript" type="text/javascript">

var estado = leerCookie(); //alert(estado);
var estado = 'true';

if(estado==false){
	document.getElementById('body').innerHTML = "";
	alert("sin clave noooo!!!");
}

function eslacarga(id){
	document.getElementById('fallo').value="";
	document.getElementById('fallo').value=id;
	document.getElementById('esCantidad').innerHMTL = "";
	document.getElementById('esCantidad').style.display = "none";
	document.getElementById('sonLinks').innerHMTL = "";
	document.getElementById('sonLinks').style.display = "none";
	document.getElementById('elTexto').style.display = "block";
	return;
}

function fvalida(){
	document.getElementById('esCantidad').innerHMTL = "";
	document.getElementById('esCantidad').style.display = "block";
	document.getElementById('sonLinks').innerHMTL = "";
	document.getElementById('sonLinks').style.display = "block";
	document.getElementById('elTexto').style.display = "none";
	document.getElementById('fallo').value = "";
	document.getElementById('web').value= "";
	updateRTEs();
	var iframeEl = document.getElementById('rte1');			 
	iframeEl.contentWindow.document.body.innerHTML="";
	
	var tabla = document.getElementById('sTabla').value;
	var ano = document.getElementById('sAno').value;
	var mes = document.getElementById('sMes').value;
	var expediente = document.getElementById('expediente').value;
	if(tabla=="0"){
		alert("Seleccionar Instancia");
		document.getElementById('sTabla').focus();
		return;
	}else{
		if(expediente=="" && ano=="0" && mes=="0"){
			alert("Ingresar Expediente o Año o Mes");
			document.getElementById('expediente').focus();
			return;
		}else{
			var parametros = "funcion=busca";
			parametros+= "&tabla=" + tabla;
			parametros+= "&ano=" + ano;
			parametros+= "&mes=" + mes;
			parametros+= "&expediente=" + expediente;
			ajax = crearInstancia();	
			if(ajax){
				ajax.abort();
				var url = "funciones.php";	
				ajax.onreadystatechange=eBusca; 
				ajax.open("POST",url,true);		
				ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
				ajax.send(parametros);		
			}else{alert("No se pudo crear la instancia");}
		}
	}
}


function eBusca(){
	if(ajax.readyState==4 && ajax.status==200){	
		var resp = ajax.responseText; //alert(resp); return;
		resp = resp.replace(/\n/g, "");
		resp = resp.replace(/\r/g, "");
		var re = resp.split("##");
		document.getElementById('esCantidad').innerHTML = re[0];
		document.getElementById('sonLinks').innerHTML = re[1];
	}
}

function esOpcion(op) {
	var elementos = document.getElementsByName("opResolucion");
 
	for(var i=0; i<elementos.length; i++) {
		if(elementos[i].checked==true){
			elemento = elementos[i].value;
			seleccionado = elementos[i].checked;
			//alert(" Elemento: " + elemento);//alert("\nSeleccionado: " + seleccionado);
			// alert(" Elemento: " + elementos[i].value + "\n Seleccionado: " + elementos[i].checked);	
			
			if(elemento=="1"){
				//document.getElementById('opcion').style.display = "none";
				document.getElementById('textCompleto').style.display = "block";
				document.getElementById('textWeb').style.display = "none";
			}else{//(elemento=="1")
				if(elemento=="2"){
					//document.getElementById('opcion').style.display = "none";
					document.getElementById('textCompleto').style.display = "none";
					document.getElementById('textWeb').style.display = "block";
					document.getElementById('web').focus();
				}//(elemento=="2")
			}//(elemento=="1")			
		}//(elementos[i].checked==true)	   
	}//for	
}


function grabaWFal(){
	var web = document.getElementById('web').value;
	if(web==""){
		var msg = "\nERROR: Ingresar dirección Web.\n";
		alert(msg);
		document.getElementById('web').focus();
		return;
	}else{
		var tabla = document.getElementById('sTabla').value;
		var fallo = document.getElementById('fallo').value;
		var parametros = "funcion=grabaTexto";
		parametros+= "&web=" + encodeURIComponent(web);
		parametros+= "&tabla=" + encodeURIComponent(tabla);
		parametros+= "&fallo=" + encodeURIComponent(fallo);
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones.php";	
			//alert(parametros);					
			ajax.onreadystatechange=eGrabaTexto;	
			ajax.open("POST",url,true);		
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);
			
		}else{alert("No se pudo crear la instancia");}	
	}
}

function eGrabaTexto(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			//if(accion=="cargar"){
			resp = ajax.responseText;	
			resp = resp.replace(/\n/g, "");	
			resp = resp.replace(/\r/g, "");	
			if(resp=="1" || resp==1){
				//document.getElementById('accionF').value=accionFIni;
				alert("\nGRABACIÓN EXITOSA.\n");			
				document.getElementById('web').value="";
				document.getElementById('elTexto').style.display = "none";
			}else{
				if(resp=="0"){alert("\nSIN CAMBIOS.\n"); document.getElementById('elTexto').style.display = "none";}
			}
		}
	}
}


function valeTexto(){
	var elementos = document.getElementsByName("opLee");
 	var seleccionado;
	var cant = 0;
	var tipo;
	for(var i=0; i<elementos.length; i++) {
		if(elementos[i].checked==true){
			elemento = elementos[i].value;
			seleccionado = elementos[i].checked;
			//alert(" Elemento: " + elemento);//alert("\nSeleccionado: " + seleccionado);
			//alert(" Elemento: " + elementos[i].value + "\n Seleccionado: " + elementos[i].checked);	
			if(seleccionado==true){
				cant=cant+1;
				tipo = elemento;
			}			
		}//(elementos[i].checked==true)	   
	}//for	
	
	if(cant==0){
		alert("\nERROR: Seleccionar tipo de causa.\n");
		return;
	}else{//(cant==0)	
		updateRTEs();
		var iframeEl = document.getElementById('rte1');			 
		var texto = iframeEl.contentWindow.document.body.innerHTML;		
		texto = texto.replace(/<br>/g, "");	
		if(texto==""){
			alert("\nERROR: Ingresar Texto De La Resolución.\n");
		}else{//(texto=="")
			//var accionT = document.getElementById('accionT').value;
			//var bd = document.getElementById('bd').value;
			var tabla = document.getElementById('sTabla').value;
			var fallo = document.getElementById('fallo').value;
			
			var parametros = "funcion=grabaTexto";
			parametros+= "&texto=" + encodeURIComponent(texto);
			parametros+= "&tabla=" + encodeURIComponent(tabla);
			parametros+= "&fallo=" + encodeURIComponent(fallo);
			parametros+= "&tipo=" + encodeURIComponent(tipo);
			ajax = crearInstancia();	
			if(ajax){
				var url = "funciones.php";	
				//alert(parametros);					
				ajax.onreadystatechange=eGrabaTexto;	
				ajax.open("POST",url,true);		
				ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
				ajax.send(parametros);
			}else{alert("No se pudo crear la instancia");}				
		}//(texto=="")
	}//(cant==0)
}


</script>
