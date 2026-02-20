<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="erreius";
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
<title>Hemodi&aacute;lisis</title>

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
	<div class="expediente">Hemodi&aacute;lisis San Mart&iacute;n S.R.L. vs. Gobierno de la Provincia de Mendoza y otro s. Cobro de pesos</div>
	<div class="fecha">07/11/2018</div>
	<div class="tribunal">Quinta C&aacute;mara en lo Civil, Mendoza </div>
		
	<div id="ediOrigen">			
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1479/19</span></p>	
			<div class="sumarios">
				<h4>Contratos conexos o grupos contractuales, redes contractuales - Falta de legitimaci&oacute;n activa - No configuraci&oacute;n</h4>
				<p>Se hace lugar al recurso de apelaci&oacute;n interpuesto por la actora y, en consecuencia, se hace lugar a la demanda deducida y se condena a la demandada a abonar la suma reclamada en concepto de pago del servicio de di&aacute;lisis peritoneal continua ambulatoria a pacientes determinados que est&aacute;n a cargo del Ministerio de Salud con tratamiento dial&iacute;tico cr&oacute;nico. Ello as&iacute;, por cuanto la actora fue adherente al convenio que oportunamente celebr&oacute; la C&aacute;mara Argentina de Servicios y Productos de Terapia Renal con el Gobierno de la Provincia de Mendoza, para brindar los servicios de di&aacute;lisis mencionados; por tanto, si los servicios se prestaron por el prestador adherente y, por contrato, el responsable del pago era el Gobierno, el demandado no puede oponer la defensa de falta de legitimaci&oacute;n, aun cuando en el contrato la Asociaci&oacute;n en su calidad de prestador era el intermediador, con mandato para percibir por ella los pagos, lo que en modo alguno impide la acci&oacute;n directa contra el obligado al pago. Esto se da en el caso por cuanto se trata de un supuesto de &quot;contratos conexos&quot;, todos esos contratos persegu&iacute;an como fin &uacute;ltimo llevar adelante el programa provincial de di&aacute;lisis y por ello no pueden ser vistos o analizados en forma separada o independiente. Existe una finalidad econ&oacute;mica que trasciende la individualidad de cada contrato, una finalidad que se satisface en el conjunto, de manera que si se desequilibra la misma, se afecta todo el sistema y no un solo contrato, vinculando la causa en estos supuestos a sujetos que son parte de distintos contratos, situ&aacute;ndose fuera del v&iacute;nculo bilateral pero dentro del sistema o red contractual.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
				
<div id="texto" class="datos">
	<p>&nbsp;<br><b>Texto completo</b></p>
	<p>En la Ciudad de Mendoza, a los siete d&iacute;as del mes de noviembre. del a&ntilde;o dos mil dieciocho, se re&uacute;nen en Acuerdo los Se&ntilde;ores Ministros de la Excma. C&aacute;mara Quinta de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario de la Primera Circunscripci&oacute;n Judicial, la Se&ntilde;ora Juez Dra. Beatriz Moureu, la Se&ntilde;ora Conjuez Dra. Cecilia Landaburu y la Se&ntilde;ora Conjuez Dra. Mar&iacute;a Luz Coussirat, y traen a deliberaci&oacute;n, para resolver en definitiva, los autos n&deg; 120.656/53.688 caratulados: "HEMODIALISIS SAN MART&Iacute;N S.R.L. C/ GOBIERNO DE LA PROVINCIA DE MENDOZA - MINISTERIO DE SALUD P/ COBRO DE PESOS", originarios del Cuarto Juzgado Civil, Comercial y Minas de la Primera Circunscripci&oacute;n Judicial, venidos a esta instancia a m&eacute;rito del recurso de apelaci&oacute;n deducido por la parte actora a fs. 246 en contra de la sentencia dictada por ese Tribunal a fs. 242/245.</p>
