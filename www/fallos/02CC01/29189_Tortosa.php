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
<title>Tortosa</title>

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
	<div class="expediente">TORTOSA, DELIA MABEL Y OTROS VS. EXPRESO MALARG&Uuml;E S.A. S. DESALOJO ANTICIPADO</div>
	<div class="fecha">04/07/2018</div>
	<div class="tribunal">PRIMERA C&Aacute;MARA EN LO CIVIL - SAN RAFAEL - MENDOZA </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 6095/18</span></p>	
			<div class="sumarios">
				<h4>Principio general - Costas por su orden - Improcedencia</h4>
				<p>Trat&aacute;ndose de la imposici&oacute;n de costas en el orden causado, es improcedente invocar raz&oacute;n valedera para litigar quien opone a la demanda de desalojo no haber sido intimado para pagar los c&aacute;nones adeudados por un plazo m&iacute;nimo de diez d&iacute;as, cuando encontr&aacute;ndose en mora, no procedi&oacute; al pago de lo adeudado ante la comunicaci&oacute;n fehaciente por la que se le anotici&oacute; la resoluci&oacute;n del contrato; ni en ese momento, ni en el transcurso de los ocho meses que esperaron los actores para demandar en forma efectiva el desahucio.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
<div id="texto" class="datos">
	<p> <br><b>Fallo</b></p>
	<p>En la Ciudad de San Rafael, Provincia de Mendoza, a los cuatro d&iacute;as del mes de julio de dos mil dieciocho, se re&uacute;ne la Excma. C&aacute;mara Primera de Apelaciones en lo Civil, Comercial, Minas, de Paz, Tributario y Familia de la Segunda Circunscripci&oacute;n Judicial, compuesta por los se&ntilde;ores Jueces, doctores: DAR&Iacute;O FERNANDO BERMEJO y SEBASTI&Aacute;N ARIEL MAR&Iacute;N, en ausencia de la doctora LILIANA GAITAN, por haberse acogido al beneficio jubilatorio, quienes trajeron a deliberaci&oacute;n para resolver en definitiva la presente causa N&deg; 29.189/129.139, caratulada "TORTOSA, DELIA MABEL Y OTS. C/ EXPRESO MALARG&Uuml;E S.A. P/ DESALOJO ANTICIPADO", originaria del Segundo Juzgado de Paz Letrado de esta Segunda Circunscripci&oacute;n Judicial, venida a conocimiento del Tribunal en virtud del recurso de apelaci&oacute;n de fs. 161, contra la resoluci&oacute;n de fs. 155/158.</p>
