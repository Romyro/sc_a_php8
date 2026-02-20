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
<title>D., E. L.</title>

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
	<div class="expediente">D., E. L. c/ Megamatorista ZF SA s/ Despido s/ Recurso Extraordinario Provincial</div>
	<div class="fecha">16/10/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><span class="rojo">Lejister.com  </span></a> - <span class="cita rojo">Cita: 	IJ-DXLIII-858 </span></p>
			<p><label>Voces: </label>
Comisiones M&eacute;dicas - Despido con Justa Causa</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<ol>
				  <li>Corresponde declarar justificado el despido directo de la trabajadora provocado ante la divergencia de diagn&oacute;sticos entre el m&eacute;dico tratante de la misma y el de la empresa, en tanto esta &uacute;ltima convoc&oacute; a una junta m&eacute;dica ante la Subsecretar&iacute;a de Trabajo y Seguridad Social, quien determin&oacute; que la actora estaba en condiciones de reintegrarse al trabajo a sus tareas habituales, y sin embargo no lo hizo, por lo que el despido dispuesto no resulta sino la aplicaci&oacute;n de la sanci&oacute;n m&aacute;s grave de la que puede disponer el empleador frente a los incumplimientos en que incurren sus trabajadores..</li>
			  </ol>
                <p>&nbsp;</p>
			
		  </div>
	  </div>				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
	<p style="text-align:center"><b><u>Suprema Corte de Justicia de Mendoza - Sala II</u></b></p> 
