<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" >
   
	<title>Accesos</title>
    
<style>

* {
  box-sizing: border-box;
}

body {
  font-family: Arial;
  padding: 5px 30px;
  background: #f1f1f1;
}

/* Header/Blog Title */
.header {
  /*padding: 10px;
  text-align: center;
  background: white;*/
}

.header {
  overflow: hidden;
  background-color: #f1f1f1;  
  margin-bottom: 10px;
}

.header h1 {
  font-size: 30px;
}

.header a {
  float: left;
  color: black;
  text-align: center;
  padding: 12px;
  text-decoration: none;
  font-size: 18px; 
  line-height: 25px;
  border-radius: 4px;
}

.header a.logo {
  font-size: 25px;
  font-weight: bold;
  padding: 0;
}

.header a:hover {
  background-color: #ddd;
  color: black;
}

.header a.active {
  background-color: dodgerblue;
  color: white;
}

.header-right {
  float: right;
}
.header-right a{

}
@media screen and (max-width: 500px) {
  .header a {
    float: none;
    display: block;
    text-align: left;
  }
  
  .header-right {
    float: none;
  }
}
/* Style the top navigation bar */
.topnav {
  overflow: hidden;
  background-color: #333;
}

/* Style the topnav links */
.topnav a {
  float: left;
  display: block;
  color: #f2f2f2;
  text-align: center;
  padding: 14px 30px;
  text-decoration: none;
}

/* Change color on hover */
.topnav a:hover {
  background-color: #ddd;
  color: black;
}

/* Create two unequal columns that floats next to each other */
/* Left column */
.leftcolumn {   
  float: left;
  width: 80%;
}

/* Right column */
.rightcolumn {
  float: left;
  width: 20%;
  background-color: #f1f1f1;
  padding-left: 20px;
}

/* Fake image */
.fakeimg {
 /* background-color: #aaa;*/
  width: 100%;
  padding: 10px 5px;
}

/* Add a card effect for articles */
.card {
  background-color: white;
  padding: 20px;
  margin-top: 20px;
}

/* Clear floats after the columns */
.row::after {
  content: "";
  display: table;
  clear: both;
}

/* Footer */
.footer {
  padding: 20px;
  text-align: center;
  background: #ddd;
  margin-top: 20px;
}

/* Responsive layout - when the screen is less than 800px wide, make the two columns stack on top of each other instead of next to each other */
@media screen and (max-width: 800px) {
  .leftcolumn, .rightcolumn {   
    width: 100%;
    padding: 0;
  }
}

/* Responsive layout - when the screen is less than 400px wide, make the navigation links stack on top of each other instead of next to each other */
@media screen and (max-width: 400px) {
  .topnav a {
    float: none;
    width: 100%;
  }
}


td input {
  background-image:url(../ejemplos/searchicon.png);
  background-position: 10px 10px;
  background-repeat: no-repeat;
  width: 100%;
  font-size: 15px;
  padding: 12px 20px 12px 40px;
  border: 1px solid #ddd;
  margin-bottom: 12px;
  border-radius: 4px;
}

#myTable {
  border-collapse: collapse;
  width: 100%;
  border: 1px solid #ddd;
  border-radius: 4px;
}

#myTable th, #myTable td {
  text-align: left;
  padding: 12px 5px 12px 10px;
}

#myTable td {
	font-size:15px; 
}
#myTable tr {
  border-bottom: 1px solid #ddd;
}

#myTable tr:hover {
  background-color:#39F; 
  color:#FFF; 
  cursor:pointer; 
}

.tarea{ width:20%; }
.descr{ width:25%; }
.web{ width:55%; }


/*.scrollNavigation, */
#bTop, #bPie {
  position: fixed;
  right: 0px;
  z-index: 99;
  font-size: 16px;
  border: none;
  outline: none;
  color: white;
  cursor: pointer;
  padding: 12px;
  border-radius: 4px;
}

#bTop {
  bottom: 80px;
  background-color:#999;
}

#bPie {
  bottom: 35px;
  background-color:#999;
}

#bTop.habilitado,
#bPie.habilitado {
	background-color:red; 

}

.accordion {
  background-color: #eee;
  color: #444;
  cursor: pointer;
  padding: 18px;
  width: 100%;
  border: none;
  text-align: left;
  outline: none;
  font-size: 15px;
  transition: 0.4s;
}

.active, .accordion:hover {
  background-color: #ccc;
}

.accordion:after {
  content: '\002B';
  color: #777;
  font-weight: bold;
  float: right;
  margin-left: 5px;
}

.active:after {
  content: "\2212";
}

.panel {
  padding: 0 18px;
  background-color: white;
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.2s ease-out;
}

/* RELOJ */

.icon-large {
	width: 192px;
	height: 192px;
	border-radius: 38px;
	/* position: absolute;
	top: 50%;
	left: 50%;
	transform: translate(50%, 50%);*/
}

