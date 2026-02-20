<?php
header('Content-Type: text/html; charset=UTF-8');
//setcookie("sc_usuario", base64_encode($_SESSION['SC[usuario]'] . "|" . $_SESSION['SC[nivel]']), time() + (4 * 60 * 60), "/jur/interno/carga_sc", "wwwjuri.jus.mendoza.gov.ar", false, false); 
// COOKIES
// Página: funciones/index_validar.php
// Si existe la borra en línea 34 
// Creada en línea 70 

// Página: funciones/buscar.php - Actualiza la cookie en línea 18
// Página: funciones/notas.php - Actualiza la cookie en línea 18

// Página: funciones/fallos.php - Consultada en línea 57
// Página: funciones/sumarios.php - Consultada en línea 43
// Página: funciones/logico.php - Consultada en línea 16
// Página: funciones/logout.php - Borrada en línea 8


// Niveles
echo '';
echo '';
echo '
	
	';



?>

<!DOCTYPE html>
<html lang="es">
<head>
	<title>Info Carga_sc</title>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
.esimagen{
	width:80%;
	margin:10px auto; 
}
img{width:100%; height:auto; }
</style>
</head>

<body id="esbody">
<h1>NIVELES DE USUARIO</h1>
<h2>Definidos en tabla jurisp.users</h2>
<h3>Nivel igual o mayor a 40</h3>
<p style="text-indent:35px">Usuario de Jurisprudencia</p>
<p style="text-indent:35px">Permite ver y filtrar los usuarios en el listado de causas.</p>
<p style="text-indent:35px">En funciones/listar.pnp - function armar_filtros(): Línea 241 - if ( isset($_SESSION['SC[nivel]']) && $_SESSION['SC[nivel]'] > 39 ){}</p>
<p style="text-indent:35px">En funciones/registros.inc.php - function encabezado(): Línea 695 if ( isset($_SESSION['SC[nivel]']) && $_SESSION['SC[nivel]'] > 39 ){} </p>
<div class="esimagen"><img src="images/info/filtro_usuario.png"></div>


<p style="text-indent:35px">Permite ver y cargar idems en el sumario.</p>
<p style="text-indent:35px">En funciones/inicio.js - Línea: 16 - 
	if ( window.nivelGlobal < 40) {
		$(".bloque-idems").css("display","none");
	}
</p>
<div class="esimagen"><img src="images/info/idems.png"></div>



<h3>Nivel igual o mayor a 50</h3>
<p style="text-indent:35px">Habilita subir a Base de Datos externa</p>
<p style="text-indent:35px">En funciones/registros.inc.php - function botones_maneja_sumario(): Línea 632 - if ( $_SESSION['SC[nivel]'] < 50 ){}</p>
<div class="esimagen"><img src="images/info/subir_base_externa.png"></div>
</body>
</html>