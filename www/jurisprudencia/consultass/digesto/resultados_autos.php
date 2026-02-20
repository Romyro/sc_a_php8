<?php
/**
.....................Variables de Ingreso......................
			$thesauro	= voz principal separada por @;
			$SID		= Sessión activa
			$buscar		= indica tipo de búsqueda
				$NSum = número del sumario a buscar;
...............................................................
**/
//	.............. VOCES PRINCIPALES THESAURO ........................
if ($thesauro) {
			$Vprincipal = explode("@",$thesauro);
			$buscar = "ThesauroAutos";
			}
//	..................................................................

if ($SID) {
			session_id($SID);
			session_start();
			$visible = $_SESSION['visible'];
			if (!$origen) {$_SESSION['Sbuscar']	= $buscar;}
			if ($buscar == "SVautos") {
				$_SESSION['Svoces']		= $subvoces;
				$_SESSION['Smes']		= $Ames;
				$_SESSION['Sano']		= $Aano;
				}
			if ($buscar=="bibliorato") {
				$_SESSION['Slibro']		= $Alibro;
				$_SESSION['SlibroBis']	= $AlibroBis;
				$_SESSION['Sfojas']		= $Afojas;
				$_SESSION['SfojasBis']	= $AfojasBis;
				}
			if ($buscar=="expediente") {
				$_SESSION['Snexpte']	= $Anexpte;
				$_SESSION['Sactor']		= $Acaratula;
				$_SESSION['Ssobre']		= $Asobre;
				}
			$_SESSION['Sfallonumero']= $fallonumero;
			$_SESSION['Stnumero']	= $tnumero;	
			}

//	..................................................................

$coneccion = "juris_consulta";

?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
//	........................ Buscar por Carátula y Número Expte .................
if ($buscar == "bibliorato") {
	if ($AlibroBis == "0") {$AlibroBis = "";}
	if ($Alibro) {
			while (strlen($Alibro) < 3) {$Alibro = "0" .$Alibro;}
			$search = " aa_fallos.libro = 'A$Alibro$AlibroBis' ";
			$buscando = "Libro: $Alibro";
			}
	$buscando .= $AlibroBis;
	if ($AfojasBis == "0") {$AfojasBis = "";}
	if ($Afojas) {
			while (strlen($Afojas) < 3) {$Afojas = "0" .$Afojas;}
			if ($search) {$search .= " AND ";}
			$search .= " aa_fallos.fojas = '$Afojas$AfojasBis' ";
			$buscando .= " Fojas " .$Afojas .$AfojasBis;
			}
	} // fin busqueda por bibliorato

if ($buscar == "expediente") {
	if ($Anexpte)		{$search = " aa_fallos.expediente = '$Anexpte' ";}
	if ($Acaratula)		{
		$Acaratula = trim($Acaratula);
		$arra = explode(" ",$Acaratula);
		for ($i=0;$i<count($arra);$i++) {
			if ($arra[$i]) {
				if ($lin) {$lin .= " AND ";}
				$lin .= " aa_fallos.actor like('%$arra[$i]%') ";
				}
			}	// fin del for
		if ($search) {$search .= " AND ";}
		$search .= $lin;
		$lin = "";
		}	// fin caratula
		
	if ($Asobre) {
		$Asobre = trim($Asobre);
		$arra = explode(" ",$Asobre);
		for ($i=0;$i<count($arra);$i++) {
			if ($arra[$i]) {
				if ($lin) {$lin .= " AND ";}
				$lin .= " objeto like('%$arra[$i]%') ";
				}
			}	// fin del for
		if ($search) {$search .= " AND ";}
		$search .= $lin;
		} // fin sobre
	}	// fin búsqueda 

// ............................ BUSQUEDA POR NUMERO DE SUMARIO .......................
if ($buscar == "SNumero") {
		$search = " sumario = '$NSum' ";
		$buscando = " Sumario Nº $NSum ";
		}
