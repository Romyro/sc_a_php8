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
<title>Marchese</title>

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
	<div class="expediente">MARCHESE ESTEBAN MIGUEL C/ ARCOS MENDOCINOS S.A. Y OTROS S/ ENFERMEDAD ACCIDENTE</div>
	<div class="fecha">05/07/2018</div>
	<div class="tribunal">PRIMERA C&Aacute;MARA DEL TRABAJO - MENDOZA </div>
		
	<div id="ediOrigen">
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-112919-AR | MJJ112919 | MJJ112919 </span></p>
			<p class="azul">RELACI&Oacute;N DE CAUSALIDAD - ENFERMEDAD ACCIDENTE - RIESGOS DEL TRABAJO - ART - INDEMNIZACI&Oacute;N POR RIESGOS DEL TRABAJO - ENFERMEDAD MENTAL - STRESS - DECLARACI&Oacute;N DE INCONSTITUCIONALIDAD - INCAPACIDAD LABORAL - MOBBING</p>
			<p>Responsabilidad de la ART por la incapacidad ps&iacute;quica generada al actor a ra&iacute;z del mobbing sufrido de parte de sus superiores jer&aacute;rquicos.</p>
			<p class="centro"> <br> <b>Cuadro Cuantificatorio</b>&nbsp;<br><img src="/fallos/01Cl01/45290.png" border="0"  ></p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Corresponde acoger la demanda deducida, condenando a la ART a abonar en concepto de indemnizaci&oacute;n tarifada de incapacidad laboral devenida de una enfermedad profesional siqui&aacute;trica, ya que se ha probado como nexo causal de la patolog&iacute;a la violencia en el &aacute;mbito laboral, espec&iacute;ficamente el acoso de sus supervisores, hechos de los cuales la empleadora ten&iacute;a conocimiento fehaciente a trav&eacute;s de las cartas documento que remitiera el trabajador y de los certificados m&eacute;dicos que presentara. </p>
				<p>2.-El acoso laboral se habr&iacute;a plasmado a tenor de la prueba testimonial rendida, en cuanto a los horarios extraordinarios que se le impon&iacute;a al actor, obligarlo a hacer tareas no acordes con su jerarqu&iacute;a y a delegar las que eran tareas propias a otros empleados y sanciones infundadas. </p>
				<p>3.-El estr&eacute;s laboral es la respuesta fisiol&oacute;gica psicol&oacute;gica y de comportamiento de un individuo que intenta adaptarse y ajustarse a presiones internas y externas que se suele aparece cuando se produce un desajuste entre el puesto de trabajo y la organizaci&oacute;n. </p>
				<p>4.-La energ&iacute;a de adaptaci&oacute;n del individuo es limitada, si el estr&eacute;s contin&uacute;a o adquiere m&aacute;s intensidad pueden llegar a superar las capacidades de resistencia y el organismo entra en una fase de agotamiento con aparici&oacute;n de alteraciones psicosom&aacute;ticas; es decir, aparecen trastornos fisiol&oacute;gicos: respiratorios, cardiovasculares, inmunol&oacute;gicos, etc. y trastornos sicopatol&oacute;gicos: ansiedad, miedos fobias, depresi&oacute;n, conductas adictivas, trastornos de la personalidad, etc., que es lo que ha ocurrido con el actor. </p>
				<p>5.-Cabe declarar la inconstitucionalidad del art. 6 ap. 2 de la LRT, por lo que se juzga resarcible la dolencia que padece el trabajador, puesto que deviene irrazonable e inconstitucional la prohibici&oacute;n de considerar no resarcibles las enfermedades no incluidas en el listado vinculadas causal o concausalmente con el trabajo. <br>
				</p>
			</div>
	  </div>
			

				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		

		

		
