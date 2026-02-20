
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml2/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>MENU</title>


<style type="text/css">
*{
margin:0;
padding:0;
height:1px;
font-family:Arial, Helvetica, sans-serif;
/*font-family:Verdana, Arial, Helvetica, sans-serif;*/
font-size:9.5px;
}

#contenedor  {
height:	auto;
margin:	0 auto;
padding:	1px;
text-align:	left;
width:150px;
}

body{
text-align:center;
font-size:11px; 
font-weight:bold; 
color:#000; 
padding:0; 
border:0; 
margin:0; 
background:#F3F5F7; 
text-align:center;
}

#fecha{
margin-top:20px;
text-align:center;
font-size:10px;
font-weight:bold;
color:#FFFFFF;
}

a {color:#000; text-align:left;}
a:visited {color:#111;}
a:active {color:#222;}
a:hover {
	font-weight:bold;
	color:#FFFFFF;
	text-decoration:none;
	/*text-align:right;*/
}

#menu{
float:left;
height:auto;
}
#derecha{
clear:both;
float:right;
background-color:#999999;
width:20px;
text-align:center;
height:439px;
/*vertical-align:middle;*/
}

#menu dl {width: 150px; margin: 0 auto; padding: 0 0 0px 0; background: #69c url(imagenes/bottom.gif) no-repeat bottom left;}
#menu dt {margin:0; padding: 5px; /*font-size: 1.4em; */font-weight:bold; color: #fff; border-bottom:1px solid #fff; background: #69c url(imagenes/top.gif) no-repeat top left; height:auto;}
#menu dd {margin:0; padding:0; color: #fff; /*font-size: 1em; */border-bottom:1px solid #fff; background: #47a; height:auto;}
#gallery a, #gallery a:visited {color:#fff; text-decoration:none; display:block; padding:5px 5px 5px 20px; background: url(imagenes/arrow.gif) no-repeat 10px 10px; width:125px; height:auto;}
#gallery a:hover {background: #258 url(imagenes/arrowr.gif) no-repeat 11px 10px; color:#9cf; height:auto;}

ol li { height:auto;/*font-size:11px;*/}

</style>
</head>

<!--
<body onMouseover="if((document.all||document.getElementById)&&window.parent.pull) window.parent.pull())"; onMouseout="if ((document.all||document.getElementById)&&window.parent.pull) window.parent.draw())" >
-->
<body onMouseover="if(document.all||document.getElementById && window.parent.pull) window.parent.pull()" onMouseout="if(document.all||document.getElementById && window.parent.pull) window.parent.draw()">
<div id="contenedor">
		<div id="menu">
		<dl id="gallery">
			<dd><a href="buscar01.php" target="_parent">BUSCAR por Obra/Autor</a></dd>
			<dd><a href="buscar02.php" target="_parent">BUSCAR por Inventario</a></dd>
			<dd><a href="prestar.php" target="_parent">PRESTAR Ejemplar</a></dd>
			<dd><a href="devolver.php" target="_parent">DEVOLVER Ejemplar</a></dd>
			<dd><a href="buscar01_todos.php" target="_parent">VER Todos</a></dd>
			<dd><a href="prestados.php" target="_parent">VER Pr&eacute;stamos</a></dd>
			<dd><a href="ej_cargar.php" target="_parent">EJEMPLAR Cargar</a></dd>
			<dd><a href="ej_modinv.php" target="_parent">EJEMPLAR Modificar</a></dd>
			<dd><a href="un_agreinv.php" target="_parent">UNIDAD Cargar</a></dd>
			<dd><a href="un_bajainv.php" target="_parent">UNIDAD Eliminar</a></dd>
			<dd><a href="in_agregar.php" target="_parent">&Iacute;NDICE Cargar</a></dd>
			<dd><a href="in_modinv.php" target="_parent">&Iacute;NDICE Modificar</a></dd>
			<dd><a href="in_borinv.php" target="_parent">&Iacute;NDICE Eliminar</a></dd>
			<dd><a href="autor_cargar.php" target="_parent">AUTOR Cargar</a></dd>
			<dd><a href="autor_modificar.php" target="_parent">AUTOR Modificar</a></dd>
			<dd><a href="autor_eliminar.php" target="_parent">AUTOR Eliminar</a></dd>
			<dd><a href="editorial_cargar.php" target="_parent">EDITORIAL Cargar</a></dd>
			<dd><a href="editorial_modificar.php" target="_parent">EDITORIAL Modificar</a></dd>
			<dd><a href="editorial_eliminar.php" target="_parent">EDITORIAL Eliminar</a></dd>
			<dd><a href="inventario.php" target="_parent">INVENTARIO</a></dd>			
		</dl>
		</div>
		<div id="derecha"><p style="vertical-align:middle; margin-top:200px;">M<BR />E<BR />N<BR />U</p></div>
		
</div>
</body>
</html>
