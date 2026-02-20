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
<title>B. E. O.</title>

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
	<div class="expediente">B. E. O. EN J&deg; 1006975/52922 B. E. O. c/ R. D. B. y A. Hermanos S.R.L. y B. Seguros </div>
	<div class="fecha">10/12/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Primera, Mendoza </div>
		
	<div id="ediOrigen">
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ-JU-M-115823-AR | MJJ115823 | MJJ115823 </span></p>
			<p class="azul">CULPA CONCURRENTE - DA&Ntilde;OS Y PERJUICIOS - ACCIDENTES DE TR&Aacute;NSITO - BICICLETA</p>
			<p>Culpa concurrente entre el ciclista embestido desde atr&aacute;s en una ruta de noche, por circular sin elementos refractantes, y el cami&oacute;n embistente, por no tener dominio sobre el veh&iacute;culo.</p>
			
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p> 1.-Cabe confirmar la sentencia que imput&oacute; culpa concurrente a ambos colisionantes, en un 50% a cada uno de ellos, en un accidente de tr&aacute;nsito en el cual el ciclista reclamante fue embestido desde atr&aacute;s por el cami&oacute;n conducido por el demandado, de noche y con llovizna, ante la ausencia de elementos refractarios en el biciclo y la ausencia de dominio del veh&iacute;culo del accionado. <br>&nbsp;<br>
					2.-La circulaci&oacute;n en bicicletas es una actividad que conlleva una cierta peligrosidad y por ello el ciclista asume un riesgo, debiendo por esta circunstancia extremar las precauciones al momento de circular por la calle, especialmente si no se trata de una ciclov&iacute;a prevista para la circulaci&oacute;n de este tipo de transporte. <br></p>
			</div>
	  </div>
		
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
	
		
<div id="texto" class="datos">

