<?php
if ($SID) {
			session_id($SID);
			session_start();
			if ($_SESSION['LSID'] != $SID) {$error = 1;}
			}
if (!$SID || $error == 1) {
			echo "<center><b>IMPOSIBLE ABRIR LA PÁGINA SOLICITA..........</center>";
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
    $MM_editTable  = "sc_sumarios";
    $MM_editColumn = "sumario";
    $MM_recordId = "" . $MM_recordId . "";
    $MM_editRedirectUrl = "";
    $MM_fieldsStr = "sumario|value|fichero|value|materia|value|thesauro|value|voces|value|texto|value|fallo|value";
    $MM_columnsStr = "sumario|none,none,NULL|fichero|',none,''|materia|',none,''|thesauro|',none,''|voces|',none,''|texto|',none,''|fallo|',none,''";
  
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
   $sumarios=$jurisprudencia->Execute("SELECT * FROM sc_sumarios where fallo='$nfallo' order by sumario") or DIE($jurisprudencia->ErrorMsg());
   $sumarios_numRows=0;
   $sumarios__totalRows=$sumarios->RecordCount();
?><?php
   $materia=$jurisprudencia->Execute("SELECT * FROM sc_materia") or DIE($jurisprudencia->ErrorMsg());
   $materia_numRows=0;
   $materia__totalRows=$materia->RecordCount();
?><?php
$sum = $sumarios->Fields("sumario");
?><?php
   $ref=$jurisprudencia->Execute("SELECT *  FROM sc_referencias  WHERE sumario='$sum'") or DIE($jurisprudencia->ErrorMsg());
   $ref_numRows=0;
   $ref__totalRows=$ref->RecordCount();
?><?php
  // *** Recordset Stats, Move To Record, and Go To Record: declare stats variables
  
  // set the record count
  $sumarios_total = $sumarios->RecordCount();
  
  // set the number of rows displayed on this page
  if ($sumarios_numRows < 0) {            // if repeat region set to all records
    $sumarios_numRows = $sumarios_total;
  } else if ($sumarios_numRows == 0) {    // if no repeat regions
    $sumarios_numRows = 1;
  }
  
  // set the first and last displayed record
  $sumarios_first = 1;
  $sumarios_last  = $sumarios_first + $sumarios_numRows - 1;
  
  // if we have the correct record count, check the other stats
  if ($sumarios_total != -1) {
    $sumarios_numRows = min($sumarios_numRows, $sumarios_total);
    $sumarios_first  = min($sumarios_first, $sumarios_total);
    $sumarios_last  = min($sumarios_last, $sumarios_total);
  }
  ?><?php
  // *** Recordset Stats: if we don't know the record count, manually count them
 
     // set the number of rows displayed on this page
    if ($sumarios_numRows < 0 || $sumarios_numRows > $sumarios_total) {
      $sumarios_numRows = $sumarios_total;
    }
  
    // set the first and last displayed record
   $sumarios_last  = min($sumarios_first + $sumarios_numRows - 1, $sumarios_total);
    $sumarios_first = min($sumarios_first, $sumarios_total);
?><?php $MM_paramName = ""; ?><?php
// *** Move To Record and Go To Record: declare variables

$MM_rs	  = &$sumarios;
$MM_rsCount   = $sumarios_total;
$MM_size      = $sumarios_numRows;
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
$sumarios_first = $MM_offset + 1;
$sumarios_last  = $MM_offset + $MM_size;
if ($MM_rsCount != -1) {
  $sumarios_first = $sumarios_first<$MM_rsCount?$sumarios_first:$MM_rsCount;
  $sumarios_last  = $sumarios_last<$MM_rsCount?$sumarios_last:$MM_rsCount;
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
<title>modifica sumarios</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";

function Tecla() {
if (event.keyCode==13) {event.returnValue=false;}
}

function crear() {
var acc = form1.accion.value;
var sum = form1.sumario.value;
var fal = form1.fallo.value;
location.href="crear_referencias.php?SID=" + SID + "&accion=" + acc + "&index=<?php echo $index;?>&sumario=" + sum + "&fallo=" + fal;
}
function referencias() {
var acc = form1.accion.value;
var fal = form1.fallo.value;
location.href="modifica_referencias.php?SID=" + SID + "&accion=" + acc + "&ind=<?php echo $index;?>&sumario=<?php echo $sumarios->Fields('sumario')?>&fallo=" + fal;
}
function salir() {
if (form1.accion.value == "buscar") {parent.opener.location.reload();}
if (!form1.accion.value) {
	var arch ="<?php echo $sumarios->Fields('fallo')?>";
	if (!arch) {arch = parent.izquierdo.form1.fallo.value;}
	parent.opener.parent.inferior.location.href="../php/carga.php?SID=" + SID + "&hacer=atras&fallo=" + arch;
	}
/**
else {
var archi = parent.izquierdo.form1.archivo.value;
var indi = parent.izquierdo.form1.index.value;
var voz = parent.izquierdo.form1.voz.value;
parent.opener.location.href=archi + "?voz=" + voz + "&index=" + indi;
}
**/

parent.window.close();
}


function borrar() {
var acc = form1.accion.value;
if ('<?php echo $sumarios_total?>' == '1') {
var ok = confirm("PRECAUCIÓN... INTENTO DE BORRAR SUMARIO Y FALLO\n\nBorrar Sumario\t:\t <?php echo $sumarios->Fields('sumario')?>\nBorrar Fallo\t:\t <?php echo $sumarios->Fields('fallo')?>\n\n\tConfirma la operación?");
	if (ok) {location.href="../php/borrar.php?SID=" + SID + "&sobre=fallo&fallo=<?php echo $sumarios->Fields('fallo')?>";}
	}
	
if ('<?php echo $sumarios_total?>' > '1') {
	var ok = confirm("PRECAUCIÓN... INTENTO DE BORRAR SUMARIO\n\nBorrar Sumario: <?php echo $sumarios->Fields('sumario')?>.\n\n\tConfirma la operación?");
	if (ok) {location.href="../php/borrar.php?SID=" + SID + "&accion=" + acc + "&sobre=sumario&fallo=<?php echo $sumarios->Fields('fallo')?>&sumario=<?php echo $sumarios->Fields('sumario')?>";}
	}
}
function buscar() {
var archivo = "selecciona_voces.php?SID=" + SID + "&origen=modifica&voces=" + form2.svoces.value;
var opcion = "toolbar=no,scrollbars=no,statusbar=no,top=10,left=10,width=650,heigth=300";
var ventana=window.open(archivo,"listados",opcion);
}
function muestra() {
thesaurus.style.visibility="visible";
Fsumarios.style.visibility = "hidden";
contenedor.style.visibility = "hidden";
form2.svoces.focus();
}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);

function MM_findObj(n, d) { //v4.0
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && document.getElementById) x=document.getElementById(n); return x;
}

