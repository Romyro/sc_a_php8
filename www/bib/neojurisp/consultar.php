<?php
//header('P3P: CP="CAO PSA OUR"');
//session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
//$_SESSION["sqlPpal"] = "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    <link href="css/base.css" rel="stylesheet">
    <link href="css/menus.css" rel="stylesheet">
    <link href="css/contextual.css" rel="stylesheet">
    <link href="css/formulario.css" rel="stylesheet">
    <link href="css/tesauro.css" rel="stylesheet">
    <link href="css/modal.css" rel="stylesheet">
    <link href="css/respuesta.css" rel="stylesheet">   
    <link href="css/celular.css" rel="stylesheet"> 
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/print.css" rel="stylesheet">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <script src="funciones/printThis.js"></script>
    <script src="funciones/inicio.js"></script>
    <script src="funciones/eventos.js"></script>
    <script src="funciones/contextual.js"></script>
    <script src="funciones/consultar.js"></script>
    <script src="funciones/tesauro.js"></script>
    <script src="funciones/seleccionar.js"></script>
    
	<title>NEO JURISPRUDENCIA</title>

<style>


.modal_busca {
  display: none; /*Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal_content {
  background-color: #fefefe;
  margin: 50px auto;
  padding: 50px 0px;
  border: 1px solid #888;
  width: 283px;
 /* width: 20%;*/
  border-radius:25px;
}

</style>

</head>
<body id="esbody">
	<a id="top"></a>
	<!-- MENU CONTEXTUAL cuando hay respuesta a la consulta -->
    <nav id="context-menu" class="context-menu">
        <ul class="context-menu__items">
            <li class="context-menu__item">
            	<a id="context_neoconsulta" href="javascript:void(0)" class="context-menu__link" data-action="Consultar">
                	<i class="fa-solid fa-magnifying-glass"></i> Nueva Consulta
                </a>
            </li>
            <li class="context-menu__item">
            	<a id="context_selpagina" href="javascript:void(0)" class="context-menu__link" data-action="Todo">
                	<i class="fa fa-edit"></i> Seleccionar Sumarios de la Página
                </a>
            </li>
            <li class="context-menu__item">
            	<a id="context_ver" href="javascript:void(0)" class="context-menu__link" data-action="Ver">
                	<i class="fa fa-eye"></i> Ver Sumarios Seleccionados
                </a>
            </li>
            <li class="context-menu__item">
            	<a id="context_copiar" href="javascript:void(0)" class="context-menu__link" data-action="Copiar">
                	<i class="fa fa-eye"></i> Copiar Al Portapapeles
                </a>
            </li>
            <li class="context-menu__item">
            	<a id="context_imprpagina" href="javascript:void(0)" class="context-menu__link" data-action="Imprimir">
                	<i class="fa-solid fa-print"></i> Imprimir Página
                </a>
            </li>
        </ul>
    </nav>     
    <!-- TOOLTIP cuando se copia al portapapeles desde la respuesta a la consulta -->
    <div  id="tooltip" class="tooltip">Copiado</div>
    <!-- BARRA LATERAL para navegar la respuesta -->
    <div id="barraLateral">
        <div id="menuLateral">
              <a href="#top" id="b_subir"><i class="fas fa-angle-up"></i></a> 
              <a id="b_seleccion"><i class="far fa-eye"></i></a> 
              <a href="#down" id="b_bajar"><i class="fas fa-angle-down"></i></a> 
        </div>
    </div>
    
    <!-- MODAL - sumarios seleccinados por el usuario -->
    <div id="esSeleccion" class="modal">
        <div class="modal-content">
            <div class="modal-header">            
            	<div class="row">
                	<div class="c90"> </div>
                	<div class="c10 der">            
                        <div class="icon-bar">
                            <a href="javascript:void(0)" onclick='tempImprimir("sonElegidos","")' title="Imprimir Seleccionados"><i class="fa-solid fa-print"></i></a>
                            <a href="javascript:void(0)" onclick="vaciarSel()" title="Eliminar Seleccionados"><i class="fa-solid fa-trash-can"></i></a>
                            <a href='javascript:void(0)' onClick='cierraM("esSeleccion")' title='Cerrar Ventana'><i class="fa-solid fa-xmark"></i></a> 
						</div>
                    </div>
                </div>                
                <div class="row"><div class="c100 "><h3>Seleccionados</h3></div></div>
                <div class="row"><div class="c100 "> </div></div>                               
            </div>
            
            <div class="modal-body" id="sonElegidos"></div> 
            <div class="modal-footer"></div>
        </div>
    </div> <!--id="esSeleccion"-->
	
