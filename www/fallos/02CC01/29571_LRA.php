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
<title>L. R. A.</title>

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
	<div class="expediente">L., R. A. VS. RIVAS, NELSON JES&Uacute;S Y OTRA S. DA&Ntilde;OS Y PERJUICIOS</div>
	<div class="fecha">16/08/2018</div>
	<div class="tribunal">PRIMERA C&Aacute;MARA EN LO CIVIL - SAN RAFAEL -  Mendoza </div>
		
	<div id="ediOrigen">			
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 6683/18</span></p>	
			<div class="sumarios">
				<h4>Responsabilidad civil por accidentes de tr&aacute;nsito - Giro a la izquierda</h4>
				<p>Con base en los elementos probatorios obrantes en autos no cabe ninguna duda de la responsabilidad exclusiva del conductor demandado en el hecho objeto de autos quien, sin tomar la debida precauci&oacute;n, comenz&oacute; una maniobra consistente en incorporarse al tr&aacute;fico y girar a la izquierda sin constatar previamente que por la misma arteria y a la par suyo no se desplazara ning&uacute;n otro veh&iacute;culo; y en este orden de ideas, no se advierte reproche alguno en la conducta de la actora que permita atribuirle alg&uacute;n grado de responsabilidad en el hecho. La pericia dictamina que circulaba a 45 km/h previo a la colisi&oacute;n, es decir, dentro de los l&iacute;mites de velocidad autorizados (art. 69, Ley 6082 de Mendoza). Quedan descartados, entonces, el exceso de velocidad y la maniobra de sobrepaso, as&iacute; como que la actora haya desatendido alguna se&ntilde;al o conducta que anticipara el giro de la camioneta. Ante estas circunstancias, no resulta acertado el razonamiento de la a quo al considerar que la motocicleta fue embestida al realizar una maniobra de adelantamiento prohibida y que por ello la v&iacute;ctima caus&oacute; su propio da&ntilde;o, en concurrencia causal con el riesgo creado por la camioneta.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		

		

		
