<?php header('Content-type: text/html; charset=utf-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>	
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	
	<link href="../fuentes/awesome/css/all.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="base/css/base.css"><!--
	<link rel="stylesheet" type="text/css" href="base/css/boletin.css">-->
	<title>Biblioteca</title>
	<script language="javascript" type="text/javascript" src="base/funciones/ajax.js"></script>	
    <script language="javascript" type="text/javascript" src="base/funciones/base.js"></script>	




<style>

#side, #main{float:left; height:100%; }

#side{width:20%; padding:20px 10px 20px 1px; border-right:0px solid #808080;  }

#main{width:80%; padding:20px 0px 20px 40px;   }

.vmenu{width:100%; margin:0 auto;  }

.vmenu a{background-color:#34495E; color:#F0F3F7; display:block; padding:10px 2px 10px 30px; text-decoration:none; margin:1px 0; font-size:14px;  }

.vmenu a:hover{background-color:#678AAB;  }

.vmenu a.fe{padding-left:60px; }

#biblios{width:100%; }
#biblios ol{padding:15px 30px 25px 30px; list-style-type: none; font-weight:bold; }
#biblios ol li ol{padding:15px 30px 15px 60px; list-style-type: square; font-weight:bold; }
#biblios ol li ol ul{padding:10px 20px 15px 20px; list-style-type:none; font-weight:normal;  }

u{text-decoration:underline; font-size:inherit; font-weight:inherit; }

@media screen and (max-width: 700px){
#biblios ol, #biblios ol li ol, #biblios ol li ol ul{padding:5px; list-style-type:none; font-size:12px; font-weight:normal;}

.c70l, .c30r{width:100%; clear:both; }
}



</style>

</head>


<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="base/images/logo_biblio.png" width="432" height="87"></a></div>



<div id="navbar"> </div>

<div id="content" class="content">		

			  
	<ul class="breadcrumb">
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/uno.php">Biblioteca</a></li>
		<!--<li>Boletines Diarios</li>-->
	</ul>
    
    <div class="row">
	
		<div id="side">  
			<div id="vmenu" class="vmenu">
				<a href="#">BIBLIOTECA</a>
				<!--<a href="#">SERVICIOS</a>
				<a href="#">ENLACES</a>
				<a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php">DOCTRINA</a>-->
                <a href="editoriales.php">Editoriales Online</a>
				<a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/mendoza.php">Destacados de Mendoza</a>
				<a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/uno.php">Boletines Diarios</a>
			</div>
		</div><!--id="side"-->
                
	  
		<div id="main">
        	
          <div id="historia">
              <h1>RESE&Ntilde;A HIST&Oacute;RICA </h1>
              
              <p>La Suprema Corte de Justicia, por Acordada n&ordm; 13.332 del 8 de abril de 1936 organiz&oacute; la Biblioteca de Tribunales y, el 28 de septiembre de 1942, por Acordada n&ordm; 4175 se puso al alcance de jueces, funcionarios y p&uacute;blico en general, centraliz&aacute;ndola en la 1ra. circunscripci&oacute;n con el nombre de &quot;MART&Iacute;N ZAPATA&quot;. Cuenta con aproximadamente 12.000 ejemplares entre doctrina, jurisprudencia y legislaci&oacute;n. Las Bibliotecas del Poder Judicial de Mendoza son especializadas en ciencias jur&iacute;dicas y sociales, siendo la Biblioteca &quot;MART&Iacute;N ZAPATA&quot; uno de los centros de informaci&oacute;n m&aacute;s importantes del interior del pa&iacute;s, no solo por la cantidad de vol&uacute;menes que posee, sino tambi&eacute;n por los servicios que brinda. </p>
          </div>
        
        
        
        	<div id="servicios"><p>&nbsp;</p>
                <h1>SERVICIOS</h1>    
            
                    <ul><li>Consultas y asesoramiento en sala.</li><li>Consultas telefónicas. </li>
                        <li>Consulta online de base documental: doctrina y jurisprudencia.</li>
                        <li>Préstamos a magistrados y funcionarios en despacho y a domicilio. </li>
                        <li>Préstamos a abogados, estudiantes y público en general en sala. </li>			
                    </ul>
       		</div>
        
        
			<div id="biblios"><p>&nbsp;</p>
              <h1>BIBLIOTECAS</h1>
              
              <ol>
                  <li><u>PRIMERA CIRCUNSCRIPCION JUDICIAL</u>
                      <ol>
                          <li>BIBLIOTECA CENTRAL &quot;MART&Iacute;N ZAPATA&quot; 
                              <ul>
                                  <li>
                                      <div class="subcolumns">
                                          <div class="c70l">Directora: Dra. SUSANA CARNIELLO</div>
                                          <div class="c30r"><a href="mailto:scarniello@jus.mendoza.gov.ar">scarniello@jus.mendoza.gov.ar</a></div>
                                      </div>
                                  </li>
                                  <li>España 480, Planta Baja, 5500, Mendoza.</li>
                                  <li>Tel.: (0261) 4493583/3584</li>
                                  <li>Horarios: 7:30 a 13:00 hs. y 14:45 a 20:15 hs.</li>	
                                  <li>
                                      <div class="subcolumns">
                                          <div class="c70l">Contacto:</div>
                                          <div class="c30r"><a href="mailto:biblioteca@jus.mendoza.gov.ar">biblioteca@jus.mendoza.gov.ar</a></div>
                                      </div>
                                  </li>
                                  <li>&nbsp;</li>	
                              </ul>
                          </li>
                         <!-- <li>EDIFICIO II 
                              <ul>
                                  <li>
                                      <div class="subcolumns">
                                          <div class="c70l">Responsable: Srta. MAR&Iacute;A TERESA ABBATE</div>
                                          <div class="c30r"><a href="mailto:mabbate@jus.mendoza.gov.ar">mabbate@jus.mendoza.gov.ar</a></div>
                                      </div>
                                  </li>
                                  <li>San Mart&iacute;n 322, 5º piso, 5500, Mendoza. </li>
                                  <li>Tel.: (0261) 4411536</li>
                                  <li>Horario: 7:30 a 13:00 hs.</li>
                                  <li>&nbsp;</li>	
                              </ul>				
                          </li>-->
                      </ol>		
                  </li>
                  <li><u>SEGUNDA CIRCUNSCRIPCION JUDICIAL</u>
                      <ol>
                          <li>BIBLIOTECA &quot;MANUEL A S&Aacute;EZ&quot;
                              <ul>
                                  <li>
                                      <div class="subcolumns">
                                          <div class="c70l">Responsable: Srta. MAR&Iacute;A GRACIELA BERTI</div>
                                          <div class="c30r">mail</div>
                                      </div>
                                  </li>
                                  <li>Las Heras 256,Casa Departamental, 5600, San Rafael, Mendoza </li>
                                  <li>Tel.: (0260) 4449153</li>	
                                  <li>&nbsp;</li>						
                              </ul>				
                          </li>
                      </ol>
                  </li>
                  <li><u>TERCERA CIRCUNSCRIPCION JUDICIAL</u>
                      <ol>
                          <li>BIBLIOTECA &quot;HORACIO MIRI&quot;
                              <ul>
                                  <li>
                                      <div class="subcolumns">
                                          <div class="c70l">Responsable: ...</div>
                                          <div class="c30r"><a href="mailto:bibhmiri@jus.mendoza.gov.ar">bibhmiri@jus.mendoza.gov.ar</a></div>
                                      </div>
                                  </li>
                                  <li>&nbsp;</li>	
                              </ul>
                          </li>
                      </ol>
                  </li>
                  <li><u>CUARTA CIRCUNSCRIPCION JUDICIAL</u>
                      <ol>
                          <li>BIBLIOTECA &quot;MARCOS M. BARRERA&quot;
                              <ul>
                                  <li>
                                      <div class="subcolumns">
                                          <div class="c70l">Responsable:...</div>
                                          <div class="c30r"><a href="mailto:bibliotecaty@jus.mendoza.gov.ar">bibliotecaty@jus.mendoza.gov.ar</a></div>
                                      </div>
                                  </li>
                                  <li>San Mart&iacute;n 1900, Centro C&iacute;vico Dr. Carlos Ponce, 5560, Tunuy&aacute;n, Mendoza. </li>
                                  <li>Tel.: (02622) 424100</li><li>Horario: 7:30 a 13:00 hs.</li>
                              </ul>
                          </li>
                      </ol>
                  </li>
              </ol>
              
          </div><!--biblios-->
		</div><!--id="main"-->
        
    </div><!--<div class="row">-->
    
    
</div> <!--id="content"-->

<script>
var mybutton = document.getElementById("irArriba");	
var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
</script>	
	


</body>
</html>
