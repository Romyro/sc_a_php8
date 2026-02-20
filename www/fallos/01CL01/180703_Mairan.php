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
<title>Mairan</title>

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
	<div class="expediente">MAIRAN MARCELA ROSANA C/ ASADORES ARGENTINOS S.A. P/ DESPIDO</div>
	<div class="fecha">03/07/2018</div>
	<div class="tribunal">PRIMERA C&Aacute;MARA DEL TRABAJO -  Mendoza </div>
		
	<div id="ediOrigen">
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-112917-AR | MJJ112917 | MJJ112917 </span></p>
			<p class="azul">LICENCIA POR ENFERMEDAD - PRIMAC&Iacute;A DE LA REALIDAD - IUS VARIANDI - REMUNERACI&Oacute;N - HORAS EXTRA - DESPIDO INDIRECTO - JORNADA LABORAL - RECHAZO DEL RECURSO</p>
			<p>La decisi&oacute;n de la empleadora de que la actora ingrese y egrese con una hora y media de diferencia no constituye un ejercicio abusivo del ius variandi..</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Corresponde rechazar los rubros indemnizatorios reclamados, pues en el caso el ius variandi efectuado por la demandada relativo al cambio de horarios entra dentro de las facultades organizacionales razonables del empleador, sin que haya llegado a ser abusivo; ello, pues no se ha llevado a la actora de un turno diurno a uno nocturno, ni se le han cambiado los d&iacute;as en que deb&iacute;a cumplir su labor, sino que s&oacute;lo se dispuso un ingreso y egreso con una hora y media de diferencia, sin que la trabajadora haya tampoco demostrado el perjuicio concreto que le causaba.</p> 
<p>2.-La percepci&oacute;n de horas extras, cuando son habituales, debe incluirse en la retribuci&oacute;n durante el periodo de licencia por enfermedad paga, puesto que el principio rector que establece el art. 208 de la LCT es que la remuneraci&oacute;n que debe percibir el trabajador no puede ser inferior a la que hubiese percibido de no haberse operado el impedimento.</p>
			</div>
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
<div id="texto" class="datos">
	<p><b>Fallo</b></p>
