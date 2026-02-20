<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
require '../funciones/pie.php';
//$_SESSION['id_pagina'] = 2;
setcookie('Bib[id_pagina]',2,0,'/bib/');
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
    <link href="css/prestamos.css" rel="stylesheet">
    
 	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="../funciones/basicas.js"></script>
    
    <link rel="stylesheet" href="../../calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1">
    <script type="text/javascript" src="../../calendario/calendar.js"></script>
    <script type="text/javascript" src="../../calendario/calendar-es.js"></script>
    <script type="text/javascript" src="../../calendario/calendar-setup.js"></script>
    
    <script language="javascript" type="text/javascript" src="funciones/prestamos.js"></script>
	<title>NEO PRESTAMOS</title>
	
<style>
#idC{display:none; }


button:disabled{
  opacity: 0.6;
  cursor: not-allowed; 
}
 
#losDatos{padding:20px 0px; }

#losDatos i{color:#5B7DBE; }

#losDatos i.fa-window-close{color:#F00; }

#losDatos input{font-size:15px; font-size:93.8%; }

#esRespuesta{padding:10px 0 10px 0; margin:20px 0px; }
	
#esRespuesta .linea{padding:10px 20px; background-color:#D5DEE8; color: #34495E; font-size:14px; font-size:87.5%; }
  
#esRespuesta .encabezado{padding:7px 0px; border:1px solid #D5DEE8; border-bottom:0; font-size:14px; font-size:87.5%; color: #34495E; }

#esRespuesta .lista .row{padding:5px 0px; font-size:14px; font-size:87.5%; color:#34495E; border-bottom:1px solid #D5DEE8; }

#esRespuesta .lista button{margin:10px 10px 5px 10px; font-size:15px; font-size:93.8%; padding:5px 10px; color:#34495E; }





#boleta .caja{padding:20px 30px; }

#boleta .caja .eti{color:#5B7DBE; font-size:13px; font-size:81.3%; font-weight:bold; }
#boleta .datosPr{padding:5px 5px; border-top:1px solid #D5DEE8; }
#boleta #esUsuario{font-size:15px; font-size:93.8%; line-height:150%; }



#boleta .cabecera{padding:5px 0; font-size:14px; font-size:87.5%; color: #34495E; border-bottom:1px solid #D5DEE8; }

#boleta .unidad{padding:5px 0px; font-size:14px; font-size:87.5%; color:#34495E; border-bottom:1px solid #D5DEE8; }

#boleta .controles{margin:10px 0; }

#boleta .controles button{font-size:14px; cursor: pointer;
  outline: none; font-size:87.5%; background-color: #e7e7e7; color: black;  border: none;
  box-shadow: 0 2px #999;}
#boleta .controles button:hover{background: #ddd;}


#boleta .controles button:active {
  background-color: #3e8e41;
  box-shadow: 0 2px #666;
  transform: translateY(3px);
}

#boleta .controles .fa-book{color:#15AABF; }
#boleta .controles .fa-print{color:#82C91E; }
#boleta .controles .fa-share-square{color:#B41313; }

html body#esbody div#navbar div.dropdown.derecha div#elUser.dropdown-content.show a{text-align:left !important; }

</style>
	
</head>

<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Subir"><i class="fas fa-caret-square-up"></i></button>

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
		<li>Préstamos</li>
	</ul>
	
	<div id="pantalla" class="row">    	
        
        <div id="losDatos" class="c45">        
        	<div class="row">
            	<div class="c05 cen"><i class="fa fa-user icon"></i></div>
                <div class="c90"><input id="apellido" type="text"  placeholder="Apellido"></div>
                <div class="c05 cen"><button class="borra" onClick='borrar("apellido")'><i class="fas fa-window-close"></i></button></div>
            </div>        
        	
            <div class="row">
            	<div class="c05 cen"><i class="fas fa-info icon"></i></div>
                <div class="c40"><input id="inventario" type="text"  placeholder="Inventario"></div>
                <div class="c05 cen"><button class="borra" onClick='borrar("inventario")'><i class="fas fa-window-close"></i></button></div>
                <div class="c05 cen"><i class="fas fa-underline icon"></i></div>
                <div class="c40"><input id="ubicacion" type="text"  placeholder="Ubicación"></div>
                <div class="c05 cen"><button class="borra" onClick='borrar("ubicacion")'><i class="fas fa-window-close"></i></button></div>
            </div>            
            
            <div id="esRespuesta"></div>
        </div><!--losDatos-->
                
        
        <div id="boleta" class="c55"> 
        	<div class="shadow">
            	<div class="caja">
                	<div class="row">
                    	<div class="c40"><input type="text" id="fecha"></div>
                    	<div class="c05 cen"><button id="lanzador"><img src="images/calender_48.gif" width="33" height="33" alt="Calendario"></button></div>
                        <div class="c55"> </div>
                    </div>
                	
                   	<div class="row datosPr">
                    	<div class="c100">
                        	<span class="eti">Usuario: </span>
                    		<div id="esUsuario"></div>                            
                        </div>                       
                    </div>
                    
                    <div class="row datosPr">
                    	<div class="c100"><span class="eti">Unidades</span></div>
                    </div>
                    
                    <div class="row cabecera">
                        <div class="c10 cen">Inv.</div>
                        <div class="c10 cen">Ubi.</div>
                        <div class="c65">Unidad</div>
                        <div class="c10 cen">D&iacuteas</div>
                        <div class="c05"> </div>                    
                    </div>
                    
                    <div id="llevaUn"></div>
                    
                    <div class="row controles">
                    
                    	<button id="b_presta" onClick="validarPr()"><i class="fas fa-book"></i>&nbsp;Prestar</button>
                        <button id="b_boleta" onClick="validarIm()"><i class="fas fa-print"></i>&nbsp;Boleta</button>
                        <button id="b_cancela" onClick="limpiarTodo()"><i class="fas fa-share-square"></i>&nbsp;Cancelar</button>
                    </div>
                    
                </div><!--caja-->
            </div><!--shadow-->
        </div> <!--id="boleta"-->
    
    </div> <!--id="pantalla"-->

	<div id="pie"> <?php echo $pie; ?> </div>			
	<a id="abajo" name="abajo"></a> 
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
//print_r($_COOKIE['Bib']);
echo '</div>';
?>

