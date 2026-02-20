<?php
header ('Content-type: text/html; charset=utf-8');
?>

<!DOCTYPE html>
<html lang="es">
<head>	
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	
	<link href="../fuentes/awesome/css/all.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="base/css/base.css">
	<link rel="stylesheet" type="text/css" href="base/css/ini.css">
    
	<script language="javascript" type="text/javascript" src="base/funciones/ajax.js"></script>	
	<script language="javascript" type="text/javascript" src="base/funciones/base.js"></script>
	
    <title>Biblioteca</title>	

</head>


<body id="esbody">

<a id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="base/images/logo_biblio.png"></a></div>

<div id="navbar" class="navbar">
  <!--<a href="#home"><i class="fas fa-home"></i>&nbsp; Biblioteca</a>
  <a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/bol.php">Boletines Diarios</a>
  <a href="#">Destacados de Mendoza</a>
  <a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/edi.php">Editoriales</a>
  <a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php" title="Doctrina">Doctrina</a>
  <a href="http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php" title="Juriprudencia">Jurisprudencia</a>
  <a href="http://wwwjuri.jus.mendoza.gov.ar/organismos/fallos_judiciales/plenarios_2010/INDICE_TOMO_I.htm" title="Plenarios">Plenarios</a>
  <a href="http://www.jus.mendoza.gov.ar/inicio" title="Inicio Poder Judicial"><img id="imgSalir" src="base/images/layout_icon.png">Poder Judicial</a>
  <a href="#" class="icon" onclick="verMenu()"><i class="fas fa-align-justify"></i></a>-->

</div><!--navbar-->


<div id="content" class="content">		

	<ul class="breadcrumb">
		<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>	 
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/ini.php">Biblioteca</a></li>
		<li id="breadFinal">Inicio</li>
	</ul>


	<div class="row">
	
		<div id="side">  
			<div id="vmenu" class="vmenu">
				<a href='#' onClick='ver("esBib")'>BIBLIOTECAS</a>
				<a href='#' onClick='ver("esSer")'>SERVICIOS</a>
				<a href='#' onClick='ver("esHis")'>HISTORIA</a>
			</div>
		</div><!--id="side"-->
	  
		<div id="main">
        	<h2 id="esTitulo">BIBLIOTECAS</h2>			
           
            <div id="esBib" class="cua">
                <div class="row">
                	<div class="c99 circ">PRIMERA CIRCUNSCRIPCIÓN JUDICIAL</div>
                </div>
                <div class="row">
               		<div class="c70">
                    	<p><i class="fas fa-angle-double-right"></i> BIBLIOTECA CENTRAL "MARTÍN ZAPATA"</p>
                        <p>Directora: Dra. SUSANA CARNIELLO</p>
                        <p>España 480, Planta Baja, 5500, Mendoza.</p>
                        <p>Tel.: (0261) 4493583 / 3584</p>
                        <p>Horarios: 7:30 a 13:00 hs. y 14:45 a 20:15 hs.</p>
                        <p>&nbsp;</p>
                    </div>
                	<div class="c30">
                    	<a href="mailto:scarniello@jus.mendoza.gov.ar">scarniello@jus.mendoza.gov.ar</a>
                    </div>
                </div>
                
                <div class="row">
                	<div class="c99 circ">SEGUNDA CIRCUNSCRIPCIÓN JUDICIAL</div>
                </div>
                <div class="row">
               		<div class="c70">
                    	<p><i class="fas fa-angle-double-right"></i> BIBLIOTECA "MANUEL A SÁEZ"</p>
                        <p>Las Heras 256, Casa Departamental, 5600, San Rafael, Mendoza</p>
                        <p>Tel.: (0260) 4449153</p>
                        <p>&nbsp;</p>                    
                    </div>
                	<div class="c30">email</div>
                </div>
             	
                <div class="row">
                	<div class="c99 circ">TERCERA CIRCUNSCRIPCIÓN JUDICIAL</div>
                </div>
                <div class="row">
               		<div class="c70">
                    	<p><i class="fas fa-angle-double-right"></i> BIBLIOTECA "HORACIO MIRI"</p>
                        <p>Dom.: </p>
                        <p>Tel.: (0263)  </p>
                        <p>&nbsp;</p>                    
                    </div>
                	<div class="c30"><a href="mailto:bibhmiri@jus.mendoza.gov.ar">bibhmiri@jus.mendoza.gov.ar</a></div>
                </div>                
                
                <div class="row">
                	<div class="c99 circ">CUARTA CIRCUNSCRIPCIÓN JUDICIAL</div>
                </div>
                <div class="row">
               		<div class="c70">
                    	<p><i class="fas fa-angle-double-right"></i> BIBLIOTECA "MARCOS M. BARRERA" </p>
                        <p>San Martín 1900, Centro Cívico Dr. Carlos Ponce, 5560, Tunuyán, Mendoza.</p>
                        <p>Tel.: (02622) 424100</p>
                        <p>Horario: 7:30 a 13:00 hs.</p>
                        <p>&nbsp;</p>
                    </div>
                	<div class="c30"><a href="mailto:bibliotecaty@jus.mendoza.gov.ar">bibliotecaty@jus.mendoza.gov.ar</a></div>
                </div>
            </div><!--esBib-->            
            
            <div id="esSer" class="cua">
            	<li>Consultas y asesoramiento en sala.</li>
                <li>Consultas telefónicas. </li>
				<li>Consulta online de base documental: doctrina y jurisprudencia.</li>
				<li>Préstamos a magistrados y funcionarios en despacho y a domicilio. </li>
				<li>Préstamos a abogados, estudiantes y público en general en sala. </li>
                <p>&nbsp;</p>
            </div><!--esSer-->
                        
            <div id="esHis" class="cua">
            	<p>La Suprema Corte de Justicia, por Acordada n&ordm; 13.332 del 8 de abril de 1936 organizó la Biblioteca de Tribunales y, el 28 de septiembre de 1942, por Acordada n&ordm; 4175 se puso al alcance de jueces, funcionarios y público en general, centralizándola en la 1ra. circunscripción con el nombre de &quot;MART&Iacute;N ZAPATA&quot;. Cuenta con aproximadamente 12.000 ejemplares entre doctrina, jurisprudencia y legislación. Las Bibliotecas del Poder Judicial de Mendoza son especializadas en ciencias jurídicas y sociales, siendo la Biblioteca &quot;MART&Iacute;N ZAPATA&quot; uno de los centros de información más importantes del interior del país, no solo por la cantidad de volúmenes que posee, sino también por los servicios que brinda. </p>
                <p>&nbsp;</p>
            </div><!--esHis-->
            
		</div><!--id="main"-->
	  
	</div><!--class="row"-->
		
		
	<div id="pie" class="row">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: </p><a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>
	</div>

</div><!--id=content-->

<script type="text/javascript">

esNavbar("nb_ini");



window.onscroll = function(){menufijo(); };

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

// Botón ir arriba
var mybutton = document.getElementById("irArriba");

function ver(id){	
	var t = "";
	switch(id){
		case "esBib": t = "BIBLIOTECAS"; break;
		case "esSer": t = "SERVICIOS"; break;
		case "esHis": t = "RESEÑA HISTÓRICA"; break;
	}
	$('esTitulo').innerHTML = t;
	
	var D = $('main').querySelectorAll("div.cua");
	var i = 0;
	for(i=0; i < D.length; i++){D[i].style.display = "none"; }
	$(id).style.display = "block";

}

</script>

</body>
</html>