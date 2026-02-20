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
	<div class="expediente">Car&aacute;tula</div>
	<div class="fecha">28/06/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">	
<!--EL DIAL	-->	
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo cita">CITA</span></p>
			<p class="celeste">Esta sentencia del M&aacute;ximo Tribunal de la provincia de Mendoza analiza la figura del &ldquo;desistimiento t&aacute;cito&rdquo;, dentro del derecho procesal laboral.</p>
			<p>Causa CARATULA AGAIN </p>
			
			<div class="sumarios">
				<p class="azul">PROCESO LABORAL. Desestimiento t&aacute;cito, planteado por la accionada. Provincia de Mendoza. Art. 108, quinto p&aacute;rrafo, del C&oacute;digo Procesal Laboral. Constitucionalidad de la norma. EL &ldquo;DESESTIMIENTO&rdquo; DEBE SER EXPRESO, de acuerdo al Art. 277 de la LCT. Principio de &ldquo;irrenunciabilidad&rdquo; y principio &ldquo;protectorio del trabajador&rdquo;. Art. 14 bis de la CN y reglas espec&iacute;ficas de la materia. Recurso extraordinario provincial. Admisi&oacute;n. Incidente de prescripci&oacute;n por desistimiento t&aacute;cito. Rechazo. </p>
				<p>&ldquo;Conforme a lo expuesto, el art. 108 quinto p&aacute;rrafo del C&oacute;digo Procesal Laboral, lejos de ser violatorio de los principios constitucionales, fue incorporado por ley 7678 a fin de tornar operativas las garant&iacute;as all&iacute; reconocidas (art. 14 bis Constituci&oacute;n Nacional) en consecuencia, la constitucionalidad de la norma se impone.&rdquo; </p>
				<p>&ldquo;A este punto cabe diferenciar ambos conceptos, por un lado la prescripci&oacute;n liberatoria es un modo de extinci&oacute;n de las obligaciones que se encuentra prevista por el derecho de fondo (arts. 2532 y conc. CCyCN), mientras que la caducidad de instancia es un instituto establecido por los c&oacute;digos de rito que permite, en determinados supuestos, poner fin al proceso ante la inactividad de las partes.&rdquo; </p>
				<p>&ldquo;Sin perjuicio de tal diferencia conceptual, ambos institutos se encuentran claramente entrelazados -tal como surge del art. 2547 del C&oacute;digo Civil y Comercial de la Naci&oacute;n- ya que, en definitiva, la caducidad de instancia permite hacer efectiva la prescripci&oacute;n de la acci&oacute;n. (&hellip;) No obstante ello, la norma se&ntilde;alada del C&oacute;digo Civil y Comercial de la Naci&oacute;n no resulta de aplicaci&oacute;n al presente caso, teniendo en cuenta que en el derecho procesal laboral no existe el desistimiento t&aacute;cito (debiendo ser expreso, art. 277 Ley de contrato de trabajo), ni tampoco caducidad de instancia. En consecuencia, el derecho de fondo no modifica en este caso, la norma establecida por el C&oacute;digo Procesal Laboral (art. 108 C&oacute;digo Procesal Laboral).&rdquo; </p>
		  </div>
	  </div><!--eldial-->
	  
<!--IJ / LEJISTER	-->  	
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><span class="rojo">Lejister.com  </span></a> - <span class="cita rojo">Cita: 	IJ-DXLIII-858 </span></p>
			<p><label>Voces: </label>
Comisiones M&eacute;dicas - Despido con Justa Causa</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<ol>
				  <li>Corresponde declarar justificado el despido directo de la trabajadora provocado ante la divergencia de diagn&oacute;sticos entre el m&eacute;dico tratante de la misma y el de la empresa, en tanto esta &uacute;ltima convoc&oacute; a una junta m&eacute;dica ante la Subsecretar&iacute;a de Trabajo y Seguridad Social, quien determin&oacute; que la actora estaba en condiciones de reintegrarse al trabajo a sus tareas habituales, y sin embargo no lo hizo, por lo que el despido dispuesto no resulta sino la aplicaci&oacute;n de la sanci&oacute;n m&aacute;s grave de la que puede disponer el empleador frente a los incumplimientos en que incurren sus trabajadores..</li>
			  </ol>
                <p>&nbsp;</p>			
		  </div>
	  </div><!-- IJ -->				
	  
	  
<!-- MICROJURIS-->	  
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
	  </div>	<!--microjuris-->

<!--RUBINZAL-->
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 5057/18</span></p>	
			<div class="sumarios">
				<h4>Alimentos</h4>
				<p>Resulta   ser un elemento dirimente a los fines de dilucidar si el rubro   vi&aacute;ticos/vianda debe ser o no incluido en la base de c&aacute;lculo para   establecer la cuota alimentaria, analizar si el pago de dicho &iacute;tem en   rigor resulta un recurso para "disfrazar" el salario, esto es, si las   sumas pagadas resultan acordes o no para cubrir los gastos a los que   est&aacute;n destinadas (alojamiento, comidas, etc.), dependiendo ello de las   especiales circunstancias de cada caso particular, debiendo tambi&eacute;n   analizarse la implicancia que tiene adoptar una u otra soluci&oacute;n en el   monto final de la cuota. Y en autos, de los bonos y liquidaciones de   haberes acompa&ntilde;ados, surge que el demandado se desempe&ntilde;a como personal   administrativo -Jefe de Divisi&oacute;n Administrativa I, prestando servicios   en la Secretar&iacute;a T&eacute;cnica; que el importe por vi&aacute;ticos se encuentra   incorporado al salario como un adicional m&aacute;s, sin exigir rendici&oacute;n de   cuentas por los gastos efectivamente realizados. Por ende, no   corresponde excluirlo de la base de c&aacute;lculo, toda vez que el interesado   no ha invocado ni probado que para desarrollar su trabajo deba   trasladarse o hacerlo en horarios en los que sufrague gastos de comida   y/o habitaci&oacute;n de su bolsillo.</p>
			</div>				
		</div><!--rubinzal-->
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
	<p>PEGAR TEXTO DEL FALLO</p>
</div>
		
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
