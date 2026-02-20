<?php
include("../funciones/ip.php");
$edi="laley";
$Ip = getRealIpAddr();
//$Ip=1;
switch($edi){
	case "actualidad": $web="http://www.actualidadjuridica.com.ar"; break;
	case "eldial": $web="https://www.eldial.com"; break;
	case "erreius": $web="https://www.erreius.com/"; break;
	case "ij": $web="https://ar.lejister.com/index.php"; break;
	case "laley": $web="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1"; $mas=""; break;
	case "microjuris": $web = "http://ar.microjuris.com"; break;
	case "rubinzal": $web="http://www.rubinzalonline.com.ar"; break;
}//end switch
if($Ip==""){header("Location: $web"); exit; }

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Taranto</title>
<link href="/fallos/css/tablas.css" rel="stylesheet" type="text/css"/>
<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; font-size:14px; }

body{width:99%; margin:5px auto; border:1px solid #000; }

#contenedor{
margin:1px; 
border:1px solid #CCCCCC;
background-color:#FFFFFF;
color:#000000;
}

#descarga{
margin:0;
padding:5px 15px;
text-align:right;
/*border-top:6px solid #1E9DD0;
background-color:#1881AB;
*/
border-top:6px solid #666666;

background-color:#FF8000;
color:#FFFFFF;
}

#div.vetexto{
/*font-size:87.5%;*/
padding:20px;
text-align:justify;
border-top:0px solid #CCCCCC;
background-color:#FFFFFF;
}

#pie{
text-align:right;
font-size:68.8%;
padding:5px;}

