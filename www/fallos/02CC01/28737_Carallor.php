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
<title>Carallor</title>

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
	<div class="expediente">Carallor, Luc&iacute;a vs. Medina, Carlos s. Prescripci&oacute;n adquisitiva</div>
	<div class="fecha">08/11/2018</div>
	<div class="tribunal">Primera C&aacute;mara en lo Civil, San Rafael, Mendoza </div>
		
	<div id="ediOrigen">
	
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1658/19</span></p>	
			<div class="sumarios">
				<h4>Usucapi&oacute;n de veinte a&ntilde;os - Prescripci&oacute;n de inmuebles - Prescripci&oacute;n de inmuebles</h4>
				<p>Asisti&oacute; raz&oacute;n al juez a quo al considerar que la actora no ha logrado acreditar, en el modo y con el grado de verosimilitud que se requiere en este tipo de procesos, la ocupaci&oacute;n del inmueble y el ejercicio de actos posesorios en forma p&uacute;blica, continua, pac&iacute;fica, ininterrumpida y por el lapso legal, ni en cabeza suya ni de sus antecesores, pues se advierte que solamente aport&oacute; como prueba constancias de pago de impuestos y servicios que remiten, como fecha m&aacute;s lejana, al a&ntilde;o 2002 y dos testimoniales, elementos que resultan manifiestamente improcedentes para admitir la demanda por usucapi&oacute;n. A su vez, el plano de mensura pone de resalto que se trata de un lote bald&iacute;o y que su l&iacute;mite frontal se encuentra abierto, sin que tampoco consten actos posesorios (art. 2384, C&oacute;digo Civil).</p>
				<h4>Usucapi&oacute;n de veinte a&ntilde;os - Prescripci&oacute;n de inmuebles</h4>
				<p>Encontr&aacute;ndose facultada la actora para ofrecer e invocar todo tipo de prueba, pues en aras de alcanzar el convencimiento del juzgador se impone que &eacute;sta sea diversificada y compuesta, de ninguna manera se puede pretender, tal como lo hace al expresar agravios, que sea el juez quien supla esta carga primordial del prescribiente. De modo que aquella alegaci&oacute;n de la recurrente, de pretender que el juez a trav&eacute;s de una medida de mejor proveer supliera su propia inacci&oacute;n y as&iacute; arribara al convencimiento de la procedencia de la demanda por usucapi&oacute;n, cae de plano sin m&aacute;s</p>
		  </div>				
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
	<p>En la Ciudad de San Rafael, Provincia de Mendoza, a los ocho d&iacute;as del mes de noviembre de dos mil dieciocho, se re&uacute;ne la Excma. C&aacute;mara Primera de Apelaciones en lo Civil, Comercial, Minas, de Paz, Tributario y Familia de la Segunda Circunscripci&oacute;n Judicial, compuesta por el se&ntilde;or Juez Dr. DARIO FERNANDO BERMEJO y por el se&ntilde;or Conjuez Dr. RA&Uacute;L ALEJANDRO BONINO, en ausencia del Dr. SEBASTI&Aacute;N ARIEL MAR&Iacute;N por encontrarse en uso de licencia, quienes trajeron a deliberaci&oacute;n para resolver en definitiva la presente causa N&deg; 28.737/121.457, caratulada: "CARALLOR LUC&Iacute;A C/ MEDINA CARLOS P/ PRESCRIPCI&Oacute;N ADQUISITIVA", originaria del Primer Juzgado Civil, Comercial y Minas de esta Segunda Circunscripci&oacute;n Judicial, venida a conocimiento del Tribunal en virtud del recurso de apelaci&oacute;n de fs. 137, contra la resoluci&oacute;n de fs. 134/135 vta.</p>
