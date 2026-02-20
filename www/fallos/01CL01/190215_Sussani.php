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
<title> </title>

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
	<div class="expediente">Sussani, Marcelo Enrique c/ Uno Gr&aacute;fica S.A p/ despido</div>
	<div class="fecha">15/02/2019</div>
	<div class="tribunal">Primera C&aacute;mara del Trabajo - Mendoza </div>
		
	<div id="ediOrigen">	
<!--EL DIAL	-->	
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo cita">AAB105</span></p>
			<p class="celeste">C&Aacute;LCULO DE SALARIOS. Esta interesante sentencia de Mendoza analiza el art&iacute;culo 58 del Laudo 17/75, que busca establecer &ldquo;condiciones dignas de trabajo&rdquo; para los dependientes de las empresas de prensa. El c&aacute;lculo dispuesto en la norma se contrapone con la &ldquo;potencialidad productiva del establecimiento&rdquo;.</p>
			<p>010401-158757 - &ldquo;Sussani, Marcelo Enrique c/ Uno Gr&aacute;fica S.A p/ despido&rdquo; - PRIMERA C&Aacute;MARA DEL TRABAJO DE MENDOZA (MENDOZA) - 15/02/2019 </p>
			<div class="sumarios">
				<p class="azul">TRABAJADORES DE PRENSA. Sindicato. Legitimaci&oacute;n activa. REMUNERACI&Oacute;N. Art. 58 del Laudo 17/75. Interpretaci&oacute;n normativa. Condiciones dignas de trabajo. Potencialidad productiva del establecimiento que no guarda proporcionalidad con la modalidad de c&aacute;lculo de los salarios. Arts. 14 y 17 de la Constituci&oacute;n Nacional. Se declara la inconstitucionalidad del Art. 58 del Laudo 17/75. DIFERENCIAS SALARIALES. Rechazo. </p>
				<p>&ldquo;Finalmente, la razonabilidad cuando guarda proporci&oacute;n con sus fines. (&hellip;) El art. 58, como todo el contenido del Laudo 17/75 busca establecer condiciones dignas de trabajo para los dependientes de las empresas de prensa, ese es el fin que persigue, pero no guarda proporcionalidad en cuanto que su aplicaci&oacute;n implica consecuencias m&aacute;s graves,  como ser&iacute;a la imposibilidad de que el establecimiento pueda continuar funcionando, en suma, la preservaci&oacute;n de la actividad. En otras palabras, la potencialidad productiva del establecimiento no guarda proporcionalidad con la modalidad de c&aacute;lculo de los salarios que fija el tan mentado art. 58.&rdquo;</p>
				<p> &ldquo;Tambi&eacute;n resulta confiscatorio en cuanto que aniquilar&iacute;a la fuente de trabajo por ser los montos salariales tan excesivos (C.S.J.N. &ldquo;Dordal&rdquo; Fallo 189-234; &ldquo;de Gil&rdquo; Fallo 195-270) y entonces, est&aacute; en contra de  lo dispuesto por el art. art. 14 C.N. cuando consagra el derecho de usar y disponer de la propiedad, de ejercer toda industria l&iacute;cita y de comerciar, como asimismo el art. 17 de la C.N. cuando dispone que la propiedad es inviolable.&rdquo; </p>
				<p>&ldquo;En consecuencia declaro la inconstitucionalidad del art. 58 del Laudo 17/75 y rechazo el reclamo de diferencias salariales efectuado por los actores.&rdquo; </p>
		  </div>
	  </div><!--eldial-->
	
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
<div id="texto" class="datos">
	<iframe id="fr" src="190215_Sussani.pdf"></iframe>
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
