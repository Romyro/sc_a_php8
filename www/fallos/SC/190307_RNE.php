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
	case "laley": $web="https://informacionlegal.com.ar"; $mas=""; break;
	case "microjuris": $web = "http://ar.microjuris.com"; break;
	case "rubinzal": $web="http://www.rubinzalonline.com.ar"; break;
}//end switch
if($Ip==""){header("Location: $web"); exit; }

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html lang="es">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">	
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="../../minionpro/fuentes.css" rel="stylesheet">
<link href="../css/editoriales.css" rel="stylesheet">


<title>R. N. E.</title>

<style>

</style>

</head>

<body style="background-color:#FFffFF">

<div id="contenedor" style="background-color:#FFFFFF">
<div id="top">
	<h1>PODER JUDICIAL MENDOZA</h1>
	<h2>BIBLIOTECA &quot;MART&Iacute;N ZAPATA&quot;</h2>
</div><!--top-->	



<div class="datos">	
	<div class="expediente"> R., N. E. c/ Swiss Medical Group ART s/ Accidente</div>
	<div class="tribunal">Suprema Corte, Sala Segunda, Mendoza.</div>
	<div class="fecha">07/03/2019</div>
</div><!-- datos -->
		
<div id="ediOrigen" class="origen">	
<!--IJ / LEJISTER	-->  	
	<div id="ij">
		<div class="editorial"><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><img src="../images/editor/lejister218x34.png">- Cita:	IJ-DCCXLVIII-39</a></div>
		<p class="voces"><span class="eti">Voces: </span>Declaraci&oacute;n de Inconstitucionalidad - Incapacidad Sobreviniente - Intereses - Tasa de Inter&eacute;s - Aseguradoras de Riesgos de Trabajo - Superintendencia de Riesgos del Trabajo</p>		
		<div class="sumarios">
			<p class="eti">Sumarios</p>
			<ol>
				<li>Corresponde confirmar la sentencia que rechaz&oacute; el planteo de inconstitucionalidad del art. 12 de la Ley N&deg; 24.557 (en cuanto adopta los salarios del a&ntilde;o anterior a la primera manifestaci&oacute;n invalidante, a los fines del establecimiento de la base para el c&aacute;lculo del ingreso base mensual), luego de que un trabajador sufriera una incapacidad permanente del 65% a ra&iacute;z de un accidente de trabajo, en tanto que, en el recurso contra dicha decisi&oacute;n del a quo, no present&oacute; impugnaci&oacute;n alguna de las conclusiones principales del acto sentencial o de sus fundamentos aut&oacute;nomos con eficacia decisoria, sino que hizo una imprecisa remisi&oacute;n a una p&aacute;gina electr&oacute;nica a los fines de acreditar la base salarial pretendida, sin tan siquiera especificar a qu&eacute; rama del convenio corresponder&iacute;a esa remuneraci&oacute;n. </li>
				<li>S&oacute;lo cabe acudir a la declaraci&oacute;n de invalidez de una norma cuando no existe otro modo de salvaguardar alg&uacute;n derecho o garant&iacute;a amparado por la Constituci&oacute;n Nacional, donde, en tal hip&oacute;tesis, la repugnancia con la cl&aacute;usula constitucional debe ser manifiesta y, el agravio, aparecer &ldquo;&hellip;de forma clara, ostensible, seria y notoria&hellip;&rdquo;, por lo que &ldquo;&hellip;el afectado debe demostrar cabalmente la lesi&oacute;n constitucional sufrida&hellip;&rdquo;</li>
			</ol>                		
		</div><!--sumarios-->
	</div><!-- IJ -->	
</div><!--ediOrigen-->		

		
<div id="texto" class="texto">	<!--<p class="eti">Fallo</p>-->
	<p class="cen"><b><u>Suprema Corte de Justicia de Mendoza - Sala II</u></b></p>
	<p class="der">Mendoza, 7 de Marzo de 2019.-</p>
	<p style="text-align:center;"><strong>A N T E C E D E N T E S</strong></p>
