<?php
session_start();


 ?>
<?php require_once('../Connections/juris_carga.php'); ?>
<?php

// **** DECLARACION DE FUNCIONES DE PHP *****
// ******************************************

// esta función arma un AND u OR para el WHERE
function armar_sql($frase, $columna, $conector)
{  
//  echo $frase."<br>";
//  echo "columna: ".$columna."<br>";
//  echo $conector."<br>";
  $frase = trim($frase, " ");
  $largo = strlen($frase);
// echo "<br>largo:".$largo."<br>";
 if($largo != 0) 
 {
  $array_frase = split(" ", $frase);
  $cant_elem= count($array_frase);
//  echo "<br>cant_elem: ".$cant_elem."<br>";
//  exit;
  $conector = strtoupper(trim($conector));
  
  if ($cant_elem > 1)
  {
    $i=0;
    $sql.="'%".$array_frase[$i]."%'".$conector." ";
	$i++;
    while($i < $cant_elem - 1)
    {
	
      $sql.=$columna." LIKE '%".$array_frase[$i]."%'".$conector." ";		
      $i++;
	  
    } //end while	
	$sql.= $columna." LIKE '%".$array_frase[$i]."%'";
	
  } //end if
  else 
  {
    $i=0;
    $sql.= "'%".$array_frase[$i]."%'";
  }//end if	- else

}
//  echo $sql."<br>";
//  exit;
  return $sql;
}//end function armar_sql

// **** FIN DECLARACION DE FUNCIONES PHP ****
// ******************************************


$voz = $_GET['voces'];
$opc = $_GET['opcion'];
$voz = trim($voz, " ");
$long = strlen($voz);

$t_libre = $_GET['libre'];
if($_SESSION['libre']==""){
 $_SESSION['libre'] = $t_libre;
}
// echo "<br>libre: ".$_SESSION['libre']."<br>";

$t_h_mat_elegida = $_GET['h_mat_elegida'];
if($_SESSION['h_mat_elegida']==""){
  $_SESSION['h_mat_elegida']=$t_h_mat_elegida;
}
//echo "<br>h_mat_elegida: ".$_SESSION['h_mat_elegida']."<br>";
//echo "<br>t_mat_elegida: ".$t_mat_elegida."<br>";

$t_h_mat_elegida_02 = $_GET['t_h_mat_elegida_02'];
if($_SESSION['h_mat_elegida_02']==""){
  $_SESSION['h_mat_elegida_02']=$t_h_mat_elegida_02;
}
//echo "<br>h_mat_elegida_02: ".$_SESSION['h_mat_elegida_02']."<br>";
//echo "<br>t_mat_elegida_02: ".$t_mat_elegida_02."<br>";

$t_numero = $_GET['numero'];
if($_SESSION['numero']==""){
  $_SESSION['numero']=$t_numero;
}
//echo "<br>numero: ".$_SESSION['numero']."<br>";

$t_caratula = $_GET['caratula'];
if($_SESSION['caratula']==""){
  $_SESSION['caratula']=$t_caratula;
}
//echo "<br>caratula: ".$_SESSION['caratula']."<br>";

$t_preopinante = $_GET['preopinante'];
if($_SESSION['preopinante']==""){
  $_SESSION['preopinante']=$t_preopinante;
}
//echo "<br>preopinante: ".$_SESSION['preopinante']."<br>";


$t_pagina = $_GET['pagina'];
//echo "<br>pagina: ".$_SESSION['pagina']."<br>";
if($_SESSION['pagina']==""){
  $_SESSION['pagina']=$t_pagina;
}
//echo "<br>pagina: ".$_SESSION['pagina']."<br>";

$t_h_CotaTemporal = $_GET['h_CotaTemporal'];
if($_SESSION['h_CotaTemporal']==""){
  $_SESSION['h_CotaTemporal']=$t_h_CotaTemporal;
}
//echo "<br>h_CotaTemporal: ".$_SESSION['h_CotaTemporal']."<br>";

//$t_fecha01 = $_GET['fecha01'];
$t_fecha01 = $_GET['fecha01'];
if($_SESSION['fecha01']==""){
  $_SESSION['fecha01']=$t_fecha01;
}
//echo "<br>fecha01: ".$_SESSION['fecha01']."<br>";

$t_fecha02 = $_GET['fecha02'];
if($_SESSION['fecha02']==""){
  $_SESSION['fecha02']=$t_fecha02;
}
//echo "<br>fecha02: ".$_SESSION['fecha02']."<br>";

$t_libro = $_GET['libro'];
if($_SESSION['libro']==""){
  $_SESSION['libro']=$t_libro;
}
//echo "<br>libro: ".$_SESSION['libro']."<br>";

