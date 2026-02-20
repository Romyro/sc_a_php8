<?php
$coneccion = "juris_consulta";
if ($basec == 1 ) {$basec = "corte";}
if ($basec == 2 ) {$basec = "camaras";}
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
  require("/dat/php/biblioteca.php");
?><?php
if ($accion == 'buscar') {
// ...........Buscar por OTRAS REFERENCIAS A FALLOS .......

if ($cn==4) {
	if ($basec=='corte')   {$bbfal="sc_fallos";}
	if ($basec=='camaras') {$bbfal="cc_fallos";}
	$ref = " WHERE libro = '$lib' AND fojas = '$foj' ";

$ORef=$jurisprudencia->Execute("SELECT * FROM $bbfal $ref") or DIE($jurisprudencia->ErrorMsg());
$ORef_numRows=0;
$ORef__totalRows=$ORef->RecordCount();
if ($ORef__totalRows == 0) {
	echo "<script>";
	echo "alert('Su consulta por LIBRO: " .$lib ." Fojas: " .$fo ." ha arrojado un total de: 0 Registros encontrados');";
	echo "window.close();";
	echo "</script>";
	exit;	
	}

if ($ORef__totalRows > 0) {
			$relacionados = $ORef->Fields("relacionados");
			$nor = explode("-",$relacionados);
	}
	
} // fin búsqueda por Otras Referencias (libro y fojas)


if ($cn=='3') {

	if ($basec=='corte')   {$bbfal="sc_referencias";}
	if ($basec=='camaras') {$bbfal="cc_referencias";}

	if ($norma !='0') {$ref=" norma='$norma' ";}

	if ($nnumero) {
				if ($ref) {$ref .=" AND ";}
				$ref .=" numero='$nnumero' ";
				}

	if ($nano) {
				if ($ref) {$ref .=" AND ";}
				$ref .=" ano='$nano' ";
				}
	if ($narticulo) {
				if ($ref) {$ref .=" AND ";}
				$ref .=" articulo='$narticulo' ";
				}
	if ($ninciso) {
				if ($ref) {$ref .=" AND ";}
				$ref .=" inciso LIKE('%$ninciso%') ";
				}
	if ($ref) {$ref =" WHERE " .$ref ." order by id ";}
// echo "Base: $bbfal<br>Búsqueda:$ref";exit;
$Ref_Norm=$jurisprudencia->Execute("SELECT * FROM $bbfal $ref") or DIE($jurisprudencia->ErrorMsg());
$Ref_Norm_numRows=0;
$Ref_Norm__totalRows=$Ref_Norm->RecordCount();
if ($Ref_Norm__totalRows == 0) {
	echo "<script>";
	echo "alert('Su consulta: " .$voces ." ha arrojado un total de: 0 Registros encontrados');";
	echo "location.href='consultas.php?basec=$basec';";
	echo "</script>";
	exit;	
	}

if ($Ref_Norm__totalRows > 0) {
   $Repeat2__numRows = -1;
   $Repeat2__index= 0;
   $Ref_Norm_numRows = $Ref_Norm_numRows + $Repeat2__numRows;
   
//	while (($Repeat2__numRows-- != 0) && (!$Ref_Norm->EOF)) {
	for ($i=0;$i<$Ref_Norm__totalRows;$i++) {
			$nor[$i] = $Ref_Norm->Fields("sumario");
			$Repeat2__index++;
			$Ref_Norm->MoveNext();
			}
	} // hay resultados >0

} // fin búsqueda por referencias normativas



// ***************************

if ($basec == 'corte') {
$bbfal="sc_fallos";
$bbsum = "sc_sumarios";
	$lin  = "sc_sumarios.sumario, sc_sumarios.fichero, sc_sumarios.materia, sc_sumarios.thesauro,";
	$lin .= " sc_sumarios.voces, sc_sumarios.texto, sc_sumarios.fallo, sc_fallos.id,";
	$lin .= " sc_fallos.fallo AS fallo_2, sc_fallos.relacionados, sc_fallos.fecha,";
	$lin .= "sc_fallos.expediente, sc_fallos.actor, sc_fallos.demandado, sc_fallos.objeto,";
	$lin .= "sc_fallos.magistrados, sc_fallos.disidentes, sc_fallos.referencias,";
	$lin .= " sc_fallos.publicacion,sc_fallos.instancia, sc_fallos.sala,";
	$lin .= " sc_fallos.circunscripcion, sc_fallos.tipo, sc_fallos.libro, sc_fallos.fojas  ";
	if ($cc==2) {
		$lin .= "FROM sc_fallos sc_fallos INNER JOIN sc_sumarios sc_sumarios ";
		$lin .= " ON (sc_sumarios.fallo = sc_fallos.fallo) ";
		}
	if ($cv==1 || $cn==3 || $cn==4) {
		$lin .= "FROM sc_sumarios sc_sumarios INNER JOIN sc_fallos sc_fallos ";
		$lin .= " ON (sc_fallos.fallo = sc_sumarios.fallo)";
		}
} // FIN Selección Base CORTE

if ($basec == 'camaras') {
$bbsum = "cc_sumarios";
$bbfal="cc_fallos";
	$lin  = "cc_sumarios.sumario, cc_sumarios.fichero, cc_sumarios.materia, cc_sumarios.thesauro,";
	$lin .= " cc_sumarios.voces, cc_sumarios.texto, cc_sumarios.fallo, cc_fallos.id,";
	$lin .= " cc_fallos.fallo AS fallo_2, cc_fallos.relacionados, cc_fallos.fecha,";
	$lin .= " cc_fallos.expediente, cc_fallos.actor, cc_fallos.demandado, cc_fallos.objeto,";
	$lin .= " cc_fallos.magistrados, cc_fallos.disidentes, cc_fallos.referencias,";
	$lin .= " cc_fallos.publicacion,cc_fallos.instancia,";
	$lin .= " cc_fallos.circunscripcion, cc_fallos.tipo, cc_fallos.libro, cc_fallos.fojas  ";
	if ($cc==2) {
		$lin .= "FROM cc_fallos cc_fallos INNER JOIN cc_sumarios cc_sumarios";
		$lin .= " ON (cc_sumarios.fallo = cc_fallos.fallo)";
		}
	if ($cv==1 || $cn==3 || $cn==4) {
		$lin .= "FROM cc_sumarios cc_sumarios INNER JOIN cc_fallos cc_fallos ";
		$lin .= " ON (cc_fallos.fallo = cc_sumarios.fallo)";
		}
} // FIN Selección Base CAMARAS	

// ............................... ANALIZA QUE BUSCAR ..................
// ...........Buscar por voces .......
	if ($cv==1) {
	$cc=0;
	$expediente='';
	$actor='';
	$demandado='';
		$busca = explode(" ",$voces);
		for ($i=0;$i<count($busca);$i++) {
			if ($i>0) {$search_1 .=" AND ";} 
			$search_1 .= " (" .$bbsum .".voces LIKE('%$busca[$i]%') or " .$bbsum .".thesauro LIKE('%$busca[$i]%')) ";
		} // fin del for
		$search = " WHERE " .$search_1 ." ";
	} // fin de voces
	
// ...........Buscar por carátula .......
	if ($cc==2) {
	$cv=0;
	$voces='';
		if ($actor) {
				$busca = explode(" ",$actor);
				for ($i=0;$i<count($busca);$i++) {
					if ($i>0) {$search_1 .=" AND ";} 
					$search_1 .= " " .$bbfal .".actor LIKE('%$busca[$i]%') ";
					} // fin del for
		} // fin actor
		if ($demandado) {
				$busca = explode(" ",$demandado);
				for ($i=0;$i<count($busca);$i++) {
					if ($i>0) {$search_2 .=" AND ";} 
					$search_2 .= " " .$bbfal .".demandado LIKE('%$busca[$i]%') ";
					} // fin del for
		} // fin demandado

		if ($expediente) {$search .= " " .$bbfal .".expediente = '$expediente' ";}
		if ($actor) {
				if ($search) {$search .=" AND ";}
					$search .= $search_1;
					}
		if ($demandado) {
				if ($search) {$search .=" AND ";}
					$search .= $search_2;
					}
		$search = " WHERE " .$search;

	} // fin búsqueda por carátula

// ....... BUSCAR POR NUMERO DE SUMARIO .................	

if ($cn==3 || $cn==4) {
	for ($i=0;$i<count($nor);$i++) {
		if ($i > 0) {$search .=" OR ";}
		$search .= $bbsum .".sumario='$nor[$i]' ";
		} // fin del for
if ($search) {$search =" WHERE " .$search;}
} 
// ... fin búsqueda por numero de sumario

// ..... Agrega fecha de búsqueda
if ($fecha != '0') {
	if ($fecha != 'otra') {
				$search_3  = " AND year(";
				$search_3 .= $bbfal .".fecha)";
				$search_3 .=" > '" .$fecha ."'";
				$search .= $search_3;
				}
	else {
			$search_3  = " AND year($bbfal" .".fecha) = '" .$ano ."'";
			$search .= $search_3;
			}

}
// fin fecha de búsqueda	

$orden  = " ORDER BY ";
$orden .= $bbsum .".sumario";
//echo $lin .$search .$orden;exit;
}
?><?php
   $corte_voces=$jurisprudencia->Execute("SELECT $lin  $search  $orden") or DIE($jurisprudencia->ErrorMsg());
   $corte_voces_numRows=0;
   $corte_voces__totalRows=$corte_voces->RecordCount();
