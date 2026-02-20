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
<title>G. D. y Ots.</title>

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
	<div class="expediente">G. D. y otros c/ Municipalidad de la Ciudad de Mendoza s/ da&Ntilde;os y perjuicios</div>
	<div class="fecha">03/08/2018</div>
	<div class="tribunal">Segunda C&Aacute;mara en lo civil -  Mendoza </div>
		
	<div id="ediOrigen">
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-113273-AR | MJJ113273 | MJJ113273 </span></p>
			<p class="azul">LESI&Oacute;N - MENORES - RESPONSABILIDAD DEL MUNICIPIO - ESPACIOS VERDES - DA&Ntilde;OS Y PERJUICIOS - INDEMNIZACI&Oacute;N - INCAPACIDAD SOBREVINIENTE</p>
			<p>Cuantificaci&oacute;n de las partidas indemnizatorias otorgadas a la menor, cuando se encontraba jugando en la calesita y se lastim&oacute; su brazo izquierdo con un filoso tornillo que se encontraba en el volante del juego.</p>
			<p class="centro">Cuadro Cuantificatorio<br>&nbsp;<br><img src="/fallos/01CC02/53100.png" border="0"  ></p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Corresponde confirmar el monto indemnizatorio otorgado en concepto de incapacidad sobreviniente a la menor que result&oacute; lesionada mientras se encontraba en una calesita, pues la circunstancia de que eventualmente los nosocomios no hayan informado la atenci&oacute;n posterior no obsta a considerar que el accidente efectivamente sucedi&oacute; y que la lesi&oacute;n y sus secuelas est&eacute;n causalmente ligadas con el hecho, pues existen indicios precisos y concordantes en cuanto el hecho en s&iacute; mismo y las lesiones sufridas por la menor como tambi&eacute;n las consecuencias de &eacute;ste. </p>
				<p>2.-En caso de lesiones o incapacidad permanente, f&iacute;sica o ps&iacute;quica, total o parcial, la indemnizaci&oacute;n debe ser evaluada mediante la determinaci&oacute;n de un capital, de tal modo que sus rentas cubran la disminuci&oacute;n de la aptitud del damnificado para realizar actividades productivas o econ&oacute;micamente valorables, y que se agote al t&eacute;rmino del plazo en que razonablemente pudo continuar realizando tales actividades.
				</p>
			</div>
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		

		
<div id="texto" class="datos">
				<p><b>Fallo</b></p>
	<p>En la ciudad de Mendoza, a los tres d&iacute;as del mes de Agosto de dos mil dieciocho se re&uacute;nen en la Sala de Acuerdos de la Excma. C&aacute;mara Segunda de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario, las Sras. Juezas titulares de la misma Dras. Gladys Delia Marsala, Silvina del Carmen Furlotti y Mar&iacute;a Teresa Carabajal Molina y traen a deliberaci&oacute;n para resolver en definitiva la causa N&deg; 250.243/53.100, caratulados "G. D. Y OTS. C/ MUNICIPALIDAD DE LA CIUDAD DE MENDOZA P/ D Y P" originaria del D&eacute;cimo S&eacute;ptimo Juzgado lo Civil, Comercial y de Minas de la Primera Circunscripci&oacute;n Judicial, venida a esta instancia en virtud de los recursos de apelaci&oacute;n interpuestos a fs. 294 por la Comuna demandada y a fs. 295 por Fiscal&iacute;a de Estado en contra la sentencia de fecha 1/11/17 obrante a fs. 277/88 la que dispuso admitir la demanda, impuso costas y regul&oacute; honorarios a los profesionales intervinientes. </p>
