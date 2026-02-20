<?php
include("../funciones/ip.php");
//$edi="actualidad";
$edi="eldial";
//$edi="erreius";
//$edi="ij";
//$edi="laley";
//$edi="microjuris";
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
<title>O.Z.A.</title>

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
#ij .sumarios ul li{text-align:justify; font-size:15px; }
#ij div.sumarios ul li{margin:0px 15px; padding: 0 5px;}
#ij > p:nth-child(2){margin:10px 0; padding:10px 5px; border-top:1px solid #666666; border-bottom:1px solid #666666; font-weight:bold; }
#ij > p:nth-child(3){margin:10px 0 10px 0; padding:10px 0 10px 0; font-size:14px; font-weight:normal; }
#ij > p:nth-child(4){text-align:center; }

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
	<div class="expediente">O. Z. A. c/ MAPFRE ART S.A. p/ accidente</div>
	<div class="fecha">07/05/2018</div>
	<div class="tribunal">SEXTA C&Aacute;MARA DEL TRABAJO -  Mendoza </div>
		
	<div id="ediOrigen">
		<div id="actualidad">	
			<p><a href="<?php echo $web; ?>" target='_blank' title="Actualidad Juridica"><span class="rojo">ACTUALIDAD JUR&Iacute;DICA</span></a> - <span class="cita rojo">C&oacute;digo Un&iacute;voco: 19607</span></p>	
			<p class="rojo">GUARDA CON FINES DE ADOPCI&Oacute;N A UN PARIENTE. Etapas del procedimiento. Declaraci&oacute;n en situaci&oacute;n de adoptabilidad. V&iacute;nculo filial paterno indeterminado. ENTREGA DIRECTA: Procedimiento iniciado durante la vigencia del C&oacute;digo Velezano. Determinaci&oacute;n del derecho aplicable. Art. 7 CCYC. Pretensos adoptantes no inscriptos en el RUAGA. Contralor judicial</p>
			<p><b>El Caso: </b>El a quo resolvi&oacute; declarar en situaci&oacute;n de adoptabilidad y otorgar la guarda con fines de adopci&oacute;n de una ni&ntilde;a de casi 3 a&ntilde;os de edad -con v&iacute;nculo filial paterno indeterminado-, a parientes con quienes conviv&iacute;a desde su tercera semana de vida, luego de la entrega directa que de la misma efectuara la progenitora (sobrina nieta y ahijada de bautismo de la pretensa guardadora). El procedimiento de marras se inici&oacute; durante la vigencia del C&oacute;digo Velezano, habi&eacute;ndose cumplimentado parte del mismo, al amparo de dicha normativa. </p>
			
			<div class="sumarios">
				<p>1. La guarda con fines de adopci&oacute;n, en el sistema del CCC, se ha dise&ntilde;ado   considerando que a la declaraci&oacute;n en situaci&oacute;n de adoptabilidad sigue su   discernimiento en favor de personas inscriptas en el Registro de   adoptantes (arg. arts. 609 inc. c), 612, 613 y 614 del CCC) prohibiendo   la entrega directa en guarda (art. 611 CCC) excepto que se compruebe   judicialmente que la elecci&oacute;n de los progenitores se funda en la   existencia de un v&iacute;nculo de parentesco.</p>
				<p>2. Tanto en los t&eacute;rminos del art. 316 in fine, del CC como en los t&eacute;rminos   del actual art. 612 del CCC, la guarda con fines de adopci&oacute;n exige la   intervenci&oacute;n del juez otorg&aacute;ndola. De este modo, resulta que por virtud   del art. 7 del CCC corresponde aplicar inmediatamente el texto vigente a   la plataforma f&aacute;ctica para determinar si puede o no acogerse la   pretensi&oacute;n articulada.</p>
		  </div><!--class=sumarios-->
		</div>	
		
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo cita">AAA91E</span></p>
			<p class="celeste">PRESTACIONES DINERARIAS. Esta interesante sentencia de Mendoza conceptualiza a los accidentes &ldquo;in itinere&rdquo; y, en particular, al alcance que poseen las consecuencias resarcitorias derivadas de ellos. </p>
			<p>Autos n&deg; 150.750 &ndash; &ldquo;O. Z, A, c/ MAPFRE ART S.A. p/ accidente&rdquo; - SEXTA C&Aacute;MARA DEL TRABAJO DE MENDOZA (MENDOZA) &ndash; 07/05/2018</p>
			<div class="sumarios">
				<p class="azul">RIESGOS DEL TRABAJO. ACCIDENTE IN ITINERE. Conceptualizaci&oacute;n. Incapacidad permanente, parcial y definitiva. Normativa aplicable. Consecuencias reparatorias que s&oacute;lo pueden quedar alcanzadas por el resarcimiento tarifado, normado por la Ley 24557. PRESTACIONES DINERARIAS. Hecho que est&aacute; fuera de la esfera de control del empleador </p>
				<p>&ldquo;(&hellip;) si nos valemos de la conceptualizaci&oacute;n legal el accidente &quot;in-it&iacute;nere&quot; es el que sufre una persona en el trayecto que va desde su domicilio hasta el lugar de trabajo y viceversa. El instituto fue enriquecido por la ley 24.557 que recept&oacute; de manera expresa que el itinerario pod&iacute;a ser modificado por razones de estudio, concurrencia a otro empleo o atenci&oacute;n de un familiar enfermo, debiendo el trabajador comunicar por escrito a su empleador tales circunstancias, a fin de que &eacute;ste a su vez comunique a la ART a los fines que la modificaci&oacute;n del itinerario obtenga la cobertura legal. En virtud de esta conceptualizaci&oacute;n para la configuraci&oacute;n del accidente &quot;in-it&iacute;nere&quot; bastar&aacute; probar, al decir V&aacute;zquez Vialard (Derecho del Trabajo, J.S.S. BS. AS., Astrea, T. II, p&aacute;g. 460) la relaci&oacute;n laboral y la relaci&oacute;n entre &eacute;sta y el evento da&ntilde;oso.&rdquo;</p> <p>&ldquo;De lo analizado y atento a las prescripciones legales citadas, debe concluirse a favor de la existencia del hecho accidental calificable como in itinere, cuyas consecuencias reparatorias s&oacute;lo pueden quedar alcanzadas por el resarcimiento tarifado normado por la ley 24.557 bajo la denominaci&oacute;n de prestaciones dinerarias, por tratarse de un hecho que est&aacute; fuera de la esfera de control del empleador, quien est&aacute; impedido de prevenir su acaecimiento (art. 39 inc. 3, 4 y 5 L.R.T.).&rdquo; </p>
		  </div>
	  </div>	
		
		<div id="erreius">
			<p><a href="<?php echo $web; ?>" title="Erreius" target="_blank"><img src="editoriales/images/erreius-logo-gris.png" alt="Erreius" width="70"></a> - <span class="cita">
