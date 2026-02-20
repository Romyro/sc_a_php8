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
<title>R. L.</title>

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
#sumarios p, #texto p, #sumarios > h3:nth-child(1){font-size:15px;}


@media (max-width: 700px) {
	body{margin:5px 3px; padding:0 3px; }
	#top{text-align:center; padding:5px;}    
	#pie{padding:2px; }
}

#texto.datos p, #sumarios > h3:nth-child(1){text-indent:0px; line-height:150%; padding:10px 15px; }
#texto.datos p.sintab{text-indent:0; }


</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">R., L. vs. Garc&iacute;a, Lucas y otro s. Da&ntilde;os y perjuicios</div>
	<div class="fecha">04/07/2018</div>
	<div class="tribunal">Primera C&aacute;mara en lo Civil de  Mendoza</div>
		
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
			<p><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - Cita: RC J 5135/18</p>	
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		
<div id="sumarios" class="datos">
	<h3>Sumario de la sentencia</h3>
	<p><span class="azul">Prioridad de paso. Cruce de avenidas y rutas. - Responsabilidad civil por accidentes de tr&aacute;nsito.</span>
	Se atribuye a los accionados -conductor y titular registral del veh&iacute;culo- el 30 % de responsabilidad en el accidente de tr&aacute;nsito protagonizado, toda vez que el comportamiento antirreglamentario y culposo que asumi&oacute; el conductor que ten&iacute;a la prioridad de paso, cual fue ingresar a la encrucijada superando el doble de la velocidad reglamentaria (inc. e, art. 69, Ley 6082 de Mendoza), constituy&oacute; en este caso una conducta apta para producir, en parte, el hecho lesivo (art. 48, Ley 6082 de Mendoza). En contraposici&oacute;n, el resultado nocivo tambi&eacute;n es imputable a la actora, incluso en mayor medida, porque no respet&oacute; la prioridad del rodado que circulaba por la mano derecha ni adopt&oacute; las medidas de prevenci&oacute;n m&iacute;nimas que le exig&iacute;a adoptar el hecho de circular a bordo de una motocicleta. </p>
</div>
		

		
<div id="texto" class="datos">
	<p><b>Texto completo de la sentencia</b><br>&nbsp;</p>
	<p>En la Ciudad de Mendoza, a cuatro d&iacute;as del mes de julio de dos mil dieciocho, reunidas en la Sala de Acuerdo las Juezas de C&aacute;mara Silvina Miquel y Marina Isuani -no as&iacute; Alejandra Orbelli, por encontrarse en uso de licencia- trajeron a deliberar para resolver en definitiva los autos N&ordm; 253.660/53.826, caratulados: "R., L. C/ GARC&Iacute;A, LUCAS Y OTS. P/ D. Y P.", originarios del Primer Tribunal de Gesti&oacute;n Judicial Asociada Civil de la Primera Circunscripci&oacute;n Judicial de Mendoza, venidos a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto por la actora a fs. 487, contra la sentencia de fs. 482/486</p>
