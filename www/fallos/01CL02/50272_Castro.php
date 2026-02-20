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
<title>Castro</title>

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
	<div class="expediente">CASTRO RAM&Oacute;N RODOLFO C/ EXPERTA A.R.T. S.A. </div>
	<div class="fecha">15/08/2018</div>
	<div class="tribunal">SEGUNDA C&Aacute;MARA DEL TRABAJO DE MENDOZA</div>
		
	<div id="ediOrigen">

		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-113607-AR | MJJ113607 | MJJ113607 </span></p>
			<p class="azul">RELACI&Oacute;N DE CAUSALIDAD - ENFERMEDAD ACCIDENTE - EXCEPCI&Oacute;N DE PRESCRIPCI&Oacute;N - HIGIENE Y SEGURIDAD EN EL TRABAJO - DECLARACI&Oacute;N DE INCONSTITUCIONALIDAD</p>
			<p>Relaci&oacute;n de causalidad entre las enfermedades auditiva y de columna que padece el actor, y las tareas de tractorista desarrolladas para la demandada.</p>
			<p>&nbsp;</p>
			<p class="centro">Cuadro Cuantificatorio&nbsp;<br><img src="/fallos/01CL02/50272.png" border="0"  ></p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p> 1.-Corresponde acoger la demanda por enfermedad deducida, pues se prob&oacute; el nexo de causalidad entre las tareas de tractorista desarrolladas por el actor y los padecimientos de columna y auditivos que detenta; y si bien alega la demandada la culpa del actor por no utilizar elementos de seguridad, la pericial en higiene rendida da cuenta de la carencia de protecci&oacute;n otorgada por la empleadora para el desempe&ntilde;o de las tareas.</p>
				<p> 2.-La relaci&oacute;n de causalidad entre las dolencias y el accidente o trabajo ejecutado por el dependiente es un concepto jur&iacute;dico, cuya construcci&oacute;n y confirmaci&oacute;n, en relaci&oacute;n con los hechos acreditados de la causa, corresponde a la jurisdicci&oacute;n. </p>
				<p>3.-La acci&oacute;n no se encuentra prescripta, pues el actor fue dado de alta sin determinar incapacidad, y desde la certificaci&oacute;n que determin&oacute; sus dolencias incapacitantes y la fecha de interposici&oacute;n de la acci&oacute;n no hab&iacute;an transcurrido los dos a&ntilde;os. 			</p>
			</div>
	  </div>
		
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
<div id="texto" class="datos">
<p> <br><b>Fallo</b></p>
<p>&nbsp;</p>
<p>En la Ciudad de Mendoza, a los quince d&iacute;as del mes de agosto de 2018 (15/08/2018), se constituye en SALA UNIPERSONAL de la Excma. C&aacute;mara Segunda del Trabajo la Dra. Norma Liliana Llatser, con el objeto de dictar sentencia en los autos N&deg; 13-01942096-9 (010402-50272), caratulados: "CASTRO, RAMON RODOLFO C/EXPERTA ART SA P/ENF.ACC.", de los que </p>
 <p>RESULTA: </p>
