<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="erreius";
//$edi="ij";
//$edi="laley";
//$edi="microjuris";
$edi="rubinzal";
//$Ip="1";
//$Ip = getRealIpAddr();
if($Ip=="1"){
	switch($edi){
			case "actualidad": $web="http://www.actualidadjuridica.com.ar"; break;
			case "eldial": $web="https://www.eldial.com"; break;
			case "erreius": $web="https://www.erreius.com/"; break;
			case "ij": $web="https://ar.ijeditores.com/"; break;
			//case "laley": $web="informacionlegal.com.ar"; $mas=""; break;
			case "microjuris": $web = "http://ar.microjuris.com"; break;
			case "rubinzal": $web="http://www.rubinzalonline.com.ar"; break;
		}//end switch
	//header("Location: $web"); exit;
}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>DON LUIS</title>

<style>

*{box-sizing:border-box; font-family:Arial, Helvetica, sans-serif; font-size:16px; margin:0; padding:0; }
body{margin:2px 20px; padding:0 20px;  }
b{font-family:inherit; font-size:inherit; font-weight:bold; color:inherit; }


#top{background-color:#023E68; color:#FFFFFF; }

#top h1, #top h2{display:block; }

#top h1{background-color:#023E68; padding:10px 20px; font-size:22px; font-weight:bold; }

#top h1 .poju{font-size:19px; font-weight:normal; }

#top h2{background-color:#034F84; padding:5px 20px; font-size:18px; font-weight:normal; text-align:right; }