<p>Una vez habidos en la Alzada, a fs. 252/264 el recurrente expres&oacute; sus agravios, los que fueron respondidos a fs. 269/272 por Fiscal&iacute;a de Estado.</p>
<p>Practicado el sorteo correspondiente, result&oacute; el siguiente orden de votaci&oacute;n: LANDABURU, COUSSIRAT y MOUREU.</p>
<p>De conformidad a lo dispuesto por los art&iacute;culos 160 de la Constituci&oacute;n de la Provincia de Mendoza y 141 del C&oacute;digo Procesal Civil, se plantearon las siguientes cuestiones:</p>
<p>PRIMERA: &iquest;Es justa la sentencia apelada?</p>
<p>SEGUNDA: Costas.</p>
<p>Sobre la primera cuesti&oacute;n, la Dra. Cecilia Landaburu dijo:</p>
<p>I.- La sentencia recurrida desestim&oacute; la demanda intentada por Hemodi&aacute;lisis San Mart&iacute;n S.R.L. contra la Provincia de Mendoza, con costas.</p>
<p>Para as&iacute; resolver, el Sr. Juez a quo entendi&oacute; que debido a la inexistencia de un v&iacute;nculo directo entre la Provincia de Mendoza y los centros privados de di&aacute;lisis adherentes a los convenios suscriptos en marco del llamado "Programa Provincial de Di&aacute;lisis", por el Ministerio de Salud con la Asociaci&oacute;n de Prestadores Privados de Homodi&aacute;lisis y Trasplantes Renales de Mendoza y la C&aacute;mara Argentina de Servicios y Productos de Terapia Renal, resultaba procedente la defensa de falta de acci&oacute;n planteada por la accionada.</p>
<p>Am&eacute;n de la inexistencia de un v&iacute;nculo directo entre la Provincia con los centros privados de di&aacute;lisis adherentes al convenio, consider&oacute; el sentenciante que la actora no pod&iacute;a pretender cobrar el servicio dispensado a personas que no estaban siquiera incluidas en el Programa Provincial de Di&aacute;lisis. Tal el caso de Laura Calder&oacute;n (ver fs. 125 y fs. 164 vta. del expte. 122.283, del 5&deg; Juzgado Civil, venido A.E.V.). O, no se les diera el alta por contar con obra social (caso de Leonardo Herrera, por ser empleado de la propia actora, ver fs. 164 del expte. 122.283).</p>
<p>En relaci&oacute;n a los otros cuatro pacientes, distingui&oacute; el juzgador la situaci&oacute;n de Oscar Arredondo y Laura Fern&aacute;ndez, quienes si bien fueron asignados a Homodi&aacute;lisis San Mart&iacute;n S.R.L, no contaban con el alta administrativa correspondiente al no haberse cumplimentado con la documentaci&oacute;n requerida (ver fs. 125/6 y fs. 164 vta. y 165vta., del expte. 122.283). Por otro parte, se refiri&oacute; a la situaci&oacute;n de Horacio Rivaneira (&eacute;ste luego -desde mayo de 2009- empleado tambi&eacute;n de la aqu&iacute; actora) y Miriam Espinoza (fs. 125/6 y fs. 165 y vta, del expte. 122.283), pacientes asignados a otro centro prestador y cuyo cambio no fuera solicitado y/o autorizado.</p>
<p>Respecto de los dos primeros, el Sr. Juez a quo entendi&oacute; que la actora podr&iacute;a reclamar el pago de las prestaciones por la v&iacute;a pertinente, esto es a trav&eacute;s de la Asociaci&oacute;n de Prestadores Privados de Hemodi&aacute;lisis y Trasplantes Renales de Mendoza, con los recaudos y conforme el tr&aacute;mite se&ntilde;alado en el Anexo IV del Convenio. Juzg&oacute; que lo propio deb&iacute;a hacer la demandante respecto de los dos restantes, si administrativa o judicialmente (alternativa &eacute;sta que no es ya posible en relaci&oacute;n de Laura Calder&oacute;n, al haber desistido de la acci&oacute;n de amparo interpuesta contra la Provincia en los citados autos N&deg; 122.283 -ver fs. 470-, expediente que -dicho sea de paso- desde el a&ntilde;o 2014 no registra movimientos), les fuera autorizado y/o convalidado el cambio de prestador.</p>
<p>II.- Al fundar su recurso en contra de la resoluci&oacute;n precedentemente rese&ntilde;ada, la parte actora se agravia invocando lo siguiente:</p>
<p>1) Entiende que debi&oacute; rechazarse la defensa de falta de acci&oacute;n interpuesta por la parte accionada, siguiendo el criterio sentado por la Excma. Cuarta C&aacute;mara de Apelaciones de Mendoza, en sentencia dictada en los autos n&deg; 33.399/148.633, caratulados "HEMODIALISIS SAN MART&Iacute;N S.R.L. C/ GOBIERNO DE LA PROVINCIA DE MENDOZA P/ COBRO DE PESOS", cuyos fundamentos transcribe.</p>
<p>2) Cita otras resoluciones dictadas por juzgados de primera instancia de la Provincia en procesos an&aacute;logos al presente y concluye que todas estas causas, as&iacute; como tambi&eacute;n la presente, son una consecuencia del dislate de la gerenciadora, que tiene enconos con algunos prestadores, entre ellos su representada, lo cual llev&oacute; a un descalabro tan serio que puso en peligro la normal prestaci&oacute;n del servicio de di&aacute;lisis, del cual depende la vida de varios pacientes.</p>
<p>3) Se queja de la falta de valoraci&oacute;n de la prueba rendida en la causa, en especial, de la pericial contable de fs. 185/187. Afirma que el juzgador, de manera arbitraria y sin justificaci&oacute;n alguna, manifiesta que el perito contador ha sido parcial por haber ampliado su informe. Destaca que dicha pericial fue consentida por las partes y que solamente se pidi&oacute; una aclaraci&oacute;n.</p>
<p>Tambi&eacute;n cuestiona que no se haya tenido en cuenta lo resuelto en el expediente venido A.E.V. (n&deg; 1839), donde se orden&oacute; que los pacientes deb&iacute;a continuar su tratamiento en el centro asistencial de su representada, siendo el pago de los consiguientes costos a cargo de quien legalmente corresponda.</p>
<p>4) Concluye alegando que la actora result&oacute; obligada a brindar los tratamientos, resultando inobjetable que la demandada debe abonar el costo de los mismos, tal como ya ha sido ordenado judicialmente.</p>
<p>III.- Corrido el traslado de los fundamentos del recurso a la parte contraria, a fs. 268/272 contesta Fiscal&iacute;a de Estado.</p>
<p>Considera que el actor, en la fundamentaci&oacute;n de su recurso de apelaci&oacute;n, no ha dado cumplimiento a los recaudos establecidos en el art. 137 del C.P.C.</p>
<p>En subsidio, pide el rechazo de la apelaci&oacute;n de la actora por las razones que doy aqu&iacute; por reproducidas en honor a la brevedad.</p>
<p>IV.- Como primera cuesti&oacute;n, recuerdo que el art. 137 del C&oacute;digo Procesal Civil prev&eacute; los recaudos m&iacute;nimos que debe contener el escrito donde el apelante expresa su disconformidad con la resoluci&oacute;n que impugna. Al respecto dice que "...deber&aacute; puntualizar, en forma precisa y concreta....los errores en la apreciaci&oacute;n de las pruebas o en el derecho aplicado en la sentencia".</p>
<p>En base a ello, este Cuerpo en su anterior composici&oacute;n ha entendido que la expresi&oacute;n de agravios, para merecer el nombre de tal, debe consistir en una cr&iacute;tica concreta y razonada de los fundamentos de la sentencia, en la que se demuestre punto por punto la existencia de errores de hecho o de derecho en que pudiera haber incurrido el juzgador, o las omisiones, defectos, vicios o excesos que pueda contener, no pudiendo calificarse como agravios las simples expresiones reiterativas de argumentaciones antes vertidas en similares t&eacute;rminos en la primera instancia del proceso y que han sido desechadas por el juez con fundamentos no contradichos por el recurrente. La instancia de Alzada requiere el enjuiciamiento del fallo por parte del recurrente, quien es quien tiene la disponibilidad y medida del recurso. Por ello, el simple disentir con el pronunciamiento dictado, discrepando con la interpretaci&oacute;n dada y sin fundamentar la oposici&oacute;n o sin dar bases jur&iacute;dicas a un distinto punto de vista no es expresar agravios (5&deg; C&aacute;m. de Apel. de Mendoza, 06/11/2012, causa N&ordm; 151.701/13.027, "Leguiza Alvarez Jos&eacute; Antonio c/ Sosa Alejandro y ots. p/ D. y P.").</p>
<p>A fin de analizar el cumplimiento de dichos extremos, este Tribunal no es estricto por varios motivos, entre ellos por razones de econom&iacute;a procesal - ya que el Superior Tribunal de la Provincia ha marcado esta l&iacute;nea de pensamiento - no coartar el ejercicio del derecho constitucional de defensa y, fundamentalmente, para dejar en claro el sustento jur&iacute;dico y axiol&oacute;gico de las decisiones tomadas.</p>
<p>De todos modos no puede dejar de destacarse la importancia de cumplir m&iacute;nimamente con la previsi&oacute;n legal, cuesti&oacute;n que va unida al desempe&ntilde;o profesional como pilar fundamental del desarrollo &aacute;gil del proceso y del ejercicio del derecho constitucional de defensa que asiste a las partes que representan con miras a obtener la mejor soluci&oacute;n del caso.</p>
<p>En tal sentido, considero que el recurso cuenta con los requisitos suficientes para que sea tratado.</p>
<p>V.- Previo a ingresar al an&aacute;lisis de las cuestiones propuestas por la recurrente, a modo de premisa recuerdo que por competencia funcional, la Alzada recobra la plena jurisdicci&oacute;n sobre el asunto que se le difiere, ya que el objeto de su examen es la relaci&oacute;n jur&iacute;dica entablada y no la sentencia del Inferior (Conf. S.C.J.M., L.S.145-306; 179-460), juzgando como el primer Juez, tanto sobre los hechos como sobre el derecho, pudiendo dar una motivaci&oacute;n enteramente aut&oacute;noma o concordante con la de la sentencia apelada, respetando la regla "tantum devolutum quantum appellattum", que delimita la extensi&oacute;n del efecto devolutivo. </p>
<p>Aclarado esto y adelantando opini&oacute;n, entiendo que el recurso en trato resulta procedente.</p>
<p>Para una mejor comprensi&oacute;n de la soluci&oacute;n que propongo, como punto de partida, establecer&eacute; los hechos que han quedado definitivamente acreditados en la causa.</p>
<p>No existe controversia entre los sujetos del proceso respecto que la actora fue adherente al convenio que oportunamente celebr&oacute; la C&aacute;mara Argentina de Servicios y Productos de Terapia Renal con el Gobierno de la Provincia de Mendoza, para brindar los servicios de di&aacute;lisis peritoneal continua ambulatoria a los pacientes que estuviesen a cargo del Ministerio de Salud con tratamiento dial&iacute;tico cr&oacute;nico.</p>
<p>Tampoco est&aacute; discutido que la accionante efectivamente haya prestado los servicios de di&aacute;lisis cuyo pago reclama en autos a los pacientes que informa.</p>
<p>Por el contrario, la parte demandada ha cuestionado y negado el derecho de la actora para cobrar las sumas que reclama, sosteniendo que no est&aacute; legitimada para efectuar el reclamo en raz&oacute;n de que la percepci&oacute;n del pago de los servicios de di&aacute;lisis, seg&uacute;n el convenio, le compete a la Asociaci&oacute;n y no a los establecimientos asistenciales adheridos al programa. </p>
<p>Como ya lo adelant&eacute;, entiendo que el planteo defensivo de la demandada recurrida no resulta atendible.</p>
<p>Comparto el criterio vertido por la Excma. Cuarta C&aacute;mara de Apelaciones de Mendoza, en el fallo citado por la recurrente.</p>
<p>En el convenio celebrado entre la Asociaci&oacute;n de Prestadores Privados de Di&aacute;lisis y Trasplantes Renales de Mendoza y el Gobierno de la Provincia se estableci&oacute; que los servicios no los prestar&iacute;a directamente la Asociaci&oacute;n, sino que lo har&iacute;a por intermedio de los servicios asistenciales adherentes al convenio. Tambi&eacute;n, en virtud de lo all&iacute; acordado, el Gobierno se comprometi&oacute; a abonarle al Prestador por las prestaciones una suma determinada por paciente por mes de prestaci&oacute;n, debiendo el prestador presentar la facturaci&oacute;n a mes vencido, del 1 al 5 del mes siguiente a la prestaci&oacute;n correspondiente y el Gobierno la deb&iacute;a abonar dentro de los treinta d&iacute;as posteriores a la fecha de presentaci&oacute;n de la factura.</p>
<p>Luego de analizar los t&eacute;rminos del acuerdo celebrado entre la Asociaci&oacute;n de Prestadores Privados de Hemodi&aacute;lisis y Trasplantes Renales de Mendoza y la Provincia de Mendoza; las diversas caracter&iacute;sticas que existen entre los contratos nominados de cambio, los asociativos y los conexos como as&iacute; tambi&eacute;n la evoluci&oacute;n que ha tenido el efecto relativo de los contratos, considero que en el caso no es posible admitir la falta de legitimaci&oacute;n planteada por el demandado.</p>
<p>Si bien no ignoro que era la Asociaci&oacute;n de Prestadores Privados de Hemodi&aacute;lisis quien deb&iacute;a percibir los pagos para luego imput&aacute;rselos a la entidad que efectivamente los hubiese prestado, previa presentaci&oacute;n de la factura, como as&iacute; tambi&eacute;n que las entidades prestadoras no revisten el car&aacute;cter de parte, no puede decirse que ellas sean un tercero totalmente ajeno a la relaci&oacute;n contractual, pues es un tercero vinculado a la prestaci&oacute;n del servicio que asumi&oacute; el Prestador en el contrato.</p>
<p>Por tanto, en el caso se est&aacute; frente a un supuesto de "contratos conexos", ya que por un lado los prestadores deb&iacute;an ser incluidos por la Asociaci&oacute;n en la lista correspondiente para poder ser prestadores y, por el otro, el Gobierno de la Provincia y la Asociaci&oacute;n se encontraban vinculados en virtud del contrato que oportunamente celebraron.</p>
<p>Todos estos acuerdos persegu&iacute;an como fin &uacute;ltimo llevar adelante el programa provincial de di&aacute;lisis y por ello no pueden ser vistos o analizados en forma separada o independiente. Existe una finalidad econ&oacute;mica que trasciende la individualidad de cada contrato, una finalidad que se satisface en el conjunto. Esa finalidad econ&oacute;mica constituye la raz&oacute;n de ser de la uni&oacute;n de varios contratos en un sistema, de manera que si se desequilibra la misma, se afecta todo el sistema y no un solo contrato, vinculando la causa en estos supuestos a sujetos que son parte de distintos contratos, situ&aacute;ndose fuera del v&iacute;nculo bilateral pero dentro del sistema o red contractual. Dada la interrelaci&oacute;n que existe entre estos contratos, los efectos de uno se propagan hacia los otros como una "excepci&oacute;n" a la regla del efecto relativo de los contratos. Las vicisitudes que afectan a uno pueden repercutir sobre los otros, existiendo adem&aacute;s la "acci&oacute;n directa" en materia de responsabilidad (Conf. Lorenzetti Ricardo, "Tratado de los Contratos", Tomo I, Ed. Rubinzal Culzoni).</p>
<p>En m&eacute;rito a lo expuesto, si los servicios se prestaron por el prestador adherente y, por contrato, el responsable del pago era el Gobierno, el demandado no puede oponer la defensa de falta de legitimaci&oacute;n, a&uacute;n cuando en el contrato la Asociaci&oacute;n en su calidad de prestador era el intermediador.</p>
<p>La obligaci&oacute;n de abonar el precio por los servicios contractualmente prestados reca&iacute;a sobre la Provincia de Mendoza (demandada en autos) y el acreedor de dichas sumas era qui&eacute;n efectivamente hubiese prestado los servicios (la actora), pues lo &uacute;nico que otorg&oacute; a la Asociaci&oacute;n en su calidad de prestadora, es un mandato para percibir por ella los pagos, lo que en modo alguno impide la acci&oacute;n directa contra el obligado al pago (ver 4&deg; C&aacute;m. de Apel. de Mendoza, Expte. n&deg; 33.399, "Hemodi&aacute;lisis San Mart&iacute;n S.R.L. c/ Gobierno de la Provincia de Mendoza p/ Cobro Pesos", 07/02/2012).</p>
<p>Por todo lo expuesto, entiendo que en el caso debe rechazarse la defensa de falta de legitimaci&oacute;n sustancial activa interpuesta.</p>
<p>VI.- Ahora bien, rechazado el planteo de falta de legitimaci&oacute;n, corresponde establecer si efectivamente la actora prest&oacute; los servicios por los que reclama.</p>
<p>A fs. 185/187 se rindi&oacute; prueba pericial contable que informa lo siguiente:</p>
<p>a) A los pacientes enumerados en el escrito de demanda se les prest&oacute; el servicio de hemodi&aacute;lisis por parte de la actora.</p>
<p>b) Las facturas acompa&ntilde;adas a la causa han sido confeccionadas en legal forma, se han contabilizado y han sido expuestas en las posiciones de I.V.A. ante la AFIP.</p>
<p>c) El monto de la deuda, actualizado al d&iacute;a 03 de Febrero de 2014, asciende a la suma de $ 439.760,28.</p>
<p>Sabido es que en materias en las que est&aacute;n en juego &aacute;mbitos del conocimiento cient&iacute;fico que exceden a la formaci&oacute;n profesional de los jueces, los dict&aacute;menes periciales tienen una importancia especial para dirimir el conflicto. Aun cuando las conclusiones del dictamen pericial no obligan a los jueces en la ponderaci&oacute;n de la prueba, para prescindir de ellas se requiere, cuando menos, que se le opongan otros elementos no menos convincentes. Por ello, para poder apartarse el juzgador de las conclusiones allegadas por el t&eacute;cnico, debe dar razones muy fundadas, pues si bien es verdad que las normas procesales no acuerdan al dictamen el car&aacute;cter de prueba legal y le permiten al magistrado formar su propia convicci&oacute;n, cuando es evidente que &eacute;sta comporta la necesidad de una apreciaci&oacute;n cr&iacute;tica de un campo del saber, naturalmente ajeno al hombre de derecho, corresponde estimar otros elementos de juicio que permitan fehacientemente concluir en que ha habido error o inadecuado uso en el caso por el perito de los conocimientos cient&iacute;ficos de los que, por su profesi&oacute;n o t&iacute;tulo habilitante, necesariamente ha de supon&eacute;rselo dotado. Es decir que, si no concurren claros e inequ&iacute;vocos elementos de juicio opuestos, el magistrado debe aceptar las conclusiones periciales, siempre y cuando &eacute;stas se encuentren debidamente sustentadas, pues aqu&eacute;l carece de los conocimientos espec&iacute;ficos del experto.</p>
<p>Analizadas las conclusiones brindadas por el experto, precedentemente detalladas, entiendo que el mismo dio respuesta a los puntos sobre los que fue interrogado, con fundamento en los conocimientos propios de su profesi&oacute;n y en principios cient&iacute;ficos y t&eacute;cnicos, los que no han sido desvirtuados a trav&eacute;s de elementos probatorios de mayor o similar envergadura. Por tanto, valorada dicha pericial en forma conjunta con el resto del material probatorio incorporado a la causa, estimo debidamente acreditado que la actora efectivamente prest&oacute; el servicio de hemodi&aacute;lisis cuyo pago reclama en autos, no habiendo la demandada demostrado la cancelaci&oacute;n o el pago de los mismos.</p>
<p>Para terminar, destaco que si bien la demandada cuestion&oacute; la legitimaci&oacute;n de la actora para reclamar el cobro de las facturas acompa&ntilde;adas al escrito inicial de la causa, nada dijo en oportunidad de contestar demanda respecto de los montos facturados. Tampoco observ&oacute; o impugn&oacute; en forma alguna el monto total de la deuda informado por el perito contador aqu&iacute; actuante.</p>
<p>VII.- En m&eacute;rito a todo lo expuesto juzgo que la actora se encuentra debidamente legitimada para efectuar el reclamo que dio origen a la demanda tramitada en los presentes, en virtud de ser uno de los prestadores adherentes al convenio celebrado entre el demandado y la Asociaci&oacute;n de Prestadores Privados de Hemodi&aacute;lisis y Trasplantes Renales y haber efectivamente prestado los servicios de hemodi&aacute;lisis.</p>
<p>Por ello, si mi voto es compartido, propongo que la demanda de autos prospere por la suma reclamada de pesos doscientos once mil novecientos ochenta y cinco ($ 211.985).</p>
<p>A dicha suma deber&aacute; adicion&aacute;rsele el inter&eacute;s legal, conforme las pautas establecidas en el plenario "Aguirre" (tasa activa cartera general nominal anual vencida a treinta d&iacute;as del Banco de la Naci&oacute;n Argentina), desde la fecha de la fecha de mora. A partir del 30 de octubre de 2.017, deber&aacute; regir la tasa dispuesta por la Suprema Corte Provincial en sentencia plenaria dictada en autos n&deg; 13-00845768-3/1, "Citibank N.A. en j: 28.144 'Lencinas, Mariano c/ Citibank N.A. p/ despido' p/ Rec. Ext. de Inconst-Casaci&oacute;n" (tasa para la l&iacute;nea de pr&eacute;stamos personales del Banco de la Naci&oacute;n Argentina, denominados "Libre Destino", a 36 meses), tasa que debe ser mantenida hasta el 01 de Enero de 2018, fecha de entrada en vigencia de la Ley N&deg; 9041, a partir de la cual y hasta su efectivo pago deber&aacute;n computarse los previstos en su art. 1, primer p&aacute;rrafo, es decir, los equivalentes a la evoluci&oacute;n de la serie de la Unidad de Valor Adquisitivo (U.V.A.) que publica el Banco Central de la Rep&uacute;blica Argentina (B.C.R.A.).</p>
<p>As&iacute; voto.</p>
<p>A la misma cuesti&oacute;n, por sus fundamentos, las Dras. COUSSIRAT y MOUREU adhieren al voto que antecede.</p>
<p>Sobre la segunda cuesti&oacute;n propuesta la Dra. Landaburu dijo:</p>
<p>Las costas de ambas instancias deben ser soportadas por la demandada vencida (art. 36 apartado I del C.P.C.), debiendo omitir regulaci&oacute;n de honorarios a los profesionales que representaron a la accionada y a Fiscal&iacute;a de Estado, en virtud de lo dispuesto por el Art. 1 de la Ley Provincial N&deg; 5394.</p>
<p>As&iacute; voto.</p>
<p>A la segunda cuesti&oacute;n, por sus fundamentos, las Dras. COUSSIRAT y MOUREU adhieren al voto que antecede.</p>
<p>Con lo que se dio por concluido el presente acuerdo dict&aacute;ndose sentencia, la que en su parte resolutiva dice as&iacute;:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS: lo que resulta del acuerdo precedente, el Tribunal</p>
<p>RESUELVE:</p>
<p>1.- Hacer lugar al recurso de interpuesto por la parte actora a fs. 246 en contra de la sentencia dictada por a fs. 242/245, la que quedar&aacute; redactada en los siguientes t&eacute;rminos:</p>
<p>"I.- Hacer lugar a la demanda deducida en los presentes obrados por Hemodi&aacute;lisis San Mart&iacute;n S.R.L. contra la Provincia de Mendoza. En consecuencia, condenar a la demandada a abonar en el plazo de diez d&iacute;as de quedar firme la presente la suma total de pesos doscientos once mil novecientos ochenta y cinco ($ 211.985), con m&aacute;s los intereses establecidos en la presente.</p>
<p>II.- Imponer las costas a la demandada vencida (art. 36 apartado I del C.P.C.).</p>
<p>III.- Regular los honorarios de los profesionales intervinientes, sin perjuicio de los complementarios y de la al&iacute;cuota que por el I.V.A. pudiere corresponder, de la siguiente forma: Dres. Mar&iacute;a Bel&eacute;n Sicoli en la suma de pesos diecis&eacute;is mil novecientos cincuenta y ocho con 80/100 ($ 16.958,80), Paola L. Marianetti en la suma de pesos dos mil ciento diecinueve con 85/100 ($ 2.119,85) y Andr&eacute;s Agust&iacute;n Da Rold en la suma de pesos ocho mil cuatrocientos setenta y nueve con 40/100 ($ 8.479,40)(arts. 2, 3, 4 inc. a, 13 y 31 de la Ley n&deg; 3641).</p>
<p>IV.- &Iacute;dem.</p>
<p>2.- Imponer las costas de Alzada a la apelada vencida. </p>
<p>3.- Regular honorarios por la labor desarrollada en la Alzada al Dr. Andr&eacute;s Agust&iacute;n Da Rold en la suma de pesos diez mil ciento setenta y cinco con 28/100 ($ 10.175,28) (art. 15 de la Ley n&deg; 3641).</p>
<p>4.- Se deja expresamente establecido que al momento de practicarse liquidaci&oacute;n deber&aacute; adicionarse el impuesto al valor agregado (I.V.A.) a los profesionales que acrediten su calidad de responsables inscriptos.</p>
<p>NOTIF&Iacute;QUESE Y BAJEN.</p>
<p>DRA. CECILIA LANDABURU - DRA. MARIA LUZ COUSSIRAT - DRA. BEATRIZ MOUREU.</p>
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
