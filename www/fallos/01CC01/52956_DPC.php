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
<title>D. P. C.</title>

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
	<div class="expediente">D. P., C. Y OTRO VS. MU&Ntilde;OZ, GABRIEL Y OTRO S. DA&Ntilde;OS Y PERJUICIOS</div>
	<div class="fecha">23/08/2018</div>
	<div class="tribunal">PRIMERA C&Aacute;MARA EN LO CIVIL -  Mendoza </div>
		
	<div id="ediOrigen">	
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 5782/18</span></p>	
			<div class="sumarios">
				<h4>Responsabilidad civil derivada del transporte ben&eacute;volo - Aceptaci&oacute;n de riesgo - Culpa de la v&iacute;ctima</h4>
				<p>En lo que ata&ntilde;e a la producci&oacute;n del accidente, la quejosa invoca que el infortunado occiso asumi&oacute; el riesgo de ser transportado, sin casco, por un motociclista que circulaba a velocidad excesiva y con un veh&iacute;culo modificado. Ninguna de estas imputaciones puede obrar, en lo concreto, como causal liberatoria ni tener, en definitiva, andamiaje; ante todo, no es posible inferir ninguna aceptaci&oacute;n de riesgo y, en todo caso, es factible aseverar que el peligro que corri&oacute; la persona transportada eman&oacute;, entre otras circunstancias, de una conducta antirreglamentaria y culposa que asumi&oacute; quien lo transportaba, sin contar, para ello, con el consentimiento de la v&iacute;ctima. Y no lleva mejor suerte el planteo que atribuye culpa al transportado, con base en la omisi&oacute;n de cumplimiento de la norma que establece la obligatoriedad del uso del casco protector (inc. g, art. 49, Ley 6082 de Mendoza). Este tipo de circunstancias solamente refleja una antijuridicidad formal, que no implica &quot;...que esa infracci&oacute;n guarde relaci&oacute;n adecuada de causalidad con el accidente, aunque s&iacute; puede tenerla respecto de los da&ntilde;os padecidos por la v&iacute;ctima&quot;. As&iacute; pues, es inviable la eximici&oacute;n de responsabilidad de los demandados, en cuanto a la producci&oacute;n del hecho nocivo, con sustento en la alegada &quot;culpa de la v&iacute;ctima&quot;.</p>
				<h4>Responsabilidad civil derivada del transporte ben&eacute;volo </h4>
				<p>En los casos de transporte ben&eacute;volo, para que la aceptaci&oacute;n de un riesgo por parte de la v&iacute;ctima tenga entidad aminorante de la responsabilidad de los demandados, es menester, entre otros extremos, que aqu&eacute;l configure un peligro extraordinario, m&aacute;s all&aacute; del riesgo com&uacute;n que importa el empleo de una cosa riesgosa y que el sometimiento a la actividad anormalmente peligrosa haya sido voluntaria o deliberada, es decir, que el da&ntilde;ado tiene que haber admitido libremente compartir el uso de la cosa peligrosa y por lo tanto, el riesgo inherente a ella.</p>
		  </div>
			
			
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		

		

		
<div id="texto" class="datos">
	<p>En la Ciudad de Mendoza, a veintitr&eacute;s d&iacute;as del mes de agosto de dos mil dieciocho, reunidas en la Sala de Acuerdo las Juezas de C&aacute;mara Silvina Miquel, Marina Isuani y Alejandra Orbelli trajeron a deliberar para resolver en definitiva los autos N&ordm; 115.548/52.956, caratulados "D. P., C. Y OTS. C/ MU&Ntilde;OZ, GABRIEL Y OTS. P/ D. Y P.", originarios del Duod&eacute;cimo Juzgado Civil de la Primera Circunscripci&oacute;n Judicial de Mendoza, venidos a esta instancia en virtud de los recursos de apelaci&oacute;n interpuestos por los demandados Hugo Mu&ntilde;oz y Gabriel Mu&ntilde;oz, por el demandado Jorge Quiroga y por el abogado Juan Manuel Fern&aacute;ndez Caetano, por sus honorarios, todos en contra de la sentencia de fs. 428/441.</p>
