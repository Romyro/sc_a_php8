<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8');
//include("../usuarios/funciones/sessions.php");
//print_r($_SESSION);
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>Básico Carga</title>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="css/base.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/formulario.css" rel="stylesheet">    
    <link href="css/year.css" rel="stylesheet">
    <link href="css/fallo.css" rel="stylesheet">
    <link href="css/sumarios.css" rel="stylesheet">
    <link href="css/minibus.css" rel="stylesheet">
<!--
    <link href="css/externo.css" rel="stylesheet">
    <link href="css/tesauro.css" rel="stylesheet">
-->
    <link href="css/jquery-ui.css" rel="stylesheet">
  
	<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="funciones/inicio.js"></script>
    <script src="funciones/year.js"></script>
    <script src="funciones/buscar.js"></script>
    <script src="funciones/fallos.js"></script>
    <script src="funciones/ini_fallo.js"></script>
    <script src="funciones/sumarios.js"></script>
    <script src="funciones/ini_sumarios.js"></script>
<!--
    <script src="funciones/cargar.js"></script>
    <script src="funciones/externo.js"></script>
    <script src="funciones/tesauro.js"></script>
-->

	<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script><!--Autocompletar jueces-->

<style>
.sJuez {
	width:13.2% !important;
	display: none;
}
</style>
</head>

<body id="esbody">


<div class="header">
    <a href="#default" class="logo">Jurisprudencia</a>
    <div class="header-right">
        <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php" target="_blank">Consultar</a>
        <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/neojurisp/jueces.php" target="_blank">Avanzado</a>
        <a class="active" href="https://wwwjuri.jus.mendoza.gov.ar/corte/interno/usuarios/perfil.php" target="_blank">
        	<i class="fa-solid fa-user"></i> <?php // echo $_SESSION['Jur[usuario]']; ?>
        </a>
        <a href="#" id="logoutBtn"><i class="fa-solid fa-right-from-bracket"></i> Salir</a>
    </div>
</div> 
   

<div class="pill-nav">
  <a id="neoF" href="javascript:void(0)">Nuevo Fallo </a>  
  <a id="buscadorcito" href="javascript:void(0)">Buscadorcito</a>  

</div>

<div class="main"> 
	<div class="caja_year">
        
        <div id="yearMenu" class="topnav"></div> 
        
        <div id="listadoYear">         	
        	<div class="row degrada_uno">
            	<div class="c90">
                	<h3><span id="year"></span> <span> - Fallos: </span> <span id="canLista"></span> </h3> 
                </div>               
                <div class="c10 cen">
                	<h3 id="cierraYear" class="close"><i class="fa-solid fa-xmark"></i></h3>
                </div>               
            </div>            

            <table id="yearLista">
                <thead> 
                    <tr id="yearFiltros"></tr>          
                    <tr>
                        <th class="t_fecha">
                            <a href="javascript:void(0)" id="fechA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                            Fecha 
                            <a href="javascript:void(0)" id="fechD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>
                        </th>
                        <th class="t_expte">
                            <a href="javascript:void(0)" id="cuijA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                            CUIJ 
                            <a href="javascript:void(0)" id="cuijD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>
                        </th>
                        <th class="t_car">
                            <a href="javascript:void(0)" id="caraA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                            Carátula
                            <a href="javascript:void(0)" id="caraD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>
                        </th>
                        <th class="t_num">
                            <a href="javascript:void(0)" id="sumaA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                            Sumarios
                            <a href="javascript:void(0)" id="sumaD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>
                        </th>
                    </tr>     
                </thead>            
                
                <tbody></tbody>           
            </table>        
        </div><!--id="listadoYear"-->
    
    </div><!--class="caja_year"-->




<!-- miniBuscador -->
    <div id="miniBuscador" class="caja_minibus">
        <div class="row">
            <div class="c33"><input type="date" id="busfecha"></div>        
            <div class="c33"><input type="text" id="busnumero" placeholder="Expediente"></div>
            <div class="c34"><input type="text" id="buscaratula" placeholder="Carátula"></div>
        </div>
        <div class="row">
            <div class="c100 cen">
                <button onClick="buscar()">Buscar</button>
                <button onClick="limpiaBus()">Limpiar</button>
            </div>
        </div>         
        <div id="canBus" class="cantidad"></div>    	
        <table id="miniBus">
            <thead> 
                <tr>                
                    <th class="t_fecha">Fecha </th>
                    <th class="t_expte">CUIJ</th>
                    <th class="t_car">Carátula</th>
                    <th class="t_num">Sumarios</th>
                </tr>     
            </thead>      
            <tbody></tbody>           
        </table> 
    </div> <!-- id="miniBuscador" -->
       
