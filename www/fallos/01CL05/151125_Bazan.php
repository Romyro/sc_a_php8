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
<!--<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">-->
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bazan</title>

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

img{display:block; margin:5px auto; /* border: thin silver solid;*/}


figure{}
 
figcaption{display:block; text-align:center; font-size:15px; font-weight:bold; }

</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">Baz&aacute;n Ricardo Antonio c/ Interacci&oacute;n A.R.T. S.A. s/ enfermedad accidente</div>
	<div class="fecha">20/12/2018</div>
	<div class="tribunal">Quinta C&aacute;mara del Trabajo de Mendoza </div>
		
	<div id="ediOrigen">
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-116678-AR | MJJ116678 | MJJ116678 </span></p>
			<p class="azul">SUPERINTENDENCIA DE SEGUROS DE LA NACION - DISOLUCI&Oacute;N Y LIQUIDACI&Oacute;N DE LA SOCIEDAD - RIESGOS DEL TRABAJO - ART - ACCIDENTE DE TRABAJO - COMPETENCIA LABORAL - DECLARACI&Oacute;N DE INCONSTITUCIONALIDAD - DEBIDO PROCESO - IGUALDAD ANTE LA LEY</p>
			<p>La creaci&oacute;n de un sistema herm&eacute;tico de reparaci&oacute;n, que a la postre deja al margen patolog&iacute;as vinculadas causalmente con la ejecuci&oacute;n del trabajo no respeta las garant&iacute;as constitucionales de los arts. 14 bis y 17 de la CN.</p>
			<p>&nbsp;</p>
			<!--<p class="centro">Cuadro Cuantificatorio<br>&nbsp;<br></p>-->
			<figure>
				<figcaption>Cuadro Cuantificatorio</figcaption>
				<img src="/fallos/01CL05/151125.png" border="0" alt="Cuadro Cuantificatorio">
			</figure>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Corresponde hacer lugar a la demanda y en consecuencia condenar a la aseguradora de riesgos de trabajo, en su car&aacute;cter de gerenciadora del Fondo de Reserva y representante de la Superintendencia de Seguros de la Naci&oacute;n, al pago de la incapacidad que padece el actor derivado de la enfermedad profesional que padece. </p>
				<p>2.-Cabe hacer lugar al planteo de inconstitucionalidad de los arts. 21, 22 y 46 de la Ley 24.557, pues la creaci&oacute;n de un sistema herm&eacute;tico de reparaci&oacute;n, que a la postre deja al margen patolog&iacute;as vinculadas causalmente con la ejecuci&oacute;n del trabajo no respeta las garant&iacute;as constitucionales de los arts. 14 bis y 17 de la CN; asimismo, la negativa de acceso a la jurisdicci&oacute;n provincial luego del rechazo del siniestro por el &oacute;rgano legislativamente obligado violenta el principio del debido proceso, la igualdad y el alterum non laedere. </p>
				<p>3.-Dado que el contenido de la demanda una acci&oacute;n por indemnizaci&oacute;n por incapacidad laboral causado por una enfermedad accidente de trabajo, los Tribunales del Trabajo de la justicia ordinaria resultan competentes para entender en reclamos derivados de la Ley de Riesgos del Trabajo y, seg&uacute;n lo dispuesto por el art 1 inc. h) del C.P.L. local, en las acciones emergentes de accidentes de trabajo y enfermedades profesionales.
				</p>
			</div>
	  </div>			
						
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
<div id="texto" class="datos"> 

