<?php 
$edi="eldial";
include("../funciones/ip.php");
$Ip = esPodJud($edi);
if($Ip==""){header("Location: http://www.eldial.com/nuevo/index.asp"); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>El Dial</title>

<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; font-size:14px; }

body{width:98%; margin:5px auto; border:1px solid #000; }

#contenedor{
margin:1px; 
border:1px solid #CCCCCC;
background-color:#FFFFFF;
color:#000000;
}

#descarga{
margin:0;
padding:5px 15px;
text-align:right;
border-top:6px solid #184365;
background-color:#184365;
color:#FFFFFF;
}

#div.vetexto{
/*font-size:87.5%;*/
padding:20px;
text-align:justify;
border-top:0px solid #CCCCCC;
background-color:#FFFFFF;
}

#pie{
text-align:right;
font-size:68.8%;
padding:5px;}

div.cuadro{border:1px solid #CCCCCC; width:100%; margin:0px auto; background-color:#fff; color:#000; padding:0px;  }
div.cuadro p{font-weight:bold; padding:5px 4%; color:#184365 }

#logo{width:100%; margin:10px auto; background-color:#FFFFFF; color:#000000; padding:0px;   }
#logo p{font-weight:normal; padding:1px 4%; font-size:12px; }
#logo p a{font-size:30px; text-decoration:none; font-weight:bold; }


/*table{border:0px solid #000; width:98%; }*/
table{border-bottom: 1px solid #ccc; width:100%; padding-bottom:20px;}
table tbody tr th{text-align:left; padding:10px 4%; border-bottom: 1px solid #ccc;}
table tbody tr td{text-align:left; padding:5px 4%; border-bottom:0; }
table tbody tr td.borde_right{border-right: 1px solid #ccc; }
.azul{color:#184365 !important; display:inline; margin-bottom:inherit; font-size:inherit; }
.azulclaro{color:#4780BF !important; display:inline; margin-bottom:inherit; font-size:inherit; }
.rojo{color:#BE131F !important; display:inline; margin-bottom:inherit; font-size:inherit; }
#resumen p span.azul{display: block; margin-bottom:14px; }



/*table tbody tr td{text-align:center; font-size:13px;
padding:2px 1px; border:1px solid #CCC; line-height:115%; border-bottom:0;}*/


#datos, #resumen, #fallo{padding:10px 4%; margin:0; }

p{text-align:justify; }
#fallo p{line-height:150%; margin:1.2em 0; }
#resumen p{line-height:110%; margin:1.2em 0; }
/*#resumen p{border-bottom:1px solid #D6D6D6; padding-bottom:1em; }
#resumen p:last-of-type,  #resumen p .azul{border-bottom:0px solid #D6D6D6; padding-bottom:0;}*/

#datos p{margin:1em 0; }
#datos p label{color:#004d82; font-size:12px; font-weight:bold; }
#datos p a{color:#004d82; font-size:inherit; font-weight:bold; }
div.tit{text-align:center; background-color:#1881AB; color:#FFFFFF; padding:5px 0; width:90%; margin:20px auto;  border:1px solid #1881AB; }
b{font-weight:bold; font-size:inherit; }

tr.encabeza{color:#0E4961; background-color:#E2E7E9;}
tr.encabeza td{padding:7px 0; border-bottom:0; }



</style>
</head>

<body>
<div id="contenedor">
<div id="descarga">BIBLIOTECA MART&Iacute;N ZAPATA</div>
<p>&nbsp;</p>

<div id="logo">
	<p><a href="http://www.eldial.com/nuevo/index.asp" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a></p>
	<p><span class="azul">Citar: elDial.com -</span><span class="rojo">AAA7CE</span></p>
	
</div>
<div class="cuadro"><p>Resumen del Fallo</p></div>

<div id="resumen">

  <p class="azulclaro"> <br>Fue despedido tras aparecer bailando en un video, sobre una mesa de la oficina con el torso desnudo y la cabeza tapada. Dicha filmaci&oacute;n se subi&oacute; a Internet, a un sitio de acceso p&uacute;blico, con el nombre de la empresa.</p>
  <p style="border-bottom: 1px dotted #ccc;">Autos n&ordm; 151.362 - &ldquo;D. M. J. M. c/ R. D. S.R.L. p/ despido&rdquo; - TERCERA CAMARA DEL TRABAJO DE MENDOZA (MENDOZA) &ndash; 14/03/2018 <br>&nbsp;</p>

  <p class="azul">DESPIDO CON CAUSA. Injuria laboral. El trabajador apareci&oacute; en un video grabado en la oficina, bailando con el torso desnudo y la cabeza tapada sobre una mesa. Filmaci&oacute;n subida a &ldquo;YouTube&rdquo;, a un sitio p&uacute;blico, con el nombre de la empresa. PRUEBA. Pericia inform&aacute;tica, acta notarial y testimonial rendida. HECHOS DE GRAVEDAD QUE NO AVALAN LA CONTINUIDAD DEL V&Iacute;NCULO. Arts. 242 y 243 de la LCT. Justificaci&oacute;n del despido decidido por la empleadora  </p>
  <p>&ldquo;La pericia en inform&aacute;tica realizada en autos da cuenta que el procedimiento seguido al labrar el acta notarial fue el correcto, para obtener la captura del video en cuesti&oacute;n. Se encuentra por tanto probado que el actor particip&oacute; de esa reuni&oacute;n bailando sobre una mesa de la oficina de la demandada, con el torso desnudo y la cabeza tapada. Que se grab&oacute; un video que fue subido a youtube a un sitio de acceso p&uacute;blico y con el nombre de la empresa. Que quienes participaron del video admitieron la falta y pidieron disculpas. No as&iacute; el actor, que no mostr&oacute; arrepentimiento.&rdquo;</p>
  <p>&ldquo;Como conclusi&oacute;n: Apreciando prudencialmente los hechos acontecidos, estimo que los mismos constituyen una falta de gravedad suficiente para no consentir la prosecuci&oacute;n del v&iacute;nculo; falta que ha sido probada con el CD que contiene el video, el acta notarial y la testimonial rendida. En consecuencia son ciertos los hechos afirmados tanto en la carta documento como en la contestaci&oacute;n de la demanda.&rdquo;</p>
  <p>&ldquo;En s&iacute;ntesis y atento a las consideraciones formuladas, entiendo que se ha configurado la injuria laboral imputable al actor y que, en consecuencia, es justa la causa por la que se produjo el distracto laboral (arts.242 y 243 LCT).&rdquo;</p>

</div><!--resumen-->

<div class="cuadro"><p>Fallo Completo</p></div>
<div id="fallo">
	<p>Autos n&ordm; 151.362 - &ldquo;D. M. J. M. c/ R. D. S.R.L. p/ despido&rdquo; - TERCERA CAMARA DEL TRABAJO DE MENDOZA (MENDOZA) &ndash; 14/03/2018</p>

    <p>En la Ciudad de Mendoza, a los catorce d&iacute;as del mes de Marzo de 2018, reunidos en su Sala de Acuerdos los Sres. Jueces de la Excma. Tercera C&aacute;mara de Trabajo, Dres. In&eacute;s B. Rauek de Yanz&oacute;n , M&oacute;nica A. Arroyo y Marcelo M.Chiarpotti, trajeron a deliberaci&oacute;n para sentencia definitiva, los autos N&ordm; 151.362 caratulados &ldquo;D J M C/ R D SRL p/ DESPIDO&rdquo;, de cuyas constancias,</p>
    <p>RESULTA:</p>
    <p>TEXTO</p>
    <p>&nbsp; </p>
</div><!--fallo-->
    

</div><!--contenedor-->
</body>
</html>