function MM_showHideLayers() { //v3.0
  var i,p,v,obj,args=MM_showHideLayers.arguments;
  for (i=0; i<(args.length-2); i+=3) if ((obj=MM_findObj(args[i]))!=null) { v=args[i+2];
    if (obj.style) { obj=obj.style; v=(v=='show')?'visible':(v='hide')?'hidden':v; }
    obj.visibility=v; }
}
//-->
</script>
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="thesaurus" style="position:absolute; left:26px; top:108px; width:325px; height:154px; z-index:4; background-color: #CCCCCC; layer-background-color: #CCCCCC; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center" bgcolor="#000099"><b><font color="#FFFFFF">BUSCADOR DE 
        VOCES - THESAURUS</font></b></td>
    </tr>
  </table>
  <br>
  <table border="1" align="center" cellpadding="0" cellspacing="0" width="90%" height="80">
    <tr align="center" valign="middle"> 
      <td height="105"> 
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr> 
            <td align="center">Escriba la voz o parte de ella</td>
          </tr>
          <tr> 
            <td align="center"> 
              <form name="form2">
                <input type="text" name="svoces" onkeypress="Tecla()">
              </form>
            </td>
          </tr>
          <tr> 
            <td align="center"> 
              <input type="button" name="aceptar" value="Buscar" onClick="buscar()" >
              <input type="button" name="cancelar" value="Cancelar" onClick="MM_showHideLayers('thesaurus','','hide','contenedor','','show','Fsumarios','','show')">
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</div>
<div id="contenedor" style="position:absolute; left:14px; top:3px; width:374px; height:513px; z-index:2; background-color: #DBD7E8; layer-background-color: #DBD7E8; border: 1px none #000000"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#E9E9C0">
    <tr> 
      <td height="16" align="center"> 
        <div align="center"> <font face="Arial, Helvetica, sans-serif" size="2">Sumarios:<b> 
          <?php echo $sumarios_total?>
          </b> ==&gt; <b> 
          <?php echo $sumarios_first?>
          de 
          <?php echo $sumarios_total?>
          </b></font><b> </b> </div>
      </td>
    </tr>
  </table>
  <table width="90%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td align="center">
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
</div>
<div id="Fsumarios" style="position:absolute; left:25px; top:46px; width:352px; height:320px; z-index:3"> 
  <form method="post" action="<?php echo $MM_editAction?>" name="form1">
    <table border=0 cellpadding=2 cellspacing=0 align="center" width="336">
      <tr valign="baseline"> 
        <td nowrap align="right">Fallo:</td>
        <td> 
          <input type="text" name="fallo" value="<?php echo $sumarios->Fields("fallo")?>" size="10" onfocus="blur()"  style="background-color:#CCCCCC" maxlength="10" tabindex="1">
          Sumario: 
          <input type="text" name="sumario" value="<?php echo $sumarios->Fields("sumario")?>" size="10"  style="background-color:#CCCCCC" onFocus="blur()" maxlength="10" tabindex="2">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right">Fichero:</td>
        <td> 
          <input type="text" name="fichero" value="<?php echo $sumarios->Fields("fichero")?>" size="32" tabindex="3">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right">Materia:</td>
        <td> 
          <select name="materia">
            <?php
  if ($materia__totalRows > 0){
    $materia__index=0;
    $materia->MoveFirst();
    WHILE ($materia__index < $materia__totalRows){
?>
            <OPTION VALUE="<?php echo $materia->Fields("materia")?>"> 
            <?php echo $materia->Fields("materia");?>
            </OPTION>
            <?php
      $materia->MoveNext();
      $materia__index++;
    }
    $materia__index=0;  
    $materia->MoveFirst();
  }
