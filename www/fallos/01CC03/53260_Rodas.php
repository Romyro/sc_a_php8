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
<title>CARATULA</title>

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
	<div class="expediente">Rodas, Jorge Sim&oacute;n vs. Malanca, Emma Mar&iacute;a y otros s. Escrituraci&oacute;n</div>
	<div class="fecha">15/11/2018</div>
	<div class="tribunal">Tercera C&aacute;mara en lo Civil , Mendoza </div>
		
	<div id="ediOrigen">
		
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1951/19</span></p>	
			<div class="sumarios">
				<h4>Boleto de compraventa - Demanda de escrituraci&oacute;n - Entrega de la posesi&oacute;n - Obligaciones del vendedor</h4>
				<p>Se rechaza el recurso de apelaci&oacute;n interpuesto contra la sentencia que hizo lugar a la demanda y conden&oacute; a los accionados a otorgar la escritura traslativa de dominio del inmueble comprometido en venta por su titular, actualmente fallecido. Ello as&iacute;, por cuanto entre las partes existe un verdadero contrato, al que si bien le falta el requisito de la forma, es justamente el marco del proceso en el cual se requiere su formalizaci&oacute;n y que de hecho genera como consecuencia ineludible el cumplimiento del resto de las obligaciones que de aqu&eacute;l dependen. Es decir que resulta consecuencia directa del negocio jur&iacute;dico celebrado el cumplimiento de las obligaciones -sea en calidad de principal (la obligaci&oacute;n de hacer) o accesorias (entrega de la posesi&oacute;n)- a las que se encuentran compelidos el vendedor o en su caso sus derechos habientes. Es por ello que si la tradici&oacute;n no se efectu&oacute; con anterioridad al momento de la suscripci&oacute;n del convenio, resulta ser un elemento necesario que a&uacute;n sin pacto expreso resulta ser la condici&oacute;n necesaria para que efectivamente la escrituraci&oacute;n conlleve el fin querido que ser&iacute;a la adquisici&oacute;n del derecho real, el cual requiere no solo la exigencia del t&iacute;tulo suficiente sino tambi&eacute;n de la tradici&oacute;n traslativa del dominio (entrega de la posesi&oacute;n).</p>
		  </div>				
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Fallo</b></p>
	<p>En Mendoza, a los quince d&iacute;as del mes de noviembre de 2018, reunidos en la Sala de Acuerdo, los Sres. Jueces de esta Excma. Tercera C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario, trajeron a deliberar para resolver en definitiva los autos N&ordm; 252.312/53.260, "RODAS JORGE SIM&Oacute;N C/ MALANCA EMMA MAR&Iacute;A Y OTS P / ESCRIT.", originarios del Cuarto Juzgado en lo Civil, Comercial y Minas, de la Primera Circunscripci&oacute;n Judicial, venidos a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto a fs. 220 contra la sentencia de fs. 215/8.</p>