.icon-clock {
	overflow: hidden;
	background: #dde1e7;
	border-radius: 50%;
	box-shadow: -5px -5px 10px #ffffff73,
	  4px 4px 7px rgba(94, 104, 121, 0.288);
}

.clock {
	width: 192px;
	height: 192px;
	border-radius: 50%;
	background: #f1f1f1;
	position: absolute;
	/*top: 50%;
	left: 50%;
	transform: translate(-50%, -50%);*/
	box-shadow: inset 3px 3px 7px #babecc,
	  inset -5px -5px 15px #ffffff73;
}
.clock ol {
	list-style-type: none;
	width: 100%;
	height: 100%;
	position: relative;
	margin: 0;
	padding: 0;
}
.clock ol li {
	counter-increment: labelCounter;
	position: absolute;
	font-size: 1.25em;
}
.clock ol li:before {
	font-family: "Helvetica";
	content: counter(labelCounter) "";
}
.clock ol li:nth-child(1) {
	right: 55px;
	top: 20px;
}
.clock ol li:nth-child(2) {
	right: 25px;
	top: 50px;
}
.clock ol li:nth-child(3) {
	right: 12px;
	top: 85px;
}
.clock ol li:nth-child(4) {
	right: 25px;
	top: 125px;
}
.clock ol li:nth-child(5) {
	right: 55px;
	top: 150px;
}
.clock ol li:nth-child(6) {
	right: 90px;
	top: 160px;
}
.clock ol li:nth-child(7) {
	right: 125px;
	top: 150px;
}
.clock ol li:nth-child(8) {
	right: 155px;
	top: 125px;
}
.clock ol li:nth-child(9) {
	right: 165px;
	top: 85px;
}
.clock ol li:nth-child(10) {
	right: 150px;
	top: 50px;
}
.clock ol li:nth-child(11) {
	right: 120px;
	top: 20px;
}
.clock ol li:nth-child(12) {
	right: 85px;
	top: 10px;
}

@-webkit-keyframes spin {
	100% {
		transform: rotate(360deg);
	}
}

@keyframes spin {
	100% {
		transform: rotate(360deg);
	}
}
#hour {
	width: 14px;
	height: 14px;
	border-radius: 50%;
	background: #303030;
	position: absolute;
	top: 50%;
	left: 50%;
	margin-top: -7px;
	margin-left: -7px;
}
#hour:before, #hour:after {
	content: "";
	display: block;
	position: absolute;
}
#hour:before {
	width: 8px;
	height: 65px;
	border-radius: 4px;
	background: #303030;
	position: absolute;
	bottom: 2px;
	left: 50%;
	transform: translate(-50%, 0);
}

#min {
	width: 0;
	height: 0;
	border-radius: 50%;
	background: #303030;
	position: absolute;
	top: 50%;
	left: 50%;
}
#min:before, #min:after {
	content: "";
	display: block;
	position: absolute;
}
#min:before {
	width: 6px;
	height: 90px;
	border-radius: 4px;
	background: #303030;
	position: absolute;
	bottom: 2px;
	left: 50%;
	transform: translate(-50%, 0);
}

#sec {
	width: 4px;
	height: 4px;
	border-radius: 50%;
	background: #dd3e1c;
	border: 2px solid #e13e1b;
	position: absolute;
	top: 50%;
	left: 50%;
	margin-top: -4px;
	margin-left: -4px;
}
#sec:before, #sec:after {
	content: "";
	display: block;
	position: absolute;
}
#sec:before {
	width: 2px;
	height: 105px;
	border-radius: 4px;
	background: #e13e1b;
	position: absolute;
	bottom: -12px;
	left: 50%;
	transform: translate(-50%, 0);
}
/* Fin Reloj */


</style>


