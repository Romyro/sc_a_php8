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
if($Ip=="0"){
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
<title>Supercanal</title>

<style>

*{box-sizing:border-box; font-family:Arial, Helvetica, sans-serif; font-size:16px; margin:0; padding:0; }


body{margin:5px 20px; padding:0 20px; }
b{font-family:inherit; font-size:inherit; font-weight:bold; color:inherit; }

#top{margin:0; padding:0; background-color:#023E68; color:#FFFFFF; font-weight:bold;}


#top h1 {background-color:#023E68; padding:10px 20px; font-size:22px; }

#top h2 {background-color:#034F84; padding:5px 20px; text-align:right; font-size:18px; }

#top h1, #top h2{display:block; }

.datos{margin:10px 0px;  padding:15px; border:1px solid #EEEEEE; }

/*.dtr{display:flex; flex-direction:column; } /*https://www.w3schools.com/cssref/playit.asp?filename=playcss_flex-direction&preval=column*/
#pie{padding:10px; text-align:center; background:#FFFFFF; }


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
#microjuris > p:nth-child(1) > a:nth-child(1){color:#075084; font-size:20px; }
#microjuris > p:nth-child(1) > a:nth-child(1) > span:nth-child(1){color:#01adf2; }
#microjuris > p:nth-child(2){margin:10px 0; padding:10px 0; border-top:1px solid #075084; border-bottom:0px solid #075084; font-size:16px; font-weight:normal; color:#075084; }
#microjuris > p:nth-child(3){margin:10px 0 10px 0; padding:10px 0 10px 0; font-size:14px; font-weight:normal; }
#microjuris > p:nth-child(4){margin:10px 0; padding:10px 0; border-top:1px solid #075084;text-align:center; font-size:14px; font-weight:bold;  }


#rubinzal > p:nth-child(1){font-size:15px; color:#3165A8; }
#rubinzal > p:nth-child(1) > a:nth-child(1){color:#3165A8; font-size:18px; }
.azul{color:#3165A8 !important; display:inline; margin-bottom:inherit; font-size:15px; }
#sumarios p{border-bottom:1px solid #D6D6D6; padding:15px; }
#sumarios p span.azul{display:block; margin-bottom:7px; font-weight:700;  }
#sumarios p:last-of-type,  #sumarios p .azul{border-bottom:0px solid #D6D6D6; padding-bottom:0;}


p{text-align:justify; }
#sumarios p, #texto p{font-size:15px;}


@media (max-width: 700px) {
	body{margin:5px 3px; padding:0 3px; }
	#top{text-align:center; padding:5px;}    
	#pie{padding:2px; }
}

#texto.datos p{text-indent:70px; line-height:150%; padding:10px 15px; }
#texto.datos p.sintab{text-indent:0; }

#pie p{text-align:right; font-size:12px; color:#012640; }
#pie p .mas{font-size: 10px; }
#pie p .mas a {
    font-size: inherit;
    color: inherit;
}
</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span style="font-size:19px;">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>


<div class="datos">	
	<div class="expediente">Supercanal S.A. vs. Municipalidad de las Heras s. Acci&oacute;n inconstitucionalidad</div>
	<div class="fecha">04/06/2018</div>
	<div class="tribunal">Suprema Corte de Justicia - Sala Primera - Mendoza </div>
		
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
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank">microjuris<span>.com</span></a>&nbsp;Cita: MJ-JU-M-112485-AR | MJJ112485 | MJJ112485</p>
			<p>VOCES</p>
			<p>El locatario tiene a su cargo la conservaci&oacute;n de la cosa en buen estado en su car&aacute;cter de tenedor, deudor a su vez de la obligaci&oacute;n de restituirla</p>
			<p>Cuadro Cuantificatorio<br>&nbsp;<br><img src="/fallos/01CC03/52248.png" border="0"  ></p>
		</div>
			
		<div id="rubinzal">			
			<p><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - Cita: RC J 5057/18</p>	
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		
<div id="sumarios" class="datos">
	<p><span class="azul">Exenciones - Radiodifusi&oacute;n - Derechos por Ocupaci&oacute;n - Improcedencia - Apart. 4, inc. b, art. 63, Ordenanza 1/2016 - Municipios y Comunas</span>
	No se hace lugar a la pretensi&oacute;n de la empresa actora de que se declare la inconstitucionalidad del apart. 4, inc. b, art. 63, Ordenanza 1/2016 de la Municipalidad de Las Heras (tarifaria del a&ntilde;o 2016), en cuanto fija para el a&ntilde;o 2016 los &quot;Derechos por Ocupaci&oacute;n del Espacio de Dominio P&uacute;blico&quot;; pues, si bien la accionante ha demostrado ser licenciataria del servicio de radiodifusi&oacute;n por suscripci&oacute;n mediante v&iacute;nculo f&iacute;sico (televisi&oacute;n por cable), en la zona del Gran Mendoza, en raz&oacute;n de lo cual se encuentra alcanzada por la exenci&oacute;n del art. 39, Ley 19798, lo cierto es que la ordenanza impugnada en s&iacute; no establece ni cuantifica tributo alguno respecto de la ocupaci&oacute;n o uso del espacio p&uacute;blico por su parte (respecto de lo cual sin dudas se encuentra exenta), sino que en concreto, a trav&eacute;s de una t&eacute;cnica legislativa criticable, remite a las previsiones relativas a &quot;Derechos de inspecci&oacute;n de instalaciones el&eacute;ctricas, mec&aacute;nicas y/o electromec&aacute;nicas - Derecho anual&quot;, cuyas normas no han sido cuestionadas, y que en principio se refieren a un tributo diverso al contemplado en la norma espec&iacute;ficamente impugnada, por lo que el planteo de inconstitucionalidad resulta improcedente, en tanto la norma cuestionada no contradice la exenci&oacute;n tributaria espec&iacute;fica. </p>
</div>
		

		
<div id="texto" class="datos">
<p class="sintab"><b>Texto completo de la sentencia</b></p>
<p>En Mendoza, a los cuatro d&iacute;as del mes de junio de dos mil dieciocho, reunida la Sala Primera de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa N&deg; 13-03918654-8, caratulada: "SUPERCANAL S.A. C/ MUNICIPALIDAD DE LAS HERAS S/ ACC. INC."
</p>
<p>Conforme lo decretado a fs. 94 se deja constancia del orden de estudio efectuado en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal: primero: DR. ALEJANDRO P&Eacute;REZ HUALDE; segundo: DR. JULIO RAMON GOMEZ; tercero: DR. PEDRO J. LLORENTE.</p>
<p>ANTECEDENTES:</p>
<p>A fs. 6/13 se presenta SUPERCANAL S.A., a trav&eacute;s de su apoderado, quien demanda a la Municipalidad de Las Heras, con la pretensi&oacute;n de que se declare la inconstitucionalidad del art. 63 inc. b, apart. 4 de su Ordenanza n&deg; 1/16, en cuanto fija para el a&ntilde;o 2016 los Derechos por Ocupaci&oacute;n del Espacio de Dominio P&uacute;blico.</p>
<p>A fs. 35/38 contesta la demandada directa y a fs. 42/44 lo hace Fiscal&iacute;a de Estado. Luego de producida la prueba se agregaron los alegatos de las partes a fs. 75/85.</p>
<p>A fs. 88/91 dictamina la Procuraci&oacute;n General, quien propicia que se haga lugar a la demanda.</p>
<p>A fs. 93 se llama al acuerdo para sentencia y a fs. 94 se deja constancia del orden de estudio en la causa para el tratamiento de las cuestiones por el Tribunal.</p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
<p>PRIMERA CUESTION: &iquest;Es procedente la acci&oacute;n de inconstitucionalidad interpuesta?</p>
<p>SEGUNDA CUESTION: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>TERCERA CUESTION: Pronunciamiento sobre costas.</p>
<p>SOBRE LA PRIMERA CUESTION EL DR. ALEJANDRO P&Eacute;REZ HUALDE, DIJO:</p>
<p>I.- RELACI&Oacute;N SUSCINTA DE LAS CUESTIONES PLANTEADAS.</p>
<p>1) Posici&oacute;n de la actora.</p>
<p>A fs. 6/13 SUPERCANAL S.A. demanda a la Municipalidad de Las Heras, con la pretensi&oacute;n de que se declare la inconstitucionalidad del art. 63 inc. b, apart. 4 de su Ordenanza n&deg; 1/16, en cuanto fija para el a&ntilde;o 2016 los Derechos por Ocupaci&oacute;n del Espacio de Dominio P&uacute;blico, por controvertir leyes federales que establecen que su actividad comercial, desplegada en el &aacute;mbito de las telecomunicaciones, se encuentra exenta desde el punto de vista tributario.</p>
<p>Manifiesta que es licenciataria de un sistema de televisi&oacute;n por circuito cerrado que opera dentro del territorio municipal de la demandada, respecto de la cual se pretende que tribute un impuesto de orden local a trav&eacute;s de la normativa que aqu&iacute; impugna.</p>
<p>M&aacute;s espec&iacute;ficamente, refiere que la mencionada exenci&oacute;n se encuentra receptada en el art. 39 de la Ley n&deg; 19798 de Telecomunicaciones, que expresamente se refiere a la ocupaci&oacute;n de espacio p&uacute;blico, tanto a&eacute;reo, del suelo y el subsuelo, de manera temporaria o permanente, a los fines de la prestaci&oacute;n del servicio que califica de p&uacute;blico, relativo a las telecomunicaciones y que incluye la informaci&oacute;n enviada a trav&eacute;s de se&ntilde;ales de televisi&oacute;n que su empresa transmite.</p>
<p>Realiza un an&aacute;lisis normativo en que concluye acerca de la perdurabilidad de la exenci&oacute;n invocada luego de las sucesivas modificaciones de la mencionada ley. Cita antecedentes jurisprudenciales relativos a similares impugnaciones realizadas en a&ntilde;os anteriores, y expresa que la norma aqu&iacute; cuestionada viola el principio de jerarqu&iacute;a constitucional, su derecho de propiedad, la libertad de prensa, la igualdad ante la ley y el r&eacute;gimen de los establecimientos de utilidad nacional.</p>
<p>Explica que la violaci&oacute;n de su derecho de propiedad se produce al no permitirle gozar de la exenci&oacute;n impositiva dispuesta por una ley nacional; que asimismo afecta su derecho a la igualdad respecto de otros medios de telecomunicaciones a los que se le aplica la exenci&oacute;n; y viola lo dispuesto en el art. 75 inc. 30 de la C.N., en cuanto se afecta la legislaci&oacute;n nacional en lo relativo a los servicios que presta.</p>
<p>Invoca jurisprudencia, funda en derecho, ofrece prueba y formula reserva del caso federal.</p>
<p>2) Posici&oacute;n del Municipio demandado.</p>
<p>A fs. 35/38 se presenta el Municipio demandado a trav&eacute;s de su apoderado, quien en primer t&eacute;rmino plantea la falta de inter&eacute;s actual de la actora en la resoluci&oacute;n de esta acci&oacute;n ya que no explica c&oacute;mo se afectar&iacute;an sus derechos. Asimismo, plantea la extemporaneidad de la acci&oacute;n dado que en rigor debi&oacute; impugnarse la Ordenanza Tributaria Municipal que contempla el tributo en cuesti&oacute;n y no la Tarifaria como aqu&iacute; se hizo, ya que esta &uacute;ltima s&oacute;lo cuantifica el tributo que ya fue consentido por la actora.</p>
<p>Defiende la constitucionalidad del tributo en cuesti&oacute;n, ya que a su modo de interpretar el estado de situaci&oacute;n normativa, que analiza descriptivamente, entiende que la exenci&oacute;n invocada por la actora ya no se encuentra vigente.</p>
<p>Invoca jurisprudencia, funda en derecho y solicita el rechazo de la demanda con costas.</p>
<p>3) Posici&oacute;n de Fiscal&iacute;a de Estado.</p>
<p>A fs. 42/44 se hace parte Fiscal&iacute;a de Estado a trav&eacute;s de su Sub-Directora de Asuntos Judiciales, quien defiende la legitimidad de la norma impugnada en raz&oacute;n de que en rigor no fija derechos por ocupaci&oacute;n del espacio p&uacute;blico sino una tasa por la prestaci&oacute;n del servicio de inspecci&oacute;n de instalaciones el&eacute;ctricas y/o electrodom&eacute;sticas. Asimismo, destaca que no obstante lo anterior existen m&uacute;ltiples antecedentes que favorecen la posici&oacute;n de la actora en lo que se refiere al primer tributo mencionado, por lo cual su actividad procesal se limitar&aacute; a realizar un control de legalidad y estar&aacute; a lo que resuelva en definitiva este Tribunal.</p>
<p>Ofrece prueba, funda en derecho y solicita que se rechace la demanda con costas.</p>
<p>4) Dictamen de la Procuraci&oacute;n General del Tribunal.</p>
<p>A fs. 88/91 emite dictamen Procuraci&oacute;n General, a trav&eacute;s de su Fiscal Adjunto Civil, quien propicia que se haga lugar a la demanda. Concluye de tal modo, luego de analizar las constancias de la causa y de distinguir las caracter&iacute;sticas de este tipo de acci&oacute;n respecto de otras. Asimismo, observa que en orden al aspecto formal resultan aplicables los precedentes en que se cont&oacute; el plazo desde el dictado y publicaci&oacute;n de la ordenanza tarifaria en tanto, en el caso, all&iacute; se formul&oacute; concretamente el hecho imponible y la al&iacute;cuota del tributo en cuesti&oacute;n. En lo sustancial, dada la redacci&oacute;n concreta de la norma impugnada, entiende que la misma permite la exigencia de pago del tributo cuya exenci&oacute;n la actora invoca.</p>
<p>II. PRUEBA RENDIDA.</p>
<p>Se encuentra incorporada las siguientes pruebas:</p>
<p>Instrumental.</p>
<p>* Constancia de inscripci&oacute;n fiscal de la actora (fs. 1).</p>
<p>* A fs. 50 obra en copia y a fs. 63 en copia certificada ingresada mediante informativa, en que consta que mediante Resoluci&oacute;n n&deg; 677-COMFER/84, se le adjudic&oacute; a la actora la titularidad de una licencia para la prestaci&oacute;n del servicio de radiodifusi&oacute;n por suscripci&oacute;n mediante v&iacute;nculo f&iacute;sico en el territorio del Gran Mendoza.</p>
<p>III. LA SOLUCION DEL CASO.</p>
<p>Atento a las cuestiones planteadas en esta acci&oacute;n, corresponde resolver si la norma contenida en el art. 63 inciso b, apartado 4 de la Ordenanza n&deg; 1/16 (B.O. 11.04.2016), Tarifaria del A&ntilde;o 2016, es constitucional o no, conforme las impugnaciones formuladas por la actora.</p>
<p>1. En primer t&eacute;rmino, en orden a los requisitos de procedencia formal de la acci&oacute;n que deben ser controlados por este Tribunal (L.S. 276-20; 243-479; 438-41 y 67, entre otros), cabe observar que conforme a las disposiciones del art. 223 del C.P.C., la acci&oacute;n iniciada el 11.05.2016, se encuentra interpuesta en legal tiempo y forma.</p>
<p>En relaci&oacute;n a ello, la demandada plantea la falta de inter&eacute;s de la accionante dado que no ha cuestionado la oportuna creaci&oacute;n del tributo en la esfera municipal, sino tan s&oacute;lo su tarifaci&oacute;n anual. Al respecto, debe recordarse que esta Sala tiene dicho que cuando se trata de una obligaci&oacute;n tributaria de exigibilidad anual el pago de tributos anteriores no importa el reconocimiento de su constitucionalidad, ya que si bien el sometimiento del interesado a un r&eacute;gimen jur&iacute;dico sin reserva expresa impide su ulterior impugnaci&oacute;n, esta tesis s&oacute;lo es correcta si se la reduce a sus justos l&iacute;mites, y no puede ser aplicada indiscriminadamente, por lo que el acatamiento de la ordenanza en los per&iacute;odos anteriores -mediante el pago de la gabela- no impide su ulterior impugnaci&oacute;n (in re n&deg; 84.419 "Supercanal S.A. c/ Municipalidad de Luj&aacute;n de Cuyo", sentencia del 28/11/2008, registrada en L.S. 395-46).</p>
<p>Asimismo, ello se vincula con el correcto c&oacute;mputo del plazo del art. 223, inc. 2 del C.P.C. (similar al actual art. 227 inc. II del CPCCT), desde la publicaci&oacute;n oficial de la ordenanza que (no crea la gabela pero) modifica el hecho imponible y establece tanto la base imponible como la al&iacute;cuota del tributo (L.S. 441-149 in re "Metropoli", L.S. 445-154 in re "Chretien").</p>
<p>En raz&oacute;n de lo anterior, y en consonancia con lo advertido por Procuraci&oacute;n General en su dictamen, las defensas de &iacute;ndole formal planteadas por la demandada deben desestimarse.</p>
<p>2. En orden a la cuesti&oacute;n sustancial involucrada en la acci&oacute;n de inconstitucionalidad planteada en esta causa, se advierte que la exenci&oacute;n invocada por la actora a&uacute;n se encuentra vigente, tal como tuvo oportunidad de advertir este Tribunal en fallo registrado en el L.S. 488-117 in re "Arlink" (sent. del 29.09.2015), con cita de jurisprudencia de la Corte Federal, acerca de la subsistencia y alcance material de la exenci&oacute;n tributaria establecida en el art. 39 de la Ley de Telecomunicaciones n&deg; 19798. Asimismo, de igual modo se concluy&oacute; luego en sentencia del 20.02.2017, reca&iacute;da en causa n&deg; 13-02121501-9, entre las mismas partes, as&iacute; como m&aacute;s cercano en el tiempo en sentencia del 17.05.2017, reca&iacute;da en causa n&deg; 13-03790248-3 in re "Telmex".</p>
<p>En el &uacute;ltimo precedente mencionado se record&oacute; que las empresas del servicio de telecomunicaciones: radiodifusi&oacute;n, telefon&iacute;a, televisi&oacute;n por cable, satelital, etc&eacute;tera, ya sea que se trate de empresas privadas o estatales pueden prevalerse de la exenci&oacute;n prevista en la norma nacional mencionada, es decir que las mismas deben considerarse incluidas en el &aacute;mbito de protecci&oacute;n otorgado por una norma federal y por ende los municipios no tienen facultad para gravar la ocupaci&oacute;n de espacios p&uacute;blicos municipales con cables, ca&ntilde;os y otras instalaciones a&eacute;reas o subterr&aacute;neas destinadas a tales servicios (L.S.: 378-108; 401-236; 416-94 y 140; 438-128, entre otros).</p>
<p>Luego, se agreg&oacute; que la exenci&oacute;n normativa invocada se encuentra a&uacute;n vigente conforme expresa referencia realizada en el art. 5 de la Ley n&deg; 26522 denominada de "Servicios de Comunicaci&oacute;n Audiovisual". Asimismo, tal ley deroga -y sustituye- la Ley n&deg; 22285 de Radiodifusi&oacute;n (art. 164) y en su art. 163 expresamente se dispone: "Limitaciones: Las jurisdicciones provinciales, la Ciudad Aut&oacute;noma de Buenos Aires y las municipalidades no podr&aacute;n imponer condiciones de funcionamiento y grav&aacute;menes especiales que dificulten la prestaci&oacute;n de los servicios reglados por la presente ley, sin perjuicio de sus propias competencias." En relaci&oacute;n a ello, se advierte que la Ley n&deg; 27078 denominada "Argentina Digital" dispone en su art. 89: "La Ley 19.798 y sus modificatorias s&oacute;lo subsistir&aacute;n respecto de aquellas disposiciones que no se opongan a las previsiones de la presente ley." De la atenta lectura de su articulado no se observa que se haya dispuesto la eliminaci&oacute;n de la exenci&oacute;n establecida en el art. 39 de la Ley n&deg; 19798, sin perjuicio de que en su T&iacute;tulo VI se refiere a precios, tarifas y grav&aacute;menes que deban en su caso abonarse a la autoridad nacional de aplicaci&oacute;n de tal ley, as&iacute; como los que deber&aacute;n abonarse cuando se trate de "establecer sistemas y estaciones de telecomunicaciones no abiertos a la correspondencia p&uacute;blica" (art. 52).</p>
<p>Por &uacute;ltimo en el tiempo, se dict&oacute; el DNU n&deg; 267/2015 de fecha 29.12.2015 (B.O. 04.01.2016), cuya validez fue declarada por el Congreso Nacional (Res. s/n del 06.04.2016 de la H.C.D.), que produjo modificaciones en el articulado de las leyes arriba mencionadas, sin embargo, en nada modific&oacute; las normas aqu&iacute; citadas, lo cual corrobora la vigencia de la exenci&oacute;n invocada.</p>
<p>3. A los fines de resolver esta acci&oacute;n de inconstitucionalidad, debe tenerse presente que la declaraci&oacute;n de inconstitucionalidad constituye un acto de la m&aacute;xima gravedad institucional, por lo que el agravio debe aparecer de una manera clara, ostensible, afectar seria y gravemente el ordenamiento jur&iacute;dico, raz&oacute;n por la cual constituye una medida restrictiva de car&aacute;cter excepcional, y procedente s&oacute;lo ante la evidencia del da&ntilde;o producido a los derechos y a las garant&iacute;as de tal nivel (L.S. 285-102).</p>
<p>Asimismo, el ejercicio del control de constitucionalidad de la normativa cuestionada constituye sin dudas la tarea m&aacute;s delicada pero la m&aacute;s propia del Poder Judicial, por cuanto al mismo se le ha encomendado la funci&oacute;n de la efectiva declaraci&oacute;n y aplicaci&oacute;n del derecho en el caso concreto. Lo expuesto pone en evidencia la necesidad de extremar la prudencia, como valor por excelencia, en el an&aacute;lisis y resoluci&oacute;n del caso tra&iacute;do a estudio, por cuanto la declaraci&oacute;n de inconstitucionalidad de una ley es la &uacute;ltima ratio a la que debe recurrir el juzgador (L.S 359-152; L.S 387-48).</p>
<p>Resulta improcedente la declaraci&oacute;n de inconstitucionalidad cuando sea posible, como en el caso, armonizar dos normas aparentemente en pugna, en que el conflicto no es tal, ya que puede superarse mediante una interpretaci&oacute;n arm&oacute;nica de las mismas, debiendo interpretarse siempre evitando darles un sentido que ponga en contradicci&oacute;n sus disposiciones y, en su lugar, corresponde adoptar como verdadero el que las concilie y deje a todas con valor y efecto (Fallos 301:46; L.S. 293-221; 335-54).</p>
<p>En concreto, el texto normativo impugnado de inconstitucionalidad, contenido en la Ordenanza Tarifaria n&deg; 1/16 del Municipio demandado, corresponde al Art&iacute;culo 63&ordm;: "Por la ocupaci&oacute;n de la V&iacute;a P&uacute;blica, se pagar&aacute;:... b) Por d&iacute;a: ...4- Televisi&oacute;n por cable conforme al Cap&iacute;tulo IV de la presente Ordenanza.-"</p>
<p>En relaci&oacute;n a ello, se advierte una clara analog&iacute;a con el caso litigado entre las mismas partes, respecto a similar norma contenida en el art. 63, inciso b, pto. 4 de la Ordenanza n&deg; 149/09 Tarifaria para el A&ntilde;o 2010, en que se rechaz&oacute; la demanda interpuesta (sentencia del 20.02.2017 en causa n&deg; 13-02121501-9).</p>
<p>Es que si bien la actora ha demostrado ser licenciataria del servicio de radiodifusi&oacute;n por suscripci&oacute;n mediante v&iacute;nculo f&iacute;sico (televisi&oacute;n por cable), en la zona del Gran Mendoza, en raz&oacute;n de lo cual se encuentra alcanzada por la exenci&oacute;n arriba mencionada, lo cierto es que en el caso la Ordenanza impugnada en s&iacute; no establece ni cuantifica tributo alguno respecto de la ocupaci&oacute;n o uso del espacio p&uacute;blico por parte de la actora -respecto de lo cual sin dudas se encuentra exenta-, sino que en concreto, a trav&eacute;s de una t&eacute;cnica legislativa criticable, remite a las previsiones contenidas en su Cap&iacute;tulo IV relativo a "Derechos de inspecci&oacute;n de instalaciones el&eacute;ctricas, mec&aacute;nicas y/o electromec&aacute;nicas - Derecho anual", cuyas normas no han sido cuestionadas aqu&iacute; por la accionante, y que en principio se refieren a un tributo diverso al contemplado en la norma espec&iacute;ficamente impugnada en esta acci&oacute;n.</p>
<p>En raz&oacute;n de ello, el planteo de inconstitucionalidad aqu&iacute; en estudio resulta improcedente, en tanto como se ha advertido m&aacute;s arriba, la norma cuestionada no contradice la exenci&oacute;n tributaria espec&iacute;fica de aplicaci&oacute;n al caso, por cuanto aquella en rigor remite a un aspecto diverso al cuestionado por la accionante, vinculado al cobro de un canon o una tasa por la realizaci&oacute;n de inspecciones por parte del Municipio demandado.</p>
<p>Conforme todo lo anterior, y si mis distinguidos colegas de Sala comparten la soluci&oacute;n propuesta, corresponde no hacer lugar a la demanda.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n, los Dres. G&Oacute;MEZ Y LLORENTE, adhieren al voto que antecede.</p>
<p>SOBRE LA SEGUNDA CUESTION EL DR. ALEJANDRO P&Eacute;REZ HUALDE, DIJO:</p>
<p>Corresponde omitir pronunciamiento sobre este punto puesto que ha sido planteado para el eventual caso de resolverse afirmativamente la cuesti&oacute;n anterior.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n, los Dres. G&Oacute;MEZ Y LLORENTE, adhieren al voto que antecede.</p>
<p>SOBRE LA TERCERA CUESTION EL DR. ALEJANDRO P&Eacute;REZ HUALDE, DIJO: </p>
<p>Atento como han sido votadas y resueltas las cuestiones anteriores, se advierte que la demandada ha dado razones a la actora para litigar, en consideraci&oacute;n a la defectuosa redacci&oacute;n y t&eacute;cnica legislativa utilizada en la norma impugnada, por lo cual corresponde la imposici&oacute;n de costas por su orden (art. 36 del C.P.C.).</p>
<p>Conforme lo reclamado por la empresa actora en su escrito de demanda, la pretensi&oacute;n ejercida carece de apreciaci&oacute;n pecuniaria directa, por lo que la regulaci&oacute;n de honorarios debe practicarse de conformidad con lo establecido por el art. 10 de la Ley n&deg; 3641. Dentro de las pautas de la referida norma se tienen en cuenta: los argumentos expresados por las partes en sus respectivos escritos de traba del litigio (fs. 6/13, 35/38 y 42/44), como en los alegatos (fs. 75/85); que s&oacute;lo se introdujo prueba instrumental; la duraci&oacute;n del proceso iniciado en mayo de 2016; que existen varios precedentes que resuelven la cuesti&oacute;n litigiosa y diversas causas similares que tramitaron ante este Tribunal; asimismo, se pondera la efectiva labor desplegada por los profesionales intervinientes y la materia constitucional involucrada en esta acci&oacute;n; por todo lo cual se considera justo y equitativo fijar en $ 36.000 lo que le corresponder&iacute;a regular a los abogados de la parte ganadora por el principal, sin perjuicio de que a tenor de lo dispuesto en la Ley n&deg; 5394 no procede hacerlo en lo concreto, no obstante la necesidad de su fijaci&oacute;n para el c&aacute;lculo de los que corresponde regular a los profesionales de la actora perdedora y de lo que s&iacute; debe regularse por la medida cautelar rechazada a fs. 34.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n, los Dres. G&Oacute;MEZ Y LLORENTE, adhieren al voto que antecede.</p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS:</p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Primera de la Excma. Suprema Corte de Justicia, fallando en definitiva,</p>
<p>RESUELVE:</p>
<p>1) No hacer lugar a la acci&oacute;n deducida a fs. 6/13 por Supercanal S.A.</p>
<p>2) Imponer las costas del proceso por su orden (art. 36 del C.P.C.).</p>
<p>3) Regular los honorarios por la acci&oacute;n principal, del siguiente modo: Dr. Agust&iacute;n PALACIOS, en la suma de pesos VEINTITRES MIL ($ 23.000) y Dr. Alfredo A. BISERO PARATZ, en la suma de pesos DOS MIL DOSCIENTOS ($ 2.200) (arts. 3, 10, 13, 31 y ccs. de Ley n&deg; 3641).</p>
<p>4) Regular los honorarios diferidos a fs. 34, en la resoluci&oacute;n de rechazo de la medida cautelar, del siguiente modo: Dr. Patricio J. L&Oacute;PEZ D&Iacute;AZ VALENT&Iacute;N, en la suma de pesos SEIS MIL ($ 6.000); Dr. Eduardo E. DE ORO, en la suma de pesos SEIS MIL ($ 6.000); Dr. Eliseo J. VIDART, en la suma de pesos SEIS MIL ($ 6.000) y Dr. Agust&iacute;n PALACIOS, en la suma de pesos OCHO MIL CUATROCIENTOS ($ 8.400) (arts. 3, 9 inciso A y ccs. de Ley n&deg; 3641).</p>
<p>5) D&eacute;se intervenci&oacute;n a la Caja Forense y a la A.T. M. a los efectos pertinentes.</p>
<p>6) Oportunamente ARCH&Iacute;VESE.</p>
<p>Notif&iacute;quese.</p>
<p>DR. ALEJANDRO PEREZ HUALDE - DR. JULIO RAMON GOMEZ - DR. PEDRO JORGE LLORENTE.</p>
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

$('<?php echo $edi; ?>').style.display = "block"; 

if('<?php echo $edi; ?>'=="ij"){$('sumarios').style.backgroundColor="#f4f9fd"; }
	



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