?><?php
   $Repeat2__numRows = 10;
   $Repeat2__index= 0;
   $corte_voces_numRows = $corte_voces_numRows + $Repeat2__numRows;
?><?php
if ($corte_voces__totalRows == 0) {
echo "<script>";
echo "alert('Su consulta: " .$voces ." ha arrojado un total de: 0 Registros encontrados');";
echo "location.href='consultas.php?basec=$basec';";
echo "</script>";
exit;
}
?><?php
  // *** Recordset Stats, Move To Record, and Go To Record: declare stats variables
  
  // set the record count
  $corte_voces_total = $corte_voces->RecordCount();
  
  // set the number of rows displayed on this page
  if ($corte_voces_numRows < 0) {            // if repeat region set to all records
    $corte_voces_numRows = $corte_voces_total;
  } else if ($corte_voces_numRows == 0) {    // if no repeat regions
    $corte_voces_numRows = 1;
  }
  
  // set the first and last displayed record
  $corte_voces_first = 1;
  $corte_voces_last  = $corte_voces_first + $corte_voces_numRows - 1;
  
  // if we have the correct record count, check the other stats
  if ($corte_voces_total != -1) {
    $corte_voces_numRows = min($corte_voces_numRows, $corte_voces_total);
    $corte_voces_first  = min($corte_voces_first, $corte_voces_total);
    $corte_voces_last  = min($corte_voces_last, $corte_voces_total);
  }
  ?><?php
  // *** Recordset Stats: if we don't know the record count, manually count them
 
     // set the number of rows displayed on this page
    if ($corte_voces_numRows < 0 || $corte_voces_numRows > $corte_voces_total) {
      $corte_voces_numRows = $corte_voces_total;
    }
  
    // set the first and last displayed record
   $corte_voces_last  = min($corte_voces_first + $corte_voces_numRows - 1, $corte_voces_total);
    $corte_voces_first = min($corte_voces_first, $corte_voces_total);