</head>
<body id="esBody">
   <!--
    https://www.w3schools.com/howto/tryit.asp?filename=tryhow_css_blog_layout
   	https://www.w3schools.com/howto/howto_css_responsive_header.asp
   --> 	   
   <a id="bTop" href="#top"><i class="fa-solid fa-arrow-up"></i></a>
   <a id="bPie" href="#esPie" class="habilitado"><i class="fa-solid fa-arrow-down"></i></a>

  
    <a id="top"></a>
    <div class="header">
    	<a href="https://jusmendoza.gob.ar/" class="logo" title="Poder Judicial Mendoza" target="_blank">
        	<img src="images/cropped-logo-home-2-1.png"  height="60px" alt="Logo">
        </a> 
             
        <div class="header-right">
        
            <a href="https://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/listas.php" title="Listas" target="_blank">
                <i class="fa-solid fa-gavel"></i> Listas Diarias
            </a>  
            <a href="https://jusmendoza.gob.ar/biblioteca-judicial/" title="Biblioteca" target="_blank">
                <i class="fa-solid fa-book-open-reader"></i> Biblioteca
            </a>
            <a href="https://wwwjuri.jus.mendoza.gov.ar/guia_judicial/" title="Guía Judicial" target="_blank">
                <i class="fa-solid fa-id-card"></i> Guía Judicial
            </a>
            
        	<!--<h1>Mis Páginas Judiciales</h1>
        	<p>Página Responsive.</p>-->
        </div>    
    </div>

    <div class="topnav">
      <a href="https://jusmendoza.gob.ar/" target="_blank">Inicio</a>
      <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/doctrina/consulta/consultar.php" target="_blank">Doctrina</a>
      <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php" target="_blank">Jurisprudencia</a>
      <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php" style="float:right">Biblio Interno</a>
    </div>

    <div class="row">
    
        <div class="leftcolumn">
        	
            <div class="card">
            	<h2>Accesos Directos</h2>
                <h5 id="esHoy">Title description, Dec 7, 2017</h5>
                
               <!-- <input type="text" id="myInput" onkeyup="myFunction()" placeholder="Buscar Tarea..." title="Escribir Tarea">-->
                
                <table>
                	<tr>
                    	<td class="tarea">
                        	<input type="text" id="esTarea" onkeyup="myFunction()" placeholder="Buscar Tarea..." title="Escribir Tarea">                        </td>
                    	<td class="descr">
                        	<input type="text" id="esDescr" onkeyup="myFunction()" placeholder="Buscar Descripcion..." title="Escribir Descripción">
                        </td>
                    	<td class="web">
                        	<input type="text" id="esWeb" onkeyup="myFunction()" placeholder="Buscar web..." title="Escribir web">                        </td>
                    </tr>  
                    <tr><td colspan="3" id="coincidencias"></td></tr>                  
                </table>
                
                
                
                <table id="myTable">
                  	<tr class="header">
                    	<th onclick="sortTable(0)" class="tarea">Tarea</th>
                        <th onclick="sortTable(1)" class="descr">Descripción</th>
                        <th onclick="sortTable(2)" class="web">Enlace</th>
                    </tr>
                                
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Consultar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://jusmendoza.gob.ar/biblioteca-judicial/jurisprudencia/','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Consultar en iframe</td>
                        <td>https://jusmendoza.gob.ar/biblioteca-judicial/jurisprudencia/</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/jur/neojurisp/jueces.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Avanzado 1</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/jur/neojurisp/jueces.php</td>
                    
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/bib/neojurisp/jueces.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Avanzado 2</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/bib/neojurisp/jueces.php</td>
                    
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/jur/interno/administrar/subir.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Administrar - Corte y Cámaras</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/jur/interno/administrar/subir.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/jur/interno/basico/nuevo.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Básico - Cargar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/jur/interno/basico/nuevo.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/jur/neobasico/jueces.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Básico - Consultar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/jur/neobasico/jueces.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/jur/interno/cargar/alta.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Corte Sala Uno - Cargar - Nuevo</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/corte/interno/salauno/carga.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/corte/interno/salauno/carga.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Corte Sala Uno - Cargar - Anterior</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/corte/interno/salauno/carga.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/corte/interno/cargas/carga.php#','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Corte Sala Dos - Cargar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/corte/interno/cargas/carga.php#</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/camarasjuris/interno/carga/carga.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Cámaras Civiles - Cagar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/camarasjuris/interno/carga/carga.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/camarasjuris/externo/index.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Cámaras Civiles - Externo</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/camarasjuris/externo/index.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/tesauro/index.php','_blank')">
                    	<td>Tesauro</td>
                        <td>Consultar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/tesauro/index.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/datosIni.php','_blank')">
                    	<td>Ofi. Jurisp.</td>
                        <td>Inicio</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/datosIni.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/index.php','_blank')">
                    	<td>Ofi. Jurisp.</td>
                        <td>Inicio</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/index.php<br>Usuario: jurispr - Pass: cargaj</td>
                    </tr>
                                        
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/modelo/inicializar.php','_blank')">
                    	<td>Inicializar</td>
                        <td>Inicializar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/modelo/inicializar.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/plenarios.php','_blank')">
                    	<td>Plenarios</td>
                        <td></td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/plenarios.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://jusmendoza.gob.ar/biblioteca-judicial/plenarios/','_blank')">
                    	<td>Plenarios en Iframe</td>
                        <td></td>
                        <td>https://jusmendoza.gob.ar/biblioteca-judicial/plenarios/</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/index.php','_blank')">
                    	<td>Boletín Diario</td>
                        <td>Cargar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/index.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/bib/boletin/boletin.php','_blank')">
                    	<td>Boletín Diario</td>
                        <td>Visualizar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/bib/boletin/boletin.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://jusmendoza.gob.ar/biblioteca-judicial/boletin-diario/','_blank')">
                    	<td>Boletín Diario</td>
                        <td>Visualizar en Iframe</td>
                        <td>https://jusmendoza.gob.ar/biblioteca-judicial/boletin-diario/</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/confeccionar.php','_blank')">
                    	<td>Boletín Diario</td>
                        <td>Confeccionar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/confeccionar.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/bib/interno/consulta/consulta.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Consultar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/bib/interno/consulta/consulta.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/bib/interno/prestamos/prestamos.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Prestar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/bib/interno/prestamos/prestamos.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/bib/interno/prestamos/devoluciones.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Devolver</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/bib/interno/prestamos/devoluciones.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/bib/interno/prestamos/movimientos.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Movimientos</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/bib/interno/prestamos/movimientos.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/bmz01/modelo.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Cargar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/bmz01/modelo.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/normalizar/index.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Inventarios / Ubicaciones. Vacios</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/normalizar/index.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Clientes</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/bib/interno/estadistica/estadistica.php','_blank')">
                    	<td>Estadística</td>
                        <td>Consultar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/bib/interno/estadistica/estadistica.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/acordadas/acordadas.php','_blank')">
                    	<td>Acordadas</td>
                        <td>Consultar / Cargar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/acordadas/acordadas.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/axo1/busquedas.php','_blank')">
                    	<td>Anexo</td>
                        <td>Consultas</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/axo1/busquedas.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/axo1/abm_ejemplar.php','_blank')">
                    	<td>Anexo</td>
                        <td>Cargar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/axo1/abm_ejemplar.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/dvds/index.php','_blank')">
                    	<td>Varios</td>
                        <td>DVDs - Gestión</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/dvds/index.php</td>
                    </tr>
                </table>
          </div>
        
        
        	<div id="old">
				
            
        	</div>
            
       	  <!--<div class="card">
        		<h2>TITLE HEADING</h2>
        		<h5>Title description, Dec 7, 2017</h5>
        		<div class="fakeimg" style="height:200px;">Image</div>
        		<p>Some text..</p>
        		<p>Sunt in culpa qui officia deserunt mollit anim id est laborum consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.</p>
        	</div>-->
            
            
                
                
                
     