$t_libronumero = $_GET['libronumero'];
if($_SESSION['libronumero']==""){
  $_SESSION['libronumero']=$t_libronumero;
}
//echo "<br>libronumero: ".$_SESSION['libronumero']."<br>";

$t_fojas = $_GET['fojas'];
if($_SESSION['fojas']==""){
  $_SESSION['fojas']=$t_fojas;
}
//echo "<br>fojas: ".$_SESSION['fojas']."<br>";

$t_normas = $_GET['normas'];
if($_SESSION['normas']==""){
  $_SESSION['normas']=$t_normas;
}
//echo "<br>normas: ".$_SESSION['normas']."<br>";

$t_nombrenorma = $_GET['h_nombrenorma'];

$t_ley_numero = $_GET['ley_numero'];
if($_SESSION['ley_numero']==""){
  $_SESSION['ley_numero']=$t_ley_numero;
}
//echo "<br>ley_numero: ".$_SESSION['ley_numero']."<br>";

$t_articulo = $_GET['articulo'];
if($_SESSION['articulo']==""){
  $_SESSION['articulo']=$t_articulo;
}
//echo "<br>articulo: ".$_SESSION['articulo']."<br>";


$t_h_circunscripcion = $_GET['h_circunscripcion'];

$t_h_tribunal = $_GET['h_tribunal'];



do
{
  $voz = eregi_replace ("  ", " ", $voz); 
}while(ereg("  ",  $voz));
 
if ($long != 0)
{
  switch($opcion)
  {
     case 1: 
     $sql= "'$voz'";
     break;
     case 2: $sql = "'$voz%'";
     break;
     case 3: 
       $sql = armar_sql($voz, "tlist.SecTermino", "and");
     break;
     case 4: 
       $sql = armar_sql($voz, "tlist.SecTermino", "or");
     break;
  }//end switch
}//end if
else
{
  $sql = "";
}//end else

if ($sql != "")
{
  mysql_select_db($database_juris_carga, $juris_carga);
  $query_tesauro_consulta = "SELECT DISTINCT tlist.SecTermino FROM tlist WHERE tlist.SecTermino LIKE $sql";
  $tesauro_consulta = mysql_query($query_tesauro_consulta, $juris_carga) or die(mysql_error());
  $row_tesauro_consulta = mysql_fetch_assoc($tesauro_consulta);
  $totalRows_tesauro_consulta = mysql_num_rows($tesauro_consulta);
//  echo $totalRows_tesauro_consulta."<br><br>";
//  echo $query_tesauro_consulta."<br><br>";
}//endif
?>

<!-- ****** DECLARACIONES JAVASCRIPT ****** --> 
<!-- ************************************** -->

<script language="javascript">
function Met_Seleccionado(form)
{
  var eleccion;
  eleccion = form.opcion.options[form.opcion.selectedIndex].value;
  //document.write(eleccion_02);
  if (eleccion != 0)
  {
     form.voces.disabled = false;
	 form.bot_aceptar.disabled = false;
	 form.bot_borrar.disabled = false;
	 form.voces.focus();
  }
  if(eleccion == 0)
  {
     form.voces.value = "";
	 form.voces.disabled = true;
	 form.bot_aceptar.disabled = true;
	 form.bot_borrar.disabled = true;
  }
}
</script>

<script language="javascript">
function validar(form)
{ 
   if(form.voces.value == "")
   {
   	  mensaje = "No ha ingresado ninguna voz";
	  form.voces.focus();
	  alert(mensaje);
   }
   else// aca va todo lo que es la búsqueda si hay algo para buscar
   {
     eleccion = form.opcion.options[form.opcion.selectedIndex].value;
	 //document.write(eleccion);
     if(eleccion == 0)
	  {
	    mensaje_02 = "Seleccione un método de búsqueda";
	    alert(mensaje_02);
		form.opcion.focus()
	  }
	 else
	 {
	     
		//<?php $contador = $contador +1 ?> ;
	    form.submit();
	 }
   }  
     
}//end function

</script>

<script language="javascript">
function Borrar(form)
{
   form.voces.value = "";
   form.voces.disabled = false;
   form.voces.focus();
   form.mostrar.options.length = 0;
   form.elegido.value = "";
      
}
</script>

<script language="javascript">
function seleccionar(form)
{
   elegido = form.mostrar.options[form.mostrar.selectedIndex].value;  
   form.elegido.value = form.elegido.value + " " +  elegido + "\n";
   //document.write(indice);
}
</script>

<script language="javascript">
function Mandar(form)
{
   pag = form.pagina.value;
   //alert(pag);
   //document.write(pag);
   if (form.elegido.value != "")
   {
    form.action = form.pagina.value;
	form.submit()  
	//history.back()
   }//endif
   if (form.elegido.value == "")
   {
     form.action = "tesauro.php";
	 alert ("Debe seleccionar algún descriptor");
	 form.mostrar.focus();
   }
   //contador = window.document.form1.value + 1;
}
</script>

