<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="erreius";
//$edi="ij";
//$edi="laley";
$edi="microjuris";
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
<title>Gaia</title>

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
	<div class="expediente">Gaia Daniel Eduardo c/ Provincia ART S.A. s/ accidente (154104) s/ recurso extraordinario provincial</div>
	<div class="fecha">15/02/2019</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">
<!-- MICROJURIS-->	  
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-117346-AR | MJJ117346 | MJJ117346 </span></p>
			<p class="azul">INDEMNIZACI&Oacute;N ADICIONAL DE PAGO &Uacute;NICO - APLICACI&Oacute;N DE LA LEY - RIESGOS DEL TRABAJO - ACCIDENTE IN ITINERE - MUERTE DEL TRABAJADOR</p>
			<p>Inaplicabilidad de la indemnizaci&oacute;n adicional de pago &uacute;nico previsto por el art. 3 de la Ley 26.773 pues el fallecimiento del trabajador acontecido cuando volv&iacute;a de prestar servicios se considera un accidente in itinere.</p>
			
			
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Corresponde revocarse parcialmente la sentencia en cuanto acogi&oacute; el reclamo del pago &uacute;nico de compensaci&oacute;n, pues la condici&oacute;n de procedencia establecida por el art. 3 de la Ley 26.773 'mientras el trabajador se encuentre a disposici&oacute;n del empleador' no incluye al evento s&uacute;bito y violento ocurrido en el trayecto entre el domicilio del trabajador y su lugar de trabajo, y a la inversa. </p>
				<p>2.-Si el deceso del dependiente aconteci&oacute; en momentos en que &eacute;ste volv&iacute;a de prestar servicios no se verifica un accidente en el cual el trabajador se encuentra 'en el lugar de trabajo' o fuera de &eacute;l pero mientras est&aacute; 'a disposici&oacute;n del empleador', que son los requisitos condicionantes de la norma del art. 3 de la Ley n.&deg; 26.773 para la procedencia del pago &uacute;nico en compensaci&oacute;n por cualquier otro da&ntilde;o no reparado en las f&oacute;rmulas de la Ley de Riesgos del Trabajo. </p>
				<p>3.-La exclusi&oacute;n del cobro del adicional de pago &uacute;nico del 20% contemplado en el art. 3 de la Ley 26.773 para el caso de accidentes in itinere no resulta irrazonable ni discriminatorio, como tampoco violatorio del derecho de igualdad y de los principios de justicia social y progresividad; en cuanto pretende elevar el resarcimiento por cualquier otro da&ntilde;o (da&ntilde;o moral) a los trabajadores accidentados en situaci&oacute;n de trabajo efectivo, lo que no implica discriminaci&oacute;n alguna respecto de los que, en circunstancias diferentes, resulten v&iacute;ctimas de siniestros.. <br>
				</p>
			</div>
	  </div>	<!--microjuris-->
		
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
	<p>En Mendoza, al 15 de febrero de 2019, reunida la Sala Segunda de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa N&deg; 13-03818654-4/1, caratulada: "PROVINCIA A.R.T. S.A. EN J&deg; 154.104 "GAIA DANIEL EDUARDO C/ PROVINCIA A.R.T. S.A. P/ ACCIDENTE" P/ RECURSO EXTRAORDINARIO PROVINCIAL". </p>
