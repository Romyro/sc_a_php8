<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../fuentes/awesome/css/all.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="base/css/base.css">
	<!--<link rel="stylesheet" type="text/css" href="base/css/mendoza.css">
	
	<script language="javascript" type="text/javascript" src="base/funciones/ajax.js"></script>	
    <script language="javascript" type="text/javascript" src="base/funciones/base.js"></script>	-->


	<title>EDITORIALES</title>
	
	
	
<style>
#Derecha, #Izquierda{float:left; margin-top:3px; width:50%; }
.container{padding:10px 30px !important; }
#Izq{height:100%; }
#Der{padding-left:10px;}

div.gallery{border:0px solid #ccc;  }
div.gallery:hover{border: 1px solid #777; }

div.gallery img, div.c50 img, div.c50 video {width: 100%; height: auto; }
div.gallery p{color:#FFF; background-color:#34495e; font-family:"Font Awesome 5 Free"; font-size:18px; padding:10px 20px 10px 20px; }
div.gallery:hover p{border:0; }

div.desc{padding:10px 15px; text-align:left; }


.responsive{padding: 0 6px; float: left; width: 99.99999%; margin-bottom:5px; } /* 1 columnas */
.responsive4{padding: 0 6px; float: left; width: 49.99999%; margin-bottom:5px; } /* 2 columnas */

.c28p{float:right; margin-top:3px; width:28px; }

#Der.c80 div.row div.c50 div.row div.c28p img{width:24px; height:24px; }

.titulo{
    color: #34495e;
    font-size: 24px !important;
    font-weight: 600 !important;
    text-transform: none;
    text-shadow: none;
    display: block;
    line-height: 120%;
    max-width: 100%;
    overflow: inherit;
    text-overflow: inherit;
    vertical-align: top;
    white-space: inherit;
}

@media only screen and (max-width: 700px) {
 /* .responsive {
    width: 49.99999%;
    margin: 6px 0;
  }*/
}

@media only screen and (max-width: 500px) {
  .responsive {
    width: 100%;
  }
}

.clearfix:after {
  content: "";
  display: table;
  clear: both;
}

.rubinzal{background-color:#0033CC; }
.thomson{background-color:#FE7E00; }
.pcivil{background-color:#1e5eb4; }
</style>
	
</head>

<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="base/images/logo_biblio.png" width="432" height="87"></a></div>

<div id="navbar"> 
</div>

<div id="content" class="content">			  
	<ul class="breadcrumb">
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/uno.php">Biblioteca</a></li>
		<li>Editoriales Online</li>
	</ul>
		
	<div class="row">
		<div id="Izq" class="c20">            
            <div class="responsive"><div class="gallery">
            	<p>Suscripciones Vigentes</p>
            </div></div>
           
            <div class="responsive"><div class="gallery">
            	<a href="https://ar.lejister.com/" target="_blank" title="lejister.com"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/base/logos/lejister/lejister250x50.gif" width="250" height="50"  name="Lejister"></a>
            </div></div>
            
             <div class="responsive"><div class="gallery">
            	<a href="https://ar.microjuris.com/" target="_blank" title="Microjuris"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/base/logos/microjuris/microjuris799x160.gif" width="799" height="160" name="Microjuris"></a>
            </div></div>
            
            <div class="responsive"><div class="gallery rubinzal">
            	<a href="https://www.rubinzalonline.com.ar/index.php" target="_blank" title="Rubinzal Online"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/base/logos/rubinzal/rubinzal257x50.gif" width="257" height="50" title="Rubinzal"></a>
            </div></div>
            
            <div class="responsive"><div class="gallery thomson">
           	 <a href="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1" target="_blank" title="Thomson Reuters - La Ley"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/base/logos/thomson/thomson250x50.gif" width="250" height="50" name="La Ley"></a>
            </div>
            
            </div><div class="clearfix"></div>
            
            <div class="responsive"><div class="gallery">
            	<p>Acceso Gratuito</p>
            </div></div>
            
            <div class="responsive"><div class="gallery">
            	<a href="http://www.saij.gob.ar/" title="Servicio Argentino de Información Jurídica" target="_blank"><img src="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/base/logos/saij/saij250x50i.gif" width="250" height="50"></a>
            </div></div>
            
            <div class="responsive"><div class="gallery pcivil">
           	 <a href="https://www.pensamientocivil.com.ar/" title="Pensamiento Civil" target="_blank"><img src="base/logos/pcivil/pcivil410x82.jpg" width="410" height="82"></a>
            </div></div>
            
            <div class="responsive"><div class="gallery">
            	<a href="http://www.pensamientopenal.com.ar/" title="Revista Pensamiento Penal" target="_blank"><img src="base/logos/ppenal/ppenal280x56.gif" width="280" height="56"></a>
            </div></div>
            
            <div class="responsive"></div>
            <div class="clearfix"></div>
     
		</div><!--Izq -->
		
		
		
		<div id="Der" class="c80">
			
        	<h1 class="titulo">EDITORIALES ONLINE</h1>	
			<div class="row">
            	<div class="c50">
                    <div class="desc"><a href="https://ar.lejister.com/" target="_blank" title="lejister.com">Lejister</a></div>
                	<img src="base/logos/lejister/capacita.png" width="2137" height="1068" alt="Capacitación">
                    <br>
                    <div class="desc"><a href="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1" target="_blank" title="Thomson Reuters - La Ley">Thomson Reuters - La Ley</a></div>
                    <video width="320" height="240" controls>
                      <source src="base/logos/thomson/sil.mp4" type="video/mp4">
                      <source src="base/logos/thomson/sil.ogg" type="video/ogg">
                      Your browser does not support the video tag.
                    </video>

                </div>
                
                <div class="c50">
                	<div class="desc"><a href="https://ar.microjuris.com/" target="_blank" title="Microjuris">Microjuris</a></div>
                	<img src="base/logos/microjuris/neo.gif" width="601" height="601">
                    <div class="row">
                    	<div class="c28p cen"><a href="https://api.whatsapp.com/send?phone=5491122602006" target="_blank" title="Whatsapp"><img src="base/logos/microjuris/icon-whatsapp.png" width="24" height="24"></a></div>
                    	<div class="c28p cen"><a href="https://www.instagram.com/microjuris_arg/?hl=es-la" target="_blank" title="Instagram"><img src="base/logos/microjuris/icon-inst.png" width="24" height="24"></a></div>
                    	<div class="c28p cen"><a href="https://twitter.com/microjurisar" target="_blank" title="Twitter"><img src="base/logos/microjuris/icon-tw.png" width="24" height="24"></a></div>
                    	<div class="c28p cen"><a href="https://www.facebook.com/microjurisar" target="_blank" title="Facebook"><img src="base/logos/microjuris/icon-fb.png" width="24" height="24"></a></div>
                    </div>
                   
                </div>
            </div>              
            

      
    

		
		</div><!--Der -->
	
	</div>
    
    
    
  
	
<div id="pie">
<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>
Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
</div>	
		
	
	

<a id="abajo"></a>
</div><!--content-->

<script type="text/javascript">
var mybutton = document.getElementById("irArriba");	
var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;


</script>

</body>
</html>
