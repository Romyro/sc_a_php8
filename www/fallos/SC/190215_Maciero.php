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
<title>Maciero</title>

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


iframe{width:100%; border:0; margin:auto;  }
</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">Maciero Daniel Hugo en J&deg; 1510 Maciero Daniel Hugo c/ QBE ART S.A. s/ enfermedad accidente (1510) s/ recurso ext. de inconstitucionalidad</div>
	<div class="fecha">15/02/2019</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">	
<!-- MICROJURIS-->	  
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-117352-AR | MJJ117352 | MJJ117352 </span></p>
			<p class="azul">FACULTADES Y DEBERES DEL JUEZ - RECHAZO DE LA DEMANDA - VALORACI&Oacute;N DE LA PRUEBA - ENFERMEDAD ACCIDENTE - RIESGOS DEL TRABAJO - ART - INCAPACIDAD LABORAL - AUDIENCIA ANTE EL TRIBUNAL</p>
			<p>Rechazo de la demanda por enfermedad accidente al haber corroborado el juez en la audiencia de vista de causa que el trabajador no detentaba la incapacidad absoluta que hab&iacute;a denunciado.</p>
			
			
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p> 1.-Cabe confirmar el rechazo de la demanda por enfermedad accidente deducida contra la ART, pues a pesar de que el actor en su demanda y el perito m&eacute;dico en su pericia afirman que el trabajador tiene una incapacidad total, en la audiencia de vista de causa se observ&oacute; la total autonom&iacute;a con la que se desempe&ntilde;aba el reclamante. </p>
				<p>2.-La magnitud de la dolencia diagnosticada y el relato que hace el profesional m&eacute;dico no guardan coherencia con la presencia aut&oacute;noma del actor en la audiencia de vista de causa y con el hecho nuevo denunciado, siendo que el dictamen pericial ha triplicado los m&aacute;ximos valores dados por los baremos en vigencia para las dolencias denunciadas por el trabajador.. <br>
				</p>
			</div>
	  </div>	<!--microjuris-->	
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
	<p>&nbsp;<br><b>Fallo</b></p>
	<p>En la Ciudad de Mendoza, al 15 de febrero de 2019, reunida la Sala Segunda de la Excelent&iacute;sima Suprema Corte de Justicia en acuerdo ordinario, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva en la causa N&deg; 104341093, caratulada: "MACIERO DANIEL HUGO EN J&deg; 1.510 "MACIERO, DANIEL HUGO C/ QBE A.R.T. S.A. S/ ENFERMEDAD ACCIDENTE" P/ RECURSO EXT.DE INCONSTITUCIONALIDAD". </p>
