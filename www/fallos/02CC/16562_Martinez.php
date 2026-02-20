<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="erreius";
//$edi="ij";
//$edi="laley";
$edi="microjuris";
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
<title>Mart&iacute;nez</title>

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

</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">Car&aacute;tula</div>
	<div class="fecha">28/06/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">
		
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-116675-AR | MJJ116675 | MJJ116675 </span></p>
			<p class="azul">RELACI&Oacute;N DE CAUSALIDAD - INTERESES - PERICIA M&Eacute;DICA - RIESGOS DEL TRABAJO - ART - ACCIDENTE DE TRABAJO - INCAPACIDAD LABORAL</p>
			<p>Responsabilidad de la ART por la incapacidad de la actora a ra&iacute;z del accidente sufrido mientras trabajaba, cuando tropieza con una baldosa suelta y cae de espalda, golpe&aacute;ndose violentamente contra el piso.</p>
			<p class="centro">Cuadro Cuantificatorio&nbsp;<br><img src="/fallos/01CL04/181220.png" border="0"  ></p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Cabe confirmar la sentencia en cuanto hizo lugar a la demanda por accidente deducida, cuando la actora se encontraba realizando sus tareas habituales y tropieza con una baldosa suelta y cae de espalda, golpeando violentamente contra el piso; ello, pues no se puede descartar la vinculaci&oacute;n entre las dolencias detectadas por el perito m&eacute;dico y el accidente sufrido, en tanto debe tenerse presente que la relaci&oacute;n de causalidad es un concepto eminentemente jur&iacute;dico regulado por el derecho sustancial. </p>
				<p>2.-El nexo de causalidad debe ser valorado por el juzgador de acuerdo a las circunstancias propias de cada caso y no se prueba solamente mediante los ex&aacute;menes de los expertos m&eacute;dicos, sino que constituye una circunstancia que los jueces deben determinar sobre la base del c&uacute;mulo del material probatorio disponible, apreciado conjuntamente. <br>
				</p>
			</div>
	  </div>
	
	
	
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 5057/18</span></p>	
			<div class="sumarios">
				<h4>Alimentos</h4>
				<p>Resulta   ser un elemento dirimente a los fines de dilucidar si el rubro   vi&aacute;ticos/vianda debe ser o no incluido en la base de c&aacute;lculo para   establecer la cuota alimentaria, analizar si el pago de dicho &iacute;tem en   rigor resulta un recurso para "disfrazar" el salario, esto es, si las   sumas pagadas resultan acordes o no para cubrir los gastos a los que   est&aacute;n destinadas (alojamiento, comidas, etc.), dependiendo ello de las   especiales circunstancias de cada caso particular, debiendo tambi&eacute;n   analizarse la implicancia que tiene adoptar una u otra soluci&oacute;n en el   monto final de la cuota. Y en autos, de los bonos y liquidaciones de   haberes acompa&ntilde;ados, surge que el demandado se desempe&ntilde;a como personal   administrativo -Jefe de Divisi&oacute;n Administrativa I, prestando servicios   en la Secretar&iacute;a T&eacute;cnica; que el importe por vi&aacute;ticos se encuentra   incorporado al salario como un adicional m&aacute;s, sin exigir rendici&oacute;n de   cuentas por los gastos efectivamente realizados. Por ende, no   corresponde excluirlo de la base de c&aacute;lculo, toda vez que el interesado   no ha invocado ni probado que para desarrollar su trabajo deba   trasladarse o hacerlo en horarios en los que sufrague gastos de comida   y/o habitaci&oacute;n de su bolsillo.</p>
			</div>				
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
	<p>PEGAR TEXTO DEL FALLO</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
