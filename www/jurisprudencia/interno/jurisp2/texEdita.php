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
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/rte.css" rel="stylesheet" type="text/css" media="screen" />
	
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/formato.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript" type="text/javascript" src="richtext.js"></script>
	
	<script language="javascript" type="text/javascript">
		/*var fallo = '<? echo $_GET[fallo]; ?>'
		document.getElementById('fallo').value = fallo;
		var bd = '<? echo $_GET[bd]; ?>'
		document.getElementById('bd').value = bd;
		var seleccion = '<? echo $_GET[seleccion]; ?>'
		document.getElementById('seleccion').value = seleccion;*/
	</script>
  
  
   

</head>
<body>
<div id="cuerpo">
	<div id="header">instancia </div>
	<div id="contenedor">
		<div id="izquierda">
			IZQUIERDA
		</div><!--izquierda-->
		
		<div id="derecha">			
			<form method="post" name="RTEDemo" id="f1">
				<input name="fallo" type="hidden" id="fallo" />
				<input name="accionF" type="hidden" id="accionF" value="buscaF" />
				<input name="bd" type="hidden" id="bd" />		
				<input name="accionT" type="hidden" id="accionT" value="cargaT" />
				<input name="existeFallo" type="hidden" id="existeFallo" />	
				<input name="seleccion" type="hidden" id="seleccion" />				
			
				<div id="esFallo"></div>							
				<div id="esMensaje"></div>
				<div id="esWeb"></div><!--esWeb-->					
								
				<div id="esTipeado">
					<script language="javascript" type="text/javascript">
						var fallo = '<? echo $_GET[fallo]; ?>'
						document.getElementById('fallo').value = fallo;
						var bd = '<? echo $_GET[bd]; ?>'
						document.getElementById('bd').value = bd;
						var seleccion = '<? echo $_GET[existeFallo]; ?>'
						document.getElementById('seleccion').value = seleccion;
					
						var eF = document.getElementById('seleccion').value;
						if(eF==""){
							alert("ERROR GRAVE");
							
						}else{//(eF=="")
							if(eF=="s" || eF=="v" || eF=="m"){
								initRTE("images/", "", "");
								writeRichText('rte1', '', 510, 250, true, false);	
								document.writeln('<hr>');		
								document.writeln('<div align="center">');
								b1 = '<input name="modificar" type="button" class="boton" ';
								b1+= 'id="grabar" onclick="validaTexto()" value="Modificar" />';
								document.writeln(b1);
								b2 = '<input type="button" class="boton" name="borrar" ';
								b2+= 'value="Borrar" onclick="borraTexto()" />';
								document.writeln(b2);
								b3 = '<input type="button" class="boton" name="cancelar" ';
								b3+= 'value="Cancelar" onclick="cancela()" />';
								document.writeln(b3);
								document.writeln('</div>');					
							}else{//(eF=="s" || eF=="v" || eF=="m")
							}//(eF=="s" || eF=="v" || eF=="m")
						}//(eF=="")
					</script>
				</div>		
			</form><!--RTEDemo-->	
		</div><!--derecha-->
	</div><!--contenedor-->

	<div id="footer">
		- Inform&aacute;tica Documental - </div>

</div><!--cuerpo-->

</body>
</html>

<script language="javascript" type="text/javascript">
var estado = leerCookie();//alert(estado);
if(estado==false){
	document.f1.action="loguin.php";
	document.f1.submit();
}

menu();
setTimeout('base()',200);
setTimeout('datoFal()',400);
setTimeout('editaTex()',600);//en fallos.js

var mensaje = losMensajes(eF);
document.getElementById('esMensaje').innerHTML = "<hr>"+mensaje+"<hr>";

function cancela(){
	document.RTEDemo.action="texEstado.php";
	document.RTEDemo.submit();
}

function borraTexto(){
	var iframeEl = document.getElementById('rte1');
	iframeEl.contentWindow.document.body.innerHTML = "";			
}
</script>
