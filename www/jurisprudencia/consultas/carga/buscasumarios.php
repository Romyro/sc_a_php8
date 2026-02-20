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
			echo "<center><b>Imposible Mostrar la Página Solicitada...</b></center>";
			exit;
			}
$coneccion = "juris_carga";
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
   $sum=$jurisprudencia->Execute("SELECT *  FROM sc_sumarios where thesauro='$voz'") or DIE($jurisprudencia->ErrorMsg());
   $sum_numRows=0;
   $sum__totalRows=$sum->RecordCount();
?><?php
   $Repeat1__numRows = -1;
   $Repeat1__index= 0;
   $ref_numRows = $ref_numRows + $Repeat1__numRows;
?><?php
  // *** Recordset Stats, Move To Record, and Go To Record: declare stats variables
  
  // set the record count
  $sum_total = $sum->RecordCount();
  
  // set the number of rows displayed on this page
  if ($sum_numRows < 0) {            // if repeat region set to all records
    $sum_numRows = $sum_total;
  } else if ($sum_numRows == 0) {    // if no repeat regions
    $sum_numRows = 1;
  }
  
  // set the first and last displayed record
  $sum_first = 1;
  $sum_last  = $sum_first + $sum_numRows - 1;
  
  // if we have the correct record count, check the other stats
  if ($sum_total != -1) {
    $sum_numRows = min($sum_numRows, $sum_total);
    $sum_first  = min($sum_first, $sum_total);
    $sum_last  = min($sum_last, $sum_total);
  }
  ?><?php
  // *** Recordset Stats: if we don't know the record count, manually count them
 
     // set the number of rows displayed on this page
    if ($sum_numRows < 0 || $sum_numRows > $sum_total) {
      $sum_numRows = $sum_total;
    }
  
    // set the first and last displayed record
   $sum_last  = min($sum_first + $sum_numRows - 1, $sum_total);
    $sum_first = min($sum_first, $sum_total);
?><?php $MM_paramName = ""; ?><?php
// *** Move To Record and Go To Record: declare variables

