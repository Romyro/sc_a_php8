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
	<div class="expediente">Car&aacute;tula</div>
	<div class="fecha">28/06/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">
		<div id="actualidad">	
			<p><a href="<?php echo $web; ?>" target='_blank' title="Actualidad Juridica"><span class="rojo">ACTUALIDAD JUR&Iacute;DICA</span></a> - <span class="cita rojo">C&oacute;digo Un&iacute;voco: 19607</span></p>	
			<p class="rojo">GUARDA CON FINES DE ADOPCI&Oacute;N A UN PARIENTE. Etapas del procedimiento. Declaraci&oacute;n en situaci&oacute;n de adoptabilidad. V&iacute;nculo filial paterno indeterminado. ENTREGA DIRECTA: Procedimiento iniciado durante la vigencia del C&oacute;digo Velezano. Determinaci&oacute;n del derecho aplicable. Art. 7 CCYC. Pretensos adoptantes no inscriptos en el RUAGA. Contralor judicial</p>
			<p><b>El Caso: </b>El a quo resolvi&oacute; declarar en situaci&oacute;n de adoptabilidad y otorgar la guarda con fines de adopci&oacute;n de una ni&ntilde;a de casi 3 a&ntilde;os de edad -con v&iacute;nculo filial paterno indeterminado-, a parientes con quienes conviv&iacute;a desde su tercera semana de vida, luego de la entrega directa que de la misma efectuara la progenitora (sobrina nieta y ahijada de bautismo de la pretensa guardadora). El procedimiento de marras se inici&oacute; durante la vigencia del C&oacute;digo Velezano, habi&eacute;ndose cumplimentado parte del mismo, al amparo de dicha normativa. </p>
			
			<div class="sumarios">
				<p>1. La guarda con fines de adopci&oacute;n, en el sistema del CCC, se ha dise&ntilde;ado   considerando que a la declaraci&oacute;n en situaci&oacute;n de adoptabilidad sigue su   discernimiento en favor de personas inscriptas en el Registro de   adoptantes (arg. arts. 609 inc. c), 612, 613 y 614 del CCC) prohibiendo   la entrega directa en guarda (art. 611 CCC) excepto que se compruebe   judicialmente que la elecci&oacute;n de los progenitores se funda en la   existencia de un v&iacute;nculo de parentesco.</p>
				<p>2. Tanto en los t&eacute;rminos del art. 316 in fine, del CC como en los t&eacute;rminos   del actual art. 612 del CCC, la guarda con fines de adopci&oacute;n exige la   intervenci&oacute;n del juez otorg&aacute;ndola. De este modo, resulta que por virtud   del art. 7 del CCC corresponde aplicar inmediatamente el texto vigente a   la plataforma f&aacute;ctica para determinar si puede o no acogerse la   pretensi&oacute;n articulada.</p>
		  </div><!--class=sumarios-->
		</div>	
		
		<div id="eldial">			
			<p><a href="<?php echo $web; ?>" title="elDial.com" target="_blank"><span class="azul">el</span><span class="rojo">Dial.</span><span class="azul">com</span></a>&nbsp;-&nbsp;<span class="rojo cita">AAA7CE</span></p>
			<p class="celeste">TRABAJADORES DESPEDIDOS DE LA AGENCIA TELAM. Se   confirma la sentencia que admiti&oacute; medida cautelar, suspendiendo los   efectos del despido de un grupo de trabajadores, hasta que se resuelva   la pretensi&oacute;n de nulidad de la desvinculaci&oacute;n en el proceso de conocimiento.</p>
			<p>CARATAULA AGAIN</p>
			<div class="sumarios">
				<p class="azul">TRABAJADORES DESPEDIDOS DE LA AGENCIA TELAM. MEDIDA CAUTELAR. Se confirma sentencia, en cuanto SUSPENDE LOS EFECTOS DEL DESPIDO, hasta que se resuelva la pretensi&oacute;n de nulidad del mismo. Proceso de conocimiento. Funci&oacute;n preventiva. Reparaci&oacute;n del da&ntilde;o. Art&iacute;culos 1710 al 1713 del C&oacute;digo Civil y Comercial. Interpretaci&oacute;n normativa. Una vez efectivizada la medida cautelar la actora deber&aacute; presentar la demanda. Plazo </p>
				<p>&ldquo;(&hellip;) corresponde confirmar la sentencia de origen en tanto suspende los efectos del despido hasta que se resuelva la pretensi&oacute;n de nulidad del despido en el proceso de conocimiento, que deber&aacute; iniciarse so pena de caducidad de la medida cautelar (art&iacute;culo 207 CPCCN).&rdquo; </p>
				<p>&ldquo;La sanci&oacute;n del nuevo c&oacute;digo civil y comercial de la Naci&oacute;n ha marcado un antes y un despu&eacute;s en lo que respecta al derecho de da&ntilde;os, pues si bien el deber de prevenci&oacute;n se encontraba impl&iacute;cito ya en el principio constitucional de no da&ntilde;ar a otro -alterum non laedere- (art&iacute;culo 19 CN), y el principio supraconstitucional de tutela judicial efectiva, la incorporaci&oacute;n al c&oacute;digo de fondo de los art&iacute;culos 1710 al 1713 incluido, puso fin a la discusi&oacute;n acerca de si dicho principio deb&iacute;a ser interpretado de manera restrictiva &ndash;el que da&ntilde;a repara- o de manera amplia, es decir, incluyendo en &eacute;ste el deber de adoptar las precauciones necesarias para evitar el da&ntilde;o.&rdquo; </p>
		  </div>
		</div>	
		
		<div id="erreius">
			<p><a href="<?php echo $web; ?>" title="Erreius" target="_blank"><img src="editoriales/images/erreius-logo-rojo.png" alt="Erreius" width="70"></a> - <span class="cita">