// ............................ BUSQUEDA POR VOCES THESAURO ..........................
if ($buscar == "ThesauroAutos") {
	for ($k=0;$k<count($Vprincipal);$k++) {
			if ($Vpal) {$Vpal .= " OR ";}
			$Vpal .= " aa_sumarios.thesauro='$Vprincipal[$k]' ";
			if ($k>0) {$buscando .="-";}
			$buscando .= $Vprincipal[$k];
			}
	$search = $Vpal;
	$tipo = "0";
	}
?><?php
// ................................ BUSQUEDA POR SUB-VOCES ............................
if ($buscar == "SVautos") {
		$voces = trim($subvoces);
		$buscando = $voces;
		$bus = explode(" ",$voces);
	if ($SVpalabras == "frase") {$lin = " (voces='$voces' OR voces like('%$voces%') ";}
	if ($SVpalabras == "todas" || $SVpalabras == "algunas") {
		for ($i=0;$i<count($bus);$i++) {
			if ($i==0) {$lin = "(";}
			if ($bus[$i]) {
				if ($i>0) {
					if ($SVpalabras == "todas")	{$lin .=" AND ";}
					if ($SVpalabras == "algunas")	{$lin .=" OR ";}
					}
				$lin .= "voces LIKE('%$bus[$i]%')";
				} // que tenga información el array
			} // fin del for
		} // todas o algunas
	$lin .= " ) ";
	$search =$lin;
	} // fin busqueda por sub_voces.
	
// ...........................AGREGA A LA BUSQUEDA LA FECHA .........................
if (!$Ames) {$Ames = 0;}
if (!$Aano) {$Aano = 0;}
if ($Ames || $Aano) {$search .= " And ( ";}
	if ($Ames != 0) {
			if ($VAfecha=="exacta")		{$search .= " month(aa_fallos.fecha) = '$Ames' ";}
			if ($VAfecha=="enadelante")	{$search .= " month(aa_fallos.fecha) >= '$Ames' ";}
			$buscando .=" - Mes: " .$Ames;
			}
	if ($Aano != 0) {
			if ($Ames) {$search .= " AND ";}
			if ($VAfecha=="exacta")		{$search .= " year(aa_fallos.fecha) = '$Aano' ";}
			if ($VAfecha=="enadelante")	{$search .= " year(aa_fallos.fecha) >= '$Aano' ";}
			$buscando .=" - Año: " .$Aano;
			}
if ($Ames || $Aano) {$search .= " ) ";}
?><?php
//	............... PREPARANDOSE PARA BUSCAR .....................
$search = " WHERE " .$search;
//echo $search;exit;
?><?php
   $Autos=$jurisprudencia->Execute("SELECT aa_fallos.id, aa_fallos.fallo,aa_fallos.relacionados,date_format(aa_fallos.fecha,'%d-%m-%Y') as F_fecha,aa_fallos.expediente, aa_fallos.actor,aa_fallos.objeto, aa_fallos.afojas,aa_fallos.magistrados,aa_fallos.disidentes,  aa_fallos.referencias,aa_fallos.publicacion,aa_fallos.instancia,  aa_fallos.circunscripcion, aa_fallos.tipo,aa_fallos.libro, aa_fallos.fojas,aa_fallos.visible, aa_fallos.alta,aa_sumarios.sumario, aa_sumarios.materia,aa_sumarios.thesauro, aa_sumarios.voces,aa_sumarios.texto,aa_sumarios.fallo AS fallo_2  FROM aa_fallos INNER JOIN aa_sumarios ON (aa_sumarios.fallo =aa_fallos.fallo) $search") or DIE($jurisprudencia->ErrorMsg());
   $Autos_numRows=0;
   $Autos__totalRows=$Autos->RecordCount();
?><?php
   $Repeat1__numRows = 10;
   $Repeat1__index= 0;
   $Autos_numRows = $Autos_numRows + $Repeat1__numRows;
