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
<title>Administraci&oacute;n</title>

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
	<div class="expediente">ADMINISTRACI&Oacute;N TRIBUTARIA MENDOZA VS. SUDAM&Eacute;RICA VINOS S.A. S. APREMIO</div>
	<div class="fecha">21/08/2018</div>
	<div class="tribunal">QUINTA C&Aacute;MARA DE APELACIONES EN LO CIVIL - MENDOZA  </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 5906/18</span></p>	
			<div class="sumarios">
				<h4>Ejecuci&oacute;n fiscal - Apremio - Improcedencia de la excepci&oacute;n de inhabilidad de t&iacute;tulo</h4>
				<p>En un juicio de apremio se confirma el decisorio que desestim&oacute; la excepci&oacute;n de inhabilidad de t&iacute;tulo, toda vez que las boletas de deudas reun&iacute;an todos los requisitos exigidos por el art. 120 del C&oacute;digo Fiscal de Mendoza, m&aacute;xime si el emplazamiento fue cursado en el domicilio fiscal de la demandada, pues el hecho de que en la copia de la boleta de deuda no se haya actualizado el domicilio, no tiene la suficiente fuerza como para echar por suelo el hecho de que efectivamente la notificaci&oacute;n cumpli&oacute; su fin, llegando a manos del deudor, de modo que no existe motivo suficiente que autorice restar validez a las notificaciones practicadas con las boletas de deuda, por haberse encontrado debidamente resguardo el derecho de defensa de la demandada.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		

		
<div id="texto" class="datos">
	<p>Y VISTOS:</p>
