<?php
include("../funciones/ip.php");
$edi="laley";
$Ip = getRealIpAddr();
//$Ip=1;
switch($edi){
	case "actualidad": $web="http://www.actualidadjuridica.com.ar"; break;
	case "eldial": $web="https://www.eldial.com"; break;
	case "erreius": $web="https://www.erreius.com/"; break;
	case "ij": $web="https://ar.lejister.com/index.php"; break;
	case "laley": $web="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1"; $mas=""; break;
	case "microjuris": $web = "http://ar.microjuris.com"; break;
	case "rubinzal": $web="http://www.rubinzalonline.com.ar"; break;
}//end switch
if($Ip==""){header("Location: $web"); exit; }

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Galeno</title>
<link href="/fallos/css/tablas.css" rel="stylesheet" type="text/css"/>
<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; font-size:14px; }

body{width:99%; margin:5px auto; border:1px solid #000; }

#contenedor{
margin:1px; 
border:1px solid #CCCCCC;
background-color:#FFFFFF;
color:#000000;
}

#descarga{
margin:0;
padding:5px 15px;
text-align:right;
/*border-top:6px solid #1E9DD0;
background-color:#1881AB;
*/
border-top:6px solid #666666;

background-color:#FF8000;
color:#FFFFFF;
}

#div.vetexto{
/*font-size:87.5%;*/
padding:20px;
text-align:justify;
border-top:0px solid #CCCCCC;
background-color:#FFFFFF;
}

#pie{
text-align:right;
font-size:68.8%;
padding:5px;}

