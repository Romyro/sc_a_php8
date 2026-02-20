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
<title>Lazzoni</title>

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
	<div class="expediente">Lazzoni, Dante Jos&Eacute; vs. Empresa Distribuidora de Electricidad de Mendoza S.A. (EDEMSA) s. Acci&Oacute;n de amparo</div>
	<div class="fecha">16/05/2018</div>
	<div class="tribunal">Suprema Corte de Justicia - Sala primera - Mendoza </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 5563/18</span></p>	
			<div class="sumarios">
				<h4>Amparo - Improcedencia - Servicio de energ&iacute;a el&eacute;ctrica - Colocaci&oacute;n de medidores de luz</h4>
				<p>Se confirma la sentencia que rechaz&oacute; la acci&oacute;n de amparo interpuesta por el actor contra la Empresa Distribuidora de Electricidad de Mendoza S.A. a fin de que cumpla con la resoluci&oacute;n dictada el Ente Provincial Regulador El&eacute;ctrico, y proceda a la conexi&oacute;n inmediata del medidor de energ&iacute;a el&eacute;ctrica en la pilastra definitiva situada en el inmueble de su propiedad, sin cargo alguno; pues, el contenido de dicha resoluci&oacute;n -que vers&oacute; sobre un tema netamente tarifario-, analizada a la luz de los antecedentes de hecho y derecho con los que contaba el organismo de contralor al momento de su dictado y los tiempos verbales all&iacute; utilizados, no permiten tachar de ileg&iacute;timo o arbitrario el accionar de la demandada que, con posterioridad a su dictado, invoc&oacute; objeciones de tipo t&eacute;cnico para proceder al traslado del medidor, difiriendo ello para el momento en el que el usuario efectivamente cumplimentara los requisitos legales y t&eacute;cnicos pertinentes..</p>
		  </div>
			
			
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
<div id="texto" class="datos">
	<p>En Mendoza, a diecis&eacute;is de Mayo de dos mil dieciocho, reunida la Sala Primera de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa n&deg; 13-04169671-5/1(020302-15754), caratulada: "LAZZONI, DANTE JOS&Eacute; POR SI EN J&deg; 123.009/15.754 LAZZONI DANTE JOS&Eacute; C/ EDEMSA P/ ACCION DE AMPARO P/ REC.EXT.DE INCONSTIT-CASACI&Oacute;N". </p>
