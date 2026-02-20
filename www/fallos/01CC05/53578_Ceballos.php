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
<title>Ceballos</title>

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
	<div class="expediente">Ceballos, Hugo Nelson vs. Orozco, Felisa Jes&uacute;s s. Reivindicaci&oacute;n</div>
	<div class="fecha">20/11/2018</div>
	<div class="tribunal">Quinta C&aacute;mara en lo Civil, Mendoza </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1489/19</span></p>	
			<div class="sumarios">
				<h4>Acci&oacute;n reivindicatoria - Objeto - Derecho real - Litispendencia por conexidad - No configuraci&oacute;n</h4>
				<p>En el marco de un proceso de reivindicaci&oacute;n, entablado contra la ex esposa del actor en relaci&oacute;n al inmueble que fuera sede del hogar conyugal, se tiene presente, para hacer lugar a la demanda, que los derechos personales que puedan asistir a la demandada contra el reivindicante, en el marco de la liquidaci&oacute;n del r&eacute;gimen de comunidad de ganancias al que se encontraban sujetos mientras dur&oacute; su v&iacute;nculo matrimonial, en nada obstaculiza el dictado de la sentencia del reclamo reivindicatorio en tanto declara la existencia de un derecho real y condena a quien lo vulnera a respetarlo. En efecto, no es en el marco de este proceso que pueda darse tratamiento a las cuestiones relativas a las recompensas pretendidas por la demandada, ya que por el propio objeto de la demanda de reivindicaci&oacute;n, ello configurar&iacute;a no s&oacute;lo una violaci&oacute;n al principio constitucional de leg&iacute;tima defensa (art. 18, Constituci&oacute;n Nacional), en tanto coloca al actor en la necesidad de contestar cuestiones que no han sido planteadas, sino que son temas propios de la causa seguida por ante el juzgado de familia interviniente en el divorcio determinante de la extinci&oacute;n de la comunidad integrada por las partes (inc. c, art. 475, C&oacute;digo Civil y Comercial). En este sentido, no puede hacerse lugar a la excepci&oacute;n de litispendencia por conexidad opuesta por la accionada.</p>
				<h4>Acci&oacute;n reivindicatoria - Excepci&oacute;n de litispendencia - Improcedencia</h4>
				<p>En un proceso de reivindicaci&oacute;n -en el que el actor demanda a su ex esposa en relaci&oacute;n al inmueble que era sede del hogar conyugal- no se configura un supuesto de litis pendencia desde que las actuaciones iniciadas por la parte demandada con el prop&oacute;sito de definir la atribuci&oacute;n del hogar conyugal y las compensaciones econ&oacute;micas derivadas del divorcio fue promovida despu&eacute;s de formular la contestaci&oacute;n de la demanda, y sobre todo desde que en ellas no se encuentra presente la triple identidad necesaria para la procedencia de la excepci&oacute;n en ese sentido.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
<div id="texto" class="datos">
<p>&nbsp;<br><b>Fallo Completo</b></p>
	 <p>En la ciudad de Mendoza, a los veinte d&iacute;as del mes de noviembre del a&ntilde;o dos mil dieciocho, se re&uacute;nen en Acuerdo los Ministros de la Excma. C&aacute;mara Quinta de Apelaciones en lo Civil, Comercial y Minas de la Primera Circunscripci&oacute;n Judicial, Dras. Beatriz Moureu, Cecilia Landaburu y Mar&iacute;a Luz Coussirat, y trajeron a deliberaci&oacute;n los autos n&deg; 28.982/53.578 caratulados: "CEBALLOS, HUGO N&Eacute;LSON c/ OROZCO, FELISA JES&Uacute;S p/REIVINDICACI&Oacute;N", originaria del Segundo Juzgado en lo Civil, Comercial y Minas de la Cuarta Circunscripci&oacute;n Judicial, venido a esta instancia por m&eacute;rito del recurso de apelaci&oacute;n que a fs. 244 dedujo la parte demandada, en contra de la sentencia dictada a fs. 234/40.</p>