<!-- The Modal -->
<div id="myModal" class="modal_busca">

  <!-- Modal content -->
  <div class="modal_content">
    
    
    <div class="contiene_loader" >
    	<span class="loader"></span>
        <br><span>Buscando, espere por favor...</span>
        <span id="posY"></span>
    </div>
  </div>

</div>



    <div class="main" id="main">
        <div class="row" id="datosBuscar">     
            <div class="flex-container">   
                <a href="javascript:void(0)" onClick="sMenu('SC'); return false" id="SC">Suprema Corte de Justicia</a>
                <a href="javascript:void(0)" onClick="sMenu('CC'); return false" id="CC">Cámaras en lo Civil Comercial y Minas</a>
                <a href="javascript:void(0)" onClick="sMenu('CF'); return false" id="CF">Cámara  de Apelaciones de Familia</a>
                <a href="javascript:void(0)" onClick="sMenu('CT'); return false" id="CT">Cámaras del Trabajo<br></a>       
            </div>
            
            <div class="formulario"> 
                  <div id="sonDatos" class="">
                        <div class="row">
                            <div class="c15 der"></div>
                            <div class="c75"></div>
                            <div class="c10 izq"></div>
                        </div>    
                        
                        <div id="dLib" class="row">
                            <div class="c15 der"><label for="libre">Libre</label></div>
                            <div class="c75"><input type="text" id="libre" placeholder="Libre"></div>
                            <div class="c10 izq">
                                <button class="x" onclick="borra('libre')"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                        </div>    
                        
                        <div id="dTes" class="row">
                            <div class="c15 der"><label for="tes">Tesauro</label></div>                        
                            <div class="c75"><input type="text" id="tes" placeholder="Tesauro"></div>
                            <div class="c10 izq"><button class="x" onclick="borra('tesauro')"><i class="fa-solid fa-xmark"></i></button></div>
                        </div>                 
                        
                        <div id="dElTe" class="row">
                            <div class="c15"></div>
                            <div class="c75"><div id="elTe"></div></div>
                            <div class="c10"></div>
                        </div>
                        
                        <div id="ventanaTe">
                            <div class="movilTop">
                                <div class="row">
                                    <div class="c50">&nbsp;</div>
                                    <div class="c50 der"><span class="close" onClick="closeTesauro()">&times;</span></div>
                                </div>
                            </div>                          
                            <div id="listaTe"></div>
                        </div><!--ventanaTe--> 
                        
                        <div class="row">
                            <div class="c15 der"><label for="materia">Materia</label></div>
                            <div class="c75">
                            	<select id="materia">
                                	<option value="0">Materia</option>
                                    <option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option>
                                    <option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option>
                                    <option value="DERECHO CIVIL">DERECHO CIVIL</option>
                                    <option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option>
                                    <option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option>
                                    <option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option>
                                    <option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option>
                                    <option value="DERECHO MINERO">DERECHO MINERO</option>
                                    <option value="DERECHO PENAL">DERECHO PENAL</option>
                                    <option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option>
                                    <option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option>
                                    <option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option>
                                    <option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option>
                                    <option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option>
                                    <option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option>
                                    <option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option>
                                    <option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option>
                                    <option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option>
                                    <option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option>
                                </select>
                            </div>
                            <div class="c10 izq"><button class="x" onclick="borra('materia')"><i class="fa-solid fa-xmark"></i></button></div>
                        </div>       
                                            
                        <div id="dTri" class="row">
                            <div class="c15 der"><label for="tribunal" id="labelTri">Sala</label></div>
                            <div class="c75"><select id="tribunal">
                                <option value="0">...</option>
                                <option value="sc_1_1">Sala Primera</option>
                                <option value="sc_2_1">Sala Segunda</option>
                                </select>
                            </div>
                            <div class="c10 izq"><button class="x" onclick="borra('tribunal')"><i class="fa-solid fa-xmark"></i></button></div>
                        </div>               
                        
                        <div class="row">
                            <div class="c15 der"><label for="expediente">Expte.</label></div>
                            <div class="c75"><input type="text" id="expediente" placeholder="Expediente"></div>
                            <div class="c10 izq"><button class="x" onclick="borra('expediente')"><i class="fa-solid fa-xmark"></i></button></div>
                        </div>             
                        
                        <div class="row">
                            <div class="c15 der"><label for="partes">Partes</label></div>
                            <div class="c75"><input type="text" id="partes" placeholder="Partes / Carátula"></div>
                            <div class="c10 izq"><button class="x" onclick="borra('partes')"><i class="fa-solid fa-xmark"></i></button></div>
                        </div>  
                                            
                        <div class="row">
                            <div class="c15 der"><label for="preopinante">Preopinante</label></div>
                            <div class="c75"><input type="text" id="preopinante" placeholder="Juez Preopinante"></div>
                            <div class="c10 izq"><button class="x" onclick="borra('preopinante')"><i class="fa-solid fa-xmark"></i></button></div>
                        </div>                          
                        
                        <div id="dFecha" class="row">
                            <div class="c15 der"><label for="fecha">Fecha</label></div>
                            <div class="c25"><select id="cota"><option value="=">Igual</option><option value="<=">Anterior</option><option value=">=">Posterior</option></select></div>
                            <div class="c50"><input type="date" id="fecha" name="fecha"></div>
                            <div class="c10 izq"><button class="x" onclick="borra('fecha')"><i class="fa-solid fa-xmark"></i></button></div>
                        </div>    
                                            
                        <div id="dUbi" class="row">
                            <div class="c15 der"><label for="ubica">Ubicación</label></div>
                            <div class="c25"><select id="ubica"><option value="0">Seleccionar...</option><option value="A">Libro de Autos</option><option value="S">Libro de Sentencias</option></select></div>
                            <div class="c25"><input type="text" maxlength="4" id="libro" disabled="" placeholder="Libro"></div>
                            <div class="c25"><input type="text" maxlength="3" id="fojas" disabled="" placeholder="Fojas"></div>
                            <div class="c10 izq"><button class="x" onclick="borra('u')"><i class="fa-solid fa-xmark"></i></button></div>
                        </div>      
                                            
                        <div id="dNormativa" class="row">
                            <div class="c15 der"><label for="norma">Normativa</label></div>
                            <div class="c25">
                                <select id="norma">
                                    <option value="0">Seleccionar...</option>
                                    <option value="ACO_Acordada_0">Acordada</option>
                                    <option value="DEC_Decreto_0">Decreto</option>                                  
                                    <option value="LEY_Ley_0">Ley</option>
                                    <option value="RES_Resolución_0">Resolución</option>
                                </select>
                            </div>
                            <div class="c25"><input type="text" maxlength="6" id="numero" disabled="" placeholder="Número"></div>
                            <div class="c25"><input type="text" maxlength="5" id="articulo" disabled="" placeholder="Artículo"></div>
                            <div class="c10 izq"><button class="x" onclick="borra('n')"><i class="fa-solid fa-xmark"></i></button></div>
                        </div>   
                         
                        <div class="botonera">                 
                            <div class="row">
                                <div class="c100 cen">
                                    <input id="bBusca" type="button" value="Buscar">
                                    <input id="bJuSel" type="button" value="Jurisp. Seleccionada">
                                    <input id="bBorra" type="button" value="Limpiar">
                                </div>
                            </div>                          
                        </div>  
                        
                        <div class="row">
                            <div class="c15"></div>
                            <div class="c75">&nbsp;</div>
                            <div class="c10 izq"></div>
                        </div>                     
                  </div><!--sonDatos-->            
            </div><!--formulario-->
        </div><!--datosBuscar-->
        
        <div id="esSql" style="display:none;"></div>
                        
        <a id="respuesta"></a>        
        <div id="esRespuesta"></div>        
        <a id="down"></a>
    </div><!-- class="main" -->	
    
  <div id="sql" style="display:none;"></div>
