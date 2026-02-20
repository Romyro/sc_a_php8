<?php 
$edi="eldial";
include("../funciones/ip.php");
$Ip = esPodJud($edi);
if($Ip==""){header("Location: http://www.eldial.com/nuevo/index.asp"); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>BADIA</title>
<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; font-size:14px; }

body{width:98%; margin:5px auto; border:1px solid #000; }

#contenedor{
margin:1px; 
border:1px solid #CCCCCC;
background-color:#FFFFFF;
color:#000000;
}

#descarga{
margin:0;
padding:5px 15px;
text-align:right;
border-top:6px solid #184365;
background-color:#184365;
color:#FFFFFF;
}

#div.vetexto{
/*font-size:87.5%;*/
padding:20px;
text-align:justify;
border-top:0px solid #CCCCCC;
background-color:#FFFFFF;
}

#pie{
text-align:right;
font-size:68.8%;
padding:5px;}

div.cuadro{border:1px solid #CCCCCC; width:100%; margin:0px auto; background-color:#FFFFFF; color:#000000; padding:0px;  }
div.cuadro p{font-weight:normal; padding:5px 4%; }

#logo{width:100%; margin:10px auto; background-color:#FFFFFF; color:#000000; padding:0px;   }
#logo p{font-weight:normal; padding:1px 4%; font-size:12px; }
#logo p a{font-size:20px; text-decoration:none; font-weight:bold; }


/*table{border:0px solid #000; width:98%; }*/
table{border-bottom: 1px solid #ccc; width:100%; padding-bottom:20px;}
table tbody tr th{text-align:left; padding:10px 4%; border-bottom: 1px solid #ccc;}
table tbody tr td{text-align:left; padding:5px 4%; border-bottom:0; }
table tbody tr td.borde_right{border-right: 1px solid #ccc; }
.azul{color:#184365 !important; display:inline; margin-bottom:inherit; font-size:inherit; }
.rojo{color:#BE131F !important; display:inline; margin-bottom:inherit; font-size:inherit; }
#resumen p span.azul{display: block; margin-bottom:14px; }



/*table tbody tr td{text-align:center; font-size:13px;
padding:2px 1px; border:1px solid #CCC; line-height:115%; border-bottom:0;}*/


#datos, #resumen, #fallo{padding:10px 4%; margin:0; }

p{text-align:justify; }
#fallo p, #resumen p{line-height:150%; margin:1.2em 0; }

/*#resumen p{border-bottom:1px solid #D6D6D6; padding-bottom:1em; }
#resumen p:last-of-type,  #resumen p .azul{border-bottom:0px solid #D6D6D6; padding-bottom:0;}*/

#datos p{margin:1em 0; }
#datos p label{color:#004d82; font-size:12px; font-weight:bold; }
#datos p a{color:#004d82; font-size:inherit; font-weight:bold; }
div.tit{text-align:center; background-color:#1881AB; color:#FFFFFF; padding:5px 0; width:90%; margin:20px auto;  border:1px solid #1881AB; }
b{font-weight:bold; font-size:inherit; }

tr.encabeza{color:#0E4961; background-color:#E2E7E9;}
tr.encabeza td{padding:7px 0; border-bottom:0; }



</style>
</head>

<body>
<div id="contenedor">
<div id="descarga">BIBLIOTECA MART&Iacute;N ZAPATA</div>
<p>&nbsp;</p>

<div id="logo">
	<p><a href="http://www.eldial.com/nuevo/index.asp" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a></p>
	<p><span class="azul">Citar: elDial.com - </span><span class="rojo">AAA3BD</span></p>
	<p>&nbsp;</p>
</div><div class="cuadro"><p>Resumen del Fallo</p></div>
<div id="resumen">
  <p>Autos n&deg; 41.193 &ndash; &ldquo;Bad&iacute;a, Rub&eacute;n Adri&aacute;n c/ Mapfre A.R.T. s/ accidente&quot;(41193) p/ rec.ext.de insconstit-casaci&oacute;n&rdquo; - SUPREMA CORTE DE JUSTICIA DE MENDOZA - SALA SEGUNDA &ndash; 23/08/2017</p>
  <p>&nbsp;</p>
  <p><span class="azul">ACCIDENTE DE TRABAJO. Incapacidad permanente, parcial y definitiva. Ley 24557. PRESTACIONES DINERARIAS. C&aacute;lculo. Quantum de la obligaci&oacute;n. RECURSO DE INCONSTITUCIONALIDAD interpuesto por la ART contra la sentencia. Admisi&oacute;n. Planteo de inconstitucionalidad del Art. 12 de la LRT. Desestimaci&oacute;n. DISIDENCIA PARCIAL: Determinaci&oacute;n del valor del ingreso base. C&aacute;lculo indemnizatorio del Art. 12 citado que resulta perjudicial para el actor</span></p>
  <p>&ldquo;(&hellip;) el a quo ha declarado una inconstitucionalidad (la del art&iacute;culo 12 de la L.R.T.) sin que la actora acreditase un perjuicio real y concreto por la aplicaci&oacute;n de la norma (arg. art. 17 C.N.). (&hellip;) en la presente causa, en concreto, no se verifican los extremos expuestos, por lo que la tacha de la norma en cuesti&oacute;n resulta improcedente.&rdquo; (Del voto de la mayor&iacute;a)</p>
  <p>&ldquo;(&hellip;) el modo de determinar el quantum de la obligaci&oacute;n no pone en crisis la relaci&oacute;n entre la cotizaci&oacute;n legal que el empleador paga a la administradora, conforme el r&eacute;gimen protectorio de que se trata y el monto del resarcimiento, toda vez que los c&aacute;lculos de una y otro se tornan relativos y pierden su significatividad estad&iacute;stica a la luz de la variaci&oacute;n econ&oacute;mica por el transcurso del tiempo, que justamente transcurre en raz&oacute;n de la abstenci&oacute;n de pago provocada por el proceso judicial que la administradora, primero, exige promover para la elucidaci&oacute;n del derecho de la trabajadora y, luego, propone en los t&eacute;rminos de su defensa.&rdquo; (Del voto en disidencia parcial del Dr. Palermo)</p>
  <p>&ldquo;(&hellip;) en el caso se ha evidenciado que la aplicaci&oacute;n del modo de determinaci&oacute;n del valor del ingreso base para el c&aacute;lculo indemnizatorio del art. 12 de la L.R.T. resulta perjudicial para el actor, por lo que no resulta arbitrario desactivar dicha norma y tomar pautas reales para determinar una indemnizaci&oacute;n leg&iacute;tima, que cumpla con su funci&oacute;n resarcitoria.&rdquo; (Del voto en disidencia parcial del Dr. Palermo)</p>
  <p>&nbsp;</p>
</div><!--resumen-->

<div class="cuadro"><p>Fallo Completo</p></div>
<div id="fallo">
	<p> Autos n&deg; 41.193 &ndash; &ldquo;Bad&iacute;a, Rub&eacute;n Adri&aacute;n c/ Mapfre A.R.T. s/ accidente&quot;(41193) p/ rec.ext.de insconstit-casaci&oacute;n&rdquo; - SUPREMA CORTE DE JUSTICIA DE MENDOZA - SALA SEGUNDA &ndash; 23/08/2017<br>
	</p>

    <p>En Mendoza, al 23 de agosto de 2017, reunida la Sala Segunda de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa N&deg; 13-01937781-9/1, caratulada: &ldquo;MAPFRE A.R.T. S.A. EN J&deg; N&deg; 41.193:&quot;BADIA, RUBEN ADRIAN C/ MAPFRE A.R.T. S.A. S/ ACCIDENTE&quot; P/ REC.EXT.DE INSCONSTIT-CASACI&Oacute;N&rdquo;.-</p>
    <p>De conformidad con lo establecido en los arts. 140 y 141 del C.P.C. y Acordada N&deg; 5845, qued&oacute; establecido el siguiente orden de votaci&oacute;n de la causa por parte de los Se&ntilde;ores Ministros del Tribunal: primero: DR. JOS&Eacute; V. VALERIO; segundo: DR. MARIO DANIEL ADARO; tercero: DR. OMAR ALEJANDRO PALERMO</p>
    <p>ANTECEDENTES:</p>
    <p>A fs. 23/29, Galeno A.R.T. S.A., por medio de su apoderado, Dr. Ra&uacute;l F. Montoya, interpuso recursos extraordinarios de inconstitucionalidad y casaci&oacute;n contra la sentencia glosada a fs. 359/366 de los autos con N&deg; 41.193, caratulados: &ldquo;Bad&iacute;a, Rub&eacute;n Adri&aacute;n c/ Mapfre Argentina A.R.T. p/ Accidente&rdquo;, originarios de la Excma. C&aacute;mara Segunda del Trabajo de la Primera Circunscripci&oacute;n Judicial.-</p>
    <p>A fs. 43 se admitieron formalmente los recursos y se orden&oacute; correr traslado a la contraria, quien respondi&oacute; mediante representante, Dra. Virginia Elena Mendoza, conforme rola a fs. 45/50.-</p>
    <p>A fs. 56/57 obra dictamen del Procurador General quien, por las razones que expuso, dictamin&oacute; por el rechazo del recurso de inconstitucionalidad, con petici&oacute;n de nueva vista a los fines de expedirse respecto del remedio casatorio.-</p>
    <p>A fs. 62 se llam&oacute; al Acuerdo para sentencia y a fs. 63 se dej&oacute; constancia del orden de estudio de la causa por parte de los Se&ntilde;ores Ministros del Tribunal.-</p>
    <p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
    <p>P R I M E R A: &iquest;Son procedentes los recursos interpuestos?</p>
    <p>S E G U N D A: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
    <p>T E R C E R A: Pronunciamiento sobre costas.-</p>
    <p>SOBRE LA PRIMERA CUESTION EL DR. JOS&Eacute; V. VALERIO, dijo:</p>
    <p>I. La sentencia de C&aacute;mara admiti&oacute; parcialmente la demanda incoada por el Sr. Bad&iacute;a, con fundamento en la incapacidad permanente, parcial y definitiva del 9% que le produjo el accidente de trabajo que protagonizara en fecha 21/12/08. En consecuencia, conden&oacute; a Mapfre A.R.T. S.A. a pagar al actor la suma de $73.780,00 a la fecha de dicha resoluci&oacute;n, con m&aacute;s intereses moratorios dispuestos en funci&oacute;n de la Resoluci&oacute;n 414/99 S.R.T., con costas a cargo de la demandada.-</p>
    <p>Para as&iacute; decir, el inferior argument&oacute;:</p>
    <p>1.Que la demandada reconoci&oacute; el siniestro y otorg&oacute; prestaciones m&eacute;dicas, concluyendo el procedimiento con alta sin incapacidad.-</p>
    <p>2.Que tal proceder deb&iacute;a ser modificado, toda vez que conforme prueba pericial m&eacute;dica rendida en la causa, el actor presentaba una discapacidad del 9 %, vinculada a &ldquo;&hellip;cervicalgia y secuelas del hueso ganchoso de la mano izquierda...&rdquo; (sic fs. 361)</p>
    <p>3.Que, a los fines del c&aacute;lculo de la reparaci&oacute;n dineraria (arg. art. 14.2.a. L.R.T.), declar&oacute; la inconstitucionalidad del art&iacute;culo 12 de la L.R.T. As&iacute;, argument&oacute; que &ldquo;consultados de la www.spt.org.ar&rdquo; los salarios correspondientes a un &ldquo;chofer de taxi&rdquo; (en abstracto) en el mes de mayo de 2015 y confrontados con los calculados por el perito contador para el a&ntilde;o 2008, la diferencia era notoria.-</p>
    <p>4. De tal forma, arrib&oacute; a una cuant&iacute;a de capital de $73.780,22, a la que adicion&oacute; intereses a tasa activa (Resoluci&oacute;n 414/99) desde la fecha establecida para el cumplimiento de la sentencia.-</p>
    <p>II. Contra dicha decisi&oacute;n, Galeno A.R.T. S.A. &ndash;en su car&aacute;cter de continuadora de la firma Mapfre A.R.T. S.A.-, interpone recursos de inconstitucionalidad y casaci&oacute;n.-</p>
    <p>1. Funda su queja de inconstitucionalidad en los incisos 1 y 2 del art&iacute;culo 150 del C.P.C.-</p>
    <p>a. Critica la declaraci&oacute;n de inconstitucionalidad del art&iacute;culo 12 de la ley 24.557, en tanto considera que el inferior viol&oacute; su derecho de propiedad. A&ntilde;ade que el a quo adopt&oacute; un salario de una p&aacute;gina web (www.spt.org.ar) cuyo origen no especific&oacute;, ni tampoco explicit&oacute; la f&oacute;rmula que utiliz&oacute; para arribar a $9.789,59, sin siquiera permitirle, mediante una vista, el control de tal base, impidi&eacute;ndole el ejercicio del derecho de defensa.-</p>
    <p>b. Argumenta que el sentenciante se apart&oacute; del precedente &ldquo;Berti&rdquo; de la Corte Federal (B1780.XLI, de fecha 23/03/2010), sin considerar el tope previsto por ley 24.241, el decreto 433/94 y la Res. Gral. DGI 4204/96 (monto m&aacute;ximo de las remuneraciones sujetas a aportes y contribuciones).-</p>
    <p>c. Agrega que tal proceder del sentenciante, viola su derecho de propiedad, en raz&oacute;n de que la aseguradora no cobr&oacute; al&iacute;cuotas del empleador afiliado por esos montos.-</p>
    <p>d. Denuncia que numerosas normas impiden la declaraci&oacute;n de invalidez del art&iacute;culo 12 de la L.R.T.: art&iacute;culo 23 de L.R.T. relativo a la cotizaci&oacute;n y art&iacute;culo 26 de la L.R.T. referente a las prestaciones a cargo de las aseguradoras; y que esa inconstitucionalidad atenta contra la naturaleza econ&oacute;mica y jur&iacute;dica del contrato de seguro.-</p>
    <p>e. Manifiesta que la sentencia carece de razonabilidad puesto que se aparta de la ley 24.557 en lo que respecta a la f&oacute;rmula y al tope establecido para calcular las prestaciones dinerarias.-</p>
    <p>f. Por &uacute;ltimo, refiere que el sentenciante incurri&oacute; en arbitrariedad por apartamiento notorio de la realidad econ&oacute;mica, y descalifica la resoluci&oacute;n como no derivada del derecho vigente en atenci&oacute;n a las circunstancias de la causa.-</p>
    <p>2. Acto seguido, subsume el recurso de casaci&oacute;n en el inciso 1&deg; del art&iacute;culo 159 del C.P.C., y expone los siguientes agravios:</p>
    <p>a. Err&oacute;nea aplicaci&oacute;n del art&iacute;culo 12 de la L.R.T.: sostiene que la determinaci&oacute;n del ingreso base mensual efectuada en la sentencia, seg&uacute;n el sitio inform&aacute;tico antedicho, no permite el control ni especifica si la suma se encuentra sujeta a cotizaci&oacute;n o no.-</p>
    <p>3. A todo evento, solicita revocaci&oacute;n de la resoluci&oacute;n cuestionada, efect&uacute;a reserva de caso federal y reclama imposici&oacute;n de costas.-</p>
    <p>III. Anticipo que, si mi voto es compartido por mis distinguidos colegas de Sala, el recurso de inconstitucionalidad prosperar&aacute; y el casatorio resultar&aacute; sobrese&iacute;do.-</p>
    <p>1. En efecto, el a quo ha declarado una inconstitucionalidad (la del art&iacute;culo 12 de la L.R.T.) sin que la actora acreditase un perjuicio real y concreto por la aplicaci&oacute;n de la norma (arg. art. 17 C.N.). A su vez, con tal actuar, el Tribunal impidi&oacute; el ejercicio del derecho de defensa a la accionada (en contra del art&iacute;culo 18 C.N.), por lo que la invalidez de la norma carece de fundamento f&aacute;ctico.-</p>
    <p>Es &uacute;til memorar que la declaraci&oacute;n de inconstitucionalidad, es la m&aacute;s delicada de las funciones susceptibles de encomendarse a un Tribunal de Justicia, configurando un acto de suma gravedad que debe ser considerado como &uacute;ltima ratio del orden jur&iacute;dico (Fallos: 260:153; 286:76; 288:325; 300:241 y 1087; 301:1062; 302:457 y 1149; 303:1708 y 324:920, entre otros).-</p>
    <p>Tal decidir, constituye un acto de gravedad institucional, configurativo del remedio extremo al cual el juzgador debe acudir s&oacute;lo cuando no tiene otra alternativa posible, por lo que s&oacute;lo debe ejercerse cuando la repugnancia con la cl&aacute;usula constitucional es manifiesta y la incompatibilidad inconciliable (LS 458-201). La norma atacada debe afectar gravemente los principios constitucionales, y por lo tanto el agravio debe aparecer de forma clara, ostensible, seria y notoria; en otras palabras, el afectado debe demostrar cabalmente la lesi&oacute;n constitucional sufrida (LS 455-167).-</p>
    <p>Lo expuesto se condice con el Art&iacute;culo 48 de la Constituci&oacute;n de Mendoza (&ldquo;Toda ley, decreto, ordenanza o disposici&oacute;n contrarios a las prescripciones de esta Constituci&oacute;n o que impongan al ejercicio de las libertades y derechos reconocidos en ella, otras restricciones que las que los mismos art&iacute;culos permiten, o priven a los habitantes de las garant&iacute;as que aseguran, ser&aacute;n inconstitucionales y no podr&aacute;n ser aplicados por los jueces...&rdquo;).-</p>
    <p>Sin embargo, en la presente causa, en concreto, no se verifican los extremos expuestos, por lo que la tacha de la norma en cuesti&oacute;n resulta improcedente.-</p>
    <p>2. En definitiva, y si mi voto es compartido por mis Colegas de Sala, el recurso de inconstitucionalidad prospera.-</p>
    <p>3. En atenci&oacute;n a tal resultado, el recurso de casaci&oacute;n se sobresee.-</p>
    <p>ASI VOTO.-</p>
    <p>Sobre la misma cuesti&oacute;n, el Dr. MARIO DANIEL ADARO adhiere por sus fundamentos al voto que antecede.-</p>
    <p>Sobre la misma cuesti&oacute;n, el Dr. OMAR ALEJANDRO PALERMO, en disidencia, dijo:</p>
    <p>1. Por diversos motivos no comparto la soluci&oacute;n propuesta en relaci&oacute;n al recurso de inconstitucionalidad planteado en autos, por lo que considero que el mismo debe rechazarse.-</p>
    <p>a. El recurrente alega que la sentencia, al declarar la inconstitucionalidad del art. 12 de la Ley de Riesgos del Trabajo (L.R.T.), result&oacute; violatoria de su derecho de propiedad.-</p>
    <p>b. La sentencia cuestionada considera que las remuneraciones calculadas al momento del accidente de trabajo (enero-diciembre de 2008) en comparaci&oacute;n al salario que percibe un trabajador con iguales tareas y antig&uuml;edad al momento del c&aacute;lculo indemnizatorio (mayo de 2015) demuestran un enorme desfasaje salarial del 500% que torna a la indemnizaci&oacute;n del trabajador da&ntilde;ado injustificadamente disminuida. Como consecuencia declar&oacute; la inconstitucionalidad del art. 12 de la L.R.T.-</p>
    <p>2. El caso encuentra relaci&oacute;n con lo resuelto por esta Sala, con distinta integraci&oacute;n, en la causa CUIJ 13-03815571-1, La Caja A.R.T. S.A. en J. N&deg; 22.968 &ldquo;Chaca, Juana Clementina c/ La Caja A.R.T. S.A p/ indem. Enfermedad-accid&rdquo; p/ Recurso Ext.de inconstitucionalidad-casaci&oacute;n&rdquo;, en el cual adher&iacute; al voto preopinante que consider&oacute; adecuada la declaraci&oacute;n de inconstitucionalidad del art. 12 L.R.T. y calcul&oacute; la prestaci&oacute;n dineraria tomando como ingreso baso la remuneraci&oacute;n actual del trabajador.-</p>
    <p>3. Considero, en coincidencia con lo expresado en dicho precedente, que &ldquo;&hellip;es preciso que el Tribunal elabore su respuesta en funci&oacute;n del tiempo en que se determina el monto del resarcimiento, toda vez que la reclamaci&oacute;n se halla pendiente de satisfacci&oacute;n y, en alguna medida ello obedece a la necesidad defensiva de la aseguradora, que bien pudo resolver el pago en oportunidad de verificar conforme los procedimientos establecidos por la Ley de Riesgos del Trabajo el estado de salud de la operaria. Esto es, ser&aacute; o no tolerable el monto resultante de la aplicaci&oacute;n de la norma en un momento determinado que no puede ser otro que el momento de la sentencia que declara el derecho puesto en debate conforme los t&eacute;rminos de la litiscontestatio. Frente a una din&aacute;mica econ&oacute;mica que se caracteriza por la p&eacute;rdida de poder adquisitivo de la unidad monetaria, es obvio que lo que pudo resultar tolerable ante situaciones de realidad de un pasado medianamente pr&oacute;ximo hoy, al momento en que se dicta sentencia, aparece como intolerable en t&eacute;rminos de comparaci&oacute;n entre el da&ntilde;o y el resarcimiento resultante.&rdquo;</p>
    <p>4. Asimismo y en relaci&oacute;n al agravio espec&iacute;fico de la recurrente en el que plantea a la violaci&oacute;n del derecho de propiedad y afectaci&oacute;n del equilibrio econ&oacute;mico del contrato se expres&oacute; que: &ldquo;&hellip;el modo de determinar el quantum de la obligaci&oacute;n no pone en crisis la relaci&oacute;n entre la cotizaci&oacute;n legal que el empleador paga a la administradora conforme el r&eacute;gimen protectorio de que se trata y el monto del resarcimiento, toda vez que los c&aacute;lculos de una y otro se tornan relativos y pierden su significatividad estad&iacute;stica a la luz de la variaci&oacute;n econ&oacute;mica por el transcurso del tiempo, que justamente transcurre en raz&oacute;n de la abstenci&oacute;n de pago provocada por el proceso judicial que la administradora primero exige promover para la elucidaci&oacute;n del derecho de la trabajadora y luego propone en los t&eacute;rminos de su defensa.&rdquo;</p>
    <p>a. En relaci&oacute;n a esto &uacute;ltimo advierto que el recurrente hace transcurrir todo su planteo poniendo el foco en el cambio de las variables econ&oacute;micas del contrato, lo que afectar&iacute;a su derecho de propiedad. Sin embargo, no repara en el argumento principal de la sentencia cuestionada, la que sostuvo que de la simple comparaci&oacute;n de los montos establecidos es f&aacute;cil advertir c&oacute;mo el salario del actor ha sufrido un incremento de casi un 500%, quedando totalmente desactualizado el IBM, lo que nos lleva a sostener la inconstitucionalidad dela art. 12 de la L.R.T.-</p>
    <p>b. Es decir, deja en pie el argumento principal de la sentencia, limit&aacute;ndose a alegar, de manera reiterada, la imposibilidad de previsi&oacute;n de los costos para el sistema. Al respecto esta Corte ha dicho invariablemente que: &ldquo;el escrito recursivo debe contener una cr&iacute;tica seria, razonada y prolija de la sentencia impugnada. Ello es as&iacute; toda vez que el escrito de interposici&oacute;n del recurso extraordinario, tiene an&aacute;logas exigencias que las requeridas para la expresi&oacute;n de agravios en la segunda instancia, particularmente acentuadas incluso, en raz&oacute;n de la naturaleza excepcional de la v&iacute;a. Por lo tanto, la ausencia de impugnaci&oacute;n de las conclusiones principales del acto sentencial o de sus fundamentos aut&oacute;nomos con eficacia decisoria, obsta a la procedencia de la v&iacute;a excepcional&rdquo;. (LS 518-031, entre muchos otros)</p>
    <p>5. En conclusi&oacute;n, advierto que en el caso se ha evidenciado que la aplicaci&oacute;n del modo de determinaci&oacute;n del valor del ingreso base para el c&aacute;lculo indemnizatorio del art. 12 de la L.R.T. resulta perjudicial para el actor, por lo que no resulta arbitrario desactivar dicha norma y tomar pautas reales para determinar una indemnizaci&oacute;n leg&iacute;tima que cumpla con su funci&oacute;n resarcitoria.-</p>
    <p>6. Por &uacute;ltimo, advierto que la soluci&oacute;n que propongo coincide con el precepto del art. 14 bis de la Constituci&oacute;n Nacional en cuanto dicha norma ha determinado como criterio la movilidad del salario, por lo que deben desestimarse los c&aacute;lculos que se opongan a esa garant&iacute;a, tal como se afirm&oacute; en el precedente citado.-</p>
    <p>7. Por todo lo expuesto considero que corresponde rechazar el recurso de inconstitucionalidad planteado por la demandada a fs. 23/29.-</p>
    <p>AS&Iacute; VOTO.-</p>
    <p>SOBRE LA SEGUNDA CUESTION EL DR. JOS&Eacute; V. VALERIO, dijo:</p>
    <p>IV. Atento al resultado arribado en la Primera Cuesti&oacute;n, y lo dispuesto por el art. 154 del C.P.C., corresponde revocar parcialmente la sentencia pronunciada a fs. 359/366 de los autos con N&deg; 41.193, caratulados: &ldquo;Bad&iacute;a, Rub&eacute;n Adri&aacute;n c/ Mapfre Argentina A.R.T. p/ Accidente&rdquo;, originarios de la Excma. C&aacute;mara Segunda del Trabajo de la Primera Circunscripci&oacute;n Judicial.-</p>
    <p>En tal cometido, procedo a fallar el litigio en forma definitiva, de modo tal de evitar el reenv&iacute;o, con todos los inconvenientes y dilaciones que el mismo conlleva (conf. nota del codificador al art&iacute;culo 162 C.P.C. y &ldquo;Vizcaya&rdquo;, LS 379-113).-</p>
    <p>1. En consecuencia, la reparaci&oacute;n seg&uacute;n el IBM de $1.465,22, alcanza la suma de condena por capital hist&oacute;rico de $11.042,77, de conformidad con el decreto 1278/00 (vigente al tiempo del siniestro que dio lugar a la presente causa).-</p>
    <p>2. De esta forma, la demanda prospera por la suma de pesos once mil cuarenta y dos con 77/100 ($11.042,77), con m&aacute;s los intereses moratorios determinados en la instancia de grado.-</p>
    <p>ASI VOTO.-</p>
    <p>Sobre la misma cuesti&oacute;n, los Dres. MARIO DANIEL ADARO y OMAR ALEJANDRO PALERMO, adhieren al voto que antecede.-</p>
    <p>SOBRE LA TERCERA CUESTION EL DR. JOS&Eacute; V. VALERIO, dijo:</p>
    <p>V. Atento el resultado a que se arriba en la Primera Cuesti&oacute;n, corresponde imponer las costas del recurso de inconstitucionalidad a la recurrida, vencida; y las correspondientes al recurso de casaci&oacute;n, a la recurrente (arts. 36 ap. I y 148 del C.P.C.).-</p>
    <p>ASI VOTO.-</p>
    <p>Sobre la misma cuesti&oacute;n, los Dres. MARIO DANIEL ADARO y OMAR ALEJANDRO PALERMO, adhieren al voto que antecede.-</p>
    <p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
    <p>S E N T E N C I A:</p>
    <p>Mendoza, 23 de agosto de 2017.-</p>
    <p>Y VISTOS:</p>
    <p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Segunda de la Excma. Suprema Corte de Justicia fallando en definitiva,</p>
    <p>R E S U E L V E:</p>
    <p>1) Hacer lugar al recurso de inconstitucionalidad interpuesto a fs. 23/29 por Galeno A.R.T. S.A. contra la sentencia agregada a fs. 359/366 de los autos con N&deg; 41.193, caratulados: &ldquo;Bad&iacute;a, Rub&eacute;n Adri&aacute;n c/ Mapfre Argentina A.R.T. S.A. p/ Accidente&rdquo;, originarios de la Excma. C&aacute;mara Segunda del Trabajo de la Primera Circunscripci&oacute;n Judicial. En consecuencia, la parte dispositiva se sustituye parcialmente, del siguiente modo: &ldquo;II. Desestimar el planteo de inconstitucionalidad del art&iacute;culo 12 L.R.T. III) Hacer lugar a la demanda y condenar a la firma accionada Mapfre Argentina A.R.T. S.A. (hoy Galeno A.R.T. S.A.) a pagar al Sr. Bad&iacute;a, Rub&eacute;n Adri&aacute;n, en el plazo de CINCO D&Iacute;AS de quedar firme este decisorio, la suma de pesos once mil cuarenta y dos con 77/100 ($11.042,77), en concepto de capital (prestaci&oacute;n dineraria, art. 14.2.a de la LRT) con m&aacute;s intereses legales hasta su efectivo pago (Resoluci&oacute;n 414/99); con COSTAS a cargo de la accionada. IV) DIFERIR la regulaci&oacute;n de los honorarios profesionales y la determinaci&oacute;n de los gastos caus&iacute;dicos&hellip;&rdquo;</p>
    <p>2) Imponer las costas del recurso de inconstitucionalidad a la recurrida vencida (arts. 36.I y 148 del C.P.C.).-</p>
    <p>3) Sobreseer el tratamiento del recurso de casaci&oacute;n, con costas al recurrente (arts. 36.I y 148 del C.P.C.).-</p>
    <p>4) Diferir la regulaci&oacute;n de los honorarios profesionales para su oportunidad.</p>
    <p>5) L&iacute;brese cheque a favor de Galeno A.R.T. S.A. por la suma de $1.020 (pesos un mil veinte) con imputaci&oacute;n a la boleta obrante a fs. 33.-</p>
    <p>6) Dar a la suma de $1.020 (pesos un mil veinte), depositada a fs. 33, el destino previsto por el art. 47 inc. IV del C.P.C.-</p>
    <p>NOTIF&Iacute;QUESE. OFICIESE.-</p>
    <p>Fdo.: DR. MARIO DANIEL ADARO<br>
      Ministro</p>
    <p>DR. OMAR ALEJANDRO PALERMO<br>
      Ministro</p>
    <p>DR. JOS&Eacute; V. VALERIO<br>
      Ministro<br>
    </p>
    <p></p>
    <p>&nbsp; </p>
</div><!--fallo-->
    

</div><!--contenedor-->
</body>
</html>