<p>Practicado el sorteo de ley, queda establecido el siguiente orden de estudio: Miquel, Isuani, Orbelli.</p>
<p>En cumplimiento de lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 141 del C.P.C., se plantean las siguientes cuestiones a resolver.</p>
<p>Primera cuesti&oacute;n: &iquest;Es justa la sentencia apelada?</p>
<p>Segunda cuesti&oacute;n: costas.</p>
<p>Sobre la primera cuesti&oacute;n propuesta la Sra. Jueza de C&aacute;mara Silvina Miquel dijo:</p>
<p>I.- En primera instancia se rechaz&oacute; la demanda incoada por L. Ester R. en contra de Lucas Exequiel Garc&iacute;a, Graciela Ester Banco y la citada en garant&iacute;a Segurcoop Coop. de Seguros Ltda. Se impuso costas y se regul&oacute; honorarios.</p>
<p>Para resolver de tal modo, la magistrada de grado desestim&oacute;, en primer lugar, la defensa de prescripci&oacute;n incoada por la parte demandada. Luego, consider&oacute; que el accidente que se ventila en autos aconteci&oacute; el 02/01/2.012, aproximadamente a las 15:30 hs, en la intersecci&oacute;n de calles Ceballos y Cadetes Argentinos, de Guaymall&eacute;n, Mendoza. Tambi&eacute;n dio por sentado que del mismo fueron part&iacute;cipes la actora y el demandado Lucas E. Garc&iacute;a. Efectuadas dichas apreciaciones, analiz&oacute; la prueba rendida y de la misma extrajo que, tal como qued&oacute; establecida la mec&aacute;nica del accidente, el mismo se produjo por exclusiva responsabilidad de la actora. </p>
<p>Fund&oacute; su conclusi&oacute;n en los siguientes argumentos: 1) La actora debi&oacute; detener el paso para cederlo al autom&oacute;vil que aparec&iacute;a por su derecha y emprender el cruce de la encrucijada una vez que tuviera el paso expedito; 2) El hecho de que la demandante haya iniciado el cruce con anterioridad no la libera de esa obligaci&oacute;n; 3) Si el testigo Tornello pudo ver la camioneta que circulaba por calle Cadetes Argentinos, tambi&eacute;n pudo la accionante tener la precauci&oacute;n de cerciorarse que no viniera ning&uacute;n veh&iacute;culo; 2) Si el conductor de la camioneta se percat&oacute; de la presencia de la motocicleta, igualmente pudo haber previsto esta circunstancia la actora; 4) la soluci&oacute;n no var&iacute;a por la conclusi&oacute;n del perito respecto de que el rodado conducido por el demandado fue embistente; 5) La velocidad estimada por el experto no importa una velocidad tal que permita atribuir al demandado la causa del accidente; 6) No surgen probadas huellas de frenada de la motocicleta, y s&iacute; de la VW Saveiro, lo cual permite inferir que, quien ten&iacute;a dominio del rodado, era el demandado y no la actora, que realiz&oacute; el cruce sin detenerse, y ni siquiera accion&oacute; los frenos para evitar el impacto.</p>
<p>II.- A fs. 500/505 la actora expresa agravios, solicitando que se revoque la sentencia dictada en primera instancia. Manifiesta que en el fallo se interpretaron los hechos y el derecho err&oacute;neamente y en forma aislada. Cuestiona especialmente la valoraci&oacute;n de la pericia mec&aacute;nica y objeta la afirmaci&oacute;n de la juzgadora que expresa que, seg&uacute;n el perito, el conductor de la camioneta observ&oacute; la presencia de la motocicleta y aplic&oacute; los frenos. Aduce que esta conclusi&oacute;n es err&oacute;nea y deriva de no haber interpretado la pericia de manera integral con el resto de las pruebas rendidas. Destaca que, tanto en el croquis de fs. 2 del expediente penal -que seg&uacute;n expresa posee mayor valor cient&iacute;fico- como en el de fs. 192 de los presentes, se observa que el conductor de la camioneta no fren&oacute; antes de embestir a la motocicleta, lo cual -dice- evidencia que no se percat&oacute; de la moto, sino hasta atropellarla, momento en el cual aplic&oacute; los frenos. Alega, adem&aacute;s, que la juzgadora no relacion&oacute; el hecho en s&iacute;, o la pericia mec&aacute;nica, con las pruebas testimoniales. Indica que el Sr. Fern&aacute;ndez, testigo presencial del hecho (fs. 127), con su declaraci&oacute;n demostr&oacute; que el conductor de la camioneta no observ&oacute; a la motociclista. </p>
<p>En segundo lugar, se agravia porque la Jueza de grado interpret&oacute; en forma aislada la normativa en juego, sin tener en cuenta todos los art&iacute;culos de la Ley 6082. Asevera que el demandado, con su accionar, incumpli&oacute; las normas contenidas en los arts. 48, inc. b), 50, 68 y 69 inc. e) de la ley de tr&aacute;nsito. Afirma que las faltas cometidas por el conductor de la Saveiro est&aacute;n dentro del cap&iacute;tulo de faltas grav&iacute;simas art. 85 de la ley referida, que remite al art. 57. Alega, adem&aacute;s, que su parte ha probado en forma fehaciente que cumpli&oacute; con la normativa, al detenerse en la encrucijada, mirar a ambos lados y pasar a la velocidad reglamentaria, con las mismas declaraciones de los testigos presenciales del hecho. Refiere que, cuando se le pregunt&oacute; al testigo Fern&aacute;ndez, para que dijera si vio a la moto aminorar o detenerse al llegar a la intersecci&oacute;n de Cadetes Argentinos, respondi&oacute; que, cuando vio pasar a la moto, como que fren&oacute; y mir&oacute; y despu&eacute;s pas&oacute;, mientras que, cuando se le pregunt&oacute; al testigo Tornello, para que dijera si sab&iacute;a si la Sra. R. aminor&oacute; o fren&oacute; antes de llegar a Cadetes Argentinos, respondi&oacute; que no se acordaba, que &eacute;l la vio cruzar despacito, a una velocidad de 20 kil&oacute;metros. Cita jurisprudencia.</p>
<p>Esgrime tambi&eacute;n el quejoso que la Jueza de la instancia anterior trajo a colaci&oacute;n doctrina que luego no aplic&oacute;, relativa a que, el criterio para interpretar la concurrencia y la acreditaci&oacute;n de las eximentes debe ser restrictivo, y por ende, la prueba liberatoria, tiene que ser fehaciente e indubitable. </p>
<p>Finalmente, plantea que no surge del caso la existencia de culpa compartida, sino exclusiva por parte del conductor de la camioneta, quien no logr&oacute; acreditar ning&uacute;n eximente de responsabilidad.</p>
<p>III.- A fs. 508/510 la citada en garant&iacute;a contesta la expresi&oacute;n de agravios, solicitando el rechazo de la apelaci&oacute;n interpuesta por las razones que expone y a las que remito en m&eacute;rito a la brevedad.</p>
<p>IV.- La soluci&oacute;n.</p>
<p>IV. a. Responsabilidad emergente del hecho nocivo.</p>
<p>Recientemente este Cuerpo resolvi&oacute; un caso que guarda estricta analog&iacute;a con el presente. Por tal raz&oacute;n y en la medida de lo pertinente, reproducir&eacute; en autos los argumentos que vert&iacute; en el voto que dio lugar a aquel acuerdo (CC1, 26/06/2018, autos N&ordm; 117.691/53.728, caratulados "Aguilar, &Aacute;ngel c/ Fabi&aacute;n D&iacute;az y ots. p/ d. y p.").</p>
<p>En el precedente sent&eacute; que en casos de estas caracter&iacute;sticas rige la regla establecida en el art. 1.113, segundo p&aacute;rrafo, segundo ap. del C&oacute;digo Civil (art&iacute;culo 7, C&oacute;digo Civil y Comercial de la Naci&oacute;n). Sujeta a ese criterio, acept&eacute; que la presunci&oacute;n de responsabilidad que emana del texto de fondo es susceptible de ser destruida por el sindicado como responsable- total o parcialmente- mediante la justificaci&oacute;n, por su parte, de alguna de las eximentes que el propio art&iacute;culo 1.113 citado menciona, a las que la doctrina agrega el caso fortuito ajeno a la cosa (PIZARRO, Ram&oacute;n D., comentario al art. 1.113 del c&oacute;digo civil en C&oacute;digo Civil y normas complementarias, Dir. Bueres- Coord. Highton, Hammurabi, Bs. As., 1.999, T. 3 A, p&aacute;gs. 585 y ss.; TRIGO REPRESAS, F&eacute;lix, La noci&oacute;n de las "eximentes" y su vigencia en el derecho argentino. Eximentes y causas de justificaci&oacute;n. Los presupuestos y las eximentes en "Revista de Derecho de Da&ntilde;os- Eximentes de responsabilidad- I", Rubinzal Culzoni, Santa Fe, 2.006, p&aacute;g.50; KEMELMAJER DE CARLUCCI, A., comentario al art. 1.111 del C&oacute;digo Civil en C&oacute;digo Civil y leyes complementarias, Dir. Belluscio- Coord. Zannoni, Astrea, Bs. As., 1.984, T. V, p&aacute;gs. 390 y ss.).</p>
<p>En aquella ocasi&oacute;n- como ocurre en el presente- la accionada hab&iacute;a invocado como eximente la "culpa" de la v&iacute;ctima. Por ello, record&eacute; en mi pronunciamiento la posici&oacute;n que he sentado acerca de este punto y dije que: "Con respecto a la eximente en s&iacute; misma, participo de la opini&oacute;n que en materia de accidentes de tr&aacute;nsito sostiene que la "culpa"- en sentido impropio- o "hecho" de la v&iacute;cti-ma, s&oacute;lo libera totalmente de responsabilidad al demandado, cuando la conducta del damnificado constituye la causa adecuada y exclusiva del perjuicio. Por el contrario, para que opere la liberaci&oacute;n parcial, basta con que ese comportamiento obre como causa concurrente del da&ntilde;o (PITA, Enrique M&aacute;ximo, El hecho de la v&iacute;ctima como eximente parcial de responsabilidad (La llamada "culpa concurrente"), "Revista de Derecho de Da&ntilde;os- La Culpa- II", Rubinzal- Culzoni, Santa Fe, 2.009, p&aacute;g.263/65)". </p>
<p>Profundizando en estos aspectos, record&eacute; que la doctrina y jurisprudencia que comparto tambi&eacute;n sostienen que, trat&aacute;ndose de una responsabilidad objetiva, "...hay que tener en cuenta que contamos con leyes que rigen la circulaci&oacute;n y que establecen presunciones de culpabilidad frente a los infractores; el juzgador se encuentra, muchas veces, frente a un doble juego de presunciones: la que deriva de la ley civil...y otra que surge de la ley de circulaci&oacute;n...por lo que esta &uacute;ltima debe ser tenida especialmente en miras para apreciar la causal liberatoria de culpa de la v&iacute;ctima prevista por el art. 1113 del C&oacute;d. Civil" (KEMELMAJER DE CARLUCCI, A., comentario al art. 1.113 del c&oacute;d. civ., C&oacute;digo Civil y leyes complementarias, cit. T. V, p&aacute;g. 487)". </p>
<p>Todos estos conceptos son de aplicaci&oacute;n en el caso. Tambi&eacute;n lo son otros que, como derivaci&oacute;n de los primeros, se vinculan con la interpretaci&oacute;n que merece la regla prevista en el art&iacute;culo 50 inc. b) de la Ley de Tr&aacute;nsito.</p>
<p>Sobre el particular, en el fallo inicialmente mencionado sostuve que: "por principio, la prioridad de quien circula por la mano derecha s&oacute;lo cede en los supuestos de excepci&oacute;n que la propia ley consagra y ante circunstancias graves, debidamente comprobadas, como son el exceso de velocidad o maniobras bruscas atribuibles al conductor que goza de la misma (v&eacute;ase, entre otros, 3/11/2011, autos N&ordm; 181.006/43.507, caratulados: "Cruz, Daniel Gustavo y ots. c/ S&aacute;nchez Panelo, Jorge Eduardo y ots. p/ da&ntilde;os y perjuicios", doctrina y jp. all&iacute; cit.)".</p>
<p>En cuanto a c&oacute;mo juega la presunci&oacute;n que emana de la condici&oacute;n de embistente con la prioridad de paso que tiene quien ingresa a la intersecci&oacute;n por la mano situada a la derecha, expuse que, esa calidad, s&oacute;lo puede ser tomada como un dato relativo, porque la prioridad f&iacute;sica no puede prevalecer sobre la prioridad legal. En abono, mencion&eacute; la jurisprudencia que sostiene que: "trat&aacute;ndose de automotores en movimiento ser&iacute;a f&aacute;cil invertir el papel de embistiente por el de embestido por el simple recurso de hacer un viraje por delante de quien ten&iacute;a primac&iacute;a en el cruce de la bocacalle" (SCJMza., causa Mart&iacute;nez Jorge c/ Verdaguer Correas, Carlos...", en Revista del Foro de Cuyo, T.6, 1992, p&aacute;g. 623).</p>
<p>En el mismo fallo al que vengo aludiendo trat&eacute; la cuesti&oacute;n relativa a c&oacute;mo debe valorarse, en cada caso concreto, el exceso de velocidad de quien cuenta con la prioridad. Expuse que este Cuerpo ha seguido en la materia al M&aacute;ximo tribunal provincial y ha resuelto que la prioridad de paso no dispensa al sujeto por ella beneficiado de sus propias omisiones, "ni deroga los deberes generales de la conducci&oacute;n, como es el de reducir la velocidad en los cruces, proceder con el m&aacute;ximo de atenci&oacute;n y prudencia y conservar el dominio de su veh&iacute;culo". Reforc&eacute; estas ideas recordando que: "...la velocidad excesiva puede funcionar como una causal eximitoria siempre que quien reclama la liberaci&oacute;n pruebe, de modo certero, la infracci&oacute;n que le atribuye al conductor que gozaba de la prioridad". Dije asimismo que: "este tipo de determinaci&oacute;n debe sustentarse, b&aacute;sicamente, en la labor de los peritos, aunque tambi&eacute;n se ha aceptado que el aporte pericial es irrelevante cuando existe una suma de elementos confiables e incontrastables que permiten confirmar que, quien contaba con la prioridad, no conduc&iacute;a de modo reglamentario y prudente previo al impacto".</p>
<p>Finalmente, en el pronunciamiento que traigo a colaci&oacute;n expuse la posici&oacute;n que ha sostenido esta C&aacute;mara en cuanto a que: "... la correcta interpretaci&oacute;n de la ley de tr&aacute;nsito en materia de choques en las encrucijadas, veda inquirir acerca de cu&aacute;l de los veh&iacute;culos ingres&oacute; primero al cruce, porque lo usual es que la diferencia entre ambos sea despreciable, menor al segundo y fundamentalmente, porque lo que la ley reprocha a quien circula por la izquierda es, justamente, haber ingresado primero en lugar de ceder el paso al rodado que es atisbado desde la derecha".</p>
<p>Los lineamientos hasta aqu&iacute; desarrollados me permiten llegado este momento definir la suerte de la pretensi&oacute;n contenida en la pieza inicial y del recurso en trato. Explicar&eacute;, en lo sucesivo, el porqu&eacute; de mi afirmaci&oacute;n.</p>
<p>El accidente que se estudia tuvo lugar en la intersecci&oacute;n de calles Ceballos y Cadetes Argentinos, en el departamento de Guaymall&eacute;n, en horario diurno. Se trata en ambos casos de calles que cuentan con doble sentido de circulaci&oacute;n vehicular, son asfaltadas y poseen hacia sus costados acequias y veredas. No existe en el sitio carteler&iacute;a que merezca ser considerada para modificar el sentido de esta decisi&oacute;n.</p>
<p>En cuanto a los hechos controversiales, la apelante se apoya en las testimoniales rendidas en la causa, porque considera que ellas avalan su posici&oacute;n. A mi juicio, sin embargo, esas declaraciones deben ser juzgadas con criterio estricto, desde el momento mismo en que se constata que ninguno de los testigos citados aparece mencionado en las actuaciones penales (CC1, 19/04/2013, autos N&ordm; 112.406/44.400, caratulados: "Calabria, Antonio Rodolfo c/ Vera, Carlos Carmelo y ots. p/ d y p"; 22/04/2013 autos n&deg; 146.370/43.472, caratulados "Battistella, Mar&iacute;a Beatriz c/ Castellino Calabrese, Miguel &Aacute;ngel y Royal p/ D. y P.", y su acumulado n&ordm;...", entre otros).</p>
<p>Aclarado lo anterior aprecio que el Sr. Jos&eacute; Luis Tornello declar&oacute; que vio el accidente cuando ven&iacute;a caminando desde el carril Ponce hacia el Este; que en esas condiciones divis&oacute; una motito que ven&iacute;a de Sur a Norte y un bulto blanco, que era una camionetita Saveiro que embisti&oacute; a la moto en la parte trasera, "cuando ya hab&iacute;a pasado casi toda la calle..." (fs. 125 vta.). El testigo dijo, adem&aacute;s, que &eacute;l vio cruzar a la moto "despacito"- aclarando que debe haber ido a 20 km/h- y tambi&eacute;n observ&oacute; que la camioneta ven&iacute;a "fuerte"- a unos 60 o 70 km- y no dej&oacute; "rayada". El declarante no pudo dar noticia, sin embargo, del lugar en el que se ubicaron los da&ntilde;os que sufri&oacute; la moto y tampoco pudo aseverar si la Saveiro ven&iacute;a o no por la derecha (aunque manifest&oacute; que la camioneta se desplazaba de Este a Oeste y la motito de Sur a Norte). La testimonial, como podr&aacute; apreciarse, no es confiable en cuanto a que el testigo, verdaderamente, apreci&oacute; con sus sentidos el momento mismo de la colisi&oacute;n. Mi convicci&oacute;n se fortalece cuando verifico que, tanto en lo relativo a las partes de los veh&iacute;culos que entraron en colisi&oacute;n, como en cuanto a la afirmaci&oacute;n acerca de la inexistencia de "rayada", los dichos del declarante se ven contrarrestados por las constancias obrantes en el expediente venido A. E. V.</p>
<p>Tambi&eacute;n el Sr. Fern&aacute;ndez brind&oacute; una declaraci&oacute;n dubitativa, en algunos aspectos autocontradictoria e, incluso, incompatible con instrumental y con los dichos del restante testigo. Por empezar, expres&oacute; el nombrado que, a su criterio, la camioneta ven&iacute;a r&aacute;pido, porque el sinti&oacute; la frenada mientras el veh&iacute;culo cruzaba la calle. En el curso de su relato, adem&aacute;s, dio a entender el testigo que &eacute;l vio a la moto cuando ya estaba pasando Cadetes Argentinos y despu&eacute;s no la vio m&aacute;s y escuch&oacute; el golpe. M&aacute;s adelante, sin embargo, dio a entender que divis&oacute; al veh&iacute;culo menor cuando se deten&iacute;a en la encrucijada y su conductor mir&oacute;, para despu&eacute;s pasar. Esto &uacute;ltimo plantea a mi juicio una autocontradicci&oacute;n o incoherencia con lo que m&aacute;s adelante tambi&eacute;n aport&oacute; la misma persona, cuando manifest&oacute; que la moto aminor&oacute; la marcha y "ven&iacute;a frenando". Es decir, o la moto fren&oacute; antes de ingresar a la intersecci&oacute;n, o ven&iacute;a frenando, o sigui&oacute; de largo hasta que fue embestida, nada de esto surge de manera clara y categ&oacute;rica de la declaraci&oacute;n que vengo analizando. La versi&oacute;n, de su lado, se contrapone con la que brind&oacute; el testigo Tornello, que nunca dijo que la moto hubiera frenado al arribar a la intersecci&oacute;n. Visualizo, asimismo, otras imprecisiones e incongruencias que se desprenden del cotejo de este testimonio con otros datos confiables existentes en autos. Esto ocurre, por ejemplo, con respecto al horario en que, seg&uacute;n el declarante, el accidente se produjo. En efecto, dijo Fern&aacute;ndez que &eacute;l deduc&iacute;a que la colisi&oacute;n se habr&iacute;a producido a la hora del mediod&iacute;a, porque su se&ntilde;ora se iba para su casa a preparar la comida; sin embargo, es un hecho no controversial que el suceso tuvo lugar pasadas las 15 horas.</p>
<p>En definitiva y en el mejor de los casos, todo indica que la persona en &uacute;ltimo t&eacute;rmino nombrada, que dijo tener una verduler&iacute;a en las cercan&iacute;as del lugar en el que ocurri&oacute; el suceso - Cadetes Argentinos y Ceballos (esquina suroeste)- no vio el accidente, sino que s&oacute;lo tuvo noticia de su producci&oacute;n cuando escuch&oacute; los ruidos producidos por la colisi&oacute;n. Ratifica la convicci&oacute;n que deslizo el hecho que, al ser interrogado el Sr. Fern&aacute;ndez acerca del lugar de la calzada adonde el impacto se produjo, asever&oacute; que, seg&uacute;n su deducci&oacute;n, ello ocurri&oacute; en la parte derecha de Cadetes Argentinos, en funci&oacute;n del sentido de la direcci&oacute;n que portaba el rodado mayor. Tengo para m&iacute;, en suma, que deducir una realidad no es lo mismo que conocerla, por haber pasado la misma por los propios sentidos de la persona que la pone de manifiesto. </p>
<p>Frente a este panorama, la b&uacute;squeda de datos certeros que permitan reconstruir el accidente comienza por el informe de Polic&iacute;a Cient&iacute;fica obrante en el expediente venido A.E.V. De all&iacute; surge que el veh&iacute;culo VW Saveiro, que comandaba el Sr. Garc&iacute;a, circulaba de Este a Oeste, por calle Cadetes Argentinos, ocupando el carril Norte de esta arteria. La motocicleta Zanella 70cc, conducida por la actora, transitaba de Sur a Norte, por calle Ceballos, ocupando el eje central de esta arteria. La colisi&oacute;n tuvo lugar cuando el VW impact&oacute; con su sector frontal izquierdo al sector lateral derecho de la motocicleta, sobre los cuadrantes Noreste y Noroeste de la intersecci&oacute;n de Cadetes Argentinos y Ceballos. En particular, surge de este informe que en el terreno quedaron indicios de huella de frenado de 7 mts. de longitud, ubicadas en el cuadrante Noreste y Noroeste de la intersecci&oacute;n; tambi&eacute;n se observ&oacute; signos de arrastre y una abrasi&oacute;n met&aacute;lica de 4,5 mts., con la misma localizaci&oacute;n, y restos de pintura blanca en el cuadrante Noreste. M&aacute;s adelante se explic&oacute; que la huella de frenado y los restos de pintura pertenecen a la camioneta, mientras que los signos de arrastre y las abrasiones met&aacute;licas se corresponden con el desplazamiento del veh&iacute;culo menor.</p>
<p>La misma convicci&oacute;n arroja el dictamen que realiz&oacute; el perito ingeniero mec&aacute;nico. El experto precis&oacute;, sobre la base de la instrumental y evidencias arrimadas a la causa, que el autom&oacute;vil dominio RAH-993, al realizar el cruce de calle Ceballos desde calle Cadetes Argentinos, impact&oacute; a la motocicleta en la zona central de la encrucijada, sobre el eje divisorio de los cuadrantes Sureste y Noreste de la intersecci&oacute;n. Agreg&oacute; que, cuando el conductor de la camioneta observ&oacute; la presencia del motociclo que conduc&iacute;a la actora, aplic&oacute; los frenos- inicio de huellas de frenadas en el eje divisorio del cuadrante Sureste y Noreste- sin lograr evitar el impacto y posterior arrastre del rodado menor. A su turno, estableci&oacute; el auxiliar que la velocidad del veh&iacute;culo VW era de 46,21 km/h al momento del impacto; que la motocicleta ingres&oacute; primero a la intersecci&oacute;n y que el autom&oacute;vil arrib&oacute; a la encrucijada por la mano situada a la derecha.</p>
<p>La pericia fue observada y su autor contest&oacute; las observaciones. En primer lugar, corrigi&oacute; el error de orientaci&oacute;n del sentido de marcha que la impugnante, con raz&oacute;n, puso de manifiesto. En segundo lugar, ratific&oacute; que no le fue posible estimar la velocidad de la motocicleta por ausencia de evidencias. Por &uacute;ltimo, confirm&oacute; lo que hab&iacute;a expuesto inicialmente con respecto al ingreso de la motocicleta al cruce de manera previa a que lo hiciera la VW Saveiro; aun as&iacute;, reconoci&oacute; que sus conclusiones se basaron en lo que &eacute;l estim&oacute; era la hip&oacute;tesis m&aacute;s factible, en funci&oacute;n de la zona en que ambos veh&iacute;culos contactaron y de lo que indican las huellas de frenada del automotor (en el sentido que su conductor vio a la motocicleta antes de ingresar &eacute;l mismo al cruce).</p>
<p>Estos dos &uacute;ltimos elementos de juicio -constancias del A. E. V. y pericial- que considero confiables, arrojan sin margen de dudas que el conductor del rodado mayor, que ven&iacute;a circulando por la mano situada a la derecha, ingres&oacute; a la encrucijada superando el doble de la velocidad reglamentaria (art&iacute;culo 69 inc. e) de la Ley de Tr&aacute;nsito). Es evidente, por ende, que ese exceso de velocidad comprobado implic&oacute; una merma en el control, por aqu&eacute;l, de su conducido. Prueba de ello es que, quien comandaba el rodado mayor, no fren&oacute; sino hasta que pr&aacute;cticamente embisti&oacute; a la moto que hab&iacute;a visto, previamente, ingresar en la intersecci&oacute;n. Recalco en tal sentido, por si fuera necesario, que tanto la pericial como la instrumental marcan la iniciaci&oacute;n, casi en simult&aacute;neo, de la huella de frenada y la de arrastre que dej&oacute;, en la calzada, la moto embestida. Por tanto y con ajuste a la jurisprudencia ya citada, confirmo que el comportamiento antirreglamentario y culposo que asumi&oacute; el conductor que ten&iacute;a la prioridad de paso, constituy&oacute; en este caso una conducta apta para producir, en parte, el hecho lesivo (art. 48 Ley 6082). </p>
<p>Acepto, en contraposici&oacute;n, que el resultado nocivo tambi&eacute;n es imputable a la actora, incluso en mayor medida que a la demandada, porque la primera no respet&oacute; la prioridad del rodado que circulaba por la mano derecha ni adopt&oacute; las medidas de prevenci&oacute;n m&iacute;nimas que le exig&iacute;a adoptar el hecho de circular a bordo de una motocicleta (PARELLADA, Carlos, Colisi&oacute;n entre automotor y ciclista. Automotor y carros. Automotor y animales. Automotor y camiones. Automotor y trenes. Accidentes de tr&aacute;nsito en los que participan veh&iacute;culos de distinta dimensi&oacute;n, en Revista de Derecho de Da&ntilde;os- Accidentes de Tr&aacute;nsito- II, Rubinzal Culzoni, Santa Fe, 1.998, p&aacute;gs.127/28). Frente a estas circunstancias y siguiendo la l&iacute;nea trazada en los precedentes, juzgo que, si el ingreso de la motociclista a la intersecci&oacute;n no se hubiera concretado en las condiciones en que ello ocurri&oacute;, es altamente probable que, al menos, se hubieran visto, para ella, mitigados los efectos nocivos de la colisi&oacute;n.</p>
<p>En suma, propugno que se revoque parcialmente el fallo de grado y se decida la atribuci&oacute;n causal, a cargo de los accionados -conductor y titular registral- en un porcentaje del treinta por ciento (30 %), imput&aacute;ndose en lo restante, a la actora, la producci&oacute;n del hecho lesivo (art. 1.111 C&oacute;digo Civil). A tono lo anterior, finalmente, la condena deber&aacute; alcanzar, tambi&eacute;n de manera concurrente, aunque en la medida del seguro, a la citada en garant&iacute;a (art. 118 Ley de Seguros).</p>
<p>IV. b. Los da&ntilde;os.</p>
<p>IV. b. 1. Incapacidad.</p>
<p>Remito una vez m&aacute;s en este cap&iacute;tulo al precedente al que reiteradamente he aludido en estas consideraciones. Lo hago para dejar fijados, con apoyo en la doctrina y jurisprudencia all&iacute; citados, cu&aacute;les son los extremos que deben concurrir para la procedencia de este rubro y los lineamientos que rigen para su justipreciaci&oacute;n. Sobre tales bases, dejo establecido desde un primer momento que, a mi juicio, est&aacute;n probadas las lesiones que sufri&oacute; la actora como consecuencia de la colisi&oacute;n que protagoniz&oacute; y tambi&eacute;n lo est&aacute; la incapacidad que ha quedado en ella, por esa raz&oacute;n. Luego, resulta tambi&eacute;n para m&iacute; innegable el impacto que esa minusval&iacute;a le acarrea y la acarrear&aacute; hacia el futuro a la v&iacute;ctima, en orden a la realizaci&oacute;n de las actividades propias de su vida diaria, incluida la laboral.</p>
<p>Propongo, por ende, que se despache favorablemente el rubro, de conformidad con los fundamentos te&oacute;rico- jur&iacute;dicos a los que he remitido y otros sobre los que en adelante ampliar&eacute;. </p>
<p>Del acta policial resulta que el m&eacute;dico de la ambulancia que efectu&oacute; a la motociclista los primeros auxilios diagnostic&oacute; que ella sufri&oacute; politraumatismos. En la misma ocasi&oacute;n se procedi&oacute; a ordenar el traslado de la accidentada al Hospital Central. Seg&uacute;n la Epicrisis obrante a fojas 29 del mismo expediente venido A. E. V., la Sra. R. ingres&oacute; al nombrado nosocomio en la fecha del ac-cidente y permaneci&oacute; all&iacute; internada por 25 d&iacute;as, por raz&oacute;n de los politraumatismos que padeci&oacute;. Ellos consistieron en fractura expuesta de tibia y peron&eacute; derechos y fractura cerrada de platillo tibial iz-quierdo y llevaron a que la paciente fuera doblemente sometida a intervenci&oacute;n quir&uacute;rgica.</p>
<p>En orden a determinar la existencia de la minusval&iacute;a y su magnitud cuentan, adem&aacute;s de esa instrumental y la recabada a trav&eacute;s de la medida previa realizada en el Hospital Central, el aporte que ofrece el informe m&eacute;dico de fojas 17/18. A lo anterior aduno, por considerarlo pertinente, lo que resulta de las dos periciales m&eacute;dicas incorporadas a la causa.</p>
<p>El perito m&eacute;dico traumat&oacute;logo inform&oacute; que la examinada padece, por raz&oacute;n del accidente, secuelas de diversas (cervicalgia, disbasia, acortamiento de miembro inferior izquierdo de 2,5 cm. y limitaci&oacute;n funcional de tobillo derecho). Por todo ello, estim&oacute; un porcentaje de incapacidad del orden del 43,30 %, con car&aacute;cter permanente, fundado en los baremos que cit&oacute;. </p>
<p>Ambas partes observaron el dictamen aludido y, aunque las respuestas del galeno fueron en general ratificatorias o complementarias de su dictamen inicial, resulta que, en particular, el experto dej&oacute; establecido en la segunda oportunidad que la incapacidad alcanza al 37,16 %. Para pronunciarse de tal modo, el m&eacute;dico se hizo eco de la observaci&oacute;n deducida por la aseguradora a fojas 435 vta., en t&eacute;rminos que no encuentro razones para contradecir.</p>
<p>En cuanto a la pericia del Dr. Ganum, verifico que este facultativo estim&oacute; una incapacidad del orden del 50 %, con car&aacute;cter tambi&eacute;n permanente, asociada a aquellas secuelas ya mencionadas y a otras circunstancias (p&eacute;rdida de piezas dentarias, s&iacute;ndrome cef&aacute;lico postraum&aacute;tico y estr&eacute;s postraum&aacute;tico). Tambi&eacute;n constato que todas las partes observaron este segundo informe y que, contrariamente a lo que ocurri&oacute; con el anterior, en este caso las respuestas del perito no cumplieron los recaudos m&iacute;nimos para ser consideradas satisfactorias. Acepto esa falencia, pero considero que ella no resta del todo eficacia a la labor que pondero, siendo que el diagn&oacute;stico que aport&oacute; el experto fue elaborado sobre la base del examen cl&iacute;nico practicado a la actora y arroj&oacute; resultados relativamente consonantes con el restante dictamen pericial m&eacute;dico, al menos en cuanto a los aspectos que conciernen a este rubro (no corresponde aqu&iacute; ponderar, por ejemplo, la minoraci&oacute;n ps&iacute;quica o bien las secuelas odontol&oacute;gicas de la accidentada sobre las que, excediendo su incumbencia, se pronunci&oacute; el Dr. Ganum).</p>
<p>Fuera de lo expuesto, merece ser considerado que, en su demanda, la actora reconoci&oacute; que antes del accidente llevaba a cabo trabajos de distinta &iacute;ndole, mediante relaciones informales. Tambi&eacute;n inform&oacute; la pretensora su edad- 37 a&ntilde;os- al momento del siniestro y estim&oacute; la reparaci&oacute;n pretendida sobre la base de f&oacute;rmulas. Siguiendo esa l&iacute;nea de pensamiento y el criterio que emplea normalmente este Cuerpo en casos del estilo, expondr&eacute; en adelante el resultado que, seg&uacute;n las pautas que considero justo aplicar, arrojan en lo concreto las f&oacute;rmulas, que, subrayo, s&oacute;lo merecen ser empleadas en la especie a t&iacute;tulo referencial.</p>
<p>En particular tengo en miras para efectuar el c&aacute;lculo formulario el porcentaje de incapacidad que contempl&oacute; la propia accionante en el momento de alegar y el Salario M&iacute;nimo, Vital y M&oacute;vil fijado por Resoluci&oacute;n 2/2010, a partir del 1&ordm; de enero de 2011, en PESOS UN MIL OCHOCIENTOS CUARENTA ($ 1840), para los trabajadores mensualizados que cumpl&iacute;an, a esa fecha, la Jornada legal completa de trabajo. El c&aacute;lculo as&iacute; efectuado arroja los siguientes resultados:</p>
<p>C&aacute;lculo seg&uacute;n Vuoto:</p>
<p>Resultados:</p>
<p>Vn: 0.19563014</p>
<p>a: 8888.672</p>
<p>n: 28</p>
<p>i: 6 %</p>
<p>C (capital): $ 119.163,00</p>
<p>Sintaxis de las f&oacute;rmulas empleadas</p>
<p>C=a*(1-Vn)*1/i</p>
<p>donde:</p>
<p>Vn = 1/(1+i)n</p>
<p>a = salario mensual x 13 x porcentaje de incapacidad</p>
<p>n = 65 - edad del accidentado</p>
<p>i = 6 % = 0,06</p>
<p>C&aacute;lculo seg&uacute;n M&eacute;ndez:</p>
<p>Resultados:</p>
<p>Vn: 0.22528543</p>
<p>a: 14414.062702703</p>
<p>n: 38</p>
<p>i: 4 %</p>
<p>C (capital): $ 279.169,61</p>
<p>Sintaxis de las f&oacute;rmulas empleadas</p>
<p>C=a*(1-Vn)*1/i</p>
<p>donde:</p>
<p>Vn = 1/(1+i)n</p>
<p>a = salario mensual x (60/edad del accidentado) x 13 x porcentaje de incapacidad</p>
<p>n = 75 - edad del accidentado</p>
<p>i = 4 % = 0,04</p>
<p>Insisto, de todos modos, en que las f&oacute;rmulas ofrecen valores s&oacute;lo referenciales para la justipreciaci&oacute;n del menoscabo y sus resultados deben ser conjugados con otras circunstancias que informa el expediente. En tal sentido pondero, adem&aacute;s de lo ya se&ntilde;alado, que la actora es una mujer separada, que vive en una casa propia y que al momento de practicarse la encuesta ambiental manifest&oacute; que se desempe&ntilde;aba en servicio dom&eacute;stico, percibiendo un haber mensual de pesos un mil quinientos ($ 1.500). Esto &uacute;ltimo evidencia que, pese a la incapacidad que padece, afortunadamente para ella la v&iacute;ctima ha logrado conseguir trabajo y ha continuado, aun con sus serias limitaciones, llevando adelante una vida relativamente normal.</p>
<p>Sobre las bases expuestas propongo que la reparaci&oacute;n se fije en lo concreto en la suma de pesos ciento noventa mil ($ 190.000), valuada a la fecha de la sentencia de primera instancia. Ese monto deber&aacute; ser reducido, teniendo en cuenta la atribuci&oacute;n causal anteriormente definida a cargo de la v&iacute;ctima.</p>
<p>IV. b. 2. Da&ntilde;o material.</p>
<p>Sin perjuicio de que comparto la tesis que sienta que, por regla, los denominados com&uacute;nmente "gastos terap&eacute;uticos" (v.g. honorarios m&eacute;dicos, gastos de traslados, pago de aparatos ortop&eacute;dicos y otros del estilo, etc.), cuando han sido efectuados por la v&iacute;ctima no requieren ser fehacientemente probados, tambi&eacute;n reconozco que, contrariamente a lo que por lo general acontece, sobre este particular aspecto existe en autos prueba confiable, que justifica que la actora efectu&oacute; las erogaciones por las que reclama y que ellas fueron, por cierto, pertinentes y necesarias. El monto de la reparaci&oacute;n pretendida resulta de las facturas obrante a fojas 21/22 que quedaron reconocidas en la causa. En este contexto, y dentro de los l&iacute;mites de la demanda, juzgo razonable despachar en este caso la condena por la suma de pesos siete mil ($ 7.000) reclamada, sujeta a la reducci&oacute;n que corresponde efectuar, por las razones ya explicadas (art. 1086 y c.c., C&oacute;digo Civil).</p>
<p>V. b. 3. Da&ntilde;o moral.</p>
<p>Coincido con quienes consideran que la indemnizaci&oacute;n debe tender en este rubro a dar consuelo o satisfacci&oacute;n a la v&iacute;ctima, por la privaci&oacute;n o disminuci&oacute;n que ella ha sufrido respecto de bienes tales como la paz, la tranquilidad del esp&iacute;ritu, la libertad individual, la integridad f&iacute;sica o el honor. Me hago cargo, adem&aacute;s, de que la reparaci&oacute;n debe estar ordenada a asegurar la obtenci&oacute;n de gratificaciones sustitutivas de los bienes perdidos y debe mirar no s&oacute;lo hacia el pasado, sino que tambi&eacute;n debe prever cu&aacute;l ser&aacute; la incidencia que el menoscabo podr&aacute; razonablemente acarrear hacia el porvenir para la persona damnificada.</p>
<p>A la luz de estos conceptos valoro que, por su propia espectacularidad, el accidente, en s&iacute; mismo, constituye en el caso una fuente de sufrimiento. Tambi&eacute;n ocurre lo propio con las circunstancias que se tuvieron lugar a partir de su producci&oacute;n. Las cirug&iacute;as que la actora debi&oacute; atravesar, el extenso per&iacute;odo por el que estuvo internada y todas las dem&aacute;s circunstancias vinculadas con su recuperaci&oacute;n, son datos que deben pesar a la hora de cuantificar este rubro. Pongo en valor, adem&aacute;s, que la incapacidad que el hecho da&ntilde;oso ha dejado en la actora es significativa y obviamente ha tenido y tendr&aacute;, para ella, onda repercusi&oacute;n en la faz extrapatrimonial. La p&eacute;rdida de piezas dentarias, las cicatrices antiest&eacute;ticas y, en definitiva, el panorama que describi&oacute; la perito Marisa Vidal son datos que, conjugados con los restantes y, en particular, con la situaci&oacute;n personal y socioecon&oacute;mica de la v&iacute;ctima que informa estos autos, me persuaden de fijar la reparaci&oacute;n en la suma de pesos ciento ochenta mil ($ 180.000). Ese capital lo estimo a la fecha de la sentencia de grado y deber&aacute; ser reducido, de conformidad con la atribuci&oacute;n causal ya establecida a cargo de la damnificada.</p>
<p>V. Conclusi&oacute;n.</p>
<p>Si mi opini&oacute;n es compartida, corresponder&aacute; en la alzada revocar parcialmente la sentencia en crisis y determinar que la demanda prospera, de modo concurrente, en contra de los sindicados como responsables y la aseguradora citada- en este caso, en la medida del seguro- por un total de pesos ciento trece mil cien ($ 113.100).</p>
<p>La demanda se rechaza por la suma de pesos doscientos sesenta y tres mil novecientos ($ 263.900), correspondientes a la atribuci&oacute;n causal establecida a cargo de la accionante (70 %).</p>
<p>En cuanto a los rubros incapacidad y da&ntilde;o moral, el capital de condena cargar&aacute; los intereses que correspondan, calculados desde la fecha del accidente hasta la del dictado del fallo de grado, conforme lo establece la Ley 4087. Desde all&iacute; y en adelante, los accesorios se calcular&aacute;n con sujeci&oacute;n a lo establecido por el art&iacute;culo 768 inc. d) del CCCN, teniendo en cuenta los tramos temporales comprendidos, lo dispuesto por el plenario "Lencinas" (SCJMza.) y la Ley 9041 (CC1, 23/02/2018, autos Nro. 52.542, "Finochetto, Mar&iacute;a Florencia c/ Municipalidad de Guaymall&eacute;n p/ D. Y P."). Con respecto al restante rubro, los intereses se aplicar&aacute;n, a la tasa activa que corresponda, seg&uacute;n el per&iacute;odo comprendido, desde que el pago se hizo y hasta la efectiva cancelaci&oacute;n.</p>
<p>As&iacute; voto.</p>
<p>La Jueza de C&aacute;mara Marina Isuani adhiere, por sus fundamentos, al voto que antecede.</p>
<p>Sobre la segunda cuesti&oacute;n propuesta la Sra. Jueza de C&aacute;mara Silvina Miquel dijo:</p>
<p>Las costas de ambas instancias son a cargo de la actora y la demandada, en la medida de sus respectivos vencimientos (art. 36 CPC y CPCCT).</p>
<p>As&iacute; voto.</p>
<p>La Jueza de C&aacute;mara Marina Isuani adhiere, por sus fundamentos, al voto que antecede.</p>
<p>Con lo que se dio por concluido el presente acuerdo dict&aacute;ndose sentencia, la que en su parte resolutiva dice as&iacute;:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS: lo que resulta del acuerdo precedente, el Tribunal </p>
<p>RESUELVE:</p>
<p>1. Hacer lugar parcialmente al recurso de apelaci&oacute;n interpuesto por la parte actora y, por ende, revocar en su medida el pronunciamiento de fojas 482/86, que queda redactado de la siguiente manera:</p>
<p>"I. Desestimar la defensa de prescripci&oacute;n opuesta por el demandado, por los fundamentos vertidos en los considerandos.</p>
<p>II.-Estimar parcialmente la demanda planteada en autos por la Sra. L. Ester R. y, por ende, condenar de manera concurrente a Lucas Exequiel Garc&iacute;a, Graciela Ester Banco y la citada en garant&iacute;a Segurcoop Coop. De Seguros Ltda., a pagar a la primera la suma de pesos ciento trece mil cien ($ 113.100), con m&aacute;s sus intereses correspondientes, calculados, en cuanto a los rubros incapacidad y da&ntilde;o moral, desde la fecha del accidente y hasta el d&iacute;a 05 de diciembre de 2017, conforme lo establece la Ley 4087; desde all&iacute; y en adelante, hasta el efectivo pago, conforme lo establecido por el art&iacute;culo 768 inc. d) del CCCN, teniendo en cuenta los tramos temporales comprendidos, lo dispuesto por el plenario "Lencinas" (SCJMza.) y la Ley 9041. Con respecto al rubro "da&ntilde;o material", los intereses se aplicar&aacute;n a la tasa activa que corresponda, seg&uacute;n el per&iacute;odo comprendido, desde que el pago se hizo y hasta la efectiva cancelaci&oacute;n.</p>
<p>Rechazar la demanda por la suma de pesos doscientos sesenta y tres mil novecientos ($ 263.900), conforme la atribuci&oacute;n causal establecida a cargo de la accionante.</p>
<p>III.- Imponer las costas a cargo de ambas partes, en la medida de sus respectivos vencimientos.</p>
<p>IV.- Regular los honorarios profesionales correspondientes a los abogados OCTAVIO PUPPETTO, YAMIL HIADAD, WALTHER RUB&Eacute;N APORTA, MAYRA PUPPETTO, MAR&Iacute;A FLORENCIA BECERRA y GUSTAVO A. GALDEANO, en las sumas respectivas de pesos, por lo que prospera la demanda, conforme su efectiva labor en autos, a la fecha, y sin perjuicio de los complementos que correspondan, m&aacute;s I.V.A en caso de corresponder (arts.2, 3, 11,31 y cc. LA).</p>
<p>V. Regular los honorarios profesionales correspondientes a los abogados OCTAVIO PUPPETTO, YAMIL HIADAD, WALTHER RUB&Eacute;N APORTA, MAYRA PUPPETTO, MAR&Iacute;A FLORENCIA BECERRA y GUSTAVO A. GALDEANO, en las sumas respectivas de pesos, por lo que se rechaza la demanda, conforme su efectiva labor en autos, a la fecha, y sin perjuicio de los complementos que correspondan, m&aacute;s I.V.A en caso de corresponder (arts.2, 3, 11,31 y cc. LA). </p>
<p>VI. Regular los honorarios profesionales correspondientes a los peritos Ing. Mec&aacute;nico JORGE A. DI CATALDO, M&eacute;dico Traumat&oacute;logo PABLO STERN, Psic&oacute;loga MARISA VIDAL y m&eacute;dico JORGE A. GANUN, en la suma de pesos para cada uno, conforme el m&eacute;rito de su labor desplegada en autos, sin perjuicio de los intereses que puedan corresponder, e I.V.A en caso que corresponda."</p>
<p>II. Regular los honorarios profesionales de segunda instancia, de los abogados MAYRA PUPPETTO, OCTAVIO PUPPETTO, JOS&Eacute; A. VERGARA LUQUE y MAR&Iacute;A FLORENCIA BECERRA, en las sumas respectivas de pesos por lo que prospera el recurso de apelaci&oacute;n (art. 15, Ley 3641)</p>
<p>III. Regular los honorarios profesionales de segunda instancia, de los abogados JOS&Eacute; A. VERGARA LUQUE, MAR&Iacute;A FLORENCIA BECERRA, MAYRA PUPPETTO y OCTAVIO PUPPETTO, en las sumas respectivas de pesos por lo que no prospera el recurso de apelaci&oacute;n (art. 15, Ley 3641)</p>
<p>NOTIF&Iacute;QUESE. BAJEN.</p>
<p>Dra. Silvina Miquel - Dra. Marina Isuani</p>
<p>Se deja constancia que la presente resoluci&oacute;n es firmada por dos magistradas atento a encontrarse de licencia la Dra. Alejandra Orbelli (ART. 88 Ap. III del C.P.C., Ley 3800).</p>
<p>&nbsp;</p>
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
