<?php 
header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php");
exit;
?><?php session_start(); include('novisible.php'); ?>
<?php
require_once('../Connections/juris_carga.php'); 
require_once('fun_cc_convertir_php.php');
//if ($sql_final) {echo $sql_final;exit;}
?>
<?php
$currentPage = $_SERVER["PHP_SELF"];
//echo "ver: ".$currentPage."<br><br>";
?>
<?php 
$t_libre = $GLOBALS['libre'];
if($_SESSION['libre']==""){
 $_SESSION['libre'] = $t_libre;
}
// echo "<br>libre: ".$_SESSION['libre']."<br>";

$t_tesauro = $GLOBALS['tesauro'];
if($_SESSION['tesauro']==""){
  $_SESSION['tesauro']=$t_tesauro;
}
//echo "<br>tesauro: ".$_SESSION['tesauro']."<br>";

$t_circ = $GLOBALS['circ'];
if($_SESSION['circ']==""){
   $_SESSION['circ']=$t_circ;
}   
//echo "<br>t_circ: ".$_SESSION['t_circ']."<br>";

$t_tribunal = $GLOBALS['tribunal'];
if($_SESSION['tribunal']==""){
   $_SESSION['tribunal']=$t_tribunal;
}
//echo "<br>t_tribunal: ".$_SESSION['t_tribunal']."<br>";
//exit;

$t_h_circunscripcion = $GLOBALS['h_circunscripcion'];
if($_SESSION['h_circunscripcion']==""){
   $_SESSION['h_circunscripcion']=$t_h_circunscripcion;
}
//echo "<br>t_h_circunscripcion: ".$_SESSION['t_h_circunscripcion']."<br>";

$t_h_tribunal = $GLOBALS['h_tribunal'];
if($_SESSION['h_tribunal']==""){
   $_SESSION['h_tribunal']=$h_tribunal;
}
//echo "<br>t_h_tribunal: ".$_SESSION['t_h_tribunal']."<br>";



/*
$t_h_mat_elegida = $GLOBALS['h_mat_elegida'];
if($_SESSION['h_mat_elegida']==""){
  $_SESSION['h_mat_elegida']=$t_h_mat_elegida;
}
echo "<br>h_mat_elegida: ".$_SESSION['h_mat_elegida']."<br>";

$t_h_mat_elegida_02 = $GLOBALS['t_h_mat_elegida_02'];
if($_SESSION['h_mat_elegida_02']==""){
  $_SESSION['h_mat_elegida_02']=$t_h_mat_elegida_02;
}
echo "<br>h_mat_elegida_02: ".$_SESSION['h_mat_elegida_02']."<br>";
*/

$t_numero = $GLOBALS['numero'];
if($_SESSION['numero']==""){
  $_SESSION['numero']=$t_numero;
}
//echo "<br>numero: ".$_SESSION['numero']."<br>";

$t_caratula = $GLOBALS['caratula'];
if($_SESSION['caratula']==""){
  $_SESSION['caratula']=$t_caratula;
}
//echo "<br>caratula: ".$_SESSION['caratula']."<br>";

$t_preopinante = $GLOBALS['preopinante'];
if($_SESSION['preopinante']==""){
  $_SESSION['preopinante']=$t_preopinante;
}
//echo "<br>preopinante: ".$_SESSION['preopinante']."<br>";

$t_pagina = $GLOBALS['pagina'];
if($_SESSION['pagina']==""){
  $_SESSION['pagina']=$t_pagina;
}
//echo "<br>pagina: ".$_SESSION['pagina']."<br>";

$t_h_CotaTemporal = $GLOBALS['h_CotaTemporal'];
if($_SESSION['h_CotaTemporal']==""){
  $_SESSION['h_CotaTemporal']=$t_h_CotaTemporal;
}
//echo "<br>h_CotaTemporal: ".$_SESSION['h_CotaTemporal']."<br>";

$t_fecha01 = $GLOBALS['fecha01'];
if($_SESSION['fecha01']==""){
  $_SESSION['fecha01']=$t_fecha01;
}
//echo "<br>fecha01: ".$_SESSION['fecha01']."<br>";

