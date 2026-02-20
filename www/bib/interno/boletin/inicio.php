<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">

	
       <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
   
    <link rel="stylesheet" href="css/site.css">
    <link rel="stylesheet" href="rte/richtext.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <!--<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>-->
    <script type="text/javascript" src="rte/jquery.richtext.js"></script>
	
	<script src="funciones/inicio.js"></script>        
        
        
    <link href="css/base.css" rel="stylesheet">  
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/formulario.css" rel="stylesheet">
  
    
     <!--
    
    
   
    
    <!--
    <script src="rte/richtext.css"></script>
    <script src="rte/jquery.richtext.js"></script>
   <!-- -->
    
    
    
     <!--<link href="css/menus.css" rel="stylesheet">
    <link href="css/contextual.css" rel="stylesheet">
    <link href="css/tesauro.css" rel="stylesheet">
    <link href="css/modal.css" rel="stylesheet">
    <link href="css/respuesta.css" rel="stylesheet">   
    <link href="css/celular.css" rel="stylesheet"> 
    <link href="css/print.css" rel="stylesheet">
    
    
    
    <script src="funciones/eventos.js"></script>
    <script src="funciones/printThis.js"></script>
    <script src="funciones/contextual.js"></script>
    <script src="funciones/consultar.js"></script>
    <script src="funciones/tesauro.js"></script>
    <script src="funciones/seleccionar.js"></script>
    -->
	<title>NEO BOLETIN</title>

<style>

.header {
  background-color: #f1f1f1;
  padding: 30px;
  text-align: center;
}

.navbar {
  overflow: hidden;
  background-color: #333; 
  
}

.navbar a {
  float: left;
  font-size: 16px;
  color: white;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
}

.subnav {
  float: left;
  overflow: hidden;
}

.subnav .subnavbtn {
  font-size: 16px;  
  border: none;
  outline: none;
  color: white;
  padding: 14px 16px;
  background-color: inherit;
  font-family: inherit;
  margin: 0;
}

.navbar a:hover, .subnav:hover .subnavbtn {
  background-color: red;
}

.subnav-content {
  display: none;
  position: absolute;
  left: 1%;
  background-color: red;
  width: 100%; 
  width:98%; 
  z-index: 1;
}

.subnav-content a {
  float: left;
  color: white;
  text-decoration: none;
}

.subnav-content a:hover {
  background-color: #eee;
  color: black;
}

.subnav:hover .subnav-content {
  display: block;
}

.principal {
	padding: 16px;
}

#elTitulo {
	margin-top: 16px;
	padding-top: 16px;
}



.richText div.richText-toolbar a.richText-help{display:none !important; }

#fuero, #subfuero { display:none; }



</style>



