<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="erreius";
//$edi="ij";
//$edi="laley";
$edi="microjuris";
//$edi="rubinzal";
//$Ip="1";
//$Ip = getRealIpAddr();
if($Ip=="0"){
	switch($edi){
			case "actualidad": $web="http://www.actualidadjuridica.com.ar"; break;
			case "eldial": $web="https://www.eldial.com"; break;
			case "erreius": $web="https://www.erreius.com/"; break;
			case "ij": $web="https://ar.ijeditores.com/"; break;
			//case "laley": $web="informacionlegal.com.ar"; $mas=""; break;
			case "microjuris": $web = "http://ar.microjuris.com"; break;
			case "rubinzal": $web="http://www.rubinzalonline.com.ar"; break;
		}//end switch
	//header("Location: $web"); exit;
}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lopez</title>

<style>

*{box-sizing:border-box; font-family:Arial, Helvetica, sans-serif; font-size:16px; margin:0; padding:0; }


body{margin:5px 20px; padding:0 20px; }
b{font-family:inherit; font-size:inherit; font-weight:bold; color:inherit; }

#top{margin:0; padding:0; background-color:#023E68; color:#FFFFFF; font-weight:bold;}


#top h1 {background-color:#023E68; padding:10px 20px; font-size:22px; }

#top h2 {background-color:#034F84; padding:5px 20px; text-align:right; font-size:18px; }

#top h1, #top h2{display:block; }

