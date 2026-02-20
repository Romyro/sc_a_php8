<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../../../../fuentes/awesome/css/all.css" rel="stylesheet">
 	<script language="javascript" type="text/javascript" src="../../../funciones/ajax.js"></script>

	<title>Boletín Especial</title>
	
	
	
<style>@charset "utf-8";

*{margin:0; padding:0; box-sizing:border-box; font-family: 'Font Awesome 5 Free', Arial, Helvetica, sans-serif;  line-height:1.5; }

body{width:100%; margin:0 auto; border-top:5px solid #5480B9; border-bottom:5px solid #5480B9; background-color:#FFFFFF; }

::before, ::after {box-sizing:inherit;}

.header{padding:5px 0; }

#navbar{overflow:hidden; background-color:#34495E; color: #f1f1f1; }

#navbar a{float:left; display:block; color:#f2f2f2; text-align:center; text-decoration:none; padding: 6px 15px 6px 15px !important;
font-size: 15px; font-weight: normal; font-family: "Font Awesome 5 Free", Arial, Helvetica, sans-serif;  }

#navbar a:hover{background-color:#ddd; color:black; }

#navbar a.active{background-color:#4CAF50; color:white; }

.content{padding:16px 30px; }

.sticky{position:fixed; top:0;
  width:100%; /* Igual al ancho del body menos los padding laterales ->94-6=88 */
}

.sticky + .content{padding-top:60px; }    

.row::after {
    content: "";
    display: table;
    clear: both;
}

.imagen{height:auto; vertical-align:middle; border:0; }



.c01, .c05, .c10, .c15, .c18, .c20, .c22, .c23, .c25, .c30, .c33, .c34, .c35, .c40, .c45, .c50, .c55,
.c60, .c65, .c70, .c75, .c80, .c84, .c85, .c90, .c95 {float:left; margin-top:3px;}

.c01{width:1%; }  
.c05{width:5%; } 
.c10{width:10%; } 
.c15{width:15%; }
.c18{width:18%; }
.c20{width:20%; }
.c22{width:22%; }
.c23{width:23%; }
.c25{width:25%; }
.c30{width:30%; }
.c33{width:33%; }
.c34{width:34%; }
.c35{width:35%; }
.c40{width:40%; }
.c45{width:45%; }
.c50{width:50%; }
.c55{width:55%; }
.c60{width:60%; }
.c65{width:65%; }
.c70{width:70%; }
.c75{width:75%; }
.c80{width:80%; }
.c84{width:84%; }
.c85{width:85%; }
.c90{width:90%; }
.c95{width:95%; }

.izq{text-align:left; }
.cen{text-align:center; }
.der{text-align:right; }

#irArriba {
    display: none;
    position: fixed;
    bottom: 20px;
    right: 5px;
    z-index: 99;
    font-size: 24px;
    border: none;
    outline: none;
    color: #2980B9;
    cursor: pointer;
    line-height: normal;
    margin: 0;
    padding: 0;
    background-color: transparent;
}


#pie{text-align:right; padding:10px 15px 5px 15px; font-size:12px; line-height:normal; }
#pie p, #pie p br{color:#939eb4; }
#pie p a{font-size:inherit; line-height:inherit; }

table{width:100%; border:0; }

