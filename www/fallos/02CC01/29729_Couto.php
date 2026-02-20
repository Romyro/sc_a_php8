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
<title>COUTO</title>

<style>

*{box-sizing:border-box; font-family:Arial, Helvetica, sans-serif; font-size:16px; margin:0; padding:0; }
body{width:90%; margin:2px auto; padding:0 20px; }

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
.expediente{font-size:20px; text-transform:uppercase; }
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

#microjuris .azul{color:#075084; }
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
	<div class="expediente">COUTO, N&Eacute;LIDA ALICIA S. INFORMACI&Oacute;N SUMARIA</div>
	<div class="fecha">24/08/2018</div>
	<div class="tribunal">PRIMERA C&Aacute;MARA EN LO CIVIL - SAN RAFAEL - Mendoza </div>
		
	<div id="ediOrigen">			
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 9748/18</span></p>	
			<p>&nbsp;<br><b>Sumarios de la sentencia</b></p>
			<div class="sumarios">
				<h4>Uniones convivenciales - Configuraci&oacute;n - Elementos caracterizantes - Convivencia - Proyecto de vida en com&uacute;n</h4> 
				<p>Se confirma la sentencia de primera instancia que rechaz&oacute; la informaci&oacute;n sumaria promovida por la actora, en la que pretend&iacute;a la declaraci&oacute;n judicial de convivencia ininterrumpida, por el plazo de diez a&ntilde;os, con el denunciado, toda vez que ninguno de los requisitos de la uni&oacute;n convivencial -convivencia y proyecto de vida en com&uacute;n- han sido acreditados. M&aacute;s all&aacute; de la clara intenci&oacute;n de la actora de pre constituir pruebas tendientes a demostrar su uni&oacute;n convivencial, a los fines de obtener un beneficio previsional, lo cierto es que un detallado estudio de las probanzas rendidas convence de que nunca existi&oacute; tal relaci&oacute;n; ha quedado demostrado en la causa que existi&oacute; una relaci&oacute;n muy cercana de noviazgo o amistad, pero que dicha situaci&oacute;n fue espor&aacute;dica, manifest&aacute;ndose principalmente en la primera mitad del a&ntilde;o 2012 y en los &uacute;ltimos meses de vida del denunciado; esto presumiblemente con la finalidad de acceder al beneficio previsional tan ansiado por la actora.</p>
 <h4>Uniones convivenciales </h4>
 <p>Los requisitos por antonomasia contenidos en el art. 509, C&oacute;digo Civil y Comercial, son la convivencia y el proyecto de vida en com&uacute;n. El ser protagonistas de un plan proyecto com&uacute;n viabiliza que los convivientes compartan la vida, diferenciando la uni&oacute;n convivencial de una mera relaci&oacute;n casual, coyuntural, circunstancial, pasajera o provisional; no se trata s&oacute;lo de vivir juntos bajo un mismo techo, sino que implica hacer una vida en com&uacute;n con el otro, compartiendo el mismo ideal de existencia.</p>
 <h4>Uniones convivenciales </h4>
 <p>Es importante recordar que entre los caracteres relevantes de la uni&oacute;n convivencial se mencionan la publicidad y la notoriedad. El primero consiste en que la uni&oacute;n debe exteriorizarse al conocimiento de toda la comunidad. La ausencia de publicidad de la relaci&oacute;n afectiva contrar&iacute;a a su simbolizaci&oacute;n como uni&oacute;n convivencial, y su exigencia se vincula al resabio de la noci&oacute;n tradicional de apariencia de estado matrimonial; es decir que en la mirada de los terceros se presente como un v&iacute;nculo conocido, no ocultado ni encubierto o reservado. La notoriedad se liga a la circunstancia de resultar evidente e innegable la existencia de la relaci&oacute;n afectiva, desde la reflexi&oacute;n de las personas que se vinculan socialmente con los convivientes. La uni&oacute;n convivencial debe tener, adem&aacute;s, las notas de "estabilidad" -relativa a que debe ser duradera, perdurable en el tiempo-, y "permanencia" -referida al lapso m&iacute;nimo de duraci&oacute;n que debe tener-.</p>
 <h4>Uniones convivenciales </h4>
 <p>La doctrina se ha ocupado del tema desde anta&ntilde;o, refiriendo inicialmente al t&eacute;rmino concubinato y, m&aacute;s modernamente -y con regulaci&oacute;n expresa en el C&oacute;digo Civil y Comercial-, al de uni&oacute;n convivencial. Desde la doctrina cl&aacute;sica se ha expresado que la pareja que tiene posesi&oacute;n de estado matrimonial y carece de v&iacute;nculo jur&iacute;dico entre s&iacute;, viv&iacute;a en concubinato. El concubinato era considerado un matrimonio aparente y a su alrededor se constituye el grupo familiar. Tambi&eacute;n se ha caracterizado al concubinato como la uni&oacute;n permanente de un hombre y una mujer que, sin estar unidos en matrimonio, mantienen una comunidad de habitaci&oacute;n y de vida similar a la que existe entre c&oacute;nyuges. En "s&iacute; mismo y en sus habituales exteriorizaciones est&aacute;ticas y din&aacute;micas se desenvuelve como un matrimonio normal y asume identidad externa con las mentadas y habituales exteriorizaciones de un matrimonio, por lo cual se opta por considerar que exhibe y corporiza un estado aparente de derecho".</p>
 <h4>Uniones convivenciales </h4>
 <p>El art. 509, C&oacute;digo Civil y Comercial, aunque cambi&oacute; el t&eacute;rmino concubinato por el de uni&oacute;n convivencial -por considerar al primero peyorativo y advertir que el segundo resulta m&aacute;s apropiado a la realidad de la situaci&oacute;n que pretende abarcar-, contempla, en l&iacute;neas generales, los mismos presupuestos que exig&iacute;a la doctrina cl&aacute;sica para la configuraci&oacute;n del instituto y, adem&aacute;s, regula sus efectos. La norma mencionada se&ntilde;ala la necesidad de una relaci&oacute;n afectiva y enuncia los rasgos que distinguen a la uni&oacute;n convivencial, y que cobran singular trascendencia en orden al reconocimiento de los efectos jur&iacute;dicos que el legislador le otorga a dicha uni&oacute;n, a la par que constituyen el par&aacute;metro para diferenciarlas del matrimonio y de una mera relaci&oacute;n circunstancial. Quedan afuera todos aquellos supuestos en que la relaci&oacute;n entre dos personas, aunque convivan, resulta ajena a la vinculaci&oacute;n afectiva y a los rasgos de permanencia y estabilidad.</p>
 <h4>Uniones convivenciales </h4>
 <p>Se&ntilde;ala la doctrina que "la comunidad de vida es un componente objetivo que le da contenido a la uni&oacute;n, a la vez que permite distinguirla de otros tipos de relaciones no matrimoniales, tales como el noviazgo, la mera amistad o la pareja ocasional, e involucra la existencia en cada conviviente de una voluntad continua y remozada en el tiempo de formar una pareja para compartir un proyecto de vida. En este orden se requiere tanto la convivencia como la comunidad de vida, pues ella confiere estabilidad a la uni&oacute;n y se proyecta en la posesi&oacute;n de estado".</p>
		</div>		
	 </div>				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">