<p>De conformidad con lo decretado a fojas 58 qued&oacute; establecido el siguiente orden de estudio en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal: primero: DR. MARIO DANIEL ADARO; segundo: DR. JOS&Eacute; V. VALERIO; tercero: DR. OMAR ALEJANDRO PALERMO. </p>
<p>ANTECEDENTES: </p>
<p>A fojas 19/24 se present&oacute; el Dr. C&eacute;sar Augusto V&aacute;zquez, en representaci&oacute;n de Provincia A.R.T. S.A. e interpuso recurso extraordinario provincial contra la sentencia dictada por la C&aacute;mara S&eacute;ptima del Trabajo de la Primera Circunscripci&oacute;n Judicial, a fojas 260 y sgtes. de los autos N&deg; 154.104, caratulados: "Gaia, Daniel Eduardo c/ Provincia A.R.T. S.A. p/ accidente". </p>
<p>A fs. 40/41 se admiti&oacute; formalmente el recurso extraordinario provincial, se orden&oacute; la suspensi&oacute;n de los procedimientos principales limitada a lo que ha sido motivo de agravio y se corri&oacute; traslado a la contraria, quien contest&oacute; a fs. 44/50. </p>
<p>A fs. 53 y vta se agreg&oacute; el dictamen del Sr. Procurador General, quien por las razones que expuso, aconsej&oacute; la admisi&oacute;n formal del recurso interpuesto. </p>
<p>A fs. 58 se llam&oacute; al acuerdo para sentencia, y se dej&oacute; constancia del orden de estudio de la causa. </p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver: </p>
<p>PRIMERA: &iquest;Es procedente el recurso interpuesto? </p>
<p>SEGUNDA: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde? </p>
<p>TERCERA: Pronunciamiento sobre costas. </p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N EL DR. MARIO DANIEL ADARO, dijo: </p>
<p>I. En lo que aqu&iacute; interesa, la sentencia recurrida admiti&oacute; la demanda interpuesta por Daniel Eduardo Gaia contra Provincia A.R.T. S.A. en concepto de pago de las prestaciones dinerarias de los arts.12 y 14, inc. 2), ap. a) de la Ley 24.557 y arts. 3, 8 y 17 inc. 5) y 6) de la Ley 26.773 y art. 2 de la Resoluci&oacute;n 22/14 de la Secretar&iacute;a de Seguridad Social de la Naci&oacute;n con m&aacute;s intereses legales. </p>
<p>Para as&iacute; decidir y en lo que es materia del presente recurso, dijo: </p>
<p>1. Corresponde tener por admitido t&aacute;citamente el accidente laboral "in itinere" denunciado, de conformidad con lo dispuesto por el art. 6 Decreto 717/96, arts. 22/23 Decreto 491/97 y art. 6, inc. 1) de la Ley 24.557. </p>
<p>2. Como consecuencia del mismo, el trabajador sufri&oacute; una incapacidad laboral del 32,52% de la total obrera en raz&oacute;n de padecer: fractura de mu&ntilde;eca izquierda operada con osteos&iacute;ntesis y limitaci&oacute;n funcional y, s&iacute;ndrome postconmocional grado II seg&uacute;n pericia m&eacute;dica laboral adjunta a fs. 219/222 de los autos principales. </p>
<p>3. Al momento de realizar el c&aacute;lculo indemnizatorio, adicion&oacute; la suma determinada en el art&iacute;culo 3 de la ley 26.773 y aplic&oacute; la tasa de inter&eacute;s del Banco Naci&oacute;n para pr&eacute;stamos de libre destino a 36 meses de conformidad con lo determinado en el precedente "Cruz" de este Tribunal. </p>
<p>II. Contra dicho pronunciamiento el demandado interpone recurso extraordinario provincial con fundamento en el inciso g) del art&iacute;culo 145 del C&oacute;digo Procesal, Civil, Comercial y Tributario de Mendoza. </p>
<p>Sostiene la incorrecta aplicaci&oacute;n al caso del art&iacute;culo 3 de la ley 26.773 para los casos de accidente in itinere. Invoca la doctrina legal emanada de la Corte Federal en la causa "Esp&oacute;sito, Dardo c/ Provincia A.R.T. S.A. p/ accidente" (07/06/2016). </p>
<p>Funda en derecho y formula reserva de interponer recurso extraordinario Federal. </p>
<p>III. Adelanto que el recurso prospera. </p>
<p>1. El reproche que porta el recurso, en orden a la incorrecta aplicaci&oacute;n del art&iacute;culo 3 de la ley 26.773 a un accidente in itinere, es procedente. </p>
<p>a.Ello resulta coherente con la doctrina sostenida en autos N&deg; 13-02056798-2/1, caratulada: "Galeno A.R.T. en J: 150357 "Mu&ntilde;oz Mario Ernesto c/ Mapfre Argentina A.R.T. S.A. p/ accidente" p/ Rec. Ext. de Inconst" (22/02/2018) en la que se determin&oacute; el alcance de la norma a los efectos de dilucidar si el accidente in itinere constituye uno de los supuestos comprendidos en la misma. </p>
<p>Esto es, si la condici&oacute;n de procedencia establecida por el art&iacute;culo 3 de la Ley de Riesgos del Trabajo "mientras el trabajador se encuentre a disposici&oacute;n del empleador", incluye al evento s&uacute;bito y violento ocurrido en el trayecto entre el domicilio del trabajador y su lugar de trabajo y a la inversa. </p>
<p>b. A tal efecto expres&eacute; que tal interrogante fue resuelto por la Corte Suprema de Justicia de la Naci&oacute;n en la causa "Esp&oacute;sito" (07.06.2016). En dicho precedente el Tribunal Superior, no obstante resolver como cuesti&oacute;n central la relativa a la aplicaci&oacute;n temporal de la ley 26.773, se pronunci&oacute; expresamente sobre el tema en cuesti&oacute;n en forma negativa, y textualmente resolvi&oacute; ".en octubre de 2012 la ley 26.773 introdujo nuevas modificaciones sustanciales en el r&eacute;gimen de reparaci&oacute;n de los da&ntilde;os derivados de los riesgos del trabajo. Entre dichas modificaciones, interesa destacar que el art. 3&deg; de esta &uacute;ltima ley dispuso que, cuando se tratara de un verdadero infortunio o enfermedad laboral, y no de un accidente in itinere, el trabajador damnificado o sus derechohabientes percibir&iacute;an, adem&aacute;s de las prestaciones dinerarias antes mencionadas, una indemnizaci&oacute;n adicional -en compensaci&oacute;n de cualquier otro da&ntilde;o no reparado por las tarifas- equivalente al 20% del monto de ellas.".(Fallos:339:781). </p>
<p>No hay razones para apartarse de esa doctrina m&aacute;s a&uacute;n cuando el Superior Tribunal ha dicho en el caso "Cer&aacute;mica San Lorenzo" que si bien sus sentencias deciden en los procesos concretos que le son sometidos, y sus fallos no resultan obligatorios para casos an&aacute;logos, los jueces inferiores tienen el deber de conformar sus decisiones a aquellas (Fallos 307:1094), atento el car&aacute;cter de int&eacute;rprete supremo de la Constituci&oacute;n Nacional y de las leyes dictadas en consecuencia de la C.S.J.N.( Fallos 212:51 y 307:1094). </p>
<p>En conclusi&oacute;n, razones de naturaleza institucional, de previsibilidad, estabilidad y econom&iacute;a procesal aconsejan aplicar el criterio sustentado por la Corte Suprema (SCJM; Sala I, "Sadaic", 13/02/2015). </p>
<p>c. Asimismo, agregu&eacute; "que igual criterio fue adoptado por Superior Tribunal de Justicia de C&oacute;rdoba, en su Resoluci&oacute;n N&deg; 146, causa "Ybarra" (12.10.2017) al expresar que: "Si el deceso del dependiente aconteci&oacute; en momentos en que &eacute;ste volv&iacute;a de prestar servicios., no se verifica un accidente en el cual el trabajador se encuentra "en el lugar de trabajo" o fuera de &eacute;l pero mientras est&aacute; "a disposici&oacute;n del empleador", que son los requisitos condicionantes de la norma del art. 3 de la Ley n.&deg; 26773 para la procedencia del pago &uacute;nico en compensaci&oacute;n por cualquier otro da&ntilde;o no reparado en las f&oacute;rmulas de la Ley de Riesgos del Trabajo. Por lo tanto, no corresponde la inclusi&oacute;n de dicha prestaci&oacute;n complementaria en la condena." (Resoluci&oacute;n N&deg; 146, 12- 10- 2017)" </p>
<p>d. En similar sentido se pronunci&oacute; la Suprema Corte de Justicia de Buenos Aires en la causa "Carabajal" al decir que "la norma examinada, al adicionarles a las indemnizaciones sist&eacute;micas un monto equivalente al 20%, evidencia el prop&oacute;sito de restringir o eliminar las diferencias habidas -en cuanto a sus valores- entre dichas reparaciones y las fundadas en el derecho com&uacute;n.Siendo ello as&iacute;, la finalidad de la disposici&oacute;n legal, la intenci&oacute;n de estimular la promoci&oacute;n de las acciones que persiguen los resarcimientos previstos en el r&eacute;gimen especial por sobre las que puedan entablarse al amparo de la ley civil, posibilita interpretar que el accidente in itinere no se encuentra alcanzado por la norma, la raz&oacute;n emerge manifiesta: es sabido que en estos casos devienen improcedentes los reclamos que pretenden encontrar sustento en una supuesta responsabilidad civil del empleador" (SCJBA, "Carabajal", 25/04/2018). </p>
<p>e. En cuanto a la constitucionalidad de la norma, tambi&eacute;n me pronunci&eacute; en el precedente "Mu&ntilde;oz" en el sentido de que la situaci&oacute;n que presenta un accidente in itinere no es igual a la de un accidente o al da&ntilde;o acaecido en el lugar de trabajo o mientras el trabajador se encuentra a disposici&oacute;n del empleador: dentro del &aacute;mbito de la empresa o mientras se lleva adelante una tarea por orden del empleador hay una responsabilidad de &eacute;ste frente a la integridad del empleado. Por el contrario, cuando el evento da&ntilde;oso ocurre en la calle la causa le resulta ajena y extra&ntilde;a ("Mu&ntilde;oz", Exp. 13-02056798-2/1, 22/02/2018) . </p>
<p>El art&iacute;culo 75 de la Ley de Contrato de Trabajo pone en cabeza del empleador la obligaci&oacute;n de asegurar las condiciones dignas de trabajo y el deber de seguridad con el fin espec&iacute;fico de prevenir o mitigar las consecuencias da&ntilde;osas tanto de los accidentes de trabajo como de las enfermedades. </p>
<p>La Corte Suprema de Justicia de la Naci&oacute;n en la causa "Aquino" se&ntilde;al&oacute; que:"Es condici&oacute;n inexcusable del empleo que &eacute;ste se preste en condiciones dignas y que se garantice el estricto cumplimiento de las normas de seguridad, tanto en general, como en lo que concierne a las propias de cada actividad, y la prevenci&oacute;n en la protecci&oacute;n de la salud y de la integridad f&iacute;sica del trabajador es el presupuesto leg&iacute;timo de la prestaci&oacute;n de servicios, que no puede ya concebirse sin la adecuada preservaci&oacute;n de la dignidad inherente a la persona humana." (fallos: 327:3753). </p>
<p>En efecto, el empleador debe velar por la integridad psicof&iacute;sica de sus dependientes mientras se encuentren dentro del establecimiento y/o cumpliendo sus tareas, obligaciones que dimanan del deber gen&eacute;rico de seguridad y del principio de indemnidad; como as&iacute; tambi&eacute;n debe preservar la dignidad del trabajador cuyo fundamento no es otro que el dispositivo constitucional que le garantiza "condiciones dignas y equitativas de labor" (art. 14 bis, Constituci&oacute;n Nacional). Es decir, el principal no s&oacute;lo se encuentra legitimado para tomar medidas en resguardo de la integridad de sus dependientes, sino que ello constituye una exigencia derivada del principio de buena fe exigible al buen empleador y es lo que se espera de &eacute;ste (arts. 62 y 63, LCT). </p>
<p>Por otra parte, en los accidentes in itinere el trabajador puede reclamar a aqu&eacute;l que resulte responsable del siniestro por los da&ntilde;os que no fueran cubiertos por la Ley de Accidentes de Trabajo y obtener, adem&aacute;s de la indemnizaci&oacute;n tarifada, una reparaci&oacute;n integral sin perjuicio de las compensaciones que puedan corresponder. </p>
<p>Por el contrario, el trabajador accidentado dentro de la empresa, una vez ejercida la opci&oacute;n de percibir la indemnizaci&oacute;n sist&eacute;mica establecida por la ley 24.557 con las reformas introducidas por la ley 26.773, ya no puede pretender iniciar la acci&oacute;n civil o las que les pudieran corresponder con fundamento en otros sistemas de responsabilidad - art&iacute;culo 4 opci&oacute;n excluyente-. </p>
<p>En los accidentes in itinere no resulta procedente el reclamo de naturaleza civil contra el empleador ajeno a las circunstancias del accidente.El suceso ocurre fuera de su &aacute;mbito de control y se encuentra imposibilitado de adoptar medidas preventivas para evitarlos, de all&iacute; la imposibilidad de atribuirle responsabilidad por ellos. </p>
<p>El establecimiento de una adicional de pago &uacute;nico en compensaci&oacute;n por cualquier otro da&ntilde;o no reparado fue previsto por el legislador para mejorar el valor las reparaciones sist&eacute;micas y de alguna manera disuadir el reclamo integral fundado en normas comunes contra el empleador. </p>
<p>En raz&oacute;n de las consideraciones expuestas -reiterando lo expuesto en el precedente "Mu&ntilde;oz"- entiendo que no existe un trato discriminatorio respecto del accidente in itinere, en lo que respecta a su exclusi&oacute;n de la prestaci&oacute;n complementaria establecida por el art. 3&ordm; de la ley 26.773, ya que al no configurarse supuestos iguales no pueden ni deben otorgarse soluciones iguales. </p>
<p>". nada obsta a que se trate de modo diferente, a aquellos que se encuentren en situaciones distintas por sus actividades espec&iacute;ficas" (CSJN Fallos 340:41). </p>
<p>f. Por ello, la exclusi&oacute;n del cobro del adicional de pago &uacute;nico del 20% contemplado en el art&iacute;culo 3 de la ley 26.773 para el caso de accidentes in itinere, no resulta irrazonable ni discriminatorio como tampoco violatorio del derecho de igualdad (art. 16 CN) y de los principios de justicia social y progresividad; en cuanto pretende elevar el resarcimiento por cualquier otro da&ntilde;o (da&ntilde;o moral) a los trabajadores accidentados en situaci&oacute;n de trabajo efectivo, lo que no implica discriminaci&oacute;n alguna respecto de los que, en circunstancias diferentes, resulten v&iacute;ctimas de siniestros. </p>
<p>2. Por todo lo expuesto, el recurso prospera. </p>
<p>ASI VOTO. </p>
<p>Sobre la primera cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere por los fundamentos al voto que antecede. </p>
<p>SOBRE LA SEGUNDA CUESTI&Oacute;N EL DR. MARIO DANIEL ADARO, dijo: </p>
<p>IV. Atento al resultado arribado en la primera cuesti&oacute;n, y lo dispuesto por el art. 150 del C&oacute;digo Procesal Civil, Comercial y Tributario de Mendoza, corresponde casar la sentencia pronunciada a fojas 260 y sgtes. de los autos N&deg; 154.104, caratulados: "Gaia, Daniel Eduardo c/ Provincia A.R.T. S.A.p/ accidente", originarios de la Excma. C&aacute;mara S&eacute;ptima del Trabajo de la Primera Circunscripci&oacute;n Judicial. </p>
<p>1. Acto seguido, proceder&eacute; a fallar el litigio en forma definitiva, de modo tal de evitar el reenv&iacute;o, con todos los inconvenientes y dilaciones que el mismo conlleva (conf. nota del codificador al art&iacute;culo 162 C.P.C. y "Vizcaya", LS 379-113). </p>
<p>2. En tal sentido, y a partir de lo establecido precedentemente, la indemnizaci&oacute;n que corresponde percibir al actor queda fijada en la suma de $201.758,63 de conformidad con el piso m&iacute;nimo establecido en el art. 2 de la Resoluci&oacute;n 22/14 de la Secretar&iacute;a de Seguridad Social de la Naci&oacute;n (Ley 26773, art. 8). </p>
<p>3. A dicha suma deber&aacute; aplicarse intereses conforme lo determin&oacute; la sentencia de grado, decisi&oacute;n que llega firme y consentida a esta instancia. </p>
<p>4. Tal liquidaci&oacute;n deber&aacute; practicarse a trav&eacute;s del Departamento Contable, a efectos de garantizar el contralor de la misma por parte de ambos litigantes. </p>
<p>A tal fin, las actuaciones volver&aacute;n al Tribunal de origen. </p>
<p>AS&Iacute; VOTO. </p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que antecede. </p>
<p>SOBRE LA TERCERA CUESTI&Oacute;N EL DR. MARIO DANIEL ADARO, dijo: </p>
<p>V. Atento al resultado que se arriba en la primera cuesti&oacute;n, las costas por el presente recurso se imponen en el orden causado (art. 36 del C.P.C.C.yT.) teniendo en cuenta el amplio debate doctrinario y jurisprudencial que existe al respecto. </p>
<p>ASI VOTO. </p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que antecede. </p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta: </p>
<p>SENTENCIA: </p>
<p>Y VISTOS: </p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Segunda de la Excma. Suprema Corte de Justicia fallando en definitiva, </p>
<p>RESUELVE: </p>
<p>1. Admitir el recurso extraordinario provincial interpuesto por Provincia A.R.T. S.A. a fs. 19/24 con imposici&oacute;n de costas en el orden causado (arts.36 C.P.C.C.yT.). En consecuencia, el resolutivo censurado quedar&aacute; redactado, en su parte pertinente, de la siguiente forma: ".II. Hacer lugar a la demandada interpuesta por el Sr. Daniel Eduardo Gaia en contra de Provincia A.R.T. S.A. y, en consecuencia, condenar a esta &uacute;ltima a abonar al actor la suma de pesos doscientos un mil setecientos cincuenta y ocho con 63/100 centavos ($201.758,63), en concepto de pago de las prestaciones dinerarias de los arts. 12, 14, inc. 2, ap. a de la ley 24.557, 8 y 17inc. 5 y 6 de la ley 26.773, 2, 3&deg; p&aacute;rrafo, 3, 8 y 17 del decreto reglamentario 472/12 y 2 de la Resoluci&oacute;n 22/14 de la S.S.S. del M.T.S.S., con m&aacute;s los intereses legales los que deber&aacute;n ser calculados por el departamento Contable de las C&aacute;maras del Trabajo conforme las pautas establecidas en la tercera cuesti&oacute;n. Con costas a cargo de la demandada." </p>
<p>2. Regular, en forma conjunta, los honorarios profesionales de los Dres. Juan Manuel C&aacute;ceres y C&eacute;sar Augusto V&aacute;zquez en el 13%, de la base regulatoria actualizada que se establezca en la instancia de origen, conforme dicha base se encuentre comprendida en los distintos supuestos del art. 2 de la ley 9131 (Arts. 2, 3, 15 y 31 de la ley 9131), y de los Dres. Rub&eacute;n Ra&uacute;l Rosas y Pablo Lima en el 9,1%, de la base regulatoria actualizada que se establezca en la instancia de origen, conforme dicha base se encuentre comprendida en los distintos supuestos del art. 2 de la ley 9131 (Arts. 2, 3, 15 y 31 de la ley 9131). Consid&eacute;rese el Art. 16 de dicha norma. </p>
<p>Las regulaciones precedentes no incluyen el IVA, monto que -en su caso- deber&aacute; ser adicionado conforme a la subjetiva situaci&oacute;n de los profesionales beneficiarios frente al citado tributo (CS expte. 4120/200002 "Carinadu SA c/. Banco de la Provincia de Buenos Aires", 02/03/2016). </p>
<p>3. Empl&aacute;zase a Provincia A.R.T. S.A., en el t&eacute;rmino de TRES (3) D&Iacute;AS, para que denuncie su N&deg; CUIT/CUIL, N&deg; de C.B.U., Banco, Sucursal, tipo y N&deg; de cuenta, a fin de efectuar la devoluci&oacute;n de la suma de $1.965,18 (pesos un mil novecientos sesenta y cinco con dieciocho centavos), en concepto de dep&oacute;sito en garant&iacute;a y con imputaci&oacute;n a la boleta obrante a fs. 27. </p>
<p>NOTIF&Iacute;QUESE. </p>
<p>DR. MARIO DANIEL ADARO </p><br> <p>Ministro </p>
<p>DR. JOS&Eacute; V. VALERIO </p>
<p>Ministro </p>
<p>CONSTANCIA: Se deja constancia que la presente resoluci&oacute;n, no es suscripta por el Dr. Omar Alejandro Palermo por encontrarse en uso de licencia (art. 88 apart. III del C.P.C.C.y T.). Secretar&iacute;a, 15 de febrero de 2019</p>
</div>

<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
