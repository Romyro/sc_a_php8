<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8');
//include("../usuarios/funciones/sessions.php");
//print_r($_SESSION);
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>Básico Carga</title>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<!--     
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    

    <link href="css/base.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/formulario.css" rel="stylesheet">
   
    <link href="css/year.css" rel="stylesheet">
    <link href="css/fallo.css" rel="stylesheet">
    <link href="css/sumarios.css" rel="stylesheet">
    <link href="css/externo.css" rel="stylesheet">
    <link href="css/tesauro.css" rel="stylesheet">
    <link href="css/minibus.css" rel="stylesheet">

    <link href="css/jquery-ui.css" rel="stylesheet">
  
	<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="funciones/inicio.js"></script>
    <script src="funciones/ini_fallo.js"></script>
	<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script> 
    <script src="funciones/year.js"></script>
    <script src="funciones/buscar.js"></script>
    <script src="funciones/fallos.js"></script>

    <script src="funciones/cargar.js"></script>
    <script src="funciones/externo.js"></script>
    <script src="funciones/tesauro.js"></script>
    <script src="funciones/sumarios.js"></script>
-->


<style>
</style>
</head>

<body id="esbody">

	<div id="esRespuesta">Espere...</div>


<script>
//sumarios();
relacionados();

function sumarios(){
	
	var parametros = "";
	parametros = "funcion=crearSum";	
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/crearSum.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }          
		},
		
		success: function (response){			
			var resp = $.trim(response);
			//var re = resp.split("@@"); // $can."@@"$voces
			$("#esRespuesta").html(resp);
		}
	});		
}


function relacionados(){
	
	var parametros = "";
	parametros = "funcion=relacionados";	
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/crearSum.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }          
		},
		
		success: function (response){			
			var resp = $.trim(response);
			//var re = resp.split("@@"); // $can."@@"$voces
			$("#esRespuesta").html(resp);
		}
	});	
	
	
}

</script>
</body>


</html>