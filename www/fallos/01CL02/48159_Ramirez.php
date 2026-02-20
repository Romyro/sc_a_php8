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
<title>Ramirez</title>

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
	<div class="expediente">Ram&iacute;rez, Pablo Gabriel vs. Rodr&iacute;guez, Eugenio Santiago s. Despido</div>
	<div class="fecha">28/06/2018</div>
	<div class="tribunal">Segunda C&Aacute;mara del Trabajo -  Mendoza </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 8248/18</span></p>	
			<div class="sumarios">
				<h4>Intimaciones por falta de registro total o parcial del contrato de trabajo - Plazo insuficiente - Improcedencia</h4>
				<p>Asiste raz&oacute;n a la demandada cuando afirma que dio respuesta adecuada a la intimaci&oacute;n cursada por el actor en los t&eacute;rminos del art. 11, Ley 24013, aduciendo que se reservaba los 30 d&iacute;as para evacuar el requerimiento en los t&eacute;rminos de la normativa antes mencionada, habida cuenta que el requirente estaba reduciendo ese plazo a 48 horas. Ese modo de proceder en la misma notificaci&oacute;n a emplazar en forma de ley y luego pretender que el empleador responda en 48 horas, parece una emboscada jur&iacute;dica, para quien debe fijar su derecho. Lo expuesto no importa desconocer la correcta medida disolutoria fundada en la negativa de la relaci&oacute;n laboral, s&oacute;lo implica una falencia en el emplazamiento al empleador en los t&eacute;rminos del art. 11, Ley 24013, que conlleva a la improcedencia de las multas previstas por los arts. 8 y 15, Ley 24013.</p>
				
				<h4>Certificado de trabajo - Trabajo no registrado - Procedencia</h4>
				<p>En la sentencia &quot;Gonz&aacute;lez Myriam vs. Richardi Fazio y Menegazzo S.R.L. y otros&quot; la Suprema Corte de Mendoza confirm&oacute; un fallo de este Tribunal (con anterior integraci&oacute;n) por el que se rechazaba la multa atendiendo a la extemporaneidad del reclamo telegr&aacute;fico (la norma reglamentaria exige un plazo de treinta d&iacute;as desde la disoluci&oacute;n del v&iacute;nculo para habilitar la intimaci&oacute;n - art. 3, Decreto 146/2001). En ese precedente la Corte de la Provincia, con voto del Dr. Llorente, agreg&oacute; que la finalidad de la reforma de la Ley 25345 al art. 80, LCT es &quot;castigar al empleador incumplidor&quot; y no adicionar una reparaci&oacute;n o indemnizaci&oacute;n al trabajador. De lo que deriva la improcedencia en los casos en que el trabajador debe desenmascarar el fraude luego de un juicio laboral, aclarando que en todo caso lo que vale es emplazar al demandado vencido (empleador desenmascarado) a entregar el certificado de trabajo. Cabe agregar, de mi parte, que el obiter dictum de ese fallo refiere a un caso de fraude por intermediaci&oacute;n, imbricado en la cuesti&oacute;n sobre la solidaridad de una obligaci&oacute;n de hacer m&aacute;s que en la obligaci&oacute;n de ingresar aportes a la seguridad social. T&eacute;ngase en consideraci&oacute;n que en ese caso la trabajadora estaba registrada, pero bajo una empleadora distinta, por lo que mal pod&iacute;a predicar la falta de aportes como justificativo de la indemnizaci&oacute;n del art. 80 LCT. No obstante, luego de algunos precedentes sobre el tema, en la sentencia de la Corte de Mendoza &quot;P&eacute;rez, Paola vs. Semiz, Roberto&quot;, se igual&oacute; la situaci&oacute;n del trabajo en negro a la del trabajo con intermediaci&oacute;n fraudulenta. Sin embargo, no puede predicarse lo mismo cuando la zona de aplicaci&oacute;n legal es clara, evidenciando una relaci&oacute;n directa entre reclamante y reclamado que genera las obligaciones de registro y pago, matizada &uacute;nicamente por la condici&oacute;n de clandestinidad laboral (trabajo en negro). La negativa anterior de la relaci&oacute;n laboral, como mera reacci&oacute;n ileg&iacute;tima al justo reclamo, no puede tener por consecuencia la clausura de la obligaci&oacute;n de presentar una certificaci&oacute;n documentada de haber registrado la relaci&oacute;n de trabajo y haber liquidado e ingresado la totalidad de los aportes y contribuciones, multas, intereses y dem&aacute;s accesorias. Para concluir, en los casos de contratos de trabajo en negro corresponde hacer aplicaci&oacute;n de la sanci&oacute;n prevista por el art. 80, LCT, texto seg&uacute;n Ley 25345, y en consecuencia condenar a la demandada, que no demostr&oacute; haber ingresado las liquidaciones y pagos de aportes por toda la relaci&oacute;n laboral, al pago de una indemnizaci&oacute;n al trabajador igual a tres remuneraciones calculadas seg&uacute;n la misma norma, dejando a salvo los casos excepcionales que justifiquen la negativa asumida.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

			
<div id="texto" class="datos">
	<p> <br><b>Fallo</b></p>
	<p>  En la Ciudad de Mendoza, a los 28 de Junio de 2018, se hace presente   en la Sala Unipersonal de esta Excma. SEGUNDA C&Aacute;MARA DEL TRABAJO -   PRIMERA CIRCUNSCRIPCI&Oacute;N DE MENDOZA, el Dr. Julio G&oacute;mez Orellano, con el   objeto de dictar sentencia definitiva en en el expediente con CUIJ N&deg;   13-01941009-3((010402-48159)), caratulado RAM&Iacute;REZ, PABLO GABRIEL C/   RODR&Iacute;GUEZ, EUGENIO SANTIAGO S/ Despido, de cuyas constancias RESULTA:</p>
