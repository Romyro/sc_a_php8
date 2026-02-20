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
<title>Supercanal</title>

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
	<div class="expediente">Supercanal S.A. vs. Municipalidad de Luj&aacute;n de Cuyo s. Acci&oacute;n inconstitucionalidad</div>
	<div class="fecha">29/11/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Primera, Mendoza </div>
		
	<div id="ediOrigen">
	
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1547/19</span></p>	
			<div class="sumarios">
				<h4>Exenciones - Derecho de ocupaci&oacute;n y utilizaci&oacute;n de los espacios de dominio p&uacute;blico - Declaraci&oacute;n de inconstitucionalidad - Art. 39, Ley 19798 - Pto. 1, Planilla Anexa, Cap&iacute;tulo VIII, Ordenanza 12181/2014 de la Municipalidad de Luj&aacute;n de Cuyo</h4>
				<p>Se declara la inconstitucionalidad del pto. 1, Planilla Anexa, Cap&iacute;tulo VIII, Ordenanza 12181/2014 de la Municipalidad de Luj&aacute;n de Cuyo - Tarifaria para el a&ntilde;o 2015; pues, se advierte que fija un monto a pagarse en forma aut&oacute;noma en concepto de derecho de ocupaci&oacute;n del espacio p&uacute;blico, a cuyo efecto remite a los rubros de actividades especificados en otra norma entre los que aparece contemplado al que se dedica la empresa actora en el municipio demandado, prestadora del servicio de tv por circuito cerrado, contradiciendo la exenci&oacute;n establecida por el art. 39, Ley 19798, que contin&uacute;a vigente a pesar de las modificaciones legislativas ocurridas en la materia.</p>
		  </div>				
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
<p>&nbsp;<br><b>Fallo</b></p>
<p>En Mendoza, a los veintinueve d&iacute;as del mes de noviembre del a&ntilde;o dos mil dieciocho, reunida la Sala Primera de la Excma. Suprema Corte de Justicia, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva la causa N&deg; 13-03612846-6, caratulada: "SUPERCANAL S.A. C/ MUNICIPALIDAD DE LUJ&Aacute;N DE CUYO S/ ACC. INC.".</p>
<p>Conforme lo decretado a fs. 138, se deja constancia del orden de estudio efectuado en la causa para el tratamiento de las cuestiones por parte de los Se&ntilde;ores Ministros del Tribunal: primero: Dr. Pedro J. LLORENTE; segundo: Dr. Julio R. G&Oacute;MEZ y tercero: Dr. Dalmiro F. GARAY CUELI.</p>
<p>ANTECEDENTES:</p>
<p>A fs. 8/14 vta., se presenta SUPERCANAL S.A., a trav&eacute;s de su apoderado, quien demanda a la Municipalidad de Luj&aacute;n de Cuyo, con la pretensi&oacute;n de que se declare la inconstitucionalidad del art. 16 de su Ordenanza -Tarifaria- N&deg; 12.181/14 (B.O. 13/02/2015), en cuanto estableci&oacute; para el a&ntilde;o 2015 los Derechos de Ocupaci&oacute;n o Utilizaci&oacute;n del Espacio de Dominio P&uacute;blico.</p>
<p>A fs. 51/53 vta., contesta la demandada directa y a fs. 57/59 lo hace Fiscal&iacute;a de Estado. Luego de producida la prueba se agregaron los alegatos de las partes a fs. 117/131.</p>
<p>A fs. 133/134vta., dictamina el Procurador General, quien propicia que se haga lugar a la demanda.</p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
<p>PRIMERA CUESTION: &iquest;Es procedente la acci&oacute;n de inconstitucionalidad interpuesta?</p>
<p>SEGUNDA CUESTION: En su caso, &iquest;qu&eacute; soluci&oacute;n corresponde?</p>
<p>TERCERA CUESTION: Pronunciamiento sobre costas.</p>
<p>A LA PRIMERA CUESTI&Oacute;N, EL DR. PEDRO J. LLORENTE, DIJO:</p>
<p>I.- RELACI&Oacute;N SUSCINTA DE LAS CUESTIONES PLANTEADAS.</p>
<p>1) Posici&oacute;n de la actora.</p>
<p>A fs. 8/14 vta., se presenta SUPERCANAL S.A., a trav&eacute;s de su apoderado, quien demanda a la Municipalidad de Luj&aacute;n de Cuyo, con la pretensi&oacute;n que m&aacute;s arriba se describi&oacute;. Al respecto y m&aacute;s concretamente, transcribe la norma contenida en la planilla a la que remite el art. 16 de la Ordenanza Tarifaria en cuesti&oacute;n, que cuantifica el tributo del siguiente modo: "Por l&iacute;neas a&eacute;reas o subterr&aacute;neas de transmisi&oacute;n telef&oacute;nica, telegr&aacute;fica, de radio, m&uacute;sica, televisi&oacute;n, etc., por cada 100 metros de cable, abonar&aacute;n anualmente...30 U.T.".</p>
<p>Manifiesta ser licenciataria de un sistema de televisi&oacute;n por circuito cerrado que opera dentro del territorio municipal de la demandada, respecto de la cual se le pretende cobrar un tributo de orden local a trav&eacute;s de la normativa que aqu&iacute; impugna. M&aacute;s espec&iacute;ficamente, refiere ser beneficiaria de exenci&oacute;n que se encuentra receptada en el art. 39 de la Ley N&deg; 19798 de Telecomunicaciones, que expresamente se refiere a la ocupaci&oacute;n de espacio p&uacute;blico, tanto a&eacute;reo, del suelo y el subsuelo, de manera temporaria o permanente, a los fines de la prestaci&oacute;n del servicio que califica de p&uacute;blico, relativo a las telecomunicaciones y que incluye la informaci&oacute;n enviada a trav&eacute;s de se&ntilde;ales de televisi&oacute;n que su empresa transmite.</p>
<p>Realiza un an&aacute;lisis normativo, respecto del cual concluye que la exenci&oacute;n invocada se encuentra vigente, luego de las sucesivas modificaciones de la mencionada ley. Cita antecedentes jurisprudenciales relativos a similares impugnaciones realizadas en a&ntilde;os anteriores, y expresa que la norma aqu&iacute; cuestionada viola el principio de jerarqu&iacute;a constitucional, su derecho de propiedad, la libertad de prensa, la igualdad ante la ley y el r&eacute;gimen de los establecimientos de utilidad nacional.</p>
<p>Explica que la violaci&oacute;n de su derecho de propiedad se produce al no permitirle gozar de la exenci&oacute;n impositiva dispuesta por una ley nacional; con lo cual tambi&eacute;n se contradice el principio de jerarqu&iacute;a constitucional contenido en el art. 75, inciso 30 de la C.N., en cuanto se afecta la legislaci&oacute;n nacional en lo relativo a los servicios que presta.</p>
<p>Invoca jurisprudencia, funda en derecho, ofrece prueba y formula reserva del caso federal.</p>
<p>2) Posici&oacute;n del Municipio demandado.</p>
<p>A fs. 51/53 vta., se presenta el Municipio demandado a trav&eacute;s de su apoderado, quien solicita el rechazo de la demanda dado que la norma cuestionada no hace m&aacute;s que replicar lo que ya se encuentra previsto en la Ordenanza Tarifaria N&deg; 304/1988 que no ha sido cuestionada por la aqu&iacute; actora, por lo cual la acci&oacute;n resulta a todas luces extempor&aacute;nea a la luz de lo previsto en el art. 223, inc. I del C.P.C. Asimismo, agrega que la accionante parece desconocer la normas de aplicaci&oacute;n y, en definitiva, niega la existencia de norma alguna que grave el uso del espacio &aacute;ereo destinado a la radiodifusi&oacute;n, por lo cual concluye que no existe violaci&oacute;n a cualquier otra normativa, como se denuncia en la demanda.</p>
<p>Funda en derecho, ofrece prueba y solicita el rechazo de la demanda con costas.</p>
<p>3) Posici&oacute;n de Fiscal&iacute;a de Estado.</p>
<p>A fs. 57/59, se hace parte Fiscal&iacute;a de Estado a trav&eacute;s de su Sub-Directora de Asuntos Judiciales, quien afirma que la accionante carece de inter&eacute;s actual en la acci&oacute;n planteada, ya que la demandada directa al contestar demanda ha expresado que no cobra ni ha cobrado a la interesada por el tributo en cuesti&oacute;n, de lo cual concluye que el art. 16 de la Ordenanza N&deg; 12.181/2014 aqu&iacute; impugnado, no le es aplicable. Ofrece prueba, funda en derecho y solicita el rechazo de la demanda con costas.</p>
<p>4) Dictamen del Procurador General del Tribunal.</p>
<p>A fs. 133/134 vta., emite dictamen Procuraci&oacute;n General, a trav&eacute;s de su Fiscal Adjunto Civil, quien propicia que se haga lugar a la demanda. Luego de analizar las constancias de la causa y de distinguir las caracter&iacute;sticas de este tipo de acci&oacute;n respecto de otras, concluye de tal modo, en orden a la temporalidad de la acci&oacute;n dado su c&oacute;mputo desde la norma impugnada que modifica el hecho imponible y que establece tanto la base imponible como la al&iacute;cuota a abonar en su relaci&oacute;n. Asimismo, en cuanto al fondo, explica que conforme la redacci&oacute;n concreta de la norma impugnada existe la posibilidad de exigir el tributo a la actora, en contradicci&oacute;n con la exenci&oacute;n tributaria vigente que la beneficia.</p>
<p>II. PRUEBA RENDIDA.</p>
<p>Se encuentra incorporada las siguientes pruebas:</p>
<p>1) Instrumental.</p>
<p>* Constancia de inscripci&oacute;n fiscal de la actora (fs. 7).</p>
<p>* Copia certificada de la Ordenanza N&deg; 304-88 emanada de la demandada directa y de su modificatoria (fs. 82/94).</p>
<p>* Expedientes administrativos N&deg; 3588-2005 y 2850-S-98, venidos a efectos probatorios, conforme constancias de fs. 98.</p>
<p>* Copia certificada de las Planillas Anexas a la Ordenanza N&deg; 12.181/2014 (fs. 140/163).</p>
<p>2) Informativa.</p>
<p>* Emanada del Ente Nacional de Comunicaciones, en que se informa que la actora es titular de una Licencia &Uacute;nica de Servicios de Telecomunicaciones con registro del Servicio de Radiodifusi&oacute;n por Suscripci&oacute;n mediante v&iacute;nculo f&iacute;sico en la localidad de Luj&aacute;n de Cuyo (fs. 107/108).</p>
<p>III. SOLUCION DEL CASO.</p>
<p>Atento a las cuestiones planteadas en esta acci&oacute;n, corresponde resolver si la norma contenida en el art. 16 de la Ordenanza Municipal N&deg; 12.181/2014 Tarifaria del A&ntilde;o 2015 (B.O. 13/02/2015), es constitucional o no conforme las impugnaciones formuladas por la parte actora.</p>
<p>1. Corresponde en primer t&eacute;rmino analizar, desde el punto de vista formal, el aspecto temporal de la acci&oacute;n deducida, en tanto tiene dicho este Tribunal en forma reiterada que la temporaneidad del planteo es un presupuesto de procedibilidad que puede y debe ser ponderado incluso de oficio, desde que el plazo en cuesti&oacute;n no es disponible por las partes y, por tanto, a&uacute;n ante el silencio de la accionada al respecto, no se subsana el vicio de la interposici&oacute;n tard&iacute;a (L.S. 276-20; 243-479; 438-41 y 67, entre otros).</p>
<p>En tal sentido, la normativa aplicable a los efectos de resolver dicha cuesti&oacute;n es, en primer t&eacute;rmino el art. 223 del C.P.C. que establece que si la acci&oacute;n es deducida por el Fiscal de Estado, debe interponerse dentro del plazo de un mes desde la fecha de la vigencia de la ley o norma general que se impugne, conforme all&iacute; se detalla, en cambio, cuando se trata de un particular la acci&oacute;n debe deducirse dentro del plazo de un mes desde el d&iacute;a en el cual la norma afecte el inter&eacute;s del accionante, momento que, seg&uacute;n el caso, puede ser coincidente o no con la vigencia de la norma impugnada. Actualmente, similar redacci&oacute;n se mantiene en el art&iacute;culo 227 del nuevo C.P.C.C.yT., vigente desde el 01/02/2018 (cfr. su art. 374).</p>
<p>En relaci&oacute;n a ello, la demandada plantea la falta de inter&eacute;s de la accionante dado que no ha cuestionado la oportuna creaci&oacute;n del tributo en la esfera municipal, sino tan s&oacute;lo su tarifaci&oacute;n anual. Al respecto, ante similar planteo, este Tribunal tuvo oportunidad de recordar en la sentencia registrada en el L.S. 557-124, entre la misma actora y la Municipalidad de Las Heras, que esta Sala tiene dicho que cuando se trata de una obligaci&oacute;n tributaria de exigibilidad anual el pago de tributos anteriores no importa el reconocimiento de su constitucionalidad, ya que si bien el sometimiento del interesado a un r&eacute;gimen jur&iacute;dico sin reserva expresa impide su ulterior impugnaci&oacute;n, esta tesis s&oacute;lo es correcta si se la reduce a sus justos l&iacute;mites y no puede ser aplicada indiscriminadamente, por lo que el acatamiento de la ordenanza en los per&iacute;odos anteriores no impide su ulterior impugnaci&oacute;n (in re n&deg; 84.419 "Supercanal S.A. c/ Municipalidad de Luj&aacute;n de Cuyo", sentencia del 28/11/2008, registrada en L.S. 395-46).</p>
<p>Asimismo, ello se vincula con el correcto c&oacute;mputo del plazo del art. 223, inc. 2 del C.P.C. (similar al actual art. 227 inc. II del C.P.C.C.yT.), desde la publicaci&oacute;n oficial de la ordenanza que (no crea la gabela pero modifica el hecho imponible y establece tanto la base imponible como la al&iacute;cuota del tributo (L.S. 441-149 in re "Metropoli", L.S. 445-154 in re "Chretien").</p>
<p>En el caso, no caben dudas que el plazo mensual para interponer la acci&oacute;n, debe computarse desde la entrada en vigencia de la norma impugnada, que fue publicada en el Bolet&iacute;n Oficial el d&iacute;a 13/02/2015, con lo cual la demanda interpuesta el d&iacute;a 11/03/015, se encuentra a todas luces dentro del plazo legal arriba mencionado, contado conforme lo dispuesto en los arts. 5 y 6 del C.C.C.N.</p>
<p>En raz&oacute;n de lo anterior, y en consonancia con lo advertido por Procuraci&oacute;n General en su dictamen, las defensas de &iacute;ndole formal planteadas por la demandada deben desestimarse.</p>
<p>2. En orden a la cuesti&oacute;n sustancial involucrada en esta causa, en primer t&eacute;rmino se advierte que la exenci&oacute;n invocada por la actora a&uacute;n se encuentra vigente, tal como tuvo oportunidad de advertir este Tribunal en fallo registrado en el L.S. 488-117 in re "Arlink" (sent. Del 29/09/2015), con cita de jurisprudencia de la Corte Federal, acerca de la subsistencia y alcance material de la exenci&oacute;n tributaria establecida en el art. 39 de la Ley de Telecomunicaciones N&deg; 19798. Asimismo, de igual modo se concluy&oacute; luego en sentencia del 20/02/2017, reca&iacute;da en causa N&deg; 13-02121501-9, entre las mismas partes, as&iacute; como m&aacute;s cercano en el tiempo en sentencia del 17/05/2017, reca&iacute;da en causa N&deg; 13-03790248-3 in re "Telmex".</p>
<p>En el &uacute;ltimo precedente mencionado, se record&oacute; que las empresas del servicio de telecomunicaciones: radiodifusi&oacute;n, telefon&iacute;a, televisi&oacute;n por cable, satelital, etc&eacute;tera, ya sea que se trate de empresas privadas o estatales pueden prevalerse de la exenci&oacute;n prevista en la norma nacional mencionada, es decir que las mismas deben considerarse incluidas en el &aacute;mbito de protecci&oacute;n otorgado por una norma federal y por ende los municipios no tienen facultad para gravar la ocupaci&oacute;n de espacios p&uacute;blicos municipales con cables, ca&ntilde;os y otras instalaciones a&eacute;reas o subterr&aacute;neas destinadas a tales servicios (L.S. 378-108; 401-236; 416-94 y 140; 438-128, entre otros).</p>
<p>Luego, se observ&oacute; la expresa remisi&oacute;n a la Ley N&deg; 19798 que efect&uacute;a en su art. 5 la Ley N&deg; 26522 denominada de "Servicios Comunicaci&oacute;n Audiovisual". Asimismo, esta &uacute;ltima deroga -y sustituye- la Ley N&deg; 22285 de Radiodifusi&oacute;n (art. 164) y en su art. 163 expresamente se dispone: "Limitaciones: Las jurisdicciones provinciales, la Ciudad Aut&oacute;noma de Buenos Aires y las municipalidades no podr&aacute;n imponer condiciones de funcionamiento y grav&aacute;menes especiales que dificulten la prestaci&oacute;n de los servicios reglados por la presente ley, sin perjuicio de sus propias competencias".</p>
<p>En relaci&oacute;n a lo anterior, se advierte que la Ley N&deg; 27078 denominada "Argentina Digital" dispone en su art. 89: "La Ley 19798 y sus modificatorias s&oacute;lo subsistir&aacute; respecto de aquellas disposiciones que no se opongan a las previsiones de la presente ley". De la atenta lectura de su articulado no se observa que se haya dispuesto la eliminaci&oacute;n de la exenci&oacute;n establecida en el art. 39 de la Ley N&deg; 19798, sin perjuicio de que en su T&iacute;tulo VI se refiere a precios, tarifas y grav&aacute;menes que deban en su caso abonarse a la autoridad nacional de aplicaci&oacute;n de tal ley, as&iacute; como los que deber&aacute;n abonarse cuando se trate de "establecer sistemas y estaciones de telecomunicaciones no abiertos a la correspondencia p&uacute;blica" (art. 52).</p>
<p>Por &uacute;ltimo en el tiempo, se dict&oacute; el D.N.U. N&deg; 267/2015 de fecha 29/12/2015 (B.O. 04/01/2016), cuya validez fue declarada por el Congreso Nacional (Res. s/n del 06/04/2016 de la H.C.D.), que produjo modificaciones en el articulado de las leyes arriba mencionadas, sin embargo, en nada modific&oacute; las normas aqu&iacute; citadas, lo cual corrobora la vigencia de la exenci&oacute;n invocada.</p>
<p>Por lo anterior, se concluye que la exenci&oacute;n invocada por la actora contin&uacute;a vigente.</p>
<p>3. Ahora bien, a los fines de resolver esta acci&oacute;n, debe tenerse presente que la declaraci&oacute;n de inconstitucionalidad que con su ejercicio se pretende, constituye un acto de la m&aacute;xima gravedad institucional, por lo que el agravio debe aparecer de una manera clara, ostensible, afectar seria y gravemente el ordenamiento jur&iacute;dico, raz&oacute;n por la cual constituye una medida restrictiva de car&aacute;cter excepcional, y procedente s&oacute;lo ante la evidencia del da&ntilde;o producido a los derechos y a las garant&iacute;as de tal nivel (L.S. 285-102). Es que el ejercicio del control de constitucionalidad de la normativa cuestionada constituye sin dudas la tarea m&aacute;s delicada pero la m&aacute;s propia del Poder Judicial, por cuanto al mismo se le ha encomendado la funci&oacute;n de la efectiva declaraci&oacute;n y aplicaci&oacute;n del derecho en el caso concreto. Lo expuesto pone en evidencia la necesidad de extremar la prudencia, como valor por excelencia, en el an&aacute;lisis y resoluci&oacute;n del caso tra&iacute;do a estudio, por cuanto la declaraci&oacute;n de inconstitucionalidad de una ley es la &uacute;ltima ratio a la que debe recurrir el juzgador (L.S. 359-152; L.S. 387-48), sin que sea procedente cuando sea posible, como en el caso, armonizar dos normas aparentemente en pugna, en que el conflicto no es tal, ya que puede superarse mediante una intepretaci&oacute;n arm&oacute;nica de las mismas, debiendo interpretarse siempre evitando darles un sentido que ponga en contradicci&oacute;n sus disposiciones y, en su lugar, corresponde adoptar como verdadero el que las concilie y deje a todas con valor y efecto (Fallos 301:46; L.S. 293-221; 335-54).</p>
<p>A los mencionados efectos, en concreto, los textos normativos impugnados de inconstitucionalidad, establecen:</p>
<p>Ordenanza N&deg; 12.181/2014 de Luj&aacute;n de Cuyo, Tarifaria para el a&ntilde;o 2015, que en su art&iacute;culo 16 establece: "Por los derechos de uso del espacio a&eacute;reo, de piso y ocupaci&oacute;n de la v&iacute;a p&uacute;blica y/o lugares p&uacute;blicos, deber&aacute;n abonar los valores que surjan de las unidades tributarias y/o porcentajes establecidos en la Planilla Anexa al presente Cap&iacute;tulo, sin perjuicio de los dem&aacute;s derechos que deban tributar".</p>
<p>En la parte pertinente del Anexo de esta &uacute;ltima norma, relativa a su Cap&iacute;tulo VIII sobre Derechos de Ocupaci&oacute;n o Utilizaci&oacute;n de espacios de dominio p&uacute;blico, al que la misma remite, se establece: "Est&aacute;n sujetos al Pago de derechos de uso del espacio a&eacute;reo, de piso y ocupaci&oacute;n de la v&iacute;a p&uacute;blica y/o lugares p&uacute;blicos, sin perjuicio de los dem&aacute;s derechos que deban tributar, los siguientes conceptos: 1- Por l&iacute;neas a&eacute;reas o subterr&aacute;neas de transmisi&oacute;n telef&oacute;nica, telegr&aacute;fica, de radio, m&uacute;sica, televisi&oacute;n, etc., por cada 100 metros de cable, abonar&aacute;n anualmente 30 U.T..." (v. fs. 157 vta.).</p>
<p>De la lectura de tal texto normativo, especialmente de la planilla anexa a la que remite el art. 16 de la Ordenanza Tarifaria en an&aacute;lisis, se advierte claramente una redacci&oacute;n de amplio alcance que incluye la tributaci&oacute;n por ocupaci&oacute;n del espacio p&uacute;blico con cables o l&iacute;neas &aacute;reas de transmisi&oacute;n de televisi&oacute;n, justamente, el rubro respecto del cual la actora es licenciataria en una de sus modalidades, y por el cual ha ocurrido a esta instancia jurisdiccional a los efectos del control de constitucionalidad que tiene asignado este Tribunal en el art. 144, inciso 3&deg; de la Constituci&oacute;n Provincial.</p>
<p>En an&aacute;logo sentido a lo resuelto recientemente por esta Sala en una causa con similar objeto (sent. del d&iacute;a 29/08/2018 en expediente CUIJ N&deg; 13-04083601-7, en que la aqu&iacute; actora demand&oacute; a la Municipalidad de Las Heras), se advierte que la norma cuestionada fija un monto a pagarse en forma aut&oacute;noma en concepto de derecho de ocupaci&oacute;n del espacio p&uacute;blico, a cuyo efecto remite a los rubros de actividades especificados en otra norma entre los que aparece contemplado al que se dedica la empresa actora, prestadora del servicio de tv por circuito cerrado. Como puede advertirse, en el caso, la deficiente t&eacute;cnica legislativa detectada, si bien conlleva una mayor labor interpretativa, ello no obsta a la dilucidaci&oacute;n del verdadero alcance de la voluntad municipal expresada en tales normas que aqu&iacute; fueron impugnadas y que contradicen la exenci&oacute;n arriba mencionada.</p>
<p>En raz&oacute;n de lo anterior, el presente caso guarda analog&iacute;a con aquellos precedentes en que con fundamentos similares a los aqu&iacute; invocados por la actora, respecto de la exenci&oacute;n tributaria dispuesta en el art. 39 de la Ley N&deg; 19798, se hizo lugar a la demanda de declaraci&oacute;n de inconstitucionalidad del tributo cuestionado (v. entre otros: L.S. 295-28; 296-265; 333-156; 341-180; 350-69, 374-211, 395-238; especialmente, el resuelto 19/09/2018 por la Sala II de este Tribunal entre las mismas partes, respecto de la Ordenanza Tarifaria del a&ntilde;o 2016, en expte. CUIJ N&deg; 13-03884744-3).</p>
<p>Por todo ello, y si mis distinguidos colegas de Sala comparten la soluci&oacute;n propuesta, corresponde hacer lugar a la demanda.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n, los Dres. G&Oacute;MEZ y GARAY CUELI, adhieren al voto que antecede.</p>
<p>A LA SEGUNDA CUESTI&Oacute;N, EL DR. PEDRO J. LLORENTE, DIJO:</p>
<p>Atento a como ha sido votada y resuelta la cuesti&oacute;n anterior corresponde hacer lugar a la acci&oacute;n deducida por Supercanal S.A. y, en su consecuencia, declarar la inconstitucionalidad del Punto 1 de la Planilla Anexa al Cap&iacute;tulo VIII de la Ordenanza N&deg; 12.181/2014 Tarifaria para el a&ntilde;o 2015 del Municipio demandado, en cuanto establece un canon por la ocupaci&oacute;n o utilizaci&oacute;n de espacios de dominio p&uacute;blico en relaci&oacute;n a la actividad desarrollada por la aqu&iacute; actora, respecto de quien resulta inaplicable tal norma por los fundamentos arriba expresados.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n los Dres. G&Oacute;MEZ Y GARAY CUELI adhieren al voto que antecede.</p>
<p>A LA TERCERA CUESTI&Oacute;N, EL DR. PEDRO J. LLORENTE, DIJO:</p>
<p>Atento como han sido votadas y resueltas las cuestiones anteriores, las costas del proceso se impondr&aacute;n a la parte demandada vencida (art. 36 del C.P.C.).</p>
<p>Conforme lo reclamado por la empresa actora en su escrito de demanda, la pretensi&oacute;n ejercida carece de apreciaci&oacute;n pecuniaria directa, por lo que la regulaci&oacute;n de honorarios debe practicarse de conformidad con lo establecido por el art. 10 de la Ley N&deg; 3641. Dentro de las pautas de la referida norma se tienen en cuenta: los argumentos expresados por las partes en sus respectivos escritos de traba del litigio (fs. 8/14 vta., 51/53 vta. y 57/59), como en los alegatos (fs. 117/131); que s&oacute;lo se introdujo prueba instrumental e informativa; la duraci&oacute;n del proceso iniciado en marzo de 2015; que existen varios precedentes que resuelven la cuesti&oacute;n litigiosa y diversas causas similares que tramitaron ante este Tribunal; asimismo, se pondera la efectiva labor desplegada por los profesionales intervinientes y la materia constitucional involucrada en esta acci&oacute;n; por todo lo cual se considera justo y equitativo fijar en $ 36.000 el patrocinio de la parte ganadora, sin perjuicio de lo que corresponde regular al mandatario.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n, los Dres. G&Oacute;MEZ y GARAY CUELI, adhieren al voto que antecede.</p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS:</p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente la Sala Primera de la Excma. Suprema Corte de Justicia, fallando en definitiva,</p>
<p>RESUELVE:</p>
<p>1) Hacer lugar a la acci&oacute;n deducida, a fs. 8/14 vta., por Supercanal S.A. y, en consecuencia, declarar la inconstitucionalidad del Punto 1 de la Planilla Anexa al Cap&iacute;tulo VIII de la Ordenanza N&deg; 12.181/2014 Tarifaria para el a&ntilde;o 2015 del Municipio demandado, conforme lo expresado en la Segunda Cuesti&oacute;n.</p>
<p>2) Imponer las costas del proceso a la parte demandada vencida (art. 36 del C.P.C.C.yT.).</p>
<p>3) Regular los honorarios por la acci&oacute;n principal, del siguiente modo: Dr. Agust&iacute;n PALACIOS, en la suma de pesos SEIS MIL ($ 6.000); Dr. Carlos F. WEIGANDT, en la suma de pesos DOCE MIL ($ 12.000) y Dr. Alfredo A. BISERO PARATZ, en la suma de pesos TREINTA MIL ($ 30.000) (Arts. 10, 31 y ccs. de Ley N&deg; 3641, as&iacute; como art. 33 inc. III del C.P.C.C.yT.).</p>
<p>4) Regular los honorarios diferidos a fs. 48/49 vta., en la resoluci&oacute;n de rechazo de la medida cautelar, del siguiente modo: Dr. Miguel A. RISSO PATRON, en la suma de pesos SEIS MIL ($ 6.000); Dr. Husa&iacute;n HADID, en la suma de pesos CUATRO MIL ($ 4.000); Dr. Luis G. GARCIA GARAVANO, en la suma de pesos CUATRO MIL ($ 4.000); Dra. Alicia L&Oacute;PEZ, en la suma de pesos CUATRO MIL ($ 4.000); Dr. Carlos F. WEIGANDT, en la suma de pesos OCHO MIL CUATROCIENTOS ($ 8.400) y Dr. Agust&iacute;n PALACIOS, en la suma de pesos CUATRO MIL DOSCIENTOS ($ 4.200) (Arts. 3, 9 inc. A, 13, 31 y ccs. de Ley N&deg; 3641).</p>
<p>5) D&eacute;se intervenci&oacute;n a Caja Forense.</p>
<p>6) Oportunamente ARCH&Iacute;VESE.</p>
<p>Notif&iacute;quese.</p>
<p>DR. PEDRO JORGE LLORENTE - DR. JULIO RAMON GOMEZ - DR. DALMIRO FABI&Aacute;N GARAY CUELI</p>
<p>&nbsp;/p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
