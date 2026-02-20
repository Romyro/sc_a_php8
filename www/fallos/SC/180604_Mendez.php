<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="erreius";
//$edi="ij";
//$edi="laley";
//$edi="microjuris";
$edi="rubinzal";
//$Ip="1";
$Ip = getRealIpAddr();
if($Ip==""){
	switch($edi){
			case "actualidad": $web="http://www.actualidadjuridica.com.ar"; break;
			case "eldial": $web="https://www.eldial.com"; break;
			case "erreius": $web="https://www.erreius.com/"; break;
			case "ij": $web="https://ar.ijeditores.com/"; break;
			//case "laley": $web="informacionlegal.com.ar"; $mas=""; break;
			case "microjuris": $web = "http://ar.microjuris.com"; break;
			case "rubinzal": $web="http://www.rubinzalonline.com.ar"; break;
		}//end switch
	//header("Location: $web"); exit;
}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>MENDEZ</title>

<style>

*{box-sizing:border-box; font-family:Arial, Helvetica, sans-serif; font-size:16px; margin:0; padding:0; }
body{margin:2px 20px; padding:0 20px;  }
b{font-family:inherit; font-size:inherit; font-weight:bold; color:inherit; }


#top{background-color:#023E68; color:#FFFFFF; }

#top h1, #top h2{display:block; }

#top h1{background-color:#023E68; padding:10px 20px; font-size:22px; font-weight:bold; }

#top h1 .poju{font-size:19px; font-weight:normal; }

#top h2{background-color:#034F84; padding:5px 20px; font-size:18px; font-weight:normal; text-align:right; }

