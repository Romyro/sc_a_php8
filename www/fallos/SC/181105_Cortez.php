<?php
include("../funciones/ip.php");
//$edi="actualidad";
$edi="eldial";
//$edi="erreius";
//$edi="ij";
//$edi="laley";
//$edi="microjuris";
//$edi="rubinzal";
$Ip = getRealIpAddr();
//$Ip=1;
switch($edi){
	case "actualidad": $web="http://www.actualidadjuridica.com.ar"; break;
	case "eldial": $web="https://www.eldial.com"; break;
	case "erreius": $web="https://www.erreius.com/"; break;
	case "ij": $web="https://ar.lejister.com/index.php"; break;
	//case "laley": $web="informacionlegal.com.ar"; $mas=""; break;
	case "microjuris": $web = "http://ar.microjuris.com"; break;
	case "rubinzal": $web="http://www.rubinzalonline.com.ar"; break;
}//end switch
if($Ip==""){header("Location: $web"); exit; }

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CORTEZ</title>

<style>

*{box-sizing:border-box; font-family:Arial, Helvetica, sans-serif; font-size:16px; margin:0; padding:0; }
body{width:90%; margin:2px auto; padding:0 20px;  }

#top{background-color:#023E68; color:#FFFFFF; }
#top h1, #top h2{display:block; }
#top h1{background-color:#023E68; padding:10px 20px; font-size:22px; font-weight:bold; }
#top h1 .poju{font-size:19px; font-weight:normal; }
#top h2{background-color:#034F84; padding:5px 20px; font-size:18px; font-weight:normal; text-align:right; }

#pie p{text-align:right; font-size:12px; color:#012640; }
#pie p .mas{font-size: 10px; }
#pie p .mas a{font-size: inherit; color: inherit; }

p{font-size:15px; text-align:justify; }
b{font-family:inherit; font-size:inherit; font-weight:bold; color:inherit; }
.centro{text-align:center; }

