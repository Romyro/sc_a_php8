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
	<!--<script language="javascript" type="text/javascript" src="richtext.js"></script>-->
	
  
  
   

</head>
<body>
<div id="cuerpo">
	<div id="header">instancia </div>
	<div id="contenedor">
		<div id="izquierda">
			IZQUIERDA
		</div><!--izquierda-->
		
		<div id="derecha">			
			<form action="" method="get" name="f1" id="f1">
				<input name="fallo" type="hidden" id="fallo" />
				<input name="accionF" type="hidden" id="accionF" value="buscaF" />
				<input name="bd" type="hidden" id="bd" />		
				<input name="accionT" type="hidden" id="accionT" value="cargaT" />
				<input name="existeFallo" type="hidden" id="existeFallo" />				
			
			
				<div id="esFallo"></div>
			
				<div id="esTipeado" align="center">
					<hr />
					<input name="cambiaTip" type="button" class="boton" id="cambiaTip" value="Modificar"  onclick="editaTip()"/>
					<input name="borraTip" type="button" class="boton" id="borraTip" value="Eliminar" onclick="borraTex()" />
					<input name="cancelaTip" type="button" class="boton" id="cancelaTip" value="Cancelar" onclick="cancela()" />
					<hr />
				</div><!--esTipeado-->
			
			<div id="esMensaje"></div>
		    
			<div id="esSeleccion">				
			   		<table width="50%" style="margin:2px; ">
						<tr>
							<td width="10%"><input type="radio" name="seleccion" value="s" /></td>
							<td width="90%">Texto Completo:</td>
						</tr>
						<tr>
							<td><input type="radio" name="seleccion" value="w" /></td>
							<td>Fallo en Lista:</td>
						</tr>
						<tr>
							<td><input type="radio" name="seleccion" value="v" /></td>
							<td>Penales:</td>
						</tr>
						<tr>
							<td><input type="radio" name="seleccion" value="m" /></td>
							<td>Menores:</td>
						</tr>					
					</table>			
				
				  <hr />
				  <div align="center">
				  	<input name="aceptaSel" type="button" class="boton" id="aceptaSel" value="Aceptar" onclick="validaSel()"/>
					<input name="cancelaSel" type="button" class="boton" id="cancelaSel" value="Cancelar" onclick="cancela()" />
				  </div>
	        	</form><!--f1-->
			</div><!--esSeleccion-->
			
			<div id="esWeb">
				<table width="98%"  border="0" cellspacing="0" cellpadding="0">
				  <tr>
					<td width="20%" class="celTit">Dirección Web:</td>
					<td width="80%">
						<input name="tWeb" type="text" id="tWeb" class="texto" readonly="" />
					</td>
				  </tr>
				  <tr>
				  	<td colspan="2">&nbsp;&nbsp;</td>
				  </tr>
				  <tr>
					<td colspan="2" align="center">						
                     				
                    	<input name="borraWeb" type="button" class="boton" id="borraWeb" value="Borrar" onclick="eliminaWeb()" /> 
						<input name="cancelaWeb" type="button" class="boton" id="cancelaWeb" value="Cancelar" onclick="cancela()" />	
					</td>
				  </tr>
				 </table>				 
			</div><!--esWeb-->			
			
			<div id="esResolucion"></div>		
			
		</div><!--derecha-->
	</div><!--contenedor-->

	<div id="footer">- Inform&aacute;tica Documental - </div>

</div><!--cuerpo-->

</body>
</html>

<script language="javascript" type="text/javascript">
var estado = leerCookie();//alert(estado);
if(estado==false){
	document.f1.action="loguin.php";
	document.f1.submit();
}

var fallo = '<? echo $_GET[fallo]; ?>'
if(fallo==""){fallo='<? echo $_POST[fallo]; ?>';}
document.getElementById('fallo').value = fallo;
var bd = '<? echo $_GET[bd]; ?>'
if(bd==""){bd= '<? echo $_POST[bd]; ?>';}
document.getElementById('bd').value = bd;
menu();
setTimeout('base()',200);
//setTimeout('buscaFalTodo()',400);
setTimeout('resolucion()',400); //esta en el archivo fallos.js
//setTimeout('busTextoFallo()',400);


function validaSel(){
	var elementos = document.getElementsByName("seleccion"); 
	var contador = 0;
	for(var i=0; i<elementos.length; i++) {
		if(elementos[i].checked==true){
			elemento = elementos[i].value;
			seleccionado = elementos[i].checked;
			//alert(" Elemento: " + elementos[i].value + "\n Seleccionado: " + elementos[i].checked);	
			contador = contador + 1;
		}//(elementos[i].checked==true)	   
	}//for	
	//alert(contador);
	if(contador==0){
		alert("\nERROR: Selecionar Tipo de Fallo.\n");
		return;
	}else{//(contador==0)
		if(contador==1){
			document.f1.action="texCarga.php";
			document.f1.submit();
		}else{//(contador==1)
			alert("\nERROR DEL NAVEGADOR: Más de una selección.\nSe recomienda reiniciar.");
			return;
		}//(contador==1)
	}//(contador==0)
}

function editaTip(){
	document.f1.action="texEdita.php";
	document.f1.submit();
}

function cancela(){
	document.f1.action="falloExiste.php";
	document.f1.submit();
}

function eliminaWeb(){
	var mensaje = "Seguro que desea eliminar el \nenlace a las listas diarias?.\n";
	if(confirm(mensaje)){
		var fallo = document.getElementById('fallo').value;//alert("fallo "+fallo);	
		var bd = document.getElementById('bd').value;
		var seleccion = "";
		var texto = "";
		var web = "";
		if(fallo!="" && bd!="" ){		
			grabaTexto(fallo,bd,seleccion,texto,web);			
		}else{alert("ERROR");}
	}else{
		alert("NOOO!!!");
	}
}
</script>
