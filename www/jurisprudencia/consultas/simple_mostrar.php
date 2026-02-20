<?php 
header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php");
exit;
?><?php session_start(); ?>
<?php

if($libre == ""){
   $libre = $_GET['libre'];
   //echo "<br>libre: ".$libre."<br>";
}
$_SESSION['libre'] = $libre;

//echo"<br>_SESSION['libre']: ".$_SESSION['libre']."<br>";

if($select_fecha ==""){
   $select_fecha = $_GET['select_fecha'];}
$_SESSION['select_fecha'] = $select_fecha;

if($fecha01==""){$fecha01 = $_GET['fecha01'];}
$_SESSION['fecha01'] = $fecha01;

if($h_CotaTemporal==""){$h_CotaTemporal = $_GET['h_CotaTemporal']; }
$_SESSION['h_CotaTemporal'] = $h_CotaTemporal;

if($h_fecha01 ==""){$h_fecha01 = $GLOBALS['h_fecha01'];}
$_SESSION['h_fecha01'] = $h_fecha01;
//exit;

?>
<?php 
require_once('../Connections/juris_carga.php'); 
require_once('fun_cc_convertir_php.php');
?>
<?php 
if (!$sc_sql_final && !$cc_sql_final)
{ //echo "entro<br>";
  require_once('fun_simple_php.php');
  
  //echo "<br>sc_sql_final: ".$sc_sql_final."<br>";
  //echo "<br>cc_sql_final: ".$cc_sql_final."<br>";  
  
}
else 
{
  $sql_corte = str_replace("\\","",$sql_corte);
  $sql_camaras = str_replace("\\","",$sql_camaras);
  //echo "<br>sc_sql_final: ".$sc_sql_final."<br>";
  //echo "<br>cc_sql_final: ".$cc_sql_final."<br>"; 
  //exit;
}
?>
<?php

$currentPage = $_SERVER["PHP_SELF"];

$maxRows_consulta = 10;
$pageNum_consulta = 0;
if (isset($_GET['pageNum_consulta'])) {
  $pageNum_consulta = $_GET['pageNum_consulta'];
}
$startRow_consulta = $pageNum_consulta * $maxRows_consulta;
/*
echo "<br>cc_sql_final: <br>".$cc_sql_final."<br>";
echo "<br>sc_sql_final: <br>".$sc_sql_final."<br>";
exit;
*/
mysql_select_db($database_juris_carga, $juris_carga);
$query_consulta = "SELECT cc_fallos.id, cc_fallos.fallo, cc_fallos.fecha, cc_fallos.expediente, cc_fallos.actor, cc_fallos.demandado, cc_fallos.objeto, cc_fallos.magistrados, cc_fallos.disidentes, cc_fallos.instancia, cc_fallos.circunscripcion, cc_fallos.tipo, cc_fallos.libro, cc_fallos.fojas, cc_fallos.f_completo, cc_fallos.existefallo, cc_sumarios.sumario, cc_sumarios.materia, cc_sumarios.thesauro, cc_sumarios.voces, cc_sumarios.texto, cc_sumarios.fallo FROM cc_fallos, cc_sumarios WHERE cc_fallos.fallo = cc_sumarios.fallo AND $cc_sql_final UNION SELECT sc_fallos.id, sc_fallos.fallo, sc_fallos.fecha, sc_fallos.expediente, sc_fallos.actor, sc_fallos.demandado, sc_fallos.objeto, sc_fallos.magistrados, sc_fallos.disidentes, sc_fallos.instancia, sc_fallos.circunscripcion, sc_fallos.tipo, sc_fallos.libro, sc_fallos.fojas, sc_fallos.f_completo, sc_fallos.existefallo, sc_sumarios.sumario, sc_sumarios.materia, sc_sumarios.thesauro, sc_sumarios.voces, sc_sumarios.texto, sc_sumarios.fallo FROM sc_fallos, sc_sumarios WHERE sc_fallos.fallo = sc_sumarios.fallo AND $sc_sql_final ORDER BY instancia DESC, fecha ASC";
$query_limit_consulta = sprintf("%s LIMIT %d, %d", $query_consulta, $startRow_consulta, $maxRows_consulta);
$consulta = mysql_query($query_limit_consulta, $juris_carga) or die(mysql_error());
$row_consulta = mysql_fetch_assoc($consulta);

if (isset($_GET['totalRows_consulta'])) {
  $totalRows_consulta = $_GET['totalRows_consulta'];
} else {
  $all_consulta = mysql_query($query_consulta);
  $totalRows_consulta = mysql_num_rows($all_consulta);
}
$totalPages_consulta = ceil($totalRows_consulta/$maxRows_consulta)-1;

