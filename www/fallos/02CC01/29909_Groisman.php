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
<title>Groisman</title>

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
	<div class="expediente">Groisman, Carolina Marcia vs. Pravata, Luis Andr&eacute;s s. Reivindicaci&oacute;n</div>
	<div class="fecha">02/11/2018</div>
	<div class="tribunal">Primera C&aacute;mara en lo Civil, San Rafael, Mendoza </div>
		
	<div id="ediOrigen">
<!--RUBINZAL-->
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 3020/19</span></p>	
			<div class="sumarios">
				<h4>Acci&oacute;n reivindicatoria - Legitimaci&oacute;n activa - Adquirente que no ha recibido la posesi&oacute;n - Presunci&oacute;n</h4>
				<p>En el marco de una acci&oacute;n por reivindicaci&oacute;n, se rechaza la defensa de falta de legitimaci&oacute;n activa interpuesta, ya que, si bien a la actora al adquirir el inmueble no pudo hac&eacute;rsele tradici&oacute;n de este por haber estado siendo parcialmente pose&iacute;do por el demandado (art. 2383, C&oacute;digo Civil), lo cierto es que al celebrar la compraventa, se produjo la cesi&oacute;n de todos los derechos y acciones del vendedor, entre las que se encuentra la acci&oacute;n reivindicatoria. Asimismo, la actora acompa&ntilde;a como prueba la existencia de antecedentes dominiales anteriores a la posesi&oacute;n del demandado. Como consecuencia de ello, juega en el caso la presunci&oacute;n contenida en el art. 2790, C&oacute;digo Civil (an&aacute;logo al actual art. 2256, C&oacute;digo Civil y Comercial), en relaci&oacute;n a que si el actor presentara t&iacute;tulos anteriores a la posesi&oacute;n del reivindicado y este no presenta t&iacute;tulo alguno, se presume que el autor de dicho t&iacute;tulo anterior, era poseedor y propietario de la heredad reclamada, no siendo necesario remontarse m&aacute;s atr&aacute;s en la investigaci&oacute;n de su derecho, por lo que se rechazan los agravios del demandado en tal sentido y se confirma la legitimaci&oacute;n activa de la actora. Por &uacute;ltimo, se rechazan tambi&eacute;n las quejas del apelante por cuanto la ocupaci&oacute;n que invoca se refiere a una propiedad ajena a la litis, la cual reci&eacute;n se habr&iacute;a extendido al inmueble reivindicado en los &uacute;ltimos ocho a&ntilde;os.</p>
		  </div>				
	  </div><!--rubinzal-->
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Texto completo de la sentencia</b></p>
	<p>En la Ciudad de San Rafael, Provincia de Mendoza, a los 02 d&iacute;as del mes de noviembre de dos mil dieciocho, se re&uacute;ne la Excma. C&aacute;mara Primera de Apelaciones en lo Civil, Comercial, Minas, de Paz, Tributario y Familia de la Segunda Circunscripci&oacute;n Judicial, compuesta por los se&ntilde;ores Jueces doctores SEBASTI&Aacute;N ARIEL MAR&Iacute;N y DAR&Iacute;O FERNANDO BERMEJO, y el Sr. Conjuez RA&Uacute;L ALEJANDRO BONINO, quienes trajeron a deliberaci&oacute;n para resolver en definitiva la presente causa N&deg; 29.909/121.911, caratulada: "GROISMAN CAROLINA MARCIA C/ PRAVATA LUIS ANDR&Eacute;S P/ REIVINDICACI&Oacute;N", originaria del Cuarto Juzgado en lo Civil, Comercial y Minas de San Rafael, de esta Segunda Circunscripci&oacute;n Judicial, venida a conocimiento del Tribunal en virtud del recurso de apelaci&oacute;n de fs. 541, contra la resoluci&oacute;n de fs. 530/538 y vta.</p>