<p>En Mendoza, a diez de diciembre de dos mil dieciocho, reunida la Sala Primera de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa n&deg; 13-04298586-9/1(010301-52922), caratulada:"B. E. O. EN J&deg; 1006975/52922 B. E. O. C/ R. D. B. Y A. HERMANOS S. R.L. Y B. SEGUROS P/ D. Y P. (ACC. DE TR&Aacute;NSITO) P/ RECURSO EXTRAORDINARIO PROVINCIAL". </p>
<p>De conformidad con lo decretado a fojas 83 qued&oacute; establecido el siguiente orden de estudio en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal: primero: DR. PEDRO JORGE LLORENTE, segundo: DR. JULIO RAM&Oacute;N G&Oacute;MEZ; tercero: DALMIRO FABIAN GARAY CUELI. </p>
<p>ANTECEDENTES: </p>
<p>A fojas 34, el Sr. E. O. B., por intermedio de representante, interpone Recurso Extraordinario Provincial contra la resoluci&oacute;n dictada por la Primera C&aacute;mara de Apelaciones de la Primera Circunscripci&oacute;n Judicial a fojas 619/622 de los autos n&deg;1.006-975/52922, caratulados "B. E. O. C/ R. D. B. Y A. HERMANOS SRL Y B. SEGUROS P/ Dyp (ACCIDENTE DE TR&Aacute;NSITO)". </p>
<p>A fojas 57 se admite formalmente el recurso deducido, se ordena correr traslado a la parte contraria, quienes a fojas 66/67 y fs. 69/73 contestan solicitando su rechazo. </p>
<p>A fojas 76/77 se registra el dictamen de Procuraci&oacute;n General del Tribunal, quien aconseja el rechazo del recurso extraordinario deducido. </p>
<p>A fojas 82 se llama al acuerdo para dictar sentencia y a fojas 83 se deja constancia del orden de estudio efectuado en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal. </p>
<p>De conformidad con lo establecido en el art. 160 de la Constituci&oacute;n de la Provincia, se plantean las siguientes cuestiones a resolver: </p>
<p>PRIMERA CUESTION: &iquest;Es procedente el recurso extraordinario provincial interpuesto? </p>
<p>SEGUNDA CUESTION: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde? </p>
<p>TERCERA CUESTION: Costas. </p>
<p>A LA PRIMERA CUESTION EL DR.PEDRO JORGE LLORENTE DIJO: </p>
<p>I- RELATO DE LOS HECHOS: </p>
<p>Entre los hechos relevantes para la resoluci&oacute;n de la presente causa, se encuentran los siguientes: </p>
<p>1- A fs. 12/22 EL Sr. E. B., por intermedio de representante, interpone demanda por da&ntilde;os y perjuicios derivados de accidente de tr&aacute;nsito en contra del Sr. R. D. B., de la Empresa A. Hermanos SRL y cita en garant&iacute;a a B. Compa&ntilde;&iacute;a Argentina de Seguros SA. </p>
<p>Relata que el d&iacute;a 1 de agosto de 2007, aproximadamente a las 6.50 horas transitaba en bicicleta por el margen oeste del Carril Barriales (que se ubica a unos 300 mts. al Norte del B. Aguaribay del Departamento de Palmira, Gral. San Mart&iacute;n, con orientaci&oacute;n Norte Sur y doble sentido de circulaci&oacute;n). Agrega que por el mismo carril circulaba el demandado Sr. R. D. B. al mando de un cami&oacute;n marca Mercedes Benz, dominio ELW-114, con acoplado dominio RTK-045, por el carril Oeste y con direcci&oacute;n de marcha hacia el Sur. </p>
<p>Aduce que el cami&oacute;n embisti&oacute; desde atr&aacute;s, con el sector delantero &aacute;ngulo derecho del veh&iacute;culo de transporte la rueda trasera de la bicicleta conducida por el Sr. B. y ello provoc&oacute; su ca&iacute;da violenta sobre la banquina. Se&ntilde;ala que el demandado conduc&iacute;a a exceso de velocidad, con falta de control del conducido, y con marcada desatenci&oacute;n, ya que no advirti&oacute; la presencia de la v&iacute;ctima que circulaba delante de su conducido. Agrega que el sector del carril es completamente recto y no exist&iacute;an obst&aacute;culos que impidan la visi&oacute;n, a lo que suma que el demandado no realiz&oacute; ninguna maniobra evasiva ni intent&oacute; frenar. </p>
<p>Imputa responsabilidad subjetiva y objetiva y reclama da&ntilde;o emergente por la rotura del biciclo, disminuci&oacute;n funcional provocada por una supuesta incapacidad del 30%, da&ntilde;o moral, da&ntilde;o psicol&oacute;gico, gastos psicoterap&eacute;uticos y da&ntilde;o est&eacute;tico. </p>
<p>2- A fs. 43 la empresa A. Hnos. SRL cita en garant&iacute;a a B. Compa&ntilde;&iacute;a Argentina de Seguros SA. </p>
<p>3.- A fs.49 se presenta la compa&ntilde;&iacute;a de seguros, acepta citaci&oacute;n y contesta la demanda. Imputa culpa exclusiva de la v&iacute;ctima se&ntilde;alando que el accidente se produjo cuando era noche cerrada, y llov&iacute;a, a lo que agrega que el ciclista circulaba sin ninguna luz ni elemento refractario. Postula que el demandado circulaba a baja velocidad, y con el control de su cami&oacute;n. Manifiesta que advirti&oacute; la presencia del actor a escasa distancia, que el conductor del cami&oacute;n aplic&oacute; los frenos y que no pudo evitar tocar levemente la bicicleta del actor, destacando las siguientes circunstancias: el carril Barriales cuenta con una ampl&iacute;sima banquina, imputa conducta temeraria al actor, se&ntilde;ala que el impacto fue m&iacute;nimo, y la velocidad m&iacute;nima tambi&eacute;n. Agrega que la lesi&oacute;n fue de menisco y no de ligamento como lo se&ntilde;ala el actor, y que dichas lesiones no son graves ni dejan secuelas incapacitantes, que las consecuencias son m&iacute;nimas. A&ntilde;ade que el poder agregado en autos fue otorgado al d&iacute;a siguiente del accidente, lo que a su entender pone de relieve un &aacute;nimo indemnizatorio por parte del actor. </p>
<p>Respecto de los da&ntilde;os reclamados se&ntilde;ala que: en cuanto al da&ntilde;o moral que no especifica de qu&eacute; modo repercuten las incapacidades invocadas en su vida diaria y en su esp&iacute;ritu; respecto de la incapacidad invocada se&ntilde;ala que el actor manifiesta que su incapacidad es actual con lo cual entiende que reconoce que no es permanente; en relaci&oacute;n con el da&ntilde;o ps&iacute;quico lo niega y se&ntilde;ala que debe evitarse una doble indemnizaci&oacute;n si se le da tratamiento aut&oacute;nomo a este rubro y finalmente niega la existencia de da&ntilde;o est&eacute;tico. Adem&aacute;s impugna los montos reclamados. </p>
<p>4.- A fs. 54/63 contestan demanda el conductor del cami&oacute;n y la empresa de transporte propietaria del veh&iacute;culo mayor. Invocan culpa exclusiva de la v&iacute;ctima.Luego de una negativa gen&eacute;rica se&ntilde;alan que de las constancias del expediente penal surge que el Carril donde ocurre el accidente no contaba con iluminaci&oacute;n artificial en el lugar del hecho, que en el momento del accidente estaba lloviendo y no hab&iacute;a amanecido. Destacan que el ciclista circulaba con ropas oscuras, que la bicicleta carec&iacute;a de se&ntilde;alizaci&oacute;n y no contaba con ning&uacute;n elemento refractario como ojo de gato o similar. Adem&aacute;s se&ntilde;ala que el actor conduc&iacute;a sin el pleno dominio de su biciclo puesto que cargaba con dos bolsas de gran tama&ntilde;o llenas de pan que afectaban, a su entender, la estabilidad y equilibrio en la conducci&oacute;n del biciclo, que adem&aacute;s invad&iacute;a la carpeta asf&aacute;ltica. </p>
<p>5- El Segundo Juzgado Civil de San Mart&iacute;n, hace lugar parcialmente a la demanda, imputando responsabilidad exclusiva al conductor del cami&oacute;n y denegando los rubros indemnizatorios reclamados por da&ntilde;o psicol&oacute;gico, gastos terap&eacute;uticos futuros, da&ntilde;o est&eacute;tico y gastos para cirug&iacute;a reconstructiva. </p>
<p>6.- Apela la parte citada. </p>
<p>La Primera C&aacute;mara de Apelaciones de la Primera Circunscripci&oacute;n acogi&oacute; el recurso de la citada, atribuyendo culpa compartida de ambos conductores, en un 50% a cada uno de ellos, con los siguientes argumentos: </p>
<p>En el caso, rigen las previsiones contenidas en los arts. 1.113, segundo p&aacute;rrafo, segundo apartado, 1.111, 512, 901 y cc. del C&oacute;digo Civil. Esas normas resultan aplicables por virtud de lo dispuesto por el art. 7 del CCCN y la localizaci&oacute;n temporal de los hechos en conflicto. </p>
<p>La imputaci&oacute;n efectuada a la codemandada A. Hermanos SRL se funda en el riesgo creado como factor de atribuci&oacute;n.Por eso probado por la actora el da&ntilde;o y tambi&eacute;n la intervenci&oacute;n activa de la cosa riesgosa- el cami&oacute;n en movimiento de la accionada sin duda lo es- la liberaci&oacute;n de la titular registral sindicada como responsable &uacute;nicamente pudo venir ligada a la comprobaci&oacute;n certera, a su cargo, de la existencia de un hecho ajeno que interrumpi&oacute;, total o parcialmente, el nexo causal. </p>
<p>En autos se invoc&oacute; como eximente la "culpa"- en sentido impropio- de la v&iacute;ctima. Esta invocaci&oacute;n s&oacute;lo pudo haber liberado totalmente de responsabilidad a la demandada si esa parte hubiera logrado justificar que la conducta imprevisible -o, al menos, inevitable- del damnificado constituy&oacute; la causa adecuada y exclusiva del perjuicio. Por el contrario, la liberaci&oacute;n parcial pretendida en la alzada pudo ser factible mediante la acreditaci&oacute;n de que, ese comportamiento, obr&oacute; como causa concurrente del da&ntilde;o. </p>
<p>Conforme estas reglas, pero tambi&eacute;n en la medida del agravio planteado por la aseguradora, no procede indagar en este estadio acerca de una posible liberaci&oacute;n total de la accionada. </p>
<p>En tal sentido, cuando se trata de accidentes entre veh&iacute;culos que est&aacute;n alcanzados por las leyes que rigen el tr&aacute;nsito vehicular, la ponderaci&oacute;n de las circunstancias eximentes no puede desentenderse de lo que estipulan esas disposiciones que, normalmente, establecen presunciones de culpabilidad que juegan en contra de los infractores. </p>
<p>Cuando se analiza una colisi&oacute;n protagonizada por una bicicleta y un automotor, como consecuencia de la cual result&oacute; da&ntilde;ado el ciclista, debe ser especialmente ponderada la mayor peligrosidad pasiva que detenta el rodado menor para su conductor.En tal sentido, esa circunstancia, obliga al conductor del veh&iacute;culo de tracci&oacute;n a sangre a extremar precauciones, no s&oacute;lo por las consecuencias da&ntilde;osas que eventualmente su comportamiento puede acarrear para otras personas o cosas, sino, tambi&eacute;n, porque puede generarlo para su propia integridad, precisamente por las propias caracter&iacute;sticas - mayor maniobrabilidad, escasa potencialidad da&ntilde;osa, diferencia de porte, etc.- de su conducido. </p>
<p>Con esta perspectiva, la conducta de la v&iacute;ctima justifica la asignaci&oacute;n a ella de un grado de participaci&oacute;n causal paritario en la producci&oacute;n del hecho da&ntilde;oso. </p>
<p>Las reglas que rigen el tr&aacute;nsito vehicular tienen peso espec&iacute;fico en este tipo de an&aacute;lisis. La Ley 6.082 prev&eacute; ciertas reglas que son comunes para el desplazamiento de las bicicletas y de los automotores. Entre ellas, el art. 48 en su inciso b); art. 54; art. 55 b; art. 68. </p>
<p>La Ley 6082- a diferencia de la antigua Ley de Tr&aacute;nsito provincial- no establece que las bicicletas deban circular ce&ntilde;idas al cord&oacute;n, lo que no implica, sin embargo, que tengan prohibido hacerlo. Por el contrario, jurisprudencia ha sostenido que ese tipo de desplazamiento resp onde a una elemental regla de prudencia que cualquier conductor de un rodado de esas caracter&iacute;sticas deber&iacute;a adoptar, para no entorpecer el normal funcionamiento del tr&aacute;nsito y, adem&aacute;s, para preservar su propia integridad, m&aacute;xime en arterias que tienen intenso tr&aacute;fico vehicular (CC3, LS 073 -033; v&eacute;ase tambi&eacute;n: CC1, fallo "Arce", LS 187-212). </p>
<p>En cuanto al uso de elementos refractarios y otros del tipo, la ley exige que los veh&iacute;culos que transiten por la v&iacute;a p&uacute;blica enciendan luces cuando la luz natural sea insuficiente (arts. 56, 41 y 42 Ley 6082). Adem&aacute;s, en la reglamentaci&oacute;n se establece que las bicicletas, entre otros, deben portar en su parte delantera una luz blanca que no encandile o deslumbre, pero que sea visible a no menos de cien (100) metros delante del veh&iacute;culo, bajo condiciones atmosf&eacute;ricas normales.A lo dicho se suman las imposiciones relativas a que, ese tipo de rodados debe llevar un elemento reflectante de color rojo de seis (6) cent&iacute;metros de di&aacute;metro como m&iacute;nimo y, tambi&eacute;n, deben llevar en sus pedales elementos reflectantes de color amarillo, de modo que, al efectuarse el movimiento de pedaleo, se advierta su presencia (art&iacute;culo 72 inc. 8, decreto 867/94). </p>
<p>Conforme las normas previamente citadas el conductor del cami&oacute;n infringi&oacute; la regla que le exig&iacute;a circular con precauci&oacute;n, a tono con las circunstancias del tr&aacute;nsito. Basta con poner en relieve que ese fue el veh&iacute;culo embistente para considerar que, adem&aacute;s de la presunci&oacute;n que emana de la ley de fondo, rige en perjuicio de la accionada otra que, en este segundo caso, tiene sustento en las disposiciones de la Ley de Tr&aacute;nsito citadas. Sin embargo, que no est&aacute; probado que el rodado de mayor porte circulara, previo a la colisi&oacute;n, a velocidad excesiva; los da&ntilde;os comprobados, por otro lado, no permiten inferir que la velocidad fuera en lo concreto excesiva. Tampoco est&aacute; acreditado que el impacto haya obedecido a alguna maniobra brusca o evasiva atribuible a su conductor. En particular, no existen huellas de frenado o derrape constatadas en el pavimento que den cr&eacute;dito de alguna circunstancia de ese tipo. </p>
<p>En cuanto a la conducta del ciclista, el mismo no estaba eximido de respetar, las pautas de conducci&oacute;n que emanan de la Ley de Tr&aacute;nsito (arts. 45, 48 inc. b y cc. Ley 6082). En particular, no pod&iacute;a el actor llevar adelante su desplazamiento sin cumplir con las disposiciones espec&iacute;ficas que le exig&iacute;an portar elementos de iluminaci&oacute;n y otros del tipo de los que exige la legislaci&oacute;n aplicable. Su situaci&oacute;n de vulnerabilidad, adem&aacute;s, le impon&iacute;a al Sr. B.circular con el m&aacute;ximo de precauci&oacute;n, b&aacute;sicamente porque se desplazaba por la calzada en una bicicleta rodado 26, en horario nocturno y bajo una leve llovizna. </p>
<p>Si el actor hubiera cumplido con los recaudos lum&iacute;nicos y reflectantes que eran necesarios para su circulaci&oacute;n en condiciones de seguridad, esas circunstancias habr&iacute;an quedado asentadas en el acta policial. Luego, si ello no ocurri&oacute; y si, adem&aacute;s, no surge ning&uacute;n otro elemento corroborante al respecto, s&oacute;lo cabe dar cr&eacute;dito de las alegaciones que expuso la accionada cuando fund&oacute; la eximente invocando la inexistencia de esos elementos. Con mayor raz&oacute;n entiendo as&iacute; las cosas en cuanto constato que el actor no mencion&oacute; siquiera en su demanda que su bicicleta portaba luces u otro elemento del tipo al momento del accidente y tampoco objet&oacute; la falta de consignaci&oacute;n de esos datos en el A.E.V. que &eacute;l mismo ofreci&oacute; como prueba, sin ning&uacute;n tipo de reparo. </p>
<p>II- AGRAVIOS DE LA RECURRENTE. </p>
<p>Imputa a la sentencia que ataca violaci&oacute;n al derecho de defensa en juicio (inc. c del art. 145 del CPCCTM), atento a la omisi&oacute;n de la valoraci&oacute;n de prueba decisiva: declaraci&oacute;n del demandado en el expediente penal incorporado como AEV. Adem&aacute;s imputa violaci&oacute;n al debido proceso legal (inc. d) del Art. 145) por cuanto entiende que con base a la omisi&oacute;n de valoraci&oacute;n de la prueba concluye con la atribuci&oacute;n compartida de la culpa en un 50% a cada uno. A lo que agrega violaci&oacute;n al principio de congruencia, en sentido gen&eacute;rico. </p>
<p>En un primer aspecto se&ntilde;ala que la C&aacute;mara omiti&oacute; toda valoraci&oacute;n y consideraci&oacute;n de la declaraci&oacute;n indagatoria realizada por el demandado a fs. 17 del expediente penal N&deg;13810, caratulado "F c/ B. R. D.p/ Lesiones Culposas". Se&ntilde;ala que all&iacute; indica el conductor del cami&oacute;n que por el otro carril en sentido contrario a su sentido de circulaci&oacute;n, ven&iacute;a otro veh&iacute;culo el cual lo encandila y no pudo ver que en la misma direcci&oacute;n circulaba m&aacute;s adelante un ciclista al que colision&oacute;. Agrega que esta declaraci&oacute;n es coincidente con lo asentado por el funcionario policial que labr&oacute; el acta de procedimientos obrante a fs. 1. </p>
<p>Postula que la circulaci&oacute;n del actor en bicicleta, con o sin elementos, refractarios, ninguna incidencia tuvo en la producci&oacute;n del accidente, ello en tanto entiende que el conductor demandado lo embisti&oacute; porque hab&iacute;a sido encandilado por otro veh&iacute;culo. Agrega que como lo consider&oacute; el Juez de primera instancia la causa excluyente de producci&oacute;n del siniestro fue la temeridad del conductor demandado, que es chofer profesional, quien ante un encandilamiento debe saber que lo que debe hacer es disminuir lentamente la marcha del cami&oacute;n y dirigirse a la banquina., pero no seguir circulando a ciegas como lo confiesa. </p>
<p>Aduce que el fallo en crisis hace una valoraci&oacute;n de la conducta del actor en abstracto, en relaci&oacute;n con las normas de tr&aacute;nsito infringidas, y concluye que esa infracci&oacute;n a las normas per se tuvo incidencia causal del 50% en la producci&oacute;n del accidente con prescindencia y apartamiento de las pruebas legalmente incorporadas y de los hechos probados, lo que entiende implica violaci&oacute;n del principio de congruencia. En este sentido repasa las conclusiones de la pericia mec&aacute;nica:que el ciclista es impactado de atr&aacute;s; que no se puede inferir que el conductor del cami&oacute;n haya practicado alguna maniobra evasiva; que el actor circula por el borde del carril Oeste del Carril Barriales; que tampoco se puede inferir alguna maniobra invasiva del ciclista, sobre la l&iacute;nea de marcha del cami&oacute;n; que la distancia de percepci&oacute;n de un peat&oacute;n sobre la ruta vestido con ropas oscuras, de noche, sobre fondo oscuro, es de 100 metros, y bajo temporal de lluvia el alcance se reduce a 20 metros, y que hab&iacute;a una leve llovizna. Se&ntilde;ala que en estas circunstancias la incidencia causal en el accidente lo tuvo el encandilamiento y no la ausencia de elementos refractarios en la bicicleta. En este aspecto distingue entre condici&oacute;n necesaria de eficiencia causal, imputando a la ausencia de elementos lum&iacute;nicos en la bicicleta el car&aacute;cter de condici&oacute;n necesaria. </p>
<p>A lo que agrega que los demandados no han acreditado la ausencia de elementos refractarios. </p>
<p>III.- CONTESTACI&Oacute;N DEL RECURSO: </p>
<p>a.- Contestaci&oacute;n de la citada en garant&iacute;a: </p>
<p>Manifiesta que la sentencia recurrida no tiene ning&uacute;n vicio que permita abrir la instancia extraordinaria, por lo que el recurrente s&oacute;lo disiente con la sentencia, sin demostrar arbitrariedad. </p>
<p>Respecto de la culpa exclusiva del demandado que pretende la actora, se&ntilde;ala que no desvirt&uacute;a las razones por las que el fallo entendi&oacute; la culpa concurrente. </p>
<p>En relaci&oacute;n con los argumentos recursivos postula que el hecho del encandilamiento no fue invocado en la demanda y carece de entidad para enervar las conclusiones del fallo de C&aacute;mara. En este sentido entiende que la ausencia de elementos refractarios a&uacute;n en hip&oacute;tesis de encandilamiento sigue siendo concausa. b.- Contestaci&oacute;n de la empresa de transporte: </p>
<p>Se&ntilde;ala que en la sentencia atacada no hubo un an&aacute;lisis, err&oacute;neo de los hechos ni de las normas de tr&aacute;nsito, as&iacute; como tampoco omisi&oacute;n de prueba decisiva, y que en el recurso interpuesto s&oacute;lo se advierten discrepancias valorativas. </p>
<p>Agrega que el recurrente trae a discusi&oacute;n extremos que se encuentran consentidos.A&ntilde;ade que la sentencia de C&aacute;mara le atribuye importancia decisiva a las leyes de tr&aacute;nsito, en especial a los art. 48 inc. c), art. 54, 55 inc. b), art. 68 de la Ley 6082. Destaca que el conductor de bicicletas debe conducir ce&ntilde;idos al cord&oacute;n como elemental regla de prudencia para no entorpecer el normal funcionamiento del tr&aacute;nsito, y adem&aacute;s preservar su propia identidad. A lo que a&ntilde;ade la obligaci&oacute;n de llevar elementos refractarios establecido por el art. 72 inc. 8 del Dec. 867/94. </p>
<p>Aduce que el cami&oacute;n no circulaba a exceso de velocidad, ni realiz&oacute; ninguna maniobra brusca y que el hecho de que el demandado sea el embistente no habilita a incumplir con las normas legales al embestido. A&ntilde;ade que no ha sido controvertido que el accidente transcurri&oacute; en noche cerrada y llov&iacute;a lo que dificultaba la visi&oacute;n. </p>
<p>IV- SOLUCION AL CASO. </p>
<p>a) Derecho transitorio. </p>
<p>Como viene sosteniendo esta Sala en materia de accidentes de tr&aacute;nsito luego de la entrada en vigencia del C&oacute;digo Civil y Comercial de la Naci&oacute;n (Ley 26.994) corresponde aclarar en primer lugar que, en tanto la responsabilidad del accionado es una cuesti&oacute;n vinculada a la constituci&oacute;n de la relaci&oacute;n jur&iacute;dica, puesto que debe analizarse la existencia de los presupuestos del deber de responder, es necesario estarse en este punto a las normas contenidas en la anterior legislaci&oacute;n (C&oacute;digo de V&eacute;lez), por ser la vigente al momento del hecho antijur&iacute;dico da&ntilde;oso (Kemelmajer de Carlucci, A., "La aplicaci&oacute;n del C&oacute;digo Civil y Comercial a las relaciones y situaciones jur&iacute;dicas existentes", Rubinzal- Culzoni, Santa Fe, 2015, p. 100 y 158). b) Algunas reglas liminares que dominan el recurso extraordinario en nuestra provincia. </p>
<p>Es sabido que el recurso de inconstitucionalidad tiene car&aacute;cter excepcional, y por ello, las causales se interpretan restrictivamente, evitando que la Corte se convierta en una tercera instancia ordinaria, contraviniendo todo el sistema recursivo (L.S.223-176). </p>
<p>Por esta raz&oacute;n, y conforme criterio inveterado de este Tribunal, "la tacha de arbitrariedad requiere que se invoque y demuestre la existencia de vicios graves en el pronunciamiento judicial recurrido, consistentes en razonamiento s groseramente il&oacute;gicos o contradictorios, apartamiento palmario de las circunstancias del proceso, omisi&oacute;n de consideraci&oacute;n de hechos o pruebas decisivas o carencia absoluta de fundamentaci&oacute;n "(L.S. 188-446, 188-311, 102-206, 209-348, etc.) (L.S. 223-176). </p>
<p>Ahora bien, deben distinguirse los supuestos de discrepancia valorativa de aquellas causales de inconstitucionalidad definidas como omisi&oacute;n de prueba decisiva o valoraci&oacute;n arbitraria de la misma. En este sentido, se ha resuelto que "Existe omisi&oacute;n de prueba decisiva, cuando se ha ignorado, olvidado o preterido un medio de prueba, y que ese olvido o no consideraci&oacute;n tenga tal entidad, que de haberlo evaluado, la decisi&oacute;n hubiese sido sustancialmente diferente en la soluci&oacute;n del conflicto. Por el contrario, no existiendo tal decisividad, la decisi&oacute;n judicial opera en el marco de la selecci&oacute;n de medios probatorios que le est&aacute; permitido tomar en cuenta u omitir, siempre de acuerdo con un sistema de libres convicciones. Valoraci&oacute;n arbitraria significa evaluar la prueba con ilogicidad, en contra de la experiencia o del sentido com&uacute;n. Arbitrariedad es absurdidad, contraria a la raz&oacute;n, desprovisto de elementos objetivos y apoyado s&oacute;lo en la voluntad de los jueces" (L.S.302-445). </p>
<p>En conclusi&oacute;n, la tacha de arbitrariedad es improcedente si se funda en una mera discrepancia del recurrente con la apreciaci&oacute;n de los hechos y la interpretaci&oacute;n de la prueba efectuada por los jueces de grado, toda vez que la procedencia de la impugnaci&oacute;n requiere la enunciaci&oacute;n concreta de las pruebas omitidas y su pertinencia para alterar la decisi&oacute;n de la causa (LS 226-440). </p>
<p>EL CASO CONCRETO. </p>
<p>A la luz de tales premisas, esta Sala debe responder si es arbitraria la sentencia de C&aacute;mara que en un accidente de tr&aacute;nsito en el cual una bicicleta fue embestida desde atr&aacute;s por un cami&oacute;n, de noche y con llovizna, imputa culpa concurrente a ambos colisionantes, en un 50% a cada uno de ellos. </p>
<p>Anticipo que en funci&oacute;n de los criterios expuestos, y conforme surge de la prueba rendida en el proceso, entiendo que la sentencia impugnada no adolece del vicio de arbitrariedad imputado. </p>
<p>En primer lugar, y previo al an&aacute;lisis de la causa, corresponde rese&ntilde;ar los hechos que han quedado fijados en las instancias de grado: </p>
<p>1) La existencia del accidente ocurrido en fecha 01/08/2007, a las 6.50 hs, sobre el Carril Barriales de Palmira, que le produjo al actor lesiones con secuelas incapacitantes. </p>
<p>2) La mec&aacute;nica del accidente en relaci&oacute;n con la calidad de embistente del cami&oacute;n y embestido de la bicicleta, la ausencia de acreditaci&oacute;n de maniobras invasivas de ambos veh&iacute;culos o p&eacute;rdida de control en la conducci&oacute;n de alguno de ellos. </p>
<p>3) Las circunstancias de tiempo, clima y lugar del hecho: lugar oscuro por la hora de ocurrencia (6.50 hs.) y la ausencia de luz artificial, existencia al momento del hecho de lluvia o llovizna, y lugar del siniestro: costado oeste del Carril Barriales, con direcci&oacute;n al sur, siendo el lugar de impacto sobre el borde del carril. </p>
<p>4) Los da&ntilde;os producidos en los veh&iacute;culos (conf. fs. 1 del AEV penal) Bicicleta:torcedura de rueda trasera, torcedura de ambas horquillas, torcedura de manubrio, torcedura de cuadro, destrucci&oacute;n de canasto; cami&oacute;n: rotura de impacto en el guardabarros delantero, a unos treinta cent&iacute;metros desde el costado derecho hacia el centro. </p>
<p>5) Ausencia de marcas de frenado en el asfalto u otra situaci&oacute;n para destacar. (fs. 1 AEV penal). </p>
<p>En segundo lugar, existen tres agravios a tratar, los que por estructura l&oacute;gica ser&aacute;n tratados en el siguiente orden: la acreditaci&oacute;n de la inexistencia de elementos refractarios en la bicicleta, en segundo lugar el encandilamiento invocado y su incidencia causal, y finalmente la supuesta omisi&oacute;n de la declaraci&oacute;n indagatoria contenida en la pieza penal ofrecida AEV. </p>
<p>1.- La inexistencia de elementos refractarios y la carga de su prueba: a.- Normas referidas a la circulaci&oacute;n de bicicletas: </p>
<p>La Ley 6082 (B.O.17/01/94) vigente al momento en que ocurri&oacute; el accidente en examen, establece reglas de circulaci&oacute;n de veh&iacute;culos de tracci&oacute;n a sangre. </p>
<p>En primer lugar, en el art. 38 prev&eacute; le regla general de cumplimiento respecto de las condiciones de seguridad activas y pasivas. </p>
<p>Por su parte el art. 41, establece en el inc. i) los veh&iacute;culos de otro tipo se ajustar&aacute;n, en lo pertinente, a lo dispuesto precedentemente, y adem&aacute;s: 1. los de tracci&oacute;n animal llevar&aacute;n un artefacto luminoso en cada costado que proyecte luz blanca hacia adelante y roja hacia atr&aacute;s; 2. los veloc&iacute;pedos y ciclomotores o similares de hasta cincuenta cent&iacute;metros c&uacute;bicos (50 c.c.) llevaran una luz blanca hacia adelante y otra roja hacia atr&aacute;s; 3. las motocicletas cumplir&aacute;n en lo pertinente con lo dispuesto en los incisos a), b), c) d) y e). </p>
<p>El Decreto Reglamentario 867/94, art. 72 inc. 8, regula las luces que deben llevar las bicicletas, entre otros veh&iacute;culos del estilo.As&iacute; norma que todo triciclo a pedal, bicicleta y carrito de mano, deber&aacute; llevar una luz blanca en su parte delantera que no encandile o deslumbre, pero visible no menor de cien (100) metros delante del veh&iacute;culo bajo condiciones atmosf&eacute;ricas normales. En la parte posterior llevar&aacute; un elemento reflectante de color rojo de seis (6) cent&iacute;metros de di&aacute;metro como m&iacute;nimo. En los pedales se instalar&aacute;n elementos reflectantes de color amarillo, de modo que al efectuarse el movimiento de pedaleo advierta su presencia. b.- De la prueba de la existencia de elementos refractarios: </p>
<p>Ha dicho esta Sala, en un caso de accidente en el cual el sindicado como responsable de la causaci&oacute;n del da&ntilde;o invoc&oacute; el hecho de la v&iacute;ctima como eximente de responsabilidad, que la carga de la prueba de la eximente, pesa sobre quien la invoca (13-02050945-1/1, caratulada "MUNICIPALIDAD DE LA CIUDAD DE MENDOZA EN J&deg;252602/52542 SERRADILLA FERNANDO MAURICIO C/ AMERICA LATINA LOGISTICA CENTRAL SA (ALL SA) Y OT. P/ DYP (ACC DE TR&Aacute;NSITO). </p>
<p>En el presente caso, los demandados y la citada en garant&iacute;a, y -el fallo de C&aacute;mara recepta esta conclusi&oacute;n-, imputan como elemento con eficiencia causal en la producci&oacute;n del da&ntilde;o bajo examen, la ausencia de elementos refractarios en la bicicleta conducida por el recurrente, que en noche cerrada y con llovizna no fue visto por el conductor del cami&oacute;n. </p>
<p>En una primera aproximaci&oacute;n al tema, pareciera asistir raz&oacute;n al recurrente en punto a la carga de la prueba. Sin embargo, es la propia probanza de la que se prevale para imputar arbitrariedad, la que da cuenta de la ausencia de tales elementos. As&iacute; en el expediente penal ingresado AEV, a fs.1, quien confecciona el acta de procedimiento detalla las caracter&iacute;sticas de la bicicleta, y precisa los da&ntilde;os, incluida la destrucci&oacute;n de un canasto, sin aludir en ning&uacute;n momento a la existencia de elementos refractarios y luces reglamentarias en la bicicleta. </p>
<p>No obsta a esta conclusi&oacute;n el argumento recursivo del recurrente por el cual pretende realizar la conclusi&oacute;n inversa respecto del cami&oacute;n. Es decir, que pretende inferir que el cami&oacute;n no ten&iacute;a luces porque no fueron detalladas en el acta. Sin embargo esto es un absurdo desde que, a diferencia de las bicicletas, no son susceptibles de venta veh&iacute;culos automotores que no tengan dichos dispositivos incluidos en la unidad de transporte automotor. Se advierte adem&aacute;s que no fue invocado en las instancias de grado, ni es un hecho controvertido, que el cami&oacute;n circulara sin luces. </p>
<p>Con lo cual, no es arbitrario tener por acreditado que el veh&iacute;culo menor no contaba con los elementos de seguridad lum&iacute;nica exigidos por la norma de aplicaci&oacute;n. </p>
<p>Esta Corte ha sostenido que la circulaci&oacute;n en bicicletas es una actividad que conlleva una cierta peligrosidad y por ello, el ciclista asume un riesgo, debiendo por esta circunstancia extremar las precauciones al momento de circular por la calle, especialmente, si no se trata de una ciclov&iacute;a prevista para la circulaci&oacute;n de este tipo de transporte. (13021234308 - SABATINI DOMINGO ARMANDO EN J&Acirc;&deg; 8471/50629 SABATINI DOMINGO ARMANDO C/ MUNICIPALIDAD DE LUJAN DE CUYO P/ D.Y P. P/ REC.EXT.DE INCONSTIT-CASACION, 05/02/2015). </p>
<p>En este orden de cosas, es sumamente imprudente que en una v&iacute;a de circulaci&oacute;n como la descripta como lugar del siniestro, borde del Carril Barriales, el ciclista circulara sin luces de seguridad, (conf. pericia mec&aacute;nica fs. 296 vta, respuesta 2), esto es sobre la carpeta asf&aacute;ltica, que es el lugar donde ocurre el impacto (conf. fs.297, 2&deg; p&aacute;rrafo, pericia mec&aacute;nica). </p>
<p>2.- Consideraci&oacute;n de la prueba supuestamente preterida y el hecho del encandilamiento invocado: </p>
<p>Tiene dicho esta Sala que en materia de recurso extraordinario, si la queja involucra la revisi&oacute;n del material probatorio, no puede efectuarse un nuevo estudio de la causa en los mismos t&eacute;rminos que lo realizaron las instancias ordinarias, sino tan s&oacute;lo, evaluando si, en el caso, la valoraci&oacute;n de la prueba efectuada por la C&aacute;mara resulta arbitraria, irrazonable o totalmente injustificada, porque, si ello no es as&iacute;, la ausencia del vicio de arbitrariedad impide dejar sin efecto la sentencia del inferior en la instancia extraordinaria. (13-00675341-2/1, caratulado BARONE LUIS SALVADOR Y OT. EN J&deg; 87339/52802 PAEZ, RAMON ANTONIO C/ AVILA, MARCELO S/ ESCRITURACION P/ RECURSO EXT.DE INCONSTITUCIONALIDAD, 15/05/2018.) Tambi&eacute;n es doctrina inconcusa de esta Sede que la potestad de seleccionar y valorar el material probatorio configura, en principio una facultad privativa del tribunal de juicio, que s&oacute;lo puede ser revisada en la instancia extraordinaria en supuestos de arbitrariedad de la sentencia. Por ello, y en tanto no se muestre como arbitrario o absurdo el razonamiento, no corresponde que sea modificado en esta instancia por cuanto involucra la potestad discrecional amplia y exclusiva de los jueces inferiores para la valoraci&oacute;n de las circunstancias f&aacute;cticas. (13-00630693-9/1 - DISTRIBUIDORA DE GAS CUYANA S.A. EN J&deg; 118859/52285 PASTRAN, BALDOMERO FABIAN C/ ECOGAS S.A. S/ D. Y P. (ACCIDENTE DE TRANSITO) P/ REC.EXT.DE INCONSTIT-CASACION, 10/05/2018). </p>
<p>Tambi&eacute;n se ha dicho que a los efectos de verificar si las pruebas que la recurrente estima omitidas o err&oacute;neamente valoradas, resultan esenciales al resultado del pleito, se debe utilizar el m&eacute;todo l&oacute;gico de inclusi&oacute;n hipot&eacute;tica, pues, si consideradas dichas pruebas se advierte que el resultado del pleito puede modificarse, entonces se debe concluir su esencialidad y consecuentemente su omisi&oacute;n puede descalificar la sentencia.(LS536-148, Sala 2). </p>
<p>Se agravia la recurrente al considerar que la sentencia en crisis no toma en cuenta la declaraci&oacute;n indagatoria del demandado, chofer del veh&iacute;culo mayor, obrante a fs. 17 del expediente penal N&deg;13810, caratulado "F. c/ B. R. D. por Lesiones Culposas a E. B. Guti&eacute;rrez", originario del Segundo Juzgado Correccional de San Mart&iacute;n (ingresado como AEV N&deg;100.115 a fs. 50 de estos autos). </p>
<p>En dicha declaraci&oacute;n el Sr. B. se&ntilde;ala que: ". el d&iacute;a mi&eacute;rcoles primero de agosto, siendo las seis cincuenta de la ma&ntilde;ana aproximadamente, circulaba al mando del cami&oacute;n de la empresa A. Hnos, siendo un cami&oacute;n Marca Mercedes Benz 1934, color blanco, dominio ELW-114, por Carril Barriales hacia el sur. A unos ochocientos metros al sur de la Ruta 50, ven&iacute;a por el otro carril en forma contraria a la m&iacute;a, otro veh&iacute;culo el cual me encandila y no pude ver que en la misma direcci&oacute;n que yo m&aacute;s adelante, circulaba un ciclista al que colision&eacute;. Agrega que el veh&iacute;culo que lo encandil&oacute; "es un colectivo de la L&iacute;nea 250 El R&aacute;pido, de larga distancia, que hace un recorrido local". Y finalmente expresa que "el ciclista circulaba con ropas oscuras y la bicicleta no ten&iacute;a ninguna se&ntilde;alizaci&oacute;n, ojo de gato o similar y estaba lloviendo." La pretensi&oacute;n de la recurrente es la utilizaci&oacute;n del extremo constituido por el encandilamiento para desvirtuar la atribuci&oacute;n concurrente de culpa de los veh&iacute;culos implicados en el siniestro en trato, que fuera determinado por la C&aacute;mara. Dicho de otro modo, exculpar al ciclista de la eficiencia causal en el siniestro. </p>
<p>Llegados a este punto, entiendo que la invocaci&oacute;n del encandilamiento que habr&iacute;a sufrido el conductor del veh&iacute;culo mayor, no es suficiente para modificar el resultado del fallo criticado, frente a la ausencia de elementos refractarios que queda establecido en el punto anterior.Ello en tanto, no se ha acreditado que el encandilamiento hubiera producido la falta de visi&oacute;n de un veh&iacute;culo que hubiese llevado los elementos refractarios que la norma legal le exige. Y ese extremo estaba a cargo de la accionante. </p>
<p>No soslayo que la pericia mec&aacute;nica trat&oacute; espec&iacute;ficamente el punto referido al encandilamiento (conf fs. 298 vta.), y estableci&oacute; que el tiempo de recuperaci&oacute;n en una hip&oacute;tesis de encandilamiento, es del orden de los 5 segundos, de manera que si un veh&iacute;culo circulara a 40 km/h y su conductor resultara encandilado, el rodado recorrer&iacute;a un trayecto de 55 metros desde el momento y lugar del encandilamiento, antes de que su conductor recuperara el pleno dominio del rodado. Sin embargo, dentro del contexto probatorio de la causa, no estando acreditada violaci&oacute;n a los l&iacute;mites de velocidad ni existencia de maniobra invasiva o evasiva por parte del veh&iacute;culo mayor, ni lugar espec&iacute;fico del impacto, -respecto de la situaci&oacute;n final de los rodados-, no puede otorgarse eficiencia causal determinante y excluyente a este extremo, como lo pretende el recurrente. </p>
<p>Ello, adem&aacute;s, en el entendimiento, de que tambi&eacute;n resulta plausible que con la debida existencia de elementos reflectantes en la bicicleta, el conductor del cami&oacute;n podr&iacute;a haber visto al ciclista con antelaci&oacute;n al pretenso encandilamiento que sufriera por las luces del veh&iacute;culo que circulaba en sentido contrario. </p>
<p>M&aacute;s a&uacute;n, el caso guarda cierta similitud, en punto a la ausencia de elementos reflectantes, que impidieron anticipar al conductor del autom&oacute;vil la visi&oacute;n nocturna del peat&oacute;n o ciclista, con el precedente en el que la Sala confirm&oacute; la decisi&oacute;n de la instancia de grado que atribuy&oacute; culpa concurrente y, en aquel caso, asign&oacute; mayor grado de responsabilidad a la v&iacute;ctima, quien revest&iacute;a la calidad de ciclista (Fecha: 16/09/2009, Expte. N&deg; 95.411, "DELGADO FELIX EN J&deg; DELGADO C/ CISTERNA P/ D.Y P. </p>
<p>La sentencia recurrida no se apoya en fundamentos il&oacute;gicos o contradictorios, no se aparta de las constancias del proceso ni omite prueba relevante, y en consecuencia la queja del actor solo trasunta una mera discrepancia valorativa. Podr&aacute; o no compartirse el resultado al que se arriba, pero en modo alguno puede sostenerse que el pronunciamiento sea arbitrario ya que conforme lo sostiene reiteradamente este Tribunal, para que una sentencia sea arbitraria debe incurrir en una omisi&oacute;n decisiva de valoraci&oacute;n de la prueba o en su valoraci&oacute;n arbitraria (LS 295-482). </p>
<p>En funci&oacute;n de las premisas rese&ntilde;adas, dentro de la soberan&iacute;a de valoraci&oacute;n de las pruebas que ostentan las instancias de grado y no siendo una prueba esencial la declaraci&oacute;n del conductor a los efectos de la atribuci&oacute;n paritaria de culpa atribuida por el fallo de C&aacute;mara, concluyo que la sentencia atacada no presenta el vicio de arbitrariedad que le imputa la recurrente. </p>
<p>Atento a lo resuelto precedentemente, resulta inoficioso pronunciarse sobre el agravio referido a la violaci&oacute;n del principio de congruencia, desde que queda comprendido en el tratamiento del resto de los agravios tra&iacute;dos a consideraci&oacute;n. </p>
<p>V.- CONCLUSIONES DEL RECURSO EXTRAORDINARIO PROVINCIAL. </p>
<p>Por los motivos supra expuestos, y si mi voto cuenta con la adhesi&oacute;n de mi distinguidos colegas de Sala, entiendo que la sentencia recurrida se encuentra suficientemente fundada en relaci&oacute;n con la existencia de culpa concurrente, por lo que el recurso extraordinario provincial debe ser rechazado. </p>
<p>As&iacute; voto. </p>
<p>Sobre la misma cuesti&oacute;n, los Dres. G&Oacute;MEZ y GARAY CUELI adhieren al voto que antecede. </p>
<p>A LA SEGUNDA CUESTION EL DR. PEDRO J. LLORENTE DIJO: </p>
<p>Corresponde omitir pronunciamiento sobre este punto, puesto que ha sido planteado para el eventual caso de resolverse afirmativamente la cuesti&oacute;n anterior. </p>
<p>As&iacute; voto. </p>
<p>Sobre la misma cuesti&oacute;n, los Dres. G&Oacute;MEZ y GARAY CUELI adhieren al voto que antecede. </p>
<p>A LA TERCERA CUESTION EL DR. PEDRO J.LLORENTE DIJO: </p>
<p>Atento el modo en que han sido resueltas las cuestiones que anteceden, las costas de la instancia extraordinaria deben imponerse a la parte recurrente vencida (arts. 35, 36 y 148 C.P.C.C.T.M.). </p>
<p>La base regulatoria est&aacute; constituida por el inter&eacute;s reclamado, esto es la suma de $62.765. Las pautas regulatorias aplicables son las dadas por los art. 2, 3, 4, 13, 15 de la Ley 3641, considerando respecto a las partes demandada y citada como concurrencia de patrocinio al tratarse de la defensa del mismo inter&eacute;s. </p>
<p>As&iacute; voto. </p>
<p>Sobre la misma cuesti&oacute;n, los Dres. G&Oacute;MEZ y GARAY CUELI, adhieren al voto que antecede. </p>
<p>Con lo que se dio por terminado el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta: </p>
<p>SENTENCIA: </p>
<p>Mendoza, 10 de diciembre de 2.018. </p>
<p>Y VISTOS: </p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente, la Sala Primera de la Excma. Suprema Corte de Justicia, fallando en definitiva, RESUELVE: </p>
<p>I.- Rechazar el recurso extraordinario provincial interpuesto a fs. 34/42 por la actora. </p>
<p>II.- Imponer las costas de la instancia extraordinaria al recurrente vencido. </p>
<p>III.- Regular los honorarios profesionales devengados en la instancia extraordinaria del siguiente modo: Regular los honorarios profesionales, por lo que se admite, a los Dr. Facundo Ezequiel ENFERRI REYNALS, en la suma de pesos.($.); Dr. Eduardo E. DE ORO, en la suma de pesos.($.); Dr. Mariano MARZARI, en la suma de pesos.($.); Dr. Mar&iacute;a Eugenia A., en la suma de pesos.($.); Dr. Jos&eacute; Eduardo V&Aacute;ZQUEZ, en la suma de pesos.($.), sin perjuicio de los complementarios que pudieran corresponder. (art. 2, 3, 4, 13, 15 de la Ley 3641). </p>
<p>Notifiquese. </p>
<p>DR. PEDRO JORGE LLORENTE - Ministro </p>
<p>DR. JULIO RAMON GOMEZ - Ministro </p>
<p>DR. DALMIRO FABI&Aacute;N GARAY CUELI - Ministro</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
</script>

</body>
</html>
