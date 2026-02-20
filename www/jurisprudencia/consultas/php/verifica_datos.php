<?php
	$coneccion = "juris_carga";
?><?php
header("Cache-Control: no-cache, must-revalidate");           // HTTP/1.1
header("Pragma: no-cache");                                 // HTTP/1.0  
require("/dat/php/biblioteca.php");


?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
if ($accion=='cambiarfecha-1' || $accion=='cambiarfecha-2') {

// .......................................................
				$link=abrir("juris_carga");
// ........................................................

list($uno,$dos) = split("[-]",$accion);
$fecha = "$nano/$nmes/$ndia";
if ($dos ==1 ) {
$fallos   = mysql_query("UPDATE sc_fallos set fecha='$fecha' where id='$id'");
}
if ($dos == 2) {
$bloqueo=mysql_query("LOCK TABLES sc_numfal READ, sc_numfal WRITE, sc_fallos WRITE, sc_sumarios READ, sc_sumarios WRITE",$link);
$result=mysql_query("SELECT * FROM sc_numfal where ano='$nano'");
$hay = mysql_fetch_array($result);
	$numero  = substr($nano,2,2) .$hay["numero"];
	$nnumero = $hay["numero"] + 1;

$numfallo = mysql_query("UPDATE sc_numfal set numero='$nnumero' where ano='$nano'",$link);
$nsumario = mysql_query("UPDATE sc_sumarios set fallo='$numero' where fallo='$vfallo'");
$fallos   = mysql_query("UPDATE sc_fallos set fecha='$fecha',fallo='$numero' where id='$id'");
$desbloqueo =mysql_query("UNLOCK tables");
}
echo"<script>location.href='../carga/modifica_fallo.php?SID=$SID&id=$id&refresh=actualizar'</script>";
exit;
}

if ($accion=='cambiarlibro') {
	$fallos=$jurisprudencia->Execute("UPDATE sc_fallos set libro='$libro',fojas='$fojas' where id='$id'") or DIE($jurisprudencia->ErrorMsg());
	echo "<script>";
	echo "alert('Cambios realizados');";
	echo "location.href='../carga/modificaciones.php?SID=$SID&id=$id'";
	echo "</script>";
	exit;
	}

if ($accion=='ubicacion') {
while (strlen($nnumero) < 3) {$nnumero = '0' .$nnumero;}
while (strlen($nfojas) < 3)  {$nfojas  = '0' .$nfojas;}

$str = " where libro='$nlibro$nnumero' and fojas='$nfojas'";}
?><?php
   $fallos=$jurisprudencia->Execute("SELECT * FROM sc_fallos $str") or DIE($jurisprudencia->ErrorMsg());
   $fallos_numRows=0;
   $fallos__totalRows=$fallos->RecordCount();
?><?php
   $numfal=$jurisprudencia->Execute("SELECT *  FROM sc_numfal where ano='$ano'") or DIE($jurisprudencia->ErrorMsg());
   $numfal_numRows=0;
   $numfal__totalRows=$numfal->RecordCount();
?>
<html>
<head>
<title>verifica datos</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";
function salir(x) {
if (x==0) {location.href="../carga/modifica_fallo.php?SID=" + SID + "&id=<?php echo $id;?>";}
if (x==1) {location.href="../carga/modificaciones.php?SID=" + SID + "&id=" + form1.id.value;}
}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->

function MM_openBrWindow(theURL,winName,features) { //v2.0
  window.open(theURL,winName,features);
}
//-->
</script>
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="encontrado" style="position:absolute; left:17px; top:92px; width:288px; height:150px; z-index:1; background-color: #CCCCCC; layer-background-color: #CCCCCC; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#660000">
    <tr> 
      <td><font color="#FFFFFF">UBICACION ENCONTRADA</font></td>
    </tr>
  </table>
  <br>
  <table width="90%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td> 
        <table width="90%" border="0" cellspacing="0" cellpadding="0" align="center">
          <tr> 
            <td colspan="2">Informaci&oacute;n Verificada:</td>
          </tr>
          <tr bgcolor="#CEBEBB" align="center"> 
            <td height="30"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>Libro</b>: 
              <?
echo $nlibro;
?>
              </font><font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
              <?
echo $nnumero;
?>
              </font></td>
            <td height="30"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>Fojas:</b> 
              <?
echo $nfojas;
?>
              </font></td>
          </tr>
          <tr> 
            <td colspan="2" height="47">Se ha encontrado un Fallo ubicado en Dicho 
              Libro y Fojas.</td>
          </tr>
          <tr> 
            <td colspan="2" height="22"> 
              <div align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>Operaci&oacute;n 
                CANCELADA</b></font></div>
            </td>
          </tr>
          <tr align="center"> 
            <td colspan="2"> 
              <form name="form1" method="post" action="">
                <input type="hidden" name="id" value="<?php echo $fallos->Fields("id");?>">
                <input type="button" name="Button" value="Ver Fallo" onClick="MM_openBrWindow('../carga/modificaciones.php?menu=no&SID=<?php echo $SID;?>&nfallo=<?php echo $fallos->Fields("fallo")?>&amp;id=<?php echo $fallos->Fields("id")?>','Modificar','resizable=yes,width=780,height=600')">
                <input type="button" name="Button2" value="Salir" onClick="salir(0)">
              </form>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</div>
<div id="noencontrado" style="position:absolute; left:17px; top:92px; width:288px; height:150px; z-index:1; background-color: #CCCCCC; layer-background-color: #CCCCCC; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#660000">
    <tr> 
      <td><font color="#FFFFFF">UBICACION NO ENCONTRADA</font></td>
    </tr>
  </table>
  <br>
  <table width="90%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td> 
        <table width="90%" border="0" cellspacing="0" cellpadding="0" align="center">
          <tr> 
            <td colspan="2">Informaci&oacute;n Verificada:</td>
          </tr>
          <tr bgcolor="#CEBEBB" align="center"> 
            <td height="30"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>Libro</b>: 
              <?
echo $nlibro;
?>
              </font><font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
              <?
echo $nnumero;
?>
              </font></td>
            <td height="30"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>Fojas:</b> 
              <?
echo $nfojas;
?>
              </font></td>
          </tr>
          <tr> 
            <td colspan="2" height="47">No se ha ENCONTRADO un Fallo ubicado en 
              Dicho Libro y Fojas.</td>
          </tr>
          <tr> 
            <td colspan="2" height="22"> 
              <div align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>Operaci&oacute;n 
                ACEPTADA </b></font></div>
            </td>
          </tr>
          <tr align="center"> 
            <td colspan="2"> 
              <form name="form2" method="post" action="verifica_datos.php">
                <input type="hidden" name="SID" value="<?php echo $SID;?>">
                <input type="hidden" name="accion" value="cambiarlibro">
                <input type="hidden" name="id" value="<?php echo $id;?>">
                <input type="hidden" name="libro" value="<?php echo $nlibro .$nnumero;?>">
                <input type="hidden" name="fojas" value="<?php echo $nfojas;?>">
                <input type="submit" name="Button3" value="Cambiar">
                <input type="button" name="Button22" value="Cancelar" onClick="salir(0)">
              </form>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</div>
<?php
if ($fallos__totalRows > 0)  {echo "<script>encontrado.style.visibility='visible';</script>";}
if ($fallos__totalRows == 0) {echo "<script>noencontrado.style.visibility='visible';</script>";}
?>
</body>
</html>
<?php
  $fallos->Close();
?><?php
  $numfal->Close();
?>
