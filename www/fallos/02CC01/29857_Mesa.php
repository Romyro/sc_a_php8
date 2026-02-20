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
<title>Mesa</title>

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
	<div class="expediente">Mesa, Nelson Eduardo vs. Pelloni, Leonardo Rodolfo s. Prescripci&oacute;n adquisitiva - Pelloni, Leonardo R. s. Quiebra - Tercer&iacute;a - Fuero de atracci&oacute;n</div>
	<div class="fecha">21/11/2018</div>
	<div class="tribunal">Primera C&aacute;mara en lo Civil, San Rafael,  Mendoza </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1575/19</span></p>	
			<div class="sumarios">
				<h4>Procesal - Provincia de Mendoza - Improcedencia - Posesi&oacute;n - Prueba</h4>
				<p>Trat&aacute;ndose de un proceso de usucapi&oacute;n, deviene improcedente pretender acreditar el ejercicio personal de la posesi&oacute;n de un inmueble por m&aacute;s de veinte a&ntilde;os, exclusivamente por testigos ya que la usucapi&oacute;n importa un medio excepcional de adquirir el dominio -lo que implica su extinci&oacute;n en cabeza del verdadero titular en virtud del principio de exclusividad-, por el cual se requiere que la comprobaci&oacute;n de los extremos exigidos por la ley surjan de manera insospechable, clara y convincente, exigi&eacute;ndose una prueba diversificada y compuesta, vedando que el pronunciamiento se base exclusivamente en prueba testimonial.</p>
				<h4>Procesal - Provincia de Mendoza - Improcedencia - Instrumentos p&uacute;blicos</h4>
				<p>En un juicio de usucapi&oacute;n resulta improcedente, el cuestionamiento de las actas labradas por oficiales de justicia y escribanos, en tanto constituyen instrumentos p&uacute;blicos que, mientras no sean arg&uuml;idos de falsos por acci&oacute;n civil o penal, hacen plena fe frente a las partes y terceros, de los hechos pasados por ante la presencia del oficial p&uacute;blico (conf. art. 979 y 993, CC), entre los que se encuentra la constataci&oacute;n de las personas que se encontraban ocupando el inmueble y la concreci&oacute;n de su lanzamiento, m&aacute;xime si el actor pretende acreditar el ejercicio personal de la posesi&oacute;n por m&aacute;s de veinte a&ntilde;os, exclusivamente mediante testigos.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->


		
<div id="texto" class="datos">
	<p>&nbsp;<br><b>Texto completo</b></p>
	<p>En la Ciudad de San Rafael, Provincia de Mendoza, a los 21 d&iacute;as del mes de noviembre de dos mil dieciocho, se re&uacute;ne la Excma. C&aacute;mara Primera de Apelaciones en lo Civil, Comercial, Minas, de Paz, Tributario y Familia de la Segunda Circunscripci&oacute;n Judicial, compuesta por los se&ntilde;ores Jueces doctores SEBASTI&Aacute;N ARIEL MAR&Iacute;N y DAR&Iacute;O FERNANDO BERMEJO, y el Sr. Conjuez RA&Uacute;L ALEJANDRO BONINO, quienes trajeron a deliberaci&oacute;n para resolver en definitiva la presente causa N&deg; 29.857/46.665, caratulada: "MESA NELSON EDUARDO C/ PELLONI LEONARDO RODOLFO P/ PRESCRIP. ADQUISITIVA y acum.46441 MESA NELSON E en J.33740 PELLONI LEONARDO R p/ QUIEBRA p/ TERCERIA p/ Fuero de Atracci&oacute;n", originaria del Juzgado de Procesos Concursales de San Rafael, de esta Segunda Circunscripci&oacute;n Judicial, venida a conocimiento del Tribunal en virtud del recurso de apelaci&oacute;n de fs. 566, contra la resoluci&oacute;n de fs. 558/565 y vta.</p>
