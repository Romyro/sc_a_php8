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
<title>Sombra</title>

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
	<div class="expediente">Sombra, El&iacute;as Daniel por su hijo menor vs. Omint S.A. s. Acci&oacute;n de amparo</div>
	<div class="fecha">31/10/2018</div>
	<div class="tribunal">Primera C&aacute;mara en lo Civil, San Rafael, Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 2006/19</span></p>	
			<div class="sumarios">
				<h4>Prestaciones - Acompa&ntilde;ante terap&eacute;utico - Derecho a la educaci&oacute;n - Derecho a la salud - Cobertura por la empresa de medicina prepaga - Salud mental</h4>
				<p>Se confirma la sentencia que orden&oacute; a la demandada cubrir el 100 % de los gastos y honorarios de un acompa&ntilde;ante terap&eacute;utico escolar para que el hijo menor de edad del actor -un ni&ntilde;o que padece trastorno por d&eacute;ficit de atenci&oacute;n e hiperactividad- asista a la escuela a la que concurre o a la que sea transferido, de lunes a viernes en horario de cursado, y para los ciclos lectivos siguientes. Ello as&iacute;, por cuanto el art. 7, Ley 26682, establece que las empresas de medicina prepaga deben cubrir, como m&iacute;nimo, en sus planes de cobertura m&eacute;dico asistencial, el Programa M&eacute;dico Obligatorio vigente seg&uacute;n Resoluci&oacute;n del Ministerio de Salud de la Naci&oacute;n y el Sistema de Prestaciones B&aacute;sicas para Personas con Discapacidad (Ley 24901); y, en relaci&oacute;n a ello, el argumento de que la prestaci&oacute;n de asistente escolar no est&eacute; incluido en el programa m&eacute;dico obligatorio, no es &oacute;bice per se para la procedencia del amparo. Por &uacute;ltimo, se agrega que la entidad demandada no ha puesto en duda que resulte aconsejable y necesario que el ni&ntilde;o cuente en el &aacute;mbito escolar con un acompa&ntilde;ante terap&eacute;utico, y se ha limitado a expresar que tal figura no pertenece al &aacute;mbito m&eacute;dico, por lo que no debe estar a su cargo, pero lo cierto es que el trastorno por d&eacute;ficit de atenci&oacute;n se trata claramente de una afectaci&oacute;n de la salud de la persona que lo padece, y el ni&ntilde;o en el caso tiene derecho -atento a la afectaci&oacute;n de su salud mental- no s&oacute;lo a atenci&oacute;n m&eacute;dica y f&aacute;rmacos, sino tambi&eacute;n al acceso a programas de asistencia integral, rehabilitaci&oacute;n e integraci&oacute;n (Convenci&oacute;n de los Derechos del Ni&ntilde;o, Leyes 26061 y 26657).</p>
				<h4>Prestaciones - Ni&ntilde;o, ni&ntilde;a o adolescente con discapacidad - Acompa&ntilde;amiento terap&eacute;utico - Cobertura por la empresa de medicina prepaga</h4>
				<p>El argumento de la afectaci&oacute;n de la ecuaci&oacute;n econ&oacute;mica financiera del contrato y de los derechos de los dem&aacute;s afiliados a la empresa de medicina prepaga demandada debe descartarse, por cuanto no basta invocar gen&eacute;ricamente la mera afectaci&oacute;n de tales intereses, sin acreditar que la inclusi&oacute;n de pr&aacute;cticas no contempladas en el PMO ponga en riesgo el sistema de salud por la incidencia de los costos y presupuestos. En este sentido, frente a la pugna de los derechos invocados por la empresa, no puede caber duda alguna que la contienda debe definirse a favor del derecho a la salud (por ser un derecho humano fundamental), m&aacute;s a&uacute;n cuando su titular es un ni&ntilde;o, ya que su inter&eacute;s superior debe prevalecer sobre los dem&aacute;s involucrados (art. 3, Convenci&oacute;n de los Derechos del Ni&ntilde;o, y art. 3, Ley 26061). En efecto, en el marco de un acci&oacute;n de amparo en que se pretende proteger el derecho a la salud de un ni&ntilde;o, no corresponde detenerse en la consideraci&oacute;n de razones puramente econ&oacute;micas, pues el derecho a la vida (que incluye a la salud) es el primer derecho de la persona garantizado por la Constituci&oacute;n Nacional y por tratados internacionales, y constituye un valor fundamental respecto del cual los restantes valores tienen siempre car&aacute;cter instrumental.</p>
		  </div>				
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Texto completo</b></p>

