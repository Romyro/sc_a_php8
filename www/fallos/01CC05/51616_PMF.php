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
<title>P. M. F.</title>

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
	<div class="expediente">P., M. F. VS. ROSALES, WALTER JES&Uacute;S Y OTRO S. DA&Ntilde;OS Y PERJUICIOS</div>
	<div class="fecha">09/08/2018</div>
	<div class="tribunal">QUINTA C&Aacute;MARA EN LO CIVIL DE MENDOZA </div>
		
	<div id="ediOrigen">	
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 6164/18</span></p>	
			<div class="sumarios">
				<h4>Colisi&oacute;n con un peat&oacute;n </h4>
				<p>No resulta justa la sentencia de grado que le atribuye un 40 % de responsabilidad al actor por el accidente de tr&aacute;nsito padecido, toda vez que no se encuentra probado que se obstaculizara la visi&oacute;n de las luces de la camioneta que se encontraba empujando, con la ayuda de otros peatones, y si bien estaba ubicado incorrectamente y entorpec&iacute;a el fluir del tr&aacute;nsito, lo cierto es que el demandado circulaba a velocidad elevada, no tuvo el dominio del veh&iacute;culo y actu&oacute; como embistente. Es as&iacute; que el accidente se produce por la colisi&oacute;n que genera cuando si hubiese circulado a velocidad prudencial y con el dominio del rodado al menos hubiese intentado esquivar o frenar. De otro modo, surge de los propios hechos que el accionado no estaba atento a las circunstancias del tr&aacute;nsito; y la valoraci&oacute;n de las condiciones clim&aacute;ticas y la falta de luz natural es un factor que debi&oacute; ser tenido en cuenta no s&oacute;lo al momento de considerar el accionar del actor sino del mismo modo respecto a todos los que participaron en el evento. En definitiva, cabe modificar el decisorio apelado y atribuir al actor un 20 % de responsabilidad.</p>
		  </div>
			
			
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->


		
<div id="texto" class="datos">
<p> <br><b>Fallo</b></p>
	<p>En la Ciudad de Mendoza, a 9 d&iacute;as del mes de agosto de 2018 se re&uacute;nen en la Sala de Acuerdos de la Excma. Quinta C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas, Paz y Tributario, los Sres. Jueces Dras. Beatriz Moureu, Mar&iacute;a Luz Coussirat y Cecilia Landaburu en los autos N&deg; 164.542/51.616 caratulada "P. M. F. C/ ROSALES WALTER JESUS Y OTS P DYP (ACCIDENTE DE TRANSITO)", a fin de resolver el recurso de apelaci&oacute;n interpuesto por el actor a fs. 754 y por el Dr. Abarz&uacute;a por sus honorarios a fs. 728.</p>
