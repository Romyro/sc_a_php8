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
<title>Tomei</title>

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
	<div class="expediente">Tomei Victor Hugo c/ Consorcio Los Apostoles Parque Privado s/ da&ntilde;os y perjuicios</div>
	<div class="fecha">28/02/2019</div>
	<div class="tribunal">Quinta C&aacute;mara en lo Civil , Mendoza </div>
		
	<div id="ediOrigen">
		
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita:  MJ-JU-M-117517-AR | MJJ117517 | MJJ117517</span></p>
			<p class="azul">RESPONSABILIDAD OBJETIVA - DA&Ntilde;OS Y PERJUICIOS - PEAT&Oacute;N - CEMENTERIOS</p>
			<p>Responsabilidad del cementerio demandado por la ca&iacute;da sufrida por el actor mientras se encontraba visitando la tumba de sus deudos.</p>
			<p>&nbsp;</p>
			<p class="centro">Cuadro Cuantificatorio&nbsp;<br><img src="53789.png" border="0" alt="Cuantificacion"></p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Debe revocarse la sentencia que rechaz&oacute; la demanda de da&ntilde;os deducida a ra&iacute;z de la ca&iacute;da sufrida por el actor mientras se encontraba visitando la tumba de sus deudos, debiendo acog&eacute;rsela parcialmente, pues cuando la causa del da&ntilde;o no es del todo precisa, en tanto los testigos vieron al actor ya ca&iacute;do, la prueba de la liberaci&oacute;n que corte el v&iacute;nculo objetivo entre la cosa y el da&ntilde;o recae sobre la parte accionada. </p>
				<p>2.-El lugar donde cay&oacute; el actor no se trata de un predio para hacer deportes o ejercitarse sino un lugar donde van los deudos a visitar la tumba de sus familiares, lo que supone que la atenci&oacute;n puede no estar tan centrada en el estado del camino el cual deb&iacute;a estar en condiciones para que las personas circularan, o de lo contrario debi&oacute; estar se&ntilde;alizado. <br>
				</p>
			</div>
	  </div>
	
	
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Fallo</b></p>
	<p>En la ciudad de Mendoza, a los veintiocho d&iacute;as del mes de febrero del a&ntilde;o dos mil diecinueve, se re&uacute;nen en la Sala de Acuerdos de la Excma. C&aacute;mara Quinta de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario de la Primera Circunscripci&oacute;n Judicial, la Sra. Juez, Dra. Beatriz Moureu, y las Sras. Conjueces Dras. Cecilia Landaburu y Mar&iacute;a Luz Coussirat y trajeron a deliberaci&oacute;n para resolver en definitiva la causa N&ordm; 53789/256.686 caratulada "TOMEI VICTOR HUGO C CONSORCIO LOS APOSTOLES PARQUE PRIVADO P DA&Ntilde;OS Y PERJUICIOS", originaria del Segundo Tribunal de Gesti&oacute;n Asociada, venida a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto a fojas 279 por el actor contra la sentencia dictada a fojas 267/277. </p>
