<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("funciones/sessions.php");
//print_r($_SESSION);
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>HISTORIAL SC</title>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">    
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
	<script src="https://code.jquery.com/jquery-3.6.0.js"></script>

	<link href="css/base.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    
    <link href="css/header.css" rel="stylesheet">
    <script src="funciones/header.js"></script>
    
    
    <script src="funciones/historial.js"></script>
    <!--
    
    <link href="css/formulario.css" rel="stylesheet">
    
    <script src="funciones/inicio.js"></script>
    
    <link href="css/listar.css" rel="stylesheet">
    <script src="funciones/listar.js"></script>
    
    
    <link href="css/minibus.css" rel="stylesheet">
    <script src="funciones/minibus.js"></script>
 
 
    	
    <link href="css/year.css" rel="stylesheet">     
	<script src="funciones/year.js" defer></script>
        
    <script src="funciones/buscar.js"></script>  
    -->
    <link href="css/fallo.css" rel="stylesheet">  
    
    <!--
	<script src="funciones/fallos.js" defer></script>	   
    <script src="funciones/fallos_datos.js"></script>	
    <script src="funciones/jueces.js"></script>
         
    <link href="css/sumarios.css" rel="stylesheet">
    <script src="funciones/sumarios.js" defer></script>
    <script src="funciones/sumarios_datos.js" defer></script>
    
    <link href="css/tesauro.css" rel="stylesheet">
    <script src="funciones/tesauro.js"></script>
            
    <script src="funciones/externo.js"></script> 

	
	<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
    -->
<style>


</style>
</head>

<body id="esbody">
<?php // print_r($_SESSION); ?>


    
    
    
    
<div class="main">
    <div id="elFallo"></div>
    <div id="losSumarios"></div>
</div><!-- class="main"-->


<div class="footer">pie</div>

<script>
$(window).on('load', function() {
    $('#menu_historial').addClass('active');

});


</script> 
</body>
</html>