<p><br><b>Fallo</b></p>
<p>En la ciudad de Mendoza, a los veinte d&iacute;as del mes de diciembre de dos mil dieciocho, en la Sala Unipersonal Nro.3 de la Excma. Quinta C&aacute;mara del Trabajo, el Dr. ANTONIO SANCHEZ REY, en cumplimiento de lo dispuesto por la ley 7062, a los efectos de dictar sentencia en autos Nro. 151.125 caratulados "BAZAN, RICARDO ANTONIO C/ INTERACCI&Oacute;N ART S.A. P/ ENFERMEDAD ACCIDENTE", MENDOZA, 20 de diciembre de 2.018.-</p> 
<p>VISTO: </p>
<p>El llamado de autos para dictar sentencia de fs. 127, de los que: </p>
<p>RESULTA: </p>
<p>A fs. 20/31 el Dr. Horacio Crescitelli, en m&eacute;rito a poder Apud. Acta para juicios que acompa&ntilde;a, otorgado por RICARDO ANTONIO BAZAN, a quien representa legalmente, promueve demanda ordinaria en contra de INTERACCI&Oacute;N ART S.A., por el cobro de la suma de $ 42.472,08, o lo que en m&aacute;s o en menos surja de la prueba a rendirse en autos y costas.- </p>
<p>Plantea la inconstitucionalidad de los arts. 6, 12, 21, 22, 46 LRT.- </p>
<p>En su relato f&aacute;ctico refiere que su mandante ingres&oacute; a trabajar en relaci&oacute;n de dependencia para su empleadora con fecha de ingreso el d&iacute;a 10 de diciembre de 1977, como chofer sin guarda, cumpliendo sus &uacute;ltimos a&ntilde;os para la firma Transporte El Plumerillo, como chofer del servicio de transporte.- </p>
<p>Manifiesta que al momento del ingreso el actor aprob&oacute; el examen preocupacional, apto.- </p>
<p>Relata las tareas desarrolladas como chofer, el estado de los asientos de las unidades, la unidad no cumpl&iacute;a con la amortiguaci&oacute;n correcta, no respetaban los b&aacute;sicos de ergonom&iacute;a por que asum&iacute;a posiciones viciosas, adem&aacute;s de todas las vibraciones de todo el cuerpo debido al mal estado de las unidades.- </p>
<p>Expresa que la Dra. Gladys S&aacute;nchez el d&iacute;a 07 de abril de 2014 le diagnostica un 10% de incapacidad, por presentar dolor dorso- lumbar, conforme certificado m&eacute;dico que acompa&ntilde;a a fs. 17/19.- </p>
<p>Funda en Derecho.- </p>
<p>Ofrece pruebas. Practica liquidaci&oacute;n.- </p>
<p>A fs.52/60 la demandada contesta, solicita su rechazo por desconocer la existencia de las afecciones denunciadas y el origen de las mismas, con costas.- </p>
<p>Destaca que el accionante no formul&oacute; denuncia ante su mandante, respecto de los padecimientos que hoy reclama, por lo que reci&eacute;n toma conocimiento con la notificaci&oacute;n de la demanda.- </p>
<p>Interpone defensa de falta de cobertura, porque s&oacute;lo las prestaciones de la LRT, son las que puede brindar su mandante.- </p>
<p>Efect&uacute;a negativas generales y particulares.- </p>
<p>Impugna el porcentaje de incapacidad.- </p>
<p>Contesta planteo de inconstitucionalidad.- </p>
<p>Ofrece pruebas. Impugna liquidaci&oacute;n.- </p>
<p>A fs. 66 el Tribunal dicta resoluci&oacute;n respecto de las inconstitucionalidades de los arts. 21, 22 y 46 LRT.- </p>
<p>A fs. 68 el Tribunal dicta el auto resolutivo de admisi&oacute;n de las pruebas ofrecidas por las partes.- </p>
<p>A fs. 76/78 obra pericia en higiene y seguridad.- </p>
<p>A fs. 105/106 se presenta PREVENCION ART SA en representaci&oacute;n de la SUPERINTENDENCIA DE SEGUROS DE LA NACI&Oacute;N, ADMINISTRADORA DEL FONDO DE RESERVA DE LA LRT.- </p>
<p>A fs. 112/114 se agrega la pericia m&eacute;dica.-- </p>
<p>A fs. 121 se fija la audiencia de la vista de la causa, la que se realiza seg&uacute;n acta agregada a fs. 125, sustanci&aacute;ndose la misma por Sala Unipersonal Nro. III conforme el art.1 de la ley 7.062 a cargo del Dr. ANTONIO SANCHEZ REY. Las partes desisten de toda prueba pendiente de producci&oacute;n. Se incorpora la totalidad de la prueba instrumental. Producen sus alegatos.- </p>
<p>A fs. 127 se llama autos para dictar sentencia.- </p>
<p>CONSIDERANDO: </p>
<p>De conformidad con lo dispuesto en el art. 69 del C.P.L. el Tribunal fija las siguientes cuestiones a resolver: </p>
<p>I.- RELACION LABORAL.- </p>
<p>La relaci&oacute;n laboral alegada por la parte actora no ha sido motivo de Litis y se encuentra debidamente probada, todo lo cual, demuestra que la parte actora se desempe&ntilde;a bajo la dependencia de la "TRANSPORTE EL PLUMERILLO S.A." en las tareas de CHOFER SIN GUARDA y en esa relaci&oacute;n se encontraba asegurada en INTERACCION ART S.A.conforme contratos brindado por la SRT seg&uacute;n copia que se adjunta y extra&iacute;do de la p&aacute;gina de la red de internet.- </p>
<p>Dado que la situaci&oacute;n tipifica como contrato de trabajo, seg&uacute;n art. 21 y conc. de la LCT y siendo el contenido de la demanda una acci&oacute;n por indemnizaci&oacute;n por incapacidad laboral causado por una enfermedad accidente de trabajo, es que este Tribunal resulta competente para intervenir en el conflicto planteado (art. 1, inc. h C.P.L.), ya que conforme el resolutivo de fs. 66, se debe decir que la cuesti&oacute;n de competencia a favor de la justicia ordinaria laboral ha quedado definitivamente zanjada. Asimismo, la Corte provincial en el caso "La Segunda A.R.T. en j.: n&ordm; 28348, Castillo.c/ Cer&aacute;mica Alberdi." dijo que es correcta la jurisprudencia que afirma que el art. 46 de la L.R.T. es inconstitucional; pronunciamiento que fuera confirmado por la Corte Nacional en autos "Recurso de hecho.en la causa Castillo A. c/ Cer&aacute;mica Alberdi S.A.".- </p>
<p>Ya se ha resuelto en anteriores pronunciamientos y precedentes de esta C&aacute;mara Laboral, junto a la jurisprudencia local, en el sentido de que los Tribunales del Trabajo de la justicia ordinaria resultan competentes para entender en reclamos derivados de la Ley de Riesgos del Trabajo Nro. 24.557 y seg&uacute;n lo dispuesto por el art 1 inc. h) del C.P.L. de esta provincia de Mendoza "en las acciones emergentes de accidentes de trabajo y enfermedades profesionales", advirti&eacute;ndose que en autos se trata de un conflicto individual, de da&ntilde;os causados al trabajador, derivado de la relaci&oacute;n o contrato de trabajo, lo que encuadra perfectamente en la disposici&oacute;n legal ut.supra indicada que delimita tambi&eacute;n la competencia material.- </p>
<p>Por lo que concluyo que las partes se encuentran vinculadas por un contrato de trabajo regido en cuanto a su desenvolvimiento por las previsiones de la LCT y amparado dentro de la normativa de la LRT.- </p>
<p>II.- PROCEDENCIA DE LA ACCION.- </p>
<p>Resta por analizar la procedencia de la presente acci&oacute;n a los fines de determinar la existencia de incapacidad reclamada.- </p>
<p>As&iacute; el actor de autos reclama por una incapacidad del 10%, conforme surge del certificado m&eacute;dico obrante a fs. 17/19, discriminada de la siguiente manera: la parte actora presenta dolor dorso lumbar que limita la movilidad de la cintura. Tiene dificultades para estar mucho tiempo sentado y bipedestaci&oacute;n prolongados. Cervicalgia acompa&ntilde;ada de cefaleas y mareos en crisis. Se acompa&ntilde;a de sinolog&iacute;a positiva en columna lumbar como la disminuci&oacute;n de la flexo-extensi&oacute;n, flexi&oacute;n lateral y la rotaci&oacute;n. Por esta patolog&iacute;a presenta 10% de incapacidad.- </p>
<p>Refiere que por las caracter&iacute;sticas de las tareas laborales que realiza el paciente, estas patolog&iacute;as deben ser consideradas enfermedad accidente.- </p>
<p>Por su parte INTERACCI&Oacute;N ART S.A. al contestar demanda refiere que no tuvo conocimiento de la enfermedad hoy denunciada hasta el momento del traslado de la demandada.- </p>
<p>Planteado as&iacute; los hechos, deber&aacute; analizarse la prueba producida en la causa a los efectos de poder resolverla.- </p>
<p>La plataforma f&aacute;ctica rese&ntilde;ada por la actora en su demanda, en cuanto al trabajo realizado, constituye una circunstancia que debe tenerse por acreditada a m&eacute;rito de la pericia en higiene y seguridad (fs. 76/78).- </p>
<p>Ahora bien a los fines de desentra&ntilde;ar el nexo de causalidad entre las tareas y las dolencias que padece el actor es necesario analizar las pruebas producidas en la causa, especialmente la pericial m&eacute;dica (fs.112/114). As&iacute;, el experto luego del examen f&iacute;sico del actor y de las consideraciones m&eacute;dico legales, concluye que el actor sufre de una LUMBOCI&Aacute;TICA DERECHA POST TRAUM&Aacute;TICA, que generan una incapacidad parcial y permanente del 10%.- </p>
<p>En consecuencia de acuerdo al dictamen efectuado por el perito m&eacute;dico de la causa, fue claro y preciso en sus conclusiones por lo que el Tribunal entiende que corresponde atenerse al mismo, toda vez que en este pronunciamiento el experto no se ha basado en meras abstracciones para emitir su dictamen sino que ha suministrado los antecedentes, explicaciones y estudios que justifican con razonable convicci&oacute;n sus opiniones las que encuentran un adecuado soporte t&eacute;cnico-cient&iacute;fico a los t&eacute;rminos de lo dispuesto en el art 192 del CPC, aplicable seg&uacute;n la remisi&oacute;n ordenada en el art 108 del CPL.- </p>
<p>El Decreto N&ordm; 658/96 refiere a los agentes: "posiciones forzadas y gestos repetitivos en el trabajo I y II"; el actor ha planteado la inconstitucionalidad del art. 6, apartado 2&ordm; de la LRT.- </p>
<p>Cito los autos N&ordm; 22.418 - "CEPEDA, RICARDO LUIS c/ MAPFRE ACONCAGUA A.R.T. S.A. p/ Indemnizaci&oacute;n enfermedad accidente, originario de la Primera C&aacute;mara del Trabajo de la 3&ordf; Circunscripci&oacute;n Judicial de Mendoza: "En efecto, el dise&ntilde;o originario fue modificado por el Decreto 1278/00 que estableci&oacute; la posibilidad de la inclusi&oacute;n de afecciones no contempladas en el listado, flexibilizando el sistema en la medida en que estas enfermedades incapacitantes fueren provocadas por causa directa e inmediata del trabajo. Si bien la apertura fue colocada legislativamente en poder de las comisiones m&eacute;dicas, con fundamento en el constitucional derecho de acceso a la jurisdicci&oacute;n, se advirti&oacute; que nada impide que esa comprobaci&oacute;n a los efectos de la inclusi&oacute;n de la afecci&oacute;n sea verificada en la instancia judicial.- Ese temperamento es el que la SCJ de la Provincia autoriz&oacute; en los autos N&ordm;72.153 "Borecki, Eduardo en j.29.273 .c/IMPSA p/ Enf. Acc.s/ Cas" del 17/10/02 inscripto en LS 313-057, confirmando el dictum del a-quo y calificando de irrazonable la prohibici&oacute;n de considerar no resarcibles a las enfermedades no incluidas en el listado, en tanto niega la reparaci&oacute;n de un da&ntilde;o que es imputable a una persona, lo que arremete el criterio de l&oacute;gica elemental, presupuesto de la vida comunitaria.- La creaci&oacute;n de un sistema herm&eacute;tico de reparaci&oacute;n, que a la postre deja al margen patolog&iacute;as vinculadas causalmente con la ejecuci&oacute;n del trabajo no respeta las garant&iacute;as constitucionales de los arts. 14 bis y 17 de la CN.- Asimismo la negativa de acceso a la jurisdicci&oacute;n provincial luego del rechazo del siniestro por el &oacute;rgano legislativamente obligado violenta el principio de l debido proceso (art. 18 CN), la igualdad (art.16 CN) y el alterum non laedere (art. 19 CN), am&eacute;n de que la irrazonabilidad antes mencionada arrasa con el art. 28 de la Carta Magna, desde que bajo el pretexto de reglamentar se conculcan derechos fundamentales del sujeto que debe estar especialmente protegido. Por estas consideraciones debe declararse la inconstitucionalidad del art. 6 inc.2 in fine de la LRT.- En consecuencia, declaro inconstitucional el apartado 2&deg; del art. 6 de la LRT.- </p>
<p>Respecto de la cuantificaci&oacute;n de la indemnizaci&oacute;n, haciendo aplicaci&oacute;n del art. 14 inc. 2 a), la prestaci&oacute;n a percibir por el actor ser&iacute;a un pago &uacute;nico cuya cuant&iacute;a ser&aacute; igual a 53 veces el valor del ingreso base mensual, multiplicado por el porcentaje de incapacidad y por el coeficiente que resulte de dividir el n&uacute;mero 65 por la edad del damnificado a la fecha de la primera manifestaci&oacute;n invalidante, por lo que traducido en n&uacute;meros ser&iacute;a, tomando el porcentaje de incapacidad otorgado por el perito de la causa (10%), el ingreso base mensual denunciado por el actor $ 7.560, el coeficiente de edad (65/60) 1.06, arroja como resultado la suma de $ 42.472,08.- </p>
<p>Resoluci&oacute;n 3/2014, en el art.2 establece que para el per&iacute;odo comprendido entre el 01/03/2104 y el 31/08/2014 inclusive, la indemnizaci&oacute;n que corresponda por aplicaci&oacute;n del art&iacute;culo 14 inc. 2 apartados a) y b) de la ley 25.557 y sus modificatorias, no podr&aacute; ser inferior a PESOS QUINIENTOS VEINTIUN MIL OCHOCIENTOS OCHENTA Y TRES ($ 521.883) por el porcentaje de incapacidad.- </p>
<p>Ahora bien, haciendo aplicaci&oacute;n de esta norma al caso de autos, atento estar comprendido en el periodo previsto y en la normativa citada, al actor le corresponde un monto de $ 52.188,30 ($521.883*10%) conforme resoluci&oacute;n 3/2014.- </p>
<p>Tambi&eacute;n corresponde la aplicaci&oacute;n del art. 3 de la ley 26.773 o sea la suma de $ 10.437,60.- </p>
<p>Como consecuencia de lo expuesto y normas legales citadas, corresponde hacer lugar a la demanda y en consecuencia condenar a la aseguradora de riesgos de trabajo PREVENCI&Oacute;N ART S.A. en su car&aacute;cter de gerenciadora del Fondo de Reserva y representante de la Superintendencia de Seguros de la Naci&oacute;n, al pago de la incapacidad que padece el actor derivado de la enfermedad profesional que padece seg&uacute;n surge de los antecedentes rese&ntilde;ados por las partes, instrumentales incorporadas a la causa, y pruebas producidas, por el total de la suma de PESOS CINCUENTA Y DOS MI CIENTO OCHENTA Y OCHO CON 3/100, extra&iacute;da de la cuantificaci&oacute;n indemnizatoria determinada ut supra de la presente sentencia y que se ha basado en la pericia m&eacute;dica que se ha efectuado en los autos.- </p>
<p>III.- INTERES Y COSTAS.- </p>
<p>En cuanto a los intereses a aplicar, si bien este Tribunal, ya hab&iacute;a cambiado su criterio, en base al "tipo de tasa de inter&eacute;s aplicable", conforme lo expresamente dispuesto en el reciente fallo dictado por la SCJMza en fecha 15-05-17, autos N&deg; CUIJ: 13-00844567-7/1((010404-26349)), "GALENO ART SA EN J: "26349 CRUZ, PEDRO JUAN C/ MAPFRE A.R.T. S.A.-P/ ACCIDENTE" (26349) P/ RECURSO EXT.DE CASACI&Oacute;N", donde segu&iacute;a la aplicaci&oacute;n de tasa regulatoria de inter&eacute;s conforme "tasa para pr&eacute;stamos de libre destino a 36 meses del B.N.A. vigente seg&uacute;n el per&iacute;odo de devengamiento de las utilidades que corresponda", dicho criterio fue sustentado por nuestro m&aacute;ximo Tribunal de Justicia Provincial.- </p>
<p>Ahora bien, este nuevo criterio adoptado, se encuentra ratificado formalmente con el resultado del reciente FALLO PLENARIO dictado por la SCMza, por el cual se deja de aplicar el Fallo Plenario Aguirre, que establec&iacute;a Tasa Activa, y ahora dispuso por mayor&iacute;a, ya que hubo votos divididos, que a partir del mismo corresponde la Tasa para pr&eacute;stamo a Libre Disponibilidad a 36 meses del BNA, conforme el Fallo Plenario CUIJ: 13-00845768-3/1((010404-28144)) CITIBANK N.A EN J: " 28144 LENCINAS, MARIANO C/ CITIBANK N.A.P/ DESPIDO" P/ REC.EXT.DE INSCONSTIT-CASACI&Oacute;N , por lo que se admite dicha tasa en este caso concreto, debi&eacute;ndose aplicarse desde la fecha del certificado m&eacute;dico de parte 07 de abril del 2014.- </p>
<p>En consecuencia a los efectos de efectuar el c&aacute;lculo pertinente, deber&aacute; remitirse a los Contadores de C&aacute;mara a fin de que practiquen liquidaci&oacute;n, una vez que se encuentre firme la presente sentencia.- </p>
<p>Las costas del presente proceso deben ser impuestas a la parte demandada vencida (art 31 CPL y 36 del CPC).- </p>
<p>Con lo que se dio por terminado el acto, pas&aacute;ndose a dictar sentencia, la que a continuaci&oacute;n se inserta: </p>
<p>MENDOZA, 20 de diciembre de 2.018.- </p>
<p>Por todo lo expuesto la Sala III del Tribunal, </p>
<p>RESUELVE: </p>
<p>I.- Declarar la competencia del Tribunal para intervenir en la presente causa.- </p>
<p>II.- Hacer lugar al planteo de inconstitucionalidad formulado por la parte actora y en consecuencia declarar la inconstitucionalidad de los arts. 21, 22 y 46 de la ley 24.557.- </p>
<p>III.- Hacer lugar a la demanda interpuesta y en consecuencia condenar a PREVENCI&Oacute;N ART S.A.en su car&aacute;cter de gerenciadora del Fondo de Reserva y representante de la Superintendencia de Seguros de la Naci&oacute;na pagar al actor Sr. RICARDO ANTONIO BAZAN, la suma de PESOS CINCUENTA Y DOS MIL CIENTO OCHENTA Y OCHO CON 30/100 ($ 52.188,30), con m&aacute;s el inter&eacute;s legal seg&uacute;n lo decidido en el tercer punto de los considerandos en el plazo de CINCO D&Iacute;AS de firme la presente.- </p>
<p>IV.- Imponer las costas a la parte demandada vencida. (art 31 del CPL y 36 del CPC).- </p>
<p>V.- Diferir la regulaci&oacute;n de los honorarios profesionales hasta el momento de practicar liquidaci&oacute;n definitiva por Contadur&iacute;a de C&aacute;maras.- </p>
<p>REGISTRESE, NOTIFIQUESE y h&aacute;gase saber a A.T.M., Caja Forense, Colegio de Abogados y Procuradores de Mendoza y a la Oficina de Homologaci&oacute;n y Visado de la Superintendencia de Riesgos del Trabajo en cuanto por ley corresponda. FDO. DR. ANTONIO S&Aacute;NCHEZ REY. JUEZ DE C&Aacute;MARA.- </p>
<p>DR. ANTONIO VICENTE SANCHEZ REY </p>
<p>Camarista</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
