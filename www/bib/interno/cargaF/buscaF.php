<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
require '../funciones/pie.php';
setcookie('Bib[id_pagina]',6,0,'/bib/');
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
    <link href="css/buscaF.css" rel="stylesheet">
    
 	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="../funciones/basicas.js"></script>
    
    <link rel="stylesheet" href="../../calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1">
    <script type="text/javascript" src="../../calendario/calendar.js"></script>
    <script type="text/javascript" src="../../calendario/calendar-es.js"></script>
    <script type="text/javascript" src="../../calendario/calendar-setup.js"></script>
	
	<script language="javascript" type="text/javascript" src="funciones/inicio.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/subir.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tesauro.js"></script>
	<title>FALLOS: BUSCAR</title>
	
<style>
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
		<li>Jurisprudencia Civil - Primera Instancia</li>
	</ul>
       
    <div id="submenu" class="pill-nav">
      <a href="#" onClick='hacer(this,"libre")'>Buscar</a>
      <a href="#" onClick='hacer(this,"alta")'>Alta</a>
      <a href="#" onClick='hacer(this,"listAll")'>Listado</a>
      <a href="#" onClick='hacer(this,"subidos")'>Subidos</a>
    </div>
    
	<div id="datos" class="recuadro">
        <div id="busLibre">
            <div class="row">	
                <div class="c10 der"><label for="libre">Libre</label></div>
                <div class="c85"><input type="text" id="libre" placeholder="13-12345678-9"></div>
                <div class="c05"><button class="borra" onClick='borrar("libre","b")'><i class="fas fa-window-close"></i></button></div>
            </div> <!--row-->         
        </div><!--   id="busLibre"  -->
    
        <div id="losDatosF">      	
            <div class="row">	
                <div class="c10 der"><label for="expediente">Expediente</label></div>
                <div class="c85"><input type="text" id="expediente" placeholder="13-12345678-9"></div>
                <div class="c05"><button class="borra" onClick='borrar("expediente","b")'><i class="fas fa-window-close"></i></button></div>
            </div> <!--row-->
            
            <div class="row">	
                <div class="c10 der"><label for="caratula">Carátula</label></div>
                <div class="c85"><textarea id="caratula" name="caratula" style="height:50px"></textarea></div>
                <div class="c05"><button class="borra" onClick='borrar("caratula","b")'><i class="fas fa-window-close"></i></button></div>
            </div> <!--row-->
                              
            <div class="row">	
                <div class="c10 der"><label for="instancia">Tribunal</label></div>
                <div class="c42 cen"><select name="instancia" id="instancia"><option value="GC">GEJUAS</option></select></div>
                <div class="c43 cen">
                    <select name="tribunal" id="tribunal">
                        <option value="0">Seleccionar...</option><option value="1">Primero</option><option value="2">Segundo</option>
                        <option value="3">Tercero</option><option value="4">Cuarto</option>
                    </select>
                </div>
                <div class="c05"><button class="borra" onClick='borrar("tribunal","b")'><i class="fas fa-window-close"></i></button></div>
            </div> <!--row-->
            
            <div class="row">	
                <div class="c10 der"><label for="fecha">Fecha</label></div>
                <div class="c85 cen"><input type="text" id="fecha" placeholder="dd/mm/aaaa"></div>
                <div class="c05"><button id="lanzador" class="borra"><i class="fas fa-calendar-alt"></i></button></div>
            </div> <!--row-->
            
            <div class="row">	
                <div class="c10 der"><label for="juez">Juez</label></div>
                <div class="c85"><input type="text" id="juez" placeholder="Apellido"></div>
                <div class="c05"><button class="borra" onClick='borrar("juez","b")'><i class="fas fa-window-close"></i></button></div>
            </div> <!--row-->
                    
            <div class="row">	
                <div class="c10 der"><label for="web">Web</label></div>
                <div class="c85"><input type="text" id="web"></div>
                <div class="c05"><button class="borra" onClick='borrar("web","b")'><i class="fas fa-window-close"></i></button></div>
            </div> <!--row-->            
                    
            <div class="row">	
                <div class="c10 der"><label for="materia">Materia</label></div>
                <div class="c85">            	
                    <select id="materia" name="materia">
                          <option value="0">Seleccionar...</option>
                          <option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option>
                          <option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option>
                          <option value="DERECHO CIVIL">DERECHO CIVIL</option>
                          <option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option>
                          <option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option>
                          <option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option>
                          <option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option>
                    </select>
                </div>
                <div class="c05"><button class="borra" onClick='borrar("materia","b")'><i class="fas fa-window-close"></i></button></div>
            </div> <!--row-->
                    
            <div class="row">	
                <div class="c10 der"><label for="texto">Resumen</label></div>
                <div class="c85"><textarea id="texto" name="texto" placeholder="Resumen.." style="height:150px"></textarea></div>
                <div class="c05"><button class="borra" onClick='borrar("texto","b")'><i class="fas fa-window-close"></i></button></div>
            </div> <!--row-->
            
            <div class="row">
                <div class="c10 der"><label for="voz">Voces</label></div>
                <div class="c42 cen">
                    <select name="sMetodo" size="1" id="sMetodo">
                        <option value="1">Que Comience con...</option>
                        <option value="3">Que Contenga...</option>
                        <option value="2">Que Sea Igual a...</option>
                    </select>
                </div>
                <div class="c43 cen"><input type="text" id="voz"></div>	
                <div class="c05"><button class="borra" onClick='borrar("T","b")'><i class="fas fa-window-close"></i></button></div>   
            </div> <!--row-->
            
            <div class="row">
                <div class="c10 der">&nbsp;</div>
                <div class="c42" style="max-height:400px; ">
                    <div id="contador" class="linea"><span id="txtCanV"></span><span id="canVoces"></span></div>
                    <div id="listadoV"></div>  
                </div>
                <div class="c43" style="max-height:400px"><div id="lasVoces"></div></div>
                <div class="c05">&nbsp;</div>
            </div> <!--row-->
        </div><!--losDatosF-->
                   
        <div id="botonera" class="row">
            <div class="c10 der">&nbsp;</div>
            <div class="c85 botonera cen">
                <button id="babmF"  class="botonera">Buscar</button>
                <button id="blimpia" class="botonera">Limpiar</button> 
                <button id="bcancela" class="botonera">Cancelar</button>              	
            </div>
            <div class="c05">&nbsp;</div>
        </div>  
    </div><!-- id="datos" -->   
        
    <div id="listados">
    	<div class="linea der"><span class="eti">Fallos:&nbsp;&nbsp;</span><span id="esCoin" class="eti"></span><span class="eti" id="canF"></span></div>
    	<table class="filtros">
        	<tr id="tcampos">
	            <td width="5%"><input type="text" id="tt" placeholder="Trib." onKeyUp='filtrar(this,"0")'></td>
    	        <td width="7%"><input type="text" id="tf" placeholder="dd/mm/aaaa" onKeyUp='filtrar(this,"1")'></td>
                <td width="9%"><input type="text" id="te" placeholder="Expte" onKeyUp='filtrar(this,"2")'></td>
                <td width="20%"><input type="text" id="ta" placeholder="Caratula" onKeyUp='filtrar(this,"3")'></td>
                <td width="52%"><input type="text" id="tmvs" placeholder="Materia Voces Sumario" onKeyUp='filtrar(this,"4")'></td>
                <td width="6%"><!--<input type="text" id="ts" placeholder="Subidos" onKeyUp='filtrar(this,"5")'>--> </td>
              <!--  <td width="6%"><input type="text" id="tu" placeholder="Usuario" onKeyUp='filtrar(this,"6")'></td>-->
                <td width="1%"> </td>
            </tr>
        </table>
        
    	<table class="encabeza">
        	<tr>
            	<td width="5%" class="cen"><a href="#" onClick='ordena("ta")'><i class="fas fa-long-arrow-alt-up"></i></a> Tri <a href="#" onClick='ordena("td")'><i class="fas fa-long-arrow-alt-down"></i></a></td>
            	<td width="7%" class="cen"><a href="#" onClick='ordena("fa")'><i class="fas fa-long-arrow-alt-up"></i></a> Fecha <a href="#" onClick='ordena("fd")'><i class="fas fa-long-arrow-alt-down"></i></a></td>
                <td width="9%" class="cen"><a href="#" onClick='ordena("ea")'><i class="fas fa-long-arrow-alt-up"></i></a> Expte <a href="#" onClick='ordena("ed")'><i class="fas fa-long-arrow-alt-down"></i></a></td>
                <td width="20%"><a href="#" onClick='ordena("ca")'><i class="fas fa-long-arrow-alt-up"></i></a> Carátula <a href="#" onClick='ordena("cd")'><i class="fas fa-long-arrow-alt-down"></i></a></td>
                <td width="52%">Materia + Voces + Sumario + Usuario</td>
                <td width="6%" class="cen"><a href="#" onClick='ordena("sa")'><i class="fas fa-long-arrow-alt-up"></i></a> Subi <a href="#" onClick='ordena("sd")'><i class="fas fa-long-arrow-alt-down"></i></a></td>
                <!--<td width="6%"><a href="#" onClick='ordena("ua")'><i class="fas fa-long-arrow-alt-up"></i></a> Usuario <a href="#" onClick='ordena("ud")'><i class="fas fa-long-arrow-alt-down"></i></a></td>-->
                <td width="1%"> </td>
            </tr>        
        </table>
        <table id="esTabla"></table>
    </div> <!--id = listados-->
    
    <div id="esRespuesta"></div>
    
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
print_r($_COOKIE['Bib']);
echo '</div>';
?>


