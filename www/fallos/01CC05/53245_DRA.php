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
<title>D. R. A.</title>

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
	<div class="expediente">D. R. A. c/ Cl&iacute;nica Santa Rosa s/ da&ntilde;os y perjuicios</div>
	<div class="fecha">03/12/2018</div>
	<div class="tribunal">Quinta  C&aacute;mara en lo Civil, Mendoza </div>
		
	<div id="ediOrigen">
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-115967-AR | MJJ115967 | MJJ115967 </span></p>
			<p class="azul">DA&Ntilde;OS Y PERJUICIOS - MALA PRAXIS - INFECCI&Oacute;N HOSPITALARIA - PARTO - HOSPITALES Y SANATORIOS</p>
			<p>Responsabilidad del sanatorio por la infecci&oacute;n intrahospitalaria contra&iacute;da por la actora luego de la histerectom&iacute;a practicada. </p>
			<p>&nbsp;</p>
			<p class="centro">Cuadro Cuantificatorio&nbsp;<br><img src="/fallos/01CC05/53245_DRA.png" border="0"  ></p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Cabe confirmar la sentencia que hizo lugar a la demanda de mala praxis m&eacute;dica, pues fue acreditado que la infecci&oacute;n fue sufrida por la paciente con posterioridad a la intervenci&oacute;n quir&uacute;rgica, y si bien el perito ginec&oacute;logo dijo que las causas por las cu&aacute;les &eacute;sta ocurri&oacute; pueden ser m&uacute;ltiples, lo cierto es que son ajenas a la accionante, en especial debido a que no se habr&iacute;a constatado patolog&iacute;a previa a la histerectom&iacute;a donde s&iacute; se produjo una inmuno depresi&oacute;n que facilit&oacute; la sepsis posterior. </p>
				<p>2.-En principio, para que una infecci&oacute;n sea considerada intrahospitalaria debe haber sido contra&iacute;da en el ente asistencial, es decir, no debe existir al momento en que el paciente ingresa al nosocomio ni debe haber estado presente, a&uacute;n en proceso de incubaci&oacute;n, en el momento de internaci&oacute;n del paciente. </p>
				<p>3.-Como la prueba misma de la relaci&oacute;n causal en cuanto al origen del contagio de una infecci&oacute;n intrahospitalaria puede llegar a ser diab&oacute;lica, si se prueba el contacto f&iacute;sico entre el actuar y menoscabo que presenta el enfermo y no se puede conocer a ciencia cierta cu&aacute;l fue la causa del da&ntilde;o, ello no ser&aacute; obst&aacute;culo para que los magistrados, a tenor de los elementos de convicci&oacute;n aportados y las circunstancias del caso, puedan dar por cierta la existencia de la relaci&oacute;n causal, ya que por ser en extremo dificultosa su demostraci&oacute;n, toca aligerar o flexibilizar las exigencias probatorias.</p>
			</div>
	  </div>	
	</div><!--ediOrigen-->		
</div><!-- datos -->


		
<div id="texto" class="datos">&nbsp;
	<p><b>Fallo</b></p>
	<p>En la ciudad de Mendoza, a los 3 d&iacute;as del mes de diciembre del a&ntilde;o dos mil dieciocho, se re&uacute;nen en la Sala de Acuerdos de la Excma. C&aacute;mara Quinta de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario de la Primera Circunscripci&oacute;n Judicial, las Sras. Jueces Dras. Beatriz Moureu, Cecilia Landaburu y Mar&iacute;a Luz Coussirat, y trajeron a deliberaci&oacute;n para resolver en definitiva la causa N&ordm; 13-00707373-3 (010305-53247)., caratulada "D., R. A. C/ CLINICA SANTA ROSZA S/ DA&Ntilde;OS Y PERJUICIOS", originaria del S&eacute;ptimo Juzgado Civil y Comercial, venida a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto a fojas 254 por la Dra. Mar&iacute;a del Pilar Varas en representaci&oacute;n de la citada en garant&iacute;a Triunfo Cooperativa de Seguros Ltda. y a fs. 256 por el Dr. Fernando A. P&eacute;rez Brennan por la Asociaci&oacute;n Mutual Cl&iacute;nica Santa Rosa, contra la sentencia dictada a fs. 248/252. </p>
