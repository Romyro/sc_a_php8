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
<title>D.G.R.</title>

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
	<div class="expediente">Direcci&oacute;n General de Rentas (DGR) vs. Bernard, Mar&iacute;a Elena s. Apremio</div>
	<div class="fecha">28/06/2018</div>
	<div class="tribunal">Primera C&aacute;mara en lo Civil, Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1804/19</span></p>	
			<div class="sumarios">
				<h4>Ejecuciones especiales - Ejecuci&oacute;n fiscal - Desistimiento t&aacute;cito - Prescripci&oacute;n de la acci&oacute;n</h4>
				<p>Se confirma el decisorio que declar&oacute; el desistimiento t&aacute;cito del proceso de apremio y con ello prescripta la acci&oacute;n, ya que la compulsa de la causa demuestra inactividad continua del ejecutante, cuando menos, durante el lapso de doce a&ntilde;os, lo que justifica absolutamente la declaraci&oacute;n contenida en la sentencia apelada que considera el desistimiento t&aacute;cito del proceso. Ante tal evidente desidia por parte del Fisco interesado en la percepci&oacute;n del tributo, nada distinto podr&iacute;a resolverse a riesgo de convalidar un abuso del ejecutante en desmedro del deudor, sin justificaci&oacute;n alguna, excepto el abandono voluntario del proceso o sea, su desistimiento t&aacute;cito.</p>
		  </div>				
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
	<p>&nbsp;<br><b>Fallo</b></p>
