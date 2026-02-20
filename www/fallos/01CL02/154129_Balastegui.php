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
<title>Balastegui</title>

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
	<div class="expediente">Balastegui, Andrea Alejandra vs. Descafeinados S.A. s. Despido</div>
	<div class="fecha">05/07/2018</div>
	<div class="tribunal">Segunda C&Aacute;mara del Trabajo - Mendoza </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 7570/18</span></p>	
			<div class="sumarios">
				<h4>Supuestos de injuria - Horario de trabajo. Jornada - Negativa del trabajador - Silencio del empleador - Despido indirecto - Cambio de horario de trabajo</h4>
				<p>El silencio patronal a la oposici&oacute;n expresa de la actora al cambio de horario de la jornada en que prestaba tareas, en tanto ello le provocaba graves inconvenientes personales, econ&oacute;micos y familiares, ya que de lunes a viernes cursaba en la Facultad de Ciencias M&eacute;dicas y, por el contrario, el mantenimiento de la modificaci&oacute;n unilateral de un elemento esencial del contrato, evidenci&oacute;, por parte de la principal, un incumplimiento de sus deberes y una intenci&oacute;n de no cesar en esos graves incumplimientos. As&iacute;, la denuncia del contrato de trabajo decidida por la actora, ante el silencio de su empleador result&oacute; leg&iacute;tima y por exclusiva responsabilidad de la accionada.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
	<p> <br><b>Texto de la Sentencia</b></p>
	<p>En la Ciudad de Mendoza, a los 05 d&iacute;as del mes de julio de 2018 (05/07/2018), se constituye en SALA UNIPERSONAL la Excma. C&aacute;mara Segunda del Trabajo resultando ministro preopinante el Dr. Jorge Guido Gabutti, con el objeto de dictar sentencia en los autos N&deg; 154129 carat.: "BALASTEGUI, ANDREA ALEJANDRA C/ DESCAFEINADOS S.A. P/DESPIDO", de los que, RESULTA:</p>
