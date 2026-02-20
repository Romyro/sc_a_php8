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
<title>Frias</title>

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
.expediente{font-size:20px; /* text-transform:uppercase;*/ }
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
	<div class="expediente">Fr&iacute;as, Carlos Ram&oacute;n vs. Rodr&iacute;guez, Claudia Vanina s. Da&ntilde;os y perjuicios</div>
	<div class="fecha">16/10/2018</div>
	<div class="tribunal">Primera C&aacute;mara en lo Civil -  Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 11059/18</span></p>	
			<div class="sumarios">
				<h4>Responsabilidad civil por accidentes de tr&aacute;nsito - Virajes y movimientos imprudentes - Giro a la izquierda</h4>
				<p>Se confirma la sentencia de primera instancia que rechaz&oacute; la demanda de da&ntilde;os y perjuicios interpuesta por el actor contra el demandado a ra&iacute;z del accidente de tr&aacute;nsito protagonizado, toda vez que la colocaci&oacute;n de la luz de giro por parte del reclamante, en el supuesto de interpretar la prueba testimonial con la flexibilidad que aqu&eacute;l considera adecuada, no implica que tal hecho, per se, pueda eximir de responsabilidad a quien inicia una maniobra de giro, sobre todo cuando &eacute;sta supone la invasi&oacute;n del carril por el que circulan otros veh&iacute;culos; como bien lo sostiene el a quo, para efectuar la maniobra de giro a la izquierda, no se requiere s&oacute;lo la colocaci&oacute;n de tal se&ntilde;al lum&iacute;nica, sino las dem&aacute;s previsiones del art. 52, Ley de Tr&aacute;nsito de Mendoza.</p>
		  </div>
						
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
		
<div id="texto" class="datos">
	<p> <br><b>Texto completo</b></p>
	<p>En la ciudad de Mendoza, a los diecis&eacute;is d&iacute;as del mes de octubre de dos mil dieciocho, reunidas en la Sala de Acuerdo de esta Excma. Primera C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario de Mendoza las Sras. Juezas Marina Isuani, Alejandra Orbelli y Silvina Miquel, trajeron a deliberar para resolver en definitiva los autos N&ordm; 251.255/53.819, caratulados "FR&Iacute;AS CARLOS RAM&Oacute;N C/ RODR&Iacute;GUEZ CLAUDIA VANINA P/ D. Y P.", originarios del Cuarto Juzgado en lo Civil, Comercial y Minas, de la Primera Circunscripci&oacute;n Judicial, venidos a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto por la actora a fs. 297, contra la sentencia de fs. 294/296.</p>
