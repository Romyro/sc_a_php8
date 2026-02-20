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
<title>Transporte</title>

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
html body div#texto.datos p i{font-size:inherit; }
</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">Transportes General Bartolome Mitre SRL en J: 152.959 &quot;Rodr&iacute;guez Omar Manuel c/ Transportes Gral Bartolom&Eacute; Mitre SRL p/ diferencias salariales&quot; p/ rec.ext.de insconstit casaci&Oacute;n</div>
	<div class="fecha">04/09/2018</div>
	<div class="tribunal">Suprema Corte de Justicia - Sala Segunda - Mendoza </div>
		
	<div id="ediOrigen">
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo cita">AAAC3C</span></p>
			<p class="celeste">JORNADA LABORAL. Consideraciones de la Suprema Corte de Justicia de Mendoza respecto al trabajo realizado en horas suplementarias.</p>
			<p>Causa n&deg; 13-03696825-1/2 - &ldquo;Transportes General Bartolome Mitre SRL en J: 152.959 &ldquo;Rodr&iacute;guez Omar Manuel c/ Transportes Gral Bartolom&eacute; Mitre SRL p/ diferencias salariales&rdquo; p/ rec.ext.de insconstit casaci&oacute;n&rdquo;</p>
			<div class="sumarios">
				<p class="azul">JORNADA LABORAL. Trabajo realizado fuera de la jornada legal. Interpretaci&oacute;n restrictiva. HORAS EXTRA. EXISTENCIA Y HABITUALIDAD QUE DEBE SER PROBADA POR EL TRABAJADOR. Horas suplementarias reconocidas por el Tribunal que no resultan de los elementos probatorios de la causa. Recursos extraordinarios de inconstitucionalidad y casaci&oacute;n. Admisi&oacute;n. Se anula la sentencia </p>
				<p>&ldquo;En reiteradas oportunidades esta Sala ha sostenido que: &ldquo;El trabajo realizado fuera de la jornada legal debe ser interpretado restrictivamente, y quienes reclaman horas extras cargan con la prueba de las mismas, ya que no rige la presunci&oacute;n prevista para la jornada legal y que su existencia y habitualidad debe ser probada por el actor. Es decir que es carga probatoria del actor, y debe ser demostrado de manera cabal la efectiva realizaci&oacute;n de horas extras y de que las mismas adeudan LS 458-062&rdquo;. Consecuentemente, es al actor al que se le impone la carga de demostraci&oacute;n de las horas suplementarias reclamadas y su habitualidad.&rdquo; </p>
		  </div>
	  </div>	
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
<div id="texto" class="datos">
		<p>SUPREMA CORTE DE JUSTICIA - SALA SEGUNDA</p>
	<p>PODER JUDICIAL MENDOZA</p>
	<p>foja: 66</p>
	<p>CUIJ: 13-03696825-1/2((010406-152959))</p>
	<p>TRANSPORTES GENERAL BARTOLOME MITRE SRL EN J: 152959 "RODRIGUEZ OMAR MANUEL C/ TRANSPORTES GRAL BARTOLOME MITRE SRL P/ DIFERENCIAS SALARIALES" (152959) P/ REC.EXT.DE INSCONSTIT-CASACI&Oacute;N</p>
	<p>*104347897*</p>
	<p>En Mendoza, al 04 de septiembre de 2018, reunida la Sala Segunda de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa N&deg; 13-03696825-1/2, caratulada: &ldquo;TRANSPORTES GENERAL BARTOLOME MITRE SRL EN J: 152.959 &ldquo;RODRIGUEZ OMAR MANUEL C/ TRANSPORTES GRAL BARTOLOME MITRE SRL P/ DIFERENCIAS SALARIALES&rdquo; P/ REC.EXT.DE INSCONSTIT-CASACI&Oacute;N&rdquo;.</p>
	<p>De conformidad con lo decretado a fojas 65 qued&oacute; establecido el siguiente orden de estudio en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal: primero: DR. MARIO DANIEL ADARO; segundo: DR. JOS&Eacute; V. VALERIO; tercero: DR. OMAR ALEJANDRO PALERMO.</p>
	<p><u><b>ANTECEDENTES</b></u>:</p>
	<p>A fs. 16/28 y vta. Transportes General Bartolom&eacute; Mitre S.R.L., por intermedio de apoderado, interpuso recursos extraordinarios de inconstitucionalidad y casaci&oacute;n contra la sentencia dictada a fs. 342 y siguientes en los autos N&deg; 152.959 caratulados &ldquo;Rodr&iacute;guez Omar Manuel c/Transportes Bartolom&eacute; Mitre S.R.L. p/Diferencias Salariales&rdquo;, originarios de la Excma. C&aacute;mara Sexta del Trabajo, Primera Circunscripci&oacute;n Judicial.</p>
	<p>A fs. 49 se admitieron formalmente los recursos incoados, orden&aacute;ndose correr traslado a la contraria, quien contest&oacute; a fs. 51/53 y vta.</p>
	<p>A fs. 59/60 se agreg&oacute; el dictamen del Sr. Procurador General, quien por las razones que expuso aconsej&oacute; el rechazo del recurso de inconstitucionalidad incoado.</p>
	<p>A fs. 65 se llam&oacute; al acuerdo para sentencia y se dej&oacute; constancia del orden de estudio de la causa por parte de los Se&ntilde;ores Ministros del Tribunal.</p>
	<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
	<p>P R I M E R A: &iquest;Es procedente el recurso interpuesto?</p>
	<p>S E G U N D A: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
	<p>T E R C E R A: Pronunciamiento sobre costas.</p>
	<p><u><b>SOBRE LA PRIMERA CUESTION EL DR. MARIO DANIEL ADARO, dijo</b></u>:</p>
	<p>I. La Sentencia hizo lugar parcialmente a la demanda interpuesta por Omar Manuel Rodr&iacute;guez contra Transportes General Bartolom&eacute; Mitre S.R.L. y conden&oacute; a &eacute;sta a pagar la suma que determin&oacute; en concepto de diferencias salariales devengadas entre los meses de octubre del 2012 y julio del 2014.</p>
	<p>Asimismo, rechaz&oacute; parcialmente la demanda por la suma correspondiente a las diferencias de los meses de julio, agosto y setiembre del 2012.</p>
	<p>En lo que aqu&iacute; interesa, sostuvo:</p>
	<p>1. Las horas suplementarias reclamadas por el trabajador, resultaron acreditadas por las planillas horarias, incorporadas por ambas partes al proceso.</p>
	<p>a. Los testigos de la demandada manifestaron que el actor cumpl&iacute;a una jornada laboral de lunes a viernes de 08.30 a 17.00 horas y s&aacute;bados de 08.30 a 12.30 horas y que las planillas horarias se encontraban en el ingreso de la empresa, por lo que el manejo de las mismas no era de car&aacute;cter discrecional por parte del actor.</p>
	<p>b. En caso de irregularidad en el tenor de las planillas horarias la empresa demandada debi&oacute; instrumentar alguna medida dentro de sus facultades de organizaci&oacute;n y direcci&oacute;n, cuesti&oacute;n que no se verific&oacute; en la causa.</p>
	<p>c. Agreg&oacute; que, por las caracter&iacute;sticas de las labores a cargo del actor, el horario de salida de su empleo estaba sujeto o supeditado al giro operativo diario de la empresa, que permitieron presumir la variabilidad y extensi&oacute;n del mismo.</p>
	<p>3. En cuanto a la defensa relativa al pago de las horas extraordinarias reclamadas, la demandada sostuvo haber cancelado &eacute;stas mediante la entrega de un plus que se imputaba a cualquier diferencia y hora de trabajo que pudiese existir en la prestaci&oacute;n de sus servicios, lo que implic&oacute; un reconocimiento expreso del devengamiento de la acreencia sin que tales recibos posean eficacia cancelatoria.</p>
	<p>4. Por su parte, la excepci&oacute;n de prescripci&oacute;n result&oacute; procedente respecto de las diferencias devengadas entre los meses de julio y septiembre de 2012, en tanto el telegrama que el actor remitiera a la demandada surti&oacute; su efecto suspensivo desde el mes de octubre.</p>
	<p>II. Contra dicha decisi&oacute;n el demandado interpone recursos de inconstitucionalidad y casaci&oacute;n.</p>
	<p>1. Recurso de Inconstitucionalidad:</p>
	<p>Funda su queja en los incisos 3 y 4 del art&iacute;culo 150 del C.P.C. y expresa que la sentencia viola su derecho de defensa, propiedad y el debido proceso legal.</p>
	<p>Califica la sentencia de arbitraria y especifica los siguientes agravios:</p>
	<p>a. Arbitrariedad en la valoraci&oacute;n de la prueba:</p>
	<p>Manifiesta que el sentenciante inicia su razonamiento considerando que las horas extraordinarias fueron cumplidas por el accionante.</p>
	<p>Agrega que pondera la prueba testimonial en forma incompleta y contradictoria, ya que no tuvo en cuenta la misma en lo que respecta a las funciones del actor y su horario de cumplimiento, lo cual no le permiti&oacute; advertir que: a) el horario efectivamente realizado en el sector administrativo, b) La interrupci&oacute;n en la jornada de trabajo de aproximadamente 45 minutos y c) que las planillas horarias fueron manipuladas por el actor.</p>
	<p>b. Omisi&oacute;n de valoraci&oacute;n de prueba decisiva:</p>
	<p>Sostiene que s&oacute;lo la parte demandada ofreci&oacute; prueba testimonial y que &eacute;sta no fue correctamente valorada por el Tribunal. Agrega que de las declaraciones no surgi&oacute; que las labores del actor justificaran la extensi&oacute;n y variabilidad del horario de trabajo, por el contrario, los testigos refirieron expresamente una extensi&oacute;n horaria diferente y la manipulaci&oacute;n de las planillas horarias por parte del accionante.</p>
	<p>c. Omisi&oacute;n de expresarse de manera precisa sobre cada una de las acciones y defensas deducidas en el proceso.</p>
	<p>Refiere que no obstante su tratamiento, el Tribunal no se pronunci&oacute; en el resolutivo respecto del rechazo de los aumentos convencionales reclamados.</p>
	<p>d. Fundamentaci&oacute;n aparente:</p>
	<p>Sostiene que el tribunal, por un lado considera que las horas extraordinarias fueron canceladas lo cual surge de recibos irregulares y que, por otro lado, descalifica los mismos cuyos montos fueron considerados en la pericia contable.</p>
	<p>2. A su turno, funda la queja casatoria en lo dispuesto en el inciso 2 del art&iacute;culo 159 del C.P.C., y expresa que el sentenciante incurri&oacute; en una err&oacute;nea interpretaci&oacute;n del art&iacute;culo 9 de la Ley de Contrato de Trabajo.</p>
	<p>En ese sentido, sostuvo que el trabajo realizado fuera de la jornada legal debe ser interpretado restrictivamente, que no cabe el principio <i>in dubio pro operario</i>, y que en el caso de las horas extras quien las alega debe demostrarlas de manera cabal. Cita jurisprudencia de este Tribunal.</p>
	<p>Formula reserva de caso Federal.</p>
	<p>III. Anticipo que dar&eacute; tratamiento conjunto a ambos recursos en atenci&oacute;n a su &iacute;ntima conexidad (LS 320-217, 349-39, 347-193, 347-209, 345-154, 347-197, 401-75, 407-98) y que, si mi voto es compartido por mis distinguidos colegas de Sala, los mismos prosperan.</p>
	<p>1. De la lectura de la pieza recursiva se advierte que la parte demandada critica el reconocimiento de las horas extras adeudadas efectuado por el tribunal de origen y por ello su consecuente condena.</p>
	<p>2. En reiteradas oportunidades esta Sala ha sostenido que:</p>
	<p><i>&ldquo;El trabajo realizado fuera de la jornada legal debe ser interpretado restrictivamente, y quienes reclaman horas extras cargan con la prueba de las mismas, ya que no rige la presunci&oacute;n prevista para la jornada legal y que su existencia y habitualidad debe ser probada por el actor. Es decir que es carga probatoria del actor, y debe ser demostrado de manera cabal la efectiva realizaci&oacute;n de horas extras y de que las mismas adeudan LS 458-062&rdquo;.</i></p>
	<p>Consecuentemente, es al actor al que se le impone la carga de demostraci&oacute;n de las horas suplementarias reclamadas y su habitualidad.</p>
	<p>Por tal raz&oacute;n, resulta necesario la valoraci&oacute;n de los hechos y el material probatorio obrante en autos:</p>
	<p>3. Ambas partes del proceso acompa&ntilde;aron las planillas control horario de personal otorgadas conforme las previsiones de la Resoluci&oacute;n N&deg; 6500/06 de la Subsecretar&iacute;a de Trabajo y Seguridad Social: a fs. 38/60 del expediente principal se agregaron las copias en poder del trabajador, y a fs. 106/120 las acompa&ntilde;adas por el empleador. Estas planillas individuales consignaron los elementos establecidos el art&iacute;culo 2 de aquella normativa, fueron llenadas de pu&ntilde;o y letra por el trabajador, con numeraci&oacute;n creciente, y troqueladas por el organismo competente.</p>
	<p>a. Los testigos de la demandada refirieron al horario de trabajo ejecutado por el actor que pr&aacute;cticamente result&oacute; coincidente con el consignado en las planillas horarias.</p>
	<p>b. Por su parte, la demandada aleg&oacute; que el actor realiz&oacute; actos de manipulaci&oacute;n de dicha documentaci&oacute;n, sin que se hayan incorporado a la causa elementos que permitan aseverar tal denuncia.</p>
	<p>De manera tal que el actor desarroll&oacute; una jornada de lunes a viernes de 8:30 a 17: 30 hs. y s&aacute;bados de 8:30 a 13:30 hs., hasta la fecha de extinci&oacute;n del v&iacute;nculo de trabajo en octubre del 2014. Todo ello conforme a las planillas horarias cuya ponderaci&oacute;n fue antes efectuada y la certificaci&oacute;n de servicios y remuneraciones, cuya copia se encuentra agregada a fs. 250 y siguientes del expediente principal.</p>
	<p>Consecuentemente, las horas suplementarias laboradas deber&aacute;n ser calculadas teniendo en cuenta el horario de trabajo antes se&ntilde;alado y el l&iacute;mite de la jornada de trabajo insalubre que no puede exceder de 6 horas diarias y 36 semanales &ndash; art. 200 L.C.T-. As&iacute;, tales horas suplementarias constituyen trabajo prohibido y deben ser abonadas de conformidad a lo dispuesto por el art&iacute;culo 201 de la ley de contrato de trabajo.</p>
	<p>c. Por otra parte, err&oacute;neamente el sentenciante, en lo que respecta a la cuant&iacute;a de horas extraordinarias laboradas y al monto de las diferencias salariales, tiene por cierto el informe del perito contador obrante a fs. 303/306 de autos principales. En tal sentido, el perito en su anexo 300/301 denuncia que el actor labor&oacute; 40 horas extras mensuales al 50% y 40 horas extras mensuales al 100%, y a partir de ah&iacute; formula su c&aacute;lculo con los par&aacute;metros consignados, y sin que tal cuant&iacute;a haya sido acreditada en autos.</p>
	<p>d. En consecuencia, las horas suplementarias reconocidas por el Tribunal no resultan de los elementos probatorios obrantes en autos.</p>
	<p>4. Se&ntilde;alo tambi&eacute;n que deber&aacute; descontarse los montos reconocidos por el actor en su liquidaci&oacute;n respecto de la cancelaci&oacute;n de las horas extras (74/86 del expediente principal), y considerar aquellos pagos irregulares efectuados por la parte empleadora- reconocidos por el accionante- que poseen la imputaci&oacute;n de horas extras como pago a cuenta para evitar un enriquecimiento sin causa del trabajador.</p>
	<p>5. Por &uacute;ltimo, advierto que el tribunal omiti&oacute; expedirse en forma concreta respecto de los aumentos convencionales reclamados en la demanda, planilla obrante a fs. 88 del expediente principal, no obstante reconocer su improcedencia.</p>
	<p>IV. Por lo que concluyo que los recursos deben prosperar.</p>
	<p>AS&Iacute; VOTO.</p>
	<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere por los fundamentos al voto que antecede.</p>
	<p><u><b>SOBRE LA SEGUNDA CUESTION EL DR. MARIO DANIEL ADARO, dijo</b></u>:</p>
	<p>V. Atento al resultado arribado en la Primera Cuesti&oacute;n, y lo dispuesto por el art. 154 del C.P.C., corresponde la anulaci&oacute;n de la sentencia dictada a fojas 342 y siguientes en los autos N&deg; 152.959, caratulados &ldquo;Rodr&iacute;guez Omar Manuel c/Transportes Gral. Bartolom&eacute; Mitre S.R.L. p/Diferencias Salariales&rdquo;, originarios de la Excma. C&aacute;mara Sexta del Trabajo, Primera Circunscripci&oacute;n Judicial.</p>
	<p>Ahora bien, dada la naturaleza y las caracter&iacute;sticas especiales del proceso laboral, con el fin de salvaguardar los derechos de defensa y del debido proceso de las partes, considero que para determinar la procedencia de los valores y conceptos demandados, se impone anular las actuaciones desde las fojas 342 y reenviar la causa al Subrogante Legal para su conocimiento y dictado de una nueva sentencia de acuerdo a lo dispuesto en la presente, las constancias de autos y al derecho procesal y sustancial laboral aplicable. (LS 312- 117).</p>
	<p>AS&Iacute; VOTO.</p>
	<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que antecede.</p>
	<p><u><b>SOBRE LA TERCERA CUESTION EL DR. MARIO DANIEL ADARO, dijo</b></u>:</p>
	<p>VI. Atento a lo decidido en la Primera Cuesti&oacute;n, las costas deben imponerse a la recurrida vencida (arts. 36 ap. I y 148 del C.P.C.).</p>
	<p>ASI VOTO.</p>
	<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que antecede.</p>
	<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
	<p><u><b>S E N T E N C I A</b></u>:</p>
	<p><u><b>Y VISTOS</b></u>:</p>
	<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Segunda de la Excma. Suprema Corte de Justicia fallando en definitiva,</p>
	<p><u><b>R E S U E L V E</b></u>:</p>
	<p>I. Hacer lugar a los recursos extraordinarios de inconstitucionalidad y casaci&oacute;n interpuestos a fs. 16/28 y vta. contra la sentencia dictada a fs.342 y siguientes en los autos N&deg; 152.959 caratulados &ldquo;Rodr&iacute;guez Omar Manuel c/Transportes Gral. Bartolom&eacute; Mitre S.R.L. p/Diferencias Salariales&rdquo;, originarios de la Excma. C&aacute;mara Sexta del Trabajo, Primera Circunscripci&oacute;n Judicial. En consecuencia, corresponde anular la sentencia y remitir la causa al Subrogante Legal, S&eacute;ptima C&aacute;mara del Trabajo de la Primera Circunscripci&oacute;n Judicial, a fin de que dicte una nueva sentencia conforme a lo resuelto en la Primera y Segunda Cuesti&oacute;n.</p>
	<p>II. Imponer las costas a la recurrida vencida (arts. 36. I y 148 del C.P.C.).</p>
	<p>III. Diferir la regulaci&oacute;n de honorarios para su oportunidad.</p>
	<p>IV Empl&aacute;zase, a Transportes General Bartolom&eacute; Mitre S.R.L., en el t&eacute;rmino de TRES (3) D&Iacute;AS, para que denuncie su N&deg; CUIT y N&deg; de C.B.U. a fin de la devoluci&oacute;n de la suma de $3.510 (pesos tres mil quinientos diez), en concepto de dep&oacute;sito en garant&iacute;a y con imputaci&oacute;n a las boletas obrantes a fs. 31 y 39.</p>
	<p><b>NOTIF&Iacute;QUESE.</b></p>
	<table cellpadding="4" cellspacing="0" width="100%">
		<colgroup>
			<col width="128*">
			<col width="128*">
		</colgroup>
		<tbody>
			<tr valign="top">
				<td width="50%">
					<p><br>
					DR. MARIO DANIEL ADARO<br>
					Ministro</p>
				</td>
				<td width="50%">
					<p><br>
					DR. JOS&Eacute; V. VALERIO<br>
					Ministro</p>
				</td>
			</tr>
		</tbody>
	</table>
	<p>CONSTANCIA: Se deja constancia que la presente resoluci&oacute;n, no es suscripta por el Dr. Omar Alejandro Palermo por encontrarse en uso de licencia (art. 88 apart. III del C.P.C.C.y T.). Secretar&iacute;a, 04 de septiembre de 2018.</p>
	<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

</body>
</html>
