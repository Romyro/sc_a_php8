<?php
	$coneccion = "juris_carga";
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
  // *** Edit Operations: declare Tables
  $MM_editAction = $PHP_SELF;
  if ($QUERY_STRING) {
    $MM_editAction = $MM_editAction . "?" . $QUERY_STRING;
  }

  $MM_abortEdit = 0;
  $MM_editQuery = "";
?><?php
// *** Insert Record: set Variables

if (isset($MM_insert)){

   // $MM_editConnection = MM_jurisprudencia_STRING;
   $MM_editTable  = "sc_voces";
   $MM_editRedirectUrl = "";
   $MM_fieldsStr = "voces|value";
   $MM_columnsStr = "voces|',none,''";

  // create the $MM_fields and $MM_columns arrays
   $MM_fields = explode("|", $MM_fieldsStr);
   $MM_columns = explode("|", $MM_columnsStr);
  
  // set the form values
  for ($i=0; $i+1 < sizeof($MM_fields); ($i=$i+2)) {
    $MM_fields[$i+1] = $$MM_fields[$i];
 }

  // append the query string to the redirect URL
  if ($MM_editRedirectUrl && $QUERY_STRING && (strlen($QUERY_STRING) > 0)) {
    $MM_editRedirectUrl .= ((strpos($MM_editRedirectUrl, '?') == false)?"?":"&") . $QUERY_STRING;
  }
}
?><?php
// *** Insert Record: construct a sql insert statement and execute it
if (isset($MM_insert)) {
   // create the sql insert statement
  $MM_tableValues = "";
  $MM_dbValues = "";
  for ( $i=0; $i+1 < sizeof($MM_fields); ($i=$i+2)) {
    $formVal = $MM_fields[$i+1];
    $MM_typesArray = explode(",", $MM_columns[$i+1]);
    $delim = $MM_typesArray[0];
    if($delim=="none") $delim="";
    $altVal = $MM_typesArray[1];
    if($altVal=="none") $altVal="";
    $emptyVal = $MM_typesArray[2];
    if($emptyVal=="none") $emptyVal="";
    if ($formVal == "" || !isset($formVal)) {
      $formVal = $emptyVal;
    }
    else {
      if ($altVal != "") {
        $formVal = $altVal;
      }
      else if ($delim == "'") { // escape quotes
        $formVal = $delim . $formVal . $delim;
        //$formVal = "'" . str_replace("'","\'",$formVal) . "'";
      }
      else {
        $formVal = $delim . $formVal . $delim;
      }
    }
    if ($i == 0) {
      $MM_tableValues = $MM_tableValues . $MM_columns[$i];
      $MM_dbValues = $MM_dbValues . $formVal;
    }
    else {
      $MM_tableValues = $MM_tableValues . "," . $MM_columns[$i];
      $MM_dbValues = $MM_dbValues . "," . $formVal;
    }
  }
  $MM_editQuery = "insert into " . $MM_editTable . " (" . $MM_tableValues . ") values (" . $MM_dbValues . ")";
  if ($MM_abortEdit!=1) {
    // execute the insert
    $queryrs = $jurisprudencia->Execute($MM_editQuery) or DIE($jurisprudencia->ErrorMsg());
    if ($MM_editRedirectUrl) {
      header ("Location: $MM_editRedirectUrl");		
    }
  }
}
?><?php
if ($accion == "buscar") {$bus = " WHERE voces='$nvoz' ORDER BY voces";}
?><?php
   $principal=$jurisprudencia->Execute("SELECT *  FROM sc_voces $bus") or DIE($jurisprudencia->ErrorMsg());
   $principal_numRows=0;
   $principal__totalRows=$principal->RecordCount();
?><?php
if ($principal__totalRows == 0 ) {
		$nueva_voz = $nvoz;
		$existe = 0;
		}
if ($principal__totalRows > 0 ) {
		$existe = $principal__totalRows;
		}
?><?php
   $Repeat1__numRows = -1;
   $Repeat1__index= 0;
   $principal_numRows = $principal_numRows + $Repeat1__numRows;