<p>Habidos los autos en el Tribunal, expres&oacute; sus agravios la recurrente a fs. 268/9, los que fueron contestados a fs. 273/5. A fs. 283 se fij&oacute; audiencia a fin de intentar la conciliaci&oacute;n de las partes, lo que fue rechazado por la actora, seg&uacute;n lo manifest&oacute; en su presentaci&oacute;n de fs. 284. Oportunamente se dio intervenci&oacute;n al Ministerio P&uacute;blico Fiscal en relaci&oacute;n a la excepci&oacute;n de litis pendencia, corriendo agregado a fs. 286 su dictamen, con lo que el recurso qued&oacute; en estado de ser resuelto.-</p>
<p>Practicado el sorteo de ley qued&oacute; establecido el siguiente orden de votaci&oacute;n: Dras. MOUREU, LANDABURU, COUSSIRAT.-</p>
<p>De conformidad a lo dispuesto por el art&iacute;culo 160 de la Constituci&oacute;n de la Provincia de Mendoza y 141 del C&oacute;digo Procesal Civil, se plantearon las siguientes cuestiones:</p>
<p>PRIMERA: &iquest;Es justa la sentencia apelada?</p>
<p>SEGUNDA: costas.-</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N, LA DRA BEATRIZ MOUREU DIJO:</p>
<p>I.- Que en la sentencia recurrida, la Juez A quo hizo lugar a la demanda que por reivindicaci&oacute;n promovi&oacute; el Se&ntilde;or Hugo Nelson Ceballos en contra de Felisa Jes&uacute;s Orozco, y consecuentemente conden&oacute; a esta &uacute;ltima a restituir el inmueble sito en calle Antonio J. Burad, manzana "A", casa 3&deg;, del Barrio Militar, distrito de La Consulta, depto. de San Carlos, inscripta bajo el n&deg; 8681, fs. 154 del Tomo 46 de San Carlos, dentro del plazo de diez d&iacute;as de quedar firme y ejecutoriada la misma, bajo apercibimiento de proceder al lanzamiento con auxilio de la fuerza p&uacute;blica, con costas a su cargo. Al mismo tiempo resolvi&oacute; el rechazo del resarcimiento econ&oacute;mico complementario pretendido por el actor, con costas a cargo de &eacute;ste.-</p>
<p>La sentenciante lleg&oacute; a esta decisi&oacute;n luego de considerar como no controvertidos los siguientes hechos: Que el Se&ntilde;or Hugo Nelson Ceballos adquiri&oacute; la propiedad en cuesti&oacute;n el d&iacute;a 19/01/1.996, luego de haber enviudado de su primera esposa, Violeta Norma Pantoja, en el a&ntilde;o 1.995. En el a&ntilde;o 1.997 conoci&oacute; a la demandada, Sra. Felisa Jes&uacute;s Orozco, con quien contrajo nuevo matrimonio, conviviendo en el mismo inmueble.-</p>
<p>En octubre de 2.012, el actor decidi&oacute; retirarse del hogar conyugal, permaneciendo desde ese momento en la ocupaci&oacute;n del mismo la demandada.-</p>
<p>En autos n&deg; 40.266/2, iniciados en octubre de 2.013, y tramitados por ante el Segundo Juzgado de Familia de la Cuarta Circunscripci&oacute;n, se dict&oacute; sentencia de divorcio, la que no se pronunci&oacute; sobre los efectos patrimoniales del mismo.-</p>
<p>Tras sucesivos intentos del actor dirigidos a obtener la restituci&oacute;n del inmueble, la demandada rechaz&oacute; el emplazamiento, sin perjuicio de reconocer que ella no era su poseedora, en tanto sostiene que jam&aacute;s pretendi&oacute; intervertir el t&iacute;tulo ni desconocer el derecho del actor sobre el bien.-</p>
<p>Sin embargo, la parte demandada resiste la pretensi&oacute;n de la actora atribuy&eacute;ndole a esta falta de legitimaci&oacute;n activa para reclamar la restituci&oacute;n del inmueble, habida cuenta que, trat&aacute;ndose de un bien integrante del acervo hereditario de la Sra. Violeta Norma Pantoja, anterior esposa del actor, para deducir una acci&oacute;n como la que aqu&iacute; se ventila, es necesaria la conformidad de los restantes herederos.-</p>
<p>Por otra parte, la demandada sostuvo a su favor la existencia de un derecho personal para continuar en la ocupaci&oacute;n del inmueble, hasta tanto se resuelva en el fuero de familia la correspondiente atribuci&oacute;n del hogar conyugal y las recompensas de las que ser&iacute;a acreedora.-</p>
<p>Al abordar el tratamiento de la controversia as&iacute; planteada, la juez A quo consider&oacute; que:</p>
<p>1.- El actor se encuentra investido de suficiente legitimaci&oacute;n activa como para deducir la presente acci&oacute;n, ya sea que al bien pretendido en autos se lo califique como propio o ganancial.-</p>
<p>Al deducir su demanda el actor sostiene que el inmueble es de car&aacute;cter propio, lo que resulta concordante con la regla seg&uacute;n la cual se reputar&aacute;n propios los bienes adquiridos con posterioridad a la disoluci&oacute;n de la sociedad conyugal (cfr. art. 1.271 C.C.). En este caso puede consider&aacute;rselo as&iacute;, tomando en cuenta que la escritura de compra del bien es fechada el d&iacute;a 19/01/1.996 y que para esa &eacute;poca el actor ya era viudo de su primera esposa, Violeta Norma Pantoja.-</p>
<p>Sin embargo, la Juez A quo se introduce tambi&eacute;n en el an&aacute;lisis de la legitimaci&oacute;n activa del Sr. Ceballos para el caso de considerar que el bien participe del car&aacute;cter ganancial, en tanto fue denunciado como integrante del acervo hereditario de los autos n&deg; 28.268 caratulados: "Pantoja, Violeta Norma p/ suc.".-</p>
<p>En este supuesto, la sentenciante tambi&eacute;n concedi&oacute; legitimaci&oacute;n activa al Sr. Hugo Nelson Ceballos en tanto que, durante el estado de "indivisi&oacute;n postcomunitaria" en la que se encontrar&iacute;a el bien desde la disoluci&oacute;n del r&eacute;gimen de comunidad y hasta su partici&oacute;n, le son aplicables las reglas de la indivisi&oacute;n hereditaria, situando al actor en la posici&oacute;n de un "heredero". Y en ese caso, conforme el art&iacute;culo 3.450 del C&oacute;digo Civil, cualquier heredero puede reivindicar la totalidad de la cosa.-</p>
<p>A la misma conclusi&oacute;n arriba, a&uacute;n en el caso de calificar la participaci&oacute;n del actor en la indivisi&oacute;n postcomunitaria como la derivada de un "condominio", en tanto considera que cualquier cond&oacute;mino se encuentra facultado a reivindicar la totalidad de la cosa en la que tiene su parte indivisa (cfr. interpretaci&oacute;n gramatical del art&iacute;culo 2.679 del C&oacute;digo Civil, ratificado por el art&iacute;culo 2.251 del C&oacute;digo Civil y Comercial de la Naci&oacute;n, actualmente vigente).-</p>
<p>2.- Una vez descartada la defensa de falta de legitimaci&oacute;n activa, la Juez de Primera instancia atribuye legitimaci&oacute;n pasiva a la demandada Felisa Jes&uacute;s Orozco, en cuanto esta reconoce su condici&oacute;n de tenedora precaria del inmueble reivindicado, la titularidad del dominio en cabeza del actor, y no logra acreditar la existencia de ning&uacute;n otro derecho real o personal que legitime su ocupaci&oacute;n.-</p>
<p>En ejercicio de las facultades conferidas por el art&iacute;culo 46 inc. 9 del C.P.C., la sentenciante califica el argumento defensivo de la demandada como el ejercicio de un supuesto derecho de retenci&oacute;n, derivado de las compensaciones que esta reclama en los autos n&deg; 41.646 por atribuci&oacute;n de vivienda conyugal y compensaci&oacute;n econ&oacute;mica.-</p>
<p>Consider&oacute; que &eacute;sta posici&oacute;n de la demandada no resultaba admisible, en tanto que la referida pretensi&oacute;n atributiva del hogar conyugal y de la compensaciones econ&oacute;micas que tramita bajo los autos n&deg; 41.646 no ha sido instada de manera regular, habida cuenta que dicha causa fue iniciada en fecha 3/10/2.016, y que a la fecha de la sentencia a&uacute;n no se ha corrido traslado de la demanda.-</p>
<p>As&iacute;, en la medida que se trata de cuestiones que deben ser resueltas por el Juez de Familia competente, de convalidarse la permanencia en el ejercicio de este derecho de retenci&oacute;n (que se manifiesta en la ocupaci&oacute;n de inmueble por parte de la demandada), su subsistencia quedar&iacute;a sujeta a su s&oacute;lo arbitrio, dependiendo del momento en que esa parte decida encauzar adecuadamente la cuesti&oacute;n relativa a la liquidaci&oacute;n de su sociedad conyugal.-</p>
<p>Por estas razones, la juez de Grado Inferior decidi&oacute; hacer lugar al planteo reivindicatorio deducido en autos.-</p>
<p>3.- Finalmente, el a quo decidi&oacute; rechazar la pretensi&oacute;n resarcitoria de la parte actora, en tanto ella no aleg&oacute; ni prob&oacute; en qu&eacute; consiste el da&ntilde;o sufrido ni la extensi&oacute;n que le atribuye.-</p>
<p>II.- Que al expresar sus agravios, la recurrente solicita la revocaci&oacute;n de la sentencia en todas sus partes, atribuy&eacute;ndole groseros errores en la apreciaci&oacute;n de prueba decisiva para la causa.-</p>
<p>1.- En relaci&oacute;n a la falta de legitimaci&oacute;n activa, sostiene que la sentenciante incurre en el error de considerar que el actor se presenta como heredero, cuando, de las constancias de la causa, resulta que &eacute;l lo ha hecho por derecho propio, y as&iacute; resulta de cada una de las ratificaciones formuladas a lo largo de la tramitaci&oacute;n de la causa y del propio escrito de demanda.-</p>
<p>Sin embargo, de las pruebas arrimadas a la causa resulta que el bien objeto de la litis fue denunciado como integrante del acervo hereditario de Violeta Norma Pantoja, difunta esposa del actor. As&iacute;, en los autos n&deg; 28.268 donde se tramita el correspondiente sucesorio, el actor solicit&oacute; autorizaci&oacute;n judicial para demandar por reivindicaci&oacute;n, la cual le fue expresamente denegada, y fue como administrador de dicha sucesi&oacute;n que emplaz&oacute; a la demandada para que desocupara el inmueble en cuesti&oacute;n.-</p>
<p>Concretamente considera la parte apelante, que el actor dedujo la presente demanda en violaci&oacute;n a una orden judicial. Sostiene que el actor no pudo demandar por s&iacute;, tal como lo hizo, en tanto que detenta el car&aacute;cter de administrador del sucesorio de su anterior esposa, y el tribunal por ante quien tramita esa causa, expresamente, le deneg&oacute; la autorizaci&oacute;n para promover la presente demanda, en ausencia total de la conformidad de los otros coherederos.-</p>
<p>2.- Por otra parte, la recurrente atribuye a un yerro interpretativo de la sentenciante de Primera Instancia, en tanto que, aun cuando no se haya corrido traslado de la demanda en la causa donde se ventila la atribuci&oacute;n del hogar conyugal y las compensaciones, la resoluci&oacute;n que se adopte en relaci&oacute;n a esas cuestiones deviene fundamental para la suerte del inmueble.-</p>
<p>Siguiendo un razonamiento inverso al del A quo, la apelante sostiene que, de haberse acreditado un avance m&aacute;s r&aacute;pido de aquella causa, se hubiese rechazado la presente demanda, lo que a su juicio resulta il&oacute;gico e irracional, no s&oacute;lo por cuanto este avance no depende de la actuaci&oacute;n de la Sra. Orozco (por su car&aacute;cter de lega), sino tambi&eacute;n por sus consecuencias irreversibles, en el caso de que el tribunal de Familia se pronunciase en sentido favorable a su procedencia.-</p>
<p>Entonces, es por la eventual existencia de sentencias contradictorias (respecto de la que pudiese dictarse en los autos n&deg; 41.646 seguidos por "atribuci&oacute;n del hogar conyugal y recompensas"), que la recurrente sostiene la existencia de litis pendencia por conexidad impropia, y por esta raz&oacute;n entiende que corresponde disponer el rechazo de la presente demanda.-</p>
<p>III.- Que al contestar los agravios, la parte apelada solicit&oacute; la deserci&oacute;n del recurso por deficiente t&eacute;cnica recursiva, en tanto considera que la expresi&oacute;n de los mismos no constituye una expresi&oacute;n jur&iacute;dica completa y autosuficiente que contenga un an&aacute;lisis razonado y cr&iacute;tico de la resoluci&oacute;n impugnada.-</p>
<p>IV.- Que a fs. 286 brinda su dictamen el Ministerio P&uacute;blico Fiscal, quien aconseja el rechazo de la excepci&oacute;n de litis pendencia, en tanto que considera que no puede tenerse por configurado el presupuesto relativo a la existencia de un "proceso pendiente", habida cuenta que, al momento de contestar la demanda, la accionada a&uacute;n no hab&iacute;a promovido el proceso incidental dirigido a obtener la atribuci&oacute;n del hogar conyugal.-</p>
<p>V.- Que a fin de esclarecer el sentido el presente voto, corresponde anticipar el rechazo del recurso de apelaci&oacute;n en trato, de conformidad a los argumentos que a continuaci&oacute;n se exponen.-</p>
<p>1.- Tal como quedan planteados los agravios, en primer lugar debe abordarse el tratamiento del pedido de deserci&oacute;n del recurso formulado por la parte apelada.-</p>
<p>Este Tribunal, en su anterior composici&oacute;n, ha entendido que "(...) la expresi&oacute;n de agravios, para merecer el nombre de tal, debe consistir en una cr&iacute;tica concreta y razonada de los fundamentos de la sentencia, en la que se demuestre punto por punto la existencia de errores de hecho o de derecho en que pudiera haber incurrido el juzgador, o las omisiones, defectos, vicios o excesos que pueda contener, no pudiendo calificarse como agravios las simples expresiones reiterativas de argumentaciones antes vertidas en similares t&eacute;rminos en la primera instancia del proceso y que han sido desechadas por el juez con fundamentos no contradichos por el recurrente. La instancia de Alzada requiere el enjuiciamiento del fallo por parte del recurrente, quien es quien tiene la disponibilidad y medida del recurso. Por ello, el simple disentir con el pronunciamiento dictado, discrepando con la interpretaci&oacute;n dada y sin fundamentar la oposici&oacute;n o sin dar bases jur&iacute;dicas a un distinto punto de vista no es expresar agravios..." (cfr. sentencia dictada en autos n&deg; 151.701/13.027, caratulados "Leguiza &Aacute;lvarez Jos&eacute; Antonio c/ Sosa Alejandro y ots. p/ Da&ntilde;os y Perjuicios" de fecha 16/11/2.012).-</p>
<p>Sin embargo, tambi&eacute;n se tiene dicho que "(...) a fin de analizar el cumplimiento de dichos extremos, este Tribunal no es estricto por varios motivos, entre ellos, por razones de econom&iacute;a procesal - ya que el Superior Tribunal de la Provincia ha marcado esta l&iacute;nea de pensamiento -, para no coartar el ejercicio del derecho constitucional de defensa y, fundamentalmente, para dejar en claro el sustento jur&iacute;dico y axiol&oacute;gico de las decisiones tomadas.-</p>
<p>De todos modos no puede dejar de destacarse la importancia de cumplir m&iacute;nimamente con la previsi&oacute;n legal, cuesti&oacute;n que va unida al desempe&ntilde;o profesional como pilar fundamental del desarrollo &aacute;gil del proceso y del ejercicio del derecho constitucional de defensa que asiste a las partes que representan con miras a obtener la mejor soluci&oacute;n del caso" (cfr. sentencia dictada en autos n&deg; 51.776/86.629 "Guti&eacute;rrez Nicol&aacute;s &Aacute;ngel c/ Naci&oacute;n Seguros S.A. p/ Cues. Deriv. Contratos de Seguro" del 8/3/2.016).-</p>
<p>A la luz del criterio esbozado corresponde rechazar el pedido de deserci&oacute;n formulado por la actora apelada, en tanto no se advierten razones de suficiente magnitud que justifiquen una declaraci&oacute;n en el sentido pretendido, en tanto basta la existencia de un m&iacute;nimo de agravio para que la instancia quede abierta y donde la duda sobre la insuficiencia de la expresi&oacute;n de agravios no autoriza a declarar desierto el recurso.-</p>
<p>2.- Superada la cuesti&oacute;n de la deserci&oacute;n, corresponde abordar el tratamiento del agravio relativo a la falta de legitimaci&oacute;n sustancial activa que la parte apelante le endilga a la actora.-</p>
<p>De una atenta lectura de la sentencia impugnada, resulta que, claramente, la Juez A quo dio adecuado y exhaustivo tratamiento a la cuesti&oacute;n relativa a la legitimaci&oacute;n de la parte actora, cuyos argumentos este tribunal comparte.-</p>
<p>Tan es as&iacute; que en el desarrollo de sus consideraciones agot&oacute; todas las posibles condiciones en las que pudiera encontrarse comprendido el actor en relaci&oacute;n al bien objeto de la presente reivindicaci&oacute;n; y en cada una ellas, &eacute;l resulta suficientemente legitimado para la promoci&oacute;n de la causa.-</p>
<p>Entonces, si bien el sentenciante no explicit&oacute; en su an&aacute;lisis la referencia a todos los elementos probatorios obrantes en la causa (cuesti&oacute;n por dem&aacute;s innecesaria), lo cierto es que en su discurrir argumental (considerando IV, p&aacute;gs. 237 vta., 238 y vta.), la juez A quo analiz&oacute; exhaustivamente las circunstancias seg&uacute;n las cuales, a&uacute;n atribuy&eacute;ndole al bien naturaleza ganancial, el actor se encuentra suficientemente legitimado para promover, por su propio derecho, la presente demanda. Este an&aacute;lisis fue rese&ntilde;ado en el considerando II punto 1 de la presente resoluci&oacute;n y a dichos t&eacute;rminos corresponde remitirse.-</p>
<p>Por otra parte, no es cierto que el juez del proceso sucesorio donde el actor denuncia el car&aacute;cter ganancial del inmueble, haya prohibido al actor la deducci&oacute;n de la presente demanda. Por el contrario, de las constancias de los autos n&deg; 28.268 caratulados: "Pantoja, Violeta Norma p/ sucesi&oacute;n" (fs. 70) resulta que dicho tribunal se limit&oacute; a rechazar el pedido de autorizaci&oacute;n formulado por el administrador de la sucesi&oacute;n (aqu&iacute; actor, Hugo Nelson Ceballos), en tanto que, mediando ya una sentencia declaratoria de herederos y no habi&eacute;ndose manifestado oposici&oacute;n o disconformidad de alguno de ellos, no se configuran los presupuestos que vuelven procedente el otorgamiento de dicha autorizaci&oacute;n judicial (cfr. art. 341 y 342 del C.P.C.).-</p>
<p>Por esta raz&oacute;n es que el juez del sucesorio se limit&oacute; a denegar el pedido de autorizaci&oacute;n por no darse los presupuestos que la habilitan, pero el contenido de esa resoluci&oacute;n no puede ser interpretado como una prohibici&oacute;n a la promoci&oacute;n de la presente demanda.-</p>
<p>Queda claro que, en el caso planteado en autos, la titularidad de este derecho real de dominio en cabeza del actor no ha sido discutida en forma directa por la demandada, ya sea que le corresponda en forma exclusiva (tal el caso de considerar que el inmueble le corresponde como bien propio) o como integrante de la indivisi&oacute;n postcomunitaria a la que se encuentran sometidos los bienes integrantes de la ganancialidad derivada del matrimonio de Ceballos con su primera esposa (Sra. Pantoja).-</p>
<p>Por lo tanto, los agravios de la parte recurrente dirigidos a cuestionar la legitimaci&oacute;n activa del Sr. Hugo Nelson Ceballos no tienen la entidad suficiente para conmover la estructura argumental de la sentencia de grado, por lo tanto deben ser rechazados.-</p>
<p>3.- La misma suerte debe correr el agravio relativo a la existencia de litis pendencia, en relaci&oacute;n a los autos n&deg; 41.646/2 caratulados: "OROZCO, Felisa Jes&uacute;s c/ CEBALLOS, Hugo Nelson p/ atribuci&oacute;n del hogar conyugal y compensaciones econ&oacute;micas", iniciados en fecha 6/10/2.016.</p>
<p>En primer lugar, cabe decir que la cuesti&oacute;n es introducida por la apelante de modo formal reci&eacute;n en esta instancia, lo cual resulta extempor&aacute;neo e improcedente por ser la presente una instancia revisora. En efecto, si bien la existencia de aquel proceso y los temas planteados fueron se&ntilde;alados por la apelante, la defensa no fue planteada expresamente.</p>
<p>De todos modos, la cuesti&oacute;n tampoco podr&iacute;a prosperar. "Cabe hablar de litispendencia, en sentido propio o por identidad, cuando existe otro proceso pendiente entre las mismas partes, en virtud de la misma causa y por el mismo objeto, es decir, frente a la coexistencia de dos pretensiones cuyos elementos son id&eacute;nticos" (s/Lino Palacio, citado por Miguel Risso Patr&oacute;n en su comentario al art&iacute;culo 173 en la obra "C&oacute;digo Procesal Civil de Mendoza"- Coord. por Horacio Gianella; 1&deg; ed.; L. L.; Buenos Aires; 2.009; tomo II, p&aacute;g. 103).-</p>
<p>Tal como lo sostuvo el Ministerio P&uacute;blico Fiscal en su dictamen, no se configura en autos este supuesto de litis pendencia desde las actuaciones iniciadas por la parte demandada con el prop&oacute;sito de definir la atribuci&oacute;n del hogar conyugal y las compensaciones fue promovida despu&eacute;s de formular la contestaci&oacute;n de la presente demanda (concretamente, de las constancias de autos resulta que la contestaci&oacute;n fue presentada el d&iacute;a 27/9/16, en tanto que la demanda por atribuci&oacute;n del hogar conyugal y compensaci&oacute;n econ&oacute;mica fue presentada el d&iacute;a 6/10/16), y sobre todo desde que en ellas no se encuentra presente la triple identidad necesaria para la procedencia de la excepci&oacute;n en el sentido analizado.-</p>
<p>Sin embargo, de los t&eacute;rminos en los que se ha manifestado los agravios del apelante se desprende que su excepci&oacute;n se encuentra fundada en la conexidad que predica de ambas causas.-</p>
<p>"En sentido impropio, o por conexidad, la litispendencia no supone la triple identidad de elementos entre las pretensiones sino la mera conexi&oacute;n entre la causa o el objeto de aqu&eacute;llas y la posibilidad de que la sentencia que recaiga sobre una de ellas produzca efectos de cosa juzgada respecto de la otra" (op. cit., p&aacute;g. 104).-</p>
<p>En este otro sentido, el Tribunal entiende que tampoco puede prosperar la excepci&oacute;n intentada, en tanto no se constata en el objeto de ambos procesos la existencia de una conexidad medular capaz de determinar el riesgo de pronunciamientos contradictorios, habida cuenta de la diferente naturaleza de los derechos en juego en cada uno de ellos.-</p>
<p>En palabras de la Dra. Marina Mariani de Vidal: "como el derecho real es oponible erga omnes, la acci&oacute;n real se dirige contra el que posee la cosa o contra cualquiera que lo viole, mientras que siendo el derecho personal relativo, la acci&oacute;n que lo protege s&oacute;lo podr&aacute; ejercitarse contra quien se oblig&oacute; al cumplimiento de la prestaci&oacute;n que se reclama" ("Derechos Reales"; V&iacute;ctor P. Zaval&iacute;a S.A.; Buenos Aires; a&ntilde;o 2.004, tomo 3, p&aacute;g. 389/90).-</p>
<p>T&eacute;ngase presente que el objeto de una acci&oacute;n reivindicatoria intentada tiene como prop&oacute;sito la tutela del derecho real de dominio en relaci&oacute;n al inmueble que habita la demandada y que el actor considera vulnerado en tanto ella se resiste a devolv&eacute;rselo. Por su parte, en el proceso por atribuci&oacute;n del hogar conyugal y compensaciones econ&oacute;micas se pretende ventilar las consecuencias patrimoniales derivadas del divorcio vincular que puso fin al v&iacute;nculo matrimonial del actor y la demandada.</p>
<p>Este reconocimiento judicial de la existencia y contenido de los derechos personales que puedan asistir a la demandada, como derivaci&oacute;n del proceso de liquidaci&oacute;n del r&eacute;gimen de comunidad de ganancias que los uni&oacute; mientras dur&oacute; su v&iacute;nculo matrimonial, en contra de Hugo Nelson Ceballos, deber&aacute; ser tramitado en el &aacute;mbito de la Justicia de Familia (y no ante el fuero Civil), tal como lo se lo ha insinuado al promover una demanda con este prop&oacute;sito, aunque dicha causa no haya alcanzado un grado de desarrollo considerable.-</p>
<p>Como puede verse, el esclarecimiento del contenido y alcance de los derechos personales que puedan asistir a la demandada en contra del actor, en el marco de la liquidaci&oacute;n del r&eacute;gimen de comunidad de ganancias al que se encontraban sujetos mientras dur&oacute; su v&iacute;nculo matrimonial, en nada obstaculiza el dictado de la sentencia del presente proceso reivindicatorio en tanto declara la existencia de un derecho real y condena a quien lo vulnera a respetarlo, habida cuenta que no existe riesgo de que la sentencia a dictarse en uno de ellos haya de producir cosa juzgada en el otro y que ellos deben sustanciarse en tribunales de diferente fuero (cfr. arts. 42 y 98 del C.P.C.).-</p>
<p>En dicha situaci&oacute;n, no puede este Tribunal abordar el tratamiento de las cuestiones relativas a las recompensas pretendidas por la demandada, ya que por el propio objeto de la presente demanda, ello configurar&iacute;a no s&oacute;lo una violaci&oacute;n al principio constitucional de leg&iacute;tima defensa (cfr. art. 18 de la Constituci&oacute;n Nacional), en tanto coloca al actor en la necesidad de contestar cuestiones que no han sido planteadas, sino que son temas propios de la causa seguida por ante el juzgado de familia interviniente en el divorcio determinante de la extinci&oacute;n de la comunidad integrada por los aqu&iacute; contendientes (cfr. art. 475 inc. c) del C.C.C.N.).-</p>
<p>Por estas razones tampoco puede admitirse el agravio relativo a la excepci&oacute;n de litis pendencia por conexidad.-</p>
<p>En consecuencia, en tanto no se admiten los agravios formulados por la parte apelante, corresponde disponer el rechazo del recurso. As&iacute; voto.-</p>
<p>Sobre la misma cuesti&oacute;n, las Dras. Cecilia Landaburu y Mar&iacute;a Luz Coussirat adhieren al voto que antecede.-</p>
<p>SOBRE LA SEGUNDA CUESTI&Oacute;N, LA DRA. BEATRIZ MOUREU DIJO:</p>
<p>Que atento el resultado de la cuesti&oacute;n precedente, corresponde que las costas de la presente instancia sean soportadas por la parte demandada apelante, por resultar vencida (cfr. art. 35 y 36 inc. I del C.P.C.C. y T.), debiendo diferirse la regulaci&oacute;n de los honorarios correspondientes hasta tanto se haya practicado la regulaci&oacute;n correspondiente a los de Primera Instancia.-</p>
<p>Sobre la misma cuesti&oacute;n, las Dras. Cecilia Landaburu y Mar&iacute;a Luz Coussirat adhieren al voto que antecede.-</p>
<p>Con lo que se dio por terminado el Acuerdo, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>VISTO:</p>
<p>El m&eacute;rito que resulta del Acuerdo que antecede, el Tribunal</p>
<p>RESUELVE:</p>
<p>I.- Rechazar el recurso de apelaci&oacute;n deducido a fs. 244 por la demandada Felisa Jes&uacute;s Orozco en contra de la sentencia de fs. 234/40.-</p>
<p>II.- Imponer las costas de la presente Instancia a la recurrente vencida.-</p>
<p>III.- Diferir la regulaci&oacute;n de los honorarios correspondientes hasta tanto sean practicados los de Primera Instancia.-</p>
<p>NOTIF&Iacute;QUESE y BAJEN.-</p>
<p>DRA. BEATRIZ MOUREU - DRA. CECILIA LANDABURU - DRA. MARIA LUZ COUSSIRAT.</p>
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