<p>Llegados los autos al Tribunal, a fojas 264 se ordena expresar agravios y efectuado el tr&aacute;mite correspondiente quedan los autos en estado de dictar sentencia. </p>
<p>Practicado el sorteo de ley, qued&oacute; establecido el siguiente orden de votaci&oacute;n: Moureu, Landaburu y Coussirat. </p>
<p>En cumplimiento de lo dispuesto por los art&iacute;culos 160 de la Constituci&oacute;n Provincial y 141 del C&oacute;digo Procesal Civil, se plantearon las siguientes cuestiones a resolver: </p>
<p>En cumplimiento de lo dispuesto por los Art&iacute;culos 160 de la Constituci&oacute;n Provincial y 141 del C.P.C. se plantearon las siguientes cuestiones: </p>
<p>PRIMERA CUESTI&Oacute;N: Es justa la sentencia apelada? </p>
<p>SEGUNDA CUESTI&Oacute;N: Costas </p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N LA DRA. BEATRIZ MOUREU DIJO: </p>
<p>I- La sentencia recurrida hizo lugar a la demanda promovida por la se&ntilde;ora Di Cesare.Para as&iacute; resolver el se&ntilde;or Juez de grado tuvo en cuenta que la actora imput&oacute; responsabilidad a la cl&iacute;nica demandada por el hecho del dependiente y violaci&oacute;n del deber de seguridad. </p>
<p>El Se&ntilde;or Juez, luego de referirse a la normativa aplicable pas&oacute; a analizar los hechos y la prueba rendida, en particular los informes m&eacute;dicos. Concluy&oacute; diciendo que hab&iacute;a quedado acreditada la infecci&oacute;n sufrida por la paciente con posterioridad a la intervenci&oacute;n quir&uacute;rgica y que si bien el perito ginec&oacute;logo dijo que las causas por las cu&aacute;les &eacute;sta ocurri&oacute; pueden ser m&uacute;ltiples lo cierto es que son ajenas a la accionante, en especial debido a que no se habr&iacute;a constatado patolog&iacute;a previa a la histerectom&iacute;a donde s&iacute; se produjo una inmuno depresi&oacute;n que facilit&oacute; la sepsis posterior. </p>
<p>Ello as&iacute; en atenci&oacute;n a la carga probatoria que recae sobre la accionada, -qui&eacute;n se limitara a negar el hecho e invocar eximentes sin acreditarlas- le atribuy&oacute; responsabilidad en virtud de la obligaci&oacute;n de seguridad. </p>
<p>Luego, respecto de los da&ntilde;os tuvo en cuenta que el cirujano pl&aacute;stico determin&oacute; una incapacidad del 30% en raz&oacute;n de la lesi&oacute;n est&eacute;tica la cual ante circunstancias del caso las consider&oacute; como integrantes del rubro da&ntilde;o material, en especial debido a que la actora se desempe&ntilde;ar&iacute;a como profesora de gimnasia aer&oacute;bica. </p>
<p>A fin de cuantificar el rubro se bas&oacute; en el resultado de aplicar la f&oacute;rmula Vuotto tomando como par&aacute;metros la fecha de la pericia (2014), el salario m&iacute;nimo vital y m&oacute;vil, edad de la actora a la fecha del informe pericial (50), el porcentaje de incapacidad 30%, edad productiva l&iacute;mite (65 a&ntilde;os) lo que arroj&oacute; un resultado de $ 166.662,19 en tanto que la f&oacute;rmula M&eacute;ndez alcanzaba la suma de $ 321689.87 sobre la base de los mismos par&aacute;metros.Estim&oacute; procedente la suma de $ 244.176,03. </p>
<p>En cuanto a los gastos m&eacute;dicos de internaci&oacute;n posterior en calidad de paciente particular en la Cl&iacute;nica de Cuyo y Cl&iacute;nica Pelegrina consider&oacute; procedente el monto acreditado mediante recibos por la suma de $15.638,55 m&aacute;s $2000 en concepto de gastos de traslado y medicaci&oacute;n. </p>
<p>Respecto del da&ntilde;o moral valor&oacute; el informe pericial psicol&oacute;gico seg&uacute;n el cual la actora padece un porcentaje de incapacidad del 20% debido al trastorno adaptativo con estado an&iacute;mico depresivo, lo cual tambi&eacute;n resultaba concordante con los dichos de los testigos. En definitiva fij&oacute; un monto de $150.000 a fin de que la actora pueda destinarlo a actividades placenteras tendientes a mitigar el dolor padecido. </p>
<p>II- A fs. 275 la citada en garant&iacute;a, por intermedio de representante pide el rechazo de la demanda. Expresa que la resoluci&oacute;n en crisis no valora debidamente la prueba rendida, en tal aspecto no tiene en cuenta la historia cl&iacute;nica de la paciente de donde surge que antes de la cirug&iacute;a padec&iacute;a endometritis cr&oacute;nica, cervicitis cr&oacute;nica lo que indica que era portadora de un proceso infeccioso agudo, adem&aacute;s de padecer anemia debido a metrorragia uterina. </p>
<p>Agrega que se trata de una persona que es fumadora cr&oacute;nica - m&aacute;s de cuarenta cigarrillos diarios-, presenta EPOC, antecedentes psiqui&aacute;tricos que surgen de los informes periciales, dos cirug&iacute;as est&eacute;ticas y otra intervenci&oacute;n de mama por fibroeadenomastosis.Sumado a ello, tambi&eacute;n se indica que no respetaba las indicaciones m&eacute;dicas recibidas, lo que agrav&oacute; su estado y provoc&oacute; la infecci&oacute;n base de la demanda. </p>
<p>Expresa que no se encuentra acreditada la relaci&oacute;n de causalidad existente entre la infecci&oacute;n y la atenci&oacute;n recibida en la instituci&oacute;n demandada . En este mismo sentido se remite al informe pericial del cual surge que no se puede determinar concretamente la causa de la misma pero luego se refiere a la endometrosis con lo cual, afirma que ten&iacute;a una patolog&iacute;a propensa o bien antecedentes que provocaron la infecci&oacute;n. </p>
<p>A fin de sostener sus dichos se basa en el informe pericial, en particular en tanto dice que la sepsis se produjo post cirug&iacute;a y por endometritis, sumado a la inmuno depresi&oacute;n que causa cualquier cirug&iacute;a, lo cual no esta ligado a una mala atenci&oacute;n m&eacute;dica o inadecuado tratamiento. </p>
<p>Insiste respecto a que la actora presentaba patolog&iacute;a previa y sepsis anterior a la intervenci&oacute;n y al respecto se&ntilde;ala que pas&oacute; la cirug&iacute;a sin inconvenientes intraoperatorios y evolucion&oacute; con normalidad hasta el alta. </p>
<p>Recuerda que extra&iacute;do el &uacute;tero el resultado de anatom&iacute;a patol&oacute;gica -datos no valorados por el a quo- indic&oacute; la existencia de un proceso inflamatorio cr&oacute;nico del cuello uterino que generaba un cuadro s&eacute;ptico importante, adem&aacute;s de endometritis. </p>
<p>Contin&uacute;a diciendo que estos antecedentes sumados a la enfermedad pulmonar por tabaquismo y anemia facilitaron la progresi&oacute;n de la sepsis por inmunodepresi&oacute;n derivada de la cirug&iacute;a. </p>
<p>Por otra parte manifiesta que fue medicada con antibi&oacute;ticos y luego del alta m&eacute;dica se encontr&oacute; dermatitis supurativa de la herida lo que requiri&oacute; limpieza quir&uacute;rgica, continu&oacute; con antibi&oacute;ticos hasta la espera del resultado de los cultivos bacteriol&oacute;gicos y antibiograma que determinaran el antibi&oacute;tico espec&iacute;fico para detectar la bacteria que determinaba el proceso. No obstante ello la paciente fue trasladada antes de contar con los resultados por decisi&oacute;n de sus familiares y del Dr.Mu&ntilde;&oacute;z a la Cl&iacute;nica de Cuyo. </p>
<p>Debido a estos antecedentes dice que no se ha acreditado la relaci&oacute;n de causalidad adecuada que requiere el caso toda vez que ante una afirmaci&oacute;n, la demandada debe acreditar los hechos invocados y en tal sentido se refiere a las implicancias de la aplicaci&oacute;n de la teor&iacute;a de las cargas probatorias din&aacute;mica. </p>
<p>En definitiva la paciente no sufri&oacute; complicaciones durante la operaci&oacute;n ni en el pos operatorio inmediato por lo que fue dada de alta; presentaba antecedentes tales como tabaquismo, endometrio proliferativo, endometritis y dem&aacute;s. Asimismo al concurrir nuevamente a la Cl&iacute;nica se le realiz&oacute; limpieza quir&uacute;rgica; fueron los familiares de la paciente quienes decidieron realizar la laparotom&iacute;a exploratoria en otra instituci&oacute;n siendo que el perito dijo que desconoce el motivo de tal decisi&oacute;n. Tampoco se acredit&oacute; que la paciente sufriera infecci&oacute;n intrahospitalaria, la actuaci&oacute;n de los m&eacute;dicos por la demandada fue correcta sin probarse que la internaci&oacute;n en la Cl&iacute;nica de Cuyo y el Hospital Lagomaggiore tuviera relaci&oacute;n con la atenci&oacute;n brindada en la Cl&iacute;nica Santa Rosa. </p>
<p>En subsidio, y para el caso de confirmarse la condena cuestiona la procedencia y cuantificaci&oacute;n del da&ntilde;o. </p>
<p>En cuanto a la incapacidad dice que el aspecto est&eacute;tico s&oacute;lo es apreciable cuando la actora esta en traje de ba&ntilde;o o ropa interior por lo que no se advierte el motivo por el cual se fija una incapacidad del 30%. Considera que la suma fijada carece de fundamentaci&oacute;n, es excesiva por no acreditarse incapacidad y por ello y dem&aacute;s razones reclama se reduzca a un monto de $80.000. </p>
<p>Respecto del da&ntilde;o moral advierte que no se ha acreditado incapacidad, el supuesto da&ntilde;o psicol&oacute;gico es susceptible de tratamiento y adem&aacute;s la paciente presentaba antecedentes psiqui&aacute;tricos por lo que en definitiva solicita se reduzca a un monto de $50.000. </p>
<p>Tambi&eacute;n solicita que, en cuanto a los intereses, en caso de no haberse reglamentado por parte del Banco Central, se aplique la tasa activaque informa el Banco Naci&oacute;n. </p>
<p>Finalmente a fs. 281 vta pide que en caso de que se modifiquen los montos de condena se reajusten los honorarios de letrados y peritos. </p>
<p>III- Seguidamente expresa agravios el representante de la Asociaci&oacute;n Mutual demandada. </p>
<p>En primer lugar reclama se incorpore la historia cl&iacute;nica de la accionante oportunamente solicitada mediante medida previa, la cual advierte no fue meritada en la sentencia. </p>
<p>Manifiesta que en dichas constancias surge los antecedentes patol&oacute;gicos de la paciente, as&iacute; como el resultado de los an&aacute;lisis cl&iacute;nicos, que la intervenci&oacute;n se practic&oacute; sin inconvenientes a&uacute;n cuando la actora persist&iacute;a en su intenci&oacute;n de fumar - lo cual le fue contraindicado- ; tambi&eacute;n se le efectuaron indicaciones acerca del cuidado de las heridas y dem&aacute;s recaudos a tener luego del la operaci&oacute;n. </p>
<p>Contin&uacute;a diciendo que dada de alta concurre nuevamente, se le toman muestras para efectuar an&aacute;isis y estudios bacteriol&oacute;gicos siendo evaluada y medicada correctamente. Es as&iacute; que el d&iacute;a 20 de febrero estaba comiendo en el bufet de la cl&iacute;nica e incluso sale para fumar. El mismo d&iacute;a s e retira por sus propios medios con sonda nasog&aacute;strica y pudiendo ingerir l&iacute;quidos por boca. </p>
<p>Entre otras apreciaciones se remite a las distintas etapas y actitudes de la paciente durante per&iacute;odo de recuperaci&oacute;n.Entre ellas denuncia que tom&oacute; agua a&uacute;n cuando se le dijo que s&oacute;lo se mojara los labios, se sac&oacute; la sonda nasog&aacute;strica, se habr&iacute;a automedicado tomando crema de bismuto lo cual le habr&iacute;a generado diarrea. </p>
<p>Advierte que la paciente desatendi&oacute; las indicaciones que deb&iacute;a seguir durante el post operatorio entre las cuales destaca haber ingerido alimentos cuando se le hab&iacute;a indicado dieta l&iacute;quida. </p>
<p>Insiste diciendo que no se acredit&oacute; relaci&oacute;n causal entre la infecci&oacute;n y el tratamiento recibido en la entidad demandada y en tal sentido se remite a los dichos de los peritos de lo cual deduce que las patolog&iacute;as previas facilitaron la progresi&oacute;n de la inmunodepresi&oacute;n verificada post cirug&iacute;a. </p>
<p>Tambi&eacute;n considera que la resoluci&oacute;n no merit&uacute;a debidamente el hecho del seguimiento correcto que se realiz&oacute; en la cl&iacute;nica, el haber sido controlada por un m&eacute;dico externo llamado por sus familiares qui&eacute;n aconsej&oacute; el traslado a otra instituci&oacute;n. </p>
<p>Agrega que los hechos posteriores al alta voluntaria de la paciente y el tratamiento aplicado en otras entidades no le son imputables y tampoco le cabe responsabilidad. </p>
<p>Entiende que se llega a una conclusi&oacute;n basada en presunciones sin precisar cu&aacute;l fue la causa de la infecci&oacute;n, la cual se desconoce. </p>
<p>Critica el modo como se aplic&oacute; la carga de la prueba, la cual no puede recaer s&oacute;lo en cabeza del profesional, con mayor raz&oacute;n cuando la historia cl&iacute;nica denota que el paciente tuvo relaci&oacute;n con su estado. </p>
<p>Tampoco considera haya existido violaci&oacute;n del deber de seguridad que le cabe al centro m&eacute;dico y al respecto cita doctrina referida al tema. </p>
<p>En subsidio cuestiona la procedencia y cuantificaci&oacute;n del da&ntilde;o. En forma similar que en el caso de la citada en garant&iacute;a refiere que la incapacidad no es tal y que no se ha acreditado c&oacute;mo puede influir la incapacidad est&eacute;tica en este aspecto. Expresa que la resoluci&oacute;n carece de fundamento llegando a un monto injusto.Asimismo refiere que dado lo dicho en materia de incapacidad, el da&ntilde;o moral tampoco puede ser tal, que el supuesto da&ntilde;o psicol&oacute;gico es pasible de tratamiento y no se han tenido en cuenta los diversos factores personales de la paciente para arribar al monto de condena. </p>
<p>Finalmente hace la misma petici&oacute;n con respecto a intereses y honorarios que la aseguradora. </p>
<p>IV- Que como ha quedado expuesto los apelantes no cuestionan la normativa aplicable en relaci&oacute;n al tiempo en que ocurrieron los hechos base de estas actuaciones ( art. 7 CCYCN). </p>
<p>Que el tema relativo a los da&ntilde;os originados en infecciones hospitalarias abarca diversos aspectos, los cuales han recibido tratamiento diferente por autores y jurisprudencia. En principio, para que una infecci&oacute;n sea considerada intrahospitalaria debe haber sido contra&iacute;da en el ente asistencial, es decir, no debe existir al momento en que el paciente ingresa al nosocomio ni debe haber estado presente, a&uacute;n en proceso de incubaci&oacute;n, en el momento de internaci&oacute;n del paciente (Suprema Corte de Justicia de Mendoza, Sala I, expte.: 90.211, "Triunfo Coop. De Seg. Ltda. Y Sociedad de Beneficencia y Mutualidad Hospital Espa&ntilde;ol de Mendoza en J&deg; 114.025/29.861 Vila, Pablo Julio c/Hospital Espa&ntilde;ol de Mendoza p/Da&ntilde;os y Perjuicios s/Inc.", 27/12/2007, LS 385 - 022) Si puede ocurrir que se detecte con posterioridad al acto m&eacute;dico, en cuyo caso tambi&eacute;n se puede determinar si es debida a factores end&oacute;genos, esto es originada en el propio organismo del paciente, o ex&oacute;gena, provenientes del medio exterior al paciente, ya sea procedente de cosas o de personas. </p>
<p>Que en cuanto al factor de atribuci&oacute;n referido a las infecciones sufridas por pacientes los criterios no son uniformes.De todos modos, entiendo que sea que se la considere una obligaci&oacute;n de seguridad de resultado o de medios en ambos casos es el hospital quien debe probar la eximente (sea la causa extra&ntilde;a, si la responsabilidad es objetiva, sea la falta de culpa, si se la considera subjetiva). </p>
<p>Es decir, si la obligaci&oacute;n de seguridad fuese de resultado, la prueba de la eximente debe ser rendida por el accionado, sobre quien pesa la obligaci&oacute;n de rodear la prestaci&oacute;n del servicio asistencial de todas las medidas de prevenci&oacute;n de infecciones para los pacientes. En cambio, en caso de admitirse que se trata de una obligaci&oacute;n de medios, la cl&iacute;nica accionada debe probar la falta de culpa; desde esta perspectiva, la accionada podr&iacute;a liberarse acreditando haber asumido una conducta diligente en la adopci&oacute;n de medidas de asepsia. </p>
<p>Es que si bien es cierto que, conforme al art. 179 del C.P.C., la actora tiene la carga de probar los presupuestos fundantes de su pretensi&oacute;n indemnizatoria, no se puede soslayar que, a veces, esa carga resultar&iacute;a de dif&iacute;cil cumplimiento para la v&iacute;ctima contando la entidad con los datos que permiten acreditar su modo de actuaci&oacute;n al respecto. En este orden de ideas, vale destacar, tal como lo ha resuelto la jurisprudencia seg&uacute;n criterio que comparto, "como la prueba misma de la relaci&oacute;n causal en cuanto al origen del contagio de una infecci&oacute;n intrahospitalaria puede llegar a ser diab&oacute;lica, si se prueba el contacto f&iacute;sico entre el actuar y menoscabo que presenta el enfermo y no se puede conocer a ciencia cierta cu&aacute;l fue la causa del da&ntilde;o ello no ser&aacute; obst&aacute;culo para que los magistrados, a tenor de los elementos de convicci&oacute;n aportados y las circunstancias del caso, puedan dar por cierta la existencia de la relaci&oacute;n causal, ya que, por ser en extremo dificultosa la demostraci&oacute;n de ella, toca aligerar o flexibilizar las exigencias probatorias" (C&aacute;mara Nacional de Apelaciones en lo Civil, sala M, 18/12/2000, Recamato de Mina, Norma B. c.Sanatorio Quintana S.A.). </p>
<p>Dicho esto pasar&eacute; a analizar la prueba rendida, en especial los informes periciales. Es as&iacute; que fin de tener una mejor comprensi&oacute;n del presentado por el perito m&eacute;dico ginec&oacute;logo analizar&eacute; las preguntas y las respuestas que se le formularan seg&uacute;n cuestionario presentado por la citada en garant&iacute;a a fs. 99. </p>
<p>Entre las cuestiones m&aacute;s relevantes estan las siguientes: 1) Al ser preguntado acerca de los antecedentes ginecol&oacute;gicos de la actora antes de su internaci&oacute;n en la Cl&iacute;nica Santa Rosa contesta: 3 gestas, 2 partos, 1 aborto y del 10/12/205 fibrioma uterino; 2) respecto de si del legrado y estudio bi&oacute;psico realizado en forma previa a la internaci&oacute;n se destaca alguna patolog&iacute;a s&eacute;ptica contest&oacute;: "ya cit&eacute; lo del mioma fibroma uterino que le diasgnosticaron en el legrado"; 3) en cuanto a si del diagn&oacute;stico anatomopatol&oacute;gico de la pieza operatoria surg&iacute;a sepsis cr&oacute;nica en endomedrio y endocervix dijo que s&oacute;lo figura estroma fibroso y congestivo con focos perivasculares y perigrandulares (endometritis); 4) si bacteriol&oacute;gicamente, la sepsis post operatoria de la herida fue generada por los antecedentes ginegol&oacute;gicos de la actora considerando la endometritis cr&oacute;nica y la cervicitis cr&oacute;nica dijo que el sepsis de la herida operatoria (supuraci&oacute;n) se produjo post cirug&iacute;a ginecol&oacute;gica previa y tambi&eacute;n por la endometritis. 5) Respecto de las condiciones de evoluci&oacute;n en que fue dada de alta dijo que seg&uacute;n los dichos de la actora, muy dolorida, con evoluci&oacute;n normal al momento del alta. 6) Si luego de la reinternaci&oacute;n se obtuvo material purulento de la herida para estudio bacteriol&oacute;gico, dijo que s&iacute;, 7) En cuanto a si luego de obtener la muestra del material purulento para efectuar los estudios bacteriol&oacute;gicos se inici&oacute; terapia empirica con metronidazol y ampicilina dijo que se le hizo antibi&oacute;tico terapia.9) Al ser preguntado acerca de si teniendo en cuenta la patolog&iacute;a previa de la paciente, se produjo luego de la histerectom&iacute;a una inmunodepres&oacute;n que facilit&oacute; el desarrollo de la sepsis secundaria dijo que no consta en autos patolog&iacute;a previa de la paciente antes de la histerectom&iacute;a por lo que se remite a informar que luego de la misma es donde si se produjo una inmuno depresi&oacute;n que facilit&oacute; la sepsis posterior. 10) Respecto de la flora bacteriana hallada dijo que la caracter&iacute;stica principal es la fetidez debido a g&eacute;rmenes gram positivo, gram negativo y anaerobios. 11) Consider&oacute; acertada y obligatoria la paratom&iacute;a exploratoria efectuada por la Dra. Manila debido al abd&oacute;men agudo. </p>
<p>El resto del informe tambi&eacute;n dice que, luego de su traslado a la Cl&iacute;nica de Cuyo, en &eacute;sta le efectuaron desbridamiento de las adherencias abdominales, limpieza quir&uacute;rgica, y se le extirparon ambos ovarios. </p>
<p>Seguidamente expone que la causas de las sepsis no es posible encontrarlas ya que depende de m&uacute;ltiples factores, entre ellos y a modo de ejemplo se&ntilde;ala la deficiente esterilizaci&oacute;n del instrumental - lo cual desconoce en el caso- ; errores t&eacute;cnicos, profesionales, virus intrahospitalarios - los cuales no consta hayan ocurrido en el caso. </p>
<p>Por &uacute;ltimo contesta que no consta documental que acredite si la actora sigui&oacute; o no las indicaciones dadas en la cl&iacute;nica post cirug&iacute;a. </p>
<p>Luego de lo expuesto, considero que seg&uacute;n este informe - no impugnado- no se ha acreditado que la infecci&oacute;n se debiera al estado previo de la paciente. De todos modos, a&uacute;n el el caso de que la misma estuviese relacionada con alguna patolog&iacute;a previa - lo cual no indica el profesional- debi&oacute; ser tratada adecuadamente a fin de que la evoluci&oacute;n posterior no tuviese las complicaciones que present&oacute; la accionante. </p>
<p>Ello as&iacute; que si bien queda claro que la infecci&oacute;n se produjo post cirug&iacute;a no se conoce si fue por factorer end&oacute;genos o ex&oacute;genos. En tal aspecto, si bien el profesional indica las bacterias halladas no hace observaciones al respecto.Por su parte, no se rindi&oacute; la pericia a realizar por especialista en infectolog&iacute;a que fuera ofrecida por la accionada, con lo cual este dato tan relevante no ha sido aportado. </p>
<p>Por su parte, del informe presentado por el perito cirujano pl&aacute;stico puede extraerse no s&oacute;lo las secuelas con las que qued&oacute; la pacie nte sino el largo tratamiento que debi&oacute; sufrir luego de la histerectom&iacute;a. </p>
<p>El profesional expone que la se&ntilde;ora Di Cesare fue sometida en la cl&iacute;nica demandada a una histerectom&iacute;a por metrorragia, legrado biopsia uterino que diagnostic&oacute; mioma siendo dada de alta el d&iacute;a 17 de febrero de 2006 en condiciones normales. El d&iacute;a 19 present&oacute; evoluci&oacute;n desfavorable con fiebre, secreci&oacute;n serohem&aacute;tica de la herida y la cirujana la reopera el d&iacute;a 20. El d&iacute;a 23 fue evaluada por un cirujano -Dr. J Mu&ntilde;oz ( externo a la cl&iacute;nica)- y fue trasladada el d&iacute;a 25 de febrero a la Cl&iacute;nica de Cuyo donde se le diagnostic&oacute;: cuadro compatible con oclusi&oacute;n intestinal, septicemia, evisceraci&oacute;n cubierta, se le coloca intubaci&oacute;n endotraqueal hasta el d&iacute;a 15 de marzo del mismo a&ntilde;o. El d&iacute;a 20 de marzo fue trasladada a unidad coronaria del Hospital Lagomaggiore con diagn&oacute;stico de evisceraci&oacute;n, infecci&oacute;n de la herida, descompensaci&oacute;n siendo dada de alta el d&iacute;a 25 de marzo. En el mes de julio de 2008 fue operada en la cl&iacute;nica Pellegrina por eventraci&oacute;n abdominal donde se le practica reconstrucci&oacute;n de pared abdominal con malla de prolene. </p>
<p>El profesional dice que al momento del examen ( noviembre de 2015) ten&iacute;a 51 a&ntilde;os, 1,63 m de altura, 57 kg de peso, contextura f&iacute;sica delgada, buen estado general, impresiona edad mayor a la cronol&oacute;gica, movilidad normal. En cuanto a antecedentes se&ntilde;ala que es una fumadora importante de 40 cigarrillos d&iacute;arios, tiene enfermedad pulmonar obstructiva c&oacute;nica y tambi&eacute;n antecedentes psiqui&aacute;tricos por lo que toma medicaci&oacute;n.El abd&oacute;men presenta aumento de la tensi&oacute;n de la pared abdominal por la presencia de infiltraci&oacute;n cicatrizal del tejido celular subcut&aacute;neo secundario a la ?'presencia de refuerzo de la pared abdominal con malla, diastasis de 12 cm en la parte central de los rectos anteriores al abdomen; de pie se observa globoso, sin eventraciones con debilidad de la pared abdominal, depresiones por las secuelas cicatrizales y deprimido en la regi&oacute;n periinfraumbilical. Tambi&eacute;n describe numerosas cicatrices operatorias, entre ellas: supraumbilical de 30 mm; infraumbilical de 21 cm de altura; suprap&uacute;bica horizontal de 27 cm y cicatrices transversales; todas hipocr&oacute;micas, distentidas, hipertr&oacute;ficas con cicatrices transversales por las suturas. Agrega que son inest&eacute;tidas, muy visibles con ropa interior o traje de ba&ntilde;o de dos piezas, con trastornos de la sensibilidad en la pared abdominal y molestias por tension de la pared, con buen desarrollo muscular en reposo o a los esfuerzos. </p>
<p>Manifiesta que debido a las intervenciones y complicaciones presenta el estado descripto, diagnostica una afectaci&oacute;n est&eacute;tica funcional parcial y permanente del 30%. </p>
<p>De conformidad con lo expuesto ha quedado acreditado que la paciente present&oacute; un cuadro grave que requiri&oacute; estar intubada durante varios d&iacute;as y la internaci&oacute;n fue m&aacute;s extensa. Se le extirparon los ovarios y unos a&ntilde;os despu&eacute;s se le coloc&oacute; malla. </p>
<p>A fs. 195 la citada impugna el informe, destaca que la paciente es fumadora de 40 cigarrillos, que su edad cronol&oacute;gica no condice con la que aparente, es enferma psiqui&aacute;trica y se determina una incapacidad sin referencia a aquellos antecedentes. Adem&aacute;s tampoco establece una diferenciaci&oacute;n entre las dos cirug&iacute;as efectudas con lo cual no queda acreditada la relaci&oacute;n causal. La impugnaci&oacute;n no fue contestada debido a que el profesional renunci&oacute; al cargo no habiendo la citada instado la designaci&oacute;n de otro perito para completar el informe. </p>
<p>De acuerdo con lo expuesto considero que no ha quedado acreditado que la infecci&oacute;n pudiese responder a alg&uacute;n factor atribu&iacute;ble a la paciente.En particular tengo en cuenta que las referencias efectuadas por las demandadas a la tanto la supuesta falta de seguimiento de las indicaciones quue se le dieran en la cl&iacute;nica como el hecho de ser fumadora y tomar medicaci&oacute;n psiqui&aacute;trica no han sido relacionadas por los profesionales con la evoluci&oacute;n post operatoria. Asimismo tampoco qued&oacute; establecido qu&eacute; cicatrices quedaron luego de cada una de las intervenciones. </p>
<p>Dicho esto valoro la actitud procesal de la cl&iacute;nica demandada, la cual se ha detenido a cuestionar pero no ha efectuado aporte alguno en orden a su actuaci&oacute;n concreta como garante de la seguridad de la paciente, en particular respecto de las conductas seguidas en la instituci&oacute;n tendientes a la prevenci&oacute;n de infecciones intrahospitalarias. </p>
<p>En efecto, si bien la carga de la prueba pesa sobre el actor en lo atinente a los hechos fundantes de la pretensi&oacute;n, la v&iacute;ctima no se encuentra en la mejor situaci&oacute;n de probar el car&aacute;cter intrahospitalario de la infecci&oacute;n, como tampoco la adopci&oacute;n de medidas de prevenci&oacute;n. Consecuentemente, y a&uacute;n si se considerara que recae sobre la misma una obligaci&oacute;n de medios pesa sobre &eacute;sta la carga de la prueba de la eximente de responsabilidad, lo que no ha ocurrido toda vez que se limita a se&ntilde;alar el accionar de la actora durante su estad&iacute;a en la cl&iacute;nica y la decisi&oacute;n de continuar el tratamiento en otra instituci&oacute;n, pero ninguna referencia cient&iacute;fica concreta en orden a acreditar el car&aacute;cter de la infecci&oacute;n. </p>
<p>Siendo as&iacute;, sea que se siga un criterio subjetivo u objetivo de atribuci&oacute;n, dados los antecedentes expuestos, no podr&iacute;a relevarse a la demandada de la carga probatoria en cuanto al cumplimiento de las conductas de higiene de la instituci&oacute;n.Luego, ya ante el cuadro infeccioso posterior al acto m&eacute;dico, tampoco puede ser relevada de la carga probatoria que la exima de responsabilidad toda vez que se trat&oacute; de un cuadro grave posterior al acto m&eacute;dico y sin que los informes cient&iacute;ficos permitan decir que las conductas que se imputan a la paciente se relaciones con el cuadro que diera motivo al da&ntilde;o. </p>
<p>Ello as&iacute; entiendo que no existe prueba en la causa que permita eximir de responsabilidad a la accionada y en este aspecto propondr&eacute; confirmar el fallo ( arts. 1113, 1109 y cc C&oacute;digo Civil). </p>
<p>Que en cuanto a la cuantificaci&oacute;n del da&ntilde;o recuerdo que los apelantes cuestionaron la existencia de relaci&oacute;n de causalidad entre la conducta m&eacute;dica y el da&ntilde;o. Entienden que la incapacidad est&eacute;tica s&oacute;lo es apreciable cuando la actora esta en ropa interior o traje de ba&ntilde;o y no ha acreditado de qu&eacute; modo incide en su vida que no sea en lo est&eacute;tico. </p>
<p>Tambi&eacute;n refieren que el a quo fija el monto en un punto medio entre el valor que surge de la f&oacute;rmula Vuotto y la M&eacute;ndez sin dar una raz&oacute;n del tal proceder ya que si bien aplica f&oacute;rmulas no justifica el monto dado, la raz&oacute;n del mismo o pauta tomada. </p>
<p>De igual modo en cuanto al da&ntilde;o moral expresan que se concede una indemnizaci&oacute;n de $150.000 sin tener en cuenta que la actora s&oacute;lo sufri&oacute; da&ntilde;o est&eacute;tico. </p>
<p>Al respecto recuerdo que " la expresi&oacute;n de agravios, para merecer el nombre de tal, debe consistir en una cr&iacute;tica concreta y razonada de los fundamentos de la sentencia, en la que se demuestre punto por punto la existencia de errores de hecho o de derecho en que pudiera haber incurrido el juzgador, o las omisiones, defectos, vicios o excesos que pueda contener, no pudiendo calificarse como agravios las simples expresiones reiterativas de argumentaciones antes vertidas en similares t&eacute;rminos en la primera instancia del proceso y que han sido desechadas por el juez con fundamentos no contradichospor el recurrente. La instancia de Alzada requiere el enjuiciamiento del fallo por parte del recurrente, quien es quien tiene la disponibilidad y medida del recurso. Por ello, el simple disentir con el pronunciamiento dictado, discrepando con la interpretaci&oacute;n dada y sin fundamentar la oposici&oacute;n o sin dar bases jur&iacute;dicas a un distinto punto de vista no es expresar agravios." (5&deg;CC 6-11-2012 causa N&ordm; 151.701/13.027, caratulada "LEGUIZA ALVAREZ JOS&Eacute; ANTONIO C/ SOSA ALEJANDRO Y OTS. P/ DA&Ntilde;OS Y PERJUICIOS). </p>
<p>Ya Podetti dijo que se deben puntualizar los motivos por los cuales una decisi&oacute;n no es justa mediante una expresi&oacute;n clara sin remisiones a otras actuaciones (C&oacute;digo Procesal Civil de la Provincia de Mendoza T I coordinado por Horacio Gianella. Ed La ley pag 1024 y ss) Con el mismo criterio en esta obra se sistematizan nueve reglas que debe cumplir una expresi&oacute;n de agravios para ser suficiente, y entre ellas viene al caso traer a colaci&oacute;n que debe procurarse demostrar los errores f&aacute;cticos o jur&iacute;dicos y seleccionar argumentos dirimentes de la sentencia sin limitarse a reiterar argumentos ya usados. </p>
<p>En este orden de ideas considero que las quejas no toman en cuenta el resultado de todo el material probatorio ya analizado, con lo cual son claramente insuficientes a los fines que se pretenden ( art. 137 del C.P.C.). </p>
<p>Respecto a la incapacidad el perito dijo que la paciente presenta falta de sensibilidad y molestias, lo cual no ha sito tenido en cuenta por los apelantes.Unido a ello destaco que le fue colocada una malla, en este aspecto son conocidas las incomodidades que ellas pueden presentar y no se ha acreditado que la incorporaci&oacute;n de la misma no se debiese al proceso evolutivo de la primera intervenci&oacute;n. </p>
<p>Por lo dem&aacute;s, se ha establecido el monto en base a f&oacute;rmula matem&aacute;ticas y se ha tenido en cuenta la actividad a la que se dedicaba la paciente sin m&aacute;s expresiones, lo cual, si bien podr&iacute;a considerarse escueto es suficiente para sustentar el rubro y tampoco el apelante ha incorporado objeciones relevantes que permitan modificar lo resuelto (art. 137 del C.P.C.). </p>
<p>De igual modo en cuanto al da&ntilde;o moral tamposo se ha tenido en cuenta que la paciente permaneci&oacute; internada durante un extenso per&iacute;odo, sufri&oacute; numerosas intervenciones, tratamientos, an&aacute;lisis y dem&aacute;s, - seg&uacute;n las testigos que declararon-, modific&oacute; su estilo de vida. Ello as&iacute;, considero que tambi&eacute;n en este caso los agravios no alcanzan para disminuir el monto otorgado por lo que propongo confirmar el fallo tambi&eacute;n en este aspecto ( art. 137 del C.P.C.). </p>
<p>Por &uacute;ltimo, respecto de los intereses, las accionadas solicitan que en caso de no haberse reglamentado por parte del Banco Central de la Rep&uacute;blica Argentina se aplique la tasa activa qu e informa el Banco de la Naci&oacute;n Argentina. </p>
<p>Al respecto observo que s&oacute;lo en el caso de los gastos m&eacute;dicos la sentencia dispone que luego del d&iacute;a 1 de agosto de 2015 se apliquen los interses moratorios calculados a la tasa promedio que publica el Banco Central de la Rep&uacute;blica Argentina. </p>
<p>El planteo ya ha sido tratado por este Tribunal. En virtud que la norma citada no ha sido reglamentada, por razones de seguridad jur&iacute;dica, corresponde no apartarse de la doctrina obligatoria del plenario "Aguirre" (art. 149 del C.P.C.). Por tanto, desde la fecha indicada en la sentencia respecto de los gastos corresponde se aplique la tasa activa cartera general nominal anual vencida a treinta d&iacute;as del Banco de la Naci&oacute;n Argentina (T.N.A.Conf. S.C.J. de Mendoza en pleno, Expte. N&deg; 93.319, "Aguirre, Humberto por s&iacute; y por su hijo menor en J&deg; 146.708/39.618 Aguirre, Humberto c/ O.S.E.P. p/ Ejecuci&oacute;n de sentencia s/Inconstitucionalidad", 28/05/2009, L.S. 401-215) A partir del 30 de octubre de 2.017, deber&aacute; regir la tasa dispuesta por la Suprema Corte Provincial en sentencia plenaria dictada en autos n&deg; 13-00845768-3/1, "Citibank N.A. en j: 28.144 &lsquo;Lencinas, Mariano c/ Citibank N.A. p/ despido&rsquo; p/ Rec. Ext. de Inconst-Casaci&oacute;n" (tasa para la l&iacute;nea de pr&eacute;stamos personales del Banco de la Naci&oacute;n Argentina, denominados "Libre Destino", a 36 meses), tasa que debe ser mantenida hasta el 01/01/2018, fecha de entrada en vigencia de la Ley N&deg; 9041, a partir de la cual y hasta su efectivo pago deber&aacute;n computarse los previstos en su art. 1, primer p&aacute;rrafo, es decir, los equivalentes a la evoluci&oacute;n de la serie de la Unidad de Valor Adquisitivo (U.V.A.) que publica el Banco Central de la Rep&uacute;blica Argentina (B.C.R.A.). </p>
<p>Por todo lo expuesto propongo hacer lugar parcialmente al recurso interpuesto, s&oacute;lo en cuanto a los intereses a aplicar a los gastos y rechazar el resto de los agravios. As&iacute; voto. </p>
<p>Sobre la misma cuesti&oacute;n las Dra. Landaburu y Coussirat por las razones dadas, adhieren al voto precedente. </p>
<p>SOBRE LA SEGUNDA CUESTION LA DRA. MOUREU DIJO: </p>
<p>Atento al resultado del recurso corresponde imponer costas a los apelantes vencidos. No se imponen costas en cuanto a los intereses debido a que la modificaci&oacute;n s&oacute;lo implica adecuar lo resuelto al fallo del Superior Tribunal y la nueva legislaci&oacute;n. (arts. 35 y 36 del C.P.C. Art. 118 LS) As&iacute; voto. </p>
<p>Sobre la misma cuesti&oacute;n las Dras.Landaburu y Coussirat por las razones dadas, adhieren al voto precedente. </p>
<p>Con lo que se dio por terminado el acto y se procedi&oacute; a dictar la sentencia que a continuaci&oacute;n se inserta. </p>
<p>SENTENCIA: </p>
<p>Mendoza, 03 de diciembre de 2018. </p>
<p>El m&eacute;rito del acuerdo que antecede, el Tribunal RESUELVE: </p>
<p>I.- Hacer lugar parcialmente a los recursos de fs. 254 y 156 contra la sentencia de fs. 248/252 y en consecuencia agregar al resolutivo I de fs. 251 vta el siguiente p&aacute;rrafo: "En el caso de los gastos m&eacute;dicos deber&aacute;n aplicarse los intereses previstos en los considerandos de la sentencia de alzada". </p>
<p>II- Imponer costas a los apelantes vencidos. </p>
<p>III- Regular honorarios a los Dres. JULIO TARQUINI, ANTONIO E. LOGRIPPO, FERNANDO P&Eacute;REZ BRENNAN en las sumas de $.; $. y $. en tanto se rechaza el recurso de la demandada, sin perjuicio de I.V.A. y complementarios seg&uacute;n corresponda ( arts. 15, 31 y 13 LA). </p>
<p>IV- Regular honorarios a los Dres. JULIO TARQUINI, ANTONIO E. LOGRIPPO, EZEQUIEL IBA&Ntilde;EZ Y MAR&Iacute;A DEL PILAR VARAS en las sumas de $.; $. y $. y $. en tanto se rechaza el recurso de la aseguradora, sin perjuicio de I.V.A. y complementarios seg&uacute;n corresponda ( arts. 15, 31 y 13 LA). </p>
<p>V- Regular los honorarios diferidos a fs. 404 a los Dres. JULIO TARQUINI, ANTONIO E. LOGRIPPO, FERNANDO y P&Eacute;REZ BRENNAN en las sumas de $.; $. y $. sin perjuicio de I.V.A. y complementarios seg&uacute;n corresponda. </p>
<p>NOTIF&Iacute;QUESE y BAJEN. </p>
<p>DRA. BEATRIZ MOUREU </p>
<p>Camarista </p>
<p>DRA. CECILIA LANDABURU </p>
<p>CONJUEZ DE C&Aacute;MARA </p>
<p>DRA. MARIA LUZ COUSSIRAT </p>
<p>CONJUEZ DE C&Aacute;MARA</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
</script>

</body>
</html>
