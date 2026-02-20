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
<title>152881</title>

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
	<div class="expediente">Urbani Quinteros Marina Yael c/ Instituto Santa Mar&Iacute;a Gorettu s/ despido</div>
	<div class="fecha">10/10/2018</div>
	<div class="tribunal">SEGUNDA C&Aacute;mara del Trabajo de Mendoza </div>
		
	<div id="ediOrigen">
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-115103-AR | MJJ115103 | MJJ115103</span></p>
			<p class="azul">PRESUNCIONES - RECHAZO DE LA DEMANDA - CARGA DE LA PRUEBA - CONTRATO DE TRABAJO - COMUNICACIONES LABORALES - DESPIDO POR CAUSA DE EMBARAZO - PRESUNCIONES IURIS TANTUM</p>
			<p>Ante la falta de notificaci&oacute;n fehaciente del estado de gravidez que exige el art. 177 LCT, no puede concluirse que el despido haya sido discriminatorio y fundado en el embarazo de la trabajadora.</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Cabe confirmar el rechazo de los rubros indemnizatorios, pues la falta de cumplimiento de la actora respecto de la notificaci&oacute;n fehaciente de su estado de gravidez que exige el art. 177 LCT, como la del nacimiento posterior del hijo en gestaci&oacute;n, impiden la aplicaci&oacute;n de la presunci&oacute;n legal prevista en la norma referida. <br><br>
				  2.-Los testigos ofrecidos por la actora que dieron cuenta de su estado de embarazo se desempe&ntilde;aron en un establecimiento de ense&ntilde;anza distinto y sin vinculaci&oacute;n alguna con la accionada, resultando imposible de que al momento de comunicar el despido la empleadora haya podido tener conocimiento de su estado de gravidez, con lo cual mal puede concluirse que la decisi&oacute;n extintiva de la demandada haya tenido como motivo discriminar a la actora por dicha situaci&oacute;n. <br></p>
			</div>
	  </div>
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
<div id="texto" class="datos">
	
