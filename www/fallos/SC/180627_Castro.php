<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="erreius";
$edi="ij";
//$edi="laley";
//$edi="microjuris";
//$edi="rubinzal";
$Ip = getRealIpAddr();
//$Ip=1;
switch($edi){
	case "actualidad": $web="http://www.actualidadjuridica.com.ar"; break;
	case "eldial": $web="https://www.eldial.com"; break;
	case "erreius": $web="https://www.erreius.com/"; break;
	case "ij": $web="https://ar.ijeditores.com/"; break;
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
<title>Castro</title>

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

</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">CASTRO, PABLO A. C/ OLGUIN, FERNANDO A. Y OTROS S/ DA&Ntilde;OS Y PERJUICIOS</div>
	<div class="fecha">27/06/2018</div>
	<div class="tribunal">Suprema Corte de Justicia - Sala PRIMERA - Mendoza </div>
		
	<div id="ediOrigen">
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><span class="rojo">IJ Editores</span></a> - <span class="cita rojo">Cita: IJ-DXXXIX-37</span></p>
			<p><label>Voces: </label>
Responsabilidad M&eacute;dica - Diagn&oacute;sticos M&eacute;dicos - Hospital</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<ol><li> Corresponde rechazar el recurso interpuesto por el actor, en el marco de una demanda de mala praxis contra un doctor y un hospital a ra&iacute;z de una consulta m&eacute;dica en la guardia de dicho recinto, en tanto el recurrente no acat&oacute; la prescripci&oacute;n del m&eacute;dico de consultar en el servicio de neurolog&iacute;a por consultorio externo, cuesti&oacute;n que realiz&oacute; 20 d&iacute;as despu&eacute;s, m&aacute;xime cuando el actor no ha acreditado uno de los presupuestos esenciales para hacer funcionar el deber de responder, pues a&uacute;n considerando que de parte del galeno hubo error en su diagn&oacute;stico, ello igualmente no era suficiente para responsabilizarlo pues no se acredit&oacute; la relaci&oacute;n de causalidad adecuada entre su actuaci&oacute;n y los da&ntilde;os reclamados.</li>
 <li> La intervenci&oacute;n del m&eacute;dico de guardia, generalmente, es aislada dentro del marco de evoluci&oacute;n de la patolog&iacute;a del paciente, y por lo mismo lo coloca en situaci&oacute;n de tener un mayor margen para efectuar diagn&oacute;sticos presuntivos o provisorios con la consecuente adopci&oacute;n o prescripci&oacute;n de tratamientos que deber&aacute;n ser corroborados o corregidos en un momento posterior, pasada la urgencia.</li>
 <li> En materia de mala praxis m&eacute;dica, la actuaci&oacute;n del m&eacute;dico de guardia debe analizarse teniendo presente que su intervenci&oacute;n generalmente es aislada dentro del marco de evoluci&oacute;n de la patolog&iacute;a del paciente, y por lo mismo lo coloca en situaci&oacute;n de tener un mayor margen para efectuar diagn&oacute;sticos presuntivos o provisorios con la consecuente adopci&oacute;n o prescripci&oacute;n de tratamientos que deber&aacute;n ser corroborados o corregidos en un momento posterior, pasada la urgencia.</li>
 <li> El &eacute;xito del acto m&eacute;dico, depender&aacute; en definitiva de cuestiones que escapan al control del profesional de la medicina: la biolog&iacute;a humana, la receptividad del paciente (con reacciones a veces incontrolables e imprevisibles), los efectos de los medicamentos, etc&eacute;tera.<br>&nbsp;<br></li>
</ol>
			
		  </div>
		</div>
		
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

<div id="texto" class="datos">
	<p style="text-align:center;">&nbsp;<br><b><u>Suprema Corte de Justicia de Mendoza - Sala I</u></b></p>
<p style="text-align:right;"> Mendoza, 27 de Junio de 2018.-&nbsp;</p>
<br>
<p>En Mendoza, a veintisiete d&iacute;as del mes de junio del a&ntilde;o dos mil dieciocho, reunida la Sala Primera de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa n&deg; 13-00629639-9/201, caratulada: &ldquo;CASTRO, PABLO ALEJANDRO EN J&deg; 85.863/2013-00629639-9/201 (010301-52100) CASTRO PABLO ALEJANDRO c/HOSPITAL CENTRAL DE MENDOZA P/ D. Y P. S/INC.&rdquo; Conforme lo decretado a fs. 102 se deja constancia del orden de estudio efectuado en la causa para el tratamiento de las cuestiones por el Tribunal: primero: DR. ALEJANDRO P&Eacute;REZ HUALDE;segundo: DR. JULIO R. G&Oacute;MEZ; tercero: DR. PEDRO J. LLORENTE.</p>
<p>ANTECEDENTES:</p>
<p>A fs. 22/31 el actor por intermedio de apoderado promueve recurso extraordinario de Inconstitucionalidad y en subsidio de Casaci&oacute;n (hoy bajo la denominaci&oacute;n de Recurso Extraordinario Federal desde la entrada en vigencia de C&oacute;digo Procesal Civil, Comercial y Tributario de Mendoza -Ley N&ordm; 9001-), contra la resoluci&oacute;n dictada por la Primera C&aacute;mara Civil de Apelaciones de la Primera Circunscripci&oacute;n Judicial a fs. 544/19549 de los autos n&deg; 85.863/2013-00629639-9/201 (010301-52100), &ldquo;CASTRO PABLO ALEJANDRO c/HOSPITAL CENTRAL DE MENDOZA P/ D. Y P.&rdquo; A fs. 37/38 se admite formalmente el recurso de Inconstitucionalidad y se rechaza el de Casaci&oacute;n.</p>
<p>Corrido traslado a la contraria, a fs. 61/1966 contesta la citada en garant&iacute;a, a fs. 80/1984 Fiscal&iacute;a de Estado y a fs. 92 el Hospital Central adhiere a la contestaci&oacute;n de Fiscal&iacute;a.</p>
<p>A fs. 95/1996 obra dictamen de Procuraci&oacute;n General mediante el cual aconseja el rechazo del recurso articulado.</p>
<p>A fs. 101 se llama al acuerdo para sentencia y a fs. 102 se deja constancia del orden de estudio en la causa por parte de los se&ntilde;ores Ministros del Tribunal.</p>
<p>De conformidad con lo establecido en el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
<p>PRIMERA CUESTI&Oacute;N: &iquest;Es procedente el Recurso Extraordinario Provincial interpuesto?</p>
<p>SEGUNDA CUESTI&Oacute;N: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>TERCERA CUESTI&Oacute;N: Costas.</p>
<p>A LA PRIMERA CUESTI&Oacute;N EL DR. ALEJANDRO P&Eacute;REZ HUALDE, DIJO:</p>
<p>I. PLATAFORMA F&Aacute;CTICA.</p>
<p>Las actuaciones procesales relevantes para la resoluci&oacute;n de este recurso son las siguientes:</p>
<p>1. El Sr. Pablo Alejandro Castro interpuso demanda de da&ntilde;os y perjuicios contra el Dr. Fernando A. Olgu&iacute;n y contra Hospital Central, por la suma de pesos ciento ochenta y cinco mil seiscientos ($ 185.600) discriminados en: a) incapacidad sobreviniente: ($ 140.000); b) gastos m&eacute;dicos futuros: ($ 15.600); c) da&ntilde;o moral: ($ 30.000).</p>
<p>Expuso que el d&iacute;a 27 de enero de 2009 sufri&oacute; una crisis epil&eacute;ptica (convulsi&oacute;n) que le provoc&oacute; una ca&iacute;da y trauma dorso lumbar severo, presentando desde ese momento debilidad en ambas piernas y alteraciones sensitivas en la regi&oacute;n perianal y genital con afectaci&oacute;n parcial esfintereanas y con disfunci&oacute;n sexual.</p>
<p>Agreg&oacute; que el d&iacute;a 5 de febrero de 2009 acudi&oacute; de urgencia al Servicio de Guardia del Hospital Central, donde lo atendi&oacute; el Dr. Fernando A. Olgu&iacute;n, m&eacute;dico neurocirujano, quien lo deriv&oacute; a consulta psiqui&aacute;trica catalogando el cuadro como de origen psic&oacute;geno, sin ordenar ning&uacute;n estudio complementario. El 19 de febrero de 2009 el m&eacute;dico psiquiatra lo deriv&oacute; a fisioterapia. El 26 de febrero del mismo a&ntilde;o y para mejorar su situaci&oacute;n de salud, realiz&oacute; una consulta con el m&eacute;dico neurocirujano Dr. Daniel R. Zuin, quien de inmediato orden&oacute; su internaci&oacute;n en el Hospital Lagomaggiore, donde le efectuaron estudios que determinaron una patolog&iacute;a discal por la que debi&oacute; ser sometido a intervenci&oacute;n quir&uacute;rgica que se efectu&oacute; el 4 de marzo de 2.009, recibiendo el alta del 17 de marzo del 2009.</p>
<p>La afecci&oacute;n que motiv&oacute; su operaci&oacute;n era el s&iacute;ndrome conocido como &ldquo;cola de caballo&rdquo; (CES), el cual requiere de cirug&iacute;a inmediata para aliviar la presi&oacute;n sobre los nervios a efectos de evitar la p&eacute;rdida de la funci&oacute;n por debajo de la cintura, raz&oacute;n por la cual este tipo de patolog&iacute;a est&aacute; en clara relaci&oacute;n con el diagn&oacute;stico y tratamiento precoz.</p>
<p>Como consecuencia de lo relatado, en la actualidad presentaba severa dificultad &ldquo;dista motor&rdquo; que le imped&iacute;a deambular, disfunci&oacute;n esfintereana y alteraciones en la faz sexual, alcanzando una incapacidad mayor al 70%.</p>
<p>2- El Hospital Central contest&oacute; negando responsabilidad. Adujo que el paciente ingres&oacute; por guardia el 5 de febrero de 2009 refiriendo como motivo de consulta adormecimiento y disminuci&oacute;n de la fuerza de los miembros inferiores, siendo atendido por la m&eacute;dico cl&iacute;nica de la guardia, quien hizo interconsulta con el demandado (neurocirujano), quien luego de examinarlo neurol&oacute;gicamente no observ&oacute; ning&uacute;n d&eacute;ficit motor ni sensitivo desde el punto de vista neurol&oacute;gico, motivo por el cual lo deriv&oacute; a consulta por consultorio externo a psiquiatr&iacute;a y a neurolog&iacute;a, pues no evidenciaba s&iacute;ntomas de urgencia, desatendiendo el paciente la derivaci&oacute;n al servicio de neurolog&iacute;a. El d&iacute;a 28 de febrero ingres&oacute; nuevamente a la guardia derivado del Hospital Lagomaggiore con una hernia discal extra&iacute;da y L4-L5 y con un diagn&oacute;stico de s&iacute;ndrome de cola de caballo de m&aacute;s de 72 horas de evoluci&oacute;n, motivo por el cual qued&oacute; internado y fue operado en cirug&iacute;a programada en el Servicio de Neurocirug&iacute;a el 4 de marzo de 2009; luego evolucion&oacute; favorablemente y comenz&oacute; su rehabilitaci&oacute;n.</p>
<p>Aclar&oacute; que pese a la derivaci&oacute;n, el actor nunca concurri&oacute; al Servicio de Neurolog&iacute;a, abandonando su tratamiento, por lo que el da&ntilde;o invocado obedec&iacute;a a su responsabilidad.</p>
<p>La aseguradora citada en garant&iacute;a por el m&eacute;dico demandado efectu&oacute; negativa general y particular, y aleg&oacute; que el actor no hab&iacute;a hecho ninguna referencia a sus antecedentes personales patol&oacute;gicos ni a la medicaci&oacute;n que recib&iacute;a en consecuencia. Relat&oacute; que en su demanda el actor manifest&oacute; que el 27/2001/2009 sufri&oacute; una crisis epil&eacute;ptica que le provoc&oacute; una ca&iacute;da y trauma severo dorsolumbar, sin hacer referencia a sus antecedenes personales patol&oacute;gicos, entre ellos su enfermedad de base; y consult&oacute; al Servicio de Guardia del hospital demandado 10 d&iacute;as despu&eacute;s de la ca&iacute;da. Que al solicit&aacute;rsele interconsulta y no advertir lesiones neurol&oacute;gicas definidas, el Dr. Olgu&iacute;n lo deriv&oacute; a consultorio de psiquiatr&iacute;a y de neurolog&iacute;a, no correspondiendo interpretarse que consider&oacute; al cuadro como de origen psic&oacute;geno como sugiri&oacute; el actor; sino que la derivaci&oacute;n obedeci&oacute; a la cantidad de medicamentos que ya ten&iacute;a prescriptos. A&ntilde;adi&oacute; que sendas derivaciones constaban en el libro de guardia en un asterisco apartado.</p>
<p>Sostuvo que no exist&iacute;a relaci&oacute;n de causalidad inmediata ni mediata entre la atenci&oacute;n del Dr. Olgu&iacute;n y las dolencias del actor, que eran preexistentes, y que si se agravaron por la demora en el diagn&oacute;stico fue por la &uacute;nica y exclusiva culpa del actor, siendo en todo caso una consecuencia casual.</p>
<p>En subsidio sostuvo que su responsabilidad en todo caso ser&iacute;a por p&eacute;rdida de chance de sobrevida o curaci&oacute;n, ya que el actor presentaba una dolencia preexistente a la atenci&oacute;n m&eacute;dica prestada por el Dr. Olgu&iacute;n, y no hab&iacute;a invocado en qu&eacute; medida pudo haberlo afectado la demora en el diagn&oacute;stico y en la operaci&oacute;n, sobre todo porque no sigui&oacute; la instrucci&oacute;n del galeno de acudir a consultar al servicio de neurolog&iacute;a. En definitiva, sostuvo que la hernia discal no fue provocada por la atenci&oacute;n del Dr. Olgu&iacute;n y no deb&iacute;a responsabiliz&aacute;rselo por las secuelas que pudiese padecer por la misma.</p>
<p>El m&eacute;dico adhiri&oacute; a la contestaci&oacute;n de su aseguradora y Fiscal&iacute;a de Estado adhiri&oacute; a la contestaci&oacute;n efectuada por el nosocomio, como tambi&eacute;n a la prueba por &eacute;l ofrecida en forma independiente y aut&oacute;noma.</p>
<p>3- Las pruebas relevantes rendidas para la dilucidaci&oacute;n de los presentes fueron:</p>
<p>-Absoluci&oacute;n de posiciones del Dr. Olgu&iacute;n. Coincidente con los t&eacute;rminos de la contestaci&oacute;n de demanda.</p>
<p>-Pericia m&eacute;dica neurol&oacute;gica a cargo del Dr. Figueroa con respuesta a las observaciones y aclaraciones en audiencia (fs. 232/233; aclaraciones de fs. 246 y audiencia de fs. 311). Inform&oacute; que en el libro de guardia se asent&oacute; como diagn&oacute;stico &ldquo;hipoestesia de miembros inferiores&rdquo;. En cuanto a al derivaci&oacute;n a psiquiatr&iacute;a, inform&oacute; que se consign&oacute; como antecedente: epilepsia y paraparesia conversiva, patolog&iacute;a esta &uacute;ltima de origen psic&oacute;geno. En su opini&oacute;n y experiencia esa alternativa diagn&oacute;stica de causa psicol&oacute;gica deb&iacute;a concretarse concomitantemente o a posteriori de descartar patolog&iacute;as org&aacute;nicas ciertas. Relat&oacute; que en su examen el actor le refiri&oacute; que tuvo un ataque epil&eacute;ptico que le provoc&oacute; ca&iacute;da cuando se encontraba en el ba&ntilde;o. Que ello provoc&oacute; consultas al Hospital Paroissien y consultas repetidas a distintos galenos que lo asistieron en su domicilio en forma particular y al no encontrar soluci&oacute;n, acudi&oacute; a la guardia del Hospital Central. Se le orden&oacute; radiograf&iacute;a de columna lumbar, dado que ven&iacute;a con &ldquo;hipoestesia de miembros inferiores y paraparesia&rdquo;. Que la derivaci&oacute;n a psiquiatr&iacute;a con diagn&oacute;stico presuntivo de paraparesia conversiva significa que interpret&oacute; el d&eacute;ficit sensitivo motor de MMII como cuadro de conversi&oacute;n inconciente por problema psic&oacute;geno profundo. Que a su criterio el proceder del Dr. Olgu&iacute;n fue err&oacute;neo en su apreciaci&oacute;n y conducta. Aclar&oacute; que no encontr&oacute; ning&uacute;n dato asentado por escrito referido a la consulta neurol&oacute;gica, salvo lo afirmado por el propio demandado al absolver posiciones; aunque s&iacute; consta la derivaci&oacute;n de atenci&oacute;n psiqui&aacute;trica conforme prescripci&oacute;n obrante a fs. 6. En su criterio lo correcto era haberse asegurado la continuidad de la atenci&oacute;n por neurocirug&iacute;a ya sea en conslultorio externo al d&iacute;a siguiente o haber procedido a la internaci&oacute;n para su estudio y tratamiento en el servicio de neurocirug&iacute;a. Estableci&oacute; por el cuadro del actor una incapacidad parcial y permanente del 72%.</p>
<p>La citada en garant&iacute;a observ&oacute; la pericia por cuanto el perito no hab&iacute;a advertido ni evaluado debidamente las constancias de la HC, donde en la hoja del libro de guardia figuraba un asterisco donde se le&iacute;a claramente &ldquo;examen neurol&oacute;gico no d&eacute;ficit motriz, ni sensitivo objetivable, derivo para valoraci&oacute;n psiqiui&aacute;trica y control por consultorio de neurolog&iacute;a&rdquo;, con firma y sello aclaratorio del demandado. Tambi&eacute;n solicit&oacute; se citara al perito a audiencia para efectuar aclaraciones.</p>
<p>El perito aclar&oacute; que el cuadro deficitario sensitivo motor de los MMII se instal&oacute; el 27-01-09 por el traumatismo de columna y tuvo un curso evolutivo progresivo hasta la intervenci&oacute;n quir&uacute;rgica sin lapsos de desaparici&oacute;n signosintomatol&oacute;gica que justificar&iacute;a el no hallazgo de los mismos por el Dr. Olgu&iacute;n. Respecto de la anotaci&oacute;n efectuada del libro de guardia signada por el asterisco, aclara que la misma no fue consignada en la pericia por su ilegibilidad, descifrada gracias a las expresiones de la observante. A partir de la misma, concluye que s&oacute;lo le consta la derivaci&oacute;n a psiquiatr&iacute;a de pu&ntilde;o y letra del Dr. Olgu&iacute;n seg&uacute;n constancia de fs. 6, pues en ninguna otra parte del expediente figura un pedido similar de interconsulta neurol&oacute;gica. Que llama su atenci&oacute;n que toda la evoluci&oacute;n cl&iacute;nica del actor estuvo signada por la paraparesia y compromiso sensitivo. Que los dos datos consignados en el libro de guardia de diagn&oacute;stico: &ldquo;hipoestesia en MMII y paraparesia&rdquo; y el pedido de fs. 6 del propio Dr. Olgu&iacute;n que dice &ldquo;solicito turno para psiquiatr&iacute;a. Ant: epilepsia; paraparesia conversiva&hellip;&rdquo; se contraponen con la salvedad del asterisco.</p>
<p>En audiencia aclar&oacute; que el motivo de consulta de acuerdo al libro de guardia no fue traumatismo sino hipoestesia de miembros inferiores, con la salvedad marcada con un asterisco. Que dicho asterisco no fue encontrado por &eacute;l al momento de elaborar la pericial. Que de las constancias de la HC de fecha 01/2003/2009 el actor no refiri&oacute; antecedentes traumatol&oacute;gicos. Que el Dr. Zuin, neurocirujano que lo atendi&oacute; despu&eacute;s, evalu&oacute; otros diagn&oacute;sticos etiol&oacute;gicos adem&aacute;s del s&iacute;ndrome de cola de caballo, como puede ser compresi&oacute;n por hematoma o quiste o tumor sangrante. Que la RMN fue solicitada por sospecha de otras etiolog&iacute;as aparentemente. La paraparesia conversiva no puede tener correlaci&oacute;n anat&oacute;mica por ser de origen ps&iacute;quico. El actor no le refiri&oacute; detalles sobre sus consultas en el H. Paroissien. No tiene datos de haber concurrido a la consulta con neur&oacute;logo que le solicitara el Dr. Olgu&iacute;n; aparentemente esper&oacute; a ser visto por su m&eacute;dico de cabecera el Dr. Zuin. Preguntado sobre si la extrusi&oacute;n discal sufrida por el actor puede ser producto de la atenci&oacute;n del Dr. Olgu&iacute;n, tomando en cuenta que la constancia de la HC (fs. 99) del 01-03-09 consigna: &ldquo;MC: hipoestesia y p&eacute;rdida de fuerza en miembros inferiores&rdquo;, y tiene asentado como relato del paciente que refiri&oacute; comenzar a partir de los &uacute;ltimos diez d&iacute;as con parestesias e hipoestesia en miembros inferirores con p&eacute;rdida de la fuerza distal, disfunci&oacute;n er&eacute;ctil sin alteraciones miccionales; el perito contest&oacute; que no pod&iacute;a determinarse con exactitud, pero era de suponer que la misma haya sido el factor causal de la cl&iacute;nica con una vigencia desde el 17/2002/2009. -fotocopias de la historia cl&iacute;nica del actor agregadas al principal.</p>
<p>4. El juez consider&oacute; acreditados los presupuestos de la responsabilidad y conden&oacute; a los demandados a la suma total de $ 185.600 a la fecha del evento da&ntilde;oso con m&aacute;s intereses. La resoluci&oacute;n fue apelada por el hospital demandado y la citada en garant&iacute;a.</p>
<p>5. La C&aacute;mara hizo lugar al recurso de apelaci&oacute;n y revoc&oacute; la decisi&oacute;n con los siguientes argumentos:</p>
<p>a) Desde el punto de vista te&oacute;rico, lo atinente al pretendido error de diagn&oacute;stico puede ser encarado con sujeci&oacute;n al criterio que suscribi&oacute; este Cuerpo en un fallo en el que tiempo atr&aacute;s se sent&oacute; como punto de partida que ese tipo de conflictos se desenvuelve en el orden de las &ldquo;chances&rdquo;, a la luz de la jurisprudencia de la SCJM (in re &ldquo;Marchena&rdquo; (LS 323-196).</p>
<p>b) El accionante debe en casos de este tipo probar el da&ntilde;o, pero tambi&eacute;n debe aportar elementos que permitan comprobar en lo concreto que la labor del o los m&eacute;dicos intervinientes merece un reproche a t&iacute;tulo subjetivo, con ajuste a lo que disponen las reglas generales (art. 512 C. Civ.), siendo el patr&oacute;n comparativo el comportamiento de un &ldquo;buen m&eacute;dico&rdquo;.</p>
<p>c) Probada la culpa, se hace patente la necesidad de determinar si esa conducta reprochable tuvo o no incidencia en la producci&oacute;n del da&ntilde;o cuya reparaci&oacute;n se reclama y, en su caso, en qu&eacute; medida la tuvo.El error de diagn&oacute;stico no trae aparejado por s&iacute; solo la responsabilidad del m&eacute;dico. Cuando se trata de una p&eacute;rdida de chance de curaci&oacute;n o supervivencia, es menester analizar cada una de las condiciones intervinientes en el desarrollo del curso causal, para definir cu&aacute;l de ellas reviste la aptitud suficiente para ser identificada como la causa del perjuicio sufrido.</p>
<p>d) En l&iacute;nea con lo relativo a la relaci&oacute;n de causalidad, la Suprema Corte de Justicia de la Provincia ha reconocido que la conducta omisiva del actor, que voluntariamente abandona un tratamiento, tiene idoneidad para producir la fractura del nexo causal entre la atenci&oacute;n m&eacute;dica y el da&ntilde;o acaecido.</p>
<p>e) En la especie, concretamente el pretensor imput&oacute; al Dr. Olgu&iacute;n haberlo derivado a consulta psiqui&aacute;trica, sin efectuarle los estudios adecuados a pesar de los s&iacute;ntomas y signos que presentaba y sin concretar un diagn&oacute;stico precoz, que hubiera evitado la severa dificultad motora, disfunci&oacute;n esfintereana y alteraciones en la faz sexual que padece en la actualidad.</p>
<p>f) En funci&oacute;n de la prueba colectada, no es posible aseverar que al paciente no se le efectu&oacute; en este caso un diagn&oacute;stico adecuado, no se le efectu&oacute; las indicaciones que su dolencia impon&iacute;a ni se le dispens&oacute; por parte del Dr. Olgu&iacute;n- o de los restantes m&eacute;dicos del Hospital Central- los cuidados de rigor, conforme las circunstancias f&aacute;cticas que se presentaban y el estado de la ciencia. A mi juicio, por el contrario, el m&eacute;dico de guardia adopt&oacute; todas las previsiones que aconseja la ciencia para la elaboraci&oacute;n del diagn&oacute;stico, conforme los hechos que se le presentaron en el momento de realizar dicha determinaci&oacute;n y el propio relato del paciente.</p>
<p>g) La derivaci&oacute;n para la atenci&oacute;n psiqui&aacute;trica tampoco puede merecer reproche. En todo caso revela un cuidadoso celo del Dr. Olgu&iacute;n frente a lo inespec&iacute;ficos que eran los s&iacute;ntomas que al examen neurol&oacute;gico arrojaron la inexistencia de d&eacute;ficit motriz o sensitivo objetivable. Menos a&uacute;n si se aprecia que la derivaci&oacute;n fue acompa&ntilde;ada por la indicaci&oacute;n de consulta neurol&oacute;gica, lo que revela que el demandado baraj&oacute; otro carril de sospecha diagn&oacute;stica paralelo al siqui&aacute;trico y tom&oacute; las medidas para abordarlo.</p>
<p>h) Est&aacute; probado que el m&eacute;dico indic&oacute; no s&oacute;lo la atenci&oacute;n psiqui&aacute;trica sino que tambi&eacute;n, ante la inexistencia de se&ntilde;ales de gravedad o mayor urgencia, orden&oacute; la derivaci&oacute;n del Sr. Castro para que el mismo fuera atendido, ambulatoriamente, por un neur&oacute;logo. Tambi&eacute;n que esa atenci&oacute;n no se concret&oacute; por omisi&oacute;n del paciente, que reci&eacute;n requiri&oacute; nueva asistencia m&eacute;dica en la fecha en que concurri&oacute; al Dr. Zuin. A tal punto que la derivaci&oacute;n al neur&oacute;logo no fue mencionada en la demanda.</p>
<p>i) Debe destacarse que no existe ninguna deficiencia en la instrumental que obre en contra del facultativo demandado o del nosocomio para el cual &eacute;l se desempe&ntilde;aba, tal como expuso el juez que previno. Por otra parte, &eacute;ste hizo una simplificada interpretaci&oacute;n de la pericial del m&eacute;dico neur&oacute;logo en poco m&aacute;s de un p&aacute;rrafo, sin contemplar concienzudamente las s&oacute;lidas impugnaciones que a la misma se hicieron, o lo que en sinton&iacute;a con esas objeciones resulta de la instrumental colectada, a lo que se agrega que la prueba pericial tampoco debe respetarse a rajatablas.</p>
<p>j) El an&aacute;lisis de los hechos y de la prueba a la luz de la regla que sienta el art. 207 del CPC no me permite vincular causalmente el da&ntilde;o con la atenci&oacute;n recibida por el actor en el Hospital Central. Seg&uacute;n criterio y experiencia del perito, lo aconsejable era haber procedido a la internaci&oacute;n o bien asegurarse la continuidad de la atenci&oacute;n por neurocirug&iacute;a &ldquo;&hellip; en consultorio externo al d&iacute;a siguiente&rdquo; (fs. 233 vta.), que fue lo que efectivamente hizo el demandado. El perito tambi&eacute;n manifest&oacute; que no le era posible &ldquo;predecir&rdquo; con exactitud el momento en que se produjo la salida del n&uacute;cleo pulposo al canal raqu&iacute;deo que motiv&oacute; la cirug&iacute;a; a&uacute;n as&iacute; ensay&oacute; que era de suponer que ese fue &ldquo;el factor causal de la cl&iacute;nica expuesto por el actor referida en la historia cl&iacute;nica a partir de los &uacute;ltimos diez d&iacute;as&rdquo;, es decir despu&eacute;s de la atenci&oacute;n proporcionada por el demandado.</p>
<p>k) En conclusi&oacute;n, el accionante no prob&oacute; que el da&ntilde;o reclamado haya sido causado por el obrar culposo del m&eacute;dico demandado. En &uacute;ltimo caso, si otra fuera la mirada con respecto de la conducta del galeno, bastar&iacute;a para liberarlo de responsabilidad con considerar que se produjo la fractura del nexo causal en cuanto, derivado el paciente para ser asistido por un neur&oacute;logo, &eacute;ste no acat&oacute; la indicaci&oacute;n y s&oacute;lo largos d&iacute;as despu&eacute;s de la primera consulta, cuando aparentemente se habr&iacute;an incrementado los s&iacute;ntomas, concurri&oacute; para recibir atenci&oacute;n por parte del Dr. Zuin. La conducta omisiva del actor y la probabilidad cierta de que en ese inter&iacute;n se haya producido la extrusi&oacute;n en el canal raqu&iacute;deo de la hernia de disco L4- L5 -secuelar al traumatismo previo- excluyen para m&iacute; toda posibilidad de imputar las consecuencias da&ntilde;osas al obrar del Dr. Olgu&iacute;n y, por ende, de hacer responsable por su accionar al nosocomio demandado.</p>
<p>7- Contra este pronunciamiento la parte actora interpone recurso extraordinario de Inconstitucionalidad.</p>
<p>II. LOS AGRAVIOS Y SU CONTESTACI&Oacute;N.</p>
<p>a) El recurso:</p>
<p>Funda su embate en la arbitrariedad de la sentencia recurrida, al valorar inadecuadamente las pruebas, arribando a una soluci&oacute;n absurda de la causa.</p>
<p>La l&oacute;gica indica que si se realiza un asterisco en un texto es que se inserta luego del texto ya escrito. En el caso adem&aacute;s no se realiz&oacute; a continuaci&oacute;n sino en un costado de la hoja que no se advierte, como destac&oacute; el auxiliar que debi&oacute; descoser el expediente para ello. De ello se concluye que la derivaci&oacute;n no existi&oacute; al momento original sino que fue agregada despu&eacute;s.</p>
<p>El actor no relat&oacute; la derivaci&oacute;n al neur&oacute;logo en su relato de los hechos simplemente porque no la hubo. La leyenda no exist&iacute;a en su texto original dejando a esa parte en orfrandad de probar el agregado de la HC, la cual tampoco se acompa&ntilde;&oacute; en original.</p>
<p>No hay inconsistencia en la conclusi&oacute;n del Dr. Figueroa, ya que a&uacute;n despu&eacute;s de analizar lo consignado en el asterisco, determina las incosistencias con otros elementos de prueba y adem&aacute;s tampoco puede determinar por no ser de su ciencia en qu&eacute; momento fue consignado por el Dr. Olgu&iacute;n.</p>
<p>El d&eacute;ficit sensitivo y motor existi&oacute; desde la ca&iacute;da y al momento de la consulta con el Sr. Olgu&iacute;n, y as&iacute; lo consider&oacute; el perito.</p>
<p>b) La contestaci&oacute;n:</p>
<p>El recurrente efect&uacute;a una parcializada, tendeciosa e incorrecta versi&oacute;n de los hechos, antecedentes y prueba obrante en autos. Afirma que no se acredit&oacute; que el asterisco fuera escrito por el Dr. Olgu&iacute;n al momento de atender al Sr. Castro, lo que plantea la duda sobre el mismo, introduciendo un nuevo argumento inviable en esta etapa del proceso, falaz y y extempor&aacute;neo, pues al abrir la causa a prueba debi&oacute; impugnar las constancias de la HC, no pudiendo ser impugnada v&aacute;lidamente a esta altura del proceso. A ello se agrega que el Juez de primera instancia indic&oacute; que sus constancias no presentaban deficiencias en sus contenidos ni en los tratamientos realizados, encontr&aacute;ndose firme su valoraci&oacute;n.</p>
<p>El hecho de que debiera ser hecha en asterisco en el margen superior se debe al formato de los libros de guardia, en los que s&oacute;lo se cuenta con un rengl&oacute;n a fin de colocar los datos principales del paciente y su atenci&oacute;n. Ese rengl&oacute;n fue llenado por la Dra. Manzur, y luego de hacer la interconsulta con el Dr. Olgu&iacute;n, ya no ten&iacute;a espacio para escribir.</p>
<p>El actor al demandar no denunci&oacute; haber sido atendido en otro nosocomio antes de la consulta del Dr. Olgu&iacute;n, lo que hubiera permitido a su parte demostrar que otros profesionales tampoco advirtieron sintomatolog&iacute;a objetivable o de urgencia. Reci&eacute;n consult&oacute; diez d&iacute;as despu&eacute;s en el Hospital Central y sin denunciar ning&uacute;n traumatismo.</p>
<p>Los agravios no revisten la entidad suficiente para revocar el fallo ya que la v&iacute;a extraordinaria no sirve para reparar errores de apreciaci&oacute;n probatoria o de justicia por parte de las instancias ordinarias.</p>
<p>IV. EL CASO A RESOLVER:</p>
<p>En primer lugar cabe recordar que la responsabilidad de la demandada, como apunt&oacute; el tribunal de alzada, debe analizarse conforme las normas contenidas en la legislaci&oacute;n anterior a la entrada en vigor del C&oacute;d. Civ. y Comercial de la Naci&oacute;n, por ser la vigente al momento del hecho antijur&iacute;dico da&ntilde;oso. En este punto, se ha destacado que &ldquo;La mayor&iacute;a de la doctrina y de la jurisprudencia entiende que los hechos da&ntilde;osos acaecidos antes del 1 de agosto de 2015 se rigen por el C&oacute;d. Civ.. Esta regla rige los siguientes aspectos: (i) todos los presupuestos de la responsabilidad civil como relaci&oacute;n creditoria: la antijuridicidad; los factores de atribuci&oacute;n; la relaci&oacute;n causal y el da&ntilde;o; (ii) la legitimaci&oacute;n para reclamar; (iii) la p&eacute;rdida de chances como da&ntilde;o resarcible, a&uacute;n si se trata de da&ntilde;os causados en las relaciones de consumo&rdquo; (&ldquo;La aplicaci&oacute;n del C&oacute;d. Civ. y Comercial a las relaciones y situaciones jur&iacute;dicas existentes&rdquo; - Segunda Parte &ndash; A&iacute;da Kemelmajer de Carlucci &ndash; Ed. Rubinzal Culzoni &ndash; 1 edici&oacute;n &ndash; Santa Fe &ndash; 2016 &ndash; P&aacute;gina: 232), en tanto lo concerniente a la cuantificaci&oacute;n de los da&ntilde;os e intereses, resulta aplicable la nueva normativa desde su vigencia (Kemelmajer de Carlucci, A., &ldquo;La aplicaci&oacute;n del C&oacute;d. Civ. y Comercial a las relaciones y situaciones jur&iacute;dicas existentes&rdquo;, Rubinzal-Culzoni, Santa Fe, 2.015, p&aacute;g. 100 y 158); como han se&ntilde;alado los jueces de grado.</p>
<p>V- REGLAS LIMINARES QUE RIGEN EL RECURSO EXTRAORDINARIO PROVINCIAL.</p>
<p>Esta Sala tiene dicho que la arbitrariedad f&aacute;ctica es canalizable a trav&eacute;s del recurso de inconstitucionalidad (hoy recurso extraordinario provincial), pero interpreta restrictivamente las causales en raz&oacute;n de la excepcionalidad del remedio extraordinario y de lo dispuesto por el art. 145 del C.P.C. (actual art. 145 del C.P.C.C.T.M.) Lo contrario significar&iacute;a hacer de &eacute;sta una tercera instancia ordinaria contraviniendo todo el sistema constitucional recursivo. Por ese motivo, el rechazo del recurso por este tribunal no significa necesariamente que comparta la soluci&oacute;n del fallo, sino tan s&oacute;lo que est&aacute; impedido de conocerlo, por resultar irrevisable si no se acredita el vicio de manifiesta arbitrariedad. Por aplicaci&oacute;n de esta regla, el recurso no puede prosperar si la sentencia, no obstante alg&uacute;n argumento err&oacute;neo, se sostiene en otros razonables (L.A 90-472; L.A 120-363; L.S 240-215; L.S 276-86; L.S 276-96; L.S 271-239; L.S 270-277).</p>
<p>A tal efecto, es criterio invariable de este tribunal, que no resulta aplicable la doctrina de la arbitrariedad fundada en mera discrepancia de las partes con los criterios de selecci&oacute;n y valoraci&oacute;n de las pruebas que han utilizado los jueces de la causa. Valoraci&oacute;n arbitraria significa evaluar la prueba con ilogicidad, en contra de la experiencia o del sentido com&uacute;n. Arbitrariedad es absurdidad, contraria a la raz&oacute;n, desprovisto de elementos objetivos, y apoyado s&oacute;lo en la voluntad de los jueces (L.S. 476-158; 400-143).</p>
<p>VI. APLICACI&Oacute;N DE ESTAS REGLAS EN EL CASO CONCRETO.</p>
<p>Dentro de este marco legal, y bajo las premisas antes apuntadas, la cuesti&oacute;n a resolver en los presentes consiste en determinar si resulta arbitrario el razonamiento del tribunal de alzada por el cual arrib&oacute; a la conclusi&oacute;n de que la atenci&oacute;n brindada al actor por el galeno demandado en el Hospital no ha sido la causa adecuada de las secuelas que detalla en su demanda.</p>
<p>El quejoso tacha de arbitrario este pronunciamiento. Concentra espec&iacute;ficamente su queja en la valoraci&oacute;n que se ha hecho de las constancias de la historia cl&iacute;nica, afirmando que contiene agregados efectuados con posterioridad a la demanda, y de acuerdo a los cuales el m&eacute;dico lo habr&iacute;a derivado a control neurol&oacute;gico y habr&iacute;a consignado que no se advert&iacute;a d&eacute;ficit motor y sensible objetivables.</p>
<p>Es conocido el criterio que este Tribunal tiene respecto de la historia cl&iacute;nica, consider&aacute;ndola una prueba fundamental en los casos en que se reclama la responsabilidad de los profesionales de la medicina y/o de los centros asistenciales en que se desempe&ntilde;an; y que su valor probatorio en ese &aacute;mbito es esencial, al colocar a las partes mediante su incorporaci&oacute;n en la contienda judicial en igualdad de condiciones, lo que conlleva casi siempre la solicitud de requerimiento mediante medida precautoria, a efectos de evitar su falseamiento, alteraci&oacute;n o supresi&oacute;n (Expte.: 13-00591870-1 - &ldquo;TRIUNFO COOP. DE SEGUROS LTDA. Y OTS. EN J&deg; 115.578/1950138 RIVEROS MARINA ANALIA Y OT. AMBOS POR SI Y P.S.H.M.,PIZZOLATO, LEANDRO c/VENTURA, JORGE GABRIEL Y OTS. s/DA&Ntilde;OS Y PERJUICIOS P/ REC.EXT.DE INCONSTIT-CASACION&rdquo; Fecha: 27/2007/2015 &ndash; SENTENCIA. Tribunal: SUPREMA CORTE - SALA N&deg; 1.Magistrado/s: PEREZ HUALDE-NANCLARES-GOMEZ).</p>
<p>Como derivaci&oacute;n de este principio, tambi&eacute;n tiene dicho este Cuerpo que cualquier omisi&oacute;n, deficiencia, raspadura o alteraciones, como tambi&eacute;n las inconsistencias o contradicciones que pudiera tener la historia cl&iacute;nica deben constituir en principio una presunci&oacute;n en contra del demandado, por ser &eacute;ste quien est&aacute; en mejores condiciones de rendir dicha prueba (entre los m&aacute;s recientes, v.gr. Expte.: 13-02123536-3 - &ldquo;LOPEZ ALDO DANIEL Y OT. EN J&deg; 151974/1943755 LOPEZ ALDO DANIEL Y OTS. c/CLINICA PELLEGRINA S.R.L. Y OTS. P/ D.Y P. P/ REC. EXT. DE INCONSTIT.-CASACION&rdquo; Fecha: 03/2011/2015 &ndash; SENTENCIA, Tribunal: SUPREMA CORTE - SALA N&deg; 1; 13-00409171-4/201 - &ldquo;TRIUNFO COOPERATIVA DE SEGUROS LTDA. EN J&deg; 151187 / 13-00409171-4 (010305-51580) MOLINA, ROBERTO BERNARDO Y OTS. c/RETA HERRERA, LUIS Y OTS. s/DA&Ntilde;OS Y PERJUICIOS P/ RECURSO EXT. DE INCONSTITUCIONALIDAD&rdquo; Fecha: 16/2003/2017 &ndash; SENTENCIA. Tribunal: SUPREMA CORTE - SALA N&deg; 1).</p>
<p>En el sublite, sin embargo, no surge indubitado que lo se&ntilde;alado por el accionante constituya una alteraci&oacute;n de la historia cl&iacute;nica producida con la finalidad de exonerar a la parte demandada. Si bien puede llamar la atenci&oacute;n un asterisco y que puede considerarse que el mismo fue anotado con posterioridad al texto que ampl&iacute;a &ndash;como arguye el quejoso-, tambi&eacute;n es razonable considerar como lo hizo la C&aacute;mara, que su agregado fue coet&aacute;neo a la anotaci&oacute;n del texto principal y que obedeci&oacute; simplemente a la falta de espacio, motivando su inserci&oacute;n en el borde superior derecho de la hoja de guardia con la firma y sello del profesional. N&oacute;tese que el mismo fue consecuencia de la interconsulta que hizo con el Dr. Olgu&iacute;n la m&eacute;dico de guardia que examin&oacute; al paciente en primer lugar, de manera que aquel necesariamente debi&oacute; haber efectuado su anotaci&oacute;n diagn&oacute;stica con posterioridad a las anotaciones realizadas por aquella.</p>
<p>Por otra parte, y si bien el recurrente centra sus embates en la valoraci&oacute;n que asigna el tribunal de segunda instancia a esta constancia de la HC, entiendo que el fallo no sustenta &uacute;nicamente en ello su decisi&oacute;n; sin que para arribar a la conclusi&oacute;n de que no se acredit&oacute; en la causa la realci&oacute;n causal adecuada entre la atenci&oacute;n suministrada por el Dr. Olgu&iacute;n y las secuelas que present&oacute; luego de ser operado de hernia discal; hizo especial hincapi&eacute; en dos circunstancias esenciales que no han recibido adecuado embate en los presentes: a) el tiempo transcurrido desde el traumatismo hasta la consulta del d&iacute;a 05-02-09 como tambi&eacute;n el que va desde esa fecha hasta la de la cirug&iacute;a; b) la desatenci&oacute;n del paciente a la prescripci&oacute;n del m&eacute;dico.</p>
<p>En la especie, el actor atribuye culpa al Dr. Olgu&iacute;n por no haber adoptado todas las medidas que el caso requer&iacute;a arribando a un diagn&oacute;stico equivocado, pues de haber adoptado una terap&eacute;utica adecuada y precoz se habr&iacute;a evitado que la situaci&oacute;n concluyera con el cuadro de s&iacute;ndrome de cola de caballo por el cual padece las secuelas ya detalladas.</p>
<p>La C&aacute;mara, en cambio, considera que ello no puede atribu&iacute;rsele pues el m&eacute;dico obr&oacute; conforme su ciencia en el caso concreto.</p>
<p>Al respecto cabe destacar que si bien al demandar el actor expuso que acudi&oacute; de urgencia al Hospital Central, resulta indubitado que esa consulta la efectu&oacute; diez d&iacute;as despu&eacute;s de haber sufrido la ca&iacute;da.</p>
<p>No obstante, el actor en su demanda no s&oacute;lo omiti&oacute; cualquier explicaci&oacute;n sobre este aspecto, sino que adem&aacute;s y como se&ntilde;al&oacute; la parte demandada, tampoco denunci&oacute; que ya hab&iacute;a consultado con anterioridad en otro nosocomio y a otros especialistas, ni cu&aacute;l fue el diagn&oacute;stico que le proporcionaron.</p>
<p>En el marco de estas previas consideraciones, aprecio que el razonamiento de la C&aacute;mara al considerar que el Dr. Olgu&iacute;n no se encontr&oacute; con un cuadro con s&iacute;ntomas de alarma y por ello las medidas que adopt&oacute; en el caso fueron suficientes de acuerdo a la ciencia y al servicio prestado (de emergencias), no se muestra absurdo ni se contrapone con las constancias de la causa.</p>
<p>Ello surge manifiesto no s&oacute;lo del hecho de haber acudido el actor al nosocomio demandado luego de 10 d&iacute;as de su ca&iacute;da en la ducha, -circunstancia que por s&iacute; sola permite a su vez descartar que cualquier intervenci&oacute;n posterior haya sido al menos la &uacute;nica causa de las secuelas por las que reclama-; sino tambi&eacute;n de las consideraciones del perito, quien a la pregunta sobre la conducta aconsejable en el caso contest&oacute; que hubiese sido asegurarse la continuidad de la atenci&oacute;n por neurocirug&iacute;a &ldquo;&hellip; en consultorio externo al d&iacute;a siguiente&rdquo; o bien la internaci&oacute;n para la realizaci&oacute;n de estudios exhaustivos dentro del servicio de neurocirug&iacute;a.</p>
<p>A lo expuesto se agrega que al ser atendido en esa oportunidad el demandante no mencion&oacute; que los s&iacute;ntomas que refer&iacute;a eran consecuencia de un traumatismo padecido hac&iacute;a m&aacute;s de una semana, ya que el experto en la audiencia as&iacute; lo entendi&oacute; al no encontrarse consignado en el libro de guardia del Hospital Central.</p>
<p>Estas merituaci&oacute;n de los hechos y las pruebas fue efectuado por la C&aacute;mara, y se muestra razonable conforme las pruebas analizadas.</p>
<p>Por otro lado, tambi&eacute;n debe considerarse que en la segunda consulta que el Sr. Castro hizo en el nosocomio el d&iacute;a 28/2002, refiri&oacute; que hab&iacute;a sufrido un traumatismo y que las dolencias que padec&iacute;a hab&iacute;an comenzado a percibirlas desde hac&iacute;a diez d&iacute;as atr&aacute;s, esto es, tiempo despu&eacute;s de que hubiese sido atendido por el Dr. Olgu&iacute;n. Todos estos hechos no s&oacute;lo surgen de la HC sino que fueron corroborados por el perito Dr. Figueroa.</p>
<p>A estas alturas del an&aacute;lisis no resulta absurdo liberar de responsabilidad al neurocirujano demandado por las secuelas producidas por el cuadro denominado &ldquo;s&iacute;ndrome de cola de caballo&rdquo;; si &eacute;ste fue detectado 20 d&iacute;as despu&eacute;s de haberlo examinado y que el mismo presentaba 72 hs. de evoluci&oacute;n &ndash;seg&uacute;n lo asentado en la HC-; si cuando fue atendido por el Dr. Olgu&iacute;n el paciente no le proporcion&oacute; toda la informaci&oacute;n sobre su cuadro impidi&eacute;ndole efectuar una adecuada anamnesis; y que pese a la derivaci&oacute;n prescripta por el galeno consult&oacute; nuevamente a un neur&oacute;logo 20 d&iacute;as despu&eacute;s de esa atenci&oacute;n; sobre todo y teniendo en cuenta que inclusive el profesional (Dr. Zuin) que lo examin&oacute; en el momento m&aacute;s &aacute;lgido o manifiesto de la patolog&iacute;a tambi&eacute;n elabor&oacute; diagn&oacute;sticos alternativos.</p>
<p>Como apunta Campagnucci de Caso, &ldquo;para lograr apreciar la existencia de v&iacute;nculo causal es necesario realizar un juicio de probabilidad in abstracto del resultado acaecido, mediante un pron&oacute;stico objetivo&rdquo; (Campagnucci de Caso, Rub&eacute;n, &ldquo;Antijuricidad y relaci&oacute;n causal&rdquo;, Revista de Derecho de Da&ntilde;os, 2003-2, Rubinzal Culzoni Editores, Sta. Fe, p&aacute;g. 21/37). Lo expuesto se complementa con el criterio de esta Corte seg&uacute;n el cual &ldquo;La culpa m&eacute;dica debe apreciarse siempre en concreto. Para ello deber&aacute; preguntarse el juzgador qu&eacute; es lo que habr&iacute;a hecho un m&eacute;dico prudente colocado en iguales condiciones externas a las que encontr&oacute; el autor del hecho da&ntilde;oso, debiendo tener en cuenta el est&aacute;ndar objetivo, correspondiente a la categor&iacute;a de m&eacute;dico prudente, com&uacute;n, gen&eacute;rico ajustado sobre las bases de los arts. 512, 902 y 909 del C.C.&rdquo; (autos N&deg; 104.331,&ldquo;Araya&rdquo;; 11-10-12).</p>
<p>&ldquo;No se trata de determinar si el tratamiento es adecuado al diagn&oacute;stico, sino si hab&iacute;a razones suficientes para hacer un diagn&oacute;stico equivocado&rdquo; (&ldquo;Ju&aacute;rez&rdquo;, LS 357-229).</p>
<p>Determinar en el caso concreto culpa m&eacute;dica por error de diagn&oacute;stico es tarea ardua para el juez, ya que &ldquo;La medicina es una ciencia en la cual el riesgo -entendido como posibilidad de que ocurra un da&ntilde;o- est&aacute; siempre latente. Muchos son, advertimos, los factores que contribuyen a ello, pero es indudable que en gran medida provienen de la inexactitud que porta el arte de curar, agravado por la incertidumbre y la aleatoriedad de los resultados esperados. En definitiva, podemos afirmar sin temor a equivocarnos que el &eacute;xito del acto m&eacute;dico, depender&aacute; en definitiva de cuestiones que escapan al control del profesional de la medicina: la biolog&iacute;a humana, la receptividad del paciente (con reacciones a veces incontrolables e imprevisibles), los efectos de los medicamentos, etc&eacute;tera.&rdquo; (Calvo Costa,Carlos Alberto; &ldquo;La responsabilidad civil ante el error m&eacute;dico&rdquo;; Publicado en: RCyS 2007, 228; Cita Online: AR/DOC/3306/2007).) A la luz de estos par&aacute;metros, el an&aacute;lisis del plexo probatorio efectuado por el Tribunal de alzada es razonable y conteste con las constancias objetivas de la causa.</p>
<p>Por mi parte creo necesario destacar la consideraci&oacute;n que hace el sentenciante de la circunstancia de haberse atendido al paciente dentro de la din&aacute;mica de un servicio de guardia.</p>
<p>Al respecto esta Sala ha dicho que &ldquo;la conducta del m&eacute;dico de guardia no entronca con la cura o el debido cuidado del enfermo, sino con la existencia de una chance de &eacute;ste de poder ser atendido o derivado, con miras al tratamiento adecuado o a la cura m&aacute;s aconsejable que posibilite su restablecimiento&rdquo; (autos n&deg; (010302-50586) &ldquo;GUAJARDO YOLANDA EDITH Y OTS EN J&deg; 22.422/1950.586 GUAJARDO YOLANDA E. POR SI Y PSHM Y OT c/MAZZA R.Y OTS P/ DYP P/ INC.&rdquo;; 14-08-2015, SCJM, Sala 1. Tambi&eacute;n Rinessi, op. cit.).</p>
<p>Aplicando esta pauta al sublite, s&oacute;lo pod&iacute;a razonarse como lo hizo la C&aacute;mara en cuanto a que el galeno actu&oacute; de acuerdo a la ciencia de su &eacute;poca, en funci&oacute;n de la informaci&oacute;n proporcionada por el accionante, y con las limitaciones que impone la atenci&oacute;n dentro de un servicio de guardia.</p>
<p>Efectivamente, considero que las directrices antes apuntadas mucho menos pueden soslayarse cuando se analiza la actuaci&oacute;n de un m&eacute;dico de guardia, cuya intervenci&oacute;n generalmente es aislada dentro del marco de evoluci&oacute;n de la patolog&iacute;a del paciente, y por lo mismo lo coloca en situaci&oacute;n de tener un mayor margen para efectuar diagn&oacute;sticos presuntivos o provisorios con la consecuente adopci&oacute;n o prescripci&oacute;n de tratamientos que deber&aacute;n ser corroborados o corregidos en un momento posterior, pasada la urgencia.</p>
<p>A todo evento, la C&aacute;mara consider&oacute; que el recurrente no acat&oacute; la prescripci&oacute;n del m&eacute;dico de consultar en el servicio de neurolog&iacute;a por consultorio externo, cuesti&oacute;n que como surge de las constanicas de la causa realiz&oacute; 20 d&iacute;as despu&eacute;s.</p>
<p>En definitiva, con independencia de si el paciente abandon&oacute; o no el tratamiento al no acudir al consultorio de neurolog&iacute;a como deduce la C&aacute;mara a partir de lo anotado en el asterisco, tengo para m&iacute; que en el ocurrente el actor no ha acreditado uno de los presupuestos esenciales para hacer funcionar el deber de responder.</p>
<p>En la especie, a&uacute;n considerando que de parte del galeno hubo error en su diagn&oacute;stico, ello igualmente no era suficiente para responsabilizarlo junto con el centro asistencial pues no se acredit&oacute; la relaci&oacute;n de causalidad adecuada entre su actuaci&oacute;n y los da&ntilde;os reclamados.</p>
<p>Como sostuvo este Tribunal en los precedentes &ldquo;Marchena&rdquo; y &ldquo;Palluchini&rdquo;, siguiendo a Bueres, &ldquo;La prueba de la relaci&oacute;n de causalidad incumbe a la v&iacute;ctima que sostiene la pretensi&oacute;n, sin perjuicio de que pueda existir, de acuerdo a las circunstancias del caso, un aligeramiento de esa prueba en torno de la imputaci&oacute;n material y a la adecuaci&oacute;n de las consecuencias, o de ciertas consecuencias (Bueres, Alberto, &ldquo;Responsabilidad civil de los m&eacute;dicos&rdquo;, 2 ed., Bs. As., ed. Hammurabi, 1992, t. 1, n&deg; 22).</p>
<p>De las constancias objetivas de la causa resulta que no existe prueba acabada ni indicios graves, precisos o concordantes que permitan establecer que hay relaci&oacute;n causal adecuada entre la atenci&oacute;n recibida por el Dr. Olgu&iacute;n y la hernia discal que provoc&oacute; el s&iacute;ndrome de cola de caballo que lo dej&oacute; con las secuelas ya detalladas al actor.</p>
<p>En definitiva, la sentencia impugnada, m&aacute;s all&aacute; de su acierto o error, valor&oacute; el plexo probatorio con razonabilidad y logicidad, y se sostiene como acto jurisdiccionalmente v&aacute;lido.</p>
<p>En tales condiciones, y en consonancia con lo dictaminado por Procuraci&oacute;n General del Tribunal, propongo a mis distinguidos colegas de Sala la confirmaci&oacute;n de la sentencia tra&iacute;da a estudio.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los Dres. GOMEZ y LLORENTE, adhieren al voto que precede.</p>
<p>A LA SEGUNDA CUESTI&Oacute;N, EL DR. ALEJANDRO P&Eacute;REZ HUALDE, DIJO:</p>
<p>Atento lo resuelto en la primera cuesti&oacute;n, corresponde rechazar el recurso extraordinario provincial interpuesto y confirmar la sentencia dictada por la Primera C&aacute;mara Civil de Apelaciones de la Primera Circunscripci&oacute;n Judicial a fs. 544/19549 de los autos n&deg; 85.863/2013-00629639-9/201 (010301-52100), &ldquo;CASTRO PABLO ALEJANDRO c/HOSPITAL CENTRAL DE MENDOZA P/ D. Y P.&rdquo; As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los Dres. G&Oacute;MEZ y LLORENTE, adhieren al voto que antecede.</p>
<p>A LA TERCERA CUESTI&Oacute;N, EL DR. ALEJANDRO P&Eacute;REZ HUALDE, DIJO:</p>
<p>Corresponde que las costas devengadas ante esta Sede sean a cargo de los recurrentes vencidos (arts. 35 y 36 del C.P.C.C.T.M.).</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los Dres. G&Oacute;MEZ y LLORENTE, adhieren al voto que precede.</p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>Mendoza, 27 de junio de 2018.</p>
<p>Y VISTOS:</p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente, la Sala Primera de la Excma. Suprema Corte de Justicia, fallando en definitiva, RESUELVE:</p>
<p>I. Rechazar el Recurso Extraordinario Provincial interpuesto.</p>
<p>II. Imponer las costas de esta instancia extraordinaria a la recurrente.</p>
<p>III. Regular los honorarios de los profesionales intervinientes en esta instancia de la siguiente manera: Dres. Walter Rub&eacute;n Jes&uacute;s TON, en la suma de pesos TRES MIL CIENTO DIECISEIS ($ 3.116); Mar&iacute;a del Pilar VARAS, Fabi&aacute;n BUSTOS, Ezequiel IBA&Ntilde;EZ, Claudia VALVERDE y Daniel Fabi&aacute;n DI LEO, en la suma de pesos MIL SETECIENTOS OCHENTA Y UNO ($ 1.781) para cada uno de ellas (arts. 13, 15 L.A.).</p>
<p>IV. Dar a la suma de pesos TRES MIL ($ 3.000), de la que da cuenta la boleta de dep&oacute;sito obrante a fs. 39, el destino previsto por el art. 47 ap. IV del C.P.C.C.T.M.</p>
<p>Notif&iacute;quese. Of&iacute;ciese.</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
//var ide = '<?php //echo $edi; ?>';
//alert(ide);

function $(element) {
	var element = document.getElementById(element);
  	return element;
}


if('<?php echo $edi; ?>'=="ij"){$('sumarios').style.backgroundColor="#f4f9fd"; }


var Divs = $('ediOrigen').getElementsByTagName('DIV');
var i;
var id;
for(i=0; i < Divs.length; i++) {
   id = Divs[i].id; //alert(id);
   if('<?php echo $edi; ?>' != id){
   		borraHijos($(id));
   }
}

$('<?php echo $edi; ?>').style.display = "block";


function borraHijos(node){	
    if (!node) return;
	node.innerHMTL = '';
    while(node.hasChildNodes()){
        borraHijos(node.firstChild);
        node.removeChild(node.firstChild);
    }
}


</script>

</body>
</html>