<p>&nbsp;<br><b>Texto completo de la sentencia</b></p>
	
<p>En la Ciudad de San Rafael, Provincia de Mendoza, a los veinticuatro d&iacute;as del mes de agosto de dos mil dieciocho, se re&uacute;ne la Excma. C&aacute;mara Primera de Apelaciones en lo Civil, Comercial, Minas, de Paz, Tributario y Familia de la Segunda Circunscripci&oacute;n Judicial, compuesta por los se&ntilde;ores Jueces doctores: SEBASTI&Aacute;N ARIEL MAR&Iacute;N y DAR&Iacute;O FERNANDO BERMEJO, en ausencia de la DRA. LILIANA GAITAN, por haberse acogido a los beneficios de la jubilaci&oacute;n, quienes trajeron a deliberaci&oacute;n para resolver en definitiva la presente causa n&deg; 29.729/1.023/16/2F, caratulada: "COUTO, N&Eacute;LIDA ALICIA P/ INFORMACI&Oacute;N SUMARIA", originaria del Segunda Juzgado de Familia de San Rafael de esta Segunda Circunscripci&oacute;n Judicial, venida a conocimiento del Tribunal en virtud del recurso de apelaci&oacute;n de fs. 83, contra la resoluci&oacute;n de fs. 80/82.</p>
<p>Llegados los autos a esta Instancia, a fs. 88 el Tribunal ordena fundar recurso al apelante, lo que es cumplido a fs. 89/91. A fs. 92, se ordena correr traslado a la ANSES y correr vista al Fiscal de C&aacute;maras, contestando este &uacute;ltimo a fs. 92 vta. Con lo cual queda la causa en estado de fallo, practic&aacute;ndose a fs. 94, el correspondiente sorteo de votaci&oacute;n; cuyo resultado es el siguiente, doctores: Dar&iacute;o Fernando Bermejo y Sebasti&aacute;n Ariel Mar&iacute;n.</p>
<p>De conformidad con lo que establece el art. 141 del C&oacute;digo Procesal Civil, Comercial y Tributario se plantean las siguientes cuestiones a resolver:</p>
<p>1ra.: &iquest;Es justa la sentencia?</p>
<p>2da.: Costas y honorarios.</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N EL DR. BERMEJO, DIJO:</p>
<p>I. Antecedentes</p>
<p>La sentencia apelada rechaz&oacute; la informaci&oacute;n sumaria promovida por la actora a fs. 8/9 vta., en la que pretend&iacute;a la declaraci&oacute;n judicial de convivencia ininterrumpida, por el plazo de diez a&ntilde;os, con el Sr. Ra&uacute;l Egea.</p>
<p>Como sustento de su decisi&oacute;n, la Iudex a quo razon&oacute; de la siguiente manera:</p>
<p>a) Al analizar el informe ambiental de fs. 18, tuvo en cuenta que algunas personas refirieron que "el se&ntilde;or que era abogado no convivi&oacute; con Alicia".</p>
<p>b) Luego evalu&oacute; la encuesta ambiental en el domicilio de Av. Libertador 758 (agregado a fs. 23), del que surge que el hijo de Egea conoce a la actora como amiga de su padre, pero que nunca convivi&oacute; con &eacute;l en aparente matrimonio, en ese domicilio, agregando que si bien compart&iacute;an salidas juntos y eran amigos, a las 22 o 23 horas, le llamaba un taxi para que la llevara a su domicilio.</p>
<p>c) Despu&eacute;s de considerar las testimoniales de los amigos de Couto (fs. 33/36), advirti&oacute; que hab&iacute;a contradicciones con las propias declaraciones de la actora, ya que dijo que convivi&oacute; ininterrumpidamente desde el a&ntilde;o 2006 y hasta fecha 4/03/16, pero del informe vecinal de fs. 18 surge que los vecinos de la actora no reconocen la convivencia en la vivienda de ella. Agreg&oacute; que ninguno de los tres testigos ubica el inicio de la convivencia en fecha alguna, s&oacute;lo hablan de, que al visitar a Egea, all&iacute; se encontraba la actora y que lo visitaba cuando estuvo arrestado. A su vez, no pueden impugnarse las manifestaciones del hijo de Egea por mala o nula relaci&oacute;n con la actora, ya que los testigos dijeron que exist&iacute;a buena relaci&oacute;n entre ellos.</p>
<p>d) Evalu&oacute;, adem&aacute;s, que los informes de fs. 43/63, son de fecha 2012 en adelante, y no comprueban los cinco a&ntilde;os de convivencia requeridos.</p>
<p>e) Entendi&oacute; contradictoria la certificaci&oacute;n de fs. 5, que da cuenta de que para 2012 la pareja ya llevaba 10 a&ntilde;os de convivencia, lo que ubicar&iacute;a la fecha de inicio en el a&ntilde;o 2002. Sin embargo, ello es falaz, pues en el a&ntilde;o 2010 la actora inici&oacute; el expediente N&deg; 1413/10, en el que solicit&oacute; y obtuvo la no liquidaci&oacute;n del que hab&iacute;a sido el hogar conyugal con su ex marido, siendo uno de los requisitos haber continuado viviendo en dicho hogar.</p>
<p>f) Se&ntilde;al&oacute; que, si la convivencia se inici&oacute; en 2006, como puede ser que le solicitara alimentos a su ex esposo en el a&ntilde;o 2006 (autos n&deg; 84.850).</p>
<p>g) Se pregunt&oacute; la juzgadora por qu&eacute; las certificaciones de fs. 2, 4 y 4 bis, se&ntilde;alan una fecha de inicio de la convivencia distinta a la alegada por la propia actora.</p>
<p>h) Concluy&oacute; que no existe ning&uacute;n elemento objetivo que permita acreditar la convivencia de la actora con Egea en el domicilio indicado y por el tiempo necesario. Consider&oacute; probada una relaci&oacute;n de amistad y de cuidados por parte de Couto hacia Egea, pero la convivencia es una relaci&oacute;n bastante distinta.</p>
<p>II.- Los agravios de la actora</p>
<p>1. Se queja en primer lugar, de que la A quo no haya tenido en cuenta que la convivencia se interrumpi&oacute; en el a&ntilde;o 2010, atento a que Egea fue privado de su libertad. Agrega que cuando solicit&oacute; la no liquidaci&oacute;n de la sociedad conyugal (autos N&deg; 1413/10/2F), lo hizo porque en ese momento no estaba conviviendo con el Sr. Egea por la raz&oacute;n referida.</p>
<p>Expresa que los alimentos provisorios los inici&oacute; en el a&ntilde;o 2004 (autos N&deg; 84.850), y en esa fecha todav&iacute;a no conoc&iacute;a al Sr. Egea.</p>
<p>Considera que la resoluci&oacute;n es arbitraria, porque el lapso de convivencia que hay que acreditar, a los fines de obtener el beneficio previsional, es de dos a cinco a&ntilde;os, y ello ha quedado perfectamente probado.</p>
<p>Aclara que comenz&oacute; a vivir con Egea a fin de noviembre de 2006, hasta que en el a&ntilde;o 2010 lo privaron de su libertad. En dicho momento solicit&oacute; que no se dividiera el inmueble en el que viv&iacute;a porque se daban las condiciones del art. 211 del C.C. Agrega que nunca vivi&oacute; con Egea en el domicilio de Calle Lencinas, sino que lo hizo en el de Av. El Libertador N&deg; 758. Expresa que en el informe del CAI de fs. 18, los vecinos del Barrio UNIMEV manifestaron ignorar su vida privada, y ello es porque nunca vivi&oacute; con Egea en ese lugar.</p>
<p>Expresa que nunca tuvo buena relaci&oacute;n con el hijo de Egea por lo que le hac&iacute;a, ya que tuvo innumerables causas penales y su padre afront&oacute; deudas que su hijo dej&oacute;. Entiende que sus dichos no pueden tomarse como veraces cuando se trata de un mentiroso patol&oacute;gico.</p>
<p>Se queja de que la Juzgadora no haya tenido en cuenta el testimonio del resto de los testigos que confirmaron que la actora convivi&oacute; con Egea en el domicilio de Av. El Libertador, y que los hijos no estaban en la casa.</p>
<p>Refiere que el propio Egea present&oacute; notas en la penitenciar&iacute;a autorizando las visitas de la actora, manifestando que era su concubina (fs. 63), lo que fue ignorado por la jueza.</p>
<p>En relaci&oacute;n a las constancias del certificado de convivencia de fs. 5, se&ntilde;ala que en el mismo se dice que llevan seis a&ntilde;os de convivencia, y fue expedido en el a&ntilde;o 2012. No hay discrepancia en la prueba de fs. 4 bis y 5, sino un error de la jueza en la lectura de las fechas y las pruebas. Cita jurisprudencia de la Suprema Corte.</p>
<p>III.- El tratamiento del recurso</p>
<p>1. La pretensi&oacute;n esgrimida por la actora en la presente causa persigue la declaraci&oacute;n judicial de convivencia ininterrumpida por el lapso aproximado de diez a&ntilde;os.</p>
<p>2. La doctrina se ha ocupado del tema desde anta&ntilde;o, refiriendo inicialmente al t&eacute;rmino concubinato y, m&aacute;s modernamente -y con regulaci&oacute;n expresa en el C&oacute;digo Civil y Comercial de la Naci&oacute;n-, al de uni&oacute;n convivencial. Desde la doctrina cl&aacute;sica se ha expresado que la pareja que tiene posesi&oacute;n de estado matrimonial y carece de v&iacute;nculo jur&iacute;dico entre s&iacute;, viv&iacute;a en concubinato. El concubinato era considerado un matrimonio aparente, y a su alrededor se constituye el grupo familiar. Tambi&eacute;n se ha caracterizado al concubinato como la uni&oacute;n permanente de un hombre y una mujer que, sin estar unidos en matrimonio, mantienen una comunidad de habitaci&oacute;n y de vida similar a la que existe entre c&oacute;nyuges. En "s&iacute; mismo y en sus habituales exteriorizaciones est&aacute;ticas y din&aacute;micas se desenvuelve como un matrimonio normal y asume identidad externa con las mentadas y habituales exteriorizaciones de un matrimonio, por lo cual se opta por considerar que exhibe y corporiza un estado aparente de derecho..." (conf. "Tratado de Derecho de Familia", T. II, ed. Rubinzal-Culzoni, 2014, p. 40/41).</p>
<p>El art&iacute;culo 509 del CCCN, aunque cambi&oacute; el t&eacute;rmino concubinato por el de uni&oacute;n convivencial -por considerar al primero peyorativo y advertir que el segundo resulta m&aacute;s apropiado a la realidad de la situaci&oacute;n que pretende abarcar-, contempla, en l&iacute;neas generales, los mismos presupuestos que exig&iacute;a la doctrina cl&aacute;sica para la configuraci&oacute;n del instituto y, adem&aacute;s, regula sus efectos. La norma mencionada se&ntilde;ala la necesidad de una relaci&oacute;n afectiva y enuncia los rasgos que distinguen a la uni&oacute;n convivencial, y que cobran singular trascendencia en orden al reconocimiento de los efectos jur&iacute;dicos que el legislador le otorga a dicha uni&oacute;n, a la par que constituyen el par&aacute;metro para diferenciarlas del matrimonio y de una mera relaci&oacute;n circunstancial. Quedan afuera todos aquellos supuestos en que la relaci&oacute;n entre dos personas, aunque convivan, resulta ajena a la vinculaci&oacute;n afectiva y a los rasgos de permanencia y estabilidad. "No cabe duda de que la uni&oacute;n convivencial enlaza una comunidad de vida, tanto que la regla de convivencia y del "proyecto com&uacute;n" -de dos- deviene exigible (art. 509), y esto alude a personas que no est&aacute;n meramente unidas en el afecto o amistad, sino que constituyen una pareja en la vida ... refiriendo de modo terminante la necesidad de la convivencia para tener por configurada la uni&oacute;n" (conf. obra citada, p. 42/43).</p>
<p>Los requisitos por antonomasia contenidos en el art. 509 CCCN, son la convivencia y el proyecto de vida en com&uacute;n. El ser protagonistas de un plan proyecto com&uacute;n viabiliza que los convivientes compartan la vida, diferenciando la uni&oacute;n convivencial de una mera relaci&oacute;n casual, coyuntural, circunstancial, pasajera o provisional; no se trata s&oacute;lo de vivir juntos bajo un mismo techo, sino que implica hacer una vida en com&uacute;n con el otro, compartiendo el mismo ideal de existencia.</p>
<p>3. En la especie, la actora critica la decisi&oacute;n de la jueza de denegar la procedencia de la demanda, argumentando que se ha realizado una incorrecta valoraci&oacute;n de las pruebas rendidas. Impugna las conclusiones de la Juzgadora respecto de las contradicciones en la duraci&oacute;n de la convivencia; en particular, justifica las supuestas inconsistencias con los expedientes iniciados con la finalidad de obtener alimentos de su ex esposo y con la intenci&oacute;n de que no se liquide el inmueble que fuera asiento de la sociedad conyugal. Asimismo, explica la coherencia de las fechas por ella misma se&ntilde;aladas, impugna la declaraci&oacute;n de Mariano Egea, relativiza las declaraciones de los vecinos del Barrio UNIMEV y expresa que no se ha valorado correctamente la prueba testimonial.</p>
<p>4. La primera queja de la apelante radica en torno al an&aacute;lisis que la juzgadora realiza del expediente N&deg; 1314/10/2F, iniciado por la actora con el objeto de oponerse a la partici&oacute;n del inmueble que era asiento de la sociedad conyugal, ubicado en calle Carlos Washington Lencinas N&deg; 1495. De las constancias del expediente se advierte que el mismo se inici&oacute; en fecha 16/09/10. Si bien no existen elementos que indiquen la fecha de detenci&oacute;n de Egea, la propia actora denunci&oacute; que fue a fines de 2.010 por lo que, en principio, le asistir&iacute;a raz&oacute;n respecto a que en ese momento la presunta convivencia se habr&iacute;a visto interrumpida por razones ajenas a la voluntad de las partes. Sin embargo, el expediente continu&oacute; tramitando durante los a&ntilde;os siguientes, obteniendo resoluci&oacute;n definitiva a mediados de 2.015. En este orden de ideas, se advierte que la actora solicit&oacute; la sustanciaci&oacute;n de pruebas en fecha 15/11/2.011 (fs. 20), cuando supuestamente y seg&uacute;n su escrito de demanda ya llevaba cuatro meses de convivencia con Egea. Asimismo, en fecha 28/11/2.012, solicit&oacute; el emplazamiento de la demandada para que rindiera la prueba pendiente (fs. 34); en abril de 2.013 requiri&oacute; la caducidad de las pruebas pendientes de producci&oacute;n (fs. 59 y vta.); y en octubre y noviembre de 2.013 y en abril de 2.015, pidi&oacute; que se llamaran los autos para resolver. En ning&uacute;n momento introdujo como hecho nuevo o denunci&oacute; en el expediente la supuesta convivencia con el Sr. Egea, siendo que el principio de buena fe procesal la obligaba a poner en conocimiento de la contraria y del tribunal que ya no viv&iacute;a en el inmueble cuya indivisi&oacute;n solicitaba.</p>
<p>Por el contrario, resulta lapidario para la apelante, el informe de situaci&oacute;n realizado por el &aacute;rea de trabajo social del C.A.I., el 26 de noviembre de 2.014 (fs. 76), el que da cuenta de que "En entrevista con la Sra. N&eacute;lida Alicia Couto de 68 a&ntilde;os de edad, argentina, divorciada, vive sola en su domicilio de calle Carlos W. Lencinas 1495 del Barrio Unimev, manifiesta que se ha divorciado del sr. Rojas y que actualmente vive sola. Por unos meses atr&aacute;s convivi&oacute; con una de sus hijas y nietos, pero ellos fijaron domicilio en Mendoza Capital. De momento vive sola no tiene pareja. Frecuenta amigas, sus hijas, nietos y primas que van a la casa de visita..." (el subrayado y resaltado no constan en el original).</p>
<p>5. Similares consideraciones se aplican a la segunda queja, en relaci&oacute;n a la conclusi&oacute;n que la Jueza a quo extrajo del expediente iniciado por la actora con la finalidad de obtener alimentos provisorios. La apelante expresa que inici&oacute; el reclamo por alimentos provisorios en el a&ntilde;o 2004 (autos N&deg; 84.850), siendo que en esa fecha todav&iacute;a no conoc&iacute;a al Sr. Egea, con quien admite haber iniciado la convivencia en noviembre del a&ntilde;o 2.006. De las constancias del expediente N&deg; 84.850, caratulado: "COUTO, ALICIA N&Eacute;LIDA C/ JULIO ERNESTO ROJAS P/ ALIMENTOS PROVISORIOS", -que tengo a la vista-, se extrae que la demanda de alimentos provisorios se inici&oacute; en fecha 31/05/2.004, un a&ntilde;o y medio antes del momento en que la actora aleg&oacute; el inicio de la relaci&oacute;n de convivencia con Egea. Sin embargo, el expediente continu&oacute; tramitando durante los a&ntilde;os 2.005 y 2.006, solicitando la actora el llamamiento de autos para sentencia en fecha 6/11/2006, cuando, seg&uacute;n sus propios dichos, ya se encontraba conviviendo con Egea. Tampoco en este caso puso en conocimiento de la contraria o del tribunal su nueva situaci&oacute;n personal, ni solicit&oacute; el sobreseimiento de la causa ante una nueva situaci&oacute;n de hecho que hac&iacute;a improponible su pedido.</p>
<p>6. Estas circunstancias se integran con el resto de las pruebas rendidas. En este sentido, los informes del C.A.I. realizados en la presente causa e impugnados por la apelante en sus agravios, convalidan la inexistencia de convivencia. Tal como correctamente lo valor&oacute; la Jueza de primera instancia, la constataci&oacute;n de fs. 18, realizada en el domicilio de calle Carlos W. Lencinas 1485 del Barrio Unimev, indica que los vecinos conocen a la actora pero en general ignoran su situaci&oacute;n sentimental. Si bien los vecinos identifican al Sr. Egea, todos desconocen la situaci&oacute;n de convivencia. Los que aportan m&aacute;s datos se&ntilde;alan que el abogado (Egea) "no convivi&oacute; con Alicia, que ven&iacute;a a la casa a cenar pero que sal&iacute;an, se ve&iacute;an salir pero que el se&ntilde;or no conviv&iacute;a en la casa de Alicia Couto ni atend&iacute;a la casa o jard&iacute;n o movimientos como que se hiciera cargo de los aspectos de mantenimiento de la vivienda de la vecina" (el subrayado no consta en el original).</p>
<p>La actora se agravia de la valoraci&oacute;n realizada respecto de dicho informe porque asegura que nunca convivi&oacute; con Egea en esa vivienda, sino en el domicilio de Av. El Libertador N&deg; 758, por tal raz&oacute;n los vecinos no conocen la convivencia.</p>
<p>La queja no puede prosperar. Ello por cuanto los vecinos no se&ntilde;alaron que la actora no viv&iacute;a en ese lugar o que la vivienda se encontraba deshabitada, sino que, por el contrario, ubicaron a la actora en el barrio y reconocieron que Egea la visitaba y sal&iacute;an juntos, aclarando expresamente que no viv&iacute;a en esa casa ni conviv&iacute;a con la actora.</p>
<p>6. Esto coincide no s&oacute;lo con la propia declaraci&oacute;n de la actora, ya referida -vertida en el informe de la Trabajadora Social del C.A.I., a fs. 76 de los autos N&deg; 1413/10/2F-, sino con la declaraci&oacute;n del hijo de Egea (Mariano) realizada por el &aacute;rea de Trabajo Social (fs. 23), quien detall&oacute; con certeza el tipo de relaci&oacute;n que un&iacute;a a su padre con la actora. As&iacute; dijo que la Sra. Couto y su padre eran amigos, "contando que la Sra. N&eacute;lida Alicia Couto nunca vivi&oacute; en ese domicilio de Av. El Libertador 758 en aparente matrimonio con su padre, es verdad que sal&iacute;an, se ve&iacute;an, que compart&iacute;an horas de amigos, salidas a comer, al cine, al m&eacute;dico, pero que &eacute;l siendo las 22 o 23 horas, le llamaba un taxi para llevarla a su domicilio de regreso".</p>
<p>La apelante critica esa declaraci&oacute;n por considerar que Mariano Egea nunca tuvo buena relaci&oacute;n con ella, que ten&iacute;a problemas profesionales y que es un mentiroso patol&oacute;gico. No existe en la causa ning&uacute;n elemento que permita inferir la verdad de dichas afirmaciones; por el contrario, dos de los tres testigos que declararon en la causa (Manuel A. Esquivel y &Aacute;ngel Rubio P&eacute;rez) afirmaron que la relaci&oacute;n entre Couto y los hijos de Egea era buena. S&oacute;lo Ana M. Morales, refiri&oacute; que la relaci&oacute;n era tensa.</p>
<p>Asimismo, a&uacute;n en el caso de ser ciertas, no invalidan un testimonio que coincide con el resto de las pruebas apuntadas. Es m&aacute;s, Mariano Egea introduce como dato relevante, que "la se&ntilde;ora tambi&eacute;n pas&oacute; per&iacute;odos sin ver a su padre porque se peleaban. Y que la misma apareci&oacute; este a&ntilde;o cuando a su padre le estaba yendo mal con su salud, y empeoraba ...". Esto es convalidado por la constancia del certificado m&eacute;dico emitido por la Dra. Viviana Sorasio a fs. 4, el que, aunque no constituye t&eacute;cnicamente un certificado, sino m&aacute;s una declaraci&oacute;n testimonial extrajudicial, expresa que Egea fue atendido por ella desde el a&ntilde;o 2011 y hasta su muerte en marzo de 2016, asisti&eacute;ndolo en su casa de calle Libertador por distintas enfermedades "y en los &uacute;ltimos meses concurr&iacute;a a mi consultorio siempre acompa&ntilde;ado tanto en su casa como al consultorio por su pareja la Sra. Alicia Couto". Esta declaraci&oacute;n si bien se presenta ambigua, analizada en el resto del contexto probatorio, pareciera dar a entender que, frente al pedido del certificado realizado por Couto en fecha 1/04/16, la m&eacute;dica se cuid&oacute; de aclarar que el acompa&ntilde;amiento de la actora fue s&oacute;lo "en los &uacute;ltimos meses".</p>
<p>7. Se queja la apelante de que la Juzgadora no hayan tenido en cuenta los testimonios que confirmaron que la actora convivi&oacute; con Egea en el domicilio de Av. El Libertador, y que los hijos no estaban en la casa. Sobre este punto, la Jueza de primera instancia advirti&oacute; que hab&iacute;a contradicciones con el informe vecinal de fs. 18 y que ninguno de los tres testigos ubica el inicio de la convivencia en fecha alguna, s&oacute;lo hablan de que, al visitar a Egea, all&iacute; se encontraba la actora y que lo visitaba cuando estuvo arrestado. Este &uacute;ltimo argumento no ha sido rebatido por la apelante. Independientemente de ello, coincido con el criterio de la Juzgadora. Es que no existe discusi&oacute;n acerca de que Couto y Egea tuvieron en determinados momentos una relaci&oacute;n afectiva muy cercana, sino que dicha relaci&oacute;n no alcanz&oacute; a tener las notas estabilidad, cohabitaci&oacute;n y proyecto de vida en com&uacute;n que requiere la configuraci&oacute;n de la uni&oacute;n convivencial. Los testigos Esquivel (fs. 33) y Rubio P&eacute;rez (fs. 34) presumen la convivencia porque ve&iacute;an que la Sra. Couto estaba con Egea en la casa, cuando lo iban a visitar. Indican que Couto atend&iacute;a a Egea, hac&iacute;a los quehaceres de la casa y tra&iacute;a caf&eacute;. Dichas declaraciones no son incompatibles con el resto de las pruebas analizadas, en el sentido de que hab&iacute;a una relaci&oacute;n de noviazgo, en donde, en algunos per&iacute;odos compartieron muchos momentos juntos, pero cada uno viv&iacute;a en su casa. Por otra parte, las manifestaciones bajo examen, no especifican fechas, y parecieran ubicarse temporalmente en dos momentos concretos: a) en la etapa de detenci&oacute;n y posterior prisi&oacute;n domiciliaria, y b) en la &eacute;poca previa al fallecimiento de Egea. Esto coincide con el resto de las constancias probatorias ya que tanto Sorasio como Mariano Egea admiten que, en los &uacute;ltimos meses de la vida de Egea, la actora estuvo acompa&ntilde;&aacute;ndolo.</p>
<p>Se&ntilde;ala la doctrina que "la comunidad de vida es un componente objetivo que le da contenido a la uni&oacute;n, a la vez que permite distinguirla de otros tipos de relaciones no matrimoniales, tales como el noviazgo, la mera amistad o la pareja ocasional, e involucra la existencia en cada conviviente de una voluntad continua y remozada en el tiempo de formar una pareja para compartir un proyecto de vida. En este orden se requiere tanto la convivencia como la comunidad de vida, pues ella confiere estabilidad a la uni&oacute;n y se proyecta en la posesi&oacute;n de estado" (conf. obra citada, p. 50/51).</p>
<p>8. Asimismo, de las pruebas rendidas a fs. 5 (Declaraci&oacute;n Jurada ante el Registro Civil), 6 (incorporaci&oacute;n como afiliada indirecta en OSEP), 7 (resumen de datos registrados en ANSES), 45/58 (Tickets de farmacia), 59 (autorizaci&oacute;n para realizar tr&aacute;mites ante la Caja Forense), 60 (Inclusi&oacute;n de Couto como afiliada a la Caja Forense), 61 (nota de Egea al Registro Civil), 62 (nota a la penitenciar&iacute;a para tramitar certificado de convivencia) y 63 (acta ante la penitenciar&iacute;a declarando la situaci&oacute;n de convivencia), se advierte una fuerte actividad tanto del Sr. Egea como de Couto, tendiente a dejar constancia, ante distintos organismos p&uacute;blicos y privados, de la situaci&oacute;n de convivencia y a obtener certificaciones en tal sentido. Sin embargo, todo ese esfuerzo probatorio se realiz&oacute; en un acotado lapso: entre los meses de enero y junio del a&ntilde;o 2012, cuando Egea acaba de salir de prisi&oacute;n. El resto de las constancias probatorias se ubican en el a&ntilde;o 2016, despu&eacute;s de la muerte de Egea, no existiendo elementos que demuestren otros per&iacute;odos temporales. Por el contrario, tal como ya lo analic&eacute;, resulta lapidaria la declaraci&oacute;n de la propia actora en fecha 26/11/2014, en la que dijo que "De momento vive sola no tiene pareja".</p>
<p>La &uacute;nica prueba que abona la postura de la actora es el testimonio de Ana M&oacute;nica Morales (fs. 36). Sin embargo, dicha declaraci&oacute;n tampoco da precisiones de fechas y ubica la supuesta convivencia en el per&iacute;odo posterior a la salida de prisi&oacute;n de Egea. Por lo dem&aacute;s, resulta contradictoria con el resto de las pruebas referidas. </p>
<p>9. Por &uacute;ltimo, la apelante considera que la resoluci&oacute;n es arbitraria porque el lapso de convivencia que hay que acreditar, a los fines de obtener el beneficio previsional, es de dos a cinco a&ntilde;os, y ello ha quedado perfectamente probado. Todo el an&aacute;lisis probatorio integral realizado hasta el momento, me lleva a rechazar los agravios de la apelante. M&aacute;s all&aacute; de la clara intenci&oacute;n de la actora de pre constituir pruebas tendientes a demostrar su uni&oacute;n convivencial, a los fines de obtener un beneficio previsional, lo cierto que es que un detallado estudio de las probanzas rendidas me convence de que nunca existi&oacute; tal relaci&oacute;n entre Egea y Couto. Ha quedado demostrado en la causa que existi&oacute; una relaci&oacute;n muy cercana de noviazgo o amistad, pero que dicha situaci&oacute;n fue espor&aacute;dica, manifest&aacute;ndose principalmente en la primera mitad del a&ntilde;o 2012 y en los &uacute;ltimos meses de vida de Egea; esto &uacute;ltimo presumiblemente con la finalidad de acceder al beneficio previsional tan ansiado por la actora.</p>
<p>Es importante recordar que, entre sus caracteres relevantes de la uni&oacute;n convivencial, se mencionan la publicidad y la notoriedad. El primero consiste en que la uni&oacute;n debe exteriorizarse al conocimiento de toda la comunidad. La ausencia de publicidad de la relaci&oacute;n afectiva contrar&iacute;a a su simbolizaci&oacute;n como uni&oacute;n convivencial, y su exigencia se vincula al resabio de la noci&oacute;n tradicional de apariencia de estado matrimonial; es decir que en la mirada de los terceros se presente como un v&iacute;nculo conocido, no ocultado ni encubierto o reservado. La notoriedad se liga a la circunstancia de resultar evidente e innegable la existencia de la relaci&oacute;n afectiva, desde la reflexi&oacute;n de las personas que se vinculan socialmente con los convivientes. La uni&oacute;n convivencial debe tener, adem&aacute;s, las notas de "estabilidad" -relativa a que debe ser duradera, perdurable en el tiempo-, y "permanencia" -referida al lapso m&iacute;nimo de duraci&oacute;n que debe tener- (conf. obra citada, p. 55/58).</p>
<p>10. Ninguno de los requisitos de la uni&oacute;n convivencial ha sido acreditado por la actora, por lo que el recurso debe ser desestimado.</p>
<p>IV. Conclusi&oacute;n</p>
<p>Por todo lo expuesto, considero que el recurso debe ser rechazado y, consecuentemente, se confirma la sentencia de primera instancia.</p>
<p>As&iacute; lo voto. </p>
<p>SOBRE LA MISMA CUESTI&Oacute;N EL DR. MAR&Iacute;N DIJO:</p>
<p>Que adhiere por sus fundamentos, al voto precedente.</p>
<p>SOBRE LA SEGUNDA CUESTI&Oacute;N EL DR. BERMEJO DIJO:</p>
<p>I. Costas</p>
<p>En funci&oacute;n de lo dispuesto por el art. 36 del C.P.C.C.T, corresponde imponer las costas a la parte actora apelante por cuanto se rechaza su recurso.</p>
<p>II. Honorarios</p>
<p>La regulaci&oacute;n de honorarios se realiza a tenor de lo normado por el art. 10 de la Ley de Aranceles (3641), tomando como base la regulaci&oacute;n de primera instancia.</p>
<p>As&iacute; lo voto.</p>
<p>SOBRE LA MISMA CUESTI&Oacute;N EL DR. MAR&Iacute;N DIJO:</p>
<p>Que adhiere por sus fundamentos, al voto precedente.</p>
<p>Con lo que se dio por terminado el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA N&deg;.</p>
<p>Y VISTOS:</p>
<p>Por lo que resulta del acuerdo precedentemente celebrado, se</p>
<p>RESUELVE:</p>
<p>1. CONFIRMAR la sentencia de fojas ochenta barra ochenta y dos (80/82), de autos.</p>
<p>2. IMPONER las costas a la parte actora-apelante.</p>
<p>3. REGULAR los honorarios profesionales devengados en esta instancia, a la Dra. Andrea E. CAMARGO, en la suma de PESOS DOS MIL OCHOCIENTOS ($ 2.800).</p>
<p>NOTIF&Iacute;QUESE por c&eacute;dula de oficio a la actora y a ANSES y, oportunamente, bajen.</p>
<p>De conformidad con lo dispuesto por el art. 141, inc. I, segundo p&aacute;rrafo, del C.P.C.C.T., Ley 9001, se hace constar que no firma la presente resoluci&oacute;n la Dra. Liliana Gaitan, por haberse acogido al beneficio jubilatorio.-</p>
<p>Dr. Sebasti&aacute;n Mar&iacute;n - Dr. Dario F. Bermejo.</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>


</body>
</html>
