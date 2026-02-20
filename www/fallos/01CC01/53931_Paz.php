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
<title>Paz Arce</title>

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
	<div class="expediente">PAZ, ARCE D. C/ ESTADO DE LA PROVINCIA DE MENDOZA</div>
	<div class="fecha">06/08/2018</div>
	<div class="tribunal">PRIMERA C&Aacute;MARA EN LO CIVIL - Mendoza </div>
		
	<div id="ediOrigen">
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><span class="rojo">IJ Editores</span></a> - <span class="cita rojo">Cita: IJ-DXXXIX-147</span></p>
			<p><label>Voces: </label>
Instrumentos P&uacute;blicos - Redarguci&oacute;n de Falsedad - Responsabilidad del Estado</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<ol><li> Corresponde confirmar la sentencia que rechaz&oacute; la demanda contra la Provincia de Mendoza, por privar de libertad al imputado y luego sobreseerlo, en el marco de una denuncia por el delito de abuso sexual, en tanto que no debe responder la parte demandada por el da&ntilde;o causado en el ejercicio de su actividad l&iacute;cita, m&aacute;xime cuando la Provincia cuenta con la Ley N&ordm; 8968 que regula la Responsabilidad del Estado, la cual indica expresamente en su art. 11 que los da&ntilde;os causados por la actividad judicial leg&iacute;tima del Estado no generan derecho a indemnizaci&oacute;n. </li>
 <li> Corresponde declarar la falsedad de un determinado instrumento p&uacute;blico, aun en ausencia de una impugnaci&oacute;n concreta, si existe prueba id&oacute;nea y confiable que justifique, con certeza meridiana, esa falsedad.<br>&nbsp;<br></li>
</ol>
			
		  </div>
		</div>
		
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

<div id="texto" class="datos">
	<p style="text-align:center;">&nbsp;<br><b><u>C&aacute;mara en lo Civil, Comercial, Minas, de Paz y Tributaria de Mendoza - C&aacute;mara Primera</u></b></p>
