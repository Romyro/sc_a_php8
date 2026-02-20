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
  padding: 10px 30px;
  background: #f1f1f1;
}

/* Header/Blog Title */
.header {
  padding: 10px;
  text-align: center;
  background: white;
}

.header h1 {
  font-size: 50px;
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
  padding: 14px 16px;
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

/*
table {
  border-collapse: collapse;
  width: 100%;
}

th, td {
  padding: 8px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}
tbody tr:hover {background-color: coral;}
  */
  /*
table {
  border-spacing: 0;
  width: 100%;
  border: 1px solid #ddd;
}

th {
  cursor: pointer;
}

th, td {
  text-align: left;
  padding: 16px;
}

tr:nth-child(even) {
  background-color: #f2f2f2
}
*/
td input {
  /*background-image: url('/css/searchicon.png');*/
  background-image:url(searchicon.png);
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
 /* font-size: 18px;*/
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
  /*background-color: #f1f1f1;*/
  background-color:#39F; color:#FFF; cursor:pointer; 
}

.tarea{ width:20%; }
.descr{ width:25%; }
.web{ width:55%; }

/*


#bTop{
  display: none;
  position: fixed;
  bottom: 20px;
  right: 30px;
  z-index: 99;
  font-size: 16px;
  border: none;
  outline: none;
  background-color: red;
  color: white;
  cursor: pointer;
  padding: 12px;
  border-radius: 4px;
}


#bTop:hover{
  background-color: #555;
}

*/


hr.hidden {
  visibility: hidden;
  height: 0;
  margin: 0;
}

/*.scrollNavigation, */
#bTop, #bPie {
  position: fixed;
  right: 0px;
  z-index: 99;
  font-size: 16px;
  border: none;
  outline: none;
 /* background-color: red;*/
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


.clock {
  margin: 0px auto;
  width: 200px;
  height: 200px;
  fill: black;
  fill: #FFF;
}

.outer-circle,
.center-circle {
  fill: DarkSlateGray;
}

.hours,
.minutes,
.seconds {
  transform-origin: center;
  stroke-linecap: round;
}

.hours {
  stroke: fuchsia;
  stroke-width: 3px; 
  transition: transform 1s ease-in-out;
}
.minutes {
  stroke-width: 2px; 
  stroke: lime;
  transition: transform 1s ease-in-out;
}
.seconds {
  stroke: white;
  stroke: black;
}

.line {
  stroke-width: 1px;
  stroke: black;
  stroke-linecap: round;
  transform-origin: center;
}



.reloj{
  /*position: absolute;*/
  left: calc(50% - 100px);
  top: calc(50% - 100px);
  width: 200px;
  height: 200px;
}

</style>


<script>

</script>
</head>
<body id="esBody">
	<!--<button onclick="topFunction()" id="bTop" title="Subir">Top</button>
   <button onclick="topFunction()" id="bTop" title="Subir">Top</button>
   <button onclick="PieFunction()" id="bPie" title="Bajar">Abajo</button>-->
   
   <a id="bTop" href="#top"><i class="fa-solid fa-arrow-up"></i></a>
   <a id="bPie" href="#esPie" class="habilitado"><i class="fa-solid fa-arrow-down"></i></a>

  
    <hr id="top" class="hidden" />
    <div class="header">
      <h1>Mis Páginas Judiciales</h1>
      <p>Página Responsive.</p>
    </div>

    <div class="topnav">
      <a href="https://jusmendoza.gob.ar/" target="_blank">Inicio</a>
      <a href="https://www2.jus.mendoza.gov.ar/bib/doctrina/consulta/consultar.php" target="_blank">Doctrina</a>
      <a href="https://www2.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php" target="_blank">Jurisprudencia</a>
      <a href="https://www2.jus.mendoza.gov.ar/bib/interno/index.php" style="float:right">Bilio Interno</a>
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
                                
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Consultar</td>
                        <td>https://www2.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://jusmendoza.gob.ar/biblioteca-judicial/jurisprudencia/','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Consultar en iframe</td>
                        <td>https://jusmendoza.gob.ar/biblioteca-judicial/jurisprudencia/</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/jur/interno/administrar/subir.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Administrar - Corte y Cámaras</td>
                        <td>https://www2.jus.mendoza.gov.ar/jur/interno/administrar/subir.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/corte/interno/salauno/carga.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Corte Sala Uno - Cargar</td>
                        <td>https://www2.jus.mendoza.gov.ar/corte/interno/salauno/carga.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/corte/interno/cargas/carga.php#','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Corte Sala Dos - Cargar</td>
                        <td>https://www2.jus.mendoza.gov.ar/corte/interno/cargas/carga.php#</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/camarasjuris/interno/carga/carga.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Cámaras Civiles - Cagar</td>
                        <td>https://www2.jus.mendoza.gov.ar/camarasjuris/interno/carga/carga.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/camarasjuris/externo/index.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Cámaras Civiles - Externo</td>
                        <td>https://www2.jus.mendoza.gov.ar/camarasjuris/externo/index.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/tesauro/index.php','_blank')">
                    	<td>Tesauro</td>
                        <td>Consultar</td>
                        <td>https://www2.jus.mendoza.gov.ar/tesauro/index.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/datosIni.php','_blank')">
                    	<td>Ofi. Jurisp.</td>
                        <td>Inicio</td>
                        <td>https://www2.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/datosIni.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/index.php','_blank')">
                    	<td>Ofi. Jurisp.</td>
                        <td>Inicio</td>
                        <td>https://www2.jus.mendoza.gov.ar/jurisprudencia/interno/jurisp/index.php<br>Usuario: jurispr - Pass: cargaj</td>
                    </tr>
                                        
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/modelo/inicializar.php','_blank')">
                    	<td>Inicializar</td>
                        <td>Inicializar</td>
                        <td>https://www2.jus.mendoza.gov.ar/modelo/inicializar.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/bib/jurisprudencia/plenarios.php','_blank')">
                    	<td>Plenarios</td>
                        <td></td>
                        <td>https://www2.jus.mendoza.gov.ar/bib/jurisprudencia/plenarios.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://jusmendoza.gob.ar/biblioteca-judicial/plenarios/','_blank')">
                    	<td>Plenarios en Iframe</td>
                        <td></td>
                        <td>https://jusmendoza.gob.ar/biblioteca-judicial/plenarios/</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/index.php','_blank')">
                    	<td>Boletín Diario</td>
                        <td>Cargar</td>
                        <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/index.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/bib/boletin/boletin.php','_blank')">
                    	<td>Boletín Diario</td>
                        <td>Visualizar</td>
                        <td>https://www2.jus.mendoza.gov.ar/bib/boletin/boletin.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://jusmendoza.gob.ar/biblioteca-judicial/boletin-diario/','_blank')">
                    	<td>Boletín Diario</td>
                        <td>Visualizar en Iframe</td>
                        <td>https://jusmendoza.gob.ar/biblioteca-judicial/boletin-diario/</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/biblioteca/boletines2/confeccionar.php','_blank')">
                    	<td>Boletín Diario</td>
                        <td>Confeccionar</td>
                        <td>https://www2.jus.mendoza.gov.ar/biblioteca/boletines2/confeccionar.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/bib/interno/consulta/consulta.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Consultar</td>
                        <td>https://www2.jus.mendoza.gov.ar/bib/interno/consulta/consulta.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/bib/interno/prestamos/prestamos.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Prestar</td>
                        <td>https://www2.jus.mendoza.gov.ar/bib/interno/prestamos/prestamos.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/bib/interno/prestamos/devoluciones.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Devolver</td>
                        <td>https://www2.jus.mendoza.gov.ar/bib/interno/prestamos/devoluciones.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/bib/interno/prestamos/movimientos.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Movimientos</td>
                        <td>https://www2.jus.mendoza.gov.ar/bib/interno/prestamos/movimientos.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/biblioteca/interno/bmz01/modelo.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Cargar</td>
                        <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/bmz01/modelo.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/biblioteca/interno/normalizar/index.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Inventarios / Ubicaciones. Vacios</td>
                        <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/normalizar/index.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php','_blank')">
                    	<td>Doctrina Interno</td>
                        <td>Clientes</td>
                        <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/bib/interno/estadistica/estadistica.php','_blank')">
                    	<td>Estadística</td>
                        <td>Consultar</td>
                        <td>https://www2.jus.mendoza.gov.ar/bib/interno/estadistica/estadistica.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/biblioteca/interno/acordadas/acordadas.php','_blank')">
                    	<td>Acordadas</td>
                        <td>Consultar / Cargar</td>
                        <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/acordadas/acordadas.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/biblioteca/interno/axo1/busquedas.php','_blank')">
                    	<td>Anexo</td>
                        <td>Consultas</td>
                        <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/axo1/busquedas.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/biblioteca/interno/axo1/abm_ejemplar.php','_blank')">
                    	<td>Anexo</td>
                        <td>Cargar</td>
                        <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/axo1/abm_ejemplar.php</td>
                    </tr>
                    
                    <tr onclick="window.open('https://www2.jus.mendoza.gov.ar/biblioteca/interno/dvds/index.php','_blank')">
                    	<td>Varios</td>
                        <td>DVDs - Gestión</td>
                        <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/dvds/index.php</td>
                    </tr>
                </table>
          </div>
        
        
        	<div id="old">
				<table id="antes">
                    <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td width="246">Inicio    OLD 1</td>
                        <td>https://www.jus.mendoza.gov.ar/</td>
                    </tr>
                    <tr>
                    <td width="246">Inicio    OLD 0</td>
                    <td>https://www2.jus.mendoza.gov.ar/</td>
                    </tr>
                    <tr>
                    <td width="246">Boletín    Diario - Visualizar</td>
                    <td>https://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php</td>
                    </tr>
                    <tr>
                    <td width="246">Doctrina    - Externo</td>
                    <td>https://www2.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php</td>
                    </tr>
                    <tr>
                    <td width="246">Acordadas    - Cargar</td>
                    <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/ac/index.php</td>
                    </tr>
                    <tr>
                    <td width="246">Boletín    MENDOZA</td>
                    <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/mendoza.php</td>
                    </tr>
                    <tr>
                    <td width="246">Doctrina    - Consulta - Martín Zapata</td>
                    <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/buscar/busqueda.php</td>
                    </tr>
                    <tr>
                    <td width="246">Doctrina    - Corte</td>
                    <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/corte/busqueda.php</td>
                    </tr>
                    <tr>
                    <td width="246">Doctrina    - Prestamos - Gestión</td>
                    <td>https://www2.jus.mendoza.gov.ar/biblioteca/interno/prestamos2/index.php</td>
                    </tr>
                    <tr>
                    <td width="246">Cámaras    Civiles - Administrar OLD</td>
                    <td>https://www2.jus.mendoza.gov.ar/camarasjuris/administrar/index.php</td>
                    </tr>
                    <tr>
                    <td width="246">Cámaras    Civiles - Cagar</td>
                    <td>https://www2.jus.mendoza.gov.ar/camarasjuris/interno/carga/carga.php</td>
                    </tr>
                    <tr>
                    <td width="246">Suprema    Corte - Administrar OLD</td>
                    <td>https://www2.jus.mendoza.gov.ar/corte2/administrar/listado.php</td>
                    </tr>
                    <tr>
                    <td width="246">Plenarios</td>
                    <td>https://www2.jus.mendoza.gov.ar/fallos/plenarios/index.php</td>
                    </tr>
                    <tr>
                    <td width="246">Guía    Judial</td>
                    <td>https://www2.jus.mendoza.gov.ar/guia/busqueda.php</td>
                    </tr>
                    <tr>
                    <td width="246">Jurisprudencia    OLD</td>
                    <td>https://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php</td>
                    </tr>
				</table>
            
        	</div>
            
       	  <div class="card">
        		<h2>TITLE HEADING</h2>
        		<h5>Title description, Dec 7, 2017</h5>
        		<div class="fakeimg" style="height:200px;">Image</div>
        		<p>Some text..</p>
        		<p>Sunt in culpa qui officia deserunt mollit anim id est laborum consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.</p>
        	</div>
            
            <div class="card">
                <h2>TITLE HEADING</h2>
                <h5>Title description, Sep 2, 2017</h5>
                <div class="fakeimg" style="height:200px;">Image</div>
                <p>Some text..</p>
                <p>Sunt in culpa qui officia deserunt mollit anim id est laborum consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.</p>
        	</div>
        </div> <!-- class="leftcolumn" -->
        
        <div class="rightcolumn">
        	
            <div class="card">            	  
                <div class="clock">
					<svg class="circle" viewBox="0 0 120 120" version="1.1" xmlns="http://www.w3.org/2000/svg">
                      <circle cx="60" cy="60" r="60" class="outer-circle"/>
                      <circle cx="60" cy="60" r="57" />
                      <line x1="60" y1="20" x2="60" y2="60" class="hours" />
                      <line x1="60" y1="2" x2="60" y2="60" class="minutes" />
                      <line x1="60" y1="0" x2="60" y2="60" class="seconds" />
                      <circle cx="60" cy="60" r="3" class="center-circle" />
                      <line x1="60" y1="5" x2="60" y2="10" class="line" />
                      <line x1="60" y1="5" x2="60" y2="10" class="line" />
                      <line x1="60" y1="5" x2="60" y2="10" class="line" />
                      <line x1="60" y1="5" x2="60" y2="10" class="line" />
                      <line x1="60" y1="5" x2="60" y2="10" class="line" />
                      <line x1="60" y1="5" x2="60" y2="10" class="line" />
                      <line x1="60" y1="5" x2="60" y2="10" class="line" />
                      <line x1="60" y1="5" x2="60" y2="10" class="line" />
                      <line x1="60" y1="5" x2="60" y2="10" class="line" />
                      <line x1="60" y1="5" x2="60" y2="10" class="line" />
                      <line x1="60" y1="5" x2="60" y2="10" class="line" />
                      <line x1="60" y1="5" x2="60" y2="10" class="line" />
                    </svg>
              </div>
            </div>
        	
            
            <div class="card">
       			<h2>Poder Judicial</h2>
        		<div class="fakeimg" style="height:100px;">
                	<img src="https://jusmendoza.gob.ar/wp-content/uploads/2022/11/cropped-logo-home-2-1.png" alt="Poder Judicial" height="50"></div>
        		<!--<p>Some text about me in culpa qui officia deserunt mollit anim..</p>-->
        	</div>
        
        	<div class="card">
        		<h3>Enlaces Angiguos</h3>
       			 <div class="fakeimg">
                 	<a href="#t_antes"><img src="../bib/images/antiguo.avif" width="100%" alt="Antiguos"></a></div>
       			 <!--<div class="fakeimg"><p>Image</p></div>
      			  <div class="fakeimg"><p>Image</p></div>-->
       		</div>
        
        	<div class="card" style="background-image:url(../bib/images/reloj.jpg); background-size:200px; background-repeat:no-repeat; background-position:center;">
        		<div id="relojAnalogico" class="reloj"></div>
        	</div>
        </div>
    </div><!-- class="rightcolumn"-->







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



    <div id="esPie" class="footer">
      <h2>Footer</h2>
    </div>
    
    
<script>



var myDate = new Date();
var thisMonth = new Date(myDate.getFullYear(), myDate.getMonth(), 1);
var nextMonth = new Date(myDate.getFullYear(), myDate.getMonth() + 2, 0);

console.log("Formatted date start: " + formatDate(thisMonth));
console.log("Formatted date end: " + formatDate(nextMonth));
document.getElementById("esHoy").innerHTML = formatDate(thisMonth);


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
/*
// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}
*/
/*
(function () {
  calculateLines();
  setInterval(() => {
   calculateHourDegrees();
   calculateMinuteDegrees();
   calculateSeconds();
  }, 1000);
})();

function linearMap(value, min, max, newMin, newMax) {
    return newMin + (newMax - newMin) * (value - min) / (max - min);
}

function calculateHourDegrees() {
  const currentHour = new Date().getHours() - 12;
  const angle = linearMap(currentHour, 0, 12, 0, 360);
  document.querySelector(".hours").style.transform = `rotate(${angle}deg)`;
}

function calculateMinuteDegrees() {
  const currentMinutes = new Date().getMinutes();
  const angle = linearMap(currentMinutes, 0, 60, 0, 360);
  document.querySelector(".minutes").style.transform = `rotate(${angle}deg)`;
}

function calculateSeconds() {
  const currentMinutes = new Date().getSeconds();
  const angle = linearMap(currentMinutes, 0, 60, 0, 360);
  document.querySelector(".seconds").style.transform = `rotate(${angle}deg)`;
}

function calculateLines() {
  const lines = document.querySelectorAll(".line");
  const numberLines = lines.length;
  for (let i = 0; i < numberLines; i++) {
    const line = lines[i];
    const angle = linearMap(i, 0, numberLines, 0, 360);
    line.style.transform = `rotate(${angle}deg)`;
  }
}
*/
//https://codepen.io/pmkirsten/pen/BagEGw
function relojAnalogico(divReloj)
{  
  function crearReloj(divReloj) {

  /*CREAR ESFERA RELOJ Y APLICAR ESTILOS*/
  var relojEsfera = document.createElement('div');
  relojEsfera.id = 'relojEsfera';
  relojEsfera.class= 'reloj relojEsfera';
  divReloj.appendChild(relojEsfera);
  relojEsfera.style.position = 'relative';
  relojEsfera.style.top = '1%';
  relojEsfera.style.width = '83%';
  relojEsfera.style.height = '83%';
 /* relojEsfera.style.border = '10px solid white';*/
  relojEsfera.style.borderRadius = '50%';
  relojEsfera.style.left = (divReloj.offsetWidth/2) -  (relojEsfera.offsetWidth/2) +'px';
  
  /*CREAR MANECILLA SEGUNDOS Y APLICAR ESTILOS*/
  var segundos = document.createElement('div');
  segundos.id = 'relojSegundos';
  segundos.class = 'reloj manecillas segundos';
  relojEsfera.appendChild(segundos);
  segundos.style.border = '3px solid white';
  segundos.style.position = 'absolute';
  segundos.style.left = '50%';
  segundos.style.bottom = '50%';
  segundos.style.height = '45%';
  segundos.style.width = '0';
  segundos.style.transformOrigin = '50% 100%';
  segundos.style.transition = 'transform 1s ease';
    
  /*CREAR MANECILLA MINUTOS Y APLICAR ESTILOS*/
  var minutos = document.createElement('div');
  minutos.id = 'relojMinutos';
  minutos.class = 'reloj manecillas minutos';
  relojEsfera.appendChild(minutos);
  minutos.style.border = '3px solid white';
  minutos.style.position = 'absolute';
  minutos.style.left = '50%';
  minutos.style.bottom = '50%';
  minutos.style.height = '35%';
  minutos.style.width = '0';
  minutos.style.transformOrigin = '50% 100%';
  minutos.style.transition = 'transform 1s ease';
    
  /*CREAR MANECILLA HORAS Y APLICAR ESTILOS*/
  var horas = document.createElement('div');
  horas.id = 'relojHoras';
  horas.class = 'reloj manecillas horas';
  relojEsfera.appendChild(horas);
  horas.style.border = '3px solid red';
  horas.style.position = 'absolute';
  horas.style.left = '50%';
  horas.style.bottom = '50%';
  horas.style.height = '25%';
  horas.style.width = '0';
  horas.style.transformOrigin = '50% 100%';
  horas.style.transition = 'transform 1s ease';
    
  /*CREAR RELOJ DIGITAL Y APLICAR ESTILOS*/
  var horad = document.createElement('div');
  horad.id = 'horad';
  horad.class= 'reloj horad';
  divReloj.appendChild(horad);
  horad.style.position = 'relative';
  horad.style.textAlign = 'center';
 /* horad.style.height = '13%';
  horad.style.top = '2%';
  horad.style.color = 'white';
  horad.style.fontSize = '500%';*/
  
  }  
  
  function crearHoraReferencia() {
    var tiempoI = new Date();
    var tiempoS = tiempoI.getSeconds();
    var tiempoM = tiempoI.getMinutes() * 60 + tiempoS;
    var tiempoH = tiempoI.getHours() % 12 * 3600 + tiempoM;
    
    var horaRef = {horaRef : tiempoI, segundosRef : tiempoS, minutosRef : tiempoM, horasRef: tiempoH };
    return horaRef;
    
  }
  
  function calcularHora() {
    var tiempo = new Date();
    return tiempo;
  }
  
  function calcularRotacionManecillas(horaRef, horaActual) {    
    var diferencia = Math.round(Math.abs(horaActual.getTime()-horaRef.horaRef.getTime()) / 1000);
    var rotarSegundos = ((horaRef.segundosRef + diferencia) / 60 * 360);
    var rotarMinutos = ((horaRef.minutosRef + diferencia) / 3600 * 360);
    var rotarHoras = ((horaRef.horasRef + diferencia) / 43200 * 360);  
    
    rotarManecillas(rotarSegundos, rotarMinutos, rotarHoras)
  }
  
  function rotarManecillas(rotSeg, rotMin, rotHor)
  {
      document.getElementById('relojSegundos').style.transform='rotate('+ rotSeg +'deg)';
      document.getElementById('relojMinutos').style.transform='rotate('+ rotMin +'deg)';
      document.getElementById('relojHoras').style.transform='rotate('+ rotHor +'deg)';
  }
  
  function mostrarHora(tiempo) {
    var segundos = tiempo.getSeconds();
    var minutos = tiempo.getMinutes();
    var horas = tiempo.getHours();
    var hora = document.getElementById('horad');
    if ( segundos < 10 )
    {
      segundos = '0'+segundos;
    }
    
    if ( minutos < 10 )
    {
      minutos = '0'+minutos;
    }
    
    if ( horas < 10 )
    {
      horas = '0'+horas;
    }
    
    hora.innerHTML = 'Hora: ' + horas + ' : ' + minutos + ' : ' + segundos;
  }
  
  function actualizarReloj (horaRef, horaActual)
  {
    mostrarHora(horaActual);
    calcularRotacionManecillas(horaRef, horaActual)
  }
  
  crearReloj(divReloj);
  var horaRef = crearHoraReferencia();
  actualizarReloj(horaRef,calcularHora())
  setInterval(function() {actualizarReloj(horaRef,calcularHora())},1);
}

relojAnalogico(document.getElementById('relojAnalogico'));
</script>
</body>
</html>