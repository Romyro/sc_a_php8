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
<title>Halpern</title>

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
	<div class="expediente">Halpern, Edmundo vs. Banco Credicorp Cooperativo Ltdo. s. Ordinario</div>
	<div class="fecha">12/06/2018</div>
	<div class="tribunal">PRIMERA C&Aacute;MARA EN LO CIVIL -  Mendoza </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 7819/18</span></p>	
			<div class="sumarios">
				<h4>Contrato de mutuo - Mutuo hipotecario - Quiebra del deudor - Cosa juzgada material</h4>
				<p>Se confirma la sentencia que rechaz&oacute; la demanda deducida, por la cual el actor pretend&iacute;a que el banco demandado cumpla con el contrato de mutuo con garant&iacute;a hipotecaria celebrado, por cuanto la relaci&oacute;n obligacional que vinculaba a las partes ha sido materia de juzgamiento del juez de la quiebra del accionante, que verific&oacute; el cr&eacute;dito a favor de la entidad bancaria. En consecuencia, esa resoluci&oacute;n hace cosa juzgada material (art. 37, Ley 24522), resultando oponible al actor ante su reclamo de cumplimiento contractual. En efecto, lo resuelto por el juez de la quiebra deviene en inmutable e irrevisable en otro procedimiento judicial, de all&iacute; que se pregone como caracter&iacute;stica la estabilidad definitiva del decisorio y no s&oacute;lo para el proceso donde fue dictada.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		