<script>
/**
* Variables.
*/
var contextMenuClassName = "context-menu";
var contextMenuItemClassName = "context-menu__item";
var contextMenuLinkClassName = "context-menu__link";
var contextMenuActive = "context-menu--active";

var taskItemClassName = "task";
var taskItemInContext;

var clickCoords;
var clickCoordsX;
var clickCoordsY;

var menu = document.querySelector("#context-menu");
var menuItems = menu.querySelectorAll(".context-menu__item");
var menuState = 0;
var menuWidth;
var menuHeight;
var menuPosition;
var menuPositionX;
var menuPositionY;

var windowWidth;
var windowHeight;

var selection_txt = "";

// tooltip	
var tooltip = document.querySelector("#tooltip");
var tooltipState = 0;
var tooltipActive = "tooltip--active";

// Fin varia bles

window.onload = function(){
	init();	
	$("#esRespuesta").bind('mouseup',function(event){
		GetSelectedText(event);
	});
	
	sMenu("SC");
	$("#libre" ).focus();
};

// Modal
var modalS = document.getElementById("esSeleccion");

window.onclick = function(event) {
	if (event.target == modalS) { modalS.style.display = "none"; }
}

function cierraM(id){
	var modal = document.getElementById(id);
	modal.style.display = "none";
}

