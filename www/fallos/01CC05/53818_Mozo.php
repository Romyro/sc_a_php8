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
<title>Mozo</title>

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
	<div class="expediente">Mozo, Miguel &Aacute;ngel vs. Mobilia, Mar&iacute;a Graciela y otros s. Ejecuci&oacute;n de honorarios</div>
	<div class="fecha">11/12/2018</div>
	<div class="tribunal">Quinta C&aacute;mara en lo Civil, Mendoza </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1613/19</span></p>	
			<div class="sumarios">
				<h4>Procesos de ejecuci&oacute;n - Juicio ejecutivo - Excepciones - Improcedencia - Ejecuci&oacute;n de honorarios</h4>
				<p>Devienen improcedentes las excepciones deducidas por los demandados &uacute;nicamente dirigidas a impugnar la suma correspondiente a la actualizaci&oacute;n del monto de honorarios regulados al ejecutante, la cual, si bien se encontraba entre las que pretend&iacute;a ejecutar el actor, no fue incluida en el requerimiento de pago ordenado en el auto de mandamiento, que s&oacute;lo admiti&oacute; como monto a ejecutar la suma nominal que le fue regulada en concepto de honorarios al perito contador accionante, mientras que el monto estimado por aqu&eacute;l como &quot;actualizaci&oacute;n&quot; s&oacute;lo fue tenido en cuenta, provisoriamente, para determinar el monto del embargo preventivo ordenado para el caso que los ejecutados no pagasen al momento de ser requeridos a ello.</p>
				<h4>Procesos de ejecuci&oacute;n - Juicio ejecutivo - Excepciones - Improcedencia - Ejecuci&oacute;n de honorarios</h4>
				<p>En un proceso de ejecuci&oacute;n de honorarios, resulta irrelevante formular excepciones en relaci&oacute;n al monto por el cual, en forma estimativa y provisoria, el tribunal orden&oacute; trabar embargo, para el caso de que los deudores, una vez requeridos de pago, no lo satisfagan, en primer lugar, por su naturaleza ejecutiva, &eacute;ste s&oacute;lo se encuentra destinado a asegurar la eficacia de la ejecuci&oacute;n en tr&aacute;mite; y en segundo lugar, porque en el caso de que dicho embargo se hubiese hecho efectivo, el mecanismo procesal correspondiente para cuestionar el alcance de esa decisi&oacute;n es el establecido por el art. 236, CPC de Mendoza.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->


		
<div id="texto" class="datos">
	<p>&nbsp;<br><b>Texto completo</b></p>
	<p>En la Ciudad de Mendoza, a los once d&iacute;as del mes de diciembre del a&ntilde;o dos mil dieciocho, se re&uacute;nen en Acuerdo los Ministros de la Excma. C&aacute;mara Quinta de Apelaciones en lo Civil, Comercial, Minas, de Paz, y Tributario de la Primera Circunscripci&oacute;n Judicial, las Dras. Cecilia Landaburu, Beatriz Moureu y Mar&iacute;a Luz Coussirat, y trajeron a deliberaci&oacute;n los autos n&deg; 260.782/53.818 caratulados: "MOZO, Miguel &Aacute;ngel c/ MOBILIA, Mar&iacute;a Graciela - ANGELONI, Natalia Yamila - ANGELONI, Jonathan Andr&eacute;s - ANGELONI, Franco Exequiel - ANGELONI, Dante Omar - ANGELONI RODR&Iacute;GUEZ, Adri&aacute;n Emilio y RODR&Iacute;GUEZ, Ana Mar&iacute;a p/ EJECUCI&Oacute;N DE HONORARIOS", originario del Tribunal de Gesti&oacute;n Judicial Asociada n&deg; 1 de la Primera Circunscripci&oacute;n Judicial, en m&eacute;rito del recurso de apelaci&oacute;n deducido por los demandados Ana Mar&iacute;a Rodr&iacute;guez y Adri&aacute;n Emilio Angeloni Rodr&iacute;guez, a fs. 59, en contra de la sentencia ejecutiva de fs. 53/6.</p>
