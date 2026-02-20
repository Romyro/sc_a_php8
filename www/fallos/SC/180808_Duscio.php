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
<title>Duscio</title>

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
	<div class="expediente">DUSCIO, CLAUDIO ALEXIS VS. PROVINCIA DE MENDOZA S. ACCI&Oacute;N PROCESAL ADMINISTRATIVA</div>
	<div class="fecha">08/08/2018</div>
	<div class="tribunal">Suprema Corte de Justicia - Sala Segunda -  Mendoza </div>
		
	<div id="ediOrigen">			
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 5804/18</span></p>	
			<div class="sumarios">
				<h4>Cesant&iacute;a - Agente policial - Irregularidades - Procedencia - Ley 6722 de Mendoza</h4>
				<p>Se confirma, en lo que al actor respecta, la resoluci&oacute;n emitida por el Ministerio de Seguridad que dispuso, de acuerdo a las irregularidades que le fueron imputadas, la cesant&iacute;a sujeta a exoneraci&oacute;n en su cargo de auxiliar de la polic&iacute;a, con fundamento en el inc. 1, art. 100, en funci&oacute;n del art. 8 y los incs. 3 y 4, art. 43, Ley 6722 de Mendoza; pues, el sumario administrativo iniciado a ra&iacute;z de que en un allanamiento en su domicilio particular y en un taller se secuestraron autom&oacute;viles y se advirtieron adulteraciones de los motores o chasis, la falta de correspondencia con el dominio de los veh&iacute;culos, la grabaci&oacute;n de los n&uacute;meros con cu&ntilde;os no originales de f&aacute;brica y el pedido de secuestro que pesa sobre ellos, adem&aacute;s, el arma reglamentaria de otro agente se encontraba en su poder, habi&eacute;ndolo reconocido, as&iacute; como que compr&oacute; un auto e intercambi&oacute; los motores con otro id&eacute;ntico de su propiedad, tramit&oacute; con respeto del debido proceso, del derecho de defensa, de los principios de proporcionalidad y razonabilidad, y en averiguaci&oacute;n de la verdad real de los hechos, habi&eacute;ndose demostrado su inconducta.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		

		

		
<div id="texto" class="datos">
	<p>En Mendoza, a ocho d&iacute;as (08) del mes de agosto del a&ntilde;o dos mil dieciocho, reunida la Sala Segunda de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa CUIJ N&ordm; 13-04029073-1 caratulada: "DUSCIO CLAUDIO ALEXIS C/ PROVINCIA DE MENDOZA P/ ACCI&Oacute;N PROCESAL ADMINISTRATIVA".</p>
