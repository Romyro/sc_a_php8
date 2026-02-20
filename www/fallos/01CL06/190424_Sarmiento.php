<?php
include("../funciones/ip.php");
//$edi="actualidad";
$edi="eldial";
//$edi="erreius";
//$edi="ij";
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
	case "laley": $web="https://informacionlegal.com.ar"; $mas=""; break;
	case "microjuris": $web = "http://ar.microjuris.com"; break;
	case "rubinzal": $web="http://www.rubinzalonline.com.ar"; break;
}//end switch
if($Ip==""){header("Location: $web"); exit; }

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html lang="es">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">	
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="../../minionpro/fuentes.css" rel="stylesheet">
<link href="../css/editoriales.css" rel="stylesheet">


<title>Sarmiento</title>

<style>

</style>

</head>

<body style="background-color:#FFffFF">

<div id="contenedor" style="background-color:#FFFFFF">
<div id="top">
	<h1>PODER JUDICIAL MENDOZA</h1>
	<h2>BIBLIOTECA &quot;MART&Iacute;N ZAPATA&quot;</h2>
</div><!--top-->	



<div class="datos">	
	<div class="expediente">Sarmiento, Juan Pablo c/ Asociaci&oacute;n Mendocina de Esclerosis M&uacute;ltiple p/ despido </div>
	<div class="tribunal">Sexta C&aacute;mara del Trabajo, Mendoza </div>
	<div class="fecha">24/04/2019 </div>
</div><!-- datos -->
		
<div id="ediOrigen" class="origen">	
<!-- EL DIAL -->
	<div id="eldial">
		<div class="editorial"><a href="<?php echo $web; ?>" title="el Dial.com" target="_blank" ><img src="../images/editor/elDial205x42.png" alt="elDial.com">&nbsp;- Citar: AAB36B </a></div>
		<p class="resumen">PROFESIONALES DE LA SALUD. Entre el kinesi&oacute;logo y la instituci&oacute;n m&eacute;dica existi&oacute; un v&iacute;nculo laboral subordinado, a pesar de que dicha relaci&oacute;n no se encontraba registrada. Resulta operativa la presunci&oacute;n prevista en el art&iacute;culo 23 de la LCT. .</p>
		<p class="caratula">Autos n&ordm; 151.209 - &quot;Sarmiento, Juan Pablo c/ Asociaci&oacute;n Mendocina de Esclerosis M&uacute;ltiple p/ despido&quot; - SEXTA C&Aacute;MARA DEL TRABAJO DE MENDOZA (MENDOZA) - 24/04/2019</p>
		<p class="voces">CONTRATO DE TRABAJO. PROFESIONALES DE LA SALUD. Kinesi&oacute;logo. Instituciones m&eacute;dicas. Naturaleza jur&iacute;dica de la relaci&oacute;n. V&Iacute;NCULO LABORAL SUBORDINADO. Presunciones. Art. 23 de la LCT. Ausencia de registraci&oacute;n. DESPIDO INDIRECTO. Arts. 242 y 246 de la LCT. Injuria patronal. Justificaci&oacute;n del despido decidido por el trabajador </p>
	  <div class="sumarios">
 		<p>&ldquo;As&iacute;, la Corte Suprema de Justicia de la Naci&oacute;n, ha fallado que: &ldquo;La naturaleza jur&iacute;dica de una instituci&oacute;n debe ser definida, fundamentalmente, por los elementos que la constituyen, con independencia del nombre que el legislador o los particulares le atribuyan, m&aacute;xime cuando cualquier limitaci&oacute;n constitucional que se pretendiese ignorar bajo el ropaje del nomen juris ser&iacute;a inconstitucional&quot; (C.S.J.N., 01-09-09, &ldquo;P&eacute;rez, An&iacute;bal c. Disco S.A.&rdquo;).&rdquo; </p>
 		<p>&ldquo;Atendiendo la falta de contestaci&oacute;n de la demanda, entiendo que la accionada no ha logrado desvirtuar la operatividad de la presunci&oacute;n del art. 23 L.C.T., y que la actora ha demostrado la prestaci&oacute;n de servicios a su favor.&rdquo; </p>
 		<p>&ldquo;La doctrina y la jurisprudencia suelen emplear el vocablo &ldquo;injuria&rdquo; como sin&oacute;nimos de &ldquo;incumplimiento&rdquo;. Frente al &ldquo;incumplimiento grave&rdquo; por parte del empleador, el obrero puede extinguir el contrato de trabajo, pero tal decisi&oacute;n est&aacute; sujeta a los siguientes recaudos b&aacute;sicos: a) Contemporaneidad. b) Proporcionalidad y c) Notificaci&oacute;n por escrito (art. 243 L.C.T.).&rdquo;</p>
 		<p> &ldquo;En s&iacute;ntesis, a los fines de resolver la litis, tal como mencionara precedentemente, la prueba instrumental aportada por las partes, y la declaraci&oacute;n testimonial rendida, justifica la ruptura del contrato de trabajo por &uacute;nica responsabilidad del principal en los t&eacute;rminos de los arts. 242 y 246 L.C.T. y el apartamiento del principio de subsistencia, permanencia o continuidad del v&iacute;nculo laboral consagrado por el art. 10 L.C.T.&rdquo; </p>
	  </div><!--sumarios-->
	</div><!-- EL DIAL -->


</div><!--ediOrigen-->		

		
<div id="texto" class="texto">	<!--<p class="eti">Fallo</p>
	<p class="cen"><b><u>C&aacute;mara del Trabajo de Mendoza - C&aacute;m. 2&ordf; del Trabajo</u></b></p>
	<p class="der">Mendoza, 21 de Febrero de 2019.-&nbsp;</p>
	<p>RESULTA:</p>
-->
</div>
<iframe id="ifr" src="190424_Sarmiendo.pdf"></iframe>


<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>
</div><!--contenedor-->
<script language="javascript" type="text/javascript">

var pantalla = tamVentana();//alert(tam)
//var T = tam.split(",");
var tam = pantalla[1];
//alert(alto);
//tam = tam - 75;
//tam = tam - 25;
document.getElementById("ifr").style.height = tam + "px";
//alert(tam);
function tamVentana() {
 var tam = [0, 0];
 if (typeof window.innerWidth != 'undefined')
 {
  tam = [window.innerWidth,window.innerHeight];
 }
 else if (typeof document.documentElement != 'undefined'
   && typeof document.documentElement.clientWidth !=
   'undefined' && document.documentElement.clientWidth != 0)
 {
  tam = [
    document.documentElement.clientWidth,
    document.documentElement.clientHeight
  ];
 }
 else  {
  tam = [
    document.getElementsByTagName('body')[0].clientWidth,
    document.getElementsByTagName('body')[0].clientHeight
  ];
 }
 return tam;
}

</script>

</body>
</html>
