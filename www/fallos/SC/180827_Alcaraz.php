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
<title>Alcaraz</title>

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
	<div class="expediente">Gobierno de la Provincia de Mendoza c/ Alcaraz Felipa </div>
	<div class="fecha">27/08/2018</div>
	<div class="tribunal">Suprema Corte de Justicia - Sala Segunda - Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-114325-AR | MJJ114325 | MJJ114325 </span></p>
			<p class="azul">INTIMACI&Oacute;N AL CUMPLIMIENTO - REPRESENTANTES SINDICALES - JUBILACIONES - EXCLUSI&Oacute;N DE LA TUTELA SINDICAL - EMPLEADOS P&Uacute;BLICOS</p>
			<p>Procedencia de la exclusi&oacute;n de tutela sindical a los fines de poder emplazar a la representante gremial dependiente de la administraci&oacute;n p&uacute;blica para que inicie los tr&aacute;mites para acceder al beneficio jubilatorio.</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Cabe confirmar la sentencia que hizo lugar a la exclusi&oacute;n de tutela sindical en contra de la trabajadora a los fines de poder emplazar a la misma para que inicie los tr&aacute;mites para acceder al beneficio jubilatorio, pues resulta aplicable a los trabajadores que ejercen cargos gremiales la causal de extinci&oacute;n del contrato de empleo p&uacute;blico contemplada en el art. 59 del dec. Ley 560/73. </p>
				<p>2.-Resulta razonable la prohibici&oacute;n de postulaci&oacute;n o renovaci&oacute;n del mandato de la trabajadora una vez cursado el emplazamiento a iniciar los tr&aacute;mites jubilatorios, pues de lo contrario se caer&iacute;a en el absurdo de que un trabajador con cargos sindicales extender&iacute;a su contrato de trabajo a su voluntad por un tiempo indefinido, contrariando las disposiciones legales que determinan la finalizaci&oacute;n del mismo por acceder a los beneficios de la seguridad social. </p>
				<p>3.-La reserva de empleo por el plazo de un a&ntilde;o que dispone el art. 32 de la Ley 6.921 debe comenzar a correr desde la finalizaci&oacute;n del mandato que est&aacute; cumpliendo la trabajadora, soluci&oacute;n que resulta compatible con la parte final del art. 48 de la Ley 23.551, que dispone la extensi&oacute;n de la protecci&oacute;n durante el t&eacute;rmino de un a&ntilde;o a partir de la cesaci&oacute;n del mandato.</p>
				
			</div>
	  </div>
	</div><!--ediOrigen-->		
</div><!-- datos -->
		
<div id="texto" class="datos">
	<p>En Mendoza, al 27 de agosto del 2018, reunida la Sala Segunda   de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para   dictar sentencia definitiva la causa N&deg; 13-03725271-3/1, caratulada:   "ALCARAZ FELIPA EN J 153.207 "GOBIERNO DE LA PROVINCIA DE MENDOZA C/   ALCARAZ FELIPA P/ EXCLUSION TUTELA SINDICAL" P/ RECURSO EXT.   PROVINCIAL".</p> 
