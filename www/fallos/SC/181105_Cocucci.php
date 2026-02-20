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
<title>COCUCCI</title>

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
	<div class="expediente">Cocucci Adriana Maria c/ Municipalidad de Lujan de Cuyo p/ acci&oacute;n procesal administrativa</div>
	<div class="fecha">05/11/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo cita">AAADB1 </span></p>
			<p class="celeste">La empleada p&uacute;blica, quien fue contratada bajo la modalidad de &ldquo;personal temporario&rdquo; en exceso del l&iacute;mite legal, qued&oacute; al margen de la protecci&oacute;n contra la ruptura del v&iacute;nculo laboral. En consecuencia, debe ser indemnizada.</p>
			<p>13039960995 &ndash; &ldquo;Cocucci Adriana Maria c/ Municipalidad de Lujan de Cuyo p/ acci&oacute;n procesal administrativa&rdquo;</p>
			<div class="sumarios">
				<p class="azul">EMPLEO P&Uacute;BLICO. Protecci&oacute;n contra el despido arbitrario. ESTABILIDAD. Prestaci&oacute;n de labores en municipio. Relaci&oacute;n laboral bajo la modalidad de &ldquo;personal temporario&rdquo;. Exceso del l&iacute;mite legal. Art. 14 bis de la Constituci&oacute;n Nacional. Indemnizaci&oacute;n. ADMISI&Oacute;N DE LA DEMANDA. </p>
				<p>&ldquo;(&hellip;) el obrar de la administraci&oacute;n, en cuanto vincul&oacute; a la actora en una relaci&oacute;n laboral bajo la modalidad de &ldquo;personal temporario&rdquo;, en exceso del l&iacute;mite legal signific&oacute;, para quien cumpli&oacute; sus servicios en forma continuada, dejarlo al margen de toda protecci&oacute;n contra la ruptura del v&iacute;nculo laboral, lo que resulta ileg&iacute;timo y determina la procedencia de la indemnizaci&oacute;n en los t&eacute;rminos indicados ut supra.&rdquo; </p>
				<p>&ldquo;Por lo expuesto, en consonancia con lo dictaminado por Procuraci&oacute;n General y si mi voto es compartido por mis colegas de Sala, corresponde admitir la acci&oacute;n procesal administrativa en an&aacute;lisis, haciendo lugar a la indemnizaci&oacute;n peticionada en los t&eacute;rminos antes expuestos con los intereses pertinentes desde que dicha suma era debida&rdquo; </p>
		  </div>
	  </div>	
		
				
	</div><!--ediOrigen-->		
</div><!-- datos -->
		
		
		
<div id="texto" class="datos">
	<iframe id="fr" src="181105_Cocucci.pdf"></iframe>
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
