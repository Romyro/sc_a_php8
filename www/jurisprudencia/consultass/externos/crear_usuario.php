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
   $MM_editTable  = "extraer_usuarios";
   $MM_editRedirectUrl = "usuarios_externos.php";
   $MM_fieldsStr = "nusuario|value|usuario_1|value|clave_1|value";
   $MM_columnsStr = "nusuario|',none,''|usuario_1|',none,''|clave_1|',none,''";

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
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
function salir() {
location.href="usuarios_externos.php";

}
function Vinsertar() {
var men = "";
if (!form1.nusuario.value ) {men  ="El campo NOMBRE no puede estar en blanco.\n";}
if (!form1.usuario_1.value )  {men +="El campo USUARIO no puede estar en blanco.\n";}
if (!form1.clave_1.value )    {men +="El campo CLAVE no puede estar en blanco.\n";}

if (!men) {return true;}
if (men) {
			men = "ERROR..........\n\n" + men;
			alert(men);
			return false;
			}


}

function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->
</script>
</head>
<body bgcolor="#FFFFFF" text="#000000" onload="form1.nusuario.focus()" onSubmit="Vinsertar()">
<div id="Layer1" style="position:absolute; left:161px; top:134px; width:430px; height:226px; z-index:1; background-color: #DBD2B0; layer-background-color: #DBD2B0; border: 1px none #000000"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td bgcolor="#6699CC" align="center" height="17"><font color="#FFFFFF"><b>2. 
        FORMULARIO:</b></font> <b>complete la informci&oacute;n y pulse Crear</b></td>
    </tr>
  </table>
  <br>
  <table width="90%" border="1" cellspacing="0" cellpadding="0" align="center" height="180">
    <tr> 
      <td> 
        <form method="POST" action="<?php echo $MM_editAction?>" name="form1">
          <table border=0 cellpadding=2 cellspacing=0 align="center" height="150" width="296">
            <tr valign="baseline"> 
              <td nowrap align="right" height="41"><font face="Arial, Helvetica, sans-serif" size="2">Nombre:</font></td>
              <td height="41"> <font face="Arial, Helvetica, sans-serif" size="2"> 
                <input type="text" name="nusuario" value="<?php echo $nombre;?>" size="32">
                </font></td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right"><font face="Arial, Helvetica, sans-serif" size="2">Usuario:</font></td>
              <td> <font face="Arial, Helvetica, sans-serif" size="2"> 
                <input type="text" name="usuario_1" value="" size="32">
                </font></td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right"><font face="Arial, Helvetica, sans-serif" size="2">Clave:</font></td>
              <td> <font face="Arial, Helvetica, sans-serif" size="2"> 
                <input type="text" name="clave_1" value="" size="32">
                </font></td>
            </tr>
            <tr valign="bottom"> 
              <td nowrap align="center" colspan="2" height="33"> <font face="Arial, Helvetica, sans-serif" size="2"> 
                <input type="hidden" name="MM_insert" value="true">
                <input type="submit" value="Crear" name="submit">
                <input type="button" value="Cancelar" name="submit2" onClick="salir()">
                </font></td>
            </tr>
          </table>
        </form>
      </td>
    </tr>
  </table>
</div>
<div id="Layer2" style="position:absolute; left:162px; top:41px; width:427px; height:33px; z-index:2"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center"><b><font face="Verdana, Arial, Helvetica, sans-serif" size="2">CREAR 
        NUEVO USUARIO </font><font color="#660000"> <b>&laquo;&laquo; 
        <?php echo $nombre;?>
        </b> &raquo;&raquo; no encontrado</font></b></td>
    </tr>
    <tr> 
      <td align="center"> <font color="#660000"> </font></td>
    </tr>
  </table>
</div>
</body>
</html>


