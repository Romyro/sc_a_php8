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
<title>Modica</title>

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
	<div class="expediente">M&oacute;dica S.A. vs. Administraci&oacute;n Tributaria Mendoza (ATM) s. Acci&oacute;n procesal administrativa</div>
	<div class="fecha">04/12/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">		
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 1611/19</span></p>	
			<div class="sumarios">
				<h4>Sanci&oacute;n administrativa - Multa - Clausura del local comercial - Factura comercial - Inc. b, art. 313, C&oacute;digo Fiscal de Mendoza - Arts. 7 y 12, Resoluci&oacute;n General 52/2004 de la Direcci&oacute;n General de Rentas de Mendoza</h4>
				<p>No se hace lugar a la acci&oacute;n procesal administrativa entablada por la firma actora a fin de que se declare la nulidad de las resoluciones de la Administraci&oacute;n Tributaria Mendoza por las que se dispuso la clausura de su local por 4 d&iacute;as corridos y una multa de 3.000 pesos por infringir el inc. b, art. 313, C&oacute;digo Fiscal de Mendoza e incumplir los arts. 7 y 12, Resoluci&oacute;n General 52/2004 de la Direcci&oacute;n General de Rentas; pues, estando la infracci&oacute;n constatada prevista por la normativa vigente y la sanci&oacute;n dentro de los l&iacute;mites a los que habilita la ley aplicable, su car&aacute;cter formal y, con ello, la relaci&oacute;n de mediatez que se formula respecto de un efectivo y concreto da&ntilde;o al erario p&uacute;blico, en modo alguno altera la legitimidad de la sanci&oacute;n, ya que su gravedad radica en haberse detectado un establecimiento comercial abierto al p&uacute;blico, sin contar con ning&uacute;n tipo de talonario de facturas u otro comprobante fiscal que permitiera registrar las ventas de mercader&iacute;as exhibidas; adem&aacute;s, se advierte que el proceso administrativo ha respetado las instancias previstas por la ley adjetiva y el contribuyente ha tenido oportunidad de realizar el descargo y ofrecer la prueba que consider&oacute; pertinente, la que fue oportunamente valorada.</p>
		  </div>				
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

	
		
<div id="texto" class="datos">
	<p>&nbsp;<br><b>Fallo</b></p>
	<p>En Mendoza, a los cuatro d&iacute;as del mes de diciembre del a&ntilde;o dos mil dieciocho, reunida la Sala Segunda de la Excelent&iacute;sima Suprema Corte de Justicia en acuerdo ordinario, tom&oacute; en consideraci&oacute;n para dictar sentencia definitiva en la causa N&deg; 13-4166162-8 caratulado "M&oacute;dica S.A. c/ Administraci&oacute;n Tributaria Mendoza (A.T.M.) c/ Acci&oacute;n Procesal Administrativa"</p>