<div class="card">
<button class="accordion">Accesos Antiguos</button>
<div class="panel">
<table id="antes">
	<tr>
		<td>&nbsp;</td><td>&nbsp;</td>
	</tr>
	<tr>
		<td>Inicio OLD 1</td>
		<td>https://www.jus.mendoza.gov.ar/</td>
	</tr>
	<tr>
		<td>Inicio OLD 0</td>
		<td>https://www2.jus.mendoza.gov.ar/</td>
	</tr>
	<tr>
		<td>Boletín Diario - Visualizar</td>
		<td>https://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php</td>
	</tr>
	<tr>
		<td>Doctrina - Externo</td>
		<td>https://www2.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php</td>
	</tr>
	<tr>
		<td>Acordadas - Cargar</td>
		<td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/ac/index.php</td>
	</tr>
	<tr>
		<td>Boletín MENDOZA</td>
		<td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/mendoza.php</td>
	</tr>
	<tr>
		<td>Doctrina - Consulta - Martín Zapata</td>
		<td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/buscar/busqueda.php</td>
	</tr>
	<tr>
		<td>Doctrina - Corte</td>
		<td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/corte/busqueda.php</td>
	</tr>
	<tr>
		<td>Doctrina - Prestamos - Gestión</td>
		<td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/prestamos2/index.php</td>
	</tr>
	<tr>
		<td>Cámaras Civiles - Administrar OLD</td>
		<td>https://www2.jus.mendoza.gov.ar/camarasjuris/administrar/index.php</td>
	</tr>
	<tr>
		<td>Cámaras Civiles - Cagar</td>
		<td>https://www2.jus.mendoza.gov.ar/camarasjuris/interno/carga/carga.php</td>
	</tr>
	<tr>
		<td>Suprema Corte - Administrar OLD</td>
		<td>https://www2.jus.mendoza.gov.ar/corte2/administrar/listado.php</td>
	</tr>
	<tr>
		<td>Plenarios</td>
		<td>https://www2.jus.mendoza.gov.ar/fallos/plenarios/index.php</td>
	</tr>
	<tr>
		<td>Guía Judial</td>
		<td>https://www2.jus.mendoza.gov.ar/guia/busqueda.php</td>
	</tr>
	<tr>
		<td>Jurisprudencia OLD</td>
		<td>https://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php</td>
	</tr>
