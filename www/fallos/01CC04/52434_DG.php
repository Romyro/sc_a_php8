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
<title>D., G. DE E.</title>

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


iframe{width:100%; border:0; margin:auto;  }
</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">D. G. de E. V. L. B. E. F. y citada en garantia A. S. C. de S. L. s/ da&ntilde;os y perjuicios</div>
	<div class="fecha">04/04/2019</div>
	<div class="tribunal">Cuarta C&aacute;mara en lo Civil , Mendoza </div>
		
	<div id="ediOrigen">	
	  
<!-- MICROJURIS-->	  
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-118198-AR | MJJ118198 | MJJ118198 </span></p>
			<p class="azul">MENORES - EXIMENTES DE RESPONSABILIDAD - LESIONES - ESTABLECIMIENTOS EDUCACIONALES - DA&Ntilde;OS Y PERJUICIOS - INDEMNIZACI&Oacute;N</p>
			<p>Responsabilidad del titular del establecimiento educativo por las lesiones sufridas por una alumna durante la clase de educaci&oacute;n f&iacute;sica, al caer de las barras paralelas.</p>
			
			<p class="centro">Cuadro Cuantificatorio&nbsp;<br><img src="52434.png" border="0" ></p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Corresponde confirmar la sentencia que hizo lugar a la demanda de da&ntilde;os y perjuicios, ya que el antecedente anterior al trastorno motor deficitario en los miembros inferiores que presentare la actora fue la ca&iacute;da desde las barras paralelas durante la clase de educaci&oacute;n f&iacute;sica, siendo la lesi&oacute;n que &eacute;sta le produjo -contusi&oacute;n rad&iacute;culo-medular- perfectamente compatible con la mec&aacute;nica del evento da&ntilde;oso, lo que permite inferir la relaci&oacute;n causal a partir de las caracter&iacute;sticas del hecho fuente. </p>
				<p>2.-La conducta asumida por la accionante, menor de edad al momento del accidente, no reviste el car&aacute;cter de imprevisible, inevitable y ajeno a la autoridad educativa, en tanto el mismo se produjo en la clase de Educaci&oacute;n F&iacute;sica, al resbalar sus manos de las barras paralelas, atento que este hecho no s&oacute;lo fue previsible, sino que adem&aacute;s evitable si se hubieren adoptado mayores medidas de seguridad, no bastando para eximirse de responsabilidad probar que tomaron las medidas reglamentarias. </p>
				<p>3.-Los accidentes sufridos por los alumnos en las clases de educaci&oacute;n f&iacute;sica no pueden ser considerados eximentes de responsabilidad, pues a&uacute;n cuando se entienda que es inevitable, no puede sostenerse, en modo alguno, que sea extraordinario o imprevisible. <br>
				</p>
			</div>
	  </div>	<!--microjuris-->

	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Fallo</b></p>