div.cuadro{border:1px solid #ccc; width:90%; margin:20px auto; }
table{border:0px solid #000; width:100%; }

table tbody tr td{text-align:center; font-size:13px;
padding:2px 1px; border:1px solid #CCC; line-height:115%; border-bottom:0;}


#datos, #sumarios, #fallo, #hechos, #resolucion{padding:15px 4%; }
p{text-align:justify; }

p.origen{color:#FF8000; font-weight:bold; text-transform:uppercase; font-size:143%; padding:10px 0;  }
p.caratula{color:000000; font-weight:bold; text-transform:uppercase; font-size:120%; line-height:130%; padding:10px 0; }
p.editorial{color:#00000; font-weight:bold; padding:10px 0; font-size:120%; }
#fallo p/*, #sumarios p*/{line-height:150%; margin:2em 0; }
#datos p label{color:#999999; font-size:12px; font-weight:bold; }
#datos p a{color:#1881AB; font-size:inherit; font-weight:bold; }
div.tit{text-align:center; background-color:#1881AB; color:#FFFFFF; padding:5px 0; width:90%; margin:20px auto;  border:1px solid #1881AB; }
b{font-weight:bold; font-size:inherit; }

tr.encabeza{color:#0E4961; background-color:#E2E7E9;}
tr.encabeza td{padding:7px 0; border-bottom:0; }


p.tit{padding:5px 10px; color:#FFFFFF; }
p.txt{padding:10px; }
.subcr a{padding:10px; color:#FFFFFF; }

#resolucion p.tit{padding:10px; margin-bottom:10px; font-weight:bold; }
html body div#contenedor div#resolucion p{padding:5px; line-height:140%; }

#resolucion p.tit{color:#000000; font-size:120%; }
div div.subcolumns{background-color:#FFA200; }
.subcolumns .c10r .subcr a{cursor:pointer; }
</style>
</head>

<body>
<div id="contenedor">
	<div id="descarga">BIBLIOTECA MART&Iacute;N ZAPATA</div>
	<div id="datos">
		<p class="origen">Suprema Corte de Justicia de la Provincia de Mendoza, sala II</p>
	   	<p class="caratula">Galeno A.R.T. S.A. en J&deg; 26.459 &quot;Zapata, Elena Beatriz c/ Galeno A.R.T. S.A p/accidente&quot; s/ Recurso extraordinario provincial <br>
   	    &bull; 18/03/2019 </p>
		<p class="editorial">Thomsom Reuters - La Ley - Cita Online: AR/JUR/4394/2019</p>
	
		<p><br></p>
		<p><label>Voces:</label> 
		ACCIDENTE IN ITINERE - ASEGURADORA DE RIESGOS DEL TRABAJO - BUENA FE - BUENA FE PROCESAL - CONDUCTA TEMERARIA Y MALICIOSA - INDEMNIZACION POR FALLECIMIENTO DEL TRABAJADOR - LEY SOBRE RIESGOS DEL TRABAJO - MUERTE DEL TRABAJADOR</p>	
  </div>
  
  <div id="hechos" >
  	<div id="phechos" class="subcolumns">
		<div class="c90l"><p class="tit">HECHOS</p></div>
		<div class="c10r"><div class="subcr"><a id="ahechos" class="barra" onClick="cbiaVer(this.id)">[-]</a></div></div>
	</div>
   	<p class="txt" id="dhechos">La sentencia de C&aacute;mara hizo lugar a la demanda interpuesta por una persona por su propio derecho y por su hija -menor en ese momento-, y, en consecuencia conden&oacute; a una ART al  pago de una indemnizaci&oacute;n en raz&oacute;n del fallecimiento del c&oacute;nyuge y padre respectivamente, de las accionantes, acaecido como consecuencia del accidente in itinere. Adem&aacute;s, sostuvo que la conducta de la accionada hab&iacute;a sido temeraria y maliciosa y, por lo tanto, la conden&oacute; al pago de intereses punitorios. Contra tal decisi&oacute;n, el vencido interpuso recurso extraordinario provincial. La Suprema Corte de Justicia de Mendoza lo rechaz&oacute;.</p>
  </div>
  
  <div id="sumarios">
	<div id="psumari" class="subcolumns">
		<div class="c90l"><p class="tit">SUMARIOS</p></div>
		<div class="c10r"><div class="subcr"><a id="asumari" class="barra" onClick="cbiaVer(this.id)">[-]</a></div></div>
	</div>
	<div id="dsumari">
		<p class="txt">1 - La actitud de la demandada es francamente reprochable, debe ser reputada como temeraria y maliciosa y le corresponde abonar intereses punitorios en los t&eacute;rminos del art. 275 de la LCT, dado que, luego de que la esposa y la hija de un trabajador fallecido a ra&iacute;z de un accidente in itinere le solicitaran la prestaci&oacute;n por fallecimiento, aquella neg&oacute; su legitimaci&oacute;n -aun partidas mediante- y su procedencia, obligando a las actoras a transitar un largo camino judicial; m&aacute;s a&uacute;n cuando se trata de derechos alimentarios que surgen en situaciones de urgencia y necesidad y se trata de indemnizaciones tarifadas por la Ley de Riesgos del Trabajo 24.557.</p>
		
  	</div>
  </div>
  
  <div id="resolucion">
  	<p class="tit">TEXTO COMPLETO</p>
	<p>Causa N&deg; 13-04336432-9/1((020402-26459))</p>
<p>Mendoza, marzo 18 de 2019.</p>
<p> <em>Antecedentes</em>:</p>
<p>A fs. 14/21 Galeno Aseguradora de Riesgos del Trabajo (ART), por intermedio de su apoderado, Dr. Arturo Erice Argumendo, interpuso recurso extraordinario provincial contra la sentencia dictada a fs. 161 y siguientes de los autos N&deg; 26.459 caratulados &ldquo;Zapata, Elena Beatriz c. Galeno A.R.T. SA p/ accidente&rdquo;, originarios de la Excma. C&aacute;mara Primera del Trabajo de la Segunda Circunscripci&oacute;n Judicial.</p>
<p>A fs. 31/32 se admiti&oacute; formalmente el recurso interpuesto, se orden&oacute; la suspensi&oacute;n de los procedimientos en la causa principal en lo que result&oacute; materia de agravio y, se corri&oacute; traslado a la parte contraria quien contest&oacute; 38/40 y 42/44 de autos.</p>
<p>A fs. 52/53 se agreg&oacute; el dictamen del Procurador General quien aconsej&oacute; el rechaz&oacute; del recurso interpuesto.</p>
<p>A fs. 58 se llam&oacute; al Acuerdo para sentencia y, se dej&oacute; constancia del orden de estudio de la causa por parte de los Se&ntilde;ores Ministros del Tribunal.</p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
<p>1&ordf; &iquest;Es procedente el recurso interpuesto? 2&ordf; En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde? &nbsp;3&ordf; Pronunciamiento sobre costas.</p>
<p>1&ordf; cuesti&oacute;n. &mdash; El doctor <em>Adaro</em> dijo:</p>
<p>I. La sentencia de C&aacute;mara hizo lugar a la demanda interpuesta por Elena Beatriz Zapata por su propio derecho y por su hija &mdash;menor en ese momento&mdash; y en consecuencia conden&oacute; a Galeno Aseguradora de Riesgos del Trabajo (ART) SA al pago de la indemnizaci&oacute;n all&iacute; determinada en raz&oacute;n del fallecimiento del Sr. Miguel Angel Quiroga, c&oacute;nyuge y padre respectivamente, de las accionantes, acaecida como consecuencia del accidente in itinere que sufri&oacute; el d&iacute;a 22/10/2016.</p>
<p>Para as&iacute; decidir y en lo que aqu&iacute; interesa, el Tribunal de origen argument&oacute;:</p>
<p>1. Los elementos f&aacute;cticos, tales como la existencia del contrato de trabajo, el accidente y su naturaleza in itinere, legitimidad de las actoras, salario percibido y rubros reclamados se tuvieron por acreditados en m&eacute;rito a las pruebas rendidas en autos y adem&aacute;s por el reconocimiento que efectu&oacute; la demandada en un acuerdo de litis celebrado previo a la audiencia de vista de la causa. (fs. 157/158 de los ppales.)</p>
<p>2. El &uacute;nico punto que no incluy&oacute; el acuerdo fue la aplicaci&oacute;n de la tasa de inter&eacute;s aplicable al capital. As&iacute; mientras la actora solicit&oacute; la tasa establecida por el fallo "Cruz" de esta Sala; la demandada sostuvo la aplicaci&oacute;n de los intereses fijados por la Ley 7198. El tribunal resolvi&oacute; la cuesti&oacute;n siguiendo sus precedentes y en consecuencia dispuso que correspond&iacute;a aplicar la tasa para pr&eacute;stamos de libre destino a 36 meses que fija el Banco de la Naci&oacute;n Argentina vigente seg&uacute;n el per&iacute;odo de devengamiento de las utilidades que corresponda, desde la fecha del accidente &mdash;22/10/2016&mdash; hasta su efectivo pago. (&ldquo;Cruz&rdquo; sent. de fecha 15 de mayo de 2017 y &ldquo;Casanova&rdquo; sent. de fecha 02 de febrero de 2018; de este Tribunal).</p>
<p>3. Calific&oacute; como temeraria y maliciosa la conducta asumida por Galeno A.R.T. en los t&eacute;rminos del art. 275 de la Ley de Contrato de Trabajo, conforme lo peticionara la parte actora, y por ello sancion&oacute; a la demandada con la aplicaci&oacute;n de un inter&eacute;s de dos veces y media seg&uacute;n la norma autoriza.</p>
<p>a. Se&ntilde;al&oacute; que la aplicaci&oacute;n al caso de la justicia social, implica que frente al fallecimiento del trabajador ocasionado por un accidente laboral sus deudos sean urgentemente reparados en tal desgracia, pues hace al bienestar general que los miembros de la comunidad tengan la seguridad que, frente a las nefastas consecuencias que provoca el fallecimiento de un trabajador, existen y funcionan mecanismos de contenci&oacute;n que intentan nivelar el desfasaje que tal situaci&oacute;n genera en el n&uacute;cleo familiar de aquel.</p>
<p>b. Expres&oacute; que la demandada posee una incumbencia social ante la m&aacute;xima contingencia que representa la muerte en la comunidad laboral; sin perjuicio de la necesidad de mantener su apropiado nivel de capitalizaci&oacute;n.</p>
<p>Si bien debe custodiarse la solidez econ&oacute;mica-financiera del R&eacute;gimen de Riesgos del Trabajo para que se encuentre en condiciones de brindar r&aacute;pidamente la cobertura que corresponda seg&uacute;n el siniestro sufrido; cuando acontece la muerte del dependiente la cobertura &mdash;frente a la m&aacute;xima y m&aacute;s tr&aacute;gica de las contingencias que puede padecerse&mdash;, debe otorgarse en forma inmediata, urgente y eficaz.</p>
<p>c. Enfatiz&oacute; que la aseguradora de riesgos del trabajo es responsable de velar por la salud e integridad psicof&iacute;sica del trabajador y, en todo caso, debe reparar los da&ntilde;os (arts. 1 y 3 de ley 24.557 y art. 1 ley 26.773); conforme a ello si sus comportamientos obstaculizan la percepci&oacute;n de las indemnizaciones dispuestas por ley, deben ser sancionadas; precisando que la defensa de una ART debe ameritar s&oacute;lidos argumentos para considerar ajustada a derecho su conducta procesal.</p>
<p>d. Destac&oacute; que en el caso la accionada, notificada de la muerte del Sr. Quiroga, pas&oacute; de negar el accidente y la legitimaci&oacute;n de las actoras a finalmente sostener que el punto en discusi&oacute;n son los intereses aplicables al caso.</p>
<p>e. Indic&oacute; que todo el proceso transit&oacute; impulsado por las meras negativas de la demandada, articuladas sin la sustancia ni el contenido que permita afirmar la existencia de una adecuada fundamentaci&oacute;n que justifique la resistencia opuesta por &eacute;sta.</p>
<p>f. Resalt&oacute; que el accidente in itinere que cobr&oacute; la vida del Sr. Quiroga fue un evento, que por su gravedad, debi&oacute; ser tomado con la seriedad y responsabilidad que semejante desgracia exigi&oacute;. De ah&iacute; que no advirti&oacute; motivo que justifique haber empujado a las actoras a transitar de punta a punta este proceso, con lo cual la conducta procesal de la demandada, en todo el desarrollo de la presente causa, no se ajust&oacute; en ning&uacute;n momento a derecho.</p>
<p>II. Contra dicha decisi&oacute;n, Galeno A.R.T. SA, interpone recurso extraordinario provincial.</p>
<p>1 Funda su queja en los incisos c) y g) apartado II del art&iacute;culo 145 del CPCCyT y califica la resoluci&oacute;n de arbitraria por cuanto considera que la condena a la aseguradora de riesgos del trabajo a abonar los intereses punitorios establecidos por el art&iacute;culo 275 de la Ley de Contrato de Trabajo resulta violatoria de su derechos de propiedad y defensa en juicio.</p>
<p>2. Refiere que la conducta procesal de Galeno A.R.T. SA fue calificada como maliciosa y temeraria sin fundamento alguno. Que los argumentos otorgados por el tribunal de m&eacute;rito carecen de razonabilidad y no poseen sustento f&aacute;ctico y jur&iacute;dico que permitan entender a tal accionar como violatorio de la buena fe.</p>
<p>3. Alega que s&oacute;lo ha ejercido su derecho de defensa en el debido proceso y actuado en cada etapa procesal conforme a derecho.</p>
<p>4. Destaca que la sanci&oacute;n del art. 275 de la Ley del Contrato de Trabajo es de car&aacute;cter excepcional y de interpretaci&oacute;n restrictiva y que, por tal raz&oacute;n, su aplicaci&oacute;n debe realizarse con suma prudencia para no afectar su derecho de defensa en juicio. Cita jurisprudencia que avala su postura y formula reserva del recurso extraordinario federal.</p>
<p>III. El recurso no prospera.</p>
<p>1. En primer lugar, es de destacar que la calificaci&oacute;n de una conducta como temeraria o maliciosa es en principio una facultad privativa de los jueces de grado y por lo tanto no susceptible de revisi&oacute;n en instancia extraordinaria, salvo caso de arbitrariedad manifiesta o absurdo (SCBA, 24/05/2016, &ldquo;Loncoman&rdquo;, 25/0472012, &ldquo;J.S., M.O.&rdquo;, 01/12/2019, &ldquo;Marotta&rdquo;, entre otros). Esta facultad judicial incluso no queda supeditada a que lo soliciten las partes (SCBA, 05/06/2013, &ldquo;Volpe&rdquo;, 02/10/2002, &ldquo;Vilchez&rdquo;, entre otros).</p>
<p>2. Lo expuesto ser&iacute;a suficiente para disponer el rechazo del recurso. No obstante considero necesario realizar un an&aacute;lisis en concreto del caso de autos.</p>
<p>3. No puede ignorar el recurrente que el art. 22 del C&oacute;d. Proc. Civil (ley 2241) dispone: &ldquo;Los litigantes, sus representantes y abogados tienen el deber de actuar lealmente y con probidad, expresando al Tribunal los hechos verdaderos; pueden ser objeto de sanciones si se apartaren de estos principios y pasibles de da&ntilde;os y perjuicios que su actitud maliciosa y deslealtad ocasionare&rdquo;.</p>
<p>El nuevo C&oacute;digo Procesal Civil y Tributario (ley 9001) mantiene el texto transcripto y agrega que deben abstenerse de comportamientos dilatorios y maliciosos, a m&aacute;s que faculta al juez a ordenar lo necesario para evitar esa situaci&oacute;n abusiva o de temeridad y malicia. Tambi&eacute;n lo autoriza a fijar una indemnizaci&oacute;n a cargo de los responsables y/o aplicar sanciones.</p>
<p>Agrega la norma que deber&aacute; adem&aacute;s remitir copia de la resoluci&oacute;n al organismo que tenga a su cargo la matr&iacute;cula a fin de dejar constancia en el legajo del profesional, en su caso (art. 22, CPCCyT texto seg&uacute;n ley 9001).</p>
<p>Esta conducta que se exige es derivada del deber de probidad y lealtad que los sujetos del proceso deben atender &mdash;bajo apercibimiento de sanci&oacute;n&mdash; a fin de evitar entorpecer un proceso judicial con argumentos carentes de justificaci&oacute;n.</p>
<p>4. Coincido con el sentenciante de grado en que la actitud de la demandada en el caso, a la luz de la norma citada, es francamente reprochable.</p>
<p>Se&ntilde;alo a continuaci&oacute;n las conductas procesales concretas que resultan merecedoras de tal sanci&oacute;n.</p>
<p>a. Neg&oacute; la legitimaci&oacute;n de las actoras a pesar de que ellas presentaron a la Aseguradora de Riesgos del Trabajo (26/10/2016 cuatro d&iacute;as despu&eacute;s de haber ocurrido el fallecimiento) las partidas de matrimonio, nacimiento, y fallecimiento certificadas y copias de todos los DNI que acreditaban su legitimaci&oacute;n.</p>
<p>b. Este hecho (presentaci&oacute;n y recepci&oacute;n de esa documentaci&oacute;n) fue reconocido expresamente por la demandada en el acuerdo de litis previo a la vista de la causa (fs. 157/158) el d&iacute;a 15/03/2018.</p>
<p>c. Neg&oacute; al contestar demanda, la procedencia del pago &uacute;nico de la prestaci&oacute;n a pesar de la jurisprudencia consolidada de la Corte Suprema de la Naci&oacute;n en la causa &ldquo;Milone&rdquo; (Fallos: 327:4607) sin aportar ning&uacute;n argumento que justificara una revisi&oacute;n de esa doctrina legal.</p>
<p>d. Desconoci&oacute; e impugn&oacute; injustificadamente la documentaci&oacute;n certificada y legalizada por el Registro del Estado Civil y Capacidad de las personas.</p>
<p>e. Impugn&oacute; la liquidaci&oacute;n sin fundamento y oblig&oacute; a producir prueba innecesaria, tal como la pericia contable por la que solicit&oacute; se informara si Galeno ART hab&iacute;a abonado suma alguna en concepto de prestaciones dinerarias en los t&eacute;rminos de los arts. 18 y 19 de la Ley de Riesgos del Trabajo y cu&aacute;l era el ingreso base mensual (en adelante IBM) de Quiroga (lo que evidencia que no le asiste raz&oacute;n en conocer el ingreso cuando se le est&aacute; reclamando el m&iacute;nimo de la Resoluci&oacute;n 387/2016 Secretar&iacute;a de Seguridad Social del Ministerio de Trabajo, Empleo y Seguridad Social).</p>
<p>f. Todo ello oblig&oacute; a la actora y a sus hijas a transitar el largo proceso judicial donde, finalmente, a fs. 157/158 de los principales con fecha d&iacute;a 15 de marzo de 2018 la demandada a trav&eacute;s de un acuerdo de litis reconoci&oacute; la legitimaci&oacute;n activa de la actora, por s&iacute; y por su hija menor, al momento del accidente y reconoci&oacute; tambi&eacute;n que el d&iacute;a 26/10/2016 recibi&oacute; la documentaci&oacute;n requerida (partidas) mediante carta documento obrante a fs. 128 de los principales.</p>
<p>g. Semejante reconocimiento deja en claro que la demandada no se ajust&oacute; a la verdad al contestar demanda y por ello la C&aacute;mara en pleno juzg&oacute; que la conducta asumida por Galeno ART fue temeraria y maliciosa y dispuso la aplicaci&oacute;n de la sanci&oacute;n establecida en el art. 275 de la Ley de Contrato de Trabajo, por lo que no encuentro ning&uacute;n fundamento en el recurso interpuesto que permita modificar lo decidido en la instancia de grado.</p>
<p>5. Por el contrario, el recurrente reitera &mdash;lo cual quiere decir, vuelve a mentir&mdash; que las actoras nunca presentaron la documentaci&oacute;n correspondiente por lo que desconoc&iacute;a la calidad de derechohabientes de Elena Beatriz Zapata y Zamira Gabriela Quiroga y agrega que a su parte no le consta la veracidad de la documentaci&oacute;n acompa&ntilde;ada.</p>
<p>a. Este argumento resulta inadmisible frente al propio reconocimiento de la demandada formulado en el acuerdo de litis realizado el d&iacute;a 15/03/2018 (ver fs. 157/158 de los principales).</p>
<p>b. Para m&aacute;s, expresa que su parte, una vez recibida la notificaci&oacute;n de la sentencia de grado, consinti&oacute; la misma respecto del capital e intereses calculados a la tasa de inter&eacute;s a 36 meses, y solicit&oacute; los fondos de manera urgente, &ldquo;atendiendo a las necesidades del dinero para los derechohabientes y el car&aacute;cter alimentario de la indemnizaci&oacute;n, sin &aacute;nimo de dilatar y entorpecer el proceso judicial&rdquo;.</p>
<p>Las actoras expresaron que no se les hab&iacute;a abonado nada y ante la falta de prueba en autos, corresponde entender que la demandada no ha abonado todav&iacute;a la indemnizaci&oacute;n por muerte que se les adeuda a las actoras desde el 22 de octubre de 2016.</p>
<p>6. Es verdad que las sanciones a las partes deben ser impuestas de modo prudente a fin de no afectar la garant&iacute;a constitucional del derecho de defensa (art. 18 C.N.) (CSJN, 18/09/1990, &ldquo;Transportes Automotores Riachuelo SA c. Millard Juri&rdquo;. No obstante, adem&aacute;s de las conductas se&ntilde;aladas que justifican la sanci&oacute;n, conviene tener presente el art. 275 de la Ley del Contrato de Trabajo que expresamente ha previsto el supuesto referido a los reclamos por accidentes de trabajo y sanciona las conductas obstruccionistas o dilatorias atendiendo a las exigencias m&aacute;s o menos perentorias provenientes del estado de la v&iacute;ctima, la omisi&oacute;n de los auxilios indispensables en tales casos, o cuando sin fundamento, y teniendo conciencia de la propia sin raz&oacute;n, se cuestionase la existencia de la relaci&oacute;n laboral, se hiciesen valer actos cometidos en fraude del trabajador, abusando de su necesidad o inexperiencia o se opusiesen defensas manifiestamente incompatibles o contradictorias de hecho o de derecho.</p>
<p>La ley 26.696 introdujo en la &uacute;ltima parte de este art&iacute;culo otro supuesto que se refiere al incumplimiento de un acuerdo homologado en sede judicial o administrativa.</p>
<p>7. Del an&aacute;lisis de las constancias de la causa, se observa que la conducta de la parte demandada es una muestra indiscutible de un comportamiento opuesto a la lealtad y buena fe procesal, desde que excede los l&iacute;mites razonables de la defensa al desconocer la legitimaci&oacute;n de las actoras y la documentaci&oacute;n respaldatoria, cuando en realidad ella misma reconoci&oacute; despu&eacute;s, que le presentaron la documentaci&oacute;n y la da por v&aacute;lida (v. fs. 157/158). Se observa, en el caso una dilaci&oacute;n del proceso que no tiene justificaci&oacute;n.</p>
<p>8. M&aacute;s a&uacute;n cuando insiste en esta instancia con esos mismos argumentos que contradicen sus propios actos, que no abon&oacute; las prestaciones establecidas por la Ley de Riesgos del Trabajo debido a la morosidad y negativa de la parte actora de acreditar su car&aacute;cter de derechohabiente; cuando la propia parte reconoci&oacute; despu&eacute;s que la recibi&oacute; y por lo tanto la legitimaci&oacute;n estaba acreditada, antes de la iniciaci&oacute;n del juicio.</p>
<p>9. Ello me lleva a recomendar, a los abogados apoderados y patrocinantes que en el futuro se abstengan de acompa&ntilde;ar pretensiones tan notoriamente improcedentes porque, precisamente, el patrocinio obligatorio que la ley impone a los ciudadanos tiene por finalidad evitar este tipo de situaciones. El art. 31 del C&oacute;digo de &Eacute;tica profesional para Abogados y Procuradores recomienda al abogado que &ldquo;no debe abogar o aconsejar en causa manifiestamente injusta o contra disposici&oacute;n literal de la ley...&rdquo;</p>
<p>10. Los deberes de lealtad y probidad son exigibles tanto a los abogados como a la partes por lo que tambi&eacute;n es responsable Galeno ART de dilatar el pago a las actoras sin fundamento alguno. El comportamiento exigido se impone tanto a las partes como a los abogados y cuando esas pautas son infringidas, ya sea con un obrar temerario o malicioso o dilatando indebidamente el avance del juicio, se est&aacute; torciendo la justicia provocando un da&ntilde;o colectivo (Berizonce, Roberto Derecho Procesal Civil actual, Ed. Abeledo Perrot, Bs. As. 1999, p. 707).</p>
<p>11. M&aacute;s a&uacute;n cuando se trata de derechos alimentarios que surgen en situaciones de urgencia y necesidad y se trata de indemnizaciones tarifadas por la Ley de Riesgos del Trabajo 24.557. En tal sentido siempre se ha dicho que las indemnizaciones tarificadas otorgan una respuesta &aacute;gil frente a las necesidades de las v&iacute;ctimas de un accidente laboral (CSJN, &ldquo;Aguino, n A 2652, XXXVIII). Lo mismo surge del propio mensaje de elevaci&oacute;n de la ley 26.773 donde se refiere a la necesidad de proveer una reparaci&oacute;n integral y oportuna a quienes sufren las consecuencias de un siniestro. Por ello la caracter&iacute;stica de automaticidad en el acceso a las prestaciones por cuanto es sabido que el proceso judicial lleva a un prolongado dispendio (del Mensaje de elevaci&oacute;n que acompa&ntilde;a la ley 26.673).</p>
<p>12. Destaco que el tema se vincula directamente con la buena fe sobre el que tanto insiste el C&oacute;d. Civ. y Com. de la Naci&oacute;n en el art. 10 al disponer: Abuso del derecho. La ley no ampara el ejercicio abusivo de los derechos. Se considera tal el que contrar&iacute;a los fines del ordenamiento jur&iacute;dico o el que excede los l&iacute;mites impuestos por la buena fe, la moral y las buenas costumbres. El juez debe ordenar lo necesario para evitar los efectos del ejercicio abusivo o de la situaci&oacute;n jur&iacute;dica abusiva y, si correspondiere, procurar la reposici&oacute;n al estado de hecho anterior y fijar una indemnizaci&oacute;n.&rdquo;.</p>
<p>13. Como expresa Couture, la obligaci&oacute;n de decir verdad se impone desde que no es tan s&oacute;lo un precepto moral y de conducta, sino que existe como deber jur&iacute;dico impuesto por las normas positivas (Couture, Eduardo J. &ldquo;El deber de decir verdad en el juicio civil&rdquo;, LA LEY, Sup. Esp. P&aacute;ginas de Eduardo J. Couture en LA LEY 2008 (agosto), 01/01/2008, p. 37; Cita Online: AR/DOC/2225/2008).</p>
<p>14. El deber de decir verdad en el derecho positivo procesal se registra en el art. 22 del CPCCyT donde se impone el deber de lealtad, buena fe y de decir verdad se encuentra impuesto tanto para las partes y sus abogados con un texto que ya estaba en la misma norma del C&oacute;digo de Podetti y al que ahora s&oacute;lo se agregan: la responsabilidad tambi&eacute;n a los peritos y la facultad del juez de ordenar lo necesario para evitar una situaci&oacute;n abusiva o la temeridad o malicia e incluso la facultad de fijar indemnizaci&oacute;n a cargo de los responsables y remitir copia de la resoluci&oacute;n al organismo a cargo de la matr&iacute;cula.</p>
<p>15. En el caso de autos, puede ser que la aseguradora informara a su abogado que desconoc&iacute;a la legitimaci&oacute;n de las actoras, pero luego del reconocimiento formulado antes de la audiencia de vista de causa, resulta inadmisible que el apoderado recurra ante esta Corte con id&eacute;nticos argumentos con los que contest&oacute; demanda, desde que ya conoce la verdad. (Conf. &ldquo;Fader&rdquo; sent. de fecha 01 de diciembre de 2005, Sala I, SCJ de Mendoza).</p>
<p>16. La Corte Federal ha dicho que el juez de la causa debe exigir a las partes y terceros el cumplimiento estricto del deber de buena fe procesal adoptando las medidas necesarias para prevenir conductas obstruccionistas y en su caso, aplicar las sanciones que correspondiesen (CS, Grupo Clar&iacute;n y ots, 27/01/2012. AP/JU/3416/2012).</p>
<p>Los jueces deben ponderar la actitud de las partes en funci&oacute;n de las particularidades de la causa y con arreglo a los principios procesales que hacen a la lealtad y buena fe en el tr&aacute;mite de los procesos. (CS Farias, Helvecia v. Administraci&oacute;n nacional de la Seguridad Social, 10/08/1999).</p>
<p>17. Por las razones expuestas, propondr&eacute; al acuerdo la confirmaci&oacute;n de la sentencia de grado en cuanto ha sido cuestionada y la remisi&oacute;n de copia de esta sentencia a la Superintendencia de Riesgos del Trabajo a fin de que en su funci&oacute;n de superintendencia que por ley le corresponde, analice la conducta desplegada por la demandada en &eacute;stos y los autos principales.</p>
<p>As&iacute; voto.</p>
<p>Los doctores <em>Palermo</em> y <em>Valerio</em> adhieren por los fundamentos al voto que antecede.</p>
<p>2&ordf; cuesti&oacute;n. &mdash; El doctor <em>Adaro</em> dijo:</p>
<p>IV. Corresponde omitir pronunciamiento atento que se ha planteado para el caso de resolverse afirmativamente la cuesti&oacute;n anterior.</p>
<p>As&iacute; voto.</p>
<p>Los doctores <em>Palermo</em> y <em>Valerio</em> adhieren al voto que antecede.</p>
<p>3&ordf; cuesti&oacute;n. &mdash; El doctor <em>Adaro</em> dijo:</p>
<p>V. Atento el resultado a que se arriba en el tratamiento de las cuestiones que anteceden, corresponde imponer las costas a la recurrente vencida (art. 36 del CPCCyT).</p>
<p>As&iacute; voto.</p>
<p>Los doctores <em>Palermo</em> y <em>Valerio</em> adhieren al voto que antecede.</p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Segunda de la Excma. Suprema Corte de Justicia fallando en definitiva, se resuelve: 1&deg;) Rechazar el recurso extraordinario provincial interpuesto a fs. 14/21 por Galeno A.R.T. SA, contra la sentencia dictada a fs. 161 y siguientes de los autos N&deg; 26.459 caratulados &ldquo;Zapata Elena Beatriz c. Galeno A.R.T. SA p/ accidente&rdquo;, originarios de la Excma. C&aacute;mara Primera del Trabajo de la Segunda Circunscripci&oacute;n Judicial. 2&deg;) Remitir copia de esta sentencia a la Superintendencia de Riesgos del Trabajo, con domicilio en calle Sarmiento N&deg; 1962 Ciudad Aut&oacute;noma de Buenos Aires, a fin de que en su funci&oacute;n de superintendencia que por ley le corresponde, analice la conducta desplegada por la demandada en &eacute;stos y los autos principales. 4&deg;) Imponer las costas a la recurrente vencida (art. 36 del CPCCyT). 5&deg;) Regular los honorarios profesionales de los Dres. Arturo Erice Argumedo y Mar&iacute;a Laura Lagos, en conjunto, en el 5,46% de la base regulatoria actualizada que se establezca en la instancia de origen, conforme dicha base se encuentre comprendida en los distintos supuestos del art. 2 de la ley 9131 (Arts. 2, 3, 15 y 31 de la ley 9131). Consid&eacute;rese el art. 16 de dicha norma. 6&deg;) Regular los honorarios profesionales de los Dres. Ariel Navarro y Anabel Fern&aacute;ndez, en forma conjunta, en el 7,8% de la base regulatoria actualizada que se establezca en la instancia de origen, conforme dicha base se encuentre comprendida en los distintos supuestos del art. 2 de la ley 9131 (Arts. 2, 3, 15 y 31 de la ley 9131). Consid&eacute;rese el art. 16 de dicha norma. 7&deg;) En las regulaciones precedentes no se incluye el IVA, monto que &mdash;en su caso&mdash; deber&aacute; ser adicionado conforme a la subjetiva situaci&oacute;n de los profesionales beneficiarios frente al citado tributo (CS expte. 4120/200002 "Carinadu SA c. Banco de la Provincia de Buenos Aires", 02/03/2016). 8&deg;) Dar a la suma de pesos un mil setecientos cincuenta ($1.750), depositada a fs. 24, el destino previsto por el art. 47, inc. IV, del CPCCyT. Notif&iacute;quese. Of&iacute;ciese. <em>&mdash; Mario D. Adaro. &mdash; Omar A. Palermo. &mdash; Jos&eacute; V. Valerio.</em> </p>
    
  </div>
  
  
</div><!--contenedor-->
<script language="javascript" type="text/javascript">
function $(element) {
	var element = document.getElementById(element);
 	return element;
}
function cbiaVer(id){
	if(id.charAt(0)=="a"){
		var d = id.replace("a", "d"); 
		var p = id.replace("a", "p"); 
		var enlace = $(id).innerHTML; 
		var actual = enlace.substr(0, 3);
		if(actual=="[+]"){			//alert("si"); //return;	
			$(d).style.display = "block";
			$(id).innerHTML = enlace.replace("[+]", "[-]");
			$(p).style.backgroundColor = "#FFA200";
		}else{
			$(d).style.display = "none";
			$(id).innerHTML = enlace.replace("[-]", "[+]");
			$(p).style.backgroundColor = "#CCCCCC";
			
			
		}		
	}
	return;
}
</script>

</body>
</html>
