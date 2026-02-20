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
<title>Shuman</title>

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
	<div class="expediente">Shuman, Myriam Lydia vs. Anton, Rosa Ester y otro s. Acci&Oacute;n de nulidad</div>
	<div class="fecha">14/08/2018</div>
	<div class="tribunal">Quinta C&Aacute;mara en lo civil -  Mendoza </div>
		
	<div id="ediOrigen">			
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 8869/18</span></p>	
			<div class="sumarios">
				<h4>Nulidad - Error de hecho: - Error inexcusable - Compraventa - Nulidad</h4>
				<p>Los agravios de la actora, en tanto pretenden tener por configurado el vicio de error y en tal sentido obtener la nulidad de la compraventa, no pueden prosperar, pues el error que pudo existir en la accionante en cuanto a las caracter&iacute;sticas particulares del inmueble, no es sino imputable a ella misma. Es que ante la falta de demarcaci&oacute;n del lote y ante la clara manifestaci&oacute;n de que los metros que se vend&iacute;an comprend&iacute;an solo una porci&oacute;n (del pino hasta el fondo), era obligaci&oacute;n de la actora, en forma previa a adquirir el terreno (m&aacute;xime si pretend&iacute;a efectuar la instalaci&oacute;n de una casa est&aacute;ndar prefabricada) cerciorarse sobre cu&aacute;les eran las reales medidas del lote que estaba por adquirir. Y junto a ello cabe tener en cuenta especialmente para sostener que el error no puede entenderse como excusable que al absolver posiciones la actora reconoci&oacute; que estuvo asesorada por una escribana antes, durante y despu&eacute;s de la firma del boleto de compraventa.</p>
		  </div>
		</div>				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Fallo</b></p>
