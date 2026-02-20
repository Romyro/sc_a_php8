<?php $inventario = $_GET[inventario];
//echo "inventario: ".$inventario."<br>";

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>PRESTAMOS</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_buscar.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">PRESTAMOS</p><br><br>
		<label>Inventario:</label><input name="inventario" type="text" class="texto" id="inventario" value="<?php echo $inventario; ?>" onKeyPress="return submitenter(this,event)"><br>
		<br>		
		
	  <div align="center">
			<input name="buscar" type="button" class="boton" id="buscar" value="Buscar" onClick="valInventario()">			
</div>
		<div id="respuesta"><br>
		</div>
		
	</form>
</div>


</body>
</html>

<script type="text/javascript" language="javascript">

form.inventario.focus();
	
function submitenter(myfield,e){
	var keycode;
	if (window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if (keycode == 13){
		valInventario();
		//myfield.form.submit();
		return false;
   }else{return true;}
}
</script>
