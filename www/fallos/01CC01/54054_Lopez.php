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
<title>Lopez</title>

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
	<div class="expediente">L&oacute;pez, Alberto vs. Maca Tobiano S.A. y otro s. Cumplimiento de contrato</div>
	<div class="fecha">14/12/2018</div>
	<div class="tribunal">Primera C&aacute;mara en lo Civil , Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 2003/19</span></p>	
			<div class="sumarios">
				<h4>Automotores - Compraventa - Boleto sobre cosas muebles. Automotores - Automotores - Adquisici&oacute;n del dominio - Venta de cosa ajena - Concesionaria de autom&oacute;viles - Titular registral</h4>
				<p>Corresponde confirmar la sentencia de grado que, respecto de la titular registral codemandada, hizo lugar a la excepci&oacute;n de falta de legitimaci&oacute;n pasiva y rechaz&oacute; la demanda de transferencia automotor, toda vez que esta tiene sustento en un factor excluyente que hizo valer, con criterio acertado, la juez a quo; cual es que cuando el actor compr&oacute; el veh&iacute;culo de quien no era titular registral -concesionaria-, ya exist&iacute;a &quot;una denuncia de compra a favor de una tercera, con prohibici&oacute;n de circular y orden de secuestro, la cual no puede alegar desconocer fundado en un error de derecho, ya que este es inexcusable&quot;. Ese argumento es medular y no ha sido derribado por el quejoso.</p>
		  </div>				
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Texto completo</b></p>
<p>En la Ciudad de Mendoza, a catorce d&iacute;as del mes de diciembre de dos mil dieciocho, reunidas en la Sala de Acuerdo las Juezas de C&aacute;mara Silvina Miquel y Alejandra Orbelli, no as&iacute; la Jueza Marina Isuani, por encontrarse el uso de licencia, trajeron a deliberar para resolver en definitiva los autos N&ordm; 254.471/54.054, caratulados "L&Oacute;PEZ, ALBERTO C/ MACA TOBIANO S.A. Y OTS. P/ CUMPLIMIENTO DE CONTRATO", originarios del Primer Tribunal de Gesti&oacute;n Judicial Asociada en lo Civil de la Primera Circunscripci&oacute;n Judicial de Mendoza, venidos a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto por el actor a fs. 202, contra la sentencia de fs. 198/200</p>
<p>Practicado el sorteo de ley, queda establecido el siguiente orden de estudio: Miquel, Isuani, Orbelli.</p>
<p>En cumplimiento de lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 141 del C.P.C., se plantean las siguientes cuestiones a resolver.</p>
<p>Primera cuesti&oacute;n: &iquest;Es justa la sentencia apelada? En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>Segunda cuesti&oacute;n: costas.</p>
<p>Sobre la primera cuesti&oacute;n propuesta la Sra. Jueza de C&aacute;mara Silvina Miquel dijo:</p>
<p>I.- En primera instancia se hizo lugar a la demanda incoada por el Sr. Alberto L&oacute;pez en contra del Maca Tobiano SA, y en consecuencia, se conden&oacute; a esta &uacute;ltima a realizar todos los actos jur&iacute;dicos tendientes a que el titular registral efect&uacute;e la transferencia del dominio al adquirente en el plazo que se fij&oacute;, bajo apercibimiento de resoluci&oacute;n. Se rechaz&oacute; la demanda instada por el actor contra la Sra. Laura Cristina Carrega. Se impuso costas y se regul&oacute; honorarios.</p>
<p>En su sentencia, la Jueza de grado expuso en forma preliminar una serie de consideraciones relativas a la ley aplicable al caso en examen. Luego, indic&oacute; que el actor interpuso la demanda por transferencia de automotor en contra de Maca Tobiano SA, en su calidad de vendedora, y de Laura Cristina Carrega, en su calidad de titular registral; que fund&oacute; su pretensi&oacute;n en la responsabilidad emergente del contrato de compraventa automotor suscripto por &eacute;l y la concesionaria demandada y su incumplimiento. A&ntilde;adi&oacute; que el accionante acredit&oacute; que el 20/05/2008 adquiri&oacute; de la agencia demandada un automotor Ford Pick Up, dominio XLT-474, que abon&oacute; mediante la entrega de 15 cheques, sumando a ella la suma de $2.580 para los gastos de transferencia; dijo que, seg&uacute;n la versi&oacute;n inicial, a pesar de reiterados intentos el adquirente nunca obtuvo la transferencia del veh&iacute;culo.</p>
<p>En lo sucesivo tuvo en cuenta que los demandados no comparecieron a estar a derecho, no constituyeron domicilio legal, ni opusieron defensa en el t&eacute;rmino de ley, pese a haber sido debidamente notificados. Record&oacute;, sin embargo, que si bien el silencio de los accionados autoriza al juzgador a estimar como ver&iacute;dicos los hechos alegados en la demanda y como reconocida la instrumental ofrecida, ello no quita que el actor deba acreditar los presupuestos de procedencia de la demanda intentada. Entendi&oacute; que en los presentes surge la falta de legitimaci&oacute;n sustancial pasiva de la demandada Carrega, porque no existe v&iacute;nculo jur&iacute;dico u obligaci&oacute;n legal que la ate al actor, y le pueda ser reclamada. Explic&oacute;, adem&aacute;s, que el Sr. L&oacute;pez compr&oacute; de quien no es el titular registral, y que, al momento de la adquisici&oacute;n, ya exist&iacute;a denuncia de compra a favor de una tercera, con prohibici&oacute;n de circular y orden de secuestro (fs. 43/44). Dijo, consecutivamente, que el comprador no pudo desconocer estos hechos y que el error con respecto a ellos es, en todo caso, inexcusable.</p>
<p>Consider&oacute; que las &uacute;nicas acciones que tiene el Sr. L&oacute;pez son las emanadas del contrato de fs. 3, cuyo cumplimiento puede ser requerido a Maca Tobiano SA. Dijo que esa firma realiz&oacute;, en todo caso, una venta de cosa ajena, y que no se comprob&oacute; -como pretende el actor- la calidad de mandataria t&aacute;cita de la sociedad con la titular registral, la cual al momento de la venta ya se hab&iacute;a desprendido de la posesi&oacute;n del dominio. Ratific&oacute; que, al no ser el demandado titular registral del automotor, y teniendo en cuenta el car&aacute;cter constitutivo del registro, se est&aacute; en presencia de un contrato de promesa de venta de cosa ajena o venta de cosa ajena, teniendo en cuenta que el comprador es, respecto de cualquier derecho real, adquirente de mala fe. Destac&oacute; que la compraventa de cosa ajena debe probarse por escrito, que el actor acompa&ntilde;&oacute; la prueba instrumental correspondiente y que la obligaci&oacute;n de transferir es una obligaci&oacute;n de hacer que pesa sobre ambas partes, en virtud del principio de colaboraci&oacute;n que rige la materia. A continuaci&oacute;n, precis&oacute; que no puede condenarse al demandado a transferir, desde que, al no revestir la calidad de titular registral y -por ende- no ser propietario, existe una imposibilidad jur&iacute;dica de cumplir acabadamente con lo solicitado por el actor. Reiter&oacute; que el accionante siempre conoci&oacute; o debi&oacute; conocer que el obligado no pod&iacute;a comprometer el resultado transferencia, ya que no era el titular registral. En este contexto, en suma, conden&oacute; a Maca Tobiano SA, en los t&eacute;rminos expuestos en la parte resolutiva.</p>
<p>II.- A fs. 234/238 el actor expresa agravios, solicitando que se revoque la sentencia dictada en primera instancia.</p>
<p>En su primer agravio, el recurrente alega que ha existido una falta de valoraci&oacute;n de la rebeld&iacute;a de los demandados y transcribe doctrinaria y jurisprudencia.</p>
<p>Como segundo agravio, se queja de la decisi&oacute;n que tuvo por no legitimada a la demandada Carrega. Aduce que la legitimaci&oacute;n pasiva de &eacute;sta se encuentra acreditada con las probanzas de autos, ya sea por el car&aacute;cter de titular registral del rodado que su parte adquiri&oacute; y pag&oacute;, como en virtud del mandato t&aacute;cito celebrado con Maca Tobiano S.A., a quien la titular le encomend&oacute; la tarea de vender la camioneta. Formula una serie de consideraciones, acerca del art. 1.319 del CCCN y dice que la existencia del mandato t&aacute;cito no puede desconocerse, atento a las constancias de autos y los AEV agregados. Alega que, la demandada Carrega tom&oacute; efectivo conocimiento con la carta documento enviada y recepcionada, con la denuncia de compra efectuada, con la anotaci&oacute;n de litis efectuada por su parte, y tambi&eacute;n con la efectiva notificaci&oacute;n de la demanda de autos de que otro realiz&oacute; un acto jur&iacute;dico en su inter&eacute;s, y, pudiendo impedirlo, no lo hizo, a sabiendas, frente a todas esas situaciones, que Grupo Automotores hab&iacute;a vendido un automotor de su titularidad. Manifiesta que el hecho de que la Sra. Carrega, no contestara ninguno de los emplazamientos cursados, no compareciera al proceso, ni formulara planteos civiles o penales tendientes a la recuperaci&oacute;n del veh&iacute;culo, lleva a considerar que verdaderamente existi&oacute; un mandato t&aacute;cito otorgado a Grupo Automotores a fin de vender el veh&iacute;culo en cuesti&oacute;n. Plantea que si la agencia de autos Grupo Automotores recibi&oacute; el contrato de prenda de la titular registral Laura Carrega (fs. 21 de los autos 121.823), cabe preguntarse de que forma habr&iacute;a recibido tal documentaci&oacute;n, de suma relevancia, si no es por la propia titular registral.</p>
<p>Como tercer agravio afirma que no se ha valorado al silencio de la demandada como manifestaci&oacute;n de voluntad, a pesar de que, en las presentes actuaciones, y en los autos agregados AEV, existen distintas actuaciones extrajudiciales y judiciales, que autorizan a admitir el silencio como manifestaci&oacute;n de voluntad de la Sra. Carrega. Al respecto, menciona una serie de proposiciones que -seg&uacute;n dice- deben tener en cuenta. Insiste en poner de relieve un conjunto de actos y constancias probatorias. As&iacute;, refiere que, su parte envi&oacute; carta documento de fecha 25/11/2008 a la demandada, quien la recibi&oacute; y contest&oacute; el emplazamiento cursado (fs. 25 de los autos 121.823, y fs. 27 de estos autos); su parte efectu&oacute; denuncia de compra -constancias registrales-, y la demandada no formul&oacute; oposici&oacute;n (fs. 27 de autos); hasta la fecha, no surge ninguna anotaci&oacute;n de Litis, mas all&aacute; de la efectuada por su parte, tendiente a revocar el mandato t&aacute;cito conferido a Grupo Automotores; el actor notific&oacute; efectivamente a la demandada Carrega la existencia del proceso, con emplazamiento para comparecer, contestar y cons-tituir domicilio, y &eacute;sta no compareci&oacute;. (fs. 95/96 y 102/103). Entiende que la necesidad de comparecer al proceso, constituye un deber de expedirse que puede resultar de la ley, y por lo tanto, el silencio formulado por la demandada frente a todos los emplazamientos llevan concluir que emiti&oacute; su voluntad, a partir del silencio guardado. Esgrime que, aun si no hubiese existido mandato t&aacute;cito, la demandada podr&iacute;a haber formulado oposici&oacute;n, ya sea en las presentes actuaciones, en el Registro Automotor de Avellaneda, contestando cartas documento; y no hizo nada de ello.</p>
<p>Como cuarto agravio plantea objeci&oacute;n a la caracterizaci&oacute;n que hace la sentencia apelada de su mandante, como un adquirente de mala fe, porque al momento de la adquisici&oacute;n ya exist&iacute;a una denuncia de compra a favor de una tercera, que no pod&iacute;a alegar desconocer. Asevera que ese razonamiento no se corresponde con la realidad y las constancias de autos. Se&ntilde;ala que, seg&uacute;n la copia certificada del informe de dominio hist&oacute;rico, la Sra. Carrega es titular registral desde el 25/10/2017; su parte adquiri&oacute; el rodado el 25/05/2008 (boleto de compraventa de fs. 3); la Sra. Carrega remiti&oacute; la documentaci&oacute;n del veh&iacute;culo con el contrato de prenda con Registro para junio de 2008 y, habida cuenta de la imposibilidad para transferir, su parte realiz&oacute; denuncia de compra por un lado, y envi&oacute; carta documento anoticiando de dicha denuncia de compra a la titular registral. A&ntilde;ade que, seg&uacute;n surge tambi&eacute;n de las actas de notificaci&oacute;n, constataci&oacute;n, facturas y dem&aacute;s agregadas en autos, su parte despleg&oacute; una actitud de buena fe negocial, haciendo reparaciones al veh&iacute;culo adquirido. Trae a colaci&oacute;n lo normado en el art. 1067 del CCYCN y solicita que, se haga lugar a la demanda instaurada, y en consecuencia, se ordene la transferencia de automotor "Ford Ranger" en su favor.</p>
<p>III.- A fs. 241 la defensora oficial, por la demandada Carrega contesta la expresi&oacute;n de agravios.</p>
<p>IV.- A fs. 245 toma intervenci&oacute;n en autos Fiscal&iacute;a de C&aacute;mara.</p>
<p>V.- La soluci&oacute;n.</p>
<p>Considero que la queja merece ser desestimada, porque la recurrente no logra enervar los fundamentos f&aacute;cticos y jur&iacute;dicos que sostienen el fallo en crisis y que lo convierten en un pronunciamiento ajustado a derecho.</p>
<p>Por empezar constato que, contrariamente a lo que sostiene el quejoso, la juzgadora de la instancia anterior s&iacute; ponder&oacute; los efectos que tiene, en el &aacute;mbito procesal, el silencio de los demandados. Lo hizo, adem&aacute;s, con criterio que se pliega al que indefectiblemente ha adoptado este Cuerpo frente a supuestos similares. Concretamente, ha sostenido esta C&aacute;mara que: "Por regla, la declaraci&oacute;n de rebeld&iacute;a -y tambi&eacute;n la incontestaci&oacute;n de la demanda- autorizan al juzgador a tener por ciertos los hechos invocados en la pieza inaugural y a considerar aut&eacute;nticos los documentos que se le atribuyen a la demandada o su recepci&oacute;n, pero no dan de por s&iacute; derecho a la actora a obtener una sentencia favorable" (Expte.: 43894, "AADI-CAPIF ASOC. RECAUDADORA c/ DEL S.A. p/ cobro de pesos", 14/02/2013, LS 183).</p>
<p>En cuanto al silencio, rige adem&aacute;s la regla prevista en el art&iacute;culo 919 del ordenamiento derogado, como surge de las fundadas razones que expuso la magistrada que previno, cuando determin&oacute; que esa es la legislaci&oacute;n que debe ser aplicada en la presente causa (art. 7 CCCN). En particular, comparto la posici&oacute;n que refleja la sentencia de grado en el sentido que, como regla, el silencio no constituye en el &aacute;mbito del derecho civil una manifestaci&oacute;n de voluntad. Como derivaci&oacute;n de lo anterior concluyo en que, el comportamiento omisivo de la demandada no produce en lo concreto efectos jur&iacute;dicos, no s&oacute;lo por lo ya expuesto sino, tambi&eacute;n, por la suma de razones que seguidamente desarrollar&eacute;.</p>
<p>En torno del mismo tema aclaro, por &uacute;ltimo, que ninguna relevancia tiene confrontar el silencio de la codemandada con la condici&oacute;n de consumidor del actor, ya que no se debate en la alzada acerca del silencio, reticencia o actitud omisiva del proveedor, sino s&oacute;lo acerca de la legitimaci&oacute;n que podr&iacute;a caberle a la restante integrante del consorcio pasivo para resistir la demanda interpuesta en su contra. Este es, insisto, el &uacute;nico inter&eacute;s que reviste el planteo del quejoso, teniendo en cuenta que su parte result&oacute; parcialmente triunfadora en el reclamo inicial (art. 41 CPCCT).</p>
<p>Determinado lo anterior, vuelvo a insistir en que la se&ntilde;ora jueza de la instancia anterior dirimi&oacute; el conflicto con ajustado criterio. Lo hizo, puntualmente, cuando rechaz&oacute; la demanda por cumplimiento de contrato planteada por el accionante en contra de la Sra. Laura Cristina Carrega, con especial sustento en el r&eacute;gimen de la compraventa de la cosa ajena previsto en el C&oacute;digo Civil (art. 1329 C.C.), analizado en funci&oacute;n de las disposiciones que asignan car&aacute;cter constitutivo a la inscripci&oacute;n registral de automotores (Art. 1 y 2 del Decreto ley 6582/58).</p>
<p>En efecto, en el caso, el vendedor actu&oacute; por s&iacute; y ambas partes concertaron el negocio sabiendo que la cosa era ajena. En este contexto, la &uacute;nica interpretaci&oacute;n posible es considerar que el instrumento que obra a fojas 3 import&oacute; un compromiso, a cargo de la codemandada, de adquirir el dominio del rodado para transmitirlo al comprador. Tengo para m&iacute;, de tal modo, que cuando la jueza de grado admiti&oacute; la demanda contra Maca Tobiano S.A., simplemente se ajust&oacute; a la jurisprudencia de la Corte provincial que ha sostenido que: "Cuando las partes -vendedor y comprador- conocen que contratan acerca de un bien que pertenece a un tercero, el convenio debe ser interpretado "como un compromiso contra&iacute;do por el vendedor de procurar al comprador la cosa objeto del contrato" (Expte.: 100435, "Lima Sonia Alejandra en J: 125.057/35.099 Lima, Sonia Alejandra c/ Far&iacute;as, Jos&eacute; Tom&aacute;s p/ Reivindicaci&oacute;n s/ Inc. Cas.", 18/02/2013). </p>
<p>En cuanto al tema de la buena o mala fe se ha dicho que, en casos de este tipo, "el adquirente debe asegurarse que quien le transmite el automotor lo tiene a su nombre, no alcanzando que le sea exhibidos el t&iacute;tulo del automotor y la "c&eacute;dula de identificaci&oacute;n" (o c&eacute;dula verde), sino tambi&eacute;n que el enajenante solicite ante el Registro Nacional de la Propiedad del Automotor (RNPA) el certificado de dominio que prev&eacute; el art. 16 del Decreto ley 6582/58 (Ley 22977), el cual adem&aacute;s de otorgar buena fe a la persona a favor de quien se expide acarrea un bloqueo registral o reserva de prioridad, durante un plazo de quince d&iacute;as". La misma fuente que cito, con apoyo de jurisprudencia y doctrina, agrega que: "La consecuencia de no haberse emitido el certificado, supone que quien adquiera de un no propietario, no podr&aacute; invocar su buena fe, por cuanto error derivar&iacute;a de su propia conducta negligente, la que no podr&iacute;a invocarse como causal justificatoria..." (CC3, 21/10/2013, autos N&ordm; 148.202/ 35.043, caratulados: "Garc&iacute;a, Mar&iacute;a Laura c/ Cruz, Omar Alejandro p/ d y p").</p>
<p>Me he detenido en las menciones previas porque el apelante transita por las aludidas cuestiones en su pieza recursiva. Sin embargo, reitero que es determinante en este estadio tener en claro que el problema a dilucidar se circunscribe a la pretendida legitimaci&oacute;n pasiva que, seg&uacute;n la actora, tendr&iacute;a la codemandada que qued&oacute; excluida de la condena.</p>
<p>Reconozco que, desde el punto de vista te&oacute;rico, la jurisprudencia y la doctrina han sentado una diversidad de criterios al enfrentarse a esta problem&aacute;tica. En efecto, acerca de la cuesti&oacute;n que se plantea cuando el adquirente demanda la transferencia registral a su nombre del veh&iacute;culo que adquiri&oacute;, sea respecto a todos los enajenantes, incluido el titular registral, sea s&oacute;lo en contra de &eacute;ste &uacute;ltimo, se han desarrollado diversas posturas. A ellas se refiri&oacute; el Juez Leiva en un meduloso voto, al que me permito, por su detalle y claridad, remitir, simplemente para evitar incurrir en teorizaciones innecesarias (CC4, 25/10/2011, autos N&ordm; 33.592/133.696, caratulados "RAMIREZ, HECTOR C/SANTOS MANUEL P/D. Y P. (con excep. contr. alq.)").</p>
<p>Las circunstancias del caso, sin embargo, no me exigen tomar partido por una u otra de las distintas alternativas de an&aacute;lisis ya que, en autos, la falta de legitimaci&oacute;n tiene sustento en un factor excluyente, que hizo valer, con criterio acertado, la juzgadora de primera instancia. Me refiero a que, cuando el Sr. L&oacute;pez compr&oacute; el rodado de quien no era titular registral, ya exist&iacute;a "una denuncia de compra a favor de una tercera, con prohibici&oacute;n de circular y orden de secuestro- fs. 43/44-, la cual no puede alegar desconocer fundado en un error de derecho, ya que el mismo es inexcusable" (sic). Ese argumento es, insisto, medular, y no ha sido derribado por el quejoso.</p>
<p>Recapitulando, entonces, sostengo que, a falta de prueba en contrario, ni la rebeld&iacute;a ni el silencio de los demandados pueden, dentro del marco f&aacute;ctico y jur&iacute;dico planteado, revertir la decisi&oacute;n de grado. La invocaci&oacute;n de la pretendida existencia de un "mandato t&aacute;cito", finalmente, tampoco puede ser instrumental a los mismos fines. El comportamiento que asumi&oacute; en los hechos la titular registral y que refleja, con contundencia, el fallo apelado, echa por tierra la argumentaci&oacute;n que en este &uacute;ltimo sentido esgrime, infructuosamente, el recurrente.</p>
<p>Por todo lo expuesto, mi voto sobre la primera cuesti&oacute;n es afirmativo. </p>
<p>As&iacute; voto.</p>
<p>La Jueza de C&aacute;mara Alejandra Orbelli adhiere, por sus fundamentos, al voto que antecede.</p>
<p>Sobre la segunda cuesti&oacute;n propuesta la Sra. Jueza de C&aacute;mara Silvina Miquel dijo:</p>
<p>Las costas de alzada deben imponerse a la vencida (art. 36 CPCCT).</p>
<p>As&iacute; voto.</p>
<p>La Jueza de C&aacute;mara Alejandra Orbelli adhiere, por sus fundamentos, al voto que antecede.</p>
<p>Con lo que se dio por concluido el presente acuerdo dict&aacute;ndose sentencia, la que en su parte resolutiva dice as&iacute;:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS: lo que resulta del acuerdo precedente, el Tribunal </p>
<p>RESUELVE:</p>
<p>I. No hacer lugar al recurso de apelaci&oacute;n interpuesto por el actor a fs. 202 y, por ende, confirmar la sentencia de fs. 198/200</p>
<p>II. Imponer las costas a la vencida.</p>
<p>III. Regular los honorarios profesionales del abogado Guillermo J. Vizca&iacute;no, en la suma de pesos mil cuatrocientos ($ 1.400) (art. 10 en relaci&oacute;n al art. 15, Ley 3641)</p>
<p>NOTIF&Iacute;QUESE. BAJEN.</p>
<p>Dra. Silvina Miquel - Dra. Alejandra Orbelli. </p>
<p>Se deja constancia que la presente resoluci&oacute;n es firmada por dos magistradas atento a encontrarse de licencia la Dra. Marina Isuani (ART. 88 Ap. III del C.P.C., Ley 3800).</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
