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
<title>F. y C.</title>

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
	<div class="expediente">F. Y C. S/ HOMOLOGACI&Oacute;N DE CONVENIO C/ C., M. L. S. S/ INCIDENTE CAMBIO DE TENENCIA</div>
	<div class="fecha">30/07/2018</div>
	<div class="tribunal">C&Aacute;MARA de familia - Mendoza </div>
		
	<div id="ediOrigen">
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><span class="rojo">IJ Editores</span></a> - <span class="cita rojo">Cita: IJ-DXXXIX-217</span></p>
			<p><label>Voces: </label>
 	Nulidades Procesales - Incidente de Nulidad - R&eacute;gimen de Visitas - Convenio de Alimentos</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<ol><li>Corresponde revocar parcialmente la sentencia que resolvi&oacute; el cuidado   personal compartido alternado de una menor hija de las partes, y   estableci&oacute; alimentos en contra de lo manifestado por la misma, en tanto   resulta a todas luces evidente que si la juez le imprimi&oacute; a la   pretensi&oacute;n de cambio de tenencia cuidado personal la v&iacute;a incidental, ha   violado el procedimiento predispuesto por los arts. 92 y 93 del CPC,   aplicables por reenv&iacute;o de la Ley N&ordm; 6354, toda vez que debi&oacute; llamar   autos para resolver y reci&eacute;n cuando dicho decreto estuviera firme,   dictar resoluci&oacute;n debidamente fundada (art. 93, inc. V del CPC), m&aacute;xime   cuando la juez resolvi&oacute; sobre el fondo, sin la adecuada participaci&oacute;n   del abogado del actor.</li>
				<li> La nulidad procesal es la ineficacia del acto por defecto de sus elementos esenciales, que le impiden cumplir con sus fines, siendo su objeto y fin el resguardo de una garant&iacute;a constitucional, lo que permite limitar estrictamente las nulidades a los casos de indefensi&oacute;n y aseverar que no existen nulidades absolutas porque todas son convalidables.</li>
 <li> No cualquier defecto formal puede provocar una nulidad, sino s&oacute;lo aquel que por su incidencia en el &iacute;ter procesal, impida el fin perseguido por la norma violada, alterando alguna de las manifestaciones del derecho de defensa ser o&iacute;do, probar, recurrir, etc. (principio de trascendencia).<br>&nbsp;<br></li>
</ol>
			
		  </div>
		</div>
		
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

<div id="texto" class="datos">
	<p style="text-align:center;">&nbsp;<br><b><u>C&aacute;mara de Familia de Mendoza</u></b></p>