// Tesauro ventana movible
dragElement(document.getElementById("ventanaTe")); // inicio.js
</script>
<script>
// Get the modal
var buscando_loader = document.getElementById("myModal");
</script>
<script>


function documental(fallo,sumario,tabla){
	
	//alert(window.location);
//	alert(window.location.href);
//	alert(window.location.protocol);
//	alert(window.location.hostname);
//	alert(window.location.pathname);
	var fst = "fallo=" + fallo + "&sumario=" + sumario + "&tabla=" + tabla;
	var i = 0;
	var P =  window.location.pathname.split("/");
	var long = P.length - 1;
	var enlace = window.location.protocol + "//" + window.location.hostname + "/";
	for ( i = 1; i < long; i++ ) { enlace+=  P[i] + "/"; }
	//alert(enlace);	
	
	
	//var enlace = window.location.protocol + "//" + window.location.hostname + window.location.pathname;
	enlace+= "docu?fst=";
	enlace+= window.btoa(unescape(encodeURIComponent(fst)));
	//enlace+= window.btoa(unescape(encodeURIComponent(fallo)));
	//enlace+="&tabla=";
	//enlace+= window.btoa(unescape(encodeURIComponent(tabla)));
	window.location.assign(enlace);
}

/*
var coll = document.getElementsByClassName("collapsible");
var i;

for (i = 0; i < coll.length; i++) {
  coll[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var content = this.nextElementSibling;
    if (content.style.maxHeight){
      content.style.maxHeight = null;
    } else {
      content.style.maxHeight = content.scrollHeight + "px";
    } 
  });
}
*/
</script>






</body>
</html>