<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="erreius";
$edi="ij";
//$edi="laley";
//$edi="microjuris";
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
<title>A.PRO.TA.M</title>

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
#ij .sumarios ol li,
#ij .sumarios ul li{text-align:justify; font-size:15px; }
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
	<div class="expediente">Asociaci&Oacute;n de Propietarios de Taxis de Mendoza (A.Pro.Ta.M.) (Aprotam) C/ Gobierno de la Provincia de Mendoza P/ Acci&Oacute;n Inconstitucionalidad</div>
	<div class="fecha">23/10/2018</div>
	<div class="tribunal">Suprema Corte de Justicia - Sala Segunda - Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><span class="rojo">IJ Editores</span></a> - <span class="cita rojo">Cita: IJ-DXLI-244</span></p>
			<p><label>Voces: </label>Contrato de Transporte - Medida Cautelar - Softwares - Internet</p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<ul>
				  <li> Corresponde rechazar una cautelar promovida por una asociaci&oacute;n de   propietarios de taxis de Mendoza contra la reforma de la Ley N&ordm; 9086   regulatoria del Sistema de Transporte de Pasajeros y Cargas que habilita   la regulaci&oacute;n de contratos de transporte con plataformas electr&oacute;nicas,   en tanto no se advierte -en la etapa liminar- la ilegitimidad de los   actos legislativos cuestionados, cuya dilucidaci&oacute;n exige una indagaci&oacute;n y   an&aacute;lisis que exceden de la instancia de conocimiento provisorio de una   precautoria.</li>
			  </ul>
				<br>
                <ul>
                  <li> El servicio de transporte sobre plataformas electr&oacute;nicas establecidos   por la Ley N&ordm; 9086 es definido como el servicio que con base en el   desarrollo de tecnolog&iacute;as de dispositivos m&oacute;viles, utilizando el sistema   de posicionamiento global y plataformas independientes, permite   conectar a usuarios que lo demanden, punto a punto, con conductores que   ofrecen dicho servicio mediante el uso de la misma aplicaci&oacute;n, para   celebrar un contrato en los t&eacute;rminos del art&iacute;culo 1280 y siguientes del   C&oacute;d. Civ. y Com., seg&uacute;n se trate de un servicio de transporte p&uacute;blico o   privado, respectivamente.</li>
                </ul>
                <br>
                <ul>
                  <li> El C&oacute;digo Civil y Comercial establece que existe contrato de   transporte cuando una parte llamada transportista o porteador se obliga a   trasladar personas o cosas de un lugar a otro, y la otra, llamada   pasajero o cargador, se obliga a pagar un precio o flete.</li>
                </ul>				
                <p>&nbsp;</p>
			
		  </div>
	  </div>
	</div><!--ediOrigen-->		
</div><!-- datos -->

		

		
<div id="texto" class="datos">
	