</table>
</div>
<button class="accordion">Accesos Viejos - Todos</button>
<div class="panel">
	<table id="t_antes" border="1" summary="Los Sitios más ussados por mi" width="99%">
		<caption>
			Sitios Internos
		</caption>
		<tr>
			<td width="18%"></td>
			<td width="42%"></td>
			<td width="40%"></td>
                    </tr>
                    
                    <tr>
			<td>Inicio OLD 0</td>
                        <td>http://www2.jus.mendoza.gov.ar/</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/" target="_blank">http://www2.jus.mendoza.gov.ar/</a></td>
                    </tr>
                    
                    <tr>
			<td>Inicio OLD 1</td>
                        <td>http://www.jus.mendoza.gov.ar/</td>
                        <td><a href="http://www.jus.mendoza.gov.ar/" target="_blank">http://www.jus.mendoza.gov.ar/</a></td>
                    </tr>
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
		  <td>Jurisprudencia NEO</td>
                        <td>https://www2.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php</td>
                        <td><a href="https://www2.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php" target="_blank">https://www2.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php</a></td>
                    </tr>
                    
                    <tr>
		  <td>Jurisprudencia NEO en iframe</td>
                        <td>https://jusmendoza.gob.ar/biblioteca-judicial/jurisprudencia/</td>
                        <td><a href="https://jusmendoza.gob.ar/biblioteca-judicial/jurisprudencia/" target="_blank">https://jusmendoza.gob.ar/biblioteca-judicial/jurisprudencia/</a></td>
                    </tr>
                    
                    <tr>
			<td>Jurisprudencia OLD</td>
                        <td>http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php</a></td>
                    </tr>
                    
                    <tr>
		  <td>Jurisprudencia Administrar NEO</td>
                        <td>https://www2.jus.mendoza.gov.ar/jur/interno/administrar/subir.php</td>
                        <td><a href="https://www2.jus.mendoza.gov.ar/jur/interno/administrar/subir.php" target="_blank">https://www2.jus.mendoza.gov.ar/jur/interno/administrar/subir.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Suprema Corte - Administrar OLD</td>
                        <td>http://www2.jus.mendoza.gov.ar/corte2/administrar/listado.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/corte2/administrar/listado.php" target="_blank">http://www2.jus.mendoza.gov.ar/corte2/administrar/listado.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Suprema Corte Sala Uno - Cargar</td>
                        <td>http://www2.jus.mendoza.gov.ar/corte/interno/salauno/carga.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/corte/interno/salauno/carga.php" target="_blank">http://www2.jus.mendoza.gov.ar/corte/interno/salauno/carga.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Suprema Corte Sala Dos - Cargar</td>
                        <td>http://www2.jus.mendoza.gov.ar/corte/interno/cargas/carga.php#</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/corte/interno/cargas/carga.php#" target="_blank">http://www2.jus.mendoza.gov.ar/corte/interno/cargas/carga.php#</a></td>
                    </tr>
                    
                    <tr>
			<td>C&aacute;maras Civiles - Administrar OLD</td>
                        <td>http://www2.jus.mendoza.gov.ar/camarasjuris/administrar/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/camarasjuris/administrar/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/camarasjuris/administrar/index.php</a></td>
                    </tr>
                    
                    <tr>
			<td>C&aacute;maras Civiles - Cagar</td>
                        <td>http://www2.jus.mendoza.gov.ar/camarasjuris/interno/carga/carga.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/camarasjuris/interno/carga/carga.php" target="_blank">http://www2.jus.mendoza.gov.ar/camarasjuris/interno/carga/carga.php</a></td>
                    </tr>
                    
                    <tr>
		  <td>C&amaras Civiles - Externo</td>
                        <td>http://www2.jus.mendoza.gov.ar/camarasjuris/externo/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/camarasjuris/externo/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/camarasjuris/externo/index.php</a></td>
                    </tr>
                    
                    <tr>
		  <td>Inicializar</td>
                        <td>http://www2.jus.mendoza.gov.ar/modelo/inicializar.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/modelo/inicializar.php" title="Inicializa" target="_blank">http://www2.jus.mendoza.gov.ar/modelo/inicializar.php</a></td>
                    </tr>
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
			<td>Plenarios</td>
                        <td>http://www2.jus.mendoza.gov.ar/fallos/plenarios/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/fallos/plenarios/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/fallos/plenarios/index.php</a></td>
                    </tr>
                    
                    <tr>
			
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
			<td>Bolet&iacute;n Diario - Carga</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/index.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Bolet&iacute;n Diario - Confeccionar</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/confeccionar.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/confeccionar.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/confeccionar.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Bolet&iacute;n Diario - Visualizar</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php</a></td>
                    </tr>
                    
                    <tr>
		  <td>Bolet&iacute;n MENDOZA </td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/mendoza.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/mendoza.php" title="Mendoza" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/mendoza.php</a></td>
                    </tr>
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
			<td>Oficina de Jurisprudencia</td>
                        <td>http://www2.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/datosIni.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/datosIni.php" target="_blank">http://www2.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/datosIni.php</a></td>
                    </tr>
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>http://www2.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/index.php</a><br>Usuario: jurispr - Pass: cargaj</td>
                    </tr>
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
			<td>Carga - Doctrina</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/bmz01/modelo.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/bmz01/modelo.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/bmz01/modelo.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Clientes</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php" target="_blank" title="Clientes">http://www2.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Doctrina - Corte</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/corte/busqueda.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/corte/busqueda.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/corte/busqueda.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Doctrina - Externo</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Doctrina - Consulta - Mart&iacute;n Zapata</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/buscar/busqueda.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/buscar/busqueda.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/buscar/busqueda.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Doctrina - Inv. / Ubica. Vacios</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/normalizar/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/normalizar/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/normalizar/index.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Doctrina - Prestamos - Gesti&oacute;n</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/prestamos2/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/prestamos2/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/prestamos/index.php</a></td>
                    </tr>
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
			<td>Anexo - Consultas</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/axo1/busquedas.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/axo1/busquedas.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/axo1/busquedas.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Anexo - Carga</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/axo1/abm_ejemplar.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/axo1/abm_ejemplar.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/axo1/abm_ejemplar.php</a></td>
                    </tr>
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
			<td>Tesauro</td>
                        <td>http://www2.jus.mendoza.gov.ar/tesauro/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/tesauro/index.php" target="_blank" title="Tesauro">http://www2.jus.mendoza.gov.ar/tesauro/index.php</a></td>
                    </tr>
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
			<td>Acordadas - Cargar</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/ac/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/ac/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/ac/index.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Clientes - Gesti&oacute;n</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php</a></td>
                    </tr>
                    
                    <tr>
			<td>DVDs - Gesti&oacute;n</td>
                        <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/dvds/index.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/dvds/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/dvds/index.php</a></td>
                    </tr>
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
			<td>Gu&iacute;a Judial</td>
                        <td>http://www2.jus.mendoza.gov.ar/guia/busqueda.php</td>
                        <td><a href="http://www2.jus.mendoza.gov.ar/guia/busqueda.php" target="_blank">http://www2.jus.mendoza.gov.ar/guia/busqueda.php</a></td>
                    </tr>
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
			<td>Ministerio P&uacute;blico Fiscal: Tel&eacute;fonos</td>
                        <td>http://ministeriopublico.jus.mendoza.gov.ar/telefonos/mpf.php</td>
                        <td><a href="http://ministeriopublico.jus.mendoza.gov.ar/telefonos/mpf.php" target="_blank">http://ministeriopublico.jus.mendoza.gov.ar/telefonos/mpf.php</a></td>
                    </tr>
                    
                    <tr>
			<td>Min. P&uacute;b. Defensa y Pupilar Tel&eacute;fonos</td>
                        <td>http://ministeriopublico.jus.mendoza.gov.ar/telefonos/mpd.php</td>
                        <td><a href="http://ministeriopublico.jus.mendoza.gov.ar/telefonos/mpd.php" target="_blank">http://ministeriopublico.jus.mendoza.gov.ar/telefonos/mpd.php</a></td>
                    </tr>
                    
                    <tr>
			<td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    
                    <tr>
			<td>Rubinzal</td>
                        <td>http://suscriptores.rubinzal.com.ar/login</td>
                        <td><a href="http://suscriptores.rubinzal.com.ar/login" target="_blank">http://suscriptores.rubinzal.com.ar/login</a></td>
                    </tr>
                    
                    <tr>
			<td>La Ley</td>
                        <td>https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1</td>
                        <td><a href="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1" target="_blank">https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1</a></td>
                    </tr>
                    
                    <tr>
			<td>La Ley</td>
                        <td>https://proview.thomsonreuters.com/library.html?sponsor=PJMZA-2</td>
                        <td><a href="https://proview.thomsonreuters.com/library.html?sponsor=PJMZA-2" target="_blank" title="Proview">https://proview.thomsonreuters.com/library.html?sponsor=PJMZA-2</a></td>
                    </tr>
                    
                    <tr>
			<td>Microjuris</td>
                        <td>http://ar.microjuris.com/login.jsp</td>
                        <td><a href="http://ar.microjuris.com/login.jsp" target="_blank">http://ar.microjuris.com/login.jsp</a></td>
                    </tr>
	</table>