<p>Llegados los autos a esta C&aacute;mara, a fs. 147 el Tribunal orden&oacute; expresar agravios al apelante, lo que fue cumplido a fs. 150/151 vta. Corrido traslado a la defensora civil, contest&oacute; a fs. 154. Con lo cual qued&oacute; la causa en estado de fallo, practic&aacute;ndose a fs. 161 el correspondiente sorteo de votaci&oacute;n, cuyo resultado es el siguiente doctores: Ra&uacute;l Alejandro Bonino, Sebasti&aacute;n Ariel Mar&iacute;n y Dar&iacute;o Fernando Bermejo.</p>
<p>De conformidad con lo que establece el art. 141 del C&oacute;digo Procesal Civil, Comercial y Tributario se plantean las siguientes cuestiones a resolver:</p>
<p>1ra.: &iquest;Es justa la sentencia?</p>
<p>2da.: Costas y honorarios.-</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N EL DR. BONINO, DIJO:</p>
<p>I.- ANTECEDENTES</p>
<p>I.a.- Sentencia recurrida</p>
<p>Llegan los presentes obrados a este Tribunal con motivo del re-curso de apelaci&oacute;n interpuesto por la parte actora contra la sentencia que rechaz&oacute; la acci&oacute;n de prescripci&oacute;n adquisitiva entablada sobre un inmueble urbano ubicado en el Distrito de Goudge.</p>
<p>Para as&iacute; resolver, el Sr. Juez de grado consider&oacute; que el car&aacute;cter contencioso del proceso especial de adquisici&oacute;n de dominio por usucapi&oacute;n impone al actor la carga de probar de manera indubitable la realizaci&oacute;n de actos posesorios de manera continuada, durante veinte a&ntilde;os.</p>
<p>Sostuvo que, a pesar de que la actora expres&oacute; en su libelo inicial que su abuelo lleg&oacute; en el a&ntilde;o 1.930 y el demandado le dej&oacute; el lote en forma de pago de una deuda; y que su abuelo falleci&oacute; en 1.971 pero previo a ello le dijo a la actora que se quedara con el inmueble y pagara los impuestos; en caso de pretender unir su posesi&oacute;n con la de sus antecesores a fin de completar el tiempo requerido por ley, la Sra. Carallor debi&oacute; acreditar la realizaci&oacute;n de actos posesorios de parte de ellos.</p>
<p>En relaci&oacute;n a las pruebas aportadas, estim&oacute; que el pago de tributos y servicios remiten como fecha m&aacute;s antigua al a&ntilde;o 2.002 y la actora s&oacute;lo reforz&oacute; ello con prueba testimonial. Cit&oacute; doctrina y jurisprudencia y concluy&oacute; en rechazar la acci&oacute;n de prescripci&oacute;n adquisitiva.</p>
<p>I.b.- Recurso de la actora.</p>
<p>Refiere a la prueba aportada por su parte y asevera que si el Juez a quo consider&oacute; que la misma era insuficiente, debi&oacute; haber solicitado medidas para mejor proveer, para as&iacute; evitar un desgaste jurisdiccional y econ&oacute;mico innecesario, pero no rechazar sin m&aacute;s la demanda.</p>
<p>Que si bien posee el inmueble desde hace treinta y cuatro a&ntilde;os y siempre pag&oacute; impuestos, extravi&oacute; todos los recibos de fecha anterior al 2.002; por lo que, a fin de sanear dicha deficiencia probatoria, ofrece nueva prueba (certificados de libre de deuda), la que fue rechazada a fs. 158/160 y vta.-</p>
<p>I.c.- Contestaci&oacute;n de la Sra. Defensora Civil</p>
<p>Contesta el traslado del recurso la Sra. Defensora Civil Subro-gante, expresando que al no tener contacto con el demandado, a pesar de considerar razonable y acorde a las constancias de la causa el resolutivo del a quo, estar&aacute; a lo que resuelva el prudente arbitrio judicial.</p>
<p>II.- TRATAMIENTO DEL RECURSO</p>
<p>II.a.- Normativa sustancial aplicable</p>
<p>De acuerdo a lo dispuesto por el art. 7&deg; del C&oacute;d. Civil y Comercial, corresponde resolver la presente causa por aplicaci&oacute;n de las normas contenidas en el C&oacute;digo Civil velezano, en raz&oacute;n de que, seg&uacute;n los t&eacute;rminos de la demanda, los recaudos para la adquisici&oacute;n de la propiedad por prescripci&oacute;n adquisitiva se habr&iacute;an consumado durante su vigencia.</p>
<p>As&iacute;, se ha dicho que si "el plazo no s&oacute;lo se inici&oacute; bajo el r&eacute;gimen anterior... sino que tambi&eacute;n se cumpli&oacute; durante su vigencia, es claro que estamos frente a una situaci&oacute;n jur&iacute;dica agotada bajo imperio de la ley anterior y por ende regida por &eacute;sta &uacute;ltima" (conf. S.C.J.M., sala I, causa n&deg; 13-0215376-2, "OLIVARES...", 23/03/2016).</p>
<p>II.b.- Prescripci&oacute;n adquisitiva</p>
<p>Tal como lo tiene dicho este Tribunal, la usucapi&oacute;n o prescripci&oacute;n adquisitiva es uniformemente definida como uno de los modos de adquirir el do-minio mediante la posesi&oacute;n legalmente justificada y continuada durante un tiempo le-gal (conf. L.S.C. 49, FS. 454/459, 26/03/2015).</p>
<p>Para que proceda la prescripci&oacute;n adquisitiva larga, el pretendiente debe rendir prueba indubitable que acredite la posesi&oacute;n quieta, pac&iacute;fica, continua e ininterrumpida por el t&eacute;rmino legal de veinte a&ntilde;os.</p>
<p>Esta posesi&oacute;n se manifiesta a trav&eacute;s de la realizaci&oacute;n de actos materiales sobre el inmueble. As&iacute;, el C&oacute;digo Civil derogado, en su art. 2384, efectuaba en forma enunciativa un detalle de actos que se consideran como tales: "cultura, percepci&oacute;n de frutos, su deslinde, la construcci&oacute;n o reparaci&oacute;n que en ellas se haga, y en general, su ocupaci&oacute;n, de cualquier modo que se tenga, bastando hacerla en algunas de sus partes". Similares consideraciones han sido receptadas en el C&oacute;digo Civil y Comercial, que en el art. 1928 expresa que "constituyen actos posesorios sobre la cosa los siguientes: su cultura, percepci&oacute;n de frutos, amojonamiento o impresi&oacute;n de signos materiales, mejora, exclusi&oacute;n de terceros y, en general, su apoderamiento por cualquier modo que se obtenga".</p>
<p>En el proceso de reconstrucci&oacute;n de los hechos debe demostrar-se de manera inequ&iacute;voca: a) la existencia de actos posesorios; b) la continuidad de esa posesi&oacute;n; c) la inexistencia de actos turbatorios; d) el car&aacute;cter p&uacute;blico de la conducta desplegada y e) la antig&uuml;edad de la posesi&oacute;n que exceda el lapso exigido por la ley, o sea, el de veinte a&ntilde;os (conf. L.S.C. 52, FS. 01/05, 06/07/2017).</p>
<p>Dado que la prescripci&oacute;n adquisitiva tiende a prevalecer sobre el t&iacute;tulo de propiedad, la prueba de la posesi&oacute;n debe ser clara, concretamente acreditada y reunir las cualidades que no la hagan confundible con la simple ocupaci&oacute;n, pesando sobre el reclamante la carga de probar en forma fehaciente e indubitable, los extremos de dicha pretensi&oacute;n (L.S.C. 49, FS. 341/351, 11/11/2014).</p>
<p>En este aspecto, se ha se&ntilde;alado el car&aacute;cter excepcional que re-viste la adquisici&oacute;n del dominio por prescripci&oacute;n, modo que requiere que la realizaci&oacute;n de los actos comprendidos en el art. 2384 del C&oacute;digo Civil y el constante ejercicio de esa posesi&oacute;n deban efectuarse de manera insospechable, clara y convincente. Al tratarse de un medio excepcional de adquisici&oacute;n del dominio, el Juez debe ser muy estricto en la apreciaci&oacute;n de las pruebas, atento a encontrarse involucradas razones de orden p&uacute;blico (conf. S.C.J.M., causa N&deg; 13-03902978-7/1, "BRINGA SURLY Y OT...", 01/02/2018).</p>
<p>Para m&aacute;s, en el marco de un juicio de usucapi&oacute;n, ni el allana-miento ni la rebeld&iacute;a del demandado bastan por s&iacute; solos para la admisi&oacute;n de la de-manda, toda vez que, por estar en juego la adquisici&oacute;n de un derecho real, se trata de un proceso de orden p&uacute;blico y como tal indisponible. Es indispensable, por el contrario, a fin de asegurar la eficacia de la sentencia, que el poseedor acredite acabadamente y en forma concluyente la concurrencia de los extremos sin cuya presencia su pretensi&oacute;n no puede encontrar acogimiento (conf. L.S.C. 50, FS. 75/78, 29/06/2015).</p>
<p>Bajo los principios precedentemente rese&ntilde;ados, es que se ingresar&aacute; al abordaje del recurso.</p>
<p>II.c.- Soluci&oacute;n del caso</p>
<p>La quejosa sostiene que el sentenciante incurri&oacute; en un error al rechazar sin m&aacute;s la demanda, considerando que la prueba era insuficiente, cuando pudo solicitar medidas para mejor proveer para as&iacute; llegar al convencimiento de la procedencia de la acci&oacute;n por prescripci&oacute;n adquisitiva.</p>
<p>Ante todo, no debe perderse de vista que en el juicio por usucapi&oacute;n la posesi&oacute;n debe ser acreditada de modo inequ&iacute;voco y, como ya se mencion&oacute;, es carga del pretendiente ofrecer y acompa&ntilde;ar al juicio los elementos probatorios para demostrar que realiz&oacute; actos posesorios sobre el inmueble de manera quieta, p&uacute;blica, pac&iacute;fica, continua e ininterrumpida durante veinte a&ntilde;os (conf. art. 179 C.P.C., actual art. 175 C.P.C.C.T.).-</p>
<p>As&iacute;, se ha se&ntilde;alado que dado que la prescripci&oacute;n es un hecho que alega el prescribiente para fundar su derecho a la propiedad de la cosa, a &eacute;l corresponde probar su existencia de modo indubitable, siguiendo la regla de que quien afirma la existencia de una relaci&oacute;n jur&iacute;dica dada, debe aportar prueba acabada de los hechos que necesariamente deben concurrir para su nacimiento (conf. Kiper-Otero, "Prescripci&oacute;n adquisitiva", Ed. Jur. Cuyo, 2007, p. 309).-</p>
<p>En sentido concordante, se ha afirmado que la producci&oacute;n de la prueba certera, precisa, insospechable, clara y convincente sobre la posesi&oacute;n, es un deber elemental del actor que pretende que su demanda se acoja (conf. Tinti Pedro Le&oacute;n, "El proceso de usucapi&oacute;n", Ed. Alveroni, 2016, p. 254).-</p>
<p>N&oacute;tese adem&aacute;s que, sin perjuicio de la prueba notoriamente impertinente e innecesaria, o prohibida por la ley (conf. art. 180 CPC y 173 inc. e CPCCT), no hay restricciones a la hora de ofrecer material probatorio y, de hecho, en este tipo de procesos cobra vigor el principio de prueba compuesta.</p>
<p>Este Tribunal, con cita de doctrina y con una composici&oacute;n distinta, se ha pronunciado sobre el tema y ha sostenido que para obtener la declaraci&oacute;n judicial de dominio del inmueble por prescripci&oacute;n veintea&ntilde;al, el reclamante debe acreditar en forma fehaciente los extremos de dicha pretensi&oacute;n. Por tanto la prueba acerca de la posesi&oacute;n y sus elementos constitutivos (el corpus y el animus), su car&aacute;cter p&uacute;blico y pac&iacute;fico, continuo e ininterrumpido y su extensi&oacute;n durante el tiempo previsto por la ley (veinte a&ntilde;os) le es impuesta al actor de conformidad a los principios generales. Mientras que la apreciaci&oacute;n de las pruebas de la posesi&oacute;n debe llevarse a cabo con la mayor estrictez y deben considerarse de manera integral, compuesta o global, pero por sobre todas las cosas con mucha prudencia, debido a las trascendentes consecuencias que se derivan para las partes. Es necesario contar con prueba compuesta compleja, pues en procesos como el presente el juzgador debe alcanzar un pleno convencimiento de la cuesti&oacute;n a resolver, extremo que s&oacute;lo puede dar la combinaci&oacute;n de las distintas pruebas producida, y no de una ponderada en forma aislada (conf. L.S.C. N&deg; 44, fs. 389/400, 17/12/2.008).</p>
<p>Es decir que, por la naturaleza de este tipo de procesos, en los que se halla comprometido el inter&eacute;s p&uacute;blico y adem&aacute;s, justamente se trata de un medio excepcional de adquirir el dominio sobre un inmueble, que tiene como contracara, la extinci&oacute;n de este derecho para el verdadero titular, la prueba de los extremos exigidos por ley -que recae sobre quien pretende adquirir dicho derecho real-, debe ser concluyente, indubitable y convincente, debi&eacute;ndose evaluar con mayor estrictez y prudencia, dados los derechos en pugna.</p>
<p>Encontr&aacute;ndose entonces facultada la actora para ofrecer e invocar todo tipo de prueba, pues en aras de alcanzar el convencimiento del juzgador se impone que &eacute;sta sea diversificada y compuesta, de ninguna manera se puede pretender, tal como lo hace al expresar agravios, que sea el Juez quien supla esta carga primordial del prescribiente.</p>
<p>De modo que, aquella alegaci&oacute;n de la recurrente de pretender que el Juez a trav&eacute;s de una medida de mejor proveer supliera su propia inacci&oacute;n y as&iacute; arribara al convencimiento de la procedencia de la demanda por usucapi&oacute;n, cae de plano sin m&aacute;s.</p>
<p>A mayor abundamiento y, en concordancia con el an&aacute;lisis efectuado por el Sr. Juez de grado -al que de cierta manera adhiere la apelante, al reconocer en su libelo recursivo la insuficiencia probatoria-, se advierte que la accionante solamente aport&oacute; como prueba, constancias de pago de impuestos y servicios, y dos testimoniales, elementos que resultan manifiestamente improcedentes para admitir la pretensi&oacute;n, tal como se considerar&aacute; a continuaci&oacute;n.</p>
<p>Ante todo, cabe destacar que los comprobantes de pago adjuntados remiten, como fecha m&aacute;s lejana, al a&ntilde;o 2002, por lo que carecen de idoneidad a los efectos de dar cuenta de la antig&uuml;edad del &aacute;nimo dominial. Adem&aacute;s, del an&aacute;lisis de los mismos no surge prima facie que todos se identifiquen con el inmueble pretendido.</p>
<p>No puede dejar de se&ntilde;alarse que la Sra. Carallor en esta instancia ofreci&oacute; prueba documental e informativa vinculada al pago de tributos, pero la misma fue rechazada a fs. 158/160 vta., por no encuadrar en ninguno de los supuestos previstos en el art. 138 del C.P.C., ya que se trataba de prueba que pudo haberse ofrecido oportunamente en primera instancia y que adem&aacute;s resultaba impertinente.</p>
<p>Sin perjuicio de ello, ya se ha dicho que el pago de tributos no constituye prueba fehaciente de actos posesorios, pues si bien el art. 24 inc. c) de la Ley 14159, establece que ser&aacute; especialmente considerado el pago por parte del po-seedor de impuestos, tasas que gravan el inmueble, aunque los recibos no figuren a nombre de quien invoca la posesi&oacute;n, el criterio mayoritario entiende que no constituye prueba decisiva, puesto que no puede consider&aacute;rselo un acto posesorio, sino un elemento de convicci&oacute;n acerca de la exteriorizaci&oacute;n del animus domini. Por otro lado, corresponde que los pagos hayan sido efectuados en su debido tiempo, o al menos que se extiendan en el tiempo de manera m&aacute;s o menos regular (conf. Claudio Kiper, "Tratado de derechos reales", Ed. Rubinzal Culzoni, 2016, t. II, p. 629).</p>
<p>Al respecto esta C&aacute;mara en sus diferentes composiciones ha sostenido:</p>
<p>"La postura jurisprudencial actual deniega fuerza para acreditar los extremos de la posesi&oacute;n al pago de servicios, ya que ellos habitualmente son pagados tambi&eacute;n por meros tenedores. Respecto al pago de impuestos a la propiedad ra&iacute;z &eacute;stos s&oacute;lo son &uacute;tiles para acreditar el animus domini pero a condici&oacute;n de que su pago se realice en forma regular durante todo el tiempo por el que debi&oacute; durar la posesi&oacute;n" (L.S.C. 49, FS. 341/351, 1/11/2014).</p>
<p>"Si la obligaci&oacute;n de pagar el impuesto que grava la tierra no ha sido satisfecha durante todo el lapso que se invoca una posesi&oacute;n a t&iacute;tulo de due&ntilde;o, se desmerece la convicci&oacute;n que pudiera emerger del pago del mismo dado que es la continuidad en el tiempo lo que sustenta la credibilidad en el ejercicio pleno, total, de un derecho de propiedad. La ley requiera que el 'animus domini' se exteriorice a trav&eacute;s de actos constantes que se suceden con la regularidad y los alcances propios de un poder ininterrumpido sobre la cosa pose&iacute;da" (L.S.C. 37, FS. 339/342, 07/03/1994).</p>
<p>Por lo dem&aacute;s, durante la sustanciaci&oacute;n de la causa s&oacute;lo se rindieron dos testimoniales, la del Sr. Carlos Mart&iacute;nez (fs. 84 y fs. 110) y de la Sra. Mar&iacute;a Manzanares (fs. 85 y fs. 111 y vta.).</p>
<p>En este aspecto, cabe recordar que el art. 24, inc. c), primera parte de la Ley 14159, modificada por el Decr. ley N&deg; 5756/58, establece que "se admitir&aacute; toda clase de pruebas, pero el fallo no podr&aacute; basarse exclusivamente en la testimonial".</p>
<p>De ello se deduce que, en materia de usucapi&oacute;n, ya que la misma importa un medio excepcional de adquirir el dominio -lo que implica su extinci&oacute;n en cabeza del verdadero titular en virtud del principio de exclusividad-, se requiere que la comprobaci&oacute;n de los extremos exigidos por la ley surjan de manera insospechable, clara y convincente, exigi&eacute;ndose una prueba diversificada y compuesta, vedando que el pronunciamiento se base exclusivamente en prueba testimonial (conf. L.S.C. 50, FS. 75/78, 29/06/2015; L.S.C. 53, FS. 320/325, 26/09/2018).</p>
<p>Respecto al valor probatorio de la prueba testimonial en los procesos de prescripci&oacute;n adquisitiva, se ha se&ntilde;alado:</p>
<p>"En un proceso de usucapi&oacute;n, rige el principio de la prueba compuesta, que posibilita que el fallo se funde en algo m&aacute;s que prueba testimonial. Lo que debe demostrarse es la iniciaci&oacute;n y continuidad de la posesi&oacute;n en distintos a&ntilde;os durante un periodo de tiempo; no basta la demostraci&oacute;n de un hecho espaciado sucedido en alg&uacute;n momento, sino de actos continuados a trav&eacute;s de un largo per&iacute;odo, res-pecto de los cuales no es f&aacute;cil admitir que no se haya dejado m&aacute;s rastro que el testimonio de unas cuantas personas. En estos casos, la investigaci&oacute;n del Juez tiene una considerable analog&iacute;a con la actividad del historiador, cuando trata de reconstruir con los elementos a su alcance un determinado per&iacute;odo, y en ambos casos, para lograr la verdad que se busca, es m&aacute;s prudente confiar en los documentos y en los monumentos que en la tradici&oacute;n verbal, sin excluir esta &uacute;ltimo; esto es lo que exige la ley" (S.C.J.M., sala I, expte. n&deg; 97.749, "ACOSTA...", 16/09/2010).</p>
<p>"A fin de acreditar la posesi&oacute;n, no es suficiente la declaraci&oacute;n de testigos, mientras no se pruebe con toda precisi&oacute;n la realizaci&oacute;n de actos posesorios, ni tampoco la exhibici&oacute;n de documentos que por s&iacute; solos no acrediten la realizaci&oacute;n de tales actos" (Expte.: 24108 - MU&Ntilde;OZ LUIS MAT&Iacute;AS T&Iacute;TULO SUPLETORIO&uml;; 21/10/1999 - 4&deg; C&Aacute;MARA EN LO CIVIL - PRIMERA CIRCUNSCRIPCI&Oacute;N; LS153-028).</p>
<p>Sin perjuicio de la insuficiencia per se de la prueba testimonial para acreditar la posesi&oacute;n, lo cierto es que los dos testigos que declararon en autos, se limitaron a se&ntilde;alar vagamente que la actora es la due&ntilde;a, que posee el inmueble, lo cuida y limpia, pero sin dar cuenta de actos o mejoras a tenor del art. 2.384 C.C.</p>
<p>A su vez, el plano de mensura obrante en copia a fs. 05/07, pone de resalto que se trata de un lote bald&iacute;o y que su l&iacute;mite frontal se encuentra abierto, sin que tampoco consten actos posesorios (conf. art. 2.384 C.C.).</p>
<p>Por otro lado, coincido con el razonamiento del juzgador en cuanto a que, al pretendiente no le basta solamente invocar que hubo accesi&oacute;n de posesiones, sino que debe acreditar el ejercicio efectivo de la posesi&oacute;n por parte de los antecesores. As&iacute; lo ha sostenido este Tribunal: "Para poder hacer valer la posesi&oacute;n recibida de su causante, debi&oacute; probar actos posesorios de su predecesor a fin de lo-grar la accesi&oacute;n de posesiones. Pero estos actos debieron ser acreditados en forma seria y suficiente y estar referidos a actos materiales..." (L.S.C. N&deg; 50, fs. 75/78, 29/06/2015; L.S.C. N&deg; 52, fs. 432/441, 16/04/2.018; L.S.C. N&deg; 53, fs. 320/325, 26/09/2.018).</p>
<p>De acuerdo al an&aacute;lisis efectuado, se arriba a la conclusi&oacute;n de que asisti&oacute; raz&oacute;n al Sr. Juez de grado, al considerar que la accionante no ha logrado acreditar, en el modo y con el grado de verosimilitud que se requiere en este tipo de procesos, la ocupaci&oacute;n del inmueble y el ejercicio de actos posesorios en forma p&uacute;blica, continua, pac&iacute;fica, ininterrumpida y por el lapso legal, ni en cabeza suya ni de sus antecesores.</p>
<p>III.- CONCLUSI&Oacute;N</p>
<p>Por las razones esgrimidas, corresponde rechazar el recurso de apelaci&oacute;n interpuesto por la actora, Sra. Luc&iacute;a Carallor y, en consecuencia, confirmar la sentencia recurrida.</p>
<p>As&iacute; lo voto.</p>
<p>SOBRE LA MISMA CUESTI&Oacute;N EL DR. BERMEJO DIJO:</p>
<p>Que adhiere por sus fundamentos, al voto precedente.</p>
<p>SOBRE LA SEGUNDA CUESTION EL DR. BONINO DIJO:</p>
<p>I.- Las costas</p>
<p>Las costas de la presente instancia, corresponde que sean imuestas a la parte actora apelante, por resultar vencida (conf. art. 36 C.P.C.C.T.).</p>
<p>II.- Los honorarios</p>
<p>La regulaci&oacute;n de honorarios por la labor desarrollada en Alzada, deber&aacute; ser diferida hasta tanto existan par&aacute;metros para su cuantificaci&oacute;n y sean regulados los correspondientes a la instancia de origen.</p>
<p>As&iacute; lo voto.-</p>
<p>SOBRE LA MISMA CUESTI&Oacute;N, EL DR. BERMEJO DIJO:</p>
<p>Que adhiere por sus fundamentos, al voto precedente.-</p>
<p>Con lo que se dio por terminado el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA N&deg;</p>
<p>Y VISTOS:</p>
<p>Por lo que resulta del acuerdo precedentemente celebrado, se</p>
<p>RESUELVE:</p>
<p>I.- RECHAZAR el recurso de apelaci&oacute;n interpuesto a fojas ciento treinta y siete (fs.137).</p>
<p>II.- IMPONER las costas a la parte actora recurrente.</p>
<p>III.- DIFERIR la regulaci&oacute;n de honorarios.</p>
<p>NOTIF&Iacute;QUESE por c&eacute;dula de oficio, a la Sra. Defensora Oficial en su despacho y oportunamente bajen.-</p>
<p>De conformidad con lo dispuesto por el art. 2&deg; de la Ley 3800, se hace constar que no firma la presente resoluci&oacute;n el Dr. Sebasti&aacute;n Ariel Mar&iacute;n, por encontrarse en uso de licencia.-</p>
<p>Dra. Patricia Silvina Calle - Dr. Dario F. Bermejo - Dr. Ra&uacute;l A. Bonino</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