<p>Conforme lo decretado a fs. 74 se deja constancia del orden de estudio efectuado en la causa para el tratamiento de las cuestiones por el Tribunal: primero: DR. JULIO R. G&Oacute;MEZ; segundo: DR. ALEJANDRO P&Eacute;REZ HUALDE; tercero: DR. PEDRO JORGE LLORENTE.</p>
<p>ANTECEDENTES:</p>
<p>A fs. 13/36 se presenta el Dr. Dante Jos&eacute; Lazzoni, por derecho propio, y deduce recursos extraordinarios de inconstitucionalidad y casaci&oacute;n en contra de la resoluci&oacute;n dictada por la Segunda C&aacute;mara Civil de Apelaciones de la Segunda Circunscripci&oacute;n Judicial a fs. 259/265 de los autos N&deg;15.754 caratulados "LAZZONI, DANTE JOS&Eacute; C/EDEMSA P/Acci&oacute;n de amparo".</p>
<p>A fs. 46 se admiten formalmente los recursos de inconstitucionalidad y casaci&oacute;n, orden&aacute;ndose correr traslado a la contraria, quien contesta a fs. 53/60.</p>
<p>A fs. 66/68 obra el dictamen del Sr. Procurador General quien, por las razones que expone, aconseja rechazar los recursos formalmente admitidos.</p>
<p>A fs. 73 se llama al acuerdo para sentencia y a fs. 74 se deja constancia del orden de estudio en la causa por parte de los se&ntilde;ores Ministros del Tribunal.</p>
<p>De conformidad con lo establecido en el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
<p>PRIMERA CUESTI&Oacute;N: &iquest;Son procedentes los recursos de inconstitucionalidad y casaci&oacute;n interpuestos?</p>
<p>SEGUNDA CUESTI&Oacute;N: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>TERCERA CUESTI&Oacute;N: Costas.</p>
<p>A LA PRIMERA CUESTI&Oacute;N EL DR. JULIO R. G&Oacute;MEZ, DIJO:</p>
<p>I. RELACI&Oacute;N DE LA CAUSA.</p>
<p>Las actuaciones procesales relevantes para la resoluci&oacute;n de este recurso son las siguientes:</p>
<p>1. El 22/08/2016 el Dr. Lazzoni, por su derecho, interpone acci&oacute;n de amparo en contra de EDEMSA, solicitando que en forma urgente se garantice su derecho a gozar del servicio de energ&iacute;a el&eacute;ctrica, ordenando a la empresa distribuidora que cumpla con la Resoluci&oacute;n dictada por la Autoridad de Aplicaci&oacute;n EPRE mediante Disposici&oacute;n Gerencial GTS N&deg;0240/2015 en expediente de reclamo N&deg; F 2059/15 caratulado "Dante Jos&eacute; Lazzoni c/EDEMSA p/facturaci&oacute;n", debiendo la prestadora proceder a la conexi&oacute;n inmediata del medidor de energ&iacute;a el&eacute;ctrica en la pilastra definitiva situada en el inmueble ubicado en calle El Cha&ntilde;aral N&deg;1008, sin cargo alguno, al que la misma distribuidora brinda el suministro que gira bajo el NIC 3087673 (instalado en un poste provisorio colocado en el exterior del inmueble). Peticiona adem&aacute;s la multa civil contemplada en el art. 52 bis de la Ley de Defensa del Consumidor y en subsidio, deja planteada la inconstitucionalidad del plazo de caducidad contenido en el art. 13 del Decreto ley 2589/75 y su modificatoria Ley 6504.</p>
<p>Relata que finalizada la construcci&oacute;n de la obra que se realiz&oacute; en el inmueble de referencia - que motiv&oacute; la instalaci&oacute;n de un poste provisorio ubicado en el exterior del inmueble-, en fecha 01/07/2015 se solicit&oacute; a la Municipalidad de San Rafael la inspecci&oacute;n de la misma, a efectos de que se le otorgara la autorizaci&oacute;n para que la distribuidora hiciera el traslado del medidor a la pilastra definitiva. Que efectuada la inspecci&oacute;n, se autoriz&oacute; el traslado del medidor por considerar que se ajustaba a las exigencias t&eacute;cnicas contenidas en el C&oacute;digo de Electricidad -Ordenanza General 72 Electricidad (y modif. 5041) Ordenanza General 78 B.O.P. 28/7/83-, conocida como ordenanza 72/83.</p>
<p>Expresa que una vez presentado el aludido permiso a Edemsa, la distribuidora emiti&oacute; factura N&deg;0003-03085147 por un monto de $ 2.229,12 de pago previo al curso del tr&aacute;mite, en abierta violaci&oacute;n a lo preceptuado en el art. 9 inc. b) y c) del Reglamento de suministro, por lo cual su parte formul&oacute; denuncia ante EPRE la que tramit&oacute; en expediente 2059/15, en el que se dict&oacute; la Disposici&oacute;n Gerencial GTS N&deg;0240/20159, que en su parte resolutiva dispone: "Habiendo cumplido los requisitos legales y t&eacute;cnicos por parte del Usuario, EDEMSA deber&aacute; proceder a la Conexi&oacute;n inmediata del medidor en la pilastra definitiva sin cargo alguno", acto administrativo que se encuentra firme y ejecutoriado.</p>
<p>Refiere que no obstante ello, la accionada no cumpli&oacute; con la orden impartida por el ente regulador, y ante sus insistentes reclamos le remiti&oacute; comunicaci&oacute;n recibida por &eacute;l en fecha 23/10/15 donde expres&oacute;: "Nos dirigimos a Usted con el fin de dar respuesta a vuestro reclamo de referencia en el que nos solicita el traslado del medidor. Al respecto, le informamos que se procedi&oacute; a rehabilitar el servicio pero no se puede hacer el traslado del medidor ya que falta poste para hacer cruce de calle, seg&uacute;n lo verificado por personal propio".</p>
<p>Se&ntilde;ala que ante ello, el 29/10/2015 su parte formul&oacute; nueva denuncia ante el EPRE, negando su obligaci&oacute;n de efectuar obra alguna y advirtiendo que hasta la fecha de interposici&oacute;n de la acci&oacute;n de amparo el organismo regulador no hab&iacute;a dado respuesta a su reclamo, lo que conduce a que su parte contin&uacute;e sin suministro de energ&iacute;a el&eacute;ctrica en el interior del inmueble.</p>
<p>Considera cumplidos los presupuestos para el ejercicio de la acci&oacute;n impetrada y ofrece prueba.</p>
<p>2. A fs. 122/130 la accionada EDEMSA contesta la demanda incoada, solicitando su rechazo. Refiere que oportunamente explic&oacute; al actor que no pod&iacute;a trasladar el medidor hasta tanto se colocara el poste para hacer el cruce de calle, como lo prev&eacute; el reglamento de suministro y la Especificaci&oacute;n T&eacute;cnica (E.T.) 102.</p>
<p>Relata que el amparista inici&oacute; reclamo ante el EPRE, respecto del cual se dict&oacute; la Disposici&oacute;n Gerencial N&deg; 0240/15 que ordenaba "proceder a la Conexi&oacute;n inmediata del medidor en pilastra definitiva sin cargo alguno", debiendo EDEMSA "reanudar en forma inmediata el servicio el&eacute;ctrico dado que el Usuario no ha incurrido en la falta de pago de ninguna de las facturas de consumo". Sostiene que su parte cumpli&oacute; con lo resuelto, contestando a EPRE mediante Nota ARE n&deg;1611/15 de fecha 16/10/15 en el siguiente sentido: "Al respecto (...) se informa que se proceder&aacute; a dar cumplimiento de la misma, bajo protesto. Cabe agregar, que se verificar&aacute; el punto de venta para el suministro definitivo, constat&aacute;ndose si este cumple con la ET 102, en el caso de que se encuentre en condiciones, se proceder&aacute; a la conexi&oacute;n definitiva y a la facturaci&oacute;n del cargo por conexi&oacute;n establecido en el R&eacute;gimen Tarifario".</p>
<p>Dice que en virtud de ello EDEMSA realiz&oacute; una inspecci&oacute;n, constatando que el punto de venta no cumpl&iacute;a con la ET 102 dado que las instalaciones no presentaban la altura reglamentaria, y que el ca&ntilde;o de bajada no ingresaba por la parte superior de la caja sino con una curva por el lateral. Refiere seguidamente que adjunta fotograf&iacute;a tomada el 13/09/16 (sic), fecha en la cual, y como consecuencia de la acci&oacute;n de amparo, personal de la Distribuidora concurri&oacute; nuevamente a realizar una inspecci&oacute;n en el punto de venta en cuesti&oacute;n, verific&aacute;ndose que contin&uacute;a en forma antirreglamentaria.</p>
<p>A&ntilde;ade que dicha verificaci&oacute;n fue realizada por los Sres. Rueda y Mor&aacute;n, a quienes ofrece como testigos. Manifiesta que en fecha 15/03/16 nuevamente personal de EDEMSA junto con personal del EPRE concurren a verificar el punto de venta, constantando "altura de ca&ntilde;o de bajada 5,67 mts. del nivel de la vereda; el nivel de la vereda se encuentra aproximadamente por encima de la calle por 80 cm. Se observa curva de 90&deg; hasta caja de medici&oacute;n, el mismo debe instalarse de manera recta y por la parte superior de la caja...".</p>
<p>Argumenta que del expediente mencionado surge que el amparista se hallaba en comunicaci&oacute;n con personal de EPRE; tan es as&iacute; que en Nota GTS 774/16 del 04/05/16 EPRE comunica al amparista que en el punto 1 del resolutivo de la Disposici&oacute;n N&deg;0240/15 "dice claramente que usted debe cumplimentar los requisitos t&eacute;cnicos para que se pueda proceder a la habilitaci&oacute;n del suministro, eso implica que adem&aacute;s de todos los elementos que menciona el Art. 5, usted debe colocar esas instalaciones a la altura necesaria para no provocar eventuales accidentes (...) ya que usted debe primero adecuar t&eacute;cnicamente sus instalaciones, que es lo que en principio se resuelve, y luego este organismo verificar&aacute; los aspectos regulatorios que involucran los tiempos de respuesta de la distribuidora para realizar la conexi&oacute;n del servicio. ... luego de realizadas dos inspecciones a su propiedad, entendemos que lo m&aacute;s conveniente y la soluci&oacute;n t&eacute;cnica contingente m&aacute;s adecuada para que no debiera romper o demoler la pared que alberga la pilastra de medici&oacute;n, era la colocaci&oacute;n de un contraposte que solucionara los problemas de altura antes mencionados. Las obras de colocaci&oacute;n del contraposte resultan una soluci&oacute;n t&eacute;cnica para usted que debe realizarlo seg&uacute;n lo mencionado en el Art. 5 inc. A2 ...es usted quien debe realizar la colocaci&oacute;n del contraposte ...s&oacute;lo existe la obligaci&oacute;n como usuario del servicio de adecuar sus instalaciones para que la distribuidora proceda a la conexi&oacute;n definitiva."</p>
<p>Concluye a partir de ello que el amparista se encontraba asesorado e informado por el EPRE respecto de las obligaciones que estaban a su cargo y las adecuaciones t&eacute;cnicas que deb&iacute;a realizar para que su parte pudiera efectuar la conexi&oacute;n definitiva. Tan es as&iacute; que con fecha 11/07/2016 nuevamente el EPRE informa mediante Nota 1191/16 al Sr. Lazzoni: "con relaci&oacute;n a los aspectos t&eacute;cnicos que debe tener la pilastra definitiva donde debe cambiarse la medici&oacute;n provisoria que usted posee, le informo que en la Delegaci&oacute;n del EPRE en San Rafael tienen informatizada la ET n&deg; 102 de la Distribuidora EDEMSA, en donde constan los aspectos reglamentarios que deben cumplirse en las acometidas y pilastras de medici&oacute;n. En la mencionada Delegaci&oacute;n, tanto usted como su representante t&eacute;cnico podr&aacute;n realizar las consultas t&eacute;cnicas necesarias a la ET n&deg;102, en particular deber&aacute;n ser consultados los puntos 5.2 y 5.3.5."</p>
<p>Desprende asimismo de lo relatado que tanto EDEMSA como el EPRE han realizado inspecciones constatando que la pilastra del actor no cumple con las especificaciones t&eacute;cnicas N&deg;102 y que a la fecha del responde el accionante no ha adecuado el punto de venta para que la accionada pueda realizar el traslado el medidor, exigencias que responden a razones de seguridad para las personas y los bienes.</p>
<p>Destaca que el actor s&iacute; cuenta con suministro el&eacute;ctrico con un medidor trif&aacute;sico en poste de obra identificado con el NIC 3087673, al cual corresponde la factura de $ 2.229,12, la que conforme lo orden&oacute; el EPRE en Disposici&oacute;n 0240/15 fue reintegrada al usuario mediante nota de cr&eacute;dito, al igual que el cargo por rehabilitaci&oacute;n de suministro y multa suspensi&oacute;n indebida.</p>
<p>Argumenta en torno a la falta de agotamiento de una v&iacute;a previa y obligatoria ante el EPRE y ofrece prueba.</p>
<p>3. La jueza de primera instancia rechaz&oacute; la demanda. Razon&oacute; del siguiente modo:</p>
<p>- El actor Dante Jos&eacute; Lazzoni pretende que la demandada le efect&uacute;e la conexi&oacute;n inmediata del medidor de energ&iacute;a el&eacute;ctrica en la pilastra definitiva, sin cargo alguno. Funda su pretensi&oacute;n, en la disposici&oacute;n gerencial del EPRE GTS 0240/2015 de fecha 23 de septiembre de 2015, mediante la cual se le orden&oacute; a Edemsa proceder de inmediato a la conexi&oacute;n del medidor en pilastra definitiva. La Empresa Distribuidora de Electricidad de Mendoza S.A. -EDEMSA- sostiene que no traslad&oacute; el medidor porque el actor no cumpli&oacute; con el reglamento de suministro de energ&iacute;a el&eacute;ctrica y especificaci&oacute;n t&eacute;cnica 102.</p>
<p>- Por su parte, el amparista omiti&oacute; informar al tribunal que el Ente Provincial Regulador El&eacute;ctrico, el 04 de mayo de 2016, mediante nota GTS 774/16, le comunic&oacute; que deb&iacute;a cumplimentar los requisitos t&eacute;cnicos para que se pudiera proceder a la habilitaci&oacute;n del suministro.</p>
<p>- En cuanto a la tacha de las testimoniales rendidas en autos, al ser los deponentes testigos presenciales de la situaci&oacute;n de marras y, al hilvanar sus testimonios con las dem&aacute;s pruebas anejadas al expediente, se advierte coincidencia (v. gr. altura necesaria del cruce de calle -fs. 202-, ca&ntilde;o de bajada a la izquierda de la caja de medici&oacute;n -fs. 11 sda. Fotograf&iacute;a-), por lo que corresponde desestimar aqu&eacute;lla, al no observarse error en sus testimonios.</p>
<p>- Realizando una valoraci&oacute;n de las pruebas rese&ntilde;adas -documental, instrumental y testimonial-, a la luz de las reglas de la sana cr&iacute;tica (art. 207 C.P.C.), emerge que el amparista no ha cumplido con los requisitos t&eacute;cnicos necesarios para que se le pueda habilitar el suministro el&eacute;ctrico (v. gr. altura del gancho de retenci&oacute;n, bajada recta a la caja de medici&oacute;n). En consecuencia, el amparo debe ser rechazado.</p>
<p>- Lo contrario implicar&iacute;a tomar una decisi&oacute;n en perjuicio de lo colectivo, puesto que permitir la conexi&oacute;n de un tendido el&eacute;ctrico a un gancho de retenci&oacute;n que no reviste la altura reglamentaria y cuya ca&iacute;da es a un medidor obrante a 90 grados del ca&ntilde;o de bajada, ser&iacute;a en contravenci&oacute;n del reglamento de la empresa prestadora del servicio el&eacute;ctrico y causa fuente ileg&iacute;tima de perjuicio para usuario y terceros.</p>
<p>4. La resoluci&oacute;n fue apelada por el actor. La C&aacute;mara rechaz&oacute; el recurso interpuesto, con los siguientes fundamentos:</p>
<p>- La Ley Provincial N&deg; 6497 (B.O. 17/06/97) establece el Marco Regulatorio El&eacute;ctrico (MRE), declara de jurisdicci&oacute;n provincial y sujetas a esa normativa todas las actividades que se desarrollan en el &aacute;mbito del territorio provincial, destinadas a la generaci&oacute;n, transporte, distribuci&oacute;n y consumo de energ&iacute;a el&eacute;ctrica. La Ley 6497 crea el Ente Provincial Regulador El&eacute;ctrico (EPRE) como organismo de control y fiscalizaci&oacute;n en materia de energ&iacute;a el&eacute;ctrica (art. 14) y le atribuye autarqu&iacute;a y plena capacidad jur&iacute;dica para actuar en los &aacute;mbitos del derecho p&uacute;blico y privado (art. 53). El art. 67 del MRE determina que toda controversia que se suscite entre generadores, transportistas, distribuidores y usuarios, con motivo de la aplicaci&oacute;n del r&eacute;gimen establecido por esa ley, debe ser sometida en forma previa y obligatoria a la decisi&oacute;n del EPRE.</p>
<p>- En el caso, el amparista recurre a la v&iacute;a expedita y excepcional del amparo, para reclamar soluci&oacute;n a un conflicto suscitado con la empresa distribuidora de energ&iacute;a el&eacute;ctrica EDEMSA en torno a la pretensi&oacute;n inicial de &eacute;sta de cobrar una suma por la conexi&oacute;n definitiva del servicio. El conflicto ya hab&iacute;a sido sometido al Ente Regulador cuya intervenci&oacute;n "previa y obligatoria" impone la ley. Ese organismo en principio dict&oacute; la Disposici&oacute;n Gerencial GTS N&deg;0240/15 (fs. 183/184), claramente favorable al usuario, seg&uacute;n la cual EDEMSA deb&iacute;a proceder a la conexi&oacute;n inmediata del medidor en pilastra definitiva sin cargo alguno, y reanudar en forma inmediata el servicio el&eacute;ctrico.</p>
<p>- Sin embargo, se demostr&oacute; que con posterioridad, el mismo Gerente T&eacute;cnico que suscribi&oacute; la aludida Disposici&oacute;n Gerencial -Ing. H&eacute;ctor M. Laspada-, y junto a &eacute;l uno de los Directores del EPRE -Ing. Jorge R. Mastrascusa-, informaron al usuario mediante Nota GTS 774/16, que deb&iacute;a modificar la pilastra de medici&oacute;n para que el ca&ntilde;o de bajada estuviera a la altura necesaria y que el cruce de calle diera la altura reglamentaria; que se hab&iacute;an realizado dos inspecciones a su propiedad y se hab&iacute;a determinado que lo m&aacute;s conveniente y la soluci&oacute;n t&eacute;cnica m&aacute;s adecuada para que no debiera romper o demoler la pared que albergaba la pilastra de medici&oacute;n, era la colocaci&oacute;n de un contraposte que solucionara los problemas de altura antes mencionados, soluci&oacute;n t&eacute;cnica que deb&iacute;a realizar el usuario seg&uacute;n el art. 5 inc. a2, ya que formaba parte de una adecuaci&oacute;n no estipulada en las normas pero que solucionaba el problema de readecuaci&oacute;n, rotura o demolici&oacute;n del frente de la vivienda. Que ya se le hab&iacute;a mencionado en una comunicaci&oacute;n telef&oacute;nica que era el usuario quien deb&iacute;a realizar la colocaci&oacute;n del contraposte, pues no exist&iacute;an criterios de reintegros de obra y s&oacute;lo exist&iacute;a la obligaci&oacute;n del usuario de adecuar sus instalaciones para que la distribuidora procediera a la conexi&oacute;n definitiva. Que en el &uacute;ltimo punto del resolutivo de la Disposici&oacute;n Gerencial N&deg; 240/15 se le hab&iacute;a dicho que pod&iacute;a recurrirla por v&iacute;a de Recurso de Revocatoria, y que de no estar de acuerdo con cualquier punto del procedimiento seguido hasta all&iacute;, pod&iacute;a reclamar directamente al Directorio del EPRE (fs. 202/203). Esa nota, que fue despachada al usuario aparentemente por v&iacute;a Mail Express en fecha 11 de mayo de 2016 y que el amparista no mencion&oacute; en la demanda, aunque posteriormente admiti&oacute; haber recibido, estuvo precedida de otra presentaci&oacute;n en la que el Sr. Lazzoni aludi&oacute; a la conversaci&oacute;n telef&oacute;nica y acept&oacute; hacerse cargo de la colocaci&oacute;n del poste necesario para el cruce de calle, bajo ciertas condiciones (fs. 199) que a la postre no fueron admitidas.</p>
<p>- Estos antecedentes obligan a revisar si la v&iacute;a excepcional del amparo, intentada por el Sr. Lazzoni &uacute;nicamente contra la prestadora del servicio el&eacute;ctrico y sin la participaci&oacute;n del Ente Regulador, constituye la v&iacute;a m&aacute;s apta, ya que el EPRE tiene entre sus atribuciones y funciones -confome al art. 54 del MRE- (a) proteger adecuadamente los derechos de los usuarios, (b) cumplir y hacer cumplir la ley, su reglamentaci&oacute;n y disposiciones complementarias, controlando la prestaci&oacute;n de los servicios y el cumplimiento de las obligaciones fijadas en los contratos de concesi&oacute;n, subordinando la interpretaci&oacute;n de las normas, el control del servicio y la fiscalizaci&oacute;n de las obligaciones, al principio de protecci&oacute;n y mejoramiento de la calidad de vida de los habitantes de la provincia; (c) dictar reglamentos a los cuales deben ajustarse los distribuidores y usuarios de energ&iacute;a el&eacute;ctrica en materia de seguridad, normas y procedimientos t&eacute;cnicos, de medici&oacute;n y facturaci&oacute;n de los consumos, de aptitud, control y uso de medidores, de calidad t&eacute;cnica de los materiales utilizados seg&uacute;n las normas nacionales e internacionales, de interrupci&oacute;n y reconexi&oacute;n de los suministros; (k) velar por la protecci&oacute;n de la seguridad p&uacute;blica en la construcci&oacute;n y operaci&oacute;n de los sistemas de distribuci&oacute;n de energ&iacute;a el&eacute;ctrica; (o) aplicar las sanciones previstas y (v) en general, realizar todo otro acto necesario para el mejor cumplimiento de sus funciones y de los fines de la ley y su reglamentaci&oacute;n.</p>
<p>-Los agravios que propone el quejoso reclaman la valoraci&oacute;n de aspectos t&eacute;cnicos y f&aacute;cticos como el tipo de arteria (calle o carril) frente a la cual se encuentra la vivienda a la que se pretende conectar definitivamente al servicio el&eacute;ctrico, la altura de la instalaci&oacute;n, la existencia y/o admisibilidad reglamentaria de curvas entre el ca&ntilde;o de acometida y el medidor, respecto de las cuales no se ha recabado la opini&oacute;n o decisi&oacute;n org&aacute;nica del EPRE ni se ha rendido prueba pericial ajena a los intereses de las partes, a pesar de que el tema se vincula -indudablemente- con la seguridad p&uacute;blica, dada la necesidad de que el cable de conexi&oacute;n atraviese la v&iacute;a p&uacute;blica para llegar a la vivienda del reclamante.</p>
<p>- Por otra parte, de las actuaciones labradas en el EPRE (fs. 162/211) surge que en el tiempo transcurrido entre la remisi&oacute;n de la nota de fs. 202/203 por los Ing. Laspada y Mastrascusa (11/05/2016), y la interposici&oacute;n de la demanda en fecha 22/8/2016, el organismo de control exigi&oacute; a la Empresa distribuidora que dejara sin efecto la inclusi&oacute;n en la facturaci&oacute;n al Sr. Lazzoni de recargos por mora que no correspond&iacute;an (fs. 207/209) y, al mismo tiempo, remiti&oacute; al amparista la nota 1191/16, de fecha 11 de julio de 2016, tambi&eacute;n suscripta por el Ing. Laspada, en la que se aludi&oacute; a los aspectos t&eacute;cnicos que deb&iacute;a tener la pilastra definitiva, la que fue recibida por Lazzoni el d&iacute;a 02/08/2016 y que tambi&eacute;n fue silenciada en la demanda (fs. 210).</p>
<p>-En definitiva, a pesar de que el EPRE estaba interviniendo en el conflicto, las razones de orden t&eacute;cnico que el Sr. Lazzoni invoca en el recurso, no fueron sometidas a la consideraci&oacute;n de ese organismo. Esta falta de intervenci&oacute;n del organismo t&eacute;cnico designado por la ley impide considerar que se ha configurado el presupuesto fundamental de procedencia del amparo, cual es la existencia de arbitrariedad o ilegalidad manifiestas, dado que obran constancias (Nota GTS 774/16, fs.202/203 y Nota 1191/16, fs. 210) de que ese organismo ha sugerido al usuario una soluci&oacute;n t&eacute;cnica distinta de la que &eacute;l pretende, y si bien en la fundamentaci&oacute;n de recurso se procura desmerecer esa sugerencia con razones t&eacute;cnicas, la ausencia de intervenci&oacute;n del organismo de control no permite asegurar objetivamente que tales razones deban prevalecer. As&iacute;, la ilegalidad o arbitrariedad no aparecen manifiestas.</p>
<p>- Desde otra perspectiva, si bien puede presumirse, en abstracto, la urgencia del usuario en el acceso a la conexi&oacute;n el&eacute;ctrica, ello no autoriza a eludir -por la v&iacute;a excepcional del amparo- la intervenci&oacute;n del organismo que, por su aptitud t&eacute;cnica, ha sido instituido por la ley para intervenir en forma previa y obligatoria en el conflicto suscitado (art. 67, Ley 6497), y para resguardar la seguridad p&uacute;blica en la construcci&oacute;n y operaci&oacute;n de los sistemas de distribuci&oacute;n de energ&iacute;a el&eacute;ctrica (art. 54 inc. k).</p>
<p>- Todo ello conduce a propiciar el rechazo del recurso de apelaci&oacute;n, ya que la v&iacute;a del amparo no aparece como la v&iacute;a m&aacute;s id&oacute;nea para resolver el conflicto, y el amparista ha eludido -y silenciado en la demanda- la intervenci&oacute;n relevante del &oacute;rgano al que la ley designa para resolverlo, por lo que no consta en autos que el seguimiento de la v&iacute;a administrativa pudiera provocarle un da&ntilde;o grave e irreparable.</p>
<p>5. Contra dicha sentencia el actor articula los recursos extraordinarios formalmente admitidos.</p>
<p>II. LOS AGRAVIOS Y SU CONTESTACI&Oacute;N.</p>
<p>Recurso de Inconstitucionalidad.</p>
<p>El recurrente funda su embate en los incs. 3 y 4 del art. 150 del CPC, alegando que la sentencia recurrida es arbitraria al basarse en pruebas nulas, como lo son la Nota GTS 774/16 (fs. 202/203) y la Nota 1191/16 (fs. 210), por resultar &eacute;stas contradictorias con un acto administrativo estable -por no haber sido recurrido- como lo es la Disposici&oacute;n Gerencial GTS 0240/2015, contra la cual tampoco se ha planteado acci&oacute;n de lesividad. Argumenta, adem&aacute;s, que estas resoluciones no son actos administrativos dictados de conformidad con lo dispuesto por el art. 43 de la Ley 3909, por lo que no podr&iacute;an tener entidad suficiente como para decidir el litigio, agregando m&aacute;s adelante que tales actos administrativos deben ser declarados nulos por contener vicios graves en el objeto y en el forma (art. 53, 68 y ss. Ley 3909).</p>
<p>Expresa tambi&eacute;n que la resoluci&oacute;n en crisis afecta el principio de la reformatio in peius, ya que la acci&oacute;n de amparo fue admitida formalmente por el juez de primera instancia, por lo que la C&aacute;mara no podr&iacute;a declarar su improcedencia formal. A&ntilde;ade en este sentido que la C&aacute;mara no ha entendido cu&aacute;l era la cuesti&oacute;n debatida en autos, ya que el amparo por mora de la administraci&oacute;n est&aacute; previsto en el art. 3 del Decreto ley 2589/75, transcribiendo dicho dispositivo.</p>
<p>Argumenta que no se le ha dado intervenci&oacute;n al EPRE en este pleito porque este organismo hab&iacute;a cesado su intervenci&oacute;n en el proceso y su parte nada ten&iacute;a que reclamarle, ya que lo &uacute;nico que se pretend&iacute;a con la acci&oacute;n de amparo era obtener el cumplimiento de la Resoluci&oacute;n 0240/2015 dictada por aqu&eacute;l, la que no contiene vicio alguno y se encuentra debidamente notificada, adquiriendo as&iacute; estabilidad para la propia administraci&oacute;n que no la ha cuestionado.</p>
<p>Recurso de Casaci&oacute;n.</p>
<p>Subsume el caso en los incisos 1 y 2 del art. 159 del CPC, expresando que la sentencia en crisis atenta contra su derecho de gozar de los servicios p&uacute;blicos, constitucionalmente reconocido.</p>
<p>Plantea en primer lugar que el Tribunal ha dejado de aplicar el art. 3 del Decreto ley 2589/75, rechazando por motivos meramente formales la acci&oacute;n de amparo promovida.</p>
<p>Manifiesta que se ha aplicado err&oacute;neamente la normativa contenida en la Ley de Procedimiento Administrativo, concretamente los art&iacute;culos 79, 80 y 96, seg&uacute;n los cuales un acto administrativo estable no puede ser revocado en sede administrativa una vez notificado, lo que ha llevado al Tribunal a basar su sentencia en elementos probatorios nulos, puesto que al existir un acto administrativo regular y leg&iacute;timo (Res. 0240/2015), no podr&iacute;a el EPRE expedir las notas 774/16 y 1191/16 , ni tampoco el Tribunal fundarse en &eacute;stas para el rechazo de la acci&oacute;n de amparo.</p>
<p>Dice que su parte s&iacute; agot&oacute; la v&iacute;a administrativa, al haberse dictado la Disposici&oacute;n 0240/15 del EPRE y no haberse cumplido por parte de EDEMSA, afect&aacute;ndose su derecho fundamental de gozar del servicio de energ&iacute;a el&eacute;ctrica (art. 42 CN), expresando m&aacute;s adelante que tal agotamiento no es requisito previo para la procedencia de la acci&oacute;n.</p>
<p>Contestaci&oacute;n.</p>
<p>La recurrida contesta el recurso solicitando en primer lugar su rechazo formal, por falta de definitividad, negando asimismo que el recurrente haya interpuesto una acci&oacute;n de amparo por mora de la administraci&oacute;n en los t&eacute;rminos del art. 3 de Decreto ley 2589/75, como sostiene en su libelo recursivo, puesto que ni siquiera ha demandado a la administraci&oacute;n, sino a una empresa privada con participaci&oacute;n estatal que no forma parte de la administraci&oacute;n p&uacute;blica.</p>
<p>Critica la decisi&oacute;n de acudir a una v&iacute;a excepcional como es el amparo para resolver un conflicto con la distribuidora de energ&iacute;a el&eacute;ctrica, cuando el art. 67 de la Ley 6497 (Marco Regulatorio El&eacute;ctrico) dispone que los mismos deben ser sometidos en forma previa y obligatoria a la decisi&oacute;n del EPRE.</p>
<p>Enfatiza que el actor presenta un problema netamente t&eacute;cnico -altura de la pilastra y ca&ntilde;o de acometida- que como le ha sido comunicado por el EPRE y EDEMSA, debe resolverse por razones de seguridad, y que una vez resuelto se conectar&aacute; el medidor.</p>
<p>Recuerda que la nota 774/16 fue ocultada por el usuario al interponer la demanda y el cumplimiento de dichos requisitos es indispensable para no violentar el Reglamento de Suministro de Energ&iacute;a El&eacute;ctrica y la E.T. 102, por lo que una resoluci&oacute;n distinta a la adoptada en las diferentes instancias resultar&iacute;a de imposible cumplimiento.</p>
<p>III. SOLUCI&Oacute;N AL CASO.</p>
<p>a. Definitividad de la sentencia recurrida</p>
<p>En primer lugar, y previamente a ingresar en el an&aacute;lisis de los agravios planteados, corresponde dilucidar el aspecto relativo a la definitividad de la sentencia recurrida, la que ha sido negada tanto por la parte recurrida como por el Procurador General.</p>
<p>Al respecto, este Tribunal ha sostenido que las sentencias dictadas en los procesos de amparo carecen, en el ordenamiento mendocino, del rasgo de definitividad necesario para la procedencia formal de los recursos extraordinarios, con excepci&oacute;n del amparo por mora de la administraci&oacute;n cuando no prospera, pues en estos casos, el administrado, justamente se queja de la imposibilidad del agotamiento de las v&iacute;as ordinarias. (LS 194 210; LS 194 286; LS 194 454; LA 77 174; LS 166 322; LA 92 200; LA 92 202; LA 92 205; LS 100 320; LS100 333; LS 98 444; LS 186 30; LS 208 66).</p>
<p>Del mismo modo, se ha decidido que existe falta de definitividad cuando el rechazo del amparo se ha fundado exclusivamente en un aspecto procesal. (L.S. 208 fs. 66; L.S. 273 fs. 304).</p>
<p>Descartando desde ya que la pretensi&oacute;n contenida en la demanda configure un amparo por mora -cuyo objetivo es obtener un pronunciamiento por parte de la Administraci&oacute;n, y no, como en el caso, el cumplimiento de una resoluci&oacute;n-, la cuesti&oacute;n sometida a decisi&oacute;n de este Tribunal, prima facie, no presentar&iacute;a rasgos de definitividad como para habilitar la instancia extraordinaria.</p>
<p>Sin embargo, la materia sobre la cual versa la controversia -servicio p&uacute;blico de electricidad, comprendido dentro de la noci&oacute;n de vivienda adecuada desarrollada por el sistema de protecci&oacute;n de derecho humanos (Apartado VI, p&aacute;rrafos 13 y 14 del Dictamen de la Procuradora Gils Carb&oacute; al fallo de la Corte Suprema de Justicia de la Naci&oacute;n in re "Centro de Estudios para la Promoci&oacute;n de la Igualdad y la Solidaridad y otros c. Ministerio de Energ&iacute;a y Miner&iacute;a s/ amparo colectivo" del 18/08/2016) y el tiempo transcurrido desde la petici&oacute;n que origin&oacute; la primera diferencia entre las partes (julio de 2015), impiden a este Tribunal aferrarse a criterios formales de admisibilidad formal, por lo que cabe dejar de lado dicha exigencia e ingresar de lleno en la materia de agravios, a los fines de dar una respuesta satisfactoria al justiciable que garantice su derecho de acceso a la jurisdicci&oacute;n y defensa en juicio (art. 18 C.N., 8 y 25 de la CIDH).</p>
<p>b. Derecho transitorio.</p>
<p>Como cuesti&oacute;n liminar debe resolverse lo vinculado con la aplicaci&oacute;n del nuevo C&oacute;digo de Procedimientos al caso que se examina toda vez que el recurso extraordinario que prev&eacute; la norma hoy vigente subsume ambos recursos extraordinarios formalmente admitidos en autos bajo la vigencia de la regla derogada (art. 145 C.P.C.C. y T. de Mendoza), de donde si las cuestiones formales se resuelven conforme los preceptos hoy en vigor, es preciso tratar el planteo como una sola v&iacute;a de impugnaci&oacute;n, sin un deslinde argumental que lleve a diferenciar sus contenidos recursivos.</p>
<p>Con esa finalidad debo explicitar que ya esta Corte ha sostenido que el nuevo C&oacute;digo resulta de inmediata aplicaci&oacute;n, siguiendo los preceptos relativos al denominado "derecho transitorio" que las reglas substanciales han establecido sin mayores modificaciones desde la reforma introducida al C&oacute;digo Velezano por la Ley 17711, reafirmada por el art&iacute;culo 7 del C&oacute;digo Civil y Comercial de la Naci&oacute;n vigente. As&iacute; emerge, por lo dem&aacute;s, de la regla de vigencia contenida en el art. 374 del C.P.C.C. y T.</p>
<p>Claro est&aacute; que la excepci&oacute;n a esa regla de aplicaci&oacute;n inmediata se produce, trat&aacute;ndose de procedimientos, ante los actos consumados (lo que se ha dado en denominar derecho consumido) y m&aacute;s espec&iacute;ficamente y en materia de tr&aacute;mites, diligencias y plazos los que ya han comenzado a correr (art. C.P.C.C. y T. Mza.).</p>
<p>Por lo dem&aacute;s no advierto imposibilidad jur&iacute;dica ni agravio constitucional alguno en lo concerniente a los derechos de las partes en el proceso resolviendo la impugnaci&oacute;n en tratamiento como un &uacute;nico recurso extraordinario, del modo en que lo establece la actual regla procesal.</p>
<p>En consecuencia proceder&eacute; a examinar la cuesti&oacute;n en debate siguiendo los argumentos del recurso y sus contestaciones que estimo que conducen a su soluci&oacute;n.</p>
<p>c. Cuesti&oacute;n a resolver.</p>
<p>La cuesti&oacute;n a resolver en la presente causa consiste en determinar si resulta arbitraria o normativamente incorrecta la sentencia que rechaza la acci&oacute;n de amparo incoada por un usuario contra EDEMSA a trav&eacute;s del cual reclama a la Distribuidora el cumplimiento de un acto administrativo -Disposici&oacute;n Gerencial N&deg;0240/15 emanada del EPRE-, dictado en el marco de un reclamo que interpuso el actor ante ese organismo de control.</p>
<p>Adelanto que, en concordancia con lo dictaminado por el Procurador General, considero que el recurso debe ser rechazado, en tanto los razonamientos en que se ha fundado el sentenciante de grado no se muestran apartados de la prueba incorporada, no contrar&iacute;an las reglas de la l&oacute;gica ni se apoyan en consideraciones dogm&aacute;ticas o carentes de razonabilidad, como as&iacute; tampoco trasgreden en forma alguna el ordenamiento jur&iacute;dico.</p>
<p>Es sabido que uno de los requisitos de la acci&oacute;n de amparo es que exista un accionar manifiestamente arbitrario o ilegal por parte del demandado, exigencias que la C&aacute;mara consider&oacute; incumplidas en el caso, resolviendo por tanto el rechazo del recurso. Considero que este argumento dirimente no ha logrado ser rebatido por el quejoso en esta instancia.</p>
<p>El aqu&iacute; censurante ha manifestado en su recurso extraordinario que la acci&oacute;n de amparo intentada pretend&iacute;a obtener el cumplimiento de la Disposici&oacute;n 0240/2015 dictada por el EPRE -la que al no contener vicio alguno y encontrarse debidamente notificada deb&iacute;a ser considerada estable-. Sostiene tambi&eacute;n que dicha Resoluci&oacute;n ordenaba a la Distribuidora realizar en forma inmediata la conexi&oacute;n del medidor en la pilastra definitiva, derivando de ello el amparista que no deb&iacute;a darse m&aacute;s intervenci&oacute;n al organismo regulador (EPRE) para dar soluci&oacute;n a las cuestiones t&eacute;cnicas involucradas, en tanto &eacute;ste hab&iacute;a agotado su intervenci&oacute;n con el dictado de la Disposici&oacute;n mencionada, cuyo cumplimiento exige a trav&eacute;s del amparo.</p>
<p>Teniendo en cuenta, pues, el l&iacute;mite de los agravios, es preciso analizar el contenido, objeto y alcances de ese acto administrativo, a los efectos de determinar la legalidad del accionar de la demandada, quien ha planteado objeciones de tipo t&eacute;cnico para proceder a la conexi&oacute;n.</p>
<p>En esta tarea, verifico que la Disposici&oacute;n 0240/2015 se dict&oacute; como consecuencia de una denuncia realizada por el Sr. Lazzoni, a trav&eacute;s de la cual peticionaba al ente regulador (EPRE) que ordenara a la empresa Distribuidora de Energ&iacute;a El&eacute;ctrica (EDEMSA) efectuar el traslado inmediato del medidor a la pilastra definitiva y el restablecimiento inmediato del servicio, ya que la empresa hab&iacute;a facturado por dicho traslado un monto excesivo, arbitrario e injustificado ($ 2.229,12) y ante la falta de pago hab&iacute;a procedido a suspender el suministro, previo aviso de deuda (cfr. fs. 172/173). Corrido traslado a EDEMSA y ratificada la gesti&oacute;n por parte de la distribuidora, se agreg&oacute; al expediente administrativo un Informe T&eacute;cnico realizado por la Unidad Usuarios del Ente Regulador (fs. 181/182) en el que se cit&oacute; el memo AAC 004/2015, que expresaba que "la tarea cambio de sitio del medidor se inscribe dentro de las actividades reguladas que debe cumplir la Concesionaria para prestar el servicio de distribuci&oacute;n de energ&iacute;a el&eacute;ctrica y por la cual es remunerada a trav&eacute;s de la tarifa". A&ntilde;adi&oacute; tambi&eacute;n ese dictamen que el "traslado o cambio de medidor por aumento de potencia" no se encuentra contemplado entre las causas que puedan originar la suspensi&oacute;n del suministro, llegando con ello a la conclusi&oacute;n de que "se deber&iacute;a: 1. Habiendo cumplimentado los requisitos legales y t&eacute;cnicos por parte del Usuario EDEMSA deber&iacute;a proceder a la Conexi&oacute;n inmediata del medidor en pilastra definitiva sin cargo alguno. 2. EDEMSA deber&iacute;a reanudar en forma inmediata el servicio el&eacute;ctrico dado que el Usuario no ha incurrido la falta de pago de ninguna de las facturas de consumo...." (el destacado me pertenece).</p>
<p>Seguidamente, y en base a este informe t&eacute;cnico, el EPRE dicta la Disposici&oacute;n Gerencial GTS N&deg;0240/15 en fecha 23/09/2015 (fs. 183/184), la que transcribe de manera casi textual los t&eacute;rminos de aquel informe, disponiendo: 1. Habiendo cumplimentado los requisitos legales y t&eacute;cnicos por parte del Usuario EDEMSA debe proceder a la Conexi&oacute;n inmediata del medidor en pilastra definitiva sin cargo alguno" (el destacado me pertenece).</p>
<p>El contenido de dicha resoluci&oacute;n, analizada a la luz de los antecedentes de hecho y derecho con los que contaba el EPRE al momento de su dictado y los tiempos verbales all&iacute; utilizados, no permiten tachar de ileg&iacute;timo o arbitrario el accionar de la demandada EDEMSA que, con posterioridad al dictado de dicha resoluci&oacute;n, invoc&oacute; objeciones de tipo t&eacute;cnico para proceder al traslado del medidor, difiriendo ello para el momento en el que el usuario efectivamente cumplimentara "los requisitos legales y t&eacute;cnicos" a los que aquella Disposici&oacute;n hac&iacute;a referencia.</p>
<p>Para sostener esta interpretaci&oacute;n, tengo en cuenta que conforme lo dispone el art&iacute;culo 30 de la Ley 3909 (art. 30 Ley 9003 B.O. 19/09/2017) -referido al objeto del acto administrativo- &eacute;ste debe ser entendido como "aqu&eacute;llo que &eacute;ste decide, certifica u opina", resultando de toda l&oacute;gica afirmar que la decisi&oacute;n invocada por el amparista (Disposici&oacute;n 0240/15) se refer&iacute;a exclusivamente a la materia espec&iacute;fica que el usuario hab&iacute;a llevado a conocimiento y decisi&oacute;n del EPRE, esto es, la facturaci&oacute;n y suspensi&oacute;n de suministro que denunci&oacute; como indebidas. (cfr. Garc&iacute;a de Enterr&iacute;a, Eduardo, Fern&aacute;ndez, Tom&aacute;s Ram&oacute;n, Curso de Derecho Administrativo. I, 1a. Edici&oacute;n Argentina, L. L., Bs. As., 2006, p. 566).</p>
<p>El contenido del acto -sin&oacute;nimo de objeto seg&uacute;n Marienhoff- es lo que &eacute;ste precept&uacute;a, es el efecto pr&aacute;ctico que el sujeto emisor se propone lograr a trav&eacute;s de su acci&oacute;n voluntaria. Por causa del acto administrativo ha de entenderse los antecedentes o circunstancias de hecho o de derecho que en cada caso llevan a dictarlo. La aparici&oacute;n del acto administrativo en el mundo jur&iacute;dico, si bien puede ser producto exclusivo de la voluntad de la Administraci&oacute;n, en general "responde a una serie de hechos y a&uacute;n de actos preliminares que, unidos, constituyen sus antecedentes, o sea la expresi&oacute;n de su proceso de emanaci&oacute;n. Todos estos elementos pueden ser de inter&eacute;s para aclarar el sentido o alcance del acto dictado, es decir pueden ser de inter&eacute;s para la eventual "interpretaci&oacute;n" del acto administrativo. (Marienhoff, Miguel S., Tratado de Derecho Administrativo, T. II, Abeledo Perrot, Bs. As., 1975, p. 254, 294)</p>
<p>En virtud de ello, mal podr&iacute;a considerarse que con esa Disposici&oacute;n el Ente Regular dirimi&oacute;, decidi&oacute; u opin&oacute; sobre las cuestiones de orden t&eacute;cnico que la empresa distribuidora constat&oacute; con posterioridad a la misma [cfr. nota de Edemsa dirigida al actor (fs. 5), acompa&ntilde;ada por el propio amparista, en la que se se&ntilde;ala que "falta poste para hacer cruce de calle" de fecha 21/10/2015, y relevamiento de fs. 115 de marzo de 2016], puesto que estos aspectos no fueron sometidos a decisi&oacute;n del ente regulador y por tanto, no pueden considerarse incluidos en la decisi&oacute;n adoptada con el alcance pretendido por el recurrente. Por lo dem&aacute;s, las objeciones que imped&iacute;an efectuar el traslado del medidor fueron transmitidas al usuario por EDEMSA seg&uacute;n nota de fecha 21/10/2015 (fs. 5) y tambi&eacute;n por el EPRE seg&uacute;n notas obrantes a fs. 118/119 y 120, todas en fechas anteriores a la interposici&oacute;n del presente amparo, por lo que no se advierte tampoco en este aspecto arbitrariedad o ilegalidad manifiesta en el obrar de la demandada, quien en ning&uacute;n momento silenci&oacute; u omiti&oacute; dar respuesta a los reclamos del usuario.</p>
<p>La interpretaci&oacute;n que propicio se reafirma con la ponderaci&oacute;n de los principios generales del derecho, aplicables l&oacute;gicamente a esta materia (Cfr. Marienhoff, ob. cit., p. 268), tales como la buena fe, confianza leg&iacute;tima, razonabilidad, proporcionalidad, adecuaci&oacute;n de medio a fin, interdicci&oacute;n de la soluci&oacute;n m&aacute;s da&ntilde;osa para conseguir un fin, desviaci&oacute;n de poder, etc. (Garc&iacute;a de Enterr&iacute;a, Fern&aacute;ndez, ob. cit., p. 496-C), los que sirven de gu&iacute;a para interpretar tanto el accionar de la Administraci&oacute;n como del usuario servido, sin que pueda soslayarse tampoco la incidencia del r&eacute;gimen protectorio de consumidores y usuarios (Ley 24240 y art. 42 de la Constituci&oacute;n Nacional). (cfr. en este sentido, Gelli, Mar&iacute;a Ang&eacute;lica, Acciones de clase, derechos y atribuciones razonables de los poderes estatales en materia de tarifas. De "Cepis" a "Abarca"; Sup. Const. 2016 (noviembre), 09/11/2016, 7; LL 2016-F, 212).</p>
<p>En aplicaci&oacute;n de estos criterios, se concluye entonces que la controversia inicial planteada por el usuario ante el EPRE vers&oacute; sobre un tema netamente tarifario, el que fue dirimido por el organismo de control al dictar la Resoluci&oacute;n 0240/15, sin que mediara all&iacute; un pronunciamiento expreso -como pretende el recurrente- en relaci&oacute;n a las cuestiones t&eacute;cnicas que involucraba la conexi&oacute;n definitiva peticionada, en tanto la Administraci&oacute;n no ten&iacute;a sometido a su decisi&oacute;n dicho t&oacute;pico, no contaba con antecedentes o relevamientos que le permitieran expedirse fundadamente y la distribuidora no hab&iacute;a ejercido debidamente su derecho de defensa en relaci&oacute;n a esa tem&aacute;tica.</p>
<p>En virtud de ello, mal podr&iacute;a atribuirse a la demandada EDEMSA un incumplimiento ilegal o arbitrario de dicha resoluci&oacute;n, puesto que ese acto administrativo no resolvi&oacute; la cuesti&oacute;n t&eacute;cnica posteriormente invocada para negar la conexi&oacute;n definitiva. En este sentido, tambi&eacute;n agrego que no se encuentra discutido el car&aacute;cter estable de dicho acto administrativo -con lo cual caen los agravios que consideran ello como determinante para hacer lugar al amparo- puesto que, conforme a la interpretaci&oacute;n que propicio, el acto no posee los efectos y el alcance que el amparista pretende.</p>
<p>Todo ello, sin dejar de reconocer que la redacci&oacute;n del punto 1 de la Disposici&oacute;n 0240/15 no exhibe la claridad deseada al disponer que "habiendo cumplimentado los requisitos legales y t&eacute;cnicos por parte del Usuario EDEMSA debe proceder a la Conexi&oacute;n inmediata del medidor en pilastra definitiva sin cargo alguno", puesto que ello podr&iacute;a ser entendido, si s&oacute;lo se atiende a los t&eacute;rminos de la resoluci&oacute;n, en el sentido de que tales requisitos ya se hab&iacute;an cumplimentado.</p>
<p>Sin embargo, esa interpretaci&oacute;n debe ser descartada de plano si se atiende a los principios antes mencionados -en especial razonabilidad y buena fe- y a los antecedentes con los que contaba el organismo para expedirse sobre la cuesti&oacute;n llevada a su conocimiento -netamente tarifaria y de suspensi&oacute;n indebida del suministro-, razones que impiden en el caso avalar la postura del amparista a m&eacute;rito de la cual pretende la conexi&oacute;n definitiva cuando aun existen objeciones t&eacute;cnicas que deben ser resueltas.</p>
<p>Por lo dem&aacute;s, tampoco podr&iacute;a sostenerse que el acto administrativo se encuentre groseramente viciado en su objeto por contener una "obscuridad o imprecisi&oacute;n esencial e insuperable" (art. 51 Ley 3909), ya que tales caracteres no pueden serle atribuidos desde que la supuesta imprecisi&oacute;n puede ser f&aacute;cilmente superada mediante un razonable esfuerzo de interpretaci&oacute;n, hip&oacute;tesis que, en su caso, no afectar&iacute;a la validez del acto y su regularidad (art. 72&deg; in fine L.P.A.) .</p>
<p>En consecuencia, no luce arbitraria ni normativamente incorrecta la sentencia que rechaza el amparo por no evidenciarse arbitrariedad ni ilegalidad manifiestas en el accionar de la demandada que habiliten la v&iacute;a excepcional del amparo.</p>
<p>Establecido ello, no es necesario ingresar en los restantes agravios -reformatio in peius o err&oacute;nea aplicaci&oacute;n de la Ley de Procedimiento Administrativo-, ya que la falencia constatada impide desde todo punto de vista acoger los recursos interpuestos.</p>
<p>En virtud de lo expuesto, si mi voto resulta compartido por mis distinguidos colegas de Sala, corresponde desestimar los recursos incoados y, en consecuencia, confirmar la decisi&oacute;n recurrida en todas sus partes.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los Dres. P&Eacute;REZ HUALDE y LLORENTE adhieren al voto que antecede.</p>
<p>A LA SEGUNDA CUESTI&Oacute;N, EL DR. JULIO R. G&Oacute;MEZ, DIJO:</p>
<p>Atento lo resuelto en la cuesti&oacute;n anterior, corresponde rechazar los recursos interpuestos y, en consecuencia, confirmar la sentencia dictada por la Segunda C&aacute;mara Civil de Apelaciones de la Segunda Circunscripci&oacute;n Judicial a fs. 259/265 de los autos N&deg;15.754 caratulados "LAZZONI, DANTE JOS&Eacute; C/EDEMSA P/Acci&oacute;n de amparo".</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los Dres. P&Eacute;REZ HUALDE y LLORENTE adhieren al voto que antecede.</p>
<p>A LA TERCERA CUESTI&Oacute;N, EL DR. JULIO R. G&Oacute;MEZ, DIJO:</p>
<p>En cuanto a las costas, corresponde imponerlas al actor perdidoso (art. 36 CPCCTM).</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los Dres. P&Eacute;REZ HUALDE y LLORENTE adhieren al voto que antecede.</p>
<p>Con lo que termin&oacute; el acto procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS:</p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente, la Sala Primera de la Excma. Suprema Corte de Justicia, fallando en definitiva,</p>
<p>RESUELVE:</p>
<p>I. Rechazar los recursos interpuestos a fs. 13/36.</p>
<p>II. Imponer las costas al recurrente vencido. (art. 36 CPCCTM).</p>
<p>III. Regular los honorarios profesionales de la Dra. Silvana PANNOCCHIA, en la suma de pesos TRES MIL CIENTO VEINTE ($ 3.120). (art. 2, 3, 15 L.A. y 33 inc. III C.P.C.C.T.M.).</p>
<p>Reg&iacute;strese. Notif&iacute;quese.</p>
<p>DR. ALEJANDRO PEREZ HUALDE - DR. JULIO RAMON GOMEZ - DR. PEDRO JORGE LLORENTE.</p>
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
