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
<title>C&oacute;rdoba</title>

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
	<div class="expediente">C&oacute;rdoba Ceferino Manuel c/ IAMID S.R.L. y otros s/ despido</div>
	<div class="fecha">17/12/2018</div>
	<div class="tribunal">Primera C&aacute;mara del Trabajo, Mendoza </div>
		
	<div id="ediOrigen">
		
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-116108-AR | MJJ116108 | MJJ116108 </span></p>
			<p class="azul">PRUEBA DE TESTIGOS - EXTINCI&Oacute;N DEL CONTRATO DE TRABAJO POR MUTUO ACUERDO - DESPIDO INDIRECTO - FRAUDE LABORAL - COOPERATIVAS DE TRABAJO</p>
			<p>Rechazo de los rubros indemnizatorios reclamados a la cooperativa de trabajo codemandada por extinci&oacute;n del contrato en los t&eacute;rminos del art. 241 in fine de la LCT..</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Deben rechazarse los rubros indemnizatorios reclamados a la cooperativa codemandada, pues el actor nunca concret&oacute; el despido respecto de esta accionada, y el emplazamiento al pago de rubros no retenibles e indemnizatorios reci&eacute;n los hace seis meses despu&eacute;s, por lo que dicha conducta lleva a aplicar al caso la figura prevista en el art. 241 in fine de la LCT. </p>
				<p>2.-De las declaraciones de los testigos tra&iacute;dos a la causa no se advierte la existencia de un fraude laboral, ya que en el caso concreto s&iacute; se cumple con el fin de ayuda mutua y esfuerzo propio, principios rectores de la naturaleza del ente societario codemandado.. <br>
				</p>
			</div>
	  </div>
	
	
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Fallo</b></p>
	<p>En la ciudad de Mendoza, a los diecisiete d&iacute;as del mes de Diciembre de dos mil dieciocho se hace presente en la Sala Unipersonal de esta Excelent&iacute;sima Primera C&aacute;mara del Trabajo, la DRA. MARIA DEL CARMEN NENCIOLINI, con el objeto de dictar sentencia definitiva en los autos nro. de CUIJ 13-04096418-9 caratulados "CORDOBA CEFERINO MANUEL C/ IAMID SRL Y OTS. p/ DESPIDO"</p>