Cita digital: IUSJU000000</span></p>
			<p>Se hace lugar a la demanda interpuesta y se condena al Gobierno de la Ciudad de Buenos Aires a indemnizar a la actora (ama de casa) por los da&ntilde;os y perjuicios que habr&iacute;a sufrido en virtud del accidente ocurrido en la v&iacute;a p&uacute;blica en momentos en que se encontraba cruzando una calle cuando involuntariamente introdujo su pierna derecha en un agujero que presentaba la tapa met&aacute;lica de un sumidero destruido.</p>
			
			<div class="sumarios">
				<p>PRUEBA ANTICIPADA <br>Admisibilidad. Apreciaci&oacute;n judicial <br>Las medidas de prueba anticipada no deben ser permitidas m&aacute;s all&aacute; de lo estrictamente necesario, pues -de otro modo- podr&iacute;an quedar comprometidos los principios de igualdad y lealtad, al procurarse una de las partes informaciones por la v&iacute;a jurisdiccional sin la plenitud del contradictorio. As&iacute;, solo si se comprueba que la parte que la propone est&aacute; expuesta a perder la prueba o que esta pueda resultar imposible o muy dificultosa en el per&iacute;odo de prueba, se debe admitir la producci&oacute;n anticipada.</p>
				<p>PRUEBA ANTICIPADA <br>Admisibilidad. Apreciaci&oacute;n judicial <br>Las medidas de prueba anticipada no deben ser permitidas m&aacute;s all&aacute; de lo estrictamente necesario, pues -de otro modo- podr&iacute;an quedar comprometidos los principios de igualdad y lealtad, al procurarse una de las partes informaciones por la v&iacute;a jurisdiccional sin la plenitud del contradictorio. As&iacute;, solo si se comprueba que la parte que la propone est&aacute; expuesta a perder la prueba o que esta pueda resultar imposible o muy dificultosa en el per&iacute;odo de prueba, se debe admitir la producci&oacute;n anticipada.</p>
		  </div>
			
		</div>
		
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><span class="rojo">IJ Editores</span></a> - <span class="cita rojo">Cita: IJ-XDIII-219</span></p>
			<p><label>Voces: </label>Daño - Eximentes de la Responsabilidad - Deber de Seguridad - Responsabilidad del Banco</p>
			<p class="centro";><img src="SC/ij.png" alt="cuantificaci&oacute;n"></p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<ul>
				  <li> Corresponde condenar a un banco a indemnizar por da&ntilde;os a un cliente   que fue asaltado y herido luego de extraer dinero en una de sus   sucursales, en tanto se acredit&oacute; que el accionante fue <em>marcado</em>&nbsp;cuando   extra&iacute;a efectivo dentro del establecimiento y lo siguieron hasta la   empresa en la que trabajaba, por lo que el banco desatendi&oacute; su deber de   seguridad, ya que el hecho de no advertir que alguien deambulara por el   lugar sin destino concreto fue un eslab&oacute;n no menor en el iter delictivo   que concluy&oacute; en el lamentable hecho, m&aacute;xime cuando la modalidad de robo   empleada por los delincuentes no puede ser alegada como un hecho   imprevisible por la accionada, pues resulta de p&uacute;blico conocimiento que   existen bandas que, aprovech&aacute;ndose justamente de las falencias de las   entidades bancarias, ingresan a las sucursales con el &uacute;nico objetivo de <em>marcar</em>&nbsp;a los clientes para luego asaltarlos.</li>
			  </ul>
				<br>
                <ul>
                  <li> El banco privado, como profesional y protagonista de la planificaci&oacute;n   de sus funciones, se encuentra impedido de alegar, en general, el caso   fortuito o de fuerza mayor como situaciones de imprevisi&oacute;n, dado que   debe realizar una mayor evaluaci&oacute;n de riesgos, lo que le permite   advertir los inconvenientes funcionales propios de su actividad, como   que cuando cualquier persona pod&iacute;a observar los movimientos de los   clientes en la caja de la sucursal, un atraco a la salida del banco   resulta previsible.</li>
                </ul>
                <br>
                <ul>
                  <li> El asalto a mano armada, luego de la salida de un banco, aun cuando   &eacute;ste ocurra a distancia del mismo no configura por s&iacute; solo una   circunstancia eximente de responsabilidad, sobre todo teniendo en cuenta   la frecuencia de este tipo de hechos, que los torna previsibles. Para   considerar configurado un eximente, debe tratarse de situaciones   excepcionales; por ejemplo, hechos de vandalismo, robos en banda, que   son hechos abruptos y extraordinarios que no pueden resistirse.</li>
                </ul>
                <p>&nbsp;</p>
			
		  </div>
		</div>
		
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ </span></p>
			<p class="azul">DAÑOS Y PERJUICIOS - MÉDICOS - RESPONSABILIDAD MÉDICA - CÓDIGO CIVIL Y COMERCIAL DE LA NACIÓN - PERSONA RECIÉN NACIDA - RESPONSABILIDAD CIVIL - NEGLIGENCIA</p>
			<p>Se rechaza la demanda por deficiente atención médica de un recién nacido ya que no resulta posible tener por acreditado que la sepsis que sufrió fue provocada por la canalización umbilical.</p>
			<p class="centro">Cuadro Cuantificatorio<br>&nbsp;<br><img src="/fallos/01CC03/52248.png" border="0"  ></p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Corresponde rechazar la demanda por los da&ntilde;os y perjuicios   derivados de la deficiente atenci&oacute;n m&eacute;dica de un reci&eacute;n nacido, ya que   no se ha logrado acreditar que la canalizaci&oacute;n umbilical deriv&oacute; en la   sepsis del paciente ni que el tratamiento antibi&oacute;tico que se le brind&oacute;   haya sido incorrecto y se demostr&oacute; la absoluta necesariedad de tal   pr&aacute;ctica en virtud de que era urgente encontrar una v&iacute;a apta para   suministrar los medicamentos que requer&iacute;a el paciente a los fines de su   recuperaci&oacute;n. <br><br>
				  2.-En materia de responsabilidad profesional   m&eacute;dica, el galeno debe poner a disposici&oacute;n del paciente todos los medios   a su alcance, sus conocimientos, sus habilidades y los cuidados   requeridos por el cuadro de la enfermedad, para lograr su curaci&oacute;n o   mejor&iacute;a, lo que incluye un diagn&oacute;stico correcto y una terap&eacute;utica   eficaz, desde el momento en que se inicia su relaci&oacute;n hasta su   extinci&oacute;n. <br></p>
			</div>
		</div>
			
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 5057/18</span></p>	
			<div class="sumarios">
				<h4>Alimentos</h4>
				<p>Resulta   ser un elemento dirimente a los fines de dilucidar si el rubro   vi&aacute;ticos/vianda debe ser o no incluido en la base de c&aacute;lculo para   establecer la cuota alimentaria, analizar si el pago de dicho &iacute;tem en   rigor resulta un recurso para "disfrazar" el salario, esto es, si las   sumas pagadas resultan acordes o no para cubrir los gastos a los que   est&aacute;n destinadas (alojamiento, comidas, etc.), dependiendo ello de las   especiales circunstancias de cada caso particular, debiendo tambi&eacute;n   analizarse la implicancia que tiene adoptar una u otra soluci&oacute;n en el   monto final de la cuota. Y en autos, de los bonos y liquidaciones de   haberes acompa&ntilde;ados, surge que el demandado se desempe&ntilde;a como personal   administrativo -Jefe de Divisi&oacute;n Administrativa I, prestando servicios   en la Secretar&iacute;a T&eacute;cnica; que el importe por vi&aacute;ticos se encuentra   incorporado al salario como un adicional m&aacute;s, sin exigir rendici&oacute;n de   cuentas por los gastos efectivamente realizados. Por ende, no   corresponde excluirlo de la base de c&aacute;lculo, toda vez que el interesado   no ha invocado ni probado que para desarrollar su trabajo deba   trasladarse o hacerlo en horarios en los que sufrague gastos de comida   y/o habitaci&oacute;n de su bolsillo.</p>
			</div>
			
			
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		

		

		
<div id="texto" class="datos">
	<p> <b>Autos n&deg; 150.750 &ndash; &ldquo;O. Z, A, c/ MAPFRE ART S.A. p/ accidente&rdquo; - SEXTA C&Aacute;MARA DEL TRABAJO DE MENDOZA (MENDOZA) &ndash; 07/05/2018</b> </p>
