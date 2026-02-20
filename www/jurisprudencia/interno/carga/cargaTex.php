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
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tribunal.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript" type="text/javascript" src="richtext.js"></script>    
</head>
<body>
<div id="cuerpo">
	<div id="titulo">CARGA NUEVO FALLO</div>
	<div id="contenedor">
    <form action="" method="get" name="f1" id="f1">
        <input name="accionF" type="hidden" id="accionF"  />
        <input name="accionS" type="hidden" id="accionS" />
        <input name="fallo" type="hidden" id="fallo" />		
        <input name="sTribunal" type="hidden" id="sTribunal" readonly="" />		
    </form><!--f1-->	 
	<div id="esFallo" class="capa"></div>
	
	<p id="opcion" class="capa">
		<input type="radio"  name="opResolucion" value="1" onclick="esOpcion('op')" id="opT" /><label>Texto Completo</label><br />
		<input type="radio" name="opResolucion" value="2" onclick="esOpcion('op')" id="opW" /><label>Fallo en Lista</label>
	</p><!--opcion-->
	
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
	</div><!--contenedor-->
	<!--<div id="footer">- Inform&aacute;tica Documental -	</div>-->
</div><!--cuerpo-->
</body>
</html>

<script language="javascript" type="text/javascript">

var estado = leerCookie();//alert(estado);
var accionFIni;

if(estado==false){
//	document.f1.action="../index.php";
//	document.f1.submit();
}else{
	accionFIni = '<?php echo $_GET["accionF"]; ?>';
	document.getElementById('accionF').value = "acotarF";	
	var accionS = '<?php echo $_GET["accionS"]; ?>';
	document.getElementById('accionS').value = accionS;
	var fallo = '<?php echo $_GET["fallo"]; ?>';
	document.getElementById('fallo').value = fallo;	
	var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
	document.getElementById('sTribunal').value = sTribunal;	
	buscaF(); //fallos.js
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
		//alert(msg);
		document.getElementById('web').focus();
		return;
	}else{
		var sTribunal = document.getElementById('sTribunal').value;
		var fallo = document.getElementById('fallo').value;
		var parametros = "funcion=grabaTexto";
		parametros+= "&web=" + encodeURIComponent(web);
		parametros+= "&sTribunal=" + encodeURIComponent(sTribunal);
		parametros+= "&fallo=" + encodeURIComponent(fallo);
		//alert(parametros);
		ajax = crearInstancia();	
		if(ajax){
			ajax.abort();
			var url = "funciones/fallos.php";	
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
				if(ajax.readyState==4 && ajax.status==200){
					var resp = ajax.responseText; //alert(resp);
					resp = resp.replace(/\n/g, "");	
					resp = resp.replace(/\r/g, "");	
					if(resp=="1"){
						document.getElementById('accionF').value=accionFIni;
						alert("\nGRABACIÓN EXITOSA.\n");			
						document.f1.action="estaFal.php";
						document.f1.submit();
					}else{
						if(resp=="0"){alert("\nSIN CAMBIOS.\n");}
					}
				}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}//else{alert("No se pudo crear la instancia");}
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
			var sTribunal = document.getElementById('sTribunal').value;
			var fallo = document.getElementById('fallo').value;
			
			var parametros = "funcion=grabaTexto";
			parametros+= "&texto=" + encodeURIComponent(texto);
			parametros+= "&sTribunal=" + encodeURIComponent(sTribunal);
			parametros+= "&fallo=" + encodeURIComponent(fallo);
			parametros+= "&tipo=" + encodeURIComponent(tipo);
			ajax = crearInstancia();	
			if(ajax){
				var url = "funciones/fallos.php";	
				//alert(parametros);					
				ajax.onreadystatechange=eGrabaTexto;	
				ajax.open("POST",url,true);		
				ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
				ajax.send(parametros);
			}else{alert("No se pudo crear la instancia");}				
		}//(texto=="")
	}//(cant==0)
}

/*function eGrabaTexto(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			//if(accion=="cargar"){
			resp = ajax.responseText;	
			resp = resp.replace(/\n/g, "");	
			resp = resp.replace(/\r/g, "");	
			if(resp=="1"){
				document.getElementById('accionF').value=accionFIni;
				alert("\nGRABACIÓN EXITOSA.\n");			
				document.f1.action="estaFal.php";
				document.f1.submit();
			}else{
				if(resp=="0"){alert("\nSIN CAMBIOS.\n");}
			}
		}
	}
}*/


function cancela(){
	document.f1.action="estaFal.php";
	document.f1.submit();		
}

</script>
