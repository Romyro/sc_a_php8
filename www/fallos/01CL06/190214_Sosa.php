<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="erreius";
$edi="ij";
//$edi="laley";
//$edi="microjuris";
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
<title>Sosa</title>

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


iframe{width:100%; border:0; margin:auto;  }
</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente"> Sosa, Pablo c/ Rios, Walter O. s/ Despido</div>
	<div class="fecha">14/02/2019</div>
	<div class="tribunal">Sexta C&aacute;mara del Trabajo , Mendoza </div>
		
	<div id="ediOrigen">	
	  
<!--IJ / LEJISTER	-->  	
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><span class="rojo">Lejister.com  </span></a> - <span class="cita rojo">Cita: IJ-DLXXIII-712 </span></p>
			<p><label>Voces: </label>
Principios del Derecho Laboral - Contrato de Trabajo - Relaci&oacute;n de Dependencia - Registraci&oacute;n del Contrato de Trabajo - Obligaciones del Empleador</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<ol><li>Corresponde admitir la demanda de despido indirecto interpuesta, en tanto la falta de cumplimiento del empleador a las intimaciones cursadas por el trabajador, especialmente cuando &eacute;stas tienen por objeto que se proceda a registrar correctamente la relaci&oacute;n laboral, es una causal que reviste la suficiente gravedad como para que este se considere gravemente injuriado y se coloque en situaci&oacute;n de auto despido, dado que resulta inaceptable pretender que el obrero se mantenga en un v&iacute;nculo de trabajo cuando el empresario no da cumplimiento a obligaciones elementales del contrato laboral. </li>
			      <li>El principio de la primac&iacute;a de la realidad ha sido definido como el que otorga prioridad a los hechos, es decir, a lo que efectivamente ha ocurrido en la realidad, sobre las formas o apariencias o lo que las partes han convenido: el contrato de trabajo es un &ldquo;contrato - realidad&rdquo;, prescinde de las formas para hacer prevalecer lo que efectivamente sucedi&oacute;, por lo tanto, a diferencia del derecho civil, que le da especial relevancia a lo pactado por las partes (a quienes entiende libres para disponer de sus derechos), en el Derecho del Trabajo, en caso de discordancia entre lo que ocurre en la pr&aacute;ctica y lo que surge de documentos suscriptos por las partes o acuerdos celebrados entre ellos (lo que se pact&oacute; o document&oacute;), se debe dar preferencia a los hechos. </li>
			      <li>El contrato de trabajo tiene como esencia la relaci&oacute;n de dependencia existente entre el empleado y el empleador, donde queda claro que la prestaci&oacute;n de labores del obrero es en beneficio de su patr&oacute;n y no de su persona. </li>
			      <li>La relaci&oacute;n de dependencia se caracteriza por la subordinaci&oacute;n, la que se puede manifestar en tres sentidos: T&eacute;cnica: Porque el trabajador somete su labor a los pareceres y objetivos se&ntilde;alados por el empleador; Econ&oacute;mica: El empleado s&oacute;lo recibe el producto de su labor, no participa del riesgo empresarial; Jur&iacute;dica: El empleado est&aacute; sometido al poder disciplinario del empleador. .</li>
			  </ol>
                <p>&nbsp;</p>			
		  </div>
	  </div><!-- IJ -->		
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<P>&nbsp;</P>
	<p style="text-align:center; font-weight:bold; text-decoration:underline">C&aacute;mara del Trabajo de Mendoza - C&aacute;m. 6&ordf; del Trabajo</p>
	<p style="text-align:right">Mendoza, 14 de Febrero de 2019.-</p>
	<p>RESULTA:</p>
	<p>Que el Sr. SOSA PABLO comparece a fs. 18/21 por medio de apoderado e interpone demanda formal contra RIOS WALTER OMAR y RIOS ANGEL JUAN por la suma de $ 829.881,97 o en lo que en m&aacute;s o en menos surja de las probanzas de autos por los conceptos que se detallan con m&aacute;s costas e intereses legales hasta el efectivo pago.- Se&ntilde;ala que en fecha 07.10.2002 su mandante ingres&oacute; a trabajar para los demandados, bajo relaci&oacute;n de dependencia en la categor&iacute;a de OBRERO GENERAL DEL GALPON, regida por el CCT 319/99, hasta el 10.03.2017 fecha en la que se produce el cese de la relaci&oacute;n laboral por exclusiva culpa de los demandados.- Indica que desde el comienzo de la relaci&oacute;n laboral se suscitaron graves inconvenientes, debido a que el actor jam&aacute;s fue registrado laboralmente.- Se&ntilde;ala que sus tareas consist&iacute;an en arrancado y embolsado de zapallo, tareas que desarrollaba desde el mes de diciembre hasta mayo del a&ntilde;o siguiente. Luego en la temporada del 2009/2010 comenz&oacute; a prestar labores en la temporada de ajo, que va de octubre a abril, efectuando tareas de corte y pelado de ajo.- Todas estas las efectuaba de lunes a viernes por la ma&ntilde;ana en horario de 7 a 12 horas, y de tarde de 15 a 20 hs.- Indica que a fines de enero de 2017, luego de llevar m&aacute;s de 2 meses de trabajo en la temporada 2016/2017, los accionados en forma sorpresiva le niegan a su representado ocupaci&oacute;n efectiva, por lo cual remite TCL de fecha 26.01.2017, emplazando a los accionados a que lo registren laboralmente desde su fecha real de ingreso el d&iacute;a 07.10.2002. Emplaza a que aclaren su situaci&oacute;n laboral y le abone los rubros detallados en las mismas y a las cuales remito, todo bajo apercibimiento de ley.- Manifiesta que no habiendo recibido respuesta por parte de los accionados, reitera los t&eacute;rminos de sus anteriores misivas.- Indica que en fecha 24.02.2017 se rechazan sus misivas negando la existencia de la relaci&oacute;n laboral. Ante ello, manifiesta que su representado remiti&oacute; nuevos TCL de fecha 10.03.2017 rechazando las misivas de los accionados y consider&aacute;ndose injuriado y despedido por exclusiva responsabilidad de sus empleadores. Estas fueron rechazadas en su recepci&oacute;n.- Practica liquidaci&oacute;n. Funda en derecho.- Ofrece pruebas.- Corrido el traslado de ley, comparece el Sr. RIOS WALTER OMAR y RIOS ANGEL JUAN por medio de su apoderado legal, y contesta demanda, realizando una negativa general y en particular de los hechos invocados por el actor. Plantean excepci&oacute;n de falta de legitimaci&oacute;n sustancial pasiva.- A fs. 33 ampl&iacute;an contestaci&oacute;n de demanda.- Impugnan liquidaci&oacute;n. Ofrece pruebas.- A fs. 42 obra contestaci&oacute;n de traslado del art. 47 del CPL.- A fs. 44 luce auto de pruebas.- A fs. 49/58 obra informe de AFIP.- A fs. 62/63 obra informe de Direcci&oacute;n de Registros P&uacute;blicos y Archivo Judicial.- A fs. 64/65 obra informe de Direcci&oacute;n General de Rentas.- A fs. 82/87 obra informe de ISCAMEN.- A fs. 97 se fija audiencia de vista de causa.- A fs. 98/108 obra informe de AFIP.- A fs. 104 se realiza audiencia de vista de causa, en donde presta declaraci&oacute;n testimonial el Sr. HECTOR ORLANDO AGUILERA y SANTOS ALEJANDRO SCAPIN.- A fs. 106/109 se incorporan los alegatos de la parte actora.- A fs. 110/111 se llaman a autos para sentencia, y CONSIDERANDO:</p>
