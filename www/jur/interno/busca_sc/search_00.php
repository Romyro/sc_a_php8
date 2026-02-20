<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
session_regenerate_id(true); // 🔄 Genera un nuevo ID y elimina el anterior para mayor seguridad
header('Content-Type: text/html; charset=UTF-8');
include("../carga_sc/funciones/sessions.php");

?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>Avanzado</title>
	
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">    
      
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" > 
    
  	
    <!-- https://versions.bulma.io/0.5.1/documentation/elements/tag/ -->
    
    <link href="css/bulma-docs.css" rel="stylesheet"> 
    <link href="css/base.css" rel="stylesheet">	    
    <link href="css/grilla.css" rel="stylesheet">
      
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    
    <link href="../carga_sc/css/header.css" rel="stylesheet">
    <script src="../carga_sc/funciones/header.js"></script>
    
    
	<script src="funciones/inicio.js"></script>
    
    <link href="css/sidebar.css" rel="stylesheet"> 
 	<script src="funciones/sidebar.js"></script>
   
    <link href="css/accordion.css" rel="stylesheet">
 	<script src="funciones/accordion.js"></script>
	
	
	<script src="funciones/buscar.js"></script>
    <link href="css/filtros.css" rel="stylesheet">
    <script src="funciones/filtros.js"></script>
    <script src="funciones/filtros_datos.js"></script>
   
   
   
   	<link href="css/modal.css" rel="stylesheet">
    
    <link href="css/respuesta.css" rel="stylesheet">
    <!--
    <link href="css/jueces_paginador.css" rel="stylesheet">
    -->
     
    
    
    <!--
	--> 

<style>

</style>
</head>

<body id="esbody">

<div class="contenedor">
    
    <div class="sidebar"> 
    <!--
    	<div class="sidebar-header">
        	<h1>JURISPRUDENCIA</h1>
        </div>
    -->
        <div class="sidebar-accordion">
            <div id="acord_jueces">
                <button class="accordion">Jueces <span id="can_jueces" class="cant"></span></button>
                <div id="panel_jueces" class="panel">
                    <div id="losJueces"></div>
                </div>
            </div>
            
            <div id="acord_materias">            
                <button class="accordion">Materia/s: <span id="can_materias" class="cant">19</span></button>
                <div id="panel_materias" class="panel">
                    <div id="lasMaterias"></div>
                </div>
            </div>
            
            <div id="acord_asociadas">
                <button class="accordion" id="botonAsociadas">Voces Asociadas: <span id="can_voces" class="cant"></span></button>
                <div id="panel_voces" class="panel">
                    <input type="text" id="letra" style="display: none;">  
                    <select id="lasVoces" style="display: none;" size="15"></select>	
                </div>
            </div>    
            
            <div id="acord_causas">
                <button class="accordion">Causas: <span id="can_causas" class="cant"></span></button>
                <div id="panel_causas" class="panel">
                    <div id="lasCausas"></div>                 	
                </div>
            </div> 
        
        </div><!-- class="sidebar-accordion" -->
        
        <div class="maneja_sidebar">
            <div id="b_open"><i class="fa-solid fa-arrow-right-from-bracket" style="color:#050B0E;"></i></div>
            <div id="b_close"><i class="fa-solid fa-arrow-right-from-bracket fa-rotate-180" style="color:#1076AB;"></i></div>
        </div>
    </div><!--class="sidebar"-->
    
    
<!-- class="main" -->   
    
    <div class="main">