<p>En la Ciudad de Mendoza, a los 10 d&iacute;as del mes de octubre de 2018 (10/10/2018), se constituye en SALA UNIPERSONAL la Excma. C&aacute;mara Segunda del Trabajo resultando ministro preopinante el Dr. Jorge Guido Gabutti, con el objeto de dictar sentencia en los autos N&deg; 152881 carat.: "URBANI QUINTEROS, MARINA YAEL C/ INSTITUTO SANTA MAR&Iacute;A GORETTI P/DESPIDO", de los que,</p> 
<p>RESULTA: </p>
<p>A fs. 19/23 interpone demanda por intermedio de apoderado la Sra. Marina Yael Urbani Quinteros, en contra del Instituto Santa Mar&iacute;a Goretti, a la que reclama el pago de $ 104.265,35. Deja planteada la inconstitucionalidad de la Ley 7198. Relata que la actora comenz&oacute; a trabajar para el Instituto el 09/04/2013, como maestra de primaria, de 13 a 18 hs. Destaca que la relaci&oacute;n se desarroll&oacute; de excelente forma, siendo felicitada por la Directora de la instituci&oacute;n, por su actividad laboral. Precisa que el 22/12/2014 (&uacute;ltimo d&iacute;a del ciclo lectivo) la actora comunica de forma verbal a la directora, Sra. Marina Elena Ang&eacute;lico Manno, que estaba cursando el tercer mes de embarazo, coordinando para el d&iacute;a siguiente la entrega del certificado m&eacute;dico correspondiente, lo que nunca ocurri&oacute;. Que asimismo, como la actora se desempe&ntilde;aba como maestra en la escuela Juan Jos&eacute; Paso, procedi&oacute; a entregar en el mismo, sin ning&uacute;n inconveniente, el certificado m&eacute;dico que acreditaba que cursaba embarazo de 12 semanas, suscripto por el Dr. Mancifesta. Que despu&eacute;s del receso escolar, sopresivametne para fecha 11/02/2012 la actora recibe carta documento de la demandada, expres&aacute;ndole que prescind&iacute;a de sus servicios desde el d&iacute;a 12/02/2015. Que en repuesta la actora remiti&oacute; telegrama de fecha 12/02/2015, expresando que hab&iacute;a notificado verbalmente, en fecha 22/12/2014, a la directora Ang&eacute;lico de Manno de su estado de embarazo, en fecha, transcriendo certificado m&eacute;dico que alega no le quisieron recibir, requiriendo el pago de la indemnizaci&oacute;n agravada.Que la demandada le remiti&oacute; CD de fecha 06/03/2015, rechazando el anterior telegrama, negando que la actora notificara verbalmente el 22/12/2014 ni en ninguna otra fecha su condici&oacute;n de embarazo; como tambi&eacute;n que la directora del Instituto o cualquier otro dependente se haya negado a la recepci&oacute;n de ning&uacute;n ceritificado. Niega adeudar conceptos salariales, inform&aacute;ndole que ten&iacute;a a su disposici&oacute;n la liquidaci&oacute;n final. Reconoce la actora el pago efectuado por la demandada de la suma de $ 22.722,42 en conceptos que detalla. Practica liquidaci&oacute;n. Ofrece pruebas. Funda en derecho. </p>
<p>A fs. 38/43, comparece por intermedio de apoderado y contesta demanda el Instituto de Vida Consagrado Hermanas de la Inmaculada. Desconoce de manera general los hechos invocados en la demanda, y en particular: Que la actora haya comunicado a la directora del Instituto, Sra. Ang&eacute;lico, ni a ninguna otra persona, de forma verbal u otro modo, que estaba cursando su tercer mes de embarazo; que haya coordinado con la directora la entrega del certificado correspondiente; que dicha entrega nunca se efectuara porque desde el colegio suspendieron la reuni&oacute;n; que haya sido convocada a reuni&oacute;n para el 23/12/2014; que haya procedido sin ning&uacute;n inconveniente a entregar en la escuela Juan Jos&eacute; Paso el certificado de embarazo; que su mandante tuviera conocimiento de su estado de embarazo al decidir el despido de la actora; que &eacute;sta cumpliera con su obligaci&oacute;n legal de comunicar fehacientemente su embarazo a su empleadora mediante cualquier modo; que no se le entregara el certificado previsto en el art. 80 LCT; que su mandante haya discriminado a la actora; que haya sido despedida por tratarse de una madre soltera. Relata que para fecha 11/02/2015 su mandante remiti&oacute; a la actora CD mediante la cual le notific&oacute; su despido (sin invocaci&oacute;n de causa), a partir del 12/02/2012, poniendo a su disposici&oacute;n la liquidaci&oacute;n definitiva y la certificaci&oacute;n de servicios. Que el 12/02/2015 la actora remite telegrama, en el cual refiere haber notificado verbalmente a la directora Prof.Mar&iacute;a Elena Ang&eacute;lico de Manno, de su condici&oacute;n de embarazo el d&iacute;a 22/12/2014 y transcribe un presunto certificado m&eacute;dico de embarazo, aduciendo falsamente que el mismo no se le quizo recibir. Que el 19/02/2015, mediante dep&oacute;sito bancario en su cuenta sueldos del Banco Naci&oacute;n, se le abon&oacute; la suma de $ 22.722,50. que el d&iacute;a 06/03/2015 su mandante le remiti&oacute; carta documento en la que se le niega haber recibido cualquier comunicaci&oacute;n, ni a&uacute;n verbal de su estado de embarazo y se rechaza por extempor&aacute;nea la notificaci&oacute;n que intenta mediante la transcripci&oacute;n del presunto certificado m&eacute;dico en el telegrama rechazado, comunic&aacute;ndosele que para esa fecha le hab&iacute;a sido depositada su indemnizaci&oacute;n y dem&aacute;s rubros no retenibles. Que en fecha 06/03/2015, la Sra. Ang&eacute;lico de Manno le remiti&oacute; carta documento negando que le haya notificado de modo alguno la condici&oacute;n de embarazo, y que se hubiera negado a recibirle certificado m&eacute;dico alguno. Agrega que la actora retir&oacute; en fecha 11/03/2015 el certificado de servicios junto con los bonos de sueldo. Tambi&eacute;n afirma que en un embarazo anterior, luego interrumpido, la actora fue debidamente acompa&ntilde;ada por sus directivos, compa&ntilde;eros y representante legal del Instituto, otorg&aacute;ndosele todas las licencias que necesit&oacute; durante el proceso y luego tras la interrupci&oacute;n del mismo, sin que a nadie se le ocurriera su despido por esa causal, desacreditando la discriminaci&oacute;n invocada por la misma. Impugna liquidaci&oacute;n. Funda en derecho. Ofrece pruebas. </p>
<p>A fs. 54 el Tribunal resuelve sobre la sustanciaci&oacute;n y admisi&oacute;n de las pruebas ofrecidas. </p>
<p>A fs. 97 se fija fecha de audiencia de vista de causa, la que tuvo lugar a fs. 98, compareciendo las partes, desistiendo de la absoluci&oacute;n de posiciones de la demandada y prestando declaraci&oacute;n los testigos presentes; y manifestando su conformidad para que se dicte sentencia con los elementos probatorios arrimados a la causa, llam&aacute;ndose los autos para sentencia (fs.98). </p>
<p>De conformidad con lo dispuesto en el art. 69 del C.P.L. el tribunal se plantea las siguientes cuestiones a resolver: </p>
<p>PRIMERA CUESTI&Oacute;N: Existencia de la relaci&oacute;n laboral? </p>
<p>SEGUNDA CUESTI&Oacute;N: Procedencia de los rubros reclamados? </p>
<p>TERCERA CUESTI&Oacute;N: Costas? </p>
<p>A LA PRIMERA CUESTI&Oacute;N EL DR. JORGE GUIDO GABUTTI DIJO: </p>
<p>I) En lo que respecta al v&iacute;nculo laboral alegado por la actora esta primera cuesti&oacute;n debe ser contestada afirmativamente, en tanto surge debidamente acreditado con los recibos de sueldo incorporados, y que no fueron cuestionados en legal forma (art. 183 CPC - 108 CPL), seg&uacute;n obra a fs. 6 y 9 y del texto de las misivas que mutuamente se cursaron de manera previa al inicio de la causa; pero fundamentalmente porque tal vinculaci&oacute;n fue expresamente reconocida por la demandada en su responde (art 168 ap. I del CPC y art 108 del CPL); por lo que se concluye que el v&iacute;nculo alegado encuadra en lo normado por los arts. 21, 22, 23 y concordantes de la LCT, debiendo tenerse por cumplido lo dispuesto en el art 45 "in-fine" del CPL. AS&Iacute; VOTO. </p>
<p>A LA SEGUNDA CUESTI&Oacute;N EL DR. JORGE GUIDO GABUTTI DIJO: </p>
<p>I) No discuten las partes que la extinci&oacute;n del contrato de trabajo oper&oacute; a partir de la carta documento que la empleadora remiti&oacute; a la actora en fecha 11/02/2015 (fs.19), comunic&aacute;ndole su desvinculaci&oacute;n sin expresi&oacute;n de causa. </p>
<p>a.- La controversia radica en que &eacute;sta &uacute;ltima afirma que, previamente a la extinci&oacute;n laboral decidida por la demanda, aqu&eacute;lla le habr&iacute;a comunicado que cursaba un embarazo con tres meses de gestaci&oacute;n, lo que habr&iacute;a concretado en forma verbal en la persona de la directora del Instituto en fecha 22/12/2014, &uacute;ltimo d&iacute;a del ciclo lectivo; y en tanto la demandada niega haber sido notificada y estar en conocimiento de dicha circunstancia previamente a decidir el despido de la misma. </p>
<p>En funci&oacute;n que la reclamante alega que su despido obedeci&oacute; a su embarazo, y en consecuencia, solicita la indemnizaci&oacute;n agravada que prev&eacute; el art. 182 LCT, es necesario analizar las normas que regulan la situaci&oacute;n, las cuales establecen las condiciones para la procedencia del reclamo incoado. </p>
<p>El art. 178 LCT, textulamente expresa: "Se presume, salvo prueba en contrario, que el despido de la mujer trabajadora obedece a razones de maternidad o embarazo cuando fuese dispuesto dentro del plazo de siete y medio (7 y &frac12;) meses anteriores o posteriores a la fecha del parto, siempre y cuando la mujer haya cumplido con su obligaci&oacute;n de notificar y acreditar en forma el hecho del embarazo as&iacute;, como en su caso, el del nacimiento. En tales condiciones dar&aacute; lugar al pago de una indemnizaci&oacute;n igual a la prevista en el art. 182 de esta ley" </p>
<p>"La norma estatuye una presunci&oacute;n que pone a la trabajadora a cubierto de las dificultades, a veces insuperables, de acreditar la vinculaci&oacute;n entre el despido y su estado de embarazo o el nacimiento de su hijo. Para que opere dicha presunci&oacute;n, el art. 178 requiere que la trabajadora haya cumplido con la obligaci&oacute;n de notificar y acreditar en forma el hecho del embarazo y, en caso, el nacimiento de su hijo."(V&aacute;zquez Vialard, Ley de Contrato de Trabajo, Comentada y Concordada, Ed. Rubinzal Culzoni; T.II, p&aacute;g 410). </p>
<p>No obstante, dicha presunci&oacute;n funciona una vez que la dependiente cumple y demuestra haber cumplido con las condiciones fijadas en la misma norma, esto es notificar y acreditar en forma el hecho del embarazo as&iacute;, como en su caso, el del nacimiento. </p>
<p>".La notificaci&oacute;n y prueba "en forma" a que hace referencia el art&iacute;culo 178 remite, impl&iacute;citamente, a los t&eacute;rminos del art. 177 que exigen la notificaci&oacute;n fehaciente. Consecuentemente, en armon&iacute;a con lo dispuesto en el p&aacute;rrafo 2&deg; del art. 177, consideramos que esta carga se cumple cuando la trabajadora comunica fehacientemente su estado, acompa&ntilde;ando el certificado m&eacute;dico correspondiente o requiriendo la comprobaci&oacute;n por los facultativos del empleador. El nacimiento, obviamente, debe notificarlo acompa&ntilde;ando la partida respectiva, a los fines de su acreditaci&oacute;n, y la interrupci&oacute;n del embarazo se acredita con la certificaci&oacute;n m &eacute;dica correspondiente." (op.cit.). </p>
<p>Coincidentemente con ello, ".para que suja el derecho a la estabilidad y protecci&oacute;n especial que la ley confiere a la mujer embarazada respecto de un despido arbitrario, es necesario que se comunique al empleador o a su representante el estado de embarazo, de manera fehaciente. Adem&aacute;s debe hacerse llegar al empleador la certificaci&oacute;n m&eacute;dica que indique la fecha probable del parto, la que puede ser sustituida por el requerimiento para que el propio empleador compruebe el estado de gravidez (art. 177, 2&deg; p&aacute;rrafo, LCT)." (Juan Carlos Fern&aacute;ndez Madrid, Tratado Pr&aacute;ctico de Derecho del Trabajo, ed. La Ley, T. II, p&aacute;g. 2071). </p>
<p>No desconoce quien suscribe que ".En determinadas situaciones no podr&aacute; descartarse la validez de la nueva comunicaci&oacute;n verbal apoyada en el "hecho notorio" del embarazo sobre todo cuando el &aacute;mbito de trabajo es, vgr.: la propia oficina de personal, Pero ante situaciones de duda se ha descartado la declaraci&oacute;n de testigos que afirman que el estado de embarazo de la trabajadora revest&iacute;a aqu&eacute;l car&aacute;cter (CNTrab., Sala II, sent. 58.495, 31/10/86, "Desemblanc, Mar&iacute;a M&oacute;nica c Nietos de Cayetano Brenna S.A."). (op.cit. p&aacute;g.2071). Al respecto, no se advierte de las testimoniales rendidas de las Sras. Encina y Pegor&iacute;n, quienes dijeron trabajar con la actora en la escuela Juan Jos&eacute; Paso, que su estado de embarazo, para la fecha del distracto resultara notorio, lo que impide la aplicaci&oacute;n del criterio jurisprudencial antes citado. </p>
<p>Por lo expuesto, considero que la falta de cumplimiento de la actora respecto de la notificaci&oacute;n fehaciente de su estado, que exige la norma, como la del nacimiento posterior del hijo en gestaci&oacute;n, ya que ello no result&oacute; acreditado en autos por ning&uacute;n medio; impiden la aplicaci&oacute;n de la presunci&oacute;n legal analizada. </p>
<p>Sin embargo, lo que establece la disposici&oacute;n legal citada es una presunci&oacute;n "iuris tantum", -que admite prueba en contrario- en pos de la tutela de la trabajadora embarazada frente a la posibilidad de un despido arbitrario motivado en dicha circunstancia, mejorando su situaci&oacute;n probatoria. </p>
<p>De tal modo que si dicha presunci&oacute;n no resulta operativa, ante la falta de cumpliento de tales requisitos, ello no impide que la trabajadora demuestre que su despido result&oacute; motivado en una arbitrariedad por su estado de embarazo, para acceder a la indemnizaci&oacute;n especial prevista en el art.182 LCT. </p>
<p>Ahora bien, a este respecto se observa de las constancias de la causa, un expreso vac&iacute;o probatorio, pese al esfuerzo de la actora en tal sentido, en tanto que los testigos ofrecidos por misma, antes mencionados, que declararon en la audiencia de vista de causa, que dieron cuenta de su estado de embarazo; las mismas se desempe&ntilde;aron en un establecimiento de ense&ntilde;anza distinto y sin vinculaci&oacute;n alguna con la accionada, tal como surge de sus dichos; concluyendo con ello, en la imposibilidad de que al momento de comunicar el despido la empleadora haya podido tener conocimiento de su estado de gravidez; con lo cual mal puede concluirse que la decisi&oacute;n extintiva de la demandada haya tenido como motivo discriminar a la actora por dicha situaci&oacute;n. </p>
<p>Finalmente y recalcando los conceptos y consideraciones anteriormente vertidos, cabe recordar que los mismos ya fueron expuestos por este Tribunal, que aunque en anterior composici&oacute;n fueron argumentos del voto del Dr. Javier Balducci y compartidos por quien suscribe, en autos nro. 38083, caratulados "ALUSTIZA CINTIA MELISA c/ PIEDEMONTO S.A. p/ Despido", 02/07/2010; ".La ley ampara la maternidad en su aspecto espiritual, familiar y social, protecci&oacute;n que luego de la reforma de 1994 tiene inclusive raigambre constitucional con la incorporaci&oacute;n de los tratados internacionales ( art 75 inc 22 CN) pero para que proceda la indemnizaci&oacute;n agravada es necesario que la trabajadora haya anoticiado y acreditado el hecho del embarazo a su empleadora como surge de los arts 177 y 178 de la LCT. La carga notificatoria que el art 177 impone a la empleada en cuanto establece que "deber&aacute; comunicar fehacientemente su embarazo al empleador" es un requisito "ad probationem" por lo que en principio pueden admitirse diversos medios para acreditar el conocimiento del principal del estado de embarazo.Y si bien en la jurisprudencia y en la doctrina se registran distintas posturas en lo concerniente a la mayor o menor rigidez con que debe interpretarse la exigencia legal respecto al modo de instrumentar la notificaci&oacute;n del estado de gravidez, en este caso concreto no existen elementos que permitan tener por cumplido el recaudo legal." </p>
<p>De todo lo expuesto, en convicci&oacute;n, concluyo en la improcedencia de la indemnizaci&oacute;n agravada, prevista en el art. 182 LCT, que se reclama en autos; por la suma de $ 71.339,45. </p>
<p>b.- En cuanto a la asignaci&oacute;n familiar por maternidad, ante la falta de precisi&oacute;n del reclamo e interpretando que se trata de la asignaci&oacute;n prevista en el art. 177, 2&deg; p&aacute;rrafo LCT, los d&iacute;as compensados son los que abarca la licencia de 45 d&iacute;as anteriores y 45 d&iacute;as posteriores al parto; sin embargo la misma norma para su percepci&oacute;n, los condiciona a la misma circunstancia que la analizada en el punto anterior, de que la trabajadora notificara y acreditara en forma ante su empleador el hecho del embarazo; lo que, reiterando, no result&oacute; probado en autos, por lo que en consecuencia tambi&eacute;n se impone su rechazo. </p>
<p>Si el reclamo versara sobre la asignaci&oacute;n "pre natal" o asignaci&oacute;n "por hijo", tampoco tendr&iacute;a justificaci&oacute;n en tanto las mismas cesan a partir de la extinci&oacute;n laboral, la que se produjo, seg&uacute;n se concluy&oacute; anteriormente, en absoluta ignorancia de la demandada de su estado de embarazo. </p>
<p>De acuerdo a lo expuesto, el rubro no prospera por la suma de $ 16.462,95. </p>
<p>c.- Igual soluci&oacute;n merece el reclamo por la sanci&oacute;n indemnizatoria prevista por el art.80 LCT, en tanto de las pruebas de autos resulta que la actora omiti&oacute; emplazar a su empleadora, en tiempo oportuno, a la entrega del certificado de trabajo una vez transcurridos m&aacute;s de treinta d&iacute;as desde la extinci&oacute;n del contrato de trabajo, que oper&oacute; el 11/02/2015; tal como lo prev&eacute; el Decreto Reglamentario N&deg; 146/01; circunstancia que impide el progreso de esta multa seg&uacute;n reiteradamente lo tiene resuelto el Tribunal; por lo que siendo &eacute;sta tambi&eacute;n una sanci&oacute;n indemnizatoria de aplicaci&oacute;n restrictiva, los requisitos de procedencia que le imponen las normas que la regulan deben cumplirse minuciosamente, lo que no ha ocurrido en autos por lo que corresponde rechazar el rubro por la suma reclamada de $ 16.462,95. </p>
<p>De acuerdo con todo lo expuesto la demanda resulta rechazada en todas sus partes por la suma de PESOS CIENTO CUATRO MIL DOSCIENTOS SESENTA Y CINCO CON TREINTA Y CINCO CENTAVOS ($ 104.265,35). </p>
<p>A LA TERCERA CUESTION EL DR. JORGE GUIDO GABUTTI DIJO: </p>
<p>No obstante haber resultado rechazada la demanda, entiendo equitativo eximir de las costas a la actora, con motivo de haber litigado con raz&oacute;n probable, ya que m&aacute;s all&aacute; de no haber acreditado la comunicaci&oacute;n de su embarazo a la empleadora, si demostr&oacute; tal estado como lo corroboraron los testigos Encina y Pegorin, que declararon en la audiencia de vista de causa, lo que pudo razonablemente llevar a confusi&oacute;n a la misma en cuanto al derecho que reclam&oacute; y la procedencia de la indemnziaci&oacute;n agravada pretendida. De acuerdo con lo expuesto cobra virtualidad la excepci&oacute;n legal contenida en 2&deg; p&aacute;rr. del art. 31 del C.P.L. y, en consecuencia, considero procedente apartarse del principio chiovendano de la derrota y, por tanto, eximir de costas a la actora, debiendo cada parte hacerse cargo de los honorarios de los profesionales que los asistieron durante el proceso. (art. 31 C.P.L. y 36 C.P.C.). </p>
<p>Que al solo efecto regulatorio, y aplicando la tasa de inter&eacute;s correspondiente (tasa activa:97,46 %), la demanda se rechaza por la suma de PESOS DOSCIENTOS CINCO MIL OCHOCIENTOS OCHENTA Y DOS CON TREINTA Y SEIS CENTAVOS ($ 205.882,36). AS&Iacute; VOTO. </p>
<p>Con lo que se dio por terminado el acto, pas&aacute;ndose a dictar sentencia que a continuaci&oacute;n se inserta: </p>
<p>Mendoza, 10 de octubre de 2018.- </p>
<p>Y VISTOS: </p>
<p>Los fundamentos que anteceden, el Tribunal en Sala Unipersonal, </p>
<p>RESUELVE: </p>
<p>I) No hacer lugar en todas sus partes a la demanda interpuesta por la Sra. MARINA YAEL URBANI QUINTEROS en contra de INSTITUTO DE VIDA CONSAGRADO HERMANAS DE LA INMACULADA (INSTITUTO SANTA MAR&Iacute;A GORETTI). </p>
<p>II) Eximir de costas a la actora, conforme a lo resuelto en la tercera cuesti&oacute;n (arts. 31, 35 y concs C.P.C). </p>
<p>III) Regular los honorarios profesionales, por su efectiva labor profesional desarrollada en autos, en cuanto se rechaza la demanda, del siguiente modo: Dr. Antonio R. P&eacute;rez Caffe: ($.); Dra. Carla R. Ruiz: ($.); Dr. Eduaro O. Atorri: ($.). (arts. 2,3,4, 31 y conc. Ley 3641, s.t.o. Dec. Ley 1304/75). </p>
<p>IV) Emplazar a la parte actora en DIEZ DIAS, para que abone la suma de ($.) en concepto de APORTES DE LA LEY 5059, y a los profesionales actuantes la suma de ($.) en concepto de DERECHO FIJO (Ley 4976 y su Regl.) debiendo en todos los casos acompa&ntilde;ar los comprobantes respectivos, todo, bajo apercibimiento de ley. </p>
<p>V) Firme y ejecutoriada la presente resoluci&oacute;n, emplazase a las partes en DIEZ D&Iacute;AS a retirar la documentaci&oacute;n original acompa&ntilde;ada, bajo apercibimiento de proceder a su archivo por Secretar&iacute;a. </p>
<p>NOTIFIQUESE A LA ADMINISTRACION FEDERAL DE INGRESOS PUBLICOS (A.F.I.P.); A.T.M. DE LA PROVINCIA, A LA CAJA FORENSE Y COLEGIOS DE ABOGADOS. </p>
<p>REGISTRESE, NOTIFIQUESE Y CUMPLASE. </p>
<p>Firmado: </p>
<p>DR. JORGE GUIDO GABUTTI </p>
<p>Camarista </p>
<p>DR. JUAN MANUEL FORQUERA </p>
<p>Secretario </p>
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
