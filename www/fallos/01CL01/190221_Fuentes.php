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
	<div class="expediente">Fuentes Crisitian Roberto c/ Establecimiento Vitivin&iacute;colas Escorihuela S.A. s/ despido </div>
	<div class="fecha">21/02/2019</div>
	<div class="tribunal">Primera C&aacute;mara del Trabajo , Mendoza </div>
		
	<div id="ediOrigen">	
<!-- MICROJURIS-->	  
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-117345-AR | MJJ117345 | MJJ117345 </span></p>
			<p class="azul">BUENA FE - RECHAZO DE LA DEMANDA - CONTRATO DE TRABAJO - DESPIDO CON CAUSA - INJURIA LABORAL - P&Eacute;RDIDA DE CONFIANZA</p>
			<p>La p&eacute;rdida de confianza no constituye una causal aut&oacute;noma de extinci&oacute;n justificada del contrato de trabajo, sino que debe sustentarse necesariamente en hechos o actos del trabajador que demuestren, objetivamente, su falta de honestidad y la ruptura del principio de buena fe que de primar en todo v&iacute;nculo laboral.</p>
			
			
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Debe rechazarse la demanda por despido deducida, pues el empleador fund&oacute; la p&eacute;rdida de confianza en la presentaci&oacute;n de un certificado adulterado, circunstancia probada en la causa y lo suficientemente grave como para ver afectada la confianza del patr&oacute;n en su dependiente. </p>
				<p>2.-La p&eacute;rdida de confianza en el trabajador es un factor subjetivo que justifica la ruptura del contrato si deriva de un hecho objetivo incompatible con los principios de buena fe que deben primar en todo v&iacute;nculo laboral.<br>
				</p>
			</div>
	  </div>	<!--microjuris-->	
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Fallo</b></p>
<p>En la Ciudad de Mendoza a los veinti&uacute;n d&iacute;as del mes de febrero del dos mil diecinueve se constituye esta Sala Unipersonal de la Primera C&aacute;mara del Trabajo (ley 7062), a cargo de su titular el Dr. Alfredo Milutin, Juez de C&aacute;mara, a fin de dictar sentencia en autos n&deg;155514, caratulados "Fuentes Cristi&aacute;n Roberto c/ Establecimientos Vitivin&iacute;colas Escorihuela SA, p/ despido", de los cuales: </p>
<p> Resulta: </p>
<p>Que a fs. 12 comparece el Sr. Fuentes Cristian Roberto, por intermedio de apoderado, e interpone formal demanda contra Establecimientos Vitivin&iacute;colas Escorihuela SA por el cobro de la suma de $258.538,78 o lo que en m&aacute;s o en menos surja de la prueba a sustanciarse en autos, con m&aacute;s sus intereses y costas, en concepto de indemnizaciones por omisi&oacute;n de preaviso y antig&uuml;edad, retenci&oacute;n y sanci&oacute;n del art. 2 de la ley 25323. </p>
<p>Refiere que su mandante ingres&oacute; a trabajar para la demandada el 26 de marzo de 2008, cumpliendo funciones de operario especializado, con una jornada de lunes a viernes de 7 a 15.40 horas. Que durante el tiempo de la relaci&oacute;n, el trabajador no fue sancionado. Que el d&iacute;a 26 de agosto de 2015 fue despedido mediante CD invoc&aacute;ndose un justificativo para ello. Que para esa fecha el trabajador sufri&oacute; un cuadro de arritmia cardiaca e hipertensi&oacute;n arterial, llev&aacute;ndolo a no presentarse a trabajar y dirigirse al Hospital Parosien, donde fue derivado a OSPAV y a la Cl&iacute;nica Amano. Que se desvanece en la cl&iacute;nica, siendo internado hasta el d&iacute;a siguiente. Que presenta un certificado m&eacute;dico en el trabajo, justificando la ausencia. Que se le imputa la adulteraci&oacute;n de dicho certificado por el agregado de las siglas IAM. Que el actor no sabe leer, ni escribir, por lo que su cliente jam&aacute;s pudo adulterar dicho instrumento. Que efectivamente su mandante fue internado por un cuadro de IAM, requiriendo cuidados especiales. Que su mandante rechaz&oacute; la causal de despido mediante TCL. Que se le descontaron $7.500 como anticipo, cuando solo deb&iacute;a $1.000.Liquida reclamo y ofrece prueba. </p>
<p>Corrido el traslado de ley, comparece Establecimientos Vitivin&iacute;cola Escorihuela SA por intermedio de apoderado y contesta demanda solicitando su rechazo con costas. Formula negativa gen&eacute;rica y espec&iacute;fica de los hechos constitutivos de la demanda. </p>
<p>Se&ntilde;ala que el actor incumpli&oacute; continuamente con su trabajo, lo que es demostrado con las continuas sanciones que le fueron impuestas. Que el despido tuvo lugar por la adulteraci&oacute;n de un certificado m&eacute;dico emitido por el Dr. Carmona, donde figuraba una licencia por siete d&iacute;as por cervicobraquialgia en el que se le agregan las siglas IAM. Que la esposa del actor se comunic&oacute; telef&oacute;nicamente con la empresa, informando que su marido hab&iacute;a sufrido un infarto de miocardio y que necesitaba un adelanto de sueldo. Que frente a ello, su mandante env&iacute;a a su m&eacute;dico laboral, quien al contactarse con el Dr. Carmona &eacute;ste le reconoce que el instrumento hab&iacute;a sido adulterado. Que esta conducta provoca la p&eacute;rdida de confianza fundante del despido, puesto que el actor no hab&iacute;a sufrido un infarto sino cervicobraquialgia y la entrega de un certificado adulterado. </p>
<p>Ofrece prueba y funda en derecho. </p>
<p>A fs. 35 el actor contesta el traslado del art. 47 del CPL, ratifica los t&eacute;rminos de su demanda y rechaza los de la contestaci&oacute;n, solicita sustanciaci&oacute;n. </p>
<p>A fs. 38 el Tribunal dicta el auto de sustanciaci&oacute;n de la causa. </p>
<p>A fs. 50 el Correo Argentino remite copias certificadas de las misivas remitidas entre las partes. </p>
<p>A fs. 66 se incorpora el informe remitido por el Hospital Parosien. </p>
<p>A fs. 69 es agregado el oficio respondido por OSPAV. </p>
<p>A fs. 81 rinde su informe la Sra. Perita Contadora. </p>
<p>A fs. 88 responde el oficio la Cl&iacute;nica Amano. </p>
<p>A fs. 126 se celebra la audiencia de vista de causa, se rinde la confesional del actor, declaran los testigos de las partes, alegan. </p>
<p>A fs. 128 se llaman autos para SENTENCIA. </p>
<p>Se tratan las siguientes cuestiones a resolver por ante esta Sala Unipersonal del Tribunal </p>
<p>Primera cuesti&oacute;n: Existencia del contrato de trabajo. </p>
<p>Segunda cuesti&oacute;n: Despido, causa.Procedencia de los rubros reclamados. </p>
<p>Tercera cuesti&oacute;n: Intereses y costas. </p>
<p>Considerando: </p>
<p>A la primera cuesti&oacute;n el Dr. Alfredo Milutin dijo: </p>
<p>Que el actor funda su reclamo en la existencia de un contrato de trabajo con Establecimientos Vitivin&iacute;colas Escorihuela SA, iniciado el 26 de marzo de 2008, como obrero especializado de vi&ntilde;a, con una jornada de 7 a 15.40 horas, de lunes a viernes. La demandada reconoce expresamente todos estos extremos, no encontr&aacute;ndose discutida la relaci&oacute;n laboral de manera alguna. </p>
<p>Por lo expuesto, es mi convicci&oacute;n que entre Establecimientos Vitivin&iacute;colas Escorihuela SA y el Sr. Fuentes Cristian Roberto existi&oacute; un contrato de trabajo, iniciado el 26 de marzo de 2008, como obrero especializado de vi&ntilde;a, quedando el contrato regido por la LCT. As&iacute; voto. </p>
<p>A la segunda cuesti&oacute;n el Dr. Alfredo Milutin dijo: </p>
<p>Que el actor reclama los siguientes rubros integrativos de su liquidaci&oacute;n: indemnizaciones por omisi&oacute;n de preaviso y antig&uuml;edad, y la sanci&oacute;n del art. 2 de la ley 25323, retenci&oacute;n de $6.500. </p>
<p>1.- Anticipo, reclamo por retenci&oacute;n de $6.500. </p>
<p>La pericia Contable de fs.81 no fue observada, ni impugnada por las partes, en ella se informa que la demandada lleva libros en legal forma, que existieron anticipos de sueldo firmados por el actor. Entre los adelantos figura uno por $7.500 en agosto de 2015 resultando ajustada a derecho (art. 130 de la LCT) la liquidaci&oacute;n final confeccionada y pagada por la parte demandada. Por lo tanto, el reclamo formulado por el actor reclamando la suma de $6.500 es rechazado. </p>
<p>A su vez, debe aclararse que no se trata de una retenci&oacute;n, sino de un anticipo de sueldo. </p>
<p>2.- Indemnizaciones por antig&uuml;edad y omisi&oacute;n de preaviso, y multa del art. 2 de la ley 25323. </p>
<p>Los rubros reclamados por el actor dependen de la existencia o no de la causal de despido invocada por la demandada. En virtud de ello, paso a transcribir la misiva notificando la extinci&oacute;n del contrato: </p>
<p>"habiendo tomado conocimiento que el certificado m&eacute;dico por Ud.presentado de fecha 22 de agosto de 2015 se encuentra adulterado en su diagn&oacute;stico (IAM) situaci&oacute;n que fue corroborada con su m&eacute;dico tratante el Dr. Maximiliano Carmona, el m&eacute;dico laboral Dr. Gustavo Distante, dada la gravedad del hecho y p&eacute;rdida de confianza que ello conlleva le notificamos de la relaci&oacute;n laboral." </p>
<p>El art. 242 de la LCT faculta a los Jueces para evaluar las causas del despido y establece las pautas que "prudencialmente" deber&aacute;n tener en consideraci&oacute;n, esto es, "el car&aacute;cter de las relaciones que resultan de un contrato de trabajo" y "las modalidades y circunstancias personales en cada caso". A los aspectos generales de la relaci&oacute;n laboral tenidos en cuenta para la valoraci&oacute;n de la injuria, debe agreg&aacute;rsele el principio de buena fe, consagrado en los arts. 62 y 63 de la LCT, de manera que dicha valoraci&oacute;n no queda, por raz&oacute;n de su generalidad, librada a la actividad discrecional del Juzgador (Excma. S&eacute;ptima C&aacute;mara del Trabajo, Sala Unipersonal Dr. Sergio Simo, autos N&deg; 4.531, caratulado: "Ascurra Ra&uacute;l Mart&iacute;n C/ Millan S.A., p/ despido"). </p>
<p>La Suprema Corte de Justicia de la Provincia, al tratar el despido causado y sus condiciones ha manifestado: ". el p&aacute;rrafo 2&ordm; del art. 242 de la L.C.T. otorga al Tribunal de M&eacute;rito una facultad discrecional en cuanto dispone que, para conceptualizar la injuria laboral, debe valorarse prudencialmente las circunstancias personales de cada caso (LS. 188-123) y que el concepto de injuria laboral se configura por la concurrencia de tres elementos: 1.- existencia de un hecho o acto injurioso imputable a una de las partes, en perjuicio de la otra (y consistente en la inobservancia de obligaciones resultantes del contrato que, por su gravedad, impidan continuar la relaci&oacute;n); 2.- reacci&oacute;n de la parte afectada por la injuria (es decir, denuncia del contrato por despido directo o indirecto) y 3) valoraci&oacute;n judicial de ambos factores, prudencialmente y a partir de las modalidades y circunstancias del caso. (LS.193-255, entre otros). </p>
<p>La proporcionalidad entre la injuria y el despido, es una cuesti&oacute;n de hecho y de evaluaci&oacute;n probatoria, actividad propia y discrecional de los Jueces de m&eacute;rito, seg&uacute;n surge de la ley y lo confirmado por nuestro superior tribunal. Valoraci&oacute;n que debe hacerse bajo las reglas de la sana cr&iacute;tica que deciden "per se" si una causal tiene la gravedad suficiente para motivar un despido con justa causa. </p>
<p>La p&eacute;rdida de confianza no constituye una causal aut&oacute;noma de extinci&oacute;n justificada del contrato de trabajo, sino que debe sustentarse necesariamente en hechos o actos del trabajador que demuestren, objetivamente, su falta de honestidad y la ruptura del principio de buena fe que de primar en todo v&iacute;nculo laboral (art. 63 de la LCT9. Al tratar esta causal de despido el Dr. Fern&aacute;ndez Madrid expresa "ante un hecho objetivo que ponga de manifiesto que no se han seguido dichas pautas de conducta, es posible invocar que se ha perdido la confianza en el dependiente, en t&eacute;rminos que sugieren la posibilidad de que dicho proceder se proyecte hacia el futuro" (Juan Carlos Fern&aacute;ndez Madrid y Diego Fern&aacute;ndez Madrid, Injurias, indemnizaciones y multas laborales, ed. La Ley 2011, p&aacute;g. 203). </p>
<p>La Sala III de la CNAT expresa "la p&eacute;rdida de confianza en el trabajador es un factor subjetivo que justifica la ruptura del contrato si deriva de un hecho objetivo incompatible con los principios de buena fe que deben primar en todo v&iacute;nculo laboral" (CNAT, Sala III, autos "Fiorentino Alejandra v. Metal&uacute;rgica Laser SRL", 12/11/1997). </p>
<p>Seg&uacute;n la teor&iacute;a "cl&aacute;sica" del "onus probandi" (arts. 179 C.P.C y 55 y 108 del C.P.L.) sobre la distribuci&oacute;n de las cargas probatorias, las partes deben acreditar los hechos en que fundan sus pretensiones.En el sub lite nos encontramos frente a un despido causado, siendo carga de la demandada acreditar las circunstancias f&aacute;cticas en las que se funda el distracto y que fueran mencio nadas las misivas remitidas a las partes (art 242 de la LCT). </p>
<p>Paso a analizar la prueba rendida en autos, deteni&eacute;ndome solo en aquella que considere &uacute;til, pertinente y relevante para dirimir las cuestiones contenciosas de este juicio, siguiendo con ello la doctrina de la Suprema Corte de Justicia de la Provincia (Expte.: 56.893, "Portillo H&eacute;ctor C. y otro en J. Lledo Ra&uacute;l Vicente c. H&eacute;ctor S. Portillo y otro p/ Ord. s/ Inc.", 15-12-95, LS. 262 - 158 y Expte.: 53.573, "Cerda H&eacute;ctor E. en J. Cerda H.E. c. Jockey Club Mendoza p/ Ord. s/ Inc.", 26-05-94, LS. 245 - 397). </p>
<p>a.- Prueba instrumental: bonos de sueldo (fs. 4 a 8), certificado m&eacute;dico (fs. 115), misivas remitidas entre las partes (fs. 116 a 123). </p>
<p>b.- Prueba pericial contable (fs.81). </p>
<p>c.- Prueba informativa: informe del Hospital Parosien fs. 67, OSPAV fs. 69 y Cl&iacute;nica AMANO fs. 87 y 88. </p>
<p>d.- Confesional del actor: (transcripci&oacute;n de los apuntes tomados durante la audiencia de vista de causa) "Para que jure como es cierto que sufri&oacute; un infarto en el 2015: primero me dijo que era cervical, despu&eacute;s cuando me descompenso, me dice que tengo la arritmia muy alta, yo no sab&iacute;a nada. En unidad coronoria lo atendieron: si. En la misma ma&ntilde;ana que me vio el cardi&oacute;logo el me pregunta quien me atendi&oacute; el Dr. Carmona. Me dijo te vas, estaba lleno de cables y de ah&iacute; me dieron el alta. Me fui a mi casa porque estaba mareado, me dieron siete d&iacute;as de licencia. Cu&aacute;ndo llev&oacute; el certificado: yo no lo llev&eacute;, lo llev&oacute; mi cu&ntilde;ada. Se acuerda que dec&iacute;a el certificado: sinceramente no me acuerdo que dec&iacute;a. Mi se&ntilde;ora me dijo que ten&iacute;a siete d&iacute;as de reposo. Llegu&eacute; hasta cuarto grado. No s&eacute; leer ni escribir.Para que jure como es verdad que sabe leer y escribir b&aacute;sicamente: me ensa&ntilde;aron a poner Fuente, no s&eacute; escribir otra cosa m&aacute;s que Fuente. En los bonos de la empresa firmaba como Fuente. Para que jure como es verdad que solicit&oacute; un anticipo de sueldo durante la licencia: no me acuerdo. No me acuerdo. Cecilia Ojeda llev&oacute; el certificado m&eacute;dico. Para que jure como es verdad qu&eacute; sus familiares llamaron avisando que hab&iacute;a sufrido un infarto: s&iacute;, cuando me llevaron al m&eacute;dico y estuve en la cl&iacute;nica. Para que jure como es verdad que estuvo un d&iacute;a internado: si me internaron el viernes y me dieron el alta.". </p>
<p>e.- Prueba Testimonial (apuntes tomados durante la audiencia, sin que se trate de una transcripci&oacute;n literal de la filmaci&oacute;n de la misma): </p>
<p>i.- Silvia Carina Ortiz: "si conoce a Fuentes de la Bodega Escorihuela, trabajaba antes y como vecino. Compa&ntilde;eros &eacute;ramos. Para que diga la testigo en que sector trabajaba fuentes: en las naves, donde se elabora el vino. No trabajaba en el mismo sector. Sabe si el Sr. Fuentes tuvo enfermedad en el 2015: trabaje de noviembre a diciembre de 2015, no tengo conocimiento. Sabe si el Sr. Fuente sabe leer y escribir: no sabe leer ni escribir, el me ped&iacute;a que le hiciera escritos para pedir pr&eacute;stamos de dinero o la ropa. Sabe si Fuentes tuvo sanciones o apercibimientos: se que tuvo uno. Sabe la causa: no. Lo s&eacute; porque mis compa&ntilde;eros todos nos enter&aacute;bamos. Sabe si fuente sigue trabajando para dicha empresa, s&eacute; que no trabaja, s&eacute; que lo despidieron. Lo s&eacute; porque mi hermano tambi&eacute;n trabajaba ah&iacute;. Sabe si la empresa env&iacute;a un medico a domicilio en caso de enfermedad: no lo sabe. Para que diga la testigo si sabe que significa IAM: no sabe. Para que diga la testigo si en el mes de agosto de 2015, estaba privada de la libertad: s&iacute;. S&iacute; le otorgaron pr&eacute;stamos al Sr. Fuentes.Respecto del m&eacute;dico, nos podr&iacute;a decir si Distante fue a ver a su hija a su casa: no tengo conocimiento de eso. No sabe la fecha del pr&eacute;stamo". </p>
<p>ii.- Silvia Leonor Ojeda: "si conozco a Fuentes, es mi cu&ntilde;ado, sigo trabajando en la bodega. Tengo un pr&eacute;stamo con la bodega. Hace cu&aacute;nto trabaja en la Bodega: 14 a&ntilde;os. Sabe por qu&eacute; dejo de trabajar Fuentes: solo que fue despedido. Mi trato es bien, no es seguido que nos vemos pero estamos en contacto. Para que diga la testigo si recuerda que el actor presentase licencia por enfermedad en el 2015: lo que yo s&eacute; que cuando &eacute;l estuvo internado &eacute;l estaba en unidad coronaria y se lo presente al Sr. Vega que era el jefe de &eacute;l. El certificado me lo dio la se&ntilde;ora de &eacute;l, mi hermana, se lo hab&iacute;a dado el m&eacute;dico y lo recibi&oacute;. Lo recib&iacute; en la cl&iacute;nica donde estaba &eacute;l. El Se&ntilde;or Fuente no sabe leer, ni escribir. Sabe que dec&iacute;a el certificado: no. No tengo idea. Despu&eacute;s del certificado no s&eacute; qu&eacute; paso porque estoy en otro lado. Para que diga si sabe si la esposa del Sr. Fuente sabe leer y escribir: mi hermana s&iacute;. Su cu&ntilde;ado hab&iacute;a pedido alg&uacute;n pr&eacute;stamo a la bodega: no lo s&eacute; no tengo conocimiento. Sabe si fuente tuvo sanciones o apercibimientos: no s&eacute;, yo estoy en fraccionamiento y el en bodega. Para que diga la testigo si la empresa env&iacute;a un medico a domicilio: a m&iacute; me mandaron un m&eacute;dico, no s&eacute; si en el caso de &eacute;l. No s&eacute; qu&eacute; significa IAM. Para que diga la testigo conforme a su respuesta, cu&aacute;l es el nombre: Dr. Distante, no s&eacute; respecto de &eacute;l. Es com&uacute;n que a los empleados se les haga anticipo o pr&eacute;stamos: de mi parte yo he ido a pedir, a m&iacute; me han dado, en los dem&aacute;s no tengo ni idea. Ud. hizo alg&uacute;n agregado en el certificado:no para nada, lo recib&iacute; y lo entregu&eacute;. No estaba el m&eacute;dico presente. Se acuerda que d&iacute;a fue a verlo: un s&aacute;bado a la noche". </p>
<p>iii.- Distante Gustavo: "si conoce al Sr. Fuentes, de la Bodega Escorihuela. Soy el m&eacute;dico laboral de la Bodega. Ud. concurri&oacute; a visitar en el a&ntilde;o 2015 a Fuentes: s&iacute;, fui avisado como m&eacute;dico laboral porque hab&iacute;a un paciente internado, no lo encontr&eacute; internado, seg&uacute;n las referencias para agosto de 2015. El Sr. Fuente hab&iacute;a presentado alg&uacute;n certificado: s&iacute;, el papel dec&iacute;a que ten&iacute;a una cervicalgia y que le otorgaban siete d&iacute;as. Desconozco otra patolog&iacute;a. No lo pude examinar. Despu&eacute;s de la visita al nosocomio fui a la empresa y vi el certificado. Las siglas IAM significan en t&eacute;rminos m&eacute;dicos es infarto agudo de miocardio. El diagnostico escrito es cervicalgia. Al Se&ntilde;or Fuentes lo iba a revisar por la cervicalgia. El me dijo que hab&iacute;a tenido sintomatolog&iacute;a de una cervicalgia. El actor me manifest&oacute; que hab&iacute;a sufrido un infarto, le respond&iacute; que no hab&iacute;a concordancia entre el diagnostico y el certificado. Mi obligaci&oacute;n como m&eacute;dico es recurrir al m&eacute;dico titular, fui a ver al Dr. Carmona. El Dr. Carmona es traumat&oacute;logo. Debe haber todos los especialistas. Ratifica la cervicalgia, simplemente ve esta anotaci&oacute;n. El Dr. Observo que estaba con una anotaci&oacute;n, neg&oacute; la existencia de un infarto. El tiempo de siete d&iacute;as es concordante con el plazo de licencia. El tiempo es concordante con el diagn&oacute;stico, no s&eacute; si fuente volvi&oacute;. No recuerdo bien pero unos d&iacute;as posteriores al certificado. Yo fui el d&iacute;a posterior a constatar su estado de salud y me dijeron que ya no estaba en la cl&iacute;nica. La cervicalgia la ser un dolor que de acuerdo con la sintomatolog&iacute;a hay que internar para hacer el diagnostico. Ud. sabe si al actor lo internaron por mareos: si porque la cervicalgia va acompa&ntilde;ada de mareos. Volviendo a lo que habl&oacute; con el Dr. Carmona:observ&oacute; el certificado con un dialogo entre medico y lo firmo al dorso. Cu&aacute;nto tiempo le hubieses significado un infarto de miocardio: tres meses m&iacute;nimo. Es tarea habitual cuando el caso es complicado tengo la obligaci&oacute;n de ir. En principio me avisaron que ten&iacute;a una descompensaci&oacute;n, que estaba internado por una patolog&iacute;a aguda. Aguda de aparici&oacute;n inmediata y s&uacute;bita. Es pr&aacute;ctica si se lo solicita la empresa se hace una visita m&eacute;dica a un pariente o hija del operario: a veces se hace un control del grupo familiar. Conoce a la Sra. Silvia Carina Ortiz: no lo recuerda. Recuerda el d&iacute;a de la semana: no lo recuerda. Revis&oacute; la historia cl&iacute;nica: no, me remit&iacute; al m&eacute;dico tratante. Por qu&eacute; no concurri&oacute; al domicilio: porque el certificado era de siete d&iacute;as y no era grave se pod&iacute;a citar al consultorio de la empresa. Con qu&eacute; fecha fue a hablar: dentro del periodo de la emisi&oacute;n del certificado. Para que diga el testigo cuando fue la revisi&oacute;n de Fuente: posterior al alta cuando se terminaron los siete d&iacute;as del certificado. Cuando fue a hablar con Carmona: a m&iacute; me consta que lo reviso Carmona, me remit&iacute; al certificado. No hay electromiograma prima facie, pero depende del diagnostico. Ud. dijo que se le informo sobre la descompensaci&oacute;n: la empresa me inform&oacute;, y que estaba internado por ese motivo. Yo me comunic&oacute; con recursos humanos. El m&eacute;dico es informado sobre la situaci&oacute;n de alta, el m&eacute;dico laboral eval&uacute;a si puede volver a sus tareas normales y vi el certificado del doctor Carmona. Recuerda cuando lo revisa, es en esos d&iacute;as. Alrededor de 25 o 30 operarios por semana". </p>
<p>iv.- Jorge Vega: "si conoce a Fuentes, de la empresa donde trabajamos, obrero y jefe, amistad de trabajo. Sigue trabajando en la bodega, tengo unos pr&eacute;stamos que me da la bodega. Yo recib&iacute; un llamado cuando se enfermo, me dijo que hab&iacute;a tenido un infarto, me puse a disposici&oacute;n de la se&ntilde;ora y me dijo de un dinero.Se lo lleve a la cl&iacute;nica Amano y se lo entregu&eacute;, me dijo que &eacute;l estaba en terapia intensiva. Fui a recursos humanos y le di el recibo firmado, que no me preocupara que se iba a encargar el Dr. Distante. Avisaron que ese d&iacute;a no hab&iacute;an ido a trabajar por esa causa. Sabe si Fuentes o una persona cercana a &eacute;l alg&uacute;n certificado m&eacute;dico: yo lo recib&iacute; de parte de la cu&ntilde;ada, no recuerdo que dec&iacute;a el certificado. Es una pr&aacute;ctica habitual los pr&eacute;stamos a los empleados con buena conducta: si. Se lo prestan igual al dinero. Es habitual que el m&eacute;dico vaya al domicilio o lugares donde pueda estar internado: si por lo general el m&eacute;dico va al domicilio. El Dr. Distante iba al domicilio. El Sr. Fuentes no sabe leer, ni escribir. Sabe si tuvo sanciones o apercibimientos: si tuvo apercibimientos, fue por higiene y seguridad que se lo encontr&oacute; durmiendo en una oportunidad. Sabe si despu&eacute;s de la enfermedad de fuentes volvi&oacute; a trabajar: no lo recuerdo. Sabe que significa IAM: no. Siempre lo ve el Dr. Distante despu&eacute;s de una licencia. No lo recuerda". </p>
<p>Valoraci&oacute;n de la prueba. </p>
<p>Las misivas remitidas entre las partes se encuentran reconocidas, sin que exista discusi&oacute;n alguna respecto de la fecha de recepci&oacute;n de las mismas, ni de su autenticidad. </p>
<p>Tampoco se encuentra desconocido por las partes el certificado de fs. 115 y 115 vta. gozando de autenticidad (a los fines de la presente causa) la leyenda suscripta por el Dr. Carmona "Certificado alterado, no comprende IAM". El empleador funda la p&eacute;rdida de confianza en la presentaci&oacute;n de un certificado adulterado. El hecho objetivo imputado es la entrega de un instrumento privado alterado, circunstancia probada en la causa y lo suficientemente grave como para ver afectada la confianza del patr&oacute;n en su dependiente. </p>
<p>Advierto que el hecho que el actor no sepa leer, ni escribir, no lo exime de decir la verdad. En el sub lite, no hay prueba alguna del supuesto infarto o arritmia cardiaca que describe en su demanda.Las declaraciones testimoniales de la Sra. Ojeda (cu&ntilde;ada del actor) y la confesional del actor, respecto de la existencia del infarto resultan parcializadas y dirigidas, al resultar contradictorias con el resto de las pruebas incorporadas al proceso. El hospital Parosien a fs. 67 informa sobre la inexistencia de historia cl&iacute;nica a nombre del actor, no ingreso ni derivaci&oacute;n a obra social. A fs. 71 y 72 se encuentra el informe remitido por la OSPAV del que no surge la internaci&oacute;n mencionada en la demanda, ni la existencia de un supuesto infarto o arritmia cardiaca (fs.87 y 88). La cl&iacute;nica AMANO acompa&ntilde;a una RMN de cerebro de fecha 25 de agosto de 2015, posterior a la supuesta internaci&oacute;n. Es decir, que la &uacute;nica prueba del supuesto infarto referido en el escrito de demanda es la declaraci&oacute;n testimonial de la cu&ntilde;ada del trabajador y su confesional. </p>
<p>Debo agregar que seg&uacute;n surge de la declaraci&oacute;n testimonial del Sr. Vega, la que me ha resultado clara, cre&iacute;ble, sincera y fidedigna, sin fisuras, ni contradicciones de ninguna naturaleza, demuestran qu&eacute; frente a la denuncia de la supuesta internaci&oacute;n del actor por un infarto, la esposa del trabajador llam&oacute; a recursos humanos dando aviso y solicitando un dinero. Dinero, qu&eacute; seg&uacute;n lo dicho por el testigo, se le fue entregado a la c&oacute;nyuge porque &eacute;l estaba en terapia intensiva. Todas estas conductas resultan demostrativas de la mala fe del trabajador. </p>
<p>Por lo tanto, corresponde rechazar el reclamo por indemnizaciones por antig&uuml;edad y omisi&oacute;n de preaviso, y sanci&oacute;n del art. 2 de la ley 25323. </p>
<p>3.- Conclusi&oacute;n. </p>
<p>En conclusi&oacute;n, por lo expuesto, corresponde rechazar la demanda interpuesta por el Sr. Fuentes Cristian Roberto contra Establecimientos Escorihuela SA por la suma de PESOS DOSCIENTOS CINCUENTA Y OCHO MIL QUINIENTOS TREINTA Y OCHO CON 79/100 ($258.538,79) en concepto de indemnizaciones por retenci&oacute;n, antig&uuml;edad, omisi&oacute;n de preaviso y sanci&oacute;n del art. 2 de la ley 25323. As&iacute; voto. </p>
<p>A la tercera cuesti&oacute;n el Dr.Alfredo Milutin dijo: </p>
<p>Los intereses legales. </p>
<p>Seg&uacute;n lo dispuesto por los arts.82 del C.P.L y art.768 del CCCN, corresponde determinar los intereses a aplicar al capital y al solo efecto de la regulaci&oacute;n de honorarios. </p>
<p>Siguiendo los lineamientos del fallo plenario de nuestra SCJ "Citibank NA en j: 28144 Lencinas, Mariano c/ Citibank NA, p/ despido, p/ recurso de inconstitucionalidad y casaci&oacute;n", doctrina obligatoria seg&uacute;n lo dispone el art. 149 del CPC, se determina que a partir de su dictado resultar&aacute; aplicable la tasa de libre destino a 36 meses del BNA. Tasa que funciona como tope, correspondiendo a los tribunales inferiores verificar los fundamentos de su aplicaci&oacute;n en cada caso concreto. En este caso concreto la tasa aplicable es la tasa activa cartera general nominal anual vencida a treinta d&iacute;as del Banco de la Naci&oacute;n Argentina (T.N.A.), resultar adecuada al solo efecto regulatorio. Por &uacute;ltimo, a partir del 2 de enero de 2018 aplicar la tasa prevista en la ley 9041. </p>
<p>Los intereses se devengar&aacute;n desde que cada uno de los rubros resultar&iacute;a exigible, al cuarto d&iacute;a del despido (1 de septiembre de 2015). </p>
<p>Las costas son impuestas al actor atento al rechazo de la demanda (art. 31 del CPL y 35 y cc del CPC). As&iacute; voto. </p>
<p>Paso a dictar sentencia definitiva en autos, la que a continuaci&oacute;n se inserta.- </p>
<p>Mendoza, 21 de febrero de 2019.- </p>
<p>Y vistos: </p>
<p>Esta Sala Unipersonal de la Primera C&aacute;mara del Trabajo (ley 7062) </p>
<p>Resuelve: </p>
<p>I.- Declarar la inconstitucionalidad de la ley 7198 debiendo calcularse los intereses conforme lo resuelto en la tercera cuesti&oacute;n respecto de los cr&eacute;ditos detallados en la tercera cuesti&oacute;n. </p>
<p>II.- Rechazar la demanda interpuesta por el Sr. Fuentes Cristian Roberto contra Establecimientos Escorihuela SA por la suma de PESOS DOSCIENTOS CINCUENTA Y OCHO MIL QUINIENTOS TREINTA Y OCHO CON 79/100 ($258.538,79) en concepto de indemnizaciones por retenci&oacute;n, antig&uuml;edad, omisi&oacute;n de preaviso y sanci&oacute;n del art. 2 de la ley 25323, con costas a cargo de la ACTORA. </p>
<p>III.- Firme que sea la presente pract&iacute;quese por intermedio de los Se&ntilde;ores Contadores de C&aacute;maras del Trabajo la correspondiente liquidaci&oacute;n.- </p>
<p>IV.- Determinado el capital de condena, reg&uacute;lense los honorarios profesionales.- </p>
<p>V.- Emplazar al condenado en costas para que dentro del t&eacute;rmino de DIEZ D&Iacute;AS de quedar firme y ejecutoriada la presente sentencia, abonen los aportes correspondientes a Derecho Fijo, Tasa de Justicia y Aportes Ley 5059. </p>
<p>VI.- Notif&iacute;quese la presente resoluci&oacute;n a la Caja Forense, AFIP, Direcci&oacute;n General de Rentas, y Colegio de Abogados.- </p>
<p>REGISTRESE, NOTIFIQUESE y CUMPLASE </p>
<p>DR. ALFREDO EDUARDO MILUTIN </p>
<p>Camarista </p>
<p>&nbsp;</p>
</div>

<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
</script>

</body>
</html>