<p align="justify"> </p>
 <p>En la Ciudad de Mendoza, a siete d&iacute;as del mes de mayo de dos mil dieciocho, se re&uacute;nen en la Sala de Acuerdos del Tribunal los Sres. Jueces de la Excma. C&aacute;mara Sexta del Trabajo, los Dres. ELIANA LIS ESTEBAN, CESAR AUGUSTO RUMBO y DIEGO F. CISILOTTO BARNES, con el objeto de dictar sentencia definitiva en los autos N&deg; 150.750, caratulados &ldquo;O. Z A C/MAPFRE ART SA P/ACCIDENTE&rdquo;, de los cuales: </p>
 <p>RESULTA: </p>
 <p>Que la Sra. Z A O comparece ante el Tribunal a fs. 12/16, por medio de apoderado, interpone formal demanda contra MAPFRE A.R.T. S.A., y plantea reclamo sist&eacute;mico por secuelas incapacitantes derivadas de patolog&iacute;as psicof&iacute;sicas, que ser&iacute;an consecuencia de accidente de trabajo in itinere sufrido mientras se dirig&iacute;a a cumplir funciones para su empleador, por la suma de $ 95.122,35 o lo que en m&aacute;s o en menos resulte de la prueba de autos, con m&aacute;s sus intereses y costas. </p>
 <p>Se&ntilde;ala que su mandante se desempe&ntilde;a en relaci&oacute;n de dependencia para AKROMEDICA SRL, prestadora de servicios de salud -ex&aacute;menes preocupacionales a choferes de taxi-, en la que cumple tareas de empleada de maestranza y tareas de limpieza, de lunes a s&aacute;bados de 7 a 12 horas. </p>
 <p>Indica que para fecha 12.12.2013, en oportunidad en que se dirig&iacute;a a su trabajo en bicicleta por calle Segundo Sombra de Godoy Cruz, perdi&oacute; la estabilidad en una bajada y cay&oacute; golpe&aacute;ndose la cabeza y en el brazo izquierdo, provocando excoriaciones y un corte de 2 puntos en cuero cabelludo. Que fue auxiliada en el lugar y la trasladaron al Hospital Lagomaggiore donde le realizaron placas radiogr&aacute;ficas, tomograf&iacute;a computada y le realizaron sutura. Que fue derivada a la ART donde le realizaron nuevas placas radiogr&aacute;ficas, resonancia magn&eacute;tica de la cabeza y cervical y le indican fisioterapia. Que, como consecuencia de la ca&iacute;da, presenta al examen m&eacute;dico cefaleas pertinaces, mareos, trastornos delsue&ntilde;o, labilidad emocional, irritabilidad, trastornos de car&aacute;cter, miedo, somnolencias, cervicobraquialgia, contracturas en masas musculares paravertebrales cervicales, limitaci&oacute;n funcional a la movilizaci&oacute;n activa y pasiva de cuello y dolor en miembro superior izquierdo. Que todo ello le genera un grado de incapacidad del 18%. </p>
 <p>Liquida el reclamo y ofrece prueba. Funda en derecho y en especial solicita la inconstitucionalidad de los arts. 8, 21, 22 y 46 de la LRT. </p>
 <p>Corrido el traslado de ley, a fs. 28/37 se presenta, por apoderado, GALENO ART S.A., absorvente de MAPFRE ARGENTINA ART S.A.. Reconoce vigencia de contrato de afiliaci&oacute;n. Reconoce que la actora realiz&oacute; la denuncia ante la aseguradora por el accidente de trabajo del 12/12/2013 ingresando bajo el siniestro N&deg; 1796293. Que recibida la denuncia se traslad&oacute; al actor al prestador m&eacute;dico de la ART donde se le brindaron las prestaciones m&eacute;dicas y farmac&eacute;uticas del caso hasta el alta m&eacute;dica. Realiza negativas. Cuestiona la relaci&oacute;n de causalidad entre las secuelas reclamadas por el accionante y el accidente sufrido. Contesta planteos de inconstitucionalidad. Impugna certificado m&eacute;dico acompa&ntilde;ado, as&iacute; como porcentaje de incapacidad y liquidaci&oacute;n. Ofrece prueba. </p>
 <p>A fs. 39 el actor contesta vista del art. 47 CPL y solicita auto de admisi&oacute;n de pruebas. </p>
 <p>A fs. 41 obra dictamen del Sr. Fiscal de C&aacute;maras. </p>
 <p>A fs. 42 luce resoluci&oacute;n respecto a la competencia de este Tribunal. </p>
 <p>A fs. 45 luce auto de admisi&oacute;n de pruebas. </p>
 <p>A fs 47 se tiene por fracasada la instancia conciliatoria. </p>
 <p>A fs. 61/64 es acompa&ntilde;ado informe pericial psicol&oacute;gico, siendo observado por la actora a fs. 70/71. A fs. 74 contesta el licenciado. </p>
 <p>A fs. 66/68 encontramos informe pericial m&eacute;dico. </p>
 <p>A fs. 89/98 son acompa&ntilde;adas copias de recibos de sueldo por parte de la empleadora AKROMEDICA S.R.L.. </p>
 <p>A fs 104 y 121/124 contesta oficio HOSPITAL LUIS C. LAGOMAGGIORE. </p>
 <p>A fs. 131 luce constancia de celebraci&oacute;n de audiencia de vista de causa. </p>
 <p>A fs. 133 se incorpora informe obtenido de p&aacute;gina web de SRT. </p>
 <p>A fs. 134 son llamados los autos para el dictado de sentencia. </p>
<p>CONSIDERANDO: </p>
 <p>Que, previo a realizar el an&aacute;lisis de las cuestiones sometidas a juzgamiento y resolver sobre las mismas, debo referirme a planteos de inconstitucionalidad realizados por las partes, as&iacute; como establecer&eacute; el plexo probatorio con que cuento, y la validez de los mismos. </p>
 <p>Ello as&iacute;, y en atenci&oacute;n al esbozo realizado por la actora respecto a la pretendida inconstitucionalidad del art. 46 de la L.R.T., que hacen a la competencia de este Tribunal, previo a todo, y en virtud de compartir plenamente los fundamentos consagrados por la Suprema Corte de Justicia de Mendoza en &ldquo;Castillo &Aacute;ngel Santos c/Cer&aacute;mica Alberdi S.A.&rdquo; y por la Corte Federal in re &ldquo;Castillo &Aacute;ngel Santos&rdquo; Fallos 327:3610, y en &ldquo;Obreg&oacute;n Francisco V&iacute;ctor c/Liberty ART&rdquo;, DT 2012-7, 1865, a los que me remito en honor a la brevedad, entiendo que corresponde hacer lugar a dicho planteo y, en consecuencia, abocarme a la resoluci&oacute;n de la presente causa; ello en consonancia por lo ya resuelto por el Tribunal a fs. 42. </p>
 <p>Que, seg&uacute;n la teor&iacute;a cl&aacute;sica del &ldquo;onus probandi&rdquo; (art. 179 C.P.C. &ndash; art. 108 C.P.L.) sobre la distribuci&oacute;n de las cargas probatorias, el actor debe acreditar los hechos constitutivos en los que funda su pretensi&oacute;n, as&iacute; como el demandado debe demostrar los hechos impeditivos o extintivos en que argumenta su defensa o resistencia. Ello, sin perjuicio de aplicar tambi&eacute;n la &ldquo;teor&iacute;a de las cargas din&aacute;micas de las pruebas&rdquo; a la que adhiere quien suscribe en determinadas cuestiones controvertidas del pleito judicial. </p>
 <p>Que, al momento de an&aacute;lisis sobre las cuestiones sometidas a resoluci&oacute;n, me detendr&eacute; solo en aquella prueba que considere &uacute;til, pertinente y relevante para dirimir las cuestiones contenciosas de este juicio, siguiendo con ello la doctrina de la Suprema Corte de Justicia de la Provincia (Expte. 58.693 &ldquo;Portillo H&eacute;ctor y otro en J. Lledo Raul Vicente c. H&eacute;ctor Portillo y otro p/Ord. s/Inc.&rdquo;, 15.12.95, L.S. 262-158 y Expte. 53.573 &ldquo;Cerda H&eacute;ctor E en J. Cerda H.E. c. Jockey Club Mendoza p/Ord s/Inc.&rdquo;, 26.05.94, L.S. 245-397). </p>
 <p>Que, dicho esto, paso a considerar la prueba rendida en autos, a saber: </p>
 <p>1.- Prueba Instrumental: copia DNI del actor (fs 3), informe m&eacute;dico de parte (fs 6), infomre de atenci&oacute;n m&eacute;dica inicial (fs 7), recibos de sueldo (fs 4, 8/11, 91/98), historial de accidentes del actor (fs. 133). </p>
 <p>2.- Prueba Pericial: - M&eacute;dica: informe incorporado a fs. 66/68. - Psicol&oacute;gica: informe incorporado a fs. 61/64, siendo observado por la actora a fs. 70/71, contestando el licenciado a fs. 74. </p>
 <p>3.- Prueba Informativa: - A fs. 89/98 AKROMEDICA SRL acompa&ntilde;a legajo personal y copias de recibos de sueldo de la actora. - A fs 104 y 121/124 contesta oficio HOSPITAL LUIS C. LAGOMAGGIORE y acompa&ntilde;a historia cl&iacute;nica de la actora. </p>
 <p>Conforme a ello, habiendo sido realizadas las aclaraciones previas, y en los t&eacute;rminos en que ha quedado trabada la litis y de conformidad con lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 69 del C.P.L., este Tribunal se plantea las siguientes cuestiones objeto de resoluci&oacute;n: </p>