<br>
<p>A fs. 15/28, N. E. R., por medio de su apoderado, Dr. &hellip;, interpuso recurso extraordinario provincial contra la sentencia glosada a fs. 265/276 de los autos N&deg; 45.808, caratulados: &ldquo;R., N. E. c/Swiss Medical Group A.R.T. p/ Accidente&rdquo;, originarios de la Excma. C&aacute;mara Tercera del Trabajo de la Primera Circunscripci&oacute;n Judicial.</p>
<p>A fs. 34 se admiti&oacute; formalmente el remedio intentado y se orden&oacute; correr traslado a la contraria, quien respondi&oacute; seg&uacute;n consta a fs. 41/48, mediante su representante, Dr. Luis Martinelli.</p>
<p>A fs. 51/52 obra dictamen del Sr. Procurador General quien, por las razones que expuso, se inclin&oacute; por la exclusiva recepci&oacute;n de la censura relativa a la tasa de inter&eacute;s elegida en el grado.</p>
<p>A fs. 57 se llam&oacute; al Acuerdo para sentencia con constancia del orden de estudio de la causa por parte de los Se&ntilde;ores Ministros del Tribunal.</p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
<p>P R I M E R A: &iquest;Es procedente el recurso interpuesto?</p>
<p>S E G U N D A: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>T E R C E R A: Pronunciamiento sobre costas.</p>
<p>SOBRE LA PRIMERA CUESTION EL DR. MARIO DANIEL ADARO, dijo:</p>
<p>I. La sentencia de C&aacute;mara admiti&oacute; la demanda intentada por N. E. R. En contra de Swiss Medical Group A.R.T. S.A., en concepto de indemnizaci&oacute;n prevista por el art. 14, apartado 2), inciso b) de la Ley de Riesgos del Trabajo N&deg; 24.557, por una incapacidad permanente del 65%, provocada por un accidente de trabajo sufrido el d&iacute;a 25/01/2012.</p>
<p>En lo que es de inter&eacute;s, el juzgador argument&oacute;:</p>
<p>1. El actor no demostr&oacute; el perjuicio que le irrogar&iacute;a la aplicaci&oacute;n del art. 12 de la Ley de Riesgos del Trabajo, en cuanto adopta los salarios del a&ntilde;o anterior a la primera manifestaci&oacute;n invalidante a los fines del establecimiento de la base para el c&aacute;lculo del Ingreso Base Mensual (I.B.M.).</p>
<p>De hecho, el actor remiti&oacute; a la p&aacute;gina web del Ministerio de Trabajo en forma imprecisa, sin especificar el link exacto de la b&uacute;squeda, ni qu&eacute; rama del convenio colectivo de trabajo corresponder&iacute;a. Por lo dem&aacute;s, tampoco efectu&oacute; c&aacute;lculos num&eacute;ricos en prueba de sus afirmaciones, ni utiliz&oacute; otros medios para apuntalar su planteo.</p>
<p>En consecuencia, siendo la declaraci&oacute;n de inconstitucionalidad la &uacute;ltima ratio del sistema jur&iacute;dico, la ausencia de acreditaci&oacute;n de la lesi&oacute;n concreta, impide receptar la tacha.</p>
<p>2. Los intereses moratorios aplicables al capital de condena se devengan desde la fecha del dictamen de Comisi&oacute;n M&eacute;dica (21/10/2013), seg&uacute;n la tasa prevista por la Resoluci&oacute;n 414/99 de la Superintendencia de Riesgos del Trabajo (tasa activa fijada por el Banco de la Naci&oacute;n Argentina).</p>
<p>II. Contra esta decisi&oacute;n, N. E. R. Interpone queja extraordinaria.</p>
<p>1. Al as&iacute; proceder, critica que se hubiese admitido s&oacute;lo parcialmente la declaraci&oacute;n de inconstitucionalidad del art. 12 de la Ley de Riesgos del Trabajo, lo que le ha provocado un grave perjuicio patrimonial.</p>
<p>Calcula que la invalidez del precepto conducir&iacute;a a admitir una base salarial de $16.800 y el consiguiente resarcimiento de $1.446.900 (v. Fs. 19), con m&aacute;s el adicional del art. 11 de la Ley de Riesgos del Trabajo ($80.000). Este relato num&eacute;rico pone de manifiesto a la pulverizaci&oacute;n de su derecho frente a una indemnizaci&oacute;n de $498.309,13, otorgada por el juez de m&eacute;rito.</p>
<p>Explica que fue despedido por el empleador en raz&oacute;n de la discapacidad f&iacute;sica que padece, por lo que la remuneraci&oacute;n de $16.800 &ndash;que pretende le sea aplicable- proviene del haber b&aacute;sico mensual de un &ldquo;Operario1&rdquo;, seg&uacute;n la escala que informa el Ministerio de Trabajo y/o publica la Uni&oacute;n Obrera Metal&uacute;rgica para las paritarias del a&ntilde;o 2018.</p>
<p>2. A continuaci&oacute;n, alega que los intereses moratorios deben computarse seg&uacute;n la tasa de libre disponibilidad a 36 meses determinada por el Banco de la Naci&oacute;n Argentina desde la primera manifestaci&oacute;n invalidante (25/01/2012) y hasta la entrada en vigor de la Ley provincial N&deg; 9.041.</p>
<p>A&ntilde;ade que la mora debe principiar seg&uacute;n lo normado por el art. 2&deg; de la Ley N&ordm; 26.773, del que resulta que los intereses moratorios deben devengarse desde que acaeci&oacute; el evento da&ntilde;oso.</p>
<p>3. A todo evento, persigue revocaci&oacute;n parcial de la sentencia, con declaraci&oacute;n de inconstitucionalidad del art. 12 de la Ley de Riesgos del Trabajo y adopci&oacute;n de tasa de inter&eacute;s de libre disponibilidad a 36 meses, seg&uacute;n el Banco de la Naci&oacute;n Argentina, y con dies a quo en el momento de la primera manifestaci&oacute;n invalidante. Formula expresa reserva de caso federal.</p>
<p>III. El recurso prospera parcialmente.</p>
<p>1. Por razones de orden metodol&oacute;gico, analizar&eacute; en primer t&eacute;rmino el agravio vinculado a la tasa escogida por el a quo en orden a la determinaci&oacute;n de los intereses moratorios, censura que prospera.</p>
<p>A. De hecho, ella encuentra favorable respuesta a la luz de la decisi&oacute;n de esta Sala reca&iacute;da en autos &ldquo;Cruz&rdquo; (S.C.J., S.II, expte. N&deg; 13-00844567-7/1, &ldquo;Cruz&rdquo;, sent. Del 15/05/2017).</p>
<p>En efecto, si bien, en principio, le asistir&iacute;a raz&oacute;n al Tribunal en cuanto a la procedencia de la tasa de inter&eacute;s fijada (art. 1&deg; de la Resoluci&oacute;n 414/99 de la Superintendencia de Riesgos del Trabajo) en actuaciones regidas por la Ley de Riesgos del Trabajo, y la inaplicabilidad del fallo Plenario &ldquo;Lencinas&rdquo; (expte. N&deg; 13-00845768-3, &ldquo;Lencinas&rdquo;, sent. Del 30/10/2017) en esta materia, por los argumentos expuestos en el fallo &ldquo;Cruz&rdquo;, al que me remito en honor a la brevedad, la norma ha devenido en inconstitucional (en cuanto a la tasa de inter&eacute;s moratorio que predispone), toda vez que no resulta resarcitoria del da&ntilde;o que provoca la mora.</p>
<p>B. A mayor abundamiento, conviene memorar que los casos comprendidos en la Ley de Riesgos del Trabajo quedan abarcados por lo que disponen las &ldquo;leyes especiales&rdquo;, a saber:</p>
<p>La Resoluci&oacute;n N&deg; 414/99 de la Superintendencia de Riesgos del Trabajo (art. 1&deg;) y la Ley N&ordm; 27.348 (art. 2&deg;), seg&uacute;n el &aacute;mbito temporal de vigencia de cada una de ellas y con independencia de la decisi&oacute;n pronunciada en autos &ldquo;Cruz&rdquo; por sufragio mayoritario.</p>
<p>Empero, cuando no exista norma aplicable, ni acuerdo de partes, referidos a los intereses, resultar&aacute;n aplicables los siguientes par&aacute;metros:</p>
<p>(i) Plenario &ldquo;Aguirre&rdquo; desde el 29/05/2009 y hasta el 29/10/2017, tal y como se decidi&oacute; por decisi&oacute;n de igual rango en el resolutivo 4&deg; del Plenario &ldquo;Lencinas&rdquo;.</p>
<p>(ii) Plenario &ldquo;Lencinas&rdquo;, a partir de su fecha (30/10/2017) y hasta el 01/01/2018, sin olvido de la obligaci&oacute;n de verificar si la tasa ah&iacute; establecida debe ser reducida en funci&oacute;n de particulares circunstancias acreditadas en el proceso (dispositivo 3&deg;).</p>
<p>(iii) Ley provincial N&deg; 9.041 (B.O. 02/01/2018) desde el d&iacute;a 02/01/2018 y en adelante.</p>
<p>C. En consecuencia, y si mi voto es compartido por mis distinguidos colegas de Sala, esta porci&oacute;n de la cr&iacute;tica se admite y el capital por el que prosper&oacute; la demanda ser&aacute; actualizado seg&uacute;n la tasa fijada el Banco de la Naci&oacute;n Argentina (&ldquo;Naci&oacute;n personales libre destino&rdquo;) a 36 meses, seg&uacute;n corresponda en cada per&iacute;odo de su vigencia.</p>
<p>2. El tramo del reproche centrado en la fecha de inicio de los intereses moratorios no ser&aacute; receptado, en raz&oacute;n de lo decidido por este Cuerpo en pleno en autos &ldquo;Navarro&rdquo; (v. Sent. del 14/05/2015, LS 478-042) y numerosos precedentes de la Corte Suprema de Justicia de la Naci&oacute;n (v. C.S.J.N., &ldquo;Esp&oacute;sito&rdquo;, Fallos: 339:781; doctrina legal reiterada en expte. N&deg; 2085/2017/RH001, &ldquo;Su&aacute;rez&rdquo;, sent. Del 06/11/2018; expte. N&deg; 2387/2017/RH001, &ldquo;Torres&rdquo;, sent. Del 06/11/2018; expte. N&deg; 2086/2017/RH001, &ldquo;Morilla&rdquo;, sent. Del 06/11/2018; expte. N&deg; 2357/2017/RH001, &ldquo;Orme&ntilde;o&rdquo;, sent. Del 06/11/2018; expte. N&deg; 1713/2017/RH001, &ldquo;Rodr&iacute;guez&rdquo;, sent. Del 23/10/2018, entre muchos otros).</p>
<p>De correlato con la doctrina legal as&iacute; establecida, y en raz&oacute;n de que el accidente que dio origen a la presente causa es de data anterior (25/01/2012) a la entrada en vigor de la Ley N&ordm; 26.773 (B.O. 26/10/2012), no corresponde hacer lugar a la aplicaci&oacute;n del art. 2&deg; de la Ley referida.</p>
<p>3. Finalmente, el cuestionamiento vinculado a la tacha de inconstitucionalidad del art. 12 de la Ley de Riesgos del Trabajo no es de recibo, por dos razones sustanciales:</p>
<p>A. La r&eacute;plica no rebate el principal argumento por el cual el Tribunal desestim&oacute; el planteo:</p>
<p>Que el demandante hizo una imprecisa remisi&oacute;n a una p&aacute;gina electr&oacute;nica a los fines de acreditar la base salarial pretendida, sin tan siquiera especificar a qu&eacute; rama del convenio corresponder&iacute;a esa remuneraci&oacute;n.</p>
<p>Por lo tanto, la ausencia de impugnaci&oacute;n de las conclusiones principales del acto sentencial o de sus fundamentos aut&oacute;nomos con eficacia decisoria, obsta a la procedencia de la v&iacute;a excepcional (arts. 145, 152 y nota, 161, C&oacute;digo Procesal Civil) (LA 85-433, 90-374, 97- 372, 109-7, 151-471, 169-85 170-204, 172-163; v. Tambi&eacute;n expte. N&deg; 13-04070653-9/1, &ldquo;Guti&eacute;rrez&rdquo;, sent. Del 11/12/2018, entre muchos otros), toda vez que el escrito de interposici&oacute;n del recurso extraordinario, contiene an&aacute;logas exigencias que las requeridas para la expresi&oacute;n de agravios en la segunda instancia, particularmente acentuadas incluso, en raz&oacute;n de la naturaleza excepcional de la v&iacute;a.</p>
<p>B. Luego, el recurrente introduce en esta instancia una nueva plataforma f&aacute;ctica remuneratoria, al pretender aplicar un salario de $16.800, vigente para el a&ntilde;o 2018 (v. Fs. 19, 20, 22 vta. Etc.), mientras que, en origen, persegu&iacute;a un haber de $10.852 (v. A fs. 223 Vta. De las actuaciones principales).</p>
<p>A este respecto, se tiene decidido que: &ldquo;&hellip;Resulta improcedente introducir ante este Tribunal cuestiones que debieron ser ventiladas en la etapa de conocimiento, ello as&iacute; atento el car&aacute;cter revisor y restrictivo de esta instancia extraordinaria, que, ya sea realizando el control de legalidad, o el control t&eacute;cnico jur&iacute;dico de los fallos del inferior, s&oacute;lo puede pronunciarse sobre las cuestiones que han sido planteadas oportunamente ante el tribunal de grado, d&aacute;ndosele la oportunidad de emitir un pronunciamiento v&aacute;lido sobre las mismas&hellip;&rdquo; (LS 420-62, 423-121, 424-104, 428-54, 39-21, 439-29, 439-238, 431-6; v. Expte. N&deg; 13-04366018-1/1, &ldquo;Orozco&rdquo;, sent. Del 10/12/2018, entre otros) Por lo tanto, el planteo en esta instancia resulta sorpresivo e improcedente (LS 420-62, 423- 121, 424-104, 428-54, 39-21, 439-29, 439-238, 431-6, entre otros) c. A mayor abundamiento, conviene memorar que s&oacute;lo cabe acudir a la declaraci&oacute;n de invalidez de una norma cuando no existe otro modo de salvaguardar alg&uacute;n derecho o garant&iacute;a amparado por la Constituci&oacute;n Nacional (conf. C.S.J.N., Fallos: 256:602; 258:255; 302:166; 316:188, 1718 y 2624; 319:3148; 321:441 y 1888; 322:842 y 919; 324:920; 325:1922 y 330:855 y 5345, y autos: &ldquo;Massolo&rdquo; Fallos 333:447).</p>
<p>En tal hip&oacute;tesis, la repugnancia con la cl&aacute;usula constitucional debe ser manifiesta y, el agravio, aparecer &ldquo;&hellip;de forma clara, ostensible, seria y notoria&hellip;&rdquo;, por lo que &ldquo;&hellip;el afectado debe demostrar cabalmente la lesi&oacute;n constitucional sufrida&hellip;&rdquo; (S.C.J., S.II, 12/12/2016, autos con CUIJ N&deg; 13-02008722-0/1, caratulados: &ldquo;Gauna&rdquo;. Asimismo, S.C.J., S.II, 21/11/2017, autos con CUIJ N&deg; 13-02009452-9/1, caratulados: &ldquo;Rojas&rdquo;; y del 04/05/2016, CUIJ: 13-02851420-9, &ldquo;La Caja ART SA En J&deg; 22309 &ldquo;Mercado Antonio &Aacute;ngel c/La Caja A.R.T. S.A. p/ Indemnizaci&oacute;n Enfermedad Profesional&rdquo; p/ Rec. Ext. De Insconstit-Casaci&oacute;n&rdquo;, entre otros).</p>
<p>D. As&iacute;, en lo que es propio de la materia que se dirime en la presente causa, adopt&eacute; el criterio sentado por la Corte Suprema de Justicia de la Naci&oacute;n en autos &ldquo;Vizzoti&rdquo; (C.S.J.N., Fallos: 327:3677), puesto que estim&eacute; conveniente establecer una pauta de certeza que otorgarse seguridad jur&iacute;dica a las partes en litigio, en aras de sortear la denominada &ldquo;loter&iacute;a judicial&rdquo; (LS 391-103).</p>
<p>Explicit&eacute; que, de no adoptar un criterio como el apuntado, aquello que deber&iacute;a ser la &ldquo;&uacute;ltima ratio&rdquo; del sistema se impondr&iacute;a como regla general (conf. &ldquo;Torres&rdquo;, sent. Cit.; y &ldquo;Gachinat&rdquo;, sent. De fecha 28/12/2015) y provocar&iacute;a la invalidez general y permanente del art. 12 de la Ley de Riesgos del Trabajo, ya que la comparaci&oacute;n aritm&eacute;tica entre salarios de distintos per&iacute;odos temporales, en una econom&iacute;a inestable podr&iacute;a conducir a dicho resultado en todos los casos.</p>
<p>E. Bajo tales lineamientos, avizoro que en la especie no se ha acreditado el perjuicio patrimonial con el par&aacute;metro de la causa &ldquo;Vizzoti&rdquo;.</p>
<p>Aqu&iacute;, y m&aacute;s all&aacute; de la orfandad probatoria imputable a la parte actora, me interesa dejar explicitados los c&aacute;lculos que he tenido en particular consideraci&oacute;n en aras a reafirmar la validez constitucional del art. 12 de la Ley de Riesgos del Trabajo, en el presente caso, y de repeler cualquier titubeo a este respecto.</p>
<p>Ante todo, si como manifest&eacute; al principiar mi sufragio, la tasa de inter&eacute;s que regir&aacute; sobre el monto de condena ser&aacute; la establecida para pr&eacute;stamos &ldquo;Naci&oacute;n personales libre destino&rdquo; a 36 meses del Banco de la Naci&oacute;n Argentina, la reparaci&oacute;n que corresponder&aacute; al demandante sufrir&aacute; una reducci&oacute;n del 23,71%.</p>
<p>En efecto, el Ingreso Base Mensual de $4.857,30, computado seg&uacute;n el dies a quo de la mora fijado por el juez de m&eacute;rito (21/10/2013) y actualizado con los intereses moratorios referidos, proyecta un ingreso base actualizado al mismo mes (01/2016) de $8.278.</p>
<p>Este &uacute;ltimo, cotejado con los haberes del mismo per&iacute;odo que el actor peticion&oacute; a fs. 223 vta. ($10.852), arroja la reducci&oacute;n antedicha (23,71%), la que en modo alguno cumplimenta el par&aacute;metro aqu&iacute; analizado.</p>
<p>En definitiva, resulta indiscutible que en estos obrados no se ha perforado la pauta m&iacute;nima establecida en el fallo &ldquo;Vizzoti&rdquo;, en la forma y con las limitaciones que he efectuado en decisiones anteriores (v. S.C.J., S.II, autos &ldquo;Torres&rdquo;, sent. De fecha 16-12-2015).</p>
<p>En sentido concordante se pronunci&oacute; esta Sala, conformada por los Dres. Jos&eacute; V. Valerio, Omar A. Palermo y Jorge H. Nanclares, en autos &ldquo;Salmer&oacute;n&rdquo; (v. S.C.J. S.II, expte. N&deg;13- 01924689-7, sent. Del 31/08/2017), al confirmar una decisi&oacute;n de grado que se ajust&oacute; al molde de &ldquo;Vizzoti&rdquo; y, bajo su &eacute;gida, desestim&oacute; el planteo de inconstitucionalidad del art. 12 de la Ley de Riesgos del Trabajo.</p>
<p>F. En consecuencia, este agravio resulta improcedente.</p>
<p>4. En funci&oacute;n de todo lo expuesto, y si mi voto es compartido por mis distinguidos colegas de Sala, el recurso prospera parcialmente.</p>
<p>ASI VOTO.</p>
<p>IV. Sobre la misma cuesti&oacute;n, el DR. JOS&Eacute; V. VALERIO, en disidencia parcial, dijo:</p>
<p>1. Que, si bien comparto la opini&oacute;n del sufragio que inaugura el Acuerdo en todo lo que es materia de rechazo del recurso extraordinario provincial, me permito discrepar respetuosamente en la parcela que propone admitir.</p>
<p>Ello, por cuanto sostengo la validez constitucional de la tasa prevista por la Resoluci&oacute;n N&deg; 414/99 de la Superintendencia de Riesgos del Trabajo, seg&uacute;n lo tengo dicho en autos &ldquo;Cruz&rdquo; (v. Mi voto en expte. N&deg; 13-00844567-7/1, &ldquo;Cruz&rdquo;, sent. Del 15/05/2017), a donde remito en honor a la brevedad, no sin dejar de resaltar que tal resoluci&oacute;n resulta ser la ley especial a la que remite el art. 768 inc. B) del C&oacute;d. Civ. y Comercial (antes art. 622 del C. Civil), por lo que reitero que corresponde aplicar al caso la tasa activa utilizada en el grado.</p>
<p>2. Por consiguiente, a mi juicio, el recurso se rechaza en todas sus partes.</p>
<p>AS&Iacute; VOTO.</p>
<p>Sobre la misma cuesti&oacute;n el Dr. OMAR ALEJANDRO PALERMO adhiere al voto del Dr. MARIO DANIEL ADARO.</p>
<p>SOBRE LA SEGUNDA CUESTION EL DR. MARIO DANIEL ADARO, dijo:</p>
<p>V. Atento al resultado arribado en la Primera Cuesti&oacute;n, y lo dispuesto por el art. 150 del C&oacute;digo Procesal Civil, Comercial y Tributario, corresponde revocar parcialmente la sentencia glosada a fs. 265/276, de los autos N&deg; 45.808 caratulados: &ldquo;R., N. E. c/Swiss Medical Group A.R.T. p/ Accidente&rdquo;, originarios de la Excma. C&aacute;mara Tercera del Trabajo de la Primera Circunscripci&oacute;n Judicial.</p>
<p>1. En tal cometido, toda vez que ha sido declarada la invalidez del art. 1&deg; de la Resoluci&oacute;n N&deg; 414/99 de la Superintendencia de Riesgos del Trabajo, a los efectos de salvar el vac&iacute;o en el que queda el proceso por la tacha en menci&oacute;n, adoptar&eacute; la tasa que fija el Banco de la Naci&oacute;n Argentina para los pr&eacute;stamos denominados &ldquo;Naci&oacute;n personales libre destino&rdquo; a 36 meses (arg. art. 765 y sgtes. Del C&oacute;d. Civ. y Comercial de la Naci&oacute;n), seg&uacute;n corresponda en cada tramo de su vigencia.</p>
<p>No obstante, reitero que tal tasa debe funcionar como un tope m&aacute;ximo, seg&uacute;n cada caso concreto, iluminando la decisi&oacute;n con pautas de equidad y prudencia (valor real y actual del cr&eacute;dito, seg&uacute;n art. 1&deg;, Ley N&ordm; 24.283, la capacidad econ&oacute;mica del demandado, la vulnerabilidad social de la parte actora, la situaci&oacute;n macro econ&oacute;mica imperante, la raz&oacute;n probable y/o la buena fe en los litigantes y la duraci&oacute;n del proceso, entre otras variables), honrando lo dispuesto por el art. 771 del C&oacute;d. Civ. y Comercial de la Naci&oacute;n, pauta de prudencia y equidad, que puede y debe ser utilizada, a&uacute;n de oficio, por los judicantes.</p>
<p>2. Por su parte, habiendo quedado firme la decisi&oacute;n relativa al inicio de los accesorios legales, los mismos correr&aacute;n desde el 21/10/2013.</p>
<p>De esta forma, la acci&oacute;n prospera por el monto de capital hist&oacute;rico de $418.309,13, con m&aacute;s los intereses moratorios, que se determinan a la fecha de la sentencia de grado (27/07/2018), seg&uacute;n tasa de la l&iacute;nea de pr&eacute;stamos personales del Banco de la Naci&oacute;n Argentina (&ldquo;Naci&oacute;n personales de libre destino&rdquo; a 36 meses), en la cuant&iacute;a de $685.155.</p>
<p>Las utilidades continuar&aacute;n deveng&aacute;ndose hasta el &iacute;ntegro pago de la suma de condena.</p>
<p>AS&Iacute; VOTO.</p>
<p>Sobre la misma cuesti&oacute;n, los Dres. JOS&Eacute; V. VALERIO y OMAR ALEJANDRO PALERMO adhieren al voto que antecede.</p>
<p>SOBRE LA TERCERA CUESTION EL DR. MARIO DANIEL ADARO, dijo:</p>
<p>VI. Las costas del recurso se imponen a las partes, en la medida de los vencimientos rec&iacute;procos (art. 36, inciso II del C&oacute;digo Procesal Civil, Comercial y Tributario de Mendoza).</p>
<p>ASI VOTO.</p>
<p>Sobre la misma cuesti&oacute;n, los Dres. JOS&Eacute; V. VALERIO y OMAR ALEJANDRO PALERMO adhieren al voto que antecede.</p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<br>
<p style="text-align:center;"><strong>S E N T E N C I A</strong><br>
 &nbsp;</p>