<p>En Mendoza, a los siete d&iacute;as del mes de noviembre de dos mil dieciocho, reunidas en la Sala de Acuerdo las Sras. Juezas de C&aacute;mara Marina Isuani, Alejandra Orbelli y Silvina Miquel, trajeron a deliberar para resolver en definitiva los autos N&ordm; 98.745/53.609, caratulados "DGR C/ BERNARD, MAR&Iacute;A ELENA P/ APREMIO", originarios del Tercer Juzgado Tributario de la Primera Circunscripci&oacute;n Judicial, venidos a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto por la actora a fs. 90, contra la sentencia de fs. 47/72 y su aclaratoria de fs. 85.</p>
<p>Practicado el sorteo de ley, queda establecido el siguiente orden de estudio: Sras. Juezas Isuani, Orbelli y Miquel.</p>
<p>En cumplimiento de lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 141 del C.P.C., se plantean las siguientes cuestiones a resolver.</p>
<p>Primera cuesti&oacute;n: &iquest;Es justa la sentencia apelada? En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>Segunda cuesti&oacute;n: costas.</p>
<p>Sobre la primera cuesti&oacute;n la Sra. Jueza Marina Isuani dijo:</p>
<p>I. Que vienen estos autos a la alzada en virtud del recurso de apelaci&oacute;n interpuesto contra la sentencia en la que se declar&oacute;, para el caso, la inconstitucionalidad e inconvencionalidad del art. 128 segunda parte del C&oacute;digo Fiscal, en relaci&oacute;n con el desistimiento t&aacute;cito de la actora y, en consecuencia, se declar&oacute; prescripta la acci&oacute;n intentada por la Direcci&oacute;n General de Rentas (hoy ATM) contra Mar&iacute;a Elena Benard. Se impuso costas y se regul&oacute; honorarios.</p>
<p>En su sentencia, la Jueza de grado analiz&oacute; las defensas de incompetencia, prescripci&oacute;n, exenci&oacute;n y falta de personer&iacute;a, articuladas por la ejecutada, al contestar la demanda de ejecuci&oacute;n de apremio deducida en su contra por ATM, por el cobro de $ 21.144,04 correspondiente a impuesto automotor (boleta de deuda a fs. 2/3). </p>
<p>En cuanto a la defensa de prescripci&oacute;n planteada, record&oacute; la juzgadora que ha tenido oportunidad de expedirse sobre el tema de las facultades provinciales y municipales en materia de fijaci&oacute;n de plazos de prescripci&oacute;n de tributos locales (Expte. 8.423. "DGE c/ Chaves p/ apremio"; Expte. 49.884. "DGE c/ Delgado p/apremio", entre varios otros).</p>
<p>Tuvo en cuenta una serie de consideraciones doctrinarias y jurisprudenciales respecto a las potestades municipales y provinciales, citando doctrina civil y tributaria.</p>
<p>Realiz&oacute; la juzgadora un exhaustivo an&aacute;lisis de la jurisprudencia nacional y provincial sobre el tema en trato.</p>
<p>Efectu&oacute; consideraciones en relaci&oacute;n a la sanci&oacute;n del CCCN, en cuanto a que permite reabrir el debate en torno a las potestades provinciales en materia de prescripci&oacute;n de tributos locales. Ejemplific&oacute; que, en el Libro Sexto, Cap&iacute;tulo 1 del T&iacute;tulo I -disposiciones comunes a la prescripci&oacute;n liberatoria y adquisitiva- se regula la suspensi&oacute;n, interrupci&oacute;n y dispensa de la prescripci&oacute;n, y en ese marco, el art. 2532, titulado "&Aacute;mbito de aplicaci&oacute;n", dispone "En ausencia de disposiciones espec&iacute;ficas, las normas de este cap&iacute;tulo son aplicables a la prescripci&oacute;n adquisitiva y liberatoria. Las legislaciones locales podr&aacute;n regular &eacute;sta &uacute;ltima en cuanto al plazo de tributos". Merit&oacute; que el art. 2560 -Plazo Gen&eacute;rico- , establece "El plazo de la prescripci&oacute;n es de cinco a&ntilde;os, excepto que est&eacute; previsto uno diferente en la legislaci&oacute;n local."</p>
<p>Interpret&oacute; que, lo dispuesto sobre el &aacute;mbito de aplicaci&oacute;n en el art. 2532, comprende todos los aspectos regulados en el mismo cap&iacute;tulo y no s&oacute;lo la cuesti&oacute;n temporal, la cual tiene su norma espec&iacute;fica en el art. 2560. </p>
<p>Respecto de las causales de suspensi&oacute;n, mencion&oacute; lo dispuesto por el art. 2541; y que, en lo atinente a la interrupci&oacute;n, las causales est&aacute;n previstas en arts. 2545 y 2546. Tuvo en cuenta lo dispuesto, en relaci&oacute;n con la dispensa, por el art. 2550; en materia de prescripci&oacute;n liberatoria, el art. 2554; lo que el art. 2560 precept&uacute;a como plazo gen&eacute;rico; y el art. 2562.</p>
<p>Entendi&oacute; que, de esta forma, el CCCN introduce la expresa menci&oacute;n a las facultades locales que, v&iacute;a de legislaci&oacute;n, podr&aacute;n establecer el plazo de la prescripci&oacute;n liberatoria de sus tributos, como asimismo disponer uno diferente al gen&eacute;rico de cinco a&ntilde;os. Cit&oacute; jurisprudencia propia y de otros Tribunales, posterior a la vigencia del nuevo ordenamiento.</p>
<p>Luego de tal exposici&oacute;n, concluy&oacute; en que: 1) La litis debe ser resuelta conforme a los lineamientos fijados en la posici&oacute;n doctrinaria y jurisprudencia que defiende las potestades provinciales y municipales, para fijar plazos de prescripci&oacute;n, lo que incluye su c&oacute;mputo y las causales de interrupci&oacute;n, confirmado a partir de los arts. 2560 y 2532 del CCCN; 2) No cabe la opci&oacute;n de una "delegaci&oacute;n legislativa" del Congreso hacia las provincias de una facultad que a su vez ya hab&iacute;a sido delegada; 3) La pauta de razonabilidad que se propone es la misma que se aplica al Estado Federal, de ah&iacute; que los dem&aacute;s &oacute;rdenes de gobierno pueden reglar causales de suspensi&oacute;n e interrupci&oacute;n, y el modo de computar los plazos de prescripci&oacute;n de sus tributos de similar forma a la norma nacional; 4) Esta interpretaci&oacute;n supone apartarse de la doctrina "Filcrosa" en el voto mayoritario, y coincidir con la posici&oacute;n minoritaria del mismo, y lo resuelto por el Superior Tribunal de Justicia de CABA en "Sociedad Italiana de Beneficencia" (2.003), y en "Fornaguera Sempe" (2015)</p>
<p>Dijo que, aplicando lo expuesto al caso, el plazo de prescripci&oacute;n de la deuda por impuesto automotor reclamada es el de cinco (5) a&ntilde;os, encuadrando dentro de la previsi&oacute;n del art. 2560 del CC y C., en concordancia con el art. 47 inc. b del C&oacute;digo Fiscal.</p>
<p>Expres&oacute; que, si bien la demandada dedujo el planteo de prescripci&oacute;n quinquenal, manifestando que se habr&iacute;a cumplido el mismo desde la &uacute;ltima actuaci&oacute;n &uacute;til de fs. 28 (19/05/2005) hasta la presentaci&oacute;n de fs. 31/32 (11/04/2017), por haber transcurrido once a&ntilde;os y once meses, debe tenerse en cuenta que, conforme a lo dispuesto por el art. 128 del C&oacute;digo Fiscal, en el proceso de apremio no se producir&aacute; la caducidad de instancia, y por ello, debe determinarse si se produjo un supuesto de desistimiento de la acci&oacute;n durante el plazo de cinco a&ntilde;os de prescripci&oacute;n de las tasas reclamadas.</p>
<p>Apreci&oacute; que el planteo de la ejecutada fue encuadrado en anteriores pronunciamientos suyos, en un supuesto de prescripci&oacute;n por desistimiento t&aacute;cito a la luz del art.4017 del C&oacute;digo Civil, donde se resolvi&oacute; haciendo el uso anal&oacute;gico en materia procedimental que autoriza el art. 4 del C&oacute;digo Fiscal, de semejante situaci&oacute;n en materia laboral, en las causas nro. 98.122. "DGR c/ Videau, Ricardo p/apremio", de 2009 y nro. 117.306. "Subsecretar&iacute;a de Trabajo y Seguridad Social de Mendoza c/Cuchiarelli, Ricardo p/apremio" de 2004.</p>
<p>Aclar&oacute; que, debe determinarse si cabe aplicar esta normativa al caso el art. 128 del C&oacute;digo Fiscal, que en su actual redacci&oacute;n dispone "Los tribunales con competencia en materia tributaria no podr&aacute;n tener como finalizado el proceso de apremio fundado en el desistimiento t&aacute;cito de la actora" (incorporado por la Ley 8144, art. 85 inc. 6, B.O. 26/01/10).</p>
<p>Tuvo presente que, en mayo de 2007 se modific&oacute; el art. 108 del C&oacute;digo Procesal Laboral y se incorpor&oacute; un texto similar al nuevo art. 128 del C. Fiscal, seg&uacute;n el cual "No podr&aacute; tenerse por finalizado un proceso fundado en el desistimiento t&aacute;cito". Record&oacute; que, la Corte Provincial resolvi&oacute;: "Es incorrecto aplicar la Ley 7678, modificatoria del art. 108 del C&oacute;digo Procesal Laboral, cuando los efectos y el plazo de prescripci&oacute;n, han quedado consolidados con anterioridad a su entrada en vigencia..." (SCJM Expte.: 91381, Araujo H&eacute;ctor p/ Ord., 25/03/2009, LS. 398-061).</p>
<p>Determin&oacute; -aplicando los criterios expuestos- , que en el caso no se hab&iacute;a operado la prescripci&oacute;n liberatoria, porque hab&iacute;an transcurrido 4 a&ntilde;os y 8 meses desde el decreto de fs. 28, del 19/05/2005, hasta la entrada en vigencia de la Ley 8144, el 29/01/10, conf. art. 2 CF, publicada en BO del 26/01/10.</p>
<p>Plante&oacute; que, aplicar dicha norma al caso, supondr&iacute;a que el proceso, sin actividad procesal impulsada por la parte actora desde el 19/05/2005 hasta el escrito de la demandada, del 11/04/2017 (11 a&ntilde;os y 11 meses), deber&iacute;a continuar, ya que los jueces no pueden dar por terminado el mismo, fundado en desistimiento t&aacute;cito de la actora, lleg&aacute;ndose al extremo de mantener abierta la instancia en forma indefinida. Entendi&oacute; que la interpretaci&oacute;n literal del texto normativo vulnerar&iacute;a derechos amparados por la Constituci&oacute;n provincial y nacional, y por los instrumentos internacionales con jerarqu&iacute;a constitucional, viol&aacute;ndose la garant&iacute;a de defensa en juicio y el derecho a obtener una decisi&oacute;n en el "plazo razonable" (inc. 1 del art. 8 de la Convenci&oacute;n Americana sobre Derechos Humanos)</p>
<p>Agreg&oacute; que, hasta la modificaci&oacute;n del art. 128 por la Ley impositiva 8923, para el a&ntilde;o 2017, estaba excluida la caducidad de instancia; y que en su actual redacci&oacute;n, se prev&eacute; en dos a&ntilde;os, y comenzar&iacute;a a regir a partir de la entrada en vigencia de dicha ley.</p>
<p>Decidi&oacute; que el caso merece un an&aacute;lisis constitucional y convencional, en raz&oacute;n de que, resulta ostensible que se trata de un proceso abierto durante casi doce a&ntilde;os, sin actividad procesal por parte de la actora, y el art. 128 segunda parte del CF, impide darlo por finalizado con fundamento en el desistimiento t&aacute;cito, habiendo transcurrido el plazo de prescripci&oacute;n del tributo.</p>
<p>Subray&oacute; que, si bien el mismo art. 128 del C&oacute;digo Fiscal impide el cuestionamiento de la inconstitucionalidad del tributo cuyo pago se persigue, en el caso, no se est&aacute; ante tal supuesto, por lo que corresponde ingresar en el an&aacute;lisis constitucional y convencional del art. 128 segunda parte del CF, en tanto se advierte con claridad su inconstitucionalidad e inconvencionalidad.</p>
<p>Precis&oacute; que, si bien la demandada no solicit&oacute; en el caso la declaraci&oacute;n de inconstitucionalidad del art&iacute;culo citado, su aplicaci&oacute;n al caso vulnera derechos constitucionales y convencionales, desde que se comprueba el abandono de la instancia por casi diez a&ntilde;os. Fund&oacute; la decisi&oacute;n, por un lado, en la propia Constituci&oacute;n de Mendoza (texto vigente de 1916, art. 48, y art. 49) y reafirm&oacute; la tesis de la procedencia del control de constitucionalidad y convencionalidad, de oficio (CSJN, caso "Rodr&iacute;guez Pereyra, Jorge Luis y otra c/ Ej&eacute;rcito Argentino s/ da&ntilde;os y perjuicios")</p>
<p>Declar&oacute;, para este caso, la inconstitucionalidad e inconvencionalidad del art. 128 del C. Fiscal en lo relativo al desistimiento t&aacute;cito de la actora, en funci&oacute;n de vulnerar los arts. 18 de la C.N. y arts. 8.1 y 25 de la Convenci&oacute;n Americana de Derechos Humanos. En consecuencia, declar&oacute; prescripta la acci&oacute;n de la actora, atento a haber transcurrido en exceso los cinco a&ntilde;os de prescripci&oacute;n del impuesto automotor que fija el art. 47 inc. b del C&oacute;digo Fiscal.</p>
<p>II.- A fs. 107/115 funda recurso la actora apelante.</p>
<p>Se agravia de la admisi&oacute;n del planteo de prescripci&oacute;n formulado por la demandada.</p>
<p>Considera que, si el propio fallo apelado manifiesta que "...el plazo de prescripci&oacute;n de la deuda por impuesto automotor reclamada es el de 5 a&ntilde;os, encuadrando dentro del art. 2560 CCCN, en concordancia con el art. 47 inc. b CF...", desde la presentaci&oacute;n de la demanda, que tuvo efectos interruptivos, la prescripci&oacute;n no se ha producido.</p>
<p>Plantea adem&aacute;s que, si la sentencia expresa "...la demandada manifest&oacute; que el planteo de prescripci&oacute;n quinquenal se habr&iacute;a cumplido desde la &uacute;ltima actuaci&oacute;n &uacute;til de fs. 28 (19/05/2005), hasta la presentaci&oacute;n de fs. 31/32 (11/04/2017), por haber transcurrido 11 a&ntilde;os y 11 meses..."; se confunde caducidad con prescripci&oacute;n, porque implica decir que la prescripci&oacute;n se cuenta desde la &uacute;ltima actuaci&oacute;n &uacute;til. Afirma que, no importa cu&aacute;l fuera el plazo, la sentencia reconoce que no hay prescripci&oacute;n en la causa.</p>
<p>En segundo lugar, se agravia del tratamiento y aplicaci&oacute;n del art 128 del C.F..</p>
<p>Expone un conjunto de consideraciones, en el siguiente orden: a) La inexistencia de la caducidad en los juicios de apremios fue un instrumento pr&aacute;ctico y &uacute;til para ambas partes del proceso y para los propios Tribunales, que permit&iacute;a otorgar planes de pago de largo aliento, aceptar pagos de terceros no demandados pero interesados en el pago, sin que tener que volver a iniciar un nuevo proceso; y disimulaba la mora en el funcionamiento de los tribunales. Alega que, salvadas tales dificultades, los pagos realizados eran tomados a cuenta en la liquidaci&oacute;n final, sin prejuicio para nadie; b) Se comenzaron a dictar sentencias que sosten&iacute;an que, si hab&iacute;a pasado un cierto tiempo en realizar acto &uacute;til en el expediente no se produc&iacute;a la caducidad, pero s&iacute; un "desistimiento t&aacute;cito"; c) Frente a esto, se modific&oacute; el CF, se expresa en el art 128 que se producir&aacute; la caducidad del modo en que all&iacute; se explicita, y que los tribunales..."no podr&aacute;n tener como finalizado el proceso de apremio fundado en el desistimiento t&aacute;cito de la actora..."; d) El C&oacute;digo Fiscal da una norma de derecho transitorio, a fin de no pasar de la "no caducidad" a la caducidad plena y llana, y dice "...En el juicio de apremio no podr&aacute; cuestionarse la inconstitucionalidad del tributo cuyo pago se persigue ni plantearse cuesti&oacute;n alguna sobre el origen del cr&eacute;dito ejecutado. Se producir&aacute; la caducidad de la instancia en los juicios de apremio si no se impulsare el desarrollo del proceso dentro de los dos a&ntilde;os contados a partir de la &uacute;ltima actuaci&oacute;n que conste en el expediente... En cuanto sean compatibles con las normas del presente C&oacute;digo, ser&aacute;n de aplicaci&oacute;n los arts. 79 y 80 del C&oacute;digo Procesal Civil."</p>
<p>Remarca que, el "desistimiento t&aacute;cito" que el fallo aplica, es una figura desconocida y de dudosa fundamentaci&oacute;n; y que esto llev&oacute; al legislador a modificar el art 128, elimin&aacute;ndolo y fijando una norma de derecho transitorio (a fin de evitar los inconvenientes propios de un cambio de legislaci&oacute;n), la cual contempla el caso especifico y no habilita a dictar su inconstitucionalidad e inconvencionalidad. Aduce que, al momento de dictarse la sentencia impugnada, a&uacute;n no hab&iacute;a transcurrido el plazo establecido por la norma transitoria y adem&aacute;s, est&aacute; prohibido dictar el desistimiento t&aacute;cito. </p>
<p>Entiende que la declaraci&oacute;n del desistimiento t&aacute;cito ser&iacute;a una v&iacute;a incorrecta de no dictar la inconstitucionalidad del art 128 que prohib&iacute;a la caducidad. Insiste en que la Jueza no declar&oacute; la inconstitucionalidad de la norma que prohib&iacute;a la caducidad de instancia en los juicios tributarios.</p>
<p>A&ntilde;ade que, la vertiente jurisprudencial, encabezada por la a quo no es compartida por todos los jueces del Tribunal de Gesti&oacute;n Asociada en lo Tributario de la Primera Circunscripci&oacute;n de Mendoza (por ejemplo, en lo resuelto en los autos n&deg; 719366, "DGR c/ Mathieu y Cia S.A. p/ Apremio), y la inconstitucionalidad no ha sido dictada por otros tribunales.</p>
<p>Asevera que la norma modificada del art 128 del CF no es inconstitucional, en raz&oacute;n del tiempo transcurrido.</p>
<p>Plantea que, la razonabilidad del tiempo para resolver el conflicto debe analizarse, entre otros aspectos, en el contexto legislativo y judicial en el que se desenvolvieron las partes.</p>
<p>Cita lo dispuesto por la norma transitoria del art 2 de la Ley 17940, y por el actual art 2537 CCCN (Modificaci&oacute;n de los plazos por ley posterior). Advierte que, ninguna de estas disposiciones transitorias, destinadas a reglar una situaci&oacute;n de cambio legislativo frente a una nueva norma que se consideraba "m&aacute;s razonable" que la anterior, fue tildada de inconstitucional.</p>
<p>Destaca que en el C.F. hubo una norma similar, a partir de que la Suprema Corte, en el caso Castro, declarara que el plazo de prescripci&oacute;n para las deudas fiscales era de 5 a&ntilde;os y no 10 como establec&iacute;a anteriormente. (art 48 y 49 in fine del CF del a&ntilde;o 2001). Agrega que, no exist&iacute;a la caducidad de instancia, por lo cual, tambi&eacute;n se estableci&oacute; la norma transitoria del art 128.</p>
<p>Por otra parte, se agravia espec&iacute;ficamente de la declaraci&oacute;n de oficio de la inconstitucionalidad e inconvencionalidad del art. 128 del C&oacute;digo Fiscal.</p>
<p>Relata que, la demandada, al plantear nuevamente la prescripci&oacute;n, cit&oacute; el art 128 derogado del C.F -en forma extempor&aacute;nea y err&oacute;nea-, y solicit&oacute; el desistimiento t&aacute;cito, corri&eacute;ndose traslado de la presentaci&oacute;n a su parte. Indica que, luego de la contestaci&oacute;n, y sin que se le solicitara, el Tribunal declar&oacute; que no se ha producido prescripci&oacute;n ni caducidad, y que el art 128 CF es inconstitucional e inconvencional.</p>
<p>Denuncia que la juzgadora resolvi&oacute; en tal sentido, sin pedido de la contraria, y sin posibilidad de defensa de su parte, porque la pretendida vista dada fue a los efectos de un tr&aacute;mite incidental com&uacute;n que rechaz&oacute;.</p>
<p>Aduce, siguiendo doctrina, que la declaraci&oacute;n de inconstitucionalidad requiere un previo traslado a las partes para no vulnerar el derecho de defensa, ante hip&oacute;tesis excepcionales, de derechos que no puedan ser renunciados por los particulares.</p>
<p>Esgrime que, la aplicaci&oacute;n de la norma supuestamente inconstitucional involucra derechos meramente patrimoniales, no personales o morales, y por ello, la declaraci&oacute;n no puede ser analizada con la extensi&oacute;n que podr&iacute;an justificarse en &eacute;stos casos (derechos sobre la vida, integridad f&iacute;sica, salud, etc.)</p>
<p>Agrega que, la declaraci&oacute;n cuestionada ocurri&oacute; antes de la sanci&oacute;n del CPCCyT de Mendoza, que establece la intervenci&oacute;n de la contraparte y del Ministerio P&uacute;blico Fiscal, y que si bien el art. 1 del CPCCyT (constitucionalidad y convencionalidad), al momento de dictarse la sentencia, no estaba vigente, la magistrada pudo haber tomado los recaudos m&iacute;nimos que el mismo prev&eacute;, m&aacute;s cuando conoc&iacute;a perfectamente esta doctrina, corno integrante de la comisi&oacute;n de reforma del c&oacute;digo.</p>
<p>Expresa que la situaci&oacute;n de estos autos es distinta del caso en el cual esta C&aacute;mara resolvi&oacute; que, una vez corroborada la existencia de 10 a&ntilde;os de inactividad, debe declararse de oficio, la inconstitucionalidad del art. 6, ap. 6 de la Ley 7831 y la perenci&oacute;n de la instancia (17/04/2017, Autos Nro. 52.239, LA205-195). Explica que, aqu&iacute; fue la propia apelada quien utiliz&oacute; todas las herramientas del sistema para dilatar el proceso y evitar el pago de sus deudas sin raz&oacute;n; y a pesar de esto, se le otorg&oacute; una declaraci&oacute;n de inconstitucionalidad por un supuesto "irrazonable tiempo" para resolver., sin que exista prescripci&oacute;n, caducidad, ni desistimiento t&aacute;cito.</p>
<p>Como conclusi&oacute;n, manifiesta que el art. 128 CF no es inconstitucional, no era manifiestamente contrario a normas de jerarqu&iacute;a superior, y el legislador hab&iacute;a establecido un r&eacute;gimen intermedio.</p>
<p>III. Corrido el traslado de ley, a fs. 116 se le notifica del mismo a la apelada, quien no contesta.</p>
<p>IV. A fs. 118 toma intervenci&oacute;n en esta instancia la Fiscal&iacute;a de C&aacute;maras. </p>
<p>V. A fs. 120 se llaman autos para sentencia.</p>
<p>VI. Tratamiento del recurso de apelaci&oacute;n</p>
<p>VI.a. Declaraci&oacute;n de inconstitucionalidad de oficio</p>
<p>A fin de arrojar claridad al presente voto, alterar&eacute; el orden de tratamiento de los agravios refiri&eacute;ndome, inicialmente, a la posibilidad de declarar la inconstitucionalidad de normativa, de oficio. De su suerte depender&aacute; la necesidad de tratamiento de las restantes cuestiones planteadas.</p>
<p>Este Tribunal ya ha sentado posici&oacute;n en tal sentido, admitiendo la facultad judicial de declarar la inconstitucionalidad de una norma, aun cuando no hubiere pedido expreso de los litigantes en tal sentido, al sostener que "La inconstitucionalidad de una ley, como regla, debe ser invocada y acreditada por el pretenso afectado por la norma impugnada. No obstante, este Tribunal acepta que los jueces declaren esa inconstitucionalidad de oficio (arts.31 y 43 C.N. y 48 CPCMza.)" (20/10/2015, Expte. 51.564, "Rubilar, Juana Andrea c/ OSEP p/ Amparo").</p>
<p>El criterio aludido es acorde a los lineamientos de la Suprema Corte de Justicia de la Provincia que admiti&oacute; que el planteo de inconstitucionalidad del art&iacute;culo 12 de la LRT que hab&iacute;a sido introducido reci&eacute;n en los alegatos, en un proceso laboral, "... significa que no existi&oacute; debate y, especialmente, que se evit&oacute; todo esfuerzo de demostraci&oacute;n del desv&iacute;o econ&oacute;mico y del modo hipot&eacute;tico de repararlo en el proceso judicial. Sin embargo, esa situaci&oacute;n no debe necesariamente significar e importar que el juez se vea impedido de asegurar en el juicio la vigencia plena de los derechos en disputa por el imperio de la Constituci&oacute;n y los tratados internacionales de derechos humanos jer&aacute;rquicamente instalados sobre las leyes que dicta el Congreso y por ello puede examinar la constitucionalidad normativa a&uacute;n de oficio, dentro de la ponderaci&oacute;n del derecho que le corresponde aplicar m&aacute;s all&aacute; de las alegaciones de las partes y de sus invocaciones y planteos" (Sala II, 11/11/2016, Expte. 22.968, "La Caja ART S.A. en J n&deg; 22.968 Chaca Mar&iacute;a Juana Clementina c/ La Caja ART S.A. p/ Indemnizaci&oacute;n por enfermedad accidente (22968) p/ Rec. Extr. de Inconst. - Cas.").</p>
<p>En un supuesto que guarda sustancial analog&iacute;a con los presentes, se dict&oacute; el fallo de esta C&aacute;mara citado por la recurrente apelante que, en el que decidi&oacute; que declarar oficiosamente la inconstitucionalidad del art. 6, ap. 6 de la Ley 7831 y la perenci&oacute;n de instancia, al ser corroborada la existencia de diez a&ntilde;os de inactividad (arts. 31 y 43 Constituci&oacute;n Nacional y 48 Constituci&oacute;n de Mendoza) (17/04/2017, Expte.: 52.239, "Provincia de Mendoza c/ Beltramone, Jorge Enrique y ots. p/ Cobro de Pesos").</p>
<p>La decisi&oacute;n fue confirmada en lo sustancial por la Corte Provincial -modific&aacute;ndose la imposici&oacute;n de costas-, declarando la factibilidad de declaraci&oacute;n de inconstitucional, de oficio (Sala I, 22/05/2018, "Provincia de Mendoza en J&deg; 115741/13-00529079-6 (010301-52239) Provincia de Mendoza c/ Beltramone, Jorge Enrique y ots. s/ Cobro de Pesos p/ Rec. Ext. de Inconstitucionalidad"). En los considerandos, el Tribunal realiza un examen exhaustivo de los precedentes de la Corte Nacional en relaci&oacute;n a la mentada declaraci&oacute;n, a partir de la sentencia dictada en la causa "Mill de Pereyra" (Fallos 324:3219, 2001), en la que se determin&oacute; la potestad deber del juez del ejercicio del control de constitucionalidad de oficio. Se aludi&oacute; a los requisitos establecidos la procedencia de tal declaraci&oacute;n, en el primer voto de dicho fallo, a cargo de los ministros Fayt y Belluscio, que sintetiz&oacute; del siguiente modo: "...a) que no exista ning&uacute;n otro medio para la soluci&oacute;n adecuada de juicio; b) que no se trate de una declaraci&oacute;n de inconstitucionalidad en abstracto, sino en un caso o conflicto contencioso; c) que produzca efecto en la causa espec&iacute;fica y en ninguna otra, pues esa declaraci&oacute;n no tiene efecto derogatorio de la normativa en cuesti&oacute;n". Sin desconocer la posici&oacute;n que niega la posibilidad de control de constitucionalidad de oficio, citando dentro de tal tesitura a Gil Dom&iacute;nguez (L. L. 2013-A, 31), la Corte se enrola en la posici&oacute;n contraria, en el caso particular en juzgamiento, considerando que "luce palmario el agravio constitucional invocado, resultante de contrastar la norma que se tacha de inconstitucional con las constancias de autos". Trajo a colaci&oacute;n la Corte Provincial sus propios precedentes "Zonca" (LS417-036) y, especialmente, el fallo "Balza" (LS 248-13, 1994), en el que sostuvo que es potestad jurisdiccional, con algunas limitaciones, la declaraci&oacute;n de oficio de la inconstitucionalidad de las leyes, "por las siguientes razones: a) no viola el equilibrio de los poderes del Estado; b) no hay contradicci&oacute;n con el principio de presunci&oacute;n de legitimidad de los actos del Estado; c) no viola el principio de defensa en juicio; d) en el derecho p&uacute;blico local la tesis tiene amparo en el art.48 Constituci&oacute;n Provincial: que ordena a los jueces inaplicar toda ley, decreto, ordenanza o disposici&oacute;n contrarios a las prescripciones de la Constituci&oacute;n Provincial o que impongan restricciones al ejercicio de las libertades y derechos reconocidos en ella ajenas a las que los mismos art&iacute;culos permitan; e) si bien la Corte Federal mantiene la tesis adversa, no obstante esta regla debe ser precisada pues, de lo contrario, los problemas que plantea la prohibici&oacute;n de la declaraci&oacute;n de oficio se tornan insolubles; f) la Corte Nacional permite declarar de oficio la inconstitucionalidad de las leyes si el derecho p&uacute;blico provincial as&iacute; lo admite".</p>
<p>En consecuencia, la juzgadora de grado pudo -como lo hizo- declarar la inconstitucionalidad del art. 128 del C.F., en cuanto veda considerar caduca la instancia respectiva, al constatar la lesi&oacute;n constitucional a la que alude, no pudiendo ser atendido el agravio planteado en relaci&oacute;n a tal aspecto de la cuesti&oacute;n.</p>
<p>VI.b. La inconstitucionalidad del art. 128 del C&oacute;digo Fiscal en el caso concreto en juzgamiento.</p>
<p>Adelanto desde ya que las particulares circunstancias de la causa y la normativa aplicable me convencen del acierto de la decisi&oacute;n de grado, en cuanto declara prescripta la acci&oacute;n promovida en autos. La desidia que demuestra el tr&aacute;mite del presente proceso, por parte de los defensores de los intereses del Estado en la percepci&oacute;n de tributos, no admite una soluci&oacute;n distinta a la emergente de la sentencia en crisis.</p>
<p>La compulsa de la causa demuestra inactividad continua del ejecutante, cuando menos, durante el lapso de doce a&ntilde;os, lo que justifica absolutamente la declaraci&oacute;n contenida en la sentencia apelada que considera el desistimiento t&aacute;cito del proceso, por su parte; con ello, la prescripci&oacute;n quinquenal de la acci&oacute;n incoada.</p>
<p>Comparto la jurisprudencia que propone, conjugando todos los derechos involucrados en casos como el presente, que "La ley fiscal, que dispone la suspensi&oacute;n del plazo de prescripci&oacute;n durante el tr&aacute;mite judicial por el cual se persigue el cobro del cr&eacute;dito del Estado, hasta seis meses despu&eacute;s de que queda firme la sentencia o resoluci&oacute;n judicial definitiva (art. 52 in fine del C&oacute;digo Fiscal), contradice abiertamente las normas de fondo, por el desequilibrio que crea entre deudor y el fisco, al dejar a aquel sin posibilidad de plantear la caducidad de instancia y a &eacute;ste con el plazo de prescripci&oacute;n en sus manos" (CC2&deg;, 13/02/2007, Expte. 31.999, "E.M.S.E. c/ S&aacute;nchez Pulenta, Alfredo p/ Apremio", L.S. 114-236).</p>
<p>En el caso, la compulsa de la causa evidencia que el proceso por apremio fue iniciado el d&iacute;a 11 de julio de 2.003, mediante la demanda deducida a fs. 4. La secuela del proceso demuestra que se dict&oacute; auto mandamiento el 7 de octubre de 2.003; que fue diligenciado el d&iacute;a 22/03/2004; fs. 17); que el demandado opuso excepciones el d&iacute;a 29 de marzo de 2.004 (fs. 11/12), las que fueron contestadas por la pretensora el d&iacute;a 9 de mayo de 2.005; que el 10 de mayo de 2.005 se admiti&oacute; la prueba; que la ejecutada ofreci&oacute; nueva prueba a fs. 27 (19/05/05), de la que se orden&oacute; correr traslado a la contraria a fs. 28.</p>
<p>Ante el planteo de prescripci&oacute;n y caducidad de instancia deducida por la ejecutada a fs. 31/32, con fecha 11 de abril de 2.017, se dispone el desarchivo del expediente en el que se consigna como fecha de archivo el a&ntilde;o 2010 (en birome 2011; fs. 38).</p>
<p>A fs. 40 se ordena correr traslado a la actora del incidente de prescripci&oacute;n articulado (24/04/2017), el que al ser corrido provoca un pedido de extensi&oacute;n de plazo a tal fin, por parte de la representante del Fisco, el que le es denegado a fs. 42. Acto seguido, a fs 43/44 (con fecha 17/05/2017) la mentada profesional se da por notificada del traslado del hecho nuevo (ordenado reitero, el 19/05/2005, es decir, doce a&ntilde;os antes).</p>
<p>As&iacute; el estado del proceso, se llama autos para resolver el planteo de prescripci&oacute;n y caducidad de instancia subsidiario, dict&aacute;ndose la resoluci&oacute;n apelada a fs. 47/72, de fecha 1 de junio de 2.017.</p>
<p>Ante tal evidente desidia por parte del Fisco interesado en la percepci&oacute;n del tributo, cuyo pago constituye el objeto del presente proceso, nada distinto podr&iacute;a resolverse a riesgo de convalidar un abuso del ejecutante en desmedro del deudor, sin justificaci&oacute;n alguna, excepto el abandono voluntario del proceso o sea, su desistimiento t&aacute;cito.</p>
<p>En tales condiciones, la disposici&oacute;n contenida en el art. 128 del C.F., que veda al ejecutado liberarse del pleito considerando el mentado abandono, no puede sostenerse sin atacar de modo palmario los derechos constitucionales a los que acude la juzgadora de grado, claramente vulnerados en el caso.</p>
<p>Advi&eacute;rtase que la apelante invoca razones de orden general para justificar la demora en la tramitaci&oacute;n de la causa, como la negligencia de los Juzgados Tributarios, pero no ensaya justificaci&oacute;n atendible que pudiere dar respaldo a la omisi&oacute;n de realizar un solo acto judicial que evidencie diligencia en la tarea de percibir el tributo adeudado. Ninguna negligencia del tribunal de origen puede predicarse, ante la inexistencia de acto procesal alguno durante un lapso de doce a&ntilde;os, en el que la causa se encontr&oacute; lisa y llanamente paralizada. La situaci&oacute;n resulta palmariamente violatoria del derecho a la igualdad entre los litigantes, del derecho de acceso a la justicia, del derecho a la tutela judicial efectiva, del derecho de defensa y concordantes consagrados en la Carta Magna Nacional, provincial y en los Tratados Internacionales que, con la misma jerarqu&iacute;a, ha suscripto nuestro pa&iacute;s en relaci&oacute;n a tales derechos los derechos de los justiciables.</p>
<p>Es claro y comparto en un todo que la disposici&oacute;n normativa que vedaba el planteo de abandono de la instancia por parte del ejecutado, ten&iacute;a como fundamento la protecci&oacute;n del derecho del Estado -y, con &eacute;l, el de todos los ciudadanos-, de percibir de modo efectivo los tributos con los que sostiene sus funciones esenciales. Tambi&eacute;n es razonable el argumento que vierte la apelante en cuanto a que, muchas veces, interpuesta que fuera la demanda por apremio, el contribuyente solicitaba un plan de pago para cumplir con lo requerido, lapso durante el cual el Fisco se encontraba imposibilitado de instar el pleito, lo que tambi&eacute;n constitu&iacute;a justificaci&oacute;n del precepto legal. No comparto en absoluto, por otro lado, que la normativa tuviere por fin proteger al Estado de la negligencia de los Juzgados Tributarios, como lo alega la recurrente. Pero lo cierto es que ninguno de los argumentos que introduce la accionante permiten albergar duda acerca de la soluci&oacute;n dada en el grado, constituyendo meras alegaciones abstractas, sin concreci&oacute;n en los hechos y actos involucrados en el litigio. No se ha invocado -mucho menos probado-, la existencia de alg&uacute;n acto o situaci&oacute;n tanto del ejecutante, como del ejecutado, de facilidades otorgadas por el Fisco al ejecutado, o de los tribunales actuantes, que en concreto pudieren considerarse como circunstancia gravosa que incline la balanza a favor del quejoso. La &uacute;nica raz&oacute;n de la inactividad procesal absoluta de evidencia el expediente, durante el lapso -nada m&aacute;s y nada menos-, que de doce a&ntilde;os, parece ser la negligencia e ineficiencia del propio ejecutante, cuya conducta no encuentra justificaci&oacute;n alguna.</p>
<p>Por &uacute;ltimo, pongo en relieve que tanto el plazo de prescripci&oacute;n quinquenal aplicado por la sentenciante de grado, como la argumentaci&oacute;n vertebral de encontrarse cumplido por la inactividad procesal comprobada durante el per&iacute;odo comprendido entre la actuaci&oacute;n de fs. 28 del 19 de mayo de 2005 hasta la presentaci&oacute;n de fs. 31/32 del 11 de abril de 2.017, de once a&ntilde;os y once meses, no ha recibido cr&iacute;tica atendible en esta sede, que pudiera considerarse agravio a los t&eacute;rminos del art. 137 del C.P.C.C.yT..</p>
<p>La juzgadora no soslay&oacute; la sanci&oacute;n de la Ley 8144, del 29/01/2010, de tal modo de considerar que si se considera el lapso transcurrido entre el &uacute;ltimo acto procesal cumplido antes de producirse su virtual paralizaci&oacute;n, constituido por el decreto de fs. 28, de fecha 29 de mayo de 2.005, hasta la entrada en vigencia de la normativa apuntada, el plazo de prescripci&oacute;n no se habr&iacute;a cumplido, ya que habr&iacute;an transcurrido cuatro a&ntilde;os y ocho meses.</p>
<p>No obstante, valor&oacute; expresamente que si se sostuviera la aplicaci&oacute;n de dicha norma en el caso, cuando no existe actividad procesal de impulso entre el 19 de mayo de 2005 hasta la presentaci&oacute;n de la demandada oponiendo la prescripci&oacute;n el d&iacute;a 11 de abril de 2.017, la causa deber&iacute;a continuar ante la imposibilidad de considerar operado el desistimiento t&aacute;cito de la actora, llegando al extremo de mantener abierta la instancia de modo indefinido. Comparto que, tal tesitura, resulta inadmisible.</p>
<p>Tambi&eacute;n aludi&oacute; acertadamente la juzgadora a la modificaci&oacute;n del C&oacute;digo Fiscal introducida por la Ley n&deg; 8923, del a&ntilde;o 2017, que previ&oacute; la caducidad de instancia para los procesos por apremio en un lapso de dos a&ntilde;os. Si bien la normativa debe aplicarse de modo inmediato, lo que posibilitaba tratar el incidente de caducidad articulado en subsidio, lo cierto es que en nada var&iacute;a en relaci&oacute;n al desistimiento t&aacute;cito, ya que el instituto no sufri&oacute; variaciones en la reforma de mentas. </p>
<p>M&aacute;s all&aacute; de no haber recibido adecuada cr&iacute;tica, como lo adelant&eacute; supra, coincido en un todo con el criterio sentencial que predica que la interpretaci&oacute;n literal del texto normativo que impide declarar el desistimiento t&aacute;cito del proceso, que llevar&iacute;a a considerar abierta la instancia eternamente, no puede sostenerse en modo alguno y resulta claramente inconstitucional y contrario a las convenciones con igual jerarqu&iacute;a, especialmente a contemplado en el inc. 1 del art. 8 de la Convenci&oacute;n Americana de derechos Humanos en cuanto garantiza al ciudadano la obtenci&oacute;n de una sentencia en plazo razonable. </p>
<p>Por lo expuesto, el fallo no presenta los errores que le atribuye el apelante, por lo que el recurso de apelaci&oacute;n articulado debe ser rechazado.</p>
<p>As&iacute; voto.</p>
<p>Las Sras. Juezas de C&aacute;mara Alejandra Orbelli y Silvina Miquel adhieren, por sus fundamentos, al voto que antecede.</p>
<p>Sobre la segunda cuesti&oacute;n propuesta la Sra. Juez Marina Isuani dijo:</p>
<p>Las costas de alzada deben imponerse a la recurrente vencida (art. 36 inc. I del C.P.C.C.yT.).</p>
<p>As&iacute; voto.</p>
<p>Las Sras. Juezas de C&aacute;mara Alejandra Orbelli y Silvina Miquel adhieren, por sus fundamentos, al voto que antecede.</p>
<p>Con lo que se dio por concluido el presente acuerdo dict&aacute;ndose sentencia, la que en su parte resolutiva dice as&iacute;:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS: lo que resulta del acuerdo precedente, el Tribunal </p>
<p>RESUELVE:</p>
<p>I. Rechazar el recurso de apelaci&oacute;n interpuesto por la actora contra la sentencia dictada a fs. 47/71, la que se confirma &iacute;ntegramente.</p>
<p>II. Imponer las costas a la recurrente vencida (arts. 35 y 36 del C.P.C.C.yT.). </p>
<p>III. Regular los honorarios profesionales </p>
<p>NOTIFIQUESE y BAJEN </p>
<p>Dra. Marina Isuani - Dra. Alejandra Marina Orbelli - Dra. Silvina MIQUEL.</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