<p>Habiendo quedado en estado los autos a fs. 323, se practic&oacute; el sorteo que determina el art. 140 del C.P.C., arrojando el siguiente orden de votaci&oacute;n: Dras. Carabajal Molina, Marsala y Furlotti. </p>
<p>De conformidad con lo dispuesto por el art. 160 de la Constituci&oacute;n de la Provincia, plante&aacute;ndose las siguientes cuestiones a resolver: </p>
<p>PRIMERA: &iquest;Es justa la sentencia apelada? En su caso &iquest;qu&eacute; soluci&oacute;n corresponde? SEGUNDA: Costas. </p>
<p>SOBRE LA PRIMERA CUESTION, LA DRA. CARABAJAL MOLINA DIJO: </p>
<p>I. Se alzan a fs. 294 la Comuna demandada y a fs. 295 Fiscal&iacute;a de Estado en contra la sentencia de fecha 1/11/17 obrante a fs. 277/88. </p>
<p>La decisi&oacute;n impugnada dispuso admitir la demanda por da&ntilde;os y perjuicios interpuesta por los Sres. D. G. G. y C. L. G. por su hija menor G. L. G. G. contra la Municipalidad de la Ciudad de Mendoza, impuso costas y regul&oacute; honorarios a los profesionales intervinientes. </p>
<p>II. PLATAFORMA FACTICA: </p>
<p>Los hechos m&aacute;s relevantes para la resoluci&oacute;n de los recursos en trato son los siguientes: </p>
<p>1) A fs.13/24 los Sres. D. G. y C. G., en representaci&oacute;n de su hija menor G. G. G., interpusieron demanda por demanda por da&ntilde;os y perjuicios en contra de la Municipalidad de la Capital de Mendoza por la suma de $ 294.600, o lo que en m&aacute;s o en menos resultara de la prueba a rendirse, con m&aacute;s sus intereses legales, accesorios y costas. </p>
<p>Sustentaron su pretensi&oacute;n indemnizatoria en las siguientes circunstancias: </p>
<p>Que con fecha 26/02/12, siendo aproximadamente las 16 hs., la menor G. se encontraba paseando con su mama por el Acuario Municipal, cuando decidieron ir a jugar a una calesita que exist&iacute;a en las instalaciones de dicha instituci&oacute;n. </p>
<p>Que cuando la menor se encontraba jugando en dicha calesita se lastim&oacute; su brazo izquierdo con un filoso tornillo que se encontraba en el volante del juego, lo que le caus&oacute; una herida sangrante y desgarrante en su brazo. Agreg&oacute; que la menor recibi&oacute; los primeros auxilios por un m&eacute;dico pediatra que tambi&eacute;n se encontraba paseando en dicha instalaci&oacute;n, quien la socorri&oacute; y se dej&oacute; la debida constancia en los libros respectivos. </p>
<p>Que la menor fue trasladada con posterioridad por el servicio de emergencia al Hospital Notti, donde fue atendida, orden&aacute;ndose la internaci&oacute;n por varias horas y se le colocaron 22 puntos internos y externos, debido a la magnitud de la herida. </p>
<p>Que a los 45 d&iacute;as del accidente se le retiraron los puntos quedando como consecuencia una gran cicatriz en el antebrazo izquierdo, por lo que fue derivada al dermat&oacute;logo, y a pesar de los tratamientos realizados ha quedado con secuelas invalidantes. </p>
<p>Entendieron que exist&iacute;a responsabilidad de la Comuna. </p>
<p>Discriminaron los rubros de la siguiente manera: a) Da&ntilde;os patrimoniales (asistencia m&eacute;dica $ 5.000, apoyo psicoterap&eacute;utico $ 9.600 e incapacidad sobreviniente $ 200.000) y b) Da&ntilde;o extra-patrimonial (da&ntilde;o moral y psicol&oacute;gico $ 80.000). </p>
<p>Ofrecieron prueba y fundaron en derecho. </p>
<p>2) A fs.55/59 compareci&oacute; la Municipalidad de la Capital por intermedio de representante y contest&oacute; la demanda, solicitando su rechazo. </p>
<p>Adopt&oacute; la siguiente estrategia procesal: </p>
<p>Efectu&oacute; las negativas generales y particulares de rigor, exponiendo la versi&oacute;n de los hechos de su parte, sosteniendo que de lo relatado por el actor no permit&iacute;a deducir que su mandante o sus bienes hubieran tenido responsabilidad en el evento da&ntilde;oso. </p>
<p>Precis&oacute; que el accidente se produjo por la negligencia (falta de cuidado) de la progenitora de la v&iacute;ctima. </p>
<p>Agreg&oacute; que el relato de la parte actora era poco claro y confuso, ya que de lo referido por el Dr. Marzetti, la menor le habr&iacute;a dicho que se lastim&oacute; porque se cay&oacute; de la calesita, lo cual surg&iacute;a del certificado firmado por dicho profesional. </p>
<p>Adem&aacute;s sostuvo que si la menor se lastim&oacute; con un tornillo filoso o bien porque se cay&oacute; de la calesita, quien resultaba responsable era la progenitora de la ni&ntilde;a quien debi&oacute; haber tomado las precauciones y prestado atenci&oacute;n. Por ello, invoc&oacute; la culpa de la v&iacute;ctima. </p>
<p>Impugn&oacute; los rubros y montos reclamados. </p>
<p>Ofreci&oacute; prueba y fund&oacute; en derecho. </p>
<p>3) A fs. 65/66 contest&oacute; demanda Fiscal&iacute;a de Estado, efectuando las negativas del caso y solicitando el rechazo de la pretensi&oacute;n, con costas. </p>
<p>Asimismo impugn&oacute; los rubros y montos. </p>
<p>Ofreci&oacute; prueba y fund&oacute; en derecho. </p>
<p>4) Luego de sustanciada la causa, la juez a quo admiti&oacute; la acci&oacute;n con fecha 1/11/17 (resoluci&oacute;n obrante a fs. 277/88). </p>
<p>En lo que aqu&iacute; nos ocupa, cuantificaci&oacute;n de los rubros incapacidad sobreviniente y da&ntilde;o moral, argument&oacute; de la siguiente manera: </p>
<p>(i) Incapacidad sobreviniente: </p>
<p>Se estim&oacute; en la suma de $ 500.000 a la fecha de la sentencia sobre la base de los siguientes argumentos: </p>
<p>Que los actores solicitaron la suma de $ 200.000 como consecuencia de las lesiones padecidas su hija era poseedora de una incapacidad parcial y permanente del 20%. </p>
<p>Que a fs.159/161 obraba pericia m&eacute;dica cl&iacute;nica, la que le otorg&oacute; un porcentaje de incapacidad del 27%. </p>
<p>Que el perito m&eacute;dico cirujano pl&aacute;stico (fs. 175/178) se&ntilde;al&oacute; que la cicatriz que pose&iacute;a la menor era retr&aacute;ctil, que traccionaba sobre el pliegue del codo con trastornos de la sensibilidad y parestesia, en forma espont&aacute;nea y al tacto, concluyendo que esto ha dejado a la menor con una incapacidad est&eacute;tica funcional parcial y permanente del 15%. </p>
<p>Que si bien las pericias fueron observadas por el demandado, nunca notific&oacute; dichas impugnaciones, por lo que pod&iacute;a tenerse por acreditado que las pericias se fundamentaban en las constancias de la causa, estudios complementarios y el examen que realizaron los expertos sobre la menor. </p>
<p>Que el art. 1746 del CCyC establec&iacute;a pautas para la fijaci&oacute;n del resarcimiento mediante la utilizaci&oacute;n de criterios matem&aacute;ticos. Por tanto, la norma impon&iacute;a la utilizaci&oacute;n de una f&oacute;rmula matem&aacute;tica que contuviera los par&aacute;metros, pero siendo lo suficientemente flexible como para incluir a personas que en el momento de producci&oacute;n del da&ntilde;o no trabajaban (como menores o personas que se encargaban de las tareas del hogar, o desempleados). </p>
<p>Que en el caso, la v&iacute;ctima era un menor de edad (en el caso pose&iacute;a 8 a&ntilde;os), la aplicaci&oacute;n de la f&oacute;rmula deb&iacute;a realizarse a partir de los 18 a&ntilde;os, edad productiva de la v&iacute;ctima, debiendo cuantificar el da&ntilde;o, hasta dicha edad ponder&aacute;ndose otros factores, de modo que pudieran ser representativos de la incapacidad que repercut&iacute;a en los dem&aacute;s aspectos y facetas esenciales de la vida de una persona y no solo en el &aacute;mbito productivo y econ&oacute;mico. </p>
<p>Que en cuanto a la cuantificaci&oacute;n del da&ntilde;o a partir de los 18 a&ntilde;os, tom&oacute; como par&aacute;metro el resultado de la aplicaci&oacute;n de la f&oacute;rmula Vuotto, utilizando como variables, la edad de 18 a&ntilde;os, el salario m&iacute;nimo vital y m&oacute;vil vigente y el porcentaje de incapacidad residual atendiendo a los porcentajes dados por ambaspericias lo que da un 38% de incapacidad. El resultado de dicha f&oacute;rmula arrojaba la suma de $ 680.306. </p>
<p>Respecto al per&iacute;odo anterior, se hab&iacute;a acreditado la existencia del hecho da&ntilde;oso en s&iacute; mismo, que la ni&ntilde;a G. G. pose&iacute;a 8 a&ntilde;os al momento del hecho y que el salario m&iacute;nimo vital y m&oacute;vil informado en la actualidad es de $ 8860 (Res. N&ordm; 1/17 del CNE-PYSMVYM.; B.O. 01/06/17) lo cual constitu&iacute;a un par&aacute;metro a tener en cuenta, adem&aacute;s de la f&oacute;rmula mencionada. Que como consecuencia del hecho G. sufri&oacute; secuelas funcionales en su antebrazo izquierdo de importancia, las cuales dejaron una cicatriz muy visible que si bien puede mejorada con una cirug&iacute;a est&eacute;tica, no pod&iacute;a ser revertida totalmente. </p>
<p>Que no exist&iacute;a prueba en la causa de que este hecho y sus consecuencias hubieran afectado a la ni&ntilde;a en su rendimiento escolar o que su conducta se hubiera alterado significativamente al punto de retraerse y no vincularse con ni&ntilde;os de su edad. S&oacute;lo la testigo de fs. 109 manifest&oacute; que G. iba con su hija a danza &aacute;rabe y aleg&oacute; que las cosas eran diferentes porque ella se ve&iacute;a mal, escond&iacute;a su brazo, lo cual era razonable, as&iacute; como tambi&eacute;n que la ni&ntilde;a deber&iacute;a cursar todos sus estudios y crecer viendo todos los d&iacute;as su brazo marcado, lo que evidentemente iba a afectar su vida diaria y le provocar en la menor molestias e incomodidades. </p>
<p>Que si bien no pose&iacute;a elementos para decir que esta situaci&oacute;n afectar&iacute;a de por vida el desarrollo normal de sus actividades; no era posible saber si esta conducta segu&iacute;a siendo la misma con el correr de los a&ntilde;os, ni tampoco pod&iacute;a afirmar que de las conclusiones de la perito psic&oacute;loga surgiera un trastorno de personalidad grave en la ni&ntilde;a. </p>
<p>(ii) Da&ntilde;o Moral y psicol&oacute;gico: </p>
<p>Efectu&oacute; la cuantificaci&oacute;n sobre la base del criterio del art. 90 inc. 7&ordm; del C.P.C., reconociendo por este rubro la suma de $ 200.000 a la fecha de la resoluci&oacute;n y razon&oacute; de la siguiente manera: </p>
<p>Que dicha suma que podr&iacute;a ser empleada por G. a los fines de realizar actividades, tratamientos para mejorar sus secuelas est&eacute;ticas o adquirir bienes que pudieran llegar a satisfacer los padecimientos sufridos por el hecho que aqu&iacute; se ventila. </p>
<p>Que conforme lo establecido por el art. 1.078 C.C. consider&oacute; el hecho mismo del accidente ya que sufri&oacute; una lesi&oacute;n cuando se encontraba disfrutando de un d&iacute;a de esparcimiento con su mam&aacute;, la cual le produjo una lesi&oacute;n en su brazo izquierdo, es una situaci&oacute;n de por si traum&aacute;tica que demostraba la existencia de da&ntilde;o moral. </p>
<p>Que deb&iacute;a valorarse que se hab&iacute;a reclamado dentro de este rubro, el da&ntilde;o psicol&oacute;gico conforme lo informado por la perito psic&oacute;loga (fs. 198/200). </p>
<p>Que la pericia m&eacute;dica con especialidad en cirug&iacute;a pl&aacute;stica da cuenta de las lesiones est&eacute;ticas permanentes que presenta actualmente la ni&ntilde;a y la certeza de que con una intervenci&oacute;n quir&uacute;rgica se mejorar&aacute; el aspecto de la misma pero no desaparecer&aacute;, que ello repercute psicol&oacute;gicamente en la menor dad el lugar en el que se encuentra la cicatriz, dif&iacute;cil para disimular, y por su condici&oacute;n de ser una ni&ntilde;a, conclusi&oacute;n que coincide con la expuesta por la perito m&eacute;dica cl&iacute;nica. </p>
<p>Que el perito cirujano est&eacute;tico se&ntilde;al&oacute; que G. hab&iacute;a sufrido- adem&aacute;s de da&ntilde;o funcional en su brazo izquierdo-da&ntilde;os est&eacute;ticos que se podr&aacute;n mejorar en apariencia ya que la gran cicatriza no iba a dejar de ser visible. En efecto, el da&ntilde;o est&eacute;tico ten&iacute;a una evidente connotaci&oacute;n de agravio moral y como tal deb&iacute;a resarcirse, si la demandante presentaba una cicatriz de las caracter&iacute;sticas precisadas en el dictamen m&eacute;dico con especialidad en cirug&iacute;a pl&aacute;stica (fs.176). Expresa el experto que la cicatriz es en L longitudinal de 70 mm de extensi&oacute;n en la rama larga y 30 mm la corta, con cicatrices adicionales por el ingreso de los 9 puntos de sutura aplicados, distendida con 15 mm de ancho, hipocr&oacute;mica, pruriginoso, hipertr&oacute;fica, sobe elevada, de bordes irregulares, inest&eacute;tica, muy visible a simple vista. Agreg&oacute; adem&aacute;s que la pr&aacute;ctica de cirug&iacute;a pl&aacute;stica reparadora las secuelas cicatrizales pod&iacute;an ser revertidas de manera parcial, pero no eliminar&iacute;a las lesiones en forma definitiva, sino que mejorando su aspecto visual y est&eacute;tico. </p>
<p>III. LOS AGRAVIOS DE LA PARTE APELANTE Y SU CONTESTACI&Oacute;N: </p>
<p>A) RECURSO DE APELACI&Oacute;N DE LA MUNICIPALIDAD DE LA CIUDAD DE MENDOZA: </p>
<p>1) Se alza la Comuna demandada a fs. 294 y expresa agravios conforme el memorial obrante a fs. 299/302 el que puede ser sintetizado de la siguiente manera: a)Incapacidad sobreviniente: </p>
<p>Que la suma reconocida por incapacidad sobreviniente resulta excesiva y carece de sustento probatorio. </p>
<p>Que no se hab&iacute;a acreditado que hab&iacute;a sido atendida en la Cl&iacute;nica Santa Mar&iacute;a ni en el Hospital Notti como tampoco surge la atenci&oacute;n en el Centro de Salud Municipal de Las Heras. </p>
<p>Que coincid&iacute;a con las secuelas de incapacidad pero disent&iacute;an con la razonabilidad de la suma estimada ya que no se han acreditado las secuelas tanto en lo relativo al rendimiento escolar como respecto de la pr&aacute;ctica de deportes. </p>
<p>Que resulta irrazonable el monto reconocido y propicia su reducci&oacute;n a $ 150.000 ya que se fij&oacute; el monto conforme el porcentaje atribuido a las pericias sin considerar la falta de elementos en cuanto a las repercusiones tornando al fallo en il&oacute;gico y arbitrario. b) Da&ntilde;o moral: </p>
<p>Que el monto concedido resulta excesivo y no resulta avalado por ninguna prueba que permita suponer los malestares y padecimientos de la ni&ntilde;a Que la suma resulta inexplicable teniendo en cuenta lo que conceden nuestros Tribunales; por lo que propicia su reducci&oacute;n a $ 50.000. </p>
<p>2) Corrido traslado de ley, contesta la parte actora a fs.313/14 y propicia el rechazo del recurso por los argumentos que se tienen por reproducidos en m&eacute;rito a la brevedad. </p>
<p>B) RECURSO DE APELACI&Oacute;N DE FISCAL&Iacute;A DE ESTADO: </p>
<p>1) Se alza Fiscal&iacute;a de Estado a fs. 295 y expresa agravios conforme el memorial obrante a fs. 307/10 el que puede ser sintetizado de la siguiente manera: </p>
<p>Que los montos concedidos por incapacidad sobreviniente y da&ntilde;o moral resultan excesivos y no ajustados a derecho. </p>
<p>Que utilizando el uso comparativo de los precedentes judiciales, las condenas resultan irrazonables cotejadas con la jurisprudencia de nuestros Tribunales e incluso con las del propio sentenciante. </p>
<p>Que se ha efectuado una interpretaci&oacute;n parcial de la prueba y se ha apartado de su propio criterio de cuantificaci&oacute;n. </p>
<p>Que no se consider&oacute; lo expuesto por la perito dermat&oacute;loga que se&ntilde;al&oacute; que no exist&iacute;a incapacidad f&iacute;sica. </p>
<p>Que la perito cl&iacute;nico no se refiri&oacute; a los baremos utilizados ya que el porcentaje es meramente orientador. </p>
<p>Que ha quedado acreditado que la menor continu&oacute; con su vida en forma normal y que las secuelas iban a disminuir con el tratamiento (fs. 175); por lo que propiciaba su reducci&oacute;n a $ 150.000. </p>
<p>Que la suma otorgada resulta excesiva conforme la jurisprudencia que citaba y adem&aacute;s la juez ha desconocido que la ni&ntilde;a gozaba de una vida normal. </p>
<p>2)Corrido traslado de ley, contesta la parte actora a fs. 313/14 y propicia el rechazo del recurso por los argumentos que se tienen por reproducidos en m&eacute;rito a la brevedad. </p>
<p>IV. SOLUCION DEL CASO: </p>
<p>A) Aclaraci&oacute;n previa: </p>
<p>Teniendo en consideraci&oacute;n que el da&ntilde;o es un presupuesto constitutivo de la responsabilidad (arts. 1.716 y 1.717 del C&oacute;digo Civil y Comercial de la Naci&oacute;n y art.1.067 del anterior C&oacute;digo) y en el sublite aquel que ha dado motivo a este proceso se ha generado en raz&oacute;n de un accidente acaecido el d&iacute;a 26/02/12. </p>
<p>Por tanto, la relaci&oacute;n jur&iacute;dica se ha consumado antes del advenimiento del actual C&oacute;digo Civil y Comercial de la Naci&oacute;n; en consecuencia, debe ser juzgada en sus elementos constitutivos y con excepci&oacute;n de sus consecuencias no agotadas (cuantificaci&oacute;n e intereses) de acuerdo con el sistema del anterior C&oacute;digo Civil (art. 7 del C.C. y C.N.). </p>
<p>B) El caso concreto: </p>
<p>Previo al an&aacute;lisis de los agravios planteados, corresponde se&ntilde;alar - reiterando jurisprudencia de este Tribunal- que el &aacute;mbito de conocimiento de los Tribunales de Alzada, se encuentra limitado por el contenido de las cuestiones propuestas a la decisi&oacute;n del Juez Inferior pues la segunda instancia no importa un nuevo juicio que posibilite al &oacute;rgano "ad quem", la consideraci&oacute;n de nuevas pretensiones u oposiciones ajenas a la propuestas al tratarse la litis contestatio. (L.S. 94-213; L.S. 95-33 entre otros). Pero esta limitaci&oacute;n tambi&eacute;n se extiende a lo que el apelante haya querido imponerle en el recurso a trav&eacute;s de la expresi&oacute;n de agravios, lo que se&ntilde;ala el marco de competencia de esta instancia. Transponiendo el valladar que significa tales limitaciones, resolviendo cuestiones que han quedado firmes, se causa agravio a las garant&iacute;as constitucionales de la defensa en juicio y de la propiedad." (L.S. 82-119; L.S. 72-347; L.S. 96-365; L.S. 96-424; L.S. 96-430, L.A. 90-414 entre otros). </p>
<p>Ello implica que en el sublite, s&oacute;lo corresponde revisar lo que ha sido motivo de agravios por la Municipalidad demandada y Fiscal&iacute;a de Estado.Ambas recurrentes-desde su propia estrategia procesal- impugnan el decisorio porque sostiene que se ha incurrido en una err&oacute;nea valoraci&oacute;n de la prueba en cuanto a la justipreciaci&oacute;n de los rubros incapacidad sobreviniente y da&ntilde;o moral. </p>
<p>De la lectura de la pieza recursiva se advierte que las impugnantes s&oacute;lo manifiestan una discrepancia valorativa respecto a los fundamentos esenciales de la resoluci&oacute;n recurrida, sin que ello constituya una cr&iacute;tica adecuada que amerite la invalidez del decisorio en trato. </p>
<p>En la especie, se advierte que la queja en com&uacute;n de las apelantes giran en torno a la cuantificaci&oacute;n de la incapacidad sobreviniente. Por su parte, la demandada asimismo cuestiona el quantum concedido en concepto de da&ntilde;o moral. </p>
<p>Para una mejor comprensi&oacute;n de las cuestiones planteadas, tratar&eacute; en primer lugar la queja com&uacute;n respecto al rubro incapacidad sobreviniente para lugar abordar los cuestionamientos de la Comuna en torno al da&ntilde;o moral. </p>
<p>(i) El yerro en el reconocimiento y cuantificaci&oacute;n de la incapacidad sobreviniente: </p>
<p>Tanto la demandada como Fiscal&iacute;a de Estado impugnan la suma reconocida por incapacidad sobreviniente por entender que resulta excesiva y carece de sustento probatorio; propiciando su disminuci&oacute;n a $ 150.000. </p>
<p>La Comuna sostiene que no se hab&iacute;a acreditado que hab&iacute;a sido atendida en la Cl&iacute;nica Santa Mar&iacute;a ni en el Hospital Notti como tampoco surge la atenci&oacute;n en el Centro de Salud Municipal de Las Heras. Afirma que coincid&iacute;a con las secuelas de incapacidad pero disent&iacute;a con la razonabilidad de la suma estimada ya que no se han acreditado las secuelas tanto en lo relativo al rendimiento escolar como respecto de la pr&aacute;ctica de deportes. Sostiene que se fij&oacute; el monto conforme el porcentaje atribuido a las pericias sin considerar la falta de elementos en cuanto a las repercusiones tornando al fallo en il&oacute;gico y arbitrario. </p>
<p>Por su parte, Fiscal&iacute;a de Estado sostiene que el fallo ha efectuado una interpretaci&oacute;n parcial de la prueba y se ha apartado de su propio criterio de cuantificaci&oacute;n.En efecto, refiere que no se consider&oacute; lo expuesto por la perito dermat&oacute;loga que se&ntilde;al&oacute; que no exist&iacute;a incapacidad f&iacute;sica y adem&aacute;s la perito cl&iacute;nico no se refiri&oacute; a los baremos utilizados ya que el porcentaje es meramente orientador. Impugn&oacute; la justipreciaci&oacute;n porque ha quedado acreditado que la menor continu&oacute; con su vida en forma normal y que las secuelas iban a disminuir con el tratamiento. </p>
<p>Ninguna de estas cr&iacute;ticas tiene sustento suficiente. </p>
<p>Cabe precisar que el fallo parti&oacute; su razonamiento de lo efectivamente acreditado y en tal sentido valor&oacute; las constancias obrantes en la causa, las pericias rendidas y el porcentaje de incapacidad atribuido por los diferentes especialistas. </p>
<p>De la prueba rendida efectivamente sustanciada surge que la menor efectivamente se accident&oacute; dentro del lugar (Acuario) (libros de Novedades fs. 40 y de Visitas fs. 41, testimonial de los Sres. Trejo a fs. 106 y Quintero a fs. 107 quienes estaban en el lugar). Adem&aacute;s las lesiones en el brazo fue corroborada por el testigo Quintero (fs. 107) de profesi&oacute;n m&eacute;dico precis&oacute; "ven&iacute;a la mam&aacute; con una servilleta o elemento tratando de detener la hemorragia, una hemorragia importante de la nena que hizo un reguero en la entrada en uno de los antebrazos". "verifico la lesi&oacute;n en uno de los antebrazos, era importante con una apertura de tejidos bien profunda que inclusive permit&iacute;a ver m&uacute;sculos en el fondo y toda la grasa circundante, la nena estaba llorando mucho, con mucho dolor y sorpresa". Sumado a lo anterior fue avalado por el propio libro de Novedades del Acuario (fs. 40) en el que se consign&oacute; el accidente, que lo asisti&oacute; el Dr. Quintero que se encontraba all&iacute; y que se dio intervenci&oacute;n al servicio de emergencia Serprisa. Por otra parte, del Libro de Visitas el Dr.Quintero inform&oacute; el accidente, haciendo hincapi&eacute; que la ni&ntilde;a presentaba "una lesi&oacute;n contuso-cortante en antebrazo izquierdo muy importante y grave".&eacute;l consign&oacute; que recomend&oacute; su traslado al Hospital Notti". </p>
<p>La circunstancia de que eventualmente el Hospital Notti ni la Cl&iacute;nica Santa Mar&iacute;a hayan informado la atenci&oacute;n posterior; no obsta a considerar que el accidente efectivamente sucedi&oacute; y que la lesi&oacute;n y sus secuelas est&eacute;n causalmente ligadas con el hecho pues existen indicios precisos y concordantes en cuanto el hecho en s&iacute; mismo y las lesiones sufridas por la menor como tambi&eacute;n las consecuencias de &eacute;ste. </p>
<p>Por su parte, todas las pericias dan cuenta de las lesiones sufridas por la menor y de las secuelas que &eacute;sta le trajo no s&oacute;lo a nivel funcional sino tambi&eacute;n est&eacute;tico, las que continuaban al momento de realizar la pericia. Por lo que aun cuando la perito dermat&oacute;loga no haya indicado un porcentaje de incapacidad dentro de su expertirse, ello no habilita que se comparta el fallo en cuanto valor&oacute; los otros porcentajes concedidos por los otros galenos. </p>
<p>En efecto, de la pericia del m&eacute;dico cl&iacute;nico obrante a fs. 159/62 surge que el galeno no s&oacute;lo efectu&oacute; anamnesis sino que analiz&oacute; los puntos que le dieron a la menor haciendo hincapi&eacute; en que la herida era grande que cubr&iacute;a el antebrazo (similar descripci&oacute;n al Dr. Quintero que fue quien la atendi&oacute; in situ). Asimismo la pericia da cuenta de la intervenci&oacute;n experimentada y de que a 45 d&iacute;as le retiraron los puntos. Por su parte, no deja de destacar que la incapacidad estaimada era de un 32% en lo que hac&iacute;a a la parte cl&iacute;nica, sin perjuicio de la psicol&oacute;gica.Adem&aacute;s hizo hincapi&eacute; en que la reparaci&oacute;nc a trav&eacute;s de una cirgu&iacute;a est&eacute;tica, deb&iacute;a implantarse piel que deb&iacute;a ser extraida de otra parte del cuerpo y que representaba una cirug&iacute;a completa. </p>
<p>Por otro lado, el cirujano pl&aacute;stico designado se&ntilde;al&oacute; que en cuanto a lo concerniente a su especialidad, la ni&ntilde;a ten&iacute;a una afectaci&oacute;n est&eacute;tica funcional parcial y permanente de un 15%, (fs.175/76). </p>
<p>En definitiva, el porcentaje acordado resulta avalado por las pericias rendidas que si eventualmente se sumaran nos muestran un monto mayor. Por lo que no obsta a ello, que la perito dermat&oacute;loga no haya atribuido porcentaje alguno desde su especialidad. </p>
<p>A mayor abundamiento, ambas partes cuestionan el quantum, al que califican de excesivo pero sin precisar razones serias y fundadas por qu&eacute; lo consideran as&iacute;. </p>
<p>El fallo -a los fines de justipreciar el monto- consider&oacute; las lesiones en s&iacute; mismas, las pericias rendidas y los porcentajes estimados y utiliz&oacute; la f&oacute;rmula Vuotto para justipreciar el da&ntilde;o desde los 18 a&ntilde;os; con anterioridad a esa fecha, consider&oacute; el hecho en s&iacute; mismo, las lesiones constatadas y la opini&oacute;n de los expertos a trav&eacute;s de las pericias rendidas. </p>
<p>Fiscal&iacute;a de Estado critica la utilizaci&oacute;n de f&oacute;rmulas pues entiende que deben ser consideradas s&oacute;lo como una pauta sin hacerse cargo de lo que expresamente establece el art. 1746 del C&oacute;digo Civil y Comercial de la Naci&oacute;n; por lo que su impugnaci&oacute;n debe ser rechazada. En efecto, dicha norma representa un cambio importante en materia de valoraci&oacute;n y cuantificaci&oacute;n de da&ntilde;os a la integridad f&iacute;sica y ps&iacute;quica de las personas. En efecto, ha dispuesto que:."en caso de lesiones o incapacidad permanente, f&iacute;sica o ps&iacute;quica, total o parcial, la indemnizaci&oacute;n debe ser evaluada mediante la determinaci&oacute;n de un capital, de tal modo que sus rentas cubran la disminuci&oacute;n de la aptitud del damnificado para realizar actividades productivas o econ&oacute;micamente valorables, y que se agote al t&eacute;rmino del plazo en que razonablemente pudo continuar realizando tales actividades." La doctrina ha precisado que "la f&oacute;rmula o c&aacute;lculo actuarial que la norma manda a utilizar debe proyectar un monto indemnizatorio que tenga en cuenta: a) Un capital: es decir una suma de dinero que ser&aacute; calculada sobre la base de una f&oacute;rmula matem&aacute;tica que no es definida por la ley. De este modo, se delega a la doctrina y jurisprudencia su determinaci&oacute;n. b) Rentas: las rentas que genere dicho capital deben cubrir la disminuci&oacute;n de la aptitud del damnificado para realizar actividades productivas o econ&oacute;micas valorables. c) Extinci&oacute;n del capital: el capital, luego de extra&iacute;das las rentas, se debe agotar al t&eacute;rmino del plazo en que razonablemente pudo continuar realizando tales actividades. Es decir, esa suma le permitir&aacute; al damnificado la extracci&oacute;n peri&oacute;dica de ciertas sumas de dinero, de tal suerte que transcurrido un determinado lapso de tiempo el capital originario se agotar&aacute;". (Tanzi, Silvia Y. -Papill&uacute;, Juan M. "La incapacidad sobreviniente en el C&oacute;digo Civil y Comercial", publicado en RCCyC 2016(noviembre), 81; en www.informacionlegal.com.ar cita online: AR/DOC/3442/2016). </p>
<p>Este Tribunal ha dicho con el voto preopinante de la Dra. Furlotti: ".la cuantificaci&oacute;n del da&ntilde;o hace a las con-secuencias de la relaci&oacute;n jur&iacute;dica da&ntilde;osa, por ello corresponde aplicar la nueva ley. En este sentido Aciarri explica que: "Con la vigencia del nuevo C&oacute;digo la base normativa de la cuesti&oacute;n var&iacute;a significativamente. El nuevo art. 1746 contiene un texto rotundo y preciso. Adopta expl&iacute;citamente el llamado m&eacute;todo de capital humano y provee directivas detalladas para realizar el c&aacute;lculo. In-dica:".En caso de lesiones o incapacidad permanente, f&iacute;sica o ps&iacute;quica, total o parcial, la indemnizaci&oacute;n debe ser evaluada mediante la determinaci&oacute;n de un capital, de tal modo que sus rentas cubran la disminuci&oacute;n de la aptitud del damnificado para realizar actividades producti-vas o econ&oacute;micamente valorables, y que se agote al t&eacute;rmino del plazo en que razonablemente pudo continuar realizando tales actividades.". Frente a la claridad de la norma no parece razonable sostener que se cumplen las exigencias constitucionales de fundamentaci&oacute;n de las sentencias sin exponer, en una f&oacute;rmula est&aacute;ndar, las bases cuantitativas (valores de las variables previstas por la norma) y las relaciones que se tuvieron en cuenta para arribar al resultado que se determine. La cuesti&oacute;n no merece mayor es-fuerzo, ni desarrollo." (Acciarri, Hugo A. La cuantificaci&oacute;n de indemnizaciones por incapacidad en el nuevo C&oacute;digo. Su l&oacute;gica jur&iacute;dico-econ&oacute;mica, RCCyC 2015 (julio), 01/07/2015, 291, AR/DOC/2150/2015). el art. 1746 es de aplicaci&oacute;n obligatoria para los jueces ya que expre-samente dispone: "debe ser evaluada mediante la determinaci&oacute;n de un capital", sin perjuicio de las correcciones, que, prudencialmente (art. 90 inc. VII CPC)." (sentencia de fecha 10/03/17 reca&iacute;da en la causa N&deg; 250.277/51.947, caratulados: "Rodr&iacute;guez Fernando Ra&uacute;l y Estrella Gabriela A. ambos p/ si y p/ su hija menor Rodr&iacute;guez Estrella Morena E. C/ Inc. S.A. Carrefour P/ D. Y P. (ACCIDENTE)." Por ello, no resulta irrazonable lo efectuado por la sentenciante en cuanto utiliz&oacute; un m&eacute;todo de capital humano a partir de los 18 a&ntilde;os de edad. En tal temperamento, haciendo aplicaci&oacute;n de las f&oacute;rmulas matem&aacute;ticas podemos advertir: </p>
<p>Si por ej tomamos como variable para el c&aacute;lculo la edad de 18 a&ntilde;os, el SMVM a la fecha de la sentencia asciende a $ 8860 de percepci&oacute;n mensual; la edad productiva l&iacute;mite:65 a&ntilde;os y una tasa de descuento del 4%. Con estas variables y aplicando la f&oacute;rmula Las Heras Requena, el resultado es $ $ 921.015,65. </p>
<p>Por su parte, si efectuamos el c&aacute;lculo haciendo aplicaci&oacute;n de la f&oacute;rmula M&eacute;ndez y tomamos como variable para el c&aacute;lculo la edad de 18 a&ntilde;os, el SMVM a la fecha de sentencia asciende a $ 8860 de percepci&oacute;n mensual; la edad productiva l&iacute;mite: 75 a&ntilde;os y una tasa de descuento del 4%, nos arrojar&iacute;a como resultado la suma de $ 3.257.353,67 En definitiva, tomando en cuenta cualquier f&oacute;rmula la suma acordada ($ 500.000) al momento de la sentencia no luce irrazonable y claramente resulta muy inferior a la que corresponder&iacute;a reconocer aplicando el procedimiento de cuantificaci&oacute;n que nos proporciona alguna de las referidas f&oacute;rmulas y teniendo en cuenta que se est&aacute; justipreciando a partir de los 18 a&ntilde;os. No debe desconocerse que sumado a ello, la sentenciante tom&oacute; otros elementos a los fines de justipreciar el monto, los que no han sido criticados de manera puntual ni certera por ninguna de las apelantes. </p>
<p>Por lo que se rechazan los agravios en este punto. </p>
<p>(ii) El exceso en el da&ntilde;o moral concedido: </p>
<p>Los agravios en torno a este rubro se fundan en que el fallo concede en forma excesiva y carente de prueba. </p>
<p>Estas cr&iacute;ticas no pueden admitirse. </p>
<p>Cabe destacar que el da&ntilde;o moral es aquel determinado por las "afecciones al esp&iacute;ritu", es decir perjuicios sufridos por el dolor, la angustia, la humillaci&oacute;n, la intromisi&oacute;n en la vida privada a ra&iacute;z de un determinado acontecimiento. No tiene efectos sobre el patrimonio, pero s&iacute; sobre la persona del que lo sufre.En efecto, supone la privaci&oacute;n o disminuci&oacute;n de bienes que tienen un valor importante en la vida de los hombres, como ser la paz, la tranquilidad de esp&iacute;ritu, la libertad individual, la integridad f&iacute;sica, el honor y los m&aacute;s sagrados afectos. </p>
<p>Como pauta orientadora, se puede utilizar para cuantificar el da&ntilde;o moral las satisfacciones sustitutivas normadas por la nueva normativa. Criterio seguido por este Tribunal, en varios casos. En efecto, en la causa "Escobar, Luis Gabriel c. Uno Gr&aacute;fica S.A. s/ d y p" (26/11/2014, LLGran Cuyo 2015 (mayo), 414, RCyS 2015-VI, 159; AR/JUR/58699/2014), esta C&aacute;mara con el voto preopinante de la Dra. Furlotti ha resuelto que: ".Son conocidas las dificultades que genera la cuantificaci&oacute;n del da&ntilde;o extrapatrimonial, es por ello que la ley local lo deja librado a la apreciaci&oacute;n judicial y el nuevo C&oacute;d. Unificado determina como pauta a te ner en cuenta "las satisfacciones sustitutivas y compensatorias" del dinero. El art. 1741 del nuevo C&oacute;d. Civil y Comercial unificado, in fine, se&ntilde;ala que: "El monto de la indemnizaci&oacute;n debe fijarse ponderando las satisfacciones sustitutivas y compensatorias que pueden procurar las sumas reconocidas. En dicha causa la preopinante, Dra. Furlotti expuso que "esta forma de cuantificar el da&ntilde;o extrapatrimonial no es novedosa, por ejemplo con claridad lo explica Gald&oacute;s, en nota a fallo: "el da&ntilde;o moral puede "medirse" en la suma de dinero equivalente para utilizarla y afectarla a actividades, quehaceres o tareas que proporcionen gozo, satisfacciones, distracciones, esparcimiento que mitiguen el padecimiento extra patrimonial. Por ejemplo, salir de vacaciones, practicar un deporte, concurrir a espect&aacute;culos o eventos art&iacute;sticos, culturales o deportivos, escuchar m&uacute;sica, acceder a la lectura, etc. El dinero act&uacute;a como v&iacute;a instrumental para adquirir bienes que cumplan esa funci&oacute;n:electrodom&eacute;sticos, artefactos electr&oacute;nicos (un equipo de m&uacute;sica, un televisor de plasma, un autom&oacute;vil, una lancha, etc.), servicios inform&aacute;ticos y acceso a los bienes de las nuevas tecnolog&iacute;as (desde un celular de &uacute;ltima generaci&oacute;n a un libro digital). Siempre atendiendo a la "mismidad" de la v&iacute;ctima y a la reparaci&oacute;n &iacute;ntegra del da&ntilde;o sufrido." Las apelantes impugnan el monto al que califican de excesivo; sin embargo, la suma concedida no resulta irrazonable teniendo en cuenta las dolencias que tuvo que padecer la menor, las repercuesiones que tuvo en su vida y a&uacute;n cuando el rendimiento escolar no se haya acreditado no se advierte il&oacute;gico las fundadas razones que evalu&oacute; el sentenciante. </p>
<p>El fallo consider&oacute; las repercusiones que tal situaci&oacute;n le pudo provocar a la menor,. sentimientos de angustia y desasosiego como asimismo la circunstancias que las dolencias a nivel psicol&oacute;gico fueron reclamadas dentro de este aspecto. </p>
<p>A los efectos de cuantificar el rubro no puede desconocerse las repercusiones que tuvo en la vida de la ni&ntilde;a el accidente, tal como surge de la pericia psicol&oacute;gica rendida a fs. 198/200. </p>
<p>En el caso, el fallo expuso que realizaba la justipreciaci&oacute;n de conformidad con lo dispuesto por el art. 90 inc. 7 del C.P.C. y adem&aacute;s ponderando las satisfacciones sustitutivas y compensatorias dispuestas por el art. 1741 del CCCN. En efecto, estim&oacute; el rubro al momento de la sentencia, el que no luce como irrazonable sino que justamente eventualmente podr&iacute;a ser calificado de exiguo teniendo en cuenta lo efectivamente acreditado en la causa en cuanto a los padecimientos en la esfera extra-patrimonial sufridos por la ni&ntilde;a -ahora adolescente. </p>
<p>En tal sentido, precis&oacute; que la suma justipreciada le puede permitir al actor, a trav&eacute;s de las funciones satisfactivas del dinero, adquirir bienes que le mitiguen de alguna manera, los padecimientos sufridos.En efecto, puede adquirir alg&uacute;n bien o servicio que le proporcione alg&uacute;n tipo de bienestar sustitutivo o que mejore su calidad de vida. </p>
<p>Por lo que se rechaza la cr&iacute;tica en este punto por no resultar excesivo el rubro concedido. </p>
<p>V. CONCLUSIONES: </p>
<p>Por los motivos expuestos, corresponde el rechazo de los recursos de apelaci&oacute;n interpuestos a fs. 294 por la Comuna demandada y a fs. 295 por Fiscal&iacute;a de Estado y, en consecuencia, corresponde confirmar la sentencia impugnada obrante a fs. 277/88. </p>
<p>As&iacute; voto. </p>
<p>Sobre la misma cuesti&oacute;n, por los mismos fundamentos, las Dras. Marsala y Furlotti dijeron que adhieren al voto que antecede. </p>
<p>SOBRE LA SEGUNDA CUESTION LA DRA CARABAJAL MOLINA DIJO: </p>
<p>A tenor de c&oacute;mo se resuelve la cuesti&oacute;n, las costas deben ser soportadas por las recurrentes vencidas (arts. 35 y 36 del C.P.C.). </p>
<p>ASI VOTO. </p>
<p>Sobre la misma cuesti&oacute;n, por los mismos fundamentos, las Dras. Marsala y Furlotti dijeron que adhieren al voto que antecede. </p>
<p>Con lo que se dio por finalizado el presente acuerdo, procedi&eacute;ndose a dictar la sentencia que se inserta a continuaci&oacute;n: </p>
<p>SENTENCIA: </p>
<p>Mendoza, 03 de agosto de 2018. </p>
<p>Y VISTOS: </p>
<p>Por las razones expuestas, el Tribunal RESUELVE: </p>
<p>1)Rechazar los recursos de apelaci&oacute;n interpuestos a fs. 294 por la parte demandada y a fs. 295 por Fiscal&iacute;a de Estado. </p>
<p>2)Imponer las costas a las apelantes por resultar vencida. </p>
<p>3)Regular los honorarios profesionales de la siguiente manera: Dr. LEANDRO ANDR&Eacute;S MATTANO en la suma de $., Dra. NOELIA LINCHETA en la suma de $.(arts. 15 y 31 de la ley 3641). </p>
<p>4)Omitir regulaci&oacute;n de los honorarios de los profesionales actuantes por las partes apelantes por resultar el Estado condenado en costas (art. 1 ley 5394). </p>
<p>NOTIFIQUESE. REG&Iacute;STRESE. BAJEN. </p>
<p>Dra. Mar&iacute;a Teresa CARABAJAL MOLINA </p>
<p>Dra. Gladys Delia MARSALA </p>
<p>Dra. Silvina Del Carmen FURLOTTI </p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
///*//var ide = '<?php //echo $edi; ?>';
////*/alert(ide);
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
//*/
//*/
</script>

</body>
</html>
