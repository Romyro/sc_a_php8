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
<title>Volkswagen</title>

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
	<div class="expediente">VOLKSWAGEN S.A. DE AHORRO PARA FINES DETERMINADOS VS. SGRIGNIERI OZ&Aacute;N, PABLO JAVIER S. EJECUCI&Oacute;N PRENDARIA</div>
	<div class="fecha">21/08/2018</div>
	<div class="tribunal">CUARTA C&Aacute;MARA DE APELACIONES EN LO CIVIL - MENDOZA </div>
		
	<div id="ediOrigen">
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 5907/18</span></p>	
			<div class="sumarios">
				<h4>Contratos de ahorro previo para fines determinados - Ahorro para fines determinados de ciclo cerrado - Prenda con registro </h4>
				<p>Se admite el recurso de apelaci&oacute;n interpuesto por la empresa de ahorro para fines determinados actora y, en consecuencia, se modifica la sentencia de grado adicion&aacute;ndole al capital de condena reclamado, conforme a la certificaci&oacute;n contable acompa&ntilde;ada, la suma que resulte de liquidar el ajuste pactado en el contrato de prenda, intereses e IVA sobre intereses. Ello as&iacute;, pues en el caso se ejecuta a un adjudicatario al que se le efectu&oacute; la tradici&oacute;n del automotor, el cual est&aacute; prendado y a quien le resultan exigibles la totalidad de las cuotas adeudadas del plan ante la mora en el pago de cualquiera de ellas, dando derecho a la sociedad administradora a hacer efectivas las garant&iacute;as principales y accesorias; ante la mora en el pago las cuotas, cuesti&oacute;n no controvertida, la administradora del plan tiene la facultad de ejecutar la deuda total que se integra por el monto de cada una de ellas conforme al mecanismo establecido a esos efectos en el contrato prendario. Si la cuota se mantiene fija sin tomar en cuenta el aumento del precio del bien, resultar&iacute;a imposible el cumplimiento del contrato de ahorro pues las cuotas recaudadas no cubrir&iacute;an el importe necesario para la compra de la unidad a adjudicar. </p>
				<h4>Contratos de ahorro previo para fines determinados - Ahorro para fines determinados de ciclo cerrado </h4>
				<p>Resulta procedente el recurso de apelaci&oacute;n que plantea la parte actora aqu&iacute; recurrente, conforme lo resolviera este Tribunal en autos &quot;Volkswagen S.A. de ahorro para fines determinados vs. Vallina, Federico Jos&eacute; s. Ejecuci&oacute;n acelerada (Prendaria)&quot;, de fecha 01/09/2017, ocasi&oacute;n en la que se sostuvo que este sistema de ajuste del valor de las cuotas, convenido por las partes al suscribir el contrato y que no ha sido cuestionado por el accionado en este proceso, constituye la ley aplicable para ellas en la materia (art. 1197, C&oacute;digo Civil); que dicho contrato prev&eacute; un mecanismo de determinaci&oacute;n del valor de las cuotas basado en un principio de coparticipaci&oacute;n de los integrantes del grupo o plan de ahorro cerrado que les impone asumir el alea del incremento del precio del automotor, estableciendo a esos efectos que la cuota mensual se determinar&aacute; a partir de un porcentaje del valor que a esa unidad le asigna el fabricante a la fecha de vencimiento de cada cuota y no una cifra num&eacute;rica previamente fijada. De ese modo, el valor de cada cuota est&aacute; directamente relacionado con el precio de lista del rodado que el suscriptor del plan pretende adquirir, asegurando, de ese modo, que los fondos recaudados por los aportes de todos los suscriptores del grupo alcancen para la adquisici&oacute;n, por parte de su administrador, de las unidades que mensualmente se les adjudican a estos. </p>
				<h4>Contratos de ahorro previo para fines determinados - Ahorro para fines determinados de ciclo cerrado</h4>
				<p>En el caso concreto se ejecuta a un adjudicatario al que se le efectu&oacute; la tradici&oacute;n del automotor, el cual est&aacute; prendado y a quien le resultan exigibles la totalidad de las cuotas adeudadas del plan ante la mora en el pago de cualquiera de ellas, dando derecho a la sociedad administradora a hacer efectivas las garant&iacute;as principales y accesorias; ante la mora en el pago las cuotas, cuesti&oacute;n no controvertida en autos, la administradora del plan tiene la facultad de ejecutar la deuda total que se integra por el monto de cada una de ellas conforme al mecanismo de establecido a esos efectos en el contrato prendario. Adem&aacute;s, esa forma de determinaci&oacute;n del monto de cada cuota, es el que surge de la aplicaci&oacute;n, no solo de lo pactado por las partes en el contrato prendario, sino de lo previsto por las Resoluciones Conjuntas N&ordm; 950/1991 del Ministerio de Econom&iacute;a; N&deg; 531/1991 del Ministerio de Justicia -Decreto Ratificatorio N&deg; 601/1995; N&deg; 85 del Ministerio de Econom&iacute;a y N&deg; 366 del Ministerio de Justicia y Derechos Humanos. M&aacute;s precisamente, corroboro que frente a la modificaci&oacute;n del art. 7, Ley 23928, efectuada por el art. 4, Ley 25561: el Ministerio de Justicia y Derechos Humanos y el Ministerio de Econom&iacute;a reiteraron por resoluci&oacute;n conjunta 366/2002 y 85/2002 el criterio de interpretaci&oacute;n fijado respecto del originario art. 7. Esta Resoluci&oacute;n conjunta tuvo por objeto garantizar la factibilidad t&eacute;cnica de los planes y la equidad de las estipulaciones de los contratos, tanto de los contratos celebrados con anterioridad a la vigencia de la Ley 25561, como de aquellas operaciones autorizadas o cuya autorizaci&oacute;n se solicite en el futuro. Si la cuota se mantiene fija sin tomar en cuenta el aumento del precio del bien, resultar&iacute;a imposible el cumplimiento del contrato de ahorro pues las cuotas recaudadas no cubrir&iacute;an el importe necesario para la compra de la unidad a adjudicar. </p>
				<h4>Contratos de ahorro previo para fines determinados - Ahorro para fines determinados de ciclo cerrado</h4>
				<p>Sabido es que en los contratos para fines determinados bajo la modalidad de &quot;grupos cerrados&quot;, como es el caso de autos, el importe de las cuotapartes podr&aacute; quedar sujeto al valor m&oacute;vil que corresponda en la oportunidad u oportunidades previstas en los contratos. Consecuentemente, no existe &oacute;bice para que, respetando la regla del art. 1197, C&oacute;digo Civil, el planteo de la actora pueda prosperar. Entonces, habr&aacute; de continuarse hasta el pago efectivo con el sistema de c&aacute;lculo de la deuda previsto en el contrato del ejecutado. </p>
				<h4>Contratos de ahorro previo para fines determinados - Ahorro para fines determinados de ciclo cerrado</h4>
				<p>El formulario 03 mencionado por la juez de primera instancia indica que el contrato no tiene cl&aacute;usula de actualizaci&oacute;n, y ello no puede ser expuesto de otro modo pues es sabido que desde la entrada en vigencia de la Ley 23928 de Convertibilidad esas cl&aacute;usulas de ajuste fueron prohibidas, quedando comprometido el orden p&uacute;blico econ&oacute;mico de ser incluidas en alg&uacute;n contrato. Ello est&aacute; consignado en un formulario tipo que provee el Registro de la Propiedad del Automotor, y en el contrato de prenda se incluye una modalidad en la determinaci&oacute;n del precio que tiene en cuenta la variaci&oacute;n que en el mercado tiene el valor del automotor que se entregara al demandado. Adem&aacute;s de que nada ha planteado al respecto el demandado que no s&oacute;lo dej&oacute; de pagar cuando ya hab&iacute;a obtenido el automotor, sino que ni siquiera mostr&oacute; inter&eacute;s alguno en defenderse en esta causa, el procedimiento explicitado m&aacute;s arriba y que surge del convenio adicional al contrato de prenda que aqu&iacute; ha sido acompa&ntilde;ado por la parte actora, no se hace m&aacute;s que fijar el valor de mercado del veh&iacute;culo al momento de la adquisici&oacute;n para su entrega al adjudicatario. La abusividad de la cl&aacute;usula no fue planteada por &eacute;ste, que fuera declarado rebelde. Dicha abusividad no se muestra en forma palmaria ni evidente, pues en su escrito recursivo la actora se encarga de proporcionar los fundamentos f&aacute;cticos y normativos que permiten introducir dicha modalidad en la determinaci&oacute;n del precio. </p>
		  </div>
			
			
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
<div id="texto" class="datos">
	<p>En la Ciudad de Mendoza a los veinti&uacute;n d&iacute;as del mes de agosto de dos mil dieciocho, reunidos en la Sala de Acuerdos de esta Excma. Cuarta C&aacute;mara de Apelaciones en lo Civil, Comercial, Minas, de Paz y Tributario, los se&ntilde;ores Jueces titulares, trajeron a deliberaci&oacute;n para resolver en definitiva los autos N&ordm; 260.106 /53.007 caratulados "VOLKSWAGEN S.A. DE AHORRO PARA FINES DETERMINADOS C/SGRIGNIERI OZ&Aacute;N PABLO JAVIER P/EJECUCI&Oacute;N PRENDARIA", originarios del Juzgado de Gesti&oacute;n Judicial Asociada N&deg; 2 de la Primera Circunscripci&oacute;n Judicial, venido al Tribunal en virtud del recurso de apelaci&oacute;n planteado a fojas 53 contra de la sentencia de fojas 44 y su aclaratoria de fojas 49/50.</p>