<p>En la Ciudad de San Rafael, Provincia de Mendoza, a los treinta y uno d&iacute;as del mes de octubre de dos mil dieciocho, se re&uacute;ne la Excma. C&aacute;mara Primera de Apelaciones en lo Civil, Comercial, Minas, de Paz, Tributario y Familia de la Segunda Circunscripci&oacute;n Judicial, compuesta por el se&ntilde;or Juez SEBASTI&Aacute;N ARIEL MAR&Iacute;N y el Sr. Conjuez RA&Uacute;L ALEJANDRO BONINO, en ausencia del Dr. Dar&iacute;o Bermejo, por encontrarse en uso de licencia, quienes trajeron a deliberaci&oacute;n para resolver en definitiva la presente causa N&deg; 29.939/123.257, caratulada: "SOMBRA EL&Iacute;AS DANIEL P/ SU HIJO MENOR C/ OMINT S.A. P/ ACCI&Oacute;N DE AMPARO", originaria del Cuarto Juzgado en lo Civil, Comercial y Minas de San Rafael, de esta Segunda Circunscripci&oacute;n Judicial, venida a conocimiento del Tribunal en virtud del recurso de apelaci&oacute;n de fs. 156/162 y vta., contra la resoluci&oacute;n de fs. 153/155 y vta.</p>
<p>Corrido traslado a la contraria, contest&oacute; a fs. 168/169 y vta. A fs. 171/172 se expidi&oacute; la Sra. Asesora de Menores. Con lo cual, qued&oacute; la causa en estado de fallo, practic&aacute;ndose a fs. 173 el correspondiente sorteo de votaci&oacute;n, cuyo resultado es el siguiente doctores: Ra&uacute;l Alejandro Bonino, Sebasti&aacute;n Ariel Mar&iacute;n, Dar&iacute;o Fernando Bermejo.</p>
<p>De conformidad con lo que establece el art. 141 del C&oacute;digo Procesal Civil, Comercial y Tributario se plantean las siguientes cuestiones a resolver:</p>
<p>1ra.: &iquest;Es justa la sentencia?</p>
<p>2da.: Costas y honorarios.</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N EL DR. BONINO, DIJO:</p>
<p>I. ANTECEDENTES</p>
<p>I.a. Sentencia recurrida</p>
<p>La Sra. Jueza de Primera Instancia hizo lugar a la acci&oacute;n de amparo interpuesta por El&iacute;as Daniel Sombra, en representaci&oacute;n de su hijo menor, y conden&oacute; a Omint S.A. a cubrir el 100 % de los gastos por honorarios de un acompa&ntilde;ante terap&eacute;utico escolar por el ciclo lectivo 2017, para asistir a la escuela San Juan Bosco o a la que sea transferido, de lunes a viernes en horario de cursado, haci&eacute;ndose extensivo para los ciclos lectivos siguientes, cuando ello as&iacute; se requiera.</p>
<p>Para as&iacute; resolver, analiz&oacute; los informes obrantes en la causa y concluy&oacute; que el ni&ntilde;o padece de un trastorno de d&eacute;ficit de atenci&oacute;n e hiperactividad, que si bien no le otorga ning&uacute;n grado de discapacidad, es aconsejable que cuente en el &aacute;mbito escolar con un acompa&ntilde;ante terap&eacute;utico, para que se apropie del aprendizaje positivamente y adem&aacute;s pueda controlar su conducta impulsiva, socializarse e integrarse con sus pares.</p>
<p>Que la condici&oacute;n del ni&ntilde;o permit&iacute;a alejarse de un modelo de minusval&iacute;a o discapacidad, para acercarse a otro de diferencia o dificultad, donde el principal problema reside en el autocontrol, falta de concentraci&oacute;n y los problemas que ello causa en el rendimiento escolar.</p>
<p>Que el menor necesitaba, en t&eacute;rminos de costo efectividad, de la intervenci&oacute;n temprana de un acompa&ntilde;ante terap&eacute;utico escolar, para que ello impacte en su funcionamiento acad&eacute;mico en forma positiva.</p>
<p>Que el caso no pod&iacute;a examinarse desde los alcances del PMO ni de las Leyes 22431 o 24901 relativas a la discapacidad.</p>
<p>Que la educaci&oacute;n resulta un factor esencial en la calidad de vida de las personas y en su nivel de salud, y un pilar sobre el cual se sostiene el desarrollo humano.</p>
<p>Que a pesar del quehacer de las empresas de medicina prepaga, dada la &iacute;ndole de los bienes jur&iacute;dicos comprometidos, derecho a la salud y el factor determinante educaci&oacute;n, y dado que es esencial a su objeto asegurar a los beneficiarios las coberturas tanto pactadas como legalmente establecidas, las mismas no pueden invocar las cl&aacute;usulas contractuales, cuando el derecho de todos a la educaci&oacute;n est&aacute; presente en una amplia gama de instrumentos jur&iacute;dicos internacionales.</p>
<p>Que los servicios de salud a cargo de tales entidades, deben adecuarse a las nuevas t&eacute;cnicas, en vista a la innegable mutabilidad con que la evoluci&oacute;n cient&iacute;fica impregna a las prestaciones en el marco de los servicios de salud.</p>
<p>I.b.- Recurso de la parte demandada</p>
<p>En primer lugar, sostiene la ausencia de debida fundamentaci&oacute;n del fallo recurrido. Dice que su parte no desconoce el derecho del menor a la salud y educaci&oacute;n, pero se pregunta bajo qu&eacute; par&aacute;metros, que la a quo no puede argumentar, se sustenta para determinar que es Omint S.A. quien debe garantizarlos. Cuestiona por qu&eacute; debe ser su parte quien deba cumplir una prestaci&oacute;n que no est&aacute; regulada por la ley, que no encuentra sustento ni en el contrato ni en la ley.</p>
<p>En segundo lugar, alega la inexistencia del derecho invocado, pues la figura no es la de un acompa&ntilde;ante terap&eacute;utico, que est&aacute; destinada al tratamiento de un enfermo mental, pues la salud mental requiere un abordaje multidisciplinario. Que el ni&ntilde;o de autos pareciera necesitar un profesional que se denomina apoyo a la integraci&oacute;n escolar. Que la figura de acompa&ntilde;ante terap&eacute;utico o apoyo a la integraci&oacute;n escolar es inexistente en el &aacute;mbito m&eacute;dico y no se encuentra previsto en la normativa aplicable al caso de autos, Ley 24754, que establece las prestaciones de cumplimiento obligatorio para las empresas de medicina prepaga. Que el PMO no obliga a cubrir el asistente terap&eacute;utico exigido por la actora, por lo que obligar a su parte a hacer lo que no manda la ley, violenta sus derechos. Que no existe ning&uacute;n tipo de obligaci&oacute;n legal de cubrir el tratamiento requerido. Cita jurisprudencia.</p>
<p>Finalmente, manifiesta que la resoluci&oacute;n afecta la ecuaci&oacute;n econ&oacute;mica financiera del contrato y el derecho constitucional a ejercer el libre comercio y una industria l&iacute;cita, sin intromisi&oacute;n de los poderes del Estado. Que no es posible la imposici&oacute;n de una actividad comercial determinada o la obligaci&oacute;n de contratar con persona alguna. Que el contrato celebrado no se encuentra aislado, sino comprendido dentro de un sistema integrado, que s&oacute;lo puede funcionar en la medida que las condiciones de contrataci&oacute;n sean respetadas por todas las partes, sino el colapso resultar&aacute; inevitable, perjudicando a los dem&aacute;s beneficiarios.</p>
<p>I.c. Contestaci&oacute;n de la parte actora</p>
<p>En primer t&eacute;rmino, solicita se declare desierto el recurso, por cuanto el libelo recursivo reviste identidad con la apelaci&oacute;n de la medida cautelar. Que no contiene ninguna cr&iacute;tica razonada a la sentencia dictada, sino que pretende reeditar la discusi&oacute;n de lo resuelto anteriormente. Sobre el agravio de afectaci&oacute;n de la ecuaci&oacute;n econ&oacute;mica del contrato, alega que debe prevalecer el derecho a la salud del ni&ntilde;o. Cita jurisprudencia sobre la ausencia de afectaci&oacute;n del derecho de propiedad, por la inclusi&oacute;n de pr&aacute;cticas no comprendidas en el PMO.</p>
<p>I.d. Dictamen de la Sra. Asesora de Menores</p>
<p>La Sra. Asesora de Menores se pronuncia a favor de la confirmaci&oacute;n de la sentencia. Cita jurisprudencia.</p>
<p>II. SUFICIENCIA DEL RECURSO</p>
<p>Como es sabido, el art. 137 del CPCCT le impone al apelante fundar adecuadamente el recurso y el evento debe reunir el requisito de suficiencia. La norma referida requiere que la expresi&oacute;n de agravios o fundamentaci&oacute;n del recurso puntualice, en forma precisa y concreta, los errores en la apreciaci&oacute;n de las pruebas o en el derecho aplicado en la sentencia, refiri&eacute;ndose a los considerandos impugnados, a los medios de prueba analizados y a las normas legales cuya aplicaci&oacute;n se discute.</p>
<p>La expresi&oacute;n de agravios, como todo pedimento que se lleva a cabo en el proceso, debe ser concreto, preciso y claro, en otras palabras, suficiente, dado que en el sistema dispositivo que nos rige, esta etapa procesal se erige como la cu&ntilde;a que tiende a romper el fallo atacado; pero para ello, atento el adagio romano "tamtum devolotum quantum appellatum", hace falta que el quejoso ponga de manifiesto los errores de la providencia impugnada. Si este embate no se cumple o se lleva a cabo en forma deficitaria, el decisorio deviene firme, ya que es el atacante quien a trav&eacute;s de su expresi&oacute;n fija el &aacute;mbito funcional de la Alzada; la que no est&aacute; facultada institucionalmente para suplir los d&eacute;ficit argumentales del recurrente, ni para ocuparse de las quejas que &eacute;ste no produjo (conf. L.A.P. 22, 11-10-2006, 55/57).</p>
<p>"El objeto del agravio es la parte de la resoluci&oacute;n que personal, actual y concretamente perjudica al apelante. Es personal porque afecta directamente su inter&eacute;s, actual porque al momento de apelar se mantiene el perjuicio causado por la resoluci&oacute;n, el que si por cualquier causa desaparece al momento de resolver, vuelve a la apelaci&oacute;n abstracta. Y el perjuicio debe ser concreto y el apelante demostrar que lo es, criticando concreta y razonadamente la parte del fallo que considere equivocada e invocando nuevos argumentos que pongan en evidencia el error en el que ha incurrido el juez o demostrar el beneficio con que se hubiera visto favorecido si la resoluci&oacute;n se hubiese dictado en sentido contrario, pues si se trata de cuestiones abstractas, opinables (mera discrepancia doctrinaria) o de agravios eventuales, aparentes o no evidentes, la apelaci&oacute;n ser&aacute; declarada desierta" (FALC&Oacute;N, Enrique M. y COLERIO, Juan P; "Tratado de Derecho Procesal Civil y Comercial", Rubinzal-Culzoni Editores, 2009, Tomo VIII "Impugnaci&oacute;n. Remedios y Recursos Ordinarios", p&aacute;g. 239).</p>
<p>Como lo se&ntilde;ala la parte actora al contestar el recurso, parte del libelo recursivo consiste en una reiteraci&oacute;n de los fundamentos expresados a fs. 49/55, al apelar la medida ordenada a fs. 31/36.</p>
<p>Sin embargo, como la misma se trat&oacute; de un tipo de tutela que concedi&oacute; en forma anticipada el objeto de la demanda, lo cierto es que los argumentos para rebatir aquella pueden en cierto modo resultar tambi&eacute;n &uacute;tiles para pretender descalificar la sentencia, lo que impide declarar sin m&aacute;s la deserci&oacute;n del remedio.</p>
<p>Recu&eacute;rdese adem&aacute;s que este Tribunal ha seguido un criterio amplio para valorar la suficiencia de la expresi&oacute;n de agravios, por ser el que mejor armoniza con un escrupuloso respeto del derecho de defensa en juicio y con el sistema de la doble instancia adoptado por la ley (conf. L.A.P. 22, 11-10-2006, fs. 55/57; entre otros).</p>
<p>Ello sin perjuicio del an&aacute;lisis de suficiencia que pueda hacerse en concreto respecto a determinados agravios en particular.</p>
<p>III. TRATAMIENTO DEL RECURSO</p>
<p>III.a. Ante todo, resulta necesario recordar que "en la segunda instancia, el thema decidendum queda fijado a trav&eacute;s de la expresi&oacute;n de agravios y su contestaci&oacute;n. La materia del recurso se delimita por los t&eacute;rminos en que el mismo es interpuesto y mantenido" (L.S.C. 36, 06-05-91, 221/230).-</p>
<p>En este aspecto, se advierte que el apelante ha consentido las siguientes consideraciones de la Magistrada de grado que, por tanto, resultan firmes y con autoridad de cosa juzgada:</p>
<p>- que el ni&ntilde;o de autos padece de trastorno por d&eacute;ficit de atenci&oacute;n e hiperactividad.</p>
<p>- que es aconsejable y necesario que cuente en el &aacute;mbito escolar con un acompa&ntilde;ante terap&eacute;utico, para que se apropie del aprendizaje positivamente y adem&aacute;s pueda controlar su conducta impulsiva, socializarse e integrarse con sus pares.</p>
<p>- que la educaci&oacute;n resulta un factor esencial en el nivel de salud de las personas.</p>
<p>Por otro lado, tampoco ha cuestionado que la acci&oacute;n de amparo sea la v&iacute;a id&oacute;nea para la canalizaci&oacute;n de la pretensi&oacute;n.-</p>
<p>III.b. Al igual que cuando recurri&oacute; la medida ordenada en autos, la empresa de medicina prepaga se abroquela en su postura acerca de que no existe ning&uacute;n tipo de obligaci&oacute;n legal de cubrir el tratamiento requerido.</p>
<p>En efecto, el art. 7 de la Ley n&deg; 26682, de Marco Regulatorio de la Medicina Prepaga, establece que las entidades comprendidas en la norma deben cubrir, como m&iacute;nimo, en sus planes de cobertura m&eacute;dico asistencial, el Programa M&eacute;dico Obligatorio vigente seg&uacute;n Resoluci&oacute;n del Ministerio de Salud de la Naci&oacute;n y el Sistema de Prestaciones B&aacute;sicas para Personas con Discapacidad prevista en la Ley 24901 y sus modificatorias.</p>
<p>Ahora bien, como ya se se&ntilde;al&oacute; a fs. 70/78, el argumento de que la prestaci&oacute;n de asistente escolar no est&eacute; incluido en el programa m&eacute;dico obligatorio, no es &oacute;bice per se para la procedencia del amparo.</p>
<p>Es que el PMO s&oacute;lo configura un piso que contiene una enumeraci&oacute;n no taxativa ni r&iacute;gida de prestaciones m&iacute;nimas en cabeza de las obras sociales y empresas de medicina prepaga, por lo que la circunstancia de que ciertas prestaciones no hayan sido expresamente previstas no obsta su otorgamiento, pues aquellas constituyen un piso m&iacute;nimo al cual se encuentran obligados los agentes del servicio de salud, pero que puede y debe ser elastizado en el caso concreto, en la medida en que est&eacute;n comprometidos la vida y la salud de las personas (conf. Asociaci&oacute;n de Benghalensis y otras c. Estado Nacional", CSJN, Fallos: 323:1339; "R., V. C. y otros c. Galeno S.A.", C&aacute;m. Fed. Civ. y Com., sala III, AR/JUR/14224/2010; "M. N. M. s/amparo (demandado: Medicus SA)", C&aacute;m. Civ. y Com. de La Matanza, sala I, LLBA 2013 (agosto), 722; "G., Y. S. c. O.S.D.E. s/ prestaciones m&eacute;dicas", C&aacute;m. Fed. San Mart&iacute;n, sala I, LL 2015-A, 37; "B. J. H. c. OSDE Binario S.A. s/ medida autosatisfactiva", C&aacute;m. Nac. Civ. y Com. Fed., sala III, LL 17/07/2014, 7; "L. M. M. L. y otro c. OSPACA y otro s/ sumar&iacute;simo", C&aacute;m. Nac. Civ. y Com. Fed., sala I, AR/JUR/48742/2013; "Rubiolo, Alfredo Andr&eacute;s c. Administraci&oacute;n Provincial del Seguro de Salud (A.P.R.O.S.S.) s/ amparo", C&aacute;mara 3a de Apelaciones en lo Civil y Comercial de C&oacute;rdoba, AR/JUR/2042/2013; "A. Fabi&aacute;n c. Swiss Medical", C&aacute;mara de Apelaciones en lo Civil y Comercial de Salta, LL NOA 2013 (marzo), 205; "Gal&aacute;n, Gladys Paula y otros c. Staff M&eacute;dico S.A. s/da&ntilde;os y perjuicios", C&aacute;mara Nacional de Apelaciones en lo Civil, sala M, LL 2012-B, 444; "B., O. A. (en Representaci&oacute;n de su hija M. F. M. y de su nieta P. L.M.) C. Osecac S/amparo- Medida Cautelar", C&aacute;m. Fed. Salta, LL NOA 2011 (octubre), 1011; "Auad, Leonardo Gustavo y ot. p/s. h. m. Farrando Francisco Auad c. Caja de Jubilaciones y Pensiones de Abogados y Proc.", C&aacute;m. 1a de Apelaciones en lo Civ., Com., Minas, de Paz y Tributaria de Mendoza, AR/JUR/2242/2011; "R., N. F. - O., N. c. Obra Social Del Poder Judicial de la Naci&oacute;n", C&aacute;m. Fed. de Salta, LL NOA 2010 (noviembre), 991; "M., M. A. y otros c. I.A.P.O.S. y otro", C&aacute;m. Civ. y Com. de Santa Fe, sala I, LL 2010-E , 286, AR/JUR/39596/2010; "R., V. C. y otros c. Galeno S.A.", C&aacute;m. Nac. Civ. y Com. Fed., sala III, AR/JUR/14224/2010; "C. G., E. c. Swiss Medical S.A.", C&aacute;m. Nac. Civ., sala G, AR/JUR/31476/2009; "Vaca, H&eacute;ctor Horacio y Otra c. Asociaci&oacute;n Mutual del Personal Jer&aacute;rquico de los Bancos Oficiales Nacionales", C&aacute;m. Civ. y Com. de Santa Fe, sala I, LL Litoral 2009 (setiembre), 924.; L., M. L. y otro c. OSDE s/ amparo", C&aacute;m. Nac. Fed. Civ. y Com., Sala II, AR/JUR/27232/2013; "M., M. A. y otros c. I.A.P.O.S. y otro", C&aacute;m. Civ. y Com. Santa Fe, Sala I, LL Litoral 2010 (septiembre), 846; entre otros).</p>
<p>Tambi&eacute;n se ha se&ntilde;alado, que el PMO "fue concebido como un r&eacute;gimen m&iacute;nimo de prestaciones que las obras sociales deben garantizar, y no resulta aceptable la implantaci&oacute;n de un men&uacute; que reduzca las prestaciones habituales, como as&iacute; tambi&eacute;n que, independientemente de la cobertura prevista en el programa, no existen patolog&iacute;as excluidas ... En tales condiciones, esa limitaci&oacute;n en la cobertura debe ser entendida como un 'piso prestacional', por lo que no puede, como principio, derivar en una afectaci&oacute;n del derecho a la vida y a la salud de las personas" (C&aacute;m. Nac. Civ. Com. Fed., sala III, "O. P. D. c. Medicus SA s/ amparo de salud", 30/05/2017, IL online AR/JUR/37891/2017).</p>
<p>En sentido coincidente, la doctrina ha sostenido:</p>
<p>"El PMO no es la excusa jur&iacute;dicamente v&aacute;lida para no prestar un determinado servicio de salud, sino por el contrario es el marco de referencia a partir del cual se debe cumplir con la Constituci&oacute;n Nacional, en lo referente al derecho a la vida y a la salud, el cual menciona en forma enunciativa y no taxativa como pretenden los encargados de brindar tal servicio, conformando el piso m&iacute;nimo a partir del cual se agregan otras que en el marco normativo constitucional y legislativo interno e internacional amparan a la vida y a la salud. Por ende, las compa&ntilde;&iacute;as de medicina prepaga no pueden v&aacute;lidamente sostener que cumplen en forma acabada con sus obligaciones al cubrir &uacute;nicamente las prestaciones que se enuncian en el programa; toda vez que dicha cobertura importa, en realidad, el punto de partida de sus deberes como efectores del sistema de salud. Nos parece que el reiterado argumento de estas empresas, consistente en que s&oacute;lo deben otorgar las prestaciones comprendidas en el PMO equivale a sostener que dicho programa (creado y modificado por resoluciones) estar&iacute;a por encima del derecho constitucional de acceso integral a la salud" (Mendiz&aacute;bal, Gonzalo Alejo; "Interpretaci&oacute;n judicial restrictiva del PMO vs. derecho a la salud"; DFyP 2016 (octubre), 220; Informaci&oacute;n Legal; Cita Online: AR/DOC/2973/2016).</p>
<p>"La tecnolog&iacute;a y la medicina avanzan r&aacute;pidamente en el tratamiento de diversas enfermedades y la normativa que regula las prestaciones m&eacute;dicas a cargo de las obras sociales resulta muchas veces atrasada e insuficiente, de lo cual se deriva la insoslayable consideraci&oacute;n del Programa M&eacute;dico Obligatorio (PMO) como un piso b&aacute;sico y mutable de prestaciones, que se nutre de las nuevas t&eacute;cnicas y tiene un fin integral que supera el mero sufragio econ&oacute;mico de la pr&aacute;ctica m&eacute;dica. En esa inteligencia la jurisprudencia ha sostenido de manera uniforme que el PMO no constituye una limitaci&oacute;n para los agentes del seguro de salud, sino que consiste en una enumeraci&oacute;n no taxativa de la cobertura m&iacute;nima, debajo de la cual ninguna persona deber&iacute;a ubicarse bajo ning&uacute;n concepto, m&aacute;s no necesariamente conforma su tope m&aacute;ximo" (Guillermo Jaimarena Brion, "Programa m&eacute;dico obligatorio", http://www.salud.gob.ar).</p>
<p>III.c.- Tal como se adelant&oacute;, la entidad no ha puesto en duda que resulte aconsejable y necesario que el ni&ntilde;o cuente en el &aacute;mbito escolar con un acompa&ntilde;ante terap&eacute;utico, conforme surge de los informes obrantes a fs. 20/22 y 24.</p>
<p>Ahora bien, alega que la figura de acompa&ntilde;ante escolar o integraci&oacute;n escolar no pertenece al &aacute;mbito m&eacute;dico, por lo que no debe estar a su cargo.</p>
<p>En este aspecto, debe decirse que la queja resulta insuficiente a los t&eacute;rminos del art. 137 CPCCT, puesto que no ha rebatido las consideraciones de la a quo, respecto a que la educaci&oacute;n es un factor esencial en la calidad de vida de las personas y en su nivel de salud, como asimismo un pilar sobre el cual se sostiene el desarrollo humano, concluyendo que en el caso se encontraba comprometido el derecho a la salud del menor y que la demandada deb&iacute;a adecuarse a las nuevas t&eacute;cnicas.</p>
<p>Por otro lado, el car&aacute;cter m&eacute;dico de la prestaci&oacute;n fue abordado por este Tribunal -con composici&oacute;n parcialmente diferente- a fs. 70/78, donde se sostuvo que el trastorno por d&eacute;ficit de atenci&oacute;n se trata claramente de una afectaci&oacute;n de la salud de la persona que lo padece. Como asimismo que la Convenci&oacute;n sobre los Derechos del Ni&ntilde;o, la Ley 26061 y la Ley Nacional de Salud Mental N&deg; 26657, imponen que el derecho de todo ni&ntilde;o a disfrutar del m&aacute;s alto nivel posible de salud y a servicios para el tratamiento de las enfermedades y la rehabilitaci&oacute;n de la salud (art. 24, CDN), no puede juzgarse limitado a recibir atenci&oacute;n m&eacute;dica y f&aacute;rmacos, sino que debe garantiz&aacute;rsele el acceso a programas de asistencia integral, rehabilitaci&oacute;n e integraci&oacute;n (art. 14, inc. b, Ley N&deg; 26061). Con mayor raz&oacute;n si lo afectado es su salud mental, siendo su derecho recibir atenci&oacute;n sanitaria y social integral y humanizada con el objeto de asegurar la recuperaci&oacute;n y preservaci&oacute;n de su salud y recibir un tratamiento que contemple la alternativa terap&eacute;utica m&aacute;s conveniente y que promueva su integraci&oacute;n familiar y comunitaria, a cargo de un equipo interdisciplinario e intersectorial integrado por profesionales, t&eacute;cnicos y otros trabajadores capacitados, que incluyan no s&oacute;lo las &aacute;reas de psicolog&iacute;a, psiquiatr&iacute;a, trabajo social, enfermer&iacute;a, terapia ocupacional, sino tambi&eacute;n otras disciplinas o campos pertinentes (arts. 7 incs. a y d, 8 y 9, Ley 26657)" (L.A.C. 62, FS. 29/37, 30/06/2017).</p>
<p>La incidencia que el trastorno por d&eacute;ficit de atenci&oacute;n causa en la salud queda clara adem&aacute;s, si se tiene en cuenta que actualmente se considera que el problema del TDAH no s&oacute;lo se basa en el diagn&oacute;stico temprano y oportuno y en la organizaci&oacute;n de un plan de tratamiento adecuado para favorecer el desarrollo del ni&ntilde;o, en cuanto a su aprendizaje, conducta, autoestima e inserci&oacute;n social, sino que cuando no se diagnostica a tiempo ni se implementa su tratamiento, puede haber serias consecuencias: es mayor el riesgo de trastornos de personalidad, de conducta, de episodios impulsivos con riesgo de vida, de conductas antisociales y abuso de alcohol y sustancias (conf. Abadi-Pallia, "Trastorno por d&eacute;ficit de atenci&oacute;n", Revista del Hospital Italiano de Buenos Aires, https://www1.hospitalitaliano.org.ar/multimedia/archivos/ noticias_attachs/47/documentos/7976_27-2-Revision.pdf).</p>
<p>Cabe tener presente que la asistencia escolar es aconsejada en revistas especializadas. As&iacute;, entre las intervenciones como la psicoeducaci&oacute;n y orientaci&oacute;n a los progenitores y al paciente, medidas de modificaci&oacute;n de la conducta, psicoterapia individual y familiar, tambi&eacute;n se ha destacado la tutor&iacute;a acad&eacute;mica (conf. Sau-ceda-Maldonado, "Trastorno por d&eacute;ficit de atenci&oacute;n", Revista de la Asociaci&oacute;n Aut&oacute;noma del Personal Acad&eacute;mico de la Universidad de M&eacute;xico, A&ntilde;o 6, No. 4, http://www.aapaunam.mx/assets/domi-web-nov2014.pdf#page=26).</p>
<p>En este aspecto, vale destacar que, siendo la demandada una entidad experta en materia de salud, no ha alegado ni aportado elemento probatorio alguno, que demuestre que las dem&aacute;s medidas terap&eacute;uticas comprendidas expl&iacute;citamente en el Programa M&eacute;dico Obligatorio resultaran suficientes en el caso para brindar tratamiento adecuado a la patolog&iacute;a del menor.</p>
<p>III.d. La recurrente sostiene que la sentenciante no fundament&oacute; los motivos por los que deba ser su parte quien garantice la prestaci&oacute;n.</p>
<p>La queja no puede tener andamiento, ya que a fs. 155 y vta. la Iudex justific&oacute; el deber de cobertura de la entidad, fuera de los alcances del PMO y de la ley de discapacidad, en la circunstancia de que el trastorno por d&eacute;ficit de atenci&oacute;n causaba problemas en el rendimiento escolar del ni&ntilde;o y que la educaci&oacute;n es un factor esencial en la calidad de vida de las personas y en su nivel de salud, como asimismo un pilar sobre el cual se sostiene el desarrollo humano, por lo que encontr&aacute;ndose comprometido el derecho a la salud en el caso, la entidad no pod&iacute;a negar la cobertura.</p>
<p>Tales argumentos no s&oacute;lo no fueron controvertidos por la quejosa, sino que el razonamiento no aparece arbitrario. Es que, teniendo en cuenta la afectaci&oacute;n de la salud del menor de autos, la idoneidad terap&eacute;utica del acompa&ntilde;amiento escolar y la ausencia de prueba por parte de la accionada sobre la suficiencia de otros tratamientos incluidos expresamente en el PMO, cabe considerar adecuadamente fundada la soluci&oacute;n de la a quo, si se advierte que el objeto de las empresas de medicina prepaga consiste en brindar prestaciones de prevenci&oacute;n, protecci&oacute;n, tratamiento y rehabilitaci&oacute;n de la salud humana (conf. art. 2&deg; Ley 26682) y que m&aacute;s all&aacute; de su actividad comercial, tienden a proteger las garant&iacute;as constitucionales a la vida, salud, seguridad e integridad de las personas, adquiriendo un compromiso social con sus usuarios (conf. CSJN, Fallos 324:677).</p>
<p>As&iacute;, se ha dicho que en cuanto a la protecci&oacute;n de la salud de las personas, ni las obras sociales, ni las entidades de medicina prepaga pueden esconderse en interpretaciones injustas para retacear la calidad y la m&aacute;s avanzada tecnolog&iacute;a a su alcance, si estos medios -por onerosos que pudieran resultar- son necesarios, convenientes, &uacute;tiles o indispensables para proporcionar al paciente una mejor calidad de vida, ya sea proporcion&aacute;ndole pr&oacute;tesis y/o herramientas necesarias para superar discapacidades o para disminuir en lo que fuera posible, los efectos que pudiera ocasionar un determinado padecimiento (conf. Bucich-M&eacute;ndez, "El derecho a la salud desde una mirada integrativa", IL online AR/DOC/3339/2017).</p>
<p>Es que el v&iacute;nculo entre las empresas de medicina prepaga y quienes recurren a su contrataci&oacute;n debe ser evaluado conforme al objeto del contrato suscripto: la cobertura de un derecho personal&iacute;simo, como es la salud (conf. Paola Urbina, "El d&eacute;bito asistencial de las empresas de medicina prepaga. Precisiones en torno a sus alcances", IL online AR/DOC/678/2018).</p>
<p>Por lo expuesto, cabe rechazar las quejas abordadas.</p>
<p>III.e. La recurrente alega que la sentencia afecta su derecho a ejercer el libre comercio y una industria l&iacute;cita, sin intromisi&oacute;n de los poderes del Estado.</p>
<p>En primer t&eacute;rmino, debe decirse que tal cuesti&oacute;n constitucional no fue alegada en primera instancia, al pronunciarse sobre la improcedencia de la pretensi&oacute;n, en oportunidad de contestar demanda, con lo cual, no puede ser v&aacute;lidamente abordada en esta Alzada.</p>
<p>Recu&eacute;rdese que "en el curso de la apelaci&oacute;n, no se permite introducir una nueva cuesti&oacute;n. Para el litigante ha precluido su facultad de invocarla y para el Tribunal subsiste la obligaci&oacute;n de respetar etapas precluidas. En consecuencia, en materia de alegaciones y pruebas, la primera instancia tiene efectos preclusivos, y la Alzada realiza s&oacute;lo una actividad indirecta y mediata respecto del material de otra instancia" (conf. L.S.P. 19, FS. 75/78, 04/11/1991; L.S.C. 37, FS. 15/22, 09/09/1992).</p>
<p>Sin perjuicio de lo expuesto, no se advierten la imposici&oacute;n de actividad comercial determinada o la obligaci&oacute;n de contratar alegadas, en tanto la a quo ha ordenado la cobertura de una prestaci&oacute;n dentro del marco de una relaci&oacute;n contractual de medicina prepaga previa, no negada por la entidad, en el entendimiento de que se encuentra comprometido el derecho a la salud del beneficiario, que el acompa&ntilde;amiento escolar posee idoneidad terap&eacute;utica y que el objeto de las empresas de medicina prepaga consiste precisamente en brindar prestaciones de prevenci&oacute;n, protecci&oacute;n, tratamiento y rehabilitaci&oacute;n de la salud humana (conf. art. 2&deg; Ley 26682).</p>
<p>El argumento de la afectaci&oacute;n de la ecuaci&oacute;n econ&oacute;mica financiera del contrato y de los derechos de los dem&aacute;s afiliados a Omint debe descartarse, por cuanto -como se se&ntilde;al&oacute; a fs. 70/78- no basta, bajo ning&uacute;n punto de vista, invocar gen&eacute;ricamente la mera afectaci&oacute;n de tales intereses, sin acreditar "que la inclusi&oacute;n de pr&aacute;cticas no contempladas en el PMO ponga en riesgo el sistema de salud por la incidencia de los costos y presupuestos" (C&aacute;mara Federal de Apelaciones de Bah&iacute;a Blanca, 01/07/2013, "C.S., L.Q. c. Osde s/amparo Ley 16986", IL online AR/JUR/41578/2013).</p>
<p>S&oacute;lo a mayor abundamiento, cabe tener presente que, frente a la pugna de los derechos invocados por la apelante, no puede caber duda alguna que la contienda debe definirse a favor del derecho a la salud (por ser un derecho humano fundamental), m&aacute;s a&uacute;n cuando su titular es un ni&ntilde;o, ya que su inter&eacute;s superior debe prevalecer sobre los dem&aacute;s involucrados (conf. art. 3 CDN y art. 3 Ley 26061).</p>
<p>As&iacute;, se ha se&ntilde;alado que en estos procesos no corresponde detenerse en la consideraci&oacute;n de razones puramente econ&oacute;micas, pues el derecho a la vida -que incluye a la salud- es el primer derecho de la persona garantizado por la Constituci&oacute;n Nacional y por tratados internacionales, y constituye un valor fundamental respecto del cual los restantes valores tienen siempre car&aacute;cter instrumental (C&aacute;m. Nac. Civ. Com. Fed., sala III, "O. P. D. c. Medicus SA s/ amparo de salud", 30/05/2017, IL online AR/JUR/37891/2017).</p>
<p>III. CONCLUSI&Oacute;N</p>
<p>Atento a lo expuesto, corresponde rechazar el recurso de apelaci&oacute;n interpuesto por Omint S.A.</p>
<p>As&iacute; lo voto.</p>
<p>SOBRE LA MISMA CUESTI&Oacute;N, EL DR. MAR&Iacute;N DIJO:</p>
<p>Que adhiere por sus fundamentos, al voto precedente.</p>
<p>SOBRE LA SEGUNDA CUESTION EL DR. BONINO DIJO:</p>
<p>I. Las costas</p>
<p>Las costas por la tramitaci&oacute;n del recurso de apelaci&oacute;n, corresponde imponerlas a la recurrente, por haber resultado vencida (conf. art. 36 C.P.C.C.T.).</p>
<p>II. Los honorarios</p>
<p>La regulaci&oacute;n de honorarios por la labor desarrollada en Alzada, deber&aacute; ser practicada conforme arts. 3, 15, 31 y cc. de la Ley 3641 y art. 33 ap. III CPCCT, sobre la base de primera instancia, que no ha sido cuestionada.</p>
<p>As&iacute; lo voto.</p>
<p>SOBRE LA MISMA CUESTI&Oacute;N, EL DR. MAR&Iacute;N DIJO:</p>
<p>Que adhiere por sus fundamentos, al voto precedente.</p>
<p>Con lo que se dio por terminado el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA N&deg;    .</p>
<p>Y VISTOS:</p>
<p>Por lo que resulta del acuerdo precedentemente celebrado, se</p>
<p>RESUELVE:</p>
<p>I. RECHAZAR el recurso de apelaci&oacute;n interpuesto por la parte demandada a fojas ciento cincuenta y seis barra ciento sesenta y dos y vuelta (fs. 156/162 y vta.).</p>
<p>II. IMPONER las costas a la recurrente.</p>
<p>III. REGULAR los honorarios profesionales del siguiente modo: Dr. Federico Lorenzo en la suma de PESOS CINCO MIL DOSCIENTOS ($ 5.200); Dr. Vicente Zavattieri en la suma de PESOS TRES MIL SEISCIENTOS CUARENTA ($ 3.640).</p>
<p>NOTIF&Iacute;QUESE por c&eacute;dula de oficio, a la Sra. Asesora de Menores en su despacho y oportunamente bajen.</p>
<p>De conformidad con lo dispuesto por el art. 141, inc. I, segundo p&aacute;rrafo, del C.P.C.C.T., Ley 9001, se hace constar que no firma la presente resoluci&oacute;n el Dr. Dar&iacute;o Fernando Bermejo, por encontrarse en uso de licencia.</p>
<p>Dr. Sebasti&aacute;n Mar&iacute;n - Dr. Ra&uacute;l A. Bonino</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
