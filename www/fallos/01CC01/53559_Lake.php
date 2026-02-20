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
<title>LAKE</title>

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
	<div class="expediente">LAKE FUENZALIDA C/ CARBALLO CLAUDIA S/ RESCISI&Oacute;N DE CONTRATO</div>
	<div class="fecha">05/07/2018</div>
	<div class="tribunal">PRIMERA C&Aacute;MARA DE APELACIONES EN LO CIVIL </div>
		
	<div id="ediOrigen">
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-112819-AR | MJJ112819 | MJJ112819 </span></p>
			<p class="azul">MORA - RESCISI&Oacute;N DEL CONTRATO - COMPRAVENTA INMOBILIARIA - ESCRITURACI&Oacute;N - PRECIO</p>
			<p>Procedencia de la rescisi&oacute;n del contrato de compraventa inmobiliaria, atento la mora de la demandada producida por el vencimiento de las cuotas adeudadas.</p>
			
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Corresponde confirmar la sentencia que hizo lugar a la demanda de rescisi&oacute;n del contrato de compraventa inmobiliaria, atento la mora de la demandada producida por el vencimiento de las cuotas adeudadas, situaci&oacute;n que no se ve modificada por la falta de entrega de la documentaci&oacute;n necesaria para proceder a realizar la escritura traslativa al notario designado en el contrato por parte de la actora. <br></p>
			</div>
	  </div>
		
				
	</div><!--ediOrigen-->		
</div><!-- datos -->
		
