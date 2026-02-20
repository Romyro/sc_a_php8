<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Accesos</title>
    
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" >
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script> 
    
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/gallery.css">

    <link rel="stylesheet" href="css/tablas.css">   
    <script src="funciones/tablas.js" defer></script>
   
    <link rel="stylesheet" href="css/accordion.css">    
    <script src="funciones/accordion.js" defer></script>
        
    <link rel="stylesheet" href="css/reloj_analogico.css">
    <script src="funciones/reloj_analogico.js" defer></script>
    
    <link rel="stylesheet" href="css/scroll.css">
    <script src="funciones/scroll.js" defer></script>  
    
    <link rel="stylesheet" href="css/topnav.css">
    <script src="funciones/topnav.js" defer></script>

    
<style>
</style>

</head>

<body id="esBody">

<!-- Botones fuera de la columna -->
<button id="bTop"><i class="fa-solid fa-arrow-up"></i></button>
<button id="bPie"><i class="fa-solid fa-arrow-down"></i></button>
    
<div class="header">
    <a href="https://jusmendoza.gob.ar/" class="logo" title="Poder Judicial Mendoza" target="_blank">
        <img src="images/cropped-logo-home-2-1.png" height="60px" alt="Logo">
    </a>
    
    <div class="header-right">    	
        <a href="https://wwwnoti.jus.mendoza.gov.ar/listas/proveidos/listas.php" title="Listas" target="_blank">
            <i class="fa-solid fa-gavel"></i> Listas Diarias
        </a>        
        <a href="https://jusmendoza.gob.ar/biblioteca-judicial/" title="Biblioteca" target="_blank">
            <i class="fa-solid fa-book-open-reader"></i> Biblioteca
        </a>        
        <a href="https://wwwjuri.jus.mendoza.gov.ar/guia_judicial/" title="Guía Judicial" target="_blank">
            <i class="fa-solid fa-id-card"></i> Guía Judicial
        </a>        
    </div><!-- class="header-right" -->  
</div> <!-- class="header" -->    
 
    
<div id="topMenu" class="topnav">
    <a href="https://jusmendoza.gob.ar/" target="_blank">Inicio</a>
    <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/doctrina/consulta/consultar.php" target="_blank">Doctrina</a>
    <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php" target="_blank">Jurisprudencia</a>
    <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php" class="topnav-right">Biblio Interno</a>    
    <a href="javascript:void(0);" class="icon" onclick="top_Nav()"><i class="fa fa-bars"></i></a>
