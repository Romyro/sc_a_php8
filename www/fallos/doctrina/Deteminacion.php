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
body{width:99%; margin:2px auto; padding:0 20px;  }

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

p.titppal{font-weight:bold; display:block; text-align:center; text-decoration:underline; padding:10px 5px 5px 5px; font-size:16px; }
p.titsec{font-weight:normal; display:block; text-align:center; text-decoration:none; padding:5px 5px 10px 5px; font-size:14px; color:#0000FF;  }
p.autor{text-align:right; padding:10px 5px; font-size:13px; }

html body div.datos div p{/padding:10px 0; font-size:14px; }

a{font-size:inherit; color:#0000FF; text-decoration:none; font-weight:normal; }
a:hover{text-decoration:underline; }
</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Doctrina</h2>
</div>

<div class="datos">	
	<div class="expediente">Determinaci&oacute;n escalonada de la cuota alimentaria. Comentario al fallo &quot;M., M. L. c/ P., E. O. s/ Alimentos&quot;</div>
	
<table>	
	<tr><td>Autor:</td><td colspan="3">Salcedo, Nancy</td>
	</tr>		
	<tr><td>Publicaci&oacute;n:</td><td colspan="3">Revista de Derecho Civil - N&uacute;mero 2 - Junio 2014</td>
	</tr>
	<tr><td>Fecha:</td><td>30-06-2014</td>
	<td>Cita:</td><td>IJ-LXXII-142</td>
	</tr>
	<tr><td>Relacionado:</td><td colspan="3"><a href="AlimentosInflacion.php" title="Inflación y Alimentos" target="_blank">Inflaci&oacute;n y alimentos en la Jurisprudencia de la C&aacute;mara de Apelaciones de Familia de Mendoza</a></td>
	</tr>
	<tr><td>Editorial:<br>&nbsp;</td><td colspan="3"><a href="https://ar.lejister.com" title="editotrial" target="_blank">Lejister.com - antes IJ</a><br>&nbsp;</td></tr>
</table>

<p>&nbsp;</p>
<hr><p>&nbsp;</p>
	<p class="titppal">Determinaci&oacute;n escalonada de la cuota alimentaria</p>
	<p class="titsec"><a href="FalloComentado.php" title="fallo" target="_blank">Comentario al fallo M., M. L. c/P., E. O. s/Alimentos</a></p>
<p class="autor">Por Nancy Salcedo</p>

<p>&nbsp;</p>

<div>
<p><b>I. Actualizaci&oacute;n de la cuota alimentaria por aumento del costo de vida&nbsp;</b> </p>
<p>La sentencia de primera instancia determin&oacute; que el demandado deb&iacute;a   pagar la suma de mil ochocientos pesos en concepto de cuota alimentaria,   a quien al momento de interposici&oacute;n de la demanda ten&iacute;a 9 a&ntilde;os de edad.   Ambas partes recurrieron la decisi&oacute;n judicial; as&iacute;, la madre del menor,   pidi&oacute; la revisi&oacute;n de la sentencia por considerar insuficiente el monto   fijado como cuota alimentaria, en raz&oacute;n de que este monto hab&iacute;a sido   solicitado en la demanda pero al momento de sentenciar hab&iacute;a perdido su   poder adquisitivo. Por otro lado, el padre no conviviente impugn&oacute; la   sentencia por ser el monto de la cuota desproporcionado, ya que este   representaba m&aacute;s del 20% de su sueldo. Cuestionando, adem&aacute;s, su efecto   retroactivo a la fecha de la mediaci&oacute;n.</p>
<p>La actora expuso en su agravio que la cuota otorgada en la primera   instancia y pedida por ella al interponer la demanda de alimentos, ha   quedado desactualizada por el transcurso del tiempo, el aumento del   costo de vida y de la mayor edad de su hijo.</p>
<p>El demandado, por otro lado, aleg&oacute; que el monto establecido en car&aacute;cter   de cuota alimentaria significa un descuento mayor al 20% de su sueldo,   circunstancia que le impide vivir con dignidad, pues tiene un hijo   peque&ntilde;o con su actual pareja. Fundando as&iacute; el pedido de reducci&oacute;n de   aqu&eacute;l. Respecto a la retroactividad de la resoluci&oacute;n, sostiene que el   pago de la cuota provisoria satisfizo su obligaci&oacute;n alimentaria durante   el tr&aacute;mite del proceso.</p>
<p>En su dictamen, la Defensora de Menores afirm&oacute; que la prestaci&oacute;n fijada   hab&iacute;a devenido inadecuada para solventar las necesidades del ni&ntilde;o,   adhiriendo a los argumentos vertidos por la madre del menor.</p>
<p>Finalmente, tras el an&aacute;lisis de las pruebas, el derecho aplicable y los   principios constitucionales involucrados en la causa, la Sala B de la   CNCiv decidi&oacute; modificar la sentencia de primera instancia y establecer   una cuota alimentaria escalonada. De esta manera, el padre no   conviviente debe satisfacerla de la siguiente manera: tres mil   quinientos pesos ($3.500) mensuales desde la sentencia hasta el mes de   agosto de 2014 inclusive; de septiembre hasta febrero de 2015, cuatro   mil doscientos pesos ($4.200) y de marzo a agosto de 2015, cinco mil   pesos ($5.000). Ello en la inteligencia de que el padre del ni&ntilde;o posee   condiciones econ&oacute;micas para afrontar el pago de una prestaci&oacute;n que   satisfaga las necesidades de su hijo y mantener una vida digna con su   nuevo grupo familiar. Adem&aacute;s, el Tribunal consider&oacute;, que es la madre   quien atiende las necesidades cotidianas del menor, ya que conviven de   manera permanente y casi exclusiva, pernoctando con su padre s&oacute;lo una   vez al mes. En consecuencia, la mayor contribuci&oacute;n econ&oacute;mica debe estar   en cabeza del padre no conviviente. Respecto al efecto retroactivo de la   sentencia, el Tribunal decidi&oacute; que deb&iacute;a pagarse la cuota desde la   fecha de la mediaci&oacute;n sin perjuicio de los descuentos que correspondan a   los pagos que efectivamente se hayan realizado.</p>
<p>En los considerandos, la C&aacute;mara sostuvo que el derecho alimentario de   los hijos surge de las obligaciones impuestas por la responsabilidad   parental que consiste en proveer a los hijos de lo necesario para su   subsistencia en condiciones de decoro. Y a fin de determinar el quantum   de la cuota se deben equilibrar prudencialmente las necesidades del hijo   conforme a su edad, las posibilidades del demandado y la importancia   del deber alimentario; debiendo ponderarse no s&oacute;lo los ingresos del   alimentante sino tambi&eacute;n las condiciones sociales de las partes y sus   modalidades de vida.</p>
<p>A estos efectos, el Tribunal sostuvo que el hijo no necesita demostrar   sus gastos sino que es suficiente el an&aacute;lisis de sus necesidades de   acuerdo al p&uacute;blico y notorio conocimiento de los costos indispensables   para subsistir. As&iacute; como tampoco es necesaria la prueba directa ni   exacta de las posibilidades del alimentante. En los casos en los que   resulta dificultoso o imposible probar de manera cierta y exacta los   ingresos del obligado alimentario, toma especial relevancia las   presunciones, siendo suficientes para probar su capacidad econ&oacute;mica   mediante indicios de los gastos realizados por &eacute;l, las condiciones de   vida y de trabajo.</p>
<p>En este caso particular, la condici&oacute;n social y las circunstancias de   vida de los progenitores, permite inferir que el demandado contaba y   cuenta con los recursos econ&oacute;micos para afrontar una cuota alimentaria   que satisfaga las necesidades de su hijo. Y de lo contrario, es deber   del encartado extremar los esfuerzos necesarios para satisfacer las   necesidades integrales. Desestimando el agravio presentado por aqu&eacute;l por   no existir razones que le impidan vivir en condiciones de vida de   decoro y fortuna del grupo familiar.</p>
<p>En cuanto a la idoneidad de la cuota alimentaria, los magistrados   sostuvieron que &eacute;sta debe analizarse teniendo en cuenta la situaci&oacute;n de   hecho existente al momento de su determinaci&oacute;n (sin perjuicio de su   retroactividad a la fecha de la demanda) aunque difiera de lo pedido en   la demanda por la parte interesada. A estos fines debe ponderarse la   realidad econ&oacute;mico-social de nuestro pa&iacute;s, es decir, el deterioro del   poder adquisitivo de la moneda y la mayor edad del hijo.</p>
<p>Estas facultades que tiene el juez de sentenciar apart&aacute;ndose de lo   pedido originariamente por las partes y de valorar los hechos   prudencialmente pero con amplia libertad, encuentran su fundamento en el   inter&eacute;s superior del menor. El Tribunal insisti&oacute; en que &eacute;ste es el   principio rector en los procesos en los que los menores son parte;   siendo esta una raz&oacute;n esencial para implementar este mecanismo de   aumento escalonado del monto de la cuota alimentaria, a fin de que se   absorban los incrementos de costos y necesidades del hijo. Evitando el   inicio del incidente de aumento que expone a los hijos a las tenciones   ps&iacute;quicas y emocionales propias de este tipo de tr&aacute;mite. Protegiendo,   adem&aacute;s, los principios procesales de econom&iacute;a, simplicidad y celeridad.-</p>
<p>Finalmente, cabe destacar otra circunstancia de hecho que fue valorada   por la C&aacute;mara al momento de resolver el aumento de la cuota y su   progresivo aumento: la madre convive de manera exclusiva y permanente   con el ni&ntilde;o, de modo que ella atiende las necesidades cotidianas. Esta   atenci&oacute;n es una inversi&oacute;n de tiempo susceptible de valor pecuniario y   este aporte en especie es de mucho valor. Mientras que s&oacute;lo una vez al   mes el padre comparte con su hijo y es por ello que -en este contexto-   la mayor contribuci&oacute;n en dinero debe recaer sobre el padre no   conviviente.</p>
<p><b>II. Inflaci&oacute;n y cuota alimentaria: la cuesti&oacute;n en la legislaci&oacute;n, la doctrina y la jurisprudencia. Alternativas&nbsp;</b> </p>
<p>Con motivo de la inflaci&oacute;n que padece nuestro pa&iacute;s han crecido el   n&uacute;mero de procesos en los juzgados de familia en los cuales los   interesados pretenden el aumento o ajuste de la cuota alimentaria por   causas inflacionarias. Se trata, en realidad, de lograr la actualizaci&oacute;n   del monto acordado o fijado por sentencia, con el objetivo de que la   cuota alimentaria mantenga su poder adquisitivo mientras dure la   obligaci&oacute;n. Lo cual s&oacute;lo se puede lograr mediante la interposici&oacute;n del   incidente de aumento de aqu&eacute;lla.</p>
<p>Respecto a la posibilidad de modificarla en m&aacute;s, debe tenerse en cuenta   que la sentencia dictada en el proceso de alimentos no produce cosa   juzgada material. As&iacute;, el monto fijado en ella tiene un valor   provisional, es decir que en cualquier momento puede ser modificado si   las circunstancias que le dieron fundamento, tambi&eacute;n sufren variaciones;   ello puede deberse a un aumento de los gastos del hijo (por ejemplo,   por su mayor edad) y por una aumento en el costo de vida. En este &uacute;ltimo   caso, se tratar&iacute;a de solicitar una actualizaci&oacute;n de la cuota   alimentaria y no propiamente un aumento. Sin embargo, en virtud de   nuestra legislaci&oacute;n, ambos supuestos se canalizan mediante el proceso de   incidente.</p>
<p>En materia de actualizaci&oacute;n de la cuota alimentaria, tanto la doctrina   como la jurisprudencia est&aacute;n de acuerdo en afirmar que la obligaci&oacute;n   alimentaria pertenece a la categor&iacute;a de valor y que por lo tanto debe   ser actualizada sin que ello implique una violaci&oacute;n a la legislaci&oacute;n   vigente que proh&iacute;be la indexaci&oacute;n de las deudas de dinero. Las   obligaciones de valor son aquellas cuyo objeto consiste en un valor   indeterminado y es traducida en dinero mediante acuerdo de partes o   sentencia judicial. Es decir que la cantidad de dinero que se deber&aacute;   entregar para satisfacer la obligaci&oacute;n puede variar conforme a la   variaci&oacute;n del valor de la prestaci&oacute;n a satisfacer.</p>
<p>La prestaci&oacute;n alimentaria es una deuda especial, debe pagarse a lo   largo de un periodo prolongado y no puede determinarse el n&uacute;mero de   cuotas hasta cumplir con un monto predeterminado. Su objeto consiste en   la satisfacci&oacute;n de las necesidades vitales de la persona y el monto que   se determine debe mantener su poder adquisitivo a lo largo del tiempo   para adquirir los bienes y servicios necesarios para su satisfacci&oacute;n.   &ldquo;El derecho a percibir alimentos y la obligaci&oacute;n de prestarlos deriva de   una relaci&oacute;n legal de contenido patrimonial, su fin esencialmente   extrapatrimonial, consistente en la satisfacci&oacute;n de necesidades   personales por la conservaci&oacute;n de la vida, para la subsistencia de quien   los requiere, y por m&aacute;s m&iacute;nima que se la inflaci&oacute;n, podr&iacute;a luego de un   tiempo prolongado afectar al alimentado, vulnerando los principios de   solidaridad y conservaci&oacute;n del individuo&rdquo;[1].</p>
<p>A fin de que el monto de la cuota se adecuara a la realidad   socioecon&oacute;mica, la doctrina y la jurisprudencia aceptaban que en los   convenios celebrados entre las partes por sumas fijas se incluyeran   cl&aacute;usulas de actualizaci&oacute;n, que remit&iacute;an a los datos brindados por el   Instituto Nacional de Estad&iacute;stica y Censo. Por su parte, los jueces al   sentenciar las causas sobre alimentos inclu&iacute;an dichas cl&aacute;usulas. De esta   manera se persegu&iacute;a mantener inc&oacute;lume la cuota alimentaria y evitar la   presentaci&oacute;n reiterada y permanente de incidentes para su aumento ante   el constante incremento de los precios.</p>
<p>Sin embargo, con la sanci&oacute;n de la Ley N&deg; 23.928 qued&oacute; prohibida la   indexaci&oacute;n o actualizaci&oacute;n de las obligaciones de dar sumas de dinero   ante la modificaci&oacute;n de los precios, con lo cual el deudor satisfac&iacute;a   plenamente su deuda con la entrega de la cantidad establecida   nominalmente al momento del vencimiento. Parte de la doctrina sostuvo   que las deudas alimentarias tambi&eacute;n quedaban incluidas en esta   prohibici&oacute;n, impidiendo que las partes o los jueces puedan establecer   pautas de actualizaci&oacute;n autom&aacute;tica. Sin embargo, otros juristas   sostuvieron que la obligaci&oacute;n alimentaria no se ve&iacute;a afectada por las   disposiciones de esta ley, debido a que &eacute;sta pertenece a la categor&iacute;a de   deudas de valor, las cuales no eran alcanzadas por esta nueva norma.</p>
<p>No s&oacute;lo en la doctrina hab&iacute;a posiciones opuestas sino que las distintas   salas de la C&aacute;mara Nacional Civil resolv&iacute;an esta cuesti&oacute;n de maneras   opuestas. Se hizo as&iacute; necesario convocar un plenario a fin de unificar   criterios. Es as&iacute; que el 28 de febrero de 1995, la mayor&iacute;a del plenario   declar&oacute; inadmisibles los mecanismos de actualizaci&oacute;n autom&aacute;tica en las   cuotas alimentarias por aplicaci&oacute;n de los arts. 7 y 10 de la Ley N&deg;   23.928. Ya con anterioridad, la Corte Suprema hab&iacute;a resuelto que es   indiferente que se trate de una deuda de valor o de dinero a los fines   de la aplicaci&oacute;n de la ley de convertibilidad, es decir que esta   diferencia no permit&iacute;a exceptuar a las deudas de valor de la aplicaci&oacute;n   de esta norma. Luego fue sancionada la Ley N&deg; 25.561 que mantuvo esta   prohibici&oacute;n. Sin embargo, frente a la realidad econ&oacute;mica de nuestro   pa&iacute;s, en el a&ntilde;o 2003 la Comisi&oacute;n n&deg; 2 de las XIX Jornadas Nacionales de   Derecho Civil, celebradas en Rosario, la doctrina concluy&oacute; que las   deudas de valor no est&aacute;n incluidas en la prohibici&oacute;n de aquellas leyes y   que son los mecanismos directos los que est&aacute;n prohibidos pero no los   indirectos a fin de resguardarse de la p&eacute;rdida del poder adquisitivo de   la moneda.</p>
<p>Ante el continuo aumento de los precios de los bienes y servicios, el   &uacute;nico camino para lograr que la cuota alimentaria mantenga su poder   adquisitivo es recurrir a la interposici&oacute;n del incidente de aumento   fundado en el incremento de costo de vida. Recordando que este no es el   mecanismo propio para lograr este objetivo. Porque -como ya se dijo-, el   aumento de la cuota alimentaria responde a circunstancias de aumento de   las necesidades del alimentado; mientras la actualizaci&oacute;n responde a   los efectos negativos que produce la inflaci&oacute;n sobre el importe de la   cuota. Siendo las pautas de ajuste autom&aacute;tico, el mecanismo apropiado   para solucionar este problema. &ldquo;Es que, en verdad, la posibilidad de   actualizar el importe de la cuota de alimentos mediante el incidente de   aumento no es la soluci&oacute;n que corresponder&iacute;a aplicar, pues no han   variado las circunstancias f&aacute;cticas del alimentante o del alimentado,   sino que lo que se ha producido es un incremento en los precios de los   bienes y servicios que requiere el &uacute;ltimo.&rdquo;[2].</p>
<p>Por su parte, los tribunales han afirmado que el hecho de obligar al   alimentado a pedir continuos aumentos del monto de la cuota para   actualizar &eacute;sta, conspira contra el inter&eacute;s superior del ni&ntilde;o,   resguardado constitucionalmente, y los principios de econom&iacute;a procesal y   certeza.</p>
<p>Ante ello la doctrina y la jurisprudencia proponen diferentes   soluciones al incidente de aumento de la cuota, el cual se interpone   cada vez que el importe de la cuota se vea disminuido en su poder   adquisitivo.</p>
<p>1- Fijar como cuota alimentaria un porcentaje de los ingresos del   alimentante, en especial en el caso de que trabaje en relaci&oacute;n de   dependencia, que se aplicar&aacute; a los importes efectivamente cobrados,   bonificaciones, premios, horas extras, asignaciones familiares.-</p>
<p>2- Una cuota alimentaria mixta. Por un lado, fijar un monto que deber&aacute;   pagarse en dinero en efectivo y, por otro, determinar los rubros que el   alimentante debe cubrir directamente, por ejemplo: educaci&oacute;n, prepaga   m&eacute;dica, gastos fijos de la vivienda. Su ventaja consiste en que el monto   se va actualizando autom&aacute;ticamente con el aumento del rubro, evitando   futuros conflictos entre las partes y en caso de que el alimentante no   pueda afrontar los gastos se abre un espacio de di&aacute;logo para encontrar   una soluci&oacute;n. Adem&aacute;s, el obligado a pagar los alimentos conoce el   destino de su aporte.[3]</p>
<p>3- Una cuota alimentaria escalonada. La jurisprudencia, y en especial   la Sala B de C&aacute;mara Nacional Civil ha implementado este mecanismo a fin   de mantener el poder adquisitivo a lo largo del tiempo y evitando al   alimentado recurrir a la justicia reiteradamente. As&iacute; en los autos &ldquo;F.,   M. A. c/ C., E. S. s/Cuota Alimentaria&rdquo; de fecha 02/12/2013 el   alimentante fue condenado a pagar $3000 desde la sentencia hasta el mes   de abril de 2014, de mayo a octubre $3300 y de noviembre a abril de 2015   $3650, a fin de neutralizar el riesgo de que las necesidades del   alimentado pudieran quedar insatisfechas.</p>
<p>El Inter&eacute;s Superior del Ni&ntilde;o se ve afectado cuando se ve obligado a   iniciar un proceso judicial cada vez que el monto de la cuota queda   desactualizada, siendo sometido a las tensiones propias que se generan   entre sus progenitores y quedando sujeto a los tiempos de la   administraci&oacute;n de justicia que tambi&eacute;n afecta la satisfacci&oacute;n oportuna   de sus necesidades[4].</p>
<p><b>III. Conclusiones&nbsp;</b></p>
<p>No cabe duda de que la realidad econ&oacute;mica de nuestro pa&iacute;s se   caracteriza, c&iacute;clicamente, por un aumento constante de los precios de   los bienes y servicios necesarios para la subsistencia y el desarrollo   de la persona. Y resulta evidente, tambi&eacute;n, y de sentido com&uacute;n que una   cuota alimentaria para ser justa debe mantener su poder adquisitivo   desde la sentencia hasta la finalizaci&oacute;n de la obligaci&oacute;n alimentaria.   Su actualizaci&oacute;n debe ser pedida mediante el incidente de aumento de   cuota alimentaria. Si bien la doctrina sostiene que la obligaci&oacute;n   alimentaria pertenece a la categor&iacute;a de las obligaciones de valor y que   no se encuentra incluida en la prohibici&oacute;n de las leyes 23.928 y 25.561;   lo cierto es que la jurisprudencia, no ha resuelto de modo contrario a   lo dispuesto por ellas.</p>
<p>Es por ello que es necesario encontrar otros mecanismos que sean   legales y, en lo posible, mantenga inc&oacute;lume la cuota alimentaria sin   necesidad de recurrir a la justicia cada vez que las misma queda   desactualizada. As&iacute; se propone, fijar un porcentaje del ingreso del   alimentante o sobre el Salario M&iacute;nimo Vital y M&oacute;vil, en caso de no poder   determinar sus ingresos exactos. Como consecuencia del aumento del   costo de vida, los sueldos van aumentando y con ellos la cuota   alimentaria. La segunda opci&oacute;n, es otorgar una cuota mixta integrada por   una suma de dinero determinada y el pago directo de determinados   rubros. Por &uacute;ltimo, la cuota alimentaria escalonada, que es la elegida   por la Sala B de la C.N.Civ. y que consiste en determinar un monto y el   modo y el tiempo en que &eacute;ste ir&aacute; creciendo. Sin embargo, una vez que se   cumple el per&iacute;odo contemplado en la sentencia, el alimentado debe   interponer un nuevo incidente para una nueva actualizaci&oacute;n.</p>
<p>&nbsp; </p>
<p>&nbsp; </p>
<p>---------------------------------------------------------<br>
  [1] Sambrizzi, Eduardo A.; Tratado de Derecho de Familia, Tomo I, La Ley, Buenos Aires, 2010, p&aacute;g. 174.-<br>
  [2] Belluscio, Claudio, &ldquo;Actualizaci&oacute;n de la cuota alimentaria&rdquo;, en   www.garciaalonso.com.ar/doc-5-actualizacion-de-la-cuota-alimentaria.html   .-<br>
  [3] Kuyumdijan, Patricia; &ldquo;Doctrina del d&iacute;a: aumento y actualizaci&oacute;n de   la cuota alimentaria. Distintos supuestos. Hijo mayor de edad.   Propuestas&rdquo;; en   http://thomsonreuterslatam.com/articulos-de-opinion/22/03/2012/doctrina-del-dia-aumento-y-actualizacion-de-la-cuota-alimentaria-distintos-supuestos-hijo-mayor-de-edad-propuestas   .-<br>
  [4] La Corte Interamericana de Derechos Humanos, tiene dicho que el   inter&eacute;s superior del menor implica que su desarrollo y el ejercicio   pleno de sus derechos son los principios rectores para la elaboraci&oacute;n y   aplicaci&oacute;n de todas las normas en todos los &oacute;rdenes.-&nbsp;</p>
<br>
<br>

  </div>
</div><!-- datos -->
</body>
</html>