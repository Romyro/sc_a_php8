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
<title>Direcci&oacute;n Provincial...</title>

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
.expediente{font-size:20px;  text-transform:uppercase; }
.tribunal{text-transform:uppercase; }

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
	<div class="expediente">Sindicato de Trabajadores Viales de Mendoza c/ Direcci&Oacute;n Provincial de Vialidad Gob. de la Prov. Mza p/ amparo sindical p/ recurso ext.de inconstitucionalidad</div>
	<div class="fecha">05/09/2018</div>
	<div class="tribunal">Suprema Corte de Justicia -  Sala Segunda -  Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo cita">AAABF3 </span></p>
			<p class="celeste">Consideraciones sobre la procedencia del recurso extraordinario en el orden provincial, &iquest;qu&eacute; sucede con las decisiones que no son definitivas?.</p>
			<p>Causa n&deg; 13-04001697-4/1 &ndash; &ldquo;Sindicato de Trabajadores Viales de Mendoza c/ Direcci&oacute;n Provincial de Vialidad Gob. de la Prov. Mza p/ amparo sindical&rdquo; p/ recurso ext.de inconstitucionalidad&rdquo; - CORTE SUPREMA DE JUSTICIA DE MENDOZA - 05/09/2018</p>
			<div class="sumarios">
				<p class="azul">PROCESO LABORAL. Provincia de Mendoza. Recurso extraordinario en el orden local. Alegaci&oacute;n de arbitrariedad que no suple el cumplimiento del &ldquo;REQUISITO DE SENTENCIA DEFINITIVA&rdquo;, a los efectos de la admisi&oacute;n de la queja. Decisiones reca&iacute;das en medidas precautorias. AMPARO SINDICAL. Aplicaci&oacute;n de CCT. Recurso de inconstitucionalidad. Rechazo </p>
				<p>&ldquo;Este Superior Tribunal ha decidido que s&oacute;lo resulta susceptible de los recursos extraordinarios en el orden local, la decisi&oacute;n que pone fin al pleito, que dirime el debate sobre el aspecto principal de la contienda, impidiendo a su vez toda discusi&oacute;n ulterior sobre el mismo, o aqu&eacute;lla que, pese a resolver una cuesti&oacute;n incidental, obsta a la prosecuci&oacute;n de la causa. Tales condiciones integran el concepto de definitividad erigido como recaudo formal de procedibilidad de la queja y por tanto, de cumplimiento insoslayable (LA 84-318; 86- 475; 85-21; 99-316; 128-22).&rdquo; </p>
				<p>&ldquo;Es criterio constante e invariable que no proceden los recursos extraordinarios en el orden local, contra la decisi&oacute;n reca&iacute;da en medidas precautorias. Ello as&iacute;, por cuanto carecen del rasgo de definitividad, toda vez que sus efectos, como su misma existencia meramente provisional, est&aacute;n subordinados al fallo a dictarse en el aspecto principal. Se juzga la definitividad por la naturaleza de la decisi&oacute;n y no por su resultado... (LS 398-059).&rdquo; </p>
				<p>&ldquo;Por otra parte, la alegaci&oacute;n de arbitrariedad no suple el cumplimiento del requisito de sentencia definitiva a los efectos de la admisi&oacute;n de la queja (LA 104-258).&rdquo;</p>
		  </div>
	  </div>	
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
<div id="texto" class="datos">
	<iframe id="fr" src="180905_Direccion.pdf"></iframe>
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
