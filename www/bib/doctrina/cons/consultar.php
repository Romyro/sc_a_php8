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
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/base.css" rel="stylesheet">
    <link href="css/formulario.css" rel="stylesheet">
    <link href="css/consulta.css" rel="stylesheet">
    <link href="css/seleccionar.css" rel="stylesheet">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.6/jspdf.plugin.autotable.min.js"></script>    
    
    <script language="javascript" type="text/javascript" src="funciones/consultar_ini.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/consultar.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/seleccionar.js"></script>
	
    
    <title>PRUEBA DOC</title>

<style>

* {
	box-sizing: border-box;
    -moz-box-sizing: border-box;
}

#main {padding:20px 50px 20px 50px ; }

.enlace div{margin-top:0 !important; line-height:normal; }


@media only screen and (max-width: 600px) {
	#main {padding:20px 20px 20px 20px ; }
	.trow{display:block; }
	
	#lateral, #esRespuesta,
	.esBotonera input[type="button"]{
		display: block;
		width: 100%;
	}
	
	.dupli{display:none !important; }
  
}

</style>
</head>

<body id="esbody">
	<button onclick="topFunction()" id="botonTop" title="Ir a Arriba"><i class="fas fa-angle-up"></i></button>
    <div id="botonSel" onClick="openNav()">Selección</div>


<div class="main" id="main">
    
	<div class="formulario">    
    
    	<div class="row">
        	<div class="c12 der"><label for="sBusqueda">Buscar por </label></div>
            <div class="c83">
                <select name="sBusqueda" id="sBusqueda">
                    <option value="todo">Título / Tema y Autor</option>	
                    <option value="inventario">Inventario / Id. Web</option>
                    <option value="ubicacion">Ubicación</option>
            	</select>
			</div>
			<div class="c05"></div>	
        </div>	
            
        <div class="row">
        	<div class="c12 der"><label for="sUbica">Formato</label></div>
        	<div class="c83">
                <select name="sUbica" id="sUbica">
                    <option value="todo">Libros y Revistas</option>
                    <option value="libros">Libros</option>
                    <option value="revistas">Revistas</option>
                </select>
            </div>
			<div class="c05"> </div>	
        </div>	
            
        <div class="row">
            <div class="c12 der"><label for="sForma"></label></div>
            <div class="c83">
            	<select id="sForma">
                	<option value="no">Que contenga...</option>
                    <option value="igual">Que contenga exactamente...</option>
                </select> 
            </div>
            <div class="c05"></div>	
        </div>

        <div id="uno" class="row" style="display: none;">
            <div class="c12 der"><label for="dato">Dato a buscar</label></div>
            <div class="c83"><input type="text" id="dato"></div>
            <div class="c05"></div>	
        </div>	

        <div id="dos" class="row" style="display: block;">
            <div class="c12 der"><label for="ape">Dato a buscar</label></div>
            <div class="c42"><input type="text" id="tit" placeholder="Título"></div>
            <div class="c41"><input type="text" id="ape" placeholder="Apellido"></div>
            <div class="c05"> </div>	
        </div>	
        
        <div class="row">
        	<div class="c12 der"><label for="sA">Desde </label></div>
        	<div class="c83">
                <select id="sA"><option value="0" selected="">Todos</option></select>
        	</div>
        	<div class="c05"> </div>	
        </div>

        <div class="row" id="dLis">
            <div class="c12 der"><span class="eti">Sus búsquedas </span></div>
            <div class="c83" id="listaBus"></div>
            <div class="c05"> </div>	
        </div>

        <div class="row">
            <div class="c12 der"></div>
            <div class="c83"></div>
            <div class="c05"></div>	
        </div>

        <div class="row">
            <div class="c12 der"></div>
            <div class="c83">            
                <input type="button" id="botBus" value="Buscar" class="w20">   
                <input type="button" id="botLimp" value="Limpiar" class="w20" onclick="limpiar()"></div>
            <div class="c05"></div>	
        </div>
        
    </div><!-- class=formulario -->
    
   
    <div class="trow">
    	
        <div id="lateral">         
        	<a name="idSel" id="idSel"></a>
       	  	<div class="esBotonera der">
           		<a href="javascript:void(0)" onclick="closeNav()"><i class="far fa-window-close"></i></a>
				<a href="javascript:void(0)" onclick="window.print()"><i class="fas fa-print"></i></a>
          	</div>
       	  	<div class="titSeleccion">Unidades Seleccionadas: <span id="canSel">0</span></div>
            <div id="Seleccion_Li"></div>
			<div id="Seleccion_Sa"></div>
            <div class="esBotonera">
          		<input type="button" onclick="aPddf()" value="Guardar como PDF">
                <input type="button" onclick="copy_data()" value="Copiar Seleccionados">
                <input type="button" onclick="eliminarSel()" value="Eliminar Seleccionados">
            </div>            
            <div id="temporal"></div>                  
        </div><!--id="lateral"-->   
        
        
        <a name="respuesta" id="respuesta"></a>
    	<div id="esRespuesta"></div> 
    </div><!-- class="trow"-->   
    
</div><!-- class="main" -->	  


<!--<script src="http://www2.jus.mendoza.gov.ar/ejemplos/jsPDF-AutoTable-master/examples/libs/faker.min.js"></script>-->

<script type="text/javascript" language="javascript">

window.onload = function(){
	verificaSeleccion(); // seleccionar.js
		
};

// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function() {
	scrollFunction();
};

function scrollFunction() {
	var bTop = document.getElementById("botonTop");
	if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){bTop.style.display = "block"; }
	else{bTop.style.display = "none"; }
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}






</script>

</body>
</html>