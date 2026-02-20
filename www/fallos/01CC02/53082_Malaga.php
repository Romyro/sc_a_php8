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
<title>M&aacute;laga</title>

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
	<div class="expediente">M&Aacute;LAGA S.A. VS. IR COMUNICACIONES S.A. S. CUMPLIMIENTO DE CONTRATO</div>
	<div class="fecha">27/08/2018</div>
	<div class="tribunal">SEGUNDA C&Aacute;MARA EN LO CIVIL - MENDOZA </div>
		
	<div id="ediOrigen">			
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 5671/18</span></p>	
			<div class="sumarios">
				<h4>Contrato de alquiler de autom&oacute;viles - Cl&aacute;usula penal</h4>
				<p>Se admite la demanda interpuesta por la empresa actora toda vez que ninguna prueba ofreci&oacute; el demandado para acreditar que el accidente no se debi&oacute; a la culpa del tercero autorizado que conduc&iacute;a el automotor alquilado en el momento del hecho, ni a su propia culpa; y teni&eacute;ndose en cuenta que lo que se reclama es la clausula penal establecida en el contrato que prefija el lucro cesante ('de existir responsabilidad por parte del locatario o conductor/es autorizado/s en deterioro a la unidad, se facturar&aacute;n los cargos por lucro cesante de acuerdo a la tarifa diaria contratada y mientras dure la reparaci&oacute;n del mismo'), no cabe discutir ni su existencia ni cuant&iacute;a, como pretende el deudor. La regla es que una vez fijada la pena no puede ser variada en forma unilateral, ni el acreedor puede exigir mayor reparaci&oacute;n porque la considera insuficiente (art. 656, C&oacute;digo Civil; art. 793, C&oacute;digo Civil y Comercial) ni el deudor no puede eximirse probando que el acreedor no sufri&oacute; da&ntilde;o alguno (art. 656, C&oacute;digo Civil; art. 794, C&oacute;digo Civil y Comercial). Si el deudor quer&iacute;a revisar la cl&aacute;usula pactada debi&oacute; proceder conforme lo dispone el art. 656, C&oacute;digo Civil (794, C&oacute;digo Civil y Comercial), cuesti&oacute;n que no hizo.</p>
		  </div>		
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		

		

		
<div id="texto" class="datos">
	<p>En la ciudad de Mendoza, a los veintisiete d&iacute;as de agosto de dos mil dieciocho se re&uacute;nen en la Sala de Acuerdos de la Excma. C&aacute;mara Segundo de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario, los Sres. Jueces titulares de la misma Dres. Gladys D. Marsala, Mar&iacute;a Teresa Carabajal Molina y Silvina Del Carmen Furlotti y traen a deliberaci&oacute;n para resolver en definitiva la causa N&deg; 250.376, caratulados: "MALAGA S.A. C/ IR COMUNICACIONES S.A. P/ CUMPLIMIENTO DE CONTRATO" originaria del Tribunal de Gesti&oacute;n Judicial Asociada N&deg; 1, de la Primera Circunscripci&oacute;n Judicial, venida a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto a fs. 324, por la parte actora, contra la sentencia de fecha 19 de octubre de 2017, obrante a fs. 320/322, la que decidi&oacute;: rechazar la demanda interpuesta por la parte actora, imponer las costas a la actora vencida y regular los honorarios a los profesionales intervinientes.</p> <p>Habiendo quedado en estado los autos a fs. 347, se practic&oacute; el sorteo que determina el art. 140 del C.P.C., arrojando el siguiente orden de votaci&oacute;n: Dres. Furlotti, Carabajal Molina y Marsala.</p> <p>De conformidad con lo dispuesto por el art. 160 de la Constituci&oacute;n de la Provincia, plantearonse las siguientes cuestiones a resolver:</p> <p>PRIMERA: &iquest;Es justa la sentencia apelada?</p> <p>En su caso &iquest;qu&eacute; pronunciamiento corresponde? </p>