<p>Llegados los autos al Tribunal expresa agravios el apelante a fs. 805/816, a fs. 819 contesta la citada en garant&iacute;a y a fs. 824 el representante de la demandada, notificados por profesionales conforme el art. 40 del C.P.C., queda la causa en estado de dictar sentencia.</p>
<p>Practicado sorteo qued&oacute; establecido el siguiente orden de estudio: Dres. Beatriz Moureu, Mar&iacute;a Luz Coussirat y Cecilia Landaburu.</p>
<p>En cumplimiento de lo dispuesto por los Art&iacute;culos 160 de la Constituci&oacute;n Provincial y 141 del C.P.C. se plantearon las siguientes cuestiones:</p>
<p>PRIMERA CUESTI&Oacute;N: Es justa la sentencia apelada?</p>
<p>SEGUNDA CUESTI&Oacute;N: Costas</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N LA DRA. BEATRIZ MOUREU DIJO:</p>
<p>I- La sentencia recurrida fue dictada respecto de tres causas acumuladas seguidas por quienes fueran embestidos por el demandado. Hizo lugar parcialmente a las pretensiones propuestas por los actores, siendo que, el presente recurso ha sido interpuesto s&oacute;lo por el se&ntilde;or P..</p>
<p>El se&ntilde;or Juez tuvo por acreditado que el d&iacute;a 24 de abril de 2005 una camioneta Ford dominio VIL-974 se desplazaba por calle Mitre hacia el norte, siendo empujada por transe&uacute;ntes circunstanciales- entre ellos el actor- , luego de haberse detenido por causas ignoradas. Repentinamente fue embestida desde atr&aacute;s por el Fiat Spazio que circulaba en el mismo sentido de marcha al mando del Sr. Rosales.</p>
<p>Destaca que las condiciones clim&aacute;ticas eran adversas al momento del accidente toda vez que a esa hora - 6:30 hs.- el d&iacute;a se encontraba nublado y lluvioso. Al respecto se refiri&oacute; a los dichos del perito ingeniero quien consider&oacute; que la visibilidad era regular (fs. 258 vta. pto. b autos N&deg; 7380) y el accidente se produjo de noche.</p>
<p>Tambi&eacute;n valor&oacute; que no se detectaron indicios en el lugar que pudieran acreditar que el demandado haya frenado o efectuado alguna maniobra evasiva. En cuanto a las condiciones de la camioneta dijo que, seg&uacute;n las pruebas del expediente, en especial el informe pericial y el policial, se habr&iacute;a verificado que los sistemas de seguridad funcionaban a&uacute;n cuando no pod&iacute;a arrancar. Adem&aacute;s habr&iacute;a sido encontrada con las balizas encendidas y con el sistema de iluminaci&oacute;n reglamentario.</p>
<p>Al momento de analizar el lugar donde se encontraban las personas que empujaban la camioneta dice que, pudieron haber obstruido las luces de posici&oacute;n trasera de la camioneta. De todos modos aclar&oacute; que no se acercaron elementos que permitieran establecer cu&aacute;l era la posici&oacute;n de quienes estaban detr&aacute;s de la misma al momento de la colisi&oacute;n.</p>
<p>Respecto al lugar donde se produjo el hecho tuvo en cuenta que, si bien el informe elaborado por un ingeniero acompa&ntilde;ado por el actor, se&ntilde;al&oacute; que no se pod&iacute;a establecer con precisi&oacute;n, seg&uacute;n los indicios detectados por el personal policial interviniente en el lugar de los hechos, y por la posici&oacute;n final de los rodados, el impacto se habr&iacute;a producido sobre la banda de circulaci&oacute;n este en sentido de marcha al sur.</p>
<p>Es as&iacute; que tomando en cuenta el lugar donde quedaron los restos v&iacute;treos esparcidos, y la posici&oacute;n final del Fiat que impacta desde atr&aacute;s, ello seg&uacute;n el croquis policial de criminal&iacute;stica, la camioneta se encontraba sobre el centro de la banda este de calle Mitre, a unos tres metros del cord&oacute;n.</p>
<p>Continu&oacute; diciendo que al momento de estimar la velocidad del veh&iacute;culo embistente seg&uacute;n el informe presentado por el actor alcanz&oacute; 64 km/h, un perito le asign&oacute; una velocidad de 42,78 km/h, es decir casi un 50 % menos y polic&iacute;a cient&iacute;fica 50 km/h.</p>
<p>En definitiva consider&oacute; procedente de la responsabilidad de los demandados en su calidad de titular registral y conductor. No obstante ello, tambi&eacute;n ponder&oacute; que si bien el demandado colision&oacute; a la camioneta y con ello a las personas que estaban atr&aacute;s, &eacute;stos asumieron un riesgo al empujarla.</p>
<p>Tuvo en especial consideraci&oacute;n el porte de la camioneta, el hecho de que no la corrieron hacia la banquina, las circunstancias meteorol&oacute;gicas que acentuaron el riesgo a lo que sum&oacute; la posibilidad de que las tres personas que empujaban el veh&iacute;culo, pudieron inclusive haber obstaculizado las se&ntilde;ales lum&iacute;nicas de la camioneta, tal como destacan los peritos por lo que atribuy&oacute; un 60 % de responsabilidad al demandado.</p>
<p>Dijo que seg&uacute;n informe del perito ingeniero y los manuales de manejo defensivo y/o los de educaci&oacute;n vial, frente a un desperfecto mec&aacute;nico que no permita avanzar al rodado por s&iacute; mismo corresponde, en primer lugar, tratar de moverlo hacia la banquina derecha para sacarlo de la v&iacute;a de circulaci&oacute;n, encender las luces de baliza (ambas luces amarillas de giro delanteras y traseras intermitentemente), y posteriormente colocar unos metros antes del rodado, tanto en su parte trasera como sobre la banda delantera, las balizas fluorescentes reglamentarias (tri&aacute;ngulos rojos) quedando prohibido empujarlo manualmente.</p>
<p>Seguidamente pas&oacute; a analizar los da&ntilde;os reclamados. En base a los antecedentes de la causa fij&oacute; un monto de $ 120.000 por incapacidad, $ 80.000 por da&ntilde;o moral; $ 15.000 en concepto de gastos farmac&eacute;uticos y $ 30.000 para cubrir el costo de una obra social particular.</p>
<p>Para as&iacute; decidir valoro los informes periciales que estimaron entre un 60 y 70 % de incapacidad y cuantifico prudencialmente la suma establecida.</p>
<p>Tambi&eacute;n se refiri&oacute; al informe presentado por el perito psic&oacute;logo quien dijo que el Sr. P. se encuentra considerablemente incapacitado en el &aacute;mbito laboral lo cual le genera profundos sentimientos de desesperanza y angustia, manifestando una sensaci&oacute;n de futuro desolador respecto a esta &aacute;rea de su vida. Con respecto al &aacute;rea emocional y familiar, se separ&oacute; de su mujer y vivir&iacute;a en casa de sus padres con sus dos hijos mayores. En tanto la perito psiquiatra estableci&oacute; que el actor presenta "trastorno de estr&eacute;s postraum&aacute;tico" con un una incapacidad ps&iacute;quica del 35 %.</p>
<p>II- En oportunidad de expresar agravios el apelante cuestiona se le haya atribuido responsabilidad en forma parcial. Al respecto destaca que qui&eacute;n debi&oacute; conducirse con mayor cuidado es el rodado que los embisti&oacute; y por tanto debe ser condenado por el total. Dice que -seg&uacute;n el informe pericial- las luminarias funcionaban en condiciones, actu&oacute; como embistente y circulaba a velocidad mayor a la precaucional en zona urbana con condiciones clim&aacute;ticas que exig&iacute;an agudizar su atenci&oacute;n y prudencia en el manejo.</p>
<p>Critica se haya equiparado el accionar de las v&iacute;ctimas con la conducta que tuvo el conductor, quien en definitiva produjo el accidente al mando de una cosa riesgosa en tanto la parte accionante estaba colaborando con un veh&iacute;culo detenido.</p>
<p>A continuaci&oacute;n critica las sumas fijadas en concepto de incapacidad, reclama se apliquen las disposiciones del art. 1746 y cc del CCYCN y en funci&oacute;n del mismo se recurra al resultado que arrojan f&oacute;rmulas matem&aacute;ticas. En base a este m&eacute;todo pretende que, teniendo en cuenta la edad del actor - 30 a&ntilde;os al momento del hecho-, un 70 % de incapacidad y un salario m&iacute;nimo de $ 8.000 la f&oacute;rmula Vuotto alcanza una suma de $ 1.79.220 y con iguales referencias, la f&oacute;rmula Mendez alcanza una suma de $ 3.084.716.</p>
<p>III- Corrido traslado tanto la citada en garant&iacute;a (fs. 819), como la demandada (fs. 824) piden se declare desierto el recurso, o en su caso, se lo rechace.</p>
<p>IV- Que en primer lugar dir&eacute;, que si bien el escrito de expresi&oacute;n de agravios efect&uacute;a numerosas consideraciones f&aacute;cticas y jurisprudenciales, es por dem&aacute;s escueto al momento de analizar desde el punto de vista jur&iacute;dico la sentencia recurrida. No obstante ello considero que la presentaci&oacute;n re&uacute;ne recaudos suficientes para no declarar desierto el recurso, lo cual tambi&eacute;n surge del resultado que propongo (art. 137 del C.P.C.).</p>
<p>Que habi&eacute;ndose cuestionado la responsabilidad que cabe a los part&iacute;cipes del hecho da&ntilde;oso corresponde tratar este tema en primer t&eacute;rmino.</p>
<p>Desde el punto de vista normativo, he dicho antes de ahora que, en materia de derecho de da&ntilde;os, lo atinente a los presupuestos de configuraci&oacute;n de la responsabilidad, aquellos que dan lugar a la reparaci&oacute;n se rigen por la ley vigente al momento de la constituci&oacute;n de la relaci&oacute;n jur&iacute;dica generadora de aquella. En la situaci&oacute;n bajo examen, &eacute;sta es la que reg&iacute;a a la fecha de acaecimiento del accidente.</p>
<p>Por su parte, lo relativo a las consecuencias jur&iacute;dicas no agotadas o no operadas de la relaci&oacute;n constituida bajo la ley anterior, en otras palabras la determinaci&oacute;n de la indemnizaci&oacute;n queda alcanzada por el C&oacute;digo Civil y Comercial de conformidad con la norma de derecho transitorio (art. 7 CcyC).</p>
<p>Al respecto, la Dra. Kemmelmajer de Carlucci (integrante de la Comisi&oacute;n redactora del proyecto que termin&oacute; sancion&aacute;ndose como nuevo ordenamiento) ha dicho que "si la C&aacute;mara revisa una sentencia relativa a un accidente de tr&aacute;nsito, aplica la ley vigente al momento de ese accidente; en agosto de 2015 la revisar&aacute; conforme el art&iacute;culo 1113 del C&oacute;d. Civil, no porque as&iacute; resolvi&oacute; el juez de primera instancia, sino porque la ley que corresponde aplicar es la vigente al momento que la relaci&oacute;n jur&iacute;dica naci&oacute; " (Kemmelmajer de Carlucci, A&iacute;da, El art&iacute;culo 7 del C&oacute;digo Civil y Comercial y los expedientes en tr&aacute;mite en los que no existe sentencia firme, LL 2015-B, 1146).</p>
<p>En su conocida obra y con cita de Roubier, ha expresado que la responsabilidad civil se rige por la ley vigente al momento del hecho antijur&iacute;dico da&ntilde;oso (KEMELMAJER DE CARLUCCI, A&iacute;da, La aplicaci&oacute;n del C&oacute;digo Civil y Comercial a las relaciones y situaciones jur&iacute;dicas existentes, Rubinzal Culzoni Editores, ps. 100/101) tema que tratan de modo similar tanto el C&oacute;digo Civil en su art&iacute;culo 3 como el C&oacute;digo Civil y Comercial ( art. 7).</p>
<p>As&iacute; lo ha decidido recientemente el Superior Tribunal de la Provincia al decir "lo que ata&ntilde;e a las cuestiones vinculadas con la relaci&oacute;n causal y el deber de responder, el an&aacute;lisis deber&aacute; hacerse conforme las normas contenidas en la legislaci&oacute;n anterior a la entrada en vigencia del C&oacute;digo Civil y Comercial de la Naci&oacute;n, por ser la vigente al momento del hecho antijur&iacute;dico da&ntilde;oso. En este punto, se ha destacado que "La mayor&iacute;a de la doctrina y de la jurisprudencia entiende que los hechos da&ntilde;osos acaecidos antes del 1&deg; de agosto de 2015 se rigen por el C&oacute;digo Civil. Esta regla rige los siguientes aspectos: (i) todos los presupuestos de la responsabilidad civil como relaci&oacute;n creditoria: la antijuridicidad; los factores de atribuci&oacute;n; la relaci&oacute;n causal y el da&ntilde;o; (ii) la legitimaci&oacute;n para reclamar; (iii) la p&eacute;rdida de chances como da&ntilde;o resarcible, a&uacute;n si se trata de da&ntilde;os causados en las relaciones de consumo" ("La aplicaci&oacute;n del C&oacute;digo Civil y Comercial a las relaciones y situaciones jur&iacute;dicas existentes" - Segunda Parte - A&iacute;da Kemelmajer de Carlucci - Ed. Rubinzal Culzoni - 1&deg; edici&oacute;n - Santa Fe - 2016 - P&aacute;gina: 232).</p>
<p>En lo concerniente a la cuantificaci&oacute;n de los da&ntilde;os e intereses, en cambio, resulta aplicable la nueva normativa desde su vigencia (Kemelmajer de Carlucci, A., "La aplicaci&oacute;n del C&oacute;digo Civil y Comercial a las relaciones y situaciones jur&iacute;dicas existentes", Rubinzal-Culzoni, Santa Fe, 2.015, p. 100 y 158) ( SCJM 14-02-2018 in re n&deg; 13-00614091-7/1 caratulada: "KHETRADU ROLANDO ARIEL EN J&deg; 115.835/13-00614091-7 KHETRADU, ROLANDO ARIEL C/ NARANJO LUCERO, FABI&Aacute;N ANTONIO Y OTS. P D. Y P. (ACCIDENTE DE TR&Aacute;NSITO) S/ INC.").</p>
<p>En este orden de ideas el C&oacute;digo Civil responsabiliza a una persona salvo que &eacute;sta pruebe la intervenci&oacute;n de una causa ajena, necesariamente se invierte el "onus probandi", lo que no quiere decir que el damnificado est&eacute; liberado de toda prueba en el aspecto causal: "lo que sucede es que, a diferencia de otros casos, esta prueba no tiene que ser acabada y perfecta, sino con aptitud para reputar prima facie existente la relaci&oacute;n causal, con lo cual se desplaza al demandado la carga probatoria adversa... Es suficiente en cambio, que demuestre un nexo de causalidad "aparente": la intervenci&oacute;n activa de la cosa riesgosa o viciosa en el suceso da&ntilde;oso, a partir de lo cual se traslada al due&ntilde;o o guardi&aacute;n demandado la carga de probar que, en realidad el perjuicio proviene de un factor distinto y ajeno al riesgo o vicio. (ZAVALA de GONZALEZ, Matilde. "Resarcimiento de da&ntilde;os. El proceso de da&ntilde;os 3", Hammurabi, Bs. AS., 1993, p&aacute;g. 210 y sgtes.).</p>
<p>Es decir, por aplicaci&oacute;n del art. 1113 segundo p&aacute;rrafo segunda parte del C&oacute;digo Civil, el due&ntilde;o o guardia de una cosa que intervino activamente en un evento da&ntilde;oso, se presume responsable pudi&eacute;ndose liberar total o parcialmente de responsabilidad acreditando que no existi&oacute; vinculo causal entre la participaci&oacute;n que le cupo a la cosa y el resultado. Dichas eximentes tienden a desacreditar la vinculaci&oacute;n causal existente entre el hecho da&ntilde;oso y la intervenci&oacute;n activa de la cosa, ya sea por el hecho de la v&iacute;ctima, el de un tercero ajeno o ante caso fortuito o fuerza mayor - cuya prueba est&aacute; a cargo de la parte accionada-.( art. 179 del C.P.C.).</p>
<p>Estas constituyen aquellas circunstancias que desde la perspectiva del derecho de fondo inciden sobre los presupuestos de la responsabilidad pudiendo derivar en el rechazo total o parcial de la pretensi&oacute;n de indemnizaci&oacute;n. En &eacute;ste aspecto la jurisprudencia en general es coincidente respecto a la necesidad de analizar las eximentes de responsabilidad con criterio estricto pudi&eacute;ndose llegar a la liberaci&oacute;n total cuando se acredite que la v&iacute;ctima ha sido causa de su da&ntilde;o, en tanto que ser&aacute; parcial cuando exista causalidad concurrente (SCJM 18-04-97 in re Calder&oacute;n Ricardo c Calder&oacute;n Villarreal DyP).</p>
<p>La prueba de las circunstancias que eximen de responsabilidad al due&ntilde;o o guardi&aacute;n de la cosa generadora de riesgo debe ser plena y concluyente. Es necesario que quede demostrado con idoneidad, sin que de ello quede duda alguna, que el obrar de la v&iacute;ctima o de un tercero ha interrumpido la relaci&oacute;n causal entre la actuaci&oacute;n de la cosa y el da&ntilde;o que &eacute;sta produjo ( C2&deg;CCom de La Plata Sala II 16-12-2004 citado en RDD 2006 Ed Rubinzal Culzoni pag 311).</p>
<p>Toda eximente de responsabilidad debe ser meritada con criterio restrictivo, por la finalidad social de la norma (CCCom de Quilmes Sala II 24-2-2003 Carrera Ester Deolinda C Meric Jorge Alejandro DYP JUBA B 2951174).</p>
<p>En el caso llegado a resolver la eximente de responsabilidad alegada radica en el hecho de los demandados consistente en haberse situado atr&aacute;s de un veh&iacute;culo en la v&iacute;a p&uacute;blica o empujado el mismo sin ajustarse hacia la derecha de la calzada en las condiciones de visibilidad y tiempo expuestas. En tal sentido el actor apelante cuestiona el resultado indicando que el demandado actu&oacute; como embistente, circulaba a velocidad elevada y las condiciones de tiempo eran desfavorables alegando que fue &eacute;ste qui&eacute;n debi&oacute; transitar con mayor precauci&oacute;n.</p>
<p>Que luego de analizar la prueba rendida y la normativa aplicable considero que la sentencia ha valorado con mayor rigurosidad el accionar del actor que el del demandado apart&aacute;ndose del criterio jurisprudencial mayoritario antes expuesto. Ello as&iacute;, adelanto que propondr&eacute; una modificaci&oacute;n de los porcentajes establecidos toda vez que si bien el actor y quienes lo acompa&ntilde;aban no tomaron medidas para advertir su presencia en la v&iacute;a p&uacute;blica con lo cual actuaron como un obst&aacute;culo para el fluir del tr&aacute;nsito en oposici&oacute;n a las recomendaciones de la ley de tr&aacute;nsito, el accionar del demandado contribuy&oacute; en mayor medida a la producci&oacute;n del resultado tal como a continuaci&oacute;n ampl&iacute;o.</p>
<p>En primer lugar, la sentencia supone que quienes empujaron al rodado podr&iacute;an haber obstaculizado la visi&oacute;n de las luces de la camioneta, pero este dato no est&aacute; corroborado.</p>
<p>En segundo lugar surge de los propios hechos que la velocidad a que circulaba el Fiat era mayor a la permitida ( 40km/h) y si bien en este aspecto los informes periciales son divergentes en todos los casos es superior a la legal. Adem&aacute;s, la falta de maniobra evasiva o de frenadas as&iacute; como la magnitud del da&ntilde;o provocado demuestra que la misma fue evidentemente elevada y de hecho el conductor no guard&oacute; el dominio de su veh&iacute;culo.</p>
<p>En efecto, al colisionar a la camioneta la impuls&oacute; haciendo que se desplazara varios metros. Este dato es fundamental ya que el embistente circulaba al mando de un veh&iacute;culo de muy inferior tama&ntilde;o, los veh&iacute;culos tuvieron importantes da&ntilde;os y tambi&eacute;n los actores.</p>
<p>Luego al momento de analizar la participaci&oacute;n del actor y las dos personas que lo acompa&ntilde;aban observo que la sentencia afirma que se encuentra prohibido empujar veh&iacute;culos en la v&iacute;a p&uacute;blica, ello lo extrae de manuales de manejo defensivo o de los dichos de los peritos. Esta si bien es una recomendaci&oacute;n atinada, no se encuentra expresamente establecida de este modo en la legislaci&oacute;n.</p>
<p>En realidad lo que corresponde es analizar si la presunci&oacute;n de responsabilidad que asiste sobre los demandados puede ser eximida en atenci&oacute;n al hecho del actor; es decir en qu&eacute; medida los actores interrumpieron la relaci&oacute;n causal que existe entre la intervenci&oacute;n activa del Fiat y el resultado da&ntilde;oso (art. 1113 segundo p&aacute;rrafo segunda parte del CC).</p>
<p>Tal como adelant&eacute;, tanto el se&ntilde;or P. como otros dos peatones que colaboraron con el veh&iacute;culo detenido habr&iacute;an estado atr&aacute;s del rodado o comenzando a empujarlo. As&iacute; obstaculizaban el fluir del tr&aacute;nsito lo cual configura una causal v&aacute;lida para eximir parcialmente de responsabilidad a la demandada.</p>
<p>Por su parte, la valoraci&oacute;n de las condiciones clim&aacute;ticas y la falta de luz natural es un factor que debi&oacute; ser tenido en cuenta no s&oacute;lo al momento de considerar el accionar de los actores sino del mismo modo respecto a todos los que participaron en el evento.</p>
<p>En virtud de lo expuesto considero que no es justa la sentencia que le atribuye un 40 % de responsabilidad al actor cuando no se encuentra probado que se obstaculizaran la visi&oacute;n de las luces de la camioneta y si bien estaban ubicados incorrectamente, lo cierto es que el demandado circulaba a velocidad elevada, no tuvo el dominio del veh&iacute;culo y actu&oacute; como embistente. Es as&iacute; que el accidente se produce por la colisi&oacute;n que genera cuando, si hubiese circulado a velocidad prudencial y con el dominio del rodado al menos hubiese intentado esquivar o frenar. De otro modo surge de los propios hechos que el conductor del Fiat no estaba atento a las circunstancias del tr&aacute;nsito.</p>
<p>En definitiva dadas las circunstancias indicadas considero que corresponde hacer lugar parcialmente al recurso y modificar la sentencia atribuyendo un 20 % de responsabilidad al actor.</p>
<p>V.- Dicho esto corresponde pasar a tratar las quejas relativas al da&ntilde;o a la persona y su cuantificaci&oacute;n. En tal aspecto y como adelant&eacute;, tengo en cuenta que la sentencia data del a&ntilde;o 2014 y por tanto no reg&iacute;a el C&oacute;digo Civil y Comercial siendo que actualmente corresponde aplicar sus disposiciones por tratarse de consecuencias del hecho no consumidas.</p>
<p>Hoy el art- 1737 prev&eacute; con amplitud el concepto de da&ntilde;o : "Hay da&ntilde;o cuando se lesiona un derecho o un inter&eacute;s no reprobado por el ordenamiento jur&iacute;dico, que tenga por objeto la persona, el patrimonio o un derecho de incidencia colectiva". Lo mismo ocurre con el art&iacute;culo 1738 "Indemnizaci&oacute;n: La indemnizaci&oacute;n comprende la p&eacute;rdida o disminuci&oacute;n del patrimonio de la v&iacute;ctima, el lucro cesante en el beneficio econ&oacute;mico esperado de acuerdo a la probabilidad objetiva de su obtenci&oacute;n y la p&eacute;rdida de chances. Incluye especialmente las consecuencias de la violaci&oacute;n de los derechos personal&iacute;simos de la v&iacute;ctima, de su integridad personal, su salud psicof&iacute;sica, sus afecciones espirituales leg&iacute;timas y las que resultan de la interferencia en su proyecto de vida."</p>
<p>Tomando en cuenta la jurisprudencia mayoritaria establecida con el C&oacute;digo de V&eacute;lez los art&iacute;culos siguientes hablan de los requisitos del da&ntilde;o y la reconocida "reparaci&oacute;n plena" consistente en la restituci&oacute;n de la situaci&oacute;n del damnificado al estado anterior (art. 1740).</p>
<p>Siguiendo con el tema, es importante destacar que el art. 772 CCyC N dispone que "si la deuda consiste en cierto valor, el monto resultante debe referirse al valor real al momento que corresponda tomar en cuenta para la evaluaci&oacute;n de la deuda..." con lo cual, la cuantificaci&oacute;n deber&iacute;a efectuarse, tal como se ven&iacute;a haciendo al momento de dictar sentencia.</p>
<p>Por su parte, el art. 1746 prev&eacute; que la indemnizaci&oacute;n de la incapacidad permanente, f&iacute;sica o ps&iacute;quica, total o parcial, "debe ser evaluada mediante la determinaci&oacute;n de un capital, de modo tal que sus rentas cubran la disminuci&oacute;n de la aptitud del damnificado para realizar actividades productivas o econ&oacute;micamente valorables, y que se agote al t&eacute;rmino del plazo en que razonablemente pudo continuar realizando tales actividades".</p>
<p>Este art&iacute;culo es el que divide aguas ya que si bien introduce la necesidad de recurrir a f&oacute;rmulas matem&aacute;ticas para arribar a esa ecuaci&oacute;n no por ello existe unanimidad respecto de que sea &eacute;sta la &uacute;nica alternativa.</p>
<p>Al respecto este Tribunal considera que seguir este m&eacute;todo configura una pauta a tener en cuenta, lo cual requiere tambi&eacute;n analizar las circunstancias del caso y las pruebas aportadas a fin de procurar el resarcimiento integral del da&ntilde;o.</p>
<p>Respecto a los da&ntilde;os sufridos por el actor ha quedado acreditado que present&oacute; : "fractura expuesta de tibia y peron&eacute; derecho izquierdo, de f&eacute;mur tercio distal derecho, secci&oacute;n popl&iacute;tea venosa y arterial de miembro derecho" . Seg&uacute;n el perito m&eacute;dico traumat&oacute;logo se le amput&oacute; por arriba de la rodilla uno de los miembros, usa pr&ograve;tesis ortop&eacute;dica en muy mal estado general y presenta fractura de tibia y peron&eacute; consolidada.</p>
<p>Adem&aacute;s muestra cicatrices operatorias y de exposici&oacute;n de fractura en cara antero-externa de pierna izquierda, hipotrofia de cu&aacute;driceps izquierdo, limitaci&oacute;n en la flexi&oacute;n de rodilla izquierda en 20&deg;, limitaci&oacute;n de la extensi&oacute;n de rodilla izquierda en 5&deg;, marcha severamente disb&aacute;sica y escoliosis dorso lumbar y basculaci&oacute;n p&eacute;lvica.</p>
<p>El m&eacute;dico asign&oacute; por la "amputaci&oacute;n supracondilea del miembro inferior derecho": 60 % y por la "fractura expuesta de tibia y peron&eacute; izquierdo": 25 % y aplicando el m&eacute;todo de incapacidad restante arrib&oacute; a una incapacidad parcial y permanente del 70 %.</p>
<p>Por su parte, el perito m&eacute;dico laboral atribuy&oacute; una incapacidad total y permanente del 60 % por amputaci&oacute;n de muslo miembro inferior derecho y un 5 % por fractura de tibia y/o peron&eacute; consolidada en eje en miembro inferior.</p>
<p>Tambi&eacute;n corresponde tener en cuenta que ten&iacute;a 30 a&ntilde;os a la fecha del accidente, habr&iacute;a trabajado con su padre en construcci&oacute;n, pintura, serigraf&iacute;a, estampado y repart&iacute;a fiambres. Hoy, dadas las secuelas descriptas, evidentemente sus posibilidades laborales se encuentran muy acotadas.</p>
<p>En tal aspecto el apelante alude al resultado de las f&oacute;rmulas matem&aacute;ticas que seg&uacute;n estos antecedentes y tomando un salario de $ 8.000 arrojan entre $ 1.079.000 y $ 3.084.719. Al respecto dada la gravedad del caso estimo que la suma de $ 1.300.000 es resarcitoria del da&ntilde;o, cifra a la cual corresponde restar el 20 % debido a la atribuci&oacute;n de responsabilidad ya tratada con lo que se llega a un monto de $ 1.040.000 a la fecha de esta resoluci&oacute;n. A este monto hay que agregarle los intereses de la Ley 4087 desde la fecha del hecho hasta la presente y de aqu&iacute; en m&aacute;s las disposiciones de la Ley 9041 hasta su efectivo pago.</p>
<p>Por lo dem&aacute;s, el resto de los rubros no han sido cuestionados por lo que, en su caso corresponder&aacute; ajustarlos al porcentaje que propongo.</p>
<p>VI- HONORARIOS: Que en cuanto al recurso de apelaci&oacute;n interpuesto contra la regulaci&oacute;n de honorarios el apelante no ha expresado las razones por las cuales fueron impugnados. De todos modos, revisando los c&aacute;lculos no observo error en cuanto a los porcentajes as&iacute; como tampoco en lo que se refiere a la base tenida en cuenta a tal fin. Ello as&iacute;, si mi voto es compartido propongo rechazar el recurso (arts. 2,3,14 y cc LA) As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n las Dras. Coussirat y Landaburu adhieren, por las razones dadas, al voto precedente.</p>
<p>SOBRE LA SEGUNDA CUESTION LA DRA. MOUREU DIJO:</p>
<p>Que atento al resultado del recurso corresponde imponer al actor costas por lo que no prospera la pretensi&oacute;n, esto es por un 20 % y a la parte demandada en tanto prospera debi&eacute;ndose adecuar las regulaciones de honorarios efectuadas en la sentencia en crisis. Por su parte no corresponde imponer costas por el recurso de apelaci&oacute;n de honorarios ( arts. 35 , 36 y 40 del C.P.C.). As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n las Dras. Coussirta y Landaburu adhieren, por las razones dadas, al voto precedente.</p>
<p>Por ello,</p>
<p>RESUELVE:</p>
<p>1- Hacer lugar parcialmente al recurso de apelaci&oacute;n interpuesto por el actor a fs. 754 y rechazar el interpuesto por honorarios a fs. 728 en consecuencia la sentencia de fs. 702/709 quedar&aacute; redactada del siguiente modo en lo que se refiere al expediente Nro 164.542: "I.- Hacer lugar parcialmente a la demanda de da&ntilde;os y perjuicios incoada por M. Fabi&aacute;n P. Gonz&aacute;lez y en consecuencia condenar a W&aacute;lter Rosales, Zulema Vergelin y a Liderar Cia. General de Seguros S.A. (in solidum) y a la Cia. de Seguros en los t&eacute;rminos del art. 118 LS y la p&oacute;liza contratada N&deg;2185212, a pagar al actora la suma de $ 1.140.000 ( pesos un mill&oacute;n ciento cuarenta mil) con m&aacute;s los intereses establecidos en la sentencia recurrida respecto de los rubros no apelados y con m&aacute;s la tasa de inter&eacute;s establecida en esta resoluci&oacute;n respecto del da&ntilde;o a la persona. II.-Imponer las costas a los demandados y citada en garant&iacute;a vencidos por la demanda que prospera y al actor por la proporci&oacute;n que se rechaza. III.- Regular los honorarios por la demanda que prospera en el expediente N&deg; 164.542, a los Dres. Rub&eacute;n Fragapane, Luis Leiva, Jos&eacute; Mart&iacute;nez y Sebasti&aacute;n Leiva, Dres. Pablo Teixidor Carlos Abarz&uacute;a y Mar&iacute;a Sagarraga en las sumas de $ respectivamente sin perjuicio de IVA y complementarios seg&uacute;n corresponda ( arts.2, 3, 13 y 31 de Ley 3641/Dec. 1304). IV.- Regular los honorarios por lo que no prospera el expediente N&deg; 164.542, a los Dres. Rub&eacute;n Fragapane, Luis Leiva, Jos&eacute; Mart&iacute;nez y Sebasti&aacute;n Leiva, Dres. Pablo Teixidor Carlos Abarz&uacute;a y Mar&iacute;a Sagarraga en las sumas de $ respectivamente sin perjuicio de IVA y complementarios seg&uacute;n corresponda (arts.2, 3, 13 y 31 de Ley 3641/Dec. 1304). Los incisos V a XI se mantienen por no ser materia del presente."</p>
<p>2- Imponer costas al actor en tanto se rechaza el recurso y a la demandada en tanto prospera.</p>
<p>3- Regular honorarios profesionales a los Dres. Jos&eacute; L. Mart&iacute;nez Varona; Elisa Mendez Azpillaga, Marcelo Vidal; Mar&iacute;a Cristina Sagarraga, Carlos Fabricio Abarz&uacute;a y Pablo Teixidor en las sumas de $ respectivamente por lo que prospera y en las sumas de $ respectivamente por lo que se rechaza, sin perjuicio de IVA y complementarios seg&uacute;n corresponda (arts. 2,3,14 31 y cc LA).</p>
<p>4- Regular honorarios profesionales por el incidente de fs. 790 a los Dres. Mar&iacute;a Cristina Sagarraga, Carlos F. Abarz&uacute;a y Jos&eacute; L. Mart&iacute;nez Varona en las sumas de $ respectivamente sin perjuicio de IVA y complementarios seg&uacute;n corresponda ( arts. 2,3,14,31 y cc LA).</p>
<p>REGISTRESE. NOTIFIQUESE.</p>
<p>DRA. BEATRIZ MOUREU - DRA. MARIA LUZ COUSSIRAT - DRA. CECILIA LANDABURU.
</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
//var ide = '<?php //echo $edi; ?>';
//alert(ide);
/*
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
