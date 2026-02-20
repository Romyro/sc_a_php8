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
<title>Consorcio</title>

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
b{font-size:inherit; line-height:inherit; font-weight:bold; font-size:inherit; }
</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">Consorcio de Propietarios Espect&aacute;culo P&uacute;blico vs. Instituto Provincial de la Vivienda (IPV) s. Ejecuci&oacute;n de expensas</div>
	<div class="fecha">06/12/2018</div>
	<div class="tribunal">Tercera C&aacute;mara en lo Civil -  Mendoza </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1023/19</span></p>	
			<div class="sumarios">
				<h4>Procesos de ejecuci&oacute;n - Juicio ejecutivo - Excepciones - Excepci&oacute;n de espera</h4>
				<p>Se revoca la sentencia que admiti&oacute; la excepci&oacute;n de espera y rechaz&oacute; la demanda que por ejecuci&oacute;n de expensas inst&oacute; un consorcio de copropietarios contra el Instituto Provincial de la Vivienda, pues se requiere de una sentencia de remate que declare la existencia o inexistencia del derecho a proceder ejecutivamente, y en caso de proceder es reci&eacute;n en esa etapa que el portador de un t&iacute;tulo ejecutable contra el Estado debe cumplimentar el procedimiento especial previsto para hacer efectivo los cr&eacute;ditos contra el Estado conforme Decreto ley 3839/57, quien realizar&aacute; las previsiones necesarias que permitan el pago inmediato o su inclusi&oacute;n en el presupuesto del ejercicio siguiente con sus respectivos intereses.</p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
<div id="texto" class="datos">
<p><br><b>Texto completo de la sentencia</b></p>
	