<p>De acuerdo a lo decretado a fojas 102, se deja constancia del orden de estudio efectuado en el expediente para el tratamiento de las cuestiones por los ministros del Superior Tribunal: primero Dr. MARIO D. ADARO, segundo Dr. JOS&Eacute; V. VALERIO, tercero Dr. OMAR A. PALERMO.</p>
<p>ANTECEDENTES:</p>
<p>A fs. 14/25 el Sr. Claudio Alexis Duscio promueve Acci&oacute;n Procesal Administrativa contra el Gobierno de la Provincia de Mendoza, en procura de la anulaci&oacute;n parcial de la Resoluci&oacute;n N&deg; 3.183 de fecha 21 de noviembre de 2013, emitida por el Ministerio de Seguridad de la Provincia dentro del Expediente Administrativo N&deg; 353-M-2009-00107, pieza en la que tramit&oacute; el sumario administrativo que dispuso la cesant&iacute;a.</p>
<p>A fs. 31 se admite formalmente la acci&oacute;n interpuesta y se ordena correr traslado al Gobierno de Mendoza y a Fiscal&iacute;a de Estado.</p>
<p>A fs. 35/37 Asesor&iacute;a de Gobierno solicita el rechazo de la demanda.</p>
<p>A fs. 40/45 vta. Fiscal&iacute;a de Estado peticiona el rechazo de la demanda.</p>
<p>Admitidas y rendidas las pruebas ofrecidas, se agregan los alegatos de la parte actora a fs. 90/93 vta. y de Fiscal&iacute;a de Estado a fs. 94/95 vta.</p>
<p>A fs. 97/99 vta. se incorpora el dictamen del Procurador General del Ministerio P&uacute;blico Fiscal.</p>
<p>El acuerdo para la sentencia de esta causa es llamado a fs. 101.</p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n Provincial, esta Sala Segunda se plantea las siguientes cuestiones a resolver:</p>
<p>PRIMERA: &iquest;es procedente la acci&oacute;n interpuesta?;</p>
<p>SEGUNDA: en su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?;</p>
<p>TERCERA: Imposici&oacute;n de las costas.</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N, EL DR. MARIO D. ADARO DIJO:</p>
<p>I.- RELACI&Oacute;N SUSCINTA DE LAS CUESTIONES PLANTEADAS</p>
<p>A) Posici&oacute;n del accionante</p>
<p>El Sr. Duscio demanda al Gobierno de la Provincia de Mendoza y solicita la anulaci&oacute;n -en lo que a &eacute;l respecta- de la Resoluci&oacute;n N&deg; 3.183 de fecha 21 de noviembre de 2013, emitida por el Ministerio de Seguridad de la Provincia en el marco del Expediente Administrativo N&deg; 353-M-2009-00107, pieza en la que tramit&oacute; el sumario que dispuso la cesant&iacute;a en su cargo de auxiliar de la polic&iacute;a de la Provincia de Mendoza.</p>
<p>Dicha Resoluci&oacute;n fue atacada mediante recurso de reconsideraci&oacute;n ante el Sr. Ministro de Seguridad, el cual la rechaz&oacute; a trav&eacute;s de la Resoluci&oacute;n N&ordm; 707-S-2015 del 25 de marzo del 2015. Asimismo, contra este &uacute;ltimo acto se interpuso recurso jer&aacute;rquico ante el Gobernador de la Provincia, quien lo rechaz&oacute; mediante Decreto N&ordm; 217 del 9 de marzo de 2016.</p>
<p>En cuanto a la plataforma f&aacute;ctica, relata que fue designado por el Jefe de Polic&iacute;a Rural para asistir al taller mec&aacute;nico del Sr. Walter Ariel Bustos en la reparaci&oacute;n de los m&oacute;viles de la dependencia referida y bajo la direcci&oacute;n de la persona indicada. En ese cuadro, en el a&ntilde;o 2008 tuvo un accidente con su auto Renault Fuego (dominio UHX 286) y dadas sus dificultades econ&oacute;micas para afrontar el arreglo, compr&oacute; otro auto de igual modelo (dominio SVZ 105) en Buenos Aires. Pero el Sr. Quiniones no le hizo entrega de la tarjeta verde y solamente firmaron el boleto de compraventa, pues el aludido vendedor adujo que ten&iacute;a un embargo que pronto resolver&iacute;a. Con posterioridad, pese a su insistencia el vendedor no le hac&iacute;a entrega de los papeles.</p>
<p>Luego de usar el auto algunos meses, se fundi&oacute; el motor. A partir de ello y puesto que continuaban sus dificultades econ&oacute;micas, intercambi&oacute; los motores de los dos autos. Si bien su intenci&oacute;n era concurrir al Registro de la Propiedad Automotor para efectuar el correspondiente tr&aacute;mite de alta y baja de los motores, en el a&ntilde;o 2009 la polic&iacute;a de investigaciones realiz&oacute; un allanamiento en su casa y secuestraron el auto comprado en Buenos Aires en tanto estaba pedido por robo, junto con la respectiva documentaci&oacute;n. En tal ocasi&oacute;n y en funci&oacute;n de su temor, expresa que entreg&oacute; el arma reglamentaria del Sr. Bustos que se hallaba su poder, pues en aquel momento estaba en goce de licencia por enfermedad y sin su propia arma, pero dado que en el taller hab&iacute;an sufrido varios robos es que el Sr. Bustos le prest&oacute; la suya (cita fs. 59/60 y 454/457 del expediente penal).</p>
<p>En este marco, el Fiscal dispuso la detenci&oacute;n por unos d&iacute;as, luego de los cuales fue reincorporado al trabajo policial. En el a&ntilde;o 2015 le notificaron el sobreseimiento de las actuaciones penales, pero en las actuaciones administrativas se determin&oacute; la sanci&oacute;n de cesant&iacute;a tanto para &eacute;l como para el Sr. Bustos.</p>
<p>Sobre los motivos de la decisi&oacute;n de disponer la cesant&iacute;a, la misma fue tomada por la comisi&oacute;n de la falta prevista en el art&iacute;culo 100 inciso 1 en funci&oacute;n de los arts. 8 y 43 (incisos 3 y 4) de la Ley N&ordm; 6722. Sin embargo, reprocha la arbitrariedad, el exceso de punici&oacute;n, la falta de fundamentaci&oacute;n, la desproporci&oacute;n, la afectaci&oacute;n de garant&iacute;as procesales y la vulneraci&oacute;n del derecho laboral que implica la decisi&oacute;n. Adem&aacute;s aduce que dicha resoluci&oacute;n lo sit&uacute;a en id&eacute;ntica situaci&oacute;n que el Sr. Bustos, mientras su actitud se limita al descuido o imprudencia frente a la cual una sanci&oacute;n de suspensi&oacute;n hubiera sido suficiente. Por otro lado, manifiesta que al haberse quedado sin trabajo no pudo contar con los servicios de un abogado que le permitiera el ejercicio del derecho a la defensa.</p>
<p>B) Posici&oacute;n del Gobierno de Mendoza</p>
<p>El Gobierno de la Provincia defiende que la demanda debe ser desestimada. Al respecto, justifica que de la compulsa del expediente administrativo se desprende que el Sr. Duscio ha tenido oportunidad de ejercer su derecho de defensa de acuerdo a lo dispuesto por los arts. 119, 120 y 138 de la Ley N&ordm; 6722.</p>
<p>Asimismo, manifiesta que la decisi&oacute;n adoptada por la autoridad administrativa encuentra su fundamento en el art. 141 de la Ley N&ordm; 6722, el cual dispone la independencia entre las sanciones administrativas y las de &iacute;ndole penal. De manera tal que, el sobreseimiento en sede penal no impide la aplicaci&oacute;n de la sanci&oacute;n administrativa en virtud de la configuraci&oacute;n de una falta administrativa, m&aacute;s a&uacute;n cuando se est&aacute; frente a un caso de vencimiento de la pr&oacute;rroga extraordinaria y la prescripci&oacute;n de la acci&oacute;n penal, antes que a un sobreseimiento en funci&oacute;n de la falta de autor&iacute;a del hecho o su inexistencia. De hecho, en el &aacute;mbito administrativo qued&oacute; probada la infracci&oacute;n atribuida al sumariado.</p>
<p>C) Posici&oacute;n de Fiscal&iacute;a de Estado</p>
<p>Fiscal&iacute;a de Estado tambi&eacute;n expresa que la acci&oacute;n debe rechazarse en cuanto a que el acto administrativo que se cuestiona no adolece de vicio alguno. En tal sentido, expresa que el sumariado tuvo oportunidad de ejercer su derecho de defensa en los t&eacute;rminos de lo dispuesto por los arts. 119, 120 y 138 de la Ley N&ordm; 6722. Sin embargo, a su criterio el demandante no ha precisado el modo en que ha sido afectado el derecho constitucional mencionado. En sustento de lo anterior, cita las fs. 401/402 y 725/726 del sumario administrativo. Por otro lado, entiende que el sobreseimiento en sede penal no obsta la aplicaci&oacute;n de la sanci&oacute;n administrativa del caso.</p>
<p>D) Dictamen del Procurador General del Ministerio P&uacute;blico Fiscal</p>
<p>El Sr. Procurador General en su dictamen propicia el rechazo de la demanda incoada, por entender que el accionante no avala su pretensi&oacute;n, en tanto han quedado debidamente acreditadas las faltas administrativas endilgadas. En efecto, el actor ha incurrido en negligencia a ra&iacute;z de la tenencia de un arma y de un veh&iacute;culo en condiciones irregulares. Ello dentro de un proceso sumarial signado por la razonabilidad y proporcionalidad, en el cual el derecho a la defensa ha sido adecuadamente respetado.</p>
<p>Por otro lado, asevera que la esfera penal y la esfera administrativa son independientes una de la otra. En tal sentido, es que no advierte discordancia entre las resoluciones dictadas en ambos &oacute;rdenes, motivo por el cual, estima justificada la legitimidad de la decisi&oacute;n administrativa objetada. Agrega que esta Suprema Corte tiene expresado que conductas que no tienen entidad suficiente para constituir un delito, pueden sin embargo dar lugar a la aplicaci&oacute;n de sanciones en el orden administrativo (causa N&ordm; 112.221, caratulada "Fuenzalida, Ra&uacute;l Oscar c/ Gobierno de la Provincia de Mendoza p/ A.P.A.", de fecha 08/06/2016).</p>
<p>II.- PRUEBA RENDIDA</p>
<p>1- Copia simple del Bolet&iacute;n Oficial del d&iacute;a 17 de octubre de 2014, donde consta la Resoluci&oacute;n N&ordm; 3.183-S emitida por el Ministerio de Seguridad de la Provincia de Mendoza (fs. 6).</p>
<p>2- Copia simple de la Resoluci&oacute;n N&ordm; 707-S-2015 de fecha 25 de marzo de 2015 emitida por el Ministerio de Seguridad de la Provincia de Mendoza junto con su respectiva c&eacute;dula de notificaci&oacute;n (fs. 7/9).</p>
<p>3- Copia simple del Decreto N&ordm; 217 de fecha 9 de marzo de 2016 emitida por el Ministerio de Seguridad de la Provincia de Mendoza junto con su respectiva c&eacute;dula de notificaci&oacute;n (fs. 10/13).</p>
<p>4- Expediente Administrativo N&deg; 353-M-2009-00107 y acumulado, caratulado "Recorte period&iacute;stico diario Los Andes On Line 'Detienen a dos polic&iacute;as involucrados en el robo de auto'", registrado en este Tribunal como A.E.V. N&deg; 96.839 (fs. 29).</p>
<p>5- Expediente Penal N&ordm; 169.562 caratulado "Bustos Walter, Duscio Claudio, Vallejos Oscar, Soloa Guillermo y Oviedo Omar p/ Encubrimiento en c. real", que se encuentra registrado en este Tribunal bajo el A.E.V. N&ordm; 98.342 (fs. 60).</p>
<p>6- Plantilla de antecedentes administrativos y de servicios en el Ministerio de Seguridad del auxiliar Claudio Alexis Duscio (fs. 62/75).</p>
<p>III.- LA SOLUCI&Oacute;N DEL CASO</p>
<p>Conforme ha quedado trabada la presente litis, corresponde expedirse en torno a la legitimidad del obrar administrativo que impuso la sanci&oacute;n disciplinaria de cesant&iacute;a al Sr. Claudio Alexis Duscio.</p>
<p>a.- Precedentes del Superior Tribunal:</p>
<p>En relaci&oacute;n al alcance del control jurisdiccional sobre las facultades en materia disciplinaria, desde otrora este Superior Tribunal de Justicia tiene establecido y delimitado un pormenorizado desarrollo de los postulados que rigen el alcance de las facultades del Poder Administrador (L.S.292-1; 296-134; 298-209; 299-110; 304-66, 347-178; 379-176, entre muchos otros). As&iacute; pues se han precisado las siguientes premisas:</p>
<p>- Los jueces, en principio, no pueden, sin correr el riesgo de interferir inconstitucionalmente, controlar cualquier sanci&oacute;n impuesta, mientras que la magnitud de las sanciones est&aacute;, como regla, reservada al razonable criterio de la autoridad administrativa, salvo ilegitimidad o arbitrariedad manifiesta. Por lo que cabe apartarse de las sanciones impuestas por un tribunal administrativo si del examen de los hechos concretos surge que las mismas no guardan proporci&oacute;n con la falta imputada o si los hechos no han sido probados (L.S.292-1; 296-134; 298-209; 299-110; 304-66, 347-178; 379-176).</p>
<p>- La apreciaci&oacute;n de los hechos, la gravedad de la falta y la graduaci&oacute;n de las sanciones pertenece al &aacute;mbito de las facultades discrecionales del tribunal administrativo, en cuyo ejercicio este no debe ser sustituido por los jueces y solo corresponde su revisi&oacute;n en el caso de arbitrariedad o irrazonabilidad manifiestas. Dicho de otro modo, solo cabe apartarse de las sanciones impuestas si las mismas no guardan proporcionalidad con la falta imputada o si los hechos no han sido probados (ver al respecto C.S.J.N. Fallos 303:1029; 304:1033; 306:1792; 307:1282; 312:607; 318:137; y los precedentes de esta Corte "Su&aacute;rez", del 05/07/84; "Gorrini", del 17/10/96, entre otros).</p>
<p>- Las investigaciones administrativas y judiciales pueden y suelen tomar caminos independientes, sin perjuicio de su misma interrelaci&oacute;n. Las finalidades son distintas y los prop&oacute;sitos tambi&eacute;n, ya que lo disciplinario solo tiene que ver con la continuidad del empleo p&uacute;blico y no significa la p&eacute;rdida de la libertad. Tambi&eacute;n es m&aacute;s amplio el principio de responsabilidad frente a lo funcional y a las obligaciones &eacute;ticas que demanda el cargo o la funci&oacute;n. Este principio requiere una percepci&oacute;n m&aacute;s amplia en cuanto a juzgar el cumplimiento o no de los deberes asignados (LS 312-219).</p>
<p>- En cuanto a la razonabilidad de la sanci&oacute;n, se ha establecido que la graduaci&oacute;n de la misma debe realizarse mediante la aplicaci&oacute;n de criterios de proporcionalidad valorados en relaci&oacute;n con el caso concreto, de modo tal que resulta adecuado que la sanci&oacute;n se grad&uacute;e, entre otras pautas, en funci&oacute;n de:</p>
<p>(i) La perturbaci&oacute;n del servicio (ver Gonz&aacute;lez Rivas, J.J., "Las sanciones administrativas en la doctrina jurisprudencial del tribunal constitucional", del Tribunal Supremo, de la Audiencia Nacional y de los Tribunales Superiores de Justicia", Madrid, Actualidad ed. 1994, p. 57).</p>
<p>(ii) La reiteraci&oacute;n de los hechos (ver Carretero P&eacute;rez, Adolfo y otro, "Derecho administrativo sancionador", Madrid, Edersa, 1992, p&aacute;g. 153).</p>
<p>(iii) La jerarqu&iacute;a alcanzada y el posible abuso de autoridad en el ejercicio del cargo (ver Castillo Blanco, Federico, "Funci&oacute;n p&uacute;blica y poder disciplinario del Estado", Madrid, Civitas, 1992, p. 290).</p>
<p>- Las garant&iacute;as constitucionales del debido proceso y de la defensa en juicio son de inexcusable observaci&oacute;n en todo tipo de actuaciones, inclusive en los procedimientos administrativos de naturaleza disciplinaria (Fallos 308:191; 316:2043; 324:3593). A su vez, las tales salvaguardas demandan la posibilidad de que el requerido haya tenido conocimiento de la acusaci&oacute;n en su contra, de ser o&iacute;do y de que se le d&eacute; ocasi&oacute;n de hacer valer sus medios de defensa.</p>
<p>b.- Antecedentes del procedimiento administrativo:</p>
<p>De las constancias de la presente causa surge que la responsabilidad disciplinaria atribuida por la Administraci&oacute;n al Sr. Duscio y la aplicaci&oacute;n de la sanci&oacute;n de cesant&iacute;a sujeta a exoneraci&oacute;n tuvieron fundamento en el sumario que se instruy&oacute; a ra&iacute;z de las irregularidades que le fueron imputadas al exagente policial. A los efectos de explicitar estos aspectos, corresponde reconstruir los antecedentes que figuran en el sumario que tuvo lugar en el Expediente Administrativo N&deg; 353-M-2009-00107 y acumulado, caratulado "Recorte period&iacute;stico diario Los Andes On Line 'Detienen a dos polic&iacute;as involucrados en el robo de auto'", registrado en este Tribunal como A.E.V. N&deg; 96.839 seg&uacute;n constancia de fs. 29.</p>
<p>A fs. 1 consta art&iacute;culo period&iacute;stico publicado en el Diario Los Andes On Line, que se intitula "Detienen a 2 polic&iacute;as involucrados en el robo de autos".</p>
<p>A fs. 2 yace el Informe preventivo de la Comisar&iacute;a Doce de San Mart&iacute;n dirigido a la Inspecci&oacute;n General de Seguridad, mediante la cual se comunica que all&iacute; se re&uacute;ne la causa N&ordm; 1917/09 donde se averiguan los presuntos delitos cometidos por el Sr. Duscio.</p>
<p>A fs. 18/19 rola Resoluci&oacute;n N&ordm; 685-S del Subsecretario de Seguridad mediante la cual se dispone el pase a pasiva del Auxiliar Claudio Alexis Duscio.</p>
<p>A fs. 36 obra Resoluci&oacute;n N&ordm; 79/09 del Directorio de la Inspecci&oacute;n General de Seguridad por la cual se resolvi&oacute; instruir sumario administrativo a los agentes Walter Ariel Bustos y Claudio Alexis Duscio por haber transgredido "con conductas negligentes" las normas de actuaci&oacute;n judicial, a la vez que encuadra dichos incumplimientos en las previsiones del art. 100 inc. 1 inciso 1 en funci&oacute;n de los arts. 8 y 43 (incisos 3 y 4) de la Ley N&ordm; 6722.</p>
<p>A fs. 395/397 se encuentra la Resoluci&oacute;n N&ordm; 1309-S del Subsecretario de Seguridad que dispuso mantener la situaci&oacute;n de revista pasiva de los agentes.</p>
<p>A fs. 401/402 obra Acta de Declaraci&oacute;n Indagatoria Administrativa del Auxiliar Alexis Duscio, quien se abstiene de declarar.</p>
<p>A fs. 464/481 figuran los Informes T&eacute;cnicos sobre los autom&oacute;viles secuestrados, donde se detallan las irregularidades que ata&ntilde;en a la adulteraci&oacute;n de los motores o chasis, la falta de correspondencia de los mismos con el dominio de los veh&iacute;culos, la grabaci&oacute;n de los n&uacute;meros con cu&ntilde;os no originales de f&aacute;brica y el pedido de secuestro que pesa sobre ellos.</p>
<p>A fs. 526/528 la Resoluci&oacute;n N&ordm; 1309-S del Subsecretario de Seguridad dispuso mantener la situaci&oacute;n de revista pasiva de los agentes y la suspensi&oacute;n preventiva.</p>
<p>A fs. 538 rola Resoluci&oacute;n N&ordm; 1599-S del Subsecretario de Seguridad que dispuso mantener la situaci&oacute;n de revista pasiva y la suspensi&oacute;n preventiva de los agentes.</p>
<p>A fs. 590 la Resoluci&oacute;n N&ordm; 1911-S del Subsecretario de Seguridad que dispuso mantener la situaci&oacute;n de revista pasiva de los agentes y la suspensi&oacute;n preventiva.</p>
<p>A fs. 635 la Resoluci&oacute;n N&deg; 2515-S dispone levantar la situaci&oacute;n de revista pasiva de los agentes y la suspensi&oacute;n preventiva.</p>
<p>A fs. 705/711 figura la Conclusi&oacute;n del Instructor Sumariante, quien sugiere la aplicaci&oacute;n de la sanci&oacute;n de cesant&iacute;a atento a "la grave negligencia" que supone la tenencia de un arma reglamentaria de otro efectivo policial, como as&iacute; tambi&eacute;n los problemas que ata&ntilde;en a los veh&iacute;culos.</p>
<p>A fs. 725/726 vta. obran los alegatos del Sr. Duscio, en los cuales expresa que el auto adquirido en Bs. As. fue comprado de buena fe y que la raz&oacute;n por la cual el arma del Sr. Bustos se encontraba en su poder obedec&iacute;a a que se hallaba enfermo de modo que no dispon&iacute;a de la suya.</p>
<p>A fs. 745 obra Oficio del 1&ordm; Juzgado de Garant&iacute;as de la III Circunscripci&oacute;n Judicial junto al cual se adjunta Copia Certificada del Auto de procesamiento, prisi&oacute;n preventiva y embargo de bienes del Sr. Duscio (fs. 746/749 vta.).</p>
<p>A fs. 751/754 rola el Dictamen de la Junta de Disciplina, donde se comparte el criterio del Instructor Sumariante en cuanto a que el encartado ha incurrido en falta administrativa que amerita sanci&oacute;n de cesant&iacute;a sujeta a exoneraci&oacute;n.</p>
<p>Por su parte, la referida investigaci&oacute;n sumarial administrativa concluy&oacute; con la Resoluci&oacute;n N&deg; 3183-S del Ministerio de Seguridad (fs. 761/762), la cual consider&oacute;, entre otras cuestiones, que de acuerdo a lo que surg&iacute;a de las pruebas producidas durante el proceso sumarial, el funcionario result&oacute; responsable de las faltas dolosas que le fueron imputadas. Por consiguiente, el Ministro resolvi&oacute; aplicar la sanci&oacute;n disciplinaria de cesant&iacute;a sujeta a convertirse en exoneraci&oacute;n por la comisi&oacute;n de la falta prevista en el art&iacute;culo 100 inciso 1 en funci&oacute;n de los arts. 8 y 43 (incisos 3 y 4) de la Ley N&ordm; 6722.</p>
<p>Contra la citada resoluci&oacute;n, el actor interpuso recurso de reconsideraci&oacute;n ante el Sr. Ministro de Seguridad (fs. 808/811), el cual la rechaz&oacute; a trav&eacute;s de la Resoluci&oacute;n N&ordm; 707-S-2015 del 25 de marzo del 2015 (fs. 823/824). Luego, contra este &uacute;ltimo acto se interpuso recurso jer&aacute;rquico ante el Gobernador de la Provincia (fs. 1/3 del Expediente Administrativo N&deg; 5610-D-2015-00020), quien lo rechaz&oacute; mediante Decreto N&ordm; 217 del 9 de marzo de 2016 (fs. 24 del expediente citado).</p>
<p>c.- Examen de los antecedentes del procedimiento administrativo:</p>
<p>Luego de reconstruir los antecedentes del sumario administrativo acompa&ntilde;ado al Tribunal como prueba, corresponde llevar adelante un an&aacute;lisis de los mismos. En cumplimiento de tal objetivo, se advierte que la causa iniciada para investigar la conducta administrativa del actor, ha sido debidamente instruida. En efecto, se ha respetado por parte de la Administraci&oacute;n el procedimiento de investigaci&oacute;n, se han seguido los pasos establecidos para el inicio de un sumario mediante el dictado de los respectivos actos administrativos.</p>
<p>A su vez, el actor ha sido debidamente notificado de la audiencia de declaraci&oacute;n indagatoria. Seg&uacute;n surge del expediente tal acto se cumpli&oacute;, en un cuadro en el cual se han respetado todos los requisitos necesarios para su validez, especialmente lo que hace al derecho de defensa del imputado, toda vez que se le inform&oacute; el encuadre de su conducta administrativa, el derecho de nombrar abogado defensor y la posibilidad de ofrecer las pruebas que considere oportunas.</p>
<p>A su turno, la clausura del sumario se realiz&oacute; conforme lo determina la normativa vigente, se elev&oacute; el Informe pertinente y el sumariado aleg&oacute;. Con respecto del Dictamen de la Junta de Disciplina, cabe destacar que cuenta con los requisitos necesarios para su validez, en la medida que tuvo lugar un an&aacute;lisis de los hechos, las pruebas, la calificaci&oacute;n en los t&eacute;rminos legales apropiados, junto con la sugerencia de aplicar la cesant&iacute;a.</p>
<p>De lo expresado se desprende que la conducta desplegada por el Instructor se adecua a las prescripciones legales vigentes, como as&iacute; tambi&eacute;n se colige que el derecho de defensa del interesado y el debido proceso han sido debidamente respetados pues el proceso ha tramitado de la mano de las oportunidades establecidas por ley para la intervenci&oacute;n del sumariado, las que no han sido utilizadas por el interesado, salvo en la etapa de alegar. La valoraci&oacute;n de la prueba realizada por el Instructor al momento de elevar el sumario con sus conclusiones se vincula &iacute;ntimamente con la investigaci&oacute;n ordenada y con las circunstancias del caso.</p>
<p>Por &uacute;ltimo y tal como se profundizar&aacute; en el pr&oacute;ximo apartado, la Administraci&oacute;n ha graduado la sanci&oacute;n conforme las constancias completas de la causa y a partir de interpretaciones compartidas tanto con el Instructor como con la Junta de Disciplina.</p>
<p>d.- El acto administrativo cuestionado:</p>
<p>M&aacute;s all&aacute; de las precisiones que han de efectuarse en lo que sigue, corresponde anticipar que la Administraci&oacute;n aplica una sanci&oacute;n disciplinaria de cesant&iacute;a sujeta a exoneraci&oacute;n por considerar que el accionante ha cometido faltas administrativas cuya gravedad amerita la medida sancionatoria impuesta. Para el Gobierno dichas infracciones suponen una conducta generadora de responsabilidad administrativa, toda vez que resultan impropias de las exigencias del cargo que detentaba el exagente de la fuerza de seguridad de la Provincia.</p>
<p>En tal cuadro y en ejercicio de la potestad revisora, instada por el accionante, de esta Suprema Corte de Justicia, corresponde llevar adelante el control de legitimidad de lo actuado por los entes p&uacute;blicos involucrados. Al respecto, debe especificarse que la resoluci&oacute;n administrativa para aplicar al sumariado -aqu&iacute; actor- la sanci&oacute;n disciplinaria de cesant&iacute;a sujeta a exoneraci&oacute;n se fundamenta en lo dispuesto por el art. 100 inc. 1, en funci&oacute;n de los arts. 8 y 43 (incisos 3 y 4) de la Ley N&ordm; 6722. A los efectos de comprender acabadamente dichas normas, a continuaci&oacute;n ha de reproducirse la letra de ellas.</p>
<p>Ante todo, el art&iacute;culo 100 de la mencionada ley dispone lo siguiente "Ser&aacute;n causas de suspensi&oacute;n de m&aacute;s de treinta y cinco (35) d&iacute;as a sesenta (60) d&iacute;as o cesant&iacute;a: 1- Incumplir o transgredir dolosamente los principios y procedimientos b&aacute;sicos de actuaci&oacute;n policial establecidos en el t&iacute;tulo III, cap&iacute;tulo IV de la presente ley...".</p>
<p>Asimismo, el art&iacute;culo 8 del aludido cuerpo legal, establece: "Los miembros de las Polic&iacute;as de la Provincia de Mendoza actuar&aacute;n conforme con las normas constitucionales, legales y reglamentarias vigentes. Su accionar deber&aacute; adecuarse estrictamente y en todo momento al principio de razonabilidad, evitando todo tipo de actuaci&oacute;n abusiva, arbitraria o discriminatoria que implicare violencia f&iacute;sica o moral contra las personas, as&iacute; como tambi&eacute;n al principio de gradualidad, privilegiando las tareas y el proceder preventivo y disuasivo antes que el uso de la fuerza y procurando siempre preservar la vida y la libertad de las personas".</p>
<p>Por &uacute;ltimo, el art&iacute;culo 43 dice: "Ser&aacute;n deberes esenciales del personal policial, los siguientes... 3- Conocer y observar las leyes, reglamentos y disposiciones referentes al r&eacute;gimen legal policial. 4- Prestar el servicio con eficiencia, capacidad y diligencia, en el lugar y en las condiciones de tiempo y forma que determinen las disposiciones reglamentarias correspondientes...".</p>
<p>En el marco f&aacute;ctico, jurisprudencial y normativo descripto, la responsabilidad administrativa atribuida se fundamenta en que a partir de la investigaci&oacute;n sumarial llevada a cabo en el Expediente Administrativo N&deg; 353-M-2009-00107 (registrado en este Tribunal como A.E.V. N&deg; 96.839) quedaron constatadas, tal como se profundizar&aacute; en lo que sigue, las circunstancias objetivas y subjetivas para individualizar la sanci&oacute;n aplicable en relaci&oacute;n al hecho llevado a cabo por el Sr. Duscio. En tal sentido, para sustentar las premisas anteriores basta tener en consideraci&oacute;n los siguientes factores.</p>
<p>En primer t&eacute;rmino, en lo que ata&ntilde;e a las faltas administrativas imputadas y debidamente probadas, por un lado, los Informes T&eacute;cnicos sobre los autom&oacute;viles secuestrados, tanto en el taller del Sr. Bustos como en la morada del Sr. Duscio, son categ&oacute;ricos al detallar las irregularidades que ata&ntilde;en a la adulteraci&oacute;n de los motores o chasis, la falta de correspondencia de los mismos con el dominio de los veh&iacute;culos, la grabaci&oacute;n de los n&uacute;meros con cu&ntilde;os no originales de f&aacute;brica y el pedido de secuestro que pesa sobre ellos (fs. 464/481, entre otras, del expediente administrativo). Por otro lado, con relaci&oacute;n al arma del Sr. Bustos que se encontraba en poder del Sr. Duscio, el allanamiento realizado en el domicilio de este tambi&eacute;n ha sido contundente en lo que a esto respecta (fs. 10, entre otras, del expediente administrativo). Incluso, el propio accionante reconoce que el arma reglamentaria del exagente Bustos se encontraba en su poder, como as&iacute; tambi&eacute;n admite que compr&oacute; el auto en cuesti&oacute;n en la Provincia de Buenos Aires y que intercambi&oacute; los motores con otro auto id&eacute;ntico de su propiedad.</p>
<p>En segundo lugar, en lo que ata&ntilde;e al dolo del accionante, no demuestra de qu&eacute; manera los indicios probatorios incorporados a la causa sugieren la ausencia del elemento subjetivo requerido por el tipo endilgado. Sobre todo, no logra desvirtuar que el grado de conocimiento exigible a quien es polic&iacute;a, -por caso- en materia de detecci&oacute;n de autos robados, es mayor que la que le corresponde a un ciudadano civil. En respaldo de lo anterior, el art&iacute;culo 1725 del C&oacute;digo Civil y Comercial referido a la valoraci&oacute;n de la conducta, dispone que cuanto mayor sea el deber de obrar con prudencia y pleno conocimiento de las cosas, mayor es la diligencia exigible al agente y la valoraci&oacute;n de la previsibilidad de las consecuencias. Luego, dispone que el grado de responsabilidad se estima por la condici&oacute;n especial del agente. En suma, el encuadre legal que tipifica la conducta del sumariado es el correcto pues el agente no ha cumplido con las obligaciones resultantes de su relaci&oacute;n de funcionario policial. M&aacute;s a&uacute;n, se avisoran irregularidades respecto del motor o chasis de los autom&oacute;viles, incluso mediante raspaduras que resultan incompatible con la simple omisi&oacute;n de realizar los tr&aacute;mites correspondientes ante el Registro Nacional de la Propiedad del Automotor.</p>
<p>En tercera instancia, en lo que ata&ntilde;e a la medida disciplinaria impuesta, el marco sancionatorio estipulado por el art&iacute;culo 100 de la Ley N&ordm; 6722 est&aacute; constituido por un m&iacute;nimo de "suspensi&oacute;n de m&aacute;s de treinta y cinco (35) d&iacute;as" que va hasta los "sesenta (60) d&iacute;as" y un m&aacute;ximo de "cesant&iacute;a". En ese marco, al Sr. Duscio se le impone la sanci&oacute;n de cesant&iacute;a, la cual resulta graduada, proporcional y de acuerdo al alcance de la conducta desplegada, puesto que la falta cometida est&aacute; vinculada con la funci&oacute;n espec&iacute;fica e institucional que desempe&ntilde;aba el actor.</p>
<p>En este sentido, es sabido que la magnitud de la sanci&oacute;n queda reservada al razonable criterio de la autoridad administrativa que interviene en el procedimiento sancionatorio, mientras que la posibilidad de invalidar una medida disciplinaria por parte de esta Suprema Corte se activa &uacute;nicamente frente a una irregularidad manifiesta. Por el contrario, el presentante no ha logrado desvirtuar el proceso de determinaci&oacute;n de la sanci&oacute;n, m&aacute;xime cuando la resoluci&oacute;n administrativa lo hace con fundamentos expresos.</p>
<p>Ahora bien, el demandante tambi&eacute;n reprocha que no se ha respetado su derecho a la defensa, toda vez que la decisi&oacute;n tomada en sede administrativa se habr&iacute;a apartado del sobreseimiento que tuvo lugar en sede penal a ra&iacute;z del vencimiento de la pr&oacute;rroga extraordinaria de la instrucci&oacute;n. Sin embargo, en lo que ata&ntilde;e a ello, la Ley N&ordm; 6.722 es terminante, por cuanto establece que la substanciaci&oacute;n de los sumarios administrativos y la aplicaci&oacute;n de las sanciones pertinentes son independientes del proceso penal iniciado por el mismo hecho, mientras que el sobreseimiento o absoluci&oacute;n en sede judicial no impide la aplicaci&oacute;n de la sanci&oacute;n que correspondiere mediante procedimiento sumarial (art. 141).</p>
<p>En id&eacute;nticos t&eacute;rminos, este Tribunal Cimero tiene dicho que "las esferas penal y administrativa, a&uacute;n en el juzgamiento de un mismo hecho, conservan su independencia, pues tienden a proteger &oacute;rdenes jur&iacute;dicos de distinta naturaleza. Lo que no tiene entidad suficiente para constituir un delito ya sea por su gravedad o por su falta de tipicidad, puede sin embargo dar lugar a la aplicaci&oacute;n de sanciones en el orden administrativo" (L.S. 157-364). De este modo, el sobreseimiento en sede penal, como el que tuvo lugar en el caso de marras, no interfiere en la conductas administrativas probadas y que dan lugar a la sanci&oacute;n impuesta conforme las prescripciones legales citadas.</p>
<p>Igualmente, de la compulsa del expediente administrativo se deriva que el accionar de la parte demandada, en ejercicio de su potestad administrativo sancionatoria, no ha sido ejercida de manera irrazonable ni arbitraria, sino que, en cambio, ha sido desplegada dentro de la competencia que tiene otorgada tanto por la Ley N&ordm; 6722 como por la Ley N&ordm; 9003. En s&iacute;ntesis, la actuaci&oacute;n del Gobierno se ha ajustado a comprobar los hechos imputados al Sr. Duscio y a aplicar la correlativa sanci&oacute;n disciplinaria.</p>
<p>Por &uacute;ltimo y a mayor abundamiento de lo desarrollado en el apartado que antecede, las circunstancias relatadas indican que el procedimiento administrativo ha sido realizado de acuerdo con las prescripciones legales vigentes, como as&iacute; tambi&eacute;n de manera conteste con el derecho de defensa del sumariado y con respeto del debido proceso. En efecto, el sumariado ha intervenido a lo largo del procedimiento. Asimismo, las conclusiones elevadas por la Junta de Disciplina se ajustan a toda la prueba colectada que da cuenta de la efectiva conducta del sumariado en cuanto a las faltas cometidas.</p>
<p>Realizado y ejercido el control de legitimidad -en los t&eacute;rminos indicados a lo largo del presente voto-, se arriba a la falta de asidero y soporte suficiente de las pretensiones vertidas por el accionante. En efecto, no resultan decisivos ni convincentes los argumentos vertebrados en pos de anular la resoluci&oacute;n administrativa bajo examen. En consecuencia, del an&aacute;lisis de la causa y dilucidada la independencia de la esfera penal y administrativa, no se desprende que la resoluci&oacute;n atacada por la parte actora adolezca de los vicios referidos en la demanda.</p>
<p>e.- Conclusi&oacute;n:</p>
<p>Al cabo de las razones vertidas precedentemente, no se encuentra acreditado en el expediente N&deg; 353-M-2009-00107 que el obrar de la Administraci&oacute;n adolezca de los vicios que le endilga el accionante. En cambio, de lo expuesto a lo largo de este voto se colige que el sumario administrativo ha tramitado con respeto del debido proceso, del derecho de defensa, de los principios de proporcionalidad y razonabilidad, y en averiguaci&oacute;n de la verdad real de los hechos.</p>
<p>Por lo tanto, demostrada la inconducta del agente se impone confirmar la sanci&oacute;n recurrida. Como corolario, en sincron&iacute;a con lo dictaminado por el Procurador General del Ministerio P&uacute;blico Fiscal, corresponde rechazar la Acci&oacute;n Procesal Administrativa incoada en esta causa.</p>
<p>As&iacute; voto.</p>
<p>Sobre id&eacute;ntico asunto, el Dr. JOS&Eacute; VALERIO suscribe el voto que antecede.</p>
<p>SOBRE LA SEGUNDA CUESTI&Oacute;N, EL DR. MARIO ADARO DIJO:</p>
<p>Conforme surge de las valoraciones vertidas con anterioridad, corresponde omitir pronunciamiento sobre este punto, puesto que se ha planteado para el eventual caso de resolverse afirmativamente la cuesti&oacute;n anterior.</p>
<p>As&iacute; voto.</p>
<p>En torno a esta cuesti&oacute;n, el Dr. JOS&Eacute; VALERIO adhiere al voto precedente.</p>
<p>SOBRE LA TERCERA CUESTI&Oacute;N, EL DR. MARIO ADARO DIJO:</p>
<p>A partir del modo de resoluci&oacute;n y votaci&oacute;n de los asuntos anteriores, las costas del proceso han de imponerse a la parte demandante vencida (arts. 36 del C.P.C.CyT y 76 del C.P.A.).</p>
<p>En cuanto a la regulaci&oacute;n de honorarios, se impone hacer aplicaci&oacute;n de las pautas contenidas en el art. 10 de la Ley N&deg; 3641, encontr&aacute;ndose autorizado el Tribunal a ejercer esa facultad dentro de un amplio margen de discrecionalidad (L.A. 134-419). Ello toda vez que, si bien la legitimidad del obrar administrativo cuestionado en la causa se podr&iacute;a traducir en efectos econ&oacute;micos, el reclamo, atento al modo en que se resolvi&oacute; la causa, no result&oacute; justipreciado en una suma concreta que pueda servir como base regulatoria.</p>
<p>Conforme lo expuesto, merituando que el objeto de la acci&oacute;n no excede el inter&eacute;s particular de las partes, el tiempo del proceso, el contenido jur&iacute;dico de los escritos presentados por los letrados intervinientes, la pretensi&oacute;n de anulaci&oacute;n de las resoluciones del Gobierno, la situaci&oacute;n particular del actor y la efectiva labor realizada por cada uno de los profesionales intervinientes, el hecho de que los profesionales de la demandada perciben un salario del Estado, esta Sala entiende justo y equitativo fijar en la suma de pesos diez mil ($ 12.000) el honorario total por el patrocinio de la parte vencedora.</p>
<p>Por lo argumentado, corresponde regular los honorarios profesionales de la siguiente manera: al Dr. Roberto Marcelo Su&aacute;rez, en la suma de pesos $ 2.800; a la Dra. Mar&iacute;a del Valle Nanclares, en la suma de pesos $ 3.200; a la Dra. Alicia L&oacute;pez Revol, en la suma de pesos $ 2.400; a la Dra. Gabriela No&eacute;, en la suma de pesos $ 2.400.</p>
<p>As&iacute; voto.</p>
<p>Sobre id&eacute;ntica cuesti&oacute;n, el Dr. JOS&Eacute; VALERIO adhiere al voto que antecede.</p>
<p>Con lo que terminado el acto, se procedi&oacute; a dictar la resoluci&oacute;n que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS:</p>
<p>Por el m&eacute;rito que emana del acuerdo precedente, la Sala Segunda de la Excma. Suprema Corte de Justicia, con fallo definitivo,</p>
<p>RESUELVE:</p>
<p>1) Rechazar la Acci&oacute;n Procesal Administrativa entablada por el Sr. Claudio Alexis Duscio.</p>
<p>2) Imponer las costas del proceso a la parte demandante vencida (arts. 36 del C.P.C.CyT y 76 del C.P.A.).</p>
<p>3) Regular los honorarios profesionales de la siguiente manera: al Dr. Roberto Marcelo Su&aacute;rez, en la suma de pesos dos mil ochocientos ($ 2.800); a la Dra. Mar&iacute;a del Valle Nanclares, en la suma de pesos tres mil doscientos ($ 3.200); a la Dra. Alicia L&oacute;pez Revol, en la suma de pesos dos mil cuatrocientos ($ 2.400); a la Dra. Gabriela No&eacute;, en la suma de pesos dos mil cuatrocientos ($ 2.400).</p>
<p>4) Dar intervenci&oacute;n a la Caja Forense y A.T.M. a los efectos previsionales y fiscales pertinentes.</p>
<p>5) Remitir las actuaciones administrativas a origen.</p>
<p>Notif&iacute;quese, of&iacute;ciese y oportunamente arch&iacute;vese.</p>
<p>DR. JOS&Eacute; V. VALERIO - DR. MARIO DANIEL ADARO. </p>
<p>CONSTANCIA: Se deja constancia que la presente resoluci&oacute;n, no es suscripta por el Dr. Palermo por encontrarse de licencia (art. 88 apart. III del C.P.C.C. y T.). Secretar&iacute;a, 08 de agosto de 2018.</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
//var ide = '<?php //echo $edi; ?>';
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


</script>

</body>
</html>