?><?php
  // *** Recordset Stats, Move To Record, and Go To Record: declare stats variables
  
  // set the record count
  $Autos_total = $Autos->RecordCount();
  
  // set the number of rows displayed on this page
  if ($Autos_numRows < 0) {            // if repeat region set to all records
    $Autos_numRows = $Autos_total;
  } else if ($Autos_numRows == 0) {    // if no repeat regions
    $Autos_numRows = 1;
  }
  
  // set the first and last displayed record
  $Autos_first = 1;
  $Autos_last  = $Autos_first + $Autos_numRows - 1;
  
  // if we have the correct record count, check the other stats
  if ($Autos_total != -1) {
    $Autos_numRows = min($Autos_numRows, $Autos_total);
    $Autos_first  = min($Autos_first, $Autos_total);
    $Autos_last  = min($Autos_last, $Autos_total);
  }
  ?><?php
  // *** Recordset Stats: if we don't know the record count, manually count them
 
     // set the number of rows displayed on this page
    if ($Autos_numRows < 0 || $Autos_numRows > $Autos_total) {
      $Autos_numRows = $Autos_total;
    }
  
    // set the first and last displayed record
   $Autos_last  = min($Autos_first + $Autos_numRows - 1, $Autos_total);
    $Autos_first = min($Autos_first, $Autos_total);
?><?php $MM_paramName = ""; ?><?php
// *** Move To Record and Go To Record: declare variables

