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
<title>Roldan</title>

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
	<div class="expediente">ROLD&Aacute;N CAMILA C/ TURISMO AYMARA S.R.L. Y OTROS S/ DESPIDO</div>
	<div class="fecha">21/06/2018</div>
	<div class="tribunal">
	  <p>TERCERA C&Aacute;MARA DEL TRABAJO DE MENDOZA</p>
    </div>
		
	<div id="ediOrigen">
		
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-112242-AR | MJJ112242 | MJJ112242 </span></p>
			<p class="azul">PARQUES NACIONALES - CONTRATO DE TRABAJO DE TEMPORADA - SOLIDARIDAD LABORAL - DESPIDO SIN CAUSA</p>
			<p>Responsabilidad solidaria de las empresas codemandadas en relaci&oacute;n al despido sin causa decidido por una de ellas respecto al contrato de temporada que la vinculaba con el actor.</p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.- Corresponde acoger parcialmente la demanda deducida y, en consecuencia, condenar solidariamente a las codemandadas, pues si bien las empresas poseen diferente personalidad jur&iacute;dica y realizan actividades propias, en cuanto a las realizadas en el lugar de trabajo de la actora se muestran como empresas relacionadas, bajo igual direcci&oacute;n y control del personal, prest&aacute;ndose ayuda y asistencias mutuos con sus clientes y con los empleados de cada una, que atienden en conjunto a los turistas de ambas empresas.</p> 
                <p>2.- El empleo por temporada otorga al trabajador que lo realiza la calidad de permanente con prestaci&oacute;n discontinua a partir de la finalizaci&oacute;n de la primera temporada, seg&uacute;n regla el art. 97 de la LCT, de modo que adquiere todos los derechos y obligaciones que establece la Ley revestidos de las caracter&iacute;sticas propias del tipo de prestaci&oacute;n.</p>
			</div>
	  </div>
			
		
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
<div id="texto" class="datos">
	