.datos{margin:10px 0px;  padding:15px; border:1px solid #EEEEEE; }

/*.dtr{display:flex; flex-direction:column; } /*https://www.w3schools.com/cssref/playit.asp?filename=playcss_flex-direction&preval=column*/
#pie{padding:10px; text-align:center; background:#FFFFFF; }


#ediOrigen{  }

.expediente, .fecha, .tribunal{font-weight:bold; padding:5px 0; }

#ediOrigen div p{padding:5px 0; }

.expediente{font-size:20px; }

#actualidad, #eldial, #erreius, #ij, #microjuris, #rubinzal{display:none; }

#ediOrigen div p a{font-weight:bold; text-decoration:none; }

#actualidad > p:nth-child(1) > a:nth-child(1){color:#A1161A; }
#actualidad > p:nth-child(2){margin:15px 0; padding:5px 0px; color:#B21211; font-size:14px; }
#actualidad > p:nth-child(3){margin:10px 0; padding:10px 0px; border-top:1px solid #666666; border-bottom:1px solid #666666; font-size:14px; }


#eldial p a span{font-size:18px; }
#eldial p a span.rojo{color:#BF2126; }
#eldial p a .azul{color:#08517C; }
#eldial > p:nth-child(1) > span:nth-child(2){color:#BF2126; font-size:14px; }
#eldial > p:nth-child(2), 
#eldial > p:nth-child(4){margin:10px 0 5px 0; padding:10px 0px 5px 0; border-bottom:1px dotted #CCCCCC; font-size:15px;  }
#eldial > p:nth-child(3),
#eldial > p:nth-child(5){margin:5px 0 5px 0; padding:5px 0px 5px 0;font-size:15px; color:#3A77BB;  }
#eldial > p:nth-child(5){color:#184365; }


#erreius > p:nth-child(2){margin:10px 0; padding:10px 0px; border-top:1px solid #666666; border-bottom:1px solid #666666; font-size:14px; font-style:italic; font-weight:bold; }

#ij > p:nth-child(1){color:#f14037; font-size:15px; }
#ij > p:nth-child(1) > a:nth-child(1){color:#f14037; font-size:18px; }
#ij > p:nth-child(2){margin:10px 0 10px 0; padding:10px 0 10px 0; border-top:1px solid #666666; border-bottom:1px solid #666666; font-size:15px; font-weight:bold; }
#ij > p:nth-child(2) > label:nth-child(1){font-size:15px; font-weight:normal; }
#ij > p:nth-child(3){margin:10px 0 10px 0; padding:10px 0 10px 0; font-size:14px; font-weight:normal; }
#ij > p:nth-child(4){text-align:center; }


#microjuris > p:nth-child(1){font-size:15px; }
#microjuris > p:nth-child(1) > a:nth-child(1){color:#075084; font-size:18px; }
#microjuris > p:nth-child(1) > a:nth-child(1) > span:nth-child(1){color:#01adf2; }
#microjuris > p:nth-child(2){margin:10px 0; padding:30px 0 5px 0; border-top:1px solid #075084; border-bottom:0px solid #075084; font-size:15px; font-weight:bold; color:#075084; }
#microjuris > p:nth-child(3){margin:1px 0 5px 0; padding:0 0 0 0; font-size:15px; font-weight:normal; }
#microjuris > p:nth-child(4){margin:10px 0; padding:10px 0; border-top:1px solid #075084;text-align:center; font-size:14px; font-weight:bold;  }


#rubinzal > p:nth-child(1){font-size:15px; color:#3165A8; }
#rubinzal > p:nth-child(1) > a:nth-child(1){color:#3165A8; font-size:18px; }
.azul{color:#3165A8 !important; display:inline; margin-bottom:inherit; font-size:15px; }
#sumarios p{border-bottom:0px solid #D6D6D6; padding:15px; }
#sumarios p span.azul{display:block; margin-bottom:7px; font-weight:700;  }
#sumarios p:last-of-type,  #sumarios p .azul{border-bottom:0px solid #D6D6D6; padding-bottom:0;}


p{text-align:justify; }
#sumarios p, #texto p{font-size:15px;}


@media (max-width: 700px) {
	body{margin:5px 3px; padding:0 3px; }
	#top{text-align:center; padding:5px;}    
	#pie{padding:2px; }
}

#texto.datos p{text-indent:70px; line-height:150%; padding:10px 15px; }
#texto.datos p.sintab{text-indent:0; }

#pie p{text-align:right; font-size:12px; color:#012640; }
#pie p .mas{font-size: 10px; }
#pie p .mas a {
    font-size: inherit;
    color: inherit;
}

</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span style="font-size:19px;">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">L&oacute;pez Gustavo Miguel c/ Trapolimp Sociedad An&oacute;nima </div>
	<div class="fecha">21/06/2018</div>
	<div class="tribunal">Primera  C&aacute;mara del Trabajo de Mendoza</div>
		
	<div id="ediOrigen">
		<div id="actualidad">	
			<p><a href="<?php echo $web; ?>" target='_blank' title="Actualidad Juridica">ACTUALIDAD JUR&Iacute;DICA</a>&nbsp;<span class="cita">C&oacute;digo Un&iacute;voco: 19607</span></p>	
			<p>BENEFICIO DE LITIGAR SIN GASTOS. FALLECIMIENTO DEL PETICIONANTE. Efectos. Caducidad del beneficio. Facultades de los herederos. Alcance</p>
			<p><b>El Caso: </b>Pegar texto </p>
		</div>	
		
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo">AAA7CE</span></p>
			<p>Resumen del Fallo</p>
			<p>La C&aacute;mara Nacional en lo Criminal y Correccional confirm&oacute; los procesamientos del m&eacute;dico y de la anestesista que practicaron la video endoscop&iacute;a de la reconocida periodista D&eacute;bora P&eacute;rez Volpin, caus&aacute;ndole la muerte a ra&iacute;z de una perforaci&oacute;n en el es&oacute;fago.</p>
			<p>Carátula otra vez</p>	
			<p>HOMICIDIO CULPOSO. Médico endoscópico y anestesista que practican una video endoscopía digestiva alta (VEDA), causando una perforación instrumental del esófago torácico. Muerte de la paciente. Impericia. Negligencia. Inobservancia de las reglas del arte de curar. PROCESAMIENTOS. EMBARGO. CONFIRMACIÓN</p>
		</div>	
		
		<div id="erreius">
			<p><a href="<?php echo $web; ?>" title="Erreius" target="_blank"><img src="editoriales/images/erreius-logo-gris.png" alt="Erreius" width="75"></a>&nbsp;
Cita digital: IUSJU000000</p>
			<p>Se hace lugar a la demanda interpuesta y se condena al Gobierno de la Ciudad de Buenos Aires a indemnizar a la actora (ama de casa) por los da&ntilde;os y perjuicios que habr&iacute;a sufrido en virtud del accidente ocurrido en la v&iacute;a p&uacute;blica en momentos en que se encontraba cruzando una calle cuando involuntariamente introdujo su pierna derecha en un agujero que presentaba la tapa met&aacute;lica de un sumidero destruido.</p>
		</div>
		
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank">IJ Editores</a> - Cita: IJ-XDIII-219</p>
			<p><label>Voces: </label>Daño - Eximentes de la Responsabilidad - Deber de Seguridad - Responsabilidad del Banco</p>
			<p>Cuantificaci&oacute;n</p>
			<p><img src="SC/ij.png" alt="cuantificaci&oacute;n"></p>
		</div>
		
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank">Microjuris<span>.com</span></a> - Cita: MJ-JU-M-112252-AR | MJJ112252 | MJJ112252</p>
			<p>INCENDIO ACCIDENTAL - EXTINCIÓN DEL CONTRATO DE TRABAJO - PROCEDIMIENTO DE CRISIS - EXTINCIÓN DEL CONTRATO POR FALTA O DISMINUCIÓN DEL TRABAJO</p>
			<p>Ilegitimidad del despido del actor por falta o disminuci&oacute;n del trabajo, pues el empleador no acredit&oacute; que no tuvo tareas adecuadas para otorgarle luego de producirse el incendio de la f&aacute;brica.</p>
			<!--<p>Cuadro Cuantificatorio<br>&nbsp;<br><img src="/fallos/01CC03/52248.png" border="0"  ></p>-->
		</div>
			
		<div id="rubinzal">			
			<p><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - Cita: RC J 5057/18</p>	
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		
<div id="sumarios" class="datos">
<p><b>Sumarios</b></p>
	<p>1.-Si bien el incendio en un sector de la f&aacute;brica implic&oacute; una disminuci&oacute;n de trabajo en todos los otros sectores del establecimiento, porque hay una cadena de producci&oacute;n en la que las tareas de cada sector van a depender de las cumplidas en los otros, el actor ya estaba desarrollando tareas livianas y su trabajo se pudo ver disminuido, pero no se demostr&oacute; que el reacomodamiento de los operarios en el establecimiento -y que pudo implicar el despido de algunos- no fue a partir de los trabajadores menos antiguos.</p>
	<p> 2.-El despido por falta o disminuci&oacute;n de trabajo, debe ser la &uacute;ltima ratio entre los recursos de los que dispone el empleador, pues la empresa tiene la obligaci&oacute;n de buscar otros medios a su alcance, si no superar al menos, paliar las consecuencias del trance desfavorable, debi&eacute;ndose entender por ello otras medidas menos graves, tales como la suspensi&oacute;n de la relaci&oacute;n laboral (art. 221 LCT()) u otras medidas ejecutadas con 'buen criterio empresario' en vistas del cumplimiento del principio de continuidad del contrato de trabajo (arts. 10 y 91 de la LCT). </p> 
	<p>3.-Sin perjuicio de que la empresa no est&aacute; obligada a crear un cargo acorde al estado de salud del trabajador o cambiar las condiciones de otro trabajador para hacer la vacante, ni duplicar posiciones dentro de la plantilla de personal, si est&aacute; obligado a ofrecer esas tareas en la medida en que cuenta con las mismas, o cuando por la dimensi&oacute;n de la empresa pueda razonablemente ubicar al trabajador en un puesto acorde a su capacidad, dentro de las posibilidades que presenta una empresa en marcha. </p>
</div>
		

		
<div id="texto" class="datos">
<p class="sintab"><b>Fallo</b></p>
	<p class="sintab">En la Ciudad de Mendoza, a los veinti&uacute;n d&iacute;as del mes de Junio del a&ntilde;o dos mil dieciocho, en la Sala Unipersonal del Tribunal se hace presente la Se&ntilde;ora Juez de la Excma. C&aacute;mara Primera del Trabajo -Dra. MARIA DEL CARMEN NENCIOLINI, con el objeto de dictar sentencia definitiva en los autos Nro. de CUIJ. 13-02078609-9 (010401-150932) caratulados "LOPEZ GUSTAVO MIGUEL C/ TRAPOLIMP S.A. P/ DESPIDO", de los que </p>
<p>RESULTA: </p>
<p>A fs. 49/53 se presenta el actor GUSTAVO MIGUEL LOPEZ por medio de representante legal e interpone formal demanda ordinaria contra TRAPOLIMP S.A. por el reclamo de $63.768,78 o lo que en m&aacute;s o menos resulte de la prueba a rendirse, con m&aacute;s sus intereses legales y costas. </p>
<p>Expresa que ingres&oacute; a trabajar para la demandada en relaci&oacute;n de dependencia el 01-06-98, como operador de m&aacute;quina textil hasta el distracto acaecido el 31-08-13. Que la demandada efectu&oacute; un cambio de encuadre sindical que el actor rechaza mediante C.D. del 23-02-08. Que el actor sufre un accidente de trabajo, como consecuencia del cual deb&iacute;a pasar a desempe&ntilde;ar tareas livianas, lo que comunica fehacientemente a la demandada mediante C.D. del 13-05-08. Que posteriormente continu&oacute; con partes de enfermo por la misma dolencia hasta que finalmente fue despedido en la C.D. del 31-08-13, porque ante la disminuci&oacute;n de trabajo de la empresa, no ten&iacute;a tareas livianas para otorgarle. Que se le abon&oacute; la indemnizaci&oacute;n conforme el art. 247 de la LCT, reclamando la indemnizaci&oacute;n &iacute;ntegra a trav&eacute;s de la C.D. del 02-10-13, que la demandada rechaz&oacute; por improcedente. </p>
<p>Practica liquidaci&oacute;n y ofrece pruebas y funda en derecho.- </p>
<p>A fs.130/137 comparece la demandada TRAPOLIMP S.A. y responde. Solicita el rechazo del reclamo. Relata que el actor fue oportunamente indemnizado mediante un acuerdo celebrado ante la Subsecretar&iacute;a de Tr. y Seg. Social, conforme el art. 247 de la LCT. </p>
<p>Impugna liquidaci&oacute;n, ofrece prueba y funda en derecho. </p>
<p>A fs.170 y vta. contesta el actor el traslado conferido por el art. 47 del C.P.L. y ratifica el reclamo. </p>
<p>A fs. 171 acepta el cargo el perito contador y a fs. 173 hace lo propio el perito en higiene y seguridad. </p>
<p>A fs. 175 se labra acta de reconocimiento de documentaci&oacute;n, el actor reconoce firma y contenido de la obrante en copia a fs. 108/117 y desconoce la obrante a fs. 118/119. </p>
<p>A fs. 189/190 se agrega la pericia en higiene y seguridad y a fs. 196 la pericia contable. </p>
<p>A fs. 343 se celebra la audiencia de vista de causa, se incorpora la prueba instrumental y rinden alegatos las partes, quedando la causa en estado de dictar sentencia.- </p>
<p>CONSIDERANDO: </p>
<p>PRIMERA CUESTION: EXISTENCIA DE LA RELACION LABORAL. </p>
<p>SEGUNDA CUESTION: RUBROS RECLAMADOS. </p>
<p>TERCERA CUESTION: COSTAS. </p>
<p>A LA PRIMERA CUESTION LA DRA. MARIA DEL C. NENCIOLINI DIJO: </p>
<p>Invoca el actor al demandar la existencia de una relaci&oacute;n laboral que se extender&iacute;a desde el 01-06-98 hasta el 31-08-13, en la categor&iacute;a de "operario calificado". Estos extremos legales no han sido desconocidos por la demandada, por lo que concluyo que el actor se desempe&ntilde;&oacute; desde el 01-06-98 en la categor&iacute;a de operario calificado, hasta el 31-08-13, quedando regida la relaci&oacute;n por el CCT 500/07 siendo de aplicaci&oacute;n supletoria la LCT. ASI VOTO. </p>
<p>A LA SEGUNDA CUESTION LA DRA. MARIA DEL C.NENCIOLINI DIJO: </p>
<p>Ha quedado resuelto a trav&eacute;s del tratamiento de la precedente Cuesti&oacute;n que el v&iacute;nculo jur&iacute;dico establecido entre las partes se correspondi&oacute; a un contrato de trabajo. </p>
<p>Se detalla la prueba rendida en autos: </p>
<p>Instrumental: a) C.D.remitidas por las partes; b) bonos de haberes y el de liquidaci&oacute;n final por la suma de $55.515,00; c) certificado m&eacute;dico de parte otorgando una semana de reposo por "lumbalgia" del 03-06-11; d) certificado m&eacute;dico de parte del 26-05-11, otorgando 7 d&iacute;as de reposo por artrosis pie derecho y lumbalgia; e) certificado m&eacute;dico de parte del 10-06-11 otorgando 15 d&iacute;as por "lumboci&aacute;tica aguda"; f) certificado m&eacute;dico de parte del 25-06-11 otorgando reposo laboral por 15 d&iacute;as por "lumbalgia"; g) certificado m&eacute;dico de parte del 08-07-11otorgando 15 d&iacute;as de reposo por patolog&iacute;a lumbar; h) certificado m&eacute;dico de parte del 23-07-11 otorgando 3 d&iacute;as de reposo por patolog&iacute;a lumbar; i) certificado m&eacute;dico de parte del 02-08-11 otorgando reposo laboral por 15 d&iacute;as por "lumbalgia-radiculopat&iacute;a "; j) certificado m&eacute;dico del 26-07-11 otorgando reposo laboral por 7 d&iacute;as por "lumbalgia"; k) certificado m&eacute;dico de parte del 17-08-11 otorgando 15 d&iacute;as de reposo por la misma causa; l) certificado m&eacute;dico de parte del 08-09-11 otorgando 15 d&iacute;as de reposo por la misma causa; ll) certificado m&eacute;dico del 01-09-11 otorgando una semana de reposo laboral por lumbalgia; m) certificado m&eacute;dico de parte del 14-09-11 otorgando alta m&eacute;dica y aconsejando que el actor realice tareas livianas; n) formulario PS 6.2 del ANSES; &ntilde;) constancias del Expte. Adm. Nro. 9574/T/11, dictaminando el Cuerpo M&eacute;dico que el actor debe realizar tareas livianas, del 28-09-11; o) historial del siniestro ocurrido en el establecimiento de la demandada, para presentar ante La Segunda Coop. de Seguros Ltda.; p) convenio celebrado entre las partes ante la Subsecretar&iacute;a de Tr. y Seg. Social , abonando liquidaci&oacute;n final conforme art.247 del CPL la suma de $57.529,00; q) certificado m&eacute;dico de parte del 06-06-13 otorgando reposo por 10 d&iacute;as por lumbalgia; r) otro del 16-06-13 otorgando reposo por lumbalgia por 10 d&iacute;as; rr) otro del 26-06-13 otorgando reposo por 10 d&iacute;as por lumbalgia; s) otro certificado m&eacute;dico 05-07-13 indicando el m&eacute;dico que deb&iacute;a respetarse la consigna de tareas livianas y otorgando nuevo periodo de reposo al actor; t) control de ausentismo de IDEMA del 30-05-13 al 06-06-13, por lumbociatalgia y que debe continuar con tratamiento; u) diagn&oacute;stico del actor emitido el 30-05-13; v) certificado m&eacute;dico de parte del 03-05-13 otorgando 4 d&iacute;as de reposo por lumbalgia; w) sanci&oacute;n de 1 d&iacute;a de suspensi&oacute;n del 16-05-12; x) sanci&oacute;n de suspensi&oacute;n por un d&iacute;a el 03-07-99; y) sanci&oacute;n de apercibimiento del 12-01-07, que el actor firma en disconformidad; z) sanci&oacute;n de apercibimiento del 20-01-05; a") sanci&oacute;n de suspensi&oacute;n por 1 d&iacute;a del 29-06-04; b") llamado de atenci&oacute;n del 30-04-04 que firma el actor en disconformidad; c") apercibimiento del 26-06-02, firmando el actor en disconformidad; d") sanci&oacute;n de suspensi&oacute;n por 1 d&iacute;a del 03-05-02; e") sanci&oacute;n de apercibimiento del 089-01-01; f") sanci&oacute;n de apercibimiento del 26-06-00; g") control m&eacute;dico de IDEMA del 06-09-13 que se niega a firmar el actor; h") examen m&eacute;dico de egreso efectuado por IDEMA el 06-09-13; i") otro certificado m&eacute;dico de parte del 11-05-13 otorgando 10 d&iacute;as de reposo por patolog&iacute;a de columna, j") otro del 23-05-13 otorgando 15 d&iacute;as de reposo por su patolog&iacute;a de columna; </p>
<p>Confesional del actor:"en el 2012/2013 es verdad que ten&iacute;a una dolencia que me imped&iacute;a trabajar como antes, fui operado de columna .me dieron tareas livianas pero no eran tan livianas las que me dieron.trabajaba en una m&aacute;quina pulidora, para la carga de la m&aacute;quina algunas veces era asistido por mis compa&ntilde;eros.algunas veces estaba sentado y otras no, eso en las tareas livianas.el incendi&oacute; implic&oacute; p&eacute;rdida de m&aacute;quinas, fue el 30-11-12.no es verdad que despu&eacute;s del incendio la empresa tuviera que reorganizarse, se quem&oacute; una m&aacute;quina hiladora grande, material.yo estaba en ese momento en otro galp&oacute;n, se incendi&oacute; el galp&oacute;n 2 y yo estaba el galp&oacute;n 3, con la m&aacute;quina pulidora.no es verdad que se tuvo que contratar una tercera empresa como consecuencia del incendio, se desvincul&oacute; a varios trabajadores." </p>
<p>Testimonial de: </p>
<p>DIEGO LOPEZ, dijo que "fuimos compa&ntilde;eros de trabajo, amigo, no somos parientes, el hecho de ser amigos no me impide decir la verdad.yo trabajo actualmente con Trapolimp S.A.trabajamos juntos 4 a&ntilde;os.Lopez se fue en el 2012.trabajaba en la pulidora, siempre lo vi ah&iacute;.se ti&ntilde;e el hilo choricero, eso se hace de pie.son 8 hs.diarias de trabajo.no s&eacute; por qu&eacute; se fue.el incendio fue en Noviembre/12, en el sector nro.2 de hilander&iacute;a.Lopez estaba en el sector 3, yo trabajaba en el 2, ah&iacute; el algod&oacute;n entra por un sector y se enrosca en la bobina.en el sector 3, se trabaja con el hilo de la empresa.se da&ntilde;&oacute; la m&aacute;quina que hace el hilo.el galp&oacute;n 2 se cerr&oacute;.el hilo se compraba y el galp&oacute;n 3 no dej&oacute; de trabajar." </p>
<p>ALFREDO JOSE VAZQUEZ, dijo que "fuimos compa&ntilde;eros de trabajo.no tengo juicio en contra de la empresa.trabajamos juntos 12 o 13 a&ntilde;os, yo renunci&eacute; el 28-04-18.yo era operario en el sector 2, cuando ingres&eacute; hasta el 2.007.luego estuve en el sector 4, ah&iacute; se hace el corte de trapos.despu&eacute;s pas&eacute; al sector 3, ah&iacute; est&aacute; la pulidora, ah&iacute; se ti&ntilde;e, se prepara una pasta que se agrega a la m&aacute;quina.yo le he ayudado a cargar la m&aacute;quina con la pasta, por su salud.s&eacute; que lo despidieron.lo operaron de la columna y cuando volvi&oacute; lo ayudaban a cargar la m&aacute;quina, tacho era de 50 litros.el incendio fue en el 2011, luego hubo otro en el 2012, yo no estaba, estaba con licencia por un accidente de trabajo y cuando volv&iacute; quedaban por armar m&aacute;quinas y sacar las quemadas, para sacar los repuestos.yo estuve 8 meses de parte de enfermo.con el incendio no se afect&oacute; el sector de la pulidora.la gente del sector 2, que fue el incendiado cuando yo volv&iacute; funcionaba normalmente con una m&aacute;quina, antes eran dos m&aacute;quinas, creo que con menos personal, 1 o 2 personas menos porque hab&iacute;a menos trabajo.tambi&eacute;n saben cambiar de 2 turnos a 3 turnos, es variable.el hilo es parte que se fabrica y otro que se compra." </p>
<p>DANIEL SANTILLI, dijo que "fuimos compa&ntilde;eros de trabajo con Lopez.yo trabajo actualmente ah&iacute;.Lopez atend&iacute;a la m&aacute;quina pulidora.yo soy encargado de los galpones y electricista.Lopezatend&iacute;a la pulidora, estaba en el galp&oacute;n 3.para trabajar con la pulidora se est&aacute; de pie y a veces sentado, mientras la m&aacute;quina est&aacute; andando.se enhebran los hilos con bobinas, hay que controlar que los hilos no se corten, cargar en la entrada y la parte de salida.no echaba &eacute;l la pasta en la bate lo hac&iacute;an otros compa&ntilde;eros.creo que hubo una reducci&oacute;n de personal por el incendio.creo que esa fue la causa de que se fuera Lopez.en el sector 2 hab&iacute;an 2 m&aacute;quinas, se quemaron las dos, por un tiempo no se trabaj&oacute; en el sector 2, hasta que se consigui&oacute; una m&aacute;quina.la gente del sector 2 se redistribuy&oacute; en otros galpones.intervino una tercera empresa para comprar hilo.". </p>
<p>Pericia en higiene y seguridad: el experto informa los elementos destruidos en el incendio del a&ntilde;o 2012; acompa&ntilde;a fotos actuales del establecimiento; </p>
<p>Pericia contable: el perito informa que las ventas disminuyeron considerablemente desde 02/12 hasta 5/12; en Octubre/12 las ventas comienzan a repuntar; la falta de producci&oacute;n se reemplaza con la compra de materia prima a Hilados S.A.; </p>
<p>Paso a analizar la procedencia de los rubros reclamados por el actor en la liquidaci&oacute;n obrante a fs. 53 de autos. </p>
<p>Rubros no retenibles. </p>
<p>Diferencias de Haberes Setiembre/11. </p>
<p>Reclama el actor la diferencia de haberes devenida del descuento que le hiciera la empleadora por faltas injustificadas. </p>
<p>No ha sido acompa&ntilde;ado el bono de haberes correspondiente a este periodo, a los fines de poder determinar los d&iacute;as impagos por ausencias injustificadas, por lo que, este rubro se rechaza. </p>
<p>S.A.C. ler. Sem./13 (descuento por anticipo). </p>
<p>En el bono de haberes correspondiente al periodo de Julio/13, que en copia obra a fs. 13, figura un &iacute;tem "anticipo" que se le descuenta al actor, pero se desconoce por qu&eacute; concepto se hizo el mismo. Se rechaza este rubro. (arts. 52, 54, 121, 124, 140 y conc. L.C.T. y art.55 del C.P.L.). </p>
<p>Reajuste acuerdo Junio a Diciembre/12 y Enero y Febrero/13. </p>
<p>No ha sido acompa&ntilde;ada la totalidad de los bonos de haberes de estos periodos, y ante la imposibilidad de su c&aacute;lculo, este rubro es rechazado. </p>
<p>Rubros indemnizatorios. </p>
<p>Debe ahora analizarse la procedencia de los rubros indemnizatorios devenidos de un despido directo dispuesto por el empleador, que se materializ&oacute; en la C.D. del 31-08-13, fundado en la falta o disminuci&oacute;n de trabajo luego del incendio del establecimiento y la imposibilidad de otorgar tareas livianas al actor luego de ese hecho y que a continuaci&oacute;n se transcribe ".producto del siniestro acaecido el 30 de Noviembre de 2012, por la cual se incendiara parte de las instalaciones y m&aacute;quina de la misma, la empresa ha debido concluir los servicios que prestaba a varios de sus clientes, lo que ha generado una disminuci&oacute;n importante de del trabajo que se realizaba y los consecuentes ingresos. Particularmente el trabajo de las m&aacute;quinas hiladoras en donde a Ud. se le hab&iacute;an asignado tareas livianas, resultan hoy de imposible cumplimiento e innecesarias por las razones previamente expuestas. En consecuencia le indicamos que resulta actualmente imposible asignarle una nueva labor adecuada a su incapacidad, la cual nunca ha sido determinada por su m&eacute;dico y no existe puesto h&aacute;bil a crearse para que Ud. cumpla con sus funciones acotadas. Por todo ello y conforme disposiciones del art. 212 de la LCT, procedemos a rescindir el contrato que nos ligara. .". </p>
<p>Paso a relatar brevemente la situaci&oacute;n f&aacute;ctica que culmina con el distracto. </p>
<p>El actor, luego de un prolongado periodo de licencia por su patolog&iacute;a de columna, es reincorporado a cumplir tareas livianas conforme dictamen del Cuerpo M&eacute;dico de la Subsecretar&iacute;a de Trabajo y Seg. Social del 28-09-11.Luego, vuelve a tener otro periodo de licencia por su enfermedad de columna, en el a&ntilde;o 2.013, que de acuerdo a los certificados m&eacute;dicos acompa&ntilde;ados se inicia en Mayo/13 hasta Julio/13. </p>
<p>Desarrollaba su trabajo, conforme los dichos de los testigos, en la m&aacute;quina pulidora, que se ubicaba en el sector o galp&oacute;n 3 del establecimiento, en la llamada "m&aacute;quina pulidora". </p>
<p>El 30 de Noviembre/12 se produjo un incendio en el establecimiento, el que fue grave, conforme surge de las constancias de materiales y m&aacute;quinas destruidas que informara el liquidador de siniestros de la compa&ntilde;&iacute;a de seguros. La demandada habr&iacute;a percibido de la compa&ntilde;&iacute;a de seguros La Segunda, la indemnizaci&oacute;n por esos da&ntilde;os. </p>
<p>Han declarado los testigos Lopez, Vazquez y Santilli , que el incendio destruy&oacute; fundamentalmente el sector o galp&oacute;n 3, con sus m&aacute;quinas, lo cual ocasion&oacute; una disminuci&oacute;n de trabajo y que inclusive se tuvo que comprar m&aacute;s materia prima a terceros, ya que el establecimiento no la pod&iacute;a producir. Y, si bien el actor se desempe&ntilde;aba en el sector 3, el que no habr&iacute;a sufrido da&ntilde;os, se debe considerar que la f&aacute;brica constituye una cadena de producci&oacute;n, y, la disminuci&oacute;n de trabajo en un sector, afecta a los otros sectores, y, finalmente a la capacidad de producci&oacute;n y de venta del establecimiento. </p>
<p>Al tiempo de ser despedido el actor, el 31 de Agosto/13, nada informa la pericia contable de la situaci&oacute;n econ&oacute;mico-financiera de la empresa, pero que se produjeron tres despidos, en el periodo Agosto/setiembre/13, justamente, unos meses despu&eacute;s de haberse producido el siniestro y tambi&eacute;n fuera despedido el actor. </p>
<p>Cabe recordar que, para justificar los despidos por falta de trabajo o fuerza mayor, el empleador debe probar:a) la existencia de la falta o disminuci&oacute;n de trabajo que por su gravedad no consienta la prosecuci&oacute;n del v&iacute;nculo; b) que la situaci&oacute;n no le es imputable; c) que respet&oacute; el orden de antiguedad en los despidos; d) perdurabilidad de la situaci&oacute;n de crisis (art. 247 L.C.T.). </p>
<p>Se deben tener en cuenta aqu&iacute; dos cuestiones que cronol&oacute;gicamente son: a) la acreditaci&oacute;n de la fuerza mayor y b) la imposibilidad de seguir otorgando tareas livianas al actor. </p>
<p>Entiende el Tribunal que el incendio parcial del establecimiento de la accionada, constituye un supuesto de fuerza mayor o falta o disminuci&oacute;n de trabajo no imputable al empleador, pues, aunque hubiese cobrado el seguro por el siniestro, resulta evidente que se hallaba imposibilitado de otorgar trabajo a la misma cantidad de operarios, hasta que quedara la f&aacute;brica reacondicionada con la misma cantidad de m&aacute;quinas, lo que insume un lapso de tiempo (C.N. Tr. Sala III, 27-04-09- "Coronel Eleodoro c/Descalzo Jorge D." ). </p>
<p>Pero, no ha demostrado la accionada que comenz&oacute; los despidos por el personal menos antiguo y, como consecuencia, no quedar&iacute;a aquella beneficiada con el pago del 50% de la indemnizaci&oacute;n. </p>
<p>Ahora bien, el actor trabajaba en la m&aacute;quina pulidora, cumpliendo tareas livianas, que sus compa&ntilde;eros le ayudaban a descargar la pasta, que requer&iacute;a esfuerzo, precisamente por su patolog&iacute;a de columna. </p>
<p>Entiendo que, el incendio en el sector 3 implic&oacute; una disminuci&oacute;n de trabajo en todos los otros sectores del establecimiento, precisamente, como ya dijera porque hay una cadena de producci&oacute;n, en la que las tareas de cada sector, van a depender de las cumplidas en los otros, pero el actor ya estaba desarrollando tareas livianas.Entonces, su trabajo se pudo ver disminuido, pudo implicar la ubicaci&oacute;n de los operarios del sector 3 en otros sectores, para no ser despedidos, pero, nuevamente queda sin demostrar que el reacomodamiento en el establecimiento de los operarios y que pudo implicar el despido de algunos operarios y a&uacute;n del propio actor, no fue a partir de los trabajadores menos antiguos. </p>
<p>El despido por falta o disminuci&oacute;n de trabajo, debe ser la &uacute;ltima ratio entre los recursos de los que dispone el empleador, pues la empresa tiene la obligaci&oacute;n de buscar otros medios a su alcance, si no superar al menos, paliar las consecuencias del trance desfavorable, debi&eacute;ndose entender por ello otras medidas menos graves, tales como la suspensi&oacute;n de la relaci&oacute;n laboral (art.221 LCT) u otras medidas ejecutadas con "buen criterio empresario" en vistas del cumplimiento del principio de continuidad del contrato de trabajo (arts.10 y 91 de la LCT). </p>
<p>Por otro lado, es carga del empleador acreditar que no tuvo tareas adecuadas para otorgarle al actor luego de producirse el incendio de la f&aacute;brica. </p>
<p>Se debe tener en cuenta que la empresa no est&aacute; obligada a crear un cargo acorde al estado de salud del trabajador o cambiar las condiciones de otro trabajador para hacer la vacante, ni duplicar posiciones dentro de la plantilla de personal. S&oacute;lo est&aacute; obligado a ofrecer esas tareas en la medida en que cuenta con las mismas, o cuando por la dimensi&oacute;n de la empresa pueda razonablemente ubicar al trabajador en un puesto acorde a su capacidad, dentro de las posibilidades que presenta una empresa en marcha (C. Tr. C&oacute;rdoba Sala 10 ma., 03-06-04 "Rivera Martin c/ Ferrocons S.A." ; CNAT Sala II, 12-08-92 "Morana Alberto c/ Osal S.A." sent.70.331, Manual de Jurisprudencia La Ley p.553). </p>
<p>Pero, necesariamente es el empleador quien debe demostrarlo, lo que no ha ocurrido en el caso que nos ocupa.En consecuencia corresponde el pago del otro 50% de la indemnizaci&oacute;n por antig&uuml;edad, en la suma de $79.538,40 (art.245 LCT). </p>
<p>Convenio celebrado ante la Subserecretar&iacute;a de Tr. y Seg. Social. </p>
<p>El actor percibi&oacute; el 50% de la indemnizaci&oacute;n por antig&uuml;edad como lo dispone el art. 247 de la LCT, lo que queda acreditado a trav&eacute;s del convenio celebrado ante la Subsecretar&iacute;a de Trabajo y Seg. Social, el 25-09-13, en la suma de $57.529,00 que en copia obra a fs. 63, correspondiendo en concepto de indemnizaci&oacute;n por antig&uuml;edad la suma de $39.767,40. . </p>
<p>No habiendo sido dicho convenio homologado en sede administrativa ni en sede judicial (art. 15 LCT) dicho pago no hace cosa juzgada, y debe ser considerado como pago a cuenta de mayo cantidad a tenor de lo dispuesto por el art. 260 de la LCT. </p>
<p>Multa art. 2 ley 25.323. </p>
<p>Esta multa castiga al empleador cuanto fehacientemente intimado por el trabajador no la abonare las indemnizaciones previstas en los arts. 232, 233 y 245 de la LCT y le obligare a iniciar acciones judiciales o cualquier instancia previa de car&aacute;cter obligatorio para percibirlas con un 50% m&aacute;s de dichas indemnizaciones. </p>
<p>Tambi&eacute;n permite la citada norma que, cuando hubiese habido causas que justificaren la conducta del empleador, los ju eces, mediante resoluci&oacute;n fundada, podr&aacute;n reducir prudencialmente el incremento indemnizatorio hasta su extinci&oacute;n. </p>
<p>Estimo que en este caso la multa debe ser rechazada.La demandada sufri&oacute; un grave da&ntilde;o en el establecimiento, ha quedado demostrado a trav&eacute;s de los testigos que hubo tambi&eacute;n una fuerte disminuci&oacute;n de trabajo, que hubieron otros obreros despedidos al tiempo que se extingui&oacute; el v&iacute;nculo laboral del actor. </p>
<p>Por otro lado, cumpli&oacute; con el pago del 50% de la indemnizaci&oacute;n, lo que demuestra su voluntad de extinguir la obligaci&oacute;n para con el actor, mientras que este &uacute;ltimo se advierte a trav&eacute;s de los copiosos emplazamientos que realizara a la demandada a lo largo de la relaci&oacute;n laboral y las numerosas sanciones que se le tuvieron que aplicar, no demostr&oacute; ser un empleado diligente. </p>
<p>Por todo lo expuesto la demanda en la suma de $39.767,40 que devengar&aacute; intereses legales desde el distracto, el 31-08-13 y hasta su efectivo pago. </p>
<p>Intereses. </p>
<p>Seg&uacute;n lo dispuesto por el art. 82 del CPL y art. 768 del CCCN, corresponde determinar los intereses a aplicar al capital de condena. </p>
<p>Siguiendo los lineamientos del fallo plenario de nuestro SCJ "Citbank N.A. en J. 28.144 caratulados "Lencinas Mariano c/ Citibank NA P/ Despido p/ Rec. Inc. y Cas." , doctrina obligatoria seg&uacute;n lo dispuesto por el art. 151 del CPC y T., se determina que a partir de su dictado resultar&aacute; aplicable la tasa de libre destino a 36 meses del BNA. Tasa que funciona como tope, correspondiendo a los tribunales inferiores verificar los fundamentos de su aplicaci&oacute;n a cada caso concreto. En virtud de ello, advierto que la tasa actual de inter&eacute;s cubre la p&eacute;rdida adquisitiva de la moneda. Sin que ello me impida en ciertos casos evaluar la conducta de la accionada durante el proceso. En este caso concreto, ya que se incluyen multas indemnizatorias que encarecen notablemente el cr&eacute;dito laboral de una peque&ntilde;a empresa, la tasa aplicable es la tasa activa cartera general nominal anual vencida a treinta d&iacute;as del Banco de la Naci&oacute;n Argentina (T.N.A.). Adem&aacute;s, no existen &iacute;ndices inflacionarios ni justificaci&oacute;n que motiven la aplicaci&oacute;n de una mayor.Por &uacute;ltimo a partir del 1 de Enero de 2018 corresponde la aplicaci&oacute;n de la tasa prevista en la ley 9.041. </p>
<p>A LA TERCERA CUESTION LA DRA. MARIA DEL C. NENCIOLINI DIJO: </p>
<p>Las costas se imponen siguiendo el principio chiovendano de la derrota, se imponen a la demandada en las pretensiones que se admiten y al actor en las que se rechazan (art. 31 C.P.L. y 35 y 36 C.P.C.C y T.). ASI VOTO. </p>
<p>Con lo que se dio por terminado el acto, pas&aacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta.- </p>
<p>MENDOZA, 21 de Junio de 2.018.- </p>
<p>Y VISTOS: El Tribunal en Sala Unipersonal </p>
<p>RESUELVE: </p>
<p>1-) Declarar para este caso concreto la inconstitucionalidad de la ley 7.198. </p>
<p>2-) Hacer lugar parcialmente a la demanda instada por GUSTAVO MIGUEL LOPEZ contra TRAPOLIMP S.A., condenando a esta &uacute;ltima a abonar en el plazo de cinco d&iacute;as a contar de la notificaci&oacute;n de la presente, la suma de PESOS TREINTA Y NUEVE MIL SETECIENTOS SESENTA Y SIETE con 40/100 ($39.747,40) en concepto de diferencia de indemnizaci&oacute;n por antig&uuml;edad (50%) con m&aacute;s sus intereses legales conforme lo resuelto en la Segunda Cuesti&oacute;n, CON COSTAS A CARGO DE LA DEMANDADA. </p>
<p>3-) Rechazar los rubros Diferencia por descuentos por faltas injustificadas, descuento por anticipo SAC ler.semestre/13, reajuste acuerdos salariales de Junio a Diciembre/12 y de Enero y Febrero/13, Multa art. 2 ley 25.323, que al solo efecto del c&aacute;lculo de las costas, se determina en la suma de pesos VEINTICUATRO MIL ($24.000,00) con m&aacute;s sus intereses legales, CON COSTAS A CARGO DEL ACTOR. </p>
<p>4-) Firme que sea la presente, pract&iacute;quese liquidaci&oacute;n por intermedio del Departamento Contable, y reg&uacute;lense los honorarios de los letrados y peritos actuantes, teniendo presente lo dispuesto por el art. 277 de la LCT. </p>
<p>REGISTRESE Y NOTIFIQUESE.- </p>
<p>DRA. MARIA DEL CARMEN NENCIOLINI </p>
<p>Camarista </p>
</div>
		


<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
//var ide = '<?php //echo $edi; ?>';
//alert(ide);

function $(element) {
	var element = document.getElementById(element);
  	return element;
}

$('<?php echo $edi; ?>').style.display = "block"; 

if('<?php echo $edi; ?>'=="ij"){$('sumarios').style.backgroundColor="#f4f9fd"; }
	



function borraHijos(node){	
    if (!node) return;
	node.innerHMTL = '';
    while(node.hasChildNodes()){
        borraHijos(node.firstChild);
        node.removeChild(node.firstChild);
    }
} 
 
</script>

</body>
</html>