<p>De conformidad con lo decretado a fs. 48, qued&oacute; establecido el siguiente orden de votaci&oacute;n en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal: primero: DR. JOS&Eacute; V. VALERIO, segundo: DR. MARIO DANIEL ADARO y tercero: DR. OMAR ALEJANDRO PALERMO. </p>
<p>ANTECEDENTES: </p>
<p>A fs. 8/15, Daniel Hugo Maciero por medio de representante, interpuso recurso extraordinario de inconstitucionalidad contra la sentencia dictada a fs. 371 y sgtes., de los autos N&deg; 1.510, caratulados: "Maciero, Daniel Hugo c/ QBE A.R.T. S.A. p/ enfermedad accidente", originarios de la Excma. C&aacute;mara S&eacute;ptima del Trabajo de la Primera Circunscripci&oacute;n Judicial. </p>
<p>A fs. 24 se admiti&oacute; formalmente el recurso de inconstitucionalidad interpuesto, y se orden&oacute; correr traslado a la contraria. </p>
<p>A fs. 44/45 se agreg&oacute; el dictamen del Sr. Procurador General, quien por las razones que expuso, entendi&oacute; que correspond&iacute;a rechazar el recurso de inconstitucionalidad. </p>
<p>A fs. 48 se llam&oacute; al Acuerdo para sentencia y se dej&oacute; constancia del orden de estudio por parte de los Se&ntilde;ores Ministros del Tribunal. </p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver: </p>
<p>PRIMERA: &iquest;Es procedente el recurso interpuesto? </p>
<p>SEGUNDA: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde? </p>
<p>TERCERA: Pronunciamiento sobre costas. </p>
<p>SOBRE LA PRIMERA CUESTION EL DR. JOS&Eacute; V. VALERIO, dijo: </p>
<p>I. La Sentencia del a quo -agregada a fs. 371 y sgtes.- rechaz&oacute; la demanda del Sr. Daniel Hugo Maciero contra la demandada QBE A.R.T. S.A. por la suma de $220.000 en concepto de indemnizaci&oacute;n por incapacidad en los t&eacute;rminos de la ley 24.557. </p>
<p>Para as&iacute; decidir sostuvo: </p>
<p>1.A pesar de que el actor en su demanda y el perito m&eacute;dico en su pericia afirman que el trabajador tiene una incapacidad total, en la audiencia de vista de causa observ&oacute; la total autonom&iacute;a con la que se desempe&ntilde;aba el Sr. Maciero. </p>
<p>2. Expres&oacute; que la magnitud de la dolencia diagnosticada y el relato que hace el profesional m&eacute;dico no guardan coherencia con la presencia aut&oacute;noma del actor en la audiencia de vista de causa y con el hecho nuevo denunciado y que el dictamen pericial ha triplicado los m&aacute;ximos valores dados por los baremos en vigencia para las dolencias denunciadas por el trabajador. </p>
<p>3. Descart&oacute; las dolencias ps&iacute;quicas por cuanto no se ha rendido prueba que demuestre su existencia, en tanto el actor desisti&oacute; de la prueba pericial psiqui&aacute;trica. </p>
<p>II. Contra dicha decisi&oacute;n, Daniel Hugo Maciero interpone recurso de inconstitucionalidad, con fundamento en el inc. 3 del art. 150 CPC (hoy derogado). </p>
<p>Sostiene la incorrecta valoraci&oacute;n de la prueba documental agregada al expediente tales como los certificados m&eacute;dicos de los Dres. Morales Ciancio, Arnaud y Poquet y la pericia m&eacute;dica la que entiende que acredita de manera incuestionable la existencia de la patolog&iacute;a del actor. </p>
<p>III. Anticipo que el recurso de inconstitucionalidad no prospera. </p>
<p>1. Conviene recordar que la tacha de arbitrariedad requiere que se invoque y demuestre la existencia de vicios graves en el pronunciamiento judicial recurrido, consistentes en razonamientos groseramente il&oacute;gicos o contradictorios, apartamiento palmario de las circunstancias del proceso, omisi&oacute;n de consideraci&oacute;n de hechos o pruebas decisivas o carencia absoluta de fundamentaci&oacute;n (LS 188-446, 188-311, 192-206, 209-348, 223-176, 438-001, etc.). </p>
<p>2. El sentenciante utiliz&oacute; la siguiente l&iacute;nea argumental: el actor no demostr&oacute; la incapacidad f&iacute;sica invocada, atento a que percibi&oacute; con sus sentidos la total autonom&iacute;a personal del actor, sin necesidad de la asistencia de un tercero. En cuanto a la incapacidad psicol&oacute;gica el actor tampoco acredit&oacute; la misma, ya que desisti&oacute; de la pericia. </p>
<p>3. De los certificados obrantes a fs.3, 4, 6, 7, 9 de los autos principales (foliatura a la que har&eacute; referencia en adelante) s&oacute;lo constatan que el actor padece lumbalgia, es decir dolor. Como es sabido y conforme la tabla de evaluaci&oacute;n de incapacidades laborales, el dolor puro, no acompa&ntilde;ado de signos objetivos de organicidad, no ser&aacute; objetivo de incapacidad, resultando necesario la utilizaci&oacute;n de ex&aacute;menes m&eacute;dicos de apoyo. </p>
<p>4. A continuaci&oacute;n analizar&eacute; tales ex&aacute;menes: </p>
<p>a. La resonancia magn&eacute;tica glosada a fs. 222 -la que tomar&eacute; por ser la m&aacute;s actualizada y la que utiliz&oacute; el perito m&eacute;dico de autos- concluye que el actor posee discopat&iacute;as lumbares con peque&ntilde;a hernia discal. </p>
<p>b. Los estudios de electroneurograf&iacute;a y electromiograf&iacute;a (ver fs. 223) concluyen que "los tiempos de latencia distales y las velocidades de conducci&oacute;n son normales". </p>
<p>c. Por otro lado, la historia cl&iacute;nica remitida por el Hospital Espa&ntilde;ol (obrante a fs. 199/209), informa que en el mes de julio el actor contin&uacute;a con dolores espor&aacute;dicos, luego en el mes de agosto que el m&eacute;dico tratante expresa que el actor est&aacute; bien sin problemas, contin&uacute;a con rehabilitaci&oacute;n, caminatas de una hora, no toma AINEs y va dos veces por semana a la pileta. Por &uacute;ltimo, en el mes de septiembre de 2009 la historia cl&iacute;nica da cuenta de que el actor "vuelve a actividades laborales desde el 1 de octubre sin esfuerzos". </p>
<p>5. Ahora bien, del an&aacute;lisis de todo el material probatorio producido en el proceso -sumado a la percepci&oacute;n de la jueza respecto del estado del trabajador- surge que el actor no era una persona con discapacidad total conforme alega el perito en su pericia. </p>
<p>6. De lo expuesto, y de la lectura del recurso extraordinario interpuesto, se advierte que el vicio que el recurrente le adjudica al fallo, evidencia una mera discrepancia con lo resuelto en la instancia de grado. </p>
<p>7. Esta Corte ha sostenido:".La ponderaci&oacute;n de los hechos o pruebas, queda librada a la discrecionalidad y a la prudencia de los jueces, por lo que trat&aacute;ndose de la apreciaci&oacute;n de situaciones de hecho est&aacute;n sustra&iacute;das de los recursos extraordinarios, salvo el supuesto de arbitrariedad". </p>
<p>8. La sentenciante estableci&oacute; que en la audiencia de vista de causa corrobor&oacute; la total autonom&iacute;a con la que se retir&oacute; el Sr. Maciero y que la magnitud de la dolencia diagnosticada y el relato que hace el profesional m&eacute;dico no guardan coherencia con la presencia aut&oacute;noma del actor en la audiencia de vista de causa y con el hecho nuevo denunciado. Por otro lado tampoco se acredit&oacute; la existencia de incapacidad psicol&oacute;gica. </p>
<p>9. En consecuencia, el tribunal apoy&oacute; su decisi&oacute;n en los elementos de prueba que obran en el expediente y ha fundado debidamente su decisi&oacute;n, de manera que la pieza recursiva s&oacute;lo constituye una discrepancia en el criterio de resoluci&oacute;n y en la forma en que se valor&oacute; la prueba agregada a la causa, facultad exclusiva del tribunal de m&eacute;rito, por lo que no existe en autos arbitrariedad alguna. </p>
<p>10. Lo que s&iacute; advierto es que la recurrente pretende una revisi&oacute;n de los mismos argumentos vertidos en la instancia de grado, lo que no resulta suficiente a los fines de la apertura de esta instancia extraordinaria. </p>
<p>11. La queja analizada carece de la debida fundamentaci&oacute;n. Y, en este sentido, el Tribunal ha dicho en forma reiterada que el recurso que en su fundamentaci&oacute;n, no se autoabastece, est&aacute; conducido a su rechazo formal, por no estar debidamente fundado, obstaculizando la labor de control a realizar por este Cuerpo. La cr&iacute;tica a la err&oacute;nea aplicaci&oacute;n o interpretaci&oacute;n de la ley, debe ser completa, decisiva, convincente, demostrativa del error en que ha incurrido el a quo, de manera que el superior advierta el error se&ntilde;alado, consign&aacute;ndose adem&aacute;s de qu&eacute; modo superar el defecto legal apuntado. </p>
<p>12.La conclusi&oacute;n a la que arriba el Tribunal de grado, m&aacute;s all&aacute; de su menor o mayor grado de acierto, podr&aacute; o no ser compartida, pero no puede descalificarse toda vez que, pese a sus alegaciones, no demuestra la impugnante la configuraci&oacute;n del vicio esgrimido (Fallos: 304:1826). </p>
<p>13. Por lo tanto, me pronuncio por la improponibilidad formal del recurso interpuesto, soluci&oacute;n que resulta procedente, desde que, por un lado, no constituye labor del ad quem, suplir errores u omisiones, ni mejorar el recurso presentado en forma deficiente, debido a la naturaleza excepcional y restrictiva de esta instancia extraordinaria (LA 193-8, LS 404-429, 430-196, 431-6, 440-115). </p>
<p>V. Por lo expuesto, y si mi voto es compartido por mis distinguidos colegas de Sala, el recurso de inconstitucionalidad ser&aacute; rechazado. </p>
<p>ASI VOTO. </p>
<p>Sobre la misma cuesti&oacute;n, el Dr. MARIO DANIEL ADARO adhiere por los fundamentos al voto que antecede. </p>
<p>SOBRE LA SEGUNDA CUESTION EL DR. JOS&Eacute; V. VALERIO, dijo: </p>
<p>VI. Corresponde omitir pronunciamiento sobre este punto, puesto que se ha planteado para el eventual caso de resolverse afirmativa la cuesti&oacute;n anterior. </p>
<p>ASI VOTO. </p>
<p>Sobre la misma cuesti&oacute;n, el Dr. MARIO DANIEL ADARO adhiere al voto que antecede. </p>
<p>SOBRE LA TERCERA CUESTION EL DR. JOS&Eacute; V. VALERIO, dijo: </p>
<p>VII. Atento al resultado a que se arriba en el tratamiento de la cuesti&oacute;n que antecede, corresponde imponer las costas a la recurrente por resultar vencida (art. 36 ap. I del C.P.C., actual art. 36 ap. I del C.P.C.C. y T.). </p>
<p>ASI VOTO. </p>
<p>Sobre la misma cuesti&oacute;n, el Dr. MARIO DANIEL ADARO adhiere al voto que antecede. </p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta: </p>
<p>SENTENCIA: </p>
<p>Y VISTOS: </p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Segunda de la Excma. Suprema Corte de Justicia fallando en definitiva, </p>
<p>RESUELVE: </p>
<p>1&deg;) Rechazar el recurso de inconstitucionalidad interpuesto a fs. 8/15. </p>
<p>2&deg;) Imponer las costas a la recurrente por resultar vencida (art. 36 ap. I del C.P.C., actual art. 36 ap.I del C.P.C.C. y T.). </p>
<p>3&deg;) Regular los honor arios profesionales de los Dres. Eduardo de Paolis y Fernando Aymerich, en conjunto, en el 7,28% de la base regulatoria actualizada que se establezca en la instancia de origen, conforme dicha base se encuentre comprendida en los distintos supuestos del art. 2 de la ley 9131 (Arts. 2, 3, 15 y 31 de la ley 9131). Consid&eacute;rese el art. 16 de dicha norma. Todo ello por la labor desplegada en el recurso de fs. 8/15. </p>
<p>Las regulaciones precedentes no incluyen el IVA, monto que -en su caso- deber&aacute; ser adicionado conforme a la subjetiva situaci&oacute;n de los profesionales beneficiarios frente al citado tributo (CS expte. 4120/200002 "Carinadu SA c/. Banco de la Provincia de Buenos Aires", 02/03/2016). </p>
<p>NOTIFIQUESE. </p>
<p>DR. MARIO DANIEL ADARO </p>
<p>Ministro </p>
<p>DR. JOS&Eacute; V. VALERIO </p>
<p>Ministro </p>
<p>CONSTANCIA: Se deja constancia que la presente resoluci&oacute;n, no es suscripta por el Dr. Omar Alejandro Palermo por encontrarse en uso de licencia (art. 88 apart. III del C.P.C.C.y T.). Secretar&iacute;a, 15 de febrero de 2019.</p>
<p>&nbsp;</p>
</div>
		


<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">


// BIEN
var x = document.defaultView; //alert(x);
var w = x.innerWidth; //alert(w);
var h = x.innerHeight; //alert(h);
document.getElementById('fr').style.height = h + "px";

</script>

</body>
</html>