<p>Remitidos inicialmente a la Excma. C&aacute;mara Tercera de Apelaciones en lo Civil, Comercial, Minas de Paz y Tributario, es por ante este tribunal que los recurrentes expresan sus agravios (s/fs. 66/70).</p>
<p>Sin embargo, atento que &eacute;ste tribunal previno en el conocimiento de los recursos deducidos en los autos principales n&deg; 163.748 caratulados: "GIAMPAOLETI Gladys Irma y ANGELONI, Osvaldo Emilio p/ SUCESI&Oacute;N", a fs. 73 se dispuso su remisi&oacute;n, y una vez habidos en &eacute;sta, se orden&oacute; el traslado de aquellos a la parte contraria.</p>
<p>A fs. 76/7 contest&oacute; agravios la parte apelada, con lo que el recurso qued&oacute; en estado de ser resuelto.</p>
<p>Practicado el sorteo que ordena el art&iacute;culo 140 del C.P.C. result&oacute; el siguiente orden de estudio: Dras. LANDABURU, MOUREU y COUSSIRAT.</p>
<p>De conformidad a lo dispuesto por el art&iacute;culo 160 de la Constituci&oacute;n de la Provincia de Mendoza y 141 del C.P.C. se plantearon las siguientes cuestiones:</p>
<p>PRIMERA: &iquest;Es justa la sentencia apelada?</p>
<p>SEGUNDA: Costas.</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N LA DRA. CECILIA LANDABURU DIJO: </p>
<p>I. Que en la sentencia recurrida el Sr. Juez de Primera Instancia resolvi&oacute; rechazar las excepciones de inhabilidad de t&iacute;tulo y de falta de legitimaci&oacute;n sustancial pasiva interpuestas por Adri&aacute;n Emilio Angeloni Rodr&iacute;guez y por Ana Mar&iacute;a Rodr&iacute;guez.</p>
<p>Consecuentemente, dispuso la prosecuci&oacute;n de la ejecuci&oacute;n de honorarios deducida por Miguel &Aacute;ngel Moso, hasta que el actor se haga &iacute;ntegro cobro de la suma que le fue regulada por su intervenci&oacute;n como perito contador en los autos principales (163.541 caratulados: "GIAMPAOLETTI, Gladys Irma y ANGELONI, Osvaldo Emilio p/ sucesi&oacute;n"), es decir, de la suma de $ 47.330,00, con m&aacute;s costas e intereses hasta su efectivo pago.</p>
<p>Tambi&eacute;n aclara, en el resolutivo I de la sentencia cuestionada, que dicha ejecuci&oacute;n deber&aacute; ser llevada adelante contra los herederos, en su condici&oacute;n de tales, atento que el cr&eacute;dito cuya percepci&oacute;n se pretende es una carga de la sucesi&oacute;n y debe hacerse efectivo sobre los bienes que componen el acervo sucesorio de los autos principales.</p>
<p>El A quo lleg&oacute; a esta decisi&oacute;n a partir de las siguientes consideraciones: </p>
<p>a) Al formular su excepci&oacute;n de inhabilidad de t&iacute;tulo, los demandados recurrentes sostuvieron la improcedencia de la actualizaci&oacute;n del monto de honorarios regulados al ejecutante, en tanto &eacute;ste promueve su demanda por la suma de $ 123.075,00, cuando la suma que le fue regulada asciende s&oacute;lo a $ 47.330,00. En este sentido entienden que el t&iacute;tulo habilitante de la v&iacute;a ejecutiva no comprende aquellos montos derivados de los intereses que el perito se ocup&oacute; de estimar al momento de deducir su ejecuci&oacute;n.</p>
<p>El sentenciante rechaz&oacute; esta defensa desde que los ejecutados carecen de inter&eacute;s para deducir esta excepci&oacute;n, habida cuenta que el requerimiento de pago librado por el tribunal s&oacute;lo admiti&oacute; como monto a ejecutar la suma nominal que le fue regulada en concepto de honorarios al perito contador, es decir, $ 47.330,00. Por el contrario, el monto estimado por el actor como "actualizaci&oacute;n" s&oacute;lo fue tenido en cuenta, provisoriamente, para determinar el monto del embargo preventivo ordenado para el caso que los ejecutados no pagasen al momento de ser requeridos a ello, todo en previsi&oacute;n de la oportuna actualizaci&oacute;n de la suma regulada, atento el tiempo transcurrido desde que ella se practic&oacute;.</p>
<p>Con esta decisi&oacute;n, explica el sentenciante, no se perjudica el inter&eacute;s del ejecutante quien obtuvo el requerimiento de pago por la suma nominalmente regulada, y un embargo, en razonable resguardo de una eventual actualizaci&oacute;n; al mismo tiempo que los herederos ejecutados tampoco se ven perjudicados desde que tanto la ejecuci&oacute;n como el embargo recaen sobre los derechos y acciones que les corresponden en su car&aacute;cter de tales, y, eventualmente, sobre los bienes integrantes del acervo hereditario, que son aquellos sobre los que recae, en definitiva, el pago de las cargas sucesorias.</p>
<p>b. Por otra parte, los demandados dedujeron la excepci&oacute;n de falta de legitimaci&oacute;n sustancial pasiva, fundados en la alegada condici&oacute;n de heredero declarado que no ostenta ning&uacute;n derecho sobre los bienes sujetos a partici&oacute;n y adjudicaci&oacute;n -argumento esgrimido por la demandada Ana Mar&iacute;a Rodr&iacute;guez-; y en la posici&oacute;n del heredero respecto de quien no se ha determinado la extensi&oacute;n precisa de su responsabilidad por el pago de los honorarios ejecutados en relaci&oacute;n a los dem&aacute;s -argumento de Adri&aacute;n Emilio Angeloni Rodr&iacute;guez.</p>
<p>Abordando su tratamiento en forma conjunta, el sentenciante las estim&oacute; improcedentes en tanto que los gastos derivados de honorarios profesionales son cargas comunes de una sucesi&oacute;n, las que se distribuyen en forma mancomunada entre los herederos de acuerdo al modo como se dividan los bienes, es decir, conforme la partici&oacute;n.</p>
<p>Sin embargo, mientras no se alcanza esa etapa en el tr&aacute;mite sucesorio, el conjunto de bienes integrante del acervo se encuentra en estado de indivisi&oacute;n. En esa circunstancia resulta abusiva la pretensi&oacute;n de que quien tiene un cr&eacute;dito exigible que grava a la masa hereditaria, aplace su ejecutabilidad hasta el momento en que se produzca la mentada partici&oacute;n, al s&oacute;lo efecto de determinar en qu&eacute; medida afectar&aacute; a cada uno de los herederos.</p>
<p>Por este motivo, concluye que los honorarios regulados y firmes son una carga de la sucesi&oacute;n y dan derecho al acreedor a cobrarse de los bienes de la herencia y lo autorizan a accionar contra todos los herederos, sin perjuicio de que cada uno de ellos s&oacute;lo debe considerarse condenado en proporci&oacute;n a su parte hereditaria, en tanto que el cobro compulsivo solo impactar&aacute; proporcionalmente a cada uno de los beneficiarios, en la medida de su eventual participaci&oacute;n en la partici&oacute;n.</p>
<p>II. Que contra esta sentencia apelan los ejecutados excepcionantes, con el prop&oacute;sito de que al resolver dicho recurso se revoque la sentencia de primera instancia, ajustando la procedencia de la acci&oacute;n al t&iacute;tulo ejecutado y rechazando la acci&oacute;n incoada contra la demandada Ana Mar&iacute;a Rodr&iacute;guez.</p>
<p>Fundan sus agravios en el car&aacute;cter contradictorio de la sentencia apelada, en tanto que, admitiendo las objeciones formuladas por los ejecutados, rechaza formalmente sus defensas.</p>
<p>a. En este sentido sostienen que, si bien el auto de mandamiento limit&oacute; la pretensi&oacute;n ejecutiva del actor a la suma nominal regulada en concepto de honorarios, lo cierto es que mediante auto de fs. 16 se ampli&oacute; el monto presupuestado para el embargo, de conformidad a las pretensiones del actor invocadas en su demanda, contemplando para ello el monto estimado de actualizaci&oacute;n, lo que coloc&oacute; a los demandados en la necesidad de oponer las defensas pertinentes a fin de no consentir la incorporaci&oacute;n de esta suma "actualizada" como monto de condena. </p>
<p>Consideran que el tribunal de grado inferior, en su sentencia, no hace otra cosa que reconocer que el actor no ostenta t&iacute;tulo ejecutivo v&aacute;lido respecto de la actualizaci&oacute;n pretendida, aunque luego, contradictoriamente, rechaza la excepci&oacute;n deducida por los ejecutados.</p>
<p>b. Del mismo modo, el A quo rechaza la excepci&oacute;n fundada en la ausencia de determinaci&oacute;n de la responsabilidad correspondiente a cada coheredero, aunque admite que cada uno de ellos s&oacute;lo responder&aacute; en la proporci&oacute;n resultante de la partici&oacute;n.</p>
<p>En este sentido destacan los ejecutados que del escrito de demanda no resulta la intenci&oacute;n del ejecutante de limitar la extensi&oacute;n de la responsabilidad de cada uno de ellos a lo que en definitiva recibir&aacute; en la partici&oacute;n. Por el contrario, &eacute;ste sostiene una supuesta solidaridad de todos los ejecutados, fundado en el hecho de que el auto regulatorio no estableci&oacute; la proporci&oacute;n en la que deb&iacute;an ser solventados por cada heredero.</p>
<p>Es por eso que los t&eacute;rminos en que se formul&oacute; la demanda forzaron la interposici&oacute;n de la defensa articulada por los recurrentes, en tanto que el ejecutante no contempl&oacute; la distinci&oacute;n que s&iacute; tuvo en cuenta el sentenciante, al establecer que, encontr&aacute;ndose el acervo hereditario en estado de indivisi&oacute;n, nada impide la ejecuci&oacute;n de la totalidad de los honorarios respecto de todos los herederos, habida cuenta que ellos deben ser soportados como cargas de la sucesi&oacute;n, aunque cada uno de ellos responda en la proporci&oacute;n resultante de la partici&oacute;n.</p>
<p>c. Insisten los recurrentes en la procedencia de la excepci&oacute;n de falta de legitimaci&oacute;n sustancial pasiva respecto de Ana Mar&iacute;a Rodr&iacute;guez, en tanto que, tal como resulta de las constancias de los autos principales, la cesi&oacute;n de sus derechos y acciones hereditarios y gananciales formulada en favor de su hijo, Adri&aacute;n Emilio Angeloni, es de fecha anterior a la intervenci&oacute;n del perito contador y la excluye de los derechos sucesorios en cuesti&oacute;n. Por este motivo, la actuaci&oacute;n del profesional no pudo ser en su beneficio.</p>
<p>En tanto la demanda no distingue la responsabilidad que en el pago de los honorarios corresponde a cada uno de los herederos, result&oacute; necesario deducir la correspondiente excepci&oacute;n, y debi&oacute; ser admitida por el tribunal de origen.</p>
<p>Finalmente, y a todo evento, sostienen los apelantes que "...no se ha cuestionado la facultad de reclamar el pago de los honorarios regulados, ni que los mismos sean ejecutados contra quienes revisten la calidad de herederos, sino s&oacute;lo la indeterminaci&oacute;n contenida en la demanda que gener&oacute; la actividad procesal de defensa" (s/fs. 69 vta.).</p>
<p>Por su parte, al contestar los fundamentos del recurso, el ejecutante solicita el rechazo del recurso en tanto comparte los razonamientos del Sr. Juez A quo, y advierte que los agravios que formulan recurrentes en esta instancia est&aacute;n dirigidos a sostener la excepci&oacute;n de inhabilidad de t&iacute;tulo respecto del auto de fs. 16 y no respecto del t&iacute;tulo cuya ejecuci&oacute;n se promueve en estos autos, que es el auto regulatorio de los honorarios. </p>
<p>III. Que no advirti&eacute;ndose la mentada contradicci&oacute;n en la sentencia ejecutiva dictada por el Tribunal de Primera Instancia, a tenor de los argumentos que a continuaci&oacute;n se desarrollan, corresponde disponer el rechazo del recurso de apelaci&oacute;n deducido por los ejecutados.</p>
<p>1. Del escrito de la demanda resulta, ciertamente, que el actor pretende ejecutar la suma de $ 123.075,00, resultante de adicionar al monto regulado en concepto de honorarios ($ 47.330,00) el derivado de la actualizaci&oacute;n liquidada por la propia actora ($ 75.745,00).</p>
<p>Sin embargo, m&aacute;s all&aacute; del monto que en su demanda pretendi&oacute; ejecutar el actor, lo cierto es que el tribunal de Primera Instancia, en cumplimiento de lo dispuesto por el art&iacute;culo 230 del C.P.C. resolvi&oacute; emitir un auto de mandamiento, por el cual, en rigor, se orden&oacute; al oficial de justicia del tribunal requerir el pago de la suma l&iacute;quida de $ 47.330,00, concordante exclusivamente con el monto de honorarios regulado en la decisi&oacute;n judicial cuya ejecuci&oacute;n se persigue (que en copia glosa a de fs. 6 a 10 de estos autos).</p>
<p>T&eacute;ngase presente que es en el marco de &eacute;ste requerimiento de pago que los ejecutados son citados para defensa en el t&eacute;rmino de tres (3) d&iacute;as, conforme lo dispuesto por el art&iacute;culo 275 del C.P.C., y as&iacute; se orden&oacute; en el resolutivo V de fs. 14.</p>
<p>Entonces, resulta irrelevante formular excepciones en relaci&oacute;n al monto por el cual, en forma estimativa y provisoria, el tribunal orden&oacute; trabar embargo, para el caso de que los deudores, una vez requeridos de pago, no lo satisfagan: En primer lugar, por su naturaleza ejecutiva, &eacute;ste s&oacute;lo se encuentra destinado a asegurar la eficacia de la ejecuci&oacute;n en tr&aacute;mite; y en segundo lugar, porque en el caso de que dicho embargo se hubiese hecho efectivo, el mecanismo procesal correspondiente para cuestionar el alcance de esta decisi&oacute;n es el establecido por el art&iacute;culo 236 del C.P.C.</p>
<p>Por lo tanto, y en cuanto las excepciones deducidas por los demandados s&oacute;lo se encuentran dirigidas a impugnar la suma de $ 75.745,00, la cual, si bien se contaba entre las que pretend&iacute;a ejecutar el actor, no fue incluida en el requerimiento de pago ordenado en el auto de mandamiento de fs. 14, ni en su modificaci&oacute;n de fs. 16, corresponde disponer su rechazo, tal como lo hizo el juez de Primera Instancia en la resoluci&oacute;n aqu&iacute; apelada, sin incurrir por ello en ninguna contradicci&oacute;n.</p>
<p>2. Al abordar el an&aacute;lisis de los argumentos fundantes de la excepci&oacute;n de falta de personer&iacute;a, ya sea en relaci&oacute;n a la indeterminaci&oacute;n de la proporci&oacute;n que de los honorarios debe afrontar cada uno de los herederos (argumento del ejecutado Adri&aacute;n Emilio Angeloni Rodr&iacute;guez) o a la falta de exclusi&oacute;n de la heredera Ana Mar&iacute;a Rodr&iacute;guez por efecto de una cesi&oacute;n de derechos hereditarios previa a la actuaci&oacute;n del perito ejecutante, no puede dejar de advertirse que los argumentos esgrimidos por los demandados al deducir sus excepciones tienden a limitar el monto de la ejecuci&oacute;n dirigida contra ellos, y no a aceptar (como lo hacen al fundar su recurso) la procedencia de la ejecuci&oacute;n por el monto total del requerimiento, a cargo de la masa hereditaria, en tanto se trata de gastos devengados en beneficio com&uacute;n de todos los herederos.</p>
<p>Por este motivo es procedente el rechazo que hace el Juez de Primera Instancia de las excepciones deducidas por los ejecutados, pues de la resoluci&oacute;n apelada no resulta que se haya establecido una determinada proporci&oacute;n de los honorarios a cargo de cada ejecutado (como parecer&iacute;a pretender la ejecutada del escrito de demanda), sino que, por el contrario, la ejecuci&oacute;n procede por el total, contra la totalidad de la masa hereditaria y contra todos los actuales titulares de la indivisi&oacute;n hereditaria. S&oacute;lo despu&eacute;s de pagados los gastos comunes (denominada antiguamente como "hijuela de bajas"), al completarse las operaciones de partici&oacute;n y adjudicaci&oacute;n, se determinar&aacute; la proporci&oacute;n de dichos gastos que qued&oacute; efectivamente a cargo de cada uno de los herederos.</p>
<p>Por todo lo expuesto y como se anticip&oacute; precedentemente, corresponde disponer el rechazo del recurso de apelaci&oacute;n deducido por los codemandados Adri&aacute;n Emilio Angeloni Rodr&iacute;guez y Ana Mar&iacute;a Rodr&iacute;guez, confirm&aacute;ndose la sentencia ejecutiva de fs. 53/6 vta. As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n, las Dras. Beatriz Moureu y Mar&iacute;a Luz Coussirat adhieren, por sus fundamentos, al voto precedente.</p>
<p>SOBRE LA SEGUNDA CUESTI&Oacute;N, LA DRA. CECILIA LANDABURU DIJO:</p>
<p>Que atento el resultado de la cuesti&oacute;n precedente, corresponde que las costas de la presente instancia sean soportadas por los apelantes vencidos, conforme lo dispuesto por los art&iacute;culos 35 y 36 inc. I del C.P.C.</p>
<p>Por su parte, los honorarios de los letrados intervinientes en el tr&aacute;mite recursivo ser&aacute;n regulados de conformidad a lo dispuesto por el art&iacute;culo 15 y 31 de la Ley de aranceles profesionales 3641.</p>
<p>Sobre la misma cuesti&oacute;n, las Dras. Beatriz Moureu y Mar&iacute;a Luz Coussirat adhieren, por sus fundamentos, al voto precedente.</p>
<p>Con lo que se dio por terminado el Acuerdo, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta.</p>
<p>SENTENCIA:</p>
<p>VISTO:</p>
<p>el Acuerdo que antecede, el Tribunal</p>
<p>RESUELVE:</p>
<p>I. Rechazar el Recurso de Apelaci&oacute;n deducido a fs. 59 por los demandados Ana Mar&iacute;a Rodr&iacute;guez y Adri&aacute;n Emilio Angeloni Rodr&iacute;guez en contra de la sentencia de fs. 53/6.</p>
<p>II. Imponer las costas de la presente instancia a los apelantes vencidos.</p>
<p>III. Regular honorarios profesionales a los Dres. Federico Wegner Schlegel (mat. 8.482) en la suma de Pesos DOS MIL DOSCIENTOS SETENTA Y DOS ($ 2.272,00); Beatriz Mila (mat. 4.792) en la suma de Pesos UN MIL QUINIENTOS NOVENTA CON CUARENTA Centavos ($ 1.590,40); y Hugo Fabi&aacute;n Pedroza (mat. 5.446) en la suma de Pesos CUATROCIENTOS SETENTA Y SIETE CON DOCE Centavos ($ 477,12).</p>
<p>NOTIF&Iacute;QUESE y BAJEN. </p>
<p>DRA. CECILIA LANDABURU - DRA. BEATRIZ MOUREU - DRA. MARIA LUZ COUSSIRAT</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