?><?php $MM_paramName = ""; ?><?php
// *** Move To Record and Go To Record: declare variables

$MM_rs	  = &$corte_voces;
$MM_rsCount   = $corte_voces_total;
$MM_size      = $corte_voces_numRows;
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
$corte_voces_first = $MM_offset + 1;
$corte_voces_last  = $MM_offset + $MM_size;
if ($MM_rsCount != -1) {
  $corte_voces_first = $corte_voces_first<$MM_rsCount?$corte_voces_first:$MM_rsCount;
  $corte_voces_last  = $corte_voces_last<$MM_rsCount?$corte_voces_last:$MM_rsCount;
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
<title>Resultados Jurisprudencia</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
function marcaregistro() {
location.href = "marcar.php?basec=<?php echo $basec;?>&sumario=<?php echo $corte_voces->Fields('sumario')?>&nombre=<?php echo $nombre;?>&clave=<?php echo $clave;?>";
}
function salir() {
var ori ="<?php echo $origen;?>";
	if (ori == "ORef") {
						window.close();
						return;
						}
var ba  ="<?php echo $basec;?>";
var cv  ="<?php echo $cv;?>";
var cc  ="<?php echo $cc;?>";
var cla ="<?php echo $clave;?>";
var nom ="<?php echo $nombre;?>";
var voces ="<?php echo $voces;?>";
var expediente ="<?php echo $expediente;?>";
var actor="<?php echo $actor;?>";
var demandado="<?php echo $demandado;?>";
var ano = "<?php echo $ano;?>";
var fec = "<?php echo $fecha;?>";

location.href="consultas.php?basec=" + ba + "&clave=" + cla + "&nombre=" + nom + "&voces=" + voces + "&actor=" + actor + "&demandado=" + demandado + "&expediente=" + expediente + "&ano=" + ano + "&fecha=" + fec;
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
.ventana_1 {  font-family: Arial, Helvetica, sans-serif; font-size: 10px; font-style: normal; background-color: #E2DCD8; border-style: outset; border-top-width: thin; border-right-width: thin; border-bottom-width: thin; border-left-width: thin}
-->
</style>
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="pais" style="position:absolute; left:5px; top:73px; width:171px; height:22px; z-index:5"> 
  <h3 align="center"><img src="../../../../imagenes/bandera.gif" width="150" height="26"></h3>
</div>
<div id="titulos" style="position:absolute; left:239px; top:19px; width:470px; height:37px; z-index:9"> 
  <p align="center">
  <?php
  if ($origen == "ORef") {?>
  <font face="Verdana, Arial, Helvetica, sans-serif"><font size="2">
  <b><u>INGRESO POR OTRAS REFERENCIAS:</u> Libro <?php echo $lib ."-" .$foj;?></b>
  </font></font><br>
  <?php } ?><?php
  if ($origen != "ORef") {?>
  <font face="Verdana, Arial, Helvetica, sans-serif"><font size="4">
  	<b>Resultados de su Consulta:</b>
	</font><br></font> 
	<?php } ?><?php
if ($basec=='corte') {echo "<b>Base: SUPREMA CORTE DE JUSTICIA</b>";}
if ($basec=='camaras') {echo "<b>Base: CAMARAS</b>";}

?>
  </p>
</div>
<div id="logo" style="position:absolute; left:-9px; top:4px; width:186px; height:70px; z-index:7"><img src="../../../../imagenes/escu_mediano.gif" width="200" height="68"></div>
<div id="titulo2" style="position:absolute; left:30px; top:60px; width:127px; height:15px; z-index:8"> 
  <div align="center"><font face="Verdana, Arial, Helvetica, sans-serif"><b><font size="2">Poder 
    Judicial</font></b></font></div>
</div>
<div id="principal" style="position:absolute; left:20px; top:110px; width:95%; height:364px; z-index:10"> 
  <table width="60%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td align="center">Visualizando: 
        <?php echo $corte_voces_first?>
        al 
        <?php echo $corte_voces_last?>
        de un total de: 
        <?php echo $corte_voces_total?>
      </td>
    </tr>
  </table>
  <table border="0" width="50%" align="center">
    <tr> 
      <td width="23%" align="center"> 
        <?php if ($MM_offset != 0) { ?>
        <a href="<?php echo $MM_moveFirst?>"><img src="../imagenes/First.gif" border=0 width="18" height="13"></a> 
        <?php } // end $MM_offset != 0 ?>
      </td>
      <td width="31%" align="center"> 
        <?php if ($MM_offset != 0) { ?>
        <a href="<?php echo $MM_movePrev?>"><img src="../imagenes/Previous.gif" border=0 width="14" height="13"></a> 
        <?php } // end $MM_offset != 0 ?>
      </td>
      <td width="23%" align="center"> 
        <?php if (!$MM_atTotal) { ?>
        <a href="<?php echo $MM_moveNext?>"><img src="../imagenes/Next.gif" border=0 width="14" height="13"></a> 
        <?php } // end !$MM_atTotal ?>
      </td>
      <td width="23%" align="center"> 
        <?php if (!$MM_atTotal) { ?>
        <a href="<?php echo $MM_moveLast?>"><img src="../imagenes/Last.gif" border=0 width="18" height="13"></a> 
        <?php } // end !$MM_atTotal ?>
      </td>
    </tr>
  </table>
  <table width="100%" border="0" cellspacing="0" cellpadding="0" height="50">
    <?php while (($Repeat2__numRows-- != 0) && (!$corte_voces->EOF)) 
   { 
?>
    <tr> 
      <td colspan="7" height="40" valign="middle"><font size="2" color="#660000"><b>Sumario 
        N&ordm;</b></font> <font size="2"> 
        <?php echo $corte_voces->Fields("sumario")?>
        &nbsp;&nbsp;&nbsp;&nbsp; </font> 
        <?php if ($corte_voces->Fields("fichero")) { ?>
        <font size="2" color="#660000"><b>Fichero Manual:</b></font> <font size="2"> 
        <?php echo $corte_voces->Fields("fichero")?>
        &nbsp;&nbsp;&nbsp;&nbsp;<b> </b></font> 
        <?php } ?>
        <b><font size="2" color="#660000">Materia:</font></b> <font size="2"> 
        <?php echo $corte_voces->Fields("materia")?>
        </font></td>
    </tr>
    <tr> 
      <td width="13%" height="40" valign="middle"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000"><b>Voces:</b></font></td>
      <td height="40" colspan="6"> 
        <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php echo "<p align=justify>" .$corte_voces->Fields("thesauro")?>
        - 
        <?php echo $corte_voces->Fields("voces") ."</p>"?>
        </font></td>
    </tr>
    <?php
$sum = $corte_voces->Fields("sumario");
$Fid = $corte_voces->Fields("id");
?><?php
   $Ref_corte=$jurisprudencia->Execute("SELECT * FROM sc_referencias  WHERE sumario='$sum'") or DIE($jurisprudencia->ErrorMsg());
   $Ref_corte_numRows=0;
   $Ref_corte__totalRows=$Ref_corte->RecordCount();
?><?php
   $ORef=$jurisprudencia->Execute("SELECT *  FROM sc_r_fallos") or DIE($jurisprudencia->ErrorMsg());
   $ORef_numRows=0;
   $ORef__totalRows=$ORef->RecordCount();
?><?php // ojo Abre Otras Referencias las procesa como href
$link   = abrir("juris_consulta");
$result = mysql_query("SELECT *  FROM sc_r_fallos WHERE id_fallo='$Fid' ",$link);
$tot  = mysql_num_rows($result);
//echo "Total: " .$tot; exit;
	while ($hay = mysql_fetch_array($result)) {
		$li = $hay["libro"];
		$fo = $hay["fojas"];
		$ob = $hay["observaciones"];
		if ($referen) {$referen .="  ";}
			$linea .= $li ."-" .$fo;
			if ($ob) {$linea .= "(" .$ob .")";}
			$linea = "<a href='resultados.php?origen=ORef&basec=$basec&accion=buscar&cn=4&lib=$li&foj=$fo' target='_blank'>" .$linea ."</a>";
		$referen .= $linea;
		$linea = "";
		} // fin del while

?><?php
   $Repeat1__numRows = -1;
   $Repeat1__index= 0;
   $Ref_corte_numRows = $Ref_corte_numRows + $Repeat1__numRows;
?><?php if ($Ref_corte__totalRows > 0) { ?>
    <tr> 
      <td width="13%" align="right" bgcolor="#DBD3CE" valign="middle"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000">Referencias</font></td>
      <td width="8%" align="center" bgcolor="#DBD3CE"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000">Norma</font></td>
      <td width="10%" align="center" bgcolor="#DBD3CE"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000">N&uacute;mero</font></td>
      <td width="9%" align="center" bgcolor="#DBD3CE"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000">A&ntilde;o</font></td>
      <td width="13%" align="center" bgcolor="#DBD3CE"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000">Art&iacute;culo</font></td>
      <td width="13%" align="center" bgcolor="#DBD3CE"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000">Inciso</font></td>
      <td width="34%" align="center" bgcolor="#DBD3CE"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000">Provincia</font></td>
    </tr>
    <?php } ?><?php while (($Repeat1__numRows-- != 0) && (!$Ref_corte->EOF)) 
   { 
?>
    <tr> 
      <td width="13%" align="right" valign="middle"> 
        <font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000"> 
        Normativa:</font></td>
      <td width="8%" align="center"> 
        <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php 
			if ($Ref_corte->Fields("norma")) {echo $Ref_corte->Fields("norma");}
				else {echo "***";}
				?>
        </font></td>
      <td width="10%" align="center"> 
        <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php 
			if ($Ref_corte->Fields("numero")) {echo $Ref_corte->Fields("numero");}
				else {echo "***";}
			?>
        </font></td>
      <td width="9%" align="center"> 
        <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php
			if ($Ref_corte->Fields("ano")) {echo $Ref_corte->Fields("ano");}
				else {echo "***";}
			?>
        </font></td>
      <td width="13%" align="center"> 
        <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php
			if ($Ref_corte->Fields("articulo")) {echo $Ref_corte->Fields("articulo");}
				else {echo "***";}
			?>
        </font></td>
      <td width="13%" align="center"> 
        <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php
			if ($Ref_corte->Fields("inciso")) {echo $Ref_corte->Fields("inciso");}
				else {echo "***";}
			?>
        </font></td>
      <td width="34%" align="center"> 
        <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php
			if ($Ref_corte->Fields("provincia")) {echo $Ref_corte->Fields("provincia");}
				else {echo "***";}
			?>
        </font></td>
    </tr>
    <?php
  $Repeat1__index++;
  $Ref_corte->MoveNext();
}
?>
    <tr> 
      <td colspan="7" valign="middle"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000"><b>Texto:</b></font></td>
    </tr>
    <tr> 
      <td colspan="7" valign="middle"> <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php echo "<p align=justify>" .$corte_voces->Fields("texto") ."</p>"?>
        </font></td>
    </tr>
    <tr> 
      <td colspan="7" valign="middle">&nbsp; </td>
    </tr>
    <tr> 
      <td colspan="7" valign="middle"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000"><b>Fallo 
        N&ordm;:</b></font> <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $corte_voces->Fields("fallo_2")?>
        </font><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000">&nbsp;&nbsp; 
        <?php
		if ($corte_voces->Fields("sala")) { 
		?>
        <b>Sala:</b> 
        <?php echo $corte_voces->Fields("sala")?>
        &nbsp;&nbsp; 
        <?php } ?>
        <b>Fecha:</b> 
        <?php 
	  list($ano,$mes,$dia) = split("-",$corte_voces->Fields("fecha"));
	  echo $dia ."-" .$mes ."-" .$ano;
	  ?>
        &nbsp;&nbsp; <b>Tribunal:</b> 
        <?php 
		$trib = $corte_voces->Fields("instancia");
		$org=$jurisprudencia->Execute("SELECT nombre FROM juris_origen WHERE tribunal='$trib'") or DIE($jurisprudencia->ErrorMsg());
		if ($trib =='SC') {echo "Suprema Corte de Justicia";}
		else {
		echo $org->Fields("nombre") ."&nbsp;&nbsp;" .$corte_voces->Fields("circunscripcion") ."Circ.";
		}
		?>
        &nbsp;&nbsp; </font><font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        </font></td>
    </tr>
    <tr> 
      <td colspan="7" valign="middle"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000"><b>Fallo 
        Ubicado en: &nbsp;&nbsp;Libro</b> 
        <?php echo $corte_voces->Fields("libro")?>
        &nbsp;&nbsp; <b>Fojas:</b> 
        <?php echo $corte_voces->Fields("fojas")?>
        </font></td>
    </tr>
    <tr> 
      <td colspan="7" valign="middle"> 
        <p align=justify> <font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>Expediente 
          Nº </b> 
          <?php echo $corte_voces->Fields("expediente") ." - "; 
			  echo $corte_voces->Fields("actor");
              if ($corte_voces->Fields("demandado")) {
			  	echo " c/ " .$corte_voces->Fields("demandado");}
              if ($corte_voces->Fields("objeto")) {
			  	echo " p/ " .$corte_voces->Fields("objeto");}
			echo "</p>";
			?>
          </font> 
      </td>
    </tr>
    <tr> 
      <td valign="middle"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000">Magistrados:</font> 
        <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> </font></td>
      <td valign="middle" colspan="6"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $corte_voces->Fields("magistrados")?>
        </font></td>
    </tr>
    <tr> 
      <td valign="middle"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000">Disidentes: 
        </font> <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> </font></td>
      <td valign="middle" colspan="6"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php 
			  if ($corte_voces->Fields("disidentes")) {
			  		echo $corte_voces->Fields("disidentes");}
					else  {echo "***";}		
			?>
        </font></td>
    </tr>
    <tr> 
      <td height="18"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000">Referencias: 
        </font> <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> </font></td>
      <td height="18" colspan="6"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php //ojo
	  	if ($referen) {echo "<b>Idem:</b> " .$referen;}
			else {echo "***";}
		?>
        </font></td>
    </tr>
    <tr> 
      <td colspan="7"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000"><b>Sum. 
        Relacionados </b></font><b><font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $corte_voces->Fields("relacionados")?>
        </font></b></td>
    </tr>
    <tr> 
      <td colspan="7"> 
        <hr>
      </td>
    </tr>
    <tr> 
      <td colspan="7">&nbsp;</td>
    </tr>
    <?php
  $Repeat2__index++;
  $corte_voces->MoveNext();
}
?>
  </table>
  <br>
  <table width="60%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td align="center">Visualizando: 
        <?php echo $corte_voces_first?>
        de 
        <?php echo $corte_voces_total?>
      </td>
    </tr>
  </table>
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
  <br>
</div>
<div id="botonera" style="position:absolute; left:301px; top:63px; width:351px; height:37px; z-index:11"> 
  <table width="90%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr align="center"> 
      <td colspan="3"> 
        <?php
		if ($nombre) {echo "Usuario: $nombre";}
		?>
      </td>
    </tr>
    <tr align="center"> 
      <td width="19%"> 
        <input type="button" name="Button" value="Salir" style="font-size:9px; background-color:#D8CFB4" onclick="salir()">
      </td>
      <td width="36%"> 
        <input type="button" name="Submit2" value="Marcar Registro" style="font-size:9px; background-color:#D8CFB4" onclick="marcaregistro()" disabled="true">
      </td>
      <td width="45%"> 
        <input type="submit" name="Submit3" value="Guardar B&uacute;squeda" style="font-size:9px; background-color:#D8CFB4" disabled="true">
        <?php
		if (!$nombre) {echo "<script>document.all.Submit3.disabled='true'</script>";}?>
      </td>
    </tr>
  </table>
</div>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
</body>
</html>
<?php
  $corte_voces->Close();
?><?php
  $Ref_corte->Close();
?><?php
  $ORef->Close();
?>