</div><!-- class="panel"-->
</div><!-- class="card"-->

           
                
        	
        </div> <!-- class="leftcolumn" -->
        
        <div class="rightcolumn">
        
        	<div class="card">            	
                <div style="width:210px; height:210px;  margin:5px auto; position:relative;">
                    <div class="icon-large icon-clock">
                        <div class="clock">
                            <ol>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                            </ol>
                            <div id="hour"></div>
                            <div id="min"></div>
                            <div id="sec"></div>
                        </div>
                    </div>
                </div>
            </div><!--class="card"--> 
            
            <div class="card">
            	<h3>Editoriales</h3>
                <div class="fakeimg"><a href="https://ar.lejister.com/" target="_blank" title="Lejister"><img src="../jur/images/logos/lejister250x50.gif" width="95%" alt="Lejister"></a></div>
                <div class="fakeimg"><a href="https://ar.microjuris.com/" target="_blank" tilte="Microjuris"><img src="../jur/images/logos/microjuris799x160.gif" width="100%" alt="Microjuris"></a></div>
                <div class="fakeimg"><a href="https://www.rubinzalonline.com.ar/index.php" target="_blank" title="Rubinzal"><img src="images/logos/rubinzal.jpg" width="100%" alt="Rubinzal"></a></div>
                <div class="fakeimg"><a href="https://www.laleynext.com.ar/login/sp?sp=JUSM-1" target="_blank" title="La Ley"><img src="images/logos/thomsom.jpg" width="100%" alt="Thomsom - La Ley"></a></div>                
            </div>
            
            
            
            <div class="card">
            	<h3>Proyectos</h3>
                	<ul>
                    	<li><a href="https://jusmendoza.gob.ar/neojus/" target="_blank" title="Externo Jueces">
                        	Externo: Jueces</a></li>
                    	<li><a href="https://www2.jus.mendoza.gov.ar/jur/interno/sc_carga/alta.php" target="_blank" title="Cargar Corte">
                        	Cargar Suprema Corte</a></li>
                        <li><a href="https://www2.jus.mendoza.gov.ar/jurisprudencia/interno/juris/alta.php" target="_blank" title="Sala 2">
                        	Carga Sala 2</a></li>
                    </ul>                
            </div>
            
            <div class="card">
       			<h2>Poder Judicial</h2>
        		<div class="fakeimg" style="height:100px;">
                	<img src="https://jusmendoza.gob.ar/wp-content/uploads/2022/11/cropped-logo-home-2-1.png" alt="Poder Judicial" height="50"></div>        		
        	</div> 
                   
        	<div class="card">
        		<h3>Enlaces Antiguos</h3>
       			 <div class="fakeimg"><a href="#t_antes"><img src="images/antiguo.avif" width="100%" alt="Antiguos"></a></div> 			 
       		</div> 
        
		</div><!-- class="rightcolumn"-->


