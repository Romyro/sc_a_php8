<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
$edi="erreius";
//$edi="ij";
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

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PASTRAN</title>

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
#erreius .cita{color:#485e57; font-weight:bold; }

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
	<div class="expediente">PASTRAN, BALDOMERO FABI&Aacute;N C/ECOGAS SA S/DA&Ntilde;OS Y PERJUICIOS</div>
	<div class="fecha">10/05//2018</div>
	<div class="tribunal">Suprema Corte de Justicia - Sala PRIMERA - Mendoza </div>
		
	<div id="ediOrigen">
		<div id="erreius">
			<p><a href="<?php echo $web; ?>" title="Erreius" target="_blank"><img src="../editoriales/images/erreius-logo-gris.png" alt="Erreius" width="70"></a> - <span class="cita">
Cita digital: IUSJU030310E</span></p>
			<p>Se rechaza el recurso extraordinario provincial interpuesto y se confirma la sentencia que atribuy&oacute; a la empresa prestadora del servicio de gas la responsabilidad por la ca&iacute;da del actor en un pozo en la calle sin se&ntilde;alizar, al constatarse que la demandada hab&iacute;a estado realizando obras de distribuci&oacute;n del servicio de gas en la zona, para cuya concreci&oacute;n deb&iacute;an realizarse pozos en la calzada, y sin que haya logrado acreditar la finalizaci&oacute;n definitiva de la obra.</p>
			
			<div class="sumarios">
				<p><b>Sumario</b></p>
				<p><b>RECURSO EXTRAORDINARIO</b> <br><b>Improcedencia. Valoraci&oacute;n de la prueba. Arbitrariedad de sentencia</b> <br>La potestad de seleccionar y valorar el material probatorio configura -en principio- una facultad privativa del tribunal de juicio, que solo puede ser revisada en la instancia extraordinaria en supuestos de arbitrariedad de la sentencia. Por ello, y en tanto no se muestre como arbitrario o absurdo el razonamiento, no corresponde que sea modificado en esta instancia por cuanto involucra la potestad discrecional amplia y exclusiva de los jueces inferiores para la valoraci&oacute;n de las circunstancias f&aacute;cticas.</p>
		  </div>			
	  </div>					
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
<div id="texto" class="datos">
	<p><b>Texto completo</b></p>
	<p>En Mendoza, a diez d&iacute;as del mes de mayo de dos mil dieciocho, reunida la Sala Primera de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa n&deg; 13-00630693-9/1 (010305-52285), caratulada: &ldquo;DISTRIBUIDORA DE GAS CUYANA S.A. EN J&deg; 118859/52285 PASTRAN, BALDOMERO FABIAN C/ ECOGAS S.A. S/ D. Y P. (ACCIDENTE DE TR&Aacute;NSITO) P/ REC.EXT.DE INCONSTIT-CASACI&Oacute;N&rdquo;-</p>