<p>En la ciudad de Mendoza, a los tres d&iacute;as del mes de Julio del a&ntilde;o dos mil dieciocho, se presentan en la Sala de Acuerdos los Se&ntilde;ores Jueces de la Excma. C&aacute;mara Primera del Trabajo, Dres. MARIA DEL CARMEN NENCIOLINI, ELCIRA GEORGINA DE LA ROZA y ALFREDO MILUTIN con el objeto de dictar sentencia definitiva en los autos n&ordm; de CUIJ: 13-01923523-2 (010401-47.831) caratulados "MAIRAN MARCELA ROSANA C/ ASADORES ARGENTINOS S.A. P/ DESPIDO" de los que, </p>
<p>RESULTA: </p>
<p>Que a fs. 69/77 comparece la actora MARCELA ROSANA MAIRAN por intermedio de su apoderado e interpone formal demanda contra ASADORES ARGENTINOS S.A. por el reclamo de la suma de $40.262,47 y/o lo que en m&aacute;s o en menos resultare de la prueba rendida, con m&aacute;s sus intereses legales y costas concepto de rubros no retenibles e indemnizatorios. </p>
<p>Relata que ingresa a trabajar en el restaurante denominado "El Patio de Jes&uacute;s Mar&iacute;a" de propiedad de la demandada, ubicado en el Barrio Dalvian, el 01-10-01, en la categor&iacute;a de "ayudante de cocina", con una jornada diaria de 4 hs., de Lunes a S&aacute;bados. Que a principios del a&ntilde;o 2009, fue operada de ves&iacute;cula, luego tuvo otro periodo de licencia por tener &uacute;lcera de est&oacute;mago. En el 2010, se le detecta otra enfermedad, diabetes, y tuvo otro periodo de licencia por enfermedad. Que la demandada mediante C.D. del 15-06-10 le comunica que comienza su periodo de reserva de puesto. La actora contesta mediante C.D. del 24-06-10 rechaza el comunicado, en cuanto que le correspond&iacute;an 12 meses pagos y que hab&iacute;an transcurrido s&oacute;lo 4 meses. Que luego, la demandada no le abon&oacute; los haberes de Agosto/10. Que remite la actora C.D. 24-09-10 emplazando fehacientemente a tales efectos. Que luego remite otra C.D. el 01-10-10 reclamando el pago de horas extras adeudadas desde Octubre/08 a Mayo/10. Que remite la trabajadora otra C.D.el 07-10-10 emplazando por &uacute;ltima vez al pago de salarios. Que la demandada responde en la C.D del 08-10-10 rechazando todo reclamo, que, como fue recibida por la actora vuelve a enviar la demandada otra C.D. el 15-10-10 y le comunica que se har&aacute; una Junta M&eacute;dica ante la Subsecretar&iacute;a de Tr. y Seg. Social, que nada se le adeuda por estar en periodo de reserva de puesto. Que luego, el 01-11-10 recibe el alta m&eacute;dica provisoria, concurre a trabajar el 04-11-10 y la empleadora le niega tares. Que remite otra C.D., el 05-11-10, que habi&eacute;ndosele negado el ingreso al establecimiento en su horario habitual de 19.30 a 23.30 hs., emplaza en 48 hs. a otorgar tareas en su categor&iacute;a, en su lugar habitual y en dicho horario de trabajo, bajo apercibimiento de despido. Que la empleadora remiti&oacute; dos despachos telegr&aacute;ficos, uno del 08-11-10, negando la existencia de horas extras e indicando el n&uacute;mero de expediente de la Subsecretar&iacute;a de Tr. y Seg. Social para la Junta M&eacute;dica. Por otro lado, ante la negativa de la trabajadora de acatar el horario estival, incumplimiento de &oacute;rdenes y des&oacute;rdenes que habr&iacute;a causado en el interior del establecimiento su concubino la sanciona con apercibimiento y la emplaza a cumplir tareas. En la otra C.D. del 09-11-10, la demandada, reitera que no se ha alterado ni tareas, ni lugar y que el horario estiva es de 21 hs. a 01 hs. y emplaza a su cumplimiento. Finalmente, la actora se da por despedida en la C.D. del 11-11-10 neg&aacute;ndose a acatar el nuevo horario, explica las causas de esa negativa y se da por despedida. </p>
<p>Plantea la inconstitucionalidad de la ley 7198, practica liquidaci&oacute;n, ofrece prueba y funda en derecho.- </p>
<p>Corrido el traslado de ley, a fs. 205/109 comparece la demandada ASADORES ARGENTINOS S.A. por intermedio de su apoderado y contesta. Solicita el rechazo del reclamo.Que ante el estado de salud de la trabajadora, se le solicit&oacute; revisi&oacute;n m&eacute;dica y se neg&oacute;. Su intenci&oacute;n era que fuese despedida, lo que concret&oacute; antes de concurrir a la Junta M&eacute;dica. Que cuando se present&oacute; a trabajar, lo hizo en horarios en los que el establecimiento estaba cerrado. Que al negarse a concurrir en el horario estival del establecimiento, incurri&oacute; en abandono de trabajo. </p>
<p>A fs. 114 se dicta el auto de admisi&oacute;n de pruebas. </p>
<p>A fs. 121 acepta el cargo el perito contador Carlos Arra, quien rinde informe a fs. 127/128. </p>
<p>A fs. 192 se celebra la audiencia de vista causa, se incorpora la prueba instrumental, se agrega memorial por escrito a fs. 228/241 la parte actora y a fs. 243 se llaman autos para dictar sentencia. </p>
<p>CONSIDERANDO: </p>
<p>PRIMERA CUESTION: RELACION LABORAL. </p>
<p>SEGUNDA CUESTION: RUBROS RECLAMADOS. </p>
<p>TERCERA CUESTION: COSTAS. </p>
<p>A LA PRIMERA CUESTION LA DRA. MARIA DEL C. NENCIOLINI DIJO: </p>
<p>La trabajadora invoca en apoyo de las pretensiones deducidas a trav&eacute;s de la presente causa, la existencia de una relaci&oacute;n laboral que la uni&oacute; con la demandada, por per&iacute;odos y categor&iacute;as por su parte denunciadas. </p>
<p>Estos extremos legales que recaen como peso probatorio del actor (art. 45 C.P.L.) no han sido objeto de controversia, por lo que, ello unido con la prueba rendida en autos me permiten tener por ciertas las invocaciones de la actora. </p>
<p>Debo concluir entonces que la actora se desempe&ntilde;&oacute; en la categor&iacute;a profesional de "ayudante de cocina" bajo las &oacute;rdenes de la demandada, desde el 01-10-01 hasta el 16-11-10, fecha en que se da por despedida, siendo regida la relaci&oacute;n por el C.C.T. 389/04 y supletoriamente por la L.C.T. ASI VOTO. </p>
<p>A LA SEGUNDA CUESTION LA DRA. MARIA DEL C. NENCIOLINI DIJO: </p>
<p>Paso a analizar la procedencia de los rubros reclamados por la actora conforme liquidaci&oacute;n de fs.32 vta. </p>
<p>La prueba rendida en autos consiste en: </p>
<p>Instrumental:a) CD cursadas entre las partes; </p>
<p>b) bonos de haberes; </p>
<p>c) certificados m&eacute;dicos de reposo del 02-01-10 por 72 hs. por gastritis aguda; </p>
<p>d) otro del 05-01-10 por diabetes por 7 d&iacute;as, </p>
<p>e) otro del 14-01-10 por 10 d&iacute;as; </p>
<p>f) otro del 22-01-10 por 10 d&iacute;as; </p>
<p>g) otro del 01-02-10 por 10 d&iacute;as; </p>
<p>h)otro del 11-02-10 por 10 d&iacute;as; </p>
<p>i) otro del 22-02-10 por 15 d&iacute;as; </p>
<p>j) otro del 09-03-10 por 15 d&iacute;as; </p>
<p>k) otro del 23-03-10 por 20 d&iacute;as; </p>
<p>l) otro del 13-04-10 por 7 d&iacute;as; </p>
<p>m) otro del 20-04-10 por 30 d&iacute;as; </p>
<p>n) otro del 10-05-10 por 48 hs.; </p>
<p>&ntilde;) otro del 15-05-10 por 10 d&iacute;as; </p>
<p>o) otro del 26-05-10 por 10 d&iacute;as; </p>
<p>p) otro del 01-06-10 por 10 d&iacute;as; </p>
<p>q) otro del 26-05-10 por 10 d&iacute;as; </p>
<p>r) otro del 01-06-10 por 10 d&iacute;as; </p>
<p>rr) otro del 15-06-10 por 10 d&iacute;as; </p>
<p>s) certificado de alta m&eacute;dica a partir de la fecha, del 22-10-10; </p>
<p>t) planilla de aportes y contribuciones a la seguridad social efectuados; </p>
<p>u) constancia de prestaci&oacute;n de desempleo del ANSES; </p>
<p>Testimonial: </p>
<p>ADOLFO RAUL GALVAN, dijo que "somos amigos, compa&ntilde;eros de trabajo desde el 2001 en El Patio de Jesus Mar&iacute;a.conozco a la demandada, trabaj&eacute; 6 a&ntilde;os y medio, me fui por problemas de sueldo, no me pagaban.hice juicio y llegue a un arreglo, no me impide decir la verdad. la actora estaba en la cocina, era ayudante.la vi hasta principios del 2007 y ella sigui&oacute; trabajando.no s&eacute; por qu&eacute; se fue.f&iacute;sicamente el jefe era Omar Gria, &eacute;l dec&iacute;a cuanto te pagaba de sueldo.el persona rotaba.hab&iacute;a en el supermercado Libertad, en el Dalvian y en Chacras de Coria.el horario de ingreso era a las 19 hs.generalmente hasta las 2 o 3 de la ma&ntilde;ana, no hab&iacute;a horario de salida fijo, era seg&uacute;n la tarea.fines de semana, Viernes S&aacute;bado y Domingo.hab&iacute;an horas extras no se nos pagaban.tambi&eacute;n hac&iacute;a un Mi&eacute;rcoles o Jueves cuando hab&iacute;a alguien enfermo o hab&iacute;a trabajo especial para adelantar.siempre fuimos compa&ntilde;eros aunque rotamos.tengo un restaurante en la cancha de Independiente Rivadavia y una vez la encontr&eacute; y adem&aacute;s me lo han dicho excompa&ntilde;eros." </p>
<p>Pericia contable: la perito se bas&oacute; solamente en la instrumental acompa&ntilde;ada a la causa y los acuerdos salariales del CCT de la actividad. Informa del pago de aportes y contribuciones a la seguridad social. Practica liquidaci&oacute;n de deuda. </p>
<p>Rubros no retenibles. </p>
<p>Haberes Agosto, Setiembre y Octubre/10. </p>
<p>La actora emplaz&oacute; al pago de los haberes del mes de Agosto/10 en la C.D. del 24-09-10 y reitera el emplazamiento en la C.D. del 01-10-10. </p>
<p>La demandada se niega al pago, invocando que la actora se encontraba en el periodo de reserva de puesto, conforme la C.D. que remitiera el 15-06-10, y que ya hab&iacute;a "excedido ampliamente el periodo establecido en el art. 208 de la LCT". </p>
<p>El art. 208 de la LCT establece, para el supuesto de un trabajador con m&aacute;s de 5 a&ntilde;os de antig&uuml;edad, un periodo de licencia paga por enfermedad inculpable de 6 meses.A trav&eacute;s de los &iacute;tems de los bonos de haberes se ha acreditado la actora que ten&iacute;a cargas de familia, en cuyo caso el plazo se duplica y tiene un periodo de 12 meses pagos de haberes por enfermedad inculpable. </p>
<p>Revisando los sucesivos certificados m&eacute;dicos acompa&ntilde;ados en calidad de prueba instrumental, se advierte que el primero de ellos data del 02-01-10 por gastritis aguda por 72 hs., otro del 05-01-10 por 7 d&iacute;as por diabetes, otro del 14-01-10 por 10 d&iacute;as; otro del 22-01-10 por 10 d&iacute;as; otro del 01-02-10 por 10 d&iacute;as; otro del 11-02-10 por 10 d&iacute;as; otro del 22-02-10 por 15 d&iacute;as; otro del 09-03-10 por 15 d&iacute;as; otro del 23-03-10 por 20 d&iacute;as; otro del 13-04-10 por 7 d&iacute;as; otro del 20-04-10 por 30 d&iacute;as; otro del 10-05-10 por 48 hs.; otro del 15-05-10 por 10 d&iacute;as; otro del 26-05-10 por 10 d&iacute;as; otro del 01-06-10 por 10 d&iacute;as; otro del 26-05-10 por 10 d&iacute;as; otro del 01-06-10 por 10 d&iacute;as; otro del 15-06-10 por 10 d&iacute;as. Todos estos, a excepci&oacute;n del primero por la misma dolencia: diabetes. </p>
<p>Teniendo en cuenta que el periodo de enfermedad por diabetes se inicia el 05-01-10, la actora ten&iacute;a derecho a la percepci&oacute;n de haberes por 12 meses hasta el 5 de Enero /11.Es decir que los haberes correspondientes a los meses de Agosto, Setiembre y Octubre/10 deb&iacute;an ser abonados, lo que totaliza la suma de $4.108,91. </p>
<p>Horas extras. </p>
<p>La actora era remunerada por media jornada de labor, de 19.30 a 22.30 hs., pero denuncia que trabajaba de Lunes a S&aacute;bados horas extras. </p>
<p>El testigo tra&iacute;do a la causa declar&oacute; que, efectivamente, la jornada a veces se extend&iacute;a hasta las 2 y 3 de la ma&ntilde;ana. </p>
<p>La perito contable informa que se le exhibieron las planillas horarias y que no tienen registradas horas extras. </p>
<p>Por importar un servicio laboral extraordinario deber&aacute; ser merituado en cotejo de las probanzas arrimadas a juicio que, seg&uacute;n lo tiene sostenido en forma pac&iacute;fica la jurisprudencia compartida por este Tribunal, deber&aacute; ser fehaciente, categ&oacute;rica, cabal y a cargo del accionante que es quien las invoca. </p>
<p>Estamos en presencia de lo que doctrinariamente se denomina jornada u hora suplementaria que es la que nace como extensi&oacute;n del horario de trabajo despu&eacute;s de cumplida la jornada legal (ocho horas diarias o cuarenta y ocho semanales seg&uacute;n el art.1 ley 11.544). </p>
<p>Como lo puntualizara ut-supra, la doctrina y la jurisprudencia son acordes al considerar que, trat&aacute;ndose precisamente de un trabajo extraordinario, debe el trabajador extremar minuciosamente los elementos de valoraci&oacute;n que permitan al juzgador tener por efectiva y precisamente probado el horario extra trabajado. Acreditado el servicio prestado en hora suplementaria nace el derecho a cobrar salarios con recargo por la misma, en tanto la jornada diaria o semanal de labor seg&uacute;n lo probado supere el tope legal. De no suceder ello, el trabajador carece de ese derecho, aunque las horas trabajadas hayan sido en d&iacute;as feriados o S&aacute;bados despu&eacute;s de las 13,00 hs. teniendo derecho aqu&eacute;l s&oacute;lo al descanso compensatorio Este criterio ha sostenido el Tribunal como as&iacute; tambi&eacute;n nuestra Suprema Corte de Justicia Provincial (n&ordm;48.019: PEDRO LOPEZ E HIJOS S.A. EN J. 20.478 MARTIN N. C/ PEDRO LOPEZ E HIJOS S.A. S/CAS.de fecha 2/07/91); la jurisprudencia nacional sentada a trav&eacute;s de lo resuelto en el plenario "D'Aloi, Salvador c/ Selsa" (T. y S.S VIII-439) y la doctrina de los autores (Juli&aacute;n Arturo De Diego "Jornada de trabajo y descanso pag.149 y sgtes.). </p>
<p>Efectuadas las consideraciones conceptuales gen&eacute;ricas, es preciso merituar en el caso concreto la existencia de las horas extras trabajadas por la actora de acuerdo a las probanzas rendidas en tal sentido, que en realidad se circunscribe &uacute;nicamente a los dichos de un &uacute;nico testigo tra&iacute;do a la causa. </p>
<p>Siguiendo el principio de primac&iacute;a de la realidad, debo tener por acreditada la existencia de horas suplementarias, teniendo en cuenta la declaraci&oacute;n testimonial tra&iacute;da a la causa y ante la falta de planillas horarias que debi&oacute; acompa&ntilde;ar la accionada a la causa. </p>
<p>Por otro lado, el CCT de la actividad en su art. 8.5 dispone que "el trabajo en d&iacute;as S&aacute;bados desde las 13 horas, domingos y feriados, seg&uacute;n el r&eacute;gimen de jornada que en cada caso se establezca, se abonar&aacute; en forma ordinaria, otorg&aacute;ndose oportunamente el correspondiente franco compensatorio. Si el empleador no otorgara el franco compensatorio en la forma prevista en la legislaci&oacute;n vigente, el trabajador tendr&aacute; derecho a hacer uso del mismo en la forma prevista por la LCT y exigir el pago de las horas trabajadas en dichos d&iacute;as como extraordinarias con los recargos establecidos en el art.201 de la LCT, el art. 5 de la ley 11.544 y el art. 13 del Decreto 16.115/33. </p>
<p>No habiendo quedado acreditado que a la actora se le otorgaran francos compensatorias de las horas extras trabajadas, las mismas son admitidas en la cantidad denunciada por la trabajadora en la liquidaci&oacute;n de su demanda.Se admiten al 50% en $1.283,34 y al 100% en $855,56. </p>
<p>Cabe aclarar que la percepci&oacute;n de horas extras, cuando son habituales como se ha demostrado en el caso que nos ocupa, debe incluirse en la retribuci&oacute;n durante el periodo de licencia por enfermedad paga, puesto que el principio rector que establece el art. 208 de la LCT es que la remuneraci&oacute;n que debe percibir el trabajador no puede ser inferior a la que hubiese percibido de no haberse operado el impedimento. </p>
<p>Rubros indemnizatorios. </p>
<p>Reclama la actora los rubros indemnizatorios devenidos del despido indirecto. </p>
<p>Paso a relatar la situaci&oacute;n f&aacute;ctica que culmina con el distracto. </p>
<p>Como consecuencia de su largo periodo de licencia por enfermedad, considerando que a&uacute;n estaba dentro del periodo de licencia paga, la actora remite C.D. el 24-09-10 emplazando a la demandada al pago de los haberes correspondientes al mes de Agosto/10. Reitera este emplazamiento el 01-10-10 y el 07-10-10 y tambi&eacute;n al pago de horas extras adeudadas. La demandada se niega al pago y rechaza el reclamo en la C.D. del 08-10-10, que fue reiterada el 15-10-10 por no haber sido recibida la primera, invocando que la trabajadora ya se encontraba en periodo de reserva de puesto. Niega la existencia de horas extras. </p>
<p>En este &uacute;ltimo despacho telegr&aacute;fico se le comunica a la actora que ha solicitado Junta M&eacute;dica ante la Subsecretar&iacute;a de Trabajo y Seguridad Social. </p>
<p>El dictamen de la Junta M&eacute;dica de fecha 28-12-10, refiere "paciente que presenta diabetes tipo II y crisis hipertensiva .Deber&aacute; continuar tratamiento m&eacute;dico en forma prolongada debido a que son patolog&iacute;as de car&aacute;cter cr&oacute;nico, hasta el alta definitiva o cumplir el a&ntilde;o de parte de enfermo". </p>
<p>Entiende el Tribunal que, a partir de este informe, la actora ten&iacute;a aptitud para volver a trabajar, sin tener el alta m&eacute;dica definitiva. </p>
<p>La actora asimismo obtiene el alta m&eacute;dica provisoria a trav&eacute;s de su m&eacute;dico tratante.Denuncia que concurre a trabajar y que le niegan tareas. </p>
<p>La actora entonces remite C.D. el 04-11-10 reclamando por el cambio de horario que se le habr&iacute;a efectuado y emplaza a que sea restituya a su horario habitual y su lugar de trabajo y tareas, en el Barrio Dalvian. </p>
<p>La demandada responde, rechazando el emplazamiento en la C.D. del 09-11-10 en los siguientes t&eacute;rminos ".usted no puede imponer el horario de trabajo que desee sino que debe atenerse a lo establecido por la empresa, todo ello conforme a lo facultado por los arts. 65,66 y 67 de la LCT, no ha modificado la modalidad ni el lugar de trabajo, debiendo realizarlo en horario establecido por razones estacionales, por la presente se la intima por &uacute;ltima vez a presentarse de 21.00 a 01.00 hs. en el domicilio habitual y a aceptar las &oacute;rdenes impartidas por su superior jer&aacute;rquico, bajo apercibimiento de incurrir en abandono.". Asimismo se le aplica una sanci&oacute;n de apercibimiento por haber insultado al superior". </p>
<p>La actora rechaza el despacho telegr&aacute;fico 11-11-10 en una extensa misiva en la que rechaza la sanci&oacute;n de apercibimiento, reitera su negativa al cambio de horario invocando que, al salir tan tarde tiene que tomar dos micros porque se har&iacute;a peligroso hacer parte del trayecto a pie. Que es un uso abusivo del ius variandi. </p>
<p>Remite otra C.D. el 16-11-10 d&aacute;ndose por despedida por no hab&eacute;rsele permitido la entrada al establecimiento en el horario que ten&iacute;a ella anteriormente y que textualmente dice: "Habiendo concurrido el d&iacute;a 11-11-10 en presencia de la Sra. Roxana Zamora a prestar tareas conforme lo solicitado por ustedes en la C.D. nro.045341614 y ante la negativa por parte del Sr.Marceloni a dejarme ingresar a prestar tareas argumentando que mi horario de tareas se hab&iacute;a modificado fij&aacute;ndose de 21 a 01 hs., me considero gravemente injuriada y despedida por su exclusiva culpa.". </p>
<p>Habiendo asumido el trabajador la decisi&oacute;n de dar por extinguido el v&iacute;nculo laboral, es carga probatoria de su parte acreditar que hubo justa causa de despido, es decir, injuria que permitan formar en la convicci&oacute;n del Juzgador la entidad suficiente del gravamen para adoptar la medida extrema. </p>
<p>El empleador posee la facultad de modificar las formas y modalidades de trabajo, en tanto esos cambios no importen un ejercicio irrazonable de esa facultad, ni causen perjuicio material ni moral al trabajador (art. 66 L.C.T.). </p>
<p>Debe entonces merituarse en el caso que nos ocupa si: a) se han alterado las modalidades esenciales del contrato; b) si se ha causado o no un perjuicio material y/o moral al trabajador y c) que no haya importado un ejercicio irrazonable de esta facultad. </p>
<p>Entiendo que en el caso que nos ocupa, y, atendiendo al principio de primac&iacute;a de la realidad, que no ha existido una verdadera modificaci&oacute;n en los elementos estructurales del contrato de trabajo, sino que ha existido la misma modalidad en la prestaci&oacute;n de tareas y lugar de trabajo desde el inicio de la relaci&oacute;n. </p>
<p>El cambio de horario, que invoca como un ius variandi abusivo, puede significar una alteraci&oacute;n esencial del contrato de trabajo o. por el contrario, conceptualizarse como una modificaci&oacute;n accidental (no estructural) de las condiciones de labor, lo que ha de depender de la magnitud y calidad de la variaci&oacute;n impuesta. </p>
<p>En el caso que nos ocupa, estimo que el ius variandi efectuado por la empleadora entra dentro de las facultades organizacionales razonables del empleador, sin que haya llegado a ser abusivo. </p>
<p>No se ha llevado a la actora de un turno diurno a uno nocturno, ni se le han cambiado los d&iacute;as en que deb&iacute;a cumplir su labor.S&oacute;lo se dispuso un ingreso y egreso con 1 hora y &frac12; de diferencia, sin que la trabajadora haya tampoco demostrado el perjuicio concreto que le causaba. </p>
<p>Se rechazan los rubros de indemnizaci&oacute;n por antig&uuml;edad, omisi&oacute;n de preaviso, integraci&oacute;n mes de despido, S.A.C. s/ preaviso, S.A.C. s/ integraci&oacute;n mes de despido (arts. 232, 245,246 y conc. LCT). </p>
<p>Multa art. 2 ley 25.323. </p>
<p>El rechazo de los rubros indemnizatorios emergentes del despido, implican el rechazo de esta multa. </p>
<p>Falta de percepci&oacute;n del fondo de desempleo. </p>
<p>Seg&uacute;n las constancias del ANSES obrante a fs.173, la actora ha accedido a este beneficio. </p>
<p>Multa art. 132 bis LCT. </p>
<p>Los aportes han sido retenidos y han sido depositados por la empleadora al organismo respectivo. Ello surge del informe contable rendido en autos y tambi&eacute;n del informe de la AFIP agregado a fs. 149/160 de autos. Se rechaza esta multa. </p>
<p>En consecuencia la demanda prospera en la suma de $6.247,81 con m&aacute;s sus intereses legales desde el 16-11-10 y hasta el efectivo pago de la deuda. </p>
<p>Intereses. </p>
<p>Seg&uacute;n lo dispuesto por el art. 82 del CPL y art. 768 del CCCN, corresponde determinar los intereses a aplicar a l capital de condena. </p>
<p>Siguiendo los lineamientos del fallo plenario de nuestro SCJ "Citbank N.A. en J. 28.144 caratulados "Lencinas Mariano c/ Citibank NA P/ Despido p/ Rec. Inc. y Cas.", doctrina obligatoria seg&uacute;n lo dispuesto por el art. 151 del CPC y T., se determina que a partir de su dictado resultar&aacute; aplicable la tasa de libre destino a 36 meses del BNA. Tasa que funciona como tope, correspondiendo a los tribunales inferiores verificar los fundamentos de su aplicaci&oacute;n a cada caso concreto. En virtud de ello, advierto que la tasa actual de inter&eacute;s cubre la p&eacute;rdida adquisitiva de la moneda. Sin que ello me impida en ciertos casos evaluar la conducta de la accionada durante el proceso.En este caso concreto, la tasa aplicable es la tasa activa cartera general nominal anual vencida a treinta d&iacute;as del Banco de la Naci&oacute;n Argentina (T.N.A.). Adem&aacute;s, no existen &iacute;ndices inflacionarios ni justificaci&oacute;n que motiven la aplicaci&oacute;n de una mayor. Por &uacute;ltimo a partir del 1 de Enero de 2018 corresponde la aplicaci&oacute;n de la tasa prevista en la ley 9.041. ASI VOTO. </p>
<p>Los Dres. Elcira Georgina de la Roza y Alfredo Milutin dijeron que por sus fundamentos se adhieren al voto que antecede. </p>
<p>A LA TERCERA CUESTION LA DRA. MARIA DEL C. NENCIOLINI DIJO. </p>
<p>Las costas, siguiendo el principio chiovendano de la derrota se imponen a la demandada en los rubros que prosperan y la actora respecto de los rubros que se rechazan (art. 31.C.P.L y 36 C.P.C.C y T.) ASI VOTO. </p>
<p>Los Dres. Elcira Georgina de la Roza y Alfredo Milutin dijeron que por sus fundamentos se adhieren al voto que antecede. </p>
<p>Con lo que se dio por terminado el acto, pas&aacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta. </p>
<p>MENDOZA, 3 de Julio de 2.018. </p>
<p>Y VISTOS </p>
<p>El Tribunal en Acuerdo </p>
<p>RESUELVE: </p>
<p>I.- Declarar en este caso concreto la inconstitucionalidad de la ley 7198. </p>
<p>II.- Hacer lugar parcialmente a la demanda interpuesta por MARCELA ROSANA MAIRAN contra ASADORES ARGENTINOS S.A. condenando a esta &uacute;ltima a abonar en el plazo de CINCO DIAS de notificado el presente resolutorio, la suma de pesos SEIS MIL DOSCIENTOS CUARENTA Y SIETE con 81/100 ($6.247,81) por los conceptos de Haberes Agosto, Setiembre y Octubre/10 y horas extras, CON COSTAS A CARGO DE LA DEMANDADA. </p>
<p>III.- RECHAZAR los rubros de indemnizaci&oacute;n por antig&uuml;edad y omisi&oacute;n de preaviso, integraci&oacute;n mes de despido, Falta de percepci&oacute;n Fondo de desempleo, SAC s/ preaviso, SAC s/integraci&oacute;n mes de despido, Multa art. 132 bis de la LCT y Multa art.2 ley 25.323, los que al solo efecto del c&aacute;lculo de las costas se determinan en la suma de pesos VEINTITRES MIL SETECIENTOS TREINTA Y TRES ($23.733,00) con m&aacute;s sus intereses legales, CON COSTAS A CARGO DE LA ACTORA. </p>
<p>IV.- Firme que sea la presente, pase al Departamento Contable para practicar liquidaci&oacute;n de deuda y oportunamente se regulen los honorarios de los letrados y perito intervinientes. </p>
<p>V.- Emplazar a la demandada en el plazo de CINCO DIAS a abonar Aportes jubilatorios y Derecho Fijo Colegio de Abogados y Tasa de Justicia en el plazo de TREINTA DIAS en proporci&oacute;n al monto que se admite y a la actora a pagar en el plazo de CINCO DIAS Aportes Jubilatorios y Derecho Fijo Colegio de Abogados en proporci&oacute;n al monto que se rechaza del reclamo, bajo apercibimiento de ley. </p>
<p>C&Uacute;MPLASE, NOTIF&Iacute;QUESE Y REG&Iacute;STRESE. </p>
<p>DRA. ELCIRA GEORGINA DE LA ROZA </p>
<p>Camarista </p>
<p>DR. ALFREDO EDUARDO MILUTIN </p>
<p>Camarista </p>
<p>DRA. MARIA DEL CARMEN NENCIOLINI </p>
<p>Camarista</p>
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