<p>De conformidad con lo decretado a fs. 71, qued&oacute;   establecido el siguiente orden de votaci&oacute;n en la causa para el   tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del   Tribunal: primero: DR. MARIO DANIEL ADARO, segundo: DR. OMAR ALEJANDRO   PALERMO y tercero: JOS V. VALERIO.</p> 
<p>ANTECEDENTES: </p>
<p>A fs.   10/23 Felipa Alcaraz, por intermedio su de representante, Dr. Felix   Olmos, interpuso recurso extraordinario provincial contra la sentencia   glosada a fs. 476/480 de los autos N&deg; 153.207, caratulados "Gobierno de   la Provincia de Mendoza c/ Alcaraz, Felipa p/ exclusi&oacute;n de tutela   sindical", originarios de la Excma. C&aacute;mara Sexta del Trabajo de la   Primera Circunscripci&oacute;n Judicial. </p>
<p>A fs. 44 se admitieron   formalmente el recurso planteado y se orden&oacute; correr traslado a la   contraria, quien respondi&oacute; a fs. 53/59 por intermedio de su   representante. </p>
<p>A fs. 65/66 se agreg&oacute; el dictamen del Sr.   Procurador General, quien por las razones que expuso aconsej&oacute; el rechazo   del recurso planteado. </p>
<p>A fs. 74/75 se hace parte y contesta Fiscal&iacute;a de Estado. </p>
<p>A   fs. 71 se llam&oacute; al Acuerdo para sentencia y se dej&oacute; constancia del   orden de estudio de la causa por parte de los Se&ntilde;ores Ministros del   Tribunal. </p>
<p>De conformidad con lo establecido por el art. 160 de   la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes   cuestiones a resolver: </p>
<p>PRIMERA: &iquest;Son procedentes los recursos interpuestos? </p>
<p>SEGUNDA: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde? </p>
<p>TERCERA: Pronunciamiento sobre costas. </p>
<p>SOBRE LA PRIMERA CUESTION EL DR. MARIO DANIEL ADARO, dijo: </p>
<p>I.La   sentencia de C&aacute;mara hizo lugar a la exclusi&oacute;n de tutela sindical   promovida por el Gobierno de la Provincia de Mendoza en contra de la   trabajadora Felipa Alcaraz a los fines de poder emplazar a la misma para   que inicie los tr&aacute;mites para acceder al beneficio jubilatorio. </p>
<p>Para as&iacute; decidir, formul&oacute; los siguientes argumentos: </p>
<p>1.   Felipa Alcaraz se desempe&ntilde;a como supervisora de enfermer&iacute;a en el   vacunatorio central, dependiente del Ministerio de Salud, desde el a&ntilde;o   2001. </p>
<p>a. Fue electa como miembro de la Comisi&oacute;n Revisora de   Cuentas de la Asociaci&oacute;n de Trabajadores de la Sanidad Argentina -ATSA-   (filial Mendoza), en las elecciones generales del 17/12/10, con mandato   desde el 02/02/11 al 02/02/15 y reelecta el d&iacute;a 12/12/14. </p>
<p>b. La   &uacute;ltima elecci&oacute;n fue notificada al Ministerio de Salud el d&iacute;a 24/02/15.   La misma no fue impugnada por parte del gobierno de la provincia, quien   inici&oacute; el procedimiento para lograr la exclusi&oacute;n de la tutela especial   de la que goza la accionada en su car&aacute;cter de representante gremial el   d&iacute;a 15/06/15. </p>
<p>2. Centr&oacute; el an&aacute;lisis en lo espec&iacute;ficamente   alegado por la parte actora, es decir, en la necesidad de excluir la   tutela sindical a los fines de cumplir con lo dispuesto por el art. 32   de la ley 6.921 en relaci&oacute;n al emplazamiento que debe cursar la   empleadora a los trabajadores que se encuentren en condiciones de   iniciar sus tr&aacute;mites jubilatorios. </p>
<p>En ese sentido, constat&oacute; que   la Sra. Alcaraz naci&oacute; el d&iacute;a 01/04/46 y que su ingreso a la   administraci&oacute;n p&uacute;blica fue el d&iacute;a 01/06/77, por lo cual cuenta con la   edad y antig&uuml;edad suficiente para considerarla en situaci&oacute;n de acogerse   la beneficio jubilatorio. </p>
<p>3. Asimismo verific&oacute; que la   trabajadora se desempe&ntilde;a en el cargo de supervisora de revisi&oacute;n de   cuentas de ATSA (filial Mendoza) desde 02/02/15 hasta el 02/02/19. </p>
<p>4.Determin&oacute;   aplicable a los trabajadores que ejercen cargos gremiales la causal de   extinci&oacute;n del contrato de empleo p&uacute;blico contemplada en el art. 59 del   Decreto ley 560/73, por lo que excluy&oacute; la tutela a los fines que la   administraci&oacute;n pueda emplazar a la trabajadora al inicio de sus tr&aacute;mites   jubilatorios. </p>
<p>5. Hizo lugar a la acci&oacute;n de exclusi&oacute;n de tutela   sindical con la prohibici&oacute;n a la trabajadora de ser postulada o reelecta   a partir de la intimaci&oacute;n a iniciar sus tr&aacute;mites jubilatorios y   corriendo el plazo de la intimaci&oacute;n desde la finalizaci&oacute;n de su mandato. </p>
<p>II. Contra dicha decisi&oacute;n la trabajadora demandada interpone recurso extraordinario provincial. </p>
<p>1.   Funda su planteo en los incisos c, e y g del art. 145 del CPCCyT. Alega   arbitrariedad, irracionalidad e incongruencia porque entiende que la   sentencia fall&oacute; ultra petita y se apart&oacute; de la forma en que qued&oacute;   trabajada la litis. </p>
<p>a. Expresa que la accionante no solicit&oacute; la   prohibici&oacute;n a la actora de postularse o ser reelegida ni tampoco que se   fijara un plazo, por lo que la sentencia se aparta de lo dispuesto en la   ley al limitar la protecci&oacute;n s&oacute;lo hasta la culminaci&oacute;n del mandato,   contrariando le art. 48 de la ley 23.551. </p>
<p>b. Alega que el   instituto de exclusi&oacute;n de tutela debe ser interpretado restrictivamente,   por lo que no debe extenderse a situaciones no contempladas   expresamente por la ley, como el caso de autos. </p>
<p>c. Sostiene   violaci&oacute;n al libre ejercicio del derecho humano a la libertad sindical   de la trabajadora, contenidos en los Convenios 87 y 98 de la O.I.T., al   establecer la prohibici&oacute;n de postularse y ser reelegida. </p>
<p>III. Anticipo que el recurso no prospera. </p>
<p>1.   Los agravios planteados por la parte recurrente pueden sintetizarse en   que el alcance de los requisitos para acceder a los beneficios   jubilatorios no constituyen justa causa a los fines de la procedencia de   la exclusi&oacute;n de la protecci&oacute;n gremial de la que gozaba la trabajadora. </p>
<p>2.La   sentencia cuestionada verific&oacute; los hechos alegados por la accionante en   relaci&oacute;n a la edad y antig&uuml;edad de la trabajadora y dispuso la   exclusi&oacute;n de la tutela sindical a los fines de posibilitar el   cumplimiento de lo dispuesto en el art. 32 de la ley 6.921. </p>
<p>3.   En el marco del sentido y alcance del instituto de protecci&oacute;n sindical,   entiendo que la empleadora realiz&oacute; el camino correcto, es decir, frente a   una trabajadora que goza de tutela sindical y que se encuentra en   condiciones de acceder a su jubilaci&oacute;n, la &uacute;nica opci&oacute;n posible es   solicitar la autorizaci&oacute;n judicial a los fines de intimar a la misma al   inicio de los tr&aacute;mites correspondientes. </p>
<p>Esto en raz&oacute;n de que el   sentido de la tutela sindical es evitar que mediante ciertos actos, que   en principio podr&iacute;an ser parte del ejercicio leg&iacute;timo de los derechos   del empleador -sancionar, despedir o ejercer el ius variandi- se   encubran conductas antisindicales que tengan la finalidad de   obstaculizar el ejercicio del derecho a la libertad sindical. </p>
<p>Es   por ello que la ley prev&eacute; el requisito previo de la resoluci&oacute;n judicial   que excluya la garant&iacute;a para los casos en que el empleador considere   pertinente suspender, despedir o modificar las condiciones de trabajo   del trabajador (art. 53 de la ley 23.551). </p>
<p>4. En este escenario,   encuentro razonable la soluci&oacute;n de la sentencia en relaci&oacute;n a la   prohibici&oacute;n de postulaci&oacute;n o renovaci&oacute;n del mandato de la trabajadora   una vez cursado el emplazamiento. De lo contrario, caer&iacute;amos en el   absurdo de que un trabajador con cargos sindicales extender&iacute;a su   contrato de trabajo a su voluntad por un tiempo indefinido, contrariando   las disposiciones legales que determinan la finalizaci&oacute;n del mismo por   acceder a los beneficios de la seguridad social (art. 59 decreto-ley   560/73 y 91 de la ley de contrato de trabajo) </p>
<p>5. En igual   sentido encuentro acertada la disposici&oacute;n de que la reserva de empleo   por el plazo de un a&ntilde;o que dispone el art.32 de la ley 6.921 comience a   correr desde la finalizaci&oacute;n del mandato que est&aacute; cumpliendo la Sra.   Alcaraz, esto es, desde el d&iacute;a 2/2/19. Esta soluci&oacute;n resulta compatible   con la parte final del art. 48 de la ley 23.551 que dispone la extensi&oacute;n   de la protecci&oacute;n durante el t&eacute;rmino de un (1) a&ntilde;o a partir de la   cesaci&oacute;n del mandato. </p>
<p>En los hechos la Sra. Alcaraz mantendr&aacute; su   contrato de trabajo en las condiciones normales hasta un a&ntilde;o despu&eacute;s de   terminado su mandato, es decir, hasta el 02/02/20, fecha hasta la cual   se le mantendr&aacute; la reserva de empleo si no accede antes a su beneficio   jubilatorio. </p>
<p>6. Lo dispuesto por la sentencia bajo an&aacute;lisis   resulta compatible con lo expresado por esta Sala en las causas   "Corvalan", -sentencia de fecha 12 de Marzo de 2015, LS477-025-, y   "Salas", L.S. 478-080 -sentencia de fecha 21 de mayo del 2015,   precedentes en las cuales se determin&oacute; que ante la duda acerca de si   corresponde o no llevar a cabo el tr&aacute;mite de exclusi&oacute;n de tutela deber&aacute;   ser decidida en sentido favorable al representante gremial, teniendo en   principal consideraci&oacute;n las garant&iacute;as constitucionales que subyacen. </p>
<p>En   el caso, la empleadora concurri&oacute; al tr&aacute;mite judicial de exclusi&oacute;n de   tutela sindical a los fines de intimar a su dependiente a iniciar sus   tr&aacute;mites jubilatorios, poniendo en resguardo los derechos sindicales y   las garant&iacute;as que los protegen, toda vez que se asegur&oacute; el ejercicio del   derecho de defensa de la trabajadora sindicalista en la instancia   judicial a los fines de descartar conductas contrarias a los derechos   constitucionales en juego. </p>
<p>En esa l&iacute;nea, n&oacute;tese que la   trabajadora demandada no desconoce ni cuestiona los elementos f&aacute;cticos   de la acci&oacute;n valorados por la sentencia, cuales son que la misma est&aacute; en   condiciones de edad y antig&uuml;edad de acceder a su jubilaci&oacute;n. De ese   modo, deja en pie la principal l&iacute;nea argumental del acto atacado frente   al cual no se vislumbra vicio de arbitrariedad. </p>
<p>7.En conclusi&oacute;n y   en relaci&oacute;n a lo expuesto precedentemente, luce razonable la exclusi&oacute;n   de tutela determinada en la sentencia, as&iacute; como la prohibici&oacute;n de   renovar mandato desde la intimaci&oacute;n y la activaci&oacute;n del plazo de la   intimaci&oacute;n a partir de la finalizaci&oacute;n de su mandato. </p>
<p>8. En esta   l&iacute;nea el recurso no dista de ser una mera discrepancia con lo valorado y   lo resuelto por el juez en la sentencia, por lo cual el recurso se   rechaza. </p>
<p>AS&Iacute; VOTO. </p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere por los fundamentos al voto que antecede. </p>
<p>SOBRE LA SEGUNDA CUESTION EL DR. MARIO DANIEL ADARO, dijo: </p>
<p>IV.   Corresponde omitir pronunciamiento sobre este punto, puesto que se ha   planteado para el eventual caso de resolverse en forma afirmativa la   cuesti&oacute;n anterior. </p>
<p>AS&Iacute; VOTO. </p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que antecede. </p>
<p>SOBRE LA TERCERA CUESTION EL DR. MARIO DANIEL ADARO, dijo: </p>
<p>V.   Atento al resultado a que se arriba en el tratamiento de la cuesti&oacute;n   que antecede, y conforme el principio chiovendano de imposici&oacute;n de   costas, las mismas se imponen al recurrente vencido. (art. 36.I C.P.C.C   T.). </p>
<p>ASI VOTO. </p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que antecede. </p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta: </p>
<p>S E N T E N C I A: </p>
<p>Y VISTOS: </p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Segunda de la Excma. Suprema Corte de Justicia fallando en definitiva, </p>
<p>R E S U E L V E: </p>
<p>1. Rechazar el recurso extraordinario provincial interpuesto a fs. 10/23 de autos. </p>
<p>2. Imponer las costas a la recurrente vencida, conforme a lo dispuesto en la Tercera Cuesti&oacute;n (arg. arts. 36.I C.P.C.C.yT.). </p>
<p>3.   Regular los honorarios profesionales de los Dres. Mar&iacute;a Soledad Beglia   en el 3.36%, Felix Alejandro Olmos en el 1% y Mar&iacute;a Cecilia Bianchedi en   el 4,8%, sobre la base regulatoria que se determine en la instancia de   grado. (arts. 15 y 31 de la ley 3641). En caso de corresponder, el monto   del IVA, deber&aacute; ser adicionado conforme a la subjetiva situaci&oacute;n de los   profesionales beneficiarios frente al citado tributo (CS expte.   4120/200002 "Carinadu SA c/. Banco de la Provincia de Buenos Aires",   02/03/2016). </p>
<p>NOTIF&Iacute;QUESE. </p>
<p>DR. MARIO DANIEL ADARO - Ministro </p>
<p>DR. JOS&Eacute; V. VALERIO - Ministro </p>
<p>CONSTANCIA:   Se deja constancia que la presente resoluci&oacute;n, no es suscripta por el   Dr. Omar Alejandro Palermo por encontrarse en uso de licencia (art. 88   apart. III del C.P.C.C.y T.). Secretar&iacute;a, 27 de agosto de 2018. </p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">


</script>

</body>
</html>
