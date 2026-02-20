<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../fuentes/awesome/css/all.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/index.css" rel="stylesheet">
    <link href="css/paneles.css" rel="stylesheet">
    <script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/index.js"></script>

<title>INICIO</title>
<style>
h1 {
	color: #fff;
	text-shadow: 0 2px 2px rgba(0, 0, 0, 0.5);
	font-weight: 700;
	padding: 6vw 7vw;
	font-size:46px;
	margin-bottom: .3em;
	display:block;
}

h2{
	font-size:38px;
	line-height:1.1;
	font-weight:700;
}



</style>
</head>

<body id="esbody">

<div class="header">
	<a href="http://jusmendoza.gob.ar/" title="Poder Judicial de Mendoza">
    	<!--<img src="images/logo.png" width="258.75" height="60" alt="Poder Judicial Mendoza">-->
        <img src="images/logo.png" alt="Poder Judicial Mendoza">
    </a>
</div>

<div class="navegador">
 	<div class="topnav" id="esTopnav"></div>    
</div>

<div class="top">
    <ul class="breadcrumb">
        <li><a href="http://wwwjuri.jus.mendoza.gov.ar/bib/index.php">Biblioteca Martín Zapata</a></li>
        <li>Inicio</li>
    </ul>


    <div class="row">
        <div class="c63"><h1>Biblioteca Martín Zapata</h1></div>
        <div class="c37"></div>
    </div>
</div>	
	         

<div class="paneles">
	<div class="panel">
    	<a href="#">
    		<div class="panel_interno">            
                <div class="panel_icono"><i class="far fa-list-alt"></i></div>
                <div class="panel_titulo">Bibliotecas</div>
                <div class="panel_subtit">Biblotecas dependientes de la Suprema Corte de Justicia de Mendoza</div>          
        	</div>	  
        </a>	
	</div>
    
	<div class="panel">
    	<a href="http://wwwjuri.jus.mendoza.gov.ar/bib/doctrina/consulta/consultar.php">
    		<div class="panel_interno">            
                <div class="panel_icono"><i class="fas fa-book-open"></i></div>
                <div class="panel_titulo">Doctrina</div>
                <div class="panel_subtit">Libros y Revistas disponibles para consulta en la Biblioteca "Martín Zapata"</div>            
        	</div>
        </a>		
	</div>
    
	<div class="panel">
    	<a href="http://wwwjuri.jus.mendoza.gov.ar/bib/boletin/boletin.php">
    		<div class="panel_interno">            
                <div class="panel_icono"><i class="far fa-newspaper"></i></div>
                <div class="panel_titulo">Boletín Diario</div>
                <div class="panel_subtit">Informativo con Recopilación de Docrina, Fallos y Jurisprudencia Nacional y Provincial</div>            
        	</div>
        </a>		
	</div>
    
	<div class="panel">
    	<a href="http://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php">
    		<div class="panel_interno">            
                <div class="panel_icono"><i class="fas fa-gavel"></i></div>
                <div class="panel_titulo">Jurisprudencia</div>
                <div class="panel_subtit">Fallos de la Suprema Corte de Justicia, de Cámaras y Primera Instancia de Mendoza</div>            
        	</div>
        </a>		
	</div> 
</div><!-- class="paneles"-->





<div id="esPie" class="pie">
</div><!--class="pie"-->



<script type="text/javascript" language="javascript">


window.onload = function(){
	menuPpal();
	armarPie();
};


</script>

</body>
</html>