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
	<link rel="stylesheet" type="text/css" href="base/css/edi.css">
	<script language="javascript" type="text/javascript" src="base/funciones/ajax.js"></script>	
	<script language="javascript" type="text/javascript" src="base/funciones/base.js"></script>	
	<title>Editoriales</title>	

</head>


<body id="esbody">

<a id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="base/images/logo_biblio.png"></a></div>

<div id="navbar" class="navbar"></div>

<div id="content" class="content">		

	<ul class="breadcrumb">
		<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>	 
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/ini.php">Biblioteca</a></li>
		<li id="breadFinal">Editoriales</li>
	</ul>


	<div class="row">	
		<div id="side">  
			<div id="vmenu" class="vmenu">
				<div class="nolink"><i class="fas fa-caret-square-right"></i> Suscripciones Vigentes</div>
                
                <a class="logo" href="https://ar.lejister.com/" target="_blank" title="lejister.com"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/base/logos/lejister/lejister250x50.gif" name="Lejister"></a>
                
                <a class="logo" href="https://ar.microjuris.com/" target="_blank" title="Microjuris"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/base/logos/microjuris/microjuris799x160.gif" name="Microjuris"></a>
                
                <a class="logo" href="https://www.rubinzalonline.com.ar/index.php" target="_blank" title="Rubinzal Online"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/base/logos/rubinzal/rubinzal257x50.gif" title="Rubinzal"></a>
				                
                <div class="nolink"><i class="fas fa-caret-square-right"></i> Acceso Gratuito</div>
                
                <a class="logo" href="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1" target="_blank" title="Thomson Reuters - La Ley"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/base/logos/thomson/thomson250x50.gif" name="La Ley"></a>
                
                <a class="logo" href="http://www.saij.gob.ar/" title="Servicio Argentino de Información Jurídica" target="_blank"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/base/logos/saij/saij250x50i.gif"></a>
                
                <a class="logo" href="https://www.pensamientocivil.com.ar/" title="Pensamiento Civil" target="_blank"><img src="base/logos/pcivil/pcivil410x82.jpg"></a>
                
                <a class="logo" href="http://www.pensamientopenal.com.ar/" title="Revista Pensamiento Penal" target="_blank"><img src="base/logos/ppenal/ppenal280x56.gif"></a>
                
			</div>
		</div><!--id="side"-->
	  
		<div id="main">
        	<h2 id="esTitulo">EDITORIALES ONLINE</h2>            
			
            <div class="row">
            
            	<div class="c50">
                	<div class="caja">
                    	<div class="desc"><a href="https://ar.lejister.com/" target="_blank" title="lejister.com">Lejister</a></div>
                		<img src="base/logos/lejister/capacita.png" width="2137" height="1068" alt="Capacitación">
                    </div>
                    
                    <div class="caja">
                    	<div class="desc"><a href="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1" target="_blank" title="Thomson Reuters - La Ley">Thomson Reuters - La Ley</a></div>
                    	<video width="320" height="240" controls>
                     	 <source src="base/logos/thomson/sil.mp4" type="video/mp4">
                     	 <source src="base/logos/thomson/sil.ogg" type="video/ogg">
                     	 Your browser does not support the video tag.
                    	</video>
                    </div>
                </div>
                
                <div class="c50">                	
                    <div class="caja">
                		<div class="desc"><a href="https://ar.microjuris.com/" target="_blank" title="Microjuris">Microjuris</a></div>
                		<img src="base/logos/microjuris/neo.gif" width="601" height="601">
                        
                        <div class="row redes">
                            <a href="https://api.whatsapp.com/send?phone=5491122602006" target="_blank" title="Whatsapp"><img src="base/logos/microjuris/icon-whatsapp.png"></a>
                            <a href="https://www.instagram.com/microjuris_arg/?hl=es-la" target="_blank" title="Instagram"><img src="base/logos/microjuris/icon-inst.png" width="24" height="24"></a>
                            <a href="https://twitter.com/microjurisar" target="_blank" title="Twitter"><img src="base/logos/microjuris/icon-tw.png" width="24" height="24"></a>
                            <a href="https://www.facebook.com/microjurisar" target="_blank" title="Facebook"><img src="base/logos/microjuris/icon-fb.png" width="24" height="24"></a>
                   		</div>
                    </div><!--caja-->                                   
                        
              </div>                    

            </div>               
            
		</div><!--id="main"-->
	  
	</div><!--class="row"-->	
		
	<div id="pie" class="row">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar"></p>Ing. Amira Eluani</a>
	</div>

</div><!--id=content-->

<script type="text/javascript">

esNavbar("nb_edi");

window.onscroll = function(){menufijo(); };

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

var mybutton = document.getElementById("irArriba");

</script>


</body>
</html>