<p style="text-align:right;"> Mendoza, 30 de Julio de 2018.-&nbsp;</p>
<br>
<p>VISTOS Y CONSIDERANDO:</p>
<p>I. Llegan los autos a esta alzada en virtud del recurso de apelaci&oacute;n interpuesto a fs. 244 por el actor, contra la resoluci&oacute;n reca&iacute;da a fs. 236/237vta., que desestima el incidente de nulidad planteado a fs. 221/224vta.</p>
<p>II. El apelante expresa agravios a fs. 269/272vta. Sostiene que la juez resuelve el cuidado personal compartido alternado de su hija y establece alimentos en contra de lo manifestado por la misma y violando principios de rango constitucional. Manifiesta que lo decidido no se encuentra fundado en debida forma y que la juez a quo en un solo p&aacute;rrafo a fs.237 refiere que el incidente de nulidad debe ser rechazado porque el acto impugnado cumple con las disposiciones del C.P.C., lo que resultar&iacute;a una falacia que vulnerar&iacute;a su derecho de defensa.</p>
<p>Se&ntilde;ala que nada dijo la sentenciante sobre el hecho de que no se le permiti&oacute; ser asistido en la audiencia cuya nulidad solicitara, por su letrado patrocinante ni sobre la queja en relaci&oacute;n a que no se le cedi&oacute; el uso de la palabra.</p>
<p>En segundo lugar se agravia por cuanto la juez al tratar la nulidad, no meritu&oacute; el hecho de que su hija no fuera realmente o&iacute;da por el tribunal y por la Asesora de Menores, la que la habr&iacute;a tratado de ``caprichosa y mal criada al expresarle Azul su deseo de vivir con su padre, violando la normativa establecida por el art.12 de la CDN y los arts. 639 y 706 del CCyC.</p>
<p>Solicita la revocaci&oacute;n del fallo.</p>
<p>III. La demandada contesta el traslado de la fundamentaci&oacute;n del recurso a fs. 275 y vta., pidiendo su rechazo.</p>
<p>IV. La Asesora de Menores dictamina a fs. 280/281 y fs. 291, por el rechazo del recurso.</p>
<p>V. A fs.288 se mantiene audiencia en esta alzada, en la que Azul es escuchada por los magistrados y por la Asesora de Menores e Incapaces.</p>
<p>VI. De la lectura de la resoluci&oacute;n recurrida surge que la magistrada actuante la fund&oacute; argumentando que Azul fue escuchada en la audiencia impugnada tanto por ella como por la Asesora de Menores, y por el CAI a trav&eacute;s de las pericias que le realizaran-, como as&iacute; tambi&eacute;n en otras oportunidades anteriores, lo que no implica que deba resolverse conforme a sus deseos.</p>
<p>En relaci&oacute;n al hecho de que el Dr. Carrizo, patrocinante de Fern&aacute;ndez, no ingresara a la audiencia, expresa que fue a sugerencia de la Asesora de Menores y que no se opuso.</p>
<p>En cuanto a que no se le permiti&oacute; al actor agregar sus dichos al acta, la magistrada refiere que el nulidicente no se&ntilde;ala en concreto qu&eacute; es lo que quiso agregar.</p>
<p>Por otra parte, la juez a quo sostiene que el incidentante no esboz&oacute; cu&aacute;l era el inter&eacute;s jur&iacute;dico que justificara la nulidad del acto procesal impugnado, requisito fundamental para que la misma prospere.</p>
<p>Agrega que en lo sustancial nada se modific&oacute; con lo resuelto.</p>
<p>VII. La doctrina ha dicho que la nulidad procesal es procedente s&oacute;lo cuando existe desajuste entre el acto procesal y las normas establecidas en el c&oacute;digo para su cumplimiento, de manera tal que se ha incurrido en un error ``in procedendo.&nbsp;</p>
<p>Queda limitado el campo de actuaci&oacute;n de las nulidades procesales s&oacute;lo al caso de violaci&oacute;n de reglas procesales, cuando ha existido una transgresi&oacute;n a las formas y solemnidades prescriptas por la ley que garantizan el debido proceso. (Guarino Arias, Aldo, C&oacute;digo Procesal Civil de Mendoza comentado, Tomo II, pag.260).</p>
<p>Este criterio ha sido aceptado por la jurisprudencia, que sostiene que el error in procedendo, inejecuci&oacute;n de la ley, es el que da lugar a plantear el incidente de nulidad. Por el contrario el error in judicando, err&oacute;nea declaraci&oacute;n de la ley, autoriza al afectado por &eacute;l, a corregirlo por los diversos recursos que autoriza el r&eacute;gimen procesal Civil y Comercial (Tercera C&aacute;mara Civil de Apelaciones, Primera Circunscripci&oacute;n Judicial, LA 71-419).</p>
<p>En orden a los requisitos sustanciales para la procedencia de la nulidad deben concurrir la temporalidad de la articulaci&oacute;n, la legitimaci&oacute;n del impugnante, el inter&eacute;s jur&iacute;dico que le asiste y el vicio en el acto atacado.</p>
<p>El incidentante de nulidad debe acreditar cu&aacute;l es el inter&eacute;s jur&iacute;dico en virtud del cual esgrime la nulidad en tanto las formas procesales no constituyen un fin en s&iacute; mismas, sino que son tan s&oacute;lo los instrumentos de que se vale el legislador para asegurar la defensa en juicio de las personas y de los derechos. El proceso no es una "misa jur&iacute;dica" ajena a sus actuales necesidades; las nulidades no tienen por finalidad satisfacer pruritos formales, sino enmendar perjuicios efectivos. (Berizonce, Roberto, La nulidad en el proceso, p.82).- Los actos procesales est&aacute;n afectados de nulidad cuando carecen de alg&uacute;n requisito que les impide lograr su finalidad. Debe tratarse de una irregularidad grave y trascendente, que viole el derecho constitucional reconocido de la defensa en juicio. (Maurino, Alberto, Nulidades procesales, p.42). La t&eacute;lesis de las nulidades procesales apunta al aseguramiento de la garant&iacute;a constitucional de la defensa en juicio. Al respecto dec&iacute;a Couture que aqu&eacute;llas no tienen por finalidad satisfacer pruritos formales sino enmendar los perjuicios efectivos que pudieran surgir de la desviaci&oacute;n de los m&eacute;todos de debate, cada vez que esta suponga una restricci&oacute;n de las garant&iacute;as a que tienen derecho los litigantes. (Couture, Eduardo, Fundamentos del Derecho Procesal Civil, Depalma, Bs. As, 1987, pag. 175).</p>
<p>En esta materia es un axioma aquello de que no hay nulidad sin perjuicio ("pas de nullit&eacute; sans grief"). El incidentante tiene la carga de expresar y probar el perjuicio sufrido, de ello surgir&aacute; el inter&eacute;s jur&iacute;dico del que se vio lesionado. Y no se trata de cualquier inter&eacute;s jur&iacute;dico, sino de aqu&eacute;l que nace concretamente de la afectaci&oacute;n del derecho constitucional de defensa en juicio.- Y tal indefensi&oacute;n, ocasionada por el acto cuyo vicio se pretende enmendar debe ser concreta, efectiva y no meramente abstracta o te&oacute;rica. (Roselti, Graciela Susana, Recurso de Reposici&oacute;n y Nulidad, en E.D., t. 160, p&aacute;g. 150/20151).</p>
<p>Si no se precisa el perjuicio sufrido como consecuencia de la vulneraci&oacute;n del derecho de defensa en juicio del nulidicente, es dable presumir que las presuntas actuaciones irregulares no generan da&ntilde;o alguno (Gozaini, Osvaldo Alfredo, Derecho Procesal Civil, Ediar, Bs. As., 1992, T. I, Vol 2, p&aacute;g. 868/19869).</p>
<p>Para la procedencia de la nulidad es imprescindible la existencia del inter&eacute;s leg&iacute;timo derivado de un perjuicio concreto en el derecho de defensa (Primera C&aacute;mara Civil de Apelaciones, Primera Circunscripci&oacute;n Judicial, ``Porr&aacute;s, Ram&oacute;n N. c/Rosa Lima Dur&aacute;n p/Desalojo , RFC Repertorio General 1992, pag.345)&nbsp;</p>
<p>"No basta para que la nulidad sea procedente la existencia del vicio formal y la ineficacia del acto, pues a&uacute;n d&aacute;ndose este presupuesto en sus dos aspectos, podr&iacute;a resultar un dispendio de actividad declararla o una inmoralidad. As&iacute; si la omisi&oacute;n o el acto defectuoso o ineficaz, no perjudica a los litigantes que no obstante ello han ejercitado sus facultades procesales o no lo han hecho porque no ten&iacute;an defensa para oponer o nada que decir u observar en el caso"(Podetti, Tratado de los actos procesales, p&aacute;g. 488; S.C.J., L.S. 154, fs. 478, 119-78).</p>
<p>Por consiguiente, no cualquier defecto formal puede provocar una nulidad, sino s&oacute;lo aquel que por su incidencia en el &iacute;ter procesal, impida el fin perseguido por la norma violada, alterando alguna de las manifestaciones del derecho de defensa ser o&iacute;do, probar, recurrir, etc. - (principio de trascendencia).&nbsp;</p>
<p>Los requisitos exigidos por el art. 94 del C.P.C., se&ntilde;alados ut supra, deben concurrir simult&aacute;neamente para que la nulidad pueda ser declarada.</p>
<p>VIII.1. En primer lugar, y en atenci&oacute;n a lo dispuesto por el art. 141 inc. II del C.P.C.C.yT. , corresponde tratar el planteo de nulidad efectuado por la parte recurrente a fs. 270 vta. y 272.</p>
<p>El recurso de nulidad se encuentra &iacute;nsito en el recurso de apelaci&oacute;n en tanto no tiene autonom&iacute;a en nuestro sistema adjetivo y queda absorbido por la apelaci&oacute;n.</p>
<p>La nulidad procesal es la ineficacia del acto por defecto de sus elementos esenciales, que le impiden cumplir con sus fines, siendo su objeto y fin el resguardo de una garant&iacute;a constitucional, lo que permite limitar estrictamente las nulidades a los casos de indefensi&oacute;n y aseverar que no existen nulidades absolutas porque todas son convalidables. Estos conceptos con aplicables al recurso de nulidad (Podetti Ramiro, Tratado de los Recursos, p&aacute;g. 241, Bs. As. 1958).</p>
<p>La jurisprudencia ha se&ntilde;alado que la procedencia del recurso de nulidad posee car&aacute;cter excepcional y debe ser de interpretaci&oacute;n estricta (CNCiv. Com. Fed. Sala II, 25/196/1998, LL l998-E-471; CCivCom. Rosario, Sala IV, l6/194/1999, RepLL, 200-2170,n&deg; 25 y LLLit., 2000-534; CCivComLab. Venado Tuerto, 4/194/1997, LL l999-B-819). La nulidad de la sentencia debe ser interpretada con criterio restrictivo y declararse s&oacute;lo cuando los hipot&eacute;ticos vicios no puedan subsanarse al momento de considerar el recurso de apelaci&oacute;n (CNCiv.Com.Fed. Sala III, 12/199/1996, LL l997-B-804). Como consecuencia de la absorci&oacute;n del recurso de nulidad por el de apelaci&oacute;n, si el agravio puede ser reparado por el tribunal de segunda instancia corresponde modificar el pronunciamiento antes de decretar su nulidad (CNCiv., Sala J, 15/197/1998, LL l998-F-636).</p>
<p>El recurso de nulidad comprende los agravios ocasionados por defectos en el procedimiento no convalidados o en la sentencia.</p>
<p>Los defectos en la sentencia abarcan los vicios de forma y los de contenido. Los vicios intr&iacute;nsecos en principio no dan lugar a una declaraci&oacute;n de nulidad, debiendo aplicarse un criterio restrictivo y limitarse su procedencia exclusivamente a los casos en que el vicio no puede ser subsanado mediante la apelaci&oacute;n. Ello ocurre, por ejemplo, cuando existe d&eacute;ficit en la constituci&oacute;n del tribunal (juez incompetente), ausencia total de fundamentos, violaci&oacute;n de lo establecido en el art. 1101 del C.C., falta de firma, etc&eacute;tera. En los defectos de contenido Podetti incluye los supuestos de omisiones, las extralimitaciones o decisiones que exceden el litigio y los vicios o err&oacute;nea calificaci&oacute;n de las cuestiones litigiosas o del derecho aplicable y la falta de concordancia entre los fundamentos y la parte dispositiva. Todos afectan la justicia del pronunciamiento y considera que, en principio, resulta natural que se omita la invalidaci&oacute;n, debiendo restituirse la justicia mediante la revocaci&oacute;n o modificaci&oacute;n del pronunciamiento defectuoso. Las omisiones pueden ser de pronunciamiento, de fundamentaci&oacute;n o de consideraci&oacute;n de hechos o citas legales. Las omisiones de pronunciamiento s&oacute;lo justifican la nulidad cuando son graves; las de fundamentaci&oacute;n s&oacute;lo dan lugar a la nulidad cuando son totales y las de consideraci&oacute;n de hechos o pruebas deben ser subsanadas mediante la apelaci&oacute;n. Las extralimitaciones del decisorio pueden derivar del tratamiento de cuestiones no planteadas, de cuestiones planteadas extempor&aacute;neamente y de cuestiones planteadas, pero en menor extensi&oacute;n. En los dos primeros casos debe declararse la nulidad de la resoluci&oacute;n dictada y en el restante corregirse el defecto mediante la apelaci&oacute;n. En el &uacute;ltimo supuesto de defectos de contenido, s&oacute;lo procede la nulidad cuando existe cambio o err&oacute;nea calificaci&oacute;n de las cuestiones litigiosas, pues evidentemente el pronunciamiento versa sobre una cuesti&oacute;n ajena a la litis y por ende, es extra petita. Los supuestos de falta de concordancia entre los fundamentos y la parte resolutiva deben ser subsanados mediante la interposici&oacute;n del pertinente recurso de aclaratoria y si no se corrigen, deben ser enmendadas mediante el pertinente recurso de apelaci&oacute;n (Expte.: 31975 - GARCIA MARIA GABRIANA c/VILLEGAS JUAN OSVALDO Y OTS. P/ EJECUCION ACELERADA.Fecha: 02/2010/2009 - TERCERA C&aacute;MARA CIVIL - PRIMERA CIRCUNSCRIPCI&oacute;N, LS124 067; Expte.: 4375 - CONSORCIO EDIFICIO COINPRO I - LE DONNE, RIGOBERTO PASCUAL EJEC. CAMBIARIA, 02/2008/2000, QUINTA C&aacute;MARA CIVIL - PRIMERA CIRCUNSCRIPCION, LS014 464).</p>
<p>No constituyen materia del recurso de nulidad, los agravios que hacen a la cuesti&oacute;n de fondo debatida, como son los relativos a la err&oacute;nea aplicaci&oacute;n del derecho o valoraci&oacute;n de pruebas, en tanto pueden ser revisadas y comprendidas en la apelaci&oacute;n.</p>
<p>Lino Palacios se&ntilde;ala que, el objeto del Recurso de Nulidad, no consiste en obtener la revisi&oacute;n de un pronunciamiento judicial que se estime injusto -error in iudicando- sino en lograr la rescisi&oacute;n o invalidaci&oacute;n de una sentencia por haberse dictado sin sujeci&oacute;n a los requisitos de lugar, tiempo y forma prescriptos por la ley (conf. Palacios, Lino, ``Manual de Derecho Procesal Civil``, 6 ed. 1986 T&deg;II, p&aacute;g. 95 / 96 , ap. b).</p>
<p>En el caso el apelante solicita la declaraci&oacute;n de nulidad de la resoluci&oacute;n apelada por cuanto, aduce, la misma carece de fundamentaci&oacute;n.</p>
<p>Esta C&aacute;mara tiene dicho, con voto preopinante de la Dra. Politino (Expte N&ordm; 1171/198/2F-190/2010, caratulados "DALMASSO LORENA MARIANA C/SALATTINO JAVIER ANDRES P/TENENCIA) que para que proceda la declaraci&oacute;n de nulidad de la sentencia se requiere una irregularidad manifiesta y grave, que en materia de falta de fundamentaci&oacute;n implica la ausencia total de fundamentos, porque la fundamentaci&oacute;n insuficiente es reparable por la v&iacute;a de la apelaci&oacute;n.</p>
<p>De la lectura de la resoluci&oacute;n en crisis se advierte que la misma se encuentra fundada en derecho y en las circunstancias de hecho que all&iacute; se mencionan y m&aacute;s all&aacute; de lo que luego se merit&uacute;e al analizar la procedencia de los agravios esgrimido.&nbsp;</p>
<p>Reiteramos, para que sea procedente la declaraci&oacute;n de nulidad de la sentencia la falta de fundamentaci&oacute;n debe ser absoluta, en tanto que el supuesto vicio apuntado, puede ser reparado a trav&eacute;s del recurso de apelaci&oacute;n (QUINTA CAMARA CIVIL, Expte. 151.757/2012482 ``Mart&iacute;nez Sierra Lilia Sonia c/Quiroga Cristian Emilio p/ d. y p. , 8/2006/2010).</p>
<p>VIII.2. Pasando analizar los agravios expresados, adelantamos que el recurso en trato resulta parcialmente procedente.&nbsp;</p>
<p>Desde ya advertimos que s&oacute;lo nos centraremos en lo que hace a los posibles vicios in procedendo, ya que todo lo referido a lo resuelto en s&iacute; mismo, por estar referido a los errores in iudicando, son ajenos al incidente de nulidad, debiendo el interesado canalizar la queja sobre tales aspectos por la v&iacute;a de los remedios impugnativos predispuesto por la ley de rito a tal fin (recurso de reposici&oacute;n, recurso de apelaci&oacute;n, etc.).</p>
<p>Igualmente no dejamos de notar que siendo lo cuestionado, lo resuelto en relaci&oacute;n a al cuidado personal de Azul, el quejoso deber&iacute;a haber deducido recurso de apelaci&oacute;n, el que comprende el recurso de nulidad por vicios en el procedimiento o en la sentencia (art. 133 IV del C.P.C.).</p>
<p>No obstante ello, dado que la apelada no ha cuestionado la v&iacute;a incidental utilizada; que por lo confuso del alcance y finalidad de lo dispuesto, al haberse integrado al final de dicha audiencia (fs.219) pudo el actor pensar que no se trataba de la resoluci&oacute;n de fondo; teniendo en cuenta la naturaleza de los derechos en pugna y a fin de no incurrir en un excesivo rigor formal, trataremos el recurso tal como ha sido planteado.</p>
<p>Desde esta perspectiva, de la lectura de las actas de la audiencias llevadas a cabo a fs.218 y vta. y fs.219 y vta., el d&iacute;a 7 de octubre de 2016, se desprende que en las mismas participaron: la Juez; la Asesora de Menores; ambos progenitores y la Lic. Vidalen su calidad de terapeuta de Azul. En la primera audiencia es escuchada Azul a solas por la Juez y por la Asesora de Menores, haciendo constar los dichos de la ni&ntilde;a y los de la magistrada y la Asesora. Luego se retira la menor e ingresa al despacho la Lic. Vidal, quien informa sobre el estado de la paciente y la evoluci&oacute;n del tratamiento.</p>
<p>En la segunda acta, se deja constancia de lo conversado con ambos progenitores por la Juez y la Asesora en relaci&oacute;n a la situaci&oacute;n de Azul en funci&oacute;n del r&eacute;gimen de cuidados personales. Al t&eacute;rmino de dicho di&aacute;logo, se hace pasar al Dr. Carrizo a quien se lo impone de lo all&iacute; hablado y frente al pedido del profesional de un cuarto intermedio para intentar un acuerdo entre las partes, el que es rechazado por la juez aduciendo c&uacute;mulo de audiencias y que ya hay una programada para el d&iacute;a 27/2012/2016 a fin de evaluar la adaptaci&oacute;n y el resultado de las terapias indicadas, acto seguido resuelve sobre el fondo de la acci&oacute;n deducida de cambio de tenencia, sobre alimentos y dispone una serie de medidas conexas.</p>
<p>Resulta a todas luces evidente que si la juez le imprimi&oacute; a la pretensi&oacute;n de cambio de tenencia cuidado personal- la v&iacute;a incidental (cf. decreto de fs.54), ha violado el procedimiento predispuesto por los arts. 92 y 93 del C.P.C., aplicables por reenv&iacute;o de la Ley N&ordm; 6.354, toda vez que debi&oacute; llamar autos para resolver y reci&eacute;n cuando dicho decreto estuviera firme, dictar resoluci&oacute;n debidamente fundada (art. 93 inc. V del C.P.C.).</p>
<p>Por el contrario, la juez en forma sorpresiva en un acto que no fue dispuesto para tal fin (fs.217), sino solo para escuchar a las partes y a los profesionales tratantes, y al que las partes deb&iacute;an concurrir con sus letrados patrocinantes, al final resuelve sobre el fondo, sin la adecuada participaci&oacute;n del abogado del actor, en forma confusa porque no se sabe si lo decidido en cuanto al r&eacute;gimen de cuidado personal de Azul es provisorio, intertanto se cumplen las dem&aacute;s medidas dispuestas y se lleva a cabo la audiencia all&iacute; fijada, o si es definitivo.</p>
<p>Tampoco surge con claridad que en la audiencia celebrada a fs.199 y vta., que es a la que aparentemente se refiere la juez para disponer lo resuelto, se haya acordado y homologado tal sistema de cuidado personal, sino m&aacute;s bien la organizaci&oacute;n provisoria de los cuidados de Azul, lo que se deja sujeto a revisi&oacute;n.</p>
<p>En la resoluci&oacute;n impugnada, la juez expresa sobre este aspecto que en realidad resolvi&oacute; lo que ya se ven&iacute;a cumpliendo conforme a dichos de Azul en la audiencia de fs. 218, es decir que viv&iacute;a una semana con cada padre.</p>
<p>Lo que no advierte la magistrada es que, a tal situaci&oacute;n f&aacute;ctica, repetimos, no homologada como acuerdo de partes respecto a la pretensi&oacute;n inicial esgrimida por Fern&aacute;ndez, no puede otorgarse los efectos legales que le atribuye la misma y menos en un acto procesal que no es el dispuesto para tal fin y en el que se han violado los requisitos exigidos por el art.90 del C.P.C. en sus incs. 2, 3, 4 y 8 para su validez como acto jurisdiccional por el que se dirime el conflicto, asistiendo raz&oacute;n al apelante en que el mismo no se encuentra debidamente fundado y por lo tanto es nulo.</p>
<p>En el caso, existiendo abundante prueba rendida sobre lo que ha sido objeto del litigio, la juez al resolver como lo hizo al final de una audiencia sin un adecuado an&aacute;lisis y ponderaci&oacute;n del material probatorio existente, ha dejado a lo resuelto hu&eacute;rfano de todo fundamento legal.</p>
<p>Desde esta perspectiva el inter&eacute;s jur&iacute;dico en la nulidad pedida, en este aspecto que venimos analizando, resulta obvio pues representa una grave afectaci&oacute;n del derecho de defensa del actor ya que, ante tal desajuste procesal, ni siquiera podr&iacute;a exig&iacute;rsele que apelara pues, como lo hemos hecho notar, no puede saberse qu&eacute; efectos y alcance le atribuy&oacute; la propia juez a lo decidido, si provisorio o definitivo, si s&oacute;lo pretend&iacute;a mantener el status quo existente a esa fecha o resolver la pretensi&oacute;n.&nbsp;</p>
<p>En lo que hace a la escucha de Azul y conforme surge del acta de fs. 218 y vta. y de lo manifestado por ella en la audiencia celebrada en la C&aacute;mara a fs.288, no se advierte ning&uacute;n vicio procesal, m&aacute;s all&aacute; de la valoraci&oacute;n que de sus dichos quepa hacer al momento de resolver sobre el fondo.&nbsp;</p>
<p>Respecto de que no se asentaron todas las afirmaciones de las partes vertidas en la audiencia en rigor no se trata de un vicio procesal sino que deber&iacute;a haberse interpuesto la redarguci&oacute;n de falsedad en atenci&oacute;n a lo normado por el art. 296 inc. a) del C&oacute;d. Civ.</p>
<p>No consideramos que se deban anular otros actos procesales posteriores al impugnado como lo solicita el apelante en raz&oacute;n que, luego de interpuesto el incidente de nulidad, no se han realizado actor procesales entroncados con el proceso principal que lo afecten.</p>
<p>Por ende, el recurso en trato debe ser admitido en forma parcial, dejando sin efecto lo resuelto en los dispositivos I y IV del acta obrante a fs.219 y vta.</p>
<p>IX. Las costas de esta alzada corresponde imponerlas en el orden causado (arts.35 y 36 del C.P.C.C.yT.).&nbsp;</p>
<p>Por lo que el Tribunal,&nbsp;</p>
<p>RESUELVE:</p>
<p>I. Hacer lugar al recurso de apelaci&oacute;n interpuesto 244 por el actor, contra la resoluci&oacute;n reca&iacute;da a fs. 236/237vta., la que se revoca en todas sus partes, quedando redactada de la siguiente forma: ``RESUELVO: I. Hacer lugar en forma parcial al incidente de nulidad articulado a fs. 221/224vta. y, en consecuencia, revocar parcialmente lo resuelto a fs. 219 vta., quedando sin efecto ni valor alguno los dispositivos I y IV, manteniendo vigencia en lo dem&aacute;s, debiendo cumplirse con lo all&iacute; ordenado y continuar la causa seg&uacute;n su estado. II. Imponer las costas en el orden causado. III. Diferir la regulaci&oacute;n de honorarios hasta que se fijen los correspondientes a la acci&oacute;n principal (art.14 y cc. Ley N&ordm; 3.641)&hellip; .</p>
<p>II. Imponer las costas de alzada en el orden causado.</p>
<p>III. Diferir la regulaci&oacute;n de honorarios de segunda instancia hasta tanto se regulen los de la primera instancia (art., 15 y cc.de la Ley N&ordm; 3641).</p>
<p>NOTIF&Iacute;QUESE Y BAJEN.</p>
<p>CONSTANCIA:</p>
<p>La presente resoluci&oacute;n no es suscripta por la Dra. Estela In&eacute;s Politino por encontrarse en uso de licencia (art. 141 del C.P.C.C.yT.). Mendoza, 30 de julio de 2018.</p>
<p>Germ&aacute;n Ferrer - Carla Zanichelli - Mar&iacute;a C. Agbo&nbsp;</p>

</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
//var ide = '<?php //echo $edi; ?>';
//alert(ide);
/*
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

*/
</script>

</body>
</html>