$queryString_consulta = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_consulta") == false && 
        stristr($param, "totalRows_consulta") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_consulta = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_consulta = sprintf("&totalRows_consulta=%d%s", $totalRows_consulta, $queryString_consulta);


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
}
.Estilo2 {font-size: smaller}
-->
</style>
<head></head>
<SCRIPT language=javascript src="fun_js_simple.js">
//estoy incluyendo el fichero "fun_js.js"
</SCRIPT>
<script>
function Volver(form)
{
  Pagina = form.h_pagina.value;
  Pagina = Pagina -2;  
  alert(Pagina);
  history.go(-Pagina);
  return;
}
</script>
<body background="Imagenes/fondo.png" onLoad="resultado_consulta(this.window)">

<form name="form" method="get" action="simple_datos.php">
 
 
  <input type="hidden" name="pagina" value="<?php echo $t_pagina; ?>">
  <input type="hidden" name="libre"  value="<?php echo $t_libre; ?>">
  <input type="hidden" name="h_resultado_sql" value="<?php echo $totalRows_consulta ?>"> 
  
<!--
<div id="Layer1" style="position:absolute; left:9px; top:17px; width:767px; height:155px; z-index:1">
-->
 
  

     <input name="h_pagina" type="hidden" value="<?php echo $num_pagina; ?>">
	    <!-- <input type="button" name="Volver" value="Nueva Consulta" onClick="Volver(this.form)"> -->
		
	  
    <table border="0" width="100%" align="center">
          <tr>
            <td width="29%" height="30" align="left"><div align="left" class="Estilo1">Registros <?php echo ($startRow_consulta + 1) ?> a <?php echo min($startRow_consulta + $maxRows_consulta, $totalRows_consulta) ?> de <?php echo $totalRows_consulta ?> </div></td>
            <td width="11%" height="30" align="center">
              <div align="center">
                <?php if ($pageNum_consulta > 0) { // Show if not first page ?>
                    <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, 0, urlencode($sql_final),$num_pagina); ?>"><span class="Estilo2"><strong>Primero</strong> </span></a>
                    <?php } // Show if not first page ?>
            </div></td>
            <td width="11%" height="30" align="center">
              <div align="center">
                <?php if ($pageNum_consulta > 0) { // Show if not first page ?>
                    <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, max(0, $pageNum_consulta - 1), urlencode($sql_final),$num_pagina); ?>"><span class="Estilo2"><strong>Anterior</strong> </span></a>
                    <?php } // Show if not first page ?>
            </div></td>
            <td width="12%" height="30" align="center">
              <div align="center">
                <?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
                    <a href="<?php 
				printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, min(urlencode($totalPages_consulta), urlencode($pageNum_consulta) + 1), urlencode($sql_final),$num_pagina);?>"><span class="Estilo2"><strong>Siguiente</strong> </span></a>  							    
                  <?php } // Show if not last page ?>
            </div></td>
            <td width="8%" height="30"  align="center">
              <div align="center">
                <?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
                    <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, $totalPages_consulta, urlencode($sql_final),$num_pagina); ?>"><span class="Estilo2"><strong>&Uacute;ltimo</strong> </span></a>
                    <?php } // Show if not last page ?>
            </div></td>
            <td width="29%" height="30" align="center">
			  <div align="center"><a href="simple_datos.php" class="Estilo2"><strong>Volver a Consulta</strong></a>
            </div></td>
          </tr>
      </table>
</table>

	  <hr size="2" color="#000000">
    
    
     
    <?php do { ?>

	  <span class="Estilo2"><strong>Materia:</strong></span>&nbsp;<?php echo strtoupper($row_consulta['materia']); ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="Estilo1">Tipo de Resoluci&oacute;n:</span>        &nbsp;
	  <?php convertir_tipo($row_consulta['tipo']); ?>
&nbsp;&nbsp;
<input name="h_sumarios_sumario" type="hidden" value="<?php echo $row_consulta['sumario']; ?>">
<?php 
	  	$sumarios_sumario = $row_consulta['sumario'];
	  	//echo "sumarios: ".$sumarios_sumario;
		$inst = $row_consulta['instancia'];
		//echo "<br>inst: ".$inst."<br>";
		//exit;
	  ?><br>
	  <span class="Estilo1">Voces:</span><br>
        <div align="justify" style="width:96%; margin:5px"><?php echo strtoupper($row_consulta['thesauro']); ?>
- <?php echo strtoupper($row_consulta['voces']); ?></div>	
 <span class="Estilo1">Texto:</span><br>
 <div align="justify" style="width:96%; margin:5px"><?php echo $row_consulta['texto']; ?> </div>


 <?php

	  
		mysql_select_db($database_juris_carga, $juris_carga);		
		$query_consulta2 = "SELECT * FROM sc_referencias WHERE sc_referencias.sumario = ".$row_consulta['sumario']." UNION SELECT * FROM cc_referencias WHERE cc_referencias.sumario = ".$row_consulta['sumario']; 
		
		  $consulta2 = mysql_query($query_consulta2, $juris_carga) or die(mysql_error());
		  $row_consulta2 = mysql_fetch_assoc($consulta2);
		  $totalRows_consulta2 = mysql_num_rows($consulta2);
		  //echo "totalRows: ".$totalRows_consulta2."<br>";
		//exit;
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
				echo "&nbsp;&nbsp;Norma: ".$result2.$result3.$result4.$result5."<br>";
				$i++;				
			}while($i < $totalRows_consulta2);
		}//endif	