<p> Llegados los autos al Tribunal, a fojas 289 se ordena expresar agravios, lo que se cumple a fojas 291/294. A fs. 297/299 y 303/306 contestan la aseguradora y la de-mandada, respectivamente; a fs. 309 intervine el Ministerio Fiscal quedando los autos en estado de dictar sentencia a fojas 314. </p>
<p>Practicado el sorteo de ley, qued&oacute; establecido el siguiente orden de votaci&oacute;n: MOUREU, COUSSIRAT Y LANDABURU. </p>
<p>En cumplimiento de lo dispuesto por los art&iacute;culos 160 de la Constituci&oacute;n Pro-vincial y 141 del C&oacute;digo Procesal Civil, se plantearon las siguientes cuestiones a resolver: </p>
<p>PRIMERA CUESTION: Es justa la sentencia apelada? SEGUNDA CUESTION: Costas. </p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N LA DRA. BEATRIZ MOUREU DIJO: </p>
<p>I.- La sentencia recurrida rechaz&oacute; las pretensiones reclamadas por el accionante.Para re-solver de este modo el Se&ntilde;or Juez comenz&oacute; diciendo que la relaci&oacute;n se encontraba regida por la normativa consumeril asistiendo sobre la demandada una obligaci&oacute;n de seguridad. </p>
<p>Estim&oacute; que no exist&iacute;a controversia sobre la existencia del hecho da&ntilde;oso, tal la ca&iacute;da sufrida el d&iacute;a 24 de agosto de 2014 por el actor mientras se encontraba visitando la tumba de sus deudos, sita en la parcela de la que resulta titular del derecho de uso, ubicada en el cementerio Parque Los Ap&oacute;stoles. </p>
<p>Asimismo que el accidente tuvo lugar mientras caminaba por una de las calles del cementerio. </p>
<p>Luego consider&oacute; que el debate central pasaba por determinar si estaba acreditada la eximente de responsabilidad invocada por la demandada y su citada en garant&iacute;a en cuanto a la "culpa de la v&iacute;ctima". </p>
<p>En tal aspecto el sentenciante aclar&oacute; que el accidente habr&iacute;a sido provocado por la intervenci&oacute;n de una cosa inerte (el piso), por lo cual la v&iacute;ctima tiene que probar la configuraci&oacute;n del riesgo o vicio de la cosa lo cual no ocurri&oacute;. Es m&aacute;s, consider&oacute; que el calzado utilizado por el actor fue la causa del hecho y as&iacute; descart&oacute; el reclamo. </p>
<p>II- En la Alzada el apelante comienza refiri&eacute;ndose a la falta de aplicaci&oacute;n del art. 53 de la Ley de Defensa al Consumidor. Expresa que de la prueba recolectada surge que el camino por donde deb&iacute;a transitar el actor no estaba en condiciones debido a las intensas lluvias producidas ese d&iacute;a. En particular afirma que el informe de fs. 137 y la inspecci&oacute;n ocular sumado a lo que normalmente acontece seg&uacute;n el curso natural de las cosas, en particular que ante las intensas lluvias el ripio que serv&iacute;a como impermeabilizante permiti&oacute; el paso del agua y la formaci&oacute;n del barro que concluy&oacute; en la ca&iacute;da del actor. Agrega que el testigo de apellido Mamani dijo que viendo al actor ca&iacute;do lo hab&iacute;an limpiado lo cual condice con la constancia de fs.137 donde se anota que el actor se resbala por el barro. </p>
<p>En el mismo orden de ideas destaca que el se&ntilde;or Tomei caminaba en el lugar dispuesto para ello, no acredit&oacute; que las calles hubiesen estado mantenidas al momento del hecho para lo cual no ser&iacute;a suficiente tomar en cuenta la inspecci&oacute;n efectuada tres a&ntilde;os desp&uacute;es. </p>
<p>Luego tampoco existe prueba acerca de cu&aacute;l hubiese sido el calzado adecuado para transitar por el predio y ello se contradice con la supuesta existencia de granza de cer&aacute;mica en calidad de impermeabilizante del terreno. </p>
<p>III- Corrido traslado contesta la citada en garant&iacute;a, en cuanto al hecho reafirma lo expuesto respecto a que la causa de la ca&iacute;da del actor fue el haber transitado con chinelas abiertas en forma de cruz, las cuales no sotienen bien los tobillos. Se&ntilde;ala que esta afirmaci&oacute;n se vincula con el hecho de que el d&iacute;a anterior hab&iacute;a llovido con lo cual el se&ntilde;or Tomei debi&oacute; suponer que el piso estaba h&uacute;medo o mojado. Es m&aacute;s, si as&iacute; estaba no debi&oacute; circular por all&iacute; con el calzado que llevaba. </p>
<p>A fs. 303 la contraria pide se declare desierto el recurso por no contar el escrito con los recaudos procesales pertinentes. En subsidio pide el rechazo del recurso. </p>
<p>IV- Que con respecto al pedido consistente en que se declare desierto el recurso entiendo que la presentaci&oacute;n re&uacute;ne los recaudos previstos por la normativa vigente (art. 137 del C.P.C.) lo cual tambi&eacute;n se ver&aacute; reflejado en el resultado que propongo. </p>
<p>En lo vinculado a la normativa aplicable no hay discrepancias entre las partes, el sentenciante hace una extensa exposici&oacute;n respecto a la figura del cementerio privado. Asimismo expone ampliamente acerca de la aplicaci&oacute;n de la ley consumeril y los deberes que asisten a sus titulares del predio, entre ellos el deber de seguridad.Luego de ello consider&oacute; acreditada la eximente de responsabilidad, tal el hecho de la v&iacute;ctima consistente en haber circulado con calzado inadecuado por el cementerio parque luego de un d&iacute;a de lluvia. </p>
<p>El art. 1&deg; de de la referida ley indicada establece: "La presente ley tiene por objeto la defensa del consumidor o usuario, entendi&eacute;ndose por tal a toda persona f&iacute;sica o jur&iacute;dica que ad-quiere o utiliza bienes o servicios en forma gratuita u onerosa como destinatario final, en beneficio propio o de su grupo familiar o social. Queda comprendida la adquisici&oacute;n de derechos en tiempos compartidos, clubes de campo, cementerios privados y figuras afines.- Se considera asimismo consumidor o usuario a quien, sin ser parte de una relaci&oacute;n de consumo, como consecuencia o en ocasi&oacute;n de ella adquiere o utiliza bienes o servicios como destinatario final, en beneficio propio o de su grupo familiar o social, y a quien de cualquier manera est&aacute; expuesto a una relaci&oacute;n de consumo".- El art. 40 in fine implementando la directiva constitucional del art. 42 dice que debe considerarse directamente operativa, dispone que el proveedor no se liberar&aacute; si el hecho da&ntilde;oso se produce en lugares o mediante cosas bajo su control, o si en la causaci&oacute;n participara personal bajo su dependencia. Bastar&aacute; que esta participaci&oacute;n causal de personas o cosas fuese concurrente directa o indirectamente, para que la responsabilidad se genere y s&oacute;lo la "causa ajena" que rompa el nexo causal libera. </p>
<p>Por su parte, como fruto del r&eacute;gimen objetivo el hecho de la v&iacute;ctima debe, necesaria-mente, ser causa adecuada y exclusiva del da&ntilde;o (hecho exclusivo del damnificado) o concausa del mismo, en concurrencia con otros factores relevantes. Ninguna influencia tiene la conducta del sindicado como responsable si no ha sido la causa adecuada del perjuicio en forma exclusiva o concurrente. Para su configuraci&oacute;n e incidencia causal, el hecho de la v&iacute;ctima debe ser cierto, esto es, no generar duda alguna respecto de su existencia y entidad.De all&iacute; que ante la duda, deba estarse por mantener la responsabilidad del sindicado como responsable (conf. Pizarro, Ram&oacute;n Daniel, "Responsabilidad Civil por Riesgo Creado y de Empresa -Contractual y Extracontractual-", Parte General, Tomo I, p&aacute;g- 244, ed. La Ley, Buenos Aires, 2006).- Siguiendo esta doctrina, no es suficiente invocar culpa o hecho de la v&iacute;ctima sino que qui&eacute;n lo hace debe probar de modo certero los hechos que podr&iacute;an descartar el v&iacute;nculo causal entre la intervenci&oacute;n de la cosa y el da&ntilde;o. </p>
<p>En este temperamento adelanto que apoyar&eacute; la modificaci&oacute;n del fallo. Es que tal como surge de las pruebas rendidas no est&aacute; discutido que el actor cay&oacute; en una zona destinada al tr&aacute;nsito de visitantes, en ese sector hab&iacute;a barro y nadie vio el momento de la ca&iacute;da sino que fue encontrado ya intentando levantarse. </p>
<p>Es importante resaltar que se trata de un hombre que concurr&iacute;a asiduamente por estar la tumba de su madre, y era conocido en el lugar. Es m&aacute;s al momento de declarar qui&eacute;n ese d&iacute;a realizaba tareas administrativas en la instituci&oacute;n dijo conocer al se&ntilde;or Tomei por su trabajo en ese lugar; ese d&iacute;a recibe un llamado por radio y le avisan que se hab&iacute;a ca&iacute;do. Personal de seguridad coment&oacute; que llevaba chinelas de hombre cruzadas con medias en un d&iacute;a de lluvia. Tambi&eacute;n dijo que siempre vest&iacute;a de modo similar y con ese calzado. </p>
<p>Quien lo auxiliara, Hugo Maman&iacute; dijo que no lo vio caer sino que el hombre hab&iacute;a pedido ayuda, en el accidente hab&iacute;a perdido su calzado, se lo limpiaron y se lo llevaron. Agrega que el d&iacute;a anterior hab&iacute;a llovido mucho y que ese d&iacute;a estaba nublado. </p>
<p>El libro del cementerio anota a fs.137 que el se&ntilde;or Victor Tomei se resbala por barro que hab&iacute;a en la calle y aparentemente se fractura el tobillo d&aacute;ndose aviso a administraci&oacute;n. </p>
<p>Ahora bien, no existen pruebas que verifiquen el estado del camino el d&iacute;a del accidente ya que la constataci&oacute;n reci&eacute;n se produjo a lo largo del presente proceso. </p>
<p>Al respecto, tal como surge de la resoluci&oacute;n en crisis la Se&ntilde;ora Juez dijo que la zona por donde deb&iacute;a transitarse es una cosa inerte. En tal aspecto considero que al hallarse la zona con barro pudo razonablemente provocar el accidente. </p>
<p>Se ha dicho que las cosas inactivas o inertes pueden ocasionar un da&ntilde;o cuando por su situaci&oacute;n anormal provocan una contingencia da&ntilde;osa (da&ntilde;o por la cosa). Se trata de casos en que la cosa escapa al control humano y basta que el da&ntilde;o derive del riesgo o vicio de la cosa; sea por su situaci&oacute;n anormal o por su circunstanciada ubicaci&oacute;n de acuerdo con la causalidad adecuada prevista en el art. 901 del C&oacute;digo Civil (confr. Tanzi, Silvia y N&uacute;&ntilde;ez, Eliana, "Enciclopedia de Responsabilidad Civil", t. I (A-B), p. 767 y sus citas: Orgaz, A., "Responsabilidad por el hecho de las cosas inanimadas. Nuevos estudios de derecho civil", Bueno s Aires, 1954; Zabala de Gonz&aacute;lez, Matilde, "Da&ntilde;os causados por el riesgo de la cosa y por una conducta riesgosa", LA LEY, 1983-D, 113) Tambi&eacute;n hay que considerar que, tal como dijo la sentencia las caracter&iacute;sticas de estos emprendimientos suponen no s&oacute;lo la sepultura sino servicios accesorios como es el mantenimiento del predio en el que es constante el ingreso de personas. </p>
<p>Es as&iacute; que si la eximente de responsabilidad debe acreditarse de modo certero, en este caso se basa en suposiciones acerca del estado del camino y del calzado que se considera debi&oacute; utilizar el deudo.Por estas razones entiendo que no resulta suficiente a tales efectos tener por cierto que el hecho se produjo debido al estilo de calzado que llevaba el se&ntilde;or Tomei cuando el mismo no fue incorporado a la causa y no se sabe c&oacute;mo le calzaba - es decir si le ajustaba o no el pie-. </p>
<p>Insisto, no se trata de un predio para hacer deportes o ejercitarse sino un lugar donde van los deudos a visitar la tumba de sus familiares. Ello supone que la atenci&oacute;n puede no estar tan centrada en el estado del camino el cual deb&iacute;a estar en condiciones para que las personas circularan, o de lo contrario debi&oacute; estar se&ntilde;alizado. A todo evento tambi&eacute;n podr&iacute;a haber ocurrido algo similar de concurrir mujeres con sandalias. </p>
<p>Justamente cuando la causa del da&ntilde;o no es del todo precisa, tal como ocurre en autos donde se vi&oacute; al actor ya ca&iacute;do, la prueba de la liberaci&oacute;n que corte el v&iacute;nculo objetivo entre la cosa y el da&ntilde;o recae sobre la parte accionada. Frente a ello las referencias al calzado son de &iacute;ndole subjetiva y no cabr&iacute;an para sustentar la eximente con lo cual entiendo corresponde tener por responsable a la demandada en la medida del da&ntilde;o debiendo responder la seguradora en forma extensiva. ( arts. 179 del C.P.C. Y 118 LS) V- Atento a lo expuesto pasar&eacute; a referirme a los da&ntilde;os y su cuantificaci&oacute;n. Tanto para el C&oacute;digo Civil y Comercial, al igual que en el C&oacute;digo Civil derogado, el da&ntilde;o resarcible o indemnizable ya no se identifica con la sola lesi&oacute;n a un derecho de &iacute;ndole patrimonial o extrapatrimonial, o a un inter&eacute;s individual o colectivo no reprobado por el ordena-miento jur&iacute;dico (da&ntilde;o en sentido amplio), sino que es la consecuencia perjudicial o menoscabo que se desprende de la aludida lesi&oacute;n. Entre &eacute;sta y aqu&eacute;l hay una relaci&oacute;n de causa a efecto. El art.1738 del CCYCN dice : "La indemnizaci&oacute;n comprende la p&eacute;rdida o disminuci&oacute;n del patrimonio de la v&iacute;ctima, el lucro cesante en el beneficio econ&oacute;mico esperado de acuerdo a la probabilidad objetiva de su obtenci&oacute;n y la p&eacute;rdida de chances. Incluye especialmente las consecuencias de la violaci&oacute;n de los derechos personal&iacute;simos de la v&iacute;ctima, de su integridad personal, su salud psicof&iacute;sica, sus afecciones espirituales leg&iacute;timas y las que resultan de la interferencia en su proyecto de vida". Las norma prev&eacute; una protecci&oacute;n amplia a la persona humana amparando la tutela de la persona en consonancia con la "constitucionalizaci&oacute;n del derecho privado". </p>
<p>B&aacute;sicamente el sistema prev&eacute; la existencia de da&ntilde;o patrimonial (da&ntilde;o emergente, lucro cesante y p&eacute;rdida de chances econ&oacute;micas) o extrapatrimonial (moral) sin otras categor&iacute;as. Es decir el perjuicio que deriva de la lesi&oacute;n a intereses no ileg&iacute;timos podr&aacute; ser econ&oacute;mico (en cuyo caso el da&ntilde;o es patrimonial) ( arts. 1738, 1745, 1746 y cc) o espiritual (en cuyo caso el da&ntilde;o es extrapatrimonial o moral) ( arts. 1741 y cc CCYCN) En la situaci&oacute;n de autos, seg&uacute;n relata el escrito de demanda, el actor tuvo fractura de tibia y peron&eacute; con desplazamiento de huesos, debi&oacute; ser intervenido quir&uacute;rgicamente, se le colocaron 8 tornillos y una placa. Permaneci&oacute; seis meses en reposo, us&oacute; muletas, se realiz&oacute; numerosos estudios e hizo rehabilitaci&oacute;n habiendo quedado con una incapacidad que le dificulta su desenvolvimiento. </p>
<p>Manifiesta que ha quedado con una minusval&iacute;a del 25% lo cual incide directamente en su labor de confeccionador y colocador de cortinas de interiores por lo que pide la suma de $ 242.005. Tambi&eacute;n reclama la suma de $ 120.000 por da&ntilde;o moral, $ 15.000 por gastos m&eacute;dicos.Expresa que a partir de agosto de 2015 y por seis meses no pudo trabajar perdiendo un ingreso de aproximadamente $ 5.588 mensuales es decir $ 33.528 en total. </p>
<p>Tambi&eacute;n indica que su actividad le requiere estar de pie varias horas, ponerse en posiciones inc&oacute;modas para confeccionar y colocar las cortinas. Luego del accidente se le dificulta subir escaleras y realizar ciertos tipos de trabajo lo cual incide en la falta de posibilidad de un aumento de beneficios futuros. En virtud de ello entiende que ha perdido chances como fabricante y colocador de cortinas siendo que tiene una dilatada trayectoria en el medio que le permit&iacute;a avizorar mejoras remunerativas. Por este rubro reclama la suma de $70.000 cifra a la cual llega tomando una edad l&iacute;mite de 75 a&ntilde;os, el porcentaje de incapacidad lo que arroja un monto de $ 242.401 de all&iacute; calcula un 30% en concepto de chances. </p>
<p>Seg&uacute;n informa el perito m&eacute;dico traumat&oacute;logo el paciente sufri&oacute; torsi&oacute;n de su pie derecho, en la Cl&iacute;nica Francesa le hicieron los estudios correspondientes, se detect&oacute; la fractura, se le coloc&oacute; un yeso hasta que lo viera un especialista. Reci&eacute;n fue intervenido el d&iacute;a 7 de octubre debido a que fue necesario esperar la recepci&oacute;n del material quir&uacute;rgico. Fue dado de alta con yeso durante quince d&iacute;as. Inicialmente deb&iacute;a deambular con muletas sin apoyo, luego con apoyo parcial y posteriormente pudo apoyar el pie. Tambi&eacute;n debi&oacute; realizar fisioterapia por un tiempo prolongado habiendo sido dado de alta en marzo de 2015. Dice que el paciente refiere dolores con los cambios clim&aacute;ticos, al subir y bajar escalera, no puede correr y ha dejado la realizaci&oacute;n de tratamientos. </p>
<p>Luego pasa a describir el estado general de actor, el cual en general es bueno, padece hi-pertensi&oacute;n, mide 1,75 m y pesa 75 kg, no tiene antecedentes quir&uacute;rgicos, desde el punto de vista osteoarticular sin observaciones, normal.Agrega que ha quedado con cicatrices de 7 y 11 cm, limitaci&oacute;n en la flexoextensi&oacute;n a predominio de la flexi&oacute;n plantar, edema perimaleolar seg&uacute;n informe de fecha junio de 2016. El informe, si bien fue observado, las objeciones de ning&uacute;n modo descartan las conclusiones del perito basadas en la historia cl&iacute;nica, as&iacute; como en estudios de rayos efectuados a la fecha del hecho y al momento del examen. </p>
<p>Cabe traer a colaci&oacute;n aqu&iacute; que dos testigos afirmaron ser clientas del actor durante muchos a&ntilde;os, que durante un tiempo coincidente con el de recuperac&oacute;n no pudo trabajar, y que es una persona muy apreciada en su quehacer. </p>
<p>Siendo as&iacute; considero razonablemente acreditada tanto la lesi&oacute;n como la incapacidad indicada. A su vez el perjuicio se ve logicamente potenciado ya que la labor que desempe&ntilde;a le impone el uso de su cuerpo, permanecer de pie, subir escaleras y dem&aacute;s con lo cual se ve razonablemente afectado al haber tenido una lesi&oacute;n en una articulaci&oacute;n tan importante como es la del tobillo que sostiene el cuerpo y permite el traslado de la persona. </p>
<p>A fin de cuantificar el rubro tomar&eacute; en cuenta un monto mayor a un salario b&aacute;sico ya que si bien el accionante no ha acreditado sus ingresos, es monotributista y ha probado que trabaja desde hace a&ntilde;os en el rubro indicado (art. 772 CCYCN). Ello as&iacute; considero que la suma de $ 12.000 mensuales a la fecha de la sentencia recurrida resulta un m&iacute;nimo razonable, cifra que teniendo en cuenta la edad del actor a la fecha del hecho (53 a&ntilde;os) y un 15% de incapacidad arroja un monto de $196.181 seg&uacute;n la f&oacute;rmula Vuotto y $ 382.818 seg&uacute;n la M&eacute;ndez.En base a las pautas que nos aportan las mismas y la prueba rendida considero que la suma de $ 250.000 a la fecha de la sentencia recurrida es suficientemente resarcitoria del da&ntilde;o a la persona. </p>
<p>Que otro de los rubros reclamados es titulado como incapacidad transitoria, mientras que el contenido del t&iacute;tulo alude a la p&eacute;rdida de ingresos del actor durante el per&iacute;odo que transcurri&oacute; hasta que fue dado de alta. Al respecto ha quedado acreditado que el actor no pod&iacute;a desplazarse normalmente y que su oficio le impone, para algunas tareas concurrir a los domicilios a tomar medidas, la confecci&oacute;n o arreglo de las piezas y luego su colocaci&oacute;n. Ello as&iacute; si bien no se ha acreditado con datos m&aacute;s precisos las cifras que pudo verse impedido de percibir, las testigos son claras al afirmar que no pudo trabajar durante un tiempo y ello surge de los propios hechos de autos. En m&eacute;rito a estos datos considero que en este caso es posible ser menos estricto con la prueba del lucro cesante ya que al tratarse de un monotributista dif&iacute;cilmente tenga una contabilidad que acredite sus ingresos. En definitiva por este rubro propongo fijar una suma de $ 60.000 a la misma fecha que en el caso anterior suficientes para resarcir el tiempo durante el cual no pudo realizar normalmente su labor hasta ser dado de alta (art. 90 del C.P.C.) A continuaci&oacute;n reclama la p&eacute;rdida de chances seg&uacute;n lo cual entiende que la incapacidad le generar&aacute; la p&eacute;rdida de ganancias futuras dada su menor capacidad siendo que al momento del hecho se encontraba en pleno ejercicio de su profesi&oacute;n. </p>
<p>Las expresiones no resultan del todo claras ya que el pedido podr&iacute;a atender dos aspectos, ninguno de los cuales har&iacute;a viable el rubro. Por un lado aparentemente atiende a la incapacidad material valorando la menor aptitud del legitimado para obtener ingresos (art.1746 del CCYCN) lo cual se encuentra comprendido ya en el da&ntilde;o material estimado. </p>
<p>Si, se reclamara chances, esto es cuando lo que se frustra es la probabilidad o expectativa de ganancias futuras como por ejemplo en el caso de un empleado que se ver&aacute; impedido de ascender; el jugador de f&uacute;tbol que no pudo continuar su carrera (Lorenzetti Ricardo Luis. C&oacute;digo Civil y Comercial de la Naci&oacute;n comentado. Editorial Rubinzal Culzoni 2015 T VIII pag. 484 y ss) tampoco considero procedente la indemnizaci&oacute;n. </p>
<p>Tal como dije, la chance alude a la p&eacute;rdida de posibilidad de mejora o progreso en la carrera y observo qu e, en tal aspecto, que no hay bases suficientes para acreditar la procedencia del pedido por varias razones: hoy la posibilidad de aumentos de ganancias y dem&aacute;s est&aacute; unido a muchas variables como las tendencias en la poblaci&oacute;n a adquirir productos confeccionados, nuevos canales de comercializaci&oacute;n digital, a lo que se suma la situaci&oacute;n econ&oacute;mica del pa&iacute;s donde desde hace un par de a&ntilde;os ha decrecido la actividad econ&oacute;mica en general. Es que si bien puede afirmarse que el se&ntilde;or Tomei es una persona reconocida en el medio, tambi&eacute;n es cierto que este rubro generalmente esta contemplado en casos de personas j&oacute;venes que a&uacute;n no han llegado a su pleno desarrollo o cuando qui&eacute;n reclama se encuentra en el &aacute;mbito de una empresa o entidad donde las posibilidades de ascenso son claras. En el caso considero que no se han aportado elementos suficientes para acreditar las posibilidades de mejora a las que alude el actor por lo cual propongo rechazar el rubro. </p>
<p>Que con respecto a los gastos m&eacute;dicos y de tratamientos futuros entiendo que la historia cl&iacute;nica y el largo per&iacute;odo que pas&oacute; hasta ser dado de alta son elementos suficientes para afirmar que el actor, a&uacute;n teniendo obra social debi&oacute; realizar gastos extras.Asimismo atento al lugar donde se sit&uacute;a la lesi&oacute;n es razonable que en alg&uacute;n momento requiera tratamientos para mantener en buen estado la articulaci&oacute;n ( arts. 1746 y cc CCYCN). Ello as&iacute;, la suma reclamada de $ 15.000 a la fecha de la sentencia recurrida resulta prudente. </p>
<p>Por &uacute;ltimo respecto del da&ntilde;o moral entiendo que surge de los propios hechos que una persona que sufre una lesi&oacute;n que lo incapacita temporalmente y deja una incapacidad definitiva, adem&aacute;s deber someterse a una intervenci&oacute;n quir&uacute;rgica y se ve impedido de trabajar resulta afectado en su estado espiritual. El informe elaborado por la perito psic&oacute;loga es muy amplio al expresar los sufrimientos experimentados por el actor pero tambi&eacute;n destaca que el paciente ha elaborado la situaci&oacute;n por lo que no padece patolog&iacute;a. Ello as&iacute; estimo que la suma de $170.000 es suficiente a los fines de que pueda recurrir a placeres compensatorios (art. 1741 CCyC) como cambiar de veh&iacute;culo, hacer un viaje o comprar alguna maquinaria que facilite su labor. </p>
<p>Con respecto a los intereses nuestra Corte de Justicia Provincial ha resuelto que "Cuando los montos se fijan actualizados al momento de la sentencia, el c&aacute;lculo de intereses ley 4087, corresponde realizarlo desde el momento del hecho y hasta la sentencia de primera instancia". ("Mutual Rivadavia de Seg. del Transp. P&uacute;blico de Pasajeros. en j&deg; 77.853/7.123 Montiveros Carlos Alberto c/ Lucero Carlos Alberto y ots.", 03/05/2005, Suprema Corte de Justicia, Expte. n&deg; 80.239, L.S. 350-101). En el mismo sentido, "Esta Sala al referir que la fijaci&oacute;n del monto de los da&ntilde;os y perjuicios debe ser efectuada a valores vigentes al momento de la sentencia, en manera alguna viola los postulados de la ley de convertibilidad pues no se trata de ajustar sumas dinerarias sino de establecer valores vigentes al momento de la condena. En la conformaci&oacute;n de la tasa normal de inter&eacute;s que autoriza la ley 3939, intervienen tambi&eacute;n otros componentes que exceden el denominado inter&eacute;s puro.Su aplicaci&oacute;n sobre montos actualizados provoca una doble recomposici&oacute;n que va m&aacute;s all&aacute; del resarcimiento del da&ntilde;o moratorio, con resultado injusto. Consecuentemente el sano criterio de estimar los da&ntilde;os al d&iacute;a de la sentencia, determina que la tasa de inter&eacute;s aplicable a ese capital desde la fecha del hecho hasta ese d&iacute;a de la sentencia, lo sea la prevista por la ley 4087 y desde all&iacute; en adelante hasta la fecha del pago los de la ley 3939" ("Direcci&oacute;n Provincial de Vialidad En J: 114.602/27.279 L&aacute;zaro, Lidia Noem&iacute; c/ Paiva, Santos Argentino y Otros", 21/05/2004, Suprema Corte de Justicia, Expte. N&deg; 77.485, L.S. 336-209). </p>
<p>En el caso no existen dudas respecto a que corresponde seguir este criterio desde la fecha del hecho da&ntilde;oso por lo que corresponde ordenar la aplicaci&oacute;n de los intereses previstos por ley 4087 desde el d&iacute;a 24 de agosto de 2014. </p>
<p>Luego, debido a la sanci&oacute;n de la ley nro 9041 que derog&oacute; la ley nro 4087 se produjo al respecto un vac&iacute;o legal por el per&iacute;odo comprendido entre el d&iacute;a 2 de enero de 2018, -fecha en la que comenz&oacute; a regir aquella - hasta el d&iacute;a del dictado en la sentencia en crisis, en este caso el d&iacute;a 5 de abril de 2018. En tal aspecto y como ya ha resuelto este Tribunal con anterioridad propongo aplicar la tasa del 5% anual prevista por la ley derogada dada la naturaleza de los rubros cuyo capital esta sujeto a estimaci&oacute;n judicial por tratarse de obligaciones de valor, desde la fecha del hecho hasta la fecha de la sentencia recurrida. A partir del 5 de abril de 2018 y hasta el efectivo pago deber&aacute; regir lo dispuesto por el art. 1 primer p&aacute;rrafo de la ley nro 9041. As&iacute; voto. </p>
<p>Sobre la misma cuesti&oacute;n las Dras Cousiratt y Landaburu adhieren, por las razones dadas, al voto precedente. </p>
<p>SOBRE LA SEGUNDA CUESTION LA DRA.MOUREU DIJO: </p>
<p>Que las costas de primera y segunda instancia corresponde imponerlas a la parte vencida y al actor en tanto se rechaza uno de los rubros. Por su parte los rubros que prosperan parcialmente dependen de estimaci&oacute;n prudencial por lo cual no corresponde imponer costas por lo que prosperan parcialmente (arts. 35 y 36 del C.P.C.). As&iacute; voto. </p>
<p>Sobre la misma cuesti&oacute;n las Dras Cousiratt y Landaburu adhieren, por las razones dadas, al voto precedente. </p>
<p>Con lo que se dio por terminado el Acuerdo, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta: </p>
<p>Mendoza, 28 de febrero de 2.019 RESUELVE: </p>
<p>1- Hacer lugar parcialmente al recurso de apelaci&oacute;n y en consecuencia modificar la sentencia de fs. 267/ 277 y en su lugar disponer: </p>
<p>I- Hacer lugar parcialmente a las pretensiones contenidas en la demanda interpuesta por el se&ntilde;or VICTOR HUGO TOMEI contra AGRU-PACION CONSORCIO LOS APOSTOLES y en forma extensiva a la compa&ntilde;&iacute;a de seguros PRODUCTORES DE FRUTAS ARGENTINAS COOPERATIVA ARGENTINA LIMITADA en la medida del contrato y ordenarles a pagar al primero la suma de PESOS CUATRO CIENTOS NOVENTA Y CINCO MIL ($ 495.000) con m&aacute;s los intereses indicados en los considerandos hasta su efectivo pago. II- Imponer costas a la parte demandada en tanto prospera la de-manda y a la actora por el rubro rechazado III- Regular honorarios a los Dres. WALTHER APORTA, OSVALDO DANIEL TELLO, OCTAVIO PUPPETTO, CARLOS EG&Uuml;ES, NICOLAS EG&Uuml;ES, FRANCISCO EG&Uuml;ES, JORGE GIAQUINTA, FEDERICO CONTI, HUGO OSCAR GUZZO y LOURDES MONTALTO en las sumas de $.; $.; $.; $.; $.; $.; $.; $.;$ . y $. respectivamente por lo que pros-pera y en las sumas de $.; $.; $ .; $., $.; $.; $.; $.; $.; y $. respectivamente por lo que se rechaza( arts. 2,3,31 y cc ley 9131) . V Regular honorarios profesionales por el recurso de fs. 216/128 a los Dres WALTHER APORTA, OCTAVIO PUPPETO, JORGE GIAQUINTA, HUGO OSCAR GUZZO, CARLOS EG&Uuml;ES, NICOLAS EG&Uuml;ES en las sumas de $.; $.; $.; $.; $. y $. respectivamente ( arts. 15, 31 y cc ley 9131) VI- Mantener la regulaci&oacute;n de honorarios correspondiente a los peritos ( fs. 277 vta.) VI- En todos los casos las regulaciones de honorarios ser&aacute;n sin perjuicio de IVA y complementarios seg&uacute;n corresponda. </p>
<p>2- Imponer costas al apelante en tanto se rechaza el recurso y a la contraria en tanto prospera. </p>
<p>3- Regular honorarios a los Dres. OCTAVIO PUPPETO, WALTHER APORTA, NICOLAS EGUES, CARLOS EGUES, HUGO OSCAR GUZZO Y JORGE GIAQUINTA en las sumas de $.; $.; $.; $., $. y $. por lo que prospera el recurso y en las sumas de $ .; $.; $.; $.; $. y $. respectivamente por lo que se rechaza ( arts. 15 y 31 ley 9131) con m&aacute;s IVA y complementarios en caso de corresponder. </p>
<p>NOTIFIQUESE Y BAJEN. </p>
<p>DRA. BEATRIZ MOUREU </p>
<p>DRA. MARIA LUZ COUSSIRAT </p>
<p>Camarista </p>
<p>DRA. CECILIA LANDABURU </p>
<p>Camarista</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