<p>De conformidad con lo establecido en los arts. 140 y 141 del C.P.C. y Acordada N&deg; 5845, a fs. 92 qued&oacute; establecido el siguiente orden de votaci&oacute;n de la causa por parte de los Se&ntilde;ores Ministros del Tribunal: primero Dr. MARIO D. ADARO; segundo Dr. JOS&Eacute; V. VALERIO y tercero Dr. OMAR A. PALERMO.</p>
<p>ANTECEDENTES:</p>
<p>A fs. 9/19 la firma M&oacute;dica S.A. deduce acci&oacute;n procesal administrativa a fin de que se declare la nulidad de la Resoluci&oacute;n del Director General de A.T.M. N&deg; 66/17, que ratifica la Resoluci&oacute;n 699/2014, por la que se dispuso la aplicaci&oacute;n de las sanciones de clausura por 4 (cuatro) d&iacute;as corridos, con m&aacute;s una multa de pesos tres mil ($ 3.000.-).</p>
<p>A fs. 37 se admite la acci&oacute;n interpuesta y se ordena correr traslado de la demanda a la Administraci&oacute;n Tributaria Mendoza y al Fiscal de Estado.</p>
<p>A fs. 44/53 contesta la demandada directa, solicitando el rechazo de la demanda con costas y a fs. 57/62 Fiscal&iacute;a de Estado se pronuncia en igual sentido. Citan jurisprudencia. Ofrecen prueba. Fundan en Derecho.</p>
<p>Admitidas las pruebas ofrecidas y agregados los alegatos presentados por las partes, a fs. 87/89 corre incorporado el dictamen del Sr. Fiscal Adjunto de Procuraci&oacute;n General, quien propicia que se desestime la demanda.</p>
<p>A fs. 91 se llama al Acuerdo para sentencia.</p>
<p>De conformidad con lo establecido por el art. 160 de la Constituci&oacute;n de la Provincia, esta Sala se plantea las siguientes cuestiones a resolver:</p>
<p>PRIMERA: &iquest;Es procedente la acci&oacute;n procesal administrativa interpuesta?</p>
<p>SEGUNDA: En su caso, qu&eacute; soluci&oacute;n corresponde?</p>
<p>TERCERA: Pronunciamiento sobre costas.</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N EL DR. MARIO ADARO DIJO:</p>
<p>I.- RELACI&Oacute;N SUCINTA DE LAS CUESTIONES PLANTEADAS </p>
<p>1.- La firma M&oacute;dica S.A. deduce acci&oacute;n procesal administrativa a los efectos de que se declare la nulidad de la Resoluci&oacute;n N&deg; 699/14 por la cual se dispuso la aplicaci&oacute;n de las sanciones de clausura por cuatro d&iacute;as corridos con m&aacute;s la multa pecuniaria de $ 3.000, en tanto fue considerado dentro de la infracci&oacute;n prevista por el art. 313 inciso b y el incumplimiento de los arts. 7 y 12 de la Resoluci&oacute;n General 52/04, y de la Resoluci&oacute;n Administrativa N&deg; 66/17.</p>
<p>Refiere que dicha sanci&oacute;n se ha impuesto sin hacerse un adecuado an&aacute;lisis de los hechos y el derecho, omiti&eacute;ndose la producci&oacute;n de las pruebas ofrecidas por su parte, dict&aacute;ndose un acto administrativo que deber&iacute;a hacerse efectivo de inmediato sin reconocer el efecto suspensivo del recurso interpuesto, vulnerando de este modo su derecho de defensa.</p>
<p>Igualmente agrega que la demandada ha omitido la constataci&oacute;n de modo fehaciente de las ventas que alega se realizaron o la prestaci&oacute;n de servicios a la que refiere el acta.</p>
<p>Expone que el d&iacute;a s&aacute;bado 19 de agosto de 2014 se confecciona un acta de constataci&oacute;n por la comisi&oacute;n de la infracci&oacute;n dispuesta en el art. 313 inc. b por no tener facturas o documentos equivalentes en uso o disponibles en el establecimiento para sus ventas, locaci&oacute;n, o prestaci&oacute;n de servicios, en oportunidad de encontrarse el local abierto al p&uacute;blico consumidor o tercero particular; y que mediante Resoluci&oacute;n 366/14 se resolvi&oacute; aplicar las sanciones que hoy se cuestionan. Detalla que el 12/11/2015 interpone recurso previsto por el 316 bis del C&oacute;digo Fiscal vigente y &eacute;ste fue rechazado por la Resoluci&oacute;n General 66/17. Respecto de esta &uacute;ltima resoluci&oacute;n expresa que es confusa, toda vez que refiere a una clausura de "seis (4) d&iacute;as de clausura".</p>
<p>Endilga a la Resoluci&oacute;n 66/17 falta de fundamentaci&oacute;n desde que all&iacute; se consigna que vende sin facturero pero no se constata ninguna venta, haciendo, adem&aacute;s, caso omiso a las pruebas presentadas, de las que entiende se encontraba acreditado que en el local en cuesti&oacute;n no se realizaban ventas al p&uacute;blico sino que se utilizaba como dep&oacute;sito para la casa matriz, ya que dicho local se encontraba en tr&aacute;mite la habilitaci&oacute;n municipal para poder realizar las ventas al p&uacute;blico.</p>
<p>Solicita que ante la Resoluci&oacute;n N&deg; 66/17 por la cual se dispone hacer efectiva la sanci&oacute;n, toda vez que con ella se lesionan derechos y garant&iacute;as constitucionales y en caso de no obtener una respuesta favorable esa parte sufrir&iacute;a un perjuicio econ&oacute;mico concreto.</p>
<p>Ingresando en sus planteos respecto del fondo sostiene que el acta labrada por los actuantes al momento de fiscalizar la actividad no es un instrumento p&uacute;blico. Al respecto cita jurisprudencia y realiza algunas precisiones. Afirma que, aun considerando al acta de constataci&oacute;n como un instrumento p&uacute;blico, debe bastarse a si mismo, por la cual la falta de identificaci&oacute;n de todas las personas presentes o errores sustanciales en la forma de completarlo y enmendarlo, determina su conversi&oacute;n en un instrumento privado.</p>
<p>Al respecto agrega que en un proceso penal, cuyas reglas entiende aplicables a las sanciones tributarias por su naturaleza represiva, las actas para ser v&aacute;lidas requieren el cumplimiento de diversas exigencias, entre ellas, la presencia de no menos de dos testigos, la indicaci&oacute;n de la fecha, del nombre y apellido de las personas intervinientes, la firma de las mismas, etc. Respecto a la presencia de testigos, es preciso se&ntilde;alar que s&oacute;lo en casos excepcionales, pese a su ausencia se admite la validez de las mismas, pero con car&aacute;cter absolutamente restrictivo.</p>
<p>En otro orden de ideas refiere que las eventuales infracciones que se le endilgan son de car&aacute;cter formal.</p>
<p>Precisa que se reprime a su parte en tanto se considera que su conducta ha incurrido en la infracci&oacute;n prevista en el inciso b del art. 313 del C&oacute;digo Fiscal y se lo reprime aplic&aacute;ndole una sanci&oacute;n de la gravedad de la dispuesta por el art. 314 de la misma normativa, sin tener en cuenta lo alegado en oportunidad de ejercer la defensa en el sentido de que el local se encontraba en pleno proceso de habilitaci&oacute;n y que la mercader&iacute;a situada all&iacute; se encontraba en el mismo al s&oacute;lo efecto de su exhibici&oacute;n, de all&iacute; que todos los elementos y registros contables se encontraban en poder del asesor contable de la firma.</p>
<p>Expresa que el resolutivo atacado a fin de sustentar la sanci&oacute;n refiere a la Resoluci&oacute;n DGR 52/04, la que expresa que los registros contables deben permanecer a disposici&oacute;n de la Direcci&oacute;n General de Rentas en forma permanente en el establecimiento al que correspondan. Destaca que siendo la clausura una sanci&oacute;n de naturaleza penal, la misma no puede integrarse con una norma de rango inferior.</p>
<p>Por otra parte entiende que atento a la magnitud de la sanci&oacute;n, debe respetarse el precepto de responsabilidad de la infracci&oacute;n, a lo que a&ntilde;ade que no puede reducirse la hip&oacute;tesis de ilicitud solamente al aspecto material, dejando de lado la distinci&oacute;n entre el objetivo buscado por el responsable y el hecho consumado. A continuaci&oacute;n refiere que cuando el imputado prueba que la infracci&oacute;n enrostrada se encuentra originada en un error excusable, demostrando entonces que dicho comportamiento no se sustenta en una actitud negligente, no corresponder&iacute;a encuadrarlo en el patr&oacute;n de extrema gravedad castigado con la clausura.</p>
<p>Afirma que resulta de aplicaci&oacute;n el principio de insignificancia por el que se entiende que el tipo penal solo puede referirse a ataques a los bienes jur&iacute;dicos que alcancen cierta entidad, ello en tanto que los ataques de m&iacute;nima incidencia al bien jur&iacute;dico que se trata de asegurar, no puede ser objeto de pena.</p>
<p>Finalmente endilga al acto exceso de punici&oacute;n, reiterando al respecto que el local s&oacute;lo funciona como dep&oacute;sito y exhibici&oacute;n de mercader&iacute;as.</p>
<p>2.- La Administraci&oacute;n Tributaria Mendoza contesta solicitando el rechazo de la demanda.</p>
<p>Al respecto fundamenta que la actora pretende, luego de reconocer la violaci&oacute;n a la normativa vigente, la revocaci&oacute;n de las Resoluciones sancionatorias.</p>
<p>Precisa que en el expediente administrativo los inspectores de esa entidad constataron que en el local no hab&iacute;an talonarios de facturas tipo A o B, ni en uso, ni en blanco, ni usados, sin emitir comprobantes por las ventas que realiza. Ello en infracci&oacute;n de la Resoluci&oacute;n General N&deg; 52/04 de la Direcci&oacute;n General de Rentas. Explica que los funcionarios actuantes dejaron copia de la resoluci&oacute;n de clausura N&deg; 751/2013 y del boleto de pago de una multa, ambas aplicadas por una sanci&oacute;n anteriormente impuesta, agregando que de esta documentaci&oacute;n extrajeron los datos de la sanci&oacute;n anterior.</p>
<p>Indica que en su descargo la actora reconoce que no ten&iacute;a facturas de venta en su poder, argumentando que al no tener habilitaci&oacute;n municipal s&oacute;lo se exhib&iacute;an las motos pero no se vend&iacute;an. Destaca que en su primera presentaci&oacute;n el contribuyente no contradice el hecho y la infracci&oacute;n constatada. A&ntilde;ade que luego, en su recurso, efect&uacute;a una declaraci&oacute;n contradictoria con su defensa original desde que, seg&uacute;n entiende, reconoce su reincidencia cometida en su infracci&oacute;n a sus deberes formales, mencionando la clausura anterior en ese mismo local.</p>
<p>Resalta en relaci&oacute;n a la falta de fundamentaci&oacute;n alegada por la parte actora, que la sanci&oacute;n que se le endilga es la inobservancia de los deberes formales que imponen las normas tributarias y que m&aacute;s all&aacute; de las ventas que pudieran constatarse o no, es obligaci&oacute;n de todo contribuyente poseer en el local comprobantes de las facturas. A&ntilde;ade que dicha inobservancia, reiterada, afecta gravemente las facultades de verificaci&oacute;n y fiscalizaci&oacute;n del Fisco Provincial con el consecuente peligro de afectaci&oacute;n al erario p&uacute;blico.</p>
<p>Por otra parte sostiene que la sanci&oacute;n no se avizora irrazonable, puesto que la imposici&oacute;n ha respetado los par&aacute;metros dentro de los cuales pod&iacute;a tomar la decisi&oacute;n de la administraci&oacute;n. Refiere adem&aacute;s, a la equidad tributaria.</p>
<p>3.- A fs. 57/62 Fiscal&iacute;a de Estado contesta demanda alegando la improcedencia de la acci&oacute;n, al respecto refiere que en sede administrativa el accionante ha reconocido la falta que se le imputa, es decir, la falta de talonarios.</p>
<p>Asimismo expresa que la sociedad actora es una contribuyente remisa al cumplimiento de las obligaciones fiscales, toda vez que ya hab&iacute;a sido sancionada por el mismo motivo, por otra parte refiere que dicha sociedad acompa&ntilde;a el contrato de locaci&oacute;n del local donde se realiza la inspecci&oacute;n y en el mismo se indica que el objeto de la locaci&oacute;n es la venta de motos, repuestos y accesorios. Ese contrato estaba vigente al momento de labrarse la infracci&oacute;n.</p>
<p>En relaci&oacute;n a la naturaleza que ostenta el acta de constataci&oacute;n, resalta lo previsto por el art. 316 del CF.</p>
<p>Cita amplia jurisprudencia provincial y federal sobre los distintos aspectos de las defensas opuestas por la accionante.</p>
<p>4.- A fs. 87/89 el Fiscal Adjunto de la Procuraci&oacute;n General en su dictamen propugna el rechazo de la acci&oacute;n.</p>
<p>Refiere que la materialidad de la infracci&oacute;n resulta acreditada con el Acta de Infracci&oacute;n, en tanto la actora no aport&oacute; elemento probatorio alguno con aptitud suficiente para desvirtuar las constancias de aquella, reconociendo los hechos constatados y argumentando circunstancias que no la eximen de responsabilidad, sino que por el contrario refuerzan la tipicidad de la conducta del contribuyente que se encontraba utilizando el local comercial para desarrollar su actividad, venta de motos, con atenci&oacute;n al p&uacute;blico y personal destinado a tal fin.</p>
<p>Concluye que la sanci&oacute;n se corresponde a la infracci&oacute;n constatada y resulta de un procedimiento regular en el que el accionante tuvo la oportunidad de defenderse.</p>
<p>II.- PRUEBA:</p>
<p>Instrumental:</p>
<p>a.- Copia del estatuto de constituci&oacute;n de M&oacute;dica S.A., copia del Acta de Asamblea N&deg; 18, copia de notificaci&oacute;n de clausura y Resoluci&oacute;n Administrativa N&deg; 066.</p>
<p>b.- Expedientes Administrativos N&deg; 12.366-D-2017 caratulado " Adjunta documentaci&oacute;n expte N&deg; 13-04757886 caratulado Modica S.A. c/ ATM p/ Suspensi&oacute;n de Ejec. Ante la Suprema Corte de Justicia contra Res. 699/14" Expte. 23.282/2015 y N&deg; 23.2V83-D-2015, ambos de ATM.</p>
<p>III.- SOLUCI&Oacute;N DE LA CAUSA:</p>
<p>1.- Cuesti&oacute;n a resolver:</p>
<p>Conforme ha quedado trabada la litis, corresponde al Tribunal pronunciarse sobre la legitimidad de las resoluciones del Director General de A.T.M. N&deg; 66/17, que ratifica la Resoluci&oacute;n 699/2014 y de esta &uacute;ltima, por la que se dispuso la aplicaci&oacute;n de las sanciones de clausura por 4 (cuatro) d&iacute;as corridos, con m&aacute;s una multa de pesos tres mil ($ 3.000).</p>
<p>2.- Antecedentes relevantes:</p>
<p>De la compulsa de los expedientes administrativos en donde se ha desarrollado el procedimiento previo surgen como circunstancias relevantes las siguientes:</p>
<p>a.- Del expediente administrativo N&deg; 23.283-D-2015-01130 se entiende pertinente destacar que:</p>
<p>A fs. 02 obra original del acta de constataci&oacute;n de ATM N&deg; 282971 del 19/08/14, all&iacute; se consigna que el n&uacute;mero de Inscripci&oacute;n en Ingresos Brutos es el 0491045 02, no se verifica la fecha de inicio de actividades.</p>
<p>La constataci&oacute;n se realiza en M&oacute;dica (agencia de motos 0 km) perteneciente a M&oacute;dica S.A. sito en calle Patricias Mendocinas 1571. All&iacute; se consigna que al momento de la verificaci&oacute;n se constata que en el establecimiento no hay talonarios de facturas tipo A y tipo B ni en uso, ni usados, que no emite comprobantes por las ventas que realiza, conforme a lo establecido en la RG 52/04 arts. 7 y 12. Expresa a continuaci&oacute;n que los datos son sacados de Boleto de Multa de ingresos brutos N&deg; 00204614000000890 referido a la actuaci&oacute;n C 280136 del 11/09/2013 y de la data fiscal otorgada por la AFIP.</p>
<p>Se identifica la documentaci&oacute;n a presentar, consignando que seg&uacute;n lo manifiesta el encargado no se encuentra en el establecimiento. Se deja constancia de que deber&aacute; presentar descargo.</p>
<p>Se aclara adem&aacute;s que el establecimiento se encuentra abierto al p&uacute;blico y desarrollando actividad comercial con dos personas atendiendo al p&uacute;blico.</p>
<p>A fs. 03 se acompa&ntilde;a descargo indicando que la firma no ten&iacute;a facturas en el local puesto que el mismo no tiene habilitaci&oacute;n municipal definitiva. Presenta entre la documentaci&oacute;n que acompa&ntilde;a, contrato de locaci&oacute;n de abril de 2013 en donde consta como destino de los inmuebles, entre los que se identifica el local en cuesti&oacute;n, la venta de motos, repuestos y accesorios. All&iacute; tambi&eacute;n se acompa&ntilde;a un certificado en donde se deja constancia de la admisibilidad de habilitaci&oacute;n para el comercio en el rubro venta de motos.</p>
<p>A fs. 31/32 obra la Resoluci&oacute;n N&deg; 699/14 del 2 de setiembre de 2014, por la que se aplica la sanci&oacute;n que hoy se cuestiona. Respecto de las defensas formuladas en el descargo refiere que los dichos all&iacute; expuestos no constituyen causal liberatoria y que demuestran una operativa plena y totalmente discordante con la prevenida en la normativa. Agrega que el acta labrada por los agentes es instrumento p&uacute;blico, que hace plena fe de su contenido y que los dichos del actor no se encuentran apoyados en prueba contundente y veraz.</p>
<p>Esta resoluci&oacute;n se notifica el 6 de noviembre de 2015, d&iacute;a que se interviene el facturero de la firma en la factura N&deg; 261. En dicho facturero puede leerse que la fecha de impresi&oacute;n es del d&iacute;a 20/10/15.</p>
<p>A fs. 37 obra recurso de apelaci&oacute;n, all&iacute; aclara que con fecha 19/08/2014 present&oacute; la documentaci&oacute;n que le fuera requerida. Por otra parte refiere que ese local ya hab&iacute;a sido objeto de clausura por un acta igual a la que da origen a la resoluci&oacute;n impugnada, indica que debido a ello se solicit&oacute; la impresi&oacute;n de factureros con fecha 9/05/2013 y detalla que como fueron objeto de varias inspecciones de la Municipalidad con la posibilidad de clausura se retiraron los factureros y se llevaron a la casa central.</p>
<p>Asimismo adjunta copia de la resoluci&oacute;n municipal de habilitaci&oacute;n de fecha 6/10/2015.</p>
<p>Alega que ha obrado de buena fe y sostiene que le cabe el beneficio del informalismo a favor del administrado.</p>
<p>A fs. 51/53 se encuentra copia de la Resoluci&oacute;n N&deg; 66/17 por la cual, previo expedirse los organismos t&eacute;cnicos pertinentes, se admite formalmente y se rechaza en lo sustancial el recurso incoado, entendiendo que el recurrente no ha aportado prueba que desvirt&uacute;e los hechos constatados por los inspectores.</p>
<p>Entre los fundamentos de la resoluci&oacute;n expresa que de las propias manifestaciones del contribuyente se evidencia que el mismo estaba utilizando el local comercial para desarrollar su actividad con atenci&oacute;n al p&uacute;blico, mercader&iacute;as y personal de la empresa para tal fin, resultando inveros&iacute;mil, para la tipicidad de la infracci&oacute;n constatada que las ventas se realizaban en "otro local". Entienden que de las propias manifestaciones del contribuyente, concordantes con el acta de constataci&oacute;n surge con claridad que la empresa se encontraba realizando su actividad comercial de venta de motos, afirmando que razones de sentido com&uacute;n indican que si realizaba tareas de exhibici&oacute;n de su mercader&iacute;a al p&uacute;blico, a trav&eacute;s de personal de la empresa, lo hac&iacute;a para concretar ventas, aun cuando estas fueran facturadas en otro local. Agrega que incluso la firma reconoce haber tenido impresas las facturas correspondientes al local comercial pero haberlas retirado del mismo.</p>
<p>A fs. 54 obra segunda notificaci&oacute;n de clausura del d&iacute;a 22 de junio de 2017.</p>
<p>b.- Por su parte en el expediente N&deg; 12.366-D-2015 obra copia de la medida cautelar de suspensi&oacute;n de la ejecuci&oacute;n del acto administrativo, que fue concedida por este Tribunal en los autos N&deg; 13-04157886-0 el 16 de febrero del corriente a&ntilde;o.</p>
<p>3.- Improcedencia de la acci&oacute;n:</p>
<p>La sanci&oacute;n impuesta a la actora encuentra fundamento legal en las disposiciones del art. 313 inciso b) del C&oacute;digo Fiscal, cuyo texto vigente al momento del acta de constataci&oacute;n N&deg; 282971 del 19/08/14, prescrib&iacute;a que los contribuyentes -y/o responsables- ser&iacute;an pasibles de sanciones -dispuestas en el art. 314-, si incurr&iacute;an en alguno de los siguientes hechos u omisiones:</p>
<p>"... b) No tener facturas o documentos equivalentes en uso o disponibles en el establecimiento para sus ventas, locaci&oacute;n, o prestaci&oacute;n de servicios, en oportunidad de encontrarse el local abierto al p&uacute;blico consumidor o cualquier tercero particular, sea persona f&iacute;sica o jur&iacute;dica que participe como contratante del contribuyente por s&iacute; o por otro en cualquiera de las etapas del proceso de industrializaci&oacute;n y/o comercializaci&oacute;n de bienes y servicios o no emitir la mencionada factura o documentos equivalentes por sus ventas, locaciones o prestaciones de servicios en las formas, condiciones y plazos que establezca la normativa vigente..."</p>
<p>A continuaci&oacute;n, el art. 314 establece que cuando se verifique cualquiera de las infracciones anteriormente descriptas, los sujetos ser&aacute;n sancionados con multa (de pesos $300 a $20.000) y clausura del establecimiento (de 3 a 5 d&iacute;as corridos).</p>
<p>Por otra parte, el art. 57 del C&oacute;digo Fiscal establece: "... No ser&aacute; pasible de ninguna sanci&oacute;n, quien deje de cumplir total o parcialmente una obligaci&oacute;n fiscal por error excusable en la aplicaci&oacute;n al caso concreto de las normas de este C&oacute;digo, de las Leyes fiscales especiales, sus decretos reglamentarios y disposiciones de la Direcci&oacute;n General de Rentas. A tal efecto, s&oacute;lo podr&aacute; alegarse que existe error excusable, cuando en el caso concreto se re&uacute;nan las siguientes condiciones:</p>
<p>a) Complejidad del negocio jur&iacute;dico;</p>
<p>b) Que esa complejidad suscite dudas interpretativas sobre su tratamiento fiscal y</p>
<p>c) Que el contribuyente haya observado, en el caso particular una conducta fiscal satisfactoria.</p>
<p>La excusabilidad del error ser&aacute; declarada en cada caso particular por dicha repartici&oacute;n mediante resoluci&oacute;n fundada..."</p>
<p>Ahora bien, cabe aclarar, en primer t&eacute;rmino que es criterio de este Tribunal que la apreciaci&oacute;n de los hechos, la gravedad de la falta y la graduaci&oacute;n de las sanciones pertenecen, en principio, al &aacute;mbito de las facultades discrecionales del &oacute;rgano con competencia para fiscalizar o controlar el cumplimiento de las leyes de polic&iacute;a (en este caso tributaria), por lo cual el juez -en ejercicio de su funci&oacute;n de control- puede anularlas, pero siempre que se acredite ilegalidad o arbitrariedad manifiesta; esto es, cuando las sanciones impuestas no guardan proporcionalidad con la falta imputada, o si los hechos no han sido probados (L.S.: 292-001, 391-230, entre otros).</p>
<p>Asimismo, resulta pertinente referir que en numerosos precedentes, este Tribunal ha tenido oportunidad de abordar casos sustancialmente an&aacute;logos al presente, entre ellos resulta interesante destacar que en los autos "Web House S.R.L." (L.S. 435-11) esta Sala II rechaz&oacute; la acci&oacute;n promovida con el objeto de que se anulara el acto sancionatorio de la entonces DGR. En esta oportunidad el Tribunal entendi&oacute; que deb&iacute;a ser confirmada la sanci&oacute;n de clausura del establecimiento comercial por cuatro d&iacute;as corridos, en forma conjunta con una multa, luego de haberse corroborado que el contribuyente no emiti&oacute; comprobante fiscal alguno (en violaci&oacute;n a lo estatuido en el art. 313&deg; inc. b-, C.F.), toda vez que no se hab&iacute;a incorporado al proceso -ni al procedimiento administrativo previo- ninguna prueba que acreditara la alegaci&oacute;n consistente en que fueron los inspectores quienes con su actuar impidieron la emisi&oacute;n del ticket al cliente, que se retiraba apresuradamente sin el mismo.</p>
<p>Asimismo, se estim&oacute; que la no emisi&oacute;n del ticket correspondiente a una venta era suficiente para tener por configurada la infracci&oacute;n al art. 313&deg;, inc. b) del CF; ello, sumado a que la administraci&oacute;n fiscal hab&iacute;a graduado las sanciones de acuerdo a los par&aacute;metros fijados por la norma legal, imped&iacute;a avizorar arbitrariedad alguna en las sanciones de multa y clausura aplicadas.</p>
<p>Por &uacute;ltimo, en relaci&oacute;n con la aplicabilidad del principio de bagatela, se apreci&oacute; que el bajo monto dejado de facturar -$ 4,50- no significa que la infracci&oacute;n en s&iacute; carezca de importancia ya que su sustrato consiste en dejar de cumplir con la emisi&oacute;n del ticket (para el supuesto de utilizaci&oacute;n de cajas registradoras, seg&uacute;n lo reglado en el art. 313 inc. b) del C.F. y la Resoluci&oacute;n General n&deg;92/94, vigente al momento de detectarse la infracci&oacute;n).</p>
<p>En "Zapponi, Azucena Beatriz c/ATM s/APA" la Sala I se expidi&oacute; confirmando la sanci&oacute;n impuesta en dicho marco normativo, en relaci&oacute;n a no tener facturas o documentaci&oacute;n equivalente en uso o disponibles en el establecimiento para sus ventas, o locaci&oacute;n, en oportunidad de encontrarse abierto al p&uacute;blico, all&iacute; el Tribunal meritu&oacute; a tales efectos, la inexistencia en la causa de constancias que desvirtuaran el hecho constitutivo de la infracci&oacute;n constatada, en particular, aquella que diera sustento a la alegaci&oacute;n de la actora en orden a que los talonarios de facturas de ventas s&iacute; estaban en el local comercial al momento de la inspecci&oacute;n o que, en todo caso, de considerar al establecimiento como una sucursal, que tal documentaci&oacute;n estaba en el establecimiento principal. Tambi&eacute;n se sopes&oacute; la falta de acreditaci&oacute;n del supuesto error de hecho excusable en que habr&iacute;an incurrido las personas que estaban presentes en el local al momento de realizarse el acta.</p>
<p>M&aacute;s cerca en el tiempo, en la Sala I en "Rumaos"(N&deg; 13-03617024-1) y "Los Cabos" (N&deg; 13-03757378-1); y en esta Sala II en un voto al que adher&iacute; "Brastur S.R.L." (N&deg; 13-0389638-1) se ha seguido dichos criterios al entender en situaciones en donde se evaluado infracciones como la que hoy se endilga al accionante.</p>
<p>As&iacute; las cosas, a los efectos de analizar la legitimidad de las Resoluciones impugnadas seguir&eacute; estos criterios que considero adecuados.</p>
<p>Mediante las resoluciones cuestionadas se impone y confirma las sanciones de multa ($ 3.000.-) y clausura (4 d&iacute;as) impuestas a la sociedad accionante por considerar que la misma ha incumplido con la obligaci&oacute;n contenida en el inc. b del art. 313 del c&oacute;digo tributario vigente en la &eacute;poca de realizarse la constataci&oacute;n.</p>
<p>Se endilga a la empresa que en el local sito en calle Patricias Mendocinas 1571 se constata la inexistencia de talonarios de facturas tipo A y tipo B, en uso o usados. En oportunidad de realizar el descargo, la actora omite negar dicha circunstancia, refiriendo como justificaci&oacute;n que no contaban con habilitaci&oacute;n municipal para el comercio, circunstancia esta que por s&iacute; sola no resulta suficiente para desvirtuar el incumplimiento al deber formal que se le endilga en el acta. Esta circunstancia, sumada a que nada dice respecto de las personas a las que se refiere el acta como destinados a atender al p&uacute;blico, o del objeto del contrato de locaci&oacute;n, hacen que se adviertan razonables y fundadas las conclusiones a que arriba la resoluci&oacute;n N&deg; 699/14, m&aacute;xime cuando la sociedad actora refiere a la exhibici&oacute;n de motos, lo que permite concluir v&aacute;lidamente, que el local se encontraba abierto al p&uacute;blico.</p>
<p>De all&iacute; que no se observe arbitrariedad alguna en el an&aacute;lisis de los hechos realizado en los actos cuestionados. Las pruebas arrimadas al proceso, o las obrantes en los expedientes administrativos, no resultan adecuadas para desvirtuar el hecho constitutivo de la infracci&oacute;n, constatado en el acta, m&aacute;s cuando la accionante ha reconocido expresamente que los talonarios no se encontraban en el local en ese momento.</p>
<p>La Corte Suprema, en relaci&oacute;n a este tipo de infracciones ha dicho que el incumplimiento de los deberes formales impuestos por las normas tributarias constituye el instrumento que ha considerado el legislador para aproximarse al marco adecuado en el que deben desenvolverse las relaciones econ&oacute;micas y de mercado. Las exigencias se establecen para garantizar la igualdad tributaria, desde que permiten determinar la capacidad contributiva del responsable y, a la vez, se inscriben en un marco jur&iacute;dico general, de amplio y reconocido contenido social, en el que la sujeci&oacute;n de los particulares a los reglamentos fiscales constituye el n&uacute;cleo sobre el cual gira todo el sistema econ&oacute;mico y de circulaci&oacute;n de bienes. Por ello, se consideran de vital importancia como instrumento que coadyuva a erradicar la evasi&oacute;n, al logro de la equidad tributaria y, por ende, al correcto funcionamiento del sistema impositivo (conf. Fallos 314:1376, mayor&iacute;a y disidencia parcial de los jueces Belluscio y Petracchi; criterio reiterado en la causa R.66.XXXIII.REX, "Relojer&iacute;as Fern&aacute;ndez S.C.A.", fallo del 10/12/1997).</p>
<p>El car&aacute;cter formal de la infracci&oacute;n imputada y, con ello, la relaci&oacute;n de mediatez que se formula respecto de un efectivo y concreto da&ntilde;o al erario p&uacute;blico, en modo alguno altera la legitimidad de la sanci&oacute;n, ya que la gravedad de la infracci&oacute;n radica en haberse detectado un establecimiento comercial abierto al p&uacute;blico, sin contar con ning&uacute;n tipo de talonario de facturas u otro comprobante fiscal que permitiera registrar las ventas de mercader&iacute;as, las que, como refiere la accionante, se encuentran en exhibici&oacute;n en el local en cuesti&oacute;n.</p>
<p>El proceso administrativo ha respetado las instancias previstas por la ley adjetiva y el contribuyente ha tenido oportunidad de realizar el descargo y ofrecer la prueba que consider&oacute; pertinente, la que fue oportunamente valorada, conforme surge de los fundamentos de las resoluciones atacadas. La infracci&oacute;n constatada se encontraba prevista por la normativa vigente y la sanci&oacute;n dentro de los l&iacute;mites a los que habilita la ley aplicable.</p>
<p>Por todo lo expuesto, concluyo que no se debe hacer lugar a la demanda</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. Valerio adhiere por sus fundamentos al voto que antecede.</p>
<p>A LA SEGUNDA CUESTI&Oacute;N EL DR. MARIO DANIEL ADARO, DIJO:</p>
<p>Corresponde omitir pronunciamiento sobre este punto puesto que se ha planteado para el eventual caso de resolverse afirmativamente la cuesti&oacute;n anterior.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. Valerio adhiere al voto que antecede.</p>
<p>A LA TERCERA CUESTI&Oacute;N EL DR. MARIO DANIEL ADARO, DIJO:</p>
<p>Atento a como han sido resueltas las cuestiones anteriores, las costas del proceso se deben imponer a la parte actora vencida (conf. Art. 36 del CPC y art. 76 del CPA).</p>
<p>Teniendo en cuenta que la cuesti&oacute;n litigiosa gir&oacute; en torno a la legitimidad de la imposici&oacute;n de una sanci&oacute;n tributaria, en forma conjunta, de multa y clausura; dada la imposibilidad de valuar pecuniariamente la segunda, debe acudirse a las pautas contenidas en el art. 10 de la Ley Arancelaria (L.A. 274-247; 142-95; 141-120; L.S. 336-25; 358-19; 359-119; 373-21, entre otros).</p>
<p>Se valoran como pautas para la regulaci&oacute;n: los argumentos vertidos por las partes en sus respectivos escritos de traba del litigio; que s&oacute;lo se incorpor&oacute; prueba documental (el expediente administrativo); que ello abrevi&oacute; las fases del juicio; as&iacute; como el tiempo que insumi&oacute; la tramitaci&oacute;n de la causa; por todo lo cual estimo justo y equitativo fijar en $ 9.000.- el patrocinio correspondiente a la parte ganadora por el principal.</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n, el Dr. Valerio adhiere al voto que antecede.</p>
<p>Con lo que termin&oacute; el acto, procedi&eacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS:</p>
<p>Por el m&eacute;rito que resulta del acuerdo precedente, la Sala Segunda de la Excma. Suprema Corte de Justicia, fallando en definitiva,</p>
<p>RESUELVE:</p>
<p>1&deg; No hacer lugar a la acci&oacute;n procesal administrativa entablada a fs. 9/21 por M&oacute;dica S.A., con costas.</p>
<p>2&deg; Regular los honorarios a los Dres. Cristian Rogelio Ruchaj en la suma de pesos tres mil ciento cincuenta ($ 3.150.-); Leonardo Binci Mauri en la suma de pesos seis mil trescientos ($ 6.300.-); Eliseo Vidart en la suma de pesos mil ochocientos ($ 1.800.-); Ignacio Santamar&iacute;a Guevara en la suma de pesos dos mil quinientos veinte ($ 2.520.-) y Gilberto Santamar&iacute;a Suarez Lago en la suma de pesos tres mil setecientos ochenta ($ 3.780.-)</p>
<p>3&deg; D&eacute;se intervenci&oacute;n a la ATM y a la Caja Forense.</p>
<p>REG&Iacute;STRESE, NOTIF&Iacute;QUESE y firme la presente, OFICIESE para devolver a origen las actuaciones administrativas acompa&ntilde;adas.</p>
<p>DR. MARIO DANIEL ADARO - DR. JOS&Eacute; V. VALERIO</p>
<p>CONSTANCIA: Se deja constancia que la presente resoluci&oacute;n no es suscripta por el Dr. OMAR ALEJANDRO PALERMO, por encontrarse en uso de licencia (art. 88 apart. III del CPCCyT de Mendoza) Secretar&iacute;a, 4 de diciembre de 2018.</p>
<p>&nbsp;</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">

</script>

</body>
</html>
