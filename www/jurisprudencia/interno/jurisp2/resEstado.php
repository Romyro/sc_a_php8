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
			<form action="" method="get" name="f3" id="f3">
				<input name="fallo" type="text" id="fallo" />
				<input name="bd" type="text" id="bd" />		
				<input name="accionF" type="text" id="accionF" value="buscaF" />
				<input name="accionT" type="text" id="accionT" value="cargaT" />
				<input name="existeFallo" type="text" id="existeFallo" />
			</form>
			
			<div id="esFallo"></div>
			<div id="opcion">				
 				<form action="" method="get" name="f1" id="f1">
					<table width="50%">
						<tr>							
							<td class="" width="10%"><input type="radio" name="opResolucion" value="1" class="op" onclick="esOpcion('op')" id="opT" /></td>
							<td class="op">Texto Completo</td>
						</tr>
						<tr>							
							<td class="" width="10%"><input type="radio" name="opResolucion" value="2" class="op" onclick="esOpcion('op')" id="opW" /></td>	
							<td class="op">Dirección Web</td>						
						</tr>
					</table>
					<br />
					<hr />
					<br />
				</form>
			</div><!--opcion-->
			
			<div id="textWeb" style="display:none ">
				<table width="98%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
					<td width="10%" class="celTit">Web:</td>
					<td width="75%">
						<input name="web" type="text" id="web" style="width:96%; padding-left:1%; padding-right:1%;"  />
					</td>
					<td>
						<input name="bgrabaW" type="button" id="bgrabaW" value="GrabarW" style="width:100%" class="" onclick="grabaWFal()" />
					</td>
				  </tr>
				  <tr>
					<td class="celTit">&nbsp;</td>
					<td>&nbsp;</td>
				  </tr>
				 </table>
			</div><!--textWeb-->
			
			<div id="textCompleto">
			<form action="RTEDemo" method="get" name="f2" id="f2">				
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
						//re = resp.replace(/\n/g, "");
						//alert("resp: "+ resp);									
						var re = re.split("@");
						var valor = re[0];				
						var mensaje = re[1];
						if(valor=="1"){alert("\nGRABACIÓN EXITOSA.\n")};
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
					//document.writeln('<br><br>');
					document.writeln('<hr><br>');
					writeRichText('rte1', '',500, 180, true, false);
					//-->
				</script>
			
				<div align="center">
					<input class="boton" type="button" onclick="valeTexto();" name="submit" value="Grabar" />
					<input name="bBorrar" type="button" class="boton" id="bBorrar" value="Borrar Texto" onclick="borraTexRes()"/>
					<input name="bEliminar" type="button" class="boton" id="bEliminar" value="Eliminar" onclick="eliminaRes()" />
					
					<input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" onclick="cancela()" />					
				</div>									
			</form>	
			</div><!--textCompleto-->		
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
menu();
setTimeout('base()',200);
setTimeout('buscaFalTodo()',400);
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
	texto = texto.replace(/<br>/g, "");	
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
		//alert(resp);
		if(resp=="1"){
			alert("\nGRABACIÓN EXITOSA.\n");			
			document.f3.action="falloExiste.php";
			document.f3.submit();
		}else{
			if(resp=="0"){alert("\nSIN CAMBIOS.\n");}
		}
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
				}//(elemento=="2")
			}//(elemento=="1")			
		}//(elementos[i].checked==true)	   
	}//for	
}

function borraTexRes(){
	var iframeEl = document.getElementById('rte1');			 
	var texto = "";
	iframeEl.contentWindow.document.body.innerHTML = texto;
	updateRTEs();			
}

function eliminaRes(){
	var mensaje = "Seguro qué desea eliminar la Resolución indicada?.\n";
	if(confirm(mensaje)){
		//alert("si");
		var parametros = "fallo=" + fallo;		
		parametros+= "&bd=" + bd;
		parametros+= "&funcion=eliminaRes";		
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/fallos.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eEliminaRes;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}else{alert("NOOO!!!");}
}

function eEliminaRes(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		//if(accion=="cargar"){
		resp = ajax.responseText;	
		//alert(resp);
		if(resp==1){
			alert("\nTEXTO DE LA RESOLUCION ELIMINADO.\n");
			cancela();
		}
		else{alert("ERROR al eliminar el texto de la Resolución.\n")}
	}
}

function cancela(){
	document.f3.action="falloExiste.php";
	document.f3.submit();
}
</script>
