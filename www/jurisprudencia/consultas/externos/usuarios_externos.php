<?php
			// ******** Recibe $usuario_1 y $clave_1 *****************
			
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
  // *** Update Record: set variables
  
  if (isset($MM_update) && (isset($MM_recordId))) {
  
    $MM_editConnection = $MM_jurisprudencia_STRING;
    $MM_editTable  = "extraer_usuarios";
    $MM_editColumn = "id";
    $MM_recordId = "" . $MM_recordId . "";
    $MM_editRedirectUrl = "";
    $MM_fieldsStr = "usuario_1|value|clave_1|value|nusuario|value";
    $MM_columnsStr = "usuario_1|',none,''|clave_1|',none,''|nusuario|',none,''";
  
    // create the $MM_fields and $MM_columns arrays
   $MM_fields = Explode("|", $MM_fieldsStr);
   $MM_columns = Explode("|", $MM_columnsStr);
    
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
// *** Insert Record: set Variables

if (isset($MM_insert)){

   // $MM_editConnection = MM_jurisprudencia_STRING;
   $MM_editTable  = "extraer_usuarios";
   $MM_editRedirectUrl = "";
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
  // *** Update Record: construct a sql update statement and execute it
  
 if (isset($MM_update) && (isset($MM_recordId))) {
  
	// create the sql update statement
	$MM_editQuery = "update " . $MM_editTable . " set ";
	for ( $i=0; $i+1 < sizeof($MM_fields); ($i=$i+2)) 
	{
		$formVal = $MM_fields[$i+1];
		$MM_typesArray = Explode(",", $MM_columns[$i+1]);
		$delim =    ($MM_typesArray[0] != "none") ? $MM_typesArray[0] : "";
		$altVal =   ($MM_typesArray[1] != "none") ? $MM_typesArray[1] : "";
		$emptyVal = ($MM_typesArray[2] != "none") ? $MM_typesArray[2] : "";
		if ($formVal == "" || !isset($formVal)) 
		{
			$formVal = $emptyVal;
		} 
		else 
		{
			if ($altVal != "") 
			{
				$formVal = $altVal;
			} 
			else if ($delim == "'") 
			{ // do not escape quotes in PHP4
				$formVal = "'" .$formVal . "'";
			} 
			else 
			{
				$formVal = $delim . $formVal . $delim;
			}
		}
		if ($i != 0)
			{
				$MM_editQuery = $MM_editQuery . ", " . $MM_columns[$i] . " = " . $formVal;
			}
			else
			{
				$MM_editQuery = $MM_editQuery . $MM_columns[$i] . " = " . $formVal;
			}
		}

	$MM_editQuery = $MM_editQuery . " where " . $MM_editColumn . " = " . $MM_recordId;

	if ($MM_abortEdit != 1)
	{
		// execute the insert
		$queryrs = $jurisprudencia->Execute($MM_editQuery) or DIE($jurisprudencia->ErrorMsg());
		if ($MM_editRedirectUrl) 
		{
			header ("Location: $MM_editRedirectUrl");
		}		 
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
   $clave=$jurisprudencia->Execute("SELECT *  FROM extraer_usuarios ORDER BY id") or DIE($jurisprudencia->ErrorMsg());
   $clave_numRows=0;
   $clave__totalRows=$clave->RecordCount();
?><?php
  // *** Recordset Stats, Move To Record, and Go To Record: declare stats variables
  
  // set the record count
  $clave_total = $clave->RecordCount();
  
  // set the number of rows displayed on this page
  if ($clave_numRows < 0) {            // if repeat region set to all records
    $clave_numRows = $clave_total;
  } else if ($clave_numRows == 0) {    // if no repeat regions
    $clave_numRows = 1;
  }
  
  // set the first and last displayed record
  $clave_first = 1;
  $clave_last  = $clave_first + $clave_numRows - 1;
  
  // if we have the correct record count, check the other stats
  if ($clave_total != -1) {
    $clave_numRows = min($clave_numRows, $clave_total);
    $clave_first  = min($clave_first, $clave_total);
    $clave_last  = min($clave_last, $clave_total);
  }
  ?><?php
  // *** Recordset Stats: if we don't know the record count, manually count them
 
     // set the number of rows displayed on this page
    if ($clave_numRows < 0 || $clave_numRows > $clave_total) {
      $clave_numRows = $clave_total;
    }
  
    // set the first and last displayed record
   $clave_last  = min($clave_first + $clave_numRows - 1, $clave_total);
    $clave_first = min($clave_first, $clave_total);
?><?php $MM_paramName = ""; ?><?php
// *** Move To Record and Go To Record: declare variables

$MM_rs	  = &$clave;
$MM_rsCount   = $clave_total;
$MM_size      = $clave_numRows;
$MM_uniqueCol = "";
$MM_paramName = "";
$MM_offset = 0;
$MM_atTotal = false;
$MM_paramIsDefined = ($MM_paramName != "" && isset($$MM_paramName));
?><?php
// *** Move To Record: handle 'index' or 'offset' parameter

if (!$MM_paramIsDefined && $MM_rsCount != 0) {

	// use index parameter if defined, otherwise use offset parameter
	if(isset($index)){
		$r = $index;
	} else {
		if(isset($offset)) {
			$r = $offset;
		} else {
			$r = 0;
		}
	}
	$MM_offset = $r;

	// if we have a record count, check if we are past the end of the recordset
	if ($MM_rsCount != -1) {
		if ($MM_offset >= $MM_rsCount || $MM_offset == -1) {  // past end or move last
			if (($MM_rsCount % $MM_size) != 0) {  // last page not a full repeat region
				$MM_offset = $MM_rsCount - ($MM_rsCount % $MM_size);
			}
			else {
				$MM_offset = $MM_rsCount - $MM_size;
			}
		}
	}

	// move the cursor to the selected record
	for ($i=0;!$MM_rs->EOF && ($i < $MM_offset || $MM_offset == -1); $i++) {
		$MM_rs->MoveNext();
	}
	if ($MM_rs->EOF) $MM_offset = $i;  // set MM_offset to the last possible record
}
?><?php
// *** Move To Record: if we dont know the record count, check the display range

if ($MM_rsCount == -1) {

  // walk to the end of the display range for this page
  for ($i=$MM_offset; !$MM_rs->EOF && ($MM_size < 0 || $i < $MM_offset + $MM_size); $i++) {
    $MM_rs->MoveNext();
  }

  // if we walked off the end of the recordset, set MM_rsCount and MM_size
  if ($MM_rs->EOF) {
    $MM_rsCount = $i;
    if ($MM_size < 0 || $MM_size > $MM_rsCount) $MM_size = $MM_rsCount;
  }

  // if we walked off the end, set the offset based on page size
  if ($MM_rs->EOF && !$MM_paramIsDefined) {
    if (($MM_rsCount % $MM_size) != 0) {  // last page not a full repeat region
      $MM_offset = $MM_rsCount - ($MM_rsCount % $MM_size);
    } else {
      $MM_offset = $MM_rsCount - $MM_size;
    }
  }

  // reset the cursor to the beginning
  $MM_rs->MoveFirst();

  // move the cursor to the selected record
  for ($i=0; !$MM_rs->EOF && $i < $MM_offset; $i++) {
    $MM_rs->MoveNext();
  }
}
?><?php
// *** Move To Record: update recordset stats

// set the first and last displayed record
$clave_first = $MM_offset + 1;
$clave_last  = $MM_offset + $MM_size;
if ($MM_rsCount != -1) {
  $clave_first = $clave_first<$MM_rsCount?$clave_first:$MM_rsCount;
  $clave_last  = $clave_last<$MM_rsCount?$clave_last:$MM_rsCount;
}

// set the boolean used by hide region to check if we are on the last record
$MM_atTotal = ($MM_rsCount != -1 && $MM_offset + $MM_size >= $MM_rsCount);
?><?php
// *** Go To Record and Move To Record: create strings for maintaining URL and Form parameters

// create the list of parameters which should not be maintained
$MM_removeList = "&index=";
if ($MM_paramName != "") $MM_removeList .= "&".strtolower($MM_paramName)."=";
$MM_keepURL="";
$MM_keepForm="";
$MM_keepBoth="";
$MM_keepNone="";

// add the URL parameters to the MM_keepURL string
reset ($HTTP_GET_VARS);
while (list ($key, $val) = each ($HTTP_GET_VARS)) {
	$nextItem = "&".strtolower($key)."=";
	if (!stristr($MM_removeList, $nextItem)) {
		$MM_keepURL .= "&".$key."=".urlencode($val);
	}
}

// add the URL parameters to the MM_keepURL string
if(isset($HTTP_POST_VARS)){
	reset ($HTTP_POST_VARS);
	while (list ($key, $val) = each ($HTTP_POST_VARS)) {
		$nextItem = "&".strtolower($key)."=";
		if (!stristr($MM_removeList, $nextItem)) {
			$MM_keepForm .= "&".$key."=".urlencode($val);
		}
	}
}

// create the Form + URL string and remove the intial '&' from each of the strings
$MM_keepBoth = $MM_keepURL."&".$MM_keepForm;
if (strlen($MM_keepBoth) > 0) $MM_keepBoth = substr($MM_keepBoth, 1);
if (strlen($MM_keepURL) > 0)  $MM_keepURL = substr($MM_keepURL, 1);
if (strlen($MM_keepForm) > 0) $MM_keepForm = substr($MM_keepForm, 1);
?><?php
// *** Move To Record: set the strings for the first, last, next, and previous links

$MM_moveFirst="";
$MM_moveLast="";
$MM_moveNext="";
$MM_movePrev="";
$MM_keepMove = $MM_keepBoth;  // keep both Form and URL parameters for moves
$MM_moveParam = "index";

// if the page has a repeated region, remove 'offset' from the maintained parameters
if ($MM_size > 1) {
  $MM_moveParam = "offset";
  if (strlen($MM_keepMove)> 0) {
    $params = explode("&", $MM_keepMove);
    $MM_keepMove = "";
    for ($i=0; $i < sizeof($params); $i++) {
      list($nextItem) = explode("=", $params[$i]);
      if (strtolower($nextItem) != $MM_moveParam)  {
        $MM_keepMove.="&".$params[$i];
      }
    }
    if (strlen($MM_keepMove) > 0) $MM_keepMove = substr($MM_keepMove, 1);
  }
}

// set the strings for the move to links
if (strlen($MM_keepMove) > 0) $MM_keepMove.="&";
$urlStr = $PHP_SELF."?".$MM_keepMove.$MM_moveParam."=";
$MM_moveFirst = $urlStr."0";
$MM_moveLast  = $urlStr."-1";
$MM_moveNext  = $urlStr.($MM_offset + $MM_size);
$MM_movePrev  = $urlStr.(max($MM_offset - $MM_size,0));
?><?php
if ($accion =="borrar") {
	$Borra=$jurisprudencia->Execute("DELETE FROM extraer_usuarios WHERE id='$id'") or DIE($jurisprudencia->ErrorMsg());
	header("location:usuarios_externos.php?ids=$id&estado=borrado&nom=$nom");
}

// *****************************

if ($accion == "buscar" && $nombre) {
$nombre = trim($nombre);
$ing = explode(" ",$nombre);
for ($i==0;$i<count($ing);$i++) { 
			if ($i>0) {$bus .=" AND ";}
			$bus .= " nusuario like('%" .$ing[$i] ."%')";
			}
$bus = " WHERE " .$bus;
	$Busca=$jurisprudencia->Execute("SELECT * FROM extraer_usuarios $bus") or DIE($jurisprudencia->ErrorMsg());
	$resultado=$Busca->RecordCount();
	if ($resultado == 0) {header("location:crear_usuario.php?nombre=$nombre");}
	if ($resultado != 0) {$accion = "encontrado";}
} // fin accion
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
function borrar() {
var ids  = form1.MM_recordId.value;
var nom  = form1.nusuario.value;
var usu  = form1.usuario_1.value;
var ok= confirm("PRECAUCION..........\nEstá por borrar el Registro Nº " + ids + "\n\n" + "Nombre\t:\t" + nom + "\nUsuario\t:\t" + usu);
if (ok) {location.href="usuarios_externos.php?nom=" + nom + "&id=" + ids + "&accion=borrar";}
		
}
function Vbuscar() {
var men = "";
if (!form2.nombre.value) {
	alert("ERROR.....\n\nClaro, usted pretende que yo adivine el nombre...");
	return false;
	}
else {return true;}
}
function verifica() {
var estado = 0;
var men = "";
if (!form1.usuario_1.value) {
			estado = 1;
			men = "El campo USUARIO no puede estar vacío.\n";
			}
if (!form1.clave_1.value) {
			estado = 1;
			men += "El campo CLAVE no puede estar vacío.\n";
			}
if (!form1.nusuario.value) {
			estado = 1;
			men += "El campo NOMBRE no puede estar vacío.\n";
			}
if (estado == 0) {return true;}
if (estado != 0) {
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
<body bgcolor="#FFFFFF" text="#000000" onload = "form2.nombre.focus()">
<div id="informe" style="position:absolute; left:49px; top:5px; width:650px; height:145px; z-index:1"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000"><b>AREA 
        USUARIO EXTERNOS</b></font></td>
    </tr>
    <tr> 
      <td align="center"><font face="Arial, Helvetica, sans-serif" size="2">Para 
        poder ingresar un nuevo usuario deber&aacute; seguir los siguientes pasos: 
        </font></td>
    </tr>
    <tr> 
      <td> 
        <p align="justify"><font face="Arial, Helvetica, sans-serif" size="2"><b>1</b>. 
          Ingrese el nombre o parte del mismo de la Instituci&oacute;n, comercio, 
          empresa, etc. que solicita disponer de una clave de acceso.-<br>
          <b><u>Pulse Buscar.</u></b> El sistema buscar&aacute; el nombre indicado: 
          Si el mismo existe no se permitir&aacute; ingresarlo nuevamente. Si 
          el mismo no existe deber&aacute; completar un nuevo formulario.<br>
          <b>2. <u>Formulario:</u></b><br>
          <b>A.</b> <b>Nombre de la instituci&oacute;n:</b> complete el nombre 
          si fuese necesario.<br>
          <b>B.</b> <b>Nombre de Usuario:</b> puede contener letras y n&uacute;meros, 
          may&uacute;sculas y min&uacute;sculas. Evite signos extra&ntilde;os, 
          acentos y &Ntilde;. (M&aacute;ximo 16 caracteres)<br>
          <b>C.</b> <b>Clave de acceso:</b> deber&aacute; ser distinta del nombre 
          de usuario. Rigen las mismas condiciones que para el nombre de usuario. 
          (M&aacute;ximo 16 caracteres)</font></p>
      </td>
    </tr>
  </table>
</div>
<div id="modificar" style="position:absolute; left:370px; top:210px; width:377px; height:219px; z-index:2; background-color: #CCC4BB; layer-background-color: #CCC4BB; border: 1px none #000000"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center" bgcolor="#6699CC"> <font face="Arial, Helvetica, sans-serif" size="2">Usuarios 
        Existentes:<b>&laquo;&laquo; 
        <?php echo $clave_first?>
        de 
        <?php echo $clave_total?>
        &raquo;&raquo; </b></font></td>
    </tr>
  </table>
  <table border="0" width="50%" align="center">
    <tr> 
      <td width="23%" align="center"> 
        <?php if ($MM_offset != 0) { ?>
        <a href="<?php echo $MM_moveFirst?>"><img src="../carga/imagenes/First.gif" border=0 width="18" height="13"></a> 
        <?php } // end $MM_offset != 0 ?>
      </td>
      <td width="31%" align="center"> 
        <?php if ($MM_offset != 0) { ?>
        <a href="<?php echo $MM_movePrev?>"><img src="../carga/imagenes/Previous.gif" border=0 width="14" height="13"></a> 
        <?php } // end $MM_offset != 0 ?>
      </td>
      <td width="23%" align="center"> 
        <?php if (!$MM_atTotal) { ?>
        <a href="<?php echo $MM_moveNext?>"><img src="../carga/imagenes/Next.gif" border=0 width="14" height="13"></a> 
        <?php } // end !$MM_atTotal ?>
      </td>
      <td width="23%" align="center"> 
        <?php if (!$MM_atTotal) { ?>
        <a href="<?php echo $MM_moveLast?>"><img src="../carga/imagenes/Last.gif" border=0 width="18" height="13"></a> 
        <?php } // end !$MM_atTotal ?>
      </td>
    </tr>
  </table>
  <hr>
  <form method="POST" action="<?php echo $MM_editAction?>" name="form1" onSubmit="return verifica()">
    <table border=0 cellpadding=2 cellspacing=0 align="center" height="148" width="286">
      <tr valign="baseline"> 
        <td nowrap align="right"><font face="Arial, Helvetica, sans-serif" size="2">Nombre:</font></td>
        <td> 
          <input type="text" name="nusuario" value="<?php echo $clave->Fields("nusuario")?>" size="32">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right"><font face="Arial, Helvetica, sans-serif" size="2">Usuario:</font></td>
        <td> 
          <input type="text" name="usuario_1" value="<?php echo $clave->Fields("usuario_1")?>" size="32" maxlength="16">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right"><font face="Arial, Helvetica, sans-serif" size="2">Clave:</font></td>
        <td> 
          <input type="text" name="clave_1" value="<?php echo $clave->Fields("clave_1")?>" size="32" maxlength="16">
        </td>
      </tr>
      <tr valign="bottom"> 
        <td nowrap align="center" colspan="2"> 
          <input type="hidden" name="MM_update" value="true">
          <input type="hidden" name="MM_recordId" value="<?php echo $clave->Fields("id") ?>">
          <input type="submit" value="Guardar Cambios" name="submit" style="font-size:9px">
          <input type="button" name="Button" value="     Borrar" style="background-color:#DAC6BC;  font size=9px; background-image: url(../../imagenes/peligro_5.gif);background-repeat: no-repeat; background-position: left center" onClick="borrar()">
        </td>
      </tr>
    </table>
  </form>
</div>
<div id="buscar" style="position:absolute; left:11px; top:240px; width:339px; height:192px; z-index:3; background-color: #CCDDDD; layer-background-color: #CCDDDD; border: 1px none #000000; visibility: visible"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td bgcolor="#6699CC" align="center"><font face="Arial, Helvetica, sans-serif" size="2" color="#FFFFFF"><b>1.<font color="#000000"> 
        &laquo;&laquo;</font></b></font> <font color="#000000"><b><font face="Arial, Helvetica, sans-serif" size="2"> 
        Ingresar Nuevo Usuario &raquo;&raquo;</font></b></font></td>
    </tr>
  </table>
  <br>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td> 
        <table width="90%" border="0" cellspacing="0" cellpadding="0" align="center">
          <tr> 
            <td colspan="2"><font face="Arial, Helvetica, sans-serif" size="2">Ingrese 
              el nombre de la empresa a registrar o parte del mismo</font> </td>
          </tr>
        </table>
        <br>
        <form name="form2" method="post" action="<?php echo $PHP_SELF;?>" onSubmit="return Vbuscar()">
          <table width="90%" border="0" cellspacing="0" cellpadding="0" align="center">
            <tr> 
              <td width="22%" align="center"><font face="Arial, Helvetica, sans-serif" size="2">Nombre:</font></td>
              <td width="78%"> 
                <input type="text" name="nombre" size="30">
              </td>
            </tr>
            <tr> 
              <td width="22%">&nbsp;</td>
              <td width="78%">&nbsp;</td>
            </tr>
            <tr align="center"> 
              <td colspan="2"> 
                <input type="hidden" name="accion" value="buscar">
                <input type="submit" name="Submit" value="Buscar" style="font-size:9px">
                <input type="reset" name="Submit2" value="Borrar" style="font-size:9px">
              </td>
            </tr>
          </table>
        </form>
      </td>
    </tr>
  </table>
</div>
<div id="nones" style="position:absolute; left:370px; top:261px; width:377px; height:121px; z-index:4; background-color: #CCC4BB; layer-background-color: #CCC4BB; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td bgcolor="#6699CC" align="center"><font color="#FFFFFF" face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>Mensaje 
        del sistema</b></font></td>
    </tr>
  </table>
  <br>
  <table width="90%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td><font face="Verdana, Arial, Helvetica, sans-serif" size="2">No se han 
        encontrado registros en el Banco de Datos de Usuarios Externos.<br>
        Para crear un nuevo usuario deber&aacute; utilizar el formulario 1.-</font></td>
    </tr>
  </table>
</div>
<?php
	if ($clave__totalRows == 0) {?>
<script>
	nones.style.visibility = "visible";
	modificar.style.visibility = "hidden";
	</script>
<?php } ?>
<?php
	if ($estado == "borrado") {?>
$estado = ""; 
<script>
	alert("El Registro Nº <?php echo $ids;?>\nPerteneciente a:\t<?php echo $nom;?>\n\nFue borrado satisfactoriamente");
	location.href="usuarios_externos.php";
	</script>
<?php } ?>
<?php
	if ($accion == "encontrado") { ?>
$encontrado = ""; 
<script>
	alert(".......... Imposible Crear Registro ..........\n\nEl nombre ingresado: <?php echo $nombre;?>\nHa sido encontrado en el Banco de Datos.\n\nPor favor verifíquelo en el panel de la derecha o bién ingrese otro nombre o el nombre completo para evitar coincidencias. Gracias");
	location.href="usuarios_externos.php";
	</script>
<?php } ?>
</body>
</html>
<?php
  $clave->Close();
?>
