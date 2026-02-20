<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
session_regenerate_id(true); // 🔄 Genera un nuevo ID y elimina el anterior para mayor seguridad
header('Content-Type: text/html; charset=UTF-8');
include("../carga_sc/funciones/sessions.php");
if ( isset($_SESSION['SC[nivel]']) && $_SESSION['SC[nivel]'] >= "60" ){}
else {
		header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/index_sc.php");
		exit;
		echo "NO tiene permisos para esta página será redirigido";
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>BD Externa</title>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">    
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
	<script src="https://code.jquery.com/jquery-3.6.0.js"></script>

	
	<link href="css/base.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/formulario.css" rel="stylesheet">
    
    
   <!--
    <link href="css/formulario.css" rel="stylesheet">
   -->    
    <link href="../carga_sc/css/header.css" rel="stylesheet">
    <script src="../carga_sc/funciones/header.js"></script>
    

    <script src="funciones/inicio.js"></script>
    
    <link href="css/listar.css" rel="stylesheet">
    <script src="funciones/listar.js"></script>
    
    
    <link href="css/minibus.css" rel="stylesheet">
    <script src="funciones/minibus.js"></script>
    	
    <link href="css/year.css" rel="stylesheet">     
	<script src="funciones/year.js" defer></script>
        
    <script src="funciones/buscar.js"></script>  
    
    <link href="css/fallo.css" rel="stylesheet">  
    <script src="funciones/fallos.js" defer></script>	   
    <script src="funciones/fallos_datos.js"></script>	
    <script src="funciones/jueces.js"></script>
         
    <link href="css/sumarios.css" rel="stylesheet">
    <script src="funciones/sumarios.js" defer></script>
    <script src="funciones/sumarios_datos.js" defer></script>
    
    <link href="css/tesauro.css" rel="stylesheet">
    <script src="funciones/tesauro.js"></script>
            
    <script src="funciones/externo.js"></script> 

	<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
    
    <link href="css/scroll.css" rel="stylesheet">
    
    <link href="css/notas.css" rel="stylesheet">
    <script src="funciones/notas.js"></script>
    
<style>


</style>
</head>

<body id="esbody">
<?php // print_r($_SESSION); ?>

<!--<button id="open-modal">Abrir Notas</button>-->
<!-- Modal Box con contenedor de post-it -->
<div id="notepad-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <div id="notepad" class="post-it-container"></div> <!-- Contenedor de post-it dentro del modal -->
        
        <div id="nota-datos">
            <input type="text" id="nota-titulo" placeholder="Título de la nota" maxlength="51">
            <p id="char-warning" style="color: red; display: none;">Máximo 50 caracteres permitidos.</p>
    
            <textarea id="nota-nueva" maxlength="255" placeholder="Escribe tu nota aquí..."></textarea>
            <p id="char-count">255 caracteres restantes</p>
            <button id="nota-agregar">Añadir Nota</button>
        </div>
    </div>
</div>



<div class="botones-scroll">
    <button id="scrollUp" title="Subir"><i class="fa-solid fa-arrow-up-from-bracket"></i>  <span>Subir</span></button>
    <!--<button id="scrollNeoS" title="Nuevo Sumario"><i class="fa-solid fa-file-lines"></i> <span>Neo Sum</span></button>-->
    <button id="scrollDown" title="Bajar"><i class="fa-solid fa-arrow-up-from-bracket fa-rotate-180"></i> <span>Bajar</span></button>
</div>

<div class="controls-bar">    
    <div id="menu_ppal" class="primary-actions">
        <!--<button id="neoF"><i class="fa-solid fa-file-signature"></i>Nuevo Fallo</button>-->
        <button id="ver_mini_bus"><i class="fa-solid fa-magnifying-glass"></i>Buscar</button>       
    </div>        
    <div id="yearMenu" class="year-selector"></div>         
</div><!--class="controls-bar"-->
    
   
<div class="main">
    
    
    
    <div id="miniBuscador" class="caja_minibus">
        <i class="fa-solid fa-xmark cerrarIcono"></i>
        <h2>Buscar</h2>        
        <div class="datos_minibus">           
            <div class="row">
                <div class="c33"><input type="date" id="busfecha"></div>        
                <div class="c33"><input type="text" id="busnumero" placeholder="Expediente"></div>
                <div class="c34"><input type="text" id="buscaratula" placeholder="Carátula"></div>
            </div>
            <div class="row">
                <div class="c100 cen">
                    <button id="boton_buscar_mini">Buscar</button>
                    <button id="boton_limpiar_mini">Limpiar</button>
                </div>
            </div>         
        </div>
        <div id="canBus" class="cantidad"></div>    	
        
    </div><!-- id="miniBuscador" -->
    
    
    <div id="lista-causas"></div>
    
        
<!--datosF  -->      
    <div id="datosF">
    	<h2>Fallo</h2>
    	<div class="row">
        	<div class="c05"></div>
            <div class="c45">
                <select id="competencia">
                    <option value="">Competencia...</option>
                    <option value="ORI">Originaria</option>
                    <option value="EXT">Extraordinaria</option>
                    <option value="S1">Sala Primera</option>
                    <option value="S2">Sala Segunda</option>
                </select>
            </div>
            <div class="c45">
                <select id="tipo">
                    <option value="">Tipo de Resolución...</option>
                    <option value="A">Auto</option>
                    <option value="S">Sentencia</option>
                    <option value="P">Plenario</option>
                    <option value="CP">Corte en Pleno</option>
                </select>
            </div>
            <div class="c05">
            	<button class="btnx" data-borra="competencia,tipo"><i class="fa fa-close"></i></button>
            </div>
        </div>
        
        <!--<div style="position:relative">-->
            <div class="row">
                <div class="c05"></div>
                <div class="c90"><input type="text" id="numero" placeholder="CUIJ"></div>
                <div class="c05"><button class="btnx" data-borra="numero"><i class="fa fa-close"></i></button></div>
            </div>
            <div class="row">
                <div class="c05"></div>
                <div class="c90" id="esAntes"></div>
                <div class="c05"></div>            
            </div>
            
    	<!--</div>-->
                
        
        <div class="row">
            <div class="c05"></div>
            <div class="c90"><input type="date" id="fecha"></div>
            <div class="c05"><button class="btnx" data-borra="fecha"><i class="fa fa-close"></i></button></div>
        </div>
        
        <div class="row">
            <div class="c05"></div>
            <div class="c90"><textarea id="caratula" placeholder="Carátula" style="height:100px"></textarea></div>
            <div class="c05"><button class="btnx" data-borra="caratula"><i class="fa fa-close"></i></button></div>
        </div>
        
        <div class="row">
            <div class="c05"></div>
            <div class="c90" id="datos_jueces"></div>
            <div class="c05">
            	<button class="btnb" onclick="jueces_borrar()"><i class="fa fa-close"></i></button>                
			</div>
        </div>
        
        <div class="row">
            <div class="c05"></div>
            <div class="c45">            	
                <input type="text" id="libro" placeholder="Libro" oninput="formatoLF(this)">
            </div>
            <div class="c45">
                <input type="text" id="fojas" placeholder="Fojas" oninput="formatoLF(this)">
            </div>
            <!--<div class="c30"><div id="ubicacion"></div></div>-->
            <div class="c05"><button class="btnx" data-borra="libro,fojas"><i class="fa fa-close"></i></button></div>
        </div>
        
        <div class="row">
            <div class="c05"></div>
            <div class="c90"><input type="text" id="web" placeholder="URL"></div>
            <div class="c05"><button class="btnx" data-borra="web"><i class="fa fa-close"></i></button></div>
        </div>
        <div class="row">
            <div class="c05 der"></div>
            <div class="c90">
            	<span class="eti">Fallo en sc_fallos: </span><span id="id_fallo"></span> 
                <span class="eti"> - en cor_fallos: </span><span id="cor_fallo"></span></div>
            <div class="c05"> </div>
        </div>
        
        <div class="row">
            <div class="c05"></div>            	
            <div class="c90 cen"><div id="botoneraF"></div></div>
            <div class="c05"></div>
        </div>        
        
        
    </div><!-- id="datosF" -->
    
    
    <div id="elFallo"></div>
    
<!--datosS -->    

	<div id="datosS"> 
    	<div id="panelIzquierdo">          
        	<div class="titulo">Sumario</div>
            <span>Materia</span>
            <select id="sMateria">
            	<option value="">Seleccionar Materia</option>
                <option value="DERECHO ADMINISTRATIVO">Derecho Administrativo</option>
                <option value="DERECHO AMBIENTAL">Derecho Ambiental</option>
                <option value="DERECHO CIVIL">Derecho Civil</option>
                <option value="DERECHO COMERCIAL">Derecho Comercial</option>
                <option value="DERECHO CONSTITUCIONAL">Derecho Constitucional</option>
                <option value="DERECHO DE LA SEGURIDAD SOCIAL">Derecho de la Seguridad Social</option>
                <option value="DERECHO DEL TRABAJO">Derecho del Trabajo</option>
                <option value="DERECHO MINERO">Derecho Minero</option>
                <option value="DERECHO PENAL">Derecho Penal</option>
                <option value="DERECHO PROCESAL ADMINISTRATIVO">Derecho Procesal Administrativo</option>
                <option value="DERECHO PROCESAL AMBIENTAL">Derecho Procesal Ambiental</option>
                <option value="DERECHO PROCESAL CIVIL">Derecho Procesal Civil</option>
                <option value="DERECHO PROCESAL COMERCIAL">Derecho Procesal Comercial</option>
                <option value="DERECHO PROCESAL CONSTITUCIONAL">Derecho Procesal Constitucional</option>
                <option value="DERECHO PROCESAL LABORAL">Derecho Procesal Laboral</option>
                <option value="DERECHO PROCESAL MINERO">Derecho Procesal Minero</option>
                <option value="DERECHO PROCESAL PENAL">Derecho Procesal Penal</option>
                <option value="DERECHO PROCESAL TRIBUTARIO">Derecho Procesal Tributario</option>
                <option value="DERECHO TRIBUTARIO">Derecho Tributario</option>		
            </select>
            
            <div id="lasVoces"></div>

            <div id="contenedor-botones-enlace"><span>Texto</span>
            	<button id="agregarEnlace" title="Agregar Enlace"><i class="fa-solid fa-link"></i></button>
            	<button id="editarEnlaceExistente" title="Editar Enlace" disabled><i class="fa-solid fa-crop"></i></button>
            	<button id="borrarEnlaceExistente" title="Eliminar Enlace" disabled><i class="fa-solid fa-link-slash"></i></button>
            </div>
            <div id="texto" contenteditable="true"></div>
            
            
            <div id="esIdem"></div>

			<div id="accordion">
            	<h3>Idems</h3>
                <div>
                	
                    <div class="form-container">
                        <input type="text" id="m_libro" placeholder="Libro" oninput="formatoLF(this)" onkeypress="saltar(event, 'm_fojas')">
                        <input type="text" id="m_fojas" placeholder="Fojas" oninput="formatoLF(this)" onkeypress="saltar(event, 'm_expte')">
                        <input type="text" id="m_expte" placeholder="Expediente" onkeydown="validaMExpte(event)" onkeypress="return soloNumerosGuiones(event)" onpaste="eliminarEspacios(this)" >
                        <div class="buttons-container">
                            <button onClick="mantieneFS()">Buscar</button>
                            <button onClick="limpiar_mantiene()">Borrar</button>
                        </div>                        
                    </div>    
                    
                    <div id="esMantiene"></div>
                    
                </div>
                
                <h3>Votos</h3>
                <div>
                    <select id="tipoVotoS">
                        <option value="unanime" selected>Unánime</option>
                        <option value="preopinante">Preopinante</option> 
                        <option value="disidente">Disidente</option>   
                        <option value="ampliatorio">Ampliatorio</option>                 
                        <option value="otrovoto">Por su Voto</option> 
                    </select>  
                    
                    <div id="vPreopinante" class="row">                    
                    	<div class="c50" style="padding:10px 10px 0 0;">
                        	<span>Juez</span><select id="sPreopinante"></select>
                        </div>
                    	<div class="c50" style="padding:10px 0 0 10px;">
                    		<span>Adhiere al Preopinange</span>
                    		<div id="sAdhiereV"></div>
                    	</div>
                    </div> 
                                        
                    <div id="vDisidente" class="row">
                        <div class="c50" style="padding:10px 10px 0 0;">
                        	<span>Juez</span><select id="sDisidente"></select>
                        </div>
                        <div class="c50" style="padding:10px 0 0 10px;">
                            <span>Adhiere a Disidente</span>
                            <div id="sAdhiereD"></div>
                        </div>
                    </div>                                   
                    
                    <div id="vAmpliatorio" class="row">
                        <div class="c50" style="padding:10px 10px 0 0;">
                        	<span>Juez</span>
                        	<select id="sAmpliatorio"></select>
                        </div>                                       
                        <div class="c50" style="padding:10px 0 0 10px;">
                        	<span>Adhiere a Ampliatorio</span>
                       		<div id="sAdhiereA"></div>
                        </div>
                    </div>
                    
                    <div id="vPorsuvoto" class="row">
                        <div class="c50" style="padding:10px 10px 0 0;">
                            <span>Juez</span>
                            <select id="sOtrovoto"></select>
                        </div>                                       
                        <div class="c50" style="padding:10px 0 0 10px;">
                            <span>Adhiere</span>
                            <div id="sAdhiereO"></div>
                        </div>
                    </div>
                    
                </div>
                                
            </div><!-- id="accordion"-->
            
            <div style="padding:10px 0">
            	<span class="eti">Sumario: </span><span id="id_sumario" class="eti"></span>
            </div> 
            
            <div id="botoneraS"></div>          
        
        </div> <!--id="panelIzquierdo"-->
        
        
        <div id="panelDerecho" class="collapsed">
        	<div id="togglePanel"><i class="fa-solid fa-book"></i>Tesauro</div>
            <div class="buscador_tesauro">
            	<select name="sMetodo" id="sMetodo">
                	<option value="1">Que Contenga...</option>
                	<option value="2">Que Comience con...</option>
                	<option value="3">Que Sea Igual a...</option>
            	</select>  
            	<input type="text" id="voz" placeholder="Voz / Tesauro" oninput="buscaVoz()" >
            	<div id="listadoV"></div>
            </div>
        </div> <!--id="panelDerecho"-->
    
    </div><!--id="datosS"-->
<!-- Fin datosS -->       
    
         
	<div id="losSumarios"></div>
    
</div><!-- class="main"-->


<div class="footer"></div>

<script>
$(window).on('load', function() {
   // $('#menu_carga_interna').addClass('active');
	
	// Ocultar todos los paneles al inicio
	$("header").css("background-color","#264441");
});


function togglePanel(botonId) {alert(botonId);
	
}




</script> 
</body>
</html>