<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="erreius";
//$edi="ij";
//$edi="laley";
//$edi="microjuris";
$edi="rubinzal";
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
<title>Mercado</title>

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
	<div class="expediente">Mercado, Elena R. vs. Alvelda, Hugo M. y otro s. Prescripci&oacute;n adquisitiva</div>
	<div class="fecha">27/12/2018</div>
	<div class="tribunal">Tercera C&aacute;mara en lo Civil, Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 5057/18</span></p>	
			<div class="sumarios">
				<h4>Usucapi&oacute;n. - Prescripci&oacute;n de inmuebles - Prescripci&oacute;n adquisitiva - Requisitos</h4>
				<p>Se ratifica el decisorio de grado que rechaz&oacute; la demanda por usucapi&oacute;n interpuesta por la actora, toda vez que no ha logrado probar la reuni&oacute;n de los requisitos que necesita para adquirir la propiedad por prescripci&oacute;n. Se equivoca cuando acusa falencias probatorias en los demandados; el propietario nada tiene que probar, pues el dominio es imprescriptible y es aqu&eacute;l que se propone desplazar al propietario quien tiene toda la carga de la prueba en estos casos. La actora present&oacute; una brev&iacute;sima plataforma de hechos que, a la luz de la prueba, no es s&oacute;lida. Esta C&aacute;mara ha se&ntilde;alado que el juicio de usucapi&oacute;n es un proceso de orden p&uacute;blico y el inter&eacute;s general reclama la prueba fehaciente de la posesi&oacute;n por el plazo legal, con total prescindencia de la voluntad complaciente del titular perjudicado. Es indispensable, que el actor acredite -acabada y en forma concluyente- la concurrencia de los extremos requeridos por la ley, sin cuya presencia su pretensi&oacute;n no puede encontrar acogimiento.</p>
		  </div>				
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Fallo</b></p>


