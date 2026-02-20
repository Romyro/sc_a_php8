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
<title>Galigniana</title>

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
	<div class="expediente">Cuello V&iacute;ctor Hugo c/ Galigniana Agroqu&iacute;mica S.R.L. s/ despido</div>
	<div class="fecha">05/12/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">
		
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> <span class="cita azul">- Cita: MJ-JU-M-116109-AR | MJJ116109 | MJJ116109</span></p>
			<p class="azul">RECHAZO DE LA DEMANDA - CONTRATO DE TRABAJO - DESPIDO CON CAUSA - INJURIA LABORAL - P&Eacute;RDIDA DE CONFIANZA</p>
			<p>Legitimidad del despido causado del trabajador que arroj&oacute; un l&iacute;quido inflamable sobre el piso del dep&oacute;sito cuya limpieza ten&iacute;a a su cargo, poniendo en peligro los bienes de la empresa y su seguridad.</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Se ajust&oacute; a derecho el despido causado decidido por la empleadora, pues surge probado que el actor, con una antig&uuml;edad de once a&ntilde;os en la empresa, estuvo a cargo de la limpieza del dep&oacute;sito y que el d&iacute;a en cuesti&oacute;n ten&iacute;a en su poder un bid&oacute;n con gasoil y que arroj&oacute; ese l&iacute;quido inflamable sobre el piso del dep&oacute;sito ante la presencia de un superior, un compa&ntilde;ero de trabajo y un cliente, no pudiendo desconocer el potencial peligro que su conducta podr&iacute;a traer aparejado para la empresa, en un lugar rodeado de material de f&aacute;cil combusti&oacute;n. </p>
				<p>2.-La p&eacute;rdida de confianza es un factor subjetivo que justifica la ruptura de la relaci&oacute;n laboral, y tal estado puede derivar de hechos objetivos que en s&iacute; mismos pueden ser injuriantes y, por tanto, justificables del despido, toda vez que este hecho objetivo frustra las expectativas que se ten&iacute;a de esa persona como fiel, leal y confiable. <br>
				</p>
			</div>
	  </div>
		
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
	<p>&nbsp;<br><b>Fallo</b></p>
	
	<p>En Mendoza, al 05 de diciembre de 2018, reunida la Sala Segunda de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa N&deg; 13-04344949-9/1, caratulada: "GALIGNIANA AGROQUIMICA S.R.L. EN J&deg; 14.415 "CUELLO VICTOR HUGO C/ GALIGNIANA AGROQUIMICA S.R.L. P/ DESPIDO" P/ RECURSO EXTRAORDINARIO PROVINCIAL". </p>
