<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>JURISPRUDENCIA: MEN&Uacute; DE CARGA</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="rte/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/formato.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript" type="text/javascript" src="richtext.js"></script>
    
</head>
<body>
<div id="cuerpo">
	<div id="header">instancia </div>
	<div id="contenedor">
		<div id="izquierda">
			IZQUIERDA
		</div><!--izquierda-->
		
		<div id="derecha">
			<div id="esFallo"></div>
			<hr />
			<form action="RTEDemo" method="get" name="f1" id="f1">
				<input name="fallo" type="text" id="fallo" />
				<input name="bd" type="text" id="bd" />		
				<input name="accionF" type="text" id="accionF" value="buscaF" />
				<input name="accionT" type="text" id="accionT" value="cargaT" />
				
				<script language="JavaScript" type="text/javascript">
				<!--
				function validar() {updateRTEs();
					var rte1 = document.RTEDemo.rte1.value;
					if(rte1 == ""){
						alert("ERROR: Ingresar Texto.\n");						
						return;
					}else{
						var bd = document.getElementById('bd').value;
						var fallo = document.getElementById('fallo').value;
						var parametros = "funcion=grabaTexto";
						parametros+= "&bd=" + bd;
						parametros+= "&fallo=" + fallo;
						parametros+= "&texto=" + rte1;
						ajax = crearInstancia();						
						if(ajax){
							ajax.onreadystatechange=eTextoGrabar;
							url = "funciones/texto.php";
							ajax.open('POST', url, true);
							ajax.send(parametros);		
						}else{alert("No se pudo crear la instancia");}		
					}
				}
				
				function eTextoGrabar() {
					if(ajax.readyState == 1){ajax.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}
				
					if (ajax.readyState == 4){
						resp = ajax.responseText;
						//alert("resp: "+ resp);									
						var re = resp.split("@");
						var valor = re[0];				
						var mensaje = re[1];
						alert(mensaje);	
						//salir();								
					}										
				}
								
			
				//Usage: initRTE(imagesPath, includesPath, cssFile)
				initRTE("images/", "", "");
				//-->
			  </script>
			 
				<script language="JavaScript" type="text/javascript">
					<!--
					//Usage: writeRichText(fieldname, html, width, height, buttons, readOnly)
					document.writeln('<br><br>');
					writeRichText('rte1', '',500, 180, true, false);
					//-->
				</script>
			<br />
			<p align="center"><input class="boton" type="button" onclick="valeTexto();" name="submit" value="Grabar" /></p>
			
									
			</form>			
		</div><!--derecha-->
	</div><!--contenedor-->

	<div id="footer">
		- Inform&aacute;tica Documental - </div>

</div><!--cuerpo-->

</body>
</html>

<script language="javascript" type="text/javascript">
var fallo = '<? echo $_GET[fallo]; ?>'
document.getElementById('fallo').value = fallo;
var bd = '<? echo $_GET[bd]; ?>'
document.getElementById('bd').value = bd;
base();
setTimeout('buscaFalTodo()',200);
//setTimeout('busTextoFallo()',400);
//menu();

var estado = leerCookie();//alert(estado);
if(estado==false){
	document.f1.action="loguin.php";
	document.f1.submit();
}


function cancela(){
	document.f1.action="falloExiste.php";
	document.f1.submit();
}


function valeTexto(){
	updateRTEs();
	var iframeEl = document.getElementById('rte1');
			 
	var texto = iframeEl.contentWindow.document.body.innerHTML;	
	if(texto==""){
		alert("\nERROR: Ingresar Texto De La Resolución.\n");
	}else{
		var accionT = document.getElementById('accionT').value;
		var bd = document.getElementById('bd').value;
		var fallo = document.getElementById('fallo').value;
		if(accionT = "cargaT"){
			var parametros = "funcion=grabaTexto";
			parametros+= "&texto=" + texto;
			parametros+= "&bd=" + bd;
			parametros+= "&fallo=" + fallo;
			ajax = crearInstancia();	
			if(ajax){
				var url = "funciones/fallos.php";	
				//alert(parametros);	
				ajax.onreadystatechange=eGrabaTexto;	
				ajax.open("POST",url,true);		
				ajax.send(parametros);
			}else{alert("No se pudo crear la instancia");}
		}//(accionT = "cargaT")				
	}
}

function eGrabaTexto(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		//if(accion=="cargar"){
		resp = ajax.responseText;	
		alert(resp);
	}
}


</script>