$t_fecha02 = $GLOBALS['fecha02'];
if($_SESSION['fecha02']==""){
  $_SESSION['fecha02']=$t_fecha02;
}
//echo "<br>fecha02: ".$_SESSION['fecha02']."<br>";

$t_libro = $GLOBALS['libro'];
if($_SESSION['libro']==""){
  $_SESSION['libro']=$t_libro;
}
//echo "<br>libro: ".$_SESSION['libro']."<br>";

$t_libronumero = $GLOBALS['libronumero'];
if($_SESSION['libronumero']==""){
  $_SESSION['libronumero']=$t_libronumero;
}
//echo "<br>libronumero: ".$_SESSION['libronumero']."<br>";

$t_fojas = $GLOBALS['fojas'];
if($_SESSION['fojas']==""){
  $_SESSION['fojas']=$t_fojas;
}
//echo "<br>fojas: ".$_SESSION['fojas']."<br>";

$t_normas = $GLOBALS['normas'];
if($_SESSION['normas']==""){
  $_SESSION['normas']=$t_normas;
}
//echo "<br>normas: ".$_SESSION['normas']."<br>";

$t_ley_numero = $GLOBALS['ley_numero'];
if($_SESSION['ley_numero']==""){
  $_SESSION['ley_numero']=$t_ley_numero;
}
//echo "<br>ley_numero: ".$_SESSION['ley_numero']."<br>";
$t_h_nombrenorma = $GLOBALS['h_nombrenorma'];
if($_SESSION['h_nombrenorma']==""){
   $_SESSION['h_nombrenorma']=$t_h_nombrenorma;
  }


$t_articulo = $GLOBALS['articulo'];
if($_SESSION['articulo']==""){
  $_SESSION['articulo']=$t_articulo;
}
//echo "<br>articulo: ".$_SESSION['articulo']."<br>";

?>
<?php 
if (!$sql_final)
{
  require_once('fun_cc_php.php');
  //echo $sql_final;
}
else 
{
  $sql_final = str_replace("\\","",$sql_final);
//  $sql_final = str_replace("\'","'",$sql_final);
  //echo "Siguiente: " .$sql_final;
}

?>
<?php
$maxRows_consulta = 10;
$pageNum_consulta = 0;
if($num_pagina==""){$num_pagina=1;}
if (isset($_GET['pageNum_consulta'])) {
  $pageNum_consulta = $_GET['pageNum_consulta'];
  $num_pagina = $_GET['contador'];
  $num_pagina = $num_pagina + 1;
}
$startRow_consulta = $pageNum_consulta * $maxRows_consulta;
mysql_select_db($database_juris_carga, $juris_carga);
$query_consulta = "SELECT DISTINCT cc_sumarios.sumario, cc_referencias.sumario, cc_fallos.*, cc_sumarios.materia, cc_sumarios.thesauro, cc_sumarios.voces, cc_sumarios.texto from cc_sumarios, cc_fallos, cc_referencias where $sql_final";

//echo "<br> sql_final: ".$sql_final."<br>";
//echo "<br>".$query_consulta."<br>";
//exit;
$query_limit_consulta = sprintf("%s LIMIT %d, %d", $query_consulta, $startRow_consulta, $maxRows_consulta);
//echo "<br>".$query_limit_consulta."<br>";
$consulta = mysql_query($query_limit_consulta, $juris_carga) or die(mysql_error());
$row_consulta = mysql_fetch_assoc($consulta);
//echo "filas: ".count($row_consulta);
//exit;
//if(1<= count($row_consulta))
//{
	if (isset($_GET['totalRows_consulta'])) {
	  $totalRows_consulta = $_GET['totalRows_consulta'];
	} else {
	  $all_consulta = mysql_query($query_consulta);
	  $totalRows_consulta = mysql_num_rows($all_consulta);
	}
	$totalPages_consulta = ceil($totalRows_consulta/$maxRows_consulta)-1;
	
	//echo "filas ".$totalRows_consulta;
	
	$queryString_consulta = "";
	if (!empty($_SERVER['QUERY_STRING'])) {
	  $params = explode("&", $_SERVER['QUERY_STRING']);
	  $newParams = array();
	  foreach ($params as $param) {
		if (stristr($param, "pageNum_consulta") == false && 
			stristr($param, "totalRows_consulta") == false &&
			stristr($param, "sql_final") == false) {  // analizar 
		  array_push($newParams, $param);
		}
	  }
	  if (count($newParams) != 0) {
		$queryString_consulta = "&" . htmlentities(implode("&", $newParams));
	//  echo $queryString_consulta;
	  }
	}
	$queryString_consulta = sprintf("&totalRows_consulta=%d%s", $totalRows_consulta, $queryString_consulta);