<p>I.- A fs. 20/27 inicia demanda el Sr. Ram&oacute;n Rodolfo Castro contra La Caja ART a fin que se lo condene a pagar la suma de $223.370 en concepto de indemnizaci&oacute;n por enfermedad, o lo que en m&aacute;s o menos surja de la prueba. Relata que ingres&oacute; a trabajar para la empresa Vargas Ariz&uacute; S.A en abril de 1991 como tractorista, bajo CCT 154/91. Destaca que al momento del ingreso estaba apto, sin dolencias y que nunca recibi&oacute; protecci&oacute;n adecuada para la realizaci&oacute;n de las tareas. Describe que durante m&aacute;s de 22 a&ntilde;os realiz&oacute; diversas tareas, expuesto a labores f&iacute;sicas exigentes, por largas jornadas; que manejaba el tractor en tareas de desmalezado, restrillado, fumigaci&oacute;n en terrenos desnivelados, que produce constantes vibraciones del veh&iacute;culo que repercuten en su columna. Detalla que los asientos eran antiergon&oacute;micos y la direcci&oacute;n muy dura. Destaca que no recibi&oacute; protecci&oacute;n ni le realizaron los controles m&eacute;dicos peri&oacute;dicos. Se&ntilde;ala que tambi&eacute;n estuvo sometido a fuertes y constantes ruidos, lo que afect&oacute; su audici&oacute;n. Precisa que consult&oacute; a un especialista Dr. Hugo Jacinto Russ&oacute;, que a base de la revisaci&oacute;n m&eacute;dica y estudios complementarios, determin&oacute; en fecha 10/09/13 que el actor padece limitaci&oacute;n en la movilidad e impotencia funcional de columna lumbar e hipoacusia, por lo que presenta una incapacidad del 45,18%. Afirma que las patolog&iacute;as encuadran en el art. 6, inc. 2 de la LRT; en subsidio pide la inconstitucionalidad del art. 6, inc 2 y 9 de la ley 26.773 Pide la inconstitucionalidad de los arts. 8, 21, 22 y 46 de la LRT; planteos que funda frondosamente.Funda en derecho. Concreta montos y rubros. Pide la inconstitucionalidad de la ley 7198. Ofrece prueba. </p>
<p>A fs. 29 se ordena correr traslado de la demanda; a fs. 36/44 comparece y contesta la demandada. Formula negativa general y especial. Como realidad f&aacute;ctica, sostiene que el actor no sufre enfermedad profesional alguna, ni ha padecido en su trabajo las vicisitudes que describe en la demanda y que hayan alterado su salud; sostiene que si alguna afecci&oacute;n padece es debido a su exclusiva culpa, al no usar los elementos de seguridad. Rechaza que presente una incapacidad del 45,18%. Califica de dudoso el certificado m&eacute;dico. Niega la dolencia y el nexo causal. Cita jurisprudencia. Opone defensa de falta de acci&oacute;n y de legitimaci&oacute;n pasiva. Describe el alcance de las obligaciones de la ART. Formula consideraciones respecto de la afecci&oacute;n columnaria y de la hipoacusia. Contesta los planteos de inconstitucionalidad de la ley 24.557. Solicita la aplicaci&oacute;n de la leyes 24307 y 24432. Impugna liquidaci&oacute;n. Plantea prescripci&oacute;n dado que el 21/09/01 el actor denuncia un accidente con dolencia en la columna lumbar, por la que se le da el alta m&eacute;dica el 26/09/01. Formula reserva de repetici&oacute;n. Solicita aplicaci&oacute;n de la ley 24.432. Impugna documental. Ofrece prueba. Formula reserva de caso federal. </p>
<p>A fs. 48 y vta. el actor contesta el traslado del art. 47 del C.P.L., se opone a la intervenci&oacute;n de la Comisi&oacute;n M&eacute;dica. Pide admisi&oacute;n de pruebas. </p>
<p>A fs. 49 se corre vista a Fiscal&iacute;a de C&aacute;maras para que dictamine respecto de los planteos de inconstitucionalidad deducidos; dictamen que se agrega a fs. 50 y vta. A fs. 54 y vta obra el auto de admisi&oacute;n de pruebas. A fs. 76/78 obra la pericia contable, impugnada por la demandada a fs. 103, contestadas a fs. 134/139; a fs. 109/110 obra informe de la SRT; A FS. 112/119 informe de OSPAV; a fs. 120/124 se agrega la pericia m&eacute;dica, observada por la demandada a fs.129/132; a fs. 142/151 informe AFIP. A fs. 156 la demandada informa cambio de denominaci&oacute;n social a "EXPERTA ART SA.". A fs. 166/181 la demandada acompa&ntilde;a documentaci&oacute;n. A fs. 191/194 corre la pericia en higiene y seguridad. A fs. 203 reconoce contenido y firma del certificado m&eacute;dico el Dr. Hugo Russo. </p>
<p>A fs. 210 se fija audiencia de Vista de Causa. A fs. 212 obra acta de audiencia de vista de causa; se llaman los autos para dictar sentencia. </p>
<p>De conformidad con lo dispuesto en el Art. 69 del C.P.L. el tribunal se plantea las siguientes cuestiones a resolver: </p>
<p>PRIMERA CUESTI&Oacute;N: Existencia de la relaci&oacute;n laboral? </p>
<p>SEGUNDA CUESTI&Oacute;N: Procedencia de los rubros reclamados? </p>
<p>TERCERA CUESTI&Oacute;N: Costas? </p>
<p>A LA PRIMERA CUESTI&Oacute;N LA DRA. NORMA LILIANA LLATSER DIJO: </p>
<p>A fin de completar el panorama probatorio, a continuaci&oacute;n se transcribe la totalidad de la prueba oral rendida en la audiencia de Vista de Causa: </p>
<p>Absoluci&oacute;n actor Castro Ram&oacute;n Rodolfo DNI 10.205.021 </p>
<p>1. Para que jure como es verdad que la caja cumpli&oacute; con todas sus obligaciones legales. RESPONDE SI </p>
<p>2. Para que jure como es verdad que EN EL A&Ntilde;O 2015 comenz&oacute; a trabajar en otra empresa, RESPONDE NO </p>
<p>3. Para que jure como es verdad que la empresa en la que trabaj&oacute; se llama Tierras Altas, RESPONDE SI DESPUES LE CAMBIARON EL NOMBRE PERO YO EN EL RECIBO DECIA VARGAS ARIZU </p>
<p>4. Para que jure que no conoce al Dr. Vargas Arizu, RESPONDE NO </p>
<p>5. Para que jure que en el a&ntilde;o 2011 ya sent&iacute;a problemas columnarios, RESPONDE SI </p>
<p>6. Para que jure que asist&iacute;a a consultas m&eacute;dicas, RESPONDE ME LLEVARON A FISIOTERAPIA Y A LOS DIEZ DIAS VOLV&Iacute; A TRABJAR. </p>
<p>Testigos ofrecidos por la parte actora </p>
<p>Penida Sebasti&aacute;n Arnaldo DNI 30.212.647 </p>
<p>&iquest;Conoce Ud. al Sr.Castro Ram&oacute;n?, si, &iquest;de d&oacute;nde lo conoce?, compa&ntilde;eros de trabajo en la finca Vargas Arizu, &iquest;tiene alg&uacute;n grado de amistad o parentesco?, no, &iquest;se deben algo entre ustedes?, no, &iquest;alg&uacute;n inter&eacute;s en el resultado de este juicio?, no, &iquest;a la demandada EXPERTA A.R.T. S.A. la conoce?, si , &iquest;se deben algo o tienen alg&uacute;n juicio pendiente?, no, &iquest;sabe si Vargas Arizu cambio de nombre?, si, &iquest;y a ustedes en el sobre sigue figurando la vieja empresa?, si figura Vargas Arizu, &iquest;hoy como se llama?, Tierras altas, &iquest;que lo vio hacer al actor?, es tractorista, pasar rastra, enganchar implementos, curar, &iquest;c&oacute;mo son los caminos por donde circula el tractor?, caminos con acequias y surcos se va moviendo todo nunca va derecho, &iquest;ha hecho Ud. Tarea de tractorista?, si cuando ellos estaban de vacaciones yo hacia esa labor, &iquest;c&oacute;mo era andar en el tractor?, son tractores feos no tenias suspensi&oacute;n, son tractores duros y viejos, cuando uno va arriba hay mucho ruido del ca&ntilde;o de escape esta a los pies no se escucha ni el tel&eacute;fono es un sonido ensordecedor, &iquest;como era el camino? , irregular, si se sent&iacute;a en la cintura, espalda y tambi&eacute;n en la rodilla, &iquest;cuando entro Ud.? , yo entr&eacute; en el 2004 y el actor ya era tractorista de antes, &iquest;sabe si la A.R.T. fue a medir el ruido?, no ha ido, &iquest;le dan curso de higiene o manejo?, no, &iquest;cu&aacute;nto puede pesar una maquina de sulfatar?, son pesad&iacute;simas est&aacute; arriba de los 100kg, &iquest;alguna vez le dijeron como ten&iacute;a que agacharse? , no, &iquest;cuando conoci&oacute; al actor escuchaba bien?, no escuchaba muy bien, se quejaba pero andaba con sordina se las compraba &eacute;l no se la daban, &iquest;Ud. Sigue trabajando en la firma? si, en el 2004 cuando Ud. Empez&oacute; a trabajar &iquest;el actor se quejaba de alg&uacute;n dolor? siempre tuvo problemas de la espalda y de la cintura, &iquest;faltaba a trabajar?, no nunca. </p>
<p>Fr&iacute;as Miguel &Aacute;ngel DNI 12.123.105 </p>
<p>&iquest;Conoce Ud. al Sr.Castro Ram&oacute;n?, si, &iquest;de d&oacute;nde lo conoce?, si trabajamos en la finca &eacute;ramos compa&ntilde;eros de trabajo, &iquest;tiene alg&uacute;n grado de amistad o parentesco?, no, &iquest;se deben algo entre ustedes?, no, &iquest;alg&uacute;n inter&eacute;s en el resultado de este juicio?, no, &iquest;a la demandada EXPERTA A.R.T. S.A. la conoce?, si era la A.R.T. que ten&iacute;amos en la finca , &iquest;se deben algo o tienen alg&uacute;n juicio pendiente?, no, &iquest;lo ha visto trabajar al actor?, si , &iquest;qu&eacute; tareas lo vio hacer?, en el tractor en la finca ,vi&ntilde;a y frutales siempre arriba del tractor, &iquest;Ud. Que tareas realizaba?, tambi&eacute;n soy tractorista, &iquest;en que consiste eso?, enganchar lo elementos y se cruza acequias y surcos y todo el d&iacute;a en movimiento y con mucho ruido muy cerca del o&iacute;do, &iquest;les daban elementos de seguridad?, nos daban ropa y zapatos de seguridad, &iquest;los tractores ten&iacute;an amortiguaci&oacute;n?, no, los tractores no tienen amortiguaci&oacute;n solo tiene una silla r&iacute;gida y permanentemente movi&eacute;ndose, &iquest;alguna vez la aseguradora fue a la finca?, a nosotros nunca nos preguntaron nada no s&eacute; si habr&aacute;n ido a la oficina, &iquest;cu&aacute;ntas hect&aacute;reas tiene la finca?, 49, &iquest;c&oacute;mo es el trabajo?, es permanente porque hay que mover la tierra y curar, &iquest;c&oacute;mo se curaba?, hay que enganchar la maquina al tractor, &iquest;usaban rastra?, si us&aacute;bamos la lanza para engancharla al tractor y eso era muy pesado, &iquest;cu&aacute;ntas horas la d&iacute;a hac&iacute;an la tarea?, cuatro y cuatro, &iquest;hay alguna &eacute;poca que se trabajaba mas horas?, cuando se hacen las horas extras, &iquest;qui&eacute;nes hac&iacute;an el mantenimiento del tractor?, lo hace un mismo por ejemplo soldar, cambiar una rueda, si es delantera se pone el gato se sacan los tornillos y la trasera es m&aacute;s pesada y tenemos llaves especiales y la ayudamos con un ca&ntilde;o para poder hacer m&aacute;s fuerza, &iquest;tienen que agacharse?, si algunas veces s&iacute;, &iquest;el aceite quien se lo pon&iacute;a a los tractores?, nosotros , vienen tarros de 20 litros y con otro tarro m&aacute;s chico seva sacando para echarle al motor, &iquest;el ruido del motor es fuerte?, si porque cuando trabaja va haciendo fuerza, &iquest;la empresa le da sordina?, no, &iquest;cuando Ud. Est&aacute; en el tractor puede hablar con el compa&ntilde;ero?, no se escucha nada ni el tel&eacute;fono si alguien quiera hablar con uno hay que para el tractor, &iquest;el Sr. Castro sigue trabajando?, no &eacute;l hace dos a&ntilde;os que dej&oacute; de trabajar, &iquest;mientras el actor trabajaba se quejaba de alguna dolencia f&iacute;sica?, si de la cintura, &iquest;a partir de cu&aacute;ndo se quejaba de la cintura?, no me acuerdo, &iquest;el actor faltaba a trabajar por los dolores de cintura?, no nunca faltaba, &iquest;cu&aacute;ntos tractores hay en la finca?, hay dos tractores, &iquest;trabajan al mismo tiempo?, si hay temporadas que trabajamos al mismo tiempo, &iquest;cu&aacute;ndo lo co noci&oacute; al Sr. Castro?, yo entre a la finca en 1996 y el ya estaba trabajando ah&iacute;, &iquest;en esa &eacute;poca el actor escuchaba bien?, y no muy bien, &iquest;en esa &eacute;poca ase quejaba de la columna?, no de la columna no, de la cintura. </p>
<p>El v&iacute;nculo laboral invocado por el actor en su demanda queda acreditado por los recibos de sueldo adjuntados con la demanda (fs. 6/16), la pericial contable de fs. 76/78 y 139 y ss y las testimoniales precedentemente transcriptas, en consecuencia queda probada la efectiva prestaci&oacute;n del servicio en la categor&iacute;a de tractorista, desempe&ntilde;ada para su empleadora Vargas Ariz&uacute; S.A. (Art. 45 in fine CPL). </p>
<p>Por otro lado la parte actora plante&oacute; la inconstitucionalidad de diversos art&iacute;culos, entre ellos de los arts. 8, 21, 22 y 46 de la L.R.T. N&deg; 24.557, a efectos de atribuir competencia al Tribunal en raz&oacute;n de la materia. La demandada, cuestion&oacute; la competencia. </p>
<p>Este Tribunal reiteradamente ha emitido pronunciamiento sobre el tema en cuesti&oacute;n reafirmando que dichas normas (arts.8, 21, 22, 46 y conc.) contienen la asignaci&oacute;n indebida de facultades jurisdiccionales al PEN a trav&eacute;s de las comisiones m&eacute;dicas previstas en la LRT N&deg; 24.557; como tambi&eacute;n claramente afectan la garant&iacute;a del "debido proceso" y el principio constitucional del "juez natural", al asignarle competencia, en instancia de revisi&oacute;n, a los Tribunales Federales. </p>
<p>Por tal motivo y en m&eacute;rito a la brevedad remito a los numerosos antecedentes obrantes en este Tribunal y claramente expresados, entre otros, en los autos N&deg; 36.357 - "Miranda, Gustavo c/ Provincia ART p/ acc."; 31.230 - "G&oacute;mez, Osvaldo c/ Arnaldo Etchart S.A." (25/06/2010); 40.271 - "Larrain, Guillermo Fabi&aacute;n c/ Mapfre Argentina ART S.A. p/ Dif. Indemn." (23/11/2010); 35.540 - "L&oacute;pez, Oscar Luis c/ Provincia ART S.A p/ Enfermedad Accidente" (09/12/2010). </p>
<p>En conclusi&oacute;n, de acuerdo con los criterios expuestos, que tambi&eacute;n hallan sustento en diversos pronunciamientos de la SCJM (autos N&deg; 72.153 - "Borecki E. en j: 29.273. p/ enf. Acc. s/ cas."); dictamen de Fiscal&iacute;a de C&aacute;maras de fs. 50 y vta., que resultan v&aacute;lidos para sostener la inconstitucionalidad de los arts. 8, 21, 22 y 46 de la LRT; con lo cual la pretensi&oacute;n del actor encuadra en las previsiones del art. 1 inc. h) del C.P.L., resultando competente el Tribunal para entender en la presente causa que deber&aacute; sustanciar en esta Jurisdicci&oacute;n. </p>
<p>Consecuente con lo expresado, queda acreditado el car&aacute;cter de Experta ART SA, como aseguradora de riesgos del trabajo contratada por la empleadora, conforme surge de la pericial contable rendida en autos (fs.76/78 y 134/139), en la cual el Sr.Castro estuvo asegurado, en consecuencia legitimada pasiva de esta acci&oacute;n. </p>
<p>Planteo de prescripci&oacute;n </p>
<p>Previo ingresar al tratamiento de la Segunda Cuesti&oacute;n, corresponde expedirnos sobre el planteo de prescripci&oacute;n interpuesto por la demandada. </p>
<p>En su contestaci&oacute;n plantea la prescripci&oacute;n de la acci&oacute;n, dado que el 21/09/01 el actor denuncia un accidente con dolencia en la columna lumbar, por la que se le da el alta m&eacute;dica el 26/09/01. Por tal raz&oacute;n desde esa fecha hasta la interposici&oacute;n de la demanda ha transcurrido m&aacute;s de dos a&ntilde;os. </p>
<p>La actora en la contestaci&oacute;n del traslado del art. 47 nada dice al respecto. </p>
<p>En estas circunstancias corresponde resolver la excepci&oacute;n. No resulta controvertido que el actor haya realizado una denuncia de accidente en la fecha que se&ntilde;ala la demandada y que se le haya dado el alta el 26/09/01, sin embargo no se le determin&oacute; incapacidad alguna (ver fs. 110). </p>
<p>Surge por otro lado acreditado, que el actor concurri&oacute; al Dr. Russo quien certific&oacute; que "debido a las caracter&iacute;sticas de su trabajo, por la sobreutilizaci&oacute;n, sobrecarga y movimientos repetitivos de la columna vertebral, como la acci&oacute;n de vibraciones de cuerpo entero, que le han ocasionado afecciones relacionadas con el trabajo a trav&eacute;s del desarrollo de su actividad laboral . son causas importantes de los trastornos lumbares." Asimismo refiere que "debe tenerse en cuenta la p&eacute;rdida auditiva como consecuencia de estar expuesto a una mayor intensidad de ruido en el puesto de trabajo". Concluye que presenta un 45,18% de incapacidad. Certificado extendido el 10/09/13 y reconocido por el m&eacute;dico a fs. 203. </p>
<p>De la valoraci&oacute;n de la totalidad de la prueba incorporada, me lleva a concluir que la acci&oacute;n no se encuentra prescripta; el Sr.Castro fue dado de alta sin determinar incapacidad; por otro lado es preciso se&ntilde;alar que en el reclamo de autos la pretensi&oacute;n, lo es por entender que las tareas le provocaron una enfermedad, as&iacute; tambi&eacute;n surge de la certificaci&oacute;n que el galeno reconoci&oacute;. Todo lo cual, indica que al interponer la demanda no se encontraba prescripta su acci&oacute;n, en raz&oacute;n que desde la certificaci&oacute;n que determin&oacute; sus dolencias incapacitantes y la fecha de interposici&oacute;n de la acci&oacute;n no hab&iacute;an transcurrido los dos a&ntilde;os. </p>
<p>El Superior Tribunal de Justicia respecto al instituto de la prescripci&oacute;n sostuvo: "La ley 24.557 prev&eacute; en el art.44 de modo gen&eacute;rico que el momento de computar la prescripci&oacute;n de las acciones emergentes de la contigencia laboral es desde que la prestaci&oacute;n es debida. Por lo tanto hay que acudir a la ley en punto a la definici&oacute;n de las contingencias y del tipo de prestaciones para definir en cada caso concreto cuando es debida la prestaci&oacute;n sea en dinero, o sea en especie, pero ya no existir&aacute; normativamente un criterio &uacute;nico y uniforme o un concepto general, sino que depender&aacute; del an&aacute;lisis de cada caso en concreto. Expte.: 72845 - VERA, JUAN CARLOS EN J: VERA, J.C. TERMAS VILLAVICENCIO S.A.I.C. ENF.ACCID. - CASACI&oacute;NFecha: 26/08/2002 - SENTENCIA Tribunal: SUPREMA CORTE - SALA N&deg; 2Magistrado/s: Nanclares - B&ouml;hm - Salvini Ubicaci&oacute;n: LS311-119. </p>
<p>Y en autos 100.017, carat.: "Pissimenti, Alejandro Javier en J 22.754, Pissimenti, Alejandro Javier c/ Asociart ART p/enf s/inc. Cas.", precis&oacute;: "Es decir, la determinaci&oacute;n del grado definitivo de incapacidad genera el derecho de accionar (deja expedita la acci&oacute;n al trabajador enfermo) y al tratarse el caso en estudio de una IPP (art.14.1.a) de pago &uacute;nico, a los fines de la prescripci&oacute;n el plazo cuenta desde la determinaci&oacute;n definitiva de la incapacidad esto es en el sub-lite desde el 20/05/10 y la demanda fue iniciada el 2/6/2010, por lo que el reclamo a esta fecha no esta prescripto." (17/09/14). </p>
<p>En consecuencia, la acci&oacute;n no se encuentra prescripta. AS&Iacute; VOTO </p>
<p>A LA SEGUNDA CUESTI&Oacute;N LA DRA. NORMA LILIANA LLATSER DIJO: </p>
<p>Acreditada la existencia de la relaci&oacute;n de trabajo, corresponde el tratamiento del reclamo formulado por el actor, el que consiste en el pago de una indemnizaci&oacute;n por incapacidad parcial y permanente derivada de las dolencias que expresa padecer como consecuencia de las tareas desempe&ntilde;adas para su empleadora Vargas Arizu. </p>
<p>Sostuvo el actor ingreso estaba apto, sin dolencias y que nunca recibi&oacute; protecci&oacute;n adecuada para la realizaci&oacute;n de las tareas; durante m&aacute;s de 22 a&ntilde;os realiz&oacute; diversas tareas, expuesto a labores f&iacute;sicas exigentes, por largas jornadas; que manejaba el tractor en tareas de desmalezado, restrillado, fumigaci&oacute;n en terrenos desnivelados, que produce constantes vibraciones del veh&iacute;culo que repercuten en su columna. Detalla que los asientos eran antiergon&oacute;micos y la direcci&oacute;n muy dura. Destaca que no recibi&oacute; protecci&oacute;n ni le realizaron los controles m&eacute;dicos peri&oacute;dicos. Se&ntilde;ala que tambi&eacute;n estuvo sometido a fuertes y constantes ruidos, lo que afect&oacute; su audici&oacute;n. En consulta con el Dr. Hugo Jacinto Russ&oacute;, &eacute;ste determin&oacute; en fecha 10/09/13 que el actor padece limitaci&oacute;n en la movilidad e impotencia funcional de columna lumbar e hipoacusia, por lo que presenta una incapacidad del 45,18%. </p>
<p>La demandada en apretada s&iacute;ntesis sostiene que el actor no sufre enfermedad profesional alguna, ni ha padecido en su trabajo las vicisitudes que describe en la demanda que hayan alterado su salud; sostiene que si alguna afecci&oacute;n padece es debido a su exclusiva culpa, al no usar los elementos de seguridad. Rechaza que presente una incapacidad del 45,18%. Califica de dudoso el certificado m&eacute;dico.Niega la dolencia y el nexo causal. Opone defensa de falta de acci&oacute;n y de legitimaci&oacute;n pasiva. Impugna liquidaci&oacute;n. </p>
<p>II.- As&iacute; rese&ntilde;ados sint&eacute;ticamente los t&eacute;rminos de la controversia que debe dilucidar el Tribunal, teniendo en cuenta lo resuelto en la primera cuesti&oacute;n, respecto a la competencia para resolver la naturaleza y car&aacute;cter de las patolog&iacute;as que presenta el actor; los puntos a resolver resultan: 1) si de las tareas realizadas para su empleador deriv&oacute; alg&uacute;n porcentaje incapacitante que deba ser reparado; 2) si la respuesta es afirmativa, corresponde determinar el porcentaje indemnizable teniendo en cuenta los bonos de sueldos acompa&ntilde;ados y la pericial contable rendida. </p>
<p>En concreto, puede concluirse que la prueba examinada corrobora en t&eacute;rminos generales la plataforma f&aacute;ctica dise&ntilde;ada por el actor en su demanda en lo que respecta a las tareas que realizaba el Sr. Castro; si bien alega la demandada la culpa del actor por no utilizar elementos de seguridad, la pericial en higiene (fs. 191/194) rendida da cuenta de la carencia de protecci&oacute;n otorgada por la empleadora para el desempe&ntilde;o de las tareas, punto al que volveremos. En el relato de los hechos aparecen detalladamente descriptas las tareas que desempe&ntilde;&oacute; para su empleadora; las que fueron ratificadas en forme coincidente con la prueba testimonial rendida, trascriptas en la primera cuesti&oacute;n. </p>
<p>III.- En autos se produjo la pericia m&eacute;dica (fs. 120/124), en la cual el Dr. Rodriguez Marzetti detalla los antecedentes del actor y hechos. A continuaci&oacute;n describe el estado actual, haciendo referencia a los estudios complementarios utilizados. Como conclusi&oacute;n precisa que "el actor presenta un cuadro de lumbociatalgia bilateral post-esfuerzo por hernias discales m&uacute;ltiples y una hipoacusia bilateral compatible con trauma ac&uacute;stico cr&oacute;nico de 3&deg; a 4&deg; grado". Agrega que las patolog&iacute;as existentes son debidas a las tareas desarrolladas; que no le consta que haya recibido atenci&oacute;n por las hernias discales, tampoco hay antecedentes auditivos o de procesos patol&oacute;gicos de o&iacute;dos del actor. Agrega que la hipoacusia que presenta el actos es de tipo neurosensorial.Sostiene que no habiendo aprobado el examen ocupacional y no habiendo ninguna enfermedad gen&eacute;tica metab&oacute;lica es m&aacute;s que posible que el actor desarroll&oacute; estas patolog&iacute;as a partir de las tareas desarrolladas. Afirma que las hernias de disco en el caso del actor fueron provocadas por traumatismos. Se&ntilde;ala que el actor presenta una incapacidad parcial y permanente del 20% por lumbociatalgia pos-esfuerzo, con limitaci&oacute;n de la movilidad pasiva y hernias discales m&uacute;ltiples y por hipoacusia bilateral de 3&deg; a 4&deg; grados, por trauma ac&uacute;sticos del 12%, agrega los factores de ponderaci&oacute;n y concluye que padece de una incapacidad del 43,65%. La pericia result&oacute; cuestionada por la demandada, sin embargo las observaciones no fueron contestadas. </p>
<p>Tambi&eacute;n se rindi&oacute; la prueba pericial en higiene y seguridad (fs. 191/194), el experto en respuesta a si las tareas implicaban la exposici&oacute;n a elevados niveles de ruido, el perito expresa luego de dar una serie de consideraciones con relaci&oacute;n a la conducci&oacute;n de tractores agr&iacute;colas, que el trabajo del tractorista lleva impl&iacute;cito el riesgo de p&eacute;rdida de audici&oacute;n para el conductor que realiza esas tareas con frecuencia. Los niveles de presi&oacute;n sonora a los que estuvo expuesto, no los pudo medir porque el empleador no permiti&oacute; el ingreso al lugar de trabajo; estim&oacute; que para tractores del tipo que pudo manejar el actor desde su ingreso y durante 20 a&ntilde;os est&aacute;n en el orden de 85 a 90 decibeles. Refiri&oacute; que cobran relevancia los estudios m&eacute;dicos peri&oacute;dicos para conocer si el trabajo afectaba al actor. Destac&oacute; que el empleador no dispon&iacute;a de servicio de higiene y seguridad; no cumpl&iacute;a con las horas profesionales en la materia y no realiz&oacute; an&aacute;lisis de riesgos y medidas. Tampoco hab&iacute;a cartelera de seguridad que informara que era obligatorio el uso de elementos de seguridad.Advirti&oacute; que el item Ruidos no se tuvo en cuenta en la empresa. </p>
<p>Del m&eacute;rito arm&oacute;nico de la totalidad de la prueba merituada, me permiten en convicci&oacute;n arribar a la conclusi&oacute;n que las patolog&iacute;as que incapacitan al actor, resultan derivadas de las tareas desempe&ntilde;adas para su empleadora. </p>
<p>En conclusi&oacute;n, en autos no obran elementos de juicio que permitan fundada y razonablemente dejar de lado las conclusiones de los expertos (art. 183 C.P.C. Y 108 C.P.L.); haciendo el m&eacute;rito de la prueba pericial m&eacute;dica y en higiene y seguridad, de los testimonios rendidos, los que dan cuenta la carencia de elementos de protecci&oacute;n para el desarrollo de las tareas que realizaba el actor, las condiciones de los tractores, el tiempo de exposici&oacute;n a la tarea; que asimismo el laudo 156/96 establece para el agente "Ruido", dentro de las enfermedades como la hipoacusa, que los tractores agr&iacute;colas figuran como actividad laboral que puede generarla, en convicci&oacute;n considero, debe entenderse que como consecuencia de las tareas desarrollas por el actor, las que resultaron acabadamente acreditadas, el Sr. Castro presenta una incapacidad parcial permanente y definitiva del 20 % por la patolog&iacute;a de lumbociatalgia y del 12% (15% de 80%) por la hipoacusia bilateral, seg&uacute;n el baremo del Dec 659/96, porcentaje al que corresponde incluir los factores de ponderaci&oacute;n en la medida que se precisa: dificultad para realizar tareas: alta 20% de 32, 6,4%, factor edad 1%, no corresponde el factor reubicaci&oacute;n, por cuanto qued&oacute; acreditado con testigo Fr&iacute;as que el actor no trabaja. En definitiva, el porcentaje de incapacidad parcial y permanente que presenta el actor es de 39,4%. </p>
<p>En fallo de similares caracter&iacute;sticas, en que tambi&eacute;n fui preopinanante, N&deg;38410 caratulados "INGLADA, JORGE ANTONIO C/ RESPONSABILIDAD PATRONAL ART SA P/ Enfermedad Accidente", reiter&eacute; los conceptos vertidos por el Dr. Balducci en los autos N&deg;37623 caratulados "VARGAS DI SILVESTRI, RODRIGO ARIEL c/ RESPONSABILIDAD PATRONAL A.R.T. S.A p/ Enfermedad Accidente" -26/06/13, referenci&oacute; doctrina y jurisprudencia pertinente a esta causa:"Al respecto el M&aacute;ximo Tribunal Provincial tiene dicho que si bien el dictamen pericial no es vinculante para el juez, si la pericia ha sido leg&iacute;timamente incorporada como prueba al proceso y sus conclusiones lucen fundadas y ajustadas a los hechos probados, tiene eficacia probatoria y el juez para descalificarla debe tener fundadas razones para el rechazo (CSJM, "Expte N&deg; 98354 "G&oacute;mez, Elio V. en J&deg; 7762 G&oacute;mez Elio V. c/ Asociart ART SA p/ Ord. S/ Inconstitucionalidad"; 04/07/11)." </p>
<p>En consideraci&oacute;n con lo se&ntilde;alado, surge acreditado la relaci&oacute;n de causalidad entre las tareas desempe&ntilde;adas y las patolog&iacute;as que lo incapacita, cuya existencia constat&oacute; el perito m&eacute;dico, dentro de los t&eacute;rminos del art. 6 inc. 2 de la Ley de Riesgos de Trabajo, como contingencia indemnizable. </p>
<p>En este punto cabe reiterar respecto de la relaci&oacute;n de causalidad, que este Tribunal ha pronunciado sistem&aacute;ticamente que ".la relaci&oacute;n de causalidad entre las dolencias y el accidente o trabajo ejecutado por el dependiente, es un concepto jur&iacute;dico, cuya construcci&oacute;n y confirmaci&oacute;n, en relaci&oacute;n con los hechos acreditados de la causa, corresponde a la jurisdicci&oacute;n." (autos N&deg; 44.887, carat.: "GIUNTA, JOS&Eacute; BLAS." - 15/10/2013, entre otros). </p>
<p>V.- El modo en que fueron resueltas las cuestiones sujetas a la consideraci&oacute;n del Tribunal, torna innecesario el pronunciamiento sobre el resto de los planteos de inconstitucionalidad formulados por la parte actora. </p>
<p>VI.- El quantum indemnizatorio </p>
<p>Esta conclusi&oacute;n determina de forma inmediata la responsabilidad sist&eacute;mica de la aseguradora responsable frente a las prestaciones dinerarias pretendidas por el actor, en el marco de la LRT (art. 14.2.a); a cuyo efecto, corresponde determinar el IBM a aplicar para el c&aacute;lculo de la prestaci&oacute;n en trato. Para ello, se tomar&aacute; el IBM determinado por la pericial contable (fs. 138vta.) de $4.701,87, el que surge ajustado a los bonos de sueldos cotejados. </p>
<p>Dado que en el presente caso, la determinaci&oacute;n de incapacidad invalidante derivada de las tareas desarrolladas lo fue con el certificado m&eacute;dico reconocido por el Dr.Russo de fecha 10/09/13, es decir con posterioridad a la entrada en vigencia de la Ley 26.773, corresponde la aplicaci&oacute;n de sus disposiciones, en la medida que seguidamente se explica. </p>
<p>De tal modo practicando la liquidaci&oacute;n de la prestaci&oacute;n contenida en el art. 14.2.a) LRT, la misma arroja la suma de $ 104.664,62: 1,066(65/61) * 4.701,87 * 53 *39,4 %); de donde 61 es la edad del actor al momento del certificado m&eacute;dico; $ 4.701,87 el IBM; y 39,4 el porcentaje de incapacidad determinado. </p>
<p>Sin perjuicio de ello y en virtud de las disposiciones de la Ley 26.773, aplicables al caso de autos, como anteriormente se afirm&oacute;; este Tribunal en un muy reciente fallo, con el voto preopinante del Dr. G&oacute;mez Orellano, resolvi&oacute; el quantum indemnizable con la aplicaci&oacute;n del ripte, en los autos 13-00836192-49201) "QUIROGA, DANIEL RICARDO C/ LIDERAR ART S.A.", as&iacute; sostuvo: "A mi parecer, la &uacute;nica lectura razonable que puede darse al art. 17 del Dec. 472/14, consiste en el mandato a la Secretar&iacute;a de Seguridad Social que, de modo semestral, publique una Resoluci&oacute;n General con el RIPTE por el que se actualizar&aacute;n todas las prestaciones de incapacidad permanente y con los m&iacute;nimos a que se sujetar&aacute;n, en ese lapso, esas prestaciones. Tal cual la publicaci&oacute;n que debe hacerse de los aumentos jubilatorios autorizados por la Ley de Movilidad referenciada." </p>
<p>Tambi&eacute;n el distinguido colega Dr. Jorge Guido Gabutti tuvo la oportunidad de pronunciarse en un caso de similares caracter&iacute;sticas, en donde la prestaci&oacute;n correspondiente de acuerdo al art. 14.2.a) LRT no alcanzaba el piso del valor de prestaciones dispuesto por las actualizaciones establecidas por la Ley 26.773, en autos N&deg; 50.125, carat.: "JOFRE, JOS&Eacute; RAFAEL C/ LIDERAR ART S.A.P/ ACCIDENTE" (30/10/2015): "De acuerdo a los nuevos t&eacute;rminos de la legislaci&oacute;n que rige en la materia, fija dentro del procedimiento mencionado, sustituido en este caso por este proceso, por la invalidez constitucionalidad de las normas que lo regulan; un plazo y una metodolog&iacute;a concreta a fin de que la ART proceda al pago de las prestaciones previstas en la ley, al que corresponde remitirse una vez determinada la existencia y grado de la incapacidad del trabajador, en cuanto no existe respecto a ello reproche alguno (art. 4 Dto. 472/2014). Que en m&eacute;rito de ello, el plazo estipulado en la norma es de quince d&iacute;as de "notificado el acto que establece la incapacidad laboral permanente". La pregunta es, qu&eacute; valor de prestaciones debe depositar el obligado al pago; resultando como l&oacute;gica respuesta del previo an&aacute;lisis realizado, la que se encuentre a valores vigentes al momento en que se notifique el acto que establece la incapacidad laboral permanente, que en el caso de autos ser har&aacute; efectiva a trav&eacute;s de la presente sentencia." </p>
<p>Teniendo en cuenta la obligatoriedad y uniformidad de la jurisprudencia emanada del Superior Tribunal (art. 149 C.P.C. en conc art. 108 C.P.L), sin perjuicio de los argumentos y criterio reiterado de este Tribunal, anteriormente expuesto en el sentido de expedirse por la aplicaci&oacute;n de la resoluci&oacute;n ministerial con valores vigentes a la fecha de la sentencia; fundado en estrictas razones de econom&iacute;a procesal, propicio aplicar a partir del presente caso la doctrina sentada en el fallo de la SCJM en autos 150700 - "FEDERACI&Oacute;N PATRONAL SEGUROS S.A. EN J&deg; 150700 "TABANI GRACIELA BEATRIZ C/ FEDERACI&Oacute;N PATRONAL SEGUROS ART S.A. P/ INDEMNIZACI&Oacute;N POR MUERTE" P/ RECURSO EXT.DE CASACI&Oacute;N", seg&uacute;n la cual "A tal fin corroboro que llega firme a esta instancia el hecho de que, conforme lo expresa el sentenciante, el fallecimiento del trabajador resulta anterior a la publicaci&oacute;n de la resoluci&oacute;n 6/2015 (27-02-2015); en consecuencia corresponde aplicar al caso la doctrina antes expuesta habi&eacute;ndose producido la contingencia en fecha an terior a la vigencia de la resoluci&oacute;n en referencia. La muerte del Sr. Lagos se produce en agosto del a&ntilde;o 2013 vigente en la fecha la Resoluci&oacute;n 34/2013 - art."." </p>
<p>En similar sentido se expidi&oacute; la Suprema Corte en autos: 13-01957286-7/1(010403-47782) ASOCIART ART SA EN J: 47782 PEREZ, ESTEBAN OSIRIS Y OTS. C/ ASOCIART A.R.T S.A S/ DIFERENCIA DE INDEMNIZACI&Oacute;N (47782) P/ REC.EXT.DE INSCONSTIT-CASACI&Oacute;N (08/08/16); 13-02061226-0/1((010406-150542))GALENO A.R.T. S.A. EN J N&deg;: 150542 "GIMENEZ LORENA PAOLA C/ GALENO ART S.A. P/ ACCIDENTE" (150542) P/ RECURSO EXT.DE CASACI&Oacute;N (28/07/16). </p>
<p>Que en el presente caso, la primera manifestaci&oacute;n invalidante conforme los criterios establecidos por el Superior Tribunal, precedentemente referidos, corresponde establecerlo en la fecha del certificado m&eacute;dico (10/09/13), en consecuencia es aplicable la Res. MTSS 3/14, que ten&iacute;a vigencia a dicha &eacute;poca. </p>
<p>De tal manera, los m&iacute;nimos de prestaciones establecidos en la misma para la prestaci&oacute;n en trato dispone una base de $416.943, por el porcentaje de incapacidad. </p>
<p>As&iacute; en el caso de autos, dicho m&iacute;nimo asciende a la suma de $ 164.664,62 ($416.943*39,4%), trat&aacute;ndose de un valor piso de referencia para las prestaciones dinerarias, corresponde para este caso concreto, aplicar el piso se&ntilde;alado; es &eacute;ste monto por la que prospera la demanda, en raz&oacute;n del porcentaje de incapacidad determinado, al actor tambi&eacute;n le corresponde la prestaci&oacute;n adicional contemplada en el art.3 de la Ley 26.773, que asciende a $32.855; admiti&eacute;ndose la demanda por tanto, por la suma de $197.130,64; a la que deber&aacute; adicionarse los intereses, seg&uacute;n se analiza seguidamente. </p>
<p>III).- En cuanto a la tasa de inter&eacute;s aplicable, este Tribunal, en casos de similares caracter&iacute;sticas ha venido aplicando, en concordancia con la Res. 414/99 SRT, para la determinaci&oacute;n y c&aacute;lculo de los intereses, la tasa activa que informa el Banco Naci&oacute;n para la operaci&oacute;n de descuentos de documentos. </p>
<p>No obstante ello, en autos N&deg; 45380 "Olguin. c/ La Caja ART S.A. P/ Acc" decidi&oacute; un cambio de criterio debido a las constantes y cada vez mas frecuentes distorsiones que las variables econ&oacute;micas, en especial la inflaci&oacute;n, generan por su inestabilidad y falta de previsibilidad afectando cada d&iacute;a con mayor severidad a los cr&eacute;ditos laborales cuyo cobro procuran los trabajadores a trav&eacute;s de los diversos procesos laborales que impulsan ante los tribunales del trabajo, sea que ellos surjan a partir de la aplicaci&oacute;n de la LCT (20744) o de la ley de Riesgos de Trabajo (N&deg; 24557), remiti&eacute;ndome en el presente a todos los fundamentos all&iacute; esgrimidos.En consecuencia, se consideraba adecuada la tasa de inter&eacute;s aplicable a los pr&eacute;stamos personales sin destino determinado, a sesenta meses que prev&eacute; el Banco de la Naci&oacute;n Argentina. </p>
<p>A partir del reciente fallo dictado por el Superior Tribunal de Justicia de Mendoza en autos CUIJ N&deg; 13-00844567-7/1 caratulada: "GALENO A.R.T. S.A. EN J&deg; N&deg; 26.349 "CRUZ, PEDRO JUAN C/ MAPFRE A.R.T. S.A. P/ ACCIDENTE" S/ RECURSO EXT. DE CASACION."(15/05/17), con los votos del Dr. Palermo y Adaro, con similares argumentos a los que me remito brevitatis causa, se inclin&oacute; por la aplicaci&oacute;n de la tasa para pr&eacute;stamos de libre desino a 36 meses del B.N.A.(Autos N&deg; 48230 "LUCERO JULIO CESAR C/ PREVENCI&Oacute;N ART P/ ACCIDENTE 05/06/17). Con posterioridad al dictado de la ley 9041, el Superior Tribunal continu&oacute; con el mismo criterio en la causa N&deg; 13-03690375-3/1, caratulada: "Provincia ART S.A. En J: 153.077 "Casanova Oscar Roberto c/ Provincia ART SA p/Acc" p/Rec.Ext.inc.-cas" </p>
<p>Por todo lo dicho en el mencionado precedente y los citados fallos de la Suprema Corte de Justicia, es que el Tribunal en pleno y en la Sala Unipersonal que en estos autos intervengo, asume tambi&eacute;n en este caso un cambio de criterio en cuanto al &iacute;ndice de inter&eacute;s a adoptar para el calculo y actualizaci&oacute;n de los cr&eacute;ditos laborales resultante de la tasa para pr&eacute;stamos de libre destino a 36 meses del B.N.A., y que en el caso de autos se establecen desde la pericia m&eacute;dica (23/04/15) , seg&uacute;n lo informado por los Contadores de C&aacute;mara arriba a un 117,53%. </p>
<p>Por lo tanto, la suma admitida con m&aacute;s sus intereses, aplicando el criterio precedentemente expuesto, asciende a la suma de PESOS CUATROCIENTOS VEINTIOCHO MIL OCHOCIENTOS VEINTITRES CON SESENTA Y CUATRO CENTAVOS ($197.130,64+231.823,64=428.823,64). ASI VOTO </p>
<p>A LA TERCERA CUESTION LA DRA. NORMA LILIANA LLATSER DIJO: </p>
<p>En consideraci&oacute;n con el principio chiovendano de la derrota las costas deber&aacute;n ser soportadas por EXPERTA ART SA, por lo que prospera. (art. 31 C.P.L. y 36 C.P.C.). AS&Iacute; VOTO </p>
<p>Con lo que se dio por terminado el acto, pas&aacute;ndose a dictar sentencia que a continuaci&oacute;n se inserta: </p>
<p>Mendoza, 15 de agosto de 2018.- </p>
<p>Y VISTOS: </p>
<p>El Tribunal en Sala Unipersonal, </p>
<p>RESUELVE: </p>
<p>I.- Declarar la inconstitucionalidad del art. 8, inc. 3, 21, 22 y 46 de la L.R.T. N&deg; 24.557. </p>
<p>II.- Hacer lugar a la demanda, condenando en consecuencia a "EXPERTA A.R.T. S.A." a pagar al Sr.RAMON RODOLFO CASTRO, en el plazo de CINCO D&Iacute;AS la cantidad de PESOS CUATROCIENTOS VEINTIOCHO MIL OCHOCIENTOS VEINTITRES CON SESENTA Y CUATRO CENTAVOS ($428.823,64), por una incapacidad parcial y permanente del 39,4%, calculados hasta la fecha de la presente resoluci&oacute;n. Sin perjuicio de los intereses que corresponden para el caso de incumplimiento hasta su efectivo pago. </p>
<p>III.- Las costas son a cargo de EXPERTA ART SA (art. 31 C.P.L. y 36 C.P.C), conforme lo resuelto en la tercera cuesti&oacute;n, por lo que prospera. </p>
<p>IV.- Regular los honorarios profesionales por lo que prospera, teniendo en cuenta la labor desarrollada de los Dres. Daniel Lucero Brudezan en (.), Claudia Mazurenco en (.) y Martin Caunedo en $25.729,41 y de Dr. El&iacute;an Gustavo Manzur en (.) y Andr&eacute;s Brandi en (.). Al Sr. Perito: M&eacute;dico Ra&uacute;l Rodolfo Rodriguez Marzetti en (.); en Higiene y Seguridad Lic.Roberto J. Calder&oacute;n en (.) y Contador Germ&aacute;n Pablo Castilla en (.), teniendo en cuenta el m&eacute;rito de la labor cumplida, su incidencia en la resoluci&oacute;n de la causa y la relaci&oacute;n con los honorarios de los letrados (L.S.378-143; L.S. 171-375; L.S.170-68; L.S.166-13;L.S. 215-345, L.S.244-114, LS 253-274, LS 299-227, LS 316-38, L.S. 238- 271, L.S. 358-195 y L.S. 359-81) (arts. 2, 3, 4, 31 Ley 3641, 7 Ley 3522, art. 183 C.P.C.CyT y 730 CCyC). </p>
<p>V.- Emplazar a la demandada en DIEZ D&Iacute;AS, para que abone en autos la TASA DE JUSTICIA por (.) y por (.) en concepto de APORTES DE LA LEY 5059 y a los profesionales intervinientes en (.) correspondientes a Derecho Fijo, debiendo acompa&ntilde;ar los respectivos comprobantes de pago, todo bajo apercibimiento de ley. </p>
<p>NOTIFIQUESE A LA S.R.T., ADMINISTRACI&Oacute;N TRIBUTARIA MENDOZA (A.T.M.), A LA CAJA FORENSE Y AL COLEGIO DE ABOGADOS.- </p>

<p>Firmado: </p>
<p>DRA. NORMA LILIANA LLATSER LOPEZ - Camarista<br>DR. JUAN MANUEL FORQUERA - Secretario</p>
<p>&nbsp;</p>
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