.datos{margin:5px 0 10px 0; padding:15px 40px 0px 40px; border:1px solid #EEEEEE; }

.expediente, .fecha, .tribunal{font-weight:bold; padding:5px 0; }
.expediente{font-size:20px;  /*text-transform:uppercase; */}
.tribunal{/*text-transform:uppercase;*/ }

#ediOrigen div p{padding:5px 0 5px 0; }

p > a{font-size:16px; font-weight:bold; text-decoration:none; color:inherit; }
p .cita{font-size:14px; }

#actualidad, #eldial, #ij, #microjuris, #rubinzal{margin-top:20px; line-height:100%; }

#ediOrigen div .sumarios{margin:5px 0; padding:5px 0; }
#ediOrigen div .sumarios p{margin:10px 0; }

#actualidad .rojo {color:#A1161A; }

#eldial .rojo{color:#BF2126; }
#eldial .azul{color:#08517C; }
#eldial .celeste{color:#3A77BB; }
#eldial .sumarios{border-top:1px dotted #CCCCCC; margin:15px 0 10px 0; }

#erreius > p:nth-child(2){margin:10px 0; padding:10px 5px; border-top:1px solid #666666; border-bottom:1px solid #666666; font-size:14px; font-style:italic; font-weight:bold; }

#ij .rojo{color:#B93020; }
#ij .sumarios ol{font-size:15px; }
#ij .sumarios ol li{text-align:justify; font-size:15px; }
#ij .sumarios ol li{margin:0px 16px; padding: 0 5px;}
#ij p label{font-size:inherit; }

#microjuris .azul{color:#075084;  }
#microjuris .celeste{color:#01adf2; }

#rubinzal .azul, #rubinzal .sumarios h4{color:#337AB7; padding-top:15px; }
#rubinzal .sumarios p{line-height:120%; }

#texto p{line-height:150%; padding:10px 0; }


iframe{width:100%; border:0; margin:auto;  }

</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">Cortez Quiroz Guillermo en j&deg; 48341 Cortez Quiroz, Guillermo Eduardo c/ Inversiones Inmobiliarias, S.A. y ots. s/ despido (48341) p/ recurso ext.de inconstitucionalidad</div>
	<div class="fecha">05/11/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo cita">AAADB4</span></p>
			<p class="celeste">Esta sentencia del M&aacute;ximo Tribunal de la provincia de Mendoza analiza la figura del &ldquo;desistimiento t&aacute;cito&rdquo;, dentro del derecho procesal laboral.</p>
			<p>Causa n&deg; 13-01957732-9/1 &ndash; &ldquo;Cortez Quiroz Guillermo en j&deg; 48341 Cortez Quiroz, Guillermo Eduardo c/ Inversiones Inmobiliarias, S.A. y ots. s/ despido (48341) p/ recurso ext.de inconstitucionalidad&rdquo; &ndash; STJ DE MENDOZA &ndash; SALA SEGUNDA - 05/11/2018</p>
			<div class="sumarios">
				<p class="azul">PROCESO LABORAL. Desestimiento t&aacute;cito, planteado por la accionada. Provincia de Mendoza. Art. 108, quinto p&aacute;rrafo, del C&oacute;digo Procesal Laboral. Constitucionalidad de la norma. EL &ldquo;DESESTIMIENTO&rdquo; DEBE SER EXPRESO, de acuerdo al Art. 277 de la LCT. Principio de &ldquo;irrenunciabilidad&rdquo; y principio &ldquo;protectorio del trabajador&rdquo;. Art. 14 bis de la CN y reglas espec&iacute;ficas de la materia. Recurso extraordinario provincial. Admisi&oacute;n. Incidente de prescripci&oacute;n por desistimiento t&aacute;cito. Rechazo. </p>
				<p>&ldquo;Conforme a lo expuesto, el art. 108 quinto p&aacute;rrafo del C&oacute;digo Procesal Laboral, lejos de ser violatorio de los principios constitucionales, fue incorporado por ley 7678 a fin de tornar operativas las garant&iacute;as all&iacute; reconocidas (art. 14 bis Constituci&oacute;n Nacional) en consecuencia, la constitucionalidad de la norma se impone.&rdquo; </p>
				<p>&ldquo;A este punto cabe diferenciar ambos conceptos, por un lado la prescripci&oacute;n liberatoria es un modo de extinci&oacute;n de las obligaciones que se encuentra prevista por el derecho de fondo (arts. 2532 y conc. CCyCN), mientras que la caducidad de instancia es un instituto establecido por los c&oacute;digos de rito que permite, en determinados supuestos, poner fin al proceso ante la inactividad de las partes.&rdquo; </p>
				<p>&ldquo;Sin perjuicio de tal diferencia conceptual, ambos institutos se encuentran claramente entrelazados -tal como surge del art. 2547 del C&oacute;digo Civil y Comercial de la Naci&oacute;n- ya que, en definitiva, la caducidad de instancia permite hacer efectiva la prescripci&oacute;n de la acci&oacute;n. (&hellip;) No obstante ello, la norma se&ntilde;alada del C&oacute;digo Civil y Comercial de la Naci&oacute;n no resulta de aplicaci&oacute;n al presente caso, teniendo en cuenta que en el derecho procesal laboral no existe el desistimiento t&aacute;cito (debiendo ser expreso, art. 277 Ley de contrato de trabajo), ni tampoco caducidad de instancia. En consecuencia, el derecho de fondo no modifica en este caso, la norma establecida por el C&oacute;digo Procesal Laboral (art. 108 C&oacute;digo Procesal Laboral).&rdquo; </p>
		  </div>
	  </div>	
		
						
	</div><!--ediOrigen-->		
</div><!-- datos -->

			
		
<div id="texto" class="datos">
	<iframe id="fr" src="181105_Cortez.pdf"></iframe>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>


<script language="javascript" type="text/javascript">

// BIEN
var x = document.defaultView; //alert(x);
var w = x.innerWidth; //alert(w);
var h = x.innerHeight; //alert(h);
document.getElementById('fr').style.height = h + "px";

</script>

</body>
</html>
