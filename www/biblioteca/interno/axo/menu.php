<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Slashdot's Menu</title>
	<link rel="stylesheet" type="text/css" href="sdmenu/sdmenu.css" />
	<script type="text/javascript" src="sdmenu/sdmenu.js">
		/***********************************************
		* Slashdot Menu script- By DimX
		* Submitted to Dynamic Drive DHTML code library: http://www.dynamicdrive.com
		* Visit Dynamic Drive at http://www.dynamicdrive.com/ for full source code
		***********************************************/
	</script>
	<script type="text/javascript">
	// <![CDATA[
	var myMenu;
	window.onload = function() {
		myMenu = new SDMenu("my_menu");
		myMenu.init();
	};
	// ]]>
	</script>
  </head>
  <body onMouseover="if ((document.all||document.getElementById)&&window.parent.pull) window.parent.pull()"
onMouseout="if ((document.all||document.getElementById)&&window.parent.pull) window.parent.draw()">

<div id="contenedor">	
	<div id="menu">

    <div id="my_menu" class="sdmenu" >
	  	
      <div>	  	       
		<span>Busquedas</span>
        <a href="buscar01.php" target="_parent">Por Obra / Autor</a>
        <a href="buscar02.php" target="_parent">Por Inventario</a>
		<a href="buscar03_tema.php" target="_parent">Por Tema / &Iacute;ndice</a> 
		<a href="buscar04_edito.php" target="_parent">Por Editorial</a>
        <a href="buscar01_todos.php" target="_parent">Ver Todos</a>
              
      </div>
	  <div>
	  	<span>Pr&eacute;stamos</span>
		<a href="prestar.php" target="_parent">Prestar Ejemplar</a>
		<a href="devolver.php" target="_parent">Devolver Ejemplar</a>
		<a href="prestados.php" target="_parent">Ver Prestados</a>
	  </div>
      <div>
        <span>Cargar</span>
        <a href="ej_cargar.php" target="_parent">Ejemplar</a>
        <a href="un_agreinv.php" target="_parent">Unidad</a>
        <a href="in_agregar.php" target="_parent">&Iacute;ndice</a>
		<a href="autor_cargar.php" target="_parent">Autor</a>
		<a href="editorial_cargar.php" target="_parent">Editorial</a>
      </div>
      <div class="collapsed">
        <span>Modificar</span>
        <a href="ej_modinv.php" target="_parent">Ejemplar</a>
		<a href="un_modificar.php" target="_parent">Ubicaci&oacute;n</a>
        <a href="in_modinv.php" target="_parent">&Iacute;ndice</a>
        <a href="autor_modificar.php" target="_parent">Autor</a>
        <a href="editorial_modificar.php" target="_parent">Editorial</a>
      </div>
      <div>
        <span>Eliminar</span>
        <a href="un_bajainv.php" target="_parent">Unidad</a>
        <a href="in_borinv.php" target="_parent">&Iacute;ndice</a>
        <a href="autor_eliminar.php" target="_parent">Autor</a>
        <a href="editorial_eliminar.php" target="_parent">Editorial</a>
      </div>
	  <div>
	  	<span>Ver...</span>
		<a href="existentes.php" target="_parent">Existentes</a>		
		<a href="un_bajas.php" target="_parent">Bajas</a>
		<a href="prestados.php" target="_parent">Prestados</a>
		<a href="inventario.php" target="_parent">Inventario</a>
		<a href="autor_ver.php" target="_parent">Autores</a>
		<a href="editorial_ver.php" target="_parent">Editoriales</a>
	  </div>
    </div>
	
	</div>
	<div id="derecha"><p style="vertical-align:middle; margin-top:40px;">M<BR />E<BR />N<BR />U</p></div>

</div>	
</body>
</html>