<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    <link href="css/base.css" rel="stylesheet"> 
    <link href="css/plenarios.css" rel="stylesheet"> 
    <link href="../css/grilla.css" rel="stylesheet">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
 
	<title>Plenarios</title>

<style>
</style>

</head>

<body id="esbody">
    <!--
	<div id="header">
    	<div class="row">
			<div class="c20" id="logo"><img src="../images/logo_bib.png" alt="Biblioteca"></div>
    		<div class="c80"></div>   
		</div> 
        <div style="background-color:#2cb9ee; height:10px;"></div> 
        <div class="row">
        	<div class="c02"></div>
            <div class="c98"><h1>Plenarios</h1></div>
        </div>        
    </div>
    -->
       
	<div  class="sticky">
        <div id="fijo">
            <table class="filtro">
                <thead>
                    <!--<tr><td colspan="4">Filtros</td></tr>-->
                    <tr>
                        <td colspan="2" style="width:12%;"><input type="date" id="fecha" name="fecha"></td>
                        <td style="width:30%;"><input type="text" id="caratula" placeholder="Partes / Carátula"></td>                   
                        <td style="width:55%;"><input type="text" id="resolutivo" placeholder="Texto en el Resolutivo"></td>
                        <td style="width:3%; text-align:left; padding:16px 5px 16px 0px;">
                        	<button id="bLimpiar"><i class="fa-solid fa-xmark"></i></button>
                        </td>
                    </tr>
                </thead>
            </table>	    
            
            
            
            <table class="ordena">
                <thead>
                    <tr>
                        <td class="numeral">#</td>
                       
                        <td class="fec">
                            <a href="#" class="ordena_link" data-campo="fecha" data-orden="ASC"><i class="fa-solid fa-square-caret-up"></i></a> Fecha 
                            <a href="#" class="ordena_link" data-campo="fecha" data-orden="DESC"><i class="fa-solid fa-square-caret-down"></i></a>
                        </td>
                        <td class="car">
                            <a href="#" class="ordena_link" data-campo="caratula" data-orden="ASC"><i class="fa-solid fa-square-caret-up"></i></a>
                            Carátula 
                            <a href="#" class="ordena_link" data-campo="caratula" data-orden="DESC"><i class="fa-solid fa-square-caret-down"></i></a>
                        </td>
                        <td class="res">Resolución</td>                        
                        <td class="ojo"></td>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="5" id="total"></td></tr>
                </tbody>
            </table>	    
        </div><!--id="fijo"-->
       </div>
	
          
 
    <div id="contenedor"></div>
	
    
<script>

(function() {
  
	"use strict";
	
	function clickInsideElement( e, className ) {
		//alert(className);
		var el = e.srcElement || e.target;
	
		if ( el.classList.contains(className) ) {
			return el;
		} else {
			while ( el = el.parentNode ) {
				if ( el.classList && el.classList.contains(className) ) {
					return el;
				}
			}
		}
	
		return false;
	}

	
/**
   * Variables.
*/
	var linkClassName = "ordena_link";
	document.getElementById('fecha').value = "";
	document.getElementById('caratula').value = "";	
	document.getElementById('resolutivo').value = "";
	var fecha = "";
	var caratula = "";
	var resolutivo = "";
	var orden = "DESC";
	var campo = "fecha";
	
	var boton = document.getElementById("bLimpiar");
	boton.addEventListener("click", function(){
		fecha = "";
		caratula = "";
		resolutivo = "";
		orden = "DESC";
		campo = "fecha";
		
		esLimpiar();
		
		buscarPlenarios();	
	});

/**
	* Initialise our application's code.
*/
	function inicio() {
		
		keyupListener();
		changeListener();
		clickListener();
		buscarPlenarios();
	}
	
	
		
/**
	* Listens for keyup events.
*/
	function keyupListener() {
		window.onkeyup = function(e) {
			var id = e.target.id;
			
			if( id == "caratula" || id == "resolutivo" ) {
				caratula = document.getElementById("caratula").value;
				fecha = document.getElementById("fecha").value;
				resolutivo = document.getElementById("resolutivo").value;
				orden = "ASC"
				campo = "caratula";	
							
			}			
			buscarPlenarios()
		}
	}
/**
	* Listens for change events.
*/	
	function changeListener() {
		window.onchange = function(e) {
			var id = e.target.id;
			
			if( id == "fecha" ) {
				caratula = document.getElementById("caratula").value;
				fecha = document.getElementById("fecha").value;	
				resolutivo = document.getElementById("resolutivo").value;			
				orden = "DESC"
				campo = "fecha";							
			}
			buscarPlenarios()
		}
	}
	
	
	function clickListener() {
		document.addEventListener( "click", function(e) {
			
			if(e.target.id == "bLimpiar"){ 
				esLimpiar(e); 
			}
			
			var clickeElIsLink = clickInsideElement( e, linkClassName );
			//alert(clickeElIsLink);
			
			if ( clickeElIsLink ) {
				e.preventDefault();
				itemListener( clickeElIsLink );
			} else {
				var button = e.which || e.button;
				if ( button === 1 ) {
					//toggleMenuOff();
				}
			}
		});
		
	}
	
	function itemListener( link ) {
		console.log( "Campo: " + link.getAttribute("data-campo") + " - Orden: " + link.getAttribute("data-orden") );
		
		campo = link.getAttribute("data-campo");
		orden = link.getAttribute("data-orden");
		fecha = document.getElementById('fecha').value;
		caratula = document.getElementById('caratula').value;
		resolutivo = document.getElementById("resolutivo").value;
		buscarPlenarios()
	}
	
	function esLimpiar(){		
		document.getElementById('fecha').value = "";
		document.getElementById('caratula').value = "";	
		document.getElementById('resolutivo').value = "";
	}
	
	
// Buscar
	
	function buscarPlenarios(){
		var parametros = "funcion=losPlenarios";
		parametros+= "&fecha=" + encodeURIComponent(fecha);
		parametros+= "&caratula=" + encodeURIComponent(caratula);
		parametros+= "&resolutivo=" + encodeURIComponent(resolutivo);
		parametros+= "&orden=" + encodeURIComponent(orden);
		parametros+= "&campo=" + encodeURIComponent(campo);
	
		var response = null;
		
		response = $.ajax({
			data:  parametros,
			url:  'funciones/plenarios.php',
			type:  'POST',
			beforeSend: function () {
				if (response !== null) {response.abort(); }                   
			},
			
			success: function (response){
				var resp = response; // $can."@@".utf8_encode($salida)
				var re = resp.split("@@");
				$("#total").text("Encontrados: " + re[0]);
				//if(re[0] > 0){
					$("#contenedor").html(re[1]);
			//	}
				
			}
		});	
	}
// Reordenar

	function reordenar(c,o){
		campo = c;
		orden = o;
		inicio(); 
	
	}
	
	
/**
   * Run the app.
*/
	inicio();

})();





var logo =  'data:image/png;base64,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';

</script>




</body>
</html>