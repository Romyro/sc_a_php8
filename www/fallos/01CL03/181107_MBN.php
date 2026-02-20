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
<title>Mini&ntilde;o</title>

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
	<div class="expediente">Mini&ntilde;o Beatriz Nilda c/ Prevenci&oacute;n ART S.A. s/ enfermedad accidente</div>
	<div class="fecha">07/11/2018</div>
	<div class="tribunal">Tercera C&aacute;mara del Trabajo, Mendoza </div>
		
	<div id="ediOrigen">
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-115605-AR | MJJ115605 | MJJ115605 </span></p>
			<p class="azul">RELACI&Oacute;N DE CAUSALIDAD - RECHAZO DE LA DEMANDA - CARGA DE LA PRUEBA - ENFERMEDAD ACCIDENTE - STRESS</p>
			<p>Rechazo de la demanda por enfermedad, al no haberse probado que el infarto agudo de miocardio sufrido por la trabajadora obedeciera a situaciones de estr&eacute;s laboral padecidas en su lugar de trabajo.</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Debe rechazarse la demanda por enfermedad accidente deducida a ra&iacute;z del infarto agudo de miocardio sufrido por la trabajadora, pues a trav&eacute;s de la pericial se comprueba que las dolencias han sido por multifactores (obesidad, tabaquismo alcohol, hipertensi&oacute;n hipotiroidismo, etc.), sin poder establecerse concretamente su relaci&oacute;n con el trabajo en el geri&aacute;trico empleador ni con el supuesto estr&eacute;s del mismo. <br></p>
			</div>
	  </div>
			
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
	
		
<div id="texto" class="datos">
	<p>En Mendoza, a siete d&iacute;as del mes de noviembre del a&ntilde;o 2018 reunidos en su Sala de Acuerdos, los Sres. Jueces de M&oacute;nica A. Arroyo, Chiarpotti Marcelo e In&eacute;s Rauek de Yanz&oacute;n, trajeron a deliberaci&oacute;n para sentencia definitiva, los autos Nro.44.999, caratulados: "MINI&Ntilde;O, BEATRIZ, NILDA C/ PREVENCI&Ograve;N ART. S.A. P/ ENFERMEDAD ACCIDENTE" de cuyas constancias, </p>