<p>Estos autos arriba intitulados, originarios del Tribunal de Gesti&oacute;n Judicial Asociada en lo Tributario de la Primera Circunscripci&oacute;n Judicial, en estado de resolver y;</p>
<p>CONSIDERANDO:</p>
<p>I.- Que a fs. 135/142 el Sr. Juez a-quo rechaz&oacute; las excepciones de prescripci&oacute;n, pendencia del recurso administrativo e inhabilidad extr&iacute;nseca del t&iacute;tulo articuladas por la demandada.</p>
<p>En lo relativo a la excepci&oacute;n de prescripci&oacute;n consider&oacute; que la misma deb&iacute;a ser rechazada haciendo aplicaci&oacute;n del plazo de prescripci&oacute;n de cinco a&ntilde;os previsto en el C&oacute;digo Fiscal y teniendo en consideraci&oacute;n la existencia de dos causales suspensivas del curso de la prescripci&oacute;n.</p>
<p>Por su parte, decidi&oacute; rechazar la excepci&oacute;n de inhabilidad de t&iacute;tulo puesto que la notificaci&oacute;n de la boleta de deuda contiene todos los requisitos exigidos por el art. 120 del C.F. y fue notificada al demandado en su domicilio fiscal. Que adem&aacute;s el art&iacute;culo referido prev&eacute; que cuando se verifiquen cambios en los domicilios del sujeto pasivo, se anotar&aacute; en la boleta con firma del funcionario competente, tal lo que ocurri&oacute; en el caso de marras y si la demandada pretende alegar la ilegitimidad del documento debe arbitrar las herramientas procesales a tal efecto, puesto que la boleta de deuda se asimila a un instrumento p&uacute;blico. Respecto de los importes contenidos en la boleta, los mismos surgen de la determinaci&oacute;n efectuada en el procedimiento administrativo N&deg; 17348-D-2016 y adem&aacute;s no corresponde en ese an&aacute;lisis pues excede el marco del proceso de apremio.</p>
<p>Finalmente, en lo que respecta a la excepci&oacute;n de pendencia del recurso administrativo, tambi&eacute;n estim&oacute; su rechaz&oacute; puesto que el recurso en el cual se funda la misma debe ser anterior a la emisi&oacute;n de la boleta de deuda, adem&aacute;s no existe pendencia ya que el recurso alegado ya fue resuelto, rechazado y notificado conforme surge de fs. 46/47 del expediente administrativo N&deg;17348-D-2016 al que se encuentra acumulado el expediente 14214-d-2017.</p>
<p>II.- El decisorio fue apelado a fs. 147 por la accionada.</p>
<p>En sus fundamentos de fs. 156/160, se queja porque el juez para rechazar la excepci&oacute;n de prescripci&oacute;n, consider&oacute; como v&aacute;lidas las notificaciones que habr&iacute;a realizado A.T.M. en marzo de 2015 y diciembre de 2016, notificaciones que por sus fragantes irregularidades jam&aacute;s podr&iacute;an ser consideradas v&aacute;lidas y tenidas en cuenta para suspender la prescripci&oacute;n.</p>
<p>Se&ntilde;ala que en marzo de 2015, Sudam&eacute;rica Vinos S.A., ten&iacute;a constituido su domicilio fiscal en Callej&oacute;n Lemos N&deg; 598, de Ciudad (seg&uacute;n padr&oacute;n web, fs. 6 del expte. 17348), no obstante la supuesta notificaci&oacute;n se habr&iacute;a practicado en un domicilio rural que es donde Sudam&eacute;rica Vinos S.A. ejerce sus actividades productivas, pero no su domicilio fiscal.</p>
<p>Adem&aacute;s tales notificaciones, que constan a fs. 5 y 36 del expte. administrativo son avisos de recepci&oacute;n de cartas certificadas, medio que en modo alguno podr&iacute;a resultar id&oacute;neo para formalizar un emplazamiento toda vez que el aviso de retorno, no certifica contenido. Cita doctrina y jurisprudencia.</p>
<p>En consecuencia, -sigue- no estando acreditado en autos que A.T.M. haya cursado los emplazamientos que alega haber realizado, corresponde que V.E. deje sin efecto lo resuelto en primera instancia y haga lugar la excepci&oacute;n de prescripci&oacute;n articulada.</p>
<p>Se queja tambi&eacute;n por el resultado de la excepci&oacute;n de inhabilidad de t&iacute;tulo, al respecto se&ntilde;ala que se equivoca el Juez puesto que si se observa la boleta de deuda ejecutada, cuya constancia obra a fs. 1, 2 y 3 y la boleta de deuda acompa&ntilde;ada por su parte a fs. 9, 10 y 11, ambos instrumentos son distintos, por lo que f&aacute;cil resulta concluir que A.T.M. no cumpli&oacute; con el art. 120 del C.F. puesto que si consign&oacute; cambios en la boleta de deuda a ejecutar, los mismos debieron constar tambi&eacute;n en la copia que el notificador dej&oacute; a su parte, esta omisi&oacute;n l&oacute;gicamente la torna inh&aacute;bil ya que ambos instrumentos tienen que ser id&eacute;nticos.</p>
<p>Corrido el traslado pertinente, contesta la parte actora a fs. 163/168 solicitando el rechazo del recurso y peticionando la imposici&oacute;n de intereses sancionatorios y extensi&oacute;n de costas a cargo de los profesionales.</p>
<p>Finalmente, a fs. 172 dictamina el Fiscal de C&aacute;maras respecto de la excepci&oacute;n de prescripci&oacute;n, aconsejando la confirmaci&oacute;n de la resoluci&oacute;n de primera instancia, aunque supeditado la cuesti&oacute;n a lo que este Tribunal de alzada decida respecto de la validez de las notificaciones que pone en crisis el apelante.</p>
<p>III.- Ingresando al an&aacute;lisis del recurso, vemos que la quejosa se agravia por el resultado de dos de las defensas articuladas por su parte en primera instancia: la excepci&oacute;n de prescripci&oacute;n y de inhabilidad de t&iacute;tulo.</p>
<p>En lo relativo al agravio por el rechazo de la excepci&oacute;n de prescripci&oacute;n, este cuerpo entiende que debe desestimarse; ya que para sostener el mismo, la recurrente pretende que se declare la nulidad de las notificaciones practicadas a fs. 5 y 36 del expediente administrativo, lo que resulta una cuesti&oacute;n novedosa introducida por aqu&eacute;lla reci&eacute;n en esta instancia de revisi&oacute;n.</p>
<p>N&oacute;tese que la apelante no se queja del an&aacute;lisis que realiza el Juez de grado, por la normativa aplicable o los momentos en que el curso de la prescripci&oacute;n se vio suspendido y/o interrumpido, sino que se limita a manifestar su disconformidad con la forma en que se practicaron las notificaciones de fs. 5 y 36 del expediente administrativo N&deg; 17348-D-2016.</p>
<p>Y si bien fueron estas notificaciones las que el Juez tuvo en consideraci&oacute;n para determinar la suspensi&oacute;n del curso de la prescripci&oacute;n, el planteo relativo a su invalidez no puede ser admitido en esta instancia de revisi&oacute;n ya que no fue ventilado con anterioridad.</p>
<p>En este derrotero, no son v&aacute;lidas las alegaciones de la quejosa por las que afirma que no tuvo una oportunidad anterior para defenderse ya que el expediente administrativo fue introducido al proceso con posterioridad a la fecha en que su parte opuso excepciones; ello dista de la realidad plasmada en autos, la que devela que la demandada s&iacute; se encontr&oacute; en pleno conocimiento de la existencia del expediente administrativo N&deg; 17348-D-2016 al momento de defenderse (el 28 de julio de 2017), de hecho la misma acompa&ntilde;&oacute; en su escrito de contestaci&oacute;n un descargo presentado ante A.T.M. el 11 de julio de 2017, por la Sra. Victoria Carretero -representante de la demandada- por el que se atac&oacute; la boleta de deuda determinada en el expediente administrativo donde se encuentran agregas las notificaciones puestas ahora en crisis, por lo que no puede aducir que no conoc&iacute;a o pudo conocer las constancias de tal expediente.</p>
<p>En suma, la nulidad de las notificaciones practicadas en el expediente administrativo es una cuesti&oacute;n novedosa que no fue puesta al an&aacute;lisis del Iudex de grado, por lo que no corresponde que sea introducido en esta etapa de revisi&oacute;n, y es que "...el &aacute;mbito de conocimiento del tribunal de alzada se encuentra limitado a las cuestiones que han sido objeto de debate en la instancia precedente (conf. HITTERS, Juan Carlos, "T&eacute;cnica de los recursos ordinarios", Bs. As. 1988, p&aacute;g. 403 y ss.; C.N.C., Sala F, L.L. 1982-A, p&aacute;g. 363), no siendo por lo tanto la expresi&oacute;n de agravios la ocasi&oacute;n apta para introducir cuestiones no comprendidas en la relaci&oacute;n jur&iacute;dico-procesal inicial." Lo que surge "...impl&iacute;citamente de los arts. 137 y 141, inc. V, del C.P.C. y determina, como necesaria consecuencia, que el tribunal de apelaciones no est&eacute; obligado a pronunciarse sobre las cuestiones que han sido introducidas por primera vez en la expresi&oacute;n de agravios (conf. S.C.Mza., L.S. 199-67)." (Expte.: 52076 - IRA&Ntilde;ETA, JUAN CRUZ C/ FARAUT, GUSTAVO Y OTS. S/ ESCRITURACION. Fecha: 12/04/2016.).</p>
<p>En lo que respecta a la excepci&oacute;n de inhabilidad de t&iacute;tulo, la apelante se queja por cuanto considera que yerra el Juez al entender que las boletas de deuda re&uacute;nen todos los requisitos del art. 120 del C.F., observa que las boletas ejecutadas -cuyas constancias obran a fs. 1/3- no son id&eacute;nticas a las copias acompa&ntilde;adas por su parte a fs. 9/11, ya que el funcionario interviniente por A.T.M. s&oacute;lo aval&oacute; con su firma en la boleta ejecutada y no la copia, omisi&oacute;n que l&oacute;gicamente la torna inh&aacute;bil ya que ambos instrumentos tienen que ser id&eacute;nticos.</p>
<p>Nuevamente, no le asiste raz&oacute;n al apelante.</p>
<p>Se observa que las boletas de deudas obrantes a fs. 1/3, re&uacute;nen todos los requisitos exigidos por el art. 120 del C.F., y puntualmente respecto del domicilio, vemos que el emplazamiento fue cursado en el domicilio fiscal de la quejosa sito en Callej&oacute;n Lemos N&deg; 627 de Ciudad.</p>
<p>El hecho de que en la copia de la boleta de deuda no se haya actualizado el domicilio, no tiene la suficiente fuerza como para echar por suelo el hecho de que efectivamente la notificaci&oacute;n cumpli&oacute; su fin, llegando a manos del deudor.</p>
<p>Al respecto, explica Maurino, que si no obstante el vicio, el destinatario pudo conocer en tiempo el acto judicial, la notificaci&oacute;n ha logrado su finalidad espec&iacute;fica y no hay motivo para declararla inv&aacute;lida (Maurino, Alberto Luis "Nulidades Procesales", 2&ordf; edici&oacute;n actualizada, Astrea, 2005).</p>
<p>En conclusi&oacute;n, no existiendo motivo suficiente que autorice restar validez a las notificaciones practicadas con las boletas de deuda de fs. 1/3, por haberse encontrado debidamente resguardo el derecho de defensa de la demandada; corresponde rechazar el agravio relativo a la inhabilidad de t&iacute;tulo.</p>
<p>IV.- Corresponde ahora expedirse de la solicitud de aplicaci&oacute;n de intereses sancionatorios y extensi&oacute;n de costas a los profesionales de la demandada, que peticiona la actora en su escrito de contestaci&oacute;n del recurso.</p>
<p>Manifiesta que la parte contraria ha tenido una actitud re&ntilde;ida con la buena fe y los deberes de probidad y lealtad procesal, al desconocer que fue debidamente notificada cuando en los hechos acompa&ntilde;a la copia de dicha notificaci&oacute;n, as&iacute; tambi&eacute;n cuando falsamente intenta aducir una pendencia administrativa inexistente.</p>
<p>Tambi&eacute;n solicita que extiendan las costas a los profesionales de la demandada por no haber respectado los principios &eacute;ticos. </p>
<p>Ahora bien, el art. 47 del C.P.C. prev&eacute; la posibilidad de que el Juzgador imponga sanciones a los litigantes y/o sus profesionales en caso de violaci&oacute;n a los deberes que la legislaci&oacute;n procesal fija a las partes y sus auxiliares. Estas sanciones procesales constituyen facultades &iacute;nsitas en el poder jurisdiccional y tienden a hacer efectiva la direcci&oacute;n del proceso por el juez, la marcha regular del mismo, y el respeto que se le debe a la justicia y a los litigantes, profesionales y dem&aacute;s auxiliares.</p>
<p>Cabe se&ntilde;alar, adem&aacute;s, que el principio de autoridad, unido a elementa-les exigencias del orden, imponen la necesidad que los actos procesales se cumplan dentro de un marco de respeto hacia el &oacute;rgano judicial y hacia los litigantes, y que se desarrollen dentro de los l&iacute;mites y finalidades previstos por el ordenamiento procesal para el ejercicio de cada instituto.</p>
<p>Asimismo, se ha entendido que "debe privar un criterio restrictivo en la interpretaci&oacute;n de las sanciones que se aplican a los litigantes." (4&ordm; C&aacute;m. de Apel. de Mendoza, 10/10/1996, L.A. 138-203), debiendo proceder el Juez con prudencia a fin de no comprometer y operar en detrimento del derecho de defensa, que debe prevalecer por su jerarqu&iacute;a constitucional.</p>
<p>En el caso de marras, la accionada s&oacute;lo ha utilizado las defensas que ten&iacute;a a su alcance y que consider&oacute; procedentes para el ejercicio de su derecho de defensa. No se denota una actitud dilatoria ni violatoria de los deberes de probidad, lealtad y respeto a los que se refiere el art. 22 del C.P.C.</p>
<p>Por ello, este Tribunal entiende que no corresponde la aplicaci&oacute;n de las sanciones peticionadas por la apelada.</p>
<p>Por todo lo expuesto, este Cuerpo;</p>
<p>RESUELVE:</p>
<p>1. Rechazar el recurso de apelaci&oacute;n interpuesto a fs. 147 por el Dr. M. Gustavo Hanna en representaci&oacute;n de la demandada y en consecuencia; confirmar la resoluci&oacute;n dictada a fs. 135/142.</p>
<p>2. Rechazar el pedido de sanciones solicitado por la parte actora apelada a fs. 163/168 por las razones vertidas en el punto IV de los considerando.</p>
<p>3. Imponer las costas de alzada a la demandada apelante por resultar vencida.</p>
<p>4. Regular los honorarios por el tr&aacute;mite de apelaci&oacute;n a los Dres. M. Gustavo Hanna, Jimena R. S&aacute;nchez y Cristian Ruchaj en la suma de pesos cuarenta y cuatro mil setecientos nueve con 71/100 ($ 44.709,71), diecinueve mil ciento sesenta y uno con 30/100 ($ 19.161,30), sesenta y tres mil ochocientos setenta y uno ($ 63.871), todos con m&aacute;s I.V.A. si correspondiere (arts. 2, 3, 4, 15 y 31 L.A.).</p>
<p>DRA. CECILIA LANDABURU - DRA. MARIA LUZ COUSSIRAT - DRA. BEATRIZ MOUREU.</p>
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


</script>

</body>
</html>
