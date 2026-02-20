<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
//header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/administrar/subir.php");
//exit;
header('Content-Type: text/html; charset=UTF-8');
include("../usuarios/funciones/sessions.php");
//print_r($_SESSION);
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>CARGA</title>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    
    
    <link href="css/base.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/lateral.css" rel="stylesheet">
    <link href="css/year.css" rel="stylesheet">
    <link href="css/formulario.css" rel="stylesheet">
    <link href="css/fallo.css" rel="stylesheet">
    <link href="css/sumarios.css" rel="stylesheet">
    <link href="css/externo.css" rel="stylesheet">
    <link href="css/tesauro.css" rel="stylesheet">
    <link href="css/minibus.css" rel="stylesheet">
    <link href="css/jquery-ui.css" rel="stylesheet">
    
	<!--<script src="https://code.jquery.com/jquery-3.6.0.js"></script>-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script> 
    
	<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <script src="funciones/inicio.js"></script>
    <script src="funciones/year.js"></script>
    <script src="funciones/fallos.js"></script>
    <script src="funciones/cargar.js"></script>
    <script src="funciones/buscar.js"></script>
    <script src="funciones/externo.js"></script>
    <script src="funciones/tesauro.js"></script>
    <script src="funciones/sumarios.js"></script>
    <!--<script src="funciones/abreviaturas.js"></script>-->


<style>
</style>
</head>

<body id="esbody">

<div id="esLateral">
  <button id="scrollToTopBtn">Subir</button>
  <button id="bderechaNeoS">Nuevo Sumario</button>
  <button id="scrollToBottomBtn">Bajar</button>
  <button id="contact">Contact</button>  
</div>
<!--  
<div class="lateral_bar">    
    <button id="go-to-start" onclick="goToPosition(0)" disabled><i class="fa-solid fa-angles-up"></i></button>
    <button id="scroll-to-top" onclick="scrollPage(-1)" disabled><i class="fa-solid fa-angle-up"></i></button>
    <button id="scroll-to-bottom" onclick="scrollPage(1)" disabled><i class="fa-solid fa-angle-down"></i></button>
    <button id="go-to-end" onclick="goToEnd()" disabled><i class="fa-solid fa-angles-down"></i></button>  
</div>

-->
<div class="header">
    <a href="#default" class="logo">Jurisprudencia</a>
    <div class="header-right">
        <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php" target="_blank">Consultar</a>
        <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/neojurisp/jueces.php" target="_blank">Avanzado</a>
        <a class="active" href="https://wwwjuri.jus.mendoza.gov.ar/jur/interno/usuarios/perfil.php"><i class="fa-solid fa-user"></i> <?php echo $_SESSION['Jur[usuario]']; ?></a>
        <a href="#" id="logoutBtn"><i class="fa-solid fa-right-from-bracket"></i> Salir</a>
    </div>
</div> 
   

<div class="pill-nav">
  <a id="neoF" href="javascript:void(0)">Nuevo Fallo </a>
  <a id="buscadorcito" href="javascript:void(0)">Buscadorcito</a>
</div>

