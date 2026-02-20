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
<title>Rodriguez</title>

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
	<div class="expediente">RODR&Iacute;GUEZ DAVID JAVIER C/ TRAMAT S.A. S/ DESPIDO</div>
	<div class="fecha">02/07/2018</div>
	<div class="tribunal">PRIMERA C&Aacute;MARA DEL TRABAJO - MENDOZA </div>
		
	<div id="ediOrigen">
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-112911-AR | MJJ112911 | MJJ112911 </span></p>
			<p class="azul">LEALTAD LABORAL - DIGNIDAD DEL TRABAJADOR - RECHAZO DE LA DEMANDA - CONTRATO DE TRABAJO - DESPIDO CON CAUSA - INJURIA LABORAL - OBLIGACIONES DEL TRABAJADOR - P&Eacute;RDIDA DE CONFIANZA - PERSONAL JER&Aacute;RQUICO</p>
			<p> Legitimidad del despido causado del trabajador que se neg&oacute; a cumplir una orden expresa, desconoci&oacute; la autoridad de sus superiores y los insult&oacute;..</p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p> 1.-Se ajust&oacute; a derecho la determinaci&oacute;n rupturista del empleador, pues la actitud del actor de negarse a cumplir una orden expresa, desconocer la autoridad de sus superiores e insultarlos constituyen incumplimientos que el empleador no pod&iacute;a tolerar, ni consentir la continuidad del v&iacute;nculo, ya que la conducta del trabajador no s&oacute;lo es reprochable en s&iacute; misma sino que abre el interrogante respecto a su desempe&ntilde;o para el futuro. </p>
				<p>2.-Las expectativas acerca de una conducta leal y dedicada, acorde con los deberes de respeto, colaboraci&oacute;n y solidaridad, creadas con el devenir del v&iacute;nculo y las consideraciones tenidas para posibilitarle estudiar se vieron frustradas a ra&iacute;z de un hecho que razonablemente lleva a la convicci&oacute;n de que el trabajador ya no es confiable, ya que podr&iacute;a configurarse la reiteraci&oacute;n de conductas similares. </p>
				<p>3.-Ni siquiera la libertad de expresar sus opiniones ideol&oacute;gicas o de g&eacute;nero en sus lugares de trabajo que la Ley le reconoce al trabajador debe interferir en el normal desarrollo de sus tareas, las que se encuentra obligado a cumplir con dedicaci&oacute;n. </p>
				<p>4.-La obligaci&oacute;n del empleador de guardar el debido respeto a la dignidad del trabajador excluyendo toda forma de abuso del derecho, tiene su correlato en una igual obligaci&oacute;n del trabajador respecto a su empleador o superiores jer&aacute;rquicos.<br>
				</p>
			</div>
	  </div>
								
	</div><!--ediOrigen-->		
</div><!-- datos -->

		

		
<div id="texto" class="datos">
	<p>En la ciudad de Mendoza, a los dos d&iacute;as del mes de Julio de dos mil dieciocho, se constituye la Sala Unipersonal de esta PRIMERA CAMARA DEL TRABAJO, a cargo de su titular Dra. Elcira Georgina de la Roza, con el objeto de dictar sentencia definitiva en los autos N&ordm; 152.607 caratulados: "RODRIGUEZ DAVID JAVIER C/TRAMAT S.A. P/DESPIDO" de los que, RESULTA:</p>
