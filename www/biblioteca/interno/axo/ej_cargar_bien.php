<?php //session_start(); ?>
<?php //if(!$_SESSION['usuario']){header("Location: index.php");} ?>
<?php 
foreach($_POST as $clave => $valor){$_POST[$clave] = trim($valor); }
if($tipo){
	$tipo=strtolower($tipo);
	if($tipo=="libro"){$libro_elegido="selected";}
	if($tipo=="ley"){$ley_elegido="selected";}
	if($tipo=="revista"){$revista_elegido="selected";}
	if($tipo=="otro"){$otro_elegido="selected";}
}
//$autor = 
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>EJEMPLARES - CARGAR</title>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	
	<script language="javascript1.2" type="text/javascript" src="funciones/js_validar.js"></script>
</head>
<script language="javascript" type="text/javascript" src="funciones/js_validar.js"></script>
<body onLoad="">
<script language="javascript" type="text/javascript">numInventario();</script>

<div id="contenedor">
	<div id="sonDatos">
	<form name="form" id="form" method="post">
		<p class="titulo">CARGAR EJEMPLAR</p><br><br>
		<label>Inventario:</label><input name="inventario" type="text" id="inventario" class="texto" readonly="">*<br>
		<label>Tipo:</label><select name="tipo" id="tipo" onChange="cambiaTipo()">
		  <option value="libro" <?php echo $libro_elegido; ?> >Libro</option>
		  <option value="ley" <?php echo $ley_elegido; ?> >Ley</option>
		  <option value="revista" <?php echo $revista_elegido; ?> >Revista</option>
		  <option value="otro" <?php echo $otro_elegido; ?> >Otro</option>
		</select>*<br>
		<label>Título:</label><input type="text" name="titulo" id="titulo" class="texto" onKeyPress="return submitenter(this,event)">*<br>
		<label>Autor/es:</label><textarea id="autor" name="autor" cols="" rows="2" onFocus="ingresarAutores()"></textarea>*<br>
		<label>Tomo:</label><input type="text" name="tomo" id="tomo" class="texto"  onKeyPress="return submitenter(this,event)"><br>
		<label>Editorial:</label><input type="text" name="editorial" id="editorial" class="texto" onFocus="ingresarEditorial()"  onKeyPress="return submitenter(this,event)">*<br>
		<label>Año:</label><input type="text" name="ano" id="ano" class="texto" onKeyPress="return submitenter(this,event)">*<br>
		<label>Cant. Páginas:</label><input type="text" name="paginas" id="paginas" class="texto"  onKeyPress="return submitenter(this,event)">*<br>
		<label>Ubicación:</label><input type="text" name="ubicacion" id="ubicacion" class="texto"  onKeyPress="return submitenter(this,event)">*<br>
		<label>Cant. Unidades:</label><input name="unidades" type="text" class="texto" id="unidades" value="<?php if(!$unidades){echo"1";}else{echo $unidades;} ?>" onKeyPress="return submitenter(this,event)">*<br>
		<label>I.S.B.N.:</label><input type="text" name="isbn" id="isbn" class="texto" onKeyPress="return submitenter(this,event)"><br>
		<label>Dirección:</label><input type="text" name="direccion" id="direccion" class="texto" onKeyPress="return submitenter(this,event)"><br>
		<label>Coordinación:</label><input type="text" name="coordinacion" id="coordinacion" class="texto" onKeyPress="return submitenter(this,event)"><br>
		<label>Observaciones:</label>
		<textarea name="ej_observaciones" id="ej_observaciones" cols="" rows="2" onKeyPress="return submitenter(this,event)"></textarea>
		<br>
		<label></label><p>* <span class="gris">Campos obligatorios</span></p>
		<br>
		
	  <div align="center">
			<input name="grabar" type="button" class="boton" id="grabar" value="Grabar" onClick="form.action='ej_cargar_resultado.php'; validarCargar()">
			<input name="borrar" type="button" class="boton" id="borrar" value="Borrar Todo" onClick="borrarTodo()">
	 </div>	<!--sonDatos-->
	
			
	<div id="sonAutores" ><!--style="visibility:hidden; display:none; "-->
		<p class="titulo">AUTOR/ES</p><br><br>
		<table width="99%"  border="0" cellspacing="0" cellpadding="0">
		  <tr>
			<td><label>Apellido:</label></td>
			<td><input name="apellido" type="text" onFocus="buscarAutor();" class="texto" value="<?php echo $apellido; ?>" id="apellido" onKeyUp="buscarAutor()">
			</td>
		  </tr>
		  
		  <tr >
			<td>&nbsp;</td>
			<td style="height:100px; " id="busqued"></td>
		  </tr>
		  <tr>
		  	<td>&nbsp;</td>
			<td>&nbsp;</td>
		  </tr>
		  <tr style="height:auto; ">
			<td>&nbsp;</td>
			<td>
				<textarea id="seleccionados" name="seleccionados" cols="" rows="2" readonly><?php echo $seleccionados; ?></textarea>
			</td>
		  </tr>
		  <tr>			
			<td colspan="2" align="center">
				<input name="aceptar" type="button" class="boton" value="Aceptar" onClick="Aceptar(this.form)">
				<input name="agregar" type="button" value="Agregar Autor" class="boton" onClick="form.action = 'autor_agregar.php'; form.submit()">
				<input name="borrar" type="button" class="boton" value="Borrar" onClick="form.autor.value='';form.apellido.value='';form.seleccionados.value=''; ">
				<input name="cancelar" type="button" class="boton" value="Cancelar" onClick="cancelaAutor() ">
			</td>
		  </tr>
		</table>
	   <div id="agregar"></div>	
	</div><!--sonAutores-->
	
	<div id="sonEditoriales">
		<p class="titulo">EDITORIALES</p><br><br>
		
		<table width="99%"  border="0" cellspacing="0" cellpadding="0">
		  <tr>
			<td><label>Editorial:</label></td>
			<td><input name="editoriales" type="text" onFocus="buscarEditorial();" class="texto" value="<?php echo $apellido; ?>" id="editoriales" onKeyUp="buscarEditorial()">
			</td>
		  </tr>		  
		  <tr >
			<td>&nbsp;</td>
			<td style="height:100px; " id="Ebusqued"></td>
		  </tr>
		  <tr>
		  	<td>&nbsp;</td>
			<td>&nbsp;</td>
		  </tr>
		  <tr style="height:auto; ">
			<td>&nbsp;</td>
			<td>
				<textarea id="seleccionadas" name="seleccionadas" cols="" rows="2" readonly><?php echo $seleccionados; ?></textarea>
			</td>
		  </tr>
		  <tr>			
			<td colspan="2" align="center">
				<input name="aceptar" type="button" class="boton" value="Aceptar" onClick="aceptaE()">
				<input name="agregar" type="button" value="Agregar Editorial" class="boton" onClick="form.action = 'editorial_agregar.php'; form.submit()">
				<input name="borrar" type="button" class="boton" value="Borrar" onClick="">
				<input name="cancelar" type="button" class="boton" value="Cancelar" onClick="cancelaEditorial() ">
			</td>
		  </tr>
		  <tr>
		  	<td>&nbsp;</td>
			<td id="agregarE"></td>
		  </tr>
		</table>
	</div><!--sonEditoriales-->
	</form>
