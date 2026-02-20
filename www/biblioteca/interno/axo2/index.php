<?php header ('Content-type: text/html; charset=utf-8'); ?>
<html lang="es">
<head>
<title>Page Title</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">

<style></style>
</head>
<body>

<div class="header"> </div>

<div class="navbar">
  <a href="#" class="active">Buscar</a>
  <a href="#">Cardex</a>
  <a href="#">Listado</a>
  <a href="#" class="right">Link</a>
</div>

<div class="row">
  <!--<div class="main"></div>-->
  
  <div id="esBusqueda" class="container">
	<div id="dTip" class="row">
		<div class="c10 der"><label for="sTipo">Tipo: </label></div>
		<div class="c80">
			<select id="sTipo" name="sTipo">
				<option value="all">Todo: Leyes, Libros y Revistas </option>
				<option value="ley">Leyes</option>
				<option value="libro">Libros</option>				
				<option value="revista">Revistas</option>
			</select></div>
		<div class="c05"></div>
 	</div>
	
	<div class="row">
		<div class="c10 der"><label for="sBusqueda">Buscar por:</label></div>
		<div class="c80"><select onchange="cbiaBusqueda()" id="sBusqueda" name="sBusqueda">
					<option value="todo">Autor, Título, Tema</option>
					<option value="autor">Autor</option>
					<option value="titulo">Título</option>
					<option value="tema">Tema</option>		
					<option value="inventario">Inventario</option>
					<option value="ubicacion">Ubicación</option>
				</select></div>
		<div class="c05"></div>
	</div>
	
	<div class="row">
		<div class="c10 der"><label for=""></label></div>
		<div class="c80"></div>
		<div class="c05"></div>
 	</div>
	
	<div class="row">
		<div class="c10 der"><label for=""></label></div>
		<div class="c80"></div>
		<div class="c05"></div>
	</div>
	
	<div class="row">
		<div class="c10 der"><label for=""></label></div>
		<div class="c80"></div>
		<div class="c05"></div>
	</div>
	
	
	
	
  </div><!--esBusqueda-->
</div>

<div class="footer"> </div>

</body>
</html>