<p>De conformidad con lo decretado a fojas 71 qued&oacute; establecido el siguiente orden de estudio en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal: primero: DR. MARIO DANIEL ADARO; segundo: DR. JOS&Eacute; V. VALERIO; tercero: DR. OMAR ALEJANDRO PALERMO. </p>
<p>ANTECEDENTES: </p>
<p>A fs. 17/40 vta. Galigniana Agroqu&iacute;mica S.R.L., por intermedio de su apoderado, interpuso recurso extraordinario provincial contra la sentencia dictada a fs.176 de los autos N&deg; 14.415 caratulados "Cuello V&iacute;ctor Hugo c/Galigniana Agroqu&iacute;mica S.R.L. p/despido", originarios de la Excma. C&aacute;mara Primera del Trabajo de la Cuarta Circunscripci&oacute;n Judicial. </p>
<p>A fs. 49 se admiti&oacute; formalmente el recurso interpuesto, se orden&oacute; la suspensi&oacute;n de los procedimientos en la causa principal y se corri&oacute; traslado a la parte contraria quien contest&oacute; a fs. 51/58 vta.de autos. </p>
<p>A fs. 65/66 se agreg&oacute; el dictamen del Procurador General quien sostuvo que el recurso planteado debe ser rechazado. </p>
<p>A fs. 71 se llam&oacute; al Acuerdo para sentencia y, se dej&oacute; constancia del orden de estudio de la causa por parte de los Se&ntilde;ores Ministros del Tribunal. </p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver: </p>
<p>PRIMERA: &iquest;Es procedente el recurso interpuesto? </p>
<p>SEGUNDA: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde? </p>
<p>TERCERA: Pronunciamiento sobre costas. </p>
<p>SOBRE LA PRIMERA CUESTION EL DR. MARIO DANIEL ADARO, dijo: </p>
<p>I. La sentencia de C&aacute;mara hizo lugar a la demanda incoada por el actor contra de Galigniana Agroqu&iacute;mica S.R.L., por el monto all&iacute; determinado. </p>
<p>Para as&iacute; decidir, en lo que aqu&iacute; respecta, el Tribunal de origen dijo: </p>
<p>1.De las pruebas analizadas surgi&oacute; que el despido dispuesto por la empleadora fue comunicado al trabajador mediante acta notarial, en la que se consign&oacute; como causales de extinci&oacute;n del v&iacute;nculo, dos conductas que constituyen injuria grave. La primera por una conducta sospechosa: al tratar de ocultar un bid&oacute;n de 5 litros y al ser preguntado sobre el contenido y finalidad del mismo, no supo en principio que responder y luego inform&oacute; que era de gasoil para limpiar el piso; y la segunda en derramarlo y arrojarlo al piso, lo que no est&aacute; permitido por la empresa, por cuestiones de seguridad de las personas y bienes. </p>
<p>a. La se&ntilde;alada "conducta sospechosa", en las circunstancias relatadas en la comunicaci&oacute;n de despido, no result&oacute; acreditada. No obstante ello, entendi&oacute; que no revisti&oacute; la calidad de una injuria para resolver el v&iacute;nculo laboral con causa, m&aacute;xime que la propia accionada sostuvo que jam&aacute;s se lo acus&oacute; de querer llev&aacute;rselo a su domicilio sin pagarlo. </p>
<p>b. En relaci&oacute;n a la segunda conducta reprochada no result&oacute; ser un hecho controvertido, esto es que el actor esparci&oacute; gasoil en el dep&oacute;sito; sin que se haya probado la prohibici&oacute;n de limpiar el piso del mismo con gasoil, ello a partir de las contradicciones de los testigos. </p>
<p>2. El informe del t&eacute;cnico en Higiene y Seguridad, acompa&ntilde;ado por la accionada, dio cuenta que no deb&iacute;a utilizarse gasoil ni otro tipo de l&iacute;quidos inflamables para realizar cualquier tipo de limpieza de pisos, debiendo utilizarse un producto fabricado y certificado espec&iacute;ficamente para esa tarea.Sin perjuicio de ello, la propia empresa violaba esas advertencias, toda vez que permit&iacute;a esa pr&aacute;ctica en los pisos del play&oacute;n, lo que implicaba un riesgo para s&iacute;, al igual que mantener dentro del establecimiento un tambor con combustible. </p>
<p>Entendi&oacute; entonces acreditado el peligro de utilizar gasoil en el piso del dep&oacute;sito, como en cualquier otro del establecimiento como conducta permitida por la empresa. </p>
<p>De lo que consider&oacute; que a los efectos de la extinci&oacute;n, la conducta devino desproporcionada, al tratarse de un trabajador sin antecedentes, con m&aacute;s de diez a&ntilde;os de antig&uuml;edad. </p>
<p>II. Contra dicha decisi&oacute;n la parte demandada interpuso recurso extraordinario provincial. </p>
<p>1. Funda el recurso en lo dispuesto en los incisos a), b) c), d) y g) del art&iacute;culo 145 del C.P.C.C.yT. y manifiesta que el tribunal afect&oacute; su derecho de defensa y el debido proceso, puesto que no analiz&oacute; sus defensas, como as&iacute; tampoco la totalidad de las causales del despido, omiti&oacute; prueba fundamental y efectu&oacute; un an&aacute;lisis arbitrario de la misma. </p>
<p>A ese fin analiza las causales de despido invocadas por el empleador y las pruebas que considera omitidas por el tribunal. </p>
<p>Expone la argumentaci&oacute;n que avala su postura de p&eacute;rdida de confianza y el peligro para los bienes de la empresa generados en la conducta del actor que invoc&oacute;. </p>
<p>Sin perjuicio de ello, especifica los siguientes agravios: </p>
<p>a.Arbitrariedad por incongruencia: </p>
<p>Reitera que el tribunal no se expidi&oacute; sobre las defensas esgrimidas por la recurrente, que omiti&oacute; valorar la generaci&oacute;n de riesgo a la seguridad de las personas y bienes de la empresa, p&eacute;rdida de confianza, violaci&oacute;n al principio de buena fe y a los deberes de cumplimiento de &oacute;rdenes e instrucciones, de colaboraci&oacute;n, solidaridad, y fidelidad. </p>
<p>Agrega que no ponder&oacute; hechos probados y prueba fundamental como acta notarial de despido donde reconoce la forma de limpieza del dep&oacute;sito; acta notarial de constataci&oacute;n que dio cuenta del derrame; reconocimiento del actor del procedimiento de limpieza conforme a lo se&ntilde;alado por la empleadora; inspecci&oacute;n ocular que dio cuenta del dep&oacute;sito y de la mercader&iacute;a en riesgo; informe t&eacute;cnico de higiene y seguridad de parte y pericia en higiene y seguridad producida en los autos principales; y testimoniales de los Sres. Garc&iacute;a, Bergam&iacute;n, Mu&ntilde;oz y Ram&iacute;rez - testigos de la parte demandada. </p>
<p>b. Arbitrariedad por razonamiento grosero e il&oacute;gico. </p>
<p>(i) Omisi&oacute;n de prueba relevante: se&ntilde;ala el plexo probatorio omitido, en coincidencia con los elementos antes se&ntilde;alados. </p>
<p>(ii) An&aacute;lisis arbitrario de la prueba: efect&uacute;a su ponderaci&oacute;n respecto del informe t&eacute;cnico en higiene y seguridad y de la declaraci&oacute;n de los testigos de la actora. Respecto de estos &uacute;ltimos se&ntilde;ala que dieron cuenta de un procedimiento de limpieza en contradicci&oacute;n a lo reconocido por el actor, lo que evidencia la falsedad de los dichos. </p>
<p>(iii) Interpretaci&oacute;n err&oacute;nea del art&iacute;culo 242 de la Ley de Contrato de Trabajo, falta de aplicaci&oacute;n de los principios primac&iacute;a de la realidad, buena fe y razonabilidad y de los art&iacute;culos 62, 63, 84, 85, 86 de la normativa antes se&ntilde;alada. </p>
<p>Funda en jurisprudencia y hace reserva de caso federal. </p>
<p>III. Anticipo que si mi voto es compartido por mis distinguidos colegas de Sala el recurso prosperar&aacute;. </p>
<p>1.En primer lugar, advierto que, no obstante el tratamiento otorgado a la causal de despido por el tribunal de origen, la parte empleadora fund&oacute; la desvinculaci&oacute;n del actor en la existencia de p&eacute;rdida de confianza que impide la prosecuci&oacute;n del v&iacute;nculo en raz&oacute;n de diferentes hechos que acaecieron en el seno de la empresa. </p>
<p>2. Como reiteradamente se ha sostenido el demandado tiene la carga de acreditar los hechos objetivos injuriantes que motivaren la causal "p&eacute;rdida de confianza" esgrimida por la empleadora.(arg. arts. 242, 243 cc. y ss. L.C.T.) </p>
<p>As&iacute; se ha se&ntilde;alado que: ".La p&eacute;rdida de confianza es un factor subjetivo que justifica la ruptura de la relaci&oacute;n laboral, tal estado puede derivar de hechos objetivos que en s&iacute; mismos pueden ser injuriantes y, por tanto, justificables del despido, toda vez que este hecho objetivo frustra las expectativas que se ten&iacute;a de esa persona como fiel, leal y confiable. Es decir que no se trata de una causal aut&oacute;noma de despido, pero si el trabajador incurre en incumplimiento concreto que, teniendo en cuenta el tipo de tareas desempe&ntilde;adas, genera dudas al empleador respecto a su lealtad y fidelidad en el futuro, podr&iacute;a justificar un despido de este tipo; debiendo el empleador probar fehacientemente el hecho desleal y sus alcances, no bastando las meras conjeturas." (LS 468-241, adem&aacute;s, SCJ II, 24/09/2015, expediente caratulado: "Chacon Juan Carlos En J&deg; 23235 Larrousse Lorena Alejandra C/ Chacon Juan Carlos P/ Despido S/ Inc. Cas. P/ Rec.Ext.De Insconstit-Casaci&oacute;n", entre otros). </p>
<p>3.Por ello, corresponde discernir los hechos objetivos invocados como fundantes de la causal p&eacute;rdida de confianza y su acreditaci&oacute;n en autos por parte de la empleadora, como tambi&eacute;n sus consecuencias respecto del cumplimiento de los deberes de colaboraci&oacute;n, buena fe, diligencia, y dem&aacute;s, vigente en la relaci&oacute;n de trabajo e invocados por la empleadora. </p>
<p>A partir de tal premisa advierto como hechos reconocidos por las partes y ratificados por las declaraciones testimoniales, que el actor, con una antig&uuml;edad de 11 a&ntilde;os en la empresa, estuvo a cargo de la limpieza del dep&oacute;sito; que el d&iacute;a 22 de enero del 2016 ten&iacute;a en su poder un bid&oacute;n con gasoil y que arroj&oacute; ese l&iacute;quido inflamable sobre el piso del dep&oacute;sito ante la presencia de un superior, un compa&ntilde;ero de trabajo y un cliente - no sobre un lampazo como reiteradamente se alude en los testimonios. </p>
<p>Asimismo, resulta imprescindible considerar que el lugar donde se derram&oacute; el l&iacute;quido inflamable antes se&ntilde;alado es un dep&oacute;sito cerrado y con mercader&iacute;a inflamable, lo cual fue ratificado por los testigos de ambas partes, acta de constataci&oacute;n cuya copia se encuentra agregada a fs. 28/30 de los autos principales, informes t&eacute;cnicos agregados en autos tanto por la parte demandada- obrante a fs. 31/34 del expediente principal - como del perito t&eacute;cnico en higiene y seguridad - fs. 134 de esos obrados- y fotograf&iacute;as cuyas copias se encuentran agregadas a fs. 39/44 del principal y que fueran reconocidas por los testigos en la audiencia de vista de causa. </p>
<p>Destaco adem&aacute;s que, no obstante la negativa posterior de los hechos detallados en el acta notarial de notifica ci&oacute;n del despido justificado de fecha 26 de enero del 2016, los mismos resultaron acreditados. </p>
<p>4. Las circunstancias detalladas me permiten concluir que un empleado con una funci&oacute;n espec&iacute;fica y de la antig&uuml;edad del Sr.Cuello no pudo desconocer el potencial peligro que su conducta o accionar podr&iacute;a traer aparejado para la empresa; en ese lugar y en las condiciones antes descriptas, rodeado de material de f&aacute;cil combusti&oacute;n, no obstante la falta de acreditaci&oacute;n de tal prohibici&oacute;n expresa. </p>
<p>Es en esta instancia donde la buena fe, colaboraci&oacute;n y diligencia- 62, 63 y 84 y concordantes de la Ley de Contrato de Trabajo-, pautas o criterios de interpretaci&oacute;n de la conducta de las partes en un contrato de trabajo, cobran relevancia a los efectos de ponderar el accionar del dependiente, no s&oacute;lo ante el posible incumplimiento a un determinado procedimiento de limpieza, sino por sobre todo cuando un acto aislado imprudente puede poner en peligro la seguridad de las personas, m&aacute;s que los bienes de la empresa. </p>
<p>Tales deberes fueron especialmente considerados por la parte empleadora en la oportunidad de la desvinculaci&oacute;n y, como refiere el recurrente, no fueron debidamente abordados y ponderados por el tribunal de m&eacute;rito en su pronunciamiento. </p>
<p>Por &uacute;ltimo, se&ntilde;alo que el an&aacute;lisis de la causal de despido debi&oacute; centrarse en la efectiva ponderaci&oacute;n de los hechos objetivos como fundantes de la causal p&eacute;rdida de confianza, y no en el procedimiento de limpieza de las diferentes instalaciones de la empresa. </p>
<p>5. Consecuentemente, advierto que las conductas se&ntilde;aladas, especialmente la de arrojar combustible en el dep&oacute;sito, demostraron un concreto incumplimiento de los deberes de diligencia, dedicaci&oacute;n y colaboraci&oacute;n por parte del trabajador que justificaron la causal de despido p&eacute;rdida de confianza. </p>
<p>Agrego, adem&aacute;s, que no comparto la posici&oacute;n del sentenciante respecto de la valoraci&oacute;n de la antig&uuml;edad del accionante en su puesto de trabajo, en tanto considero que la misma genera un mayor conocimiento de la realidad de la empresa y, por lo tanto, una mayor responsabilidad en su accionar y sus posibles consecuencias. </p>
<p>6. En raz&oacute;n de las consideraciones expuestas y si mi opini&oacute;n es compartida por mis distinguidos colegas de sala, el recurso prospera. </p>
<p>AS&Iacute; VOTO. </p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V.VALERIO adhiere por sus fundamentos al voto que antecede. </p>
<p>SOBRE LA SEGUNDA CUESTION EL DR. MARIO DANIEL ADARO, dijo: </p>
<p>IV. Atento al resultado arribado en la primera cuesti&oacute;n, y lo dispuesto por el art. 150 del C&oacute;digo Procesal Civil, Comercial y Tributario de Mendoza, corresponde revocar la sentencia dictada a fs. 176 de los autos N&deg; 14.415 caratulados "Cuello V&iacute;ctor Hugo c/Galigniana Agroqu&iacute;mica S.R.L. p/despido", originarios de la Excma. C&aacute;mara Primera del Trabajo de la Cuarta Circunscripci&oacute;n Judicial. </p>
<p>1. Conforme a lo expuesto el despido del actor result&oacute; justificado, por lo que los rubros reclamados: indemnizaci&oacute;n por antig&uuml;edad, indemnizaci&oacute;n sustitutiva de preaviso, integraci&oacute;n del mes de despido- art&iacute;culos 245, 232 y 233 Ley de Contrato de Trabajo, respectivamente, y multa establecida por el art&iacute;culo 2 de la ley 25.323, resultan improcedentes y deben ser rechazados. </p>
<p>2. Por consiguiente, considero que la demanda debe rechazarse en todas su partes con costas en el orden causado en tanto el actor tuvo raz&oacute;n probable para litigar (arg. art. 31 C.P.L.). </p>
<p>3. A los efectos de las costas en el proceso deber&aacute; tenerse en cuenta el monto demandado m&aacute;s intereses conforme a la doctrina legal del fallo plenario "Lencinas". </p>
<p>4. Por lo expuesto, el resolutivo de la sentencia quedar&aacute; redactado en los siguientes t&eacute;rminos: "RESUELVE: I.- Rechazar en todas sus partes la demanda promovida por V&iacute;ctor Hugo Cuello contra Galigniana Agroqu&iacute;mica S.R.L. II. Imponer las costas en el orden causado, III. Diferir la regulaci&oacute;n de honorarios para su oportunidad. IV.- EMPLAZAR a las partes el t&eacute;rmino de DIEZ (10) D&Iacute;AS para abonar el Aporte Ley 5059 y en el t&eacute;rmino de TREINTA (30) D&Iacute;AS el Derecho Fijo y la Tasa de Justicia, todo bajo apercibimiento de ley, a partir de la liquidaci&oacute;n. V. NOTIF&Iacute;QUESE al Colegio de abogados, ATM, Caja Forense. C&Oacute;PIESE. NOTIF&Iacute;QUESE. REG&Iacute;STRESE." </p>
<p>ASI VOTO. </p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V.VALERIO adhiere al voto que antecede. </p>
<p>SOBRE LA TERCERA CUESTION EL DR. MARIO DANIEL ADARO, dijo: </p>
<p>V. Las costas corresponde sean impuestas en el orden causado (arg. art. 36. C.P.C.C.yT.) </p>
<p>AS&Iacute; VOTO. </p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que antecede. </p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta: </p>
<p>SENTENCIA: </p>
<p>Y VISTOS: </p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Segunda de la Excma. Suprema Corte de Justicia fallando en definitiva, </p>
<p>RESUELVE: </p>
<p>I) Hacer lugar al recurso extraordinario provincial interpuesto a fs. 17/40 vta. contra la sentencia dictada a fs.176 de los autos N&deg; 14.415 caratulados "Cuello V&iacute;ctor Hugo c/Galigniana Agroqu&iacute;mica S.R.L. p/despido", originarios de la Excma. C&aacute;mara Primera del Trabajo de la Cuarta Circunscripci&oacute;n Judicial. En consecuencia, el decisorio quedar&aacute; redactado en la forma determinada en la segunda cuesti&oacute;n. </p>
<p>II) Imponer las costas en el orden causado (art&iacute;culo 36 del C.P.C.C.yT.). </p>
<p>III) Diferir la regulaci&oacute;n de honorarios para su oportunidad. </p>
<p>IV) Empl&aacute;zase a Galigniana Agroqu&iacute;micos S.R.L, en el t&eacute;rmino de TRES (3) D&Iacute;AS, para que denuncie su N&deg; CUIT, N&deg; de C.B.U., Banco, Sucursal, tipo y N&deg; de cuenta, a fin de efectuar la devoluci&oacute;n de la suma de $5.000 (pesos cinco mil), en concepto de dep&oacute;sito en garant&iacute;a y con imputaci&oacute;n a la boleta obrante a fs. 43. </p>
<p>NOTIF&Iacute;QUESE. </p>
<p>DR. MARIO DANIEL ADARO </p>
<p>Ministro </p>
<p>DR. JOS&Eacute; V. VALERIO </p>
<p>Ministro </p>
<p>CONSTANCIA: Se deja constancia que la presente resoluci&oacute;n, no es suscripta por el Dr. Omar Alejandro Palermo por encontrarse en uso de licencia (art. 88 apart. III del C.P.C.C.y T.). Secretar&iacute;a, 05 de diciembre de 2018.</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