<p>En la ciudad de Mendoza, a los cuatro d&iacute;as del mes de abril del a&ntilde;o dos mil diecinueve, siendo las doce horas, reunidos en la Sala de Acuerdos de esta Excma. Cuarta C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario, los se&ntilde;ores Jueces titulares, trajeron a deliberaci&oacute;n para resolver en definitiva estos autos N&ordm; 118.724/52.434 caratulados "D., G. DE E, V. L, B.E.F. Y CITADA EN GARANTIA A.S. C. DE S.L. S/DA&Ntilde;OS Y PERJUICIOS, originarios del D&eacute;cimo Segundo Juzgado en lo Civil, Comercial y Minas, Secretar&iacute;a No. 12, de esta Primera Circunscripci&oacute;n Judicial, venidos a este Tribunal en virtud de los recursos de apelaci&oacute;n interpuestos a fs. 342 y 345 por el Dr. Hugo O. Guzzo por la demandada Direcci&oacute;n General de Escuelas de la Provincia de Mendoza y por el Dr. Fabi&aacute;n A. Bustos Lagos por Fiscal&iacute;a de Estado respectivamente, en contra de la resoluci&oacute;n de fs. 326/333.</p>
<p>Practicado a fs. 367 el sorteo establecido por el Art. 140 del C&oacute;digo Procesal Civil, se determin&oacute; el siguiente orden de votaci&oacute;n: Dres. &Aacute;balos, Ferrer y Leiva. </p>
<p>De conformidad con lo dispuesto por el Art. 160 de la Constituci&oacute;n de la Provincia de Mendoza, se plantean las siguientes cuestiones a resolver: </p>
<p>Primera cuesti&oacute;n: </p>
<p>&iquest;Debe modificarse la sentencia en recurso? Segunda cuesti&oacute;n: </p>
<p>&iquest;Costas? Sobre la primera cuesti&oacute;n propuesta la Sra. Juez de C&aacute;mara, Dra. Mar&iacute;a Silvina &Aacute;balos, dijo: </p>
<p>I.- Llega en apelaci&oacute;n la sentencia que glosa a fs. 326/333, por la cual el Sr. Juez "A Quo" hizo lugar a la demanda contra D.G.E. y V.L., conden&aacute;ndolos a abonar a la actora M.S.D. la suma integrativa de capital e intereses $1.438,61, y a la co-accionante M.D.G.S.la suma integrativa de capital e intereses de $71.930,50, con m&aacute;s los intereses correspondientes en caso de incumplimiento de la presente y hasta el momento del efectivo pago; declar&oacute; que la condena se haga extensiva a la co-demandada "S.C.de S. LTDA." en base a lo dispuesto por el art. 118 de la ley 17418; rechaz&oacute; la demanda contra la co-demandada B.E.F, con costas a la actora y regul&oacute; los honorarios a los letrados intervinientes por lo que prosper&oacute; la demanda y por lo que se rechaz&oacute;; por el incidente de caducidad diferidos a fs. 86 de autos N&deg; 120.100 S.C.de S.L. en juicio 118724 -"D.M.S. por si y P.S.H.M. M.D.,G.S. C/ D.G.E. y ots. P/ DyP- P/Tercer&iacute;a" y por el tr&aacute;mite de la tercer&iacute;a, diferidos a fs. 86 de autos N&deg; 120.100 S.C.de S.L. en juicio 118724 -"D.M.S. por si y P.S.H.M. M.D.,G.S. C/D.G.E. y ots. P/ DyP- P/Tercer&iacute;a". </p>
<p>A fs. 353/356 el Dr. Hugo O. Guzzo por la demandada Direcci&oacute;n General de Escuelas y a fs. 358/359 el Dr. Fabi&aacute;n Bustos Lagos en representaci&oacute;n de Fiscal&iacute;a de Estado, expresan agravios solicitando que se revoque la sentencia en crisis, rechaz&aacute;ndose la demanda por haberse configurado la eximente de responsabilidad "caso fortuito" y por no existir relaci&oacute;n de causalidad entre el hecho y las lesiones, peticionando adem&aacute;s la primera de las nombradas, para el supuesto que no se haga lugar a las quejas, que el da&ntilde;o moral sea reducido a $20.000 con m&aacute;s intereses; no contest&aacute;ndolos la parte accionante y quedando la causa a fs. 366 con autos para sentencia. </p>
<p>II.- PLATAFORMA FACTICA. </p>
<p>A fs.51/55, 64/65, 67/68 y 70/73 las accionantes deducen demanda de da&ntilde;os y perjuicios por la suma de $130.000 con m&aacute;s intereses, costas y accesorios legales contra Direcci&oacute;n General de Escuelas, Beatriz E. Fern&aacute;ndez y V&iacute;ctor L&aacute;zaro. </p>
<p>Se&ntilde;alan como fundamento de la petici&oacute;n resarcitoria, que la menor el 29 de agosto de 2007, siendo aproximadamente las 14 hs., durante la hora de clases de Educaci&oacute;n F&iacute;sica, cae de la denominada "barra paralela" donde se ejercitaba por indicaci&oacute;n del profesor de educaci&oacute;n f&iacute;sica. Que esa misma noche comenz&oacute; a sentir fuertes dolores en su espina dorsal. Que al d&iacute;a siguiente concurri&oacute; al Hospital Humberto Notti donde fue atendida en la guardia presentando un cuadro de mialgia por el cual es medicada. Que en las primeras horas del d&iacute;a 31 de agosto sufri&oacute; una absoluta inmovilidad de sus miembros inferiores por lo que es trasladada nuevamente al Hospital Humberto Notti, en el cual es diagnosticada por "traumatismo medular, impotencia funcional de miembros inferiores con p&eacute;rdida de fuerza muscular" disponiendo su internaci&oacute;n y permaneciendo durante 11 d&iacute;as hasta que obtuvo el recupero de su movilidad. Reclama gastos terap&eacute;uticos y da&ntilde;o moral. </p>
<p>A fs. 100/104 la Direcci&oacute;n General de Escuelas, -en forma concordante con Fiscal&iacute;a de Estado a fs. 130/131- opone falta de legitimaci&oacute;n sustancial pasiva respecto de la Directora de la Escuela y del profesor de educaci&oacute;n f&iacute;sica. </p>
<p>Refiere que la ca&iacute;da se produce accidentalmente y sin la intervenci&oacute;n de nadie. Que luego del golpe no inform&oacute; ning&uacute;n tipo de dolor o padecimiento que pudiera hacer sospechar secuela alguna. Que se levant&oacute; sola y se qued&oacute; al costado de la cancha descansando.Que en la hora siguiente practic&oacute; una coreograf&iacute;a con la m&uacute;sica de "Patito Feo" y que en dicha ocasi&oacute;n tampoco manifest&oacute; anomal&iacute;as. </p>
<p>Afirma que no existe nexo de causalidad entre la ca&iacute;da en la escuela y lo sufrido en los d&iacute;as posteriores, y que al tomar conocimiento de la internaci&oacute;n de la alumna, la directora de la escuela concurri&oacute; al Hospital a ver a la ni&ntilde;a, donde se firmaron los papeles del seguro escolar y se le entreg&oacute; la suma de $50 a la madre en raz&oacute;n de haber manifestado que carec&iacute;a de dinero para los gastos que implicaba tener a su hija internada. Solicita el rechazo de los da&ntilde;os reclamados. </p>
<p>A fs. 3/9 de los Autos N&deg; 120.100 "S.C.de S.L. en juicio 118724 -D.M.S. por si y p.s.h.m. M.D.,G.S. C/D.G.E. y ots. P/DyP- P/Tercer&iacute;a", contesta la citada en garant&iacute;a S.C. de S.L., rechazando la citaci&oacute;n en garant&iacute;a, instancia que fue declarada caduca. </p>
<p>En subsidio contesta demanda, reconociendo la producci&oacute;n del accidente, pero invocando la eximente de responsabilidad "caso fortuito" (art. 1.117 del C.C.). Niega la existencia de los rubros reclamados y su extensi&oacute;n. </p>
<p>Producidas las pruebas, se dicta sentencia. </p>
<p>III.- LA SENTENCIA RECURRIDA. </p>
<p>El Iudex, en cuanto a la norma aplicable, refiere que trat&aacute;ndose de da&ntilde;os causados con ocasi&oacute;n de la actividad educativa de establecimientos escolares, al propietario le resulta aplicable el r&eacute;gimen del art.1117 del C&oacute;digo Civil que prescribe un tipo de responsabilidad objetiva en funci&oacute;n del deber de seguridad, estableci&eacute;ndose como &uacute;nica causa de liberaci&oacute;n el caso fortuito en un sentido amplio, comprensivo de todo hecho que se presente como imprevisible e inevitable; apareciendo insuficiente que la autoridad escolar pruebe que asumi&oacute; diligencias gen&eacute;ricas, ni a&uacute;n espec&iacute;ficas, lo que s&oacute;lo demuestran su "no culpa". </p>
<p>En lo concerniente a la responsabilidad de los directivos y profesores, esta se configura cuando pudiendo evitar un hecho da&ntilde;oso no lo evitan o que con su conducta lo posibilitan, quedando sujeta la prueba a qui&eacute;n sostenga esa cuesti&oacute;n. </p>
<p>Del an&aacute;lisis de las pruebas, el Magistrado entiende que la demandada D.G.E. no ha probado la eximente invocada, referida a la falta de relaci&oacute;n de causalidad entre la ca&iacute;da de la menor en la escuela y el da&ntilde;o sufrido, en especial cuando el perito m&eacute;dico se expidi&oacute; que la etiolog&iacute;a que la menor perdiera la movilidad de las piernas fue la ca&iacute;da descripta desde el pasamanos, conclusi&oacute;n no observada por las partes, no habiendo tampoco la accionada inquirido al galeno si la lesi&oacute;n padecida se debi&oacute; manifestar inmediatamente al golpe o si lo hace luego de un lapso de tiempo de producirse el evento. </p>
<p>Rechaza igualmente la eximente "caso fortuito" opuesta por la citada en garant&iacute;a, en raz&oacute;n que el propio profesor de gimnasia reconoci&oacute; que era previsible una ca&iacute;da y que le hab&iacute;a pasado antes, cuando los ni&ntilde;os se zafaban de las manos y ca&iacute;an parados, juzgando que tambi&eacute;n era evitable si se hubieran adoptado todos los elementos de seguridad -por ejemplo colch&oacute;n de aire de mayor amortiguaci&oacute;n en las ca&iacute;das u otros acordes a la altura de los elementos y de los alumnos- a los efectos que, de producirse la ca&iacute;da desde las barras paralelas, no sufran los ni&ntilde;os lesiones. </p>
<p>Declara responsable al profesor de Educaci&oacute;n f&iacute;sica, qui&eacute;n debi&oacute; preveer que los alumnos cayeran ya sea de espalda, sentado ode cabeza, tomando las m&aacute;ximas medidas de seguridad o en su defecto no permitiendo que los ni&ntilde;os de baja estatura utilizaren las barras paralelas a esa altura sin contar con elementos de seguridad suficientes para el caso. </p>
<p>Rechaza la demanda contra la directora, por no haberse probado el factor subjetivo de responsabilidad -culpa-, dado que no es exigible que aquella deba controlar simult&aacute;neamente todos los programas, tareas diarias y cursos en forma presencial y en tiempo real para evitar que se realice un ejercicio espec&iacute;fico. </p>
<p>Reconoce por gastos m&eacute;dicos $1.000 y $438,61 en concepto de intereses Ley 4087 y por da&ntilde;o moral $50.000 y $21.930,50 por intereses Ley 4087 a la fecha de la sentencia en crisis, con m&aacute;s los intereses correspondientes en caso de incumplimiento y hasta el momento del efectivo pago, haciendo extensiva la condena a la citada en garant&iacute;a conforme lo dispuesto por el art. 118 Ley 17.418. </p>
<p>IV. LA EXPRESION DE AGRAVIOS. </p>
<p>A fs. 353 y sgtes. el Dr. Hugo O. Guzzo por la Direcci&oacute;n General de Escuelas se agravia de la falta de reconocimiento del caso fortuito previsto en el art.1.117 del C&oacute;d Civil, entendi&eacute;ndose por aquel, el que previsto, no pudo ser evitado. </p>
<p>Relata que el Profesor de Educaci&oacute;n f&iacute;sica dispuso hacer ejercicios en paralelas utilizando elementos reglamentarios y de seguridad -colchonetas sobre un banco para mermar la distancia con el piso y para amortiguar cualquier ca&iacute;da, coloc&aacute;ndose a un costado por las dudas-, siendo imposible que se tomen m&aacute;s medidas a los fines did&aacute;cticos, ya que lo contrario impedir&iacute;a hacer actividad f&iacute;sica. </p>
<p>Afirma que se ha configurado la excepci&oacute;n del caso fortuito teniendo su origen el golpe y contusi&oacute;n exclusivamente en la fatalidad, no pudiendo atribuirse responsabilidad a su parte. </p>
<p>Se queja que el "A Quo" no tuviere presente que no exi ste relaci&oacute;n de causalidad que justifique culpa y/o responsabilidad en cabeza de la DGE. </p>
<p>Refiere que de las pruebas ofrecidas surge que la menor resbal&oacute; por no agarrarse bien con sus manos y cay&oacute; a la colchoneta; que el profesor la hizo sentar en un costado para descansar siguiendo su evoluci&oacute;n; que no exterioriz&oacute; ninguna molestia, que fue a practicar una coreograf&iacute;a de baile y posteriormente en forma normal se retir&oacute; a su casa, siendo contestes los informes y testimonios (ver fs. 189 y vta.) que la ca&iacute;da de la alumna no signific&oacute; ning&uacute;n problema para la misma, surgiendo del informe de fs.88, que la ni&ntilde;a se hab&iacute;a ca&iacute;do de una escalera en su casa el 28 de agosto del mismo a&ntilde;o, con lesiones de consideraci&oacute;n. </p>
<p>A toda eventualidad, para el caso que no se haga lugar a los agravios, la recurrente critica el monto y los conceptos por los que prospera la acci&oacute;n. </p>
<p>Denuncia que el informe del perito m&eacute;dico neurol&oacute;gico no contempl&oacute; la ca&iacute;da de la menor en la escalera de su casa, por lo que se ha reconocido $50.000 de da&ntilde;o moral m&aacute;s intereses sin pruebas suficientes o concretas que presupongan un padecimiento, cuando surge que la ausencia de la menor a clases no fue prolongada y fue asistida inmediatamente con clases particulares; que no estuvo privada de caminar ni de hacer actividad alguna, ni present&oacute; incapacidad f&iacute;sica o ps&iacute;quica ostensible, por lo que solicita su reducci&oacute;n a $20.000. </p>
<p>A fs. 358/359 el Dr. Fabi&aacute;n Bustos Lagos por Fiscal&iacute;a de Estado se agravia del pronunciamiento en crisis, manifestando que la ca&iacute;da constituy&oacute; un supuesto de caso fortuito, -un hecho imprevisible e inevitable- ello en raz&oacute;n que se adoptaron todas las medidas de seguridad que ameritaba la ocasi&oacute;n y el profesor de educaci&oacute;n f&iacute;sica estaba supervisando la actividad. </p>
<p>Critica que se tenga por probada la relaci&oacute;n de causalidad entre el hecho da&ntilde;oso y los da&ntilde;os, cuando &eacute;stos tuvieron su origen en un accidente dom&eacute;stico al caer la ni&ntilde;a en las escaleras de su casa, extremo que, no obstante haber sido ocultado al galeno, &eacute;ste determin&oacute; que no exist&iacute;an secuelas de la ca&iacute;da de las barras paralelas ni que requiri&oacute; tratamiento alguno. </p>
<p>V. LA NORMATIVA APLICABLE Y ANALISIS DEL CASO. </p>
<p>A).- Relaci&oacute;n de causalidad.Caso fortuito. </p>
<p>1).- Como es sabido, la expresi&oacute;n de agravios es el acto mediante el cual, fundando la apelaci&oacute;n el recurrente, refuta total o parcialmente las conclusiones establecidas por la sentencia en lo que ata&ntilde;e a la apreciaci&oacute;n de los hechos o de la prueba o a la aplicaci&oacute;n de las normas jur&iacute;dicas. (PALACIO, Lino, "Derecho Procesal", Buenos Aires, 1.975, Tomo V, p&aacute;g. 266). </p>
<p>A lo expuesto, puede agregarse, siguiendo a PODETTI, que cuando un sujeto realiza el acto de disconformidad con una resoluci&oacute;n judicial, que implica la interposici&oacute;n de un recurso, contrae la obligaci&oacute;n procesal de dar al Tribunal que debe resolver el recurso, las razones de hecho y jur&iacute;dicas, que lo fundamenten. Si no lo hace deja de cumplir con la obligaci&oacute;n (rectius-carga) procesal, neg&aacute;ndose a contribuir al esclarecimiento de los hechos y a la recta aplicaci&oacute;n del derecho, y debe ser considerado rebelde y sancionarse esa rebeld&iacute;a con la deserci&oacute;n del recurso. ("Tratado de los Recursos", Buenos Aires, Ediar, 1.975, p&aacute;g. 288). </p>
<p>En definitiva, la expresi&oacute;n de agravios debe constituir una exposici&oacute;n jur&iacute;dica completa y autosuficiente que contenga el an&aacute;lisis razonado y cr&iacute;tico de la resoluci&oacute;n impugnada, caso contrario con sujeci&oacute;n al art. 137 del C.P.C., debe declararse desierto el recurso de apelaci&oacute;n; el apelante, en el caso tra&iacute;do a resoluci&oacute;n, no ha logado poner de manifiesto, mostrar, lo m&aacute;s objetiva, clara y sencillamente posible los agravios, es decir el da&ntilde;o injusto que la sentencia le ocasiona, sin que pueda remitirse, simplemente, a piezas anteriores a la sentencia, como los alegatos, por m&aacute;s que se halla demostrado o cre&iacute;do demostrar la justicia de su causa. (HADID, Husain, Comentario a los arts. 133 y sgtes., en GIANELLA, Horacio (Coordinador), "C&oacute;digo Procesal Civil de la Provincia de Mendoza", Buenos Aires, La Ley, 2.009, Tomo I, p&aacute;g. 1.024 y sgtes.). </p>
<p>Meritando el planteo de los apelantes, se observa la ausencia de los extremos exigidos por el art.137 del C.P.C., de efectuar una cr&iacute;tica concreta y razonada de las partes del fallo recurrido que ser&iacute;an a su entender equivocadas. Los apelantes se limitan a abroquelarse en la postura que no existe relaci&oacute;n causal entre el hecho da&ntilde;oso y la p&eacute;rdida temporal de la movilidad de las piernas, bas&aacute;ndose en que la menor despu&eacute;s de la ca&iacute;da continu&oacute; con sus actividades escolares, sin embargo no se hacen cargo por qu&eacute; raz&oacute;n consintieron la conclusi&oacute;n del perito m&eacute;dico qui&eacute;n atribuy&oacute; la inmovilidad al infortunio ni por qu&eacute; no le preguntaron al galeno si dicha secuela temporal debi&oacute; manifestarse en forma inmediata a la ca&iacute;da de las paralelas o pod&iacute;a hacerlo en forma retardada. </p>
<p>Por otra parte y en lo concerniente a que la causa de la impotencia funcional temporaria de los miembros inferiores, ser&iacute;a una ca&iacute;da de la menor en las escaleras de su casa el d&iacute;a anterior, es decir el 28 de agosto, debe precisarse que &eacute;ste argumento no fue opuesto en primera Instancia, est&aacute;ndole vedado a los recurrentes introducir en la Azada una defensa que no hubiere sido deducida al contestar la demanda, dado que ello significar&iacute;a la introducci&oacute;n de una cuesti&oacute;n novedosa, lo que conllevar&iacute;a la violaci&oacute;n del principio de preclusi&oacute;n y consiguiente conculcaci&oacute;n del derecho de defensa de la parte apelante. </p>
<p>La apelaci&oacute;n si bien devuelve al Tribunal superior la plenitud de la jurisdicci&oacute;n y &eacute;ste se encuentra frente a la reclamaci&oacute;n en la misma posici&oacute;n que el inferior (LOUTAYF RANEA, Roberto G. "El recurso ordinario de apelaci&oacute;n en el proceso civil" 1.2da. edici&oacute;n actualizada y ampliada. Ed. ASTREA; p&aacute;g. 84/86; GIANELLA, Horacio G. "C&oacute;digo Procesal Civil de la Provincia de Mendoza". T. I LA LEY, p&aacute;g. 1006), ello no habilita, que la cuesti&oacute;n que no fuera propuesta al Juez, pueda ser materia de apelaci&oacute;n, toda vez que &eacute;sta presupone la previa consideraci&oacute;n por el magistrado de los hechos sometidos a su decisi&oacute;n.(Confr. Quinta C&aacute;mara Civil, "Villagra, Susana c/Videla Mart&iacute;nez, Alida s/Sumaria", Fecha. 06/10/1999. Lexis Nexis 33/3440 y "Sticca de Correa, Celina y ots. c/Liderar Comp. General de Seguros S.A.". Fecha 10/12/2008. LLGran Cuyo 2009 (marzo), 192; Tercera C&aacute;mara Civil, "Direcci&oacute;n General de Escuelas c/Far&iacute;as, Catalina E.", Fecha 12/02/2008, Lexis Nexis, N&ordm; 70048171). </p>
<p>Por lo tanto, este Tribunal ad-quem s&oacute;lo puede emitir pronunciamiento v&aacute;lido con respecto a las cuestiones involucradas en la pretensi&oacute;n de la actora y en las oposiciones de los demandados. trabada la litis, no pueden las partes modificarla y a sus l&iacute;mites debe ce&ntilde;irse el pronunciamiento judicial. El alcance de las palabras o conceptos empleados al trabarse el litigio, no puede rectificarse o aclararse al alegar o expresar agravios. (Fallo del 26-08-1996, Expte. 22294- Castro Zaragosa Susana c/Hugo F. Bizzotto Scatalar y Ots. p/Da&ntilde;os y Perjuicios - Libro de Sentencias: 139 Pag. 112, Otras Ref.: LS 109:240; LS 121:240; LS 121:257; LA 132:228; LA 140:248; LS139:112; LA 180:185; LA 180:233). </p>
<p>Va de suyo que no conformando los hechos controvertidos, la defensa aqu&iacute; opuesta, -ca&iacute;da en la escalera de la casa- &eacute;sta no puede ser materia de pronunciamiento en esta Instancia,. </p>
<p>Sin perjuicio de ello, y a mayor abundamiento, no puede dejar de mencionarse, que aquella tampoco se halla debidamente probada, resultando insuficiente al efecto lo consignado en el acta de fs. 88 esto es "que a trav&eacute;s de dichos efectuados por alumnos y madres vecinas a G.se remarc&oacute; que la ni&ntilde;a se hab&iacute;a ca&iacute;do de una escalera en su casa el 28 de agosto", en primer lugar porque no se individualiza qui&eacute;nes aseveraron tal hecho, y en segundo lugar, porque tales personas debieron ser ofrecidos como testigos, y declarar en esta sede respetando el tr&aacute;mite legal y el derecho de las partes de controlar y preguntar a los deponentes. </p>
<p>Menos a&uacute;n se ha acreditado que a ra&iacute;z de la supuesta ca&iacute;da en las escaleras la ni&ntilde;a padeciera lesiones de consideraci&oacute;n, extremo que adem&aacute;s no surgir del acta aludida, aparece incompatible con el hecho que aquella al d&iacute;a siguiente -29/8- concurri&oacute; al colegio y desarroll&oacute; las actividades propias de la clase de gimnasia sin inconvenientes. </p>
<p>Pues bien, lo cierto es que el antecedente anterior al trastorno motor deficitario en los miembros inferiores que presentare la actora, fue la ca&iacute;da desde las barras paralelas, siendo la lesi&oacute;n que &eacute;sta le produjo -contusi&oacute;n rad&iacute;culo-medular- perfectamente compatible con la mec&aacute;nica del evento da&ntilde;oso, lo que permite inferir la relaci&oacute;n causal a partir de las caracter&iacute;sticas del hecho fuente, lo que conlleva el rechazo del agravio. </p>
<p>2).- Se quejan los recurrentes que se hubiere rechazado la eximente de responsabilidad "caso fortuito" cuando seg&uacute;n la DGE estamos en presencia de un hecho previsible pero inevitable y seg&uacute;n Fiscal&iacute;a de Estado la ca&iacute;da fue imprevisible e inevitable. a).- Cabe rememorar que el art. 1117 C&oacute;d. Civil derogado -al igual que lo hace el art. 1.767.del CCyCN-, contemplaba la responsabilidad objetiva del titular del establecimiento, admiti&eacute;ndose s&oacute;lo como eximente la prueba del caso fortuito o de la fuerza mayor. </p>
<p>En lo referente al "caso fortuito" o "fuerza mayor", para que se configure como eximente de responsabilidad civil prevista en el art. 1117 del C&oacute;digo Civil, deben darse las siguientes condiciones en el evento: 1) Debe ser sobreviniente, 2) ajeno al deudor, 3) actual, 4) imprevisible, 5) inevitable, irresistible o insuperable, 6) imposible, 7) inimputable y 8) extraordinario.En especial el hecho debe ser "ajeno al deudor", porque si es interno no resulta liberatorio, siendo la externalidad una condici&oacute;n sine qua non para eximir de responsabilidad civil, sino se tratar&iacute;a del riesgo propio de la actividad que se desarrolla. En cuanto a la prueba de la eximente, est&aacute; a cargo de quien pretende la liberaci&oacute;n por tal caus a. Ante la duda de si el infortunio fue provocado por el caso fortuito o no, el Juez deber&aacute; inclinarse a favor del actor, ya que las eximentes de responsabilidad civil son de interpretaci&oacute;n restrictiva. (SAGARNA, Fernando Alfredo, "Responsabilidad civil del establecimiento educativo para alumnos con capacidades distintas. La eximente "caso fortuito", La Ley 23/08/2010, 8). </p>
<p>La expresi&oacute;n caso fortuito contenida en el art. 1117 del C&oacute;digo Civil -redacci&oacute;n impresa por la ley 24.830 (Adla, LVII-C, 2899)- como &uacute;nica eximente, debe ser entendida en sentido amplio, comprensiva de todo hecho que se presente como imprevisible e inevitable, caracteres que puede, excepcionalmente, tener la conducta de la propia v&iacute;ctima cuando el menor tiene m&aacute;s de diez a&ntilde;os. Para la determinaci&oacute;n de tales recaudos debe atenderse a las circunstancias del caso, y especialmente a la edad del menor.(Suprema Corte de Justicia de la Provincia de Mendoza, sala I, 20/02/2003, "Mattus, Jorge C. c. Direcci&oacute;n General de Escuelas de la Provincia de Mendoza", LLGran Cuyo, 2003-371;KEMELMAJER DE CARLUCCI, "La responsabilidad civil de los establecimientos educativos en Argentina despu&eacute;s de la reforma de 1997", LA LEY 1998&not;B, 1047 -Responsabilidad Civil Doctrinas Esenciales Tomo IV, 113). </p>
<p>La jurisprudencia descarta considerar como caso fortuito a varios infortunios que suceden en los colegios con frecuencia por ser los riesgos propios de la actividad educativa: ca&iacute;das de alumnos al correr, juegos bruscos en los patios de colegios, juegos que se desarrollan en las aulas aun estando en recreo, las heridas producidas por los alumnos al arrojarse objetos contundentes (tizas, borradores, materiales met&aacute;licos, l&aacute;pices, etc.), los acaecidos durante las clases de educaci&oacute;n f&iacute;sica, entre muchos.(SAGARNA, Fernando Alfredo, "Responsabilidad civil del establecimiento educativo para alumnos con capacidades distintas. La eximente "caso fortuito"", LA LEY 2010 - E, 15). </p>
<p>Ergo, la prueba de la asunci&oacute;n de todas las diligencias debida o su falta de culpa es insuficiente para liberar al centro educativo. (KEMELMAJER DE CARLUCCI, "La responsabilidad civil de los establecimientos educativos en Argentina despu&eacute;s de la reforma de 1997", LA LEY 1998-B, 1047-Responsabilidad Civil Doctrinas Esenciales Tomo IV, 113). Lo que corresponde es que demuestre la ruptura del nexo de causalidad adecuado entre el riesgo y el da&ntilde;o, conforme las eximentes ampliamente conocidas por nuestra doctrina y jurisprudencia. (TANZI, Silvia Y.-HUMPHREYS, Ethel, "La obligaci&oacute;n de responder de quienes tienen a su cargo el deber de velar por la integridad de los menores en establecimientos educativos", DJ 16/03/2011, 9; RUGNA, Agust&iacute;n, "Responsabilidad civil del establecimiento educativo", LLGran Cuyo 2010 (diciembre), 1143; DIEGUES, Jorge Alberto, "Responsabilidad de los establecimientos educativos", LA LEY 18/10/2010, 11). b).- Rese&ntilde;ado el encuadre legal, se adelanta la opini&oacute;n contraria a la cr&iacute;tica, ello en raz&oacute;n que la conducta asumida por la accionante, menor de edad (8 a&ntilde;os) al momento del accidente, no reviste el car&aacute;cter de imprevisible, inevitable y ajeno a la autoridad educativa, en tanto el mismo se produjo en la clase de Educaci&oacute;n F&iacute;sica, al resbalar sus manos de las barras paralelas, atento que este hecho no s&oacute;lo fue previsible, -el propio profesor a cargo de la clase admiti&oacute; que en ocasiones anteriores ya hab&iacute;an ocurrido ca&iacute;das- sino que adem&aacute;s evitable si se hubieren adoptado mayores medidas de seguridad, no bastando para eximirse de responsabilidad probar que tomaron las medidas reglamentarias. </p>
<p>En tal sentido, este Cuerpo ya se ha expedido, afirmando que "los accidentes sufridos por los alumnos en las clases de educaci&oacute;n f&iacute;sica no pueden ser considerados eximentes de responsabilidad, pues a&uacute;n cuando se entienda que es inevitable, no puede sostenerse, en modo alguno, que sea extraordinario o imprevisible" (Autos No.53.157 - "Quiroga, Ignacio Mart&iacute;n c/Direcci&oacute;n General de Escuelas de la Prov. de Mza. p/Da&ntilde;os y Perjuicios". Fecha 06/02/2019 - LS 313:225) al igual que la C&aacute;mara primera, qui&eacute;n resolvi&oacute; que "La Direcci&oacute;n General de Escuelas de Mendoza debe ser considerada responsable por los da&ntilde;os padecidos por un menor durante la pr&aacute;ctica indicada por la profesora de educaci&oacute;n f&iacute;sica conforme los t&eacute;rminos del art. 1117 del C&oacute;digo Civil que impone un factor de atribuci&oacute;n objetivo, en tanto result&oacute; insuficiente la prueba que intent&oacute; liberar al centro educativo por caso fortuito como hecho inevitable de la conducta de la propia v&iacute;ctima.(C&aacute;mara 1a de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributaria de Mendoza, 25/06/2009, "Pav&oacute;n, Juan Mario y Nizza, Mirta Susana ambos p/su hijo menor P., J. J. c. D.G.E. y ots.", LLGran Cuyo, 2009-876 - RCyS, 2010-IV, 223.) Asimismo, la Suprema Corte de la Provincia ha entendido que "Corresponde hacer lugar a la demanda de da&ntilde;os y perjuicios promovida por el representante de un menor contra la Direcci&oacute;n General de Escuelas de la Provincia de Mendoza, en atenci&oacute;n a las lesiones sufridas mientras realizaba actividades deportivas en su establecimiento educativo, toda vez que la demandada no ha invocado ni probado que el menor actuase de modo tal que, por la irrazonabilidad de la conducta, &eacute;sta se presentase como inevitable para el establecimiento, encuadr&aacute;ndose los hechos en un caso de responsabilidad objetiva.(Suprema Corte de Justicia de la Provincia de Mendoza, sala I, 22/03/2005, "T., M. S. por su hijo menor c. Direcci&oacute;n General de Escuelas Provincia de Mendoza", La Ley Online.). </p>
<p>Por &uacute;ltimo, en materia de responsabilidad objetiva no hay interpretaci&oacute;n extensiva de sus eximentes.Se debe ser riguroso en la exigencia de los requisitos que deben concurrir para que un hecho exima de responsabilidad, m&aacute;s cuando &eacute;sta ha sido asignada por el legislador en forma objetiva, pues de lo contrario se correr&iacute;a el riesgo de ampliar de tal modo la eximente que se podr&iacute;a terminar no s&oacute;lo desvirtuando la intenci&oacute;n del legislador, sino incumpliendo el mandato legal. (PIZARRO, Ram&oacute;n D., "La responsabilidad del propietario de establecimientos educativos en un acertado fallo", LLC 2010 (mayo), 390; puede verse: Suprema Corte de Justicia de Mendoza, Sala I, expte. N&deg; 105.679, "Torelli, Dar&iacute;o Exequiel En J&deg; 218.538/43.913 Torelli, Dar&iacute;o Exequiel C/D.G.E. de la Prov. de Mendoza P/D. Y P. (Con Excep. Contrato De Alq.) S/ Inc. Cas.", 06/05/2013) . </p>
<p>En conclusi&oacute;n, teniendo en cuenta estas consideraciones, el car&aacute;cter reforzadamente objetivo de la responsabilidad de los establecimientos educativos y la interpretaci&oacute;n restrictiva de las eximentes, como el caso fortuito, y las condiciones en las que se produce el accidente, s&oacute;lo puede coincidirse con la soluci&oacute;n que contiene la decisi&oacute;n de grado en este punto, rechaz&aacute;ndose la cr&iacute;tica. </p>
<p>B).- Indemnizaci&oacute;n consecuencias no patrimoniales. </p>
<p>La D.G.E. se agravia del monto reconocido por este rubro ($50.000) ante la inexistencia de pruebas suficientes o concretas que presupongan un padecimiento, cuando la ni&ntilde;a no estuvo privada de caminar ni de hacer actividad alguna ni present&oacute; incapacidad f&iacute;sica o ps&iacute;quica ostensible, por lo que pretende su disminuci&oacute;n a $20.000. </p>
<p>El da&ntilde;o moral tiende a resarcir el sufrimiento que es connatural a todo episodio traum&aacute;tico y que afecta a todo aquel que atraviese dicha situaci&oacute;n, m&aacute;s all&aacute; de las secuelas de orden ps&iacute;quico que el episodio pueda o no dejar en la v&iacute;ctima, seg&uacute;n su peculiar sensibilidad y sus circunstancias personales". (C&aacute;mara Nacional de Apelaciones en lo Comercial, sala C, 28/04/2006, "Presta, Jorge H. y otro c. Turismo R&iacute;o de la Plata S.A.y otros", La Ley Online). </p>
<p>Con relaci&oacute;n a la prueba, la doctrina es conteste en que el da&ntilde;o moral no requiere una prueba directa de su existencia y extensi&oacute;n y que los jueces gozan de un amplio arbitrio para la determinaci&oacute;n, tomando en cuenta los padecimientos sufridos (JUNYENT BAS, Francisco, "Algunos aspectos dilem&aacute;ticos de la reparaci&oacute;n del da&ntilde;o moral", LLC 2010 (noviembre), 1075-RCyS 2011-I, 3). </p>
<p>Esta C&aacute;mara ha resuelto que "no es menester la prueba concreta del da&ntilde;o moral cuanto existen lesiones corporales." (Fallo del 04/10/1994, Expte. 21.600 "Sardi Marcela del C. y ot. c/Orlando Gregorio Aciar p/Da&ntilde;os y Perjuicios"; LS 131:231); Para el tratamiento de este tema, puede verse de esta C&aacute;mara: fallo del 25/09/1996, Expte. 22.631 "Palma A&iacute;da In&eacute;s y Ot. c/Alfredo D. Rosales y Ot. p/Da&ntilde;os y Perjuicios", LS 139:176; fallo del 18/11/1996, Expte. 22.002 "Sosa de D&iacute;az, Dora c/Agustina E. Wohlfart y Ots. p/Da&ntilde;os y Perjuicios", LS 139:235)". (Este Cuerpo Autos No. 885/31.707, caratulados "Valles, Lidia Vicenta c/Cerutti Rosana y Ots. p/D. y P.". LS 209:028). </p>
<p>Como razonablemente se ha sostenido, cuando existen lesiones corporales "la prueba del da&ntilde;o moral es "in re ipsa", por lo que su existencia no necesita de acreditaci&oacute;n alguna. Empero, dicha existencia debe inferirse naturalmente de las circunstancias del caso." (C&aacute;mara de Apelaciones Civil, Comercial, Laboral y de Paz Letrada de Curuz&uacute; Cuati&aacute;, 1998/06/18, "Omaechevarr&iacute;a, Rub&eacute;n H. c. Avalos, Edgar N. y/u otros", LLLitoral, 1998-2, 385) y que "el da&ntilde;o moral es de dif&iacute;cil cuantificaci&oacute;n econ&oacute;mica, dado que las perturbaciones an&iacute;micas quedan en el fuero &iacute;ntimo del damnificado; sin embargo, la magnitud del hecho y la &iacute;ndole de las lesiones constituyen elementos objetivos que permiten determinar una cantidad indemnizatoria." (C&aacute;mara Nacional de Apelaciones en lo Civil, sala M, 1997/10/15, "Gonz&aacute;lez, Nora M. c.Pinto, &Aacute;lvaro J.", LA LEY, 1997 F, 953). En lo concerniente a la cuantificaci&oacute;n de las consecuencias no patrimoniales, el Art. 1.741 in fine del Nuevo C&oacute;digo Civil y Comercial de la Naci&oacute;n establece que "el monto de la indemnizaci&oacute;n debe fijarse ponderando las satisfacciones sustitutivas y compensatorias que pueden procurar las sumas reconocidas". </p>
<p>En el da&ntilde;o moral, el dinero que se otorga como indemnizaci&oacute;n tiene funci&oacute;n de satisfacci&oacute;n. Que el da&ntilde;o moral tenga esta finalidad, q uiere decir que el dinero que se otorga por haberlo sufrido, debe permitir al da&ntilde;ado la adquisici&oacute;n de sensaciones placenteras tendientes a eliminar o atenuar aquellas dolorosas que el il&iacute;cito le ha causado y que son las que hacen nacer el derecho al cobro (RIVERA-MEDINA." C&oacute;digo Civil y Comercial de la Naci&oacute;n Comentado. To. IV. LA LEY, fs. 1076). </p>
<p>Esta modalidad de reparaci&oacute;n del da&ntilde;o no patrimonial atiende a la idoneidad del dinero para compensar, restaurar, reparar el padecimiento en la esfera no patrimonial mediante cosas, bienes, distracciones, actividades, etc., que le permitan a la v&iacute;ctima obtener satisfacci&oacute;n, goces y distracciones para restablecer el equilibrio en los bienes extrapatrimoniales. (LORENZETTI, Ricardo Lu&iacute;s. "C&oacute;digo Civil y Comercial de la Naci&oacute;n". To. VIII. Ed. Rubinzal-Culzoni Editores, p&aacute;g.503). </p>
<p>Ahora bien, la compulsa de los diversos medios probatorios, a diferencia de lo arg&uuml;ido por la apelante, habilitan tener por probados los padecimientos espirituales e impacto emocional que debi&oacute; sufrir la hoy actora, en el momento del infortunio una ni&ntilde;a de 8 a&ntilde;os, al ver afectada temporalmente la movilidad de sus miembros inferiores, lo que la oblig&oacute; a permanecer internada durante m&aacute;s de 10 d&iacute;as en el Hospital Notti, presentando como secuela paresia del miembro inferior izquierdo (ver historia cl&iacute;nica y pericia m&eacute;dica), lo que sin duda torna justa y equitativa la indemnizaci&oacute;n reconocida, la que permitir&aacute; compensar el da&ntilde;o espiritual a trav&eacute;s de la adquisici&oacute;n de algunos bienes de mercado para una v&iacute;ctima de la edad de la aqu&iacute; accionante, como podr&iacute;a ser un celular, una notebook, etc. </p>
<p>VI.- En consecuencia, corresponde rechazar tanto el recurso de apelaci&oacute;n deducido por la Direcci&oacute;n General de Escuelas como el de Fiscal&iacute;a de Estado, confirm&aacute;ndose en un todo la resoluci&oacute;n recurrida. ASI VOTO. </p>
<p>Sobre la misma y primera cuesti&oacute;n propuesta los Sres. Jueces de C&aacute;mara, Dres. Claudio A. Ferrer y Claudio F. Leiva, dijeron: </p>
<p>Que por lo expuesto precedentemente por el miembro preopinante, adhieren al voto que antecede. </p>
<p>Sobre la segunda cuesti&oacute;n propuesta la Sra. Juez de C&aacute;mara, Dra. Mar&iacute;a Silvina &Aacute;balos, dijo: </p>
<p>Atento como se resuelve la primera cuesti&oacute;n, las costas deben imponerse a las demandadas apelantes vencidas (Arts. 35 y 36 del C.P.C.),. ASI VOTO. </p>
<p>Sobre la misma y segunda cuesti&oacute;n propuesta los Sres. Jueces de C&aacute;mara, Dres. Claudio A. Ferrer y Claudio F. Leiva, dijeron: </p>
<p>Que por las mismas razones adhieren al voto que antecede. </p>
<p>Con lo que se dio por terminado el acuerdo, pas&aacute;ndose a dictar sentencia definitiva, la que a continuaci&oacute;n se inserta. </p>
<p>SENTENCIA: </p>
<p>Mendoza, 4 abril de 2019. </p>
<p>Y VISTOS: </p>
<p>Por las razones expuestas, el Tribunal RESUELVE: </p>
<p>1&deg;) No hacer lugar a los recursos de apelaci&oacute;n incoados a fs. 342 y 345 por el Dr. Hugo O. Guzzo por la demandada Direcci&oacute;n General de Escuelas de la Provincia de Mendoza y por el Dr. Fabi&aacute;n A. Bustos Lagos por Fiscal&iacute;a de Estado, en contra de la sentencia de fs. 326/333, la que se confirma en todas sus partes. </p>
<p>2&deg;) Imponer las costas de Alzada a las demandadas apelantes vencidas (Art. 35 y 36 del CPC). </p>
<p>3&deg;) Regular los honorarios de los profesionales intervinientes en esta v&iacute;a impugnativa de la siguiente forma: </p>
<p>Dres. Norma V. Rodr&iacute;guez, Hugo O. Guzzo y Fabi&aacute;n A. Bustos Lagos en las sumas de PESOS.($.), .($.) y .($.), respectivamente, sin perjuicio de lo dispuesto por la Ley 5394. (Arts. 3, 13, 15 y 31 de la Ley Arancelaria 9131 - B.O. 12/12/18). </p>
<p>C&oacute;piese, reg&iacute;strese, notif&iacute;quese y bajen. msa/dds/6794 </p>
<p>DRA. MARIA SILVINA ABALOS </p>
<p>Camarista </p>
<p>DR. CLAUDIO A. FERRER </p>
<p>Camarista </p>
<p>DR. CLAUDIO F. LEIVA </p>
<p>Camarista </p>
<p>DRA. ANDREA LLANOS </p>
<p>Secretaria de C&aacute;mara</p>
<p>&nbsp;</p>
</div>
		


<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">


// BIEN
var x = document.defaultView; //alert(x);
var w = x.innerWidth; //alert(w);
var h = x.innerHeight; //alert(h);
document.getElementById('fr').style.height = h + "px";

</script>

</body>
</html>