</div>
    <div id="esPie" class="footer">
      <h2>Footer</h2>
    </div>
    
 

<script>
obtenerFechaActualSpanish();

function obtenerFechaActualSpanish() { 	
    const dias = [
        "Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"
    ];
    const meses = [
        "enero", "febrero", "marzo", "abril", "mayo", "junio",
        "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"
    ];

    const fecha = new Date();
    const diaSemana = dias[fecha.getDay()];
    const dia = fecha.getDate();
    const mes = meses[fecha.getMonth()];
    const aaaa = fecha.getFullYear();
	
    document.getElementById("esHoy").innerHTML = diaSemana + ", " + dia + " de " + mes + " de " + aaaa;	
}

</script>

<script>
var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
  acc[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var panel = this.nextElementSibling;
    if (panel.style.maxHeight) {
      panel.style.maxHeight = null;
    } else {
      panel.style.maxHeight = panel.scrollHeight + "px";
    } 
  });
}
</script>   
<script>



var myDate = new Date();
var thisMonth = new Date(myDate.getFullYear(), myDate.getMonth(), 1);
var nextMonth = new Date(myDate.getFullYear(), myDate.getMonth() + 2, 0);

console.log("Formatted date start: " + thisMonth);
console.log("Formatted date end: " + nextMonth);

//console.log("Formatted date start: " + formatDate(thisMonth));
//console.log("Formatted date end: " + formatDate(nextMonth));

//document.getElementById("esHoy").innerHTML = formatDate(thisMonth);


function padLeft(n){
  return ("00" + n).slice(-2);
}

function formatDate(){        
	var d = new Date,
	dformat = [ padLeft(d.getDate()),
				padLeft(d.getMonth()+1),
				d.getFullYear()
			  ].join('/');
	
	dhora = [ d.getHours(),
			  d.getMinutes(),
			  d.getSeconds()
			].join(':');
  
   diaHora = [dformat,dhora].join(" ");
			  
 	return diaHora;
}


function sortTable(n) {
  var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
  table = document.getElementById("myTable");
  switching = true;
  //Set the sorting direction to ascending:
  dir = "asc"; 
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[n];
      y = rows[i + 1].getElementsByTagName("TD")[n];
      /*check if the two rows should switch place,
      based on the direction, asc or desc:*/
      if (dir == "asc") {
        if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch= true;
          break;
        }
      } else if (dir == "desc") {
        if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch = true;
          break;
        }
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
      //Each time a switch is done, increase this count by 1:
      switchcount ++;      
    } else {
      /*If no switching has been done AND the direction is "asc",
      set the direction to "desc" and run the while loop again.*/
      if (switchcount == 0 && dir == "asc") {
        dir = "desc";
        switching = true;
      }
    }
  }
}