<p>Llegados los autos a la Alzada, a fs. 164 se ordena que funde su recurso el apelante, lo que es cumplido a fs. 165/166 vta. Corrido traslado a la contraria, contesta a fs. 169/171. Con lo cual, queda la causa en estado de fallo, practic&aacute;ndose a fs. 173 el correspondiente sorteo de votaci&oacute;n; cuyo resultado es el siguiente, doctores: Sebasti&aacute;n Ariel Mar&iacute;n y Dar&iacute;o Fernando Bermejo.</p>
<p>De conformidad con lo que establece el art. 141 del C&oacute;digo Procesal Civil, se plantean las siguientes cuestiones a resolver:</p>
<p>1ra.: &iquest;Es justa la sentencia?</p>
<p>2da.: Costas y honorarios.</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N, EL DR. MAR&Iacute;N DIJO:</p>
<p>I. ANTECEDENTES</p>
<p>1. La demandada ha apelado la sentencia de primera instancia que hizo lugar a la demanda de desalojo por falta de pago promovida en su contra y, al expresar agravios, ha limitado su recurso a la imposici&oacute;n de costas, la que pretende sean soportadas en el orden causado.</p>
<p>2. Que al resolver, la se&ntilde;ora Jueza de Paz tuvo presente que los actores promovieron formal demanda de desalojo por falta de pago y por resoluci&oacute;n imputable al locatario en contra de EXPRESO MALARG&Uuml;E S.A., respecto de un inmueble urbano de su propiedad ubicado en la ciudad de Malarg&uuml;e, destinado para galp&oacute;n para dep&oacute;sito de mercader&iacute;as relacionado con el giro comercial de la empresa. Al demandar relataron que: se suscribieron sucesivos contratos desde el a&ntilde;o 2.000, siendo el &uacute;ltimo suscripto el 01/08/2.014, en el cual se convino un canon locativo escalonado m&aacute;s IVA, el que deb&iacute;a ser abonado por adelantado del 1 al 10 de cada mes, en el domicilio del locador, pact&aacute;ndose en la cl&aacute;usula sexta que la falta de pago de dos meses de alquiler en forma consecutiva o alternada, producir&iacute;a la mora de pleno derecho y el locador podr&aacute; resolver el contrato, promover acci&oacute;n de desalojo y reclamar da&ntilde;os y perjuicios; estableci&eacute;ndose igualmente como cl&aacute;usula de resoluci&oacute;n el incumplimiento de la cl&aacute;usula s&eacute;ptima (pago de servicios municipales, energ&iacute;a el&eacute;ctrica, gas y agua potable a cargo del locatario) sin necesidad de requerimiento ni emplazamientos previos; solamente fueron abonados cinco meses de alquiler, adeud&aacute;ndose los meses de enero y febrero del a&ntilde;o 2.015, el 50 % del impuestos de sellos, tasa y servicios y reparaciones en el inmueble, (cl&aacute;usula novena) raz&oacute;n por la cual su parte -fundada en las cl&aacute;usulas sexta y d&eacute;cima del Contrato de locaci&oacute;n- hizo efectivo el apercibimiento contenido en las mismas y tuvo por resuelto el contrato por exclusiva culpa del locatario, lo que result&oacute; notificado por carta documento emplaz&aacute;ndose a la firma a devolver el inmueble en el plazo de treinta de d&iacute;as; atento el resultado negativo de los reiterados emplazamientos realizados y ante el fracaso de las negociaciones extrajudiciales, su parte promovi&oacute; demanda por cobro de alquileres ante el mismo Juzgado en autos N&deg; 128.988 caratulados "Tortosa Delia Mabel y ot. c/ Expreso Malarg&uuml;e S.A. p/ Ejecuci&oacute;n T&iacute;pica" en fecha 18/08/2015. Sostuvo la actora que en el caso no es necesaria interpelaci&oacute;n por resultar aplicable el art. 1222 del CC y C Naci&oacute;n.</p>
<p>Corrido traslado a la contraria, comparece a fs. 39/47, contestando demanda y oponiendo excepci&oacute;n de inhabilidad de t&iacute;tulo, falta de acci&oacute;n y pago. Sostuvo: que los c&aacute;nones locativos demandados se encuentran abonados; que es la propia actora quien se ha negado a recibirlos; que el contrato se encuentra vigente dado que no existe la causa de rescisi&oacute;n que alega la actora; que la actora nunca intim&oacute; a la demanda a cancelar c&aacute;nones locativos, sino que decidi&oacute; rescindir unilateralmente el contrato sin respetar lo establecido por el art. 5 de la Ley N&deg; 23091.</p>
<p>La se&ntilde;ora Jueza de Paz tom&oacute; su decisi&oacute;n con los siguientes fundamentos:</p>
<p>* En primer lugar, defini&oacute; el encuadre jur&iacute;dico que hab&iacute;a que darle a la cuesti&oacute;n al resolver. Sobre el tema, tuvo presente que previo a la promoci&oacute;n del proceso de desalojo la actora inici&oacute; contra la firma demandada juicio ejecutivo por cobro de alquileres, lo que tramit&oacute; en los autos N&deg; 128.988, ante el mismo tribunal, en los que se dict&oacute; resoluci&oacute;n en fecha 10/11/2016, la que se encuentra firme y consentida por ambas partes, por la que se reconoci&oacute; el reclamo de los actores en concepto de alquileres adeudados correspondientes a los meses de Enero a Agosto del 2.015 m&aacute;s IVA, con m&aacute;s intereses pactados y tasas municipales.</p>
<p>Tambi&eacute;n que la demanda de autos fue iniciada con posterioridad a la entrada en vigencia del nuevo C&oacute;digo Civil y Comercial de la Naci&oacute;n, que introdujo una modificaci&oacute;n en la normativa prevista en materia de desalojo por falta de pago (art. 1.222). Concluy&oacute; que si bien el actor fund&oacute; su pretensi&oacute;n en dicha norma, al caso resultaba aplicable la normativa establecida en el Titulo VI -de la locaci&oacute;n-, del C&oacute;digo derogado, modificado por la Ley 23091 -lo que deb&iacute;a declarar en uso de las facultades conferidas por el art. 46 inciso 9&deg; del C.P.C. en atenci&oacute;n al tipo de contrato base de la acci&oacute;n, la &eacute;poca de celebraci&oacute;n, ejecuci&oacute;n y extinci&oacute;n del contrato, todo ello de conformidad con lo preceptuado por el art. 7 del C.C. y C.N.</p>
<p>* Sentado ello ingres&oacute; a analizar si en el caso se hab&iacute;a incumplido la exigencia legal prevista por el art. 5 de la Ley 23091, tal como invoc&oacute; la demandada como base de su defensa.</p>
<p>Al respecto se&ntilde;al&oacute; que dicha exigencia constituye un requisito para la viabilidad de la pretensi&oacute;n de desalojo y, por ende constituye una exigencia ritual prima facie necesaria, pero que, sin embargo, en numerosos fallos judiciales, se ha sostenido que el cumplimiento de ese requisito formal no puede ser evaluado con prescindencia de las circunstancias particulares del caso. Consider&oacute;, adem&aacute;s, con base jurisprudencial, que constituye un recaudo predominantemente formal, que no tiene un fin en s&iacute; mismo, sino que es un medio que el legislador ha empleado con el objeto de evitar abusos del locador que no prestando la debida colaboraci&oacute;n hiciera incurrir en mora al locatario, y de dar certeza a las sumas adeudadas. Aclar&oacute; que la mora y la intimaci&oacute;n previa del art. 5 de la Ley 23091 son dos instituciones distintas; que la primera trae aparejada una serie de consecuencias al inquilino (intereses moratorios, posibilidad de resolver, etc.) en tanto la intimaci&oacute;n del art. 5 es s&oacute;lo un requisito exigido por la ley al &uacute;nico efecto de que quede expedita la demanda de desalojo.</p>
<p>En cuanto a la aplicaci&oacute;n de ello al caso concreto, tuvo presente que el locatario, anoticiado por el locador -mediante carta documento- de la resoluci&oacute;n contractual operada como consecuencia del incumplimiento de las obligaciones por &eacute;l contra&iacute;das e intimado a devolver el inmueble en un tiempo prudencial, s&oacute;lo fund&oacute; su defensa en la falta de intimaci&oacute;n previa, reconociendo la falta de pago de los c&aacute;nones correspondientes a Enero y Febrero del 2015 -aunque por razones imputables al locador, que no prob&oacute;- y sin consignar lo adeudado. Entendi&oacute; que era manifiesto que el locatario, al tomar conocimiento de la resoluci&oacute;n contractual por causas que le eran imputables, en lugar de abonar lo reclamado en ese momento, s&oacute;lo se aferr&oacute; a la falta de intimaci&oacute;n legal, pero sin saldar su deuda, lo que indica que tampoco hubiere pagado si el requerimiento se hubiera efectuado. Tambi&eacute;n que la conducta de la locadora no aparece como imprevista ni abusiva ya que antes de promover el juicio de desalojo dej&oacute; transcurrir 8 meses desde la comunicaci&oacute;n de su voluntad rescisoria, tiempo bastante prudencial si se tiene en cuenta que se trata de un local comercial.</p>
<p>Finalmente tuvo en cuenta que la demandada dej&oacute; consentida tanto la orden de desalojo anticipado como lo resuelto en el proceso de cobro de alquileres.</p>
<p>As&iacute; concluy&oacute; que, bajo esas condiciones rechazar la demanda de desalojo por falta de cumplimiento de la intimaci&oacute;n prevista por el art. 5 de la Ley 23091 importar&iacute;a un acatamiento formal a la ley que desvirt&uacute;a su propio fin, configurando un exceso ritual con apartamiento de la verdad objetiva, por lo que decidi&oacute; rechazar la defensa de falta de cumplimiento de la intimaci&oacute;n previa.</p>
<p>* En relaci&oacute;n a las defensas de falta de acci&oacute;n y pago, entendi&oacute; que no correspond&iacute;a pronunciarse, por haberlo decidido ya en los autos N&deg; 128.988 por sentencia firme y consentida por las partes.</p>
<p>Respecto del pago de las costas, decidi&oacute; impon&eacute;rselas a la demandada, por resultar vencida, conforme lo previsto en el art. 36 del C.P.C. (punto V- de los considerandos).</p>
<p>II. EL RECURSO.</p>
<p>1. Como ya adelantara, la recurrente limita su queja a la condena en costas y pretende que sean impuestas en el orden causado.</p>
<p>Con tal fin, argumenta que si bien la sentencia hizo lugar a la demanda de desalojo, no fue porque le asistiera raz&oacute;n a la actora en su planteo fundado en el art. 1.222 del C&oacute;digo Civil y Comercial, sino porque la Juzgadora, iura novit curia, resolvi&oacute; por aplicaci&oacute;n de la Ley 23091, en la que su parte hab&iacute;a fundado su planteo defensivo.</p>
<p>Agrega que el hecho de que la se&ntilde;ora Jueza de origen haya rechazado su planteo por una aplicaci&oacute;n m&aacute;s laxa del art. 5 de la Ley 23091, no implica que su parte no haya tenido motivo razonable para litigar, con mayor raz&oacute;n cuando la contraria propon&iacute;a en su demanda la aplicaci&oacute;n de una norma inaplicable.</p>
<p>Se&ntilde;ala tambi&eacute;n que la actora sostuvo que el contrato se encontraba resuelto desde febrero de 2.015, pero reci&eacute;n promovi&oacute; el desalojo cerca de finales de ese a&ntilde;o, cuando ya hab&iacute;a recibido pagos a cuenta de los c&aacute;nones de enero a agosto; que las sumas pretendidas como saldo insoluto por c&aacute;lculo de intereses punitorios fueron abultadas, lo que llev&oacute; a que fueran morigerados en la sentencia dictada en el juicio de cobro de alquileres; que adem&aacute;s en este proceso se depositaron fondos aplicables a los c&aacute;nones de septiembre de 2.015 hasta abril de 2.016, hasta que se hizo efectivo el desahucio en mayo de ese a&ntilde;o, se&ntilde;ala que la sentencia no dice nada respecto de esto. Expresa que todos esos dep&oacute;sitos fueron detallados por su parte cuando solicit&oacute; la suspensi&oacute;n de la medida de desalojo anticipado, oportunidad en la que tambi&eacute;n pidi&oacute; una audiencia de conciliaci&oacute;n, lo que le fue rechazado; alega que contra esa decisi&oacute;n no ten&iacute;a recurso ordinario ni extraordinario alguno, por lo que el hecho de que haya quedado firme no es obst&aacute;culo para meritar su conducta.</p>
<p>Concluye que las circunstancias referidas vinculadas a la conducta de las partes y, especialmente, con la raz&oacute;n probable para litigar, son suficientes para desplazar la convicci&oacute;n lisa y llana del principio chiovendano de la derrota.</p>
<p>2. Al contestar el traslado, la actora apelada pidi&oacute; el rechazo del recurso.</p>
<p>Sostuvo que la cuesti&oacute;n de costas fue correctamente resuelta. Que no existe en el caso motivo alguno que pueda configurar una excepci&oacute;n al principio consagrado en el art. 36 del C.P.C.</p>
<p>Agrega que no basta el litigar con raz&oacute;n valedera para que las costas sean impuestas en el orden causado, sino que lo que importa es cu&aacute;l de las pretensiones resulta triunfante, ya que en la generalidad de los casos las partes litigan con raz&oacute;n valedera.</p>
<p>Tambi&eacute;n sostiene que el planteo de costas por su orden no fue hecho en primera instancia, sino que la demandada litig&oacute; fuerte en el proceso, plante&oacute; varias defensas y solicit&oacute; el rechazo de la demanda con costas a la actora.</p>
<p>III. La soluci&oacute;n:</p>
<p>1. En forma preliminar corresponde determinar -teniendo presente que el pasado 01/02/2018 comenz&oacute; a regir el nuevo ordenamiento procesal sancionado como Ley 9001- que para resolver la cuesti&oacute;n corresponde aplicar las normas contenidas en el C.P.C. derogado (Ley 2269) bajo cuya vigencia se dict&oacute; la sentencia de primera instancia, decidi&eacute;ndose la aplicaci&oacute;n de costas conforme a sus disposiciones.</p>
<p></p>
<p>No obstante, cabe se&ntilde;alar que el nuevo c&oacute;digo de rito reproduce en su art. 36 el principio de que las costas deben ser soportadas por el vencido (inc. I-), como as&iacute; se mantiene igual texto en el inc. V- invocado por la recurrente, por lo que la soluci&oacute;n que se d&eacute; a la cuesti&oacute;n no variar&iacute;a de ser resuelta a la luz del nuevo ordenamiento.</p>
<p>2. Este Tribunal, en sus diferentes composiciones, viene sosteniendo invariablemente: "Las costas constituyen todos los gastos que deben afrontarse en el proceso y que pueden imputarse a las partes, de manera que si los gastos provienen de un tercero o del Estado, ellos quedan apartados del concepto. Las costas constituyen, entonces, una parte de los gastos del proceso, los que recaen sobre las partes. (conf. GOZA&Iacute;NI, Osvaldo Alfredo, Costas procesales, Bs. As., Ediar, 1.990, p&aacute;g. 16 y 17). Del concepto expuesto se deduce que para que un gasto deba ser considerado costa debe verificarse que el mismo sea gasto procesal, que tenga al proceso como causa inmediata o directa de su producci&oacute;n y que deba ser pagado por las partes. (Conf. LOUTAYF RANEA, Roberto, Condena en costas en el proceso civil, Bs. As., Astrea, 1998, p&aacute;g. 1 y 2). En cuanto a la imposici&oacute;n de costas los ordenamientos procesales reconocen dos sistemas: el autom&aacute;tico, por el cual la sentencia debe contener la decisi&oacute;n expresa en este sentido y el libre albedr&iacute;o judicial por el cual la decisi&oacute;n se deja al Juzgador, con la consiguiente facultad de no imponer costas cuando el vencido procedi&oacute; de buena fe. Nuestro sistema procesal adopta el primero de los sistemas (Art. 35 del C.P.C.), con sus inconvenientes como son el de resolver la imposici&oacute;n cuando los vencimientos son parciales o mutuos o cuando el proceso se resuelve por conformidad de las partes, sin pactar lo referente a costas. As&iacute;, no siempre resulta de f&aacute;cil deducci&oacute;n la calidad de derrotado o vencido. La dificultad se establece con las alternativas procesales que tiene el desarrollo del proceso, permitiendo la asunci&oacute;n de diversas posturas defensivas o de ninguna o compatible con la planteada en la pretensi&oacute;n, de modo que ante la inseguridad puede el juez eximir al vencido, total o parcialmente de las costas procesales. Ello ha dado lugar a la existencia de una profusa doctrina y jurisprudencia al respecto. En s&iacute;ntesis, el vencido en costas coincide, como principio objetivo, con el derrotado en las cuestiones materiales del proceso, pero este principio admite un sin n&uacute;mero de excepciones que hacen que el mismo resulte difuso" (L.A.C. 58, 24/09/2013, fs. 106/110; L.A.P. N&deg; 20, fs. 240/241; entre otros).</p>
<p>Entre nosotros se admite la soluci&oacute;n que propicia Chiovenda y con &eacute;l la doctrina contempor&aacute;nea, de que las costas debe pagarlas el vencido (conf. art. 36 inc.I y II C.P.C.). Este es el principio general, pero subsiste la soluci&oacute;n que se basa en la conducta procesal de los litigantes y que permite eximir de costas al vencido y a&uacute;n imponerlas al vencedor (art. 36 inc. V C.P.C.). Para que el vencido sea eximido de costas es necesario que el contrario del vencedor est&eacute; exento de responsabilidad en la articulaci&oacute;n del demandante, no habi&eacute;ndolo obligado, por su conducta omisiva frente al requerimiento del actor, a demandarlo para obtener el reconocimiento de su derecho (conf. L.S.C. N&deg; 38, 02.05.96, 301/302; LSC N&deg; 38, 22-02-95, 119/121; LAP N&deg; 18, 14-09-92, 37/38; LSC N&deg; 38, 23-10-96, 436/438). En este senito, "Vencido es aquel contra el cual se declara el derecho. No es indispensable una discusi&oacute;n o contienda entre las partes..., por lo que puede ser vencido -no s&oacute;lo el que est&aacute; en rebeld&iacute;a- sino tambi&eacute;n el que, compareciendo, en vez de discutir se remite a la decisi&oacute;n del juez. Y es m&aacute;s, el mismo allanamiento del adversario, no libra del vencimiento si no es real y oportuno, o sea capaz de hacer in&uacute;til el pleito, porque caso contrario, perdura la relaci&oacute;n de causalidad entre el demandado y el pleito que -determinando el vencimiento es la base de la condena en costas (Chiovenda)" (LAC N&deg; 4, 04-07-56, 353/355).</p>
<p>3. Sobre la posibilidad de eximir de costas -al menos las de la contraria- al vencido por haber litigado con raz&oacute;n valedera, este Tribunal tiene dicho:</p>
<p>"A&uacute;n cuando nuestro c&oacute;digo de rito s&oacute;lo menciona que se condenar&aacute; en costas al vencedor o se impondr&aacute;n en el orden causado cuando resulte evidente que el contrario no dio motivo a la demanda o articulaci&oacute;n y se allan&oacute; de inmediato, la jurisprudencia de nuestra Suprema Corte de Justicia ha admitido dicha soluci&oacute;n en otros casos: 'La econom&iacute;a vacilante de nuestro pa&iacute;s ha generado (y sigue generando) m&aacute;s litigios que cualquier otro tema esencialmente jur&iacute;dico: indexaci&oacute;n, desindexaci&oacute;n, intereses, reajustes, movilidades, etc. etc. Seguramente, los jueces tendr&iacute;amos mucho menos trabajo si estas cuestiones no tuviesen acceso a los tribunales. Los inconvenientes venidos desde la econom&iacute;a, las tribulaciones de todos los operadores, las marchas y contramarchas de los diversos gobiernos, las respuestas muchas veces tard&iacute;a de la Corte Federal, etc. han implicado que, en numerosas oportunidades, esta Sala haya decidido inaplicar la regla de costas al vencido para distribuirlas en el orden causado, por ser una soluci&oacute;n de estricta equidad frente a los cambios y p&eacute;rdidas de rumbos' (S.C.J.M., expte. n&deg; 95.431, 'ZARCO, LUIS R. (S&Iacute;NDICO) EN J. 44.126/31.351 BIMEX SUDAMERICANA SA P/QUIEBRA S/INC. CAS', 09/10/2009); 'Dado que se trata de una cuesti&oacute;n que no registra antecedentes ni judiciales ni doctrinales y que la normativa tampoco presenta la claridad indispensable, entiendo que las costas deben ser impuestas por su orden en todas las instancias' (S.C.J.M., expte. n&deg; 92.309, 'DEPARTAMENTO GENERAL DE IRRIGACI&Oacute;N EN J. 9.254/113.436 BANCO BANSUD SA C/MAR&Iacute;A KELLY P/INCIDENTE S/ CAS', 10/11/2009); 'En relaci&oacute;n a este punto, considero que las costas del proceso de desalojo deben ser impuestas en el orden causado, ello atento que, a la fecha de inicio del desalojo, el actor bien pudo considerarse con derecho a incoar la acci&oacute;n' (S.C.J.M., expte. n&deg; 101.971, 'FINANCIERA SAN RAFAEL S.A. EN J&deg; 11.412/121.394/2 FINANCIERA SAN RAFAEL S.A. C/ PINTO, GLORIA EDITH P/ DESALOJO (VENCIM. DE CONTRATO) P/ DESALOJO (RECUPERAC. DE INMUEBLE) S/ INC. CAS.', 25/04/2013). Asimismo, esta C&aacute;mara: L.A.C. 50, FS. 376, 06/05/2005; L.A.C. 52, FS. 260, 06/08/2007; L.A.C. 53, FS. 240, 19/06/2008.</p>
<p>Dice Palacio que la existencia de 'raz&oacute;n fundada para litigar' constituye una 'f&oacute;rmula provista de suficiente elasticidad que resulta aplicable cuando, por las particularidades del caso, cabe considerar que la parte vencida actu&oacute; sobre la base de una convicci&oacute;n razonable acerca del derecho defendido en el pleito'. Como advierte Alsina, en estos supuestos lo que en realidad se toma en consideraci&oacute;n es la buena fe del vencido, apart&aacute;ndose del criterio objetivo de la derrota. Por ello se ha entendido que la 'raz&oacute;n probable para litigar' no constituye motivo suficiente para eximir del pago de las costas al litigante vencido, sino s&oacute;lo en casos verdaderamente excepcionales. Pero tambi&eacute;n hay que aclarar que no es la sola creencia subjetiva del litigante sobre la raz&oacute;n probable para litigar lo que autoriza la eximici&oacute;n de costas al vencido; por el contrario, deben existir elementos objetivos en la causa que razonablemente pudieron llevar al perdidoso a considerarse con derecho a litigar. Como dicen Fassi y Y&aacute;&ntilde;ez, la raz&oacute;n fundada para litigar debe apoyarse en circunstancias f&aacute;cticas o jur&iacute;dicas que demuestren suficientemente la razonabilidad del derecho sostenido en el pleito (Loutayf Ranea Roberto, "Condena en costas en el proceso civil", Ed. Astrea, Buenos Aires, 1998, p. 79/80)".</p>
<p>No debe olvidarse que las excepciones al principio de la derrota objetiva son de car&aacute;cter excepcional, y de interpretaci&oacute;n restrictiva, y se requieren motivos muy fundamentados que avalen la preeminencia de la excepci&oacute;n por sobre el principio... 'tales presupuestos previstos y exigidos por la ley para que proceda la excepci&oacute;n considerada en el inc. V del art. 36, requieren un cumplimiento cabal e indiscutido' (S.C.J.M., LS 160-48)" (L.S.C. 47, FS. 180, 27/12/2012)". (Expte. N&ordm; 26.111 - "CARVAJAL SOTO H. Y FELICITAS L. SOTO C/ RICARDO J. LUCERO Y PROV. SEGUROS P/ DS. Y PS. (acc. tr&aacute;ns)"; 20/09/2013, L.S.C. 48 fs. 42/57) (el resaltado no est&aacute; en el original).</p>
<p>4. El demandado pretende que se aplique la excepci&oacute;n prevista en el inc. V- del art. 36 del C.P.C. y que las costas de primera instancia sean impuestas en el orden causado, para lo cual argumenta que litig&oacute; con raz&oacute;n valedera porque la cuesti&oacute;n no se resolvi&oacute; por la aplicaci&oacute;n de la normativa invocada por el accionante sino por la hecha valer por su parte al defenderse, pero d&aacute;ndole la juzgadora una interpretaci&oacute;n m&aacute;s laxa, y porque no se ha hecho m&eacute;rito de que la pretensi&oacute;n de la actora respecto de los alquileres adeudados resultaba desmesurada.</p>
<p>Adelanto mi opini&oacute;n de que no le asiste raz&oacute;n, ya que no encuentro razonable concluir que en el caso se hayan dado elementos objetivos en la causa que razonablemente pudieron llevar al perdidoso a considerarse con derecho a litigar interpret&aacute;ndolos con la rigurosidad que exige la aplicaci&oacute;n de una soluci&oacute;n excepcional.</p>
<p>Es cierto que en lo que respecta a la necesidad de intimaci&oacute;n previa al desalojo por falta de pago, los actores plantearon su inaplicabilidad por considerar que la cuesti&oacute;n se reg&iacute;a por el nuevo ordenamiento de fondo, mientras que la demandada pidi&oacute; el rechazo de la demanda afirmando que resultaba aplicable el r&eacute;gimen jur&iacute;dico anterior (Ley 23091) cuyo art&iacute;culo 5&deg; impon&iacute;a tal recaudo y que el mismo no fue cumplido.</p>
<p>Sin embargo, cabe se&ntilde;alar -en primer t&eacute;rmino- que la calidad de vencedor y vencido se determina seg&uacute;n el &eacute;xito de la pretensi&oacute;n (en el caso, el desalojo) y no por el acierto o error de los fundamentos jur&iacute;dicos dados a dicha pretensi&oacute;n, los cuales no obligan al juzgador, quien puede apartarse de las invocaciones de derecho hecha por las partes, sin que ello afecto el principio de congruencia, en virtud del inveterado principio de que el juez conoce el derecho, consagrado en nuestro ordenamiento ritual en el art. 46 inc. 9&deg; del C.P.C.</p>
<p>De ah&iacute; que la exigencia procesal de que al demandar -o al contestar la demanda- se invoque el derecho aplicable, no sea considerada como un requisito indispensable ya que "en el proceso mandan los hechos conducentes alegados y probados, por encima del derecho invocado" (Orlando Guill&eacute;n, comentario al art. 165 del C.P.C. en "C&oacute;digo Procesal Civil de la Provincia de Mendoza", dirigido por Horacio C. Gianella, Ed. L. L., Buenos Aires, 2009, Tomo II, p&aacute;g. 48).</p>
<p>Por otro lado, la interpretaci&oacute;n dada por la se&ntilde;ora Jueza de primera instancia a la norma en cuesti&oacute;n no puede calificarse de novedosa. Por el contrario: en su ex&eacute;gesis de la ley y su aplicaci&oacute;n para resoluci&oacute;n del caso, se bas&oacute; en profusa jurisprudencia -que cit&oacute;- que refleja el sentido dado a la norma por la mayor&iacute;a de los tribunales. Y en tal sentido no tengo dudas de que no puede invocar raz&oacute;n valedera para litigar quien opone a la demanda de desalojo no haber sido intimado para pagar los c&aacute;nones adeudados por un plazo m&iacute;nimo de diez d&iacute;as, cuando -tal como lo se&ntilde;al&oacute; la Jueza de origen- encontr&aacute;ndose en mora, no procedi&oacute; al pago de lo adeudado ante la comunicaci&oacute;n fehaciente por la que se le anotici&oacute; la resoluci&oacute;n del contrato; ni en ese momento, ni en el transcurso de los ocho (8) meses que esperaron los actores para demandar en forma efectiva el desahucio.</p>
<p>Por lo dem&aacute;s, tampoco le resultan &uacute;tiles a su pretensi&oacute;n las alegaciones relativas a las pretensiones de pago desmedidas de los acreedores, ya que ante ello ten&iacute;a expedita la v&iacute;a de consignar las sumas que consideraba adeudar conforme a derecho y de tal forma constituir en mora a los acreedores y purgar la propia. Ello fue se&ntilde;alado claramente por la se&ntilde;ora Jueza de grado, sin que se haga cargo de tales argumentos la recurrente.</p>
<p>Finalmente, ni el pedido de audiencia de conciliaci&oacute;n hecho una vez ya iniciado en su contra el proceso, ni el dep&oacute;sito de c&aacute;nones devengados con posterioridad al inicio del proceso de desalojo y hasta que &eacute;ste se logr&oacute; en forma anticipada, pueden justificar el apartamiento excepcional a la regla que rigen la imposici&oacute;n de costas en nuestro ordenamiento.</p>
<p>5. Finalmente, considero pertinente traer a colaci&oacute;n que otros tribunales de segunda instancia de esta Provincia realizan una interpretaci&oacute;n m&aacute;s rigurosa del art. 36 del C.P.C. y no prev&eacute;n la posibilidad de eximir de costas al vencido, a&uacute;n cuando demuestre que ha litigado con raz&oacute;n valedera. As&iacute;, se ha resuelto:</p>
<p>"En lo relativo, a la imposici&oacute;n de costas, nuestro C&oacute;digo Procesal Civil, en el art. 36, adopt&oacute; como regla general, el principio objetivo de la derrota procesal, es decir, que el vencido es el que debe soportar las costas del proceso; aqu&eacute;l no contempla como el art. 68 del C.P.C. de la Naci&oacute;n el caso de mayor o menor razonabilidad para litigar; con lo cual para nuestra ley formal la raz&oacute;n valedera para litigar y la complejidad de la cuesti&oacute;n planteada, no son eximentes de la imposici&oacute;n de costas al vencido" (Expte.: 34473 - MARINO, RICARDO RUB&Eacute;N C/ BENAROYA, SERGIO GUSTAVO Y OTS. P/ EJECUCI&Oacute;N DE HONORARIOS; 21/03/2013; 4&ordf; C&Aacute;MARA EN LO CIVIL - PRIMERA CIRCUNSCRIPCI&Oacute;N).</p>
<p>"Para nuestra ley formal la raz&oacute;n valedera para litigar y la complejidad de la cuesti&oacute;n planteada, no son eximentes de la imposici&oacute;n de costas al vencido". (Expte.: 116917 - RASO DE SERRUYA INDEPENDENCIA PROPIEDAD HORIZONTAL ORDINARIO; 11/08/1987 - 2&deg; C&Aacute;MARA EN LO CIVIL - PRIMERA CIRCUNSCRIPCI&Oacute;N; LA 68-117).</p>
<p>6. Del an&aacute;lisis efectuado llego a la conclusi&oacute;n de que las costas de primera instancia fueron correctamente aplicadas en forma exclusiva a la demandada vencida, por lo que el recurso debe ser rechazado en todas sus partes. </p>
<p>As&iacute; lo voto</p>
<p>SOBRE LA MISMA CUESTI&Oacute;N, EL DR. BERMEJO DIJO:</p>
<p>Que adhiere por sus fundamentos, al voto precedente.</p>
<p>SOBRE LA SEGUNDA CUESTI&Oacute;N, EL DR. MAR&Iacute;N DIJO:</p>
<p>I. Las costas</p>
<p>Las costas por la tramitaci&oacute;n del recurso de apelaci&oacute;n deben imponerse a la parte demandada apelante, por haber resultado vencida (conf. art. 36 del C.P.C.).</p>
<p>II. Los honorarios</p>
<p>La regulaci&oacute;n de honorarios a los profesionales intervinientes, se practica de conformidad con lo dispuesto en los arts. 2, 3, 4, 15 y 31 de la Ley 3641, tomando como base regulatoria la suma resultante de adicionar los honorarios regulados a los profesionales de la parte actora (en el punto II- de la parte dispositiva de la sentencia de primera instancia) y el cincuenta por ciento (50 %) de la tasa de justicia, aportes jubilatorios y derecho fijo abonados por inicio de la demanda (fs. 2/4 y fs. 22/23), por representar el valor de la pretensi&oacute;n recursiva.</p>
<p>As&iacute; lo voto.</p>
<p>SOBRE LA MISMA CUESTI&Oacute;N, EL DR. BERMEJO DIJO:</p>
<p>Que adhiere por sus fundamentos, al voto precedente.</p>
<p>Con lo que se dio por terminado el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA N&deg;</p>
<p>Y VISTOS:</p>
<p>Por lo que resulta del acuerdo precedentemente celebrado, se </p>
<p>RESUELVE:</p>
<p>I. RECHAZAR el recurso de apelaci&oacute;n interpuesto a fojas ciento sesenta y uno (fs. 61), y en consecuencia, CONFIRMAR en todas sus partes la sentencia de fojas ciento cincuenta y cinco barra ciento cincuenta y ocho (fs. 155/158), de autos.</p>
<p>II. IMPONER las costas de Alzada a la parte demandada apelante.</p>
<p>III. REGULAR los honorarios por la labor cumplida en esta instancia, a favor: del Dr. OMAR ERNESTO ARAB, la suma PESOS DOS MIL CUATROCIENTOS OCHENTA Y SEIS CON CINCO CENTAVOS ($ 2.486,05); al Dr. GUSTAVO DANIEL DELPOZZI, la suma de PESOS SETECIENTOS CUARENTA Y CINCO CON OCHENTA CENTAVOS ($ 745,80); y a favor del Dr. GUILLERMO JOS&Eacute; RUIZ, la suma de PESOS MIL SETECIENTOS CUARENTA CON VEINTITR&Eacute;S CENTAVOS ($ 1.740,23).</p>
<p>IV. HACER SABER a quienes resulten obligados al pago de los honorarios profesionales regulados en la presente, que deber&aacute;n, en su caso, pagar el importe correspondiente al Impuesto al Valor Agregado sobre los mismos, de corresponder seg&uacute;n la condici&oacute;n que presente el profesional acreedor respecto de dicho tributo a la fecha del pago.</p>
<p>NOTIF&Iacute;QUESE por c&eacute;dula de oficio y oportunamente bajen.</p>
<p>De conformidad con lo dispuesto por el art. 141, inc. I, segundo p&aacute;rrafo, del C.P.C.C.T. (Ley 9.001), se hace constar que no firma la presente resoluci&oacute;n la Dra. LILIANA GAITAN por haberse acogido al beneficio jubilatorio. </p>
<p>Dr. Sebasti&aacute;n Mar&iacute;n - Dr. Dario F. Bermejo.</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
/*//var ide = '<?php //echo $edi; ?>';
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
*/

</script>

</body>
</html>