<script type="text/javascript">

Calendar.setup({
inputField : "fecha", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará¡ el calendario
});

function hacer(o,accion){	
	var A = $('submenu').getElementsByTagName("A");
	var i = 0;	
	for(i=0; i < A.length; i++){A[i].className = ""; }
	o.className = "active";
	borraHijos($('esTabla'));
	borraHijos($('esRespuesta'));
	limpiar();
	$('busLibre').style.display = "none";
	$('losDatosF').style.display = "none";
	$('datos').style.display = "none";
	$('bcancela').disabled = true;
	$('listados').style.display = "none"
	$('libre').value = "";
	
	var babmF = $('babmF');
	var blimpia = $('blimpia');
			
	if(accion=="alta"){
		$('losDatosF').style.display = "block";
		babmF.innerHTML  = "Grabar";
		babmF.onclick = eval(function(){validar("",accion)});
		blimpia.onclick = eval(function(){limpiar()});
	}
	
	if(accion=="libre"){
		$('busLibre').style.display = "block";
		babmF.innerHTML  = "Buscar";
		babmF.onclick = eval(function(){validar("",accion)});
		blimpia.onclick = eval(function(){
			limpiar();
			borraHijos($('esRespuesta'));
			$('libre').value = "";
		});
		
		$('libre').focus();		
	}
	
	if(accion == "alta" || accion == "libre"){
		$('datos').style.display = "block"; 
		if(accion == "alta"){$('expediente').focus(); }
		if(accion == "libre"){$('libre').focus(); }
	}
		
	if(accion=="listAll" || accion=="subidos"){		
		var I = $('tcampos').getElementsByTagName("INPUT");
		var k = 0;
		for(k=0; k < I.length; k++){I[k].value = ""; }
		$('listados').style.display = "block";
		buscaF('','','','','','','','','','','','','',accion);
	}// accion=="listAll"	
}

