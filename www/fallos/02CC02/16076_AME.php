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
<title>A. M. E. </title>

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
	<div class="expediente">A., M. E. vs. F., M. C. s. Cuidado personal</div>
	<div class="fecha">27/11/2018</div>
	<div class="tribunal">Segunda C&aacute;mara en lo Civil, San Rafael , Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1793/19</span></p>	
			<div class="sumarios">
				<h4>Cuidado personal - Cuidado personal compartido - Modalidad alternada</h4>
<p>Se confirma la sentencia que otorg&oacute; el cuidado personal compartido de las ni&ntilde;as a ambos progenitores, con la modalidad alternada, y estableci&oacute; que las hijas de las partes deb&iacute;an permanecer una semana con cada uno de sus padres y cumplir &eacute;stos con todas las obligaciones que emergen de la responsabilidad parental. Ello, por cuanto se encuentra acreditada la constante situaci&oacute;n de cambio de residencia de las menores ante la imposibilidad de los adultos de lograr un acuerdo al respecto; a lo que se suma que tanto la asistente social que realiz&oacute; los informes socio ambientales como la psic&oacute;loga que entrevist&oacute; a todos los miembros del grupo familiar, no han establecido que la adopci&oacute;n de tal modalidad sea perjudicial; y que una de las ni&ntilde;as ha manifestado que desea vivir un tiempo con cada uno de sus progenitores, mientras que la otra, dada su menor edad no se ha manifestado al respecto, pero s&iacute; ha tenido oportunidad de vivenciarla sin que se hayan invocado inconvenientes. Por &uacute;ltimo, si bien los arts. 651 y 656, C&oacute;digo Civil y Comercial, establecen que el juez debe priorizar la modalidad compartida indistinta, lo cierto es que tambi&eacute;n puede apartarse de esta prioridad por razones fundadas, cuando resulte m&aacute;s beneficioso el cuidado unipersonal o el cuidado compartido con la modalidad alternada valorando las situaciones personales del ni&ntilde;o y de sus padres.</p>
<h4>Cuidado personal - Modalidad alternada</h4>
<p>Cuando los progenitores no conviven, el cuidado personal del hijo puede ser asumido por un progenitor o por ambos (art. 649, C&oacute;digo Civil y Comercial); el cuidado compartido puede asumir dos modalidades: alternado, cuando el hijo pasa per&iacute;odos de tiempo con cada uno de los progenitores, seg&uacute;n la organizaci&oacute;n y posibilidades de la familia, e indistinto, cuando el hijo reside de manera principal en el domicilio de uno de los progenitores, pero ambos comparten las decisiones y se distribuyen de modo equitativo las labores atinentes a su cuidado (art. 650); como regla el juez debe otorgar, como primera alternativa, el cuidado compartido con la modalidad indistinta, excepto que no sea posible o resulte perjudicial para el hijo (art. 651). En este sentido, la legislaci&oacute;n privilegia el sistema de cuidado compartido indistinto -en relaci&oacute;n al alternado- por considerar que es el que respeta mejor el derecho constitucional del hijo a mantener relaciones personales y contacto directo con ambos padres de modo regular. </p>
			</div>				
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
	<p>&nbsp;<br><b>Fallo</b></p>
	<p>En la ciudad de San Rafael, Provincia de Mendoza, a los 27 d&iacute;as del mes de noviembre de dos mil dieciocho, se re&uacute;ne la Excma. C&aacute;mara Segunda de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario, compuesta por los se&ntilde;ores Jueces doctores: DANTE ANIBAL GIMENEZ, ESTEBAN VASQUEZ SOAJE y ANA PAULA RIGO, quienes trajeron para resolver en definitiva la presente causa N&ordm; 16.076/706/16/1F, caratulada: "A. M. E. C/ F. M. C. P/ CUIDADO PERSONAL", originaria del Primer Juzgado de Familia de esta Segunda Circunscripci&oacute;n Judicial, venida a conocimiento del Tribunal en virtud del recurso de apelaci&oacute;n interpuesto a fs. 115, contra la sentencia de fs. 113/114.</p>
