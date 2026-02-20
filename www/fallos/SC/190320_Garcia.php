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
	//case "laley": $web="informacionlegal.com.ar"; $mas=""; break;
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


<title>Caratula</title>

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
	<div class="expediente">Carátula .</div>
	<div class="tribunal">Segunda C&aacute;mara del Trabajo, Mendoza .</div>
	<div class="fecha">21/02/2019 .</div>
</div><!-- datos -->
		
<div id="ediOrigen" class="origen">	
<!-- EL DIAL -->
	<div class="editorial"><a href="<?php echo $web; ?>" title="el Dial.com" target="_blank" ><img src="../images/editor/elDial205x45.png">- Citar: AAB320 .</a></div>
<!-- EL DIAL -->


<!--IJ / LEJISTER	-->  	
	<div id="ij">
		<div class="editorial"><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><img src="../images/editor/lejister218x34.png">- Cita: IJ-DCCXL-698 .</a></div>
		<p class="voces"><span class="eti">Voces: </span>Accidente de Trabajo - VOCES </p>		
		<div class="sumarios">
			<p class="eti">Sumarios</p>
			<ol>
				<li>Corresponde admitir la demanda por enfermedad accidente, en tanto la falta de hechos de agresi&oacute;n directa al empleado no implica, necesariamente, que no haya desarrollado un cuadro psiqui&aacute;trico y f&iacute;sico, a partir del ambiente de trabajo perjudicial en el que prest&oacute; tareas, por conflictos interpersonales o por cualquier otra causa, m&aacute;xime cuando para la seguridad social no es la culpa del empleador el aspecto relevante a efectos de fijar la cobertura del sistema, sino la p&eacute;rdida de la salud laboral, que genera incapacidad ganancial o directamente discapacidad funcional. </li>
				<li>El concepto de enfermedad profesional tiene la omnicomprensividad necesaria para trascender los l&iacute;mites de los listados cerrados de enfermedades, los que ofician como presunci&oacute;n autoejecutiva de la cobertura en la hip&oacute;tesis de que se den los tres o cuatro extremos que los contienen (patolog&iacute;a, actividad que la ocasiona, nivel de exposici&oacute;n y agente causal presente en la actividad. </li>
			</ol>                		
		</div><!--sumarios-->
	</div><!-- IJ -->	
  	  
<!-- MICROJURIS-->	
	<div id="microjuris">
		<div class="editorial"><a href="<?php echo $web; ?>" title="Microjuris" target="_blank"><img src="../images/editor/microjuris304x45.png" alt="microjuris.com"> - Cita: MJ-JU-M-118496-AR | MJJ118496 | MJJ118496</a></div>
		<p class="voces">- VOCES -</p>
		
		<p class="resumen">Ilegitimidad del despido decidido por la empleadora por la supuesta incompatibilidad de un cargo ejercido por el actor en la administraci&oacute;n p&uacute;blica, cuando dicha situaci&oacute;n fue tolerada durante ocho a&ntilde;os.</p>
		
		<div class="sumarios">
			<p class="eti">Sumarios</p>
			<p>1.-Debe anularse el fallo que rechaz&oacute; la demanda por despido deducida, pues no result&oacute; aceptable que la empleadora pretendiera denunciar la incompatibilidad entre los cargos detentados por el actor en la funci&oacute;n p&uacute;blica ocho a&ntilde;os despu&eacute;s de haber aceptado esa situaci&oacute;n; por el contrario debi&oacute; hacer las denuncias pertinentes en cuanto acept&oacute; la funci&oacute;n o no haber reservado el puesto de trabajo al ser designado en la repartici&oacute;n nacional.</p>
			
			<p>2.-Pretender aplicar una infracci&oacute;n que pudo haberse cometido en otro trabajo y en el marco de una Ley administrativa, como causal de extinci&oacute;n del contrato de trabajo privado que lo un&iacute;a con la demandada, cuando fue ella misma la que acord&oacute; que le reservar&iacute;a el puesto de trabajo mientras se desempe&ntilde;aba en dicha funci&oacute;n p&uacute;blica, no resiste ning&uacute;n tipo de justificativo; ello, pues la empleadora no tiene injerencia en el &aacute;mbito administrativo ni mucho menos puede determinar nulidades en el ejercicio de funciones p&uacute;blicas.
			</p>
		</div>
  </div><!--microjuris-->
  
</div><!--ediOrigen-->		

		
<div id="texto" class="texto">	
	<p class="cen"><b><u>C&aacute;mara del Trabajo de Mendoza - C&aacute;m. 2&ordf; del Trabajo</u></b></p>
	<p class="der">Mendoza, 21 de Febrero de 2019.-&nbsp;</p>
	<p>RESULTA:</p>

</div>


<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>
</div><!--contenedor-->
<script language="javascript" type="text/javascript">

</script>

</body>
</html>