<div id="texto" class="datos"><p>En la Ciudad de Mendoza, a cinco d&iacute;as del mes de julio de dos mil dieciocho, reunidas en la Sala de Acuerdo las Juezas de C&aacute;mara Silvina Miquel y Marina Isuani, no as&iacute; la Jueza Alejandra Orbelli, por encontrarse en uso de licencia, trajeron a deliberar para resolver en definitiva los autos N&ordm; 88.529/53.559, caratulados: "LAKE, FUENZALIDA C/ CARBALLO, CLAUDIA P/ RESCISI&Oacute;N DE CONTRATO", originarios del D&eacute;cimo Quinto Juzgado Civil de la Primera Circunscripci&oacute;n Judicial de Mendoza, venidos a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto por la demandada a fs. 298, contra la sentencia de fs. 291/96.</p>
<p>Practicado el sorteo de ley, queda establecido el siguiente orden de estudio: Miquel, Isuani, Orbelli. </p>
<p>En cumplimiento de lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 141 del C.P.C., se plantean las siguientes cuestiones a resolver. </p>
<p>Primera cuesti&oacute;n: &iquest;Es justa la sentencia apelada? </p>
<p>En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde? </p>
<p>Segunda cuesti&oacute;n: costas. </p>
<p>Sobre la primera cuesti&oacute;n propuesta la Sra. Jueza de C&aacute;mara Silvina Miquel dijo: </p>
<p>I.- En primera instancia se admiti&oacute; la demanda incoada por Carlos Ram&oacute;n Lake Fuenzalida contra Claudia Susana Carballo. En consecuencia, se dispuso lo siguiente: 1) Resolver el contrato de compraventa celebrado entre las partes el 10/06/2.009, debiendo la demandada restituir al actor la posesi&oacute;n del inmueble; 2) Declarar compensada la obligaci&oacute;n del actor de restituir el precio recibido, con la indemnizaci&oacute;n a cargo de la demandada derivada de la privaci&oacute;n de uso del inmueble. Determinar que el actor debe devolver a la demandada las sumas recibidas a cuenta del precio pactado ($ 110.850), sin intereses, por no haber dado lugar a la resoluci&oacute;n; 3) Rechazar la reconvenci&oacute;n por escrituraci&oacute;n, planteada por la demandada y 4) Imponer costas y regular honorarios. </p>
<p>Para resolver de tal modo la se&ntilde;ora Jueza de grado sopes&oacute; que la litis qued&oacute; determinada por la pretensi&oacute;n promovida por el Sr. Carlos R.Lake Fuenzalida, a fin de obtener la resoluci&oacute;n del contrato de compraventa celebrado con la demandada en fecha 10/06/2009 y la condena pretendida de modo accesorio, consistente en abonar una suma pecuniaria en concepto de valor locativo del inmueble y cl&aacute;usula penal, ofreciendo la compensaci&oacute;n con los importes recibidos a cuenta del precio pactado. En contraposici&oacute;n, contempl&oacute; que la accionada reconvino por escrituraci&oacute;n, aduciendo el incumplimiento del actor y el pago del 52 % del precio pactado. </p>
<p>Adem&aacute;s, tuvo en cuenta que en el contrato de compraventa de fs. 61/62, se expresa: </p>
<p>a) El 10/06/2.009 el Sr. Luciano Pomilio, en representaci&oacute;n del Sr. Carlos Lake Fuenzalida, vendi&oacute; a la Sra. Claudia S. Carballo el inmueble all&iacute; identificado; b) El precio pactado por la operaci&oacute;n fue de $ 193.000, pagaderos de la siguiente manera: $ 70.000 al momento de la firma, sirviendo el boleto de suficiente recibo; $ 30.000 en dinero en efectivo el 17/06/2009, y el saldo en 60 cuotas iguales, mensuales y consecutivas de $ 1.550, venciendo la primera el 10/07/2009; c) En la cl&aacute;usula 7&deg; se pacta que la escritura traslativa de dominio ser&iacute;a firmada "una vez finalizada la sucesi&oacute;n de la se&ntilde;ora Mar&iacute;a Ver&oacute;nica Lake Fuenzalida", comprometi&eacute;ndose la parte vendedora a entregar toda la documentaci&oacute;n pertinente para confeccionar la misma. </p>
<p>Advirti&oacute; que el accionante reconoci&oacute; en el juicio haber recibido el pago de los $ 30.000 y siete cuotas de las 60 pactadas, y asever&oacute; que dicho extremo fue confirmado por la confesional de la demandada a fs. 210 (1&deg; pregunta) y por la intimaci&oacute;n por la cual se le reclam&oacute; a la compradora el pago de documentos adeudados desde el 10/02/2010 (mediante carta documento agregada de fs. 68). Adujo la sentenciadora que, de esta manera, qued&oacute; probado el incumplimiento de la Sra.Carballo de las obligaciones asumidas. </p>
<p>Argument&oacute; que el contrato no estipula un plazo cierto para la firma de la escritura, ni para el cumplimiento de las obligaciones asumidas por el vendedor (la entrega al notario designado, de la documentaci&oacute;n requerida a esos efectos). Juzg&oacute; que, por tal motivo, no se configur&oacute; ning&uacute;n supuesto previsto en el contrato que habilitara a la demandada a suspender los pagos, incurriendo en mora por el vencimiento de las cuotas adeudadas. Acot&oacute; que, esta circunstancia, determina el rechazo de la reconvenci&oacute;n planteada. Por otra parte, consider&oacute; que la actora acredit&oacute; el cumplimiento propio de sus obligaciones, es decir, la reuni&oacute;n de la documentaci&oacute;n necesaria para escriturar, haciendo saber dicha circunstancia a la compradora, y qued&oacute; as&iacute; habilitada para ejercer la opci&oacute;n resolutoria deducida. </p>
<p>Ponder&oacute; adem&aacute;s que el expediente sucesorio de la titular del inmueble acompa&ntilde;ado a fs. 105/140 confirma que el Sr. Carlos Lake Fuenzalida fue declarado heredero universal de la causante y que le fue otorgada la posesi&oacute;n efectiva del inmueble vendido; la &uacute;ltima actuaci&oacute;n obrante en dicho proceso data de Octubre de 2009 y, por tanto, es anterior a la intimaci&oacute;n fehaciente a escriturar cursada por el Sr. Pomilio a la demandada, en fecha 03/09/2010 (fs. 70), la cual fue efectivamente recibida por la destinataria, seg&uacute;n el acuse de recibo de fs. 69. </p>
<p>Desestim&oacute; el planteo de falta de legitimaci&oacute;n del Sr. Pomilio para cursar dicha intimaci&oacute;n, invocada por la demandada para justificar su reticencia y falta de respuesta, porque, explic&oacute;, el contenido de la ep&iacute;stola refiere al contrato de compraventa concertado entre las partes, y fue remitida por quien intervino en el mismo, con el objeto de compeler a la accionada a cumplir con la obligaci&oacute;n asumida. </p>
<p>Se&ntilde;al&oacute; que se desprende del acta de constataci&oacute;n extraprotocolar labrada por la Escribana De Nadai (fs. 65/66) que el apoderado del vendedor concurri&oacute; al domicilio de la compradora a los fines de arribar a un arreglo extrajudicial y que luego de un di&aacute;logo cordial entre las partes, la Sra.Carballo manifest&oacute; que lo pensar&iacute;a y que luego dar&iacute;a una respuesta. Merit&oacute; que la notaria mencionada, al prestar declaraci&oacute;n testimonial en autos, expuso que, al momento de labrar el acta en cuesti&oacute;n, contaba con toda la documentaci&oacute;n necesaria para escriturar por tracto abreviado, y que, cuando se estaba retirando del domicilio, la demandada le manifest&oacute; que no ten&iacute;a dinero para la operaci&oacute;n. La magistrada calific&oacute; la intervenci&oacute;n de esta profesional como trascendente, por la importancia de las gestiones del escribano, para superar los obst&aacute;culos que puedan suscitarse en el &iacute;ter escriturario. </p>
<p>Remarc&oacute; que, seg&uacute;n las constancias de fs. 68 y 73, la demandada fue intimada en forma fehaciente en dos oportunidades (28/10/2010 y 29/03/2012) a abonar las sumas adeudadas en virtud de la cl&aacute;usula segunda del contrato, con m&aacute;s los intereses moratorios y cl&aacute;usula penal pactada, y no dio respuesta a las misivas cursadas, reforz&aacute;ndose as&iacute; la convicci&oacute;n sobre la inexcusabilidad de su incumplimiento. Dej&oacute; en claro que, el informe del Escribano Jorge Lombardi a fs.219- manifestando que luego de la fecha de celebraci&oacute;n del contrato de compraventa las partes no le acercaron ninguna documentaci&oacute;n para la confecci&oacute;n de la escritura- no afecta la valoraci&oacute;n referida precedentemente, desde que el actor bien pudo con la documentaci&oacute;n requerida y no hab&eacute;rsela entregado al Escribano hasta tanto concurriera la demandada, o pudo cambiarse de notario a tales efectos, como sucedi&oacute; en el caso. </p>
<p>Esgrimi&oacute; -como conclusi&oacute;n- que la actora cumpli&oacute; con las obligaciones que se encontraban a su cargo, es decir, reuni&oacute; la documentaci&oacute;n necesaria para formalizar la escritura, sin que hubiera existido un plazo predispuesto para ello, y emplaz&oacute; a la demandada a concurrir a la escriban&iacute;a a esos efectos, mientras que la demandada, en cambio, confirm&oacute; el propio incumplimiento, al reconocer la suspensi&oacute;n de los pagos comprometidos por razones inexcusables, con gravedad suficiente para declarar resuelto el contrato. </p>
<p>Juzg&oacute; procedente el reclamo adicional formulado por el actor, reclamando que se condene a la demandada a abonar la suma de $ 57.600, que surge de multiplicar el valor locativo del inmueble, desde la firma del boleto hasta la de interposici&oacute;n de la demanda, a lo cual deber&aacute;n adicionarse los alquileres que genere el inmueble durante la tramitaci&oacute;n del proceso, y hasta la definitiva restituci&oacute;n a su propietario. Fund&oacute; dicha decisi&oacute;n en que, la privaci&oacute;n del uso del bien se verifica como un da&ntilde;o cierto, con causa en la retenci&oacute;n sobreviniente a la mora en el cumplimiento de las obligaciones de la deudora, fij&aacute;ndose su importe en forma prudencial (art. 90 inc.7&deg; del C.P.C.). </p>
<p>Explic&oacute; que, la suma ya entregada por la compradora a cuenta del precio pactado, es aceptable para resarcir el da&ntilde;o invocado, consider&aacute;ndose compensada la obligaci&oacute;n del actor de restituir el precio recibido, con la indemnizaci&oacute;n que se reconoce a cargo de la demandada, derivada de la privaci&oacute;n de uso del inmueble. </p>
<p>Finalmente, desestim&oacute; el pedido de condenar a la demandada a abonar la penalidad establecida en la cl&aacute;usula 7&deg; del boleto de compraventa, por cuanto -dijo- , la misma fue establecida &uacute;nicamente para los supuestos en que se pretende el cumplimiento de contrato y no su resoluci&oacute;n, como es el caso. </p>
<p>II.- A fs. 312/315 la apelante expresa agravios, solicitando que se revoque la sentencia dictada en primera instancia. </p>
<p>Se queja porque, al resolver, la sentenciadora no tuvo en cuenta los documentos que aport&oacute; el actor a fs. 6/60, de fecha 12/07/2.009, de los cuales surge que la Sra. Carballo abon&oacute; la totalidad de la suma adeudada, y en los cuales el accionante agrega "en concepto de pago de cuota (cl&aacute;usula segunda, punto n&deg; 3 del boleto de compra venta celebrado entre partes el 10/06/2.010)". Asevera que esta situaci&oacute;n derriba lo enunciado en la sentencia, acerca de que se reclama el pago de documentos adeudados desde el 10/02/2010 y prueba el incumplimiento de la Sra. Carbalo de las obligaciones asumidas. </p>
<p>Aduce que la presente no es la v&iacute;a correcta para reclamar el pago de documentos, ni resol-ver el contrato que, reitera, fue cumplido el 12/07/09. Plantea que el actor pose&iacute;a un medio efectivo de cobro, ejecutando los pagar&eacute;s, el cual no hizo efectivo y, en cambio, lo pretendi&oacute; por la v&iacute;a de la resoluci&oacute;n contractual. Entiende que esto no fue evaluado correctamente en el fallo apelado, puesto que el art. 1204 del C. Civ.debe ser aplicado con criterio restrictivo, cuando existieran otras opciones para que el acreedor hiciera valer sus derechos, m&aacute;s teniendo en cuenta que se trata de un derecho a la vivienda, tutelado especialmente por la C.N. </p>
<p>Niega que en autos se haya producido la mora de la demandada con relaci&oacute;n al boleto de compraventa en orden al pago, mediante pagar&eacute;s, de la totalidad de la suma reclamada. Cuestiona los t&eacute;rminos de la sentencia relativos a que la actora acredit&oacute; el cumplimiento propio de sus obligaciones -reuni&oacute;n de documentaci&oacute;n necesaria para escriturar- , que la interven-ci&oacute;n de la escribana De Nadai fue trascendente y que las conclusiones del fallo no se ven afectadas por el informe del escribano Lombardi. Manifiesta que en ning&uacute;n momento se pact&oacute; nada en relaci&oacute;n a la Escribana de Nadai, sino que toda la documentaci&oacute;n acompa&ntilde;ada a la causa deber&iacute;a haberse remitido en su oportunidad al Escribano Lombardi y no se hizo. Remarca lo que surge de la cl&aacute;usula 6 &deg; del Contrato de Compraventa (fs. 86 vta.), que menciona expresamente: ". la parte vendedora se compromete a entregar toda la documentaci&oacute;n pertinente para confeccionar la misma . es la encargada de confeccionar y entregar el plano de mensura, en la Escriban&iacute;a del Notario J. H. Lombardi (Reg. n&deg; 248 de Capital) a su cargo, so-portando los gastos y honorarios conforme la ley" Pone en relieve que el Escribano Lombardi, en la informativa de fs.219, manifest&oacute; que luego de la celebraci&oacute;n del instrumento las partes "no le acercaron documentaci&oacute;n alguna para la confecci&oacute;n de la escritura traslativa de dominio"; dice que ello demuestra el incumplimiento de la actora y remarca que la documentaci&oacute;n en ning&uacute;n momento se le entreg&oacute; a la demandada, sino que, simplemente se le comunic&oacute; que estaba en otra Escriban&iacute;a, que no era la pactada. </p>
<p>Reprocha el p&aacute;rrafo de la sentencia seg&uacute;n el cual el actor ".pudo contar con la documentaci&oacute;n requerida, y no hab&eacute;rsela entregado al Escribano hasta tanto concurriera la demandada.". Alega que esta situaci&oacute;n no se encuentra pactada en el contrato y que resulta desmesurado privar de la propiedad a quien la abon&oacute;, por el hecho de no haber concurrido al Escribano, cuando reci&eacute;n ten&iacute;a que hacerlo cuando le aportara la documentaci&oacute;n el vendedor. Agrega que no se explica por qu&eacute; el actor, si pose&iacute;a toda la documentaci&oacute;n, no la aport&oacute; al escribano designado. Denuncia que el Tribunal crea una obligaci&oacute;n al demandado, no contemplada en los usos y costumbres de la compraventa, en el contrato, ni en la legislaci&oacute;n. </p>
<p>Cuestiona la valoraci&oacute;n del expediente sucesorio de la titular del inmueble, y la intimaci&oacute;n a escriturar de fecha 03/09/2010. Refiere que, al momento de interponerse la demanda, esa prueba no se encontraba en la causa, en manos de la demandada, ni del el escribano se&ntilde;alado en el contrato, sino que se incorpor&oacute; al proceso el 09/04/2013, al contestar la actora la reconversi&oacute;n, con una certificaci&oacute;n de la Escribana De Nadai del d&iacute;a 04/04/2013, tomando contacto su parte con la misma, a cuatro a&ntilde;os del contrato, y seis meses de incoada la presente acci&oacute;n. Interpreta que esta situaci&oacute;n impide que pueda considerarse que la actora haya cumplido con las obligaciones que se encontraban a su cargo.Recalca que, el demandante reci&eacute;n acompa&ntilde;&oacute; la documentaci&oacute;n seis meses despu&eacute;s de promover la demanda (incumpliendo su obligaci&oacute;n de llevarla a la Escriban&iacute;a del Notario Lombardi), lo cual -insiste- inhabilita la procedencia de la resoluci&oacute;n contractual. </p>
<p>Se&ntilde;ala que en el acta de fs. 66 la actora s&oacute;lo manifiest&oacute; haber reunido la documentaci&oacute;n y haber tomado la decisi&oacute;n del reclamo, sin constancia fehaciente alguna; aduna que la Escribana actuante expres&oacute; que se entabl&oacute; un dialogo cordial entre las partes, sin m&aacute;s especificaciones. Cuestiona que, cuando la sentencia afirma que "La declaraci&oacute;n testimonial prestada por la notaria De Nadai confirma que al momento de labrar el acta. contaba con toda la documentaci&oacute;n necesaria para escritura por tracto abreviado.", omite decir si se le inform&oacute; a la demandada respecto de dicha documentaci&oacute;n, se le dej&oacute; copia, o se le explic&oacute; algo con relaci&oacute;n al tema. Recalca que el actor concurri&oacute; sin aviso previo, junto a un Abogado y una Escribana ajena al contrato al domicilio de la demandada, quien nada pod&iacute;a hacer ni expresar frente a ellos, sorprendi&eacute;ndola, y luego denominando dicho acto "un dialogo cordial"; aduce que, pese a todo esto, la sentencia menciona que esas fueron gestiones de cumplimiento de contrato, cuando pudieron ser meras gestiones extrajudiciales, que no tienen que ver con la demanda. Agrega que el actor no inform&oacute; nunca el fallecimiento del vendedor, denunciado por su parte como hecho nuevo. </p>
<p>Por otra parte, afirma que la sentencia, al resolver sobre la compensaci&oacute;n de la obligaci&oacute;n del actor de restituir el precio recibido, conden&oacute; al pago del doble de lo solicitado ($ 57.600), sin motivo. </p>
<p>III.- A fs. 318/320 la actora contesta la expresi&oacute;n de agravios, solicitando el rechazo de la apelaci&oacute;n interpuesta por las razones que expone y a las que remito en m&eacute;rito a la brevedad. </p>
<p>IV.- La soluci&oacute;n. </p>
<p>IV. a.Reconozco que los embates que formula el apelante al decisorio de grado, en cuanto en el mismo se acoge la resoluci&oacute;n contractual y se rechaza la reconvenci&oacute;n deducida por la demandada, apenas cumplen los recaudos exigidos por la ley para ser considerados, t&eacute;cnicamente, agravios (art. 137 CPC y CPCCT). Aun as&iacute;, y fiel al criterio amplio que acostumbra adoptar en casos del estilo este Cuerpo, evitar&eacute; propiciar la declaraci&oacute;n de deserci&oacute;n e ingresar&eacute; en el an&aacute;lisis de la queja, anticipando que, en lo pertinente, la resoluci&oacute;n en crisis es justa y merece ser mantenida. </p>
<p>La se&ntilde;ora jueza de grado encuadr&oacute; jur&iacute;dicamente los hechos en debate con solvencia y rigor l&oacute;gico impecables. Eso me exime de profundizar en una argumentaci&oacute;n te&oacute;rica que parece, a todas luces, innecesaria. S&oacute;lo dir&eacute; que, tal como lo hizo la magistrada que previno, considero reunidos en la especie todos los presupuestos para que opere la resoluci&oacute;n por autoridad del acreedor, en los t&eacute;rminos del art&iacute;culo 1204 del C&oacute;digo Civil (MIQUEL, Juan Luis, Resoluci&oacute;n de los contratos por incumplimiento, Depalma, Buenos Aires, 1979, p&aacute;ginas 97 y ss. Art&iacute;culo 7 CCCN). </p>
<p>Los argumentos de la apelante no derriban ni tan siquiera enervan este aserto. En particular, no lo hace la afirmaci&oacute;n relativa a que la compradora cancel&oacute;, mediante documentos, el saldo de precio adeudado. En tal sentido, por un lado sostengo que, la existencia de un saldo impago, por el monto que denunci&oacute; la actora al demandar, es una realidad que la propia compradora admiti&oacute; al contestar demanda y al absolver posiciones en esta causa. Por otro lado, lleva raz&oacute;n la apelada cuando pone en relieve los errores conceptuales que tiene la pieza recursiva, que inexplicablemente confunde la naturaleza de los documentos que la accionada en su momento entreg&oacute;, en garant&iacute;a del saldo de precio.Tambi&eacute;n confunde la quejosa el objeto mismo de la demanda que dio inicio al pleito, ya que es indudable que la vendedora no persigue en estos obrados obtener ning&uacute;n pago, sino extinguir un v&iacute;nculo contractual por el incumplimiento en que incurri&oacute; quien deb&iacute;a pagar un saldo de precio que permanece impago, pese a haber sido intimada fehacientemente la deudora a cancelarlo. Cerrando estos primeros argumentos se&ntilde;alo que, si la actora pudo o no haber ejecutado los pagar&eacute;s que libr&oacute; la demandada para garantizar el precio adeudado eso es una cuesti&oacute;n que ning&uacute;n inter&eacute;s reviste en autos, dado que aqu&iacute; lo &uacute;nico relevante es que la acreedora diligente prob&oacute; el incumplimiento que imput&oacute; a su contraparte para motorizar el mecanismo resolutorio y dej&oacute; con ello habilitada la procedencia del mecanismo resolutorio previsto por el c&oacute;digo de fondo. </p>
<p>Correlacionado con lo anterior cobra fuerza la afirmaci&oacute;n de la sentenciadora que controvierte, en segundo lugar, la recurrente. Me refiero a aquella que reza que no mediaba en autos ninguna raz&oacute;n que justificara la suspensi&oacute;n de los pagos por parte de la compradora. Ninguno de los argumentos de la quejosa derriba este aserto que es, por otra parte, por m&iacute; compartido. </p>
<p>En cuanto al cumplimiento por la actora de las obligaciones a su cargo, corroboro que esa parte justific&oacute; debidamente que curs&oacute; a la accionada los emplazamientos de los que hizo m&eacute;rito la jueza de grado y lo hizo porque efectivamente contaba con toda la documentaci&oacute;n necesaria para otorgar la escritura traslativa del dominio que hab&iacute;a comprometido en venta.En nada modifica lo que en tal sentido resulta de la prueba incorporada el hecho que no se le haya entregado esa documentaci&oacute;n al Escribano Lombardi y se haya manejado la cuesti&oacute;n con otra notaria que respald&oacute;, en estos obrados, los dichos de la apelada. </p>
<p>Por otro lado y en abono, recalco que los comportamientos posteriores de las partes son corroborantes de la interpretaci&oacute;n que ellas mismas han dado a las cl&aacute;usulas contractuales y, tambi&eacute;n, de cualquier modificaci&oacute;n que, de com&uacute;n acuerdo, pudieran ellas haber llevado a cabo con respecto al negocio originario. Va de suyo que, conforme constancias de la causa, es posible interpretar que la conducta de la compradora, manifestada en la oportunidad en que la Escribana De Nadai labr&oacute; el acta extraprotocolar de fojas 65/66, indica que, la falta de entrega de la documentaci&oacute;n al notario oportunamente designado, no fue para ella una cuesti&oacute;n definitoria, ni tan siquiera importante; prueba de ello es que esa parte no repeli&oacute;, por tales razones, el requerimiento que le efectu&oacute; la vendedora. En particular, no medi&oacute; en ese momento manifestaci&oacute;n alguna de la compradora que diera a entender que rechazaba la intervenci&oacute;n de otro notario; su comportamiento, particularmente, da a entender todo lo contrario (art. 1198 C.C.). </p>
<p>Como derivaci&oacute;n de lo hasta aqu&iacute; expuesto no me queda sino por manifestar que comparto a pleno lo que expuso la juzgadora de la instancia anterior en el sentido que es precisamente la mora de la demandada, producida por el vencimiento de las cuotas adeudadas, la situaci&oacute;n que sella la suerte favorable de la demanda y el resultado adverso que mereci&oacute; la reconvenci&oacute;n que esa parte plante&oacute;. Por si fuera aun necesario agrego que la falta de entrega de la documentaci&oacute;n necesaria para proceder a realizar la escritura traslativa al notario designado en el contrato, no modifica ese aserto.Es que, en primer lugar, est&aacute; probado que esa documentaci&oacute;n existe; en segundo lugar, tambi&eacute;n lo est&aacute; que esa omisi&oacute;n atribuible al vendedor- que pudo, por cierto, obedecer a distintas razones- es en el marco dado leg&iacute;tima, ya que ning&uacute;n plazo se fij&oacute; para escriturar ni para que se aportara al escribano ese material. Por &uacute;ltimo es menester recalcar que, por aplicaci&oacute;n de las reglas generales, el cumplimiento del deber de escriturar-a cargo de ambas partes- no pudo serle exigido al vendedor, por la compradora, precisamente porque la misma reviste en los hechos la condici&oacute;n de incumplidora (arg. art&iacute;culos 510 y 1201 C&oacute;digo Civil). </p>
<p>La demanda por resoluci&oacute;n judicial, por tanto, fue correctamente admitida en autos y tambi&eacute;n lo fue el rechazo de la reconvenci&oacute;n que interpuso, sin raz&oacute;n, la apelante. </p>
<p>IV. b. Pese a la flexibilidad con que he analizado la queja en lo que concierne a la resoluci&oacute;n en s&iacute; misma, encuentro que no me es dable hacer lo propio en lo que ata&ntilde;e a las manifestaciones vertidas por la recurrente en el punto 4 de fojas 314. La sola menci&oacute;n de montos y el modo en que esos montos fueron consignados en la pieza que analiza, echa por tierra toda posibilidad de considerar reunidos en autos los presupuestos necesarios para revisar el resarcimiento reconocido a la accionante.Destaco, incluso, que a mi juicio la apelante no ha puesto tan siquiera de manifiesto en la alzada un verdadero inter&eacute;s jur&iacute;dico que la habilite a formular su reclamo. </p>
<p>Rige por lo tanto en este aspecto la jurisprudencia de este Cuerpo que tradicionalmente ha sentado que, seg&uacute;n el r&eacute;gimen adjetivo aplicable al caso, la expresi&oacute;n de agravios debe puntualizar de modo preciso y concreto las causales de nulidad del fallo apelado- si las hubiere- y los errores en la apreciaci&oacute;n de las pruebas o en el derecho que en la sentencia se ha aplicado, con indicaci&oacute;n de los considerandos impugnados, de los medios de prueba analizados y de las normas legales que el apelante considera mal aplicadas. Se ha sostenido tambi&eacute;n, con criterio aplicable en lo concreto, que el contenido de la impugnaci&oacute;n se vincula en estos casos con la carga que pesa sobre el recurrente en orden a motivar y fundar su queja. Ese imperativo implica se&ntilde;alar y demostrar los errores f&aacute;cticos o jur&iacute;dicos que tiene el pronunciamiento atacado y que lo convierten en un fallo contrario a derecho. Tambi&eacute;n se ha insistido en los citados precedentes en cuanto a que la mera disconformidad o desacuerdo con la interpretaci&oacute;n judicial que pudiera invocar el apelante no conforma una expresi&oacute;n de agravios en el sentido t&eacute;cnico que la expresi&oacute;n involucra, si no va acompa&ntilde;ada de una adecuada fundamentaci&oacute;n que ponga de manifiesto el desacierto de la soluci&oacute;n atacada (v&eacute;ase, entre otros: 01/02/2012, autos N&ordm; 43.787/183.113, caratulados: "Garbin, Marianela c/ Sombra, Ricardo y ots. p/ da&ntilde;os y perjuicios"; 05/02/2014, autos N&ordm; 127.889/44.425, caratulados: "Manresa, Carlos Bartolom&eacute; c/ Saavedra, Domingo Hugo y ots. p/ d y p" y jurisprudencia all&iacute; citada). </p>
<p>Con la misma perspectiva, en los precedentes se ha insistido en cuanto a la distinci&oacute;n que debe hacerse en este orden de cosas acerca de lo que implica "criticar" una sentencia y manifestar un mero "disenso" con respecto a sus conclusiones.En tal tesitura, esta C&aacute;mara ha adherido a la jurisprudencia que pregona que la cr&iacute;tica constituye un ataque que no s&oacute;lo debe ser directo, sino tambi&eacute;n pertinente, dirigido a demostrar los errores f&aacute;cticos o jur&iacute;dicos que la decisi&oacute;n atacada evidencia en su fundamentaci&oacute;n, mientras que, el disenso, s&oacute;lo revela un desacuerdo que carece de relevancia procesal, si no va acompa&ntilde;ado por una oposici&oacute;n construida sobre bases jur&iacute;dicas que la sustenten. A tono con esto se ha resuelto que: "las afirmaciones gen&eacute;ricas, las impugnaciones en general, el mero desacuerdo con lo resuelto o la acumulaci&oacute;n de alegaciones meramente sumadas o a&ntilde;adidas, la simple reproducci&oacute;n o remisi&oacute;n a escritos anteriores de la causa, entre otras situaciones, no satisfacen las exigencias de las normas pro-cesales" (v&eacute;ase: CC1, 12/04/2013, Expte. n&ordm; 117.319/44.494, "Rivero, Jorge El&iacute;as c/ Cambio Santiago S.A. p/ rend. de cuentas" y jp. all&iacute; citada). </p>
<p>En el caso, como ya expliqu&eacute;, la falta de precisi&oacute;n e incluso de argumentos l&oacute;gicos que rebatan los fundamentos que dio la sentenciadora de grado para despachar favorablemente el planteo indemnizatorio incoado por la actora, pone de manifiesto que se da una de esas situaciones que, seg&uacute;n la jurisprudencia rese&ntilde;ada, habilitan a declarar, sin m&aacute;s, parcialmente desierto el recurso. </p>
<p>As&iacute; voto. </p>
<p>La Jueza de C&aacute;mara Marina Isuani adhiere, por sus fundamentos, al voto que antecede. </p>
<p>Sobre la segunda cuesti&oacute;n propuesta la Sra. Jueza de C&aacute;mara Silvina Miquel dijo: </p>
<p>Las costas de alzada deben imponerse a la vencida (arts. 36 CPC y CPCCT). </p>
<p>As&iacute; voto. </p>
<p>La Jueza de C&aacute;mara Marina Isuani adhiere, por sus fundamentos, al voto que antecede. </p>
<p>Con lo que se dio por concluido el presente acuerdo dict&aacute;ndose sentencia, la que en su parte resolutiva dice as&iacute;: </p>
<p>SENTENCIA: </p>
<p>Mendoza, 5 de julio de 2018. </p>
<p>Y VISTOS: lo que resulta del acuerdo precedente, el Tribunal RESUELVE: </p>
<p>I. No hacer lugar al recurso de apelaci&oacute;n interpuesto por la demandada y, por ende, confirmar la sentencia de fojas 291/96. </p>
<p>II. Imponer las costas a la vencida. </p>
<p>III. Regular los honorarios profesionales de los abogados Juan Antonio Isgro, Hugo Alberto Ojeda y Jorge V&iacute;ctor Palazzo, en las sumas respectivas de pesos.($.), .($.) y .($.) (Art. 15 en relaci&oacute;n al art. 10, ley 3.641) NOTIF&Iacute;QUESE. BAJEN. </p>
<p>Dra. Silvina Miquel </p>
<p>Juez de C&aacute;mara </p>
<p>Dra. Marina Isuani </p>
<p>Juez de C&aacute;mara </p>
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