</head>
<body id="esbody">

    <div class="header">
   		<h2>BOLETIN</h2>    	
    </div>
            

    <div class="navbar">
        <a href="#">Inicio</a>
        <div class="subnav">
        	<button class="subnavbtn">Doctrina <i class="fa fa-caret-down"></i></button>
            <div class="subnav-content">
                <a href="javascript:void(0)" onClick="menu('doc_A')">Cargar</a>
                <a href="javascript:void(0)" onClick="menu('doc_M')">Modificar</a>
                <a href="javascript:void(0)" onClick="menu('doc_B')">Eliminar</a>
                <a href="javascript:void(0)" onClick="menu('doc_C')">Consultar</a>
            </div>
        </div> 
        <div class="subnav">
            <button class="subnavbtn">Fallos <i class="fa fa-caret-down"></i></button>
            <div class="subnav-content">
                <a href="javascript:void(0)" onClick="menu('fal_A')">Cargar</a>
                <a href="javascript:void(0)" onClick="menu('fal_M')">Modificar</a>
                <a href="javascript:void(0)" onClick="menu('fal_B')">Eliminar</a>
                <a href="javascript:void(0)" onClick="menu('fal_C')">Consultar</a>
            </div>
        </div> 
        <a href="#">Más...</a>
    </div><!-- class="navbar"-->
          
    <div class="main">
    	<div id="elTitulo"><span class="rubro">DOCTRINA / FALLOS: </span><span class="accion"></span></div>
        
        <div class="formulario">
        
        	<div id="esFecha" class="row">
            	<div class="c10 der"><label for="fecha">Boletín Fecha</label></div>
                <div class="c85"><input type="date" id="fecha" name="fecha"></div>
                <div class="c05 izq"><button class="x" onclick="$('#fecha').val('')"><i class="fa-solid fa-xmark"></i></button></div>
            </div>
        
        	<div id="esTitulo" class="row">
            	<div class="c10 der"><label for="titulo">Título</label></div>
                <div class="c85"><textarea name="titulo" cols="" rows="3" id="titulo"></textarea></div>				
                <div class="c05 izq"><button class="x" onclick="$('#titulo').val('');$('#titulo').focus();"><i class="fa-solid fa-xmark"></i></button></div>
            </div>
        
        	<div id="esAutor" class="row">
            	<div class="c10 der"><label for="autor">Autor</label></div>
                <div class="c85"><input type="text" id="autor"></div>				
                <div class="c05 izq"><button class="x" onclick="$('#autor').val('');$('#autor').focus();"><i class="fa-solid fa-xmark"></i></button></div>
            </div>
       
           <!----------------->
        
        
        	<div id="esCaratula" class="row">
            	<div class="c10 der"><label for="caratula">Carátula</label></div>
                <div class="c85"><textarea id="caratula" name="caratula" cols="" rows="2"></textarea></div>				
                <div class="c05 izq"><button class="x" onclick="$('#caratula').val('');$('#caratula').focus();"><i class="fa-solid fa-xmark"></i></button></div>
            </div>
        
        	<div id="esFechaRes" class="row">
            	<div class="c10 der"><label for="fechaRes">Res. Fecha</label></div>
                <div class="c85"><input type="date" id="fechaRes" name="fechaRes"></div>
                <div class="c05 izq"><button class="x" onclick="$('#fechaRes').val('');$('#fechaRes').focus()"><i class="fa-solid fa-xmark"></i></button></div>
            </div>
            
            <div id="esVoces" class="row">
            	<div class="c10 der"><label for="voces">Voces</label></div>
                <div class="c85"><textarea name="voces" cols="" rows="10" id="voces"></textarea></div>				
                <div class="c05 izq"><button class="x" onclick="$('#voces').val('');$('#voces').focus();"><i class="fa-solid fa-xmark"></i></button></div>
            </div>            
             
            <div id="esOrigen" class="row">
            	<div class="c10 der"><label for="sOrigen">Origen</label></div>
                <div class="c85">
                	<select id="sOrigen">
                    	<option value="0">Seleccionar...</option>                        
                    	<option value="1">Mendoza</option>
                        <option value="2">Otra Provincia</option>                     
                    </select>
                </div>
                <div class="c05 izq"><button class="x" onclick="borra('sOrigen')"><i class="fa-solid fa-xmark"></i></button></div>
            </div>
            
            <div id="esTribunal" class="row">
            	<div class="c10 der"><label for="nomTri">Tribunal</label></div>
                
                <div id="noMza" class="c85">
                	<input type="text" id="noTriMza" name="noTriMza" placeholder="Nombre del Juzgado / Tribunal">
                </div>
                
                <div id="fuero" class="c42">                
                	<select id="sMendoza">
                    	<option value="0">Seleccionar...</option>
                    	<option value="SC">Suprema Corte</option>                       
                    	<option value="CC">Cámaras Civiles</option>	
                    	<option value="CF">Cámara de Familia</option>	
                    	<option value="CT">Cámaras del Trabajo</option>	
                        <option value="OT">Otro</option>
                    </select>
                </div>
                <div id="subfuero" class="c43">                
                	<select id="sSC">
                    	 <option value="0"></option>
                    	 <option value="SC1">Suprema Corte - Sala Primera</option>
                         <option value="SC2">Suprema Corte - Sala Segunda</option>
                    </select>
                	
                    <select id="sCC">
                    	<option value="0">Seleccionar Cámara Civil</option>
                        <option value="1CC1">1º Cámara Civil - 1º Circ. Judicial</option>
                        <option value="1CC2">2º Cámara Civil - 1º Circ. Judicial</option>
                        <option value="1CC3">3º Cámara Civil - 1º Circ. Judicial</option>
                        <option value="1CC4">4º Cámara Civil - 1º Circ. Judicial</option>
                        <option value="1CC5">5º Cámara Civil - 1º Circ. Judicial</option> 
                        <option value="2CC1">1º Cámara Civil - 2º Circ. Judicial</option> 
                        <option value="2CC2">2º Cámara Civil - 2º Circ. Judicial</option>                         
                    </select>
                    
                    <select id="sCF">
                    	<option value="1CF1">Cámara de Familia - 1º Circ. Judicial</option>
                    </select>
                    
                	<select id="sCT">
                    	<option value="0">Seleccionar Cámara del Trabajo</option>
                        <option value="1CT1">1º Cámara del Trabajo - 1º Circ. Judicial</option>
                        <option value="1CT2">2º Cámara del Trabajo - 1º Circ. Judicial</option>
                        <option value="1CT3">3º Cámara del Trabajo - 1º Circ. Judicial</option>
                        <option value="1CT4">4º Cámara del Trabajo - 1º Circ. Judicial</option>
                        <option value="1CT5">5º Cámara del Trabajo - 1º Circ. Judicial</option>
                        <option value="1CT6">2º Cámara del Trabajo - 1º Circ. Judicial</option>
                        <option value="1CT7">2º Cámara del Trabajo - 1º Circ. Judicial</option>                    
                    </select>            
                
                	<input type="text" id="otroMza" name="otroMza" placeholder="Nombre del Juzgado / Tribunal">
                </div>
                <div class="c05 izq"><button class="x" onclick="borra('sOrigen')"><i class="fa-solid fa-xmark"></i></button></div>
            </div>  
            
            
            <div id="esEditorial" class="row">
            	<div class="c10 der"><label for="editorial">Editorial</label></div>
                <div class="c85"><input type="text" id="editorial" name="editorial"></div>
                <div class="c05 izq"><button class="x" onclick="borra('editorial')"><i class="fa-solid fa-xmark"></i></button></div>
            </div>
            
            <div id="esEnlace" class="row">
            	<div class="c10 der"><label for="enlace">Enlace</label></div>
                <div class="c85"><input type="text" id="enlace"></div>				
                <div class="c05 izq"><button class="x" onclick="borra('enlace')"><i class="fa-solid fa-xmark"></i></button></div>
            </div>
            
            
            <div id="esRte" class="row">
                <div class="c10 der"><label for="rte">Texto</label></div>
                <div class="c85"><textarea id="rte" class="content" name="rte"></textarea></div>
                <div class="c05"><button class="x" onclick="borra('rte')"><i class="fa-solid fa-xmark"></i></button></div>
                
            </div>
            
            <button onClick="vert()">prueba</button>
            
            
        </div><!-- class="formulario"-->
         
    	<div id="datosDoctrina">        
        </div><!-- id="datosDoctrina"-->
    
    
    
    </div><!-- class="main"-->

<script>
</script>

</body>
</html>