<p>En Mendoza, a los veintisiete d&iacute;as del mes de diciembre de dos mil dieciocho, reunidos en la Sala de Acuerdos, los Sres. Jueces de esta Excma. Tercera C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas de Paz y Tributario, trajeron a deliberar para resolver en definitiva los autos N&ordm; 53.306 - 121.705 caratulados "Mercado, Elena R. c/ Alvelda Hugo M. y otros p/ prescripci&oacute;n adquisitiva", originarios del D&eacute;cimo Segundo Juzgado en lo Civil, Comercial y Minas de Mendoza, venidos a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto a fs. 686 por la actora en contra de la sentencia de fs. 676/678.</p>
<p>Llegados los autos al Tribunal, se orden&oacute; expresar agravios, lo que se llev&oacute; a cabo a fs. 694/696, respondidos a fs. 698/702, 906 y 909.</p>
<p>Practicado el sorteo de ley qued&oacute; establecido el siguiente orden de estudio: Dres. M&aacute;rquez Lamen&aacute;, Colotto y Ambrosini.</p>
<p>En cumplimiento de lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial, se plantearon las siguientes cuestiones a resolver:</p>
<p>PRIMERA CUESTI&Oacute;N:</p>
<p>&iquest;Es justa la sentencia apelada?</p>
<p>SEGUNDA CUESTI&Oacute;N:</p>
<p>Costas.</p>
<p>A LA PRIMERA CUESTI&Oacute;N EL DR. M&Aacute;RQUEZ LAMEN&Aacute; DIJO: </p>
<p>I. Contra la sentencia que rechaz&oacute; la demanda por usucapi&oacute;n, deduce la actora recurso de apelaci&oacute;n en los siguientes t&eacute;rminos:</p>
<p>La actora ha probado la posesi&oacute;n invocada. Obran en autos algunas de las boletas que ha pagado, as&iacute; como la p&oacute;liza de fs. 136, en d&oacute;nde denunciaba como su domicilio el de calle M&eacute;jico 1853. Existe tambi&eacute;n un comprobante del Banco de Previsi&oacute;n Social con el mismo domicilio, as&iacute; como otros documentos que enumera.</p>
<p>No se encuentra probado que la actora haya convivido en el inmueble con Alberto Alvelda, uno de los herederos del titular registral. Tampoco est&aacute; probado que el titular registral, Felipe Alvelda, le haya entregado la posesi&oacute;n del inmueble a su hijo.</p>
<p>El juez no ha ponderado toda la prueba testimonial rendida. Hay testigos que son vecinos que refieren que la actora vive en el inmueble hace m&aacute;s de 25 a&ntilde;os. Tampoco se ha valorado el pago de impuestos y servicios del inmueble por parte de la actora, as&iacute; como la restante prueba documental que la vincula con ese in-mueble.</p>
<p>II. Los herederos del Alberto Alvelda contestaron el recurso, reclamando su rechazo. Las Defensor&iacute;as Oficiales respondieron al mismo en expectativa.</p>
<p>III. En forma preliminar, debo destacar que la apelaci&oacute;n no supone una reedici&oacute;n del juicio habido, sino que constituye un procedimiento cuyo objeto consiste en verificar, sobre la base de la resoluci&oacute;n recurrida, el acierto o el error con el que se han valora-do los actos desarrollados durante la primera instancia (ver: Pala-cio, Lino E., Derecho Procesal Civil, Tomo V, 2&ordm; edici&oacute;n actualiza-da, Bs. As., Abeledo-Perrot, 2001, p. 73). En esta segunda instancia se revisa el decisorio recurrido, no se renueva el debate. Es decir, se realiza una actividad indirecta y mediata sobre el mismo material trabajado en la instancia precedente (Prieto Castro, Leonardo, Estudios de Derecho Procesal Civil, Tomo I, Madrid, Reus, 1950, p. 587; Mor&oacute;n Palomino, Manuel, Derecho Procesal Civil (Cuestiones fundamentales), Madrid, Marcial Pons, 1993, p. 359).</p>
<p>Con lo evocado queda claro que no es posible aqu&iacute; atender cuestiones que no fueron alegadas oportunamente ante el Juez de Primera Instancia (compulsar: Hitters, Juan Carlos, T&eacute;cnica de los recursos ordinarios, 2&deg; ed., La Plata, LEP, 2004 p. 388). Si alguna circunstancia f&aacute;ctica no fue alegada en la instancia precedente, no puede ser tratada por la C&aacute;mara, sin violentar el principio de congruencia en la alzada, que sufre una doble limitaci&oacute;n: los agravios vertidos por el recurrente y el modo en que qued&oacute; traba-da la litis con la demanda y la contestaci&oacute;n respectiva. </p>
<p>IV. Hechas las aclaraciones procesales, har&eacute; otras desde el punto de vista del derecho sustancial, para luego tratar el recurso. </p>
<p>La usucapi&oacute;n es un modo de adquirir el dominio y, como tal, interesa al orden p&uacute;blico. Por ello es que incluso se dice que un allanamiento del titular registral del inmueble no es determinante en este tipo de procesos (ver, entre muchos: Primera C&aacute;mara Civil de Mendoza, "Lucero de Mart&iacute;nez", 20/septiembre/2006, LS 167-202; CNCivil, Sala F, "Mart&iacute;nez", 01/septiembre/2003; Superior Tribunal de C&oacute;rdoba, "Castellano", 03/junio/2.003, LLC 2003 (noviembre), 1234; C&aacute;mara de Apelaciones en lo Civil, Comercial, del Trabajo y Minas de 2a Nominaci&oacute;n de Catamarca, "Palacios", LLNOA 1998, 295).</p>
<p>La comprobaci&oacute;n de los extremos exigidos para la adquisici&oacute;n del dominio por usucapi&oacute;n debe efectuarse de manera insospechable, clara y convincente. No basta que se acredite un relativo desinter&eacute;s por el inmueble por parte del demandado, sino que es necesario que el actor demuestre cu&aacute;les son los actos posesorios realizados por &eacute;l y si se mantuvo en la posesi&oacute;n en forma continua durante veinte a&ntilde;os. Teniendo en cuenta que la posesi&oacute;n es un hecho que alega el actor para fundar su derecho, a &eacute;l le corres-ponde probar su existencia de modo indubitable, siguiendo la regla de que quien afirma la existencia de una relaci&oacute;n jur&iacute;dica dada debe aportar prueba acabada de los hechos que necesariamente deben concurrir para su nacimiento. Cuando se alega que la po-sesi&oacute;n se remonta a m&aacute;s de veinte a&ntilde;os, es necesario acreditar que se tuvo durante el plazo de prescripci&oacute;n, debi&eacute;ndose encontrar cu&aacute;l es el primer acto posesorio. Esto no es tarea del juzga-dor, sino carga procesal del usucapiente (Corte Suprema de la Naci&oacute;n, fallo N&ordm; 26.690 de fecha 10/3/75, ED 60-122; Suprema Corte de Mendoza, "Acosta", 16/septiembre/2010, LS 417-170).</p>
<p>Algo muy importante de considerar es que, cuando la usucapi&oacute;n se plantea como acci&oacute;n, debe cumplirse con la ley 14.159. Esa norma, entre otras cosas, establece: "El juicio ser&aacute; de car&aacute;cter contencioso y deber&aacute; entenderse con quien resulte titular del dominio de acuerdo con las constancias del Catastro, Registro de la pro-piedad o cualquier otro registro oficial del lugar del inmueble, cuya certificaci&oacute;n sobre el particular deber&aacute; acompa&ntilde;arse con la demanda" (art. 24, inciso a).</p>
<p>Esa ley del a&ntilde;o 1.952 dej&oacute; atr&aacute;s las viejas informaciones sumarias, procesos de jurisdicci&oacute;n voluntaria que conclu&iacute;an con sentencias inoponibles al titular del dominio que justamente se quer&iacute;a declarar extinguido (sobre esto, v&eacute;ase: Mariani de Vidal, Marina, Derechos Reales, Tomo 3, Buenos Aires, Zaval&iacute;a, 2010, p.p. 365-367).</p>
<p>Veamos la plataforma de hechos presentada en la demanda.</p>
<p>Elena Mercado afirma que adquiri&oacute; los derechos posesorios sobre el inmueble sito en calle M&eacute;jico 1.853 de Godoy Cruz, de manos del Sr. Felipe Alvelda, a quien hab&iacute;a prestado dinero para la adquisici&oacute;n del mismo. Expres&oacute; que entre ambos siempre hubo una relaci&oacute;n muy cercana, por lo que dicho pr&eacute;stamo nunca se materializ&oacute; por escrito. El Sr. Alvelda le entreg&oacute; el inmueble hace m&aacute;s de veinte a&ntilde;os (contados a la presentaci&oacute;n de demanda), tiempo durante el cual se ha comportado como propietaria del mismo (fs. 231 vta.).</p>
<p>Los herederos de Felipe Alvelda fueron identificados como Hugo Mario Alvelda y Alberto Ra&uacute;l Alveda (hijos). Este &uacute;ltimo fa-lleci&oacute;, siendo sus sucesores Maravilla del Pilar Corval&aacute;n (esposa) y sus hijos Ignacio Alberto Alvelda y Carina In&eacute;s Alvelda.</p>
<p>Los herederos de Alberto Ra&uacute;l Alvelda respondieron a la de-manda, solicitando su rechazo. Negaron la existencia de pr&eacute;stamo dinerario alguno, as&iacute; como que el titular registral haya entregado la posesi&oacute;n del inmueble a la actora. Se&ntilde;alaron que Elena Merca-do fue la conviviente (concubina, dijeron ellos) de su causante, con quien cohabit&oacute; hasta el fallecimiento de &eacute;ste ocurrido el 20 de julio de 1.998.</p>
<p>Expresaron que Alberto Ra&uacute;l adquiri&oacute; el inmueble por medio de un pr&eacute;stamo solicitado por su padre al "Instituto de Ayuda Fi-nanciera para el Pago de Retiros y Pensiones Militares" y que, por exigencias de la entidad crediticia, la propiedad, sobre la cual se constituy&oacute; la hipoteca en garant&iacute;a, fue escriturada e inscripta a nombre del tomador del cr&eacute;dito, Felipe Alberto Alvelda.</p>
<p>Aseveraron que al fallecimiento de Alberto Ra&uacute;l, los hijos le permitieron a la actora continuar habitando el inmueble durante un tiempo sin abonar alquiler, por razones de humanidad por ser la persona que acompa&ntilde;&oacute; a su padre durante los &uacute;ltimos a&ntilde;os de su vida.</p>
<p>Producida la prueba, el Sr. Juez rechaz&oacute; la demanda mediante los siguientes razonamientos:</p>
<p>a) La mera ocupaci&oacute;n de un inmueble no implica posesi&oacute;n. La actora no ha logrado acreditar la posesi&oacute;n invocada. Mercado convivi&oacute; en dicho inmueble con el Sr. Alberto Ra&uacute;l Alvelda hasta el fallecimiento de &eacute;ste (20/07/98). Ella misma trajo prueba documental a nombre de &eacute;l (pago de servicio telef&oacute;nico de fs. 104/121).</p>
<p>b) Alberto Ra&uacute;l Alvelda y la actora habitaron el inmueble con el consentimiento de su titular registral.</p>
<p>c) La vivienda est&aacute; afectada a "bien de familia", lo que implica reconocer en otro su titularidad. La actora no ha logrado probar interversi&oacute;n del t&iacute;tulo.</p>
<p>d) El pago de impuestos y las refacciones del inmueble no implican de por s&iacute; actos posesorios. La jurisprudencia ha decidido, por ejemplo, que es "es l&oacute;gico que en un lapso de treinta a&ntilde;os el comodatario a t&iacute;tulo precario efect&uacute;e reparaciones a un inmueble sin que importen necesariamente actos de oposici&oacute;n al due&ntilde;o, como tampoco revelan &aacute;nimo de due&ntilde;o el pago de pocas facturas de los servicios que utiliza. S&oacute;lo a partir de la negativa a restituir el inmueble aparece la transformaci&oacute;n de la causa de la ocupa-ci&oacute;n (posesi&oacute;n)".</p>
<p>e) El pr&eacute;stamo de la actora al titular registral no est&aacute; probado. De la propia matr&iacute;cula del inmueble obrante a fs. 556, concordante con la declaraci&oacute;n de la testigo S&aacute;enz Pereira, surge que la vivienda fue adquirida con un pr&eacute;stamo otorgado por el "Instituto de Ayuda Financiera para pago de Retiros y Pensiones Militares".</p>
<p>Me concentrar&eacute; en los argumentos judiciales que son puestos en debate por la apelante.</p>
<p>Coincido con el juez de primera instancia en que est&aacute; probado que Elena Mercado y Ra&uacute;l Alvelda fueron pareja y que convivieron en ese inmueble que aqu&iacute; pretende en propiedad.</p>
<p>La testigo Tania Garc&iacute;a, quien dijo haber sido la novia de Ignacio Alvelda (hijo de Alberto Alvelda), declar&oacute; que ella e Ignacio convivieron en el inmueble por unos tres meses entre los a&ntilde;os 1.998 y 1.999. Identific&oacute; a Mercado como "la novia, la esposa, la pareja (del padre de su novio)... creo que no se casaron", agreg&oacute;. Expuso que cuando muri&oacute; Alberto, sus hijos (Carina e Ignacio) dejaron que ella siguiera viviendo all&iacute; "hasta que encontrara alguna casa, alg&uacute;n lugar" (fs. 598 y vta.). Esta testigo no fue tachada.</p>
<p>S&iacute; fue objeto de tacha la declarante que mencionar&eacute; a continuaci&oacute;n. Sin embargo, la tacha fue desestimada en la sentencia y la recurrente no ha criticado tal decisi&oacute;n. </p>
<p>Margarita S&aacute;enz Pereira (fs. 596/597) tambi&eacute;n identific&oacute; a la actora como quien fuera la pareja de Alberto Alvelda. Se&ntilde;al&oacute; esta testigo que la viuda de Felipe Alvelda, en el velatorio de su hijo Alberto, les pidi&oacute; a sus nietos Ignacio y Carina que le dijeran a Elena Mercado que se quedara all&iacute; hasta que consiga d&oacute;nde vivir.</p>
<p>Esta testigo declar&oacute; que trabajaba en la mutual de militares retirados, que representaban en Mendoza al Instituto de Ayuda Financiera (IAF). Expuso que Felipe Alvelda -quien trabajaba ju-to a ella en la mutual- hab&iacute;a comprado la casa porque su hijo Alberto no ten&iacute;a d&oacute;nde vivir. Lo hizo con un cr&eacute;dito otorgado por el IAF, descont&aacute;ndose de su haber el pago de las cuotas del mutuo. El compromiso era que Alberto le restituir&iacute;a al padre el dinero de esas cuotas que pagaba. Tiempo despu&eacute;s, se decidi&oacute; a ampliar la casa y el mismo organismo financi&oacute; la compra de materiales. </p>
<p>La apelante en su recurso se limita a decir que el testimonio de S&aacute;enz Pereira se contradice con lo expuesto por los herederos de Alberto Alvelda en la contestaci&oacute;n de demanda, pero no da mayores especificaciones.</p>
<p>No encuentro ninguna contradicci&oacute;n que aqu&iacute; interese. La discordancia que encuentro es que la testigo dice que Felipe Alvelda se quejaba muchas veces porque su hijo Alberto no le reintegraba lo que &eacute;l pagaba por ese cr&eacute;dito, ni asum&iacute;a otros gastos del inmueble; mientras los herederos de Alberto se&ntilde;alaron que &eacute;ste efectiviz&oacute; el pago de cada una de las cuotas hasta la cancelaci&oacute;n del mutuo (fs. 397 vta.). Sin embargo, no es algo que aqu&iacute; interese y podr&aacute; ser materia de discusi&oacute;n -en todo caso- entre los herederos de Felipe, lo que es absolutamente ajeno a este pleito.</p>
<p>El testigo Jos&eacute; Lucero, amigo de Ignacio Alvelda en la adolescencia, conoci&oacute; a &eacute;ste en esa vivienda. Identific&oacute; tambi&eacute;n a la actora como la pareja de Alberto (fs. 594). </p>
<p>No est&aacute; en discusi&oacute;n que Elena Mercado vive en esa casa hace mucho tiempo. 23 o 25 a&ntilde;os seg&uacute;n el testigo Armando Zamarian (fs. 591). No dudo de que la actora haya hecho tareas de mantenimiento y mejoras en el inmueble, lo cual emerge de la declaraci&oacute;n de Juan Ramos, por ejemplo (fs. 590 y vta.). Lo que sucede es que la apelante no ha criticado uno de los ejes del razonamiento judicial de la instancia precedente: quien vive en un inmueble hace ese tipo de actividades, sea propietario, locatario o comodatario. O servidor de la posesi&oacute;n, agrego yo, pues la testigo S&aacute;enz Pereira declar&oacute; que, al principio, Mercado "iba y ven&iacute;a". No ten&iacute;a una residencia permanente. "Despu&eacute;s, ella se queda permanentemente cuando este hombre (Alberto) se enferma y lo operan del coraz&oacute;n, durante unos dos a&ntilde;os, hasta que se queda permanentemente a partir del fallecimiento" (fs. 597, respuesta a la 2&deg; ampliaci&oacute;n). </p>
<p>Pondr&eacute; un ejemplo. Tania Garc&iacute;a se&ntilde;al&oacute; que Ignacio Alvelda realiz&oacute; trabajos de electricidad en esa casa cuando vivieron all&iacute;, como otras tareas en techo (canaletas) y cocina (mesada). &iquest;Eso lo convierte en poseedor? No necesariamente. Si bien la ley civil interpreta que esos actos son posesorios (art. 2.384, C&oacute;digo Civil), lo relevante es discernir cu&aacute;l es la relaci&oacute;n de poder que une a esa persona con la cosa.</p>
<p>Un inquilino pinta la casa que alquila, la limpia, planta c&eacute;sped. Hasta puede hacer otro tipo de mejoras, incluso suntuarias. Paga contribuciones y servicios. No por ello se convierte en poseedor, pues ingres&oacute; al inmueble como tenedor. Desde tal realidad, advierto que el hecho de que Mercado aporte comprobantes de pago de tasas municipales, servicio el&eacute;ctrico, tel&eacute;fono y agua y saneamiento, no me resulta decisivo. Es m&aacute;s, est&aacute; probado que Alberto Alvelda falleci&oacute; en julio de 1.998. La l&iacute;nea de tel&eacute;fono estaba a su nombre (ver facturas de fs. 104/121). Mercado y &eacute;l conviv&iacute;an all&iacute;, con lo que el hecho de que la demandante traiga tales facturas no me persuade de que las haya pagado. Pudo haberlas paga-do Alberto Alvelda, como titular de la l&iacute;nea. </p>
<p>Nadie puede cambiar por s&iacute; ni por el transcurso del tiempo la causa de su posesi&oacute;n. Es una regla que viene desde el Derecho Romano y se recept&oacute; en nuestra ley (art. 2.353, C&oacute;digo Civil; art. 1.915, C&oacute;digo Civil y Comercial). A ello se refiere el Sr. Juez cuando dice que Elena Mercado no ha logrado probar la interversi&oacute;n de su t&iacute;tulo, lo que -dicho sea de paso- no cuestiona la apelante.</p>
<p>Mercado ingres&oacute; al inmueble como la pareja de Alberto Alvelda. El bien fue comprado por Felipe Alvelda en 1.985, con un cr&eacute;dito por el Instituto de Ayuda Financiera para Pago de Retiros y Pensiones Militares, lo cual no solo surge del testimonio de S&aacute;enz Pereira, sino de la matr&iacute;cula registral de fs. 236. El mismo d&iacute;a ingresaron al Registro Inmobiliario las escrituras de compra y de constituci&oacute;n de hipoteca. All&iacute; consta "Prohibici&oacute;n: ley 22.919", como restricci&oacute;n. Esa ley nacional fue la que cre&oacute; el IAF y regula entre los arts. 26 y 39 las facultades de la instituci&oacute;n para otorgar cr&eacute;ditos hipotecarios en primer grado para casa habitaci&oacute;n en favor del personal militar.</p>
<p>La demandante no ha logrado probar la reuni&oacute;n de los requisitos que necesita para adquirir la propiedad por usucapi&oacute;n. Se equivoca cuando acusa falencias probatorias en los demandados. El propietario nada tiene que probar, pues el dominio es imprescriptible. Es aquel que se propone desplazar al propietario quien tiene toda la carga de la prueba en estos casos.</p>
<p>La actora present&oacute; una brev&iacute;sima plataforma de hechos (un p&aacute;rrafo de trece l&iacute;neas a fs. 231 vta.) que, a la luz de la prueba, no es s&oacute;lida. Est&aacute; acreditado testimonial y documentalmente que Felipe Alvelda adquiri&oacute; esa vivienda con financiamiento del IAF. Mercado dijo que "prest&oacute; dinero para pagar la vivienda". Quiz&aacute; quiso se&ntilde;alar que ella aport&oacute; fondos a los efectos de que Alberto Alvelda le restituyera el monto de las cuotas que Felipe Alvelda solventaba. Es posible, pero no s&oacute;lo no est&aacute; probado, sino que tampoco evidenciar&iacute;a la interversi&oacute;n del t&iacute;tulo con el que ella ingres&oacute; en la relaci&oacute;n de hecho con la vivienda.</p>
<p>La interversi&oacute;n puede ser unilateral o bilateral. La primera se produce con actos materiales que se ejecutan con la intenci&oacute;n de privar al otro de la relaci&oacute;n de poder con la cosa, mientras que en la segunda tenemos actos jur&iacute;dicos que importan el cambio de la relaci&oacute;n con la cosa (traditio brevi manu y constituto posesorio, especialmente).</p>
<p>Elena Mercado ingres&oacute; a esa vivienda por su relaci&oacute;n de pareja. Su conviviente ya se domiciliaba all&iacute;, como lo denotan los testimonios. Ella deber&iacute;a haber alegado y demostrado alguna de las siguientes alternativas: a) entrando en la propiedad como servidora de la posesi&oacute;n, intervirti&oacute; su t&iacute;tulo, convirti&eacute;ndose en poseedora; b) ingresando como coposeedora, junto a su pareja, intervirti&oacute; luego el t&iacute;tulo, desplazando a su pareja de la relaci&oacute;n posesoria; c) accediendo al inmueble como coposeedora o como servidora de la posesi&oacute;n, desplaz&oacute; a los herederos de Alberto Alvelda luego de la muerte de &eacute;ste, que ser&iacute;a otro caso de interversi&oacute;n. Reci&eacute;n desde una interversi&oacute;n probada, podr&iacute;a obtener el dominio luego de al menos veinte a&ntilde;os de posesi&oacute;n exclusiva que sea p&uacute;blica, pac&iacute;fica, ininterrumpida y continua. </p>
<p>Sin embargo, la plataforma f&aacute;ctica que presenta, demostrativa de su causa de pedir que debi&oacute; probar (art. 179, CPC), no se acerca a eso. No podr&iacute;amos considerar una eventual interversi&oacute;n bilateral, pues no ser&iacute;a congruente con el planteo contenido en la demanda.</p>
<p>Ella sostiene en su demanda que Felipe Alvelda le "cedi&oacute; los derechos posesorios", entreg&aacute;ndole la posesi&oacute;n en pago del mutuo que ella le habr&iacute;a hecho. No est&aacute; probado ni el mutuo, ni la daci&oacute;n en pago, ni la entrega de la posesi&oacute;n.</p>
<p>La testigo Sa&eacute;nz Pereira precis&oacute; que Felipe Alvelda pag&oacute; los cr&eacute;ditos con los que se compr&oacute; y se ampli&oacute; esa vivienda. Tales pagos se hicieron v&iacute;a descuento de haberes. No me explico cu&aacute;nto dinero pudo haber aportado la actora como para recibir el inmueble como contrapartida. &iquest;Todas las cuotas que el padre de su pa-reja pag&oacute;? No sabemos, pues no hay una sola prueba de ello. </p>
<p>Elena Mercado declar&oacute;, ante la Sra. Oficial de Justicia que constat&oacute; el estado de ocupaci&oacute;n del inmueble (fs. 620 y vta.), que desde el a&ntilde;o 1.986 siempre ha vivido sola en ese inmueble. Ya est&aacute; suficientemente probado que vivi&oacute; junto a Alberto Alvelda y que, incluso Ignacio Alvelda vivi&oacute; all&iacute; con Tania Garc&iacute;a por un tiempo, m&aacute;s de diez a&ntilde;os despu&eacute;s. Adem&aacute;s, el testigo &Aacute;ngel Biaggi se&ntilde;al&oacute; que Ignacio habit&oacute; all&iacute; con otras parejas que tuvo (con dos o tres, precis&oacute; a fs. 593 vta.). Es m&aacute;s que evidente que no siempre vivi&oacute; sola en el inmueble.</p>
<p>Elena Mercado present&oacute; la hip&oacute;tesis de una interversi&oacute;n bilateral, que no est&aacute; probada ni por el m&aacute;s m&iacute;nimo indicio. Ella sostuvo que no document&oacute; el pr&eacute;stamo que le hizo a Felipe Alvelda por la relaci&oacute;n cercana que ten&iacute;an. Nada dijo acerca de porqu&eacute; no formaliz&oacute; la entrega de la posesi&oacute;n que adujo. Si es por la misma relaci&oacute;n de confianza que desliz&oacute;, tiene un problema probatorio serio, cuyas consecuencias debe asumir por imperativo legal (art. 179, CPC).</p>
<p>Esta C&aacute;mara, citando doctrina y jurisprudencia ampliamente seguida, ha se&ntilde;alado que el juicio de usucapi&oacute;n es un proceso de orden p&uacute;blico. La sentencia que se dicta en el proceso seguido por el usucapiente es una sentencia declarativa que constata la existencia de un hecho la posesi&oacute;n por el plazo legal de prescripci&oacute;n del que nace un derecho el dominio. El inter&eacute;s general reclama la prueba fehaciente de ese hecho con total prescindencia de la voluntad complaciente del titular perjudicado. Es indispensable, que el actor acredite -acabada y en forma concluyente- la concurrencia de los extremos requeridos por la ley, sin cuya presencia su pretensi&oacute;n no puede encontrar acogimiento (caso "N., M. C. c/ Zani, Gloria Edith y ot. s/ t&iacute;tulo supletorio", 03/julio/2014, La Ley Online AR/JUR/33409/2014). Yo no era juez de este Tribunal al tiempo de ese pronunciamiento, pero lo comparto plenamente. </p>
<p>En definitiva, por la primera de las cuestiones propuestas, mi voto es por la afirmativa.</p>
<p>Los Dres. Gustavo Colotto y Claudia Ambrosini adhieren al voto que antecede, por los mismos fundamentos.</p>
<p>SOBRE LA SEGUNDA CUESTI&Oacute;N EL DR. SEBASTI&Aacute;N M&Aacute;RQUEZ LAMEN&Aacute; DIJO:</p>
<p>Las costas del recurso deben ser impuestas a la actora por resultar vencida (art. 36-I, del CPCCT).</p>
<p>Sobre la misma cuesti&oacute;n, los Dres. Gustavo Colotto y Claudia Ambrosini comparten el voto que antecede.</p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>Mendoza, 27 de diciembre de 2.018.</p>
<p>Y VISTO:</p>
<p>El acuerdo que antecede, el Tribunal</p>
<p>RESUELVE:</p>
<p>I. Rechazar el recurso de apelaci&oacute;n de fs. 686.</p>
<p>II. Costas de alzada a cargo de la actora. </p>
<p>III. Diferir la regulaci&oacute;n de honorarios para su oportunidad.</p>
<p>NOTIF&Iacute;QUESE Y BAJEN.</p>
<p>Dra. Claudia Alicia Ambrosini - Dr. Gustavo Alejandro COLOTTO - Dr. Sebasti&aacute;n M&Aacute;RQUEZ LAMEN&Aacute;</p>
<p>Ante m&iacute;,</p>
<p>Dra. Alejandra Iacobucci - Secretaria de C&aacute;mara</p>
	
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
