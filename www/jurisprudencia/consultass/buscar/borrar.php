<?php
$coneccion = "juris_consulta";
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
// ................................ BUSQUEDA POR VOCES ............................
if ($buscar == 'voces') {
		$buscando = $voces;
		$bus = explode(" ",$voces);
		for ($i=0;$i<count($bus);$i++) {
			if ($i>0) {$lin .=" AND ";} 
			$lin .= " voces LIKE('%$bus[$i]%') ";
		} // fin del for
		
		for ($i=0;$i<count($bus);$i++) {
			if ($i>0) {$lin_1 .=" AND ";} 
			$lin_1 .= " thesauro LIKE('%$bus[$i]%') ";
		} // fin del for
	$search =" WHERE ((" .$lin .") OR (" .$lin_1 ."))";

} //fin de voces

// ........................... BUSQUEDA POR LIBRO ........................
if ($buscar == 'libro') {
	$buscando = "Libro/Fojas: " .$nlibro .$nfojas;
	if ($nlibro) {
		if ($tipo =='0') {$search=" WHERE SUBSTRING(libro,4) = $nlibro ";}
		if ($tipo !='0')  {
					$search=" WHERE libro='" .$tipo .$nlibro ."' ";
					$tipo='0';
					}
		}
	if ($nfojas) {
				if ($search) {$search .=" AND fojas='$nfojas' ";}
				else {$search=" WHERE fojas='$nfojas' ";}
				}

} // fin busqueda por libro

// .......................... BUSQUEDA POR NUMERO DE FALLO ......................
if ($buscar == 'numero') {
	if ($tnumero != '0') {$search = " WHERE numero = '$fallonumero " .$tnumero ."' ";}
	else {$search = " WHERE numero = '$fallonumero' ";}
	$buscando="Número: " .$fallonumero;
} // fin busqueda por numero de fallo

// .......................... BUSQUEDA TOTAL O POR LAC/LRP/ ......................
if ($buscar == 'todo') {
	if ($datos=='0') {
					$search = "";
					$tipo = '0';
					}
		else {
				$search = " WHERE tipo_fallo='$datos' ORDER BY fecha DESC ";
				$tipo ="0";
				} 
} // fin buscar todo

// ...........................AGREGA A LA BUSQUEDA EL TIPO DE FALLO ................
if ($tipo != '0') {
			$search .= " AND tipo_fallo='$tipo' ";
			$buscando .="  -  " .$tipo;
			}

?><?php
   $digesto=$jurisprudencia->Execute("SELECT * FROM acres $search") or DIE($jurisprudencia->ErrorMsg());
   $digesto_numRows=0;
   $digesto__totalRows=$digesto->RecordCount();
?><?php
   $ref=$jurisprudencia->Execute("SELECT * FROM ad_referencias $bus") or DIE($jurisprudencia->ErrorMsg());
   $ref_numRows=0;
   $ref__totalRows=$ref->RecordCount();
?><?php
   $modificatorias=$jurisprudencia->Execute("SELECT * FROM ad_modificaciones") or DIE($jurisprudencia->ErrorMsg());
   $modificatorias_numRows=0;
   $modificatorias__totalRows=$modificatorias->RecordCount();
?><?php
   $Repeat1__numRows = -1;
   $Repeat1__index= 0;
   $ref_numRows = $ref_numRows + $Repeat1__numRows;
?><?php
   $Repeat2__numRows = -1;
   $Repeat2__index= 0;
   $modificatorias_numRows = $modificatorias_numRows + $Repeat2__numRows;
?><?php
   $Repeat3__numRows = -1;
   $Repeat3__index= 0;
   $modificatorias_numRows = $modificatorias_numRows + $Repeat3__numRows;