<p>Llegados los autos al Tribunal, se orden&oacute; expresar agravios al apelante, lo que se llev&oacute; a cabo a fs. 225/7, quedando los autos en estado de resolver a fs. 240.</p>
<p>Practicado el sorteo de ley, qued&oacute; establecido el siguiente orden de estudio: Dres. COLOTTO, MARQUEZ LAMENA y AMBROSINI.</p>
<p>En cumplimiento de lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 141 del C.P.C., se plantearon las siguientes cuestiones a resolver.</p>
<p>PRIMERA CUESTION:</p>
<p>&iquest;Es justa la sentencia apelada?</p>
<p>SEGUNDA CUESTION</p>
<p>Costas.</p>
<p>SOBRE LA PRIMERA CUESTION EL DR. COLOTTO DIJO:</p>
<p>1&ordm;) La sentencia de primera instancia admiti&oacute; la demanda interpuesta por el actor, Sr. Jorge Rodas en contra de Emma Mar&iacute;a Malanca, Adriana Ver&oacute;nica Dal Pozzo y Orlando Atilio Dal Pozzo por lo que conden&oacute; a la parte demandada a otorgar la escritura traslativa de dominio de la fracci&oacute;n de terreno comprometida en venta por Atilio Dal Pozzo, identificada como lote 20 en Olavarr&iacute;a 2052 de Guaymall&eacute;n en un plazo de diez d&iacute;as y le impuso costas.</p>
<p>2&deg;) El decisorio fue recurrido por la parte demandada, la que al expresar agravios manifiesta su disconformidad con el fallo apelado. As&iacute; critica la valoraci&oacute;n probatoria efectuada por el a quo, discriminando entre el instrumento obligacional, del cual considera que la sentencia en base a este consagra con su sola fuerza y ajeno a lo pactado la obligaci&oacute;n del vendedor de entregar la posesi&oacute;n de la fracci&oacute;n junto a la escrituraci&oacute;n cuando no hay pacto, que consagra la obligaci&oacute;n de pagar los impuestos, tasas y servicios hasta la escrituraci&oacute;n sin convenci&oacute;n; que infiere la existencia de un recibo por el precio pactado cuando no se infiere del instrumento y tampoco se prueba con otros medios, puesto que lo adeudado por el actor es de la sociedad y no de quien le habr&iacute;a vendido al actor; la sentencia identifica como objeto del contrato al lote 20 sin que exista plano ni croquis ni sus linderos violentando la obligaci&oacute;n de vender cosa cierta y determinada; la sentencia le da car&aacute;cter de satisfecho a una daci&oacute;n en pago que inventa el Juzgador y que tendr&iacute;a el car&aacute;cter no alegado por el actor y como base el pago de una supuesta indemnizaci&oacute;n adeudada al actor por un tercero su empleadora (Albion Latinoamericana S.A.) firma que supo ser presidida por el actor y que desde mucho antes de la firma del documento est&aacute; a cargo de sus hijos, siendo violatoria del debido proceso.</p>
<p>Agrega que obliga al fallecido a transferir un bien que no era de su propiedad puesto que Atilio Dal Pozzo era administrador de un sucesorio que dice representar siendo propietario el sucesorio, siendo que aquel no se oblig&oacute; por s&iacute;.</p>
<p>Agrega que el instrumento es solo una reserva de un lote inexistente habida cuenta que no hay croquis para identificar al lote 20, por el que se promete el pago de una suma de dinero que nunca se pag&oacute;, manifestando que la cl&aacute;usula que el juez menciona no es un recibo.</p>
<p>Que nada dice el juzgador de las curiosidades expuestas tales como el apellido con una sola zeta y que el error solo puede atribuirse a la factura ap&oacute;crifa del instrumento, al abuso de la edad de Atilio o analizar con el resto de las pruebas.</p>
<p>Critica que no se trate la tacha de la testimonial de Navalle dando los fundamentos de procedencia de esta, indica que la de Calder&oacute;n es tomada solo por los dichos del actor, de Molina que no conoce los hechos sino por los dichos, analizando tambi&eacute;n las posiciones, la constataci&oacute;n y la pericia caligr&aacute;fica.</p>
<p>Por ello y luego de mencionar que la sentencia adolece del vicio de arbitrariedad al conceder en exceso de lo reclamado, argumentado aut&oacute;nomamente , creando obligaciones que no fueron alegadas y analizando la prueba de manera sesgada y equivocada y carente de argumentaci&oacute;n solicita su revocaci&oacute;n.</p>
<p>3&ordm;) A fs. 229/35 obra la contestaci&oacute;n del traslado por el actor, el que conforme a lo all&iacute; manifestado solicita la confirmaci&oacute;n de la sentencia recurrida.</p>
<p>4&ordm;) Se debe destacar que la apelaci&oacute;n no supone una reedici&oacute;n del juicio habido, sino que constituye un procedimiento cuyo objeto consiste en verificar, sobre la base de la resoluci&oacute;n recurrida, el acierto o el error con el que se han valorado los actos desarrollados durante la primera instancia (Palacio, Lino E., Derecho Procesal Civil, Tomo V, 2&ordm; edici&oacute;n actualizada, Bs. As., Abeledo-Perrot, 2001, p. 73). En esta segunda instancia se revisa el decisorio recurrido, no se renueva el debate. Es decir, se realiza una actividad indirecta y mediata sobre el mismo material trabajado en la instancia precedente (Prieto Castro, Leonardo, Estudios de Derecho Procesal Civil, Tomo I, Madrid, Reus, 1950, p. 587; Mor&oacute;n Palomino, Manuel, Derecho Procesal Civil (cuestiones fundamentales), Madrid, Marcial Pons, 1993, p. 359).</p>
<p>Con lo evocado queda claro que no es posible aqu&iacute; atender cuestiones que no fueron alegadas oportunamente ante el Juez de Primera Instancia (Hitters, Juan Carlos, T&eacute;cnica de los recursos ordinarios, 2&deg; ed., La Plata, LEP, 2004 p. 388). Si alguna circunstancia f&aacute;ctica no fue alegada en la instancia precedente, no puede ser tratada por la C&aacute;mara, sin violentar el principio de congruencia en la alzada, que sufre una doble limitaci&oacute;n: los agravios vertidos por el recurrente y el modo en que qued&oacute; trabada la litis con la demanda y la contestaci&oacute;n respectiva (3&ordf; C.C., n&ordm; 51.856, "Agostinelli Angel Daniel y ots. en J: 21.966, "Cataldo Nancy Faustina c/ Coop. de Vi-vienda Urb. Serv. Publ. y Consumo Xumec Ltda. p/ cobro de pesos", 30/8/18; 4&ordf; C.C., "P&eacute;rez Casana", 07/septiembre/2012, LS 241-206).</p>
<p>Otro aspecto por considerar es que los l&iacute;mites de la revisi&oacute;n est&aacute;n dados por el alcance que el apelante haya impuesto a su recurso (tantum devolutum quantum apellatum). De tal modo, este Tribunal no podr&aacute; decidir cuestiones expresa o impl&iacute;citamente relegadas por el recurrente (Azpelicueta, Juan Jos&eacute; - Tessone, Alberto, La alzada. Poderes y deberes, Bs. As., Editora Platense, 1993, p. 165).</p>
<p>Por otra parte la ley no obliga al juez a tratar todas las cuestiones, sino solo aquellas que se consideran decisivas y sirven para la soluci&oacute;n del diferendo (Suprema Corte de Mendoza, "Confir S.A.", 26/agosto/1985, LS 190-132). En efecto la jurisprudencia rese&ntilde;ada indica que en la medida que cuando la consideraci&oacute;n de las cuestiones es excluyente de las dem&aacute;s, por tener como consecuencia directa e inmediata, el rechazo de la acci&oacute;n, hacen que solo sean tratadas aquellas dirimentes en la medida que defina la suerte del recurso y por ende del pleito.</p>
<p>Por &uacute;ltimo, debe mencionarse que es menester efectuar una advertencia preliminar: en el estudio y an&aacute;lisis de los agravios este Tribunal ha de seguir el rumbo de la Corte Federal y de la buena doctrina interpretativa. En efecto, se ha dicho que los jueces no est&aacute;n obligados a analizar todas y cada una de las argumentaciones de las partes, sino tan s&oacute;lo aqu&eacute;llas que sean conducentes y posean relevancia para decidir el caso (ver C.S.J.N., "Fallos": 258:304; 262:222; 265:301; 272:225; Fassi Y&aacute;&ntilde;ez, "C&oacute;d. Proc. Civ. y Com. de la Naci&oacute;n, Comentado, Anotado y Concordado", T. I, p&aacute;g. 825; Fenocchieto Arazi. "C&oacute;digo Procesal Civil y Comercial de la Naci&oacute;n. Comentado y Anotado", T 1, p&aacute;g. 620).</p>
<p>5&ordm;) Las reglas preliminares a la que se ajuste este recurso se han invocado por cuanto existen ciertas cuestiones manifestadas en los agravios que resultan improponibles al ser introducidas reci&eacute;n en esta instancia, por lo cual no tuvo adecuado tratamiento por el juez de la sentencia, por lo que no pueden introducirse tard&iacute;amente en estos agravios, por lo que su tratamiento salvo que se tratase de un hecho nuevo, afectar&iacute;a el principio de congruencia en alzada. </p>
<p>Dicho ello se pasar&aacute; al analizar de lo que ha sido materia de agravio.</p>
<p>Es as&iacute; que no se ha puesto en tela de juicio la interpretaci&oacute;n que el a quo hace del mencionado contrato descartando que la voz "reserva" no implica encontrarse ante la existencia de un verdadero compromiso de compraventa, m&aacute;xime y como bien lo apunta cuenta con los elementos para configurar dicho contrato, es decir la fijaci&oacute;n de un plazo para escriturar y el pago del precio convenido, del cual si bien en los agravios se critica la recepci&oacute;n de esto y que luego se detallar&aacute;, la expresi&oacute;n del mismo en el contrato determinan la configuraci&oacute;n del referido compromiso al que alude correctamente el juez a quo.</p>
<p>Si bien han corrido r&iacute;os de tinta respecto de la naturaleza de este tipo de compromiso, referidas a si verdaderamente constituyen un contrato de compra venta, lo cierto es y a no dudarlo que existe un contrato, el que si bien le falta el requisito de la forma, es justamente este el &aacute;mbito en el cual se requiere su formalizaci&oacute;n y que de hecho genera como consecuencia ineludible el cumplimiento del resto de obligaciones que de &eacute;l dependen.</p>
<p></p>
<p></p>
<p>As&iacute; a los fines de ilustrar contamos que Mosset Iturraspe y Novellino, sosten&iacute;an que el boleto de compraventa inmobiliario es un contrato obligacional definitivo por el cual el vendedor se obliga a transferir el dominio de un inmueble y el comprador a pagar un precio cierto en dinero. De all&iacute; que el boleto de compraventa sea un contrato no formal, desde que su validez no se encuentra supeditada a solemnidad alguna; pero aclaran que dicho boleto de compraventa as&iacute; concebido y pese a la plenitud de los efectos obligacionales propios de una compraventa inmobiliaria, no tiene aptitud para transferir el dominio de la cosa vendida, como tampoco la tiene ning&uacute;n contrato celebrado en el marco de nuestro ordenamiento jur&iacute;dico, frente al derecho real (MOSSET ITURRASPE,]orge y NOVELLINO, Norberto J., "La Obligaci&oacute;n de Escriturar", Ediciones La Roca, Bs. As., 1994, p.33 y s.s.).</p>
<p>Por su parte Morello tampoco concibe al boleto de compraventa como un contrato preliminar, sino que de conformidad con los art&iacute;culos 1184,1185,1185bis, 1186,y 1187del C.C. , sino como un verdadero contrato firme y definitivo, perfecto en s&iacute; mismo, siendo un verdadero contrato bilateral de compraventa a&uacute;n cuando no llegue a consumar la adquisici&oacute;n del dominio, al ser menester el concurso de otros requisitos constitutivos (MORELLO Augusto M., "El Bolero de Compraventa Inmobiliaria", 3ra. edici&oacute;n, Ed. Abeledo Pcrrot, 1981, p.29).</p>
<p>Si bien Kiper se encuentra en una posici&oacute;n contraria por cuanto considera que no se trata de un t&iacute;tulo suficiente para adquirir el dominio de un inmueble, considera que si es v&aacute;lido como contrato susceptible de generar obligaciones exigibles a ambas partes contratantes, entre las que se encuentra la obligaci&oacute;n de otorgar escritura p&uacute;blica, generando adem&aacute;s para el vendedor la obligaci&oacute;n de entregar la cosa vendida, y correlativamente la acci&oacute;n, a favor del comprador, de exigir esa entrega (KIPER, Claudio M. "Juicio de Escrituraci&oacute;n", Ed. Hammurabi, Bs.As. 1999, p&aacute;g. 55, 56).</p>
<p>Vale decir que resulta consecuencia directa del negocio jur&iacute;dico frente a cual nos encontramos el cumplimiento de las obligaciones que sea en calidad de principal (la obligaci&oacute;n de hacer) o accesorias (entrega de la posesi&oacute;n) se encuentran compelidos en este caso a realizar el vendedor o en su caso sus derechos habientes. Es por ello que si la tradici&oacute;n no se efectu&oacute; con anterioridad al momento de la suscripci&oacute;n del convenio, resulta ser un elemento necesario que a&uacute;n sin pacto expreso resulta ser como se dijo la condici&oacute;n necesaria para que efectivamente la escrituraci&oacute;n conlleve el fin querido que ser&iacute;a la adquisici&oacute;n del derecho real, el cual como se sabe no solo requiere la exigencia del t&iacute;tulo suficiente sino tambi&eacute;n de la tradici&oacute;n traslativa del dominio (entrega de la posesi&oacute;n).</p>
<p>El agravio es inadmisible.</p>
<p>6&ordm;) El segundo agravio se refiere a que la sentencia consagra la obligaci&oacute;n de pagar los impuestos, tasas, hasta la fecha de escrituraci&oacute;n., de lo que dice es ajeno a lo pactado. Contrariamente a su opini&oacute;n los apelantes desconocen que adem&aacute;s de generarse la obligaci&oacute;n de hacer que recae sobre el vendedor (la de escriturar), general adem&aacute;s lo que se denominan "cargas o deberes secundarios de fidelidad y conducta", que acompa&ntilde;an al deber principal y que pueden enumerarse no solo al pago del precio, sino al resto de deberes secundarios como la designaci&oacute;n del escribano, entrega de t&iacute;tulos antecedentes y planos, comprobante de pago de impuestos, con la cual debe entenderse que el pago de impuestos y tasas debe encontrarse satisfecho al momento de la escrituraci&oacute;n, sin lo cual ser&iacute;a imposible que "corriese" la escritura. Ello es manifestaci&oacute;n del principio de buena fe que debe gobernar este tipo de contratos.</p>
<p>Por ende si es que no se ha escriturado, tampoco se ha hecho entrega de la posesi&oacute;n, resulta adecuado a dicho deber de fidelidad que el vendedor adjunte las boletas de impuestos, tasas, etc., pagas al momento en que se escriture, se constituye ello en un deber o carga accesoria a dicho deber pr&iacute;stino de hacer.</p>
<p>7&ordm;) En el tercer agravio se indica que se infiere la existencia de un recibo por el precio pactado cuando no se desprende del instrumento y tampoco se prueba con otros medios, puesto que lo adeudado por el actor es de la sociedad y no de quien le habr&iacute;a vendido al actor, que le car&aacute;cter de satisfecho a una daci&oacute;n en pago que inventa el Juzgador y que tendr&iacute;a el car&aacute;cter no alegado por el actor y como base el pago de una supuesta indemnizaci&oacute;n adeudada al actor por un tercero su empleadora (Albion Latinoamericana S.A.) firma que supo ser presidida por el actor y que desde mucho antes de la firma del documento est&aacute; a cargo de sus hijos.</p>
<p>Nos encontramos en este agravio que si bien la parte demandada desconoce el pago por no constarle, afirma ciertas circunstancias que no fueron acreditadas en autos, tales como el extinto Sr. Dalpozzo hac&iacute;a como cinco a&ntilde;os, que era una persona de avanzada edad y sus facultades nobles se encontraban comprometidas entre otras.</p>
<p>Sin embargo estas alocuciones contrastan con las pruebas rendidas en autos, puesto que por m&aacute;s que en el contrato se menciona que el precio total de la fracci&oacute;n es de pesos sesenta mil pagaderos dice al contado en efectivo en este acto, no debe entenderse de otra manera de la que surge del contrato, es decir que este fue efectivamente cancelado a trav&eacute;s de dicha suscripci&oacute;n constituy&eacute;ndose adem&aacute;s en recibo suficiente del precio estipulado, si consta o no que recibi&oacute; ya es una circunstancia entre los herederos pero no puede desestimarse la demanda por cuanto alegan que ya el extinto Dalpozzo no recib&iacute;a dinero, circunstancia que como se dijo no se encuentra acreditada.</p>
<p>Por otra parte la validez de las pruebas testimoniales rendidas avalan la circunstancias que rodearon la relaci&oacute;n entre el extinto Dalpozzo y el Sr. Rodas, de la cual y adelantado opini&oacute;n entiendo que aquella tacha formulada a la declaraci&oacute;n del Sr. Navalle debe ser rechazada puesto que la circunstancia de ser el testigo acreedor, por tener juicio contra la empleadora de la cual era presidente el extinto Sr. Dal Pozzo, per se no constituye un motivo que afecte la credibilidad de los dichos del testigo; en tanto su exposici&oacute;n, si debe apreciarse con cautela y verificar que no se contradiga con otras constancias de autos o sus afirmaciones carezcan de una l&oacute;gica raz&oacute;n de sus dichos. Frente a tales recaudos no se advierte que su declaraci&oacute;n carezca de l&oacute;gica, sea manifiestamente contradictoria con el resto de las testimoniales rendidas no existiendo parcialidad en sus dichos.</p>
<p>Por el contrario el resto de las testimoniales resultan coincidentes con la declaraci&oacute;n de Navalle de las cuales todos indican haber sido compa&ntilde;eros de trabajo de Rodas en la empresa de la cual era due&ntilde;o Atilio Dal Pozzo, que se hab&iacute;an enterado que hab&iacute;an arreglado con un terreno con el actor por la indemnizaci&oacute;n por los a&ntilde;os trabajados, a ello debe agregarse que si bien el conocimiento que tuvieron estos fueron por referencia del Sr. Rodas, lo cierto es que Calder&oacute;n en esa &eacute;poca era delegado gremial en la empresa, por lo que el rol que a este le correspond&iacute;a era mediar para que llegasen a un acuerdo, por lo que no resulta extra&ntilde;o que se haya dado en pago el referido terreno como contraprestaci&oacute;n por la indemnizaci&oacute;n pendiente.</p>
<p>Es decir el actor deb&iacute;a probar el pago y eso es lo que ha hecho, frente a las suspicacias presentadas respecto de la efectiva satisfacci&oacute;n del precio estipulado en el contrato, acreditando adem&aacute;s frente a la negativa la relaci&oacute;n subyacente entre Dal Pozzo y/o la empresa Albi&oacute;n Latinoamericana S.A. (relaci&oacute;n de empleo), la causa de dicho contrato (la indemnizaci&oacute;n por despido) y el motivo por el cual firma el extinto Sr. Dal Pozzo y no otro. No puede dejar de desconocerse en este aspecto que por m&aacute;s que se mencione que el extinto Sr. Atilio no ten&iacute;a injerencia en la empresa, es una circunstancia no probada. Por el contrario el material indubitado tra&iacute;do al proceso no solo fija que dicho ente societario lo contaba como socio al mencionado y en el que se lo designaba como director de la sociedad, no adjuntado otra acta de designaci&oacute;n o renovaci&oacute;n de autoridades, por lo que se estima se manten&iacute;a en dicho cargo ejerciendo la representaci&oacute;n.</p>
<p>Por otra parte y por ello firma Dal Pozzo y de ello no hay dudas puesto que las conclusiones de la pericia caligr&aacute;fica son contundentes, por m&aacute;s que se indique que se firma con una "z", la experticia indica en su punto 5, que: "....Las letras "z" describen un diminuto meneo zigzagueante", por que justamente el terreno objeto del contrato era de su titularidad, por lo que era evidente que la empresa mencionada no pod&iacute;a celebrar el referido contrato, de all&iacute; la suscripci&oacute;n por el extinto Sr. Atilio.</p>
<p>8&ordm;) Critica a la sentencia por identificar como lote 20 al objeto del contrato sin plano ni croquis ni linderos, violentando la obligaci&oacute;n de vender cosa cierta y determinada.</p>
<p>El agravio resulta inadmisible puesto que se trata de una circunstancia no invocada en la primera instancia y por lo tanto este Tribunal se encontrar&iacute;a vedado de su tratamiento so pena de violentar el principio de congruencia. Sin embargo y como fue contestado por la apelada, haremos menci&oacute;n que si bien en un principio las partes pactad de com&uacute;n acuerdo la forma de individualizar el lote, estableci&eacute;ndose que el mismo ser&aacute; determinado conforme al plano de agrimensura que realizar&aacute; el agrimensor Oscar Pelegrini, reconocido tambi&eacute;n en las posiciones puestas por la absolvente, Adriana Ver&oacute;nica Dal Pozzo, al parecer este ya se cumpliment&oacute;, por m&aacute;s que la parte demandada no haya y en cumplimiento de la buena fe negocial acompa&ntilde;ado el correspondiente plano de mensura, m&aacute;xime cuando dicho plano le corresponde efectuar al vendedor.</p>
<p>Por otra parte se encuentra en contradicci&oacute;n la alegaci&oacute;n con la realidad registral del inmueble puesto que de las constancias de la matr&iacute;cula del inmueble en cuesti&oacute;n 93.388/4 no solo se acredita la titularidad del extinto Atilio Dal Pozzo y que le correspond&iacute;a como antecedente del dominio y en virtud del sucesorio n&ordm; 107.341, carat.: "Senigaglia Juana y Jos&eacute; Luis Dalposo y/o Laiposo p/ suc", sino tambi&eacute;n los sucesivos desprendimientos de la matr&iacute;cula en virtud de la transferencia de las fracciones de dicho inmueble tal como dan cuenta la referida matr&iacute;cula. Es decir al parecer se identificaron el resto de fracciones (v.g. 9, 10, 11, 12, 13, 14, 15 entre otras) y no la fracci&oacute;n 20. Es realmente inadmisible.</p>
<p>Por &uacute;ltimo si alguna duda existiese sobre la identificaci&oacute;n del inmueble, la inspecci&oacute;n ocular realizada por el Oficial de Justicia despeja todo tipo de duda, cuando al entrevistarse en el domicilio del inmueble por la sra. De Romero de la fracci&oacute;n n&ordm; 13 este le manifiesta haber comprado el lote a trav&eacute;s de una inmobiliaria , que el propietario era Atilio Dal Pozo y que le hab&iacute;an escriturado, al igual que los dichos de su vecina.</p>
<p>Es decir la fracci&oacute;n era determinable al momento de la suscripci&oacute;n del contrato, se pact&oacute; expresamente que quedaba pendiente su determinaci&oacute;n en virtud del plano de mensura a efectuarse por el agrimensor Pelegrini y es la demandada quien manifiesta que efectivamente este lo realiz&oacute;, prob&aacute;ndose la efectiva transferencia del resto de fracciones, de las cuales se requiere obviamente el referido plano, por lo que no hay dudas sobre su correcta determinaci&oacute;n e identificaci&oacute;n.</p>
<p>Por &uacute;ltimo aquellas curiosidades que menciona se han descartando algunas de estas en estos ac&aacute;pites para observar la improponibilidad de las mismas (v.g. es con una z o dos zz, c&oacute;mo firma Dal Pozzo), no constituy&eacute;ndose el resto en una defensa concreta, seria y contundente que permite abrir su discusi&oacute;n, solo entelequia.</p>
<p>El agravio se rechaza.</p>
<p>En lo dem&aacute;s y mencionado en otros fallos que me adher&iacute;a a la jurisprudencia de la Segunda C&aacute;mara en lo Civil en cuanto a la improponibilidad de sostener el fallo en el vicio de arbitrariedad, cuando justamente aqu&iacute; el objeto del recurso es descubrir la justicia/injusticia del acto jurisdiccional. As&iacute; y con dijo el Dr. Gianella: "... una de las diferencias esenciales entre ambos recursos -el de inconstitucionalidad por arbitrariedad y el de apelaci&oacute;n radica en que el primero s&oacute;lo queda habilitado ante aquellos errores groseros que implican un palmario apartamiento de la soluci&oacute;n normativa que corresponde, o una decisiva carencia de fundamentos de la decisi&oacute;n recurrida -no siempre respetado por los tribunales superiores, mientras que la apelaci&oacute;n se torna procedente si el tribunal de alzada considera meramente err&oacute;neo el pronunciamiento, aunque el error no sea grosero o consista la cuesti&oacute;n en una divergencia de interpretaci&oacute;n jur&iacute;dica o de los hechos distinto al efectuado en la primera instancia. Como queda visto la procedencia del recurso de apelaci&oacute;n no requiere tanto como el de inconstitucionalidad por arbitrariedad porque, adem&aacute;s, aqu&eacute;l es una segunda instancia, mientras que &eacute;ste no lo debe ser. Por ello es que, no es t&eacute;cnicamente adecuado acudir a la arbitrariedad para fundar un recurso de apelaci&oacute;n. No corresponde desestimar un recurso de apelaci&oacute;n, no obstante advertir el tribunal errores en la aplicaci&oacute;n de la soluci&oacute;n normativa o en la apreciaci&oacute;n de los hechos o de las pruebas, por no implicar ello un palmario apartamiento de la soluci&oacute;n normativa que corresponde, o una decisiva carencia de fundamentos, propios del recurso extraordinario." (2&ordf; C.C. - N&ordm; 187.550/36.099, caratulados: "Araya Salvador Clemente c/ Castro Fernando Luis p/ D. y P.", 24/10/2011).</p>
<p>En autos se ha justificado que la decisi&oacute;n a la que arribado el juez a quo es razonable, que no han existido errores en la valoraci&oacute;n probatoria ni tampoco en la subsunci&oacute;n de los hechos en las normas que la regulan y que su resoluci&oacute;n se encuentra debidamente fundada, por consiguiente no puede colegirse que pese sobre ella el vicio de arbitrariedad mencionado, esfera extra&ntilde;a al recurso de apelaci&oacute;n en trato.</p>
<p>Es por ello que voto a la PRIMERA CUESTI&Oacute;N por la afirmativa.</p>
<p>A la misma cuesti&oacute;n, por sus fundamentos, los Dres. MARQUEZ LA-MENA y AMBROSINI, adhieren al voto que antecede.</p>
<p>SOBRE LA SEGUNDA CUESTION EL DR. COLOTTO DIJO:</p>
<p>Las costas de esta instancia deben serle impuestas al apelante, por resultar vencido (arts. 35, 36 ap I del C.P.C. ). As&iacute; voto</p>
<p>A la misma cuesti&oacute;n, por sus fundamentos, los Dres. MARQUEZ LA-MENA y AMBROSINI, adhieren al voto que antecede.</p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>Mendoza, 15 de noviembre de 2018</p>
<p>Y VISTOS:</p>
<p>El acuerdo que antecede, el Tribunal</p>
<p>RESUELVE:</p>
<p>1&deg;) Rechazar el recurso de apelaci&oacute;n interpuesto a fs. 220 por los de-mandados en contra de la sentencia de fs. 215/8 de fecha 18 de mayo de 2018, la que por consiguiente se confirma.</p>
<p>2&deg;) Imponer las costas de Alzada a la demandada recurrida vencida por ser de ley.</p>
<p>3&deg;) Regular los honorarios profesionales de los dres. Roxana De Luis, Mar&iacute;a P&iacute;a Pagano Corti, Alejandro Sella y Luciano Fornaba en la suma de pesos, un mil setecientos veintiocho ($ 1.728), cinco mil setecientos sesenta ($ 5.760), un mil doscientos nueve ($ 1.209) y cuatro mil treinta y dos ($ 4.032) respectivamente (art. 15 ley 3641).</p>
<p>Notif&iacute;quese y bajen.-</p>
<p>Dr. Gustavo A COLOTTO Dra. Claudia AMBROSINI</p>
<p>Juez de C&aacute;mara Con Juez de C&aacute;mara</p>
<p>CONSTANCIA: la presente sale con dos firmas por encontrarse en uso de licencia el dr. Sebasti&aacute;n M&aacute;rquez Lamen&aacute;.</p>
<p>Dra. Alejandra Iacobucci</p>
<p>Secretaria de C&aacute;mara</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