.datos{margin:5px 0 10px 0; padding:15px 15px 15px 30px; border:1px solid #EEEEEE; }

#pie p{text-align:right; font-size:12px; color:#012640; }
#pie p .mas{font-size: 10px; }
#pie p .mas a{font-size: inherit; color: inherit; }


#ediOrigen{  }

.expediente, .fecha, .tribunal{font-weight:bold; padding:5px 0; }

#ediOrigen div p{padding:5px 0; }

.expediente{font-size:20px; }

#actualidad, #eldial, #erreius, #ij, #microjuris, #rubinzal{display:none; }

#ediOrigen div p a{font-weight:bold; text-decoration:none; }

#actualidad > p:nth-child(1) > a:nth-child(1){color:#A1161A; }
#actualidad > p:nth-child(2){margin:15px 0; padding:5px 0px; color:#B21211; font-size:14px; }
#actualidad > p:nth-child(3){margin:10px 0; padding:10px 0px; border-top:1px solid #666666; border-bottom:1px solid #666666; font-size:14px; }


#eldial p a span{font-size:18px; }
#eldial p a span.rojo{color:#BF2126; }
#eldial p a .azul{color:#08517C; }
#eldial > p:nth-child(1) > span:nth-child(2){color:#BF2126; font-size:14px; }
#eldial > p:nth-child(2), 
#eldial > p:nth-child(4){margin:10px 0 5px 0; padding:10px 0px 5px 0; border-bottom:1px dotted #CCCCCC; font-size:15px;  }
#eldial > p:nth-child(3),
#eldial > p:nth-child(5){margin:5px 0 5px 0; padding:5px 0px 5px 0;font-size:15px; color:#3A77BB;  }
#eldial > p:nth-child(5){color:#184365; }


#erreius > p:nth-child(2){margin:10px 0; padding:10px 0px; border-top:1px solid #666666; border-bottom:1px solid #666666; font-size:14px; font-style:italic; font-weight:bold; }

#ij > p:nth-child(1){color:#f14037; font-size:15px; }
#ij > p:nth-child(1) > a:nth-child(1){color:#f14037; font-size:18px; }
#ij > p:nth-child(2){margin:10px 0 10px 0; padding:10px 0 10px 0; border-top:1px solid #666666; border-bottom:1px solid #666666; font-size:15px; font-weight:bold; }
#ij > p:nth-child(2) > label:nth-child(1){font-size:14px; font-weight:normal; }
#ij > p:nth-child(3){margin:10px 0 10px 0; padding:10px 0 10px 0; font-size:14px; font-weight:normal; }
#ij > p:nth-child(4){text-align:center; }


#microjuris > p:nth-child(1){font-size:15px; }
#microjuris > p:nth-child(1) > a:nth-child(1){color:#075084; font-size:18px; }
#microjuris > p:nth-child(1) > a:nth-child(1) > span:nth-child(1){color:#01adf2; }
#microjuris > p:nth-child(2){margin:10px 0; padding:30px 0 5px 0; border-top:1px solid #075084; border-bottom:0px solid #075084; font-size:15px; font-weight:bold; color:#075084; }
#microjuris > p:nth-child(3){margin:1px 0 5px 0; padding:0 0 0 0; font-size:15px; font-weight:normal; }
#microjuris > p:nth-child(4){margin:10px 0; padding:10px 0; border-top:1px solid #075084;text-align:center; font-size:14px; font-weight:bold;  }


#rubinzal > p:nth-child(1){font-size:15px; color:#3165A8; }
#rubinzal > p:nth-child(1) > a:nth-child(1){color:#3165A8; font-size:18px; }
.azul{color:#3165A8 !important; display:inline; margin-bottom:inherit; font-size:15px; }
#sumarios p{border-bottom:1px solid #D6D6D6; padding:15px; }
#sumarios p span.azul{display:block; margin-bottom:7px; font-weight:700;  }
#sumarios p:last-of-type,  #sumarios p .azul{border-bottom:0px solid #D6D6D6; padding-bottom:0;}


p{text-align:justify; }
#sumarios p, #texto p{font-size:15px;}


@media (max-width: 700px) {
	body{margin:5px 3px; padding:0 3px; }
	#top{text-align:center; padding:5px;}    
	#pie{padding:2px; }
}

#texto.datos p{text-indent:0px; line-height:150%; padding:10px 15px; }
#texto.datos p.sintab{text-indent:0; }


</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">Don Luis S.R.L. vs. Vidal, Mat&iacute;as Andr&eacute;s y otros s. Da&ntilde;os y perjuicios</div>
	<div class="fecha">19/04/2018</div>
	<div class="tribunal">Tercera C&aacute;mara en lo Civil, Comercial y Minas de Mendoza </div>
		
	<div id="ediOrigen">
		<div id="actualidad">	
			<p><a href="<?php echo $web; ?>" target='_blank' title="Actualidad Juridica">ACTUALIDAD JUR&Iacute;DICA</a>&nbsp;<span class="cita">C&oacute;digo Un&iacute;voco: 19607</span></p>	
			<p>BENEFICIO DE LITIGAR SIN GASTOS. FALLECIMIENTO DEL PETICIONANTE. Efectos. Caducidad del beneficio. Facultades de los herederos. Alcance</p>
			<p><b>El Caso: </b>Pegar texto </p>
		</div>	
		
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo">AAA7CE</span></p>
			<p>Resumen del Fallo</p>
			<p>La C&aacute;mara Nacional en lo Criminal y Correccional confirm&oacute; los procesamientos del m&eacute;dico y de la anestesista que practicaron la video endoscop&iacute;a de la reconocida periodista D&eacute;bora P&eacute;rez Volpin, caus&aacute;ndole la muerte a ra&iacute;z de una perforaci&oacute;n en el es&oacute;fago.</p>
			<p>Carátula otra vez</p>	
			<p>HOMICIDIO CULPOSO. Médico endoscópico y anestesista que practican una video endoscopía digestiva alta (VEDA), causando una perforación instrumental del esófago torácico. Muerte de la paciente. Impericia. Negligencia. Inobservancia de las reglas del arte de curar. PROCESAMIENTOS. EMBARGO. CONFIRMACIÓN</p>
		</div>	
		
		<div id="erreius">
			<p><a href="<?php echo $web; ?>" title="Erreius" target="_blank"><img src="editoriales/images/erreius-logo-gris.png" alt="Erreius" width="75"></a>&nbsp;
Cita digital: IUSJU000000</p>
			<p>Se hace lugar a la demanda interpuesta y se condena al Gobierno de la Ciudad de Buenos Aires a indemnizar a la actora (ama de casa) por los da&ntilde;os y perjuicios que habr&iacute;a sufrido en virtud del accidente ocurrido en la v&iacute;a p&uacute;blica en momentos en que se encontraba cruzando una calle cuando involuntariamente introdujo su pierna derecha en un agujero que presentaba la tapa met&aacute;lica de un sumidero destruido.</p>
		</div>
		
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank">IJ Editores</a> - Cita: IJ-XDIII-219</p>
			<p><label>Voces: </label>Daño - Eximentes de la Responsabilidad - Deber de Seguridad - Responsabilidad del Banco</p>
			<p>Cuantificaci&oacute;n</p>
			<p><img src="SC/ij.png" alt="cuantificaci&oacute;n"></p>
		</div>
		
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank">Microjuris<span>.com</span></a>&nbsp;Cita: MJ</p>
			<p>VOCES</p>
			<p>El locatario tiene a su cargo la conservaci&oacute;n de la cosa en buen estado en su car&aacute;cter de tenedor, deudor a su vez de la obligaci&oacute;n de restituirla</p>
			<p>Cuadro Cuantificatorio<br>&nbsp;<br><img src="/fallos/01CC03/52248.png" border="0"  ></p>
		</div>
			
		<div id="rubinzal">			
			<p><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - Cita: RC J 5062/18</p>	
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		
<div id="sumarios" class="datos">
	<p><span class="azul"> Responsabilidad civil por accidentes de tr&aacute;nsito - Giro a la izquierda.</span>
	Se rechaza el recurso de apelaci&oacute;n interpuesto por la compa&ntilde;&iacute;a de seguros citada en garant&iacute;a y se confirma la sentencia de grado que hizo lugar a la demanda de da&ntilde;os y perjuicios interpuesta por el actor contra el accionado a ra&iacute;z del accidente de tr&aacute;nsito protagonizado, toda vez que, teni&eacute;ndose en cuenta la ausencia de se&ntilde;ales lum&iacute;nicas en la intersecci&oacute;n donde ocurri&oacute; el evento y el accionar antirreglamentario efectuado por el demandado -giro hacia la izquierda-, la recurrente no ha logrado acreditar el exceso de velocidad atribuido al reclamante; es m&aacute;s, entra en una contradicci&oacute;n al fundar su recurso, pues en el mismo refiere a un exceso de velocidad por parte del actor, cuando el dictamen pericial se&ntilde;ala justamente lo contrario y result&oacute; consentido por aquella, toda vez que en ning&uacute;n momento fue puesto en crisis en su debida oportunidad (art. 477, CPCCN).. </p>
</div>
		

		
<div id="texto" class="datos">
<p><b>Texto completo de la sentencia</b></p>
	<p>En Mendoza, a los 19 d&iacute;as diecinueve d&iacute;as del mes del mes de abril de 2018 reunidos en la Sala de Acuerdos, los Sres. Jueces de esta Excma. Tercera C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas de Paz y Tributario, trajeron a deliberar para resolver en definitiva los autos N&deg;252496/ 52683 "Don Luis SRL c/ Vidal Mat&iacute;as Andr&eacute;s y otros p/ d y p (accidente de tr&aacute;nsito)" originarios del Vig&eacute;simo Cuarto Juzgado en lo Civil, Comercial y Minas de la Primera Circunscripci&oacute;n Judicial, venidos a esta instancia en virtud de los recursos de apelaci&oacute;n interpuestos a fs. 166 por la aseguradora citada en garant&iacute;a por el demandado y a fs. 167 por la parte actora, contra la sentencia de fs.159/164.</p>
	  <p>Llegados los autos al Tribunal se orden&oacute; expresar agravios a los apelantes lo que se llev&oacute; a cabo a fs.171/175 por la aseguradora y a fs.181/183 por la parte actora. </p>
  <p>Los recursos fueron contestados a fs. 177/180 y 185/188, quedando los autos en estado de resolver. </p>
  <p>Practicado el sorteo de ley qued&oacute; establecido el siguiente orden de estudio: Dres. Mastrascusa, M&aacute;rquez Lamen&aacute;, Colotto.</p>
  <p>En cumplimiento de lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 141 del CPC, se plantearon las siguientes cuestiones a resolver:</p>
  <p>PRIMERA CUESTI&Oacute;N:</p>
  <p>&iquest;Es justa la sentencia apelada?</p>
  <p>SEGUNDA CUESTI&Oacute;N:</p>
  <p>Costas.</p>
  <p>A LA PRIMERA CUESTI&Oacute;N LA DRA MASTRASCUSA DIJO:</p>
  <p>I. La sentencia de fs. 159/164 hizo lugar parcialmente a la demanda interpuesta por Don Luis SRL y conden&oacute; a los demandados a pagar la suma de $ 449.632,46 con m&aacute;s sus accesorios en concepto de da&ntilde;os y perjuicios provocados por un accidente de tr&aacute;nsito.</p>
  <p>Contra esta resoluci&oacute;n se alzan ambas partes, la parte actora solicitando la revocatoria parcial de la sentencia, en cuanto rechaz&oacute; su pretensi&oacute;n de lucro cesante por privaci&oacute;n del uso de su veh&iacute;culo y la aseguradora solicitando la revocatoria de la sentencia y el rechazo de la demanda.</p>
  <p>Tratar&eacute; en primer lugar el recurso de la citada en garant&iacute;a toda vez que se refiere a la responsabilidad y en segundo t&eacute;rmino, si correspondiere el de la parte actora.</p>
  <p>a) Recurso de la Liderar Compa&ntilde;&iacute;a General de Seguros SA</p>
  <p>La apelante se agravia por cuanto la sentenciante ha interpretado la mec&aacute;nica del accidente en forma arbitraria y contrapuesta con los hechos que quedaron aceptados en la traba de la litis y corroborados por distintos medios, en especial tergiversando sin justificaci&oacute;n la mec&aacute;nica del accidente en cuanto a la trayectoria que ambos automotores desarrollaban antes del accidente.</p>
  <p>Explica que ambas partes coincidieron en que el cami&oacute;n Scania de propiedad de la actora se desplazaba por calle Godoy Cruz con direcci&oacute;n de marcha de este a oeste y que el cami&oacute;n Mercedes Benz del demandado circulaba por calle Sanchez en direcci&oacute;n norte a sur.</p>
  <p>Se&ntilde;ala que pese a no haber controversia sobre el punto la sentencia afirma que el cami&oacute;n Mercedes Benz de propiedad de la demandada circulaba por calle S&aacute;nchez con direcci&oacute;n este -oeste. Agrega que si bien ello podr&iacute;a haber obedecido a un simple error material, no lo fue pues resolvi&oacute; la cuesti&oacute;n de la mec&aacute;nica del accidente considerando que el veh&iacute;culo del actor accedi&oacute; a la intersecci&oacute;n violando la prioridad de la derecha que asist&iacute;a al automotor de la actora, y aplic&oacute; la normativa del art. 50 inc. b de la Ley 6082.</p>
  <p>Destaca que con esta interpretaci&oacute;n se viol&oacute; el principio de congruencia y que se resolvi&oacute; injusta y arbitrariamente la contienda puesto que a su asegurado le beneficiaba la prioridad absoluta de la derecha, lo que adem&aacute;s se ve corroborado por la prueba rendida en la causa.</p>
  <p>Se explaya sobre la arbitrariedad como causa de error judicial que no puede generar derecho alguno al resarcimiento, sobre el principio de congruencia y sobre la interpretaci&oacute;n de la regla de la prioridad de la derecha, se&ntilde;alando que debe en consecuencia revocarse la sentencia y hacer lugar a la causa de exoneraci&oacute;n invocada por su parte que consiste en la culpa de un tercero por el que no debe responder (el chofer del cami&oacute;n de la actora) quien fue el que transgredi&oacute; la prioridad que asist&iacute;a a su veh&iacute;culo.</p>
  <p>Agrega que fue probado que el automotor Scania fue el embistente lo que suma adem&aacute;s la presunci&oacute;n hominis de culpabilidad del chofer de la actora.</p>
  <p>Cita jurisprudencia.</p>
  <p>II. El an&aacute;lisis del presente recurso no logra enervar el resultado de la controversia.</p>
  <p>Es verdad que inexplicablemente la Sra. Juez a quo ha considerado una trayectoria de los veh&iacute;culos que intervinieron en el accidente que no concuerda con los hechos consolidados para la causa en la traba de la litis, y que tampoco surge tal desacierto del expediente vial ni mucho menos de la pericia mec&aacute;nica. Tampoco puede encontrarse en las declaraciones de los testigos asertos que justifiquen el error f&aacute;ctico en el que incurre la Sra. Juez.</p>
  <p>Es verdad en consecuencia que ha quedado consolidado para la causa que el cami&oacute;n Scania de la parte actora se desplazaba por carril Godoy Cruz en la zona de Rodeo del Medio de Guaymall&eacute;n en direcci&oacute;n este-oeste y que el conductor del Mercedes Benz de la demandada circulaba por calle S&aacute;nchez con direcci&oacute;n norte-sur y que esas direcciones ten&iacute;an ambos veh&iacute;culos antes de llegar a la encrucijada.</p>
  <p>Si bien este posicionamiento de los automotores hace tambi&eacute;n cierto que el Mercedes Benz de la demandada apareci&oacute; en la encrucijada por la v&iacute;a situada a la derecha del cami&oacute;n Scania, en el caso de autos ello no le otorga ninguna prioridad por aplicaci&oacute;n del mismo art. 50 de la Ley 6082.</p>
  <p>Como surge tanto del croquis del expediente vial cuanto de la pericia del ingeniero mec&aacute;nico producida en la causa, calle S&aacute;nchez desemboca en el Carril Godoy Cruz sin continuidad hacia el sur. Esto es, como lo indica el perito calle S&aacute;nchez remata en el carril Godoy Cruz sin que a los conductores que circulan por esta v&iacute;a lateral les quepa otra posibilidad que girar para introducirse en la circulaci&oacute;n del Carril. </p>
  <p>El propio relato de los hechos de la demandada indica que el cami&oacute;n Mercedes Benz al llegar a la intersecci&oacute;n con el carril Godoy Cruz gir&oacute; a la izquierda (fs. 77 vta.)</p>
  <p>El art. 50 inc. b) apartado 7) punto b) de la Ley 6082 prescribe que la prioridad del veh&iacute;culo que circula por la derecha se pierde cuando se vaya a girar.</p>
  <p>Esta sola raz&oacute;n bastar&iacute;a para rechazar el recurso.</p>
  <p>Sin embargo, cabe agregar que la prioridad de la derecha tambi&eacute;n se pierde cuando la v&iacute;a situada a la izquierda es de mayor jerarqu&iacute;a, lo que en el caso resulta indudable respecto del carril Godoy Cruz que atraviesa un vasto sector del departamento de Guaymall&eacute;n. Ello har&iacute;a en consecuencia aplicable tambi&eacute;n la p&eacute;rdida de la prioridad de la derecha por aplicaci&oacute;n del art. 50 inc. b) apartado 4).</p>
  <p>Igualmente deseo precisar que este Tribunal tiene dicho reiteradamente que "el viraje es una de las maniobras que encierra mayores riesgos, por su car&aacute;cter altamente perturbador. Por ello el conductor que gira para cambiar de direcci&oacute;n o sentido de su marcha se presume responsable en caso de accidente" (Gamarra, Jorge Luis, Tratado de Derecho Civil Uruguayo, tomo XII, pags. 103/105.). </p>
  <p>Esta &uacute;ltima es una mera presunci&oacute;n hominis, pero que se ha recogido por todas las conferencias y tratados en los que se ha intentado hacer consideraciones generales sobre la seguridad vial, no s&oacute;lo para que los usuarios que libremente abandonen una v&iacute;a de circulaci&oacute;n para ingresar a otra act&uacute;en con la m&aacute;xima prudencia, sino para que los dem&aacute;s veh&iacute;culos puedan tomar las precauciones adecuadas para evitar colisiones.</p>
  <p>Toda persona que va a realizar un giro (en cualquier sentido y a&uacute;n en calles de una sola v&iacute;a) debe otorgar preferencia situacional a peatones y veh&iacute;culos respecto de los cuales el viraje pueda implicar la perturbaci&oacute;n de su marcha normal.</p>
  <p>Es por esta norma t&eacute;cnica y prudencial general que la ley de tr&aacute;nsito, por ejemplo, hace perder la prioridad de la derecha a cualquiera que vaya a girar.</p>
  <p>Para mayor gravedad, en el caso, la maniobra de giro descripta por el demandado es lo que en mec&aacute;nica vial se denomina maniobra de inmisi&oacute;n o fusi&oacute;n, que consiste en fundirse efectivamente en la corriente vehicular ingresando a su continuo, lo que puede tener lugar: a) saliendo de un lugar privado, b) dejando la posici&oacute;n de estacionamiento sobre la misma v&iacute;a y c) ingresando al flujo desde una v&iacute;a transversal.</p>
  <p>Esta &uacute;ltima posibilidad es la que realiz&oacute; el veh&iacute;culo de la demandada.</p>
  <p>Se trata de una maniobra libre que depende exclusivamente de la voluntad de quien la realiza -a diferencia de las impuestas - respecto de las cuales los terceros eventualmente afectados no tienen ni pueden tener el menor indicio de que va a producirse sino por la autose&ntilde;alizaci&oacute;n. Todas las maniobras libres, m&aacute;s all&aacute; de su licitud o ilicitud, exigen el respeto a la obligaci&oacute;n de no perturbar el desarrollo del flujo normal para lo que el conductor debe otorgar en todos los casos a los dem&aacute;s usuarios de la v&iacute;a p&uacute;blica, preferencia de paso, y adem&aacute;s de ello la aplicaci&oacute;n de una atenci&oacute;n, prudencia y pericia especialmente intensa en el desenvolvimiento de toda la maniobra. Las maniobras libres se realizan siempre bajo la responsabilidad de quien las emprende por lo que en caso de accidente se presume la culpabilidad de quien las realiza.</p>
  <p>Esta maniobra concreta de inmisi&oacute;n y fusi&oacute;n implica siempre la interposici&oacute;n total o parcial ante quienes circulen con normalidad por la v&iacute;a a la que el veh&iacute;culo intenta ingresar y de ello deriva su car&aacute;cter altamente perturbador.</p>
  <p>Sin perjuicio de lo expuesto debo tambi&eacute;n agregar que tanto de la propia declaraci&oacute;n del conductor del Mercedes Benz del demandado ante la autoridad vial, cuanto de los dichos de los testigos surge que el chofer intent&oacute; detenerse o disminuir la velocidad pero no pudo porque los frenos fallaron. Esto convierte adem&aacute;s al mentado cami&oacute;n en una cosa viciosa, por lo que la gravedad de la presunci&oacute;n de responsabilidad establecida en el art. 1113 CC es a&uacute;n mayor.</p>
  <p>Y como se ha referido precedentemente no hay ninguna causal de liberaci&oacute;n que hayan podido demostrar los demandados para exonerarse de su responsabilidad por los da&ntilde;os.</p>
  <p>De conformidad a lo expuesto el recurso debe rechazarse, y mantenerse la atribuci&oacute;n de responsabilidad, aunque por los fundamentos aqu&iacute; expuestos.</p>
  <p>b) Recurso de la actora.</p>
  <p>La actora se agravia por la falta de reconocimiento del rubro lucro cesante por privaci&oacute;n del uso de su cami&oacute;n Scania durante el tiempo que insumir&iacute;a su reparaci&oacute;n, se&ntilde;alando que s&oacute;lo exige un mes de p&eacute;rdidas de ganancias por no poder explotarlo para flete. Expresa que el juzgador que decidi&oacute; la admisi&oacute;n de prueba no fij&oacute; audiencia para el reconocimiento de la instrumental acomopa&ntilde;ada por cuanto el art. 183 del CPC requiere que la impugnaci&oacute;n est&eacute; fundamentada. Agreg&oacute; que m&aacute;s all&aacute; de la norma procesal resulta una verdad de perogrullo que si una empresa de transporte se ve impedida de hacer uso de una de sus unidades ello le provoca un perjuicio econ&oacute;mico indiscutible.</p>
  <p>La sentenciante para as&iacute; resolver explic&oacute; que el &uacute;nico instrumento que hab&iacute;a tra&iacute;do el actor para probar el rubro es una certificaci&oacute;n contable que no fue reconocida por su otorgante pese a ser impugnada por la contraparte, sin que la actora utilizara los remedios procesales para que el auto de admisi&oacute;n de prueba proveyera su citaci&oacute;n.</p>
  <p>Sin embargo y pese a que el argumento principal de la actora no resulta apoyado por la norma procesal que invoca, toda vez que se trata de instrumentos de terceros respecto de los cuales la contraria no tiene obligaci&oacute;n de expresar los fundamentos de la impugnaci&oacute;n que realice (art. 183 del C.P.C.), lo cierto es que se trata en el caso de un cami&oacute;n de transporte de mercader&iacute;as que es utilizado por una empresa que se dedica a ese fin.</p>
  <p>La misma cita de doctrina que utiliza la sentenciante implica que debe presumirse que un cami&oacute;n Scania no es utilizado para el uso particular de la persona de su due&ntilde;o y su familia, sino entenderse que la misma naturaleza utilitaria del automotor lleva por lo regular a presumir fundadamente su destino productivo y la consiguiente explotaci&oacute;n rentable que con &eacute;l desarrollaba la v&iacute;ctima. (Zavala de Gonz&aacute;lez , Resarcimiento de da&ntilde;os, Tomo I, Da&ntilde;os a los automotores, Hammurabi, 2003 pags. 147 y sigs.).</p>
  <p>Siendo ello as&iacute; y estando probado que se trata de un automotor de carga, utilizado por una empresa de flete, poco importa que la certificaci&oacute;n del contador est&eacute; o no reconocida puesto que una vez probado o presumido el da&ntilde;o sin prueba en contrario, resulta una obligaci&oacute;n judicial fijar prudencialmente el monto del resarcimiento (art. 90 inc. 7 del CPC).</p>
  <p>De todos modos debo aclarar que no coincido con la interpretaci&oacute;n que el apelante hace sobre el art. 183 del C.P.C. ni sobre el supuesto reconocimiento ficto de la certificaci&oacute;n contable.</p>
  <p>Pero a&uacute;n cuando se considerase por alguna circunstancia que dicho instrumento estuviera reconocido, no ser&iacute;a de mucha utilidad para encontrar un valor cercano al que la empresa damnificada dej&oacute; de percibir durante el tiempo que estuvo privada del uso del cami&oacute;n, ya que los per&iacute;odos empleados tanto para los ingresos cuanto para los gastos no son homog&eacute;neos, y algunos no tienen fecha (combustibles, por ejemplo) lo que hace imposible saber c&oacute;mo el contador lleg&oacute; a la cifra final.</p>
  <p>Es verdad que debe considerarse un mes como tiempo de privaci&oacute;n de uso (y del lucro) del cami&oacute;n Scania ya que pese a lo informado por el perito la actora limit&oacute; a ese tiempo su reclamo.</p>
  <p>En virtud de lo expuesto precedentemente s&oacute;lo tomar&eacute; como pauta los ingresos por flete que ha se&ntilde;alado el contador disminuyendo hasta llegar a la ganancia neta, excepto por el seguro y el salario que no pueden verse interrumpidos.</p>
  <p>Estimo en consecuencia razonable establecer como p&eacute;rdida por lucro cesante la suma de $ 30.000 la que se calcula a la fecha del hecho debiendo adicionarse los intereses a la tasa activa del Banco de la Naci&oacute;n hasta la fecha del efectivo pago.</p>
  <p>Voto en consecuencia por el rechazo del recurso de la aseguradora y la admisi&oacute;n del recurso de la actora. </p>
  <p>Sobre la primera cuesti&oacute;n voto entonces por la afirmativa en lo que hace a la atribuci&oacute;n de responsabilidad y por la negativa en lo que hace al rechazo del rubro lucro cesante por privaci&oacute;n de uso. </p>
  <p>Sobre la primera cuesti&oacute;n los Dres. M&aacute;rquez Lamen&aacute; y Colotto adhieren al voto que antecede.</p>
  <p>SOBRE LA SEGUNDA CUESTION LA DRA MASTRASCUSA DIJO:</p>
  <p>VI. Las costas de Alzada deben ser impuestas a la aseguradora por lo que su recurso no prospera y a los demandados por lo que prospera el recurso de la actora.</p>
  <p>As&iacute; voto.</p>
  <p>Sobre la misma cuesti&oacute;n los Dres. M&aacute;rquez Lamen&aacute; y Colotto adhieren al voto que antecede.</p>
  <p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
  <p>SENTENCIA:</p>
  <p>Y VISTOS:</p>
  <p>El acuerdo que antecede, el Tribunal</p>
  <p>RESUELVE:</p>
  <p>I. Desestimar el recurso de apelaci&oacute;n articulado por la de Liderar Compa&ntilde;&iacute;a de Seguros Generales S.A, y hacer lugar al recurso de la parte actora. En consecuencia suprimir los dispositivos II y VI y modificar los dispositivos I, IV y V de la sentencia venida en revisi&oacute;n los que quedan redactados del siguiente modo:</p>
  <p>" I- Hacer lugar parcialmente a la demanda interpuesta por DON LUIS S.R.L. en contra de MAT&Iacute;AS ANDR&Eacute;S VIDAL y de CARLOS MART&Iacute;N y en consecuencia condenar en forma solidaria a los demandados y a la citada en garant&iacute;a LIDERAR COMPA&Ntilde;&Iacute;A GENERAL DE SEGUROS S.A. -qui&eacute;n responder&aacute; dentro de los l&iacute;mites de cobertura pactados en la p&oacute;liza que glosa a fs. 46/66- para que en el plazo de DIEZ D&Iacute;AS de quedar firme y ejecutoriada la presente sentencia, paguen a la parte actora la suma de Pesos CUATROCIENTOS SETENTA Y NUEVE MIL SEISCIENTOS TREINTA Y DOS con 46/100 ctvos. ($ 479.632,46), con m&aacute;s los intereses moratorios los que se deben liquidar desde la fecha del evento da&ntilde;oso y hasta el efectivo pago a la tasa activa cartera general nominal anual vencida a treinta d&iacute;as del Banco de la Naci&oacute;n Argentina (T.N.A.)."</p>
  <p>"IV- Imponer las costas a los demandados y citada en garant&iacute;a"</p>
  <p>V- Regular los honorarios correspondientes a los Doctores JAVIER MART&Iacute;NEZ, EDUARDO ANTINORI, CLAUDIO TEJADA y ARMANDO JIM&Eacute;NEZ, por la labor profesional desarrollada en autos en las sumas de $ respectivamente, sin perjuicio de los honorarios complementarios que oportunamente se regularan, m&aacute;s I.V.A. respecto de los profesionales que acrediten su condici&oacute;n de responsables inscriptos ante la A.F.I.P. (arts. 2, 3, 11 y 31 de la Ley 3641)".</p>
  <p>II. Imponer las costas del recurso interpuesto por la actora a la a los demandados</p>
  <p>III. Imponer las costas del recurso deducido por la aseguradora a la recurrente.</p>
  <p>IV. Regular los honorarios de los Dres. Eduardo Antinori, Javier Mart&iacute;nez, Armando Jimenez y Claudio Tejada por su labor en el re-curso de la actora en las sumas de $ y por su labor en el recurso de la aseguradora en las sumas de $ respectivamente y sin perjuicio de las regulaciones complementarias que puedan corresponder (arts. 2, 3, 4, 15 y 31 LA).</p>
  <p>Notif&iacute;quese y bajen.</p>
  <p>Dra. Graciela Mastrascusa - Dr. Sebasti&aacute;n M&aacute;rquez Lamen&aacute; - Dr. Gustavo Colotto.</p>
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