<p>De conformidad con lo decretado a fojas 84 qued&oacute; establecido el siguiente orden de estudio en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal: primero: DR. ALEJANDRO P&Eacute;REZ HUALDE; segundo: DR. JULIO RAM&Oacute;N G&Oacute;MEZ; tercero: DR. PEDRO JORGE LLORENTE.</p>
<p>ANTECEDENTES:</p>
<p>A fojas 17/36, Distribuidora de Gas Cuyana S.A., por intermedio de representante interpone recursos extraordinarios de Inconstitucionalidad y Casaci&oacute;n en contra de la resoluci&oacute;n dictada por la Quinta C&aacute;mara en lo Civil, Comercial, Minas, de Paz y Tributario de la Primera Circunscripci&oacute;n Judicial, 336/350 de los autos n&deg; 118.859/52.285, caratulados &ldquo;PASTRAN BALDOMERO, FABIAN C/ ECOGAS S.A. P/ D Y P&rdquo;.</p>
<p>A fojas 59 y vta., se admiten formalmente los recursos deducidos y se ordena correr traslado a la parte contraria, quien contesta a fojas 60/62 vta. solicitando su rechazo con costas.</p>
<p>A fojas 77/78, obra el dictamen de Procuraci&oacute;n General del Tribunal, quien aconseja la admisi&oacute;n de los recursos deducidos.</p>
<p>A fojas 83, se llama al acuerdo para dictar sentencia y, a fojas 84, se deja constancia del orden de estudio efectuado en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal.</p>
<p>De conformidad con lo establecido en el art. 160 de la Constituci&oacute;n de la Provincia, se plantean las siguientes cuestiones a resolver:</p>
<p>PRIMERA CUESTI&Oacute;N: &iquest;Es procedente el recurso extraordinario provincial interpuesto?</p>
<p>SEGUNDA CUESTI&Oacute;N: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>TERCERA CUESTI&Oacute;N: Costas.</p>
<p>A LA PRIMERA CUESTI&Oacute;N, EL DR. ALEJANDRO P&Eacute;REZ HUALDE, DIJO:</p>
<p>I.- RELATO DE LA CAUSA.</p>
<p>Los hechos relevantes para la resoluci&oacute;n del presente recurso son los siguientes:</p>
<p>1.- A fs. 9/13, obra demanda por da&ntilde;os y perjuicios, iniciada por el Sr. Baldomero Fabi&aacute;n Pastran, a fin de reclamar a ECOGAS le abone la suma de $40.000, correspondientes al perjuicio sufrido al caer en la calzada, el d&iacute;a 13/03/08, por trabarse la rueda delantera de su rodado en un pozo que se encontraba en el pavimento, el cual habr&iacute;a sido realizado por la demandada y que no se encontrar&iacute;a debidamente se&ntilde;alizado. Ofrece como prueba el sumario N&deg; 96, Av. Accidente con intervenci&oacute;n Subcomisar&iacute;a El Algarrobal (identificado en este Tribunal como A.E.V. N&deg; 98.517/4), del cual surge lo siguiente:</p>
<p>* A fs. 1, rola denuncia efectuada por el actor en la cual refiere haber ca&iacute;do en un pozo abierto sobre la calzada, de una profundidad de cuarenta cent&iacute;metros por un ancho de unos 80 cent&iacute;metros, por lo que perdi&oacute; el equilibrio de su bicicleta, expresa que no exist&iacute;a se&ntilde;alizaci&oacute;n en la esquina, que no estaba iluminado el pozo, ni pose&iacute;a vallado de seguridad alguno y que fue ejecutado unos dos meses atr&aacute;s por personal de ECOGAS;</p>
<p>* A fs. 3, obra acta de inspecci&oacute;n ocular, de la cual surge que existe en la calle un pozo abierto en el pavimento de un di&aacute;metro aproximado de ochenta cent&iacute;metros y una profundidad de entre 30 a 40 cent&iacute;metros, relata adem&aacute;s que inspeccionado el lugar no se pueden hallar rastros, huellas o indicios que ayuden al esclarecimiento del hecho.</p>
<p>2.- A fs. 27, de los autos principales, contesta demanda Distribuidora de Gas Cuyana, quien niega expresamente todo el episodio que se expone en la demanda desde la existencia misma del pozo, hasta el supuesto accidente y secuelas. Asimismo, niega que su representada hubiera realizado un pozo.</p>
<p>3.- A fs. 39, obra auto de sustanciaci&oacute;n de la prueba.</p>
<p>4.- A fs. 138, obra declaraci&oacute;n testimonial del Sr. Ra&uacute;l Ferreyra, quien reconoce ser vecino del actor y sostiene ser testigo presencial del accidente, que el mismo se produjo por un pozo, que no exist&iacute;a ning&uacute;n tipo de se&ntilde;al, que el di&aacute;metro era grande, como un metro, pero la profundidad era m&aacute;s grande todav&iacute;a, destaca que se ve&iacute;a un ca&ntilde;o y que el actor sufri&oacute; diversas lesiones.</p>
<p>5.- A fs. 139, obra declaraci&oacute;n testimonial del Sr. Jos&eacute; Luis Avila, quien refiere ser consuegro del actor, que le informaron que &eacute;l hab&iacute;a ca&iacute;do en el pozo de ECOGAS, que el mismo no ten&iacute;a ning&uacute;n tipo de se&ntilde;alizaci&oacute;n que advirtiera su presencia, que ten&iacute;a un di&aacute;metro de un metro cuadrado. Afirma que el pozo lo hizo ECOGAS y que ellos hab&iacute;an estado trabajando en todo el barrio, haciendo todos los cruces. Desconoce si las camionetas dec&iacute;an ECOGAS, pero sabe que ellos andaban haciendo los pozos y relata que en la ropa de los obreros no dec&iacute;a ECOGAS. Manifiesta que hicieron un t&uacute;nel y por ah&iacute; pasaron la red de gas, que nadie se lo dijo pero &eacute;l lo vio cuando estaban realizando la red de gas. Indica que trabaja en la minera Luj&aacute;n, pero reconoce no tener conocimiento respecto de redes de gas y de materiales que se utilizan.</p>
<p>6.- A fs. 198/198, obra pericia de ingeniero mec&aacute;nico que destaca que el pozo se encontraba sobre el costado oeste de calle Mois&eacute;s Stubert, metros antes de llegar a la intersecci&oacute;n con calle Gral. Paz, ten&iacute;a un di&aacute;metro aproximado de 80 cent&iacute;metros y una profundidad aproximada de entre 30 y 40 cent&iacute;metros. Aclara que al momento de la colisi&oacute;n la visibilidad no era buena, con sectores de escasa o nula iluminaci&oacute;n de luz de mercurio y que, en funci&oacute;n de las constancias obrantes en autos, no exist&iacute;a se&ntilde;alizaci&oacute;n alguna que indicara la existencia del pozo. Asimismo, al contestar las observaciones a fs. 262 indica que no tiene la certeza de que realmente fuera &eacute;sta la empresa que a cargo de los trabajos en el lugar.</p>
<p>7.- A fs. 243, obra declaraci&oacute;n testimonial del Sr. Abel N&eacute;stor Godoy, quien reconoce ser empleado de ECOGAS, siendo su cargo supervisor de obras. Manifiesta que el 4 de diciembre se hizo el acta de transferencia y antes del 25/12, el acta provisoria, que implica que la obra est&aacute; terminada y solo resta su habilitaci&oacute;n con gas. Niega deficiencias de se&ntilde;alizaci&oacute;n en la obra y que para fecha 13/03/08 hayan habido trabajos pertenecientes a la obra de gas en la esquina de General Paz y Stubert, afirmando que &eacute;sta &uacute;ltima era de tierra.</p>
<p>8.- A fs. 244, obra declaraci&oacute;n del Sr. Gustavo Adolfo Maceira, el cual afirma tambi&eacute;n ser empleado de la empresa ECOGAS, siendo l&iacute;der de obras externas e internas al momento de la declaraci&oacute;n. Refiere que el rol de ECOGAS respecto de la obra de construcci&oacute;n de la red de Distribuci&oacute;n de Gas en El Algarrobal es la supervisi&oacute;n t&eacute;cnica, control y mantenimiento de las redes y operaci&oacute;n. Indica que el comitente de esas obras fue el Ministerio de Infraestructura y la contratista fue una U.T.E. ICEO - Catalcon. Niega deficiencias de se&ntilde;alizaci&oacute;n en la obra. Adem&aacute;s, relata que el acta de recepci&oacute;n provisoria fue el 18/12/2007 y que, para el 13/03/08 no exist&iacute;an trabajos en el lugar porque la obra estaba terminada. Finalmente, menciona que para fecha 04/12/07, ECOGAS se hizo cargo de la operaci&oacute;n y mantenimiento de la red, mediante transferencia de los derechos de la obra.</p>
<p>9.- A fs. 290/293, obra sentencia de primera instancia, la cual hace lugar a la demanda deducida por el actor, condenando a ECOGAS S.A. a abonar la suma de PESOS DIEZ MIL QUINIENTOS ($ 10.500).</p>
<p>10.- A fs. 294, apela la actora y, a fs. 297 y 298, hacen lo propio demandada y sus letrados por su propio derecho.</p>
<p>11.- A fs. 336/350, obra sentencia de C&aacute;mara, la cual rechaza el recurso de apelaci&oacute;n interpuesto por ECOGAS S.A. y hace lugar parcialmente al recurso planteado por la parte actora. Argumenta, en cuanto es materia del presente recurso, lo siguiente:</p>
<p>* Los testimonios de los Sres. Godoy y Maceiro no enervan las declaraciones prestadas por los Sres. Ferreyra y &Aacute;vila, ni descalifican las constancias del acta policial, la cual resulta suficiente para dar por acreditada la existencia y dimensiones del pozo, que provoca la ca&iacute;da de la actora.</p>
<p>* Las declaraciones de los Sres. Godoy y Maceiro deben valorarse teniendo en cuenta que se trata de empleados en relaci&oacute;n de dependencia con la parte demandada y adem&aacute;s se trata de dos personas interesadas en que se considere real la versi&oacute;n de la accionada, respecto a la inexistencia del pozo y de que las obras se encontraban concluidas, desde que el primero era supervisor de obra y el segundo l&iacute;der de obras externas e internas.</p>
<p>* No puede aceptarse los dichos de estos testigos sobre la inexistencia de pozos en la zona desde el momento que pesaba sobre ellos el control de la correcta realizaci&oacute;n de la red de gas.</p>
<p>* No puede tampoco darse por probada la conclusi&oacute;n total de la obra, ya que en el mes de diciembre se habr&iacute;a realizado la transferencia y la recepci&oacute;n provisoria de la obra, la que no excluya que pudieran quedar posibles pozos sin estar completamente tapados.</p>
<p>* Adem&aacute;s, los testigos no dan raz&oacute;n de sus dichos debiendo tenerse presente que la transferencia definitiva y la firma de un acta de entrega provisoria debieron ser acreditadas mediante prueba instrumental o informativa.</p>
<p>* Resulta insuficiente para descalificar el testimonio de Ferreyra que refiriera dimensiones diferentes del tama&ntilde;o del pozo, cuando el testigo lo vio de noche, concuerda en la falta de se&ntilde;alizaci&oacute;n y procuraba ayudar a la v&iacute;ctima.</p>
<p>* Tampoco resulta relevante que &Aacute;vila hubiera manifestado que el personal que trabajaba en la obra no ten&iacute;a logos ni distintivos de ECOGAS, pues no se encuentra controvertido que la obra la realizaba un tercero.</p>
<p>* Al haber quedado acreditada la participaci&oacute;n de ECOGAS en la obra de distribuci&oacute;n de gas de El Algarrobal y que para ello se realizaban pozos, no resulta aceptable el planteo de falta de legitimaci&oacute;n sustancial pasiva porque nunca se prob&oacute; la conclusi&oacute;n definitiva de la obra en debida forma, por lo que la demandada despu&eacute;s de la entrega provisoria, reviste la condici&oacute;n de guardiana respecto de la obra y del pozo que provoca el accidente.</p>
<p>II- ACTUACI&Oacute;N EN INSTANCIA EXTRAORDINARIA.</p>
<p>A) AGRAVIOS DE LA RECURRENTE.</p>
<p>Recurso de Inconstitucionalidad</p>
<p>La quejosa aduce que en la sentencia recurrida no se ha efectuado una valoraci&oacute;n cr&iacute;tica de las pruebas producidas en la causa, violando el principio de congruencia en raz&oacute;n de no atenerse a todo lo alegado y debidamente probado y admitido en la causa. Expresa que:</p>
<p>* La sentencia de C&aacute;mara no se hizo cargo del principal planteo impugnatorio: la err&oacute;nea aplicaci&oacute;n del art. 1113 C.C. al haber hecho responsable a la demandada como due&ntilde;a o guardiana de un pozo en la v&iacute;a p&uacute;blica, el cual es un bien del dominio p&uacute;blico perteneciente a la municipalidad.</p>
<p>* ECOGAS es due&ntilde;a y guardiana exclusivamente de la red de distribuci&oacute;n que se encuentra dos metros bajo tierra. No es due&ntilde;a ni guardiana de la calzada, bajo cuya superficie se encuentran distintos tendidos de redes, tales como los de agua y cloacas. Lo expuesto surge de la reglamentaci&oacute;n vigente para obras de gas (NAG 113), art. 28 y de la Ley Org&aacute;nica de Municipalidades 1079, art. 11. Nada dijo la sentencia de C&aacute;mara sobre este embate impugnativo.</p>
<p>* La sentencia de primera instancia contiene marcados errores de apreciaci&oacute;n y valoraci&oacute;n de las pruebas testimoniales que fueron convalidados por la C&aacute;mara. Los testigos Godoy y Maceira declararon sobre cuestiones distintas del Sr. Ferreyra, por lo cual la sentencia es arbitraria al afirmar que las declaraciones de los primeros no alcanzan para enervar los dichos del segundo y las constancias del acta policial.</p>
<p>* La &uacute;nica contradicci&oacute;n es de la declaraci&oacute;n del Sr. &Aacute;vila consuegro del actor, quien sin dar razones de sus dichos afirma que el pozo existente en el lugar corresponde a una obra de la red de gas. Esa declaraci&oacute;n es incompatible con los dichos de Godoy y Maceira y tampoco surge del AEV ning&uacute;n elemento que vincule a la demandada con la ejecuci&oacute;n del pozo.</p>
<p>* La sentencia de C&aacute;mara analiza exclusivamente la supuesta subjetividad de los testigos Maceira y Godoy y no hace an&aacute;lisis de subjetividad alguno de los testigos del actor, siendo que &Aacute;vila es consuegro del actor y Ferreyra, vecino del mismo.</p>
<p>* La &uacute;nica prueba sobre la ocurrencia del accidente es el testimonio del vecino Ferreyra que difiere notablemente con las caracter&iacute;sticas del pozo descriptas en el acta policial, ya que atribuye al pozo un tama&ntilde;o de un metro de di&aacute;metro y m&aacute;s de un metro de profundidad y afirma que el actor trab&oacute; la rueda en el pozo. No obstante, si tales hubieran sido las dimensiones del pozo, el ciclista habr&iacute;a ca&iacute;do en su interior.</p>
<p>* Adem&aacute;s, ninguno de los testigos, ni Ferreyra ni &Aacute;vila fueron mencionados por el actor como testigos del hecho en oportunidad de interponer la denuncia policial.</p>
<p>* La sentencia de C&aacute;mara incurri&oacute; en arbitraria descalificaci&oacute;n de los testigos Maceira y Godoy que son testigos m&aacute;s que id&oacute;neos porque teniendo a su cargo la inspecci&oacute;n de las obras, son quienes est&aacute;n en mejores condiciones que ning&uacute;n otro para informar tal extremo. Asimismo, se trata de dependientes que se desempe&ntilde;an como funcionarios de una empresa prestadora del servicio p&uacute;blico, ente p&uacute;blico no estatal y a su respecto considera aplicable la jurisprudencia conforme la cual los agentes estatales pueden concurrir como testigos en los litigios en que sean parte lar reparticiones y debiendo presumirse la veracidad.</p>
<p>* Ambos testigos (Maceira y Godoy) coinciden en que la obra termin&oacute; en diciembre de 2007, momento en el cual se produjo la recepci&oacute;n provisoria de la obra, tres meses antes del accidente y que en ese momento no hab&iacute;a pozos en el lugar, ni trabajos relacionados con la obra de gas.</p>
<p>* La recepci&oacute;n provisoria significa que la obra se encuentra totalmente ejecutada, liberando a la constructora de los vicios aparentes, salvo las deficiencias que expresamente se dejen salvadas en el acta, comenzando el plazo de garant&iacute;a por los vicios ocultos que debe reparar la constructora.</p>
<p>* Si se considera que los testimonios son contradictorios entre s&iacute;, y sin que pueda darse cr&eacute;dito a unos sobre otros, debe prescindirse de la prueba testimonial.</p>
<p>* No se ha podido demostrar que las lesiones del actor las haya sufrido por ca&iacute;da en dicho pozo, ni tampoco que haya sido la demandada la que ejecut&oacute; el pozo, ni que ella se a due&ntilde;a o guardiana del mismo.</p>
<p>Recurso de Casaci&oacute;n:</p>
<p>Sostiene la demandada que se aplic&oacute; una norma que no correspond&iacute;a, art. 1113 C.C. y que se dej&oacute; de aplicar la que s&iacute; correspond&iacute;a, Ley N&deg; 1079, con los siguientes argumentos:</p>
<p>* Relata que ECOGAS es due&ntilde;a y guardiana exclusivamente de la red de distribuci&oacute;n de gas natural que se encuentra dos metros bajo tierra y que opera y mantiene a los fines de la prestaci&oacute;n del servicio p&uacute;blico a su cargo.</p>
<p>* No es due&ntilde;a ni guardiana de la calzada, bajo cuya superficie se encuentran distintos tendidos de redes para la prestaci&oacute;n de los distintos servicios p&uacute;blicos domiciliarios.</p>
<p>* El fallo recurrido dej&oacute; de aplicar las normas t&eacute;cnicas del servicio de gas (NAG 113, art. 28, conforme el cual la responsabilidad por la reparaci&oacute;n de los pavimentos y otras instalaciones de superficie es de responsabilidad compartida entre el contratista y el futuro usuario) y la Ley Org&aacute;nica de Municipalidades (Ley N&deg; 1079, art. 11, en virtud del cual la municipalidad ejerce jurisdicci&oacute;n sobre los bienes de uso p&uacute;blico municipal, como las calles).</p>
<p>B) CONTESTACI&Oacute;N DE LA RECURRIDA.</p>
<p>A fs. 60/62, contesta traslado la actora y solicita el rechazo de los recursos interpuestos por la demandada. Argumenta que el actor logr&oacute; acreditar la existencia y caracter&iacute;sticas del pozo donde se produjo el accidente, por medio de testigos y acta de procedimiento policial. Menciona que el actor logr&oacute; probar asimismo que la raz&oacute;n de la existencia de tal pozo era la realizaci&oacute;n de trabajos efectuados en la zona por ECOGAS consistentes en la colocaci&oacute;n de la red de gas para El Algarrobal y que, en el lugar donde se produce el accidente se efectuaron las obras de tendido de red de gas y que, tan s&oacute;lo unos meses antes del infortunio, se hab&iacute;a realizado la entrega provisoria de la obra. Destaca que la demandada no prob&oacute; la transferencia y entrega de la obra mediante la documentaci&oacute;n pertinente y que, de todas formas, &eacute;sta revestir&iacute;a el car&aacute;cter de provisoria, manteniendo la responsabilidad por la guarda de los pozos que se hicieron para efectuar las obras de red de gas. Menciona adem&aacute;s que los juzgadores tienen libertad para la valoraci&oacute;n de la prueba testimonial y que las cr&iacute;ticas a los testimonios de Ferreyra y &Aacute;vila son superficiales y no hacen sospechar de parcialidad. Finalmente, indica que la responsabilidad de los proveedores del servicio debe analizarse bajo la lupa de la Ley N&deg; 24.240.</p>
<p>III- LA CUESTI&Oacute;N A RESOLVER.</p>
<p>La cuesti&oacute;n a resolver consiste en determinar si resulta arbitraria o normativamente incorrecta la sentencia que hace lugar a una acci&oacute;n interpuesta en contra de Distribuidora de Gas Cuyana S.A., por los da&ntilde;os sufridos como consecuencia de la ca&iacute;da de un ciclista a causa de un pozo en la calzada, considerando que ha quedado acreditada la participaci&oacute;n de la demandada en la realizaci&oacute;n de la obra de Distribuci&oacute;n de Gas en la zona, que para ello se efectuaban pozos y que no se ha probado la conclusi&oacute;n definitiva de la obra en debida forma, por lo que la demandada manten&iacute;a despu&eacute;s de la entrega provisoria la calidad de guardiana de la obra y del pozo que provoc&oacute; el accidente.</p>
<p>IV- AN&Aacute;LISIS DE LA CAUSA</p>
<p>A) DERECHO TRANSITORIO</p>
<p>En este punto cabe destacar que, tanto la legislaci&oacute;n de fondo (C&oacute;digo Civil de V&eacute;lez), como la legislaci&oacute;n de forma (C.P.C. de Podetti), se encuentran derogados, habiendo sido reemplazados por la entrada en vigencia del nuevo C&oacute;digo Civil y Comercial de la Naci&oacute;n y el nuevo C&oacute;digo Procesal Civil, Comercial y Tributario de Mendoza, raz&oacute;n por la cual corresponde analizar primeramente la legislaci&oacute;n que se aplicar&aacute; al caso.</p>
<p>En relaci&oacute;n a la legislaci&oacute;n de fondo, el criterio al cual ha adherido este Tribunal es el siguiente &ldquo;los hechos da&ntilde;osos acaecidos antes del 1&deg; de agosto de 2015 se rigen por el C&oacute;digo Civil. Esta regla rige los siguientes aspectos: (i) todos los presupuestos de la responsabilidad civil como relaci&oacute;n creditoria: la antijuridicidad; los factores de atribuci&oacute;n; la relaci&oacute;n causal y el da&ntilde;o; (ii) la legitimaci&oacute;n para reclamar; (iii) la p&eacute;rdida de chances como da&ntilde;o resarcible, a&uacute;n si se trata de da&ntilde;os causados en las relaciones de consumo&rdquo; (&ldquo;La aplicaci&oacute;n del C&oacute;digo Civil y Comercial a las relaciones y situaciones jur&iacute;dicas existentes&rdquo; - Segunda Parte - A&iacute;da Kemelmajer de Carlucci - Ed. Rubinzal Culzoni - 1&deg; edici&oacute;n - Santa Fe - 2016 - p&aacute;gina: 232). En virtud de ello, por aplicaci&oacute;n del art. 7 C.C.C.N. y la doctrina precedentemente rese&ntilde;ada, a los fines de la determinaci&oacute;n de la responsabilidad y an&aacute;lisis de sus presupuestos, entre ellos, la relaci&oacute;n de causalidad del hecho da&ntilde;oso con los da&ntilde;os, corresponde la aplicaci&oacute;n de la ley vigente al momento del accidente (13/03/08), es decir, el C&oacute;digo Civil de V&eacute;lez.</p>
<p>Asimismo, atento la entrada en vigencia a partir del 01 de febrero de este a&ntilde;o del nuevo C&oacute;digo Procesal Civil, Comercial y Tributario, el cual ha establecido la existencia de un &uacute;nico recurso extraordinario provincial (arts. 145 y ss. del C.P.C.C.yT.M.), entiendo que los recursos interpuestos y admitidos en esta instancia, deben ser tratados en forma conjunta, sin distinci&oacute;n de lo que antes era materia de uno u otro recurso (Inconstitucionalidad o Casaci&oacute;n), por no ser aplicable actualmente la diferenciaci&oacute;n mencionada.</p>
<p>B) PRINCIPIOS LIMINARES QUE RIGEN EL RECURSO EXTRAORDINARIO PROVINCIAL.</p>
<p>En cuanto a la arbitrariedad f&aacute;ctica, esta Sala tiene dicho que la misma es canalizable a trav&eacute;s del recurso de Inconstitucionalidad, pero con el mismo criterio rector de la Corte Federal, en funci&oacute;n de la excepcionalidad del remedio extraordinario y lo dispuesto por el art. 145 del C.P.C.C.yT.M., interpreta restrictivamente las causales. Lo contrario significar&iacute;a hacer de &eacute;sta una tercera instancia ordinaria contraviniendo todo el sistema constitucional recursivo. Por eso, el rechazo del recurso por este Tribunal no significa necesariamente que comparta la soluci&oacute;n del fallo, sino tan s&oacute;lo que est&aacute; impedido de conocerlo, por resultar irrevisable si no se acredita el vicio de manifiesta arbitrariedad. Parafraseando un voto de los Dres. Petracchi y Caballero podr&iacute;a decirse que de la calidad de Suprema que inviste la Corte Provincial no cabe deducir que posea una jurisdicci&oacute;n omnicomprensiva, que le permita avocarse al conocimiento de cualquier causa cuya soluci&oacute;n no comparta. De adoptarse tal temperamento, se establecer&iacute;a que la Suprema Corte es la depositaria original de todo el Poder Judicial de la Provincia y que todos los dem&aacute;s &oacute;rganos judiciales lo ejercen por una suerte de delegaci&oacute;n, idea err&oacute;nea a la luz de los principios constitucionales (Ver voto en sentencia del 11/09/1984, Hilaria Pascual c/Blubana SA ED 111-512) (SCJM, Autos N&deg; 73.307 caratulada: Previtera, Jos&eacute; Jes&uacute;s en j&deg; 108.190/26.209 Rey, Alberto y Ot. c/ Jos&eacute; Jes&uacute;s Previtera p/ Cump. de Contrato s/ Inc. Cas., 12/12/2002).</p>
<p>Asimismo, en relaci&oacute;n al recurso de Casaci&oacute;n que regulaban los incs. 3 y 4 del art. 161 del C.P.C. y su nota, se ha decidido que es imprescindible que el recurrente se&ntilde;ale en qu&eacute; consiste la err&oacute;nea interpretaci&oacute;n legal y de qu&eacute; forma ese vicio ha determinado que la resoluci&oacute;n recurrida sea total o parcialmente contraria a las pretensiones del recurrente; consecuentemente, no basta invocar una norma, ni enunciar su contenido sino que el quejoso debe explicitar cu&aacute;l es la interpretaci&oacute;n que corresponde o el principio que debe aplicarse y a qu&eacute; resultados lleva (LS 67-227; LA 86-153; 98-197). En otros t&eacute;rminos, la sola afirmaci&oacute;n de una tesis jur&iacute;dica no basta para configurar un agravio reparable por casaci&oacute;n, desde que es absolutamente necesaria la demostraci&oacute;n del error de interpretaci&oacute;n atribuido, a fin de que los argumentos de la queja alcancen la entidad requerida por el C&oacute;d. Proc. Civil (LS 127-1; 105-432; 147-442; 156-214).</p>
<p>Los criterios expuestos se aplican a&uacute;n hoy, con la vigencia del nuevo C.P.C.C.yT.M., el cual unific&oacute; el recurso extraordinario de Inconstitucionalidad y de Casaci&oacute;n, que ahora constituyen un recurso extraordinario provincial &uacute;nico, estableciendo adem&aacute;s, en el art. 145 inc. III C.P.C.C.yT.M., que este recurso es de interpretaci&oacute;n y aplicaci&oacute;n restrictiva, en raz&oacute;n de la naturaleza especial de esta instancia.</p>
<p>C) SOLUCI&Oacute;N DEL CASO.</p>
<p>Anticipo mi opini&oacute;n, discordante con lo expuesto por la Procuraci&oacute;n General de este Tribunal, en el sentido de que los recursos interpuestos deben ser rechazados, por las razones que expondr&eacute; a continuaci&oacute;n.</p>
<p>La sentencia recurrida debe analizarse bajo las premisas expuestas en el apartado precedente, no advirti&eacute;ndose desde esta &oacute;ptica que la misma adolezca de los vicios que le han sido imputados, conforme surge de la prueba rendida en la causa. Ello as&iacute; en virtud de que, los razonamientos del pronunciante no se muestran como apartados de las constancias objetivas de la causa, no contrar&iacute;an las reglas de la l&oacute;gica, ni se apoyan en consideraciones dogm&aacute;ticas o carentes de razonabilidad, no vislumbr&aacute;ndose tampoco una err&oacute;nea interpretaci&oacute;n normativa, como lo exige la excepcionalidad del remedio intentado.</p>
<p>Ciertamente, la C&aacute;mara analiza las testimoniales rendidas en la causa, dando las razones por las cuales descarta los testimonios de los Sres. Godoy y Maceira en cuanto a la existencia del pozo en cuesti&oacute;n, por ser &eacute;stos empleados de la demandada y pesar sobre ellos el control de la correcta realizaci&oacute;n de la red de gas. Considera tambi&eacute;n, que no puede darse por probada la conclusi&oacute;n total de la obra por la recepci&oacute;n provisoria de la misma, la cual, no ha sido acreditada mediante la prueba documental correspondiente y adem&aacute;s, no excluye per se que pudieran quedar posibles pozos sin estar completamente tapados. Analiza tambi&eacute;n las testimoniales de los Sres. Ferreyra y &Aacute;vila en relaci&oacute;n al contexto probatorio de la causa, cotej&aacute;ndolas con el acta policial y las afirmaciones de los testigos de la demandada. Finalmente, refiere que no resulta aceptable el planteo de la demandada en cuanto a la falta de legitimaci&oacute;n pasiva porque ha quedado acreditada la participaci&oacute;n de la realizaci&oacute;n por parte de ECOGAS de la obra de Distribuci&oacute;n de Gas en El Algarrobal y que para ello se realizaban pozos, no habi&eacute;ndose probado la conclusi&oacute;n definitiva de la obra. Ninguna de las afirmaciones rese&ntilde;adas aparece como il&oacute;gica, arbitraria o normativamente incorrecta.</p>
<p>En este sentido, se debe tener presente que &ldquo;La potestad de seleccionar y valorar el material probatorio configura, en principio una facultad privativa del tribunal de juicio, que s&oacute;lo puede ser revisada en la instancia extraordinaria en supuestos de arbitrariedad de la sentencia. Por ello, y en tanto no se muestre como arbitrario o absurdo el razonamiento, no corresponde que sea modificado en esta instancia por cuanto involucra la potestad discrecional amplia y exclusiva de los jueces inferiores para la valoraci&oacute;n de las circunstancias f&aacute;cticas&rdquo;. (Expte.: 13008397176 - PREVENCION ART SA EN J. 44.376 COBOS HECTOR FERMIN C/ PREVENCION ART SA P/ ACCIDENTE - Fecha: 14/06/2017 - SENTENCIA - Tribunal: SUPREMA CORTE - SALA N&deg; 2 - Magistrado/s: PALERMO - VALERIO - ADARO - Ubicaci&oacute;n: LS 530-001).</p>
<p>La recurrente se abroquela en sostener que ha habido arbitrariedad en la valoraci&oacute;n de la prueba efectuada por la C&aacute;mara, que se ha analizado el aspecto subjetivo de las testimoniales de los Seres. Godoy y Maceiro, pero no se ha actuado de tal manera con los testimonios de los Sres. Ferreyra y &Aacute;vila. No obstante, la queja se vislumbra como una mera discrepancia con lo resuelto por la instancia anterior, sin que haya logrado demostrar el quejoso la configuraci&oacute;n de la irrazonabilidad que invoca, sin cuya existencia no es dable a este Tribunal la modificaci&oacute;n de la sentencia dictada por el inferior, debido al acotado &aacute;mbito de esta instancia extraordinaria.</p>
<p>De esta manera, la C&aacute;mara ha analizado que los testigos Godoy y Maceira son empleados de la demandada, encargados de supervisar las obras realizadas en la zona, en cuyo marco se habr&iacute;a realizado el pozo en el cual cay&oacute; el actor, por falta de se&ntilde;alizaci&oacute;n del mismo. Como puede advertirse el an&aacute;lisis efectuado por el tribunal de la instancia anterior no resulta en modo alguno arbitrario al considerar que los testigos en cuesti&oacute;n son personas interesadas en que se considere real la versi&oacute;n de los hechos brindada por la demandada, desde que pesaba sobre ellos el control de la correcta realizaci&oacute;n de la obra de Distribuci&oacute;n de la Red de Gas.</p>
<p>Cuadra se&ntilde;alar adem&aacute;s que los dos testigos de la demandada expresan que la calle Mois&eacute;s Stubert, en donde se encontraba el pozo, era de tierra (el Sr. Godoy lo afirma al contestar la novena pregunta de su interrogatorio (fs. 243) y el Sr. Maceira al contestar la octava pregunta (fs. 244), cuando en el acta de inspecci&oacute;n ocular labrada en el sumario penal, (obrante en autos a fs. 03 del AEV N&deg; 98.517/4), se expresa claramente que la calle Mois&eacute;s Stuber est&aacute; asfaltada y el pozo se encuentra en el pavimento, por lo cual, la declaraci&oacute;n de estos testigos resulta tambi&eacute;n contraria a lo que surge del mencionado instrumento p&uacute;blico, lo que tambi&eacute;n hace dudar de la veracidad de los dichos de los mencionados testigos.</p>
<p>En relaci&oacute;n al testigo Ferreyra, la C&aacute;mara considera sus declaraciones, analizando el error en que incurri&oacute; en relaci&oacute;n a las dimensiones del pozo, pero explicando que restaba relevancia a esa circunstancia porque era de noche y el testigo procuraba ayudar a la v&iacute;ctima, a lo cual agrego que era vecino de la zona, por lo cual, tampoco se vislumbra como inveros&iacute;mil que haya presenciado el accidente. El hecho de que fuera vecino del actor por s&iacute; s&oacute;lo no invalida su testimonio, como pretende la quejosa.</p>
<p>La queja de la recurrente en cuanto a que se trata de un &uacute;nico testigo presencial resulta inconsistente frente a la doctrina y juriprudencia imperantes en la actualidad conforme la cual el principio &ldquo;testis unus testis nullus&rdquo; debe dejarse de lado, pues conforme el principio de la sana cr&iacute;tica racional, la circunstancia de que exista s&oacute;lo un testigo presencial del accidente no habilita por s&iacute; al juzgador a invalidar su testimonio sino solamente a evaluarlo con mayor estrictez, y teniendo en cuenta si el mismo se encuentra reforzado por otras probanzas rendidas en la causa. Este criterio es sostenido por esta Corte, que al respecto ha sostenido que: &ldquo;En materia de valoraci&oacute;n de la prueba, corresponde analizar la testimonial &uacute;nica con mayor rigor que si existieran varias declaraciones en el mismo sentido, a&uacute;n cuando no corresponda restarle valor absolutamente por esa sola circunstancia&rdquo; (Expte.: 108045 - PINILLOS LUIS RAFAEL EN J&deg; 119.461/12.612 MORALES EDUARDO JESUS Y OTS. C/ PI NILLOS LUIS RAFAEL P/ D. Y P. (ACC. DE TRANSITO) S/ INC.Fecha: 19/05/2014 - SENTENCIA - Tribunal: SUPREMA CORTE - SALA N&deg; 1. &Iacute;dem autos n&deg; 13-00606252-5/1 - BERNAL GREGORIO EN J&deg; 191747 / 13-00606252-5 (010302-51156) BERNAL, GREGORIO C/ GONZALEZ, OSCAR ALFREDO Y OTS. S/ DA&Ntilde;OS Y PERJUICIOS P/ REC.EXT.DE INCONSTIT-CASACION Fecha: 16/09/2016).</p>
<p>En cuanto a la declaraci&oacute;n del Sr. &Aacute;vila, el Tribunal de Alzada tambi&eacute;n considera el mismo y analiza sus dichos en relaci&oacute;n al resto del contexto probatorio de la causa, refiriendo que el hecho de que no pudiera se&ntilde;alar que los empleados llevaban logos distintivos de ECOGAS no resulta determinante, atento que no se encuentra controvertido en esta causa que la obra la realizaba una UTE y no Distribuidora de Gas Cuyana por s&iacute; misma. Tampoco se advierte que el hecho de ser consuegro del actor haya influenciado en la declaraci&oacute;n del testigo, que s&oacute;lo refiere que el pozo era de ECOGAS por haber observado los movimientos y trabajos que dicha empresa realizaba en la zona, lo cual no resulta inveros&iacute;mil ni absurdo.</p>
<p>Por lo dem&aacute;s, no es cierto que la &uacute;nica vinculaci&oacute;n del accidente y el pozo con la demandada surja de la declaraci&oacute;n del testigo &Aacute;vila, porque no est&aacute; discutido que la empresa realiz&oacute; obras en la zona, las cuales importaron la realizaci&oacute;n de pozos en la calzada, conforme surge de las propias declaraciones de los testigos Godoy y Maceira. Esta situaci&oacute;n es admitida por la propia demandada y puede ser correlacionada con las afirmaciones de los testigos &Aacute;vila y Ferreyra, as&iacute; como con las constancias del acta policial, que indican la presencia de un pozo en el lugar. Todo ello permite vincular causalmente a la demandada con el da&ntilde;o producido al actor.</p>
<p>Las cr&iacute;ticas efectuadas por la recurrente en relaci&oacute;n a la valoraci&oacute;n de las pruebas testimoniales por los tribunales de grado no alcanzan en modo alguno a demostrar arbitrariedad o ilogicidad en la que habr&iacute;an incurrido los inferiores, vislumbr&aacute;ndose su planteo como una mera disconformidad con la soluci&oacute;n adoptada por las sentencias anteriores, situaci&oacute;n que no permite a este Tribunal efectuar una nueva revisi&oacute;n del material probatorio aportado a la causa, ya realizada oportunamente por las instancias de grado.</p>
<p>De conformidad con los par&aacute;metros apuntados precedentemente, en la especie no se advierte que las pruebas hayan sido valoradas absurdamente. Por ello, a&uacute;n cuando pueda compartirse o no el razonamiento efectuado en la instancia anterior, el mismo no aparece como arbitrario o il&oacute;gico, &uacute;nica causal que admitir&iacute;a la modificaci&oacute;n de la sentencia por la v&iacute;a excepcional del remedio extraordinario intentado (conf. Expte.: 95.897 - KARZOVNIK ALBERTO SALVADOR Y OT. EN J 33.483/110.697 KARZOVNIK A. Y O. EN J 110.697 PROVINCIA DE MENDOZA C/ KARZOVNIK ALBERTO Y OT. S/ EJE. CAMBIARIA P/ REC. APEL. S/ INC. CAS. - Fecha: 31/05/2010 - SENTENCIA - Tribunal: SUPREMA CORTE - SALA N&deg; 1 - Magistrados: B&Ouml;HM-SALVINI-LLORENTE - Ubicaci&oacute;n: LS 414-089).</p>
<p>La demandada se queja adem&aacute;s de que ella no es guardiana de la calzada, sino de la red de gas que se encuentra dos metros bajo tierra, sin hacerse cargo de la afirmaci&oacute;n de la C&aacute;mara en el sentido de que no ha habido conclusi&oacute;n definitiva de la obra, sino meramente provisoria, por lo cual pueden quedar posibles pozos sin estar completamente tapados, a&uacute;n cuando hubieran concluido los trabajos espec&iacute;ficos de conexi&oacute;n del gas. Efectivamente, la &uacute;nica prueba de la existencia de la recepci&oacute;n provisoria de la obra son las afirmaciones de los testigos, cuya subjetividad se ha analizado precedentemente. Ninguna documentaci&oacute;n ha acompa&ntilde;ado la demandada a fin de acreditar la existencia de la recepci&oacute;n provisoria y la fecha de su ocurrencia, a pesar de que ello no resultaba en absoluto dificultoso para su parte.</p>
<p>Adem&aacute;s, a&uacute;n en la mejor hip&oacute;tesis para el recurrente, es decir, considerando que efectivamente ha habido recepci&oacute;n provisoria de la obra, ello no implica que no pueda existir un pozo en la calzada realizado a causa de la misma obra, o que se haya producido por la deficiente reparaci&oacute;n de la calzada, luego de la instalaci&oacute;n efectuada. Ello atento que, al no contar este Tribunal con el acta de recepci&oacute;n provisional, no puede determinarse con certeza que dicha recepci&oacute;n lo haya sido sin ning&uacute;n tipo de observaci&oacute;n por alg&uacute;n detalle o inconveniente que debiera subsanar el contratista, conforme lo dispuesto por el art. 75 de la Ley de Obra P&uacute;blica, dentro de los cuales pudo perfectamente encontrarse el pozo que ocasion&oacute; el accidente o haberse efectuado el mismo para arreglar alg&uacute;n inconveniente en la instalaci&oacute;n realizada, como tampoco puede aseverarse, por la falta de dicho instrumento legal, que la recepci&oacute;n provisoria de la obra haya sido total y no parcial.</p>
<p>En relaci&oacute;n al argumento conforme el cual es el municipio quien tiene jurisdicci&oacute;n sobre los bienes del dominio p&uacute;blico, como las calles, conforme lo dispuesto por la Ley Org&aacute;nica de Municipalidades, ello no empece a que puedan haber responsabilidades concurrentes y que le asista a la demandada responsabilidad como propietaria de la Red de Distribuci&oacute;n de Gas, para cuya construcci&oacute;n se realizaron pozos y por el derecho de ocupaci&oacute;n y uso de bienes del dominio p&uacute;blico que tiene la misma para la colocaci&oacute;n de las instalaciones destinadas a la prestaci&oacute;n del Servicio Licenciado, en cuyo ejercicio se habr&iacute;a realizado el pozo en cuesti&oacute;n, por lo que considero que la quejosa no ha logrado desvirtuar la vinculaci&oacute;n que le fuera atribuida por los tribunales inferiores con los da&ntilde;os sufridos por la actora.</p>
<p>En este sentido puede destacarse que, el Decreto Nacional N&deg; 2435/1992, en su art&iacute;culo 1&deg; otorga a DISTRIBUIDORA DE GAS CUYANA S.A. la licencia para la prestaci&oacute;n del servicio p&uacute;blico de distribuci&oacute;n de gas mediante la operaci&oacute;n de los bienes aportados a la referida Sociedad por GAS DEL ESTADO SOCIEDAD DEL ESTADO y los que en el futuro, adquiera o construya con la autorizaci&oacute;n del ENTE NACIONAL REGULADOR DEL GAS. Asimismo, el mismo decreto, en su Anexo Parte 1, punto 5.5, se ha establecido que las ampliaciones y mejoras que la Licenciataria incorpore a la red de distribuci&oacute;n devengar&aacute;n ipso iure de su propiedad a partir de tal incorporaci&oacute;n.</p>
<p>Por otra parte, se establece en el punto 6.1 del Anexo Parte 1 del Decreto N&deg; 2435/1992 que &ldquo;Mientras est&eacute; a su cargo el Servicio Licenciado, la Licenciataria tendr&aacute; derecho a la ocupaci&oacute;n y uso gratuitos de todas las calles, avenidas, plazas, puentes, caminos y dem&aacute;s lugares de uso p&uacute;blico, incluso su subsuelo y espacio a&eacute;reo, que fueren necesarios para la colocaci&oacute;n de las instalaciones destinadas a la prestaci&oacute;n del Servicio Licenciado, incluyendo las l&iacute;neas de comunicaci&oacute;n y las interconexiones con terceros (...)&rdquo; y, en el punto 6.2., respecto de los trabajos en la v&iacute;a p&uacute;blica, se dispone que &ldquo;La colocaci&oacute;n en la v&iacute;a p&uacute;blica y en otros lugares del dominio p&uacute;blico de las ca&ntilde;er&iacute;as de Distribuci&oacute;n y dem&aacute;s instalaciones necesarias para la prestaci&oacute;n del Servicio Licenciado se ajustar&aacute; a las normas aplicables y prescripciones generales que rijan sobre la materia (...). Estar&aacute;n a cargo de la Licenciataria los gastos y da&ntilde;os que dichos trabajos ocasionen a terceros y a los bienes del dominio p&uacute;blico y privado del Estado nacional, provincial y municipal&rdquo;.</p>
<p>De manera concordante con el art&iacute;culo rese&ntilde;ado, la Ley N&deg; 5916 dispone en el art. 4 que &ldquo;(...) la Sociedad Licenciataria podr&aacute; usar gratuitamente los caminos, calles, puentes, plazas y dem&aacute;s bienes del dominio p&uacute;blico, tanto de jurisdicci&oacute;n provincial como municipal, para colocar ca&ntilde;er&iacute;as e instalaciones, a&eacute;reas o subterr&aacute;neas necesarias para la prestaci&oacute;n del servicio, previa autorizaci&oacute;n de las respectivas autoridades (...)&rdquo;.</p>
<p>Conviene recordar adem&aacute;s que en el mismo Anexo Parte 1, punto 4.2.4., se dispone como obligaci&oacute;n de la Licenciataria del Servicio, la de operar y mantener la Red de Distribuci&oacute;n en condiciones tales que no constituyan peligro para la seguridad de las personas y bienes de sus empleados, usuarios y del p&uacute;blico en general.</p>
<p>En virtud de la normativa expuesta, le cabe responsabilidad a la empresa prestadora del servicio en el presente caso, en el cual se ha acreditado que la empresa hab&iacute;a estado realizando obras de Distribuci&oacute;n del Servicio de Gas en la zona, para cuya concreci&oacute;n deb&iacute;an realizarse pozos en la calzada y se ha demostrado la existencia de un pozo en la calle sin se&ntilde;alizar, que provoc&oacute; la ca&iacute;da del actor, sin que la demandada haya logrado acreditar la finalizaci&oacute;n definitiva de la obra. Por ello, a&uacute;n haciendo m&eacute;rito del argumento del recurrente en orden a la inexistencia de responsabilidad de Distribuidora de Gas Cuyana como guardiana de la obra luego de la entrega y recepci&oacute;n provisoria de la misma por parte del comitente (hip&oacute;tesis que, reitero, no ha sido acreditada en el caso), la conclusi&oacute;n a la que se llegar&iacute;a no se ver&iacute;a modificada, por cuanto le asistir&iacute;a responsabilidad por la calidad de titular de la Red de Distribuci&oacute;n de Gas, para cuya instalaci&oacute;n se realiz&oacute; el pozo en cuesti&oacute;n y en virtud del derecho de ocupaci&oacute;n y uso de bienes del dominio p&uacute;blico, que detenta la Licenciataria del servicio p&uacute;blico, para la instalaci&oacute;n de la mencionada red.</p>
<p>Finalmente, es dable mencionar que no es aplicable la normativa invocada por Distribuidora de Gas Cuyana, art. 28 de la Resoluci&oacute;n NAG N&deg; 113, por la cual pretende eximirse de responsabilidad en el presente caso, atento que la misma consiste en el reglamento para la realizaci&oacute;n de obras a ejecutar por terceros contratadas por el futuro usuario y supervisadas t&eacute;cnicamente por Gas del Estado, situaci&oacute;n que no se da en autos, en donde ha quedado demostrado que la obra consist&iacute;a en la Distribuci&oacute;n de Gas en la zona de El Algarrobal y no una conexi&oacute;n de un futuro usuario a la red de distribuci&oacute;n del servicio p&uacute;blico.</p>
<p>De conformidad a la normativa aplicable al caso y el an&aacute;lisis de la prueba efectuado por los Tribunales inferiores, entiendo que la soluci&oacute;n brindada en la sentencia recurrida no resulta arbitraria ni normativamente incorrecta. Siendo ello as&iacute;, y si mis distinguidos colegas de Sala comparten mi opini&oacute;n, considero que la sentencia cuestionada debe ser confirmada en esta instancia.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los Dres. G&Oacute;MEZ y LLORENTE, adhieren al voto que antecede.</p>
<p>A LA SEGUNDA CUESTI&Oacute;N, EL DR. ALEJANDRO P&Eacute;REZ HUALDE, DIJO:</p>
<p>Atento el modo como se resuelve la cuesti&oacute;n anterior, corresponde rechazar el recurso extraordinario provincial interpuesto a fs. 17/36 y, en consecuencia, confirmar la sentencia obrante a fs. 336/350 de los autos N&deg; 118.859/52.285, caratulados: &ldquo;PASTR&Aacute;N, BALDOMERO FABIAN C/ ECOGAS S.A. P/ D. Y P.&rdquo;, dictada por la Quinta C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario de la Primera Circunscripci&oacute;n Judicial.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los Dres. G&Oacute;MEZ y LLORENTE, adhieren al voto que antecede.</p>
<p>A LA TERCERA CUESTI&Oacute;N, EL DR. ALEJANDRO P&Eacute;REZ HUALDE, DIJO:</p>
<p>De conformidad con la soluci&oacute;n a la que se ha arribado en las cuestiones anteriores, corresponde imponer las costas a la recurrente vencida (art. 36 C.P.C.C.yT.M.).</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los Dres. G&Oacute;MEZ y LLORENTE, adhieren al voto que antecede.</p>
<p>Con lo que se dio por terminado el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>Mendoza, 10 de Mayo de 2018</p>
<p>Y VISTOS:</p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente, la Sala Primera de la Excma. Suprema Corte de Justicia, fallando en definitiva,</p>
<p>RESUELVE:</p>
<p>I.- Rechazar el recurso extraordinario provincial interpuesto a fs. 17/36 y, en consecuencia, confirmar la sentencia obrante a fs. 336/350 de los autos N&deg; 118.859/52.285, caratulados: &ldquo;PASTR&Aacute;N, BALDOMERO FABIAN C/ ECOGAS S.A. P/ D. Y P.&rdquo;, dictada por la Quinta C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario de la Primera Circunscripci&oacute;n Judicial.</p>
<p>II.- Imponer las costas a la recurrente vencida (art. 36 C.P.C.C.yT.M.).</p>
<p>III.- Regular honorarios profesionales de la siguiente manera: a los Dres. Mar&iacute;a Marta MENEGAZZO, en la suma de pesos DOS MIL SETECIENTOS DOCE ($ 2.712); Federico A. CATANESE, en la suma de pesos OCHOCIENTOS TRECE ($ 813) y Gustavo BOULLAUDE, en la suma de pesos MIL OCHOCIENTOS NOVENTA Y OCHO ($ 1.898) (Art. 2, 15 y 31 L.A.).</p>
<p>IV.- Dar a la suma de pesos DOS MIL DOSCIENTOS SESENTA ($ 2.260), de la que dan cuenta las boletas de dep&oacute;sitos obrantes a fs. 39/40, el destino previsto por el art. 47 ap. IV del C.P.C.C.T.M.</p>
<p>Notif&iacute;quese. Of&iacute;ciese.</p>
<p>&nbsp;</p>
<p>DR. ALEJANDRO PEREZ HUALDE</p>
<p>Ministro</p>
<p>DR. JULIO RAMON GOMEZ</p>
<p>Ministro</p>
<p>DR. PEDRO JORGE LLORENTE</p>
<p>Ministro</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
//var ide = '<?php //echo $edi; ?>';
//alert(ide);

/*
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
