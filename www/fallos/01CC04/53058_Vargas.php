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
<title>Vargas</title>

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
	<div class="expediente">Vargas Labiano, Sergio Jos&eacute; vs. Sanzone, Roberto Gabriel s. Desalojo</div>
	<div class="fecha">08/10/2018</div>
	<div class="tribunal">Cuarta C&aacute;mara en lo Civil -  Mendoza </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 10914/18</span></p>	
			<div class="sumarios">
				<h4>Desalojo - Obligaci&oacute;n de restituir - Ausencia - Uso exclusivo del inmueble - Coherederos</h4>
				<p>Es improcedente la acci&oacute;n de desalojo deducida, cuando no media obligaci&oacute;n exigible de restituir el inmueble, ya que si bien ning&uacute;n heredero tiene derecho al uso de los bienes desplazando a los otros, tampoco est&aacute;n los restantes autorizados para demandar el desalojo del coheredero que realiza un uso exclusivo, en tanto este no es un intruso, ni un tenedor, sino un heredero con derecho a una porci&oacute;n indivisa del bien relicto, cuya determinaci&oacute;n e individualizaci&oacute;n concreta debe tramitarse ante el juez y dentro del proceso sucesorio.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->


		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Fallo</b></p>
	<p>En la Ciudad de Mendoza a los ocho d&iacute;as del mes de octubre de dos mil dieciocho, reunidos en la Sala de Acuerdos de esta Excma. Cuarta C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario, los se&ntilde;ores Jueces trajeron a deliberaci&oacute;n para resolver en definitiva los autos N&deg; 258.440/53.058, caratulados "VARGAS LABIANO, SERGIO JOSE C/ SANZONE, ROBERTO GABRIEL P/ DESALOJO", originarios del Segundo Juzgado de Gesti&oacute;n Judicial Asociada en lo Civil, Comercial y Minas de la Primera Circunscripci&oacute;n Judicial de la Provincia, venido al Tribunal en virtud del recurso de apelaci&oacute;n planteado a fs. 99 por el actor Sergio Jos&eacute; Vargas Labiano en contra de la sentencia de fs. 92/95.</p>