//}//end if
//echo "<br><br>".$queryString_consulta."<br><br>";
	
	
	?>
	
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>RESULTADO DE LA BÚSQUEDA</title>
<style type="text/css">
<!--
.Estilo1 {
	font-size: smaller;
	font-weight: bold;
	color: #666666;
}
.Estilo2 {
	font-size: smaller;
	font-weight: bold;
}
.Estilo3 {font-size: smaller}
-->
</style>
</head>
<SCRIPT language=javascript src="fun_js_camaras.js">
//estoy incluyendo el fichero "fun_js.js"
</SCRIPT>
<body background="Imagenes/fondo.png" onLoad="resultado_consulta(this.window)">

<form name="form" method="get" action="cc_datos.php">
 
  <input type="hidden" name="libre"  value="<?php echo $t_libre; ?>">
  <input type="hidden" name="h_tesauro" value="<?php echo $t_tesauro; ?>">
  <input type="hidden" name="h_mat_elegida" value="<?php echo $t_h_mat_elegida; ?>">  
  <input type="hidden" name="h_mat_elegida_02" value="<?php echo $t_h_mat_elegida_02;?>">
  <input type="hidden" name="numero" value="<?php echo $t_numero; ?>">
  <input type="hidden" name="caratula" value="<?php echo $t_caratula; ?>">
  <input type="hidden" name="preopinante" value="<?php echo $t_preopinante; ?>">
  <input type="hidden" name="h_CotaTemporal" value="<?php echo $t_h_CotaTemporal; ?>">
  <input name="fecha01" type="hidden" value="<?php echo $t_fecha01; ?>">
  <input name="fecha02" type="hidden" value="<?php echo $t_fecha02; ?>">
  <input name="libro" type="hidden" value="<?php echo $t_libro; ?>">
  <input name="libronumero" type="hidden" value="<?php echo $t_libronumero; ?>">
  <input name="fojas" type="hidden" value="<?php echo $t_fojas; ?>">
  <input name="normas" type="hidden" value="<?php echo $t_normas; ?>">
  <input name="ley_numero" type="hidden" value="<?php echo $t_ley_numero; ?>">
  <input name="articulo" type="hidden" value="<?php echo $t_articulo; ?>">
 
 
  <input name="h_resultado_sql" type="hidden" value="<?php echo $totalRows_consulta ?>"> 
  <input name="h_pagina" type="hidden" value="<?php echo $num_pagina; ?>">