?>
<html>
<head>
<title>Crear Nueva Voz Principal</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
function salir() {
var acc = "<?php echo $accion?>";
	if (acc == 'carga' ) {opener.form1.thesauro.value = "<?php echo $voces?>";}
	opener.Fsumarios.style.visibility='visible';
	opener.contenedor.style.visibility='visible';
	opener.thesaurus.style.visibility='hidden';
	opener.form2.svoces.value = '';
	window.close();
}
function cancelar() {
location.href="crea_voz.php";
}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
</script>
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="titulo" style="position:absolute; left:180px; top:13px; width:407px; height:17px; z-index:1"> 
  <div align="center"><font color="#660000" face="Verdana, Arial, Helvetica, sans-serif" size="2"><b><font size="3">CREAR 
    NUEVA VOZ PRINCIPAL - THESAURO</font></b></font></div>
</div>
<div id="carga" style="position:absolute; left:185px; top:170px; width:352px; height:127px; z-index:2; visibility: hidden" class="ventana_consultas"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td> 
        <div align="center"><font color="#660000">Voz NO ENCONTRADA: Desea Guardarla?</font></div>
      </td>
    </tr>
  </table>
  <form method="post" action="<?php echo $MM_editAction?>" name="form1">
    <table border=0 cellpadding=2 cellspacing=0 align="center" width="313">
      <tr valign="baseline"> 
        <td nowrap align="right"><font face="Arial, Helvetica, sans-serif" size="2">Voz:</font></td>
        <td> 
          <input type="text" name="voces" value="<?php echo $nvoz?>" size="32">
        </td>
      </tr>
      <tr valign="bottom"> 
        <td nowrap align="center" colspan="2" height="49"> 
          <input type="hidden" name="accion" value="carga">
          <input type="hidden" name="MM_insert" value="true">
          <input type="submit" value="Guardar" name="submit">
          <input type="button" name="Submit4" value="Cancelar" onclick="cancelar()">
        </td>
      </tr>
    </table>
    </form>
</div>
<div id="listado" style="position:absolute; left:350px; top:63px; width:291px; height:315px; z-index:3; overflow: auto" class="ventana_marcos"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td>
        <div align="center"><font color="#660000"><b><font face="Arial, Helvetica, sans-serif" size="2">Listado 
          de Voces Existentes</font></b></font></div>
      </td>
    </tr>
  </table>
  <br>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <?php while (($Repeat1__numRows-- != 0) && (!$principal->EOF)) 
   { 
?>
    <tr> 
      <td> 
        <?php echo $principal->Fields("voces")?>
      </td>
    </tr>
    <?php
  $Repeat1__index++;
  $principal->MoveNext();
}
?>
  </table>
</div>
<div id="busqueda" style="position:absolute; left:5px; top:172px; width:321px; height:134px; z-index:4" class="ventana_ayuda"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td align="center"><font face="Arial, Helvetica, sans-serif" size="2"><b>B&uacute;squeda: 
        Ingrese la Nueva Voz Principal </b></font></td>
    </tr>
  </table><br>
  <form name="form2" method="post" action="<?php echo $PHP_SELF ?>">
    <table width="90%" border="0" cellspacing="0" cellpadding="0" align="center">
      <tr> 
        <td width="21%" align="right" height="34"><font face="Arial, Helvetica, sans-serif" size="2">Voz:</font></td>
        <td width="79%" height="34"> 
          <input type="text" name="nvoz" size="35">
        </td>
      </tr>
      <tr> 
        <td colspan="2" height="40" align="center"> 
          <input type="submit" name="Submit" value="Buscar">
          <input type="reset" name="Submit2" value="Borrar">
          <input type="button" name="Submit3" value="Salir" onclick="salir()">
        </td>
      </tr>
      <tr> 
        <td colspan="2" height="40"><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Por 
          favor ingrese la nueva voz en min&uacute;sculas y verificando su ortograf&iacute;a.
          <input type="hidden" name="accion" value="buscar">
          </font></td>
      </tr>
    </table>
  </form>
</div>
<?php 
	if ($accion=="buscar" && $existe == 0) {
		echo "<script>";
		echo "busqueda.style.visibility = 'hidden';";
		echo "listado.style.visibility = 'hidden';";
		echo "carga.style.visibility = 'visible';";
		echo "</script>";
		}
	if ($accion && $existe > 0) {
		echo "<script>";
		echo "busqueda.style.visibility = 'visible';";
		echo "listado.style.visibility = 'visible';";
		echo "</script>";
		}
?>
</body>
</html>
<?php
  $principal->Close();
?>