<p>Llegados los autos a la Alzada, a fs. 580 se orden&oacute; expresar agravios al apelante, lo que fue cumplido a fs. 581/584 y vta. Corrido traslado a la contraria, contest&oacute; a fs. 593/606 y vta. Con lo cual, qued&oacute; la causa en estado de fallo, practic&aacute;ndose a fs. 609 el correspondiente sorteo de votaci&oacute;n; cuyo resultado fue el siguiente, doctores: Ra&uacute;l Alejandro Bonino, Sebasti&aacute;n Ariel Mar&iacute;n, Dar&iacute;o Fernando Bermejo.</p>
<p>De conformidad con lo que establece el art. 141 del C&oacute;digo Procesal Civil, se plantean las siguientes cuestiones a resolver:</p>
<p>1ra.: &iquest;Es justa la sentencia?</p>
<p>2da.: Costas y honorarios.</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N, EL DR. BONINO DIJO:</p>
<p>I. ANTECEDENTES Y RECURSO</p>
<p>I.a. Sentencia </p>
<p>La Sra. Jueza de Primera Instancia resolvi&oacute; rechazar la acci&oacute;n de prescripci&oacute;n adquisitiva incoada por Nelson Mesa en contra de Leonardo Pelloni, como asimismo la tercer&iacute;a de dominio o mejor derecho, sobre el inmueble matr&iacute;cula n&ordm; 4317/17, ubicado en Av. Ballofet n&ordm; 2.790, esquina Quintana-Cangallo, de esta Ciudad de San Rafael.</p>
<p>Para as&iacute; resolver en relaci&oacute;n a la usucapi&oacute;n, en primer lugar desestim&oacute; la invocaci&oacute;n de posesi&oacute;n por parte del propio Mesa desde hac&iacute;a m&aacute;s de 20 a&ntilde;os y los testimonios que dieron cuenta de tal hecho, con fundamento en la edad del actor y en expedientes ofrecidos como prueba (fs. 116 expte. n&deg; 116.678; fs. 25 expte. n&deg; 80.507-B; fs. 677/678, 698/704 y 728/730 expte. n&deg; 24.691), que acreditaban que antes del a&ntilde;o 2007, el mismo no ocupaba el inmueble. Valor&oacute; asimismo que las construcciones realizadas ser&iacute;an posteriores y que los boletos de pago acompa&ntilde;ados se remontan s&oacute;lo al a&ntilde;o 2010.</p>
<p>Por otro lado, desestim&oacute; la invocaci&oacute;n de resultar cesionario de la posesi&oacute;n de Mansilla y Lacaze, por cuanto &eacute;stos habr&iacute;an cedido la posesi&oacute;n anteriormente a la Sra. Prados (fs. 43 de estos autos; expte. n&deg; 116.678 y fs. 58 expte. n&deg; 110.881) y dejaron de ocupar la propiedad (fs. 116 expte. n&deg; 116.678; fs. 728/730 expte. n&deg; 24.691), por lo que a la &eacute;poca de la cesi&oacute;n al actor, los cedentes no ostentaban la posesi&oacute;n del predio. Agreg&oacute; que el convenio de fs. 43 no tuvo por efecto revocar la cesi&oacute;n efectuada. Consider&oacute; que para que pueda operar la accesi&oacute;n de posesiones, las mismas deb&iacute;an seguirse sin interrupciones y probarse la posesi&oacute;n de ambos.</p>
<p>Atento al resultado arribado en relaci&oacute;n a la prescripci&oacute;n adquisitiva, rechaz&oacute; tambi&eacute;n la tercer&iacute;a incoada, por encontrarse fundada en la usucapi&oacute;n.</p>
<p>I.b. Recurso de la parte actora</p>
<p>Sostiene que el an&aacute;lisis realizado por la a-quo resulta manifiestamente contradictorio en relaci&oacute;n a la prueba rendida en autos y apartado de la sana cr&iacute;tica racional. Que las consideraciones resultan alejadas del material probatorio. Se&ntilde;ala que toda la redacci&oacute;n y la prueba est&aacute;n plagadas de contradicciones. Que no comprende el motivo de las falsedades ideol&oacute;gicas de que adolecen las actas labradas en los expedientes concursales. Que ante los errores de las constancias, la Jueza debi&oacute; profundizar un poco m&aacute;s en las pruebas producidas y en la interpretaci&oacute;n de las mismas para arribar a una conclusi&oacute;n l&oacute;gica. Sostiene que el desapoderamiento no refleja la situaci&oacute;n f&aacute;ctica del lugar y resulta de una falsedad absoluta, frente a las aseveraciones de los testigos. Que nunca el inmueble qued&oacute; libre como alega sindicatura.</p>
<p>Que de los t&eacute;rminos del acuerdo celebrado en el a&ntilde;o 2008, queda claro que Mansilla y Lacaze nunca se desprendieron de la posesi&oacute;n ejercida, sino s&oacute;lo a fines funcionales, para posibilitar a la Sra. Prados la titularizaci&oacute;n del derecho, y construirles una casa. Que tan es as&iacute;, que en el a&ntilde;o 2007 Mansilla viv&iacute;a en el predio. Que Prados reconoc&iacute;a all&iacute;, que Mansilla conservaba todos sus derechos sobre el inmueble, por lo que resultar&iacute;a v&aacute;lida la posterior cesi&oacute;n a Mesa.</p>
<p>Agrega que nunca la propiedad estuvo libre de posesi&oacute;n como alega sindicatura, sino siempre ocupada (conf. fs. 44/74 y 251/276).</p>
<p>Finalmente, cuestiona la desestimaci&oacute;n del valor de los testimonios por la a quo, alegando que los mismos fueron contestes sobre la ocupaci&oacute;n de Mesa y que la Magistrada descontextualiz&oacute; la antig&uuml;edad referida por los deponentes. Se&ntilde;ala que existe m&aacute;s mendacidad en las actas de desahucio que en las declaraciones de los testigos. Cita jurisprudencia.</p>
<p>I.c. Contestaci&oacute;n</p>
<p>A fs. 593/606 y vta. contesta traslado Sindicatura, solicitando el rechazo del recurso.</p>
<p>II. NORMATIVA SUSTANCIAL APLICABLE</p>
<p>De acuerdo a lo dispuesto por el art. 7&deg; del C&oacute;d. Civil y Comercial, corresponde resolver la presente causa por aplicaci&oacute;n de las normas contenidas en el C&oacute;digo Civil velezano, en raz&oacute;n de que, seg&uacute;n los t&eacute;rminos de la demanda, los recaudos para la adquisici&oacute;n de la propiedad por prescripci&oacute;n adquisitiva se habr&iacute;an consumado durante su vigencia.</p>
<p>As&iacute;, se ha dicho que si "el plazo no s&oacute;lo se inici&oacute; bajo el r&eacute;gimen anterior... sino que tambi&eacute;n se cumpli&oacute; durante su vigencia, es claro que estamos frente a una situaci&oacute;n jur&iacute;dica agotada bajo imperio de la ley anterior y por ende regida por &eacute;sta &uacute;ltima" (conf. S.C.J.M., sala I, causa n&deg; 13-0215376-2, "OLIVARES...", 23/03/2016).</p>
<p>Ello sin perjuicio de las referencias que puedan hacerse del nuevo ordenamiento, al s&oacute;lo efecto interpretativo.</p>
<p>III. TRATAMIENTO DEL RECURSO</p>
<p>III.a. Consideraciones generales sobre la prescripci&oacute;n adquisitiva</p>
<p>Tal como lo tiene dicho este Tribunal, la usucapi&oacute;n o prescripci&oacute;n adquisitiva es uniformemente definida como uno de los modos de adquirir el do-minio mediante la posesi&oacute;n legalmente justificada y continuada durante un tiempo le-gal (conf. L.S.C. 49, FS. 454/459, 26/03/2015).</p>
<p>Para que proceda la prescripci&oacute;n adquisitiva larga, el pretendiente debe rendir prueba indubitable que acredite la posesi&oacute;n quieta, pac&iacute;fica, continua e ininterrumpida por el t&eacute;rmino legal de veinte a&ntilde;os.</p>
<p>Esta posesi&oacute;n se manifiesta a trav&eacute;s de la realizaci&oacute;n de actos materiales sobre el inmueble. As&iacute;, el C&oacute;digo Civil derogado, en su art. 2384, efectuaba en forma enunciativa un detalle de actos que se consideran como tales: "cultura, percepci&oacute;n de frutos, su deslinde, la construcci&oacute;n o reparaci&oacute;n que en ellas se haga, y en general, su ocupaci&oacute;n, de cualquier modo que se tenga, bastando hacerla en algunas de sus partes". Similares consideraciones han sido receptadas en el C&oacute;digo Civil y Comercial, que en el art. 1928 expresa que "constituyen actos posesorios sobre la cosa los siguientes: su cultura, percepci&oacute;n de frutos, amojonamiento o impresi&oacute;n de signos materiales, mejora, exclusi&oacute;n de terceros y, en general, su apoderamiento por cualquier modo que se obtenga".</p>
<p>En el proceso de reconstrucci&oacute;n de los hechos debe demostrar-se de manera inequ&iacute;voca: a) la existencia de actos posesorios; b) la continuidad de esa posesi&oacute;n; c) la inexistencia de actos turbatorios; d) el car&aacute;cter p&uacute;blico de la conducta desplegada y e) la antig&uuml;edad de la posesi&oacute;n que exceda el lapso exigido por la ley, o sea, el de veinte a&ntilde;os (conf. L.S.C. 52, FS. 01/05, 06/07/2017).</p>
<p>Dado que la prescripci&oacute;n adquisitiva tiende a prevalecer sobre el t&iacute;tulo de propiedad, la prueba de la posesi&oacute;n debe ser clara, concretamente acreditada y reunir las cualidades que no la hagan confundible con la simple ocupaci&oacute;n, pesando sobre el reclamante la carga de probar en forma fehaciente e indubitable, los extremos de dicha pretensi&oacute;n (L.S.C. 49, FS. 341/351, 11/11/2014).</p>
<p>En este aspecto, se ha se&ntilde;alado el car&aacute;cter excepcional que re-viste la adquisici&oacute;n del dominio por prescripci&oacute;n, modo que requiere que la realizaci&oacute;n de los actos comprendidos en el art. 2384 del C&oacute;digo Civil y el constante ejercicio de esa posesi&oacute;n deban efectuarse de manera insospechable, clara y convincente. Al tratarse de un medio excepcional de adquisici&oacute;n del dominio, el Juez debe ser muy estricto en la apreciaci&oacute;n de las pruebas, atento a encontrarse involucradas razones de orden p&uacute;blico (conf. S.C.J.M., causa N&deg; 13-03902978-7/1, "BRINGA SURLY Y OT...", 01/02/2018).</p>
<p>Para m&aacute;s, en el marco de un juicio de usucapi&oacute;n, ni el allanamiento ni la rebeld&iacute;a del demandado bastan por s&iacute; solos para la admisi&oacute;n de la de-manda, toda vez que, por estar en juego la adquisici&oacute;n de un derecho real, se trata de un proceso de orden p&uacute;blico y como tal indisponible. Es indispensable, por el contrario, a fin de asegurar la eficacia de la sentencia, que el poseedor acredite acabadamente y en forma concluyente la concurrencia de los extremos sin cuya presencia su pretensi&oacute;n no puede encontrar acogimiento (conf. L.S.C. 50, FS. 75/78, 29/06/2015).</p>
<p>Bajo los principios precedentemente rese&ntilde;ados, es que se ingresar&aacute; al abordaje del recurso.</p>
<p>III.b. Aclaraci&oacute;n preliminar</p>
<p>Al demandar por prescripci&oacute;n adquisitiva, el accionante aleg&oacute; ser continuador de la posesi&oacute;n que la familia Lacaze ejerci&oacute; sobre el inmueble matr&iacute;cula n&ordm; 4317/17, ubicado en Av. Ballofet n&ordm; 2.790, esquina Quintana-Cangallo, conforme cesi&oacute;n de derechos y acciones posesorias de fecha 17/08/2011, obrante a fs. 8 y vta.</p>
<p>Agreg&oacute; que la propiedad ya era ocupada en forma parcial desde hac&iacute;a m&aacute;s de veinte a&ntilde;os por el Sr. Mesa y su familia, con el consentimiento de Ram&oacute;n Lacaze.</p>
<p>No obstante, a continuaci&oacute;n sostuvo que la cesi&oacute;n vino a regula-rizar una ocupaci&oacute;n posesoria animus domini que &eacute;l ya detentaba.</p>
<p>Ante todo, debe advertirse que tal relato aparece intr&iacute;nsecamente contradictorio e incompatible con la norma del art. 2401 CC, en cuanto dispone que "dos posesiones iguales y de la misma naturaleza, no pueden concurrir sobre la misma cosa".</p>
<p>En efecto, por un lado el actor suscribi&oacute; en el a&ntilde;o 2011 un instrumento de cesi&oacute;n de derechos y acciones posesorias, mediante el cual manifest&oacute; aceptar que la familia Lacaze posey&oacute; en forma p&uacute;blica, pac&iacute;fica e ininterrumpida du-rante m&aacute;s de setenta a&ntilde;os el inmueble en su integridad y consinti&oacute; ser cesionario de tal posesi&oacute;n reconocida en cabeza ajena. En consonancia con ello, se&ntilde;al&oacute; en la de-manda que ocupaba la propiedad con el consentimiento de Lacaze.</p>
<p>No obstante, a rengl&oacute;n seguido, invoc&oacute; que era su parte el poseedor animus domini, de manera p&uacute;blica, pac&iacute;fica e ininterrumpida desde hac&iacute;a m&aacute;s de veinte a&ntilde;os, lo que resulta incongruente con el reconocimiento anterior de la posesi&oacute;n ejercida por la familia Lacaze.</p>
<p>Sin embargo, como la Magistrada de primera instancia evalu&oacute; la acci&oacute;n desde ambas vertientes, tanto desde la posesi&oacute;n invocada por Mesa a t&iacute;tulo personal, como desde la accesi&oacute;n de posesiones, y que el actor ha deducido agravio sobre ambos aspectos, es que ingresaremos al tratamiento de las quejas.</p>
<p>III.c. La alegada posesi&oacute;n de Mesa</p>
<p>Tal como se rese&ntilde;&oacute; en los antecedentes, la Sra. Jueza de grado descart&oacute; en primer t&eacute;rmino la invocaci&oacute;n de Nelson Eduardo Mesa de encontrarse personalmente en la posesi&oacute;n del inmueble por m&aacute;s de veinte a&ntilde;os.</p>
<p>Para as&iacute; resolver, descart&oacute; el valor probatorio de los testimonios que ubicaban a la familia del actor en la propiedad desde hac&iacute;a m&aacute;s de treinta y cinco a&ntilde;os, fundamentalmente porque los expedientes ofrecidos como prueba daban cuenta de que Mesa no se encontraba en el predio para aquella &eacute;poca y que en mayo de 2007 el mismo qued&oacute; libre de ocupantes.</p>
<p>De la compulsa de la causa, se advierte que efectivamente el testigo Hugo Y&aacute;&ntilde;ez (fs. 403/404 y vta.) se&ntilde;al&oacute; que Mesa y su familia viv&iacute;an y pose&iacute;an el inmueble desde hac&iacute;a m&aacute;s o menos entre 35 o 40 a&ntilde;os; mientras que Calder&oacute;n Herrera (fs. 405/406) tambi&eacute;n los ubic&oacute; aproximadamente en los a&ntilde;os 1973 o 1974, aunque haciendo hincapi&eacute; en que conoci&oacute; all&iacute; "de chiquita" a la esposa de Mesa. </p>
<p>No obstante, como lo consider&oacute; la a quo, las constancias de los expedientes venidos ad effectum videndi, que se tienen a la vista y que se extienden con cierta continuidad cronol&oacute;gica desde la d&eacute;cada de 1980 en adelante, desmerecen que el prescribiente, Nelson Eduardo Mesa, ocupase el inmueble durante ese tiempo.</p>
<p>As&iacute;, a fs. 25 de los autos n&deg; 80.507-B, caratulados "Pelloni Leonardo Rodolfo p/ Quiebra Necesaria c/ H&eacute;ctor Ferrero p/ Desalojo", consta que en fecha 28/06/1983, ocupaba el predio el Sr. Ram&oacute;n Lacaze, su esposa Ang&eacute;lica Mansilla, hermanos y dos menores.</p>
<p>A 66 vta. y 71 de los autos n&deg; 116.678, caratulados "Prados Mar&iacute;a Silvina c/ Yenis S.A. y Leonardo Rodolfo Pelloni p/ Titulo Supletorio", fue consta-tado mediante oficial de justicia, que en fecha 19/04/1988, viv&iacute;an all&iacute; el Sr. Ram&oacute;n Lacaze, su familia y Jos&eacute; Medina, mientras que en fecha 28/09/1992 tambi&eacute;n lo hac&iacute;a Lacaze. A fs. 86/87, surge que el Escribano Fern&aacute;ndez constat&oacute; mediante acta notarial que en fecha 19/11/2004 viv&iacute;a Carlos Casado, alegando autorizaci&oacute;n de Lacaze.</p>
<p>De las constancias del expediente n&deg; 33.740, caratulados "Pelloni Leonardo Rodolfo p/ Quiebra", se desprende que a fs. 468 y vta., el oficial de justicia puso de resalto que en octubre de 1992 viv&iacute;a Lacaze. En tanto que a fs. 1090 vta., el informe de mejoras sobre la propiedad, dio cuenta de que para el mes de marzo de 1999 ocupaban Ram&oacute;n Lacaze y su se&ntilde;ora Mansilla.</p>
<p>En los autos n&deg; 24.691, caratulados "Pelloni Leonardo c/ Ram&oacute;n Lacaze p/ Ordinario", el oficial de justicia constat&oacute; que en fecha 27/12/2004 viv&iacute;a Ca-sado con su familia, alegando pr&eacute;stamo de la viuda de Lacaze, Sra. Mansilla, quien se hizo presente y manifest&oacute; vivir al lado (fs. 677/678). En fecha 08/01/2007, ocupaban Casado, Torres, Peletay y Mansilla, a quien se les otorg&oacute; plazo prudencial para la desocupaci&oacute;n (fs. 698/699). En fecha 15/01/2007, se procedi&oacute; al lanzamiento compulsivo de las familias Casado y Torres (fs. 700/704). En fecha 16/01/2007, se concedi&oacute; un plazo prudencial para la desocupaci&oacute;n a Peletay y Mansilla (fs. 705/706). En fecha 23/05/2007, se procedi&oacute; al lanzamiento compulsivo de Ang&eacute;lica Mansilla (fs. 728/730), quedando el inmueble libre de ocupantes.</p>
<p>Como puede advertirse, en ninguna de las constataciones obrantes en los expedientes judiciales venidos ad effectum videndi, aparece referencia alguna al Sr. Nelson Eduardo Mesa, sino hasta el a&ntilde;o 2012, en el informe de mejoras y estado ocupacional que consta a fs. 122 y vta. de los autos n&deg; 59.410, lo que resulta conteste con el informe de EDEMSA obrante fs. 480 de los presentes autos, en cuanto refiere que la vivienda de Ballofet n&ordm; 2790 cuenta con suministro el&eacute;ctrico por solicitud de Nelson Mesa, conectado desde fecha 17/04/2012.</p>
<p>Si bien es cierto que en el a&ntilde;o 1982 viv&iacute;a en el inmueble el matrimonio Ferrero-Arenas, con la ni&ntilde;a Ana Ceferina Arenas (conf. fs. 14 vta. expte. n&deg; 80.507-B), lo que podr&iacute;a resultar conteste con las manifestaciones de Y&aacute;&ntilde;ez y Calder&oacute;n Herrera, la misma se trata de la esposa del actor prescribiente -de quien no aleg&oacute; resultar cesionario-, quien para esa &eacute;poca no s&oacute;lo era menor de edad, sino que su familia aleg&oacute; vivir all&iacute; por autorizaci&oacute;n de otra persona (conf. fs. 8 vta. expte. n&deg; 80.507-B), a lo que se suma que para junio de 1983 ya hab&iacute;an desocupado la propiedad (conf. fs. 25 expte. n&deg; 80.507-B). </p>
<p>El recurrente cuestiona que la Magistrada se haya atenido a las constancias de los expedientes judiciales, en desmedro de los testimonios. A tal fin, alega que las actas est&aacute;n plagadas de contradicciones, contienen falsedades ideol&oacute;gicas y que no reflejan la situaci&oacute;n f&aacute;ctica del lugar y la desocupaci&oacute;n del predio invoca-da por Sindicatura. Sostiene que ello debi&oacute; llevar a profundizar la interpretaci&oacute;n de las pruebas para arribar a una conclusi&oacute;n l&oacute;gica.</p>
<p>La pretensi&oacute;n del actor resulta manifiestamente improcedente, puesto que las actas labradas por oficiales de justicia y escribanos, constituyen instru-mentos p&uacute;blicos que, mientras no sean arg&uuml;idos de falsos por acci&oacute;n civil o penal, hacen plena fe frente a las partes y terceros, de los hechos pasados por ante la pre-sencia del oficial p&uacute;blico (conf. art. 979 y 993 CC), entre los que se encuentra la cons-tataci&oacute;n de las personas que se encontraban ocupando el inmueble y la concreci&oacute;n de su lanzamiento.</p>
<p>En efecto, la fe p&uacute;blica es un concepto relacionado con la presunci&oacute;n de veracidad del instrumento p&uacute;blico como consecuencia de la intervenci&oacute;n del oficial p&uacute;blico en sentido amplio, que autoriza u otorga el instrumento y que la verificaci&oacute;n de su intervenci&oacute;n, dada a trav&eacute;s de ciertas formalidades habilita la presunci&oacute;n de autenticidad. Ello hace posible que se presuma veraz el contenido del instrumento. El principio fundamental que hace a la fuerza probatoria del instrumento p&uacute;blico es que su autenticidad se presume, la fe p&uacute;blica ata&ntilde;e a su contenido. Se trata de actos en los que el oficial p&uacute;blico ha tenido intervenci&oacute;n directa por lo que gozan de plena fe y s&oacute;lo podr&aacute;n ser desvirtuados por querella de falsedad, ya sea en sede civil o penal (conf. L.A.C. 53, FS. 421/422, 02/12/2008).</p>
<p>Ahora bien, sin perjuicio de la incompatibilidad de los testimonios con las constancias judiciales que se presumen aut&eacute;nticas ante la ausencia de redarguci&oacute;n de falsedad, lo cierto es que tampoco pod&iacute;a pretender Mesa acreditar el ejercicio personal de la posesi&oacute;n por m&aacute;s de veinte a&ntilde;os, exclusivamente mediante testigos, si se tiene en cuenta que la prueba documental adjuntada a la demanda es de reciente data (conf. fs. 18/40). </p>
<p>Recu&eacute;rdese que el art. 24, inc. c), primera parte de la Ley 14159, modificada por el Decr. ley N&deg; 5756/58, establece que "se admitir&aacute; toda clase de pruebas, pero el fallo no podr&aacute; basarse exclusivamente en la testimonial".</p>
<p>De ello se deduce que, en materia de usucapi&oacute;n, ya que la mis-ma importa un medio excepcional de adquirir el dominio -lo que implica su extinci&oacute;n en cabeza del verdadero titular en virtud del principio de exclusividad-, se requiere que la comprobaci&oacute;n de los extremos exigidos por la ley surjan de manera insospechable, clara y convincente, exigi&eacute;ndose una prueba diversificada y compuesta, vedando que el pronunciamiento se base exclusivamente en prueba testimonial (conf. L.S.C. 50, FS. 75/78, 29/06/2015; L.S.C. 53, FS. 320/325, 26/09/2018).</p>
<p>As&iacute;, nuestra Suprema Corte de Justicia ha se&ntilde;alado que "en un proceso de usucapi&oacute;n, rige el principio de la prueba compuesta, que posibilita que el fallo se funde en algo m&aacute;s que prueba testimonial. Lo que debe demostrarse es la iniciaci&oacute;n y continuidad de la posesi&oacute;n en distintos a&ntilde;os durante un periodo de tiempo; no basta la demostraci&oacute;n de un hecho espaciado sucedido en alg&uacute;n momento, sino de actos continuados a trav&eacute;s de un largo per&iacute;odo, respecto de los cuales no es f&aacute;cil admitir que no se haya dejado m&aacute;s rastro que el testimonio de unas cuantas personas. En estos casos, la investigaci&oacute;n del Juez tiene una considerable analog&iacute;a con la actividad del historiador, cuando trata de reconstruir con los elementos a su alcance un determinado per&iacute;odo, y en ambos casos, para lograr la verdad que se busca, es m&aacute;s prudente confiar en los documentos y en los monumentos que en la tradici&oacute;n verbal, sin excluir esta &uacute;ltimo; esto es lo que exige la ley" (S.C.J.M., sala I, expte. n&deg; 97.749, "ACOSTA...", 16/09/2010).</p>
<p>De acuerdo a lo expuesto, corresponde rechazar las quejas abordadas en el presente ac&aacute;pite.</p>
<p>III.c. La accesi&oacute;n de posesiones</p>
<p>Tal como se adelant&oacute;, al demandar por prescripci&oacute;n adquisitiva, y m&aacute;s all&aacute; de invocar encontrarse a t&iacute;tulo personal en el inmueble por m&aacute;s de veinte a&ntilde;os, el accionante aleg&oacute; ser continuador de la posesi&oacute;n ejercida por la familia Lacaze, conforme cesi&oacute;n de derechos y acciones posesorias de fecha 17/08/2011.</p>
<p>Recordemos que si bien la posesi&oacute;n tiene siempre el car&aacute;cter de una adquisici&oacute;n originaria, independiente de cualquier relaci&oacute;n con determinado autor, y que la posesi&oacute;n del sucesor singular constituye un hecho aut&oacute;nomo de la posesi&oacute;n del antecesor, la normativa permite que en determinadas condiciones ambas posesiones puedan unirse o sumarse, lo que recibe el nombre de accesi&oacute;n de posesiones y que puede ser &uacute;til para completar el tiempo necesario para adquirir por prescripci&oacute;n (conf. Papa&ntilde;o-Kiper-Dillon-Causse, "Derechos reales", Ed. Astrea, 2004, t. 1, p. 74).</p>
<p>En este sentido, resulta &uacute;til efectuar una rese&ntilde;a de antecedentes necesarios para la dilucidaci&oacute;n de la cuesti&oacute;n en el caso:</p>
<p>- a fs. 468/469 y vta. de los presentes, obra escritura n&deg; 132, de fecha 26/12/1980, por la que Berta Lacaze, Agust&iacute;n Lacaze, Mirta Lacaze, Julia Lacaze, Margarita Zanola viuda de Lacaze, Carlos Lacaze, Valent&iacute;n Mu&ntilde;oz Lacaze, Aldo Lacaze y Nieves Mu&ntilde;oz, cedieron y transfirieron a favor de Ram&oacute;n Lacaze, todos los derechos y acciones sobre un inmueble de mayor superficie, que conten&iacute;a al predio objeto de esta litis.</p>
<p>- a fs. 2 y 44 de los autos n&deg; 110.881, caratulados "Lacaze Ram&oacute;n p/ Sucesi&oacute;n", consta el fallecimiento de Ram&oacute;n Lacaze en fecha 16/04/2004, y declaratoria de herederos a favor de Javier David Lacaze y la c&oacute;nyuge sup&eacute;rstite Ang&eacute;lica Mansilla. </p>
<p>- a fs. 56/57 de los autos n&deg; 110.881, obra instrumento privado con firmas certificadas de fecha 08/07/2005, por el que Javier David Lacaze y Ang&eacute;lica Mansilla viuda de Lacaze (consignando domicilio en Ballofet 2790), cedieron a Mar&iacute;a Silvana Prados los derechos y acciones que les pudieren corresponder sobre el in-mueble objeto de la litis (fracci&oacute;n B, Matr&iacute;cula 4317/17) y sobre una fracci&oacute;n lindante al norte.</p>
<p>- a fs. 58 de los autos n&deg; 110.881, en fecha 20/11/2006, los cedentes manifestaron haber puesto en posesi&oacute;n a la Sra. Prados.</p>
<p>- a fs. 15/19 de los autos n&deg; 116.678, caratulados "Prados Mar&iacute;a Silvana c/ Yenis S.A. y Leonardo Rodolfo Pelloni p/ T&iacute;tulo Supletorio", en fecha 21/05/2007, la Sra. Silvana Prados interpuso demanda por prescripci&oacute;n adquisitiva sobre el inmueble objeto de la presente litis, en el que no se ha dictado sentencia.</p>
<p>- a fs. 43 y vta. de los presentes autos, obra copia de instrumento privado fechado el 14/03/2008, por el que Mar&iacute;a Silvana Prados manifest&oacute; que, una vez obtenidos los t&iacute;tulos de propiedad en autos n&deg; 116.678, "transmitir&aacute;" en propiedad a la Sra. Ang&eacute;lica Mansilla viuda de Lacaze, el inmueble matr&iacute;cula 4317/17 y construir&aacute; a su cargo una vivienda. Se convino que el acuerdo complementaba y era parte integrante del anterior contrato de cesi&oacute;n de derechos y acciones de fecha 08/07/2005.</p>
<p>- a fs. 16/17 de los autos n&deg; 59.973, caratulados "Mesa Nelson c/ Cinta H&eacute;ctor y ots. p/ Med. Precautoria", obra copia de escritura p&uacute;blica n&deg; 97, de fecha 05/11/2008, por la que Javier David Lacaze, Ang&eacute;lica Mansilla y Mar&iacute;a Silvana Prados manifestaron su voluntad de elevar a instrumento p&uacute;blico la cesi&oacute;n de derechos y acciones de fecha 08/07/2005.</p>
<p>- a fs. 128 de los autos n&deg; 116.678, en fecha 26/05/2009, el demandado Pelloni desisti&oacute; de las defensas opuestas a la prescripci&oacute;n adquisitiva pre-tendida por Prados.</p>
<p>- a fs. 18/19 de los autos n&deg; 59.973, obra copia de convenio privado fechado el 14/07/2009, celebrado entre Mar&iacute;a Silvana Prados, Virginia Mansilla, Javier Lacaze y Ang&eacute;lica Mansilla viuda de Lacaze, por el que Prados se comprometi&oacute; a ceder a la Sra. Virginia Mansilla, todos los derechos y acciones que le puedan corresponder contra el demandado Pelloni en los autos n&deg; 116.678 y a entregarle la posesi&oacute;n del predio a la Sra. Ang&eacute;lica Mansilla viuda de Lacaze. Que dicha cesi&oacute;n deber&iacute;a ser instrumentada en un plazo no mayor de 15 d&iacute;as. La Sra. Prados tambi&eacute;n se comprometi&oacute; a construir una vivienda a la viuda de Lacaze en el predio entregado.</p>
<p>- a fs. 8/10 de los presentes autos, obra copia de instrumento privado con firmas certificadas, de fecha 17/08/2011, por el que Javier Lacaze, exclusivamente en nombre y representaci&oacute;n de Virginia Mansilla y Ang&eacute;lica Mansilla viuda de Lacaze (consignando sus domicilios en calle Julio Silva n&deg; 871), cedi&oacute; a Nelson Eduar-do Mesa, todos los derechos y acciones posesorias sobre el inmueble objeto de la litis, matr&iacute;cula 4317/17.</p>
<p>Rese&ntilde;ados los antecedentes, cabe recordar que la sentenciante desestim&oacute; la accesi&oacute;n de posesiones invocada por Mesa, considerando que Javier Lacaze y Ang&eacute;lica Mansilla hab&iacute;an cedido anteriormente la posesi&oacute;n a la Sra. Prados y que tal acto no hab&iacute;a sido revocado.</p>
<p>El quejoso sostiene que la interpretaci&oacute;n de la cesi&oacute;n del a&ntilde;o 2005, en conjunci&oacute;n con los t&eacute;rminos del acuerdo celebrado en el a&ntilde;o 2008, demuestra que Mansilla y Lacaze nunca se desprendieron de la posesi&oacute;n ejercida, sino s&oacute;lo a fines funcionales, para posibilitar a la Sra. Prados la titularizaci&oacute;n del derecho y construirles una casa. Que tan es as&iacute;, que en el a&ntilde;o 2007 Mansilla viv&iacute;a en el predio. Que Prados reconoc&iacute;a all&iacute;, que Mansilla conservaba todos sus derechos sobre el inmueble, por lo que resultar&iacute;a v&aacute;lida la posterior cesi&oacute;n a Mesa.</p>
<p>La interpretaci&oacute;n que pretende el apelante no surge de las declaraciones de voluntad de las partes y, en todo caso, se tratar&iacute;a de motivaciones intr&iacute;nsecas no exteriorizadas, que tornar&iacute;an simulado el acto de cesi&oacute;n, cuesti&oacute;n que no ha sido introducida en la causa.</p>
<p>N&oacute;tese que aun cuando el nuevo ordenamiento civil ha privile-giado en la interpretaci&oacute;n de los contratos, la b&uacute;squeda de la intenci&oacute;n com&uacute;n de las partes por sobre el m&eacute;todo literal (conf. art. 1061 CCyC), ello no implica apuntar a la voluntad interna de los contratantes, sino al significado que debe atribuirse a la declaraci&oacute;n de voluntad (conf. Carlos Hern&aacute;ndez, en "C&oacute;digo Civil y Comercial de la Naci&oacute;n comentado", Ed. Rubinzal Culzoni, 2015, t. VI, p. 124).</p>
<p>En el caso, la declaraci&oacute;n de voluntad emanada del instrumento de fecha 08/07/2005, no ofrece dudas en cuanto a que Javier David Lacaze y Ang&eacute;lica Mansilla se desprendieron de los derechos y acciones que les correspond&iacute;an sobre el inmueble, lo que implic&oacute; constituir a Mar&iacute;a Silvana Prados en continuadora de su posesi&oacute;n. El hecho de que siguieran habitando el inmueble no empece a ello, sino que, en cualquier caso, la cesi&oacute;n tuvo por efecto colocarlos en el car&aacute;cter de tenedores a nombre de aquella, en tanto reconocieron en cabeza ajena los derechos sobre la heredad.</p>
<p>El convenio de fecha 14/03/2008, como lo consider&oacute; la a-quo, no evidencia una rescisi&oacute;n de la cesi&oacute;n, sino que, tal como las mismas partes lo establecieron, se trat&oacute; de un acuerdo complementario, consistente en una obligaci&oacute;n de transmisi&oacute;n a futuro de la fracci&oacute;n B, condicionada a que Prados obtuviese el t&iacute;tulo supletorio sobre el inmueble en los autos n&ordm; 116.678, lo que a&uacute;n no ha acontecido.</p>
<p>En tanto que el acuerdo de fecha 14/07/2009, se trat&oacute; de una mera promesa de contrato -con previsi&oacute;n actual en arts. 994/995 CCyC- de la que no existe constancia en autos de su posterior consumaci&oacute;n, a la que se obligaron las partes en un plazo no mayor de quince d&iacute;as. </p>
<p>En este entendimiento, el instrumento por el que Javier Lacaze -en nombre y representaci&oacute;n de Ang&eacute;lica y Virginia Mansilla- efectu&oacute; una cesi&oacute;n de los derechos sobre el inmueble a Nelson Mesa en el a&ntilde;o 2011, a todo evento s&oacute;lo pod&iacute;a comprender los derivados de los acuerdos de fecha 14/03/2008 (derecho a obtener la futura transmisi&oacute;n de la fracci&oacute;n B por parte de Prados, una vez obtenido el t&iacute;tulo supletorio) y de fecha 14/07/2009 (derecho a obtener de Prados el cumplimiento de las promesas de: cesi&oacute;n de derechos y acciones contra Pelloni en los autos n&deg; 116.678, entrega de la posesi&oacute;n y construcci&oacute;n de una vivienda).</p>
<p>Ahora bien, en ning&uacute;n caso pudo tener como objeto la posesi&oacute;n del predio, puesto que &eacute;sta hab&iacute;a sido cedida con anterioridad a Prados en el a&ntilde;o 2005, sin que la misma hubiese revertido en cabeza de la familia Lacaze-Mansilla, ante la falta de ejecuci&oacute;n de los posteriores acuerdos de fecha 2008 y 2009; m&aacute;xime cuando las cedentes ni siquiera ocupaban el inmueble para la fecha del contrato, conforme surge del domicilio consignado en el propio instrumento (Julio Silva n&ordm; 871).</p>
<p>En este aspecto, no puede soslayarse que para que pueda operar la accesi&oacute;n de posesiones, deben satisfacerse determinados recaudos, entre los que se encuentra el que una posesi&oacute;n debe derivar de la otra, lo que requiere que no exista soluci&oacute;n de continuidad entre ambas; es decir, la posesi&oacute;n posterior debe seguir inmediatamente a la anterior, sin estar separadas por otra posesi&oacute;n intermedia (conf. Papa&ntilde;o-Kiper-Dillon-Causse, op. cit., t. 1, p. 75).</p>
<p>Para m&aacute;s, cabe advertir que se encuentra pendiente un proceso por prescripci&oacute;n adquisitiva incoado por Mar&iacute;a Silvana Prados en contra de Pelloni, en los autos n&ordm; 116.678 ofrecidos como prueba, respecto al mismo inmueble, sin que las partes se hayan pronunciado sobre la cuesti&oacute;n y sin que se haya citado a la misma a los presentes, a pesar de la probable controversia de intereses y posibilidad de sentencias contradictorias sobre id&eacute;ntico objeto.</p>
<p>S&oacute;lo a mayor abundamiento y, aun coloc&aacute;ndonos en la posici&oacute;n m&aacute;s favorable al recurrente, de que pudiera consider&aacute;rselo continuador de posesiones anteriores, lo cierto es que no ha deducido agravio a los t&eacute;rminos del art. 137 CPCCT, en contra de la conclusi&oacute;n de la Magistrada en cuanto a que de la prueba rendida no surg&iacute;a acreditada la posesi&oacute;n anterior ejercida por los cedentes con el car&aacute;cter de ininterrumpida.</p>
<p>En efecto, el lanzamiento y desocupaci&oacute;n integral del inmueble matr&iacute;cula 4317/17, en fecha 23/05/2007, conforme surge de constataci&oacute;n judicial emanada de instrumento p&uacute;blico, sobre cuya autenticidad ya nos hemos pronunciado, impide la concurrencia de los presupuestos de posesi&oacute;n continua (art. 4015 CC) e ininterrumpida (art. 4016 CC), necesarios para la adquisici&oacute;n del dominio mediante el instituto de la usucapi&oacute;n.</p>
<p>Es que, como lo se&ntilde;al&oacute; recientemente este Tribunal, "a los fines de la procedencia de la acci&oacute;n de prescripci&oacute;n adquisitiva, a la actora no le bastaba con invocar las mentadas cesiones de derechos. Por el contrario, estaba a su cargo acreditar la realizaci&oacute;n de actos posesorios de car&aacute;cter f&aacute;ctico sobre el inmueble, en forma continua, pac&iacute;fica e ininterrumpida, por el plazo legal de 20 a&ntilde;os" (L.S.C. 53, FS. 320/325, 26/09/2018).</p>
<p>Atento a lo expuesto, cabe desestimar las quejas abordadas.</p>
<p>IV. CONCLUSI&Oacute;N</p>
<p>De conformidad a las consideraciones vertidas, corresponde rechazar el recurso de apelaci&oacute;n interpuesto por Nelson Eduardo Mesa y, en consecuencia, confirmar la sentencia recurrida.</p>
<p>As&iacute; lo voto.</p>
<p>SOBRE LA MISMA CUESTI&Oacute;N, LOS DRES. MAR&Iacute;N Y BERMEJO DIJERON:</p>
<p>Que adhieren por sus fundamentos, al voto precedente.</p>
<p>SOBRE LA SEGUNDA CUESTION EL DR. BONINO DIJO:</p>
<p>I. Las costas</p>
<p>Las costas por la tramitaci&oacute;n del recurso de apelaci&oacute;n deben imponerse al apelante, por resultar vencido (conf. art. 36 CPCCT).</p>
<p>II. Los honorarios</p>
<p>La regulaci&oacute;n de honorarios a los profesionales intervinientes, por su actuaci&oacute;n en la Alzada, deber&aacute; ser diferida hasta tanto existan pautas para su cuantificaci&oacute;n y se regulen los correspondientes a la instancia de origen.</p>
<p>As&iacute; lo voto.</p>
<p>SOBRE LA MISMA CUESTI&Oacute;N, LOS DRES. MAR&Iacute;N Y BER-MEJO DIJERON:</p>
<p>Que adhieren por sus fundamentos, al voto precedente.</p>
<p>Con lo que se dio por terminado el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA N&deg;</p>
<p>Y VISTOS:</p>
<p>Por lo que resulta del acuerdo precedentemente celebrado, se</p>
<p>RESUELVE:</p>
<p>I. RECHAZAR el recurso de apelaci&oacute;n interpuesto por la parte actora a fojas quinientos sesenta y seis (fs. 566).</p>
<p>II. IMPONER las costas de Alzada al apelante.</p>
<p>III. DIFERIR la regulaci&oacute;n de honorarios de los profesionales intervinientes en esta instancia.</p>
<p>NOTIF&Iacute;QUESE por c&eacute;dula de oficio y oportunamente bajen.</p>
<p>Dr. Sebasti&aacute;n Mar&iacute;n - Dr. Dario F. Bermejo - Dr. Ra&uacute;l A. Bonino</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