<div class="main" onresize="handleResize()"> 
        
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
                  <th>
                    <a href="javascript:void(0)" id="compA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                    <span title="Competencia">Competen.</span>
                    <a href="javascript:void(0)" id="compD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>                </th>
                <th>
                  <a href="javascript:void(0)" id="tipoA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                  Tipo
                  <a href="javascript:void(0)" id="tipoD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>
                </th>
                <th>
                  <a href="javascript:void(0)" id="fechA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                  Fecha 
                  <a href="javascript:void(0)" id="fechD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>
                </th>
                <th>
                  <a href="javascript:void(0)" id="cuijA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                  CUIJ 
                  <a href="javascript:void(0)" id="cuijD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>
                </th>
                <th class="t_car">
                  <a href="javascript:void(0)" id="caraA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                  Carátula
                  <a href="javascript:void(0)" id="caraD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>
                </th>
                <td class="tdnum">
                  <a href="javascript:void(0)" id="sumaA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                  <span title="Cantidad de Sumarios">Cs</span>
                  <a href="javascript:void(0)" id="sumaD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>
                </td>
                <td class="tdnum">
                  <a href="javascript:void(0)" id="subiA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                  <span title="Sumarios subidos a sitio externo" >Su</span>
                  <a href="javascript:void(0)" id="subiD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>
                </td>
                <td class="tdnum">
                  <a href="javascript:void(0)" id="difeA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                  <span title="Sumarios no subidos">Ns</span>
                  <a href="javascript:void(0)" id="difeD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>
                </td>
                <td class="tdnum">
                  <a href="javascript:void(0)" id="altaA" class="accion-btn"><i class="fa-regular fa-square-caret-up"></i></a>
                  <span class="eti" title="Fecha Creado">Fec</span>
                  <a href="javascript:void(0)" id="altaD" class="accion-btn"><i class="fa-regular fa-square-caret-down"></i></a>
                </td>
              </tr>     
            </thead>            

            <tbody></tbody>           
          </table>        
        </div><!--id="listadoYear"-->
    </div><!--class="caja_year"-->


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
                <th class="t_competencia"><span title="Competencia">Competencia</span></th>
                <th class="t_tipo">Tipo</th>
                <th class="t_fecha">Fecha </th>
                <th class="t_expte">CUIJ</th>
                <th class="t_car">Carátula</th>
                <th class="tdnum"><span title="Cantidad de Sumarios">Cs</span></td>
                <th class="tdnum"><span title="Sumarios subidos a sitio externo" >Su</span></td>
                <th class="tdnum"><span title="Sumarios no subidos">Ns</span></td>
                <th class="t_fecha"><span title="Fecha Creado">Fec</span></td>
          </tr>     
        </thead>      
        <tbody></tbody>           
      </table> 
    </div><!-- id="miniBuscador" -->
   
    