</div><!--contenedor-->


</body>
</html>

<script type="text/javascript" language="javascript">
form.titulo.focus();
var autor = form.autor.value;
if(autor!=""){
	form.tomo.focus();
	var editorial=form.editorial.value;
	if(editorial!=""){form.ano.focus();}
}

function Enter(form,e){
	var keycode;
	if(window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if(keycode == 13){valGrabAutor();}
}
	
function ingresarAutores(){
	document.getElementById('sonAutores').style.visibility = "visible";
	document.getElementById('sonAutores').style.display = "block";
	document.getElementById('sonDatos').style.visibility = "hidden";
	document.getElementById('sonDatos').style.display = "none";
	/*var tipo = form.tipo.options[form.tipo.selectedIndex].value;
	if(tipo!="ley" && tipo!="otro"){
		form.action = "autor.php";
		form.submit();
	}*/
}

function ingresarEditorial(){
	document.getElementById('sonEditoriales').style.visibility = "visible";
	document.getElementById('sonEditoriales').style.display = "block";
	document.getElementById('sonDatos').style.visibility = "hidden";
	document.getElementById('sonDatos').style.display = "none";
}

function borrarTodo(){

	form.tipo.options[0].selected = true;
	form.tipo.value="";
	form.titulo.value="";
	form.autor.value="";
	form.tomo.value="";
	form.editorial.value="";
	form.ano.value="";
	form.paginas.value="";
	form.ubicacion.value="";
	form.unidades.value="1";
	form.isbn.value="";
	form.direccion.value="";
	form.coordinacion.value="";
	form.ej_observaciones.value="";
	form.titulo.focus();
	
}
function cambiaTipo(){}

function submitenter(myfield,e){
	var keycode;
	if (window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if (keycode == 13){
		form.action='ej_cargar_resultado.php'; 
		validarCargar();
		
		return false;
   }else{return true;}
}
/***********************************/
function buscarAutor(){	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var apellido = document.getElementById('apellido').value;
		url ="funciones/php_funciones.php?apellido=" + apellido + "&funcion=buscar_Autor";			
		//alert(apellido);
					
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eBuscar_Autor;
		XMLHttp.send(null)					
		
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}	
}

function eBuscar_Autor(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;						
		document.getElementById("busqued").innerHTML=resp;
	}
}

function armarSeleccionados(){
	var elegido = form.busqueda.options[form.busqueda.selectedIndex].text;	
	var seleccionados = form.seleccionados.value;
	if (seleccionados==""){
		seleccionados = elegido;
	}else{
		seleccionados = seleccionados + " - " + elegido;
	}
	form.seleccionados.value = seleccionados;
}



function Aceptar(form){
	var seleccionados = document.getElementById('seleccionados').value;
	document.getElementById('autor').value = seleccionados;
	document.getElementById('sonAutores').style.visibility = "hidden";
	document.getElementById('sonAutores').style.display = "none";
	document.getElementById('sonDatos').style.visibility = "visible";
	document.getElementById('sonDatos').style.display = "block";
}

function cancelaAutor(){	
	document.getElementById('sonAutores').style.visibility = "hidden";
	document.getElementById('sonAutores').style.display = "none";
	document.getElementById('sonDatos').style.visibility = "visible";
	document.getElementById('sonDatos').style.display = "block";
	document.getElementById('tomo').focus();
}
	/*id_ejemplar=form.id_ejemplar.value;
	if(id_ejemplar!=""){
		form.action='ej_modificar.php';
		form.autor.value=form.seleccionados.value;
		form.submit();
	}else{
		form.action='ej_cargar.php'; 
		form.autor.value = form.seleccionados.value;
		form.submit();
	}*/
</script>