<p>Practicado a fojas 71 el sorteo establecido por el Art. 140 del C&oacute;digo Procesal Civil, se determin&oacute; el siguiente orden de votaci&oacute;n: Leiva, Ferrer, &Aacute;balos.</p>
<p>En raz&oacute;n de encontrarse en uso de licencia la se&ntilde;ora Juez de C&aacute;mara, Dra. Dra. Mar&iacute;a Silvina &Aacute;balos, Juez titular de esta Excma. Cuarta C&aacute;mara Civil de Apelaciones, de conformidad al agregado introducido por el art. 2&ordm; de la Ley 3800 al inc. II del art. 141 del C.P.C., la sentencia a que se refiere este acuerdo, ser&aacute; suscripta &uacute;nicamente por los dos jueces restantes, Dres. Claudio F. Leiva y Claudio A. Ferrer.</p>
<p>De conformidad con lo ordenado en el art. 160 de la Constituci&oacute;n Provincial, se plantearon las siguientes cuestiones a resolver:</p>
<p>PRIMERA CUESTI&Oacute;N:</p>
<p>&iquest;ES JUSTA LA SENTENCIA APELADA?</p>
<p>SEGUNDA CUESTI&Oacute;N:</p>
<p>COSTAS.</p>
<p>SOBRE LA PRIMERA CUESTI&Oacute;N, EL SR. JUEZ DE C&Aacute;MARA, DR. CLAUDIO F. LEIVA DIJO:</p>
<p>I.- Que a fojas 53 la Dra. Isabel Alejandra Alarc&oacute;n, por Volkswagen S.A. de Ahorro para fines determinados, interpone recurso de apelaci&oacute;n contra la sentencia de fojas 44 que hace lugar a la demanda instada por la parte actora contra Pablo Javier Sgrignieri, ordenando prosiga el tr&aacute;mite del presente proceso hasta tanto se haga &iacute;ntegro pago por parte de la demandada de la suma de $ 187.670,95, correspondiente a capital, con m&aacute;s los intereses pactados, IVA sobre intereses y costas del juicio; en el auto aclaratorio de fojas 49/50, se rechaza el pedido de reajuste del valor de la unidad. </p>
<p>A fojas 61 este Tribunal ordena fundar recurso a la recurrente por el plazo de ley (Art. 142 del C.P.C.).</p>
<p>II.- Que en oportunidad de fundar recurso a fojas 62/64 la Dra. Isabel A. Alarc&oacute;n, por la parte actora, se queja de la falta de inclusi&oacute;n en la condena del reajuste del monto del rodado, solicitado en el punto IV del escrito de inicio, conforme el sistema de planes de ahorro.</p>
<p>Explica que el sistema de ahorro funciona de la siguiente manera: con los fondos reunidos cada mes las administradoras de los planes de ahorro adquieren los bienes que se adjudicar&aacute;n al mes siguiente ya sea por sorteo o licitaci&oacute;n y para entregar los veh&iacute;culos, compran al contado y por un precio fijo; que la circunstancia de que los ahorristas y adjudicatarios deban ajustar sus pagos futuros a los aumentos que tengan los bienes no implica precio abierto al arbitrio de una de las partes ni ajuste alguno por inflaci&oacute;n; que Volkswagen S.A. de Ahorro para fines determinados adquiere a la terminal Volkswagen los bienes que adjudica habiendo percibido del fabricante del automotor el precio total del bien que se entrega; que los saldos adeudados por los ya adjudicados y los pagos que realizan los ahorristas (futuros adjudicatarios) no se vinculan con el precio de los veh&iacute;culos ya pagados, sino con los aportes que deben hacer al grupo para proseguir con las compras al contado.</p>
<p>Alega que si no se permite la actualizaci&oacute;n los que ya tienen adjudicado el automotor se beneficiar&iacute;an en desmedro de los ahorristas que a&uacute;n no hubiesen recibido el mismo, muchos de los cuales nunca recibir&aacute;n el veh&iacute;culo por la carencia de fondos; que la no actualizaci&oacute;n del capital de acuerdo a los valores de los autom&oacute;viles a adjudicar har&iacute;a que los planes de ahorro para fines determinados no puedan cumplir con el objeto social para el que fueron creados.</p>
<p>Rese&ntilde;a que cuando se dicta la Ley N&deg; 23928 las resoluciones conjuntas 950/91 y 531/91 ratificadas por el Decreto N&deg; 601/95 se consider&oacute; necesario aclarar los alcances de los arts. 7, 9 y 10 de dicha ley, reconoci&eacute;ndose que cuando el suscriptor se obliga a pagar la cuota parte de un bien, la determinaci&oacute;n de su importe necesariamente queda supeditada al precio que el bien tenga en el momento en que se produzca cada vencimiento y que las variaciones en el importe de las cuotas que puedan producirse por tal motivo en m&aacute;s o en menos no son en tales casos consecuencia de la aplicaci&oacute;n de mecanismos indexatorios o actualizatorios por la Ley 23928; agrega que el art. 1 de la Resoluci&oacute;n conjunta del Ministerio de Econom&iacute;a N&deg; 85 y del Ministerio de Justicia y Derechos Humanos N&deg; 366 de fecha 13/06/2.002 establece que en los contratos de ahorro para fines determinados bajo la modalidad de grupos cerrados, el importe de las cuotas partes podr&aacute; quedar sujeto al valor m&oacute;vil que corresponda en la oportunidad u oportunidades previstas en los contratos.</p>
<p>Argumenta que todos los jueces de primera instancia en lo Comercial de la Ciudad Aut&oacute;noma de Buenos Aires aceptan la actualizaci&oacute;n de los cr&eacute;ditos prendarios en mora de las administradoras de grupos cerrados, como por gastos administrativos y seguros; que en los casos en que las sentencias fueron apeladas, invariablemente y en virtud de lo dispuesto por la Resoluci&oacute;n Conjunta de los Ministerios de Econom&iacute;a y Obras de Servicios P&uacute;blicos y de Justicia N&deg; 950/91 y 351/91 y de las Resoluciones Conjuntas N&deg; 366 y 85/2.002 del Ministerio de Justicia y Derechos Humanos y Ministerio de Econom&iacute;a y sus antecedentes, admitieron la actualizaci&oacute;n plena en los juicios iniciados por las administradoras de grupos cerrados.</p>
<p>Cita jurisprudencia en apoyo de su posici&oacute;n.</p>
<p>Concluye en que la deuda que se reclama es una deuda de valor no siendo una deuda dineraria, sino un porcentaje del valor del rodado y de ning&uacute;n modo constituye indexaci&oacute;n o actualizaci&oacute;n prohibida en nuestro Derecho. </p>
<p>III.- Que a fojas 66 la C&aacute;mara ordena correr traslado a la contraria de la fundamentaci&oacute;n del recurso.</p>
<p>A fojas 68 se ordena la intervenci&oacute;n de Fiscal&iacute;a de C&aacute;maras, agreg&aacute;ndose a fojas 69 el dictamen respectivo. </p>
<p>IV.- Que a fojas 70 se llama autos para sentencia, practic&aacute;ndose a fojas 71 el correspondiente sorteo de la causa.</p>
<p>V.- En la demanda de fojas 17/18 Volkswagen S.A. de Ahorro para fines determinados inicia ejecuci&oacute;n por la suma de $ 187.670,95, seg&uacute;n surge de certificaci&oacute;n contable adjunta, con m&aacute;s la suma que resulte de liquidar el ajuste pactado en el contrato de prenda, intereses, IVA sobre intereses y costas. Precisa que con fecha 14/04/2014 y en los t&eacute;rminos de la Ley 12962 el Sr. Pablo Javier Sgrinieri Ozan suscribi&oacute; con su parte contrato de prenda con registro debidamente inscripto en el Registro de la Propiedad Automotor Seccional Mendoza N&deg; 16; que la garant&iacute;a real se constituy&oacute; sobre un autom&oacute;vil Marca Volkswagen Modelo Voyage 1.6 GP Tipo Sedan 4 puertas Modelo 2.014 Dominio NUV 498; que de acuerdo a lo pactado en la cl&aacute;usula tercera de la continuaci&oacute;n del contrato de prenda la suma adeudada por la ejecutada es reajustable tomando como base la variable que sufre el precio del veh&iacute;culo nuevo de similares caracter&iacute;sticas al prendado; que el deudor se compromet&iacute;a a abonar el importe que resultara de reajustar al momento del pago efectivo, el importe de cada cuota, tomando para ello el precio de venta al p&uacute;blico establecido por el fabricante para un automotor de la misma marca y modelo referenciado en la suscripci&oacute;n del contrato del plan de ahorro vigente a la fecha del efectivo pago, con m&aacute;s el importe del seguro del automotor y otros importes devengados. </p>
<p>Se expone que se pact&oacute; la mora de pleno derecho, sin necesidad de interpelaci&oacute;n previa judicial o extrajudicial; que la ejecutada se encuentra en mora desde el mes de setiembre de 2.015 y por tanto, de acuerdo a lo pactado han caducado los plazos acordados y en consecuencia debe considerarse la obligaci&oacute;n como de plazo vencido desde el momento de la mora y exigibles todas las cuotas posteriores. Asimismo, expresa que se deja constancia que por tratarse de una obligaci&oacute;n dineraria que se ajusta por la evoluci&oacute;n del precio de un solo producto o de la cuota parte del precio de un solo producto, se encuentra excluido de las disposiciones de la Ley 23928, exclusi&oacute;n ratificada por la Resoluci&oacute;n conjunta N&deg; 366/2.002 y 85/2.002 del Ministerio de Justicia y Derechos Humanos y el Ministerio de Econom&iacute;a.</p>
<p>A fojas 258 se dicta el automandamiento, notific&aacute;ndose al demandado y procedi&eacute;ndose al consiguiente embargo y secuestro del veh&iacute;culo a fojas 31/32.</p>
<p>La juez de primera instancia, tal como se anticipara, en la sentencia de fojas 44, hace lugar a la demanda instada por la parte actora contra Pablo Javier Sgrignieri, ordenando prosiga el tr&aacute;mite del presente proceso hasta tanto se haga &iacute;ntegro pago por parte de la demandada de la suma de $ 187.670,95, correspondiente a capital, con m&aacute;s los intereses pactados, IVA sobre intereses y costas del juicio.</p>
<p>En el auto aclaratorio de fojas 49/50, se rechaza el pedido de reajuste del valor de la unidad, con los siguientes argumentos:</p>
<p>a. El contrato de prenda con registro, en su continuaci&oacute;n obrante a fojas 8, prev&eacute; en su art&iacute;culo 4&deg; que en caso de ejecuci&oacute;n del contrato, el monto establecido seg&uacute;n las pautas del art. 3&deg;, ser&aacute; considerado como suma cierta adeudada, al solo efecto de la iniciaci&oacute;n del juicio, hasta tanto se practique la liquidaci&oacute;n final. En la misma se incluir&aacute;n las eventuales modificaciones del importe adeudado que correspondiere efectuar de acuerdo a lo previsto en el contrato y sin perjuicio de la mora autom&aacute;tica convenida.</p>
<p>La hoja de continuaci&oacute;n del contrato de prenda con registro es un anexo agregado por la parte actora, que si bien forma parte del contrato (Formulario 03 del DNRPA) que ha sido inscripto ante el Registro correspondiente, no deja de contener cl&aacute;usulas predispuestas por el oferente. Se advierte, asimismo, que el contrato que se ejecuta ingresa en la &oacute;rbita del derecho de consumo, advertencia que se ve corroborada por el hecho de que ha sido adquirido por una persona humana, lo que lo excluye de la &oacute;rbita comercial. De esta manera, trat&aacute;ndose de un contrato de consumo, el Juez, por imperio de la Ley 24240 y modificatorias, tiene el deber de pasar por el tamiz de dichas normas del contrato, pudiendo declarar la nulidad de cl&aacute;usulas que aparezcan abusivas e integrando el mismo, sin necesidad de declarar la nulidad total.</p>
<p>b. Ingresando al an&aacute;lisis requerido por la citada ley de orden p&uacute;blico, surge con meridiana claridad el car&aacute;cter abusivo del art&iacute;culo en trato (4&deg;), ya que ir "reajustando" el valor del rodado prendado a medida que avanza el expediente, el cual adem&aacute;s ha sido secuestrado para su posterior remate, implica ir elevando la deuda de manera exponencial. En abstracto, tal cl&aacute;usula no resulta abusiva o contraria a derecho, ya que se trata de sistemas como los nuevos pr&eacute;stamos bajo el sistema UVA (Unidad de Valor de Adquisici&oacute;n). Ahora bien, dicho sistema, aparece como adecuado en una econom&iacute;a que es estable o relativamente estable (EEUU, Chile, Bolivia, etc.), pero no en pa&iacute;ses como la Rep&uacute;blica Argentina, donde los &iacute;ndices anuales de inflaci&oacute;n rondan el 30/40 % anual.</p>
<p>De hecho, esa situaci&oacute;n es la que se expone en los fundamentos del Plenario "Citibank" (30/10/2017) dictado por la SCJ de Mendoza, a fin de elevar la tasa moratoria cuando no se encuentra pactada o prevista, sustituyendo al Plenario "Aguirre".</p>
<p>Tal cl&aacute;usula debe ser declarada nula. Abona tal conclusi&oacute;n el hecho de que en la foja 6, "modalidades del contrato", se ha se&ntilde;alado que no existe cl&aacute;usula de actualizaci&oacute;n. De esta manera, siendo la cl&aacute;usula 4&deg; contradictoria con lo estipulado en el formulario 03, no corresponde expedirme sobre la integraci&oacute;n del contrato, en atenci&oacute;n a que no se deber&aacute; incluir ning&uacute;n tipo de &iacute;tem que lo sustituya, todo en una interpretaci&oacute;n pro consumidor y contra oferente.</p>
<p>Finalmente, y en cuanto al reciente fallo de San Isidro indicado por la recu-rrente, se advierte que se hizo lugar a la cl&aacute;usula de reajuste "s&oacute;lo si, al momento de practicarse la liquidaci&oacute;n, se presenta constancia fehaciente que evidencie la vigencia del grupo cerrado que integra el ejecutado...". Esta condici&oacute;n -pertenecer a un grupo de ahorro previo y no ser un ahorrista aislado- no est&aacute; invocado en la demanda (fojas 17/18) ni en la pieza recursiva en trato (fojas 45/47), ni surge de la documental tal circunstancia, por lo que corresponde el rechazo de la petici&oacute;n de fondo.</p>
<p>VI.- Que anticipo mi opini&oacute;n favorable al recurso de apelaci&oacute;n que plantea la parte actora aqu&iacute; recurrente, conforme lo resolviera este Tribunal en autos N&deg; 34.173/52.513, caratulados "Volkswagen S.A. de ahorro para fines determinados C/Vallina, Federico Jos&eacute; P/Ejecuci&oacute;n acelerada (Prendaria)", de fecha 01/09/2.017, ocasi&oacute;n en la que se sostuvo que este sistema de ajuste del valor de las cuotas, convenido por las partes al suscribir el contrato y que no ha sido cuestionado por el accionado en este proceso, constituye la ley aplicable para ellas en la materia (art. 1197 del C&oacute;digo Civil); que dicho contrato prev&eacute; un mecanismo de determinaci&oacute;n del valor de las cuotas basado en un principio de coparticipaci&oacute;n de los integrantes del grupo o plan de ahorro cerrado que les impone asumir el alea del incremento del precio del automotor, estableciendo a esos efectos que la cuota mensual se determi-nar&aacute; a partir de un porcentaje del valor que a esa unidad le asigna el fabricante a la fecha de vencimiento de cada cuota y no una cifra num&eacute;rica previamente fijada. De ese modo, el valor de cada cuota est&aacute; directamente relacionado con el precio de lista del rodado que el suscriptor del plan pretende adquirir, asegurando, de ese modo, que los fondos recaudados por los aportes de todos los suscriptores del grupo alcancen para la adquisici&oacute;n, por parte de su administrador, de las unidades que mensualmente se les adjudican a estos.</p>
<p>En el caso concreto se ejecuta a un adjudicatario al que se le efectu&oacute; la tradici&oacute;n del automotor, el cual est&aacute; prendado y a quien le resultan exigibles la totalidad de las cuotas adeudadas del plan ante la mora en el pago de cualquiera de ellas, dando derecho a la sociedad administradora a hacer efectivas las garant&iacute;as principales y accesorias; ante la mora en el pago las cuotas, cuesti&oacute;n no controvertida en autos, la administradora del plan tiene la facultad de ejecutar la deuda total que se integra por el monto de cada una de ellas conforme al mecanismo de establecido a esos efectos en el contrato prendario. Adem&aacute;s, esa forma de determinaci&oacute;n del monto de cada cuota, es el que surge de la aplicaci&oacute;n, no solo de lo pactado por las partes en el contrato prendario, sino de lo previsto por las Resoluciones Conjuntas n&deg; 950/91 del Ministerio de Econom&iacute;a; N&deg; 531/91 del Ministerio de Justicia -Decreto Ratificatorio N&deg; 601/95; N&deg; 85 del Ministerio de Econom&iacute;a y N&deg; 366 del Ministerio de Justicia y Derechos Humanos.</p>
<p>M&aacute;s precisamente, corroboro que frente a la modificaci&oacute;n del art. 7 de la Ley 23928 efectuada por el art. 4 de la Ley 25561: el Ministerio de Justicia y Derechos Humanos y el Ministerio de Econom&iacute;a reiteraron por resoluci&oacute;n conjunta 366/2002 y 85/2002 el criterio de interpretaci&oacute;n fijado respecto del originario art. 7.</p>
<p>Esta Resoluci&oacute;n conjunta tuvo por objeto garantizar la factibilidad t&eacute;cnica de los planes y la equidad de las estipulaciones de los contratos, tanto de los contratos celebrados con anterioridad a la vigencia de la Ley 25561, como de aquellas operaciones autorizadas o cuya autorizaci&oacute;n se solicite en el futuro. Si la cuota se mantiene fija sin tomar en cuenta el aumento del precio del bien, resultar&iacute;a imposible el cumplimiento del contrato de ahorro pues las cuotas recaudadas no cubrir&iacute;an el importe necesario para la compra de la unidad a adjudicar.</p>
<p>La continuaci&oacute;n del contrato de prenda con registro, que se agrega a fojas 8, precisa que el monto original del contrato reconocido por el deudor en dicho acto resulta de multiplicar la cantidad de cuotas adeudadas por el valor de la cuota al momento de la presente celebraci&oacute;n (art. 2&deg;).</p>
<p>Asimismo, la suma adeuda se determinar&aacute;, seg&uacute;n el art. 3&deg;, de acuerdo con el siguiente procedimiento: a) Se establecer&aacute; el n&uacute;mero de cuotas pendientes de pago, exigibles o no. b) Se determinar&aacute; el valor de las cuotas teniendo en cuenta que cada una es la sesenteava parte del precio de lista de venta al p&uacute;blico, sugerido por el fabricante para un automotor de la misma marca y modelo referenciada en la solicitud de adhesi&oacute;n suscripta por el deudor, m&aacute;s los cargos por administraci&oacute;n que representa un % calculado sobre la base del precio al p&uacute;blico de la unidad definido anteriormente. c) El resultado de la multiplicaci&oacute;n de la cantidad de cuotas determinadas en a) por el valor de cada una de ellas determinado en b) constituye el monto adeudado a determinado momento.</p>
<p>De acuerdo a la cl&aacute;usula 4&deg;, en caso de ejecuci&oacute;n del presente contrato el monto establecido, seg&uacute;n el punto 3 c) ser&aacute; considerado como suma cierta adeudada, al solo efecto de la iniciaci&oacute;n del juicio, hasta tanto se practique la liquidaci&oacute;n final. En la misma se incluir&aacute;n las eventuales modificaciones del importe adeudado que correspondiente efectuar de acuerdo a lo previsto en dicho contrato. Todo ello sin perjuicio de la mora autom&aacute;tica convenida. </p>
<p>Sabido es que en los contratos para fines determinados bajo la modalidad de "grupos cerrados", como es el caso de autos, el importe de las cuotapartes podr&aacute; quedar sujeto al valor m&oacute;vil que corresponda en la oportunidad u oportunidades previstas en los contratos. Consecuentemente, no existe &oacute;bice para que, respetando la regla del art. 1197 del C&oacute;digo Civil, el planteo de la actora pueda prosperar. Entonces, habr&aacute; de continuarse hasta el pago efectivo con el sistema de c&aacute;lculo de la deuda previsto en el contrato del ejecutado. (C&aacute;mara Nacional de Apelaciones en lo Comercial, sala E, 20/02/2003, "C&iacute;rculo de Inversores S.A. de Ahorro v. Beltzer, Jos&eacute; F. y otros", JA 2.003 - III, 60; puede verse: Tercera C&aacute;mara de Apelaciones en lo Civil y Comercial de Mendoza, en autos N&deg; 52.567 "Volkswagen SA de Ahorro para fines determinados c/ Heredia Noelia Ver&oacute;nica p/ ejecuci&oacute;n prendaria", 21/12/2.017).</p>
<p>Como argumento novedoso, la juez de primera instancia entiende aplicable la Ley 24240 de Defensa del Consumidor, a favor de un demandado que ha sido declarado rebelde. Tal como lo ha sostenido la Suprema Corte de Justicia de Mendoza "el principio iuria novit curia es una regla ampliamente conocida en el derecho procesal civil. Las partes se defienden de los hechos y no del derecho invocado por la contraria; por eso, como regla, no hay violaci&oacute;n del derecho de defensa en juicio si el juez, sin modificar esos hechos y sin cambiar la acci&oacute;n deducida, aplica el derecho que corresponde al caso. No se ha denunciado ni la existencia de un il&iacute;cito penal ni un delito civil. La opci&oacute;n es si debe aplicar las normas generales de los contratos civiles y comerciales, o las previsiones de la Ley 24240. Al ejercer esta opci&oacute;n la aplicaci&oacute;n de que el juez conoce el derecho no genera ninguna violaci&oacute;n al derecho de defensa desde que no hay dudas que la relaci&oacute;n contractual planteada se enmarca en los arts. 1 inc. b, 2, 19 y 20 Ley 24240, ley que expresamente en el art. 65 establece que sus disposiciones son de orden p&uacute;blico". (Suprema Corte de Justicia de Mendoza, Sala I, expte. N&deg; 79943, "Leytes, Teresa Estela en J&deg; 18.288 Leytes, Teresa Estela en J&deg; 715.441 Leytes c/Sagarraga p/da&ntilde;os y Perjuicios s/Inc. Cas.", 18/12/2004, LS 346 - 148).</p>
<p>No obstante, en lo que aqu&iacute; interesa, se advierte que la cuesti&oacute;n planteada por la apelante ha llegado a la jurisprudencia que ha validado este tipo de cl&aacute;usulas. As&iacute;, se ha dicho que "resulta procedente la multa impuesta a una administradora de ahorro previo por infracci&oacute;n al art. 19 de la Ley de Defensa del Consumidor, pues la sancionada aplic&oacute; unilateralmente la variaci&oacute;n producida en el valor m&oacute;vil de la cuota antes de que entrara en vigencia la Resoluci&oacute;n N&deg; 9/2002 de la Inspecci&oacute;n General de Justicia que es la que permite tal aplicaci&oacute;n" y que "a efectos de graduar la sanci&oacute;n que corresponde aplicar a una administradora de ahorro previo por haber aumentado la cuota estando ello prohibido por la Resoluci&oacute;n N&deg; 1/2002 de la Inspecci&oacute;n General de Justicia, debe ponderarse la gravedad de la infracci&oacute;n y el indiscutible riesgo y perjuicio social que dicha pr&aacute;ctica reprochable ocasiona, en tanto se trata de una empresa que ocupa un lugar relevante en el mercado y sus servicios son utilizados masivamente". En este caso, no se puso en discusi&oacute;n la validez misma de la cl&aacute;usula sino la aplicaci&oacute;n temporal que hab&iacute;a hecho la administradora del plan de ahorro. (C&aacute;mara de Apelaciones en lo Contenciosoadministrativo y Tributario de la Ciudad Aut&oacute;noma de Buenos Aires, sala II, 03/06/2008, "Plan Rombo S.A. de Ahorro para Fines Determinados c. Ciudad de Buenos Aires", L. L. Online, cita Online: AR/JUR/6249/2008).</p>
<p>Con posterioridad, se ha dicho que "en tanto la resoluci&oacute;n conjunta 366/2002 y 85/2002 de los Ministerios de Justicia y Derechos Humanos y de Econom&iacute;a, dio continuidad al r&eacute;gimen de la resoluci&oacute;n conjunta 950 y 351 del ex Ministerio de Econom&iacute;a y Obras y Servicios P&uacute;blicos y ex Ministerio de Justicia, no exist&iacute;a impedimento proveniente de la Ley 25561 y disposiciones complementarias para que se contin&uacute;e con el sistema de c&aacute;lculo de la deuda previsto en el contrato de ahorro previo para fines determinados, seg&uacute;n el cual la cuota se establec&iacute;a de conformidad con el precio de un producto determinado en el o los momentos que convengan las partes al efecto". (C&aacute;mara Nacional de Apelaciones en lo Comercial, sala E, 10/10/2007, "Olivares, Armando N. v. Scania Plan S.A. de Ahorro para Fines Determinados", L. L. on line, cita Online: 35021100).</p>
<p>La recurrente el&iacute;pticamente sortea los argumentos expuestos por la juez para rechazar el recurso de aclaratoria, motiv&aacute;ndose de este modo el recurso de apelaci&oacute;n. Justifica el funcionamiento del sistema de ahorro previo y la modalidad en la determinaci&oacute;n del valor de la cuota, lo que resulta suficiente desde el punto de vista de la t&eacute;cnica recursiva (Art. 137 del C.P.C.), toda vez que argumentando a trav&eacute;s de esos dos ejes que sustentan el escrito recursivo se proporcionan las razones por las que la cl&aacute;usula ya indicada no es abusiva.</p>
<p>Asimismo, el formulario 03 de fojas 06 mencionado por la juez de primera instancia indica que el contrato no tiene cl&aacute;usula de actualizaci&oacute;n, y ello no puede ser expuesto de otro modo pues es sabido que desde la entrada en vigencia de la Ley 23928 de Convertibilidad esas cl&aacute;usulas de ajuste fueron prohibidas, quedando comprometido el orden p&uacute;blico econ&oacute;mico de ser incluidas en alg&uacute;n contrato. Ello est&aacute; consignado en un formulario tipo que provee el Registro de la Propiedad del Automotor, y en el contrato de prenda, tal como surge de la transcripci&oacute;n que efectuara m&aacute;s arriba, se incluye una modalidad en la determinaci&oacute;n del precio que tiene en cuenta la variaci&oacute;n que en el mercado tiene el valor del automotor que se entregara al demandado Sgrignieri.</p>
<p>Adem&aacute;s de que nada ha planteado al respecto el demandado que no s&oacute;lo dej&oacute; de pagar cuando ya hab&iacute;a obtenido el automotor, sino que ni siquiera mostr&oacute; inter&eacute;s alguno en defenderse en esta causa, el procedimiento explicitado m&aacute;s arriba y que surge del convenio adicional al contrato de prenda que aqu&iacute; ha sido acompa&ntilde;ado por la parte actora, no se hace m&aacute;s que fijar el valor de mercado del veh&iacute;culo al momento de la adquisici&oacute;n para su entrega al adjudicatario. La abusividad de la cl&aacute;usula no fue planteada por &eacute;ste, que - recalco - fuera declarado rebelde. Dicha abusividad no se muestra en forma palmaria ni evidente, pues en su escrito recursivo la actora se encarga de proporcionar los fundamentos f&aacute;cticos y normativos que permiten introducir dicha modalidad en la determinaci&oacute;n del precio.</p>
<p>VII.- En consecuencia, corresponde admitir el recurso de apelaci&oacute;n interpuesto por la parte actora, Volkswagen S.A. de Ahorro para fines determinados, y modificar la sentencia de fojas 44 y su aclaratoria de fojas 49/50, adicion&aacute;ndole al capital de condena reclamado conforme a la certificaci&oacute;n contable acompa&ntilde;ada, la suma que resulte de liquidar el ajuste pactado en el contrato de prenda, intereses e IVA sobre intereses.</p>
<p>AS&Iacute; VOTO.</p>
<p>Sobre la primera cuesti&oacute;n, el Dr. CLAUDIO ALEJANDRO FERRER adhiere por sus fundamentos al voto que antecede.</p>
<p>SOBRE LA SEG&Uacute;NDA CUESTI&Oacute;N, EL SR. JUEZ DE C&Aacute;MARA, DR. CLAUDIO F. LEIVA DIJO:</p>
<p>Las costas deben ser impuestas a la parte demandada que resulta vencida (Arts. 35 y 36 del C.P.C.). </p>
<p>AS&Iacute; VOTO.</p>
<p>Sobre la segunda cuesti&oacute;n, el Dr. CLAUDIO ALEJANDRO FERRER adhiere por sus fundamentos al voto precedente.</p>
<p>Con lo que se dio por concluido el presente acuerdo dict&aacute;ndose sentencia, la que en su parte resolutiva dice as&iacute;:</p>
<p>SENTENCIA:</p>
<p>Y VISTOS:</p>
<p>Por lo que resulta del acuerdo precedente, el Tribunal</p>
<p>RESUELVE:</p>
<p>1&deg; Admitir el recurso de apelaci&oacute;n interpuesto por la parte actora, Volkswagen S.A. de Ahorro para fines determinados, y en consecuencia, modificar la sentencia de fojas 44 y su aclaratoria de fojas 49/50: "I.- Hacer lugar a la demanda instada por Volkswagen Sociedad An&oacute;nima de Ahorro Para Fines Determinados contra Pablo Javier Sgrignieri Ozan, ordenando que prosiga el tr&aacute;mite del presente juicio hasta que el actor se haga &iacute;ntegro pago del capital reclamado de PESOS CIENTO OCHENTA Y SIETE MIL SEISCIENTOS SETENTA CON 95/100 ($ 187.670,95), seg&uacute;n surge de la certificaci&oacute;n contable obrante en copia a fs. 9, con m&aacute;s la suma que resulte de liquidar el ajuste pactado en el contrato de prenda, intereses e IVA sobre intereses".</p>
<p>2&deg; Imponer las costas de alzada a la parte demandada vencida (Arts. 35 y 36 del C.P.C.).</p>
<p>3&deg; Diferir la regulaci&oacute;n de honorarios de los profesionales intervinientes hasta que existan elementos para practicarla.</p>
<p>C&Oacute;PIESE, REG&Iacute;STRESE, NOTIF&Iacute;QUESE Y BAJEN.</p>
<p>Dr. Claudio F. Leiva - Dr. Claudio A. Ferrer.</p>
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