</div><!-- id="topMenu" -->
   
    
<main class="row">

    <div class="leftcolumn">
    	
    	<div class="card">
    		<h2>ACCESOS DIRECTOS</h2>
    		<h5 id="esHoy">Title description, Dec 7, 2017</h5>    	   	
    
            <table>
                <tr>
                    <td class="tarea">
						<input type="text" id="esTarea" onkeyup="myFunction()" placeholder="Buscar Tarea..." title="Escribir Tarea"></td>
                    <td class="descr">
						<input type="text" id="esDescr" onkeyup="myFunction()" placeholder="Buscar Descripcion..." title="Escribir Descripción">
                    </td>
                    <td class="web">
						<input type="text" id="esWeb" onkeyup="myFunction()" placeholder="Buscar web..." title="Escribir web"></td>
                </tr>  
                <tr><td colspan="3" id="coincidencias"></td></tr>                  
            </table>
            
            
            <div class="contiene_tabla">
            <table id="myTable">
                <tr>
                    <th onclick="sortTable(0)" class="tarea">Tarea</th>
                    <th onclick="sortTable(1)" class="descr">Descripción</th>
                    <th onclick="sortTable(2)" class="web">Enlace</th>
                </tr>
    			
                <tr onClick="window.open('https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/menu_sc.php','_blank')">
                	<td>Jurisprudencia</td>
                    <td>Administrar - Suprema Corte - 2025</td>
                    <td>https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/menu_sc.php</td>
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
        	</div><!-- class="contiene_tabla" -->
    	</div><!-- class="card" -->
        
        
        <div class="card">   
        	
            <button class="accordion">Accesos Antiguos</button>
            <div class="panel">
                <table id="antes">
                    <tbody>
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
                    </tbody>
                </table>
            </div>
            <button class="accordion">Accesos Viejos - Todos</button>
            <div class="panel">
                <table id="t_antes" border="1" summary="Los Sitios más usados por mi" width="99%">
                    <caption>
                        Sitios Internos
                    </caption>
                    <tbody>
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
                            <td>Cámaras Civiles - Administrar OLD</td>
                            <td>http://www2.jus.mendoza.gov.ar/camarasjuris/administrar/index.php</td>
                            <td><a href="http://www2.jus.mendoza.gov.ar/camarasjuris/administrar/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/camarasjuris/administrar/index.php</a></td>
                        </tr>
                        
                        <tr>
                            <td>Cámaras Civiles - Cagar</td>
                            <td>http://www2.jus.mendoza.gov.ar/camarasjuris/interno/carga/carga.php</td>
                            <td><a href="http://www2.jus.mendoza.gov.ar/camarasjuris/interno/carga/carga.php" target="_blank">http://www2.jus.mendoza.gov.ar/camarasjuris/interno/carga/carga.php</a></td>
                        </tr>
                        
                        <tr>
                            <td>C&amp;amaras Civiles - Externo</td>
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
                            
                            
                            </tr><tr>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        
                        <tr>
                            <td>Boletín Diario - Carga</td>
                            <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/index.php</td>
                            <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/index.php</a></td>
                        </tr>
                        
                        <tr>
                            <td>Boletín Diario - Confeccionar</td>
                            <td>http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/confeccionar.php</td>
                            <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/confeccionar.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/confeccionar.php</a></td>
                        </tr>
                        
                        <tr>
                            <td>Boletín Diario - Visualizar</td>
                            <td>http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php</td>
                            <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php</a></td>
                        </tr>
                        
                        <tr>
                            <td>Boletín MENDOZA </td>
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
                            <td>Doctrina - Consulta - Martín Zapata</td>
                            <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/buscar/busqueda.php</td>
                            <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/buscar/busqueda.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/doctrina/buscar/busqueda.php</a></td>
                        </tr>
                        
                        <tr>
                            <td>Doctrina - Inv. / Ubica. Vacios</td>
                            <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/normalizar/index.php</td>
                            <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/normalizar/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/normalizar/index.php</a></td>
                        </tr>
                        
                        <tr>
                            <td>Doctrina - Prestamos - Gestión</td>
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
                            <td>Clientes - Gestión</td>
                            <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php</td>
                            <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/clientes/index.php</a></td>
                        </tr>
                        
                        <tr>
                            <td>DVDs - Gestión</td>
                            <td>http://www2.jus.mendoza.gov.ar/biblioteca/interno/dvds/index.php</td>
                            <td><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/dvds/index.php" target="_blank">http://www2.jus.mendoza.gov.ar/biblioteca/interno/dvds/index.php</a></td>
                        </tr>
                        
                        <tr>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        
                        <tr>
                            <td>Guía Judial</td>
                            <td>http://www2.jus.mendoza.gov.ar/guia/busqueda.php</td>
                            <td><a href="http://www2.jus.mendoza.gov.ar/guia/busqueda.php" target="_blank">http://www2.jus.mendoza.gov.ar/guia/busqueda.php</a></td>
                        </tr>
                        
                        <tr>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        
                        <tr>
                            <td>Ministerio Público Fiscal: Teléfonos</td>
                            <td>http://ministeriopublico.jus.mendoza.gov.ar/telefonos/mpf.php</td>
                            <td><a href="http://ministeriopublico.jus.mendoza.gov.ar/telefonos/mpf.php" target="_blank">http://ministeriopublico.jus.mendoza.gov.ar/telefonos/mpf.php</a></td>
                        </tr>
                        
                        <tr>
                            <td>Min. Púb. Defensa y Pupilar Teléfonos</td>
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
                    </tbody>
                </table>	
            
            </div><!-- class="panel"-->

            
        </div>    
    </div><!-- class="leftcolumn" -->
    
    
    
    <div class="rightcolumn">
        <div class="card centrado">
          
            <div class="clock">
                <div class="center"></div>
                <div class="hand hour" id="hour"></div>
                <div class="hand minute" id="minute"></div>
                <div class="hand second" id="second"></div>
            </div>
        </div>
         
        <div class="card_img">
        	<h3>Editoriales</h3> 
            
        	<a class="editorial" href="https://ar.lejister.com/" target="_blank" title="Lejister"><img src="images/logos/lejister250x50.gif" alt="Lejister"></a>
            
            <a class="editorial" href="https://ar.microjuris.com/" target="_blank" tilte="Microjuris"><img src="images/logos/microjuris799x160.gif" alt="Microjuris"></a>
        	
            <a class="editorial" href="https://www.rubinzalonline.com.ar/index.php" target="_blank" title="Rubinzal"><img src="images/logos/rubinzal400x80.png" alt="Rubinzal"></a>
            
            <a class="editorial" href="https://www.laleynext.com.ar/login/sp?sp=JUSM-1" target="_blank" title="La Ley"><img src="images/logos/thomson_400x100.png" alt="La Ley"></a>
            
            <a class="editorial" href="http://www.saij.gob.ar/" target="_blank" title="SAIJ"><img src="images/logos/saij250x50.gif" alt="SAIJ"></a>
            
            <a class="editorial" href="https://www.pensamientocivil.com.ar/" target="_blank" tilte="Pensamiento Civil"><img src="images/logos/pcivil400x80.gif" alt="Pensamiento Civil"></a>
            
            <a class="editorial" href="https://www.pensamientopenal.com.ar/" target="_blank" title="Pensamiento Penal"><img src="images/logos/ppenal300x60.gif" alt="Pensamiento Penal"></a>
            
        </div><!-- class="card_img" -->

		<div class="card">        	
            <h3>Proyectos</h3>
            <ul>
                <li><a href="https://jusmendoza.gob.ar/neojus/" target="_blank" title="Externo Jueces">
                Externo: Jueces</a></li>
                <li><a href="https://www2.jus.mendoza.gov.ar/jur/interno/sc_carga/alta.php" target="_blank" title="Cargar Corte">Cargar Suprema Corte</a></li>
                <li><a href="https://www2.jus.mendoza.gov.ar/jurisprudencia/interno/juris/alta.php" target="_blank" title="Sala 2">Carga Sala 2</a></li>
            </ul> 
        </div>
        
        <div class="card">        	
            <h3>Enlaces Antiguos</h3>
            <a href="#t_antes">Antiguos</a>
             			       		
        </div>
        
        
        
        
    </div><!-- class="rightcolumn" -->
    
</main>

<div class="footer">
  <h2></h2>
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

</script>




</body>
</html>