<p>PRIMERA CUESTION: Existencia de la relaci&oacute;n laboral. Relaci&oacute;n de Aseguramiento. </p>
 <p>SEGUNDA CUESTION: Procedencia de la indemnizaci&oacute;n reclamada. </p>
 <p>TERCERA CUESTION: Costas. </p>
<p>A LA PRIMERA CUESTION: </p>
<p>La relaci&oacute;n laboral invocada por la actora no ha sido objeto de un expreso desconocimiento por parte de la demandada en su responde en los t&eacute;rminos del art. 168, inc. 1) C.P.C. (art. 108 C.P.L.), esto es, dando raz&oacute;n de sus dichos, motivo por el cual se torna operativa la presunci&oacute;n adjetiva que emana de dicha norma de rito sobre su veracidad. </p>
 <p>M&aacute;s a&uacute;n, la relaci&oacute;n dependiente alegada por el contendiente, se encuentra reconocida por la accionada de los t&eacute;rminos vertidos en los cap&iacute;tulos IV y V de su contestaci&oacute;n de demanda. </p>
 <p>En consecuencia, y no siendo este un hecho controvertido entre las partes, tengo por acreditado en autos la existencia misma de la relaci&oacute;n laboral esgrimida por el actor con su empleador. Adem&aacute;s, ello es lo que resulta de la prueba instrumental agregada a fs. 4, 8/11, 91/98 (recibos de sueldo), 7 (informe de atenci&oacute;n m&eacute;dica inicial) y 89/90 (legajo personal), as&iacute; como del informe incorporado a fs. 133. </p>
 <p>Del mismo modo, la vigencia del contrato de afiliaci&oacute;n suscripto entre el principal del actor y la demandada ha sido expresamentei reconocido por esta en el mencionado cap&iacute;tulo IV, raz&oacute;n por la cual, no siendo este tampoco un hecho controvertido entre los litigantes, tengo por demostrado en la especie que entre el empleador del demandante y la accionada, exist&iacute;a un contrato de afiliaci&oacute;n en los t&eacute;rminos de la Ley 24.557 que las vinculaba jur&iacute;dicamente conforme dicho cuerpo legislativo. Ello se ve reforzado a partir de la prueba instrumental que luce a fs. 7, 133. </p>
 <p>ASI VOTO. </p>
 <p>Los Dres. ELIANA LIS ESTEBAN y CESAR AUGUSTO RUMBO dijeron que por sus fundamentos adhieren al voto que antecede del Dr. DIEGO F. CISILOTTO BARNES. </p>
