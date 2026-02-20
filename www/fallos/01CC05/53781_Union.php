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
<title>Uni&oacute;n Vecinal</title>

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
	<div class="expediente">Uni&oacute;n Vecinal Villa Las Carditas vs. Ente Provincial de Agua y Saneamiento s. Acci&oacute;n preventiva</div>
	<div class="fecha">25/10/2018</div>
	<div class="tribunal">Quinta C&aacute;mara en lo Civil - Mendoza </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 10538/18</span></p>	
			<div class="sumarios">
				<h4>Medidas cautelares -Tutela inhibitoria - Servicio de agua potable - Antijuridicidad - Planta potabilizadora</h4>
				<p>Se revoca la sentencia que hizo lugar a la tutela inhibitoria planteada contra el Ente Provincial de Agua y Saneamiento y orden&oacute; mantener a la uni&oacute;n vecinal actora -que fuera operadora del servicio p&uacute;blico de agua potable hasta que se declar&oacute; la caducidad de la autorizaci&oacute;n para prestarlo- en el inmueble y planta potabilizadora, hasta tanto el demandado arbitre los medios legales para poner en posesi&oacute;n a la nueva concesionaria, rechaz&aacute;ndose la pretensi&oacute;n de la accionante; pues, no se advierte la antijuridicidad requerida para que prospere la medida solicitada ya que, sin desconocer que la accionante acompa&ntilde;&oacute; la escritura de donaci&oacute;n del inmueble con cargo -para la prestaci&oacute;n de un servicio p&uacute;blico-, constituye un contrasentido exigir que el Estado cumpla con la normativa, se declare la caducidad de la concesi&oacute;n y se designe un nuevo operador y al mismo tiempo que se le impida durante tiempo indefinido poder poner en posesi&oacute;n al nuevo operador para proveer de agua potable en la zona.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

			
<div id="texto" class="datos">
	<p>&nbsp;<br><b>Fallo</b></p>
	<p>En la ciudad de Mendoza, a los veinticinco d&iacute;as del mes de octubre de dos mil dieciocho, se re&uacute;nen en la Sala de Acuerdos de la Excma. C&aacute;mara Quinta de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario de la Primera Circunscripci&oacute;n Judicial, la Sra. Juez Dra. Beatriz Moureu, y las Sras. Conjueces Dras. Cecilia Landaburu y Mar&iacute;a Luz Coussirat; y trajeron a deliberaci&oacute;n para resolver en definitiva la causa N&ordm; 301.259/53.781 caratulada "UNION VECINAL VILLA LAS CARDITAS C/ ENTE PROVINCIAL DE AGUA Y SANEAMIENTO P/ ACCION PREVENTIVA", originaria del Tercer Tribunal de Gesti&oacute;n Asociada, venida a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto a fojas 140 y 152 por la demandada y Fiscal&iacute;a de Estado, respectivamente.</p>