<p style="text-align:right;"> Mendoza, 6 de Agosto de 2018.-&nbsp;</p>
<br>
<p> En la Ciudad de Mendoza, a seis d&iacute;as de agosto de dos mil dieciocho, reunidas en la Sala de Acuerdo las Juezas de C&aacute;mara Silvina Miquel y Alejandra Orbelli trajeron a deliberar para resolver en definitiva los autos N&ordm; 27.876/1953.931, caratulados &ldquo;PAZ ARCE, DIEGO c/ESTADO DE LA PROVINCIA DE MENDOZA P/ D. Y P.&rdquo;, originarios del Segundo Juzgado Civil de la Cuarta Circunscripci&oacute;n Judicial de Mendoza, venidos a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto por la actora a fs. 312, contra la sentencia de fs. 305/309 Practicado el sorteo de ley, queda establecido el siguiente orden de estudio: Miquel, Isuani, Orbelli.</p>
 <p> En cumplimiento de lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 141 del C.P.C., se plantean las siguientes cuestiones a resolver.</p>
 <p> Primera cuesti&oacute;n: &iquest;Es justa la sentencia apelada? En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
 <p> Segunda cuesti&oacute;n: costas.</p>
 <p> Sobre la primera cuesti&oacute;n propuesta la Sra. Jueza de C&aacute;mara Silvina Miquel dijo:</p>
 <p> I.- En primera instancia se rechaz&oacute; la demanda incoada por el Sr. Paz Arce, Diego Alberto, contra el Gobierno de la Provincia de Mendoza. Se impuso costas y se regul&oacute; honorarios.</p>
 <p> En su sentencia, la se&ntilde;ora jueza que previno analiz&oacute; las constancias del expediente penal N&deg; 49500, incorporado AEV. Tuvo en cuenta, especialmente, la denuncia por el delito de abuso sexual, realizada por el Sr. Ulises Daniel Tejada Arce, asistido por su progenitor y la constancia policial redactada a fs. 02/2003 de dichos autos. Valor&oacute; los antecedentes penales del Sr. Paz Arce, en especial su ingreso y egreso del complejo penitenciario San Felipe, detenido desde el 02/2010/2012 hasta el 04/2001/2013, en virtud del expediente Nro. 47.246/2, por el delito de robo agravado. Observ&oacute;, adem&aacute;s, la denegatoria a la excarcelaci&oacute;n del Sr. Paz Arce, expedida por la Fiscal de Instrucci&oacute;n y el auto resolutorio del Juez de Instrucci&oacute;n que rechaz&oacute; el pedido de excarcelaci&oacute;n por no encuadrar en ninguna de las pre-visiones del art. 317 y s&iacute; en las del art. 318 inc. 3 del CPP Ley N&ordm; 1908. Merit&oacute; que a fs. 115 declar&oacute; el Dr. Chembela, del Cuerpo M&eacute;dico Forense y constat&oacute; las lesiones sufridas por la v&iacute;ctima por el abuso sexual.</p>
 <p> Refiri&oacute; que, mientras el actor estuvo detenido, se le extrajo sangre para determinar si exist&iacute;a coincidencia con relaci&oacute;n a los preservativos hallados cerca del lugar del hecho; que la pericia realizada de ADN expresa: &ldquo;no presenta identidad con los perfiles gen&eacute;ticos obtenidos a partir de las muestras extra&iacute;das&hellip;&rdquo;; y que, en virtud de ello, a fs. 131/20133, el Juez de Instrucci&oacute;n dict&oacute; la Falta de M&eacute;rito, ordenando la inmediata libertad del accionante.&nbsp;</p>
 <p> Remarc&oacute; que, tras el informe del Laboratorio de Gen&eacute;tica Forense de fs. 126/20130, de fecha 07/2006/2013, que &ldquo;prima facie&rdquo; desvincul&oacute; al Sr. Paz Arce del hecho delictivo, se dict&oacute; oportunamente, con fecha 19/2006/2013, el auto de falta de m&eacute;rito.&nbsp;</p>
 <p> Manifest&oacute; la sentenciadora que del an&aacute;lisis del expediente penal surge la existencia del delito de abuso sexual con acceso carnal con la intervenci&oacute;n de tres personas denunciado por la v&iacute;ctima y ponder&oacute; que se constataron en la causa indicios suficientes para sospechar de la actuaci&oacute;n del Sr. Paz Arce en el hecho delictivo. Adujo que en el proceso penal se respetaron los plazos procesales vigentes en su &eacute;poca, permaneciendo privado de la libertad el actor por aproximadamente tres meses y recuperando la misma cuando se dict&oacute; la falta de m&eacute;rito, en virtud de los resultados de la prueba pericial de ADN.</p>
 <p> &nbsp;Expres&oacute; que, siguiendo las conclusiones del precedente de la SCJ &ldquo;Blas G&oacute;mez&rdquo;, surge que en el caso no hubo funcionamiento irregular del servicio de justicia, error judicial en la detenci&oacute;n del actor ni tampoco dilaci&oacute;n indebida en el proceso.</p>
 <p> , En virtud de lo expuesto, consider&oacute; que no debe responder la parte demandada por el da&ntilde;o causado en el ejercicio de su actividad l&iacute;cita, al privar de la libertad al Sr. Diego Alberto Paz Arce, luego sobrese&iacute;do. En abono, trajo a colaci&oacute;n que, recientemente, nuestra provincia cuenta con la Ley Nro. 8968 que regula la Responsabilidad del Estado, la cual &ndash;aclar&oacute;- si bien no resulta aplicable al caso, indica expresamente en su art. 11 que &ldquo;los da&ntilde;os causados por la actividad judicial leg&iacute;tima del Estado no generan derecho a indemnizaci&oacute;n&rdquo;, zanjando las controversias suscitadas en el mundo jur&iacute;dico en torno a este tema, para los casos que a futuro puedan presentarse.</p>
 <p> II.- A fs. 326/328 la actora expresa agravios, solicitando que se revoque la sentencia dictada en primera instancia.</p>
 <p> Se queja porque el fallo resuelve el caso s&oacute;lo por los dichos de la demandada, sin ning&uacute;n tipo de fundamento ni producci&oacute;n de prueba tendiente a desvirtuarlo. Expresa que el relato realizado por su parte en autos se basa exclusivamente en lo consignado en el expediente penal n&deg; 49.400. Precisa que de esos obrados y constancias de autos surge que los hechos se produjeron de la siguiente manera: 1) El d&iacute;a 17/2004/2013 (acta de aprehensi&oacute;n, fs. 08 de estos autos, fs. 06 del expediente penal), el actor, Sr. Paz Arce, ya se encontraba a las 01:35 AM en la Comisar&iacute;a N &deg;15 del Dpto. de Tunuy&aacute;n; 2) El 18/2004/2013, a las 03:45 am, el Sr. Tejada fue hallado en la v&iacute;a p&uacute;blica por personal policial, que procedi&oacute; a realizar una identificaci&oacute;n de rutina, manifestando en ese momento el Sr. Tejada que hab&iacute;a sido v&iacute;ctima de un supuesto ab sexual perpetrado por un grupo de personas; 3) A las 04:40 AM de la madrugada del d&iacute;a 18/2004/2013, se procedi&oacute; a tomar denuncia formal en la sede de la Comisar&iacute;a N&deg; 15 al Sr. Te-jada. De la misma surge que el delito de abuso lo hab&iacute;a cometido un grupo de tres personas, una de ellas era un tal Heber Gerrero o Ever Guerrero, un tal Enrique y un tercer ciudadano desconocido, del cual s&oacute;lo se aport&oacute; algunos datos de la vestimenta. Seg&uacute;n la denuncia realizada por el Sr. Tejada, eran las 23 PM del d&iacute;a 17/2004/2013 cuando se encontraba en la plaza departamental con el grupo que, supuestamente momentos despu&eacute;s, lo agredi&oacute; sexualmente.</p>
 <p> Subraya que la descripci&oacute;n previa demuestra que el abuso sexual relatado por la v&iacute;ctima se cometi&oacute; el d&iacute;a 17/2004/2.013, a las 23:00 horas aproximadamente, y que el actor se encontraba en el calabozo casi un d&iacute;a antes de ese hecho. A&ntilde;ade que lo mismo puede predicarse del momento en el cual el personal policial tom&oacute; conocimiento del hecho, a las 03:45 am del 18/2004/2.013. Se&ntilde;ala que la demandada alega un error material en el acta de aprehensi&oacute;n, haciendo el relato de los hechos con otros horarios diferentes. Advierte que son constantes las contradicciones cronol&oacute;gicas en la contestaci&oacute;n de demanda y remarca la ausencia de pruebas tendientes a demostrar el error material alegado en el expediente penal, en tanto no se ofreci&oacute; prueba testimonial del personal policial interviniente, ni se justific&oacute; sus dichos.</p>
 <p> Destaca que Ulises Tejada, seg&uacute;n fs. 51 del AEV, padece de psicosis e ingiere medi-camentos no identificados por el denunciante ni por su t&iacute;o materno que lo acompa&ntilde;&oacute; en ese momento. Entiende que de esto deriva que el relato del presunto delito puede haber sido muy distinto de lo que el Sr. Tejada manifest&oacute; a fs. 01 del A.E.V. y a fs. 03 de estos autos.</p>
 <p> Indica que tampoco surge del informe realizado por el M&eacute;dico del Cuerpo M&eacute;dico Fo-rense si las lesiones que presentaba el Sr. Tejada eran recientes o podr&iacute;an haberse producido con anterioridad, ni tampoco si eran producto de abuso sexual o de alg&uacute;n hecho voluntario. Remarca que el resultado del examen de ADN de los detenidos realizado posteriormente fue negativo y que el Sr. Tejada nunca individualiz&oacute; al Sr. Paz Arce como uno de los posibles atacantes. Como conclusi&oacute;n alega que el reclamo realizado por la actora se justifica por la evidencia de que la imputaci&oacute;n y posterior procesamiento fueron completamente ilegales, da-da la imposibilidad material de la comisi&oacute;n del delito.</p>
 <p> Bajo el t&iacute;tulo &ldquo;Rubros Reclamados&rdquo;, menciona que el rubro &ldquo;da&ntilde;o a la persona&rdquo; se re-clama por $ 10.000, pero fue imposible de justipreciar a causa de las falencias propias del Po-der Judicial. Explica que en el primer sorteo sali&oacute; sorteado el Dr. Linares y &eacute;ste no acept&oacute; la tarea; luego de solicitar nuevo sorteo, el Juzgado inform&oacute; que no existen peritos inscritos en tal especialidad; que a tal fin se realiz&oacute; una audiencia para que las partes ofrecieran perito, qued&oacute; sorteado en primer lugar el C.M.F., que actualmente cobra un monto por hacer las pericias encomendadas; que en segundo lugar qued&oacute; el Dr. Prada, que por comunicaci&oacute;n telef&oacute;nica hab&iacute;a expresado su voluntad de no realizar la pericia; que en el escrito de fs. 266 su parte renunci&oacute; a dicha prueba, y se puso de manifiesto que el actor no posee los fondos necesarios para hacerle frente al gasto en cuesti&oacute;n, ni los del viaje a Mendoza.</p>
 <p> Agrega que, reclama por da&ntilde;o moral la suma de $80.000, derivada del hecho de tener que soportar el accionante m&aacute;s de tres meses de prisi&oacute;n impuesta de manera ilegal, derivado de un procesamiento por un delito grav&iacute;simo, hasta su sobreseimiento tard&iacute;o.</p>
 <p> III.- A fs. 337/345 la demandada contesta la expresi&oacute;n de agravios, solicitando el re-chazo de la apelaci&oacute;n interpuesta por las razones que expone y a las que remito en m&eacute;rito a la brevedad. A fs. 347 hace lo propio la Fiscal&iacute;a de Estado.</p>
 <p> IV.- La soluci&oacute;n.</p>
 <p> IV. a. Solicitud de deserci&oacute;n.</p>
 <p> El pedido de deserci&oacute;n que formulan las recurridas no puede tener andamiaje, dado que, de modo m&iacute;nimo, pero suficiente, la queja satisface los presupuestos necesarios para provocar su abordaje (arts. 137, inc. III, CPCCT). Dicho lo anterior, propiciar&eacute; la confirmaci&oacute;n del decisorio apelado, porque considero que el mismo es justo, conforme constancias de marras y las razones que en lo sucesivo desarrollar&eacute;.</p>
 <p> IV. b. Derecho aplicable.</p>
 <p> Con anterioridad he rese&ntilde;ado los lineamientos jurisprudenciales que imperan en materia de responsabilidad del Estado por da&ntilde;os sufridos por personas que son detenidas por el sistema judi-cial, a la luz del C&oacute;d. Civ. derogado. Por ello, remitir&eacute; a los precedentes en los que de tal modo me he pronunciado, en el convencimiento de que todos los par&aacute;metros all&iacute; sentados son aplicables al caso, dada la localizaci&oacute;n temporal de los hechos en debate (art. 7, CCCN. V&eacute;anse, entre otros, de este Cuerpo: 10/2012/2015, autos Nro. 111.011/1944.057, &ldquo;Zuleta, H&eacute;ctor Dar&iacute;o y otros. c/Gobierno de la Provincia de Mendoza&rdquo; y 06/2011/2017, autos N&ordm; 150.474/1951.590, caratulados: &ldquo;Arg&uuml;ello, Ed-gardo Salvador c/Gobierno de la Provincia de Mendoza p/cobro de pesos&rdquo;).</p>
 <p> Sin perjuicio de lo expuesto, me interesa en especial establecer que este Cuerpo ha adherido a la jurisprudencia que sent&oacute; en la causa &ldquo;Anagua&rdquo; el M&aacute;ximo tribunal provincial, estableciendo que, en casos de este tipo, la reparaci&oacute;n corresponde si se constata el &ldquo;error judicial&rdquo;, pero, tambi&eacute;n, si se prueba una falta en el servicio, concepto que es m&aacute;s amplio que el primero (CC1, 16/2008/2016, autos N&ordm; 103.025/1951.621, caratulados: &ldquo;G&oacute;mez Ojeda, Carlos c/Provincia de Mendoza p/ d. y p.&rdquo;). Explic&oacute; en aquel caso el sentenciador que: &ldquo;&hellip; el vicio o defecto de actuaci&oacute;n no necesariamente debe provenir del pronunciamiento jurisdiccional y, consecuente-mente, no requiere la anulaci&oacute;n de actos del proceso para tornar viable la reparaci&oacute;n del da&ntilde;o. La autoridad de la cosa juzgada no se ve afectada cuando la responsabilidad se atribuye por una falta de la naturaleza se&ntilde;alada.&rdquo;. Seguido de ello, afirm&oacute; el Sr. Ministro preopinante, con cita de doctrina, que: &ldquo;A diferencia de lo que ocurre con el error judicial, el funcionamiento irregular no requiere un pronunciamiento previo sobre el error y no surge necesariamente del desempe&ntilde;o de los jueces y magistrados, sino que incluye tambi&eacute;n al de los funcionarios y empleados y otros auxiliares de la justicia que, individualmente o en conjunto concurren a la defectuosa prestaci&oacute;n del servicio&rdquo;.</p>
 <p> Con posterioridad al fallo &ldquo;Anagua&rdquo; se dict&oacute; sentencia en la causa que denominar&eacute; &ldquo;Blas G&oacute;mez&rdquo;, a la que refiri&oacute; puntualmente la juzgadora de la instancia previa. All&iacute;, la Suprema Corte hizo valer su jurisprudencia anterior y, en particular, asever&oacute; que: &ldquo;&hellip;El dictado de la prisi&oacute;n preventiva configura una facultad judicial sometida a pautas abiertas y, consecuentemente, si en abstracto, la decisi&oacute;n judicial encuadra en las previsiones legales, la ulterior declaraci&oacute;n de inocencia, per-se, es insuficiente para disponer la reparaci&oacute;n de los da&ntilde;os causados; sin embargo, esa indemnizaci&oacute;n es viable, adem&aacute;s de los supuestos legal o constitucionalmente previstos en forma expresa, en otros fundados en principios generales de rango constitucional; esos casos son: (a) la dilaci&oacute;n indebida de los procedimientos; (b) la arbitrariedad manifiesta del auto de procesamiento seguida de la ulterior absoluci&oacute;n o sobreseimiento del imputado; (c) La prisi&oacute;n preventiva obedece a prueba ileg&iacute;timamente obtenida por la polic&iacute;a&rdquo;.</p>
 <p> Todas estas pautas son, como anticip&eacute;, de estricta aplicaci&oacute;n al caso, en el que el actor cuestiona aspectos que tienen que ver, b&aacute;sicamente, con dos de las tres alternativas previstas por la jurisprudencia citada. En efecto, el pretensor controvierte sobre lo actuado en el proce-dimiento penal, reputando ileg&iacute;tima la actuaci&oacute;n judicial, pero, tambi&eacute;n, alegando que fue de-tenido, sin ning&uacute;n tipo de explicaci&oacute;n, cuando todav&iacute;a los hechos investigados no hab&iacute;an sido, tan siquiera, denunciados. Sobre todas estas cuestiones ampliar&eacute; en el cap&iacute;tulo siguiente.</p>
 <p> IV. c. Los hechos.</p>
 <p> Es verdad que el Acta de Denuncia que obra a fojas 1 del expediente penal lleva fecha 18 de abril de 2013 y fue labrada a las 04.40 hs., mientras que, el Acta que luce a fojas 6 del mimo cuerpo, indica que el Sr. Paz Arce fue aprehendido el 17 de abril de 2013, siendo la 01:35 hs.</p>
 <p> Es necesario tener en cuenta, sin embargo, que en el primer caso &ndash; acta de denuncia- el denunciante relat&oacute; que, el d&iacute;a 17 de abril de 2013, siendo la hora 23 aproximadamente, se en-contraba en la plaza departamental de Tunuy&aacute;n, junto con su amigo Heber Guerrero y otros amigos, de los que no pudo recordar el nombre, pero s&iacute; el modo en que los mismos vest&iacute;an, por lo que brind&oacute;, al respecto, una descripci&oacute;n. Expuso el mismo sujeto que, en esas circunstancias, en un momento dado y a modo de chiste, sus acompa&ntilde;antes lo arrojaron a la fuente, en donde se moj&oacute;. A&ntilde;adi&oacute; que, pasadas unas horas, &eacute;l y sus compa&ntilde;eros salieron caminando por calle Pueyred&oacute;n hacia el Este; dijo tambi&eacute;n que, al llegar cerca de la Municipalidad de Tunuy&aacute;n, en un lugar que exactamente no pudo recordar, una de esas personas- que portaba ropa negra y ten&iacute;a un pa&ntilde;uelo en el cuello- le propin&oacute; un golpe de pu&ntilde;o en el rostro, seguido de lo cual todos los que estaban con el agresor le sacaron la ropa y lo tomaron a la fuerza, abus&aacute;ndo-lo sexualmente y penetr&aacute;ndolo por el ano, bajo amenaza de muerte. Explic&oacute; que, con posterioridad, sus atacantes salieron corriendo y lo dejaron tirado en el suelo, tras lo cual &eacute;l se visti&oacute; y comenz&oacute; a caminar en un estado nervioso, en el que fue encontrado por el personal de un m&oacute;vil policial que lo entrevist&oacute; y al que dio cuenta de lo sucedido, siendo luego trasladado a sede policial.</p>
 <p> A fojas 2/3 del mismo expediente penal, seguido de la denuncia que formul&oacute; el ciudadano Ulises Daniel Tejada Arce a la que previamente hice menci&oacute;n, se agreg&oacute; el Acta de Procedimiento labrada el 18 de abril de 2013, a la hora 04:20. All&iacute; se dej&oacute; constancia de la nove-dad consistente en que, en ese mismo d&iacute;a, siendo aproximadamente las 03:45 hs., la movilidad 2346, a cargo del Cabo 1 PP Daniel G&oacute;mez, conducido por el Auxiliar PP Ricardo Lorga y bajo la custodia de la Auxliliar Romina Trivi&ntilde;o, pertenecientes a la Unidad Especial de Patru-llaje de Tunuy&aacute;n, mientras patrullaba por calle Lisandro de la Torre, al llega a calle Echeverr&iacute;a observ&oacute; a un joven que circulaba a pie por la vereda con direcci&oacute;n al Norte y que, al notar la presencia policial, se detuvo en la esquina. En el acta se consign&oacute; que ese joven portaba un bolso de gran tama&ntilde;o, por lo que el personal policial decidi&oacute; pararlo para identificarlo, dado la hora; as&iacute; se hicieron las cosas, resultando ser la persona Ulises Daniel Tejada Arce. Se a&ntilde;adi&oacute; que, cuando el ciudadano fue palpado, se constat&oacute; que ten&iacute;a su ropa mojada y, al consult&aacute;rsele los motivos, manifest&oacute; que se encontraba en la plaza departamental con un grupo de j&oacute;venes y, en un momento dado, los mismos lo invitaron hasta la zona de la municipalidad, adonde le convidar&iacute;an droga para consumir. Explic&oacute; el interrogado- seg&uacute;n la versi&oacute;n consignada en el mismo instrumento- que &eacute;l s&oacute;lo conoc&iacute;a a uno de esos j&oacute;venes- Heber Guerrero- y que &eacute;ste, junto con otros dos que no conoc&iacute;a, lo habr&iacute;an abusado sexualmente, en inmediaciones de la Municipalidad, en una obra en construcci&oacute;n cuya ubicaci&oacute;n indic&oacute;.</p>
 <p> El acta de procedimiento de la que vengo hablando consigna tambi&eacute;n que, en ese momento, el personal policial interviniente procedi&oacute; a comunicar la novedad al Centro Estrat&eacute;gico Operacional Valle de Uco, solicitando que se constituyera el Coordinador operativo correspondiente, quien, enterado de la novedad, orden&oacute; que se tomaran las medidas de rigor, consult&aacute;ndole a la v&iacute;ctima si podr&iacute;a indicar el lugar exacto donde hab&iacute;a sido abusado. Confirmado que eso era posible, el m&oacute;vil se desplaz&oacute; al lugar del hecho, solicitando la presencia de personal de Polic&iacute;a Cient&iacute;fica, dada la posible presencia de indicios en el lugar. Seguido de ello, seg&uacute;n consta en el mismo instrumento, la v&iacute;ctima fue trasladada a la dependencia policial, a fin de que se tomara nota de la denuncia correspondiente y fuera la persona asistida por m&eacute;dico y personal id&oacute;neo, lo que ocurri&oacute;, en presencia del progenitor de Ulises Daniel Tejada.</p>
 <p> Consta a continuaci&oacute;n que, cuando Polic&iacute;a Cient&iacute;fica arrib&oacute; al lugar de los hechos, a las 04:10 hs., se tomaron medidas destinadas a la preservaci&oacute;n del escenario, dejando una con-signa hasta horas de la ma&ntilde;ana. No obstante, se dej&oacute; sentado que, en el sitio en el que la v&iacute;ctima manifest&oacute; haber sido sometida, se logr&oacute; &ldquo;levantar un sobre pl&aacute;stico de color blanco el que donde vienen los preservativos&rdquo; (sic) y, tambi&eacute;n, se tom&oacute; fotos del lugar.</p>
 <p> En el mismo instrumento se asent&oacute; seguidamente que el Superior en turno se constituy&oacute; en el lugar de los hechos y se comunic&oacute; telef&oacute;nicamente con el Titular del Primer Juzgado de Instrucci&oacute;n, Doctor Balmer, quien dio las directivas a seguir. Asimismo, se tom&oacute; nota de que el Oficial Ayudante PP David Cortez, de Cuerpos Especiales Valle de Uco, se encontraba en patrullaje en la movilidad 2471 en inmediaciones de la plaza departamental, entre las 00:00 y 00:30 horas aproximadamente, cuando observ&oacute; a Heber Guerrero en compa&ntilde;&iacute;a de tres sujetos y dej&oacute; constancia de que, siendo la 01:15 hs. aproximadamente, el m&oacute;vil 2592, a cargo del Sargento Ayudante Parator Javier, estaba identificando a tres ciudadanos, en calle Francisco Delgado. Se aclar&oacute; que la zona es conflictiva- entre otras circunstancias-, que los ciudadanos estaban un tanto nerviosos y que el Oficial Cortez encontr&oacute; una bolsa de nylon, que en su interior conten&iacute;a tres preservativos, por lo que solicit&oacute; personal de Polic&iacute;a Cient&iacute;fica, que procedi&oacute; a levantar el material encontrado. A continuaci&oacute;n, el Oficial Cortez reconoci&oacute; en el lugar a dos de los tres sujetos que momentos antes hab&iacute;a observado junto a Guerrero, en las inmediaciones de la plaza departamental, trasladando a los mayores de edad a la dependencia policial. Acto seguido, consta que se procedi&oacute; a efectuar una inspecci&oacute;n ocular del sitio, que arroj&oacute; el resultado que en el acta tambi&eacute;n se asent&oacute;, entre otras cuestiones sobre las que no viene al caso profundizar.</p>
 <p> La descripci&oacute;n que hasta aqu&iacute; efectuado acerca de los hechos fijados en el acta de fojas 2/3 constituye la base sobre la que construyo mi convicci&oacute;n relativa a que, tanto desde el punto de vista f&aacute;ctico como jur&iacute;dico, resulta insostenible la afirmaci&oacute;n del actor, relativa a que &eacute;l fue detenido m&aacute;s de cinco horas antes de que la polic&iacute;a tomara conocimiento del hecho delictivo que tuvo presuntivamente por v&iacute;ctima a Ulises Daniel Tejada Arce, as&iacute; como que, esa priva-ci&oacute;n, se relaciona con las mismas circunstancias.</p>
 <p> Desde el punto de vista jur&iacute;dico, acepto que la querella o incidente de falsedad son, en principio, los carriles id&oacute;neos e indispensables para impugnar por falta de autenticidad un ins-trumento p&uacute;blico del tipo de los que previamente he considerado. Esto es as&iacute;, porque la ley presume la autenticidad del instrumento considerado en s&iacute; mismo y, por ello, la parte que lo esgrime est&aacute; relevada de probar su autenticidad, en aspectos del tenor de los que en autos se han puesto en tela de juicio. Rige en lo pertinente el art. 993 del C&oacute;d. Civ., que reza que: &ldquo;El instrumento p&uacute;blico hace plena fe hasta que sea arg&uuml;ido de falso, por acci&oacute;n civil o criminal, de la existencia material de los hechos, que el oficial p&uacute;blico hubiese anunciado como cumplidos por &eacute;l mismo, o que hayan pasado en su presencia&rdquo; y, precisamente, son ejemplos de hechos que el oficial p&uacute;blico ha realizado por &eacute;l mismo el lugar y fecha de otorga-miento del acto (RIVERA, Julio C., Instituciones de Derecho Civil, Abeledo Perrot, Buenos Aires, 1993, T. II., p&aacute;ginas 672/1973; art. 7 CCCN).&nbsp;</p>
 <p> Ahora bien, puede suceder que, aunque no se haya planteado la impugnaci&oacute;n por las v&iacute;as correspondientes, exista prueba id&oacute;nea y confiable que justifique, con certeza meridiana, la falsedad de un determinado instrumento. Eso es, a mi juicio, lo que acontece en autos, en t&eacute;rminos que me inclinan a hacer regir la doctrina que sostiene que, en casos de este tipo, el magistrado no puede hacer caso omiso a lo que los hechos dicen por s&iacute; mismos, teniendo por cierta una realidad que, a todas luces, es falsa (BORDA, Guillermo, Tratado de Derecho Ci-vil- Parte General, actualizado por Guillermo J. Borda, La Ley, Buenos Aires, 2008, Tomo II, p&aacute;gina 202).</p>
 <p> Los hechos hablan, de por s&iacute;, acerca de la cronolog&iacute;a que el actor sujeta a debate. Por ello, y porque obran en estos obrados dos instrumentos p&uacute;blicos que, cotejados en su conjunto, revelan que uno de ellos contiene una falsedad- o error, al menos- en cuanto a la fecha, no cabe m&aacute;s que reconocer veracidad a uno de esos instrumentos y negar que la tiene, en este aspecto puntual, el otro.</p>
 <p> Definido que el cotejo conjunto de los dos instrumentos p&uacute;blicos sobre los que me he detenido confirma que la fecha de la aprehensi&oacute;n fue, efectivamente, el d&iacute;a 18 de abril y no el d&iacute;a 17, como se consign&oacute; en el acta de fojas 6 del A.E.V., la segunda cuesti&oacute;n a dilucidar ata&ntilde;e a las razones por las que se produjo dicha aprehensi&oacute;n. En tal sentido, el relato obrante en el instrumento inserto a fojas 2/3 del expediente penal coincide con la menci&oacute;n que se hizo en el Acta de Aprehensi&oacute;n, en la que consta que la medida se tom&oacute; &ldquo;en averiguaci&oacute;n&rdquo;, conforme lo dispuesto por el art. 11 inc. 3 de la Ley N&ordm; 6722. Esa norma dice textualmente: &ldquo;&hellip; El personal policial podr&aacute; limitar la libertad de las personas &uacute;nicamente en los siguientes casos:&hellip;3 &ndash; Cuando fuere necesario conocer la identidad y antecedentes de una persona, en raz&oacute;n de conductas, circunstancias, conocimientos previos o actitudes que razonablemente induzcan a sospechar que ha cometido un delito o est&aacute; a punto de hacerlo, que se trata de un pr&oacute;fugo de la Justicia o representa un peligro real para otros y se negare a informar sobre su identidad o a responder a otros requerimientos sobre sus circunstancias personales. Tales privaciones de libertad deber&aacute;n ser notificadas inmediatamente a la autoridad judicial competente y durar&aacute;n el tiempo estrictamente necesario, el que no podr&aacute; exceder el t&eacute;rmino de doce (12) horas. Finalizado este plazo, en todos los casos la persona detenida deber&aacute; ser puesta en libertad o, cuando correspondiere, a disposici&oacute;n de la autoridad judicial competente&rdquo;.</p>
 <p> En la l&iacute;nea de estas consideraciones es claro para m&iacute; que Paz Arce no fue aprehendido por la denuncia de Ulises Daniel Tejada Arce, sino por otras razones, que surgen del acta de fojas 2/3 del expediente penal y, tambi&eacute;n, del instrumento que obra a fojas 6 de los mismos obrados. Fue despu&eacute;s, cuando el actor se encontraba ya aprehendido, que los hechos se desencadenaron de tal modo que el mismo debi&oacute; someterse a la acci&oacute;n de la justicia, por encontrarse presuntamente vinculado con el delito que habr&iacute;a tenido por v&iacute;ctima a Tejada Arce.</p>
 <p> A su turno preciso que, la privaci&oacute;n de la libertad a la que fue sometido el accionante, se prolong&oacute; desde su aprehensi&oacute;n &ndash; 18/2004/2013- hasta que se dict&oacute; la Falta de M&eacute;rito y se notific&oacute; la resoluci&oacute;n correspondiente, el 19 de junio de 2013 (fs. 131/35). As&iacute; las cosas y m&aacute;s all&aacute; de lo que desde el punto de vista subjetivo pudiera haber implicado ese lapso para quien permaneci&oacute; privado de la libertad, tengo para m&iacute; que, objetivamente, el elemento temporal no revela en la especie ninguna situaci&oacute;n irrazonable, en funci&oacute;n de los hechos sometidos a investigaci&oacute;n y constancias de la causa penal.&nbsp;</p>
 <p> Seguido de lo anterior destaco que no est&aacute; cuestionada- al menos no lo est&aacute; de manera categ&oacute;rica y certera- la calificaci&oacute;n del delito que hizo el juez penal. El apelante alega- adem&aacute;s de las cuestiones que conciernen a la aprehensi&oacute;n ya abordadas- que medi&oacute; error judicial, y que &eacute;ste queda en evidencia porque la actuaci&oacute;n del magistrado penal aparece objetivamente en pugna &ldquo;con los hechos comprobados en la causa, con el derecho, la equidad&rdquo; o bien con lo que resulta de &ldquo;confrontar la soluci&oacute;n adoptada con la que correspond&iacute;a de consuno la valoraci&oacute;n de la prueba y ponderaci&oacute;n de las normas puntualmente aplicables&rdquo; (sic).</p>
 <p> M&aacute;s all&aacute; de lo ampulosas que resultan estas palabras, todo indica que las objeciones del quejoso trasuntan una mera discrepancia de su parte con el criterio judicial que infundi&oacute; las actuaciones penales y que no motiv&oacute;, en su momento, cuestionamiento alguno por las v&iacute;as procesales pertinentes. Decir, por otro lado, que Ulises Tejada es una persona con problemas ps&iacute;quicos y que por ello su relato pudo tener fisuras, o bien aseverar que el informe del Cuerpo M&eacute;dico Forense no aport&oacute; datos relevantes relativos a los hechos investigados, no indica, de por s&iacute;, error judicial generador de perjuicio indemnizable. Tampoco puede sustentarse la procedencia de la demanda en el resultado &ndash; sobreseimiento dictado de manera sucesiva a la falta de m&eacute;rito- que tuvo la causa instruida en contra del accionante siendo que, insisto, la instrucci&oacute;n se ajust&oacute; a los datos de los que tuvo conocimiento el magistrado en la etapa inicial, a to-dos los cuales, de un modo u otro, ya he referido (caracter&iacute;sticas de la vestimenta que portaba Paz Arce al ser aprehendido, descripci&oacute;n formulada por la presunta v&iacute;ctima acerca de las personas intervinientes en la agresi&oacute;n, indicios colectados en el lugar de los hechos por el personal policial, etc.). Como lo hizo la se&ntilde;ora jueza de la instancia previa, destaco, por &uacute;ltimo, que, cuando el informe del Laboratorio de Gen&eacute;tica Forense arroj&oacute; prueba que &ldquo;prima facie&rdquo; des-vincul&oacute; al actor del hecho investigado, el juez dict&oacute;, a la brevedad, la Falta de M&eacute;rito y dispuso su liberaci&oacute;n.</p>
 <p> IV. d. Conclusi&oacute;n.</p>
 <p> Considero, como derivaci&oacute;n de lo expuesto, que no est&aacute; probado que la detenci&oacute;n haya obedecido en el caso a un obrar ileg&iacute;timo, ni que hayan tenido esas caracter&iacute;sticas la imputaci&oacute;n al actor del delito o sus agravantes - abuso sexual doblemente agravado por acceso carnal, con la intervenci&oacute;n de tres personas y la participaci&oacute;n de menores de edad- conforme los elementos de juicio que tuvo disponibles el magistrado penal cuando adopt&oacute; cada una de las decisiones que estaba legalmente facultado a adoptar. Tampoco surge acreditada de la causa una falta de servicio que pueda dar lugar a una reparaci&oacute;n en favor de la pretensa v&iacute;ctima. Por ello, al concluir ratifico que mi voto, con respecto a la primera cuesti&oacute;n, es afirmativo.</p>
 <p> &nbsp;As&iacute; voto.</p>
 <p> La Jueza de C&aacute;mara Alejandra Orbelli adhiere, por sus fundamentos, al voto que ante-cede.</p>
 <p> Sobre la segunda cuesti&oacute;n propuesta la Sra. Jueza de C&aacute;mara Silvina Miquel di-jo:</p>
 <p> Las costas de alzada deben imponerse a la vencida (art. 36 CPCCT).</p>
 <p> As&iacute; voto.</p>
 <p> La Jueza de C&aacute;mara Alejandra Orbelli adhiere, por sus fundamentos, al voto que ante-cede.</p>
 <p> Con lo que se dio por concluido el presente acuerdo dict&aacute;ndose sentencia, la que en su parte resolutiva dice as&iacute;:</p>

 <p> SENTENCIA:</p>
 <p> Mendoza, 6 de agosto de 2018.</p>
 <p> Y VISTOS: lo que resulta del acuerdo precedente, el Tribunal RESUELVE:</p>
 <p> I. No hacer lugar al recurso de apelaci&oacute;n interpuesto por el actor contra la sentencia de fojas 305/2009, que, por ende, se confirma.</p>
 <p> II. Imponer las costas a la apelante vencida.&nbsp;</p>
 <p> III. Regular los honorarios profesionales de los abogados Mart&iacute;n Quiroga Nancla-res, Marcela Berrios y Leonel Liebermann, en las sumas respectivas de pesos dos mil quinientos ($ 2.500), dos mil quinientos ($ 2.500) y tres mil quinientos veintiocho ($ 3.528) (Art. 13, 15, Ley N&ordm; 3.641) NOTIF&Iacute;QUESE. BAJEN.</p>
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