<p>En Mendoza, a los seis d&iacute;as del mes de Diciembre de Dos Mil Dieciocho, reunidos en la Sala de Acuerdo, los Sres. Jueces de esta Excma. Tercera C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario, trajeron a deliberar para resolver en definitiva los Autos N&ordm; 251.647/53.127 caratulados: "CONSORCIO DE PROPIETARIOS ESPECT&Aacute;CULO P&Uacute;BLICO C/ INSTITUTO PROVINCIAL DE LA VIVIENDA (IPV) P/ EJECUCI&Oacute;N DE EXPENSAS", originarios del Octavo Juzgado de Paz Letrado de esta Primera Circunscripci&oacute;n Judicial, venidos a esta instancia en virtud del recurso de apelaci&oacute;n interpuesto a fs. 75 contra la sentencia de fs. 71/73.</p>
<p>Llegados los autos al Tribunal, se orden&oacute; expresar agravios a los apelantes, lo que se llev&oacute; a cabo a fs. 82/83, contestando la recurrida a fs. 86/88 quedando los autos en estado de resolver a fs. 123.</p>
<p>Practicado el sorteo de ley, qued&oacute; establecido el siguiente orden de estudio: Dres. COLOTTO, M&Aacute;RQUEZ LAMEN&Aacute; Y AMBROSINI.</p>
<p>En cumplimiento de lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 141 del C.P.C., se plantearon las siguientes cuestiones a resolver.</p>
<p>PRIMERA CUESTION:</p>
<p>&iquest;Es justa la sentencia apelada?</p>
<p>SEGUNDA CUESTION</p>
<p>Costas.</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N EL DR. GUSTAVO COLOTTO DIJO:</p>
<p>I. La sentencia de fs. 71/73 desestim&oacute; la demanda por ejecuci&oacute;n de expensas instada por la actora, Consorcio de Propietarios Espect&aacute;culo P&uacute;blico, en contra del Instituto Provincial de la Vivienda (en adelante I.P.V.) haciendo lugar a la excepci&oacute;n de espera articulada por la accionada.</p>
<p>Se agravia en los siguientes t&eacute;rminos:</p>
<p>a) En primer lugar se agravia de que la Sra. Jueza a quo confunda el tr&aacute;mite de ejecuci&oacute;n de expensas con el de ejecuci&oacute;n de sentencia. A partir de este yerro genera toda una confusi&oacute;n. En forma previa al requerimiento de pago se efectu&oacute; la notificaci&oacute;n que prev&eacute; el art. 1 del Decreto ley n&deg; 3839/57.</p>
<p>Pretender que la tramitaci&oacute;n del pago de las expensas con el de ejecuci&oacute;n de sentencia se obtuviera por medio del tr&aacute;mite administrativo que prev&eacute; la Ley 6754 y 7045 es un absurdo, porque en su misma sentencia dice que "los interesados en el pago de cualquier suma de dinero resultante de una condena". La misma reconoce que primero debe existir una condena. Y que si su parte no tiene la condena contra el IPV a pagar las sumas en concepto de expensas c&oacute;mo va a realizar el tr&aacute;mite de cobro.</p>
<p>Que el Decreto ley 3839/57 establece cu&aacute;l es el procedimiento a realizarse cuando pretende ejecutarse una sentencia contra el Estado o sus reparticiones aut&aacute;rquicas y aut&oacute;nomas. Solo es aplicable cuando se intenta ejecutar una sentencia firme, situaci&oacute;n que no se da en el caso en el que la ejecuci&oacute;n tiene como base un t&iacute;tulo ejecutivo. </p>
<p>II. A fs. 86/88 contesta agravios el demandado solicitando el rechazo del recurso por los motivos que expone y que se dan por reproducidos en honor a la brevedad.</p>
<p>III. En primer lugar, como es sabido, el t&iacute;tulo ejecutivo importa un proceso especial, sumario y de ejecuci&oacute;n, destinado a hacer efectivo el cumplimiento de una obligaci&oacute;n documentada en alguno de los t&iacute;tulos extrajudiciales, convencionales o administrativos, legalmente dotados de fehaciencia o autenticidad. Importa, como se&ntilde;ala Podetti, "la constataci&oacute;n fehaciente de una obligaci&oacute;n exigible" y requiere en la tramitaci&oacute;n de su procedimiento de una "sentencia de remate", por la cual se ordena que se lleve la ejecuci&oacute;n adelante, en todo o en parte, o bien el rechazo de la ejecuci&oacute;n.</p>
<p>En este sentido, mediante la sentencia de remate se declara la existencia o inexistencia del derecho a proceder ejecutivamente. Finalmente, y frente a la hip&oacute;tesis de que la sentencia haya ordenado que se lleve adelante la ejecuci&oacute;n, se abre la &uacute;ltima etapa del procedimiento durante la cual se procede a hacer efectivo ese pronunciamiento. Es reci&eacute;n en esta etapa en la que el portador de un t&iacute;tulo ejecutable contra el Estado debe cumplimentar el procedimiento especial previsto para hacer efectivas los cr&eacute;ditos contra el Estado.</p>
<p>El procedimiento se&ntilde;alado ha sido contemplado en el art. 17 de la Ley N&ordm; 7045 que sustituye el art&iacute;culo 44 de la Ley N&deg; 6754 -a la que ha adherido el IPV a trav&eacute;s de la Resoluci&oacute;n 997/03 de su Directorio- y que prev&eacute; que "Los pronunciamientos judiciales que condenen al Estado Provincial o a cualquiera de sus organismos o dependencias [...], al pago de una suma de dinero o, cuando sin hacerlo su cumplimiento se resuelva en el pago de una suma de dinero, como as&iacute; tambi&eacute;n los arreglos extrajudiciales que lograran los mismos, ser&aacute;n satisfechos dentro de las autorizaciones para efectuar gastos contenidos en el Presupuesto General de la Administraci&oacute;n Provincial, sin perjuicio del mantenimiento de los reg&iacute;menes que en cada caso sean de aplicaci&oacute;n". "En el caso de que el presupuesto correspondiente al ejercicio financiero en que la condena deba ser atendida carezca del cr&eacute;dito presupuestario suficiente para satisfacerla, el Poder Ejecutivo Provincial, Entes y Organismos enunciados en el p&aacute;rrafo anterior, deber&aacute;n efectuar las previsiones necesarias, a fin de su inclusi&oacute;n en el presupuesto del ejercicio siguiente con sus respectivos intereses, a cuyo fin el Ministerio de Hacienda deber&aacute; tomar conocimiento fehaciente de la sentencia basada en autoridad de cosa juzgada antes del 31 de agosto del a&ntilde;o de elaboraci&oacute;n del presupuesto para el ejercicio siguiente". "... Los recursos asignados por la Ley de Presupuesto para el cumplimiento de las condenas, o arreglos extrajudiciales se afectar&aacute;n siguiendo un estricto orden de antig&uuml;edad...". "...Intertanto se efect&uacute;e &eacute;sta tramitaci&oacute;n, los Fondos y Valores y dem&aacute;s medios de financiamiento afectados a la ejecuci&oacute;n presupuestaria del Sector P&uacute;blico, ya se trate de dinero en efectivo, dep&oacute;sitos en cuentas bancarias, t&iacute;tulos, valores emitidos, obligaciones de terceros en cartera y, en general, cualquier otro medio de pago que sea utilizado para atender las erogaciones previstas en el Presupuesto General de la Provincia, son inembargables...". "S&oacute;lo en caso de incumplimiento por parte del Estado en la presupuestaci&oacute;n de la deuda en tiempo y forma, conforme a lo establecido en los p&aacute;rrafos anteriores, proceder&aacute; la ejecuci&oacute;n o embargo, seg&uacute;n lo dispuesto por Decreto ley N&deg; 3839/57 y dem&aacute;s normas aplicables del C&oacute;digo Procesal Civil...". </p>
<p>Como puede advertirse, de la normativa citada, surge claramente que se requiere de una sentencia de remate, a fin de que el Estado -o sus entes aut&aacute;rquicos- procedan a efectuar presupuestaci&oacute;n de la deuda, o en otros t&eacute;rminos, las previsiones necesarias que permitan el pago inmediato o su inclusi&oacute;n en el presupuesto del ejercicio siguiente con sus respectivos intereses. S&oacute;lo en caso de incumplimiento de esta carga, proceder&aacute; la ejecuci&oacute;n o embargo, previa notificaci&oacute;n por cedul&oacute;n a los t&eacute;rminos de la Ley N&deg; 3839/57.</p>
<p>En el mismo sentido, el accionado en su defensa, sin desconocer los lineamientos ut supra expuestos, al interponer la excepci&oacute;n de espera legal lo hace "en subsidio" (ver fs. 43) y "para el improbable caso de que Us&iacute;a ordenara seguir la ejecuci&oacute;n adelante", dejando planteado en aqu&eacute;lla oportunidad que el ejecutante no podr&aacute; proceder a la ejecuci&oacute;n de la sentencia de remate sino a trav&eacute;s del procedimiento previsto en el art. 44 de la Ley 6754.</p>
<p>Todo ello me convence que el agravio debe prosperar, correspondiendo, en consecuencia, el an&aacute;lisis del resto de las excepciones incoadas por el accionado y que no fueran objeto de tratamiento en la instancia precedente.</p>
<p>III. El demandado desconoce la deuda con fundamento en tres razones, a saber: que la cochera es usada en forma ileg&iacute;tima por los integrantes del consorcio actor, quienes la consideran de uso com&uacute;n, impidiendo el ingreso de su mandante a la misma; que el IPV nunca ha percibido canon alguno por parte del consorcio usuario de la cochera y finalmente se&ntilde;ala que se infiere del Reglamento de Copropiedad y Administraci&oacute;n que las expensas relativas a las cocheras ha quedado pendiente de resoluci&oacute;n.</p>
<p>En segundo lugar, impetra la inhabilidad de t&iacute;tulo en raz&oacute;n de la falta de personer&iacute;a del administrador, toda vez que del certificado surge que el Sr. Eduardo Blasco no era administrador al momento de suscribir el certificado de deuda, desde que el Acta de Asamblea extraordinaria de fecha 17/09/2012, agregada a fs. 33/5, lo designa desde el 1&deg; de octubre de 2012 por un per&iacute;odo de seis meses, transcurridos los cuales una nueva asamblea decidir&aacute; su continuaci&oacute;n o revocaci&oacute;n. Por lo expuesto, entiende que el mandato del Sr. Blasco fenec&iacute;a el 1&deg; de abril de 2013, esto es, m&aacute;s de un a&ntilde;o del inicio de la demanda.</p>
<p>Id&eacute;nticas excepciones fueron resueltas -y desestimadas- por este Tribunal en autos N&deg; 251.478/51.376, caratulados: "CONSORCIO PROPIETARIOS ESPECTACULO PUBLICO C/ INSTITUTO PROVINCIAL DE LA VIVIENDA (IPV) P/ EJECUCI&Oacute;N DE EXPENSAS" originarios del Primer Juzgado de Paz Letrado de esta Primera Circunscripci&oacute;n Judicial.</p>
<p>All&iacute; se sostuvo que la Ley 13512 en su art&iacute;culo 8 en su primera parte, pone a cargo de todos los propietarios "en proporci&oacute;n al valor de sus pisos o departamentos, salvo convenci&oacute;n en contrario, las expensas de administraci&oacute;n y reparaci&oacute;n de las partes y bienes comunes del edificio, indispensables para mantener en buen estado sus condiciones de seguridad, comodidad y decoro".</p>
<p>De la norma transcripta surge que el legitimado pasivo obligado al pago de las expensas comunes, es el titular dominial. Este principio tiene car&aacute;cter general y rige con independencia de las convenciones que pudieren haberse celebrado con terceros, las que para el consorcio son res inter alios acta (art. 1195, C&oacute;d. Civ.). El art. 17 de la Ley 13512 establece que la obligaci&oacute;n que pesa sobre los propietarios de contribuir el pago de las expensas, sigue siempre al dominio de sus respectivos pisos o departamentos en la extensi&oacute;n del at. 3266 del CC; siendo s&oacute;lo posible obligar al pago de expensas al propietario actual o su antecesor (RDPYC, "PROPIEDAD HORIZONTAL, EL CREDITO POR EXPENSAS", por Beatriz Are&aacute;n, p&aacute;g. 236 y 240).</p>
<p>La soluci&oacute;n es independiente tanto del rol social, que en materia de pol&iacute;tica inmobiliaria cumple el IPV, como del actual usuario de las mismas, circunstancias que no producen que dicho Organismo quede excluido del cumplimiento de la Ley 13512, sin perjuicio de las eventuales acciones que pudiere corresponderle.</p>
<p>En relaci&oacute;n al agravio relativo a que el Juez no tuvo en cuenta el Reglamento de Copropiedad y Administraci&oacute;n, en cuanto a que en el mismo se deja pendiente la cuesti&oacute;n de las cocheras, no resiste el mayor an&aacute;lisis, toda vez que de dicha cl&aacute;usula no surge que el IPV quede eximido del pago de las expensas necesarias por titularizar el dominio de las cocheras.</p>
<p>En cuanto a la falta de personer&iacute;a del administrador, se advierte que a fs. 33/5 se adjunta Acta de Asamblea de fecha 17/09/2012 en la cual se elige como administrador al Sr. Blasco desde el 01/10/2012 por el periodo de seis meses, fecha en la que una Asamblea decidir&iacute;a su continuaci&oacute;n o revocaci&oacute;n.</p>
<p>Posteriormente, a fs. 37 se agrega un instrumento firmado por el Sr. Eduardo Blasco y la Sra. Mar&iacute;a Montenegro -integrante del Consejo de Administraci&oacute;n- donde reconocen, que el Sr. Blasco es administrador del Consorcio desde octubre de 2012 y que permanece en el cargo a la fecha del mismo, esto es el 09/02/2015. Cabe precisar que dicho instrumento no fue impugnado por la demandada apelante y que el mismo justifica el car&aacute;cter de administrador del Sr. Blasco.</p>
<p>Por las consideraciones sobre la primera cuesti&oacute;n voto entonces por la afirmativa.</p>
<p>Sobre la primera cuesti&oacute;n el Dr. M&aacute;rquez Lamen&aacute; adhiere al voto que antecede.</p>
<p>SOBRE LA SEGUNDA CUESTI&Oacute;N EL DR. COLOTTO DIJO:</p>
<p>Las costas de Alzada deben ser impuestas al demandado recurrido por resultar vencido (art. 36 apartado I del C.P.C).</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n el Dr. M&aacute;rquez Lamen&aacute; adhiere al voto que antecede.</p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS:</p>
<p>El acuerdo que antecede, el Tribunal</p>
<p>RESUELVE:</p>
<p>1. Hacer lugar al recurso de apelaci&oacute;n articulado a fs. 75 por la parte actora, CONSORCIO DE PROPIETARIOS ESPECT&Aacute;CULO P&Uacute;BLICO. En consecuencia, modificar los dispositivos I, II y III de la sentencia de fs. 71/3 de fecha 09 de Noviembre de 2015, los que en definitiva dispondr&aacute;n:</p>
<p>"I. Hacer lugar a la demanda interpuesta por CONSORCIO DE PROPIETARIOS ESPECT&Aacute;CULO P&Uacute;BLICO, y en consecuencia, ordenar que prosiga la ejecuci&oacute;n adelante hasta tanto la parte actora reciba &iacute;ntegro pago de la suma de pesos Once Mil Novecientos Treinta y Ocho ($ 3032), con m&aacute;s los intereses pactados hasta su efectivo pago y sin perjuicio de su oportuna merituaci&oacute;n en la etapa de liquidaci&oacute;n.</p>
<p>II. Imponer las costas a la parte demandada.</p>
<p>III. Regular los honorarios de los Dres. Luis Daniel Cuervo y Belisario Andr&eacute;s Cuervo en la suma de PESOS NOVECIENTOS NUEVE CON 60/100 ($ 909,6) en forma conjunta sin perjuicio de los honorarios complementarios que correspondan (arts. 2, 3, 19, 28 y 31 Ley N&deg; 3641)</p>
<p>IV. Omitir la regulaci&oacute;n de honorarios de los profesionales intervinientes por el IPV (art. 1, Ley 5394)".</p>
<p>2. Imponer las costas de Alzada al ejecutado recurrido vencido.</p>
<p>3. Regular los honorarios profesionales de la Alzada a los Dres. Luis Daniel Cuervo y Belisario Andr&eacute;s Cuervo en la suma de PESOS TRESCIENTOS SESENTA Y TRES CON 84/100 ($ 363,84) en forma conjunta sin perjuicio de los complementarios que pudieran corresponder (art. 15, 19 y 31 Ley 3641).</p>
<p>4. Omitir la regulaci&oacute;n de honorarios de los profesionales intervinientes por el IPV (art. 1, Ley 5394).</p>
<p>Notif&iacute;quese y bajen.</p>
<p>Dr. Gustavo Colotto - Dr. Sebasti&aacute;n M&aacute;rquez Lamen&aacute;.</p>
<p>Constancia: Se deja constancia que la presente es suscripta por dos miembros de la C&aacute;mara, por encontrarse la Dra. Claudia Ambrosini en uso de licencia (Art. 141 C.P.C.C.y T.).</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
</script>

</body>
</html>
