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
<title>Amx</title>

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
	<div class="expediente">Amx Argentina S.A. vs. Municipalidad de Mendoza s. Acci&oacute;n procesal administrativa</div>
	<div class="fecha">04/12/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1016/19</span></p>	
			<div class="sumarios">
				<h4>Poder tributario - Derechos de publicidad y propaganda - Municipios y Comunas - Hecho imponible - Constataci&oacute;n - Actualidad</h4>
				<p>Se anula la boleta de deuda que determin&oacute; de oficio derechos de publicidad y propaganda a cargo de la actora por los per&iacute;odos 2009; 2010; 2011 y 2012, que ascienden a la suma de $ 98.158,11, como as&iacute; tambi&eacute;n las resoluciones y decretos ratificatorios dictados por la municipalidad demandada; pues, la accionada pretende dar efectos jur&iacute;dico-fiscales en forma ultra activa hacia los a&ntilde;os indicados, a hechos constatados durante septiembre y octubre de 2007, siendo improcedente la determinaci&oacute;n de dicho tributo m&aacute;s all&aacute; del ejercicio fiscal respecto del cual fueron realizadas las tareas de detecci&oacute;n y relevamiento de los hechos susceptibles de ser gravados, ya que, por la propia din&aacute;mica del comercio, no es razonable presumir la estabilidad en el tiempo de la publicidad y/o propaganda de una marca o producto en la v&iacute;a p&uacute;blica..</p>
		  </div>				
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Fallo</b></p>
<p>En Mendoza, a los cuatro d&iacute;as del mes de diciembre del a&ntilde;o dos mil dieciocho, reunida la Sala Segunda de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa N&ordm; 13-03813584-2, caratulada: "AMX ARGENTINA S.A. C/ MUNICIPALIDAD DE LA CIUDAD DE MENDOZA S/ ACCI&Oacute;N PROCESAL ADMINISTRATIVA".</p>
<p>Conforme lo decretado a fs. 162 se deja constancia del orden de estudio efectuado en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal: primero: DR. MARIO D. ADARO; segundo DR. JOS&Eacute; V. VALERIO y tercero: DR. OMAR A. PALERMO. </p>
<p>ANTECEDENTES:</p>
<p>A fs. 8/26 se presenta AMX Argentina S.A. (en adelante AMX), y promueve acci&oacute;n procesal administrativa contra la Municipalidad de la Ciudad de Mendoza a fin de que se anule la resoluci&oacute;n n&deg; 8.815 dictada por el Honorable Consejo Deliberante de dicha Comuna as&iacute; como tambi&eacute;n de las resoluciones que la antecedieron -Boleta de Deuda n&deg; 2012-02060964, Resoluci&oacute;n n&deg; 464 de la Secretar&iacute;a de Hacienda y Turismo, Decreto n&deg; 1553 de Intendencia- mediante las cuales se le impuso el pago de una deuda tributaria en concepto de derechos de publicidad y propaganda (DPP) correspondientes a los periodos 2009, 2010, 2011 y 2012. Funda en derecho, ofrece prueba y formula reserva del caso federal.</p>
<p>A fs. 41 se admite formalmente la acci&oacute;n interpuesta y se ordena correr traslado al Sr. Intendente de la Municipalidad de la Ciudad de Mendoza y al Sr. Fiscal de Estado.</p>
<p>A fs. 45/54 comparece la Municipalidad de la Ciudad de Mendoza mediante representante y contesta demanda solicitando su rechazo. Funda en derecho, ofrece prueba y formula reserva del caso federal.</p>
<p>A fs. 60/63 vta. se hace parte el Subdirector de Asuntos Judiciales de Fiscal&iacute;a de Estado quien adhiere en forma aut&oacute;noma a la contestaci&oacute;n y a la prueba ofrecida por la demandada.</p>
<p>A fs. 66/73 la actora responde el traslado de las contestaciones a su demanda.</p>
<p>Admitidas y rendidas las pruebas ofrecidas se agregan los alegatos, obrando a fs. 121/130 vta. los de la parte actora, a fs. 131/136 los de la comuna demandada, y a fs. 138/139 vta. los de Fiscal&iacute;a de Estado.</p>
<p>A fs. 141/142 se incorpora el dictamen de Procuraci&oacute;n General.</p>
<p>A fs. 144 se llama al acuerdo para sentencia.</p>
<p>A fs. 150 se deja sin efecto el llamado al acuerdo a efectos de ordenar a la Municipalidad demandada que remita los antecedentes administrativos en donde se determin&oacute;, calcul&oacute; y estableci&oacute; el tributo cuestionado en estos autos.</p>
<p>A fs. 161 se llama nuevamente al acuerdo para sentencia y se deja constancia del orden de estudio de los Sres. Ministros.</p>
<p>De conformidad con lo establecido en el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
<p>PRIMERA CUESTI&Oacute;N: &iquest;Es procedente la acci&oacute;n procesal administrativa interpuesta?</p>
<p>SEGUNDA CUESTI&Oacute;N: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>TERCERA CUESTI&Oacute;N: Costas.</p>
<p>A LA PRIMERA CUESTI&Oacute;N EL DR. MARIO D. ADARO, DIJO:</p>
<p>I. RELACI&Oacute;N SUCINTA DE LAS CUESTIONES PLANTEADAS</p>
<p>A).- Posici&oacute;n de la parte actora</p>
<p>Impugna de nulidad la resoluci&oacute;n n&deg; 8815/15, dictada por el Honorable Consejo Deliberante de la Municipalidad de la Ciudad de Mendoza y tambi&eacute;n las resoluciones que la antecedieron -Boleta de Deuda n&deg; 2012-02060964, Resoluci&oacute;n n&deg; 464 de la Secretar&iacute;a de Hacienda y Turismo, Decreto n&deg; 1553 de Intendencia- mediante las cuales se impuso el pago de una deuda tributaria a cargo de la actora en concepto de derechos de publicidad y propaganda (en adelante DPP) correspondientes a los periodos 2009, 2010, 2011 y 2012, por la suma de $ 98.158,11.</p>
<p>Afirma que los cargos formulados corresponden, en su mayor&iacute;a, a publicidad que estar&iacute;a ubicada en el interior de locales comerciales de terceros, excepto uno donde es locatario AMX.</p>
<p>Sostiene tambi&eacute;n que el pago del tributo s&oacute;lo resulta procedente en los casos que se coloca publicidad en la v&iacute;a p&uacute;blica, pues encuentra fundamento en el uso del espacio p&uacute;blico de jurisdicci&oacute;n municipal que efect&uacute;a el particular. La exhibici&oacute;n de carteles con identificaci&oacute;n de marcas comerciales en el interior de los comercios no involucra el espacio p&uacute;blico, por m&aacute;s que en alg&uacute;n caso se pueda apreciar la publicidad desde fuera del local. La imposici&oacute;n cuando se trata del espacio p&uacute;blico se justifica porque ning&uacute;n ciudadano tiene de por s&iacute; derecho especial a colocar un cartel o realizar una publicidad; por lo que, cuando lo realiza y de este modo hace imposible que otro ciudadano ponga un cartel en ese mismo lugar, es adecuado que se lo obligue a realizar un pago al municipio.</p>
<p>Por el contrario, cuando se trata del interior de un inmueble de propiedad particular, el propietario (o el locatario, usufructuario, concesionario, etc.) tiene el derecho a colocar el cartel que desee y tambi&eacute;n tiene el derecho de impedir que cualquier otro coloque un cartel.</p>
<p>Cita en su apoyo doctrina especializada conforme la cual los derechos de publicidad y propaganda se aplican cuando es efectuada en la v&iacute;a p&uacute;blica, siempre que exista un asiento territorial en el &aacute;mbito del ejido municipal, de lo cual desprende que la existencia de carteles al interior de locales comerciales no es un supuesto que pueda dar lugar al pago de derechos.</p>
<p>Califica al tributo como un impuesto directo, pues no constituye contraprestaci&oacute;n de servicio alguno, cuya imposici&oacute;n es una potestad exclusiva de las provincias y de la Naci&oacute;n, pero no de los municipios.</p>
<p>Asimismo, entiende que la determinaci&oacute;n tributaria ha sido ileg&iacute;tima, puesto que el relevamiento de elementos publicitarios para determinar los DPP pretendidos no fue transparente toda vez que se ha establecido el interior de los locales como objeto imponible del tributo en cuesti&oacute;n.</p>
<p>Por otro lado, denuncia que respecto de los locales de terceros hay una doble imposici&oacute;n pues la publicidad en los mismos ya est&aacute; gravada por la municipalidad al pagar derechos de habilitaci&oacute;n y comercio, porque al ser inspeccionados ya tienen los carteles colocados. Destaca que en el caso de los derechos de habilitaci&oacute;n el aforo municipal se integra con la carteler&iacute;a.</p>
<p>Lo anterior ser&iacute;a demostrativo que, respecto de los DPP, el municipio no presta un servicio espec&iacute;fico, por lo cual se tratar&iacute;a de un impuesto directo. Cita en su favor la doctrina de la Corte Suprema de Justicia de la Naci&oacute;n (CSJN) expresada en la causa "Laboratorios Raffo SA v. Municipalidad de C&oacute;rdoba".</p>
<p>Cuestiona que el acto de determinaci&oacute;n de oficio adolece de falta de causa, motivaci&oacute;n y/o fundamento, concluyendo en este sentido que el mismo adolece del vicio de nulidad por cuanto ha privado a AMX del ejercicio de la garant&iacute;a del debido proceso, dado que adem&aacute;s se reclaman per&iacute;odos predatados.</p>
<p>Agrega que, como los DPP no constituyen una tasa retributiva por servicios prestados por el municipio demandado, la materia imponible ya est&aacute; afectada por un impuesto coparticipable atento que la ley del impuesto al valor agregado en su art. 3&deg;, inc. j) grava espec&iacute;ficamente "la publicidad".</p>
<p>Desde otro punto de vista, si lo que se grava es el ejercicio de la actividad de propaganda o publicidad, sostiene que el tributo ostenta la misma naturaleza jur&iacute;dica de los ingresos brutos.</p>
<p>De todo lo cual desprende que el proceder municipal ser&iacute;a siempre contrario a la Ley de Coparticipaci&oacute;n Federal n&deg; 23548.</p>
<p>B).- Posici&oacute;n del municipio demandado</p>
<p>Luego de formular una negativa general y particular de lo afirmado en la demanda, expresa que es la propia contribuyente quien ha reconocido su calidad de sujeto pasivo de los DPP, lo cual surge del pago cancelatorio por los per&iacute;odos cuestionados y de no haber presentado declaraci&oacute;n jurada para el per&iacute;odo 2009-2010 y ss..</p>
<p>En segundo lugar, afirma que el municipio no pretende cobrar DPP por elementos ubicados en el interior de locales, sino que se trata de publicidad realizada en la v&iacute;a p&uacute;blica o visible desde ella, como exige el art. 221 del C&oacute;digo Tributario Municipal (CTM). Se enumeran: "totem", "saliente doble", "paralelo pared", "p&oacute;ster", etc&eacute;tera, que refieren todos a elementos colocados en el espacio p&uacute;blico o dirigido a &eacute;l.</p>
<p>Sostiene que ni en el procedimiento administrativo previo, ni en la presente acci&oacute;n, el accionante ha intentado siquiera probar su afirmaci&oacute;n de que se trata de publicidad interior.</p>
<p>En este sentido, destaca que en el contrato entre la Municipalidad y la empresa encargada del relevamiento de la publicidad se previ&oacute; en su art. segundo, inc. i) que la gesti&oacute;n del contratista se realice "en la v&iacute;a p&uacute;blica y en el exterior de los establecimientos comerciales. Quedar&aacute;n exceptuadas del relevamiento: 1) el interior de los establecimientos comerciales, incluido sus vidrieras con vista a la v&iacute;a p&uacute;blica".</p>
<p>Pone de resalto que la actora en verdad no cuestiona la facultad municipal de percibir DPP relativos al uso de la v&iacute;a p&uacute;blica sino que su queja se centra en cuestionarla cuando se extiende a la publicidad en el interior de un inmueble de propiedad particular. As&iacute;, concluye que el agravio es irrelevante atento que el municipio s&oacute;lo ha determinado DPP "por carteler&iacute;a ubicada en la v&iacute;a p&uacute;blica o perceptible desde ella, y no por publicidad interior". Conclusi&oacute;n que tambi&eacute;n extiende al argumento relacionado con el car&aacute;cter de impuesto directo que -seg&uacute;n el actor- conllevar&iacute;a el gravar la publicidad interior.</p>
<p>Tambi&eacute;n, sostiene que el pago de derechos de comercio refiere al servicio de control de seguridad e higiene en el momento de la habilitaci&oacute;n del comercio y con posterioridad, mientras se desarrolla la actividad, lo cual se diferencia del uso privativo del espacio p&uacute;blico que fundamenta a los DPP. Por lo cual no hay doble imposici&oacute;n.</p>
<p>Niega la ofensa al debido proceso atento que, previo a la determinaci&oacute;n se notific&oacute; y dio vista a la actora del relevamiento, como as&iacute; tambi&eacute;n, porque se consideraron todos los descargos e impugnaciones por ella realizados.</p>
<p>Expresa que cualquiera sea la posici&oacute;n que se adopte en relaci&oacute;n a la naturaleza de los DPP, no existe la doble imposici&oacute;n invocada. Al respecto, recuerda que este Tribunal en los precedentes "Compa&ntilde;&iacute;a de Alimentos Fargo SA" y en "Metr&oacute;poli Publicidad Exterior SA" ha descartado que la percepci&oacute;n de DPP por publicidad exterior sea violatoria del r&eacute;gimen de coparticipaci&oacute;n de impuestos. Agrega que el argumento de la actora en este sentido omite todo planteo de inconstitucionalidad del r&eacute;gimen adonde se crea el tributo, esto es, el art. 113 de la LOM y los arts. 221 y 222 del CTM, lo cual impone su rechazo.</p>
<p>Por &uacute;ltimo, trae al caso el criterio de la Comisi&oacute;n Federal de Impuestos (CFI) expuesto a trav&eacute;s del dictamen jur&iacute;dico que precedieron al dictado de la resoluci&oacute;n n&deg; 46/08.</p>
<p>C).- Posici&oacute;n de Fiscal&iacute;a de Estado</p>
<p>Adhiere a la defensa esgrimida por la Comuna demandada, a&ntilde;adiendo que este tribunal ya ha resuelto en causas similares que es facultad de los municipios cobrar derechos de publicidad y propaganda.</p>
<p>Afirma que tal potestad constituye un verdadero y leg&iacute;timo canon por el aprovechamiento individual de la actora de un espacio p&uacute;blico.</p>
<p>Finalmente, en lo que respecta a la determinaci&oacute;n y relevamiento de los DPP, sostiene que ha sido la actora quien incumpli&oacute; el deber de presentar las declaraciones juradas, lo que llev&oacute; a la determinaci&oacute;n de oficio, conforme al relevamiento efectuado por la adjudicataria.</p>
<p>D).- Dictamen del Procurador General</p>
<p>Propugna la desestimaci&oacute;n de la acci&oacute;n procesal administrativa en an&aacute;lisis, toda vez que, entre otras consideraciones, en el caso no surge que el ente municipal haya actuado contraviniendo las ordenanzas tarifarias o los procedimientos dispuestos para la determinaci&oacute;n del tributo.</p>
<p>II. PRUEBA</p>
<p>Se rindi&oacute; la siguiente prueba:</p>
<p>a.- Instrumental:</p>
<p>Documental obrante a fs. 1/7; 35/37.</p>
<p>Expediente administrativo n&deg; 20364-A-2012 caratulado "AMX ARGENTINA S.A. S/ RECURSO DE REVOCATORIA" registrado en el tribunal como AEV n&deg; 93023/05.</p>
<p>Expedientes administrativos n&deg; 8916-Y-2015 caratulado "YACOPINI MOTORS S.A. E/ DECLARACI&Oacute;N JURADA - PUBLICIDAD Y PROPAGANDA" y n&deg; 698-C-2015 caratulado "CERVECER&Iacute;A Y MALTER&Iacute;A QUILMES SAICA E/ DECLARACI&Oacute;N JURADA" registrados ambos en el tribunal como AEV n&deg; 93705/03.</p>
<p>Expediente n&deg; 21597-C-2008 caratulado SECRETAR&Iacute;A DE GOBIERNO E/ INFORME" registrado en el tribunal como AEV n&deg; 95717/06.</p>
<p>b.- Informativa:</p>
<p>Informe de la Municipalidad de la Ciudad de Mendoza obrante a fs. 80/86, 99/103 y 152/159.</p>
<p>III.- Cuesti&oacute;n a resolver.</p>
<p>Corresponde revisar la legitimidad de las determinaciones de oficio contenidas en las Resoluciones N&deg; 8815/15, dictada por el Honorable Concejo Deliberante de la Municipalidad de la Ciudad de Mendoza y tambi&eacute;n las resoluciones que la antecedieron -Boleta de Deuda n&deg; 2012-02060964, Resoluci&oacute;n n&deg; 464 de la Secretar&iacute;a de Hacienda y Turismo, Decreto n&deg; 1553 de Intendencia- por las cuales se le impuso a la actora el pago de una deuda tributaria en concepto de derechos de publicidad y propaganda (DPP) correspondientes a los periodos 2009, 2010, 2011 y 2012.</p>
<p>IV.- Regulaci&oacute;n de los DPP en el &aacute;mbito de la Municipalidad de la Ciudad de Mendoza.</p>
<p>a.- El CTM de la Municipalidad de la Ciudad de Mendoza, ordenanza n&deg;10226/77 (aprobada por Decreto del gobernador de facto n&deg; 2322/77, y sus modificatorias), prev&eacute; en su t&iacute;tulo VIII a los DPP. El "&aacute;mbito de aplicaci&oacute;n del derecho", seg&uacute;n el art. 221 original, era "la publicidad y propaganda comercial, cualquiera fuera su caracter&iacute;stica, realizada en la v&iacute;a p&uacute;blica, visible o audible desde ella, sitio con acceso al p&uacute;blico, en el espacio a&eacute;reo o en el interior de cinemat&oacute;grafos, campos de deportes y veh&iacute;culos de transporte urbano de pasajeros".</p>
<p>El art. 227 tambi&eacute;n inclu&iacute;a a "la publicidad efectuada en el interior de locales comerciales o industriales, ya sea propia o de terceros y alusiva o no al negocio, en que se encuentra", a cuyo respecto se abonaba el importe que se establec&iacute;a en la ordenanza Tributaria (generalmente de car&aacute;cter anual).</p>
<p>b.- El CTM describe como contribuyente de los DPP a "los beneficiarios de la publicidad". Aunque tambi&eacute;n son responsables del pago, solidariamente con el contribuyente, "los anunciantes, los agentes publicitarios, los industriales, publicitarios o instaladores y/o propietarios de bienes donde la publicidad se exhiba, propague o realice" (art. 225).</p>
<p>c.- Por Ordenanza n&deg; 3744/08 (B.O.: 13-1-2009) se modificaron los arts. 221 y 231 del CTM con el fin de excluir a algunas actividades publicitarias realizadas en la organizaci&oacute;n propia, para favorecer el desarrollo o radicaci&oacute;n comercial en el medio disminuyendo el peso tributario. As&iacute;, se eximi&oacute; de DPP al ejercicio de determinadas actividades (publicidad dentro del establecimiento) y contribuyentes (seg&uacute;n el nivel de ingresos).</p>
<p>De este modo, el actual art. Art. 221 del CTM (texto s/ ordenanza n&deg; 3744/08), grava a "la publicidad y propaganda comercial, cualquiera fuere su caracter&iacute;stica, realizada en la v&iacute;a p&uacute;blica, visible o audible desde ella, as&iacute; como la que se efect&uacute;e en el interior de sitios con acceso al p&uacute;blico, cines, teatros, galer&iacute;a, comercios, campos de deportes y dem&aacute;s sitios de acceso p&uacute;blico...".</p>
<p>Asimismo por el art. 231, se exime del pago a "la publicidad y propaganda que se refiere a mercader&iacute;as, servicios o marcas vinculadas con la actividad de la empresa cuando se realice dentro del local o establecimiento y no trascienda a v&iacute;a p&uacute;blica" (inc. c); a "los anuncios incorporados en letreros frontales efectuados por contribuyentes cuyos ingresos brutos anuales sean igual o inferior al monto que cada a&ntilde;o establezca la Ordenanza Tarifaria, colocados sobre la fachada del local o establecimiento, cuando no invadan la v&iacute;a p&uacute;blica, o colocados o pintados en puertas, ventanas o vidrieras, siempre que se limiten a consignar el nombre del propietario y del establecimiento, actividad, domicilio, tel&eacute;fono y que no sean colocados a la altura de o sobre techos, azoteas o terrazas" (inc. d); entre otros &iacute;tems.</p>
<p>d.- El Decreto N&ordm; 213 (B.O. 16/02/2009) textualmente ordena: "Establ&eacute;zcase hasta el d&iacute;a 23 de Febrero de 2009 el plazo para que los obligados al pago de los derechos creados por el T&iacute;tulo VII - Libro II del C&oacute;digo Tributario Municipal, aprobado por Ordenanza N&ordm; 10226/77, conforme los valores y bases fijadas por Ordenanza N&ordm; 3744/08, tarifaria vigente para el ejercicio 2009, presenten la declaraci&oacute;n jurada que se incorpora como Anexo I del presente Decreto ante la Direcci&oacute;n de Comercio e Inspecci&oacute;n General de la Municipalidad de la Ciudad de Mendoza. Los datos incorporados en la declaraci&oacute;n jurada ser&aacute;n los totales por cada rubro integrante del derecho al 15.02.2009 y conformar&aacute;n las liquidaciones administrativas bimestrales durante el ejercicio 2009, con excepci&oacute;n de las modificaciones que se introduzcan de acuerdo a lo establecido en el Art&iacute;culo siguiente."</p>
<p>e.- Tambi&eacute;n se liquid&oacute; el tributo en virtud del Decreto N&deg; 124 (B.O. 15/02/2010) que expresa: Art&iacute;culo 1&deg; - "Apru&eacute;bese la reglamentaci&oacute;n de los derechos de publicidad y propaganda reglados en el Cap&iacute;tulo VII del Libro Segundo del C&oacute;digo Tributario Municipal, que como Anexo I integra el presente Decreto.", y en los art&iacute;culos siguientes aprueba los formularios de declaraci&oacute;n jurada y de liquidaci&oacute;n y pago para empresas los que incorpora como Anexos II, III y IV.</p>
<p>Ordena que se incorporen los referidos formularios anexos a la p&aacute;gina web del Municipio y dispone que la Secretar&iacute;a de Hacienda disponga lo necesario para implementar por Resoluci&oacute;n un sistema inform&aacute;tico de declaraci&oacute;n jurada y de liquidaci&oacute;n y pago del tributo a trav&eacute;s de la p&aacute;gina web del Municipio.</p>
<p>En el Cap&iacute;tulo II art&iacute;culo 6&deg; regula que "Los restantes contribuyentes de los derechos de publicidad y propaganda que encuadren en los supuestos previstos en el Art&iacute;culo 225&ordm; del C&oacute;digo Tributario Municipal, exceptuados aquellos reglamentados en el cap&iacute;tulo anterior del presente Decreto, - empresas o agencias de publicidad- deber&aacute;n presentar antes del d&iacute;a 15 de Febrero de 2010, la declaraci&oacute;n jurada que se incorpora como Anexo IV del presente Decreto ante la Direcci&oacute;n de Comercio e Inspecci&oacute;n General del Municipio.</p>
<p>f.- Por su parte el Decreto N&deg; 83 (B.O. 23/02/2011) dispuso: Art&iacute;culo 1&deg; - Mant&eacute;ngase para el ejercicio 2011 la reglamentaci&oacute;n de los derechos de publicidad y propaganda reglados en el T&iacute;tulo VII del Libro Segundo del C&oacute;digo Tributario Municipal, aprobada por Decreto N&ordm; 124/10 (B.O. 15/02/10), con las siguientes modificaciones: 1) F&iacute;jese hasta el 28 de Febrero de 2011 como fecha de vencimiento para que los contribuyentes soliciten su inscripci&oacute;n en el registro creado por el art&iacute;culo tercero del Cap&iacute;tulo I del Anexo I del Decreto 124/10, que estar&aacute; a cargo del Departamento de Publicidad y Propaganda de la Direcci&oacute;n de Rentas Municipal. 2) F&iacute;jese hasta el d&iacute;a 28 de Febrero de 2011 como fecha de vencimiento para que los contribuyentes descriptos en el Art&iacute;culo 6&ordm; - Cap&iacute;tulo II del Anexo I del Decreto 124/10, presenten la declaraci&oacute;n jurada que se incorpora como Anexo IV del citado Decreto ante el Departamento de Publicidad y Propaganda de la Direcci&oacute;n de Rentas y establ&eacute;zcase que la falta de presentaci&oacute;n de la declaraci&oacute;n jurada reglamentada en el presente Art&iacute;culo determinar&aacute; la liquidaci&oacute;n administrativa conforme a los valores fijados para el sexto bimestre del a&ntilde;o 2010, ello sin perjuicio de las diferencias que pudiesen surgir de los procedimientos de determinaci&oacute;n tributaria a realizarse luego de detectada alguna omisi&oacute;n.</p>
<p>g.- A su vez el Decreto N&deg; 140 (B.O. 23/02/2012) en su art&iacute;culo primero aprueba la reglamentaci&oacute;n de los derechos de publicidad y propaganda reglados en el T&iacute;tulo VII del Libro Segundo del C&oacute;digo Tributario Municipal. En el Anexo I aprueba la reglamentaci&oacute;n de tales derechos respecto de empresas que realicen despliegues publicitarios con fines lucrativos y comerciales en la v&iacute;a p&uacute;blica o visible o audible desde ella.</p>
<p>V.- Circunstancias de la causa.</p>
<p>a)- En la causa N&deg; 105.663 "Recaudo S.A. Nic S.A. (UTE) c/ Municipalidad de Mendoza p/ APA" que tramit&oacute; ante esta Sala, se constat&oacute; que por resoluci&oacute;n n&deg; 7333/2006 el H. Concejo Deliberante (HCD) autoriz&oacute; el llamado a licitaci&oacute;n p&uacute;blica con el objeto de contratar el "servicio de detecci&oacute;n y relevamiento de los derechos municipales por inspecci&oacute;n y control de publicidad y propaganda y derechos de ocupaci&oacute;n del espacio de dominio p&uacute;blico de jurisdicci&oacute;n municipal". El Intendente municipal llam&oacute; a licitaci&oacute;n p&uacute;blica.</p>
<p>El Pliego de Bases y Condiciones generales establec&iacute;a que quedaban exceptuadas de la locaci&oacute;n y no alcanzada por ella la publicidad establecida en el art. 43 (anuncios en medios de transporte p&uacute;blico) y en el art. 44, inc. 1 (abonados en gu&iacute;as telef&oacute;nicas) de la OT. Del mismo modo, se except&uacute;o del relevamiento el interior de los establecimientos comerciales, incluido sus vidrieras con vistas a la v&iacute;a p&uacute;blica, como as&iacute; tambi&eacute;n la utilizada en diversos objetos ubicados en el exterior en los cuales las marcas se utilizan para brindar informaci&oacute;n a los consumidores y usuarios.</p>
<p>Se adjudic&oacute; la contrataci&oacute;n a la firma Recaudo S.A. - NIC S.A. - UTE por Decreto N&deg; 1037 del 14-8-2007 y en el contrato se detallaron los alcances del servicio contratado con id&eacute;nticas expresiones a las previstas en el art. 2 del pliego de bases y condiciones generales.</p>
<p>b)- Seg&uacute;n constancias de fs. 3 de la pieza administrativa n&deg; 21597-8-C-2008, en noviembre del a&ntilde;o 2007 la empresa hacia la que se terceriz&oacute; el servicio realiz&oacute; las tareas de detecci&oacute;n y relevamientos de diversos medios publicitarios y proces&oacute; la informaci&oacute;n, agrupando los hechos detectados en el acta de constataci&oacute;n n&deg; M00048/249, la cual dio inicio al expediente administrativo n&deg; 21597-C-2008 (ver fs. 3/6), por el que tramit&oacute; la determinaci&oacute;n de oficio. Adjunto al acta, la empresa acompa&ntilde;&oacute; liquidaci&oacute;n de los DPP correspondientes a los ejercicios 2006, 2007 y 2008 (ver fs. 7/18).</p>
<p>Por resoluci&oacute;n n&deg; 231-P del 17-11-2008 el Director de Comercio e Inspecci&oacute;n General de la Municipalidad corri&oacute; traslado a CTI del acta de constataci&oacute;n y la liquidaci&oacute;n (fs. 19/21).</p>
<p>Este procedimiento fue impugnado administrativamente y luego arrib&oacute; a la Sala Primera de este Tribunal, origin&aacute;ndose los autos N&deg; 107.911 caratulados "A.M.X. ARGENTINA S.A. C/ MUNICIPALIDAD DE LA CIUDAD DE MENDOZA S/ A.P.A." Se dict&oacute; sentencia en la causa el 18-12-2013, acogiendo parcialmente a la demanda.</p>
<p>c)- En la pieza administrativa n&deg; 20364-5-A-2012, la accionante, AMX Argentina S.A., impugna la boleta de deuda N&deg; 2012-02060964 emitida por el municipio demandado por derechos de publicidad y propaganda correspondientes a los periodos 01 al 06 del a&ntilde;o 2009; 01 al 06 del a&ntilde;o 2010; 01 al 06 del a&ntilde;o 2011 y 01 al 04 del a&ntilde;o 2012; que asciende a la suma de $ 98.158,11.</p>
<p>La demandada recuerda que la contribuyente no present&oacute; la declaraci&oacute;n jurada para el periodo 2009, 2010 y ss. conforme lo establece el C&oacute;digo Tributario Municipal en su art. 228 incs a) y c), esto es, dentro de la primera quincena del mes de febrero, mediante una lista de los elementos publicitarios a utilizar, consignando ubicaci&oacute;n, tipo, caracter&iacute;sticas, medidas, etc., de acuerdo a la nomenclatura de la O.T. ( sobre la base de la cual se calcula el aforo) y denunciar la eliminaci&oacute;n de los elementos publicitarios individualiz&aacute;ndolos (conforme lo indicado en el apartado a) precedente dentro de los 10 d&iacute;as de producido el hecho a los efectos del ajuste del aforo).</p>
<p>d)- Como consecuencia de la falta de presentaci&oacute;n de la declaraci&oacute;n jurada, el municipio procedi&oacute; a la liquidaci&oacute;n del tributo.</p>
<p>VI.- Constitucionalidad de los DPP. Precedentes del Tribunal.</p>
<p>Ambas Salas de este Tribunal han sostenido la constitucionalidad gen&eacute;rica de los DPP: la Sala Primera en autos "Compa&ntilde;&iacute;a de Alimentos Fargo S.A." (sentencia del 13-6-2012 registrada en L.S.: 439-094), en "Metr&oacute;poli Publicidad Exterior SRL" (sentencia del 16-8-2012, registrada en L.S.: 441-149), en "Embotelladora del Atl&aacute;ntico S.A. c. Municipalidad de Guaymall&eacute;n" (sentencia del 18-10-2012, registrada en L.S.: 444-145), y en "Chretien y Asoc. S.A." (sentencia del 5-11-2012, registrada en L.S.: 445-154). Esta Sala en "Kraft Foods Argentina S.A. C/Municipalidad de Maip&uacute; S/A.P.A." (sentencia del 28/08/2014, registrada en L.S.: 468-231).</p>
<p>En tales oportunidades se dijo que las facultades tributarias municipales han sido reconocidas en numerosos precedentes (LS 218-482; 315-113; 319-172; 352-60; 366-146, entre otros) y que, espec&iacute;ficamente, en materia de publicidad y propaganda, se ha reconocido al gravamen como un recurso propio de las Comunas (L.S 378-90; 388-112 y 416-25).</p>
<p>Por ello, se sostuvo que los DPP constituyen un derecho o canon por el aprovechamiento particular del demanio y, siguiendo al Comit&eacute; Ejecutivo de la CFI en las resoluciones n&deg; 562/2008 y n&deg; 569/2008 (relativas a los arts. 164 y ss. del CTM de la Municipalidad de Guaymall&eacute;n) y en las resoluciones n&deg; 564/2011 y 566/2011 (respecto de los arts. 213 y ss. del CTM de la Municipalidad de Godoy Cruz) que la pretensi&oacute;n de gravar los carteles de publicidad al interior de locales comerciales choca abiertamente con el r&eacute;gimen de coparticipaci&oacute;n federal de impuestos previsto en la Ley 23548 y sus complementarias y modificatorias.</p>
<p>En consecuencia, en tanto la norma contenida en el art. 221 del CTM (vigente al momento de realizarse la detecci&oacute;n y relevamiento, como as&iacute; tambi&eacute;n a la &eacute;poca de la determinaci&oacute;n), y su reglamentaci&oacute;n por medio de la ordenanza tarifaria y los decretos anteriormente mencionados s&oacute;lo gravan a la publicidad y propaganda comercial, cualquiera fuera su caracter&iacute;stica, realizada en la v&iacute;a p&uacute;blica, visible o audible desde ella, y en los establecimientos p&uacute;blicos, sujetos a la jurisdicci&oacute;n municipal (L.S. 462-138); no aparecen como inconstitucionales dado que respetan los principios del derecho p&uacute;blico local referidos a tributaci&oacute;n y tampoco lucen contrarios al r&eacute;gimen federal de recursos fiscales, ya que no contienen ni una tasa retributiva de servicios ni un impuesto an&aacute;logo a los ya que perciben la Naci&oacute;n o la Provincia.</p>
<p>Atento a los argumentos desarrollados, se estima innecesario analizar los agravios de la parte actora dirigidos a sostener que los DPP constituyen un impuesto directo cuyo objeto imponible se superpone con otros impuestos an&aacute;logos percibidos por la Naci&oacute;n (a la ganancias) y por la Provincia (sobre los ingresos brutos).</p>
<p>VII.- Legitimidad de la determinaci&oacute;n de oficio de los DPP.</p>
<p>Entrando en el an&aacute;lisis de legitimidad de las determinaciones de oficio respecto de los DPP reclamados a la actora por los ejercicios 2009, 2010, 2011 y 2012, cabe recordar algunas pautas que esta Suprema Corte ha fijado en orden a su validez cuando se realizan sobre la base de relevamientos encargados a terceros - de car&aacute;cter privado-, sin intervenci&oacute;n inmediata de funcionarios municipales.</p>
<p>En la causa "Direct TV" (L.S. 440-14) esta Sala sostuvo que, para servir de causa leg&iacute;tima al ejercicio en concreto de la potestad tributaria municipal, los relevamientos:</p>
<p>? deben identificar en forma clara los objetos publicitarios, con discriminaci&oacute;n de sus funciones;</p>
<p>? la identificaci&oacute;n del hecho imponible debe condecirse con el establecido en el CTM y en la OT anual vigente;</p>
<p>? tambi&eacute;n deben consignarse con precisi&oacute;n los datos relativos a la ubicaci&oacute;n, siendo incorrectas las referencias gen&eacute;ricas respecto del lugar, como p.ej.: la cita de intersecciones de calles en las que existen cuatro esquinas y no se precisa a cu&aacute;l de ellas corresponde.</p>
<p>A lo anterior cabe agregar lo dicho en "Embotelladora del Atl&aacute;ntico S.A." (L.S.: 444-145) referido a que es improcedente la determinaci&oacute;n del tributo por DPP hacia atr&aacute;s en el tiempo sobre la base del relevamiento de circunstancias existentes en el &uacute;ltimo a&ntilde;o.</p>
<p>VIII.- Aplicaci&oacute;n de las reglas expuestas al caso.</p>
<p>Teniendo presente las reglas y criterios jurisprudenciales referidos, frente a los hechos y antecedentes de la causa antes relatados, entiendo que corresponde hacer lugar a la demanda por cuanto:</p>
<p>a) El municipio demandado pretende dar efectos jur&iacute;dico-fiscales en forma ultra activa hacia los a&ntilde;os 2009, 2010, 2011 y 2012, a hechos constatados durante setiembre y octubre de 2007, cuando -conforme criterio expuesto en L.S. 462-138, entre otros, es improcedente la determinaci&oacute;n del tributo por DPP m&aacute;s all&aacute; del ejercicio fiscal respecto del cual fueron realizadas las tareas de detecci&oacute;n y relevamiento de los hechos susceptibles de ser gravados. Ello as&iacute; dado que, por la propia din&aacute;mica del comercio, no es razonable presumir la estabilidad en el tiempo de la publicidad y/o propaganda de una marca o producto en la v&iacute;a p&uacute;blica.</p>
<p>b) A lo anterior cabe destacar que emplazada la municipalidad a acompa&ntilde;ar los antecedentes donde se desarroll&oacute; el procedimiento administrativo precedente a esta causa y las actuaciones donde se determin&oacute;, calcul&oacute; y estableci&oacute; el tributo cuestionado (fs.80), el Municipio acompa&ntilde;&oacute; el expediente n&deg; 21597 que fue el mismo que dio lugar al reclamo sentenciado por la Sala Primera en los autos N&deg; 107.911.</p>
<p>IX.-Conclusi&oacute;n.</p>
<p>En s&iacute;ntesis, y si mis distinguidos colegas de Sala adhieren a los fundamentos antes expresados, entiendo que corresponde hacer lugar a la demanda debiendo anularse la Boleta de Deuda n&deg; 2012-02060964 que determina los DPP a cargo de la parte actora por los periodos 01 al 06 del a&ntilde;o 2009; 01 al 06 del a&ntilde;o 2010; 01 al 06 del a&ntilde;o 2011 y 01 al 04 del a&ntilde;o 2012 y que asciende a la suma de $ 98.158,11, como as&iacute; tambi&eacute;n las resoluciones y decretos ratificatorios dictados por la Municipalidad, en m&eacute;rito a las argumentaciones aqu&iacute; expuestas.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. Valerio, adhiere al voto que antecede.</p>
<p>A LA SEGUNDA CUESTION EL DR. MARIO D. ADARO, DIJO:</p>
<p>Atento los fundamentos desarrollados en la primera cuesti&oacute;n, corresponde hacer lugar a la acci&oacute;n procesal administrativa deducida a fs. 8/26 por AMX ARGENTINA S.A. y, en consecuencia, anular la Boleta de Deuda n&deg; 2012-02060964, en cuanto determina de oficio derechos de publicidad y propaganda a cargo de la actora por los periodos 01 al 06 del a&ntilde;o 2009; 01 al 06 del a&ntilde;o 2010; 01 al 06 del a&ntilde;o 2011 y 01 al 04 del a&ntilde;o 2012, la que asciende a la suma de $ 98.158,11; como as&iacute; tambi&eacute;n las resoluciones y decretos ratificatorios dictados por la Municipalidad, en m&eacute;rito a las argumentaciones anteriormente expuestas.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n el Dr. Valerio adhiere al voto que antecede.</p>
<p>A LA TERCERA CUESTION EL DR. MARIO D. ADARO, DIJO:</p>
<p>Atento como han sido resueltas las cuestiones anteriores, las costas del proceso se imponen a la parte demandada vencida (art. 36 del C.P.C. y 76 del C.P.A.).</p>
<p>Los honorarios de los profesionales de la parte actora ganadora ser&aacute;n regulados conforme lo dispuesto por los arts. 2 y 31 y cc. de la Ley de Aranceles. Conforme lo dispuesto por la Ley 5394, no corresponde regulaci&oacute;n a los profesionales que actuaron por el Estado.</p>
<p>Sobre la misma cuesti&oacute;n el Dr. Valerio, adhiere al voto que antecede.</p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS:</p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente, la Sala Segunda de la Excma. Suprema Corte de Justicia, fallando en definitiva,</p>
<p>RESUELVE:</p>
<p>1&deg;) Hacer lugar a la acci&oacute;n procesal administrativa deducida a fs. 8/26 por AMX ARGENTINA S.A. y, en consecuencia, anular la Resoluci&oacute;n n&deg; 8.815 dictada por el Honorable Concejo Deliberante de dicha Comuna as&iacute; como tambi&eacute;n de las resoluciones que la antecedieron -Boleta de Deuda n&deg; 2012-02060964, Resoluci&oacute;n n&deg; 464 de la Secretar&iacute;a de Hacienda y Turismo, Decreto n&deg; 1553 de Intendencia-, en cuanto a partir de la Boleta de Deuda determina de oficio derechos de publicidad y propaganda a cargo de la actora por los periodos 01 al 06 del a&ntilde;o 2009; 01 al 06 del a&ntilde;o 2010; 01 al 06 del a&ntilde;o 2011 y 01 al 04 del a&ntilde;o 2012, la que asciende a la suma de $ 98.158,11; en m&eacute;rito a las argumentaciones supra expuestas.</p>
<p>2&deg;) Reintegrar a la parte actora la suma de pesos noventa y ocho mil ciento cincuenta y ocho con 11/100 ($ 98.158,11) de la que da cuenta el recibo obrante a fs. 35 (fs. 35/36).</p>
<p>3&deg;) Imponer las costas a la parte demandada vencida (art. 36 del C.P.C. y 76 del C.P.A.).</p>
<p>4&deg;) Regular los honorarios profesionales de la siguiente manera: al Dr. Emilio Colombo Malnis, en la suma de pesos siete mil ochocientos cincuenta y dos ($ 7.852) y a la Dra. Cintia Elisa Gramari, en la suma de pesos siete mil ochocientos cincuenta y dos ($ 7.852), conf. arts. 2, 31 y concs. de la Ley Arancelaria.</p>
<p>5&deg;) D&eacute;se intervenci&oacute;n a ATM y a Caja Forense.</p>
<p>Reg&iacute;strese. Notif&iacute;quese. Oportunamente devu&eacute;lvanse a origen las actuaciones administrativas acompa&ntilde;adas.</p>
<p>DR. MARIO DANIEL ADARO - DR. JOS&Eacute; V. VALERIO.</p>
<p>CONSTANCIA: Se deja constancia que la presente resoluci&oacute;n no es suscripta por el Dr. OMAR ALEJANDRO PALERMO, por encontrarse en uso de licencia (art. 88 apart. III del C.P.C.C.yT.).</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