table.encabeza{ background-color:#587c4c; color:#FFF; }
table.encabeza td{padding:3px 10px; color:#EEEEEE; vertical-align:top; }
.encabeza > tbody:nth-child(1) > tr:nth-child(n) > td:nth-child(2){color:#FFF !important; }

table.temas td{padding:3px 15px; background-color:#F4F4F4; }
.temas td a{display:block; text-align:left;  text-decoration:none; color:#2980B9; font-size:16px; font-weight:bold; line-height:1.2 !important; padding-top:10px; padding-bottom:10px; }

.temas td a:hover{color:#3997D3; text-decoration:underline; }

p{margin:5px 10px 10px 10px !important; text-align:justify; }

</style>
	
</head>

<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>	
<div class="header row" >
	<a href="#"><img class="imagen" src="../../../../interno/anexo/images/logo_biblio.png"></a>
</div>

<div id="navbar">
<a title="Inicio" href="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php"><i class="fas fa-home"></i> Biblioteca</a>
<a title="Boletines Diarios" href="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Boletines Diarios</a></div>
<!--<div id="menuD" class="fixed"></div>-->

<div id="content" class="content">	
    
    
    <table class="encabeza" cellspacing="0" cellpadding="0">
    	<tr>
    	  <td colspan="2" style="background-color:#ececec; padding:10px 10px;"><a href="https://ar.lejister.com/" title="Lejister" target="_blank"><img src="logo.png" width="144" height="22"></a></td>
        </tr>
        
  		<tr bgcolor="#587C4C">
			<td style="padding:10px 10px; color:#EEEEEE; background-color: rgba(0,0,0,0.3);" colspan="2">PUBLICACION REVISTA JURÍDICA DE CUYO - Número 10 - Mayo 2021</td>
		</tr>
		
        <tr>
          <td width="13%" style="background-color:#FFF">&nbsp;</td>
          <td width="87%" style="background-color:#FFF">&nbsp;</td>
        </tr>
     </table>
     
     <table class="temas" cellspacing="0" cellpadding="0">
        <tr >
          <td style="font-size:13px;">Título:</td>
          <td><a target="_blank" href="../../biblioteca/boletines2/especiales/2021/210610/Alferillo.php" title="Doctrina">La tutela constitucional del medio ambiente en la República Argentina</a></td>
        </tr>
        <tr>
          <td style="font-size:13px;">Autor:</td>
          <td>Alferillo, Pascual E.&nbsp;</td>
        </tr>
        <tr>
        <tr>
          <td style="font-size:13px;">Cita:</td>
          <td>IJ-MCCXXIV-38&nbsp;</td>
        </tr>
        
        <tr>
          <td width="10%" style="background-color:#FFF">&nbsp;</td>
          <td width="90%" style="background-color:#FFF">&nbsp;</td>
        </tr>
        
        <tr>
          <td style="font-size:13px;">Título:</td>
          <td>
          <a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/especiales/2021/210610/Torre.php" target="_blank" title="Doctrina">La frustración de la finalidad del contrato en el Código Civil y Comercial de la Nación</a></td>
        </tr>
        <tr>
          <td style="font-size:13px;">Autor:</td>
          <td>de la Torre de Yanzón, Elena</td>
        </tr>
        <tr>
          <td style="font-size:13px;">Cita:</td>
          <td>IJ-MCCXXIV-41&nbsp;</td>
        </tr>
        
        <tr>
          <td width="10%" style="background-color:#FFF">&nbsp;</td>
          <td width="90%" style="background-color:#FFF">&nbsp;</td>
        </tr>
        <tr>
          <td style="font-size:13px;">Título:</td>
          <td><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/especiales/2021/210610/Pandiella.php" target="_blank" title="Doctrina">Definiciones en la Ley de Tránsito</a></td>
        </tr>
        <tr>
          <td style="font-size:13px;">Autor:</td>
          <td>Pandiella Molina, Juan Carlos</td>
        </tr>
        <tr>
          <td style="font-size:13px;">Cita:</td>
          <td>IJ-MCCXXIV-43 &nbsp;</td>
        </tr> 
        <tr>
        
          <td width="10%" style="background-color:#FFF">&nbsp;</td>
          <td width="90%" style="background-color:#FFF">&nbsp;</td>
        </tr>     
        
        <tr>
          <td style="font-size:13px;">Título:</td>
          <td><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/especiales/2021/210610/Riveros.php" target="_blank" title="Doctrina">La sociedad farmacéutica</a></td>
        </tr>
        <tr>
          <td style="font-size:13px;">Autor:</td>
          <td>Riveros, María Eugenia</td>
        
        <tr>
          <td style="font-size:13px;">Cita:</td>
          <td>IJ-MCCXXIV-45</td>
        </tr>
        
        <tr>
          <td width="10%" style="background-color:#FFF">&nbsp;</td>
          <td width="90%" style="background-color:#FFF">&nbsp;</td>
        </tr>
        
        <tr>
          <td style="font-size:13px;">Título:</td>
          <td><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/especiales/2021/210610/Vargas.php" target="_blank" title="Doctrina">El margen de apreciación nacional</a></td>
        </tr>
        <tr>
          <td style="font-size:13px;">Autor:</td>
          <td>Vargas Balaguer, Humberto G.</td>
        </tr>
        <tr>
          <td style="font-size:13px;">Cita:</td>
          <td>IJ-MCCXXVI-691</td>
        </tr>
        
        <tr>
          <td width="10%" style="background-color:#FFF">&nbsp;</td>
          <td width="90%" style="background-color:#FFF">&nbsp;</td>
        </tr>
        
        <tr>
          <td style="font-size:13px;">Título:</td>
          <td><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/especiales/2021/210610/Penasco.php" target="_blank" title="Doctrina">Principio de oportunidad. Bases para simplificar el proceso penal y lograr respuestas jurisdiccionales satisfactorias. Insignificancia, solución de conflicto, suspensión del juicio a prueba</a></td>
        </tr>
        <tr>
          <td style="font-size:13px;">Autor:</td>
          <td>Peñasco, Pablo G.</td>
        </tr>
        <tr>
          <td style="font-size:13px;">Cita:</td>
          <td>IJ-MCCXXVI-694</td>
        </tr>
        
        <tr>
          <td width="10%" style="background-color:#FFF">&nbsp;</td>
          <td width="90%" style="background-color:#FFF">&nbsp;</td>
        </tr>
        <tr>
          <td style="font-size:13px;">Título:</td>
          <td><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/especiales/2021/210610/Fernandez.php" target="_blank" title="Doctrina">Algunas consideraciones éticas en la Ley Nº 9001 de Mendoza</a></td>
        </tr>
        <tr>
          <td style="font-size:13px;">Autor:</td>
          <td>Fernández, Jorge Luis</td>
        </tr>
        <tr>
          <td style="font-size:13px;">Cita::</td>
          <td> IJ-MCCXXVI-696</td>
        </tr>
    </table>
        
        
    
    
    			
			
		
	
	
<div id="pie">
<p class="der"><b>Biblioteca Martín Zapata - Informática Documental<br></b>
Desarrollo y Programaci
ón: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
</div>	
		</div><!--sonDatos-->
	
	
<a id="abajo"></a>
</div><!--content-->

<script type="text/javascript">
//Get the button
var mybutton = document.getElementById("irArriba");

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}


function menufijo2() {
  
  if(window.pageYOffset >= sticky){navbar.classList.add("sticky"); } 
  else{navbar.classList.remove("sticky"); }
  
  if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){mybutton.style.display = "block"; } 
  else{mybutton.style.display = "none"; }
  
}


var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
window.onscroll = function() {menufijo2()};

</script>

</body>
</html>