<p>Que a fs. 19 comparece el Sr. Pablo Ram&iacute;rez representado por el Dr.   Fabricio Imparado e interpone demanda contra Eugenio Rodr&iacute;guez por $   144.528 derivados de la relaci&oacute;n laboral que dice que los vincul&oacute;.   Sostiene que empez&oacute; a trabajar para el demandado el 02 de abril de 2008,   en la panader&iacute;a Dos Espigas de Guaymall&eacute;n. Que trabajaba de lunes a   s&aacute;bados, que se apersonaba en la panader&iacute;a a las 7:30 horas y retiraba   los productos que le entregaba su empleador, carg&aacute;ndolos en una   camioneta furg&oacute;n tambi&eacute;n proporcionada por &eacute;l, adaptada para transporte   de panificados con estanter&iacute;as internas. Que de 8:00 a 14:00 horas   efectuaba el reparto en barrios y zonas cercanas al negocio, en un   recorrido determinado por Rodr&iacute;guez. Al finalizar el recorrido, devolv&iacute;a   el rodado y la mercader&iacute;a sobrante. Que trabajaba por $ 920 mensuales,   cobrando por semana. Que no estaba registrada la relaci&oacute;n. Que el 21 de   abril envi&oacute; telegrama emplazando a registrarlo. Adem&aacute;s de una serie de   emplazamientos que transcribe. Que copi&oacute; a AFIP. Que al no recibir   respuesta, en fecha 18 de junio de 2012 remiti&oacute; que "atento a la falta   de respuesta a mi misiva y falta de cumplimiento a las intimaciones y   requerimientos efectuados en la misma, sobre todo la falta de   cumplimiento a su obligaci&oacute;n de correcta registraci&oacute;n, teniendo en   cuenta que ello hace imposible la continuidad del v&iacute;nculo que nos   uniera, me considero gravemente injuriado y despedido por su exclusiva   culpa". A rengl&oacute;n seguido, practica varias intimaciones: en 48 horas al   pago de indemnizaciones, diferencias salariales, entrega del certificado   del art. 80 LCT, ingreso los importes a los organismos recaudadores y   acredite dep&oacute;sito. Que el 21 de junio de 2012 recibi&oacute; la primer misiva   de la contraria: "Mendoza 19 de junio de 2012. En referencia a   colacionado... rechazo por improcedente... Niego y desconozco   expresamente relaci&oacute;n laboral con usted, como asimismo niego y   desconozco tener obligaci&oacute;n a registrarlo en relaci&oacute;n de dependencia   para m&iacute; cuando en realidad con usted no tengo ning&uacute;n v&iacute;nculo personal ni   laboral. Niego y desconozco categor&iacute;a... Niego y desconozco que usted   haya laborado para panader&iacute;a "Dos Espigas". Niego y desconozco que   obligaci&oacute;n de pago..." La califica de extempor&aacute;nea. Al poco tiempo   recibe una nueva carta: "En respuesta a su colacionado... rechazo. El   emplazamiento por usted cursado fue en fecha 21 de abril de 2012 fue   contestado mediante CD... en fecha 3 de mayo de 2012 al domicilio por   usted consignado y fijado en calle 25 de mayo... misiva que fue devuelta   a mi parte bajo el concepto "cerrado/ausente"..." Reitera que es   extra&ntilde;o y extempor&aacute;neo. Relaciona la posibilidad de una err&oacute;nea entrega   con la culpa del demandado. En fecha 23 de agosto emplaza a entregar el   certificado de trabajo y constancias de ingresos al sistema de seguridad   social. Que resulta rechazado, igualmente. Pide los intereses del art.   275 LCT. Funda en derecho. Ofrece pruebas.</p>
<p>A fs. 39 se presenta el Dr. Pablo Lahun por el demandado y contesta   demanda. Solicita el rechazo. Dice que desconoce fecha de ingreso y que   recibiera &oacute;rdenes de su parte. Que laborara de lunes a s&aacute;bados de 8 a 14   horas. Que retirara y entregara los productos en un furg&oacute;n,   identificado como RYI 628. Que estuviera adaptado para el reparto. Que   repartiera productos de la panader&iacute;a Dos Espigas, por la zona. Que el   recorrido estuviera fijado por el Sr. Rodr&iacute;guez. Que hubiera cobrado lo   que dice. Niega adem&aacute;s, diversas afirmaciones que hacen al fondo. Dice   que el 21 de abril recibi&oacute; un emplazamiento del actor en t&eacute;rminos que   expresa, y que acusa un domicilio en el barrio Bombal Sur. Que su   mandante contesta el emplazamiento el 3 de mayo de 2012. Que el Correo   lo intent&oacute; notificar en fechas 4 y 7 de mayo, infructuosamente. Que el   actor denunci&oacute; su condici&oacute;n de "comerciante". Que las fotos acompa&ntilde;adas   denotan un "armado de escenario" y que no muestran al actor trabajando   activamente. Niega la condici&oacute;n de prueba de las mismas. Critica la   frase de trasnochado que se imputa al demandado. Impugna los rubros   reclamados. Ofrece pruebas.</p>
<p>Que a fs. 46 evacua traslado el actor. Dice que la queja sobre la   palabra "trasnochado" es exageradamente sacada de contexto. Que la   condici&oacute;n de "comerciante" obrante en el poder apud acta es incorrecta,   que lo que se quiso poner es "empleado de comercio". Discute las   impugnaciones a los rubros reclamados. Ofrece m&aacute;s pruebas.</p>
<p>A fs. 49 se dicta auto de sustanciaci&oacute;n.</p>
<p>Que a fs. 67 acompa&ntilde;a pericia contable la Cont. Mar&iacute;a Celeste Camp&oacute;o.</p>
<p>Que a fs. 71 es impugnada por el actor.</p>
<p>Que a fs. 77 evacua la impugnaci&oacute;n, la perito.</p>
<p>Que a fs. 88 se acompa&ntilde;a informe de dominio del veh&iacute;culo Traffic</p>
<p>Que a fs. 91 y ss. se adjunta informe del Correo.</p>
<p>Que a fs. 117 se deja constancia de la caducidad de pruebas de la demandada.</p>
<p>Que a fs. 120 se realiza la audiencia de vista de causa.</p>
<p>Queda en estado.-</p>
<p>CONSIDERANDO:</p>
<p>PRIMERA CUESTI&Oacute;N: Existencia de la relaci&oacute;n laboral</p>
<p>SEGUNDA CUESTI&Oacute;N: Procedencia del despido</p>
<p>TERCERA CUESTI&Oacute;N: Costas.</p>
<p>A LA PRIMERA CUESTI&Oacute;N EL DR. JULIO G&Oacute;MEZ ORELLANO DIJO:</p>
<p>Cobran importancia las fotograf&iacute;as adjuntadas con la demanda, ya que si   bien -coincido con el demandado- no tienen fecha ni firma, y   posiblemente hayan sido preconstituidas frente al conflicto, han sido   tomadas claramente en una camioneta cuyo dominio -seg&uacute;n informe de fs.   88- corresponde al demandado. Es verdad que el actor no aparece   "trabajando", en la medida que no est&aacute; realizando un reparto, pero s&iacute; lo   pone en circunstancias de lugar, ya que acreditan que &eacute;l se encuentra   en un furg&oacute;n de reparto de propiedad del demandado, y con carteler&iacute;a de   la panader&iacute;a "Dos Espigas". No resulta ocioso recordar que la   incorporaci&oacute;n a la empresa es el elemento esencial para determinar la   relaci&oacute;n laboral (art. 22 LCT).</p>
<p>Los testimonios confirmaron que el actor vend&iacute;a el pan movilizando la   mercader&iacute;a en la camioneta. La testigo Cornejo dijo haberlo conocido   unos cuatro a&ntilde;os cuando era panadero, hace unos diez a&ntilde;os. Relat&oacute; que el   Sr. Ram&iacute;rez ven&iacute;a al barrio COVIP en Villanueva, en una camioneta de la   panader&iacute;a "Dos Espigas" y le tra&iacute;a el pan, facturas y fideos, era   "panadero". Dice que iba al mediod&iacute;a todos los d&iacute;as. Que tocaba bocina y   ella sal&iacute;a. Refiere que eso fue en 2007 o 2008, mientras estuvo   embarazada, y record&oacute; que habr&aacute; durado unos cuatro o cinco a&ntilde;os. Dice   que al tiempo que &eacute;l dej&oacute; de venir, vino otro panadero, pero que dur&oacute;   poquito. Refiere que ella nunca fue a la panader&iacute;a "Dos Espigas", pero   recuerda que la camioneta ten&iacute;a el logo, que era una "Traffic". Dice que   le compraba toda la gente de la cuadra.</p>
<p>La testigo Sra. Vi&ntilde;a, record&oacute; tambi&eacute;n que le vend&iacute;a el pan de la   Panader&iacute;a "Dos Espigas", que ella era cliente. Que viv&iacute;a en la calle   Padre Manzano del Barrio COVIP. Que ella ha visto al Sr. Rodr&iacute;guez junto   al Sr. Ram&iacute;rez, ense&ntilde;&aacute;ndole c&oacute;mo deb&iacute;a hacer las ventas, dentro de la   camioneta blanca. Que a su casa llegaba a las 9 o 10 de la ma&ntilde;ana.   Record&oacute; que eso habr&aacute; sido hace unos cuatro o cinco a&ntilde;os. Dice que ella   fue una sola vez a la panader&iacute;a, que le encarg&oacute; a Pablo (por el actor)   un pan de s&aacute;ndwiches y que le dijo &eacute;l que deb&iacute;a ir a buscarlo a la   panader&iacute;a, as&iacute; que fue. Dijo que la panader&iacute;a queda por la calle   Avellaneda pero "no s&eacute; la calle exacta". Preguntada para que diga si   estaba el Sr. Rodr&iacute;guez, dijo que s&iacute;, que estaba &eacute;l, que es el due&ntilde;o.   Que es una panader&iacute;a "grandecita". Relat&oacute; que Ram&iacute;rez ven&iacute;a a traer el   pan de lunes a s&aacute;bados.</p>
<p>M&aacute;s all&aacute; de que la testigo Sra. Vi&ntilde;a identific&oacute; tambi&eacute;n al demandado   como "due&ntilde;o" de la panader&iacute;a, que lo hab&iacute;a visto tambi&eacute;n en ese lugar,   en el punto estimo que no ha sido desconocido expresa y precisamente que   el demandado sea el due&ntilde;o de la empresa y por tanto, el empleador (art.   21 LCT).</p>
<p>En cuanto a los horarios de trabajo, el hecho que haya estado no   registrada la relaci&oacute;n, pone en cabeza del demandado esa prueba, lo que   no cumpli&oacute; adecuadamente en autos. Sin embargo, los horarios expuestos   en la demanda fueron confirmados por los testimonios y, adem&aacute;s, son   l&oacute;gicos para el tipo de tareas que se realizaban.</p>
<p>Lo mismo cabe decir de la antig&uuml;edad acusada al demandar (02/04/2008).   Fue confirmada (dentro de lo posible) por los testimonios de las Sras.   Cornejo, quien dijo que fue entre 2007 y 2008 que ella estaba   embarazada, y la testigo Vi&ntilde;a, quien afirm&oacute; que el contrato se extingui&oacute;   hace unos cinco a&ntilde;os (lo que lo pondr&iacute;a en 2012/2013).</p>
<p>Por ende, considero que el actor acredit&oacute; su relaci&oacute;n laboral con   Eugenio Rodr&iacute;guez, en jornada completa en categor&iacute;a de repartidor   (categor&iacute;a G, CCT 478/06).</p>
<p>As&iacute; voto.-</p>
<p>A LA SEGUNDA CUESTI&Oacute;N EL DR. JULIO G&Oacute;MEZ ORELLANO DIJO:</p>
<p>Debe ahora examinarse si la situaci&oacute;n probada habilita la procedencia de   todos los rubros reclamados, ya que han sido precisamente impugnados al   contestar demanda.</p>
<p>Se reclama indemnizaci&oacute;n por despido, por cuatro (4) periodos (4 a&ntilde;os y 2 meses).</p>
<p>La carta de despido "atento a la falta de respuesta a mi misiva y falta   de cumplimiento a las intimaciones y requerimientos efectuados en la   misma, sobre todo la falta de cumplimiento a su obligaci&oacute;n de correcta   registraci&oacute;n, teniendo en cuenta que ello hace imposible la continuidad   del v&iacute;nculo que nos uniera, me considero gravemente injuriado y   despedido por su exclusiva culpa", luce totalmente proporcionada con la   situaci&oacute;n precedente. Si bien el despido debe analizarse a la luz de las   circunstancias concretas que lo determinan, y la injuria es la gravedad   que la falta ocasiona al perjudicado, ya en muchas ocasiones (esta no   es la excepci&oacute;n) he dicho que el trabajador en negro no tiene obligaci&oacute;n   de mantenerse ni un d&iacute;a m&aacute;s en la condici&oacute;n de empleado si no resulta   corregida su falta de registraci&oacute;n. El empleado en negro carece de   elementales derechos sociales, ganados desde hace m&aacute;s de medio siglo: no   se respeta su salario m&iacute;nimo de escala, no se le pagan aguinaldos, no   se le otorgan licencias m&eacute;dicas ni vacaciones, no tiene derecho a horas   extras ni a descansos compensatorios, su horario no se controla como   tampoco las condiciones medioambientales de su prestaci&oacute;n, no se aporta   para que tenga obra social, ni salario familiar, ni accede al seguro por   desempleo, ni a la jubilaci&oacute;n, ni tiene seguro por accidentes de   trabajo ni protecci&oacute;n para la discapacidad; carece de acceso al cr&eacute;dito   financiero y socialmente es un sujeto marginal y disminuido. Su   condici&oacute;n es no ser lo que es y esperar que alg&uacute;n d&iacute;a le cambie la   suerte (GALEANO, Eduardo - Los Nadies - 1940, "Los nadies... que no son,   aunque sean"; CAP&Oacute;N FILAS, Rodolfo - A 40 a&ntilde;os del RCT y tres pasos   adelante - www.aal.org.ar). Desde este punto de vista, el trabajador en   negro no podr&iacute;a ser constre&ntilde;ido ni siquiera por el principio de   "continuidad" del art. 10 LCT, el cual, ya he dicho tambi&eacute;n, tiene   contenido interpretativo y no ejecutivo.</p>
<p>Procede tambi&eacute;n la indemnizaci&oacute;n por preaviso y la integraci&oacute;n del mes   de despido. No proceder&aacute;n, en cambio, los d&iacute;as supuestamente trabajados   en el mes de "junio" del a&ntilde;o 2012, ya que del modo en que se produjeron   las intimaciones no tengo dudas que a partir del mes de mayo el actor no   estuvo a disposici&oacute;n del empresario demandado. Tengo serias dudas que a   partir de los treinta d&iacute;as que prev&eacute; la Ley 24013 el trabajador tenga   opci&oacute;n para hacer retenci&oacute;n del v&iacute;nculo, en la medida que no s&oacute;lo que no   est&aacute; a disposici&oacute;n del empleador sino que podr&iacute;a extinguirlo -   siguiendo su intimaci&oacute;n - de inmediato.</p>
<p>Proceden los aguinaldos 2011 y 2012, pero s&oacute;lo en proporci&oacute;n al periodo   efectivamente trabajado (es decir, todo el a&ntilde;o 2011 y hasta el mes de   mayo de 2012 inclusive).</p>
<p>Proceden las vacaciones proporcionales por ambos periodos (2011 y 2012).</p>
<p>En relaci&oacute;n a las vacaciones 2011, que m&aacute;s all&aacute; de toda interpretaci&oacute;n   sobre el derecho a vacaciones y cu&aacute;ndo se pierde por su no uso, la   condici&oacute;n de trabajador en negro impide - la mayor de las veces - la   auto/tutela del art. 157 LCT (Cap&oacute;n Filas discute la viabilidad de   ejercicio de la autotutela en CAP&Oacute;N FILAS, Rodolfo - DERECHO DEL TRABAJO   - Platense 1998, p&aacute;g. 608). Lo que lleva a revisar de modo sumamente   estricto la procedencia del principio tan postulado por la   jurisprudencia, con base legal en el art. 162 LCT, de que "las   vacaciones que no se gozan se pierden". En el caso de marras, resulta   imposible la "autotutela" frente a la falta de otorgamiento efectivo de   las vacaciones 2011, en la medida que el derecho inicia vencido el que   tiene el empleador para poner en efectivo goce al trabajador de las   suyas. Trat&aacute;ndose de un empleado que gozaba por ley de 14 d&iacute;as de   vacaciones, el plazo de vacaciones deb&iacute;a iniciar - como mucho - al 16 de   abril (o el lunes antes de ese, art. 151), por lo que a la fecha de   iniciada la retenci&oacute;n de tareas el trabajador a&uacute;n no hab&iacute;a perdido su   derecho de autotutela, el cual le resultaba de imposible cumplimiento.</p>
<p>No proceder&aacute;n las diferencias salariales, ya que han sido   incorrectamente reclamadas, con seria afrenta al derecho de defensa del   demandado. El actor realiza un c&aacute;lculo directo a partir de un salario   supuestamente devengado en el mes de junio que no se compadece con los   de meses anteriores del mismo convenio. Por otro lado, no verifica el   c&aacute;lculo mes por mes sino en general, dejando as&iacute; una f&oacute;rmula abierta que   no se compadece claramente con el principio de la determinaci&oacute;n precisa   de lo que se demanda, que contienen las reglas procesales.</p>
<p>Multas de la Ley 24013:</p>
<p>El actor remiti&oacute; las cartas correspondientes al art. 11 LNE en fecha   21/04/12 (fs. 95 y 96). La demandada arguye que la intimaci&oacute;n no fue   precisa ni cumple las exigencias del referido art. 11. En fs. 96 dice:   "int&iacute;mole en el plazo perenteorio e improrrogable de 30 d&iacute;as registre   v&iacute;nculo laboral que nos une, consignando la real fecha de ingreso (2 de   abril de 2008), en la categor&iacute;a laboral acorde a mis tareas de cargado   de veh&iacute;culo con las mercader&iacute;as, repartidor, vendedor y cajero en   jornadas mayores a 6 horas diarias". Estos datos, as&iacute; considerados, son   suficientes para tener por cumplida la regla (categor&iacute;a, jornada y fecha   de ingreso).</p>
<p>Sin embargo, asiste raz&oacute;n a la demandada cuando afirma que cumpli&oacute;   adecuadamente con el telegrama de fs. 29 (fechado el 03/05/12) por el   que contest&oacute;, a vuelta de correo, que se reservaba los treinta (30) d&iacute;as   para evacuar el requerimiento en los t&eacute;rminos de la LNE, habida cuenta   que el requirente estaba reduciendo ese plazo a 48 horas. Efectivamente,   la carta del 21 de abril, firmada por el actor, dice "Empl&aacute;zole en 48   hs. se me informe en forma fehaciente si va a dar cumplimiento, o no, a   la registraci&oacute;n precitada". Ese modo de proceder en la misma   notificaci&oacute;n a emplazar en forma de ley y luego pretender que el   empleador responda en 48 horas, parece una emboscada jur&iacute;dica, para   quien debe fijar su derecho. M&aacute;s de una vez he dicho - y as&iacute; lo pienso -   que siendo el contrato de trabajo una realidad, marcada por el trabajo   efectivo en la empresa, en las condiciones reales en que se presta, el   empleador no necesita de ninguna intimaci&oacute;n que le haga saber que debe   inscribir a su empleado o bien ninguna comunicaci&oacute;n que le verifique los   incumplimientos evidentes del orden p&uacute;blico. Pero no ocurre lo mismo,   pr&aacute;cticamente, con las escasas formalidades que le pone la ley de   empleo, habida cuenta lo grave de la sanci&oacute;n prevista por el art. 8.   Para que esas formalidades tengan el efecto de ley el empleador debe   haber sido emplazado en forma de ley, es decir, con una carta que   contenga los elementos b&aacute;sicos previstos en el art. 11 LNE, que por   supuesto llegue efectivamente a destino y que se anoticie de inmediato   al AFIP de tal circunstancia.</p>
<p>La teor&iacute;a de la recepci&oacute;n, invocada por la demandada, es correcta, ya   que la comunicaci&oacute;n del 03/05/12 ingres&oacute; al &aacute;mbito de conocimiento del   actor. La carta en cuesti&oacute;n (03/05/12) dice: "En referencia a su   emplazamiento... recibido en fecha 27 de abril del corriente a&ntilde;o, y   siendo contradictorio y no ajustado a derecho su proceder, por un lado   me emplaza a registraci&oacute;n laboral en 30 d&iacute;as y por el otro pretende   obligarme a que le conteste en 48 horas; lo que resulta incoherente,   enga&ntilde;oso y de mal fe por cuanto la legislaci&oacute;n en la materia leyes 24013   y 25345 y decretos reglamentarios no imponen ninguna obligaci&oacute;n de   expedirse en el plazo de 48 horas, por lo que rechazo t&eacute;rmino impuesto   por usted (de 48 hs.) por ilegal y contrario a derecho, ajust&aacute;ndome a   los plazos establecidos en la ley para expedirme expresamente sobre el   emplazamiento formulado. En segundo t&eacute;rmino, niego, rechazo y desconozco   adeudarle SAC, vacaciones adeudadas y diferencias salariales por los   periodos que uste expresa. A todo evento fijo domicilio legal en calle   Avenida Espa&ntilde;a...". A esa carta le sigui&oacute;, muy tard&iacute;amente (18/06/12),   la carta del actor, que dice que "atento a su falta de respuesta... y la   falta de cumplimiento a las intimaciones... sobre todo la falta de   cumplimiento a su obligaci&oacute;n de correcta registraci&oacute;n" se considera   despedido. Me resulta claro que no hubo registraci&oacute;n, pero tampoco   "falta de respuesta".</p>
<p>As&iacute; las cosas, entiendo que el trabajador, al interrumpir las   comunicaciones por no asistir al correo a retirar la respuesta del   empleador, sea por negligencia o maliciosamente, impidi&oacute; una correcta   comunicaci&oacute;n entre las partes en disputa. M&aacute;s all&aacute; de que luego el   conflicto se encauzara de modo diverso, en ese momento (entre la primera   carta de abril de 2012 y la segunda de junio de 2012), el empleador   bien pudo considerarse en espectativa de la respuesta a su carta del 3   de mayo de 2012, lo que me impide considerar que el emplazamiento del 21   de abril haya respetado los t&eacute;rminos del art. 11 LNE. La postura   esperable del trabajador era responder - a vuelta de correo - a su   empleador haci&eacute;ndole saber que manten&iacute;a el t&eacute;rmino legal y no que lo   hab&iacute;a reducido a las 48 horas que, ambiguamente, contiene su telegrama   del 21 de abril. Eso no importa desconocer la correcta medida   disolutoria, existiendo evidente injuria, sino que haya estado   correctamente emplazado el empleador en los t&eacute;rminos del art. 11 LNE,   evaluaci&oacute;n que, como ya dije, hago en oportunidad de su recepci&oacute;n y no   frente a las posteriores derivaciones del caso.</p>
<p>En conclusi&oacute;n, no habi&eacute;ndose emplazado v&aacute;lidamente en los t&eacute;rminos del   art. 11 LNE, no proceden las multas previstas por los art&iacute;culos 8 y 15   LNE.</p>
<p>Multa del art. 80 LCT:</p>
<p>No ocurre lo mismo con la multa del art. 80 LCT.</p>
<p>Carlos Pose califica al art. 80 LCT como una verdadera "caja de pandora"   , ya que parece haber tantas interpretaciones casu&iacute;sticas como   tribunales hay (POSE, Carlos - Ley de Contrato de Trabajo comentada y   concordada - Grinberg CABA 2014, p&aacute;gs. 258 y ss.).</p>
<p>En la sentencia "Gonz&aacute;lez Myriam c. Richardi Fazio y Menegazzo S.R.L. y   ot." la Suprema Corte de Mendoza confirm&oacute; un fallo de este Tribunal (con   anterior integraci&oacute;n) por el que se rechazaba la multa atendiendo a la   extemporaneidad del reclamo telegr&aacute;fico (recu&eacute;rdese que la norma   reglamentaria exige un plazo de treinta d&iacute;as desde la disoluci&oacute;n del   v&iacute;nculo para habilitar la intimaci&oacute;n - art. 3&deg; Dec. 146/01). En ese   precedente la Corte de la Provincia, con voto del Dr. Llorente, agreg&oacute;   que la finalidad de la reforma de la Ley 25345 al art. 80 LCT es   "castigar al empleador incumplidor" y no adicionar una reparaci&oacute;n o   indemnizaci&oacute;n al trabajador. De lo que deriva la improcedencia en los   casos en que el trabajador debe desenmascarar el fraude luego de un   juicio laboral, aclarando que en todo caso lo que vale es emplazar al   demandado vencido (empleador desenmascarado) a entregar el certificado   de trabajo. Cabe agregar, de mi parte, que el obiter dictum de ese fallo   refiere a un caso de fraude por intermediaci&oacute;n, imbricado en la   cuesti&oacute;n sobre la solidaridad de una obligaci&oacute;n de hacer m&aacute;s que en la   obligaci&oacute;n de ingresar aportes a la seguridad social. T&eacute;ngase en   consideraci&oacute;n que en ese caso la trabajadora estaba registrada, pero   bajo una empleadora distinta, por lo que mal pod&iacute;a predicar la falta de   aportes como justificativo de la indemnizaci&oacute;n del art. 80 LCT.</p>
<p>No obstante, luego de algunos precedentes sobre el tema, en la sentencia   de la Corte "P&eacute;rez Paola c. Semiz Roberto" (21 de noviembre de 2012,   99.863) se igual&oacute; la situaci&oacute;n del trabajo en negro a la del trabajo con   intermediaci&oacute;n fraudulenta. Ello motiv&oacute; un cambio de direcci&oacute;n en este   Tribunal, a partir de los casos "Pardo A.H.A. c. Autotransportes El   Trapiche" (44021), "Bastiani Mar&iacute;a c. Pura Vida S.A." (43767) y "Aguilar   Eliana c. Wang Yaquing" (45653).</p>
<p>Adelanto que revisar&eacute; esa postura.</p>
<p>Sostiene la Dra. Favier que la idea de los fallos de la Corte Provincial   es que "el trabajador cuya relaci&oacute;n laboral no se encuentra registrada,   no estar&iacute;a en principio en condiciones de requerir la indemnizaci&oacute;n...   una vez que la relaci&oacute;n laboral es negada por el supuesto empleador;   podr&iacute;amos preguntarnos qu&eacute; sentido tiene emplazar a que me entreguen el   certificado de servicios si mi empleador me ha contestado previamente   que no soy empleado. Si estoy en negro resulta l&oacute;gico que la   certificaci&oacute;n no se va a entregar, por lo tanto el emplazamiento s&oacute;lo   traer&iacute;a aparejada en forma autom&aacute;tica la procedencia de la   indemnizaci&oacute;n..." (FAVIER, Daniela - An&aacute;lisis jurisprudencial de temas   fundamentales del Derecho del Trabajo - Santa F&eacute; 2012, p&aacute;g. 39).</p>
<p>As&iacute; propuesta, la idea oper&oacute; como cerrojo para la reparaci&oacute;n del art. 80 LCT en el caso de "trabajo clandestino".</p>
<p>En primer t&eacute;rmino, es necesario distinguir entre zonas grises del   derecho y zonas claras. Es normal que el trabajo registrado (en blanco),   pero por la v&iacute;a de subcontrataciones como en el caso "Gonz&aacute;lez...",   pueda dar lugar a zonas grises, donde la decisi&oacute;n judicial venga a   operar como una suerte de causa de la obligaci&oacute;n de entregar el   certificado ("suerte" porque, por supuesto, la real causa es el contrato   irregular). A esos tipos de conflictos cabe aplicar la soluci&oacute;n de la   Corte, en la medida que, como dice el Tribunal, lo que incorpor&oacute; al art.   80 LCT la Ley 25345 fue una sanci&oacute;n por no haberse hecho regularmente   los pagos de aportes y contribuciones a los distintos organismos   obligatorios. Porque mal podr&iacute;a aplicarse una sanci&oacute;n a ojos cerrados   cuando la circunstancia es vidriosa, como ocurre, reitero, en   situaciones de trabajo en blanco pero tercerizado.</p>
<p>La inocultada finalidad antievasora de la Ley 25345 habilit&oacute; tambi&eacute;n al   Superior Tribunal a descartar la aplicaci&oacute;n indemnizatoria cuando el   caso mostraba un evidente abuso del derecho de parte del trabajador,   ajeno al control de correcto ingreso de los aportes (vide precedentes   "Rosentein, Claudia c. Adecco Arg. S.A." n&deg; 95651 LS 407-244; Livellara,   Carlos - Derecho del Trabajo y de la Seguridad Social - L. L. 2013).</p>
<p>Sin embargo, no puede predicarse lo mismo cuando la zona de aplicaci&oacute;n   legal es clara, evidenciando una relaci&oacute;n directa entre reclamante y   reclamado que genera las obligaciones de registro y pago, matizada   &uacute;nicamente por la condici&oacute;n de clandestinidad laboral (trabajo en   negro). La negativa anterior de la relaci&oacute;n laboral, como mera reacci&oacute;n   ileg&iacute;tima al justo reclamo, no puede tener por consecuencia la clausura   de la obligaci&oacute;n de presentar una certificaci&oacute;n documentada de haber   registrado la relaci&oacute;n de trabajo y haber liquidado e ingresado la   totalidad de los aportes y contribuciones, multas, intereses y dem&aacute;s   accesorias. Frente al correcto requerimiento del trabajador, el   empleador clandestino podr&aacute; optar por: 1) allanarse y registrar,   ingresando los aportes y entregando el certificado, o (como ocurre en el   caso de marras) 2) negar la relaci&oacute;n, continuar la clandestinidad y   asumir las consecuencias por sus il&iacute;citos.</p>
<p>As&iacute; como la Ley no ampara el ejercicio abusivo de los derechos, tampoco   protege ni otorga derechos al dolo del sujeto. Flaco favor har&iacute;amos a la   justicia (y a la lucha por el trabajo decente) si pusi&eacute;ramos, frente a   un instituto de sanci&oacute;n de la evasi&oacute;n, en mejor posici&oacute;n al empleador en   negro que al empleador en blanco que debe alg&uacute;n ingreso o declaraci&oacute;n.</p>
<p>Es m&aacute;s, de mi parte he considerado incluso que la persistencia de la   patronal en el no ingreso de los pagos, convierte en innecesaria la   previsi&oacute;n de espera del art. 3 del Dec. 146/01, cuando ha transcurrido   en exceso el tiempo durante el cual el empleador bien pudo registrar e   ingresar los pagos ("Lobos Roque c. Mora Augusto", Cuarta C&aacute;mara del   Trabajo, 11/09/15).</p>
<p>Para concluir, considero que en los casos de contratos de trabajo en   negro corresponde hacer aplicaci&oacute;n de la sanci&oacute;n prevista por el art. 80   LCT texto seg&uacute;n ley 25345, y en consecuencia condenar a la demandada,   que no demostr&oacute; haber ingresado las liquidaciones y pagos de aportes por   toda la relaci&oacute;n laboral, al pago de una indemnizaci&oacute;n al trabajador   igual a tres remuneraciones calculadas seg&uacute;n la misma norma, dejando a   salvo los casos excepcionales que justifiquen la negativa asumida.</p>
<p>Multa del art. 2 Ley 25323:</p>
<p>Procede esta multa en funci&oacute;n de la carta de fs. 13 (intimaci&oacute;n a pagar indemnizaci&oacute;n).</p>
<p>Reclamo por intereses sancionatorios art. 275 LCT:</p>
<p>No proceden estos intereses, ya que, como quedaron planteadas las cosas,   tanto empleador como trabajador act&uacute;an de modo ambiguo en las   posiciones fijadas en autos.</p>
<p>Liquidaci&oacute;n:</p>
<p>Salario a considerar: $ 2371,98 (conf. pericia contable, fs. 68)</p>
<p>No es correcta la impugnaci&oacute;n de fs. 71. Asiste raz&oacute;n al actor que el   convenio aplicable es el n&uacute;mero 478/06 y la categor&iacute;a es la de   repartidor, no obstante, el salario calculado por la perito se ajusta al   acuerdo n&uacute;mero 260/12 que tengo a la vista, entre la Federaci&oacute;n de   Panaderos y la Federaci&oacute;n Argentina de la Industria del Pan y afines. La   interpretaci&oacute;n del art. 92 ter (hecha a fs. 71 por la actora) no se   ajusta a los t&eacute;rminos de la normativa, ya que justamente por ser un   trabajador que supera los l&iacute;mites del contrato de tiempo parcial no se   rige por esa norma.</p>
<p>ART 245</p>
<p>$ 13.085,42</p>
<p>ART 232</p>
<p>$ 2.371,98</p>
<p>ART 231</p>
<p>$ 948,79</p>
<p>ART 80 LCT</p>
<p>$ 7.115,94</p>
<p>ART 2 25323</p>
<p>$ 8.203,10</p>
<p>VAC 11</p>
<p>$ 1.328,31</p>
<p>VAC PROP</p>
<p>$ 615,03</p>
<p>SAC 11</p>
<p>$ 1.986,10</p>
<p>SAC 2012</p>
<p>$ 988,33</p>
<p>TOTAL</p>
<p>$ 36.642,99</p>
<p>Intereses:</p>
<p>Las sumas adeudadas generar&aacute;n intereses desde el despido del actor (21/06/12) hasta su efectivo pago.</p>
<p>Si bien el art. 4 Ley 9041 refiere a que "la presente ley entrar&aacute; en   vigencia a partir de la fecha de su publicaci&oacute;n y la tasa legal que se   adopta, lo ser&aacute; de conformidad a su articulado" (art. 4), remiti&eacute;ndose   entonces al art. 1, seg&uacute;n el cual "A falta de acuerdo entre las partes o   ausencia de otra ley especial aplicable al caso, las obligaciones de   dar dinero tendr&aacute;n una tasa de inter&eacute;s moratorio equivalente a la   evoluci&oacute;n de la serie de la Unidad de Valor Adquisitivo (U.V.A.) que   publica el Banco Central de la Rep&uacute;blica Argentina (BCRA)..., desde la   fecha de mora y hasta el efectivo pago", o sea que es la mora el momento   inicial o dies a quo del curso de los intereses; la Corte en reciente   fallo (SCJ Sala 2, 02/02/18, "CASANOVA, Oscar c. PROVINCIA ART S.A.",   153077) ha dado la siguiente interpretaci&oacute;n: "Para ...los cr&eacute;ditos   laborales se aplica el plenario ... Citibank N.A.... a partir de la   fecha de su dictado y hasta la vigencia de la ley N&deg; 9041 de fecha 02 de   enero de 2018" (texto que si bien obedeci&oacute; a la pluma del Dr. Valerio,   luego fue repetido por la del Dr. Adaro en 15/02/18 "Oviedo c. Asociart   ART". Recientemente en 03/04/18, "Arnold Guillermo c. Excelencia Salud   S.A. p/ Despido", se aplica la tasa activa a las deudas salariales con   voto del Dr. Adaro fund&aacute;ndose en el plenario "Aguirre". En similar   sentido puede verse el fallo con pre/opini&oacute;n del Dr. Palermo del   19/03/18 "Bustos Germ&aacute;n c. Banco de Galicia y Buenos Aires S.A.").</p>
<p>De acuerdo a arriba analizado, se aplicar&aacute;n m&uacute;ltiples tasas, haciendo   para ello obediencia al plenario "Citibank N.A." (SCJ MZA EN PLENO:   30/10/17,"CITIBANK N.A. En j: 28.144 "LENCINAS, Mariano c/CITIBANK N.A.   P/Despido" p/Rec. Ext. de Inconst. y Casaci&oacute;n") y en m&eacute;rito al   reconocimiento de la jurisprudencia del superior tribunal mendocino. Mas   all&aacute; de que, de mi parte, considero que la Ley 9041 dej&oacute; sin ninguna   utilidad el plenario "Citibank N.A." y que la aplicaci&oacute;n de su   resolutivo n&uacute;mero cuatro (4), sin consideraci&oacute;n del resolutivo n&uacute;mero   uno (1), no hace m&aacute;s que consagrar una soluci&oacute;n inversa a la que   pretend&iacute;a la Corte en pleno, y que esta Segunda C&aacute;mara ven&iacute;a sosteniendo   desde varios a&ntilde;os antes (a partir del fallo "Olgu&iacute;n c. La Caja", del   14/12/15).</p>
<p>En consecuencia, desde la mora y hasta el d&iacute;a 31/10/17 aplicar&eacute; tasa   activa; desde all&iacute; en adelante y hasta el 02/01/2018 aplicar&eacute; el   plenario "Citibank N.A."; desde all&iacute; y hasta la sentencia aplicar&eacute; la   tasa de la Ley 9041.</p>
<p>CAPITAL - $ 36642,99</p>
<p>TASA ACTIVA 146,77 % $ 53780,92</p>
<p>TASA LIBRE DESTINO 5,52 % $ 2022,69</p>
<p>TASA LEY 9041 14,79 % $ 5419,50</p>
<p>TOTAL INTERESES $ 61.223,11</p>
<p>En consecuencia, procede por pesos NOVENTA Y SIETE MIL OCHOCIENTOS SESENTA Y SEIS CON 10/00 ($ 97.866,10).</p>
<p>As&iacute; voto.</p>
<p>A LA TERCERA CUESTI&Oacute;N EL DR. JULIO G&Oacute;MEZ ORELLANO DIJO:</p>
<p>Las costas se fijan del siguiente modo: por lo que prospera, a cargo del   demandado, y por lo que se rechaza en el orden causado, ya que   encontr&aacute;ndose no registrado el trabajador bien pudo creerse con derecho   de litigar.</p>
<p>Los honorarios por lo que prospera, se fijan del siguiente modo: Dres.   Tejada, Andr&eacute;s $ 13.701,25, Imparado, Fabricio $ 3.914,64, Lah&uacute;n, Pablo $   2.740,50 y Mart&iacute;nez Mat&iacute;as $ 5.480,50, Cont. Campoo, Mar&iacute;a Celeste $   3.915; todo sin perjuicio de IVA y complementarios que puedan   corresponder.</p>
<p>Los honorarios por lo que se rechaza, se fijan del siguiente modo: Dres.   Tejada, Andr&eacute;s $ 24.745, Imparado, Fabricio $ 7.070, Lah&uacute;n, Pablo $   10.100 y Mart&iacute;nez Mat&iacute;as $ 20.200, Cont. Campoo, Mar&iacute;a Celeste $ 5.050 a   cargo del actor y $ 5.050 a cargo del demandado, todo sin perjuicio de   IVA y complementarios que puedan corresponder.</p>
<p>As&iacute; voto.-</p>
<p>Con lo que se dio por terminado el acto, pas&aacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta.</p>
<p>Y VISTOS:</p>
<p>El Tribunal en Sala Unipersonal</p>
<p>RESUELVE:</p>
<p>I. Haciendo lugar parcialmente a la demanda interpuesta por Pablo   Ram&iacute;rez contra Eugenio Rodr&iacute;guez, y en consecuencia condenando a este   &uacute;ltimo a pagarle en el t&eacute;rmino de CINCO (5) d&iacute;as la suma de PESOS   NOVENTA Y SIETE MIL OCHOCIENTOS SESENTA Y SEIS CON 10/00 ($ 97.866,10)   con costas.</p>
<p>II. Rechazando la demanda por diferencias salariales y multas previstas en la Ley 24013, con costas en el orden causado.</p>
<p>III. Regulando los honorarios por lo que prospera, del siguiente modo:   Dres. Tejada, Andr&eacute;s $ 13.701,25, Imparado, Fabricio $ 3.914,64, Lah&uacute;n,   Pablo $ 2.740,50 y Mart&iacute;nez Mat&iacute;as $ 5.480,50, Cont. Campoo, Mar&iacute;a   Celeste $ 3.915; todo sin perjuicio de IVA y complementarios que puedan   corresponder.</p>
<p>IV. Regulando los honorarios por el rechazo, del siguiente modo: Dres.   Tejada, Andr&eacute;s $ 24.745, Imparado, Fabricio $ 7.070, Lah&uacute;n, Pablo $   10.100 y Mart&iacute;nez Mat&iacute;as $ 20.200, Cont. Campoo, Mar&iacute;a Celeste $ 5.050 a   cargo del actor y $ 5.050 a cargo del demandado, todo sin perjuicio de   IVA y complementarios que puedan corresponder.</p>
<p>V.- Emplazando a las partes a que paguen en el t&eacute;rmino de DIEZ (10) d&iacute;as las gabelas a su cargo.</p>
<p>Notif&iacute;quese.</p>
<p>DR. JULIO M. G&Oacute;MEZ ORELLANO.</p>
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
