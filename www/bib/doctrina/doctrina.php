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
	<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
    <link href="../css/grilla.css" rel="stylesheet">
    <link href="../css/index.css" rel="stylesheet">
    <script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="../funciones/index.js"></script>

<title>EXT DOCTRINA</title>
<style>

</style>
</head>

<body id="esbody">

<div class="header">
	<a href="http://jusmendoza.gob.ar/" title="Poder Judicial de Mendoza">
    	<img src="../images/logo.png" width="258.75" height="60" alt="Poder Judicial Mendoza">
    </a>
</div>

<div class="navegador">
 	<div class="topnav" id="esTopnav"></div>    
</div>

<div class="subtop"></div>

<ul class="breadcrumb">
    <li><a href="http://www2.jus.mendoza.gov.ar/bib/index.php">Biblioteca Martín Zapata</a></li>
    <li>Doctrina</li>
</ul>

<div class="main">
	<h3>Doctrina</h3>
    
    <div class="fomulario">    
        <div class="row">
        	<div class="c15 der"><label for="sBusqueda">Buscar por </label></div>
            <div class="c80">
                <select name="sBusqueda" id="sBusqueda">
                    <option value="todo">Título / Tema y Autor</option>	
                    <option value="inventario">Inventario / Id. Web</option>
                    <option value="ubicacion">Ubicación</option>
            	</select>
			</div>
			<div class="c05"></div>	
        </div>	
            
        <div class="row">
        	<div class="c15 der"><label for="sUbica">Formato</label></div>
        	<div class="c80">
                <select name="sUbica" id="sUbica">
                    <option value="todo">Libros y Revistas</option>
                    <option value="libros">Libros</option>
                    <option value="revistas">Revistas</option>
                </select>
            </div>
			<div class="c05"> </div>	
        </div>	
            
        <div class="row">
            <div class="c15 der"><label for="sForma"></label></div>
            <div class="c80">
            	<select id="sForma">
                	<option value="no">Que contenga...</option>
                    <option value="igual">Que contenga exactamente...</option>
                </select> 
            </div>
            <div class="c05"></div>	
        </div>

        <div id="uno" class="row" style="display: none;">
            <div class="c15 der"><label for="dato">Dato a buscar</label></div>
            <div class="c80"><input type="text" id="dato"></div>
            <div class="c05"> </div>	
        </div>	

        <div id="dos" class="row" style="display: block;">
            <div class="c15 der"><label for="ape">Dato a buscar</label></div>
            <div class="c40"><input type="text" id="tit" placeholder="Título"></div>
            <div class="c40"><input type="text" id="ape" placeholder="Apellido"></div>
            <div class="c05"> </div>	
        </div>	           
        <!-- 
        <div id="dos" class="row" style="display: block;">
            <div class="c15 der"><label for="ape">Dato a buscar</label></div>
            <div class="c27"><input type="text" id="tit" placeholder="Título"></div>
            <div class="c27"><input type="text" id="ape" placeholder="Apellido"></div>
            <div class="c26"><input type="text" id="editorial" placeholder="Editorial"></div>
            <div class="c05"> </div>	
        </div>	   
--> 
        <div class="row">
        	<div class="c15 der"><label for="sA">Desde </label></div>
        	<div class="c80">
                <select id="sA"><option value="0" selected="">Todos</option></select>
        	</div>
        	<div class="c05"> </div>	
        </div>

        <div class="row">
            <div class="c15 der"><label for="listaBus">Sus búsquedas </label></div>
            <div class="c80" id="listaBus"></div>
            <div class="c05"> </div>	
        </div>

        <div class="row">
            <div class="c15 der"> </div>
            <div class="c80"> </div>
            <div class="c05"> </div>	
        </div>

        <div class="row">
            <div class="c15 der"></div>
            <div class="c80">            
                <input type="button" id="botBus" value="Buscar" class="boton">   
                <input type="button" id="botLimp" value="Limpiar" class="boton" onclick="limpiar()"></div>
            <div class="c05"> </div>	
        </div>
    </div><!-- class=formulario -->
    
    
    
</div><!-- class="main" -->	         


<div id="esPie" class="pie"></div>



<script type="text/javascript" language="javascript">


window.onload = function(){
	menuPpal();
	armarPie();
};


</script>

</body>
</html>