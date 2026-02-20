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
<title>CARATULA</title>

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
	<div class="expediente">Cortijo Ya&ntilde;ez, Mariano Oscar vs. Banco Hipotecario S.A. s. Da&ntilde;os y perjuicios</div>
	<div class="fecha">09/11/2018</div>
	<div class="tribunal">Tercera C&aacute;mara en lo Civil -  Mendoza </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1315/19</span></p>	
			<div class="sumarios">
				<h4>Responsabilidad civil de las Entidades Bancarias y Financieras - Pautas a considerar - Bloqueo de la tarjeta de cr&eacute;dito - Da&ntilde;o moral - Cuantificaci&oacute;n del da&ntilde;o</h4>
				<p>Si se observa la naturaleza del da&ntilde;o extrapatrimonial y lo conectamos con angustias o conmociones espirituales, en relaci&oacute;n a los hechos narrados por el actor, no se puede sino compartir que el sentimiento del accionante frente a los dos hechos denunciados califican, como lo determinara la a quo, como un malestar propio del momento, por lo que pretender ser indemnizado en la forma reclamada (36.000 pesos) resulta desproporcionado con los hechos ocurridos en los lugares mencionados (veterinaria y frigor&iacute;fico) en relaci&oacute;n a haber soportado en p&uacute;blico el bloqueo de la tarjeta de cr&eacute;dito; por ello, se considera que la suma otorgada para indemnizar dicho da&ntilde;o (7.000 pesos) resulta suficiente, sin dejar de contemplar que el actor se vio obligado a litigar en esta sede luego de haber transitado instancias ante la oficina de Defensa del Consumidor sin respuesta por parte del banco accionado.</p>
				
				<h4> Responsabilidad civil de las Entidades Bancarias y Financieras - Pautas a considerar </h4>
				<p>Como pauta orientadora para la cuantificaci&oacute;n del da&ntilde;o moral pueden utilizarse las satisfacciones sustitutivas reguladas por la nueva normativa (art. 1741, C&oacute;digo Civil y Comercial), tal como se expuso en la demanda y no ha sido motivo de queja, por lo que, la suma concedida (7.000 pesos) podr&aacute; mitigar la afectaci&oacute;n a la armon&iacute;a &iacute;ntima que le pudo causar al actor en dos oportunidades no tener acceso al uso de la tarjeta de cr&eacute;dito. Se ve que no hubo maltrato por quien informara al consumidor la inhabilitaci&oacute;n de la tarjeta, tampoco un riesgo econ&oacute;mico que pudiera afectar al actor provoc&aacute;ndole un desequilibrio emocional, o que hubiese estado en riesgo su salud por no haber podido utilizar la tarjeta de cr&eacute;dito en las oportunidades se&ntilde;aladas; por eso, la suma determinada, permitir&aacute; al actor, adquirir bienes a modo de indemnizaci&oacute;n sustitutiva y compensatoria del dinero, por ejemplo, la posibilidad de adquirir bienes que lo satisfagan en su vida diaria..</p>
		  </div>
						
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

				
<div id="texto" class="datos">
	<p>&nbsp;<br><b>Fallo</b></p>
	<p>En la ciudad de Mendoza, a los 8 d&iacute;as del mes de noviembre de 2018, se re&uacute;nen en la sala de acuerdos de esta Excelent&iacute;sima Tercera C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario, los se&ntilde;ores jueces titulares de la misma Dres. Gustavo Alejandro Colotto y Sebasti&aacute;n M&aacute;rquez Lamen&aacute;, y la Sra. Conjuez designada mediante acordada n&ordm; 28.898, Dra. Claudia Alicia Ambrosini, traen a deliberaci&oacute;n para resolver en definitiva la causa n&ordm; 253.577/52.973, caratulada "Cortijo Ya&ntilde;ez Mariano Oscar c/ Banco Hipotecario S.A. p/D y P", originaria del Segundo Tribunal de Gesti&oacute;n Asociada en lo Civil, Comercial y Minas de la Primera Circunscripci&oacute;n Judicial, venida a esta instancia en virtud de los recursos de apelaci&oacute;n interpuestos a fs. 320 por la parte actora y a fs. 321 por la accionada contra la sentencia dictada a fs. 313/317 que admite parcialmente la demanda, impone costas y regula honorarios.</p>