<p style="text-align:center; padding:10px; font-weight:bold; text-decoration:underline; font-size:16px;">Suprema Corte de Justicia de Mendoza - Sala II</p>
<p style="text-align:right; ">Mendoza, 23 de Octubre de 2018.-&nbsp;</p>
                                      <p>CONSIDERANDO:</p>
 <p>I.- Que a fs. 64/1965, la Asociaci&oacute;n de Propietarios de Taxis de   Mendoza (A.PRO.TA.M), a trav&eacute;s de sus representantes, solicita medida   cautelar en el marco de la acci&oacute;n de inconstitucionalidad interpuesta   contra la Ley n&deg; 9086 regulatoria del Sistema de Transporte de Pasajeros   y Cargas de la Provincia. Concretamente, solicita la suspensi&oacute;n de la   aplicaci&oacute;n de los arts. 7 de clasificaci&oacute;n del transporte; 34, 35, 37,   38 inc. i), 39, 40, 42 y 43 del servicio de taxi y remis, y mandatarias;   52, 53 y 57 del servicio de transporte privado a trav&eacute;s de plataformas   electr&oacute;nicas, de la citada norma, as&iacute; como la reglamentaci&oacute;n que se   dicte en su consecuencia, hasta tanto se resuelva el planteo de   inconstitucionalidad.</p>
 <p>Relata que la aplicaci&oacute;n plena de los art&iacute;culos impugnados perjudicar&iacute;a   el desarrollo de la actividad laboral y econ&oacute;mica de car&aacute;cter   alimentario de sus miembros.</p>
 <p>Se&ntilde;ala que la sanci&oacute;n de la ley produce una lesi&oacute;n de imposible   reparaci&oacute;n posterior, afectando principalmente los derechos de trabajar,   igualdad ante la ley y protecci&oacute;n contra la competencia desleal de los   permisionarios de taxis y remis asociados.</p>
 <p>Destaca la ilegalidad manifiesta de la norma impugnada, habida cuenta   de que la misma vulnera los derechos de los permisionarios de taxis y   remis asociados a A.PRO.TA.M, consagrados en los arts. 14 - derecho a   trabajar-, 14 bis - protecci&oacute;n del trabajo-, 16 - principio de   igualdad-, 28, y 42 de la Constituci&oacute;n Nacional.</p>
 <p>Fundamentan que la apariencia o verosimilitud del derecho invocado se   encuentra acreditado habida cuenta de que, evidentemente, los   permisionarios del servicio de taxis y remis han sido perjudicados con   las normas atacadas, afectando derechos de rango constitucional.</p>
 <p>Que el peligro en la demora se encuentra acreditado pues en fecha   28/2008/2018 vence el plazo para peticionar la renovaci&oacute;n de permisos de   explotaci&oacute;n econ&oacute;mica sobre taxis y remis, existiendo la posibilidad de   que &eacute;stos estos no se renueven, o se genera una causal de aplicaci&oacute;n de   sanciones, o que las empresas de plataformas el&eacute;ctricas ya hayan   iniciado actividades de prestaci&oacute;n de servicios de trasporte de   pasajeros, causando un grave e inminente riesgo en la merma del trabajo.</p>
 <p>En punto ala contracautela, se&ntilde;alan ser una entidad que nuclean a los   permisionarios de tasis y remis de vasta y reconocida trayectoria en el   medio de transporte de personas.</p>
 <p>II.- Corrido el traslado de la medida cautelar incoada, la Provincia de   Mendoza por medio de representante, solicita su rechazo.</p>
 <p>Inicialmente invocan que la medida cautelar innovativa planteada, a la   luz de los precedentes en el orden federal, resulta improponible, no   efectuando la accionante una fundamentaci&oacute;n diferenciada de la   verosimilitud del derecho; y que, de tener por verificado el mismo, se   estar&iacute;a avanzando directamente sobre la cuesti&oacute;n de fondo a resolver,   pudi&eacute;ndose llegar a obtener con la suspensi&oacute;n el mismo resultado que con   la sentencia definitiva.</p>
 <p>Afirma que no concurren en la especie los presupuestos que habilitar&iacute;an   la cautelar innovativa pretendida: no se advierte de manera palmaria   que la norma impugnada adolezca de los vicios enrostrados en la demanda,   no surgiendo de las constancias de autos y siendo insuficientes las   alegaciones gen&eacute;ricas contenidas en el escrito de demanda.</p>
 <p>Destaca que las consideraciones gen&eacute;ricas de la actora son   insuficientes para dar por satisfecho el recaudo esencial de peligro en   la demora para viabilizar la medida, am&eacute;n de no haber ofrecido   contracautela.</p>
 <p>Por ultimo denuncia como proceso con id&eacute;ntica pretensi&oacute;n los autos que   tramitan por ante el Tribuna de Gesti&oacute;n Judicial Asociada N&deg; 4 de esta   Circunscripci&oacute;n Judicial bajo el N&deg; 400.899 caratulado &ldquo;SAEZ FERNANDO Y   OTROS c/GOBIERNO DE LA PROVINCIA P/ ACCI&Oacute;N DE AMPARO&rdquo;.</p>
 <p>III.- A fs. 84/1988 Fiscal&iacute;a de Estado contesta la vista conferida y solicita el rechazo de la medida interpuesta.</p>
 <p>Sostiene que la actora ha incumplido los requisitos legales exigidos   para este tipo de medidas, tales como la verosimilitud del derecho, la   irreparabilidad del da&ntilde;o,; la ilegitimidad en el obrar de la   administrativo; el peligro en la demora; y la constituci&oacute;n de   contracautela.</p>
 <p>Denuncia, tal como lo hiciera la demandada directa, la existencia de un   precedente de id&eacute;ntico contenido al planteado en autos: Acci&oacute;n de   Amparo deducida en sede civil, habiendo sido rechazada por el Tribunal   en fecha 17 de septiembre pasado.</p>
 <p>IV.- Soluci&oacute;n del caso:</p>
 <p>a.- Principios que rigen la materia Este Tribunal ha admitido la   procedencia de medidas precautorias en las acciones declarativas de   inconstitucionalidad, dado que tienden a conseguir que &eacute;stas no pierdan   virtualidad jur&iacute;dica, no exigi&eacute;ndose un examen de certeza sobre la   existencia del derecho pretendido sino s&oacute;lo su verosimilitud, ya que el   juicio de verdad en esta materia se encuentra en oposici&oacute;n a la   finalidad del instituto cautelar que no es otra que atender a aquello   que no exceda el marco de lo hipot&eacute;tico (L.A. 122-13; 139-51).</p>
 <p>Sin perjuicio de ello y de acuerdo a la doctrina fijada por la Corte   Federal al respecto, se ha dicho que si bien, por v&iacute;a de principio,   medidas como la requerida no son admisibles respecto de actos   administrativos o legislativos dada la presunci&oacute;n de legitimidad de la   que gozan los actos de los otros poderes del Estado, las mismas pueden   proceder cuando se los impugna sobre base prima facie veros&iacute;miles, m&aacute;s   tal admisi&oacute;n requiere por parte de los jueces una especial prudencia en   la apreciaci&oacute;n de los recaudos que tornen viable su concesi&oacute;n   (C.S.19/195/201997, Doc.Jud.1998-A-203 y L.L.1997-E-524; 16/197/1996,   L.L. 1996-E-560; L.A.153: 83; 152:273; 201-88).</p>
 <p>Se ha se&ntilde;alado tambi&eacute;n que en las acciones de inconstitucionalidad el   dictado de las medidas cautelares no exige un examen de certeza sobre la   existencia del derecho pretendido, sino s&oacute;lo su verosimilitud, ya que   el juicio de verdad en esta materia se encuentra en oposici&oacute;n a la   finalidad del instituto cautelar que no es otra que atender a aquello   que no exceda el marco de lo hipot&eacute;tico (Fallos 300-2060; L.A.122-13;   L.A.139-51 entre otros).</p>
 <p>b.- Aplicaci&oacute;n al caso concreto Receptando tales principios se impone la desestimaci&oacute;n de la medida requerida.</p>
 <p>En efecto, de los antecedentes agregados a la causa no surge   suficientemente acreditado el cumplimiento de los requisitos exigidos   para la procedencia de la misma.</p>
 <p>No se advierte - en esta etapa liminar - la patente ilegitimidad de los   actos legislativos cuestionados, cuya dilucidaci&oacute;n exigir&aacute; una   indagaci&oacute;n y an&aacute;lisis que exceden de la instancia de conocimiento   provisorio de una precautoria. Estudio que implica un an&aacute;lisis detallado   de las circunstancias denunciadas y el cotejo de las normas en cuesti&oacute;n   con el marco jur&iacute;dico que se entiende vulnerado, lo que sin dudas   implicar&iacute;a avanzar sobre la cuesti&oacute;n sustancial a resolverse en estos   autos.</p>
 <p>En la especie, en orden al peligro en la demora invocado, su afirmaci&oacute;n   se funda en supuestos potenciales: la medida cautelar fue peticionada   el 30/2008/2018, cuando el plazo que denuncia para la renovaci&oacute;n de los   permisos de explotaci&oacute;n ya hab&iacute;a expirado, no habiendo siquiera indicios   del supuesto f&aacute;ctico y que la misma actora denuncia como fundante de la   urgencia que habilitar&iacute;a la medida.</p>
 <p>Finalmente, dado el car&aacute;cter provisorio de las medidas cautelares, el   rechazo de la aqu&iacute; peticionada no obsta a la procedencia de una nueva   petici&oacute;n, en el supuesto de que circunstancias sobrevinientes evidencien   la posibilidad cierta de frustraci&oacute;n del derecho invocado.</p>
 <p>Las costas deben ser a cargo de la parte actora vencida.</p>
 <p>Por lo expuesto, la Sala Segunda de la Suprema Corte de Justicia RESUELVE:</p>
 <p>I.- No hacer lugar a la medida cautelar solicitada a fs. 64/1965, con costas.</p>
 <p>III.- Diferir la regulaci&oacute;n de honorarios para su oportunidad.</p>
 <p>Notif&iacute;quese.</p>
 <p>Dr. Jos&eacute; V. Valerio</p>
 <p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

</body>
</html>
