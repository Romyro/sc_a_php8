<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
require '../funciones/pie.php';
//$_SESSION['id_pagina']=1;
setcookie('Bib[id_pagina]',1,0,'/bib/');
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
	<link href="css/consulta.css" rel="stylesheet">
    
 	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="../funciones/basicas.js"></script>
<!--    <script language="javascript" type="text/javascript" src="../funciones/login.js"></script>
	<script language="javascript" type="text/javascript" src="../funciones/menu.js"></script>
 -->   
	<script language="javascript" type="text/javascript" src="funciones/inicio.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/consultar.js"></script>

	<title>NEO DOCTRINA</title>
	
<style>

#esRespuesta .final{border-bottom:3px solid #CAD8E9; }
#botBusW:disabled {
  background: #dddddd;
  cursor:no-drop;
}
#uno{display:none; }
</style>

	
</head>


<body id="esbody">

<a id="arriba" name="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>

<div class="header row" ><a href="#"><img class="imagen" src="images/logo_biblio.png"></a></div>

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
		<li>Doctrina</li>
	</ul>
	
	
	<div class="containerF">
		<div class="row">
			<div class="c15 der"><label for="sBusqueda">Buscar por </label></div>
			<div class="c80">
				<select name="sBusqueda" id="sBusqueda">
					<option value="todo">Título / Tema y Autor</option>	
					<option value="inventario">Inventario / Id. Web</option>
					<option value="ubicacion">Ubicación</option>
				</select></div>
			<div class="c05"> </div>	
		</div>	
        
		<div class="row">
			<div class="c15 der"><label for="sUbica">Formato</label></div>
			<div class="c80">
				<select name="sUbica" id="sUbica">
					<option value="todo">Libros y Revistas</option>
					<option value="libros">Libros</option>
					<option value="revistas">Revistas</option>
				</select></div>
			<div class="c05"> </div>	
		</div>	
        
		<div class="row">
			<div class="c15 der"><label for="sForma"></label></div>
			<div class="c80" ><select id="sForma"><option value="no">Que contenga...</option><option value="igual">Que contenga exactamente...</option></select> </div>
			<div class="c05"> </div>	
		</div>
		
        <div id="uno" class="row">
			<div class="c15 der"><label for="dato">Dato a buscar</label></div>
			<div class="c80"><input type="text" id="dato"></div>
			<div class="c05"> </div>	
		</div>	
		
        <div id="dos" class="row">
			<div class="c15 der"><label for="ape">Dato a buscar</label></div>
			<div class="c40"><input type="text" id="tit" placeholder="Título"></div>
			<div class="c40"><input type="text" id="ape" placeholder="Apellido"></div>
			<div class="c05"> </div>	
		</div>	             
        
		<div class="row">
			<div class="c15 der"><label for="sA">Desde </label></div>
			<div class="c80">
				<select id="sA">
					<option value="0" selected="">Todos</option>
				</select></div>
			<div class="c05"> </div>	
		</div>

		<div class="row">
			<div class="c15 der"><label for="listaBus">Sus búsquedas </label></div>
			<div class="c80" id="listaBus"></div>
			<div class="c05"> </div>	
		</div>
        
		<div class="row">
			<div class="c15 der"> </div>
			<div class="c80" > </div>
			<div class="c05"> </div>	
		</div>
        
		<div class="row">
			<div class="c15 der"></div>
			<div class="c80">            
				<input type="button" id="botBus" value="Buscar" class="boton" >          
				<!--<input type="button" id="botBusW" value="Buscar Online" class="boton" >-->
				<input type="button" id="botLimp" value="Limpiar" class="boton" onClick="limpiar()" ></div>
			<div class="c05"> </div>	
		</div>
	</div><!--class="containerF"-->
    
    <div id="esRespuesta"></div>
	
	<div id="pie"> <?php echo $pie; ?> </div>
    
	<a id="abajo" name="abajo"></a>
</div><!--content-->

<?php
//exit;
?>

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

var antes = getCookie('_busquedas');
if(antes != null && antes != ""){$('listaBus').innerHTML = armarAntes(antes); }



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
//

// ** Eventos de seleccion
if($('sBusqueda').addEventListener){
	$('sBusqueda').addEventListener("change",cambiaBusqueda); 
}else if($('sBusqueda').attachEvent){
	$('sBusqueda').attachEvent("onchange",cambiaBusqueda); 
}


// ** Eventos de teclado

if($('dato').addEventListener){
	$('dato').addEventListener("keypress",valeDato); 
	
	$('dato').addEventListener("keyup",function(event){
		var busqueda = $('sBusqueda').value;
		if(busqueda == "ubicacion"){this.value = String(this.value || '').toUpperCase();}		
	});
	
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
	
	$('dato').attachEvent("onkeypress",function(event){
		var busqueda = $('sBusqueda').value;
		if(busqueda == "ubicacion"){this.value = String(this.value || '').toUpperCase();}		
	});
		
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
	var te = String.fromCharCode(tecla); //alert(tecla); return;
	//var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	//var id = o.id;	//alert(id); return;
	//var patron = /^[0-9A-Za-záÁéÉíÍóÓúÚñÑ]+$/;
	var busqueda = $('sBusqueda').value;
	var patron = "";
	
	if(busqueda=="inventario"){patron = /^[0123456789]+$/; }	
	if(busqueda == "ubicacion"){
		patron = /^L[0-9]+|[0-9]+$/i; 
		
	}
	
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==32 || tecla == 76 || tecla == 108){return true; }
	if(tecla==13){
		var dato = $('dato').value.trim();
		if(dato!=""){validar(); }
	}
	if(patron.test(te)==false){evento.preventDefault();}
}


// ** Fin Eventos



</script>

</body>
</html>
