<?php
session_start();
/*include('funciones/login.php');
//$_SESSION['jur_ip'] = '10.20.3.176';
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');



print_r($_SESSION); //exit;
include('funciones/basicas.php');
if ( $_SESSION['jur_tribunal'] != "ALL" ){
	$nom_Tri = esTribunal();
	//$cir = $inst = $num = "";
//	$cir = substr($ju_tribunal,0,1);
//	echo $cir; exit;
}
*/
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    <link href="css/base.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    
    <!--
    
    <link href="css/menus.css" rel="stylesheet">
    <link href="css/contextual.css" rel="stylesheet">
    <link href="css/formulario.css" rel="stylesheet">
    <link href="css/tesauro.css" rel="stylesheet">
    <link href="css/modal.css" rel="stylesheet">
    <link href="css/respuesta.css" rel="stylesheet">   
    <link href="css/celular.css" rel="stylesheet"> 
    <link href="css/print.css" rel="stylesheet">
    -->
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <!--
    <script src="funciones/printThis.js"></script>
    <script src="funciones/inicio.js"></script>
    <script src="funciones/eventos.js"></script>
    <script src="funciones/contextual.js"></script>
    <script src="funciones/consultar.js"></script>
    <script src="funciones/tesauro.js"></script>
    <script src="funciones/seleccionar.js"></script>
    -->
	<title>JUR ADMINISTRAR</title>

<style>
nav {
  overflow: hidden;
  background-color: #333;
}

nav a {
  float: left;
  color: #f2f2f2;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 17px;
}

nav a:hover {
  background-color: #ddd;
  color: black;
}

nav a.active {
  background-color: #04AA6D;
  color: white;
}


</style>

</head>
<body id="esbody">
	
    <header>
    	<div class="row">
        	<div class="c20"></div>
            <div class="c80">
            	<h1 id="nombreTri"><?php echo $nom_Tri; ?></h1>
                <div>
                	<span id="instancia"><?php echo $_SESSION['jur_tribunal']; ?></span> | <span id="ip"><?php echo $_SESSION['jur_ip']; ?></span>
                </div>
            </div>
        </div>
    </header>
    
    <nav>
      <a href="#" class="active">Inicio</a>
      <a href="#">Cargar</a>
      <a href="#">Consultar</a>
      <a href="#">Pautas</a>    
    </nav>

	

<script>

</script>
</body>
</html>