<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
session_regenerate_id(true); // 🔄 Genera un nuevo ID y elimina el anterior para mayor seguridad
header('Content-Type: text/html; charset=UTF-8');
include("funciones/sessions.php");
print_r($_SESSION); //exit;
//echo "Tiempo restante de la sesión: " . ini_get("session.gc_maxlifetime") . " segundos<br>";
//print_r($_COOKIE); //exit;
//exit;
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    <link href="css/base.css" rel="stylesheet">
    <link href="css/header.css" rel="stylesheet">
    <!-- <link href="css/grilla.css" rel="stylesheet">-->
    
	<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="funciones/header.js"></script>
    <title>MENU CORTE</title>

<style>
   

</style>




</head>

<body id="esbody">
</body>
</html>