<!-- datosF -->  
    <div id="datosF" class="formulario"> 
            
       <div style="position:relative" >
            <div class="row">
                <div class="c05"></div>
                <div class="c90"><input type="text" id="numero" placeholder="CUIJ"></div>
                <div class="c05"><button class="btnx" data-borra="numero"><i class="fa fa-close"></i></button></div>
            </div>
            
            <div id="esAntes"></div>
       </div>    
        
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
            <div class="c90">
            	<select id="juez1" class="sJuez"></select>
                <select id="juez2" class="sJuez"></select>
            	<select id="juez3" class="sJuez"></select>
                <select id="juez4" class="sJuez"></select>
            	<select id="juez5" class="sJuez"></select>
                <select id="juez6" class="sJuez"></select>
                <select id="juez7" class="sJuez"></select>
            </div>
            <div class="c05"><button class="btnb" onClick="limpiarMagistrados()"><i class="fa fa-close"></i></button></div>
        </div>
        
        <div class="row">
            <div class="c05"></div>
            <div class="c90"><input type="text" id="web" placeholder="URL"></div>
            <div class="c05"><button class="btnx" data-borra="web"><i class="fa fa-close"></i></button></div>
        </div>
        <div class="row">
            <div class="c05 der"></div>
            <div class="c90"><span class="eti">Fallo: </span><span id="id_fallo"></span></div>
            <div class="c05"> </div>
        </div>
        
        <div class="row">
            <div class="c05"></div>            	
            <div class="c90 cen" id="botoneraF"></div>
            <div class="c05"></div>
        </div>        
    </div><!-- id="datosF""-->
 
    
    <div id="elFallo"></div>
    
    
<!--datosS   -->    
    <div id="datosS" class="formulario"> 
            
        <div class="row">
            <div class="c05"></div>            	
            <div class="c90"></div>
            <div class="c05"></div>
        </div>   
        
        <div class="row">
            <div class="c05"></div>            	
            <div class="c90">
                <select id="materia">
                    <option value="">Materia</option>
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
            </div>
            <div class="c05"><button class="btnx" data-borra="materia"><i class="fa fa-close"></i></button></div>
        </div> 
            
        <div class="row">
            <div class="c05"></div>            	
            <div class="c86"><input type="text" id="voz" placeholder="Voz / Tesauro"></div>
            <div class="c04"><button class="btnv" onClick="agregaV()"><i class="fas fa-check"></i></button></div>
            <div class="c05"><button class="btnx" data-borra="voz"><i class="fas fa-times"></i></button></div>
            <!--<div id="listadoV" class="c50">tttt</div>-->
            
        </div>    
            
        <div class="row">
            <div class="c05"></div>            	
            <div class="c90" id="lasVoces"></div>
            <div class="c05"></div>
        </div> 
            
        <div class="row">
            <div class="c05"></div>            	
            <div class="c90"><textarea id="texto" cols="10" rows="10" placeholder="Sumario"></textarea></div>
            <div class="c05"><button class="btnx" data-borra="texto"><i class="fas fa-times"></i></button></div>
        </div> 
            
        <div class="row">
            <div class="c05"></div>            	
            <div class="c90">            
                           
                <div class="cont_acordion">
                    <div id="acoVoto" class="row boton_acordion" onclick="togglePanel(this.id)">
                        <div class="c90">Tipos de Voto</div><div class="c10 signo cen">+</div>
                    </div>                
                    <div class="panel">  
                        
                        <div class="row">     
                            <div class="c95">
                        		<select id="tipoVotoS">
                                    <option value="" selected>Seleccionar...</option>
                                    <option value="preopinante">Preopinante</option> 
                                    <option value="disidente">Disidente</option>   
                                    <option value="ampliatorio">Ampliatorio</option>                 
                                    <option value="otrovoto">Por su Voto</option> 
                                </select>                                              
                            </div>
            				<div class="c05">
                                <button class="btnb" onClick="limpiaVotos()"><i class="fas fa-times"></i></button>                             	
                            </div>
                        </div>      
                        
                        <div id="eliigeVotante" class="row">         
                            <div class="c45">
                                <select id="sVotante"></select>
                            </div>
                            <div class="c45">
                                <!--<span>Adhiere</span>-->
                                <div id="sAdherente"></div>
                            </div>
                            <div class="c10"></div> 
                           
                            
                        </div>                                              
                        
                    </div> <!--class="panel"-->   
                </div><!--class="cont_acordion"-->
            
            </div> <!--class="c90"-->
            <div class="c05"></div>
        </div>         
                          
        <div class="row">
            <div class="c05"></div>            	
            <div class="c90"><span class="eti">Sumario: </span><span id="id_sumario" class="eti"></span></div>
            <div class="c05"></div>
        </div>  
        
        <div class="row">
            <div class="c05"></div>            	
            <div class="c90 cen" id="botoneraS"></div>
            <div class="c05"></div>
        </div>        
         
    </div><!-- id="datosS""-->
    
    <div id="losSumarios"></div>
    
</div><!--class="main"-->


<div id="esPie" class="footer">
<!--<p>Pie</p>-->
</div>

<script>
// Ocultar todos los paneles al inicio
var panels = document.querySelectorAll('.panel');
panels.forEach( function(panel) { panel.style.display = 'none'; });

// Función para alternar la visibilidad del panel y cambiar el símbolo del botón
function togglePanel(botonId) {
	var boton = document.getElementById(botonId);
	var panel = boton.nextElementSibling;

	// Alternar la visibilidad del panel
	panel.style.display = (panel.style.display === 'none' || panel.style.display === '') ? 'block' : 'none';
	
	// Cambiar el símbolo del botón según la visibilidad del panel
	var signo = boton.querySelector('.signo');
	signo.innerHTML = (panel.style.display === 'block') ? "-" : "+";

	// Ocultar los demás paneles
	panels.forEach(function(otherPanel) {
		if (otherPanel !== panel) { otherPanel.style.display = 'none'; }	
	});
}


</script> 
</body>
</html>