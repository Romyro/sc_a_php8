<?php
/**
	VARIABLES DE INGRESO
	$id = id del fallo original
**/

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
    $MM_editTable  = "sc_r_fallos";
    $MM_editColumn = "id";
    $MM_recordId = "" . $MM_recordId . "";
    $MM_editRedirectUrl = "$PHP_SELF?id=$id";
    $MM_fieldsStr = "id_fallo|value|fojas|value|observaciones|value|libro|value";
    $MM_columnsStr = "id_fallo|none,none,NULL|fojas|',none,''|observaciones|',none,''|libro|',none,''";
  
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
   $Oref=$jurisprudencia->Execute("SELECT *  FROM sc_r_fallos WHERE id_fallo = '$id'") or DIE($jurisprudencia->ErrorMsg());
   $Oref_numRows=0;
   $Oref__totalRows=$Oref->RecordCount();
?><?php
   $Fallo=$jurisprudencia->Execute("SELECT *  FROM sc_fallos WHERE id='$id'") or DIE($jurisprudencia->ErrorMsg());
   $Fallo_numRows=0;
   $Fallo__totalRows=$Fallo->RecordCount();
?><?php
  // *** Recordset Stats, Move To Record, and Go To Record: declare stats variables
  
  // set the record count
  $Oref_total = $Oref->RecordCount();
  
  // set the number of rows displayed on this page
  if ($Oref_numRows < 0) {            // if repeat region set to all records
    $Oref_numRows = $Oref_total;
  } else if ($Oref_numRows == 0) {    // if no repeat regions
    $Oref_numRows = 1;
  }
  
  // set the first and last displayed record
  $Oref_first = 1;
  $Oref_last  = $Oref_first + $Oref_numRows - 1;
  
  // if we have the correct record count, check the other stats
  if ($Oref_total != -1) {
    $Oref_numRows = min($Oref_numRows, $Oref_total);
    $Oref_first  = min($Oref_first, $Oref_total);
    $Oref_last  = min($Oref_last, $Oref_total);
  }
  ?><?php
  // *** Recordset Stats: if we don't know the record count, manually count them
 
     // set the number of rows displayed on this page
    if ($Oref_numRows < 0 || $Oref_numRows > $Oref_total) {
      $Oref_numRows = $Oref_total;
    }
  
    // set the first and last displayed record
   $Oref_last  = min($Oref_first + $Oref_numRows - 1, $Oref_total);
    $Oref_first = min($Oref_first, $Oref_total);
?><?php $MM_paramName = ""; ?><?php
// *** Move To Record and Go To Record: declare variables

