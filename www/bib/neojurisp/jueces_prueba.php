<?php
error_reporting(E_ALL);
//header('Location: https://wwwjuri.jus.mendoza.gov.ar/bib/neojurisp/ejemplo.php');
header('Content-Type: text/html; charset=UTF-8');
?>



<!DOCTYPE html>
<html lang="es">
<head>
	<title>Avanzado</title>
	
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" > 
  	
    
    <link href="css/grilla.css" rel="stylesheet">    
    <link href="css/jueces.css" rel="stylesheet">
    <link href="css/jueces_sidebar.css" rel="stylesheet">	
    <link href="css/jueces_accordion.css" rel="stylesheet">
    <link href="css/jueces_modal.css" rel="stylesheet">
    
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script> 
 	<script src="funciones/jueces.js"></script>
    <script src="funciones/jueces_sidebar.js"></script>

<style>

</style>
</head>

<body id="esbody">


<div id="esSidebar" class="sidebar">
   
    <div id="side_main"> 
                 
        <div id="acord_jueces">            
            <button class="accordion">Jueces <span id="can_jueces" class="cant"></span></button>
            <div id="panel_jueces" class="panel">
                <div id="losJueces"></div> 	
            </div>
        </div><!--id="acord_jueces"-->
        
        <div id="acord_materias">            
        	<button class="accordion">Materia/s: <span id="can_materias" class="cant"></span></button>
        	<div id="panel_materias" class="panel">
        		<div id="lasMaterias"></div> 	
        	</div>
        </div> 
            
        <div id="acord_asociadas">
            <button class="accordion" id="botonAsociadas">Voces Asociadas: <span id="can_voces" class="cant"></span></button>
            <div id="panel_voces" class="panel">
                <input type="text" id="letra">  
                <select id="lasVoces"></select>	
            </div>
        </div>     
            
        <div id="acord_causas">
            <button class="accordion">Causas: <span id="can_causas" class="cant"></span></button>
            <div id="panel_causas" class="panel">
               <div id="lasCausas"></div>	            	
            </div>
        </div>    
    
    </div><!--id="side_main"-->
   
</div><!--esSidebar-->



<div id="main">

   <!-- <div id="fijo">  -->
    	
        <div class="topnav"> 
        	<div class="row">
                <div class="c05 search-container izq">
                    <i class="fa-solid fa-caret-right" id="b_open" onclick="openNav()"></i>
                    <i class="fa-solid fa-caret-left" id="b_close" onclick="closeNav()"></i>
                </div>
                
                <div class="c95 search-container">
                    <i id="verMas" class="fas fa-plus"></i>
                    <input type="text" placeholder="Voces - Tesauro" id="da_voz">
                    <button id="borraTes"><i class="fa fa-close"></i></button>         
                </div>  
           
            
            </div> 
                    
            <div id="masBuscador"> 
                        
                <div class="row">            
                    <div class="c22"><input type="date" id="da_fecha"></div>
                    <div class="c03 izq"><button id="borraFec"><i class="fa fa-close"></i></button></div> 
                    
                    <div class="c72"><input type="text" id="da_libre" placeholder="Libre"></div>
                    <div class="c03"><button id="borraLib"><i class="fa fa-close"></i></button></div>                             
                </div>       
                
                <div class="row">
            		<div class="c22">
                        <input type="text" id="da_libro" placeholder="Libro" oninput="formatoLF(this)">
                        <input type="text" id="da_fojas" placeholder="Fojas" oninput="formatoLF(this)">
                    </div>
                    <div class="c03 izq"><button id="borraUbi"><i class="fa fa-close"></i></button></div> 
                                        
                    <div class="c36"><input type="text" id="da_causa" placeholder="Expediente / Carátula"></div>
                    <div class="c03"><button id="borraCau"><i class="fa fa-close"></i></button></div>  
                    
                    <div class="c33">
                    	<select id="da_compe">
                            <option value="">Competencia</option>
                            <option value="S1">Sala Primera</option>
                            <option value="S2">Sala Segunda</option>
                            <option value="ORI">Competencia Originaria</option>
                        </select>
                    </div>
                    <div class="c03"><button id="borraComp"><i class="fa fa-close"></i></button></div>                    
                </div>
                
                <div class="row">
                	<div class="c100 cen">
                    	<button id="b_buscarMas">Buscar</button>
                        <button id="b_limpiarMas">Limpiar</button>
                    </div>
                </div>         
            </div><!--id="masBuscador"-->
            
             
            
            
            
    	</div><!--class="topnav"-->
       
       
               
        <div id="fijo_datos">
                
            <div id="menuVotos" class="hnav"></div>
            
            <div class="row datos_filtros">
            	<div class="c90"> 
                	<span id="elJuez"></span>
                    <span id="laMateria"></span> 
                    <span id="laFecha"></span>
                    <span id="laUbica"></span>
                    <span id="elCuij"></span>
                    <span id="laComp"></span>
                    <span id="laLibre"></span>              	
                	<div id="laAsociada"></div>
                </div>
                <div class="c10">x</div>
            </div>
            
          
            
            <div id="navPagination"></div>
        </div><!--id="fijo_datos"--> 
       
    
   

    
    <div id="losSumarios"></div>
    
    <div id="sql"></div>      
        
</div><!--id="main"-->


<!-- The Modal -->
<div id="esModal" class="modal">
    <!-- Modal content -->
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div id="modalTop" class="modal-top"></div>
        <div id="modalBody" class="modal-body"></div>
    </div>
</div><!--id="esModal" --> 

    
<script>

</script>
  
</body>
</html>