Cita digital: IUSJU000000</span></p>
			<p>Se hace lugar a la demanda interpuesta y se condena al Gobierno de la Ciudad de Buenos Aires a indemnizar a la actora (ama de casa) por los da&ntilde;os y perjuicios que habr&iacute;a sufrido en virtud del accidente ocurrido en la v&iacute;a p&uacute;blica en momentos en que se encontraba cruzando una calle cuando involuntariamente introdujo su pierna derecha en un agujero que presentaba la tapa met&aacute;lica de un sumidero destruido.</p>
			
			<div class="sumarios">
				<p>PRUEBA ANTICIPADA <br>Admisibilidad. Apreciaci&oacute;n judicial <br>Las medidas de prueba anticipada no deben ser permitidas m&aacute;s all&aacute; de lo estrictamente necesario, pues -de otro modo- podr&iacute;an quedar comprometidos los principios de igualdad y lealtad, al procurarse una de las partes informaciones por la v&iacute;a jurisdiccional sin la plenitud del contradictorio. As&iacute;, solo si se comprueba que la parte que la propone est&aacute; expuesta a perder la prueba o que esta pueda resultar imposible o muy dificultosa en el per&iacute;odo de prueba, se debe admitir la producci&oacute;n anticipada.</p>
				<p>PRUEBA ANTICIPADA <br>Admisibilidad. Apreciaci&oacute;n judicial <br>Las medidas de prueba anticipada no deben ser permitidas m&aacute;s all&aacute; de lo estrictamente necesario, pues -de otro modo- podr&iacute;an quedar comprometidos los principios de igualdad y lealtad, al procurarse una de las partes informaciones por la v&iacute;a jurisdiccional sin la plenitud del contradictorio. As&iacute;, solo si se comprueba que la parte que la propone est&aacute; expuesta a perder la prueba o que esta pueda resultar imposible o muy dificultosa en el per&iacute;odo de prueba, se debe admitir la producci&oacute;n anticipada.</p>
		  </div>
			
		</div>
		
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><span class="rojo">IJ Editores</span></a> - <span class="cita rojo">Cita: IJ-XDIII-219</span></p>
			<p><label>Voces: </label>Daño - Eximentes de la Responsabilidad - Deber de Seguridad - Responsabilidad del Banco</p>
			<p class="centro";><img src="SC/ij.png" alt="cuantificaci&oacute;n"></p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<ul>
				  <li> Corresponde condenar a un banco a indemnizar por da&ntilde;os a un cliente   que fue asaltado y herido luego de extraer dinero en una de sus   sucursales, en tanto se acredit&oacute; que el accionante fue <em>marcado</em>&nbsp;cuando   extra&iacute;a efectivo dentro del establecimiento y lo siguieron hasta la   empresa en la que trabajaba, por lo que el banco desatendi&oacute; su deber de   seguridad, ya que el hecho de no advertir que alguien deambulara por el   lugar sin destino concreto fue un eslab&oacute;n no menor en el iter delictivo   que concluy&oacute; en el lamentable hecho, m&aacute;xime cuando la modalidad de robo   empleada por los delincuentes no puede ser alegada como un hecho   imprevisible por la accionada, pues resulta de p&uacute;blico conocimiento que   existen bandas que, aprovech&aacute;ndose justamente de las falencias de las   entidades bancarias, ingresan a las sucursales con el &uacute;nico objetivo de <em>marcar</em>&nbsp;a los clientes para luego asaltarlos.</li>
			  </ul>
				<br>
                <ul>
                  <li> El banco privado, como profesional y protagonista de la planificaci&oacute;n   de sus funciones, se encuentra impedido de alegar, en general, el caso   fortuito o de fuerza mayor como situaciones de imprevisi&oacute;n, dado que   debe realizar una mayor evaluaci&oacute;n de riesgos, lo que le permite   advertir los inconvenientes funcionales propios de su actividad, como   que cuando cualquier persona pod&iacute;a observar los movimientos de los   clientes en la caja de la sucursal, un atraco a la salida del banco   resulta previsible.</li>
                </ul>
                <br>
                <ul>
                  <li> El asalto a mano armada, luego de la salida de un banco, aun cuando   &eacute;ste ocurra a distancia del mismo no configura por s&iacute; solo una   circunstancia eximente de responsabilidad, sobre todo teniendo en cuenta   la frecuencia de este tipo de hechos, que los torna previsibles. Para   considerar configurado un eximente, debe tratarse de situaciones   excepcionales; por ejemplo, hechos de vandalismo, robos en banda, que   son hechos abruptos y extraordinarios que no pueden resistirse.</li>
                </ul>
                <p>&nbsp;</p>
			
		  </div>
		</div>
		
		<div id="microjuris">
			<p><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><span class="azul">Microjuris</span><span class="celeste">.com</span></a> - <span class="cita azul">Cita: MJ </span></p>
			<p class="azul">DAÑOS Y PERJUICIOS - MÉDICOS - RESPONSABILIDAD MÉDICA - CÓDIGO CIVIL Y COMERCIAL DE LA NACIÓN - PERSONA RECIÉN NACIDA - RESPONSABILIDAD CIVIL - NEGLIGENCIA</p>
			<p>Se rechaza la demanda por deficiente atención médica de un recién nacido ya que no resulta posible tener por acreditado que la sepsis que sufrió fue provocada por la canalización umbilical.</p>
			<p class="centro">Cuadro Cuantificatorio<br>&nbsp;<br><img src="/fallos/01CC03/52248.png" border="0"  ></p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<p>1.-Corresponde rechazar la demanda por los da&ntilde;os y perjuicios   derivados de la deficiente atenci&oacute;n m&eacute;dica de un reci&eacute;n nacido, ya que   no se ha logrado acreditar que la canalizaci&oacute;n umbilical deriv&oacute; en la   sepsis del paciente ni que el tratamiento antibi&oacute;tico que se le brind&oacute;   haya sido incorrecto y se demostr&oacute; la absoluta necesariedad de tal   pr&aacute;ctica en virtud de que era urgente encontrar una v&iacute;a apta para   suministrar los medicamentos que requer&iacute;a el paciente a los fines de su   recuperaci&oacute;n. <br><br>
				  2.-En materia de responsabilidad profesional   m&eacute;dica, el galeno debe poner a disposici&oacute;n del paciente todos los medios   a su alcance, sus conocimientos, sus habilidades y los cuidados   requeridos por el cuadro de la enfermedad, para lograr su curaci&oacute;n o   mejor&iacute;a, lo que incluye un diagn&oacute;stico correcto y una terap&eacute;utica   eficaz, desde el momento en que se inicia su relaci&oacute;n hasta su   extinci&oacute;n. <br></p>
			</div>
		</div>
			
		<div id="rubinzal">			
			<p class="azul";><a href="<?php echo $web; ?>" title="Rubinzal Online" target="_blank">RUBINZAL ONLINE</a> - <span class="cita">Cita: RC J 5057/18</span></p>	
			<div class="sumarios">
				<h4>Alimentos</h4>
				<p>Resulta   ser un elemento dirimente a los fines de dilucidar si el rubro   vi&aacute;ticos/vianda debe ser o no incluido en la base de c&aacute;lculo para   establecer la cuota alimentaria, analizar si el pago de dicho &iacute;tem en   rigor resulta un recurso para "disfrazar" el salario, esto es, si las   sumas pagadas resultan acordes o no para cubrir los gastos a los que   est&aacute;n destinadas (alojamiento, comidas, etc.), dependiendo ello de las   especiales circunstancias de cada caso particular, debiendo tambi&eacute;n   analizarse la implicancia que tiene adoptar una u otra soluci&oacute;n en el   monto final de la cuota. Y en autos, de los bonos y liquidaciones de   haberes acompa&ntilde;ados, surge que el demandado se desempe&ntilde;a como personal   administrativo -Jefe de Divisi&oacute;n Administrativa I, prestando servicios   en la Secretar&iacute;a T&eacute;cnica; que el importe por vi&aacute;ticos se encuentra   incorporado al salario como un adicional m&aacute;s, sin exigir rendici&oacute;n de   cuentas por los gastos efectivamente realizados. Por ende, no   corresponde excluirlo de la base de c&aacute;lculo, toda vez que el interesado   no ha invocado ni probado que para desarrollar su trabajo deba   trasladarse o hacerlo en horarios en los que sufrague gastos de comida   y/o habitaci&oacute;n de su bolsillo.</p>
			</div>
			
			
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		

		

		
<div id="texto" class="datos">
	<p>PEGAR TEXTO DEL FALLO</p>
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
