<?php
$coneccion = "juris_consulta";
?><?php
/**
.................... VARIABLES DE ENTRADA ...................
$principal = trae el thesauro para localizar las voces;
$indice=	 Trae el último índice del thesauro solicitado;
**/
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
	$str = " WHERE thesauro = '$principal' ORDER BY voces";
?><?php
   $voc=$jurisprudencia->Execute("SELECT voces  FROM sc_sumarios $str") or DIE($jurisprudencia->ErrorMsg());
   $voc_numRows=0;
   $voc__totalRows=$voc->RecordCount();
?><?php
   $solothes=$jurisprudencia->Execute("SELECT thesauro,count(*) as tot   FROM sc_sumarios where thesauro like('$indice%') group by thesauro order by thesauro") or DIE($jurisprudencia->ErrorMsg());
   $solothes_numRows=0;
   $solothes__totalRows=$solothes->RecordCount();
?><?php
   $Repeat1__numRows = 10;
   $Repeat1__index= 0;
   $voc_numRows = $voc_numRows + $Repeat1__numRows;
?><?php
  // *** Recordset Stats, Move To Record, and Go To Record: declare stats variables
  
  // set the record count
  $voc_total = $voc->RecordCount();
  
  // set the number of rows displayed on this page
  if ($voc_numRows < 0) {            // if repeat region set to all records
    $voc_numRows = $voc_total;
  } else if ($voc_numRows == 0) {    // if no repeat regions
    $voc_numRows = 1;
  }
  
  // set the first and last displayed record
  $voc_first = 1;
  $voc_last  = $voc_first + $voc_numRows - 1;
  
  // if we have the correct record count, check the other stats
  if ($voc_total != -1) {
    $voc_numRows = min($voc_numRows, $voc_total);
    $voc_first  = min($voc_first, $voc_total);
    $voc_last  = min($voc_last, $voc_total);
  }
  ?><?php
  // *** Recordset Stats: if we don't know the record count, manually count them
 
     // set the number of rows displayed on this page
    if ($voc_numRows < 0 || $voc_numRows > $voc_total) {
      $voc_numRows = $voc_total;
    }
  
    // set the first and last displayed record
   $voc_last  = min($voc_first + $voc_numRows - 1, $voc_total);
    $voc_first = min($voc_first, $voc_total);
?><?php $MM_paramName = ""; ?><?php
// *** Move To Record and Go To Record: declare variables

