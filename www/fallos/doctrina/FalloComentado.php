<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="erreius";
$edi="ij";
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

?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Doctrina</title>
<!--<link rel="stylesheet" href="css/CerdaLopez.css" type="text/css" media="all" >-->
<style>

*{box-sizing:border-box; font-family:Arial, Helvetica, sans-serif; font-size:15px; margin:0; padding:0; }
body{width:95%; margin:2px auto; padding:0 20px;  }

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
.expediente{font-size:16px; text-transform:uppercase; }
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





p.destacado {
    margin-top: 15pt;
    margin-bottom: 10pt;
    border-bottom: 2px solid #000000;
    padding-bottom: 0pt;
    text-align: justify;
    font-weight: bold;
}

p.centrado{text-align:center; }

.cursiva{font-style:italic; font-size:inherit; }
.negrita{font-weight:bold; font-size:inherit; }
.enlace{    text-decoration: underline;
    color: #0000FF;
}
.texto{}

.datos table{width:100%; margin:5px auto;  }

.datos > table > tbody > tr > td{font-size:13px; color:#000000 }

.datos > table > tbody > tr > td:nth-child(1), .datos > table:nth-child(2) > tbody:nth-child(1) > tr:nth-child(3) > td:nth-child(3){color:#666666; width:100px;   }
.datos > table:nth-child(2) > tbody:nth-child(1) > tr:nth-child(3) > td:nth-child(2){width:100px; }
p{font-size:15px; }

.der p{text-align:right; font-size:12px; font-style:italic; }

p.titppal{font-weight:bold; display:block; text-align:center; text-decoration:underline; padding:10px 5px; font-size:16px; }
p.autor{text-align:right; padding:10px 5px; font-size:13px; }

html body div.datos div p{/*line-height:150%; */padding:10px 0; font-size:14px; }
a{font-size:inherit; color:#0000FF; text-decoration:none; }
a{text-decoration:underline; }
</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Doctrina</h2>
</div>

<div class="datos">	
	<div class="expediente">M., M. L. c/P., E. O. s/Alimentos</div>
	
<table>	
	<tr>
	  <td>Tribunal:</td><td colspan="3"> C&aacute;mara Nacional de Apelaciones en lo Civil - Sala B</td>
	</tr>
	<tr><td>Fecha:</td><td>28-03-2014</td>
	<td>Cita:</td><td> IJ-LXXI-137</td>
	</tr>
	<tr><td>Relacionado:<br>&nbsp;</td><td colspan="3"><a href="Deteminacion.php" title="Relacionado" target="_blank">Determinaci&oacute;n escalonada de la cuota alimentaria. Comentario al fallo &quot;M., M. L. c/P., E. O. s/Alimentos&quot; (Salcedo, Nancy)</a><br><a href="AlimentosInflacion.php" title="Inflación y Alimentos" target="_blank">Inflaci&oacute;n y alimentos en la Jurisprudencia de la C&aacute;mara de Apelaciones de Familia de Mendoza</a></td>
	</tr>
	<tr><td>Editorial:<br>&nbsp;</td><td colspan="3"><a href="https://ar.lejister.com" title="editotrial" target="_blank">Lejister.com - antes IJ</a><br>&nbsp;</td></tr>
</table>
</div>
<div class="datos">
<p>&nbsp;</p>
<p>Abstract <i>La   Sala B de la C&aacute;mara Nacional de Apelaciones en lo Civil estableci&oacute; que   el monto de la cuota alimentaria ($ 3.500) rija hasta el mes de agosto   de 2014, inclusive, del mes de septiembre de 2014 a febrero de 2015,   inclusive, la cuota ser&aacute; de de $ 4.200, y de marzo a agosto de 2015,   tambi&eacute;n ambos inclusive, la cuota se elevar&aacute; a la cantidad de $ 5.000, a   los fines de absorber escalonadamente los pr&oacute;ximos presumibles   incrementos de costos y necesidades del hijo en com&uacute;n de las partes, sin   tener que someterlo al gravoso expediente del incidente de aumento de   cuota alimentaria.</i></p>
<p>&nbsp;</p>
  <ol>
    <li> Corresponde establecer el monto de la cuota en concepto de alimentos   en $3.500, que debe abonar el demandado a favor de su hijo menor de   edad, en tanto el alimentante se halla en condiciones de asumir el pago   de una prestaci&oacute;n que satisfaga las necesidades de su hijo, ya que la   madre convive con el ni&ntilde;o de modo exclusivo y permanente y solo pernocta   en casa del padre una vez al mes, por lo tanto la mayor contribuci&oacute;n   econ&oacute;mica debe encontrarse a cargo del padre no conviviente.</li>
    <br>
    <li> Corresponde que la cantidad establecida ($ 3.500) en concepto de cuota   alimentaria rija hasta el mes de agosto de 2014, inclusive, del mes de   septiembre de 2014 a febrero de 2015, inclusive, la cuota ser&aacute; de de $   4.200, y de marzo a agosto de 2015, tambi&eacute;n ambos inclusive, la cuota se   elevar&aacute; a la cantidad de $ 5.000, a los fines de absorber   escalonadamente los pr&oacute;ximos presumibles incrementos de costos y   necesidades del hijo en com&uacute;n de las partes, sin tener que someterlo al   gravoso expediente del incidente de aumento de cuota alimentaria.</li>
    <br>
    <li> Para la fijaci&oacute;n del monto de la pensi&oacute;n alimentaria no es   indispensable la demostraci&oacute;n exacta, mediante prueba directa, de la   capacidad econ&oacute;mica del obligado, ya que bastan las presunciones que den   una idea aproximada de dicho caudal, adquiriendo vital importancia la   prueba indiciaria de los gastos realizados cuando concurre la   imposibilidad de acreditar en forma cierta los ingresos del alimentante.</li>
    <br>
    <li> La obligaci&oacute;n alimentaria est&aacute; a cargo de los dos progenitores,   debiendo cada uno de ellos contribuir para lograr satisfacer las   necesidades de sus hijos en com&uacute;n.&nbsp;</li>
    <br>
  </ol>

 <p>&nbsp;</p>
<p style="text-align:center;"> <strong><u>C&aacute;mara Nacional de Apelaciones en lo Civil - Sala B</u></strong></p>
<br>
<p style="text-align:right;"> Buenos Aires, 21 de Marzo de 2014.-</p>
<br>
<p> I.- Vienen estos autos para resolver la apelaci&oacute;n planteada por la   actora y por el demandado contra la sentencia de fs. 508/509, que   estableci&oacute; en mil ochocientos pesos ($1.800) la prestaci&oacute;n alimentaria   que E. O. P. Debe abonar a favor de su hijo T. A., de nueve a&ntilde;os de edad   al momento de interposici&oacute;n de la demanda.</p>
<br>
<p> El memorial de agravios del encartado luce agregado a fs. 540/546, el   que no recibi&oacute; r&eacute;plica alguna. A fs. 549/551 present&oacute; sus quejas la   pretensora, que no fueron contestadas por el emplazado. A fs. 624   dictamin&oacute; la Sra. Defensora de Menores de C&aacute;mara.</p>
<br>
<p> II.- El alimentante impugna el decisum en crisis, por considerar   desproporcionadamente alta la pensi&oacute;n fijada por el a quo. En ese   sentido, sostiene que le es imposible afrontar una cuota alimentaria   superior al 20% de su sueldo; m&aacute;s a&uacute;n cuando tiene otro hijo peque&ntilde;o de   su actual pareja. Entiende que el monto establecido en la anterior   instancia le impide vivir con dignidad; y agrega que corresponde a ambos   progenitores contribuir a los gastos del hijo, por lo que la madre   deber&aacute; proveer a su vez para sostener las necesidades de T. Asimismo,   requiere que la cuota fijada comience a regir a partir de la   notificaci&oacute;n de la sentencia, y no desde la fecha de la mediaci&oacute;n, por   serle imposible afrontar todos los alimentos devengados desde la   mediaci&oacute;n. Entiende que con el pago de la cuota provisoria debe tenerse   por satisfecha su obligaci&oacute;n alimentaria durante la tramitaci&oacute;n del   proceso.</p>
<br>
<p> La pretensora, por su parte, opin&oacute; que el aumento establecido en la   resoluci&oacute;n de grado es insuficiente, pues el monto originariamente   reclamado ha quedado desactualizado en raz&oacute;n del transcurso del tiempo y   de la mayor edad de su hijo; en particular, por el importante aumento   del costo de vida que se ha producido en nuestro pa&iacute;s en los &uacute;ltimos   tiempos.&nbsp;</p>
<br>
<p> La Defensora de Menores de C&aacute;mara adhiri&oacute; a los argumentos vertidos por   la madre del ni&ntilde;o con relaci&oacute;n al monto de la cuota, y dictamin&oacute; que la   prestaci&oacute;n fijada ha devenido inadecuada para solventar las necesidades   de T.</p>
<br>
<p> III. De modo preliminar, corresponde dejar sentado que el tribunal de   apelaci&oacute;n no se encuentra obligado a seguir a los litigantes en todas   sus argumentaciones, ni a refutar &eacute;stas una por una, en tanto posee   amplia libertad para ordenar el estudio de los hechos y de las distintas   cuestiones planteadas. Vale decir, que es facultad de los jueces   asignar a aqu&eacute;llas el valor que corresponda, seleccionando lo que   resulte decisivo para fundar la sentencia. Esto significa que la Sala   podr&aacute; prescindir de los planteos que no sirvan para la justa soluci&oacute;n de   la litis.&nbsp;</p>
<br>
<p> IV. Para el estudio del caso, es &uacute;til precisar que el derecho   alimentario de los hijos deriva de las obligaciones que impone la   responsabilidad parental en cabeza de los progenitores. El mencionado   deber implica proveer a los hijos de lo necesario para la cobertura de   todos aquellos rubros tradicionales y que hacen a una subsistencia en   condiciones de decoro, adecuadas a las circunstancias personales   relevantes de las partes en litigio, tratando de mantener el nivel   social y econ&oacute;mico del cual gozaban hasta el surgimiento del conflicto   entre sus padres. Es por ello que, para determinar una suma razonable en   concepto de alimentos, deben ponderarse no s&oacute;lo los ingresos del   alimentante, sino tambi&eacute;n la condici&oacute;n social de las partes y sus   modalidades de vida (conforme: cnciv., Sala H, &ldquo;K., D. c/L., L.&rdquo;,   21/04/97, LL, 1997-F, 52-DJ 1998-2, 991, AR/JUR/1290/1997).&nbsp;</p>
<br>
<p> Es sabido que la determinaci&oacute;n del quantum de la cuota de alimentos   debe contemplar la edad de los alimentados, necesidades de su desarrollo   f&iacute;sico y socio-cultural, vivienda, vestimenta, enseres personales,   esparcimiento y salud; sin perjuicio de tener en cuenta la capacidad   econ&oacute;mica del alimentante. En definitiva, se trata de equilibrar   -prudencial y equitativamente- las necesidades del hijo, las   posibilidades del demandado y la importancia del deber alimentario que   deriva de la responsabilidad parental.&nbsp;</p>
<br>
<p> Al respecto, este tribunal ha sostenido reiteradamente que el hijo no   necesita demostrar sus gastos para que proceda la fijaci&oacute;n de alimentos   en su favor, pues el an&aacute;lisis elemental de las necesidades que de modo   ineludible deben ser atendidas puede formularse de acuerdo al p&uacute;blico y   notorio conocimiento de los costos indispensables para subsistir.</p>
<br>
<p> Claro est&aacute; que &ndash;tal como lo indic&oacute; la sentencia en crisis&mdash; la   obligaci&oacute;n alimentaria est&aacute; a cargo de los dos progenitores, debiendo   cada uno de ellos contribuir para lograr satisfacer las necesidades de   sus hijos en com&uacute;n. Sin embargo, dicho aserto no autoriza a olvidar que   en este caso la madre convive el ni&ntilde;o de modo exclusivo y permanente,   pues &uacute;nicamente pernocta en casa del padre una vez al mes. Esta   circunstancia hace presumir que es ella quien se hace cargo de las   necesidades cotidianas de T. De un modo directo, a trav&eacute;s de la continua   atenci&oacute;n de sus requerimientos, lo que implica una inversi&oacute;n de tiempo   al que no debe rest&aacute;rsele valor susceptible de apreciaci&oacute;n pecuniaria.   En concreto, la conclusi&oacute;n a la que se arriba es que el aporte en   especie de la madre es significativo y, en esa inteligencia, resulta   indiscutible que la mayor contribuci&oacute;n econ&oacute;mica deba encontrarse a   cargo del padre no conviviente (Conforme: cnciv., esta Sala, R. 595.586,   "F., R.M. y otro c/M., A.F. s/Alimentos", del 16/4/2012; &iacute;d., Sala H,   R. 477.790 in re &ldquo;L., L. L. Y otro c/O., E. G. s/alimentos).&nbsp;</p>
<br>
<p> A estos datos de por s&iacute; determinantes, se les suma otro m&aacute;s decisivo   todav&iacute;a, y es que los ingresos de la madre por su trabajo son muy   inferiores a los que percibe el encartado. En efecto, de las pruebas   producidas en la causa se desprende que la pretensora &ndash;luego de un   per&iacute;odo de desempleo&mdash;laboraba en Septiembre de 2011 como empleada   administrativa en la Subsecretar&iacute;a de Descentralizaci&oacute;n y Atenci&oacute;n   Ciudadana dependiente del Gobierno de la Ciudad de Buenos Aires, lo que   le reportaba un ingreso mensual de dos mil ochocientos pesos ($2.800).&nbsp;</p>
<br>
<p> Por su parte, el emplazado &ndash;E. O. P.&mdash; se desempe&ntilde;a en Feg   Entretenimientos S.A. como coordinador de negocios, percibiendo a   septiembre de 2011 una remuneraci&oacute;n neta de seis mil pesos ($6.000; ver   informaci&oacute;n de la AFIP a fs. 272 y contestaci&oacute;n de oficio del empleador a   fs. 369). Respecto de estos ingresos, en atenci&oacute;n a la fecha en que   fueron informados y el aumento de salarios que peri&oacute;dicamente se   registra en nuestro pa&iacute;s, cabe presumir que se han incrementado.</p>
<br>
<p> Ahora bien, sin perjuicio de considerar estos datos, lo cierto es que   por el nivel de vida desplegado y acreditado en los actuados es dable   inferir que el emplazado contaba y cuenta con recursos econ&oacute;micos para   afrontar una digna cuota alimentaria. En primer lugar, conforme el   informe social obrante a fs. 387, el Sr. P. Y su nueva pareja habitan un   inmueble de tres ambientes en el barrio de Belgrano, por el que inform&oacute;   abonar &ndash;en Junio de 2011&mdash;un alquiler mensual de dos mil cuatrocientos   pesos ($2.400). Por otra parte, de las probanzas de autos se desprende   que se desempe&ntilde;a como personal manager de Luciano Pereyra (ver fs. 249),   que en su capacidad laboral realiz&oacute; numerosos viajes a Latinoam&eacute;rica   (ver fs. 481/483) y que en Junio de 2012 se encontraba en Europa para   asistir a la gira del artista Diego Torres (fs. 468/470). Si bien el   demandado asegura que esas tareas no le redit&uacute;an un beneficio econ&oacute;mico   directo, por ser las que debe realizar en funci&oacute;n de su relaci&oacute;n laboral   con su empleadora, la informaci&oacute;n permite al Tribunal establecer cu&aacute;l   es el est&aacute;ndar de vida familiar. Es que, como reiteradamente se ha   dicho, para la fijaci&oacute;n del monto de la pensi&oacute;n alimentaria no es   indispensable la demostraci&oacute;n exacta, mediante prueba directa, de la   capacidad econ&oacute;mica del obligado, ya que para su apreciaci&oacute;n bastan las   presunciones que den una idea aproximada de dicho caudal, adquiriendo   vital importancia la prueba indiciaria de los gastos realizados cuando   concurre la imposibilidad de acreditar en forma cierta los ingresos del   alimentante (conforme: cnciv., Sala &ldquo;C&rdquo;, 23/11/89, L.L., 1990-C-251; &iacute;d,   esta Sala, R. 513.447, del 16/10/2008).</p>
<br>
<p> Todo lo anteriormente analizado permite concluir, en s&iacute;ntesis, que el   alimentante se halla en condiciones de asumir el pago de una prestaci&oacute;n   que satisfaga razonablemente las necesidades de su hijo acorde con la   que aqu&iacute; se fijar&aacute; (conforme cnciv., esta Sala, &ldquo;C., N. E. C/V., C. O.   S/alimentos&rdquo;, del 05/2/92; &iacute;d., Sala &ldquo;C&rdquo;, R. 169.248, del 18/07/95; &iacute;d.,   R. 232.398 del 2/4/98 y sus citas, entre otros; Bossert, Gustavo A.,   op. Cit., p&aacute;g. 472 y sig). En todo caso, es deber del Sr. P. Extremar   los esfuerzos necesarios en orden a la satisfacci&oacute;n de las necesidades   integrales de su descendencia; pues as&iacute; lo imponen las responsabilidades   que ha asumido con su paternidad.&nbsp;</p>
<br>
<p> En suma, entendemos acreditado &ndash;por medios directos o indirectos- que   el emplazado cuenta con los recursos suficientes para contribuir en   forma adecuada a la satisfacci&oacute;n de las necesidades alimentarias de su   hijo; de forma tal que no median razones para que aqu&eacute;l no pueda vivir   de acuerdo a la condici&oacute;n y fortuna del grupo familiar (conforme: esta   Sala, &ldquo;C., N. E. c/V., C. O. s/alimentos&rdquo;, 05/02/92; &iacute;d., cnciv. Sala C,   R. 169.248, 18/07/95; &iacute;d., R. 232.398, 2/04/98 y sus citas, entre   otros).&nbsp;</p>
<br>
<p> V.- Ahora bien, en lo atinente a la determinaci&oacute;n concreta de la   pensi&oacute;n alimentaria del ni&ntilde;o, se advierte conveniente acoger   parcialmente los agravios de la madre. Es que corresponde ponderar el   posicionamiento socioecon&oacute;mico del grupo familiar y las dem&aacute;s probanzas   que se relacionan con el nivel de vida de la familia; teni&eacute;ndose en   cuenta los evidentes gastos por comida, higiene personal, medicamentos,   vestimenta, calzado, vi&aacute;ticos, compromisos sociales (regalos de   cumplea&ntilde;os de amigos y compa&ntilde;eros), esparcimiento, actividades   extracurriculares y/o deportivas, impuestos, expensas y servicios. En   tal sentido, se debe valorar que el hijo en com&uacute;n de las partes recibe   su educaci&oacute;n formal en el Instituto Bases de Juan Bautista Alberdi, de   la localidad de Quilmes, por el cual se abonaba en el a&ntilde;o 2010 una cuota   mensual de ochocientos dos pesos (conforme fs. 161/162). A ello deben   adicionarse veintid&oacute;s pesos diarios en concepto de comedor, as&iacute; como el   costo del transporte escolar, cuota de materiales y matr&iacute;cula anual (ver   fs. 282). A su vez, cubre sus necesidades de salud con la prepaga   Medicina Austral por la que la accionante pagaba en noviembre de 2010 un   adicional de ciento cincuenta y cuatro pesos ($154) por el ni&ntilde;o. Por   otro lado, debe tenerse en cuenta que el ni&ntilde;o vive junto a su madre en   una vivienda alquilada, lo que debe considerarse una contribuci&oacute;n   alimentaria en especie de la progenitora. En efecto, conforme lo   informado a fs. 387/391 por la asistente social designada por el a quo,   la pretensora y T. Viv&iacute;an en un PH de la localidad de Quilmes, en mal   estado de conservaci&oacute;n, por el que abonaba en Septiembre de 2011 un   alquiler mensual de mil trescientos pesos ($1.300).&nbsp;</p>
<br>
<p> A esta altura de nuestro estudio, debe quedar sentado que la idoneidad   de la cuota alimentaria para dar cobertura a los requerimientos de T.   Debe ser analizada a la luz de la situaci&oacute;n de hecho existente al tiempo   de establecerla pues, sin perjuicio de su car&aacute;cter retroactivo a la   fecha del reclamo, lo cierto es que la nueva pensi&oacute;n est&aacute; destinada   tambi&eacute;n a solventar dichas necesidades de ahora en m&aacute;s, de modo que   corresponde ponderar el deterioro sufrido por el poder adquisitivo de la   moneda desde la fecha de la demanda hasta la actualidad, as&iacute; como la   mayor edad de las ni&ntilde;as, que conlleva la presunci&oacute;n de un aumento de sus   necesidades desde entonces (conforme: art. 163, inc. 6), segundo p&aacute;rr.,   del C&oacute;digo Procesal). En este sentido, la Corte Suprema de Justicia de   la Naci&oacute;n ha dicho que los jueces deben fallar atendiendo a las   circunstancias existentes al momento de su decisi&oacute;n, a&uacute;n en aquellos   casos en que ellas fueran sobrevinientes (Fallos CS 308:1489; 312:555;   315:123, entre otros).</p>
<br>
<p> Al respecto, consideramos asimismo necesario se&ntilde;alar que esta Sala   participa del criterio de que en toda actuaci&oacute;n judicial en la que se   encuentren involucrados ni&ntilde;os, debe velarse por el inter&eacute;s supremo de   &eacute;stos, que se erige como principio rector del derecho procesal de   familia. Sobre el tema, t&eacute;ngase presente que la Corte Interamericana de   Derechos Humanos ha dicho que la expresi&oacute;n &ldquo;inter&eacute;s superior del ni&ntilde;o&rdquo;   implica que el desarrollo de &eacute;ste y el ejercicio pleno de sus derechos   deben ser considerados como criterios rectores para la elaboraci&oacute;n y la   aplicaci&oacute;n de normas en todos los &oacute;rdenes relativos a su vida (CIDH,   28/08/2002, Opini&oacute;n Consultiva OC 17/02, solicitada por la Comisi&oacute;n   Interamericana de Derechos Humanos, LL 2003-B, 312); y la ley de   Protecci&oacute;n Integral de los Derechos de las Ni&ntilde;as, Ni&ntilde;os y Adolescentes   N&deg; 26.061 lo defini&oacute; como &ldquo;la m&aacute;xima satisfacci&oacute;n, integral y simult&aacute;nea   de los derechos y garant&iacute;as reconocidos por esta ley&rdquo; (art. 3&deg;).</p>
<br>
<p> Como consecuencia de lo descrito, en todas las cuestiones de esta   &iacute;ndole en las que nos toca intervenir, ha de ser aquel inter&eacute;s   primordial de los ni&ntilde;os y adolescentes el que ha de orientar y   condicionar toda decisi&oacute;n de los Tribunales de todas las instancias   llamados al juzgamiento de los casos; y ello conforme a reiterada   jurisprudencia de nuestra Corte Federal (CSJN, 6/2/2001, Fallos:   324:122; 2/12/2008, Fallos 331:2691; 29/4/2008, Fallos 331:941, entre   muchos otros).&nbsp;</p>
<br>
<p> En resumidas cuentas, no corresponde en casos como el tra&iacute;do a examen   limitarse a la aplicaci&oacute;n rigurosamente t&eacute;cnica de pautas formales que   llevar&iacute;an a desentenderse del hecho de hallarnos operando sobre derechos   indisponibles. N&oacute;tese que la normativa los declara &ldquo;irrenunciables&rdquo;   (art. 2, p&aacute;rr. 2&deg;, de la Ley N&ordm; 26.061), lo que lleva a privilegiar el   principio opuesto al dispositivo y, en consecuencia, las facultades de   las partes ceden paso a las facultades judiciales (conforme: Morello,   Sosa, Berizonce, C&oacute;digos Procesales...K, 2da. Ed., I-574, &ldquo;C&rdquo;; capel.   Trelew, sala A, 10/03/2010, &ldquo;S, E.B. c/N., J de la C.&rdquo;,   AR/JUR/95785/2010). Vale decir, el orden p&uacute;blico es el que se impone y,   con &eacute;l, el deber de los jueces de actuar oficiosamente.</p>
<br>
<p> En virtud entonces de la prueba arrimada al expediente, y de las   necesidades que se desprenden de la edad de T. A. (de 13 a&ntilde;os a la   fecha), este tribunal entiende que corresponde hacer lugar parcialmente a   los agravios de la pretensora y establecer el monto de la cuota a favor   de su hijo en tres mil quinientos pesos ($3.500), con los alcances que   seguidamente se ver&aacute;.&nbsp;</p>
<br>
<p> En efecto, tomando en consideraci&oacute;n el contexto socioecon&oacute;mico en el   que se dicta la presente resoluci&oacute;n, como modo de favorecer y contemplar   con especial atenci&oacute;n las necesidades del ni&ntilde;o y propender a la   econom&iacute;a, simplificaci&oacute;n y celeridad procesal, as&iacute; como tambi&eacute;n a los   fines de neutralizar el riesgo de que alguna de las necesidades del hijo   en com&uacute;n de las partes pueda quedar insatisfecha en los meses   venideros, la Sala entiende acertado que la cantidad arriba establecida   ($ 3.500) rija hasta el mes de agosto de 2014, inclusive. Asimismo, del   mes de Septiembre de 2014 a Febrero de 2015, ambos inclusive, la cuota   ser&aacute; de cuatro mil doscientos pesos mensuales ($ 4.200); y de Marzo a   Agosto de 2015, tambi&eacute;n ambos inclusive, la cuota se elevar&aacute; a la   cantidad de cinco mil pesos mensuales ($ 5.000).</p>
<br>
<p> Esta forma de decidir se entiende pertinente para absorber   escalonadamente los pr&oacute;ximos presumibles incrementos de costos y   necesidades del hijo en com&uacute;n de las partes, sin tener que acudir a   someterlo al gravoso expediente del incidente de aumento de cuota   alimentaria. Por eso, las medidas adoptadas apuntan tambi&eacute;n a preservar,   en la medida de lo posible, la salud ps&iacute;quica y emocional de T., para   que no se vea peri&oacute;dicamente expuesto a las inevitables tensiones que   generan la tramitaci&oacute;n de pleitos como el presente.</p>
<br>
<p> VI. Con relaci&oacute;n a lo requerido respecto al comienzo de vigencia de la   cuota, no se har&aacute; lugar al planteo del demandado. Rep&aacute;rese que en virtud   de lo normado en el art. 644 del ritual corresponde el pago de la cuota   fijada en la sentencia desde el momento de la mediaci&oacute;n. Ello dicho sin   perjuicio de lo que corresponda descontar por las sumas de dinero que   el alimentante pudo haber efectivamente abonado; las que ser&aacute;n   contempladas en la correspondiente liquidaci&oacute;n que se efect&uacute;e en la   instancia de grado.</p>
<br>
<p> VII. Teniendo en cuenta el modo en que se resuelve en esta instancia;   lo preceptuado por el art. 279 del C&oacute;digo Procesal, la base regulatoria   del presente proceso, la que se halla configurada por el importe de la   cuota multiplicado por doce; la naturaleza, importancia, extensi&oacute;n,   calidad y eficacia de la labor desarrollada; etapas cumplidas; y lo   dispuesto por los arts. 6, 7, 9, 10, 25, 37, 41 y concs. De la Ley de   Arancel n&deg; 21.839, con las reformas introducidas por la Ley n&deg; 24.432,   se adecuan las regulaciones de f. 496 y fs. 509/510, fij&aacute;ndose en la   suma de cuatro mil pesos ($4.000) los honorarios del letrado   patrocinante de la parte actora que intervino hasta fs. 428, en pesos   dos mil ($2.000) los de la letrada patrocinante de la parte actora   presentada a fs. 427, y en pesos cuatro mil quinientos ($4.500), en   conjunto, los honorarios de los letrados patrocinantes de la parte   demandada.</p>
<br>
<p> Por su labor en la Alzada, se fijan en la suma de pesos mil quinientos   ($1.500) los honorarios de la letrada que suscribe el memorial de fs.   549/551, y en pesos mil ciento cincuenta ($1.150) los honorarios del   letrado que firma el escrito de fs. 540/546, los que deber&aacute;n abonarse en   el plazo de diez d&iacute;as.</p>
<br>
<p> VIII. A la luz de todo lo expuesto, el Tribunal RESUELVE: 1) Modificar   la sentencia apelada, y establecer que la cuota alimentaria que el   demandado debe abonar a favor de su hijo T. A. P. Ser&aacute; de tres mil   quinientos pesos ($3.500) mensuales hasta el mes de agosto de 2014,   inclusive. A partir del mes de Septiembre de 2014 hasta Febrero de 2015,   ambos inclusive, la cuota ser&aacute; de cuatro mil doscientos pesos mensuales   ($4.200); y de Marzo a Agosto de 2015, tambi&eacute;n ambos inclusive, el   monto de los alimentos ascender&aacute; a la cantidad de cinco mil pesos   mensuales ($5.000). 2) Desestimar los restantes agravios introducidos en   la causa. 3) Las costas del proceso, en ambas instancias, se imponen al   alimentante. 5) Fijar los honorarios de ambas instancias de acuerdo a   las regulaciones efectuadas en el considerando VII. 5) Reg&iacute;strese.   Notif&iacute;quese a la Defensora de C&aacute;mara en su despacho y encomi&eacute;ndese a la   instancia de grado las restantes notificaciones. Sin perjuicio de ello,   publ&iacute;quese (conforme Ac. CSJN 24/13). Cumplido, devu&eacute;lvase.</p>
<br>
<p> Mauricio Luis. Mizrahi &ndash; Claudio Ramos Feijo &nbsp; &ndash; Omar L. Diaz Solimne</p>
</div><!-- datos -->
</body>
</html>