<p style="text-align:right;"> Mendoza, 16 de Octubre de 2018.-&nbsp;</p>
<p>Causa n&deg; 13-03709976-1/201 &ndash; &ldquo;D. E. L. en J: 153122 "D. E. L.   c/Megamatorista ZF S.A p/ despido" p/ recurso extraordinario provincial&rdquo;   &ndash; SUPREMA CORTE DE JUSTICIA DE MENDOZA - SALA SEGUNDA - 16/2010/2018&nbsp;</p>
<p>En Mendoza, al 16 de octubre de 2018, reunida la Sala Segunda de la   Excelent&iacute;sima Suprema Corte de Justicia en acuerdo ordinario, tom&oacute; en   consideraci&oacute;n para dictar sentencia definitiva la causa N&deg;   13-03709976-1/201, caratulada: &ldquo;D E LEN J: 153.122 &ldquo;D E L   c/MEGAMAYORISTA ZF S.A P/ DESPIDO&rdquo; P/ RECURSO EXTRAORDINARIO   PROVINCIAL&rdquo;.</p>
<p>De conformidad con lo decretado a fs. 51, qued&oacute; establecido el   siguiente orden de votaci&oacute;n en la causa para el tratamiento de las   cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal : primero:   Dr. MARIO DANIEL ADARO, segundo: Dr. JOS&Eacute; V. VALERIO, y tercero: Dr.   OMAR ALEJANDRO PALERMO.</p>
<p>ANTECEDENTES:</p>
<p>A fs. 12/27, se presenta E L D, por intermedio de su apoderado e   interpone recurso extraordinario provincial contra la sentencia dictada a   fs. 129 y sgtes., de los autos N&deg; 153.022 caratulados &ldquo;D, E L   c/Megamayorista ZF S.A. p/Despido&rdquo;, originarios de la Excma. C&aacute;mara   Tercera del Trabajo de la Primera Circunscripci&oacute;n Judicial.</p>
<p>A fs. 33 se admiti&oacute; el recurso interpuesto, se orden&oacute; la suspensi&oacute;n de   los procedimientos en la causa principal, y se corri&oacute; traslado a la   contraria, quien contest&oacute; a fs. 38/1943, a trav&eacute;s de su apoderado.</p>
<p>A fs. 47/1948, obra dictamen del Procurador General quien aconseja el   rechazo del recurso extraordinario provincial interpuesto.</p>
<p>A fs. 51 se llam&oacute; al Acuerdo para sentencia y se dej&oacute; constancia del   orden de estudio de la causa por parte de los Se&ntilde;ores Ministros del   Tribunal.</p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de   la Provincia, esta Sala se plantea las siguientes cuestiones a   resolver:</p>
<p>P R I M E R A: &iquest;Es procedente el recurso interpuesto?</p>
<p>S E G U N D A: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>T E R C E R A: Pronunciamiento sobre costas.</p>
<p>SOBRE LA PRIMERA CUESTION EL DR. MARIO DANIEL ADARO, dijo:</p>
<p>I. La sentencia de C&aacute;mara rechaz&oacute; la demanda interpuesta por la actora   contra la demandada en concepto de rubros indemnizatorios y multas, como   consecuencia del despido directo dispuesto por el empleador.&nbsp;</p>
<p>Para as&iacute; decidir, el sentenciante &ndash;en lo que aqu&iacute; interesa- argument&oacute;:</p>
<p>1. El despido directo provocado por la accionada luci&oacute; justificado.   Ante la divergencia de diagn&oacute;sticos entre el m&eacute;dico tratante de la   trabajadora y el de la empresa, esta &uacute;ltima convoc&oacute; a una junta m&eacute;dica   ante la Subsecretar&iacute;a de Trabajo y Seguridad Social, quien determin&oacute; que   estaba en condiciones de reintegrarse al trabajo a sus tareas   habituales. Emplazada a ello, la actora sigui&oacute; insistiendo en lo   prescripto por su galeno particular, y desconoci&oacute; el resultado emitido   por el m&eacute;dico oficial.</p>
<p>2. Las costas las impuso a cargo de la actora por resultar vencida en el juicio.</p>
<p>II. Contra dicha decisi&oacute;n, E L D interpone recurso extraordinario provincial.</p>
<p>1. Funda el mismo en lo dispuesto por el inc. c) d) e) y g) del art.   145 del C.P.C.C. y T., denuncia arbitrariedad en la sentencia al haber   violentado el principio de congruencia, resuelto extra petita, e   interpretado err&oacute;neamente una norma legal.</p>
<p>2. Sostiene que la resoluci&oacute;n se evidencia como incongruente porque la   demandada no despidi&oacute; a la actora por abandono de trabajo en los   t&eacute;rminos del art. 244 de la Ley de Contrato de Trabajo (en adelante LCT)   sino por incumplimiento de prestar su d&eacute;bito laboral conforme el art.   242 de la LCT.</p>
<p>a. Indica que en el motivo del distracto, expresamente, la accionada   manifest&oacute; que el mismo se configuraba ante las ausencias injustificadas   de nueve d&iacute;as posteriores a la notificaci&oacute;n del dictamen que ordenaba su   reincorporaci&oacute;n. Argumento que fue sostenido al contestar demanda.</p>
<p>b. Considera que la sentencia se presenta como extra petita, al   resolver sobre cuestiones no planteadas, en tanto sostiene que la   accionada vari&oacute; la causa del despido, frente al emplazamiento cursado a   presentarse a trabajar.</p>
<p>c. Por &uacute;ltimo, cuestiona la validez del dictamen emitido por la junta   m&eacute;dica de la Subsecretar&iacute;a de Trabajo, al sostener su incompetencia para   el caso de divergencia de diagn&oacute;sticos entre las partes.</p>
<p>III. Anticipo que, si mi voto es compartido por mis distinguidos   colegas de Sala, el recurso extraordinario provincial interpuesto ser&aacute;   rechazado.</p>
<p>1. A los fines de un mejor entendimiento del caso, realizar&eacute; una breve s&iacute;ntesis de las circunstancias f&aacute;cticas del mismo.</p>
<p>La actora ingres&oacute; a trabajar para la demandada como vendedora en   febrero de 2002 y refiri&oacute; haber recibido del empleador maltratos y   hostigamiento, lo que le ocasion&oacute; angustia, ansiedad e   hipersensibilidad. La psic&oacute;loga Lorena Hern&aacute;ndez le diagnostic&oacute; estr&eacute;s   en fecha 6/2012/2012 prescribi&eacute;ndole licencia, y la psiquiatra, Dra.   Guirao, diagnostic&oacute; s&iacute;ndrome depresivo ansioso indicando tambi&eacute;n   licencia, las que se fueron renovando en el tiempo, aproximadamente un   a&ntilde;o y finalmente emplaz&oacute; a su empleadora a fin de que articulara las   medidas urgentes para que cesaran los malos tratos, bajo apercibimiento   de considerarse injuriada y despedida. Misiva &eacute;sta que fue rechazada por   la accionada. Continu&oacute; de licencia y la empleadora -en ejercicio del   derecho de control m&eacute;dico- le notific&oacute; que deb&iacute;a concurrir al   consultorio del Dr. Kotlik, m&eacute;dico psiquiatra, el d&iacute;a 27/2012/2012.   Concurri&oacute; al consultorio m&eacute;dico y se someti&oacute; a la evaluaci&oacute;n del   psiquiatra de la empresa accionada, pero continu&oacute; presentando   certificados m&eacute;dicos extendiendo la licencia. La empleadora le comunic&oacute;   su disenso con la posici&oacute;n de la psiquiatra, considerando que la   patolog&iacute;a no le imped&iacute;a trabajar, raz&oacute;n por la cual solicit&oacute; junta   m&eacute;dica en la Subsecretar&iacute;a de Trabajo y Seguridad Social, a la que   concurri&oacute; donde se le diagnostic&oacute; que pod&iacute;a volver a reinsertarse en el   trabajo a sus tareas habituales, motivo por el cual la emplaz&oacute; para que   se presentara a trabajar, bajo apercibimiento de aplicar sanciones o   considerar abandono de trabajo en virtud del dictamen de la junta m&eacute;dica   del 15/195/2013. Ante su falta de reintegro a sus tareas, hizo efectivo   el apercibimiento por abandono.</p>
<p>2. La recurrente se agravia porque el Tribunal consider&oacute; justificado el   despido por abandono dispuesto por su empleadora, en franca violaci&oacute;n a   su derecho de defensa.</p>
<p>3. Cabe recordar que la apreciaci&oacute;n del material probatorio, la   valoraci&oacute;n de la conducta asumida por las partes en la fase previa a la   rescisi&oacute;n del v&iacute;nculo contractual, como lo atinente acerca de la   existencia o la entidad de la injuria en las causales invocadas que   justifiquen la extinci&oacute;n de dicho v&iacute;nculo, constituyen materias   reservadas a los jueces de grado. Las conclusiones que en ejercicio de   dichas atribuciones &eacute;stos formulen no son revisables en la instancia   extraordinaria, salvo que se acredite la existencia de una absurda   apreciaci&oacute;n de los hechos y las pruebas de la causa, o que se demuestre   que la valoraci&oacute;n de la injuria invocada fue efectuada por el juzgador   sin la prudencia que la ley exige (art. 242, LCT) (LS 303-488, 242-291;   101-20; 410-36, 417-190, 422-7, 424-117, 428-169, 430-1, 430-196,   434-242).</p>
<p>4. Por lo tanto, analizar&eacute; si dicha situaci&oacute;n de excepci&oacute;n se visualiza o no en el sub lite.&nbsp;</p>
<p>a. En lo que resulta de inter&eacute;s, y concerniente a la extinci&oacute;n de la   relaci&oacute;n laboral, tras evaluar los elementos de prueba obrantes en la   causa (telegramas, dictamen de junta m&eacute;dica y certificados m&eacute;dicos),   juzg&oacute; justificado el despido dispuesto por la empleadora ante la   incomparecencia de la trabajadora a su lugar de trabajo &ndash;y habiendo sido   emplazada a ello- como consecuencia del dictamen de junta m&eacute;dica de la   Subsecretar&iacute;a de Trabajo y Seguridad Social ante la divergencia de   diagn&oacute;sticos entre el m&eacute;dico de la empresa y el galeno tratante de la   actora.</p>
<p>b. Para as&iacute; resolver, consider&oacute; que la demandada emplaz&oacute; a la actora a   presentarse a trabajar conforme el dictamen de la junta m&eacute;dica del   15/2005/2013, bajo apercibimiento de sanciones y/o de considerar   abandono de trabajo, y luego le notific&oacute; el despido al desconocer el   resultado de la junta m&eacute;dica, lo que evidenci&oacute; su voluntad de no cumplir   con lo resuelto por la junta m&eacute;dica y la existencia del animus   abdicativo que exige el art. 244 de la LCT para configurar el abandono.</p>
<p>c. En consecuencia, determin&oacute; que la extinci&oacute;n del v&iacute;nculo y que   tuviera como hecho puntual que la actora no acataba lo resuelto por la   junta m&eacute;dica de la Subsecretar&iacute;a de Trabajo y Seguridad Social,   evidenci&oacute; su animus de abandonar el trabajo en los t&eacute;rminos del art. 244   de la LCT.&nbsp;</p>
<p>5. Las conclusiones a las que arrib&oacute; el juzgador de origen en ejercicio   de sus facultades privativas, no logran ser descalificadas por el   recurso en examen.</p>
<p>a. Cabe destacar adem&aacute;s, la insuficiencia t&eacute;cnica en que incurre el   recurrente al omitir formular una cr&iacute;tica concreta, directa y certera   para descalificar la conclusi&oacute;n central del sentenciante, quien   valorando la conducta de ambas partes, conforme el principio de buena   fe, consider&oacute; que la decisi&oacute;n de la accionada de dar por extinguida la   relaci&oacute;n de trabajo result&oacute; justificada.</p>
<p>b. En efecto, los reproches dirigidos a cuestionar este aspecto del   fallo se fundan &uacute;nicamente en opiniones o interpretaciones personales   discrepantes con las conclusiones del Tribunal de grado en orden a las   circunstancias que rodearon el despido, pretendiendo, a partir de esa   argumentaci&oacute;n, evidenciar que el a quo encuadr&oacute; err&oacute;neamente los hechos a   los fines de la subsunci&oacute;n de los mismos en la norma.</p>
<p>c. Esta Corte ha sostenido: &ldquo;... La ponderaci&oacute;n de los hechos o   pruebas, queda librada a la discrecionalidad y a la prudencia de los   jueces, por lo que trat&aacute;ndose de la apreciaci&oacute;n de situaciones de hechos   est&aacute;n sustra&iacute;das de los recursos extraordinarios, salvo el supuesto de   arbitrariedad.&rdquo; (&ldquo;Cura, Jos&eacute; c/Optica Degarbo SRL p/desp.&rdquo;, Sent. de   fecha 29 de abril de 2013, LS451-207)</p>
<p>Bajo tal perspectiva, el an&aacute;lisis que aborda el recurrente deja de lado   el contexto en el que fue examinado el comportamiento desplegado por   las partes previo a la ruptura, expresamente tomado en cuenta por el   juzgador.</p>
<p>d. Por otra parte, cabe destacar que el aspecto esencial del agravio   vinculado a la razonabilidad del juicio valorativo y la oposici&oacute;n al   criterio del tribunal de conocimiento, implica el ingreso en un &aacute;mbito   de exclusiva facultad discrecional reservada a los jueces de grado,   esgrimiendo fundamentos que traslucen un simple disenso con el   razonamiento judicial y sustentados en la apreciaci&oacute;n personal del   reprochante, lo que obsta a la procedibilidad del remedio articulado.</p>
<p>6. El recurrente entiende que la resoluci&oacute;n deviene incongruente por   haberse apartado del motivo por el que la accionada despidi&oacute; a la   trabajadora. En este sentido cabe recordar que el vicio de incongruencia   que abre el recurso extraordinario es el que produce violaci&oacute;n del   derecho de defensa en juicio, lo que no se patentiza en el presente caso   (LS 213-001, 217-114, 219-038, 223-451, 254-187, 364-157, 370-076,   389-125, 434-9).</p>
<p>a. En tal sentido, se ha dicho que existe incongruencia cuando la   sentencia resuelve asuntos no planteados o se pronuncia sobre cuestiones   no debatidas (L.S.233&ndash;318; L.S. 262-158); u omite tratar peticiones   realizadas (&ldquo;citra petita") conforme art. 77 CPL y jurisprudencia   concordante (LS 287-099, 290-206, 397-137, 404-68).</p>
<p>b. Aplicando estos principios al caso de autos, no observo que el a   quo, haya violentado el antedicho principio de congruencia y la defensa   en juicio, en atenci&oacute;n a las constancias de la causa.</p>
<p>c. Ello por cuanto recuerdo que en virtud del denominado principio   procesal iura novit curia - tal como lo ha dispuesto la CSJN- el   juzgador tiene la facultad y el deber de discurrir los conflictos   litigiosos y dirimirlos seg&uacute;n el derecho vigente- calificando   aut&oacute;nomamente la realidad f&aacute;ctica y subsumi&eacute;ndola en las normas   jur&iacute;dicas que la rigen con prescindencia de los fundamentos que hayan   enunciado las partes o del nombre que se le hubiera asignado a la acci&oacute;n   intentada (CSJN. 19-10-93 in re: &ldquo;Losada de Paoluci Mar&iacute;a c/Paolucci   Jose D.&rdquo;, C.S.J.N., "Paz de Go&ntilde;i Moreno, V. c/Go&ntilde;i, I", Sent. del   16/2012/1976).&nbsp;</p>
<p>Asimismo, de acuerdo con este principio, la aplicaci&oacute;n del derecho   corresponde al Juez con prescindencia del invocado por las partes y a&uacute;n   cuando &eacute;stas cometieran errores en su interpretaci&oacute;n. Ello constituye a   la par que una facultad, un deber del Juzgador.</p>
<p>d. Destaco adem&aacute;s que, m&aacute;s all&aacute; del acierto o error del juzgador en la   soluci&oacute;n adoptada, debe recordarse que la doctrina de arbitrariedad   -receptada por esta Suprema Corte- no tiene por objeto convertir a este   Tribunal en una segunda instancia ordinaria, ni corregir fallos   equivocados o que se reputen tales, seg&uacute;n la divergencia del apelante   con respecto a la inteligencia que los jueces de la causa asignen a la   circunstancia del juicio, aun cuando las normas que las rigen sean de   car&aacute;cter federal, en tanto el pronunciamiento recurrido no aparece   desprovisto de la fundamentaci&oacute;n indispensable para configurar un acto   judicial v&aacute;lido (conf. doctrina Fallos: 334:541, entre muchos).</p>
<p>e. Digo esto porque, a igual resultado que el sentenciante hubi&eacute;ramos   arribado de entender que la actora fue despedida por no presentarse a   trabajar ante el resultado del dictamen de la comisi&oacute;n m&eacute;dica de la   Subsecretar&iacute;a de Trabajo y Seguridad Social (en adelante SSTSS), en   tanto el emplazamiento previo cursado por su empleadora a tal fin,   conten&iacute;a bajo apercibimiento considerar tal situaci&oacute;n abandono de   trabajo o la aplicaci&oacute;n de sanciones ante su incumplimiento. En tal caso   el despido as&iacute; dispuesto no resulta sino la aplicaci&oacute;n de la sanci&oacute;n   m&aacute;s grave de la que puede disponer el empleador frente a los   incumplimientos en que incurran sus trabajadores.&nbsp;</p>
<p>7. Por &uacute;ltimo, en cuanto al cuestionamiento de la validez del dictamen   emitido por la junta m&eacute;dica de la SSTSS, concluyo que resulta una   cuesti&oacute;n nueva que el recurrente pretende introducir en esta etapa   extraordinaria y que no ha podido ser discutida en la etapa previa de   conocimiento. Considero que nunca integraron la litis principal,   precisamente por no haber sido invocados en el momento procesal   oportuno, habi&eacute;ndosele agotado la facultad de hacerlo en virtud del   principio de preclusi&oacute;n.</p>
<p>a. Tal como se ha resuelto por este Cuerpo, &ldquo;La preclusi&oacute;n se define   generalmente como la p&eacute;rdida, extinci&oacute;n o consumaci&oacute;n de una facultad   procesal. Se dice que hay preclusi&oacute;n en el sentido de que para hacerlo   queda clausurada la etapa procesal respectiva&rdquo; (LS 062-368, 335-73,   341-14).</p>
<p>b. Queda claro que es improcedente introducir ante este Tribunal   cuestiones que debieron ser ventiladas en la etapa de conocimiento, ello   as&iacute; atento el car&aacute;cter revisor y restrictivo de esta instancia   extraordinaria, que, ya sea realizando el control de legalidad, o el   control t&eacute;cnico-jur&iacute;dico de los fallos del inferior, s&oacute;lo puede   pronunciarse sobre las cuestiones que han sido planteadas oportunamente   ante el tribunal de grado, d&aacute;ndosele la oportunidad de emitir un   pronunciamiento v&aacute;lido sobre las mismas (LS 348-52, 402-83, 410-36,   411-38).</p>
<p>8. La soluci&oacute;n propuesta resulta procedente, desde que, por un lado, no   constituye labor del ad quem, suplir errores u omisiones, ni mejorar el   recurso presentado en forma deficiente, debido a la naturaleza   excepcional y restrictiva de esta instancia extraordinaria (LA 193-8, LS   404-429, 430-196, 431-6, 440-115), y por otro, la admisi&oacute;n formal del   remedio extraordinario intentado, no hace cosa juzgada, por lo que nada   impide su revisi&oacute;n al examinar los aspectos sustanciales del mismo (LS   64-442, 208-213, 335-108, entre otros).&nbsp;</p>
<p>9. Por los fundamentos expuestos, y si mi opini&oacute;n es compartida por mis   distinguidos colegas de Sala, el recurso extraordinario provincial   incoado por E L D se rechaza.&nbsp;</p>
<p>ASI VOTO.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere por los   fundamentos al voto que antecede SOBRE LA SEGUNDA CUESTION EL DR. MARIO   DANIEL ADARO, dijo:&nbsp;</p>
<p>V. Corresponde omitir pronunciamiento sobre este punto puesto que se ha   planteado para el eventual caso de resolverse afirmativamente la   cuesti&oacute;n anterior.</p>
<p>ASI VOTO.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que   antecede SOBRE LA TERCERA CUESTI&Oacute;N EL DR. MARIO DANIEL ADARO, dijo:</p>
<p>VI. Atento al resultado a que se arriba en el tratamiento de la   cuesti&oacute;n que antecede, corresponde imponer las costas a la recurrente   por resultar vencida. (art. 36 C.P.C.C. y T.).</p>
<p>ASI VOTO.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que antecede.</p>
<p>Con lo que se dio por terminado el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>S E N T E N C I A:</p>
<p>Y VISTOS:</p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Segunda de la Excma. Suprema Corte de Justicia fallando en definitiva,</p>
<p>R E S U E L V E:</p>
<p>1) Rechazar el recurso extraordinario provincial interpuesto a fs. 12/27, por E L D.</p>
<p>2) Imponer las costas a la recurrente por resultar vencida. (art. 36 C.P.C.C. y T.)</p>
<p>3) Regular los honorarios por su actuaci&oacute;n profesional en esta   instancia extraordinaria, a los Dres&hellip;., en forma conjunta, en el 4,37%; y   a los Dres. &hellip;, en forma conjunta, en el 6,24%; sobre la base   regulatoria a determinarse en la instancia de grado (arts. 2, 3, 4, 15 y   31 de la Ley N&ordm; 3641 modificada por el Decreto Ley N&ordm; 1304/1975). En   caso de corresponder, el monto del IVA, deber&aacute; ser adicionado conforme a   la subjetiva situaci&oacute;n de los profesionales beneficiarios frente al   citado tributo (CS expte. 4120/200002 "Carinadu SA c/. Banco de la   Provincia de Buenos Aires", 02/2003/2016). Los montos concretos ser&aacute;n   establecidos en la instancia de grado conforme a los porcentajes   regulados.</p>
<p>NOTIF&Iacute;QUESE.</p>
<p>&nbsp;</p>

</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
/*//var ide = '<?php //echo $edi; ?>';
//alert(ide);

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