?><?php
$Totales = $digesto__totalRows;
?><?php
  // *** Recordset Stats, Move To Record, and Go To Record: declare stats variables
  
  // set the record count
  $digesto_total = $digesto->RecordCount();
  
  // set the number of rows displayed on this page
  if ($digesto_numRows < 0) {            // if repeat region set to all records
    $digesto_numRows = $digesto_total;
  } else if ($digesto_numRows == 0) {    // if no repeat regions
    $digesto_numRows = 1;
  }
  
  // set the first and last displayed record
  $digesto_first = 1;
  $digesto_last  = $digesto_first + $digesto_numRows - 1;
  
  // if we have the correct record count, check the other stats
  if ($digesto_total != -1) {
    $digesto_numRows = min($digesto_numRows, $digesto_total);
    $digesto_first  = min($digesto_first, $digesto_total);
    $digesto_last  = min($digesto_last, $digesto_total);
  }
  ?><?php
  // *** Recordset Stats: if we don't know the record count, manually count them
 
     // set the number of rows displayed on this page
    if ($digesto_numRows < 0 || $digesto_numRows > $digesto_total) {
      $digesto_numRows = $digesto_total;
    }
  
    // set the first and last displayed record
   $digesto_last  = min($digesto_first + $digesto_numRows - 1, $digesto_total);
    $digesto_first = min($digesto_first, $digesto_total);
?><?php $MM_paramName = ""; ?><?php
// *** Move To Record and Go To Record: declare variables