<p>Practicado el sorteo de ley, queda establecido el siguiente orden de estudio: Miquel, Isuani, Orbelli.</p>
<p>En cumplimiento de lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 141 del C.P.C., se plantean las siguientes cuestiones a resolver.</p>
<p>Primera cuesti&oacute;n: &iquest;Es justa la sentencia apelada? En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>Segunda cuesti&oacute;n: costas.</p>
<p>Sobre la primera cuesti&oacute;n propuesta la Sra. Jueza de C&aacute;mara Silvina Miquel dijo:</p>
<p>I.- En primera instancia se hizo lugar parcialmente a la pretensi&oacute;n incoada por los actores y, en consecuencia, se conden&oacute; al demandado Jorge Quiroga a abonar al Sr. C. D. P. la suma de pesos trescientos ochenta y tres mil noventa con 74/100 ($ 383.090,74); a la Sra. Martha Iris L. la suma de pesos cuatrocientos diez mil ochocientos treinta y siete con 90/100 ($ 410.837,90) y al Sr. Jorge D. P., la suma de pesos cinco mil seiscientos noventa y tres con 38/100 ($ 5.693,38). Adem&aacute;s, se conden&oacute; a los demandados Hugo Mu&ntilde;oz y Gabriel E. Mu&ntilde;oz a abonar al Sr. C. D. P. la suma de pesos ciento sesenta y cuatro mil ciento ochenta y uno con 74/100 ($ 164.181,74); a la Sra. Martha Iris L. la suma de pesos con ciento setenta y seis mil setenta y tres con 38/100 ($176.073,38), y al Sr. Jorge D. P. la suma de pesos dos mil cuatrocientos cuarenta con 02/100 ($ 2.440,02), con m&aacute;s intereses. Se rechaz&oacute; la demanda respecto de la demandada Mariela Cecilia Quiroga. Se impuso costas y se regul&oacute; honorarios.</p>
<p>El se&ntilde;or Juez de grado tuvo presente que en la demanda se relat&oacute; que el d&iacute;a 19/04/05, aproximadamente a las 23.30 hs., el Sr. Gabriel Alejandro D. P.- hijo y hermano, respectivamente, de los actores- circulaba como tercero transportado en el motoveh&iacute;culo marca Honda, conducido por Jorge Quiroga, por calle Sarmiento de Maip&uacute;, con direcci&oacute;n al Este; que al llegar a la intersecci&oacute;n con calle Huidobro, la moto impact&oacute; con el automotor marca Renault 12, de propiedad de Hugo Ram&oacute;n Mu&ntilde;oz, que era conducido por su hijo, Gabriel E. Mu&ntilde;oz; que, como consecuencia del impacto, falleci&oacute; Gabriel D. P..</p>
<p>Destac&oacute; que, con respecto de Jorge Quiroga, se est&aacute; en presencia de un transporte ben&eacute;volo, al que se aplican las reglas de la responsabilidad extracontractual (art. 1.109 C.C.). En cuanto al v&iacute;nculo jur&iacute;dico existente entre la v&iacute;ctima y los demandados Hugo E. Mu&ntilde;oz (titular registral del automotor), y Gabriel E. Mu&ntilde;oz (conductor), aclar&oacute; que se trata de una colisi&oacute;n rec&iacute;proca de automotores a la que se aplica el art&iacute;culo 1113- 2a. parte- 2o. p&aacute;rrafo del C&oacute;digo Civil.</p>
<p>Seguidamente consider&oacute; la pericia mec&aacute;nica, que determin&oacute; que la velocidad de la moto Honda (fs. 241/244) era por dem&aacute;s excesiva, para zona urbana. Entendi&oacute;, empero, que trat&aacute;ndose de un giro a la izquierda, el conductor del autom&oacute;vil Renault debi&oacute; tambi&eacute;n observar atentamente hacia atr&aacute;s y sus costados a los efectos de extremar cuidados y, eventualmente, frenar antes de iniciar la maniobra.</p>
<p>Analiz&oacute; la defensa opuesta por Hugo E. Mu&ntilde;oz y Gabriel E. Mu&ntilde;oz- omisi&oacute;n de uso de casco protector por la v&iacute;ctima- y manifest&oacute; que esa omisi&oacute;n puede resultar una concausa que determina o agrava determinados rubros (v.gr. la incapacidad o el da&ntilde;o moral), en la medida en que la negligencia sea tambi&eacute;n imputable a la v&iacute;ctima. Advirti&oacute;, adem&aacute;s, que la cuesti&oacute;n supone tambi&eacute;n la necesidad de producir prueba pericial que corrobore, por ejemplo, si la muerte se produjo precisamente por el golpe en la cabeza, y, en este &uacute;ltimo caso, si podr&iacute;a haberse evitado con el uso del casco. Remarc&oacute; que nada de esto se acredit&oacute; en este caso, por lo cual rechaz&oacute; la defensa.</p>
<p>Como conclusi&oacute;n, determin&oacute; que la actora logr&oacute; probar la culpa de los codemandados Hugo E. Mu&ntilde;oz, Gabriel E. Mu&ntilde;oz y Jorge Quiroga, pero con incidencia parcial; a&ntilde;adi&oacute; que los codemandados Hugo E. Mu&ntilde;oz, Gabriel E. Mu&ntilde;oz demostraron la culpa de Jorge Quiroga con una incidencia tambi&eacute;n parcial y que, &eacute;ste &uacute;ltimo, acredit&oacute; la culpa de los primeros en los mismos t&eacute;rminos, pero no la de la v&iacute;ctima. Expuso que, la incidencia de la culpa concurrente debe estimarse en 70 % para el codemandado Jorge Quiroga (conductor Moto Honda) y 30% para los codemandados Hugo E. Mu&ntilde;oz, Gabriel E. Mu&ntilde;oz (titular registral y conductor, respectivamente, del automotor Renault 12).</p>
<p>Luego, examin&oacute; la procedencia y cuant&iacute;a de los rubros indemnizatorios reclamados, y de los intereses correspondientes a los mismos, conforme el siguiente detalle:</p>
<p>1) Co-Actor C&eacute;sar D. P.: a) P&eacute;rdida de Chance, $ 80.000,00; b) Da&ntilde;o Moral, $ 256.688,00; c) Asistencia Psicol&oacute;gica y Psiqui&aacute;trica, $ 5.166,00; d) Gastos funerarios, $ 5.600,00.</p>
<p>Sub-Total $ 347.454,00. Intereses de la Ley 4087, $ 199.818,48. Total $ 547.272,48.</p>
<p>2) Co-Actora: a) Perdida de Chance, $ 100.000,00; b) Da&ntilde;o Moral, $ 256.688,0; c) Asistencia Psicol&oacute;gica y Psiqui&aacute;trica, $ 10.332,00; d) Gastos funerarios, $ 5.600,00.</p>
<p>Sub-Total $ 372.620,00. Intereses de la Ley 4087, $ 214.291,28. Total $ 586.911,28.</p>
<p>3) Co-Actor Jorge D. P.: a) Asistencia Psicol&oacute;gica y Psiqui&aacute;trica $ 5.166,00, Intereses de la Ley 4087, $ 2.967,40.</p>
<p>Total $ 8.133,40.</p>
<p>Especific&oacute; que la incidencia del 70% de la culpa a cargo del conductor de la moto deriva en un monto de $ 383.090,74 al Co-Actor C&eacute;sar D. P.; de $ 410.837,90 al Co-Actora Martha I. L., y de $ 5.693,38 al Co-Actor Jorge D. P.; mientras que, el 30 % de culpa a cargo de Hugo E. Mu&ntilde;oz, Gabriel E. Mu&ntilde;oz, deriva en un monto de $ 164.181,74 a C&eacute;sar D. P.; $ 176.073,38 a Martha I. L. y $ 2440.02 a Jorge D. P..</p>
<p>II.- A fs. 467/473 se presenta la abogada Lourdes Boglioli, por los apelantes de fs. 445, y expresa agravios, solicitando que se revoque la sentencia dictada en primera instancia.</p>
<p>En primer lugar, objeta la valoraci&oacute;n de la eximente que se hizo en la sentencia apelada. Entiende que existi&oacute; culpa de la v&iacute;ctima, al consentir ser transportado a una velocidad excesiva, sin usar los elementos de seguridad que las legislaciones nacionales y provinciales obligan a utilizar en funci&oacute;n de la seguridad y prevenci&oacute;n de da&ntilde;os en el tr&aacute;nsito, agravado por el hecho de que pudo haberse bajado del rodado, sin quedar abandonado a su suerte, en una zona urbana. Cuestiona, en concreto, el tratamiento realizado por el Juez acerca del uso de casco protector. Dice que no tuvo en cuenta las lesiones sufridas por la v&iacute;ctima, y, en especial, la necropsia practicada sobre el cad&aacute;ver. Plantea, por &uacute;ltimo, que, si bien es cierto que la falta de uso del casco no fue la causa del accidente en s&iacute;, es causa de las lesiones padecidas por la v&iacute;ctima y permite presumir su culpa; a&ntilde;ade que el no uso del casco desencaden&oacute; la muerte del transportado, por traumatismo enc&eacute;falo craneano.</p>
<p>En segundo lugar, aduce que existen elementos de prueba suficientes para demostrar que la culpa de Jorge Quiroga fue total. Manifiesta que el Juez de primera instancia da por ciertos dichos del demandado que no han sido probados. Se refiere a cuando dijo: "...Conduc&iacute;a la moto en forma precauciona/y perfectamente reglamentaria...inicio la acci&oacute;n de sobrepaso del Renault 12, en forma reglamentaria, previo advertirle al veh&iacute;culo de adelante mediante el destallo de luz...". Explica que la conducci&oacute;n precaucional y reglamentaria fue desvirtuada en autos, donde se demostr&oacute; el exceso de velocidad, la falta de licencia de conducir, la inexistencia de seguro contratado, la falta de uso de casco, que el adelantamiento se hizo en zona no permitida (Ley de Tr&aacute;nsito arts. 69, art 56 inc c y art 51, inc B), en zona pr&oacute;xima a una bocacalle (Huidobro) y sin advertir el conductor su presencia y adelantamiento.</p>
<p>Apunta que, luego, el accionado relata: "...estoy circulando ya por el carril contrario, del sentido de circulaci&oacute;n Este-Oeste, y me encuentro terminando de pasar al Renault 12, observo que hace un giro hacia su izquierda para tomar calle Huidobro. Se me viene encima...con la parte delantera izquierda del veh&iacute;culo, pega en el pedal&iacute;n trasero derecho de la moto (el del acompa&ntilde;ante de la moto)...". Advierte que el Sr. Quiroga reconoce que realiz&oacute; una maniobra no permitida por la legislaci&oacute;n vial, sin tener en cuenta que, por el tipo de rodado que conduc&iacute;a, deber&iacute;a haber extremado las precauciones y las respetar velocidades m&aacute;ximas. Agrega que, ese pedal&iacute;n (constatado por la Polic&iacute;a Cient&iacute;fica en autos P-62.932, fs 30), fue puesto por el mismo due&ntilde;o de la moto, no viene de f&aacute;brica por razones de seguridad, porque ese tipo de motos tipo cross son para ser utilizados por una sola persona, y no son motos de calle.</p>
<p>Cuestiona que la conclusi&oacute;n que estableci&oacute; que, si bien velocidad de la moto informada por el perito era excesiva para una zona urbana, ello no conculca totalmente el acaecimiento del da&ntilde;o, en orden a la conducta seguida por el conductor del Renault -giro a la izquierda-. Indica que, cuando el demandado expone: "...Mu&ntilde;oz gira sin advertir la maniobra, sin se&ntilde;alizarlo de ninguna forma y sin reducir en forma paulatina la velocidad de circulaci&oacute;n...", est&aacute; diciendo que su mandante no advirti&oacute; la maniobra de la moto y que fue as&iacute; porque la misma fue sorpresiva, intempestiva e imposible de advertir, en raz&oacute;n de la velocidad que aquella llevaba. Esgrime que su conferente s&iacute; extrem&oacute; los cuidados. Agrega que, si bien es verdad que al relatar los hechos dijo que vio que de frente ven&iacute;a una camioneta, nunca dijo que no extremara los cuidados antes de doblar.</p>
<p>Refiere que su representado mencion&oacute; que "emprendi&oacute;" la marcha para girar y que, teniendo en cuenta el significado de la palabra dado por la Real Academia Espa&ntilde;ola, emprender significa acometer y comenzar una obra, un empe&ntilde;o, especialmente si encierran dificultad o peligro, implica dar principio a algo, en el caso de marras, a la marcha, que a su vez implica haber estado detenido. Arguye que dijo a fs. 87 que fue aminorando de a poco la velocidad, y que tales dichos no fueron valorados, en armon&iacute;a con la pericia mec&aacute;nica que dice que la inexistencia de huellas de neum&aacute;ticos del Renault 12 permite suponer giro sin derrape y que la velocidad normal de un giro en una bocacalle, a 90 grados, con anchos est&aacute;ndar de arterias, no supera los 30 hm/h.</p>
<p>Como conclusi&oacute;n, expresa que existi&oacute; culpa total de Jorge Quiroga, por los argumentos que expone. En primer lugar, porque iba conduciendo a una excesiva velocidad (85/90km/h), intentando sobrepasar al veh&iacute;culo de su parte, en un lugar donde ello no estaba permitido (encrucijada en zona urbana), en un rodado que incluso estaba modificado, con un tercero transportado sin casco, de noche y sin previo aviso, ni con una indicaci&oacute;n sonora o lum&iacute;nica para de alg&uacute;n modo ser advertido. En segundo lugar, porque al conducir una moto debi&oacute; extremar los cuidados, m&aacute;s a&uacute;n que al conducir un automotor. En tercer lugar, porque el "pedalin" agregado provoc&oacute; que la moto cambiara su trayectoria ante la colisi&oacute;n y que los ocupantes de la moto se desestabilizaran, se desprendieran de ella cuando esta cay&oacute;, y siguieran avanzando en la misma direcci&oacute;n, en parte proyectados y en parte arrastrando, hasta que finalmente el acompa&ntilde;ante del conductor, D. P., golpeara con su cabeza en el &aacute;rbol.</p>
<p>III.- A fs. 471/473, se presenta el apelante Jorge Quiroga y expresa agravios.</p>
<p>Entiende que result&oacute; probado en la causa que el accidente se produjo porque el automotor que circulaba por Carril Sarmiento hacia el Este realiz&oacute; un peligroso giro hacia la izquierda, para pretender tomar la circulaci&oacute;n de la calle Huidobro, de importancia secundaria. Invoca jurisprudencia y entiende que debe revocarse el fallo apelado y dictarse uno nuevo en el que se respeten los principios rectores a los que alude.</p>
<p>IV.- A fs. 481/482 la parte actora contesta las expresiones de agravios, solicitando el rechazo de las apelaciones interpuestas, por las razones que expone y a las que remito en m&eacute;rito a la brevedad. A fs. 490/491 el demandado Jorge Quiroga contesta el traslado de la expresi&oacute;n de agravios de los apelantes de fs. 445. A fs. 484 se notifica el traslado de la expresi&oacute;n de agravios del recurso de fs. 448 a los demandados Hugo Mu&ntilde;oz y Gabriel Mu&ntilde;oz, quienes no contestan.</p>
<p>A fs. 459/465 y 486 vta., se notifica a los interesados el decreto que llama autos para resolver el recurso de honorarios de fs. 443. El apelante no alega razones.</p>
<p>IV.- La soluci&oacute;n.</p>
<p>IV. a. Tratar&eacute; conjuntamente los recursos que han planteado los integrantes del consorcio pasivo. Mi decisi&oacute;n se justifica, porque ambas quejas giran en torno de cuestiones que se relacionan, estrictamente, con la mec&aacute;nica del accidente y su valoraci&oacute;n jur&iacute;dica. Sentado lo anterior, anticipo que propondr&eacute; la confirmaci&oacute;n del decisorio en crisis, con sustento en las razones que seguidamente desarrollar&eacute;, centrada en los aspectos puestos en tela de juicio. Estos son, b&aacute;sicamente, la existencia -o no- de culpa o hecho de la v&iacute;ctima como eximente y, dependiendo de lo que al respecto se resuelva, la determinaci&oacute;n relativa a la liberaci&oacute;n que respectivamente persiguen los sindicados como responsables, imputando, al copart&iacute;cipe, la autor&iacute;a del hecho lesivo.</p>
<p>En cuanto la "culpa" o "hecho de la v&iacute;ctima", la eximici&oacute;n total s&oacute;lo pudo tener cabida en estos obrados si los demandados hubieran logrado probar la causal liberatoria, de manera indubitable y con ajuste a los requisitos de rigor. Es que, la "culpa" -en sentido impropio- s&oacute;lo puede liberar totalmente de responsabilidad si quien la opone como eximente acredita que la conducta del damnificado constituye la causa adecuada y exclusiva del perjuicio y re&uacute;ne, adem&aacute;s, los caracteres propios del caso fortuito. Para que opere la liberaci&oacute;n parcial, por el contrario, bastar&aacute; con que se pruebe que ese comportamiento obr&oacute; como causa concurrente del da&ntilde;o (KEMELMAJER DE CARLUCCI, A., comentario al art&iacute;culo 1.111 C&oacute;digo Civil en C&oacute;digo Civil y normas complementarias, Astrea, Buenos Aires, 1984, Tomo V, p&aacute;ginas 390 y ss.).</p>
<p>En el caso, en lo que ata&ntilde;e a la producci&oacute;n, en s&iacute;, del accidente, la quejosa invoca que el infortunado occiso asumi&oacute; el riesgo de ser transportado, sin casco, por un motociclista que circulaba a velocidad excesiva y con un veh&iacute;culo modificado. Ninguna de estas imputaciones puede obrar, en lo concreto, como causal liberatoria ni tener, en definitiva, andamiaje.</p>
<p>Ante todo, considero que no es posible en estos obrados inferir ninguna aceptaci&oacute;n de riesgo. En todo caso, es factible aseverar que el peligro que corri&oacute; la persona transportada eman&oacute;, entre otras circunstancias, de una conducta antirreglamentaria y culposa que asumi&oacute; quien lo transportaba, sin contar, para ello, con el consentimiento de la v&iacute;ctima. La doctrina judicial apoya la tesitura que sostengo al establecer que: "En los casos de transporte ben&eacute;volo, para que la aceptaci&oacute;n de un riesgo por parte de la v&iacute;ctima tenga entidad aminorante de la responsabilidad de los demandados, es menester, entre otros extremos, que aqu&eacute;l configure un peligro extraordinario, m&aacute;s all&aacute; del riesgo com&uacute;n que importa el empleo de una cosa riesgosa y que el sometimiento a la actividad anormalmente peligrosa haya sido voluntaria o deliberada, es decir, que el da&ntilde;ado tiene que haber admitido libremente compartir el uso de la cosa peligrosa y por lo tanto, el riesgo inherente a ella (CC5, 04/06/2008, Expte.: 10496, "Rivero, Jes&uacute;s Nelson Jos&eacute; c/ Est&eacute;vez, Miguel Lorenzo p/ D. y P." LS032-404; en consonancia: CC3, 13/04/2007, autos N&ordm; 32186/30256, caratulados: "Gamarra, Eduardo Alejandro C/ Cubillos, Juan Carlos y Ots. p/ D y P").</p>
<p>No lleva mejor suerte el planteo que atribuye culpa al transportado, con base en la omisi&oacute;n de cumplimiento, por su parte, de la norma que establece la obligatoriedad del uso del casco protector para quienes circulan en moto (art. 49 inc. g), Ley 6082). La jurisprudencia ha sentado que este tipo de circunstancias solamente refleja una antijuridicidad formal, que no implica "...que esa infracci&oacute;n guarde relaci&oacute;n adecuada de causalidad con el accidente, aunque s&iacute; puede tenerla respecto de los da&ntilde;os padecidos por la v&iacute;ctima" (CC4, 05/06/18, Expte. Nro. 52975, "G&oacute;mez, Graciela c/ &Aacute;lvarez, Luis Alberto p/ D. y P. (accidentes de tr&aacute;nsito)", doctrina y jurisprudencia all&iacute; citadas; en igual sentido: CC3, 09/04/18, Expte. Nro.: 52630, "Zamarian, Janet Noelia c/ Viscaino Ca&ntilde;ete, Isabel Victoria y Ot. p/D y P").</p>
<p>En cuanto a los argumentos de la recurrente, relativos a las condiciones mismas de la motocicleta - "pedal&iacute;n"- conducida por el codemandado, tengo para m&iacute; que se trata de planteos novedosos que no merecen, en resguardo del principio de congruencia, ser analizados.</p>
<p>A modo de primera s&iacute;ntesis expongo entonces que, a mi juicio, es inviable la eximici&oacute;n de responsabilidad de los demandados, en cuanto a la producci&oacute;n del hecho nocivo, con sustento en la alegada "culpa de la v&iacute;ctima".</p>
<p>En un segundo plano analizar&eacute; la conducta asumida por el transportado y la vinculaci&oacute;n que ella pudo tener -o no- en cuanto al agravamiento del da&ntilde;o.</p>
<p>Tambi&eacute;n en este caso considero improcedente la queja. En efecto, siendo que la carga de la prueba de la existencia de la eximente de responsabilidad por falta de uso del casco protector corresponde a quien alega esa circunstancia, resulta acertada la decisi&oacute;n que, ante la inexistencia de respaldo, neg&oacute; que esa haya sido, en lo concreto, la causa o concausa del deceso del causante de los actores (CC4, 10/07/2015, Expte. Nro.: 50870, caratulado: "Acevedo, Y&eacute;sica Romina y Ots. c/ Municipalidad de Maip&uacute; p/ D. y P."). En realidad, coincido con la determinaci&oacute;n que hizo quien me precedi&oacute; en el juzgamiento en el sentido que, la conclusi&oacute;n que esgrime la demandada, para ser cre&iacute;ble, requer&iacute;a del soporte de prueba id&oacute;nea que no se ha producido en autos (art. 179 CPC).</p>
<p>Llega el momento de dirimir las objeciones que se formulan a la decisi&oacute;n que atribuy&oacute; a ambos integrantes del consorcio pasivo participaci&oacute;n causal en la producci&oacute;n del hecho da&ntilde;oso. </p>
<p>El punto de partida es claro: el giro a la izquierda ha sido y es considerado una maniobra altamente riesgosa por la jurisprudencia nacional y local. Por ello, se exige que el conductor que emprende un viraje de este tipo adopte todas las precauciones para evitar la producci&oacute;n de da&ntilde;o, teniendo en cuenta que, con su desplazamiento, invadir&aacute; la mano contraria de circulaci&oacute;n y entorpecer&aacute;, incluso, el tr&aacute;nsito de quienes conducen por su misma mano (CC1, LS 180-19 y LS 185-171 y jurisprudencia all&iacute; citada).</p>
<p>El problema se presenta en autos porque, ese giro, concurre con la maniobra de adelantamiento que, a alta velocidad, en zona pr&oacute;xima a una bocacalle, efectu&oacute; la motocicleta que transportaba al joven fallecido. Para dirimir la controversia que as&iacute; se plantea dejar&eacute; previamente establecidas dos cuestiones importantes.</p>
<p>En primer lugar, aclaro que la jurisprudencia que cita una de las recurrentes no habilita, sin m&aacute;s, su liberaci&oacute;n. Ello ocurre por cuanto, en los referidos casos, no se encontraba probada, como s&iacute; lo est&aacute; en autos, la velocidad excesiva que portaba quien termin&oacute; embistiendo, durante el sobrepaso, al veh&iacute;culo que giraba (CC1, 21/03/2014, autos N&deg; 824/50.346, caratulados: "Stefanich, Eliana Bel&eacute;n y Ots. c/ Altamirano N&uacute;&ntilde;ez, Elio Daniel p/ D. Y P."; 27/08/2013, autos N&ordm; 3.707/44.720, caratulados: "Cussi, Ver&oacute;nica Vanesa y ots. c/ Gordillo, Marcos Sergio p/ d y p" y 03/05/2017, autos N&ordm; 183.077/52.029, caratulados: "Godoy, Noelia Sabrina Y Ots. C/ Santander, Sergio Alberto y Ots. p/ D Y P"). Por lo dem&aacute;s no pierdo de vista que, contrariamente a lo que esgrime la apelante, en el orden local se ha establecido la causalidad concurrente cuando, enfrentado a un conductor que efect&uacute;a un giro antirreglamentario, aparece otro que lo embiste, en una maniobra de sobrepaso, a velocidad excesiva (SCJMza, 28/07/04, autos Nro. 78.787, "Acevedo...", LS 339-97).</p>
<p>En segundo lugar, se&ntilde;alo que el accidente no se produjo en una encrucijada, sino en una bocacalle (v&eacute;ase el Anexo I de la Ley 6082), por lo que, asumo, el motociclista que intentaba sobrepasar al autom&oacute;vil no infringi&oacute; lo establecido por el art&iacute;culo 51, inc. b) de la Ley 6082. As&iacute; lo ha resuelto este Cuerpo, al sentar que: "Las normas que disciplinan la prohibici&oacute;n de adelantamiento en las encrucijadas no son aplicables en las bocacalles, en tanto se trata simplemente de circulaci&oacute;n en carriles paralelos donde unos pueden pasar a los otros cuidando de no salirse del carril respectivo (CC1, 27/12/2011, "Guti&eacute;rrez, Rolando Alfredo c. Rey Segal David y otros p/ d y p", LS 181-52).</p>
<p>Aclaraciones mediante refrendo que, en autos, el conductor del rodado mayor efectu&oacute; un giro peligroso y antirreglamentario que contribuy&oacute;, sin dudas, a causar el hecho nocivo. Rigen a su respecto aquellos lineamientos ya mentados, relativos a la peligrosidad que en s&iacute; tiene la maniobra de giro a la izquierda. A lo visto aduno que no est&aacute; probado que el codemandado que gir&oacute; haya ajustado su conducta a lo dispuesto por los arts. 52 y 48 inc. b), de la Ley 6082. En todo caso, si su versi&oacute;n de los hechos pudiera ser cre&iacute;ble en tal sentido, bastar&iacute;a para refutarla con decir que no bastaba que &eacute;l accionara la luz de giro previo a realizar la maniobra, sino que tambi&eacute;n deb&iacute;a cerciorarse que ten&iacute;a allanado el camino para girar, sin riesgos para s&iacute; o para terceros. Esa afirmaci&oacute;n confronta con la realidad que en autos indica que, quien comandaba el autom&oacute;vil, no adopt&oacute; el m&iacute;nimo de precauciones necesarias que implicaban, b&aacute;sicamente, detener completamente su rodado para dejar pasar a la motocicleta que ven&iacute;a sobrepas&aacute;ndolo.</p>
<p>Lo hasta aqu&iacute; expuesto justifica la atribuci&oacute;n que el sentenciador de grado hizo a cargo del conductor y titular registral demandados. La falta de licencia de conducir que se le imputa al primero, por &uacute;ltimo, no tiene ninguna incidencia para incrementar su imputaci&oacute;n, desde que, como es sabido, en materia de accidentes de tr&aacute;nsito, para poder equiparar la infracci&oacute;n administrativa relativa a la falta de licencia de conducir al obrar culposo, es imprescindible demostrar de qu&eacute; manera dicha contravenci&oacute;n ha contribuido a la producci&oacute;n del hecho y eso, en autos, no est&aacute; demostrado (CC1, 25/11/2009, Expte.: 41171, "Espinoza Luis Miguel c/ Obras Sanitarias de Mendoza S.A. y Municipalidad de San Martin p/ D y P", LS 175-118).</p>
<p>Enfocando la mirada en el motociclista resulta que, efectivamente, en el marco de las circunstancias se&ntilde;aladas, se relativiza la presunci&oacute;n que, en su contra, resultar&iacute;a de su condici&oacute;n de embistente. As&iacute; lo ha resuelto en casos an&aacute;logos este Cuerpo, al establecer que: "No juega la presunci&oacute;n de culpabilidad del veh&iacute;culo embistente cuando la causa eficiente del da&ntilde;o es la maniobra imprudente del giro a la izquierda cumplida por el actor en la ruta sin constatar previamente que en el mismo sentido de marcha se acercaba un veh&iacute;culo al que deb&iacute;a dejar pasar antes de iniciar el giro. La presunci&oacute;n hominis de culpa del veh&iacute;culo embistente queda neutralizada por la presunci&oacute;n legal de culpabilidad prevista por la norma para el conductor que realiza el giro a la izquierda sin tomar las precauciones debidas" (CC1, 14/12/95, Expte. Nro: 66079, "Mu&ntilde;oz, Alberto F&eacute;lix c/ Gerardo Luis Knoch p/ da&ntilde;os y perjuicios", LS 153-333).</p>
<p>Dije adem&aacute;s y lo reitero, que la maniobra de sobrepaso que efectu&oacute; el conductor del rodado menor no estaba prohibida. Es de toda evidencia, empero, que la misma, del modo en que se llev&oacute; a cabo, expuso a ese sujeto y a su transportado a un riesgo que, al materializarse, incidi&oacute; de manera altamente relevante en el resultado da&ntilde;oso (art. 512 C.C.). Es que, por un lado, es innegable que, aunque permitido, el sobrepaso emprendido al llegar a una bocacalle exig&iacute;a al conductor disminuir sensiblemente la velocidad y anunciar, en debida forma, su maniobra. Nada de eso ocurri&oacute; y, por el contrario, se prob&oacute; que la velocidad del ciclomotor era, en lo concreto, excesiva. Se ha acreditado, puntualmente, que Quiroga emprendi&oacute; el sobrepaso, en zona pr&oacute;xima a la bocacalle y en una zona urbana, portando entre 85 y 90 km/h.</p>
<p>Previo a concluir y en abono de la convicci&oacute;n que he expresado recuerdo que, este Cuerpo, ha abrazado en numerosas ocasiones la doctrina que recalca que, la diversa entidad que tienen los veh&iacute;culos involucrados, no es en estos casos un dato intrascendente, sino uno que, por el contrario, cobra relevancia en orden a considerar la mayor peligrosidad pasiva del rodado menor, a los fines de ponderar la eventual concurrencia eximentes (PARELLADA, Carlos, Colisiones entre automotor y ciclista. Automotor y carros. Automotor y animales. Automotor y camiones. Automotor y trenes. Accidentes de tr&aacute;nsito en los que participan veh&iacute;culos de distinta dimensi&oacute;n, "Revista de Derecho de Da&ntilde;os- Accidentes de Tr&aacute;nsito- II", p&aacute;gs. 127 y ss.).</p>
<p>Por las razones expuestas, si mi opini&oacute;n es compartida proceder&aacute; confirmar el pronunciamiento en crisis y desestimar, respectivamente, los recursos de apelaci&oacute;n interpuestos por los demandados.</p>
<p>IV. b. Con relaci&oacute;n al recurso de apelaci&oacute;n promovido por el letrado Juan Manuel Fern&aacute;ndez Caetano aclaro que, dado que en el tr&aacute;mite de la apelaci&oacute;n de honorarios no se alegaron razones en base a lo previsto por el Art.40 del C.P.C, s&oacute;lo corresponde que el Tribunal verifique si los montos regulados se ajustan o no cuantitativamente a las normas arancelarias aplicables que son, en lo concreto, los art&iacute;culos 2, 4, 13 de la Ley 3641 (L.A.155-275).</p>
<p>El emolumento sujeto a revisi&oacute;n deber&aacute; corregirse, atento a que, la intervenci&oacute;n del abogado en las etapas probatoria y de alegatos, la base regulatoria correspondiente y lo dispuesto en los arts. 2, 4 y 13 de la Ley 3641, determinan la aplicaci&oacute;n de un porcentaje de 8 % sobre la base para la regulaci&oacute;n, en lugar del 7 % establecido en el resolutivo impugnado. En esos t&eacute;rminos, por lo tanto, deber&aacute; corregirse la regulaci&oacute;n en apelada.</p>
<p>As&iacute; voto.</p>
<p>Las Juezas de C&aacute;mara Marina Isuani y Alejandra Orbelli adhieren, por sus fundamentos, al voto que antecede.</p>
<p>Sobre la segunda cuesti&oacute;n propuesta la Sra. Juez de C&aacute;mara Silvina Miquel dijo:</p>
<p>Las costas de alzada deben imponerse a las vencidas, con excepci&oacute;n de las que corresponden al recurso planteado por el letrado que no genera costas (arts. 40 CPC y CPCCT).</p>
<p>As&iacute; voto.</p>
<p>Las Juezas de C&aacute;mara Marina Isuani y Alejandra Orbelli adhieren, por sus fundamentos, al voto que antecede.</p>
<p>Con lo que se dio por concluido el presente acuerdo dict&aacute;ndose sentencia, la que en su parte resolutiva dice as&iacute;:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS: lo que resulta del acuerdo precedente, el Tribunal </p>
<p>RESUELVE:</p>
<p>I. No hacer lugar a los recursos de apelaci&oacute;n interpuestos por los accionados Hugo Mu&ntilde;oz, Gabriel Mu&ntilde;oz y Jorge Quiroga y, por tanto, confirmar la sentencia de fojas 428/41 en lo que fue materia de apelaci&oacute;n por los nombrados.</p>
<p>II. Hacer lugar al recurso de apelaci&oacute;n deducido por el abogado Juan Manuel Fern&aacute;ndez Caetano y, por ende, modificar el pronunciamiento de fojas 428/441, que queda redactado, en lo pertinente, de la siguiente manera:</p>
<p>"4&deg;) Regular los honorarios... por lo que la demanda no prospera, del Dr. F. C. J. M. (Mat. 6.648), en la suma de pesos...". </p>
<p>III. Las costas de alzada deben imponerse a las vencidas, con excepci&oacute;n de las que corresponden al recurso planteado por el letrado (art. 40 CPC).</p>
<p>IV. Regular los honorarios profesionales de los abogados Juan J. Emma Planas, Carlos Alfredo Aguinaga, Ariel Civit y Lourdes Boglioli, en las sumas respectivas de pesos, por lo que se rechaza el recurso de apelaci&oacute;n interpuesto por los demandados Hugo Mu&ntilde;oz y Gabriel Mu&ntilde;oz (art. 15 Ley 3641)</p>
<p>V. Regular los honorarios profesionales de los abogados Juan J. Emma Planas y Carlos Alfredo Aguinaga, en las sumas respectivas de pesos por lo que se rechaza el recurso de apelaci&oacute;n interpuesto por el demandado Jorge Quiroga (art. 15 Ley 3641)</p>
<p>NOTIF&Iacute;QUESE. BAJEN.</p>
<p>Dra. Silvina MIQUEL - Dra. Marina Isuani - Dra. Alejandra Marina Orbelli.</p>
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