<p>A LA SEGUNDA CUESTION: </p>
 <p>En su escrito inicial la Sr. Z A O. promueve demanda sist&eacute;mica contra MAPFRE ART SA (hoy GALENO ART SA), en virtud de la existencia de incapacidad producto de accidente de trabajo &ldquo;in itinere&rdquo; acaecido el d&iacute;a 12/12/2013 en momentos de dirigirse hacia su trabajo por calle Segundo Sombra de Godoy Cruz, alrededor de las 06.30 horas, en que perdi&oacute; el dominio de su bicicleta, cayendo y golpe&aacute;ndose la cabeza y el brazo izquierdo. As&iacute; indica que el siniestro le produjo grado incapacitante del 18% de la total obrera a consecuencia de las patolog&iacute;as psicof&iacute;sicas sufridas. </p>
 <p>Por su parte, GALENO A.R.T. S.A. procedi&oacute; a otorgar prestaciones m&eacute;dicas y tratamientos de rehabilitaci&oacute;n hasta el alta m&eacute;dica sin incapacidad del actor y, al contestar demanda, cuestiona la existencia de secuelas incapacitantes y del nexo de causalidad entre las patolog&iacute;as denunciadas y el accidente relatado. </p>
 <p>Entonces y de lo antedicho surge que la discusi&oacute;n se encuentra centrada en: a) la existencia del da&ntilde;o indemnizable: ocurrencia del accidente &ldquo;in itinere&rdquo;, las patolog&iacute;as denunciadas por el actor, la etiolog&iacute;a o el origen laboral o inculpable de las dolencias que lo afectan, y el porcentaje de incapacidad correspondiente; b) la legislaci&oacute;n aplicable; c) en el monto de la indemnizaci&oacute;n pertinente; y d) intereses. Se tratar&aacute;n a continuaci&oacute;n. </p>
 <p>a) La existencia del da&ntilde;o indemnizable: Las pretensiones resarcitorias perseguidas en la acci&oacute;n, de naturaleza tarifaria y apoyadas en la ley 24.557 y su modificatoria ley 26.773, acusan como antecedente el accidente de trabajo que O. dice haber protagonizado en fecha 12/12/2013, a las 06:30 hs aproximadamente, en oportunidad que se dirig&iacute;a hacia su trabajo, en su bicicleta, cuando cae al suelo, y se golpea en cabeza y brazo izquierdo caus&aacute;ndole severas lesiones que la incapacitan en un 18% de la t.o.. </p>
 <p>Como se adelant&oacute;, la ART accionada al contestar demanda se opone a la procedencia de la acci&oacute;n en atenci&oacute;n a que cumpli&oacute; acabadamente con las obligaciones a su cargo hasta el alta m&eacute;dica sin incapacidad. </p>
 <p>Ahora, y a partir de las posiciones asumidas por las partes en el proceso y las probanzas sustanciadas, puedo afirmar lo siguiente: </p>
 <p>*Que O. cumple funciones para la empresa AKROMEDICA S.R.L. como &ldquo;maestranza&rdquo; desde el 05/06/2013. Ello es lo que surge de los recibos de haberes acompa&ntilde;ados al proceso, los cuales no han sido debidamente desconocidos por la demandada, as&iacute; como de su legajo personal aportado a fs. 89. </p>
 <p>*Que el d&iacute;a 12/12/2013, aproximadamente a las 06.30 horas, la Sra. O. sufri&oacute; un accidente de trabajo &ldquo;in itinere&rdquo;, en oportunidad de dirigirse a su lugar de trabajo en bicicleta, cuando perdi&oacute; el control cayendo al suelo golpe&aacute;ndose cabeza y brazo izquierdo. </p>
 <p>Desde ya destaco que la existencia del accidente denunciado por la actora, no ha sido desconocida por parte de la ART demandada al momento de contestar demanda, as&iacute; como tampoco en forma previa y extraprocesalmente, por lo que he de considerarlo una cuesti&oacute;n no controvertida. </p>
 <p>Ahora, si nos valemos de la conceptualizaci&oacute;n legal el accidente "in-it&iacute;nere" es el que sufre una persona en el trayecto que va desde su domicilio hasta el lugar de trabajo y viceversa. El instituto fue enriquecido por la ley 24.557 que recept&oacute; de manera expresa que el itinerario pod&iacute;a ser modificado por razones de estudio, concurrencia a otro empleo o atenci&oacute;n de un familiar enfermo, debiendo el trabajador comunicar por escrito a su empleador tales circunstancias, a fin de que &eacute;ste a su vez comunique a la ART a los fines que la modificaci&oacute;n del itinerario obtenga la cobertura legal. </p>
 <p>En virtud de esta conceptualizaci&oacute;n para la configuraci&oacute;n del accidente "in-it&iacute;nere" bastar&aacute; probar, al decir V&aacute;zquez Vialard (Derecho del Trabajo, J.S.S. BS. AS., Astrea, T. II, p&aacute;g. 460) la relaci&oacute;n laboral y la relaci&oacute;n entre &eacute;sta y el evento da&ntilde;oso. </p>
 <p>Pero en raz&oacute;n de que el accidente "in-it&iacute;nere" acontece fuera de las posibilidades del control directo del empleador, la relaci&oacute;n de causalidad entre el accidente y el trabajo, debe apreciarse con criterio estricto y recae como peso probatorio sobre quien lo invoca como hecho eficiente productor de consecuencias indemnizatorias a trav&eacute;s de pruebas concretas y terminantes. </p>
 <p>As&iacute; lo ha sostenido acertada y pac&iacute;ficamente la doctrina y la jurisprudencia (C.N.A.T. Sala VIII, "D.T." 1.987-A-437; Sala II, "D.T." 1.986-A-425).- </p>
 <p>En virtud de ello, y como ya ha sido manifestado anteriormente por este Tribunal (en autos N&ordm; 26.958, caratulados: "VILLEGAS VERONICA C/ LA SEGUNDA ART S.A. P/ ACCIDENTE" entre otros), debe surgir de la interpretaci&oacute;n de los hechos la certeza que se cumplen los siguientes requisitos: a)- concordancia cronol&oacute;gica: o sea que el hecho se produce en el recorrido habitual realizado por el trabajador, sin haberlo interrumpido, b)- concordancia topogr&aacute;fica: que el recorrido habitual no sea alterado por motivos particulares, respetando el trayecto "normal" y c) elemento etiol&oacute;gico: que la v&iacute;a elegida no haya sido interrumpida por un inter&eacute;s particular (a excepci&oacute;n de los que recepta la L.R.T. y que se hayan efectuado las comunicaciones exigidas por la norma).- </p>
 <p>Estos extremos que lo tipifican no requirieron probanza en el proceso en raz&oacute;n del reconocimiento expreso de la accionada conforme a lo actuado a partir de la denuncia y que culminan con la aceptaci&oacute;n del siniestro y el otorgamiento de prestaciones m&eacute;dicas y dinerarias, seg&uacute;n dan cuenta las constancias de fs. 7 y el informe de fs. 133, as&iacute; como del propio reconocimiento de la accionada. </p>
 <p>Por otro lado, la ocurrencia del accidente y de las lesiones sufridas tambi&eacute;n resulta corroborada a partir de la historia cl&iacute;nica aportada por Hospital LAGOMAGGIORE a fs 122/124. </p>
 <p>En este sentido se puede citar un antiguo fallo de la C.F.S.S. (30/11/98) extra&iacute;do del libro del Dr. Luis Enrique Ramirez &ldquo;Riesgos del Trabajo- Manual Pr&aacute;ctico&rdquo; pag. 213. En este caso sometido a juzgamiento est&aacute; acreditado que el accidente fue oportunamente denunciado a la demandada y que la misma otorg&oacute; prestaciones m&eacute;dicas y evalu&oacute; la incapacidad, como se puso de resalto ut-supra, no obra en este proceso constancia del rechazo del siniestro conforme lo establece el decreto reglamentario 491/97, sino por el contrario su aceptaci&oacute;n. Este criterio ha sido ratificado a trav&eacute;s del dictado del reciente Dec.n&deg;1475/15 (art.1 y 2) que modifica el tr&aacute;mite normado por el Dec. n&deg; 717/96. </p>
 <p>Destaco que en el informe de SRT de fs 133 consta la denuncia del siniestro, y que el mismo gener&oacute; en la actora una ILT de 8 d&iacute;as, hasta su alta m&eacute;dica en fecha 20/12/2013. </p>
 <p>De lo analizado y atento a las prescripciones legales citadas, debe concluirse a favor de la existencia del hecho accidental calificable como in-it&iacute;nere, cuyas consecuencias reparatorias s&oacute;lo pueden quedar alcanzadas por el resarcimiento tarifado normado por la ley 24.557 bajo la denominaci&oacute;n de prestaciones dinerarias, por tratarse de un hecho que est&aacute; fuera de la esfera de control del empleador, quien est&aacute; impedido de prevenir su acaecimiento (art. 39 inc. 3, 4 y 5 L.R.T.). </p>
 <p>En conclusi&oacute;n, de las probanzas valoradas, orientadas e iluminadas por los principios de buena fe procesal, teor&iacute;a de los actos propios y la interpretaci&oacute;n m&aacute;s favorable al trabajador, sumado al hecho de los reconocimientos expresos realizados por la demandada, conducen a un razonamiento adecuadamente l&oacute;gico que habilita al sentenciante a confirmar los extremos denunciados por el actor en relaci&oacute;n a la ocurrencia del accidente de trabajo &ldquo;in itinere&rdquo; sufrido el 12/12/2013. </p>
 <p>Es decir, de las probanzas de autos, surge claramente que el actor ha pretendido una reparaci&oacute;n fundada en un hecho s&uacute;bito y violento &ndash;art&iacute;culo 6.1 L.R.T.- que aconteci&oacute; en el mes de DICIEMBRE de 2013. Dicho hecho, y no otro, fue el disparador del funcionamiento de las prestaciones de la ley 24.557, en un claro supuesto donde la ART asumi&oacute; la cobertura y las prestaciones correspondientes. </p>
 <p>Pretender ahora, luego de haber reconocido y aceptado el siniestro, y haber otorgado las prestaciones hasta el alta m&eacute;dica, tal como la misma accionada confiesa, eximirse de las consecuencias de aquel, violentar&iacute;a un principio liminar del Derecho, que esta Judicatura no puede avalar: &ldquo;venire contra factum proprium non valet&rdquo;. Este es el criterio ya sentado por nuestra S.C.J. de Mendoza, en causa N&deg; 107.779, caratulada: &ldquo;LUCERO, JUAN DOMINGO EN J&deg;: 17.832 &ldquo;LUCERO, JUAN DOMINGO C/ PROVINCIA ART P/ ACCIDENTE S/ INC. &ndash;CAS.&rdquo;, con el voto preopinante del Dr. Adaro. </p>
 <p>Por lo expuesto considero que la existencia del accidente de fecha 12/12/2013, con los alcances dispuestos por el trabajador en su demanda, no es un hecho controvertido en autos. </p>
 <p>* Que de las constancias de demanda y su contestaci&oacute;n, as&iacute; como de la constancia de atenci&oacute;n m&eacute;dica inicial de fs 7 y del informe de fs. 133, surge que existi&oacute; denuncia de siniestro, correspondiente aceptaci&oacute;n y que la ART cumpli&oacute; con las obligaciones a su cargo, hasta el alta m&eacute;dica del d&iacute;a 20/12/2013. </p>
 <p>* Que el informe m&eacute;dico agregado como prueba en este proceso fue extendido por el Dr. Soto en fecha 23/01/2014 y diagnostica: &ldquo;cefaleas pertinaces, mareos, trastornos del sue&ntilde;o, labilidad emocional, irritabilidad, trastornos del car&aacute;cter, miedo, somnolencias, cervicobraquialgia, contracturas en masas musculares paravertebrales cervicales, limitaci&oacute;n funcional a la movilizaci&oacute;n activa y pasiva de cuello y dolor en miembro superior izquierdo. ... Total de incapacidad: 18%. ...&rdquo; (fs. 6). </p>
 <p>Desde ya adelanto que considero que dicho certificado m&eacute;dico de parte presenta un valor probatorio relativo, requiriendo otros medios para poder generar convicci&oacute;n, ello en virtud de que, a mi entender, se trata de un instrumento en que la contraria no ha tenido intervenci&oacute;n ni participaci&oacute;n en su elaboraci&oacute;n ni en sus conclusiones y tampoco ha podido ejercer acto alguno de contralor en su confecci&oacute;n, reduciendo su valor probatorio en el proceso. </p>
 <p>* Que el informe pericial psicol&oacute;gico, elaborado por perito sorteado en autos y presentado a fs. 61/64 y 74 los d&iacute;as 25/03/2015 y 01/06/2015, concluye en que el actor &ldquo;no presenta incapacidad sobrevenida por el accidente padecido&rdquo; por cuanto &ldquo;no se pudo determinar la presencia de dapo ps&iacute;quico ni de perturbaciones psicol&oacute;gicas derivadas del accidente narrado en autos&rdquo;. </p>
 <p>La actora observ&oacute; el informe a fs. 70/71 solicitando que el profesional ampl&iacute;e su dictamen, en atenci&oacute;n a la posible existencia de diversos indicadores que surgir&iacute;an del mismo informe y que contrar&iacute;an la conclusi&oacute;n del licenciado. </p>
 <p>A su turno, a fs. 74, el perito ratifica su dictamen pericial incidando que si bien la actora manifesta rasgos depresivos, dentro de estructura normal-neurpotica, no implican el padecimiento de una psicosis. Refiere tambi&eacute;n que la accionada le manifest&oacute; que se encontraba realizando sesiones de psicoterapia, pero motivada por situaciones de &iacute;ndole famlliar ajenas al siniestro padecido. Que respeto a los estados neur&oacute;ticos de ansiedad que presenta la actora, son parte de rasgos de tipo nomral-neur&oacute;tico y no guardan relaci&oacute;n con el siniestro detallada en autos, sino que se manifiestan como rasgos estables presentes en su personalidad. Y que los rasgos depresivos y la ansiedad de tipo paranoide son aspectos que se observan como rasgos estables de su personalidad, preexistentes a lo acontecido en el accidente descripto. Concluyendo en que &ldquo;no se encuentra afecci&oacute;n alguna respecto al accidente padecido en autos&rdquo;. licenciado explica que no hay relaci&oacute;n con la edad, pero nada dice respecto a qu&eacute; debemos entender por episodio traum&aacute;tico. </p>
 <p>Todo ello me impide establecer el adecuado nexo de causalidad entre la patolog&iacute;a psiqui&aacute;trica que padece la accionante -de lo que no dudo-, con el accidente de trabajo que se encuentra en estudio. Es la misma perito quien lo refiere en reiteradas oportunidades, aclarando que todo es preexistente y se trata de rasgos propios de la personalidad de la demandante. </p>
 <p>Por lo que, y en total acuerdo con el dictamen pericial, sumado al hecho de la ausencia de otros antecedentes que permitan al menos suponer la presencia de lesi&oacute;n ps&iacute;quica alguna vinculada con el accidente -ya que la actora ni siquiera acompa&ntilde;&oacute; certificado psic&oacute;logico de parte que as&iacute; lo avale-, entiendo que la Sra. O. no padece da&ntilde;o psicol&oacute;gico vinculado con el accidente de trabajo del d&iacute;a 12/12/2013. </p>
 <p>* Que el informe pericial m&eacute;dico, elaborado por perito sorteado en autos y presentado a fs. 66/68 el d&iacute;a 25/03/2015, concluye en que el actor presenta&ldquo; * Cervicobraquialgia cr&oacute;nica bilateral con manifestaciones cl&iacute;nicas y alteraciones radiol&oacute;gicas moderadas, exageradas para la edad, 15% (15% de la total).- * Cicatrices viciosas no est&eacute;ticas en la mano y codo izquierdos 3% (4% de la total). ...&rdquo;. </p>
 <p>Destaco que dicho informe no fue cuestionado por las partes ni impugnado en los t&eacute;rminos del art. 193 CPC (art 108 CPL), motivo por el cual lo tengo por consentido, siguiendo con ello la postura asumida por la Corte Provincial en los autos N&deg; 99.373, &ldquo;Bodegas y Cavas de Weinert en J. 17.229 Socias Claudio A. c. Bodegas y Cavas de Weinert p/ Despido s/ Inc.&rdquo; de fecha 25-4-12, seg&uacute;n la cual: &ldquo;Ahora bien tenemos por un lado que&hellip; no impugn&oacute; debidamente la pericia, lo que en principio har&iacute;a ineficaces sus posteriores objeciones a la misma, conforme la teor&iacute;a de los actos propios y el principio de preclusi&oacute;n procesal&rdquo;. </p>
 <p>Considero que el experto ha fundado sus conclusiones en la anamesis practicada y en los estudios e informes m&eacute;dicos que obran en autos, estableciendo un diagn&oacute;stico, as&iacute; como su relaci&oacute;n de causalidad y el porcentaje invalidante determinado. </p>
 <p>Sin embargo, y a pesar de ello, deber&eacute; realizar algunas apreciaciones en atenci&oacute;n a lo que a cicatrices respecta. </p>
 <p>As&iacute;, n&oacute;tese que el baremo legal dispone, al tratar las lesiones en la piel, que para la evaluaci&oacute;n de las cicatrices, deber&aacute; remitirse a los cap&iacute;tulos correspondientes a la zona afectada. Luego, y consultado el baremo en la parte pertinente, nada dice al respecto, esto es no asigna grado incapacitante laboral alguno para las cicatrices en manos o codos. Raz&oacute;n por la cual, y en m&eacute;rito a lo dispuesto por el art. 9 ley 26.773 que prescribe la obligatoriedad del uso de los Decretos 658/96 y 659/96, el porcentaje determinado por el galeno para tales lesiones no ser&aacute; considerado. </p>
 <p>Destaco, tambi&eacute;n, que no ha sido acompa&ntilde;ado al proceso el examen preocupacional del que surjan antecedentes f&iacute;sicos que puedan ser considerados como preexistencias. </p>
 <p>Esta C&aacute;mara ha sostenido reiteradamente en otros pronunciamientos que los peritos &ndash;especialmente el m&eacute;dico- por sus conocimientos cient&iacute;ficos en sus respectivas materias y especialidades, pr&aacute;cticamente determinan la relaci&oacute;n causal, debiendo describir las tareas (en funci&oacute;n del relato del trabajador), efectos de las mismas en las dolencias; y es el juez quien establece la relaci&oacute;n de imputaci&oacute;n o atribuci&oacute;n de la responsabilidad jur&iacute;dica del empleador respecto a la indemnizaci&oacute;n del da&ntilde;o detectado. Para esta construcci&oacute;n jur&iacute;dica no puede prescindirse de la prueba del agente da&ntilde;oso: accidente de trabajo o tareas realizadas, siendo ello carga probatoria del trabajador que as&iacute; las denuncia como ejecutadas. S&oacute;lo y sobre la base de la acreditaci&oacute;n previa e imprescindible de estos extremos f&aacute;cticos adquirir&aacute; eficacia el dictamen pericial respecto de la relaci&oacute;n causal tareas y/o accidente, dolencias e incapacidad como ecuaci&oacute;n jur&iacute;dica sobre la cual se apoya la pretensi&oacute;n indemnizatoria. En conclusi&oacute;n sin la acreditaci&oacute;n de tales extremos el peritaje carece de eficacia a los efectos de fundar la sentencia, aun cuando el mismo sea v&aacute;lido e id&oacute;neo cient&iacute;ficamente. </p>
 <p>La misi&oacute;n del peritaje es contribuir a formar la convicci&oacute;n del juzgador, raz&oacute;n por lo cual el dictamen no tiene en principio efecto vinculante, salvo en aquellos casos en que as&iacute; lo exige la ley. Sin embargo, como lo tiene dicho pac&iacute;ficamente la doctrina y la jurisprudencia, el magistrado no puede apartarse arbitrariamente de la opini&oacute;n fundada del perito id&oacute;neo, en tanto la desestimaci&oacute;n de sus conclusiones ha de ser razonable y fundada, siendo imprescindible para ello contar con elementos de juicio que permitan concluir fehacientemente en el error o el inadecuado uso que el experto hubiese hecho de sus conocimientos t&eacute;cnicos o cient&iacute;ficos, de los que por su profesi&oacute;n se supone se encuentra dotada. </p>
 <p>Es decir que la prueba del hecho f&aacute;ctico y sus consecuencias, con suficiente fuerza convictiva, constituir&aacute; la materia de decisi&oacute;n por parte del juzgador, y a su vez &eacute;ste tendr&aacute; su apoyo en la consideraci&oacute;n del nexo causal que el perito, dando raz&oacute;n fundada cient&iacute;ficamente de sus conclusiones, sostenga en su informe. </p>
 <p>En esa inteligencia, la valoraci&oacute;n de todos los elementos expuestos precedentemente permite a esta judicatura establecer la necesaria e innegable conexidad entre el accidente de trabajo y las dolencias padecidas. </p>
 <p>Resultando, entonces, que las patolog&iacute;as derivadas del accidente de trabajo sufrido en oportunidad de cumplir con tareas prestadas para su empleador, por su composici&oacute;n f&aacute;ctico-jur&iacute;dica se erigen como contingencias cubiertas por el r&eacute;gimen legal especial, seg&uacute;n el art. 6 de la Ley de Riesgos del Trabajo. </p>
 <p>En consecuencia, habiendo probado el demandante con la prueba documental, informes m&eacute;dicos y peritaje correspondiente el &ldquo;adecuado&rdquo; nexo de causalidad entre el siniestro sufrido y las afecciones f&iacute;sicas que hoy lo afectan en su columna cervical, el mismo resulta acreedor a las prestaciones dinerarias de la L.R.T. que demanda en este pleito judicial, sin que por otra parte, la demandada haya demostrado mediante ninguna prueba rendida en el juicio la ruptura de dicho nexo &ldquo;adecuado&rdquo; de causalidad. </p>
 <p>En efecto, la demandada no ha acreditado la aludida inexistencia o ruptura del iter &ldquo;adecuado&rdquo; de causalidad entre el evento da&ntilde;oso y el padecimiento f&iacute;sico, por lo que corresponde la cobertura y atenci&oacute;n por parte de la ART. As&iacute;, no ha acompa&ntilde;ado, como dije, el examen m&eacute;dico preocupacional ni ex&aacute;menes m&eacute;dicos peri&oacute;dicos que permitan fundar o considerar que los padecimientos del actor sean ajenos al siniestro en estudio o que se trate de &ldquo;patolog&iacute;as de car&aacute;cter inculpables&rdquo;. </p>
 <p>En otros t&eacute;rminos, el actor ha probado los hechos constitutivos en los que fundament&oacute; su pretensi&oacute;n conforme las reglas &ldquo;cl&aacute;sicas&rdquo; del &ldquo;onus probandi&rdquo; (art. 179 C.P.C. &ndash; art. 108 C.P.L.), mientras que la demandada no ha logrado acreditar los hechos impeditivos o extintivos en los que sustent&oacute; su defensa o resistencia. </p>
 <p>En virtud de lo expuesto precedentemente, es que opino que es procedente el reclamo resarcitorio efectuado por el actor, en relaci&oacute;n a patolog&iacute;as en su columna cervical &ldquo;Cervicobraquialgia cr&oacute;nica bilateral con manifestaciones cl&iacute;nicas y alteraciones radiol&oacute;gicas moderadas&rdquo;-, toda vez que ha quedado acreditado la existencia de un da&ntilde;o susceptible de ser indemnizado (15% de ILDPP), que tiene vinculaci&oacute;n causal con el accidente de trabajo protagonizado el d&iacute;a 12/12/2013. </p>
 <p>Dicho todo esto, proceder&eacute; ahora a aplicar los factores de ponderaci&oacute;n, correspondiendo incrementar la incapacidad en un 1,5% (10% del 15%) por dificultad leve para la realizaci&oacute;n de tareas habituales y un 0,5% por el factor edad, entendiendo que no corresponde recalificaci&oacute;n. </p>
 <p>* En resumen: las dolencias antes descriptas &ndash; CERVICOBRAQUIALGIA CRONICA BILATERAL CON MANIFESTACIONES CL&Iacute;NICAS Y ALTERACIONES RADIOLOGICAS MODERADAS - determinan la presencia de una incapacidad parcial y permanente, vinculada exclusiva y directamente al evento da&ntilde;oso, graduada en un 17% (15% + 1,5% + 0,5%). </p>
 <p>b) Legislaci&oacute;n aplicable: Sobre el particular, debemos tener en cuenta que la fecha del accidente data del d&iacute;a 12/12/2013, la presentaci&oacute;n de demanda se corresponde al d&iacute;a 24/04/2014 y la fecha del informe pericial de autos es 25/03/2015. </p>
 <p>Conforme a ello no cabe duda que resulta procedente la aplicaci&oacute;n de la ley 26.773, ya que la misma &ndash;como expresamente lo prev&eacute; en su texto- es aplicable a las contingencias cuya primera manifestaci&oacute;n invalidante se produjo a partir de la publicaci&oacute;n de la norma en el Bolet&iacute;n Oficial. En consecuencia, resultando que en el caso de autos la primera manifestaci&oacute;n invalidante que present&oacute; el actor data de fecha posterior a octubre de 2012 (12/12/2013), es que resulta aplicable la normativa dispuesta por la ley 26.773. </p>
 <p>Esta decisi&oacute;n es conteste con la jurisprudencia del plenario de la S.C.J.M. en la causa N&deg; 109.647, caratulada: &ldquo;LA SEGUNDA ART S.A. EN J&deg; 20.018 "NAVARRO JUAN ARMANDO C/ LA SEGUNDA ART S.A. P/ ACCIDENTE" S/ INC. CAS&rdquo; del 14/05/2015 de la que resulta que la ley 26.773 no es aplicable a las contingencias cuya primera manifestaci&oacute;n invalidante se produjo con anterioridad a la publicaci&oacute;n de la norma en el Bolet&iacute;n Oficial, con la excepci&oacute;n de lo dispuesto en los incisos 1&deg; y 7&deg; del art&iacute;culo 17 del mismo cuerpo legal. </p>
 <p>Aclarado ello, debo referirme al desarrollo interpretativo realizado por esta C&aacute;mara en torno a la constitucionalidad &ndash;o no- del art. 17 del Decreto 472/14 (Ver autos N&ordm; 28.449 &ldquo;Chirino, Carlos Federico &hellip;&rdquo; y N&ordm; 29.357 &ldquo;Henriquez, Fabi&aacute;n Andr&eacute;s &hellip;&rdquo; entre otros) y la posici&oacute;n adoptada en el an&aacute;lisis al sostenerse su inconstitucionalidad por ser lesivo a principios rectores del Derecho del Trabajo como son el principio de progresividad y el principio protectorio, as&iacute; como por entender que con su dictado se ha incurrido en un claro exceso reglamentario que trasvasa el l&iacute;mite impuesto por el art. 99&deg; inc. 2&deg; de la Ley Fundamental, deber&aacute; ser ajustado a la reciente doctrina que surge del fallo de la CSJN &ldquo;RECURSO DE HECHO DEDUCIDO POR LA DEMANDADA EN LA CAUSA ESPOSITO, DARDO LUIS C/ PROVINCIA ART S.A. S/ACCIDENTE &ndash; LEY ESPECIAL&rdquo; del 07.06.2016, haciendo reserva de dejar a salvo la posici&oacute;n interpretativa un&aacute;nime sustentada por este Tribunal respecto a la aplicaci&oacute;n del &iacute;ndice RIPTE ley 26.773 a la f&oacute;rmula legal en numerosos fallos como los citados. En consecuencia y de conformidad con la doctrina de la obligatoriedad moral de cumplimiento de las resoluciones dictadas por la Corte Suprema de Justicia de la Naci&oacute;n, la que acarrea una larga trayectoria en la jurisprudencia nacional en el seno de cualquiera de sus instancias, y en el entendimiento que la Corte Nacional es el int&eacute;rprete supremo de la Constituci&oacute;n Nacional y de las leyes dictadas en su consecuencia, y por razones de celeridad y econom&iacute;a procesal que hacen conveniente evitar todo dispendio de actividad jurisdiccional, este Tribunal debe sujetarse en la decisi&oacute;n del presente pronunciamiento a la jurisprudencia referida de la C.S.J.N.; por lo que resulta que el art. 17 del Decreto 472/14 es plenamente aplicable al presente caso. </p>
 <p>c) Monto de la indemnizaci&oacute;n pertinente: Ante lo expuesto en los puntos precedentes, la cuantificaci&oacute;n de la prestaci&oacute;n dineraria a la que se hace acreedor el actor, debe quedar regida por las disposiciones de la Ley 26.773, con aplicaci&oacute;n del decreto reglamentario 472/14. </p>
 <p>En cuanto al IBM, la suma que corresponde considerar, luego del c&aacute;lculo practicado de conformidad al art. 12 LRT y sobre los recibos de haberes acompa&ntilde;ados por la actora a fs. 4, 8/11, asciende a $ 2.250,02 ($ 13.544,58 / 183 d x 30,4). </p>
 <p>Ahora bien, y para el c&aacute;lculo de la operaci&oacute;n prevista en el art. 14 inc. 2 a) L.R.T. y teniendo en cuenta que el IBM asciende a $ 2.250,02 y que el coeficiente de edad es de 1,91 (65/34 &ndash;edad a la fecha de la primera manifestaci&oacute;n invalidante y seg&uacute;n constancias de fs. 3), obtenemos: 53 x 2.250,02 x 1,91 x 17%: $ 38.720,81. </p>
 <p>Esta suma traduce una cuant&iacute;a inferior al piso legal vigente determinado por la Resoluci&oacute;n N&ordm; 34/13 del M.T.E.y S.S., que es la resoluci&oacute;n que corresponde aplicar en atenci&oacute;n a la fecha de la primera manifestaci&oacute;n invalidante de la patolog&iacute;a del actor (criterio sentado en el plenario de la S.C.J.M. en la causa N&deg; 109.647, caratulada: &ldquo;LA SEGUNDA ART S.A. EN J&deg; 20.018 "NAVARRO JUAN ARMANDO C/ LA SEGUNDA ART S.A. P/ ACCIDENTE" S/ INC. CAS&rdquo; del 14/05/2015, siendo, en virtud del art. 149 del C.P.C. de cumplimiento obligatorio para los Inferiores). </p>
 <p>En efecto: la Res. 34/13 &ndash;que integra el cuerpo normativo regulatorio en la materia- actualiza las prestaciones dinerarias previstas en la L.R.T. para el per&iacute;odo comprendido entre el 01/09/13 y el 28/02/14: fija que las indemnizaciones del art. 14 inc. 2 no podr&aacute;n ser inferiores a $ 476.649 por el porcentaje de incapacidad (Art. 4 c). Dicho piso determina la suma de $ 81.030,33 ($ 476.649 x 17%). </p>
 <p>Conforme a lo expuesto, y en atenci&oacute;n a lo resuelto en el ac&aacute;pite anterior, corresponder&aacute; tener en cuenta el m&iacute;nimo legal previsto en la Resoluci&oacute;n N&deg; 34/2013 vigente a la &eacute;poca del accidente, a la que debe adicion&aacute;rsele el 20% previsto en el art. 3 de la ley 26.773: $ 16.206,06, ascendiendo la prestaci&oacute;n dineraria a la suma total de $ 97.236,39. </p>
 <p>d) Intereses: De conformidad a lo previsto en el art. 82 C.P.L. y 768 CCN, al monto arribado se le deben adicionar intereses. </p>
 <p>Respecto a la tasa de inter&eacute;s legal aplicable y a la fecha de inicio de c&oacute;mputo de los mismos, y de conformidad a la doctrina de la S.C.J.M. derivada de los fallos N&deg; 13-03690375-3/1, caratulados &ldquo;PROVINCIA A.R.T. S.A. EN J: 153.077 &ldquo;CASANOVA OSCAR ROBERTO C/ PROVINCIA A.R.T. S.A. P/ ACCIDENTE&rdquo; P/ REC.EXT.DE INSCONSTIT-CASACI&Oacute;N.&rdquo; del 02/02/2018 y N&deg; 13-00844567-7/1 caratulados &ldquo;GALENO A.R.T. S.A. EN J&deg; N&deg; 26.349 &ldquo;CRUZ, PEDRO JUAN C/ MAPFRE A.R.T. S.A. P/ ACCIDENTE&rdquo; S/ RECURSO EXT. DE CASACION.&rdquo;, del 15/05/2017, corresponde aplicar la tasa nominal anual para pr&eacute;stamos de libre destino a 36 meses fijada por el BNA vigenteseg&uacute;n el per&iacute;odo de devengamiento de las utilidades que corresponda, y hasta el pago &iacute;ntegro de la condena. </p>
 <p>Los intereses deber&aacute;n correr a partir del d&iacute;a 12/12/2013 (fecha de ocurrencia del accidente de trabajo y primera manifestaci&oacute;n invalidante), en conformidad a lo dispuesto por el art. 2 ley 26.773 y la doctrina derivada de la causa N&deg; 13-01957286-7/1, caratulada: &ldquo;ASOCIART A.R.T. S.A. EN J: 47.782 &ldquo;PEREZ, ESTEBAN OSIRIS Y OTS. C/ ASOCIART A.R.T S.A S/ DIFERENCIA DE INDEMNIZACI&Oacute;N&rdquo; P/ REC.EXT.DE INSCONSTIT-CASACI&Oacute;N&rdquo;, del 08/08/2016. </p>
 <p>Ajustada a estas pautas deber&aacute; practicarse liquidaci&oacute;n por Secretar&iacute;a del Tribunal. </p>
 <p>* CONCLUSION: Por lo expuesto, corresponde admitir la demanda interpuesta por la Sra. Z A O contra GALENO ART S.A., absorvente de MAPFRE ARGENTINA ART S.A.., por la suma hist&oacute;rica de PESOS NOVENTA Y SIETE MIL DOSCIENTOS TREINTA Y SEIS CON TREINTA Y NUEVE CENTAVOS ($ 97.236,39) en concepto de prestaci&oacute;n dineraria art. 14 ap. 2 inc. a) de la ley 24.557 y art 3 ley 26.773, con m&aacute;s los intereses legales, por Incapacidad Permanente, Parcial y Definitiva por CERVICOBRAQUIALGIA CRONICA BILATERAL CON MANIFESTACIONES CL&Iacute;NICAS Y ALTERACIONES RADIOLOGICAS MODERADAS del 17% de la total obrera, ya considerados los factores de ponderaci&oacute;n. </p>
 <p>ASI VOTO. </p>