<p>Llegados los autos a esta C&aacute;mara, a fs. 122 se orden&oacute; expresar agravios a la apelante, quien lo hizo a fs. 125/131. A fs. 132 vta. se orden&oacute; correr traslado al actor apelado que contest&oacute; a fs. 133/136. A fs. 142 vta. se orden&oacute; correr vista de lo actuado a la Sra. Asesora de Menores que contest&oacute; fuera de t&eacute;rmino, seg&uacute;n surge de fs. 144. A fs. 146 vta. se llam&oacute; autos para resolver, llamamiento que fue dejado sin efecto por auto de fs. 148 en el cual se dispuso practicar amplia encuesta ambiental con indagaci&oacute;n vecinal en los domicilios de los Sres. A. y F. Agregados los informes (fs. 150/151 y fs. 158/159) se llam&oacute; nuevamente autos para resolver y a fs. 171 se realiz&oacute; el sorteo correspondiente, cuyo resultado es el siguiente: Dres. Ana Paula Rigo, Dante An&iacute;bal Gim&eacute;nez y Esteban V&aacute;squez Soaje.</p>
<p>De conformidad con lo que establece el art.141 del C&oacute;digo Procesal Civil, se plantean las siguientes cuestiones a resolver:</p>
<p>1ra.: &iquest;Es justa la sentencia?</p>
<p>2da.: Costas y honorarios.</p>
<p>SOBRE LA PRIMERA CUESTION LA DRA. RIGO DIJO:</p>
<p>1. Los antecedentes y el recurso:</p>
<p>Llegan los autos al Tribunal a fin de resolver el recurso de apelaci&oacute;n interpuesto por la Sra. M. C. F., en contra del resolutivo de fs. 113/114 que otorga el cuidado personal compartido de las ni&ntilde;as I. F. A. F. y G. A. A. F. a ambos progenitores, con la modalidad alternada, debiendo permanecer las ni&ntilde;as una semana con cada uno de los progenitores y cumplir &eacute;stos con todas las obligaciones que emergen de la responsabilidad parental.</p>
<p>Al expresar agravios en esta sede sostiene la recurrente que la a quo, a modo de cr&iacute;tica hacia su persona, expresa que no ha indicado cual ser&iacute;a el domicilio principal de las ni&ntilde;as, siendo que es conocido y resulta del expediente N&ordm; 409/16 caratulado "A. c/ F. p/ R&eacute;gimen de Comunicaci&oacute;n" que su domicilio real es en calle Arnaldo Sim&oacute;n N&ordm; 1566 B&ordm; Los Palmares de esta ciudad.</p>
<p>En segundo lugar se agravia de que la juez no haya puesto a despacho al momento de resolver los autos mencionados, que hab&iacute;an sido admitidos como prueba. Que de este modo no tuvo en cuenta lo que hab&iacute;a resuelto meses antes en el r&eacute;gimen de comunicaci&oacute;n provisorio, decisi&oacute;n que las partes hab&iacute;an consentido y estaban cumpliendo, con la adaptaci&oacute;n que ello lleva. Dice que el actor inicia demanda de "r&eacute;gimen de visitas provisorio" donde propone ver las ni&ntilde;as dos d&iacute;as por semana y fin de semana por medio, y luego de un mes de ello inicia nueva demanda por "cuidado parental compartido alternado" donde solicita que las ni&ntilde;as permanezcan una semana con cada uno de los progenitores. Que es evidente que el actor en alguna de las dos demandas miente, pero que m&aacute;s all&aacute; de eso, la a quo en el mes de septiembre de 2016 resolvi&oacute; un r&eacute;gimen provisorio que las partes aceptaron y que se est&aacute; cumpliendo en la actualidad. Refiere que la juez se basa en el testimonio de la Sra. Natalia Oviedo, cuando para la &eacute;poca de la declaraci&oacute;n (mayo de 2017) las ni&ntilde;as resid&iacute;an en su domicilio, con el r&eacute;gimen comunicacional ordenado por la a quo. Agregan que &eacute;sta es la situaci&oacute;n de hecho que viven las ni&ntilde;as desde septiembre de 2.016 y que se deber&aacute; tener en cuenta a fin de mantener el estatus quo que no debe ser modificado.</p>
<p>En tercer lugar se agravia de que la a quo se haya apartado de las reglas generales que establecen los arts. 651 y 656 del C.C.C.N., seg&uacute;n los cuales el juez debe otorgar como primera alternativa el cuidado compartido del hijo con la modalidad indistinta. Dice que la sentencia resulta arbitraria ya que debi&oacute; basarse en conductas concretas que puedan lesionar el bienestar de las ni&ntilde;as, que en el caso de autos no existe prueba suficiente que acredite estas conductas. Que s&oacute;lo ha tenido en cuenta lo manifestado por la ni&ntilde;a I., pero respecto a G., de tan s&oacute;lo tres a&ntilde;os, ha olvidado que el progenitor trabaja ocho horas diarias en horario de comercio a la ma&ntilde;ana y a la tarde y s&aacute;bados a la ma&ntilde;ana, debiendo delegar el cuidado de las ni&ntilde;as a sus familiares, que ocasionalmente viven en el mismo complejo habitacional. Pide que se considere lo dictaminado por la Asesora de Menores a fs. 80 y vta.</p>
<p>En cuarto lugar dice que la a quo ha fundado la sentencia en normas del C.C. derogado ya que incorpora y cita el art. 264 del C.C. que hace referencia a la patria potestad, lo que hace nula la sentencia porque no se ajusta a los arts. 88 y 90 del C.P.C. Agrega que el razonamiento de la juzgadora, realizando una cita legal en una norma derogada, evidentemente la ha llevado a un error en la sentencia que perjudica a su parte y que puede subsanarse si se declara la nulidad de la misma.</p>
<p>Finalmente, se agravia de la imposici&oacute;n de costas a su parte y dice que m&aacute;s all&aacute; del resultado del recurso y para el hipot&eacute;tico caso que se confirme la sentencia se tenga presente que la cuesti&oacute;n tra&iacute;da al proceso en definitiva est&aacute; destinada a salvaguardar el inter&eacute;s de las ni&ntilde;as.</p>
<p>El actor apelado contesta el recurso a fs. 133/136 y por las razones que expone, pide la confirmaci&oacute;n del fallo.</p>
<p>2. An&aacute;lisis de la cuesti&oacute;n:</p>
<p>a) Brevemente har&eacute; referencia al pedido de nulidad de la sentencia que ha sido invocado por la apelante en el cuarto agravio y que corresponde sea analizado en primer lugar, conforme lo dispone el art. 141 apartado II del C.P.C.C.yT..</p>
<p>El art. 133 inc. IV) del C&oacute;digo Procesal Civil dispone respecto del recurso de apelaci&oacute;n que el mismo "Comprende los agravios ocasionados, por defectos en el procedimiento, no convalidados, o en la sentencia". En tanto que el art. 137 en su parte pertinente reza: "La expresi&oacute;n de agravios deber&aacute; puntualizar, en forma precisa y concreta, las causales de nulidad, si las hubiere...". Por lo que el recurso de apelaci&oacute;n lleva &iacute;nsito el de nulidad o lo que se llama "nulidad &iacute;nsita en la apelaci&oacute;n". En forma concordante se regula en los arts. 133 apartado IV y 137 apartado III del C.C.C.y T. hoy vigente.</p>
<p>Se&ntilde;ala Podetti que el recurso de nulidad es una medida de car&aacute;cter excepcional que tiende a asegurar el derecho de los litigantes para ser juzgado con sujeci&oacute;n a las normas procesales correspondientes como garant&iacute;a esencial de la defensa de sus intereses, dentro de la estricta igualdad de tratamiento: y tiene como l&iacute;mite, la finalidad que determina su admisi&oacute;n y procedencia."</p>
<p>"Su objeto inmediato es rescindir, casar o anular una sentencia, por su forma o contenido o por los actos que la han precedido, pero su objeto mediato &uacute;til y que lo justifica es obtener que no se violen las garant&iacute;as de la defensa, que no produzcan resoluciones injustas (cfrme. "Tratado de los Recursos", Ed. Ediar, Bs. As., 1958, p. 243)."</p>
<p>En el caso, la recurrente ataca de nulidad la sentencia invocando que la a quo la ha fundado en normas del C.C. derogado, ya que incorpora y cita el art. 264 del C.C. que hace referencia a la patria potestad, lo que hace nula la sentencia porque no se ajusta a los arts. 88 y 90 del C.P.C.. Agrega que el razonamiento de la juzgadora, realizando una cita legal en una norma derogada, evidentemente la ha llevado a un error en la sentencia que perjudica a su parte y que puede subsanarse si se declara la nulidad de la misma.</p>
<p>En primer lugar, el pedido de nulidad resulta improcedente, ya que la sola menci&oacute;n a un art&iacute;culo del C.C. derogado no acarrea perjuicio ni violaci&oacute;n al derecho de la recurrente, que de hecho ha podido interponer recurso de apelaci&oacute;n pretendiendo que se modifique el decisorio con los argumentos expuestos en el escrito de expresi&oacute;n de agravios. Ello demuestra que la hoy apelante ha podido conocer los fundamentos de la juzgadora para resolver como lo hizo, donde adem&aacute;s cita las normas pertinentes previstas en el C.C.C.N. (arts. 649, 651, 653 entre otras).</p>
<p>En segundo lugar, este Tribunal ha manifestado que el criterio de admisi&oacute;n del recurso de nulidad debe ser restrictivo, limit&aacute;ndose su procedencia a los casos en los cuales no sea posible reparar el agravio mediante la apelaci&oacute;n y que carece de objeto declarar la nulidad de una resoluci&oacute;n, si el defecto procesal o agravio puede ser reparado por la apelaci&oacute;n. Ello, por cuanto el recurso de nulidad es un remedio excepcional y ha sido instituido para el caso que, existiendo una lesi&oacute;n como consecuencia de cualquier acto defectuoso de procedimiento o vicio proveniente de la resoluci&oacute;n, no pudiera subsanarse por otra v&iacute;a del recurso de apelaci&oacute;n (conf. Podetti, "Tratado de los Recursos", Edic. Ediar 1.958, fs. 242 y 248)". Siendo ello as&iacute;, el planteo de nulidad debe ser rechazado, pues la apelante ha tenido oportunidad de remontar los supuestos vicios mediante la formulaci&oacute;n del correspondiente agravio.</p>
<p>b) Entrando al an&aacute;lisis de los agravios adelantamos opini&oacute;n favorable a la confirmaci&oacute;n del fallo de origen.</p>
<p>El C&oacute;digo Civil y Comercial en el art. 640 inc. b) nos indica que el "cuidado personal del hijo por los progenitores" es una figura legal derivada de la responsabilidad parental. El texto elimina el vocablo "tenencia" y lo reemplaza por "cuidado personal" (ver art. 648). El cuidado personal del hijo, en la econom&iacute;a del C.C.C.N. significa - sin m&aacute;s ni menos que el o los progenitores tienen al hijo consigo; lo que importa decir que entra&ntilde;a la convivencia de uno (o unos) y otro. Es que la inmediatez f&iacute;sica entre padres e hijos resulta necesaria para que se pueda alcanzar la finalidad perseguida por esa figura jur&iacute;dica. Seg&uacute;n lo precept&uacute;a el art. 648 se denomina cuidado personal a los deberes y facultades de los progenitores referidos a la vida cotidiana del hijo. (ver Mauricio Luis Mizrahi en "Responsabilidad Parental", Ed. Astrea, p&aacute;g. 237 y sgtes.).</p>
<p>Cuando los progenitores no conviven, el cuidado personal del hijo puede ser asumido por un progenitor o por ambos (art. 649); el cuidado compartido puede asumir dos modalidades: alternado, cuando el hijo pasa per&iacute;odos de tiempo con cada uno de los progenitores, seg&uacute;n la organizaci&oacute;n y posibilidades de la familia, e indistinto, cuando el hijo reside de manera principal en el domicilio de uno de los progenitores, pero ambos comparten las decisiones y se distribuyen de modo equitativo las labores atinentes a su cuidado (art. 650); como regla el juez debe otorgar, como primera alternativa, el cuidado compartido con la modalidad indistinta, excepto que no sea posible o resulte perjudicial para el hijo (art. 651).</p>