<!--datosF  -->      
    <div id="datosF" class="formulario">        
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
            <div class="c05"><button class="btnx" data-borra="competencia,tipo"><i class="fa fa-close"></i></button></div>
        </div>
        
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
            <div class="c90 ui-widget"><input type="text" id="magistrados" placeholder="Magistrados"></div>
            <div class="c05"><button class="btnx" data-borra="magistrados"><i class="fa fa-close"></i></button></div>
        </div>
        
        <div class="row">
            <div class="c05"></div>
            <div class="c30">
            	<!--<input type="number" id="libro" placeholder="Libro" maxlength="4" min="100" max="1000">-->
                <input type="text" id="libro" placeholder="Libro" oninput="formatoLF(this)">
            </div>
            <div class="c30">
            	<!--<input type="number" id="fojas" placeholder="Fojas" maxlength="4" min="1" max="500">-->
                <input type="text" id="fojas" placeholder="Fojas" oninput="formatoLF(this)">
            </div>
            <div class="c30"><div id="ubicacion"></div></div>
            <div class="c05"><button class="btnx" data-borra="libro,fojas,ubicacion"><i class="fa fa-close"></i></button></div>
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
    
    
<!--datosS -->      
    <div id="datosS" class="row caja_sum">            
        <div id="Izq" class="c50">
        	
            <div class="row">
            	<div class="c100"><span class="eti">Materia</span></div>
            </div>
        	
            <select id="materia">
            	<option value="">Seleccionar</option>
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
           
            <textarea id="texto" cols="10" rows="10" placeholder="Sumario"></textarea>
            
            <div id="esIdem">
            	<div id="dato_idem"></div>
            	<span id="mfallo"></span> <span id="msumario"></span> <span id="mfecha"></span>
            </div>


			<div class="cont_acordion">
            	<div id="acoIdem" class="row boton_acordion" onclick="togglePanel(this.id)">
                	<div class="c90">Idem/s</div><div class="c10 signo cen">+</div>
                </div>                
                <div class="panel">
                	<div class="row">
                    	<!--<div class="c25">
                        	<select id="m_tipo">
                            	<option value="S">LS</option>
                            	<option value="A">LA</option>                                
                            </select>
                        </div>-->
                    	<div class="c33">
                        	<input type="text" id="m_libro" placeholder="Libro" oninput="formatoLF(this)" onkeypress="saltar(event, 'm_fojas')"></div>
                      	<div class="c33">
                			<input type="text" id="m_fojas" placeholder="Fojas" oninput="formatoLF(this)" onkeypress="saltar(event, 'm_expte')"></div> 
                        <div class="c34">
                    		<input type="text" id="m_expte" placeholder="Expediente" onkeydown="validaMExpte(event)" onkeypress="return soloNumerosGuiones(event)" onpaste="eliminarEspacios(this)" ></div>                   
                    </div>                    
                    <div class="row">
                    	<div class="c100 cen"><button onClick="mantieneFS()">Buscar</button></div>
                    </div>                    
                    <div id="esMantiene"></div>                  
                </div> <!--class="panel"-->   
            </div><!--class="cont_acordion"-->
           

               
			<div class="cont_acordion">
            	<div id="acoVoto" class="row boton_acordion" onclick="togglePanel(this.id)">
                	<div class="c90">Tipos de Voto</div><div class="c10 signo cen">+</div>
                </div>                
                <div class="panel">  
                    <div class="row">
                        <div class="c100">
                            <select id="tipoVotoS">
                                <option value="unanime" selected>Unánime</option>
                                <option value="preopinante">Preopinante</option> 
                                <!--<option value="minoria">Preopinante en Minoría</option>-->
                                <option value="disidente">Disidente</option>   
                                <option value="ampliatorio">Ampliatorio</option>                 
                                <option value="otrovoto">Por su Voto</option> 
                            </select>                    
                        </div>
                    </div>      
                    
                    <div id="vPreopinante" class="row">                    
                		<div class="c50"><span>Juez</span><select id="sPreopinante"></select></div>
                        <div class="c50">
                            <span>Adhiere al Preopinange</span>
                            <div id="sAdhiereV"></div>
                        </div>
                    </div> 
                    
                    
                    <div id="vDisidente" class="row">
                    	<div class="c50"><span>Juez</span><select id="sDisidente"></select></div>
                        <div class="c50">
                    		<span>Adhiere a Disidente</span>
                           <div id="sAdhiereD"></div>
                        </div>
                    </div>        
                
                	
                
                <div id="vAmpliatorio" class="row">
                	<div class="c50">
                    	<span>Juez</span>
                        <select id="sAmpliatorio"></select>
                    </div>                                       
                    <div class="c50">
                    	<span>Adhiere a Ampliatorio</span>
                        <div id="sAdhiereA"></div>
                	</div>
                </div>
                
                
                <div id="vPorsuvoto" class="row">
                	<div class="c50">
                    	<span>Juez</span>
                        <select id="sOtrovoto"></select>
                    </div>                                       
                    <div class="c50">
                    	<span>Adhiere</span>
                        <div id="sAdhiereO"></div>
                    </div>
                </div>
                
                
                </div> <!--class="panel"-->   
            </div><!--class="cont_acordion"-->

            

			<div class="cont_acordion">
            	<div id="acoNormas" class="row boton_acordion" onclick="togglePanel(this.id)">
                	<div class="c90">Normativa</div><div class="c10 signo cen">+</div>
                </div>                
                <div class="panel">       
                </div> <!--class="panel"-->   
            </div><!--class="cont_acordion"-->          

            <span class="eti">Sumario: </span><span id="id_sumario" class="eti"></span>
            
            
        
            <div class="row">
                <div class="c05"></div>            	
                <div class="c90 cen" id="botoneraS"></div>
                <div class="c05"></div>
            </div>        
            
           <!--<input type="button" value="Grabar" id="babmS" onclick="datosS();">	-->
        </div><!--id="Izq" -->
            
            
        <div id="Der" class="c50">
            
            <div id="abrecierra" class="row">            
                <div class="c80"><span class="eti">Tesauro</span></div>
                <div class="c20 der">
                    <span id="abrir"><i class="fa-solid fa-square-caret-left"></i></span>
                    <span id="cerrar"><i class="fa-solid fa-square-caret-right"></i></span>
                </div>
            </div>
        
            <div class="row">
                <div class="c100">
                    <select name="sMetodo" id="sMetodo">
                    <option value="1">Que Contenga...</option>
                    <option value="2">Que Comience con...</option>
                    <option value="3">Que Sea Igual a...</option>
                    </select>
                </div>                    
            </div>             
             
            <div class="row">
                <div class="c100">
                	<input type="text" id="voz" placeholder="Voz / Tesauro" oninput="buscaVoz()" >
                	<div id="listadoV"></div>	
                </div>                
            </div> 
        <!--
            <span class="eti">Voces:</span><br>
            <select name="sMetodo" id="sMetodo">
                <option value="1">Que Contenga...</option>
                <option value="2">Que Comience con...</option>
                <option value="3">Que Sea Igual a...</option>
            </select>
            <input type="text" id="voz" oninput="buscaVoz()" >
            <div id="listadoV"></div>
        
        -->
        </div><!--id="Der"-->
	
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
</html>