function myFunction() {
	
	var  i = 0; 
	var coincide = 0;
    	
	var inputTarea = document.getElementById("esTarea"); 
	var	filterTarea = inputTarea.value.toUpperCase();	
	var tdTarea = "";
	var txtValueT = "";
	var mostrarT = ""
	
	var inputDescr = document.getElementById("esDescr");
	var	filterDescr = inputDescr.value.toUpperCase();
	var tdDescr = "";
	var txtValueD = "";
	var mostrarD = "";
	
	var inputWeb = document.getElementById("esWeb"); 
	var filterWeb = inputWeb.value.toUpperCase();
	var tdWeb = "";
	var txtValueW = "";
	var mostrarW = "";

  

	var table = document.getElementById("myTable");
	var tr = table.getElementsByTagName("tr");  
  
	for (i = 0; i < tr.length; i++) {
		if ( tr[i].getElementsByTagName("td")[0] ) { 
			tdTarea = tr[i].getElementsByTagName("td")[0]; 
			txtValueT = tdTarea.textContent || tdTarea.innerText;
		}
		if ( tr[i].getElementsByTagName("td")[1] ) { 
			tdDescr = tr[i].getElementsByTagName("td")[1]; 
			txtValueD = tdDescr.textContent || tdDescr.innerText;
		}
		if ( tr[i].getElementsByTagName("td")[2] ) {
			tdWeb = tr[i].getElementsByTagName("td")[2];
			txtValueW = tdWeb.textContent || tdWeb.innerText;
		}
		
		if ( inputTarea != "" && txtValueT != "") {
			if ( txtValueT.toUpperCase().indexOf(filterTarea) > -1 ) { mostrarT = ""; }
			else { mostrarT = "none"; }
		}
		
		if ( inputDescr != "" && txtValueD != "") {
			if ( txtValueD.toUpperCase().indexOf(filterDescr) > -1 ) { mostrarD = ""; }
			else { mostrarD = "none"; }
		}
		
		if ( inputWeb != "" && txtValueW != "" ) {
			if ( txtValueW.toUpperCase().indexOf(filterWeb) > -1 ) { mostrarW = ""; }
			else { mostrarW = "none"; }
		}
	//}
	
	/**/
	
	
		if ( mostrarT !== "none" && mostrarD != "none" && mostrarW != "none") {
			 tr[i].style.display = ""; 
			 coincide++;
			
		} else { tr[i].style.display = "none"; }
	
  }
  
  if (  (coincide - 1) > 0 ) { document.getElementById('coincidencias').innerHTML = coincide - 1; }
  else { document.getElementById('coincidencias').innerHTML = ""; }
}


var bTop = document.getElementById("bTop");
var bPie = document.getElementById("bPie");
// When the user scrolls down 20px from the top of the document, show the button
var esBody = document.getElementById("esBody");
var y = esBody.scrollHeight;
var x = esBody.scrollWidth;

//document.getElementById ("demo").innerHTML = "Height: " + y + " Width: " + x;

var pieY = document.getElementById("esPie");
//document.getElementById ("demo").innerHTML = "Y: " + pieY.offsetTop + " Width: " + x;

window.onscroll = function() {scrollFunction()};

function scrollFunction() {
/*alert(document.body.scrollTop );
alert(document.documentElement.scrollTop);*/
	if (document.body.scrollTop > 90 || document.documentElement.scrollTop > 90) {
		//    bTop.style.display = "block";
		//  bTop.removeAttribute("class");
		bTop.setAttribute("class", "habilitado"); 	
	} else {
	//    bTop.style.display = "none";
		bTop.removeAttribute("class");
	}

	var aux_pie = esBody.scrollHeight  - 1000; //alert(aux_pie);
	
	if (document.body.scrollTop > (pieY.offsetTop-750) || document.documentElement.scrollTop > (pieY.offsetTop-750)) {
		
	bPie.removeAttribute("class");
	}else{bPie.setAttribute("class", "habilitado"); }

}





// Reloj Analógico

window.requestAnimFrame = (function(){
	return  window.requestAnimationFrame       ||
          	window.webkitRequestAnimationFrame ||
          	window.mozRequestAnimationFrame    ||
          	function( callback ){ window.setTimeout(callback, 1000 / 60); };
})();

//initialize the clock in a self-invoking function
(function clock(){ 
    var hour = document.getElementById("hour"),
        min = document.getElementById("min"),
        sec = document.getElementById("sec");
    //set up a loop
    (function loop(){
        requestAnimFrame(loop);
        draw();
    })();
    //position the hands
    function draw(){
        var now = new Date(),//now
            then = new Date(now.getFullYear(),now.getMonth(),now.getDate(),0,0,0),//midnight
            diffInMil = (now.getTime() - then.getTime()),// difference in milliseconds
            h = (diffInMil/(1000*60*60)),//hours
            m = (h*60),//minutes
            s = (m*60);//seconds
        //rotate the hands accordingly
        sec.style.webkitTransform = "rotate(" + (s * 6) + "deg)";
        hour.style.webkitTransform = "rotate(" + (h * 30 + (h / 2)) + "deg)";
        min.style.webkitTransform = "rotate(" + (m * 6) + "deg)";
    } 
})();

// Fin Reloj

</script>
</body>
</html>