<p style="text-align:center;"><b>C U E S T I O N E S</b></p>
<p>PRIMERA CUESTION: Existencia de la relaci&oacute;n laboral.- </p>
<p>SEGUNDA CUESTION: Legalidad del despido indirecto. Procedencia de los rubros reclamados. Intereses.</p>
<p>TERCERA CUESTION: Costas.- </p>
<p>A LA PRIMERA CUESTION EL DR. CESAR AUGUSTO RUMBO DIJO:</p>
<p>Para tratar la presente cuesti&oacute;n, analizar&eacute; las circunstancias y hechos en que la actora ha afirmado su pretensi&oacute;n, y luego la posici&oacute;n asumida en contrario por las demandas.- La actora refiere que ingres&oacute; a trabajar en relaci&oacute;n de dependencia para los Sres. RIOS WALTER OMAR y RIOS ANGEL JUAN en la categor&iacute;a de OBRERO GENERAL DEL GALPON, regida por el CCT 319/99, de jornada completa, desde el d&iacute;a 07.10.2002 hasta el d&iacute;a 10.03.2017, fecha en la que se produce el cese de la relaci&oacute;n laboral ante la negativa de existencia de relaci&oacute;n laboral comunicada por los demandados.- Describe sus labores, aseverando que inicialmente las mismas consist&iacute;an en arrancado y embolsado de zapallo, las que desarrollaba desde el mes de diciembre hasta mayo del a&ntilde;o siguiente; y que a parir del 2009/2010 comenz&oacute; a prestar labores en la temporada de ajo, que comprend&iacute;a desde el mes de octubre al mes de abril, efectuando corte y pelado de ajo.- Por su parte las demandas negaron la existencia del v&iacute;nculo laboral invocado, refiriendo que el Sr. ANGEL RIOS es propietario de un inmueble en el que funciona la empresa JEQUE S.A., la que ejerce actividad comercial en el lugar. Que el Sr. SOSA es un fletero y transportista informal de personas de la zona, por lo que reitera que nunca existi&oacute; v&iacute;nculo dependiente con sus mandantes, planteando excepci&oacute;n de falta de legitimaci&oacute;n sustancial pasiva.- </p>
<p>En los t&eacute;rminos que ha quedado trabada la Litis, en mi car&aacute;cter de Juez de M&eacute;rito, corresponde abocarme al an&aacute;lisis de la vinculaci&oacute;n jur&iacute;dica real que existi&oacute; entre las partes, determinando si entre las mismas hubo una relaci&oacute;n de dependencia en fraude a la normativa laboral; an&aacute;lisis que efectuar&eacute; con especial observancia al principio de primac&iacute;a de la realidad rector en la materia.- El principio de la &ldquo;primac&iacute;a de la realidad&rdquo; ha sido definido por la doctrina de la siguiente manera: &ldquo;Este principio otorga prioridad a los hechos, es decir, a lo que efectivamente ha ocurrido en la realidad, sobre las formas o apariencias o lo que las partes han convenido: el contrato de trabajo es un &ldquo;contrato &ndash; realidad&rdquo;. Prescinde de las formas para hacer prevalecer lo que efectivamente sucedi&oacute;. Por lo tanto, a diferencia del derecho civil, que le da especial relevancia a lo pactado por las partes (a quienes entiende libres para disponer de sus derechos), en el Derecho del Trabajo, en caso de discordancia entre lo que ocurre en la pr&aacute;ctica y lo que surge de documentos suscriptos por las partes o acuerdos celebrados entre ellos (lo que se pact&oacute; o document&oacute;) se debe dar preferencia a los hechos. Prima la verdad de los hechos &ndash; la esencia de la relaci&oacute;n que vincul&oacute; a las partes &ndash; sobre la apariencia, la forma o la denominaci&oacute;n que asignaron &eacute;stas al contrato.&rdquo; (Conf., &ldquo;Derecho del trabajo y de la seguridad social&rdquo;, Julio A. Grisol&iacute;a T. I., pag. 173, Ed. Lexis Nexis).- El contrato de trabajo tiene como esencia la relaci&oacute;n de dependencia existente entre el empleado y el empleador, donde queda claro que la prestaci&oacute;n de labores del obrero es en beneficio de su patr&oacute;n y no de su persona. As&iacute; entonces, la relaci&oacute;n de dependencia se caracteriza por la subordinaci&oacute;n, la que se puede manifestar en tres sentidos: T&eacute;cnica: Porque el trabajador somete su labor a los pareceres y objetivos se&ntilde;alados por el empleador. Econ&oacute;mica: El empleado s&oacute;lo recibe el producto de su labor, no participa del riesgo empresarial. Jur&iacute;dica: El empleado est&aacute; sometido al poder disciplinario del empleador. (Grisol&iacute;a. &ldquo;Manual de Derecho Laboral&rdquo;, Tercera Edici&oacute;n ampliada y actualizada, 2.007, Lexis Nexis Argentina S.A. Buenos Aires, p&aacute;g. 99).- En primer t&eacute;rmino, hay que mencionar que en la audiencia de vista de causa los testigos de manera un&aacute;nime refirieron haber visto al actor desempe&ntilde;arse laboralmente en el negocio de los demandados desde la fecha de ingreso denunciada; que siempre lo vieron trabajar en jornada completa en las temporadas se&ntilde;aladas; y que las tareas cumplidas por el mismo fueron efectivamente las descriptas en el escrito de demanda.- </p>
<p>Debo decir que los testimonios han resultado coincidentes y concordantes con el resto de las pruebas arrimadas a la Litis, y los considero claros, sinceros y genuinos, por lo que entiendo que no caben dudas respecto a la operatividad de la presunci&oacute;n sustancial del art. 23 de la LCT.- El art. 23 L.C.T. expresa: &ldquo;El hecho de la prestaci&oacute;n de servicios hace presumir la existencia de un contrato de trabajo, salvo que por las circunstancias, las relaciones o causas que lo motiven se demostrase lo contrario. Esa presunci&oacute;n operar&aacute; igualmente aun cuando se utilicen figuras no laborales, para caracterizar al contrato, y en tanto que por las circunstancias no sea dado calificar de empresario a quien presta el servicio&rdquo;.- El texto del art. 23 L.C.T. conduce a lo siguiente: el trabajador debe acreditar la prestaci&oacute;n de servicios. Probado este extremo, se presume la existencia de una relaci&oacute;n de dependencia, excepto que el demandado por las circunstancias, las relaciones o las causas que lo motiven demuestre lo contrario. De esta manera, entonces, se distribuye el &ldquo;onus probandi&rdquo; entre los litigantes de un pleito judicial cuando se ha desconocido la existencia misma de la relaci&oacute;n laboral por parte del accionado.- Seg&uacute;n Juan Carlos Fern&aacute;ndez Madrid: &ldquo;...La presunci&oacute;n que establece el art. 23 tiende a facilitar la prueba de la existencia del contrato: el trabajador debe probar la prestaci&oacute;n de los servicios para otro y a este &uacute;ltimo le corresponder&aacute; acreditar que esos servicios no son laborales. La presunci&oacute;n responde a la naturaleza de las cosas y expresa el principio protectorio." (Conf. &ldquo;Tratado pr&aacute;ctico de derecho del trabajo&rdquo;, T. I., p&aacute;g. 632, Ed. La Ley).- Como bien lo afirmaba, tambi&eacute;n, la Dra. Estela M. Ferreir&oacute;s, la presunci&oacute;n del art. 23 L.C.T. es una derivaci&oacute;n del &ldquo;principio protectorio&rdquo; de rango constitucional y se vincula con el principio de &ldquo;facilitaci&oacute;n de la prueba&rdquo; en el &aacute;mbito procesal.- Por lo tanto, una vez que el trabajador prueba el hecho de &ldquo;la prestaci&oacute;n de servicios&rdquo;, surge ministerio legis, una presunci&oacute;n a favor de sus dichos, que de no ser desvirtuada por el accionado en forma fehaciente, se tendr&aacute; por cierto lo por &eacute;l afirmado.- Comparto la opini&oacute;n del Dr. Rodolfo Cap&oacute;n Filas, seg&uacute;n el cual al trabajador le basta probar, tal como lo prescribe la norma legal, la prestaci&oacute;n del servicio para que se torne operativa la presunci&oacute;n del art. 23 R.C.T., no siendo necesario, obviamente, que acredite que ello lo fue en condiciones de dependencia.- Adem&aacute;s, considero oportuno resaltar para el caso, el segundo p&aacute;rrafo de la norma del art. 23 L.C.T., el cual es claro en relaci&oacute;n a que la presunci&oacute;n &ldquo;operar&aacute; igualmente aun cuando se utilicen figuras no laborales&rdquo;. Por lo tanto, no basta para excluir a alguien de la presunci&oacute;n del art. 23 L.C.T. calificar la vinculaci&oacute;n con una figura no laboral, disfrazarla, actuando de mala fe o no, bajo el ropaje de una situaci&oacute;n distinta a la real. El principio de realidad implica que lo relevante es lo que sucedi&oacute; realmente, y no lo que las partes lealmente o no pudieron creer que ocurr&iacute;a. Lo verdaderamente importante es lo que acontece en la realidad, con abstracci&oacute;n de la voluntad de las partes, que pueden haber obrado honestamente o no, siendo irrelevante el elemento subjetivo de los interesados, para aprender lo que aut&eacute;nticamente aconteci&oacute; en la realidad.- As&iacute;, la Corte Suprema de Justicia de la Naci&oacute;n, ha fallado que: &ldquo;La naturaleza jur&iacute;dica de una instituci&oacute;n debe ser definida, fundamentalmente, por los elementos que la constituyen, con independencia del nombre que el legislador o los particulares le atribuyan, m&aacute;xime cuando cualquier limitaci&oacute;n constitucional que se pretendiese ignorar bajo el ropaje del nomen juris ser&iacute;a inconstitucional" (C.S.J.N., 01-09-09, &ldquo;P&eacute;rez, An&iacute;bal c. Disco S.A.&rdquo;).- Entiendo que las pruebas acompa&ntilde;adas por el demandado, no han logrado desvirtuar la operatividad de la presunci&oacute;n del art. 23 L.C.T., y que la actora ha demostrado la prestaci&oacute;n ininterrumpida de servicios a su favor, ratificando la convicci&oacute;n que sobre esta cuesti&oacute;n me he formado, no solo desde las presunciones rituales y sustanciales precedentemente referidas, sino tambi&eacute;n como dijera, a partir de los dichos de los testigos que declararon en el juicio, quienes refirieron expresamente haber visto a la Sra. SIAREZ desempe&ntilde;arse dentro de la panader&iacute;a de la demandada, las tareas realizadas, y la jornada cumplida.- </p>
<p>Por todo lo expuesto, y teniendo en cuenta que esta Sala Unipersonal resulta competente para entender en la presente causa, concluyo que con los elementos probatorios analizados precedentemente, merituados arm&oacute;nicamente con el resto de las pruebas rendidas, adem&aacute;s de las presunciones rituales y sustanciales existentes, ponderadas seg&uacute;n las reglas de la sana cr&iacute;tica racional (art. 69 C.P.L.), resuelvo que la relaci&oacute;n jur&iacute;dica habida entre el Sr. PABLO SOSA con los Sres. WALTER OMAR RIOS y ANGEL JUAN RIOS fue la de un contrato de trabajo subordinado de TEMPORADA, desempe&ntilde;&aacute;ndose el actor como OBRERO GENERAL DEL GALPON, de jornada completa, del CCT 319/99, desde el d&iacute;a 07.10.2002 hasta el d&iacute;a 10.03.2017.- La soluci&oacute;n en el sentido apuntado encuentra adem&aacute;s soporte en la regla del &ldquo;in dubio pro operario&rdquo; con recepci&oacute;n normativa en las disposiciones del art.9 L.C.T. 2do. Parr.; y con sustento en el mismo, entiendo que es la m&aacute;s equitativa y funcional a los extremos en an&aacute;lisis.</p>
<p>A LA SEGUNDA CUESTION EL Dr. CESAR AUGUSTO RUMBO DIJO:</p>
<p>1. Admitida la existencia y extensi&oacute;n de la relaci&oacute;n laboral entre la actora y las demandadas, y a los fines de resolver la causa judicial, se impone el an&aacute;lisis en primer t&eacute;rmino, de la legalidad del despido indirecto dispuesto por la actora y, en segundo t&eacute;rmino, la procedencia o no de los distintos conceptos y valores que han sido demandados en autos.- Legalidad del Despido Indirecto.</p>
<p>2. Del intercambio postal habido entre las partes, advierto con claridad que la actora ha emplazado debidamente a las incoadas al pretender tutelar sus derechos laborales vulnerados, guardando coherencia y pertinencia los hechos relatados, el derecho invocado, y su constataci&oacute;n probatoria en este proceso. La lisa y llana negativa de existencia de relaci&oacute;n laboral, ha legitimado al trabajador a denunciar indirecta y causadamente el v&iacute;nculo laboral encubierto que sostuvo.- El art. 242 de la L.C.T. faculta a los Jueces para evaluar las causas del despido (directo o indirecto) y establece las pautas que &ldquo;prudencialmente&rdquo; deber&aacute;n tener en consideraci&oacute;n, esto es, &ldquo;el car&aacute;cter de las relaciones que resultan de un contrato de trabajo&rdquo; y &ldquo;las modalidades y circunstancias personales en cada caso&rdquo;.- </p>
<p>En forma coincidente, la Suprema Corte de Justicia de la Provincia, ha manifestado que el p&aacute;rrafo 2&ordm; del art. 242 de la L.C.T. otorga al Tribunal de M&eacute;rito una facultad discrecional en cuanto dispone que, para conceptualizar la injuria laboral, debe valorarse prudencialmente las circunstancias personales de cada caso (LS. 188-123). Que: &ldquo;&hellip; el concepto de injuria laboral se configura por la concurrencia de tres elementos: 1) existencia de un hecho o acto injurioso imputable a una de las partes, en perjuicio de la otra (y consistente en la inobservancia de obligaciones resultantes del contrato que, por su gravedad, impidan continuar la relaci&oacute;n); 2) reacci&oacute;n de la parte afectada por la injuria (es decir, denuncia del contrato por despido directo o indirecto); y 3) valoraci&oacute;n judicial de ambos factores, prudencialmente y a partir de las modalidades y circunstancias del caso.&rdquo; (LS. 193-255).- Es decir, que: &ldquo;&hellip; la proporcionalidad entre la injuria y el despido es una cuesti&oacute;n de hecho y de evaluaci&oacute;n probatoria, actividad propia y discrecional de los jueces de m&eacute;rito. Ellos, a trav&eacute;s de las reglas de la sana cr&iacute;tica deciden &ldquo;per se&rdquo; si una causal tiene la gravedad suficiente para motivar un despido con justa causa, quedando fuera del control del Tribunal de los recursos extraordinarios.&rdquo; (LS. 282-001, en el mismo sentido, LS. 242-291, LS. 303-488).- La L.C.T. ha adoptado, como regla, el sistema de la causal gen&eacute;rica, absteni&eacute;ndose de tipificar cuales son los incumplimientos que autorizan la denuncia del contrato, limit&aacute;ndose a establecer un par&aacute;metro a tener en cuenta por los jueces: el incumplimiento debe ser de tal gravedad que no permita la continuaci&oacute;n del contrato de trabajo.- En el sistema de la causa gen&eacute;rica queda librado a la &ldquo;prudencia judicial&rdquo; la valoraci&oacute;n de las circunstancias de cada caso para decidir si el incumplimiento puede considerarse de gravedad suficiente como para impedir la continuidad del contrato de trabajo, pues puede ocurrir que el Juez encuentre verificado el hecho invocado como incumplimiento y que, sin embargo, no lo juzgue de entidad suficiente como para justificar la ruptura del contrato. En tal hip&oacute;tesis, no admitir&aacute; la pretensi&oacute;n del empleado y no ordenar&aacute; el pago de las indemnizaciones de ley para los casos de despido justificados.- La doctrina y la jurisprudencia suelen emplear el vocablo &ldquo;injuria&rdquo; como sin&oacute;nimos de &ldquo;incumplimiento&rdquo;. Frente al &ldquo;incumplimiento grave&rdquo; por parte del empleador, el obrero puede extinguir el contrato de trabajo, pero tal decisi&oacute;n est&aacute; sujeta a los siguientes recaudos b&aacute;sicos: a) Contemporaneidad. b) Proporcionalidad y c) Notificaci&oacute;n por escrito (art. 243 L.C.T.)- En s&iacute;ntesis, a los fines de resolver la litis, tal como mencionara precedentemente, la prueba instrumental aportada por las partes, y la declaraci&oacute;n testimonial rendida, justifica la ruptura del contrato de trabajo por &uacute;nica responsabilidad del principal en los t&eacute;rminos de los arts. 242 y 246 L.C.T. y el apartamiento del principio de subsistencia, permanencia o continuidad del v&iacute;nculo laboral consagrado por el art. 10 L.C.T.- En efecto, he decidido que el auto despido indirecto justificado en que se coloc&oacute; el accionante oper&oacute; por las causales precedentemente mencionadas, ello es as&iacute; por entender que:</p>
<p>La falta de cumplimiento del empleador a las intimaciones cursadas por el trabajador y, m&aacute;xime cuando &eacute;stas tienen por objeto que se proceda a registrar correctamente la relaci&oacute;n laboral, es una causal que reviste la suficiente entidad y gravedad conforme lo prescripto por los arts. 242 y 246 L.C.T. como para que este se considere gravemente injuriado y se coloque en situaci&oacute;n de auto despido, dado que resulta inaceptable pretender que el obrero se mantenga en un v&iacute;nculo de trabajo cuando el empresario no da cumplimiento a obligaciones elementales del contrato laboral, como lo son las exigidas, en el sub examen, por los empleados en los emplazamientos a los que me he referido supra en lo que hace a su inscripci&oacute;n laboral.- Ahora bien, en el presente caso, y conforme las pruebas rendidas por la accionante en el litigio y que ser&aacute;n merituadas conforme las reglas de la sana cr&iacute;tica racional (art. 69 C.P.L.), he tenido por acreditado en el juicio que la relaci&oacute;n laboral de la actora no se encontraba registrada en legal forma, y que las empleadoras, no obstante estar debidamente notificada a tales efectos, se limitaron a no cumplir el emplazamiento cursado, lo que dio lugar a que la parte querellante se considerara gravemente agraviada y se colocara en situaci&oacute;n de auto despido justificado por su exclusiva culpa atento a los arts. 242 y 246 de la L.C.T.- </p>
<p>La falta de cumplimiento de la accionada de las obligaciones que le impon&iacute;a la L.C.T., correctamente y sin deficiencias, tales como, la de los arts. 52 y c.c. de la L.C.T., referido a la registraci&oacute;n del contrato de trabajo que conllevaba al incumplimiento del art. 79 de ese cuerpo legislativo, referido al deber de diligencia e iniciativa del empleador frente a los sistemas de la seguridad social, y que fueron expresamente requeridos por las actoras sin resultados positivos, a mi entender y como lo afirmara m&aacute;s arriba, constituyeron un agravio suficiente que habilit&oacute; la ruptura de la relaci&oacute;n laboral seg&uacute;n los art. 242 y 246 de la L.C.T. (Conf. &ldquo;Derecho del trabajo y de la seguridad Social&rdquo;, Antonio Vazquez Vialard, T. I., pag. 373/77; &ldquo;Despidos y suspensiones&rdquo;, Juan Carlos Fernandez Madrid y otros, T. 1, pag. 17).- </p>
<p>2. Por los fundamentos desarrollados en esta Cuesti&oacute;n, considero que el despido indirecto en que se coloc&oacute; el trabajador, resultan procedentes en funci&oacute;n de lo prescripto por los arts. 62, 63, 57, 78, 242 y 246 L.C.T., ello por cuanto la accionante ha probado en la contienda judicial los hechos constitutivos en los que sustent&oacute; su pretensi&oacute;n y las demandadas no han probado los hechos impeditivos o extintivos en que bas&oacute; su defensa o resistencia (art. 179 C.P.C. &ndash; art. 108 C.P.L.).- Procedencia de los rubros y montos reclamados en el cap&iacute;tulo liquidaci&oacute;n de la demanda:</p>
<p>3. Admitida la legalidad del despido indirecto con justa causa seg&uacute;n los arts. 242 y 246 L.C.T., se impone el examen y resoluci&oacute;n de los distintos rubros laborales y montos demandados conforme a la liquidaci&oacute;n practicada en la demanda.- A tales efectos, he considerado como fecha de ingreso, egreso, y categor&iacute;a profesional la denunciada en el escrito inicial, atento a las presunciones procesales y sustanciales activadas.- </p>
<p>Dicho esto, considero que la presente demanda prospera por los siguientes rubros laborales y montos:</p>
<p>2.1 RUBROS NO RETENIBLES: La procedencia de estos rubros deviene de la inexistencia probatoria del efectivo pago de los mismos por parte de la empleadora, y de las presunciones sustanciales y procesales que operan en contra de la demandada como ya se expresara.- </p>
<p>Asimismo, y trat&aacute;ndose de prestaciones de cumplimiento forzoso por el hecho de la prestaci&oacute;n de servicios, se produce un desplazamiento del peso probatorio, estando a cargo de la accionada acreditar que, efectivamente, cumpli&oacute; con el pago de las obligaciones en an&aacute;lisis, extremo este que no ha ocurrido en este proceso judicial mediante ninguna prueba id&oacute;nea (arts. 138 y 142 L.C.T.).- Por lo tanto proceden los siguientes rubros reclamados:</p>
<p>SALARIOS ENERO y FEBRERO de 2017: $ 26.910.- SAC 2015: $ 7.848,75.- SAC 2016: $ 7.848,75.- </p>
<p>2.2 RUBROS INDEMNIZATORIOS: Habiendo sido declarado procedente el despido indirecto justificado dispuesto por la actora, resultan procedentes los siguientes rubros:</p>
<p>Indemnizaci&oacute;n por despido: $ 121.095.- Indemnizaci&oacute;n sustitutiva de preaviso: $ 26.910.- Indemnizaci&oacute;n integraci&oacute;n mes de despido: $ 8.970.- (20 d.) Indemnizaci&oacute;n art. 97 LCT: $ 22.425.- Vacaciones no gozadas art. 156 LCT: $ 1.420,84.- (2.64 d.) Multa art. 8 Ley N&ordm; 24.013: $ 336.375.- Multa art. 15 Ley N&ordm; 24.013: $ 148.005.- Multa art. 2 Ley N&ordm; 25.323: $ 78.487,50.- En CONCLUSI&Oacute;N, la demanda prospera por la suma de $ 759.385,84.- Intereses.</p>
<p>Conforme lo dispuesto por el art. 82 del C&oacute;digo Procesal Laboral y art. 768 CCN, y en m&eacute;rito a los argumentos expuestos, corresponde aplicar intereses legales a los montos por los que prospera la demanda.- Respecto de la tasa de inter&eacute;s a aplicar, corresponde diferenciar los siguientes per&iacute;odos:</p>
<p>1) En el per&iacute;odo comprendido entre la fecha despido indirecto, el que aconteci&oacute; el d&iacute;a 10.03.2017, hasta el d&iacute;a 02.11.2017, deber&aacute; aplicarse la tasa activa cartera general nominal anual vencida a treinta d&iacute;as del Banco de la Naci&oacute;n Argentina (T.N.A.).- 2) A partir del d&iacute;a 03.11.2017 (de conformidad con lo normado por el art. 149 del C.P.C. que establece que la doctrina de la S.C.J.M. es de cumplimiento obligatorio para los Inferiores, este Tribunal debe sujetarse en la decisi&oacute;n del presente pronunciamiento a la jurisprudencia del plenario de la S.C.J.M. en la causa N&deg; 13-00845768-3/1, caratulado &ldquo;CITIBAN N.A. EN J: 28.144 &ldquo;LENCINAS, MARIANO c/CITIBANK N.A. P/ DESPIDO&rdquo; P/ REC.EXT.DE INCONSTIT.CASACION&rdquo;.) y hasta el d&iacute;a 01.01.2018 deber&aacute; aplicarse la tasa de inter&eacute;s para la l&iacute;nea de pr&eacute;stamos personales del Banco de la Naci&oacute;n Argentina, denominados de &ldquo;libre destino&rdquo; a 36 meses.- 3) Finalmente, teniendo en cuenta la entrada en vigencia de la Ley N&ordm; 9.041, a partir del d&iacute;a 02.01.2018 (art. 4) y hasta el d&iacute;a de su efectivo pago, corresponder&aacute; aplicar la tasa de inter&eacute;s moratoria equivalente a la evoluci&oacute;n de la serie de la Unidad de Valor adquisitiva (U.V.A.) que publica el Banco Central de la Rep&uacute;blica Argentina (conforme lo prev&eacute; su art. 1).- En funci&oacute;n de lo expresado, pract&iacute;quese liquidaci&oacute;n por Secretar&iacute;a teniendo en cuenta los par&aacute;metros indicados.- </p>
<p>A LA TERCERA CUESTION EL Dr. CESAR AUGUSTO RUMBO DIJO:</p>
<p>Costas.</p>
<p>Teniendo presente el principio chiovendano de la derrota, y de conformidad a lo previsto en el art. 31 del C.P.L. las costas se imponen solidariamente a los Sres. RIOS WALTER OMAR y RIOS ANGEL JUAN.- Con lo que se dio por terminado el acto, pas&aacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta.- MENDOZA, 14 de FEBRERO de 2019.</p>
<p>Y VISTOS: Esta Sala Unipersonal Resuelve:</p>
<p>I.- RECHAZAR la excepci&oacute;n de falta de legitimaci&oacute;n sustancial pasiva interpuesta por los demandados, y en consecuencia HACER LUGAR A LA DEMANDA iniciada por el Sr. PABLO SOSA, contra los Sres. WALTER OMAR RIOS y ANGEL JUAN RIOS, conden&aacute;ndolos a pagar la suma de PESOS SETECIENTOS CINCUENTA Y NUEVE MIL TRESCIENTOS OCHENTA Y CINCO CON 84/100 (759.385,84.-) con m&aacute;s sus intereses, por los siguientes conceptos: salarios enero y febrero de 2017; sac 2015 y 2016; indemnizaci&oacute;n por despido; indemnizaci&oacute;n sustitutiva de preaviso; indemnizaci&oacute;n integraci&oacute;n mes de despido; indemnizaci&oacute;n art. 97 lct; vacaciones no gozadas art. 156 lct; multas art. 8 y 15 Ley N&ordm; 24.013; y multa art. 2 Ley N&ordm; 25.323; en el t&eacute;rmino de los CINCO D&Iacute;AS de quedar firme la liquidaci&oacute;n a practicarse, conforme lo resuelto en el tratamiento de la SEGUNDA CUESTION. CON COSTAS A CARGO DE LOS DEMANDADOS, seg&uacute;n resulta de lo tratado en la TERCERA CUESTION.</p>
<p>II.- Pract&iacute;quese liquidaci&oacute;n por Secretar&iacute;a del Tribunal, de conformidad con las pautas detalladas al tratar la SEGUNDA CUESTION.- </p>
<p>III.- Diferir la regulaci&oacute;n de honorarios y determinaci&oacute;n de los gastos caus&iacute;dicos para la oportunidad de practicarse la liquidaci&oacute;n ordenada en el resolutivo precedente.- </p>
<p>COPIESE. REGISTRESE Y NOTIFIQUESE.- Firmado:</p>
<p>Cesar A. Rumbo Peregrina</p>
<p>&nbsp;</p>
</div>
		

<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">


// BIEN
var x = document.defaultView; //alert(x);
var w = x.innerWidth; //alert(w);
var h = x.innerHeight; //alert(h);
document.getElementById('fr').style.height = h + "px";

</script>

</body>
</html>