<p>RESULTA: </p>
<p>1) Que a fs. 63 obra agregada la demanda que interpone BEATRIZ NILDA MINI&Ntilde;O contra Prevenci&oacute;n ART S.A. por la suma de $230.707,11 o que en mas o en menos resulte de la prueba a rendirse en autos, con m&aacute;s intereses seg&uacute;n resoluci&oacute;n nro 414 y costas. </p>
<p>Refiere que ingres&oacute; a trabajar como empleada P&uacute;blica para el Gobierno de Mendoza, en calidad, primero de oficiera y luego, asistente geri&aacute;trico, en el Gailac. Que sus tareas eran proporcionar alimentos a los pacientes, alguno d&aacute;rselo en la boca cuando no pod&iacute;an o estaban sin acompa&ntilde;antes. Luego deb&iacute;a retirar el servicio y lavar la vajilla. </p>
<p>Que en 1995 se recibe de enfermera auxiliar pero no le fue reconocido el titulo, pero que se desempa&ntilde;aba realizando esas tareas. </p>
<p>Que en el sector hombres, estuvo asignada como oficiera - ayudante de enfermeras; que dichas tareas le exig&iacute;an esfuerzos f&iacute;sicos por lo que tuvo que ser operada de hernias. </p>
<p>Luego pas&oacute; al sector de mujeres que eran m&aacute;s demandantes, algunas agresivas o quer&iacute;an fugarse. </p>
<p>Que en el a&ntilde;o 2005 debi&oacute; realizar el turno noche de 21,00 a 7,00hs. de la ma&ntilde;ana. </p>
<p>Que en el geri&aacute;trico la situaci&oacute;n era ca&oacute;tica, con un gran c&uacute;mulo de tareas, recib&iacute;an agresiones por parte de los pacientes, lo que le provoc&oacute; estr&eacute;s y problemas Psicol&oacute;gicos, emotivos y depresivos. </p>
<p>Que el 3 de junio del 2010 al volver al domicilio, baj&oacute; el colectivo con dolor fuerte en el cuello.Que unos d&iacute;as m&aacute;s tarde fue internada en unidad coronaria. </p>
<p>Que el 14 de mayo del 2012 se le determina una incapacidad que repercute en todo el organismo y necesita tratamiento psiqui&aacute;trico, RVAN con patolog&iacute;a card&iacute;aca, determinando un porcentaje del 65 % </p>
<p>Solicita que no se env&iacute;e el presente caso a la Comisi&oacute;n M&eacute;dica. Deduce inconstitucionalidades de los art. 21, 22, 46m 23 , dect. 717 y art. 15 solicitando no se aplique la codeen con Renta peri&oacute;dica y art. 18, 18 y decreto nro. 710. </p>
<p>Practica liquidaci&oacute;n, en base de un IBM obtenido un a&ntilde;o anterior al certificado m&eacute;dico de marzo del 2012, obteniendo la suma de $ 150.787,11 solicitando adem&aacute;s el pago &uacute;nico del decreto nro. 1694/99 por la suma de $ 80.000. </p>
<p>Ofrece prueba. Funda en derecho. </p>
<p>II. El tribunal declara la constitucionalidad de los art. 21 y 22, no as&iacute; la del art. 46 de la LRT y asume la competencia previo enviarlo a las Comisiones M&eacute;dicas. </p>
<p>As&iacute; se agrega el dictamen de Comisi&oacute;n Medica a fsl 85 donde se informa que la actora padece de una cardiopat&iacute;a izqu&egrave;mica que es una enfermedad de car&aacute;cter inculpable. </p>
<p>A fs. 95 el d&iacute;a 5/3/13 la ART Prevenci&oacute;n SA, rechaza el siniestro de la actora y a fs. 96 obra el rechazo del siniestro comunicado al Gobierno de Mendoza con fecha 9/4/13. </p>
<p>A fs. 97 se agrega el informe de la Superintendencia de Riesgos del Trabajo. </p>
<p>II.A fs. 106 comparece la demandada, se ha parte y contesta solicitando el rechazo de la demanda con costas. </p>
<p>En primer lugar contesta las inconstitucionalidades y da abundantes motivos para el rechazo de las mismas. </p>
<p>Luego contesta demanda. Niega que la primera manifestaci&oacute;n de las dolencias que alega la actora sea durante la vigencia de la ley 1696/99 y a los 61 a&ntilde;os.Que posea las patolog&iacute;as que expresa, niega el porcentaje de incapacidad que manifiesta, niega la existencia de relaci&oacute;n laboral con las tareas, niega que sufra de una Reacci&oacute;n Vivencial anormal , niega que posea un 65% de IPP, niega el IBM, niega que exista deuda . </p>
<p>Desconoce la documentaci&oacute;n consistente en un Certificado M&eacute;dico. </p>
<p>Denuncia que en el a&ntilde;o 2006, por medio de La Segunda ART, denunci&oacute; y se le abon&oacute; otro siniestro. </p>
<p>Solicita que en caso de proceder se le liquide la incapacidad RESIDUAL. </p>
<p>Afirma que el siniestro fue rechazado pro la ART por ser una contingencia No cubierta por la ART. Que en el mismo sentido lo expreso la Comisi&oacute;n M&eacute;dica Nro 4 por dictamen del 15 de mayo del 2013, donde se sostuvo una cardiopat&iacute;a izqu&egrave;mica inculpable. </p>
<p>Niega que exista relaci&oacute;n causal con las tareas. Niega tanto la existencia del hecho como el origen de las dolencias as&iacute; como las secuelas. </p>
<p>Niega que exista relaci&oacute;n causal entre las dolencias y las tareas laborales. </p>
<p>Sostiene la preexistencia de las dolencias, por ser un cl&oacute;nico proceso biol&oacute;gico consecuencia del mero vivir. Afirma que la Relaci&oacute;n de causalidad no se presume as&iacute; como que el contrato de afiliaci&oacute;n cubre s&oacute;lo las contingencias contenidas en la LRT . </p>
<p>Rechaza el pedido de intereses. Ofrece prueba. </p>
<p>A fs. 116 amplia la contestaci&oacute;n de la demanda y sostiene que la actora sufri&oacute; de una obstrucci&oacute;n por lo que debieron practicarle una angioplast&igrave;a, y que poes&iacute;a factores predisponentes ya que sufre de obesidad m&ograve;rbida, hipertensi&oacute;n, sedentarismo y dislipidemia. </p>
<p>Respecto a la patolog&iacute;a ps&iacute;quica sostiene que la depresi&oacute;n es un s&iacute;ntoma normal de su circunstancia cardiaca pero que no es una enfermedad siqui&aacute;trica y adem&aacute;s no posee relaci&oacute;n con el trabajo. </p>
<p>Afirma que NO efectu&oacute; denuncia de la patolog&iacute;a al momento de padecerla por lo que la ART no tuvo intervenci&oacute;n sino hasta despu&eacute;s. </p>
<p>Que el medico Dr.Paolasso que emite el certificado a la actora, manifiesta un "s&iacute;ndrome "depresivo seg&uacute;n psico-diagn&oacute;stico por DSMIV y testt de Beck abreviado oral " y luego sostiene que posee una reacci&oacute;n vivencial anormal que NO corresponde con el s&iacute;ntoma - </p>
<p>Que el 3/6/10 la actora relata la situaci&oacute;n ocurrida al volver del trabajo. Pero, destaca que reci&eacute;n UN mes despu&eacute;s, el 30 de julio del 2010, es cuando se le efect&uacute;a la angioplast&igrave;a. Adem&aacute;s el certificado medico particular loexpide el Dr. Paolasso en el a&ntilde;o 2012 . </p>
<p>Ofrece prueba. </p>
<p>V. A fs. 120 la actora contesta el traslado del Art. 47 de CPL, donde manifiesta la falta de evaluaci&oacute;n de la minusval&igrave;a de la actora y su disconformidad con la Resoluci&oacute;n de la Comisi&oacute;n M&eacute;dica nro 4, por lo que dedujo esta acci&oacute;n para que se le reconozca y se ordene el pago de la indemnizaci&oacute;n por incapacidad laboral permanente parcial de la LRT. </p>
<p>Rechaza la aplicaci&oacute;n del tope de decreto nro 1278/00 y sostiene de aplicaci&oacute;n el decreto nro 1694/09 . </p>
<p>Sostiene actualizaci&oacute;n. e que a la fecha de la primera manifestaci&oacute;n invalidante 3/6/2010 se encontraba en plena vigencia el decreto nro 1694/09. </p>
<p>Manifiesta que a la fecha de entrada en vigencia de la ley 26773 establece la aplicaci&oacute;n de actualizaci&oacute;n por el Ripte .Que conforme el art. 2 del CC debe aplicarse este inter&eacute;s y conforme el art. 17 inc. 2 de la Ley 26773.se solicita sea reconocido por sentencia. </p>
<p>Sostiene que es de aplicaci&oacute;n el adicional de pago &uacute;nico del art. 3 de la ley 26773 ya que el cr&eacute;dito de la actora no ha sido satisfecho. Solicita la aplicaci&oacute;n de la tasa activa del r&eacute;gimen especial de la LRT mediante resoluciones nro.414, 278 y 104 de la SRT. </p>
<p>Sostiene que no le es oponible al teor&iacute;a de los actor propios que el tramite ante la LRT fue atacado de inconstitucional, por lo que entiende que no hay contradicci&oacute;n alguna. </p>
<p>V. A fs. 127 obra el dictamen del Ministerio Fiscal. A fs. 130 se admite la prueba. A fs.144 obra el reconocimiento del certificado m&eacute;dico de fs. 7, a fs 164/166 obra la pericial m&eacute;dica que otorga un 55 % de incapacidad laboral y permanente. A fs. 168 es observada la pericial por la codemandada ART y contestadas las observaciones a fs. 173. A fs.188 obra el informe que manifiesta que la actora accedi&oacute; al beneficio de la Jubilaci&oacute;n desde Noviembre del a&ntilde;o 2011 por resoluci&oacute;n nro 2651; a fs. 190 obra el informe de la Cl&iacute;nica de Cuyo adjuntando la Historia cl&iacute;nica de la actora. </p>
<p>VI: A fs.214 se fija fecha para la realizaci&oacute;n de la audiencia de Vista de Causa. A fs. 228 es agregado e informe del Ministerio de Salud incorporando los haberes a fs. 235/249. </p>
<p>El acta es agregada a fs. 253. Los alegatos se introducen a fs. 254 y 260.- </p>
<p>De conformidad con lo normado por el art. 69 del C.P.L. modificado por ley 6644 y en el orden de votaci&oacute;n sorteado a fs. 139 se procedi&oacute; a plantear y resolver las siguientes cuestiones: </p>
<p>PRIMERA CUESTION: EXISTENCIA DE LA RELACI&Oacute;N LABORAL. </p>
<p>SEGUNDA CUESTION: PROCEDENCIA DE LA DEMANDA. </p>
<p>TERCERA CUESTION: COSTAS. </p>
<p>A LA PRIMERA CUESTION EL SRA. JUEZ DRA. RAUEK DE YANZON DIJO: </p>
<p>I. Que la relaci&oacute;n de empleo p&uacute;blico que invoca la actora ha sido admitida por la demandada. Adem&aacute;s se encuentra probada con los bonos de sueldo de fs. 235/249 e informe de fs.228, emanado del Ministerio de Salud del Gobierno de Mendoza.- </p>
<p>La demandada reconoce la afiliaci&oacute;n y el contrato celebrado con la Provincia de Mendoza . </p>
<p>Por tanto, el presente caso donde se pretende la reparaci&oacute;n de Accidentes de Trabajo, le resulta aplicable la normativa de la ley 24557. </p>
<p>As&iacute; voto. </p>
<p>A LA MISMA CUESTION LOS SRES. JUECES DRES. ARROYO y CHIARPOTTI DIJERON: Que por fundamentos similares adhieren al voto que antecede. </p>
<p>A LA SEGUNDA CUESTION LA SRA. JUEZ DRA. RAUEK DE YANZON DIJO: </p>
<p>I. Que la actora acciona por el cobro en concepto de indemnizaci&oacute;n por incapacidad laboral patolog&iacute;a card&iacute;aca y RVNA Fundando su derecho en la ley la inconstitucionalidad de la ley 24557. </p>
<p>Por su parte la demandada ART S.A:, opuso la defensa de falta de acci&oacute;n, la improcedencia de la inconstitucionalidad; la inexistencia de responsabilidad imputable a la aseguradora demandada; opone inexistencia de relaci&oacute;n causal y dolencia inculpable y fuera de listado, por la que NO responde seg&uacute;n contrato de afiliaci&oacute;n. </p>
<p>II. En la forma en que ha quedado trabada la litis, corresponde en primer lugar determinar la ley aplicable al caso. </p>
<p>a). En el subjudice destacamos que la actora, demand&oacute; en base fundando en la ley 24557 que solicita se declare inconstitucional para remitirse a la ley com&uacute;n </p>
<p>En conclusi&oacute;n, en el presente caso resulta de aplicaci&oacute;n la ley la ley 24557. </p>
<p>3. Aplicaci&oacute;n de la ley 24557 al caso de autos: </p>
<p>a) Calificaci&oacute;n j ur&iacute;dica: Atento al principio iuria novit curia (art. 46 inc.9 del CPC) al juez le corresponde aplicar el derecho y calificar las acciones, sin revestir mayor relevancia en las consideraciones legales a los cuales la accionante haya fundado su pretensi&oacute;n. </p>
<p>Rechazada la inconstitucionalidad de la ley de riesgos por los motivos ya expuestos, aplicaremos la misma al caso de autos, atento la fecha de entrada de vigencia. </p>
<p>Es as&iacute; que en ejercicio de este deber jurisdiccional, nos adentraremos en la normativa para verificar los presupuestos de procedencia de la indemnizaci&oacute;n solicitada. </p>
<p>b) Plataforma f&aacute;ctica y su prueba: </p>
<p>Son hechos controvertidos el incidente al volver a su casa, la relaci&oacute;n de causalidad con el trabajo, la existencia de las dolencias, que sean amparadas dentro de la normativa de LRT las secuelas, la autenticidad del certificado Medico y el porcentaje de incapacidad y que sea cualificable de LABORAL, y por supuesto el monto de la indemnizaci&oacute;n . </p>
<p>An&aacute;lisis de la prueba. </p>
<p>1. El certificado medico obrante a fs. 7, emitido el 14-3-12 por el Dr. Paolasso fue reconocido a fs. 144, por lo que adquiere valor el contenido atribuido al emisor del mismo. El medico, luego de repetir lo manifestado por la actora que el d&iacute;a 3/6/2010 de que sufre un infarto agudo de miocardio (IAM), certifica por EX&Agrave;MEN CL&Igrave;NICO las secuelas postraum&aacute;ticas compatibles con el trauma de un ECG de fecha 1/8/11, donde se informa, ecograf&iacute;a del mayo del 2011, con dilataci&oacute;n auricular izquierda del junio del 2011 y el ecocardiograma de fecha 19/1/2012 dentro de L&igrave;mites normales. Luego informa s&iacute;ndrome depresivo seg&uacute;n psico -diagnostico y test de Beck oral abreviad, concluye que la actora posee un: infarto de miocardio por distes laboral recuperado con tratamiento m&eacute;dico, por lo que otorga un 30 %IPP y RVAN depresiva grado III, por lo que otorga un 20 %. Concluyen en una incapacidad culpable del 65% . </p>
<p>2. El informe de fs. 9 donde se hace la coronario graf&iacute;a mas u ATC con stend, es de fecha 30 de julio del 2010. </p>
<p>3. El informe de fs.12 del Hospital Del Carmen, para la ergometr&iacute;a, destaca que la actora tenia a enero del 2011 la edad del 60 a&ntilde;os, un peso de 110 y una estatura de 170cms., estudio que debe ser detenido por capacidad funcional desminu&iacute;da. </p>
<p>4. A fs. 16 en el informe de enero del 2011 se obtiene estos datos probatorios: esclerosis y calcificaci&oacute;n del anillo y v&aacute;lvulas aorticas sin gradiente patol&oacute;gico, impresiona como insuficiencia mitral moderada </p>
<p>5. A fs. 17 la epicresis con ingreso con dolor pre cordial de fecha 3 junio del 2010 y egreso el 6 de junio del 2010, la paciente con 59 a&ntilde;os, se recomienda despu&eacute;s de tres d&iacute;as de interacci&oacute;n la realizaci&oacute;n de un control cardiol&oacute;gico ambulatorio. Destaca obesidad, tabaquismo, hipertensi&oacute;n e hipotiroidismo. </p>
<p>6. A fs. 55 /56 se informa por servicio de hemodin&aacute;mica, que se le realiza en julio del 2010 una Angioplastia trasnluminal Coronaria con stent a arteria circunfleja exitosa. </p>
<p>7. A fs. 85/86 la actora manifiesta ante la Comisi&oacute;n M&eacute;dica en MAYO del 2013 emite dictamen y expresa que la actora manifiesta que es en junio del 2010 donde siente el dolor de pecho mientras iba camino a su domicilio,, donde llega y reci&eacute;n a la tarde la trasladan a Hospital del Carmen donde le indican estudios para cirug&iacute;a y colocaci&oacute;n de Sten SIN VOLVER A TRABAJAR HASTA SU JUBILACION, suspendiendo tareas. La C. M. nro 4 sostiene que el cardiopat&iacute;a isqu&eacute;mica es considerada una enfermedad inculpable por la LRT y no es amparada en la misma. </p>
<p>8. En marzo del 2013 Prevenci&oacute;n ART manifiesta que rechaza el siniestro de Marzo del 2012 (fecha que posterior y pr&oacute;xima al certificado medico Dr. Paolasso) por no se una contingencia cubierta. La notifica al Gobierno de la Mendoza fs 95 y a la actora a fs. 96. </p>
<p>9. A fs. 229/233 el informe del legajo laboral de la actora, surge que la misma renuncia el 1/11/2011 la actora renuncia . </p>
<p>Este informe resulta coincidente con el de fs.188 done el Hospital GAILAC que la actora se encuentra jubilada desde noviembre del 2011 . </p>
<p>10. De las testimoniales rendidas en audiencias surge: a) el testimonio de Miguel Fabi&aacute;n Carini, quien dijo ser compa&ntilde;ero de trabajo de la actora desde 2004 al 2010 hasta que la actora sufri&oacute; un infarto. Sostuvo que el daban de comer al sector mujeres, higienizaban, controlaban que no salieran al patio o a la calle, que algunas son agresivas por patolog&iacute;as, que les pegan, le tiraban las tazas, que algunas deb&iacute;an ser atadas a sus sillas de ruedas o deb&iacute;an evitar que se fugaran. Manifest&oacute; horarios, extensi&oacute;n de jornada y otros elementos; estos NO coinciden con lo manifestado por la propia actora en su demandada y que no fuera controvertido como la afirmaci&oacute;n que la actora trabajaba turno noche de 21 a 7 hs . Por tanto, el testimonio no resulta confiable por lo que escasea su valor probatorio. </p>
<p>Del testimonio del Mirta Rivero sostuvo la misma descripci&oacute;n del geri&aacute;trico, manifestando que les daban de comer, los ba&ntilde;aban, higienizaban, algunos eran agresivos, que las golpeaban y tiraban de la ropa, que hab&iacute;an que atarlos a sus sillas de ruedas, o sujetarlos para que no se escaparan .Sostuvo que la actora estuvo de parte psiqui&aacute;trico por el estr&eacute;s del trabajo. Que se turnaban para descansara para evitar que alguno s escapara .Que repart&iacute;an la comida, lavaban, etc. Que sab&iacute;a que la actora tuvo operaci&oacute;n de hernias; problemas de coraz&oacute;n y problemas psiqui&aacute;tricos. Manifest&oacute; que la actora fumaba mientras trabajaba, que era gordita, Que a veces hab&iacute;a que darles de comer y que algunos se quedaban sin comer porque ellas no alcanzaban. Que eran 28 a 30 pacientes para atender ellas dos, mas un enfermero y un asistente . ES decir entre cuatro personas. </p>
<p>11. Pericial medica. (fs. 164): A fs, 164 se extrae del dictamen, que la actora le relata al medico que el 10 de junio del 2010 siente un fuerte dolor precordial.Que la lleva la ambulancia y queda internada tres d&iacute;as. </p>
<p>Dentro de los antecedentes destaca que no hace ning&uacute;n deporte, que surge de insomnio la primera parte de la noche, que fuma tabaco toma alcohol, que posee hipertensi&oacute;n desde los 40 a&ntilde;os esta medicada , hipotiroidismo, desde hace 10 a&ntilde;os, gastritis, v&aacute;rices y erisipela. .Informa que la actora pesa 100 kg y mide 1,70, con contracturas tensionales cervicales. </p>
<p>Luego sostiene que teniendo en cuenta su trabajo considera que es derivado del estr&eacute;s laboral uno de los factores contribuyentes para la angioplastia, y s&iacute;ndrome depresivo ansioso secular . Luego el perito habla de la sobrecarga de trabajo, y repercusiones del estr&eacute;s, como que la actividad laboral se asocia con incrementos de la presi&oacute;n arterial. Determina un RVA grado III neurosis f&oacute;bica otorgando un 20 % de IPP, mas el IAM recuperado un 30 % .A ellos agrega factores de ponderaci&oacute;n concluyendo en un 55 % de IPP. </p>
<p>Que las afecciones de su esfera ps&iacute;quica las deber&aacute; evaluar el perito psiquiatra y que esta perito medico se basa en los certificados de psiquiatra. Concluye que al IAM tiene una etiolog&iacute;a compleja pero las exigencias del puesto de trabajo cuentan un papel importante en el proceso multifactorial que origin&oacute; la dolencia. (como hipertensi&oacute;n desde los 40 a&ntilde;os, trastorno del metabolismo de l&iacute;pidos, sobrepeso, falta de actividad f&iacute;sica y tensi&oacute;n del campo laboral. Destaca lo que puede producir el estr&eacute;s. </p>
<p>Esta pericia es observada por la ART demandada, ya que el IAM( infarto agudo de miocardio) no figura en el listado de enfermedades profesionales decreto nro 658/96 Ley 24557, por lo que no entiende cual es el argumento legal para decir que lo produjo el trabajo. Y sobre todo de d&oacute;nde extrae el porcentaje del 30 % de Incapacidad.Respecto del cuadro psiqui&aacute;trico sostiene que no posee la especialidad que lo habilita para determinar ni diagnosticar esas patolog&iacute;as y no se entiende como concluye que la actora padece de una RVA grado III y porque atribuye a la misma un 20% de IP. </p>
<p>Adem&aacute;s destaca que no extrae el calculo de incapacidad restante, respecto de las declaraciones previas de incapacidad que puedan resultar del expediente. </p>
<p>El perito a fs. 173 contesta en forma gen&eacute;rica dando explicaciones indeterminadas sobre las condiciones de trabajo y el estr&eacute;s, que manifiesta que no se encuentra en el listado, as&iacute; como que no es psiquiatra pero esta capacitada para hacerlo con los elementos de autos. Pero afirma que lo tiene que corroborar un perito psiquiatra. </p>
<p>Valor probatorio de la pericia. : </p>
<p>La perito ha constatado las dolencias de la actora en cuanto que hist&oacute;ricamente ha tenido un proceso de infarto y psiqui&aacute;trico. Sin embargo, la perito reconoce que la incapacidad de RVN de determinarla un especialista y que se bas&oacute; en los certificados presentados por la actora, que a la raz&oacute;n destacamos que no han sido reconocido por el medico firmante (fs. 4). Respecto a la valoraci&oacute;n de los multifactores del infarto, la actora atribuye todo al estr&eacute;s sin haber verificado la certeza de ese elemento ni referirse a los restantes (obesidad, etc) para determinara concretamente la relaci&oacute;n de la dolencia con el trabajo que no puede verificar. A ello se suma el hecho de que los porcentajes de incapacidad se basan en su discrecionalidad sin referencia a Baremo alguno. </p>
<p>Adem&aacute;s, en cuanto a los factores de ponderaci&oacute;n e incapacidades anteriores (v&aacute;rices) no han sido computadas ni se extrae la capacidad residual. </p>
<p>Por tanto entendemos que la pericia posee deficiencias que no permiten otorgarle un valor probatorio serio o destacado. En consecuencia, descartamos la misma en cuanto a su valor decisivo en cuanto a las dolencias y su relaci&oacute;n con factores laborales. </p>
<p>12, Certificado medico de fs. 4 del Psiquiatra Dr. Guzzo, que fue desconocido por la ART.El firmante del documento privado no compareci&oacute; a reconocerlo, por lo cual siendo un instrumento emanado de un tercero, al no ser reconocido en cuanto a su firma y contenido, no posee valor . </p>
<p>Conclusiones: En conclusi&oacute;n, de todos estos elementos podemos establecer, que la actora sufre dolor precordial el d&iacute;a 10 de junio del 2010. conforme surge del informe de fs. 17 donde es internada por tres d&iacute;as. </p>
<p>No ha sido probado que el episodio sucediera a la salida del trabajo, ni que en el mismo la actora (que trabajaba turno noche), hubiera tenido ese d&iacute;a o los anteriores un episodios que le produjera un estr&eacute;s mayor al normal. </p>
<p>S&iacute; se encuentra probado que la actora pose&iacute;a m&uacute;ltiples factores de riesgo para dicha dolencia: obesidad, tabaquismo, alcohol, hipertensi&oacute;n, hipotiroidismo, entre otros. </p>
<p>Los testigos han relatado escenas ca&oacute;ticas ocurridas en un geri&aacute;trico del Estado, donde los mismos trabajadores declararon haber "atado a sus sillas de ruedas o camas " a los gerontes, o no dejarlos salir al patio, o tomar medidas para evitar que se escaparan, como si fuera una prisi&oacute;n, con trato mutuo sin consideraci&oacute;n, miserias provocadas tanto por los enfermeros como por los enfermos. Verdaderamente un caos, empezando por los empelados p&uacute;blicos que deben cuidar de esas personas sin , al parecer , mayores controles de m&eacute;dicos u otros profesionales. La actora era ayudante geri&aacute;tricas- oficiera encontr&aacute;ndose a cargo de la comida de los gerontes. </p>
<p>As&iacute; esta magistratura se le presenta la duda de qui&eacute;n provoca el estr&eacute;s a qui&eacute;n en ese nosocomio de personas mayores o ancianos, ya que por los relatos recibidos pareciera mas un hospital psiqui&aacute;trico. </p>
<p>Por tanto, dado los elementos aportados no surge claro el estr&eacute;s laboral ya que no existe prueba del mismo que tuviera entidad puntual para provocar un IAM.Sin embargo, si vemos que s&iacute; existen otros factores predisponentes en la actora (hipertensi&oacute;n, tabaco, alcohol, hipotiroidismo , etc.) que en una persona de 59 a&ntilde;os que No hace actividad f&iacute;sica, pueden provocar esa afecci&oacute;n. </p>
<p>Por tanto, No advertimos que se encuentra probada con grado suficiente de certeza que el desencadenante de la dolencia card&iacute;aca fuera el trabajo realizado por la actora. ES decir, no se encuentra probada la relaci&oacute;n de causalidad suficiente para poder unir las consecuencias de un IAM con el trabajo. </p>
<p>En el mismo sentido ocurre con el RVA grado III, ya que, m&agrave;s all&aacute; de que la actora la padezca o no (extremo que no ha sido probado con la pericia psiqui&aacute;trica correspondiente), no puede relacionarse la misma con las condiciones de trabajo de la actora oficiera / ayudante geri&aacute;trica, de turno nocturno, de un nosocomio de gerontes. Destacamos que la prueba del certificado medico de fs. 4 no fue reconocido por el firmante y que es la mismo perito medica, quien sostiene que dicha incapacidad debe determinarlo un perito en psiquiatr&iacute;a. </p>
<p>A ello se suma que la l&iacute;nea de tiempo en que ocurrieron los hechos as&iacute; como el lapso en que fueron producidas las pruebas, es muy distante del hecho que lo relacione con las labores realizadas como productoras de da&ntilde;o. </p>
<p>As&iacute; la actora sostiene que el 3 de junio del 2010 sufre un dolor precordial, queda internada ( fs. 17), en julio del 2010 le realizan cronograf&iacute;a , en enero del 2011 le practican un eco cardiograf&iacute;a fs 16, en Julio del 2010 le practican una angioplastia con stent de arteria circunfleja. (fs. 56). </p>
<p>La actora en fecha 1 de noviembre del 2011 renuncia para acogerse a los beneficios de la jubilaci&oacute;n. </p>
<p>Luego reci&eacute;n DOS A&Ntilde;OS DESPUES en 14/3/2012 el Dr Paolasso le extiende certificado ( fs. 7) , en marzo del a&ntilde;o 2012 la ART rechaza el siniestro que supuestamente la actora no hab&iacute;a denunciado (fs. 95 y 96), y en mayo del 2013 se realiza el dictamen de Comisi&oacute;n Medica.Nro 4. </p>
<p>Por tanto, atribuir al estr&eacute;s sufrido en el trabajo, el cual no puede probar el medico que expide el certificado, ya que se refiere a hechos sucedidos atr&aacute;s en el tiempo, derivados de una dolencia multifactorial, con constataci&oacute;n de variados factores de riesgo subsistentes y comprobables en la actora, resulta al menos muy irreflexivo por parte de los profesionales actuantes. </p>
<p>Destacamos que ninguno ha hecho referencia a Baremo alguno. No solo no se han referido al derivado de la LRT, sino que no han usado ninguno de los muchos que existen. </p>
<p>Por tanto, entendemos que en el presente caso, no ha sido probada la relaci&oacute;n de causalidad adecuada entre el trabajo y el da&ntilde;o enfermedad que la actora padece. </p>
<p>An&aacute;lisis legal de la enfermedad profesional consistente en infarto y ?'&uml;RVA-III": </p>
<p>En la LRT debemos definir un agente de riesgo para la determinaci&oacute;n de una enfermedad profesional. </p>
<p>En el presente caso a resolver, el agente aludido ha sido: el estr&eacute;s. </p>
<p>En un muy interesante trabajo, Miguel Angel Maza clarifica conceptos jur&iacute;dicos que entendemos &uacute;tiles para resolver la presente causa. ( Maza, Miguel Angel, Las contigencias cubiertas por la ley 24557 de accidente, enfermedades profesionales y enfermedades causadas por el empleo, en REv. de Derecho Laboral, Rubinzal Culzonoi, 2001.2 , Ley de riesgos de trabajo -I, pg.171).- </p>
<p>Refiriendose al significado del vocablo "contingencias" utilizado por el art. 6 de la LRT y sostiene: " A nuestro modo de ver, en el camino de una contingencia hay tres estadios posibles de car&aacute;cter sucesivo y conceptualmente diferentes. Primero aparecer&aacute; en la escena un "accidente" grande o peque&ntilde;o, s&uacute;bito o de instalaci&oacute;n progresiva, violento o silencioso, visible o invisible) o traumatismo, es decir alg&uacute;n hecho nacido en el exterior de la persona y que recae sobre esta con efectos f&iacute;sico o qu&iacute;micos.Ese ataque exterior sobre el trabajador podr&aacute; afectar su salud y causar, como segundo estado, "enfermedad" (sea una patolog&iacute;a ordinaria derivada de hechos gen&eacute;ricos o un noxa propia de una profesional determinada), es decir alguna alteraci&oacute;n del equilibrio y funcionamiento del cuerpo o la mente. Y el tercer estadio probable es la "incapacidad", como consecuencia operativa del estado de enfermedad. Es decir, "accidente", "enfermedad" e "incapacidad" constituyen tres momentos del proceso con caracter&iacute;sticas esenciales diferentes entre s&iacute;. .Por eso pensamos que si se insiste en reservar el competo de "accidente" al hecho s&uacute;bito y violento, .podr&iacute;a denominarse "micro-poli accidentes" o micro politraumatismos" a aquellos otros hechos o est&iacute;mulos laborales , externos al trabajador, que de forma lenta pero repetida, quiz&aacute;s invisible, no violenta , van afectando su salud hasta enfermarlo o incapacitarlo". . deber&iacute;a decirse que el sistema legal da cobertura a las contingencias de enfermedades e incapacidades derivadas de hechos reconocidos como generadores de aquellas bajo la forma de accidentes o micro-poli-traumatismos laborales. . Es el agente riesgozo o nocivo (ruido fabril, vibraciones, una substancia qu&iacute;mica, etc.), si se verifica, es el factor da&ntilde;oso que actuar&aacute; negativamente sobre la salud del trabajador y podr&aacute; enfermarlo (profesionalmente, dada la tipicidad) no de un modo s&uacute;bito y violento, sino lenta o progresivamente y, por lo com&uacute;n, de manera no visible sino solapada o silenciosa. El agente de riesgo, en el marco de una actividad o puesto de trabajo ser&aacute; el que provoque los micro- poli-traumatismos da&ntilde;osos, es decir, los peque&ntilde;os y sucesivos accidentes de trabajo. .Pues bien, debe quedar claro que , m&aacute;s all&aacute; de algunas imprecisiones, el vocablo "contingencias" empleado por dicha norma se corresponde con la idea precedentemente desarrollada, es decir, en directa alusi&oacute;n a los hechos nocivos que los trabajadores puedan sufrir en el marco laboral y estrictamente definidos por el art. 6 de la LRT bajo dos especies: accidentes de trabajo (art. 6 ap. 1) y enfermedades profesionales (art. 6 apr. 2 y 40) entendidas &eacute;stas como provocadas por el agente de riesgo identificados por el listado de enfermedades." (Ob citr.pag. 171, 173,174 y 176). </p>
<p>Al referirse a las enfermedades profesionales espec&iacute;ficamente expresa el autor citado: "Al respecto diremos que se entiende por tales a "las generadas por la naturaleza de la actividad en que se desarrolla el trabajador y que este contrae durante la vigencia de la relaci&oacute;n de trabajo". ." En la arquitectura de los art. 6 y 40 de la LRT, y a juzgar por el listado de enfermedades aprobado en l996, no se ha respetado esta regla y en dicho listado se encuentran enfermedades t&iacute;picas de ciertas profesiones, actividades y oficios, pero otras claramente t&iacute;picas de cierta profesiones y que en rigor, deber&iacute;an ser reconocidas como enfermedades derivadas del trabajo. En este caso, el legislador opt&oacute; por no dar definiciones. As&iacute; la ley 24557, se ha abstenido de brindar una definici&oacute;n sobre el concepto de enfermedad profesional y se limit&oacute; a decidir que solamente ser&aacute;n cubiertas como contingencias (dicho esto con las prevenciones sem&aacute;nticas ya efectuadas) aquellas incluidas de antemano en el listado que hoy consta en el decreto nro 658/96 / y que anualmente debe revisar el Comit&eacute; Consultivo del art. 40 de LRT) y las que en cada caso, la comisi&oacute;n m&eacute;dica Central declare , por excepci&oacute;n , como consecuencia directa e inmediata del empleo. " </p>
<p>Concluidos que las contigencias para ser amparadas deber reunir los siguientes requisitos: a) provenir de un hecho nocivo o agente de riesgo derivado del trabajo o actividad que se ejerce, </p>
<p>b) que el mismo provoque una enfermedad y </p>
<p>c) y la misma tenga el car&aacute;cter de incapacitante y que se encuentre en el listado </p>
<p>En el presente aso el hecho nocivo estr&eacute;s no se encuentra incluido como agente de riesgo derivado del trabajo. Tampoco en autos se ha probado acabadamente la existencia del mismo en forma concreta con hechos circunstanciados. SE han alegado circunstancias gen&eacute;ricas, que no se determina cuando ni como ni a quien le ocurrieron.La prueba testimonial al respecto no ha sido en nuestro criterio confiable ni segura. </p>
<p>&iquest;Se encuentran el infarto agudo de miocardio derivado del estr&eacute;s entre estas afecciones contenidas en el listado del decreto nro 658/96?: </p>
<p>El listado de enfermedades profesionales aprobado por decreto nro 658/96 (Legislaci&oacute;n Laboral l999-I-pg. 1449) No determina como agente de riesgo el estr&eacute;s. </p>
<p>Tampoco entra en la excepci&oacute;n de las enfermedades no listadas resarcibles Teniendo en cuenta la modificaci&oacute;n del art. 6 de l a ley 24557 en su apartado a y B por el decreto 1278/00 on vigencia desde el 3/1/01, </p>
<p>As&iacute; en el inc.B establece textualmente:"Ser&aacute; igualmente consideradas enfermedades profesionales aquellas otras que, EN CADA CASO CONCRETO, la Comisi&oacute;n M&eacute;dica determina como PROVOCADAS POR CAUSA DIRECTA E INMEDIATA DE LA EJECUCION DEL TRABAJO, excluyendo la influencia de los factores atribuibles al trabajador o ajenos al trabajo. A efectos de la determinaci&oacute;n de la existencia sede estas contingencias, deber&aacute;n cumplirse las siguientes condiciones: i) El trabajador o sus derecho habientes deber&aacute;n iniciar el tr&aacute;mite mediante una petici&oacute;n fundada, presentada ante la comisi&oacute;n m&eacute;dica jurisdiccional, orientada a demostrar la concurrencia de los agentes de riesgo, exposici&oacute;n, cuadros cl&iacute;nicos y actividades con eficiencia causal directa respecto de la dolencia, ii)la comisi&oacute;n m&eacute;dica jurisdicciona sustanciar&aacute; la petici&oacute;n con audiencia del o de los interesados as&iacute; como del empleador y de la ART, garantizando el debido proceso, producir&aacute; las medidas de prueba necesarias y emitir&aacute; resoluci&oacute;n debidamente fundada en peritajes de riesgos cient&iacute;fico.En ning&uacute;n caso se reconocer&aacute; el car&aacute;cter de enfermedad profesional a la que sea consecuencia inmediata , o mediata previsible de factores ajenos al trabajo, atribuibles al trabajador, tales como la predisposici&oacute;n o labilidad a contrae determinada dolencia .Si la comisi&oacute;n m&eacute;dica entendiese que la enfermedad encuadra en los presupuestos definidos en dicho inciso lo comunicar&aacute; a la ART la que desde esa oportunidad y hasta tanto resuelva en definitiva la situaci&oacute;n del trabajador, estar&aacute; obligada a brindar las todas las prestaciones m&eacute;dicas. TAL DECISION, DE ALCANCE CINRCUNSCRIPTO AL CASO INDIVIDUAL RESUELTO, NO IMPORTARA MODIFICACION DEL LISTADO DE ENFERMEDADES PROFESIONALES VIGENTE.2.D)UNA VEZ PRONUNCIADA. QUEDAR&Aacute; EXPEDITA LA VIA DE LAS POSIBLES ACCIONES DE REPETICION A FAVOR DE QUIENES HUBIERAN AFRONTADO prestaciones de cualquier naturaleza, contra QUIENES RESULTEN RESPONSABLES." </p>
<p>Este articulo, as&iacute; modificado, evidentemente permite en cada caso concreto comprobar la existencia de enfermedades profesionales NO INCLU&Iacute;DAS EN EL LISTADO que tengas como causa el trabajo. </p>
<p>Resulta a toda luz evidente que se establece un verdadero "PROCESO" donde se solicita petici&oacute;n, prueba cient&iacute;fica, se ordena respetar el debido proceso. </p>
<p>Si esto puede hacer una COMISION Medica, de car&aacute;cter administrativo, con mayor raz&oacute;n puede verificarlo los &oacute;rganos predispuestos del estado para el ejercicio de la JURISDICCION, que s&iacute; se encuentran preparados para llevar "EL DEBIDO PROCESO LEGAL" CONFORME LA constituci&oacute;n Nacional. </p>
<p>Este proceso NO ha sido realizado administrativamente y tampoco resulta del presente proceso judicial en que se ha tenido ampl&iacute;sima posibilidad de defensa, de prueba , donde se encuentra producidas pruebas cient&iacute;ficas de varios m&eacute;dicos y peritos m&eacute;dicos y donde se ha podido escuchar las condiciones de trabajo. Este ultimo aspecto no es menos importante sino que posee gran relevancia ya que tanto las comisiones m&eacute;dicas como los perito m&eacute;dicos, s&oacute;lo puede comprobar lo que su nombre indica: el aspecto m&eacute;dico.Pero nunca otros aspectos como las condiciones de trabajo y sus circunstancias, extremos que s&iacute; pueden ser vistas en un VERDADERO PROCESO JUDICIAL, IMPARCIAL, QUE RESPECT EL PRINCPIO IGUALDAD TANTO DEL TRABAJADOR COMO DEL GOBIERNO COMO DE LAS ASEGURADORAS DE RIESGOS DE TRABAJO, Y QUE PUEDE DICTAR UNA RESOLUCION DEFINITIVA QUE PUEDA OBTENER EL CARACTER DE COSA JUZGADA. </p>
<p>ES decir, si las comisiones m&eacute;dicas puedes efectuar este procedimiento cuasi judicial, evidentemente por orden constitucional, y con m&aacute;s raz&oacute;n lo pueden efectuar el PODER JUDICIAL. </p>
<p>Por tanto, consideramos que ante esta EXMA. C&Aacute;MARA TERCERA DEL TRABAJO NO se han cumplido todos y cada una de los presupuestos del "PROCESO" establecido en el art. 6 inc. 2 partes "B" i), ii), "C" y "D". SE ha peticionado, obra abundantisima prueba cient&iacute;fica (certificados m&eacute;dicos, y pericial medicas rendida en autos) y TODAS resultan COICIDENTES y con debidos fundamentos cient&iacute;ficos y estudios m&eacute;dicos , que las dolencias del actora han sido por multifactores (obesidad, tabaquismo alcohol, hipertensi&oacute;n hipotiroidismo, etc.) sin poder establecerse concretamente su relaci&oacute;n con el trabajo ni con el supuesto estr&eacute;s del mismo. </p>
<p>Atento el an&aacute;lisis antes efectuado, debemos concluir que el caso de marras, en cuanto a las afecciones de la actora y en este caso concreto, debemos considerar a las dolencias NO HAN SIDO derivadas del trabajo y por tanto NO PODEMOS incluirlas como enfermedad profesional, seg&uacute;n el procedimiento del art. 6 inc. 2 reformado por el decreto nro. 1278/00 </p>
<p>Por tanto, consideramos que la incapacidad del actor a NO se relaciona con las actividades realizadas, no se ha probado el agente de riesgo estr&eacute;s, ni la dolencias infarto se encuentran contenida en la LRT y su incapacidad laborativa NO proveniente del trabajo, incluida en la ley 24557. </p>
<p>Por tanto el reclamo, en conclusi&oacute;n no resulta procedente dentro de esta normativa. </p>
<p>Destacamos que en otros casos de infarto de miocardio con otro tipo de plataforma f&aacute;ctica y elementos de prueba, hemos llegado a una conclusi&oacute;n diversa, atento las demostraciones y pruebas producidas lo justificaban. Al respecto puede confrontarse: autos nro.; " Belarde, Santos Oscar, c/ Provincia ART:S.A: p/ ord." </p>
<p>b) La ley 24557 y sus inconstitucionalidades: </p>
<p>La actora plantea la inconstitucionalidad de las normas de la ley 24557 por las razones que explicita. </p>
<p>Sin embargo, atento al resultado obtenido al comparara los elementos l&aacute;cticos con los probatorios, resulta la improcedencia de la demanda. </p>
<p>En consecuencia, resulta innecesario el tratamiento de las inconstitucionalidades deducidas y por tanto las mismas devienen en abstracto. </p>
<p>Destacamos que las referidas a los arts. 21, 22 y 46 ya fueron resueltas y las restantes se refieren a las indemnizaciones pretendidas. </p>
<p>. Intereses Res.414/99: Debe aplicarse la tasa de inter&eacute;s reglada por la Res.414/99 desde la fecha de determinaci&oacute;n de la incapacidad (marzo 2012) hasta el efectivo pago. </p>
<p>A todo evento es conveniente aclarar que no desconocemos el pronunciamiento del 15/5/17 por voto mayoritario de la Sala II de la SCJ de la Provincia Provincia in re "Galeno ART SA en J 26349 Cruz Pedro Juan c/Mapfre ART SA p/ Accidente p/REc.EXt. de Cas." en el cual se declar&oacute; la inconstitucionalidad de la Res.414/99 SRT y conden&oacute; el pago de la tasa de inter&eacute;s para prestamos de libre destino a 36 meses del BNA. Dicha doctrina no es de aplicaci&oacute;n obligatoria por no ser fallo plenario (art.6 ley 4969). Por lo que entendemos debe aplicarse la Res.414/99 que se encuentra vigente. </p>
<p>Sin embargo tal criterio no es uniforme. En fecha 6/9/2018 la Sala Segunda de la Excma. Suprema Corte de Justicia, en la causa n&deg; 13-02078712-5/1, caratulada: "CHALIER MARINA ESTEFANIA EN JUICIO N&deg; 150.970 "CHALIER MARINA ESTEFANIA C/ PREVENCION A.R.T. S.A. P/ ACCIDENTE" P/ REC.EXT.DE INSCONSTIT-CASACI&Oacute;N", se pronuncio por mayor&iacute;a por la aplicaci&oacute;n de la tasa activa seg&uacute;n la Resoluci&oacute;n 414/99 (modificada por Res. 287/2001), entre otros argumentos, por ser la ley especial a la que remite el art. 768 inc. b) del C&oacute;digo Civil y Comercial (antes art. 622 del C.Civil), y por considerar que el tema remite a las situaciones previstas en el art. 768 del C.C.y C. que dispone: Intereses moratorios. A partir de su mora el deudor debe los intereses correspondientes. La tasa se determina: a) por lo que acuerden las partes; b) por lo que dispongan las leyes especiales; c) en subsidio, por tasas que se fijen seg&uacute;n las reglamentaciones del Banco Central. En los casos comprendidos en la Ley de Riesgos del Trabajo, la situaci&oacute;n se encuentra prevista en el inciso "b)" intereses que dispongan las "leyes especiales". La norma aplicable al caso es la Res. 414/99 SRT que establece un ". inter&eacute;s equivalente al de la tasa activa mensual que percibe el Banco de la Naci&oacute;n Argentina para las operaciones de descuento de documentos, calculado desde que cada suma fue exigible hasta haber sido debidamente notificada la puesta a disposici&oacute;n de tal suma al beneficiario o abonada la prestaci&oacute;n.". </p>
<p>As&iacute; voto. </p>
<p>A LA MISMA CUESTION LOS SRES. JUECES DRES. ARROYO y CHIARPOTTI DIJERON: Que por fundamentos similares adhieren al voto que antecede. </p>
<p>SOBRE LA TERCERA CUESTION LA DRA. RAUEK DE YANZON DIJO: </p>
<p>Las costas por el rechazo de la acci&oacute;n se imponen en el orden causado atento que la jurisprudencia en tal sentido no es pacifica y actor pudo creerse con razon suficiente . Mora desde marzo del 2012. </p>
<p>As&iacute; voto. </p>
<p>A LA MISMA CUESTION LOS SRES. JUECES DRES. ARROYO y CHIARPOTTI DIJERON: Que por fundamentos similares adhieren al voto que antecede. </p>
<p>Por lo que el Tribunal, </p>
<p>RESUELVE: </p>
<p>I. Rechazar la demanda deducida por Beatriz Nilda Mini&ntilde;o contra Prevenci&oacute;n ART S.A: por la suma de PESOS DOSCIENTOS TREINTA MIL SETECIENTOS OCHENTA Y SIETE CON 15/100 ($230.787,15) en concepto de indemnizaci&oacute;n por enfermedad derivada del trabajo, con costas en el orden causado. </p>
<p>II. Diferir la regulaci&oacute;n de honorados hasta que exista base regulatoria firme. </p>
<p>III. Pract&iacute;quese liquidaci&oacute;n por el departamento contable. </p>
<p>COPIESE. REGISTRESE. NOTIFIQUESE. </p>
<p>&nbsp;</p>
<p>Firmado: </p>
<p>DRA. M&Oacute;NICA ARROYO - Camarista </p>
<p>DRA. INES RAUEK PIOVERA - Camarista </p>
<p>DR. MARCELO MAURICIO CHIARPOTTI VIGNONI - Juez Subrogante </p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