<br>
<p>Y VISTOS:</p>
<br>
<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Segunda de la Excma. Suprema Corte de Justicia fallando en definitiva, R E S U E L V E:</p>
<p>1) Hacer lugar parcialmente al recurso extraordinario provincial glosado a fs. 15/28. En consecuencia, la decisi&oacute;n se modifica en el siguiente punto: &ldquo;&hellip;I.- Declarar la inconstitucionalidad del art. 1 de la Resoluci&oacute;n 414/99 de la Superintendencia de Riesgos del Trabajo, y hacer lugar a la demanda incoada por N. R. En contra de Swiss Medical A.R.T. S.A., en concepto de indemnizaci&oacute;n por incapacidad permanente del 65% de la T.O., por el monto de capital hist&oacute;rico de $418.309,13, con m&aacute;s los intereses moratorios que se determinan a la fecha de esta sentencia, seg&uacute;n la tasa de la l&iacute;nea de pr&eacute;stamos personales del Banco de la Naci&oacute;n Argentina (&ldquo;Naci&oacute;n personales de libre destino&rdquo;, a 36 meses), en la cuant&iacute;a de $685.155; suma que deber&aacute; ser abonada dentro de los cinco (5) d&iacute;as de quedar firme y ejecutoriada la presente. Las utilidades continuar&aacute;n deveng&aacute;ndose hasta el &iacute;ntegro pago de la suma de condena.&rdquo;</p>
<p>2) Imponer las costas del recurso extraordinario a ambas partes, en la medida de los vencimientos rec&iacute;procos (art. 36, inciso II del C&oacute;digo Procesal Civil, Comercial y Tributario de Mendoza).</p>
<p>3) Regular los honorarios profesionales de los Dres. (&hellip;), en conjunto, en el 7.8% de la base regulatoria actualizada que se establezca en la instancia de origen (Arts. 2, 3, 15 y 31 de la Ley N&ordm; 9131). Consid&eacute;rese el art. 16 de dicha norma. Todo ello por la labor desplegada en el recurso de fs. 15/28.</p>
<p>4) Regular los honorarios profesionales de los Dres. (&hellip;), en conjunto, en el 5,46% de la base regulatoria actualizada que se establezca en la instancia de origen (Arts. 2, 3, 15 y 31 de la Ley N&ordm; 9131). Consid&eacute;rese el art. 16 de dicha norma. Todo ello por la labor desplegada a fs. 41/48.</p>
<p>5) La regulaciones precedentes no incluyen el IVA, monto que -en su caso- deber&aacute; ser adicionado conforme a la subjetiva situaci&oacute;n de los profesionales beneficiarios frente al citado tributo (CS expte. 4120/200002 "Carinadu SA c/. Banco de la Provincia de Buenos Aires", 02/03/2016).</p>
<p>NOTIF&Iacute;QUESE.</p>
<p>Mario D. Adaro - Jos&eacute; V. Valerio - Omar A. Palermo</p>

</div>


<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>
</div><!--contenedor-->
<script language="javascript" type="text/javascript">

</script>

</body>
</html>