<p>Los Dres. ELIANA ESTEBAN y CESAR AUGUSTO RUMBO dijeron que por sus fundamentos adhieren al voto que antecede del Dr. DIEGO F. CISILOTTO BARNES. </p>

 <p>A LA TERCERA CUESTI&Oacute;N: </p>
 <p>Costas del proceso: </p>
 <p>Por lo que prospera la demanda y teniendo presente el principio chiovendano de la derrota, y de conformidad a lo previsto en los art&iacute;culos 31 del C.P.L. y arts. 35 y 36 del C.P.C. &ndash;de aplicaci&oacute;n supletoria en el proceso laboral en virtud de lo dispuesto por el art&iacute;culo 108 del CPL- las costas y honorarios de los peritos intervinientes se imponen a la demandada vencida en autos. </p>
 <p>ASI VOTO. </p>
 <p>Los Dres. ELIANA LIS ESTEBAN y CESAR AUGUSTO RUMBO dijeron que por sus fundamentos adhieren al voto que antecede del Dr. DIEGO F. CISILOTTO BARNES. </p>
 <p>Con lo que se dio por terminado el acto, pas&aacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta. </p>
 <p>MENDOZA, 07 de mayo de 2018. </p>
 <p>Y VISTOS: El acuerdo arribado, el Tribunal </p>
 <p>R E S U E L V E: </p>
 <p>I.- HACER LUGAR a la demanda y reconocer que la Sra. Z A O., como consecuencia del accidente de trabajo protagonizado el d&iacute;a 12/12/2013, adquiere una Incapacidad Permanente, Parcial y Definitiva por CERVICOBRAQUIALGIA CRONICA BILATERAL CON MANIFESTACIONES CL&Iacute;NICAS Y ALTERACIONES RADIOLOGICAS MODERADAS del 17% de la total obrera, ya considerados los factores de ponderaci&oacute;n. </p>
 <p>II.- En consecuencia se condena a GALENO A.R.T. S.A. a pagar a la actora Z A O. la suma hist&oacute;rica de PESOS NOVENTA Y SIETE MIL DOSCIENTOS TREINTA Y SEIS CON TREINTA Y NUEVE CENTAVOS ($ 97.236,39) en concepto de prestaci&oacute;n dineraria art. 14 ap. 2 inc. a) de la ley 24.557 y Art. 3 Ley 26.773, con m&aacute;s los intereses legales, en el plazo de CINCO d&iacute;as de quedar firme la liquidaci&oacute;n a practicarse conforme lo resuelto en la Segunda Cuesti&oacute;n. </p>
 <p>III.- Las costas ser&aacute;n a cargo de GALENO A.R.T. S.A., seg&uacute;n lo resuelto en la Tercera Cuesti&oacute;n. </p>
 <p>IV.- Diferir la regulaci&oacute;n de honorarios y determinaci&oacute;n de los gastos caus&iacute;dicos para la oportunidad de practicarse la liquidaci&oacute;n respectiva por Secretar&iacute;a del Tribunal, conforme a las pautas establecidas en la Segunda y Tercera Cuesti&oacute;n. </p>
 <p>V.- Notif&iacute;quese a la Delegaci&oacute;n de la SRT en Mendoza la presente resoluci&oacute;n a los fines de su debido registro y dem&aacute;s competencias que por ley le corresponde (art. 2.4 g) del Anexo I, del Decreto 1556/09. CSJN &ldquo;Trejo&rdquo;) y a la empleadora AKROMEDICA S.R.L. a efectos de su toma de raz&oacute;n e incorporaci&oacute;n al legajo del actor. </p>
 <p>REGISTRESE, NOTIFIQUESE Y CUMPLASE. </p>
 <p>Firmado: DRA. ELIANA LIS ESTEBAN OLIVARES Camarista	 DR. CESAR AUGUSTO RUMBO PEREGRINA Camarista DR. DIEGO FERNANDO CISILOTTO BARNES Camarista </p>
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