<p>En la Ciudad de Mendoza, a los 14 d&iacute;as del mes de Agosto del a&ntilde;o dos mil dieciocho, se re&uacute;nen en Acuerdo los Se&ntilde;ores Ministros de la Excma. Quinta C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario de la Primera Circunscripci&oacute;n Judicial, la Se&ntilde;ora Juez Dra. Beatriz Moureu, Sra. Conjuez Dra. Cecilia Landaburu y Sra. Conjuez Dra. Mar&iacute;a Luz Coussirat y traen a deliberaci&oacute;n, para resolver en definitiva, los autos N&deg; 256225/53536 caratulados: "SHUMAN MYRIAM LYDIA c/ ANTON ROSA ESTER y OTS. p/ ACCI&Oacute;N DE NULIDAD", originarios del Primer Tribunal de Gesti&oacute;n Judicial Asociada de la Primera Circunscripci&oacute;n Judicial, venidos a esta instancia a m&eacute;rito del recurso de apelaci&oacute;n deducido a fs. 311 por la parte ACTORA, en contra de la sentencia dictada a fs. 302/309 de autos.</p>
<p>Recibidos los autos en el tribunal, a fs. 313 se concedi&oacute; el recurso ordenando a fs. 335 que se expresen agravios. A fs. 337/338 expresa agravios la actora los que s&oacute;lo son contestados por la codemandada Sra. Ant&oacute;n a fs. 349/353, con lo que el expediente qued&oacute; en estado de resolver a fs. 356</p>
<p>Practicado el sorteo correspondiente, result&oacute; el siguiente orden de votaci&oacute;n: COUSSIRAT, LANDABURU y MOUREU.</p>
<p>De conformidad a lo dispuesto por los art&iacute;culos 160 de la Constituci&oacute;n de la Provincia de Mendoza y 141 del C&oacute;digo Procesal Civil, se plantearon las siguientes cuestiones:</p>
<p>PRIMERA: &iquest;Es justa la sentencia apelada?</p>
<p>SEGUNDA: Costas.</p>
<p>Sobre la PRIMERA CUESTI&Oacute;N, la Dra. Mar&iacute;a Luz Coussirat dijo:</p>
<p>I.-La sentencia dictada en autos rechazo la acci&oacute;n de nulidad respecto del contrato de compraventa celebrado el 31 de marzo del 2015 entre la actora y la Sra. Rosa Ester Anton -codemandada en autos-. La sentencia tambi&eacute;n, rechaz&oacute; la demanda de da&ntilde;os y perjuicios interpuesta en contra de la Sra. Ant&oacute;n y el Sr. Silvio Ariel Grosso.</p>
<p>Para as&iacute; resolver, la Sra. Juez que me previno en el an&aacute;lisis, en un meduloso y profundo estudio de la cuesti&oacute;n, se refiri&oacute; en primer lugar al r&eacute;gimen legal aplicable al caso, luego al incidente de tacha formulado en contra de la declaraci&oacute;n testimonial del Sr. Fernando Luis Lara para despu&eacute;s ingresar en el examen concreto de los planteos de nulidad y da&ntilde;os y perjuicios interpuestos por la actora.</p>
<p>Hizo referencia a los distintos vicios de la voluntad que permiten la declaraci&oacute;n de nulidad de los contratos y concluye que en el caso la actora alega la existencia de los vicios de error y dolo.</p>
<p>Eval&uacute;a tambi&eacute;n que con respecto al vicio de error, la actora considera que &eacute;ste se habr&iacute;a configurado pues entiende que el inmueble que adquiri&oacute; no re&uacute;ne las caracter&iacute;sticas necesarias para poder construir en el mismo una vivienda -siendo que habr&iacute;a sido la causa principal que la llev&oacute; a celebrar el contrato-.</p>
<p>Entiende la Magistrada de la instancia anterior que, con la prueba rendida en autos, no es posible sostener que el inmueble no es apto para la construcci&oacute;n de una vivienda. Aduna dem&aacute;s la sentenciante que en el caso que efectivamente el inmueble no resultase apto para la construcci&oacute;n de una vivienda, o de una vivienda de las caracter&iacute;sticas que pretend&iacute;a la actora, y por ende pudiese considerarse que existe un error en cuanto al objeto del contrato, tampoco puede admitirse la acci&oacute;n por cuanto el vicio no ser&iacute;a sino imputable a la propia negligencia de la accionante.</p>
<p>En cuanto al vicio de dolo alegado tambi&eacute;n por la accionante, sostiene que existe una absoluta orfandad probatoria y por ende no es posible considerar que haya existido por parte de los co-demandados, alg&uacute;n tipo de artificio astucia o maquinaci&oacute;n para mostrar como verdadero lo falso o disimular lo verdadero. Considera la sentenciante que ni siquiera el enga&ntilde;o ha sido probado pues obra en autos prueba contundente que demuestra que la actora tuvo acceso a fotos y documentaci&oacute;n de la que se extraen claramente las caracter&iacute;sticas del inmueble.</p>
<p>Finalmente, al no admitir el reclamo de nulidad del contrato de compraventa, la Juez de Grado tambi&eacute;n rechaza la demanda de da&ntilde;os y perjuicios que se entabl&oacute; conjuntamente. </p>
<p>II.- La parte actora al fundamentar su recurso (fs.337/338) se agravia en primer lugar en tanto la Juez de primera instancia entendi&oacute; que con la prueba rendida en autos no se encontraban acreditados los vicios de error y dolo por ella alegados.</p>
<p>Entiende el apelante que, de las pruebas obrantes en autos, claramente se desprende que en el inmueble objeto del boleto de compraventa, no se puede efectuar ninguna construcci&oacute;n de una vivienda digna ni colocar una casa prefabricada.</p>
<p>Tambi&eacute;n cuestiona que la Magistrada haya entendido que el hecho de que la vivienda que pretend&iacute;a colocar la actora en el terreno era una vivienda prefabricada, no haya sido planteado en la oportunidad correspondiente.</p>
<p>Sobre este punto sostiene el apelante que ya al tiempo de interponer la acci&oacute;n se aclar&oacute; que la actora compr&oacute; el inmueble en la intenci&oacute;n de colocar una vivienda prefabricada pues debido a su edad no resulta l&oacute;gico encarar la construcci&oacute;n de una casa.</p>
<p>Se agravia adem&aacute;s el apelante porque el a quo entendi&oacute; que de haber existido error, el mismo no era excusable.</p>
<p>Finalmente se agravia el apelante por cuanto la Juez de primera instancia entendi&oacute; que no se prob&oacute; el dolo por parte de los demandados.</p>
<p>En este punto sostiene el recurrente que su mandante fue enga&ntilde;ada para firmar el boleto de compraventa no s&oacute;lo por la inmobiliaria sino tambi&eacute;n por la vendedora quienes nunca le advirtieron sobre la real distribuci&oacute;n de los metros con los que contaba el lote que estaba adquiriendo. Expresa adem&aacute;s que el lote que le mostraron era un lote de mayores dimensiones que el que luego le vendieron y que en ning&uacute;n momento le mostraron un plano para poder advertir como era la distribuci&oacute;n de los 148 metros del inmueble.</p>
<p>Concluye as&iacute; el recurrente, que existi&oacute; prueba contundente en autos de la cu&aacute;l se desprende que los demandados malintencionadamente y con el solo fin de enga&ntilde;ar a la actora le mostraron un lote de mayor superficie al que estaba en venta. Ello as&iacute; pues, contiguo al lote que se vend&iacute;a exist&iacute;a otro lote bald&iacute;o sin que entre ambos existiese ning&uacute;n alambre o demarcaci&oacute;n para poder advertir que se trataba de dos lotes y no de uno.</p>
<p>III.- Al contestar los agravios (fs.349/353), la parte demandada solicita el rechazo del recurso de apelaci&oacute;n por las razones que all&iacute; expresa y a las que remito en honor a la brevedad.</p>
<p>A fs. 356 queda la causa en estado de resolver.</p>
<p>IV.- A los fines de analizar la cuesti&oacute;n sometida a esta Alzada, entiendo oportuno tener presente que la recurrente no se agravia del marco normativo en el que la Juez de grado analiz&oacute; la cuesti&oacute;n controversial.</p>
<p>De lo que se agravia la apelante es esencialmente de la valoraci&oacute;n de las pruebas que efectu&oacute; la sentenciante, pues para el recurrente, con las constancias probatorias de la causa qued&oacute; demostrado que el inmueble objeto de la compraventa no es apto para construir una vivienda y menos a&uacute;n para colocar una casa prefabricada. Que desde siempre la intenci&oacute;n de la Sra. Shuman fue comprar un inmueble para poder colocar una casa prefabricada. Tambi&eacute;n considera que se acredit&oacute; acabadamente que tanto la vendedora como las personas que intervinieron por la inmobiliaria, enga&ntilde;aron a la actora para que &eacute;sta efectuase la operaci&oacute;n de adquisici&oacute;n del inmueble.</p>
<p>Como es sabido, el art. 926 del C.Civil -normativa en la que se encuadr&oacute; el an&aacute;lisis de la cuesti&oacute;n- dispon&iacute;a que: "El error sobre la causa principal del acto, o sobre la cualidad de la cosa que se ha tenido en mira, vicia la manifestaci&oacute;n de la voluntad, y deja sin efecto lo que en el acto se hubiere dispuesto".</p>
<p>En el nuevo C&oacute;digo Civil y Comercial, el error de hecho ha quedado receptado en el art. 265 que dispone: "El error de hecho esencial vicia la voluntad y causa la nulidad del acto. Si el acto es bilateral o unilateral recepticio, el error debe, adem&aacute;s, ser reconocible por el destinatario para causar la nulidad".</p>
<p>Asimismo, el art. 267 del nuevo cuerpo legal, incorpora los distintos supuestos que el C&oacute;digo derogado preve&iacute;a en los arts. 924 a 927 y establece que: "El error de hecho es esencial cuando recae sobre: a) la naturaleza del acto; b) un bien o un hecho diverso o de distinta especie que el que se pretendi&oacute; designar, o una calidad, extensi&oacute;n o suma diversa a la querida; c) la cualidad sustancial del bien que haya sido determinante de la voluntad jur&iacute;dica seg&uacute;n la apreciaci&oacute;n com&uacute;n o las circunstancias del caso; d) los motivos personales relevantes que hayan sido incorporados expresa o t&aacute;citamente; e) la persona con la cual se celebr&oacute; o a la cual se refiere el acto si ella fue determinante para su celebraci&oacute;n."</p>
<p>Advierto que en el caso de autos, la actora sostiene que corresponder&iacute;a la declaraci&oacute;n de nulidad de la compraventa en raz&oacute;n de que el inmueble, no re&uacute;ne una caracter&iacute;stica esencial, como es que en el mismo se pudiese colocar una casa prefabricada y que ella habr&iacute;a tenido en miras para celebrar el contrato. Es decir, en este caso la sustancia que posee la cosa que se contrat&oacute;, coincide con aquella sobre la que se quer&iacute;a contratar, pero sus cualidades son distintas a las que se crey&oacute; que tenia o reun&iacute;a faltando as&iacute; una cualidad esencial tenida en mira al momento de contratar.</p>
<p>Ahora bien, seg&uacute;n sostiene la doctrina que comparto, para que la cualidad sobre la que versa el error pueda provocar la anulabilidad del acto, debe ser objetivamente considerada, una cualidad esencial y adem&aacute;s subjetivamente considerada, tambi&eacute;n debe ser esencial, es decir que tambi&eacute;n para el contratante esa caracter&iacute;stica debi&oacute; se esencial. (Julio Cesar Rivera y Graciela Medina, C&oacute;digo Civil Comentado, Ed. Rubinzal Culzoni, comentario al art. 926, Tomo "Hechos y Actos Jur&iacute;dicos", pag. 192 y ss.).</p>
<p>Determinar si una cualidad del objeto del contrato resulta esencial, depender&aacute; de cada caso concreto. Por lo dem&aacute;s resulta necesario tener presente que la carga de la prueba del error sobre la cualidad esencial de la cosa corresponde a quien la invoca, pudiendo utilizarse para ello cualquier medio de prueba e incluso las presunciones (ob. Citada, p&aacute;g. 197).</p>
<p>Resulta necesario tener presente adem&aacute;s que este error, para poder dar pie a la anulaci&oacute;n de un contrato, adem&aacute;s de versar sobre una cualidad esencial -objetiva y subjetivamente considerada- debe ser excusable.</p>
<p>El art&iacute;culo 929 C.C. dispone que: "el error de hecho no perjudica, cuando ha habido raz&oacute;n para errar, pero no podr&aacute; alegarse cuando la ignorancia del verdadero estado de las cosas proviene de una negligencia culpable".</p>
<p>Este art&iacute;culo ha quedado receptado en el nuevo C&oacute;digo Civil y Comercial en el art. 266 aunque haciendo referencia a la posibilidad que haya existido -teniendo en cuenta la naturaleza del acto y las circunstancias personales de tiempo y de lugar de celebraci&oacute;n-, de reconocer el error por de los destinatarios de la declaraci&oacute;n de voluntad. As&iacute;, el referido art&iacute;culo dispone en similar sentido que: "El error es reconocible cuando el destinatario de la declaraci&oacute;n lo pudo conocer seg&uacute;n la naturaleza del acto, las circunstancias de personas, tiempo y lugar."</p>
<p>Determinar si se ha incurrido en un error porque existi&oacute; raz&oacute;n para errar, remite a la necesidad de analizar cada caso en particular. Sin embargo, como principio general, puede apuntarse que para que haya mediado raz&oacute;n para errar, el agente debe haber actuado en forma diligente, es decir, no haber incurrido en negligencia alguna. La culpa o negligencia del agente se da cuando omiti&oacute; realizar aquellas diligencias que exigiere la naturaleza de la obligaci&oacute;n y que correspondiesen a las circunstancias de las personas, del tiempo y del lugar.</p>
<p>Efectuada esta introducci&oacute;n y teniendo en cuenta los agravios del apelante corresponde que analice las pruebas obrantes en autos para as&iacute; decidir la suerte del recurso. En esta tarea, adelanto opini&oacute;n en cuanto entiendo que el recurso de apelaci&oacute;n no podr&aacute; prosperar y explicar&eacute; por qu&eacute;.</p>
<p>Coincido con la Juez de grado, en tanto del informe vertido por la Municipalidad no puede extraerse como conclusi&oacute;n que en el inmueble que adquiri&oacute; la actora no se podr&iacute;a construir una vivienda. Compruebo adem&aacute;s que de la prueba rendida en autos surge que con anterioridad, en el inmueble en cuesti&oacute;n, se emplazaba una casa de adobe que luego fue demolida. Es en raz&oacute;n de estos elementos probatorios que la Juez de grado entendi&oacute; que en autos no se encontraba acreditado que el terreno no era apto para efectuar en &eacute;l la construcci&oacute;n de un inmueble.</p>
<p>Sin embargo, en la mejor posici&oacute;n para la actora recurrente, podr&iacute;a tenerse en cuenta lo manifestado por el perito -m&aacute;s all&aacute; de lo poco claro del informe- y sobre todo de lo referido por la actora en tanto lo que pretend&iacute;a colocar en el lote era una casa prefabricada. En esta postura, entiendo que podr&iacute;a concluirse que existi&oacute; en la actora, en su calidad de compradora, un error esencial con respecto a una de las caracter&iacute;sticas del inmueble. Si bien es cierto que del boleto de compraventa no existe referencia alguna en cuanto a la intenci&oacute;n de la actora de colocar en el inmueble una casa prefabricada, de lo manifestado por los testigos y teniendo en cuenta la edad y condiciones de la actora podr&iacute;a tenerse por cierto que fue esa la intenci&oacute;n de la compradora. En esta l&iacute;nea argumentativa podr&iacute;a decirse que el hecho de que en el inmueble no resulte posible emplazar una vivienda prefabricada, no s&oacute;lo fue informado por el perito sino que resulta del ordinario devenir de las cosas que ese tipo de casas re&uacute;nen medidas est&aacute;ndares y que por lo tanto resulta muy dif&iacute;cil que por las dimensiones del inmueble pudiese servir para ese fin.</p>
<p>Sin embargo, m&aacute;s all&aacute; de lo expuesto en los p&aacute;rrafos precedentes y como dije en la mejor posici&oacute;n para la actora recurrente, entiendo que la sentencia debe ser confirmada en raz&oacute;n de que el error que pudo existir en la actora en cuanto a las caracter&iacute;sticas particulares del inmueble, no es sino imputable a ella misma.</p>
<p>Traigo aqu&iacute; a colaci&oacute;n que la doctrina entiende que puede decirse que el error es excusable cuando la ignorancia del verdadero estado de las cosas no proviene de una negligencia culpable, es decir cando el sujeto actuante que yerra, ha actuado con la debida diligencia (Ob. Cit. P&aacute;g.213, comentario al art. 929).</p>
<p>Surge de la cl&aacute;usula primera del contrato de compraventa que el inmueble que adquir&iacute;a la accionante contaba con 148 metros cuadrados y que se encontraba inscripto en el Registro de la Propiedad al asiento A-1 de la matr&iacute;cula N&deg;389.562 de folio real de Guaymall&eacute;n. Se expresa adem&aacute;s en dicha cl&aacute;usula que los l&iacute;mites y dem&aacute;s datos del inmueble constan en la referida matr&iacute;cula y en el plano N&deg; 63950 de Catastro (fs. 5).</p>
<p>De lo expuesto concluyo que la actora contaba expresamente con los datos de inscripci&oacute;n del inmueble y de haber concurrido al Registro P&uacute;blico de la Propiedad hubiese podido constatar expresamente que el lote que le estaban ofreciendo colindaba en 40,66 metros con calle Ricardo Guti&eacute;rrez (al Norte); al Noroeste con una ochava de 3,96 metros; al Sur en 43,59 metros con Celfa Catalina Araujo, al Este en 2,06 metros con Calle Besares y al Oeste en 2,10 metros con los Sucesores de Sebasti&aacute;n Garc&iacute;a (fs. 81). De este modo, de haber consultado los datos de la matr&iacute;cula, habr&iacute;a advertido claramente que el terreno ten&iacute;a s&oacute;lo apenas m&aacute;s de dos metros de ancho en su costado Oeste y contaba, sumando la ochava, con algo m&aacute;s de seis metros en su costado Este. As&iacute; hubiese advertido que los 148 metros se conforman de una lonja de alrededor de 42 metros de largo por 2 de ancho en uno de sus extremos y 6 en el otro.</p>
<p>Tengo en cuenta en este punto que cabe esperar de un buen hombre de negocios, m&aacute;xime en casos como el de la actora donde ella misma reconoce el sacrificio que hab&iacute;a realizado para llevar adelante la operaci&oacute;n de compraventa, que en forma previa a celebrar un contrato de compraventa de un inmueble, concurra por ante el Registro P&uacute;blico de la Propiedad a fin de corroborar no s&oacute;lo los datos de ubicaci&oacute;n del bien sino adem&aacute;s lo que es m&aacute;s importante, si el inmueble se encuentra a nombre del vendedor y si sobre el mismo no pesan embargos, hipotecas o cualquier otro tipo de restricci&oacute;n.</p>
<p>De lo expuesto extraigo que surgiendo claros los l&iacute;mites y dimensiones del terreno en la matr&iacute;cula del mismo, en principio no seria posible entender que el error en el que habr&iacute;a incurrido la actora es excusable.</p>
<p>Ahora bien, m&aacute;s all&aacute; de lo expuesto, en el caso concreto tengo en cuenta especialmente para sostener que el error no puede entenderse como excusable, que al absolver posiciones la actora expresamente reconoci&oacute; que estuvo asesorada por la escribana Mar&iacute;a de los &Aacute;ngeles Cruz de Torre antes durante y despu&eacute;s de la firma del boleto de compraventa (fs. 111/113 respuesta a la quinta pregunta). Esto demuestra que a&uacute;n a pesar de la edad de la actora, la misma sab&iacute;a que deb&iacute;a hacerse asesorar sobre el inmueble que pretend&iacute;a comprar y as&iacute; lo hizo. Tambi&eacute;n se desprende de la declaraci&oacute;n testimonial de la escribana Mar&iacute;a de los &Aacute;ngeles Cruz que fue ella quien elabor&oacute; el boleto de compraventa y que cont&oacute; en forma previa con la documentaci&oacute;n del lote (fs. 127/129 respuesta a la primera ampliaci&oacute;n).</p>
<p>Advierto adem&aacute;s que tal como la propia actora lo reconoce al momento de interponer la acci&oacute;n, cuando concurri&oacute; a ver el lote, le informaron que el mismo se extend&iacute;a "desde el pino hasta el fondo..." (fs.24 vta.). Surge tambi&eacute;n de las fotograf&iacute;as acompa&ntilde;adas por la propia actora que en el terreno se puede ver que el pino no se encuentra pegado a uno de los l&iacute;mites del terreno sino m&aacute;s bien en la parte media del mismo (fs. 12). Es por ello que entiendo que ante la falta de demarcaci&oacute;n del lote y ante la clara manifestaci&oacute;n de que los metros que se vend&iacute;an comprend&iacute;an solo la porci&oacute;n del pino hasta el fondo, era obligaci&oacute;n de la actora, en forma previa a adquirir el terreno, -m&aacute;xime si pretend&iacute;a efectuar la instalaci&oacute;n de una casa est&aacute;ndar prefabricada- cerciorarse sobre cu&aacute;les eran las reales medidas del lote que estaba por adquirir.</p>
<p>De lo expuesto a mi juicio se desprende con toda claridad que los agravios de la actora en tanto pretenden tener por configurado el vicio de error y en tal sentido obtener la nulidad de la compra venta no pueden prosperar.</p>
<p>Resta analizar si es posible admitir el agravio relativo a la existencia del vicio de Dolo.</p>
<p>Como es sabido, el dolo es el vicio del acto voluntario que conjuntamente con el error atacan la intenci&oacute;n. As&iacute;, el dolo como vicio del acto jur&iacute;dico es el error provocado por la otra parte mediante el empleo de artificios, astucias o maquinaciones que pueden consistir en aseverar lo que es falso disimular u ocultar lo verdadero o hacer ambas cosas a la vez. Es decir utilizar falsedades de cualquier tipo con el fin de determinar a alguien para que lleve a cabo un acto jur&iacute;dico que de otro modo no hubiese hecho.</p>
<p>El art. 931 del C.Civil dispon&iacute;a que: "Acci&oacute;n dolosa para conseguir la ejecuci&oacute;n de un acto, es toda aserci&oacute;n de lo que es falso o disimulaci&oacute;n de lo verdadero, cualquier artificio, astucia o maquinaci&oacute;n que se emplee con ese fin".</p>
<p>Por su parte el art. 932 establec&iacute;a que el dolo para permitir la declaraci&oacute;n de nulidad de un acto deb&iacute;a ser grave, la causa determinante de la acci&oacute;n, que hubiese ocasionado un da&ntilde;o importante y no haya habido dolo de ambas partes.</p>
<p>Est&aacute; claro adem&aacute;s que la prueba del dolo recae sobre qui&eacute;n lo invoca como sustento de la pretensi&oacute;n de nulidad, es decir en este caso sobre la actora recurrente.</p>
<p>Lo que debe probarse es no s&oacute;lo la maniobra o maquinaci&oacute;n que indujo a la parte a celebrar el contrato sino tambi&eacute;n la gravedad del mismo, su car&aacute;cter determinante y la importancia del da&ntilde;o causado.</p>
<p>Debo decir que en este punto entiendo que tampoco acompa&ntilde;&oacute; la accionante prueba alguna que me permita suponer que existi&oacute; alg&uacute;n tipo de maquinaci&oacute;n o artificio como para inducirla a celebrar el contrato de compraventa que pretende anular en autos. Surge claro de la prueba rendida y ya analizada que fue la propia actora qui&eacute;n se contacta con la inmobiliaria para obtener informaci&oacute;n sobre el inmueble, que esta informaci&oacute;n se le brind&oacute; en tiempo y forma y que el contrato fue confeccionado por su propia escribana.</p>
<p>No existe en autos a mi juicio ning&uacute;n elemento que me permita tener por cierto que existi&oacute; alg&uacute;n tipo de maniobra por parte de la Sra. Ant&oacute;n para inducir a la actora a comprar el terreno. Tengo presente que seg&uacute;n surge de autos la Sra. Ant&oacute;n en ning&uacute;n momento antes de firmar el contrato tuvo contacto con la actora. En cuanto a la inmobiliaria no hay prueba alguna que me permita siquiera suponer que de alg&uacute;n modo quisieron enga&ntilde;ar a la actora sino que por el contrario qued&oacute; claro que pusieron a disposici&oacute;n de la actora y de su escribana toda la documentaci&oacute;n del lote y que de la misma se extra&iacute;an claramente las caracter&iacute;sticas del terreno. Surge tambi&eacute;n de los propios dichos de la actora que cuando le mostraron el terreno le advirtieron que lo que estaba en venta no era la totalidad del mismo sino s&oacute;lo la porci&oacute;n que se extend&iacute;a desde el pino hasta el fondo.</p>
<p>Por todo lo expuesto es que entiendo este agravio tampoco puede prosperar debiendo por lo tanto confirmarse la sentencia dictada en la primera instancia.</p>
<p>As&iacute; voto.</p>
<p>A la misma cuesti&oacute;n, por sus fundamentos, las Dras. MOUREU y LANDABURU adhieren al voto que antecede.</p>
<p>Sobre la segunda cuesti&oacute;n propuesta la Dra. COUSSIRAT dijo:</p>
<p>Las costas de la alzada corresponden a la parte recurrente por resultar vencida (arts. 35 y 36 C.P.C.),</p>
<p>As&iacute; voto.</p>
<p>La Sra. Juez Dra. MOUREU y LANDABURU adhieren, por sus fundamentos, al voto que antecede.</p>
<p>Con lo que se dio por concluido el presente acuerdo dict&aacute;ndose sentencia, la que en su parte resolutiva dice as&iacute;:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS: lo que resulta del acuerdo precedente, el Tribunal</p>
<p>RESUELVE:</p>
<p>I.- Rechazar el recurso de apelaci&oacute;n interpuesto por la actora a fs. 311.</p>
<p>II.- Imponer las costas la alzada a la parte recurrente por resultar vencida (arts. 35 y 36 C.P.C.),</p>
<p>III.- Regular los honorarios por la intervenci&oacute;n en la Alzada de los Dres. C. Roberto Spampinatto (mat.2467) en la suma de PESOS UN MIL QUINIENTOS DOCE ($ 1.512), Pablo Spampinatto (mat. 8896) en la suma de PESOS CINCO MIL CUARENTA ($ 5.040) y Marcela Tirenti (mat. 4912) en la suma de PESOS SIETE MIL DOSCIENTOS ($ 7.200) (arts. 2, 3,4, 15, 31 y cc. de la Ley n&deg; 3641).</p>
<p>NOTIF&Iacute;QUESE Y BAJEN.</p>
<p>DRA. MARIA LUZ COUSSIRAT - DRA. CECILIA LANDABURU - DRA. BEATRIZ MOUREU.</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

</body>
</html>