$MM_rs	  = &$Oref;
$MM_rsCount   = $Oref_total;
$MM_size      = $Oref_numRows;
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
$Oref_first = $MM_offset + 1;
$Oref_last  = $MM_offset + $MM_size;
if ($MM_rsCount != -1) {
  $Oref_first = $Oref_first<$MM_rsCount?$Oref_first:$MM_rsCount;
  $Oref_last  = $Oref_last<$MM_rsCount?$Oref_last:$MM_rsCount;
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
$id_Ref = $Oref->Fields("id");
?>
<html>
<head>
<title>Modifica Otras Referencias</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
function salir() {
		opener.location.reload();
		window.close();
		}

function borrar() {
var ii = "<?php echo $id_Ref;?>";
var fal= "<?php echo $Fallo->Fields('fallo')?>";
var Fid= "<?php echo $id;?>";
var ll  = "Se ha solicitado BORRAR EL REGISTRO Nº: " + ii + "\n\n";
ll += "Datos del Registro:\n\nLibro\t: " + form1.tipo.value + form1.nlibro.value + "\n";
ll += "Fojas\t: " + form1.fojas.value + "\nFallo\t: " + fal + "\n\n\tProcede con el BORRADO?\n";
var ok =confirm(ll);
if (ok) {location.href="../php/borrar.php?Fid=" + Fid + "&sobre=oref&id=<?php echo $id_Ref;?>";}

}

function VerificaM() {
var men = "";

if (!form1.nlibro.value) {men  = "Número de Libro\t: No puede estar en Blanco.\n";}
if (!form1.fojas.value)  {men += "Número de Fojas\t: No puede estar en Blanco.\n";}
if (men) {
	men = "\t.......... PRECAUCION ..........\n\nSe han detectado los siguientes ERRORES:\n\n" + men;
	alert(men);
	return false;
	}

if (!men) {
	while (form1.nlibro.value.length < 3) {form1.nlibro.value = "0" + form1.nlibro.value;}
	while (form1.fojas.value.length < 3) {form1.fojas.value = "0" + form1.fojas.value;}
	form1.libro.value = form1.tipo.value + form1.nlibro.value;
	return true;
	}

}
function VerificaC() {
var men = "";

if (!form2.nnlibro.value) {men  = "Número de Libro\t: No puede estar en Blanco.\n";}
if (!form2.fojas.value)   {men += "Número de Fojas\t: No puede estar en Blanco.\n";}
if (men) {
	men = ".......... Precaución ..........\n\nSe han detectado los siguientes ERRORES:\n\n" + men;
	alert(men);
	return false;
	}

if (!men) {
	while (form2.nnlibro.value.length < 3) {form2.nnlibro.value = "0" + form2.nnlibro.value;}
	while (form2.fojas.value.length < 3) {form2.fojas.value = "0" + form2.fojas.value;}
	form2.libro.value = form2.nntipo.value + form2.nnlibro.value;
	return true;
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
<link rel="stylesheet" href="dialogo_uno.css" type="text/css">
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="Layer1" style="position:absolute; left:46px; top:22px; width:441px; height:220px; z-index:1" class="Ventana_uno"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#0000FF">
    <tr> 
      <td align="center"><font face="Arial, Helvetica, sans-serif" size="2"><b><font color="#FFFFFF">Referencias 
        a Fallos:</font></b><font color="#FFFFFF"> Visualizando 
        <?php echo $Oref_first?>
        de 
        <?php echo $Oref_total?>
        </font> </font> </td>
    </tr>
  </table>
  <table border="0" width="50%" align="center">
    <tr> 
      <td width="23%" align="center"> 
        <?php if ($MM_offset != 0) { ?>
        <a href="<?php echo $MM_moveFirst?>"><img src="imagenes/First.gif" border=0 width="18" height="13"></a> 
        <?php } // end $MM_offset != 0 ?>
      </td>
      <td width="31%" align="center"> 
        <?php if ($MM_offset != 0) { ?>
        <a href="<?php echo $MM_movePrev?>"><img src="imagenes/Previous.gif" border=0 width="14" height="13"></a> 
        <?php } // end $MM_offset != 0 ?>
      </td>
      <td width="23%" align="center"> 
        <?php if (!$MM_atTotal) { ?>
        <a href="<?php echo $MM_moveNext?>"><img src="imagenes/Next.gif" border=0 width="14" height="13"></a> 
        <?php } // end !$MM_atTotal ?>
      </td>
      <td width="23%" align="center"> 
        <?php if (!$MM_atTotal) { ?>
        <a href="<?php echo $MM_moveLast?>"><img src="imagenes/Last.gif" border=0 width="18" height="13"></a> 
        <?php } // end !$MM_atTotal ?>
      </td>
    </tr>
  </table>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center" width="46%" nowrap><font face="Arial, Helvetica, sans-serif" size="2"><b>Total 
        de Referencias:</b> <font color="#FFFFFF"> <font color="#660000"> <b>
        <?php echo $Oref_total?>
        </b></font> </font> </font></td>
      <td align="center" width="54%"><font face="Arial, Helvetica, sans-serif" size="2"><b>MODIFICAR 
        REFERENCIAS </b></font></td>
    </tr>
    <tr> 
      <td height="9" colspan="2"> 
        <hr>
      </td>
    </tr>
  </table>
  <form method="POST" action="<?php echo $MM_editAction?>" name="form1" onSubmit="return VerificaM()">
    <table border=0 cellpadding=2 cellspacing=0 align="center" width="385" height="138">
      <tr valign="baseline"> 
        <td nowrap align="right"><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Fallo 
          Origen:</font></td>
        <td> <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> <b> 
          <?php echo $Oref->Fields("id_fallo")?>
          </b> 
          <input type="hidden" name="id_fallo" value="<?php echo $Oref->Fields("id_fallo")?>" size="32">
          </font></td>
        <td><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>F
<?php echo $Fallo->Fields("fallo")?>
          </b></font></td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right"><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Libro:</font></td>
        <td colspan="2"> <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
          <?php
			$lib = $Oref->Fields("libro");
			$tt  = substr($lib,0,1);
			$vv  = substr($lib,1,strlen($lib));
		  ?>
          <select name="tipo" value="<?php echo $tt;?>">
            <option value="A">Auto</option>
            <option value="S">Sentencia</option>
          </select>
          <input type="text" name="nlibro" size="5" value="<?php echo $vv;?>">
          </font></td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right" height="2"><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Fojas:</font></td>
        <td height="2" colspan="2"> <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
          <input type="text" name="fojas" value="<?php echo $Oref->Fields("fojas")?>" size="5" maxlength="3">
          </font></td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right" height="40"><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Observaciones:</font></td>
        <td nowrap height="40" colspan="2"> 
          <input type="text" name="observaciones" size="45" value="<?php echo $Oref->Fields("observaciones")?>">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap colspan="3" align="center"> 
          <input type="submit" value="Guardar" name="submit" style="font-size:9px">
          <input type="reset" name="Reset" value="Anular" style="font-size:9px">
          <input type="button" name="Button2" value="     Borrar" style="background-color:#DAC6BC;  font size=9px; background-image: url(../../imagenes/peligro_5.gif);background-repeat: no-repeat; background-position: left center" onClick="borrar()">
          <input type="button" name="Button" value="Salir" style="font-size:9px" onclick="salir()">
          <input type="hidden" name="libro">
          <input type="hidden" name="MM_recordId" value="<?php echo $Oref->Fields("id") ?>">
          <input type="hidden" name="MM_update" value="true">
        </td>
      </tr>
    </table>
  </form>
</div>
</body>
</html>
<?php
  $Oref->Close();
?><?php
  $Fallo->Close();
?>
