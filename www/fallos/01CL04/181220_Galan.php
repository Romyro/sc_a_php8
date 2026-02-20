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
<title>Gal&aacute;n</title>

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
	<div class="expediente"> Gal&aacute;n Liliana Beatriz c/ Provincia A.R.T. S.A. s/ accidente</div>
	<div class="fecha">20/12/2018</div>
	<div class="tribunal">Cuarta C&aacute;mara del Trabajo de Mendoza </div>
		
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
						
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
<div id="texto" class="datos">
	<p>&nbsp;<br><b>Fallo</b></p>
	<p>En la Ciudad de Mendoza, a los 20 de Diciembre de 2018, se hace presente en la Sala Unipersonal de esta Excma. CUARTA CAMARA DEL TRABAJO - PRIMERA CIRCUNSCRIPCION DE MENDOZA, el/la Sr/a. Juez Dr/a. firmante, con el objeto de dictar sentencia definitiva en en el expediente con CUIJ N&deg; 13-03902683-4((010404-154862)), caratulado GALAN LILIANA BEATRIZ C/ PROVINCIA A.R.T. S.A. P/ ACCIDENTE, de cuyas constancias</p> 
<p>R E S U L T A: </p>
<p>I.- Que a fs. 31/39 se presenta la Sra. LILIANA BEATRIZ GAL&Aacute;N por intermedio de su apoderado y plantea demanda ordinaria en contra de PROVINCIA ART SA reclam&aacute;ndole la suma de $ 358.530,69 o lo que en m&aacute;s o en menos surja de la prueba a rendirse en autos, con m&aacute;s costas del juicio, en concepto de indemnizaci&oacute;n por accidente laboral.- </p>
<p>Relata que la trabajadora se desempe&ntilde;a en relaci&oacute;n de dependencia para el Ministerio de Seguridad de la Provincia de Mendoza, desde fecha 01 de Octubre de 1.994, desempe&ntilde;&aacute;ndose como Oficial Ayudante.- </p>
<p>Refiere que el d&iacute;a 09/11/2013, siendo las 12:05 aproximadamente, la actora se encontraba realizando sus tareas habituales, cuando tropieza con una baldosa suelta y cae de espalda, golpeando violentamente contra el piso.- </p>
<p>Afirma que, como consecuencia del accidente, la actora present&oacute; intenso dolor en Columna Cervical (CC), debido al movimiento brusco realizado, seguido de n&aacute;useas y mareos que le imped&iacute;an levantarse. Asimismo present&oacute; fuerte dolor en Columna Lumbosacra, con irradiaci&oacute;n de las molestias a MMII.- </p>
<p>Manifiesta que la Sra. Gal&aacute;n da aviso a su encargado, quien realiza la denuncia del siniestro en Provincia ART, siendo derivada a la Cl&iacute;nica Francesa, donde la atienden por guardia. All&iacute; solicitan Rx de cr&aacute;neo, CC y CLS y la medican con aines, indic&aacute;ndole reposo.- </p>
<p>Expresa que en fecha 12/11/2013, a la actora le es otorgada el alta m&eacute;dica por ART.- </p>
<p>Relata que desde Sanidad Policial, la trabajadora es derivada nuevamente a la ART, para continuar tratamiento.Que la actora reingresa, le repiten RX y le indican anti-inflamatorios v&iacute;a intramuscular y KFT.- </p>
<p>Se&ntilde;ala que en fecha 02/12/2013 se le otorga a la actora el alta m&eacute;dica definitiva por ART.- </p>
<p>Afirma que, despu&eacute;s de otorgada el alta m&eacute;dica, a causa de la persistencia del cuadro en columna cervical y lumbar, consult&oacute; con un m&eacute;dico particular, quien le solicit&oacute; Rx de CC y CLS, le indic&oacute; KFT y aines con vitamina B12. Que posteriormente le solicit&oacute; EMG de cuatro miembros y RMN de CLS, y debido a los resultados patol&oacute;gicos de los mismos indica hidroterapia.- </p>
<p>Contin&uacute;a diciendo que en fecha 17/04/2015, la trabajadora es citada a Junta M&eacute;dica en ART, llegando a un acuerdo de incapacidad laboral. Que desde all&iacute; es derivada a la SRT, donde deciden no homologar el acuerdo, conforme Dictamen de Comisi&oacute;n M&eacute;dica de fecha 26/05/2015.- </p>
<p>Asegura que, recientemente, el m&eacute;dico de cabecera de la Sra. Gal&aacute;n le ha solicitado Rx de CC y CLS para control y que la misma contin&uacute;a en tratamiento.- </p>
<p>Relata que la actora ha consultado con el Dr. Juan Antonio Tapia, especialista en Medicina Laboral, quien luego de varios ex&aacute;menes determin&oacute; que, producto del accidente en cuesti&oacute;n, la actora padece de una incapacidad f&iacute;sica permanente, definitiva y parcial de 28,50% como consecuencia de lumbociatalgia postraum&aacute;tica y cervicobraquialgia postraum&aacute;tica, lesiones sufridas por el accidente.- </p>
<p>Manifiesta que, a ra&iacute;z de las lesiones padecidas por el accidente de marras, la trabajadora presenta un cuadro cl&iacute;nico actual con cefalea y mareos asociados a dolor en columna cervical, que aumenta con los movimientos activos y pasivos, a la palpaci&oacute;n de m&uacute;sculos paravertebrales y presi&oacute;n digital de ap&oacute;fisis espinosas, asimismo refiere dolor muscular supraescapular bilateral, con irradiaci&oacute;n de las molestias a MMSS, con paresia y parestesias. Que la sensibilidad superficial al igual que la termoalg&eacute;sica y la profunda, esta estimada mediante el diapas&oacute;n, se encuentran disminuidas.Que tambi&eacute;n se observa reducci&oacute;n de fuerza (paresia) al realizar movimientos mediante la oposici&oacute;n y presenta limitaci&oacute;n funcional.- </p>
<p>Refiere que la actora presenta dolor de tipo punzante en regi&oacute;n lumbar, con irradiaci&oacute;n a miembros inferiores (MMII), que aumenta con bipedestaci&oacute;n prolongada y deambulaci&oacute;n, que cede con analg&eacute;sicos y reposo. Que tambi&eacute;n dice tener adormecimiento (parestesias) y disminuci&oacute;n de fuerza (paresia) de ambos miembros inferiores, a predominio izquierdo.- </p>
<p>Se&ntilde;ala que, al examen f&iacute;sico, la trabajadora presenta contractura de m&uacute;sculos dorsolumbares, con dolor a la palpaci&oacute;n y limitaci&oacute;n funcional. Que la maniobra de Lasegue es positiva a los 60&deg; a predominio izquierdo, con irradiaci&oacute;n del dolor a nalga y muslo homolaterales.- </p>
<p>Finalmente, afirma que atento a que la parte demandada no ha dado respuesta a los reclamos efectuados por la actora, interpone la presente demanda.- </p>
<p>Plantea inconstitucionalidad de los arts. 8 inc. 3, arts. 21 apartados 1&deg; y 2&deg;, art. 22 (y su reglamentaci&oacute;n) y art. 46 inc. 1&deg; de la Ley de Riesgos del Trabajo. </p>
<p>Practica liquidaci&oacute;n. Funda en derecho. Ofrece prueba. En cuanto a los intereses, solicita aplicaci&oacute;n de la tasa activa que prev&eacute; la Resoluci&oacute;n 414/99 de la SRT y la Resoluci&oacute;n N&deg; 104/98. Plantea la inconstitucionalidad de la Ley 7198. Formula reserva del caso federal. Peticiona.- </p>
<p>II.- A fs. 58/64 contesta demanda PROVINCIA ART SA.Consiente la competencia del Tribunal.- </p>
<p>Contesta demanda, realizando una negativa particular y general de los hechos invocados en la misma, que no sean expresamente reconocidos.- </p>
<p>Afirma que a ra&iacute;z del supuesto accidente sufrido por la actora, la ART demandada, sin reconocer la ocurrencia del hecho, desde un primer momento, le brind&oacute; las prestaciones en especie correspondientes, recibiendo la trabajadora la atenci&oacute;n y el tratamiento m&eacute;dico correspondiente, a trav&eacute;s de sus prestadores m&eacute;dicos, procediendo a rechazar el siniestro por detectar una patolog&iacute;a inculpable, sin relaci&oacute;n con el hecho denunciado.- </p>
<p>Niega valor probatorio a los certificados m&eacute;dicos acompa&ntilde;ados por la parte actora.- </p>
<p>Destaca que la trabajadora expresa que posee una incapacidad del 30% de la TO, lo cual a m&aacute;s de ser un exceso por las lesiones que se dicen padecidas, no fundamenta tal porcentaje, ni discrimina la asignaci&oacute;n por patolog&iacute;a y segmento corporal, lo que torna a tal porcentaje cuanto menos antojadizo.- </p>
<p>Opone defensa de falta de acci&oacute;n, toda vez que la actora no ha concurrido con anterioridad a la interposici&oacute;n de la demanda ante la Comisi&oacute;n M&eacute;dica.- </p>
<p>Plantea falta de obligaci&oacute;n legal de Provincia ART, ya que niega que exista una relaci&oacute;n de causalidad respecto de la existencia, origen y secuelas de las incapacidades que alega la actora y motivan el reclamo indemnizatorio.- </p>
<p>Explica alcance y naturaleza de las obligaciones de la ART.- </p>
<p>Contesta los planteos de inconstitucionalidad efectuados por la parte actora con respecto a la Ley 24.557.- </p>
<p>Impugna liquidaci&oacute;n. Solicita se aplique el tope legal establecido por el art. 14 de la LRT y el Decreto 1694/09.- </p>
<p>En subsidio, en caso de que se desestimen las defensas interpuestas, y se hiciera lugar a la acci&oacute;n promovida por la actora, deja planteada defensa subsidiaria del t&iacute;tulo. Asimismo, solicita se apliquen los intereses desde la fecha de la sentencia.- </p>
<p>Formula reserva de la cuesti&oacute;n federal. Ofrece prueba. Peticiona.- </p>
<p>III.- A fs. 66 la parte actora contesta el traslado dispuesto por el art. 47 del CPL.- </p>
<p>IV.- A fs.73 glosa auto admitiendo las pruebas ofrecidas por las partes y declarando inconstitucionalidad de los arts. 21, 22 y 46 de la Ley de Riesgos del Trabajo.- </p>
<p>A fs. 84/87 glosa pericia m&eacute;dica efectuada por el Perito Neur&oacute;logo Dr. Rub&eacute;n Cornejo, quien en su examen pericial considera que la actora presenta una incapacidad laboral parcial y permanente del 13,65 %, incluyendo en dicho porcentaje los factores de ponderaci&oacute;n.- </p>
<p>A fs. 89 obra impugnaci&oacute;n efectuada por la parte demandada de la pericia m&eacute;dica elaborada por el Dr. Rub&eacute;n Cornejo.- </p>
<p>A fs. 94/97 obra pericia m&eacute;dica efectuada por el Dr. Gustavo Ottaviani, quien concluye que la actora presenta una incapacidad parcial permanente del 14,72%. Considera que las lesiones que describe provocan dolor y limitaci&oacute;n funcional y que est&aacute;n relacionadas directamente y en un 80% con el accidente descripto y determinan una incapacidad, valorada seg&uacute;n Decreto 659/96 (Ley 24.557) del 14,72%. Asimismo afirma que no se observa signosintomatolog&iacute;a compatible con enfermedades reum&aacute;ticas metab&oacute;licas que puedan afectar los segmentos corporales lesionados, es decir no hay concausa.- </p>
<p>A fs. 104/105 la parte demandada impugna la pericia m&eacute;dica obrante en autos a fs. 94/97.- </p>
<p>A fs. 112 el Perito M&eacute;dico Dr. Gustavo Ottavian contesta la impugnaci&oacute;n efectuada a su informe pericial.- </p>
<p>A fs. 119 glosa acta que deja constancia de la realizaci&oacute;n de vista de causa., continuando la causa en sala unipersonal de la Dra. Marin&eacute;s Babugia.- </p>
<p>A fs. 120/124 obran los alegatos presentados por la parte actora.- </p>
<p>A fs. 125/126 obran los alegatos presentados por la parte demandada, llam&aacute;ndose los autos para dictar sentencia a fs. 129.- </p>
<p>Y CONSIDERANDO: </p>
<p>De conformidad con lo normado por el art. 69 del CPL, se procedi&oacute; a plantear y resolver las siguientes cuestiones: </p>
<p>PRIMERA CUESTION: Relaci&oacute;n de Aseguramiento. Competencia </p>
<p>SEGUNDA CUESTION: Pretensi&oacute;n Esgrimida. </p>
<p>TERCERA CUESTION: Costas. </p>
<p>A LA PRIMERA CUESTION LA DRA. MARIN&Eacute;S BABUGIA DIJO: </p>
<p>A LA PRIMERA CUESTION LA DRA.MARIN&Eacute;S BABUGIA DIJO: </p>
<p>El actor invoca en apoyo de las pretensiones deducidas a trav&eacute;s de la presente causa, la existencia de una relaci&oacute;n laboral, la extensi&oacute;n de la misma y una categor&iacute;a profesional determinada, extremos legales fundantes que recaen como peso probatorio sobre el accionante. </p>
<p>Las pruebas instrumentales (recibos de remuneraciones del actor), las estimo suficientes para establecer que queda acreditado el v&iacute;nculo laboral que uni&oacute; al actor con el empleador MINISTERIO DE SEGURIDAD DE LA PROVINCIA DE MENDOZA, y en consecuencia el car&aacute;cter de PROVINCIA A.R.T. S.A. co mo aseguradora de riesgos del trabajo contratada. (art. 21 y 22 y 46 in fine C.P.L). </p>
<p>Atento a que la parte actora plante&oacute; la inconstitucionalidad de los arts. 8, 21, 22 y 46 de la LRT, en concordancia con lo expuesto por el Fiscal de C&aacute;maras en su dictamen, Y siendo que fue declarada la inconstitucionalidad de los referidos art&iacute;culos, dada la naturaleza del reclamo y con fundamento en el art&iacute;culo 1 inc. 1 apartado h) del CPL. </p>
<p>AS&Iacute; VOTO. </p>
<p>A LA SEGUNDA CUESTION LA DRA. MARIN&Eacute;S BABUGIA DIJO: </p>
<p>1. El actor deduce pretensi&oacute;n reparatoria dentro del marco de la ley 24.557 en virtud de haber sufrido un accidente el d&iacute;a 9/11/2013 y seg&uacute;n certificado m&eacute;dico de fecha 04/02/2016 emitido por el Dr. Rub&eacute;n D. Tapia la actora padecer&iacute;a a consecuencia del mismo: cervicobraquialgia post traum&aacute;tica con alteraciones cl&iacute;nicas, radiogr&aacute;ficas y electromiagr&aacute;ficas y lumbociatalgia post traum&aacute;tica con alteraciones cl&iacute;nicas radiogr&aacute;ficas y electromiogr&aacute;ficas confiere un 28,5% de incapacidad ". </p>
<p>A fs. 7 glosa constancia de asistencia m&eacute;dica de la actora y fin de tratamiento en fecha 12/11/2013.Observo al respecto que el accidente fue sufrido el d&iacute;a 9/11/2013 y se le da el fin de tratamiento tres d&iacute;as despu&eacute;s, ello me indica la ligereza con la que se trat&oacute; este caso que seg&uacute;n puede leerse ambas pericias (neurol&oacute;gica y m&eacute;dica) en este expediente han constatada las consecuencias da&ntilde;osas del accidente. </p>
<p>2. La demandada reconoce la existencia del cobertura y el contratato de seguro y en su contesta niega todos los eventos relatados en la demanda como as&iacute; tambi&eacute;n el accidente sufrido por la actora, tal negativa podr&iacute;a ser tomada como infundada, ello en atenci&oacute;n al dictamen de Comisi&oacute;n M&eacute;dica que la misma ART demandada ha acompa&ntilde;ado, all&iacute; se especifica en las conclusiones " En la sesi&oacute;n ordinaria del 15/06/2015, la Comisi&oacute;n M&eacute;dica N&deg; 4 sustenta el criterio que, con los datos disponibles y del an&aacute;lisis de los factores etiog&eacute;nico, topogr&aacute;fico y cronol&oacute;gico, el/la Sra. Gal&aacute;n Liliana Beatriz sufri&oacute; un Accidente de Trabajo el 9/11/2013 que ocasion&oacute; cervicalgia y lumbalgia post traum&aacute;tica evolucionando, sin secuelas objetivables de acuerdo con estudios actualizados a la fecha de dictamen , por lo que no le genera incapacidad laborativa permanente ." </p>
<p>3. Cabe recordar el art. 46 , p&aacute;rrafo segundo del nuevo CPL, que expresa: " la negativa injustificada de la autenticidad de documentos atribuidos o de la recepci&oacute;n de correspondencia ser&aacute; juzgada como abusiva y el Juez deber&aacute; aplicar con especial rigor, las sanciones previstas por la legislaci&oacute;n de fondo ( art. 275 LCT) para los supuestos de conducta procesal temeraria y dilatoria." Si bien para el caso que me ocupa no se trata de una negativa de documentos, si de una negativa injustificada de un hecho, que incluso queda acreditado con documentos aportados por la demandada, por tanto dejo sentado el precedente como advertencia a la demandada a fin de evitar dilaciones innecesarias en casos similares al presente. </p>
<p>4.Ante la actitud de la demandada tal negativa pierde toda virtualidad atento lo expuesto, es decir en sede administrativa el evento da&ntilde;oso fue aceptado y no se le otorgaron las prestaciones m&eacute;dicas debidas . </p>
<p>As&iacute; tomar&eacute; la pericia neurol&oacute;gica ( por ser espec&iacute;fica) que glosa a fs. 84/87, la que se encuentra debidamente fundada en ex&aacute;men f&iacute;sico, antecedentes y estudios EMG, concluye que "dado los antecedentes, hechos, estudios y ex&aacute;men, realizados , se puede concluir que la actora Gal&aacute;n Liliana presento el d&iacute;a 9/11/2013 un accidente que le produjo politraumatismos quedando como secuela neurol&oacute;gica en el momento actual: lumbalgia post traum&aacute;tica con alteraciones cl&iacute;nics, EX y/o EMG leve o moderadas con 10% de incapacidad, (7% secuelar y 3% concausal) y asociado a una contusi&oacute;n cervical con una incapacidad laboral del 5%. Aplica incapacidad restante 5% del 90 %= 4,5 %. Por tanto arriba a un 11, 5 % de incapacidad parcial y permanente concluye finalmente el perito agregando factores de ponderaci&oacute;n que la trabajadora posee una incapacidad parcial y permanente del 13, 65 %. ( 10% de 11,5 %= 1,15 % dificultad para realizaci&oacute;n de tareas habituales m&aacute;s 1 por edad) </p>
<p>A fs. 94/97 glosa pericia m&eacute;dica que tambi&eacute;n rebela un porcentaje de incapacidad similar ( 14,72%). </p>
<p>Ante ello y con referencia al nexo de causalidad un concepto netamente jur&iacute;dico. Conforme los elementos de juicio referidos y las pruebas rendidas las que son cotejadas en su integralidad, no se puede descartar en este caso concreto la vinculaci&oacute;n entre las dolencias del actor detectadas por el perito m&eacute;dico y el accidente sufrido por el actor, en tanto debe tenerse presente que la relaci&oacute;n de causalidad es un concepto eminentemente jur&iacute;dico regulado por el derecho sustancial (art. 901 y conc.del C.C.). El nexo de causalidad debe ser valorado por el juzgador de acuerdo a las circunstancias propias de cada caso y no se prueba solamente mediante los ex&aacute;menes de los expertos m&eacute;dicos, sino que constituye una circunstancia que los jueces deben determinar sobre la base del c&uacute;mulo del material probatorio disponible, apreciado conjuntamente. </p>
<p>Por otra parte, considero que los fundamentos y las conclusiones del dictamen pericial re&uacute;nen todos los requisitos de l&oacute;gica, de t&eacute;cnica, de ciencia que para el caso pueden exigirse, por lo cual queda convencido de la certeza de esas conclusiones, no puede rechazarlas sin incurrir en arbitrariedad (Compendio de la Prueba Judicial-Tomo II, Hernando Devis Echand&iacute;a). </p>
<p>Siendo que se trata de un accidente de trabajo de fecha 9 de noviembre de 2013 es aplicable la Ley 26773 y sus resoluciones modificatorias. </p>
<p>Siguiendo la doctrina de la sentencia plenaria dictada por la Corte, con fecha 14 de mayo del 2015, en autos CUIJ: 13-00847437-5/1(012174-10964701), caratulados: "LA SEGUNDA ART S.A. EN J&deg; 20.018 "NAVARRO JUAN ARMANDO C/ LA SEGUNDA ART S.A. P/ ACCIDENTE" S/ INC. CAS", que sostuvo: "La ley 26.773 no es aplicable a las contingencias cuya primera manifestaci&oacute;n invalidante se produjo con anterioridad a la publicaci&oacute;n de la norma en el Bolet&iacute;n Oficial, con la excepci&oacute;n de lo dispuesto en los incisos 1&deg; y 7&deg; del art&iacute;culo 17 del mismo cuerpo legal", y siguiendo el reciente N&deg; 13-02068272-2/1, caratulada: "FEDERACION PATRONAL DE SEGUROS S.A. en J: 150.700 TABANI, GRACIELA C/ FEDERACION PATRONAL SEGUROS A.R.T. S.A. P/ INDEMNIZACION POR MUERTE S/ CAS", originario de la SCJM, 28/03/2016, de la Sala Segunda de la Excma. Suprema Corte de Justicia, que expresa "ergo, mismo criterio rige para las resoluciones de actualizaci&oacute;n que rigen la materia", corresponde aplicar la resoluci&oacute;n N&deg; 34/13 de la Secretar&iacute;a de Seguridad Social." </p>
<p>Lo cual, me indica que seg&uacute;n el art. 14 ap.2 a-) de la LRT, normativa citada, de acuerdo a la formulaci&oacute;n legal, tomando el IBM indicado en la demanda ante falta de prueba en contrario y seg&uacute;n los bonos de sueldo acompa&ntilde;ados, corresponde calcular con los siguientes par&aacute;metros 1,58(coeficiente de edad 65/41)x 53 x 12476,56 (IBM), x el porcentaje de incapacidad 13, 65%, arribo al resultado de $ 142613,43 y aplicando seg&uacute;n la fecha del accidente (9/11/2013), la Resoluci&oacute;n 34/2013, para el periodo entre el 1/09/2013 y 28/02/2014, que en su art. 4.b) para el caso concreto establece que la indemnizaci&oacute;n que corresponda no podr&aacute; ser inferior a $ 476649 por el porcentaje de incapacidad (x 13,65% =65062,58), siendo inferior el piso propuesto por tal Resoluci&oacute;n , no corresponde su aplicaci&oacute;n. </p>
<p>Hasta all&iacute; la indemnizaci&oacute;n asciende a la suma de $ 142613,43; a lo que debe adicionarse el 20% (para cubrir cualquier otro padecimiento) seg&uacute;n lo normado por el art. 3 de la Ley 26773 , debiendo adicionarse $ 28522,68, totaliza la indemnizaci&oacute;n por incapacidad laboral parcial y permanente del actor en la suma de PESOS CIENTO SETENTA Y UN MIL CIENTO TREINTA Y SEIS CON 11/100 ( $ 171136,11), a la fecha del accidente 9/11/2013. </p>
<p>Debiendo calcularse los intereses a partir de esa fecha (9/11/2013) , seg&uacute;n lo establecido en el punto siguiente. </p>
<p>Acorde al art. 82 del CPL y art.90.6 del CPC, corresponde que nos expresemos respecto de los intereses aplicables. </p>
<p>Sin lugar a dudas, el fallo plenario "La Segunda ART en Navarro" impone un cambio de criterio, pues ahora el monto no se actualiza a la fecha de sentencia como suced&iacute;a con la aplicaci&oacute;n del &iacute;ndice RIPTE. </p>
<p>Cabe en el tema citar la doctrina emanada de la Suprema Corte de Justicia de Mendoza en el fallo plenario "Aguirre" (SCJM, plenario, 28/05/2009, autos 93.319), por el cual se declar&oacute; la inconstitucionalidad de la Ley 7.198, y se estableci&oacute; la tasa activa cartera general nominal anual vencida a treinta d&iacute;as del Banco de la Naci&oacute;n Argentina (T.N.A.). </p>
<p>All&iacute;, adem&aacute;s, el tercer resolutivo estableci&oacute; "Los jueces tienen la obligaci&oacute;n de verificar si en cada caso en concreto la tasa activa que ordenen aplicar resulta razonable y conlleva un resarcimiento leg&iacute;timo y justo". </p>
<p>Bien se resolvi&oacute; que el resarcimiento debido por responsabilidad contractual o extracontractual comprende, adem&aacute;s del capital, los intereses correspondientes, porque &eacute;stos integran la indemnizaci&oacute;n, la que no estar&iacute;a completa o no ser&iacute;a plena si no se pagase una renta por el tiempo de la indisponibilidad del capital. Los intereses son los frutos civiles de aqu&eacute;l (art. 2424, C&oacute;d. Civil) y, como tales, son de car&aacute;cter accesorio (art. 2330, C&oacute;d. Civil). El inter&eacute;s es la renta del capital o la remuneraci&oacute;n que percibe el acreedor por la indisponibilidad temporaria del capital. Una indemnizaci&oacute;n sin inter&eacute;s no est&aacute; completa y, por lo tanto, no satisface el derecho constitucional del damnificado a una indemnizaci&oacute;n justa (art. 19 de la Constituci&oacute;n Nacional) (C&aacute;m. Apel. Trab. Trelew, Sala A, 27-05-09, "M., M. B c. L. ART SA" del voto de L&oacute;pez Mesa, ED, 8/1/10, p. 2; y 11/1/10, p.1). </p>
<p>Retomando el fallo plenario "Aguirre", el voto de la doctora A&iacute;da Kemelmajer de Carlucci se&ntilde;ala "Por lo tanto, el plenario cubre, entre otras, las obligaciones de origen contractual sin previsi&oacute;n sobre tasa de inter&eacute;s; las na cidas de la responsabilidad extracontractual (por ej., da&ntilde;os y perjuicios derivados de accidentes de tr&aacute;nsito), algunos casos de da&ntilde;os derivados del incumplimiento o cumplimiento contractual o estatutario (por ej., mala praxis profesional, contrato de transporte de personas y mercader&iacute;as, responsabilidad societaria, etc.); algunas de fuente legal (alimentos), etc.". </p>
<p>"Est&aacute; claro que muchos de esos cr&eacute;ditos exigen una protecci&oacute;n especial; as&iacute;, por ej., la reparaci&oacute;n correspondiente al da&ntilde;o producido por la mora en la satisfacci&oacute;n del cr&eacute;dito por alimentos nunca podr&iacute;a ser menor al valor que esos alimentos cubren m&aacute;s una tasa suficientemente reparadora; otro tanto puede decirse de da&ntilde;os causados a la integridad f&iacute;sica de una persona". </p>
<p>Siguiendo la l&iacute;nea argumental de la excelsa profesora, ninguna duda cabe en que estamos ante un supuesto de cr&eacute;ditos que exigen una protecci&oacute;n especial, pues nos encontramos ante da&ntilde;os causados a la integridad f&iacute;sica de una persona, que en definitiva la incapacitan. </p>
<p>Cabe a su vez resaltar que la tasa de inter&eacute;s que establece la resoluci&oacute;n 414/99 de la Superintendencia de Riesgos del Trabajo, configura una tasa establecida para el pago en tr&aacute;mites administrativos, de aplicaci&oacute;n usual por intermedio de la analog&iacute;a (art. 16 del C&oacute;d. Civil). </p>
<p>En este sentido se ha pronunciado recientemente la Suprema Corte bonaerense al expresar "La situaci&oacute;n es clara en el esquema del procedimiento administrativo de la Ley de Riesgos del Trabajo, toda vez que el dispositivo adopta como pauta el pronunciamiento del organismo t&eacute;cnico pertinente que la ley establece para la determinaci&oacute;n de la existencia y porcentaje de la incapacidad del trabajador" (SCBA, 23-04-2014, "M. O. E. c. Fisco de la Provincia de Buenos Aires y otro s/acc. de trabajo", L.113.328, TySS, mayo 2014, 5). </p>
<p>Por otro lado, cabe nuevamente traer a colaci&oacute;n el plenario "Aguirre" en cuanto prev&eacute; "Para verificar si se han vulnerado los principios que surgen del sistema jur&iacute;dico, el juez podr&aacute; tener en cuenta no s&oacute;lo los &iacute;ndices emanados de los organismos p&uacute;blicos oficiales, sino de otras instituciones confiables (asociaciones de consumidores, facultades de econom&iacute;a de universidades p&uacute;blicas y privadas, etc.) en apreciaci&oacute;n de la realidad econ&oacute;mica" (voto de la doctora A&iacute;da Kemelmajer de Carlucci). </p>
<p>En conclusi&oacute;n, siguiendo al reciente precedente de nuestro Superior Tribunal "En este sentido, la tasa de inter&eacute;s del Banco de la Naci&oacute;n Argentina ("Naci&oacute;n personales libre destino) a 36 meses, es la que abarca mayor espectro de la poblaci&oacute;n vulnerable que reclama por sus cr&eacute;ditos laborales en pos de su propia subsistencia, y es la que da mejor respuesta a las necesidades de la parte demandante y que agrava la situaci&oacute;n del deudor moroso y reticente." (causa N&deg; CUIJ N&deg; 13-00844567-7/1 caratulada: "GALENO A.R.T. S.A. EN J&deg; N&deg; 26.349 "CRUZ, PEDRO JUAN C/ MAPFRE A.R.T. S.A. P/ ACCIDENTE" S/ RECURSO EXT. DE CASACION.(15/05/2017)" </p>
<p>Trat&aacute;ndose de un cr&eacute;dito alimentario susceptible de protecci&oacute;n especial corresponde utilizar la tasa de inter&eacute;s nominal que el Banco Naci&oacute;n Argentina aplica para operaciones de pr&eacute;stamos para libre destino hasta 36 meses desde que los cr&eacute;ditos fueron exigibles (9/11/2013) y hasta su efectivo pago o bien utilizar la tasa disponible y vigente al momento de practicar liquidaci&oacute;n. </p>
<p>A LA TERCERA CUESTION LA DRA MARINES BABUGIA DIJO: </p>
<p>Las costas, siguiendo el principio chiovendano de la derrota en juicio, se imponen a cargo de la demandada . (arts. 31 C.P.L. y arts.35 y 36 C.P.C.) </p>
<p>ASI VOTO. </p>
<p>Con lo que se dio por terminado el acto, pas&aacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta. </p>
<p>MENDOZA, 20 de diciembre de 2018 </p>
<p>Y VISTOS: </p>
<p>RESUELVE: </p>
<p>1-) Hacer lugar a la demandada deducida por la Sra. GALAN LILIANA BEATRIZ, condenando a la demandada PROVINCIA A.R.T. S.A. al pago de PESOS CIENTO SETENTA Y UN MIL CIENTO TREINTA Y SEIS CON 11/100 ( $ 171136,11), en concepto de indemnizaci&oacute;n por incapacidad parcial permanente y definitiva (13,65% - comprensiva de dolencia lumbar y cervicalgia -), en el plazo de CINCO DIAS de quedar firme y ejecutoriada la presente sentencia, con m&aacute;s la suma de intereses a calcularse seg&uacute;n la segunda cuesti&oacute;n. CON COSTAS A CARGO DE LA DEMANDADA. </p>
<p>2-) Rem&iacute;tase a Contadur&iacute;a de C&aacute;maras a fin de practicar liquidaci&oacute;n final seg&uacute;n lo expuesto en la segunda cuesti&oacute;n. </p>
<p>3-) Diferir la regulaci&oacute;n de honorarios y determinaci&oacute;n de los gastos caus&iacute;dicos por Secretar&iacute;a del Tribunal. </p>
<p>4-) Emplazar a la demandada para que en el t&eacute;rmino de DIEZ DIAS abone el aporte de la ley 5059; la tasa de justicia pertinente; y cumpla con lo dispuesto por el art. 96 inc. g de la ley 4976. </p>
<p>6-) Notif&iacute;quese la presente resoluci&oacute;n a la Caja Forense, Direcci&oacute;n General de Rentas, Colegio de Abogados y S.R.T. </p>
<p>REGISTRESE, NOTIFIQUESE y CUMPLASE. </p>
<p>Notif&iacute;quese. </p>
<p>MDB </p>
<p>Firmado: </p>
<p>DRA. MARINES DOLORES BABUGIA </p>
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
