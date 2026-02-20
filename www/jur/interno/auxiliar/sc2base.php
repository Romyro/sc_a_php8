<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="css/base.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <script src="funciones/sc2base.js"></script> 
    <title>PASAR FALLOS</title>

<style>

table {
	width: 100%; 
	margin: 10px auto;
	border-collapse: collapse;
}

th {
	text-align:center; 
}

th, td { 
	padding: 10px;
	border-bottom: 1px solid #DDD;
}

td {
	text-align:justify; 
}

.botonera{
	text-align:center;
	padding:20px 0;
}

button{
	padding:10px 20px;
	text-align:center;
	
}


input[type="text"],
input[type="date"],
select {
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  width: 98.8%;
  border: 1px solid #CCC;
}

select {
	padding:12px 20px;
	background-color:#FFF;
	width:97.5% !important; 
}

button {
  padding: 10px20px;
  background: #ddd;
  border: none;
  cursor: pointer;
}

</style>

</head>

<body id="esbody">

<div class="contenedor">
	<div class="info">
    	<h1>Qué hace esta página ?</h1>
        <h2>Selecciona un fallo y sus sumarios de <b>sc_fallos, sc_sumarios</b> y copia a 
        las tablas <b>cor_base_fallos y cor_base_sumarios</b>, respectivamente</h2>
       
	</div>
    
    
    <div class="row">
    	<div class="c50">
        	<input type="text" id="expediente" placeholder="CUIJ / Número">
        </div>
        <div class="c50"></div>
    </div>
    
    
	<div class="botonera"><button onClick="buscarSC()">Ejecutar</button></div>    
    <div id="esRespuesta"></div>
</div><!-- class="contenedor"-->    
</body>
</html>