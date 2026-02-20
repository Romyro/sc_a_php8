<?php
include("../funciones/ip.php");
//$edi="actualidad";
$edi="eldial";
//$edi="erreius";
//$edi="ij";
//$edi="laley";
//$edi="microjuris";
//$edi="rubinzal";
//$Ip="1";
$Ip = getRealIpAddr(); 
if($Ip==""){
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
<title>Provincia ART</title>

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
#eldial > p.sum{font-size:15px; }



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
	<div class="expediente">Provincia A.R.T. S.A. en juicio nro. 49.893 &quot;Aguirre, Daiana Janet c/ Provincia, A.R.T. S.A. s/ accidente&quot; p/ rec.ext.de insconstit-casaci&oacute;n</div>
	<div class="fecha">28/06/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">
		<div id="actualidad">	
			<p><a href="<?php echo $web; ?>" target='_blank' title="Actualidad Juridica">ACTUALIDAD JUR&Iacute;DICA</a>&nbsp;<span class="cita">C&oacute;digo Un&iacute;voco: 19607</span></p>	
			<p>BENEFICIO DE LITIGAR SIN GASTOS. FALLECIMIENTO DEL PETICIONANTE. Efectos. Caducidad del beneficio. Facultades de los herederos. Alcance</p>
			<p><b>El Caso: </b>Pegar texto </p>
		</div>	
		
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo">AAAA82</span></p>
			<p>Resumen del Fallo</p>
			<p>ACCIDENTES &ldquo;IN ITINERE&rdquo;. La exclusi&oacute;n del cobro del adicional de pago &uacute;nico del 20%, previsto en el art&iacute;culo 3 de la ley 26773, en este tipo de siniestros laborales, no resulta irrazonable, ni discriminatoria. </p>
			<p>Causa n&deg; 13-01941770-5/1 - &ldquo;Provincia A.R.T. S.A. en juicio nro. 49.893 &quot;Aguirre, Daiana Janet c/ Provincia, A.R.T. S.A. s/ accidente&quot; p/ rec.ext.de insconstit-casaci&oacute;n&rdquo; &ndash; STJ DE MENDOZA &ndash; SALA SEGUNDA &ndash; 28/06/2018</p>	
			<p>ACCIDENTE DE TRABAJO. ACCIDENTE IN ITINERE. Indemnizaci&oacute;n adicional de pago &uacute;nico &ndash;del 20 %&ndash;. Art. 3 de la Ley 26773. Objetivo de la norma. Mejora del valor de las prestaciones sist&eacute;micas. La exclusi&oacute;n de este adicional para los siniestros &ldquo;in itinere&rdquo; no resulta irrazonable, ni vulnera el &ldquo;principio de igualdad&rdquo;. Art. 16 de la CN. Se declara la inconstitucionalidad de Arts. 8.3, 21, 22, 46 de la Ley 24557. Admisi&oacute;n de la demanda</p>
			
			<p class="sum">&nbsp;<br>&ldquo;En los accidentes in itinere no resulta procedente el reclamo de naturaleza civil contra el empleador ajeno a las circunstancias del accidente. El suceso ocurre fuera de su &aacute;mbito de control y se encuentra imposibilitado de adoptar medidas preventivas para evitarlos, de all&iacute; la imposibilidad de atribuirle responsabilidad por ellos.&rdquo;</p> 
<p class="sum">&ldquo;El establecimiento de un adicional de pago &uacute;nico en compensaci&oacute;n por cualquier otro da&ntilde;o no reparado fue previsto por el legislador para mejorar el valor las reparaciones sist&eacute;micas y, de alguna manera, disuadir el reclamo integral fundado en normas comunes contra el empleador.&rdquo; </p>
<p class="sum">&ldquo;(&hellip;) la exclusi&oacute;n del cobro del adicional de pago &uacute;nico del 20% contemplado en el art&iacute;culo 3 de la ley 26.773 para el caso de accidentes in itinere, no resulta irrazonable ni discriminatorio como tampoco violatorio del derecho de igualdad (art. 16 CN) y de los principios de justicia social y progresividad; en cuanto pretende elevar el resarcimiento por cualquier otro da&ntilde;o (da&ntilde;o moral) a los trabajadores accidentados en situaci&oacute;n de trabajo efectivo, lo que no implica discriminaci&oacute;n alguna respecto de los que, en circunstancias diferentes, resulten v&iacute;ctimas de siniestros.&rdquo; </p>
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
			<p><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - Cita: RC J 5057/18</p>	
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
<div id="texto" class="datos">
	<p>En Mendoza, al 28 de junio de 2018, reunida la Sala Segunda de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa N&deg; 13-01941770-5/1, caratulada: &ldquo;PROVINCIA A.R.T. S.A. EN JUICIO NRO. 49.893 "AGUIRRE, DAIANA JANET C/ PROVINCIA, A.R.T. S.A. S/ ACCIDENTE" P/ REC.EXT.DE INSCONSTIT-CASACI&Oacute;N&rdquo;. </p>
<p>De conformidad con lo decretado a fs. 54, qued&oacute; establecido el siguiente orden de votaci&oacute;n en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal : primero: DR. MARIO DANIEL ADARO; segundo: DR. JOS&Eacute; V. VALERIO; tercero: DR. OMAR ALEJANDRO PALERMO. </p>
<p>ANTECEDENTES:</p>
<p>A fs. 15/30 y vta. Provincia A.R.T. S.A., por intermedio de su apoderado, interpuso recursos extraordinarios de inconstitucionalidad y casaci&oacute;n contra la sentencia dictada a fs. 115 y siguientes de los autos N&deg; 49.893 caratulados &ldquo;Aguirre Daiana Janet c/ Provincia A.R.T. S.A. p/accidente&rdquo;, originarios de la Excma. C&aacute;mara Segunda del Trabajo de la Primera Circunscripci&oacute;n Judicial.</p>
<p>A fs. 44 y vta., se admitieron los recursos interpuestos, se orden&oacute; la suspensi&oacute;n de los procedimientos en la causa principal, y se corri&oacute; traslado a la contraria.</p>
<p>A fs. 49 y vta. se agreg&oacute; el dictamen del Procurador General quien por las razones aconsej&oacute; la desestimaci&oacute;n del recurso de inconstitucionalidad interpuesto.</p>
<p>A fs. 54 se llam&oacute; al Acuerdo para sentencia y se dej&oacute; constancia del orden de estudio de la causa por parte de los Se&ntilde;ores Ministros del Tribunal.</p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
<p>P R I M E R A: &iquest;Es procedente el recurso interpuesto?</p>
<p>S E G U N D A: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>T E R C E R A: Pronunciamiento sobre costas. </p>
<p>SOBRE LA PRIMERA CUESTION EL DR. MARIO DANIEL ADARO, dijo:</p>
<p>I. La sentencia de C&aacute;mara hizo lugar a la demanda interpuesta por la actora y conden&oacute; a Provincia A.R.T. S.A. a abonar la indemnizaci&oacute;n que all&iacute; determin&oacute; por una incapacidad parcial y permanente del 10% de la total obrera.</p>
<p>Para as&iacute; decidir, el sentenciante argument&oacute;:</p>
<p>1. La Sra. Aguirre sufri&oacute; un accidente in itinere el d&iacute;a 13 de junio del 2013, cuando luego de realizar sus tareas de vigilador se dirig&iacute;a a tomar el colectivo, y en la intersecci&oacute;n de las calles Rioja y Buenos Aires de la Ciudad de Mendoza, tropez&oacute; y cay&oacute; golpe&aacute;ndose la cabeza con el borde de la vereda.</p>
<p>Efectuada la denuncia del siniestro, y luego de que se le otorgaran prestaciones en especie, la Aseguradora de Riesgos del Trabajo le dio el alta m&eacute;dica sin incapacidad en fecha 06 de julio del 2013.</p>
<p>2. El perito m&eacute;dico de autos inform&oacute; que la actora present&oacute; esguince cervical grado II- molestias cervicales, rigidez y reducci&oacute;n de la movilidad con puntos f&iacute;sicos dolorosos-, por lo que el Tribunal le reconoci&oacute; una incapacidad parcial y permanente del 10% de la total obrera seg&uacute;n el baremo del decreto 659/96, derivada de aquel.</p>
<p>3. La indemnizaci&oacute;n fue determinada conforme a la prestaci&oacute;n m&iacute;nima establecida por la Resoluci&oacute;n 28/2015 de la Secretar&iacute;a de la Seguridad Social del Ministerio de Trabajo y Seguridad Social, la cual entendi&oacute; aplicable en raz&oacute;n de la fecha de la presentaci&oacute;n de la pericia m&eacute;dica rendida en autos que convalid&oacute; la fecha de la primera manifestaci&oacute;n invalidante. A ese monto adicion&oacute; la prestaci&oacute;n adicional contemplada en el art&iacute;culo 3 de la Ley 26.773.</p>
<p>4. Por &uacute;ltimo, dispuso la aplicaci&oacute;n de intereses conforme a la tasa establecida en &ldquo;Cruz&rdquo; desde la fecha de la presentaci&oacute;n del informe pericial m&eacute;dico. </p>
<p>II. Contra dicha decisi&oacute;n, Provincia A.R.T. S.A., interpone recursos extraordinarios de inconstitucionalidad y casaci&oacute;n.</p>
<p>1. Recurso de inconstitucionalidad:</p>
<p>Funda el mismo en los incisos 1 y 2 del art&iacute;culo 150 del C.P.C, y manifiesta que el Tribunal conden&oacute; a la recurrente a indemnizar a la actora excediendo los l&iacute;mites de su cobertura, vulnerando su derecho de propiedad y los principios de seguridad jur&iacute;dica, legalidad y certeza del derecho.</p>
<p>Centra su queja en la aplicaci&oacute;n de la Resoluci&oacute;n 28/2015 de la Secretar&iacute;a de Seguridad Social &ndash; en adelante .S.S.S.N.- al caso, y solicita, atento la fecha en que acaeci&oacute; el accidente de autos (fecha 13 de junio del 2013), la aplicaci&oacute;n de la Resoluci&oacute;n 34/13.</p>
<p>Por otra parte, critica la procedencia de la indemnizaci&oacute;n adicional prevista en el art&iacute;culo 3 de la ley 26.773 en el caso por tratarse de un accidente in itinere. A ese fin refiere que el sentenciante se apart&oacute; de la doctrina de &ldquo;Esp&oacute;sito&rdquo; de la Corte de Justicia de la Naci&oacute;n,</p>
<p>Formula su interpretaci&oacute;n. </p>
<p>2. Recurso de Casaci&oacute;n:</p>
<p>A su turno, funda la queja casatoria en los incisos 1 y 2 del art&iacute;culo 159 del C.P.C. y se agravia de la err&oacute;nea aplicaci&oacute;n e interpretaci&oacute;n de la Resoluci&oacute;n 28/2015 de la S.S.S.N. y del art&iacute;culo 3 de la ley 26.773. Agrega que correspondi&oacute; resolver el caso conforme a la doctrina de la C.S.J.N. en la causa &ldquo;Esp&oacute;sito Dardo Luis c/ Provincia A.R.T. s/ accidente p/ley especial&rdquo;. </p>
<p>III. Anticipo que dar&eacute; tratamiento conjunto a ambos recursos en atenci&oacute;n a su &iacute;ntima conexidad (LS 320-217, 349-39, 347-193, 347-209, 345-154, 347-197, 401-75, 407-98) y que, si mi voto es compartido por mis distinguidos colegas de Sala, los mismos prosperan.</p>
<p>1. La presente pieza recursiva cuestiona la forma en que el Tribunal de origen determin&oacute; las prestaciones indemnizatorias correspondientes a la actora en raz&oacute;n de su incapacidad del 10% de la total obrera, y derivada de un accidente in itinere acaecido en fecha 13 de junio del 2013.</p>
<p>El demandado critica la aplicaci&oacute;n de la Resoluci&oacute;n de la Secretar&iacute;a de la Seguridad Social en cuesti&oacute;n, como tambi&eacute;n la procedencia de la indemnizaci&oacute;n adicional por cualquier otro da&ntilde;o, dispuesta por el art&iacute;culo 3 de la Ley 26.773.</p>
<p>Ambas cuestiones han sido resueltas por este Tribunal en las causas &ldquo;P&eacute;rez&rdquo; y &ldquo;Mu&ntilde;oz&rdquo;, respectivamente.</p>
<p>2. En lo que respecta a la vigencia de la Resoluci&oacute;n de la Seguridad Social de MTESS, este Tribunal se expidi&oacute; sobre la cuesti&oacute;n en la causa &ldquo;Galeno A.R.T. S.A. en J: 150.338 P&eacute;rez, Abraham Sebasti&aacute;n c/ Galeno A.R.T. S.A. p/Acc.&rdquo; s/Cas.&rdquo;, sentencia de fecha 29/11/2016.</p>
<p>En tal oportunidad se resolvi&oacute; que la cuesti&oacute;n planteada debe ser resuelta con igual criterio que el establecido por la doctrina de la sentencia plenaria dictada por esta Corte en la causa &ldquo;Navarro&rdquo;; por ello, la Resoluci&oacute;n de la S.S.S.N. de actualizaci&oacute;n que rige en la materia debe determinarse conforme a la fecha de la primera manifestaci&oacute;n invalidante.</p>
<p>Tal criterio fue ratificado por lo decidido por la Corte Suprema de Justicia de la Naci&oacute;n, en autos: "Esp&oacute;sito, Dardo Luis c/ Provincia A.R.T. S.A. s/ accidente - ley especial", sentencia de fecha 07/06/2016.</p>
<p>As&iacute;, el accidente protagonizado por la actora acaeci&oacute; el d&iacute;a 13 de junio del 2013, y esa es fecha de la primera manifestaci&oacute;n invalidante, no el informe m&eacute;dico producido en autos como sostuviera el Tribunal de origen. Por ello, y en raz&oacute;n de la doctrina antes expuesta, la Resoluci&oacute;n S.S.S.N. aplicable al caso es la es la N&deg; 34/2013, y no la establecida por el tribunal.</p>
<p>Por lo tanto, este agravio debe prosperar. </p>
<p>3. Corresponde entonces el tratamiento del agravio relativo a la procedencia del art. 3 de la ley 26.773 al caso.</p>
<p>Como antes se&ntilde;alara, esta cuesti&oacute;n fue resuelta por esta Sala en la causa N&deg; 13-02056798-2/1 caratulada &ldquo;Galeno A.R.T. S.A. en J: 150.357 &ldquo;Mu&ntilde;oz Mario Ernesto c/ Mapfre Argentina A.R.T. S.A. p/accidente&rdquo; p/inconstitucionalidad&rdquo;, sentencia de fecha 22/02/2018.</p>
<p>a. La norma dispone que: "Cuando el da&ntilde;o se produzca en el lugar de trabajo o lo sufra el dependiente mientras se encuentre a disposici&oacute;n del empleador, el damnificado (trabajador v&iacute;ctima o sus derechohabientes) percibir&aacute; junto a las indemnizaciones dinerarias previstas en este r&eacute;gimen, una indemnizaci&oacute;n adicional de pago &uacute;nico en compensaci&oacute;n por cualquier otro da&ntilde;o no reparado por las f&oacute;rmulas all&iacute; previstas, equivalente al veinte por ciento (20%) de esa suma&hellip;&rdquo;.</p>
<p>b. Resulta necesario determinar el alcance de la norma a los efectos de dilucidar si el accidente in itinere constituye uno de los supuestos comprendidos en la misma. Esto es, si la condici&oacute;n de procedencia establecida por el art&iacute;culo 3 &ldquo;mientras el trabajador se encuentre a disposici&oacute;n del empleador&rdquo;, incluye al evento s&uacute;bito y violento ocurrido en el trayecto entre el domicilio del trabajador y su lugar de trabajo y a la inversa.</p>
<p>(i) Tal interrogante fue resuelto por la Corte Suprema de Justicia de la Naci&oacute;n en la causa &ldquo;Esp&oacute;sito&rdquo; (07.06.2016).</p>
<p>En dicho precedente, el Tribunal Superior, no obstante resolver como cuesti&oacute;n central la relativa a la aplicaci&oacute;n temporal de la Ley 26.773, se pronunci&oacute; expresamente sobre el tema en cuesti&oacute;n en forma negativa, y textualmente resolvi&oacute;: "...en octubre de 2012 la ley 26.773 introdujo nuevas modificaciones sustanciales en el r&eacute;gimen de reparaci&oacute;n de los da&ntilde;os derivados de los riesgos del trabajo. Entre dichas modificaciones, interesa destacar que el art. 3&deg; de esta &uacute;ltima ley dispuso que, cuando se tratara de un verdadero infortunio o enfermedad laboral, y no de un accidente "in itinere", el trabajador damnificado o sus derechohabientes percibir&iacute;an, adem&aacute;s de las prestaciones dinerarias antes mencionadas, una indemnizaci&oacute;n adicional -en compensaci&oacute;n de cualquier otro da&ntilde;o no reparado por las tarifas- equivalente al 20% del monto de ellas&hellip;&rdquo; (Fallos: 339:781).</p>
<p>No hay motivos para apartarse de esa doctrina, m&aacute;s a&uacute;n cuando el Superior Tribunal ha dicho en el caso &ldquo;Cer&aacute;mica San Lorenzo&rdquo; que si bien sus sentencias deciden en los procesos concretos que le son sometidos, y sus fallos no resultan obligatorios para casos an&aacute;logos, los jueces inferiores tienen el deber de conformar sus decisiones a aquellas (Fallos 307:1094), atento el car&aacute;cter de int&eacute;rprete supremo de la Constituci&oacute;n Nacional y de las leyes dictadas en consecuencia de la C.S.J.N.( Fallos 212:51 y 307:1094).</p>
<p>(ii) En conclusi&oacute;n razones de naturaleza institucional, de previsibilidad, estabilidad y econom&iacute;a procesal aconsejan aplicar el criterio sustentado por la Corte Suprema (SCJM; Sala I, &ldquo;Sadaic&rdquo;, 13/02/2015).</p>
<p>(iii) Este criterio fue adoptado tambi&eacute;n por Superior Tribunal de Justicia de C&oacute;rdoba, en la causa &ldquo;Ybarra&rdquo; (12.10.2017) al expresar que &ldquo;Si el deceso del dependiente aconteci&oacute; en momentos en que &eacute;ste volv&iacute;a de prestar servicios&hellip;, no se verifica un accidente en el cual el trabajador se encuentra &ldquo;en el lugar de trabajo&rdquo; o fuera de &eacute;l pero mientras est&aacute; &ldquo;a disposici&oacute;n del empleador&rdquo;, que son los requisitos condicionantes de la norma del art. 3 de la Ley n.&deg; 26773 para la procedencia del pago &uacute;nico en compensaci&oacute;n por cualquier otro da&ntilde;o no reparado en las f&oacute;rmulas de la Ley de Riesgos del Trabajo&hellip; Por lo tanto, no corresponde la inclusi&oacute;n de dicha prestaci&oacute;n complementaria en la condena.&rdquo; (Resoluci&oacute;n N&deg; 146, 12-10-2017).</p>
<p>(iv) En similiar sentido se pronunci&oacute; la Suprema Corte de Justicia de Buenos Aires en la causa &ldquo;Carabajal&rdquo; al decir que &ldquo;la norma examinada, al adicionarles a las indemnizaciones sist&eacute;micas un monto equivalente al 20%, evidencia el prop&oacute;sito de restringir o eliminar las diferencias habidas -en cuanto a sus valores- entre dichas reparaciones y las fundadas en el derecho com&uacute;n. Siendo ello as&iacute;, la finalidad de la disposici&oacute;n legal, la intenci&oacute;n de estimular la promoci&oacute;n de las acciones que persiguen los resarcimientos previstos en el r&eacute;gimen especial por sobre las que puedan entablarse al amparo de la ley civil, posibilita interpretar que el accidente in itinere no se encuentra alcanzado por la norma, la raz&oacute;n emerge manifiesta: es sabido que en estos casos devienen improcedentes los reclamos que pretenden encontrar sustento en una supuesta responsabilidad civil del empleador&rdquo; (SCJBA, &ldquo;Carabajal&rdquo;, 25/04/2018).</p>
<p>c. Por otra parte, la cuesti&oacute;n relativa a la constitucionalidad de la norma, tambi&eacute;n fue resuelta en el precedente &ldquo;Mu&ntilde;oz&rdquo;.</p>
<p>A ese fin sostuve que la situaci&oacute;n que presenta un accidente in itinere no es igual a la de un accidente o al da&ntilde;o acaecido en el lugar de trabajo o mientras el trabajador se encuentra a disposici&oacute;n del empleador: dentro del &aacute;mbito de la empresa o mientras se lleva adelante una tarea por orden del empleador hay una responsabilidad de &eacute;ste frente a la integridad del empleado. Por el contrario, cuando el evento da&ntilde;oso ocurre en la calle la causa le resulta ajena y extra&ntilde;a.</p>
<p>El art&iacute;culo 75 de la LCT pone en cabeza del empleador la obligaci&oacute;n de asegurar las condiciones dignas de trabajo y el deber de seguridad con el fin espec&iacute;fico de prevenir o mitigar las consecuencias da&ntilde;osas tanto de los accidentes de trabajo como de las enfermedades.</p>
<p>La Corte Suprema de Justicia de la Naci&oacute;n en la causa &ldquo;Aquino&rdquo; se&ntilde;al&oacute; que: "Es condici&oacute;n inexcusable del empleo que &eacute;ste se preste en condiciones dignas y que se garantice el estricto cumplimiento de las normas de seguridad, tanto en general, como en lo que concierne a las propias de cada actividad, y la prevenci&oacute;n en la protecci&oacute;n de la salud y de la integridad f&iacute;sica del trabajador es el presupuesto leg&iacute;timo de la prestaci&oacute;n de servicios, que no puede ya concebirse sin la adecuada preservaci&oacute;n de la dignidad inherente a la persona humana&hellip;.&rdquo;(fallos: 327:3753).</p>
<p>El empleador debe velar por la integridad psicof&iacute;sica de sus dependientes mientras se encuentren dentro del establecimiento y/o cumpliendo sus tareas, obligaciones que dimanan del deber gen&eacute;rico de seguridad y del principio de indemnidad; como as&iacute; tambi&eacute;n debe preservar la dignidad del trabajador cuyo fundamento no es otro que el dispositivo constitucional que le garantiza "condiciones dignas y equitativas de labor" (art. 14 bis, Constituci&oacute;n Nacional). Es decir, el principal no s&oacute;lo se encuentra legitimado para tomar medidas en resguardo de la integridad de sus dependientes, sino que ello constituye una exigencia derivada del principio de buena fe exigible al buen empleador y es lo que se espera de &eacute;ste (arts. 62 y 63, LCT).</p>
<p>d. En los accidentes in itinere el trabajador puede reclamar a aqu&eacute;l que resulte responsable del siniestro por los da&ntilde;os que no fueran cubiertos por la ley de accidentes de trabajo y obtener, adem&aacute;s de la indemnizaci&oacute;n tarifada, una reparaci&oacute;n integral sin perjuicio de las compensaciones que puedan corresponder.</p>
<p>Por el contrario, el trabajador accidentado dentro de la empresa, una vez ejercida la opci&oacute;n de percibir la indemnizaci&oacute;n sist&eacute;mica establecida por la ley 24.557 con las reformas introducidas por la ley 26.773, ya no puede pretender iniciar la acci&oacute;n civil o las que les pudieran corresponder con fundamento en otros sistemas de responsabilidad - art&iacute;culo 4 opci&oacute;n excluyente-.</p>
<p>En los accidentes in itinere no resulta procedente el reclamo de naturaleza civil contra el empleador ajeno a las circunstancias del accidente. El suceso ocurre fuera de su &aacute;mbito de control y se encuentra imposibilitado de adoptar medidas preventivas para evitarlos, de all&iacute; la imposibilidad de atribuirle responsabilidad por ellos.</p>
<p>El establecimiento de un adicional de pago &uacute;nico en compensaci&oacute;n por cualquier otro da&ntilde;o no reparado fue previsto por el legislador para mejorar el valor las reparaciones sist&eacute;micas y, de alguna manera, disuadir el reclamo integral fundado en normas comunes contra el empleador.</p>
<p>e. En raz&oacute;n de las consideraciones expuestas -reiterando lo dicho en el precedente &ldquo;Mu&ntilde;oz&rdquo;- entiendo que no existe un trato discriminatorio respecto del accidente in itinere, en lo que respecta a su exclusi&oacute;n de la prestaci&oacute;n complementaria establecida por el art. 3&ordm; de la ley 26.773, ya que al no configurarse supuestos iguales no pueden ni deben otorgarse soluciones iguales.</p>
<p>&ldquo;... nada obsta a que se trate de modo diferente, a aquellos que se encuentren en situaciones distintas por sus actividades espec&iacute;ficas&rdquo; (CSJN Fallos 340:41).</p>
<p>f. Por ello, la exclusi&oacute;n del cobro del adicional de pago &uacute;nico del 20% contemplado en el art&iacute;culo 3 de la ley 26.773 para el caso de accidentes in itinere, no resulta irrazonable ni discriminatorio como tampoco violatorio del derecho de igualdad (art. 16 CN) y de los principios de justicia social y progresividad; en cuanto pretende elevar el resarcimiento por cualquier otro da&ntilde;o (da&ntilde;o moral) a los trabajadores accidentados en situaci&oacute;n de trabajo efectivo, lo que no implica discriminaci&oacute;n alguna respecto de los que, en circunstancias diferentes, resulten v&iacute;ctimas de siniestros.</p>
<p>Consecuentemente, este agravio tambi&eacute;n deber&aacute; ser admitido.</p>
<p>4. Por todo lo expuesto, y si mi opini&oacute;n es compartida por mis distinguidos colegas de Sala, los recursos interpuestos deben prosperar.</p>
<p>ASI VOTO.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere por los fundamentos al voto que antecede. </p>
<p>SOBRE LA SEGUNDA CUESTION EL DR. MARIO DANIEL ADARO, dijo:</p>
<p>IV. Atento al resultado arribado en la primera cuesti&oacute;n, y lo dispuesto por el art. 154 del C.P.C., corresponde anulaci&oacute;n de la sentencia dictada en los autos N&deg; 49.893 caratulados &ldquo;Aguirre Daiana Janet c/ Provincia A.R.T. S.A. p/accidente&rdquo;, originarios de la Excma. C&aacute;mara Segunda del Trabajo de la Primera Circunscripci&oacute;n Judicial.</p>
<p>1. En tal sentido, y seg&uacute;n la votaci&oacute;n que antecede, verifico que corresponde en autos la aplicaci&oacute;n de la Resoluci&oacute;n 34/2013 en su art. 4&deg; b) de la S..S.S.N. del M.T.E.y S.S., en raz&oacute;n de la fecha del accidente, 13 de junio del 2013.</p>
<p>a. Dicha norma establece &ldquo;ARTICULO 4&deg; &mdash; Establ&eacute;cese que la indemnizaci&oacute;n que corresponda por aplicaci&oacute;n del art&iacute;culo 14, inciso 2, apartados a) y b), de la Ley N&ordm; 24.557 y sus modificatorias, no podr&aacute; ser inferior a lo siguiente:&hellip;b) Para el per&iacute;odo comprendido entre el 01/03/2013 y el 31/08/2013 inclusive, al monto que resulte de multiplicar PESOS CUATROCIENTOS DIECIESEIS MIL NOVECIENTOS CUARENTA Y TRES ($416.943) por el porcentaje de incapacidad.&rdquo;.</p>
<p>Entonces, seg&uacute;n la Resoluci&oacute;n, la prestaci&oacute;n m&iacute;nima no podr&aacute; ser inferior a la suma de $41.694. (10% de incapacidad).</p>
<p>b. Sin embargo, de la compulsa del expediente se advierte, por aplicaci&oacute;n de la f&oacute;rmula establecida en el art&iacute;culo 14 apartado 2, a) de la LRT, que la prestaci&oacute;n asciende a pesos $45.908.07 (53 x 3331,5 x 10% x 65/25), suma superior al denominado piso legal.</p>
<p>Por todo lo expuesto, la parte actora se hace acreedora de la suma de $45.908.07.</p>
<p>c. Por otra parte, no resulta procedente la prestaci&oacute;n adicional de pago &uacute;nico por compensaci&oacute;n por cualquier otro da&ntilde;o &ndash; art&iacute;culo 3 de la Ley 26.773. </p>
<p>2. La modificaci&oacute;n del capital, y con ello la de su actualizaci&oacute;n, determina la modificaci&oacute;n de lo accesorio, por ello corresponde determinar el c&oacute;mputo de los intereses desde la fecha del accidente conforme lo establecido en el art&iacute;culo 2 de la Ley 26.773.</p>
<p>3. A los fines de la liquidaci&oacute;n final, deber&aacute; remitirse la causa al Tribunal de origen a fin de que se practique la misma por intermedio de Contadores de C&aacute;mara, con los intereses legales correspondientes, y as&iacute; garantizar el contralor por parte de ambos litigantes.</p>
<p>4. Finalmente, las costas se mantienen en la forma dispuesta por el Juez de la causa.</p>
<p>5. En consecuencia el decisorio de la resoluci&oacute;n quedar&aacute; redactado en los siguientes t&eacute;rminos: &ldquo;RESUELVE: I) Declarar la inconstitucionalidad del art. 8.3, 21,22,46 de la LRT N&deg; 24.557; y, en consecuencia, hacer lugar a la demanda, condenando a "PROVINCIA A.R.T. S.A.", a pagar a la actora, Sra. DAIANA JANET AGUIRRE, la suma de PESOS CUARENTA Y CINCO MIL NOVECIENTOS OCHO CON 07/100 ($45.908.07), m&aacute;s sus intereses legales , dentro de plazo de CINCO DIAS de notificada la misma; sin perjuicio de los que correspondan para el caso de incumplimiento y hasta su efectivo pago. Pr&aacute;ctiquese liquidaci&oacute;n final por intermedio de Contadores de C&aacute;mara. II) Imponer las costas a la parte demandada, por resultar vencida, en cuanto la demanda prospera. (art 31 del CPL). III) Diferir la regulaci&oacute;n de honorarios para su oportunidad. IV) Emplazar a la parte demandada en TREINTA DIAS, para que abone en autos TASA DE JUSTICIA, y en DIEZ DIAS, para que abone APORTES DE LA LEY 5059, y a los profesionales actuantes DERECHO FIJO (Ley 4976 y su Regl.) debiendo en todos los casos acompa&ntilde;ar los comprobantes respectivos, todo, bajo apercibimiento de ley. V) Firme y ejecutoriada la presente resoluci&oacute;n, emplazase a las partes en DIEZ D&Iacute;AS a retirar la documentaci&oacute;n original acompa&ntilde;ada, bajo apercibimiento de proceder a su archivo por Secretar&iacute;a.&rdquo;</p>
<p>AS&Iacute; VOTO.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que antecede. </p>
<p>SOBRE LA TERCERA CUESTI&Oacute;N EL DR. MARIO DANIEL ADARO, dijo:</p>
<p>V. Atento al resultado a que se arriba en el tratamiento de la cuesti&oacute;n que antecede, corresponde imponer las costas en el orden causado, por tratarse de una cuesti&oacute;n debatida en doctrina y jurisprudencia (arts. 36 y 148 C.P.C.).</p>
<p>ASI VOTO.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que antecede.</p>
<p>Con lo que se dio por terminado el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>S E N T E N C I A:</p>
<p>Y VISTOS:</p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Segunda de la Excma. Suprema Corte de Justicia fallando en definitiva,</p>
<p>R E S U E L V E:</p>
<p>1&deg;) Hacer lugar a los recursos extraordinarios de inconstitucionalidad y casaci&oacute;n interpuestos contra la sentencia dictada a fs. 115 y siguientes de los autos N&deg; 49.893 caratulados &ldquo;Aguirre Daiana Janet c/ Provincia A.R.T. S.A. p/accidente&rdquo;, originarios de la Excma. C&aacute;mara Segunda del Trabajo de la Primera Circunscripci&oacute;n Judicial, la que quedar&aacute; redactada de la siguiente manera: &ldquo;RESUELVE: I) Declarar la inconstitucionalidad del art. 8.3, 21,22,46 de la LRT N&deg; 24.557; y, en consecuencia, hacer lugar a la demanda, condenando a "PROVINCIA A.R.T. S.A.", a pagar a la actora, Sra. DAIANA JANET AGUIRRE, la suma de PESOS CUARENTA Y CINCO MIL NOVECIENTOS OCHO CON 07/100 ($45.908.07), m&aacute;s sus intereses legales , dentro de plazo de CINCO DIAS de notificada la misma; sin perjuicio de los que correspondan para el caso de incumplimiento y hasta su efectivo pago. Pr&aacute;ctiquese liquidaci&oacute;n final por intermedio de Contadores de C&aacute;mara. II) Imponer las costas a la parte demandada, por resultar vencida, en cuanto la demanda prospera. (art 31 del CPL). III) Diferir la regulaci&oacute;n de honorarios para su oportunidad. IV) Emplazar a la parte demandada en TREINTA DIAS, para que abone en autos TASA DE JUSTICIA, y en DIEZ DIAS, para que abone APORTES DE LA LEY 5059, y a los profesionales actuantes DERECHO FIJO (Ley 4976 y su Regl.) debiendo en todos los casos acompa&ntilde;ar los comprobantes respectivos, todo, bajo apercibimiento de ley. V) Firme y ejecutoriada la presente resoluci&oacute;n, emplazase a las partes en DIEZ D&Iacute;AS a retirar la documentaci&oacute;n original acompa&ntilde;ada, bajo apercibimiento de proceder a su archivo por Secretar&iacute;a.&rdquo;</p>
<p>2&deg;) Imponer las costas en el orden causado. (art. 36 y 148 C.P.C.)</p>
<p>3&deg;) Regular los honorarios por su actuaci&oacute;n profesional en esta instancia extraordinaria, a los Dres&hellip;., en forma conjunta, en el 6,24%; sobre la base regulatoria a determinarse en la instancia de grado (arts. 2, 3, 15 y 31 de la ley 3641 modificada por el Decreto Ley 1304/75) El monto del IVA, deber&aacute; ser adicionado conforme a la subjetiva situaci&oacute;n de los profesionales beneficiarios frente al citado tributo (CS expte. 4120/200002 "Carinadu SA c/. Banco de la Provincia de Buenos Aires", 02/03/2016). Los montos concretos ser&aacute;n establecidos en la instancia de grado conforme a los porcentajes regulados.</p>
<p>4&deg;) Empl&aacute;zase, a Provincia A.R.T. S.A., en el t&eacute;rmino de TRES (3) D&Iacute;AS, para que denuncie N&deg; de C.U.I.T. y N&deg; C.B.U. a fin de la devoluci&oacute;n de la suma de $3.000 (pesos tres mil), en concepto de dep&oacute;sito en garant&iacute;a y con imputaci&oacute;n a las boletas obrantes a fs. 33 y 34.</p>
<p>NOTIF&Iacute;QUESE. </p>
<p> DR. MARIO DANIEL ADARO Ministro </p>
<p> DR. JOS&Eacute; V. VALERIO Ministro </p>
<p> CONSTANCIA: Se deja constancia que la presente resoluci&oacute;n, no es suscripta por el Dr. Omar Alejandro Palermo por encontrarse en uso de licencia (art. 88 apart. III del C.P.C.C.y T.). Secretar&iacute;a, 28 de junio de 2018. </p>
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
