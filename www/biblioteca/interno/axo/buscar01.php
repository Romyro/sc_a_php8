
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
	<title>BUSCAR POR TITULO / AUTOR</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_buscar.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">BUSCAR POR TITULO/AUTOR</p><br><br>
		<label>Título:</label><input name="obra" type="text" class="texto" id="obra" onKeyPress="return submitenter(this,event)"><br>
		<label>Autor:</label><input name="autor" type="text" class="texto" id="autor" onKeyPress="return submitenter(this,event)"><br>
			<input name="sql" type="hidden" class="texto" id="sql">
		<br>
	  <div align="center">
        <input name="buscar" type="button" class="boton" id="buscar" value="Buscar" onClick="valBuscar_01()">			
        <input name="borrar" type="button" class="boton" id="borrar" value="Borrar" onClick="form.obra.value=''; form.autor.value=''; form.sql.value='';">
	  </div>
		
	</form>
</div>


</body>
</html>

<script type="text/javascript" language="javascript">
document.form.obra.focus();
	
function submitenter(myfield,e){
	var keycode;
	if (window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if (keycode == 13){
		valBuscar_01();
		return false;
   }else{return true;}
}


</script>