<div id="texto" class="datos">
	<p>En la ciudad de Mendoza, a los cinco d&iacute;as del mes de Julio del a&ntilde;o dos mil dieciocho se hacen presentes en la Sala de Acuerdos de esta Excma. Primera C&aacute;mara del Trabajo, los Dres. MARIA DEL CARMEN NENCIOLINI, ELCIRA GEORGINA DE LA ROZA y ALFREDO MILUTIN, a los fines de dictar sentencia definitiva en los autos n&ordm; 45.290 caratulados "MARCHESE ESTEBAN MIGUEL C/ ARCOS MENDOCINOS S.A. Y OTS. P/ ENFERMEDAD ACCIDENTE", de los cuales RESULTA: <br>
 <br>
 Que a fs. 25/26 comparece el actor ESTEBAN MIGUEL MARCHESE por intermedio de su apoderado e interpone formal demanda ordinaria contra ARCOS MENDOCINOS S.A. por la reparaci&oacute;n extrasist&eacute;mica y contra LA CAJA ART S.A en concepto de indemnizaci&oacute;n tarifada por una incapacidad laboral del orden del 30% de la T.O. devenida de una enfermedad profesional, por la suma de $187.897,32 y/o lo que en m&aacute;s o en menos resulte de la prueba a rendirse en autos, planteando la inconstitucionalidad de los arts. 6, 21, 22, 39 inc.1 y 46 de la L.R.T., con costas. <br>
 <br>
 Relata que ingres&oacute; a trabajar para Arcos Mendocinos S.A., que gestiona la franquicia de Mc Donald, dedicada al servicio de comidas r&aacute;pidas, llegando a cumplir las tareas de "asistente de negocio". Que comenz&oacute; a sufrir acoso laboral de parte de su superior, Adri&aacute;n Alvarez, gestado por los supervisores Castagneto y Di Giovambattista a trav&eacute;s de distintos hechos: injustificadas evaluaciones negativas de su labor, diagramaciones de horarios, por ejemplo tener que abrir el local a las 8 hs. de la ma&ntilde;ana, cuando &eacute;l hab&iacute;a cerrado el local el d&iacute;a anterior, turnos nocturnos los fines de semana, sanciones sin constancias, priv&aacute;ndolo de tareas acordes con su jerarqu&iacute;a, etc. Que durante los a&ntilde;os 2.007 y 2008, fue obligado a cumplir jornadas nocturnas de 9 hs.Que se lo sancion&oacute; el d&iacute;a 28-04-07 cuando ese d&iacute;a no hab&iacute;a concurrido a trabajar; que el d&iacute;a 04-05-08 se lo sancion&oacute; con una suspensi&oacute;n y "devolver" ese d&iacute;a con un d&iacute;a libre que ten&iacute;a, se lo obligaba a traer mercader&iacute;a congelada en taxi y cuando se impuso una multa por estar prohibido el uso de ese medio de transporte, se lo castig&oacute; a &eacute;l, como si hubiese sido su responsabilidad. Que se le disminuyeron los salarios desde fines del 2007 por descuentos por notas negativas de sus superiores. Que comunic&oacute; fehacientemente mediante C.D. esa situaci&oacute;n a la empleadora el 12-02-09 y que la demandada lo rechaz&oacute;, negando los hechos invocados por aquel. Que el d&iacute;a 09-02-09 el siquiatra Dr. Linares le diagnostica "distimia subafectiva" con reposo laboral por 30 d&iacute;as. Que mediante C.D. del 12-02-09 dirigida a la empleadora emplaza fehacientemente al cese de la persecuci&oacute;n, a otorgar prestaciones m&eacute;dicas y que padece de estado depresivo por "mobbing". Que la demandada, contesta negando la existencia de esa persecuci&oacute;n. El actor remite C.D. el 20-02-09 reiterando los emplazamientos y a que indique cu&aacute;l es la ART actuante, emplaza asimismo a la exhibici&oacute;n de los controles horarios. La demandada le contesta al actora y le intima a concurrir el d&iacute;a 04-03-09 a Recursos Humanos. Rechaza intimaciones y niega que haya control horario. Mediante C.D. del 17-03-09, el actor vuelve a emplazar a que ponga a su disposici&oacute;n los controles horarios y la demandada mediante C.D. del 25-03-09 le comunica que no los tiene. Que efectu&oacute; denuncia ante la ART pero &eacute;sta rechaza el siniestro en la C.D. del 12-03-09. Que en la actualidad padece de una incapacidad sicol&oacute;gica del orden del 30% de la T.O. <br>
 <br>
 Practica liquidaci&oacute;n, ofrece prueba y funda en derecho. <br>
 <br>
 A fs.147/164 ampl&iacute;a la demanda en cuanto a los montos reclamados y fundamentos de la existencia de "mobbing" y concreta reclamo en concepto de rubros no retenibles de indemnizatorios contra Arcos Mendocinos .S.A por la suma de $87.418,00 y/o lo que en m&aacute;s o en menos resulte de la prueba a rendirse en autos. <br>
 <br>
 Relata que el 02-02-10 remite C.D. a la empleadora d&aacute;ndose por despedido, enumerando las injurias que han llevado a la extinci&oacute;n del v&iacute;nculo laboral. <br>
 <br>
 Practica liquidaci&oacute;n, ofrece pruebas y funda en derecho. <br>
 <br>
 A fs. 176/193 comparece LA CAJA ART S.A. y contesta. Consiente la competencia del Tribunal. Niega que haya habido hostigamiento y conducta discriminatoria contra el actor y niega la incapacidad laboral que el actor denuncia padecer, planteando la defensa de FALTA DE LEGITIMACION SUSTANCIAL PASIVA. Rechaza las inconstitucionalidades planteadas por las razones que all&iacute; expone. Que, ante la falta de causalidad con las tareas realizadas y la dolencia que denuncia padecer la trabajadora solicita el rechazo del reclamo. <br>
 <br>
 Impugna liquidaci&oacute;n, ofrece prueba y funda en derecho. <br>
 <br>
 A fs. 338/357 comparece ARCOS MENDOCINAS S.A. por intermedio de su apoderado y contesta solicitando el rechazo del reclamo. Rechaza las inconstitucionalidades planteadas. Rechaza la existencia de "mobbing" y de incapacidad laboral alguna. <br>
 <br>
 Impugna liquidaci&oacute;n, ofrece prueba y funda en derecho. <br>
 <br>
 A fs. 359/365 la codemandada ARCOS MENDOCINOS S.A. ampl&iacute;a prueba, acompa&ntilde;ando la certificaci&oacute;n de servicios y remuneraciones del actor. <br>
 <br>
 A fs. 372 y vta. el Tribunal mediante auto declara la inconstitucionalidad de los arts, 21, 22 y 46 de la LRT. <br>
 <br>
 A fs. 383 se dicta el auto de admisi&oacute;n de prueba. <br>
 <br>
 A fs. 386 acepta el cargo el perito sic&oacute;loga Cardoza, a fs. 391 el perito siquiatra Suarez y a fs. 393 el perito contable. <br>
 <br>
 A fs. 397/401 glosa la pericia contable, informando un IBM de $2.193,13. Practica liquidaci&oacute;n de deuda. <br>
 <br>
 A fs. 412 la codemandada Arcos Mendocinos S.A. impugna la pericia contable. <br>
 <br>
 A fs. 419/421 rinde informe la perito sic&oacute;loga. <br>
 <br>
 A fs.423/426 el actor observa la pericia contable. <br>
 <br>
 A fs. 430/431 la perito sic&oacute;loga ampl&iacute;a su informe y otorga al actor una incapacidad del orden del 12,5% incluidos los factores de ponderaci&oacute;n de la TEIL. <br>
 <br>
 A fs. 432/467 se agregan las copias certificadas de los despachos telegr&aacute;ficos cursados entre las partes remitidas por Correo Argentino. <br>
 <br>
 A fs. 473 la ART demandada observa la pericia sicol&oacute;gico y a fs. 476 lo hace la codemandada Arcos Mendocinos S.A. <br>
 <br>
 A fs. 483/534 se agrega el informe del Banco Franc&eacute;s. <br>
 <br>
 A fs. 535/541 la perito contadora contesta las observaciones que se le formularon. <br>
 <br>
 A fs. 558 glosa el acta de reconocimiento de certificados m&eacute;dicos por parte del Dr. Linares. <br>
 <br>
 A fs. 559 glosa acta de reconocimiento de documentaci&oacute;n por parte del actor. <br>
 <br>
 A fs. 572/573 se agrega el dictamen del perito siquiatra, el que es ampliado a fs. 582, otorgando un 60% de incapacidad laboral al actor. <br>
 <br>
 A fs. 587 el Tribunal ordena un nuevo sorteo de perito siquiatra y la p&eacute;rdida de honorarios del Dr. Carrizo Santill&aacute;n. <br>
 <br>
 A fs. 598 acepta el cargo la perito siquiatra Laura Altamira, quien rinde informe a fs. 647/651, dictaminando que el actor padece de RVAN Grado III, con una incapacidad laboral del orden del 20% de la T.O. <br>
 <br>
 A fs. 655 y vta. la codemandada Arcos Mendocinos S.A. impugna la pericia siqui&aacute;trica y a fs. 658 lo hace Experta ART S.A. en su calidad de continuadora de La Caja ART S.A. <br>
 <br>
 A fs. 662/663 la perito siquiatra contesta y ratifica el dictamen. <br>
 <br>
 A fs. 681 al tiempo de efectuarse la audiencia de vista de causa, Arcos Mendocinos S.A. y el actor celebran un acuerdo transaccional, por los reclamos por reparaci&oacute;n integral de la incapacidad laboral, rubros no retenibles e indemnizatorios devenidos de la extinci&oacute;n del v&iacute;nculo laboral. <br>
 <br>
 A fs. 683 se celebra la audiencia de vista de causa, se agrega la prueba instrumental y a fs. 684/699 las partes rinden alegatos. <br>
 <br>
 A fs.700 se llaman autos para dictar sentencia. <br>
 <br>
 A fs.702 se deja sin efecto el llamamiento y se ordena correr vista a la Fiscal&iacute;a de C&aacute;mara del convenio celebrado. <br>
 <br>
 A fs. 703 dictamina la Fiscal&iacute;a de C&aacute;maras y a fs. 709 se llaman autos para dictar sentencia. <br>
 <br>
 PRIMERA CUESTION: Relaci&oacute;n laboral. <br>
 <br>
 SEGUNDA CUESTION: Existencia de da&ntilde;o indemnizable. <br>
 <br>
 TERCERA CUESTION: Procedencia de rubros no retenibles e indemnizatorios. <br>
 <br>
 CUARTA CUESTION: Costas. <br>
 <br>
 A LA PRIMERA CUESTION LA DRA. MARIA DEL C. NENCIOLINI DIJO: <br>
 <br>
 El v&iacute;nculo de trabajo, su extensi&oacute;n y categor&iacute;a profesional que reviste el trabajador son extremos de la litis que deben ser probados por el actor. En el caso de autos, la demandada no ha desconocido la invocaci&oacute;n de &eacute;sta, por lo que, ello, unido a la prueba instrumental arrimada a la causa, me permiten concluir que el actor se desempe&ntilde;&oacute; bajo las &oacute;rdenes de Arcos Mendocinos S.A. en la categor&iacute;a de "asistente" desde el 01-10-98 hasta el 03-02-10, quedando regida la relaci&oacute;n por el CCT 389/04 y supletoriamente por la LCT. Todo lo cual habilita el reclamo de autos a tenor de lo dispuesto por el art. 2 de la LRT. ASI VOTO. <br>
 <br>
 Los Dres. Elcira Georgina de la Roza y Alfredo Milutin dijeron que por sus fundamentos se adhieren al voto que antecede. <br>
 <br>
 A LA SEGUNDA CUESTION LA DRA. MARIA DEL C. NENCIOLINI DIJO: <br>
 <br>
 Reclama el actor la reparaci&oacute;n tarifada con La Caja ART, a lo que se opone esta accionada por no existir causalidad entre la patolog&iacute;a y el trabajo que desarrollara aquel, y adem&aacute;s por tratarse de una enfermedad inculpable no contemplada en la T.E.I.L. <br>
 <br>
 Paso a detallar la prueba rendida en autos: <br>
 <br>
 Instrumental: a) bonos de haberes del actor; b) C.D. cursadas entre el actor y la empleadora y entre el actor y la ART demandadas; c) certificado m&eacute;dico dela Dr.Linares informando que desde el 06-02-09 el actor ha sido con diagnosticado de "distima subafectiva" y que "su depresi&oacute;n est&aacute; relacionada por conflictos y hostigamientos de la empresa en la que prestaba y presta servicios."; d) organigrama de horarios; e) historia cl&iacute;nica del actor remitida por Cl&iacute;nica Schweizer y C&iacute;a. S.A.; f) comunicado por correo electr&oacute;nico de la empresa de los empleados que no deben cobrar el "buen punto" en Abril/08, entre los que figuran el actor; g) legajo del actor que incluye entre otros: una evaluaci&oacute;n negativa en el 2007 y en el 2008; 8 certificados m&eacute;dicos del Dr. Linares indicando reposo laboral por estado depresivo que abarcan desde el 09-02-09 al 02-11-09; informe de la sic&oacute;loga de la empresa Lic. Krisak del 19-05-09 qu e manifiesta "el actor evoluciona favorablemente al tratamiento del Dr. Linares; un certificado m&eacute;dico del Dr. Federico del Barrio del 10-12-09 que informa respecto del actor "no presenta sintomatolog&iacute;a de patolog&iacute;a siqui&aacute;trica grave ni rasgos de personalidad anormal.Se observan s&iacute;ntomas de la esfera traum&aacute;tica.temores de tipo f&oacute;bico ante temas vinculados a la empresa en la que trabaja."; sanciones: del 11-08-08, del 08-05-08, del 22-12-07 y del 26-01-06; h) certificado de servicios y remuneraciones; <br>
 <br>
 Pericia contable: el experto informa a los efectos del c&aacute;lculo indemnizatorio un IBM de $2.193,13. Verifica la existencia de horas extras trabajadas por el actor pero no abonadas por estar registrado como personal jer&aacute;rquico. Practica liquidaci&oacute;n de deuda. Al contestar a las observaciones la perito contable efect&uacute;a el c&aacute;lculo de IBM incluyendo horas extras. <br>
 <br>
 Pericia sicol&oacute;gica: el actor padece de "RVAN Grado II con manifestaci&oacute;n depresiva.a trav&eacute;s de las t&eacute;cnicas sicol&oacute;gicas utilizadas se pudo corroborar que el actor presenta un trastorno dist&iacute;mico subafectivo.Su etiolog&iacute;a primordial est&aacute; en la actividad que el Sr.Marchese tuviera en la empresa Arcos Mendocinos, producto de la situaci&oacute;n de acoso que sufriera en los &uacute;ltimos a&ntilde;os de trabajo.". Otorga un 12,5% de incapacidad laboral, incluidos los factores de ponderaci&oacute;n de la TEIL, aunque no eval&uacute;a el factor edad (fs. 431). <br>
 <br>
 Pericia siqui&aacute;trica: informa que el actor padece de "trastorno adaptativo mixto con ansiedad y estado de &aacute;nimo depresivo" y la califica dentro de la TEIL como "RVAN con manifestaci&oacute;n psicosom&aacute;tica Grado III". Otorga una incapacidad del orden del 20% de la T.O. Aclara que el actor tiene un personalidad con rasgos man&iacute;acos, que lo hace m&aacute;s sensible al estr&eacute;s. "El cuadro del actor es de origen mixto" (fs.649/650). Al contestar a las observaciones, la perito agrega m&aacute;s fundamentos a su dictamen. <br>
 <br>
 Testimonial: <br>
 <br>
 MARCELA VARGAS LOPEZ, dijo que "conozco a Marchese fuimos compa&ntilde;eros de trabajo en Mac Donald, soy amigo no me impide decir la verdad.no trabajo m&aacute;s me fui en el 2009 por discriminaci&oacute;n y estr&eacute;s primero licencia y luego despido indirecto por no tomar la licencia por enfermedad.no conozco a la ART y" .En este estado la demandada tacha a la testigo por tener juicio con otra ART."yo ingreso en 1997 y el actor ya estaba como entrenador.el entrenador es el empleado que aprendi&oacute; todo y le ense&ntilde;a a los nuevos.fue ascendiendo, gerente de &aacute;rea, luego gerente de turno y luego asistente, hasta ese puesto lleg&oacute;.era la mano derecha del gerente, controla los horarios de los gerentes bajo su rango.el mayor cargo el de gerente de local y Marchese era asistente de gerente de local.yo era gerente de turno.recib&iacute;a instrucciones de Marchese, despu&eacute;s lo desplazaron, ten&iacute;a el r&oacute;tulo pero no cumpl&iacute;a en la pr&aacute;ctica con ese puesto.ese desplazamiento fue 2 a&ntilde;os antes de que yo me fuera.el objetivo era cansarlo con tareas que ni el gerente de turno hac&iacute;a.hay un supervisor de todos los locales, el gerente de local era Adri&aacute;n Alvarez.el supervisor era Digiambattista.la supervisora era agresiva y vulgar.ese desplazamiento era con personas que no quer&iacute;an que siguieran trabajando, esas personas se portaban as&iacute;.no s&eacute; por qu&eacute; quer&iacute;an que se fuera Marchese.lo dejaban frente a los empleados que no ten&iacute;a validez su palabra y realmente ten&iacute;a un rango.por ejemplo, lo mandaban a atender la caja.se comentaba entre todos eso, que era raro.antes de que yo me fuera, Marchese estaba con licencia por estr&eacute;s laboral, lo s&eacute; por comentarios.lleva los certificados m&eacute;dicos, yo recib&iacute; uno de ellos.a otros compa&ntilde;eros les ordenaron no recibir el certificado m&eacute;dico.a m&iacute; tampoco me lo quer&iacute;an recibir al certificado, fue en el 2009.no hab&iacute;a marcaci&oacute;n horaria.Marchese de d&iacute;a, ten&iacute;a planificar y despu&eacute;s, de noche, trabajar de 23 a 8 hs., fines de semana, para que no pudiera hacer las tareas de acuerdo con su rango.&eacute;l lo habl&oacute; con Jes&uacute;s Alvarez.se trabajaba fines de semana con turnos rotativos, y &eacute;l tambi&eacute;n por no respetarle el rango.fue sancionado m&aacute;s de una vez, no recuerdo por qu&eacute;.estaban muy ensa&ntilde;ados en su contra.cada rango tiene distintos sueldos, pero la diferencia es apenas.". Respecto de la Incidencia de tacha planteada por la demandada, el Tribunal RESUELVE que se rechaza en cuanto que no se advirti&oacute; parcialidad en los dichos de la testigo, merituando con la otra declaraci&oacute;n testimonial rendida en la audiencia y con las restante prueba tra&iacute;da a la causa. Costas a cargo de la demandada. <br>
 <br>
 SERGIO CHIARAMONTE, dijo que "conozco a Marchese, fuimos compa&ntilde;eros de trabajo, amigos en el trabajo.yo dej&eacute; de trabajar en el 2008, no tengo juicio.no conozco a Experta ART.me fui a otro trabajo.quiero que salga a favor de Marchese, me va impedir decir la verdad.yo ingres&eacute; en el 2005 y Marchese ya estaba, el cargo era el de debajo del gerente general, como el segundo a cargo del negocio.yo recib&iacute;a &oacute;rdenes de Marchese.las tareas de Marchese eran las de concretar las compras, controlar el horario de los empleados y coordinaba a los encargados.Marchese hizo eso siempre.el &uacute;ltimo a&ntilde;o, en el 2008el gerente general le iba delegando el trabajo de Marchese a otros, Adri&aacute;n Alvarez.no s&eacute; por qu&eacute;.no recuerdo licencias por enfermedad de Marchese.no recuerdo que fuera sancionado.no vi discusiones de Marchese con sus superiores.no se sent&iacute;a bien por bajarlo de rango, era evidente.cuando yo me fui creo que Marchese segu&iacute;a trabajando." <br>
 <br>
 Existencia de mobbing o acoso laboral. <br>
 <br>
 Debe pues analizarse si existe el necesario nexo causal entre la dolencia que denuncia el actor padecer y el trabajo, teniendo presente que es a cargo de la actora demostrar la existencia de la relaci&oacute;n causal o concausal entre la minusval&iacute;a que la afecta y el cumplimiento de sus tareas. <br>
 <br>
 Como principio general, cualquiera sea la v&iacute;a elegida, el hecho indemnizable surge siempre de la comprobaci&oacute;n de un engarce adecuado entre el accidente o enfermedad- inca-pacidad o muerte-trabajo. As&iacute; lo expresa Brebbia "se est&aacute; aqu&iacute; ante la aplicaci&oacute;n lisa y llana del principio de que el cargo de la prueba de los hechos constitutivos del derecho invocado, corresponde a quien lo hace valer" (La relaci&oacute;n de causalidad en el derecho civil, pag. 117) <br>
 <br>
 Dice la Dra. Zavala de Gonzalez:: "dentro de la teor&iacute;a general del derecho, los hechos son el sustento de las diversas consecuencias jur&iacute;dicas.son el antecedente necesario de la aportaci&oacute;n de las pruebas. y de la sentencia"; agrega que: "es una exigencia generalizada en los c&oacute;digos procesales la de indicar en la demanda los hechos en que se funda la acci&oacute;n y la carga del demandante de probar los hechos pertinentes si estuviesen controvertidos, es decir en este caso probar la plataforma f&aacute;ctica que ponga de manifiesto una relaci&oacute;n causal aparente entre la cosa y el da&ntilde;o que surge de su intervenci&oacute;n en el suceso". <br>
 <br>
 Para llegar a saber si en el caso de autos la actora ha sido v&iacute;ctima de un acoso laboral, se debe en primer lugar tener conceptualizado al llamado "acoso laboral o mobbing" para llegar a concluir si hubo o no violencia laboral en el caso de autos y en su caso, si le ha ocasionado a la trabajadora una incapacidad laboral.En l&iacute;neas generales podemos decir que el "mobbing" consiste en una agresi&oacute;n psico-l&oacute;gica con una direcci&oacute;n espec&iacute;fica hacia la v&iacute;ctima con una intencionalidad subjetiva y per-versa de generar da&ntilde;o o malestar psicol&oacute;gico, su destrucci&oacute;n psicol&oacute;gica y/o su egreso de la organizaci&oacute;n empresarial. Se trata de un proceso destructivo sutil que tiende a desacreditar o da&ntilde;ar al trabajador; es un atentado a la dignidad, a la salud f&iacute;sica y psicol&oacute;gica del trabajador. <br>
 <br>
 Amerita transcribir la definici&oacute;n que Heinz Leymann hace: "el mobbing o terror psi-col&oacute;gico en el &aacute;mbito laboral consiste en la comunicaci&oacute;n hostil y sin &eacute;tica, dirigida de manera sistem&aacute;tica por uno o varios individuos contra otro, que es as&iacute; arrastrado a una posici&oacute;n de indefensi&oacute;n y desvalimiento, y activamente mantenido en ella. Estas actividades tienen lugar de manera frecuente (como criterio estad&iacute;stico, por lo menos una vez a la semana) y durante largo tiempo (por lo menos 6 meses). A causa de la elevada frecuencia y duraci&oacute;n de la conducta hostil, este maltrato acaba por resultar en considerable miseria mental, psicosom&aacute;tica y social". <br>
 <br>
 La protecci&oacute;n contra esta conducta est&aacute; receptada en el art. 14 bis de nuestra C.N. cuando establece para el trabajador "condiciones dignas y equitativas de labor; jornada limi-tada; descanso y vacaciones pagas; retribuci&oacute;n justa; salario m&iacute;nimo vital y m&oacute;vil; igual remuneraci&oacute;n por igual tarea.protecci&oacute;n contra el despido arbitrario; estabilidad del empleado p&uacute;blico.". Aclarando que, cuando nuestra Carta Magna hace referencia a "condiciones dignas" alude a una situaci&oacute;n adecuada en lo que a seguridad e higiene laborales pero, tambi&eacute;n alcanza a elementos psicof&iacute;sicos, dentro de los que se denomina medio ambiente laboral y que incluye a factores de tipo organizacional. <br>
 <br>
 Asimismo el art. 8 inc. b) de la ley 19.587 establece que todo empleador debe adoptar y poner en pr&aacute;ctica las medidas adecuadas de higiene y seguridad para proteger la vida y la integridad de los trabajadores.Adem&aacute;s de la ley 23.592 que espec&iacute;ficamente protege a todo ciudadano contra actos discriminatorios y la ley 26.485 de protecci&oacute;n integral a las mujeres. <br>
 <br>
 En los hechos que han sido relatados por el trabajador en su escrito de demanda se denuncia como nexo causal de la patolog&iacute;a la violencia en el &aacute;mbito laboral, espec&iacute;ficamente el acoso de sus supervisores a trav&eacute;s de Adri&aacute;n Alvarez, hechos de los cuales la empleadora ten&iacute;a conocimiento fehaciente a trav&eacute;s de las C.D. que remitiera el trabajador y de los certificados m&eacute;dicos que presentara. <br>
 <br>
 Asimismo la ART fue fehacientemente notificada, pero rechaz&oacute; la denuncia, calificando a la dolencia como inculpable. <br>
 <br>
 Que el acoso laboral se habr&iacute;a plasm ado a tenor de la prueba testimonial rendida, en distintos hechos que han quedado acreditados especialmente a trav&eacute;s de las declaraciones testimoniales en cuanto a los horarios extraordinarios que se le impon&iacute;a al actor, obligarlo a hacer tareas no acordes con su jerarqu&iacute;a y a delegar las que eran tareas propias a otros empleados y sanciones infundadas, como as&iacute; tambi&eacute;n de las pruebas instrumentales tra&iacute;das a la causa:la rebaja de salarios desde hac&iacute;an varios meses (ver bonos de haberes y pericia contable fs.400 vta.) y el e-mail que remite el actor a su empleadora para que revise esa cuesti&oacute;n del 19-08-08; la intenci&oacute;n de la supervisora Di Giambattista de sancionar al actor por una mala atenci&oacute;n al cliente, comunicando el actor por e-mail del 27-04-08 que no era &eacute;l, pues ese turno no lo hab&iacute;a trabajado; el cambio de tareas no acordes con la categor&iacute;a del actor, orden&aacute;ndole realizar labores inferiores, en el cambio de horarios de trabajo, que no fue un hecho ocasional, sino que se prolong&oacute; por casi dos a&ntilde;os. <br>
 <br>
 Con casi 9 a&ntilde;os de antig&uuml;edad las sanciones conforme surge del legajo personal, fueron durante los dos &uacute;ltimos a&ntilde;os de labor, no habiendo otras con anterioridad, lo que constituye un indicio de la intenci&oacute;n de hostigar al actor. <br>
 <br>
 Por estar fuera de CCT, por tener cargo jer&aacute;rquico, cumpl&iacute;a horas extras en forma permanente que no le eran retribuidas (ver pericia contable fs. 401). <br>
 <br>
 El actor estuvo bajo tratamiento siqui&aacute;trico, y los certificados m&eacute;dicos acompa&ntilde;ados permiten dar aseveraci&oacute;n a la existencia de un hostigamiento en su lugar de trabajo que le gener&oacute; una incapacidad laboral, que corroboran los dichos de los testigos en la causa. Habiendo declarado la testigo Vargas Lopez que ten&iacute;an instrucciones de sus superiores de no recibirle al actor los certificados m&eacute;dicos, hecho este en s&iacute; mismo que tambi&eacute;n implica un acoso laboral. <br>
 <br>
 Por otro lado, el estr&eacute;s laboral es la respuesta fisiol&oacute;gica psicol&oacute;gica y de comportamiento de un individuo que intenta adaptarse y ajustarse a presiones internas y externas que se suele aparece cuando se produce un desajuste entre el puesto de trabajo y la organizaci&oacute;n. Los especialistas advierten que no es una enfermedad en s&iacute; misma.La energ&iacute;a de adaptaci&oacute;n del individuo es limitada, si el estr&eacute;s contin&uacute;a o adquiere m&aacute;s intensidad pueden llegar a superar las capacidades de resistencia y el organismo entra en una fase de agotamiento con aparici&oacute;n de alteraciones psicosom&aacute;ticas. Es decir, aparecen trastornos fisiol&oacute;gicos: respiratorios, cardiovasculares, inmunol&oacute;gicos, etc. y trastornos sicopatol&oacute;gicos: ansiedad, miedos fobias, depresi&oacute;n, conductas adictivas, trastornos de la personalidad, etc., que es lo que ha ocurrido con el actor. Y aqu&iacute; se arriba a una l&iacute;nea muy delgada de separaci&oacute;n entre el mobbing y el estr&eacute;s, ya que los elementos o factores estresantes pueden ser utilizados como herramienta de acoso, a veces en forma deliberada y otras como consecuencia de las deficiencias organizacionales de la empresa o del trabajo en s&iacute; mismo. <br>
 <br>
 Como ya dijera, el mal trato verbal o psicol&oacute;gico ha sido probado, pero tambi&eacute;n debo considerar la existencia de estr&eacute;s laboral, que el ambiente hostil de trabajo la ocasionara.Es decir, a lo largo del tiempo ello import&oacute; una presi&oacute;n ambiental estresante que no tuvo el apoyo adecuado de su empleadora ni tampoco la intervenci&oacute;n de la ART. <br>
 <br>
 Todo ello me permite tener acreditado en el caso que nos ocupa que la existencia del mobbing y de estr&eacute;s laboral le ocasionaron la RVAN con trastorno depresivo al trabajador. <br>
 <br>
 PORCENTAJE DE INCAPACIDAD. <br>
 <br>
 Tanto el perito sic&oacute;logo como el perito siquiatra designados en autos, al rendir sus pericias coinciden en la patolog&iacute;a del actor, aunque otorgan un grado de incapacidad distinto, habiendo apreciado cada uno de ellos una gravedad diferente de aquella. <br>
 <br>
 Atento a la descripci&oacute;n que hace la perito siquiatra de la patolog&iacute;a del actor, su dictamen guarda suficiente rigor cient&iacute;fico para ser acatado por el Tribunal y, volcado a la T.E.I.L. (Dec. 659/96) resulta correcto el porcentaje de la incapacidad parcial y definitiva, que es RVAN GRADO III, que importa un 20% de la T.O. <br>
 <br>
 Pero, el perito siquiatra ha omitido determinar los factores de ponderaci&oacute;n de la TEIL: a) dificultad para realizar las tareas, media:5% del 20%: 1%; b) amerita recalificci&oacute;n:0%; c) factor edad: 1%. <br>
 <br>
 Concluyo que la incapacidad laboral siqui&aacute;trica del actor asciende al 22% de la T.O. <br>
 <br>
 Cabe considerar que, si bien la perito siquiatra ha dictaminado que el actor presenta "una personalidad con rasgos man&iacute;acos" y que "lo hace m&aacute;s sensible al estr&eacute;s", si consideramos ello como un factor concausal de la incapacidad que padece el trabajador, es tambi&eacute;n la ART demandada la que debe responder. <br>
 <br>
 Respecto del nexo causal o concausal de una dolencia, nuestra S. Corte de Mendoza, en los autos CUIJ: 13-00842335-5/1 (012174-11064901, caratulados "Carmona Mirtha en J. 22437 Carmona Mirtha c/Mapfre Argentina ART S.A. p/ Accidente (22437) p/ Rec.Ext. Casaci&oacute;n", del 09-11-15, dijo que "As&iacute;, en expediente "Asociart ART S.A. en J.10.645 Castillo Claudio E. c/Asociart ART S.A. p/Ac. s/Cas." esta Sala tiene dicho ".Con la entrada en vigencia de la ley 24.557 y -a diferencia de lo que establec&iacute;a la ley 24.028- art&iacute;culo 2do- podemos afirmar que ha creado las condiciones para el renacimiento de la teor&iacute;a de la indiferencia de la concausa. Ahora bien, si bien la Tabla de Evaluaci&oacute;n de Incapacidades laborales aprobada por el Decreto 659/96 parece partir de una posici&oacute;n diferente, atento al concepto de da&ntilde;o que establece, ha de tenerse en cuenta que esta &uacute;ltima es una norma de menor jerarqu&iacute;a que determinar&iacute;a una limitaci&oacute;n en la reparaci&oacute;n del da&ntilde;o causado por un infortunio laboral, no prevista por el legislador y en tal caso la norma en cuesti&oacute;n ser&iacute;a inconstitucional por exceso de reglamentaci&oacute;n ( Raremirez Luis Enrique "Riesgos del Trabajo" B.de F. 2da. Edici&oacute;n, a&ntilde;o 2.000, pags.49/50)- En efecto, si la ley 24.557 es un sistema que pretende obturar toda v&iacute;a para el reclamo de una reparaci&oacute;n integral de los da&ntilde;os derivados de un infortunio laboral, cualquier duda en la interpretaci&oacute;n de sus normas en general, y en particular las que se refieren al resarcimiento de los perjuicios debe ser resuelta a favor del trabajador v&iacute;ctima del siniestro a tenor de lo dispuesto por el art&iacute;culo 14 bis de la C.N. y los principios generales del derecho del trabajo (v.gr. art&iacute;culo 9 LCT)". <br>
 <br>
 MONTO DE LA INDEMNIZACION. <br>
 <br>
 A los fines de determinar la f&oacute;rmula para el c&aacute;lculo del quantum indemnizatorio, debe resolverse en primer lugar la fecha en la que ha el actor conocimiento cierto que su dolencia lo incapacita para cumplir sus tareas. Habiendo tenido conocimiento la ART, como surge de la CD que remitiera el actor a la demandada el 28-02-13, en la que explica con detalle la situaci&oacute;n laboral que estaba viviendo y solicita su intervenci&oacute;n por su padecimiento, estimo que en ese comunicado a la ART ya tiene conocimiento cierto que la dolencia lo incapacitaba laboralmente. Tomo a este comunicado fehaciente como punto de partida del derecho al reclamo indemnizatorio. <br>
 <br>
 Entonces, resulta aplicable la f&oacute;rmula prevista en el art. 14 de la LRT con las reformas del DNU 1694/09 y la ley 26.773. <br>
 <br>
 En cuanto a la base remuneratoria para el c&aacute;lculo del IBM, la pericia contable ha informado la suma de $2.193,13, el que estimo resulta correcto. <br>
 <br>
 Debe desestimarse la observaci&oacute;n efectuada por el actor en cuanto que debe considerarse lo que debi&oacute; cobrar con los adicionales de categor&iacute;a que reclama y horas extras trabajadas. Ello, por un lado, porque se debe considerar a los salarios devengados, como lo dice el art.12 de la LCT, cuya inconstitucionalidad no ha sido planteada por el actor. <br>
 <br>
 Tampoco pueden incluirse las horas adicionales que habr&iacute;a trabajado, no s&oacute;lo porque el actor est&aacute; calificado de personal jer&aacute;rquico o fuera de CCT sino porque aunque as&iacute; no fuera ser&iacute;a f&aacute;cticamente imposible de determinarlas con los elementos probatorios tra&iacute;dos a la causa . <br>
 <br>
 Aplicando la f&oacute;rmula prevista por el art. 14 de la LRT, utilizando el IBM que informa la pericia contable: <br>
 <br>
 2.193,13 x 53 x 1,75 (coef. Edad 65:37) x 22%=$44.750,81. <br>
 <br>
 Si tomamos como base indemnizatoria actualizada por el Indice RIPTE conforme ley 26.773, de $ 369.630, seg&uacute;n Res SSS nro. 34/13, al 28-02-13, se arriba a la suma de $81.318,60. <br>
 <br>
 Se admite el quantum indemnizatorio en la suma de $81.318,60 por ser m&aacute;s beneficiosa para el trabajador. <br>
 <br>
 A ello hay que agregar el pago adicional &uacute;nico previsto en el art. 3 de la ley 26.773 del 20%, es decir, de $16.263,72. <br>
 <br>
 Concluyo que la indemnizaci&oacute;n por incapacidad laboral parcial y definitiva del actor es de $97.582,32. <br>
 <br>
 INCONSTITUCIONALIDAD DEL ART. 6 DE LA LRT. <br>
 <br>
 Este Tribunal, siguiendo el criterio sustentado por la S. Corte, ha ratificado y confirmado lo que ya ha expuesto en los Considerandos de otros fallos sosteniendo que "la funci&oacute;n judicial consiste en declarar el derecho aplicable al caso concreto, interpretando adecuadamente las normas existentes, sin facultad de crear otras con el pretexto de que la soluci&oacute;n a que se arribe, no resulte equitativa, ya que, de otro modo interferir&iacute;a en la esfera de competencia del legislador" (C.N.L.T. SALA III, A.-T. 1984-D-1.816). Cabr&iacute;a tan s&oacute;lo efectuar en el "caso concreto" el control de constitucionalidad del derecho aplicable, restringi&eacute;ndose el Juzgador en esta funci&oacute;n a "descalificar las normas en las que el contenido no se adecue a los fines cuya realizaci&oacute;n persiguen o cuando consagran una manifiesta inequidad" (Sala V.-D.T. 1987-D-1655; D.T.1984-D-1436).Si as&iacute; no procediere, ser&iacute;a el propio Tribunal el que estar&iacute;a violando los l&iacute;mites de su propia jurisdicci&oacute;n, excediendo las atribuciones de control que constitucionalmente se adopta, admite y se le acuerda y que s&oacute;lo puede quedar circunscripto al tratamiento en el caso concreto, provocando una declaraci&oacute;n de inconstitucionalidad in abstracto, a todas luces atentatorias del o rden institucional dentro del estado de derecho en el cual se inscribe nuestra ley fundamental en cuanto que violar&iacute;a el debido proceso y defensa en juicio (art. 18 C.N.) resguardado a trav&eacute;s de las mismas los principios de bilateralidad y contradicci&oacute;n (CSJN v. fallos 324-754, etc.). <br>
 <br>
 La dolencia que padece el trabajador no est&aacute; contemplada en el Listado de Enfermedades Profesionales (T.E.I.L.-Decreto 658/96 y 659/96) y s&oacute;lo se indemniza cuando es consecuencia de un accidente de trabajo. Por ello es que el actor plante&oacute; en su demanda la inconstitucionalidad del art. 6 de la L.R.T. <br>
 <br>
 Mi parte ha expuesto extensamente los fundamentos de la admisi&oacute;n de esta inconstitucionalidad en los autos nro. 33.344 carat. "Ib&aacute;&ntilde;ez Justo Pastor c/ Municipalidad de Las Heras"- Agosto/07) los que doy aqu&iacute; por reproducidos en honor a la brevedad y en base la doctrina sentada en el precedente "Borecki Eduardo en J." donde se consider&oacute; irrazonable e inconstitucional la prohibici&oacute;n de considerar no resarcibles a las enfermedades no incluidas en el listado vinculadas causal o concausalmente con el trabajo (arts. 17 y 19 y 75 inc. 22 C.N.). <br>
 <br>
 En base a ello, es que declaro la inconstitucionalidad del art. 6 ap.2 de la LRT y considero resarcible la dolencia antedicha. <br>
 <br>
 INCONSTITUCIONALIDAD DEL ART. 39 DE LA LRT. <br>
 <br>
 Atento a la normativa aplicada en el caso de autos deviene in abstracto la aplicaci&oacute;n de esta norma, en cuanto que el reclamo de la reparaci&oacute;n extrasist&eacute;mica ha sido objeto de un acuerdo transaccional. <br>
 <br>
 Cabe aclarar que, conforme lo dispuesto por nuestro Superior Tribunal provincial en los autos nro. 99.155 caratulados "Farini Jos&eacute; Raul en J.38.618 Farini Jos&eacute; R. c/ Prevenci&oacute;n ART S.A. p/Accidente s/ Inc. Cas.", del 16-06-11, corresponde a la codemandada ART el pago total de la indemnizaci&oacute;n sist&eacute;mica. As&iacute; ha dicho el Superior Tribunal que "el sistema obliga a la ART (y al empleador autoasegurado) a otorgar las prestaciones previstas en la LRT, no son ellas las que se reducen, sino la obligaci&oacute;n resarcitoria del tercero, toda vez que de la reparaci&oacute;n que se pueda reclamar a &eacute;ste deber&aacute; deducirse el importe de las prestaciones percibidas o que deban percibirse de parte de la ART".s&oacute;lo puede ser tenida como parte de lo que v&aacute;lidamente puede reclamar al tercero sin perjuicio de las prestaciones que por medio del presente juicio laboral, intenta cobrar el actor a su ART (art. 39 inc.4 de la LRT)". <br>
 <br>
 Por todo lo expuesto la demanda prospera en la suma de $97.582,32 la que devengar&aacute; intereses legales desde 28-02-13 y hasta su efectivo pago. <br>
 <br>
 El tribunal estima que, respecto de la indemnizaci&oacute;n por reparaci&oacute;n integral y rubros no retenibles e indemnizatorios reclamados a Arcos Mendocinos S.A., el acuerdo celebrado en autos entre constituye una justa composici&oacute;n de los intereses y derecho de las partes (art.15 LCT). <br>
 <br>
 Intereses. <br>
 <br>
 Respecto de la tasa de inter&eacute;s aplicable, atento a lo resuelto por nuestro superior Tribunal en autos nro. CUIJ 13-00844567-7/1 caratulados "GALENO ART S.A. en J. NRO. 26.349 "CRUZ PEDRO JUAN C/ MAPFRE ART S.A. P/ ACCIDENTE S/ REC. EXTR. CASACION", declar&oacute; a la Res. 414/99 de la SRN inconvencional e inconstitucional. <br>
 <br>
 Siguiendo los argumentos vertidos por mi colega, Dr. Milutin en autos nro.151.501 caratulados "Zarate German Adolfo c/ Galeno ART S.A. por/Accidente", si bien el fallo del Superior Tribunal no es obligatorio al no tratarse de un fallo plenario (art. 149 del CPC) cuyos argumentos no comparte este Tribunal (salvo los del voto preopinante del Dr.Valerio), a fin de evitar un desgaste jurisdiccional innecesario, y en pos de unificar los criterios existentes entre las C&aacute;maras del Trabajo, y evitar la prolongaci&oacute;n de los procesos, tomo los argumentos del Dr. Adaro y Palermo declaro la inconstitucionalidad de la Res. 414/99 de la SRN y considero aplicable en este caso concreto la tasa para pr&eacute;stamos de libre destino a 36 meses fijada por el BNA.ASI VOTO. <br>
 <br>
 Los Dres. Elcira Georgina de la Roza y Alfredo Milutin dijeron que por sus fundamentos se adhieren al voto que antecede. <br>
 <br>
 A LA TERCERA CUESTION LA DRA. MARIA DEL C. NENCIOLINI DIJO: <br>
 <br>
 Las costas, siguiendo el principio chiovendano de la derrota, se imponen a cada una de las demandadas en proporci&oacute;n al monto condenatorio de cada una de ellas (arts. 35 y 36 C.P.C. y art. 31 C.P.L. y T.). ASI VOTO. <br>
 <br>
 Los Dres. Elcira Georgina de la Roza y Alfredo Milutin dijeron que por sus fundamentos se adhieren al voto que antecede. <br>
 <br>
 Mendoza, 5 de Julio de 2.018. <br>
 <br>
 Y VISTOS: <br>
 <br>
 Este Tribunal en Acuerdo RESUELVE: <br>
 <br>
 I.- Declarar en este caso concreto la inconstitucionalidad del art. 6 ap.2 de la LRT, devenir in abstracto la inconstitucionalidad del art. 39 de la LRT y declarar la inconstitucionalidad de la Res. SRN nro.414/99, con COSTAS EN EL ORDEN CAUSADO. <br>
 <br>
 II- HACER LUGAR a la demanda instada por ESTEBAN MIGUEL MARCHESE condenando a LA CAJA ART S.A. hoy su continuadora EXPERTA ART S.A. a abonar en concepto de indemnizaci&oacute;n tarifada de incapacidad laboral devenida de una enfermedad profesional siqui&aacute;trica, con una incapacidad laboral parcial y definitiva del orden del 22% de la T.O. la suma de pesos NOVENTA Y SIETE MIL QUINIENTOS OCHENTA Y DOS CON 32/100 ($97.582,32) en el plazo de CINCO DIAS a contar de la notificaci&oacute;n de la presente, con m&aacute;s sus intereses legales conforme lo resuelto en la Segunda Cuesti&oacute;n. CON COSTAS A CARGO DE LA DEMANDADA. <br>
 <br>
 III.- HOMOLOGAR el acuerdo celebrado entre ESTEBAN MIGUEL MARCHESE y ARCOS MENDOCINOS S.A.en concepto de indemnizaci&oacute;n por reparaci&oacute;n integral de incapacidad siqui&aacute;trica y rubros emergentes del despido, en la suma de pesos CIENTO SESENTA MIL ($160.000,00) con fuerza de ley para las partes.CON COSTAS A CARGO DE LA DEMANDADA. <br>
 <br>
 IV. Firme que sea la presente, pase al Departamento Contable para practicar liquidaci&oacute;n y se regulen los honorarios de los letrados y peritos actuantes, debiendo tenerse presente lo dispuesto por el art. 277 de la L.C.T. a los efectos de su c&aacute;lculo y la p&eacute;rdida de honorarios dispuesta a fs. 587 respecto del Dr. Carrizo Santillan. <br>
 <br>
 V.- Emplazar a cada una de las demandadas a abonar en el plazo de CINCO DIAS los Aportes Jubilatorios Ley 5059 y Derecho Fijo colegio de Abogados y en el plazo de TREINTA DIAS la Tasa de Justicia, en proporci&oacute;n a los montos de los que cada una result&oacute; condenada, bajo apercibimiento de ley. <br>
 <br>
 VI.- Comun&iacute;quese el presente resolutorio a la Superintendencia de Riesgos de la Naci&oacute;n indicando D.N.I. y/o CUIL del trabajador. <br>
 <br>
 CUMPLASE, NOTIFIQUESE Y REGISTRESE <br>
 <br>
 DRA. ELCIRA GEORGINA DE LA ROZA - Camarista <br>
 DR. ALFREDO EDUARDO MILUTIN - Camarista <br>
 DRA. MARIA DEL CARMEN NENCIOLINI - Camarista</p>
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