<p>Practicado a fs. 130 el sorteo establecido por el art. 140 del C&oacute;digo Procesal Civil, se determin&oacute; el siguiente orden de votaci&oacute;n: Ferrer, Leiva y &Aacute;balos.</p>
<p>De conformidad con lo ordenado en el art. 160 de la Constituci&oacute;n Provincial, se plantearon las siguientes cuestiones a resolver:</p>
<p>Primera cuesti&oacute;n:</p>
<p>&iquest;Debe modificarse la sentencia en recurso?</p>
<p>Segunda cuesti&oacute;n:</p>
<p>&iquest;Costas?</p>
<p>Sobre la primera cuesti&oacute;n propuesta, el Sr. Juez de C&aacute;mara Dr. Claudio A. Ferrer dijo:</p>
<p>I- PLATAFORMA F&Aacute;CTICA:</p>
<p>A fs. 8/10 se presenta el Dr. Mario Germ&aacute;n Santa Mar&iacute;a, por el Sr. Sergio Jos&eacute; Carlos Vargas Labiano, e interpone demanda de desalojo por vencimiento de contrato en contra del Sr. Roberto Gabriel Sanzone, solicitando que oportunamente se dicte sentencia que decrete el desalojo del accionado y de cualquier otro ocupante del inmueble sito en calle Garibaldi 17 de la Ciudad de Mendoza.</p>
<p>Relata que locatario Roberto Gabriel Sanzone ha reconocido expresamente ese car&aacute;cter en los autos n&deg; 126.245, caratulados "Sanzone, Roberto y ot. c/ Vargas Labiano, Sergio p/ Acc. de Nulidad".</p>
<p>Explica que ese contrato verbal venci&oacute; el 27/04/2004, a la muerte del causante, pero que, pese a ello no se ha hecho entrega del inmueble locado.</p>
<p>Remarca que, adem&aacute;s, el accionado no abona nunca los alquileres en debida forma a contar desde el fallecimiento del Sr. Jos&eacute; Sanzone.</p>
<p>Funda en derecho y ofrece pruebas.</p>
<p>A fs. 33/38, comparece el Dr. Guillermo Juan Vila, por el Sr. Roberto Gabriel Sanzone, contesta la demanda interpuesta en su contra y solicita su rechazo, con costas.</p>
<p>Indica que el inmueble que se pretende desalojar tiene frente a calle Garibaldi 17 de la Ciudad de Mendoza y corresponde al acervo hereditario, pero que tambi&eacute;n tiene una salida a calle San Mart&iacute;n y que al este se encuentra anexado otro terreno con salida a calle Primitivo de la Reta que es de exclusiva propiedad de su representado. </p>
<p>Expresa que, como ya lo ha mencionado en otras oportunidades, acord&oacute; con su padre Jos&eacute; Sanzone y su madre, el alquiler del inmueble objeto de este proceso para poder explotarlo como playa de estacionamiento, pero que ante la muerte de ambos, ya no es locador, sino su propietario sin obligaci&oacute;n de restituir.</p>
<p>Aclara que las cuestiones relativas al uso o entrega de las porciones ideales sobre el inmueble que le correspondan a cada parte deber&aacute;n discutirse en el marco del tr&aacute;mite sucesorio.</p>
<p>Indica, finalmente, que al mismo tiempo que se solicita el desalojo del inmueble, se encuentra en tr&aacute;mite, por ante ese mismo Tribunal, un incidente de fijaci&oacute;n de canon locativo.</p>
<p>Ofrece pruebas.</p>
<p>A fs. 40/44 la parte actora contesta el traslado conferido respecto del responde de demanda.</p>
<p>A fs. 48 se resuelve acerca de la admisi&oacute;n y sustanciaci&oacute;n de las pruebas ofrecidas por las partes. </p>
<p>II- LA SENTENCIA RECURRIDA:</p>
<p>Sostiene el juez de grado que m&aacute;s all&aacute; de lo expresado por las partes, el contrato de locaci&oacute;n no est&aacute; acreditado, ni su fecha de celebraci&oacute;n, ni su monto y fecha de vencimiento, salvo en lo que respecta al consentimiento del causante para su uso por parte de su hijo, quien habilit&oacute; el comercio que all&iacute; funciona en el a&ntilde;o 1999.</p>
<p>Igualmente, aclara que aun cuando hubiera existido esa locaci&oacute;n, la que no se extingue por el fallecimiento del causante, sino por el vencimiento del plazo, supuesto que tampoco est&aacute; acreditado, cabe entender que estar&iacute;a concluida por haber transcurrido m&aacute;s de diez a&ntilde;os desde la habilitaci&oacute;n de la playa de estacionamiento (art. 1505 del C. Civ. derogado).</p>
<p>Expresa que el fondo de comercio emplazado en el inmueble pertenece al demandado y que m&aacute;s all&aacute; de que las partes digan que existi&oacute; un contrato de locaci&oacute;n, que por el paso del tiempo habr&iacute;a finalizado, la acci&oacute;n de desalojo resulta improcedente porque el demandado, como continuador de la persona del causante desde su fallecimiento (art. 3410 C. Civ. derogado), no est&aacute; obligado a restituir el inmueble.</p>
<p>Refiere, por &uacute;ltimo, que aun en el supuesto de la existencia de una locaci&oacute;n de plazo vencido, la detentaci&oacute;n actual que hace el accionado del inmueble lo es a t&iacute;tulo de heredero por lo que con ello justifica su ocupaci&oacute;n, sin que resulte procedente la acci&oacute;n de desalojo, debiendo dilucidarse la cuesti&oacute;n en el marco del proceso sucesorio, mediante el reclamo -como lo ha hecho el actor- del cobro de un canon locativo, el r&eacute;gimen de administraci&oacute;n de bienes y llevar a cabo las operaciones de inventario, aval&uacute;o y partici&oacute;n a fin de concluir el estado de indivisi&oacute;n.</p>
<p>III- LA FUNDAMENTACION DE LA APELACION Y SU CONTESTACI&Oacute;N:</p>
<p>En la expresi&oacute;n de agravios de fs. 110/115, la Dra. Ana Cecilia Santa Mar&iacute;a, por el actor Sergio Jos&eacute; Vargas Labiano, menciona que la sentencia resulta injusta y errada en su argumentaci&oacute;n jur&iacute;dica, haciendo referencia a que el justiciable acude a la jurisdicci&oacute;n para que se le reconozcan sus derechos en un "plazo razonable" y se le d&eacute; a cada uno de los litigantes lo suyo, habiendo transcurrido m&aacute;s de 15 a&ntilde;os desde que el heredero testamentario viene batallando de modo ininterrumpido contra el Sr. Roberto Sanzone por el uso y explotaci&oacute;n del inmueble en su solo provecho, habiendo este sostenido que lo hac&iacute;a en virtud de un contrato verbal de alquiler, ello hasta que se le solicit&oacute; el desalojo, cambiando su discurso para pasar a ser due&ntilde;o de la propiedad.</p>
<p>Indica que el derecho que ostentan en la sucesi&oacute;n de Don Jos&eacute; Sanzone las partes involucradas en este proceso, es un derecho indeterminado e indiviso sobre el caudal hereditario, el cual permanecer&aacute; de ese modo hasta que obren las hijuelas que adjudiquen a cada uno de ellos los bienes que les correspondan, pero que mientras ello suceda, ambos herederos gozan del uso y goce de los frutos civiles de la cosa en proporci&oacute;n a su participaci&oacute;n, sin que se pueda consentir la sentencia apelada que consolida que el Sr. Roberto Sanzone explote en nombre y beneficio propio una playa de estacionamiento sobre un inmueble del sucesorio.</p>
<p>Reitera que los coherederos tienen derecho sobre una parte indivisa de la universalidad hereditaria y no sobre los bienes en particular, lo que reci&eacute;n se concreta con la partici&oacute;n, por lo que de mantenerse la resoluci&oacute;n apelada se le estar&iacute;a privando a su representado de percibir su proporci&oacute;n de los frutos que ese inmueble produce, lo cual tambi&eacute;n importa una evasi&oacute;n de impuestos de tasa de justicia, aportes a Caja Forense y al Colegio de Abogados.</p>
<p>Concluye que no puede dudarse de la existencia del contrato de locaci&oacute;n, ni tampoco que con el cobro de un canon locativo se supla el reingreso de la explotaci&oacute;n del inmueble como playa de estacionamiento a nombre del sucesorio, ya que los frutos del sucesorio acrecen al sucesorio mientras se encuentre en estado de indivisi&oacute;n.</p>
<p>A fs. 117/120, el Dr. Guillermo Juan Vila, por el Sr. Roberto Gabriel Sanzone, contesta el traslado de la fundamentaci&oacute;n del recurso de apelaci&oacute;n interpuesto por la parte actora, solicitando su rechazo, con costas, todo conforme a las razones que esboza y a las que me remito en m&eacute;rito a la brevedad.</p>
<p>IV- TRATAMIENTO DEL RECURSO:</p>
<p>En primer lugar es necesario advertir que este Tribunal no se encuentra obligado a analizar cada una de las cuestiones formuladas por el recurrente, sino tan solo aquellas que resultan conducentes para decidir el caso y que bastan para dar sustento a un pronunciamiento v&aacute;lido (C.S. Fallos: 258:304; 262:222; 272;225; 278:271; 291:390).</p>
<p>El proceso de desalojo tiene por objeto lograr la recuperaci&oacute;n del uso y goce de un bien inmueble, cuando media una obligaci&oacute;n de restituir exigible; es un proceso especial que resulta de una acci&oacute;n personal. "La pretensi&oacute;n de desalojo se da contra el locatario, el sublocatario, el tenedor precario, el intruso y todo otro ocupante cuyo deber de restituir sea exigible, vale decir contra quienes reconocen en otro la titularidad del dominio, pero no contra quien posee animus domini" (KOZAK DE VALD&Eacute;S, Ver&oacute;nica, "Comodato, interversi&oacute;n de t&iacute;tulo y los actos exteriorizantes que viabilizan su configuraci&oacute;n", LLC, 2011-1193; cfr. Medina, Graciela; Concubinato y desalojo; DFyP 2014 (abril) , 57; LL Online: AR/DOC/4258/2013).</p>
<p>En ese mismo orden de ideas se ha sostenido que el juicio de desalojo previsto por el art. 399 del C.P.C. (de aplicaci&oacute;n a este caso conforme lo ordenado por el art. 374 del CPCCyTM), es de naturaleza especial y s&oacute;lo admite discusi&oacute;n acerca del mejor derecho al uso de la cosa, ya que persigue asegurar la libre disponibilidad de los inmuebles a quien tiene derecho a ello, cuando son detentados contra su voluntad, por personas que entraron en posesi&oacute;n precaria -tenencia- mediante actos o contratos que por cualquier causa no pueden considerarse ya existentes o en su caso, cuando se encuentran sin derecho y contra la ley, en el uso o goce de la cosa ajena, pero al mismo tiempo que, dada su naturaleza, es improcedente el desalojo cuando el demandado alega y prueba que la ocupaci&oacute;n que invoca, lo es a t&iacute;tulo de poseedor, no interesando en este juicio ni el vicio, ni el tiempo que la cualifique, ya que "La posesi&oacute;n de la cosa o el mejor derecho a ella, quedan reservadas para los interdictos o para el proceso reivindicatorio. El debate vinculado a una alegada relaci&oacute;n sustancial o a derechos posesorios debe afrontarse en pleito aparte. Una discusi&oacute;n de esta magnitud no puede acometerse en este procedimiento sumar&iacute;simo, donde la certeza se rinde a la celeridad" (Alsina, Hugo, "Tratado de Derecho Procesal Civil", t. V-III, p. 399; Morello, Augusto M., "Juicios sumarios", t. II, ps. 89 y ss.).</p>
<p>M&aacute;s all&aacute; de los dichos de las partes, no solo en este proceso, sino tambi&eacute;n en los conexos al mismo, acerca del contrato verbal de locaci&oacute;n que, en su momento, habr&iacute;an celebrado el Sr. Jos&eacute; Sanzone (causante) y su hijo Roberto Sanzone, el cual la sentencia en crisis considera no acreditado, cuesti&oacute;n que podr&aacute; tener alguna incidencia patrimonial en aquellas causas, la realidad es que aqu&iacute;, la cuesti&oacute;n a decidir, es decir, la procedencia o no de la acci&oacute;n de desalojo, discurre por otros carriles.</p>
<p>Es que como acertadamente lo se&ntilde;ala el juez sentenciante, sin que haya sido motivo de critica concreta y razonada por parte de la apelante, aun en el supuesto que aquel contrato hubiera existido, debido al tiempo de vigencia de la explotaci&oacute;n de la playa de estacionamiento (1999), habr&iacute;a expirado hace bastante tiempo (art. 1505 del C. Civ.), debiendo resolverse la cuesti&oacute;n teniendo en cuenta, no ese contrato, sino el car&aacute;cter de heredero y continuador de la persona del demandado (tambi&eacute;n lo es el actor), con el derecho a ocupar el inmueble y la ausencia de obligaci&oacute;n de restituir, obst&aacute;culos que impiden la procedencia de la acci&oacute;n de desalojo intentada.</p>
<p>Resulta indubitable y, adem&aacute;s, no es una cuesti&oacute;n controvertida, que ambas partes, actor y demandado, resultan ser herederos del Sr. Jos&eacute; Sanzone, lo que cabe preguntarse en ese caso es si el Sr. Sergio Jos&eacute; Vargas Labiano (heredero testamentario), puede demandar por desalojo al Sr. Roberto Gabriel Sanzone (heredero forzoso), la respuesta es negativa y tambi&eacute;n lo habr&iacute;a sido de darse la situaci&oacute;n a la inversa.</p>
<p>En este mismo sentido se ha se&ntilde;alado que: "...La acci&oacute;n de desalojo promovida por algunos herederos del titular de un inmueble contra los sucesores universales de un coheredero fallecido debe rechazarse, pues estos tienen posesi&oacute;n de los bienes integrantes del acervo hereditario de pleno derecho, dado que la transmisi&oacute;n de estos se produjo en el instante mismo de la muerte.", (C&aacute;mara Nacional de Apelaciones en lo Civil, Sala M, "Cocco c. Barros de Cocco", 28/09/2011, L. L. Online AR/JUR/2713/2011) y tambi&eacute;n que: "..."No es procedente la demanda de desalojo entablada por un cond&oacute;mino contra otro cond&oacute;mino que ocupa en forma exclusiva el inmueble com&uacute;n, hip&oacute;tesis que debe hacerse extensiva al mismo supuesto entre coherederos, por la similitud que se presenta en este aspecto entre el condominio y la comunidad hereditaria. La utilizaci&oacute;n de la cosa com&uacute;n en forma exclusiva por uno de los cond&oacute;minos o coherederos se realiza a t&iacute;tulo de propietario, por lo que no puede afirmarse que exista la obligaci&oacute;n de restituir la tenencia que dar&iacute;a andamiaje a una acci&oacute;n de desalojo.[-] El &uacute;nico derecho que asiste a los dem&aacute;s cond&oacute;minos o coherederos es el de solicitar la fijaci&oacute;n de un valor locativo, por el uso exclusivo y excluyente que alguno de ellos haga de la cosa com&uacute;n, hasta que el bien se liquide o experimente modificaci&oacute;n la situaci&oacute;n de la ocupaci&oacute;n. En autos, se rechaza el recurso de apelaci&oacute;n y se confirma la sentencia de primera instancia que rechaz&oacute; la demanda de desalojo incoada por una heredera respeto de su coheredera que ocupa con exclusividad un bien inmueble que integra el acervo hereditario. La cuesti&oacute;n referente a la divisi&oacute;n del bien relicto debe tramitarse ante el juez del sucesorio incoando las acciones propias del derecho sucesorio en orden a la partici&oacute;n y administraci&oacute;n del bien integrante de la herencia, fij&aacute;ndose las medidas tendientes a la administraci&oacute;n y divisi&oacute;n del inmueble, &uacute;nico denunciado como integrante del acervo." (C&aacute;mara de Apelaci&oacute;n en lo Civil y Comercial de Azul, Sala II, "Bruno, Elisa c. Bruno, Ana", 06/09/2012, Rubinzal Online RC J 8831/12; cfr. C&aacute;mara de Apelaciones de Circuito de Santa Fe; Ju&aacute;rez, Stella Maris c. Sanguinetti, Marcela Patricia y Otros s/ desalojo ? 18/02/2016; LL Online: AR/JUR/107813/2016).</p>
<p>M&aacute;s all&aacute; de ello, atento al resto de los fundamentos expresados por el apelante acerca de la percepci&oacute;n de los frutos que provienen de la explotaci&oacute;n de la playa de estacionamiento, con la salvedad de que no est&aacute; determinado que el fondo de comercio pertenezca el acervo, sino que, en todo caso, lo que no est&aacute; discutido es que al menos una parte del inmueble en el que se desarrolla la explotaci&oacute;n comercial de la playa de estacionamiento s&iacute; lo integra, debo referir que estas son cuestiones que no pueden dilucidarse por la v&iacute;a procesal elegida, sino, como bien lo indica el juez de grado en su sentencia, dentro del marco del proceso sucesorio, mediante un reclamo como el ya ejercido de fijaci&oacute;n de un canon por el uso exclusivo (cuesti&oacute;n sobre la cual est&aacute; C&aacute;mara debi&oacute; expedirse recientemente - resoluci&oacute;n del 22/08/2018-), el r&eacute;gimen de administraci&oacute;n del bien y acciones tendientes a culminar con el proceso sucesorio y el estado de indivisi&oacute;n a trav&eacute;s de las operaciones de inventario, aval&uacute;o y partici&oacute;n.</p>
<p>Ello ha sido as&iacute; resuelto al expresarse que: "...si en la demanda de desalojo qued&oacute; probada la calidad de heredero del donante y por lo tanto el demandado resulta copropietario del inmueble cuyo desalojo se pretende, las cuestiones relativas al uso o entrega de las porciones ideales del campo que eventualmente correspondan a actor y demandado deber&aacute;n discutirse en el marco del tr&aacute;mite sucesorio (art.1830, 3450, 3503, 3529, CCiv.) o en su caso, la divisi&oacute;n de condominio que cualquiera de los cotitulares pueda requerir (art.2680, 2692, CCiv.)..." (Sup. Corte Bs. As., C 103177, sent. del 30/3/2011, "Gim&eacute;nez, Carlos T. v. Marcos, Pedro J. S/ Desalojo", sumario JUBA B3900162).</p>
<p>En definitiva, a modo de conclusi&oacute;n, reafirmo que en casos como el presente no resulta procedente la acci&oacute;n de desalojo, dado que no media obligaci&oacute;n exigible de restituir el inmueble, ya que si bien ning&uacute;n heredero tiene derecho al uso de los bienes desplazando a los otros, tampoco est&aacute;n los restantes autorizados para demandar el desalojo del coheredero que realiza un uso exclusivo, ya que este no es un intruso, ni un tenedor, sino un heredero con derecho a una porci&oacute;n indivisa del bien relicto, cuya determinaci&oacute;n e individualizaci&oacute;n concreta debe tramitarse ante el juez del sucesorio y dentro del proceso sucesorio.</p>
<p>Atendiendo a ello y fundamentalmente a partir de las expresiones vertidas por el apelante en relaci&oacute;n a que los justiciables acuden a la justicia a fin de que se les reconozcan sus derechos en un "plazo razonable", para que se le d&eacute; a cada uno de los litigantes lo que por derecho les corresponde, resta efectuar una recomendaci&oacute;n a las partes.</p>
<p>No puede dudarse, ni dejar de advertirse, la prolongada dilaci&oacute;n de este proceso, no solo del desalojo, sino de todos los conexos a la sucesi&oacute;n del Sr. Jos&eacute; Sanzone.</p>
<p>Reconozco que los jueces deben ejecutar los actos y dictar las resoluciones judiciales que posibilitan que el proceso avance en tiempo oportuno, no pudiendo dilatar el proceso o demorar el dictado de los pronunciamientos en forma indefinida o excesivamente prolongada. Por ello, se les exige que act&uacute;en con respeto al ordenamiento y con estricta observancia de principios fundamentales del proceso, tales como el de celeridad, de econom&iacute;a procesal, progresividad y preclusi&oacute;n, porque el proceso debe tener una duraci&oacute;n razonable y las resoluciones, cualquiera sea su naturaleza, deben ser dictadas oportunamente, tambi&eacute;n en un tiempo razonable (Cfr. MASCIOTRA, Mario, "El derecho a una r&aacute;pida y eficaz decisi&oacute;n judicial", L. L. 2012-F, 1326; cit. en Plazo razonable y delito de retardo de justicia; Petrillo, Paola M.; LLGran Cuyo 2015 (noviembre) , 1064).</p>
<p>Tambi&eacute;n reconozco la responsabilidad que nos incumbe a los jueces, ya que somos nosotros quienes, en primer t&eacute;rmino y de manera principal, debemos bregar para erradicar la mora judicial, puesto que como se ha dicho muchas veces "...la justicia que no es impartida en un tiempo razonable es, para mucha gente, justicia inaccesible..." (Diario de Sesiones de la Honorable Convenci&oacute;n Constituyente, 16a sesi&oacute;n, p. 2047, La Plata 11 de setiembre de 1994; cit. La administraci&oacute;n de justicia actual. Sus problemas para la abogac&iacute;a, para los intereses defendidos y para la sociedad; Brianti, Felipe Omar; DJ 1997-3, 585).</p>
<p>Pero tampoco puedo dejar de advertir que la responsabilidad por el funcionamiento de la justicia, la celeridad de los procesos, el retardo o la mora judicial y, en definitiva, el cumplimiento de la obligaci&oacute;n de resolver los conflictos dentro de un plazo razonable, tambi&eacute;n exige de los abogados un comportamiento acorde con los deberes de lealtad y probidad que prev&eacute; la legislaci&oacute;n ritual (art. 22 del C.P.C. y del CPCCyTM), ya que no puede desconocerse, ni de dejarse de admitir, que los abogados, en la defensa de los intereses que se les conf&iacute;an, muchas veces abusan de las herramientas procesales, con lo que desnaturalizan su funci&oacute;n y perjudican la administraci&oacute;n de justicia (Goza&iacute;ni, Osvaldo A., "La buena fe en el proceso", LL 1986-D-877).</p>
<p>Es justamente en los procesos sucesorios, aun cuando este en concreto sea solo un conexo de aquel, donde se da con mayor asiduidad esa longevidad inadmisible para el servicio de justicia, quiz&aacute;s por las cuestiones, apasionamientos y resquemores de &iacute;ndole personal que all&iacute; pueden salir a la luz.</p>
<p>Por ello, con el objeto de cumplir efectivamente con el rol que nos compete a todos los involucrados en el sistema de justicia, exhorto a las partes involucradas en este proceso, coherederos del Sr. Jos&eacute; Sanzone y a sus letrados patrocinantes, que logren un real avance en el proceso sucesorio conexo que ponga fin al estado de indivisi&oacute;n comunitaria y concluya los conflictos suscitados entre los mismos, para lo cual cuentan con las herramientas de mediaci&oacute;n y conciliaci&oacute;n. </p>
<p>Por lo dem&aacute;s, en raz&oacute;n de lo expresado anteriormente, el recurso de apelaci&oacute;n interpuesto por el actor Sergio Jos&eacute; Vargas Labiano, a fs. 99 debe ser rechazado, confirm&aacute;ndose la sentencia de fs. 92/95 en todas sus partes. ASI VOTO.</p>
<p>Sobre la misma y primera cuesti&oacute;n propuesta el Sr. Juez de C&aacute;mara, Dr. Claudio F. Leiva y la Sra. Juez de C&aacute;mara, Dra. Mar&iacute;a Silvina &Aacute;balos, dijeron:</p>
<p>Que por lo expuesto precedentemente por el miembro preopinante, adhieren al voto que antecede.</p>
<p>Sobre la segunda cuesti&oacute;n propuesta el Sr. Juez de C&aacute;mara, Dr. Claudio A. Ferrer, dijo:</p>
<p>Atento como se resuelve la primera cuesti&oacute;n, las costas de Alzada deben ser soportadas por el actor apelante Sergio Jos&eacute; Vagas Labiano que resulta vencido en esta instancia impugnativa (arts. 35 y 36 del C.P.C.). ASI VOTO.</p>
<p>Sobre la misma y segunda cuesti&oacute;n propuesta el Sr. Juez de C&aacute;mara, Dr. Claudio F. Leiva y la Sra. Juez de C&aacute;mara, Dra. Mar&iacute;a Silvina &Aacute;balos, dijeron:</p>
<p>Que por las mismas razones adhieren al voto que antecede.</p>
<p>Con lo que se dio por terminado el acuerdo, pas&aacute;ndose a dictar sentencia definitiva, la que a continuaci&oacute;n se inserta.</p>
<p>SENTENCIA:</p>
<p>Y VISTOS:</p>
<p>Por las razones expuestas, el Tribunal</p>
<p>RESUELVE:</p>
<p>1&deg;) Rechazar el recurso de apelaci&oacute;n interpuesto por Sergio Jos&eacute; Vargas Labiano a fs. 99 contra la sentencia de fs. 92/95, la que se confirma en todos sus t&eacute;rminos.</p>
<p>2&deg;) Imponer las costas de Alzada al actor apelante vencido (arts. 35 y 36 del C.P.C.).</p>
<p>3&deg;) Regular los honorarios de los profesionales intervinientes en &eacute;sta v&iacute;a impugnativa de la siguiente manera: a los Dres. Guillermo Juan Vila en la suma de Pesos SETECIENTOS VEINTE ($ 720), Anna R. Cirasino en la suma de Pesos DOS MIL CUATROCIENTOS ($ 2.400) y Ana Cecilia Santa Mar&iacute;a en la suma de Pesos UN MIL SEISCIENTOS OCHENTA ($ 1.680) (Art. 10, 15 y 31 L.A.) Dejando expresamente establecido que al momento de practicarse liquidaci&oacute;n deber&aacute; adicionarse el Impuesto al Valor Agregado (I.V.A.) a los profesionales que acrediten la calidad de responsables inscriptos.</p>
<p>C&oacute;piese, reg&iacute;strese, notif&iacute;quese y bajen.</p>
<p>Dr. Claudio A. Ferrer - Dr. Claudio F. Leiva - Dra. Mar&iacute;a Silvina &Aacute;balos.</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>


</body>
</html>
