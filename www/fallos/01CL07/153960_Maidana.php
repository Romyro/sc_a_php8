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
<title>Maidana</title>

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
	<div class="expediente">Maidana, Fernanda Micaela c. Gim&eacute;nez, Maria Emilia p/ despido</div>
	<div class="fecha">21/02/2019</div>
	<div class="tribunal">S&eacute;ptima C&aacute;mara del Trabajo , Mendoza </div>
		
	<div id="ediOrigen">	
<!--EL DIAL	-->	
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo cita">AAB1A6 </span></p>
			<p class="celeste">La trabajadora manifest&oacute; un accionar reticente a recibir la carta documento, misiva que le fue enviada por la empleadora en respuesta a su emplazamiento. Por ello, se desestima su reclamo y se considera configurada la figura del &ldquo;abandono de trabajo&rdquo;, conforme al art&iacute;culo 244 de la LCT. </p>
			<p>Autos n&deg; 153.960 - &ldquo;Maidana, Fernanda Micaela c. Gim&eacute;nez, Maria Emilia p/ despido&rdquo; - S&Eacute;PTIMA C&Aacute;MARA DEL TRABAJO DE MENDOZA (MENDOZA) - SALA UNIPERSONAL - 21/02/2019 </p>
			<div class="sumarios">
				<p class="azul">COMUNICACIONES LABORALES. INTIMACIONES. Despido. ABANDONO DE TRABAJO. Art. 244 de la LCT. Conducta presumida en un marco de &ldquo;lealtad y buena fe&rdquo;. Arts. 62 y 63 de la LCT. Teor&iacute;a de la &ldquo;voluntad recepticia&rdquo; y teor&iacute;a de la &ldquo;responsabilidad del riesgo por el medio empleado&rdquo;. Carta documento que efectivamente lleg&oacute; a la esfera de conocimiento de la actora. Accionar de la destinataria reticente a recibir la misiva. DESESTIMACI&Oacute;N DE LA DEMANDA . </p>
				<p>&ldquo;(&hellip;) la carta documento llega a la esfera de conocimiento de la actora y, por lo tanto, toma efectivo conocimiento de la misma, (&hellip;) cuando la compa&ntilde;&iacute;a postal comparece a su domicilio y no puede entregarla por estar cerrado - ausente y deja el aviso de visita. Dado que la conducta presumida en un marco de lealtad y buena fe en el convenio laboral (arts. 62 y 63 L.C.T.) exige que la actora, quien previamente hab&iacute;a emplazado a la demandada a que cumpliera una serie de deberes normativos en el &aacute;mbito del contrato de trabajo por v&iacute;a postal, efect&uacute;a los actos necesarios para tomar conocimiento de la respuesta que le env&iacute;a la demandada como lo son apersonarse en la sede de la empresa de correo y solicitar se le entregue el despacho postal dirigido a su nombra. Y, m&aacute;s a&uacute;n, cuando la compa&ntilde;&iacute;a postal le deja un aviso de visita, raz&oacute;n por la cual, no puede esgrimir que desconoce que la destinataria de su intimaci&oacute;n se la ha contestado.&rdquo; </p>
				<p>&ldquo;En este tipo de casos, como los del sub examen, y a estar a la &ldquo;teor&iacute;a de la voluntad recepticia&rdquo; y de la &ldquo;teor&iacute;a de la responsabilidad del riesgo por el medio empleado&rdquo;, se ha dirimido entonces que la carta documento efectivamente llega a la esfera de conocimiento del destinatario (la actora) por asumir un accionar reticente a recibir la misiva, deslindando toda responsabilidad del remitente (la demandada), a pesar de haber elegido el medio de comunicaci&oacute;n, a quien no se le puede cargar con las consecuencias de las maniobras seguidas por el destinatario con el objeto de imposibilitar la recepci&oacute;n de la misiva que se le ha dirigido.&rdquo; </p>
				<p>&ldquo;En suma, el distracto laboral se opera por un despido directo justificado por abandono de trabajo en los t&eacute;rminos del art. 244 de la L.C.T., toda vez que la actora no da cumplimiento al emplazamiento contenido en la carta documento que le env&iacute;a la demandada (&hellip;), para que se reincorporara a su trabajo (&hellip;) y, por lo tanto, la rescisi&oacute;n del convenio laboral se concreta el d&iacute;a (&hellip;) cuando llega a su esfera de conocimiento la misiva que le dirige la demandada (&hellip;) y no concurre a la empresa postal a retirar la pieza postal, no obstante el aviso de visita que se le deja en la oportunidad.&rdquo; </p>
		  </div>
	  </div><!--eldial-->				
	</div><!--ediOrigen-->		
</div><!-- datos -->


<div id="texto" class="datos">
	<iframe id="fr" src="153960_Maidana.pdf"></iframe>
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