?>
  <span class="Estilo1">Expediente:</span><br>
 <div align="justify" style="width:96%; margin:5px"><?php echo $row_consulta['expediente']; ?> - <?php echo strtoupper($row_consulta['actor']); ?> <?php echo strtoupper($row_consulta['demandado']); ?> <?php echo strtoupper($row_consulta['objeto']); ?></div>
 <span class="Estilo1">Fecha:</span>&nbsp;<?php convertir_fecha($row_consulta['fecha']); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
 <span class="Estilo1">Ubicaci&oacute;n</span>:&nbsp;L<?php echo $row_consulta['libro']; ?> - Fs.<?php echo $row_consulta['fojas']; ?><br>
 <span class="Estilo1">Magistrados:&nbsp;</span>&nbsp;<?php echo strtoupper($row_consulta['magistrados']); ?> <?php echo strtoupper($row_consulta['disidentes']); ?><br>
 <span class="Estilo1">Tribunal:&nbsp;</span>&nbsp;
<?php  convertir_instancia($row_consulta['instancia']); ?>
-
<?php convertir_circ($row_consulta['circunscripcion']);?>
<br>




<?php
    		$existe = $row_consulta['existefallo'];
			//echo $existe;
			//exit;
			if ($existe == 's')
			{
			  //echo $existe;
			  $Id = $row_consulta['id'];
			  //$inst = $row_consulta['instancia'];

			  // echo "<br>ID:  ".$Id."<br>";
			  //exit;
	?>
<div align="right"><a href="simple_fallo.php?Id=<?php echo $Id?>&inst=<?php echo $inst?>" title="Fallo Completo" target="_blank" class="Estilo1">Fallo Completo</a></div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<?php
	}//end if
	?>
<hr size="2" color="#000000">
    
    <?php } while ($row_consulta = mysql_fetch_assoc($consulta)); ?>

<table border="0" width="100%" align="center">
    <tr>
      <td width="29%" height="30" align="center"><div align="left" class="Estilo2"><strong>Registros <?php echo ($startRow_consulta + 1) ?> a <?php echo min($startRow_consulta + $maxRows_consulta, $totalRows_consulta) ?> de <?php echo $totalRows_consulta ?></strong></div></td>
      <td width="11%" align="center"><div align="center">
        <?php if ($pageNum_consulta > 0) { // Show if not first page ?>
                  <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, 0, urlencode($sql_final),$num_pagina); ?>"><span class="Estilo2"><strong>Primero</strong></span></a>
                  <?php } // Show if not first page ?>
      </div></td>
      <td width="11%" align="center"><div align="center">
        <?php if ($pageNum_consulta > 0) { // Show if not first page ?>
                  <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, max(0, $pageNum_consulta - 1), urlencode($sql_final),$num_pagina); ?>"><span class="Estilo2"><strong>Anterior</strong></span></a>
				          <?php } // Show if not first page ?>
      </div></td>
      <td width="12%" align="center"><div align="center">
        <?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
          <a href="<?php 
				printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, min(urlencode($totalPages_consulta), urlencode($pageNum_consulta) + 1), urlencode($sql_final),$num_pagina);?>"><span class="Estilo2"><strong>Siguiente </strong> </span></a>  
			  
          <?php } // Show if not last page ?>
      </div></td>
      <td width="8%" align="center"><div align="center">
        <?php if ($pageNum_consulta < $totalPages_consulta) { // Show if not last page ?>
          <a href="<?php printf("%s?pageNum_consulta=%d&sql_final=%s&contador=%d", $currentPage, $totalPages_consulta, urlencode($sql_final),$num_pagina); ?>"><span class="Estilo2"><strong>&Uacute;ltimo</strong> </span></a>
          <?php } // Show if not last page ?>
      </div></td>
      <td width="29%" align="center"><div align="center"><a href="simple_datos.php" class="Estilo2"><strong>Volver a Consulta</strong></a></div></td>
    </tr>
  </table>
<!--
</div>
-->
</form>



</body>
</html>
<?php
mysql_free_result($consulta);
?>