div.cuadro{border:1px solid #ccc; width:90%; margin:20px auto; }
table{border:0px solid #000; width:100%; }

table tbody tr td{text-align:center; font-size:13px;
padding:2px 1px; border:1px solid #CCC; line-height:115%; border-bottom:0;}


#datos, #sumarios, #fallo, #hechos, #resolucion{padding:15px 4%; }
p{text-align:justify; }

p.origen{color:#FF8000; font-weight:bold; text-transform:uppercase; font-size:143%; padding:10px 0;  }
p.caratula{color:000000; font-weight:bold; text-transform:uppercase; font-size:120%; line-height:130%; padding:10px 0; }
p.editorial{color:#00000; font-weight:bold; padding:10px 0; font-size:120%; }
#fallo p/*, #sumarios p*/{line-height:150%; margin:2em 0; }
#datos p label{color:#999999; font-size:12px; font-weight:bold; }
#datos p a{color:#1881AB; font-size:inherit; font-weight:bold; }
div.tit{text-align:center; background-color:#1881AB; color:#FFFFFF; padding:5px 0; width:90%; margin:20px auto;  border:1px solid #1881AB; }
b{font-weight:bold; font-size:inherit; }

tr.encabeza{color:#0E4961; background-color:#E2E7E9;}
tr.encabeza td{padding:7px 0; border-bottom:0; }


p.tit{padding:5px 10px; color:#FFFFFF; }
p.txt{padding:10px; }
.subcr a{padding:10px; color:#FFFFFF; }

#resolucion p.tit{padding:10px; margin-bottom:10px; font-weight:bold; }
html body div#contenedor div#resolucion p{padding:5px; line-height:140%; }

#resolucion p.tit{color:#000000; font-size:120%; }
div div.subcolumns{background-color:#FFA200; }
.subcolumns .c10r .subcr a{cursor:pointer; }
</style>
</head>

<body>
<div id="contenedor">
	<div id="descarga">BIBLIOTECA MART&Iacute;N ZAPATA</div>
	<div id="datos">
		<p class="origen">C&aacute;mara 2a del Trabajo de Mendoza</p>
	   	<p class="caratula">Taranto Montoya, Erika Romina c. Fundaci&oacute;n San Andr&eacute;s s/ despido <br>
   	    &bull; 05/02/2019 </p>
		<p class="editorial">Thomsom Reuters - La Ley - Cita Online: AR/JUR/184/2019 </p>
	
		<p><br></p>
		<p><label>Voces:</label> 
		DESPIDO INDIRECTO - INJURIA LABORAL - REGISTRACION LABORAL</p>	
  </div>
  
  <div id="hechos" >
  	<div id="phechos" class="subcolumns">
		<div class="c90l"><p class="tit">HECHOS</p></div>
		<div class="c10r"><div class="subcr"><a id="ahechos" class="barra" onClick="cbiaVer(this.id)">[-]</a></div></div>
	</div>
   	<p class="txt" id="dhechos">Una trabajadora comprob&oacute; que la fecha de ingreso registrada laboralmente no se correspond&iacute;a con aquella en la que realmente hab&iacute;a comenzado a prestar servicios para su empleadora. Se consider&oacute; despedida, y el juez, decret&oacute; su distracto, como ajustado a derecho.</p>
  </div>
  
  <div id="sumarios">
	<div id="psumari" class="subcolumns">
		<div class="c90l"><p class="tit">SUMARIOS</p></div>
		<div class="c10r"><div class="subcr"><a id="asumari" class="barra" onClick="cbiaVer(this.id)">[-]</a></div></div>
	</div>
	<div id="dsumari">
		<p class="txt">1 - La situaci&oacute;n de despido indirecto en que se coloc&oacute; la actora luce ajustada a derecho, dado que se acredit&oacute; mediante el testimonio de un compa&ntilde;ero de trabajo -no cuestionado por la accionada- y por la facturaci&oacute;n de aquella exclusivamente a la demandada, que prest&oacute; servicios anteriormente a la fecha registrada laboralmente; m&aacute;xime si la reclamante, mediante emplazamientos, dio la oportunidad a la accionada de corregir tales incumplimientos contractuales.</p>
	</div>
  </div>
  
  <div id="resolucion">
  	<p class="tit">TEXTO COMPLETO</p>
	
    <p><strong>2&ordf; Instancia</strong>.- Mendoza, febrero 5 de 2019. </p>
<p><em>Resulta:</em> </p>
<p>A fs. 48/66 interpone demanda por intermedio de apoderada la Sra. Erika Romina Taranto Montoya, en contra de la Fundaci&oacute;n San Andr&eacute;s; a fin de obtener el cobro de $133.258,81; o lo que en m&aacute;s o en menos resulte de las pruebas, con m&aacute;s costas e intereses legales hasta el efectivo pago; y la entrega de las constancias de pago de aportes previsionales y de la certificaci&oacute;n de servicios que prescribe el art. 80, LCT. Relata que la actora se desempe&ntilde;&oacute; para la demandada, en forma permanente y continuada, como &ldquo;Kinesi&oacute;loga&rdquo;, remunerada mensualmente por una suma fija y constante; cumpliendo una jornada laboral diaria predeterminada por la accionada, atendiendo en forma habitual y continuada &uacute;nicamente a los pacientes asignados por la Fundaci&oacute;n, en su propio establecimiento de calle Julio A. Roca 683 de Ciudad, con el instrumental, documentaci&oacute;n, ropa de trabajo y logos provistos por la demandada, cumpliendo &oacute;rdenes e instrucciones recibidas de la accionada a trav&eacute;s de sus directivos y superiores; comenzando a trabajar el 23/09/2009, haci&eacute;ndolo hasta el 05/07/2013 en que se consider&oacute; despedida. Precisa que cumpli&oacute; una jornada laboral, primero de 16 a 20 hs. de lunes a viernes, y una o dos guardias mensuales los s&aacute;bados. Que desde el 2010 trabaj&oacute; de 14.00 a 20.00 hs. de lunes a viernes con una o dos guardias mensuales, m&aacute;s ateneos y otras actividades los d&iacute;as s&aacute;bados, marcando su ingreso y salida en los sistemas de control implementados por la empleadora. Argumenta que la accionada incurri&oacute; en fraude laboral al procurar tapar la relaci&oacute;n laboral con contratos no laborales como el de locaci&oacute;n de servicios. Destaca que luego de numerosos reclamos de la actora, la accionada registr&oacute; la relaci&oacute;n laboral, en la categor&iacute;a de Kinesi&oacute;loga de planta y con ingreso el 01/03/2012, omitiendo los dos a&ntilde;os y cinco meses de antig&uuml;edad acumulados. Que cansada de esperar la correcci&oacute;n de su registraci&oacute;n, la actora remiti&oacute; emplazamiento en fecha 24/05/2013, para que en treinta d&iacute;as se corrigiera su fecha de ingreso, y tambi&eacute;n para la entrega de los certificados de trabajo y aportes; y en 72 hs. le fueran canceladas las diferencias de remuneraciones y los sueldos completos de febrero y abril 2013, adicionales y dem&aacute;s conceptos adeudados, bajo apercibimiento de considerarse despedida. Que en fecha 10/06/2013, la actora remiti&oacute; un nuevo emplazamiento, rechazando t&eacute;rminos de la CD de fecha 30/05/2013 de la demandada; ratificando los t&eacute;rminos de su anterior emplazamiento, conminando, a su vez, al pago de las remuneraciones de mayo 2013, tambi&eacute;n bajo apercibimiento de considerarse despedida. Que, ante el silencio de la empleadora, con fecha 05/07/2013 la actora comunic&oacute; que se consideraba despedida. Argumenta sobre las causales que motivaron el despido indirecto. Practica liquidaci&oacute;n. Ofrece pruebas. Funda en derecho. </p>
<p>A fs. 77/79, comparece por intermedio de apoderado y contesta demanda la Fundaci&oacute;n San Andr&eacute;s. Niega de manera general y en particular cada uno de los hechos invocados por la actora en la demanda. Reconoce que la misma se vincul&oacute; laboralmente con su mandante, pero ingresando el 01/03/2012 en la categor&iacute;a de Kinesi&oacute;loga. Afirma que durante la relaci&oacute;n laboral se cumpli&oacute; cabalmente con el CCT y la LCT, que nunca se realizaron horas extras que no se abonaran y que tampoco la actora se desempe&ntilde;ara como coordinadora y/o jefe de ninguna &aacute;rea. Sostiene que repentinamente la actora remiti&oacute; el TCL de fecha 22/03/2013 emplazando a rectificar registraci&oacute;n laboral; lo que fue negado por su parte, dado que la misma fue dada de alta desde su fecha de ingreso. Que present&oacute; certificados m&eacute;dicos por cuadro de angustia y trastorno de &aacute;nimo, pero la misma no cumpli&oacute; con el control dispuesto por la empresa en el marco del art. 210, LCT. Afirma que no puede invocarse como causal del despido indirecto la falta de pago de los haberes de mayo 2013 atento a que los mismos fueron pagados mediante transferencias bancarias. Impugna liquidaci&oacute;n, plantea prescripci&oacute;n de las diferencias salariales. Ofrece pruebas. </p>
<p>A fs. 84/95 la actora responde el traslado conferido y solicita sustanciaci&oacute;n y la admisi&oacute;n de pruebas; lo cual es resuelto mediante auto que obra a fs. 98. </p>
<p>A fs. 336/341 corre agregada la pericial contable. </p>
<p>A fs. 354 se fija fecha de audiencia de vista de causa, la que tuvo lugar a fs. 357, compareciendo la parte, desistiendo de la absoluci&oacute;n de posiciones ofrecidas, absolviendo posiciones la actora, y tom&aacute;ndose declaraci&oacute;n al testigo presente; manifestando su conformidad para que se dicte sentencia con los elementos probatorios arrimados a la causa, llam&aacute;ndose los autos para sentencia (fs. 357). </p>
<p>De conformidad con lo dispuesto en el art. 69 del C.P.L. el tribunal se plantea las siguientes cuestiones a resolver: </p>
<p>&iquest;1&ordf; Existencia de la relaci&oacute;n laboral? &iquest;2&ordf; Procedencia de los rubros reclamados? &iquest;3&ordf; Costas? </p>
<p>1&ordf; cuesti&oacute;n. - El doctor <em>Gabutti</em> dijo: </p>
<p>I. En lo que respecta al v&iacute;nculo laboral alegado por la actora esta primera cuesti&oacute;n debe ser contestada afirmativamente, en tanto no resulta materia integrante de la <em>litis</em>, dado el reconocimiento expreso de la demandada de la relaci&oacute;n laboral invocada, en oportunidad de responder demanda, (art. 168, ap. I del CPC y art. 108 del CPL); no obstante lo cual la misma tambi&eacute;n resulta corroborada con el texto de las misivas que previamente se cursaron las partes (fs. 40/44), y de los recibos de haberes y dem&aacute;s documentaci&oacute;n laboral acompa&ntilde;ada a fs. 167/219 por la demandada; por lo que se concluye que el v&iacute;nculo alegado encuadra en lo normado por los arts. 21, 22, 23 y concordantes de la LCT, debiendo tenerse por cumplido lo dispuesto en el art. 45 "in fine" del CPL. As&iacute; voto. </p>
<p>2&ordf; cuesti&oacute;n. - El doctor <em>Gabutti</em> dijo: </p>
<p>I. Seg&uacute;n la versi&oacute;n de los hechos que cada una de las partes expuso en sus respectivas presentaciones de demanda y contestaci&oacute;n, resulta controvertido la fecha de ingreso alegada por la actora, quien invoca haberse desempe&ntilde;ado desde el 23/09/2009 ingresando a prestar servicios como Kinesi&oacute;loga, alegando que desde esa fecha y hasta la registraci&oacute;n de la relaci&oacute;n laboral debi&oacute; extender recibos por sus servicios en el marco de un contrato de locaci&oacute;n de servicios; y por otra parte la demandada limita su postura a manifestar que la actora ingres&oacute; y fue registrada desde su alta la que sit&uacute;a en fecha 01/03/2012. Tambi&eacute;n integra la materia a resolver la legitimidad del despido indirecto decidido por la trabajadora. </p>
<p>a.- Reiteradamente, este Tribunal ha sostenido que el contrato de trabajo es un contrato realidad, lo cual significa que ante una cuesti&oacute;n controvertida debe primar lo que en realidad sucedi&oacute; en los hechos a las constancias formales que el empleador est&aacute; obligado legalmente a implementar; las que, en un principio, no gozan de plena veracidad al ser instrumentadas unilateralmente, por lo que se admite puedan ser contradichas y desvirtuadas por otros medios de prueba. </p>
<p>Efectivamente, la actora sostuvo en su demanda haberse desempe&ntilde;ado para la demandada desde el 23/09/2009, en la categor&iacute;a de &ldquo;kinesi&oacute;loga&rdquo; del CCT 107/75, cuya aplicaci&oacute;n &eacute;sta no cuestion&oacute;; en tanto por otro lado aleg&oacute; que la fecha de ingreso fue la registrada el 01/03/2012, afirmando haberle abonado sus remuneraciones en forma completa con apego a la escala salarial correspondiente. </p>
<p>Con relaci&oacute;n a ello corresponde analizar, en primer lugar, el testimonio rendido en la audiencia de vista de causa, a fin de verificar si con el mismo se demuestra la versi&oacute;n de la demanda, de manera suficientemente convincente como para desplazar los datos registrados laboralmente. </p>
<p>a.- En efecto, en lo que a la fecha de ingreso de la actora se refiere, el testigo O. V. L., quien sostuvo haber sido compa&ntilde;ero de trabajo de la misma en la entidad demandada, dijo que &eacute;l ingres&oacute; en el a&ntilde;o 2005 y que la actora lo hizo desde el 2009. Interrogado respecto de las tareas desempe&ntilde;adas por la misma, &eacute;ste precis&oacute; con detalle las funciones cumplidas por la trabajadora, recalcando que se trabajaba bajo &oacute;rdenes y supervisi&oacute;n de los directivos de la Fundaci&oacute;n, como tambi&eacute;n que solo se atend&iacute;an pacientes que concurr&iacute;an a la misma y no particulares de cada terapeuta. Asimismo, aport&oacute; que los diagramas y planificaci&oacute;n de trabajo se hac&iacute;a por parte de la demandada, y que utilizaban ropa con identificaci&oacute;n de la misma que les era provista. Que las pr&aacute;cticas tambi&eacute;n se hac&iacute;an en el &aacute;mbito de la Fundaci&oacute;n con su propio mobiliario e instrumental. Igualmente dijo que &eacute;l estuvo tres a&ntilde;os como monotributista y que a partir de una resoluci&oacute;n de AFIP fueron blanqueados por etapas respetando la antig&uuml;edad; que percib&iacute;an un sueldo fijo que no depend&iacute;a de la cantidad pacientes atendidos; y que las tareas que cumplieron bajo el r&eacute;gimen de monotributo y luego de ser registrados eran las mismas. </p>
<p>Cabe destacar que tal testimonio no fue cuestionado por la accionada; y que no obstante ser &eacute;sta la &uacute;nica prueba testimonial aportada por la actora a fin de acreditar su fecha de ingreso, cabe decir que este Tribunal ya se ha pronunciando siguiendo el criterio que &ldquo;... el testimonio deber&aacute; ser apreciado en funci&oacute;n de los elementos que lo integran, la percepci&oacute;n, la memoria, la comunicaci&oacute;n de los recuerdos y sopesando las condiciones individuales y las gen&eacute;ricas del testigo, teniendo en cuenta el car&aacute;cter m&aacute;s o menos veros&iacute;mil, m&aacute;s o menos f&aacute;cil de percibir y de recordar el hecho narrado, de acuerdo con las circunstancias de tiempo y lugar...&rdquo; (Teor&iacute;a de la Prueba y Medios Probatorios - Tercera Edici&oacute;n - Jorge L. Kielmanovich - ps. 321/322). </p>
<p class="content estiloMarkUpFundamentoJuridico" title="Doctrina Fallo"> Respecto de lo dicho, adquiere especial relevancia la circunstancia de que el testigo fue compa&ntilde;ero de trabajo de la actora en el establecimiento explotado por la demandada, conociendo los hechos por su directa percepci&oacute;n, y la precisi&oacute;n de sus dichos al describir la prestaci&oacute;n de servicios de la actora y dando suficiente raz&oacute;n de sus dichos, en tanto resulta plenamente confiable en que recordara su propia fecha de ingreso como tambi&eacute;n la circunstancia de haber visto trabajando a la actora con posterioridad a la misma, que result&oacute; anterior a la que fue laboralmente registrada; lo cual da veracidad a sus afirmaciones, con fuerza convictiva como para tener por desvirtuadas las constancias registrales plasmadas, en cuanto a la fecha de ingreso, debiendo tenerse por cierto la afirmada por la actora en su demanda del 23/09/2009. </p>
<p class="content estiloMarkUpFundamentoJuridico" title="Doctrina Fallo"> Esta conclusi&oacute;n se ve reforzada por la facturaci&oacute;n que acompa&ntilde;&oacute; la actora con su demanda a fs. 9/21, de la cual surgen servicios facturados de manera correlativos y mensuales, exclusivamente a la demandada, por el periodo de los a&ntilde;os 2010 y 2011, lo que comprueba la prestaci&oacute;n de servicios anterior a la fecha registrada laboralmente; sin que la accionada aportara elemento de prueba alguna tendiente a comprobar que dicha prestaci&oacute;n obedeci&oacute; a alguna contrataci&oacute;n no laboral, ello en los t&eacute;rminos del art. 23, LCT. </p>
<p>b.- En cuanto a la extinci&oacute;n del contrato de trabajo, de las comunicaciones postales relevantes al tema, del profuso cruce epistolar previo entre las partes no desconocido por las mismas, resulta: </p>
<p>- En fecha 24/05/2013 la actora emplaz&oacute; en 30 d&iacute;as a su empleadora a registrarla desde su verdadera fecha de ingreso el 23/09/2009 y con la remuneraci&oacute;n correspondiente a kinesi&oacute;logo del CCT 107/75; y en 72 hs. a abonar los sueldos de febrero y abril 2013 con los adicionales correspondientes y diferencias salariales, todo bajo apercibimiento de considerarse despedida (fs. 35). </p>
<p>- En fecha 30/05/2013 la demandada respondi&oacute; la anterior misiva afirmando que la relaci&oacute;n laboral se encontraba correctamente registrada, negando la fecha de ingreso y jornada laboral alegadas por la actora, como tambi&eacute;n que se le adeudaran diferencias salariales (fs. 42). </p>
<p>- En fecha 10/06/2013 la actora rechaz&oacute; los t&eacute;rminos de la misiva de su empleadora, reiterando los expuestos y emplazamientos cursados en su TCL anterior, y adem&aacute;s le intim&oacute; al pago de los salarios de mayo 2013, nuevamente bajo apercibimiento de considerarse despedida (fs. 36). </p>
<p>- En fecha 13/06/2013 la demandada nuevamente comunica que niega la fecha de ingreso pretendida y la deuda reclamada (fs. 43). </p>
<p>- En fecha 05/07/2013 la actora, habiendo vencido el plazo para corregir la registraci&oacute;n laboral solicitada, la falta de entrega de los certificados requeridos y la falta de pago de los rubros reclamados, comunica que se considera despedida (fs. 37). </p>
<p>Hasta aqu&iacute; el cruce telegr&aacute;fico pertinente a los fines del tratamiento de la extinci&oacute;n laboral. </p>
<p>En cuanto a la oportunidad y causa que motiv&oacute; el distracto, como&nbsp;con relaci&oacute;n a su procedencia y legitimidad; de las misivas que ambas partes se cursaron previamente al inicio de la causa, resulta que la rescisi&oacute;n contractual oper&oacute; a partir del TCL remitido por la actora en fecha 05/07/2013 sobre la base de lo reiteradamente dicho por quien suscribe, que la denuncia del contrato de trabajo es un acto unilateral y recepticio que tiene plenos efectos a partir de que su comunicaci&oacute;n entr&oacute; en la esfera de conocimiento del destinatario; lo que en el caso de autos ocurri&oacute; con la epistolar de la actora fechada 05/07/2013. </p>
<p>c.- Sabido es que quien adopta la decisi&oacute;n de extinguir el contrato de trabajo asume la carga de demostrar las causales impeditivas de la prosecuci&oacute;n del v&iacute;nculo, regla aplicable tanto al despido directo como al indirecto. </p>
<p>En este caso conforme surge de las comunicaciones que previamente se cursaron las partes, la actora, para justificar su despido indirecto acusa a su empleadora de: rechazar expresamente corregir su registraci&oacute;n laboral y la falta de pago de salarios y diferencias salariales adeudados. </p>
<p>a.- Previo hay que destacar que la actora se desempe&ntilde;&oacute; desde una fecha anterior a la que se consign&oacute; en la documentaci&oacute;n laboral, seg&uacute;n se tuvo por acreditado <em>ut supra</em>, motivo por el cual debe considerarse que la relaci&oacute;n laboral estuvo deficientemente registrada. </p>
<p>Asimismo, resulta comprobado por la pericia contable a fs. 336/341 que existieron impagas, al momento del distracto, diferencias salariales que fueron oportunamente reclamadas por la actora, tambi&eacute;n bajo apercibimiento de considerarse despedida. </p>
<p class="content estiloMarkUpFundamentoJuridico" title="Doctrina Fallo"> De tal manera debe destacarse que la actora, mediante emplazamientos previos, dio oportunidad a la accionada a fin de corregir tales los incumplimientos contractuales en que se encontraba incursa, cumpliendo con el deber de buena fe (art. 63, LCT) de no extinguir el contrato de trabajo sin antes procurar el cumplimiento de la empleadora de sus obligaciones reclamadas, conforme al principio de continuidad del v&iacute;nculo laboral (art. 10, LCT) (ver fs. 35 y 36) cuya recepci&oacute;n no fue desconocida por la accionada. </p>
<p class="content estiloMarkUpFundamentoJuridico" title="Doctrina Fallo"> Se advierte, de la apreciaci&oacute;n arm&oacute;nica de la prueba colectada, que la actora se desempe&ntilde;&oacute; desde una fecha de ingreso anterior a la registrada, y deveng&oacute; mayores salarios que los registrados y abonados todo lo cual comprueba que el reclamo previo de la misma, mediante intimaciones que formaliz&oacute;; result&oacute; plenamente justificado. </p>
<p>De tal manera que habi&eacute;ndose constatado en autos los incumplimientos que la actora invoc&oacute; para denunciar el contrato de trabajo, referido a la defectuosa registraci&oacute;n de su fecha de ingreso y remuneraci&oacute;n, como la falta de pago de sus remuneraciones en forma completa; tambi&eacute;n se advierte de la prueba incorporada (principalmente de las misivas que remiti&oacute; en contestaci&oacute;n a los emplazamientos de la actora) la reticencia de la accionada en cumplir con tales obligaciones, insistiendo en la veracidad de la fecha de ingreso y en la inexistencia de deuda salarial alguna con la misma; y con ello claramente perjudic&oacute; la relaci&oacute;n laboral en desmedro de la trabajadora quien no ten&iacute;a motivo alguno para sostener la vigencia de la relaci&oacute;n laboral, en su propio perjuicio ante los mencionados incumplimientos. </p>
<p class="content estiloMarkUpFundamentoJuridico" title="Doctrina Fallo"> Efectivamente, el trabajador tiene el derecho a ser correctamente registrado en la documentaci&oacute;n laboral de su empleadora (arts. 52, 79 y concs. LCT); obligaci&oacute;n que la demandada no cumpli&oacute; en tiempo y forma, pese a los requerimientos previos de la trabajadora, lo que, valorado prudencialmente, en los t&eacute;rminos del art. 242, LCT y sus principios rectores justific&oacute; plenamente la denuncia del contrato de trabajo concretada por &eacute;sta. </p>
<p>Efectivamente, he sido reiterativo en anteriores pronunciamientos en cuanto a que el deber de registrar la relaci&oacute;n laboral, impuesto por la LCT al empleador, no resulta de menor importancia ya que ello implica el reconocimiento mismo de la existencia de un contrato de trabajo por parte de aqu&eacute;l; y adem&aacute;s la condici&oacute;n para el ejercicio de otros derechos esenciales para el trabajador como el acceso a una obra social, a una futura jubilaci&oacute;n y los derechos sindicales y los derivados de su antig&uuml;edad en el empleo, entre otros. Trat&aacute;ndose en el caso de autos de una defectuosa registraci&oacute;n de la fecha de ingreso denunciada por la trabajadora, en contra de lo cual insisti&oacute; la accionada en los emplazamientos previamente recibidos, tal conducta remisa a la correcci&oacute;n registral claramente perjudicaba los derechos de la misma derivados de su antig&uuml;edad en el empleo, fundamentalmente en lo que se refiere a los beneficios jubilatorios y a los eventuales indemnizatorios, como del salario que efectivamente le correspond&iacute;a percibir. </p>
<p>Por ello, entre otros Julio A. Grisol&iacute;a afirma que &ldquo;...la no registraci&oacute;n en la documentaci&oacute;n laboral constituye una falta grave que no consiente la prosecuci&oacute;n del v&iacute;nculo laboral (art. 242, LCT y art. 15, LNE)...&rdquo;; citando en la misma obra, que &ldquo;...La alteraci&oacute;n en la fecha de ingreso en perjuicio del trabajador constituye un comportamiento contrario al deber de buena fe que rige el contrato de trabajo, afectando el principio de mutua confianza que es esencial en la relaci&oacute;n laboral, causa perjuicio al trabajador e importa una injuria que justifica el distracto -arts. 62, 63, 79, 242, 246 y cons. LCT- (sala 2&ordf;, 26/02/2001, &ldquo;Servin, Benigno v. Medina de Villordo, Ramona)&rdquo;. (Derecho del Trabajo y la Seguridad Social - Julio A. Grisol&iacute;a, T. II, p. 1008). </p>
<p>Por otra parte, adem&aacute;s de ello, la demandada se neg&oacute; a abonar las diferencias salariales emergentes de la inferior remuneraci&oacute;n que registr&oacute; y abon&oacute; a la actora, seg&uacute;n se tuvo por probado, ya que efectivamente percib&iacute;a una remuneraci&oacute;n insuficiente, generando las diferencias salariales informadas por la pericia contable a fs. 336/341; cuyo pago no qued&oacute; acreditado en autos, y cuya deuda neg&oacute; la demandada. </p>
<p class="content estiloMarkUpFundamentoJuridico" title="Doctrina Fallo"> En consecuencia, se advierte del cruce epistolar que aqu&eacute;lla ninguna intenci&oacute;n tuvo de subsanar sus incumplimientos, sino que, todo lo contrario, insisti&oacute; en una conducta incumplidora que ha quedado plasmada en la causa de negar deuda alguna con la actora, no cumpliendo tampoco con su registraci&oacute;n laboral, de la cual no existe constancia alguna en el expediente; actitud que no puede resultar irrelevante a la hora de evaluar la justificaci&oacute;n del despido indirecto. </p>
<p>Ya este Tribunal ha sostenido (autos N&deg; 43.253 carat.: &ldquo;Gattari, Mar&iacute;a B. c. Miralles, Natalie y ots. p/despido&rdquo; - 02/09/2013), y m&aacute;s recientemente en autos N&deg; 37.643 - &ldquo;Gordillo,... c. Alcojor,... p/ despido&rdquo; (25/02/2015); junto con Julio Armando Grisol&iacute;a que &ldquo;...El pago de la remuneraci&oacute;n es la principal obligaci&oacute;n del empleador, as&iacute; como la obligaci&oacute;n fundamental del trabajador es poner a disposici&oacute;n del empleador su fuerza de trabajo...&rdquo; (Derecho del Trabajo y de la Seguridad Social, T. I, Lexis Nexis, p. 565). Teniendo en cuenta que en el caso de autos, la falta de cumplimiento de su obligaci&oacute;n de abonar las remuneraciones debidas a la actora, abarcaba una importante cantidad en diferencias salariales, que surgen de su pago insuficiente de las remuneraciones a lo largo de casi toda la relaci&oacute;n laboral, valorado prudencialmente y de acuerdo a las disposiciones del art. 242, LCT, implic&oacute; incumplimientos de gravedad tal que justificaron que la trabajadora diera por extinguido el contrato de trabajo, ante la inobservancia de su empleadora de una de las obligaciones principales a su cargo dentro del contrato de trabajo, cual es el pago de la contraprestaci&oacute;n al trabajo constituido por el salario del trabajador, impuesta por el art. 74 de la LCT&rdquo;. </p>
<p>De tal manera puede concluirse que dichas omisiones, por s&iacute; solas y tambi&eacute;n consideradas en su conjunto, apreciadas prudencialmente, en los t&eacute;rminos del art. 242, LCT, constituyeron una injuria laboral que claramente impidi&oacute; la continuidad de contrato de trabajo, justificando de tal modo que la actora hiciera denuncia del mismo, tal como lo comunic&oacute; mediante su TCL del 05/07/2013; luciendo, dicha medida, leg&iacute;tima y ajustada a las disposiciones del art. 242, LCT, y por tanto plenamente justificada. </p>
<p>II. En cuanto a la remuneraci&oacute;n a tener en cuenta como base de c&aacute;lculo para los rubros reclamados; resulta la suma de $5.650,00 mensuales, informada por el perito contador y obtenida de aplicar la escala salarial del convenio referido, vigente en el per&iacute;odo que dur&oacute; la relaci&oacute;n laboral. </p>
<p>a) De acuerdo al criterio expuesto, con las premisas determinadas precedentemente y antig&uuml;edad acreditada por la actora desde el 23/09/2009 que denunci&oacute; como su fecha de ingreso al 05/07/2013 en que se concret&oacute; el despido indirecto mediante CD que obra a fs. 37; prosperan los rubros reclamados en concepto de indemnizaci&oacute;n art. 245, LCT por $22.600,00; preaviso por $5.650,00; la integraci&oacute;n del mes de despido por $4.708,33; el SAC sobre la integraci&oacute;n por $470,65. </p>
<p>b) En relaci&oacute;n con la sanci&oacute;n indemnizatoria prevista por el art. 1&deg; de la ley 25.323, reclamada en la demanda; seg&uacute;n la norma citada, la misma procede cuando: &ldquo;...se trate de una relaci&oacute;n laboral que al momento del despido no est&eacute; registrada o lo est&eacute; de modo deficiente...&rdquo;. </p>
<p>En el caso bajo an&aacute;lisis, puede afirmarse que la relaci&oacute;n laboral se encontraba deficientemente registrada, ya que qued&oacute; acreditado que la actora comenz&oacute; a prestar servicios en relaci&oacute;n de dependencia para demandada en una fecha anterior a la que fue posteriormente registrada. Por tanto el rubro, prospera por la suma de $22.600,00. </p>
<p>c) Tambi&eacute;n corresponde el pago de la sanci&oacute;n indemnizatoria prevista en el art. 2&deg; de la ley 25.323, en tanto, a la finalizaci&oacute;n del contrato de trabajo, la actora emplaz&oacute; a la accionada a abonar los rubros emergentes de la extinci&oacute;n laboral, seg&uacute;n telegrama de fs. 37, como lo manda la norma citada, y la demandada al resultar responsable por la extinci&oacute;n del contrato de trabajo, debi&oacute; abonar los rubros salariales e indemnizatorios correspondientes a dicha extinci&oacute;n, no obstante lo cual, con su conducta oblig&oacute; a la trabajadora a recurrir a esta instancia judicial a fin de obtener el reconocimiento de sus derechos, sin que se acrediten en el proceso ninguna causal que justifique que la misma pueda ser atenuada o suprimida; por lo que se admite el rubro reclamado por la suma de $16.454,16. </p>
<p>d) Trat&aacute;ndose de rubros que corresponde sean abonados independientemente de la causa que motiv&oacute; el distracto; no habi&eacute;ndose acreditado en autos su pago; prosperan los rubros reclamados por SAC sobre vacaciones no gozadas 2013 por $128,28, vacaciones no gozadas por $1.540,00 y sueldo de julio 2013 por $941,66; seg&uacute;n lo calculado por la pericia contable a fs. 66. </p>
<p>e) La actora dej&oacute; reclamadas diferencias salariales cuyo c&aacute;lculo realiza por el periodo comprendido entre marzo 2011 y junio 2013. </p>
<p>Excepci&oacute;n de prescripci&oacute;n: </p>
<p>No obstante, corresponde resolver la defensa de prescripci&oacute;n de los rubros en trato, planteada por la demandada. </p>
<p>Efectivamente, la accionada plantea la prescripci&oacute;n de los rubros reclamados con motivo en diferencias salariales, por el periodo comprendido entre marzo 2011 y octubre 2011 ambos inclusive, entendiendo que la intimaci&oacute;n cursada en fecha 24/05/2013 suspendi&oacute; por un a&ntilde;o el curso de la prescripci&oacute;n por lo que se habr&iacute;a superado, al menos para dichos periodos, el plazo de prescripci&oacute;n de dos a&ntilde;os previsto en el art. 256, LCT. </p>
<p>De las constancias de autos resulta que, previamente al distracto, con fecha 24/05/2013 (fs. 35) la actora intim&oacute; al pago de diferencias salariales, observ&aacute;ndose que a dicho momento ya hab&iacute;a transcurrido el plazo prescriptivo de dos a&ntilde;os para los periodos marzo 2011 y abril 2011. Que no obstante dicho emplazamiento suspendi&oacute; por un a&ntilde;o el plazo de los periodos posteriores (art. 3986, C&oacute;d. Civil), cuyo conteo se reanudaba el 24/05/2014; no obstante, al interponerse la demanda en fecha 27/10/2014 quedaron fuera del periodo de suspensi&oacute;n los periodos comprendidos entre mayo 2011 y septiembre 2011, ambos inclusive los que prescribieron con anterioridad a incoarse la demanda. </p>
<p>De tal manera corresponde hacer lugar a la defensa de prescripci&oacute;n incoada por la demandada; por el periodo reclamado de diferencias salariales de marzo 2011 a septiembre 2011. </p>
<p>Sin perjuicio de lo anteriormente resuelto, tras observar el informe pericial contable de fs. 336/341, surge del mismo que la actora percibi&oacute; una remuneraci&oacute;n inferior a la que le correspond&iacute;a por la jornada completa que logr&oacute; acreditar haber cumplido; n&oacute;tese que el testigo L. afirm&oacute; haber visto trabajando a la actora en horario de 14.00 a 20.00 hs. lo que resulta corroborado con las planillas de control horario acompa&ntilde;adas por la misma demandada; por lo que le correspond&iacute;a la remuneraci&oacute;n de convenio por jornada completa, ello en funci&oacute;n de lo dispuestos por el art. 92 <em>ter.</em> LCT (modificado por ley 26.474); resultando ajustado a derecho la procedencia de las diferencias salariales reclamadas, a excepci&oacute;n del periodo prescripto anteriormente detallado; en tanto la accionada no cuestion&oacute; el sueldo que aqu&eacute;lla manifest&oacute; haber percibido; no obstante lo cual, el mismo surge parcialmente por el periodo reclamado de los recibos acompa&ntilde;ados con la demanda, resultando inferiores a los que le correspond&iacute;an seg&uacute;n la escala salarial informada por el perito contador, que coincide con la remitida por la entidad gremial a fs. 245/306, en la cantidad que correctamente calculado por el experto, por el periodo procedente de octubre 2011 a junio 2013, y que incluye los adicionales de antig&uuml;edad o &ldquo;escalaf&oacute;n&rdquo; (art. 10, CCT 107/75) y lavado de ropa (art. 36 del CCT); y diferencias de SAC por el mismo periodo; resulta por $30.783,50. </p>
<p>f) El p&aacute;rrafo agregado al art. 80, LCT por el art. 45 de la ley N&deg; 25.345 genera la posibilidad de que el trabajador se haga acreedor de una indemnizaci&oacute;n especial cuando, intimado formalmente el empleador a entregar el certificado de trabajo, no cumpliere en el plazo de dos d&iacute;as. </p>
<p>Esta indemnizaci&oacute;n requiere un presupuesto de hecho, consistente en la omisi&oacute;n patronal de entregar dicha documentaci&oacute;n (constancia o certificado) y un requisito formal, cual es la intimaci&oacute;n al empleador respetando los plazos que surgen del texto legal y del dec. 146/2001. </p>
<p>Puntualmente la indemnizaci&oacute;n es debida si el empleador no entrega los certificados vencido el plazo de dos d&iacute;as h&aacute;biles siguientes a la recepci&oacute;n de la intimaci&oacute;n que debe cursarle el trabajador una vez transcurrido los treinta d&iacute;as de extinguida la relaci&oacute;n. </p>
<p>En el caso de autos, conforme TCL agregado a fs. 38, la actora emplaz&oacute; en t&eacute;rmino, transcurrido 30 d&iacute;as en exceso de la extinci&oacute;n del v&iacute;nculo, a la entrega de certificaci&oacute;n de servicios y remuneraciones, dando cumplimiento al requisito formal exigido por la normativa, sin que la demandada hiciera entrega de la documentaci&oacute;n; ni tampoco haya ingresado en forma los aportes retenidos, seg&uacute;n informe de AFIP que obra a fs. 318. Por lo que la indemnizaci&oacute;n prevista en el art. 80, LCT procede por la suma de $16.950,00. </p>
<p>g) En funci&oacute;n de lo anteriormente resuelto, corresponde el rechazo del reclamo por diferencias salariales del periodo marzo a setiembre 2011, cr&eacute;ditos que se declararon prescriptos, por la suma reclamada de $21.900. </p>
<p>h) da&ntilde;os y perjuicios por seguro por desempleo: la misma soluci&oacute;n merece el rubro del ac&aacute;pite, en tanto el da&ntilde;o invocado no result&oacute; acreditado en autos, no habiendo quedado demostrado que la actora realizara tr&aacute;mite alguno tendiente a la obtenci&oacute;n del seguro por desempleo, y mucho menos que la ANSeS rechazara el pago del mencionado beneficio; por lo que no se admite el reclamo por la suma de $7.200. </p>
<p>De acuerdo con todo lo expuesto la demanda prospera por la suma de pesos ciento veintid&oacute;s mil ochocientos veintis&eacute;is con 58/100 ($122.826,58), suma la que deber&aacute;n sum&aacute;rsele sus intereses desde que la misma resulta adeudada y hasta su efectivo pago. </p>
<p>III. De acuerdo a lo anteriormente concluido; en cuanto a la tasa de inter&eacute;s aplicable, a partir del fallo dictado por el Superior Tribunal de Justicia de Mendoza en autos: CUIJ N&deg; 13-00844567-7/1 caratulada: &ldquo;Galeno A.R.T. SA EN J&deg; N&deg; 26.349&rdquo;, &ldquo;Cruz, Pedro J. c. Mapfre A.R.T. SA p/ accidente&rdquo; s/ recurso ext. de casaci&oacute;n&rdquo; (15/05/2017), con los votos de los Dres. Palermo y Adaro, con similares argumentos a los que me remito <em>brevitatis causa</em>, se inclin&oacute; por la aplicaci&oacute;n de la tasa para pr&eacute;stamos de libre destino a 36 meses del B.N.A. </p>
<p>No obstante, en fecha 30 de octubre de 2017, Nuestro Superior Tribunal, en fallo plenario dictado en autos 28.144 - &ldquo;Citibank N.A. EN J: 28.144 'Lencinas, Mariano c. Citibank N.A. p/ despido' p/ rec. ext. de inconstit.-casaci&oacute;n&rdquo;, determin&oacute; modificar la doctrina fijada por ese Alto Tribunal en el Plenario &ldquo;Aguirre&rdquo; sobre intereses moratorios para litigios tramitados en la Provincia en los casos en que no exista tasa prevista por convenci&oacute;n o ley especial; disponiendo que corresponde aplicar la tasa para la l&iacute;nea de pr&eacute;stamos personales del banco de la Naci&oacute;n Argentina, denominados &ldquo;Libre Destino&rdquo; a 36 meses, a partir del dictado del referido plenario. </p>
<p>Tambi&eacute;n en este aspecto del litigio, cabe reiterar que teniendo en cuenta la obligatoriedad y uniformidad de la jurisprudencia emanada del Superior Tribunal (art. 149, C.P.C. en conc art. 108, C.P.L), sin perjuicio de los argumentos y criterio reiterado de este Tribunal, a partir del fallo de esta C&aacute;mara &ldquo;Olgu&iacute;n...&rdquo;, en el sentido de expedirse por la aplicaci&oacute;n de los intereses mencionados; fundado en estrictas razones de econom&iacute;a procesal, propicio aplicar a partir del presente caso la doctrina sentada por la SCJM en el fallo plenario antes mencionado; de modo tal que los intereses deber&aacute;n ser calculados desde la fecha de la mora, seg&uacute;n la tasa fijada por el plenario &ldquo;Aguirre&rdquo; (tasa activa) hasta el 30/10/2017; y a partir de all&iacute; la tasa fijada en el reciente pronunciamiento que se corresponde con la denominada de &ldquo;Libre Destino&rdquo; a 36 meses que informa el Banco de la Naci&oacute;n Argentina. </p>
<p>No obstante ello, esta &uacute;ltima tasa ser&aacute; de aplicaci&oacute;n, en virtud de la reciente sanci&oacute;n de la Ley Provincial N&deg; 9041, hasta la fecha de su vigencia (fecha de su publicaci&oacute;n 02/01/2018 - art. 4&deg;) y a partir de all&iacute; &ldquo;...una tasa de inter&eacute;s moratorio equivalente a la evoluci&oacute;n de la serie de la Unidad de Valor Adquisitivo (U.V.A.) que publica el Banco Central de la Rep&uacute;blica Argentina (B.C.R.A.)...&rdquo;; sin que en el caso de autos se adviertan circunstancias especiales que permitan reconocer un inter&eacute;s adicional como tambi&eacute;n prev&eacute; la norma. </p>
<p>En consecuencia, las operaciones antes fijadas se traducen en los siguientes c&aacute;lculos: </p>
<p>1.- Tasa activa desde la mora (05/07/2013) y hasta el 30/10/2017 = $122.826,58 * 109,19 % = $180.277,77. </p>
<p>2.- Tasa para pr&eacute;stamos libre disponibilidad a 36 meses desde el 31/10/2017 al 01/01/2018 = $122.826,58 * 5,43 % = $6.669,48. </p>
<p>3.- U.V.A. dispuesto por la ley 9041, desde el 02/01/2018 (21,15) a la fecha (32,09), el capital recompuesto, resulta por la suma de $186.352,48 ($122.826,58 * 1,5172). </p>
<p>De tal modo sumando a esta &uacute;ltima suma, la resultante de los intereses anteriormente calculados, la demanda resulta admitida por un monto de pesos trescientos setenta y tres mil doscientos noventa y nueve con 73/100 ($373.299,73), suma por la que en definitiva prospera la demanda a la fecha de la presente resoluci&oacute;n, por los conceptos emergentes de la extinci&oacute;n laboral. En caso de falta de pago en el t&eacute;rmino que se concede, corresponde se actualice el capital de condena con el &iacute;ndice U.V.A. hasta su efectivo pago, con m&aacute;s el 5 % anual desde la fecha de la sentencia (art. 1&deg;, ley 9041). As&iacute; voto. </p>
<p>3&ordf; cuesti&oacute;n. - El doctor <em>Gabutti</em> dijo: </p>
<p>En consideraci&oacute;n con el principio chiovendano de la derrota las costas deber&aacute;n ser soportadas por la demandada en lo que prospera la demanda, y por la actora en cuanto a los rubros rechazados (art. 31, C.P.L. y 36, C.P.C.). </p>
<p>Que, al solo efecto regulatorio, y aplicando la tasa de inter&eacute;s correspondiente (tasa activa - 142,45 %), se fija la suma rechazada, a la fecha de la presente sentencia, en la de pesos setenta mil quinientos cincuenta y dos con 95/100 ($70.552,95). As&iacute; voto. </p>
<p>Por los fundamentos antes desarrollados, los doctores <em>Llatser</em> y <em>G&oacute;mez Orellano</em> adhieren a los votos que anteceden. </p>
<p>Los fundamentos que anteceden, el Tribunal en Sala Unipersonal, resuelve: I. Hacer lugar parcialmente a la demanda, condenando a "Fundaci&oacute;n San Andr&eacute;s", a pagar a la actora, Sra. Erika Romina Taranto Montoya, la suma de pesos trescientos setenta y tres mil doscientos noventa y nueve con 73/100 ($373.299,73), calculada a la fecha de la presente sentencia, dentro de plazo de Cinco d&iacute;as de notificada la misma; sin perjuicio de los ajustes e intereses que correspondan para el caso de incumplimiento, hasta su efectivo pago. </p>
<p>II. Imponer las costas a la parte demandada, por resultar vencida, en cuanto la demanda prospera, y a la actora en cuanto la misma resulta rechazada, seg&uacute;n lo resuelto en la Tercera Cuesti&oacute;n. (art. 31 del CPL). </p>
<p>III. Regular los honorarios profesionales, por su efectiva labor profesional desarrollada en autos, en cuanto prospera la demanda, del siguiente modo: Dra. V. T. F.: $...; Dr. C. E. F.: $...; Dr. R. O.: $...; Dra. F. M. U.: $... Y al perito actuante, Cont. H. A. A., teniendo en cuenta el m&eacute;rito de la labor desplegada, su incidencia en la resoluci&oacute;n de la causa y relaci&oacute;n con los honorarios de los letrados, en la suma de $... (arts. 2&deg;, 10, 31 y conc. ley 9.131, art. 63 C.P.L.). Regular los honorarios profesionales por lo que la demanda se rechaza, del siguiente modo: Dra. V. T. F.: $...; Dr. C. E. F.: $...; Dr. R. O.: $...; Dra. F. M. U.: $... Y al perito actuante, Cont. H. A. A., teniendo en cuenta el m&eacute;rito de la labor desplegada, su incidencia en la resoluci&oacute;n de la causa y relaci&oacute;n con los honorarios de los letrados, en la suma de $... (arts. 2&deg;, 10, 31 y conc. ley 9131, art. 63 C.P.L.). </p>
<p>IV. Emplazar a la demandada en Treinta d&iacute;as, para que abonen en autos la suma de $11.198,99, en concepto de Tasa de justicia, y en Diez d&iacute;as, para que abone la suma de $7.465,99 en concepto de Aportes de la ley 5059; a la actora en Diez d&iacute;as, para que abone la suma de $1.411,05 en concepto de aportes de la ley 5059, y a los profesionales actuantes la suma de $... en concepto de Derecho Fijo (Ley 4976 y su Regl.) debiendo en todos los casos acompa&ntilde;ar los comprobantes respectivos, todo, bajo apercibimiento de ley. </p>
<p>V. Firme y ejecutoriada la presente resoluci&oacute;n, emplazase a las partes en Diez d&iacute;as a retirar la documentaci&oacute;n original acompa&ntilde;ada, bajo apercibimiento de proceder a su archivo por Secretar&iacute;a. </p>
<p>Notif&iacute;quese a la Administraci&oacute;n Federal de Ingresos P&uacute;blicos (A.F.I.P.); Direcci&oacute;n General de Rentas de la Provincia, a La Caja Forense y Colegios de Abogados. Reg&iacute;strese, notif&iacute;quese y c&uacute;mplase. <em>- Norma L. Llatser L&oacute;pez. - Jorge G. Gabutti. - Julio M. G&oacute;mez Orellano.</em> </p>
	<p>&nbsp;</p>
  </div>
  
  
</div><!--contenedor-->
<script language="javascript" type="text/javascript">
function $(element) {
	var element = document.getElementById(element);
 	return element;
}
function cbiaVer(id){
	if(id.charAt(0)=="a"){
		var d = id.replace("a", "d"); 
		var p = id.replace("a", "p"); 
		var enlace = $(id).innerHTML; 
		var actual = enlace.substr(0, 3);
		if(actual=="[+]"){			//alert("si"); //return;	
			$(d).style.display = "block";
			$(id).innerHTML = enlace.replace("[+]", "[-]");
			$(p).style.backgroundColor = "#FFA200";
		}else{
			$(d).style.display = "none";
			$(id).innerHTML = enlace.replace("[-]", "[+]");
			$(p).style.backgroundColor = "#CCCCCC";
			
			
		}		
	}
	return;
}
</script>

</body>
</html>