<p>Llegados los autos al Tribunal, a fojas 164/167 expresa agravios el Ente Provincial de Agua y Saneamiento, y a fs. 187/191 Fiscal&iacute;a de Estado, contestados los traslados oportunamente conferidos, a fs. 198 se llaman autos para sentencia.</p>
<p>Practicado practicada el orden de votaci&oacute;n, el mismo qued&oacute; establecido de la siguiente forma: LANDABURU, COUSSIRAT y MOUREU.</p>
<p>En cumplimiento de lo dispuesto por los art&iacute;culos 160 de la Constituci&oacute;n Provincial y 141 del C&oacute;digo Procesal Civil, se plantearon las siguientes cuestiones a resolver:</p>
<p>PRIMERA CUESTION: &iquest;Es justa la sentencia apelada?</p>
<p>SEGUNDA CUESTION: Costas.</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N LA DRA. LANDABURU DIJO:</p>
<p>I.- La Sra. Juez hizo lugar a la pretensi&oacute;n ejercida en autos contra la demandada, ordenando en consecuencia mantener a la actora, en el inmueble y planta potabilizadora, hasta tanto el E.P.A.S. arbitre los medios legales para poner en posesi&oacute;n a la nueva concesionaria.</p>
<p>Para decidir en dicho sentido, y luego de referirse a la tutela inhibitoria y su regulaci&oacute;n el en art. 3 del C.P.C.C.T., encontr&oacute; probado el inter&eacute;s ostentado por la Uni&oacute;n Vecinal Villa las Carditas, quien presta el servicio de potabilizaci&oacute;n de agua, para distribuirla con el objeto de abastecer una determinada comunidad. No desconoce que por resoluci&oacute;n n&deg; 082-2018 se design&oacute; nuevo operador de este servicio, se orden&oacute; la toma de posesi&oacute;n de la planta potabilizadora y el formal inicio de la operaci&oacute;n del servicio p&uacute;blico, y que se ha declarado la caducidad de la concesi&oacute;n a favor de la actora.</p>
<p>Entiende que la actora pretende con el ejercicio de la acci&oacute;n evitar el da&ntilde;o a su propiedad, y que sea utilizada sin los medios a tal fin.</p>
<p>De conformidad con la prueba incorporada en autos, los hechos fijados y la prueba admitida en audiencia, a la que no concurri&oacute; la demandada, entiende que a los fines de prestar el servicio por el nuevo concesionario, el mismo deber&aacute; efectuarse de conformidad con el procedimiento administrativo vigente.</p>
<p>Concluye, con cita del art. 1.713 del CCCN, que en m&eacute;rito a la prerrogativa que otorga la norma, el servicio continuar&aacute; y prestar&aacute; en manos de la actora hasta tanto la demandada arbitre los medios de conformidad a la normativa legal vigente a fin de que la nueva asociaci&oacute;n concesionaria tome en legal forma la posesi&oacute;n del inmueble y planta potabilizadora.</p>
<p>II - Al fundar su recurso, la demandada E.P.A.S. se agravia puntualmente en un doble sentido:</p>
<p>a) Respecto al r&eacute;gimen vigente en el servicio p&uacute;blico de suministro de agua potable, luego de reiterar lo dicho por nuestro M&aacute;ximo Tribunal Provincial en cuanto al tema, indica que del pronunciamiento surge que estamos ante un operador de un servicio p&uacute;blico, como es el suministro de agua potable, al cual se le aplica la normativa relativa al sector, tanto para su control como para aplicar las sanciones que pudieran corresponder.</p>
<p>De dicho marco se desprende que los bienes afectados al servicio, que en el caso del inmueble la propiedad tiene origen en una donaci&oacute;n con el cargo espec&iacute;fico que se construya una planta potabilizadora y una red distribuidora, que forma parte de un monopolio natural direccionado a satisfacer un inter&eacute;s p&uacute;blico como son las necesidades vitales de los usuarios. Asume que son bienes afectados a un servicio p&uacute;blico y se encuentran sometidos al &aacute;mbito del derecho p&uacute;blico y sujeto a potestades administrativas.</p>
<p>Esgrime que el argumento que sostiene la sentenciante s&oacute;lo podr&iacute;a caber en el caso de que se tratara de bienes privados de la Uni&oacute;n Vecinal, utilizados para fines privados y que se afectaran a un uso p&uacute;blico, cambiando su destino y privando a la Uni&oacute;n Vecinal del uso particular del bien.</p>
<p>A continuaci&oacute;n, refiere al marco legal vigente referido a bienes y servicios p&uacute;blicos, concluyendo que en la resoluci&oacute;n dictada se cita doctrina referida a los bienes particulares de los concesionarios, pero que en el caso de marras los mismos est&aacute;n afectados a un servicio p&uacute;blico.</p>
<p>Por ello asume como contradictoria e incongruente la sentencia reca&iacute;da en autos, ya que ante la naturaleza que tiene el objeto procesal de la acci&oacute;n incoada no condice con el orden secuencial que se sigue en el pronunciamiento atacado. Agrega que no se expres&oacute; el tr&aacute;mite legal que debe seguirse lo que deber&iacute;a estar decidido en forma expresa.</p>
<p>b) En segundo lugar, se refiere a la caducidad de la concesi&oacute;n. Relata que la operaci&oacute;n del servicio efectuada por la parte actora lleg&oacute; a su fin, luego de un extenso procedimiento tanto en sede administrativa como judicial. La caducidad se encuentra firme y es una sanci&oacute;n ante los incumplimientos de la entidad prestadora. Ello tiene como consecuencia directa la reversi&oacute;n de los bienes afectados al servicio al Poder Ejecutivo, sin cargo alguno.</p>
<p>Finalmente considera que la sentencia recurrida no es congruente con el objeto procesal, no condice lo pretendido por la actora, ni tampoco con la oposici&oacute;n de su parte y que el resolutivo no atiende a las cuestiones planteadas. Que omite la aplicaci&oacute;n del r&eacute;gimen legal vigente, caus&aacute;ndole un gravamen irreparable.</p>
<p>Corrido el traslado de ley, a fs. 182/183 contesta la parte actora, controvierte la lectura de los antecedentes, solicita se declare el recurso desierto. Todo ello por los argumentos expuestos y a los que aqu&iacute; cabe remitir en honor a la brevedad.</p>
<p>III.- A fs. 187/191 funda su recurso Fiscal&iacute;a de Estado.</p>
<p>Se queja de que la A-quo no ha considerado que la nueva concesionaria ya estaba designada, habi&eacute;ndose arbitrado los medios legales para ello y en su lugar dispuso el dictado de una sentencia, protegiendo la propiedad de la actora, d&aacute;ndole a la misma un tratamiento netamente privado, olvidando que el bien fue donado con cargo para la prestaci&oacute;n de un servicio p&uacute;blico esencial y que el mismo fue incumplido, lo que motiv&oacute; la caducidad de la concesi&oacute;n, siendo leg&iacute;tima la toma del bien y sus instalaciones por ser una unidad de afectaci&oacute;n para el uso de la prestaci&oacute;n del servicio h&iacute;drico.</p>
<p>En su primer agravio tacha de incongruente la resoluci&oacute;n, pues reconoce que el E.P.A.S. hizo el tr&aacute;mite legal para que la nueva concesionaria brindara el servicio de agua a la zona, y al mismo tiempo condena al ente a que efect&uacute;e el tr&aacute;mite legal a tal efecto. Lo que advierte, adem&aacute;s, como una contradicci&oacute;n.</p>
<p>En segundo lugar, se agravia de que trata a los bienes, tanto inmueble como sus instalaciones como propiedad privada, desconociendo la Ley 6044. Que ha olvidado que los intereses privados reconocen como l&iacute;mites, entre otros el orden p&uacute;blico.</p>
<p>Agrega que tampoco ha ponderado que de acuerdo al Decreto n&deg; 2023/94 y su modificatorio n&deg; 911/95, se establece que extinguida la concesi&oacute;n implica la transferencia sin cargo a favor del Estado de los bienes afectados al servicio, transmitidos con la concesi&oacute;n o adquiridos o construidos durante su vigencia. Que dichos bienes conforman un sistema integral, o lo que es lo mismo una unidad de afectaci&oacute;n, y como tal imprescindible con el servicio p&uacute;blico al que se han comprometido.</p>
<p>En tercer lugar, expresa que la Sra. Juez no ha tomado en cuenta que el actor ning&uacute;n perjuicio sufre porque el inmueble donado con cargo para la prestaci&oacute;n de una servicio p&uacute;blico, el t&iacute;tulo de transmisi&oacute;n es gratuito, lo que implica que ning&uacute;n costo tuvo la actora para su incorporaci&oacute;n a su patrimonio. Por lo que no existiendo da&ntilde;o, la sentencia basada en &eacute;l sin prueba resulta arbitraria.</p>
<p>Como cuarto punto, critica que la Sra. Juez no ha valorado los antecedentes judiciales de los expedientes ofrecidos como prueba, los que fueron rechazados. Ello ocurre con los autos n&deg; 250.815 y 255.169.</p>
<p>Destaca que la audiencia celebrada a fs. 135, a la que no compareci&oacute; la demandada excedi&oacute; el marco de celeridad al ser notificada con un d&iacute;a de antelaci&oacute;n.</p>
<p>Como conclusi&oacute;n, esgrime principalmente en que la sentencia es arbitraria por considerar el inter&eacute;s privado por sobre el inter&eacute;s p&uacute;blico.</p>
<p>Corrido el traslado de ley, y contestado el mismo a fs. 195/196 a lo que tambi&eacute;n cabe remitir, quedan las presentes en estado de dictar sentencia.</p>
<p>IV- Que de la lectura de los agravios vertidos, entiendo que previamente a decidir sobre los puntos tra&iacute;dos a discusi&oacute;n ante esta Alzada, corresponde que me expida sobre el pedido de deserci&oacute;n que hizo la actora a fs. 182 vta.</p>
<p>Ya he tenido oportunidad de decir que conforme se ha expedido nuestro m&aacute;ximo Tribunal de Justicia Provincial un recurso debe ser declarado desierto cuando las consideraciones desarrolladas resultan inconducentes, subjetivas y carentes del debido sustento jur&iacute;dico, siendo una atribuci&oacute;n del ad quem evaluar la suficiencia de la cr&iacute;tica, sobre quien pesa el deber de declarar desierto el recurso si la fundamentaci&oacute;n del mismo aparece como insuficiente. Agreg&oacute; que para medir la suficiencia o insuficiencia de una expresi&oacute;n de agravios, el "sentido com&uacute;n" es quiz&aacute;s, la piedra de toque en todo campo de la materia procesal que no se encuentra total y acabadamente limitada (donde incluimos tambi&eacute;n este tema), por lo que a su luz debe analizarse la idoneidad del escrito de expresi&oacute;n de agravios (ver sentencia del 03/05/2015, Sala I, S.C.J.M., causa n&deg; 13-02045333-2/1(010301-50822), "Protectora A.D.C. en J&deg; 250515/50822 Protectora Asociaci&oacute;n Civil de Defensa del Consumidor c/ Gobierno de la Pcia. de Mendoza p/ Amparo p/ Rec. Ext. de Inc.-Casaci&oacute;n").</p>
<p>Asimismo, tiene dicho esta Excma. C&aacute;mara que "...a fin de analizar el cumplimiento de dichos extremos, este Tribunal no es estricto por varios motivos, entre ellos por razones de econom&iacute;a procesal - ya que el Superior Tribunal de la Provincia ha marcado esta l&iacute;nea de pensamiento - no coartar el ejercicio del derecho constitucional de defensa y fundamentalmente para dejar en claro el sustento jur&iacute;dico y axiol&oacute;gico de las decisiones tomadas. De todos modos no puede dejar de destacarse la importancia de cumplir m&iacute;nimamente con la previsi&oacute;n legal, cuesti&oacute;n que va unida al desempe&ntilde;o profesional como pilar fundamental del desarrollo &aacute;gil del proceso y del ejercicio del derecho constitucional de defensa que asiste a las partes que representan con miras a obtener la mejor soluci&oacute;n del caso" (sentencia del 08/03/2016, causa n&deg; 51.776/86.629 "Guti&eacute;rrez Nicol&aacute;s &Aacute;ngel c/ Naci&oacute;n Seguros S.A. p/ Cues. Deriv. Contratos de Seguro").</p>
<p>De la lectura de los agravios vertidos por el E.P.A.S., surgen los argumentos suficientes y una cr&iacute;tica razonada en cuanto a la valoraci&oacute;n de los hechos, la prueba y el derecho que esgrimi&oacute; la sentenciante, que me permiten desestimar en este sentido la deserci&oacute;n del recurso que solicita la actora.</p>
<p>Adem&aacute;s de ello, debo destacar que teniendo relaci&oacute;n los hechos alegados por las partes con el recurso h&iacute;drico, tan indispensable en nuestra Provincia, se impone que me expida al respecto.</p>
<p>V.- Que se ha planteado en autos una acci&oacute;n de tutela preventiva contra el Ente Provincial de Agua y Saneamiento. El objeto de la misma seg&uacute;n pude extraer del l&iacute;belo inicial ser&iacute;a evitar que la Uni&oacute;n Vecinal Villa las Carditas sea confiscada o despose&iacute;da arbitrariamente del inmueble de su propiedad.</p>
<p>Por ello, se le solicit&oacute; a la Magistrada de primera instancia que ordenara a la demandada abstenerse de ingresar il&iacute;citamente al inmueble de su propiedad -obligaci&oacute;n de no hacer- y, por otro lado, que estableciera en t&eacute;rminos claros y precisos que la demandada si desea poseer el inmueble debe realizar todos los tr&aacute;mites correspondientes a la expropiaci&oacute;n, es decir tendientes a la adquisici&oacute;n de los bienes por parte de la Provincia de Mendoza, o bien celebrar un contrato a fines del ingreso l&iacute;cito en la propiedad.</p>
<p>Previo a ingresar en el razonamiento que gobernar&aacute; la suerte de los recursos, considero oportuno aclarar que por la similitud que guardan los agravios de los apelantes, se analizar&aacute;n ambos en forma conjunta.</p>
<p>a) Requisitos de procedencia de la acci&oacute;n de tutela preventiva o acci&oacute;n preventiva.</p>
<p>El C&oacute;digo Procesal Civil y Comercial entrado en vigor el 2 de febrero del a&ntilde;o en curso, contiene en su art. 3 ap. II una novedad estableciendo las pautas generales que guiar&aacute;n de ahora en m&aacute;s los requisitos de procedencia y tr&aacute;mite ante un planteo de este tipo.</p>
<p>Es as&iacute; que en la parte pertinente la norma citada literalmente reza que "quien ostente un inter&eacute;s razonable en la prevenci&oacute;n de un da&ntilde;o, estar&aacute; legitimado para deducir la acci&oacute;n preventiva prevista por las normas de fondo, ofreciendo toda la prueba sobre la previsibilidad del da&ntilde;o, su continuaci&oacute;n o agravamiento".</p>
<p>Como puede leerse, el precepto reenv&iacute;a el an&aacute;lisis de sus requerimientos al C&oacute;digo Civil y Comercial de la Naci&oacute;n, el que ha consagrado expresamente la funci&oacute;n preventiva de la responsabilidad a partir del art&iacute;culo 1708. Particularmente para que la pretensi&oacute;n contenida en la demanda sea admisible, el art&iacute;culo 1711 es claro al determinar que la acci&oacute;n procede cuando una acci&oacute;n u omisi&oacute;n antijur&iacute;dica haga previsible la producci&oacute;n de un da&ntilde;o, su continuaci&oacute;n o agravamiento. No siendo exigible ning&uacute;n factor de atribuci&oacute;n.</p>
<p>Parte de la ratio legis, seg&uacute;n puedo ver en los fundamentos del Proyecto de C&oacute;digo Civil y Comercial radic&oacute; en que: "La mayor&iacute;a de los c&oacute;digos existentes se basan en una divisi&oacute;n tajante entre el derecho p&uacute;blico y privado. El Anteproyecto, en cambio, toma muy en cuenta los tratados en general, en particular los de derechos humanos, y los derechos reconocidos en todo el bloque de constitucionalidad. En este aspecto innova profundamente al receptar la constitucionalizaci&oacute;n del derecho privado, y establece una comunidad de principios entre la Constituci&oacute;n, el derecho p&uacute;blico y el derecho privado, ampliamente reclamada por la mayor&iacute;a de la doctrina jur&iacute;dica argentina". Lo que ha dado en llamarse, el di&aacute;logo de fuentes.</p>
<p>Autores de la talla de Jorge W. Peyrano han definido a la acci&oacute;n de tutela preventiva como aquella que puede tener por destinatarios tanto a particulares como entidades p&uacute;blicas y persigue evitar el acaecimiento, repetici&oacute;n, agravaci&oacute;n o persistencia de da&ntilde;os potencialmente posibles, conforme al orden natural y corriente de las cosas, a partir de una situaci&oacute;n antijur&iacute;dica existente. Otros, la definen como aquella que tiene por destinatario a quien est&aacute; en condiciones de evitar la producci&oacute;n, repetici&oacute;n, persistencia o agravamiento de un da&ntilde;o conforme el curso normal y corriente de las cosas; debiendo prosperar en la medida que el accionante posea un inter&eacute;s razonable. Excepcionalmente puede hacerse valer contra quien no ha generado la amenaza de da&ntilde;o en ciernes, pero que se encuentra emplazado de modo tal que puede contribuir a evitar el da&ntilde;o o a morigerarlo. Reclama, eso s&iacute;, la existencia de una conducta antijur&iacute;dica unida causalmente a un da&ntilde;o posible. (Jorge W. Peyrano, Director, La acci&oacute;n preventiva en el C&oacute;digo Civil y Comercial de la Naci&oacute;n, Ed. Rubinzal Culzoni, 2016, p. 20 y ss.).</p>
<p>Matilde Zavala de Gonzalez explic&oacute; que la tutela inhibitoria "tiene por objeto la prevenci&oacute;n del da&ntilde;o mediante una orden para impedir que se cause (en caso de amenaza de lesi&oacute;n) o bien, para que cese su producci&oacute;n (si la actividad ya se ha iniciado y es previsible su continuaci&oacute;n o agravamiento). Inhibir, equivale a prohibir suspender, hacer cesar o paralizar el factor detonante de una lesi&oacute;n actual o futura". (Ob. Cit., p. 365).</p>
<p>Es de larga data la insistencia de autores procesalistas en la necesidad de crear una regulaci&oacute;n aut&oacute;noma de la acci&oacute;n preventiva. Y aunque existe todav&iacute;a disparidad de opiniones en cuanto a la tem&aacute;tica, quienes se enrolan en aquella postura, entienden que contar con un proceso espec&iacute;fico de tutela preventiva propende entre otras cosas, a diferenciarlo de otros tr&aacute;mites como el de amparo, las medidas cautelares, las autosatisfactivas, innovativas y en general de todo el conjunto de herramientas precautorias con las que ya se cuenta en muchos c&oacute;digos en nuestro pa&iacute;s.</p>
<p>Es por lo dicho que considero indispensable rever los requisitos particulares de la acci&oacute;n de tutela preventiva, a fin de dilucidar si realmente se da en la causa, el supuesto delimitado por el instituto.</p>
<p>Como consecuencia, el primer requisito que impone la norma es que exista una acci&oacute;n u omisi&oacute;n antijur&iacute;dica. Un peligro de da&ntilde;o il&iacute;cito y no justificado por el ordenamiento. Es decir, que la antijuridicidad si el da&ntilde;o a&uacute;n no se produce se evaluar&aacute; en la injusticia que la amenaza de da&ntilde;o provoca.</p>
<p>El art&iacute;culo 1717 del C&oacute;digo Civil y Comercial, dice que existe antijuridicidad cuando por acci&oacute;n u omisi&oacute;n se causa un da&ntilde;o, si no existe causa de justificaci&oacute;n. La antijuridicidad exigida, es aquella que se predica de la conducta que contrar&iacute;a al ordenamiento jur&iacute;dico contemplado en su totalidad. En sentido inverso, si la conducta es l&iacute;cita, la acci&oacute;n preventiva no procede.</p>
<p>Entiendo oportuno hacer algunas consideraciones sobre el requisito de la antijuridicidad, puesto que como se ver&aacute; m&aacute;s adelante, esta exigencia es la que servir&aacute; de base para resolver la causa.</p>
<p>En un supuesto como el tra&iacute;do a deliberaci&oacute;n, no es exigencia normativa que el da&ntilde;o se encuentre efectivizado, s&iacute; lo es en cambio que la probabilidad eventual de da&ntilde;o, que constituya a priori violaci&oacute;n al principio alterum non laedere. Se requiere, seg&uacute;n postura que comparto, una violaci&oacute;n sustancial del ordenamiento y no meramente formal. Por lo que, tal como lo ejemplifica la Dra. Aida Kemelmajer, no es suficiente que exista autorizaci&oacute;n administrativa para excluirla pues podr&iacute;a ser procedente si la instalaci&oacute;n de una planta industrial, autorizada administrativamente, pueda causar da&ntilde;os intolerables para la salud humana.</p>
<p>Aunque tampoco desconozco que juristas como V&aacute;zquez Ferreyra propician que siendo la antijuridicidad calificativa de la conducta, la caracter&iacute;stica a la que se alude, deber&aacute; ser formal y no meramente material.</p>
<p>Sin embargo cualquiera sea la postura que se adopte, este razonamiento adem&aacute;s, debe ser ponderado conjuntamente con el art. 1710, con el que guarda &iacute;ntima conexi&oacute;n. El precepto al referirse al deber de prevenci&oacute;n del da&ntilde;o en su primer apartado nos habla de que el da&ntilde;o no debe estar justificado, por lo que esta necesidad de actuaci&oacute;n o abstenci&oacute;n no existe si la producci&oacute;n del perjuicio encuentra base en una causa de justificaci&oacute;n, como son la leg&iacute;tima defensa, el estado de necesidad o el ejercicio regular de un derecho, este &uacute;ltimo consagrado en el art. 1071 del C&oacute;digo fondal.</p>
<p>Por lo que a fin de valorar la conducta del demandado, si continuamos con la lectura del art. 1710, debemos tener en cuenta el principio de buena fe, razonabilidad y previsibilidad, compatibles con conceptos como el de proporcionalidad que habr&aacute;n de respetarse. La buena fe, como principio liminar en el ejercicio de los derechos se encuentra regulada en el art&iacute;culo 9 del CCCN, y su razonabilidad en el art&iacute;culo 10 que delimita el abuso en el ejercicio de los derechos.</p>
<p>Otro tanto ocurre con la previsibilidad o amenaza del da&ntilde;o. Ello sucede "cuando por las m&aacute;ximas de la experiencia y proyecciones estimativas respaldadas que normalmente ocurre, se puede llegar a determinar en ciertos casos un peligro inminente de da&ntilde;o cierto". (Claudio F. Leiva, La funci&oacute;n preventiva en el derecho de da&ntilde;os, Ediciones Jur&iacute;dicas Cuyo, 2016, p. 117). &Iacute;ntimamente ligado a esto, se encuentra la causalidad como nexo que necesariamente unir&aacute; a la conducta con la posibilidad del da&ntilde;o, su continuaci&oacute;n o agravamiento.</p>
<p>Por otro lado, la norma no exige la concurrencia de ning&uacute;n factor de atribuci&oacute;n ni subjetivo -culpa o dolo- ni objetivo -garant&iacute;a, seguridad, ejercicio regular de los derechos, etc&eacute;tera-. Sobre esta particularidad, la mayor&iacute;a de la doctrina es conteste en explicar que la finalidad de la acci&oacute;n preventiva es eliminar la amenaza de da&ntilde;o, continuaci&oacute;n o agravamiento, por lo que el factor de atribuci&oacute;n queda relegado a la pretensi&oacute;n resarcitoria. (Peyrano, ob. cit., p. 504).</p>
<p>b) La resoluci&oacute;n del caso a la luz de los fundamentos precedentes.</p>
<p>En primer lugar dir&eacute; respecto a la excesiva celeridad que le impidi&oacute; asistir a la audiencia de sustanciaci&oacute;n de prueba a Fiscal&iacute;a de Estado, que no puede endilgarse a la Magistrada plazos con los que procesalmente debe cumplir.</p>
<p>La actora no opt&oacute; por el proceso de conocimiento que regula el apartado 4.- del art. 3 sub-punto II del C.P.C.C.T., por lo que de acuerdo al tipo de proceso en que nos encontramos, y m&aacute;s all&aacute; del tiempo en que se realiz&oacute; la notificaci&oacute;n - 01/06/18- y la fecha de audiencia -04/06/18-, la norma exige celeridad siendo de plazos muy breves. Es cierto que la audiencia deb&iacute;a fijarse dentro del plazo de tres d&iacute;as, no obstante ya es sabido que la nueva normativa tiende a abreviar y concentrar los actos procesales, por lo que no puede exig&iacute;rsele a la judicatura que arbitre los medios para que as&iacute; sea, y al mismo tiempo que no. Si el letrado de la contraria tom&oacute; los recaudos necesario para asistir a la audiencia, de igual modo pudo actuar Fiscal&iacute;a de Estado.</p>
<p>Ingresando en los agravios que hacen al fondo de la causa, asumo necesario hacer algunas consideraciones. No puede volverse en el presente sobre cuestiones que ya han pasado en autoridad de cosa juzgada, ello as&iacute; en tanto ya fue resuelto anteriormente por este Cuerpo y confirmada oportunamente por la Suprema Corte de Mendoza (autos n&deg; 50.833), es decir que se encuentra fuera de discusi&oacute;n que la actora fue un "operador" del servicio p&uacute;blico de agua potable y que en su virtud la autoridad de aplicaci&oacute;n, aqu&iacute; demandada, declar&oacute; la caducidad de la autorizaci&oacute;n para prestarlo. Tampoco cabe volver sobre la normativa que se le debe aplicar a la Uni&oacute;n Vecinal, que tambi&eacute;n ya fue debidamente sustanciado.</p>
<p>As&iacute; las cosas sobre lo &uacute;nico que entiendo corresponde que me pronuncie es sobre si la nueva concesi&oacute;n del servicio de agua a la Nueva Uni&oacute;n Vecinal Villa las Carditas -seg&uacute;n resoluci&oacute;n acompa&ntilde;ada a fs. 56/59- y la toma de posesi&oacute;n de la Planta Potabilizadora con el consecuente inicio de la operaci&oacute;n del servicio p&uacute;blico -punto 6 del protocolo agregado a fs. 60/63- constituye una amenaza de da&ntilde;o antijur&iacute;dico que haga procedente la acci&oacute;n intentada.</p>
<p>Debo adelantar que de acuerdo a la prueba arrimada y a la normativa que resulta de aplicaci&oacute;n, el recurso de apelaci&oacute;n aqu&iacute; analizado debe prosperar y revocarse en todos sus t&eacute;rminos la sentencia dictada en la instancia precedente.</p>
<p>As&iacute;, el art&iacute;culo 42 de la Carta Magna prev&eacute; que los consumidores o usuarios de bienes y servicios tienen derecho, en la relaci&oacute;n de consumo, a la protecci&oacute;n de su salud, seguridad e intereses econ&oacute;micos a una informaci&oacute;n adecuada y veraz, y a la libertad de elecci&oacute;n, y a condiciones de trato equitativo y digno. En este sentido son las autoridades las que proveer&aacute;n a la protecci&oacute;n de esos derechos, a la educaci&oacute;n para el consumo y, en lo que aqu&iacute; interesa a la calidad y eficiencia de los servicios p&uacute;blicos... -la negrita me pertenece-. Con ello quiero se&ntilde;alar que es el propio Estado a quien la Constituci&oacute;n le impone resguardar la prestaci&oacute;n de los servicios p&uacute;blicos a la comunidad, m&aacute;xime trat&aacute;ndose como ya suger&iacute;, del recurso h&iacute;drico. De vital importancia para los mendocinos.</p>
<p>Es por ello que existe un &oacute;rgano como el E.P.A.S. con la mencionada funci&oacute;n para llevar adelante el poder de polic&iacute;a en la prestaci&oacute;n del servicio de agua potable. Pero no s&oacute;lo eso, sino que el marco regulatorio de dicho ente establecido por Decreto n&deg; 911/95 se refiere expresamente al r&eacute;gimen de afectaci&oacute;n de los bienes destinados al servicio.</p>
<p>El art&iacute;culo 57 en su definici&oacute;n dice que son los bienes que los operadores reciban al inicio de la concesi&oacute;n, o que posean, o adquieran, construyan o incorporen al servicio con el objeto de cumplir con sus obligaciones. Adem&aacute;s, los bienes que se transfieran a los operadores en su conjunto constituyen la unidad de afectaci&oacute;n, como as&iacute; tambi&eacute;n los que se incorporen. Por su parte el art&iacute;culo 62 al referirse a la restituci&oacute;n de los bienes, expresa que la misma ser&aacute; sin cargo a la extinci&oacute;n de la concesi&oacute;n, que implica la transferencia de todos los bienes afectados al servicio, sea que se transfieran con la concesi&oacute;n o adquiridos con posterioridad.</p>
<p>Dicho ello y a la vista de los obrados no advierto en la causa un requisito fundamental para la procedencia de la pretensi&oacute;n preventiva, esto es, la antijuridicidad que nos exige el precepto.</p>
<p>Sin desconocer que la actora acompa&ntilde;&oacute; la escritura de donaci&oacute;n del inmueble con cargo, entiendo que constituye un contrasentido exigir que el Estado cumpla con la normativa, se declare la caducidad de la concesi&oacute;n y se designe un nuevo operador y al mismo tiempo que se le impida durante quien sabe cu&aacute;nto tiempo -pues la sentencia no explica en forma pormenorizada cu&aacute;l es la condena espec&iacute;fica- poder poner es posesi&oacute;n al nuevo operador para proveer de agua potable en la zona.</p>
<p>As&iacute; las cosas, tanto si me posiciono en la postura que exige una antijuridicidad puramente formal, como si tomo la que entiende que la antijuridicidad relevante debe ser sustancial, la demandada no ha incumplido, sino que por el contrario ha ejercido en forma regular el sus derechos, sin que se observe abuso o ilicitud alguna.</p>
<p>Pero aunque as&iacute; no fuera, en los fundamentos del ac&aacute;pite a), expliqu&eacute; que las pautas que deben guiar este tipo de respuestas jurisdiccionales son ante todo la razonabilidad y la proporcionalidad en la decisi&oacute;n, teniendo asimismo en cuenta la buena o mala fe de la conducta asumida por las partes.</p>
<p>Por ello es que como sostiene la Dra. Kemelmajer "la medida y razonabilidad de la extensi&oacute;n del mandato debe resultar de un juicio de ponderaci&oacute;n, principio arraigado y recurrente en todo proyecto. Por lo tanto como regla, los derechos extrapatrimoniales prevalecen sobre los patrimoniales, los de incidencia colectiva sobre los individuales, la tutela de la persona por sobre el patrimonio". Consecuentemente, resultan claros los intereses que deben prevalecer en casos como el que nos ocupa, esto es la eficiente y pronta distribuci&oacute;n del servicio de agua potable a la zona afectada por sobre el aludido derecho sobre el inmueble donde se encuentra la planta. Lo que a mayor abundamiento, torna improcedente la v&iacute;a elegida para su protecci&oacute;n.</p>
<p>Es por lo expuesto, que comparto en la medida de lo anteriormente explicado los agravios vertidos tanto por la demandada E.P.A.S. como por Fiscal&iacute;a de Estado, por lo que como adelant&eacute; debe hacerse lugar al recurso y revocar la sentencia dictada en todos sus t&eacute;rminos.</p>
<p>Por &uacute;ltimo y de acuerdo a como qued&oacute; resuelta la cuesti&oacute;n, no existe motivo para que analice el agravio sobre la imprecisi&oacute;n del resolutivo que critican ambas apelantes.</p>
<p>VI.- Que resta me expida sobre la apelaci&oacute;n de los honorarios interpuesto por los Dres. Jer&oacute;nimo Gil di Paola y Betiana Calder&oacute;n. Sostienen los letrados que siendo la presente una cuesti&oacute;n novedosa, la instrucci&oacute;n de parte y complejidad ameritaban una regulaci&oacute;n mayor.</p>
<p>Sobre el punto entiendo que pese al tiempo que insumi&oacute; la tramitaci&oacute;n del proceso, es cierto que la cuesti&oacute;n planteada resulta novedosa, al menos en t&eacute;rminos procesales, que los trabajos llevados a cabo, asistencia a la audiencia -no obstante la suerte del recurso-, el tema que se debati&oacute; y su importancia actual, son meritorios de una regulaci&oacute;n mayor, aunque no en la sumas pretendidas por los recurrentes en su escrito.</p>
<p>Asimismo, atento como qued&oacute; resuelto el recurso corresponde se le regulen honorarios a la totalidad de los profesionales actuantes.</p>
<p>As&iacute; voto.</p>
<p>Sobre la primera cuesti&oacute;n la Dra. Mar&iacute;a Luz Coussirat adhiere al voto que antecede.</p>
<p>Sobre la primera cuesti&oacute;n la Dra. Beatriz Moureu dijo:</p>
<p>Que si bien comparto la soluci&oacute;n que propone mi colega de C&aacute;mara entiendo necesario ampliar algunas consideraciones. En primer lugar considero que la v&iacute;a intentada no es apta para amparar los derechos cuya protecci&oacute;n pretenden los accionantes.</p>
<p>En efecto, luego del rechazo de la acci&oacute;n de amparo n&deg; 50.833 iniciada por la Uni&oacute;n Vecinal respecto de la intervenci&oacute;n estatal del servicio de agua potable que prestaban ya es posible concretar las resoluciones que estaban frenadas debido al tr&aacute;mite de aquel.</p>
<p>El fallo tambi&eacute;n fue tratado por el Superior Tribunal con igual resultado con lo cual, no podr&iacute;a mediante la presente acci&oacute;n obstaculizarse la ejecuci&oacute;n de las resoluciones que disponen c&oacute;mo y qui&eacute;n deber&aacute; ser prestador del servicio p&uacute;blico.</p>
<p>Desde otro punto de vista, tambi&eacute;n corresponde dejar dicho que ello no supone decidir respecto de la propiedad de los bienes o de alg&uacute;n resarcimiento que pudiera reclamarse mediante la v&iacute;a correspondiente, todo lo cual no fue motivo de decisi&oacute;n en los antecedentes citados. Es que debido a que el servicio de agua potable es de vital importancia, a todo evento, no podr&iacute;a alterarse el mismo hasta tanto pudiesen resolverse los temas que la accionante plantea en autos. As&iacute; voto</p>
<p>SOBRE LA SEGUNDA CUESTION LA DRA. LANDABURU DIJO:</p>
<p>Que atento al resultado de la cuesti&oacute;n que antecede y lo dispuesto por el art&iacute;culo 36 del CPC, propongo que las costas de la Alzada sean soportadas por la parte actora apelada que ha resultado vencida.</p>
<p>As&iacute; voto.</p>
<p>Sobre la primera cuesti&oacute;n las Dras. Mar&iacute;a Luz Coussirat y Beatriz Moureu adhieren por los fundamentos dados al voto precedente.</p>
<p>Con lo que se dio por concluido el presente acuerdo dict&aacute;ndose sentencia, la que en su parte resolutiva dice as&iacute;:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS:</p>
<p>Lo que resulta del acuerdo precedente, el Tribunal</p>
<p>RESUELVE:</p>
<p>I.- Hacer lugar a los recursos incoados por el E.P.A.S. y Fiscal&iacute;a de Estado y dejar redactado el decisorio de fs. 144 del siguiente modo:</p>
<p>"I.- Rechazar la pretensi&oacute;n contenida en la demanda por los fundamentos dados. II- Imponer costas a la parte actora por resultar vencida (art. 35 y 36 del CPC). III- Regular los honorarios profesionales de los Dres. Jeronimo Gil di Paola en la suma de PESOS CINCO MIL ($ 5.000), Betiana Mar&iacute;a Calder&oacute;n en la suma de PESOS SIETE MIL QUINIENTOS ($ 7.500), Juan Salvador en la suma de PESOS TRES MIL ($ 3.000), Rub&eacute;n Failla en la suma de PESOS CINCO MIL QUINIENTOS ($ 5.500) y Fabian Bustos Lagos en la suma de PESOS DOS MIL QUINIENTOS ($ 2.500) (Art. 10 de la L.A.).-</p>
<p>II.- Imponer costas a la actora apelada vencida.</p>
<p>III.- Regular honorarios profesionales por el recurso de apelaci&oacute;n a los Dres. Jer&oacute;nimo Gil di Paola en la suma de PESOS TRES MIL ($ 3.000), Betiana Mar&iacute;a Calder&oacute;n en la suma de PESOS TRES MIL ($ 3.000), Juan Salvador en la suma de PESOS SEIS MIL ($ 6.000) y Eliseo Vidart en la suma de PESOS SEIS MIL ($ 6.000) (Art. 10 de la L.A.).-</p>
<p>NOTIF&Iacute;QUESE y BAJEN.-</p>
<p>DRA. CECILIA LANDABURU - DRA. MARIA LUZ COUSSIRAT - DRA. BEATRIZ MOUREU.</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

</body>
</html>