<div id="texto" class="datos">
	<p>&nbsp;<br><b>Fallo</b></p>
	<p>En la Ciudad de San Rafael, Provincia de Mendoza, a los diecis&eacute;is d&iacute;as del mes de agosto de dos mil dieciocho, se re&uacute;ne la Excma. C&aacute;mara Primera de Apelaciones en lo Civil, Comercial, Minas, de Paz, Tributario y Familia de la Segunda Circunscripci&oacute;n Judicial, compuesta por los se&ntilde;ores Jueces doctores: SEBASTI&Aacute;N ARIEL MAR&Iacute;N y DAR&Iacute;O FERNANDO BERMEJO, en ausencia de la Dra. LILIANA GAIT&Aacute;N, por haberse acogido a los beneficios de la jubilaci&oacute;n, quienes trajeron a deliberaci&oacute;n para resolver en definitiva la presente causa N&deg; 29.571/33.177, caratulada: "L., R. A. C/ RIVAS, NELSON JES&Uacute;S Y OTRA Y SU ACUMULADO 34.638 (PZA. SEP.- DECLINA CITACI&Oacute;N EN GARANT&Iacute;A) P/ D. Y P. (accidentes de tr&aacute;nsito)", originaria del Tercer Juzgado Civil, Comercial y Minas de General Alvear, de esta Segunda Circunscripci&oacute;n Judicial, venida a conocimiento del Tribunal en virtud del recurso de apelaci&oacute;n de fs. 315, contra la resoluci&oacute;n de fs. 307/312 vta.-</p>
 <p>Llegados los autos a esta C&aacute;mara, a fs. 321, el Tribunal ordena expresar agravios al apelante, lo que es cumplido a fs. 325/329 vta. Corrido traslado a la citada en garant&iacute;a y al demandado, no contestaron. Con lo cual queda la causa en estado de fallo, practic&aacute;ndose a fs. 335 el correspondiente sorteo de votaci&oacute;n; cuyo resultado es el siguiente doctores: Dar&iacute;o Fernando Bermejo y Sebasti&aacute;n Ariel Mar&iacute;n.-</p>
 <p>De conformidad con lo que establece el art. 141 del C&oacute;digo Procesal Civil, se plantean las siguientes cuestiones a resolver:</p>
 <p>1ra.: &iquest;Es justa la sentencia?</p>
 <p>2da.: Costas y honorarios.-</p>
 <p>SOBRE LA PRIMERA CUESTI&Oacute;N EL DR. BERMEJO, DIJO:</p>
 <p>I.- Antecedentes</p>
 <p>a) En estos autos se tramit&oacute; una demanda por da&ntilde;os y perjuicios originada en un accidente de tr&aacute;nsito acaecido el d&iacute;a 31/05/2008, aproximadamente a las 18.30 hs., en el que colisionaron una moto conducida por la actora y una camioneta, al mando del demandado, en el departamento de General Alvear.-</p>
 <p>Reclam&oacute; la suma de $ 134.287, por da&ntilde;o emergente, incapacidad (da&ntilde;o f&iacute;sico y psicol&oacute;gico) y da&ntilde;o moral.-</p>
 <p>La actora cit&oacute; en garant&iacute;a a Compa&ntilde;&iacute;a Ant&aacute;rtida Argentina de Seguros. Se sustanci&oacute; en pieza separada un incidente de declinaci&oacute;n por las causales de omisi&oacute;n de denuncia y culpa grave del asegurado, que se resolvi&oacute; rechazando la primera y difiriendo la segunda para el momento de sentencia. La pieza se acumul&oacute; a los principales a fs. 151.-</p>
 <p>El demandado, luego de relatar su versi&oacute;n de los hechos, sostuvo que el accidente se produjo por la conducta de la v&iacute;ctima, por lo que solicit&oacute; el rechazo de la demanda.-</p>
 <p>b) En lo que hace al objeto del recurso, la Jueza de grado resolvi&oacute; hacer lugar parcialmente a la demanda, atribuyendo un 30 % de responsabilidad al demandado y un 70 % a la actora.-</p>
 <p>Consider&oacute; que la pericia mec&aacute;nica y el informe policial presentaban diferencias, y concluy&oacute; que el accidente se produjo cuando la camioneta Chevrolet Silverado conducida por el demandado circulaba por ruta 143, de Sur a Norte, y detr&aacute;s circulaba la motocicleta con la actora y una acompa&ntilde;ante; al intentar girar a la izquierda la camioneta para ingresar a calle Santa Fe, impact&oacute; a la moto. Sostuvo que la maniobra de sobrepaso de la motocicleta fue indebida pues exist&iacute;a l&iacute;nea amarilla; por su parte, la camioneta no tom&oacute; las debidas precauciones previas al giro. Por tanto, determin&oacute; que existi&oacute; concurrencia causal entre el riesgo creado por la circulaci&oacute;n vehicular en un 30 % y el hecho de la v&iacute;ctima, en un 70 %.-</p>
 <p>Extendi&oacute; la responsabilidad del demandado a su aseguradora, en forma concurrente.-</p>
 <p>Respecto a los da&ntilde;os reclamados:</p>
 <p>- Gastos m&eacute;dicos: hizo lugar al pedido de $ 1.000, m&aacute;s intereses desde el hecho seg&uacute;n plenario "Aguirre".-</p>
 <p>- Incapacidad sobreviniente: aplic&oacute; el m&eacute;todo de renta vitalicia para lo que tuvo en cuenta un 31,35 % de incapacidad determinado por la pericia traumatol&oacute;gica, y que la actora no trabajaba, por lo que recurri&oacute; al Salario M&iacute;nimo Vital y M&oacute;vil (S.M.V.M.) al momento del hecho. Cuantific&oacute; el rubro en la suma de $ 140.915,38 seg&uacute;n f&oacute;rmula "M&eacute;ndez", m&aacute;s $ 8.000 por tratamientos ambulatorios; lo que devengar&aacute; el 5 % de inter&eacute;s anual desde el momento del hecho hasta la sentencia, y desde all&iacute; hasta el pago, tasa activa Banco Naci&oacute;n.-</p>
 <p>- Da&ntilde;o moral: hizo lugar al pedido de $ 40.000, m&aacute;s intereses devengados de la misma forma.-</p>
 <p>Seg&uacute;n los porcentajes de responsabilidad determinados, la demanda prosper&oacute; parcialmente por la suma de $ 59.974,61.-</p>
 <p>II.- Recurso de la parte actora</p>
 <p>II. a.- La parte actora se agravia por err&oacute;nea apreciaci&oacute;n de la prueba, err&oacute;nea distribuci&oacute;n de culpas y falta de fundamentaci&oacute;n.-</p>
 <p>Sostiene que la a quo se habr&iacute;a apartado de las conclusiones del perito sin debida fundamentaci&oacute;n; aparentemente justificado en que en la mayor&iacute;a de los casos ambos veh&iacute;culos circulan por la misma v&iacute;a de circulaci&oacute;n, ser&iacute;a anormal que un veh&iacute;culo estacionado en la banquina salga y gire a la izquierda. Considera que ese razonamiento no se condice con indicios como el punto de colisi&oacute;n y los da&ntilde;os de la camioneta; y que estos indicios, asimismo, no se corresponden con la afirmaci&oacute;n dogm&aacute;tica de la a quo de que la motocicleta estaba efectuando en una maniobra de sobrepaso al momento del impacto. Resalta que la sentencia se apoya en una presunci&oacute;n, en lo que habitualmente ocurre en casos iguales, pero ello no ser&iacute;a suficiente para apartarse de la pericia, que se funda en datos cient&iacute;ficos; la juzgadora no fundament&oacute; su versi&oacute;n de los hechos probando lo err&oacute;neo del dictamen pericial.-</p>
 <p>Cita jurisprudencia de la Corte Provincial relativa a la valoraci&oacute;n de la prueba pericial y concluye que la sentencia no se encuentra debidamente fundada en cuanto al apartamiento del dictamen del perito mec&aacute;nico, por lo que solicita la modificaci&oacute;n de la sentencia condenando al demandado por el total de los da&ntilde;os.-</p>
 <p>II. b.- Tambi&eacute;n se agravia por la cuantificaci&oacute;n de los da&ntilde;os, espec&iacute;ficamente por tomar el monto de $ 980, S.M.V.M. al momento del hecho, cuando, por tratarse de una obligaci&oacute;n de valor, debi&oacute; actualizarse a la fecha de sentencia, sobre la suma de $ 8.860, que era el S.M.V.M. vigente a esa fecha. Utilizando los mismos par&aacute;metros que la jueza de grado, el monto final ser&iacute;a de $ 1.259.766,90 seg&uacute;n la f&oacute;rmula "Mendez", sin aplicar la reducci&oacute;n por su responsabilidad en el hecho. Por lo tanto, solicita se modifique el monto de condena, actualiz&aacute;ndolo a la fecha de sentencia.-</p>
 <p>III.- La soluci&oacute;n del caso</p>
 <p>III. a.- Atribuci&oacute;n de responsabilidad</p>
 <p>1).- Conforme surge de los agravios vertidos por la apelante, la queja sobre la mec&aacute;nica del accidente ha quedado circunscripta a la circunstancia de si el demandado circulaba por la ruta o se encontraba estacionado en la banquina, en forma previa al impacto. Se queja de las conclusiones de la Jueza pues se habr&iacute;a apartado del dictamen del perito mec&aacute;nico sin la debida justificaci&oacute;n y habr&iacute;a decidido en base a sus presunciones. Sobre esta argumentaci&oacute;n pretende la modificaci&oacute;n de la distribuci&oacute;n de responsabilidades.-</p>
 <p>2).- La prueba rendida al respecto es escasa, no hubo testigos presenciales y las opiniones de los expertos difieren en la descripci&oacute;n del hecho.-</p>
 <p>La Jueza de grado efectivamente dio cuenta de que existe una divergencia entre la pericia mec&aacute;nica y el informe de polic&iacute;a vial en relaci&oacute;n a si la camioneta se encontraba en la banquina o en circulaci&oacute;n por la ruta, previo a la colisi&oacute;n, y que dicha cuesti&oacute;n deb&iacute;a dilucidarse; valor&oacute; en forma conjunta la prueba rendida y concluy&oacute; que en una maniobra de sobrepaso indebida, la moto fue embestida por la camioneta, por lo que el hecho de la v&iacute;ctima interrumpi&oacute; el nexo causal iniciado con la maniobra de giro de la demandada.-</p>
 <p>La actora se queja por cuanto estas conclusiones se apartan de la pericia mec&aacute;nica rendida en el expediente.-</p>
 <p>El perito mec&aacute;nico explic&oacute; que "dada la trayectoria post impacto, de ambos protagonistas, se observa el sentido de marcha del veh&iacute;culo dominante, que describe un arco y se introduce en calle Santa Fe, impulsando y arrastrando al veh&iacute;culo menor. Esto indica que el veh&iacute;culo sale de una posici&oacute;n al Este de la mano al Norte, situ&aacute;ndose en la banquina, para girar". Requerido para que indique en qu&eacute; lugar se encontraba estacionada la camioneta, respondi&oacute; que, "en [su] opini&oacute;n se encontraba estacionada sobre la banquina (Puede ser pisando el margen Este)".-</p>
 <p>El informe de polic&iacute;a cient&iacute;fica concluy&oacute; que ambos veh&iacute;culos transitaban por la ruta antes del choque, y que al momento de sobrepasar la moto a la camioneta, aquella fue embestida por &eacute;sta.-</p>
 <p>Las declaraciones de las partes nada esclarecen al respecto. La actora, en la absoluci&oacute;n de posiciones rendida en el tr&aacute;mite por declinaci&oacute;n de la aseguradora, afirma que previo al impacto la camioneta estaba estacionada (fs. 104 y vta.). Por su parte, en su declaraci&oacute;n espont&aacute;nea a la polic&iacute;a al momento del hecho, el demandado describe que circulaba por la ruta y al llegar a la intersecci&oacute;n con Santa Fe, gir&oacute; a la izquierda (fs. 1 del expediente penal).-</p>
 <p>Por otro lado, ambos informes t&eacute;cnicos coinciden en ubicar el punto probable de impacto cerca de la l&iacute;nea media de la ruta, 8 mts. al Sur del eje medio de calle Santa Fe aproximadamente; que la camioneta result&oacute; embistente f&iacute;sico de la moto, con arrastre por derrape de unos 10 mts., culminando ese arrastre en el ingreso de calle Santa Fe, donde hab&iacute;a arenilla sobre el asfalto, seg&uacute;n describe el acta policial.-</p>
 <p>El giro a la izquierda estaba permitido, seg&uacute;n la se&ntilde;alizaci&oacute;n horizontal que describe el croquis policial, que indica l&iacute;nea discontinua blanca y el cese de la l&iacute;nea amarilla continua en los extremos de calle Santa Fe.-</p>
 <p>La cuesti&oacute;n de si la camioneta estaba en movimiento o estacionada en la banquina antes de efectuar el giro es decisiva para determinar las responsabilidades de los part&iacute;cipes en el hecho.-</p>
 <p>Teniendo en cuenta las circunstancias que no han sido cuestionadas, las partes coinciden en que circulaban en igual sentido de marcha y, por otro lado, las pericias son contestes en ubicar el punto de impacto cerca de la l&iacute;nea media de la ruta, sin traspasar a la mano contraria.-</p>
 <p>Estos datos se ajustan a las conclusiones del perito mec&aacute;nico en cuanto describe que la camioneta estaba sobre la banquina antes de girar, conforme la trayectoria que han seguido ambos rodados. En efecto, si la moto intentaba sobrepasar a la camioneta, teniendo en cuenta el ancho de la misma, la colisi&oacute;n debi&oacute; ocurrir sobre la banda lateral contraria a la que circulaban, y no sobre el mismo carril, pues las dimensiones de la camioneta impedir&iacute;an un adelantamiento de la moto sin cruzar a la mano contraria.-</p>
 <p>Asimismo, los da&ntilde;os que se observan en la camioneta, en las fotos de fs. 23 del expediente penal, concuerdan con la explicaci&oacute;n dada en la pericia mec&aacute;nica acerca de c&oacute;mo pudieron desencadenarse las maniobras. El perito describi&oacute; que, dada la trayectoria post impacto de ambos rodados, el veh&iacute;culo mayor estaba en la banquina al costado de la ruta y, al efectuar un arco para introducirse en calle Santa Fe, embisti&oacute; a la motocicleta arrastr&aacute;ndola hasta ingresar a la arteria.-</p>
 <p>Respecto del m&eacute;rito de las pericias, este Tribunal ha dicho que "cuando el an&aacute;lisis formulado por el perito consiste en un estudio prolijo y sus conclusiones surgen como consecuencia l&oacute;gica, debe estarse a ellos a falta de pruebas que las destruyan" (L.A.C. 52, FS. 351/364, 05/09/2007), pues "para apartarse el juzgador de las conclusiones allegadas por el experto debe hallarse asistido de razones muy fundadas, porque si bien es verdad que las normas procesales no acuerdan al dictamen car&aacute;cter de prueba legal y le permiten al magistrado formular su propia conclusi&oacute;n al respecto, es evidente que esto, en cuanto importa la necesidad de una apreciaci&oacute;n cr&iacute;tica en un campo del saber naturalmente ajeno al hombre de derecho, ha de apoyarse en otros elementos de juicio que permitan fehacientemente concluir el error o el inadecuado uso que en el caso el perito ha hecho de los conocimientos cient&iacute;ficos de los que por su profesi&oacute;n o t&iacute;tulo habilitante necesariamente ha supon&eacute;rsele dotado" (L.S.C. 42, FS. 101/114, 03/12/2003).-</p>
 <p>En el caso, adem&aacute;s del valor por emanar de un experto, la pericia mec&aacute;nica se corresponde con las dem&aacute;s constancias de la causa, se rindi&oacute; con el debido control de las partes y ninguna formul&oacute; objeciones a su m&eacute;rito.-</p>
 <p>Por lo tanto, debe tenerse por cierta la conclusi&oacute;n del perito mec&aacute;nico en cuanto la camioneta estaba sobre la banquina, en el costado Este de la ruta, antes de efectuar el giro.-</p>
 <p>3).- En estas condiciones, el demandado debi&oacute; extremar las precauciones, asegur&aacute;ndose de no entorpecer la circulaci&oacute;n ni generar riesgos para s&iacute; o para terceros antes de emprender el cruce de la ruta.-</p>
 <p>As&iacute; lo ha entendido este Tribunal el expresar que: "Quien va a realizar una maniobra que implica afectar el desplazamiento rectil&iacute;neo por una arteria, debe adoptar las m&aacute;ximas precauciones de atenci&oacute;n y prudencia de modo de no generar peligro para s&iacute; ni para terceros. Ello implica reducir adecuadamente la velocidad, ce&ntilde;irse a la parte izquierda de la calzada por lo menos treinta metros antes de iniciar la maniobra, la que deber&aacute; anunciar con suficiente anticipaci&oacute;n (conf. art. 43 del Dec. 200/79 regl. de la Ley 4305), y obviamente no concretarla hasta estar seguro de no erigirse en un obst&aacute;culo peligroso para los dem&aacute;s (conf. art. 61 del cit. Dec.)." (LSC N&deg; 39, 04-11-99, fs. 437/444).-</p>
 <p>En base a los elementos probatorios referidos, no cabe ninguna duda de la responsabilidad exclusiva del conductor demandado en el hecho objeto de autos quien, sin tomar la debida precauci&oacute;n, comenz&oacute; una maniobra consistente en incorporarse al tr&aacute;fico y girar a la izquierda sin constatar previamente que por la misma arteria y a la par suyo no se desplazara ning&uacute;n otro veh&iacute;culo.-</p>
 <p>En tal sentido se ha resuelto que: "No se olvide que quien ingresa a la l&iacute;nea de circulaci&oacute;n desde cualquier estacionamiento, produce una situaci&oacute;n de riesgo, ya que introduce una alteraci&oacute;n en el curso normal del desplazamiento vehicular en la v&iacute;a p&uacute;blica; motivo por el cual quien la realice est&aacute; obligado a tomar todos los recaudos indispensables para evitar la producci&oacute;n de da&ntilde;os en la persona o bienes de terceros." (LSC N&deg; 38, 21.11.96; FS. 473/483). "No se olvide que la citada maniobra, significaba pretender incorporarse a la circulaci&oacute;n; y quien as&iacute; hace debe efectuarla 'a paso de hombre, evitando in&uacute;tiles molestias y alarmas' (art. 35 del Dec. N1 200/79 regl. de la Ley 4305). En tales circunstancias es necesario que se agote la prudencia al incorporarse al tr&aacute;nsito, cercior&aacute;ndose de que la calle est&eacute; libre de otros rodados, que tornen peligR. la maniobra para s&iacute; o para terceros, y en caso de que a una prudencial proximidad se advirtiese a otro veh&iacute;culo, se ha de cederle el paso a quien ya se encuentra circulando de ese modo. No es previsible para quien circula, la s&uacute;bita aparici&oacute;n de un veh&iacute;culo que sale de su estacionamiento." (L.S.P. N&deg; 20, 04.08.94, FS. 147/153).-</p>
 <p>En este orden de ideas, no advierto reproche alguno en la conducta de la actora que permita atribuirle alg&uacute;n grado de responsabilidad en el hecho. La pericia dictamina que circulaba a 45 km/h previo a la colisi&oacute;n, es decir, dentro de los l&iacute;mites de velocidad autorizados (art. 69, Ley 6082).-</p>
 <p>Quedan descartados, entonces, el exceso de velocidad y la maniobra de sobrepaso, as&iacute; como que la actora haya desatendido alguna se&ntilde;al o conducta que anticipara el giro de la camioneta.-</p>
 <p>Ante estas circunstancias, no resulta acertado el razonamiento de la Jueza de grado al considerar que la motocicleta fue embestida al realizar una maniobra de adelantamiento prohibida y que por ello la v&iacute;ctima caus&oacute; su propio da&ntilde;o, en concurrencia causal con el riesgo creado por la camioneta.-</p>
 <p>En consecuencia, corresponde admitir el recurso de la actora, eximi&eacute;ndola de responsabilidad en el hecho.-</p>
 <p>III. b.- Cuantificaci&oacute;n de la incapacidad. Base de c&aacute;lculo</p>
 <p>En su segundo agravio la actora cuestiona la base que se tom&oacute; para calcular la indemnizaci&oacute;n por incapacidad f&iacute;sica. Espec&iacute;ficamente, por haberse tomado como referencia el Salario M&iacute;nimo Vital y M&oacute;vil vigente al momento del hecho, 31/05/2008, en lugar del vigente a la fecha de sentencia, 10/11/2017.-</p>
 <p>La efectivizaci&oacute;n del principio de reparaci&oacute;n plena (art. 1740 del C.C.C.N.) requiere que este tipo de da&ntilde;os sean fijados al momento de la decisi&oacute;n, sin perder de vista los criterios de realidad econ&oacute;mica, preservando la acreencia del envilecimiento del signo monetario. Rige en este aspecto un principio fundamental que, como regla, implica que el da&ntilde;o resarcible debe ser valorado judicialmente al tiempo de la sentencia o al momento m&aacute;s pr&oacute;ximo a &eacute;sta que sea posible. Por tratarse de una obligaci&oacute;n de valor, debe estarse a lo dispuesto en el art. 772 del C.C.C.N., que dispone que la cuantificaci&oacute;n se realice atendiendo al valor real al momento en que corresponda tomar en cuenta para la evaluaci&oacute;n de la deuda (conf. PIZARRO-VALLESPINOS, "Tratado de Responsabilidad Civil", Ed. Rubinzal Culzoni, 2017, t. I, p. 572).-</p>
 <p>En consonancia con tal car&aacute;cter de la obligaci&oacute;n, tambi&eacute;n cabe recordar que tanto esta C&aacute;mara como la Suprema Corte de Justicia han resaltado que no se afecta el principio de congruencia si se concede en concepto de incapacidad una suma mayor que la peticionada en la demanda, desde que el monto original que se reclama es s&oacute;lo estimativo y sujeto a las pruebas a rendirse y a la discrecionalidad del Tribunal ejercida dentro de los l&iacute;mites de la razonabilidad (conf. esta C&aacute;mara L.S.C. 51, FS. 115/137, 15/09/2016; S.C.J.M., expte. 13-00506081-2/2, 30/08/2016).-</p>
 <p>Por lo tanto, le asiste raz&oacute;n a la apelante en cuanto debi&oacute; tomarse para la base de c&aacute;lculo el S.M.V.M. a la fecha de la sentencia, por ser la manera m&aacute;s adecuada para resarcir los da&ntilde;os por incapacidad y, a diferencia del c&aacute;lculo que efectu&oacute;, tambi&eacute;n la edad de la v&iacute;ctima debe considerarse a esa fecha para mantener la proporcionalidad entre las variables.-</p>
 <p>Si se aplican las f&oacute;rmulas matem&aacute;ticas propuestas por la actora y utilizadas en la sentencia de grado, se deben tomar en cuenta los siguientes par&aacute;metros: incapacidad del 31,35 %; 44 a&ntilde;os de edad a la fecha de sentencia (fs. 2); S.M.V.M. de $ 8.860 a la fecha de sentencia (Res. 3-E/2017 del Ministerio de Trabajo, Empleo y Seguridad Social). Por aplicaci&oacute;n de f&oacute;rmula "M&eacute;ndez" se obtiene la suma de $ 866.047,75; y seg&uacute;n la f&oacute;rmula "Vuoto", el monto es de $ 424.788,22 (https://garciaalonso.com.ar/calculadora-vuoto-mendez/#resultados).-</p>
 <p>Ahora bien, en relaci&oacute;n al uso de las f&oacute;rmulas matem&aacute;ticas, atento a la norma del art. 1746 del C.C.CN., este Tribunal ha sostenido que el resultado obtenido por este medio, debe tomarse como un valor de referencia, debiendo adecuarse a las dem&aacute;s circunstancias del caso (conf. LSC N&deg; 49, fs. 408/416, 30/12/2014; LSC N&deg; 50, fs. 285/299, 10/12/2015; LSC N&deg; 50, fs. 411/424, 15/04/2016).-</p>
 <p>Comentando este texto, el Dr. Jorge Mario Gald&oacute;s, explica que "la norma regula la indemnizaci&oacute;n por incapacidad sobreviniente permanente y admite que se concrete mediante la utilizaci&oacute;n de los criterios cl&aacute;sicos y los que atienden a las f&oacute;rmulas matem&aacute;ticas, pero sin estricto y matem&aacute;tico acatamiento a ellas, porque act&uacute;a el prudente arbitrio (que no es arbitrariedad) judicial. Esta conclusi&oacute;n se desprende de la interpretaci&oacute;n del texto que no menciona que la intervenci&oacute;n de un capital sea la &uacute;nica y exclusiva modalidad de cuantificaci&oacute;n del da&ntilde;o" (C&oacute;digo Civil y Comercial de la Naci&oacute;n Comentado, Dir. LORENZETTI, Ricardo Luis, Rubinzal Culzoni, Santa Fe, 2015, T. VIII, pp. 528).-</p>
 <p>En autos, la prueba sobre las circunstancias que rodean a la actora surge principalmente del examen del perito traumat&oacute;logo. En su demanda, a dos a&ntilde;os del accidente, refiri&oacute; que padece secuelas de orden f&iacute;sico por el traumatismo en su miembro superior izquierdo y por la fractura de clav&iacute;cula, que afectaron las partes blandas; que sufre mareos, cervicobraquialgias, contractura y disminuci&oacute;n de la movilidad cervical, por el latigazo cervical provocado por el golpe. Al solicitar la cuantificaci&oacute;n del rubro se hizo cargo de que las f&oacute;rmulas matem&aacute;ticas no son el &uacute;nico par&aacute;metro a considerar y, en tal sentido, estar&iacute;a a la prueba que se rindiera. Esta prueba -como se dijo- se reduce a la pericia traumatol&oacute;gica, si bien las explicaciones y conclusiones del perito se compadecen con el escueto relato del escrito inicial. El profesional describi&oacute; que en la zona de la fractura le ha quedado a la actora un bulto visible y doloroso, que le causa molestias o dolores al realizar las tareas cotidianas; que reaparecen dolores de columna y cabeza que se prolongan aproximadamente por una semana; a veces sufre adormecimiento en algunos dedos de su mano izquierda; presenta hipotrofia (disminuci&oacute;n de la masa muscular) y limitaci&oacute;n en los movimientos en el hombro izquierdo, que repercute en la fuerza y resistencia del miembro. Tambi&eacute;n advierte que la zona cervical presenta limitaciones en los movimientos y dolores a la palpaci&oacute;n. Relat&oacute; que las afecciones se encuentran consolidadas en el tiempo, por eso recomend&oacute; tratamientos que apuntar&iacute;an a mitigar los s&iacute;ntomas y dolores. Debe advertirse que el examen del que surgen estas observaciones se practic&oacute; a ocho a&ntilde;os del accidente.-</p>
 <p>En relaci&oacute;n a las actividades que desempe&ntilde;aba, acompa&ntilde;&oacute; un bono de sueldo como empleada en un establecimiento en la categor&iacute;a de operario de invernadero, correspondiente al mes anterior al del accidente, pero sobre ello no se aport&oacute; m&aacute;s prueba; las testigos, preguntadas por este punto, contestaron que no trabajaba al momento del accidente, pero luego habr&iacute;a vuelto a trabajar; no obstante, los relatos no son certeros sobre el tema (fs. 260/262).-</p>
 <p>Asimismo, tendr&iacute;a la guarda de tres sobrinas, conforme surge de la prueba aportada inicialmente y el relato de una testigo.-</p>
 <p>En casos que guardan similitud con el presente, y de fechas relativamente recientes, este Tribunal ha resuelto:</p>
 <p>- Autos N&deg; 28.657 (L.S.C. 51, fs. 310/321, 20/03/17); edad de la v&iacute;ctima: 28 a&ntilde;os; sexo: femenino; ocupaci&oacute;n: desocupada; incapacidad: 37 %; indemnizaci&oacute;n por la incapacidad: $ 400.000 al 20/03/2017.-</p>
 <p>- Autos N&deg; 28.961 (L.S.C. 52, fs. 117/132, 18/08/2017); edad de la v&iacute;ctima: 49 a&ntilde;os; sexo: femenino; ocupaci&oacute;n: empleada dom&eacute;stica; incapacidad: 40 %; indemnizaci&oacute;n por la incapacidad: $ 350.000 al 01/02/2017.-</p>
 <p>- Autos N&deg; 29.319 (L.S.C. 52, fs. 442/462, 16/04/2018); edad de la v&iacute;ctima: 49 a&ntilde;os; sexo: femenino; ocupaci&oacute;n: ama de casa; incapacidad: 45 %-50 %; indemnizaci&oacute;n por la incapacidad: $ 250.000 al 02/08/2017.-</p>
 <p>Por lo expuesto, respetando el principio de reparaci&oacute;n integral, las variables a tener en cuenta para fijar la indemnizaci&oacute;n por incapacidad f&iacute;sica y las facultades del juez para valorizar el da&ntilde;o, se estima prudente otorgar la suma total de $ 450.000 por el rubro incapacidad f&iacute;sica, a lo que deber&aacute; adicionarse el resto de los rubros que han sido consentidos.-</p>
 <p>Este monto devengar&aacute; intereses a la tasa activa para pr&eacute;stamos de libre destino a 36 meses del B.N.A. (conf. Plenario "Citibank") desde la fecha de la sentencia (10/11/2017) y hasta el 02/01/2018, que devengar&aacute; intereses a la tasa establecida en el art. 1&deg; de la Ley 9041.-</p>
 <p>IV.- Conclusi&oacute;n</p>
 <p>Por lo expuesto, corresponde admitir el recurso de la actora y, en consecuencia, modificar la sentencia en lo relativo a la atribuci&oacute;n de responsabilidad, concluyendo que la misma debe recaer en forma exclusiva sobre el demandado. Asimismo, debe admitirse el recurso en lo atinente al monto de la indemnizaci&oacute;n por incapacidad sobreviniente.-</p>
 <p>As&iacute; lo voto.-</p>
 <p>SOBRE LA MISMA CUESTI&Oacute;N, EL DR. MAR&Iacute;N DIJO:</p>
 <p>Que adhiere por sus fundamentos, al voto precedente.-</p>
 <p>SOBRE LA SEGUNDA CUESTI&Oacute;N EL DR. BERMEJO DIJO:</p>
 <p>I.- Las costas</p>
 <p>Corresponde imponer las costas devengadas en ambas instancias a la parte demanda y a la citada en garant&iacute;a (art. 36, ap. I, del C.P.C.), por resultar vencidas.-</p>
 <p>II.- Los honorarios</p>
 <p>Los honorarios de los profesionales letrados y peritos intervinientes en primera instancia deber&aacute;n adecuarse a los nuevos montos de sentencia.-</p>
 <p>Los honorarios de la Alzada se regulan a tenor de lo normado por los arts. 1, 2, 3, 4, 13, 15 y 31 de la Ley de Aranceles (3641).-</p>
 <p>As&iacute; lo voto.-</p>
 <p>SOBRE LA MISMA CUESTI&Oacute;N, EL DR. MAR&Iacute;N DIJO:</p>
 <p>Que adhiere por sus fundamentos, al voto precedente.-</p>
 <p>Con lo que se dio por terminado el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
 <p>SENTENCIA N&deg;.</p>
 <p>Y VISTOS:</p>
 <p>Por lo que resulta del acuerdo precedentemente celebrado, se</p>
 <p>RESUELVE:</p>
 <p>I. HACER LUGAR al recurso de apelaci&oacute;n de fojas trescientos veinticinco barra trescientos veintinueve vuelta (fs. 325/329 vta.) y, en consecuencia, REVOCAR los dispositivos I, II, III y V de la sentencia de fojas trescientos siete barra trescientos doce vuelta (fs. 307/312 vta.), los que quedar&aacute;n redactados de la siguiente manera:</p>
 <p>"I. HACER LUGAR a la demanda de da&ntilde;os y perjuicios y, en consecuencia, CONDENAR en forma concurrente al Sr. Nelson Jes&uacute;s Rivas y a Ant&aacute;rtida Compa&ntilde;&iacute;a Argentina de Seguros S.A., a pagar a la actora, Sra. R. A. L., la suma de PESOS CUATROCIENTOS NOVENTA Y UN MIL ($ 491.000), en el plazo de diez (10) d&iacute;as de quedar firme la presente, m&aacute;s los intereses que se devengar&aacute;n conforme la determinaci&oacute;n en cada uno de los rubros.-</p>
 <p>II. IMPONER las costas del proceso a la demandada y a la citada en garant&iacute;a.-</p>
 <p>III. REGULAR los honorarios profesionales: al Dr. Juan Sebasti&aacute;n Sim&oacute;n, la suma de; al Dr. Alfredo Jos&eacute; Beltramone, la suma de PESOS; a la Dra. Mar&iacute;a Celeste Saponara, la suma de PESOS; al Dr. Gustavo Cort&eacute;s, la suma de PESOS; al Dr. Gustavo R. Vendram&iacute;n, la suma de PESOS; y al Dr. Mario G. Vendram&iacute;n, la suma de PESOS.-</p>
 <p>V. REGULAR los honorarios de los peritos intervinientes: al Ing. Osvaldo Gatica, la suma de PESOS; al Cdor. Sergio Rafael R., la suma de PESOS y al Dr. Alfredo Silvio Stella la suma de PESOS.-</p>
 <p>II. IMPONER las costas a los apelados.-</p>
 <p>III. REGULAR los honorarios de los profesionales intervinientes en esta instancia, al Dr. Juan Sebasti&aacute;n Sim&oacute;n, la suma de PESOS ; y al Dr. Alfredo Jos&eacute; Beltramone, la suma de PESOS.-</p>
 <p>IV. HACER SABER a quienes resulten obligados al pago de los honorarios profesionales regulados en la presente que deber&aacute;n pagar el importe correspondiente al Impuesto al Valor Agregado (I.V.A.) sobre los mismos, de corresponder seg&uacute;n la condici&oacute;n que presente el profesional acreedor respecto de dicho tributo a la fecha del pago.-</p>
 <p>NOTIF&Iacute;QUESE por c&eacute;dula de oficio y oportunamente bajen.-</p>
 <p>De conformidad con lo dispuesto por el art. 141, inc. I, segundo p&aacute;rrafo, del C.P.C.C.T., Ley 9001, se hace constar que no firma la presente resoluci&oacute;n la Dra. Liliana Gaitan, por haberse acogido al beneficio jubilatorio.</p>
 <p>Dr. Sebasti&aacute;n Mar&iacute;n - Dr. Dario F. Bermejo.</p>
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