?>
          </select>
          <?php
$datos = $sumarios->Fields("materia");
echo "<script>form1.materia.value = '$datos'</script>";
?>
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right">Thesauro:</td>
        <td> 
          <textarea name="thesauro" cols="32" tabindex="5" onClick="muestra()" rows="2"><?php echo $sumarios->Fields("thesauro")?></textarea>
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right" valign="middle">Voces:</td>
        <td> 
          <textarea name="voces" cols="32" tabindex="6"><?php echo $sumarios->Fields("voces")?></textarea>
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right" valign="middle" height="184">Texto:</td>
        <td height="184"> 
          <textarea name="texto" cols="32" rows="13" tabindex="7"><?php echo $sumarios->Fields("texto")?></textarea>
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right"><font size="2">R.Normativas:</font></td>
        <td nowrap> 
          <?
$sum = $sumarios->Fields("sumario");
$refe=$jurisprudencia->Execute("SELECT count(*) as tot  FROM sc_referencias  WHERE sumario='$sum' group by sumario") or DIE($jurisprudencia->ErrorMsg());
$tr=$refe->Fields("tot");
if ($tr > 0) {echo $tr;}
	else {echo "0";}
?>
          - 
          <?php
if ($tr > 0) {print("<input type=button name=Button value=Ver style='background-color:#9AAAAB; font-size:9px' onClick='referencias()'>");}
?>
          <input type="button" name="Button" value="Crear" style="font-size: 9px; background-color:#9AAAAB" onClick="crear()">
          <input type="hidden" name="SID" value="<?php echo $SID;?>">
        </td>
      </tr>
	  <?php if (!$menu) {?>
      <tr valign="baseline"> 
        <td nowrap align="center" colspan="2"> 
          <hr>
          <input type="hidden" name="MM_recordId" value="<?php echo $sumarios->Fields("sumario") ?>">
          <input type="hidden" name="accion" value="<?php echo $accion;?>" size="10">
          <input type="hidden" name="MM_update" value="true">
          <input type="submit" value="Guardar" name="submit" tabindex="8" style="font size=9px" class="Botton_chico">
          <input type="reset" name="Reset" value="Restaurar" style="font size=9px" class="Botton_chico">
          <input type="button" name="Button" value="     Borrar" style="background-color:#DAC6BC;  font size=9px; background-image: url(../../imagenes/peligro_5.gif);background-repeat: no-repeat; background-position: left center" onClick="borrar()" class="Botton_chico">
          <input type="button" name="Button2" value="  Salir  " onClick="salir()"style="font-size:9px" class="Botton_chico">
        </td>
      </tr>
	  <?php } ?>
    </table>
    </form>
  <p>&nbsp;</p>
</div>
<?php
/**
if ($estado == "referencias") {
		print("<script>
			referencias.style.visibility='visible';
			Fsumarios.style.visibility='hidden';
			contenedor.style.visibility='hidden';
			</script>");
			}
**/
?>
</body>
</html>
<?php
  $sumarios->Close();
?><?php
  $materia->Close();
?><?php
  $ref->Close();
?>