$MM_rs	  = &$digesto;
$MM_rsCount   = $digesto_total;
$MM_size      = $digesto_numRows;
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
$digesto_first = $MM_offset + 1;
$digesto_last  = $MM_offset + $MM_size;
if ($MM_rsCount != -1) {
  $digesto_first = $digesto_first<$MM_rsCount?$digesto_first:$MM_rsCount;
  $digesto_last  = $digesto_last<$MM_rsCount?$digesto_last:$MM_rsCount;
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
<title>Resultados Consulta Digesto</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
<script language="JavaScript">
<!--
function salir() {
<?php 
	if ($origen == "nueva") { ?>
		window.close();
	<?php } ?><?php
	if (!$origen) { ?>
		location.href="consultas_digesto.php";
	<?php } ?>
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
<div id="nones" style="position:absolute; left:150px; top:226px; width:490px; height:89px; z-index:22; visibility: hidden" class="ventana_consultas"> 
  <div align="center"><font face="Arial, Helvetica, sans-serif" size="2">No se 
    han ENCONTRADO REGISTROS para la consulta realizada.<br>
    <b>Total de Registros encontrados: 0</b></font></div>
  <p align="center"> 
    <input type="submit" name="Submit" value="Cerrar" onclick="salir()">
  </p>
</div>
<?php
	if ($Totales == 0 || !$Totales) { ?>
<script>
//resulta.style.visibility='hidden';
nones.style.visibility='visible';
</script>
<?php exit;} ?>
<div id="barrita" style="position:absolute; left:275px; top:84px; width:399px; height:15px; z-index:20"><img src="../../../../imagenes/viejas/separ.gif" width="398" height="17"></div>
<div id="bienvenida" style="position:absolute; left:332px; top:60px; width:277px; height:17px; z-index:17"> 
  <div align="center"> <font face="Verdana, Arial, Helvetica, sans-serif"> <font size="2"> 
    <?php
  if ($nombre) {echo "<b>Usuario: </b>" .$nombre;}
	?>
    </font> </font> </div>
</div>
<div id="titulos" style="position:absolute; left:239px; top:19px; width:470px; height:37px; z-index:9"> 
  <p align="center"> <font face="Verdana, Arial, Helvetica, sans-serif"><b><font size="4">Sistema 
    de Consultas de Jurisprudencia</font></b><br>
    <font size="2" color="#660000"><b>SUPREMA CORTE - CAMARAS</b></font></font></p>
</div>
<div id="logo" style="position:absolute; left:-9px; top:4px; width:186px; height:70px; z-index:7"><img src="../../../../imagenes/escu_mediano.gif" width="200" height="68"></div>
<div id="titulo2" style="position:absolute; left:30px; top:60px; width:127px; height:15px; z-index:8"> 
  <div align="center"><font face="Verdana, Arial, Helvetica, sans-serif"><b><font size="2">Poder 
    Judicial</font></b></font></div>
</div>
<div id="pais" style="position:absolute; left:5px; top:73px; width:171px; height:22px; z-index:5"> 
  <h3 align="center"><img src="../../../../imagenes/bandera.gif" width="150" height="26"></h3>
</div>
<div id="resulta" style="position:absolute; left:22px; top:127px; width:738px; height:612px; z-index:21"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td width="95%"><font color="#660000" face="Arial, Helvetica, sans-serif" size="2">Resultados 
        de la B&uacute;squeda: 
        <?php
			echo $buscando;
		?>
        </font></td>
      <td width="5%" align="center" valign="middle"> 
        <input type="submit" name="Submit2" value="Salir" onclick="salir()">
      </td>
    </tr>
  </table>
  <div align="center">Visualizando: 
    <?php echo $digesto_first?>
    de 
    <?php echo $digesto_total?>
  </div>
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
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td width="19%" align="right" nowrap bgcolor="#E8E8E8"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Documento 
        Solicitado:&nbsp;&nbsp;</font></td>
      <td bgcolor="#F4F4F4" colspan="6"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <b> <u> 
        <?php 
		if ($digesto->Fields("tipo_fallo") == "lac") {echo "ACORDADA ";}
		if ($digesto->Fields("tipo_fallo") == "lrp") {echo "RESOLUCION ";}
		?>
        </u> </b>&nbsp;&nbsp;&nbsp;N&uacute;mero:&nbsp;</font> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $digesto->Fields("numero")?>
        &nbsp;&nbsp;&nbsp; </font><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Fecha:&nbsp;&nbsp;</font><font face="Arial, Helvetica, sans-serif" size="2"> 
        <b> 
        <?php echo $digesto->Fields("fecha")?>
        </b>&#149; 
        <?php 
		$sit = $digesto->Fields("situacion");
		switch ($sit) {
			case "GV"	: 
							echo "<b>General Vigente</b>";
							break;
			case "GVCM"	:
							echo "<b>General Vigente con Modificaciones</b>";
							break;
			case "PV"	:
							echo "<b>Particular Vigente</b>";
							break;
			case "NV"	:
							echo "<b>No Vigente</b>";
							break;
			case "NL"	:
							echo "<b>No Localizada</b>";
							break;
		} // fin del switch
		?>
        </font></td>
    </tr>
    <tr> 
      <td width="19%" align="right" nowrap bgcolor="#E8E8E8" height="26"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Voces:&nbsp;&nbsp;</font></td>
      <td bgcolor="#F4F4F4" height="26" colspan="6"><font face="Arial, Helvetica, sans-serif" size="2"><b> 
        <?php echo strtoupper($digesto->Fields("thesauro"))?>
        </b> : 
        <?php 
		$arra = explode("-",$digesto->Fields("voces"));
		for ($i=0;$i < count($arra);$i++) {
			echo ucwords($arra[$i]) ." - ";
		} // fin del for
		?>
        </font></td>
    </tr>
    <tr> 
      <td align="right" width="19%" nowrap bgcolor="#E8E8E8"> <font face="Arial, Helvetica, sans-serif" size="2"><b><font color="#660000">Sumario:&nbsp;&nbsp;</font></b></font></td>
      <td bgcolor="#F4F4F4" colspan="6"><font face="Arial, Helvetica, sans-serif" size="2"> 
        <p align="justify"> 
          <?php echo $digesto->Fields("sumario")?>
        </p>
        </font></td>
    </tr>
    <tr> 
      <td colspan="7"> <font face="Arial, Helvetica, sans-serif" size="2"> </font></td>
    </tr>
    <tr> 
      <td width="19%" align="right" nowrap bgcolor="#E8E8E8"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Ubicaci&oacute;n 
        (libro/fojas):&nbsp;</font></td>
      <td bgcolor="#F4F4F4" colspan="6"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        </font><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">&nbsp;</font><font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $digesto->Fields("libro")?>
        - 
        <?php echo $digesto->Fields("fojas")?>
        </font></td>
    </tr>
    <tr> 
      <td width="19%" align="right" nowrap bgcolor="#E8E8E8"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">&nbsp;</font></td>
      <td bgcolor="#F4F4F4" colspan="6"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        </font><font face="Arial, Helvetica, sans-serif" size="2"> </font></td>
    </tr>
    <tr> 
      <td width="19%" align="right" nowrap bgcolor="#E8E8E8"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Magistrados 
        Firmantes:&nbsp;&nbsp;</font></td>
      <td bgcolor="#F4F4F4" colspan="6"> <font face="Arial, Helvetica, sans-serif" size="2"><b> 
        <?php echo $digesto->Fields("magistrados")?>
        </b></font></td>
    </tr>
    <?php
		if ($digesto->Fields("referencias")) { ?>
    <tr> 
      <td width="19%" align="right" nowrap bgcolor="#E8E8E8"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Referencias 
        Internas:&nbsp;&nbsp;</font></td>
      <td bgcolor="#F4F4F4" colspan="6"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php 
		$ref = explode("-",$digesto->Fields("referencias"));
		for ($i=0;$i < count($ref);$i++) {
			$nn = substr($ref[$i],3,strlen($ref[$i]));
			$tt = substr($ref[$i],0,3);
			echo "<a href='resultados_digesto.php?origen=nueva&fallonumero=" .$nn ."&tipo=" .$tt ."&buscar=numero&base=acores' target='_blank'>" .$ref[$i] ."</a> -";
		} //fin del for
		?>
        </font></td>
    </tr>
    <?php } ?><?php
$nfallo = $digesto->Fields("numero");
$tfallo = $digesto->Fields("tipo_fallo");
$bus = " WHERE resolucion='" .$tfallo .$nfallo ."'";
   $ref=$jurisprudencia->Execute("SELECT * FROM ad_referencias $bus") or DIE($jurisprudencia->ErrorMsg());
   $ref_numRows=0;
   $ref__totalRows=$ref->RecordCount();
 ?><?php 
	if ($ref__totalRows > 0) { 
	?>
  </table>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td colspan="6" height="30" bgcolor="#E8E8E8" align="center"><font color="#660000"><b><font face="Arial, Helvetica, sans-serif" size="2">Referencias 
        Normativas:</font></b></font></td>
    </tr>
    <tr> 
      <td width="20%" bgcolor="#E8E8E8" align="center"><font face="Arial, Helvetica, sans-serif" size="2">Tipo 
        Norma</font></td>
      <td width="14%" bgcolor="#E8E8E8" align="center"><font face="Arial, Helvetica, sans-serif" size="2">N&uacute;mero</font></td>
      <td width="14%" bgcolor="#E8E8E8" align="center"><font face="Arial, Helvetica, sans-serif" size="2">Art&iacute;culo</font></td>
      <td width="24%" bgcolor="#E8E8E8" align="center"><font face="Arial, Helvetica, sans-serif" size="2">Inc./Parr./Apart.</font></td>
      <td width="11%" bgcolor="#E8E8E8" align="center"><font face="Arial, Helvetica, sans-serif" size="2">A&ntilde;o</font></td>
      <td width="17%" bgcolor="#E8E8E8" align="center"><font face="Arial, Helvetica, sans-serif" size="2">Provincia</font></td>
    </tr>
    <?php while (($Repeat1__numRows-- != 0) && (!$ref->EOF)) 
   { 
?>
    <tr> 
      <td width="20%" bgcolor="#F4F4F4" align="center"> 
        <font face="Arial, Helvetica, sans-serif" size="2"> <b> 
        <?php echo $ref->Fields("norma")?>
        </b> </font></td>
      <td width="14%" bgcolor="#F4F4F4" align="center"> 
        <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php 
			if ($ref->Fields("numero")) {echo $ref->Fields("numero");}
				else {echo "***";}
		?>
        </font></td>
      <td width="14%" bgcolor="#F4F4F4" align="center"> 
        <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php 
			if ($ref->Fields("articulo")) {echo $ref->Fields("articulo");}
			else {echo "***";}
		?>
        </font></td>
      <td width="24%" bgcolor="#F4F4F4" align="center"><font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php 
			if ($ref->Fields("inciso")) {echo $ref->Fields("inciso");}
			else {echo "***";}
		?>
        </font></td>
      <td width="11%" bgcolor="#F4F4F4" align="center"><font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php 
			if ($ref->Fields("ano")) {echo $ref->Fields("ano");}
			else {echo "***";}
		?>
        </font></td>
      <td width="17%" bgcolor="#F4F4F4" align="center"><font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php
			if ($ref->Fields("provincia")) {echo $ref->Fields("provincia");}
			else {echo "***";}
		?>
        </font></td>
    </tr>
    <?php
  $Repeat1__index++;
  $ref->MoveNext();
}
?>
    <tr> 
      <td colspan="6"> 
        <hr>
      </td>
    </tr>
  </table>
  <?php } ?><?php
$nfallo = $digesto->Fields("numero");
$tfallo = $digesto->Fields("tipo_fallo");
$modif = " WHERE modificado_por='" .$tfallo .$nfallo ."' ";
   $modificatorias=$jurisprudencia->Execute("SELECT * FROM ad_modificaciones $modif") or DIE($jurisprudencia->ErrorMsg());
   $modificatorias_numRows=0;
   $modificatorias__totalRows=$modificatorias->RecordCount();
?><?php
	if ($modificatorias__totalRows > 0) { ?>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr bgcolor="#E8E8E8"> 
      <td align="center" colspan="2"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000"><b> 
        </b></font> <font face="Arial, Helvetica, sans-serif" size="2" color="#660000"><b>Modifica 
        A:</b></font></td>
    </tr>
    <tr> 
      <td align="center" width="10%" bgcolor="#E8E8E8"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">N&uacute;mero</font></td>
      <td width="90%" align="center" bgcolor="#E8E8E8"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Detalle 
        de modificaciones</font></td>
    </tr>
    <?php while (($Repeat2__numRows-- != 0) && (!$modificatorias->EOF)) 
   { 
?>
    <tr> 
      <td align="center" width="10%" bgcolor="#E8E8E8"> 
        <?php echo $modificatorias->Fields("modificado_el")?>
      </td>
      <td width="90%" bgcolor="#F4F4F4"> 
        <?php echo "<p align='justify'>" .$modificatorias->Fields("observaciones") ."</p>";?>
      </td>
    </tr>
    <tr> 
      <td colspan="2"> 
        <hr>
      </td>
    </tr>
    <?php
  $Repeat2__index++;
  $modificatorias->MoveNext();
}
?>
  </table>
  <?php } ?><?php
$nfallo = $digesto->Fields("numero");
$tfallo = $digesto->Fields("tipo_fallo");
$modif = " WHERE modificado_el='" .$tfallo .$nfallo ."' ";
   $modificatorias=$jurisprudencia->Execute("SELECT * FROM ad_modificaciones $modif") or DIE($jurisprudencia->ErrorMsg());
   $modificatorias_numRows=0;
   $modificatorias__totalRows=$modificatorias->RecordCount();
?><?php
	if ($modificatorias__totalRows > 0) { ?>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr align="center"> 
      <td colspan="2" bgcolor="#E8E8E8"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000"><b>Modificada 
        POR:</b></font></td>
    </tr>
    <tr align="center"> 
      <td width="10%" bgcolor="#E8E8E8"><font color="#660000" face="Arial, Helvetica, sans-serif" size="2">N&uacute;mero</font></td>
      <td width="90%" bgcolor="#E8E8E8"><font color="#660000" face="Arial, Helvetica, sans-serif" size="2">Detalle 
        de modificaciones</font></td>
    </tr>
    <?php while (($Repeat3__numRows-- != 0) && (!$modificatorias->EOF)) 
   { 
?>
    <tr> 
      <td width="10%" bgcolor="#E8E8E8"> 
        <?php echo $modificatorias->Fields("modificado_por")?>
      </td>
      <td width="90%" bgcolor="#F4F4F4"> 
        <?php echo $modificatorias->Fields("observaciones")?>
      </td>
    </tr>
    <tr> 
      <td colspan="2"> 
        <hr>
      </td>
    </tr>
    <?php
  $Repeat3__index++;
  $modificatorias->MoveNext();
}
?>
  </table>
  <?php } ?>
</div>
</body>
</html>
<?php
  $digesto->Close();
?><?php
  $ref->Close();
?><?php
  $modificatorias->Close();
?>