<script language="javascript">
function Volver(form)
{
    form.action = form.pagina.value;
	form.submit()
	//history.back()
}//end function
</script>

<script language="javascript">
</script>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
<style type="text/css">
<!--
.Estilo1 {
	font-size: larger;
	font-weight: bold;
}
-->
</style>
</head>

<body bgcolor="#D8E4E5" onLoad="window.document.form1.opcion.focus()">
<?
$a="";
$b="";
$c="";
$d="";
$e="";
switch($opcion)
{
 case 0:
 	$a=" selected";
 break;
 case 1:
 	$b=" selected";
 break;
 case 2:
 	$c=" selected";
 break;
 case 3:
 	$d=" selected";
 break;
 case 4: $e= " selected";
 break;
 
 if ($opcion = 0)
 {
    $estado = "disabled = true";
 }
 
 if ($opcion != 0)
 {
   $estado = "disabled = false";
 }
 
}//end switch
?>

<form name="form1" method="get" action="tesauro.php">
<table width="100%"  border="0">
  <tr align="left" valign="top">
    <td><span class="Estilo1">THESAURO    
    </span></td>
    <td align="right">
		<a href=javascript:history.go(-1)>Cancelar - Volver a Consulta</a>	
	</td>
  </tr>
</table><hr>

  <input type="hidden" name="pagina" value="<?php echo $t_pagina; ?>">
  <input type="hidden" name="libre"  value="<?php echo $t_libre; ?>">
  <input type="hidden" name="h_mat_elegida" value="<?php echo $t_mat_elegida; ?>">  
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
  <input name="h_nombrenorma" type="hidden" value="<?php echo $t_nombrenorma ?>">
  <input name="ley_numero" type="hidden" value="<?php echo $t_ley_numero; ?>">
  <input name="articulo" type="hidden" value="<?php echo $t_articulo; ?>">
  <input name="h_circunscripcion" type="hidden" value="<?php echo $t_h_circunscripcion; ?>">
  <input name="h_tribunal" type="hidden" value="<?php echo $t_h_tribunal;?>">
  
    <select name="opcion" onChange="Met_Seleccionado(this.form)" style="width:200px">
      <option value="0" <? echo $a ?>>Seleccionar:</option>
      <option value="1" <? echo $b ?>>Que sea igual a :</option>
      <option value="2" <? echo $c ?>>Que comience con :</option>
      <option value="3" <? echo $d ?>>Que contenga todas :</option>
      <option value="4" <? echo $e ?>>Que contenga alguna :</option>
    </select>
	  
    <input name="voces" type="text"  value="<? echo $voz ?>" id="voces" size="61" <?php $estado?>>
	  <input name="bot_aceptar" type="button" value="Buscar" onClick="validar(this.form)" style="width:75px" <?php $estado?>>
	  <input name="bot_borrar" type="button" value="Borrar" onClick="Borrar(this.form)" style="width:75px" <?php $estado?>>
	  <input name="h_opcion" type="hidden" size="3" maxlength="3" value="<?php echo $opc ?>">
	  <input name="h_voces" type="hidden" value="<?php echo $voz ?>">
      
       <?php
if ($totalRows_tesauro_consulta != 0)
{//1
?>
      <select name="mostrar" size="15" onChange="seleccionar(this.form)" style="width:750px">
        <?php
do {//2 
?>  
    
    <option value="<?php echo $row_tesauro_consulta['SecTermino']?>"<?php if (!(strcmp($row_tesauro_consulta['SecTermino'], $row_tesauro_consulta['SecTermino'])))?>><?php echo $row_tesauro_consulta['SecTermino']?></option>
      
    <?php
}//-2 end do
  while ($row_tesauro_consulta = mysql_fetch_assoc($tesauro_consulta));
  $rows = mysql_num_rows($tesauro_consulta);
  if($rows > 0) {//3
      mysql_data_seek($tesauro_consulta, 0);
	  $row_tesauro_consulta = mysql_fetch_assoc($tesauro_consulta);
  }//-3end if
   ?> 
      </select>
    <br>
    <br>
    <textarea name="elegido" cols="82" rows="5"></textarea>
	<input name="aceptar" type="button" onClick="Mandar(this.form)" value="Aceptar"> 
    <br>
 
 

    

    <?php
 
}//-1 end if
if ($totalRows_tesauro_consulta == 0 AND $voz != "")
{
?>
  </p>
  <p style="font-size:24px; text-align:center; color:#CC99FF">
  <?php echo "No se han encontrado coincidencias"; 
        echo "<br>voz: ".$voz."<br>";
  ?>
  </p>
<?php
}//endif
?>






 


</form>

</body>
</html>

<?php
if ($sql != "")
{
	mysql_free_result($tesauro_consulta);
}
?>