<p>La legislaci&oacute;n privilegia el sistema de cuidado compartido indistinto -en relaci&oacute;n al alternado- por considerar que es el que respeta mejor el derecho constitucional del hijo a "mantener relaciones personales y contacto directo con ambos padres de modo regular". La excepci&oacute;n a la regla se dar&aacute; cuando no sea posible o resulte perjudicial para el hijo atribuir el cuidado personal compartido indistinto seg&uacute;n la norma del art. 651 C.C.C.: cuando el cuidado compartido en su modalidad indistinta pueda provocar perjuicios al hijo, o pueda no ser viable.</p>
<p>Intentando precisar conceptos se&ntilde;ala Mizrahi que el cuidado personal compartido alternado es el equivalente a lo que hoy se conoce tradicionalmente en nuestro medio como "tenencia compartida" y es m&aacute;s propiamente un cuidado alternado o alternativo de temporaneidad, como se ha dicho en la doctrina espa&ntilde;ola. Seg&uacute;n el autor, este se comprueba cuando hay alternancia en el alojamiento material del ni&ntilde;o, tomando a su cargo el progenitor no solo la atenci&oacute;n y cuidado del hijo en los d&iacute;as de descanso (ej: los fines de semana) sino tambi&eacute;n ocup&aacute;ndose de las necesidades diarias de &eacute;ste. No cabe duda de que los casos t&iacute;picos de esta clase de cuidado se presentan cuando los padres se atribuyen la custodia personal del hijo, por ejemplo, dividiendo por mitades cada semana, o si se asigna el total de esta (o un mes completo), alternativamente a cada uno. Se exige alguna equivalencia de tiempo, pues si claramente el hijo se halla el tiempo principal con un progenitor y, consecuentemente, un "tiempo secundario" con el otro, la figura no ser&iacute;a ya la indicada sino que ingresar&iacute;amos en otra que es la que el c&oacute;digo denomina "cuidado personal compartido indistinto". El tema de si se trata de un cuidado compartido alternado ten&iacute;a mucha importancia en el r&eacute;gimen del anterior C&oacute;digo Civil ya que, en caso negativo, la responsabilidad parental era ejercida s&oacute;lo por el progenitor que se consideraba que ten&iacute;a la "guarda del ni&ntilde;o" (art. 264, inc. 2&ordm; del precedente C.C.). En cambio, la cuesti&oacute;n pierde envergadura en el C.C.C. porque el principio, a&uacute;n en el caso de separaci&oacute;n de los padres, es el ejercicio conjunto de la referida responsabilidad parental (art. 641, inc. b).</p>
<p>En el cuidado compartido indistinto un padre transcurre con el hijo la mayor cantidad de tiempo, a la par de que es reducido el per&iacute;odo que pasa con el otro. El tema del tiempo es definitorio para la pertinente calificaci&oacute;n del cuidado personal indistinto como lo es tambi&eacute;n para cualquier otra modalidad de cuidado. Si la mayor cantidad del tiempo -digamos cinco d&iacute;as a la semana de los siete- el ni&ntilde;o est&aacute; con un determinado padre, es m&aacute;s que obvio que ser&aacute; este ascendiente, por una cuesti&oacute;n l&oacute;gica y f&aacute;ctica, el que tendr&aacute; mayor peso en lo relativo a los trabajos que demande el cuidado del hijo com&uacute;n. En suma, si "el hijo reside de manera principal en el domicilio de uno de los progenitores" (como dice el art. 650), &eacute;ste ejercer&aacute; el cuidado personal compartido principal o continuo; mientras que el otro padre tendr&aacute; respecto del hijo com&uacute;n un cuidado personal compartido secundario o discontinuo. Por supuesto, un requisito necesario ser&aacute; que ambos progenitores (al menos cuando el ni&ntilde;o se encuentra consigo) tengan a su cargo "las labores atinentes a su cuidado" (tal como lo expresa el art&iacute;culo citado) pues, de lo contrario, el cuidado personal ser&aacute; unilateral. Este &uacute;ltimo r&eacute;gimen ser&aacute; excepcional y aplicable solo en los casos en que, a pesar de existir un r&eacute;gimen de comunicaci&oacute;n paterno o materno filial, el hijo en los hechos no permanece con ese progenitor sino que est&aacute; con &eacute;l en momentos reducidos.</p>
<p>En el caso la juez a quo resolvi&oacute; otorgar el cuidado personal compartido de las ni&ntilde;as a ambos progenitores, debiendo permanecer una semana con cada uno en forma alternada. La prueba valorada por la juez fue la siguiente:</p>
<p>*El informe social de fs. 27 realizado el d&iacute;a 22/08/2016 en el domicilio de calle Bombal N&ordm; 333, donde se menciona que el grupo familiar conviviente comprende al Sr. M. E. A. y a las ni&ntilde;as I. Franchesca y G. Alegra, de cinco y dos a&ntilde;os de edad. Se se&ntilde;ala que las ni&ntilde;as permanecen all&iacute; habitualmente, alcanzando un promedio de entre doce y quince d&iacute;as alternados por mes, debido a ello el progenitor no realiza aportes alimentarios, asumiendo el sostenimiento mientras permanecen en su casa. Tambi&eacute;n se indica que el proceso posterior a la ruptura de la pareja ha transitado por diferentes etapas, algunas con posibilidades de respetar acuerdos verbales y otras de mayor dificultad. Respecto a la modalidad de contacto el Sr. A. presenta una visi&oacute;n cr&iacute;tica respecto al manejo materno debido a que esta adulta intenta manejar la situaci&oacute;n con criterios variables y no siempre claros. Sostiene all&iacute; que su intenci&oacute;n es continuar participando del cuidado compartido de las ni&ntilde;as bajo la modalidad alternada. Se destaca en el informe las &oacute;ptimas condiciones de habitabilidad del departamento donde viven, que se adapta a las ni&ntilde;as y resulta un lugar habitual para ellas. Tambi&eacute;n se pone de resalto que si bien el progenitor debe cumplir una jornada laboral con doble turno, para la atenci&oacute;n cotidiana de las ni&ntilde;as durante su permanencia en el domicilio paterno, cuenta con el apoyo de su red familiar extensa, entre los que menciona a los abuelos y una t&iacute;a que reside en el mismo edificio.</p>
<p>*Informe de la psic&oacute;loga del C.A.I., de fecha 15/12/2016, donde se efectuaron entrevistas a los progenitores y a I.</p>
<p>En relaci&oacute;n al progenitor indica la profesional que "Posee capacidad de empatizar con las necesidades de sus hijas, aunque puede presentar cierta rigidez en sus esquemas de pensamiento. Cuenta con la ayuda diaria de su padre y su t&iacute;a, quienes buscan y asisten a las ni&ntilde;as cuando &eacute;l se encuentra trabajando....Se observa una relaci&oacute;n de afecto para con sus hijas y un deseo de participar activamente en la crianza de las ni&ntilde;as. Respecto de la Sra. F. la describe positivamente en su rol de madre y refiere cambios en la conducta hacia &eacute;l que dificultan cierta estabilidad en la relaci&oacute;n. </p>
<p>Sobre la Sra. F. indica que "Posee capacidad para empatizar con las necesidades de sus hijas, aunque puede presentar rigidez en sus esquemas de pensamiento y dado su cuadro afectivo, no estar disponible emocionalmente para cumplir con las necesidades m&aacute;s complejas (afectivas y emocionales) de las ni&ntilde;as. Manifiesta distintos momentos en la relaci&oacute;n con el Sr. A. desde la separaci&oacute;n, se muestra ambivalente y contradictoria en relaci&oacute;n a las demandas que realiza, solicit&aacute;ndole mayor ayuda y permanencia de &eacute;l con las ni&ntilde;as, a la vez que reclama m&aacute;s tiempo para que sus hijas permanezcan con ella. Se observa una relaci&oacute;n de afecto para con sus hijas y un deseo de participar activamente en la crianza de las ni&ntilde;as. Refiere estar en tratamiento psicol&oacute;gico y psiqui&aacute;trico.</p>
<p>En cuanto a I., dice que la ni&ntilde;a refiere que vive "a veces con mi mam&aacute; y a veces con mi pap&aacute;", que puede dar caracter&iacute;sticas positivas de ambos progenitores y no hay &eacute;nfasis en cuestiones negativas de sus padres que pudieran estar afect&aacute;ndola. Manifiesta que quiere vivir con ambos: "a veces quiero vivir con mi pap&aacute; y a veces quiero vivir con mi mam&aacute;", que de sus dichos se infiere que la ni&ntilde;a mantiene una relaci&oacute;n de afecto con ambos progenitores y que no se observa una influencia significativa del pensamiento negativo de los adultos en su referencia hacia cada uno de sus progenitores.</p>
<p>En la conclusi&oacute;n la profesional manifiesta que ambos progenitores desean participar en la crianza de sus hijas de modo activo y que presentan cierta dificultad en responder a las necesidades m&aacute;s complejas de sus hijas. Sugiere tratamiento psicol&oacute;gico para los dos. Reitera que Iabella desea vivir con ambos padres.</p>
<p>*Testimonial de Natalia Carolina Oviedo de fs. 95 y vta., de fecha 30/05/2017. Declara all&iacute; que C. le ha contado que las ni&ntilde;as est&aacute;n una semana con M. y otra con ella, que lo sabe tambi&eacute;n porque las nenas lo han comentado.</p>
<p>La apelante ataca este testimonio, ya que dice que a la fecha de la declaraci&oacute;n (mayo de 2.017) las ni&ntilde;as se encontraban viviendo con ella, desde el mes de septiembre de 2.016. En relaci&oacute;n a la declaraci&oacute;n testimonial se observa que la Sra. F. concurri&oacute; a la audiencia con patrocinio letrado y no formul&oacute; oposici&oacute;n ni tacha alguna a la misma. Adem&aacute;s, de las constancias de los autos N&deg; 409/16/1F surge que fue ella quien, ante el pedido del padre de que se estableciera la modalidad de comunicaci&oacute;n durante el receso escolar del a&ntilde;o 2016, propuso que las ni&ntilde;as permanecieran una semana con cada uno, lo que fue resuelto de conformidad a fs. 71 vta. como r&eacute;gimen comunicacional provisorio y complementario, en febrero de 2.017. Tambi&eacute;n cabe tener presente que en el informe social de agosto de 2.016 ya se constat&oacute; que las menores permanec&iacute;an en el domicilio paterno habitualmente, alcanzando un promedio de entre doce y quince d&iacute;as alternados por mes.</p>
<p>Atento al tiempo transcurrido desde los informes de fs. 27 y 35, en esta sede se orden&oacute; practicar nueva encuesta ambiental en el domicilio de los progenitores (fs. 148).</p>
<p>El Informe Social de fs. 150/151 es una actualizaci&oacute;n de la medida agregada a fs. 27. En cuanto al r&eacute;gimen comunicacional, se cumple desde fines del mes de marzo de 2018 con lo acordado en el &uacute;ltimo r&eacute;gimen de parentalidad provisorio (de mi&eacute;rcoles a jueves y fin de semana por medio junto al padre). Previo a esto compart&iacute;an el cuidado en per&iacute;odos iguales cada uno de los progenitores, pudiendo mantener un contacto telef&oacute;nico diario en un horario preestablecido con las ni&ntilde;as. El adulto cuenta con asistencia de sus familiares (t&iacute;a y hermana) o personal contratado para complementarlo en el cuidado de sus hijas durante sus ausencias laborales.</p>
<p>Del informe de fs. 158/159 en el domicilio de la Sra. C. F. se advierte que las ni&ntilde;as a esa fecha (4/09/2018) mantienen un r&eacute;gimen de contacto con el progenitor de mi&eacute;rcoles a jueves y fin de semana por medio. Informa all&iacute; la Asistente Social que la figura materna transita por un ciclo vital familiar de crianza y escolaridad con apertura a otros espacios de interrelaci&oacute;n social de sus hijas. Que la figura materna ha logrado consolidaci&oacute;n y estabilidad laboral y privilegia con su presencia los distintos espacios de interrelaci&oacute;n de las ni&ntilde;as. Que la progenitora se presenta como proveedora principal de recursos monetarios los que permiten cubrir las necesidades vitales esenciales de la vida cotidiana. Que en esta dimensi&oacute;n la figura paterna se mantiene en una posici&oacute;n perif&eacute;rica, no as&iacute; respecto al contacto y comunicaci&oacute;n con sus hijas, el que sostiene y consolida. La entrevistada ofrece amplia disponibilidad y flexibilidad para que sus hijas sostengan y construyan un buen v&iacute;nculo con el padre, sin obstaculizar.</p>
<p>De todo lo expuesto se advierte la constante situaci&oacute;n de cambio de residencia de las menores ante la imposibilidad de los adultos de lograr un acuerdo al respecto y la necesidad de que se definan los aspectos ligados al cuidado personal, que permitir&aacute; dotar a las ni&ntilde;as de mayor estabilidad, tal como lo observ&oacute; la Asistente Social.</p>
<p>La modalidad de cuidado compartido alternado ha sido frecuente, dentro de los vaivenes de la relaci&oacute;n entre adultos que evidentemente ha ido variando luego de la ruptura. Por ello, no aparece irrazonable que se defina el r&eacute;gimen bajo esta modalidad, que ha sido tambi&eacute;n querida por I., quien lo manifest&oacute; ante la profesional del C.A.I. En relaci&oacute;n a G., aun teniendo en cuenta su menor edad, lo cierto es que ya ha tenido oportunidad de vivenciarla sin que se hayan invocado inconvenientes en la causa.</p>
<p>Cabe tener presente que al momento de ser entrevistada la Sra. F. se observ&oacute; una conducta ambivalente y contradictoria en relaci&oacute;n a las demandas que le efect&uacute;a al actor, solicitando mayor ayuda y permanencia de &eacute;l con las ni&ntilde;as a la vez que reclama m&aacute;s tiempo para que sus hijas permanezcan con ella. Lo cierto es que estas ambivalencias y contradicciones no pueden ir en desmedro de las menores, donde la soluci&oacute;n m&aacute;s acorde a su situaci&oacute;n es la que la juez de origen ha resuelto. </p>
<p>No escapa a mi conocimiento que seg&uacute;n los arts. 651 y 656 C.C.C.N. el juez debe priorizar la modalidad compartida indistinta, pero tambi&eacute;n lo es que puede apartarse de esta prioridad por razones fundadas, cuando resulte m&aacute;s beneficioso el cuidado unipersonal o el cuidado compartido con la modalidad alternada valorando las situaciones personales del ni&ntilde;o y de sus padres. (Ver Kemelmajer de Carlucci, Marisa Herrera y Nora Lloveras en "Tratado de Derecho de Familia seg&uacute;n el C&oacute;digo Civil y Comercial de 2.014", Ed. Rubinzal Culzoni, Tomo IV, p&aacute;g. 144 y sgtes.).</p>
<p>En el caso se ha informado a fs. 27 y vta. y ampliaci&oacute;n de fs. 150/151 que el domicilio del progenitor resulta un lugar habitual para las ni&ntilde;as, que si bien el mismo trabaja y tiene un horario doble jornada, posee ayuda de su familia extensa, especialmente de una t&iacute;a que reside en el mismo edificio y participa activamente en el cuidado de las mismas. Estos informes no han sido observados por la accionada, quien tampoco ha atacado en esta sede el argumento de la juez, seg&uacute;n el cual la Sra. F. dice que es ella quien est&aacute; en mejores condiciones de hacerse cargo de las ni&ntilde;as porque s&oacute;lo trabaja medio d&iacute;a, pero dicha circunstancia no ha sido probada en autos. En el informe agregado en esta sede (fs. 158/159) manifest&oacute; que trabaja en una Planta Verificadora (Empresa Privada) C&aacute;mara de Grabadores, pero no se conoce cu&aacute;l es su horario de trabajo.</p>
<p>Se agravia la recurrente de la falta de valoraci&oacute;n de los autos N&ordm; 409/16/1F caratulados "A. M. E. c/ F. M. C. p/ R&eacute;gimen de Comunicaci&oacute;n", iniciado el 23/03/2016. En el mismo el actor pidi&oacute; que, ante la negativa infundada y caprichosa de la progenitora para ver a sus hijas, se fijara un r&eacute;gimen provisorio de comunicaci&oacute;n, se advierte que a fs. 47 /48, el d&iacute;a 14/09/2016, la juez a quo fij&oacute; el siguiente r&eacute;gimen: todos los d&iacute;as mi&eacute;rcoles el progenitor retirar&aacute; a las ni&ntilde;as del establecimiento escolar, debiendo reintegrarlas al mismo establecimiento el d&iacute;a jueves siguiente; y fin de semana por medio lo har&aacute; el d&iacute;a viernes y reintegrarlas el d&iacute;a lunes siguiente. Luego, ante el pedido del progenitor de que se estableciera cu&aacute;l iba a ser el r&eacute;gimen durante el receso escolar, manifestando que ante la existencia de una orden de prohibici&oacute;n de acercamiento el contacto con sus hijas se limit&oacute; a la actividad escolar, la juez a fs. 71 y vta. (el 6/02/2017) dispuso que durante el receso escolar las ni&ntilde;as permanecieran con sus progenitores semana de por medio en forma alternada. Cabe aclarar que dicho r&eacute;gimen fue sugerido por la Sra. F. al contestar la vista de fs. 64 y vta..</p>
<p>Entiendo que la intenci&oacute;n del Sr. A. no fue mentir sino intentar regularizar de manera r&aacute;pida el contacto con sus hijas y luego encauzar su pedido de una manera m&aacute;s estable y duradera. </p>
<p>Todo ello me lleva a la convicci&oacute;n de que la soluci&oacute;n dada en origen resulta correcta, siempre teniendo en cuenta la provisionalidad de las decisiones sobre la materia, que no causan estado y que son susceptibles de modificaci&oacute;n en caso de que se modifiquen las circunstancias tenidas en cuenta al momento de resolver.</p>
<p>Finalmente, en atenci&oacute;n al agravio sobre costas entiendo que asiste raz&oacute;n a la recurrente en que corresponde imponerlas en el orden causado. Este Tribunal ha sostenido que no corresponde imponer costas al resolver lo atinente al cuidado personal, ya que es plausible que ambos progenitores procuren ejercer sus funciones, y en definitiva, al decidirse la cuesti&oacute;n se atienda a lo que mejor convenga a los hijos (L.L., 1990D, 423; L.L. 1997B, 830). Ver autos N&ordm; 14.756/2073/11/2F caratulados: "Mart&iacute;nez Graciela Adriana c/ Carlos Mart&iacute;n Coria p/Tenencia", del 4/04/2017.</p>
<p>3. Conclusi&oacute;n: </p>
<p>Por todo lo expuesto el recurso debe ser rechazado, salvo en lo que respecta a las costas impuestas en origen, que ser&aacute;n ordenadas por el orden causado. As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los Dres. Dante An&iacute;bal Gim&eacute;nez y Esteban V&aacute;squez Soaje dijeron:</p>
<p>Que adhieren, por sus fundamentos, al voto precedente.</p>
<p>Sobre la segunda cuesti&oacute;n la Dra. Ana Paula Rigo dijo:</p>
<p>4. Costas y Honorarios:</p>
<p>Las costas de alzada, por las razones dadas, ser&aacute;n impuestas en el orden causado.</p>
<p>La regulaci&oacute;n de honorarios se practica conforme los arts. 15 y 31 de la ley arancelaria.</p>
<p>Sobre la misma cuesti&oacute;n los Dres. Dante An&iacute;bal Gim&eacute;nez y Esteban V&aacute;squez Soaje dijeron:</p>
<p>Que adhieren, por sus fundamentos, al voto precedente.</p>
<p>Con lo que se dio por terminado el presente acuerdo, procedi&eacute;ndose a dictar la parte resolutiva de la sentencia, la que se inserta a continuaci&oacute;n.</p>
<p>SENTENCIA N&deg;</p>
<p>Y VISTOS:</p>
<p>Por lo que resulta del acuerdo precedente, el Tribunal</p>
<p>RESUELVE:</p>
<p>1&deg;) RECHAZAR el recurso de apelaci&oacute;n de fs. 115 y en consecuencia CONFIRMAR la resoluci&oacute;n de fs. 113/114, salvo el punto III que se modifica y quedar&aacute; redactado de la siguiente manera: "III) IMPONER las costas en el orden causado."</p>
<p>2&deg;) IMPONER las costas de segunda instancia en el orden causado.</p>
<p>3&deg;) REGULAR los honorarios de la Dra. Erica Clara Pizarro en la suma de PESOS SIETE MIL OCHOCIENTOS ($ 7.800), del Dr. Javier Sabattini en la suma de PESOS CUATRO MIL DOSCIENTOS ($ 4.200) y Dr. Carlos Rodolfo Mach&iacute;n en la suma de PESOS MIL DOSCIENTOS SESENTA ($ 1.260).</p>
<p>Notif&iacute;quese mediante c&eacute;dula de oficio a las partes y a la Sra. Asesora de Menores y oportunamente bajen.</p>
<p>Dra. Ana Paula Rigo - Dr. Esteban V&aacute;squez Soaje - Dr. Dante Gim&eacute;nez.</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
