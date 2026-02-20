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
<title>Jofre</title>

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
	<div class="expediente">Jofre, Rub&eacute;n Eduardo c/ Inversiones Inmobiliarias S.A. p / despido</div>
	<div class="fecha">14/02/2019</div>
	<div class="tribunal">Cuarta C&aacute;mara del Trabajo , Mendoza </div>
		
	<div id="ediOrigen">	
<!--EL DIAL	-->	
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo cita">CITA: AAB1C0 </span></p>
			<p class="celeste">El atraso en el pago de salarios configura una grave injuria a los intereses del trabajador, que lo autoriza a considerarse despedido.</p>
			<p>Autos n&ordm; 28.924 &ndash; &ldquo;Jofre, Rub&eacute;n Eduardo c/ Inversiones Inmobiliarias S.A. p / despido&rdquo; - CUARTA C&Aacute;MARA DEL TRABAJO DE MENDOZA (MENDOZA) &ndash; SALA UNIPERSONAL - 14/02/2019 </p>
			<div class="sumarios">
				<p class="azul">DESPIDO INDIRECTO. Art. 242 de la LCT. Injuria patronal. Contexto de las situaciones acaecidas. FALTA DE COBRO DE SALARIOS. Ausencia de ocupaci&oacute;n efectiva. Justificaci&oacute;n del despido decidido por el trabajador. Art.245 de la LCT. Indemnizaciones por despido. Procedencia. ADMISI&Oacute;N DE LA DEMANDA . </p>
				<p>&ldquo;El art. 242 LCT concede a las partes la facultad de denunciar el contrato fundado en justa causa en caso de inobservancia de la otra, de las obligaciones resultantes del mismo que configuren injuria y que por su gravedad no consienta la prosecuci&oacute;n de la relaci&oacute;n laboral.&rdquo; &ldquo;En el presente caso es el trabajador, quien en ejercicio del &quot;pacto comisorio&quot; que lleva impl&iacute;cito el contrato, se ha colocado en situaci&oacute;n de despido indirecto. Por lo que corresponde analizar la existencia o no de la injuria invocada.&rdquo; </p>
				<p>&ldquo;La jurisprudencia ha sostenido desde antiguo que el atraso en el pago de salarios configura una grave injuria a los intereses del trabajador y autoriza a &eacute;ste a considerarse despedido, sin que pueda invocarse como eximente de responsabilidad la cr&iacute;tica situaci&oacute;n econ&oacute;mica de la empresa (Krotoschin-Ratti, 'C&oacute;digo del Trabajo', 7&ordf; ed., p&aacute;gs. 210, 212 y 213). En efecto, 'no hay ninguna norma que faculte al empleador a demorar el pago de las remuneraciones por razones econ&oacute;micas. Si la fuerza mayor o la falta de trabajo estaban debidamente acreditadas, lo que debi&oacute; hacer es disponer las pertinentes suspensiones por aquellos motivos (arts. 218 y siguientes LCT), pero no incumplir la obligaci&oacute;n que le incumbe respecto del pago del salario (art. 76 LCT)' (CNAT, Sala IV, 16/11/2009, &ldquo;Balboni, Dante y otros c. Lloyd A&eacute;reo Boliviano S.A.&rdquo;, La Ley Online, AR/JUR/48950/2009). En igual sentido puede consultarse el precedente de esta C&aacute;mara de fecha 03/06/2010, &ldquo;Badino, Laura Leonor c. Fundaci&oacute;n Empresa De Mendoza&rdquo;, AR/JUR/26583/2010).&rdquo; </p>
				<p>&ldquo;En definitiva, el contexto de las situaciones acaecidas otorgan raz&oacute;n al trabajador, justificando las causas utilizadas (falta de cobro, falta de ocupaci&oacute;n efectiva) en su denuncia del contrato de trabajo (art. 242, LCT), lo que conlleva hacerlo acreedor de las indemnizaciones que por despido sin causa le corresponden (art. 245 y concs., LCT).&rdquo; </p>
		  </div>
	  </div><!--eldial-->
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
	
</div>
		
<div id="texto" class="datos">
	<iframe id="fr" src="28924_Jofre.pdf"></iframe>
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
