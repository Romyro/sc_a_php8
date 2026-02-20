<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include('../funciones/sesion.php');
require '../funciones/pie.php';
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
	<!--<link href="../consulta/css/consulta.css" rel="stylesheet">-->
    
 	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="../funciones/login.js"></script>
	<script language="javascript" type="text/javascript" src="../funciones/menu.js"></script>
    
	<!--<script language="javascript" type="text/javascript" src="../consulta/funciones/inicio.js"></script>
	<script language="javascript" type="text/javascript" src="../consulta/funciones/consultar.js"></script>-->

	<title>CARGA WEB</title>
	
<style>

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
		<li>Carga</li>
	</ul>
	
    
    
    
    
	



	
    <div id="esRespuesta"></div>
	
	<div id="pie"> <?php echo $pie; ?> </div>
    
	<a id="abajo"  name="abajo"></a>
</div><!--content-->

<?php


if(isset($_SESSION['biblioteca']) && $_SESSION['biblioteca'] == true){//echo "si";	
	//print_r($_SESSION);
	if(isset($_SESSION['uname']) && $_SESSION['uname'] != ""){
		if(isset($_SESSION['nivel']) && $_SESSION['nivel'] > 0){ ?>
			<script type="text/javascript" language="javascript">
				var uname = '<?php echo $_SESSION['uname']; ?>';
				existeBiblioteca(uname);
				armarMenuH();
            </script>
<?php 						
		}else{?><script type="text/javascript" language="javascript">noExisteBiblioteca();</script><?php }
	}else{?><script type="text/javascript" language="javascript">noExisteBiblioteca();</script><?php }
}else{ ?> <script type="text/javascript" language="javascript">window.location.assign(iniWeb);</script> <?php } 

?>




<script type="text/javascript">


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

/*
// ** Eventos de seleccion
if($('sBusqueda').addEventListener){
	$('sBusqueda').addEventListener("change",cambiaBusqueda); 
}else if($('sBusqueda').attachEvent){
	$('sBusqueda').attachEvent("onchange",cambiaBusqueda); 
}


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