<p>SEGUNDA: Costas</p> <p>SOBRE LA PRIMERA CUESTION, LA DRA. FURLOTTI DIJO:</p> <p>1. Que a fs. 324 apela la parte actora en contra de la sentencia que rola a fs. 320/322 que rechaza la demanda, impone costas y regula honorarios.</p> <p>Para as&iacute; decidir, el Sr. Juez tuvo en cuenta que M&aacute;laga S.A reclama los da&ntilde;os y perjuicios derivados del incumplimiento contractual en contra de Ir Comunicaciones SA, por la suma de $ 65.000 con m&aacute;s intereses y costas. La actora explica que se dedica al alquiler de veh&iacute;culos 4 por 4. A ra&iacute;z de ello, le arrend&oacute; a la demandada una unidad. El contrato fue firmado el d&iacute;a 16 de septiembre de 2012. En la cl&aacute;usula 3.3 se pact&oacute; que de existir responsabilidad por parte del locatario o conductor en deterioro de la unidad se facturar&aacute;n los cargos de acuerdo a la tarifa diaria contratada la reparaci&oacute;n del mismo. La accionada autoriz&oacute; la conducci&oacute;n del veh&iacute;culo a dos de sus dependientes. El d&iacute;a 22 de septiembre de 2012 el rodado, conducido por uno de los dependientes, por ruta 180 con direcci&oacute;n al este aproximadamente a las 11:30 horas y por razones que se desconocen volc&oacute; produciendo severos da&ntilde;os en el veh&iacute;culo. El siniestro fuera catalogado como total por la compa&ntilde;&iacute;a aseguradora Liberty. La aseguradora, el 14 de diciembre del 2012, hizo efectivo el pago de la indemnizaci&oacute;n por destrucci&oacute;n total. Que reclam&oacute;, a la demandada, el lucro cesante establecido en la cl&aacute;usula 3.3 pero no recibi&oacute; respuesta alguna. Reclama $ 65.000 desde la fecha de la devoluci&oacute;n del rodado siniestrado hasta el d&iacute;a en que la compa&ntilde;&iacute;a de seguros realiz&oacute; el pago de la indemnizaci&oacute;n esto es 14 de diciembre del 2012 tal como est&aacute; establecido en la cl&aacute;usula 3.3, de acuerdo a la tarifa diaria contratada de $ 1000.</p> <p>A su turno, contesta el demandado, se produce la prueba, las partes alegan y el Sr. magistrado dicta sentencia, de acuerdo con los siguientes argumentos:</p> <p>Explica que las cuestiones para resolver son: en primer lugar si la cl&aacute;usula 3.3 se aplica a casos de destrucci&oacute;n total del veh&iacute;culo alquilado, en segundo lugar a qui&eacute;n corresponde la prueba de la culpa del locatario y en tercer lugar las cuestiones atinentes a la prueba del lucro cesante.</p> <p>Transcribe la cl&aacute;usula 3.3. "De existir responsabilidad por parte del locatario o conductor/es autorizado/s en deterioro a la unidad, se facturar&aacute;n los cargos por lucro cesante de acuerdo a la tarifa diaria contratada y mientras dure la reparaci&oacute;n del mismo".</p> <p>Expone que el tema es si los casos de destrucci&oacute;n total del veh&iacute;culo alquilado, en los que no existe reparaci&oacute;n, sino una indemnizaci&oacute;n, entra tambi&eacute;n dentro de la cl&aacute;usula y por ende, se deben facturar cargo por lucro cesante mientras se tramita y se abona la indemnizaci&oacute;n.</p> <p>Alude a la buena fe para pauta para interpretar los contratos. Desde esta perspectiva, se&ntilde;ala que, la cl&aacute;usula tiene por finalidad que se indemnice el lucro cesante en los casos por deterioros de los veh&iacute;culos alquilados, por todo el lapso de indisponibilidad. Si esta es la finalidad de la cl&aacute;usula, razona el juzgador, se entiende que los deterioros que producen la "destrucci&oacute;n total" del automotor alquilado entran dentro de la previsi&oacute;n, primero porque se trata de un "deterioro" y segundo porque provoca la indisponibilidad del bien que es lo que se trata de resarcir mediante un lucro cesante tarifado.</p> <p>Analiza la culpa del locatario, explicando que, tanto la cl&aacute;usula 3.3. como la 3.4. establecen como eximente de pagar el lucro cesante que el accidente fuese sin culpa del locatario. La cl&aacute;usula 3.4. dice: "Exenci&oacute;n del recaudo de lucro cesante en cuanto al veh&iacute;culo locado, siempre que el siniestro fuera inculpable al locatario." La demandada argumenta en este sentido que el locatario queda eximido de lucro cesante cuando el accidente se hubiera producido sin culpa del locatario, es decir que deber&aacute; ser la actora, qui&eacute;n tendr&aacute; que acreditar que ha mediado culpa de un dependiente de IR COMUNICACIONES S.A. en la producci&oacute;n del siniestro.</p> <p>Expone, el magistrado, que la redacci&oacute;n de las cl&aacute;usulas en principio no son claras, porque la cl&aacute;usula 3.3. parece establecer como requisito positivo que para que proceda la indemnizaci&oacute;n del lucro cesante debe existir responsabilidad del locatario en el deterioro, lo que corresponder&iacute;a probar al actor, mientras que la cl&aacute;usula 3.4. est&aacute; establecida como excepci&oacute;n y por lo tanto podr&iacute;a interpretarse como que la prueba de la exenci&oacute;n corresponde a qui&eacute;n la invoca, lo que nos lleva a considerar que se trata de cl&aacute;usulas contradictorias. Entonces, se pregunta el Sr. Juez, por qu&eacute; deber&iacute;amos hacer prevalecer la redacci&oacute;n de una sobre la otra? La decisi&oacute;n sobre hacer prevalecer una u otra redacci&oacute;n lleva a soluciones distintas y en principio creemos que una resoluci&oacute;n que exija la prueba de la culpa por parte de qui&eacute;n pretende la indemnizaci&oacute;n es la m&aacute;s razonable porque en un contrato como el celebrado en el que se contrata un seguro, la indemnizaci&oacute;n del lucro cesante aparece como adicional o distinta del resto de los riesgos cubiertos por el seguro y por lo tanto qui&eacute;n la pretende debe probarla; porque si se exige la prueba de la culpa al actor, se obliga a poner en discusi&oacute;n el tema y el demandado podr&iacute;a defenderse argumentando situaciones de falta de culpa, y por &uacute;ltimo porque as&iacute; lo entendi&oacute; aparentemente la actora que ofreci&oacute; la prueba consistente en el AEV del accidente de tr&aacute;nsito e intent&oacute; su diligenciamiento. No obstante entiende que existen tambi&eacute;n razones adicionales para establecer dicha carga de la prueba. De las cl&aacute;usulas se desprende que para hacer operativa la indemnizaci&oacute;n del lucro cesante se requiere responsabilidad o culpa de locatario, por lo tanto qui&eacute;n pretende la indemnizaci&oacute;n debe probar tal extremo. Analiza las constancias del expediente AEV y concluye que la actora no prob&oacute; la culpa del demandado y, por ende, rechaza la demanda.</p> <p>2. Que a fs. 333/336 expresa agravios la parte actora.</p> <p>3. Que a fs. 341/343 contesta agravios la parte demandada. Se queja de la err&oacute;nea interpretaci&oacute;n que la sentencia efect&uacute;a de la cl&aacute;usula n. 3.3 y de la 3.4 del contrato ya que pone en cabeza del locador la prueba de la culpa en de la p&eacute;rdida del lucro cesante. La sentencia confunde el contrato de seguro del automotor objeto de la locaci&oacute;n y la cl&aacute;usula por la cual la locataria se hace responsable del lucro cesante en caso de existir da&ntilde;os al automotor. Es err&oacute;nea exigir la culpa de la prueba del locatario en la causaci&oacute;n del da&ntilde;o, cuando las partes no lo pactaron. Estando probado el siniestro y el lucro cesante se debi&oacute; admitir el reclamo.</p> <p>4. Estimo que asiste raz&oacute;n al apelante, por las razones que expondr&eacute;. De una detenida lectura de la expresi&oacute;n de agravios y la contestaci&oacute;n surge que la &uacute;nica cuesti&oacute;n controvertida en autos es quien, seg&uacute;n lo pactado en el contrato de alquiler de un automotor, debe probar la culpa del locatario.</p> <p>En efecto, no est&aacute; discutido en la causa que el actor le entreg&oacute; en locaci&oacute;n a la demandada una camioneta Toyota Hilux. Tampoco est&aacute; discutido que un empleado autorizado de la demandada conduc&iacute;a dicho veh&iacute;culo y protagoniz&oacute; un accidente. Que los da&ntilde;os totales que sufri&oacute; el veh&iacute;culo fueron indemnizados por la aseguradora que contrat&oacute; la actora. En cambio, las partes discuten en la Alzada, sobre el alcance de dos cl&aacute;usulas contractuales. En virtud de las cuales el actor entiende que el demandado debe pagarle el lucro cesante y &eacute;ste concibe que no debe pagarlo porque el reclamante no acredit&oacute; que el accidente se produjera por la culpa del dependiente. La sentencia participa de esta &uacute;ltima interpretaci&oacute;n.</p> <p>Las cl&aacute;usulas dicen: "3.3. De existir responsabilidad por parte del locatario o conductor/es autorizado/s en deterioro a la unidad, se facturar&aacute;n los cargos por lucro cesante de acuerdo a la tarifa diaria contratada y mientras dure la reparaci&oacute;n del mismo".</p> <p>La cl&aacute;usula 3.4. "Exenci&oacute;n del recaudo de lucro cesante en cuanto al veh&iacute;culo locado, siempre que el siniestro fuera inculpable al locatario." </p> <p>De la lectura de la cl&aacute;usula 3.3 surge que se trata de una cl&aacute;usula penal, con funci&oacute;n predominantemente resarcitoria, en virtud de la cual se prefij&oacute; anticipadamente los da&ntilde;os y perjuicios (lucro cesante) que pudiera sufrir el locador como consecuencia del deterioro o destrucci&oacute;n de la unidad locada. Es decir que, en virtud de esta cl&aacute;usula el locador no debe probar ni la existencia ni la cuant&iacute;a de los da&ntilde;os y perjuicios (en el caso lucro cesante) causados por el incumplimiento absoluto (art. 656 C&oacute;d. Civil; 794 CcyC). Adem&aacute;s, en autos no est&aacute; en discusi&oacute;n que existi&oacute; incumplimiento absoluto, que el deudor est&aacute; en mora, que la aseguradora pag&oacute; la indemnizaci&oacute;n a la actora por otros da&ntilde;os; la relaci&oacute;n causal entre la pena y el incumplimiento.</p> <p>Ahora bien, la cuesti&oacute;n debatida radica en si acierta la sentencia de grado cuando interpreta que la cl&aacute;usula 3.4 pone en cabeza del acreedor la prueba de la culpa del deudor o del autorizado en el accidente ocurrido. Estimo que esta cl&aacute;usula es de exenci&oacute;n ya que determina c&oacute;mo el deudor podr&aacute; liberarse del cumplimiento de la la cl&aacute;usula penal identificada como 3.3. la misma es clara cuando se&ntilde;ala que deber&aacute; probar que de su parte no hubo culpa. Es decir que la falta de prueba de la culpa corresponde probarla al deudor.</p> <p>La palabra "exenci&oacute;n", incluida en la estipulaci&oacute;n, es comprensible para el deudor adherente ya que su significado jur&iacute;dico no difiere de la definici&oacute;n del diccionario de la Real Academia Espa&ntilde;ola ni del sentido que le da el uso general (art. 1063 CCyC). Es definida como: "1. f. Efecto de eximir. 2. f. Franqueza y libertad que alguien goza para eximirse de alg&uacute;n cargo u obligaci&oacute;n." Y eximir es definido como: "Librar, desembarazar de cargas, obligaciones, cuidados, culpas, etc.".</p> <p>Sabido es que la palabra "exenci&oacute;n", para la responsabilidad civil, es sin&oacute;nimo de eximente. En palabras de Trigo Represas: "La exenci&oacute;n de responsabilidad, como contrapartida, exige la negaci&oacute;n o destrucci&oacute;n de alguno de dichos presupuestos: la no autor&iacute;a, por ausencia de relaci&oacute;n de causalidad entre el hecho y el perjuicio; la inimputabilidad del autor del da&ntilde;o (inexistencia de factor subjetivo de atribuci&oacute;n); la justificaci&oacute;n de un obrar aparentemente antijur&iacute;dico; u, obviamente, la inexistencia de perjuicio. (Trigo Represas, F&eacute;lix. A. "LA NOCI&Oacute;N DE LAS "EXIMENTES" Y SU VIGENCIA EN EL DERECHO ARGENTINO. EXIMENTES Y CAUSAS DE JUSTIFICACI&Oacute;N. LOS PRESUPUESTOS Y LAS EXIMENTES", Cita: RC D 1771/2012, Tomo: 2006 1 Eximentes de responsabilidad - I., Revista de Derecho de Da&ntilde;os). Es decir que exenci&oacute;n o eximente significa impedir, total o parcialmente, la configuraci&oacute;n de alguno o algunos de los presupuestos de la responsabilidad civil.</p> <p>Adem&aacute;s, la disposici&oacute;n 3.4 est&aacute; inserta, inmediatamente despu&eacute;s de la cl&aacute;usula penal que prefija los da&ntilde;os. De modo tal que corresponde interpretar que la cl&aacute;usula 3.4 refiere al modo en como el deudor se puede eximir de cumplir con la cl&aacute;usula penal establecida anteriormente.</p> <p>Al tratarse de una eximente, demostrar que el deudor fue "inculpable", significa que el deudor o el tercero autorizado, deben probar que, actuaron con la diligencia debida en la ocasi&oacute;n (512 CC). Dicho de otro modo, debe demostrar el deudor que de su parte no hubo culpa.</p> <p>Por &uacute;ltimo, el C&oacute;digo Civil, norma supletoria de la voluntad de las partes, en el art. 654 dispon&iacute;a que "el deudor incurre en la pena, aunque por justas causas no pudiera verificarlo". Y el art. 792 CCyC se&ntilde;ala que el deudor que no cumple la obligaci&oacute;n en tiempo convenido debe la pena, si no prueba la causa extra&ntilde;a. Pizarro explica que, en el nuevo c&oacute;digo: "el deudor que incumple con la obligaci&oacute;n principal queda objetivamente obligado a cumplir con la cl&aacute;usula penal y s&oacute;lo puede eximirse de ella si acredita la existencia de una causa extra&ntilde;a que suprime la relaci&oacute;n causal". (Pizarro, Ram&oacute;n; Vallespinos Gustavo, "Tratado de Responsabilidad Civil", Rubinzal Culzoni, Tomo I, Bs.As., 2017 p. 684).</p> <p>Por lo expuesto y de acuerdo con el principio de la buena fe, el significado de las palabras empleadas en los cl&aacute;usulas 3.3 y 3.4, la interpretaci&oacute;n contextual (art. 1064 CCyC) y lo dispuesto por las normas supletorias de la voluntad de las partes, estimo, que la cl&aacute;usula 3.4 establece una causal de liberaci&oacute;n del deudor. La misma consiste en que el deudor para liberarse o eximirse de responsabilidad deber&aacute; demostrar que es "inculpable", es decir que no act&uacute;o con culpa.</p> <p>En autos, ninguna prueba ofreci&oacute; el demandado para acreditar que el accidente no se debi&oacute; a la culpa del tercero autorizado que conduc&iacute;a el automotor en el momento del hecho, ni a su propia culpa. Por lo cual el actor puede reclamar la cl&aacute;usula penal n&ordf; 3.3 desde la fecha de la mora (producida el 24/09/2012 por la no restituci&oacute;n del rodado debido a su destrucci&oacute;n total) hasta el 14/12/2012 (fecha en la cual el actor percibi&oacute; el pago de la indemnizaci&oacute;n efectuado por la aseguradora en concepto de destrucci&oacute;n total del veh&iacute;culo). Teniendo en cuenta que se trata de una cl&aacute;usula penal que prefija el lucro cesante, no cabe discutir ni su existencia ni cuant&iacute;a de conformidad, como pretende el deudor al contestar la demanda. La regla es que una vez fijada la pena no puede ser variada en forma unilateral, ni el acreedor puede exigir mayor reparaci&oacute;n porque la considera insuficiente (art. 656 CC; art. 793 CCyC) ni el deudor no puede eximirse probando que el acreedor no sufri&oacute; da&ntilde;o alguno (art. 656; art. 794 CCyC). Si el deudor quer&iacute;a revisar la cl&aacute;usula pactada debi&oacute; proceder conforme lo dispone el art. 656 CC, p&aacute;r. introducido por la Ley 17711 (794 CCyC), cuesti&oacute;n que no hizo.</p> <p>De conformidad a todo lo expuesto, propongo al Acuerdo, acoger el recurso de apelaci&oacute;n incoado por la actora a fs. 324 y, en consecuencia, revocar la sentencia que rola a fs. 320/322 y en su lugar disponer: acoger la demanda interpuesta por MALAGA SA en contra de IR COMUNICACIONES SA, condenando a esta &uacute;ltima a pagar a la primera, dentro de los diez d&iacute;as de quedar firme la presente, la suma de PESOS SESENTA Y CINCO MIL ($ 65.000), con m&aacute;s los intereses de la tasa activa desde la fecha de la mora, seg&uacute;n plenario Aguirre (TNA Banco Naci&oacute;n) hasta el dictado del plenario "Citibank" (30/10/2017), desde esta fecha los intereses de la tasa para la l&iacute;nea de pr&eacute;stamos personales del Banco de la Naci&oacute;n Argentina, denominados "Libre Destino" a 36 meses. hasta el 1/1/2018, luego los intereses de la Ley 9041 hasta su efectivo pago.</p> <p>ASI VOTO.</p> <p>Sobre la misma cuesti&oacute;n las Dras. Carabajal Molina y Marsala, dijeron que adhieren al voto que antecede.</p> <p>SOBRE LA SEGUNDA CUESTION LA DRA. FURLOTTI DIJO:</p> <p>Las costas de ambas instancias se imponen a la demandada vencida (art. 36 CPCCyT). ASI VOTO.</p> <p>Sobre la misma cuesti&oacute;n las Dres. Carabajal Molina y Marsala, dijeron que adhieren al voto que antecede.</p> <p>Con lo que se dio por finalizado el presente acuerdo procedi&eacute;ndose a dictar la siguiente sentencia.</p> <p>SENTENCIA:</p> <p>Y VISTOS: Por lo que resulta del acuerdo, el Tribunal</p> <p>RESUELVE:</p> <p>I) Acoger el recurso de apelaci&oacute;n incoado por la actora a fs. 324 y, en consecuencia, revocar la sentencia que rola a fs. 320/322 y en su lugar disponer: I) Admitir la demanda interpuesta por MALAGA SA en contra de IR COMUNICACIONES SA, condenando a esta &uacute;ltima a pagar a la primera, dentro de los diez d&iacute;as de quedar firme la presente, la suma de PESOS SESENTA Y CINCO MIL ($ 65.000) m&aacute;s los intereses establecidos en los considerandos. II)imponer las costas a la demandada vencida. III) Regular los honorarios profesionales de los Dres. Gustavo Tarantuviez, Mar&iacute;a Marta Garriga, Sof&iacute;a Palero, Mar&iacute;a sol Arias y Natacha Kaplun en la sumas respectivas de $ 7.800; $ 1.900; $ 2000; $ 5.460 y $ 2.730, respectivamente, m&aacute;s IVA en caso de corresponder. (arts. 2,3, 31 LA).</p> <p>II) imponer las costas a la parte apelada vencida.</p> <p>III) Regular los honorarios profesionales de los Dres. Gustavo Tarantuviez y Maria Sol Arias en la sumas de pesos cuatro mil seiscientos ochenta ($ 4.680) y pesos dos mil ciento ochenta y cuatro ($ 2.184), respectivamente, m&aacute;s IVA en caso de corresponder. (?,!%, ?1 LA).</p> <p>Notif&iacute;quese y bajen.</p> <p>Silviana Del Carmen Furlotti - Mar&iacute;a Teresa Carabajal Molina - Gladys Delia Marsala.</p>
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