$MM_rs	  = &$voc;
$MM_rsCount   = $voc_total;
$MM_size      = $voc_numRows;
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
$voc_first = $MM_offset + 1;
$voc_last  = $MM_offset + $MM_size;
if ($MM_rsCount != -1) {
  $voc_first = $voc_first<$MM_rsCount?$voc_first:$MM_rsCount;
  $voc_last  = $voc_last<$MM_rsCount?$voc_last:$MM_rsCount;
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
<!--
var ind = "<?php echo $indice;?>"
function buscar() {
location.href="voces.php?principal=" + form1.principal.value + "&indice=" + ind;
}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->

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
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="contenedor" style="position:absolute; left:11px; top:50px; width:609px; height:500px; z-index:1; background-color: #EDF0E8; layer-background-color: #EDF0E8; border: 1px none #000000"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center"> <b> 
        <?
echo "<b>" .strtoupper($principal) ."</b>"?>
        - Total Sub-voces: 
        <?
echo $voc__totalRows;
?>
        </b></td>
    </tr>
    <tr> 
      <td align="center"> Visualizando: 
        <?php echo $voc_first?>
        al
<?php echo $voc_last?>
        De un total de:
<?php echo $voc_total?>
        &nbsp; 
        <table border="0" width="50%" align="center">
          <tr> 
            <td width="23%" align="center"> 
              <?php if ($MM_offset != 0) { ?>
              <a href="<?php echo $MM_moveFirst?>"><img src="First.gif" border=0></a> 
              <?php } // end $MM_offset != 0 ?>
            </td>
            <td width="31%" align="center"> 
              <?php if ($MM_offset != 0) { ?>
              <a href="<?php echo $MM_movePrev?>"><img src="Previous.gif" border=0></a> 
              <?php } // end $MM_offset != 0 ?>
            </td>
            <td width="23%" align="center"> 
              <?php if (!$MM_atTotal) { ?>
              <a href="<?php echo $MM_moveNext?>"><img src="Next.gif" border=0></a> 
              <?php } // end !$MM_atTotal ?>
            </td>
            <td width="23%" align="center"> 
              <?php if (!$MM_atTotal) { ?>
              <a href="<?php echo $MM_moveLast?>"><img src="Last.gif" border=0></a> 
              <?php } // end !$MM_atTotal ?>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
  <br>
</div>
<div id="indice" style="position:absolute; left:39px; top:6px; width:674px; height:31px; z-index:2; visibility: visible"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center"><b>Indice - Suprema Corte de Justicia</b></td>
    </tr>
    <tr> 
      <td align="center"><a href="voces.php?indice=a">A</a> - <a href="voces.php?indice=b">B</a> 
        - <a href="voces.php?indice=c">C</a> - <a href="voces.php?indice=d">D</a> 
        - <a href="voces.php?indice=e">E</a> - <a href="voces.php?indice=f">F</a> 
        - <a href="voces.php?indice=g">G</a> - <a href="voces.php?indice=h">H</a> 
        - <a href="voces.php?indice=i">I</a> - <a href="voces.php?indice=j">J</a> 
        - <a href="voces.php?indice=k">K</a>- <a href="voces.php?indice=l">L</a> 
        - <a href="voces.php?indice=m">M</a> - <a href="voces.php?indice=n">N</a> 
        - <a href="voces.php?indice=o">O</a> - <a href="voces.php?indice=p">P</a> 
        - <a href="voces.php?indice=q">Q</a> - <a href="voces.php?indice=r">R</a> 
        - <a href="voces.php?indice=s">S</a> - <a href="voces.php?indice=t">T</a> 
        - <a href="voces.php?indice=u">U</a> - <a href="voces.php?indice=v">V</a> 
        - <a href="voces.php?indice=w">W</a> - <a href="voces.php?indice=x">X</a> 
        - <a href="voces.php?indice=y">Y</a> - <a href="voces.php?indice=z">Z</a></td>
    </tr>
  </table>
</div>
<div id="muestravoz" style="position:absolute; left:19px; top:117px; width:596px; height:398px; z-index:3; overflow: auto"> 
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td colspan="2" height="13" align="center"><b></b><b><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>Sub-Voces</b></font></b></td>
      <td width="9%" height="13" align="center"><b><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Seleccionar</font></b></td>
    </tr>
    <?php while (($Repeat1__numRows-- != 0) && (!$voc->EOF)) 
   { 
?>
    <tr> 
      <td colspan="2" height="13"> 
        <?php echo strtolower($voc->Fields("voces"));?>
      </td>
      <td width="9%" height="13" align="center">&nbsp;</td>
    </tr>
    <?php
  $Repeat1__index++;
  $voc->MoveNext();
}
?>
    <tr> 
      <td width="36%" height="13" align="center">&nbsp;</td>
      <td width="55%" height="13" align="center">&nbsp;</td>
      <td width="9%" height="13" align="center">&nbsp;</td>
    </tr>
  </table>
</div>
<div id="thesauro" style="position:absolute; left:55px; top:68px; width:568px; height:420px; z-index:4; background-color: #DCD2CD; layer-background-color: #DCD2CD; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#000099">
    <tr> 
      <td height="2"><font color="#FFFFFF">Voces Principales - Thesauro - </font><font color="#FFFFFF">Indice 
        Solicitado: 
        <?
echo $indice;
?>
        </font> </td>
      <td height="2"> 
        <input type="button" name="Button" value="x" onClick="MM_showHideLayers('thesauro','','hide')">
      </td>
    </tr>
  </table>
  <br>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td height="229"> 
        <p align="center">Seleccione una Voz para ver las Sub-voces asociadas</p>
        <p align="center">&nbsp; </p>
        <form name="form1" method="post" action="">
          <div align="center"> 
            <select name="principal" size="20" onClick="buscar()">
              <?php
  if ($solothes__totalRows > 0){
    $solothes__index=0;
    $solothes->MoveFirst();
    WHILE ($solothes__index < $solothes__totalRows){
?>
              <option value="<?php echo $solothes->Fields("thesauro")?>"> 
              <?php echo strtolower($solothes->Fields("thesauro")) ." (" .$solothes->Fields("tot") .")";?>
              </option>
              <?php
      $solothes->MoveNext();
      $solothes__index++;
    }
    $solothes__index=0;  
    $solothes->MoveFirst();
  }
?>
            </select>
          </div>
        </form>
      </td>
    </tr>
  </table>
</div>
<div id="menu" style="position:absolute; left:643px; top:88px; width:107px; height:231px; z-index:5; visibility: visible"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" height="94">
    <tr> 
      <td align="center"> 
        <input type="button" name="Button" value="Cerrar" onclick="javascript:window.close()" style="font-size:9px">
      </td>
    </tr>
    <tr> 
      <td align="center"> 
        <input type="button" name="Button2" value="Thesauro" onClick="MM_showHideLayers('thesauro','','show')" style="font-size:9px">
      </td>
    </tr>
    <tr> 
      <td align="center">&nbsp;</td>
    </tr>
  </table>
</div>
<?php
if (!$principal) {
	print("<script>
			thesauro.style.visibility='visible';
			muestravoz.style.visibility='hidden';
			contenedor.styel.visibility='hidden';			
			</script>");
			}
else {
	print("<script>
			thesauro.style.visibility='hidden';
			muestravoz.style.visibility='visible';
			contenedor.style.visibility='visible';			
			</script>");
			}

?>
</body>
</html>
<?php
  $voc->Close();
?><?php
  $solothes->Close();
?>