<p>A fs. 36/40 interpone demanda por intermedio de apoderada la Sra. Andrea Alejandra Balastegui, contra la firma Descafeinados S.A., a fin de obtener el cobro de $ 135.958,47; o lo que en m&aacute;s o en menos resulte de las pruebas, con m&aacute;s costas e intereses legales hasta el efectivo pago. Relata que la actora comenz&oacute; a trabajar para la demandada el 07/02/2011, como mozo de personal, con una jornada de cuatro horas diarias, hasta el 04/05/2012 en que se produce la ruptura del v&iacute;nculo. Se&ntilde;ala que la actora trabaj&oacute; desde el a&ntilde;o 2011 hasta diciembre de 2013 para la raz&oacute;n social FAMA S.A., y posteriormente para Descafeinados, que siempre se trat&oacute; de la misma empresa, cumpliendo correctamente con sus deberes. Que habi&eacute;ndose informado en Anses que no se hab&iacute;an depositado sus aportes y teniendo en cuenta que ni su categor&iacute;a ni el sueldo percibido era el que correspond&iacute;a de acuerdo al CCT aplicable nro. 389/04, en tanto estaba registrada como ayudante de cocina, que no condec&iacute;a con sus funciones; remiti&oacute; TCL, intimando a la demandada a entregar recibos de sueldos en las condiciones all&iacute; expuestas y al pago de las diferencias salariales existentes y dem&aacute;s rubros adeudados; y en el mismo plazo a acreditar el ingreso de los aportes correspondientes a todo el tiempo trabajado, bajo apercibimiento de considerarse despedida. Afirma que remiti&oacute; copia a la AFIP. Precisa que el 01/04/2015, se le informa verbalmente el cambio de horarios de prestaci&oacute;n de servicios, gener&aacute;ndole graves inconvenientes, ya que la empleadora conoc&iacute;a que la actora cursaba una carrera universitaria por las tardes; en virtud de lo cual remiti&oacute; un nuevo TCL de fecha 10/04/2012 intimando en dos d&iacute;as a dejar sin efecto los cambios efectuados, que modificaban las condiciones laborales, bajo apercibimiento de conisderarse despedida. Que no teniendo respuesta a dicho telegrama, el 04/05/2015 la actora remiti&oacute; una nueva comunicaci&oacute;n, mediante la cual expres&oacute; que ante el silencio a su requerimiento y la negativa de contemplar su situaci&oacute;n personal se consideraba despedida; y tambi&eacute;n que ante el vencimiento del plazo otorgado en el telegrama anterior sin haberse efectuado los aportes correspondientes, tambi&eacute;n se consideraba despedida, intimando al pago de rubros salariales e indemnizatorios. Que en fecha 06/05/2015 la empleadora contesta mediante CD rechazando el TCL del 04/05/2015 negando haber guardado silencio y afirmando haber respondido los requerimientos. Aclara que oportunamente, y en varias oportunidades inform&oacute; a la empleadora respecto de sus domicilios; por lo que que mediante TCL rechaz&oacute; la CD de la demandada, negando adem&aacute;s ausencias injustificadas. Que habiendo transcurridos m&aacute;s de treinta d&iacute;as desde la exitinci&oacute;n laboral, tambi&eacute;n intim&oacute; mediante TCL la entrega del certificado de trabajo prescripto por el art. 80 LCT. Funda en derecho. Practica liquidaci&oacute;n. Ofrece pruebas.</p>
<p>A fs. 53/54, comparece por intermedio de apoderado y contesta demanda la firma Descafeinado S.A. Desconoce de manera general y particular, los hechos invocados en la demanda. Relata que la actora comenz&oacute; a trabajar para la demandada el 07/02/2011, en la funci&oacute;n de ayudante de concina, con una jornada laboral de cuatro horas, seg&uacute;n las necesidades de la empresa y la distribuci&oacute;n de turnos entre sus compa&ntilde;eros. Que cumpli&oacute; con dicha funci&oacute;n durante toda la relaci&oacute;n laboral, hasta que en el &uacute;ltimo a&ntilde;o y a prueba comenz&oacute; a desempe&ntilde;arse como moza en el sal&oacute;n de atenci&oacute;n al p&uacute;blico. Destaca que la relaci&oacute;n se desarroll&oacute; normalmente y con cordialidad, en un ambiente laboral agradable, siendo habituales los cambios de turnos, muchas veces acordados con los mismos empleados, con anuencia del respectivo encargado. Que para fecha 20 de marzo la actora solicita dos d&iacute;as por razones particulares, sin informar que era para cambio de domicilio, ni comunica en forma fehaciente el nuevo domicilio, al punto que a los pocos d&iacute;as solicita permiso para ausentarse de la provincia para visitar a su madre enferma, dejando entrever la posibilidad de dejar su trabajo en forma definitiva por dicha raz&oacute;n. Que adem&aacute;s de ello, solidariamente se decide concederle vacaciones fuera de programaci&oacute;n desde el 12/04 hasta el 25/04/2015, a fin de justificarle sus ausencias. Alega que con notable mala fe la actora comenz&oacute; a preparar motivos para proceder con un despido indirecto, enviando telegramas, que fueron respondidos al domicilio original ya que no comunic&oacute; el cambio de domicilio. Que mediante carta documento del 04/05/2015 su mandante le remiti&oacute; carta documento, en t&eacute;rminos que transcribe, rechazando la comunicaci&oacute;n del despido indirecto y negando silencio a sus emplazamientos, afirmando que la misma nunca comunic&oacute; cambio de domicilio, y afirmando ausencias injustificadas constitutivas de abandono de trabajo; por lo que ante su conducta de mala fe se le comunica despido con justa causa. Funda en derecho. Ofrece pruebas.</p>
<p>A fs. 57/58 la actora responde el traslado conferido y solicita sustanciaci&oacute;n y la admisi&oacute;n de pruebas; lo cual es resuelto mediante auto que obra a fs. 64.</p>
<p>A fs. 90/93 corre agregada la pericial contable.</p>
<p>A fs. 102 se fija fecha de audiencia de vista de causa, la que tuvo lugar a fs. 103, compareciendo la parte actora, desistiendo de la absoluci&oacute;n de posiciones de la demandada y de las testimoniales ofrecidas; tom&aacute;ndose la absoluci&oacute;n de posiciones de la actora; y manifestando su conformidad para que se dicte sentencia con los elementos probatorios arrimados a la causa, produciendo sus alegatos, llam&aacute;ndose los autos para sentencia (fs. 103).</p>
<p>De conformidad con lo dispuesto en el art. 69 del CPL el tribunal se plantea las siguientes cuestiones a resolver:</p>
<p>PRIMERA CUESTI&Oacute;N: Existencia de la relaci&oacute;n laboral?</p>
<p>SEGUNDA CUESTI&Oacute;N: Procedencia de los rubros reclamados?</p>
<p>TERCERA CUESTI&Oacute;N: Costas?</p>
<p>A LA PRIMERA CUESTI&Oacute;N EL DR. JORGE GUIDO GABUTTI DIJO:</p>
<p>I) En lo que respecta al v&iacute;nculo laboral alegado por la actora esta primera cuesti&oacute;n debe ser contestada afirmativamente, en tanto surge debidamente acreditado con los recibos de sueldo incorporados, y que no fueron cuestionados en legal forma (art. 183 CPC - 108 CPL), seg&uacute;n obra a fs. 11/34 y del texto de las misivas que mutuamente se cursaron de manera previa al inicio de la causa; pero fundamentalmente porque tal vinculaci&oacute;n fue expresamente reconocida por la demandada en su responde (art 168 ap. I del CPC y art 108 del CPL); quien se limit&oacute; solamente a controvertir la categor&iacute;a profesional pretendida por la actora, y la causa de extinci&oacute;n del contrato de trabajo; por lo que se concluye que el v&iacute;nculo alegado encuadra en lo normado por los arts. 21, 22, 23 y concordantes de la LCT, debiendo tenerse por cumplido lo dispuesto en el art 45 "in-fine" del CPL. AS&Iacute; VOTO.</p>
<p>A LA SEGUNDA CUESTI&Oacute;N EL DR. JORGE GUIDO GABUTTI DIJO:</p>
<p>I) De las distintas versiones de los hechos que cada una de las partes expuso en sus respectivas presentaciones de demanda y contestaci&oacute;n, resulta controvertido y por ende materia de la litis a resolver, la categor&iacute;a real de la actora, y la causa del distracto laboral.</p>
<p>a.- Reiteradamente, este Tribunal ha sostenido que el contrato de trabajo es un contrato realidad, lo cual significa que ante una cuesti&oacute;n controvertida debe primar lo que en realidad sucedi&oacute; en los hechos a las constancias formales que el empleador est&aacute; obligado legalmente a implementar; las que, en un principio, no gozan de verosimilitud por ser instrumentadas unilateralmente.</p>
<p>Efectivamente, la actora sostuvo en su demanda haberse desempe&ntilde;ado como moza de sal&oacute;n, no obstante, existiendo en autos constancias registrales, de una categor&iacute;a convencional distinta (ayudante de cocina) en los recibos de sueldo que le fueron entregados, la carga probatoria para desvirtuar tales asientos le correspond&iacute;a a la parte actora.</p>
<p>Al respecto, la testigo Romina Macarena Flores, quien sostuvo haber sido compa&ntilde;era de trabajo de la actora en el establecimiento de la demandada (Caf&eacute; Mart&iacute;nez), dijo que la ve&iacute;a cuando &eacute;sta finalizaba su turno y ella iniciaba el suyo, afirmando conocer que la misma realizaba tareas de moza, en horario de ma&ntilde;ana. Que dicha versi&oacute;n de los hechos tambi&eacute;n fue confirmada por la testigo Silvia Carolina Pastrana, quien dijo conocer a la actora, del caf&eacute; Mart&iacute;nez, donde ella era encargada del turno tarde, expesando que aqu&eacute;lla trabajaba de moza en el horario de ma&ntilde;ana.</p>
<p>De tal manera la coincidencia de tales testimonios que vieron a la actora prestando servicios en las funciones de moza, en horario de ma&ntilde;ana, en contradicci&oacute;n con la categor&iacute;a que fuera registrada de "ayudante de cocina" con la que fuera registrada en los recibos de haberes y Libro Especial del art. 52 LCT; resultan convincentes, al haber dado suficiente raz&oacute;n de sus dichos y no haber sido cuestionados por la demandada; como para desvirtuar las constancias registrales plasmadas, en cuanto a la categor&iacute;a convencional en discusi&oacute;n, debiendo tenerse por cierto la afirmada por la actora en su demanda de "moza".</p>
<p>b. En cuanto a la oportunidad y causa que motiv&oacute; el distracto, como en relaci&oacute;n a su procedencia y legitimidad; de las misivas que ambas partes se cursaron previamente al inicio de la causa, resulta que la rescisi&oacute;n contractual oper&oacute; a partir del TCL remitido por la actora en fecha 04/05/2015; en tanto que si bien la accionada invoca haber remitido carta documento comunicando despido con causa a la trabajadora, con fundamento en abandono de trabajo, la misma fue remitida en respuesta a &eacute;sta &uacute;ltima, en fecha 14/05/2015, seg&uacute;n surge de sus t&eacute;rminos; habiendo ya reiteradamente dicho quien suscribe, que la denuncia del contrato de trabajo es un acto unilateral y recepticio que tiene plenos efectos a partir de que su comunicaci&oacute;n entr&oacute; en la esfera de conocimiento del destinatario; lo que en el caso de autos ocurri&oacute; con la epistolar de la actora fechada 04/05/2015, anterior a la remitida por la demandada, con el mismo fin de dar por extinguida la relaci&oacute;n laboral.</p>
<p>Entrando al an&aacute;lisis de la legitimidad de la denuncia del contrato de trabajo decidido por la dependendiente, conviene realizar una breve rese&ntilde;a del intercambio epistolar previo al distracto:</p>
<p>- Con fecha 02/03/2015 la actora intim&oacute; a la demandada, en treinta d&iacute;as a regularizar la relaci&oacute;n laboral, haciendo entrega de recibos de haberes con fecha real de ingreso (07/02/2011), categor&iacute;a 3 mozo de personal y sueldo conforme CCT 389/04, bajo apercibimiento de considerarse despedida. Asimismo, emplaz&oacute; al pago de diferencias salariales y francos trabajados y a acreditar el pago de aportes correspondientes, tambi&eacute;n bajo el mismo apercibimiento (fs. 5).</p>
<p>- Con fecha 10/04/2015, invocando notificaci&oacute;n verbal de la empleadora de fecha 01/04/2015, de un cambio del horario originalmente fijado, caus&aacute;ndole ello graves inconvenientes personales, econ&oacute;micos y familiares, ya que de lunes a viernes cursaba en la Facultad de Ciencias M&eacute;dicas en horario de 14.30 a 18.45 hs., lo que era de conocimiento de la empresa, solicita que en dos d&iacute;as se dejen sin efecto los cambios dispuestos y se reitegren las anteriores condiciones de trabajo, bajo apercibimiento de considerarse despedida (fs. 7).</p>
<p>- Con fecha 04/05/2015 la actora comunica a la demandada que, ante el silencio observado frente el requerimiento anterior y la negativa a contemplar la situaci&oacute;n personal expuesta en el mismo, y habiendo transcurrido el plazo otorgado en emplazamiento de fecha 02/03/2015 sin que se acreditara el pago de los aportes correspondientes a toda la relaci&oacute;n laboral; se considera en situaci&oacute;n de despido indirecto (fs. 8).</p>
<p>- Con fecha 14/05/2015 la demandada responde rechazando el despido indirecto comunicado negando el silencio aludido, afirmando haber remitido respuesta a sus emplazamientos al domicilio declarado en la empresa por la trabajadora, sito el Almirante Brown 1914 de Godoy Cruz, negando por otra parte los incumplimientos denunciados (fs. 9).</p>
<p>Cabe destacar, en primer lugar, que si bien la demandada intenta en su defensa sostener que respondi&oacute; a los emplazamientos formulados previamente al distracto; no obra en autos constancia alguna de ello, por lo que el silencio afirmado por la actora al considerarse despedida debe tenerse por probado.</p>
<p>Ahora bien, la misma funda su decisi&oacute;n de extinguir el contrato de trabajo en la falta de respuesta a la restituci&oacute;n de su horario fijado desde el inicio de la relaci&oacute;n laboral, modificado por la demandada, invocando un perjuicio respecto de ello, en tanto sostuvo cursar en horario de tarde en la Facultad de Ciencias M&eacute;dicas, como tambi&eacute;n de orden econ&oacute;micos y familiares. Tambi&eacute;n invoc&oacute; la omisi&oacute;n del pago de los aportes correspondientes por todo el periodo de la relaci&oacute;n laboral (TCL de fs. 8).</p>
<p>Debe notarse entonces, que la falta de respuesta de la demandada al concreto reclamo de la actora, teniendo la obligaci&oacute;n de responderle (art. 57 LCT), hace presumir que efectivamente existi&oacute; un incumplimiento contractual, que justific&oacute; el pedido de la misma tendiente a restituir su horario originalmente pactado y cumplido, y que efectivamente ese incumplimiento no fue corregido.</p>
<p>As&iacute; en doctrina se ha sostenido: "La LCT establece otra presunci&oacute;n iuris tantum a favor del trabajador en caso de silencio del empleador a un emplazamiento. Esa actitud configura un accionar contrario al principio de buena fe que debe prevalecer en el contrato de trabajo, a fin de evitar la incertidumbre del trabajador sobre las circunstancias de la relaci&oacute;n laboral...". (Derecho del Trabajo y la Seguridad Social - Julio Armano Grisol&iacute;a, Tomo I, p&aacute;g. 277).</p>
<p>En relaci&oacute;n a la modificaci&oacute;n del horario de trabajo y si el mismo resulta comprendido en la facultad del "ius variandi" que tiene el empleador, la doctrina ha sostenido que "... la alteraci&oacute;n en la pr&aacute;ctica no debe implicar una modificaci&oacute;n esencial de las condiciones de trabajo ni limitar el tiempo libre del trabajador que &eacute;ste puede utilizar para otra actividad o para el ocio, ni alterar sus condiciones de vida (por ejemplo, el almuerzo con su grupo familiar, horario de comida, vida en relaci&oacute;n, cuidado de un enfermo, etc.)... Solamente con su expreso consentimiento, y acreditando que el cambio responde a razones funcionales (por ejemplo, necesidades del ritmo de producci&oacute;n), ser&iacute;a v&aacute;lida la modificaci&oacute;n. El empleador, por ejemplo, podr&iacute;a ofrecer alguna compensaci&oacute;n econ&oacute;mica a fin de sanear el perjuicio ocasionado por la afectaci&oacute;n del tiempo libre, que el trabajador tendr&aacute; la libertad de aceptar o no..." (Julio Armando Grisol&iacute;a - Tratado de Derecho del Trabajo y la Seguridad Social, Thomsom Reuters L. L., T. II, p&aacute;g. 1711)</p>
<p>El autor citado, en el sentido expresado, cita jurisprudencia, seg&uacute;n la cual "... fuera del horario pactado originalmente, el trabajador es due&ntilde;o de disponer de su tiempo como mejor le convenga y, en consecuencia, todo cambio que el empleador introduzca en la jornada si no est&aacute; justificado para el cumplimiento de los fines de la empresa y adem&aacute;s causa un perjuicio al dependiente, constituye un ejercicio abusivo del ius variandi y lo autoriza a considerarse despedido" (sala 3&deg;, 9/12/2005, "Juarez, Carmen E. v. Limpiolux S.A."; op. cit. p&aacute;g. 1709).</p>
<p>De las constancias de autos, la demandada no justific&oacute; ni acredit&oacute; de manera alguna que la modificaci&oacute;n del horario de trabajo, que no resulta demostrado por su silencio al emplazamiento previo de la actora, sino tambi&eacute;n admitido en su defensa; respondiera a necesidad empresaria alguna; lo que claramente determina que la medida result&oacute; arbitraria y fuera de las facultades de modificaci&oacute;n contempladas en la ley.</p>
<p>De tal modo, "El silencio patronal a la oposici&oacute;n expresa de la actora al cambio de horario de la jornada en que prestaba tareas y, por el contrario, el mantenimiento de la modificaci&oacute;n unilateral de un elemento esencial del contrato evidencia, por parte de la principal, un incumplimiento de sus deberes (arts. 62, 63 y 66, LCT) y una intenci&oacute;n de no cesar en esos graves incumplimientos..." (op. cit., p&aacute;g. 1712).</p>
<p>De acuerdo con lo anteriormente expuesto no queda m&aacute;s que concluir que la denuncia del contrato de trabajo decidida por la actora, seg&uacute;n los t&eacute;minos expresados en su comunicaci&oacute;n analizados anteriormente result&oacute; leg&iacute;tima y por exclusiva responsabilidad de la accionada.</p>
<p>II) Resultando entonces justificado el despido indirecto concretado por la actora; se analiza la procedencia de los rubros reclamados, seg&uacute;n se detalla seguidamente.</p>
<p>a) De acuerdo al criterio expuesto, con las premisas determinadas precedentemente y antig&uuml;edad acreditada por la actora; prosperan los rubros reclamados en concepto de indemnizaci&oacute;n art. 245 LCT por $ 17.050,80; preaviso por $ 4.262,70, SAC sobre preaviso por $ 355,23, e integraci&oacute;n del mes de despido por $ 3.836,43; rubros calculados tomando como base la MRMNH que resulta del recibo de febrero 2015, tambi&eacute;n corroborado por la pericia contable a fs. 90 y siguientes; por la suma de $ 4.262,70.</p>
<p>b) No habi&eacute;ndose acreditado su pago por ning&uacute;n medio, tambi&eacute;n corresponde el pago de los rubros reclamados en conceptos de salarios adeudados de abril 2015, por $ 4.262,70; SAC 1&deg; sem. 2015: $ 1.468,26; vacaciones proporcionales 2015: $ 994,63; rubros que en su conjunto suman $ 6.725,59.</p>
<p>c) El p&aacute;rrafo agregado al art 80 LCT por el art 45 de la ley N&deg; 25345 genera la posibilidad de que el trabajador se haga acreedor de una indemnizaci&oacute;n especial cuando, intimado formalmente el empleador a entregar el certificado de trabajo, no cumpliere en el plazo de dos d&iacute;as.</p>
<p>Esta indemnizaci&oacute;n requiere un presupuesto de hecho, consistente en la omisi&oacute;n patronal de entregar dicha documentaci&oacute;n (constancia o certificado) y un requisito formal, cual es la intimaci&oacute;n al empleador respetando los plazos que surgen del texto legal y del dec 146/2001.</p>
<p>Puntualmente la indemnizaci&oacute;n es debida si el empleador no entrega los certificados vencido el plazo de dos d&iacute;as h&aacute;biles siguientes a la recepci&oacute;n de la intimaci&oacute;n que debe cursarle el trabajador una vez transcurrido los treinta d&iacute;as de extinguida la relaci&oacute;n.</p>
<p>En el caso de autos, conforme TCL agregado a fs. 10, la actora emplaz&oacute; en t&eacute;rmino, transcurrido 30 d&iacute;as en exceso de la extinci&oacute;n del v&iacute;nculo, a la entrega de certificaci&oacute;n de servicios y remuneraciones, dando cumplimiento al requisito formal exigido por la normativa, sin que la demandada haya hecho entrega de la documentaci&oacute;n; ni acreditado el ingreso de los aportes y contribuciones a la Seguridad Social, seg&uacute;n surge de informe de AFIP de fs. 73/79. Por lo que la indemnizaci&oacute;n prevista en el art. 80 LCT procede por la suma de $ 12.788,10.</p>
<p>d) Asimismo resulta ajustado a derecho la procedencia de la sanci&oacute;n indemnizatoria prevista en el art. 2 de la Ley 25323. Qued&oacute; verificado en autos que, a la finalizaci&oacute;n del contrato de trabajo, la actora emplaz&oacute; a la accionada a abonar la liquidaci&oacute;n final emergente de la extinci&oacute;n laboral, seg&uacute;n surge de telegrama de fs. 8 cuya recepci&oacute;n no fue desconocida por la demandada. Habiendo quedado acreditado que tales rubros no fueron &iacute;ntegramente abonados la obligaci&oacute;n no result&oacute; cancelada; por lo que teniendo en cuenta que la finalidad de la norma procura el pago completo de los rubros indemnizatorios evitando que el trabajador recurra a un proceso judicial para obtener los mismos; la conducta incumplidora de la demandada, verificada en autos, justifica suficientemente la aplicaci&oacute;n de la sanci&oacute;n indemnizatoria, habi&eacute;ndose verificado el requisito formal de la previa constituci&oacute;n en mora seg&uacute;n se afirm&oacute; ut supra. Por tanto el rubro procede por la suma de $ 10.834,36.</p>
<p>e) En relaci&oacute;n a la sanci&oacute;n indemnizatoria prevista en el art. 10 de la Ley 24013, la norma en cuesti&oacute;n est&aacute; destinada a corregir la irregular situaci&oacute;n producto de consignarse "... en la documentaci&oacute;n laboral una remuneraci&oacute;n menor que la percibida por el trabajador..."; en cuyo caso el empleador le "... abonar&aacute; a &eacute;ste una indemnizaci&oacute;n equivalente a la cuarta parte del importe de las remuneraciones devengadas y no registradas, debidamente reajustadas desde la fecha en que comenz&oacute; a consignarse indebidamente el monto de la remuneraci&oacute;n".</p>
<p>En primer, de las constancias del expediente no resulta que la remuneraci&oacute;n consignada en la documentaci&oacute;n laboral resultare menor que la percibida por la trabajadora, en tanto la misma se vali&oacute; del monto de dichos haberes registrados para el c&aacute;lculo de su liquidaci&oacute;n; conforme al recibo de febrero de 2015 (fs. 11); y tampoco la misma demostr&oacute; haber percibido una remuneraci&oacute;n mayor a &eacute;sta.</p>
<p>Por otra parte, el art. 11 Ley 24013 dispone como condici&oacute;n de procedencia de la multa en trato, como de las previstas en los arts. 8 y 9, que prev&eacute;n supuestos distintos. "... Las indemnizaciones previstas en los art&iacute;culos 8&deg;, 9&deg; y 10 proceder&aacute;n cuando el trabajador o la asociaci&oacute;n sindical que lo representen cumplimente en forma fehaciente las siguientes acciones: ... a. intime al empleador a fin de que proceda a la inscripci&oacute;n, establezca la fecha real de ingreso o el verdadero monto de las remuneraciones, y b. proceda de inmediato y, en todo caso, no despu&eacute;s de las 24 horas h&aacute;biles siguientes, a remitir a la Administraci&oacute;n Federal de Ingresos P&uacute;blicos copia del requerimiento previsto en el inciso anterior... Con la intimaci&oacute;n el trabajador deber&aacute; indicar la real fecha de ingreso y las circunstancias ver&iacute;dicas que permitan calificar a la inscripci&oacute;n como defectuosa".</p>
<p>No se observa del emplazamiento remitido por la actora (fs. 5) que la misma indicara las circunstancias ver&iacute;dicas que permitieran calificar la inscripci&oacute;n de defectuosa, en tanto si bien se comprob&oacute; que cumpli&oacute; con una categor&iacute;a profesional distinta, no denunci&oacute; el monto de la remuneraci&oacute;n que pretend&iacute;a como devengada, y significativamente tampoco reclam&oacute; diferencias salariales, no cuestionando tampoco la extensi&oacute;n de la jornada cumplida y la remuneraci&oacute;n percibida en proporci&oacute;n con el tiempo efectivamente trabajado.</p>
<p>Todo ello impide afirmar o tener por probado que la registraci&oacute;n de la actora resultara deficiente por haberse consignado una remuneraci&oacute;n inferior a la devengada, supuesto de hecho que la norma pretende corregir; todo lo cual impide el progreso del rubro, por la suma reclamada de $ 54.340,50.</p>
<p>Adem&aacute;s de ello, retiradamente el Tribunal ha sostenido que trat&aacute;ndose las multas en cuesti&oacute;n de sanciones indemnizatorias, su aplicaci&oacute;n merece un criterio restrictivo a trav&eacute;s del cual corresponde corroborar con toda precisi&oacute;n el cumplimiento de todos los requisitos de su procedencia, lo que no se encuentra verificado en autos.</p>
<p>f) Igual suerte corre el reclamo por la multa contemplada por el art. 15 de la Ley 24013 reclamada en autos. La mencionada norma dispone: "Si el empleador despidiere sin causa justificada al trabajador dentro de los dos a&ntilde;os desde que se le hubiere cursado de modo justificado la intimaci&oacute;n prevista en el art&iacute;culo 11, el trabajador despedido tendr&aacute; derecho a percibir el doble de las indemnizaciones que le hubieren correspondido como consecuencia del despido. Si el empleador otorgare efectivamente el preaviso, su plazo tambi&eacute;n se duplicar&aacute;... La duplicaci&oacute;n de las indemnizaciones tendr&aacute; igualmente lugar cuando fuere el trabajador el que hiciere denuncia del contrato de trabajo fundado en justa causa, salvo que la causa invocada no tuviera vinculaci&oacute;n con las previstas en los art&iacute;culos 8, 9 y 10, y que el empleador acreditare de modo fehaciente que su conducta no ha tenido por objeto inducir al trabajador a colocarse en situaci&oacute;n de despido".</p>
<p>Al respecto, por un lado el emplazamiento formulado por la actora (fs. 5), como se dijo anteriormente no consign&oacute; de manera precisa los aspectos de la registraci&oacute;n laboral que pretend&iacute;a resultaran corregidas, lo que ya de por s&iacute; impede la procedencia de la multa.</p>
<p>Pero por otra parte, el despido indirecto del trabajador, respondi&oacute; a una causa totalmente distinta a la defectuosa registraci&oacute;n invocada, fund&aacute;ndose en cambio arbitrario de horario de trabajo; lo cual tambi&eacute;n descarta que ello tuviera como causa el emplazamiento del trabajador, que vale recalcar no result&oacute; suficientemente claro en su intenci&oacute;n de modificar la registraci&oacute;n de la relaci&oacute;n laboral.</p>
<p>Por lo expuesto el rubro se rechaza por la suma de $ 25.820,62.</p>
<p>De acuerdo con todo lo expuesto la demanda prospera por la suma de PESOS CINCUENTA Y CINCO MIL OCHOCIENTOS CINCUENTA Y TRES CON 21/100 ($ 55.853,21), suma la que deber&aacute;n sum&aacute;rsele sus intereses desde que la misma resulta adeudada y hasta su efectivo pago.</p>
<p>III) En cuanto a la tasa de interes aplicable, a partir del fallo dictado por el Superior Tribunal de Justicia de Mendoza en autos CUIJ N&deg; 13-00844567-7/1 caratulada: "GALENO A.R.T. S.A. EN J&deg; N&deg; 26.349 "CRUZ, PEDRO JUAN C/ MAPFRE A.R.T. S.A. P/ ACCIDENTE" S/ RECURSO EXT. DE CASACION."(15/05/17), con los votos de los Dres. Palermo y Adaro, con similares argumentos a los que me remito brevitatis causa, se inclin&oacute; por la aplicaci&oacute;n de la tasa para pr&eacute;stamos de libre destino a 36 meses del B.N.A.</p>
<p>No obstante, en fecha 30 de octubre de 2017, Nuestro Superior Tribunal, en fallo plenario dictado en autos 28144 - "CITIBANK N.A. EN J: 28144 "LENCINAS, MARIANO C/ CITIBANK N.A. P/ DESPIDO" P/ REC. EXT. DE INCONSTIT-CASACI&Oacute;N", determin&oacute; modificar la doctrina fijada por ese Alto Tribnal en el Plenario "Aguirre" sobre intereses moratorios para litigios tramitados en la Provincia en los casos en que no exista tasa prevista por convenci&oacute;n o ley especial; disponiendo que corresponde aplicar la tasa para la l&iacute;nea de pr&eacute;stamos personales del banco de la Naci&oacute;n Argentina, denominados "Libre Destino" a 36 meses, a partir del dictado del referido plenario.</p>
<p>Tambi&eacute;n en este aspecto del litigio, cabe reiterar que teniendo en cuenta la obligatoriedad y uniformidad de la jurisprudencia emanada del Superior Tribunal (art. 149 CPC en conc art. 108 CPL), sin perjuicio de los argumentos y criterio reiterado de este Tribunal, a partir del fallo de esta C&aacute;mara "Olgu&iacute;n...", en el sentido de expedirse por la aplicaci&oacute;n de los intereses mencionados; fundado en estrictas razones de econom&iacute;a procesal, propicio aplicar a partir del presente caso la doctrina sentada por la SCJM en el fallo plenario antes mencionado; de modo tal que los intereses deber&aacute;n ser calculados desde la fecha de la mora, seg&uacute;n la tasa fijada por el plenario "Aguirre" (tasa activa) hasta el 30/10/2017; y a partir de all&iacute; la tasa fijada en el reciente pronunciamiento que se corresponde con la denominada de "Libre Destino" a 36 meses que informa el Banco de la Naci&oacute;n Argentina.</p>
<p>No obstante ello, esta &uacute;ltima tasa ser&aacute; de aplicaci&oacute;n, en virtud de la reciente sanci&oacute;n de la Ley Provincial nro. 9041, hasta la fecha de su vigencia (fecha de su publicaci&oacute;n 02/01/2018 - art. 4&deg;) y a partir de all&iacute; "... una tasa de interes moratorio equivalente a la evoluci&oacute;n de la serie de la Unidad de Valor Adquisitivo (U.V.A.) que publica el Banco Central de la Rep&uacute;blica Argentina (B.C.R.A.)..."; sin que en el caso de autos se adviertan circunstancias especiales que permitan reconocer un inter&eacute;s adicional como tambi&eacute;n prev&eacute; la norma.</p>
<p>En consecuencia, las operaciones antes fijadas se traducen en los siguientes c&aacute;lculos:</p>
<p>1. Tasa activa desde la mora (04/05/2015) y hasta el 30/10/2017 = $ 55.853,21 * 67,28 % = $ 37.578,03.</p>
<p>2. Tasa para pr&eacute;stamos libre disponibilidad a 36 meses desde el 31/10/2017 al 01/01/2018 = $ 55.853,21 * 5,43 % = $ 3.032,82.</p>
<p>3. U.V.A. dispuesto por la Ley 9041, desde el 02/01/2018 (21,15) a la fecha (24,40), el capital recompuesto, resulta por la suma de $ 64.398,75 ($ 55.853,21 * 1,153).</p>
<p>De tal modo sumando a esta &uacute;ltima suma, la resultante de los intereses anteriormente calculados, la demanda resulta admitida por un monto de PESOS CIENTO CINCO MIL NUEVE CON SESENTA CENTAVOS ($ 105.009,60), suma por la que en definitiva prospera la demanda a la fecha de la presente resoluci&oacute;n, por los conceptos emergentes de la extinci&oacute;n laboral. En caso de falta de pago en el t&eacute;rmino que se concede, corresponde se actualice el capital de condena con el &iacute;ndice U.V.A. hasta su efectivo pago, con m&aacute;s el 5 % anual desde la fecha de la sentencia (art. 1, Ley 9041). AS&Iacute; VOTO.</p>
<p>A LA TERCERA CUESTI&Oacute;N EL DR. JORGE GUIDO GABUTTI DIJO:</p>
<p>En consideraci&oacute;n con el principio chiovendano de la derrota las costas deber&aacute;n ser soportadas por la demandada en lo que prospera la demanda, por resultar vencida, y por la actora en cuanto la misma resulta rechazada. (art. 31 CPL y 36 CPC).</p>
<p>Que al solo efecto regulatorio, y aplicando la tasa de inter&eacute;s correspondiente (tasa activa: 84,94 %), la demanda se rechaza por la suma de PESOS CIENTO CUARENTA Y OCHO MIL DOSCIENTOS CUARENTA Y NUEVE CON NOVENTA Y SIETE CENTAVOS ($ 148.249,97). AS&Iacute; VOTO.</p>
<p>Con lo que se dio por terminado el acto, pas&aacute;ndose a dictar sentencia que a continuaci&oacute;n se inserta:</p>
<p>Y VISTOS:</p>
<p>Los fundamentos que anteceden, el Tribunal en Sala Unipersonal,</p>
<p>RESUELVE:</p>
<p>I) Hacer lugar parcialmente a la demanda, condenando a "DESCAFEINADO S.A.", a pagar a la actora la Sra. ANDREA ALEJANDRA BALASTEGUI, la suma de PESOS CIENTO CINCO MIL NUEVE CON SESENTA CENTAVOS ($ 105.009,60), calculada a la fecha de la presente sentencia, dentro de plazo de CINCO DIAS de notificada la misma; sin perjuicio de los ajustes e intereses que correspondan para el caso de incumplimiento, hasta su efectivo pago.</p>
<p>II) Imponer las costas a la parte demandada, por resultar vencida, en cuanto la demanda prospera, y a la actora en cuanto a los rubros que resultaron rechazados, en la medida de lo dispuesto en la segunda cuesti&oacute;n (art 31 del CPL).</p>
<p>III) Regular los honorarios profesionales, por su efectiva labor profesional desarrollada en autos, en cuanto prospera la demanda, del siguiente modo: Dr. Gisela Mayorga Oberti: $ 6.300,58; Dr. Alfredo Mart&iacute;n Affronti: $ 12.601,15; Dr. Carlos Magnani: $ 4.410,40. Y al perito contador actuante, Cont. Laura Beatriz Odorico, la suma de $ 4.200,38; teniendo en cuenta el m&eacute;rito de la labor desplegada, su incidencia en la resoluci&oacute;n de la causa y relaci&oacute;n con los honorarios de los letrados. Regular los honorarios profesionales, por su efectiva labor profesional desarrollada en autos, en cuanto la demanda resulta rechazada, del siguiente modo: Dr. Gisela Mayorga Oberti: $ 6.226,50; Dr. Alfredo Mart&iacute;n Affronti: $ 12.453,00; Dr. Carlos Magnani: $ 8.895,00. Y al perito contador actuante, Cont. Laura Beatriz Odorico, la suma de $ 5.930,00; teniendo en cuenta el m&eacute;rito de la labor desplegada, su incidencia en la resoluci&oacute;n de la causa y relaci&oacute;n con los honorarios de los letrados. (arts. 2, 3, 4, 31 y conc. Ley 3641, s.t.o. Dec. Ley 1304/75).</p>
<p>IV) Emplazar a la parte demandada en TREINTA DIAS, para que abone en autos la suma de $ 3.150,29, en concepto de TASA DE JUSTICIA, y en DIEZ DIAS, para que abone la suma de $ 2.100,19 en concepto de APORTES DE LA LEY 5059; a la actora en DIEZ D&Iacute;AS para que abone la suma de $ 2.965,00 en concepto de APORTES DE LA LEY 5059, y a los profesionales actuantes la suma de $ 379,88 en concepto de DERECHO FIJO (Ley 4976 y su Regl.) debiendo en todos los casos acompa&ntilde;ar los comprobantes respectivos, todo, bajo apercibimiento de ley.</p>
<p>V) Firme y ejecutoriada la presente resoluci&oacute;n, emplazase a las partes en DIEZ D&Iacute;AS a retirar la documentaci&oacute;n original acompa&ntilde;ada, bajo apercibimiento de proceder a su archivo por Secretar&iacute;a.</p>
<p>NOTIFIQUESE A LA ADMINISTRACION FEDERAL DE INGRESOS PUBLICOS (A.F.I.P.); A.T.M. DE LA PROVINCIA, A LA CAJA FORENSE Y COLEGIOS DE ABOGADOS.</p>
<p>REGISTRESE, NOTIFIQUESE Y CUMPLASE.</p>
<p>DR. JORGE GUIDO GABUTTI.</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">


</script>

</body>
</html>
