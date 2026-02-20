<?php header('Content-type: text/html; charset=utf-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>	
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	
	<link href="../fuentes/awesome/css/all.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="base/css/base.css">
	<link rel="stylesheet" type="text/css" href="base/css/boletin.css">
	
	<script language="javascript" type="text/javascript" src="base/funciones/ajax.js"></script>	
    <script language="javascript" type="text/javascript" src="base/funciones/base.js"></script>	
	<script language="javascript" type="text/javascript" src="base/funciones/boletin.js"></script>


	<title>UNO</title>	

<style>

#side, #main{float:left; height:100%; }

#side{width:20%; padding:20px 10px 20px 1px; border-right:0px solid #808080;  }

#main{width:80%; padding:20px 0px 20px 20px;   }

.vmenu{width:100%; margin:0 auto;  }

.vmenu a{background-color:#34495E; color:#F0F3F7; display:block; padding:10px 2px 10px 30px; text-decoration:none; margin:1px 0; font-size:14px;  }

.vmenu a:hover{background-color:#678AAB;  }

.vmenu a.fe{padding-left:60px; }


#esBoletin{ }


#esFecha{background-color:#F9F9F9; padding:15px; border:1px solid #CCCCCC; color:#F37A1F;  }

#esListado h3 {padding:15px; border-bottom:1px dotted #808080; }

#esListado h4 {padding:5px 15px 5px 15px; border-bottom:1px dotted #808080; }

#esListado h5 {padding:5px 15px 5px 15px; border-bottom:1px dotted #808080; }

#esListado .item{padding:17px 15px 17px 15px; text-align:justify; border-bottom:1px dotted #808080; }

#esListado .item:hover

#esListado .item .renglon{line-height:normal !important; font-size:15px;}

#esListado .item .tit, #esListado .item .voz{line-height:1.5; font-size:15px; font-weight:500;  }
#esListado .item div a{font-size:15px; }</style>

</head>


<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="base/images/logo_biblio.png" width="432" height="87"></a></div>



<div id="navbar"> </div>

<div id="content" class="content">		

			  
	<ul class="breadcrumb">
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/uno.php">Biblioteca</a></li>
		<li>Boletines Diarios</li>
	</ul>


	<div class="row">
	
		<div id="side">  
			<div id="vmenu" class="vmenu">
				<!--<a href="#">BIBLIOTECAS</a>
				<a href="#">SERVICIOS</a>
				<a href="#">ENLACES</a>
				<a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php">DOCTRINA</a>
                <a href="editoriales.php">Editoriales Online</a>
				<a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/mendoza.php"><b>Destacados de Mendoza</b></a>-->
				<a href="#">Boletines Diarios</a>
			</div>
		</div><!--id="side"-->
	  
		<div id="main">
			<div id="esBoletin">
				<h2 class="esDia" id="esFecha"></h2></div>
				<div id="esListado"></div>		
			
			</div><!--esBoletin-->	
		</div><!--id="main"-->
	  
	</div><!--class="row"-->
		
		
	<div id="pie">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
	</div>





</div><!--id=content-->
<script>
// BOTON IR ARRIBA
var mybutton = document.getElementById("irArriba");	
var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

if(window.addEventListener){
	window.addEventListener("load", inicio); 
	
}else if(window.attachEvent){
	window.attachEvent("onclick", inicio); 
}


function inicio(){
	var hoy = esHoy(); //ajax
	$('esFecha').innerHTML = "BOLET&Iacute;N DEL:" + hoy;
	buscaBol("",hoy,"visibles"); //boletin.js
	
}
</script>



</body>
</html>