<p>Habiendo quedado en estado la causa, se practic&oacute; el sorteo que determina el art. 140 del C&oacute;digo Procesal Civil, arrojando el siguiente orden de votaci&oacute;n: doctores Ambrosini, M&aacute;rquez Lamen&aacute; y Colotto.</p>
<p>De conformidad con lo dispuesto por el art. 160 de la Constituci&oacute;n de la Provincia, se plantearon las siguientes cuestiones a resolver:</p>
<p>Primera: &iquest;es justa la sentencia apelada?</p>
<p>En su caso &iquest;qu&eacute; pronunciamiento corresponde? </p>
<p>Segunda: costas</p>
<p>Sobre la primera cuesti&oacute;n, la Dra. Ambrosini dijo:</p>
<p>1. La sentencia de impugnada: La Sra. Juez encuadr&oacute; el caso en una relaci&oacute;n de consumo y resolvi&oacute; admitir parcialmente la acci&oacute;n por da&ntilde;os entablada por la parte actora con fundamento en que existi&oacute; una conducta antijur&iacute;dica del Banco al bloquear la tarjeta de cr&eacute;dito en dos oportunidades de conformidad con su pol&iacute;tica de manejo vinculado de todos los productos cuando la actora se encontraba al d&iacute;a con sus obligaciones.</p>
<p>Seguidamente determin&oacute; la cuantificaci&oacute;n de los rubros admitidos. Distribuy&oacute; costas y regul&oacute; honorarios.</p>
<p>2. Expresi&oacute;n de agravios: La parte actora expresa agravios a fs. 333/335 y la accionada a fs. 338 vta./340.</p>
<p>2.1. La parte actora funda su queja expresando cinco agravios: a) en el primero dice que la Sra. Juez ha restado culpabilidad al Banco por considerar que el actor es "contador", sugiriendo subliminarmente que ello le exige un obrar distinto al de cualquier consumidor; b) en el segundo agravio, expresa que tambi&eacute;n se intenta justificar solapadamente las consecuencias da&ntilde;osas del obrar del banco expresando que el actor en otras oportunidades se hab&iacute;a retrasado en los pagos y que a tal efecto se toma prueba que no hab&iacute;a sido aceptada en la etapa de sustanciaci&oacute;n (informe fs. 108/10); c) en el tercer agravio, manifiesta que al decir que el Sr. Cortijo deb&iacute;a saber que cuando se paga en Pago F&aacute;cil el ingreso demora, se intenta equiparar al Sr. Cortijo con obligaciones y responsabilidades del Banco Hipotecario; d) en el cuarto agravio se queja por la cuantificaci&oacute;n del da&ntilde;o moral y, e) en el quinto por la aplicaci&oacute;n de intereses solicitando la aplicaci&oacute;n del fallo Aguirre.</p>
<p>A fs. 338 la parte accionada contesta y solicita el rechazo del recurso de apelaci&oacute;n.</p>
<p>2.2. La parte accionada Banco Hipotecario S.A., mediante mandatario expresa agravios a fs. 338 vta./339 funda el recurso en los siguientes aspectos: a) afirma que en el apartado I) de la parte resolutiva de la sentencia se admite parcialmente la demanda por la suma de $ 7.157,40 y en su resolutivo II) la rechaza por la suma de $ 4.046 y regula honorarios por lo que prospera y por lo que se rechaza en base a dichos montos. Dice que la demanda fue interpuesta por la suma de $ 40.203,84. Que se rechazaron los rubros por da&ntilde;o emergente ($ 16,50), otros por la suma de $ 1138,94 y $ 2.891 y prosperaron los rubros por gastos ($ 157,40) y da&ntilde;o moral ($ 7.000). Luego se refiere a la ampliaci&oacute;n de demanda de fs.151/152. En consecuencia, se agravia, porque estima que la demanda debi&oacute; ser rechazada por la suma de $ 33.046,44 y sin embargo fue consignado un rechazo por la suma de $ 4.046,44, sin que la a quo diera alguna explicaci&oacute;n sobre ello; b) en relaci&oacute;n al da&ntilde;o moral se queja por resultar un monto inflado, desproporcionado con la realidad del caso aunque no pide reducci&oacute;n sino imposici&oacute;n en costas por plus petitio por lo que se desestim&oacute; y fue solicitado sin respuestas en la anterior instancia y regulaci&oacute;n de honorarios por la base total de la acci&oacute;n incoada. </p>
<p>Solicita en definitiva que se determine la existencia de plus petitio inexcusable y que se modifiquen los resolutivos II) de la sentencia y se disponga el rechazo de la acci&oacute;n por la suma de $ 33.046,44; IV) y V) procedi&eacute;ndose a una nueva regulaci&oacute;n de honorarios profesionales a los abogados que intervinieron por la actora conforme se modifique el monto del rechazo de la demanda, sin perjuicio de los complementarios.</p>
<p>A fs.342 la parte actora contesta y solicita el rechazo del recurso con fundamento en que el agravio no pone de manifiesto un perjuicio para el Banco Hipotecario sino que la &uacute;nica consecuencia para aumentar el valor del rechazo de demanda ser&iacute;a que a los abogados de la demandada se les regular&iacute;a m&aacute;s honorarios, pues no se modifica la relaci&oacute;n causal ni se exime de responsabilidad al demandado. Se pregunta si la sentencia agravia al Banco Hipotecario S.A., o a sus representantes. </p>
<p>3. El recurso de apelaci&oacute;n:</p>
<p>El art. 137 del C.P.C., establece que "La expresi&oacute;n de agravios deber&aacute; puntualizar, en forma precisa y concreta las causales de nulidad, si las hubiere, y los errores en la apreciaci&oacute;n de las pruebas o en el derecho aplicado en la sentencia, refiri&eacute;ndose a los considerandos impugnados, a los medios de prueba analizados, y a las normas legales cuya aplicaci&oacute;n se discute...". El art. 137 del nuevo C&oacute;digo Procesal Civil, Comercial y Tributario de la Provincia de Mendoza, contiene, en su inciso III) los mismos par&aacute;metros.</p>
<p>Asimismo recuerdo que la Corte Suprema de Justicia de la Naci&oacute;n tiene dicho que los Jueces no estamos obligados a analizar todos los argumentos de las partes, sino tan s&oacute;lo aquellos que sean concordantes y posean relevancia para decidir el caso (Fallos 258:304; 262:222; 265:301; 272: 225, etc.), y que la Suprema Corte de Justicia de la Provincia, no obstante dentro del marco de los recursos extraordinarios, ense&ntilde;a que "el juez es soberano para decidir y definir cu&aacute;les elementos de juicio apoyan la decisi&oacute;n, no est&aacute; obligado a considerar todos los medios rendidos, sino s&oacute;lo los elementales para fundar apropiadamente la decisi&oacute;n, seg&uacute;n el principio de la sana cr&iacute;tica racional y el juego de las libres convicciones. S&oacute;lo le est&aacute; vedado apoyarse en las &iacute;ntimas convicciones. Existe omisi&oacute;n de prueba decisiva, cuando se ha ignorado, olvidado o preterido un medio de prueba y que ese olvido o no consideraci&oacute;n tenga tal entidad, que de haberlo evaluado, la decisi&oacute;n hubiese sido sustancialmente diferente en la soluci&oacute;n del conflicto". (Suprema Corte de Justicia de Mendoza, Sala I, 30/10/2.007, expte. N&deg; 89.253, "Civelli, N&eacute;stor Hugo en J&deg; 109.529/38.442 Civelli, N&eacute;stor Hugo c/Bradagnolo, Adri&aacute;n P/Da&ntilde;os y Perjuicios S/Inc.", LS 382 - 241 y, en igual sentido; causa n&deg; 13-00642627-6/1 (010302-51671), caratulada "Banco Credicoop Cooperativo Ltdo. en j&deg; 116610/51671 Salda&ntilde;a, Jos&eacute; Luis y ots. c/ Banco Credicoop Ltdo. s/ da&ntilde;os y perjuicios p/ rec.ext.de inconstit-casaci&oacute;n", fecha 6/03/2018).</p>
<p>Sobre estas bases examinar&eacute; los recursos que respondan a los recaudos se&ntilde;alados.</p>
<p>Respecto del recurso de apelaci&oacute;n interpuesto por la parte actora, observo que divide su queja en cinco agravios de los cuales los tres primeros no ser&aacute;n tratados por considerarlos desiertos, en raz&oacute;n que de su lectura se infieren meras disidencias que no llevan puntualmente a la revisi&oacute;n de ning&uacute;n rubro indemnizatorio. Se dirigen a cuestionar que la a quo realiza una disminuci&oacute;n en la valoraci&oacute;n de la culpa del banco por la profesi&oacute;n de contador p&uacute;blico del accionante y sin embargo, all&iacute; queda el relato, pues si bien deduzco que hace alusi&oacute;n a la cuantificaci&oacute;n de los rubros al mencionar consecuencias da&ntilde;osas, no expone claramente que es lo que pretende modificar el apelante. S&oacute;lo hace referencia concreta en su queja a la cuantificaci&oacute;n que la Sra. Juez realiza respecto del da&ntilde;o moral y a los intereses que determina, por lo cual, tratar&eacute; estos dos &uacute;ltimos y los agravios de la accionada que apuntan b&aacute;sicamente a la condena en costas por plus petitio y consecuente regulaci&oacute;n de honorarios.</p>
<p>4.- La soluci&oacute;n:</p>
<p>4.1.- Tratar&eacute; los agravios de la parte actora que sortearon la valla de la formalidad en forma conjunta.</p>
<p>4.1.1.- Da&ntilde;o moral derivado del incumplimiento contractual en derecho de consumo e intereses: Se queja el actor y aprecia que el rubro por da&ntilde;o moral debe admitirse por la suma reclamada en raz&oacute;n que se tuvo por probado el bloqueo de la tarjeta en operaciones realizadas en p&uacute;blico y critica la apreciaci&oacute;n que formula la Sra. Juez al decir que ello provoca un peque&ntilde;o "malestar". Pide eximici&oacute;n en costas para el caso en que se rechace una parte. Aclaro que se advierte un error de tipeo al consignar entre par&eacute;ntesis la suma de $ 46.000, cuando la suma "reclamada", en la demanda, es de $ 36.000, por lo que ser&aacute; esta &uacute;ltima la que considerar&eacute; al analizar este agravio.</p>
<p>La Sra. Juez en la sentencia expuso que no hab&iacute;a una prueba directa de los pesares expuestos por la actora en la demanda por la inhabilitaci&oacute;n de la tarjeta (verg&uuml;enza y exposici&oacute;n p&uacute;blica) y adem&aacute;s explic&oacute; que no existi&oacute; un obrar malicioso por parte del banco demandado, pero s&iacute; un boqueo incausado que provoc&oacute; un malestar l&oacute;gico. Cuantific&oacute; el rubro en la suma de $ 7.000 a la fecha de la sentencia (18/8/2017) con fundamento en el art. 1741 del CCCN.</p>
<p>Respecto de este rubro en materia contractual y consumo, se ha explicado que "En materia de da&ntilde;o moral, la doctrina y la jurisprudencia establecen una diferenciaci&oacute;n entre el da&ntilde;o de esa especie provocado por un delito o cuasidelito civil -en el cual el padecimiento del da&ntilde;o suele generalmente ser notorio y, por tanto, exento de prueba; as&iacute;, v.gr., el que sufren los padres de la v&iacute;ctima de un accidente de tr&aacute;nsito, o la propia v&iacute;ctima de un da&ntilde;o f&iacute;sico-, y el ocasionado por un incumplimiento contractual -donde el da&ntilde;o no suele exhibir igual caracter&iacute;stica de notoriedad, de modo que quien invoca haberlo sufrido, debe acreditarlo".(autos n&deg;13.803/97-"Castellar, Edgardo Ariel c/ Banco de Cr&eacute;dito Argentino SA s/ ordinario" - CNCOM - SALA D - 29/04/2002, elDial.com AAFB3); y que "Corresponde entonces destacar que si bien en materia contractual esta sala considera que el da&ntilde;o moral debe ser acreditado para ser admitido, deben diferenciarse los incumplimientos contractuales de los que -en principio- s&oacute;lo pueden derivarse las molestias propias de cualquier incumplimiento, de aqu&eacute;llos que gener&aacute;ndose en errores cometidos por uno de los contratantes, sean susceptibles de causar padecimientos morales como acontece en el presente (esta sala in re, "Moreno, Carlos Antonio c. Banco Piano S. A. y otro", 19/03/2010; &iacute;d. sala B, "Fussi, Carlos A. c. Banco Ita&uacute; Buen Ayre" del 23/03/2006 Expediente: 16140.08 - "V., S.A. C/ Banco de la Provincia de Buenos Aires" - CNCOM - SALA C - 30/07/2013 elDial.com - AA83E5).</p>
<p>Ahora bien, conforme las pautas se&ntilde;aladas, reviso lo invocado por el actor en la demanda, y all&iacute; s&oacute;lo se refiri&oacute; al padecimiento de verg&uuml;enza propia y de su familia al no poder usar la tarjeta bloqueada en situaciones p&uacute;blicas y acompa&ntilde;&oacute; constancia de compras que no pudo realizar en una veterinaria y en un Frigor&iacute;fico (fs. 25 y 27).</p>
<p>Agrego, antes de verificar si es justo el monto concedido por da&ntilde;o moral o debe elevarse como pide el recurrente a la suma de $ 36.000 que la doctrina explica que el da&ntilde;o moral consiste en "toda modificaci&oacute;n disvaliosa del esp&iacute;ritu en el desenvolvimiento de su capacidad de querer o sentir, que se traduce en un modo de estar de la persona diferente, a consecuencia del hecho y an&iacute;micamente perjudicial "(Zavala de Gonz&aacute;lez, Resarcimiento de da&ntilde;os T.2 a. p.49) y, en relaci&oacute;n a la forma de cuantificaci&oacute;n del da&ntilde;o moral la Corte Federal ha establecido entre otros: el estado de incertidumbre y preocupaci&oacute;n que produjo el hecho, la lesi&oacute;n en los sentimientos afectivos, la entidad del sufrimiento (Fallos 318:385, L. L.1996-C-585, 320:536), entonces, el recurrente, debi&oacute;, a fin de derribar los argumentos de la sentenciante, se&ntilde;alar hechos y pruebas conducentes para mostrar algo m&aacute;s que lo observado en la anterior instancia, y no lo hizo, adem&aacute;s, tampoco advierto fundamentos en el escrito inicial que logren desbaratar en modo alguno la apreciaci&oacute;n realizada en el fallo, la cual, adem&aacute;s, comparto plenamente y por ello propongo confirmar la cuantificaci&oacute;n realizada.</p>
<p>Es m&aacute;s, si observamos la naturaleza del da&ntilde;o extrapatrimonial, las pautas anotadas y lo conectamos con angustias o conmociones espirituales, en relaci&oacute;n a los hechos narrados por el actor, no puedo sino, compartir que, el sentimiento del actor frente a los dos hechos, califican, como lo determinara la Sra. Juez, como un malestar propio del momento, por lo que, pretender ser indemnizado en la forma reclamada ($ 36.000) resulta desproporcionado con los hechos ocurridos en los lugares mencionados (veterinaria y frigor&iacute;fico) en relaci&oacute;n a haber soportado en p&uacute;blico el bloqueo de la tarjeta de cr&eacute;dito, por ello, considero que la suma otorgada en primera instancia para indemnizar dicho da&ntilde;o ($ 7.000), resulta suficiente, sin dejar de contemplar que el actor se vio obligado a litigar en esta sede luego de haber transitado instancias ante la oficina de Defensa del Consumidor sin respuesta por parte del accionado. En un caso similar, aunque se trat&oacute; de un robo de tarjeta, falta de informaci&oacute;n por parte del banco y pretendida indemnizaci&oacute;n ante el organismo de Defensa del Consumidor se otorg&oacute; al actor la suma de $ 4.000 m&aacute;s intereses (Expediente: 16140.08 - "V., S.A. C/ Banco de la Provincia de Buenos Aires" - CNCOM - SALA C - 30/07/2013 elDial.com - AA83E5).</p>
<p>Asimismo comparo sumas indemnizatorias concedidas por da&ntilde;o moral en otros casos y observo que a&uacute;n en situaciones generadoras de da&ntilde;o m&aacute;s fuertes que las descriptas en la demanda, se han concedido sumas menores, claro, que tengo igualmente en cuenta el paso del tiempo, pero no dejo de comparar las distintas vivencias que justificaron la procedencia del rubro. Por ejemplo en el caso "Castellar" ya citado el actor "...fue tratado p&uacute;blicamente a los gritos por el empleado del comercio y hubo de ver -como tambi&eacute;n vio la "mucha gente" que presenci&oacute; el altercado- rota su tarjeta por dicho empleado...". (concedieron $ 2.000); en otro, la inhabilitaci&oacute;n de la tarjeta de cr&eacute;dito provoc&oacute; la frustraci&oacute;n del viaje al exterior para participar en un con-curso deportivo y all&iacute; cuantificaron el da&ntilde;o moral explic&aacute;ndolo as&iacute;: "...considerando el torpe error en que incurri&oacute; el Banco Tornquist SA -pero tambi&eacute;n su pronta enmienda-, las caracter&iacute;sticas personales de Tondini y su calidad de master en la actividad deportiva que desarrolla, la frustraci&oacute;n de su intervenci&oacute;n en una competencia deportiva y la humillaci&oacute;n a la que fue sometido frente al agente de viajes, propondr&eacute; al acuerdo fijar en $ 3.500 -a la fecha de esta sentencia- el monto que el mencionado Banco deber&aacute; pagar a su aqu&iacute; contrario, en concepto de indemnizaci&oacute;n de ambos da&ntilde;os por &eacute;ste invocados en autos." (fecha de sentencia: 2/7/2003: causa 19366/99 - "Tondini, Claudio Oscar c/ Banco Tornquist SA y ot. s/ordinario" - CNCOM - SALA D - elDial.com - AA18CD).</p>
<p>Razono adem&aacute;s que, como pauta orientadora para la cuantificaci&oacute;n del da&ntilde;o moral pueden utilizarse las satisfacciones sustitutivas reguladas por la nueva normativa (art. 1741 CCCN), tal como se expuso en la demanda y no ha sido motivo de queja, por lo que, la suma concedida podr&aacute; mitigar la afectaci&oacute;n a la armon&iacute;a &iacute;ntima que le pudo causar al actor en dos oportunidades no tener acceso al uso de la tarjeta de cr&eacute;dito. Veo que no hubo maltrato por quien informara al consumidor la inhabilitaci&oacute;n de la tarjeta, tampoco un riesgo econ&oacute;mico que pudiera afectar al actor provoc&aacute;ndole un desequilibrio emocional, o que hubiese estado en riesgo su salud por no haber podido utilizar la tarjeta de cr&eacute;dito en las oportunidades se&ntilde;aladas, por eso, pienso que la suma determinada, permitir&aacute; al actor, adquirir bienes a modo de indemnizaci&oacute;n sustitutiva y compensatoria del dinero, por ejemplo, la posibilidad de adquirir bienes que lo satisfagan en su vida diaria.</p>
<p>Por todo ello, si mi voto es compartido, se desestimar&aacute; el agravio debiendo el actor cargar con las costas de alzada por la diferencia requerida ($ 29.000) en cuanto, en alzada el recurrente litiga por un monto espec&iacute;fico, sin que dependa de apreciaci&oacute;n judicial. Al respecto sigo jurisprudencia de la Suprema Corte de Justicia de la Provincia que en el caso "Mutual Rivadavia" (LS 447-182, 17/12/2012), sostuvo que "En los procesos de da&ntilde;os y perjuicios, si ambas partes pretenden en la instancia apelativa una suma distinta a la acordada, no se trata de una suma librada a la discrecionalidad judicial, como sucede en la instancia de origen, sino de la defensa de un monto concreto, por ello es de estricta justicia que cada una de las partes responda por la conducta asumida en la instancia de apelaci&oacute;n". (Criterio que reitera en la causa N&deg; 13-02123629-7 (012174-11339901), caratulada: "Lucato Jos&eacute; Dar&iacute;o en j&deg; 99.367/14.511, Vera Hilda Helena p.s.h.m. c/ Direcci&oacute;n General de Escuelas p/d y p. por Recurso Ext. de Inconstitucionalidad" (12/6/2015).</p>
<p>4.1.2.- Intereses: la apelante reclama que los intereses se calculen conforme lo dispuesto en el plenario Aguirre al rubro da&ntilde;o moral. Veamos.</p>
<p>La Sra. Juez, en virtud de haber valuado el da&ntilde;o extrapatrimonial al momento de dictar sentencia, aplica la tasa prevista en la Ley 4087 desde la fecha de cada hecho hasta la fecha de sentencia y a partir de ah&iacute; los intereses a tasa activa previstos por el art. 768 inc.c) del CCCN, explicando que, en caso que no exista reglamentaci&oacute;n por parte del BCRA, se aplicar&aacute; un promedio de las tasas activas que publica el Banco Central en operaciones de pr&eacute;stamos personales debiendo tenerse en cuenta el mismo al momento de practicarse liquidaci&oacute;n.</p>
<p>El recurrente pide aplicaci&oacute;n del plenario Aguirre sin reprochar la aplicaci&oacute;n de la Ley 4087 al tramo indicado en la sentencia, por lo que, no habiendo cuestionado la aplicaci&oacute;n de la Ley 4087 al per&iacute;odo temporal se&ntilde;alado en la sentencia (desde los hechos hasta la fecha de sentencia), corresponde mantener la tasa indicada respecto a dicho tramo. Sin perjuicio de ello, considero correcta la aplicaci&oacute;n de tasa pura a una obligaci&oacute;n de valor como lo es el da&ntilde;o moral cuantificado al momento de dictar sentencia. La jurisprudencia de nuestro M&aacute;ximo Tribunal Provincial lo ha explicado reiteradamente diciendo que "Tal como surge de la jurisprudencia constante de la Corte Provincial, el juzgador puede elegir dos caminos para determinar la indemnizaci&oacute;n: o fijar el monto a la fecha del hecho o al momento de la sentencia; en cada caso, los intereses aplicables difieren, toda vez que, en el primer caso, se impone la tasa legal desde el d&iacute;a del hecho hasta el efectivo pago, en tanto que, en el segundo, al fijar un valor a la fecha de la sentencia, se le establece una tasa pura del 5 % anual seg&uacute;n la Ley N&deg; 4087, ya que el valor resultante de la cuantificaci&oacute;n judicial no es hist&oacute;rico, sino actualizado o, mejor dicho, fijado y valorado en ese momento" (25/08/2015, autos N&deg;112.673/50.556, "Rizzo, Cristian Leonardo c/ La Nueva Chevalier S.A. y Ots. p/ D y P.").</p>
<p>En conclusi&oacute;n, propongo mantener la aplicaci&oacute;n de la Ley 4087 desde los hechos (junio 2012 y agosto 2015) hasta el dictado de sentencia, y modi-ficar las tasas por los per&iacute;odos que siguen hasta efectivo pago conforme Plenarios posteriores a Aguirre y legislaci&oacute;n vigente, por lo tanto, corresponde calcular intereses, desde la fecha de sentencia (18/8/2017) al 29/10/2017 seg&uacute;n lo decidido en el Plenario Aguirre, es decir la tasa activa del Banco de la Naci&oacute;n Argentina. Desde el d&iacute;a 30/10/2017 al 01/01/2018 la doctrina sentada por el Plenario "Citibank", es decir la tasa para la l&iacute;nea de pr&eacute;stamos personales del Banco de la Naci&oacute;n Argentina, denominados "Libre Destino" a 36 meses y desde el 02/01/2018 las pautas indicadas por la Ley 9041, esto es una tasa de inter&eacute;s moratorio equivalente a la evoluci&oacute;n de la Unidad de Valor Adquisitivo (U.V.A.) que publica el B.C.R.A. (art. 1), con m&aacute;s una tasa pura del 5 % hasta su total cancelaci&oacute;n. Todo esto en consonancia con la jurisprudencia citada y lo resuelto recientemente por esta C&aacute;mara en autos N&ordm; 17.803/52.706, "Ibarra Ivana Sara c/Serrano Abel Oscar y ot. p/d y p", (fallo dictado el d&iacute;a 28/9/2018).</p>
<p>Conforme todo lo analizado hasta aqu&iacute;, propongo al acuerdo desestimar los agravios expuestos por el actor con la &uacute;nica salvedad de la modificaci&oacute;n parcial relacionada con los intereses, debiendo cargar con costas en virtud de lo explicado precedentemente (arts. 35 y 36 inc.I) del CPCCYT).</p>
<p>As&iacute; voto.</p>
<p>4.2. Recurso de la parte accionada: est&aacute; relacionado con el error que apunta respecto del monto por el cual se desestim&oacute; la demanda en primera instancia e imposici&oacute;n en costas por plus petitio que no fueran tratadas. Error que derivar&iacute;a en una regulaci&oacute;n de honorarios desajustada.</p>
<p>Observo la sentencia y la Sra. Juez s&oacute;lo consigna en el resolutivo II) el monto por el cual desestima la demanda ($ 4.046,44) con m&aacute;s intereses, sin anotar expresamente razones por las cuales no impone costas por la deferencia ($ 33.046, 44) y sin expedirse sobre plus petitio requerida al contestar demanda. Sin embargo, aclar&oacute; que las costas se impon&iacute;an a cada parte por lo que admit&iacute;a y por lo que se desestimaba la demanda (ver considerando VI) y dispositivos II) y III).</p>
<p>Es cierto que la parte demandada solicita imposici&oacute;n de costas por plus petitio en tanto el reclamo aparece irrazonable.</p>
<p>Entiendo que, si bien la suma concedida por indemnizaci&oacute;n de da&ntilde;o estimado bajo discrecionalidad de la Sra. Juez, es sensiblemente menor a la requerida en la demanda, las costas por la parte que no prospera, con excepci&oacute;n de los rubros que fueran desestimados cualitativamente, no deben ser impuestas a la actora en raz&oacute;n que la sola pauta econ&oacute;mica no alcanza para inducir que la plus petici&oacute;n sea de mala fe o "inexcusable" como lo ha requerido la jurisprudencia de la Corte in re "Chogris" (LS 189-177), pues all&iacute; ha determinado que no corresponde imponer costas por la parte que no prospera la demanda cuando se trate de rubros que dependen de la discrecionalidad judicial, salvo que: (a) El rubro se rechace; (b) Exista pluspetici&oacute;n inexcusable.</p>
<p>En este sentido se ha expresado que "En efecto y como se ha dicho reiteradamente, la pluspetici&oacute;n que justifica la imposici&oacute;n en costas es la que puede ser calificada de inexcusable; el calificativo se justifica desde que la plus petici&oacute;n ha sido siempre una suerte de sanci&oacute;n (Ver Etkin, Alberto, "Plus petitio", Enc. Jur&iacute;dica Omeba, t. XXII p&aacute;g. 389 y ss.), especialmente a la mala fe del litigante (Ver Diaz de Guijarro, Enrique, "Efectos de la plus petitio sobre la conde-naci&oacute;n en costas", JA 48-196 y ss.). Esa inexcusabilidad pues, no puede fijarse en funci&oacute;n de una sola pauta (la num&eacute;rica), desde que justamente, por tratarse de rubros de dif&iacute;cil cuantificaci&oacute;n y existir tanta discrecionalidad judicial (cercana, muchas veces, a la arbitrariedad, a punto tal que esta Sala, en diversos precedentes, ha revocado decisiones, tanto por montos excesivos como por sumas irritantemente bajas), de utilizarse s&oacute;lo el criterio matem&aacute;tico, ab initio se condena a las v&iacute;ctimas al dilema de peticionar siempre una suma inferior a la que estiman justa, s&oacute;lo por temor a la plus petici&oacute;n o correr el riesgo de incurrir en la mentada plus petici&oacute;n. Ese criterio se visualiza como m&aacute;s injusto, a medida que los montos son m&aacute;s bajos. En efecto, &iquest;c&oacute;mo sostener que hay plus petici&oacute;n porque alguien lesionado reclam&oacute; $ 3.000 de da&ntilde;o moral si, en definitiva, el tribunal otorg&oacute; s&oacute;lo $ 1.000?...En suma, la inexcusabilidad no debe ser valorada en funci&oacute;n de un &uacute;nico factor, sino de una serie de factores, algunos objetivos (precedentes de los tribunales; prueba con la que se cuenta ab initio (desde que en numerosas oportunidades el m&eacute;dico particular que asiste a la v&iacute;ctima establece importantes porcentajes de incapacidad); si se trata de una sentencia de segunda instancia, el monto de condena de primera instancia; comparaci&oacute;n con otro tipo de da&ntilde;os y valores; tiempo de rehabilitaci&oacute;n; etc.) u otros, incluso de tipo subjetivos (situaci&oacute;n socio-cultural de la parte, posible influencia ejercida por el letrado que la asiste, etc.)... En efecto y en el caso, compulsados todos estos factores, no se visualiza la existencia de plus petici&oacute;n inexcusable con los alcances antes explicitados, desde que la suma originalmente reclamada, aunque alta, no muestra los rasgos de inadmisibilidad, si se tiene en cuenta que la v&iacute;ctima obtuvo dicha suma siguiendo el m&eacute;todo matem&aacute;tico, conforme al grado de incapacidad dictaminado por un profesional al momento del accidente; que sujet&oacute; su reclamo a lo que surgiera de la prueba a rendirse; que ning&uacute;n rubro de la demanda fue desechado por su improcedencia sustancial y que se verific&oacute; al momento de la pericia que su grado de incapacidad hab&iacute;a disminuido considerablemente... "En este sentido, cabe destacar ante todo que hay pluspetici&oacute;n cuando la pretensi&oacute;n excede los l&iacute;mites del derecho reconocido en la sentencia (conf. Fenochietto-Arazi, "C&oacute;digo Procesal Comentado", Tomo 1, p&aacute;g. 282), no configur&aacute;ndose por la sola desproporci&oacute;n entre lo reclamado y las condenaciones de la sentencia... En tal sentido la jurisprudencia ha resuelto que se configura la figura de pluspetici&oacute;n cuando el peticionante reclama un monto exageradamente excesivo y, en los casos en que no es posible determinarlo con exactitud, si media exageraci&oacute;n maliciosa o culposa (cfr. Colombo-Kiper, "C&oacute;digo Procesal Civil y Comercial de la Naci&oacute;n, anotado y comentado", T 1, p&aacute;g. 514 y citas doctrinarias)..." (469.238 - "Moreira Luis Alejandro c/Nu&ntilde;ez Elsa y otros s/Da&ntilde;os y Perjuicios" - CNCIV - SALA H - 09/04/2007: elDial.com - AA4BE9).</p>
<p>Entonces, conforme lo explicitado, estimo, que la sentencia debe mantenerse sin imponer costas por el monto por el cual que no prospera el da&ntilde;o moral conforme apreciaci&oacute;n judicial ($ 29.000), por lo tanto, estimo que corresponde desestimar el recurso interpuesto por la accionada, sin costas a su cargo, por involucrar la diferencia que se pretend&iacute;a corregir, una directa relaci&oacute;n con la regulaci&oacute;n de honorarios profesionales (art. 40 C.P.C.).</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los dem&aacute;s integrantes de este cuerpo dijeron que adhieren, por sus fundamentos, al voto que antecede.</p>
<p>Sobre la segunda cuesti&oacute;n dijo:</p>
<p>Conforme se resuelve la cuesti&oacute;n, las costas deben ser soportadas, por la parte actora recurrente vencida y en la medida del recurso ($ 29.000), (arts. 35 y 36 inc. I) del CPCCYT).</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los dem&aacute;s integrantes de este Cuerpo dijeron que adhieren, por sus fundamentos, al voto que antecede.</p>
<p>Con lo que se dio por finalizado el presente acuerdo, procedi&eacute;ndose a dictar la sentencia que se inserta a continuaci&oacute;n:</p>
<p>Sentencia:</p>
<p>Y vistos:</p>
<p>Por las razones expuestas, el Tribunal</p>
<p>Resuelve:</p>
<p>1) Desestimar el recurso de apelaci&oacute;n interpuesto a fs. 320, en forma parcial, en consecuencia, confirmar la sentencia dictada a fs. 313/317, modificando &uacute;nicamente el rubro intereses moratorios a fin de calcular los que corresponden a da&ntilde;o moral, los cuales deber&aacute;n computarse en la forma indicada en el apartado 4.1.2, de esta sentencia. </p>
<p>2) Imponer las costas de alzada por el recurso interpuesto a la parte actora recurrente vencida, (arts. 35 y 36 inc.I) CPCCYT.).</p>
<p>3) Regular honorarios profesionales en las siguientes sumas: Dr. Sebasti&aacute;n A. Panella: Pesos Novecientos Setenta y Cuatro con 40/100 ($ 974,40) y Dr. Mauricio A. Ceschin: Pesos Mil Trescientos Noventa y Dos ($ 1.392), arts. 3 y 15 Ley 3641.</p>
<p>Reg&iacute;strese. Notif&iacute;quese y bajen.</p>
<p>Dra. Claudia Ambrosini - Dr. Sebasti&aacute;n M&aacute;rquez Lamen&aacute; - Dr. Gustavo Colotto.</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
</script>

</body>
</html>