$MM_rs	  = &$Autos;
$MM_rsCount   = $Autos_total;
$MM_size      = $Autos_numRows;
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
$Autos_first = $MM_offset + 1;
$Autos_last  = $MM_offset + $MM_size;
if ($MM_rsCount != -1) {
  $Autos_first = $Autos_first<$MM_rsCount?$Autos_first:$MM_rsCount;
  $Autos_last  = $Autos_last<$MM_rsCount?$Autos_last:$MM_rsCount;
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
?><html>
<head>
<title>Resultados Consulta Digesto</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
<script language="JavaScript">
<!--
var SID    = "<?php echo $SID;?>";
var Origen = "<?php echo $origen;?>";
var Buscar = "<?php echo $buscar;?>";

function llamado(nn) {
var archivo = "resultados_autos.php?SID=" + SID + "&origen=nueva&NSum=" + nn + "&buscar=SNumero";
var modify=window.open(archivo,"Autos_Administrativos","resize=no,statusbar=0,toolbar=0,scrollbars=1,width=780,height=400,top=0,left=0");
modify.focus();
}

function salir() {
if (Origen == "nueva") {window.close();}
if (!Origen) {location.href="index.php?SID=" + SID;}
}

function MostrarTexto(x,fec,fallo) {
var id		=	"<?php echo $Autos->Fields('id');?>";
var archivo = "VerTexto.php?Tfallo=Auto&SID=" + SID + "&id=" + id + "&fec=" + fec + "&Nfallo=" + fallo;
var opcion = "toolbar=no,resizable=yes,scrollbars=yes,statusbar=no,width=700,height=380,top=0,left=0";
var ventana=window.open(archivo,"Full_Text",opcion);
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
<div id="logo" style="position:absolute; left:0px; top:-5px; width:741px; height: 121px"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="Letra_10">
    <tr> 
      <td colspan="3"><img src="../imagenes/barra_logo.jpg" width="770" height="83"></td>
    </tr>
    <tr> 
      <td bgcolor="buttonface" width="60%"> Su B&uacute;squeda: 
        <?php
		if (strlen($buscando) > 60) {echo substr($buscando,0,55) .".....";}
		else {echo $buscando;}
		?>
      </td>
      <td bgcolor="buttonface" width="30%"> Total de Registros Encontrados:&nbsp; 
        <?php echo $Autos__totalRows;?>
      </td>
      <td bgcolor="buttonface" width="10%"> 
        <input name="Submit2" type="submit" class="Botton_chico" onClick="salir()" value="Salir">
      </td>
    </tr>
  </table>
</div>
<div id="informacion" style="position:absolute; left:6px; top:118px; width:758px; height:373px; z-index:23"> 
  <table width="68%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td align="center" class="Letra_Verdana_10" nowrap><b>Visualizando Registros:</b> 
        <?php echo $Autos_first?>
        al 
        <?php echo $Autos_last?>
        <b>sobre un total de:</b> <b> 
        <?php echo $Autos_total?>
        </b> </td>
    </tr>
    <tr> 
      <td class="Letra_Verdana_10" nowrap> 
        <hr>
      </td>
    </tr>
    <tr> 
      <td class="Letra_10" nowrap> 
        <table border="0" width="60%" align="center">
          <tr> 
            <td width="23%" align="center" nowrap> 
              <?php if ($MM_offset != 0) { ?>
              <a href="<?php echo $MM_moveFirst?>">Inicio</a> 
              <?php } // end $MM_offset != 0 ?>
            </td>
            <td width="31%" align="center" nowrap> 
              <?php if ($MM_offset != 0) { ?>
              <a href="<?php echo $MM_movePrev?>">Grupo-Anterior</a> 
              <?php } // end $MM_offset != 0 ?>
            </td>
            <td width="23%" align="center" nowrap> 
              <?php if (!$MM_atTotal) { ?>
              <a href="<?php echo $MM_moveNext?>">Grupo-Siguiente</a> 
              <?php } // end !$MM_atTotal ?>
            </td>
            <td width="23%" align="center" nowrap> 
              <?php if (!$MM_atTotal) { ?>
              <a href="<?php echo $MM_moveLast?>">Ultimo</a> 
              <?php } // end !$MM_atTotal ?>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
  <table width="98%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td colspan="3" class="Letra_Verdana_10" nowrap height="32"><hr></td>
    </tr>
    <?php
   $Fid = $Autos->Fields('id');
?><?php while (($Repeat1__numRows-- != 0) && (!$Autos->EOF)) 
   { 
?><?php
   $Vtexto=$jurisprudencia->Execute("SELECT *  FROM aa_fallos_texto  WHERE fallo_id='$Fid'") or DIE($jurisprudencia->ErrorMsg());
   $Vtexto_numRows=0;
   $Vtexto__totalRows=$Vtexto->RecordCount();
?><?php
   $Rnorm=$jurisprudencia->Execute("SELECT * FROM aa_referencias WHERE sumario='$SumarioNumero' ") or DIE($jurisprudencia->ErrorMsg());
   $Rnorm_numRows=0;
   $Rnorm__totalRows=$Rnorm->RecordCount();
?><?php
   $Repeat2__numRows = -1;
   $Repeat2__index= 0;
   $Rnorm_numRows = $Rnorm_numRows + $Repeat2__numRows;
?>
    <tr> 
      <td width="19%" class="Letra_Verdana_10" nowrap height="32"> 
        <b>Sumario N&ordm;: 
        <?php 
		$SumarioNumero = $Autos->Fields("sumario");
		echo $SumarioNumero;
		?>
        </b> </td>
      <td width="11%" class="Letra_10" height="32" align="center" nowrap>. 
        . . . . . . . . . . . . . </td>
      <td width="70%" class="Letra_10" height="32" align="center"><b>&laquo;&laquo; 
        Fallo N&ordm;:</b> 
        <?php echo $Autos->Fields("fallo")?>
        del 
        <?php 
			$fec = $Autos->Fields("F_fecha");
			echo $fec;
		?><?php 
			$fs = $Autos->Fields("afojas");
			if ($fs && $fs!=0) {echo " a Fs. " .$fs;}
		?>
        Expediente: 
        <?php echo $Autos->Fields("expediente")?>
        <b>&raquo;&raquo;</b>&nbsp;&nbsp; 
        <?php
		if ($Vtexto__totalRows > 0) { ?>
        <input type="submit" name="Submit3" value="Ver Texto" class="Botton_chico" onclick="MostrarTexto('<?php echo $Fid;?>','<?php echo $fec;?>','<?php echo $Autos->Fields('fallo');?>')">
        <?php } ?>
      </td>
    </tr>
    <tr> 
      <td colspan="3" class="Letra_Verdana_10" height="2"> 
        <b> 
        <?php echo strtoupper($Autos->Fields("thesauro"))?>
        :</b> 
        <?php echo $Autos->Fields("voces")?>
      </td>
    </tr>
    <tr> 
      <td colspan="3" class="Letra_Verdana_10" height="2">&nbsp;</td>
    </tr>
    <tr> 
      <td colspan="3" class="Letra_Verdana_10" height="2"> 
        <p align="justify"><b>Texto: </b> 
          <?php echo $Autos->Fields("texto")?>
        </p>
      </td>
    </tr>
    <tr> 
      <td colspan="3" class="Letra_Verdana_10">&nbsp; 
      </td>
    </tr>
    <tr> 
      <td colspan="3" class="Letra_Verdana_10"><b>Fallo 
        N&ordm;:</b> 
        <?php echo $Autos->Fields("fallo")?>
        del 
        <?php echo $Autos->Fields("F_fecha")?><?php 
			$fs = $Autos->Fields("afojas");
			if ($fs && $fs!=0) {echo " a Fs. " .$fs;}
		?>
        Expediente: 
        <?php echo $Autos->Fields("expediente")?>
        - 
        <?php echo $Autos->Fields("actor")?><?php 
			$ob = $Autos->Fields("objeto");
			if ($ob && $ob!="xxx") {echo " p/ " .$ob;}
		?>
      </td>
    </tr>
    <?php 
		$magis = $Autos->Fields("magistrados");
		$disi = $Autos->Fields("disidentes");
		if ($magis == "xxx") {$magis = "";}
		?><?php if ($magis || $disi) { ?>
    <tr> 
      <td colspan="3" class="Letra_Verdana_10"><b>Magistrados:</b> 
        <?php if ($magis) {echo $magis;} ?><?php if ($disi) {echo " ; Disidentes: " .$disi;} ?>
      </td>
    </tr>
    <?php } ?><?php
	$refe = $Autos->Fields("referencias");
	if ($refe) { ?>
    <tr> 
      <td colspan="3" class="Letra_Verdana_10"><b>Otras 
        Referencias:</b> 
        <?php echo $refe;?>
      </td>
    </tr>
    <?php } ?><?php
	if ($Rnorm__totalRows > 0) {
    echo "<tr>";
    echo "<td colspan='2' class='Letra_Verdana_10'><b>Referencias Normativas:</b>";
    while (($Repeat2__numRows-- != 0) && (!$Rnorm->EOF)) { 
		echo $Rnorm->Fields("norma");
		if ($Rnorm->Fields("numero"))	{echo " " .$Rnorm->Fields("numero");}
		if ($Rnorm->Fields("ano")) 		{echo " del " .$Rnorm->Fields("ano");}
		if ($Rnorm->Fields("articulo")) {echo " Art. " .$Rnorm->Fields("articulo");}
		if ($Rnorm->Fields("inciso"))	{echo " inc/ap " .$Rnorm->Fields("inciso");}
		echo " " .$Rnorm->Fields("provincia");
		echo" - ";
		$Repeat2__index++;
		$Rnorm->MoveNext();
		}
     echo "</td>";
	 echo "</tr>";
	}
	?><?php
	$pub = $Autos->Fields("publicacion");
	if ($pub) { ?>
    <tr> 
      <td colspan="3" class="Letra_Verdana_10"><b>Resoluci&oacute;n 
        Publicada en</b> 
        <?php echo $pub;?>
      </td>
    </tr>
    <?php } ?>
    <tr> 
      <td colspan="3" class="Letra_Verdana_10" height="2"><b>Sumarios 
        Relacionados:</b> 
        <?php 
		$arra = explode("-",$Autos->Fields("relacionados"));
		for ($i=0;$i<count($arra);$i++) {
			if ($i>0) {$linea .=" - ";}
			if ($arra[$i] == $SumarioNumero) {$linea .= $arra[$i];}
			else {$linea .= "<a href='javascript:llamado($arra[$i])'>$arra[$i]</a>";}
			}
		echo $linea;
		$linea = "";
		?>
      </td>
    </tr>
    <?php 
		$lib = $Autos->Fields("libro");
		$foj = $Autos->Fields("fojas");
		if ($lib) {$dat  = "Libro de Autos <b>$lib</b> ";}
		if ($foj) {$dat .= " <b>a Fs. $foj</b> ";}
		if ($lib) {
			$dat .= " Secretaría Legal y Técnica, Suprema Corte de Justicia";
			?>
    <tr> 
      <td colspan="3" class="Letra_Verdana_10" align="center" height="40"> 
        <?php echo $dat; ?>
      </td>
    </tr>
    <?php } ?>
    <tr bgcolor="buttonface"> 
      <td colspan="3" class="Letra_Verdana_10" height="5" align="center"></td>
    </tr>
    <?php
  $Repeat1__index++;
  $Autos->MoveNext();
}
?>
    <tr> 
      <td colspan="3" class="Letra_Verdana_10" align="center" height="50"> 
        <table width="77%" border="0" cellspacing="0" cellpadding="0" align="center" height="97">
          <tr> 
            <td align="center" class="Letra_Verdana_10" nowrap height="28" colspan="2">&nbsp;</td>
          </tr>
          <tr> 
            <td align="center" class="Letra_Verdana_10" nowrap width="92%"><b>Visualizando 
              Registro:</b> 
              <?php echo $Autos_first?>
              al 
              <?php echo $Autos_last?>
              <b>sobre un total de:</b> 
              <?php echo $Autos_total?>
            </td>
            <td align="center" class="Letra_Verdana_10" nowrap width="8%"> 
              <input name="Submit22" type="submit" class="Botton_chico" onClick="salir()" value="Salir">
            </td>
          </tr>
          <tr> 
            <td class="Letra_Verdana_10" nowrap colspan="2"> 
              <hr>
            </td>
          </tr>
          <tr> 
            <td class="Letra_10" nowrap colspan="2"> 
              <table border="0" width="60%" align="center" class="Letra_10" height="20">
                <tr> 
                  <td width="23%" align="center" nowrap> 
                    <?php if ($MM_offset != 0) { ?>
                    <a href="<?php echo $MM_moveFirst?>">Inicio</a> 
                    <?php } // end $MM_offset != 0 ?>
                  </td>
                  <td width="31%" align="center" nowrap> 
                    <?php if ($MM_offset != 0) { ?>
                    <a href="<?php echo $MM_movePrev?>">Grupo-Anterior</a> 
                    <?php } // end $MM_offset != 0 ?>
                  </td>
                  <td width="23%" align="center" nowrap> 
                    <?php if (!$MM_atTotal) { ?>
                    <a href="<?php echo $MM_moveNext?>">Grupo-Siguiente</a> 
                    <?php } // end !$MM_atTotal ?>
                  </td>
                  <td width="23%" align="center" nowrap> 
                    <?php if (!$MM_atTotal) { ?>
                    <a href="<?php echo $MM_moveLast?>">Ultimo</a> 
                    <?php } // end !$MM_atTotal ?>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</div>


<?php
if ($Autos__totalRows == 0) { ?>
<script>
informacion.style.visibility = "hidden";
nones.style.visibility = "visible";
</script>
<?php } ?>
</body>
</html>
<?php
  $Autos->Close();
?><?php
  $Rnorm->Close();
?><?php
  $Vtexto->Close();
?>