<p>A fs. 2/8 se presenta el actor DAVID JAVIER RODRIGUEZ, por medio de representante legal e interponen formal demanda contra TRAMAT S.A., en su calidad de empleado por el reclamo de $134.776,15 o lo que en m&aacute;s o menos resulte de la prueba a rendirse y del prudente criterio del juzgador, con m&aacute;s sus intereses y costas.</p>
<p>Refiere que trabajaba para la demandada desde el 22/11/2007 hasta el 10/07/2014, laborando en su categor&iacute;a de medio oficial, m&aacute;s precisamente dice que su puesto era el de ayudante de taller carrocero, como figura en su bono de sueldo, encarg&aacute;ndose de la limpieza del taller, control y reparaci&oacute;n en los sectores de aire acondicionado, tapicer&iacute;a y carrocer&iacute;a, cumpliendo horario rotativo de 8 hs.diarias de 6 a 14 o de 14 a 22 hs.</p>
<p>Sostiene que la empresa a los fines de mejorar la capacidad de sus empleados les otorga posibilidades de adaptaci&oacute;n en cuanto a los horarios a los fines que finalizara el secundario, terminado el mismo comienza la carrera de Seguridad e Higiene en el mes de marzo de 2014.</p>
<p>Dice haber acordado con sus superiores Hugo Fratti y Roberto Togni, debido a sus estudios, un horario de 9 a 17 de lunes a viernes, imponi&eacute;ndosele a cambio que los d&iacute;as s&aacute;bados o domingos, en caso que la empresa lo solicitara, deb&iacute;a acudir a la misma.</p>
<p>Sostiene haber comenzado a tener inconvenientes con los supervisores Hugo Fratti y Roberto Togni, recibiendo hostigamientos y faltas de respeto, cuando deb&iacute;a retirarse para ir a la facultad le manifestaban "donde iba si hab&iacute;a nacido con el lampazo" o "Le guste o no ellos daban las ordenes", as&iacute; como amenazas de informes y suspensiones.</p>
<p>Se&ntilde;ala que el 10/07/2014 se le notifica el despido argumentando que se hab&iacute;a dirigido con expresiones agraviantes a sus superiores, ante lo cual remite despacho postal del 18/07/2014 que reedita, rechazando la causal de despido invocada, negando los motivos invocados.</p>
<p>Se&ntilde;ala no haber tenido nunca una sanci&oacute;n en los 6 a&ntilde;os de desempe&ntilde;o.</p>
<p>Practica liquidaci&oacute;n, funda en derecho, ofrece prueba.</p>
<p>Corrido traslado de ley, a fs. 14/49 comparece el apoderado de la demandada TRAMAT S.A., solicitando el rechazo de la demanda, formula negativas generales y particulares, niega que el actor recibiera hostigamientos y faltas de respeto de sus superiores, que dicha situaci&oacute;n hubiera sido puesta en conocimiento de las autoridades de la empresa, que recibiera amenazas, que trabajara los fines de semana, que la causal invocada fuese inventada y que se le adeuden rubros indemnizatorios.</p>
<p>Reconoce la fecha de ingreso, la jornada y la notificaci&oacute;n de fecha 10/07/2014.</p>
<p>Impugna el instrumento ofrecido pto.2) por tratarse de nota suscripta por el propio actor sin constancia de recepci&oacute;n.</p>
<p>Sostiene que el CCT 62/89 es el aplicable a la actividad.</p>
<p>Se&ntilde;ala que el actor fue despedido con causa notificada el 10/07/2014, poni&eacute;ndole a disposici&oacute;n liquidaci&oacute;n final que fue oportunamente depositada el 22/07/2014en su cuenta bancaria y que entreg&oacute; las certificaciones del art. 80 LCT recibi&eacute;ndolas en la SSTSS.</p>
<p>Expresa que el 19/06/2014 recibi&oacute; una orden del Sr. Roberto Jos&eacute; Togni, encargado del taller para reparar la tapicer&iacute;a de una unidad que hab&iacute;a sido afectad para el servicio para esa fecha, que lejos de cumplir la misma respondi&oacute; a su superior "Que no era qui&eacute;n para darle &oacute;rdenes" y le profiere insultos graves, en presencia de personal de taller.</p>
<p>Dice que luego se dirigieron al Jefe de taller Sr. Fratti, manifest&aacute;ndole a &eacute;ste que tampoco pod&iacute;a darle &oacute;rdenes, agredi&eacute;ndolo verbalmente y retir&aacute;ndose intempestivamente.</p>
<p>Se&ntilde;ala que ante lo ins&oacute;lito de los hechos solicit&oacute; los respectivos informes a todos los involucrados incluido el actor y personal que hab&iacute;a presenciado los hechos.</p>
<p>De los mismos se desprende que el actor incurri&oacute; en un grave incumplimiento a sus deberes de conducta que constituy&oacute; injuria de entidad sufiente como para justificar la denuncia del contrato.</p>
<p>Se&ntilde;ala que la falta de antecedentes previos resulta irrelevante en el caso.</p>
<p>Cita jurisprudencia.</p>
<p>Impugna liquidaci&oacute;n, ofrece prueba y funda en derecho.</p>
<p>A fs. 51 la parte actora contesta el traslado del art. 47 CPL.</p>
<p>A fs. 53 el Tribunal dicta el auto de admisi&oacute;n de pruebas y se ordena la sustanciaci&oacute;n de las mismas.</p>
<p>A fs. 54 el Tribunal deja constancia de la recepci&oacute;n del expediente ofrecido ad effectum videndi et probandi.</p>
<p>A fs. 57/59 luce informe del Correo Oficial.</p>
<p>A fs. 60 el Tribunal sortea y designa Perito Contador, quien acepta el cargo a fs. 61.</p>
<p>A fs. 66 a pedido del perito contador, el Tribunal emplaza a la demandada a poner a su disposici&oacute;n la documentaci&oacute;n solicitada.</p>
<p>A fs.67/72 y 103/106 luce informe de AFIP.</p>
<p>A fs. 77/85 el perito de la causa presenta su informe pericial contable, siendo impugnada a fs. 87 por la demandada y a fs. 94 responde el perito a las observaciones.</p>
<p>A fs. 107 /117 luce informe del Banco Hipotecario.</p>
<p>A fs. 121 el Tribunal fija fecha de Audiencia de Vista de la Causa.</p>
<p>A fs. 124 consta la realizaci&oacute;n de la Audiencia de Vista de la Causa, mediante Acta circunstanciada por Secretar&iacute;a, la parte demandada desiste de la absoluci&oacute;n de posiciones del actor, brindan testimonio los testigos presentes, se incorpora la prueba instrumental, quedando la causa en estado de alegar y alegando las partes y el Tribunal llama autos para sentencia.</p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia y arts. 90 del CPC y 108 del CPL, quedan planteadas ante esta Sala Unipersonal (ley 7062), las siguientes cuestiones a resolver:</p>
<p>CONSIDERANDO:</p>
<p>PRIMERA CUESTION: Existencia de la relaci&oacute;n laboral.</p>
<p>SEGUNDA CUESTION: Rubros Reclamados.</p>
<p>TERCERA CUESTION: Intereses y Costas.</p>
<p>SOBRE LA PRIMERA CUESTION LA DRA. ELCIRA GEORGINA DE LA ROZA DIJO:</p>
<p>El actor DAVID JAVIER RODRIGUEZ, invoca en sustento de lo reclamado en autos haberse vinculado laboralmente con TRAMAT S.A. desde el 22/11/2007, laborando en su categor&iacute;a de ayudante de taller carrocero, en horario de 9 a 17 hs. de lunes a viernes, imponi&eacute;ndosele a cambio que los d&iacute;as s&aacute;bados o domingos, en caso que la empresa lo solicitara, deb&iacute;a acudir a la misma; hasta que el 10/07/2014 es despedido argumentando que se hab&iacute;a dirigido con expresiones agraviantes a sus superiores.</p>
<p>Hecho que constituye en la litis extremo legal esencial y fundante de la pretensi&oacute;n cuyo peso probatorio recae sobre el accionante (art.45 CPL).</p>
<p>La demandada reconoce la existencia de la relaci&oacute;n laboral con la actora, fecha de ingreso, egreso y categor&iacute;a, niega que haya laborado s&aacute;bados ni domingos y ratifica la razonabilidad de la causa de despido.</p>
<p>El reconocimiento de la existencia de la relaci&oacute;n laboral con el accionante efectuado por la demandada, me libera de efectuar cualquier consideraci&oacute;n respecto de esta cuesti&oacute;n, circunstancia que sumada al c&uacute;mulo de prueba incorporado al proceso, principalmente recibos de haberes, informe de AFIP, informe del Banco Hipotecario, despachos postales y pericia contable, me permite concluir que se encuentra debidamente acreditado en autos la existencia de la relaci&oacute;n de dependencia laboral entre las partes.</p>
<p>En relaci&oacute;n a la jornada de trabajo, tengo presente la prueba instrumental (recibos de haberes), testimonial y reconocimiento formulado por el actor en el relato de los hechos y en liquidaci&oacute;n de demanda, por lo expuesto, tengo por acreditado que el actor efectivamente laboraba en horario de 9 a 17 hs. de lunes a viernes.</p>
<p>En cuanto a la fecha del despido, siendo el despido un acto jur&iacute;dico recepticio, motivado, formal, potestativo y extintivo, por medio del cual una de las partes del contrato de trabajo decide la rescisi&oacute;n, fund&aacute;ndose en un incumplimiento en el ejercicio de los deberes, obligaciones o potestades de la otra; el mismo cobra eficacia cuando la comunicaci&oacute;n entra en la esfera de conocimiento del destinatario.</p>
<p>Atendiendo a las constancias instrumentales de la causa obrante a fs. 33/34: Acta Extraprotocolar fechada el 10/07/2014, tengo por acreditada la recepci&oacute;n de la comunicaci&oacute;n del despido decidido por la demandada, en dicha fecha.</p>
<p>Atendiendo las pruebas rendidas y constancias de la causa, puedo asimismo concluir que el actor se encontraba correctamente registrado.</p>
<p>Por todo lo expuesto, concluyo que existi&oacute; un verdadero v&iacute;nculo laboral entre el Sr. DAVID JAVIER RODRIGUEZ y TRAMAT S.A. que se extendi&oacute; desde el 22/11/2007, laborando en su categor&iacute;a de ayudante de taller carrocero, en horario de 9 a 17 hs.de lunes a viernes; hasta que el 10/07/2014 es despedido; relaci&oacute;n laboral correctamente registrada y regida por el CCT 62/89, la LCT y sus modificatorias. ASI VOTO.</p>
<p>SOBRE LA SEGUNDA CUESTION LA DRA. ELCIRA GEORGINA DE LA ROZA DIJO:</p>
<p>Los rubros reclamados por el accionante son: Indemnizaci&oacute;n por Despido, por Omisi&oacute;n de Preaviso y por integraci&oacute;n del mes de despido; Vacaciones no gozadas proporcionales (art. 156 LCT), SAC s/preaviso, SAC s/ integraci&oacute;n mes de despido, SAC s/indemnizaci&oacute;n por antig&uuml;edad y SAC s/Vacaciones proporcionales (art. 156 LCT) y art. 2 de la Ley 25323.</p>
<p>Resuelto a trav&eacute;s del tratamiento de la precedente cuesti&oacute;n, que el v&iacute;nculo jur&iacute;dico establecido entre el accionante y la demandada correspondi&oacute; a un contrato de trabajo, el orden imperativo laboral es de aplicaci&oacute;n autom&aacute;tica, atento lo establecido por los art&iacute;culos 55, 74, 79, 122, 123,138, 139, 140, 156 y 157 de la LCT.</p>
<p>Esto deriva de la circunstancia de encontrarnos frente a prestaciones de car&aacute;cter alimentario, de cumplimiento forzoso y que vienen impuestas por la ley laboral por el simple hecho de la prestaci&oacute;n de servicios por cuenta ajena.</p>
<p>Ante este supuesto, se produce un desplazamiento del peso probatorio, estando a cargo del demandado acreditar que efectivamente cumpli&oacute; con el pago de las obligaciones y en las condiciones impuestas por la normativa.</p>
<p>Los rubros reclamados son:</p>
<p>Resulta necesario analizar la prueba rendida en autos, deteni&eacute;ndome s&oacute;lo en aquella que considere &uacute;til, pertinente y relevante para dirimir las cuestiones controvertidas en el caso, en acuerdo al criterio del Superior Tribunal Provincial.</p>
<p>En materia de prueba rige el principio seg&uacute;n el cual el juez valora las pruebas libremente en su eficacia con el &uacute;nico l&iacute;mite que su juicio sea razonable. &Eacute;l es soberano en la selecci&oacute;n y valoraci&oacute;n del material probatorio. (LS 380 -131; Expte.: 56.893, "Portillo H&eacute;ctor C. y otro en J. Lledo Raul Vicente c. H&eacute;ctor S. Portillo y otro p/ Ord. s/ Inc.", 15-12-95, LS.262 - 158 y Expte.: 53.573, "Cerda H&eacute;ctor E. en J. Cerda H.E. c. Jockey Club Mendoza p/ Ord. s/ Inc.", 26-05-94, LS. 245 - 397).</p>
<p>INSTRUMENTAL:</p>
<p>1.-Recibos de haberes.</p>
<p>2.-Acta Notarial Extraprotocolar de notificaci&oacute;n, fs. 33/34: fechada el 10/07/2014: "De las constancias e informes obrantes en nuestro poder se desprende que mientras Usted se encontraba realizando tares en el Sector de Mantenimiento -Taller el d&iacute;a 19 de junio de 2014 se dirigi&oacute; con expresiones agraviantes a sus supervisores, los Se&ntilde;ores Roberto Togni y Hugo Fratti delante de otros empleados y dentro de las instalaciones de la empres, como reacci&oacute;n a una orden que se le hab&iacute;a impartido. La situaci&oacute;n descripta precedentemente torna insostenible la subsistencia de la relaci&oacute;n laboral puesto que constituye un serio deterioro y alteraci&oacute;n de la disciplina y el orden que deben primar en las relaciones entre patr&oacute;n y obrero a fin de preservar la armon&iacute;a y el decoro necesario para la consecuci&oacute;n de los fines de la relaci&oacute;n laboral. Su actitud est&aacute; totalmente re&ntilde;ida con los principios establecidos por los arts. 62, 63, 84, 86 y conc. De la LCT por lo que nos sentimos gravemente injuriados y nos produce una p&eacute;rdida de confianza que torna imposible la prosecuci&oacute;n de la relaci&oacute;n laboral. Por lo expuesto, le comunicamos la extinci&oacute;n del contrato de trabajo, por su exclusiva culpa."</p>
<p>3.- Constancia del Trabajador BAJA AFIP</p>
<p>4.- Pedido de informe fechado 23/06/14 dirigido al Sr. Rodr&iacute;guez David "Solicitamos a Usted nos informe por escrito y en forma inmediata motivo por el cual nos falta el respeto a su jefe directo y encargado de Taller insult&aacute;ndonos y levantando la voz" Suscripto por Hugo Fratti y Roberto Togni. En Descargo: "Recibo ostigaci&oacute;n en y se me falta el respeto como persona. Estoy muy presionado." Firma ilegible aclaraci&oacute;n Rodr&iacute;guez David.</p>
<p>5.- Recibo suscripto por el actor, de recepci&oacute;n de certificaciones y comprobantes del art.80 LCT.</p>
<p>6.- Nota de informe de Roberto Togni de fecha 23/06/2014 comunicando que el jueves 19 de junio "indico al se&ntilde;or David Rodr&iacute;guez que deb&iacute;a terminar un trabajo de tapicer&iacute;a de una unidad que sal&iacute;a a las 17 hs. sin ninguna justificaci&oacute;n me expresa que yo no era quien para darle ordenes y que me pod&iacute;a ir al puta que me pari&oacute;. Todo esto en presencia de empleados del sector Sr. Claudio Casado. Luego nos dirigimos con Rodr&iacute;guez a la oficina del jefe de taller, Hugo Fratti y el Sr. Rodr&iacute;guez continuo con los agravios, no solo contra mi persona sino tambi&eacute;n contra Fratti</p>
<p>7.- Pedido de Informe fechado el 27/06/14, evacuado el 29/06/2014 con firma del Sr. Casado. Informando que Togni le orden&oacute; a Rodr&iacute;guez que hiciera unos arreglos en la tapicer&iacute;a, de un &oacute;mnibus que deb&iacute;a salir esa tarde a las 17 hs. Rodr&iacute;guez reaccion&oacute; violentamente dici&eacute;ndole que &eacute;l no era quien para mandarlo que era un pelotudo y que se pod&iacute;a ir a la puta que lo pari&oacute;. Fue escuchado por otras personas. Luego se fueron a la oficina de Hugo Fratti.</p>
<p>8.- Pedido de Informe fechado el 25/06/14, evacuado el 26/06/2014 con firma del Sr. Hugo Fratti. refiriendo que Rodrigo ignor&oacute; la orden de realizar un trabajo. Rodriguez me dijo que quien era para darle &oacute;rdenes y que era un pelotudo.</p>
<p>INFORMATIVA:</p>
<p>-De AFIP, a fs. 67 acompa&ntilde;ando planilla con detalle de aportes y contribuciones, consignando todos "pagos" y a fs. 106 acompa&ntilde;ando detalle de aportes y contribuciones efectuados a favor del actor.</p>
<p>-Correo Oficial a fs. 58/59, acompa&ntilde;ando copia de CD remitida por el actor a la demandada en fecha 18/07/2014 y entregada el 22/07/2014; rechazando la causal de despido invocada y negando "los motivos invocados justificativos de la extinci&oacute;n laboral por justa causa".</p>
<p>-Banco Hipotecario, remitiendo extracto de caja de ahorro sueldos del actor</p>
<p>PERICIA CONTABLE:(fs.77/85)</p>
<p>El perito designado en la causa da cuenta que la demandada llevaba libros en legal forma y efectu&oacute; los aportes y contribuciones correspondientes seg&uacute;n formulario 931 (fs. 79), y practica liquidaci&oacute;n de los conceptos reclamados por el actor.</p>
<p>Siendo impugnada a fs. 87 por la demandada y respondidas las observaciones a fs. 94.</p>
<p>TESTIMONIAL: a continuaci&oacute;n transcribo las anotaciones realizadas a mano alzada y personalmente, de los testimonios rendidos en la Sala de Audiencias.</p>
<p>CORTEZ DAVID ISMAEL:Conozco de nombre al actor. S&iacute; a Tramat SA porque donde yo trabajo hago tareas para Tramat, en la UTE; est&aacute;n El R&aacute;pido, Andesmar, El Ping&uuml;ino, San Mart&iacute;n. Para centralizar el Departamento de Recursos Humanos.</p>
<p>Ingres&eacute; en Andesmar y despu&eacute;s pas&eacute; a la UTE</p>
<p>Tiene conocimiento de alg&uacute;n incidente ocurrido en el taller de la empresa Tramat en el que particip&oacute; el actor.</p>
<p>S&iacute;, tengo conocimiento, porque el jefe del Sr. Rodr&iacute;guez me pas&oacute; por escrito el inconveniente que hab&iacute;a tenido con Rodr&iacute;guez.</p>
<p>Qu&eacute; inconveniente? El inconveniente que surgi&oacute; fue cuando el Sr. Togni, Jefe de Rodr&iacute;guez le pide realizar una tarea como tapicero (esa es la tarea de Rodr&iacute;guez), &eacute;l reacciona insultando a Togni diciendo que no ten&iacute;a por qu&eacute; darle &oacute;rdenes.</p>
<p>Togni est&aacute; en Andesmar el taller hay uno solo trabaja conjuntamente Tramat y Andesmar.</p>
<p>Creo que Tocni es empleado de Andesmar. En ese momento era jefe de la parte est&eacute;tica de los colectivos, la tapicer&iacute;a es una parte est&eacute;tica de los colectivos. El jefe de taller era Hugo Fratti.</p>
<p>Yo no estoy f&iacute;sicamente en el taller.</p>
<p>Los jefes nos elevan por escrito lo que ha sucedido.Recursos Humanos investiga que personas han intervenido en el incidente y si hubo otras personas se pide informes a todas las personas que pudieran haber estado en la discusi&oacute;n.</p>
<p>Por Tramat no recuerdo, ellos recib&iacute;an &oacute;rdenes de los Jefes de Andesmar y Togni del jefe de taller que era Fratti.</p>
<p>Cuando Togni me pasa el informe nosotros averiguamos y de ah&iacute; surge que Rodriguez se dirige muy mal a Togni insult&aacute;ndolo y neg&aacute;ndose a cumplir la orden impartida.</p>
<p>&Eacute;l le dijo que era quien para darle &oacute;rdenes y que se pod&iacute;a ir a la Puta que lo pari&oacute;.</p>
<p>No recuerdo que Rodr&iacute;guez tuviese sanciones anteriores.</p>
<p>Cuando me llegan todos los informes se eleva al Directorio de Andesmar y estos resuelven el despido con justa causa.</p>
<p>La conducta trascendi&oacute; entre el personal de la firma? Solicit&oacute; informe al personal?</p>
<p>S&iacute; cuando ocurri&oacute; trascendi&oacute; lo dijo delante de Casado, otro empleado del taller.</p>
<p>S&iacute; le ped&iacute; informe a Casado y me manifiesta que Rodr&iacute;guez se dirigi&oacute; con mal trato a Togni, le dijo que no era qui&eacute;n para darle &oacute;rdenes y que se fuera a la puta madre que lo pari&oacute;.</p>
<p>Los jefes de Andesmar y Tramat daban &oacute;rdenes? S&iacute;. Los empleados deb&iacute;an acatamiento a los jefes de ambas empresas.</p>
<p>El directorio de Tramat y de Andesmar tiene vinculaci&oacute;n entre s&iacute;.</p>
<p>Se le abon&oacute; la liquidaci&oacute;n final? S&iacute;, fue depositada en su caja de ahorro.</p>
<p>Figura un descuento en recibo de liquidaci&oacute;n final. Es un subsidio que dio el gobierno, a los empleados se le adelant&oacute; dos cuotas de $2000, se reflejaba el descuento y pago. Si se retiraba se le descontaba la cuota anticipada.</p>
<p>En la actualidad cada empresa tiene su taller separado.</p>
<p>Cu&aacute;l es su funci&oacute;n? Jefe de Recursos Humanos.</p>
<p>C&oacute;mo se enter&oacute; de la audiencia? Me lleg&oacute; la citaci&oacute;n a trav&eacute;s de legales que hoy hab&iacute;a citaci&oacute;n.</p>
<p>No recuerdo lo que me contest&oacute; al pedido de informe.</p>
<p>Se hace un legajo de todo lo que va pasando por escrito.</p>
<p>Sabe cu&aacute;l era la orden que le dieron a Rodriguez?Creo que ToGni le pide hacer un trabajo de tapicer&iacute;a en un colectivo que ten&iacute;a que salir a las 17Hs de la terminal, es decir se iba antes del taller. No s&eacute; a qu&eacute; empresa pertenec&iacute;a el colectivo.</p>
<p>En qu&eacute; plazo se hacen las investigaciones? Generalmente al d&iacute;a siguiente se piden los informes, se sigue investigando si hay otras personas, depende si las personas est&aacute;n presentes, Entre 10 y 15 d&iacute;as tarda la investigaci&oacute;n.</p>
<p>TOGNI ROBERTO JOSE:S&iacute; conozco a Rodr&iacute;guez como compa&ntilde;ero de trabajo y empleado en la empresa Tramat.</p>
<p>Tramat y Andesmar trabajaban juntas</p>
<p>Yo trabaj&eacute; para Andesmar, quien figura en como mi empleador en los bonos de sueldo.</p>
<p>Tramat tambi&eacute;n es mi patr&oacute;n.</p>
<p>Cu&aacute;les son sus funciones dentro del taller? Soy Supervisor general de la parte est&eacute;tica, mantenimiento.</p>
<p>Lo est&eacute;tico, mantenimiento, pintura, tapicer&iacute;a carrocer&iacute;a.</p>
<p>Soy supervisor de en carrocer&iacute;a y de lo est&eacute;tico</p>
<p>Todas las empresas, Tramat y Andesmar se atend&iacute;an ah&iacute;.</p>
<p>Rodriguez era ayudante de tapicero. El tapicero es oficial, N&eacute;stor Tello.</p>
<p>Como Jefe estaba yo.</p>
<p>Cu&aacute;l era la jornada de Rodriguez? Rodriguez ten&iacute;a un horario especial, de 9 a 17, y si era muy necesario los domingos. Se le hab&iacute;a dado ese horario para que estudiara.</p>
<p>El horario normal de todos eran turnos, de 6 a 14 y de 14 a 21 o 22 hs., ocho horas diarias.</p>
<p>En el taller hab&iacute;a empleados de Tramat y de Andesmar.</p>
<p>Dentro del taller hab&iacute;a un jefe de taller, yo ten&iacute;a a cargo la parte est&eacute;tica, Hugo Fratti era jefe de taller. No hab&iacute;a otro supervisor de est&eacute;tica.</p>
<p>De quien recib&iacute;a &oacute;rdenes Rodr&iacute;guez? Yo era su superior directo, o de Fratti.</p>
<p>Tuve un episodio, le ped&iacute; que hiciera un trabajo tipo 13 o 13:30 hs. Me contest&oacute; que no sos quien para mandarme, andate a la puta que te pari&oacute; y a Fratti tambi&eacute;n le dijo lo mismo.Pas&oacute; en el medio del taller, en toda la playa y nos dijo un mont&oacute;n de cosas que no lo dejo estudiar. Ten&iacute;a tiempo para hacerlo, no s&eacute; porqu&eacute; s e lo tom&oacute; as&iacute;.</p>
<p>El trabajo lo tuvo que hacer otra persona, hab&iacute;a tres, todos saben hacer de todo.</p>
<p>Los oficiales ten&iacute;an su especialidad y los ayudantes ten&iacute;an que colaborar en todo.</p>
<p>Actualmente no est&aacute;n junto los talleres</p>
<p>Estaba Tello oficial, el actor y otro pibe que no recuerda el nombre.</p>
<p>Yo no tuve con &eacute;l nunca ning&uacute;n inconveniente ese d&iacute;a tuvo una reacci&oacute;n inexplicable.</p>
<p>Era controvertido con los compa&ntilde;eros, por ah&iacute; lo tomaban bien y por ah&iacute; no.</p>
<p>Jarry le dec&iacute;a de apodo, por ah&iacute; no lo tomaba bien.</p>
<p>&Eacute;l era un aprendiz, que cumpl&iacute;a con lo que se le mandaba, los ayudantes se encargaban de cosas chicas, como ayudante era entre regular y bien.</p>
<p>Tello oficial tapicero, Fratti Jefe de Taller y yo, &eacute;ramos los que le pod&iacute;amos dar &oacute;rdenes a Rodr&iacute;guez.</p>
<p>No s&eacute; qu&eacute; hizo Rodr&iacute;guez despu&eacute;s, si se fue o se qued&oacute; ordenando las herramientas.</p>
<p>1) Indemnizaci&oacute;n por Despido, por Omisi&oacute;n de Preaviso y por integraci&oacute;n del mes de despido.</p>
<p>Me abocar&eacute; ahora al reclamo indemnizatorio formulado por el accionante y emergente de la ruptura de la relaci&oacute;n laboral que, en el caso ha quedado configurado por decisi&oacute;n del demandado comunicada por Acta Notarial Extraprotocolar obrante a fs. 33/34 fechada el 10/07/2014, cuyo texto fuera transcripto al detallar la prueba instrumental.</p>
<p>Acta que fue precedida de un proceso de investigaci&oacute;n realizado en el seno de la empresa mediante pedidos de informes que fueron detallados al referirme a la prueba instrumental.</p>
<p>Dicha Acta Extraprotocolar fue contestada por el actor mediante despacho postal que fuera incorporado por oficio del Correo Oficial a fs. 58/59 por el cual expresa "Rechazo causal despido invocada por improcedente, falaz y maliciosa.Niego los motivos invocados justificativos de la extinci&oacute;n laboral por justa causa."</p>
<p>En primer lugar considero oportuno efectuar algunas precisiones relativas al despido; el art. 242 de la L.C.T. autoriza a una de las partes a denunciar el contrato en caso de inobservancia por parte de la otra de las obligaciones resultantes de la relaci&oacute;n laboral que configuren injuria y que por su gravedad no consientan la prosecuci&oacute;n de la relaci&oacute;n.</p>
<p>La carga procesal ineludible de acompa&ntilde;ar los elementos de prueba que acrediten la existencia de la causal de la conducta injuriosa que imputa y que permita formar en la convicci&oacute;n el juzgador la entidad suficiente para adoptar la medida extrema, pesa sobre la parte que la invoca (art. 179 C.P.C. y art. 108 CPL).</p>
<p>Siendo el empleador el que da por finiquitada la relaci&oacute;n laboral, cae en cabeza de &eacute;ste la prueba de la injuria suficientemente gravosa que amerite el distracto.</p>
<p>Asimismo, debo se&ntilde;alar que las causas del distracto motivado deben ser identificadas en el acto de la denuncia so pena de tornar el despido ad nutum, ello en raz&oacute;n de verse comprometido el principio constitucional de defensa en juicio y por elementales razones de buena fe. En el sub lite, el empleador ha manifestado la causal del despido, conforme queda acreditado con el Acta Extraprotocolar labrada por Notaria P&uacute;blica, obrante en la causa a fs. 33/34.</p>
<p>El acto jur&iacute;dico disolutorio est&aacute; rodeado de formalidades en raz&oacute;n de la trascendencia que individualmente tiene el trabajo para el hombre, derecho natural esencial amparado por nuestra Constituci&oacute;n Nacional (art.14 bis).</p>
<p>Por ello la LCT exige la forma escrita para los actos jur&iacute;dicos como consecuencia de los cuales se extinguir&aacute; la relaci&oacute;n de trabajo, limit&aacute;ndose de este modo la comisi&oacute;n de fraudes como resultado del cual el trabajador perder&aacute; su derecho indemnizatorio.</p>
<p>En el caso, el demandado ha dado cumplimiento con la formalidad impuesta por la citada normativa.</p>
<p>Ahora bien, la jurisprudencia ha caracterizado la injuria como todo acto, acci&oacute;n u omisi&oacute;n realizada sin derecho, en que puede incurrir tanto el trabajador como el empleador, que importe un da&ntilde;o, menoscabo o perjuicio a la seguridad, honor e intereses de una de las partes.</p>
<p>A su vez, para que la injuria constituya justa causa de despido debe asumir una magnitud suficiente como para desplazar del primer plano al principio de conservaci&oacute;n del contrato que consagra el art.10 L.C.T.</p>
<p>El apartado II del art. 242, expresa que la valoraci&oacute;n de la injuria corresponde hacerla a los Jueces en forma prudencial.</p>
<p>Se ha sostenido en criterio que comparto, que el despido disciplinario, tiene car&aacute;cter punitorio y como tal, es la m&aacute;xima sanci&oacute;n, por ello doctrina y jurisprudencia acuerdan en que la graduaci&oacute;n de la sanci&oacute;n debe realizarse mediante la aplicaci&oacute;n de criterios de proporcionalidad, contemporaneidad y gravedad, valorados en relaci&oacute;n con el caso concreto (car&aacute;cter de la relaci&oacute;n, modalidades y circunstancias personales de cada caso).</p>
<p>En cuanto al ejercicio del poder disciplinario, en materia laboral, rigen principios que son comunes al Derecho Penal, tales como el de non bis in idem (no aplicar dos sanciones por el mismo hecho), el de proporcionalidad entre la falta y la sanci&oacute;n, la regla nulla poe na sine culpa y el requisito del acto exterior como presupuesto de punici&oacute;n.</p>
<p>El empleador, en tanto titular del poder de organizaci&oacute;n y direcci&oacute;n, requiere que se le otorguen las facultades de hacer efectivas esas potestades en el marco de la funcionalidad.</p>
<p>Es por ello que no son los motivos personales, prejuicios, sospechas los que pueden fundar la ruptura justificada sino una causa objetiva ocurridaen el &aacute;mbito del contrato de trabajo.</p>
<p>Resulta razonable entonces, que la sanci&oacute;n se grad&uacute;e, entre otras pautas, en funci&oacute;n de: la antig&uuml;edad, los antecedentes del trabajador, la perturbaci&oacute;n del servicio, el perjuicio ocasionado, la jerarqu&iacute;a alcanzada, por mencionar algunas pautas a tener en cuenta.</p>
<p>Ahora bien, siendo el despido la m&aacute;xima sanci&oacute;n, la gravedad de la falta debe ser de tal magnitud que impida la continuaci&oacute;n de la relaci&oacute;n laboral. En otras palabras, el acto u omisi&oacute;n que genera injuria debe revestir suficiente entidad que no deje duda en el &aacute;nimo del juzgador, que se est&aacute; en presencia de una falta realmente grave, suficiente para desplazar del primer plano el principio de conservaci&oacute;n del contrato que consagra el art. 10 LCT.</p>
<p>Ello no obsta a que si la falta tiene gravedad suficiente, la ausencia de antecedentes no justifique el despido ( Sup. Corte Bs. As., L. 55080, sent. del 25/10/1994, "Garc&iacute;a, Ricardo A. v. Gonz&aacute;lez, Antonio C. s/ indemnizaci&oacute;n por despido, diferencia de sueldos", AyS 1994-IV-81, ED 163-418; L. 74709, sent. del 18/9/2002, "Marchen, H&eacute;ctor H. v. Banco Credicoop Cooperativo Ltdo. s/ indem. por despido"; L. 73679, sent. del 27/2/2002, "Fern&aacute;ndez, Juan Carlos v. Telef&oacute;nica de Argentina S.A. s/ indemnizaci&oacute;n despido").</p>
<p>Pues si el hecho que determina la injuria tiene una gravedad cualitativa suficiente para tornar por s&iacute; solo imposible la prosecuci&oacute;n del contrato, la falta de antecedentes deviene irrelevante para restarle virtualidad extintiva ( Sup. Corte Bs. As., L. 86069, sent. del 25/4/2007, "S&aacute;nchez, Adolfo v. The Dial Corporation Argentina S.A.s/ despido").</p>
<p>Asimismo, el despido, cuando se utiliza como sanci&oacute;n disciplinaria, debe guardar relaci&oacute;n de contemporaneidad con la falta o incumplimiento que se dirige a sancionar.</p>
<p>Si se requiriese una investigaci&oacute;n para determinar la injuria, una vez cerrada la misma se debe notificar de su resultado al trabajador y consecuentemente el despido.</p>
<p>Si bien es cierto que el despido, cuando se utiliza como sanci&oacute;n disciplinaria, debe guardar una relaci&oacute;n de contemporaneidad con la falta o incumplimiento que se dirige a sancionar, desde que la valoraci&oacute;n de la injuria que justifica una medida de semejante entidad debe realizarse teniendo en cuenta los par&aacute;metros de causalidad, proporcionalidad y oportunidad, no lo es menos que el recaudo de inmediatez entre los hechos invocados para la cesant&iacute;a y el acto rescisorio debe ponderarse de conformidad con las circunstancias particulares del caso.</p>
<p>En el caso, advierto que el incumplimiento denunciado y que motiv&oacute; el despido, fue objeto de una investigaci&oacute;n llevada a cabo por la empleadora, a trav&eacute;s de pedidos de informes a los involucrados (el actor y sus dos superiores: Fratti y Togni) y al testigo presencial Sr. Casado (fs. 40), los que valorados conjuntamente con los testimonios rendidos, han dado cuenta de la efectiva ocurrencia de los hechos imputados al actor.</p>
<p>En este punto, considero oportuno decir que los testimonios rendidos resultan convincentes, claros y consistentes, adem&aacute;s de cre&iacute;bles porque dieron suficiente raz&oacute;n de sus dichos por haberles constado personalmente como testigos presenciales.</p>
<p>Por ello estimo que los testimonios rendidos ante el Tribunal y que no fueran objeto de tacha ni objeci&oacute;n por parte del actor, tienen suficiente fuerza convictiva y brinda el grado de certeza necesaria, para constituir respaldo f&aacute;ctico eficaz a los fines de desentra&ntilde;ar la verdad real en la presente causa.</p>
<p>Advierto que el actor ha reconocido en su escrito de demanda que deb&iacute;a obediencia a sus jefes directos Fratti y Togni.</p>
<p>Entiendo que basta la comprobaci&oacute;n de un solo hecho de entidad para justificar la decisi&oacute;n rupturista.En este sentido, advierto que el comportamiento desplegado debidamente acreditado del actor, resulta contrario a derecho y a la conducta esperable de un buen y fiel trabajador.</p>
<p>En efecto, el actor se encontraba obligado a todos aquellos comportamientos propios de su tarea como ayudante carrocero (entre las que se encontraba las inherentes a la tapicer&iacute;a), debiendo prestar su servicio con dedicaci&oacute;n (art 84 LCT), en un marco de respeto, colaboraci&oacute;n y solidaridad (art. 62 LCT). Especialmente cuando el empleador a trav&eacute;s de sus representantes (en el caso los Sres. Fratti y Togni), en ejercicio de sus facultades de organizaci&oacute;n del trabajo y direcci&oacute;n, en atenci&oacute;n a las necesidades y exigencias de la producci&oacute;n (ver informe de los Sres. Togni de fs. 39 y Casado de fs. 40, as&iacute; como testimonios rendidos), le imparte una orden precisa (art. 64 y 65 LCT), que se encuentra obligado a observar (art. 86 LCT).</p>
<p>Este comportamiento esperable del trabajador, hace tambi&eacute;n a su obligaci&oacute;n de cumplimiento de los deberes de buena fe y de fidelidad.</p>
<p>En tal sentido, advierto que ni siquiera la libertad de expresar sus opiniones ideol&oacute;gicas o de g&eacute;nero en sus lugares de trabajo que la Ley le reconoce al trabajador (art. 73 LCT), debe interferir en el normal desarrollo de sus tareas, las que se encuentra obligado a cumplir con dedicaci&oacute;n.</p>
<p>La obligaci&oacute;n del empleador de guardar el debido respeto a la dignidad del trabajador excluyendo toda forma de abuso del derecho, tiene su correlato en una igual obligaci&oacute;n del trabajador respecto a su empleador o superiores jer&aacute;rquicos (art. 68 LCT).</p>
<p>Entiendo que en el caso, el trabajador incurri&oacute; en un incumplimiento concreto y grave al analizarlo en el contexto de las tareas que desarrollaba y de las consideraciones que los mismos jefes Fratti y Togni le hab&iacute;an tenido, al autorizarle un horario/jornada, que le permitiese estudiar (ver escrito de demanda fs.5 p&aacute;rrafo tercero).</p>
<p>Por lo que resulta razonable la determinaci&oacute;n rupturista del empleador, por tratarse de incumplimientos (negarse a cumplir una orden expresa, desconocer la autoridad de sus superiores e insultarlos), que el empleador no pod&iacute;a tolerar, ni consentir la continuidad del v&iacute;nculo, ya que la conducta del trabajador no s&oacute;lo es reprochable en s&iacute; misma, sino que abre el interrogante respecto a su desempe&ntilde;o para el futuro.</p>
<p>En el caso, considero que las expectativas acerca de una conducta leal y dedicada, acorde con los deberes de respeto, colaboraci&oacute;n y solidaridad, creadas con el devenir del v&iacute;nculo y las consideraciones tenidas para facilitarle/posibilitarle estudiar, se vieron frustradas a ra&iacute;z de un hecho que razonablemente lleva a la convicci&oacute;n de que el trabajador ya no es confiable, ya que podr&iacute;a configurarse la reiteraci&oacute;n de conductas similares.</p>
<p>He considerado asimismo en el caso, que el actor no ha logrado acreditar de modo alguno las imputaciones vertidas en contra de sus superiores, respecto al hostigamiento o falta de respeto de las que se dijo v&iacute;ctima, como tampoco de haber sufrido presiones m&aacute;s all&aacute; de las propias de cualquier trabajo.</p>
<p>En conclusi&oacute;n, entiendo que en el caso, se est&aacute; frente a una causal de despido justificada, habiendo quedado probada la razonabilidad de la decisi&oacute;n rupturista adoptada por la demandada, ajust&aacute;ndose a las previsiones dispuestas por el art. 242 de la L.C.T., correspondiendo en consecuencia, al rechazo de los rubros indemnizatorios (art. 232, 232 y 245 de la LCT) reclamados en la liquidaci&oacute;n obrante a fs. 6, calcul&aacute;ndose al s&oacute;lo efecto de las costas en la suma de $84.113,99.</p>
<p>2) Vacaciones no gozadas proporcionales (art. 156 LCT). Atendiendo la fecha del despido, las mismas deben ser abonadas en virtud de lo dispuesto por el art. 156 de la LCT. Ahora bien, conforme las constancias de autos (recibos de fs. 17 y 31, detalle de transferencia a la caja de ahorro del actor de fs. 32 e informe del Bco. Hipotecario de fs.107/117), surge que al actor se le abon&oacute; este concepto, por lo que corresponde se rechace este concepto en la suma de $4.786,98calculado al s&oacute;lo efecto de las costas.</p>
<p>3) SAC s/preaviso, SAC s/ integraci&oacute;n mes de despido, SAC s/indemnizaci&oacute;n por antig&uuml;edad y SAC s/Vacaciones proporcionales (art. 156 LCT)</p>
<p>En primer lugar, decir que atento el resultado negativo de los conceptos indemnizatorios referidos en el rubro, corresponde el rechazo del reclamo.</p>
<p>No obstante, considero oportuno aclarar conforme criterio sostenido y reiterado por este Tribunal, que la L.C.T. determina la naturaleza jur&iacute;dica del sueldo anual complementario, consider&aacute;ndolo como "retribuci&oacute;n" (art&iacute;culo 103) que percibe el trabajador como consecuencia del contrato de trabajo e impuesto al empleador a t&iacute;tulo oneroso.</p>
<p>Es criterio del Tribunal, que el sueldo anual complementario es un salario complementario diferido en virtud de los per&iacute;odos en los que la ley fija su pago, que debe cumplimentarse en determinadas &eacute;pocas del a&ntilde;o y que se gana en la medida del salario principal.</p>
<p>En efecto, siendo que el aguinaldo es la doceava parte del salario, no puede aplicarse sobre la indemnizaci&oacute;n por antig&uuml;edad, que como su nombre lo indica, es la reparaci&oacute;n/resarcimiento pecuniario por el despido injustificado, tampoco sobre el preaviso que no tiene naturaleza salarial, sino indemnizatoria como sanci&oacute;n por omitir la comunicaci&oacute;n en forma fehaciente de la voluntad rescisoria y finalmente, tampoco corresponde aplicar el SAC sobre la integraci&oacute;n del mes de despido, por cuanto no tiene car&aacute;cter remunerativo sino que tambi&eacute;n es una sanci&oacute;n en reparaci&oacute;n por haber dispuesto la extinci&oacute;n del contrato de trabajo sin preaviso y en fecha que no coincide con el &uacute;ltimo d&iacute;a del mes, resarciendo justamente con una suma igual a los salarios por los d&iacute;as faltantes hasta el &uacute;ltimo d&iacute;a del mes en que se produce el despido injustificado del contrato de trabajo.</p>
<p>Similares conceptos corresponden realizar con respecto al aguinaldo sobre indemnizaci&oacute;n por vacaciones no gozadas pues su naturaleza no es salarial.</p>
<p>Por lo expuesto corresponderechazar el reclamo de aguinaldo sobre indemnizaciones por antig&uuml;edad, preaviso, integraci&oacute;n y sobre vacaciones, en la suma de $7.408,42, calculado al s&oacute;lo efecto de las costas.</p>
<p>4) art. 2 de la Ley 25323.</p>
<p>La norma legal, en su art&iacute;culo 2&deg;, sanciona al empleador fehacientemente intimado por el trabajador al pago de las indemnizaciones previstas en los arts. 232, 233 y 245 de la L.C.T., y que lo obligare a iniciar acciones judiciales tendientes a su cobro, con un incremento del 50% de sus respectivos montos.</p>
<p>Pero cuando, como en el caso, el trabajador fue despedido con justa causa, obsta la procedencia de su pretensi&oacute;n ya que las disposiciones previstas en la norma alcanzan a las partidas indemnizatorias citadas (arts. 232, 233 y 245 de la L.C.T.), las que resultan inexistentes en el modo en que concluy&oacute; en este caso el contrato de trabajo.</p>
<p>En consecuencia, atento la improcedencia de la indemnizaci&oacute;n por despido, por omisi&oacute;n de preaviso e integraci&oacute;n del mes de despido, que reclama el actor, de igual modo corresponde rechazar la multa por falta de pago de estos conceptos que no le asist&iacute;a derecho al actor percibir. Calcul&aacute;ndose al s&oacute;lo efecto de las costas el monto del rechazo en la suma de $38.466,76.</p>
<p>Por todo lo expuesto, corresponde RECHAZAR LA DEMANDA en la suma de PESOS CIENTO TREINTA Y CUATRO MIL SETECIENTOS SETENTA Y SEIS CON 15/100 ($134.776,15), calculado al solo efecto de las costas. ASI VOTO.</p>
<p>SOBRE LA TERCERA CUESTION LA DRA. ELCIRA GEORGINA DE LA ROZA DIJO:</p>
<p>Los intereses legales.</p>
<p>Con fecha 28/05/2009 en la causa n&deg; 93.319, caratulada "AGUIRRE HUMBERTO POR S&Iacute; Y POR SU HIJO MENOR EN J. 146.708/39.618 AGUIRRE HUMBERTO C/OSEP P/EJEC. SENTENCIA S/ INC. CAS.", el Superior Tribunal de Justicia Provincial convoc&oacute; a nuevo Plenario a los efectos de "verificar los resultados de los plenarios relacionados a la constitucionalidad o no de las leyes provinciales y que regulan intereses y tasas aplicables", resolviendo:1) La Ley 7198 ha devenido en inconstitucional atento que la tasa pasiva que la misma fija no cumple con la funci&oacute;n resarcitoria que deben tener los intereses moratorios. 2) Corresponde aplicar la tasa activa cartera general nominal anual vencida a treinta d&iacute;as del Banco de la Naci&oacute;n Argentina (T.N.A.); 3) Los jueces tienen la obligaci&oacute;n de verificar si en cada caso en concreto la tasa activa que ordenen aplicar resulta razonable y conlleva un resarcimiento leg&iacute;timo y justo y 4) La tasa de inter&eacute;s fijada debe aplicarse a partir del dictado del presente plenario, lo que no impide que, en cada caso particular, se verifique si en concreto la tasa pasiva resultaba inconstitucional, pudiendo el sentenciante as&iacute; declararlo.</p>
<p>Por lo expuesto, corresponde declarar la inconstitucionalidad de la Ley 7198, modificada por Ley 7358.</p>
<p>Ahora bien, el d&iacute;a 30 de octubre de 2017, se dicta el fallo Plenario convocado por la Sala Segunda de la Excma. Suprema Corte de Justicia, en la causa N&deg; 13-00845768-3/1, caratulada: "CITIBANK N.A. EN J: 28.144 "LENCINAS, MARIANO C/ CITIBANK N.A. P/ DESPIDO" P/ REC.EXT.DE INSCONSTIT-CASACI&Oacute;N" <a href="http://ar.microjuris.com/getContent?reference=MJJ108007" class="standard"><img src="http://ar.microjuris.com/img/icon/icon_text.gif" width="15" height="15" border="0"></a>, que modific&oacute; su doctrina fijada en el Plenario "Aguirre" sobre intereses moratorios para litigios tramitados en la Provincia, disponiendo que a partir de su dictado corresponde aplicar la tasa para la l&iacute;nea de pr&eacute;stamos personales del Banco de la Naci&oacute;n Argentina, denominados "Libre Destino" a 36 meses.</p>
<p>Asimismo, confirma el criterio de reconocer a los jueces la facultad de analizar en cada caso concreto la equidad y justicia de la tasa de inter&eacute;s a aplicar e impone la "obligaci&oacute;n de verificar si la tasa establecida debe ser reducida conforme a las circunstancias acreditadas en cada caso".</p>
<p>Doctrina del fallo Plenario que resulta obligatoria aseg&uacute;n lo dispone el art. 149 del CPC.</p>
<p>Por &uacute;ltimo, a partir del d&iacute;a 02 de enero de 2018 resulta de aplicaci&oacute;n la ley provincial n&deg; 9041, que conforme lo dispone en su art.1&deg;, tiene por objeto establecer la tasa de inter&eacute;s moratorio para las obligaciones de dar dinero "a falta de acuerdo entre las partes o ausencia de otra ley especial aplicable al caso", equivalente a la evoluci&oacute;n de la serie de la Unidad de Valor Adquisitivo (U.V.A.) que publica el Banco Central de la Rep&uacute;blica Argentina.</p>
<p>Y coincidentemente con lo resuelto por los fallos plenarios citados, reconoce en el art. 2&deg; la facultad "de oficio" de los jueces de graduar el acrecentamiento de la tasa atendiendo a circunstancias de cada caso, por decisi&oacute;n fundada en hechos y derecho.</p>
<p>Por ello, a tenor de lo precedentemente expuesto y atendiendo las constancias de la causa, las consideraciones y conclusiones arribadas al tratar la Segunda Cuesti&oacute;n y en raz&oacute;n del resultado perdidoso del litigio, considero que debe aplicarse la Tasa Activa cartera general nominal anual vencida a treinta d&iacute;as del Banco de la Naci&oacute;n Argentina (T.N.A.) desde la fecha del de spido 10/07/2014 hasta el 29/10/2017. A partir del 30/10/2017 hasta el 01/01/2018 corresponde aplicar la tasa para la l&iacute;nea de pr&eacute;stamos personales del Banco de la Naci&oacute;n Argentina, denominados "Libre Destino" a 36 meses conforme lo dispone el Plenario CITIBANK N.A. y, a partir del 02/01/2018 (fecha de publicaci&oacute;n en el Bolet&iacute;n Oficial -art.4&deg; Ley 9041-) se aplicar&aacute; la tasa que dispone la Ley Provincial N&deg;9041 art. 1&deg;, es decir, la tasa equivalente a la evoluci&oacute;n de la serie de la Unidad de Valor Adquisitivo (U.V.A.) que publica el Banco Central de la Rep&uacute;blica Argentina hasta su efectivo pago.</p>
<p>Atento las constancias de la causa, entiendo que no corresponde acrecentar la tasa (arts. 1&deg; y 2&deg; Ley 9041).</p>
<p>Las costas del proceso.</p>
<p>La imposici&oacute;n de costas, encuentra su tratamiento normativo, en nuestros c&oacute;digos de rito en los art&iacute;culos 31 del C.P.L. y arts. 35 a 38 del C.P.C.-de aplicaci&oacute;n supletoria en el proceso laboral en virtud de lo dispuesto por el art&iacute;culo 108 del CPL.</p>
<p>Dichas normas consagran, como principio general, el chiovendano de la derrota, por el cual, la parte que resulta vencida en la incidencia, debe soportar las costas de la misma.</p>
<p>En consecuencia, las costas por lo que se rechaza la demanda son a cargo del actor.</p>
<p>Asimismo, por aplicaci&oacute;n del art. 277 de la LCT, concluyo que la responsabilidad por el pago de las costas, incluidos los honorarios de todos los profesionales intervinientes y correspondientes a esta instancia, no podr&aacute;n exceder del 25% del monto de la sentencia. ASI VOTO.</p>
<p>Con lo que se da por terminado el acto, pasando a dictar sentencia, la que a continuaci&oacute;n se inserta.</p>
<p>MENDOZA, 02 de Julio de 2.018.</p>
<p>Y VISTOS: Esta Sala Unipersonal de la Primera C&aacute;mara del Trabajo</p>
<p>RESUELVE :</p>
<p>I.- Declarar para este caso concreto la inconstitucionalidad de la ley N&deg;7198, conforme lo resuelto en la Tercera cuesti&oacute;n.</p>
<p>II.- RECHAZAR EN TODAS SUS PARTES LA DEMANDA entablada por el actor DAVID JAVIER RODRIGUEZ contra la demandada TRAMAT S.A. por los conceptos de Indemnizaci&oacute;n por antig&uuml;edad, preaviso, integraci&oacute;n del mes de despido, vacaciones (art. 156 LCT) y multa art. 2 de la Ley 25323; en la suma de PESOS CIENTO TREINTA Y CUATRO MIL SETECIENTOS SETENTA Y SEIS CON 15/100 ($134.776,15), calculada al solo efecto de las costas, m&aacute;s los intereses legales y COSTAS A CARGO DEL ACTOR, conforme lo resuelto en la Tercera Cuesti&oacute;n.</p>
<p>IV.- Firme que sea la sentencia, pase a Contadur&iacute;a de C&aacute;maras a fin que se practique liquidaci&oacute;n y regulaci&oacute;n de honorarios de los profesionales intervinientes para su oportunidad, de conformidad con lo dispuesto por el art. 277 de la LCT.</p>
<p>V.- Emplazar en costas al accionante para que dentro del t&eacute;rmino de DIEZ DIAS de quedar firme la presente sentencia, abone los aportes correspondientes a DERECHO FIJO y APORTES LEY 5059, bajo apercibimiento de ley.</p>
<p>VI.- Notif&iacute;quese a la Direcci&oacute;n General de Rentas de la Provincia, Colegio de Abogados y Caja Forense.</p>
<p>REGISTRESE, NOTIFIQUESE Y CUMPLASE.</p>
<p>Firmado:</p>
<p>DRA. ELCIRA GEORGINA DE LA ROZA</p>
<p>Camarista</p>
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
