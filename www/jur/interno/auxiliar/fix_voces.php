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
    <script src="funciones/fix_voces.js"></script> 
    <title>FIX VOCES</title>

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
</style>

</head>

<body id="esbody">

<div class="contenedor">
	<div class="info">
    	<h1>Qué hace esta página ?</h1>
        <h2>En tablas <b>sc_sumarios</b> o <b>cc_sumarios</b> o <b>cor_base_sumarios</b> o <b>cor_sumario</b></h2>
        <ul>
        	<ol>fixea que en campo voces los guiones sean del tipo "VOZ1 - VOZ2"</ol>
        </ul>
        
        
        //lee en cor_base_sumarios todas las voces usuadas y las pasa a la tabla cor_base_voces <br> 
	</div>
    
    
    <div class="row">
    	<div class="c50">
        	<select id="tabla">
            	<option value="">Seleccionar</option>
                <option value="cor_base_sumarios">cor_base_sumarios</option>
                <option value="cor_sumarios">cor_sumarios</option>
                <option value="cc_sumarios">cc_sumarios</option>
                <option value="sc_sumarios">sc_sumarios</option>                
            </select>
        </div>
    </div>
    
    
	<div class="botonera"><button onClick="fixear()">Ejecutar</button></div>    
    <div id="esRespuesta"></div>
</div><!-- class="contenedor"-->    
</body>
</html>