window.onload = function(){
	//esHoy(); 
	//$('apellido').focus();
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


function limpiar(){
	var o = $('losDatosF');
	
	var inputs = o.getElementsByTagName("INPUT");
	for(var i = 0; i < inputs.length; i++){
   		if(inputs[i].getAttribute('type') == 'text'){inputs[i].value = ""; }
   }
   
   var areas = o.getElementsByTagName("TEXTAREA");
   for(var i = 0; i < areas.length; i++){areas[i].value = ""; }
   
   $('tribunal').value = "0";
   $('materia').value = "0";
   
   borrar("T","l");
}


function borrar(id,accion){
	var o = $(id);
	
	if(id=="T"){
		$('sMetodo').value = "1";
		$('voz').value = "";
		$('txtCanV').innerHTML = "";
		$('canVoces').innerHTML = "";
		borraHijos($('listadoV'));
		borraHijos($('lasVoces'));
		if(accion=="b"){$('voz').focus(); }
	}else{
		if(o.type=="text" || o.type=="textarea"){o.value = ""; }
		if(id=="tribunal" || id=="materia"){o.value = "0"}
		if(accion=="b"){o.focus();}	
	}
	
	if(accion=="l"){$('fecha').value="";}
	return;
		
}


if($('expediente').addEventListener){	
	$('expediente').addEventListener("keypress",soloNumeros);
	$('expediente').addEventListener("keyup",veCuij);
	
	$('libre').addEventListener("keyup", function(e){
		var li = $('libre').value.trim();
		if(li.length > 0){
			var key = e.keyCode || e.which;
			if(key==13){validar("","libre")}
		}
	});
	
	$('voz').addEventListener("keypress", function(e){
		var v = $('voz').value;
		if(v.length > 2){
			var key = e.keyCode || e.which;
			if(key==13 && v.length > 2){buscaVoz(); }
		}else{borraHijos($('listadoV')); }
	});
	
	//$('fecha').addEventListener("change",veFec);
	
}else if($('expediente').attachEvent){	
	$('expediente').attachEvent("onkeypress",soloNumeros);	
	$('expediente').attachEvent("onkeyup",veCuij);
	
	$('libre').attachEvent("onkeyup", function(e){
		var li = $('libre').value.trim();
		if(li.length > 0){
			var key = e.keyCode || e.which;
			if(key==13){validar("","libre")}
		}
	});
	
	$('voz').attachEvent("onkeypress", function(e){
		var v = $('voz').value;
		if(v.length > 2){
			var key = e.keyCode || e.which;
			if(key==13 && v.length > 2){buscaVoz(); }
		}else{borraHijos($('listadoV')); }
	});
	//$('voz').attachEvent("onkeyup",buscaVoz);
}

function veCuij(e){
	// 13-12345678-9
	var key = e.keyCode || e.which;
    if(key === 13){
		var ex = $('expediente').value.trim();
		var patron = /^13\-[0123456789]{8}\-[0123456789]{1,2}$/;
		if(patron.test(ex)===false){
		//	var msg = "Ingresar Expediente Válido\n"; 
			e.preventDefault();
		//	alert(msg); $('expediente').focus(); return; 
		}else{
			var accion = "antes";
			buscaF('','',ex,'','','','','','','','','','',accion);
		}
	}
}

function soloNumeros(e) {
    var key = e.keyCode || e.which;
    var tecla = String.fromCharCode(key);
    var patron = /^[0123456789\-\/]+$/;
	if(patron.test(tecla)==false){e.preventDefault(); }
}

</script>

</body>
</html>
