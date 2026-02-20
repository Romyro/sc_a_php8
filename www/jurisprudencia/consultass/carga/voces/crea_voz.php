<?php
	$coneccion = "juris_carga";
?><?php
header("Cache-Control: no-cache, must-revalidate");           // HTTP/1.1
header("Pragma: no-cache");                                 // HTTP/1.0  
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../../adodb/adodb.inc.php");
  require("./../../../../../Connections/jurisprudencia.php");
?><?php
  // *** Edit Operations: declare Tables
  $MM_editAction = $PHP_SELF;
  if ($QUERY_STRING) {
    $MM_editAction = $MM_editAction . "?" . $QUERY_STRING;
  }

  $MM_abortEdit = 0;
  $MM_editQuery = "$PHP_SELF?voc=$voc";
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
   $thesaurus=$jurisprudencia->Execute("SELECT * FROM sc_voces") or DIE($jurisprudencia->ErrorMsg());
   $thesaurus_numRows=0;
   $thesaurus__totalRows=$thesaurus->RecordCount();
?>
<html>
<head>
<title>crear nuevas voces principales</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
function transfiere() {
form2.voc.value = form2.voces.value;
}
function salir() {
var origen = "<?php echo $origen;?>";
var sale = form2.voc.value;
if (origen=='nuevo') {opener.form1.principal.value = sale;}
if (origen=='modifica') {opener.parent.derecho.form1.thesauro.value = sale;}

window.close();
}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->
</script>
<style type="text/css">
<!--
.dialogo_1 {  background-color: #CCCCCC; border-style: outset; border-top-width: thin; border-right-width: thin; border-bottom-width: thin; border-left-width: thin}
-->
</style>
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="voz" style="position:absolute; left:13px; top:115px; width:345px; height:211px; z-index:4" class="dialogo_1"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td bgcolor="#660000"><font color="#FFFFFF">Crear Nueva Voz Principal - 
        Base: sc_voces</font></td>
    </tr>
  </table>
  <br>
  <table width="86%" border="1" cellspacing="0" cellpadding="0" height="127" align="center">
    <tr> 
      <td bordercolor="#660000"> 
        <p align="center"><b>Ingrese la Nueva Voz Principal</b></p>
        <form method="POST" action="<?php echo $MM_editAction?>" name="form2">
          <table border=0 cellpadding=2 cellspacing=0 align="center" width="299">
            <tr valign="baseline"> 
              <td nowrap align="center" height="39" valign="middle"> 
                <input type="text" name="voces" value="" size="30">
                <input type="button" value="Buscar" name="cancelar2" style="font-size:10px" onClick="buscar()">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="center"> 
                <input type="hidden" name="voc" value="<?php echo $voc;?>">
                <input type="hidden" name="MM_insert" value="true">
                <input type="submit" value="Guardar" name="submit" onclick="transfiere()">
                <input type="reset" value="Borrar" name="submit2">
                <input type="button" value="Cancelar" name="cancelar" onclick="salir()">
              </td>
            </tr>
          </table>
        </form>
        <p>&nbsp;</p>
      </td>
    </tr>
  </table>
</div>
<div id="mensaje" style="position:absolute; left:11px; top:359px; width:372px; height:48px; z-index:6; background-color: #D9D7CC; layer-background-color: #D9D7CC; border: 1px none #000000"> 
  Por favor ingrese la Voz Principal utilizando palabras en min&uacute;sculas 
  y verificando su ortograf&iacute;a.</div>
<div id="titulo" style="position:absolute; left:21px; top:10px; width:340px; height:25px; z-index:7"> 
  <div align="center"><font face="Arial, Helvetica, sans-serif"><b><font color="#660000">CREAR 
    NUEVAS VOCES</font></b></font></div>
</div>
</body>
</html>
<?php
  $thesaurus->Close();
?>
