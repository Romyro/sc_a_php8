<?php
header ('Content-type: text/html; charset=utf-8');
$fechab = $_GET['fecha']; //echo $fechab; exit;
?>

<!DOCTYPE html>
<html lang="es">
<head>	
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	
	<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/base.css">
	<link rel="stylesheet" type="text/css" href="css/boletin.css">
	
	<script language="javascript" type="text/javascript" src="../boletines4/funciones/ajax.js"></script>	
	<script language="javascript" type="text/javascript" src="funciones/boletin.js"></script>
	<script language="javascript" type="text/javascript">fechab = '<?php echo $fechab; ?>'</script>

	<title>Bibliotetcas</title>	

<style>
	
#biblios{width:100%; }
#biblios ol{padding:15px 30px 25px 30px; list-style-type: none; font-weight:bold; }
#biblios ol li ol{padding:15px 30px 15px 60px; list-style-type: square; font-weight:bold; }
#biblios ol li ol ul{padding:10px 20px 15px 20px; list-style-type:none; font-weight:normal;  }
</style>

</head>


<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="../boletines4/images/logo_biblio.png"></a></div>

<div id="navbar"> 
      <a href="https://jusmendoza.gob.ar/" title="Inicio Poder Judicial"><i class="fas fa-home"></i>&nbsp; Inicio</a>
      <a href="../../biblioteca/boletines2/index.php" title="Biblioteca Martín Zapata">Biblioteca</a>
      <a href="../../bib/doctrina/consulta/consultar.php" title="Doctrina">Doctrina</a>
      <a href="../../bib/jurisprudencia/consultar.php" title="Juriprudencia">Jurisprudencia</a>
      <!--<a href="https://wwwjuri.jus.mendoza.gov.ar/organismos/fallos_judiciales/plenarios_2010/INDICE_TOMO_I.htm" title="Plenarios">Plenarios</a>	-->		  	  
</div>

<div id="content" class="content">		

	<ul class="breadcrumb">
		<!--<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>-->	 
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Biblioteca</a></li>
		<li>Bibliotecas</li>
	</ul>


  <div id="biblios" class="row">
		
	<ol>
		<li><u>PRIMERA CIRCUNSCRIPCION JUDICIAL</u>
			<ol>
				<li>BIBLIOTECA CENTRAL &quot;MART&Iacute;N ZAPATA&quot; 
					<ul>
						<li>
							<div class="row">
								<div class="c70">Directora: Dra. SUSANA CARNIELLO</div>
								<div class="c30"><a href="mailto:scarniello@jus.mendoza.gov.ar">scarniello@jus.mendoza.gov.ar</a></div>
							</div>
						</li>
						<li>España 480, Planta Baja, 5500, Mendoza.</li>
						<li>Tel.: (0261) 4493583/3584</li>
						<li>Horarios: 8:00 a 13:00 hs. </li>	
						<li>
							<div class="row">
								<div class="c70">Contacto:</div>
								<div class="c30"><a href="mailto:biblioteca@jus.mendoza.gov.ar">biblioteca@jus.mendoza.gov.ar</a></div>
							</div>
						</li>
						<li>&nbsp;</li>	
					</ul>
				</li>
				
			</ol>		
		</li>
		<li><u>SEGUNDA CIRCUNSCRIPCION JUDICIAL</u>
			<ol>
				<li>BIBLIOTECA &quot;MANUEL A S&Aacute;EZ&quot;
					<ul>
						<li>
							<div class="row">
								<div class="c70">Responsable: </div>
								<div class="c30"> </div>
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
							<div class="row">
								<div class="c70">Responsable: ...</div>
								<div class="c30"><a href="mailto:bibhmiri@jus.mendoza.gov.ar">bibhmiri@jus.mendoza.gov.ar</a></div>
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
							<div class="row">
								<div class="c70">Responsable:...</div>
								<div class="c30"><a href="mailto:bibliotecaty@jus.mendoza.gov.ar">bibliotecaty@jus.mendoza.gov.ar</a></div>
							</div>
						</li>
						<li>San Mart&iacute;n 1900, Centro C&iacute;vico Dr. Carlos Ponce, 5560, Tunuy&aacute;n, Mendoza. </li>
						<li>Tel.: (02622) 424100</li><li>Horario: 7:30 a 13:00 hs.</li>
					</ul>
				</li>
			</ol>
		</li>
	</ol>
	  
	</div><!--class="row"-->
		
		
	<div id="pie">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
	</div>





</div><!--id=content-->
<script>

window.onscroll = function(){menufijo(); };

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;



// BOTON IR ARRIBA
var mybutton = document.getElementById("irArriba");

function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}

function menufijo(){
	if(window.pageYOffset >= sticky){navbar.classList.add("sticky"); }
	else{navbar.classList.remove("sticky"); }
	
	//BOTON IR ARRIBA
	if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){mybutton.style.display = "block"; } 
    else{mybutton.style.display = "none"; }
}

if(window.addEventListener){
	window.addEventListener("load", inicio); 
	
}else if(window.attachEvent){
	window.attachEvent("onclick", inicio); 
}

/*
function inicio(){
	var hoy = esHoy(); //ajax
	$('esFecha').innerHTML = "BOLET&Iacute;N DEL:" + hoy;	
	buscaBol("",hoy,"visibles"); //boletin.js
//	if(fechab!=""){buscaBol("",fechab,"muestra"); }
}

*/
</script>



</body>
</html>