<p>Llegados los autos a la Alzada, a fs. 543 se orden&oacute; expresar agravios al apelante, lo que fue cumplido a fs. 544/557. Corrido traslado a la contraria, contest&oacute; a fs. 559/562 y vta. Con lo cual, qued&oacute; la causa en estado de fallo, practic&aacute;ndose a fs. 569 el correspondiente sorteo de votaci&oacute;n; cuyo resultado fue el siguiente, doctores: Ra&uacute;l Alejandro Bonino, Sebasti&aacute;n Ariel Mar&iacute;n, Dar&iacute;o Fernando Bermejo.</p>
<p>De conformidad con lo que establece el art. 141 del C&oacute;digo Procesal Civil, se plantean las siguientes cuestiones a resolver:</p>
<p>1ra.: &iquest;Es justa la sentencia?</p>
<p>2da.: Costas y honorarios.</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N, EL DR. BONINO DIJO:</p>
<p>I. ANTECEDENTES Y RECURSO</p>
<p>I.a. Sentencia </p>
<p>A fs. 530/538 y vta., la Sra. Jueza de Primera Instancia admiti&oacute; la acci&oacute;n de reivindicaci&oacute;n interpuesta por Carolina Groisman y conden&oacute; a Luis Andr&eacute;s Pravata a restituir el inmueble ubicado con frente a calle Adolfo Calle sin n&uacute;mero, del distrito El Cerrito, de este departamento de San Rafael, provincia Mendoza, constante de una superficie de 4 has 329 m2, inscripto en el Registro de la Propiedad Ra&iacute;z en la matr&iacute;cula n&ordm; 53.057/17 del folio real de San Rafael.</p>
<p></p>
<p>En tanto que desestim&oacute; las excepciones de falta de legitimaci&oacute;n sustancial pasiva y de prescripci&oacute;n adquisitiva interpuestas por el accionado.</p>
<p>Para as&iacute; resolver, consider&oacute; que el t&iacute;tulo invocado por la actora proviene de los siguientes antecedentes: La administradora y heredera de Luis Bertona, transfiri&oacute; 10has., 3833m2 y 88dm2 a Bonder Groisman Compa&ntilde;&iacute;a Constructora SRL en el a&ntilde;o 1986. Tal propiedad se desmembr&oacute; en tres t&iacute;tulos: "t&iacute;tulo primero: Bonder Groisman Compa&ntilde;&iacute;a Constructora S.R.L., hoy Carolina Marcia Groisman, de 4has., 329m2 y 11dm2, transmitido en el a&ntilde;o 2009; t&iacute;tulo segundo: Sindicato de Trabajadores de Industrias de la Alimentaci&oacute;n, 4has., 329m2 y 11dm2; y, t&iacute;tulo tercero: Casta&ntilde;o, Juana y otros de 1ha., 4469m2 y 29dm2".</p>
<p>De acuerdo a los testimonios y la inspecci&oacute;n ocular rendidas, la aquo concluy&oacute; que la fracci&oacute;n ocupada por el demandado, se encuentra ubicada sobre el "t&iacute;tulo tercero" mencionado y, no sobre el "t&iacute;tulo primero" perteneciente a la actora de autos.</p>
<p>De este modo, consider&oacute; que los pagos de servicio de electricidad no pod&iacute;an imputarse como a la propiedad pretendida por la actora, al igual que el pago realizado al Departamento General de Irrigaci&oacute;n, atento a que la nomenclatura catastral indicada, no condice con la que le corresponde a la propiedad de la reivindicante.</p>
<p>Que si bien se encuentra acreditada la realizaci&oacute;n sobre el terreno de la demandante por parte del reivindicado de la colocaci&oacute;n de un alambrado para lindar su inter&eacute;s y siembra de estaci&oacute;n, los mismos reci&eacute;n se revelaron en el a&ntilde;o 2009 y 2010.</p>
<p>I.b. Recurso del demandado</p>
<p>Se&ntilde;ala que es inexacto que al a&ntilde;o 1986 no se encontrara en posesi&oacute;n de parte del inmueble reivindicado. Dice que la Juzgadora parte de los t&iacute;tulos registrados, pero sin tener en cuenta la situaci&oacute;n de hecho. Los t&iacute;tulos agregados en autos son posteriores al ejercicio de la posesi&oacute;n del inmueble que se pretende reivindicar. En ninguno de los t&iacute;tulos se ha podido probar que los nuevos titulares hayan entrado en la posesi&oacute;n del inmueble transferido ni que la transmitente haya estado en posesi&oacute;n. Sostiene que en la propiedad se encontraba su parte, que ejerc&iacute;a la posesi&oacute;n a t&iacute;tulo de due&ntilde;o. Relata que su padre y su parte trabajaban en la propiedad de Bertona desde 1955. Que en mayo de 1983 volvi&oacute; a la finca, como propietario, ya que la viuda de Bertona le dio en pago de acreencias laborales una fracci&oacute;n de 2 has. 8709 m2 de lo que hoy es el t&iacute;tulo 2, y aproximadamente una hect&aacute;rea de lo que es hoy el t&iacute;tulo 3, donde se encontraba la casa. Que all&iacute; nacieron sus hijos y fue la sede de su actividad laboral, ya que se dedic&oacute; al cultivo y sembrad&iacute;o. Que existen fotos de los cultivos.</p>
<p>Aduce que no es cierto que el cerramiento de la propiedad se hizo en 2010, sino que parte estaba realizado al recibir la posesi&oacute;n y el resto lo efectu&oacute; no m&aacute;s all&aacute; de 1984.</p>
<p>Que ha demostrado que en el a&ntilde;o 1984 se encontraba en el domicilio de Adolfo Calle 1998, por nacimiento de sus hijos. Que pagaba suministro de energ&iacute;a de Adolfo Calle 2280, sobre terreno de la actora, de ah&iacute; extend&iacute;a un cable para dotar de energ&iacute;a a la vivienda ocupada, y en el a&ntilde;o 2000 construy&oacute; una pilastra.</p>
<p>Que al adquirir BonderGroisman la propiedad, Pravata ya ocupaba a t&iacute;tulo de due&ntilde;o. Por ello, ni tal empresa, ni la continental ni Bonder ni Groisman entraron en la posesi&oacute;n de la porci&oacute;n de terreno ocupada por su parte. Que por ello se agravia de la conclusi&oacute;n de la Sra. Jueza sobre la legitimaci&oacute;n activa de la actora, quien no tuvo la posesi&oacute;n del predio.</p>
<p>Alega un relato parcializado de los testimonios de Luj&aacute;n, Rivas, Herrera, Coria y Gozzo, sobre la extensi&oacute;n ocupada por Pravata, y que la misma no se refiere al t&iacute;tulo 3, sino a la reivindicada.</p>
<p>Se agravia de la valoraci&oacute;n del testimonio del agrimensor Rodrigo. Que inform&oacute; que no conoc&iacute;a a la actora, cuando realiz&oacute; trabajos por ella encomendados. Que mensur&oacute; parcializadamente la propiedad ante el obst&aacute;culo que ten&iacute;a de la posesi&oacute;n de Pravata, minti&oacute;, nunca ingres&oacute; ni recorri&oacute; la propiedad del demandado.</p>
<p>Se agravia del incorrecto m&eacute;rito de la absoluci&oacute;n de posiciones. Dice que miente, que no conoce la zona y que si fue, es imposible que no haya visto a Pravata, el sembrad&iacute;o, etc.</p>
<p>Se agravia de la incorrecta valoraci&oacute;n de la inspecci&oacute;n ocular. Que de all&iacute; queda claro que la &uacute;nica forma que ten&iacute;a la actora de ingresar al inmueble era por la tranquera de Pravata. Que ello demuestra que nunca tom&oacute; posesi&oacute;n del mismo.</p>
<p>Se agravia de que con el informe de AFIP haya sostenido que en el 2005 haya tenido otro domicilio, cual es el domicilio de COMERCO. Que existen DNI que demuestran que viv&iacute;a en la propiedad de Adolfo Calle.</p>
<p>Finalmente, cuestiona que no se haya realizado un tratamiento de la defensa de falta de legitimaci&oacute;n pasiva, por estar demand&aacute;ndose la devoluci&oacute;n de hect&aacute;reas que nunca tuvo en su poder.</p>
<p>I.c. Contestaci&oacute;n de la actora</p>
<p>Alega que el escrito de expresi&oacute;n de agravios no contiene la exposici&oacute;n de un razonamiento cr&iacute;tico y concreto que demuestre el desacierto de la sentencia apelada.</p>
<p>Que todas las pruebas colectadas ubican a Pravata en un inmueble colindante y que es reci&eacute;n en el a&ntilde;o 2009 que alambra una parte del inmueble de su propiedad.</p>
<p>Que el demandado no ha probado la realizaci&oacute;n de mejora alguna. Que si entraron en la posesi&oacute;n como servidores de Bertona, debi&oacute; acreditar la interversi&oacute;n del t&iacute;tulo. Que los testigos referencian la ocupaci&oacute;n de Pravata en el t&iacute;tulo 3. Que las afirmaciones de Rodrigo se encuentran respaldadas en otras pruebas.</p>
<p>En relaci&oacute;n a la defensa de falta de legitimaci&oacute;n pasiva, se&ntilde;ala que la naturaleza de la acci&oacute;n ejercida deriva del t&iacute;tulo y la prueba debe versar sobre el derecho a la posesi&oacute;n y el acto de desapoderamiento, los que se encuentran probados. El inmueble es uno s&oacute;lo, ya que no se encuentra jur&iacute;dicamente dividido.</p>
<p></p>
<p>II. SUFICIENCIA DEL RECURSO</p>
<p>Conforme lo solicitado por la parte actoraapelada, corresponde analizar la suficiencia de la expresi&oacute;n de agravios, a la luz de lo dispuesto por el c&oacute;digo de rito.</p>
<p>Como es sabido, el art. 137 del CPCCT impone al apelante, fundar adecuadamente su recurso, debiendo reunir el evento requisitos de suficiencia, bajo apercibimiento de declararse desierto el mismo.</p>
<p>"Las normas requieren que la expresi&oacute;n de agravios puntualice, en forma precisa y concreta, los errores en la apreciaci&oacute;n de las pruebas o en el derecho aplicado en la sentencia, refiri&eacute;ndose a los considerandos impugnados, a los medios de prueba analizados y a las normas legales cuya aplicaci&oacute;n se discute. La expresi&oacute;n de agravios, como todo pedimento que se lleva a cabo en el proceso, debe ser concreto, preciso y claro, en otras palabras, suficiente, dado que en el sistema dispositivo que nos rige, esta etapa procesal se erige como la cu&ntilde;a que tiende a romper el fallo atacado; pero para ello, atento el adagio romano 'tantum devolotum quantum appellatum', hace falta que el quejoso ponga de manifiesto los errores de la providencia impugnada. Si este embate no se cumple o se lleva a cabo en forma deficitaria, el decisorio deviene firme, ya que es el atacante quien a trav&eacute;s de su expresi&oacute;n fija el &aacute;mbito funcional de la Alzada; la que no est&aacute; facultada institucionalmente para suplir los d&eacute;ficit argumentales del recurrente, ni para ocuparse de las quejas que &eacute;ste no produjo" (conf. Hitters, Juan Carlos, T&eacute;cnica de los recursos ordinarios, La Plata, 1985, p&aacute;g. 440)" (L.S.C. 48, FS. 177/215, 06/11/2013).</p>
<p>De la lectura del libelo recursivo de fs. 544/557, puede advertirse que, m&aacute;s all&aacute; de la dispersi&oacute;n de los argumentos y la exposici&oacute;n un tanto promiscua de los agravios, en general, el demandado ha cumplido con los requerimientos impuestos por el c&oacute;digo de rito, en tanto ha cuestionado la valoraci&oacute;n de la prueba sobre la extensi&oacute;n de su posesi&oacute;n, la legitimaci&oacute;n activa de Carolina Groisman para promover el proceso, como asimismo la falta de tratamiento de la defensa de falta de legitimaci&oacute;n sustancial pasiva.</p>
<p>Por otro lado, no puede soslayarse que la tendencia actual de la jurisprudencia se&ntilde;ala que la apreciaci&oacute;n de la expresi&oacute;n de agravios debe realizarse con un criterio amplio a fin de no afectar el derecho de defensa de las partes, aconsej&aacute;ndose a la Alzada no autolimitarse en sus poderes revisivos con interpretaciones demasiado severas que terminan frustrando el recurso del impugnante. Por eso es que, si existe una m&iacute;nima suficiencia en el memorial, no corresponde declarar la deserci&oacute;n del recurso (conf. L.A.C. 57, FS. 146/150, 28/11/2012; L.S.C. 48, FS. 177/215, 06/11/2013).</p>
<p>En consecuencia, es que debe descartarse la sanci&oacute;n de deserci&oacute;n e ingresar al tratamiento del remedio. Ello sin perjuicio del an&aacute;lisis de suficiencia que pueda hacerse en concreto respecto a determinados agravios en particular.</p>
<p>III. NORMATIVA SUSTANCIAL APLICABLE</p>
<p>Dada la fecha de interposici&oacute;n de la acci&oacute;n reivindicatoria (30/12/2013) y la de los hechos alegados por la actora para justificar su pretensi&oacute;n, como asimismo los del demandado para fundar la excepci&oacute;n de prescripci&oacute;n adquisitiva, es que corresponde analizar el caso a la luz del C&oacute;digo Civil velezano (conf. art. 7 CCyC y S.C.J.M., causa N&deg; 13005975179/1, "GUAJARDO", 15/12/2016); sin perjuicio de las referencias que puedan hacerse del nuevo ordenamiento civil, al s&oacute;lo efecto interpretativo.</p>
<p></p>
<p>IV. TRATAMIENTO DEL RECURSO</p>
<p>IV.a. Cuestiones no controvertidas</p>
<p>Ante todo, resulta &uacute;til poner de resalto en forma cronol&oacute;gica, aquellos aspectos f&aacute;cticos que no son objeto de controversia en la presente causa:</p>
<p>En fecha 08/12/1967, Luis Bertona Boggio adquiri&oacute; un inmueble sobre Adolfo Calle s/n del Distrito El Cerrito, mediante Escritura n&deg; 422 (conf. antecedente de dominio, fs. 12 y vta.).</p>
<p>Para el a&ntilde;o 1984, existen elementos que dan cuenta de que el demandado Luis Pravata ya se encontraba ocupando una vivienda ubicada en Adolfo Calle n&deg; 1998, dentro del inmueble referenciado (conf. fs. 60 y testimonios rendidos). No existe controversia sobre la ocupaci&oacute;n de dicha vivienda y sobre lo que despu&eacute;s ser&aacute; la fracci&oacute;n C o t&iacute;tulo 3. Lo debatido es el ejercicio de actos posesorios sobre la extensi&oacute;n correspondiente al t&iacute;tulo 1 reivindicado, lo que se abordar&aacute; al tratar los agravios. </p>
<p>En fecha 07/08/1986, la administradora definitiva de la sucesi&oacute;n de Luis Bertona, Sra. Leonor Urquiza de Bertona, transfiri&oacute; a favor de la firma BonderGroisman C&iacute;a. Const. S.R.L., el inmueble constante de 10 has. 3.833,88 m2 (conf. fs. 11/13).</p>
<p>En fecha 22/12/1988, la sociedad vendi&oacute; al Sindicato de Trabajadores de Industrias de la Alimentaci&oacute;n, la fracci&oacute;n A (o t&iacute;tulo 2) constante de 4 has. 6.552,98m2 y la fracci&oacute;n C (o t&iacute;tulo 3, donde se ubica la vivienda, conf. fs. 63) constante de 1 ha. 4.469,29m2 (conf. fs. 10/13, expte. AEV n&deg; 59.103).</p>
<p>En fecha 14/04/2008, el Agrim. Roberto Rodrigo confeccion&oacute; plano de mensura sobre la restante fracci&oacute;n de la propiedad de BonderGroisman S.R.L., constante de una superficie de 4 ha. 0.329,11 m2 (t&iacute;tulo 1, reivindicado en estos autos), visado bajo el n&deg; 17/57939 (conf. fs. 23). Respecto al mencionado plano, se encuentra controvertida la constancia del agrimensor, en cuanto a la inexistencia de alambrados y el car&aacute;cter inculto del terreno, lo que se abordar&aacute; m&aacute;s adelante. </p>
<p>En fecha 29/04/2009, el Agrim. Miguel A. Issolio confeccion&oacute; plano de mensura para t&iacute;tulo supletorio a solicitud de Luis Pravata, sobre parte del inmueble adquirido originariamente por BonderGroisman S.R.L., por una superficie de 4 has. 6091,40 m2. Afectaba al t&iacute;tulo 1, a&uacute;n de propiedad de la sociedad, en 2 has. 8709,73 m2; al t&iacute;tulo 2, de propiedad del Sind. Trab. Ind. Alim., en 2.913,41 m2; y al t&iacute;tulo 3 (donde se ubica la vivienda), oportunamente adquirido por el Sindicato, en su integridad, por 1 ha. 4468,26 m2. Hizo constar la existencia de alambrados en todo el per&iacute;metro pretendido (conf. fs. 63). </p>
<p>En fecha 19/06/2009, BonderGroisman S.R.L. (hoy Continental C&iacute;a. Const. S.R.L.) transfiri&oacute; en venta a Carolina Marcia Groisman (30%) y Sonia Gladys Bonder (70%), la fracci&oacute;n mensurada por Rodrigo (t&iacute;tulo 1), constante de 4 has. 0.329,11 m2 (conf. fs. 9/10).</p>
<p>En fecha 10/09/2010, Carolina Groisman acept&oacute; la donaci&oacute;n del 70% indiviso de titularidad de Sonia Bonder (conf. fs. 4/8).</p>
<p>En fecha 15/09/2010, el Agrim. Rodrigo actualiz&oacute; el plano de mensura n&deg; 17/57939. Hizo constar la existencia de alambrados (conf. fs. 431).</p>
<p>En fecha 07/12/2010, el Sindicato de Trabajadores de Industrias de la Alimentaci&oacute;n interpuso acci&oacute;n de reivindicaci&oacute;n en contra de Luis Pravata, sobre 2.954 m2 correspondientes al t&iacute;tulo 2, declar&aacute;ndose rebelde al demandado y concluyendo con sentencia favorable a la actora (conf. expte. AEV n&deg; 59.103).</p>
<p>En fecha 07/12/2010, Luis Pravata promovi&oacute; proceso por prescripci&oacute;n adquisitiva sobre el terreno correspondiente al plano confeccionado por Miguel Issolio, concluyendo por desistimiento del proceso (conf. expte. AEV n&deg; 1.700).</p>
<p>En fecha 25/04/2011, Carolina Groisman interpuso acci&oacute;n de reivindicaci&oacute;n de contra de Luis Pravata, que concluy&oacute; por desistimiento del proceso (conf. expte. AEV n&deg; 1.875).</p>
<p>En fecha 30/12/2013, se promovi&oacute; el presente proceso por reivindicaci&oacute;n (conf. fs. 41).</p>
<p>IV.b. Extensi&oacute;n de la posesi&oacute;n</p>
<p>Tal como se se&ntilde;al&oacute; al analizar la suficiencia del recurso, el libelo recursivo presenta una dispersi&oacute;n de las quejas que dificulta su abordaje. No obstante, una lectura integral del mismo, permite extraer que el demandado ha cuestionado la consideraci&oacute;n de la aquo acerca de que su ocupaci&oacute;n se limit&oacute; a la fracci&oacute;n C o t&iacute;tulo 3, constante de una superficie de 1 ha. 4.469,29m2, que es donde se encuentra la vivienda habitada y que no resulta objeto del presente proceso, en el que se pretende la reivindicaci&oacute;n del inmueble correspondiente al t&iacute;tulo 1.</p>
<p>As&iacute;, bajo el segundo agravio, Pravata alega una valoraci&oacute;n parcializada de los testimonios de Luj&aacute;n, Rivas, Herrera, Coria y Gozzo.</p>
<p>Se&ntilde;ala que debe interpretarse que los testigos se han pronunciado exclusivamente acerca de la ocupaci&oacute;n del t&iacute;tulo 1 reivindicado, puesto que s&oacute;lo se les interrog&oacute; en relaci&oacute;n a la posesi&oacute;n de tal inmueble, y no sobre la fracci&oacute;n C o t&iacute;tulo 3.</p>
<p>La queja no puede prosperar, puesto que si bien la segunda pregunta contenida en el pliego interrogatorio de fs. 150 vta. estaba concretamente dirigida a consultar respecto al ejercicio de la posesi&oacute;n sobre el inmueble correspondiente al t&iacute;tulo 1 de propiedad de Groisman, lo cierto es que todos los testigos se refirieron primordialmente a la vivienda ocupada por Pravata en la esquina de Adolfo Calle y Namuncur&aacute;, que se encuentra ubicada en el t&iacute;tulo 3.</p>
<p>Ello da cuenta de que las referencias de los deponentes no se limitaron a la fracci&oacute;n consultada, sino al inmueble en general ubicado entre Adolfo Calle, Namuncur&aacute;, San Mart&iacute;n y La Vendimia, sin discriminaci&oacute;n de fracciones ni t&iacute;tulos, cuyo conocimiento no puede resultarles exigibles, teniendo en cuenta la complejidad de los l&iacute;mites. </p>
<p>Por otro lado, no se advierte la valoraci&oacute;n parcializada de los testimonios atribuida a la sentencia.</p>
<p>As&iacute;, el testigo Jos&eacute; Miguel Gozzo (fs. 226 y vta.), inspector de cauce, fue determinante al se&ntilde;alar que las plantaciones de Pravata se extienden por aproximadamente una hect&aacute;rea o una hect&aacute;rea y cuarto.</p>
<p>En similar sentido, Jos&eacute; Carmelo Coria (fs. 225 y vta.), tomero, refiri&oacute; que la dimensi&oacute;n de la chacra es de una hect&aacute;rea o un poco m&aacute;s. Que ocupa una hect&aacute;rea y media o un poco m&aacute;s. </p>
<p></p>
<p>La declaraci&oacute;n de los sujetos precedentes resulta relevante, no s&oacute;lo por su concordancia y referencia expl&iacute;cita a actos posesorios concretos realizados por Pravata a los t&eacute;rminos del art. 2384 CC (cultura del terreno), sino porque en nuestra Provincia, los tomeros e inspectores de cauce son funcionarios con conocimiento especial del territorio, en lo que se refiere a los inmuebles con derecho de riego.</p>
<p>Como puede advertirse de los testimonios precedentes, la ocupaci&oacute;n relatada, se limita a la vivienda ubicada en Adolfo Calle y Namuncur&aacute;, y al sector aleda&ntilde;o no mayor a una hect&aacute;rea y media, lo que coincide con la fracci&oacute;n C o t&iacute;tulo 3, no perteneciente a estos autos, tal como lo concluy&oacute; la a quo.</p>
<p>La extensi&oacute;n precedente, resulta concordante con el an&aacute;lisis hist&oacute;rico de las im&aacute;genes de Google Earth obrante a fs. 166/174 y de p&uacute;blico acceso mediante internet. La primera imagen que data del a&ntilde;o 2003, da cuenta de la inexistencia de cultivos y el car&aacute;cter inculto del inmueble reivindicado, cultivos que se limitaban al t&iacute;tulo 3 aleda&ntilde;o a la vivienda. Reci&eacute;n en el a&ntilde;o 2010, aparecen indicios de sembrad&iacute;o en la propiedad objeto de autos. </p>
<p>Si bien los testigos Luj&aacute;n (fs. 221 y vta.) y Rivas (fs. 222) afirmaron que Pravata ocupaba un terreno de 4 o 5 has., coincidente con lo pretendido en el plano para t&iacute;tulo supletorio, se trata de una mera afirmaci&oacute;n gen&eacute;rica, sin dar cuenta de la concreta extensi&oacute;n de los cultivos, a diferencia de la precisi&oacute;n dada por Gozzo y Coria.</p>
<p>A los fines de justificar el ejercicio de la posesi&oacute;n sobre el inmueble reivindicado, el accionado se&ntilde;ala que el servicio el&eacute;ctrico se corresponde con un domicilio ubicado en el t&iacute;tulo 1. En efecto, las boletas de fs. 74/116, dan cuenta como direcci&oacute;n de suministro, la de Adolfo Calle 2280.</p>
<p>Ahora bien, la queja resulta improcedente, puesto que a rengl&oacute;n seguido, el propio recurrente explica que pagaba suministro de ese domicilio sobre terreno de la actora, pero a los fines de dotar de energ&iacute;a a la vivienda ocupada en el t&iacute;tulo 3, hacia donde extend&iacute;a un cable (conf. fs. 550 in fine). En consecuencia, debe tenerse por acertada la conclusi&oacute;n de la aquo, en cuanto a que los pagos no pueden imputarse como electricidad consumida en la propiedad reivindicada (conf. fs. 538).</p>
<p>Se&ntilde;ala tambi&eacute;n el accionado, que no es cierto que el cerramiento de la fracci&oacute;n pretendida por su parte sea reciente, sino que parcialmente estaba realizado al recibir la posesi&oacute;n en 1983 y el resto lo efectu&oacute; no m&aacute;s all&aacute; de 1984.</p>
<p>Este agravio tampoco puede proceder, por cuanto el plano confeccionado por el Agrim. Rodrigo en fecha 14/04/2008, da cuenta de que a esa &eacute;poca no exist&iacute;an alambrados (conf. fs. 23). Los mismos reci&eacute;n aparecen en el plano confeccionado por Miguel Issolio en fecha 29/04/2009 (conf. fs. 63).</p>
<p>Sin perjuicio de los reparos que el apelante opone a la labor y al testimonio del Agrim. Rodrigo, lo cierto es que la verosimilitud de la constancia de inexistencia de alambrados a la &eacute;poca en que el profesional efectu&oacute; la primera mensura (abril de 2008), surge del testimonio obrante a fs. 53 y vta. del expediente venido ad effectum videndi n&ordm; 59.103, en que el testigo Barandalla manifest&oacute; que Pravata comenz&oacute; con el cercamiento en diciembre de 2008. N&oacute;tese que al realizar una actualizaci&oacute;n del plano en setiembre de 2010, el Agrim. Rodrigo hizo constar la existencia de los alambrados (conf. fs. 431), lo que resulta conteste con el plano de Issolio y la fecha de su levantamiento conforme al testimonio rese&ntilde;ado. </p>
<p>En tanto que la verosimilitud de la constancia dejada por el Agrim. Rodrigo sobre el car&aacute;cter inculto del inmueble adquirido por Carolina Groisman, es conteste con el propio plano para t&iacute;tulo supletorio acompa&ntilde;ado por el demandado (conf. fs. 63), con los testimonios de Gozzo y Coria sobre la extensi&oacute;n de los cultivos de Pravata y fundamentalmente con las constancias de las im&aacute;genes hist&oacute;ricas de Google Earth ya referidas.</p>
<p>Atento a lo expuesto, corresponde rechazar las quejas analizadas precedentemente, confirm&aacute;ndose la conclusi&oacute;n de la a uo acerca de que la ocupaci&oacute;n invocada por Pravata se refiere a una propiedad ajena a la litis (fracci&oacute;n C o t&iacute;tulo 3) y que reci&eacute;n se habr&iacute;a extendido al inmueble reivindicado en los a&ntilde;os 2009/2010.</p>
<p>IV.c. Legitimaci&oacute;n activa de Carolina Groisman</p>
<p>El recurrente se agravia de que la Sra. Jueza de Primera Instancia haya considerado que Carolina Groisman gozaba de legitimaci&oacute;n activa para promover la acci&oacute;n de reivindicaci&oacute;n.</p>
<p>A tales fines, sostiene que la misma nunca adquiri&oacute; la posesi&oacute;n del inmueble, como tampoco su antecesora Bonder Groisman S.R.L., puesto que su parte se encontraba ocupando la propiedad a t&iacute;tulo de due&ntilde;o desde 1983. En este aspecto, insiste en que la absoluci&oacute;n de posiciones y la inspecci&oacute;n ocular revelan que Groisman jam&aacute;s ingres&oacute; a su propiedad y que no conoce la zona. </p>
<p>Ante todo, debe decirse que la presente queja resulta insuficiente a los t&eacute;rminos del art. 137 CPCCT, puesto que el recurrente no rebate ni se hace cargo de argumentos dirimentes de la aquo que justificaron la soluci&oacute;n dada, a&uacute;n teniendo por cierto que Groisman nunca recibi&oacute; la tradici&oacute;n del inmueble.</p>
<p>En efecto, la sentenciante concluy&oacute; que cab&iacute;a presumir la posesi&oacute;n de la heredad en disputa por parte de la viuda de Bertona desde el a&ntilde;o 1967 fecha muy anterior a la ocupaci&oacute;n posesoria invocada por el demandado, por lo que la circunstancia de que la actora no haya ingresado a la posesi&oacute;n del predio, no obstaba el ejercicio de la acci&oacute;n, en tanto estaba en juego a su favor, la presunci&oacute;n de que tal tradici&oacute;n se hab&iacute;a cumplido en alguno de antecesores, lo que bastaba para que como sucesora pudiera ampararse en los derechos que hubiesen tenido aquellos para reivindicar.</p>
<p>Tal como afirma el demandado, no existen dudas de que al momento en que Carolina Groisman y Sonia Bonder adquirieron por compraventa el inmueble correspondiente al t&iacute;tulo 1 (19/06/2009), Pravata ya hab&iacute;a ingresado a realizar actos posesorios sobre parte del mismo, por lo menos mediante cerramiento con alambrado (conf. plano de fs. 63). Ello implica que a las compradoras no pudo hac&eacute;rseles tradici&oacute;n de la cosa, por inexistencia de posesi&oacute;n vacua, a los t&eacute;rminos del art. 2383 C&oacute;digo Civil.</p>
<p>Ahora bien, como lo se&ntilde;al&oacute; la a quo, la orientaci&oacute;n doctrinaria y jurisprudencial actual se inclina a favor de la reivindicaci&oacute;n por el comprador al que no se le hizo la tradici&oacute;n, en el entendimiento de que al celebrar la compraventa, se produjo la cesi&oacute;n de todos los derechos y acciones del vendedor, entre las que se encuentra la acci&oacute;n reivindicatoria (conf. Beatriz Are&aacute;n, "Derechos reales", Ed. Hammurabi, 2003, t. 2, p. 922/927).</p>
<p>Por su parte el art. 2790 CC preve&iacute;a en forma an&aacute;loga al actual art. 2256 inc. c CCyC el caso de que el actor presentara t&iacute;tulos anteriores a la posesi&oacute;n del reivindicado y &eacute;ste no presenta t&iacute;tulo alguno, en cuyo caso juega a favor del actor la presunci&oacute;n de que el autor de dicho t&iacute;tulo anterior, era poseedor y propietario de la heredad reclamada, no siendo necesario remontarse m&aacute;s atr&aacute;s, en la investigaci&oacute;n de su derecho.</p>
<p>"El accionante, apoyado en la presunci&oacute;n de propiedad en cabeza de ese antecesor, puede ejercer la acci&oacute;n reivindicatoria ... como cesionario impl&iacute;cito de ella" (Cossari Nelson, en "C&oacute;digo Civil y Comercial comentado", Ed. La Ley, 2015, t. X, p. 800).</p>
<p>En el caso, la actora acompa&ntilde;&oacute; a fs. 11/13, el t&iacute;tulo antecedente, mediante el que Bonder Groisman C&iacute;a. Const. S.R.L. adquirieron un inmueble de mayor superficie a la viuda de Bertona, en fecha 07/08/1986.</p>
<p>Anteriormente hemos concluido que para esa &eacute;poca, el actor s&oacute;lo habr&iacute;a ocupado lo que ser&iacute;a la fracci&oacute;n C o t&iacute;tulo 3, pero no estaba en posesi&oacute;n del predio reivindicado.</p>
<p>Pero si nos remontamos m&aacute;s en el tiempo, en la escritura mencionada, se encuentra el estudio de antecedentes previos, que se remonta a la adquisici&oacute;n que realiz&oacute; Luis Bertona Boggio, en fecha 08/12/1967, mediante Escritura n&deg; 422 (conf. fs. 12 y vta.), &eacute;poca muy anterior a la ocupaci&oacute;n con caracteres de posesi&oacute;n invocada por Pravata (1983), quien adem&aacute;s reconoci&oacute; el ejercicio de la posesi&oacute;n por Bertona.</p>
<p>En este aspecto, cabe tener presente que "no es indispensable acompa&ntilde;ar las diversas y sucesivas escrituras traslativas que constituyen los antecedentes del t&iacute;tulo del reivindicante, sino que resultan suficientes las constancias asentadas por el escribano en la escritura &uacute;ltima de las anteriores trasmisiones, si se las individualiza debidamente" (conf. Papa&ntilde;oKiperDillonCausse, "Derechos reales", Ed. Astrea, 2004, t. 2, p. 430).</p>
<p>Teniendo en cuenta la existencia de antecedentes dominiales anteriores a la posesi&oacute;n del demandado y la presunci&oacute;n contenida en el art. 2790 CC, es que cabe rechazar las quejas abordadas en el presente ac&aacute;pite y confirmar la legitimaci&oacute;n activa de la actora.</p>
<p>IV.d. Defensa de falta de legitimaci&oacute;n pasiva</p>
<p>Al interponer demanda, la actora se&ntilde;al&oacute; venir a interponer acci&oacute;n ordinaria de reivindicaci&oacute;n en contra de Luis Pravata y todos los ocupantes del inmueble inscripto a la Matr&iacute;cula N&deg; 53.057/17, constante de una superficie de 4 has. 329,11m2. Se&ntilde;al&oacute; que la legitimaci&oacute;n pasiva de Luis Pravata surg&iacute;a de la medida previa realizada en los autos n&deg; 1875, que lo pon&iacute;a en el car&aacute;cter de actual poseedor del inmueble. Solicit&oacute; se ordenara la inmediata restituci&oacute;n de la propiedad.</p>
<p>Al contestar demanda, Pravata plante&oacute; falta de legitimaci&oacute;n sustancial pasiva respecto a la porci&oacute;n de terreno sobre la que no ejerc&iacute;a posesi&oacute;n alguna, ya que aleg&oacute; poseer &uacute;nicamente 2 has. 8709,73m2, comprendidos en los l&iacute;mites del plano para t&iacute;tulo supletorio confeccionado por el Agrim. Issolio.</p>
<p></p>
<p>A fs. 182 y vta., la actora resisti&oacute; la defensa de falta de legitimaci&oacute;n pasiva, se&ntilde;alando que era a todas luces improcedente, puesto que no pod&iacute;a indagar en la mente del accionado la extensi&oacute;n de su pretensi&oacute;n. Al igual que en esta instancia, manifest&oacute; que la acci&oacute;n reivindicatoria tiene como fundamento y prueba determinante un t&iacute;tulo y el dominio del titular se extiende en toda su extensi&oacute;n. Por lo que el reivindicante debe basarse en ese t&iacute;tulo, a&uacute;n cuando el usurpador pretenda poseer una extensi&oacute;n menor.</p>
<p>Sin mayores consideraciones, la Sra. Jueza de grado desestim&oacute; la excepci&oacute;n de falta de legitimaci&oacute;n sustancial pasiva y admiti&oacute; integralmente la demanda, condenando al se&ntilde;or Luis Andr&eacute;s Pravata a restituir a la actora Carolina Marcia Groisman, el inmueble constante de una superficie de cuatro (4) hect&aacute;reas, trescientos veintinueve (329) metros cuadrados y once (11) dec&iacute;metros cuadrados.</p>
<p>El demandado se agravia de que la a quo no haya realizado un tratamiento de la defensa de falta de legitimaci&oacute;n pasiva, por estar demand&aacute;ndose por la devoluci&oacute;n de hect&aacute;reas que nunca tuvo en su poder.</p>
<p>Efectivamente, se advierte que en modo invariable Luis Pravata ha sido conteste en invocar la posesi&oacute;n del inmueble de la actora, s&oacute;lo y exclusivamente en la porci&oacute;n existente al sur de calle La Vendimia, constante de una superficie de 2 has. 8.709,73m2 (conf. fs. 63). As&iacute; surge del plano para t&iacute;tulo supletorio de fs. 63; de la pretensi&oacute;n incoada en los autos AEV n&deg; 1.700 por prescripci&oacute;n adquisitiva; de la medida previa y la contestaci&oacute;n de demanda obrantes a fs. 60 y 145/156 de los autos AEV n&deg; 1.875; como asimismo del responde en estos autos.</p>
<p>Es adem&aacute;s sobre tal porci&oacute;n ubicada al sur de calle La Vendimia donde se han acreditado los actos de cercamiento y sembrad&iacute;o sobre el inmueble de la actora (conf. inspecci&oacute;n ocular de fs. 488 y vta., plano de fs. 431, im&aacute;genes de Google Earth de fs. 166/174, entre otros).</p>
<p>En consecuencia, asiste raz&oacute;n al recurrente, en cuanto a que corresponde admitir la defensa de falta de legitimaci&oacute;n pasiva y rechazar parcialmente la acci&oacute;n sobre la porci&oacute;n del inmueble ubicada al norte de calle La Vendimia.</p>
<p>El argumento de la actora acerca de que la acci&oacute;n real tiene fundamento en el t&iacute;tulo, por el total de su extensi&oacute;n, no resulta acertado, por cuanto ello no le impone pretender frente al poseedor y compelerle a litigar por la restituci&oacute;n de parcelas no ocupadas, m&aacute;xime cuando en el caso exist&iacute;an demarcaciones f&iacute;sicas que precisaban los l&iacute;mites de la ocupaci&oacute;n de Pravata (conf. alambrados constatados en los planos de fs. 63 y 431).</p>
<p>Accesoriamente corresponder&aacute; modificar la imposici&oacute;n de costas, imponi&eacute;ndolas en funci&oacute;n de los respectivos vencimientos, en tanto la actora resisti&oacute; la defensa de falta de legitimaci&oacute;n pasiva, a pesar de la alegaci&oacute;n del demandado y fundamentalmente ante la existencia de elementos anteriores al presente proceso que daban cuenta de la fracci&oacute;n realmente ocupada.</p>
<p>III. CONCLUSI&Oacute;N</p>
<p></p>
<p>Atento a todo lo expuesto, es que corresponde hacer lugar parcialmente al recurso de apelaci&oacute;n incoado por el demandado, s&oacute;lo en lo que se refiere a la admisi&oacute;n de la defensa de falta de legitimaci&oacute;n sustancial pasiva y el rechazo parcial de la acci&oacute;n, respecto a la porci&oacute;n del inmueble ubicada al norte de calle La Vendimia.</p>
<p>SOBRE LA MISMA CUESTI&Oacute;N, LOS DRES. MAR&Iacute;N Y BERMEJO DIJERON:</p>
<p>Que adhieren por sus fundamentos, al voto precedente.</p>
<p>SOBRE LA SEGUNDA CUESTION EL DR. BONINO DIJO:</p>
<p>I. Las costas</p>
<p>Las costas por la tramitaci&oacute;n del recurso de apelaci&oacute;n deben imponerse a la parte actora en cuanto prospera y al demandado en cuanto se rechaza (conf. art. 36 CPCCT).</p>
<p>II. Los honorarios</p>
<p>La regulaci&oacute;n de honorarios a los profesionales intervinientes, por su actuaci&oacute;n en la Alzada, deber&aacute; ser diferida hasta tanto se regulen los correspondientes a la instancia de origen y existan pautas para su cuantificaci&oacute;n.</p>
<p>As&iacute; lo voto.</p>
<p>SOBRE LA MISMA CUESTI&Oacute;N, LOS DRES. MAR&Iacute;N Y BERMEJO DIJERON:</p>
<p>Que adhieren por sus fundamentos, al voto precedente.</p>
<p>Con lo que se dio por terminado el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>S E N T E N C I A N&deg; .</p>
<p>SAN RAFAEL, 02 de noviembre de 2018.</p>
<p>Y V I S T O S:</p>
<p>Por lo que resulta del acuerdo precedentemente celebrado, se</p>
<p>R E S U E L V E:</p>
<p>I. ADMITIR parcialmente el recurso de apelaci&oacute;n interpuesto a fojas quinientos cuarenta y uno (fs. 541), y en consecuencia, MODIFICAR los dispositivos I, II y III de la sentencia de fojas quinientos treinta barra quinientos treinta y ocho (fs. 530/538), los que deber&aacute;n quedar redactados del siguiente modo:</p>
<p>"I. Desestimar la excepci&oacute;n de prescripci&oacute;n adquisitiva interpuesta por el accionado en su presentaci&oacute;n de fojas ciento treinta y nueve barra ciento cincuenta y uno (139/151). Admitir la defensa de falta de legitimaci&oacute;n sustancial pasiva en relaci&oacute;n a la porci&oacute;n del inmueble reivindicado no comprendida en el plano de mensura n&deg; 17/60153 (fs. 63).</p>
<p>II. Admitir parcialmente la demanda ordinaria de reivindicaci&oacute;n interpuesta a fojas treinta y ocho barra cuarenta (38/40) y, en consecuencia, condenar al se&ntilde;or Luis Andr&eacute;s Pravata y o cualquier otro ocupante, para que en el plazo de diez (10) d&iacute;as de quedar firme la presente, le restituya a la actora Carolina Marcia Groisman, el predio de 2 ha. 8.709,73m2 identificado en el plano de mensura n&deg; 17/60153 (fs. 63), ubicado dentro del inmueble inscripto en el Registro de la Propiedad Ra&iacute;z en la matr&iacute;cula n&uacute;mero cincuenta y tres mil cincuenta y siete barra diecisiete (53.057/17) de la ciudad de San Rafael, bajo apercibimiento de procederse a su desahucio por v&iacute;a judicial.</p>
<p>"III. Imponer las costas al demandado en cuanto procede la acci&oacute;n y a la actora en cuanto se rechaza".</p>
<p>II. IMPONER las costas a la actora en cuanto prospera el recurso y al demandado en cuanto se rechaza.</p>
<p>III. DIFERIR los honorarios de los profesionales intervinientes.</p>
<p>NOTIF&Iacute;QUESE por c&eacute;dula de oficio y oportunamente bajen.</p>
<p>Dr. Sebasti&aacute;n Mar&iacute;n Presidente</p>
<p>Dr. Dario F. Bermejo Juez</p>
<p>Dr. Ra&uacute;l A. Bonino Conjuez</p>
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
