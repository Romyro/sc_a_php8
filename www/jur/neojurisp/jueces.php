<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>Avanzado</title>
	
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" > 
  	
    <!-- https://versions.bulma.io/0.5.1/documentation/elements/tag/ -->
    <link href="css/bulma-docs.css" rel="stylesheet">    
     
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/jueces.css" rel="stylesheet">	
    <link href="css/jueces_sidebar.css" rel="stylesheet">
    <link href="css/jueces_accordion.css" rel="stylesheet">
    <link href="css/jueces_filtros.css" rel="stylesheet">
    <link href="css/jueces_paginador.css" rel="stylesheet">
    <link href="css/jueces_modal.css" rel="stylesheet">
    <link href="css/jueces_movil.css" rel="stylesheet">
     
    <!--
    -->    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script> 
	<script src="funciones/jueces.js"></script>
 	<script src="funciones/jueces_sidebar.js"></script>
 	<script src="funciones/jueces_accordion.js"></script>
    <script src="funciones/jueces_filtros.js"></script>
	

<style>
html{
	overflow:auto;
}

#losSumarios{ 
	max-height: 60vh !important; 
	overflow: auto;
}


</style>
</head>

<body id="esbody">
<!--<button style="background-color:#F3F4F6; width:40px; height:40px;"><i class="fa-solid fa-arrow-right-from-bracket fa-rotate-180"></i></button> -->
   
<div class="sidebar">
	<div id="acord_jueces">
    	<button class="accordion active">Jueces <span id="can_jueces" class="cant"></span></button>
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
</div><!--class="sidebar"-->


<div class="maneja_sidebar"> 
    <div id="b_open" onclick="openNav()"><i class="fa-solid fa-arrow-right-from-bracket" style="color:#050B0E;"></i></div>
    <div id="b_close" onclick="closeNav()"><i class="fa-solid fa-arrow-right-from-bracket fa-rotate-180" style="color: #1076AB;"></i></div>
</div>


<div class="main">
<div class="prueba">	
    <div class="buscador">
    
    	<div class="row buscador_principal">
        	<div class="c05 der">
            	<i id="verMas" class="fas fa-plus ver_mas"></i>
            </div>
            <div class="c91">
            	<input type="text" placeholder="Voces - Tesauro" id="da_voz">
            </div>
            <div class="c04">
            	<button id="borraTes" class="button is-white"><i class="fa fa-close"></i></button>
            </div>
        </div>
  
        <div id="masBuscador">         
                  
            <div class="row">         	
                <div class="c05">&nbsp;</div>                                        
                <div class="c22"><input type="date" id="da_fecha"></div>
                <div class="c04 cen"><button id="borraFec" class="button is-white borra"><i class="fa fa-close"></i></button></div>             
                <div class="c01">&nbsp;</div>        
                <div class="c62"><input type="text" id="da_libre" placeholder="Libre"></div>
                <div class="c06">
                    <button id="borraLib" class="button is-white borra"><i class="fa fa-close"></i></button>
                </div>
            </div>       
            
            <div class="row">            
                <div class="c05">&nbsp;</div>
                <div class="c11">
                    <input type="text" id="da_libro" placeholder="Libro" oninput="formatoLF(this)">
                </div>
                <div class="c11">
                    <input type="text" id="da_fojas" placeholder="Fojas" oninput="formatoLF(this)">
                </div>
                <div class="c04 cen"><button id="borraUbi" class="button is-white borra"><i class="fa fa-close"></i></button></div>             
                <div class="c01">&nbsp;</div>                  
                <div class="c29"><input type="text" id="da_causa" placeholder="Expediente / Carátula"></div>
                <div class="c04"><button id="borraCau" class="button is-white borra"><i class="fa fa-close"></i></button></div>              
                <div class="c01">&nbsp;</div>        
                <div class="c28">
                    <select id="da_compe">
                        <option value="">Competencia</option>
                        <option value="S1">Sala Primera</option>
                        <option value="S2">Sala Segunda</option>
                        <option value="ORI">Competencia Originaria</option>
                    </select>
                </div>
                <div class="c06"><button id="borraComp" class="button is-white borra"><i class="fa fa-close"></i></button></div>                                
            </div>
            
            <div class="row">
                <div class="c05"></div>
                <div class="c92 cen botonera">
                    <button id="b_buscarMas" class="button">Buscar</button>
                    <button id="b_limpiarMas" class="button">Limpiar</button>
                </div>
                <div class="c03"></div>
            </div>         
        </div><!--id="masBuscador"-->  
    
    </div><!--class="buscador"--> 
    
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
                    
        </div>
        
        <div  id="filtro_contenedor_voces" class="row field is-grouped is-grouped-multiline"></div>
        
               
    </div><!-- class="son_filtros"-->  
</div>    
    <div id="menuVotos" class="hnav"></div>  
    
               
    <div id="navPagination" class="div_fijo"></div>    
    <div id="losSumarios"></div>
    
    <div id="sql"></div>      
</div><!--class="main"-->


<!-- The Modal -->
<div id="esModal" class="modal">
    <div class="modal-content">   
        <div class="row"><div class="c100 der">
        	<span class="modal-cierra">&times;</span>    
        </div></div>
        <div id="modalTop" class="modal-top"></div>
        <div id="modalBody" class="modal-body"></div>
    </div>
</div><!--id="esModal" --> 

</body>
</html>