.datos{margin:5px 0 10px 0; padding:15px 15px 15px 30px; border:1px solid #EEEEEE; }

#pie p{text-align:right; font-size:12px; color:#012640; }
#pie p .mas{font-size: 10px; }
#pie p .mas a{font-size: inherit; color: inherit; }


#ediOrigen{  }

.expediente, .fecha, .tribunal{font-weight:bold; padding:5px 0; }

#ediOrigen div p{padding:5px 0; }

.expediente{font-size:20px; }

#actualidad, #eldial, #erreius, #ij, #microjuris, #rubinzal{display:none; }

#ediOrigen div p a{font-weight:bold; text-decoration:none; }

#actualidad > p:nth-child(1) > a:nth-child(1){color:#A1161A; }
#actualidad > p:nth-child(2){margin:15px 0; padding:5px 0px; color:#B21211; font-size:14px; }
#actualidad > p:nth-child(3){margin:10px 0; padding:10px 0px; border-top:1px solid #666666; border-bottom:1px solid #666666; font-size:14px; }


#eldial p a span{font-size:18px; }
#eldial p a span.rojo{color:#BF2126; }
#eldial p a .azul{color:#08517C; }
#eldial > p:nth-child(1) > span:nth-child(2){color:#BF2126; font-size:14px; }
#eldial > p:nth-child(2), 
#eldial > p:nth-child(4){margin:10px 0 5px 0; padding:10px 0px 5px 0; border-bottom:1px dotted #CCCCCC; font-size:15px;  }
#eldial > p:nth-child(3),
#eldial > p:nth-child(5){margin:5px 0 5px 0; padding:5px 0px 5px 0;font-size:15px; color:#3A77BB;  }
#eldial > p:nth-child(5){color:#184365; }


#erreius > p:nth-child(2){margin:10px 0; padding:10px 0px; border-top:1px solid #666666; border-bottom:1px solid #666666; font-size:14px; font-style:italic; font-weight:bold; }

#ij > p:nth-child(1){color:#f14037; font-size:15px; }
#ij > p:nth-child(1) > a:nth-child(1){color:#f14037; font-size:18px; }
#ij > p:nth-child(2){margin:10px 0 10px 0; padding:10px 0 10px 0; border-top:1px solid #666666; border-bottom:1px solid #666666; font-size:15px; font-weight:bold; }
#ij > p:nth-child(2) > label:nth-child(1){font-size:14px; font-weight:normal; }
#ij > p:nth-child(3){margin:10px 0 10px 0; padding:10px 0 10px 0; font-size:14px; font-weight:normal; }
#ij > p:nth-child(4){text-align:center; }


#microjuris > p:nth-child(1){font-size:15px; }
#microjuris > p:nth-child(1) > a:nth-child(1){color:#075084; font-size:18px; }
#microjuris > p:nth-child(1) > a:nth-child(1) > span:nth-child(1){color:#01adf2; }
#microjuris > p:nth-child(2){margin:10px 0; padding:30px 0 5px 0; border-top:1px solid #075084; border-bottom:0px solid #075084; font-size:15px; font-weight:bold; color:#075084; }
#microjuris > p:nth-child(3){margin:1px 0 5px 0; padding:0 0 0 0; font-size:15px; font-weight:normal; }
#microjuris > p:nth-child(4){margin:10px 0; padding:10px 0; border-top:1px solid #075084;text-align:center; font-size:14px; font-weight:bold;  }


#rubinzal > p:nth-child(1){font-size:15px; color:#3165A8; }
#rubinzal > p:nth-child(1) > a:nth-child(1){color:#3165A8; font-size:18px; }
.azul{color:#3165A8 !important; display:inline; margin-bottom:inherit; font-size:15px; }
#sumarios p{border-bottom:1px solid #D6D6D6; padding:15px; }
#sumarios p span.azul{display:block; margin-bottom:7px; font-weight:700;  }
#sumarios p:last-of-type,  #sumarios p .azul{border-bottom:0px solid #D6D6D6; padding-bottom:0;}


p{text-align:justify; }
#sumarios p, #texto p, #sumarios > h3:nth-child(1){font-size:15px;}


@media (max-width: 700px) {
	body{margin:5px 3px; padding:0 3px; }
	#top{text-align:center; padding:5px;}    
	#pie{padding:2px; }
}

#texto.datos p, #sumarios > h3:nth-child(1){text-indent:0px; line-height:150%; padding:10px 15px; }
#texto.datos p.sintab{text-indent:0; }


</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">M&eacute;ndez Benavidez, Mar&iacute;a Ang&eacute;lica vs. Municipalidad de Luj&aacute;n de Cuyo s. Acci&oacute;n procesal administrativa</div>
	<div class="fecha">04/06/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda,  Mendoza</div>
		
	<div id="ediOrigen">
		<div id="actualidad">	
			<p><a href="<?php echo $web; ?>" target='_blank' title="Actualidad Juridica">ACTUALIDAD JUR&Iacute;DICA</a>&nbsp;<span class="cita">C&oacute;digo Un&iacute;voco: 19607</span></p>	
			<p>BENEFICIO DE LITIGAR SIN GASTOS. FALLECIMIENTO DEL PETICIONANTE. Efectos. Caducidad del beneficio. Facultades de los herederos. Alcance</p>
			<p><b>El Caso: </b>Pegar texto </p>
		</div>	
		
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo">AAA7CE</span></p>
			<p>Resumen del Fallo</p>
			<p>La C&aacute;mara Nacional en lo Criminal y Correccional confirm&oacute; los procesamientos del m&eacute;dico y de la anestesista que practicaron la video endoscop&iacute;a de la reconocida periodista D&eacute;bora P&eacute;rez Volpin, caus&aacute;ndole la muerte a ra&iacute;z de una perforaci&oacute;n en el es&oacute;fago.</p>
			<p>Carátula otra vez</p>	
			<p>HOMICIDIO CULPOSO. Médico endoscópico y anestesista que practican una video endoscopía digestiva alta (VEDA), causando una perforación instrumental del esófago torácico. Muerte de la paciente. Impericia. Negligencia. Inobservancia de las reglas del arte de curar. PROCESAMIENTOS. EMBARGO. CONFIRMACIÓN</p>
		</div>	
		
		<div id="erreius">
			<p><a href="<?php echo $web; ?>" title="Erreius" target="_blank"><img src="editoriales/images/erreius-logo-gris.png" alt="Erreius" width="75"></a>&nbsp;
Cita digital: IUSJU000000</p>
			<p>Se hace lugar a la demanda interpuesta y se condena al Gobierno de la Ciudad de Buenos Aires a indemnizar a la actora (ama de casa) por los da&ntilde;os y perjuicios que habr&iacute;a sufrido en virtud del accidente ocurrido en la v&iacute;a p&uacute;blica en momentos en que se encontraba cruzando una calle cuando involuntariamente introdujo su pierna derecha en un agujero que presentaba la tapa met&aacute;lica de un sumidero destruido.</p>
		</div>
		
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank">IJ Editores</a> - Cita: IJ-XDIII-219</p>
			<p><label>Voces: </label>Daño - Eximentes de la Responsabilidad - Deber de Seguridad - Responsabilidad del Banco</p>
			<p>Cuantificaci&oacute;n</p>
			<p><img src="SC/ij.png" alt="cuantificaci&oacute;n"></p>
		</div>
		
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank">Microjuris<span>.com</span></a>&nbsp;Cita: MJ</p>
			<p>VOCES</p>
			<p>El locatario tiene a su cargo la conservaci&oacute;n de la cosa en buen estado en su car&aacute;cter de tenedor, deudor a su vez de la obligaci&oacute;n de restituirla</p>
			<p>Cuadro Cuantificatorio<br>&nbsp;<br><img src="/fallos/01CC03/52248.png" border="0"  ></p>
		</div>
			
		<div id="rubinzal">			
			<p><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - Cita: RC J 5142/18</p>	
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		
<div id="sumarios" class="datos">
	<h3>Sumario de la sentencia</h3>
	<p><span class="azul">Contrataciones sucesivas - Desviaci&oacute;n de poder - Municipios y Comunas - Inc. c, art. 15, Ley 5892 de Mendoza.</span>
	Se anulan los decretos del intendente de la municipalidad demandada que denegaron a la actora el derecho a percibir una indemnizaci&oacute;n por la baja de su contrataci&oacute;n y se condena a la accionada a abonarle la suma de $ 39.741,02, con sus intereses legales, desde la fecha que se le notific&oacute; la baja hasta el momento del efectivo pago; pues, la comuna obr&oacute; de modo ileg&iacute;timo al extender en forma sucesiva e ininterrumpida, por cuatro a&ntilde;os, ocho meses y quince d&iacute;as su contrataci&oacute;n, bajo la modalidad de &quot;personal temporario&quot;, en exceso del l&iacute;mite temporal que contempla el inc. c, art. 15, Ley 5892 de Mendoza, en clara desviaci&oacute;n de poder, desde que la contrataci&oacute;n extendida en el tiempo tuvo por objetivo encubrir una designaci&oacute;n permanente; pudiendo razonablemente inferirse que las tareas que realizaba la accionante corresponden a servicios ordinarios y permanentes de la administraci&oacute;n p&uacute;blica municipal, ello sumado al lapso al que se desempe&ntilde;&oacute; y la existencia de un legajo personal, resultan circunstancias aptas para generarle una leg&iacute;tima expectativa de continuidad en la relaci&oacute;n de empleo. </p>
</div>
		

		
<div id="texto" class="datos">
	<p><b>Texto completo de la sentencia</b><br>&nbsp;</p>
	<p>En Mendoza, a cuatro (04) d&iacute;as del mes de junio del a&ntilde;o dos mil dieciocho, reunida la Sala Segunda de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa N&deg; 13-03939669-0 caratulada: "MENDEZ BENAVIDEZ MAR&Iacute;A ANGELICA C/ MUNICIPALIDAD DE LUJAN DE CUYO P/ ACCI&Oacute;N PROCESAL ADMINISTRATIVA".</p>
	<p>Conforme lo decretado a fs. 97, se deja constancia del orden de estudio efectuado en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal: primero Dr. Jos&eacute; V. VALERIO, segundo Dr. Mario D. ADARO y tercero Dr. Omar A. PALERMO.</p>
<p>ANTECEDENTES:</p>
<p>A fs. 5/11 se presenta, mediante representante, la Sra. Mar&iacute;a Ang&eacute;lica Mendez Benavidez, invocando denegatoria t&aacute;cita, y solicita la nulidad del Decreto N&deg; 494 de la Municipalidad de Luj&aacute;n de Cuyo de fecha 16/02/2016 y sus resolutivos concordantes. Consecuentemente, pide que se ordene a la demandada el pago de una indemnizaci&oacute;n dado el car&aacute;cter intempestivo de la ruptura contractual.</p>
<p>A fs. 20/21 se admite la acci&oacute;n interpuesta y se ordena correr traslado de la demanda a la contraria.</p>
<p>A fs. 29/32 vta. contesta la Municipalidad de Luj&aacute;n de Cuyo solicitando el rechazo de la acci&oacute;n con costas.</p>
<p>A fs. 35 y vta. se notifica a Fiscal&iacute;a de Estado, obrando su contestaci&oacute;n a fs. 37/38 vta.</p>
<p>A fs. 50/53 la actora responde el traslado conferido a fs. 40.</p>
<p>Admitidas y producidas las pruebas ofrecidas a fs. 56 y agregados los alegatos presentados por las partes a fs. 86/91, dictamina el Sr. Procurador General a fs. 93/94 vta.</p>
<p>A fs. 96 se llama al acuerdo para sentencia y se deja constancia del orden de estudio de la causa por parte de los Se&ntilde;ores Ministros del Tribunal.</p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
<p>PRIMERA: &iquest;Es procedente la acci&oacute;n procesal administrativa interpuesta?</p>
<p>SEGUNDA: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>TERCERA: Pronunciamiento sobre costas.</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N EL DR. VALERIO, dijo:</p>
<p>I. RELACI&Oacute;N SUCINTA DE LAS CUESTIONES PLANTEADAS</p>
<p>A.- Posici&oacute;n de la accionante.</p>
<p>Solicita la declaraci&oacute;n de ilegitimidad y nulidad del Decreto N&deg; 494 de la Municipalidad de Luj&aacute;n de Cuyo de fecha 16/02/2016 y sus resolutivos concordantes, en especial la denegatoria t&aacute;cita reca&iacute;da en el Concejo Deliberante y consecuentemente pide que se ordene a la demandada el pago de una reparaci&oacute;n pecuniaria dado el car&aacute;cter intempestivo de la ruptura contractual, con m&aacute;s los intereses que correspondan hasta la fecha de su efectivo pago.</p>
<p>Relata que ingres&oacute; a trabajar como empleada de la Comuna demandada el 1/12/2008, mediante Decreto N&deg; 796/2013 de fecha 24/11/2008, cumpliendo funciones durante casi cinco a&ntilde;os, como encargada administrativa de la Delegaci&oacute;n Las Compuertas y del Informador Tur&iacute;stico all&iacute; ubicado. </p>
<p>Agrega que el cargo de "Empleado - Categor&iacute;a A" es el m&aacute;s bajo dentro del escalaf&oacute;n municipal y que las actividades que cumpl&iacute;a no correspond&iacute;an a lo que ordenaba la Ley 5892.</p>
<p>Expresa que la relaci&oacute;n se desarroll&oacute; con normalidad hasta fines del a&ntilde;o 2011, cuando se neg&oacute; a realizar campa&ntilde;a electoral por lo que fue presionada hasta el punto de dar por finalizada su contrataci&oacute;n el d&iacute;a 15/08/2013 sin m&aacute;s motivo que la sola voluntad del Intendente. Consecuentemente, inici&oacute; reclamo administrativo, originando el expediente n&deg; 6165/2015 caratulado "Mendez Mar&iacute;a Ang&eacute;lica p/ reclamo Administrativo" que fue rechazado, de modo extempor&aacute;neo, por Decreto n&deg; 494 de fecha 16/02/2016.</p>
<p>En virtud de tal resultado, expresa que interpuso recurso de apelaci&oacute;n contra el referido decreto, lo que gener&oacute; el expediente n&deg; 070-C-2016 en el seno del Honorable Concejo Deliberante de la comuna demandada. Agrega que con fecha 01/04/2016 solicit&oacute; pronto despacho y que, una vez vencido el plazo legalmente establecido, interpuso la presente acci&oacute;n.</p>
<p>Sostiene que, conforme la jurisprudencia vigente, corresponde el pago de una reparaci&oacute;n pecuniaria por la ruptura intempestiva de la relaci&oacute;n de empleo p&uacute;blico.</p>
<p>B.- Posici&oacute;n de la demandada.</p>
<p>Responde la acci&oacute;n solicitando su rechazo con costas. Expresa que la defensa se articula &uacute;nicamente sobe la legalidad del acto administrativo pero no sobre el monto indemnizatorio dado que no ha sido indicado en la demanda, cercenando de este modo el derecho de defensa en juicio.</p>
<p>Asevera que esta omisi&oacute;n por s&iacute; sola es motivo suficiente para rechazar la acci&oacute;n incoada puesto que se desconoce si la reparaci&oacute;n solicitada obedece a da&ntilde;o moral o si est&aacute; enmarcada en la Ley de Contrato de Trabajo o en el Estatuto del Empleado P&uacute;blico.</p>
<p>Formula negativas gen&eacute;ricas y espec&iacute;ficas de las circunstancias invocadas por la accionante.</p>
<p>Luego de relatar de qu&eacute; modo se inici&oacute; el v&iacute;nculo, sostiene que la relaci&oacute;n se desarroll&oacute; sin mayores inconvenientes hasta que el Director del &Aacute;rea de Turismo solicit&oacute; la baja de la actora a partir del 1&deg; de agosto del a&ntilde;o 2013, decisi&oacute;n que se encuadr&oacute; en la necesidad de modificar la planta de personal a fin de optimizar al m&aacute;ximo los recursos econ&oacute;micos y humanos. En este sentido destaca que la actora jam&aacute;s revisti&oacute; el car&aacute;cter de empleada de planta permanente, sino que ingres&oacute; como personal contratado y que, aun cuando la contrataci&oacute;n se haya prorrogado en el tiempo, esta circunstancia por s&iacute; sola no es suficiente para modificar su situaci&oacute;n de revista.</p>
<p>Asevera que el decreto impugnado no resulta arbitrario ni carente de fundamento, por el contrario, la baja de la Sra. Mendez se dispuso con el objetivo de mejorar los est&aacute;ndares en la prestaci&oacute;n de servicios dentro de un marco de reordenamiento de la planta de personal.</p>
<p>C- Posici&oacute;n de Fiscal&iacute;a de Estado.</p>
<p>Adhiere a la contestaci&oacute;n y defensa formulada por la demandada directa y act&uacute;a realizando el control de legalidad pertinente, conforme a las facultades conferidas por el art. 177 de la Constituci&oacute;n Provincial y Ley 728.</p>
<p>D- Dictamen del Procurador General.</p>
<p>Considera que corresponde hacer lugar al reclamo indemnizatorio incoado, atendiendo a que la autoridad administrativa municipal aplic&oacute; desde el 01/12/2008 hasta el 15/08/2013 la figura del personal temporario. Es decir que consider&oacute; la empleada para ejecuci&oacute;n de trabajos de car&aacute;cter temporario, estacional o eventual, que por su naturaleza o transitoriedad no pueden ser realizados por personal permanente. Sin embargo, la designaci&oacute;n se prolong&oacute; m&aacute;s all&aacute; del l&iacute;mite permitido por el art. 15 inc. c) de la Ley 5892, lo cual es demostrativo que la vinculaci&oacute;n laboral se ha sustentado en facultades arrogadas que han enmascarado una designaci&oacute;n permanente bajo la apariencia de un nombramiento por tiempo determinado.</p>
<p>II. PRUEBA RENDIDA</p>
<p>Se encuentra incorporada en autos la siguiente prueba instrumental:</p>
<p>- Documentaci&oacute;n obrante a fs. 1/4 vta.; 26/28; 45/49 vta.; 57/64 y 68/69.</p>
<p>- Expediente administrativo n&deg; 06165-2015 caratulado "Mendez Mar&iacute;a Ang&eacute;lica eleva informe s/ Reclamo Administrativo s/ Decreto n&deg; 1508" en 25 fojas y Legajo personal de la agente Mendez Mar&iacute;a Ang&eacute;lica en 18 fojas registrados en este Tribunal como AEV n&deg; 96439/6.</p>
<p>III. SOLUCI&Oacute;N DEL CASO</p>
<p>1.- Cuesti&oacute;n a resolver</p>
<p>En la especie corresponde examinar la legitimidad del rechazo municipal del reclamo de la actora dirigido a obtener una indemnizaci&oacute;n como consecuencia de la desvinculaci&oacute;n dispuesta por la administraci&oacute;n luego de haber estado vinculada durante varios a&ntilde;os como personal temporario.</p>
<p>2.- Plataforma f&aacute;ctica</p>
<p>De las actuaciones administrativas y dem&aacute;s prueba producida en la causa, as&iacute; como de lo afirmado por las partes, surgen los siguientes antecedentes de relevancia para la resoluci&oacute;n del caso:</p>
<p>La actora ingres&oacute; a trabajar bajo dependencia de la Municipalidad de Luj&aacute;n de Cuyo el d&iacute;a 1/12/2008 como administrativa contratada, dentro del sector presupuestario denominado "personal temporario".</p>
<p>Por Decreto de Intendencia n&deg; 1508 fechado el 24 de julio de 2013 se tuvo por concluida la contrataci&oacute;n de la Sra. Mendez, decisi&oacute;n motivada en el reordenamiento de la planta de personal, con la finalidad de optimizar al m&aacute;ximo los recursos econ&oacute;micos y humanos. La baja se efectiviz&oacute; el d&iacute;a 15/08/2013, fecha en que la trabajadora fue notificada.</p>
<p>El d&iacute;a 15 de junio de 2015 la actora interpuso reclamo administrativo en el cual solicit&oacute; el pago de una reparaci&oacute;n pecuniaria, fundado en la ruptura contractual intempestiva, el que fue rechazado por Decreto de Intendencia n&deg; 1524 de fecha 7/09/2015.</p>
<p>Contra dicha resoluci&oacute;n la Sra. Mendez interpuso recurso de revocatoria, el que fue rechazado por Decreto n&deg; 494 fechado el 16 de febrero de 2016 y notificado el d&iacute;a 4 de marzo del mismo a&ntilde;o. Para ese entonces, la actora ya hab&iacute;a presentado (el 23/02/2016) un recurso de apelaci&oacute;n por denegatoria t&aacute;cita ante el Honorable Concejo Deliberante de la Comuna demandada, dando origen al expediente n&deg; 070-C-2016, el cual no tuvo respuesta por parte de la administraci&oacute;n, no obstante la solicitud de pronto despacho incoada el 1/04/2016.</p>
<p>3.- Indemnizaci&oacute;n y protecci&oacute;n contra el despido arbitrario: precedentes del Tribunal sobre Agentes contratados en la Administraci&oacute;n P&uacute;blica.</p>
<p>i.- Fijadas las circunstancias de hecho que hacen a la cuesti&oacute;n en an&aacute;lisis, las que ser&aacute;n valoradas oportunamente, corresponde realizar una revisi&oacute;n de los principios ya sentados por la jurisprudencia del Tribunal referidos al personal contratado.</p>
<p>Ambas Salas del Tribunal registran una serie de precedentes que hacen a los distintos aspectos que se presentan en la relaci&oacute;n del personal contratado, los que resultan conocidos por las partes conforme las propias rese&ntilde;as que realizan tanto en la demanda como en el responde.</p>
<p>As&iacute;, ya se ha hecho referencia sobre aspectos vinculados con la terminolog&iacute;a, la sociolog&iacute;a del problema, su r&eacute;gimen b&aacute;sico, los precedentes de la Corte Federal y de algunos Tribunales Superiores de Provincias, la doctrina y el resumen de otros fallos judiciales (cfr. L.S. 283-326 y 403-115).</p>
<p>En dichas causas se cit&oacute; un precedente de esta Sala donde qued&oacute; establecido que el vencimiento de los tres a&ntilde;os previstos por el Decreto ley 560/73 no produce autom&aacute;ticamente la mutaci&oacute;n del personal temporario a la planta permanente siendo necesario el dictado de un acto administrativo que expresamente lo disponga (E.D. 125-504).</p>
<p>A partir de la recepci&oacute;n a esta Sede de la causa G 812 XLVI, "Recurso de Hecho deducido por la actora en la causa "Gonz&aacute;lez Tamargo, Osvaldo Esteban c/Municipalidad de Mendoza s/A.P.A.", (L.S.: 449-224), la Sala I de esta Suprema Corte de Justicia revis&oacute; la posici&oacute;n que ven&iacute;a trayendo sobre el particular, a la luz de la renovaci&oacute;n en la jurisprudencia de la Corte de la Naci&oacute;n ocurrida con motivo de los precedentes "Madorr&aacute;n" (Fallos 330:1989), "Ramos", "Gonz&aacute;lez Diego" (Fallo del 5-4-2011, publ. en RDLSS 2011, n&deg; 15, p. 1354; Sup. Adm. Junio de 2011, p. 68; LL 2011-C, p. 642; y en IMP 2011-7, p. 198), y "Barbat c. U.B.A." (Fallo del 10-7-2012, causa B.907.XLIV).</p>
<p>En el precedente citado la CSJN hab&iacute;a dejado sin efecto el pronunciamiento dictado por esta Sala II fund&aacute;ndose en que las cuestiones planteadas guardan sustancial analog&iacute;a con las analizadas y resueltas por la Corte Suprema en la causa R. 354.XLIV. "Ramos, Jos&eacute; Luis c/Estado Nacional (Min. De Defensa -A.R.A.) s/Indemnizaci&oacute;n por despido" (Fallos, 333:311).</p>
<p>En dicho fallo el Cimero Tribunal fund&aacute;ndose en la protecci&oacute;n constitucional que otorga el art. 14 bis de la Constituci&oacute;n Nacional, avanz&oacute; sobre el derecho indemnizatorio del actor, atendiendo a la circunstancia que el Estado Nacional contrat&oacute; al Sr. Ramos durante veinti&uacute;n a&ntilde;os en el marco del Decreto 4381/73 en abierta violaci&oacute;n al plazo m&aacute;ximo previsto por la norma que limita la posibilidad de renovaci&oacute;n a un plazo m&aacute;ximo de cinco a&ntilde;os.</p>
<p>Por las circunstancias f&aacute;cticas del caso se concluy&oacute; que la demandada utiliz&oacute; figuras jur&iacute;dicas autorizadas legalmente para casos excepcionales con una evidente desviaci&oacute;n de poder, encubriendo una designaci&oacute;n permanente bajo la apariencia de un contrato por tiempo determinado.</p>
<p>Que ello gener&oacute; en el agente una leg&iacute;tima expectativa de permanencia laboral que merece la protecci&oacute;n que el art. 14 bis de la Constituci&oacute;n Nacional otorga al trabajador contra el despido arbitrario. Y que tal conducta ileg&iacute;tima tambi&eacute;n gener&oacute; responsabilidad frente al actor, la que justifica la procedencia del reclamo indemnizatorio, cuya soluci&oacute;n debe buscarse en el &aacute;mbito del derecho p&uacute;blico y administrativo, aplic&aacute;ndose por analog&iacute;a el art. 11 de la Ley Marco de Regulaci&oacute;n de Empleo P&uacute;blico Nacional n&deg; 25164.</p>
<p>Se concluy&oacute; que la circunstancia de no gozar los agentes contratados del derecho a la estabilidad en el empleo p&uacute;blico y, en consecuencia, no tener derecho a ser reinstalados en el trabajo, no implica que no sean titulares de los otros derechos tutelares del trabajo y del trabajador reconocidos en el art. 14 bis de la Constituci&oacute;n Nacional.</p>
<p>Por el contrario, se dijo, todos los trabajadores que se encuentran vinculados con la Administraci&oacute;n p&uacute;blica gozan del derecho a trabajar, derecho que comprende "el derecho del trabajador a no verse privado arbitrariamente de su empleo". Raz&oacute;n por la cual, si fueran cesanteados en forma infundada, deben repar&aacute;rseles los perjuicios sufridos.</p>
<p>Los trabajadores dependientes de la Administraci&oacute;n p&uacute;blica, aunque no gocen del derecho "a la estabilidad del empleo p&uacute;blico", si se ven perjudicados porque no se les renueva el contrato o porque se les rescinde en forma incausada el v&iacute;nculo laboral, igualmente est&aacute;n amparados por el derecho a la "protecci&oacute;n contra el despido arbitrario" (o estabilidad impropia), consagrados en el art. 14 bis de la C.N.</p>
<p>ii.- Por consiguiente, conforme los precedentes de la C.S.J.N. "Ramos" y "Cerigliano" para que la tutela de este derecho proceda, es decir, la protecci&oacute;n contra el despido arbitrario cuando se trata de personas contratadas por la administraci&oacute;n p&uacute;blica que son dejadas cesantes o cuyos contratos son rescindidos sin causa, deben concurrir alguna de las siguientes circunstancias: desviaci&oacute;n de poder por parte de la Administraci&oacute;n (definido como un vicio grave de la voluntad en la emisi&oacute;n del acto por los Arts. 38 y 63 inc c de la Ley de Procedimiento Administrativo) mediante la utilizaci&oacute;n de figuras autorizadas legalmente para casos excepcionales, con el objeto de encubrir una designaci&oacute;n permanente bajo la apariencia de un contrato determinado (proyectos de investigaci&oacute;n cient&iacute;fica y desarrollo tecnol&oacute;gico, locaciones de servicio o de obra); -actividad de la Administraci&oacute;n P&uacute;blica que resulte apta para generar en el Agente razonables expectativas de permanencia para lo cual resultan circunstancias relevantes, v. gr.: la existencia de un legajo personal; naturaleza transitoria o permanente de las tareas asignadas; reconocimiento de la antig&uuml;edad; realizaci&oacute;n de retenciones y contribuciones con destino a los servicios sociales propios del organismo u ente empleador, etc.</p>
<p>iii.- Sobre la base de tales postulados, en el precedente citado ("Gonz&aacute;lez Tamargo") se concluy&oacute; que resultaba amparado por el derecho constitucional a "no verse privado arbitrariamente del trabajo", el empleado contratado por un Municipio para desempe&ntilde;ar tareas cuya temporalidad no hab&iacute;a sido sino meramente alegada, correspondientes a servicios ordinarios y permanentes de la Administraci&oacute;n demandada, bajo la designaci&oacute;n "a plazo fijo", y que se vio arbitrariamente privado de su fuente de trabajo, luego de desempe&ntilde;arse durante m&aacute;s de 13 a&ntilde;os, a&uacute;n cuando se trat&oacute; de renovaciones mensuales y sucesivas; porque lo anterior, sumado a la existencia de formalidades dispuestas seg&uacute;n el r&eacute;gimen estatutario, resultan circunstancias aptas para generar en el administrado una leg&iacute;tima expectativa de continuidad de la relaci&oacute;n de empleo.</p>
<p>As&iacute; entonces, se conden&oacute; a la Administraci&oacute;n a abonar al ex empleado la indemnizaci&oacute;n prevista en el art. 38 de la Ley 5892, aplicable anal&oacute;gicamente, siendo improcedente la aplicaci&oacute;n de la L.C.T. en lo referente a las indemnizaciones y multas que tales normas prev&eacute;n para los supuestos de despido injustificado.</p>
<p>iv.- Esta Sala II se hab&iacute;a pronunciado sobre el tema en los autos n&deg; 101.091, caratulados: "Municipalidad de la Ciudad de Mendoza en J&deg; 22.270 "Sosa, Pedro Walter C/Municipalidad de la Ciudad de Mendoza P/Despido" S/Inc. Cas." (sentencia del 1-10-2012, registrada en L.S.: 443:141, y rese&ntilde;ada en JA 2012-IV, p. 762). En esa oportunidad se sostuvo que resultaba amparado por el derecho constitucional a "no verse privado arbitrariamente del trabajo", aquel contratado por un municipio para tareas de car&aacute;cter permanente bajo la designaci&oacute;n "temporarias" o "a plazo" fijo, y que se hab&iacute;a visto arbitrariamente privado de su fuente de trabajo, luego de desempe&ntilde;arse a lo largo de 11 a&ntilde;os, a&uacute;n cuando fueron renovaciones sucesivas; porque lo anterior, sumado a la forma de liquid&aacute;rsele las prestaciones, no hac&iacute;a m&aacute;s que demostrar que todo ello result&oacute; apto para generar en el administrado la leg&iacute;tima expectativa de permanencia.</p>
<p>En dicho precedente se sostuvo, asimismo, que la conducta asumida por el municipio demandado en la renovaci&oacute;n sucesiva de los contratos, en exceso del plazo legal establecido por la normativa y sin la razonabilidad que se exige para justificar la contrataci&oacute;n bajo modalidades de excepci&oacute;n, se encontraba en evidente pugna con lo normado en el art. 14 bis de la Constituci&oacute;n Nacional.</p>
<p>A los fines de determinar la cuant&iacute;a de la indemnizaci&oacute;n, este Tribunal sostuvo que no resultaba de aplicaci&oacute;n anal&oacute;gica la L.C.T., sino que corresponde buscar la reparaci&oacute;n dentro del derecho administrativo.</p>
<p>De la misma forma este Tribunal ha reconocido el derecho a la percepci&oacute;n de una indemnizaci&oacute;n por despido arbitrario cuando ha existido, por un lado, desviaci&oacute;n de poder y, por otro, en forma concomitante, se ha generado en el Agente razonables expectativas de permanencia ("GONZALEZ, OSVALDO ESTEBAN C/ MUNICIPALIDAD DE MENDOZA S/ A.P.A.", expte. n&deg; 96523, sentencia de fecha 19/03/2013, Sala 1; "CRAYON, ALEJANDRO SEBASTIAN C/ MUNICIPALIDAD DE LUJAN DE CUYO P/ ACCI&Oacute;N PROCESAL ADMINISTRATIVA" CUIJ: 13-02848816-9, sentencia del 2/10/2017, Sala 2; entre muchos otros).</p>
<p>4.- Aplicaci&oacute;n de la normativa y precedentes jurisprudenciales al caso a resolver.</p>
<p>a) Para comenzar corresponde dejar en claro que, en la especie, la contrataci&oacute;n que un&iacute;a a la accionante con el Municipio se prolong&oacute; en el tiempo en forma continuada por cuatro a&ntilde;os, ocho meses y quince d&iacute;as. As&iacute; surge de lo afirmado por las partes en sus escritos de demanda y contestaci&oacute;n, como as&iacute; tambi&eacute;n de las actuaciones administrativas, en especial de la situaci&oacute;n de revista informada por la comuna demandada (ver fs. 3, 6 del expte. AEV n&deg; 96439/6) en donde se especifica que la Sra. Mendez laboraba en la Direcci&oacute;n de Turismo, como administrativa contratada, en la categor&iacute;a 3-A-AYTE. OBRERO/AUXILIAR, funci&oacute;n 820000 - 82-0-0-00 y se la consideraba personal temporario, no obstante reconocer el mismo informe que la trabajadora prest&oacute; servicios desde el 1/12/2008 hasta el 15/08/2013.</p>
<p>La referida fecha de ingreso tambi&eacute;n qued&oacute; consignada en su legajo personal y en la certificaci&oacute;n de servicios expedida por el municipio (ver fs. 1, 16 y 17 del Legajo incorporado en expte. AEV n&deg; 96439/6). </p>
<p>De modo que la continuidad de la relaci&oacute;n por el periodo de tiempo supra indicado, cuyos contratos no han sido acompa&ntilde;ados, ha quedado evidenciada.</p>
<p>Por su parte no resulta menor el hecho de que el Municipio contaba con legajo personal de la accionante, cuesti&oacute;n que no resulta coherente con la alegada eventualidad de sus tareas.</p>
<p>A igual conclusi&oacute;n me llevan las consideraciones vertidas por el Sr. Delegado Municipal de Las Compuertas al solicitarle al Director de Turismo la incorporaci&oacute;n de una trabajadora que preste servicios en el informador tur&iacute;stico. En efecto, de las expresiones all&iacute; vertidas no puede inferirse m&aacute;s que la habitualidad de las tareas por las que se llev&oacute; a cabo la contrataci&oacute;n (ver fs. 8 del Legajo incorporado en expte. AEV n&deg; 96439/6). </p>
<p>b) Realizada la aclaraci&oacute;n precedente y teniendo presente las pautas normativas y jurisprudenciales expuestas, a la luz de las circunstancias de la causa, concluyo que la acci&oacute;n procesal administrativa debe ser admitida, de conformidad con las siguientes apreciaciones:</p>
<p>En primer lugar, la Municipalidad demandada obr&oacute; de modo ileg&iacute;timo al extender en forma sucesiva e ininterrumpida, por cuatro a&ntilde;os, ocho meses y quince d&iacute;as la contrataci&oacute;n de la Sra. Mendez, bajo la modalidad de "personal temporario", seg&uacute;n fue encuadrada la relaci&oacute;n de empleo p&uacute;blico por dicha comuna, en exceso del l&iacute;mite temporal que contempla el art. 15, inc. c) de la Ley 5892; ello desde que esta modalidad se encuentra prevista s&oacute;lo para cubrir la realizaci&oacute;n de trabajos personales por un tiempo determinado, no superior al a&ntilde;o y, en todo caso, renovable por &uacute;nica vez. En estos autos se encuentra probado que la accionante ingres&oacute; el 1/12/2008 y ha trabajado en forma ininterrumpida hasta el 15/08/2013, fecha en que se le notific&oacute; el Decreto n&deg; 1508-2013 por el cual se tuvo por concluida su contrataci&oacute;n.</p>
<p>De lo expuesto se colige que el Decreto n&deg; 1508-2013 violenta leg&iacute;timas expectativas de permanencia que se generaron en la actora por el accionar de la propia administraci&oacute;n empleadora.</p>
<p>La contrataci&oacute;n que un&iacute;a a la accionante con el Municipio de Luj&aacute;n de Cuyo se fundament&oacute;, entre otras razones, en el elevado n&uacute;mero de consultas de turistas de diferentes puntos del pa&iacute;s y del mundo, debido a la apertura del Dique Potrerillos, la visita a las termas de Cacheuta y la gran cantidad de caba&ntilde;as que alberga el Distrito de Las Compuertas, por todo lo cual se requer&iacute;a la presencia de una persona m&aacute;s que atienda el informador tur&iacute;stico de dicho distrito (ver fs. 8 del Legajo incorporado en expte. AEV n&deg; 96439/6). De all&iacute; que puede razonablemente inferirse que las tareas que realizaba la accionante corresponden a servicios ordinarios y permanentes de la administraci&oacute;n p&uacute;blica municipal. Ello, sumado a que se desempe&ntilde;&oacute; durante cuatro a&ntilde;os, ocho meses y quince d&iacute;as como integrante de la Direcci&oacute;n de Turismo del municipio demandado y la existencia de un legajo personal, resultan circunstancias aptas para generar en la actora una leg&iacute;tima expectativa de continuidad en la relaci&oacute;n de empleo.</p>
<p>c) Corresponde ahora ingresar en el an&aacute;lisis de la causal de desvinculaci&oacute;n. Ello en raz&oacute;n de que se encuentra controvertida esta cuesti&oacute;n, desde que por un lado, la parte actora, sostiene que la ruptura intempestiva del v&iacute;nculo no fue debidamente fundamentada mientras que la demandada en su responde sostiene lo contrario.</p>
<p>Para zanjar esta controversia debemos remitirnos a los considerandos esgrimidos en el Decreto de Intendencia n&deg; 1508/2013 en donde se expres&oacute;, entre otras cuestiones, textualmente: "Que esta gesti&oacute;n realiza peri&oacute;dicos estudios con el objetivo de mejorar los est&aacute;ndares en la prestaci&oacute;n de servicios" y "Que dentro de un marco de reordenamiento de la planta de personal, que tiene como finalidad optimizar al m&aacute;ximo recursos econ&oacute;micos y humanos, es que surge la necesidad ineludible de modificar la misma" .</p>
<p>Se advierte que los fundamentos vertidos en el referido decreto no resultan suficientes para legitimar la decisi&oacute;n administrativa consistente en tener por concluida la contrataci&oacute;n de la Agente Municipal, Mar&iacute;a Ang&eacute;lica M&eacute;ndez, sin la correlativa obligaci&oacute;n de abonar la correspondiente indemnizaci&oacute;n, conforme a los precedentes jurisprudenciales supra se&ntilde;alados. </p>
<p>Consecuentemente, teniendo en cuenta la &iacute;ndole de las tareas y el plazo de contrataci&oacute;n, corresponde reconocer la indemnizaci&oacute;n peticionada ello en tanto la demandada utiliz&oacute; figuras jur&iacute;dicas autorizadas legalmente, en clara desviaci&oacute;n de poder, desde que la contrataci&oacute;n extendida en el tiempo tuvo por objetivo encubrir una designaci&oacute;n permanente.</p>
<p>Asimismo, resulta indubitable que la contrataci&oacute;n temporaria que vincul&oacute; a la accionante con la comuna entre el 1/12/2008 y el 15/08/2013, excedi&oacute; el plazo m&aacute;ximo previsto por la Ley N&deg; 5892, no ajust&aacute;ndose a ninguna de las modalidades de excepci&oacute;n previstas en el art. 15 de esa norma.</p>
<p>En ese orden de ideas considero procedente el reclamo indemnizatorio que diera origen a la presente acci&oacute;n, correspondiendo aplicar al caso los principios jurisprudenciales supra rese&ntilde;ados.</p>
<p>d) Logradas las conclusiones precedentes, abordar&eacute; el planteo formulado por la comuna demandada, en cuanto a la falta de especificaci&oacute;n del monto indemnizatorio pretendido por la accionante, lo que a su entender cercena el derecho de defensa en juicio, puesto que desconoce si la reparaci&oacute;n solicitada obedece a da&ntilde;o moral o si est&aacute; enmarcada en la Ley de Contrato de Trabajo o en el Estatuto del Empleado P&uacute;blico.</p>
<p>Sobre este punto cabe recordar que conforme a la reiterada jurisprudencia de este Tribunal, respecto al r&eacute;gimen aplicable a los fines de determinar la cuant&iacute;a de la indemnizaci&oacute;n, no resulta de aplicaci&oacute;n anal&oacute;gica la Ley de Contrato de Trabajo para resguardar los derechos de los trabajadores vinculados a la Administraci&oacute;n mediante contratos "temporales" en forma reiterada y sucesiva a lo largo de varios a&ntilde;os, ante la no renovaci&oacute;n o rescisi&oacute;n sin causa de los mismos, sino que la soluci&oacute;n debe encontrarse en el derecho administrativo (LS 443-141, entre otros). En esta l&iacute;nea, en casos an&aacute;logos al presente, se ha condenado a la Administraci&oacute;n demandada a abonarle la indemnizaci&oacute;n dispuesta por el art. 38 de la Ley 5892 (LS 449-75; 450-46; 465-081).</p>
<p>Siguiendo la l&iacute;nea jurisprudencial citada, no se advierte de qu&eacute; manera la falta de consignaci&oacute;n del monto indemnizatorio pretendido puede acarrear la violaci&oacute;n al derecho de defensa, m&aacute;xime cuando la pretensi&oacute;n ha sido claramente expuesta en el exordio del escrito de demanda, en donde a la postre del pedido de declaraci&oacute;n de ilegitimidad y nulidad del acto administrativo atacado, la actora ha solicitado que este tribunal ordene a la demandada a pagar una reparaci&oacute;n pecuniaria dado el car&aacute;cter intempestivo de la ruptura contractual, al amparo de la protecci&oacute;n contra el despido arbitrario y conforme a la jurisprudencia de la Corte Suprema de Justicia de la Naci&oacute;n.</p>
<p>Por estas razones el planteo abordado en este punto no puede ser admitido.</p>
<p>e) Abordar&eacute; a continuaci&oacute;n la pretensi&oacute;n indemnizatoria de la accionante, teniendo en cuenta que por la &iacute;ndole de las tareas y el plazo de contrataci&oacute;n es de aplicaci&oacute;n el reconocimiento indemnizatorio ya rese&ntilde;ado.</p>
<p>En ese sentido, teniendo en cuenta lo indicado y aplicando al caso los principios jurisprudenciales supra rese&ntilde;ados, el modo m&aacute;s apropiado de resarcirla debe buscarse en el Estatuto del Empleado Municipal, y si bien no se trata el caso de una supresi&oacute;n de unidades de la administraci&oacute;n o cancelaci&oacute;n de funciones dentro del municipio, considero razonable, a los efectos de la reparaci&oacute;n reconocida, que la indemnizaci&oacute;n se liquide por todo el per&iacute;odo en que la actora prest&oacute; funciones en la comuna en la forma dispuesta en el art. 38 p&aacute;rrafos segundo y tercero de la Ley N&deg; 5892, es decir "un mes de sueldo por cada a&ntilde;o de servicio o fracci&oacute;n mayor de tres meses, tomando como base la asignaci&oacute;n de su categor&iacute;a, con m&aacute;s el coeficiente de adecuaci&oacute;n de grado y los adicionales remunerativos y bonificables que estuviere percibiendo al momento de cesar en su funci&oacute;n" -categor&iacute;a "A" -, a lo que debe adicionarse los seis meses de remuneraci&oacute;n &iacute;ntegra, atento a la inoportuna notificaci&oacute;n de la conclusi&oacute;n de la contrataci&oacute;n, esto &uacute;ltimo en consonancia con lo resuelto a partir de los autos in re "Cornejo" (autos N&deg; 108.547, sentencia del 11 de mayo de 2016).</p>
<p>Por otra parte, estimo pertinente dejar en claro que si bien en el precedente "OROPEL, FABIAN ALEJANDRO C/ MUNICIPALIDAD DE LA CIUDAD DE MENDOZA P/ ACCI&Oacute;N PROCESAL ADMINISTRATIVA", CUIJ: 13-02848609-4, consider&eacute; que correspond&iacute;a la aplicaci&oacute;n, solamente del tercer p&aacute;rrafo del art. 38 de la Ley 5892, ello fue en atenci&oacute;n a las circunstancias f&aacute;cticas all&iacute; probadas y que difieren del presente caso. En efecto, en dicho precedente tuve por probado que la administraci&oacute;n previo al vencimiento del contrato -dos d&iacute;as antes- notific&oacute; al actor que prescindir&iacute;a de sus servicios. Por lo que trat&aacute;ndose de un contrato a t&eacute;rmino y teniendo presente dicha circunstancia, entend&iacute; justo y equitativo esa soluci&oacute;n.</p>
<p>5.- Conclusi&oacute;n</p>
<p>As&iacute; las cosas, concluyo que el obrar de la administraci&oacute;n, en cuanto vincul&oacute; al Sra. Mendez en una relaci&oacute;n laboral bajo la modalidad de "personal temporario", en exceso del l&iacute;mite legal signific&oacute;, para quien cumpli&oacute; sus servicios en forma continuada, dejarlo al margen de toda protecci&oacute;n contra la ruptura del v&iacute;nculo laboral, lo que resulta ileg&iacute;timo y determina la procedencia de la indemnizaci&oacute;n en los t&eacute;rminos indicados supra.</p>
<p>Por lo expuesto, en consonancia con lo dictaminado por Procuraci&oacute;n General y si mi voto es compartido por mis colegas de Sala, corresponde admitir la acci&oacute;n procesal administrativa en an&aacute;lisis, haciendo lugar a la indemnizaci&oacute;n peticionada en los t&eacute;rminos antes expuestos con los intereses pertinentes desde que dicha suma era debida, es decir, desde el 15/08/2013 hasta su efectivo pago.</p>
<p>ASI VOTO.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. ADARO adhiere al voto que antecede.</p>
<p>SOBRE LA SEGUNDA CUESTI&Oacute;N EL DR. VALERIO, dijo:</p>
<p>Conforme lo resuelto en la primera cuesti&oacute;n, se impone hacer lugar a la acci&oacute;n procesal administrativa deducida a fs. 5/11 por la Sra. Mar&iacute;a Ang&eacute;lica Mendez Benavidez y consecuentemente anular los Decretos n&deg; 494/2016 y n&deg; 1524/2015 emitidos por el Sr. Intendente de la Municipalidad de Luj&aacute;n de Cuyo por cuanto denegaron a la actora el derecho a percibir una indemnizaci&oacute;n por la baja de su contrataci&oacute;n.</p>
<p>Corresponde asimismo condenar a la Municipalidad de Luj&aacute;n de Cuyo a reconocer a la actora la indemnizaci&oacute;n prevista en el art. 38 p&aacute;rrafos segundo y tercero de la Ley N&deg; 5892.</p>
<p>De acuerdo con las pautas establecidas en el art. 90 del C.P.C.C.yT. (por remisi&oacute;n del art. 76 del C.P.A.), y contando en autos con los elementos necesarios, se procede a realizar liquidaci&oacute;n de las acreencias de la actora, seg&uacute;n las bases arriba sentadas.</p>
<p>Por el tercer p&aacute;rrafo del art. 38, Ley 5892, corresponde a la actora la suma de $ 18.064,1 resultante de multiplicar por cinco (5) -cuatro a&ntilde;os de antig&uuml;edad m&aacute;s fracci&oacute;n mayor de tres meses- la suma de $ 3.612,82; tomada de la mejor remuneraci&oacute;n percibida durante el periodo marzo a agosto de 2013, conforme liquidaci&oacute;n anual aportada por la comuna demandada a fs. 26/27, sin considerar los descuentos de acuerdo con los par&aacute;metros textualmente fijados en el dispositivo legal considerado, cuya constitucionalidad no ha sido puesta en tela juicio.</p>
<p>A ello, corresponde adicionar lo previsto en el segundo p&aacute;rrafo del art. 38, Ley 5892, equivalente a la suma de $ 21.676,92 resultante de multiplicar por seis (6) la base salarial arriba descripta.</p>
<p>La sumatoria de ambos montos, arroja un total de capital de $ 39.741,02.</p>
<p>A ello, corresponde a&ntilde;adir intereses legales, los que prosperan desde que la suma era debida, esto es, desde el 15/08/2013 hasta el momento del efectivo pago.</p>
<p>El c&aacute;lculo de los intereses deber&aacute; realizarse del siguiente modo: con aplicaci&oacute;n de la tasa activa en un todo de acuerdo con lo expresado por este Tribunal en el Plenario "Aguirre" (L.S. 401-215), dado el car&aacute;cter alimentario de la deuda en cuesti&oacute;n (L.S. 444-193; 493-79) hasta el d&iacute;a 29/10/2017, a partir del 30/10/2017, se aplica la tasa para la l&iacute;nea de pr&eacute;stamos personales del Banco de la Naci&oacute;n Argentina, denominados "Libre Destino" a 36 meses (conf. Plenario del 30/10/2017, "CITIBANK N.A. EN J. '28144 LENCINAS, MARIANO C/CITIBANK N.A.P. P/DESPIDO 'P/REC. EXT. DE INCONSTIT-CASACION") y, desde el 02/01/2018, rige la tasa de inter&eacute;s moratorio equivalente a la evoluci&oacute;n de la serie de la Unidad de Valor Adquisitivo (U.V.A.) prevista por Ley N&deg; 9041 (arts. 4&deg; y 1&deg;).</p>
<p>AS&Iacute; VOTO.</p>
<p>Sobre la misma cuesti&oacute;n el Dr. ADARO adhieren al voto que antecede.</p>
<p>SOBRE LA TERCERA CUESTION EL DR. VALERIO dijo:</p>
<p>Atento al modo en que se resuelve la acci&oacute;n, las costas del proceso se han de imponer a la parte demandada vencida (art&iacute;culos 36 del C.P.C.C.yT. y 76 del C.P.A).</p>
<p>Teniendo presente la liquidaci&oacute;n efectuada en la cuesti&oacute;n anterior, la cual asciende a la suma de $ 39.741,02 al 15/08/2013, corresponde regular honorarios conforme las pautas contenidas en los arts. 2, 4, 13 y cc. de la Ley n&deg; 3641 y Ley n&deg; 5394 tomando aquella suma como monto del juicio.</p>
<p>AS&Iacute; VOTO.</p>
<p>Sobre id&eacute;ntica cuesti&oacute;n, el Dr. ADARO adhiere al voto que antecede.</p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA: </p>
<p>Y VISTOS:</p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Segunda de la Excma. Suprema Corte de Justicia fallando en definitiva,</p>
<p>RESUELVE:</p>
<p>1&deg;) Hacer lugar a la acci&oacute;n procesal administrativa deducida a fs. 5/11 por la Sra. Mar&iacute;a Ang&eacute;lica Mendez Benavidez y consecuentemente anular los Decretos n&deg; 494/2016 y n&deg; 1524/2015 emitidos por el Sr. Intendente de la Municipalidad de Luj&aacute;n de Cuyo por cuanto denegaron a la actora el derecho a percibir una indemnizaci&oacute;n por la baja de su contrataci&oacute;n.</p>
<p>2&deg;) Condenar a la Municipalidad de Luj&aacute;n de Cuyo a abonar a la actora la suma de pesos treinta y nueve mil setecientos cuarenta y uno con 02/100 ($ 39.741,02), con m&aacute;s intereses legales, desde el 15/08/2013 hasta el momento del efectivo pago.</p>
<p>El c&aacute;lculo de los intereses deber&aacute; realizarse del siguiente modo: con aplicaci&oacute;n de la tasa activa en un todo de acuerdo con lo expresado por este Tribunal en el Plenario "Aguirre" (L.S. 401-215), dado el car&aacute;cter alimentario de la deuda en cuesti&oacute;n (L.S. 444-193; 493-79) hasta el d&iacute;a 29/10/2017, a partir del 30/10/2017, se aplica la tasa para la l&iacute;nea de pr&eacute;stamos personales del Banco de la Naci&oacute;n Argentina, denominados "Libre Destino" a 36 meses (conf. Plenario del 30/10/2017, "CITIBANK N.A. EN J. '28144 LENCINAS, MARIANO C/CITIBANK N.A.P. P/ DESPIDO 'P/ REC. EXT. DE INCONSTIT-CASACION") y, desde el 02/01/2018, rige la tasa de inter&eacute;s moratorio equivalente a la evoluci&oacute;n de la serie de la Unidad de Valor Adquisitivo (U.V.A.) prevista por Ley N&deg; 9.041 (arts. 4&deg; y 1&deg;).</p>
<p>3&deg;) Las costas del proceso se imponen a la parte demandada en su calidad de vencida (art. 36 C.P.C.C.yT. y 76 del C.P.A.).</p>
<p>4&deg;) Regular honorarios profesionales de la siguiente manera: Dr. Lorenzo D. Lopez Navarro por la suma de pesos dos mil trescientos ochenta y cuatro con 46/100 ($ 2.384,46) y Dra. Patricia E. Mazzarini por la suma de pesos cuatro mil setecientos sesenta y ocho con 92/100 ($ 4.768,92), computables al 15 de agosto de 2013.</p>
<p>5&deg;) Firme la presente, remitir las actuaciones administrativas a origen.</p>
<p>6&deg;) D&eacute;se a conocer a la Caja Forense y a A.T.M. a los efectos previsionales y fiscales pertinentes.</p>
<p>Notif&iacute;quese. Of&iacute;ciese. Oportunamente, arch&iacute;vese.</p>
<p>DR. JOS&Eacute; V. VALERIO - DR. MARIO DANIEL ADARO </p>
<p>CONSTANCIA: Se deja constancia que la presente resoluci&oacute;n no es suscripta por el Dr. OMAR ALEJANDRO PALERMO, por encontrarse en uso de licencia. Secretaria, 04 de junio de 2018.</p>
<p>&nbsp;</p>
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