<!--
<div id="Layer1" style="position:absolute; left:9px; top:17px; width:767px; height:155px; z-index:1">
-->

  <table width="90%"  border="0">
    <tr>
     <td width="100%" height="63" colspan="3">       <table border="0" width="100%" align="center">
          <tr>
            <td width="29%" align="left" valign="middle"><span class="Estilo2">Registros <?php echo ($startRow_consulta + 1) ?> a <?php echo min($startRow_consulta + $maxRows_consulta, $totalRows_consulta) ?> de <?php echo $totalRows_consulta ?></span></td>
            <td width="11%" height="30" align="center" valign="middle"><?php if ($pageNum_consulta > 0) { // Show if not first page ?>
                  <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, 0, urlencode($sql_final),$num_pagina); ?>"><span class="Estilo3"><strong>Primero</strong></span> </a>
                  <?php } // Show if not first page ?>
            </td>
            <td width="11%" height="30" align="center" valign="middle"><?php if ($pageNum_consulta > 0) { // Show if not first page ?>
                  <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, max(0, $pageNum_consulta - 1), urlencode($sql_final),$num_pagina); ?>"><span class="Estilo3"><strong>Anterior</strong></span> </a>
                  <?php } // Show if not first page ?>
            </td>
            <td width="12%" height="30" align="center" valign="middle"><?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
                  <a href="<?php 
				printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, min(urlencode($totalPages_consulta), urlencode($pageNum_consulta) + 1), urlencode($sql_final),$num_pagina);?>"><span class="Estilo3"><strong>Siguiente</strong></span> </a> 							
                  <?php } // Show if not last page ?>
            </td>
            <td width="8%" height="30" align="center" valign="middle"><?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
                  <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, $totalPages_consulta, urlencode($sql_final),$num_pagina); ?>"><span class="Estilo3"><strong>&Uacute;ltimo</strong></span> </a>
                  <?php } // Show if not last page ?>
            </td>
            <td width="29%" height="30" align="center"><span class="Estilo3"><strong>
              <!-- <input type="button" name="Volver" value="Nueva Consulta" onClick="Volver(this.form)"> -->
            <a href="cl_datos.php">Volver a Consulta</a> </strong></span></td>
          </tr>
      </table>
</table>
      <hr size="2" color="#000000">
 
    <?php do { ?>
    <span class="Estilo1">Materia:</span>&nbsp;<?php echo strtoupper($row_consulta['materia']); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="Estilo1">Tipo de Resoluci&oacute;n:</span>&nbsp;&nbsp;
        <?php convertir_tipo($row_consulta['tipo']); ?>
&nbsp;&nbsp;
<input name="h_sumarios_sumario" type="hidden" value="<?php echo $row_consulta['sumario']; ?>">

<?php 
	  	$sumarios_sumario = $row_consulta['sumario'];
	  	//echo "sumarios: ".$sumarios_sumario;
	  ?><br>
        <span class="Estilo1">Voces:</span><br>
        <div align="justify" style="width:96%; margin:5px"><?php echo strtoupper($row_consulta['thesauro']); ?>&nbsp;-&nbsp; <?php echo strtoupper($row_consulta['voces']); ?></div>	
 <span class="Estilo1">Texto:</span><br>
 <div align="justify" style="width:96%; margin:5px"><?php echo $row_consulta['texto']; ?></div>
 <?php
	  
		mysql_select_db($database_juris_carga, $juris_carga);		
		$query_consulta2 = "SELECT * FROM cc_referencias WHERE cc_referencias.sumario = ".$row_consulta['sumario'];
		  $consulta2 = mysql_query($query_consulta2, $juris_carga) or die(mysql_error());
		  $row_consulta2 = mysql_fetch_assoc($consulta2);
		  $totalRows_consulta2 = mysql_num_rows($consulta2);
		  //echo "totalRows: ".$totalRows_consulta2."<br>";
		
		if($totalRows_consulta2 >0)
		  {
		   $i=0;   
		   echo "<span class='Estilo1'>Referencias Normativas<br></span>";
		   do
		   {//echo "<br>i: ".$i."<br>";
    		//echo "<br>sumario: ".$row_consulta01['sumario']."<br>";
		   		//$result1=mysql_result($consulta2,$i,1);
				$result2=mysql_result($consulta2,$i,2);				
				$result3=mysql_result($consulta2,$i,3);
				if($result3=="" OR $result3==0){$result3="           ";}
				if($result3!="" AND $result3!=0){$result3=" nº: ".$result3;}
				$result4=mysql_result($consulta2,$i,4);
				if($result4=="" OR $result4==0){$result4="          ";}
				if($result4!="" AND $result4!=0){$result4=" art.: ".$result4;}
				$result5=mysql_result($consulta2,$i,5);
				if($result5=="" OR $result5==0){$result5="          ";}
				if($result5!="" AND $result5!=0){$result5=" inc.: ".$result5;}
				echo "&nbsp;&nbsp;&nbsp;Norma: ".$result2.$result3.$result4.$result5."<br>";
				$i++;				
			}while($i < $totalRows_consulta2);
		}//endif	
?>
 <span class="Estilo1">Expediente:</span><br>
 <div align="justify" style="width:96%; margin:5px"><?php echo $row_consulta['expediente']; ?>&nbsp;-&nbsp;<?php echo strtoupper($row_consulta['actor']); ?>&nbsp;<?php echo strtoupper($row_consulta['demandado']); ?>&nbsp;<?php echo strtoupper($row_consulta['objeto']); ?></div>
 <span class="Estilo1">Fecha:&nbsp;</span><?php convertir_fecha($row_consulta['fecha']); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="Estilo1">Ubicaci&oacute;n:</span>
L<?php echo $row_consulta['libro']; ?> - Fs.<?php echo $row_consulta['fojas']; ?><br>
 
<span class="Estilo1">Magistrados:</span>&nbsp;<?php echo strtoupper($row_consulta['magistrados']); ?> <?php echo strtoupper($row_consulta['disidentes']); ?><br>
<span class="Estilo1">Tribunal:</span>&nbsp;<?php  convertir_instancia($row_consulta['instancia']); ?>
<?php
    		$existe = $row_consulta['existefallo'];
			//echo $existe;
			//exit;
			if ($existe == 's')
			{
			  //echo $existe;
			  $Id = $row_consulta['id'];
			  //echo $Texto;
			  //exit;
	?>
<div align="right"><a href="cc_fallo.php?Id=<?php echo $Id ?>" title="Fallo Completo" target="_blank" class="Estilo3"><strong>Fallo Completo</strong></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
<?php
	}//end if
	?>
	<br>
<hr size="2" color="#000000">
    <?php } while ($row_consulta = mysql_fetch_assoc($consulta)); ?>