<p>En Mendoza, a los veinti&uacute;n d&iacute;as del mes de junio del a&ntilde;o 2018, reunidos en su Sala de Acuerdos, los Sres. Jueces de la Excma. Tercera C&aacute;mara de Trabajo, Dres. In&eacute;s Rauek de Yanz&oacute;n, y Marcelo Chiarpotti, estando la Dra. Arroyo M&oacute;nica en uso de licencia, trajeron a deliberaci&oacute;n para sentencia definitiva, los autos Nro. 47.033, Caratulados:"ROLDAN CAMILA C/ TURISMO AYMARA SRL P/ DESPIDO" de cuyas constancias,</p> 
 <p>RESULTA: </p>
 <p>1) Que a fs.28 obran agregada la demanda que interpone CAMILA ROLDAN contra TURISMO AYMARA SRL y Aconcagua Trek por la suma de $310.483 o lo que en mas o en menos resulte de la prueba a rendirse en autos, con mas intereses y costas. </p>
 <p>Que ambas empresas prestan servicios a los turistas que realizan monta&ntilde;ismo, que para ascender al cerro Aconcagua necesitan aclimatar el cuerpo, realizan caminatas o "trekking" ascendentes de cinco, ocho o m&aacute;s horas. Los descansos solo pueden darse en lugares planos llamados "Plazas" donde varias empresas brindan servicios por medio de "campamentos". Que las caminatas se realizan bajo la supervisi&oacute;n de Gu&iacute;as asistidos por Ayudantes de Gu&iacute;as generalmente estudiantes avanzados de INEF, que pueden manejar varios idiomas, pues la mayor&iacute;a de los clientes son turistas extranjeros. Es un destino internacionalmente conocido. </p>
 <p>Para el ascenso al cerro Aconcagua deben transitarse en variadas etapas, desde Horcones, a Plaza confluencia y luego de alojarlos y aclimatarse y dormir, se los sube a Plaza Francia. Regresando de la misma forma hasta la ciudad. Que debe brindarles comida y alojamiento. Que el flujo de pasajeros es ascendente y descendente por lo que en las "plazas" se encuentran un n&uacute;mero importante de turistas. Que a todos se los debe atender y servir.Destaca la realizaci&oacute;n de muchas tareas y las enumera (gastron&oacute;micas, hoteler&iacute;a, apoyo log&iacute;stico, administrativas y primeros auxilios). A ello suma las tareas necesarias para el campamento mismo. </p>
 <p>Se explica que para ello se necesita una gran cantidad de campamenteros, en funci&oacute;n de la cantidad de turistas que los campamenteros cobijan. </p>
 <p>Respecto a los hechos jur&iacute;dicamente relevantes del caso: sostiene que la actora ingres&oacute; a trabajar el d&iacute;a 15 de noviembre del 2011 en relaci&oacute;n de dependencia con turismo Aymar&aacute; SRL con la modalidad de trabajo temporario, desempe&ntilde;ando sus tareas en el campamento base en "Plaza confluencia" como campamenteros, percibiendo una remuneraci&oacute;n de $4.500 con un horario de 7,00hs a 15,00 y el per&iacute;odo de la temporada comprendida desde el 15 de noviembre del 2011 hasta el 15 de marzo del 2012 . </p>
 <p>Sostiene que en la siguiente temporada fue nuevamente convocada con la salvedad que su remuneraci&oacute;n ser&iacute;a de $6.800 y el d&iacute;a 22 de noviembre comenz&oacute; sus actividades pero ya no asignada al campamento de "Confluencia", sino al de "Plaza de Mulas". Que no eran buenas las condiciones. </p>
 <p>Afirma que all&iacute; prest&oacute; servicios a los dos campamentos tanto de Aymar&aacute; SRL como de Aconcagua Trek. Que deb&iacute;a dormir en una peque&ntilde;a carpa con temperaturas de hasta -15 grados; que la comunicaci&oacute;n de los empleados se realizaba por medio de radio. </p>
 <p>Sostiene que el horario era extenso, que inclu&iacute;a s&aacute;bados, domingos sin descanso. Relata las tareas. Sostiene que a fin de diciembre del 2012 renunci&oacute; su compa&ntilde;era de campamento. Que el 1/1/13 solicito refuerzos. Que el 4 de enero del 2013 baj&oacute; del campamento para su descanso.Que el 5 de enero del 2013 no le asignaron tareas. </p>
 <p>Que el 17 de enero del 2013 envi&oacute; telegrama donde solicita ser registrada as&iacute; como que se le aclaren las tareas espec&iacute;ficas, adem&aacute;s del pago de algunos rubros bajo apercibimiento y abstenci&oacute;n del debito laboral y de considerar dicha actitud como injuria y darse por despedido. </p>
 <p>Que el d&iacute;a 21 de enero del 2013 Aymar&aacute; SRL niega la relaci&oacute;n laboral. Que Aconcagua Trek le env&iacute;a C.D comunicando que ratifica el despido verbal. La actora afirma que dicho despido no existi&oacute;. </p>
 <p>Que el d&iacute;a 25 de enero del 2013 la actora contesta a Aymar&aacute; d&aacute;ndose por despedida y a Aconcagua rechazando el despido y comunicando que trabajaba para ambas. </p>
 <p>Que el 5 de febrero del 2013 la actora reitera el despido indirecto. </p>
 <p>Que el 14 de marzo del 2013 le env&iacute;a la accionante un telegrama a ambas solicitando la entrega de certificados y que le sea abonada la liquidaci&oacute;n. Funda en derecho. Ofrece prueba. </p>
 <p>II. A fs. 52 se presenta la codemandada Aconcagua Trek SRL y con-testa demanda solicitando su rechazo con costas. </p>
 <p>Sostiene que la empresa era de Rudy Para por m&aacute;s de 20 a&ntilde;os de servicios en el Parque Aconcagua, reconocido y con alto grado de experiencia y excelencia. </p>
 <p>Que la misma fue cedida en noviembre del 2012 a los Sres. Villolo y Palma. Que tiene relaci&oacute;n con Turismo Aymar&aacute; SRL que comenz&oacute; con tareas en alta monta&ntilde;a mucho despu&eacute;s que Aconcagua cuando se satura resulta ser cliente de Aconcagua Trek en el aspecto de prestar servicio de campamento. </p>
 <p>Que en la temporada 2012/ 2013 contrato a la actora que hab&iacute;a trabajado para otra empresa para prestar servicios en Plaza de mulas. Que la actora se llev&oacute; mal con su compa&ntilde;era y no calificaba para el cargo, por lo que se la despidi&oacute; verbalmente y se le dijo que dejara el campamento.Que dicho despido fue ratificado al contestar el emplazamiento de la actora. </p>
 <p>Que luego la actora no concurri&oacute; a cobrar por lo que reconoce que se le adeuda el salario del mes de diciembre 2012 y la indemnizaci&oacute;n por despido. </p>
 <p>Que desconoce el reclamo por la temporada 2011/2012 ya que la misma trabaj&oacute; para otra empresa. </p>
 <p>Al respecto de las horas extras sostiene es un desprop&oacute;sito las afirmaciones de la actora ya que el inicio de las tareas en monta&ntilde;a no se hacen antes de las 10 hs de la ma&ntilde;ana, con el desayuno y luego el almuerzo y teniendo descanso desde las 16, por cinco horas hasta la cena. </p>
 <p>Que la subida a la monta&ntilde;a se hace en noviembre para preparar el campamento, en diciembre existe poca actividad y la gente tiene varios d&iacute;as de descanso y es reci&eacute;n en enero y febrero cuando ascienden los expedicionarios y por tanto es del mayor volumen de tareas. </p>
 <p>Que siempre se dan los d&iacute;as de descanso pero los trabajadores no bajan porque es dificultoso el traslado y vuelta a subir. </p>
 <p>En referencia a la liquidaci&oacute;n sostiene que: rechaza el salario denunciado ya que el que se aplica es el de UTGRA que asciende a $ 4.184 siendo el tope indemnizatorio conforme el art. 245 de $ 4.018,97.- </p>
 <p>Que se rechazan los rubros de la temporada 2011/2012 por ser la relaci&oacute;n laboral de la actora mantenida con otra empresa. Que la extensi&oacute;n de la temporada es hasta febrero. Rechaza adem&aacute;s las multas del art. 8 y15 de la LNE, ya que el despido fue comunicado el 4 de enero y ratificado el d&iacute;a 21 de enero, por emplazamiento no vigente la relaci&oacute;n laboral. </p>
 <p>Que la prestaci&oacute;n de trabajo de tres meses para Aymar&aacute; y un mes y medio para Aconcagua, por lo que entiende desproporcionado el reclamo por la suma de $ 310.000. </p>
 <p>Ofrece prueba. Funda en derecho. </p>
 <p>III. A fs. 59 y 60 obra el edicto llamando a temporada por Aymar&aacute; SRL el d&iacute;a 5 de noviembre del 2012. A fs.65 la codemandada Turismo Aymar&aacute; SRL se hace parte y contesta la demanda solicitando el rechazo con costas. Sostiene que reconoce que la actora cumpl&iacute;a funciones en "Confluencia" en la temporada 2011/2012 desde noviembre del 2011 a febrero del 2012. </p>
 <p>Sostiene que cit&oacute; al inicio de la temporada a&ntilde;os 2012 /2013 y la actora no se present&oacute; a trabajar para la nueva temporada. </p>
 <p>Que la accionante era categor&iacute;a 3 del Convenio de UTGRA con una remuneraci&oacute;n a febrero del 2012 de $ 3.289. </p>
 <p>Destaca las diferencia entre las empresas demandadas sosteniendo que Aymar&aacute; es una empresa de turismo, con larga trayectoria que hace unos a&ntilde;os comenz&oacute; con la actividad de organizaci&oacute;n de expediciones al Parque Provincial Aconcagua , entre otros muchos servicios tur&iacute;sticos que desarrolla. Como turismo internacional, emisi&oacute;n de pasajes, organizaci&oacute;n de eventos, turismo de vinos, estudiantil y quincea&ntilde;eras entre otros. Que Aconcagua Trek organiza expediciones con grupos a los que les presta la totalidad de los servicios que necesitan para subir al Aconcagua, desde el transfer del Aeropuerto, alojamiento, gu&iacute;as, comidas, porteadores, etc., y organiza eventualmente expediciones y su actividad sustancial es prestar servicios de comidas en campamentos y transporte de mulas. </p>
 <p>Reconoce que desde hace varios a&ntilde;os trab&oacute; una relaci&oacute;n comercial y personal con el fundador de Aconcagua Trek Rudy Parra eximio andinista y excelente persona siendo cada vez m&aacute;s fluida la compra de servicios por parte de Aymar&aacute; a Aconcagua Trek. Relaci&oacute;n que continu&oacute; cuando Rudy decidi&oacute; asociarse en el negocio con Ebert Orono y constituyendo una SRL. </p>
 <p>Destaca que la relaci&oacute;n era la siguiente:Aconcagua tiene un pico de trabajo muy importante en enero por lo que Aymar&aacute; prestaba los servicios con su organizaci&oacute;n, pero cuando el volumen de trabajo sobrepasaba contrataba esos servicios de Aconcagua Trek fundamentalmente comida en campamentos y trasporte de mulas. </p>
 <p>Que la relaci&oacute;n data de muchos a&ntilde;os y se ha mantenido en todas las temporadas , extendi&eacute;ndose a la relaci&oacute;n entre los empleados de las empresas y sostiene que es usual que por el volumen de trabajo y la confianza que sus gu&iacute;as se manejen en el campamento de Aconcagua Trek como si fuera su casa. Recibiendo por parte de Aconcagua Trek un trato familiar, no solo por lo importante de su calidad como cliente sino por la calidad de sus due&ntilde;os. </p>
 <p>Que luego Rudy Parra decidi&oacute; vender su empresa a fines del a&ntilde;o pasado, y que con los nuevos due&ntilde;os convino continuar con la misma relaci&oacute;n tal fluida entre ambas empresas. Que la actora pretende confundir al tribual al hacer aparecer como que son la misma empresa. Que el Aconcagua es una ciudad muy chica que todos se conocen y si bien hay 20 prestadores de servicios la mayor&iacute;a la manejan tres empresas, entre ellas las demandadas, adem&aacute;s de haber tra bajado para la temporada anterior para Aymar&aacute;. Luego decidi&oacute; una nueva relaci&oacute;n con Aconcagua Trek, la que si no fue de su agrado no es responsabilidad de Aymar&aacute;. </p>
 <p>Se opone a prueba. Impugna liquidaci&oacute;n. Ofrece prueba. </p>
 <p>IV. A f. 93 la actora contesta el traslado del art. 47 del C.P.L. Desconoce la autenticidad del contrato de cesi&oacute;n de cuotas de capital y el ofrecimiento de prueba. </p>
 <p>Reconocimiento expresado de la documentaci&oacute;n acompa&ntilde;ada. </p>
 <p>Impugna las pruebas confesionales ofrecidas por las accionadas. Ofrece prueba. </p>
 <p>V. A fs. 107 obra el auto de admisi&oacute;n de prueba; a fs.121 obra el dictamen pericial, a fs. 146 se agrega el informe de Ministerio de ambiente y desarrollo, a fs. 155 obra el oficio al Correo, a fs. 164 se agrega el informe de la AFIP; a fs.170 obra otro informe del correo. A fs. 176/205 se agrega el expediente de Inscripci&oacute;n de la S.A. de Aymar&aacute;. </p>
 <p>A fs. 229 es fijada fecha para la realizaci&oacute;n de la audiencia de Vista de Causa, labr&aacute;ndose acta a fs. 240.- </p>
 <p>A fs. 229 obra la informaci&oacute;n que Aymar&aacute; SRL se encuentra en CONCURSO PREVENTIVO. </p>
 <p>Por lo que el Tribunal, de conformidad con lo establecido por el art. 69 de la LCT, procedi&oacute; a plantear y a resolver las siguientes cuestiones: </p>
 <p>PRIMERA CUESTION: EXISTENCIA DE LA RELACI&Oacute;N LABORAL. </p>
 <p>SEGUNDA CUESTION: PROCEDENCIA DE LA DEMANDA. </p>
 <p>TERCERA CUESTION: LAS COSTAS. </p>
 <p>SOBRE LA PRIMERA CUESTION LA DRA. RAUEK DE YANZON DIJO: </p>
 <p>I: La relaci&oacute;n laboral es un hecho parcialmente admitido entre las partes. Tambi&eacute;n han reconocido ambas partes que la actora era trabajadora de temporada (permanentes-discontinuos). </p>
 <p>Ambas partes reconocen que la actora trabaj&oacute; en el periodo 2011/2012 en el parque Aconcagua en Confluencia y parte del periodo 2011/2013 en Plaza de Mulas. </p>
 <p>La controversia radica en el hecho que mientras la actora sostiene que trabaj&oacute; para ambas empresas en los dos periodos y que la relaci&oacute;n se extingue por despido indirecto. Las demandadas cada una controvierte argumentando que: son dos empresas distintas, que se conocen y son clientes; aseveran que la actora trabaj&oacute; en la primera temporada para Aymar&aacute; SRL y que dicha relaci&oacute;n concluye en raz&oacute;n que la actora no se present&oacute; ante el llamado de la temporada siguiente produci&eacute;ndose la extinci&oacute;n del contrato de temporada. La empresa Aconcagua reconoce que la accionante ingres&oacute; en la temporada siguiente a la de Aymar&aacute;, es decir en el lapso 20012/2013 y que fue despedida verbalmente. Es decir ese periodo (2012/2013) se present&oacute; a trabajar en Aconcagua Trek, que es la relaci&oacute;n donde se produjo el distracto verbal luego ratificado por telegrama. . </p>
 <p>En definitiva oponen las demandadas a lo afirmado en la demanda que la relaci&oacute;n laboral de la actora con las demandadas son relaciones sucesivas individualmente con cada empresa y que finalizaron con independencia por diferentes motivos.As&iacute; planteada la litis en cuanto a este tema debemos verificar las caracter&iacute;sticas de la relaci&oacute;n laboral de la actora con las demandadas. </p>
 <p>An&aacute;lisis de la prueba respecto de estos hechos: </p>
 <p>a) La codemandada Aymar&aacute; SRL presenta el edicto del llamado a la temporada 2012/2013 y se agrega copia a fs. 59 Y 60. All&iacute; se comunica que deber&aacute;n concurrir a Calle Beltr&aacute;n 352 de Godoy Cruz a fin de manifestar su voluntad ( fs. 62) </p>
 <p>b) la pericial contable: a fs.121 afirma que la Codemandada Aymar&aacute; SRL lleva libros en legal forma, que la actora no se encontraba registrada. </p>
 <p>c) A fs. 146 obra el informe de la Secretar&iacute;a de Ambiente y desarrollo sustentable donde informa que: -Turismo Aymar&aacute; SRL presta servicios seg&uacute;n documentaci&oacute;n desde la temporada 2000-2001; </p>
 <p>-Que la empresa Aconcagua Trek SRL lo hace desde el 2006 pero anteriormente en forma unipersonal por Rudy Parra. </p>
 <p>- Que la actora est&aacute; inscripta como campamentera: a) la temporada 2011/2012 para Turismo Aymar&aacute; con baja en febrero del 2012 </p>
 <p>b) la temporada 2012/2013 para Aconcagua con alta en noviembre del 2012 pero no figura la baja. </p>
 <p>d) a fs 222 obra el informe de persona jur&iacute;dica donde informa que los propietarios de las cuotas sociales de Aconcagua Trek desde mayo del 2008 son Luis Parra y Orona. </p>
 <p>e) A fs. 147/149 se advierte que las empresa demandadas poseen distintas inscripciones den AFIP, cada una con su n&uacute;mero. </p>
 <p>f) a fs. 176 y sgtes. obra el contrato social de Aymar&aacute; SRL con su objeto social de turismo en organizaci&oacute;n de viajes con socios Sjoberg y Longas de Redondo con inscripci&oacute;n en septiembre del 1991( fs. 182y 193 ) introduciendo a Manuel Mart&iacute;n como socio (saliendo Sjoberg de esa calidad) y fijan domicilio legal en 9 de julio de 1023de ciudad Mendoza ( fsl 190); luego es modificado por el de Av. Espa&ntilde;a 735 de ciudad ( fs. 203). </p>
 <p>g) a fs. 71/75 obra el contrato social de Aconcagua Trek SRL de fecha mayo del 2006 con socios Parra y Orona. </p>
 <p>A fs.43 obra la cesi&oacute;n que hacen Luis Alberto Parra y Orona a Videla y Palma de las cuotas de la Sociedad Aconcagua Trek SR. En noviembre del 2012. </p>
 <p>A fs. 203 obra el contrato social de Aconcagua TRek SRL de abril del 2013 , con socio Videla y Palma </p>
 <p>h) A fs. 39 y 40 obra el informe al Centro de Visitantes dirigido al Guarda parque Sr. Prause donde se le comunica: la documentaci&oacute;n del personal de la temporada 2012/13 el dia 21 de noviembre del 2012 que desarrollar&iacute;a actividades en el Parque Aconcagua figurando la actora y otra campamentera la Srta. Huerta. </p>
 <p>A fs. 39 se comunica tambi&eacute;n a la Guarda parque la baja de la actora Sra. Camila Rold&aacute;n campamentera, como personal de temporada a partir del 4 de enero del 2013, (nota de fecha 17 de enero del 2013). </p>
 <p>i) no se valoran la documental de fs. 82-92 por haberse introducido al expediente fuera de los t&eacute;rminos legales para el ofrecimiento de prueba, y por tanto se incurre en violaci&oacute;n del art. 18 de la CN en cuanto al proceso legal por lo que, de fundamentar nuestra argumentaci&oacute;n en dicho instrumento, podr&iacute;a significar la anulaci&oacute;n de la presente sentencia. </p>
 <p>j) Testimoniales: De la declaraci&oacute;n de Mar&iacute;a Lorena Teruel surge que la declarante ingres&oacute; a Aymar&aacute; SRL el a&ntilde;o en que la actora no trabaj&oacute; en Confluencia, que en su campamento el logo era de Aconcagua Trek pero que la firma que los contrataba era Aymar&aacute;, que los dep&oacute;sitos de Aymar&aacute; estaban en Calle Beltr&aacute;n. Que la actora entr&oacute; junto con ella a trabajar en la temporada 2012/2013 pero la credencial al campamento la d&aacute; la empresa que te contrata. Que en Confluencia donde la testigo trabajaba, la gente solo permanece hasta tres d&iacute;as, pero en Plaza de Mulas se quedan hasta 7 d&iacute;as. Que all&iacute; en Plaza de Mulas trabajaban la actora y otra chica Daniela Huerta que renuncia (destacamos que menciona a la misma persona que se incluye en el informe de fs.39 a la Guarda parque). Que las ordenes las daban Federico y Charli (no conoce apellidos) para los dos campamentos, Tanto el de Aymar&aacute; como el de Aconcagua; que a la testigo le pagaba Aymar&aacute; en calle Beltr&aacute;n. </p>
 <p>Por su parte la Testigo Laila Iadad sostuvo haber trabajado junto a la actora la temporada 2012/2013, la accionante en el campamento de Aconcagua Trek en Plaza de Mulas y la testigo en la de Aymar&aacute; de Confluencia; manifest&oacute; que ten&iacute;an igual jefe, iguales actividades, que trabajaban full time, que no se para nunca, que atend&iacute;an clientes de las empresas, que el campamento de Aconcagua Trek era m&aacute;s chico que el de Aymar&aacute;. </p>
 <p>Por tanto, en el caso entendemos probado: </p>
 <p>1. Las codemandadas son dos empresas diferentes con sus socios, inscripciones en AFIP, contratos, objetos y domicilios legales propios y distintos. </p>
 <p>2. Que es reconocido que ambas empresas en cuanto a la prestaci&oacute;n de servicios en el Parque Aconcagua se ayudaban y prestaban asistencia mutua. Asimismo las &oacute;rdenes para quienes trabajaban all&iacute;, tanto de una como de otra empresa, eran por las mismas personas. </p>
 <p>3. Que la actora fue campamentera en la temporada 2011/2012 para Aymara SRL en Confluencia y en la temporada 2012/2013 para Aconcagua Trek SR en Plaza de Mulas. </p>
 <p>4. Que la actora cuando trabaj&oacute; Aconcagua TRek (respecto de la temporada 2012/2013 iniciada en noviembre del 2012) le dan de baja para el 4 de enero del 2012. </p>
 <p>An&aacute;lisis legal: </p>
 <p>Conforme el art. 96 de la LCT el trabajo de temporada se encuentra caracterizado por: a) provenir de una actividad propia del giro de la empresa, b) realizada en determinadas &eacute;pocas del a&ntilde;o y, c) sujeto a repetirse en cada ciclo. </p>
 <p>Este tipo de empleo otorga al trabajador que lo realiza la calidad de permanente con prestaci&oacute;n discontinua a partir de la finalizaci&oacute;n de la primera temporada, seg&uacute;n regla el art. 97 de la LCT.Es decir, que adquiere todos los derechos y obligaciones que establece la ley revestidos de las caracter&iacute;sticas propias del tipo de prestaci&oacute;n. </p>
 <p>Por otra parte si bien las empresas poseen diferente personalidad jur&iacute;dica y realizan actividades propias, sin embargo en cuanto a las realizadas en el Parque Aconcagua se muestran como empresas relacionadas, bajo igual direcci&oacute;n y control del personal, prest&aacute;ndose ayuda y asistencias mutuos con sus clientes, y que con los empleados de cada una, que atienden en conjunto a los turistas de ambas empresas. </p>
 <p>Por tanto, entiendo que en cuanto a las responsabilidades provenientes de la relaci&oacute;n de trabajo en el Parque Aconcagua, No puede serles aplicadas las responsabilidades del art. 31 de la LCT, atento que no se ha demostrado que hayan mediado maniobras fraudulentas o conducci&oacute;n temeraria, requisito legal necesario para la aplicaci&oacute;n de tal normativa. </p>
 <p>Si se advierte aqu&iacute; una cesi&oacute;n y utilizaci&oacute;n indistinta del personal sin que comprenda al establecimiento. Mas all&aacute; de si existi&oacute; o no conformidad del personal, ambas empresas corresponde que respondan solidariamente por las obligaciones resultantes de la relaci&oacute;n de trabajo, en virtud de lo establecido por el art. 229LCT. </p>
 <p>En consecuencia, arribo a la conclusi&oacute;n de que, de todos los elementos analiza dos, surge configurado el supuesto del art. 96 de la LCT., en el que la actora configur&oacute; una relaci&oacute;n de trabajo de temporada como campamentera primero para la Empresa Aymar&aacute; SRL ( 2011-2012) y luego para la empresa Aconcagua TREk SRL ( 2012/2013); asi como que ambas empresas utilizaban el personal de cada una de ellas para el servicio de los clientes de AMBAS en el Parque Aconcagua (tanto en Confluencia como en Plaza de Mulas), lo que las hace solidariamente responsables por el personal all&iacute; utilizado, aunque sean empresas diferentes. </p>
 <p>As&iacute; voto. </p>
 <p>A LA MISMA CUESTION EL DR. CHIARPOTTI DIJO: que por fundamentos similares adhiere al voto e antecede. </p>
 <p>SOBRE LA SEGUNDA CUESTION LA DRA. RAUEK DE YANZON DIJO: </p>
 <p>I.-La actora solicita el pago de las indemnizaciones correspondiente a un despido indirecto.La empresa Aconcagua Trek SRL sostuvo haberla despedido verbalmente. </p>
 <p>II.-As&iacute; trabada la litis corresponde verificar la procedencia de las acciones entabladas conforme a la prueba y derecho aplicable. </p>
 <p>Son hechos controvertidos: a) la existencia de un despido verbal; b) la procedencia del despido indirecto. </p>
 <p>An&aacute;lisis de la prueba sobre los hechos controvertidos. </p>
 <p>1. Aconcagua Trek el d&iacute;a 17 de enero 2013 comunica a la Guarda parque que da de baja a la actora con fecha 4 de enero. (conforme analiz&aacute;ramos ut supra). Fs. 39 y 40 . </p>
 <p>2. La actora emplaza el 21 de enero 2013 a que la registre, a que le sea abonados los rubros que indica y que le otorguen tarea efectiva. ( fs. 16) </p>
 <p>3. La codemandada Aconcagua Trek ratifica el despido verbal del 4 de enero 2013 y coloca liquidaci&oacute;n a su disposici&oacute;n. (fs. 25). </p>
 <p>4. La actora se da por despedida el 25 de enero del 2013 de ambas empresas ( fs. 18 y 19). Reitera el despido a fs. 20 el d&iacute;a 5 de febrero del 2013. </p>
 <p>5. La actora rechaza el despido verbal a fs. 21. </p>
 <p>Valorando la prueba instrumental de fs. 39 y 40 y las testimoniales, entendemos que se encuentra probado que la empresa Aconcagua Trek SRL le dio de baja a la actora el 4 de enero comunicando su decisi&oacute;n al guarda parque en fecha 17 de enero del a&ntilde;o 2013. </p>
 <p>Que el despido indirecto se produce el 25 de enero del 2013. </p>
 <p>Si bien el momento en que el contrato se extingue es instant&aacute;neo, el proceso que lleva a ese resultado puede tener un cierto desarrollo en el tiempo, del que se pueden derivar conflictos temporales de normas y derechos. La cuesti&oacute;n tiene su inter&eacute;s, pues el momento del distracto determina en principio una serie de obliga-ciones de fundamental importancia para las partes.. Toda vez que el contrato se extingue a consecuencia de un "acto jur&iacute;dico" sea este unilateral o bilateral, expreso o t&aacute;cito, producir&aacute; sus efectos s&oacute;lo desde el momento en que se verifique su perfeccionamiento es decir, desde el instante en que la expresi&oacute;n unilateral o bilateral de voluntad trasciende del &aacute;mbito emisor de manera que efectivamente posibilite el cumplimiento de su finalidad, es decir, la cesaci&oacute;n definitiva de los efectos del contrato." (Herrera, Enrique, Extinci&oacute;n de la relaci&oacute;n de trabajo; Astrea.1987, pg. 439) </p>
 <p>Por tal motivo la rescisi&oacute;n de contrato que primero se produce en el tiempo es el despido verbal que la empresa invoca y prueba con dicha documental. Por tanto entendemos que el presente caso debe ser analizado desde la perspectiva de este instituto. </p>
 <p>II. El DESPIDO </p>
 <p>a) Existencia de justa causa para la extinci&oacute;n de la relaci&oacute;n laboral. El art.242 LCT. concede a las partes la facultad de denunciar el contrato fundado en justa causa en caso de inobservancia de la otra de las obligaciones resultantes del mismo que configuren injuria y que por su gravedad no consienta la prosecuci&oacute;n de la relaci&oacute;n laboral. </p>
 <p>En el presente caso es el empleador quien manifiesta su voluntad de no recibir la prestaci&oacute;n de los trabajadores. En ejercicio del "pacto comisorio" que lleva impl&iacute;cito el contrato, ejercit&oacute; su facultad de efectuar un despido directo.Por lo que no es necesario analizar la existencia o no de injuria. </p>
 <p>En cuanto al momento en que se produce el distracto queda fijado en el momento la actora baja a Mendoza el d&iacute;a 4 de enero del 2013 y no se les permite la entrada al Parque Aconcagua como campamentera personal temporario, es decir el 17 de enero del 2013. </p>
 <p>Por ello resulta innecesario tratar los posteriores despachos telegr&aacute;ficos ya que no modifican la plataforma f&aacute;ctica probada en autos y que son posteriores al hecho del distracto. </p>
 <p>En conclusi&oacute;n consideramos que el contrato de temporada de la actora es rescindido por despido verbal producido por Aconcagua TREK SRL el 4 de enero del 2013. </p>
 <p>b) El contrato de temporada: </p>
 <p>Dijimos al tratar la primera cuesti&oacute;n que el contrato de temporada es un contrato de duraci&oacute;n indeterminada de prestaci&oacute;n discontinua y que le son aplicables las normas de la LCT comunes en cuanto resulten compatibles (art. 97 LCT). </p>
 <p>El Dr. Livellara al tratar las obligaciones de las partes al comienzo de la temporada expresa que: "Frente a las particularidades del contrato de temporada, donde se alternan per&iacute;odos de actividad con per&iacute;odos de receso, el comportamiento de las partes al reinicio de temporada reviste singular importancia para la continuidad del contrato. . A partir de la modificaci&oacute;n del texto del art. 98 de la LCT por el art. 67 de la ley 24013, se pone a cargo del empleador el llamado al reintegro del trabajador, previo al inicio de cada temporada, variando la directiva que el texto anterior a la reforma inclu&iacute;a, en cuanto impon&iacute;a en cabeza del trabajador la carga de comunicar la disposici&oacute;n de desempe&ntilde;ar el cargo o empleo, "en tiempo &uacute;til y oportuno, antes de la iniciaci&oacute;n de cada temporada." (Livellara; Carlos: D.T. 2003-B-1801). </p>
 <p>El caso de autos:El empleador contrat&oacute; a la actora y la misma comenz&oacute; desde el inicio de temporada 2012/2013 21 de noviembre del 2012-A su vez luego la despide en el momento el 4 de enero del 2013. </p>
 <p>Por tanto, la actitud asumida por el empleador reviste el car&aacute;cter de un despido sin causa durante la temporada. Entendemos por tanto que resultan de aplicaci&oacute;n a este caso las normas de art&iacute;culos 231 a 233 y 245 de la LCT, por ser contratos de temporada concertados y celebrados con anterioridad al 1/10/98. (es decir no es de aplicaci&oacute;n los arts. 6 y 7 de la ley 25013.). </p>
 <p>c) Computo de la antig&uuml;edad: </p>
 <p>El presente caso presenta la particularidad de que la antig&uuml;edad de la trabajadora presenta dos puntos de abordaje y an&aacute;lisis: </p>
 <p>1. Desde la perspectiva del empleador: Primera hip&oacute;tesis es si debe considerarse la antig&uuml;edad de la actora desde la temporada 2011/2012 realizada para Aymara SRL sumada a la realizada en Aconcagua TREK SRL; es decir una antig&uuml;edad de (noviembre, diciembre de 2011, enero y febrero de 2012 mas noviembre diciembre del 2012 y enero del 2013, es decir de 7 meses . O, Segunda hip&oacute;tesis, debe solo computarse una antig&uuml;edad desde que comenz&oacute; a Trabajar para Aconcagua TREK SRL , es decir, noviembre y diciembre del 2012 y enero del 2013, es decir tres meses. </p>
 <p>Hemos arribado a la conclusi&oacute;n que las empresas demandadas son dos personas jur&iacute;dicas diferentes pero que en el Parque Aconcagua trabajaban ayud&aacute;ndose y con empleados de cada uno para la atenci&oacute;n de clientes de ambas, ayud&aacute;ndose mutuamente. Por tanto, nos parece m&aacute;s l&oacute;gico concluir que la actora, si bien trabaj&oacute; para una empresa primero y luego para otras en virtud de las cesiones de personal que ambas empresa hac&iacute;an rec&iacute;procamente. Debe ser computada la antig&uuml;edad desde la primera temporada. </p>
 <p>Por tanto concluyo que debe computarse una antig&uuml;edad de 7 meses. </p>
 <p>2. Desde la perspectiva de interpretar como se entiende el tiempo efectivamente trabajado. Ello por cuanto el art.18 de la LCT refiere que el tiempo de servicio debe ser computado en funcion del tiempo efectivamente trabajado desde el comienzo de la vinculaci&oacute;n. </p>
 <p>Sardegna nos dice que son dos las soluciones propuestas : una que el tiempo efectivamente trabajado es durante los periodos de actividad de la explotaci&oacute;n a la que adhiere y es la mayoritaria . Esta se encuentra respaldada por el art. 18 LCT. Otra tesis, la minoritaria, sostiene que lo es desde el tiempo en que comenz&oacute; la vinculaci&oacute;n permanente estimando que los lapsos de inactividad son meros periodos de interrupci&oacute;n o suspensi&oacute;n del contrato. (cfr. Sardegna, Enrique; Ley de contrato de Trabajo, Ed. Universidad; 7ma edici&oacute;n pg. 339) </p>
 <p>Nosotros adherimos a la tesis mayoritaria respaldada en el art. 18 LCT sosteniendo que es el tiempo efectivamente trabajado, en este caso 7 meses. </p>
 <p>De todas maneras en el presente caso la ecuaci&oacute;n da el mismo resultado si cont&aacute;ramos por una o con otra teor&iacute;a. En ambas arroja solo un periodo de antig&uuml;edad. </p>
 <p>En conclusi&oacute;n : atento lo establecido por el art. 97 y 232, 233 y 245y ante la resoluci&oacute;n del contrato sin causa ( despido verbal ) que ha provocado la extinci&oacute;n de la relaci&oacute;n laboral por voluntad del empleador resultan procedentes tanto la reclamada por antig&uuml;edad </p>
 <p>Destacamos que ha sido reclamado en autos o ha sido demandado el rubro Da&ntilde;os y Perjuicios fijada por los arts 97 y 95 de la LCT: (El art.97 de la LCT, requiere entre otras condiciones para ser titular del derecho a los da&ntilde;os y perjuicios, que: a) est&eacute;n pendientes los plazos de la temporada y b) que el trabajador se encontrara prestando servicios y c) que se extinga la relaci&oacute;n por despido sin causa.) . Sin embargo lo llama en la demanda "integraci&oacute;n de temporada. </p>
 <p>d) Liquidaci&oacute;n: </p>
 <p>Al respecto tomaremos la liquidaci&oacute;n efectuada por el perito contador y contenida en el dictamen de fs. 121.Ello por cuanto si bien fue observada por la actora, dicha actitud fue sin dar motivos o fundamento alguno ni manifestar impugnaci&oacute;n . En conclusi&oacute;n ante dicho acto sin fundamentaci&oacute;n y ante la admisi&oacute;n de la demandada al respecto la misma debe considerarse como consentida. </p>
 <p>1. Indemnizaci&oacute;n por antig&uuml;edad por la asuma de $ 4.184. </p>
 <p>2. Preaviso fue reclamado $4184 e i ntegraci&oacute;n por la suma de $ 4184 </p>
 <p>3. 3. SAC 2011 por la suma de $ 405, </p>
 <p>4. SAC 2012 por la suma de $ 168 </p>
 <p>5. indemnizaci&oacute;n de los art. 8 y 15 de la LNE, fueron reclamados una vez extinguida la relaci&oacute;n . Por lo que no corresponde dicho rubro. </p>
 <p>6. Reclama en subsidio de las Multas de la LNE , la aplicaci&oacute;n de la ley 25.323: De las cartas documentos agregadas en autos se advierte que actora emplaza conforme lo establece el art. 1 y 2 de la ley 25323. y deben ser rechazadas por la sumas de 23.363,41 y 47.458. </p>
 <p>La ley 25323 (B.O. 11/10/00) dispone en su art. 1 que "Las indemnizaciones previstas por las leyes 20.744 art&iacute;culo 245 y 25.013 art&iacute;culo 7, o las que en el futuro las reemplacen, ser&aacute;n incrementadas al doble cuando se trate de una relaci&oacute;n laboral que al momento del despido no est&eacute; registrada o lo est&eacute; de modo deficiente. Para las relaciones iniciadas con anterioridad a la vigencia de la presente ley, los empleadores gozar&aacute;n de un plazo de treinta d&iacute;as contados a partir de dicha oportunidad para regularizar la situaci&oacute;n de sus trabajadores, vencido el cual le ser&aacute; de plena aplicaci&oacute;n el incremento dispuesto en el p&aacute;rrafo anterior. El agravamiento indemnizatorio establecido en el presente art&iacute;culo, no ser&aacute; acumulable a las indemnizaciones previstas por los arts. 8, 9, 10 y 15 de la ley 24.013". </p>
 <p>El art.2 establece que "Cuando el empleador, fehacientemente intimado por el trabajador, no le abonare las indemnizaciones previstas en los art&iacute;culos 232, 233 y 245 de la ley 20.744 y los art&iacute;culos 6 y 7 de la ley 25.013, o las que en el futuro las reemplacen, y consecuentemente lo obligare a iniciar acciones judiciales o cualquier instancia previa de car&aacute;cter obligatorio para percibirlas, &eacute;stas ser&aacute;n incrementadas en cincuenta por ciento. Si hubiera existido causas que justifiquen la conducta del empleador, los jueces, mediante resoluci&oacute;n fundada, podr&aacute;n reducir prudencialmente el incremento indemnizatorio dispuesto en el presente art&iacute;culo hasta la eximici&oacute;n de su pago". </p>
 <p>En definitiva, la ley 25.323 impone sanciones de tipo pecuniario al trabajo no registrado y sanciona el despido sin causa abusivo. La misma no es aplicable al empleo p&uacute;blico, servicio dom&eacute;stico y a los trabajadores agrarios, atento que los mismos no se encuentran comprendidos en la LCT. (art.2) y trat&aacute;ndose de penalidades, cuya interpretaci&oacute;n debe ser restringida, no se puede hacer extensivas las multas a los reg&iacute;menes exclu&iacute;dos de la LCT. </p>
 <p>En consecuencia, resulta procedente este rubro por las sumas indicadas en la pericia contable que asciende a la suma de $ 4.184 </p>
 <p>7. Salario adeudado: no se indica cual es el mes adeudado, pero atento que la demandada Aconcagua TREK reconoci&oacute; que la actora no concurri&oacute; a cobrar y que la despidi&oacute; en enero del 2013, entendemos que es el mes de diciembre del 2012. La misma resulta procedente por la suma de $ 4184. </p>
 <p>8. Vacaciones no gozada por el per&iacute;odo de temporada 2011/ 2012 y 2012/ 2013, y atento el tiempo efectivamente trabajado ( SIETE MESES) corresponde seg&uacute;n los art. 155 /157 de la LCT. Liquidar la suma de pesos 4.184 por ambos per&iacute;odos. </p>
 <p>9. Integraci&oacute;n de temporada o da&ntilde;os y perjuicios del art. 97 resultan procedentes por el mes de febrero, que seg&uacute;n los pruebas de autos era cuando terminaba la temporada.Por tanto resulta procedente por la suma de $ 4.184 . </p>
 <p>SAC sobre integraci&oacute;n, sobre preasviso, sobre vacaciones, sobre integraci&oacute;n de temporada. Esta C&aacute;mara tiene reiteradamente dicho que aun correspondiendo el Sueldo Anual Complementario sobre la remuneraciones del trabajador, el SAC se extrae sobre un &iacute;tem remuneratorio. En los supuestos de indemnizaci&oacute;n por integraci&oacute;n, indemnizaci&oacute;n sustitutiva de preaviso, indemnizaci&oacute;n sustitutiva de vacaciones e indemnizaci&oacute;n por da&ntilde;os y perjuicios por temporada, siendo estos rubros indemnizatorios, no resulta procedente el reclamo del SAC (art. 123 y 232 de LCT; Meilij, Gustavo, T.II, Ppag. 64, 167 y 428). Por tanto los mismos deben ser rechazados por las sumas de $ el mismo debe ser rechazado. </p>
 <p>10. Horas extras al 50 % al 100 %: Se reclama para las temporadas 2011/2012 horas al 50 % por la suma de $ 20.390,63 y horas al 100 % por las sumas de $ 18.468,75, Tambi&eacute;n para la temporada 2012 y 2013 reclama horas extras al 50 % por la suma de $ 11.235,94 y horas extras al 100% por $14.591,67. No se indica cuales ni cuanto son los d&iacute;as calculados, sobre que base .Tampoco se indica cuantas horas se calcula ni menos aun el fundamento legal. </p>
 <p>En el presente caso por tanto no se indica de donde surgen. Se configura as&iacute; un incumplimiento concreto a lo establecido por el art.43 CPL y 165 CPC. Este Tribunal in re 14.865 "Mercado c/ Cartellone" (19/10/93), tiene dicho: "En s&iacute;ntesis, de la forma que se ha planteado la demanda la misma carece de objeto debidamente precisado, requisito al cual se refiere el art.165 inc.3ro. del CPC .Sobre este tema Enrique Palacio al tratar los requisitos de admisiblidad procesal de la demanda dice refiri&eacute;ndose al objeto: "El objeto de la demanda, aparte de ser id&oacute;neo y jur&iacute;dicamente posible debe hallarse debidamente precisado. La exigencia de precisar el monto reclamado se relaciona como es obvio con el principio de congruencia. El que aparte de contar con formulaciones normativas expresas tiene fundamento en el art.18 de la C.Nac.pues si la sentencia definitiva excede cualitativa o cuantitativamente del objeto de la pretensi&oacute;n o se pronuncia sobre cuestiones no incluidas en la oposici&oacute;n de la demandada menoscaba el derecho de defensa de la otra parte a quien a ra&iacute;z de ese proceder, viene a privarse de toda oportunidad procesal &uacute;til para alegar y probar acerca de temas que fueron objeto de controversia" (Palacio Lino, Derecho Procesal Civil, T.IV, Ed.Abeledo Perrot, Bs.As., 1977, pg.289). </p>
 <p>Dada la obscuridad del reclamo, sin poder verificar cu&aacute;nto es lo percibido, cu&aacute;nto es lo que le correspond&iacute;a haber cobrado, resulta absolutamente imposible al Tribunal verificar la existencia de eventuales horas extras ni los d&iacute;as que se realizaron por ello el rubro reclamado debe ser rechazado. En igual sentido tiene resuelto este Tribunal en autos n&ordm; 24.889 "Ulloa Raul Telmo c/Colegio Alberto Schwietzer p/Ord." y n&ordm; 24.230 "Vusjovich Mario c/Epsilon S.R.L. P/Ord." (entre otros). </p>
 <p>En consecuencia, este rubro no resulta procedente y corresponde sea rechazado por las sumas reclamadas. </p>
 <p>11. Reclamo de SAC proporcional sobre horas extras sobre salarios y proporcional trabajado sobre una sumas de 4.738,28 por temporada 2011 y 2012 y de $ 3.049, 52 por temporada 2012/ 2013. El reclamo posee el mismo defecto de oscuridad del planteo que describimos en el punto anterior. No proceden las horas extras, el SAC sobre salarios fue otorgado por el perito y ha sido procedente, por lo que vuelve a reiterarse. En conclusi&oacute;n este rubro no resulta procedentes . </p>
 <p>12.-Indemnizaci&oacute;n del art. 80 LCT. La actora emplaz&oacute; seg&uacute;n documental obrante a fs. 23 a la entrega de la certificaci&oacute;n de servicios. NO se ha comprobado en autos su entrega. Por tanto corresponde hacer lugar a la multa del art. 80 condenando al pago de tres salarios, calculados seg&uacute;n el monto del salario indicado por el perito contador de $ 4.184.Por tanto el rubro resulta procedente por la suma de $ 12.552. </p>
 <p>En s&iacute;ntesis la presente demanda resulta procedente por los rubros indemnizaci&oacute;n por antig&uuml;edad, preaviso, integraci&oacute;n, da&ntilde;os y perjuicios, art. 80 LCT y rubros no retenibles y multas de los art. 1 y 2 de la ley 25323, por la suma de $42.413. A su vez, corresponde sea rechazada por los restantes rubros por la suma de $ 141.824,01 </p>
 <p>IV)INTERESES: </p>
 <p>Corresponde expedirme sobre los intereses, para lo cual vale hacer hincapi&eacute; en que Nuestro Superior Tribunal en pleno in re "Aguirre" (SCJM. Autos N&deg; 93.319, caratulados: "Aguirre Humberto por s&iacute; y por su Hijo Menor En J. 146.708/39.618 Aguirre Humberto c/ OSEP P/Ejec. Sentencia s/ Inc. Cas." 28/05/2009.) se pronunci&oacute; sobre a inconstitucionalidad de las leyes provinciales N&ordm; 7198 y 7358, en atenci&oacute;n a que la tasa pasiva dispuesta por dichas normas, por no cumplir con la funci&oacute;n resarcitoria que deben tener los intereses moratorios. </p>
 <p>Asimismo, debe considerarse, adem&aacute;s, que el citado Tribunal Supremo Provincial, hubo dictado otro fallo plenario "CITIBANK N.A. En j. 28.144, - LENCINAS, Mariano c/ CITIBANK N.A.P/ Despido" (Fecha 31/10/2017) en el que dispuso la aplicaci&oacute;n de la Tasa Activa de Libre Destino a 36 meses, a partir de la fecha del citado dictum. </p>
 <p>A lo verido debe sumarse el dictado de la Ley Provincial N&deg; 9.041, en cuyo art&iacute;culo 1 establece que "A falta de acuerdo entre las partes o ausencia de otra ley especial aplicable al caso, las obligaciones de dar dinero tendr&aacute;n una tasa de inter&eacute;s moratorio equivalente a la evoluci&oacute;n de la serie de la Unidad de Valor Adquisitivo (U.V.A.) que publica el Banco Central de la Rep&uacute;blica Argentina (BCRA)", siendo el presente caso uno encuadrable en la situaci&oacute;n prevista por dicho cuerpo normativo. </p>
 <p>En raz&oacute;n de lo indicado y tal como lo interpreto, corresponde aplicar la tasa activa cartera general nominal anual vencida a treinta d&iacute;as del Banco de la Naci&oacute;n Argentina (T.N.A.), desde la fecha de mora ( enero del 2013) y hasta el 30/10/2017, desde el 31/10/2017 hasta el 02/01/2018 (Fecha de entrada en vigencia de la citada Ley 9.041), la tasa libre destino a 36 meses y a partir de la mencionada fecha y hasta su efectivo pago, la tasa resultante de la evoluci&oacute;n de la serie de la Unidad de Valor Adquisitivo (U.V.A.) que publica el Banco Central de la Rep&uacute;blica Argentina (BCRA)". </p>
 <p>As&iacute; voto. </p>
 <p>A LA MISMA CUESTION EL DR. CHIARPOTTI DIJO: que por fundamentos similares adhieren al voto que antecede. </p>
 <p>SOBRE LA TERCERA CUESTION LA DRA. RAUEK DE YANZON DIJO: </p>
 <p>Que las costas se imponen a cargo de la demandada en cuanto resulta vencida y la actora en cuanto es rechazada la demanda (art. 31 del CPL y 36 del CPC.) </p>
 <p>As&iacute; voto. </p>
 <p>A LA MISMA CUESTION EL DR. CHIARPOTTI DIJO: que por fundamentos similares adhieren al voto que antecede. </p>
 <p>Con lo que termin&oacute; el acuerdo, pasando el Tribunal a dictar sentencia que a continuaci&oacute;n se inserta. </p>
 <p>Mendoza, 21 de junio de 2018 </p>
 <p>Y VISTOS: </p>
 <p>El acuerdo que precede, el Tribunal juzgando en definitiva,</p>
 <p>RESUELVE: I.) Hacer lugar parcialmente a la demanda interpuesta por CAMILA ROLDAN y en consecuencia condenar a TURISMO AYMARA SRL Y ACONCAGUA TREK SRL, en forma solidaria, a abonar dentro de los cinco d&iacute;as de notificada la presente la suma de PESOS CUARENTA Y DOS MIL CUATROCIENTOS TRECE ($ 42.413) con m&aacute;s intereses y costas conforme lo establecido en la segunda cuesti&oacute;n con costas. </p>
 <p>II.) Rechazar la demanda interpuesta por los actores por la suma de PESOS CIENTO CUARENTA Y UN MIL OCHOCIENTOS VEINTICUATRO CON 01/100 ($141.824,01) por improcedentes, con costas. </p>
 <p>III.)Rem&iacute;tase al Departamento Contable de las C&aacute;maras Laborales a fin de que practiquen liquidaci&oacute;n de la presente causa. </p>
 <p>IV.) Diferir la regulaci&oacute;n de honorarios hasta que exista base regulatoria firme. </p>
 <p>COPIESE. REGISTRESE. NOTIFIQUESE.- </p>
 <p>&nbsp; </p>
 <p>Firmado: </p>
 <p>DR. MARCELO MAURICIO CHIARPOTTI VIGNONI - Juez Subrogante </p>
 <p>DRA. INES RAUEK PIOVERA - Camarista</p> 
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
