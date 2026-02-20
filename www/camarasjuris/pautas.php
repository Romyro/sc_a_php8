<?php //header("Location: http://www.jus.mendoza.gov.ar/camarasjuris/index5.php"); exit; ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<?php 
include('../corte2/interno/funciones/ip.php');
$ip = getRealIpAddr();
?>
<title>JURISPRUDENCIA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" cuerpo="-1" >
<meta http-equiv= "pragma" cuerpo="no-cache" >
<meta name="language" cuerpo="ES">
<!--
<link rel="stylesheet" href="/corte2/interno/css/visualiza.css" type="text/css" media="all" >
-->
<style>

*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; list-style-type:none; font-size:16px; }

h1{font-size:190%; }
h2{font-size:170%; }
h3{font-size:160%; }
h4{font-size:125%; }
h5{font-size:120%; }
h6{font-size:100%; }

html, body{ margin:0; padding:0;  background-color:#FFFFFF; }

#contenedor{width:760px; margin:10px auto; background-color:#F4F5F6; border:1px solid #244D6D; }

#top{margin:0; padding:0; background:#556F7D; background-color:#033263;  background-image:url(/corte2/interno/images/azul20x90.png); background-position:0 0; background-repeat:repeat-x; height:120px;}

#cuerpo{clear:left;}

#pie{background:#CCCCCC; text-align:right; padding:10px; height:1%; background-color:#F5F5F5; }

#pie p, #pie p a{font-size:11px; }

.escudo{float:left; margin:auto 15px auto 20px; height:116px; width:92px; }

#pautas{padding:10px 20px; }

h1{display:block; text-align:left; text-indent:30px; margin:20px 0 40px 0; color:#032E5D; }
h4{margin:20px 0 10px 0; text-indent:30px; color:#032E5D; }
p{text-align:justify; text-indent:30px; margin-bottom:40px; color:#032E5D;}

#nombreTri{color:#FFFFFF; text-align:right; font-size:220%; padding:15px 20px 15px 0; font-weight:bold;  }

.hr{
background-image:url(/corte2/interno/images/hr-bg.gif);background-position: 0 0; background-repeat: repeat-x; height: 5px; margin-bottom: 1em; }

#pie{background-color:#F5F5F5;margin:0; padding:0; }
#pie p{text-align:right; margin:0; padding:0 5px 10px 0; font-size:11px; }

#pie p a{font-size:11px; text-align:right; margin:0; padding:0;  }

</style>
</head>

<body>
<div id="contenedor">
<div id="top">
<img src="/corte2/interno/images/escu_bco_negro.gif" class="escudo">
	<div id="nombreTri"><br>PODER JUDICIAL DE MENDOZA<br></div>	
</div>




<div id="menuh"><a id="top" name="top"></a>
	<!--<ul><li><a href='/corte2/interno/index.php'title="Carga" target="_blank">Jurisprudencia</a></li>
	<li><a href="/corte2/externo/index.php" title="Consultas" target="_self">Consultas</a></li>
	<li><a href="http://www.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php" title="TESAURO" target="_blank">Tesauro</a></li>
	<li><a href="/corte2/interno/pautas.php" title="Pautas" target="_self" id="focus">Pautas para Sumariar</a></li>
	</ul>-->
</div><!--menuh-->

<div id="cuerpo">
	<div id="pautas">
		<h1>PAUTAS PARA LA REDACCI&Oacute;N DE SUMARIOS</h1>
		<div class="hr"></div>
		<h4>DOCTRINA &Uacute;NICA</h4>
		<p>Cada sumario debe contener una sola doctrina. En consecuencia, se deben elaborar tantos sumarios como doctrinas surjan del fallo. Para elllo el elaborador del sumario, luego de leer la sentencia, debe desentra&ntilde;ar cada uno de los temas que se tratan, y una vez individualizados, redactar un sumario par cada uno de ellos. </p>
		<h4>AUTONOM&Iacute;A O AUTOSUFICIENCIA</h4>
		<p>Los sumarios de jurisprudencia deben contener conceptos que se valgan por s&iacute; mismos sin necesidad de recurrir para su compresi&oacute;n a la lectura del fallo, o a otros sumarios del mismo. </p>
		<h4>GENERALIDAD</h4>
		<p>Debe darse un sentido generalizado al contendio del sumario, de manera que no s&oacute;lo se adapte al caso concreto, sino que pueda ser aplicado a otros similares. </p>
		<h4>ABSTRACCI&Oacute;N</h4>
		<p>Todo sumario jurisprudencial debe ser atemporal, aespacial y apersonal. Es decir, que para la elaboraci&oacute;n del mismo deben dejarse de lado los datos de tiempo, lugar y personas o cosas que fueron tratados en la sentencia, y que no guardan relaci&oacute;n directa e inmediata con la doctrina expresada en el sumario.<br>
	    La aplicaci&oacute;n de esta pauta depender&aacute; de cada rama del derecho, ya que existen algunas que presentan mayor grado de casuismo que otras, como es el derecho penal o el laboral.</p>
		<h4>HECHOS RELEVANTES</h4>
		<p>En los sumarios de jurisprudencia no deben mencionarse los presupuestos de hecho descriptos en la sentencia, salvo que los mismos tengan relevancia jur&iacute;dica y su descripci&oacute;n contribuya a precisar la interpretaci&oacute;n judicial. Para determinar si los hechos son o no relevantes, cabe preguntarse si haciendo abstracci&oacute;n de ellos, el sumario pierde o no entidad o sentido jur&iacute;dico. </p>
		<h4>BREVEDAD Y CONSICI&Oacute;N</h4>
		<p>La comprensi&oacute;n de un texto est&aacute; en directa relaci&oacute;n con la extensi&oacute;n de las frases utilizadas, por ello, &eacute;stas deben ser breves y concisas. </p>
		<h4>CLARIDAD Y CONCRECI&Oacute;N</h4>
		<p>La informaci&oacute;n dada por el sumario debe ser expresada en forma sencilla, directa y utilizando un vocabulario jur&iacute;dico adecuado, permitiendo la compresi&oacute;n del mismo con la primera lectura. Para ello es fundamental que el sumario sea concreto, es decir, que se deben evitar las cuestiones que no son esenciales, dejando de lado todo lo accesorio.</p>
		<h4>FIDELIDAD</h4>
		<p>El sumario correctamente confeccionado debe prescindir de todad interpretaci&oacute;n o apreciaci&oacute;n personal que desvirt&uacute;e lo expresado por el magistrado de la sentencia. </p>
		<h4>SUMARIO TEXTUAL</h4>
		<p>Nada impide que un p&aacute;rrafo textual del fallo, se utilice como sumario, siempre que re&uacute;na la totalidad de las pautas para la redacci&oacute;n del mismo.</p>
		<h4>T&Iacute;TULOS</h4>
		<p>El t&iacute;tulo que se asigne al sumario debe tener una perfecta correspondencia con el mismo. El t&iacute;tulo debe reflejar el contenido tem&aacute;tico del sumario, y no el de la sentencia.<br>
		Las voces que se utilicen en el t&iacute;tulo deben ordenarse de lo general a lo particular.</p>
	
	</div>
	<!--pautas--></div>
<!--cuerpo-->
<div class="hr"></div>
<div id="pie"><p>Webmaster:&nbsp;<a href="mailto:aeluani@jus.mendoza.gov.ar">Ingeniera Amira Eluani</a>&nbsp;-&nbsp;Tel.:&nbsp;02614493202&nbsp;&nbsp;</p></div><!--pie-->



</div><!--contenedor-->

</body>
</html>
