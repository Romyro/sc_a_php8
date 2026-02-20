<?php
error_reporting(E_ALL);
// session_start();
header('Content-Type: text/html; charset=UTF-8');
//require '../funciones/pie.php';
//$_SESSION['id_pagina']=1;
//setcookie('Bib[id_pagina]',1,0,'/bib/');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../../fuentes/awesome/css/all.css" rel="stylesheet">  
    <link rel='stylesheet' id='font-css'  href='https://fonts.googleapis.com/css?family=Roboto%3A400%2C300italic%2C300%2C100italic%2C100%2C400italic%2C500%2C500italic%2C700%2C700italic%2C900%2C900italic&#038;ver=1.0' media='all' />

    <link href="../css/grilla.css" rel="stylesheet">
	<link href="consulta/css/consulta.css" rel="stylesheet">
	
	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="consulta/funciones/inicio.js"></script>
    <script language="javascript" type="text/javascript" src="consulta/funciones/consulta.js"></script>
   
    <!--<link href="../../css/base.css" rel="stylesheet">
       
 	
	
	-->

	<title>EXTERNO DOCTRINA</title>
	
<style>
.dato, .datot {
  background-color: #FFFFFF;
  padding: 5px 15px;
  border-bottom: 1px solid #CAD8E9;
  text-align: justify;
}

.titulo{font-weight:bold; font-size: 106.3%; }
.tema{font-size:95%;}

.tema .datot{padding-left:10px; padding-right:10px; }

.identifica div{font-weight:bold; }

.identifica div a, 
.tema a,
.unidad .dato a{color:#4366AB; font-weight:600;  text-decoration:none;}

.tema .indice{font-weight:bold; }
.enlace{color: #4366AB;
text-decoration: none;
font-size: 14px;
padding: 1px 2px 1px 25px;
cursor:pointer; 
}
.enlace:hover{ background-color:#FFF; }

a{
  text-decoration: none;
 /* color: #0074D9;*/
}

.underline{
  position: relative;
}

.underline::before{
  content: '';
  position: absolute;
  bottom: 0;
  right: 0;
  width: 0;
  height: 1px !important;
  background-color: #4366AB;
  transition: width 0.6s cubic-bezier(0.25, 1, 0.5, 1);
}

.top{
	margin:0; 
	background-color:#0062A9; 
	color:#FFF;
	border-bottom:40px solid #306296;
}

.top .row div h1{
color: #fff;
text-shadow: 0 2px 2px rgba(0, 0, 0, 0.5);
font-weight: 700;
padding: 2vw 7vw;
font-size:46px;
margin-bottom: .3em;
display:block;
}


@media (hover: hover) and (pointer: fine) {
  .underline:hover::before{
    left: 0;
    right: auto;
    width: 100%;
  }
}

</style>
</head>
<body>
    <div class="header">
    <img src="../images/logo.png" width="258.75" height="60" alt="Poder Judicial Mendoza">
<!--<img src="../../images/logo_biblio.png" width="432" height="87" alt="Poder Judicial Mendoza" class="responsive">-->
       
    </div>
    
    <div class="topnav" id="esTopnav">
        <a href="#">INSTITUCIONAL</a>
        <a href="#">DEPENDENCIAS</a>
        <a href="#">FUEROS</a>
        <a href="#">INFORMACIÓN</a>
        <a href="#">PROFESIONALES</a>
        <a href="javascript:void(0);" class="icon" onclick="menuResponsive()">
          <i class="fas fa-bars"></i>
        </a>
    </div>

	<div class="top">
    	<ul class="breadcrumb">
            <li><a href="http://www2.jus.mendoza.gov.ar/bib/interno/index.php">Biblioteca Martín Zapata</a></li>
            <li>Doctrina</li>
        </ul>
    
    	<div class="row">
        	<div class="c63">
            	<h1>Biblioteca Martín Zapata</h1>
            </div>
            <div class="c37"></div>
        </div>
    </div><!--class = "top"-->
		  
	<div class="main">
    
    
    
    
    
    
    
    
        
        
        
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
                <div class="c80"><select id="sForma"><option value="no">Que contenga...</option><option value="igual">Que contenga exactamente...</option></select> </div>
                <div class="c05"> </div>	
            </div>
            
            <div id="uno" class="row" style="display: none;">
                <div class="c15 der"><label for="dato">Dato a buscar</label></div>
                <div class="c80"><input type="text" id="dato"></div>
                <div class="c05"> </div>	
            </div>	
            
         	<div id="dos" class="row" style="display: block;">
                <div class="c15 der"><label for="ape">Dato a buscar</label></div>
                <div class="c40"><input type="text" id="tit" placeholder="Título"></div>
                <div class="c40"><input type="text" id="ape" placeholder="Apellido"></div>
                <div class="c05"> </div>	
            </div>	           
              <!-- 
            <div id="dos" class="row" style="display: block;">
                <div class="c15 der"><label for="ape">Dato a buscar</label></div>
                <div class="c27"><input type="text" id="tit" placeholder="Título"></div>
                <div class="c27"><input type="text" id="ape" placeholder="Apellido"></div>
                <div class="c26"><input type="text" id="editorial" placeholder="Editorial"></div>
                <div class="c05"> </div>	
            </div>	   
             --> 
            
            
            <div class="row">
                <div class="c15 der"><label for="sA">Desde </label></div>
                <div class="c80">
                    <select id="sA">
                        <option value="0" selected="">Todos</option>
                    </select>
                </div>
                <div class="c05"> </div>	
            </div>
    
            <div class="row">
                <div class="c15 der"><label for="listaBus">Sus búsquedas </label></div>
                <div class="c80" id="listaBus"></div>
                <div class="c05"> </div>	
            </div>
            
            <div class="row">
                <div class="c15 der"> </div>
                <div class="c80"> </div>
                <div class="c05"> </div>	
            </div>
            
            <div class="row">
                <div class="c15 der"></div>
                <div class="c80">            
                    <input type="button" id="botBus" value="Buscar" class="boton">   
                    <input type="button" id="botLimp" value="Limpiar" class="boton" onclick="limpiar()"></div>
                <div class="c05"> </div>	
            </div>
        </div><!--class="containerF"-->
        
        
        <div id="esRespuesta"></div>
	
    </div><!--class="main"-->






<script type="text/javascript" language="javascript">

// ** inicio.js

var antes = getCookie('_busquedas');
if(antes != null && antes != ""){$('listaBus').innerHTML = armarAntes(antes); }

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
			if(tit!=""){validar(); } 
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
		
}else if($('botBus').attachEvent){
	$('botBus').attachEvent("onclick",validar); 
	
}



</script>

</body>
</html>
