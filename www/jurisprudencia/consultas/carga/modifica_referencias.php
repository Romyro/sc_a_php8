<?php
/**
	................ VARIABLE DE INGRESO .........................
			$SID : sesion activa;
	..............................................................
**/
if ($SID) {
			session_id($SID);
			session_start();
			if ($_SESSION['LSID'] != $SID) {$error = 1;}
			}
if (!$SID || $error == 1) {
			echo "<center><b>IMPOSIBLE MOSTRAR LA PÁGINA SOLICITADA...</b></center>";
			exit;
			}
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
    $MM_editTable  = "sc_referencias";
    $MM_editColumn = "id";
    $MM_recordId = "" . $MM_recordId . "";
    $MM_editRedirectUrl = "";
    $MM_fieldsStr = "norma|value|numero|value|articulo|value|tipo|value|inciso|value|ano|value|provincia|value";
    $MM_columnsStr = "norma|',none,''|numero|none,none,NULL|articulo|none,none,NULL|tipo|',none,''|inciso|',none,''|ano|',none,''|provincia|',none,''";
  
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
  // *** Delete Record: declare variables
  if (isset($MM_delete) && (isset($MM_recordId))) {
    $MM_editConnection = $MM_jurisprudencia_STRING;
    $MM_editTable  = "sc_referencias";
    $MM_editColumn = "id";
    $MM_recordId = "" . $MM_recordId . "";
    $MM_editRedirectUrl = "";
  
    if ($MM_editRedirectUrl && $QUERY_STRING && (strlen($QUERY_STRING) > 0)) {
      $MM_editRedirectUrl = $MM_editRedirectUrl . ((strpos($MM_editRedirectUrl, '?') == false)?"?":"&") . $QUERY_STRING;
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
  // *** Delete Record: construct a sql delete statement and execute it
  if (isset($MM_delete) && (isset($MM_recordId))) {
    $MM_editQuery = "delete from " . $MM_editTable . " where " . $MM_editColumn . " = " . $MM_recordId;
    if ($MM_abortEdit!=1) {
      $queryrs = $jurisprudencia->Execute($MM_editQuery) or DIE($jurisprudencia->ErrorMsg());
	if ($total == '0') {$MM_editRedirectUrl = "modifica_sumarios.php?SID=$SID&accion=$accion&nfallo=$fallo";}
      if ($MM_editRedirectUrl) {
        header ("Location: $MM_editRedirectUrl");
      }		 
    }
  }
?><?php
   $ref=$jurisprudencia->Execute("SELECT *  FROM sc_referencias  WHERE sumario='$sumario'") or DIE($jurisprudencia->ErrorMsg());
   $ref_numRows=0;
   $ref__totalRows=$ref->RecordCount();
?><?php
   $normativa=$jurisprudencia->Execute("SELECT * FROM juris_norma") or DIE($jurisprudencia->ErrorMsg());
   $normativa_numRows=0;
   $normativa__totalRows=$normativa->RecordCount();
?><?php
  // *** Recordset Stats, Move To Record, and Go To Record: declare stats variables
  
  // set the record count
  $ref_total = $ref->RecordCount();
  
  // set the number of rows displayed on this page
  if ($ref_numRows < 0) {            // if repeat region set to all records
    $ref_numRows = $ref_total;
  } else if ($ref_numRows == 0) {    // if no repeat regions
    $ref_numRows = 1;
  }
  
  // set the first and last displayed record
  $ref_first = 1;
  $ref_last  = $ref_first + $ref_numRows - 1;
  
  // if we have the correct record count, check the other stats
  if ($ref_total != -1) {
    $ref_numRows = min($ref_numRows, $ref_total);
    $ref_first  = min($ref_first, $ref_total);
    $ref_last  = min($ref_last, $ref_total);
  }
  ?><?php
  // *** Recordset Stats: if we don't know the record count, manually count them
 
     // set the number of rows displayed on this page
    if ($ref_numRows < 0 || $ref_numRows > $ref_total) {
      $ref_numRows = $ref_total;
    }
  
    // set the first and last displayed record
   $ref_last  = min($ref_first + $ref_numRows - 1, $ref_total);
    $ref_first = min($ref_first, $ref_total);
?><?php $MM_paramName = ""; ?><?php
// *** Move To Record and Go To Record: declare variables

$MM_rs	  = &$ref;
$MM_rsCount   = $ref_total;
$MM_size      = $ref_numRows;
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
$ref_first = $MM_offset + 1;
$ref_last  = $MM_offset + $MM_size;
if ($MM_rsCount != -1) {
  $ref_first = $ref_first<$MM_rsCount?$ref_first:$MM_rsCount;
  $ref_last  = $ref_last<$MM_rsCount?$ref_last:$MM_rsCount;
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
?>
<html>
<head>
<title>modifica referencias normativas</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";

function salir() {
var acc = form1.accion.value;
var fal = parent.izquierdo.form1.fallo.value;
location.href="modifica_sumarios.php?SID=" + SID + "&accion=" + acc + "&index=<?php echo $ind;?>&nfallo=" + fal;
}
function borrar() {
var ok = confirm(".......... PRECAUCION ..........\n\nSe está por Borrar una Ref. Normativa\n\nContinúa con la operación?");
if (ok) {
		var tt = parseInt(form2.total.value);
		form2.total.value = tt - 1;
		form2.submit();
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
<body bgcolor="#FFFFFF" text="#000000">
<div id="Layer1" style="position:absolute; left:41px; top:50px; width:301px; height:450px; z-index:1; background-color: #CEBEBB; layer-background-color: #CEBEBB; border: 1px none #000000"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#660000">
    <tr> 
      <td><font color="#FFFFFF">Ref. Normativas - Sumario: 
        <?
echo $sumario;
?>
        </font></td>
    </tr>
  </table>
  <table width="95%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td height="20" align="center"> Visualizando: 
        <?php echo $ref_first?>
        de 
        <?php echo $ref_total?>
        <table border="0" width="50%" align="center">
          <tr> 
            <td width="23%" align="center"> 
              <?php if ($MM_offset != 0) { ?>
              <a href="<?php echo $MM_moveFirst?>"><img src="imagenes/First.gif" border=0></a> 
              <?php } // end $MM_offset != 0 ?>
            </td>
            <td width="31%" align="center"> 
              <?php if ($MM_offset != 0) { ?>
              <a href="<?php echo $MM_movePrev?>"><img src="imagenes/Previous.gif" border=0></a> 
              <?php } // end $MM_offset != 0 ?>
            </td>
            <td width="23%" align="center"> 
              <?php if (!$MM_atTotal) { ?>
              <a href="<?php echo $MM_moveNext?>"><img src="imagenes/Next.gif" border=0></a> 
              <?php } // end !$MM_atTotal ?>
            </td>
            <td width="23%" align="center"> 
              <?php if (!$MM_atTotal) { ?>
              <a href="<?php echo $MM_moveLast?>"><img src="imagenes/Last.gif" border=0></a> 
              <?php } // end !$MM_atTotal ?>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
  <table width="95%" border="0" cellspacing="0" cellpadding="0" align="center" height="293">
    <tr> 
      <td height="364">
<hr>
        <form method="POST" action="<?php echo $MM_editAction?>" name="form1">
          <table border=0 cellpadding=2 cellspacing=0 align="center" height="212">
            <tr valign="baseline"> 
              <td nowrap align="right">Norma:</td>
              <td> 
                <select name="norma">
                  <?php
  if ($normativa__totalRows > 0){
    $normativa__index=0;
    $normativa->MoveFirst();
    WHILE ($normativa__index < $normativa__totalRows){
?>
                  <OPTION VALUE="<?php echo $normativa->Fields("norma")?>"> 
                  <?php echo $normativa->Fields("tipo");?>
                  </OPTION>
                  <?php
      $normativa->MoveNext();
      $normativa__index++;
    }
    $normativa__index=0;  
    $normativa->MoveFirst();
  }
?>
                </select>
                <script>form1.norma.value = "<?php echo $ref->Fields('norma')?>"</script>
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right">Numero:</td>
              <td> 
                <input type="text" name="numero" value="<?php echo $ref->Fields("numero")?>" size="10" maxlength="6">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right">Artículo:</td>
              <td> 
                <input type="text" name="articulo" value="<?php echo $ref->Fields("articulo")?>" size="10" maxlength="4">
                <select name="tipo">
                  <option value="">.....</option>
                  <option value="Bis">Bis</option>
                  <option value="Ter">Ter</option>
                  <option value="Quater">Quater</option>
                </select>
                <script>
				form1.tipo.value = "<?php echo $ref->Fields('tipo')?>";
				</script>
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right">Inciso:</td>
              <td> 
                <input type="text" name="inciso" value="<?php echo $ref->Fields("inciso")?>" size="10">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right">Año:</td>
              <td> 
                <input type="text" name="ano" value="<?php echo $ref->Fields("ano")?>" size="4" maxlength="4">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right">Provincia:</td>
              <td> 
                <select name="provincia">
                  <option value="0" selected>----------</option>
                  <option value="C">Naci&oacute;n</option>
                  <option value="M">Mendoza</option>
                </select>
                <script>form1.provincia.value="<?php echo $ref->Fields('provincia')?>"</script>
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="center" colspan="2" height="40"> 
                <input type="submit" value="Guardar" name="submit" style="font-size:9px">
                <input type="reset" name="Reset" value="Restaurar" style="font-size:9px">
                <input type="button" name="Button" value="     Borrar" style="background-color:#DAC6BC;  font size=9px; background-image: url(../../imagenes/peligro_5.gif);background-repeat: no-repeat; background-position: left center" onclick="borrar()">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="center" colspan="2" height="22"> 
                <hr>
                <input type="hidden" name="MM_recordId" value="<?php echo $ref->Fields("id") ?>">
                <input type="hidden" name="accion" value="<?php echo $accion;?>" size="10">
                <input type="hidden" name="MM_update" value="true">
                <input type="button" name="Button" value="Salir" onclick="salir()">
                <input type="hidden" name="SID" value="<?php echo $SID;?>">
              </td>
            </tr>
          </table>
          </form>
        
      </td>
    </tr>
  </table>
  <form name="form2" method="POST" action="<?php echo $MM_editAction?>">
    <input type="hidden" name="MM_delete" value="true">
    <input type="hidden" name="MM_recordId" value="<?php echo $ref->Fields("id") ?>">
    <input type="hidden" name="fallo" value="<?php echo $fallo;?>">
    <input type="hidden" name="total" value="<?php echo $ref__totalRows;?>">
	<input type="hidden" name="accion" value="<?php echo $accion;?>" size="10">
    <input type="hidden" name="SID" value="<?php echo $SID;?>">
  </form>
  
</div>
</body>
</html>
<?php
  $ref->Close();
?><?php
  $normativa->Close();
?>