<p>RESULTA:</p>
<p>A fs. 12/16 se m el actor MANUEL CEFERINO CORDOBA por intermedio de su apoderado e interpone formal demanda ordinaria contra IAMID S.R.L. y contra COOPERATIVA DE TRABAJO CERAMICA CUYO LTDA. por el reclamo de la suma de $81.295,71 y/o lo que en m&aacute;s o en menos resulte de la prueba a rendirse en autos en concepto de rubros no retenibles, multas e indemnizaci&oacute;n por antig&uuml;edad y preaviso, con m&aacute;s intereses y costas.</p>
<p>Expresa que ingresa a trabajar para la sociedad demandada el 02-04-12, en la categor&iacute;a de "oficial mec&aacute;nico" bajo el r&eacute;gimen del CCT 76/75, art. 5 inc.3. Que la relaci&oacute;n laboral estaba velada bajo el manto de la Cooperativa de Trabajo Cer&aacute;mica Cuyo Ltda. Que el d&iacute;a 11-03-16, remite C.D. a la codemandada Iamid SRL emplazando a la registraci&oacute;n laboral. Remite comunicado a la AFIP. Que la demandada guarda silencio. Que, en consecuencia se da por despedido mediante la C.D. del 18-03-16. Que mediante C.D. del 30-03-16, la sociedad demandada le responde negando la existencia de la relaci&oacute;n laboral en virtud del car&aacute;cter de asociado a la Cooperativa. Que el actor remite a su vez C.D. a la Cooperativa el 14-09-16 comunicando el despido y al pago de los rubros no retenibles e indemnizatorios.</p>
<p>Plantea la inconstitucionalidad de las asignaciones no remunerativas y de la ley 7198.</p>
<p>Acompa&ntilde;a liquidaci&oacute;n ofrece prueba y funda en derecho.</p>
<p>Corrido el traslado de la demanda, a fs. 23, ante su incomparencia, se las declara rebeldes a las demandadas.</p>
<p>A fs.28 se dicta el auto de admisi&oacute;n de pruebas.</p>
<p>A fs. 39/40 glosa el informe de la AFIP.</p>
<p>A fs. 42, declara el testigo JUAN JOSE DONATO; a fs. 43 el testigo RAMON E. IBA&Ntilde;AEZ; a fs. 44, NICASIO NICOLAS QUIERO y finalmente a fs. 45 se agrega la declaraci&oacute;n testimonial de JOSE MARTIN CABEZA.</p>
<p>A fs. 50/54 rinde alegatos la parte actora, quedando la causa en estado de dictar sentencia a fs. 55.CONSIDERANDO:</p>
<p>PRIMERA CUESTION: EXISTENCIA DE LA RELACION LABORAL</p>
<p>SEGUNDA CUESTION: DESPIDO- RUBROS INDEMNIZATORIOS.</p>
<p>TERCERA CUESTION: COSTAS.</p>
<p>A LA PRIMERA CUESTION LA DRA. MARIA DEL C. NENCIOLINI DIJO:</p>
<p>La existencia de la relaci&oacute;n laboral, su extensi&oacute;n y categor&iacute;a profesional que revistiera el trabajador son carga probatorio de su parte.</p>
<p>Iamid SRL neg&oacute; la existencia del v&iacute;nculo de trabajo pues, sostuvo que el actor cumpl&iacute;a tareas no como dependiente, sino como socio de la Cooperativa de Trabajo Cer&aacute;mica Cuyo Ltda.</p>
<p>Debe entonces resolverse en primer lugar la calificaci&oacute;n legal del v&iacute;nculo jur&iacute;dico que uni&oacute; al actor con cada uno de ellas. Dicho an&aacute;lisis debe efectuarse en el marco del principio de primac&iacute;a de la realidad para descubrir la verdadera situaci&oacute;n jur&iacute;dica que existi&oacute; entre ellos.</p>
<p>Paso a detallar la prueba rendida en autos:</p>
<p>Instrumental: a) C.D. cursadas entre las partes; b) constancia de fracaso de la audiencia de conciliaci&oacute;n en la Subsecretar&iacute;a de Tr. y Seg. Social;</p>
<p>Informativa: a) de la AFIP.</p>
<p>Testimoniales: agregadas a fs. 42/45.</p>
<p>Si bien no ha sido acreditada la existencia de los recaudos formales que hacen a la constituci&oacute;n e inscripci&oacute;n de la Cooperativa demandada, juega una presunci&oacute;n iuris tantum que la relaci&oacute;n socio-cooperativa de trabajo queda excluida del &aacute;mbito del Derecho Laboral. Por lo tanto, quien afirma lo contrario, tiene a su cargo el aportar los elementos de prueba que lo acrediten (C.N. Sala VI- DT.1996-A-1199). "En funci&oacute;n de esta premisa interpretativa, el sujeto asociado a una Cooperativa que pretende la tutela de la ley laboral debe en principio acreditar que ha mediado una situaci&oacute;n de fraude a la legislaci&oacute;n laboral, mediante el enmascaramiento de la relaci&oacute;n de dependencia bajo la figura del socio, si aquel estandar jur&iacute;dico fuera negado".</p>
<p>En el mismo sentido se ha expresado la S. Corte de Mza. a trav&eacute;s del voto de la Dra. Kemelmajer de Carlucci, en el caso Rios c/ T.A.C.- Y y S.A.-1992- Livellara Carlos y Silvina "Las Cooperativas de trabajo y la legislaci&oacute;n laboral. Ambitos diversos y fraude laboral", Revista del Foro nro. 37-1999-163).</p>
<p>Entonces, corresponde verificar si la existencia de la Cooperativa aqu&iacute; demandada importa la creaci&oacute;n de una forma jur&iacute;dica para valerse de sus efectos, sin que esta forma o "c&aacute;scara" est&eacute; acompa&ntilde;ada de una real vinculaci&oacute;n societaria. Teniendo en cuenta que en las cooperativas de trabajo todos los asociados usan el servicio de ocupaci&oacute;n que les brinda la Cooperativa por ellos organizada y en la que personalmente y cada uno y en conjunto todos sus miembros, deben realizar una labor o trabajo asociado que permita la concreci&oacute;n del objeto social previsto en el estatuto y que el ingreso a una cooperativa no puede ser forzado por la necesidad de trabajo asalariado.</p>
<p>Es necesario ponderar que la cooperativa de trabajo es una empresa laboral definida en el art. 5 de la L.C.T. lo cual no impide que tenga caracteres singulares: a) es una empresa personalizada, no hay separaci&oacute;n entre sociedad-persona jur&iacute;dica y empresa, los mismos integrantes de la empresa son los integrantes de la sociedad, sin excepci&oacute;n alguna; b) la condici&oacute;n igualitaria del trabajador-socio, debe asegurar una participaci&oacute;n igualitaria en la total gesti&oacute;n y direcci&oacute;n de la empresa.</p>
<p>El art.26 de la ley 21.297 espec&iacute;ficamente se refiere a la persona jur&iacute;dica como empleadora y el ordenamiento jur&iacute;dico permite la constituci&oacute;n de personas jur&iacute;dicas a fin de alcanzar determinados fines. Pero, cuando el uso de este instrumento se desv&iacute;a, la persona jur&iacute;dica pierde sentido, se convierte en un esquema instrumental titular aparente de una relaci&oacute;n jur&iacute;dica o de una actividad para posibilitar a sus titulares reales, los codemandados, el incumplimiento de sus obligaciones con la limitaci&oacute;n indebida de su responsabilidad.</p>
<p>Las cooperativas formales son "in re ipsa" fraudulentas cuando prestan servicios a terceras empresas reemplazando a los trabajadores que las mismas debieran incorporar y aligerando de ese modo los costos de producci&oacute;n. Ya no se trata de servicios en propias empresas sino de tareas en empresas ajenas. Este proceder es perseguido por el Decreto 2015/94 y la Resoluci&oacute;n 1510/94 del I.N.A.C., normas que en una situaci&oacute;n de fraude objetivo enmarcan una soluci&oacute;n razonable. Tales directivas fueron receptadas por la Ley 25.250 art. 4 in fine y hoy por la Ley 25.877 en su art. 40.</p>
<p>Ha dicho la jurisprudencia: "Las personas enviadas por una cooperativa a prestar servicios para terceros se encuentran ligadas a esta por una relaci&oacute;n laboral (art. 27 L.C.T.) y no pueden ser consideradas socios. Se trata de una formalidad sin contenido real toda vez que no realizan aporte alguno de trabajo a la cooperativa, sino a otra persona jur&iacute;dica y reciben como contraprestaci&oacute;n un pago de caracter salarial" (C.N. Trab. Sala VII, "Pe&ntilde;a Nelida c/ Finexcor S.A. y ot. p/despido" 27-05-99).</p>
<p>El Tribunal en numerosas oportunidades se ha expedido sobre la vinculaci&oacute;n entre la Cooperativa y sus asociados en supuestos en que, a trav&eacute;s de las pruebas aportadas se ha detectado un fraude laboral y la cooperativa ha servido de pantalla para la empresa usuaria de los servicios haciendo responsable solidariamente a la cooperativa por esta situaci&oacute;n fraudulenta (sent.del 25-09-08 en los autos n&ordm;36.445 caratulados "HERRERA CANCINO ROMAN C/ TROGLIA GABRIELA HERMINIA Y OTS. P/ ACCIDENTE- DESPIDO"; del 08-08-06 en los autos Nro.35.739 "ECHENIQUE JUAN EUDARDO c/ GUGLIELMO EXIMFRUT A. Y C. S.A. y ot. p/ DESPIDO", sent. del 05-12-07 autos nro. 35.713, caratulados "GAMNAN MARIA TERESA C/ ESTORNEL JOSE S.A. Y OTS. p/ DESPIDO" entre otros).</p>
<p>Pero, en el caso que nos ocupa, y en base a las pruebas analizadas, espec&iacute;ficamente las declaraciones de los testigos tra&iacute;dos a la causa, no se advierte la existencia de un fraude laboral, pues en este caso concreto s&iacute; se cumple con el fin de ayuda mutua y esfuerzo propio, principios rectores de la naturaleza de este ente societario.</p>
<p>En este sentido se ha pronunciado nuestra S. C. de la Naci&oacute;n en el fallo "Recurso de hecho deducido en "Lago Castro Andr&eacute;s Manuel c/ Cooperativa Nueva Salvia y ots." del 24-11-09, a cuyos fundamentos me adhiero y doy aqu&iacute; por reproducidos.</p>
<p>No hay dudas que la accionada en este caso es una cooperativa "genuina" pero, lo que resulta dudosa es la naturaleza del v&iacute;nculo existente entre el actor y las demandadas, ya que, ante la orfandad probatoria, adem&aacute;s del informe de la AFIP, debe el Tribunal basarse en las declaraciones testimoniales, siguiendo, como ya se expresara, el principio de la verdad real.</p>
<p>As&iacute; el testigo Donato declar&oacute; al pregunt&aacute;rsele Por las Generales de la Ley que "conozco a Iamid SRL y al Sr. Ra&uacute;l Paz, ser&iacute;a su negocio.", es decir, que lo supone. Respecto del actor, declar&oacute; que "trabaj&oacute; ah&iacute; era como encargado ah&iacute;, &eacute;l se mov&iacute;a mucho en la empresa y andaba con esos se&ntilde;ores, el Sr. Paz. el Sr. Paz era el patr&oacute;n pon&iacute;a el dinero, ten&iacute;a una secretaria ella nos pagaba, a m&iacute; me daba &oacute;rdenes.".</p>
<p>El testigo Iba&ntilde;ez, en cambio, -refieri&eacute;ndose a Iamid SRL- dijo "no esa empresa no la conozco.Paz era un inversor que vino a la f&aacute;brica.&eacute;l se llevaba el ladrillo, &eacute;l nos daba la plata a la Cooperativa y se repart&iacute;a a los que cada uno le correspond&iacute;a.".</p>
<p>El testigo Quiero, declar&oacute; que "a la empresa Iamid SRL no la conozco.Paz era un inversor.&eacute;l pon&iacute;a la plata para trabajar ah&iacute;, daba las &oacute;rdenes de trabajar.pon&iacute;a la plata para comprar herramientas e insumos.Paz pagaba los sueldos."</p>
<p>Finalmente, el testigo Cabeza, declar&oacute; que "Iamid SRL era socia de la cooperativa.Paz vino a ser socio inversionista de la cooperativa y yo integraba la cooperativa.Raul Paz representaba a la empresa.Raul Paz no pagaba los sueldos nos compraba los ladrillos que la cooperativa fabricaba.el Sr. Paz prove&iacute;a de maquinarias.los horarios de trabajo, formas de trabajar y distribuci&oacute;n de las tareas lo dirig&iacute;an los dirigentes de la cooperativa."</p>
<p>De la valoraci&oacute;n arm&oacute;nica de estos testimonios, no ha quedado demostrado que el actor se desempe&ntilde;ara bajo las &oacute;rdenes de la codemandada IAMID SRL, que ha sido una sociedad desconocida por los testigos, a excepci&oacute;n de del testigo Cabeza.</p>
<p>Los testigos Quiero, Iba&ntilde;ez y Cabeza se han referido al "Sr.Paz" quien probablemente ser&iacute;a el v&iacute;nculo con Iamid SRL, pero, esa persona, ser&iacute;a un inversor, que habr&iacute;a puesto dinero para la compra de herramientas e insumos para el funcionamiento de la f&aacute;brica de ladrillos, se llevaba la producci&oacute;n y le daba el dinero de su venta a la Cooperativa.</p>
<p>Si bien los testigos Donato y Quiero, declararon que Paz era el empleador, doy mayor credibilidad a los dichos de los testigos Iba&ntilde;ez y Cabeza, pues sus declaraciones se condicen con el funcionamiento y la existencia de la Cooperativa misma, como fuente de trabajo.</p>
<p>En cuanto si el actor era asociado a la Cooperativa o era un empleado de &eacute;sta, bas&aacute;ndome en la certificaci&oacute;n emitida por la AFIP, concluyo que el actor efectivamente era empleado de la Cooperativa, ya que as&iacute; lo denunci&oacute; &eacute;sta ante el organismo de recaudaci&oacute;n previsional (Teor&iacute;a de los actos propios).</p>
<p>Encuadre convencional-categor&iacute;a profesisonal.</p>
<p>Err&oacute;neamente el actor invoca el encuadre del actor en el CCT 76/5, que corresponde a los obreros de la construcci&oacute;n. Pero, la labor desarrollada por el actor no se corresponde con el Estatuto especial de la construcci&oacute;n ley 22.250, sino con el CCT 150/75 que comprende precisamente a los trabajadores ceramistas. Dentro de ese CCT le corresponde, seg&uacute;n las descripciones de los testigos, al actor la de "personal obrero con oficio".</p>
<p>Concluyo que el actor se desempe&ntilde;&oacute; bajo las &oacute;rdenes de Cooperativa de Trabajo Cer&aacute;mica de Cuyo Ltda. en la categor&iacute;a de "personal obrero con oficio", desde el 02-04-12 hasta el 14-09-16, quedando regida la relaci&oacute;n por el CCT 150/75 siendo de aplicaci&oacute;n supletoria la LCT 20.744 y sus modif.</p>
<p>Se rechaza la acci&oacute;n en contra de IAMID SRL. ASI VOTO.</p>
<p>A LA SEGUNDA CUESTION LA DRA. MARIA DEL C. NENCIOLINI DIJO:</p>
<p>Rubros no retenibles.</p>
<p>S.A.C prop./16.</p>
<p>El actor denuncia que deb&iacute;a percibir mensualmente la suma de $13.032,80.Pero, en base a la Escala Salarial del CCT 150/75, el salario que le correspond&iacute;a era de $11.148,33.</p>
<p>Ante la inexistencia de instrumento id&oacute;neo que acredite el pago, debe admitirse el rubro S.A.C. PROP/16 en la suma de $ 2.870,83 (arts. 121, 142 y conc. de la LCT),</p>
<p>Rubros indemnizatorios.</p>
<p>Paso a relatar la situaci&oacute;n f&aacute;ctica que culmina con el despido indirecto, teniendo presente que es carga probatoria del trabajador acreditar que hubo injuria suficiente que hubiere fundamentado el distracto. El actor env&iacute;a C.D. a IAMID SRL el 11-03-16, emplazando en el t&eacute;rmino de 30 d&iacute;as a la registraci&oacute;n laboral, al pago de SAC, diferencias salariales, horas extras y al pago de los haberes de Enero, Febrero y Marzo/16. Comunica que har&aacute; abstenci&oacute;n del d&eacute;bito laboral hasta tanto no cumpla con los emplazamientos efectuados. Env&iacute;a comunicado a la AFIP.</p>
<p>El actor, ante el silencio que habr&iacute;a guardado la accionada IAMID SRL, se da por despedido en la C.D. del 18-03-16 y emplaza al pago de los rubros no retenibles reclamados en su primer despacho telegr&aacute;fico y a los rubros indemnizatorios y en el plazo de 33 d&iacute;as a la entrega de la certificaci&oacute;n de servicios y remuneraciones.</p>
<p>La demandada IAMID SRL responde al actor en la C.D. del 30-03-16, negando la existencia de la relaci&oacute;n laboral. Que el domicilio en que le hiciera la notificaci&oacute;n es donde funciona la Cooperativa de Trabajo Cer&aacute;mica Cuyo Ltda. y que ella es su verdadera empleadora.</p>
<p>El actor env&iacute;a luego, C.D. el 14-09-16 a la Cooperativa demandada.Emplaza a que informe sobre los aportes que se le estar&iacute;an efectuando y que, ante el despido indirecto de IAMID SRL, hace extensivo a esta demandada los emplazamientos realizados a la otra sociedad.</p>
<p>El d&iacute;a 14-03-17 el actor emplaza a IAMID SRL a la entrega de la certificaci&oacute;n de servicios y remuneraciones.</p>
<p>Ante la falta de legitimaci&oacute;n sustancial pasiva de IAMID SRL, conforme lo resuelto en la Primera Cuesti&oacute;n, el despido indirecto efectuado por el actor a dicha sociedad, debe ser rechazado.</p>
<p>En cuanto a la Cooperativa, respecto de la cual ha sido acreditado el v&iacute;nculo de trabajo, cabe hacer las siguientes consideraciones. El actor nunca concret&oacute; el despido respecto de esta accionada. Se dio por despedido frente a IAMID SRL en Marzo/16 y el emplazamiento al pago de rubros no retenibles e indemnizatorios reci&eacute;n los hace a la cooperativa en el mes de Setiembre/16.</p>
<p>Esta conducta del actor me lleva a aplicar al caso la figura prevista en el art. 241 in fine de la LCT, es decir, del abandono t&aacute;cito: "cuando resultase del comportamiento concluyente y rec&iacute;proco de las mismas, que traduzca inequ&iacute;vocamente el abandono de la relaci&oacute;n". Este es el caso que nos ocupa, un dependiente, que necesita un salario para subsistir esper&oacute; 6 meses para emplazar al pago a la Cooperativa, con lo que demuestra el desinter&eacute;s en continuar con la vinculaci&oacute;n contractual.</p>
<p>Se rechazan en consecuencia los rubros de indemnizaci&oacute;n por antig&uuml;edad, omisi&oacute;n de preaviso, integraci&oacute;n mes de despido (arts. 232, 233, 241, 245, 246 y conc. LCT) .</p>
<p>Se admiten las Vacaciones prop. No gozadas/16, que corresponden por la extinci&oacute;n de la relaci&oacute;n laboral cualquiera sea su causa, en la suma de $1.783,23.</p>
<p>Multa art. 8 ley 24.013.</p>
<p>Esta multa castiga al empleador que no registrare la relaci&oacute;n laboral con una indemnizaci&oacute;n equivalente a una cuarta parte de las remuneraciones devengadas desde el comienzo de la vinculaci&oacute;n.</p>
<p>Requiere a tenor de lo dispuesto por el art.11 de dicho cuerpo legal que el actor haya emplazado por un t&eacute;rmino no menor de 30 d&iacute;as a tales fines y mientras se encuentra vigente la relaci&oacute;n laboral.</p>
<p>Considerado los despachos telegr&aacute;ficos cursados por el trabajador a la Cooperativa, no se han cumplido los recaudos formales exigidos, y trat&aacute;ndose de una multa cuya interpretaci&oacute;n es restrictiva, debe ser rechazada.</p>
<p>Cabe agregar que conforme la certificaci&oacute;n de la AFIP, se encontraba registrado laboralmente, aunque impagos los aportes.</p>
<p>Multa art. 15 Ley 24.013.</p>
<p>Teniendo en cuenta la causal de extinci&oacute;n de la relaci&oacute;n laboral esta multa es rechazada.</p>
<p>Multa art. 2 ley 25.323.</p>
<p>Esta multa castiga al empleador cuando, fehacientemente intimado por el trabajador no le abonare las indemnizaciones previstas en los arts. 232, 233 y 245 de la LCT y consecuentemente le obligare a iniciar acciones judiciales o de cualquier instancia previa de car&aacute;cter obligatorio para percibirlas con un incremento del 50%.</p>
<p>Habi&eacute;ndose rechazado el despido, se rechaza esta multa.</p>
<p>Multa art. 80 LCT.</p>
<p>No habiendo cumplido el actor con los recaudos formales previstos en el Decreto 146/01, es decir, el emplazamiento fehaciente a la Cooperativa a la entrega de la certificaci&oacute;n de servicios y remuneraciones y constancia documentada de aportes, cursado pasados los 30 d&iacute;as despu&eacute;s del distracto y, por un plazo no mayor de 48 hs., la multa debe ser rechazada.</p>
<p>Por todo lo expuesto, la presente demanda prospera en la suma de $4.654,56 la que devengar&aacute; intereses legales desde el 14-09-16 y hasta su efectivo pago.</p>
<p>Intereses</p>
<p>Seg&uacute;n lo dispuesto por el art. 82 del CPL y art. 768 del CCCN, corresponde determinar los intereses a aplicar al capital de condena.</p>
<p>Siguiendo los lineamientos del fallo plenario de nuestro SCJ "Citbank N.A. en J. 28.144 caratulados "Lencinas Mariano c/ Citibank NA P/ Despido p/ Rec. Inc. y Cas.", doctrina obligatoria seg&uacute;n lo dispuesto por el art.151 del CPC y T., se determina que a partir de su dictado resultar&aacute; aplicable la tasa de libre destino a 36 meses del BNA. Tasa que funciona como tope, correspondiendo a los tribunales inferiores verificar los fundamentos de su aplicaci&oacute;n a cada caso concreto. En virtud de ello, advierto que la tasa actual de inter&eacute;s cubre la p&eacute;rdida adquisitiva de la moneda. Sin que ello me impida en ciertos casos evaluar la conducta de la accionada durante el proceso. En este caso concreto, la tasa aplicable es la tasa activa cartera general nominal anual vencida a treinta d&iacute;as del Banco de la Naci&oacute;n Argentina (T.N.A.). Por &uacute;ltimo a partir del 2 de Enero de 2018 corresponde la aplicaci&oacute;n de la tasa prevista en la ley 9.041.ASI VOTO.</p>
<p>A LA TERCERA CUESTION LA DRA. MARIA DEL C. NENCIOLINI DIJO:</p>
<p>Las costas del proceso, siguiendo el principio chiovendano de la derrota, deber&aacute;n ser soportadas por la demandada en los rubros que prospera y por el actor en los que se rechaza (arts. 31 del C.P.L. y Arts. 35 y 36 del C.P.C.C. y T.) ASI VOTO.</p>
<p>MENDOZA, 17 de Diciembre de 2.018.</p>
<p>Y VISTOS: El Tribunal en Sala Unipersonal</p>
<p>RESUELVE:</p>
<p>I.- Declarar para este caso concreto la inconstitucionalidad de la ley 7198.</p>
<p>II.-RECHAZAR LA DEMANDA EN CONTRA DE IAMID SRL, CON COSTAS A CARGO DEL ACTOR.</p>
<p>II.- ADMITIR LA DEMANDA INSTADA POR CERFERINO MANUEL CORDOBA contra COOPERATIVA DE TRABAJO CERAMICA CUYO LTDA. conden&aacute;ndola al pago de la suma de pesos CUATRO MIL SEISCIENTOS CINCUENTA Y CUATRO con 56/100 ($4.654,56) en el plazo de CINCO DIAS a contar de la notificaci&oacute;n de la presente, por los conceptos de S.A.C. PROP./16, Vacaciones prop.no gozadas/16, con m&aacute;s sus intereses legales conforme lo resuelto en la SEGUNDA CUESTION, CON COSTAS A CARGO DE LA DEMANDADA.</p>
<p>III.- Rechazar los rubros indemnizaci&oacute;n por omisi&oacute;n de preaviso, antig&uuml;edad, integraci&oacute;n mes de despido, Multas arts. 8 y 15 L.N.E., Multa art.80 LCT y Multa art. 2 ley 25.323, los que al solo efecto del c&aacute;lculo de las costas se determina en la suma de pesos con TRESCIENTOS VEINTINUEVE MIL SETENTA Y SIETE CON 50/100 ($329.077,50) con m&aacute;s sus intereses legales, CON COSTAS A CARGO DE LA ACTORA.</p>
<p>III.- Firme que sea la p resente, pract&iacute;quese liquidaci&oacute;n por intermedio del Departamento Contable, y se regulen los honorarios de los profesionales actuantes teniendo presente lo dispuesto por el art. 277 de la LCT.</p>
<p>IV.- Emplazar a la demandada a abonar en el plazo de CINCO DIAS a abonar Aportes Jubilatorios y Derecho Fijo Colegio de Abogados y en el plazo de TREINTA DIAS la Tasa de Justicia y a la actora en el plazo de CINCO DIAS Aportes Jubilatorios y Derecho Fijo Colegio de Abogados en proporci&oacute;n al monto de rechazo de la demanda, bajo apercibimiento de ley.</p>
<p>CUMPLASE, NOTIFIQUESE Y REGISTRESE.</p>
<p>DRA. MARIA DEL CARMEN NENCIOLINI</p>
<p>Camarista</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
