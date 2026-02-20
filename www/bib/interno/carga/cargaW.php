<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
require '../funciones/pie.php';
//$_SESSION['id_pagina'] = 8;
setcookie('Bib[id_pagina]',8,0,'/bib/');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">
    <link href="../css/base.css" rel="stylesheet">
    <link href="../css/grilla.css" rel="stylesheet">
    
    <link href="css/cargaW.css" rel="stylesheet">
	
    
 	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="../funciones/basicas.js"></script>    
	<script language="javascript" type="text/javascript" src="funciones/cargaW.js"></script>

	<title>CARGA WEB</title>
	
<style>

.linea {
  padding: 5px 30px 5px 30px;
  border-bottom: 1px solid #CAD8E9;
  text-align: justify;
}

.tema div.row{border-bottom: 1px solid #CAD8E9;}

.recuadro {
  padding: 20px 30px 20px 30px;
  border: 1px solid #CCC;
  margin: 20px 0px;
}

.unidad{
	padding: 30px 0px 30px 0px;
	border: 0px solid #CCC;
	
}

.tema{font-size:95%; }

.botonera{margin:30px 0px; padding:20px 0 5px 0px; border-top:1px solid #F1F1F1; text-align:center; }

#datosU .row div{margin: 1px 0px; }

.titulo{font-weight:bold; }


.btn {
  background-color: DodgerBlue;
  border: none;
  color: white;
  padding: 5px 5px;
 /*  font-size: 16px;*/
  cursor: pointer;
}

/* Darker background on mouse-over */
.btn:hover {
  background-color: RoyalBlue;
}

#autorT div.autor{
	padding:3px 30px; 
	color: #34495e;
	font-weight:bold;
}
#autorT div.autor button{
	margin:0px 10px; 
	padding: 5px 5px;
	border: 0;
}


#datosT{display:none; }

.datot, .final {
  padding: 5px 25px 5px 30px !important;
}
.dato, .datot {
  background-color: #FFFFFF;
  padding: 5px 15px;
  border-bottom: 1px solid #CAD8E9;
  text-align: justify;
}

.indice {
  font-size: 93.8% !important;
  font-weight: bold !important;
}


#esRespuesta .tema .linea .eti{padding:0px 5px !important; }

</style>

	
</head>


<body id="esbody">

<a id="arriba" name="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>

<div class="header row" ><a href="#"><img class="imagen" src="../consulta/images/logo_biblio.png"></a></div>

<div id="navbar">
	<div id="menuH"></div>     
    <div class="dropdown derecha">
        <button id="lUser" class="dropbtn" ><i class="fas fa-user"></i>&nbsp;</button>  		
        <div class="dropdown-content" id="elUser"></div>
    </div>       
</div><!-- id="navbar"-->


<div id="content" class="content">			  
	
    <ul class="breadcrumb">
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php">Biblioteca</a></li>
		<li>Carga Formato Online</li>
	</ul>
	
    <div id="datosU" class="recuadro">
    	<div class="row">
        	<div class="c05"></div>
			<div class="c90">
				<select name="editorial" id="editorial">
                	<option value="0">Editorial...</option>
                    <option value="Dike">Dike</option>
                    <option value="Erreius">Erreius</option>
                   <!-- <option value="Microjuris">Microjuris</option>
                    <option value="Rubinzal">Rubinzal</option>-->
                </select></div>
			<div class="c05"></div>
        </div>
        
        <div id="listaR" class="row">  
        	<div class="c05"></div>      	
			<div class="c90" id="lasRevistas"></div>			
			<div class="c05"></div>
        </div>
        
        <div class="row">
        	<div class="c05"></div>
        	<div class="c45 cen"><select name="aaaa" id="aaaa"><option value="2022">2022</option></select></div>
            <div class="c45 cen">
            	<select name="mm" id="mm">
                	<option value="0">Mes</option>
                    <option value="1">Enero</option><option value="2">Febrero</option><option value="3">Marzo</option>
                    <option value="4">Abril</option><option value="5">Mayo</option><option value="6">Junio</option>
                    <option value="7">Julio</option><option value="8">Agosto</option><option value="9">Septiembre</option>
                    <option value="10">Octubre</option><option value="11">Noviembre</option><option value="12">Diciembre</option>
                </select>
            </div>
            <div class="c05"></div>
        </div>
        
        <div class="row">
        	<div class="c05"></div>
            <div class="c90 botonera">
            	<button id="babmW" onClick='validar("alta")'>Buscar</button>
                <button id="blimpia">Limpiar</button>                    
            </div>
            <div class="c05"></div>        	
        </div>
    
    
    </div> <!--id="datosU"-->
    
    <div id="esRespuesta"></div>
    
	<div id="datosT" class="recuadro">
    
    	<div class="row">
        	<div class="c15 der"><label for="autorT">Autor</label></div>
            <div class="c40"><input type="text" id="apellidoT" name="apellidoT" placeholder="Apellido"></div>
            <div class="c40"><input type="text" id="nombreT" name="nombreT" placeholder="Nombre"></div>
            <div class="c05"><button class="btn" onClick="agregaAutor()"><i class="fal fa-plus-square"></i></button></div>
        </div>
        
        <div class="row">
        	<div class="c15"></div>
            <div class="c80" id="autorT"></div>
            <div class="c05"></div>
        </div>
        
    	<div class="row">
        	<div class="c15 der"><label for="paginaT">Página</label></div>
			<div class="c80"><input type="text" id="paginaT" name="paginaT"></div>			
			<div class="c05"></div>
        </div>
        
    	<div class="row">
        	<div class="c15 der"><label for="tituloT">Título</label></div>
			<div class="c80"><textarea id="tituloT" name="tituloT" placeholder="Título..." style="height:100px"></textarea></div>			
			<div class="c05"></div>
        </div>
        
    	<div class="row">
        	<div class="c15 der"><label for="temaT">Tema</label></div>
			<div class="c80"><textarea id="temaT" name="temaT" placeholder="Tema..." style="height:100px"></textarea></div>			
			<div class="c05"></div>
        </div>
        
        <div class="row">
        	<div class="c15"></div>
            <div class="c80 botonera">
            	<button id="babmT">Grabar</button>
                <button id="blimpiaT">Limpiar</button> 
                <button id="bcancelaT">Cancelar</button>        
            </div>
            <div class="c05"></div>        	
        </div>
    
    
    </div> <!--id="datosT"-->


	
    
	
	<div id="pie"> <?php echo $pie; ?> </div>
    
	<a id="abajo"  name="abajo"></a>