$MM_rs	  = &$sum;
$MM_rsCount   = $sum_total;
$MM_size      = $sum_numRows;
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
$sum_first = $MM_offset + 1;
$sum_last  = $MM_offset + $MM_size;
if ($MM_rsCount != -1) {
  $sum_first = $sum_first<$MM_rsCount?$sum_first:$MM_rsCount;
  $sum_last  = $sum_last<$MM_rsCount?$sum_last:$MM_rsCount;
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
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";

function modifica() {
var datos = form1.fal.value;
var id = form1.id.value;
var archivo = "<?php echo $PHP_SELF;?>";
var voz = "<?php echo $voz;?>";
var indice = "<?php echo $index;?>";
var setup = "statusbar=0,toolbar=0,scrollbar=0,width=780,height=570,top=0,left=0";
var nueva=window.open("modificaciones.php?SID=" + SID + "&index=" + indice + "&voz=" + voz + "&archivo=" + archivo + "&accion=buscar&nfallo=" + datos + "&id=" + id,"Modifica",setup);
}
function salir() {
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
</head>
<?php
$refe = $sum->Fields("sumario");
$ffal = $sum->Fields("fallo");
?><?php
   $ref=$jurisprudencia->Execute("SELECT *  FROM sc_referencias where sumario='$refe'") or DIE($jurisprudencia->ErrorMsg());
   $ref_numRows=0;
   $ref__totalRows=$ref->RecordCount();
?><?php
   $fal=$jurisprudencia->Execute("SELECT * FROM sc_fallos where fallo='$ffal'") or DIE($jurisprudencia->ErrorMsg());
   $fal_numRows=0;
   $fal__totalRows=$fal->RecordCount();
?>
<body bgcolor="#FFFFFF" text="#000000">
<div id="resultados" style="position:absolute; left:13px; top:9px; width:675px; height:480px; z-index:1; background-color: #D7D1C6; layer-background-color: #D7D1C6; border: 1px none #000000; overflow: visible"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#B7AC99" align="center">
    <tr> 
      <td> 
        <div align="center"><font face="Arial, Helvetica, sans-serif" size="2"><b>Registros 
          Encontrados</b> - <b>Visualizando:</b> <font color="#660000"> 
          <?php echo $sum_first?>
          de 
          <?php echo $sum_total?>
          </font> </font> </div>
      </td>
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
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr bgcolor="#CCCCCC"> 
      <td colspan="6" align="center">Datos del Sumario</td>
    </tr>
    <tr> 
      <td width="15%"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Sumario 
        N&ordm;</font></td>
      <td width="16%" align="center"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $sum->Fields("sumario")?>
        </font></td>
      <td width="14%" align="center"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Fallo 
        N&ordm;</font></td>
      <td width="12%" align="center"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $sum->Fields("fallo")?>
        </font></td>
      <td width="9%" align="center"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Fichero</font></td>
      <td width="34%" align="center"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php
		$fich = $sum->Fields("fichero");
		if ($fich) {echo $fich;}
			else {echo "*****";}
		?>
        </font></td>
    </tr>
    <tr> 
      <td width="15%"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Materia</font></td>
      <td colspan="5"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $sum->Fields("materia")?>
        </font></td>
    </tr>
    <tr> 
      <td width="15%"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Voces</font></td>
      <td colspan="5"> <font face="Arial, Helvetica, sans-serif" size="2"> <b> 
        <?php echo $sum->Fields("thesauro")?>
        </b> : 
        <?php echo strtolower($sum->Fields("voces"))?>
        </font></td>
    </tr>
    <tr> 
      <td width="15%" height="2"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Texto</font></td>
      <td colspan="5" height="2"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $sum->Fields("texto")?>
        </font></td>
    </tr>
  </table>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr align="center" bgcolor="#CCCCCC"> 
      <td colspan="6"><font face="Arial, Helvetica, sans-serif" size="2"><b>Referencias 
        Normativas </b></font></td>
    </tr>
    <tr align="center"> 
      <td><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Norma</font></td>
      <td><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">N&uacute;mero</font></td>
      <td><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Art&iacute;culo</font></td>
      <td><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Inciso</font></td>
      <td><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">A&ntilde;o</font></td>
      <td><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Provincia</font></td>
    </tr>
    <?php while (($Repeat1__numRows-- != 0) && (!$ref->EOF)) 
   { 
?>
    <tr align="center"> 
      <td> 
        <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $ref->Fields("norma")?>
        </font></td>
      <td> 
        <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php
		$num = $ref->Fields("numero"); 
		 if ($num) {echo $num;}
		 	else {echo "*****";}
		?>
        </font></td>
      <td> 
        <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php 
		$art= $ref->Fields("articulo");
		$bb = $ref->Fields("tipo");
		if ($art) {
					echo $art;
					echo $bb;
					}
			else {echo "*****";}
		?>
        </font></td>
      <td> 
        <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php
		$inc = $ref->Fields("inciso");
		if ($inc) {echo $inc;}
			else {echo "*****";}
		?>
        </font></td>
      <td> 
        <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php
		$aa = $ref->Fields("ano");
		if ($aa) {echo $aa;}
			else {echo "*****";}
		?>
        </font></td>
      <td> 
        <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $ref->Fields("provincia")?>
        </font></td>
    </tr>
    <?php
  $Repeat1__index++;
  $ref->MoveNext();
}
?>
  </table>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr bgcolor="#CCCCCC"> 
      <td align="center" colspan="3"><b><font face="Arial, Helvetica, sans-serif" size="2">Datos 
        de Fallo</font></b></td>
    </tr>
    <tr> 
      <td align="center" colspan="2"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000"><b>Fallo 
        N&ordm;</b></font> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $fal->Fields("fallo")?>
        </font></td>
      <td align="center" width="48%"><font face="Arial, Helvetica, sans-serif" size="2"><b><font color="#660000">Fecha</font></b></font> 
        <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $fal->Fields("fecha");?>
        </font></td>
    </tr>
    <tr> 
      <td colspan="3"><font face="Arial, Helvetica, sans-serif" size="2"><font color="#660000">Autos 
        N&ordm;</font> 
        <?php 
		echo $fal->Fields("expediente") ." " .ucwords(strtolower($fal->Fields("actor")));
		if ($fal->Fields("demandado")) {echo " c/ ";}
		echo ucwords(strtolower($fal->Fields("demandado")));
		if ($fal->Fields("objeto")) {echo " p/ ";}
        echo ucwords(strtolower($fal->Fields("objeto")));
		?>
        </font></td>
    </tr>
    <tr> 
      <td width="18%"><font color="#660000" face="Arial, Helvetica, sans-serif" size="2">Magistrados</font></td>
      <td colspan="2"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo ucwords(strtolower($fal->Fields("magistrados")))?>
        </font></td>
    </tr>
    <tr> 
      <td width="18%"><font color="#660000" face="Arial, Helvetica, sans-serif" size="2">Disidentes</font></td>
      <td colspan="2"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php 
		$dis = $fal->Fields("disidentes");
		if ($dis) {echo ucwords(strtolower($dis));}
			else {echo "*****";}
		?>
        </font></td>
    </tr>
    <tr> 
      <td width="18%"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Referencias</font></td>
      <td colspan="2"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php
		$reef = $fal->Fields("referencias");
		if ($reef) {echo $reef;}
			else {echo "*****";}
		?>
        </font></td>
    </tr>
    <tr> 
      <td width="18%"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Publicaciones</font></td>
      <td colspan="2"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php
		$pub = $fal->Fields("publicacion");
		if ($pub) {echo $pub;}
			else {echo "*****";}
		?>
        </font></td>
    </tr>
    <tr> 
      <td width="18%"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Sum. 
        Relacionados</font></td>
      <td colspan="2"> <font face="Arial, Helvetica, sans-serif"> <font size="2">
        <?php echo $fal->Fields("relacionados")?>
        </font></font> </td>
    </tr>
    <tr> 
      <td align="center" width="18%"><b><font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $fal->Fields("instancia")?>
        </font></b></td>
      <td align="center" width="34%"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Sala:</font><font face="Arial, Helvetica, sans-serif" size="2"><b> 
        </b> 
        <?php echo $fal->Fields("sala")?>
        </font></td>
      <td width="48%" align="center"> <font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Libro:</font> 
        <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $fal->Fields("libro")?>
        - 
        <?php echo $fal->Fields("fojas")?>
        </font></td>
    </tr>
  </table>
  <form name="form1" method="post" action="">
    <input type="hidden" name="fal" value="<?php echo $fal->Fields("fallo");?>">
    <input type="hidden" name="id" value="<?php echo $fal->Fields("id");?>">
    <input type="hidden" name="index" value="<?php echo $index;?>">
  </form>
</div>
<div id="Layer1" style="position:absolute; left:700px; top:171px; width:63px; height:76px; z-index:2"> 
  <table width="95%" border="0" cellspacing="0" cellpadding="0" height="92">
    <tr> 
      <td align="center" height="48"> 
        <input type="button" name="Button" value="Modificar" style="font-size:9px" onclick="modifica()">
      </td>
    </tr>
    <tr>
      <td align="center" height="48"> 
        <input type="button" name="Submit2" value="Salir" style="font-size:9px" onclick="salir()">
      </td>
    </tr>
  </table>
</div>
</body>
</html>
<?php
  $sum->Close();
?><?php
  $ref->Close();
?><?php
  $fal->Close();
?>