<script type="text/javascript">

Calendar.setup({
inputField : "fecha", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará¡ el calendario
});

window.onload = function(){
	$('b_boleta').disabled = true;
	esHoy(); 
	$('apellido').focus();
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


function soloLetras(e) {
    var key = e.keyCode || e.which;
    var tecla = String.fromCharCode(key);
    var patron = /^[A-Za-záÁéÉíÍóÓúÚñÑ\s@]+$/;
	if(patron.test(tecla)==false){e.preventDefault(); }
}

function soloNumeros(e) {
    var key = e.keyCode || e.which;
    var tecla = String.fromCharCode(key);
    var patron = /^[0123456789]+$/;
	if(patron.test(tecla)==false){e.preventDefault(); }
}

if($('apellido').addEventListener){	
	$('apellido').addEventListener("keypress",soloLetras);
	$('apellido').addEventListener("keyup",buscaApe);
	$('inventario').addEventListener("keypress",soloNumeros);
	$('inventario').addEventListener("keyup",buscaInv);
	$('ubicacion').addEventListener("keypress",soloNumeros);
	$('ubicacion').addEventListener("keyup",buscaUbi);
	
}else if($('apellido').attachEvent){	
	$('apellido').attachEvent("onkeypress",soloLetras);	
	$('apellido').attachEvent("onkeyup",buscaApe);
	$('inventario').attachEvent("onkeypress",soloNumeros);	
	$('inventario').attachEvent("onkeyup",buscaInv);
	$('ubicacion').attachEvent("onkeypress",soloNumeros);	
	$('ubicacion').attachEvent("onkeyup",buscaUbi);
}


function buscaApe(){  
	var apellido = $('apellido').value; //alert(apellido);
	var accion = "listaApe";
	if(apellido.trim().length > 0){		
		buscar("",apellido,"","",accion)
	}else if(apellido.trim()==0){$('esRespuesta').innerHTML = ""; }
}


function buscaInv(){
	var inventario = $('inventario').value;
	var ubicacion = $('ubicacion').value;
	var accion = "listaInv";	
	if(inventario.trim().length > 0){		
		buscar("","",inventario,ubicacion,accion)
	}else if(inventario.trim()==0){$('esRespuesta').innerHTML = ""; }
}


function buscaUbi(){
	var inventario = $('inventario').value;
	var ubicacion = $('ubicacion').value;
	var accion = "listaUbi";	
	if(ubicacion.trim().length > 0){		
		buscar("","",inventario,ubicacion,accion)
	}else if(ubicacion.trim()==0){$('esRespuesta').innerHTML = ""; }

}


function esHoy(){
	//Poner Fecha Automáticamente
	hoy = new Date();
	var dd = hoy.getDate();
	var mm = hoy.getMonth();
	var mm = mm + 1;
	//alert(mm);
	var aa = hoy.getYear();
	if(aa < 2000){aa += 1900;}
	
	if(dd<10){dd="0"+dd;}
	if(mm<10){mm="0"+mm;}	
	var fe= dd + "/" + mm + "/" + aa;	
	$('fecha').value = fe;
	//return fe;
}


function borrar(id){
	$(id).value = "";
	borraHijos($('esRespuesta'));
	$(id).focus();
}

</script>

</body>
</html>