</div><!--content-->


<script type="text/javascript" language="javascript">
	var uname = '<?php 
					if(!isset($_COOKIE['Bib']['uname'])){echo 0; }
					else{echo $_COOKIE['Bib']['uname']; } 
				 ?>';
	if(uname == 0 || uname == ""){window.location.assign(iniWeb); }
	else{existeUsuario(uname); }					
</script>

<?php
echo '<br>&nbsp;<br><div style="font-size:10px; text-align:right;">';
print_r($_COOKIE['Bib']);
echo '</div>';
?>


<script type="text/javascript">

window.onload = function(){
	$('editorial').value = "0";
	borraHijos($('lasRevistas'));
	$('mm').value = "0";
	
	
	$('apellidoT').value = "";
	$('nombreT').value = "";
	borraHijos($('autorT'));
	
	$('paginaT').value = "";
	$('tituloT').value = "";
	$('temaT').value = "";
}



window.onscroll = function(){menufijo(); };

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
// BOTON IR ARRIBA
var mybutton = document.getElementById("irArriba");

function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}


function menufijo(){
	if(window.pageYOffset >= sticky){navbar.classList.add("sticky"); }
	else{navbar.classList.remove("sticky"); }	
	//BOTON IR ARRIBA
	if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){mybutton.style.display = "block"; } 
    else{mybutton.style.display = "none"; }
}

// ** PIE 

if($('mapa')){$('mapa').style.display = "none"; }
function elMapa(){
	var estado = $('mapa').style.display;
	if(estado == "none"){$('mapa').style.display = "block"; }
	else{$('mapa').style.display = "none"; }	
}


//////


// ** Eventos de seleccion
if($('editorial').addEventListener){
	$('editorial').addEventListener("change",sonPublicaciones); 


}else if($('editorial').attachEvent){
	$('editorial').attachEvent("onchange",sonPublicaciones); 
}


function sonPublicaciones(event){
	borraHijos($('lasRevistas'));
	var edi = $('editorial').value;
	if(edi != "0"){armaPublicaciones(edi); } // edi != "0"
}

/*

// ** Eventos de teclado
if($('dato').addEventListener){
	$('dato').addEventListener("keypress",valeDato); 
	
	$('tit').addEventListener("keypress",function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode;
		if(tecla==13){
			var tit = $('tit').value.trim();
			$('tit').value = tit;
			if(tit!=""){validar();}
		}		
	});
	
	$('ape').addEventListener("keypress",function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode;
		if(tecla==13){
			var ape = $('ape').value.trim();
			$('ape').value = ape;
			if(ape!=""){validar(); }
				
		}		
	});	
}else if($('dato').attachEvent){
	$('dato').attachEvent("onkeypress",valeDato);
	
	$('tit').attachEvent("onkeypress",function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode;
		if(tecla==13){
			var tit = $('tit').value.trim();
			$('tit').value = tit;
			if(tit!=""){validar();}
		}		
	});
	
	$('ape').attachEvent("onkeypress",function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode;
		if(tecla==13){
			var ape = $('ape').value.trim();
			$('ape').value = ape;
			if(ape!=""){validar(); }
		}		
	});	
}

// Eventos de mouse: click
if($('botBus').addEventListener){
	$('botBus').addEventListener("click",validar);		
//	$('botBusW').addEventListener("click",validarW);	
}else if($('botBus').attachEvent){
	$('botBus').attachEvent("onclick",validar); 
//	$('botBusW').attachEvent("onclick",validarW); 
}

//if($('botBusW').addEventListener){
//}else if($('botBus').attachEvent){
//	$('botBus').attachEvent("onclick",validar); 
//}



function valeDato2(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla); return;
	if(tecla==13){
		var dato = $('dato').value.trim();
		if(dato!=""){validar(); }
	}
}

function valeDato(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); // return;	
	//var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	//var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	//var id = o.id;	//alert(id); return;
	var patron = /^[0-9A-Za-záÁéÉíÍóÓúÚñÑ]+$/;
	var busqueda = $('sBusqueda').value;
	if(busqueda=="inventario" || busqueda == "ubicacion"){patron = /^[0123456789]+$/; }
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==32){return true; }
	if(tecla==13){
		var dato = $('dato').value.trim();
		if(dato!=""){validar(); }
	}
	if(patron.test(te)==false){evento.preventDefault();}
}

*/
// ** Fin Eventos



</script>

</body>
</html>