Practicado el sorteo de ley, se estableci&oacute; el siguiente orden de estudio: Sras. Juezas Isuani, Orbelli y Miquel.</p>
<p>En cumplimiento de lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 141 del C.P.C., se plantearon las siguientes cuestiones a resolver.</p>
<p>Primera cuesti&oacute;n: &iquest;Es justa la sentencia apelada?</p>
<p>Segunda cuesti&oacute;n: costas.</p>
<p>Sobre la primera cuesti&oacute;n propuesta la Sra. Jueza Marina Isuani dijo:</p>
<p>I.- Que en la primera instancia se rechaz&oacute; la demanda instaurada por el Sr. Carlos Ram&oacute;n Fr&iacute;as contra los Sres. Claudia Vanina Rodr&iacute;guez y Gustavo Gabriel Rodr&iacute;guez, eximiendo tambi&eacute;n de toda responsabilidad a la citada en garant&iacute;a. Se impuso costas y se regul&oacute; honorarios.</p>
<p>En su sentencia la juzgadora de grado consider&oacute; que las circunstancias de tiempo, lugar y protagonistas del hecho relatadas en la demanda no se encontraron controvertidas.</p>
<p>Centr&oacute; la discusi&oacute;n en los aspectos atinentes a la responsabilidad del actor y los codemandados en el mentado accidente, y su proyecci&oacute;n en los resultados da&ntilde;osos provocados en su consecuencia. As&iacute; las cosas, aludi&oacute; a que el actor afirm&oacute; que disminuy&oacute; la velocidad y coloc&oacute; correctamente el gui&ntilde;e para doblar a su izquierda (debiendo invadir en tal maniobra la mano contraria en virtud de ser una v&iacute;a de doble circulaci&oacute;n) e ingresar a un domicilio, cuando fue colisionado brutalmente por el rodado que transitaba detr&aacute;s suyo. Agreg&oacute; que, por su parte, los demandados y la citada en garant&iacute;a se defendieron argumentando que el Sr. Fr&iacute;as no coloc&oacute; la luz de giro ni disminuy&oacute; la velocidad y en que no exist&iacute;a se&ntilde;alizaci&oacute;n que pusiera en su cabeza re-ducir la marcha ni advertir las intenciones del accionante de cruzar de una v&iacute;a a la otra ya que, conforme los dichos de &eacute;ste &uacute;ltimo, la maniobra se realiz&oacute; a los fines de ingresar a una casa.</p>
<p>En lo particular, advirti&oacute; que tanto el Sr. Fr&iacute;as como la Sra. Rodr&iacute;guez realizaron maniobras que se podr&iacute;an considerar "de riesgo" durante su conducci&oacute;n. Sostuvo que el actor pretend&iacute;a girar a la izquierda en un lugar que no era dable presumir por parte de la demandada que ten&iacute;a intenciones de hacerlo. En relaci&oacute;n a la demandada, refiri&oacute; que es sabido que un adelantamiento implica tomar ciertos recaudos (tanto para s&iacute; como para advertencia de terceros) que disminuyan la peligrosidad de tal circunstancia, en la cual, quien la realiza, debe invadir el carril contrario y acelerar la velocidad para preceder al veh&iacute;culo que va por delante.</p>
<p>Valor&oacute; que, por ello, nuestra ley de tr&aacute;nsito local ha previsto, en su art. 51, las reglas a las cuales debe atenerse el conductor que intenta adelantar al rodado que lo precede.</p>
<p>Sostuvo que la mencionada norma tambi&eacute;n coloca en cabeza del conductor que est&aacute; siendo adelantado por otro veh&iacute;culo ciertas precauciones a tener en cuenta. Concluy&oacute; en que, en el caso de marras, teniendo en especial consideraci&oacute;n lo manifestado por el Sr. Fr&iacute;as en el acta de procedimiento que glosa a fs. 1 del AEV y las circunstancias del lugar donde ocurri&oacute; el hecho en cuesti&oacute;n, el actor no tom&oacute; debidamente las precauciones propias del caso, tanto en lo que respecta al giro que pretendi&oacute; hacer para ingresar a su domicilio, como as&iacute; tampoco en cuanto al adelantamiento que se encontraba efectuando la Sra. Rodr&iacute;guez, el cual no hab&iacute;a sido debidamente advertido por el primero. Afirm&oacute; que en el Acta de Procedimiento del A.E.V., los actuarios dejaron constancia de haber entrevistado in situ al aqu&iacute; actor, quien les manifest&oacute; que "...dobla hacia la izquierda para intentar ingresar a un domicilio cuando es arrollado por el veh&iacute;culo que ven&iacute;a detr&aacute;s de &eacute;l y al que no hab&iacute;a visto comenzar el sobrepaso", de donde se desprende que la codemandada Rodr&iacute;guez ya hab&iacute;a iniciado las maniobras propias de adelantamiento y que las mismas no fueron observadas por el Sr. Fr&iacute;as, lo que a su vez denota que circulaba sin el debido cuidado y prevenci&oacute;n que exig&iacute;a la riesgosa maniobra que se aprestaba a realizar (art. 48, Ley 6082).</p>
<p>En relaci&oacute;n a la prueba testimonial rendida, aludi&oacute; a que la declaraci&oacute;n de la Sra. Paredes de fs. 202 carece de toda claridad, encontr&aacute;ndose sus dichos te&ntilde;idos de manifestaciones que denotan dudas en su relato, tales como "no recuerdo bien", "creo que es", "no pude ver, no s&eacute;". En lo que respecta a los Sres. Romina y Gonzalo Vargas, declarantes a fs. 203/4, sin perjuicio de que podr&iacute;a encontrarse una mayor l&oacute;gica y seguridad en sus dichos, merit&oacute; que tampoco explican correctamente d&oacute;nde se encontraban ubicados los testigos, a qu&eacute; distancia se encontraban de los rodados y c&oacute;mo pueden asegurar que el Sr. Fr&iacute;as hab&iacute;a colocado la luz de giro. Valor&oacute; que, independientemente de ello, y aun aceptando que el gui&ntilde;e fue activado por el aqu&iacute; actor, es correcta la aclaraci&oacute;n que efect&uacute;a el perito mec&aacute;nico a fs. 259, en ocasi&oacute;n de contestar las observaciones que le fueran realizadas, al decir que la mera colocaci&oacute;n del gui&ntilde;e no da derecho al conductor a girar, sino que es necesario tomar ciertos recaudos a tal fin, con cita del art. 52 de la ley de tr&aacute;nsito.</p>
<p>Aludi&oacute; a la falta de se&ntilde;alizaci&oacute;n pertinente (tanto vertical como horizontal), como tambi&eacute;n a que el evento no se produjo en una encrucijada que prohibiera a la Sra. Rodr&iacute;guez realizar el sobrepaso pretendido, por lo que concluy&oacute; en que el hecho ocurri&oacute; por exclusiva culpa de la v&iacute;ctima.</p>
<p>Aplic&oacute; el art. 1113 del C&oacute;d. Civil, por entonces vigente, seg&uacute;n el cual para que el due&ntilde;o o guardi&aacute;n -en el caso, ambos demandados- pueda eximirse de responsabilidad, total o parcialmente, resulta necesario que se acredite la culpa de la v&iacute;ctima, o bien la de un tercero por quien no deba responder, carga de la prueba que debe hacerse extensiva a su aseguradora citada de garant&iacute;a.</p>
<p>Por lo expuesto, rechaz&oacute; la demanda interpuesta en autos, con costas.</p>
<p>II.- A fs. 324/6 expresa agravios el actor apelante.</p>
<p>Se agravia en primer lugar sobre la err&oacute;nea interpretaci&oacute;n efectuada por el Sr. Juez a quo de los hechos y la prueba, como de la equivocada aplicaci&oacute;n de la excepci&oacute;n contenida en el art. 1113 del C.C..</p>
<p>Manifiesta en relaci&oacute;n a la valoraci&oacute;n del testimonio de la Sra. Paredes, que su declaraci&oacute;n es sobre un hecho ocurrido hace m&aacute;s de dos a&ntilde;os por lo tanto es l&oacute;gico que tenga dudas al intentar recordar y respecto de los testigos Vargas el juzgador de primera instancia efect&uacute;a una interpretaci&oacute;n subjetiva cargando de dudas los dichos de los testigos.</p>
<p>Sostiene que el a quo considera determinante el hecho de que el Sr. Fr&iacute;as manifiesta en sede penal, no haber observado que el auto que ven&iacute;a detr&aacute;s de &eacute;l iba a sobrepasarlo. Alude a que, adem&aacute;s de que el actor no firm&oacute; el acta de procedimiento, c&oacute;mo hubiese sido posible tomar declaraci&oacute;n a quien ha perdido el conocimiento producto de un accidente, y tenerla como determinante del pleito?</p>
<p>Manifiesta que quien efect&uacute;a una maniobra de adelantamiento se encuentra en mejores condiciones de observar la situaci&oacute;n, debiendo entonces extremar las medidas necesarias para efectuarla. Agrega que no surge de la prueba incorporada en autos, que la demandada haya realizado alg&uacute;n gesto que le hubiera permitido a quien le preced&iacute;a, advertir la maniobra que intentaba realizar, por ejemplo mediante bocina. Alude a que, contrariamente, el actor, efect&uacute;a manifestaciones que le hubiera permitido a la demandada, de ir atenta, advertir que realizar&iacute;a una maniobra de giro: a) coloca la luz de giro, b) se aproxima al centro de la calzada y c) disminuye la velocidad, todo lo cual es constatado por el perito mec&aacute;nico a fs. 242 vta.</p>
<p>Destaca que los testigos, cuyas declaraciones lucen a fs. 202/204, manifiestan que el actor coloc&oacute; la luz de giro e indican que fue colisionado de atr&aacute;s en su mano; es decir en el carril Este.</p>
<p>Atribuye a la demandada la circulaci&oacute;n con exceso de velocidad y la imposibilidad de detener su veh&iacute;culo, tal como lo manifiesta en el acta de procedimiento que luce a fs. 1 del AEV penal.</p>
<p>Niega haber realizado una maniobra antirreglamentaria e imprudente, ya que el giro a la izquierda es considerado una maniobra riesgosa pero no prohibida; ello sin perjuicio de que manifest&oacute; su intenci&oacute;n de girar mediante se&ntilde;al lum&iacute;nica (colocando el gui&ntilde;e), acerc&aacute;ndose al centro de la calzada y disminuyendo la velocidad, todo lo cual deber&iacute;a haber sido advertido por la demandada.</p>
<p>Pide, en subsidio, la declaraci&oacute;n de concurrencia de culpas. Alude a que, si ambos part&iacute;cipes ejecutaron una maniobra peligrosa, ten&iacute;an las mismas obligaciones al momento de efectuarlas y uno se encontraba en mejores condiciones que el otro, se deber&iacute;a hablar de culpa compartida, no s&oacute;lo del actor.</p>
<p>Se agravia en segundo lugar sobre la err&oacute;nea aplicaci&oacute;n del derecho.</p>
<p>Considera que no fue la culpa de la v&iacute;ctima lo que ocasion&oacute; el siniestro sino la responsabilidad objetiva y/o subjetiva del conductor del gol.</p>
<p>Para el caso que la C&aacute;mara considerara que los hechos no fueron como los relata la actora y por lo tanto no opera la responsabilidad subjetiva de la parte demandada, fundada en la culpa del conductor, sostiene que la contraria deber&aacute; responder con fundamento en la responsabilidad objetiva.</p>
<p>Por todo lo expuesto, solicita se haga lugar al recurso de apelaci&oacute;n interpuesto considerando responsable al demandado del evento da&ntilde;oso.</p>
<p>Solicita que esta C&aacute;mara haga lugar al recurso de apelaci&oacute;n haciendo una prudente e integral interpretaci&oacute;n de la prueba, se expida sobre los da&ntilde;os causados al actor y sobre los rubros indemnizatorios reclamados.</p>
<p>III.- A fs. 330/2 contesta el traslado la citada en garant&iacute;a y los demandados, solicitando el rechazo del recurso de apelaci&oacute;n impetrado por la actora, por los fundamentos que expone, a los cuales remito en honor a la brevedad.</p>
<p>IV.- Tratamiento del recurso de apelaci&oacute;n</p>
<p>La responsabilidad en la producci&oacute;n del hecho da&ntilde;oso </p>
<p>Adelanto desde ya que no comparto la proposici&oacute;n del apelante, toda vez que el fallo no contiene los errores de juzgamiento y valoraci&oacute;n que aqu&eacute;l le atribuye.</p>
<p>El caso debe dirimirse a la luz del art. 1113, 2da. parte, 2do. p&aacute;rrafo, del C&oacute;digo Civil, vigente a la fecha en que se produjeron los da&ntilde;os por los que se reclama (art. 7, Ley 26994). La norma prev&eacute; la responsabilidad objetiva del guardi&aacute;n y del propietario de la cosa riesgosa, constituyendo un supuesto de responsabilidad fundada en elementos objetivos y no subjetivos; aqu&eacute;lla se justifica aun cuando no hubiese determinaci&oacute;n en la culpabilidad en la producci&oacute;n del accidente. La norma responsabiliza por el da&ntilde;o ocasionado por el riesgo de la cosa, otorgando un papel preeminente a la calidad (riesgo) del objeto y no al modo de intervenci&oacute;n de &eacute;ste (como hecho de la cosa o como hecho del hombre) (Zavala de Gonz&aacute;lez, Matilde, "Responsabilidad por riesgo", Ed. Hammurabi, Buenos Aires, 1997, p&aacute;g. 77).</p>
<p>El due&ntilde;o o guardi&aacute;n, para eximirse de responsabilidad, debe acreditar la existencia de alguna de las eximentes contempladas por el art. 1113 segunda parte: culpa de la v&iacute;ctima o de un tercero por quien no debe responder, o el caso fortuito o fuerza mayor o las previstas en la &uacute;ltima parte de la norma (uso contra la voluntad expresa o presunta del due&ntilde;o o guardi&aacute;n).</p>
<p>Ingresando en el an&aacute;lisis de la queja, advierto que el libelo recursivo no aporta elementos que permitan variar el resultado al que se arriba en la sede de grado. La colocaci&oacute;n de luz de giro por parte del actor, en el supuesto de interpretar la prueba testimonial con la flexibilidad que aqu&eacute;l considera adecuada, no implica que tal hecho, per se, pueda eximir de responsabilidad a quien inicia una maniobra de giro, sobre todo cuando &eacute;sta supone la invasi&oacute;n del carril por el que circulan otros veh&iacute;culos.</p>
<p>Comparto la valoraci&oacute;n de tales declaraciones, reconocidas por el sentenciante, en cuanto no presentan el grado de certeza, conocimiento y claridad necesario para aportar pleno valor convictivo. Pero aun coloc&aacute;ndonos en el mejor escenario para el actor, de concluir que los testigos relatan el hecho de tal forma y que permiten tener por acreditada la colocaci&oacute;n de la luz de giro, esa sola circunstancia no resulta suficiente para revertir la soluci&oacute;n dada en el grado.</p>
<p>Pongo en relieve que la presencia de los testigos en el lugar del hecho no surge de las actuaciones penales labradas en tal oportunidad. Si bien ese solo hecho no resulta suficiente para privarla de todo valor probatorio, obliga al examen de la declaraci&oacute;n con mayor rigor.</p>
<p>Como bien lo sostiene el juzgador a quo, para efectuar la maniobra de giro a la izquierda, no se requiere s&oacute;lo la colocaci&oacute;n de tal se&ntilde;al lum&iacute;nica, sino las dem&aacute;s previsiones del art. 52 de la Ley de Tr&aacute;nsito. Dentro de tales lineamientos, pongo en relieve que el perito mec&aacute;nico, sostiene en su informe primigenio (fs. 241/244) que el evento ocurre en Fray Luis Beltr&aacute;n, Maip&uacute;, Mendoza, carril Los Alamos, con direcci&oacute;n Norte a Sur, de doble mano de circulaci&oacute;n sin separadores f&iacute;sicos, cuando las calles no estaban iluminadas, ocurriendo el siniestro en la mano Oeste de dicho carril, sin encontrarse se&ntilde;ales verticales de tr&aacute;nsito vinculada a los hechos. Refiri&oacute; que el evento ocurri&oacute; en tal sitio el d&iacute;a 06/05/2014, momento antes de las 19.15 hs., horario nocturno normal, visibilidad normal nocturna, reducida a las luces de los autos por la falta de iluminaci&oacute;n de las calles, piso limpio y seco. Informa que el actor conduc&iacute;a su motocicleta hacia el Norte y la demanda en el mismo sentido, detr&aacute;s del actor. Sostiene que, circulando en tales condiciones, el motociclista no advierte que ven&iacute;a un auto atr&aacute;s, por lo que gira a la izquierda justo en el momento del sobrepaso, por lo que es impactada en su lateral izquierdo, arrastrada por algunos metros, hasta la detenci&oacute;n en la banquina Oeste. Sostiene que la velocidad de circulaci&oacute;n del automotor era de aproximadamente 40 kms/h y, en el momento del impacto, de 20 kms/h. Alude a que el demandado realiz&oacute; una maniobra de esquive que lo lleva con las ruedas bloqueadas por el frenado, a la banquina Oeste. Al contestar las observaciones a su informe a fs. 259 descarta que el actor hubiese circulado ce&ntilde;ido a su mano, por las razones que all&iacute; explica, que no han sido desvirtuadas por el interesado. Por ello, el informe resultar&iacute;a suficiente para atribuir la responsabilidad del caso, al pretensor. Trat&aacute;ndose de un dictamen profesional y no habi&eacute;ndose aportado prueba que permita descartar sus conclusiones, debe estarse al mentado informe. Nada puede reprocharse, entonces, a la demandada. </p>
<p>Resulta acertada, por otra parte, la meritaci&oacute;n que efect&uacute;a respecto de la declaraci&oacute;n que brinda el Sr. Fr&iacute;as al personal policial, al producirse el evento, consignada en el acta de procedimiento labrada a ra&iacute;z del hecho y que glosa a fs. 1 de la causa penal n&deg; 47.522/14/09, "Av.Lesiones culposas a Claudia Vanina Rodr&iacute;guez - Carlos Ram&oacute;n Fr&iacute;as", originaria de la Unidad Fiscal Departamental de Maip&uacute;, Luj&aacute;n, que tengo a la vista. As&iacute;, reconoce pleno valor y con car&aacute;cter dirimente, a la propia declaraci&oacute;n del actor en sede penal que relata que conduc&iacute;a la motocicleta (sin seguro y sin carnet habilitante, dicho sea de paso), en cuanto a que inici&oacute; la maniobra de giro sin haber visto al veh&iacute;culo que circulaba detr&aacute;s suyo. Es decir, el actor inici&oacute; el peligroso giro sin cerciorarse que poder hacerlo sin riesgo, para s&iacute; y para terceros.</p>
<p>Las cuestiones atinentes a la validez del acta que, de alg&uacute;n modo, introduce en esta sede, relacionadas con la falta de firma del instrumento y con la alegada imposibilidad de declarar en esa oportunidad porque hab&iacute;a perdido el conocimiento, no resisten un m&iacute;nimo an&aacute;lisis. La tesis del recurrente contradice las constancias del acta policial que constituye un instrumento p&uacute;blico que, como tal, debe ser redarg&ucirc;ido de falso, lo que no ha ocurrido en el caso, por lo tanto su contenido reviste plena fe (arts. 979, 993, 994, 995 y concs. del C.C., art. 7, Ley 26.994 y arts. 189, b, 196 y concs. del C.C.C.N.). Advierto que ninguna anomal&iacute;a le atribuy&oacute; al iniciar la acci&oacute;n que nos ocupa.</p>
<p>Tampoco puede atenderse el agravio fundado en que el demandado debe responder por haber conducido una cosa riesgosa, debiendo atribu&iacute;rsele responsabilidad objetiva. La normativa del art. 1113 del C.C. cobra valor cuando los aspectos subjetivos del caso no fueron probados, situaci&oacute;n que no es la que se presenta en autos.</p>
<p>De todos modos, aun desde tal &oacute;ptica no podr&iacute;a soslayarse, en ning&uacute;n supuesto, que la culpa del actor s&iacute; ha quedado probada (art. 1111 del C.C.). En relaci&oacute;n al sistema de apreciaci&oacute;n de la prueba, adoptado en nuestro c&oacute;digo de rito, se ha dicho que, aunque las reglas de valoraci&oacute;n no est&aacute;n previstas por la ley "... suponen la existencia de ciertos principios generales que deben guiar en cada caso la apreciaci&oacute;n de la prueba y que excluyen la discrecionalidad absoluta del juzgador. Se trata, por un lado, de los principios de la l&oacute;gica y, por otro lado, de las 'm&aacute;ximas de experiencia', es decir, de los principios extra&iacute;dos de la observaci&oacute;n del comportamiento humano y cient&iacute;ficamente verificando, actuando ambos, respectivamente, como fundamentos de posibilidad y de realidad" ("C&oacute;digo Procesal Civil de la Provincia de Mendoza", Coord. Horacio Gianella, p&aacute;g. 435).</p>
<p>En consecuencia, a&uacute;n aplicando el art. 1113 del C.C., la demostraci&oacute;n de la existente de culpa de la v&iacute;ctima, destruy&oacute; la necesaria conexi&oacute;n causal que debe mediar entre el riesgo o vicio de la cosa y el da&ntilde;o, en su totalidad. La Suprema Corte de Justicia de Mendoza tiene dicho que, cuando las eximentes se configuran: "...resulta evidente que no se puede mantener la presunci&oacute;n de responsabilidad, por cuanto el da&ntilde;o no ha sido causado por el riesgo o vicio, sino por la propia conducta (culpable o no) de la v&iacute;ctima. Trat&aacute;ndose de responsabilidad objetiva, lo que libera es la prueba de que hay un hecho ajeno que ha interrumpido el nexo causal y no la simple prueba de que el guardi&aacute;n actu&oacute; diligentemente" (Expte. 101.725, "Aseguradora Federal Arg. S.A. y Ot. en J153.820/32.786 Sgro Di Carlos, Mar&iacute;a Rosa c/ Foresto Mona&ntilde;ez, H&eacute;ctor Fabi&aacute;n p/ D. y P.", 31/10/2011, L.S. 429-021). En el mismo sentido, tiene dicho que: "El funcionamiento de las presunciones de responsabilidad, no releva jam&aacute;s al damnificado de la carga de acreditar las circunstancias en que se produjo el hecho, ello, el nexo causal entre el mismo y su atribuci&oacute;n al demandado. Es necesaria la demostraci&oacute;n de esa relaci&oacute;n de causalidad, de lo contrario se estar&iacute;a atribuyendo a una persona el da&ntilde;o causado por otro o por la cosa de otro. Es decir que los litigantes deben probar los presupuestos que invocan como fundamento de su pretensi&oacute;n, defensa o excepci&oacute;n y, tal imposici&oacute;n, no depende de la condici&oacute;n de actor o demandado, sino de la situaci&oacute;n en que cada litigante se coloque dentro del proceso. Tal situaci&oacute;n se vincula con la carga de la prueba - art. 179 del C.P.C. - , la que juega ante la insuficiencia probatoria. &Uacute;nicamente entonces, es posible acudir a los principios sobre la carga de la prueba, por verse el juzgador en la necesidad de fijar qui&eacute;n deber&aacute; soportar las consecuencias da&ntilde;osas y que se producen cuando quien deb&iacute;a probar, no lo ha conseguido" (Expte. 99.669, "Otero, Clara en J 110.797/10.866 Otero Clara c/ Disco S.A. p/ D. y P. s/ Inc. Cas.", 10/03/2011, L.S. 423-192).</p>
<p>Siguiendo tales lineamientos, expreso que la demostraci&oacute;n de las eximentes de responsabilidad previstas por el mentado art. 1113 del C.C., apuntan a destruir la necesaria conexi&oacute;n causal que debe existir entre el riesgo o vicio de la cosa y el da&ntilde;o. Cuando su existencia ha quedado demostrada, resulta evidente que la presunci&oacute;n de responsabilidad, no puede sostenerse, por cuanto ello torna en verdad indubitable que el da&ntilde;o no se produjo por los factores objetivos (riesgo o vicio), sino por el obrar de la propia v&iacute;ctima o, en su caso, de un tercero. "El hecho de la v&iacute;ctima, culpable o no, puede ser causa adecuada, exclusiva o concurrente del da&ntilde;o, a los fines de destruir la conexi&oacute;n causal que debe mediar entre el riesgo o vicio de la cosa y el da&ntilde;o. En consecuencia, las eximentes de responsabilidad deben encuadrarse en el contexto de la causalidad adecuada" (SCJM, Sala I, Expte. 93.641, "Manzano, Alejandro en J: 115.598/32.963 Otalora, Pascuala y Ots. c/ Manzano, Alejandro y Ots. p/ D. y P. s/ Inc.", 19/04/2010, L.S. 412-152).</p>
<p>Los argumentos desarrollados en el presente voto, me permiten sostener que la sentencia en recurso no adolece de error alguno, en tanto surge probada la configuraci&oacute;n de la eximente de culpa de la v&iacute;ctima de modo total, por lo que la atribuci&oacute;n de responsabilidad decidida en el grado debe ser confirmada.</p>
<p>As&iacute; voto.</p>
<p>Las Sras. Juezas Alejandra Orbelli y Silvina Miquel adhieren, por sus fundamentos, al voto que antecede.</p>
<p>Sobre la segunda cuesti&oacute;n la Sra. Marina Isuani dijo:</p>
<p>Las costas correspondientes a la alzada deber&aacute;n ser soportadas por la apelante vencida (art. 36 inc. I del C.P.C.C.yT.).</p>
<p>As&iacute; voto.</p>
<p>Las Sras. Juezas Alejandra Orbelli y Silvina Miquel adhieren, por sus fundamentos, al voto que antecede.</p>
<p>Con lo que se dio por concluido el presente acuerdo, dict&aacute;ndose sentencia, la que en su parte resolutiva dice as&iacute;:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS: Por lo que resulta del acuerdo precedente, el Tribunal </p>
<p>RESUELVE:</p>
<p>I.- Rechazar el recurso de apelaci&oacute;n interpuesto por el actor contra la sentencia dictada a fs. 294/296, la que se confirma &iacute;ntegramente.</p>
<p>II.- Imponer las costas al apelante vencido (arts. 35 y 36 del C.P.C.C.yT.).</p>
<p>III.- Regular los honorarios profesionales de la Dra. Mar&iacute;a &Aacute;ngeles De Blasis en la suma de PESOS DOS MIL OCHOCIENTOS OCHENTA Y CINCO ($ 2.885,00), Dr. Eduardo E. de Oro en la suma de PESOS UN MIL DOSCIENTOS TREINTA Y SEIS CON 50/100 ($ 1.236,50), Dr. Dante Felipe de Oro en la suma de PESOS DOS MIL SESENTA Y UNO ($ 2.061,00) y Dr. Gast&oacute;n A. Rinaldoni Villarreal en la suma de PESOS DOS MIL SESENTA Y UNO ($ 2.061,00) (Art. 15 y 31 L.A.)</p>
<p>NOTIF&Iacute;QUESE Y BAJEN.</p>
<p>Dra. MARINA ISUANI - Dra. ALEJANDRA ORBELLI - Dra. SILVINA MIQUEL.</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">


</script>

</body>
</html>