<div id="texto" class="datos">
	<p> <br><b>Fallo</b></p>
	<p>En la Ciudad de Mendoza, a los doce d&iacute;as del mes de Junio de dos mil dieciocho, reunidas en la Sala de Acuerdo las Juezas de C&aacute;mara Alejandra Orbelli y Marina Isuani, no as&iacute; la Jueza Silvina Miquel, por encontrarse en uso de licencia, trajeron a deliberar para resolver en definitiva los autos N&ordm; 80.707/53.529 caratulados "HALPERN, EDMUNDO C/ BANCO CREDICORP COOP. LTDO P/ ORDINARIO", originarios del D&eacute;cimo Quinto Juzgado Civil, venidos a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto por el actor a fs. 595, contra la sentencia de fs. 589/591.</p>
 <p>Practicado el sorteo de ley, queda establecido el siguiente orden de estudio: Juezas de C&aacute;mara: Orbelli, Miquel, Isuani.</p>
 <p>En cumplimiento de lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 141 del C.P.C., se plantean las siguientes cuestiones a resolver.</p>
 <p>Primera cuesti&oacute;n: &iquest;Es justa la sentencia apelada? En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
 <p>Segunda cuesti&oacute;n: costas.</p>
 <p>Sobre la primera cuesti&oacute;n propuesta la Sra. Jueza de C&aacute;mara Alejandra Orbelli dijo:</p>
 <p>I. En primera instancia se sobresey&oacute; la demanda deducida por el Sr. Edmundo Rodolfo Halpern en contra de Banco Credicoop Coop. Ltdo., se impuso costas en el orden causado y se difiri&oacute; la regulaci&oacute;n de honorarios.</p>
 <p>En su sentencia, la Jueza de grado tuvo en cuenta que, los instrumentos acompa&ntilde;ados y la pericial contable de fs. 455 acreditan que el actor y su esposa, Silvia Do&ntilde;a, se constituyeron en deudores hipotecarios del Banco Credicoop por la suma de U$S 120.000, de la cual recibieron en ese acto la suma de U$S 12.300, mediante acreditaci&oacute;n en cuenta corriente, difiri&eacute;ndose el desembolso de la suma restante al cumplimiento de la operatoria acordada; es decir, conforme a la aprobaci&oacute;n de certificados de avance de obra que los deudores ten&iacute;an obligaci&oacute;n de presentar en las oportunidades y condiciones que describe la escritura respectiva. </p>
 <p>Valor&oacute; que, seg&uacute;n surge de las constancias de los autos 44.323, "BANCO CREDICOOP...EN JUICIO...P/CONC. PREV.P/ INCIDENTE DE REVISI&Oacute;N", la deuda originada en el contrato y la garant&iacute;a hipotecaria que de este deriva, fueron la base de verificaci&oacute;n del cr&eacute;dito con privilegio especial declarado admisible por el Juez concursal a favor del Banco Credicoop (fs. 449/459 del citado expte.) y percibido en su totalidad seg&uacute;n lo informado por el s&iacute;ndico, Cdor. Bonnano, en su presentaci&oacute;n de fs. 565.</p>
 <p>Refiri&oacute; que, la situaci&oacute;n del actor se vio modificada por la apertura de su concurso preventivo y posterior declaraci&oacute;n de quiebra, que el Juez concursal reconoci&oacute; la existencia del cr&eacute;dito en favor del accionado, teniendo en cuenta, no s&oacute;lo alternativas referidas al Sr. Halpern, sino tambi&eacute;n las vinculadas a la codeudora en cuyo proceso falencial fue tambi&eacute;n verificado el cr&eacute;dito del Banco Credicoop.</p>
 <p>Entendi&oacute; que, estos hechos posteriores a los que fundan la acci&oacute;n, excluyen de la causa la discusi&oacute;n acerca de la mora de los contratantes, reconociendo el Juez del concurso la exigibilidad del cr&eacute;dito reclamado por el Banco.</p>
 <p>Adujo que, en tales condiciones, la posibilidad de revalorizar el debate sobre las causas de la inejecuci&oacute;n del acuerdo y la consecuente imposici&oacute;n del resarcimiento de los da&ntilde;os al demandado si resultara culpable, pierde sustentaci&oacute;n f&aacute;ctica, en raz&oacute;n de causas sobrevinientes a la demanda.</p>
 <p>Consider&oacute; que dicha circunstancia impide la apreciaci&oacute;n del papel de las partes en la ejecuci&oacute;n del contrato, hecho central de la demanda de cumplimiento, y de la responsabilidad del moroso por los da&ntilde;os resultantes del incumplimiento culpable.</p>
 <p>II. A fs. 607/623 expresa agravios el actor.</p>
 <p>En primer lugar, plantea la nulidad de la sentencia apelada. Al respecto, manifiesta que la misma viola el principio de congruencia, al resolver la excepci&oacute;n de incumplimiento, que no fue planteada por la demandada, y tampoco menciona que corrobore la misma. A&ntilde;ade que, el pronunciamiento incurre en una falta de fundamentaci&oacute;n y omite la aplicaci&oacute;n de la normativa protectoria de los derechos del consumidor. Afirma que la resoluci&oacute;n en crisis contiene un vicio constructivo relacionado con su forma intr&iacute;nseca, al haber violado la garant&iacute;a de la defensa en juicio, y el principio de congruencia, al no resolver lo peticionado en la demanda, es decir, que determine el incumplimiento del banco y los da&ntilde;os y perjuicios que derivan del mismo. Refiere que, los vicios denunciados deben repararse, anulando la sentencia, en los t&eacute;rminos del art. 133 inc. IV y 141 inc. 1del C.P.C. Remarca que, los defectos enunciados son evidentes y groseros.</p>
 <p>En segundo lugar, se agravia por entender que el fallo de grado omite la valoraci&oacute;n de toda la prueba y no valora los hechos en su totalidad. Asevera que, la Jueza no analiz&oacute; las pruebas demuestran el incumplimiento deliberado del demandado a realizar los desembolsos del cr&eacute;dito hipotecario pactado; ni los hechos nuevos planteados aceptados a fs. 340, demostrativos de los nuevos da&ntilde;os y perjuicios ocasionados por dicho incumplimiento.</p>
 <p>Tilda de err&oacute;neo el razonamiento plasmado en el fallo atacado, seg&uacute;n el cual, el concurso y posterior quiebra del actor posteriores a los que hechos que fundan la acci&oacute;n , excluyen de la causa la discusi&oacute;n acerca de la mora de los contratantes. Dice que, por el contrario, el concurso y posterior quiebra integran la litis, ya que fueron oportunamente denunciados como hechos nuevos e incorporados a este expediente como prueba de los da&ntilde;os causados por el incumplimiento del demandado. Precisa que, la admisi&oacute;n de la verificaci&oacute;n del cr&eacute;dito hipotecario a favor del banco, la conclusi&oacute;n de la quiebra, con el remate del bien objeto de la garant&iacute;a hipotecaria, y el cobro por parte del demandado, de la totalidad de su cr&eacute;dito verificado, no excluyen la discusi&oacute;n en la presente causa, sobre los da&ntilde;os y perjuicios producidos por el incumplimiento contractual del mismo.</p>
 <p>Refiere que, el concurso y la quiebra no fueron un hecho aislado como -seg&uacute;n dice los toma la sentenciadora, sino que fueron consecuencias inmediatas del incumplimiento contractual del banco, de los desembolsos pactados, lo cual oblig&oacute; al actor a presentarse en concurso y posterior quiebra. Apunta que, &eacute;sta aseveraci&oacute;n fue probada, en especial, con el informe general del s&iacute;ndico, a fs.275/282 del expediente concursal, y toda la documentaci&oacute;n y prueba ya agregados y producidos en los presentes.</p>
 <p>En tercer lugar, se agravia de que -dice la Jueza no valor&oacute; los hechos ni la prueba, respecto del incumplimiento contractual y los da&ntilde;os ocasionados por dicho incumplimiento. Relata que, el actor firm&oacute; dos mutuos con garant&iacute;a hipotecaria con el banco demandado, por la primera compr&oacute; el terreno, y por la segunda iba a construir su vivienda familiar, que el banco demandado entreg&oacute; los adelantos para la compra del terreno, pero del segundo mutuo no cumpli&oacute; con las entregas, escud&aacute;ndose en diferentes motivos, y adujo tambi&eacute;n como defensa la crisis en que se encontraba el pa&iacute;s.</p>
 <p>La recurrente transcribe una parte importante de sus alegatos, donde detalla y valora las pruebas rendidas. Luego enumera las pruebas que, seg&uacute;n entiende, no se valoraron, entre las cuales menciona las siguientes:</p>
 <p>Escrito dirigido al gerente del Banco Credicoop, Coop, Sr. Blanco, recibido por &eacute;ste el 11/09/01 (Fs. 31), donde consta la entrega de toda la documentaci&oacute;n requerida para acceder al cr&eacute;dito motivo de la litis, planillas de c&oacute;mputo y presupuesto y cronograma de desembolsos, y las renuncias a las preferencias. Menciona que, cuando dice en la parte final dice que "toda la documentaci&oacute;n est&aacute; firmada por el propietario y el profesional responsable", demuestra que el banco recibi&oacute; la comunicaci&oacute;n del Sr. Halpern, respecto de quien iba a ser el profesional responsable que se encargar&iacute;a de llevar adelante la construcci&oacute;n de la vivienda familiar. Destaca que, la fecha de entrega de documentaci&oacute;n (11/09/01) es anterior a la firma del mutuo con garant&iacute;a hipotecaria, de fecha 12/12/01 y que al entregar toda la documentaci&oacute;n, el ya hab&iacute;a cumplido con todo los requisitos solicitados por el banco, previo a la firma, fs. 31. Argumenta que, el incumplimiento de la cl&aacute;usula 13&deg;, esgrimida como defensa de la demandada, no existe y que esto fue probado con la entrega de la documentaci&oacute;n (fs. 31)</p>
 <p>Cuadro comparativo de mayores costos en que incurri&oacute; el actor por el incumplimiento del demandado (fs. 32)</p>
 <p>Facturas por compra de materiales que hizo el Sr. Halpern desde el inicio de la obra hasta su paralizaci&oacute;n. Alude a que, el Sr. Halpern solicit&oacute; a la empresa El Destino S.A., que realizara la compra de varios materiales para la construcci&oacute;n de su vivienda familiar, y que, como el banco no cumpli&oacute; con los desembolsos, el Sr. Halpern no puedo devolver el dinero y en virtud de ello, aquella empresa verific&oacute; su cr&eacute;dito en el Expte. 43.065. (fs. 73/175).</p>
 <p>Absoluci&oacute;n de posiciones del representante del Banco Credicoop Ernesto Blanco, donde reconoce la recepci&oacute;n de la C.D. 36S60715AR, por la cual se emplaza al banco a cumplir los desembolsos adeudados, y reconoce que el banco no ofreci&oacute; ning&uacute;n acuerdo al actor.</p>
 <p>Absoluci&oacute;n del actor, en la cual, responde que si notific&oacute; al demandado la empresa constructora que contrat&oacute;, niega haberse encontrado en un pr&eacute;stamo personal a sola sola firma, contratada con el demandado, y responde que se obtuvo la renuncia expresa del constructor. (fs. 268)</p>
 <p>Hecho nuevo (fs. 283), la presentaci&oacute;n personal en concurso preventivo, autos n&deg; 43.065, en el cual consta la fecha presunta del inicio de cesaci&oacute;n de pagos, en octubre de 2.002, como inmediata consecuencia de los incumplimientos del Banco Credicoop, al no realizar los desembolsos del pr&eacute;stamo acordado. Hecho nuevo de fs. 287/306, e incorporaci&oacute;n de prueba del mismo, manifestando un nuevo da&ntilde;o consecuencia directa producida por el incumplimiento del Banco.</p>
 <p>Denuncia de la quiebra del actor (fs. 331/335), presentaci&oacute;n del s&iacute;ndico Jos&eacute; Corcull designado en los autos N O 43.065 (fs. 338)</p>
 <p>Testimonio del ingeniero Villanueva, en donde -dice reconoce el informe que demuestra que resta un 61 % de obra para terminar; que las fotos de la obra en construcci&oacute;n de fs. 26/29 pertenecen a la obra del Sr. Halpern; que Villanueva entreg&oacute; documentaci&oacute;n firmada previo a la firma del mutuo y que el actor la entreg&oacute; al banco para el otorgamiento del cr&eacute;dito. Subraya el apelante que, estos dichos prueban que el Banco Credicoop sab&iacute;a de los avances de obra y del estado de la misma y asimismo decidi&oacute; no cumplir, y que la obra se realiz&oacute; con dinero del Sr. Halpern, ya que el banco no cumpli&oacute; los desembolsos.</p>
 <p>Testimonio del Sr. Luis Trombetta, y del Sr. Oscar Antonio, que -refiere acreditan el proceso interminable que atraves&oacute; Halpern, de ir una tras otra vez al banco en b&uacute;squeda de soluciones; que la obra se inici&oacute; y se construy&oacute; con dinero propio, hasta que el incumplimiento del banco lo oblig&oacute; a presentarse en concurso y posterior quiebra.</p>
 <p>Testimonio del Sr. Jos&eacute; Luis Gonz&aacute;lez, quien constata el incumplimiento del Banco Credicoop, no s&oacute;lo en el pr&eacute;stamos del actor, sino tambi&eacute;n en otros cr&eacute;ditos otorgados por dicha instituci&oacute;n a otros particulares; y que el Sr. Halpern reiteradamente acudi&oacute; al banco en b&uacute;squeda del cumplimiento del contrato en forma infructuosa.</p>
 <p>Testimonio del Sr. Felipe Lamas, del cual se extrae la fecha de inicio de la obra, que se paraliz&oacute; habiendo quedada construida la obra gruesa y que el Banco Credicoop estaba al tanto de los avances, porque mando a personal a certificar los mismos.</p>
 <p>Informe de la direcci&oacute;n de Registros P&uacute;blicos a fs. 481 titularidad del inmueble del Sr. Halpern ; y matr&iacute;cula de la propiedad, las hipotecas y embargos de fs, 483.</p>
 <p>A fs. 499 contesta el oficio la escribana Carrascosa, acompa&ntilde;ando un informe de gastos calculados en base a lo que hist&oacute;ricamente se ha practicado en casos semejantes.</p>
 <p>AEV n&deg; 2558, autos 44.323, "Banco Credicoop. Coop. en J: 43065 Halpern Edmundo Rodolfo p/ conc. Prev. p/ Inc. de Revisi&oacute;n p/ incidente"; y autos 47.577, Corcull Jos&eacute; c/ Banco Credicoop Coop. Ltdo. p/o en J: 43065 Halpern p/C.P. y 44.071 Do&ntilde;a Silvia Susana...p/o p/ Incidente".</p>
 <p>Cuestiona en especial la valoraci&oacute;n de la pericia contable de fs. 455, realizada por el Contador Abaca. Destaca de la misma que: informa que el Dr. Becerra Nicol&aacute;s, representante de la entidad crediticia, le contest&oacute; las preguntas de la pericia contable en forma escrita, pero que no pudo acceder a ning&uacute;n registro bancario, pese a haber solicitado su compulsa (nota del 26/09/12, recibida por el Banco Credicoop); que dentro de los puntos que se solicitaban del Banco, estaba el punto 7, que no fue contestado por el demandado, para que dijera la fecha a partir de la cual, el Sr. Halpern se encuentra en mora por cualquier obligaci&oacute;n con el Banco, a lo cual respondi&oacute; que no tuvo acceso a la documentaci&oacute;n que tiene el Banco, respecto del Sr. Halpern, y en consecuencia, no puede determinar con exactitud si ten&iacute;a otros productos en la entidad, ni en qu&eacute; situaci&oacute;n se encontraban los mismos, adem&aacute;s de los mencionados en estos autos. Que a fs. 468 vuelta, dice que el hecho de tener saldo deudor en la cuenta corriente, no implica necesariamente que est&eacute; en mora el cliente con el banco, se debe tener acceso al contrato firmado para girar en descubierto, en donde figuran plazos y tasas, etc. pero, esos documentos no le fueron suministrados a pesar de que banco fue requerido de ello, teniendo como &uacute;nica fuete de compulsa los extractos bancarios (mes 03/02) en donde se puede determinar la existencia de un acuerdo. El actor considera que, de tal manera, el banco no ha probado la mora aludida.</p>
 <p>Luego, se refiere especialmente al expediente n&deg; 43.065, "Halpern Edmundo Rodolfo p/ Conc. Prev. (HOY QUIEBRA), y manifiesta que, en el mismo se puede observar: 1) La supuesta fecha de mora denunciada en el expediente es posterior (10/07/2.003 y 03/03/2.003) a la supuesta fecha de mora denunciada por el mismo Bco. Credicoop en la contestaci&oacute;n de demanda (fs. 241 de los presentes), el 02/03/2.002. Alega al respecto que, el demandado cambia la fecha de la supuesta mora, porque no la tiene clara, porque no existe, o porque la fecha denunciada en el concurso preventivo pondr&iacute;a de manifiesto que el banco hab&iacute;a incumplido previamente y quedado en mora desde fecha 18/07/2.002, cuando el Halpern env&iacute;o la CD de fs. 34. 2) acta de constataci&oacute;n de fs. 234. solicitada por el Sr. Halpern, donde se puede ver la voluntad de pago del mismo, para seguir cumpliendo con las obligaciones que hab&iacute;a contra&iacute;do con el Banco, a&uacute;n despu&eacute;s de haber iniciado contra &eacute;ste el presente juicio. 3) Sentencia de quiebra de fs. 293/294, del 15/03/2.006. 4) Los contratos de locaci&oacute;n que el Sr. Halpern ha firmado, cumplido y pagado con motivo de verse obligado a alquilar, por no haber podido terminar la casa familiar que empez&oacute; a construir 610/621). 5) Detalle de todos los recibos de pago de alquileres y contratos originales de locaci&oacute;n que se encuentran en la caja de seguridad del Primer Juzgado Concursal, como pertenecientes a este AEV. (fs. 221) 6) Informe final del s&iacute;ndico de fs. 747, donde manifiesta el reclamo de Dalvian S.A. por expensas y otros conceptos adeudados (art 240 LCQ) cuya suma asciende a $ 252.335,45, y aconseja el pago por considerarlo gastos de justicia y conservaci&oacute;n, que se encuentra previsto para su pago con los fondos del remate de la obra en construcci&oacute;n. Solicita que solicito que se tenga en cuenta al momento de sentenciar, valor&aacute;ndolo como parte del da&ntilde;o sufrido por el actor, por el incumplimiento del Banco y dice que a actualmente el importe se encuentra pago. 7) Informe final unificado de fs. 768/774, de las quiebras de Edmundo Halpern y de su esposa Silvia Do&ntilde;a, donde los dos &uacute;nicos bienes que pose&iacute;an los esposos fueron rematados, y por ellos se pag&oacute; en conjunto la suma de $ 1.709.504,50.</p>
 <p>Pone en relieve que, a fs. 533 se agrega el AEV, Expte. N&deg; 168.430 "Halpern Edmundo Rodolfo c/ Banco Credicoop Coop. Ltdo", del Segundo Juzgado de Paz Letrado, del cual surge que, el actor inici&oacute; el 18/9/2.003 una consignaci&oacute;n judicial porque el Banco Credicoop no quiso recibir los pagos correspondientes a los meses de agosto y septiembre de 2.003, atinentes a las cuotas del mutuo con garant&iacute;a hipotecaria pasado ante escritura p&uacute;blica n o 6, de Notaria Liliana Guardia, titular del registro n&uacute;mero 293 de capital (cr&eacute;dito para compra del terreno). Recalca que, en la absoluci&oacute;n de posiciones se observa que el Sr. Halpern pact&oacute; con el Banco Credicoop otros vencimientos, pagando intereses de todo tipo, y que tal hecho ocurri&oacute; sostenidamente a lo largo de m&aacute;s de un a&ntilde;o. Interpreta que, esto demuestra que el Banco fue contra sus propios actos y abusando de su derecho, cobrando intereses por la demora en los pagos hasta que sin aviso se niega a recibirlos para encontrar una excusa para justificar su incumplimiento en el pr&eacute;stamo pasado en la escritura p&uacute;blica N&ordm; 199.</p>
 <p>Como conclusi&oacute;n, manifiesta que: 1) La sentencia no valor&oacute; correctamente los hechos ni la prueba que demuestra los da&ntilde;os sufridos por el actor, en directa relaci&oacute;n con el incumplimiento contractual del Banco, que lo asfixi&oacute; financieramente, alegando una mora e incumplimientos inexistente. 2) La mora del Banco surge de la intimaci&oacute;n cursada mediante C.D de fs. 34, reconocida por el Gerente a fs. 265, respondida extempor&aacute;neamente, en donde se reconoce que no es posible seguir con el curso de los desembolsos pactados, debido a que la situaci&oacute;n del pa&iacute;s y del sistema financiero se han visto modificadas.</p>
 <p>Plantea que, la conducta del demandado viola la buena fe contractual, el principio de conservaci&oacute;n de los contratos, el deber de informaci&oacute;n y otros tantos derechos amparados por LDC, por lo cual, debe hacerse hacer lugar al da&ntilde;o punitivo solicitado en los alegatos.</p>
 <p>Por &uacute;ltimo, se agravia de la imposici&oacute;n de costas en el orden causado. Entiende que, debi&oacute; hacer lugar a la demanda con costas al demandado, condenado al mismo al pago integral de los da&ntilde;os y perjuicios derivados del incumplimiento, incluyendo todos los desembolsos de las cuotas a cargo del Banco no cumplidos, en un solo pago &iacute;ntegro y de plazo vencido, con m&aacute;s sus mayores costos, gastos, intereses da&ntilde;o compensatorios y punitorios iguales a los pactados, punitivo, costos y costas judiciales.</p>
 <p>III. A fs. 624 y 625, se notific&oacute; el traslado de la expresi&oacute;n de agravios al demandado Banco Credicoop, y al s&iacute;ndico de los autos n&deg; 43.065, "Halpern, Edmundo p/ Conc. Prev.(Hoy Quiebra), quienes no contestan.</p>
 <p>IV. A fs. 627 y 633 dictamina en esta segunda instancia el Sr. Fiscal de C&aacute;maras.</p>
 <p>V. La soluci&oacute;n.</p>
 <p>a. Procede en primer t&eacute;rmino analizar el planteo de nulidad de la sentencia que interpuso el accionado en la alzada (art. 141 inc. III del C.P.C.). A tal fin recuerdo que en nuestra ley procedimental el recurso de nulidad ha perdido autonom&iacute;a y ha quedado absorbido por el recurso de apelaci&oacute;n. Eso es lo que establece el art. 133 inc. IV del referido ordenamiento cuando admite que por la v&iacute;a indicada se repare los agravios ocasionados por defectos de procedimiento no convalidados o en la sentencia. La nulidad, entonces, puede canalizarse por la v&iacute;a de la apelaci&oacute;n, aunque el referido carril impugnativo s&oacute;lo queda habilitado si se cumplen ciertos par&aacute;metros de aplicaci&oacute;n restrictiva, que tambi&eacute;n indican, en contraposici&oacute;n, que siempre que el vicio pueda sanearse por el camino de la apelaci&oacute;n deber&aacute; evitarse la anulaci&oacute;n (CC1, 07/08/2012, autos N&ordm; 84.455/42.767, caratulados: "Genoud, Miguel Carlos y ots. c/ Aguirre Cano, Carlos Ram&oacute;n y ots. p/ divisi&oacute;n de condominio", doctrina y jp. citadas).</p>
 <p>El recurso de nulidad se encuentra &iacute;nsito en el recurso de apelaci&oacute;n en tanto no tiene autonom&iacute;a en nuestro sistema adjetivo y queda absorbido por la apelaci&oacute;n. La nulidad procesal es la ineficacia del acto por defecto de sus elementos esenciales, que le impiden cumplir con sus fines, siendo su objeto y fin el resguardo de una garant&iacute;a constitucional, lo que permite limitar estrictamente las nulidades a los casos de indefensi&oacute;n y aseverar que no existen nulidades absolutas porque todas son convalidables.</p>
 <p>El recurso de nulidad comprende agravios ocasionados por defectos en el procedimiento no convalidados o en la sentencia.</p>
 <p>Los defectos en la sentencia abarcan los vicios de forma y los de contenido. Los vicios intr&iacute;nsecos en principio no dan lugar a una declaraci&oacute;n de nulidad, debiendo aplicarse un criterio restrictivo y limitarse su procedencia exclusivamente a los casos en que el vicio no puede ser subsanado mediante la apelaci&oacute;n. Ello ocurre, por ejemplo, cuando existe d&eacute;ficit en la constituci&oacute;n del tribunal (juez incompetente), ausencia total de fundamentos, violaci&oacute;n de lo establecido en el art. 1101 del C.C., falta de firma, etc&eacute;tera. En los defectos de contenido Podetti incluye los supuestos de omisiones, las extralimitaciones o decisiones que exceden el litigio y los vicios o err&oacute;nea calificaci&oacute;n de las cuestiones litigiosas o del derecho aplicable y la falta de concordancia entre los fundamentos y la parte dispositiva. Todos afectan la justicia del pronunciamiento y considera que, en principio, resulta natural que se omita la invalidaci&oacute;n, debiendo restituirse la justicia mediante la revocaci&oacute;n o modificaci&oacute;n del pronunciamiento defectuoso. Las omisiones pueden ser de pronunciamiento, de fundamentaci&oacute;n o de consideraci&oacute;n de hechos o citas legales. Las omisiones de pronunciamiento s&oacute;lo justifican la nulidad cuando son graves; las de fundamentaci&oacute;n s&oacute;lo dan lugar a la nulidad cuando son totales y las de consideraci&oacute;n de hechos o pruebas deben ser subsanadas mediante la apelaci&oacute;n. Las extralimitaciones del decisorio pueden derivar del tratamiento de cuestiones no planteadas, de cuestiones planteadas extempor&aacute;neamente y de cuestiones planteadas, pero en menor extensi&oacute;n. En los dos primeros casos debe declararse la nulidad de la resoluci&oacute;n dictada y en el restante corregirse el defecto mediante la apelaci&oacute;n. En el &uacute;ltimo supuesto de defectos de contenido, s&oacute;lo procede la nulidad cuando existe cambio o err&oacute;nea calificaci&oacute;n de las cuestiones litigiosas, pues evidentemente el pronunciamiento versa sobre una cuesti&oacute;n ajena a la litis y por ende es extra petita. Los supuestos de falta de concordancia entre los fundamentos y la parte resolutiva deben ser subsanados mediante la interposici&oacute;n del pertinente recurso de aclaratoria y si no se corrigen, deben ser enmendadas mediante el pertinente recurso de apelaci&oacute;n. ((Podetti, Ramiro, Tratado de los Recursos, Ediar, Bs. As., 1958, p&aacute;g. 241 y ss.).</p>
 <p>Este Cuerpo reiteradamente ha sostenido que el repertorio de irregularidades que puede afectar la validez de las resoluciones judiciales y que autorizan, en principio, la declaraci&oacute;n de nulidad, es basto. Esas fallas pueden consistir en la omisi&oacute;n de la fecha en que es dictada la resoluci&oacute;n (si tal defecto ocasiona un perjuicio a las partes), en el error sobre el nombre de las partes que imposibilita la ejecuci&oacute;n de lo decidido, en el pronunciamiento sobre cuestiones no planteadas o articuladas extempor&aacute;neamente o bien en la omisi&oacute;n de pronunciamiento sobre puntos esenciales y en la falta de fundamentos, aunque, en este caso, s&oacute;lo la ausencia total de fundamentos determina la nulidad de la resoluci&oacute;n, ya que la fundamentaci&oacute;n insuficiente es reparable por v&iacute;a de la apelaci&oacute;n (3/04/2012, causa n&ordm; 118.322/44.009 caratulados: "Videla, Mauricio Andr&eacute;s c/ Farrando, Rosario del Carmen p/ desalojo" ; 05/09/2013, causa n&deg; 44540 Teixidor, Mar&iacute;a Eugenia y otros c/ Contreras, Francisco Andr&eacute;s p/ acci&oacute;n posesoria LS 185).</p>
 <p>Lo que en todo caso debe sin embargo quedar en claro es que, la declaraci&oacute;n de nulidad de la sentencia requiere, por regla, que se compruebe la existencia de una irregularidad manifiesta y grave, generadora de indefensi&oacute;n y que sea, como dije, insusceptible de repararse mediante el recurso de apelaci&oacute;n. Esa es, finalmente, la concepci&oacute;n en la que se enrola la Suprema Corte provincial cuando sostiene que el vicio de incongruencia se vincula estrechamente al derecho de defensa en juicio y que, en consecuencia, "no corresponde anular la decisi&oacute;n por incongruente si no se acredita real ataque al derecho de defensa y, a la inversa, corresponde hacerlo si esa garant&iacute;a constitucional ha sido violada" (20/12/2006, causa n&deg; 86.613, caratulada: "La Mercantil Andina C&iacute;a. de Seg. en j&deg;: 80.177/29.344 Alcaraz, Marta A. en j&deg; 73.222, Mart&iacute;nez, Arturo N. y ot. c/ Carabajal, Claudio F. y ot. p/ b.l.s.g. s/ ej. de sentencia s/ inc. cas.", entre otras).</p>
 <p>En sentido coincidente la jurisprudencia nacional ha se&ntilde;alado que la procedencia del recurso de nulidad posee car&aacute;cter excepcional y debe ser de interpretaci&oacute;n estricta (CNCiv. Com. Fed. Sala II, 25/6/98, LL l998E471; CCivCom. Rosario, Sala IV, l6/4/99, Rep LL, 2002170,n&deg; 25 y LLLit., 2000534; CCiv ComLab. Venado Tuerto, 4/4/97, LL l999B819). La nulidad de la sentencia debe ser interpretada con criterio restrictivo y declararse s&oacute;lo cuando los hipot&eacute;ticos vicios no puedan subsanarse al momento de considerar el recurso de apelaci&oacute;n (CNCiv.Com.Fed. Sala III, 12/9/96, LL l997B804). Como consecuencia de la absorci&oacute;n del recurso de nulidad por el de apelaci&oacute;n, si el agravio puede ser reparado por el tribunal de segunda instancia corresponde modificar el pronunciamiento antes de decretar su nulidad (CNCiv., Sala J, 15/07/98, LL 1998F636).</p>
 <p>La mera menci&oacute;n al derecho invocado y la cita de la norma procesal son evidentemente insuficientes para cumplimentar la exigencia legal de fundamentaci&oacute;n, pues ello lesiona el derecho de defensa del litigante afectado por dicha resoluci&oacute;n al impedirle saber en qu&eacute; se bas&oacute; el sentenciante para ordenar el lanzamiento. Sin embargo, esta ausencia de fundamentaci&oacute;n, puede y ser&aacute; subsanada en esta instancia ya que "el examen que corresponde efectuar a la alzada ante la apelaci&oacute;n de la resoluci&oacute;n que concede una medida cautelar consiste en examinar si se han observado los requisitos que hacen a su procedencia pues la revisi&oacute;n de tales medidas supone el an&aacute;lisis de la misma plataforma f&aacute;ctica tenida en cuenta en la instancia de origen". (C&aacute;mara Federal de Apelaciones de Corrientes, 2001/02/06, "U.N.N.E. c. Estado nacional", L.L. Litoral, 20011310, con nota de Alejandro R. Retegui) (CC 1&deg; autos N&deg; 44184/124108 "Pino Alicia Mariana y ots. en J. 121992 "Pino Tapia Jos&eacute; Mariano por Sucesi&oacute;n" 13/11/2012, entre otros).</p>
 <p>Conforme al estudio de la causa y constancias de autos entiendo que no corresponde declarar la nulidad del fallo reca&iacute;do en primera instancia ya que la violaci&oacute;n del principio de congruencia alegada por el actor puede ser subsanado por el recurso de apelaci&oacute;n interpuesto.</p>
 <p>b. En forma previa cabe recordar que tanto la Suprema Corte de Justicia de la Naci&oacute;n como la doctrina tienen dichos que los jueces no est&aacute;n obligados a analizar todas y cada una de las argumentaciones de las partes, sino tan s&oacute;lo aqu&eacute;llas que sean conducentes y posean relevancia para decidir el caso (ver Corte Sup., Fallos: 258:304; 262:222; 265:301; 272:225; FASSI YA&Ntilde;EZ, "C&oacute;digo Procesal Civil y Comercial de la Naci&oacute;n, Comentado, Anotado y Concordado", T&deg; I, p. 825; FENOCCHIETO ARAZI, "C&oacute;digo Procesal Civil y Comercial de la Naci&oacute;n. Comentado y Anotado", T 1, p. 620). Asimismo, en sentido an&aacute;logo, tampoco es obligaci&oacute;n del juzgador ponderar todas las pruebas agregadas, sino &uacute;nicamente las que estime apropiadas para resolver el conflicto (art. 386, in fine, del ritual; Corte Sup., Fallos: 274:113; 280:3201; 144:611).</p>
 <p>Considero pertinente aclarar tambi&eacute;n, que los jueces no se encuentran obligados a ponderar una a una exhaustivamente las pruebas agregadas a la causa, sino s&oacute;lo aquellas que consideren conducentes para fundar sus conclusiones, ni tampoco a tratar todas las cuestiones, ni analizar los argumentos utilizados, que a su juicio son decisivos. (Tercera C&aacute;mara de Apelaciones en lo Civil y Comercial de Mendoza, expte. N&deg; 122.215, "Ochoa - Jurado p/Da&ntilde;os y perjuicios", 19/11/1.990, LS 066 - 020; Quinta C&aacute;mara de Apelaciones en lo Civil y Comercial de Mendoza, 17/12/1.999, expte. N&deg; 4.290, "Rodr&iacute;guez, Manuel y ot. c/Liliana Cilia y ot. p/Da&ntilde;os y Perjuicios", LS 013 - 385); agrego que, en este orden de ideas, aunque en el marco de la t&eacute;cnica propia de los recursos extraordinarios, la Corte de la Provincia ha dicho que "el juez es soberano para decidir y definir cu&aacute;les elementos de juicio apoyan la decisi&oacute;n, no est&aacute; obligado a considerar todos los medios rendidos, sino s&oacute;lo los elementales para fundar apropiadamente la decisi&oacute;n, seg&uacute;n el principio de la sana cr&iacute;tica racional y el juego de las libres convicciones. S&oacute;lo le est&aacute; vedado apoyarse en las &iacute;ntimas convicciones. Existe omisi&oacute;n de prueba decisiva, cuando se ha ignorado, olvidado o preterido un medio de prueba y que ese olvido o no consideraci&oacute;n tenga tal entidad, que de haberlo evaluado, la decisi&oacute;n hubiese sido sustancialmente diferente en la soluci&oacute;n del conflicto". (Suprema Corte de Justicia de Mendoza, Sala I, 30/10/2.007, expte. N&deg; 89.253, "Civelli, N&eacute;stor Hugo en J&deg; 109.529/38.442 Civelli, N&eacute;stor Hugo c/Bradagnolo, Adri&aacute;n P/Da&ntilde;os y Perjuicios S/Inc.", LS 382 - 241).</p>
 <p>Mencionar&eacute; que fundamentar&eacute; la presente en las conclusiones del dictamen de Fiscal&iacute;a de C&aacute;mara obrante a fs. 633/635 el cual se comparte plenamente.</p>
 <p>En las presentes actuaciones el actor Edmundo Halpern interpone en fecha 25/11/2002 demanda por cumplimiento de contrato y da&ntilde;os y perjuicios en contra del Banco Credicoop Cooperativa Limitada. El objeto de la misma era el incumplimiento de la entidad financiera de las obligaciones asumidas en el contrato de mutuo con garant&iacute;a hipotecaria celebrado el 12/12/2001, reclamando asimismo un resarcimiento en concepto de da&ntilde;os y perjuicios.</p>
 <p>Durante el desarrollo de la etapa probatoria en las presentes actuaciones al actor le fue abierto el concurso preventivo y luego declarada la quiebra, raz&oacute;n por lo que tom&oacute; intervenci&oacute;n el s&iacute;ndico de la falencia. En el marco del proceso universal el Banco Credicoop CL isinu&oacute; en el pasivo la pretensa acreencia resultante del mutuo con garant&iacute;a hipotecaria. Dicha acreencia despu&eacute;s de varias etapas procesales result&oacute; verificada parcialmente.</p>
 <p>Previo a dictar sentencia en las presentes actuaciones, toma intervenci&oacute;n el s&iacute;ndico y a fs. 565 informa que en el expediente falencial se aprob&oacute; el proyecto de distribuci&oacute;n presentado por Sindicatura. En dicha distribuci&oacute;n el Banco Credicoop Coop. Ltda es acreedor verificado y declarado admisible de un cr&eacute;dito hipotecario con privilegio especial y otro quirografario, habiendo percibido en el mes de enero de 2017 la totalidad de ambos cr&eacute;ditos.</p>
 <p>En funci&oacute;n de ese informe y del reconocimiento por el juez concursal de la deuda de Halpern con el banco la juez de grado decidi&oacute; el sobreseimiento de la acci&oacute;n.</p>
 <p>La decisi&oacute;n de la magistrada resulta acertada en resguardo de la cosa juzgada concursal conforme las previsiones del art&iacute;culo 37 LCQ.</p>
 <p>Al haberse el actor presentado en concurso preventivo luego de formulada la demanda y declarada posteriormente su quiebra, proceso donde el banco accionado se insinu&oacute; en el pasivo, esgrimiendo entre otras acreencias la resultante de la operaci&oacute;n por U$S 120.000, con garant&iacute;a hipotecaria formalizada mediante escritura n&deg; 199 de la Escribana Anah&iacute; Carrascosa de Granata; la cual fue motivo de un amplio debate al tiempo de la tramitaci&oacute;n del recurso de revisi&oacute;n deducido por la entidad financiera a partir del rechazo inicial de la pretensi&oacute;n en el &aacute;mbito en el que fue planteado y merituado las posiciones de las partes en cuento a las causas de inejecuci&oacute;n del acuerdo y por consiguiente el estado de mora de los contratantes, dicha sentencia (firme) declara verificado el cr&eacute;dito y el privilegio, hace cosa juzgada material.</p>
 <p>Ello implica que lo resuelto por el juez deviene en inmutable e irrevisable en otro procedimiento judicial, de all&iacute; que se pregone como caracter&iacute;stica la estabilidad definitiva del decisorio y no s&oacute;lo para el proceso donde fue dictada.</p>
 <p>En las presentes actuaciones la pretensi&oacute;n refiere a una demanda por cumplimiento de contrato y/o da&ntilde;os y perjuicios en contra del banco demandado, respecto de una relaci&oacute;n obligacional que ha sido materia de juzgamiento por el Juez Concursal, dicha resoluci&oacute;n hace cosa juzgada material, resultando oponible al actor en autos.</p>
 <p>El proceso de verificaci&oacute;n se considera como un procedimiento pleno de conocimiento, con debido contradictorio, en el cual se plantearon las cuestiones que pretenden debatirse en autos, dictada la sentencia en sede concursal referida a dicha relaci&oacute;n obligacional, dicha resoluci&oacute;n resulta irrevisable, por ello resulta inconciliable con el agravio referido a la falta de juzgamiento sobre el fondo de lo planteado en autos por lo que luce acertado lo resuelto por la juez de grado en resguardo de la cosa juzgada concunrsal (art. 37 LCQ).</p>
 <p>"La determinaci&oacute;n y depuraci&oacute;n del pasivo tiene significativa importancia en el proceso concursal, pues con la etapa de convocatoria a los acreedores se permite la integraci&oacute;n del pasivo, individualizando a los acreedores concurrentes. La etapa verificatoria permite declarar la calidad de un acreedor como leg&iacute;timo no s&oacute;lo frente al deudor sino tambi&eacute;n frente a los dem&aacute;s acreedores. La Ley 24522, regula el proceso de verificaci&oacute;n, que no se cierra con la sentencia del art. 36, pudiendo ser revisada a petici&oacute;n del interesado art 37, constituyendo un remedio procesal cuya finalidad est&aacute; enderezada a obtener un nuevo debate, asegurando el debido proceso legal, la decisi&oacute;n que recae en el mismo pone fin a la cuesti&oacute;n y produce los efectos de la cosa juzgada, salvo que se abra la v&iacute;a del recurso extraordinario local." (SCJ Mza LS423024).</p>
 <p>Meritando las presentes actuaciones y compartiendo lo dictaminado por el Ministerio Fiscal, se concluye que la decisi&oacute;n de la juez de grado se ajusta a las constancias de la causa raz&oacute;n por lo cual debe ser confirmada y sella la suerte adversa del recurso en trato.</p>
 <p>As&iacute; voto.</p>
 <p>La Jueza de C&aacute;mara Marina Isuani adhiere, por sus fundamentos, al voto que antecede.</p>
 <p>Sobre la segunda cuesti&oacute;n propuesta la Sra. Juez de C&aacute;mara Alejandra Orbelli dijo:</p>
 <p>Las costas de alzada deben imponerse al apelante vencido (arts. 35 y 36 del C.P.C.).</p>
 <p>As&iacute; voto.</p>
 <p>La Jueza de C&aacute;mara Marina Isuani adhiere, por sus fundamentos, al voto que antecede.</p>
 <p>Con lo que se dio por concluido el presente acuerdo dict&aacute;ndose sentencia, la que en su parte resolutiva dice as&iacute;:</p>
 <p>SENTENCIA</p>
 <p>Y VISTOS: lo que resulta del acuerdo precedente, el Tribunal </p>
 <p>RESUELVE:</p>
 <p>1&deg;. Desestimar el recurso de apelaci&oacute;n de fs. 595 y en consecuencia confirmar en todas sus partes la sentencia del fs. 589/591. </p>
 <p>2&deg;. Costas en la alzada al apelante vencido (arts. 35 y 36 C.P.C.).</p>
 <p>3&deg;. Diferir la regulaci&oacute;n de honorarios hasta que la misma sea practicada en primera instancia.</p>
 <p>NOTIF&Iacute;QUESE. BAJEN.</p>
 <p>Dra. Aljandra Orbelli - Dra. Marina Isuani.</p>
 <p>Se deja constancia que la presente resoluci&oacute;n es firmada por dos magistradas atento a encontrarse de licencia la Dra. Silvina Miquel (ART. 88 Ap. III del C.P.C., Ley 3800).</p>

</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
////var ide = '<?php //echo $edi; ?>';
////alert(ide);
//
//function $(element) {
//	var element = document.getElementById(element);
//  	return element;
//}
//
//
//if('<?php echo $edi; ?>'=="ij"){$('sumarios').style.backgroundColor="#f4f9fd"; }
//
//
//var Divs = $('ediOrigen').getElementsByTagName('DIV');
//var i;
//var id;
//for(i=0; i < Divs.length; i++) {
//   id = Divs[i].id; //alert(id);
//   if('<?php echo $edi; ?>' != id){
//   		borraHijos($(id));
//   }
//}
//
//$('<?php echo $edi; ?>').style.display = "block";
//
//
//function borraHijos(node){	
//    if (!node) return;
//	node.innerHMTL = '';
//    while(node.hasChildNodes()){
//        borraHijos(node.firstChild);
//        node.removeChild(node.firstChild);
//    }
//}
//

</script>

</body>
</html>
