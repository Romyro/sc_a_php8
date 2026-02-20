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
<title>Coletta</title>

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
	<div class="expediente">Coletta, Ra&uacute;l Enrique s. Recurso extraordinario de inconstitucionalidad y casaci&oacute;n en: Quiroga, Lino Alberto vs. Mart&iacute;nez, No&eacute; s. Ejecuci&oacute;n de convenio</div>
	<div class="fecha">05/12/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 2233/19</span></p>	
			<div class="sumarios">
				<h4>Recurso de inconstitucionalidad - Recurso de casaci&oacute;n - Improcedencia - Ausencia de sentencia definitiva</h4>
				<p>Resultan improcedentes los recursos extraordinarios de inconstitucionalidad y casaci&oacute;n deducidos contra el auto que rechaza la tercer&iacute;a de dominio, pues la decisi&oacute;n recurrida carece del rasgo de definitividad necesario para la apertura de la v&iacute;a extraordinaria pues s&oacute;lo resulta susceptible de los recursos extraordinarios en el orden local, la decisi&oacute;n que pone fin al pleito, que dirime el debate sobre el aspecto principal de la contienda, impidiendo a su vez toda discusi&oacute;n ulterior sobre este, o aqu&eacute;lla que, pese a resolver una cuesti&oacute;n incidental, obsta a la prosecuci&oacute;n de la causa, pero en el caso la parte recurrente debi&oacute; previamente agotar el recurso ordinario para la revisi&oacute;n ante el tribunal de origen a los fines de posibilitar que se expida sobre las cuestiones alegadas en el recurso.</p>
		  </div>				
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Fallo</b></p>
<p>En Mendoza, al 05 de diciembre del 2018, reunida la Sala Segunda de la Excelent&iacute;sima Suprema Corte de Justicia en acuerdo ordinario, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa N&deg; 13-04193217-6/1, caratulada: "COLETTA RAUL ENRIQUE EN J:25.350 "QUIROGA LINO ALBERTO EN J: NUMERO 02.04.01-22859 C/ MARTINEZ NOE P/ EJECUCION DE CONVENIO" P/ REC. EXT. DE INSCONSTIT-CASACI&Oacute;N".</p>
<p>De conformidad con lo decretado a fs. 51, qued&oacute; establecido el siguiente orden de votaci&oacute;n en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal: primero DR. MARIO DANIEL ADARO, segundo Dr. JOS&Eacute; V. VALERIO y tercero Dr. OMAR ALEJANDRO PALERMO.</p>
<p>ANTECEDENTES:</p>
<p>A fs. 15/22 el Sr. Ra&uacute;l Enrique Coletta, por intermedio de representante, interpuso recursos extraordinarios de inconstitucionalidad y casaci&oacute;n contra la resoluci&oacute;n dictada a fs. 112/114 de los autos N&deg; 25.350, caratulado "Quiroga, Lino Alberto en juicio 02.04.01-22.859 c/ Mart&iacute;nez, Noe p/ Ejecuci&oacute;n de Convenio", pronunciada por la Excma. Primera C&aacute;mara del Trabajo de la Segunda Circunscripci&oacute;n Judicial de la Provincia de Mendoza.</p>
<p>A fs. 35 se admiti&oacute; formalmente el recurso, se orden&oacute; la suspensi&oacute;n de los procedimientos en la causa principal y se corri&oacute; traslado a la contraria, quien contest&oacute; a fs. 37/39.</p>
<p>A fs. 48 se agrega el dictamen del Sr. Procurador, quien por las razones que expuso aconsej&oacute; el rechazo del recurso de casaci&oacute;n planteado.</p>
<p>A fs. 51 se llam&oacute; al acuerdo para dictar sentencia definitiva consign&aacute;ndose el orden de estudio de la causa por parte de los Se&ntilde;ores Ministros del Tribunal.</p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
<p>PRIMERA: &iquest;Son procedentes los recursos interpuestos?</p>
<p>SEGUNDA: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>TERCERA: Pronunciamiento sobre costas.</p>
<p>SOBRE LA PRIMERA CUESTION EL DR. MARIO DANIEL ADARO, dijo:</p>
<p>I. La resoluci&oacute;n dictada por el Tribunal de grado aqu&iacute; cuestionada rechaz&oacute; la tercer&iacute;a de dominio interpuesta por el Sr. Coletta y orden&oacute; que rijan los procedimientos oportunamente suspendidos.</p>
<p>II. En ese sentido, el a quo argument&oacute;:</p>
<p>1. En la causa se orden&oacute; embargo sobre los bienes muebles propiedad del demandado que se encontraban en el domicilio real denunciado, d&aacute;ndose cumplimiento a fs. 29 de autos.</p>
<p>2. Expres&oacute; que el recurrente se present&oacute; como tercerista y aleg&oacute; ser propietario de los bienes objeto de embargo, al haber adquirido la propiedad de los mismos el d&iacute;a 24/09/15 en la subasta efectuada en los autos N&deg; 38.206 caratulados, "Ramos, Eduardo Manuel y Dora Assenza de Ramos p/ Concurso preventivo".</p>
<p>3. Sostuvo que los muebles embargados se hallaban en el domicilio real del demandado bajo el pleno uso y goce del mismo. Asimismo, no se denunci&oacute; situaci&oacute;n alguna que justificara la posesi&oacute;n de los bienes, como locaci&oacute;n o comodato</p>
<p>4. Concluy&oacute; que el tercerista no logr&oacute; acreditar su supuesta propiedad sobre los bienes muebles que se hallaban en el domicilio del demandado y dentro de la esfera de su custodia.</p>
<p>II. Contra dicha decisi&oacute;n el tercerista Sr. Coletta, interpone recursos extraordinarios de inconstitucionalidad y casaci&oacute;n.</p>
<p>1.- Enmarca el primer remedio extraordinario dentro del inciso 3 del art&iacute;culo 150 del C.P.C.</p>
<p>a. Sostiene que el auto recurrido adolece de incongruencia omisiva por no haber valorado la prueba ofrecida por su parte, espec&iacute;ficamente la prueba documental que acredita la adquisici&oacute;n de los bienes embargados en subasta p&uacute;blica.</p>
<p>b. Afirma, adem&aacute;s, que la resoluci&oacute;n ha sido dictada por un juez que no es el que entend&iacute;a en la causa, sin poner en conocimiento a las partes.</p>
<p>c. Expresa que nunca se le notific&oacute; el auto de sustanciaci&oacute;n de las pruebas de fs. 185, en contradicci&oacute;n con lo normado en el art. 68 del C.P.C.</p>
<p>2. El recurso de casaci&oacute;n lo funda en el art. 159 del C.P.C., alegando incorrecta aplicaci&oacute;n de los arts. 1 y 35 inc. h de la Ley 2144, art. 184 y 230 del C.P.C.. arts. 17 y 18 de la Constituci&oacute;n nacional y art. 1 de la Ley 7294.</p>
<p>III. En primer lugar y, en raz&oacute;n de la &iacute;ntima conexi&oacute;n que presentan ambos recursos ser&aacute;n tratados en forma conjunta (LS 320-217, 349-39, 347-193, 347-209, 345-154, 347-197, 401-75, 407-98). Agrego que, el nuevo C&oacute;digo Procesal Civil, Comercial y Tributario de Mendoza, aunque no se aplica al presente, en raz&oacute;n de lo expuesto por el art. 374 C.P.C.C.yT., establece la unificaci&oacute;n de los recursos extraordinarios (art.145 y conc. C.P.C.C.yT.) por lo que el tratamiento conjunto resulta apropiado.</p>
<p>1. Anticipo que los recursos no prosperan.</p>
<p>2. Se advierte que el pronunciamiento judicial cuestionado, auto que rechaza la tercer&iacute;a de dominio, no constituye sentencia definitiva, por lo que los recursos deben ser desestimados formalmente.</p>
<p>a. A tal efecto, resulta oportuno recordar que este Superior Tribunal interpretando el alcance de la restricci&oacute;n establecida por el Art. l5l del CPC, tiene dicho que s&oacute;lo resulta susceptible de los recursos extraordinarios en el orden local, la decisi&oacute;n que pone fin al pleito, que dirime el debate sobre el aspecto principal de la contienda, impidiendo a su vez toda discusi&oacute;n ulterior sobre el mismo, o aqu&eacute;lla que, pese a resolver una cuesti&oacute;n incidental, obsta a la prosecuci&oacute;n de la causa. Tales condiciones integran el concepto de definitividad erigido como recaudo formal de procedibilidad de la queja y por tanto, de cumplimiento insoslayable (LA 84-318; 86- 475; 85-21; 99-316; 128-22). Asimismo, se ha sostenido que la alegaci&oacute;n de arbitrariedad no suple el cumplimiento del requisito de sentencia definitiva a los efectos de la admisi&oacute;n de la queja (LA 104-258; CSJN LL REP XXV 1403-S-78).</p>
<p>b. En la especie, el recurrente impugna ante esta Corte la resoluci&oacute;n dictada a fs. 112/114, teniendo la posibilidad de interponer remedios ordinarios para su revisi&oacute;n ante ese mismo Tribunal de origen. Es decir, la parte recurrente debi&oacute; previamente agotar el recurso ordinario que el C&oacute;digo Procesal Laboral tiene previsto (art. 83 C.P.L.), a los fines de posibilitar que el tribunal de grado se expida sobre las cuestiones aqu&iacute; alegadas, circunstancia que no realiz&oacute;.</p>
<p>c. Como se advierte, la queja interpuesta no supera el valladar de la admisibilidad formal, por cuanto la decisi&oacute;n recurrida carece del rasgo de definitividad necesario para la apertura de la v&iacute;a extraordinaria. En efecto, y atento a los criterios de esta Corte, si la decisi&oacute;n en recurso era revisable en la instancia ordinaria por medio del recurso de reposici&oacute;n y &eacute;ste no se ha interpuesto, mal puede sostenerse que se ha cumplido con el requisito de definitividad. (L.S. 386-003).</p>
<p>3. Agrego, adem&aacute;s, que la admisi&oacute;n formal no causa estado, pudiendo ser modificada en esta etapa procesal (LS 410-136, entre muchos otros).</p>
<p>IV. Por todo lo expuesto, y si mi voto es compartido por mis distinguidos colegas de Sala, el recurso ser&aacute; rechazado.</p>
<p>AS&Iacute; VOTO.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere por sus fundamentos al voto que antecede.</p>
<p>SOBRE LA SEGUNDA CUESTION EL DR. MARIO DANIEL ADARO, dijo:</p>
<p>V. Corresponde omitir pronunciamiento sobre este punto, puesto que se ha planteado para el eventual caso de resolverse en forma afirmativa la cuesti&oacute;n anterior.</p>
<p>AS&Iacute; VOTO.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que antecede.</p>
<p>SOBRE LA TERCERA CUESTION EL DR MARIO DANIEL ADARO, dijo:</p>
<p>VI. Atento a lo decidido en la Primera Cuesti&oacute;n, las costas deben imponerse a la parte recurrente vencida (arts. 36 ap. I y 148 del C.P.C.).</p>
<p>ASI VOTO.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. JOS&Eacute; V. VALERIO adhiere al voto que antecede.</p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS:</p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Segunda de la Excma. Suprema Corte de Justicia fallando en definitiva,</p>
<p>RESUELVE:</p>
<p>I. Desestimar, formalmente, los recursos de inconstitucionalidad y casaci&oacute;n interpuestos a fs. 15/22.</p>
<p>II. Imponer las costas a la recurrente vencida (arts. 36. I y 148 del C.P.C.).</p>
<p>III. Regular los honorarios profesionales de los Dres. Mar&iacute;a Cecilia Bajinay en el 4,8 %, Marcos Adri&aacute;n Reche en el 1,44 %, Roberto Walther Espasandin en el 3,36 % sobre la base regulatoria que se establezca en la instancia de grado, por sus actuaciones en esta etapa recursiva (arts. 2, 3, 4, 15 y 31 de la Ley 3641 modificada por el Decreto ley 1304/75). El monto del IVA, deber&aacute; ser adicionado conforme a la subjetiva situaci&oacute;n de los profesionales beneficiarios frente al citado tributo (CS expte. 4120/200002 "Carinadu SA c/ Banco de la Provincia de Buenos Aires", 02/03/2016). Los montos concretos ser&aacute;n establecidos en la instancia de grado conforme a los porcentajes regulados.</p>
<p>IV. Dar a la suma de $ 690 (pesos seiscientos noventa), depositada a fs. 11, el destino previsto por el art. 47, inc. IV del C.P.C.</p>
<p>NOTIFIQUESE. OF&Iacute;CIESE.</p>
<p>DR. MARIO DANIEL ADARO - DR. JOS&Eacute; V. VALERIO.</p>
<p>CONSTANCIA: Se deja constancia que la presente resoluci&oacute;n, no es suscripta por el Dr. Omar Alejandro Palermo por encontrarse en uso de licencia (art. 88 apart. III del C.P.C.C.y T.)</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