<!-- class="buscador" -->   
        <div class="buscador">
            <div class="buscador_principal">
            	<button  id="verMas"><i class="ver_mas fas fa-plus"></i></button>
                <input type="text" placeholder="Voces - Tesauro" id="da_voz">
                <button id="borraTes"><i class="fa fa-close"></i></button>
        	</div><!--class="buscador_principal"-->        
        
            <div id="masBuscador" class="buscador-avanzado">            
                <div class="contenedor-columnas">
                    <div class="columna columna-izquierda">
                        <input type="date" id="da_fecha">
                        <button id="borraFec"><i class="fa fa-close"></i></button>
                    </div>
                    <div class="columna columna-derecha">
                        <input type="text" id="da_libre" placeholder="Libre">
                        <button id="borraLib"><i class="fa fa-close"></i></button>
                    </div>
                </div><!-- class="contenedor-columnas"-->
                
                <div class="contenedor-columnas">
                    <div class="columna columna-izquierda">
                        <input type="text" id="da_libro" placeholder="Libro" oninput="formatoLF(this)">
                        <input type="text" id="da_fojas" placeholder="Fojas" oninput="formatoLF(this)">
                        <button id="borraUbi" class="button is-white borra"><i class="fa fa-close"></i></button>
                    </div>
                    <div class="columna columna-derecha">
                        <input type="text" id="da_causa" placeholder="Expediente / Carátula">
                        <button id="borraCau" class="button is-white borra"><i class="fa fa-close"></i></button>
                        
                        <select id="da_compe">
                        <option value="">Competencia</option>
                        <option value="S1">Sala Primera</option>
                        <option value="S2">Sala Segunda</option>
                        <option value="ORI">Competencia Originaria</option>
                        </select>
                        <button id="borraComp"><i class="fa fa-close"></i></button>
                    </div>
                </div><!-- class="contenedor-columnas"-->
                
                <div class="fila-botonera">
                    <div class="botonera">
                        <button id="b_buscarMas" class="button">Buscar</button>
                        <button id="b_limpiarMas" class="button">Limpiar</button>
                    </div>
                </div><!-- class="fila-botonera"-->            
            </div><!--id="masBuscador"-->        
        </div><!-- class="buscador"	-->
<!-- Fin class="buscador" -->          

<!-- class="son_filtros" -->        
        <div class="son_filtros">
            <i class="fa-solid fa-trash-can" id="i_borraTodo"></i>
            
            <div class="row field is-grouped is-grouped-multiline">            
                <div class="control">
                    <div id="filtro_contenedor_juez" class="tags has-addons"></div>
                </div>
                
                <div class="control">
                    <div id="filtro_contenedor_fecha" class="tags has-addons"></div>
                </div> 
                
                <div class="control">
                    <div id="filtro_contenedor_ubicacion" class="tags has-addons"></div>
                </div> 
                
                <div class="control">
                    <div id="filtro_contenedor_causa" class="tags has-addons"></div>
                </div>
                
                <div class="control">
                    <div id="filtro_contenedor_competencia" class="tags has-addons"></div>
                </div>
                
                <div class="control">
                    <div id="filtro_contenedor_materia" class="tags has-addons"></div>
                </div>
                
                <div class="control">
                    <div id="filtro_contenedor_libre" class="tags has-addons"></div>
                </div>            
            </div><!--class="row field is-grouped is-grouped-multiline"-->
            
            <div id="filtro_contenedor_voces" class="row field is-grouped is-grouped-multiline"></div>
        
        </div><!-- class="son_filtros" --> 
<!-- Fin class="son_filtros" -->         
        
        <div id="menuVotos" class="hnav"></div>         
        
        <div id="navPagination" class="div_fijo"></div>    
        
        <div id="losSumarios"></div>
        
        <div id="sql"></div>       
        
    </div><!-- class="main" -->
<!-- Fin class="main" -->
</div><!--class="contenedor"-->


<!-- id="esModal" -->
<div id="esModal" class="modal">
    <div class="modal-content">   
        <div class="row"><div class="c100 der">
        	<span class="modal-cierra">&times;</span>    
        </div></div>
        <div id="modalTop" class="modal-top"></div>
        <div id="modalBody" class="modal-body"></div>
    </div>
</div>
<!-- Fin id="esModal" --> 

<script>
$(window).on('load', function() {
    $('#menu_consulta_avanzada').addClass('active');
});
</script>
</body>
</html>