<table border="0" width="100%" align="center">
    <tr>
      <td width="29%" align="left" valign="middle"><span class="Estilo3"><strong>Registros <?php echo ($startRow_consulta + 1) ?> a <?php echo min($startRow_consulta + $maxRows_consulta, $totalRows_consulta) ?> de <?php echo $totalRows_consulta ?></strong></span></td>
      <td width="11%" height="30" align="center" valign="middle"><?php if ($pageNum_consulta > 0) { // Show if not first page ?>
                <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, 0, urlencode($sql_final),$num_pagina); ?>"><span class="Estilo3"><strong>Primero</strong></span> </a>
                <?php } // Show if not first page ?>
      </td> 
      <td width="11%" height="30" align="center" valign="middle"><?php if ($pageNum_consulta > 0) { // Show if not first page ?>
             	<a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, max(0, $pageNum_consulta - 1), urlencode($sql_final),$num_pagina); ?>"><span class="Estilo3"><strong>Anterior</strong></span> </a>
                <?php } // Show if not first page ?>
      </td>
      <td width="12%" height="30" align="center" valign="middle"><?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
           <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, min(urlencode($totalPages_consulta), urlencode($pageNum_consulta) + 1), urlencode($sql_final),$num_pagina);?>"> <span class="Estilo3"><strong>Siguiente </strong></span> </a> 
			
            <?php } // Show if not last page ?>
      </td>
      <td width="8%" height="30" align="center" valign="middle"><?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
           <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, $totalPages_consulta, urlencode($sql_final),$num_pagina); ?>"> <span class="Estilo3"><strong>&Uacute;ltimo </strong></span> </a>
            <?php } // Show if not last page ?>
      </td>
      <td width="29%" height="30" align="center" valign="middle"><a href="cl_datos.php") class="Estilo3"><strong>Volver a Consulta</strong></a></td>
    </tr>
  </table>
<!--
</div>
-->
</form>



</body>
</html>
<?php
mysql_free_result($consulta2);
mysql_free_result($consulta);
?>











